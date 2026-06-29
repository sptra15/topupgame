<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationSecuritySettingSeeder extends Seeder
{
    /**
     * Jalankan seeder Notification Security Settings.
     */
    public function run(): void
    {
        DB::transaction(
            function (): void {
                foreach ($this->settings() as $setting) {
                    SystemSetting::query()
                        ->updateOrCreate(
                            [
                                'key' =>
                                    $setting[
                                        'key'
                                    ],
                            ],
                            [
                                'group' =>
                                    $setting[
                                        'group'
                                    ],

                                'label' =>
                                    $setting[
                                        'label'
                                    ],

                                'value' =>
                                    $setting[
                                        'value'
                                    ],

                                'type' =>
                                    $setting[
                                        'type'
                                    ],

                                'options_json' =>
                                    $setting[
                                        'options_json'
                                    ],

                                'description' =>
                                    $setting[
                                        'description'
                                    ],

                                'is_public' =>
                                    $setting[
                                        'is_public'
                                    ],

                                'is_locked' =>
                                    $setting[
                                        'is_locked'
                                    ],

                                'sort_order' =>
                                    $setting[
                                        'sort_order'
                                    ],
                            ]
                        );
                }
            }
        );

        SystemSetting::clearCache();
    }

    /**
     * Data default Notification Security Settings.
     *
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            [
                'group' =>
                    'notification_security',

                'key' =>
                    'notification_security_alert_enabled',

                'label' =>
                    'Aktifkan Notification Security Alert',

                'value' =>
                    '1',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Jika aktif, sistem akan mendeteksi aktivitas Notification Center yang berisiko seperti bulk dismiss besar dan export CSV terlalu sering.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'notification_security',

                'key' =>
                    'notification_security_window_hours',

                'label' =>
                    'Window Deteksi Alert',

                'value' =>
                    '24',

                'type' =>
                    'number',

                'options_json' =>
                    null,

                'description' =>
                    'Rentang waktu dalam jam untuk menghitung aktivitas mencurigakan. Default 24 jam.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'notification_security',

                'key' =>
                    'notification_security_bulk_high_impact_threshold',

                'label' =>
                    'Bulk Dismiss Warning Threshold',

                'value' =>
                    '20',

                'type' =>
                    'number',

                'options_json' =>
                    null,

                'description' =>
                    'Jumlah minimal notifikasi yang terkena Bulk Dismiss atau Bulk Restore agar dianggap high impact warning.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'notification_security',

                'key' =>
                    'notification_security_bulk_critical_threshold',

                'label' =>
                    'Bulk Dismiss Critical Threshold',

                'value' =>
                    '50',

                'type' =>
                    'number',

                'options_json' =>
                    null,

                'description' =>
                    'Jumlah minimal notifikasi yang terkena Bulk Dismiss agar dianggap critical.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'notification_security',

                'key' =>
                    'notification_security_export_spike_threshold',

                'label' =>
                    'Export CSV Spike Threshold',

                'value' =>
                    '3',

                'type' =>
                    'number',

                'options_json' =>
                    null,

                'description' =>
                    'Jumlah Export CSV Notification Center dalam window deteksi agar dianggap terlalu sering.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    50,
            ],

            [
                'group' =>
                    'notification_security',

                'key' =>
                    'notification_security_bulk_action_spike_threshold',

                'label' =>
                    'Bulk Action Spike Threshold',

                'value' =>
                    '5',

                'type' =>
                    'number',

                'options_json' =>
                    null,

                'description' =>
                    'Jumlah bulk action dalam window deteksi agar dianggap aktivitas mencurigakan.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    60,
            ],

            [
                'group' =>
                    'notification_security',

                'key' =>
                    'notification_security_resolved_cleanup_days',

                'label' =>
                    'Cleanup Resolved Alert Setelah Hari',

                'value' =>
                    '180',

                'type' =>
                    'number',

                'options_json' =>
                    null,

                'description' =>
                    'Resolved security alert state akan dibersihkan otomatis setelah melewati jumlah hari ini. Activity log asli tetap aman.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    70,
            ],
        ];
    }
}
