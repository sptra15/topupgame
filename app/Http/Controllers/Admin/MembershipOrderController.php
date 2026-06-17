<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipOrderController extends Controller
{
    /**
     * Daftar status order membership yang didukung sistem.
     *
     * @var array<int, string>
     */
    private const AVAILABLE_STATUSES = [
        MembershipOrder::STATUS_PENDING,
        MembershipOrder::STATUS_PAID,
        MembershipOrder::STATUS_EXPIRED,
        MembershipOrder::STATUS_CANCELLED,
        MembershipOrder::STATUS_FAILED,
        MembershipOrder::STATUS_REFUNDED,
    ];

    /**
     * Menampilkan seluruh order membership.
     *
     * Halaman ini dipakai admin untuk memantau:
     *
     * - invoice membership
     * - customer pembeli
     * - paket membership
     * - nominal pembayaran
     * - status pembayaran
     * - payment type Midtrans
     * - tanggal pembayaran
     * - tanggal aktivasi membership
     * - masa berlaku membership hasil pembelian
     */
    public function index(
        Request $request
    ): View {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            'status' => [
                'nullable',
                'string',
                Rule::in(
                    self::AVAILABLE_STATUSES
                ),
            ],

            'payment_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'date_from' => [
                'nullable',
                'date',
            ],

            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        $keyword = trim(
            (string) (
                $validated['search']
                ?? ''
            )
        );

        $selectedStatus = trim(
            (string) (
                $validated['status']
                ?? ''
            )
        );

        $selectedPaymentType = trim(
            (string) (
                $validated['payment_type']
                ?? ''
            )
        );

        $dateFrom = $validated[
            'date_from'
        ]
            ?? null;

        $dateTo = $validated[
            'date_to'
        ]
            ?? null;

        /**
         * Query daftar order.
         *
         * Relasi user dan plan dimuat sejak awal agar tidak muncul
         * N+1 query ketika tabel ditampilkan.
         */
        $membershipOrderQuery = MembershipOrder::query()
            ->with([
                'user',
                'plan',
            ]);

        /**
         * Pencarian invoice, customer, paket, atau data Midtrans.
         *
         * PostgreSQL menggunakan ILIKE agar pencarian tidak
         * sensitif terhadap huruf besar dan kecil.
         */
        if (
            $keyword
            !==
            ''
        ) {
            $membershipOrderQuery->where(
                function (
                    Builder $query
                ) use (
                    $keyword
                ): void {
                    $query
                        ->where(
                            'invoice_code',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'midtrans_transaction_id',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'payment_type',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhereHas(
                            'user',
                            function (
                                Builder $userQuery
                            ) use (
                                $keyword
                            ): void {
                                $userQuery
                                    ->where(
                                        'name',
                                        'ilike',
                                        '%'
                                        .$keyword
                                        .'%'
                                    )
                                    ->orWhere(
                                        'email',
                                        'ilike',
                                        '%'
                                        .$keyword
                                        .'%'
                                    );
                            }
                        )
                        ->orWhereHas(
                            'plan',
                            function (
                                Builder $planQuery
                            ) use (
                                $keyword
                            ): void {
                                $planQuery
                                    ->where(
                                        'name',
                                        'ilike',
                                        '%'
                                        .$keyword
                                        .'%'
                                    )
                                    ->orWhere(
                                        'slug',
                                        'ilike',
                                        '%'
                                        .$keyword
                                        .'%'
                                    );
                            }
                        );
                }
            );
        }

        /**
         * Filter status pembayaran.
         */
        if (
            $selectedStatus
            !==
            ''
        ) {
            $membershipOrderQuery->where(
                'status',
                $selectedStatus
            );
        }

        /**
         * Filter metode pembayaran Midtrans.
         */
        if (
            $selectedPaymentType
            !==
            ''
        ) {
            $membershipOrderQuery->where(
                'payment_type',
                $selectedPaymentType
            );
        }

        /**
         * Filter rentang tanggal pembuatan invoice.
         */
        if ($dateFrom) {
            $membershipOrderQuery->whereDate(
                'created_at',
                '>=',
                $dateFrom
            );
        }

        if ($dateTo) {
            $membershipOrderQuery->whereDate(
                'created_at',
                '<=',
                $dateTo
            );
        }

        /**
         * Pagination order membership.
         */
        $membershipOrders = $membershipOrderQuery
            ->latest(
                'id'
            )
            ->paginate(
                15
            )
            ->withQueryString();

        /**
         * Payload Alpine.js untuk modal detail.
         *
         * Snap Token tidak dikirim ke halaman admin karena tidak
         * diperlukan untuk monitoring dan sebaiknya tidak diekspos.
         */
        $membershipOrderData = $membershipOrders
            ->getCollection()
            ->mapWithKeys(
                function (
                    MembershipOrder $membershipOrder
                ): array {
                    $displayStatus =
                        $this->resolveDisplayStatus(
                            $membershipOrder
                        );

                    return [
                        $membershipOrder->id => [
                            'id' =>
                                $membershipOrder->id,

                            'invoice_code' =>
                                $membershipOrder->invoice_code,

                            'status' =>
                                $membershipOrder->status,

                            'display_status' =>
                                $displayStatus,

                            'status_label' =>
                                $this->statusLabel(
                                    $displayStatus
                                ),

                            'status_class' =>
                                $this->statusClass(
                                    $displayStatus
                                ),

                            'amount' =>
                                (float) $membershipOrder
                                    ->amount,

                            'amount_label' =>
                                $membershipOrder
                                    ->amountLabel(),

                            'payment_type' =>
                                $membershipOrder->payment_type
                                ?: '-',

                            'midtrans_transaction_id' =>
                                $membershipOrder
                                    ->midtrans_transaction_id
                                ?: '-',

                            'payment_url' =>
                                $membershipOrder->payment_url
                                ?: null,

                            'customer' => [
                                'id' =>
                                    $membershipOrder
                                        ->user
                                        ?->id,

                                'name' =>
                                    $membershipOrder
                                        ->user
                                        ?->name
                                    ?? 'Customer tidak ditemukan',

                                'email' =>
                                    $membershipOrder
                                        ->user
                                        ?->email
                                    ?? '-',

                                'membership_status' =>
                                    $membershipOrder
                                        ->user
                                        ?->membership_status
                                    ?? '-',

                                'member_expires_at' =>
                                    $this->formatDateTime(
                                        $membershipOrder
                                            ->user
                                            ?->member_expires_at
                                    ),
                            ],

                            'plan' => [
                                'id' =>
                                    $membershipOrder
                                        ->plan
                                        ?->id,

                                'name' =>
                                    $membershipOrder
                                        ->plan
                                        ?->name
                                    ?? 'Paket tidak ditemukan',

                                'slug' =>
                                    $membershipOrder
                                        ->plan
                                        ?->slug
                                    ?? '-',

                                'duration_days' =>
                                    $membershipOrder
                                        ->plan
                                        ?->duration_days
                                    ?? 0,

                                'duration_label' =>
                                    $membershipOrder
                                        ->plan
                                        ?->durationLabel()
                                    ?? '-',
                            ],

                            'created_at' =>
                                $this->formatDateTime(
                                    $membershipOrder
                                        ->created_at
                                ),

                            'updated_at' =>
                                $this->formatDateTime(
                                    $membershipOrder
                                        ->updated_at
                                ),

                            'expires_at' =>
                                $this->formatDateTime(
                                    $membershipOrder
                                        ->expires_at
                                ),

                            'paid_at' =>
                                $this->formatDateTime(
                                    $membershipOrder
                                        ->paid_at
                                ),

                            'activated_at' =>
                                $this->formatDateTime(
                                    $membershipOrder
                                        ->activated_at
                                ),

                            'membership_expires_at' =>
                                $this->formatDateTime(
                                    $membershipOrder
                                        ->membership_expires_at
                                ),
                        ],
                    ];
                }
            )
            ->all();

        /**
         * Statistik global.
         *
         * Statistik tidak mengikuti filter tabel agar admin selalu
         * melihat kondisi keseluruhan order membership.
         */
        $stats = [
            'total' =>
                MembershipOrder::query()
                    ->count(),

            'pending' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_PENDING
                    )
                    ->count(),

            'paid' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_PAID
                    )
                    ->count(),

            'failed' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_FAILED
                    )
                    ->count(),

            'expired' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_EXPIRED
                    )
                    ->count(),

            'cancelled' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_CANCELLED
                    )
                    ->count(),

            'refunded' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_REFUNDED
                    )
                    ->count(),

            /**
             * Pendapatan membership hanya dihitung dari order paid.
             */
            'revenue' =>
                (float) MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_PAID
                    )
                    ->sum(
                        'amount'
                    ),

            /**
             * Jumlah order yang menghasilkan membership aktif.
             */
            'active_membership_orders' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_PAID
                    )
                    ->whereNotNull(
                        'membership_expires_at'
                    )
                    ->where(
                        'membership_expires_at',
                        '>=',
                        now()
                    )
                    ->count(),
        ];

        /**
         * Daftar payment type unik untuk dropdown filter.
         *
         * Contoh:
         *
         * - bank_transfer
         * - credit_card
         * - qris
         * - gopay
         */
        $paymentTypes = MembershipOrder::query()
            ->whereNotNull(
                'payment_type'
            )
            ->where(
                'payment_type',
                '!=',
                ''
            )
            ->distinct()
            ->orderBy(
                'payment_type'
            )
            ->pluck(
                'payment_type'
            );

        return view(
            'pages.admin.membership-orders.index',
            [
                'title' =>
                    'Membership Orders - IBAYSTORE',

                'membershipOrders' =>
                    $membershipOrders,

                'membershipOrderData' =>
                    $membershipOrderData,

                'stats' =>
                    $stats,

                'paymentTypes' =>
                    $paymentTypes,

                'availableStatuses' =>
                    self::AVAILABLE_STATUSES,

                'selectedStatus' =>
                    $selectedStatus,

                'selectedPaymentType' =>
                    $selectedPaymentType,

                'keyword' =>
                    $keyword,

                'dateFrom' =>
                    $dateFrom,

                'dateTo' =>
                    $dateTo,
            ]
        );
    }

    /**
     * Menentukan status yang ditampilkan pada UI.
     *
     * Order pending yang sudah melewati expires_at ditampilkan sebagai
     * expired walaupun scheduler belum sempat memperbarui database.
     */
    private function resolveDisplayStatus(
        MembershipOrder $membershipOrder
    ): string {
        if (
            $membershipOrder->status
            ===
            MembershipOrder::STATUS_PENDING
            &&
            $membershipOrder
                ->expires_at
                ?->isPast()
        ) {
            return MembershipOrder::STATUS_EXPIRED;
        }

        return $membershipOrder
            ->status;
    }

    /**
     * Label status untuk modal detail.
     */
    private function statusLabel(
        string $status
    ): string {
        return match ($status) {
            MembershipOrder::STATUS_PAID =>
                'Pembayaran Berhasil',

            MembershipOrder::STATUS_EXPIRED =>
                'Invoice Kedaluwarsa',

            MembershipOrder::STATUS_CANCELLED =>
                'Pembayaran Dibatalkan',

            MembershipOrder::STATUS_FAILED =>
                'Pembayaran Gagal',

            MembershipOrder::STATUS_REFUNDED =>
                'Dana Dikembalikan',

            default =>
                'Menunggu Pembayaran',
        };
    }

    /**
     * Class status untuk badge Tailwind.
     */
    private function statusClass(
        string $status
    ): string {
        return match ($status) {
            MembershipOrder::STATUS_PAID =>
                'border-green-500/20 bg-green-500/10 text-green-300',

            MembershipOrder::STATUS_EXPIRED =>
                'border-orange-500/20 bg-orange-500/10 text-orange-300',

            MembershipOrder::STATUS_CANCELLED =>
                'border-gray-500/20 bg-gray-500/10 text-gray-300',

            MembershipOrder::STATUS_FAILED =>
                'border-red-500/20 bg-red-500/10 text-red-300',

            MembershipOrder::STATUS_REFUNDED =>
                'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

            default =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }

    /**
     * Format tanggal untuk payload modal.
     */
    private function formatDateTime(
        mixed $dateTime
    ): string {
        if (! $dateTime) {
            return '-';
        }

        return $dateTime->format(
            'd M Y, H:i'
        );
    }
}
