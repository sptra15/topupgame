<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTransactionStatusRequest;
use App\Models\Game;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi.
     */
    public function index(
        Request $request
    ): View {
        $query = Transaction::query()
            ->with([
                'game.category',
                'product',
                'paymentMethod',
                'payment',
                'logs',
            ])
            ->when(
                $request->filled('search'),
                function (Builder $query) use ($request): void {
                    $keyword = trim(
                        $request->string('search')->toString()
                    );

                    $query->where(
                        function (Builder $query) use ($keyword): void {
                            $query
                                ->where(
                                    'invoice_code',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'customer_email',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'player_id',
                                    'ilike',
                                    "%{$keyword}%"
                                )
                                ->orWhere(
                                    'server_id',
                                    'ilike',
                                    "%{$keyword}%"
                                );
                        }
                    );
                }
            )
            ->when(
                $request->filled('status'),
                function (Builder $query) use ($request): void {
                    $query->where(
                        'status',
                        $request->string('status')->toString()
                    );
                }
            )
            ->when(
                $request->filled('game_id'),
                function (Builder $query) use ($request): void {
                    $query->where(
                        'game_id',
                        $request->integer('game_id')
                    );
                }
            )
            ->when(
                $request->filled('date_from'),
                function (Builder $query) use ($request): void {
                    $query->whereDate(
                        'created_at',
                        '>=',
                        $request->string('date_from')->toString()
                    );
                }
            )
            ->when(
                $request->filled('date_to'),
                function (Builder $query) use ($request): void {
                    $query->whereDate(
                        'created_at',
                        '<=',
                        $request->string('date_to')->toString()
                    );
                }
            );

        /**
         * Statistik mengikuti filter yang sedang digunakan.
         */
        $stats = [
            'total' => (clone $query)->count(),

            'pending' => (clone $query)
                ->where(
                    'status',
                    Transaction::STATUS_PENDING
                )
                ->count(),

            'processing' => (clone $query)
                ->whereIn(
                    'status',
                    [
                        Transaction::STATUS_PAID,
                        Transaction::STATUS_PROCESSING,
                    ]
                )
                ->count(),

            'success' => (clone $query)
                ->where(
                    'status',
                    Transaction::STATUS_SUCCESS
                )
                ->count(),

            'failed' => (clone $query)
                ->whereIn(
                    'status',
                    [
                        Transaction::STATUS_FAILED,
                        Transaction::STATUS_EXPIRED,
                        Transaction::STATUS_CANCELLED,
                    ]
                )
                ->count(),

            'revenue' => (float) (clone $query)
                ->where(
                    'status',
                    Transaction::STATUS_SUCCESS
                )
                ->sum('total_price'),
        ];

        $transactions = (clone $query)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        /**
         * Data khusus modal detail.
         *
         * guest_token tidak dikirim ke frontend admin karena
         * tidak dibutuhkan oleh modal.
         */
        $transactionData = $transactions
            ->getCollection()
            ->mapWithKeys(
                function (Transaction $transaction): array {
                    return [
                        $transaction->id => [
                            'id' => $transaction->id,

                            'status_update_url' => route(
                                'admin.transactions.update-status',
                                $transaction
                            ),

                            'invoice_code' => $transaction->invoice_code,
                            'status' => $transaction->status,

                            'status_label' => $this->statusLabel(
                                $transaction->status
                            ),

                            'status_class' => $this->statusClass(
                                $transaction->status
                            ),

                            'game_name' => $transaction->game?->name ?? '-',
                            'game_icon' => $transaction->game?->icon ?? '🎮',
                            'category_name' => $transaction->game?->category?->name ?? '-',

                            'product_name' => $transaction->product?->name ?? '-',
                            'product_sku' => $transaction->product?->sku ?? '-',

                            'player_id' => $transaction->player_id,
                            'server_id' => $transaction->server_id ?: '-',
                            'customer_email' => $transaction->customer_email,

                            'payment_method_name' => $transaction->paymentMethod?->name ?? '-',
                            'payment_method_code' => $transaction->payment_method_code,

                            'payment_provider' => $transaction->payment?->provider ?? '-',
                            'payment_status' => $transaction->payment?->status ?? '-',

                            'subtotal' => (float) $transaction->subtotal,
                            'admin_fee' => (float) $transaction->admin_fee,
                            'discount_amount' => (float) $transaction->discount_amount,
                            'total_price' => (float) $transaction->total_price,

                            'created_at' => $transaction
                                ->created_at
                                ->format('d M Y, H:i'),

                            'expires_at' => $transaction->expires_at
                                ? $transaction->expires_at->format('d M Y, H:i')
                                : '-',

                            'paid_at' => $transaction->paid_at
                                ? $transaction->paid_at->format('d M Y, H:i')
                                : '-',

                            'completed_at' => $transaction->completed_at
                                ? $transaction->completed_at->format('d M Y, H:i')
                                : '-',

                            'logs' => $transaction
                                ->logs
                                ->map(
                                    function ($log): array {
                                        return [
                                            'id' => $log->id,

                                            'event' => strtoupper(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $log->event
                                                )
                                            ),

                                            'from_status' => $log->from_status ?: '-',
                                            'to_status' => $log->to_status,
                                            'message' => $log->message,

                                            'created_at' => $log
                                                ->created_at
                                                ->format('d M Y, H:i'),
                                        ];
                                    }
                                )
                                ->values()
                                ->all(),
                        ],
                    ];
                }
            )
            ->all();

        $games = Game::query()
            ->orderBy('name')
            ->get();

        return view('pages.admin.transactions.index', [
            'title' => 'Transaction Management - IBAYSTORE',
            'transactions' => $transactions,
            'transactionData' => $transactionData,
            'games' => $games,
            'stats' => $stats,
        ]);
    }

    /**
     * Memperbarui status transaksi secara manual.
     *
     * Digunakan untuk testing sebelum webhook Midtrans
     * dan proses otomatis Digiflazz diaktifkan.
     *
     * @throws Throwable
     */
    public function updateStatus(
        UpdateTransactionStatusRequest $request,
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
                    'status' => $newStatus,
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
                    ) &&
                    ! $transaction->paid_at
                ) {
                    $transactionPayload['paid_at'] = now();
                }

                if (
                    $newStatus === Transaction::STATUS_SUCCESS &&
                    ! $transaction->completed_at
                ) {
                    $transactionPayload['completed_at'] = now();
                }

                $transaction->update(
                    $transactionPayload
                );

                $payment = $transaction
                    ->payment()
                    ->first();

                if ($payment) {
                    $paymentPayload = [
                        'status' => $this->resolvePaymentStatus(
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
                        ) &&
                        ! $payment->paid_at
                    ) {
                        $paymentPayload['paid_at'] = now();
                    }

                    $payment->update(
                        $paymentPayload
                    );
                }

                $transaction
                    ->logs()
                    ->create([
                        'event' => 'status_updated_manually',
                        'from_status' => $oldStatus,
                        'to_status' => $newStatus,
                        'message' => $validated['message'],

                        'context_json' => [
                            'source' => 'admin_panel',

                            'updated_by' => [
                                'id' => $request->user()?->id,
                                'name' => $request->user()?->name,
                                'email' => $request->user()?->email,
                            ],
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
     * Menyesuaikan status transaksi dengan status payment record.
     */
    private function resolvePaymentStatus(
        string $transactionStatus
    ): string {
        return match ($transactionStatus) {
            Transaction::STATUS_PAID,
            Transaction::STATUS_PROCESSING,
            Transaction::STATUS_SUCCESS => Payment::STATUS_PAID,

            Transaction::STATUS_FAILED => Payment::STATUS_FAILED,

            Transaction::STATUS_EXPIRED => Payment::STATUS_EXPIRED,

            Transaction::STATUS_CANCELLED => Payment::STATUS_CANCELLED,

            Transaction::STATUS_REFUNDED => Payment::STATUS_REFUNDED,

            default => Payment::STATUS_PENDING,
        };
    }

    /**
     * Mengubah status menjadi label yang mudah dibaca.
     */
    private function statusLabel(
        string $status
    ): string {
        return match ($status) {
            Transaction::STATUS_PAID => 'Payment Received',
            Transaction::STATUS_PROCESSING => 'Processing',
            Transaction::STATUS_SUCCESS => 'Success',
            Transaction::STATUS_FAILED => 'Failed',
            Transaction::STATUS_EXPIRED => 'Expired',
            Transaction::STATUS_CANCELLED => 'Cancelled',
            Transaction::STATUS_REFUNDED => 'Refunded',
            default => 'Pending Payment',
        };
    }

    /**
     * Mengubah status menjadi class warna.
     */
    private function statusClass(
        string $status
    ): string {
        return match ($status) {
            Transaction::STATUS_PAID => 'border-blue-500/20 bg-blue-500/10 text-blue-300',

            Transaction::STATUS_PROCESSING => 'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

            Transaction::STATUS_SUCCESS => 'border-green-500/20 bg-green-500/10 text-green-300',

            Transaction::STATUS_FAILED => 'border-red-500/20 bg-red-500/10 text-red-300',

            Transaction::STATUS_EXPIRED => 'border-orange-500/20 bg-orange-500/10 text-orange-300',

            Transaction::STATUS_CANCELLED => 'border-gray-500/20 bg-gray-500/10 text-gray-300',

            Transaction::STATUS_REFUNDED => 'border-violet-500/20 bg-violet-500/10 text-violet-300',

            default => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }
}
