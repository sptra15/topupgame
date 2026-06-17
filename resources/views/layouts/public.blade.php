<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'TopUp Game' }}</title>

    {{-- ============================================================
        VITE ASSETS
    ============================================================= --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- ============================================================
        MIDTRANS SNAP FRONTEND CONFIGURATION
    ============================================================= --}}
    @php
        /**
         * Ambil konfigurasi Midtrans yang aman untuk browser.
         *
         * Data berasal dari:
         *
         * Super Admin Panel
         * └── API Integrations
         *     └── Midtrans
         *
         * Method frontendConfig() hanya mengembalikan:
         *
         * - status tersedia atau tidak
         * - environment sandbox atau production
         * - Client Key
         * - URL Snap JS
         *
         * Server Key tidak pernah dikirim ke Blade.
         */
        $midtransFrontend =
            app(
                \App\Services\MidtransService::class
            )
                ->frontendConfig();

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

        /**
         * Library Snap hanya dimuat jika konfigurasi Midtrans lengkap.
         *
         * Halaman publik tetap dapat dibuka walaupun integrasi Midtrans
         * belum diaktifkan oleh super admin.
         */
        $shouldLoadMidtransSnap =
            $midtransIsAvailable
            &&
            $midtransClientKey
            !==
            ''
            &&
            $midtransSnapScriptUrl
            !==
            '';
    @endphp

    @if ($shouldLoadMidtransSnap)

        {{-- ========================================================
            OFFICIAL MIDTRANS SNAP JS
        ========================================================= --}}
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

        /**
         * Informasi aman untuk frontend.
         *
         * Jangan pernah menambahkan Server Key ke object ini.
         */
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
