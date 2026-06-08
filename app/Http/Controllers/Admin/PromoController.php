<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePromoRequest;
use App\Http\Requests\Admin\UpdatePromoRequest;
use App\Models\Game;
use App\Models\Promo;
use App\Models\Voucher;
use App\Services\PromoService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    /**
     * Menampilkan halaman pengelolaan promo.
     */
    public function index(
        Request $request
    ): View {
        $query = Promo::query()
            ->with([
                'games',
                'vouchers',
            ])
            ->when(
                $request->filled(
                    'search'
                ),
                function (
                    Builder $query
                ) use (
                    $request
                ): void {
                    $keyword = trim(
                        $request
                            ->string(
                                'search'
                            )
                            ->toString()
                    );

                    $query->where(
                        function (
                            Builder $query
                        ) use (
                            $keyword
                        ): void {
                            $query
                                ->where(
                                    'title',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'slug',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'description',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhereHas(
                                    'vouchers',
                                    function (
                                        Builder $query
                                    ) use (
                                        $keyword
                                    ): void {
                                        $query->where(
                                            'code',
                                            'ilike',
                                            "%{$keyword}%"
                                        );
                                    }
                                );
                        }
                    );
                }
            )
            ->when(
                $request->filled(
                    'audience'
                ),
                function (
                    Builder $query
                ) use (
                    $request
                ): void {
                    $query->where(
                        'audience',
                        $request
                            ->string(
                                'audience'
                            )
                            ->toString()
                    );
                }
            )
            ->when(
                $request->filled(
                    'status'
                ),
                function (
                    Builder $query
                ) use (
                    $request
                ): void {
                    $status = $request
                        ->string(
                            'status'
                        )
                        ->toString();

                    match ($status) {
                        'active' =>
                            $query
                                ->where(
                                    'is_active',
                                    true
                                )
                                ->where(
                                    function (
                                        Builder $query
                                    ): void {
                                        $query
                                            ->whereNull(
                                                'starts_at'
                                            )
                                            ->orWhere(
                                                'starts_at',
                                                '<=',
                                                now()
                                            );
                                    }
                                )
                                ->where(
                                    function (
                                        Builder $query
                                    ): void {
                                        $query
                                            ->whereNull(
                                                'ends_at'
                                            )
                                            ->orWhere(
                                                'ends_at',
                                                '>=',
                                                now()
                                            );
                                    }
                                ),

                        'scheduled' =>
                            $query
                                ->where(
                                    'is_active',
                                    true
                                )
                                ->where(
                                    'starts_at',
                                    '>',
                                    now()
                                ),

                        'expired' =>
                            $query
                                ->whereNotNull(
                                    'ends_at'
                                )
                                ->where(
                                    'ends_at',
                                    '<',
                                    now()
                                ),

                        'inactive' =>
                            $query->where(
                                'is_active',
                                false
                            ),

                        default =>
                            null,
                    };
                }
            );

        $promos = $query
            ->latest(
                'id'
            )
            ->paginate(
                12
            )
            ->withQueryString();

        $games = Game::query()
            ->orderBy(
                'name'
            )
            ->get([
                'id',
                'name',
                'slug',
            ]);

        $vouchers = Voucher::query()
            ->orderBy(
                'code'
            )
            ->get([
                'id',
                'promo_id',
                'code',
                'name',
                'audience',
                'is_active',
            ]);

        $stats = [
            'total' =>
                Promo::query()
                    ->count(),

            'active' =>
                Promo::query()
                    ->currentlyActive()
                    ->count(),

            'scheduled' =>
                Promo::query()
                    ->where(
                        'is_active',
                        true
                    )
                    ->where(
                        'starts_at',
                        '>',
                        now()
                    )
                    ->count(),

            'public' =>
                Promo::query()
                    ->where(
                        'is_public',
                        true
                    )
                    ->count(),

            'vouchers' =>
                Voucher::query()
                    ->whereNotNull(
                        'promo_id'
                    )
                    ->count(),
        ];

        $promoData = $promos
            ->getCollection()
            ->mapWithKeys(
                function (
                    Promo $promo
                ): array {
                    return [
                        $promo->id => [
                            'id' =>
                                $promo->id,

                            'update_url' =>
                                route(
                                    'admin.promos.update',
                                    $promo
                                ),

                            'title' =>
                                $promo->title,

                            'short_title' =>
                                $promo->short_title
                                ?? '',

                            'slug' =>
                                $promo->slug,

                            'category_label' =>
                                $promo->category_label
                                ?? '',

                            'description' =>
                                $promo->description,

                            'icon' =>
                                $promo->icon,

                            'banner_gradient' =>
                                $promo->banner_gradient,

                            'badge_text' =>
                                $promo->badge_text
                                ?? '',

                            'audience' =>
                                $promo->audience,

                            'terms_text' =>
                                collect(
                                    $promo->terms
                                    ?? []
                                )
                                    ->implode(
                                        PHP_EOL
                                    ),

                            'is_public' =>
                                $promo->is_public
                                    ? '1'
                                    : '0',

                            'is_active' =>
                                $promo->is_active
                                    ? '1'
                                    : '0',

                            'starts_at' =>
                                $promo->starts_at
                                    ? $promo
                                        ->starts_at
                                        ->format(
                                            'Y-m-d\TH:i'
                                        )
                                    : '',

                            'ends_at' =>
                                $promo->ends_at
                                    ? $promo
                                        ->ends_at
                                        ->format(
                                            'Y-m-d\TH:i'
                                        )
                                    : '',

                            'game_ids' =>
                                $promo
                                    ->games
                                    ->pluck(
                                        'id'
                                    )
                                    ->map(
                                        fn ($id): string =>
                                            (string) $id
                                    )
                                    ->values()
                                    ->all(),

                            'voucher_ids' =>
                                $promo
                                    ->vouchers
                                    ->pluck(
                                        'id'
                                    )
                                    ->map(
                                        fn ($id): string =>
                                            (string) $id
                                    )
                                    ->values()
                                    ->all(),
                        ],
                    ];
                }
            )
            ->all();

        return view(
            'pages.admin.promos.index',
            [
                'title' =>
                    'Promo Management - IBAYSTORE',

                'promos' =>
                    $promos,

                'games' =>
                    $games,

                'vouchers' =>
                    $vouchers,

                'promoData' =>
                    $promoData,

                'stats' =>
                    $stats,
            ]
        );
    }

    /**
     * Menyimpan promo baru.
     */
    public function store(
        StorePromoRequest $request,
        PromoService $promoService
    ): RedirectResponse {
        $promoService->create(
            $request->validated()
        );

        return back()->with(
            'success',
            'Campaign promo berhasil ditambahkan.'
        );
    }

    /**
     * Memperbarui promo.
     */
    public function update(
        UpdatePromoRequest $request,
        Promo $promo,
        PromoService $promoService
    ): RedirectResponse {
        $promoService->update(
            promo: $promo,
            payload: $request->validated(),
        );

        return back()->with(
            'success',
            'Campaign promo berhasil diperbarui.'
        );
    }

    /**
     * Toggle status promo.
     */
    public function toggle(
        Promo $promo
    ): RedirectResponse {
        $promo->update([
            'is_active' =>
                ! $promo->is_active,
        ]);

        return back()->with(
            'success',
            'Status campaign promo berhasil diperbarui.'
        );
    }

    /**
     * Menghapus promo menggunakan soft delete.
     *
     * Voucher tidak ikut dihapus.
     * promo_id voucher otomatis menjadi null.
     */
    public function destroy(
        Promo $promo
    ): RedirectResponse {
        $promo->delete();

        return back()->with(
            'success',
            'Campaign promo berhasil dihapus. Voucher terkait tetap tersimpan.'
        );
    }
}
