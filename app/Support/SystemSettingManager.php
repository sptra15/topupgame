<?php

namespace App\Support;

use App\Models\SystemSetting;
use Illuminate\Support\Arr;

class SystemSettingManager
{
    /**
     * Ambil semua setting.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return SystemSetting::cachedValues();
    }

    /**
     * Ambil setting public saja.
     *
     * @return array<string, mixed>
     */
    public function public(): array
    {
        return SystemSetting::cachedPublicValues();
    }

    /**
     * Ambil setting berdasarkan key.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return Arr::get(
            $this->all(),
            $key,
            $default
        );
    }

    /**
     * Ambil public setting berdasarkan key.
     */
    public function publicGet(string $key, mixed $default = null): mixed
    {
        return Arr::get(
            $this->public(),
            $key,
            $default
        );
    }

    /**
     * Ambil setting sebagai string.
     */
    public function string(string $key, string $default = ''): string
    {
        $value = $this->get($key, $default);

        if ($value === null) {
            return $default;
        }

        return (string) $value;
    }

    /**
     * Ambil public setting sebagai string.
     */
    public function publicString(string $key, string $default = ''): string
    {
        $value = $this->publicGet($key, $default);

        if ($value === null) {
            return $default;
        }

        return (string) $value;
    }

    /**
     * Ambil setting sebagai boolean.
     */
    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->get($key, $default);

