<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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

    public function down(): void
    {
        if (! Schema::hasTable('system_settings')) {
            return;
        }

        DB::table('system_settings')
            ->whereIn(
                'key',
                collect($this->settings())->pluck('key')->all()
            )
            ->delete();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_testimonials_show',
                'label' => 'Show Testimonials',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan testimoni customer pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 1000,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_testimonials_badge',
                'label' => 'Testimonials Badge',
                'value' => '💬 Testimoni Customer',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge kecil section testimoni.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 1001,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_testimonials_title',
                'label' => 'Testimonials Title',
                'value' => 'Apa Kata Customer Kami?',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul section testimoni.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 1002,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_testimonials_highlight',
                'label' => 'Testimonials Highlight',
                'value' => 'Setelah Top Up',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Highlight judul section testimoni.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 1003,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_testimonials_description',
                'label' => 'Testimonials Description',
                'value' => 'Testimoni berasal dari customer yang benar-benar pernah melakukan transaksi dan membeli produk di website ini.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi section testimoni.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 1004,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_testimonials_limit',
                'label' => 'Testimonials Limit',
                'value' => '6',
                'type' => 'number',
                'options_json' => null,
                'description' => 'Jumlah testimoni maksimal yang tampil di homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 1005,
            ],
        ];
    }
};
