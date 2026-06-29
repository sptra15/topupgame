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
                collect($this->settings())
                    ->pluck('key')
                    ->all()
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
                'key' => 'homepage_membership_cta_show',
                'label' => 'Show Membership CTA',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan section membership CTA pada homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 900,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_badge',
                'label' => 'Membership CTA Badge',
                'value' => '👑 Membership',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Badge kecil pada section membership homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 901,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_title',
                'label' => 'Membership CTA Title',
                'value' => 'Upgrade ke Member dan Nikmati Harga Lebih Hemat',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul section membership homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 902,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_highlight',
                'label' => 'Membership CTA Highlight',
                'value' => 'Khusus Gamer Aktif',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Highlight judul membership homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 903,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_description',
                'label' => 'Membership CTA Description',
                'value' => 'Dapatkan akses harga khusus member, voucher eksklusif, promo terbatas, dan benefit lain untuk transaksi top up yang lebih hemat.',
                'type' => 'textarea',
                'options_json' => null,
                'description' => 'Deskripsi section membership homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 904,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_benefit_title',
                'label' => 'Membership Benefit Title',
                'value' => 'Benefit Member',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Judul kecil daftar benefit membership.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 905,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_button_text',
                'label' => 'Membership CTA Button Text',
                'value' => 'Upgrade Membership',
                'type' => 'text',
                'options_json' => null,
                'description' => 'Teks tombol membership CTA.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 906,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_button_url',
                'label' => 'Membership CTA Button URL',
                'value' => '/dashboard/membership',
                'type' => 'text',
                'options_json' => null,
                'description' => 'URL tombol membership CTA.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 907,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_show_plans',
                'label' => 'Show Membership Plans',
                'value' => '1',
                'type' => 'boolean',
                'options_json' => null,
                'description' => 'Tampilkan kartu paket membership aktif di homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 908,
            ],
            [
                'group' => 'cms_homepage',
                'key' => 'homepage_membership_cta_plan_limit',
                'label' => 'Membership Plan Limit',
                'value' => '3',
                'type' => 'number',
                'options_json' => null,
                'description' => 'Jumlah maksimal paket membership yang tampil di homepage.',
                'is_public' => true,
                'is_locked' => false,
                'sort_order' => 909,
            ],
        ];
    }
};
