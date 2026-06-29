<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManualReviewTransactionController extends Controller
{
    public const ACTION_REFUND_MANUAL = 'refund_manual';

    public const ACTION_PROCESS_MANUAL = 'process_manual';

    public const ACTION_NO_ACTION = 'no_action';

    /**
     * Menampilkan daftar transaksi yang membutuhkan pengecekan manual.
     */
    public function index(Request $request): View
    {
        $search =
            trim(
                (string) $request->query(
                    'search',
                    ''
                )
            );

        $paymentsQuery =
            Payment::query()
                ->with([
                    'transaction.user',
                    'transaction.game',
                    'transaction.product',
                    'transaction.paymentMethod',
                    'transaction.logs',
                ])
                ->where(
                    'metadata_json->midtrans->manual_review_required',
                    true
                )
                ->latest();

        if ($search !== '') {
            $paymentsQuery->where(function ($query) use ($search): void {
                $query
                    ->where(
                        'provider_transaction_id',
                        'like',
                        '%'.$search.'%'
                    )
                    ->orWhereHas(
                        'transaction',
                        function ($transactionQuery) use ($search): void {
                            $transactionQuery
                                ->where(
                                    'invoice_code',
                                    'like',
                                    '%'.$search.'%'
                                )
                                ->orWhere(
                                    'customer_email',
                                    'like',
                                    '%'.$search.'%'
                                )
                                ->orWhere(
                                    'player_id',
                                    'like',
                                    '%'.$search.'%'
                                );
                        }
                    );
            });
        }

        $payments =
            $paymentsQuery
                ->paginate(
                    15
                )
                ->withQueryString();

        $totalManualReview =
            Payment::query()
                ->where(
                    'metadata_json->midtrans->manual_review_required',
                    true
                )
                ->count();

        $latePaidAfterExpired =
            Payment::query()
                ->where(
                    'metadata_json->midtrans->manual_review_required',
                    true
                )
                ->whereNotNull(
                    'metadata_json->midtrans->late_paid_after_expired'
                )
                ->count();

        $totalAmount =
            Payment::query()
                ->where(
                    'metadata_json->midtrans->manual_review_required',
                    true
                )
                ->sum(
                    'total_amount'
                );

        return view(
            'pages.superadmin.transactions.manual-review',
            [
                'title' =>
                    'Manual Review Transactions',

                'payments' =>
                    $payments,

                'search' =>
                    $search,

                'stats' => [
                    'total_manual_review' =>
                        $totalManualReview,

                    'late_paid_after_expired' =>
                        $latePaidAfterExpired,

                    'total_amount' =>
                        (float) $totalAmount,
                ],

                'resolutionActions' =>
                    $this->resolutionActions(),
            ]
        );
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query =
            $this->buildManualReviewExportQuery(
                request:
                    $request
            );

        $fileName =
            'manual-review-export-'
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
                    | Agar file CSV aman dibuka di Microsoft Excel Windows.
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
                            'Transaction Status',
                            'Payment Status',
                            'Customer',
                            'Customer Email',
                            'Game',
                            'Product',
                            'Player ID',
                            'Server ID',
                            'Total Amount',
                            'Provider',
                            'Provider Reference',
                            'Provider Transaction ID',
                            'Manual Review Active',
                            'Manual Review Reason',
                            'Late Paid After Expired',
                            'Late Paid At',
                            'Expired At',
                            'Resolution Action',
                            'Resolution Label',
                            'Admin Note',
                            'Resolved By User ID',
                            'Resolved At',
                            'Old Payment Status',
                            'New Payment Status',
                            'Old Transaction Status',
                            'New Transaction Status',
                            'Created At',
                        ]
                    );

                    $query
                        ->latest(
                            'id'
                        )
                        ->chunkById(
                            250,
                            function ($payments) use ($handle): void {
                                foreach ($payments as $payment) {
                                    /** @var Payment $payment */

                                    $transaction =
                                        $payment->transaction;

                                    $metadata =
                                        is_array(
                                            $payment->metadata_json
                                        )
                                            ? $payment->metadata_json
                                            : [];

                                    $latePaidData =
                                        data_get(
                                            $metadata,
                                            'midtrans.late_paid_after_expired',
                                            []
                                        );

                                    if (! is_array($latePaidData)) {
                                        $latePaidData = [];
                                    }

                                    $resolvedData =
                                        data_get(
                                            $metadata,
                                            'midtrans.manual_review_resolved',
                                            []
                                        );

                                    if (! is_array($resolvedData)) {
                                        $resolvedData = [];
                                    }

                                    $manualReviewActive =
                                        data_get(
                                            $metadata,
                                            'midtrans.manual_review_required'
                                        )
                                        ===
                                        true;

                                    fputcsv(
                                        $handle,
                                        [
                                            $transaction?->invoice_code
                                                ?: '-',

                                            $transaction?->status
                                                ? strtoupper(
                                                    $transaction->status
                                                )
                                                : '-',

                                            $payment->status
                                                ? strtoupper(
                                                    $payment->status
                                                )
                                                : '-',

                                            $transaction?->user?->name
                                                ?: 'Guest Customer',

                                            $transaction?->customer_email
                                                ?: '-',

                                            $transaction?->game?->name
                                                ?: '-',

                                            $transaction?->product?->name
                                                ?: '-',

                                            $transaction?->player_id
                                                ?: '-',

                                            $transaction?->server_id
                                                ?: '-',

                                            (float) (
                                                $payment->total_amount
                                                ?: $transaction?->total_price
                                                ?: 0
                                            ),

                                            $payment->provider
                                                ?: '-',

                                            $payment->provider_reference
                                                ?: '-',

                                            $payment->provider_transaction_id
                                                ?: '-',

                                            $manualReviewActive
                                                ? 'YES'
                                                : 'NO',

                                            data_get(
                                                $metadata,
                                                'midtrans.manual_review_reason',
                                                '-'
                                            ),

                                            $latePaidData !== []
                                                ? 'YES'
                                                : 'NO',

                                            data_get(
                                                $latePaidData,
                                                'paid_at',
                                                '-'
                                            ),

                                            data_get(
                                                $latePaidData,
                                                'expired_at',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'resolution_action',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'resolution_label',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'admin_note',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'resolved_by_user_id',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'resolved_at',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'old_payment_status',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'new_payment_status',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'old_transaction_status',
                                                '-'
                                            ),

                                            data_get(
                                                $resolvedData,
                                                'new_transaction_status',
                                                '-'
                                            ),

                                            $this->dateTimeLabel(
                                                value:
                                                    $payment->created_at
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

    /**
     * Query export manual review.
     *
     * Export ini mengambil:
     * - manual review aktif
     * - manual review yang sudah diselesaikan
     * - late paid after expired
     */
    private function buildManualReviewExportQuery(Request $request): Builder
    {
        $search =
            trim(
                (string) $request->query(
                    'search',
                    ''
                )
            );

        $reviewStatus =
            strtolower(
                trim(
                    (string) $request->query(
                        'review_status',
                        ''
                    )
                )
            );

        return Payment::query()
            ->with([
                'transaction.user.roles',
                'transaction.game',
                'transaction.product',
                'transaction.paymentMethod',
            ])
            ->where(function (Builder $query): void {
                $query
                    ->where(
                        'metadata_json->midtrans->manual_review_required',
                        true
                    )
                    ->orWhereRaw(
                        "payments.metadata_json #> '{midtrans,manual_review_resolved}' IS NOT NULL"
                    )
                    ->orWhereRaw(
                        "payments.metadata_json #> '{midtrans,late_paid_after_expired}' IS NOT NULL"
                    );
            })
            ->when(
                $reviewStatus === 'active',
                function (Builder $query): void {
                    $query->where(
                        'metadata_json->midtrans->manual_review_required',
                        true
                    );
                }
            )
            ->when(
                $reviewStatus === 'resolved',
                function (Builder $query): void {
                    $query
                        ->where(
                            'metadata_json->midtrans->manual_review_required',
                            false
                        )
                        ->whereRaw(
                            "payments.metadata_json #> '{midtrans,manual_review_resolved}' IS NOT NULL"
                        );
                }
            )
            ->when(
                $reviewStatus === 'late_paid_after_expired',
                function (Builder $query): void {
                    $query->whereRaw(
                        "payments.metadata_json #> '{midtrans,late_paid_after_expired}' IS NOT NULL"
                    );
                }
            )
            ->when(
                $search !== '',
                function (Builder $query) use ($search): void {
                    $query->where(function (Builder $query) use ($search): void {
                        $query
                            ->where(
                                'provider_transaction_id',
                                'like',
                                '%'.$search.'%'
                            )
                            ->orWhere(
                                'provider_reference',
                                'like',
                                '%'.$search.'%'
                            )
                            ->orWhereHas(
                                'transaction',
                                function (Builder $transactionQuery) use ($search): void {
                                    $transactionQuery
                                        ->where(
                                            'invoice_code',
                                            'like',
                                            '%'.$search.'%'
                                        )
                                        ->orWhere(
                                            'customer_email',
                                            'like',
                                            '%'.$search.'%'
                                        )
                                        ->orWhere(
                                            'player_id',
                                            'like',
                                            '%'.$search.'%'
                                        );
                                }
                            );
                    });
                }
            );
    }

    /**
     * Menyelesaikan manual review dengan keputusan admin.
     */
    public function resolve(Request $request, Payment $payment): RedirectResponse
    {
        $validated =
            $request->validate(
                [
                    'resolution_action' => [
                        'required',
                        'string',
                        Rule::in(
                            array_keys(
                                $this->resolutionActions()
                            )
                        ),
                    ],

                    'admin_note' => [
                        'required',
                        'string',
                        'min:5',
                        'max:1000',
                    ],
                ],
                [
                    'resolution_action.required' =>
                        'Keputusan manual review wajib dipilih.',

                    'resolution_action.in' =>
                        'Keputusan manual review tidak valid.',

                    'admin_note.required' =>
                        'Catatan penyelesaian wajib diisi.',

                    'admin_note.min' =>
                        'Catatan minimal terdiri dari 5 karakter.',

                    'admin_note.max' =>
                        'Catatan maksimal terdiri dari 1000 karakter.',
                ]
            );

        DB::transaction(
            function () use ($payment, $validated): void {
                /** @var Payment $lockedPayment */
                $lockedPayment =
                    Payment::query()
                        ->whereKey(
                            $payment->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                /** @var Transaction|null $transaction */
                $transaction =
                    Transaction::query()
                        ->whereKey(
                            $lockedPayment->transaction_id
                        )
                        ->lockForUpdate()
                        ->first();

                $oldPaymentStatus =
                    (string) $lockedPayment->status;

                $oldTransactionStatus =
                    $transaction instanceof Transaction
                        ? (string) $transaction->status
                        : null;

                $resolutionAction =
                    (string) $validated[
                        'resolution_action'
                    ];

                $adminNote =
                    (string) $validated[
                        'admin_note'
                    ];

                $now =
                    now();

                $metadata =
                    is_array(
                        $lockedPayment->metadata_json
                    )
                        ? $lockedPayment->metadata_json
                        : [];

                /*
                |--------------------------------------------------------------------------
                | RESOLVE STATUS ACTION
                |--------------------------------------------------------------------------
                */

                $newPaymentStatus =
                    $oldPaymentStatus;

                $newTransactionStatus =
                    $oldTransactionStatus;

                $transactionPayload =
                    [];

                $paymentPayload =
                    [];

                if (
                    $resolutionAction
                    ===
                    self::ACTION_REFUND_MANUAL
                ) {
                    $newPaymentStatus =
                        Payment::STATUS_REFUNDED;

                    $newTransactionStatus =
                        Transaction::STATUS_REFUNDED;

                    $paymentPayload[
                        'status'
                    ] =
                        Payment::STATUS_REFUNDED;

                    if (
                        $lockedPayment->paid_at === null
                    ) {
                        $paymentPayload[
                            'paid_at'
                        ] =
                            $now;
                    }

                    if ($transaction instanceof Transaction) {
                        $transactionPayload[
                            'status'
                        ] =
                            Transaction::STATUS_REFUNDED;
                    }
                }

                if (
                    $resolutionAction
                    ===
                    self::ACTION_PROCESS_MANUAL
                ) {
                    $newPaymentStatus =
                        Payment::STATUS_PAID;

                    $newTransactionStatus =
                        Transaction::STATUS_SUCCESS;

                    $paymentPayload[
                        'status'
                    ] =
                        Payment::STATUS_PAID;

                    if (
                        $lockedPayment->paid_at === null
                    ) {
                        $paymentPayload[
                            'paid_at'
                        ] =
                            $now;
                    }

                    if ($transaction instanceof Transaction) {
                        $transactionPayload[
                            'status'
                        ] =
                            Transaction::STATUS_SUCCESS;

                        if (
                            $transaction->paid_at === null
                        ) {
                            $transactionPayload[
                                'paid_at'
                            ] =
                                $now;
                        }

                        if (
                            $transaction->completed_at === null
                        ) {
                            $transactionPayload[
                                'completed_at'
                            ] =
                                $now;
                        }
                    }
                }

                if (
                    $resolutionAction
                    ===
                    self::ACTION_NO_ACTION
                ) {
                    $newPaymentStatus =
                        $oldPaymentStatus;

                    $newTransactionStatus =
                        $oldTransactionStatus;
                }

                /*
                |--------------------------------------------------------------------------
                | UPDATE METADATA
                |--------------------------------------------------------------------------
                */

                data_set(
                    $metadata,
                    'midtrans.manual_review_required',
                    false
                );

                data_set(
                    $metadata,
                    'midtrans.manual_review_resolved',
                    [
                        'resolved_at' =>
                            $now
                                ->toIso8601String(),

                        'resolved_by_user_id' =>
                            Auth::id(),

                        'resolution_action' =>
                            $resolutionAction,

                        'resolution_label' =>
                            $this->resolutionLabel(
                                action:
                                    $resolutionAction
                            ),

                        'admin_note' =>
                            $adminNote,

                        'old_payment_status' =>
                            $oldPaymentStatus,

                        'new_payment_status' =>
                            $newPaymentStatus,

                        'old_transaction_status' =>
                            $oldTransactionStatus,

                        'new_transaction_status' =>
                            $newTransactionStatus,
                    ]
                );

                $paymentPayload[
                    'metadata_json'
                ] =
                    $metadata;

                $lockedPayment
                    ->forceFill(
                        $paymentPayload
                    )
                    ->save();

                if (
                    $transaction instanceof Transaction
                    &&
                    $transactionPayload !== []
                ) {
                    $transaction
                        ->forceFill(
                            $transactionPayload
                        )
                        ->save();
                }

                /*
                |--------------------------------------------------------------------------
                | CREATE LOG
                |--------------------------------------------------------------------------
                */

                if ($transaction instanceof Transaction) {
                    $transaction
                        ->logs()
                        ->create([
                            'event' =>
                                $this->resolutionEvent(
                                    action:
                                        $resolutionAction
                                ),

                            'from_status' =>
                                $oldTransactionStatus,

                            'to_status' =>
                                $newTransactionStatus,

                            'message' =>
                                $this->resolutionMessage(
                                    action:
                                        $resolutionAction
                                ),

                            'context_json' => [
                                'source' =>
                                    'superadmin_manual_review',

                                'payment_id' =>
                                    $lockedPayment->id,

                                'provider' =>
                                    $lockedPayment->provider,

                                'provider_transaction_id' =>
                                    $lockedPayment->provider_transaction_id,

                                'old_payment_status' =>
                                    $oldPaymentStatus,

                                'new_payment_status' =>
                                    $newPaymentStatus,

                                'old_transaction_status' =>
                                    $oldTransactionStatus,

                                'new_transaction_status' =>
                                    $newTransactionStatus,

                                'resolution_action' =>
                                    $resolutionAction,

                                'resolution_label' =>
                                    $this->resolutionLabel(
                                        action:
                                            $resolutionAction
                                    ),

                                'admin_user_id' =>
                                    Auth::id(),

                                'admin_note' =>
                                    $adminNote,

                                'resolved_at' =>
                                    $now
                                        ->toIso8601String(),
                            ],
                        ]);
                }
            }
        );

        return redirect()
            ->route(
                'superadmin.transactions.manual-review.index'
            )
            ->with(
                'success',
                'Manual review berhasil diselesaikan dengan keputusan: '
                .$this->resolutionLabel(
                    action:
                        (string) $validated[
                            'resolution_action'
                        ]
                )
                .'.'
            );
    }

    /**
     * Daftar keputusan manual review.
     *
     * @return array<string, array<string, string>>
     */
    private function resolutionActions(): array
    {
        return [
            self::ACTION_REFUND_MANUAL => [
                'label' =>
                    'Dana Sudah Direfund Manual',

                'description' =>
                    'Gunakan jika admin sudah melakukan refund manual melalui Midtrans/dashboard/payment provider.',

                'button' =>
                    'Tandai Refund Manual',

                'class' =>
                    'bg-rose-600 hover:bg-rose-500',

                'badge_class' =>
                    'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],

            self::ACTION_PROCESS_MANUAL => [
                'label' =>
                    'Top Up Sudah Diproses Manual',

                'description' =>
                    'Gunakan jika admin sudah mengirim top up secara manual ke akun customer.',

                'button' =>
                    'Tandai Diproses Manual',

                'class' =>
                    'bg-emerald-600 hover:bg-emerald-500',

                'badge_class' =>
                    'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            ],

            self::ACTION_NO_ACTION => [
                'label' =>
                    'Tandai Selesai Tanpa Aksi',

                'description' =>
                    'Gunakan jika kasus sudah dicek dan tidak perlu perubahan status transaksi/payment.',

                'button' =>
                    'Tandai Selesai',

                'class' =>
                    'bg-violet-600 hover:bg-violet-500',

                'badge_class' =>
                    'border-violet-400/20 bg-violet-500/10 text-violet-200',
            ],
        ];
    }

    private function resolutionLabel(string $action): string
    {
        return $this->resolutionActions()[
            $action
        ][
            'label'
        ]
        ??
        'Manual Review Diselesaikan';
    }

    private function resolutionEvent(string $action): string
    {
        return match ($action) {
            self::ACTION_REFUND_MANUAL =>
                'manual_review_refund_recorded',

            self::ACTION_PROCESS_MANUAL =>
                'manual_review_processed_manually',

            default =>
                'manual_review_resolved',
        };
    }

    private function resolutionMessage(string $action): string
    {
        return match ($action) {
            self::ACTION_REFUND_MANUAL =>
                'Manual review diselesaikan: dana telah ditandai sudah direfund manual oleh Super Admin.',

            self::ACTION_PROCESS_MANUAL =>
                'Manual review diselesaikan: top up telah ditandai sudah diproses manual oleh Super Admin.',

            default =>
                'Manual review transaksi telah ditandai selesai oleh Super Admin tanpa perubahan status.',
        };
    }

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
}
