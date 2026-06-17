<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\MembershipOrder;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class MembershipMidtransService
{
    /**
     * Meminta Snap Token membership kepada Midtrans.
     *
     * Server Key hanya digunakan pada backend dan tidak pernah
     * dikirim menuju browser.
     *
     * @return array<string, string|null>
     */
    public function createSnapTransaction(
        MembershipOrder $order
    ): array {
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
                'membership' =>
                    'Server Key Midtrans belum dikonfigurasi.',
            ]);
        }

        $endpoint =
            $integration->is_sandbox
                ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                : 'https://app.midtrans.com/snap/v1/transactions';

        $notificationUrl = route(
            'webhooks.midtrans.membership'
        );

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
                 * Webhook membership dipisahkan dari webhook top up.
                 */
                'X-Override-Notification' =>
                    $notificationUrl,
            ])
            ->post(
                $endpoint,
                [
                    'transaction_details' => [
                        'order_id' =>
                            $order->invoice_code,

                        'gross_amount' =>
                            (int) round(
                                (float) $order->amount
                            ),
                    ],

                    'item_details' => [
                        [
                            'id' =>
                                'membership-plan-'
                                .$order
                                    ->membership_plan_id,

                            'price' =>
                                (int) round(
                                    (float) $order->amount
                                ),

                            'quantity' =>
                                1,

                            'name' =>
                                $order
                                    ->plan
                                    ->name,
                        ],
                    ],

                    'customer_details' => [
                        'first_name' =>
                            $order
                                ->user
                                ->name,

                        'email' =>
                            $order
                                ->user
                                ->email,
                    ],

                    'callbacks' => [
                        'finish' =>
                            route(
                                'dashboard.membership.orders.show',
                                $order
                            ),
                    ],

                    /**
                     * Default Midtrans Snap adalah 24 jam.
                     * Nilai ini dibuat eksplisit agar sinkron dengan database.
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
                'membership' =>
                    'Midtrans gagal membuat Snap Token membership. Periksa konfigurasi API dan koneksi internet.',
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
                'membership' =>
                    'Midtrans tidak mengembalikan Snap Token.',
            ]);
        }

        return [
            'snap_token' =>
                $snapToken,

            'payment_url' =>
                $payload['redirect_url']
                ?? null,
        ];
    }

    /**
     * Memverifikasi signature webhook Midtrans.
     *
     * Rumus:
     *
     * SHA512(order_id + status_code + gross_amount + ServerKey)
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

        $receivedSignature = (string) (
            $payload['signature_key']
            ?? ''
        );

        return $receivedSignature !== ''
            &&
            hash_equals(
                $expectedSignature,
                $receivedSignature
            );
    }

    /**
     * Client Key aman dikirim menuju browser untuk Snap JS.
     */
    public function clientKey(): string
    {
        return trim(
            (string) $this
                ->activeIntegration()
                ->credential(
                    'client_key'
                )
        );
    }

    /**
     * URL Snap JS sesuai environment.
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
     * Mengambil konfigurasi Midtrans aktif.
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
                'membership' =>
                    'Integrasi Midtrans belum diaktifkan oleh administrator.',
            ]);
        }

        return $integration;
    }
}
