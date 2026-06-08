<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class MidtransService
{
    /**
     * Menguji koneksi Midtrans.
     *
     * Pengujian memakai order ID acak tanpa membuat pembayaran.
     *
     * @return array{
     *     success: bool,
     *     message: string,
     *     details: array<string, mixed>
     * }
     */
    public function testConnection(
        ApiIntegration $integration
    ): array {
        $serverKey = $this->resolveServerKey(
            $integration
        );

        $timeoutSeconds = $this->resolveTimeout(
            $integration
        );

        $testOrderId = 'IBAYSTORE-CONNECTION-TEST-'
            .Str::upper(
                Str::random(12)
            );

        $url = $integration
            ->midtransBaseUrl()
            .'/v2/'
            .$testOrderId
            .'/status';

        try {
            $response = Http::acceptJson()
                ->withBasicAuth(
                    $serverKey,
                    ''
                )
                ->timeout(
                    $timeoutSeconds
                )
                ->get(
                    $url
                );
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke server Midtrans: '
                .$exception->getMessage()
            );
        }

        if (
            in_array(
                $response->status(),
                [
                    401,
                    403,
                ],
                true
            )
        ) {
            return [
                'success' => false,

                'message' => 'Credential Midtrans ditolak. Periksa kembali Server Key dan mode environment.',

                'details' => [
                    'http_status' => $response->status(),
                    'environment' => $integration->environmentLabel(),
                ],
            ];
        }

        return [
            'success' => true,

            'message' => 'Server Midtrans berhasil merespons. Credential server-side tidak ditolak.',

            'details' => [
                'http_status' => $response->status(),
                'environment' => $integration->environmentLabel(),
            ],
        ];
    }

    /**
     * Membuat Snap Token dan redirect URL.
     *
     * @throws Throwable
     */
    public function createSnapTransaction(
        Transaction $transaction
    ): Transaction {
        $transaction->loadMissing([
            'game',
            'product',
            'paymentMethod',
            'payment',
        ]);

        $integration = $this->resolveActiveIntegration();

        $serverKey = $this->resolveServerKey(
            $integration
        );

        $timeoutSeconds = $this->resolveTimeout(
            $integration
        );

        if (! $transaction->payment) {
            throw new RuntimeException(
                'Payment record untuk invoice tidak ditemukan.'
            );
        }

        if (
            $transaction->paymentMethod?->provider
            !== ApiIntegration::SERVICE_MIDTRANS
        ) {
            throw new RuntimeException(
                'Metode pembayaran invoice ini tidak menggunakan Midtrans.'
            );
        }

        /**
         * Jangan membuat Snap Token baru apabila token lama masih tersedia.
         */
        if (
            filled($transaction->payment_url) &&
            filled($transaction->payment->payment_url) &&
            filled($transaction->payment->provider_reference)
        ) {
            return $transaction;
        }

        $payload = $this->buildSnapPayload(
            $transaction
        );

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withBasicAuth(
                    $serverKey,
                    ''
                )
                ->timeout(
                    $timeoutSeconds
                )
                ->post(
                    $integration->midtransSnapTransactionUrl(),
                    $payload
                );
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Tidak dapat menghubungi server Midtrans: '
                .$exception->getMessage()
            );
        }

        $this->ensureSnapResponseIsValid(
            $response
        );

        $snapToken = trim(
            (string) $response->json('token')
        );

        $redirectUrl = trim(
            (string) $response->json('redirect_url')
        );

        if (
            $snapToken === '' ||
            $redirectUrl === ''
        ) {
            throw new RuntimeException(
                'Respons Midtrans tidak memiliki Snap Token atau redirect URL.'
            );
        }

        DB::transaction(
            function () use (
                $transaction,
                $snapToken,
                $redirectUrl,
                $response
            ): void {
                $paymentMetadata = $transaction
                    ->payment
                    ->metadata_json
                    ?? [];

                $paymentMetadata['snap'] = [
                    'token' => $snapToken,
                    'redirect_url' => $redirectUrl,
                    'created_at' => now()->toIso8601String(),
                ];

                $paymentMetadata['last_snap_response'] =
                    $response->json();

                $transaction
                    ->payment
                    ->update([
                        'provider_reference' => $snapToken,
                        'payment_url' => $redirectUrl,
                        'metadata_json' => $paymentMetadata,
                    ]);

                $transaction->update([
                    'payment_url' => $redirectUrl,
                ]);

                $transaction
                    ->logs()
                    ->create([
                        'event' => 'midtrans_snap_created',
                        'from_status' => $transaction->status,
                        'to_status' => $transaction->status,
                        'message' => 'Snap Token Midtrans berhasil dibuat. Invoice siap dibayar.',
                        'context_json' => [
                            'provider' => 'midtrans',
                            'has_payment_url' => true,
                        ],
                    ]);
            }
        );

        return $transaction->fresh([
            'game.category',
            'product',
            'paymentMethod',
            'payment',
            'logs',
        ]);
    }

    /**
     * Memproses notification webhook Midtrans.
     *
     * Webhook memerlukan validasi signature karena request berasal
     * dari luar aplikasi.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function handleNotification(
        array $payload
    ): Transaction {
        $integration = $this->resolveIntegration();

        $serverKey = $this->resolveServerKey(
            $integration
        );

        $orderId = trim(
            (string) (
                $payload['order_id']
                ?? ''
            )
        );

        $statusCode = trim(
            (string) (
                $payload['status_code']
                ?? ''
            )
        );

        $grossAmount = trim(
            (string) (
                $payload['gross_amount']
                ?? ''
            )
        );

        $signatureKey = trim(
            (string) (
                $payload['signature_key']
                ?? ''
            )
        );

        $midtransStatus = trim(
            (string) (
                $payload['transaction_status']
                ?? ''
            )
        );

        if (
            $orderId === '' ||
            $statusCode === '' ||
            $grossAmount === '' ||
            $signatureKey === '' ||
            $midtransStatus === ''
        ) {
            throw new RuntimeException(
                'Payload webhook Midtrans tidak lengkap.'
            );
        }

        $this->verifySignature(
            orderId: $orderId,
            statusCode: $statusCode,
            grossAmount: $grossAmount,
            signatureKey: $signatureKey,
            serverKey: $serverKey,
        );

        return $this->applyMidtransStatus(
            payload: $payload,
            source: 'webhook',
        );
    }

    /**
     * Sinkronisasi status transaksi secara manual melalui Midtrans Core API.
     *
     * GET Status API menggunakan komunikasi server-to-server dengan
     * Basic Auth. Respons tidak memerlukan signature webhook karena
     * data diambil langsung oleh backend dari endpoint resmi Midtrans.
     *
     * @throws Throwable
     */
    public function syncTransactionStatus(
        Transaction $transaction
    ): Transaction {
        $transaction->loadMissing([
            'payment',
            'paymentMethod',
        ]);

        if (! $transaction->payment) {
            throw new RuntimeException(
                'Payment record lokal tidak ditemukan.'
            );
        }

        if (
            $transaction->paymentMethod?->provider
            !== ApiIntegration::SERVICE_MIDTRANS
        ) {
            throw new RuntimeException(
                'Transaksi ini tidak menggunakan metode pembayaran Midtrans.'
            );
        }

        $payload = $this->getTransactionStatus(
            $transaction->invoice_code
        );

        return $this->applyMidtransStatus(
            payload: $payload,
            source: 'admin_sync',
        );
    }

    /**
     * Mengambil status transaksi dari Core API Midtrans.
     *
     * @return array<string, mixed>
     */
    public function getTransactionStatus(
        string $invoiceCode
    ): array {
        $integration = $this->resolveActiveIntegration();

        $serverKey = $this->resolveServerKey(
            $integration
        );

        $timeoutSeconds = $this->resolveTimeout(
            $integration
        );

        $url = $integration
            ->midtransBaseUrl()
            .'/v2/'
            .urlencode($invoiceCode)
            .'/status';

        try {
            $response = Http::acceptJson()
                ->withBasicAuth(
                    $serverKey,
                    ''
                )
                ->timeout(
                    $timeoutSeconds
                )
                ->get(
                    $url
                );
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Tidak dapat mengambil status Midtrans: '
                .$exception->getMessage()
            );
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                'Midtrans mengembalikan HTTP '
                .$response->status()
                .': '
                .$this->extractResponseMessage(
                    $response
                )
            );
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            throw new RuntimeException(
                'Respons status Midtrans tidak valid.'
            );
        }

        return $payload;
    }

    /**
     * Memperbarui payment record, transaksi, dan timeline berdasarkan
     * payload status Midtrans.
     *
     * Method ini digunakan oleh webhook dan sinkronisasi manual.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    private function applyMidtransStatus(
        array $payload,
        string $source
    ): Transaction {
        $orderId = trim(
            (string) (
                $payload['order_id']
                ?? ''
            )
        );

        $grossAmount = trim(
            (string) (
                $payload['gross_amount']
                ?? ''
            )
        );

        $midtransStatus = trim(
            (string) (
                $payload['transaction_status']
                ?? ''
            )
        );

        if (
            $orderId === '' ||
            $grossAmount === '' ||
            $midtransStatus === ''
        ) {
            throw new RuntimeException(
                'Respons status Midtrans tidak lengkap.'
            );
        }

        return DB::transaction(
            function () use (
                $payload,
                $source,
                $orderId,
                $grossAmount,
                $midtransStatus
            ): Transaction {
                $transaction = Transaction::query()
                    ->with([
                        'payment',
                    ])
                    ->where(
                        'invoice_code',
                        $orderId
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $transaction) {
                    throw new RuntimeException(
                        'Invoice lokal tidak ditemukan.'
                    );
                }

                if (! $transaction->payment) {
                    throw new RuntimeException(
                        'Payment record lokal tidak ditemukan.'
                    );
                }

                $this->verifyGrossAmount(
                    transaction: $transaction,
                    grossAmount: $grossAmount,
                );

                $oldTransactionStatus =
                    $transaction->status;

                $oldPaymentStatus =
                    $transaction->payment->status;

                $newPaymentStatus =
                    $this->resolvePaymentStatus(
                        $midtransStatus
                    );

                $newTransactionStatus =
                    $this->resolveTransactionStatus(
                        currentStatus: $oldTransactionStatus,
                        paymentStatus: $newPaymentStatus,
                    );

                $paidAt = $this->shouldFillPaidAt(
                    $newPaymentStatus
                )
                    ? (
                        $transaction->payment->paid_at
                        ?? now()
                    )
                    : $transaction->payment->paid_at;

                $paymentMetadata = $transaction
                    ->payment
                    ->metadata_json
                    ?? [];

                $paymentMetadata['last_midtrans_status'] =
                    $payload;

                $paymentMetadata['last_midtrans_status_at'] =
                    now()->toIso8601String();

                $paymentMetadata['last_midtrans_status_source'] =
                    $source;

                $transaction
                    ->payment
                    ->update([
                        'provider_transaction_id' =>
                            $payload['transaction_id']
                            ?? $transaction
                                ->payment
                                ->provider_transaction_id,

                        'status' => $newPaymentStatus,

                        'paid_at' => $paidAt,

                        'metadata_json' => $paymentMetadata,
                    ]);

                $transactionPayload = [
                    'status' => $newTransactionStatus,
                ];

                if (
                    $this->shouldFillPaidAt(
                        $newPaymentStatus
                    ) &&
                    ! $transaction->paid_at
                ) {
                    $transactionPayload['paid_at'] =
                        now();
                }

                $transaction->update(
                    $transactionPayload
                );

                /**
                 * Log tetap dicatat pada sync manual agar admin mengetahui
                 * bahwa status sudah dicek langsung ke Midtrans.
                 */
                $transaction
                    ->logs()
                    ->create([
                        'event' => $source === 'webhook'
                            ? 'midtrans_notification_received'
                            : 'midtrans_status_synced',

                        'from_status' =>
                            $oldTransactionStatus,

                        'to_status' =>
                            $newTransactionStatus,

                        'message' =>
                            $this->buildStatusMessage(
                                source: $source,
                                midtransStatus: $midtransStatus,
                                transactionStatus: $newTransactionStatus,
                                changed:
                                    $oldTransactionStatus
                                        !== $newTransactionStatus ||
                                    $oldPaymentStatus
                                        !== $newPaymentStatus,
                            ),

                        'context_json' => [
                            'provider' => 'midtrans',
                            'source' => $source,

                            'midtrans_transaction_status' =>
                                $midtransStatus,

                            'payment_status_before' =>
                                $oldPaymentStatus,

                            'payment_status_after' =>
                                $newPaymentStatus,

                            'payment_type' =>
                                $payload['payment_type']
                                ?? null,

                            'fraud_status' =>
                                $payload['fraud_status']
                                ?? null,
                        ],
                    ]);

                return $transaction->fresh([
                    'game.category',
                    'product',
                    'paymentMethod',
                    'payment',
                    'logs',
                ]);
            }
        );
    }

    /**
     * Menyiapkan payload Snap.
     *
     * @return array<string, mixed>
     */
    private function buildSnapPayload(
        Transaction $transaction
    ): array {
        $subtotal = (int) round(
            (float) $transaction->subtotal
        );

        $adminFee = (int) round(
            (float) $transaction->admin_fee
        );

        $totalPrice = (int) round(
            (float) $transaction->total_price
        );

        $itemDetails = [
            [
                'id' => $transaction->product?->sku
                    ?? 'PRODUCT-'.$transaction->product_id,

                'price' => $subtotal,
                'quantity' => 1,

                'name' => Str::limit(
                    $transaction->product?->name
                    ?? 'Top Up Game',
                    50,
                    ''
                ),
            ],
        ];

        if ($adminFee > 0) {
            $itemDetails[] = [
                'id' => 'ADMIN-FEE',
                'price' => $adminFee,
                'quantity' => 1,
                'name' => 'Biaya Admin',
            ];
        }

        $discountAmount = (int) round(
            (float) $transaction->discount_amount
        );

        if ($discountAmount > 0) {
            $itemDetails[] = [
                'id' => 'DISCOUNT',
                'price' => -$discountAmount,
                'quantity' => 1,
                'name' => 'Diskon',
            ];
        }

        return [
            'transaction_details' => [
                'order_id' => $transaction->invoice_code,
                'gross_amount' => $totalPrice,
            ],

            'item_details' => $itemDetails,

            'customer_details' => [
                'email' => $transaction->customer_email,
            ],

            'expiry' => [
                'unit' => 'hours',
                'duration' => 24,
            ],
        ];
    }

    /**
     * Memastikan respons Snap valid.
     */
    private function ensureSnapResponseIsValid(
        Response $response
    ): void {
        if ($response->successful()) {
            return;
        }

        throw new RuntimeException(
            'Midtrans gagal membuat Snap Token. HTTP '
            .$response->status()
            .': '
            .$this->extractResponseMessage(
                $response
            )
        );
    }

    /**
     * Memverifikasi signature webhook.
     *
     * Formula:
     * SHA512(order_id + status_code + gross_amount + Server Key)
     */
    private function verifySignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey,
        string $serverKey
    ): void {
        $expectedSignature = hash(
            'sha512',
            $orderId
            .$statusCode
            .$grossAmount
            .$serverKey
        );

        if (
            ! hash_equals(
                $expectedSignature,
                $signatureKey
            )
        ) {
            throw new RuntimeException(
                'Signature webhook Midtrans tidak valid.'
            );
        }
    }

    /**
     * Memastikan nominal Midtrans sesuai dengan invoice lokal.
     */
    private function verifyGrossAmount(
        Transaction $transaction,
        string $grossAmount
    ): void {
        $expectedAmount = number_format(
            (float) $transaction->total_price,
            2,
            '.',
            ''
        );

        $receivedAmount = number_format(
            (float) $grossAmount,
            2,
            '.',
            ''
        );

        if (
            ! hash_equals(
                $expectedAmount,
                $receivedAmount
            )
        ) {
            throw new RuntimeException(
                'Nominal Midtrans tidak sesuai dengan total invoice.'
            );
        }
    }

    /**
     * Mapping transaction_status Midtrans ke payment record lokal.
     */
    private function resolvePaymentStatus(
        string $midtransStatus
    ): string {
        return match ($midtransStatus) {
            'capture',
            'settlement' => Payment::STATUS_PAID,

            'pending' => Payment::STATUS_PENDING,

            'deny' => Payment::STATUS_FAILED,

            'expire' => Payment::STATUS_EXPIRED,

            'cancel' => Payment::STATUS_CANCELLED,

            'refund',
            'partial_refund' => Payment::STATUS_REFUNDED,

            default => Payment::STATUS_PENDING,
        };
    }

    /**
     * Mapping payment status ke status transaksi lokal.
     *
     * Status top up processing dan success tidak dikembalikan menjadi paid.
     */
    private function resolveTransactionStatus(
        string $currentStatus,
        string $paymentStatus
    ): string {
        if (
            in_array(
                $currentStatus,
                [
                    Transaction::STATUS_PROCESSING,
                    Transaction::STATUS_SUCCESS,
                ],
                true
            ) &&
            $paymentStatus === Payment::STATUS_PAID
        ) {
            return $currentStatus;
        }

        return match ($paymentStatus) {
            Payment::STATUS_PAID =>
                Transaction::STATUS_PAID,

            Payment::STATUS_FAILED =>
                Transaction::STATUS_FAILED,

            Payment::STATUS_EXPIRED =>
                Transaction::STATUS_EXPIRED,

            Payment::STATUS_CANCELLED =>
                Transaction::STATUS_CANCELLED,

            Payment::STATUS_REFUNDED =>
                Transaction::STATUS_REFUNDED,

            default =>
                Transaction::STATUS_PENDING,
        };
    }

    /**
     * Memeriksa kebutuhan timestamp pembayaran.
     */
    private function shouldFillPaidAt(
        string $paymentStatus
    ): bool {
        return $paymentStatus
            === Payment::STATUS_PAID;
    }

    /**
     * Menyiapkan pesan timeline.
     */
    private function buildStatusMessage(
        string $source,
        string $midtransStatus,
        string $transactionStatus,
        bool $changed
    ): string {
        if (! $changed) {
            return $source === 'admin_sync'
                ? 'Sinkronisasi manual selesai. Status lokal sudah sesuai dengan status terbaru Midtrans.'
                : 'Webhook Midtrans diterima tanpa perubahan status.';
        }

        $prefix = $source === 'admin_sync'
            ? 'Sinkronisasi manual Midtrans selesai. '
            : '';

        return $prefix.match ($transactionStatus) {
            Transaction::STATUS_PAID =>
                'Pembayaran berhasil diverifikasi melalui Midtrans.',

            Transaction::STATUS_FAILED =>
                'Pembayaran ditolak atau gagal diproses oleh Midtrans.',

            Transaction::STATUS_EXPIRED =>
                'Batas waktu pembayaran Midtrans telah berakhir.',

            Transaction::STATUS_CANCELLED =>
                'Pembayaran dibatalkan pada Midtrans.',

            Transaction::STATUS_REFUNDED =>
                'Pembayaran berstatus refund pada Midtrans.',

            default =>
                'Midtrans mengembalikan status '
                .$midtransStatus
                .'.',
        };
    }

    /**
     * Mengambil konfigurasi Midtrans aktif.
     */
    private function resolveActiveIntegration(): ApiIntegration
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
            throw new RuntimeException(
                'Integrasi Midtrans belum diaktifkan oleh super admin.'
            );
        }

        return $integration;
    }

    /**
     * Mengambil konfigurasi Midtrans tanpa mensyaratkan status aktif.
     *
     * Webhook invoice lama tetap harus dapat diproses.
     */
    private function resolveIntegration(): ApiIntegration
    {
        $integration = ApiIntegration::query()
            ->where(
                'service',
                ApiIntegration::SERVICE_MIDTRANS
            )
            ->first();

        if (! $integration) {
            throw new RuntimeException(
                'Konfigurasi Midtrans tidak ditemukan.'
            );
        }

        return $integration;
    }

    /**
     * Mengambil Server Key terenkripsi.
     */
    private function resolveServerKey(
        ApiIntegration $integration
    ): string {
        $serverKey = trim(
            (string) $integration->credential(
                'server_key'
            )
        );

        if ($serverKey === '') {
            throw new RuntimeException(
                'Midtrans Server Key belum diisi.'
            );
        }

        return $serverKey;
    }

    /**
     * Mengambil timeout API.
     */
    private function resolveTimeout(
        ApiIntegration $integration
    ): int {
        return (int) (
            $integration->options['timeout_seconds']
            ?? 20
        );
    }

    /**
     * Mengambil pesan error Midtrans dengan aman.
     */
    private function extractResponseMessage(
        Response $response
    ): string {
        $message =
            $response->json('error_messages.0')
            ?? $response->json('status_message')
            ?? $response->body();

        return Str::limit(
            (string) $message,
            500
        );
    }
}