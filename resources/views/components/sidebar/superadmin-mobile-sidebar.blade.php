@php
    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN MOBILE SIDEBAR
    |--------------------------------------------------------------------------
    */

    $superadminMobileMenuGroups = [
        [
            'key' => 'business',
            'label' => 'Business Management',
            'icon' => '💼',
            'items' => [
                [
                    'label' => 'Transactions',
                    'icon' => '🧾',
                    'route' => 'superadmin.transactions.index',
                    'active' => 'superadmin.transactions.*',
                ],
                [
                    'label' => 'Customers',
                    'icon' => '👥',
                    'route' => 'superadmin.customers.index',
                    'active' => 'superadmin.customers.*',
                ],
                [
                    'label' => 'Products',
                    'icon' => '💎',
                    'route' => 'superadmin.products.index',
                    'active' => 'superadmin.products.*',
                ],
                [
                    'label' => 'Games',
                    'icon' => '🎮',
                    'route' => 'superadmin.games.index',
                    'active' => 'superadmin.games.*',
                ],
                [
                    'label' => 'Promotions',
                    'icon' => '🎁',
                    'route' => 'superadmin.promos.index',
                    'active' => 'superadmin.promos.*',
                ],
                [
                    'label' => 'Reports',
                    'icon' => '📊',
                    'route' => 'superadmin.reports.index',
                    'active' => 'superadmin.reports.*',
                ],
            ],
        ],
        [
            'key' => 'content',
            'label' => 'Content Management',
            'icon' => '📰',
            'items' => [
                [
                    'label' => 'CMS Builder',
                    'icon' => '🧩',
                    'route' => 'superadmin.cms.index',
                    'active' => 'superadmin.cms.*',
                ],
                [
                    'label' => 'Media Manager',
                    'icon' => '🖼️',
                    'route' => 'superadmin.media.index',
                    'active' => 'superadmin.media.*',
                ],
                [
                    'label' => 'Blog & News',
                    'icon' => '📝',
                    'route' => 'superadmin.blogs.index',
                    'active' => 'superadmin.blogs.*',
                ],
            ],
        ],
        [
            'key' => 'security',
            'label' => 'Access & Security',
            'icon' => '🛡️',
            'items' => [
                [
                    'label' => 'Admin Management',
                    'icon' => '👤',
                    'route' => 'superadmin.admins.index',
                    'active' => 'superadmin.admins.*',
                ],
                [
                    'label' => 'Roles & Permissions',
                    'icon' => '🔐',
                    'route' => 'superadmin.roles.index',
                    'active' => 'superadmin.roles.*',
                ],
                [
                    'label' => 'Activity Logs',
                    'icon' => '🧾',
                    'route' => 'superadmin.activity-logs.index',
                    'active' => 'superadmin.activity-logs.*',
                ],
                [
                    'label' => 'Security Logs',
                    'icon' => '🚨',
                    'route' => 'superadmin.security-logs.index',
                    'active' => 'superadmin.security-logs.*',
                ],
            ],
        ],
        [
            'key' => 'configuration',
            'label' => 'System Configuration',
            'icon' => '⚙️',
            'items' => [
                [
                    'label' => 'API Integrations',
                    'icon' => '🔗',
                    'route' => 'superadmin.api-settings.index',
                    'active' => 'superadmin.api-settings.*',
                ],
                [
                    'label' => 'System Settings',
                    'icon' => '🛠️',
                    'route' => 'superadmin.system-settings.index',
                    'active' => 'superadmin.system-settings.*',
                ],
                [
                    'label' => 'Email & Notifications',
                    'icon' => '✉️',
                    'route' => 'superadmin.notification-settings.index',
                    'active' => 'superadmin.notification-settings.*',
                ],
                [
                    'label' => 'SEO & Analytics',
                    'icon' => '📈',
                    'route' => 'superadmin.seo-analytics.index',
                    'active' => 'superadmin.seo-analytics.*',
                ],
            ],
        ],
        [
            'key' => 'operations',
            'label' => 'System Operations',
            'icon' => '🧰',
            'items' => [
                [
                    'label' => 'Backup & Maintenance',
                    'icon' => '💾',
                    'route' => 'superadmin.backups.index',
                    'active' => 'superadmin.backups.*',
                ],
                [
                    'label' => 'System Health',
                    'icon' => '🩺',
                    'route' => 'superadmin.system-health.index',
                    'active' => 'superadmin.system-health.*',
                ],
            ],
        ],
    ];

    $mobileDashboardRouteExists =
        Route::has('superadmin.dashboard');

    $mobileLogoutRouteExists =
        Route::has('logout');
@endphp

{{-- =============================================================
    OVERLAY
============================================================= --}}
<div
    x-show="mobileSidebarOpen"
    x-transition.opacity.duration.200ms
    x-cloak
    @click="closeMobileSidebar()"
    class="fixed inset-0 z-80 bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- =============================================================
    MOBILE SIDEBAR
