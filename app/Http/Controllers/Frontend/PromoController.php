<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    /**
     * Menampilkan promo publik.
     */
    public function index(
        Request $request
    ): View {
        $promos = Promo::query()
            ->with([
                'games',
                'vouchers',
            ])
            ->publiclyVisible()
            ->orderByRaw(
                'CASE
                    WHEN starts_at IS NULL THEN 0
                    WHEN starts_at <= CURRENT_TIMESTAMP THEN 0
                    ELSE 1
                END'
            )
            ->orderBy(
                'starts_at'
            )
            ->latest(
                'id'
            )
            ->get();

        return view(
            'pages.public.promo',
            [
                'title' =>
                    'Promo Top Up Game - IBAYSTORE',

                'promos' =>
                    $promos,
            ]
        );
    }
}
