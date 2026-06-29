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
     * Default setting CMS Builder.
     *
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_badge',
                'label' => 'Hero Badge',
                'value' => '⚡ Top Up Cepat, Aman, dan Praktis',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge kecil pada bagian hero homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 10,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_title',
                'label' => 'Hero Title',
                'value' => 'Top Up Game Favoritmu',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul utama pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 20,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_highlight',
                'label' => 'Hero Highlight',
                'value' => 'Tanpa Ribet',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks highlight gradient pada hero homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 30,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_description',
                'label' => 'Hero Description',
                'value' => 'Pilih game, tentukan nominal top up, isi data akun, lalu selesaikan pembayaran menggunakan metode yang tersedia.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi hero homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 40,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_primary_button_text',
                'label' => 'Hero Primary Button Text',
                'value' => '🎮 Pilih Game Sekarang',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks tombol utama hero.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 50,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_primary_button_url',
                'label' => 'Hero Primary Button URL',
                'value' => '/games',
                'type' => 'text',
                'options_json' => null,
                'description' => 'URL tombol utama hero.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 60,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_secondary_button_text',
                'label' => 'Hero Secondary Button Text',
                'value' => '🔍 Cek Status Transaksi',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks tombol kedua hero.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 70,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_secondary_button_url',
                'label' => 'Hero Secondary Button URL',
                'value' => '/cek-transaksi',
                'type' => 'text',
                'options_json' => null,
                'description' => 'URL tombol kedua hero.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 80,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_background_style',
                'label' => 'Hero Background Style',
                'value' => 'violet-cyan',
                'type' => 'select',
                'options_json' => json_encode([
                    'violet-cyan' => 'Violet Cyan',
                    'blue-purple' => 'Blue Purple',
                    'rose-orange' => 'Rose Orange',
                    'green-cyan' => 'Green Cyan',
                ]),
                'description' => 'Style background hero homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 90,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_image_url',
                'label' => 'Hero Image URL',
                'value' => null,
                'type' => 'image',
                'options_json' => null,
                'description' => 'Gambar tambahan hero homepage dari Media Manager.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 100,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_hero_show_stats',
                'label' => 'Show Hero Stats',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan statistik kecil pada hero homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 110,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_stat_1_value',
                'label' => 'Stat 1 Value',
                'value' => '100+',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Nilai statistik pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 120,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_stat_1_label',
                'label' => 'Stat 1 Label',
                'value' => 'Game Populer',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Label statistik pertama.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 130,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_stat_2_value',
                'label' => 'Stat 2 Value',
                'value' => '24/7',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Nilai statistik kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 140,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_stat_2_label',
                'label' => 'Stat 2 Label',
                'value' => 'Proses Otomatis',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Label statistik kedua.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 150,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_stat_3_value',
                'label' => 'Stat 3 Value',
                'value' => 'Aman',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Nilai statistik ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 160,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_stat_3_label',
                'label' => 'Stat 3 Label',
                'value' => 'Pembayaran',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Label statistik ketiga.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 170,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_promo_show',
                'label' => 'Show Promo Section',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan section promo homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 180,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_promo_badge',
                'label' => 'Promo Badge',
                'value' => 'Promo Spesial',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge promo homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 190,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_promo_title',
                'label' => 'Promo Title',
                'value' => 'Nikmati Promo Top Up Terbaru',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul promo homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 200,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_promo_description',
                'label' => 'Promo Description',
                'value' => 'Dapatkan voucher, cashback, dan penawaran khusus untuk top up game favoritmu.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi promo homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 210,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_promo_button_text',
                'label' => 'Promo Button Text',
                'value' => 'Lihat Promo',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks tombol promo homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 220,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_promo_button_url',
                'label' => 'Promo Button URL',
                'value' => '/promo',
                'type' => 'text',
                'options_json' => null,
                'description' => 'URL tombol promo homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 230,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_promo_image_url',
                'label' => 'Promo Image URL',
                'value' => null,
                'type' => 'image',
                'options_json' => null,
                'description' => 'Gambar promo homepage dari Media Manager.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 240,
            ],
        ];
    }
};
