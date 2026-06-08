<?php

namespace App\Services;

use App\Models\ApiIntegration;
use RuntimeException;
use Throwable;

class ApiIntegrationTestService
{
    /**
     * Service tester di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly MidtransService $midtransService,
        private readonly DigiflazzService $digiflazzService,
    ) {
    }

    /**
     * Menjalankan test connection sesuai service.
     *
     * @return array{
     *     success: bool,
     *     message: string,
     *     details: array<string, mixed>
     * }
     */
    public function test(
        ApiIntegration $integration
    ): array {
        try {
            return match ($integration->service) {
                ApiIntegration::SERVICE_MIDTRANS =>
                    $this
                        ->midtransService
                        ->testConnection(
                            $integration
                        ),

                ApiIntegration::SERVICE_DIGIFLAZZ =>
                    $this
                        ->digiflazzService
                        ->testConnection(
                            $integration
                        ),

                default => throw new RuntimeException(
                    'Service API tidak didukung.'
                ),
            };
        } catch (Throwable $exception) {
            return [
                'success' => false,

                'message' => $exception->getMessage(),

                'details' => [],
            ];
        }
    }
}
