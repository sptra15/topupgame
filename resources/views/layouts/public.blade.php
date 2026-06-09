<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>
        {{ $title ?? 'IBAYSTORE - Top Up Game' }}
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="min-h-screen overflow-x-hidden bg-slate-950 text-white">

    {{-- =========================================================
        TOAST NOTIFICATION
    ========================================================== --}}
    @include('components.toasts.toast-container')

    <div class="app-background min-h-screen">

        {{-- =====================================================
            DESKTOP NAVBAR
        ====================================================== --}}
        @include('components.navbar.public-navbar')

        {{-- =====================================================
            MOBILE SLIDE MENU
        ====================================================== --}}
        @include('components.navbar.public-mobile-menu')

        {{-- =====================================================
            MAIN CONTENT
        ====================================================== --}}
        <main class="min-h-screen w-full max-w-full overflow-x-hidden">

            @yield('content')

        </main>

        {{-- =====================================================
            FOOTER
        ====================================================== --}}
        <div class="pb-20 lg:pb-0">

            @include('components.footers.public-footer')

        </div>

        {{-- =====================================================
            MOBILE BOTTOM NAVIGATION
        ====================================================== --}}
        @include('components.navbar.public-bottom-navbar')

    </div>

    {{-- =========================================================
        SWEETALERT SESSION
    ========================================================== --}}
    <x-ui.sweetalert-session />

</body>

</html>
