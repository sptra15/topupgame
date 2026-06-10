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

{{-- =========================================================
    OVERLAY
========================================================== --}}
<div
    x-show="mobileSidebarOpen"
    x-transition.opacity.duration.200ms
    x-cloak
    @click="closeMobileSidebar()"
    class="fixed inset-0 z-80 bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- =========================================================
    MOBILE SIDEBAR
========================================================== --}}
<aside
    :data-mobile-sidebar-open="mobileSidebarOpen
        ? 'true'
        : 'false'"
    :class="mobileSidebarOpen
        ? 'translate-x-0'
        : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-90 flex w-[88vw] max-w-sm flex-col border-r border-white/10 bg-slate-950 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- =====================================================
        HEADER
    ====================================================== --}}
    <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-4">

        <a
            href="{{ route('superadmin.dashboard') }}"
            @click="closeMobileSidebar()"
            class="flex min-w-0 items-center gap-3">

            <div class="brand-mark shrink-0">

                IB

            </div>

            <div class="min-w-0">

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
            @click="closeMobileSidebar()"
            aria-label="Tutup sidebar super admin"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-sm text-gray-400 transition hover:bg-white/10 hover:text-white">

            ✕

        </button>

    </div>

    {{-- =====================================================
        NAVIGATION
    ====================================================== --}}
    <div class="responsive-scroll min-h-0 flex-1 overflow-y-auto overflow-x-hidden px-3 py-5">

        <x-sidebar.superadmin-navigation
            :mobile="true"
        />

    </div>

    {{-- =====================================================
        PROFILE & LOGOUT
    ====================================================== --}}
    <div class="shrink-0 border-t border-white/10 p-3">

        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-sm font-black text-violet-300">

                    {{ $userInitials }}

                </div>

                <div class="min-w-0 flex-1">

                    <h3 class="truncate text-xs font-black">

                        {{ $userName }}

                    </h3>

                    <p class="mt-1 truncate text-[10px] text-gray-500">

                        Full System Access

                    </p>

                </div>

            </div>

            <form
                action="{{ route('logout') }}"
                method="POST"
                class="mt-3">

                @csrf

                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                    🚪 Logout

                </button>

            </form>

        </div>

    </div>

</aside>
