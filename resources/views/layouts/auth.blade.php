<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Authentication - TopUp Game' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="min-h-screen overflow-x-hidden bg-slate-950 text-white">

    {{-- Toast Notification --}}
    @include('components.toasts.toast-container')

    <main class="relative min-h-screen overflow-hidden">

        {{-- Background --}}
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.26),transparent_38%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.16),transparent_34%)]">
        </div>

        <div class="absolute -left-24 top-24 h-72 w-72 rounded-full bg-violet-600/20 blur-3xl sm:h-96 sm:w-96">
        </div>

        <div class="absolute -right-24 bottom-0 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl sm:h-96 sm:w-96">
        </div>

        {{-- Content --}}
        <div class="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-4 py-5 sm:px-6 sm:py-7 lg:px-8">

            {{-- Header --}}
            <header class="flex items-center justify-between gap-4">

                <a
                    href="{{ route('home') }}"
                    class="flex min-w-0 items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 text-sm font-black shadow-lg shadow-violet-500/20 sm:h-12 sm:w-12">

                        TG

                    </div>

                    <div class="hidden min-w-0 min-[360px]:block">

                        <h1 class="truncate text-base font-black sm:text-lg">

                            TOPUP<span class="gradient-text">GAME</span>

                        </h1>

                        <p class="text-[10px] text-gray-500 sm:text-xs">

                            Instant Game Top Up

                        </p>

                    </div>

                </a>

                <a
                    href="{{ route('home') }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10 sm:rounded-2xl sm:px-4 sm:py-3 sm:text-sm">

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

            {{-- Page --}}
            <div class="flex flex-1 items-center py-8 sm:py-12">

                <div class="w-full">

                    @yield('content')

                </div>

            </div>

            {{-- Footer --}}
            <footer class="flex flex-col gap-2 border-t border-white/10 py-4 text-center text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between sm:text-left">

                <p>
                    © {{ date('Y') }} TopUp Game. All rights reserved.
                </p>

                <p>
                    Secure • Fast • Automatic
                </p>

            </footer>

        </div>

    </main>

</body>
</html>