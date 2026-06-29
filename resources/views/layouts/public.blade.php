<!DOCTYPE html>
<html lang="id">
<head>
    @php
        /*
        |--------------------------------------------------------------------------
        | PUBLIC LAYOUT SYSTEM SETTINGS
        |--------------------------------------------------------------------------
        |
        | Variabel ini otomatis tersedia dari:
        |
        | App\View\Composers\SystemSettingViewComposer
        |
        | Data ini berasal dari tabel system_settings.
        |
        */

        $siteSettings =
            $siteSettings
            ??
            [];

        $brandSettings =
            $brandSettings
            ??
            [];

        $seoSettings =
            $seoSettings
            ??
            [];

        $contactSettings =
            $contactSettings
            ??
            [];

        $checkoutSettings =
            $checkoutSettings
            ??
            [];

        $maintenanceSettings =
            $maintenanceSettings
            ??
            [];

        $footerSettings =
            $footerSettings
            ??
            [];

        $siteName =
            trim(
                (string) (
                    $siteSettings['site_name']
                    ??
                    config(
                        'app.name',
                        'IBAYSTORE'
                    )
                )
            );

        $siteTagline =
            trim(
                (string) (
                    $siteSettings['site_tagline']
                    ??
                    'Top Up Game Online Cepat, Aman, dan Terpercaya'
                )
            );

        $siteDescription =
            trim(
                (string) (
                    $siteSettings['site_description']
                    ??
                    'Platform top up game online modern.'
                )
            );

        $pageTitle =
            trim(
                (string) (
                    $title
                    ??
                    $seoSettings['title']
                    ??
                    $siteName
                )
            );

        $metaTitle =
            $pageTitle !== ''
                ? $pageTitle
                : $siteName;

        $metaDescription =
            trim(
                (string) (
                    $description
                    ??
                    $metaDescription
                    ??
                    $seoSettings['description']
                    ??
                    $siteDescription
                )
            );

        $metaKeywords =
            trim(
                (string) (
                    $keywords
                    ??
                    $seoSettings['keywords']
                    ??
                    ''
                )
            );

        $metaRobots =
            trim(
                (string) (
                    $robots
                    ??
                    $seoSettings['robots']
                    ??
                    'index,follow'
                )
            );

        $ogImage =
            trim(
                (string) (
                    $ogImage
                    ??
                    $seoSettings['og_image_url']
                    ??
                    ''
                )
            );

        $faviconUrl =
            trim(
                (string) (
                    $brandSettings['favicon_url']
                    ??
                    ''
                )
            );

        $brandPrimaryColor =
            trim(
                (string) (
                    $brandSettings['primary_color']
                    ??
                    '#7C3AED'
                )
            );

        $brandSecondaryColor =
            trim(
                (string) (
                    $brandSettings['secondary_color']
                    ??
                    '#06B6D4'
                )
            );

        $brandAccentColor =
            trim(
                (string) (
                    $brandSettings['accent_color']
                    ??
                    '#F43F5E'
                )
            );

        $maintenancePreviewEnabled =
            (bool) (
                $maintenanceSettings['preview_enabled']
                ??
                false
            );

        $maintenanceTitle =
            trim(
                (string) (
                    $maintenanceSettings['title']
                    ??
                    'Website Sedang Maintenance'
                )
            );

        $maintenanceMessage =
            trim(
                (string) (
                    $maintenanceSettings['message']
                    ??
                    'Kami sedang melakukan peningkatan sistem.'
                )
            );

        $currentUrl =
            url()
                ->current();

        /*
        |--------------------------------------------------------------------------
        | MIDTRANS FRONTEND CONFIGURATION
        |--------------------------------------------------------------------------
        |
        | Data Midtrans ini aman untuk browser karena hanya mengambil:
        |
        | - status available
        | - environment
        | - client key
        | - snap script URL
        |
        | Server key tidak pernah dikirim ke frontend.
        |
        */

        $midtransFrontend = [
            'is_available' =>
                false,

            'environment' =>
                null,

            'client_key' =>
                '',

            'snap_script_url' =>
                '',
        ];

        try {
            $midtransFrontend =
                app(
                    \App\Services\MidtransService::class
                )
                    ->frontendConfig();
        } catch (\Throwable $exception) {
            $midtransFrontend = [
                'is_available' =>
                    false,

                'environment' =>
                    null,

                'client_key' =>
                    '',

                'snap_script_url' =>
                    '',
            ];
        }

        $midtransIsAvailable =
            (bool) (
                $midtransFrontend[
                    'is_available'
                ]
                ??
                false
            );

        $midtransClientKey =
            trim(
                (string) (
                    $midtransFrontend[
                        'client_key'
                    ]
                    ??
                    ''
                )
            );

        $midtransSnapScriptUrl =
            trim(
                (string) (
                    $midtransFrontend[
                        'snap_script_url'
                    ]
                    ??
                    ''
                )
            );

        $shouldLoadMidtransSnap =
            $midtransIsAvailable
            &&
            $midtransClientKey !== ''
            &&
            $midtransSnapScriptUrl !== '';
    @endphp

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>

    @if ($metaDescription !== '')

        <meta
            name="description"
            content="{{ $metaDescription }}">

    @endif

    @if ($metaKeywords !== '')

        <meta
            name="keywords"
            content="{{ $metaKeywords }}">

    @endif

    <meta
        name="robots"
        content="{{ $metaRobots }}">

    <meta
        name="theme-color"
        content="{{ $brandPrimaryColor }}">

    <meta
        name="application-name"
        content="{{ $siteName }}">

    <meta
        property="og:site_name"
        content="{{ $siteName }}">

    <meta
        property="og:title"
        content="{{ $metaTitle }}">

    @if ($metaDescription !== '')

        <meta
            property="og:description"
            content="{{ $metaDescription }}">

    @endif

    <meta
        property="og:type"
        content="website">

    <meta
        property="og:url"
        content="{{ $currentUrl }}">

    @if ($ogImage !== '')

        <meta
            property="og:image"
            content="{{ $ogImage }}">

    @endif

    <meta
        name="twitter:card"
        content="{{ $ogImage !== '' ? 'summary_large_image' : 'summary' }}">

    <meta
        name="twitter:title"
        content="{{ $metaTitle }}">

    @if ($metaDescription !== '')

        <meta
            name="twitter:description"
            content="{{ $metaDescription }}">

    @endif

    @if ($ogImage !== '')

        <meta
            name="twitter:image"
            content="{{ $ogImage }}">

    @endif

    @if ($faviconUrl !== '')

        <link
            rel="icon"
            href="{{ $faviconUrl }}">

        <link
            rel="shortcut icon"
            href="{{ $faviconUrl }}">

    @endif

    {{-- ============================================================
        BRAND CSS VARIABLES
    ============================================================= --}}
    <style>
        :root {
            --brand-primary: {{ $brandPrimaryColor }};
            --brand-secondary: {{ $brandSecondaryColor }};
            --brand-accent: {{ $brandAccentColor }};
        }
    </style>

    {{-- ============================================================
        VITE ASSETS
    ============================================================= --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- ============================================================
        MIDTRANS SNAP JS
    ============================================================= --}}
    @if ($shouldLoadMidtransSnap)

        <script
            type="text/javascript"
            src="{{ $midtransSnapScriptUrl }}"
            data-client-key="{{ $midtransClientKey }}">
        </script>

    @endif

    {{-- ============================================================
        SAFE GLOBAL FRONTEND STATE
    ============================================================= --}}
    <script>
        window.IBAYSTORE =
            window.IBAYSTORE
            ??
            {};

        window.IBAYSTORE.app = {
            name:
                @json($siteName),

            tagline:
                @json($siteTagline),

            description:
                @json($siteDescription),

            brand: {
                primaryColor:
                    @json($brandPrimaryColor),

                secondaryColor:
                    @json($brandSecondaryColor),

                accentColor:
                    @json($brandAccentColor)
            },

            checkout: {
                guestCheckoutEnabled:
                    @json((bool) ($checkoutSettings['guest_checkout_enabled'] ?? true)),

                userCheckoutEnabled:
                    @json((bool) ($checkoutSettings['user_checkout_enabled'] ?? true)),

                walletPaymentEnabled:
                    @json((bool) ($checkoutSettings['wallet_payment_enabled'] ?? true)),

                voucherEnabled:
                    @json((bool) ($checkoutSettings['voucher_enabled'] ?? true)),

                transactionExpiryMinutes:
                    @json((int) ($checkoutSettings['transaction_expiry_minutes'] ?? 60))
            },

            contact: {
                email:
                    @json($contactSettings['email'] ?? ''),

                phone:
                    @json($contactSettings['phone'] ?? ''),

                whatsapp:
                    @json($contactSettings['whatsapp'] ?? ''),

                whatsappUrl:
                    @json($contactSettings['whatsapp_url'] ?? '#')
            },

            maintenance: {
                previewEnabled:
                    @json($maintenancePreviewEnabled),

                title:
                    @json($maintenanceTitle),

                message:
                    @json($maintenanceMessage)
            }
        };

        window.IBAYSTORE.midtrans = {
            isAvailable:
                @json($midtransIsAvailable),

            snapLoaded:
                @json($shouldLoadMidtransSnap),

            environment:
                @json(
                    $midtransFrontend[
                        'environment'
                    ]
                    ??
                    null
                ),

            message:
                @json(
                    $midtransIsAvailable
                        ? 'Midtrans siap digunakan.'
                        : 'Payment gateway Midtrans belum tersedia. Hubungi administrator.'
                )
        };
    </script>

    {{-- ============================================================
        OPTIONAL PAGE HEAD CONTENT
    ============================================================= --}}
    @stack('head')
