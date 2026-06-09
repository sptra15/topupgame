@php
    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN DESKTOP SIDEBAR
    |--------------------------------------------------------------------------
    |
    | Gunakan Route::has() agar halaman tidak error jika sebagian route
    | masih belum dibuat pada tahap UI/UX.
    |
    */

    $superadminMenuGroups = [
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
                    'icon' => '🔌',
                    'route' => 'superadmin.integrations.index',
                    'active' => 'superadmin.integrations.*',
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

    $dashboardRouteExists =
        Route::has('superadmin.dashboard');

    $logoutRouteExists =
        Route::has('logout');
@endphp

<aside
    :class="desktopSidebarCollapsed
        ? 'w-23'
        : 'w-74'"
    class="fixed inset-y-0 left-0 z-40 hidden border-r border-white/10 bg-slate-950/95 backdrop-blur-xl transition-[width] duration-300 lg:flex lg:flex-col">

    {{-- =========================================================
        BRAND
    ========================================================== --}}
    <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-4">

        <a
            href="{{ $dashboardRouteExists
                ? route('superadmin.dashboard')
                : '#' }}"
            class="flex min-w-0 items-center gap-3">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-xl font-black shadow-lg shadow-violet-900/30">
                T
            </div>

            <div
                x-show="!desktopSidebarCollapsed"
                x-transition.opacity.duration.150ms
                class="min-w-0">

                <h1 class="truncate text-sm font-black">
                    TOPUPGAME
                </h1>

                <p class="mt-1 truncate text-2xs font-bold uppercase tracking-widest text-violet-400">
                    Super Admin
                </p>

            </div>

        </a>

        <button
            type="button"
            @click="toggleDesktopSidebar()"
            :aria-label="desktopSidebarCollapsed
                ? 'Expand sidebar'
                : 'Collapse sidebar'"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/5 text-sm text-gray-400 transition hover:bg-white/10 hover:text-white">

            <span
                x-text="desktopSidebarCollapsed
                    ? '›'
                    : '‹'">
            </span>

        </button>

    </div>

    {{-- =========================================================
        NAVIGATION
    ========================================================== --}}
    <nav class="responsive-scroll min-h-0 flex-1 space-y-4 overflow-y-auto overflow-x-hidden px-3 py-5">

        {{-- Dashboard --}}
        <a
            href="{{ $dashboardRouteExists
                ? route('superadmin.dashboard')
                : '#' }}"
            title="Dashboard"
            data-superadmin-group="dashboard"
            data-superadmin-active-menu="{{ request()->routeIs('superadmin.dashboard')
                ? 'true'
                : 'false' }}"
            class="group relative flex items-center gap-3 rounded-2xl px-3 py-3.5 text-sm font-semibold transition
                {{ request()->routeIs('superadmin.dashboard')
                    ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">
                🏠
            </span>

            <span
                x-show="!desktopSidebarCollapsed"
                x-transition.opacity.duration.150ms
                class="truncate">

                Dashboard

            </span>

            <span
                x-show="desktopSidebarCollapsed"
                class="pointer-events-none absolute left-19 z-50 hidden whitespace-nowrap rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-xs font-bold text-white shadow-2xl group-hover:block">

                Dashboard

            </span>

        </a>

        <a
            href="{{ route('dashboard.index') }}"
            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                {{ request()->routeIs('dashboard.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span>
                👤
            </span>

            <span>
                User Dashboard
            </span>

        </a>

        {{-- Menu Groups --}}
        @foreach($superadminMenuGroups as $group)

            @php
                $groupHasActiveItem =
                    collect($group['items'])
                        ->contains(function (array $item): bool {
                            return request()
                                ->routeIs(
                                    $item['active']
                                );
                        });
            @endphp

            <div class="space-y-2">

                {{-- Group Button --}}
                <button
                    type="button"
                    @click="toggleGroup('{{ $group['key'] }}')"
                    title="{{ $group['label'] }}"
                    class="group relative flex w-full items-center gap-3 rounded-2xl px-3 py-3 text-left text-sm font-semibold transition
                        {{ $groupHasActiveItem
                            ? 'bg-white/10 text-white'
                            : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">
                        {{ $group['icon'] }}
                    </span>

                    <span
                        x-show="!desktopSidebarCollapsed"
                        x-transition.opacity.duration.150ms
                        class="min-w-0 flex-1 truncate">

                        {{ $group['label'] }}

                    </span>

                    <span
                        x-show="!desktopSidebarCollapsed"
                        :class="openGroups['{{ $group['key'] }}']
                            ? 'rotate-180'
                            : 'rotate-0'"
                        class="shrink-0 text-2xs transition-transform">

                        ▼

                    </span>

                    <span
                        x-show="desktopSidebarCollapsed"
                        class="pointer-events-none absolute left-19 z-50 hidden whitespace-nowrap rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-xs font-bold text-white shadow-2xl group-hover:block">

                        {{ $group['label'] }}

                    </span>

                </button>

                {{-- Group Items --}}
                <div
                    x-show="openGroups['{{ $group['key'] }}'] && !desktopSidebarCollapsed"
                    x-collapse
                    class="space-y-1 pl-3">

                    @foreach($group['items'] as $item)

                        @php
                            $routeExists =
                                Route::has(
                                    $item['route']
                                );

                            $isActive =
                                request()
                                    ->routeIs(
                                        $item['active']
                                    );
                        @endphp

                        <a
                            href="{{ $routeExists
                                ? route($item['route'])
                                : '#' }}"
                            data-superadmin-group="{{ $group['key'] }}"
                            data-superadmin-active-menu="{{ $isActive
                                ? 'true'
                                : 'false' }}"
                            class="flex items-center gap-3 rounded-2xl px-3 py-3 text-xs font-semibold transition
                                {{ $isActive
                                    ? 'bg-violet-600/20 text-violet-300'
                                    : ($routeExists
                                        ? 'text-gray-500 hover:bg-white/5 hover:text-white'
                                        : 'cursor-not-allowed text-gray-700') }}">

                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/5 text-sm">
                                {{ $item['icon'] }}
                            </span>

                            <span class="min-w-0 flex-1 truncate">
                                {{ $item['label'] }}
                            </span>

                            @if(!$routeExists)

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

    {{-- =========================================================
        PROFILE & LOGOUT
    ========================================================== --}}
    <div class="shrink-0 border-t border-white/10 p-3">

        <div
            class="rounded-2xl border border-white/10 bg-white/5 p-3">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-sm font-black text-violet-300">
                    SA
                </div>

                <div
                    x-show="!desktopSidebarCollapsed"
                    x-transition.opacity.duration.150ms
                    class="min-w-0 flex-1">

                    <h3 class="truncate text-xs font-black">
                        Super Admin
                    </h3>

                    <p class="mt-1 truncate text-2xs text-gray-500">
                        Full System Access
                    </p>

                </div>

            </div>

            @if($logoutRouteExists)

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    class="mt-3">

                    @csrf

                    <button
                        type="submit"
                        title="Logout"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                        <span>
                            🚪
                        </span>

                        <span
                            x-show="!desktopSidebarCollapsed"
                            x-transition.opacity.duration.150ms>

                            Logout

                        </span>

                    </button>

                </form>

            @else

                <button
                    type="button"
                    onclick="showToast('warning', 'Route logout belum tersedia.')"
                    title="Logout"
                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                    <span>
                        🚪
                    </span>

                    <span
                        x-show="!desktopSidebarCollapsed"
                        x-transition.opacity.duration.150ms>

                        Logout

                    </span>

                </button>

            @endif

        </div>

    </div>

</aside>
