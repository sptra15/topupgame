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
     * Default setting latest news homepage.
     *
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_show',
                'label' => 'Show Latest News',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan section latest news pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 800,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_badge',
                'label' => 'Latest News Badge',
                'value' => '📰 News & Updates',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge kecil pada section latest news homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 801,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_title',
                'label' => 'Latest News Title',
                'value' => 'Update Terbaru',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul section latest news homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 802,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_highlight',
                'label' => 'Latest News Highlight',
                'value' => 'Seputar Game dan Promo',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Highlight judul latest news homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 803,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_description',
                'label' => 'Latest News Description',
                'value' => 'Baca informasi terbaru seputar promo, event game, tutorial transaksi, membership, dan update fitur website.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi section latest news homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 804,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_limit',
                'label' => 'Latest News Limit',
                'value' => '3',
                'type' => 'number',
                'options_json' => null,
                'description' => 'Jumlah artikel terbaru yang tampil di homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 805,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_button_text',
                'label' => 'Latest News Button Text',
                'value' => 'Lihat Semua News',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks tombol menuju halaman news.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 806,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_latest_news_button_url',
                'label' => 'Latest News Button URL',
                'value' => '/news',
                'type' => 'text',
                'options_json' => null,
                'description' => 'URL tombol latest news homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 807,
            ],
        ];
    }
};
