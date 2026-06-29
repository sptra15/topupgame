<?php

namespace App\View\Composers;

use App\Support\SystemSettingManager;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class SystemSettingViewComposer
{
    /**
     * Inject data setting ke semua view.
     */
    public function compose(View $view): void
    {
        $view->with(
            $this->viewData()
        );
    }

    /**
     * Data setting untuk semua view.
     *
     * @return array<string, mixed>
     */
    private function viewData(): array
    {
        try {
            if (
                ! Schema::hasTable(
                    'system_settings'
                )
            ) {
                return $this->fallbackData();
            }

            /** @var SystemSettingManager $manager */
            $manager =
                app(
                    SystemSettingManager::class
                );

            $siteSettings = [
                'site_name' =>
                    $manager->siteName(),

                'site_tagline' =>
                    $manager->siteTagline(),

                'site_description' =>
                    $manager->siteDescription(),
            ];

            return [
                'siteSettings' =>
                    $siteSettings,

                'publicSystemSettings' =>
                    $manager->public(),

                'brandSettings' =>
                    $manager->brand(),

                'seoSettings' =>
                    $manager->seo(),

                'contactSettings' =>
                    $manager->contact(),

                'checkoutSettings' =>
                    $manager->checkout(),

                'maintenanceSettings' =>
                    $manager->maintenance(),

                'footerSettings' =>
                    $manager->footer(),
            ];
        } catch (Throwable) {
            return $this->fallbackData();
        }
    }

    /**
     * Fallback agar view tetap aman walaupun table setting belum ada.
     *
     * @return array<string, mixed>
     */
    private function fallbackData(): array
    {
        return [
            'siteSettings' => [
                'site_name' =>
                    config(
                        'app.name',
                        'IBAYSTORE'
                    ),

                'site_tagline' =>
                    'Top Up Game Online Cepat, Aman, dan Terpercaya',

                'site_description' =>
                    'Platform top up game online modern.',
            ],

            'publicSystemSettings' =>
                [],

            'brandSettings' => [
                'logo_text' =>
                    config(
                        'app.name',
                        'IBAYSTORE'
                    ),

                'logo_url' =>
                    '',

                'favicon_url' =>
                    '',

                'primary_color' =>
                    '#7C3AED',

                'secondary_color' =>
                    '#06B6D4',

                'accent_color' =>
                    '#F43F5E',

                'dark_mode_enabled' =>
                    true,
            ],

            'seoSettings' => [
                'title' =>
                    config(
                        'app.name',
                        'IBAYSTORE'
                    ),

                'description' =>
                    'Platform top up game online modern.',

                'keywords' =>
                    'top up game, voucher game, ibaystore',

                'robots' =>
                    'index,follow',

                'og_image_url' =>
                    '',
            ],

            'contactSettings' => [
                'email' =>
                    '',

                'phone' =>
                    '',

                'whatsapp' =>
                    '',

                'address' =>
                    '',

                'operating_hours' =>
                    '',

                'whatsapp_url' =>
                    '#',
            ],

            'checkoutSettings' => [
                'guest_checkout_enabled' =>
                    true,

                'user_checkout_enabled' =>
                    true,

                'wallet_payment_enabled' =>
                    true,

                'voucher_enabled' =>
                    true,

                'checkout_note' =>
                    'Pastikan data akun game sudah benar sebelum melakukan pembayaran.',

                'transaction_expiry_minutes' =>
                    60,
            ],

            'maintenanceSettings' => [
                'preview_enabled' =>
                    false,

                'title' =>
                    'Website Sedang Maintenance',

                'message' =>
                    'Kami sedang melakukan peningkatan sistem.',

                'estimated_finish' =>
                    '',

                'contact_text' =>
                    '',
            ],

            'footerSettings' => [
                'text' =>
                    'Top up game online cepat, aman, dan terpercaya.',

                'copyright' =>
                    '© '.date('Y').' IBAYSTORE. All rights reserved.',

                'show_social_links' =>
                    true,

                'instagram_url' =>
                    '',

                'tiktok_url' =>
                    '',

                'facebook_url' =>
                    '',
            ],
        ];
    }
}