<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Notifications\SystemMessageNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class WalletCheckoutService
{
    /**
     * WalletService menangani perubahan saldo customer secara aman.
     */
    public function __construct(
        private readonly WalletService $walletService,
    ) {
    }

    /**
     * Membayar transaksi top up menggunakan saldo wallet internal.
     *
     * Seluruh proses berjalan atomik:
     *
     * 1. kunci transaksi top up
     * 2. kunci akun customer
     * 3. validasi kepemilikan invoice
     * 4. validasi metode pembayaran wallet
     * 5. validasi invoice masih pending
     * 6. validasi invoice belum kedaluwarsa
     * 7. periksa saldo customer
     * 8. potong saldo melalui WalletService
     * 9. hubungkan mutasi debit ke transaksi
     * 10. ubah status transaksi menjadi paid
     * 11. simpan histori transaksi
     * 12. kirim notifikasi customer
     *
     * Jika salah satu proses gagal, seluruh perubahan dibatalkan.
     *
     * @throws Throwable
     */
    public function pay(
        Transaction $transaction,
        User $user
    ): Transaction {
        return DB::transaction(
            function () use (
                $transaction,
                $user
            ): Transaction {
                /**
                 * Ambil ulang transaksi menggunakan lock.
                 *
                 * Lock mencegah dua request checkout memotong saldo
                 * untuk invoice yang sama pada waktu bersamaan.
                 *
                 * @var Transaction $lockedTransaction
                 */
                $lockedTransaction =
                    Transaction::query()
                        ->whereKey(
                            $transaction->getKey()
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                /**
                 * Kunci akun customer agar saldo konsisten.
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

                /*
                |--------------------------------------------------------------------------
                | SECURITY VALIDATION
                |--------------------------------------------------------------------------
                */

                /**
                 * Guest tidak dapat menggunakan wallet.
                 */
                if (
                    $lockedTransaction->user_id
                    ===
                    null
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Saldo wallet hanya dapat digunakan setelah login.',
                    ]);
                }

                /**
                 * Invoice hanya boleh dibayar oleh pemiliknya.
                 */
                if (
                    (int) $lockedTransaction->user_id
                    !==
                    (int) $lockedUser->id
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Invoice tidak dimiliki oleh akun yang sedang login.',
                    ]);
                }

                /**
                 * Super admin hanya dapat melihat dashboard customer
                 * sebagai mode preview.
                 */
                if (
                    $lockedUser->hasRole(
                        'super_admin'
                    )
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Pembayaran wallet tidak tersedia dalam mode preview super admin.',
                    ]);
                }

                /**
                 * Pastikan akun masih aktif.
                 */
                if (
                    ! $lockedUser->isActive()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Akun Anda sedang tidak aktif. Hubungi customer support.',
                    ]);
                }

                /**
                 * Service hanya menerima transaksi wallet.
                 */
                if (
                    ! $lockedTransaction->isWalletPayment()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Metode pembayaran transaksi bukan saldo wallet.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | IDEMPOTENCY PROTECTION
                |--------------------------------------------------------------------------
                */

                /**
                 * Jika transaksi sudah memiliki mutasi debit wallet,
                 * jangan memotong saldo kembali.
                 *
                 * Kondisi ini dapat terjadi ketika browser mengirim
                 * request dua kali akibat koneksi lambat.
                 */
                if (
                    $lockedTransaction->hasWalletDebit()
                ) {
                    return $lockedTransaction
                        ->fresh([
                            'game.category',
                            'product',
                            'paymentMethod',
                            'payment',
                            'walletTransaction',
                            'voucher',
                            'voucherRedemption',
                            'logs',
                        ]);
                }

                /**
                 * Invoice hanya dapat dibayar ketika masih pending.
                 */
                if (
                    ! $lockedTransaction->isPending()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Invoice sudah tidak tersedia untuk pembayaran wallet.',
                    ]);
                }

                /**
                 * Tolak invoice yang telah kedaluwarsa.
                 */
                if (
                    $lockedTransaction->isExpired()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Invoice telah melewati batas pembayaran. Silakan membuat transaksi baru.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | AMOUNT VALIDATION
                |--------------------------------------------------------------------------
                */

                $totalPrice =
                    round(
                        (float) $lockedTransaction
                            ->total_price,
                        2
                    );

                if (
                    $totalPrice
                    <=
                    0
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Total pembayaran transaksi tidak valid.',
                    ]);
                }

                /**
                 * Pemeriksaan awal agar customer memperoleh pesan jelas.
                 *
                 * WalletService::debit() tetap memeriksa saldo kembali
                 * setelah lock sebagai perlindungan tambahan.
                 */
                if (
                    (float) $lockedUser
                        ->wallet_balance
                    <
                    $totalPrice
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Saldo wallet tidak mencukupi. Saldo tersedia: '
                            .$this->formatRupiah(
                                (float) $lockedUser
                                    ->wallet_balance
                            )
                            .'.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CREATE WALLET DEBIT
                |--------------------------------------------------------------------------
                */

                /**
                 * WalletService akan:
                 *
                 * - mengunci akun customer
                 * - memeriksa referensi duplikat
                 * - memastikan saldo cukup
                 * - mengurangi users.wallet_balance
                 * - membuat wallet_transactions berjenis debit
                 *
                 * @var WalletTransaction $walletTransaction
                 */
                $walletTransaction =
                    $this
                        ->walletService
                        ->debit(
                            user:
                                $lockedUser,

                            amount:
                                $totalPrice,

                            description:
                                'Pembayaran top up game menggunakan saldo wallet dengan invoice '
                                .$lockedTransaction
                                    ->invoice_code
                                .'.',

                            referenceType:
                                'topup_transaction',

                            referenceId:
                                $lockedTransaction
                                    ->invoice_code,

                            metadata: [
                                'transaction_id' =>
                                    $lockedTransaction
                                        ->id,

                                'invoice_code' =>
                                    $lockedTransaction
                                        ->invoice_code,

                                'game_id' =>
                                    $lockedTransaction
                                        ->game_id,

                                'product_id' =>
                                    $lockedTransaction
                                        ->product_id,

                                'subtotal' =>
                                    (float) $lockedTransaction
                                        ->subtotal,

                                'admin_fee' =>
                                    (float) $lockedTransaction
                                        ->admin_fee,

                                'discount_amount' =>
                                    (float) $lockedTransaction
                                        ->discount_amount,

                                'total_price' =>
                                    $totalPrice,
                            ],
                        );

                /*
                |--------------------------------------------------------------------------
                | UPDATE TOP UP TRANSACTION
                |--------------------------------------------------------------------------
                */

                $metadata =
                    $this->transactionMetadata(
                        $lockedTransaction
                    );

                $metadata['wallet_payment'] = [
                    'wallet_transaction_id' =>
                        $walletTransaction
                            ->id,

                    'amount' =>
                        $totalPrice,

                    'balance_before' =>
                        (float) $walletTransaction
                            ->balance_before,

                    'balance_after' =>
                        (float) $walletTransaction
                            ->balance_after,

                    'paid_at' =>
                        now()
                            ->toIso8601String(),
                ];

                $oldStatus =
                    $lockedTransaction
                        ->status;

                $lockedTransaction->forceFill([
                    /**
                     * Relasi ini menjadi perlindungan utama agar
                     * satu invoice tidak memotong saldo dua kali.
                     */
                    'wallet_transaction_id' =>
                        $walletTransaction
                            ->id,

                    'payment_method_code' =>
                        Transaction::PAYMENT_METHOD_WALLET,

                    /**
                     * Wallet internal tidak memakai payment method
                     * gateway eksternal.
                     */
                    'payment_method_id' =>
                        null,

                    /**
                     * Pembayaran wallet tidak membutuhkan payment URL.
                     */
                    'payment_url' =>
                        null,

                    'status' =>
                        Transaction::STATUS_PAID,

                    'paid_at' =>
                        now(),

                    'metadata_json' =>
                        $metadata,
                ])->save();

                /*
                |--------------------------------------------------------------------------
                | CREATE TRANSACTION LOG
                |--------------------------------------------------------------------------
                |
                | Struktur ini mengikuti tabel transaction_logs pada source
                | terbaru:
                |
                | - event
                | - from_status
                | - to_status
                | - message
                | - context_json
                |
                */

                $lockedTransaction
                    ->logs()
                    ->create([
                        'event' =>
                            'wallet_payment_paid',

                        'from_status' =>
                            $oldStatus,

                        'to_status' =>
                            Transaction::STATUS_PAID,

                        'message' =>
                            'Pembayaran transaksi berhasil diterima menggunakan saldo wallet.',

                        'context_json' => [
                            'payment_method' =>
                                Transaction::PAYMENT_METHOD_WALLET,

                            'wallet_transaction_id' =>
                                $walletTransaction
                                    ->id,

                            'amount' =>
                                $totalPrice,

                            'balance_before' =>
                                (float) $walletTransaction
                                    ->balance_before,

                            'balance_after' =>
                                (float) $walletTransaction
                                    ->balance_after,
                        ],
                    ]);

                /*
                |--------------------------------------------------------------------------
                | CREATE CUSTOMER NOTIFICATION
                |--------------------------------------------------------------------------
                */

                $lockedUser->notify(
                    new SystemMessageNotification(
                        title:
                            'Pembayaran Wallet Berhasil',

                        message:
                            'Pembayaran transaksi '
                            .$lockedTransaction
                                ->invoice_code
                            .' sebesar '
                            .$this->formatRupiah(
                                $totalPrice
                            )
                            .' berhasil dipotong dari saldo wallet Anda. Pesanan akan segera diproses.',

                        notificationType:
                            'success',

                        actionUrl:
                            route(
                                'dashboard.transactions.show',
                                $lockedTransaction
                            ),

                        actionLabel:
                            'Lihat Detail Transaksi',

                        icon:
                            '💰',
                    )
                );

                return $lockedTransaction
                    ->fresh([
                        'game.category',
                        'product',
                        'paymentMethod',
                        'payment',
                        'walletTransaction',
                        'voucher',
                        'voucherRedemption',
                        'logs',
                    ]);
            }
        );
    }

    /**
     * Mengambil metadata transaksi secara aman.
     *
     * @return array<string, mixed>
     */
    private function transactionMetadata(
        Transaction $transaction
    ): array {
        return is_array(
            $transaction->metadata_json
        )
            ? $transaction->metadata_json
            : [];
    }

    /**
     * Menampilkan nominal rupiah.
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
