<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    /**
     * Validasi voucher dan hitung diskon.
     *
     * Method ini dapat menerima kode kosong karena voucher bersifat opsional.
     *
     * @return array{
     *     voucher: Voucher|null,
     *     discount_amount: float,
     *     identity_type: string|null,
     *     identity_key: string|null,
     *     guest_email: string|null
     * }
     *
     * @throws ValidationException
     */
    public function evaluate(
        ?string $voucherCode,
        ?User $user,
        string $customerEmail,
        float $subtotal,
        bool $lockForUpdate = false
    ): array {
        $normalizedCode = Str::upper(
            trim(
                (string) $voucherCode
            )
        );

        /**
         * Voucher bersifat opsional.
         */
        if ($normalizedCode === '') {
            return [
                'voucher' => null,
                'discount_amount' => 0,
                'identity_type' => null,
                'identity_key' => null,
                'guest_email' => null,
            ];
        }

        $query = Voucher::query()
            ->where(
                'code',
                $normalizedCode
            );

        /**
         * Lock digunakan saat checkout agar satu slot voucher
         * tidak digunakan request paralel secara bersamaan.
         */
        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $voucher = $query->first();

        if (! $voucher) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Kode voucher tidak ditemukan.',
            ]);
        }

        if (! $voucher->isCurrentlyActive()) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher sudah tidak aktif atau berada di luar periode penggunaan.',
            ]);
        }

        if ($voucher->hasReachedUsageLimit()) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Kuota penggunaan voucher sudah habis.',
            ]);
        }

        $this->validateAudience(
            voucher: $voucher,
            user: $user,
        );

        if (
            $subtotal
            < (float) $voucher->min_purchase
        ) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Minimal pembelian untuk voucher ini adalah Rp '
                    .number_format(
                        (float) $voucher->min_purchase,
                        0,
                        ',',
                        '.'
                    )
                    .'.',
            ]);
        }

        $identity = $this->resolveIdentity(
            user: $user,
            customerEmail: $customerEmail,
        );

        $alreadyUsed = VoucherRedemption::query()
            ->where(
                'voucher_id',
                $voucher->id
            )
            ->where(
                'identity_key',
                $identity['identity_key']
            )
            ->exists();

        if ($alreadyUsed) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini hanya dapat digunakan satu kali oleh setiap customer.',
            ]);
        }

        return [
            'voucher' => $voucher,

            'discount_amount' =>
                $voucher->calculateDiscount(
                    $subtotal
                ),

            'identity_type' =>
                $identity['identity_type'],

            'identity_key' =>
                $identity['identity_key'],

            'guest_email' =>
                $identity['guest_email'],
        ];
    }

    /**
     * Menyimpan redemption setelah transaksi dibuat.
     *
     * Jalankan method ini di dalam database transaction yang sama
     * dengan penyimpanan transaksi.
     *
     * @param array{
     *     voucher: Voucher|null,
     *     discount_amount: float,
     *     identity_type: string|null,
     *     identity_key: string|null,
     *     guest_email: string|null
     * } $evaluation
     *
     * @throws ValidationException
     */
    public function recordRedemption(
        array $evaluation,
        Transaction $transaction,
        ?User $user
    ): void {
        $voucher = $evaluation['voucher'];

        if (! $voucher instanceof Voucher) {
            return;
        }

        try {
            VoucherRedemption::query()->create([
                'voucher_id' =>
                    $voucher->id,

                'transaction_id' =>
                    $transaction->id,

                'user_id' =>
                    $user?->id,

                'identity_type' =>
                    $evaluation['identity_type'],

                'identity_key' =>
                    $evaluation['identity_key'],

                'guest_email' =>
                    $evaluation['guest_email'],

                'discount_amount' =>
                    $evaluation['discount_amount'],

                'redeemed_at' =>
                    now(),
            ]);

            $voucher->increment(
                'used_count'
            );
        } catch (QueryException $exception) {
            /**
             * Unique index tetap menjadi pelindung terakhir
             * apabila dua request masuk hampir bersamaan.
             */
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini sudah pernah digunakan oleh customer tersebut.',
            ]);
        }
    }

    /**
     * Memastikan voucher sesuai target customer.
     *
     * @throws ValidationException
     */
    private function validateAudience(
        Voucher $voucher,
        ?User $user
    ): void {
        if (
            $voucher->audience
                === Voucher::AUDIENCE_GUEST &&
            $user !== null
        ) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini hanya dapat digunakan oleh guest tanpa login.',
            ]);
        }

        if (
            $voucher->audience
                === Voucher::AUDIENCE_USER &&
            $user === null
        ) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini hanya dapat digunakan setelah login.',
            ]);
        }
    }

    /**
     * Menentukan identitas pemakai voucher.
     *
     * User login:
     * user:{id}
     *
     * Guest:
     * guest:{email lowercase}
     *
     * @return array{
     *     identity_type: string,
     *     identity_key: string,
     *     guest_email: string|null
     * }
     */
    private function resolveIdentity(
        ?User $user,
        string $customerEmail
    ): array {
        if ($user !== null) {
            return [
                'identity_type' =>
                    VoucherRedemption::IDENTITY_USER,

                'identity_key' =>
                    'user:'.$user->id,

                'guest_email' =>
                    null,
            ];
        }

        $normalizedEmail = Str::lower(
            trim(
                $customerEmail
            )
        );

        return [
            'identity_type' =>
                VoucherRedemption::IDENTITY_GUEST,

            'identity_key' =>
                'guest:'.$normalizedEmail,

            'guest_email' =>
                $normalizedEmail,
        ];
    }
}