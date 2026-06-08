<?php

namespace Database\Seeders;

use App\Models\ApiIntegration;
use Illuminate\Database\Seeder;

class ApiIntegrationSeeder extends Seeder
{
    /**
     * Membuat konfigurasi awal integrasi API.
     */
    public function run(): void
    {
        ApiIntegration::query()->updateOrCreate(
            [
                'service' => ApiIntegration::SERVICE_MIDTRANS,
            ],
            [
                'label' => 'Midtrans Payment Gateway',
                'options' => [
                    'timeout_seconds' => 20,
                ],
                'is_sandbox' => true,
                'is_active' => false,
            ]
        );

        ApiIntegration::query()->updateOrCreate(
            [
                'service' => ApiIntegration::SERVICE_DIGIFLAZZ,
            ],
            [
                'label' => 'Digiflazz Supplier API',
                'options' => [
                    'timeout_seconds' => 30,
                    'auto_sync' => false,
                    'sync_interval_minutes' => 60,
                ],
                'is_sandbox' => false,
                'is_active' => false,
            ]
        );
    }
}
