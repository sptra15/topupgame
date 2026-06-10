@php
    $authUser =
        auth()->user();

    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        ) ?? false;

    $isMember =
        $authUser
        && method_exists(
            $authUser,
            'isMemberActive'
        )
            ? $authUser->isMemberActive()
            : (
                $authUser?->hasRole(
                    'member'
                ) ?? false
            );

    $roleLabel =
        match (true) {
            $isSuperAdmin =>
                'Super Admin Preview',

            $isMember =>
                'Member',

            default =>
                'Regular User',
        };

    $roleClass =
        match (true) {
            $isSuperAdmin =>
                'border-violet-500/20 bg-violet-500/10 text-violet-300',

            $isMember =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

            default =>
                'border-white/10 bg-white/5 text-gray-300',
        };

    $userName =
        trim(
            (string) (
                $authUser?->name
                ?? 'User'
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
            : 'U';
@endphp

{{-- =========================================================
    OVERLAY
========================================================== --}}
<div
    id="dashboardMobileSidebarOverlay"
    onclick="closeDashboardMobileSidebar()"
    class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- =========================================================
    SIDEBAR
========================================================== --}}
<aside
    id="dashboardMobileSidebar"
    class="fixed inset-y-0 left-0 z-60 w-[88%] max-w-sm -translate-x-full overflow-y-auto border-r border-white/10 bg-slate-950 p-5 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">

        <x-ui.brand
            :href="route('home')"
            subtitle="Customer Dashboard"
            :compact="true"
        />

        <button
            type="button"
            onclick="closeDashboardMobileSidebar()"
            aria-label="Tutup menu"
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

                <span class="mt-2 inline-flex rounded-full border px-3 py-1 text-[10px] font-bold {{ $roleClass }}">

                    {{ $roleLabel }}

                </span>

            </div>

        </div>

    </article>

    {{-- =====================================================
        MAIN MENU
    ====================================================== --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Main Menu

        </p>

        <a
            href="{{ route('dashboard.index') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.index')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                📊
            </span>

            Dashboard

        </a>

        <a
            href="{{ route('games.index') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5 hover:text-white">

            <span class="text-xl">
                🎮
            </span>

            Top Up Game

        </a>

        <a
            href="{{ route('dashboard.transactions') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.transactions')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                🧾
            </span>

            Riwayat Transaksi

        </a>

        <a
            href="{{ route('promo.index') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5 hover:text-white">

            <span class="text-xl">
                🎁
            </span>

            Promo & Event

        </a>

        <a
            href="{{ route('transaction.check') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5 hover:text-white">

            <span class="text-xl">
                🔍
            </span>

            Cek Transaksi

        </a>

    </nav>

    {{-- =====================================================
        ACCOUNT MENU
    ====================================================== --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Customer Account

        </p>

        <a
            href="{{ route('dashboard.wallet') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.wallet')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                💰
            </span>

            Wallet

        </a>

        <a
            href="{{ route('dashboard.vouchers') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.vouchers')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                🎟️
            </span>

            Voucher Saya

        </a>

        <a
            href="{{ route('dashboard.membership') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.membership*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                💎
            </span>

            Membership

        </a>

        <a
            href="{{ route('dashboard.notifications') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.notifications')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                🔔
            </span>

            Notifikasi

        </a>

        <a
            href="{{ route('dashboard.profile') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.profile')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                👤
            </span>

            Profile Saya

        </a>

        <a
            href="{{ route('dashboard.settings') }}"
            onclick="closeDashboardMobileSidebar()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.settings')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                ⚙️
            </span>

            Pengaturan

        </a>

    </nav>

    {{-- =====================================================
        SUPER ADMIN RETURN
    ====================================================== --}}
    @if ($isSuperAdmin)

        <a
            href="{{ route('superadmin.dashboard') }}"
            onclick="closeDashboardMobileSidebar()"
            class="mt-7 flex w-full items-center justify-center gap-2 rounded-2xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-center text-sm font-black text-violet-300 transition hover:bg-violet-500/20">

            ← Kembali ke Super Admin

        </a>

    @endif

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
            class="flex w-full items-center gap-4 rounded-2xl px-4 py-4 text-left font-semibold text-red-400 transition hover:bg-red-500/10">

            <span class="text-xl">
                🚪
            </span>

            Logout

        </button>

    </form>

</aside>
