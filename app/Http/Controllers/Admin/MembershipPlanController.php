<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMembershipPlanRequest;
use App\Http\Requests\Admin\UpdateMembershipPlanRequest;
use App\Models\MembershipPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipPlanController extends Controller
{
    /**
     * Menampilkan daftar paket membership.
     *
     * Admin dapat:
     *
     * - mencari paket
     * - memfilter status aktif
     * - memfilter paket unggulan
     * - melihat jumlah order pada setiap paket
     * - membuka modal tambah dan edit
     */
    public function index(
        Request $request
    ): View {
        $membershipPlans = MembershipPlan::query()
            ->withCount([
                'orders',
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
                                    'name',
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
                                ->orWhere(
                                    'badge',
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
                    $status = $request
                        ->string(
                            'status'
                        )
                        ->toString();

                    if (
                        in_array(
                            $status,
                            [
                                'active',
                                'inactive',
                            ],
                            true
                        )
                    ) {
                        $query->where(
                            'is_active',
                            $status
                            ===
                            'active'
                        );
                    }
                }
            )
            ->when(
                $request->filled(
                    'featured'
                ),
                function (
                    Builder $query
                ) use (
                    $request
                ): void {
                    $featured = $request
                        ->string(
                            'featured'
                        )
                        ->toString();

                    if (
                        in_array(
                            $featured,
                            [
                                'yes',
                                'no',
                            ],
                            true
                        )
                    ) {
                        $query->where(
                            'is_featured',
                            $featured
                            ===
                            'yes'
                        );
                    }
                }
            )
            ->orderByDesc(
                'is_featured'
            )
            ->orderBy(
                'sort_order'
            )
            ->orderBy(
                'name'
            )
            ->paginate(
                12
            )
            ->withQueryString();

        /**
         * Statistik ringkas paket membership.
         */
        $stats = [
            'total' =>
                MembershipPlan::query()
                    ->count(),

            'active' =>
                MembershipPlan::query()
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'inactive' =>
                MembershipPlan::query()
                    ->where(
                        'is_active',
                        false
                    )
                    ->count(),

            'featured' =>
                MembershipPlan::query()
                    ->where(
                        'is_featured',
                        true
                    )
                    ->count(),

            'orders' =>
                MembershipPlan::query()
                    ->withCount(
                        'orders'
                    )
                    ->get()
                    ->sum(
                        'orders_count'
                    ),
        ];

        /**
         * Payload dipakai Alpine.js ketika admin membuka modal edit.
         *
         * Format dibuat aman agar form edit langsung terisi data lama,
         * bukan kosong seperti form tambah.
         */
        $membershipPlanData = $membershipPlans
            ->getCollection()
            ->mapWithKeys(
                function (
                    MembershipPlan $membershipPlan
                ): array {
                    return [
                        $membershipPlan->id => [
                            'id' =>
                                $membershipPlan->id,

                            'update_url' =>
                                route(
                                    'admin.membership-plans.update',
                                    $membershipPlan
                                ),

                            'delete_url' =>
                                route(
                                    'admin.membership-plans.destroy',
                                    $membershipPlan
                                ),

                            'toggle_url' =>
                                route(
                                    'admin.membership-plans.toggle',
                                    $membershipPlan
                                ),

                            'name' =>
                                $membershipPlan->name,

                            'slug' =>
                                $membershipPlan->slug,

                            'description' =>
                                $membershipPlan->description
                                ?? '',

                            'price' =>
                                (float) $membershipPlan
                                    ->price,

                            'duration_days' =>
                                (int) $membershipPlan
                                    ->duration_days,

                            'badge' =>
                                $membershipPlan->badge
                                ?? '',

                            /**
                             * Benefits disimpan sebagai JSON array.
                             *
                             * Form admin memakai textarea agar setiap
                             * benefit dapat ditulis satu baris.
                             */
                            'benefits_text' =>
                                collect(
                                    $membershipPlan->benefits
                                    ?? []
                                )
                                    ->filter()
                                    ->implode(
                                        PHP_EOL
                                    ),

                            'is_featured' =>
                                $membershipPlan->is_featured
                                    ? '1'
                                    : '0',

                            'is_active' =>
                                $membershipPlan->is_active
                                    ? '1'
                                    : '0',

                            'sort_order' =>
                                (int) $membershipPlan
                                    ->sort_order,

                            'orders_count' =>
                                (int) $membershipPlan
                                    ->orders_count,

                            'price_label' =>
                                $membershipPlan
                                    ->priceLabel(),

                            'duration_label' =>
                                $membershipPlan
                                    ->durationLabel(),
                        ],
                    ];
                }
            )
            ->all();

        return view(
            'pages.admin.membership-plans.index',
            [
                'title' =>
                    'Membership Plans - IBAYSTORE',

                'membershipPlans' =>
                    $membershipPlans,

                'membershipPlanData' =>
                    $membershipPlanData,

                'stats' =>
                    $stats,
            ]
        );
    }

    /**
     * Menyimpan paket membership baru.
     */
    public function store(
        StoreMembershipPlanRequest $request
    ): RedirectResponse {
        MembershipPlan::query()
            ->create(
                $request->validated()
            );

        return redirect()
            ->route(
                'admin.membership-plans.index'
            )
            ->with(
                'success',
                'Paket membership berhasil ditambahkan.'
            );
    }

    /**
     * Memperbarui paket membership.
     */
    public function update(
        UpdateMembershipPlanRequest $request,
        MembershipPlan $membershipPlan
    ): RedirectResponse {
        $membershipPlan->update(
            $request->validated()
        );

        return redirect()
            ->route(
                'admin.membership-plans.index'
            )
            ->with(
                'success',
                'Paket membership berhasil diperbarui.'
            );
    }

    /**
     * Mengaktifkan atau menonaktifkan paket membership.
     *
     * Paket nonaktif tidak akan muncul pada halaman pembelian
     * membership customer.
     */
    public function toggle(
        MembershipPlan $membershipPlan
    ): RedirectResponse {
        $membershipPlan->update([
            'is_active' =>
                ! $membershipPlan
                    ->is_active,
        ]);

        return back()->with(
            'success',
            'Status paket membership berhasil diperbarui.'
        );
    }

    /**
     * Menghapus paket membership.
     *
     * Paket tidak boleh dihapus jika sudah pernah digunakan
     * pada order membership agar histori transaksi tetap aman.
     */
    public function destroy(
        MembershipPlan $membershipPlan
    ): RedirectResponse {
        if (
            $membershipPlan
                ->orders()
                ->exists()
        ) {
            return back()->with(
                'error',
                'Paket membership tidak dapat dihapus karena sudah memiliki histori order. Nonaktifkan paket jika tidak ingin menampilkannya kepada customer.'
            );
        }

        $membershipPlan->delete();

        return back()->with(
            'success',
            'Paket membership berhasil dihapus.'
        );
    }
}
