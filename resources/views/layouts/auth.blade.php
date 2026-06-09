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
        {{ $title ?? 'Authentication - IBAYSTORE' }}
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

    <main class="app-background relative min-h-screen overflow-hidden">

        {{-- =====================================================
            DECORATIVE BACKGROUND
        ====================================================== --}}
        <div class="pointer-events-none absolute -left-28 top-24 h-80 w-80 rounded-full bg-violet-600/15 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -right-28 bottom-0 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl">
        </div>

        {{-- =====================================================
            PAGE WRAPPER
        ====================================================== --}}
        <div class="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-4 py-5 sm:px-6 sm:py-7 lg:px-8">

            {{-- =================================================
                HEADER
            ================================================== --}}
            <header class="flex items-center justify-between gap-4">

                <a
                    href="{{ route('home') }}"
                    class="flex min-w-0 items-center gap-3">

                    <div class="brand-mark">
                        IB
                    </div>

                    <div class="hidden min-w-0 min-[360px]:block">

                        <h1 class="truncate text-base font-black sm:text-lg">

                            IBAY<span class="gradient-text">STORE</span>

                        </h1>

                        <p class="text-[10px] text-gray-500 sm:text-xs">
                            Instant Game Top Up
                        </p>

                    </div>

                </a>

                <a
                    href="{{ route('home') }}"
                    class="app-btn app-btn-secondary min-h-0 px-3 py-2.5 text-xs sm:px-4 sm:text-sm">

                    <span>
                        ←
                    </span>

                    <span class="hidden min-[360px]:inline">
                        Kembali ke Home
                    </span>

                    <span class="min-[360px]:hidden">
                        Home
                    </span>

                </a>

            </header>

            {{-- =================================================
                AUTH CONTENT
            ================================================== --}}
            <div class="flex flex-1 items-center py-8 sm:py-12">

                <div class="w-full">

                    @yield('content')

                </div>

            </div>

            {{-- =================================================
                FOOTER
            ================================================== --}}
            <footer class="flex flex-col gap-2 border-t border-white/10 py-4 text-center text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between sm:text-left">

                <p>
                    © {{ date('Y') }} IBAYSTORE. All rights reserved.
                </p>

                <p>
                    Secure • Fast • Automatic
                </p>

            </footer>

        </div>

    </main>

    {{-- =========================================================
        SWEETALERT SESSION
    ========================================================== --}}
    <x-ui.sweetalert-session />

</body>

</html>
