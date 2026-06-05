<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface CategoryRepositoryInterface
{
    /**
     * Mengambil kategori aktif untuk katalog publik.
     *
     * @return Collection<int, \App\Models\Category>
     */
    public function getActiveForCatalog(): Collection;
}
