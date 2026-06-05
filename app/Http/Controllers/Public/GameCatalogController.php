<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Services\CatalogService;
use Illuminate\View\View;

class GameCatalogController extends Controller
{
    /**
     * Service katalog di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly CatalogService $catalogService,
    ) {
    }

    /**
     * Menampilkan seluruh game aktif.
     */
    public function index(): View
    {
        return view(
            'pages.public.games',
            $this->catalogService->getCatalogPageData()
        );
    }

    /**
     * Menampilkan detail game berdasarkan slug.
     */
    public function show(Game $game): View
    {
        return view(
            'pages.public.game-detail',
            $this->catalogService->getGameDetailPageData($game)
        );
    }
}
