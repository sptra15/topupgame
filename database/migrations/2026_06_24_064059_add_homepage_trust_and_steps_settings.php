<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        if (! Schema::hasTable('system_settings')) {
            return;
        }

        foreach ($this->settings() as $setting) {
            DB::table('system_settings')->updateOrInsert(
                [
                    'key' => $setting['key'],
                ],
                [
                    'group' => $setting['group'],
                    'label' => $setting['label'],
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'options_json' => $setting['options_json'],
                    'description' => $setting['description'],
                    'is_public' => $setting['is_public'],
                    'is_locked' => $setting['is_locked'],
                    'sort_order' => $setting['sort_order'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        if (! Schema::hasTable('system_settings')) {
            return;
        }

        DB::table('system_settings')
            ->whereIn(
                'key',
                collect($this->settings())
                    ->pluck('key')
                    ->all()
            )
            ->delete();
    }

    /**
     * Default setting homepage trust dan step.
     *
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_show',
                'label' => 'Show Trust Strip',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan trust strip pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 300,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_1_icon',
                'label' => 'Trust 1 Icon',
                'value' => '⚡',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon trust strip pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 301,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_1_title',
                'label' => 'Trust 1 Title',
                'value' => 'Proses Cepat',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul trust strip pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 302,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_1_description',
                'label' => 'Trust 1 Description',
                'value' => 'Pesanan diproses setelah pembayaran diterima.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi trust strip pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 303,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_2_icon',
                'label' => 'Trust 2 Icon',
                'value' => '🔒',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon trust strip kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 304,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_2_title',
                'label' => 'Trust 2 Title',
                'value' => 'Pembayaran Aman',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul trust strip kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 305,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_2_description',
                'label' => 'Trust 2 Description',
                'value' => 'Gunakan metode pembayaran yang tersedia.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi trust strip kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 306,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_3_icon',
                'label' => 'Trust 3 Icon',
                'value' => '🎮',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon trust strip ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 307,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_3_title',
                'label' => 'Trust 3 Title',
                'value' => 'Banyak Pilihan Game',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul trust strip ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 308,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_3_description',
                'label' => 'Trust 3 Description',
                'value' => 'Katalog dapat dikelola melalui admin panel.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi trust strip ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 309,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_4_icon',
                'label' => 'Trust 4 Icon',
                'value' => '🔍',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon trust strip keempat.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 310,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_4_title',
                'label' => 'Trust 4 Title',
                'value' => 'Cek Transaksi',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul trust strip keempat.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 311,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_trust_4_description',
                'label' => 'Trust 4 Description',
                'value' => 'Pantau invoice tanpa harus membuat akun.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi trust strip keempat.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 312,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_steps_show',
                'label' => 'Show How To Top Up',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan section cara top up pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 330,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_steps_badge',
                'label' => 'How To Badge',
                'value' => '🚀 Cara Top Up',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge section cara top up.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 331,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_steps_title',
                'label' => 'How To Title',
                'value' => 'Selesaikan Transaksi',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul section cara top up.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 332,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_steps_highlight',
                'label' => 'How To Highlight',
                'value' => 'dalam Empat Langkah',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Highlight section cara top up.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 333,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_steps_description',
                'label' => 'How To Description',
                'value' => 'Alur sederhana agar guest maupun user login dapat membeli produk game tanpa merasa kebingungan.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi section cara top up.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 334,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_1_icon',
                'label' => 'Step 1 Icon',
                'value' => '🎮',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon langkah pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 341,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_1_title',
                'label' => 'Step 1 Title',
                'value' => 'Pilih Game',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul langkah pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 342,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_1_description',
                'label' => 'Step 1 Description',
                'value' => 'Cari game dari katalog berdasarkan kebutuhan Anda.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi langkah pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 343,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_2_icon',
                'label' => 'Step 2 Icon',
                'value' => '💎',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon langkah kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 344,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_2_title',
                'label' => 'Step 2 Title',
                'value' => 'Pilih Nominal',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul langkah kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 345,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_2_description',
                'label' => 'Step 2 Description',
                'value' => 'Tentukan produk atau nominal top up yang tersedia.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi langkah kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 346,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_3_icon',
                'label' => 'Step 3 Icon',
                'value' => '💳',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon langkah ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 347,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_3_title',
                'label' => 'Step 3 Title',
                'value' => 'Bayar Pesanan',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul langkah ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 348,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_3_description',
                'label' => 'Step 3 Description',
                'value' => 'Pilih metode pembayaran dan buat invoice transaksi.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi langkah ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 349,
            ],

            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_4_icon',
                'label' => 'Step 4 Icon',
                'value' => '✅',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Icon langkah keempat.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 350,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_4_title',
                'label' => 'Step 4 Title',
                'value' => 'Pantau Status',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul langkah keempat.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 351,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_step_4_description',
                'label' => 'Step 4 Description',
                'value' => 'Cek transaksi menggunakan invoice dan email.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi langkah keempat.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 352,
            ],
        ];
    }
};
