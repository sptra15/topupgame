@php
    $homeRouteExists =
        Route::has('home');

    $systemHealthRouteExists =
        Route::has(
            'superadmin.system-health.index'
        );
@endphp

<header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/85 backdrop-blur-xl">

    <div class="flex min-h-20 items-center justify-between gap-4 px-4 py-3 sm:px-5 lg:px-7">

        {{-- Left Section --}}
        <div class="flex min-w-0 items-center gap-3">

            {{-- Mobile Sidebar Button --}}
            <button
                type="button"
                @click="openMobileSidebar()"
                aria-label="Open mobile sidebar"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 lg:hidden">

                ☰

            </button>

            <div class="min-w-0">

                <p class="text-[10px] font-bold uppercase tracking-widest text-violet-400 sm:text-xs">
                    Super Admin Panel
                </p>

                <h2 class="mt-1 truncate text-sm font-black sm:text-base">
                    System Control Center
                </h2>

            </div>

        </div>

        {{-- Right Section --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">

            {{-- Website Preview --}}
            <a
                href="{{ $homeRouteExists
                    ? route('home')
                    : '/' }}"
                target="_blank"
                class="hidden rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold text-gray-300 transition hover:bg-white/10 hover:text-white sm:inline-flex">

                🌐 View Website

            </a>

            {{-- Health Status --}}
            <a
                href="{{ $systemHealthRouteExists
                    ? route('superadmin.system-health.index')
                    : '#' }}"
                class="hidden items-center gap-2 rounded-xl border border-green-500/20 bg-green-500/10 px-4 py-3 text-xs font-bold text-green-300 transition hover:bg-green-500/20 md:flex">

                <span class="h-2 w-2 rounded-full bg-green-400"></span>

                System Healthy

            </a>

            {{-- Notification --}}
            <button
                type="button"
                onclick="showToast('info', 'Notification center akan dihubungkan pada tahap backend.')"
                aria-label="Open notification center"
                class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 transition hover:bg-white/10">

                🔔

                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-red-500"></span>

            </button>

            {{-- Profile --}}
            <button
                type="button"
                onclick="showToast('info', 'Profile dropdown akan dihubungkan pada tahap backend.')"
                aria-label="Open profile menu"
                class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-500/20 text-xs font-black text-violet-300 transition hover:bg-violet-500/30">

                SA

            </button>

        </div>

    </div>

</header>
