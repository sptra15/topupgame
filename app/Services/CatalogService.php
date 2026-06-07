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

class CatalogService
{
    /**
     * Repository di-inject melalui service container.
     */
    public function __construct(
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly GameRepositoryInterface $gameRepository,
    ) {
    }

    /**
     * Menyiapkan halaman katalog game.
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
                    'key' => $category->slug,
                    'label' => $category->name,
                    'icon' => $category->icon ?? '🎮',
                ]
            )
            ->values()
            ->all();

        $games = $this
            ->gameRepository
            ->getActiveForCatalog()
            ->map(
                fn (Game $game): array => $this->mapCatalogGame(
                    $game
                )
            )
            ->values()
            ->all();

        $featuredGames = collect($games)
            ->filter(
                fn (array $game): bool => $game['isFeatured']
            )
            ->take(4)
            ->values()
            ->all();

        if (count($featuredGames) < 4) {
            $featuredGames = collect($games)
                ->take(4)
                ->values()
                ->all();
        }

        return [
            'title' => 'Semua Game - IBAYSTORE',
            'categories' => $categories,
            'games' => $games,
            'featuredGames' => $featuredGames,
        ];
    }

    /**
     * Menyiapkan halaman detail game.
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
            ->loadPublicDetail($game);

        abort_unless(
            $game->category?->is_active,
            404
        );

        $products = $game
            ->products
            ->map(function (Product $product): ?array {
                $price = $this->resolveRegularPrice(
                    $product->prices
                );

                if (! $price) {
                    return null;
                }

                return [
                    /**
                     * Primary key database untuk checkout.
                     */
                    'id' => $product->id,

                    /**
                     * SKU tetap disediakan untuk tampilan.
                     */
                    'sku' => $product->sku,

                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => (float) $price->selling_price,

                    'originalPrice' => $price->original_price
                        ? (float) $price->original_price
                        : null,

                    'badge' => $product->badge,
                    'icon' => $product->icon ?? '💎',
                ];
            })
            ->filter()
            ->values()
            ->all();

        return [
            'title' => 'Top Up '.$game->name.' - IBAYSTORE',

            'game' => [
                'id' => $game->id,
                'slug' => $game->slug,
                'name' => $game->name,
                'shortName' => $game->short_name,
                'category' => $game->category->name,
                'publisher' => $game->publisher,
                'description' => $game->description,
                'icon' => $game->icon ?? '🎮',

                'gradient' => $game->gradient
                    ?? 'from-violet-600 via-indigo-800 to-slate-950',

                'accent' => $game->accent ?? 'violet',
                'requiresServer' => $game->requires_server,
                'idLabel' => $game->id_label,
                'idPlaceholder' => $game->id_placeholder,
                'serverLabel' => $game->server_label,
                'serverPlaceholder' => $game->server_placeholder,
            ],

            'products' => $products,

            /**
             * Payment method berasal dari PostgreSQL.
             */
            'payments' => $this->getActivePayments(),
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
            'slug' => $game->slug,
            'name' => $game->name,
            'category' => $game->category->name,
            'categoryKey' => $game->category->slug,
            'description' => $game->description,
            'icon' => $game->icon ?? '🎮',

            'gradient' => $game->gradient
                ?? 'from-violet-600 to-indigo-950',

            'badge' => $game->badge,

            'badgeClass' => $game->badge_class
                ?? 'bg-violet-500/20 text-violet-200',

            'isFeatured' => $game->is_featured,
        ];
    }

    /**
     * Memilih harga regular aktif.
     *
     * @param Collection<int, ProductPrice> $prices
     */
    private function resolveRegularPrice(
        Collection $prices
    ): ?ProductPrice {
        return $prices
            ->firstWhere('price_type', 'regular')
            ?? $prices->first();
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
            ->orderByDesc('is_recommended')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(
                fn (PaymentMethod $paymentMethod): array => [
                    /**
                     * Primary key database untuk checkout.
                     */
                    'id' => $paymentMethod->id,

                    'code' => $paymentMethod->code,
                    'name' => $paymentMethod->name,
                    'description' => $paymentMethod->description,
                    'icon' => $paymentMethod->icon ?? '💳',

                    'feeType' => $paymentMethod->fee_type,

                    'feeAmount' => (float) $paymentMethod->fee_amount,

                    'badge' => $paymentMethod->is_recommended
                        ? 'Recommended'
                        : null,
                ]
            )
            ->values()
            ->all();
    }
}
