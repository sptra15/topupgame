@props([
    'mobile' => false,
])

@php
    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN NAVIGATION
    |--------------------------------------------------------------------------
    |
    | File ini menjadi sumber menu untuk:
    |
    | - sidebar desktop super admin
    | - sidebar mobile super admin
    |
    | Menu hanya tampil jika:
    |
    | - route tersedia
    | - user memiliki permission
    |
    */

    $superadminQuickLinks = [
        [
            'label' =>
                'System Dashboard',

            'icon' =>
                '📊',

            'route' =>
                'superadmin.dashboard',

            'active' =>
                'superadmin.dashboard',

            'permission' =>
                'superadmin.dashboard.view',
        ],
        [
            'label' =>
                'Admin Panel',

            'icon' =>
                '🧰',

            'route' =>
                'admin.dashboard',

            'active' =>
                'admin.*',

            'permission' =>
                'admin.dashboard.view',
        ],
        [
            'label' =>
                'User Dashboard Preview',

            'icon' =>
                '👤',

            'route' =>
                'dashboard.index',

            'active' =>
                'dashboard.*',

            'permission' =>
                'customer.dashboard.view',
        ],
    ];

    $superadminMenuGroups = [
        [
            'key' =>
                'business',

            'label' =>
                'Business Management',

            'icon' =>
                '💼',

            'items' => [
                [
                    'label' =>
                        'Transactions',

                    'icon' =>
                        '🧾',

                    'route' =>
                        'superadmin.transactions.index',

                    'active' =>
                        'superadmin.transactions.*',

                    'permission' =>
                        'transactions.view',
                ],
                [
                    'label' =>
                        'Customers',

                    'icon' =>
                        '👥',

                    'route' =>
                        'superadmin.customers.index',

                    'active' =>
                        'superadmin.customers.*',

                    'permission' =>
                        'customers.view',
                ],
                [
                    'label' =>
                        'Customer Activity Logs',

                    'icon' =>
                        '📋',

                    'route' =>
                        'superadmin.customer-activity-logs.index',

                    'active' =>
                        'superadmin.customer-activity-logs.*',

                    'permission' =>
                        'activity-logs.view',
                ],
                [
                    'label' =>
                        'Products',

                    'icon' =>
                        '📦',

                    'route' =>
                        'superadmin.products.index',

                    'active' =>
                        'superadmin.products.*',

                    'permission' =>
                        'products.view',
                ],
                [
                    'label' =>
                        'Games',

                    'icon' =>
                        '🎮',

                    'route' =>
                        'superadmin.games.index',

                    'active' =>
                        'superadmin.games.*',

                    'permission' =>
                        'games.view',
                ],
                [
                    'label' =>
                        'Promotions',

                    'icon' =>
                        '🎁',

                    'route' =>
                        'superadmin.promos.index',

                    'active' =>
                        'superadmin.promos.*',

                    'permission' =>
                        'promos.monitor',
                ],
                [
                    'label' =>
                        'Reports',

                    'icon' =>
                        '📈',

                    'route' =>
                        'superadmin.reports.index',

                    'active' =>
                        'superadmin.reports.*',

                    'permission' =>
                        'reports.view',
                ],
            ],
        ],

        [
            'key' =>
                'content',

            'label' =>
                'Content & Experience',

            'icon' =>
                '🎨',

            'items' => [
                [
                    'label' =>
                        'Themes',

                    'icon' =>
                        '🖌️',

                    'route' =>
                        'superadmin.themes.index',

                    'active' =>
                        'superadmin.themes.*',

                    'permission' =>
                        'themes.view',
                ],
                [
                    'label' =>
                        'Banners',

                    'icon' =>
                        '🖼️',

                    'route' =>
                        'superadmin.banners.index',

                    'active' =>
                        'superadmin.banners.*',

                    'permission' =>
                        'banners.view',
                ],
                [
                    'label' =>
                        'Pages',

                    'icon' =>
                        '📄',

                    'route' =>
                        'superadmin.pages.index',

                    'active' =>
                        'superadmin.pages.*',

                    'permission' =>
                        'pages.view',
                ],
                [
                    'label' =>
                        'News',

                    'icon' =>
                        '📰',

                    'route' =>
                        'superadmin.news.index',

                    'active' =>
                        'superadmin.news.*',

                    'permission' =>
                        'news.view',
                ],
            ],
        ],

        [
            'key' =>
                'security',

            'label' =>
                'Access & Security',

            'icon' =>
                '🛡️',

            'items' => [
                [
                    'label' =>
                        'Admin Accounts',

                    'icon' =>
                        '👑',

                    'route' =>
                        'superadmin.admins.index',

                    'active' =>
                        'superadmin.admins.*',

                    'permission' =>
                        'admins.view',
                ],
                [
                    'label' =>
                        'Roles & Permissions',

                    'icon' =>
                        '🔐',

                    'route' =>
                        'superadmin.roles.index',

                    'active' =>
                        'superadmin.roles.*',

                    'permission' =>
                        'roles.view',
                ],
                [
                    'label' =>
                        'Activity Logs',

                    'icon' =>
                        '📜',

                    'route' =>
                        'superadmin.activity-logs.index',

                    'active' =>
                        'superadmin.activity-logs.*',

                    'permission' =>
                        'activity-logs.view',
                ],
                [
                    'label' =>
                        'Security Logs',

                    'icon' =>
                        '🚨',

                    'route' =>
                        'superadmin.security-logs.index',

                    'active' =>
                        'superadmin.security-logs.*',

                    'permission' =>
                        'security-logs.view',
                ],
            ],
        ],

        [
            'key' =>
                'configuration',

            'label' =>
                'Configuration',

            'icon' =>
                '⚙️',

            'items' => [
                [
                    'label' =>
                        'API Integrations',

                    'icon' =>
                        '🔌',

                    'route' =>
                        'superadmin.integrations.index',

                    'active' =>
                        'superadmin.integrations.*',

                    'permission' =>
                        'integrations.view',
                ],
                [
                    'label' =>
                        'Payment Methods',

                    'icon' =>
                        '💳',

                    'route' =>
                        'superadmin.payment-methods.index',

                    'active' =>
                        'superadmin.payment-methods.*',

                    'permission' =>
                        'payment-methods.view',
                ],
                [
                    'label' =>
                        'Licenses',

                    'icon' =>
                        '📜',

                    'route' =>
                        'superadmin.licenses.index',

                    'active' =>
                        'superadmin.licenses.*',

                    'permission' =>
                        'licenses.view',
                ],
                [
                    'label' =>
                        'System Settings',

                    'icon' =>
                        '⚙️',

                    'route' =>
                        'superadmin.system-settings.index',

                    'active' =>
                        'superadmin.system-settings.*',

                    'permission' =>
                        'system-settings.view',
                ],
                [
                    'label' =>
                        'Notification Settings',

                    'icon' =>
                        '✉️',

                    'route' =>
                        'superadmin.notification-settings.index',

                    'active' =>
                        'superadmin.notification-settings.*',

                    'permission' =>
                        'notification-settings.view',
                ],
            ],
        ],

        [
            'key' =>
                'operations',

            'label' =>
                'System Operations',

            'icon' =>
                '🧰',

            'items' => [
                [
                    'label' =>
                        'System Health',

                    'icon' =>
                        '🟢',

                    'route' =>
                        'superadmin.system-health.index',

                    'active' =>
                        'superadmin.system-health.*',

                    'permission' =>
                        'system-health.view',
                ],
                [
                    'label' =>
                        'Queue Monitoring',

                    'icon' =>
                        '⚡',

                    'route' =>
                        'superadmin.queue-monitoring.index',

                    'active' =>
                        'superadmin.queue-monitoring.*',

                    'permission' =>
                        'queue-monitoring.view',
                ],
                [
                    'label' =>
                        'Backup & Maintenance',

                    'icon' =>
                        '💾',

                    'route' =>
                        'superadmin.backups.index',

                    'active' =>
                        'superadmin.backups.*',

                    'permission' =>
                        'backups.view',
                ],
            ],
        ],
    ];

    $canAccessSuperadminMenu =
        static function (
            array $item
        ): bool {
            $permission =
                $item[
                    'permission'
                ]
                ??
                null;

            if (
                blank(
                    $permission
                )
            ) {
                return true;
            }

            return auth()
                ->user()
                ?->can(
                    $permission
                )
                ??
                false;
        };

    $routeUrl =
        static function (
            string $route
        ): string {
            return \Illuminate\Support\Facades\Route::has(
                $route
            )
                ? route(
                    $route
                )
                : '#';
        };

    $routeExists =
        static function (
            string $route
        ): bool {
            return \Illuminate\Support\Facades\Route::has(
                $route
            );
        };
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
                $isAuthorized =
                    $canAccessSuperadminMenu(
                        $item
                    );

                $isRouteExists =
                    $routeExists(
                        $item[
                            'route'
                        ]
                    );

                $isActive =
                    request()
                        ->routeIs(
                            $item[
                                'active'
                            ]
                        );
            @endphp

            @if (
                $isAuthorized
                &&
                $isRouteExists
            )

                <a
                    href="{{ $routeUrl($item['route']) }}"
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
            $authorizedItems =
                collect(
                    $group[
                        'items'
                    ]
                )
                    ->filter(
                        fn (
                            array $item
                        ): bool =>
                            $canAccessSuperadminMenu(
                                $item
                            )
                            &&
                            $routeExists(
                                $item[
                                    'route'
                                ]
                            )
                    )
                    ->values();

            $groupHasActiveItem =
                $authorizedItems
                    ->contains(
                        fn (
                            array $item
                        ): bool =>
                            request()
                                ->routeIs(
                                    $item[
                                        'active'
                                    ]
                                )
                    );
        @endphp

        @if ($authorizedItems->isNotEmpty())

            <div class="space-y-2">

                <button
                    type="button"
                    @if ($mobile)
                        @click="toggleGroup('{{ $group['key'] }}')"
                    @else
                        @click="
                            if (
                                desktopSidebarCollapsed
                            ) {
                                desktopSidebarCollapsed =
                                    false;

                                localStorage.setItem(
                                    'superadminSidebarCollapsed',
                                    'false'
                                );

                                openGroups[
                                    '{{ $group['key'] }}'
                                ] =
                                    true;
                            } else {
                                toggleGroup(
                                    '{{ $group['key'] }}'
                                );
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
                            class="text-xs text-gray-500 transition"
                            :class="openGroups['{{ $group['key'] }}']
                                ? 'rotate-180'
                                : ''">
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
                            class="text-xs text-gray-500 transition"
                            :class="openGroups['{{ $group['key'] }}']
                                ? 'rotate-180'
                                : ''">
                            ▼
                        </span>

                    @endif

                </button>

                <div
                    x-show="openGroups['{{ $group['key'] }}'] && {{ $mobile ? 'true' : '! desktopSidebarCollapsed' }}"
                    x-collapse
                    class="space-y-1 pl-3">

                    @foreach ($authorizedItems as $item)

                        @php
                            $isActive =
                                request()
                                    ->routeIs(
                                        $item[
                                            'active'
                                        ]
                                    );
                        @endphp

                        <a
                            href="{{ $routeUrl($item['route']) }}"
                            @if ($mobile)
                                @click="closeMobileSidebar()"
                            @endif
                            @if ($isActive)
                                data-superadmin-active-menu="true"
                                data-superadmin-group="{{ $group['key'] }}"
                            @endif
                            title="{{ $item['label'] }}"
                            class="flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-semibold transition
                                {{ $isActive
                                    ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/5 text-base">
                                {{ $item['icon'] }}
                            </span>

                            <span class="min-w-0 flex-1 truncate">
                                {{ $item['label'] }}
                            </span>

                        </a>

                    @endforeach

                </div>

            </div>

        @endif

    @endforeach

</nav>