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
        {{ $title ?? 'User Dashboard - IBAYSTORE' }}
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

    <div class="app-background flex min-h-screen w-full max-w-full">

        {{-- =====================================================
            DESKTOP SIDEBAR
        ====================================================== --}}
        @include('components.sidebar.dashboard-sidebar')

        {{-- =====================================================
            MOBILE SIDEBAR
        ====================================================== --}}
        @include('components.sidebar.dashboard-mobile-sidebar')

        {{-- =====================================================
            MAIN WRAPPER
        ====================================================== --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- =================================================
                TOP NAVBAR
            ================================================== --}}
            @include('components.navbar.dashboard-navbar')

            {{-- =================================================
                SUPER ADMIN PREVIEW BAR
            ================================================== --}}
            <x-ui.superadmin-preview-bar />

            {{-- =================================================
                PAGE CONTENT
            ================================================== --}}
            <main class="app-page min-w-0 flex-1 overflow-x-hidden px-4 py-5 pb-28 sm:px-5 sm:py-6 sm:pb-28 lg:px-6 lg:py-7 lg:pb-7 xl:px-8">

                <div class="app-page-container">

                    @yield('content')

                </div>

            </main>

        </div>

    </div>

    {{-- =========================================================
        MOBILE BOTTOM NAVIGATION
    ========================================================== --}}
    @include('components.navbar.dashboard-bottom-navbar')

    {{-- =========================================================
        SWEETALERT SESSION
    ========================================================== --}}
    <x-ui.sweetalert-session />

</body>

</html>
