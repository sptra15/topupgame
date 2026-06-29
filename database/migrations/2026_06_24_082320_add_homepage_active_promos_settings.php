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
     * Default setting active promos homepage.
     *
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_show',
                'label' => 'Show Active Promos',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan section promo aktif pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 700,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_badge',
                'label' => 'Active Promos Badge',
                'value' => '🔥 Promo Aktif',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge kecil pada section promo aktif homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 701,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_title',
                'label' => 'Active Promos Title',
                'value' => 'Promo Sedang Berlangsung',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul section promo aktif homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 702,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_highlight',
                'label' => 'Active Promos Highlight',
                'value' => 'Jangan Sampai Lewat',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Highlight judul promo aktif homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 703,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_description',
                'label' => 'Active Promos Description',
                'value' => 'Gunakan promo dan voucher aktif untuk mendapatkan harga lebih hemat saat top up game favoritmu.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi section promo aktif homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 704,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_limit',
                'label' => 'Active Promos Limit',
                'value' => '3',
                'type' => 'number',
                'options_json' => null,
                'description' => 'Jumlah maksimal promo aktif yang tampil di homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 705,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_button_text',
                'label' => 'Active Promos Button Text',
                'value' => 'Lihat Semua Promo',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks tombol menuju halaman promo.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 706,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_active_promos_button_url',
                'label' => 'Active Promos Button URL',
                'value' => '/promo',
                'type' => 'text',
                'options_json' => null,
                'description' => 'URL tombol promo aktif homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 707,
            ],
        ];
    }
};
