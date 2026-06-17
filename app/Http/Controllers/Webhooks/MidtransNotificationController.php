<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\MidtransNotificationService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class MidtransNotificationController extends Controller
{
    /**
     * Menerima HTTP notification pembayaran top up dari Midtrans.
     *
     * Route webhook tidak memakai auth dan CSRF karena request dikirim
     * langsung oleh server Midtrans. Keamanan request diverifikasi oleh
     * MidtransNotificationService menggunakan signature_key SHA-512.
     */
    public function __invoke(
        Request $request,
        MidtransNotificationService $midtransNotificationService
    ): JsonResponse {
        $payload = $request->all();

        try {
            $transaction = $midtransNotificationService->process(
                payload:
                    $payload,
            );

            Log::info(
                'Webhook Midtrans top up berhasil diproses.',
                array_merge(
                    $this->safeRequestContext(
                        request:
                            $request,

                        payload:
                            $payload,
                    ),
                    [
                        'local_transaction_id' =>
                            $transaction->id,

                        'invoice_code' =>
                            $transaction->invoice_code,

                        'local_transaction_status' =>
                            $transaction->status,
                    ]
                )
            );

            return response()->json([
                'message' =>
                    'Webhook Midtrans berhasil diproses.',

                'data' => [
                    'invoice_code' =>
                        $transaction->invoice_code,

                    'status' =>
                        $transaction->status,
                ],
            ]);
        } catch (
            AuthorizationException $exception
        ) {
            /**
             * Signature webhook salah atau tidak cocok dengan Server Key.
             *
             * Jangan kirim detail signature atau credential ke response.
             */
            Log::warning(
                'Webhook Midtrans top up ditolak karena signature tidak valid.',
                $this->safeRequestContext(
                    request:
                        $request,

                    payload:
                        $payload,
                )
            );

            return response()->json(
                [
                    'message' =>
                        'Webhook Midtrans tidak terotorisasi.',
                ],
                403
            );
        } catch (
            ValidationException $exception
        ) {
            /**
             * Contoh kondisi:
             *
             * - order_id kosong
             * - currency bukan IDR
             * - invoice lokal tidak ditemukan
             * - gross_amount berbeda dengan database
             * - payment record tidak tersedia
             */
            Log::warning(
                'Webhook Midtrans top up belum dapat diproses karena payload tidak valid.',
                array_merge(
                    $this->safeRequestContext(
                        request:
                            $request,

                        payload:
                            $payload,
                    ),
                    [
                        'validation_errors' =>
                            $exception->errors(),
                    ]
                )
            );

            return response()->json(
                [
                    'message' =>
                        'Payload webhook Midtrans belum valid.',

                    'errors' =>
                        $exception->errors(),
                ],
                422
            );
        } catch (
            Throwable $exception
        ) {
            /**
             * Error internal dicatat pada:
             *
             * storage/logs/laravel.log
             *
             * Jangan tampilkan stack trace atau detail database kepada
             * server eksternal.
             */
            report(
                $exception
            );

            Log::error(
                'Webhook Midtrans top up gagal diproses karena error internal.',
                array_merge(
                    $this->safeRequestContext(
                        request:
                            $request,

                        payload:
                            $payload,
                    ),
                    [
                        'exception' =>
                            $exception::class,
                    ]
                )
            );

            return response()->json(
                [
                    'message' =>
                        'Webhook Midtrans belum dapat diproses karena terjadi kesalahan internal.',
                ],
                500
            );
        }
    }

    /**
     * Menyiapkan context log yang aman.
     *
     * signature_key sengaja tidak pernah dicatat ke log.
     *
     * Data customer juga tidak dimasukkan karena tidak diperlukan untuk
     * melakukan troubleshooting webhook.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function safeRequestContext(
        Request $request,
        array $payload
    ): array {
        return [
            'request_id' =>
                $request->header(
                    'X-Request-ID'
                ),

            'ip_address' =>
                $request->ip(),

            'order_id' =>
                $this->nullableTrimmedString(
                    $payload['order_id']
                    ??
                    null
                ),

            'midtrans_transaction_id' =>
                $this->nullableTrimmedString(
                    $payload['transaction_id']
                    ??
                    null
                ),

            'transaction_status' =>
                $this->nullableTrimmedString(
                    $payload['transaction_status']
                    ??
                    null
                ),

            'status_code' =>
                $this->nullableTrimmedString(
                    $payload['status_code']
                    ??
                    null
                ),

            'gross_amount' =>
                $this->nullableTrimmedString(
                    $payload['gross_amount']
                    ??
                    null
                ),

            'currency' =>
                $this->nullableTrimmedString(
                    $payload['currency']
                    ??
                    null
                ),

            'payment_type' =>
                $this->nullableTrimmedString(
                    $payload['payment_type']
                    ??
                    null
                ),

            'fraud_status' =>
                $this->nullableTrimmedString(
                    $payload['fraud_status']
                    ??
                    null
                ),
        ];
    }

    /**
     * Menormalkan string opsional untuk log.
     */
    private function nullableTrimmedString(
        mixed $value
    ): ?string {
        $value = trim(
            (string) $value
        );

        return $value !== ''
            ? $value
            : null;
    }
}
