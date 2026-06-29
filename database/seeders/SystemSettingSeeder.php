<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingSeeder extends Seeder
{
    /**
     * Jalankan seeder.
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
                                    $setting['key'],
                            ],
                            [
                                'group' =>
                                    $setting['group'],

                                'label' =>
                                    $setting['label'],

                                'value' =>
                                    $setting['value'],

                                'type' =>
                                    $setting['type'],

                                'options_json' =>
                                    $setting['options_json'],

                                'description' =>
                                    $setting['description'],

                                'is_public' =>
                                    $setting['is_public'],

                                'is_locked' =>
                                    $setting['is_locked'],

                                'sort_order' =>
                                    $setting['sort_order'],
                            ]
                        );
                }
            }
        );

        SystemSetting::clearCache();
    }

    /**
     * Data default system settings.
     *
     * @return array<int, array<string, mixed>>
     */
    private function settings(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | GENERAL SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'group' =>
                    'general',

                'key' =>
                    'site_name',

                'label' =>
                    'Nama Website',

                'value' =>
                    'IBAYSTORE',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Nama utama website yang tampil di frontend, title, dan beberapa bagian panel.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'general',

                'key' =>
                    'site_tagline',

                'label' =>
                    'Tagline Website',

                'value' =>
                    'Top Up Game Online Cepat, Aman, dan Terpercaya',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Tagline pendek yang menjelaskan value utama website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'general',

                'key' =>
                    'site_description',

                'label' =>
                    'Deskripsi Website',

                'value' =>
                    'Platform top up game online modern dengan proses cepat, pembayaran mudah, dan transaksi aman.',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Deskripsi singkat website untuk kebutuhan tampilan frontend dan metadata umum.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'general',

                'key' =>
                    'site_timezone',

                'label' =>
                    'Timezone Website',

                'value' =>
                    'Asia/Jakarta',

                'type' =>
                    'select',

                'options_json' =>
                    [
                        'Asia/Jakarta' =>
                            'Asia/Jakarta - WIB',

                        'Asia/Makassar' =>
                            'Asia/Makassar - WITA',

                        'Asia/Jayapura' =>
                            'Asia/Jayapura - WIT',
                    ],

                'description' =>
                    'Zona waktu default yang digunakan untuk tampilan tanggal dan jam.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'general',

                'key' =>
                    'default_currency',

                'label' =>
                    'Mata Uang Default',

                'value' =>
                    'IDR',

                'type' =>
                    'select',

                'options_json' =>
                    [
                        'IDR' =>
                            'IDR - Rupiah Indonesia',
                    ],

                'description' =>
                    'Mata uang default transaksi website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    true,

                'sort_order' =>
                    50,
            ],

            [
                'group' =>
                    'general',

                'key' =>
                    'admin_panel_name',

                'label' =>
                    'Nama Admin Panel',

                'value' =>
                    'IBAYSTORE Control Center',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Nama yang tampil pada area dashboard admin dan super admin.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    60,
            ],

            /*
            |--------------------------------------------------------------------------
            | BRAND SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'group' =>
                    'brand',

                'key' =>
                    'brand_logo_text',

                'label' =>
                    'Logo Text',

                'value' =>
                    'IBAYSTORE',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Teks logo jika logo gambar belum digunakan.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'brand',

                'key' =>
                    'brand_logo_url',

                'label' =>
                    'Logo Website',

                'value' =>
                    null,

                'type' =>
                    'image',

                'options_json' =>
                    null,

                'description' =>
                    'URL logo utama website. Bisa dikosongkan jika masih memakai logo text.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'brand',

                'key' =>
                    'brand_favicon_url',

                'label' =>
                    'Favicon Website',

                'value' =>
                    null,

                'type' =>
                    'image',

                'options_json' =>
                    null,

                'description' =>
                    'URL favicon website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'brand',

                'key' =>
                    'brand_primary_color',

                'label' =>
                    'Primary Color',

                'value' =>
                    '#7C3AED',

                'type' =>
                    'color',

                'options_json' =>
                    null,

                'description' =>
                    'Warna utama brand website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'brand',

                'key' =>
                    'brand_secondary_color',

                'label' =>
                    'Secondary Color',

                'value' =>
                    '#06B6D4',

                'type' =>
                    'color',

                'options_json' =>
                    null,

                'description' =>
                    'Warna pendukung brand website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    50,
            ],

            [
                'group' =>
                    'brand',

                'key' =>
                    'brand_accent_color',

                'label' =>
                    'Accent Color',

                'value' =>
                    '#F43F5E',

                'type' =>
                    'color',

                'options_json' =>
                    null,

                'description' =>
                    'Warna aksen untuk badge, promo, dan elemen highlight.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    60,
            ],

            [
                'group' =>
                    'brand',

                'key' =>
                    'brand_dark_mode_enabled',

                'label' =>
                    'Dark Mode Default',

                'value' =>
                    '1',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Aktifkan dark mode sebagai tampilan default website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    70,
            ],

            /*
            |--------------------------------------------------------------------------
            | CONTACT SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'group' =>
                    'contact',

                'key' =>
                    'support_email',

                'label' =>
                    'Email Support',

                'value' =>
                    'support@ibaystore.test',

                'type' =>
                    'email',

                'options_json' =>
                    null,

                'description' =>
                    'Email resmi untuk bantuan pelanggan.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'contact',

                'key' =>
                    'support_phone',

                'label' =>
                    'Nomor Telepon Support',

                'value' =>
                    '081234567890',

                'type' =>
                    'phone',

                'options_json' =>
                    null,

                'description' =>
                    'Nomor telepon support pelanggan.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'contact',

                'key' =>
                    'support_whatsapp',

                'label' =>
                    'Nomor WhatsApp Support',

                'value' =>
                    '6281234567890',

                'type' =>
                    'phone',

                'options_json' =>
                    null,

                'description' =>
                    'Nomor WhatsApp support dengan format kode negara, contoh 628xxxxxxxxxx.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'contact',

                'key' =>
                    'support_address',

                'label' =>
                    'Alamat Bisnis',

                'value' =>
                    'Indonesia',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Alamat bisnis atau lokasi operasional.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'contact',

                'key' =>
                    'support_operating_hours',

                'label' =>
                    'Jam Operasional Support',

                'value' =>
                    'Setiap hari 09:00 - 22:00 WIB',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Jam operasional layanan bantuan pelanggan.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    50,
            ],

            /*
            |--------------------------------------------------------------------------
            | SEO SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'group' =>
                    'seo',

                'key' =>
                    'seo_title',

                'label' =>
                    'SEO Title',

                'value' =>
                    'IBAYSTORE - Top Up Game Online Cepat & Aman',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Title utama untuk SEO homepage.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'seo',

                'key' =>
                    'seo_description',

                'label' =>
                    'SEO Description',

                'value' =>
                    'Top up game online cepat, aman, dan terpercaya. Tersedia berbagai pilihan game populer, pembayaran mudah, dan proses transaksi praktis.',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Meta description utama website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'seo',

                'key' =>
                    'seo_keywords',

                'label' =>
                    'SEO Keywords',

                'value' =>
                    'top up game, top up mobile legends, top up free fire, top up pubg, voucher game, ibaystore',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Keyword dasar website. Pisahkan dengan koma.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'seo',

                'key' =>
                    'seo_robots',

                'label' =>
                    'Robots Meta',

                'value' =>
                    'index,follow',

                'type' =>
                    'select',

                'options_json' =>
                    [
                        'index,follow' =>
                            'Index, Follow',

                        'noindex,nofollow' =>
                            'No Index, No Follow',

                        'noindex,follow' =>
                            'No Index, Follow',
                    ],

                'description' =>
                    'Pengaturan robots meta default website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'seo',

                'key' =>
                    'seo_og_image_url',

                'label' =>
                    'Open Graph Image',

                'value' =>
                    null,

                'type' =>
                    'image',

                'options_json' =>
                    null,

                'description' =>
                    'URL gambar default saat link website dibagikan ke sosial media.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    50,
            ],

            /*
            |--------------------------------------------------------------------------
            | CHECKOUT SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'group' =>
                    'checkout',

                'key' =>
                    'guest_checkout_enabled',

                'label' =>
                    'Guest Checkout',

                'value' =>
                    '1',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Izinkan pelanggan top up tanpa membuat akun.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'checkout',

                'key' =>
                    'user_checkout_enabled',

                'label' =>
                    'User Checkout',

                'value' =>
                    '1',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Izinkan user login melakukan checkout.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'checkout',

                'key' =>
                    'wallet_payment_enabled',

                'label' =>
                    'Wallet Payment',

                'value' =>
                    '1',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Aktifkan pembayaran menggunakan saldo wallet user.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'checkout',

                'key' =>
                    'voucher_enabled',

                'label' =>
                    'Voucher Checkout',

                'value' =>
                    '1',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Aktifkan fitur voucher atau promo code pada checkout.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'checkout',

                'key' =>
                    'checkout_note',

                'label' =>
                    'Catatan Checkout',

                'value' =>
                    'Pastikan Player ID dan Server ID sudah benar sebelum melakukan pembayaran.',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Catatan yang tampil di halaman checkout untuk mengingatkan pelanggan.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    50,
            ],

            [
                'group' =>
                    'checkout',

                'key' =>
                    'transaction_expiry_minutes',

                'label' =>
                    'Expired Transaksi Menit',

                'value' =>
                    '60',

                'type' =>
                    'number',

                'options_json' =>
                    null,

                'description' =>
                    'Durasi transaksi sebelum dianggap expired jika belum dibayar.',

                'is_public' =>
                    false,

                'is_locked' =>
                    false,

                'sort_order' =>
                    60,
            ],

            /*
            |--------------------------------------------------------------------------
            | MAINTENANCE SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'group' =>
                    'maintenance',

                'key' =>
                    'maintenance_preview_enabled',

                'label' =>
                    'Maintenance Preview',

                'value' =>
                    '0',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Aktifkan tampilan preview maintenance di frontend tanpa menjalankan php artisan down.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'maintenance',

                'key' =>
                    'maintenance_title',

                'label' =>
                    'Judul Maintenance',

                'value' =>
                    'Website Sedang Maintenance',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Judul yang tampil ketika maintenance preview aktif.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'maintenance',

                'key' =>
                    'maintenance_message',

                'label' =>
                    'Pesan Maintenance',

                'value' =>
                    'Kami sedang melakukan peningkatan sistem agar layanan top up menjadi lebih cepat dan stabil. Silakan kembali beberapa saat lagi.',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Pesan yang tampil pada halaman maintenance preview.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'maintenance',

                'key' =>
                    'maintenance_estimated_finish',

                'label' =>
                    'Estimasi Maintenance Selesai',

                'value' =>
                    null,

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Estimasi maintenance selesai, contoh: Hari ini pukul 22:00 WIB.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'maintenance',

                'key' =>
                    'maintenance_contact_text',

                'label' =>
                    'Teks Kontak Maintenance',

                'value' =>
                    'Butuh bantuan? Hubungi customer support kami melalui WhatsApp.',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Teks bantuan yang tampil pada halaman maintenance preview.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    50,
            ],

            /*
            |--------------------------------------------------------------------------
            | FOOTER SETTINGS
            |--------------------------------------------------------------------------
            */

            [
                'group' =>
                    'footer',

                'key' =>
                    'footer_text',

                'label' =>
                    'Footer Text',

                'value' =>
                    'Top up game online cepat, aman, dan terpercaya untuk semua gamer Indonesia.',

                'type' =>
                    'textarea',

                'options_json' =>
                    null,

                'description' =>
                    'Teks deskripsi singkat pada footer website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    10,
            ],

            [
                'group' =>
                    'footer',

                'key' =>
                    'footer_copyright',

                'label' =>
                    'Copyright Text',

                'value' =>
                    '© '.date('Y').' IBAYSTORE. All rights reserved.',

                'type' =>
                    'text',

                'options_json' =>
                    null,

                'description' =>
                    'Teks copyright pada footer website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    20,
            ],

            [
                'group' =>
                    'footer',

                'key' =>
                    'footer_show_social_links',

                'label' =>
                    'Tampilkan Social Links',

                'value' =>
                    '1',

                'type' =>
                    'boolean',

                'options_json' =>
                    null,

                'description' =>
                    'Tampilkan link sosial media pada footer.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    30,
            ],

            [
                'group' =>
                    'footer',

                'key' =>
                    'social_instagram_url',

                'label' =>
                    'Instagram URL',

                'value' =>
                    null,

                'type' =>
                    'url',

                'options_json' =>
                    null,

                'description' =>
                    'URL Instagram resmi website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    40,
            ],

            [
                'group' =>
                    'footer',

                'key' =>
                    'social_tiktok_url',

                'label' =>
                    'TikTok URL',

                'value' =>
                    null,

                'type' =>
                    'url',

                'options_json' =>
                    null,

                'description' =>
                    'URL TikTok resmi website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    50,
            ],

            [
                'group' =>
                    'footer',

                'key' =>
                    'social_facebook_url',

                'label' =>
                    'Facebook URL',

                'value' =>
                    null,

                'type' =>
                    'url',

                'options_json' =>
                    null,

                'description' =>
                    'URL Facebook resmi website.',

                'is_public' =>
                    true,

                'is_locked' =>
                    false,

                'sort_order' =>
                    60,
            ],
        ];
    }
}
