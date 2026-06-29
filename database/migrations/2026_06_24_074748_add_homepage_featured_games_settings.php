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
     * Default setting featured games homepage.
     *
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_show',
                'label' => 'Show Featured Games',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan section featured games pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 600,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_badge',
                'label' => 'Featured Games Badge',
                'value' => '⭐ Featured Games',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge kecil pada section featured games homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 601,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_title',
                'label' => 'Featured Games Title',
                'value' => 'Game Paling Banyak Dicari',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul section featured games homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 602,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_highlight',
                'label' => 'Featured Games Highlight',
                'value' => 'Hari Ini',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Highlight judul featured games homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 603,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_description',
                'label' => 'Featured Games Description',
                'value' => 'Pilih game unggulan yang dikelola langsung dari admin panel. Tandai game sebagai featured agar tampil di bagian ini.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi section featured games homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 604,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_limit',
                'label' => 'Featured Games Limit',
                'value' => '8',
                'type' => 'number',
                'options_json' => null,
                'description' => 'Jumlah maksimal game unggulan yang tampil di homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 605,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_button_text',
                'label' => 'Featured Games Button Text',
                'value' => 'Lihat Semua Game',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks tombol menuju katalog game.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 606,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_featured_games_button_url',
                'label' => 'Featured Games Button URL',
                'value' => '/games',
                'type' => 'text',
                'options_json' => null,
                'description' => 'URL tombol featured games homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 607,
            ],
        ];
    }
};