============================================================= --}}
<aside
    data-superadmin-mobile-sidebar
    :data-mobile-sidebar-open="mobileSidebarOpen ? 'true' : 'false'"
    :class="mobileSidebarOpen
        ? 'translate-x-0'
        : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-90 flex w-[88vw] max-w-85 flex-col border-r border-white/10 bg-slate-950 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- Brand --}}
    <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-4">

        <a
            href="{{ $mobileDashboardRouteExists
                ? route('superadmin.dashboard')
                : '#' }}"
            @click="closeMobileSidebar()"
            class="flex min-w-0 items-center gap-3">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-xl font-black">
                T
            </div>

            <div class="min-w-0">

                <h1 class="truncate text-sm font-black">
                    TOPUPGAME
                </h1>

                <p class="mt-1 truncate text-[10px] font-bold uppercase tracking-widest text-violet-400">
                    Super Admin Panel
                </p>

            </div>

        </a>

        <button
            type="button"
            @click="closeMobileSidebar()"
            aria-label="Close mobile sidebar"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/5 text-sm text-gray-400 transition hover:bg-white/10 hover:text-white">

            ✕

        </button>

    </div>

    {{-- Navigation --}}
    <nav class="responsive-scroll min-h-0 flex-1 space-y-4 overflow-y-auto overflow-x-hidden px-3 py-5">

        {{-- Dashboard --}}
        <a
            href="{{ $mobileDashboardRouteExists
                ? route('superadmin.dashboard')
                : '#' }}"
            @click="closeMobileSidebar()"
            class="flex items-center gap-3 rounded-2xl px-3 py-3.5 text-sm font-semibold transition
                {{ request()->routeIs('superadmin.dashboard')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">
                🏠
            </span>

            Dashboard

        </a>

        {{-- Menu Groups --}}
        @foreach($superadminMobileMenuGroups as $group)

            @php
                $mobileGroupHasActiveItem =
                    collect($group['items'])
                        ->contains(function (array $item): bool {
                            return request()
                                ->routeIs(
                                    $item['active']
                                );
                        });
            @endphp

            <div class="space-y-2">

                <button
                    type="button"
                    @click="toggleGroup('{{ $group['key'] }}')"
                    class="flex w-full items-center gap-3 rounded-2xl px-3 py-3 text-left text-sm font-semibold transition
                        {{ $mobileGroupHasActiveItem
                            ? 'bg-white/10 text-white'
                            : 'text-gray-300 hover:bg-white/5' }}">

                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">
                        {{ $group['icon'] }}
                    </span>

                    <span class="min-w-0 flex-1 truncate">
                        {{ $group['label'] }}
                    </span>

                    <span
                        :class="openGroups['{{ $group['key'] }}']
                            ? 'rotate-180'
                            : 'rotate-0'"
                        class="shrink-0 text-[10px] transition-transform">

                        ▼

                    </span>

                </button>

                <div
                    x-show="openGroups['{{ $group['key'] }}']"
                    x-collapse
                    class="space-y-1 pl-3">

                    @foreach($group['items'] as $item)

                        @php
                            $mobileRouteExists =
                                Route::has(
                                    $item['route']
                                );

                            $mobileIsActive =
                                request()
                                    ->routeIs(
                                        $item['active']
                                    );
                        @endphp

                        <a
                            href="{{ $mobileRouteExists
                                ? route($item['route'])
                                : '#' }}"
                            @if($mobileRouteExists)
                                @click="closeMobileSidebar()"
                            @else
                                onclick="showToast('warning', 'Halaman ini belum dibuat pada tahap UI/UX.')"
                            @endif
                            class="flex items-center gap-3 rounded-2xl px-3 py-3 text-xs font-semibold transition
                                {{ $mobileIsActive
                                    ? 'bg-violet-600/20 text-violet-300'
                                    : ($mobileRouteExists
                                        ? 'text-gray-500 hover:bg-white/5 hover:text-white'
                                        : 'cursor-not-allowed text-gray-700') }}">

                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/5 text-sm">
                                {{ $item['icon'] }}
                            </span>

                            <span class="min-w-0 flex-1 truncate">
                                {{ $item['label'] }}
                            </span>

                            @if(!$mobileRouteExists)

                                <span class="shrink-0 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-[8px] font-black text-yellow-300">
                                    SOON
                                </span>

                            @endif

                        </a>

                    @endforeach

                </div>

            </div>

        @endforeach

    </nav>

    {{-- Profile & Logout --}}
    <div class="shrink-0 border-t border-white/10 p-3">

        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-sm font-black text-violet-300">
                    SA
                </div>

                <div class="min-w-0 flex-1">

                    <h3 class="truncate text-xs font-black">
                        Super Admin
                    </h3>

                    <p class="mt-1 truncate text-[10px] text-gray-500">
                        Full System Access
                    </p>

                </div>

            </div>

            @if($mobileLogoutRouteExists)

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

            @else

                <button
                    type="button"
                    onclick="showToast('warning', 'Route logout belum tersedia.')"
                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                    🚪 Logout

                </button>

            @endif

        </div>

    </div>

</aside>
