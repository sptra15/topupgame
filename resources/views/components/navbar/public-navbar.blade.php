@php
    $authUser =
        auth()->user();

    $isLoggedIn =
        auth()->check();

    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        ) ?? false;

    $isAdmin =
        $authUser?->hasRole(
            'admin'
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

    $canOpenCustomerDashboard =
        $authUser?->hasAnyRole([
            'user',
            'member',
            'super_admin',
        ]) ?? false;

    $roleLabel =
        match (true) {
            $isSuperAdmin =>
                'Super Admin',

            $isAdmin =>
                'Administrator',

            $isMember =>
                'Member',

            default =>
                'User Account',
        };

    $roleClass =
        match (true) {
            $isSuperAdmin =>
                'border-violet-500/20 bg-violet-500/10 text-violet-300',

            $isAdmin =>
                'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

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

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/85 backdrop-blur-xl">

    <nav class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        {{-- =====================================================
            BRAND
        ====================================================== --}}
        <x-ui.brand />

        {{-- =====================================================
            DESKTOP MENU
        ====================================================== --}}
        <div class="hidden items-center gap-1 lg:flex">

            <a
                href="{{ route('home') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('home')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Home

            </a>

            <a
                href="{{ route('games.index') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('games.*')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Games

            </a>

            <a
                href="{{ route('promo.index') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('promo.*')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Promo

            </a>

            <a
                href="{{ route('transaction.check') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('transaction.check')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Cek Transaksi

            </a>

        </div>

        {{-- =====================================================
            RIGHT ACTIONS
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">

            {{-- Search --}}
            <a
                href="{{ route('games.index') }}"
                aria-label="Cari game"
                class="hidden h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 sm:flex">

                🔍

            </a>

            {{-- Guest --}}
            @guest

                <a
                    href="{{ route('login') }}"
                    class="hidden rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold text-gray-200 transition hover:bg-white/10 sm:inline-flex">

                    Login

                </a>

                <a
                    href="{{ route('register') }}"
                    class="hidden rounded-2xl bg-violet-600 px-4 py-3 text-sm font-black text-white shadow-lg shadow-violet-950/30 transition hover:bg-violet-700 sm:inline-flex">

                    Register

                </a>

            @endguest

            {{-- Logged In --}}
            @auth

                <div class="relative">

                    <button
                        type="button"
                        onclick="toggleDropdown('publicProfileDropdown')"
                        class="dropdown-trigger flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:border-violet-500/30 hover:bg-white/10 sm:gap-3 sm:p-2 sm:pr-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-xs font-black sm:text-sm">

                            {{ $userInitials }}

                        </div>

                        <div class="hidden min-w-0 text-left md:block">

                            <p class="max-w-36 truncate text-sm font-black">

                                {{ $userName }}

                            </p>

                            <p class="max-w-36 truncate text-xs text-gray-500">

                                {{ $roleLabel }}

                            </p>

                        </div>

                        <span class="hidden text-xs text-gray-400 md:block">

                            ▼

                        </span>

                    </button>

                    <div
                        id="publicProfileDropdown"
                        class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                            <div class="flex items-center gap-3">

                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-sm font-black">

                                    {{ $userInitials }}

                                </div>

                                <div class="min-w-0">

                                    <p class="truncate font-black">

                                        {{ $userName }}

                                    </p>

                                    <p class="mt-1 truncate text-xs text-gray-400">

                                        {{ $authUser?->email }}

                                    </p>

                                </div>

                            </div>

                            <span class="mt-3 inline-flex rounded-full border px-3 py-1 text-[10px] font-bold {{ $roleClass }}">

                                {{ $roleLabel }}

                            </span>

                        </div>

                        <div class="mt-2 space-y-1">

                            <a
                                href="{{ route('panel') }}"
                                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                                <span>
                                    📊
                                </span>

                                Buka Panel

                            </a>

                            @if ($canOpenCustomerDashboard)

                                <a
                                    href="{{ route('dashboard.transactions') }}"
                                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                                    <span>
                                        🧾
                                    </span>

                                    Riwayat Transaksi

                                </a>

                                <a
                                    href="{{ route('dashboard.profile') }}"
                                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                                    <span>
                                        👤
                                    </span>

                                    Profile Saya

                                </a>

                            @endif

                        </div>

                        <div class="my-2 border-t border-white/10">
                        </div>

                        <form
                            method="POST"
                            action="{{ route('logout') }}">

                            @csrf

                            <button
                                type="submit"
                                class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-sm font-semibold text-red-400 transition hover:bg-red-500/10">

                                <span>
                                    🚪
                                </span>

                                Logout

                            </button>

                        </form>

                    </div>

                </div>

            @endauth

            {{-- Mobile Hamburger --}}
            <button
                type="button"
                onclick="openPublicMobileMenu()"
                aria-label="Buka menu mobile"
                class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-xl transition hover:border-violet-500/30 hover:bg-white/10 lg:hidden">

                ☰

            </button>

        </div>

    </nav>

</header>
