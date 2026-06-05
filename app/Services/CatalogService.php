<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Game;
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
     * Menyiapkan data halaman katalog game.
     *
     * @return array{
     *     title: string,
     *     categories: array<int, array<string, mixed>>,
     *     games: array<int, array<string, mixed>>,
     *     featuredGames: array<int, array<string, mixed>>
     * }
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
                fn (Game $game): array => $this->mapCatalogGame($game)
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

        /**
         * Fallback apabila belum terdapat empat game unggulan.
         */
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
     * Menyiapkan data halaman detail game.
     *
     * @return array{
     *     title: string,
     *     game: array<string, mixed>,
     *     products: array<int, array<string, mixed>>,
     *     payments: array<int, array<string, mixed>>
     * }
     */
    public function getGameDetailPageData(Game $game): array
    {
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
                $price = $this->resolveRegularPrice($product->prices);

                if (! $price) {
                    return null;
                }

                return [
                    'id' => $product->sku,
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
             * Metode pembayaran masih berupa preview.
             *
             * Pada STEP 4 data ini dipindahkan ke tabel
             * payment_methods.
             */
            'payments' => $this->previewPayments(),
        ];
    }

    /**
     * Mengubah model Game menjadi array yang sudah kompatibel
     * dengan tampilan katalog lama.
     *
     * @return array<string, mixed>
     */
    private function mapCatalogGame(Game $game): array
    {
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
     * Memilih harga regular yang sedang berlaku.
     *
     * @param Collection<int, ProductPrice> $prices
     */
    private function resolveRegularPrice(Collection $prices): ?ProductPrice
    {
        return $prices
            ->firstWhere('price_type', 'regular')
            ?? $prices->first();
    }

    /**
     * Data pembayaran sementara agar UI detail game tetap berfungsi.
     *
     * @return array<int, array<string, mixed>>
     */
    private function previewPayments(): array
    {
        return [
            [
                'id' => 'qris',
                'name' => 'QRIS',
                'description' => 'Scan menggunakan aplikasi pembayaran favoritmu.',
                'fee' => 0,
                'icon' => '▦',
                'badge' => 'Recommended',
            ],
            [
                'id' => 'gopay',
                'name' => 'GoPay',
                'description' => 'Bayar langsung menggunakan saldo GoPay.',
                'fee' => 1000,
                'icon' => '📱',
                'badge' => null,
            ],
            [
                'id' => 'dana',
                'name' => 'DANA',
                'description' => 'Bayar menggunakan saldo DANA.',
                'fee' => 1000,
                'icon' => '💳',
                'badge' => null,
            ],
            [
                'id' => 'ovo',
                'name' => 'OVO',
                'description' => 'Bayar menggunakan saldo OVO.',
                'fee' => 1000,
                'icon' => '🟣',
                'badge' => null,
            ],
            [
                'id' => 'bca-va',
                'name' => 'BCA Virtual Account',
                'description' => 'Transfer melalui ATM atau mobile banking.',
                'fee' => 4000,
                'icon' => '🏦',
                'badge' => null,
            ],
            [
                'id' => 'bri-va',
                'name' => 'BRI Virtual Account',
                'description' => 'Transfer melalui ATM atau mobile banking.',
                'fee' => 4000,
                'icon' => '🏧',
                'badge' => null,
            ],
        ];
    }
}
