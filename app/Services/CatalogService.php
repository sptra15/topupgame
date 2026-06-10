<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Game;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\GameRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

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
                fn (Category $category): array => [
                    'key' =>
                        $category->slug,

                    'label' =>
                        $category->name,

                    'icon' =>
                        $category->icon
                        ?? '🎮',
                ]
            )
            ->values()
            ->all();

        $games = $this
            ->gameRepository
            ->getActiveForCatalog()
            ->map(
                fn (Game $game): array =>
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
                fn (array $game): bool =>
                    $game['isFeatured']
            )
            ->take(
                4
            )
            ->values()
            ->all();

        if (
            count(
                $featuredGames
            ) < 4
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
     * Harga yang dikirim ke tampilan sudah menyesuaikan customer:
     *
     * - guest         → harga regular
     * - user biasa    → harga regular
     * - member aktif  → harga member jika tersedia
     * - super admin   → harga regular karena hanya mode preview
     *
     * @return array<string, mixed>
     */
    public function getGameDetailPageData(
        Game $game
    ): array {
        abort_unless(
            $game->is_active,
            404
        );

        $game = $this
            ->gameRepository
            ->loadPublicDetail(
                $game
            );

        abort_unless(
            $game->category?->is_active,
            404
        );

        /** @var \App\Models\User|null $user */
        $user = Auth::guard('web')->user();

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
                    $selectedPrice = $resolvedPrice[
                        'price'
                    ];

                    $regularPrice = $product
                        ->prices
                        ->firstWhere(
                            'price_type',
                            ProductPricingService::PRICE_TYPE_REGULAR
                        );

                    $selectedSellingPrice = (float) $selectedPrice
                        ->selling_price;

                    $regularSellingPrice = $regularPrice
                        ? (float) $regularPrice
                            ->selling_price
                        : $selectedSellingPrice;

                    $isMemberPrice = (bool) $resolvedPrice[
                        'is_member_price'
                    ];

                    /**
                     * Jika memakai harga member, harga regular digunakan
                     * sebagai harga pembanding yang dicoret.
                     *
                     * Jika bukan harga member, gunakan original_price
                     * apabila tersedia.
                     */
                    $displayOriginalPrice = $isMemberPrice
                        ? $regularSellingPrice
                        : (
                            $selectedPrice->original_price
                                ? (float) $selectedPrice
                                    ->original_price
                                : null
                        );

                    return [
                        /**
                         * Primary key database untuk checkout.
                         */
                        'id' =>
                            $product->id,

                        /**
                         * SKU tetap tersedia untuk tampilan.
                         */
                        'sku' =>
                            $product->sku,

                        'name' =>
                            $product->name,

                        'description' =>
                            $product->description,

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
                                    - $selectedSellingPrice,
                                    0
                                )
                                : 0,

                        'badge' =>
                            $product->badge,

                        'icon' =>
                            $product->icon
                            ?? '💎',
                    ];
                }
            )
            ->filter()
            ->values()
            ->all();

        return [
            'title' =>
                'Top Up '
                .$game->name
                .' - IBAYSTORE',

            'game' => [
                'id' =>
                    $game->id,

                'slug' =>
                    $game->slug,

                'name' =>
                    $game->name,

                'shortName' =>
                    $game->short_name,

                'category' =>
                    $game->category->name,

                'publisher' =>
                    $game->publisher,

                'description' =>
                    $game->description,

                'icon' =>
                    $game->icon
                    ?? '🎮',

                'gradient' =>
                    $game->gradient
                    ?? 'from-violet-600 via-indigo-800 to-slate-950',

                'accent' =>
                    $game->accent
                    ?? 'violet',

                'requiresServer' =>
                    $game->requires_server,

                'idLabel' =>
                    $game->id_label,

                'idPlaceholder' =>
                    $game->id_placeholder,

                'serverLabel' =>
                    $game->server_label,

                'serverPlaceholder' =>
                    $game->server_placeholder,
            ],

            'products' =>
                $products,

            /**
             * Metode pembayaran berasal dari PostgreSQL.
             */
            'payments' =>
                $this->getActivePayments(),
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
                $game->slug,

            'url' =>
                route(
                    'games.show',
                    $game->slug
                ),

            'name' =>
                $game->name,

            'category' =>
                $game->category->name,

            'categoryKey' =>
                $game->category->slug,

            'description' =>
                $game->description,

            'icon' =>
                $game->icon
                ?? '🎮',

            'gradient' =>
                $game->gradient
                ?? 'from-violet-600 to-indigo-950',

            'badge' =>
                $game->badge,

            'badgeClass' =>
                $game->badge_class
                ?? 'bg-violet-500/20 text-violet-200',

            'isFeatured' =>
                $game->is_featured,
        ];
    }

    /**
     * Mengambil payment method aktif.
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
            ->map(
                fn (
                    PaymentMethod $paymentMethod
                ): array => [
                    /**
                     * Primary key database untuk checkout.
                     */
                    'id' =>
                        $paymentMethod->id,

                    'code' =>
                        $paymentMethod->code,

                    'name' =>
                        $paymentMethod->name,

                    'description' =>
                        $paymentMethod->description,

                    'icon' =>
                        $paymentMethod->icon
                        ?? '💳',

                    'feeType' =>
                        $paymentMethod->fee_type,

                    'feeAmount' =>
                        (float) $paymentMethod
                            ->fee_amount,

                    'badge' =>
                        $paymentMethod->is_recommended
                            ? 'Recommended'
                            : null,
                ]
            )
            ->values()
            ->all();
    }
}
