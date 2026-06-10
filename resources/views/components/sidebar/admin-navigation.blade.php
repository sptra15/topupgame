@props([
    'mobile' => false,
])

@php
    /**
     * Menu admin dibuat terpusat agar desktop sidebar dan
     * mobile sidebar menggunakan susunan yang sama.
     *
     * Permission bersifat opsional.
     * Menu UI preview tanpa backend tetap ditampilkan apabila
     * route-nya tersedia.
     */
    $adminMenuSections = [
        [
            'label' => 'Overview',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'icon' => '📊',
                    'route' => 'admin.dashboard',
                    'active' => 'admin.dashboard',
                ],
            ],
        ],
        [
            'label' => 'Operations',
            'items' => [
                [
                    'label' => 'Transactions',
                    'icon' => '🧾',
                    'route' => 'admin.transactions.index',
                    'active' => 'admin.transactions.*',
                    'permission' => 'transactions.view',
                ],
                [
                    'label' => 'Payments',
                    'icon' => '💳',
                    'route' => 'admin.payments.index',
                    'active' => 'admin.payments.*',
                    'permission' => 'payments.view',
                ],
                [
                    'label' => 'Customers',
                    'icon' => '👥',
                    'route' => 'admin.customers.index',
                    'active' => 'admin.customers.*',
                ],
                [
                    'label' => 'Member Requests',
                    'icon' => '💎',
                    'route' => 'admin.member-upgrades.index',
                    'active' => 'admin.member-upgrades.*',
                    'permission' => 'member-upgrades.view',
                ],
            ],
        ],
        [
            'label' => 'Catalog',
            'items' => [
                [
                    'label' => 'Games',
                    'icon' => '🎮',
                    'route' => 'admin.games.index',
                    'active' => 'admin.games.*',
                    'permission' => 'games.view',
                ],
                [
                    'label' => 'Categories',
                    'icon' => '🏷️',
                    'route' => 'admin.categories.index',
                    'active' => 'admin.categories.*',
                    'permission' => 'categories.view',
                ],
                [
                    'label' => 'Products',
                    'icon' => '📦',
                    'route' => 'admin.products.index',
                    'active' => 'admin.products.*',
                    'permission' => 'products.view',
                ],
                [
                    'label' => 'Supplier Products',
                    'icon' => '🔗',
                    'route' => 'admin.supplier-products.index',
                    'active' => 'admin.supplier-products.*',
                    'permission' => 'supplier-products.view',
                ],
            ],
        ],
        [
            'label' => 'Marketing',
            'items' => [
                [
                    'label' => 'Vouchers',
                    'icon' => '🎟️',
                    'route' => 'admin.vouchers.index',
                    'active' => 'admin.vouchers.*',
                    'permission' => 'vouchers.view',
                ],
                [
                    'label' => 'Promos',
                    'icon' => '🎁',
                    'route' => 'admin.promos.index',
                    'active' => 'admin.promos.*',
                    'permission' => 'promos.view',
                ],
            ],
        ],
        [
            'label' => 'Content & Reports',
            'items' => [
                [
                    'label' => 'Blog & News',
                    'icon' => '📰',
                    'route' => 'admin.blogs.index',
                    'active' => 'admin.blogs.*',
                ],
                [
                    'label' => 'CMS Pages',
                    'icon' => '🧩',
                    'route' => 'admin.cms.index',
                    'active' => 'admin.cms.*',
                ],
                [
                    'label' => 'Media Manager',
                    'icon' => '🖼️',
                    'route' => 'admin.media.index',
                    'active' => 'admin.media.*',
                ],
                [
                    'label' => 'Reports & Analytics',
                    'icon' => '📈',
                    'route' => 'admin.reports.index',
                    'active' => 'admin.reports.*',
                ],
            ],
        ],
        [
            'label' => 'Configuration',
            'items' => [
                [
                    'label' => 'Admin Settings',
                    'icon' => '⚙️',
                    'route' => 'admin.settings.index',
                    'active' => 'admin.settings.*',
                ],
            ],
        ],
    ];
@endphp

<nav class="{{ $mobile
    ? 'space-y-7'
    : 'space-y-7' }}">

    @foreach ($adminMenuSections as $section)

        @php
            $visibleItems = collect(
                $section['items']
            )->filter(
                function (array $item): bool {
                    if (
                        ! isset(
                            $item['permission']
                        )
                    ) {
                        return true;
                    }

                    return auth()
                        ->user()
                        ?->can(
                            $item['permission']
                        ) ?? false;
                }
            );
        @endphp

        @if ($visibleItems->isNotEmpty())

            <div>

                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                    {{ $section['label'] }}

                </p>

                <div class="space-y-1.5">

                    @foreach ($visibleItems as $item)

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
                                    onclick="closeAdminMobileSidebar()"
                                @endif
                                class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold transition
                                    {{ $isActive
                                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">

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
                                class="flex w-full cursor-not-allowed items-center gap-3 rounded-2xl px-4 py-3.5 text-left text-sm font-semibold text-gray-700">

                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">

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

        @endif

    @endforeach

</nav>
