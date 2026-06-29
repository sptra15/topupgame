@php
    /*
    |--------------------------------------------------------------------------
    | PUBLIC MOBILE MENU SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    */

    $siteSettings =
        $siteSettings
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

    $supportEmail =
        trim(
            (string) (
                $contactSettings['email']
                ??
                ''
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

    $maintenanceMessage =
        trim(
            (string) (
                $maintenanceSettings['message']
                ??
                'Kami sedang melakukan peningkatan sistem.'
            )
        );

    $authUser =
        auth()->user();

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

    $mainMenuLinks = [
        [
            'label' =>
                'Home',

            'icon' =>
                '🏠',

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

            'icon' =>
                '🎮',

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

            'icon' =>
                '🎁',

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

            'icon' =>
                '🔍',

            'url' =>
                Route::has('transaction.check')
                    ? route('transaction.check')
                    : url('/cek-transaksi'),

            'active' =>
                request()->routeIs('transaction.check'),
        ],
        [
            'label' =>
                'News',

            'icon' =>
                '📰',

            'url' =>
                Route::has('news')
                    ? route('news')
                    : url('/news'),

            'active' =>
                request()->routeIs('news'),
        ],
    ];

    $customerMenuLinks = [
        [
            'label' =>
                'Dashboard Customer',

            'icon' =>
                '📊',

            'url' =>
                Route::has('dashboard.index')
                    ? route('dashboard.index')
                    : url('/dashboard'),

            'visible' =>
                Route::has('dashboard.index'),

            'active' =>
                request()->routeIs('dashboard.index'),
        ],
        [
            'label' =>
                'Riwayat Transaksi',

            'icon' =>
                '🧾',

            'url' =>
                Route::has('dashboard.transactions')
                    ? route('dashboard.transactions')
                    : url('/dashboard/transactions'),

            'visible' =>
                Route::has('dashboard.transactions'),

            'active' =>
                request()->routeIs('dashboard.transactions'),
        ],
        [
            'label' =>
                'Wallet Saya',

            'icon' =>
                '💳',

            'url' =>
                Route::has('wallet.index')
                    ? route('wallet.index')
                    : url('/wallet'),

            'visible' =>
                Route::has('wallet.index'),

            'active' =>
                request()->routeIs('wallet.*'),
        ],
        [
            'label' =>
                'Profile Saya',

            'icon' =>
                '👤',

            'url' =>
                Route::has('dashboard.profile')
                    ? route('dashboard.profile')
                    : url('/dashboard/profile'),

            'visible' =>
                Route::has('dashboard.profile'),

            'active' =>
                request()->routeIs('dashboard.profile'),
        ],
    ];

    $adminMenuLinks = [
        [
            'label' =>
                'Buka Panel',

            'icon' =>
                '🧭',

            'url' =>
                Route::has('panel')
                    ? route('panel')
                    : url('/panel'),

            'visible' =>
                Route::has('panel'),
        ],
        [
            'label' =>
                'Super Admin',

            'icon' =>
                '👑',

            'url' =>
                Route::has('superadmin.dashboard')
                    ? route('superadmin.dashboard')
                    : url('/superadmin/dashboard'),

            'visible' =>
                $isSuperAdmin
                &&
                Route::has('superadmin.dashboard'),
        ],
    ];
@endphp

{{-- =========================================================
    OVERLAY
========================================================== --}}
<div
    id="publicMobileOverlay"
    onclick="closePublicMobileMenu()"
    class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- =========================================================
    MOBILE SIDEBAR
========================================================== --}}
<aside
    id="publicMobileMenu"
    class="fixed inset-y-0 left-0 z-60 w-[88%] max-w-sm -translate-x-full overflow-y-auto border-r border-white/10 bg-slate-950 p-5 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- =====================================================
        HEADER
    ====================================================== --}}
    <div class="flex items-center justify-between gap-4">

        <x-ui.brand
            :compact="true"
        />

        <button
            type="button"
            onclick="closePublicMobileMenu()"
            aria-label="Tutup menu"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-slate-200 transition hover:bg-white/10">

            ✕

        </button>

    </div>

    {{-- =====================================================
        SITE TAGLINE
    ====================================================== --}}
    @if ($siteTagline !== '')

        <div class="mt-5 rounded-3xl border border-violet-400/20 bg-violet-500/10 p-4">

            <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-200">
                {{ $siteName }}
            </p>

            <p class="mt-2 text-sm leading-6 text-slate-300">
                {{ $siteTagline }}
            </p>

        </div>

    @endif

    {{-- =====================================================
        MAINTENANCE CARD
    ====================================================== --}}
    @if ($maintenancePreviewEnabled)

        <a
            href="{{ Route::has('maintenance.preview') ? route('maintenance.preview') : url('/maintenance-preview') }}"
            onclick="closePublicMobileMenu()"
            class="mt-5 block rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4 transition hover:bg-amber-500/15">

            <div class="flex gap-3">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 text-xl">
                    🚧
                </div>

                <div class="min-w-0">

                    <p class="font-black text-amber-200">
                        {{ $maintenanceTitle }}
                    </p>

                    @if ($maintenanceMessage !== '')

                        <p class="mt-1 line-clamp-2 text-sm leading-6 text-amber-100/80">
                            {{ $maintenanceMessage }}
                        </p>

                    @endif

                </div>

            </div>

        </a>

    @endif

    {{-- =====================================================
        ACCOUNT CARD
    ====================================================== --}}
    <article class="mt-7 rounded-3xl border border-white/10 bg-white/5 p-4">

        @auth

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black text-white">

                    {{ $userInitials }}

                </div>

                <div class="min-w-0">

                    <h3 class="truncate font-black text-white">

                        {{ $userName }}

                    </h3>

                    <p class="mt-1 truncate text-xs text-gray-400">

                        {{ $authUser?->email }}

                    </p>

                    <span class="mt-2 inline-flex rounded-full border px-3 py-1 text-2xs font-bold {{ $roleClass }}">

                        {{ $roleLabel }}

                    </span>

                </div>

            </div>

            @if (Route::has('panel'))

                <a
                    href="{{ route('panel') }}"
                    onclick="closePublicMobileMenu()"
                    class="mt-4 flex w-full items-center justify-center gap-2 rounded-2xl bg-violet-600 px-4 py-3 text-sm font-black text-white transition hover:bg-violet-700">

                    📊 Buka Panel

                </a>

            @endif

        @else

            <h3 class="font-black text-white">

                Selamat Datang 👋

            </h3>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">

                Login untuk melihat riwayat transaksi, menggunakan wallet, voucher, dan benefit member.

            </p>

            <div class="mt-4 grid grid-cols-2 gap-3">

                @if (Route::has('login'))

                    <a
                        href="{{ route('login') }}"
                        onclick="closePublicMobileMenu()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-bold text-slate-200 transition hover:bg-white/10">

                        Login

                    </a>

                @endif

                @if (Route::has('register'))

                    <a
                        href="{{ route('register') }}"
                        onclick="closePublicMobileMenu()"
                        class="rounded-2xl bg-violet-600 px-4 py-3 text-center text-sm font-black text-white transition hover:bg-violet-700">

                        Register

                    </a>

                @endif

            </div>

        @endauth

    </article>

    {{-- =====================================================
        MAIN MENU
    ====================================================== --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Main Menu

        </p>

        @foreach ($mainMenuLinks as $link)

            <a
                href="{{ $link['url'] }}"
                onclick="closePublicMobileMenu()"
                class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                    {{ $link['active']
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    {{ $link['icon'] }}
                </span>

                <span>
                    {{ $link['label'] }}
                </span>

            </a>

        @endforeach

    </nav>

    {{-- =====================================================
        ADMIN MENU
    ====================================================== --}}
    @auth

        @php
            $visibleAdminLinks =
                collect(
                    $adminMenuLinks
                )
                    ->filter(
                        fn (array $link): bool =>
                            (bool) ($link['visible'] ?? false)
                    )
                    ->values();
        @endphp

        @if ($visibleAdminLinks->isNotEmpty())

            <nav class="mt-7 space-y-2">

                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                    Admin Access

                </p>

                @foreach ($visibleAdminLinks as $link)

                    <a
                        href="{{ $link['url'] }}"
                        onclick="closePublicMobileMenu()"
                        class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5 hover:text-white">

                        <span class="text-xl">
                            {{ $link['icon'] }}
                        </span>

                        <span>
                            {{ $link['label'] }}
                        </span>

                    </a>

                @endforeach

            </nav>

        @endif

    @endauth

    {{-- =====================================================
        CUSTOMER MENU
    ====================================================== --}}
    @auth

        @if ($canOpenCustomerDashboard)

            @php
                $visibleCustomerLinks =
                    collect(
                        $customerMenuLinks
                    )
                        ->filter(
                            fn (array $link): bool =>
                                (bool) ($link['visible'] ?? false)
                        )
                        ->values();
            @endphp

            @if ($visibleCustomerLinks->isNotEmpty())

                <nav class="mt-7 space-y-2">

                    <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                        Customer Account

                    </p>

                    @foreach ($visibleCustomerLinks as $link)

                        <a
                            href="{{ $link['url'] }}"
                            onclick="closePublicMobileMenu()"
                            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                                {{ $link['active']
                                    ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                            <span class="text-xl">
                                {{ $link['icon'] }}
                            </span>

                            <span>
                                {{ $link['label'] }}
                            </span>

                        </a>

                    @endforeach

                </nav>

            @endif

        @endif

        @if (Route::has('logout'))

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

        @endif

    @endauth

    {{-- =====================================================
        HELP CARD
    ====================================================== --}}
    <article class="mt-7 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

        <div class="flex gap-3">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 text-2xl">
                💬
            </div>

            <div>

                <h3 class="font-black text-cyan-300">

                    Butuh Bantuan?

                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">

                    Hubungi customer service apabila mengalami kendala ketika melakukan top up.

                </p>

            </div>

        </div>

        <div class="mt-4 grid gap-3">

            @if ($supportWhatsapp !== '')

                <a
                    href="{{ $supportWhatsappUrl ?: '#' }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">

                    💬 WhatsApp Support

                </a>

            @else

                <button
                    type="button"
                    onclick="showToast('info', 'Nomor WhatsApp support belum diatur oleh administrator.')"
                    class="w-full rounded-2xl bg-cyan-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-cyan-700">

                    Hubungi Support

                </button>

            @endif

            @if ($supportEmail !== '')

                <a
                    href="mailto:{{ $supportEmail }}"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold text-slate-200 transition hover:bg-white/10">

                    ✉️ Email Support

                </a>

            @endif

        </div>

    </article>

    <div class="h-8"></div>

</aside>