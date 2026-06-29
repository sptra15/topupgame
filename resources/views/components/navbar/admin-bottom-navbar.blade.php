@php
    use App\Models\User;
    use App\Support\AdminSidebarBadgeManager;
    use Illuminate\Support\Facades\Route;

    /** @var AdminSidebarBadgeManager $badgeManager */
    $badgeManager = app(AdminSidebarBadgeManager::class);

    $sidebarBadges = $badgeManager->all();

    $bottomItems = [
        [
            'label' => 'Home',
            'icon' => '📊',
            'route' => 'admin.dashboard',
            'active' => 'admin.dashboard',
            'permission' => null,
            'badge_count' => 0,
        ],
        [
            'label' => 'Orders',
            'icon' => '🧾',
            'route' => 'admin.transactions.index',
            'active' => 'admin.transactions.*',
            'permission' => 'transactions.view',
            'badge_count' => $sidebarBadges['transactions_pending'] ?? 0,
        ],
        [
            'label' => 'Products',
            'icon' => '📦',
            'route' => 'admin.products.index',
            'active' => 'admin.products.*',
            'permission' => 'products.view',
            'badge_count' => 0,
        ],
        [
            'label' => 'CMS',
            'icon' => '🧩',
            'route' => 'admin.cms.index',
            'active' => 'admin.cms.*',
            'permission' => 'cms.view',
            'badge_count' => 0,
        ],
    ];

    $visibleBottomItems = collect($bottomItems)
        ->filter(function (array $item): bool {
            if (! isset($item['permission']) || blank($item['permission'])) {
                return true;
            }

            $user = auth()->guard()->user();

            return $user instanceof User
                && $user->can((string) $item['permission']);
        })
        ->values();

    $menuBadgeCount =
        ($sidebarBadges['testimonials_pending'] ?? 0)
        + ($sidebarBadges['payments_manual_review'] ?? 0)
        + ($sidebarBadges['wallet_deposits_pending'] ?? 0)
        + ($sidebarBadges['blogs_draft'] ?? 0);
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-white/10 bg-slate-950/95 px-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] pt-2 backdrop-blur-xl lg:hidden">

    <div class="mx-auto grid max-w-lg grid-cols-5 gap-1">

        @foreach ($visibleBottomItems as $item)

            @php
                $routeExists = Route::has($item['route']);
                $isActive = request()->routeIs($item['active']);
                $badgeCount = (int) ($item['badge_count'] ?? 0);
            @endphp

            @if ($routeExists)

                <a
                    href="{{ route($item['route']) }}"
                    class="relative flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                        {{ $isActive
                            ? 'bg-violet-600 text-white'
                            : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                    @if ($badgeCount > 0)
                        <span class="absolute right-1 top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full border border-red-500/20 bg-red-500 px-1 text-[9px] font-black text-white">
                            {{ $badgeManager->format($badgeCount) }}
                        </span>
                    @endif

                    <span class="text-base min-[380px]:text-lg">
                        {{ $item['icon'] }}
                    </span>

                    <span class="truncate">
                        {{ $item['label'] }}
                    </span>

                </a>

            @else

                <button
                    type="button"
                    onclick="showToast('warning', 'Halaman {{ $item['label'] }} belum tersedia.')"
                    class="flex min-w-0 cursor-not-allowed flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold text-gray-700 min-[380px]:rounded-2xl min-[380px]:text-xs">

                    <span class="text-base min-[380px]:text-lg">
                        {{ $item['icon'] }}
                    </span>

                    <span class="truncate">
                        {{ $item['label'] }}
                    </span>

                </button>

            @endif

        @endforeach

        <button
            type="button"
            onclick="openAdminMobileSidebar()"
            class="relative flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white min-[380px]:rounded-2xl min-[380px]:text-xs">

            @if ($menuBadgeCount > 0)
                <span class="absolute right-1 top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full border border-red-500/20 bg-red-500 px-1 text-[9px] font-black text-white">
                    {{ $badgeManager->format($menuBadgeCount) }}
                </span>
            @endif

            <span class="text-base min-[380px]:text-lg">
                ☰
            </span>

            <span class="truncate">
                Menu
            </span>

        </button>

    </div>

</nav>
