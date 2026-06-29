<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\UpdateSuperAdminTransactionStatusRequest;
use App\Models\Game;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SuperAdminTransactionController extends Controller
{
    /**
     * Menampilkan halaman monitoring transaksi untuk Super Admin.
     */
    public function index(Request $request): View
    {
        $search = trim(
            $request->string('search')->toString()
        );

        $status = strtolower(
            trim(
                $request->string('status')->toString()
            )
        );

        $review = strtolower(
            trim(
                $request->string('review')->toString()
            )
        );

        $gameId = $request->integer('game_id');

        $paymentMethodId = $request->integer('payment_method_id');

        $dateFrom = trim(
            $request->string('date_from')->toString()
        );

        $dateTo = trim(
            $request->string('date_to')->toString()
        );

        $query =
            $this->buildFilteredTransactionQuery(
                request:
                    $request
            );

        $transactions = (clone $query)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view(
            'pages.superadmin.transactions.index',
            [
                'title' =>
                    'Transactions Monitoring - IBAYSTORE',

                'transactions' =>
                    $transactions,

                'transactionData' =>
                    $transactions
                        ->getCollection()
                        ->mapWithKeys(
                            fn (Transaction $transaction): array => [
                                $transaction->id =>
                                    $this->mapTransactionForView(
                                        transaction:
                                            $transaction
                                    ),
                            ]
                        )
                        ->all(),

                'stats' =>
                    $this->stats(
                        query:
                            $query
                    ),

                'games' =>
                    Game::query()
                        ->orderBy(
                            'name'
                        )
                        ->get([
                            'id',
                            'name',
                        ]),

                'paymentMethods' =>
                    PaymentMethod::query()
                        ->orderBy(
                            'sort_order'
                        )
                        ->orderBy(
                            'name'
                        )
                        ->get([
                            'id',
                            'name',
                            'code',
                            'provider',
                            'is_active',
                        ]),

                'statusOptions' =>
                    $this->statusOptions(),

                'reviewOptions' =>
                    $this->reviewOptions(),

                'filters' => [
                    'search' =>
                        $search,

                    'status' =>
                        $status,

                    'review' =>
                        $review,

                    'game_id' =>
                        $gameId,

                    'payment_method_id' =>
                        $paymentMethodId,

                    'date_from' =>
                        $dateFrom,

                    'date_to' =>
                        $dateTo,
                ],
            ]
        );
    }

    /**
     * Update status transaksi secara manual dari panel Super Admin.
     *
     * @throws Throwable
     */
    public function updateStatus(
        UpdateSuperAdminTransactionStatusRequest $request,
        Transaction $transaction
    ): RedirectResponse {
        $validated =
            $request->validated();

        $newStatus =
            $validated[
                'status'
            ];

        $oldStatus =
            $transaction->status;

        if ($newStatus === $oldStatus) {
            return back()
                ->with(
                    'error',
                    'Status transaksi tidak berubah.'
                );
        }

        DB::transaction(
            function () use (
                $request,
                $transaction,
                $oldStatus,
                $newStatus,
                $validated
            ): void {
                $transactionPayload = [
                    'status' =>
                        $newStatus,
                ];

                if (
                    in_array(
                        $newStatus,
                        [
                            Transaction::STATUS_PAID,
                            Transaction::STATUS_PROCESSING,
                            Transaction::STATUS_SUCCESS,
                        ],
                        true
                    )
                    &&
                    ! $transaction->paid_at
                ) {
                    $transactionPayload[
                        'paid_at'
                    ] =
                        now();
                }

                if (
                    $newStatus === Transaction::STATUS_SUCCESS
                    &&
                    ! $transaction->completed_at
                ) {
                    $transactionPayload[
                        'completed_at'
                    ] =
                        now();
                }

                $transaction->update(
                    $transactionPayload
                );

                $payment =
                    $transaction
                        ->payment()
                        ->first();

                if ($payment instanceof Payment) {
                    $paymentPayload = [
                        'status' =>
                            $this->resolvePaymentStatus(
                                transactionStatus:
                                    $newStatus
                            ),
                    ];

                    if (
                        in_array(
                            $newStatus,
                            [
                                Transaction::STATUS_PAID,
                                Transaction::STATUS_PROCESSING,
                                Transaction::STATUS_SUCCESS,
                            ],
                            true
                        )
                        &&
                        ! $payment->paid_at
                    ) {
                        $paymentPayload[
                            'paid_at'
                        ] =
                            now();
                    }

                    if (
                        $newStatus === Transaction::STATUS_EXPIRED
                        &&
                        ! $payment->expired_at
                    ) {
                        $paymentPayload[
                            'expired_at'
                        ] =
                            now();
                    }

                    $payment->update(
                        $paymentPayload
                    );
                }

                $transaction
                    ->logs()
                    ->create([
                        'event' =>
                            'superadmin_status_updated',

                        'from_status' =>
                            $oldStatus,

                        'to_status' =>
                            $newStatus,

                        'message' =>
                            $validated[
                                'message'
                            ],

                        'context_json' => [
                            'source' =>
                                'superadmin_panel',

                            'updated_by' => [
                                'id' =>
                                    $request
                                        ->user()
                                        ?->id,

                                'name' =>
                                    $request
                                        ->user()
                                        ?->name,

                                'email' =>
                                    $request
                                        ->user()
                                        ?->email,
                            ],

                            'ip' =>
                                $request->ip(),

                            'user_agent' =>
                                Str::limit(
                                    (string) $request->userAgent(),
                                    255,
                                    ''
                                ),
                        ],
                    ]);
            }
        );

        return back()
            ->with(
                'success',
                'Status transaksi berhasil diperbarui.'
            );
    }

    /**
     * Sinkronisasi status transaksi ke Midtrans.
     */
    public function syncMidtrans(
        Transaction $transaction,
        MidtransService $midtransService
    ): RedirectResponse {
        try {
            $transaction =
                $midtransService
                    ->syncTransactionStatus(
                        transaction:
                            $transaction
                    );

            return back()
                ->with(
                    'success',
                    'Sinkronisasi Midtrans berhasil. Status transaksi saat ini: '
                    .strtoupper(
                        $transaction->status
                    )
                    .'.'
                );
        } catch (Throwable $exception) {
            return back()
                ->with(
                    'error',
                    'Sinkronisasi Midtrans gagal: '
                    .$exception->getMessage()
                );
        }
    }

    /**
     * Statistik transaksi berdasarkan filter aktif.
     *
     * @return array<string, mixed>
     */
    private function stats(Builder $query): array
    {
        $paidStatuses = [
            Transaction::STATUS_PAID,
            Transaction::STATUS_PROCESSING,
            Transaction::STATUS_SUCCESS,
        ];

        return [
            'total' =>
                (clone $query)
                    ->count(),

            'pending' =>
                (clone $query)
                    ->where(
                        'status',
                        Transaction::STATUS_PENDING
                    )
                    ->count(),

            'paid' =>
                (clone $query)
                    ->where(
                        'status',
                        Transaction::STATUS_PAID
                    )
                    ->count(),

            'processing' =>
                (clone $query)
                    ->where(
                        'status',
                        Transaction::STATUS_PROCESSING
                    )
                    ->count(),

            'success' =>
                (clone $query)
                    ->where(
                        'status',
                        Transaction::STATUS_SUCCESS
                    )
                    ->count(),

            'failed' =>
                (clone $query)
                    ->whereIn(
                        'status',
                        [
                            Transaction::STATUS_FAILED,
                            Transaction::STATUS_EXPIRED,
                            Transaction::STATUS_CANCELLED,
                        ]
                    )
                    ->count(),

            'refunded' =>
                (clone $query)
                    ->where(
                        'status',
                        Transaction::STATUS_REFUNDED
                    )
                    ->count(),

            /*
            |--------------------------------------------------------------------------
            | MANUAL REVIEW COUNT
            |--------------------------------------------------------------------------
            |
            | Jumlah global payment yang membutuhkan pengecekan manual.
            | Dipakai untuk badge tombol Manual Review pada halaman transaksi.
            |
            */

            'manual_review_count' =>
                Payment::query()
                    ->manualReviewRequired()
                    ->count(),

            'late_paid_after_expired_count' =>
                Payment::query()
                    ->manualReviewRequired()
                    ->whereRaw(
                        "payments.metadata_json #> '{midtrans,late_paid_after_expired}' IS NOT NULL"
                    )
                    ->count(),

            'gross_revenue' =>
                $this->rupiah(
                    amount:
                        (float) (clone $query)
                            ->whereIn(
                                'status',
                                $paidStatuses
                            )
                            ->sum(
                                'total_price'
                            )
                ),

            'success_revenue' =>
                $this->rupiah(
                    amount:
                        (float) (clone $query)
                            ->where(
                                'status',
                                Transaction::STATUS_SUCCESS
                            )
                            ->sum(
                                'total_price'
                            )
                ),

            'discount_total' =>
                $this->rupiah(
                    amount:
                        (float) (clone $query)
                            ->sum(
                                'discount_amount'
                            )
                ),

            'admin_fee_total' =>
                $this->rupiah(
                    amount:
                        (float) (clone $query)
                            ->sum(
                                'admin_fee'
                            )
                ),
        ];
    }

    /**
     * Mapping transaksi untuk Alpine modal detail.
     *
     * @return array<string, mixed>
     */
    private function mapTransactionForView(Transaction $transaction): array
    {
        $payment =
            $transaction->payment;

        $paymentMethod =
            $transaction->paymentMethod;

        $user =
            $transaction->user;

        $paymentMetadata =
            $payment instanceof Payment
                ? (
                    is_array(
                        $payment->metadata_json
                    )
                        ? $payment->metadata_json
                        : []
                )
                : [];

        $manualReviewRequired =
            $transaction->requiresManualReview();

        $manualReviewReason =
            $transaction->manualReviewReason();

        $manualReviewBadgeLabel =
            $transaction->manualReviewBadgeLabel();

        $manualReviewUrl =
            Route::has(
                'superadmin.transactions.manual-review.index'
            )
                ? route(
                    'superadmin.transactions.manual-review.index',
                    [
                        'search' =>
                            $transaction->invoice_code,
                    ]
                )
                : null;

        $invoiceUrl =
            Route::has(
                'superadmin.transactions.invoice'
            )
                ? route(
                    'superadmin.transactions.invoice',
                    $transaction
                )
                : null;
                

        $manualReviewResolvedData =
            data_get(
                $paymentMetadata,
                'midtrans.manual_review_resolved',
                []
            );

        if (! is_array($manualReviewResolvedData)) {
            $manualReviewResolvedData = [];
        }

        $latePaidAfterExpiredData =
            data_get(
                $paymentMetadata,
                'midtrans.late_paid_after_expired',
                []
            );

        if (! is_array($latePaidAfterExpiredData)) {
            $latePaidAfterExpiredData = [];
        }

        $manualReviewActive =
            data_get(
                $paymentMetadata,
                'midtrans.manual_review_required'
            )
            ===
            true;

        $manualReviewHistoryHasData =
            $manualReviewActive
            ||
            $manualReviewResolvedData !== []
            ||
            $latePaidAfterExpiredData !== [];

        return [
            'id' =>
                $transaction->id,

            'invoice_code' =>
                $transaction->invoice_code,

            /*
            |--------------------------------------------------------------------------
            | ALIAS INVOICE
            |--------------------------------------------------------------------------
            |
            | Beberapa view Alpine lama memakai "invoice", sebagian memakai
            | "invoice_code". Kita kirim dua-duanya agar aman.
            |
            */

            'invoice' =>
                $transaction->invoice_code,

            'status' =>
                $transaction->status,

            'status_label' =>
                $transaction->statusLabel(),

            'statusLabel' =>
                $transaction->statusLabel(),

            'status_class' =>
                $transaction->statusClass(),

            'statusClass' =>
                $transaction->statusClass(),

            'status_icon' =>
                $transaction->statusIcon(),

            'statusIcon' =>
                $transaction->statusIcon(),

            'status_update_url' =>
                route(
                    'superadmin.transactions.update-status',
                    $transaction
                ),

            'statusUpdateUrl' =>
                route(
                    'superadmin.transactions.update-status',
                    $transaction
                ),

            'midtrans_sync_url' =>
                route(
                    'superadmin.transactions.sync-midtrans',
                    $transaction
                ),

            'midtransSyncUrl' =>
                route(
                    'superadmin.transactions.sync-midtrans',
                    $transaction
                ),

            'invoice_url' =>
                $invoiceUrl,

            'invoiceUrl' =>
                $invoiceUrl,

            'audit_url' =>
                Route::has(
                    'superadmin.transactions.audit.show'
                )
                    ? route(
                        'superadmin.transactions.audit.show',
                        $transaction
                    )
                    : null,

            'auditUrl' =>
                Route::has(
                    'superadmin.transactions.audit.show'
                )
                    ? route(
                        'superadmin.transactions.audit.show',
                        $transaction
                    )
                    : null,

            'can_sync_midtrans' =>
                Str::lower(
                    (string) (
                        $paymentMethod?->provider
                        ??
                        ''
                    )
                )
                ===
                'midtrans',

            'canSyncMidtrans' =>
                Str::lower(
                    (string) (
                        $paymentMethod?->provider
                        ??
                        ''
                    )
                )
                ===
                'midtrans',

            /*
            |--------------------------------------------------------------------------
            | MANUAL REVIEW DATA
            |--------------------------------------------------------------------------
            */

            'manual_review_required' =>
                $manualReviewRequired,

            'manualReviewRequired' =>
                $manualReviewRequired,

            'manual_review_reason' =>
                $manualReviewReason,

            'manualReviewReason' =>
                $manualReviewReason,

            'manual_review_badge_label' =>
                $manualReviewBadgeLabel,

            'manualReviewBadgeLabel' =>
                $manualReviewBadgeLabel,

            'manual_review_url' =>
                $manualReviewUrl,

            'manualReviewUrl' =>
                $manualReviewUrl,

            'manual_review_history' => [
                'has_data' =>
                    $manualReviewHistoryHasData,

                'active' =>
                    $manualReviewActive,

                'reason' =>
                    data_get(
                        $paymentMetadata,
                        'midtrans.manual_review_reason',
                        $manualReviewReason
                        ?: 'Transaksi membutuhkan pengecekan manual.'
                    ),

                'badge_label' =>
                    $manualReviewBadgeLabel,

                'late_paid_after_expired' =>
                    $latePaidAfterExpiredData !== [],

                'late_paid_paid_at' =>
                    data_get(
                        $latePaidAfterExpiredData,
                        'paid_at',
                        '-'
                    ),

                'late_paid_expired_at' =>
                    data_get(
                        $latePaidAfterExpiredData,
                        'expired_at',
                        '-'
                    ),

                'late_paid_transaction_status' =>
                    data_get(
                        $latePaidAfterExpiredData,
                        'transaction_status',
                        '-'
                    ),

                'resolved' =>
                    $manualReviewResolvedData !== [],

                'resolution_action' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolution_action',
                        '-'
                    ),

                'resolution_label' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolution_label',
                        '-'
                    ),

                'admin_note' =>
                    data_get(
                        $manualReviewResolvedData,
                        'admin_note',
                        '-'
                    ),

                'resolved_by_user_id' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolved_by_user_id',
                        '-'
                    ),

                'resolved_at' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolved_at',
                        '-'
                    ),

                'old_payment_status' =>
                    data_get(
                        $manualReviewResolvedData,
                        'old_payment_status',
                        '-'
                    ),

                'new_payment_status' =>
                    data_get(
                        $manualReviewResolvedData,
                        'new_payment_status',
                        '-'
                    ),

                'old_transaction_status' =>
                    data_get(
                        $manualReviewResolvedData,
                        'old_transaction_status',
                        '-'
                    ),

                'new_transaction_status' =>
                    data_get(
                        $manualReviewResolvedData,
                        'new_transaction_status',
                        '-'
                    ),
            ],

            'manualReviewHistory' => [
                'hasData' =>
                    $manualReviewHistoryHasData,

                'active' =>
                    $manualReviewActive,

                'reason' =>
                    data_get(
                        $paymentMetadata,
                        'midtrans.manual_review_reason',
                        $manualReviewReason
                        ?: 'Transaksi membutuhkan pengecekan manual.'
                    ),

                'badgeLabel' =>
                    $manualReviewBadgeLabel,

                'latePaidAfterExpired' =>
                    $latePaidAfterExpiredData !== [],

                'latePaidPaidAt' =>
                    data_get(
                        $latePaidAfterExpiredData,
                        'paid_at',
                        '-'
                    ),

                'latePaidExpiredAt' =>
                    data_get(
                        $latePaidAfterExpiredData,
                        'expired_at',
                        '-'
                    ),

                'latePaidTransactionStatus' =>
                    data_get(
                        $latePaidAfterExpiredData,
                        'transaction_status',
                        '-'
                    ),

                'resolved' =>
                    $manualReviewResolvedData !== [],

                'resolutionAction' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolution_action',
                        '-'
                    ),

                'resolutionLabel' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolution_label',
                        '-'
                    ),

                'adminNote' =>
                    data_get(
                        $manualReviewResolvedData,
                        'admin_note',
                        '-'
                    ),

                'resolvedByUserId' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolved_by_user_id',
                        '-'
                    ),

                'resolvedAt' =>
                    data_get(
                        $manualReviewResolvedData,
                        'resolved_at',
                        '-'
                    ),

                'oldPaymentStatus' =>
                    data_get(
                        $manualReviewResolvedData,
                        'old_payment_status',
                        '-'
                    ),

                'newPaymentStatus' =>
                    data_get(
                        $manualReviewResolvedData,
                        'new_payment_status',
                        '-'
                    ),

                'oldTransactionStatus' =>
                    data_get(
                        $manualReviewResolvedData,
                        'old_transaction_status',
                        '-'
                    ),

                'newTransactionStatus' =>
                    data_get(
                        $manualReviewResolvedData,
                        'new_transaction_status',
                        '-'
                    ),
            ],

            'customer' => [
                'name' =>
                    $user?->name
                    ?: 'Guest',

                'email' =>
                    $transaction->customer_email,

                'role' =>
                    $user
                        ? (
                            $user
                                ->roles
                                ->pluck(
                                    'name'
                                )
                                ->first()
                            ?: 'user'
                        )
                        : 'guest',

                'is_guest' =>
                    ! $user,

                'isGuest' =>
                    ! $user,
            ],

            'game' => [
                'name' =>
                    $transaction->game?->name
                    ?: '-',

                'category' =>
                    $transaction->game?->category?->name
                    ?: '-',

                'icon' =>
                    $transaction->game?->icon
                    ?: '🎮',
            ],

            'product' => [
                'name' =>
                    $transaction->product?->name
                    ?: '-',

                'sku' =>
                    $transaction->product?->sku
                    ?: '-',
            ],

            'target' => [
                'player_id' =>
                    $transaction->player_id,

                'playerId' =>
                    $transaction->player_id,

                'server_id' =>
                    $transaction->server_id
                    ?: '-',

                'serverId' =>
                    $transaction->server_id
                    ?: '-',
            ],

            'payment' => [
                'method_name' =>
                    $transaction->paymentMethodLabel(),

                'methodName' =>
                    $transaction->paymentMethodLabel(),

                'method_code' =>
                    $transaction->payment_method_code
                    ?: '-',

                'methodCode' =>
                    $transaction->payment_method_code
                    ?: '-',

                'provider' =>
                    $payment?->provider
                    ?: (
                        $paymentMethod?->provider
                        ?: '-'
                    ),

                'provider_reference' =>
                    $payment?->provider_reference
                    ?: '-',

                'providerReference' =>
                    $payment?->provider_reference
                    ?: '-',

                'provider_transaction_id' =>
                    $payment?->provider_transaction_id
                    ?: '-',

                'providerTransactionId' =>
                    $payment?->provider_transaction_id
                    ?: '-',

                'payment_status' =>
                    $payment?->status
                    ?: '-',

                'paymentStatus' =>
                    $payment?->status
                    ?: '-',

                'payment_url' =>
                    $payment?->payment_url
                    ?: $transaction->payment_url,

                'paymentUrl' =>
                    $payment?->payment_url
                    ?: $transaction->payment_url,

                'requires_manual_review' =>
                    $payment instanceof Payment
                    &&
                    $payment->requiresManualReview(),

                'requiresManualReview' =>
                    $payment instanceof Payment
                    &&
                    $payment->requiresManualReview(),

                'manual_review_reason' =>
                    $payment instanceof Payment
                        ? $payment->manualReviewReason()
                        : null,

                'manualReviewReason' =>
                    $payment instanceof Payment
                        ? $payment->manualReviewReason()
                        : null,
            ],

            'amounts' => [
                'subtotal' =>
                    $this->rupiah(
                        amount:
                            (float) $transaction->subtotal
                    ),

                'admin_fee' =>
                    $this->rupiah(
                        amount:
                            (float) $transaction->admin_fee
                    ),

                'adminFee' =>
                    $this->rupiah(
                        amount:
                            (float) $transaction->admin_fee
                    ),

                'discount_amount' =>
                    $this->rupiah(
                        amount:
                            (float) $transaction->discount_amount
                    ),

                'discountAmount' =>
                    $this->rupiah(
                        amount:
                            (float) $transaction->discount_amount
                    ),

                'total_price' =>
                    $this->rupiah(
                        amount:
                            (float) $transaction->total_price
                    ),

                'totalPrice' =>
                    $this->rupiah(
                        amount:
                            (float) $transaction->total_price
                    ),
            ],

            'dates' => [
                'created_at' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->created_at
                    ),

                'createdAt' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->created_at
                    ),

                'expires_at' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->expires_at
                    ),

                'expiresAt' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->expires_at
                    ),

                'paid_at' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->paid_at
                    ),

                'paidAt' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->paid_at
                    ),

                'completed_at' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->completed_at
                    ),

                'completedAt' =>
                    $this->dateTimeLabel(
                        value:
                            $transaction->completed_at
                    ),
            ],

            'logs' =>
                $transaction
                    ->logs
                    ->map(
                        fn ($log): array => [
                            'id' =>
                                $log->id,

                            'event' =>
                                Str::headline(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $log->event
                                    )
                                ),

                            'raw_event' =>
                                $log->event,

                            'rawEvent' =>
                                $log->event,

                            'from_status' =>
                                $log->from_status
                                ?: '-',

                            'fromStatus' =>
                                $log->from_status
                                ?: '-',

                            'to_status' =>
                                $log->to_status,

                            'toStatus' =>
                                $log->to_status,

                            'message' =>
                                $log->message,

                            'created_at' =>
                                $this->dateTimeLabel(
                                    value:
                                        $log->created_at
                                ),

                            'createdAt' =>
                                $this->dateTimeLabel(
                                    value:
                                        $log->created_at
                                ),
                        ]
                    )
                    ->values()
                    ->all(),
        ];
    }

    /**
     * Status options untuk select.
     *
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return collect(
            Transaction::AVAILABLE_STATUSES
        )
            ->mapWithKeys(
                fn (string $status): array => [
                    $status =>
                        Str::headline(
                            $status
                        ),
                ]
            )
            ->all();
    }

    /**
     * Review options untuk filter transaksi.
     *
     * @return array<string, string>
     */
    private function reviewOptions(): array
    {
        return [
            '' =>
                'Semua Review',

            'normal' =>
                'Normal',

            'manual_review' =>
                'Manual Review',

            'late_paid_after_expired' =>
                'Late Paid After Expired',
        ];
    }

    /**
     * Menyesuaikan status transaksi dengan payment record.
     */
    private function resolvePaymentStatus(string $transactionStatus): string
    {
        return match ($transactionStatus) {
            Transaction::STATUS_PAID,
            Transaction::STATUS_PROCESSING,
            Transaction::STATUS_SUCCESS =>
                Payment::STATUS_PAID,

            Transaction::STATUS_FAILED =>
                Payment::STATUS_FAILED,

            Transaction::STATUS_EXPIRED =>
                Payment::STATUS_EXPIRED,

            Transaction::STATUS_CANCELLED =>
                Payment::STATUS_CANCELLED,

            Transaction::STATUS_REFUNDED =>
                Payment::STATUS_REFUNDED,

            default =>
                Payment::STATUS_PENDING,
        };
    }

    /**
     * Format rupiah.
     */
    private function rupiah(float $amount): string
    {
        return 'Rp '
            .number_format(
                $amount,
                0,
                ',',
                '.'
            );
    }

    /**
     * Format tanggal waktu.
     */
    private function dateTimeLabel(mixed $value): string
    {
        if ($value === null) {
            return '-';
        }

        return $value
            ->timezone(
                'Asia/Jakarta'
            )
            ->translatedFormat(
                'd F Y, H:i'
            )
            .' WIB';
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query =
            $this->buildFilteredTransactionQuery(
                request:
                    $request
            );

        $fileName =
            'transactions-export-'
            .now()
                ->timezone(
                    'Asia/Jakarta'
                )
                ->format(
                    'Ymd-His'
                )
            .'.csv';

        return response()
            ->streamDownload(
                function () use ($query): void {
                    $handle =
                        fopen(
                            'php://output',
                            'w'
                        );

                    if ($handle === false) {
                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | UTF-8 BOM
                    |--------------------------------------------------------------------------
                    |
                    | Agar CSV aman dibuka di Microsoft Excel Windows.
                    |
                    */

                    fwrite(
                        $handle,
                        "\xEF\xBB\xBF"
                    );

                    fputcsv(
                        $handle,
                        [
                            'Invoice',
                            'Status Transaksi',
                            'Status Payment',
                            'Customer',
                            'Email',
                            'Role',
                            'Game',
                            'Kategori Game',
                            'Produk',
                            'SKU',
                            'Player ID',
                            'Server ID',
                            'Metode Pembayaran',
                            'Provider',
                            'Provider Reference',
                            'Provider Transaction ID',
                            'Subtotal',
                            'Admin Fee',
                            'Diskon',
                            'Total',
                            'Manual Review',
                            'Manual Review Reason',
                            'Created At',
                            'Expires At',
                            'Paid At',
                            'Completed At',
                        ]
                    );

                    $query
                        ->latest(
                            'id'
                        )
                        ->chunkById(
                            250,
                            function ($transactions) use ($handle): void {
                                foreach ($transactions as $transaction) {
                                    /** @var Transaction $transaction */

                                    $payment =
                                        $transaction->payment;

                                    $paymentMethod =
                                        $transaction->paymentMethod;

                                    $user =
                                        $transaction->user;

                                    fputcsv(
                                        $handle,
                                        [
                                            $transaction->invoice_code,

                                            $transaction->statusLabel(),

                                            $payment?->status
                                                ? strtoupper(
                                                    $payment->status
                                                )
                                                : '-',

                                            $user?->name
                                                ?: 'Guest Customer',

                                            $transaction->customer_email
                                                ?: '-',

                                            $user
                                                ? (
                                                    $user
                                                        ->roles
                                                        ->pluck(
                                                            'name'
                                                        )
                                                        ->first()
                                                    ?: 'user'
                                                )
                                                : 'guest',

                                            $transaction->game?->name
                                                ?: '-',

                                            $transaction->game?->category?->name
                                                ?: '-',

                                            $transaction->product?->name
                                                ?: '-',

                                            $transaction->product?->sku
                                                ?: '-',

                                            $transaction->player_id
                                                ?: '-',

                                            $transaction->server_id
                                                ?: '-',

                                            $transaction->paymentMethodLabel(),

                                            $payment?->provider
                                                ?: (
                                                    $paymentMethod?->provider
                                                    ?: '-'
                                                ),

                                            $payment?->provider_reference
                                                ?: '-',

                                            $payment?->provider_transaction_id
                                                ?: '-',

                                            (float) $transaction->subtotal,

                                            (float) $transaction->admin_fee,

                                            (float) $transaction->discount_amount,

                                            (float) $transaction->total_price,

                                            $transaction->requiresManualReview()
                                                ? 'YES'
                                                : 'NO',

                                            $transaction->manualReviewReason()
                                                ?: '-',

                                            $this->dateTimeLabel(
                                                value:
                                                    $transaction->created_at
                                            ),

                                            $this->dateTimeLabel(
                                                value:
                                                    $transaction->expires_at
                                            ),

                                            $this->dateTimeLabel(
                                                value:
                                                    $transaction->paid_at
                                            ),

                                            $this->dateTimeLabel(
                                                value:
                                                    $transaction->completed_at
                                            ),
                                        ]
                                    );
                                }
                            }
                        );

                    fclose(
                        $handle
                    );
                },
                $fileName,
                [
                    'Content-Type' =>
                        'text/csv; charset=UTF-8',

                    'Cache-Control' =>
                        'no-store, no-cache, must-revalidate',
                ]
            );
    }

    public function invoice(Transaction $transaction): View
    {
        $transaction->load([
            'user.roles',
            'game.category',
            'product',
            'paymentMethod',
            'payment',
            'logs',
            'voucher',
        ]);

        return view(
            'pages.superadmin.transactions.invoice',
            [
                'title' =>
                    'Invoice '.$transaction->invoice_code,

                'transaction' =>
                    $transaction,
            ]
        );
    }

    /**
     * Query transaksi dengan filter yang sama seperti halaman index.
     */
    private function buildFilteredTransactionQuery(Request $request): Builder
    {
        $search = trim(
            $request->string('search')->toString()
        );

        $status = strtolower(
            trim(
                $request->string('status')->toString()
            )
        );

        $review = strtolower(
            trim(
                $request->string('review')->toString()
            )
        );

        $gameId = $request->integer('game_id');

        $paymentMethodId = $request->integer('payment_method_id');

        $dateFrom = trim(
            $request->string('date_from')->toString()
        );

        $dateTo = trim(
            $request->string('date_to')->toString()
        );

        return Transaction::query()
            ->with([
                'user.roles',
                'game.category',
                'product',
                'paymentMethod',
                'payment',
                'logs',
            ])
            ->when(
                $search !== '',
                function (Builder $query) use ($search): void {
                    $keyword =
                        mb_strtolower(
                            $search
                        );

                    $query->where(function (Builder $query) use ($keyword): void {
                        $query
                            ->whereRaw(
                                'LOWER(invoice_code) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(customer_email) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(player_id) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(server_id, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            );
                    });
                }
            )
            ->when(
                in_array(
                    $status,
                    Transaction::AVAILABLE_STATUSES,
                    true
                ),
                function (Builder $query) use ($status): void {
                    $query->where(
                        'status',
                        $status
                    );
                }
            )
            ->when(
                $review === 'normal',
                function (Builder $query): void {
                    $query->whereDoesntHave(
                        'payment',
                        function (Builder $paymentQuery): void {
                            $paymentQuery->manualReviewRequired();
                        }
                    );
                }
            )
            ->when(
                $review === 'manual_review',
                function (Builder $query): void {
                    $query->whereHas(
                        'payment',
                        function (Builder $paymentQuery): void {
                            $paymentQuery->manualReviewRequired();
                        }
                    );
                }
            )
            ->when(
                $review === 'late_paid_after_expired',
                function (Builder $query): void {
                    $query->whereHas(
                        'payment',
                        function (Builder $paymentQuery): void {
                            $paymentQuery
                                ->manualReviewRequired()
                                ->whereRaw(
                                    "payments.metadata_json #> '{midtrans,late_paid_after_expired}' IS NOT NULL"
                                );
                        }
                    );
                }
            )
            ->when(
                $gameId > 0,
                function (Builder $query) use ($gameId): void {
                    $query->where(
                        'game_id',
                        $gameId
                    );
                }
            )
            ->when(
                $paymentMethodId > 0,
                function (Builder $query) use ($paymentMethodId): void {
                    $query->where(
                        'payment_method_id',
                        $paymentMethodId
                    );
                }
            )
            ->when(
                $dateFrom !== '',
                function (Builder $query) use ($dateFrom): void {
                    $query->whereDate(
                        'created_at',
                        '>=',
                        $dateFrom
                    );
                }
            )
            ->when(
                $dateTo !== '',
                function (Builder $query) use ($dateTo): void {
                    $query->whereDate(
                        'created_at',
                        '<=',
                        $dateTo
                    );
                }
            );
    }
}
