<?php

namespace App\Services;

use App\Models\MediaFile;
use App\Models\SystemSetting;
use App\Support\SystemSettingManager;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CmsBuilderService
{
    /**
     * Ambil data homepage untuk CMS Builder.
     *
     * @return array<string, mixed>
     */
    public function homepageData(): array
    {
        /** @var SystemSettingManager $settings */
        $settings = app(SystemSettingManager::class);

        return [
            'site' => [
                'site_name' => $settings->publicString('site_name', 'IBAYSTORE'),
                'site_tagline' => $settings->publicString('site_tagline', 'Top Up Game Online Cepat, Aman, dan Terpercaya'),
                'site_description' => $settings->publicString('site_description', 'Platform top up game online modern.'),
                'support_email' => $settings->publicString('support_email'),
                'support_whatsapp' => $settings->publicString('support_whatsapp'),
            ],

            'brand' => [
                'brand_logo_text' => $settings->publicString('brand_logo_text', 'IBAYSTORE'),
                'brand_logo_url' => $settings->publicString('brand_logo_url'),
                'brand_favicon_url' => $settings->publicString('brand_favicon_url'),
                'brand_primary_color' => $settings->publicString('brand_primary_color', '#7C3AED'),
                'brand_secondary_color' => $settings->publicString('brand_secondary_color', '#06B6D4'),
                'brand_accent_color' => $settings->publicString('brand_accent_color', '#F43F5E'),
            ],

            'hero' => [
                'homepage_hero_badge' => $settings->publicString('homepage_hero_badge', '⚡ Top Up Cepat, Aman, dan Praktis'),
                'homepage_hero_title' => $settings->publicString('homepage_hero_title', 'Top Up Game Favoritmu'),
                'homepage_hero_highlight' => $settings->publicString('homepage_hero_highlight', 'Tanpa Ribet'),
                'homepage_hero_description' => $settings->publicString('homepage_hero_description', 'Pilih game, tentukan nominal top up, isi data akun, lalu selesaikan pembayaran menggunakan metode yang tersedia.'),
                'homepage_hero_primary_button_text' => $settings->publicString('homepage_hero_primary_button_text', '🎮 Pilih Game Sekarang'),
                'homepage_hero_primary_button_url' => $settings->publicString('homepage_hero_primary_button_url', '/games'),
                'homepage_hero_secondary_button_text' => $settings->publicString('homepage_hero_secondary_button_text', '🔍 Cek Status Transaksi'),
                'homepage_hero_secondary_button_url' => $settings->publicString('homepage_hero_secondary_button_url', '/cek-transaksi'),
                'homepage_hero_background_style' => $settings->publicString('homepage_hero_background_style', 'violet-cyan'),
                'homepage_hero_image_url' => $settings->publicString('homepage_hero_image_url'),
                'homepage_hero_show_stats' => $settings->publicBool('homepage_hero_show_stats', true),
            ],

            'stats' => [
                [
                    'value_key' => 'homepage_stat_1_value',
                    'label_key' => 'homepage_stat_1_label',
                    'value' => $settings->publicString('homepage_stat_1_value', '100+'),
                    'label' => $settings->publicString('homepage_stat_1_label', 'Game Populer'),
                ],
                [
                    'value_key' => 'homepage_stat_2_value',
                    'label_key' => 'homepage_stat_2_label',
                    'value' => $settings->publicString('homepage_stat_2_value', '24/7'),
                    'label' => $settings->publicString('homepage_stat_2_label', 'Proses Otomatis'),
                ],
                [
                    'value_key' => 'homepage_stat_3_value',
                    'label_key' => 'homepage_stat_3_label',
                    'value' => $settings->publicString('homepage_stat_3_value', 'Aman'),
                    'label' => $settings->publicString('homepage_stat_3_label', 'Pembayaran'),
                ],
            ],

            'trust' => [
                'homepage_trust_show' => $settings->publicBool('homepage_trust_show', true),

                'items' => [
                    [
                        'icon_key' => 'homepage_trust_1_icon',
                        'title_key' => 'homepage_trust_1_title',
                        'description_key' => 'homepage_trust_1_description',
                        'icon' => $settings->publicString('homepage_trust_1_icon', '⚡'),
                        'title' => $settings->publicString('homepage_trust_1_title', 'Proses Cepat'),
                        'description' => $settings->publicString('homepage_trust_1_description', 'Pesanan diproses setelah pembayaran diterima.'),
                    ],
                    [
                        'icon_key' => 'homepage_trust_2_icon',
                        'title_key' => 'homepage_trust_2_title',
                        'description_key' => 'homepage_trust_2_description',
                        'icon' => $settings->publicString('homepage_trust_2_icon', '🔒'),
                        'title' => $settings->publicString('homepage_trust_2_title', 'Pembayaran Aman'),
                        'description' => $settings->publicString('homepage_trust_2_description', 'Gunakan metode pembayaran yang tersedia.'),
                    ],
                    [
                        'icon_key' => 'homepage_trust_3_icon',
                        'title_key' => 'homepage_trust_3_title',
                        'description_key' => 'homepage_trust_3_description',
                        'icon' => $settings->publicString('homepage_trust_3_icon', '🎮'),
                        'title' => $settings->publicString('homepage_trust_3_title', 'Banyak Pilihan Game'),
                        'description' => $settings->publicString('homepage_trust_3_description', 'Katalog dapat dikelola melalui admin panel.'),
                    ],
                    [
                        'icon_key' => 'homepage_trust_4_icon',
                        'title_key' => 'homepage_trust_4_title',
                        'description_key' => 'homepage_trust_4_description',
                        'icon' => $settings->publicString('homepage_trust_4_icon', '🔍'),
                        'title' => $settings->publicString('homepage_trust_4_title', 'Cek Transaksi'),
                        'description' => $settings->publicString('homepage_trust_4_description', 'Pantau invoice tanpa harus membuat akun.'),
                    ],
                ],
            ],

            'steps' => [
                'homepage_steps_show' => $settings->publicBool('homepage_steps_show', true),
                'homepage_steps_badge' => $settings->publicString('homepage_steps_badge', '🚀 Cara Top Up'),
                'homepage_steps_title' => $settings->publicString('homepage_steps_title', 'Selesaikan Transaksi'),
                'homepage_steps_highlight' => $settings->publicString('homepage_steps_highlight', 'dalam Empat Langkah'),
                'homepage_steps_description' => $settings->publicString('homepage_steps_description', 'Alur sederhana agar guest maupun user login dapat membeli produk game tanpa merasa kebingungan.'),

                'items' => [
                    [
                        'number' => '01',
                        'icon_key' => 'homepage_step_1_icon',
                        'title_key' => 'homepage_step_1_title',
                        'description_key' => 'homepage_step_1_description',
                        'icon' => $settings->publicString('homepage_step_1_icon', '🎮'),
                        'title' => $settings->publicString('homepage_step_1_title', 'Pilih Game'),
                        'description' => $settings->publicString('homepage_step_1_description', 'Cari game dari katalog berdasarkan kebutuhan Anda.'),
                    ],
                    [
                        'number' => '02',
                        'icon_key' => 'homepage_step_2_icon',
                        'title_key' => 'homepage_step_2_title',
                        'description_key' => 'homepage_step_2_description',
                        'icon' => $settings->publicString('homepage_step_2_icon', '💎'),
                        'title' => $settings->publicString('homepage_step_2_title', 'Pilih Nominal'),
                        'description' => $settings->publicString('homepage_step_2_description', 'Tentukan produk atau nominal top up yang tersedia.'),
                    ],
                    [
                        'number' => '03',
                        'icon_key' => 'homepage_step_3_icon',
                        'title_key' => 'homepage_step_3_title',
                        'description_key' => 'homepage_step_3_description',
                        'icon' => $settings->publicString('homepage_step_3_icon', '💳'),
                        'title' => $settings->publicString('homepage_step_3_title', 'Bayar Pesanan'),
                        'description' => $settings->publicString('homepage_step_3_description', 'Pilih metode pembayaran dan buat invoice transaksi.'),
                    ],
                    [
                        'number' => '04',
                        'icon_key' => 'homepage_step_4_icon',
                        'title_key' => 'homepage_step_4_title',
                        'description_key' => 'homepage_step_4_description',
                        'icon' => $settings->publicString('homepage_step_4_icon', '✅'),
                        'title' => $settings->publicString('homepage_step_4_title', 'Pantau Status'),
                        'description' => $settings->publicString('homepage_step_4_description', 'Cek transaksi menggunakan invoice dan email.'),
                    ],
                ],
            ],

            'membership_cta' => [
                'homepage_membership_cta_show' => $settings->publicBool('homepage_membership_cta_show', true),
                'homepage_membership_cta_badge' => $settings->publicString('homepage_membership_cta_badge', '👑 Membership'),
                'homepage_membership_cta_title' => $settings->publicString('homepage_membership_cta_title', 'Upgrade ke Member dan Nikmati Harga Lebih Hemat'),
                'homepage_membership_cta_highlight' => $settings->publicString('homepage_membership_cta_highlight', 'Khusus Gamer Aktif'),
                'homepage_membership_cta_description' => $settings->publicString('homepage_membership_cta_description', 'Dapatkan akses harga khusus member, voucher eksklusif, promo terbatas, dan benefit lain untuk transaksi top up yang lebih hemat.'),
                'homepage_membership_cta_benefit_title' => $settings->publicString('homepage_membership_cta_benefit_title', 'Benefit Member'),
                'homepage_membership_cta_button_text' => $settings->publicString('homepage_membership_cta_button_text', 'Upgrade Membership'),
                'homepage_membership_cta_button_url' => $settings->publicString('homepage_membership_cta_button_url', '/dashboard/membership'),
                'homepage_membership_cta_show_plans' => $settings->publicBool('homepage_membership_cta_show_plans', true),
                'homepage_membership_cta_plan_limit' => $settings->number('homepage_membership_cta_plan_limit', 3),
            ],

            'latest_news' => [
                'homepage_latest_news_show' => $settings->publicBool('homepage_latest_news_show', true),
                'homepage_latest_news_badge' => $settings->publicString('homepage_latest_news_badge', '📰 News & Updates'),
                'homepage_latest_news_title' => $settings->publicString('homepage_latest_news_title', 'Update Terbaru'),
                'homepage_latest_news_highlight' => $settings->publicString('homepage_latest_news_highlight', 'Seputar Game dan Promo'),
                'homepage_latest_news_description' => $settings->publicString('homepage_latest_news_description', 'Baca informasi terbaru seputar promo, event game, tutorial transaksi, membership, dan update fitur website.'),
                'homepage_latest_news_limit' => $settings->number('homepage_latest_news_limit', 3),
                'homepage_latest_news_button_text' => $settings->publicString('homepage_latest_news_button_text', 'Lihat Semua News'),
                'homepage_latest_news_button_url' => $settings->publicString('homepage_latest_news_button_url', '/news'),
            ],

            'final_cta' => [
                'homepage_final_cta_show' => $settings->publicBool('homepage_final_cta_show', true),
                'homepage_final_cta_kicker' => $settings->publicString('homepage_final_cta_kicker', 'Mulai Sekarang'),
                'homepage_final_cta_title' => $settings->publicString('homepage_final_cta_title', 'Siap Melakukan Top Up?'),
                'homepage_final_cta_description' => $settings->publicString('homepage_final_cta_description', 'Buka katalog game dan pilih produk yang sesuai dengan kebutuhan Anda.'),
                'homepage_final_cta_primary_button_text' => $settings->publicString('homepage_final_cta_primary_button_text', '🎮 Pilih Game'),
                'homepage_final_cta_primary_button_url' => $settings->publicString('homepage_final_cta_primary_button_url', '/games'),
                'homepage_final_cta_secondary_button_text' => $settings->publicString('homepage_final_cta_secondary_button_text', 'Buat Akun'),
                'homepage_final_cta_secondary_button_url' => $settings->publicString('homepage_final_cta_secondary_button_url', '/register'),
                'homepage_final_cta_secondary_guest_only' => $settings->publicBool('homepage_final_cta_secondary_guest_only', true),
            ],

            'featured_games' => [
                'homepage_featured_games_show' => $settings->publicBool('homepage_featured_games_show', true),
                'homepage_featured_games_badge' => $settings->publicString('homepage_featured_games_badge', '⭐ Featured Games'),
                'homepage_featured_games_title' => $settings->publicString('homepage_featured_games_title', 'Game Paling Banyak Dicari'),
                'homepage_featured_games_highlight' => $settings->publicString('homepage_featured_games_highlight', 'Hari Ini'),
                'homepage_featured_games_description' => $settings->publicString('homepage_featured_games_description', 'Pilih game unggulan yang dikelola langsung dari admin panel. Tandai game sebagai featured agar tampil di bagian ini.'),
                'homepage_featured_games_limit' => $settings->number('homepage_featured_games_limit', 8),
                'homepage_featured_games_button_text' => $settings->publicString('homepage_featured_games_button_text', 'Lihat Semua Game'),
                'homepage_featured_games_button_url' => $settings->publicString('homepage_featured_games_button_url', '/games'),
            ],

            'active_promos' => [
                'homepage_active_promos_show' => $settings->publicBool('homepage_active_promos_show', true),
                'homepage_active_promos_badge' => $settings->publicString('homepage_active_promos_badge', '🔥 Promo Aktif'),
                'homepage_active_promos_title' => $settings->publicString('homepage_active_promos_title', 'Promo Sedang Berlangsung'),
                'homepage_active_promos_highlight' => $settings->publicString('homepage_active_promos_highlight', 'Jangan Sampai Lewat'),
                'homepage_active_promos_description' => $settings->publicString('homepage_active_promos_description', 'Gunakan promo dan voucher aktif untuk mendapatkan harga lebih hemat saat top up game favoritmu.'),
                'homepage_active_promos_limit' => $settings->number('homepage_active_promos_limit', 3),
                'homepage_active_promos_button_text' => $settings->publicString('homepage_active_promos_button_text', 'Lihat Semua Promo'),
                'homepage_active_promos_button_url' => $settings->publicString('homepage_active_promos_button_url', '/promo'),
            ],

            'testimonials' => [
                'homepage_testimonials_show' => $settings->publicBool('homepage_testimonials_show', true),
                'homepage_testimonials_badge' => $settings->publicString('homepage_testimonials_badge', '💬 Testimoni Customer'),
                'homepage_testimonials_title' => $settings->publicString('homepage_testimonials_title', 'Apa Kata Customer Kami?'),
                'homepage_testimonials_highlight' => $settings->publicString('homepage_testimonials_highlight', 'Setelah Top Up'),
                'homepage_testimonials_description' => $settings->publicString('homepage_testimonials_description', 'Testimoni berasal dari customer yang benar-benar pernah melakukan transaksi dan membeli produk di website ini.'),
                'homepage_testimonials_limit' => $settings->number('homepage_testimonials_limit', 6),
            ],

            'promo' => [
                'homepage_promo_show' => $settings->publicBool('homepage_promo_show', true),
                'homepage_promo_badge' => $settings->publicString('homepage_promo_badge', 'Promo Spesial'),
                'homepage_promo_title' => $settings->publicString('homepage_promo_title', 'Nikmati Promo Top Up Terbaru'),
                'homepage_promo_description' => $settings->publicString('homepage_promo_description', 'Dapatkan voucher, cashback, dan penawaran khusus untuk top up game favoritmu.'),
                'homepage_promo_button_text' => $settings->publicString('homepage_promo_button_text', 'Lihat Promo'),
                'homepage_promo_button_url' => $settings->publicString('homepage_promo_button_url', '/promo'),
                'homepage_promo_image_url' => $settings->publicString('homepage_promo_image_url'),
            ],

            'seo' => [
                'seo_title' => $settings->publicString('seo_title', 'IBAYSTORE'),
                'seo_description' => $settings->publicString('seo_description', 'Platform top up game online modern.'),
                'seo_keywords' => $settings->publicString('seo_keywords', 'top up game, voucher game, ibaystore'),
                'seo_robots' => $settings->publicString('seo_robots', 'index,follow'),
                'seo_og_image_url' => $settings->publicString('seo_og_image_url'),
            ],

            'footer' => [
                'footer_text' => $settings->publicString('footer_text', 'Top up game online cepat, aman, dan terpercaya untuk semua gamer Indonesia.'),
                'footer_copyright' => $settings->publicString('footer_copyright', '© '.date('Y').' '.$settings->siteName().'. All rights reserved.'),
                'footer_show_social_links' => $settings->publicBool('footer_show_social_links', true),
                'footer_show_tagline_badge' => $settings->publicBool('footer_show_tagline_badge', true),
                'footer_show_contact_cards' => $settings->publicBool('footer_show_contact_cards', true),
                'footer_show_contact_details' => $settings->publicBool('footer_show_contact_details', true),

                'social_instagram_url' => $settings->publicString('social_instagram_url'),
                'social_tiktok_url' => $settings->publicString('social_tiktok_url'),
                'social_facebook_url' => $settings->publicString('social_facebook_url'),

                'footer_menu_title' => $settings->publicString('footer_menu_title', 'Menu'),
                'footer_support_title' => $settings->publicString('footer_support_title', 'Support'),
                'footer_contact_title' => $settings->publicString('footer_contact_title', 'Kontak'),

                'menu_items' => [
                    [
                        'label_key' => 'footer_menu_1_label',
                        'url_key' => 'footer_menu_1_url',
                        'label' => $settings->publicString('footer_menu_1_label', 'Beranda'),
                        'url' => $settings->publicString('footer_menu_1_url', '/'),
                    ],
                    [
                        'label_key' => 'footer_menu_2_label',
                        'url_key' => 'footer_menu_2_url',
                        'label' => $settings->publicString('footer_menu_2_label', 'Daftar Game'),
                        'url' => $settings->publicString('footer_menu_2_url', '/games'),
                    ],
                    [
                        'label_key' => 'footer_menu_3_label',
                        'url_key' => 'footer_menu_3_url',
                        'label' => $settings->publicString('footer_menu_3_label', 'Promo'),
                        'url' => $settings->publicString('footer_menu_3_url', '/promo'),
                    ],
                    [
                        'label_key' => 'footer_menu_4_label',
                        'url_key' => 'footer_menu_4_url',
                        'label' => $settings->publicString('footer_menu_4_label', 'Cek Transaksi'),
                        'url' => $settings->publicString('footer_menu_4_url', '/cek-transaksi'),
                    ],
                ],

                'support_items' => [
                    [
                        'label_key' => 'footer_support_1_label',
                        'url_key' => 'footer_support_1_url',
                        'external_key' => 'footer_support_1_external',
                        'label' => $settings->publicString('footer_support_1_label', 'Pusat Bantuan'),
                        'url' => $settings->publicString('footer_support_1_url', '#'),
                        'external' => $settings->publicBool('footer_support_1_external', true),
                    ],
                    [
                        'label_key' => 'footer_support_2_label',
                        'url_key' => 'footer_support_2_url',
                        'external_key' => 'footer_support_2_external',
                        'label' => $settings->publicString('footer_support_2_label', 'Status Transaksi'),
                        'url' => $settings->publicString('footer_support_2_url', '/cek-transaksi'),
                        'external' => $settings->publicBool('footer_support_2_external', false),
                    ],
                    [
                        'label_key' => 'footer_support_3_label',
                        'url_key' => 'footer_support_3_url',
                        'external_key' => 'footer_support_3_external',
                        'label' => $settings->publicString('footer_support_3_label', 'Berita & Info'),
                        'url' => $settings->publicString('footer_support_3_url', '/news'),
                        'external' => $settings->publicBool('footer_support_3_external', false),
                    ],
                ],

                'bottom_badges' => [
                    [
                        'key' => 'footer_bottom_badge_1',
                        'value' => $settings->publicString('footer_bottom_badge_1', 'Secure Checkout'),
                    ],
                    [
                        'key' => 'footer_bottom_badge_2',
                        'value' => $settings->publicString('footer_bottom_badge_2', 'Fast Delivery'),
                    ],
                    [
                        'key' => 'footer_bottom_badge_3',
                        'value' => $settings->publicString('footer_bottom_badge_3', $settings->siteName()),
                    ],
                ],
            ],
        ];
    }

    /**
     * Update data CMS Builder.
     *
     * @param array<string, mixed> $payload
     */
    public function update(array $payload): void
    {
        DB::transaction(function () use ($payload): void {
            foreach ($this->updatableKeys() as $key) {
                if (! array_key_exists($key, $payload)) {
                    continue;
                }

                SystemSetting::setValue(
                    key: $key,
                    value: $payload[$key],
                );
            }
        });

        SystemSetting::clearCache();
    }

    /**
     * Ambil gambar dari Media Manager untuk media picker.
     *
     * @return Collection<int, MediaFile>
     */
    public function imageMedia(): Collection
    {
        try {
            if (! Schema::hasTable('media_files')) {
                return new Collection();
            }

            return MediaFile::query()
                ->where('type', MediaFile::TYPE_IMAGE)
                ->latest('id')
                ->limit(60)
                ->get();
        } catch (Throwable) {
            return new Collection();
        }
    }

    /**
     * Pilihan background hero.
     *
     * @return array<string, string>
     */
    public function backgroundStyles(): array
    {
        return [
            'violet-cyan' => 'Violet Cyan',
            'blue-purple' => 'Blue Purple',
            'rose-orange' => 'Rose Orange',
            'green-cyan' => 'Green Cyan',
        ];
    }

    /**
     * Key setting yang boleh diubah CMS Builder.
     *
     * @return array<int, string>
     */
    private function updatableKeys(): array
    {
        return [
            'site_name',
            'site_tagline',
            'site_description',
            'support_email',
            'support_whatsapp',

            'brand_logo_text',
            'brand_logo_url',
            'brand_favicon_url',
            'brand_primary_color',
            'brand_secondary_color',
            'brand_accent_color',

            'homepage_hero_badge',
            'homepage_hero_title',
            'homepage_hero_highlight',
            'homepage_hero_description',
            'homepage_hero_primary_button_text',
            'homepage_hero_primary_button_url',
            'homepage_hero_secondary_button_text',
            'homepage_hero_secondary_button_url',
            'homepage_hero_background_style',
            'homepage_hero_image_url',
            'homepage_hero_show_stats',

            'homepage_stat_1_value',
            'homepage_stat_1_label',
            'homepage_stat_2_value',
            'homepage_stat_2_label',
            'homepage_stat_3_value',
            'homepage_stat_3_label',

            'homepage_trust_show',
            'homepage_trust_1_icon',
            'homepage_trust_1_title',
            'homepage_trust_1_description',
            'homepage_trust_2_icon',
            'homepage_trust_2_title',
            'homepage_trust_2_description',
            'homepage_trust_3_icon',
            'homepage_trust_3_title',
            'homepage_trust_3_description',
            'homepage_trust_4_icon',
            'homepage_trust_4_title',
            'homepage_trust_4_description',

            'homepage_steps_show',
            'homepage_steps_badge',
            'homepage_steps_title',
            'homepage_steps_highlight',
            'homepage_steps_description',
            'homepage_step_1_icon',
            'homepage_step_1_title',
            'homepage_step_1_description',
            'homepage_step_2_icon',
            'homepage_step_2_title',
            'homepage_step_2_description',
            'homepage_step_3_icon',
            'homepage_step_3_title',
            'homepage_step_3_description',
            'homepage_step_4_icon',
            'homepage_step_4_title',
            'homepage_step_4_description',

            'homepage_membership_cta_show',
            'homepage_membership_cta_badge',
            'homepage_membership_cta_title',
            'homepage_membership_cta_highlight',
            'homepage_membership_cta_description',
            'homepage_membership_cta_benefit_title',
            'homepage_membership_cta_button_text',
            'homepage_membership_cta_button_url',
            'homepage_membership_cta_show_plans',
            'homepage_membership_cta_plan_limit',

            'homepage_latest_news_show',
            'homepage_latest_news_badge',
            'homepage_latest_news_title',
            'homepage_latest_news_highlight',
            'homepage_latest_news_description',
            'homepage_latest_news_limit',
            'homepage_latest_news_button_text',
            'homepage_latest_news_button_url',

            'homepage_final_cta_show',
            'homepage_final_cta_kicker',
            'homepage_final_cta_title',
            'homepage_final_cta_description',
            'homepage_final_cta_primary_button_text',
            'homepage_final_cta_primary_button_url',
            'homepage_final_cta_secondary_button_text',
            'homepage_final_cta_secondary_button_url',
            'homepage_final_cta_secondary_guest_only',

            'homepage_featured_games_show',
            'homepage_featured_games_badge',
            'homepage_featured_games_title',
            'homepage_featured_games_highlight',
            'homepage_featured_games_description',
            'homepage_featured_games_limit',
            'homepage_featured_games_button_text',
            'homepage_featured_games_button_url',

            'homepage_active_promos_show',
            'homepage_active_promos_badge',
            'homepage_active_promos_title',
            'homepage_active_promos_highlight',
            'homepage_active_promos_description',
            'homepage_active_promos_limit',
            'homepage_active_promos_button_text',
            'homepage_active_promos_button_url',

            'homepage_promo_show',
            'homepage_promo_badge',
            'homepage_promo_title',
            'homepage_promo_description',
            'homepage_promo_button_text',
            'homepage_promo_button_url',
            'homepage_promo_image_url',

            'homepage_testimonials_show',
            'homepage_testimonials_badge',
            'homepage_testimonials_title',
            'homepage_testimonials_highlight',
            'homepage_testimonials_description',
            'homepage_testimonials_limit',

            'seo_title',
            'seo_description',
            'seo_keywords',
            'seo_robots',
            'seo_og_image_url',

            'footer_text',
            'footer_copyright',
            'footer_show_social_links',
            'footer_show_tagline_badge',
            'footer_show_contact_cards',
            'footer_show_contact_details',
            'social_instagram_url',
            'social_tiktok_url',
            'social_facebook_url',
            'footer_menu_title',
            'footer_support_title',
            'footer_contact_title',
            'footer_menu_1_label',
            'footer_menu_1_url',
            'footer_menu_2_label',
            'footer_menu_2_url',
            'footer_menu_3_label',
            'footer_menu_3_url',
            'footer_menu_4_label',
            'footer_menu_4_url',
            'footer_support_1_label',
            'footer_support_1_url',
            'footer_support_1_external',
            'footer_support_2_label',
            'footer_support_2_url',
            'footer_support_2_external',
            'footer_support_3_label',
            'footer_support_3_url',
            'footer_support_3_external',
            'footer_bottom_badge_1',
            'footer_bottom_badge_2',
            'footer_bottom_badge_3',

        ];
    }
}
