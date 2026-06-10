@php
    $authUser =
        auth()->user();

    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        ) ?? false;

    $userName =
        trim(
            (string) (
                $authUser?->name
                ?? 'Administrator'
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
            : 'A';

    $roleLabel =
        $isSuperAdmin
            ? 'Super Admin Access'
            : 'Administrator';
@endphp

{{-- =========================================================
    OVERLAY
========================================================== --}}
<div
    id="adminMobileSidebarOverlay"
    onclick="closeAdminMobileSidebar()"
    class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- =========================================================
    MOBILE SIDEBAR
========================================================== --}}
<aside
    id="adminMobileSidebar"
    class="fixed inset-y-0 left-0 z-60 w-[88%] max-w-sm -translate-x-full overflow-y-auto border-r border-white/10 bg-slate-950 p-5 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- =====================================================
        HEADER
    ====================================================== --}}
    <div class="flex items-center justify-between gap-4">

        <x-ui.brand
            :href="route('admin.dashboard')"
            subtitle="Admin Operations"
            :compact="true"
        />

        <button
            type="button"
            onclick="closeAdminMobileSidebar()"
            aria-label="Tutup menu admin"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 transition hover:bg-white/10">

            ✕

        </button>

    </div>

    {{-- =====================================================
        PROFILE CARD
    ====================================================== --}}
    <article class="mt-7 rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4">

        <div class="flex items-center gap-4">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black">

                {{ $userInitials }}

            </div>

            <div class="min-w-0">

                <h2 class="truncate font-black">

                    {{ $userName }}

                </h2>

                <p class="mt-1 truncate text-xs text-gray-400">

                    {{ $authUser?->email }}

                </p>

                <span class="mt-2 inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-[10px] font-bold text-violet-300">

                    {{ $roleLabel }}

                </span>

            </div>

        </div>

    </article>

    {{-- =====================================================
        NAVIGATION
    ====================================================== --}}
    <div class="mt-7">

        <x-sidebar.admin-navigation
            :mobile="true"
        />

    </div>

    {{-- =====================================================
        QUICK LINKS
    ====================================================== --}}
    <div class="mt-7 space-y-3">

        <a
            href="{{ route('home') }}"
            target="_blank"
            onclick="closeAdminMobileSidebar()"
            class="flex w-full items-center justify-center gap-2 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-center text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">

            🌐 Buka Website

        </a>

        @if ($isSuperAdmin)

            <a
                href="{{ route('superadmin.dashboard') }}"
                onclick="closeAdminMobileSidebar()"
                class="flex w-full items-center justify-center gap-2 rounded-2xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-center text-sm font-black text-violet-300 transition hover:bg-violet-500/20">

                ← Super Admin Panel

            </a>

        @endif

    </div>

    {{-- =====================================================
        LOGOUT
    ====================================================== --}}
    <form
        method="POST"
        action="{{ route('logout') }}"
        class="mt-7">

        @csrf

        <button
            type="submit"
            class="flex w-full items-center justify-center gap-3 rounded-2xl border border-red-500/20 bg-red-500/10 px-4 py-3.5 text-sm font-black text-red-300 transition hover:bg-red-500/20">

            🚪 Logout

        </button>

    </form>

</aside>
