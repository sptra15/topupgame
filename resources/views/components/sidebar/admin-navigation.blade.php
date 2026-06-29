@props([
    'mobile' => false,
])

@php
    use App\Models\User;
    use App\Support\AdminSidebarBadgeManager;
    use Illuminate\Support\Facades\Route;

    /** @var AdminSidebarBadgeManager $badgeManager */
    $badgeManager = app(AdminSidebarBadgeManager::class);

    $sidebarBadges = $badgeManager->all();

    $adminMenuSections = [
        [
            'label' => 'Main',
            'description' => 'Ringkasan utama admin',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'icon' => '📊',
                    'route' => 'admin.dashboard',
                    'active' => 'admin.dashboard',
                    'permission' => null,
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
            ],
        ],

        [
            'label' => 'Operations',
            'description' => 'Transaksi, pembayaran, dan customer',
            'items' => [
                [
                    'label' => 'Transactions',
                    'icon' => '🧾',
                    'route' => 'admin.transactions.index',
                    'active' => 'admin.transactions.*',
                    'permission' => 'transactions.view',
                    'badge' => null,
                    'badge_count' => $sidebarBadges['transactions_pending'] ?? 0,
                    'badge_variant' => 'red',
                ],
                [
                    'label' => 'Payments',
                    'icon' => '💳',
                    'route' => 'admin.payments.index',
                    'active' => 'admin.payments.*',
                    'permission' => 'payments.view',
                    'badge' => null,
                    'badge_count' => $sidebarBadges['payments_manual_review'] ?? 0,
                    'badge_variant' => 'yellow',
                ],
                [
                    'label' => 'Customers',
                    'icon' => '👥',
                    'route' => 'admin.customers.index',
                    'active' => 'admin.customers.*',
                    'permission' => 'customers.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Wallet Deposits',
                    'icon' => '💰',
                    'route' => 'admin.wallet-deposits.index',
                    'active' => 'admin.wallet-deposits.*',
                    'permission' => 'wallet-deposits.view',
                    'badge' => null,
                    'badge_count' => $sidebarBadges['wallet_deposits_pending'] ?? 0,
                    'badge_variant' => 'yellow',
                ],
            ],
        ],

        [
            'label' => 'Catalog',
            'description' => 'Game, kategori, produk, dan supplier',
            'items' => [
                [
                    'label' => 'Games',
                    'icon' => '🎮',
                    'route' => 'admin.games.index',
                    'active' => 'admin.games.*',
                    'permission' => 'games.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Categories',
                    'icon' => '🏷️',
                    'route' => 'admin.categories.index',
                    'active' => 'admin.categories.*',
                    'permission' => 'categories.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Products',
                    'icon' => '📦',
                    'route' => 'admin.products.index',
                    'active' => 'admin.products.*',
                    'permission' => 'products.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Supplier Products',
                    'icon' => '🔗',
                    'route' => 'admin.supplier-products.index',
                    'active' => 'admin.supplier-products.*',
                    'permission' => 'supplier-products.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
            ],
        ],

        [
            'label' => 'Marketing',
            'description' => 'Voucher dan promo penjualan',
            'items' => [
                [
                    'label' => 'Vouchers',
                    'icon' => '🎟️',
                    'route' => 'admin.vouchers.index',
                    'active' => 'admin.vouchers.*',
                    'permission' => 'vouchers.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Promos',
                    'icon' => '🎁',
                    'route' => 'admin.promos.index',
                    'active' => 'admin.promos.*',
                    'permission' => 'promos.view',
                    'badge' => null,
                    'badge_count' => $sidebarBadges['promos_active'] ?? 0,
                    'badge_variant' => 'emerald',
                ],
            ],
        ],

        [
            'label' => 'Content',
            'description' => 'CMS, artikel, media, dan testimoni',
            'items' => [
                [
                    'label' => 'CMS Builder',
                    'icon' => '🧩',
                    'route' => 'admin.cms.index',
                    'active' => 'admin.cms.*',
                    'permission' => 'cms.view',
                    'badge' => 'UI',
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Blog & News',
                    'icon' => '📰',
                    'route' => 'admin.blogs.index',
                    'active' => 'admin.blogs.*',
                    'permission' => 'blogs.view',
                    'badge' => null,
                    'badge_count' => $sidebarBadges['blogs_draft'] ?? 0,
                    'badge_variant' => 'yellow',
                ],
                [
                    'label' => 'Testimonials',
                    'icon' => '💬',
                    'route' => 'admin.testimonials.index',
                    'active' => 'admin.testimonials.*',
                    'permission' => 'testimonials.view',
                    'badge' => null,
                    'badge_count' => $sidebarBadges['testimonials_pending'] ?? 0,
                    'badge_variant' => 'red',
                ],
                [
                    'label' => 'Media Manager',
                    'icon' => '🖼️',
                    'route' => 'admin.media.index',
                    'active' => 'admin.media.*',
                    'permission' => 'media.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
            ],
        ],

        [
            'label' => 'Membership',
            'description' => 'Paket member dan order membership',
            'items' => [
                [
                    'label' => 'Membership Plans',
                    'icon' => '💎',
                    'route' => 'admin.membership-plans.index',
                    'active' => 'admin.membership-plans.*',
                    'permission' => 'membership-plans.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Membership Orders',
                    'icon' => '👑',
                    'route' => 'admin.membership-orders.index',
                    'active' => 'admin.membership-orders.*',
                    'permission' => 'membership-orders.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
                [
                    'label' => 'Member Requests',
                    'icon' => '📨',
                    'route' => 'admin.member-upgrades.index',
                    'active' => 'admin.member-upgrades.*',
                    'permission' => 'member-upgrades.view',
                    'badge' => 'Legacy',
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
            ],
        ],

        [
            'label' => 'Reports',
            'description' => 'Analitik dan laporan',
            'items' => [
                [
                    'label' => 'Reports & Analytics',
                    'icon' => '📈',
                    'route' => 'admin.reports.index',
                    'active' => 'admin.reports.*',
                    'permission' => 'reports.view',
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
            ],
        ],

        [
            'label' => 'Configuration',
            'description' => 'Pengaturan admin',
            'items' => [
                [
                    'label' => 'Admin Settings',
                    'icon' => '⚙️',
                    'route' => 'admin.settings.index',
                    'active' => 'admin.settings.*',
                    'permission' => null,
                    'badge' => null,
                    'badge_count' => 0,
                    'badge_variant' => 'violet',
                ],
            ],
        ],
    ];

    $badgeClass = function (string $variant, bool $active = false): string {
        if ($active) {
            return 'border-white/20 bg-white/15 text-white';
        }

        return match ($variant) {
            'red' => 'border-red-500/20 bg-red-500/10 text-red-300',
            'yellow' => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
            'emerald' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
            'cyan' => 'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
            default => 'border-violet-500/20 bg-violet-500/10 text-violet-300',
        };
    };

    $canSeeItem = function (array $item): bool {
        if (! isset($item['permission']) || blank($item['permission'])) {
            return true;
        }

        $user = auth()->guard()->user();

        return $user instanceof User
            && $user->can((string) $item['permission']);
    };
@endphp

<nav class="space-y-6">

    @foreach ($adminMenuSections as $section)

        @php
            $visibleItems = collect($section['items'])
                ->filter(fn (array $item): bool => $canSeeItem($item))
                ->values();

            $sectionIsActive = $visibleItems
                ->contains(fn (array $item): bool => request()->routeIs($item['active']));

            $sectionBadgeCount = $visibleItems
                ->sum(fn (array $item): int => (int) ($item['badge_count'] ?? 0));
        @endphp

        @if ($visibleItems->isNotEmpty())

            <section
                x-data="{ open: {{ $sectionIsActive ? 'true' : 'false' }} }"
                class="rounded-3xl border border-white/5 bg-white/[0.02] p-2">

                {{-- SECTION BUTTON --}}
                <button
                    type="button"
                    @click="open = ! open"
                    class="flex w-full items-center justify-between gap-3 rounded-2xl px-3 py-3 text-left transition hover:bg-white/5">

                    <span class="min-w-0">
                        <span class="flex items-center gap-2">
                            <span class="block text-xs font-black uppercase tracking-widest {{ $sectionIsActive ? 'text-violet-300' : 'text-gray-500' }}">
                                {{ $section['label'] }}
                            </span>

                            @if ($sectionBadgeCount > 0)
                                <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full border border-red-500/20 bg-red-500/10 px-1.5 text-[10px] font-black text-red-300">
                                    {{ $badgeManager->format($sectionBadgeCount) }}
                                </span>
                            @endif
                        </span>

                        <span class="mt-1 block truncate text-[11px] text-gray-600">
                            {{ $section['description'] }}
                        </span>
                    </span>

                    <span
                        class="shrink-0 text-xs text-gray-500 transition"
                        :class="open ? 'rotate-180' : ''">
                        ▼
                    </span>

                </button>

                {{-- ITEMS --}}
                <div
                    x-show="open"
                    x-collapse
                    class="mt-2 space-y-1">

                    @foreach ($visibleItems as $item)

                        @php
                            $routeExists = Route::has($item['route']);
                            $isActive = request()->routeIs($item['active']);
                            $itemBadgeCount = (int) ($item['badge_count'] ?? 0);
                            $itemBadgeText = $itemBadgeCount > 0
                                ? $badgeManager->format($itemBadgeCount)
                                : ($item['badge'] ?? null);
                        @endphp

                        @if ($routeExists)

                            <a
                                href="{{ route($item['route']) }}"
                                @if ($mobile)
                                    onclick="closeAdminMobileSidebar()"
                                @endif
                                class="group flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold transition
                                    {{ $isActive
                                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-lg
                                    {{ $isActive ? 'bg-white/15' : 'bg-white/5 group-hover:bg-white/10' }}">
                                    {{ $item['icon'] }}
                                </span>

                                <span class="min-w-0 flex-1 truncate">
                                    {{ $item['label'] }}
                                </span>

                                @if ($itemBadgeText)
                                    <span class="shrink-0 rounded-full border px-2 py-1 text-[9px] font-black {{ $badgeClass($item['badge_variant'] ?? 'violet', $isActive) }}">
                                        {{ $itemBadgeText }}
                                    </span>
                                @endif

                            </a>

                        @else

                            <button
                                type="button"
                                onclick="showToast('warning', 'Halaman {{ $item['label'] }} belum tersedia.')"
                                class="flex w-full cursor-not-allowed items-center gap-3 rounded-2xl px-3 py-3 text-left text-sm font-semibold text-gray-700">

                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">
                                    {{ $item['icon'] }}
                                </span>

                                <span class="min-w-0 flex-1 truncate">
                                    {{ $item['label'] }}
                                </span>

                                <span class="shrink-0 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-[9px] font-black text-yellow-300">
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