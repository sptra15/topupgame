@props([
    'mobile' => false,
])

@php
    /**
     * Menu admin dibuat terpusat agar sidebar desktop dan mobile
     * memakai struktur yang sama.
     *
     * Aturan:
     *
     * - Item dengan permission hanya tampil jika akun memiliki izin.
     * - Item tanpa permission tetap tampil selama route tersedia.
     * - Route yang belum tersedia tetap tampil dengan badge SOON.
     * - Route::has() mencegah sidebar error ketika fitur masih dibuat.
     */
    $adminMenuSections = [
        /*
        |--------------------------------------------------------------------------
        | OVERVIEW
        |--------------------------------------------------------------------------
        */
        [
            'label' =>
                'Overview',

            'items' => [
                [
                    'label' =>
                        'Dashboard',

                    'icon' =>
                        '📊',

                    'route' =>
                        'admin.dashboard',

                    'active' =>
                        'admin.dashboard',
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | OPERATIONS
        |--------------------------------------------------------------------------
        */
        [
            'label' =>
                'Operations',

            'items' => [
                /*
                |--------------------------------------------------------------------------
                | TOP UP TRANSACTIONS
                |--------------------------------------------------------------------------
                */
                [
                    'label' =>
                        'Transactions',

                    'icon' =>
                        '🧾',

                    'route' =>
                        'admin.transactions.index',

                    'active' =>
                        'admin.transactions.*',

                    'permission' =>
                        'transactions.view',
                ],

                /*
                |--------------------------------------------------------------------------
                | PAYMENT METHODS
                |--------------------------------------------------------------------------
                */
                [
                    'label' =>
                        'Payments',

                    'icon' =>
                        '💳',

                    'route' =>
                        'admin.payments.index',

                    'active' =>
                        'admin.payments.*',

                    'permission' =>
                        'payments.view',
                ],

                /*
                |--------------------------------------------------------------------------
                | CUSTOMERS
                |--------------------------------------------------------------------------
                */
                [
                    'label' =>
                        'Customers',

                    'icon' =>
                        '👥',

                    'route' =>
                        'admin.customers.index',

                    'active' =>
                        'admin.customers.*',

                    'permission' =>
                        'customers.view',
                ],

                /*
                |--------------------------------------------------------------------------
                | MEMBERSHIP PLANS
                |--------------------------------------------------------------------------
                |
                | Admin mengelola:
                |
                | - nama paket
                | - harga membership
                | - durasi membership
                | - benefit
                | - badge
                | - urutan tampil
                | - status aktif
                |
                */
                [
                    'label' =>
                        'Membership Plans',

                    'icon' =>
                        '💎',

                    'route' =>
                        'admin.membership-plans.index',

                    'active' =>
                        'admin.membership-plans.*',

                    'permission' =>
                        'membership-plans.view',
                ],

                /*
                |--------------------------------------------------------------------------
                | MEMBERSHIP ORDERS
                |--------------------------------------------------------------------------
                |
                | Admin memantau invoice membership yang dibayar
                | melalui Midtrans.
                |
                */
                [
                    'label' =>
                        'Membership Orders',

                    'icon' =>
                        '🧾',

                    'route' =>
                        'admin.membership-orders.index',

                    'active' =>
                        'admin.membership-orders.*',

                    'permission' =>
                        'membership-orders.view',
                ],

                /*
                |--------------------------------------------------------------------------
                | WALLET DEPOSITS
                |--------------------------------------------------------------------------
                |
                | Admin memantau invoice deposit saldo customer.
                |
                | Halaman ini menyediakan:
                |
                | - status pembayaran Midtrans
                | - nominal deposit
                | - status saldo sudah masuk atau belum
                | - mutasi wallet
                | - audit refund
                | - audit paid tetapi belum credited
                |
                */
                [
                    'label' =>
                        'Wallet Deposits',

                    'icon' =>
                        '💰',

                    'route' =>
                        'admin.wallet-deposits.index',

                    'active' =>
                        'admin.wallet-deposits.*',

                    'permission' =>
                        'wallet-deposits.view',
                ],

                /*
                |--------------------------------------------------------------------------
                | LEGACY MEMBER REQUESTS
                |--------------------------------------------------------------------------
                |
                | Menu lama tetap dipertahankan sementara agar fitur
                | pengajuan upgrade manual tidak langsung rusak.
                |
                | Jika route belum tersedia, menu akan tampil sebagai SOON.
                |
                */
                [
                    'label' =>
                        'Member Requests',

                    'icon' =>
                        '📨',

                    'route' =>
                        'admin.member-upgrades.index',

                    'active' =>
                        'admin.member-upgrades.*',

                    'permission' =>
                        'member-upgrades.view',
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | CATALOG
        |--------------------------------------------------------------------------
        */
        [
            'label' =>
                'Catalog',

            'items' => [
                [
                    'label' =>
                        'Games',

                    'icon' =>
                        '🎮',

                    'route' =>
                        'admin.games.index',

                    'active' =>
                        'admin.games.*',

                    'permission' =>
                        'games.view',
                ],

                [
                    'label' =>
                        'Categories',

                    'icon' =>
                        '🏷️',

                    'route' =>
                        'admin.categories.index',

                    'active' =>
                        'admin.categories.*',

                    'permission' =>
                        'categories.view',
                ],

                [
                    'label' =>
                        'Products',

                    'icon' =>
                        '📦',

                    'route' =>
                        'admin.products.index',

                    'active' =>
                        'admin.products.*',

                    'permission' =>
                        'products.view',
                ],

                [
                    'label' =>
                        'Supplier Products',

                    'icon' =>
                        '🔗',

                    'route' =>
                        'admin.supplier-products.index',

                    'active' =>
                        'admin.supplier-products.*',

                    'permission' =>
                        'supplier-products.view',
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | MARKETING
        |--------------------------------------------------------------------------
        */
        [
            'label' =>
                'Marketing',

            'items' => [
                [
                    'label' =>
                        'Vouchers',

                    'icon' =>
                        '🎟️',

                    'route' =>
                        'admin.vouchers.index',

                    'active' =>
                        'admin.vouchers.*',

                    'permission' =>
                        'vouchers.view',
                ],

                [
                    'label' =>
                        'Promos',

                    'icon' =>
                        '🎁',

                    'route' =>
                        'admin.promos.index',

                    'active' =>
                        'admin.promos.*',

                    'permission' =>
                        'promos.view',
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | CONTENT AND REPORTS
        |--------------------------------------------------------------------------
        */
        [
            'label' =>
                'Content & Reports',

            'items' => [
                [
                    'label' =>
                        'Blog & News',

                    'icon' =>
                        '📰',

                    'route' =>
                        'admin.blogs.index',

                    'active' =>
                        'admin.blogs.*',

                    'permission' =>
                        'blogs.view',
                ],

                [
                    'label' =>
                        'CMS Pages',

                    'icon' =>
                        '🧩',

                    'route' =>
                        'admin.cms.index',

                    'active' =>
                        'admin.cms.*',

                    'permission' =>
                        'cms.view',
                ],

                [
                    'label' =>
                        'Media Manager',

                    'icon' =>
                        '🖼️',

                    'route' =>
                        'admin.media.index',

                    'active' =>
                        'admin.media.*',

                    'permission' =>
                        'media.view',
                ],

                [
                    'label' =>
                        'Reports & Analytics',

                    'icon' =>
                        '📈',

                    'route' =>
                        'admin.reports.index',

                    'active' =>
                        'admin.reports.*',

                    'permission' =>
                        'reports.view',
                ],
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | CONFIGURATION
        |--------------------------------------------------------------------------
        */
        [
            'label' =>
                'Configuration',

            'items' => [
                [
                    'label' =>
                        'Admin Settings',

                    'icon' =>
                        '⚙️',

                    'route' =>
                        'admin.settings.index',

                    'active' =>
                        'admin.settings.*',
                ],
            ],
        ],
    ];
@endphp

<nav class="space-y-7">

    @foreach ($adminMenuSections as $section)

        @php
            /**
             * Sembunyikan item yang memiliki permission ketika akun
             * login tidak mempunyai izin tersebut.
             */
            $visibleItems = collect(
                $section['items']
            )
                ->filter(
                    function (
                        array $item
                    ): bool {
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
                            )
                            ?? false;
                    }
                );
        @endphp

        @if ($visibleItems->isNotEmpty())

            <section>

                {{-- =================================================
                    SECTION LABEL
                ================================================== --}}
                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                    {{ $section['label'] }}

                </p>

                {{-- =================================================
                    MENU ITEMS
                ================================================== --}}
                <div class="space-y-1.5">

                    @foreach ($visibleItems as $item)

                        @php
                            /**
                             * Route::has() mencegah error ketika sidebar
                             * sudah memiliki menu tetapi backend route
                             * masih belum tersedia.
                             */
                            $routeExists =
                                \Illuminate\Support\Facades\Route::has(
                                    $item['route']
                                );

                            /**
                             * Tandai menu aktif berdasarkan nama route.
                             */
                            $isActive =
                                request()
                                    ->routeIs(
                                        $item['active']
                                    );
                        @endphp

                        @if ($routeExists)

                            {{-- =====================================
                                AVAILABLE ROUTE
                            ====================================== --}}
                            <a
                                href="{{ route(
                                    $item['route']
                                ) }}"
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

                            {{-- =====================================
                                ROUTE NOT AVAILABLE YET
                            ====================================== --}}
                            <button
                                type="button"
                                onclick="showToast(
                                    'warning',
                                    'Halaman {{ $item['label'] }} belum tersedia.'
                                )"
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

            </section>

        @endif

    @endforeach

</nav>