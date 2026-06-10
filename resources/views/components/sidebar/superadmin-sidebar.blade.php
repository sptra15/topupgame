@php
    $authUser =
        auth()->user();

    $userName =
        trim(
            (string) (
                $authUser?->name
                ?? 'Super Admin'
            )
        );

    $userInitials =
        collect(
            preg_split(
                '/\s+/',
                $userName
            ) ?: []
        )
            ->filter()
            ->take(2)
            ->map(
                fn (string $word): string =>
                    strtoupper(
                        substr(
                            $word,
                            0,
                            1
                        )
                    )
            )
            ->implode('');

    $userInitials =
        $userInitials !== ''
            ? $userInitials
            : 'SA';
@endphp

<aside
    :class="desktopSidebarCollapsed
        ? 'w-[5.75rem]'
        : 'w-[18.5rem]'"
    class="fixed inset-y-0 left-0 z-50 hidden border-r border-white/10 bg-slate-950/95 shadow-2xl transition-[width] duration-300 lg:flex lg:flex-col">

    {{-- =========================================================
        BRAND
    ========================================================== --}}
    <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-4">

        <a
            href="{{ route('superadmin.dashboard') }}"
            class="flex min-w-0 items-center gap-3">

            <div class="brand-mark shrink-0">

                IB

            </div>

            <div
                x-show="! desktopSidebarCollapsed"
                x-cloak
                class="min-w-0">

                <h1 class="truncate text-base font-black">

                    IBAY<span class="gradient-text">STORE</span>

                </h1>

                <p class="mt-1 truncate text-[10px] font-bold uppercase tracking-widest text-violet-400">

                    Super Admin Panel

                </p>

            </div>

        </a>

        <button
            type="button"
            @click="toggleDesktopSidebar()"
            aria-label="Toggle sidebar"
            class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-sm text-gray-400 transition hover:bg-white/10 hover:text-white xl:flex">

            <span
                x-show="! desktopSidebarCollapsed"
                x-cloak>

                ←

            </span>

            <span
                x-show="desktopSidebarCollapsed"
                x-cloak>

                →

            </span>

        </button>

    </div>

    {{-- =========================================================
        NAVIGATION
    ========================================================== --}}
    <div class="responsive-scroll min-h-0 flex-1 overflow-y-auto overflow-x-hidden px-3 py-5">

        <x-sidebar.superadmin-navigation />

    </div>

    {{-- =========================================================
        PROFILE SUMMARY
    ========================================================== --}}
    <div class="shrink-0 border-t border-white/10 p-3">

        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-sm font-black text-violet-300">

                    {{ $userInitials }}

                </div>

                <div
                    x-show="! desktopSidebarCollapsed"
                    x-cloak
                    class="min-w-0 flex-1">

                    <h3 class="truncate text-xs font-black">

                        {{ $userName }}

                    </h3>

                    <p class="mt-1 truncate text-[10px] text-gray-500">

                        Full System Access

                    </p>

                </div>

            </div>

        </div>

    </div>

</aside>
