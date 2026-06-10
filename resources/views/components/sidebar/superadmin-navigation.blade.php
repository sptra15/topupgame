@props([
    'mobile' => false,
])

@php
    /**
     * Sidebar super admin menggunakan accordion.
     *
     * Key group harus sama dengan openGroups pada layout:
     * - business
     * - content
     * - security
     * - configuration
     * - operations
     */
    $superadminQuickLinks = [
        [
            'label' => 'System Dashboard',
            'icon' => '📊',
            'route' => 'superadmin.dashboard',
            'active' => 'superadmin.dashboard',
        ],
        [
            'label' => 'Admin Panel',
            'icon' => '🧰',
            'route' => 'admin.dashboard',
            'active' => 'admin.*',
        ],
        [
            'label' => 'User Dashboard Preview',
            'icon' => '👤',
            'route' => 'dashboard.index',
            'active' => 'dashboard.*',
        ],
    ];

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
                    'icon' => '📦',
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
                    'icon' => '📈',
                    'route' => 'superadmin.reports.index',
                    'active' => 'superadmin.reports.*',
                ],
            ],
        ],
        [
            'key' => 'content',
            'label' => 'Content & Experience',
            'icon' => '🎨',
            'items' => [
                [
                    'label' => 'Themes',
                    'icon' => '🎨',
                    'route' => 'superadmin.themes.index',
                    'active' => 'superadmin.themes.*',
                ],
                [
                    'label' => 'SEO & Analytics',
                    'icon' => '📊',
                    'route' => 'superadmin.seo-analytics.index',
                    'active' => 'superadmin.seo-analytics.*',
                ],
            ],
        ],
        [
            'key' => 'security',
            'label' => 'Monitoring & Security',
            'icon' => '🛡️',
            'items' => [
                [
                    'label' => 'Monitoring',
                    'icon' => '📡',
                    'route' => 'superadmin.monitoring.index',
                    'active' => 'superadmin.monitoring.*',
                ],
                [
                    'label' => 'Activity Logs',
                    'icon' => '📜',
                    'route' => 'superadmin.activity-logs.index',
                    'active' => 'superadmin.activity-logs.*',
                ],
                [
                    'label' => 'Security Logs',
                    'icon' => '🔐',
                    'route' => 'superadmin.security-logs.index',
                    'active' => 'superadmin.security-logs.*',
                ],
                [
                    'label' => 'System Health',
                    'icon' => '🩺',
                    'route' => 'superadmin.system-health.index',
                    'active' => 'superadmin.system-health.*',
                ],
            ],
        ],
        [
            'key' => 'configuration',
            'label' => 'System Configuration',
            'icon' => '⚙️',
            'items' => [
                [
                    'label' => 'Admin Accounts',
                    'icon' => '🛡️',
                    'route' => 'superadmin.admins.index',
                    'active' => 'superadmin.admins.*',
                ],
                [
                    'label' => 'Roles & Permissions',
                    'icon' => '🔑',
                    'route' => 'superadmin.roles.index',
                    'active' => 'superadmin.roles.*',
                ],
                [
                    'label' => 'Licenses',
                    'icon' => '📄',
                    'route' => 'superadmin.licenses.index',
                    'active' => 'superadmin.licenses.*',
                ],
                [
                    'label' => 'API Integrations',
                    'icon' => '🔌',
                    'route' => 'superadmin.integrations.index',
                    'active' => 'superadmin.integrations.*',
                ],
                [
                    'label' => 'API Settings',
                    'icon' => '🧩',
                    'route' => 'superadmin.api-settings.index',
                    'active' => 'superadmin.api-settings.*',
                ],
                [
                    'label' => 'System Settings',
                    'icon' => '⚙️',
                    'route' => 'superadmin.system-settings.index',
                    'active' => 'superadmin.system-settings.*',
                ],
                [
                    'label' => 'Notification Settings',
                    'icon' => '✉️',
                    'route' => 'superadmin.notification-settings.index',
                    'active' => 'superadmin.notification-settings.*',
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
            ],
        ],
    ];
@endphp

