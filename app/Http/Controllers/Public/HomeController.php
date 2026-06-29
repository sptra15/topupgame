<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan homepage public dengan data database.
     */
    public function index(
        CatalogService $catalogService
    ): View {
        return view(
            'pages.public.home',
            array_merge(
                [
                    'title' => 'Home',
                ],
                $catalogService->getHomepageData()
            )
        );
    }
}
