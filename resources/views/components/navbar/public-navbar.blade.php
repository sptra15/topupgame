@php
    /*
    |--------------------------------------------------------------------------
    | PUBLIC NAVBAR SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    */

    $siteSettings =
        $siteSettings
        ??
        [];

    $brandSettings =
        $brandSettings
        ??
        [];

    $contactSettings =
        $contactSettings
        ??
        [];

    $maintenanceSettings =
        $maintenanceSettings
        ??
        [];

    $siteName =
        trim(
            (string) (
                $siteSettings['site_name']
                ??
                config(
                    'app.name',
                    'IBAYSTORE'
                )
            )
        );

    $siteTagline =
        trim(
            (string) (
                $siteSettings['site_tagline']
                ??
                'Top Up Game Online Cepat, Aman, dan Terpercaya'
            )
        );

    $supportWhatsapp =
        trim(
            (string) (
                $contactSettings['whatsapp']
                ??
                ''
            )
        );

    $supportWhatsappUrl =
        trim(
            (string) (
                $contactSettings['whatsapp_url']
                ??
                '#'
            )
        );

    $maintenancePreviewEnabled =
        (bool) (
            $maintenanceSettings['preview_enabled']
            ??
            false
        );

    $maintenanceTitle =
        trim(
            (string) (
                $maintenanceSettings['title']
                ??
                'Website Sedang Maintenance'
            )
        );

    $authUser =
        auth()->user();

    $isLoggedIn =
        auth()->check();

    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        )
        ??
        false;

    $isAdmin =
        $authUser?->hasRole(
            'admin'
        )
        ??
        false;

    $isMember =
        $authUser
        &&
        method_exists(
            $authUser,
            'isMemberActive'
        )
            ? $authUser->isMemberActive()
            : (
                $authUser?->hasRole(
                    'member'
                )
                ??
                false
            );

    $canOpenCustomerDashboard =
        $authUser?->hasAnyRole([
            'user',
            'member',
            'super_admin',
        ])
        ??
        false;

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
                ??
                'User'
            )
        );

    $userInitials =
        collect(
            preg_split(
                '/\s+/',
                $userName
            )
            ?:
            []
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

    $navLinks = [
        [
            'label' =>
                'Home',

            'url' =>
                Route::has('home')
                    ? route('home')
                    : url('/'),

            'active' =>
                request()->routeIs('home'),
        ],
        [
            'label' =>
                'Games',

            'url' =>
                Route::has('games.index')
                    ? route('games.index')
                    : url('/games'),

            'active' =>
                request()->routeIs('games.*'),
        ],
        [
            'label' =>
                'Promo',

            'url' =>
                Route::has('promo.index')
                    ? route('promo.index')
                    : url('/promo'),

            'active' =>
                request()->routeIs('promo.*'),
        ],
        [
            'label' =>
                'Cek Transaksi',

            'url' =>
                Route::has('transaction.check')
                    ? route('transaction.check')
                    : url('/cek-transaksi'),

            'active' =>
                request()->routeIs('transaction.check'),
        ],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/85 backdrop-blur-xl">

    <nav class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        {{-- =====================================================
            BRAND
        ====================================================== --}}
        <div class="min-w-0 shrink">
            <x-ui.brand />
        </div>

        {{-- =====================================================
            DESKTOP MENU
        ====================================================== --}}
        <div class="hidden items-center gap-1 lg:flex">

            @foreach ($navLinks as $link)

                <a
                    href="{{ $link['url'] }}"
                    class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                        {{ $link['active']
                            ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                            : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                    {{ $link['label'] }}

                </a>

            @endforeach

        </div>

        {{-- =====================================================
            RIGHT ACTIONS
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">

            {{-- Maintenance Preview Badge --}}
            @if ($maintenancePreviewEnabled)

                <a
                    href="{{ Route::has('maintenance.preview') ? route('maintenance.preview') : url('/maintenance-preview') }}"
                    class="hidden items-center gap-2 rounded-2xl border border-amber-400/20 bg-amber-500/10 px-4 py-3 text-sm font-black text-amber-200 transition hover:bg-amber-500/15 xl:inline-flex">

                    <span>
                        🚧
                    </span>

                    <span class="max-w-36 truncate">
                        {{ $maintenanceTitle }}
                    </span>

                </a>

            @endif

            {{-- WhatsApp Support --}}
            @if ($supportWhatsapp !== '')

                <a
                    href="{{ $supportWhatsappUrl ?: '#' }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Hubungi support WhatsApp {{ $siteName }}"
                    class="hidden h-11 w-11 items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 text-lg text-emerald-200 transition hover:border-emerald-400/30 hover:bg-emerald-500/15 sm:flex">

                    💬

                </a>

            @endif

            {{-- Search --}}
            <a
                href="{{ Route::has('games.index') ? route('games.index') : url('/games') }}"
                aria-label="Cari game"
                class="hidden h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 sm:flex">

                🔍

            </a>

            {{-- Guest --}}
            @guest

                @if (Route::has('login'))

                    <a
                        href="{{ route('login') }}"
                        class="hidden rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold text-gray-200 transition hover:bg-white/10 sm:inline-flex">

                        Login

                    </a>

                @endif

                @if (Route::has('register'))

                    <a
                        href="{{ route('register') }}"
                        class="hidden rounded-2xl bg-violet-600 px-4 py-3 text-sm font-black text-white shadow-lg shadow-violet-950/30 transition hover:bg-violet-700 sm:inline-flex">

                        Register

                    </a>

                @endif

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

                            <span class="mt-3 inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $roleClass }}">

                                {{ $roleLabel }}

                            </span>

                        </div>

                        <div class="mt-2 space-y-1">

                            @if (Route::has('panel'))

                                <a
                                    href="{{ route('panel') }}"
                                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                                    <span>
                                        📊
                                    </span>

                                    Buka Panel

                                </a>

                            @endif

                            @if ($canOpenCustomerDashboard)

                                @if (Route::has('dashboard.transactions'))

                                    <a
                                        href="{{ route('dashboard.transactions') }}"
                                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                                        <span>
                                            🧾
                                        </span>

                                        Riwayat Transaksi

                                    </a>

                                @endif

                                @if (Route::has('dashboard.profile'))

                                    <a
                                        href="{{ route('dashboard.profile') }}"
                                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                                        <span>
                                            👤
                                        </span>

                                        Profile Saya

                                    </a>

                                @endif

                            @endif

                        </div>

                        <div class="my-2 border-t border-white/10">
                        </div>

                        @if (Route::has('logout'))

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

                        @endif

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

    {{-- =====================================================
        MOBILE MAINTENANCE SMALL BAR
    ====================================================== --}}
    @if ($maintenancePreviewEnabled)

        <a
            href="{{ Route::has('maintenance.preview') ? route('maintenance.preview') : url('/maintenance-preview') }}"
            class="flex items-center justify-center gap-2 border-t border-amber-400/20 bg-amber-500/10 px-4 py-2 text-xs font-black text-amber-200 lg:hidden">

            <span>
                🚧
            </span>

            <span class="truncate">
                {{ $maintenanceTitle }}
            </span>

        </a>

    @endif

</header>