<nav class="space-y-5">

    {{-- =========================================================
        QUICK LINKS
    ========================================================== --}}
    <div class="space-y-1.5">

        @if ($mobile)

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Quick Access

            </p>

        @endif

        @foreach ($superadminQuickLinks as $item)

            @php
                $routeExists =
                    \Illuminate\Support\Facades\Route::has(
                        $item['route']
                    );

                $isActive =
                    request()
                        ->routeIs(
                            $item['active']
                        );
            @endphp

            @if ($routeExists)

                <a
                    href="{{ route($item['route']) }}"
                    @if ($mobile)
                        @click="closeMobileSidebar()"
                    @endif
                    @if ($isActive)
                        data-superadmin-active-menu="true"
                    @endif
                    title="{{ $item['label'] }}"
                    class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold transition
                        {{ $isActive
                            ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                            : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">

                        {{ $item['icon'] }}

                    </span>

                    @if ($mobile)

                        <span class="min-w-0 flex-1 truncate">

                            {{ $item['label'] }}

                        </span>

                    @else

                        <span
                            x-show="! desktopSidebarCollapsed"
                            x-cloak
                            class="min-w-0 flex-1 truncate">

                            {{ $item['label'] }}

                        </span>

                    @endif

                </a>

            @endif

        @endforeach

    </div>

    {{-- =========================================================
        GROUPS
    ========================================================== --}}
    @foreach ($superadminMenuGroups as $group)

        @php
            $groupHasActiveItem =
                collect(
                    $group['items']
                )->contains(
                    fn (array $item): bool =>
                        request()
                            ->routeIs(
                                $item['active']
                            )
                );
        @endphp

        <div class="space-y-2">

            <button
                type="button"
                @if ($mobile)
                    @click="toggleGroup('{{ $group['key'] }}')"
                @else
                    @click="
                        if (desktopSidebarCollapsed) {
                            desktopSidebarCollapsed = false;

                            localStorage.setItem(
                                'superadminSidebarCollapsed',
                                'false'
                            );

                            openGroups['{{ $group['key'] }}'] = true;
                        } else {
                            toggleGroup('{{ $group['key'] }}');
                        }
                    "
                @endif
                title="{{ $group['label'] }}"
                class="flex w-full items-center gap-3 rounded-2xl px-3 py-3 text-left text-sm font-semibold transition
                    {{ $groupHasActiveItem
                        ? 'bg-white/10 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">

                    {{ $group['icon'] }}

                </span>

                @if ($mobile)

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

                @else

                    <span
                        x-show="! desktopSidebarCollapsed"
                        x-cloak
                        class="min-w-0 flex-1 truncate">

                        {{ $group['label'] }}

                    </span>

                    <span
                        x-show="! desktopSidebarCollapsed"
                        x-cloak
                        :class="openGroups['{{ $group['key'] }}']
                            ? 'rotate-180'
                            : 'rotate-0'"
                        class="shrink-0 text-[10px] transition-transform">

                        ▼

                    </span>

                @endif

            </button>

            <div
                @if ($mobile)
                    x-show="openGroups['{{ $group['key'] }}']"
                @else
                    x-show="
                        ! desktopSidebarCollapsed &&
                        openGroups['{{ $group['key'] }}']
                    "
                @endif
                x-collapse
                x-cloak
                class="space-y-1 pl-3">

                @foreach ($group['items'] as $item)

                    @php
                        $routeExists =
                            \Illuminate\Support\Facades\Route::has(
                                $item['route']
                            );

                        $isActive =
                            request()
                                ->routeIs(
                                    $item['active']
                                );
                    @endphp

                    @if ($routeExists)

                        <a
                            href="{{ route($item['route']) }}"
                            @if ($mobile)
                                @click="closeMobileSidebar()"
                            @endif
                            @if ($isActive)
                                data-superadmin-active-menu="true"
                                data-superadmin-group="{{ $group['key'] }}"
                            @endif
                            class="flex items-center gap-3 rounded-2xl px-3 py-3 text-xs font-semibold transition
                                {{ $isActive
                                    ? 'bg-violet-600/20 text-violet-300'
                                    : 'text-gray-500 hover:bg-white/5 hover:text-white' }}">

                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/5 text-sm">

                                {{ $item['icon'] }}

                            </span>

                            <span class="min-w-0 flex-1 truncate">

                                {{ $item['label'] }}

                            </span>

                        </a>

                    @else

                        <button
                            type="button"
                            onclick="showToast('warning', 'Halaman {{ $item['label'] }} belum tersedia.')"
                            class="flex w-full cursor-not-allowed items-center gap-3 rounded-2xl px-3 py-3 text-left text-xs font-semibold text-gray-700">

                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/5 text-sm">

                                {{ $item['icon'] }}

                            </span>

                            <span class="min-w-0 flex-1 truncate">

                                {{ $item['label'] }}

                            </span>

                            <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-[8px] font-black text-yellow-300">

                                SOON

                            </span>

                        </button>

                    @endif

                @endforeach

            </div>

        </div>

    @endforeach

</nav>