</head>

<body class="min-h-screen overflow-x-hidden bg-slate-950 text-white">

    {{-- ============================================================
        TOAST NOTIFICATION
    ============================================================= --}}
    @include('components.toasts.toast-container')

    {{-- ============================================================
        MAINTENANCE PREVIEW BAR
    ============================================================= --}}
    @if ($maintenancePreviewEnabled)

        <div class="border-b border-amber-400/20 bg-amber-500/10 px-4 py-3 text-center text-sm font-bold text-amber-100">

            <span class="mr-2">
                🚧
            </span>

            {{ $maintenanceTitle }}

            @if ($maintenanceMessage !== '')

                <span class="hidden text-amber-100/80 sm:inline">
                    —
                    {{ \Illuminate\Support\Str::limit($maintenanceMessage, 110) }}
                </span>

            @endif

        </div>

    @endif

    {{-- ============================================================
        DESKTOP NAVBAR
    ============================================================= --}}
    @include('components.navbar.public-navbar')

    {{-- ============================================================
        MOBILE SLIDE MENU
    ============================================================= --}}
    @include('components.navbar.public-mobile-menu')

    {{-- ============================================================
        MAIN CONTENT
    ============================================================= --}}
    <main class="min-h-screen w-full max-w-full overflow-x-hidden">

        @yield('content')

    </main>

    {{-- ============================================================
        FOOTER
    ============================================================= --}}
    <div class="pb-20 lg:pb-0">

        @include('components.footers.public-footer')

    </div>

    {{-- ============================================================
        MOBILE BOTTOM NAVIGATION
    ============================================================= --}}
    @include('components.navbar.public-bottom-navbar')

    {{-- ============================================================
        OPTIONAL PAGE SCRIPTS
    ============================================================= --}}
    @stack('scripts')
</body>
</html>