<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\Voucher;
use App\Models\VoucherRedemption;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoMonitoringController extends Controller
{
    /**
     * Menampilkan monitoring promo untuk super admin.
     */
    public function index(
        Request $request
    ): View {
        $promos = Promo::query()
            ->with([
                'games',
                'vouchers',
            ])
            ->withCount([
                'vouchers',
            ])
            ->latest(
                'id'
            )
            ->paginate(
                15
            );

        $stats = [
            'total_promos' =>
                Promo::query()
                    ->count(),

            'active_promos' =>
                Promo::query()
                    ->currentlyActive()
                    ->count(),

            'linked_vouchers' =>
                Voucher::query()
                    ->whereNotNull(
                        'promo_id'
                    )
                    ->count(),

            'total_redemptions' =>
                VoucherRedemption::query()
                    ->count(),

            'discount_value' =>
                (float) VoucherRedemption::query()
                    ->sum(
                        'discount_amount'
                    ),
        ];

        return view(
            'pages.superadmin.promos.index',
            [
                'title' =>
                    'Promo Monitoring - IBAYSTORE',

                'promos' =>
                    $promos,

                'stats' =>
                    $stats,
            ]
        );
    }
}
