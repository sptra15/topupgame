<?php

namespace App\Repositories\Contracts;

use App\Models\Game;
use Illuminate\Support\Collection;

interface GameRepositoryInterface
{
    /**
     * Mengambil seluruh game aktif untuk halaman katalog publik.
     *
     * @return Collection<int, Game>
     */
    public function getActiveForCatalog(): Collection;

    /**
     * Mengambil detail game beserta relasi kategori,
     * produk, dan harga produk aktif.
     */
    public function loadPublicDetail(Game $game): Game;
}
