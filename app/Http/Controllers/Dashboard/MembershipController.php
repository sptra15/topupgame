<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreMemberUpgradeRequest;
use App\Models\MemberUpgradeRequest;
use App\Services\MemberUpgradeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipController extends Controller
{
    /**
     * Menampilkan status dan histori membership user.
     */
    public function index(
        Request $request
    ): View {
        $user = $request->user();

        $pendingRequest = MemberUpgradeRequest::query()
            ->where(
                'user_id',
                $user->id
            )
            ->pending()
            ->latest(
                'id'
            )
            ->first();

        $history = MemberUpgradeRequest::query()
            ->with([
                'reviewer',
            ])
            ->where(
                'user_id',
                $user->id
            )
            ->latest(
                'id'
            )
            ->paginate(
                10
            );

        return view(
            'pages.dashboard.membership',
            [
                'title' =>
                    'Membership - IBAYSTORE',

                'user' =>
                    $user,

                'pendingRequest' =>
                    $pendingRequest,

                'history' =>
                    $history,
            ]
        );
    }

    /**
     * Mengirim pengajuan upgrade member.
     */
    public function store(
        StoreMemberUpgradeRequest $request,
        MemberUpgradeService $memberUpgradeService
    ): RedirectResponse {
        $memberUpgradeService->submit(
            user:
                $request->user(),

            payload:
                $request->validated(),
        );

        return back()->with(
            'success',
            'Pengajuan upgrade member berhasil dikirim. Silakan tunggu review admin.'
        );
    }

    /**
     * Membatalkan pengajuan pending.
     */
    public function cancel(
        Request $request,
        MemberUpgradeRequest $memberUpgradeRequest,
        MemberUpgradeService $memberUpgradeService
    ): RedirectResponse {
        $memberUpgradeService->cancel(
            memberUpgradeRequest:
                $memberUpgradeRequest,

            user:
                $request->user(),
        );

        return back()->with(
            'success',
            'Pengajuan upgrade member berhasil dibatalkan.'
        );
    }
}
