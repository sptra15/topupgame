<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVoucherRequest;
use App\Http\Requests\Admin\UpdateVoucherRequest;
use App\Models\Voucher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoucherController extends Controller
{
    /**
     * Menampilkan daftar voucher.
     */
    public function index(
        Request $request
    ): View {
        $query = Voucher::query()
            ->withCount([
                'redemptions',
            ])
            ->when(
                $request->filled('search'),
                function (Builder $query) use ($request): void {
                    $keyword = trim(
                        $request
                            ->string('search')
                            ->toString()
                    );

                    $query->where(
                        function (Builder $query) use ($keyword): void {
                            $query
                                ->where(
                                    'code',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'name',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'description',
                                    'ilike',
                                    "%{$keyword}%"
                                );
                        }
                    );
                }
            )
            ->when(
                $request->filled('audience'),
                function (Builder $query) use ($request): void {
                    $query->where(
                        'audience',
                        $request
                            ->string('audience')
                            ->toString()
                    );
                }
            )
            ->when(
                $request->filled('status'),
                function (Builder $query) use ($request): void {
                    $query->where(
                        'is_active',
                        $request
                            ->string('status')
                            ->toString()
                            === 'active'
                    );
                }
            );

        $vouchers = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Voucher::query()
                ->count(),

            'active' => Voucher::query()
                ->where(
                    'is_active',
                    true
                )
                ->count(),

            'guest' => Voucher::query()
                ->where(
                    'audience',
                    Voucher::AUDIENCE_GUEST
                )
                ->count(),

            'user' => Voucher::query()
                ->where(
                    'audience',
                    Voucher::AUDIENCE_USER
                )
                ->count(),

            'redemptions' => Voucher::query()
                ->sum(
                    'used_count'
                ),
        ];

        /**
         * Data modal Alpine.js.
         */
        $voucherData = $vouchers
            ->getCollection()
            ->mapWithKeys(
                function (Voucher $voucher): array {
                    $redemptions = $voucher
                        ->redemptions()
                        ->with([
                            'user',
                            'transaction',
                        ])
                        ->latest(
                            'redeemed_at'
                        )
                        ->take(30)
                        ->get()
                        ->map(
                            function ($redemption): array {
                                return [
                                    'id' =>
                                        $redemption->id,

                                    'identity_type' =>
                                        $redemption->identity_type,

                                    'identity_label' =>
                                        $redemption->identity_type
                                            === 'user'
                                                ? (
                                                    $redemption
                                                        ->user
                                                        ?->email
                                                    ?? 'User dihapus'
                                                )
                                                : (
                                                    $redemption
                                                        ->guest_email
                                                    ?? '-'
                                                ),

                                    'invoice_code' =>
                                        $redemption
                                            ->transaction
                                            ?->invoice_code
                                        ?? '-',

                                    'discount_amount' =>
                                        (float) $redemption
                                            ->discount_amount,

                                    'redeemed_at' =>
                                        $redemption
                                            ->redeemed_at
                                            ->format(
                                                'd M Y, H:i'
                                            ),
                                ];
                            }
                        )
                        ->values()
                        ->all();

                    return [
                        $voucher->id => [
                            'id' =>
                                $voucher->id,

                            'update_url' =>
                                route(
                                    'admin.vouchers.update',
                                    $voucher
                                ),

                            'toggle_url' =>
                                route(
                                    'admin.vouchers.toggle',
                                    $voucher
                                ),

                            'delete_url' =>
                                route(
                                    'admin.vouchers.destroy',
                                    $voucher
                                ),

                            'code' =>
                                $voucher->code,

                            'name' =>
                                $voucher->name,

                            'description' =>
                                $voucher->description
                                ?? '',

                            'audience' =>
                                $voucher->audience,

                            'discount_type' =>
                                $voucher->discount_type,

                            'discount_value' =>
                                (float) $voucher
                                    ->discount_value,

                            'max_discount' =>
                                $voucher->max_discount
                                    !== null
                                        ? (float) $voucher
                                            ->max_discount
                                        : '',

                            'min_purchase' =>
                                (float) $voucher
                                    ->min_purchase,

                            'usage_limit' =>
                                $voucher->usage_limit
                                    ?? '',

                            'used_count' =>
                                $voucher->used_count,

                            'starts_at' =>
                                $voucher->starts_at
                                    ? $voucher
                                        ->starts_at
                                        ->format(
                                            'Y-m-d\TH:i'
                                        )
                                    : '',

                            'ends_at' =>
                                $voucher->ends_at
                                    ? $voucher
                                        ->ends_at
                                        ->format(
                                            'Y-m-d\TH:i'
                                        )
                                    : '',

                            'is_active' =>
                                $voucher->is_active
                                    ? '1'
                                    : '0',

                            'redemptions' =>
                                $redemptions,
                        ],
                    ];
                }
            )
            ->all();

        return view(
            'pages.admin.vouchers.index',
            [
                'title' =>
                    'Voucher Management - IBAYSTORE',

                'vouchers' =>
                    $vouchers,

                'stats' =>
                    $stats,

                'voucherData' =>
                    $voucherData,
            ]
        );
    }

    /**
     * Menyimpan voucher baru.
     */
    public function store(
        StoreVoucherRequest $request
    ): RedirectResponse {
        Voucher::query()->create(
            $request->validated()
        );

        return back()->with(
            'success',
            'Voucher berhasil ditambahkan.'
        );
    }

    /**
     * Memperbarui voucher.
     */
    public function update(
        UpdateVoucherRequest $request,
        Voucher $voucher
    ): RedirectResponse {
        $voucher->update(
            $request->validated()
        );

        return back()->with(
            'success',
            'Voucher berhasil diperbarui.'
        );
    }

    /**
     * Mengubah status aktif voucher.
     */
    public function toggle(
        Voucher $voucher
    ): RedirectResponse {
        $voucher->update([
            'is_active' =>
                ! $voucher->is_active,
        ]);

        return back()->with(
            'success',
            'Status voucher berhasil diperbarui.'
        );
    }

    /**
     * Menghapus voucher dengan soft delete.
     */
    public function destroy(
        Voucher $voucher
    ): RedirectResponse {
        $voucher->delete();

        return back()->with(
            'success',
            'Voucher berhasil dihapus.'
        );
    }
}
