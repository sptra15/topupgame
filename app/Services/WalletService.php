<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class WalletService
{
    /*
    |--------------------------------------------------------------------------
    | WALLET TRANSACTION TYPES
    |--------------------------------------------------------------------------
    */

    /**
     * Jenis mutasi saldo masuk.
     */
    private const TYPE_CREDIT =
        WalletTransaction::TYPE_CREDIT;

    /**
     * Jenis mutasi saldo keluar.
     */
    private const TYPE_DEBIT =
        WalletTransaction::TYPE_DEBIT;

    /*
    |--------------------------------------------------------------------------
    | CREDIT WALLET
    |--------------------------------------------------------------------------
    */

    /**
     * Menambahkan saldo wallet customer.
     *
     * Digunakan ketika:
     *
     * - deposit Midtrans berhasil diverifikasi
     * - administrator memberikan saldo secara resmi
     * - cashback diberikan
     * - refund internal wallet disetujui
     *
     * Seluruh perubahan dibungkus database transaction.
     *
     * @param array<string, mixed> $metadata
     *
     * @throws Throwable
     */
    public function credit(
        User $user,
        float $amount,
        string $description,
        ?string $referenceType = null,
        ?string $referenceId = null,
        array $metadata = []
    ): WalletTransaction {
        return DB::transaction(
            function () use (
                $user,
                $amount,
                $description,
                $referenceType,
                $referenceId,
                $metadata
            ): WalletTransaction {
                $normalizedAmount =
                    $this->validateAmount(
                        $amount
                    );

                /**
                 * Kunci row user sebelum membaca dan memperbarui saldo.
                 *
                 * Lock mencegah dua proses mengubah saldo user yang sama
                 * secara bersamaan.
                 *
                 * Contoh:
                 *
                 * - webhook deposit masuk
                 * - checkout wallet berjalan
                 * - cashback masuk
                 *
                 * Ketiganya harus mengantre dengan aman.
                 *
                 * @var User $lockedUser
                 */
                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->getKey()
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                /**
                 * Jika referensi tersedia, periksa apakah mutasi dengan
                 * referensi yang sama sudah pernah dibuat.
                 *
                 * Perlindungan ini membantu mencegah saldo masuk dua kali
                 * apabila webhook atau request dikirim ulang.
                 */
                $existingTransaction =
                    $this->findExistingMutation(
                        user:
                            $lockedUser,

                        transactionType:
                            self::TYPE_CREDIT,

                        referenceType:
                            $referenceType,

                        referenceId:
                            $referenceId,
                    );

                if (
                    $existingTransaction
                    instanceof
                    WalletTransaction
                ) {
                    return $existingTransaction;
                }

                $balanceBefore =
                    $this->normalizeBalance(
                        $lockedUser
                            ->wallet_balance
                    );

                $balanceAfter =
                    $this->normalizeBalance(
                        $balanceBefore
                        +
                        $normalizedAmount
                    );

                /**
                 * Perbarui saldo utama pada tabel users.
                 */
                $lockedUser->forceFill([
                    'wallet_balance' =>
                        $balanceAfter,
                ])->save();

                /**
                 * Simpan histori mutasi saldo.
                 */
                return WalletTransaction::query()
                    ->create([
                        'user_id' =>
                            $lockedUser
                                ->id,

                        'transaction_type' =>
                            self::TYPE_CREDIT,

                        'amount' =>
                            $normalizedAmount,

                        'balance_before' =>
                            $balanceBefore,

                        'balance_after' =>
                            $balanceAfter,

                        'description' =>
                            trim(
                                $description
                            ),

                        'reference_type' =>
                            $this->normalizeOptionalString(
                                $referenceType
                            ),

                        'reference_id' =>
                            $this->normalizeOptionalString(
                                $referenceId
                            ),

                        'metadata' =>
                            $metadata,
                    ]);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DEBIT WALLET
    |--------------------------------------------------------------------------
    */

    /**
     * Memotong saldo wallet customer.
     *
     * Digunakan ketika:
     *
     * - customer checkout top up menggunakan saldo wallet
     * - administrator melakukan koreksi saldo resmi
     * - biaya internal dibebankan kepada wallet
     *
     * Saldo tidak pernah boleh menjadi negatif.
     *
     * @param array<string, mixed> $metadata
     *
     * @throws Throwable
     */
    public function debit(
        User $user,
        float $amount,
        string $description,
        ?string $referenceType = null,
        ?string $referenceId = null,
        array $metadata = []
    ): WalletTransaction {
        return DB::transaction(
            function () use (
                $user,
                $amount,
                $description,
                $referenceType,
                $referenceId,
                $metadata
            ): WalletTransaction {
                $normalizedAmount =
                    $this->validateAmount(
                        $amount
                    );

                /**
                 * Kunci row user sebelum memeriksa saldo.
                 *
                 * Lock membuat saldo tetap konsisten jika user menekan
                 * tombol checkout dua kali atau memiliki beberapa proses
                 * pembayaran yang berjalan hampir bersamaan.
                 *
                 * @var User $lockedUser
                 */
                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->getKey()
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                /**
                 * Periksa mutasi duplikat berdasarkan referensi.
                 *
                 * Untuk checkout top up:
                 *
                 * reference_type = topup_transaction
                 * reference_id   = kode invoice top up
                 */
                $existingTransaction =
                    $this->findExistingMutation(
                        user:
                            $lockedUser,

                        transactionType:
                            self::TYPE_DEBIT,

                        referenceType:
                            $referenceType,

                        referenceId:
                            $referenceId,
                    );

                if (
                    $existingTransaction
                    instanceof
                    WalletTransaction
                ) {
                    return $existingTransaction;
                }

                $balanceBefore =
                    $this->normalizeBalance(
                        $lockedUser
                            ->wallet_balance
                    );

                /**
                 * Saldo tidak boleh kurang dari nominal pembayaran.
                 */
                if (
                    $balanceBefore
                    <
                    $normalizedAmount
                ) {
                    throw ValidationException::withMessages([
                        'wallet_balance' =>
                            'Saldo wallet tidak mencukupi. Saldo tersedia: '
                            .$this->formatRupiah(
                                $balanceBefore
                            )
                            .'.',
                    ]);
                }

                $balanceAfter =
                    $this->normalizeBalance(
                        $balanceBefore
                        -
                        $normalizedAmount
                    );

                /**
                 * Perlindungan tambahan.
                 *
                 * Kondisi negatif seharusnya sudah tertolak oleh validasi
                 * sebelumnya, tetapi pengecekan tetap dipertahankan.
                 */
                if (
                    $balanceAfter
                    <
                    0
                ) {
                    throw ValidationException::withMessages([
                        'wallet_balance' =>
                            'Saldo wallet tidak boleh menjadi negatif.',
                    ]);
                }

                /**
                 * Perbarui saldo utama customer.
                 */
                $lockedUser->forceFill([
                    'wallet_balance' =>
                        $balanceAfter,
                ])->save();

                /**
                 * Simpan histori saldo keluar.
                 */
                return WalletTransaction::query()
                    ->create([
                        'user_id' =>
                            $lockedUser
                                ->id,

                        'transaction_type' =>
                            self::TYPE_DEBIT,

                        'amount' =>
                            $normalizedAmount,

                        'balance_before' =>
                            $balanceBefore,

                        'balance_after' =>
                            $balanceAfter,

                        'description' =>
                            trim(
                                $description
                            ),

                        'reference_type' =>
                            $this->normalizeOptionalString(
                                $referenceType
                            ),

                        'reference_id' =>
                            $this->normalizeOptionalString(
                                $referenceId
                            ),

                        'metadata' =>
                            $metadata,
                    ]);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | IDEMPOTENCY HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Mencari mutasi dengan referensi yang sama.
     *
     * Jika reference type atau reference ID tidak tersedia, service tidak
     * memaksakan pengecekan duplikat karena transaksi manual dapat tidak
     * memiliki referensi.
     *
     * Untuk proses otomatis seperti deposit dan checkout, selalu isi:
     *
     * - referenceType
     * - referenceId
     */
    private function findExistingMutation(
        User $user,
        string $transactionType,
        ?string $referenceType,
        ?string $referenceId
    ): ?WalletTransaction {
        $normalizedReferenceType =
            $this->normalizeOptionalString(
                $referenceType
            );

        $normalizedReferenceId =
            $this->normalizeOptionalString(
                $referenceId
            );

        if (
            $normalizedReferenceType
            ===
            null
            ||
            $normalizedReferenceId
            ===
            null
        ) {
            return null;
        }

        return WalletTransaction::query()
            ->where(
                'user_id',
                $user->id
            )
            ->where(
                'transaction_type',
                $transactionType
            )
            ->where(
                'reference_type',
                $normalizedReferenceType
            )
            ->where(
                'reference_id',
                $normalizedReferenceId
            )
            ->lockForUpdate()
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Memvalidasi nominal mutasi wallet.
     *
     * Nominal wajib:
     *
     * - lebih besar dari nol
     * - berupa angka valid
     * - maksimal memiliki dua angka desimal
     *
     * @throws ValidationException
     */
    private function validateAmount(
        float $amount
    ): float {
        if (
            ! is_finite(
                $amount
            )
        ) {
            throw ValidationException::withMessages([
                'amount' =>
                    'Nominal mutasi wallet tidak valid.',
            ]);
        }

        $normalizedAmount =
            $this->normalizeBalance(
                $amount
            );

        if (
            $normalizedAmount
            <=
            0
        ) {
            throw ValidationException::withMessages([
                'amount' =>
                    'Nominal mutasi wallet harus lebih besar dari nol.',
            ]);
        }

        return $normalizedAmount;
    }

    /**
     * Menormalkan nominal saldo menjadi dua angka desimal.
     */
    private function normalizeBalance(
        float|string|int|null $amount
    ): float {
        return round(
            (float) (
                $amount
                ??
                0
            ),
            2
        );
    }

    /**
     * Menormalkan string opsional.
     */
    private function normalizeOptionalString(
        ?string $value
    ): ?string {
        $normalizedValue =
            trim(
                (string) $value
            );

        return $normalizedValue
            !==
            ''
                ? $normalizedValue
                : null;
    }

    /**
     * Menampilkan format rupiah.
     */
    private function formatRupiah(
        float $amount
    ): string {
        return 'Rp '
            .number_format(
                $amount,
                0,
                ',',
                '.'
            );
    }
}