        return $this->toBool(
            value: $value,
            default: $default,
        );
    }

    /**
     * Ambil public setting sebagai boolean.
     */
    public function publicBool(string $key, bool $default = false): bool
    {
        $value = $this->publicGet($key, $default);

        return $this->toBool(
            value: $value,
            default: $default,
        );
    }

    /**
     * Ambil setting sebagai angka.
     */
    public function number(string $key, int|float $default = 0): int|float
    {
        $value = $this->get($key, $default);

        if (! is_numeric($value)) {
            return $default;
        }

        return $value + 0;
    }

    /**
     * Data brand untuk frontend.
     *
     * @return array<string, mixed>
     */
    public function brand(): array
    {
        return [
            'logo_text' => $this->publicString('brand_logo_text', 'IBAYSTORE'),
            'logo_url' => $this->publicString('brand_logo_url'),
            'favicon_url' => $this->publicString('brand_favicon_url'),
            'primary_color' => $this->publicString('brand_primary_color', '#7C3AED'),
            'secondary_color' => $this->publicString('brand_secondary_color', '#06B6D4'),
            'accent_color' => $this->publicString('brand_accent_color', '#F43F5E'),
            'dark_mode_enabled' => $this->publicBool('brand_dark_mode_enabled', true),
        ];
    }

    /**
     * Data SEO untuk frontend.
     *
     * @return array<string, mixed>
     */
    public function seo(): array
    {
        return [
            'title' => $this->publicString(
                'seo_title',
                $this->publicString('site_name', 'IBAYSTORE')
            ),

            'description' => $this->publicString(
                'seo_description',
                $this->publicString('site_description')
            ),

            'keywords' => $this->publicString('seo_keywords'),
            'robots' => $this->publicString('seo_robots', 'index,follow'),
            'og_image_url' => $this->publicString('seo_og_image_url'),
        ];
    }

    /**
     * Data kontak untuk frontend.
     *
     * @return array<string, mixed>
     */
    public function contact(): array
    {
        return [
            'email' => $this->publicString('support_email'),
            'phone' => $this->publicString('support_phone'),
            'whatsapp' => $this->publicString('support_whatsapp'),
            'address' => $this->publicString('support_address'),
            'operating_hours' => $this->publicString('support_operating_hours'),
            'whatsapp_url' => $this->whatsappUrl(),
        ];
    }

    /**
     * Data checkout setting.
     *
     * @return array<string, mixed>
     */
    public function checkout(): array
    {
        return [
            'guest_checkout_enabled' => $this->publicBool('guest_checkout_enabled', true),
            'user_checkout_enabled' => $this->publicBool('user_checkout_enabled', true),
            'wallet_payment_enabled' => $this->publicBool('wallet_payment_enabled', true),
            'voucher_enabled' => $this->publicBool('voucher_enabled', true),
            'checkout_note' => $this->publicString('checkout_note'),
            'transaction_expiry_minutes' => $this->number('transaction_expiry_minutes', 60),
        ];
    }

    /**
     * Data maintenance preview.
     *
     * @return array<string, mixed>
     */
    public function maintenance(): array
    {
        return [
            'preview_enabled' => $this->publicBool('maintenance_preview_enabled', false),
            'title' => $this->publicString('maintenance_title', 'Website Sedang Maintenance'),
            'message' => $this->publicString('maintenance_message'),
            'estimated_finish' => $this->publicString('maintenance_estimated_finish'),
            'contact_text' => $this->publicString('maintenance_contact_text'),
        ];
    }

    /**
     * Data footer.
     *
     * @return array<string, mixed>
     */
    public function footer(): array
    {
        return [
            'text' => $this->publicString(
                'footer_text',
                'Top up game online cepat, aman, dan terpercaya untuk semua gamer Indonesia.'
            ),

            'copyright' => $this->publicString(
                'footer_copyright',
                '© '.date('Y').' '.$this->siteName().'. All rights reserved.'
            ),

            'show_social_links' => $this->publicBool(
                'footer_show_social_links',
                true
            ),

            'show_tagline_badge' => $this->publicBool(
                'footer_show_tagline_badge',
                true
            ),

            'show_contact_cards' => $this->publicBool(
                'footer_show_contact_cards',
                true
            ),

            'show_contact_details' => $this->publicBool(
                'footer_show_contact_details',
                true
            ),

            'instagram_url' => $this->publicString(
                'social_instagram_url'
            ),

            'tiktok_url' => $this->publicString(
                'social_tiktok_url'
            ),

            'facebook_url' => $this->publicString(
                'social_facebook_url'
            ),

            'menu_title' => $this->publicString(
                'footer_menu_title',
                'Menu'
            ),

            'support_title' => $this->publicString(
                'footer_support_title',
                'Support'
            ),

            'contact_title' => $this->publicString(
                'footer_contact_title',
                'Kontak'
            ),

            'quick_links' => [
                [
                    'label' => $this->publicString(
                        'footer_menu_1_label',
                        'Beranda'
                    ),
                    'url' => $this->publicString(
                        'footer_menu_1_url',
                        '/'
                    ),
                ],
                [
                    'label' => $this->publicString(
                        'footer_menu_2_label',
                        'Daftar Game'
                    ),
                    'url' => $this->publicString(
                        'footer_menu_2_url',
                        '/games'
                    ),
                ],
                [
                    'label' => $this->publicString(
                        'footer_menu_3_label',
                        'Promo'
                    ),
                    'url' => $this->publicString(
                        'footer_menu_3_url',
                        '/promo'
                    ),
                ],
                [
                    'label' => $this->publicString(
                        'footer_menu_4_label',
                        'Cek Transaksi'
                    ),
                    'url' => $this->publicString(
                        'footer_menu_4_url',
                        '/cek-transaksi'
                    ),
                ],
            ],

            'support_links' => [
                [
                    'label' => $this->publicString(
                        'footer_support_1_label',
                        'Pusat Bantuan'
                    ),
                    'url' => $this->publicString(
                        'footer_support_1_url',
                        $this->whatsappUrl()
                    ),
                    'external' => $this->publicBool(
                        'footer_support_1_external',
                        true
                    ),
                ],
                [
                    'label' => $this->publicString(
                        'footer_support_2_label',
                        'Status Transaksi'
                    ),
                    'url' => $this->publicString(
                        'footer_support_2_url',
                        '/cek-transaksi'
                    ),
                    'external' => $this->publicBool(
                        'footer_support_2_external',
                        false
                    ),
                ],
                [
                    'label' => $this->publicString(
                        'footer_support_3_label',
                        'Berita & Info'
                    ),
                    'url' => $this->publicString(
                        'footer_support_3_url',
                        '/news'
                    ),
                    'external' => $this->publicBool(
                        'footer_support_3_external',
                        false
                    ),
                ],
            ],

            'bottom_badges' => [
                $this->publicString(
                    'footer_bottom_badge_1',
                    'Secure Checkout'
                ),
                $this->publicString(
                    'footer_bottom_badge_2',
                    'Fast Delivery'
                ),
                $this->publicString(
                    'footer_bottom_badge_3',
                    $this->siteName()
                ),
            ],
        ];
    }

    /**
     * Data homepage untuk frontend.
     *
     * @return array<string, mixed>
     */
    public function homepage(): array
    {
        return [
            'hero' => [
                'badge' => $this->publicString(
                    'homepage_hero_badge',
                    '⚡ Top Up Cepat, Aman, dan Praktis'
                ),

                'title' => $this->publicString(
                    'homepage_hero_title',
                    'Top Up Game Favoritmu'
                ),

                'highlight' => $this->publicString(
                    'homepage_hero_highlight',
                    'Tanpa Ribet'
                ),

                'description' => $this->publicString(
                    'homepage_hero_description',
                    'Pilih game, tentukan nominal top up, isi data akun, lalu selesaikan pembayaran menggunakan metode yang tersedia. Guest tetap dapat melakukan transaksi tanpa membuat akun.'
                ),

                'primary_button_text' => $this->publicString(
                    'homepage_hero_primary_button_text',
                    '🎮 Pilih Game Sekarang'
                ),

                'primary_button_url' => $this->publicString(
                    'homepage_hero_primary_button_url',
                    '/games'
                ),

                'secondary_button_text' => $this->publicString(
                    'homepage_hero_secondary_button_text',
                    '🔍 Cek Status Transaksi'
                ),

                'secondary_button_url' => $this->publicString(
                    'homepage_hero_secondary_button_url',
                    '/cek-transaksi'
                ),

                'background_style' => $this->publicString(
                    'homepage_hero_background_style',
                    'violet-cyan'
                ),

                'image_url' => $this->publicString(
                    'homepage_hero_image_url'
                ),

                'show_stats' => $this->publicBool(
                    'homepage_hero_show_stats',
                    true
                ),
            ],

            'stats' => [
                [
                    'value' => $this->publicString(
                        'homepage_stat_1_value',
                        '100+'
                    ),
                    'label' => $this->publicString(
                        'homepage_stat_1_label',
                        'Game Populer'
                    ),
                    'class' => 'text-violet-300',
                ],
                [
                    'value' => $this->publicString(
                        'homepage_stat_2_value',
                        '24/7'
                    ),
                    'label' => $this->publicString(
                        'homepage_stat_2_label',
                        'Proses Otomatis'
                    ),
                    'class' => 'text-cyan-300',
                ],
                [
                    'value' => $this->publicString(
                        'homepage_stat_3_value',
                        'Aman'
                    ),
                    'label' => $this->publicString(
                        'homepage_stat_3_label',
                        'Pembayaran'
                    ),
                    'class' => 'text-green-300',
                ],
            ],

            'trust' => [
                'show' => $this->publicBool(
                    'homepage_trust_show',
                    true
                ),

                'items' => [
                    [
                        'icon' => $this->publicString(
                            'homepage_trust_1_icon',
                            '⚡'
                        ),
                        'title' => $this->publicString(
                            'homepage_trust_1_title',
                            'Proses Cepat'
                        ),
                        'description' => $this->publicString(
                            'homepage_trust_1_description',
                            'Pesanan diproses setelah pembayaran diterima.'
                        ),
                    ],
                    [
                        'icon' => $this->publicString(
                            'homepage_trust_2_icon',
                            '🔒'
                        ),
                        'title' => $this->publicString(
                            'homepage_trust_2_title',
                            'Pembayaran Aman'
                        ),
                        'description' => $this->publicString(
                            'homepage_trust_2_description',
                            'Gunakan metode pembayaran yang tersedia.'
                        ),
                    ],
                    [
                        'icon' => $this->publicString(
                            'homepage_trust_3_icon',
                            '🎮'
                        ),
                        'title' => $this->publicString(
                            'homepage_trust_3_title',
                            'Banyak Pilihan Game'
                        ),
                        'description' => $this->publicString(
                            'homepage_trust_3_description',
                            'Katalog dapat dikelola melalui admin panel.'
                        ),
                    ],
                    [
                        'icon' => $this->publicString(
                            'homepage_trust_4_icon',
                            '🔍'
                        ),
                        'title' => $this->publicString(
                            'homepage_trust_4_title',
                            'Cek Transaksi'
                        ),
                        'description' => $this->publicString(
                            'homepage_trust_4_description',
                            'Pantau invoice tanpa harus membuat akun.'
                        ),
                    ],
                ],
            ],

            'steps' => [
                'show' => $this->publicBool(
                    'homepage_steps_show',
                    true
                ),

                'badge' => $this->publicString(
                    'homepage_steps_badge',
                    '🚀 Cara Top Up'
                ),

                'title' => $this->publicString(
                    'homepage_steps_title',
                    'Selesaikan Transaksi'
                ),

                'highlight' => $this->publicString(
                    'homepage_steps_highlight',
                    'dalam Empat Langkah'
                ),

                'description' => $this->publicString(
                    'homepage_steps_description',
                    'Alur sederhana agar guest maupun user login dapat membeli produk game tanpa merasa kebingungan.'
                ),

                'items' => [
                    [
                        'number' => '01',
                        'icon' => $this->publicString(
                            'homepage_step_1_icon',
                            '🎮'
                        ),
                        'title' => $this->publicString(
                            'homepage_step_1_title',
                            'Pilih Game'
                        ),
                        'description' => $this->publicString(
                            'homepage_step_1_description',
                            'Cari game dari katalog berdasarkan kebutuhan Anda.'
                        ),
                    ],
                    [
                        'number' => '02',
                        'icon' => $this->publicString(
                            'homepage_step_2_icon',
                            '💎'
                        ),
                        'title' => $this->publicString(
                            'homepage_step_2_title',
                            'Pilih Nominal'
                        ),
                        'description' => $this->publicString(
                            'homepage_step_2_description',
                            'Tentukan produk atau nominal top up yang tersedia.'
                        ),
                    ],
                    [
                        'number' => '03',
                        'icon' => $this->publicString(
                            'homepage_step_3_icon',
                            '💳'
                        ),
                        'title' => $this->publicString(
                            'homepage_step_3_title',
                            'Bayar Pesanan'
                        ),
                        'description' => $this->publicString(
                            'homepage_step_3_description',
                            'Pilih metode pembayaran dan buat invoice transaksi.'
                        ),
                    ],
                    [
                        'number' => '04',
                        'icon' => $this->publicString(
                            'homepage_step_4_icon',
                            '✅'
                        ),
                        'title' => $this->publicString(
                            'homepage_step_4_title',
                            'Pantau Status'
                        ),
                        'description' => $this->publicString(
                            'homepage_step_4_description',
                            'Cek transaksi menggunakan invoice dan email.'
                        ),
                    ],
                ],
            ],

            'featured_games' => [
                'show' => $this->publicBool(
                    'homepage_featured_games_show',
                    true
                ),

                'badge' => $this->publicString(
                    'homepage_featured_games_badge',
                    '⭐ Featured Games'
                ),

                'title' => $this->publicString(
                    'homepage_featured_games_title',
                    'Game Paling Banyak Dicari'
                ),

                'highlight' => $this->publicString(
                    'homepage_featured_games_highlight',
                    'Hari Ini'
                ),

                'description' => $this->publicString(
                    'homepage_featured_games_description',
                    'Pilih game unggulan yang dikelola langsung dari admin panel. Tandai game sebagai featured agar tampil di bagian ini.'
                ),

                'limit' => $this->number(
                    'homepage_featured_games_limit',
                    8
                ),

                'button_text' => $this->publicString(
                    'homepage_featured_games_button_text',
                    'Lihat Semua Game'
                ),

                'button_url' => $this->publicString(
                    'homepage_featured_games_button_url',
                    '/games'
                ),
            ],

            'membership_cta' => [
                'show' => $this->publicBool(
                    'homepage_membership_cta_show',
                    true
                ),

                'badge' => $this->publicString(
                    'homepage_membership_cta_badge',
                    '👑 Membership'
                ),

                'title' => $this->publicString(
                    'homepage_membership_cta_title',
                    'Upgrade ke Member dan Nikmati Harga Lebih Hemat'
                ),

                'highlight' => $this->publicString(
                    'homepage_membership_cta_highlight',
                    'Khusus Gamer Aktif'
                ),

                'description' => $this->publicString(
                    'homepage_membership_cta_description',
                    'Dapatkan akses harga khusus member, voucher eksklusif, promo terbatas, dan benefit lain untuk transaksi top up yang lebih hemat.'
                ),

                'benefit_title' => $this->publicString(
                    'homepage_membership_cta_benefit_title',
                    'Benefit Member'
                ),

                'button_text' => $this->publicString(
                    'homepage_membership_cta_button_text',
                    'Upgrade Membership'
                ),

                'button_url' => $this->publicString(
                    'homepage_membership_cta_button_url',
                    '/dashboard/membership'
                ),

                'show_plans' => $this->publicBool(
                    'homepage_membership_cta_show_plans',
                    true
                ),

                'plan_limit' => $this->number(
                    'homepage_membership_cta_plan_limit',
                    3
                ),
            ],

            'latest_news' => [
                'show' => $this->publicBool(
                    'homepage_latest_news_show',
                    true
                ),

                'badge' => $this->publicString(
                    'homepage_latest_news_badge',
                    '📰 News & Updates'
                ),

                'title' => $this->publicString(
                    'homepage_latest_news_title',
                    'Update Terbaru'
                ),

                'highlight' => $this->publicString(
                    'homepage_latest_news_highlight',
                    'Seputar Game dan Promo'
                ),

                'description' => $this->publicString(
                    'homepage_latest_news_description',
                    'Baca informasi terbaru seputar promo, event game, tutorial transaksi, membership, dan update fitur website.'
                ),

                'limit' => $this->number(
                    'homepage_latest_news_limit',
                    3
                ),

                'button_text' => $this->publicString(
                    'homepage_latest_news_button_text',
                    'Lihat Semua News'
                ),

                'button_url' => $this->publicString(
                    'homepage_latest_news_button_url',
                    '/news'
                ),
            ],

            'final_cta' => [
                'show' => $this->publicBool(
                    'homepage_final_cta_show',
                    true
                ),

                'kicker' => $this->publicString(
                    'homepage_final_cta_kicker',
                    'Mulai Sekarang'
                ),

                'title' => $this->publicString(
                    'homepage_final_cta_title',
                    'Siap Melakukan Top Up?'
                ),

                'description' => $this->publicString(
                    'homepage_final_cta_description',
                    'Buka katalog game dan pilih produk yang sesuai dengan kebutuhan Anda.'
                ),

                'primary_button_text' => $this->publicString(
                    'homepage_final_cta_primary_button_text',
                    '🎮 Pilih Game'
                ),

                'primary_button_url' => $this->publicString(
                    'homepage_final_cta_primary_button_url',
                    '/games'
                ),

                'secondary_button_text' => $this->publicString(
                    'homepage_final_cta_secondary_button_text',
                    'Buat Akun'
                ),

                'secondary_button_url' => $this->publicString(
                    'homepage_final_cta_secondary_button_url',
                    '/register'
                ),

                'secondary_guest_only' => $this->publicBool(
                    'homepage_final_cta_secondary_guest_only',
                    true
                ),
            ],

            'active_promos' => [
                'show' => $this->publicBool(
                    'homepage_active_promos_show',
                    true
                ),

                'badge' => $this->publicString(
                    'homepage_active_promos_badge',
                    '🔥 Promo Aktif'
                ),

                'title' => $this->publicString(
                    'homepage_active_promos_title',
                    'Promo Sedang Berlangsung'
                ),

                'highlight' => $this->publicString(
                    'homepage_active_promos_highlight',
                    'Jangan Sampai Lewat'
                ),

                'description' => $this->publicString(
                    'homepage_active_promos_description',
                    'Gunakan promo dan voucher aktif untuk mendapatkan harga lebih hemat saat top up game favoritmu.'
                ),

                'limit' => $this->number(
                    'homepage_active_promos_limit',
                    3
                ),

                'button_text' => $this->publicString(
                    'homepage_active_promos_button_text',
                    'Lihat Semua Promo'
                ),

                'button_url' => $this->publicString(
                    'homepage_active_promos_button_url',
                    '/promo'
                ),
            ],

            'promo' => [
                'show' => $this->publicBool(
                    'homepage_promo_show',
                    true
                ),

                'badge' => $this->publicString(
                    'homepage_promo_badge',
                    '🎁 Voucher & Promo'
                ),

                'title' => $this->publicString(
                    'homepage_promo_title',
                    'Periksa Promo Sebelum Melakukan Top Up'
                ),

                'description' => $this->publicString(
                    'homepage_promo_description',
                    'Gunakan kode voucher yang sesuai dengan tipe akun Anda. Tersedia campaign untuk guest, user login, dan member aktif.'
                ),

                'button_text' => $this->publicString(
                    'homepage_promo_button_text',
                    'Lihat Promo →'
                ),

                'button_url' => $this->publicString(
                    'homepage_promo_button_url',
                    '/promo'
                ),

                'image_url' => $this->publicString(
                    'homepage_promo_image_url'
                ),
            ],

            'testimonials' => [
                'show' => $this->publicBool(
                    'homepage_testimonials_show',
                    true
                ),

                'badge' => $this->publicString(
                    'homepage_testimonials_badge',
                    '💬 Testimoni Customer'
                ),

                'title' => $this->publicString(
                    'homepage_testimonials_title',
                    'Apa Kata Customer Kami?'
                ),

                'highlight' => $this->publicString(
                    'homepage_testimonials_highlight',
                    'Setelah Top Up'
                ),

                'description' => $this->publicString(
                    'homepage_testimonials_description',
                    'Testimoni berasal dari customer yang benar-benar pernah melakukan transaksi dan membeli produk di website ini.'
                ),

                'limit' => $this->number(
                    'homepage_testimonials_limit',
                    6
                ),
            ],
        ];
    }

    /**
     * Nama website.
     */
    public function siteName(): string
    {
        return $this->publicString('site_name', 'IBAYSTORE');
    }

    /**
     * Tagline website.
     */
    public function siteTagline(): string
    {
        return $this->publicString(
            'site_tagline',
            'Top Up Game Online Cepat, Aman, dan Terpercaya'
        );
    }

    /**
     * Deskripsi website.
     */
    public function siteDescription(): string
    {
        return $this->publicString(
            'site_description',
            'Platform top up game online modern.'
        );
    }

    /**
     * URL WhatsApp support.
     */
    public function whatsappUrl(?string $message = null): string
    {
        $number = preg_replace(
            '/[^0-9]/',
            '',
            $this->publicString('support_whatsapp')
        );

        if ($number === '') {
            return '#';
        }

        $defaultMessage = $message
            ?: 'Halo admin, saya ingin bertanya tentang layanan top up game.';

        return 'https://wa.me/'
            .$number
            .'?text='
            .urlencode($defaultMessage);
    }

    /**
     * Clear cache setting.
     */
    public function clearCache(): void
    {
        SystemSetting::clearCache();
    }

    /**
     * Konversi boolean aman.
     */
    private function toBool(mixed $value, bool $default = false): bool
    {
        if ($value === null) {
            return $default;
        }

        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (int) $value === 1;
        }

        return in_array(
            strtolower(trim((string) $value)),
            [
                '1',
                'true',
                'yes',
                'on',
                'enabled',
                'active',
            ],
            true
        );
    }
}
