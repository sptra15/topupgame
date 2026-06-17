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
use Illuminate\Support\Str;
use Illuminate\View\View;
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

        $gameId = $request->integer('game_id');

        $paymentMethodId = $request->integer('payment_method_id');

        $dateFrom = trim(
            $request->string('date_from')->toString()
        );

        $dateTo = trim(
            $request->string('date_to')->toString()
        );

        $query = Transaction::query()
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
                    $keyword = mb_strtolower($search);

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
                                        $transaction
                                    ),
                            ]
                        )
                        ->all(),

                'stats' =>
                    $this->stats(
                        $query
                    ),

                'games' =>
                    Game::query()
                        ->orderBy('name')
                        ->get([
                            'id',
                            'name',
                        ]),

                'paymentMethods' =>
                    PaymentMethod::query()
                        ->orderBy('sort_order')
                        ->orderBy('name')
                        ->get([
                            'id',
                            'name',
                            'code',
                            'provider',
                            'is_active',
                        ]),

                'statusOptions' =>
                    $this->statusOptions(),

                'filters' => [
                    'search' =>
                        $search,

                    'status' =>
                        $status,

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
        $validated = $request->validated();

        $newStatus = $validated['status'];
        $oldStatus = $transaction->status;

        if ($newStatus === $oldStatus) {
            return back()->with(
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
                    $transactionPayload['paid_at'] =
                        now();
                }

                if (
                    $newStatus === Transaction::STATUS_SUCCESS
                    &&
                    ! $transaction->completed_at
                ) {
                    $transactionPayload['completed_at'] =
                        now();
                }

                $transaction->update(
                    $transactionPayload
                );

                $payment = $transaction
                    ->payment()
                    ->first();

                if ($payment instanceof Payment) {
                    $paymentPayload = [
                        'status' =>
                            $this->resolvePaymentStatus(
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
                        $paymentPayload['paid_at'] =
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
                            $validated['message'],

                        'context_json' => [
                            'source' =>
                                'superadmin_panel',

                            'updated_by' => [
                                'id' =>
                                    $request->user()?->id,

                                'name' =>
                                    $request->user()?->name,

                                'email' =>
                                    $request->user()?->email,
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

        return back()->with(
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
            $transaction = $midtransService
                ->syncTransactionStatus(
                    $transaction
                );

            return back()->with(
                'success',
                'Sinkronisasi Midtrans berhasil. Status transaksi saat ini: '
                .strtoupper(
                    $transaction->status
                )
                .'.'
            );
        } catch (Throwable $exception) {
            return back()->with(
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
                (clone $query)->count(),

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

            'gross_revenue' =>
                $this->rupiah(
                    (float) (clone $query)
                        ->whereIn(
                            'status',
                            $paidStatuses
                        )
                        ->sum('total_price')
                ),

            'success_revenue' =>
                $this->rupiah(
                    (float) (clone $query)
                        ->where(
                            'status',
                            Transaction::STATUS_SUCCESS
                        )
                        ->sum('total_price')
                ),

            'discount_total' =>
                $this->rupiah(
                    (float) (clone $query)
                        ->sum('discount_amount')
                ),

            'admin_fee_total' =>
                $this->rupiah(
                    (float) (clone $query)
                        ->sum('admin_fee')
                ),
        ];
    }

    /**
     * Mapping transaksi untuk Alpine modal detail.
     *
     * @return array<string, mixed>
     */
    private function mapTransactionForView(
        Transaction $transaction
    ): array {
        $payment = $transaction->payment;

        $paymentMethod = $transaction->paymentMethod;

        $user = $transaction->user;

        return [
            'id' =>
                $transaction->id,

            'invoice_code' =>
                $transaction->invoice_code,

            'status' =>
                $transaction->status,

            'status_label' =>
                $transaction->statusLabel(),

            'status_class' =>
                $transaction->statusClass(),

            'status_icon' =>
                $transaction->statusIcon(),

            'status_update_url' =>
                route(
                    'superadmin.transactions.update-status',
                    $transaction
                ),

            'midtrans_sync_url' =>
                route(
                    'superadmin.transactions.sync-midtrans',
                    $transaction
                ),

            'can_sync_midtrans' =>
                $paymentMethod?->provider === 'midtrans',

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
                                ->pluck('name')
                                ->first()
                            ?: 'user'
                        )
                        : 'guest',

                'is_guest' =>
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

                'server_id' =>
                    $transaction->server_id
                    ?: '-',
            ],

            'payment' => [
                'method_name' =>
                    $transaction->paymentMethodLabel(),

                'method_code' =>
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

                'provider_transaction_id' =>
                    $payment?->provider_transaction_id
                    ?: '-',

                'payment_status' =>
                    $payment?->status
                    ?: '-',

                'payment_url' =>
                    $payment?->payment_url
                    ?: $transaction->payment_url,
            ],

            'amounts' => [
                'subtotal' =>
                    $this->rupiah(
                        (float) $transaction->subtotal
                    ),

                'admin_fee' =>
                    $this->rupiah(
                        (float) $transaction->admin_fee
                    ),

                'discount_amount' =>
                    $this->rupiah(
                        (float) $transaction->discount_amount
                    ),

                'total_price' =>
                    $this->rupiah(
                        (float) $transaction->total_price
                    ),
            ],

            'dates' => [
                'created_at' =>
                    $this->dateTimeLabel(
                        $transaction->created_at
                    ),

                'expires_at' =>
                    $this->dateTimeLabel(
                        $transaction->expires_at
                    ),

                'paid_at' =>
                    $this->dateTimeLabel(
                        $transaction->paid_at
                    ),

                'completed_at' =>
                    $this->dateTimeLabel(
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

                            'from_status' =>
                                $log->from_status
                                ?: '-',

                            'to_status' =>
                                $log->to_status,

                            'message' =>
                                $log->message,

                            'created_at' =>
                                $this->dateTimeLabel(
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
     * Menyesuaikan status transaksi dengan payment record.
     */
    private function resolvePaymentStatus(
        string $transactionStatus
    ): string {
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
            ->timezone('Asia/Jakarta')
            ->translatedFormat('d F Y, H:i')
            .' WIB';
    }
}
