<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\WalletDeposit;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class WalletDepositMidtransService
{
    /**
     * Meminta Snap Token deposit wallet kepada Midtrans.
     *
     * Server Key hanya digunakan pada backend dan tidak pernah
     * dikirim ke browser.
     *
     * Customer akan membayar melalui popup Snap JS sehingga tetap
     * berada pada halaman website.
     *
     * Payment URL tetap disimpan sebagai fallback jika popup tidak
     * dapat dibuka pada perangkat tertentu.
     *
     * @return array{
     *     snap_token: string,
     *     payment_url: string|null
     * }
     *
     * @throws ValidationException
     */
    public function createSnapTransaction(
        WalletDeposit $walletDeposit
    ): array {
        /**
         * Pastikan relasi user tersedia sebelum membangun payload.
         */
        $walletDeposit->loadMissing(
            'user'
        );

        if (! $walletDeposit->user) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Customer pemilik invoice deposit tidak ditemukan.',
            ]);
        }

        /**
         * Snap Token hanya boleh dibuat untuk invoice pending.
         */
        if (! $walletDeposit->isPending()) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Snap Token hanya dapat dibuat untuk invoice deposit yang masih menunggu pembayaran.',
            ]);
        }

        /**
         * Jangan membuat token baru untuk invoice yang sudah
         * melewati batas pembayaran.
         */
        if ($walletDeposit->isExpired()) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Invoice deposit telah melewati batas pembayaran.',
            ]);
        }

        /**
         * Ambil konfigurasi Midtrans aktif dari database.
         */
        $integration =
            $this->activeIntegration();

        $serverKey = trim(
            (string) $integration->credential(
                'server_key'
            )
        );

        if (
            $serverKey
            ===
            ''
        ) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Server Key Midtrans belum dikonfigurasi.',
            ]);
        }

        /**
         * Endpoint Snap mengikuti environment integrasi.
         *
         * Sandbox:
         * https://app.sandbox.midtrans.com/snap/v1/transactions
         *
         * Production:
         * https://app.midtrans.com/snap/v1/transactions
         */
        $endpoint =
            $integration
                ->midtransSnapTransactionUrl();

        /**
         * Webhook deposit wallet dipisahkan dari webhook top up game
         * dan webhook membership agar setiap service hanya menangani
         * tipe invoice yang sesuai.
         *
         * Route ini akan dibuat pada langkah berikutnya.
         */
        $notificationUrl = route(
            'webhooks.midtrans.wallet-deposit'
        );

        /**
         * Customer kembali ke detail invoice wallet jika proses
         * pembayaran selesai atau popup ditutup.
         *
         * Route ini akan dibuat pada langkah berikutnya.
         */
        $finishUrl = route(
            'dashboard.wallet.deposits.show',
            $walletDeposit
        );

        /**
         * Batas pembayaran invoice.
         *
         * Database menggunakan expires_at selama 24 jam.
         * Payload Snap juga dibuat eksplisit selama 24 jam agar
         * sinkron dengan database lokal.
         */
        $response = Http::timeout(
            20
        )
            ->retry(
                2,
                500
            )
            ->withBasicAuth(
                $serverKey,
                ''
            )
            ->acceptJson()
            ->asJson()
            ->withHeaders([
                /**
                 * Memaksa Midtrans mengirim webhook deposit ke
                 * endpoint khusus wallet deposit.
                 */
                'X-Override-Notification' =>
                    $notificationUrl,
            ])
            ->post(
                $endpoint,
                [
                    /*
                    |--------------------------------------------------------------------------
                    | TRANSACTION DETAILS
                    |--------------------------------------------------------------------------
                    */
                    'transaction_details' => [
                        'order_id' =>
                            $walletDeposit
                                ->invoice_code,

                        'gross_amount' =>
                            (int) round(
                                (float) $walletDeposit
                                    ->amount
                            ),
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | ITEM DETAILS
                    |--------------------------------------------------------------------------
                    |
                    | Midtrans menerima satu item deposit wallet.
                    |
                    */
                    'item_details' => [
                        [
                            'id' =>
                                'wallet-deposit-'
                                .$walletDeposit
                                    ->id,

                            'price' =>
                                (int) round(
                                    (float) $walletDeposit
                                        ->amount
                                ),

                            'quantity' =>
                                1,

                            'name' =>
                                'Deposit Saldo Wallet',
                        ],
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | CUSTOMER DETAILS
                    |--------------------------------------------------------------------------
                    */
                    'customer_details' => [
                        'first_name' =>
                            $walletDeposit
                                ->user
                                ->name,

                        'email' =>
                            $walletDeposit
                                ->user
                                ->email,
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | CALLBACKS
                    |--------------------------------------------------------------------------
                    |
                    | URL finish berguna sebagai fallback redirect.
                    | Pembayaran utama tetap memakai popup Snap JS.
                    |
                    */
                    'callbacks' => [
                        'finish' =>
                            $finishUrl,
                    ],

                    /*
                    |--------------------------------------------------------------------------
                    | EXPIRY
                    |--------------------------------------------------------------------------
                    */
                    'expiry' => [
                        'unit' =>
                            'hours',

                        'duration' =>
                            24,
                    ],
                ]
            );

        if (
            $response->failed()
        ) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Midtrans gagal membuat Snap Token deposit wallet. Periksa konfigurasi API dan koneksi internet.',
            ]);
        }

        $payload =
            $response->json();

        $snapToken = trim(
            (string) (
                $payload['token']
                ?? ''
            )
        );

        if (
            $snapToken
            ===
            ''
        ) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Midtrans tidak mengembalikan Snap Token deposit wallet.',
            ]);
        }

        return [
            'snap_token' =>
                $snapToken,

            'payment_url' =>
                isset(
                    $payload['redirect_url']
                )
                    ? (string) $payload[
                        'redirect_url'
                    ]
                    : null,
        ];
    }

    /**
     * Memverifikasi signature webhook Midtrans.
     *
     * Rumus signature Midtrans:
     *
     * SHA512(
     *     order_id
     *     + status_code
     *     + gross_amount
     *     + ServerKey
     * )
     *
     * Signature wajib diverifikasi sebelum sistem menambahkan saldo
     * wallet customer.
     *
     * @param array<string, mixed> $payload
     */
    public function verifySignature(
        array $payload
    ): bool {
        $integration =
            $this->activeIntegration();

        $serverKey = trim(
            (string) $integration->credential(
                'server_key'
            )
        );

        if (
            $serverKey
            ===
            ''
        ) {
            return false;
        }

        $expectedSignature = hash(
            'sha512',
            (
                (string) (
                    $payload['order_id']
                    ?? ''
                )
            )
            .(
                (string) (
                    $payload['status_code']
                    ?? ''
                )
            )
            .(
                (string) (
                    $payload['gross_amount']
                    ?? ''
                )
            )
            .$serverKey
        );

        $receivedSignature = trim(
            (string) (
                $payload['signature_key']
                ?? ''
            )
        );

        return $receivedSignature
            !==
            ''
            &&
            hash_equals(
                $expectedSignature,
                $receivedSignature
            );
    }

    /**
     * Mengambil Client Key Midtrans.
     *
     * Client Key aman ditampilkan pada browser karena digunakan oleh
     * Snap JS untuk membuka popup pembayaran.
     *
     * Server Key tidak boleh dikirim ke browser.
     *
     * @throws ValidationException
     */
    public function clientKey(): string
    {
        $clientKey = trim(
            (string) $this
                ->activeIntegration()
                ->credential(
                    'client_key'
                )
        );

        if (
            $clientKey
            ===
            ''
        ) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Client Key Midtrans belum dikonfigurasi.',
            ]);
        }

        return $clientKey;
    }

    /**
     * URL Snap JS sesuai environment Midtrans.
     *
     * Sandbox:
     * https://app.sandbox.midtrans.com/snap/snap.js
     *
     * Production:
     * https://app.midtrans.com/snap/snap.js
     */
    public function snapScriptUrl(): string
    {
        return $this
            ->activeIntegration()
            ->is_sandbox
                ? 'https://app.sandbox.midtrans.com/snap/snap.js'
                : 'https://app.midtrans.com/snap/snap.js';
    }

    /**
     * Mengambil konfigurasi Midtrans aktif dari database.
     *
     * Integrasi diatur melalui panel super admin.
     *
     * @throws ValidationException
     */
    private function activeIntegration(): ApiIntegration
    {
        $integration = ApiIntegration::query()
            ->where(
                'service',
                ApiIntegration::SERVICE_MIDTRANS
            )
            ->where(
                'is_active',
                true
            )
            ->first();

        if (! $integration) {
            throw ValidationException::withMessages([
                'wallet_deposit' =>
                    'Integrasi Midtrans belum diaktifkan oleh administrator.',
            ]);
        }

        return $integration;
    }
}
