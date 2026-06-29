@php
    /*
    |--------------------------------------------------------------------------
    | PUBLIC BOTTOM NAVBAR SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    |
    | Bottom navigation khusus mobile.
    |
    | Komponen ini aman karena semua route dicek memakai Route::has().
    |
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
                'Maintenance'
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

    $dashboardUrl =
        match (true) {
            $isSuperAdmin && Route::has('superadmin.dashboard') =>
                route('superadmin.dashboard'),

            $isAdmin && Route::has('admin.dashboard') =>
                route('admin.dashboard'),

            Route::has('dashboard.index') =>
                route('dashboard.index'),

            Route::has('panel') =>
                route('panel'),

            default =>
                url('/dashboard'),
        };

    $accountLabel =
        $isLoggedIn
            ? 'Akun'
            : 'Login';

    $accountIcon =
        $isLoggedIn
            ? '👤'
            : '🔐';

    $accountUrl =
        $isLoggedIn
            ? $dashboardUrl
            : (
                Route::has('login')
                    ? route('login')
                    : url('/login')
            );

    $bottomLinks = [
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
                'Cek',

            'icon' =>
                '🔎',

            'url' =>
                Route::has('transaction.check')
                    ? route('transaction.check')
                    : url('/cek-transaksi'),

            'active' =>
                request()->routeIs('transaction.check'),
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
                $accountLabel,

            'icon' =>
                $accountIcon,

            'url' =>
                $accountUrl,

            'active' =>
                request()->routeIs('dashboard.*')
                ||
                request()->routeIs('panel')
                ||
                request()->routeIs('login'),
        ],
    ];
@endphp

{{-- =========================================================
    FLOATING QUICK ACTIONS
========================================================== --}}
<div class="fixed bottom-24 right-4 z-40 flex flex-col gap-3 lg:hidden">

    @if ($maintenancePreviewEnabled)

        <a
            href="{{ Route::has('maintenance.preview') ? route('maintenance.preview') : url('/maintenance-preview') }}"
            aria-label="{{ $maintenanceTitle }}"
            class="flex h-12 w-12 items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/15 text-xl text-amber-100 shadow-2xl shadow-black/30 backdrop-blur-xl transition hover:bg-amber-500/20">

            🚧

        </a>

    @endif

    @if ($supportWhatsapp !== '')

        <a
            href="{{ $supportWhatsappUrl ?: '#' }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Hubungi WhatsApp {{ $siteName }}"
            class="flex h-12 w-12 items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/15 text-xl text-emerald-100 shadow-2xl shadow-black/30 backdrop-blur-xl transition hover:bg-emerald-500/20">

            💬

        </a>

    @endif

</div>

{{-- =========================================================
    MOBILE BOTTOM NAVBAR
========================================================== --}}
<nav class="fixed bottom-0 left-0 right-0 z-40 border-t border-white/10 bg-slate-950/90 px-3 pb-[max(env(safe-area-inset-bottom),0.75rem)] pt-3 shadow-2xl shadow-black/40 backdrop-blur-xl lg:hidden">

    <div class="mx-auto grid max-w-md grid-cols-5 gap-1 rounded-3xl border border-white/10 bg-white/5 p-1.5">

        @foreach ($bottomLinks as $link)

            <a
                href="{{ $link['url'] }}"
                aria-label="{{ $link['label'] }}"
                class="group flex flex-col items-center justify-center rounded-2xl px-2 py-2.5 text-center transition
                    {{ $link['active']
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-lg leading-none transition group-hover:scale-110">
                    {{ $link['icon'] }}
                </span>

                <span class="mt-1 max-w-full truncate text-2xs font-black leading-none">
                    {{ $link['label'] }}
                </span>

            </a>

        @endforeach

    </div>

</nav>