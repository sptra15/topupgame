<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewMemberUpgradeRequest;
use App\Models\MemberUpgradeRequest;
use App\Services\MemberUpgradeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberUpgradeController extends Controller
{
    /**
     * Menampilkan seluruh pengajuan upgrade member.
     */
    public function index(
        Request $request
    ): View {
        $query = MemberUpgradeRequest::query()
            ->with([
                'user',
                'reviewer',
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

                    $query->whereHas(
                        'user',
                        function (
                            Builder $query
                        ) use (
                            $keyword
                        ): void {
                            $query
                                ->where(
                                    'name',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'email',
                                    'ilike',
                                    "%{$keyword}%"
                                );
                        }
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
                    $query->where(
                        'status',
                        $request
                            ->string(
                                'status'
                            )
                            ->toString()
                    );
                }
            );

        $memberUpgradeRequests = $query
            ->latest(
                'id'
            )
            ->paginate(
                15
            )
            ->withQueryString();

        $stats = [
            'total' =>
                MemberUpgradeRequest::query()
                    ->count(),

            'pending' =>
                MemberUpgradeRequest::query()
                    ->where(
                        'status',
                        MemberUpgradeRequest::STATUS_PENDING
                    )
                    ->count(),

            'approved' =>
                MemberUpgradeRequest::query()
                    ->where(
                        'status',
                        MemberUpgradeRequest::STATUS_APPROVED
                    )
                    ->count(),

            'rejected' =>
                MemberUpgradeRequest::query()
                    ->where(
                        'status',
                        MemberUpgradeRequest::STATUS_REJECTED
                    )
                    ->count(),
        ];

        $memberUpgradeData = $memberUpgradeRequests
            ->getCollection()
            ->mapWithKeys(
                function (
                    MemberUpgradeRequest $upgradeRequest
                ): array {
                    return [
                        $upgradeRequest->id => [
                            'id' =>
                                $upgradeRequest->id,

                            'review_url' =>
                                route(
                                    'admin.member-upgrades.review',
                                    $upgradeRequest
                                ),

                            'user_name' =>
                                $upgradeRequest->user?->name
                                ?? '-',

                            'user_email' =>
                                $upgradeRequest->user?->email
                                ?? '-',

                            'request_note' =>
                                $upgradeRequest->request_note
                                ?? '',

                            'status' =>
                                $upgradeRequest->status,

                            'created_at' =>
                                $upgradeRequest
                                    ->created_at
                                    ->format(
                                        'd M Y, H:i'
                                    ),
                        ],
                    ];
                }
            )
            ->all();

        return view(
            'pages.admin.member-upgrades.index',
            [
                'title' =>
                    'Member Upgrade Requests - IBAYSTORE',

                'memberUpgradeRequests' =>
                    $memberUpgradeRequests,

                'memberUpgradeData' =>
                    $memberUpgradeData,

                'stats' =>
                    $stats,
            ]
        );
    }

    /**
     * Memproses pengajuan upgrade member.
     */
    public function review(
        ReviewMemberUpgradeRequest $request,
        MemberUpgradeRequest $memberUpgradeRequest,
        MemberUpgradeService $memberUpgradeService
    ): RedirectResponse {
        $memberUpgradeService->review(
            memberUpgradeRequest:
                $memberUpgradeRequest,

            reviewer:
                $request->user(),

            payload:
                $request->validated(),
        );

        return back()->with(
            'success',
            'Pengajuan upgrade member berhasil diproses.'
        );
    }
}
