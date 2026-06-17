<?php

namespace Database\Seeders;

use App\Models\ApiIntegration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApiIntegrationSeeder extends Seeder
{
    /**
     * Membuat konfigurasi dasar provider API.
     *
     * Seeder aman dijalankan berulang kali:
     *
     * - credential yang sudah diisi tidak ditimpa
     * - webhook secret lama tidak dihapus
     * - status aktif tidak diubah
     * - environment lama tidak diubah
     * - option lama tetap dipertahankan
     */
    public function run(): void
    {
        DB::transaction(
            function (): void {
                $this->seedMidtrans();

                $this->seedDigiflazz();
            }
        );
    }

    /**
     * Membuat konfigurasi default Midtrans.
     */
    private function seedMidtrans(): void
    {
        $this->createOrCompleteIntegration(
            service:
                ApiIntegration::SERVICE_MIDTRANS,

            label:
                'Midtrans Payment Gateway',

            /**
             * Midtrans memakai sandbox secara default agar aman untuk
             * instalasi baru.
             */
            isSandbox:
                true,

            defaultOptions: [
                /**
                 * Timeout API dalam detik.
                 */
                'timeout_seconds' =>
                    20,

                /**
                 * Snap Checkout langsung aktif ketika credential
                 * sudah diisi dan integrasi diaktifkan oleh super admin.
                 */
                'snap_enabled' =>
                    true,

                /**
                 * Field berikut dipertahankan agar struktur options
                 * konsisten dengan panel.
                 *
                 * Midtrans tidak membutuhkan auto sync.
                 */
                'auto_sync' =>
                    false,

                'sync_interval_minutes' =>
                    60,
            ],
        );
    }

    /**
     * Membuat konfigurasi default Digiflazz.
     */
    private function seedDigiflazz(): void
    {
        $this->createOrCompleteIntegration(
            service:
                ApiIntegration::SERVICE_DIGIFLAZZ,

            label:
                'Digiflazz Supplier API',

            /**
             * Digiflazz menggunakan production API.
             */
            isSandbox:
                false,

            defaultOptions: [
                /**
                 * Timeout Digiflazz sedikit lebih panjang karena proses
                 * supplier dapat membutuhkan waktu lebih lama.
                 */
                'timeout_seconds' =>
                    30,

                /**
                 * Auto sync dimatikan pada instalasi baru.
                 *
                 * Super admin dapat mengaktifkannya setelah API key
                 * berhasil diuji.
                 */
                'auto_sync' =>
                    false,

                'sync_interval_minutes' =>
                    60,

                /**
                 * Admin boleh melakukan sinkronisasi produk secara manual.
                 */
                'product_sync_enabled' =>
                    true,

                /**
                 * Transaksi otomatis boleh digunakan setelah integrasi
                 * diaktifkan oleh super admin.
                 */
                'transaction_enabled' =>
                    true,
            ],
        );
    }

    /**
     * Membuat row provider jika belum tersedia atau melengkapi option
     * default yang belum ada tanpa menimpa konfigurasi super admin.
     *
     * @param array<string, mixed> $defaultOptions
     */
    private function createOrCompleteIntegration(
        string $service,
        string $label,
        bool $isSandbox,
        array $defaultOptions
    ): void {
        /**
         * Cari row berdasarkan service.
         *
         * Satu provider hanya memiliki satu konfigurasi global:
         *
         * - midtrans
         * - digiflazz
         *
         * @var ApiIntegration $integration
         */
        $integration =
            ApiIntegration::query()
                ->firstOrNew([
                    'service' =>
                        $service,
                ]);

        /*
        |--------------------------------------------------------------------------
        | NEW INSTALLATION
        |--------------------------------------------------------------------------
        |
        | Nilai awal hanya dimasukkan ketika provider belum tersedia.
        |
        | Credential masih kosong karena harus diisi melalui panel
        | super admin.
        |
        */

        if (! $integration->exists) {
            $integration->fill([
                'label' =>
                    $label,

                /**
                 * Model memakai encrypted:array.
                 *
                 * Array kosong tetap masuk database dalam bentuk
                 * terenkripsi setelah disimpan.
                 */
                'credentials' =>
                    [],

                /**
                 * Webhook secret Digiflazz dibuat kemudian melalui tombol:
                 *
                 * Regenerate Webhook Secret
                 */
                'webhook_secret' =>
                    null,

                'options' =>
                    $defaultOptions,

                'is_sandbox' =>
                    $isSandbox,

                /**
                 * Integrasi tidak langsung diaktifkan.
                 *
                 * Super admin wajib mengisi API key dan melakukan test
                 * connection terlebih dahulu.
                 */
                'is_active' =>
                    false,

                'last_test_status' =>
                    ApiIntegration::TEST_STATUS_UNTESTED,

                'last_test_message' =>
                    'Konfigurasi belum diuji.',
            ]);

            $integration->save();

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | EXISTING INSTALLATION
        |--------------------------------------------------------------------------
        |
        | Jangan mengubah:
        |
        | - credentials
        | - webhook_secret
        | - is_active
        | - is_sandbox
        |
        | karena nilainya mungkin sudah diatur oleh super admin.
        |
        */

        $currentOptions =
            $integration
                ->optionsArray();

        /**
         * Option lama memiliki prioritas lebih tinggi.
         *
         * Contoh:
         *
         * default:
         * auto_sync = false
         *
         * panel super admin:
         * auto_sync = true
         *
         * hasil setelah seeder dijalankan ulang:
         * auto_sync tetap true
         */
        $completedOptions =
            array_merge(
                $defaultOptions,
                $currentOptions
            );

        $dirtyAttributes =
            [];

        /**
         * Lengkapi label hanya jika nilainya kosong.
         */
        if (
            blank(
                $integration
                    ->label
            )
        ) {
            $dirtyAttributes[
                'label'
            ] =
                $label;
        }

        /**
         * Tambahkan option baru yang sebelumnya belum tersedia.
         *
         * Option lama tidak ditimpa.
         */
        if (
            $completedOptions
            !==
            $currentOptions
        ) {
            $dirtyAttributes[
                'options'
            ] =
                $completedOptions;
        }

        /**
         * Lengkapi status lama yang masih kosong.
         */
        if (
            blank(
                $integration
                    ->last_test_status
            )
        ) {
            $dirtyAttributes[
                'last_test_status'
            ] =
                ApiIntegration::TEST_STATUS_UNTESTED;
        }

        /**
         * Hindari query UPDATE jika tidak ada perubahan.
         */
        if (
            $dirtyAttributes
            !==
            []
        ) {
            $integration
                ->forceFill(
                    $dirtyAttributes
                )
                ->save();
        }
    }
}
