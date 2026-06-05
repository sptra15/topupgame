<?php

namespace App\Repositories\Eloquent;

use App\Models\Game;
use App\Repositories\Contracts\GameRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class GameRepository implements GameRepositoryInterface
{
    /**
     * Mengambil seluruh game aktif untuk katalog publik.
     *
     * @return Collection<int, Game>
     */
    public function getActiveForCatalog(): Collection
    {
        return Game::query()
            ->active()
            ->whereHas(
                'category',
                fn (Builder $query): Builder => $query->active()
            )
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Mengambil detail game beserta produk dan harga aktif.
     */
    public function loadPublicDetail(Game $game): Game
    {
        return $game->load([
            'category',

            'products' => function (Builder $query): void {
                $query
                    ->active()
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->orderBy('name');
            },

            'products.prices' => function (Builder $query): void {
                $query
                    ->available()
                    ->orderByRaw(
                        "CASE WHEN price_type = 'regular' THEN 0 ELSE 1 END"
                    )
                    ->orderByDesc('starts_at')
                    ->orderByDesc('id');
            },
        ]);
    }
}
