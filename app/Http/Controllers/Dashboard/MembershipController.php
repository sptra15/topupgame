<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreMembershipOrderRequest;
use App\Models\MembershipOrder;
use App\Models\MembershipPlan;
use App\Models\User;
use App\Services\MembershipMidtransService;
use App\Services\MembershipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipController extends Controller
{
    /**
     * Menampilkan paket membership dan histori pembelian.
     */
    public function index(
        Request $request
    ): View {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        $plans = MembershipPlan::query()
            ->active()
            ->orderByDesc(
                'is_featured'
            )
            ->orderBy(
                'sort_order'
            )
            ->orderBy(
                'id'
            )
            ->get();

        $orders = MembershipOrder::query()
            ->where(
                'user_id',
                $user->id
            )
            ->with(
                'plan'
            )
            ->latest(
                'id'
            )
            ->paginate(
                10
            )
            ->withQueryString();

        return view(
            'pages.dashboard.membership',
            [
                'title' =>
                    'Membership - IBAYSTORE',

                'user' =>
                    $user,

                'plans' =>
                    $plans,

                'orders' =>
                    $orders,
            ]
        );
    }

    /**
     * Membuat order membership.
     */
    public function store(
        StoreMembershipOrderRequest $request,
        MembershipService $membershipService
    ): RedirectResponse {
        /** @var User $user */
        $user = $request->user();

        $plan = MembershipPlan::query()
            ->active()
            ->findOrFail(
                $request->integer(
                    'membership_plan_id'
                )
            );

        $order = $membershipService
            ->createOrder(
                user:
                    $user,

                plan:
                    $plan,
            );

        return redirect()
            ->route(
                'dashboard.membership.orders.show',
                [
                    'membershipOrder' =>
                        $order,

                    'pay' =>
                        1,
                ]
            )
            ->with(
                'success',
                'Invoice membership berhasil dibuat. Selesaikan pembayaran melalui popup Midtrans.'
            );
    }

    /**
     * Menampilkan status invoice membership.
     */
    public function showOrder(
        Request $request,
        MembershipOrder $membershipOrder,
        MembershipMidtransService $midtransService
    ): View {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        abort_unless(
            (int) $membershipOrder->user_id
            ===
            (int) $user->id,
            404
        );

        $membershipOrder->load([
            'plan',
            'user',
        ]);

        $isLocallyExpired =
            $membershipOrder->isPending()
            &&
            $membershipOrder
                ->expires_at
                ?->isPast();

        $effectiveStatus =
            $isLocallyExpired
                ? MembershipOrder::STATUS_EXPIRED
                : $membershipOrder->status;

        $canPay =
            $membershipOrder->isPending()
            &&
            ! $isLocallyExpired
            &&
            filled(
                $membershipOrder->snap_token
            );

        return view(
            'pages.dashboard.membership-status',
            [
                'title' =>
                    'Status Membership - IBAYSTORE',

                'user' =>
                    $user,

                'order' =>
                    $membershipOrder,

                'effectiveStatus' =>
                    $effectiveStatus,

                'statusMeta' =>
                    $this->statusMeta(
                        $effectiveStatus
                    ),

                'canPay' =>
                    $canPay,

                'clientKey' =>
                    $midtransService
                        ->clientKey(),

                'snapScriptUrl' =>
                    $midtransService
                        ->snapScriptUrl(),
            ]
        );
    }

    /**
     * Metadata tampilan status.
     *
     * @return array<string, string>
     */
    private function statusMeta(
        string $status
    ): array {
        return match ($status) {
            MembershipOrder::STATUS_PAID => [
                'label' =>
                    'Membership Aktif',

                'description' =>
                    'Pembayaran diterima dan membership berhasil diaktifkan.',

                'icon' =>
                    '💎',

                'class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',
            ],

            MembershipOrder::STATUS_EXPIRED => [
                'label' =>
                    'Invoice Kedaluwarsa',

                'description' =>
                    'Batas waktu pembayaran membership telah berakhir.',

                'icon' =>
                    '⌛',

                'class' =>
                    'border-orange-500/20 bg-orange-500/10 text-orange-300',
            ],

            MembershipOrder::STATUS_CANCELLED => [
                'label' =>
                    'Pembayaran Dibatalkan',

                'description' =>
                    'Order membership telah dibatalkan.',

                'icon' =>
                    '🚫',

                'class' =>
                    'border-gray-500/20 bg-gray-500/10 text-gray-300',
            ],

            MembershipOrder::STATUS_FAILED => [
                'label' =>
                    'Pembayaran Gagal',

                'description' =>
                    'Pembayaran membership gagal diproses.',

                'icon' =>
                    '❌',

                'class' =>
                    'border-red-500/20 bg-red-500/10 text-red-300',
            ],

            MembershipOrder::STATUS_REFUNDED => [
                'label' =>
                    'Dana Dikembalikan',

                'description' =>
                    'Order ditandai refund dan memerlukan pemeriksaan administrator.',

                'icon' =>
                    '💸',

                'class' =>
                    'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
            ],

            default => [
                'label' =>
                    'Menunggu Pembayaran',

                'description' =>
                    'Selesaikan pembayaran melalui popup Midtrans sebelum invoice kedaluwarsa.',

                'icon' =>
                    '⏳',

                'class' =>
                    'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
            ],
        };
    }
}
