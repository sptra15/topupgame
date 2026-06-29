<?php

namespace App\Services;

use App\Models\Category;
use App\Models\CustomerTestimonial;
use App\Models\Game;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use App\Models\Promo;
use App\Models\Blog;
use App\Models\MembershipPlan;
use App\Support\SystemSettingManager;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\GameRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CatalogService
{
    /**
     * Repository dan service di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly GameRepositoryInterface $gameRepository,
        private readonly ProductPricingService $productPricingService,
    ) {
    }

    /**
     * Menyiapkan data homepage public.
     *
     * Homepage membutuhkan:
     * - featured games dari database
     * - shortcut kategori aktif
     * - promo aktif dari database
     * - artikel terbaru dari database
     * - paket membership aktif dari database
     *
     * @return array<string, mixed>
     */
    public function getHomepageData(): array
    {
        /** @var SystemSettingManager $settings */
        $settings = app(SystemSettingManager::class);

        $featuredGameLimit = (int) $settings->number(
            'homepage_featured_games_limit',
            8
        );

        $featuredGameLimit = max(
            1,
            min(
                $featuredGameLimit,
                12
            )
        );

        $activePromoLimit = (int) $settings->number(
            'homepage_active_promos_limit',
            3
        );

        $activePromoLimit = max(
            1,
            min(
                $activePromoLimit,
                6
            )
        );

        $latestNewsLimit = (int) $settings->number(
            'homepage_latest_news_limit',
            3
        );

        $latestNewsLimit = max(
            1,
            min(
                $latestNewsLimit,
                6
            )
        );

        $membershipPlanLimit = (int) $settings->number(
            'homepage_membership_cta_plan_limit',
            3
        );

        $membershipPlanLimit = max(
            1,
            min(
                $membershipPlanLimit,
                6
            )
        );

        $categories = $this
            ->categoryRepository
            ->getActiveForCatalog();

        $games = $this
            ->gameRepository
            ->getActiveForCatalog();

        $featuredGames = $games
            ->filter(
                fn (Game $game): bool =>
                    $game->is_featured
            )
            ->take($featuredGameLimit)
            ->values();

        if ($featuredGames->isEmpty()) {
            $featuredGames = $games
                ->take($featuredGameLimit)
                ->values();
        }

        $shortcutCategories = $categories
            ->take(4)
            ->map(
                fn (Category $category): array => [
                    'label' => $category->name,
                    'icon' => $category->icon ?: '🎮',
                    'url' => route('games.index').'?category='.$category->slug.'#catalog',
                ]
            )
            ->values()
            ->all();

        if (count($shortcutCategories) === 0) {
            $shortcutCategories = [
                [
                    'label' => 'Mobile Games',
                    'icon' => '📱',
                    'url' => route('games.index').'#catalog',
                ],
                [
                    'label' => 'PC Games',
                    'icon' => '🖥️',
                    'url' => route('games.index').'#catalog',
                ],
                [
                    'label' => 'Voucher Game',
                    'icon' => '🎟️',
                    'url' => route('games.index').'#catalog',
                ],
                [
                    'label' => 'Promo Terbaru',
                    'icon' => '🎁',
                    'url' => route('promo.index'),
                ],
            ];
        }

        $activePromos = Promo::query()
            ->with([
                'games',
                'vouchers',
            ])
            ->where(
                'is_public',
                true
            )
            ->currentlyActive()
            ->latest(
                'id'
            )
            ->limit(
                $activePromoLimit
            )
            ->get()
            ->map(
                fn (Promo $promo): array =>
                    $this->mapHomepagePromo(
                        $promo
                    )
            )
            ->values()
            ->all();

        $latestNews = Blog::query()
            ->with([
                'category',
                'author',
            ])
            ->published()
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->latest('id')
            ->limit(
                $latestNewsLimit
            )
            ->get()
            ->map(
                fn (Blog $blog): array =>
                    $this->mapHomepageBlog(
                        $blog
                    )
            )
            ->values()
            ->all();

        $membershipPlans = MembershipPlan::query()
            ->active()
            ->orderByDesc(
                'is_featured'
            )
            ->orderBy(
                'sort_order'
            )
            ->orderBy(
                'id'
            )
            ->limit(
                $membershipPlanLimit
            )
            ->get()
            ->map(
                fn (MembershipPlan $plan): array =>
                    $this->mapHomepageMembershipPlan(
                        $plan
                    )
            )
            ->values()
            ->all();

        $homepageTestimonialLimit = (int) $settings->number(
            'homepage_testimonials_limit',
            6
        );

        $homepageTestimonialLimit = max(
            1,
            min(
                $homepageTestimonialLimit,
                12
            )
        );

        $customerTestimonials = CustomerTestimonial::query()
            ->with([
                'user',
                'game',
                'product',
                'transaction',
            ])
            ->visibleOnHomepage()
            ->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->latest('published_at')
            ->latest('id')
            ->limit($homepageTestimonialLimit)
            ->get()
            ->map(
                fn (CustomerTestimonial $testimonial): array =>
                    $this->mapHomepageTestimonial($testimonial)
            )
            ->values()
            ->all();

        return [
            'featuredGames' =>
                $featuredGames
                    ->map(
                        fn (Game $game): array =>
                            $this->mapCatalogGame(
                                $game
                            )
                    )
                    ->values()
                    ->all(),

            'shortcutCategories' =>
                $shortcutCategories,

            'activePromos' =>
                $activePromos,

            'latestNews' =>
                $latestNews,

            'membershipPlans' =>
                $membershipPlans,

            'customerTestimonials' =>
                $customerTestimonials,
        ];
    }

    /**
     * Menyiapkan data halaman katalog game.
     *
     * @return array<string, mixed>
     */
    public function getCatalogPageData(): array
    {
        $categories = $this
            ->categoryRepository
            ->getActiveForCatalog()
            ->map(
                fn (
                    Category $category
                ): array => [
                    'key' =>
                        $category
                            ->slug,

                    'label' =>
                        $category
                            ->name,

                    'icon' =>
                        $category
                            ->icon
                        ??
                        '🎮',
                ]
            )
            ->values()
            ->all();

        $games = $this
            ->gameRepository
            ->getActiveForCatalog()
            ->map(
                fn (
                    Game $game
                ): array =>
                    $this->mapCatalogGame(
                        $game
                    )
            )
            ->values()
            ->all();

        /**
         * Utamakan game featured.
         *
         * Jika jumlah featured kurang dari empat,
         * gunakan empat game pertama dari katalog.
         */
        $featuredGames = collect(
            $games
        )
            ->filter(
                fn (
                    array $game
                ): bool =>
                    $game[
                        'isFeatured'
                    ]
            )
            ->take(
                4
            )
            ->values()
            ->all();

        if (
            count(
                $featuredGames
            )
            <
            4
        ) {
            $featuredGames = collect(
                $games
            )
                ->take(
                    4
                )
                ->values()
                ->all();
        }

        return [
            'title' =>
                'Semua Game - IBAYSTORE',

            'categories' =>
                $categories,

            'games' =>
                $games,

            'featuredGames' =>
                $featuredGames,
        ];
    }

    /**
     * Menyiapkan data halaman detail game.
     *
     * Harga yang dikirim ke tampilan menyesuaikan customer:
     *
     * - guest         → harga regular
     * - user biasa    → harga regular
     * - member aktif  → harga member jika tersedia
     * - super admin   → harga regular karena hanya mode preview
     *
     * Halaman juga menerima data saldo wallet:
     *
     * - status login
     * - saldo tersedia
     * - hak penggunaan wallet
     * - mode preview super admin
     *
     * @return array<string, mixed>
     */
    public function getGameDetailPageData(
        Game $game
    ): array {
        abort_unless(
            $game
                ->is_active,
            404
        );

        $game = $this
            ->gameRepository
            ->loadPublicDetail(
                $game
            );

        abort_unless(
            $game
                ->category
                ?->is_active,
            404
        );

        /** @var User|null $user */
        $user = Auth::guard(
            'web'
        )
            ->user();

        $products = $game
            ->products
            ->map(
                function (
                    Product $product
                ) use (
                    $user
                ): ?array {
                    try {
                        $resolvedPrice = $this
                            ->productPricingService
                            ->resolveForUser(
                                product:
                                    $product,

                                user:
                                    $user,
                            );
                    } catch (
                        ValidationException
                    ) {
                        /**
                         * Produk tanpa harga aktif tidak ditampilkan.
                         */
                        return null;
                    }

                    /** @var ProductPrice $selectedPrice */
                    $selectedPrice =
                        $resolvedPrice[
                            'price'
                        ];

                    $regularPrice = $product
                        ->prices
                        ->firstWhere(
                            'price_type',
                            ProductPricingService::PRICE_TYPE_REGULAR
                        );

                    $selectedSellingPrice =
                        (float) $selectedPrice
                            ->selling_price;

                    $regularSellingPrice =
                        $regularPrice
                            ? (float) $regularPrice
                                ->selling_price
                            : $selectedSellingPrice;

                    $isMemberPrice =
                        (bool) $resolvedPrice[
                            'is_member_price'
                        ];

                    /**
                     * Jika memakai harga member, harga regular digunakan
                     * sebagai harga pembanding yang dicoret.
                     *
                     * Jika bukan harga member, gunakan original_price
                     * apabila tersedia.
                     */
                    $displayOriginalPrice =
                        $isMemberPrice
                            ? $regularSellingPrice
                            : (
                                $selectedPrice
                                    ->original_price
                                    ? (float) $selectedPrice
                                        ->original_price
                                    : null
                            );

                    return [
                        /**
                         * Primary key database untuk checkout.
                         */
                        'id' =>
                            $product
                                ->id,

                        /**
                         * SKU tetap tersedia untuk tampilan.
                         */
                        'sku' =>
                            $product
                                ->sku,

                        'name' =>
                            $product
                                ->name,

                        'description' =>
                            $product
                                ->description,

                        'price' =>
                            $selectedSellingPrice,

                        'regularPrice' =>
                            $regularSellingPrice,

                        'originalPrice' =>
                            $displayOriginalPrice,

                        'priceType' =>
                            $resolvedPrice[
                                'price_type'
                            ],

                        'isMemberPrice' =>
                            $isMemberPrice,

                        'memberSaving' =>
                            $isMemberPrice
                                ? max(
                                    $regularSellingPrice
                                    -
                                    $selectedSellingPrice,
                                    0
                                )
                                : 0,

                        'badge' =>
                            $product
                                ->badge,

                        'icon' =>
                            $product
                                ->icon
                            ??
                            '💎',
                    ];
                }
            )
            ->filter()
            ->values()
            ->all();

        return [
            'title' =>
                'Top Up '
                .$game
                    ->name
                .' - IBAYSTORE',

            /*
            |--------------------------------------------------------------------------
            | GAME INFORMATION
            |--------------------------------------------------------------------------
            */

            'game' => [
                'id' =>
                    $game
                        ->id,

                'slug' =>
                    $game
                        ->slug,

                'name' =>
                    $game
                        ->name,

                'shortName' =>
                    $game
                        ->short_name,

                'category' =>
                    $game
                        ->category
                        ->name,

                'publisher' =>
                    $game
                        ->publisher,

                'description' =>
                    $game
                        ->description,

                'icon' =>
                    $game
                        ->icon
                    ??
                    '🎮',

                'gradient' =>
                    $game
                        ->gradient
                    ??
                    'from-violet-600 via-indigo-800 to-slate-950',

                'accent' =>
                    $game
                        ->accent
                    ??
                    'violet',

                'requiresServer' =>
                    $game
                        ->requires_server,

                'idLabel' =>
                    $game
                        ->id_label,

                'idPlaceholder' =>
                    $game
                        ->id_placeholder,

                'serverLabel' =>
                    $game
                        ->server_label,

                'serverPlaceholder' =>
                    $game
                        ->server_placeholder,
            ],

            /*
            |--------------------------------------------------------------------------
            | PRODUCT INFORMATION
            |--------------------------------------------------------------------------
            */

            'products' =>
                $products,

            /*
            |--------------------------------------------------------------------------
            | EXTERNAL PAYMENT METHODS
            |--------------------------------------------------------------------------
            |
            | Metode pembayaran berikut berasal dari PostgreSQL.
            |
            | Wallet internal tidak dimasukkan ke payment_methods karena:
            |
            | - wallet hanya tersedia bagi akun login
            | - biaya admin wallet selalu Rp0
            | - wallet tidak memanggil Midtrans
            | - saldo dipotong langsung melalui WalletCheckoutService
            |
            */

            'payments' =>
                $this->getActivePayments(),

            /*
            |--------------------------------------------------------------------------
            | WALLET CHECKOUT INFORMATION
            |--------------------------------------------------------------------------
            */

            'wallet' =>
                $this->getWalletCheckoutData(
                    $user
                ),
        ];
    }

    /**
     * Mengubah model game menjadi array katalog.
     *
     * @return array<string, mixed>
     */
    private function mapCatalogGame(
        Game $game
    ): array {
        return [
            'slug' =>
                $game
                    ->slug,

            'url' =>
                route(
                    'games.show',
                    $game
                        ->slug
                ),

            'name' =>
                $game
                    ->name,

            'category' =>
                $game
                    ->category
                    ->name,

            'categoryKey' =>
                $game
                    ->category
                    ->slug,

            'description' =>
                $game
                    ->description,

            'icon' =>
                $game
                    ->icon
                ??
                '🎮',

            'gradient' =>
                $game
                    ->gradient
                ??
                'from-violet-600 to-indigo-950',

            'badge' =>
                $game
                    ->badge,

            'badgeClass' =>
                $game
                    ->badge_class
                ??
                'bg-violet-500/20 text-violet-200',

            'isFeatured' =>
                $game
                    ->is_featured,
        ];
    }

    /**
     * Mengubah promo menjadi array untuk homepage.
     *
     * @return array<string, mixed>
     */
    private function mapHomepagePromo(
        Promo $promo
    ): array {
        $primaryVoucher =
            $promo->primaryVoucher();

        return [
            'id' =>
                $promo->id,

            'title' =>
                $promo->title,

            'shortTitle' =>
                $promo->short_title
                ?: $promo->title,

            'slug' =>
                $promo->slug,

            'categoryLabel' =>
                $promo->category_label
                ?: 'Special Promo',

            'description' =>
                $promo->description,

            'icon' =>
                $promo->icon
                ?: '🎁',

            'gradient' =>
                $promo->banner_gradient
                ?: 'from-violet-600 via-indigo-800 to-slate-950',

            'badge' =>
                $promo->badge_text,

            'audience' =>
                $promo->audienceLabel(),

            'status' =>
                $promo->lifecycleLabel(),

            'statusClass' =>
                $promo->lifecycleClass(),

            'period' =>
                $promo->periodLabel(),

            'gameTarget' =>
                $promo->gameTargetLabel(),

            'url' =>
                $promo->destinationUrl(),

            'promoUrl' =>
                route('promo.index'),

            'voucher' =>
                $primaryVoucher
                    ? [
                        'code' =>
                            $primaryVoucher->code,

                        'name' =>
                            $primaryVoucher->name,

                        'discountLabel' =>
                            $primaryVoucher->discountLabel(),

                        'minPurchase' =>
                            (float) $primaryVoucher->min_purchase,

                        'minPurchaseLabel' =>
                            'Rp '.number_format(
                                (float) $primaryVoucher->min_purchase,
                                0,
                                ',',
                                '.'
                            ),
                    ]
                    : null,
        ];
    }

    /**
     * Mengubah blog menjadi array untuk homepage.
     *
     * @return array<string, mixed>
     */
    private function mapHomepageBlog(
        Blog $blog
    ): array {
        return [
            'id' =>
                $blog->id,

            'title' =>
                $blog->title,

            'slug' =>
                $blog->slug,

            'excerpt' =>
                $blog->shortExcerpt(150),

            'thumbnail' =>
                $blog->thumbnailOrFallback(),

            'url' =>
                $blog->publicUrl(),

            'type' =>
                $blog->typeLabel(),

            'category' =>
                $blog->category?->name
                ?: $blog->typeLabel(),

            'categoryIcon' =>
                $blog->category?->icon
                ?: '📰',

            'categoryClass' =>
                $blog->category?->color_class
                ?: 'border-violet-500/20 bg-violet-500/10 text-violet-300',

            'publishedDate' =>
                $blog->publishedDateLabel(),

            'readingTime' =>
                $blog->readingTimeLabel(),

            'views' =>
                (int) $blog->views_count,

            'author' =>
                $blog->author?->name
                ?: 'Admin',
        ];
    }

    /**
     * Mengubah membership plan menjadi array untuk homepage.
     *
     * @return array<string, mixed>
     */
    private function mapHomepageMembershipPlan(
        MembershipPlan $plan
    ): array {
        $benefits = $plan->benefits;

        if (! is_array($benefits)) {
            $benefits = [];
        }

        return [
            'id' =>
                $plan->id,

            'name' =>
                $plan->name,

            'slug' =>
                $plan->slug,

            'description' =>
                $plan->description,

            'price' =>
                (float) $plan->price,

            'priceLabel' =>
                $plan->priceLabel(),

            'durationDays' =>
                (int) $plan->duration_days,

            'durationLabel' =>
                $plan->durationLabel(),

            'badge' =>
                $plan->badge,

            'benefits' =>
                array_values(
                    $benefits
                ),

            'isFeatured' =>
                (bool) $plan->is_featured,

            'actionUrl' =>
                route('dashboard.membership'),
        ];
    }

    /**
     * Mengambil payment method gateway eksternal yang aktif.
     *
     * Wallet internal sengaja tidak dimasukkan pada hasil method ini.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getActivePayments(): array
    {
        return PaymentMethod::query()
            ->active()
            ->orderByDesc(
                'is_recommended'
            )
            ->orderBy(
                'sort_order'
            )
            ->orderBy(
                'name'
            )
            ->get()
            ->filter(
                fn (
                    PaymentMethod $paymentMethod
                ): bool =>
                    $paymentMethod
                        ->hasSupportedMidtransSnapChannel()
            )
            ->map(
                fn (
                    PaymentMethod $paymentMethod
                ): array => [
                    /**
                     * Primary key database untuk checkout gateway.
                     */
                    'id' =>
                        $paymentMethod
                            ->id,

                    'code' =>
                        $paymentMethod
                            ->code,

                    'name' =>
                        $paymentMethod
                            ->name,

                    'description' =>
                        $paymentMethod
                            ->description,

                    'icon' =>
                        $paymentMethod
                            ->icon
                        ??
                        '💳',

                    'feeType' =>
                        $paymentMethod
                            ->fee_type,

                    'feeAmount' =>
                        (float) $paymentMethod
                            ->fee_amount,

                    'badge' =>
                        $paymentMethod
                            ->is_recommended
                            ? 'Recommended'
                            : null,
                ]
            )
            ->values()
            ->all();
    }

    /**
     * Menyiapkan data wallet internal untuk halaman detail game.
     *
     * @return array<string, mixed>
     */
    private function getWalletCheckoutData(
        ?User $user
    ): array {
        /**
         * Guest belum mempunyai saldo wallet.
         */
        if (! $user) {
            return [
                'isAuthenticated' =>
                    false,

                'canUse' =>
                    false,

                'isSuperAdminPreview' =>
                    false,

                'isAdminAccount' =>
                    false,

                'balance' =>
                    0,

                'balanceLabel' =>
                    'Rp 0',

                'loginUrl' =>
                    route(
                        'login'
                    ),

                'walletUrl' =>
                    null,

                'message' =>
                    'Login terlebih dahulu untuk membayar menggunakan saldo wallet.',
            ];
        }

        $isSuperAdminPreview =
            $user->hasRole(
                'super_admin'
            );

        /**
         * Admin operasional tidak memakai wallet customer.
         */
        $isAdminAccount =
            $user->hasRole(
                'admin'
            );

        /**
         * Wallet hanya boleh digunakan oleh customer biasa atau member.
         *
         * Akun juga wajib aktif.
         */
        $canUseWallet =
            $user->isActive()
            &&
            $user->hasAnyRole([
                'user',
                'member',
            ])
            &&
            ! $isSuperAdminPreview
            &&
            ! $isAdminAccount;

        $balance =
            (float) $user
                ->wallet_balance;

        return [
            'isAuthenticated' =>
                true,

            'canUse' =>
                $canUseWallet,

            'isSuperAdminPreview' =>
                $isSuperAdminPreview,

            'isAdminAccount' =>
                $isAdminAccount,

            'balance' =>
                $balance,

            'balanceLabel' =>
                'Rp '
                .number_format(
                    $balance,
                    0,
                    ',',
                    '.'
                ),

            'loginUrl' =>
                route(
                    'login'
                ),

            'walletUrl' =>
                route(
                    'dashboard.wallet'
                ),

            'message' =>
                $this->walletMessage(
                    user:
                        $user,

                    canUseWallet:
                        $canUseWallet,

                    isSuperAdminPreview:
                        $isSuperAdminPreview,

                    isAdminAccount:
                        $isAdminAccount,
                ),
        ];
    }

    /**
     * Menentukan pesan wallet untuk tampilan detail game.
     */
    private function walletMessage(
        User $user,
        bool $canUseWallet,
        bool $isSuperAdminPreview,
        bool $isAdminAccount
    ): string {
        if ($isSuperAdminPreview) {
            return 'Pembayaran wallet dinonaktifkan dalam mode preview super admin.';
        }

        if ($isAdminAccount) {
            return 'Pembayaran wallet hanya tersedia untuk akun customer.';
        }

        if (! $user->isActive()) {
            return 'Akun sedang tidak aktif. Hubungi customer support untuk menggunakan wallet.';
        }

        if (! $canUseWallet) {
            return 'Akun belum dapat menggunakan pembayaran saldo wallet.';
        }

        return 'Bayar langsung menggunakan saldo akun tanpa membuka popup Midtrans.';
    }

    /**
     * Mengubah testimoni menjadi array untuk homepage.
     *
     * @return array<string, mixed>
     */
    private function mapHomepageTestimonial(
        CustomerTestimonial $testimonial
    ): array {
        return [
            'id' => $testimonial->id,
            'customerName' => $testimonial->displayName(),
            'rating' => (int) $testimonial->rating,
            'stars' => $testimonial->ratingStars(),
            'title' => $testimonial->title,
            'message' => $testimonial->shortMessage(220),
            'fullMessage' => $testimonial->message,
            'gameName' => $testimonial->game?->name ?: 'Game',
            'productName' => $testimonial->product?->name ?: 'Produk',
            'invoice' => $testimonial->transaction?->invoice_code,
            'isFeatured' => (bool) $testimonial->is_featured,
            'publishedAt' => $testimonial->published_at?->format('d M Y'),
        ];
    }
}
