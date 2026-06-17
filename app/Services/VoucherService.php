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
     * Voucher bersifat opsional.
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
         *
         * Checkout tetap dapat berjalan ketika kode voucher kosong.
         */
        if (
            $normalizedCode
            ===
            ''
        ) {
            return [
                'voucher' =>
                    null,

                'discount_amount' =>
                    0,

                'identity_type' =>
                    null,

                'identity_key' =>
                    null,

                'guest_email' =>
                    null,
            ];
        }

        $query = Voucher::query()
            ->where(
                'code',
                $normalizedCode
            );

        /**
         * Lock digunakan saat checkout final untuk mencegah
         * penggunaan kuota terakhir secara bersamaan.
         *
         * Preview voucher tidak perlu memakai lock.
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
            voucher:
                $voucher,

            user:
                $user,
        );

        if (
            $subtotal
            <
            (float) $voucher->min_purchase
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
            user:
                $user,

            customerEmail:
                $customerEmail,
        );

        /**
         * Periksa apakah voucher sudah pernah dipakai oleh identitas
         * customer yang sama.
         *
         * Akun login memakai identity_key stabil:
         *
         * user:{id}
         *
         * walaupun status akun berubah dari regular menjadi member.
         */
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
            'voucher' =>
                $voucher,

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
     * Menyimpan histori redemption voucher.
     *
     * Jalankan method ini di dalam database transaction yang sama
     * dengan pembuatan transaksi top up.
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
        $voucher = $evaluation[
            'voucher'
        ];

        /**
         * Tidak perlu mencatat redemption jika customer tidak
         * menggunakan voucher.
         */
        if (! $voucher instanceof Voucher) {
            return;
        }

        try {
            VoucherRedemption::query()
                ->create([
                    'voucher_id' =>
                        $voucher->id,

                    'transaction_id' =>
                        $transaction->id,

                    'user_id' =>
                        $user?->id,

                    'identity_type' =>
                        $evaluation[
                            'identity_type'
                        ],

                    'identity_key' =>
                        $evaluation[
                            'identity_key'
                        ],

                    'guest_email' =>
                        $evaluation[
                            'guest_email'
                        ],

                    'discount_amount' =>
                        $evaluation[
                            'discount_amount'
                        ],

                    'redeemed_at' =>
                        now(),
                ]);

            $voucher->increment(
                'used_count'
            );
        } catch (
            QueryException $exception
        ) {
            /**
             * PostgreSQL memakai SQLSTATE 23505 untuk unique violation.
             *
             * Unique constraint menjadi lapisan keamanan tambahan
             * apabila dua request checkout masuk hampir bersamaan.
             */
            if (
                (string) $exception->getCode()
                !==
                '23505'
            ) {
                throw $exception;
            }

            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini sudah pernah digunakan oleh customer tersebut.',
            ]);
        }
    }

    /**
     * Memastikan voucher sesuai dengan target customer.
     *
     * Audience:
     *
     * - all    : guest, user login, dan member
     * - guest  : hanya pengunjung tanpa login
     * - user   : seluruh akun login, termasuk member
     * - member : hanya akun dengan membership aktif
     *
     * @throws ValidationException
     */
    private function validateAudience(
        Voucher $voucher,
        ?User $user
    ): void {
        if (
            $voucher->audience
            ===
            Voucher::AUDIENCE_GUEST
            &&
            $user !== null
        ) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini hanya dapat digunakan oleh guest tanpa login.',
            ]);
        }

        if (
            $voucher->audience
            ===
            Voucher::AUDIENCE_USER
            &&
            $user === null
        ) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini hanya dapat digunakan setelah login.',
            ]);
        }

        if (
            $voucher->audience
            ===
            Voucher::AUDIENCE_MEMBER
            &&
            (
                $user === null
                ||
                ! $user->isMemberActive()
            )
        ) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher ini hanya dapat digunakan oleh akun member aktif.',
            ]);
        }

        /**
         * Super admin hanya membuka dashboard customer untuk preview.
         *
         * Voucher member tidak boleh digunakan oleh super admin
         * melalui mode preview.
         */
        if (
            $voucher->audience
            ===
            Voucher::AUDIENCE_MEMBER
            &&
            $user?->hasRole(
                'super_admin'
            )
        ) {
            throw ValidationException::withMessages([
                'voucher_code' =>
                    'Voucher member tidak dapat digunakan dalam mode preview super admin.',
            ]);
        }
    }

    /**
     * Menentukan identitas customer untuk pembatasan penggunaan voucher.
     *
     * Guest:
     *
     * guest:email@example.com
     *
     * Akun login regular:
     *
     * user:15
     *
     * Akun login member:
     *
     * user:15
     *
     * Identity key akun login harus stabil agar voucher tidak dapat
     * digunakan ulang setelah akun upgrade menjadi member.
     *
     * identity_type tetap mencatat apakah voucher dipakai ketika akun
     * berstatus regular user atau member.
     *
     * @return array{
     *     identity_type: string,
     *     identity_key: string,
     *     guest_email: string|null
     * }
     *
     * @throws ValidationException
     */
    private function resolveIdentity(
        ?User $user,
        string $customerEmail
    ): array {
        if ($user !== null) {
            return [
                'identity_type' =>
                    $user->isMemberActive()
                        ? VoucherRedemption::IDENTITY_MEMBER
                        : VoucherRedemption::IDENTITY_USER,

                /**
                 * Jangan mengubah identity_key menjadi member:{id}.
                 *
                 * Identitas akun login harus selalu stabil.
                 */
                'identity_key' =>
                    'user:'
                    .$user->id,

                'guest_email' =>
                    null,
            ];
        }

        $normalizedEmail = Str::lower(
            trim(
                $customerEmail
            )
        );

        if (
            $normalizedEmail
            ===
            ''
        ) {
            throw ValidationException::withMessages([
                'customer_email' =>
                    'Email wajib diisi untuk menggunakan voucher sebagai guest.',
            ]);
        }

        return [
            'identity_type' =>
                VoucherRedemption::IDENTITY_GUEST,

            'identity_key' =>
                'guest:'
                .$normalizedEmail,

            'guest_email' =>
                $normalizedEmail,
        ];
    }
}
