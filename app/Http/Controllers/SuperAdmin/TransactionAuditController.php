<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionAuditController extends Controller
{
    /**
     * Menampilkan semua audit timeline transaksi.
     */
    public function index(Request $request): View
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $query =
            $this->buildAuditQuery(
                request:
                    $request
            );

        $logs =
            (clone $query)
                ->latest(
                    'id'
                )
                ->paginate(
                    30
                )
                ->withQueryString();

        return view(
            'pages.superadmin.transactions.audit',
            [
                'title' =>
                    'Transaction Audit Timeline',

                'logs' =>
                    $logs,

                'transaction' =>
                    null,

                'stats' =>
                    $this->stats(),

                'eventOptions' =>
                    $this->eventOptions(),

                'statusOptions' =>
                    $this->statusOptions(),

                'filters' =>
                    $filters,
            ]
        );
    }

    /**
     * Menampilkan audit timeline khusus satu transaksi.
     */
    public function show(Request $request, Transaction $transaction): View
    {
        $transaction->load([
            'user.roles',
            'game.category',
            'product',
            'paymentMethod',
            'payment',
        ]);

        $filters =
            $this->filters(
                request:
                    $request
            );

        $query =
            $this
                ->buildAuditQuery(
                    request:
                        $request
                )
                ->where(
                    'transaction_id',
                    $transaction->id
                );

        $logs =
            (clone $query)
                ->latest(
                    'id'
                )
                ->paginate(
                    30
                )
                ->withQueryString();

        return view(
            'pages.superadmin.transactions.audit',
            [
                'title' =>
                    'Audit Timeline '.$transaction->invoice_code,

                'logs' =>
                    $logs,

                'transaction' =>
                    $transaction,

                'stats' =>
                    $this->stats(
                        transaction:
                            $transaction
                    ),

                'eventOptions' =>
                    $this->eventOptions(
                        transaction:
                            $transaction
                    ),

                'statusOptions' =>
                    $this->statusOptions(),

                'filters' =>
                    $filters,
            ]
        );
    }

    /**
     * Export semua audit timeline berdasarkan filter aktif.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $query =
            $this->buildAuditQuery(
                request:
                    $request
            );

        $fileName =
            'transaction-audit-export-'
            .now()
                ->timezone(
                    'Asia/Jakarta'
                )
                ->format(
                    'Ymd-His'
                )
            .'.csv';

        return $this->streamAuditCsv(
            query:
                $query,
            fileName:
                $fileName
        );
    }

    /**
     * Export audit timeline khusus satu transaksi berdasarkan filter aktif.
     */
    public function exportTransactionCsv(
        Request $request,
        Transaction $transaction
    ): StreamedResponse {
        $query =
            $this
                ->buildAuditQuery(
                    request:
                        $request
                )
                ->where(
                    'transaction_id',
                    $transaction->id
                );

        $fileName =
            'transaction-audit-'
            .$transaction->invoice_code
            .'-'
            .now()
                ->timezone(
                    'Asia/Jakarta'
                )
                ->format(
                    'Ymd-His'
                )
            .'.csv';

        return $this->streamAuditCsv(
            query:
                $query,
            fileName:
                $fileName
        );
    }

    /**
     * Stream CSV audit timeline.
     */
    private function streamAuditCsv(
        Builder $query,
        string $fileName
    ): StreamedResponse {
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
                            'Log ID',
                            'Invoice',
                            'Event',
                            'Message',
                            'From Status',
                            'To Status',
                            'Customer',
                            'Customer Email',
                            'Game',
                            'Product',
                            'Player ID',
                            'Server ID',
                            'Payment Method',
                            'Payment Provider',
                            'Payment Status',
                            'Total Price',
                            'Context JSON',
                            'Created At',
                        ]
                    );

                    $query
                        ->latest(
                            'id'
                        )
                        ->chunkById(
                            250,
                            function ($logs) use ($handle): void {
                                foreach ($logs as $log) {
                                    /** @var TransactionLog $log */

                                    $transaction =
                                        $log->transaction;

                                    $context =
                                        is_array(
                                            $log->context_json
                                        )
                                            ? $log->context_json
                                            : [];

                                    $contextJson =
                                        $context !== []
                                            ? json_encode(
                                                $context,
                                                JSON_UNESCAPED_UNICODE
                                                |
                                                JSON_UNESCAPED_SLASHES
                                            )
                                            : '-';

                                    fputcsv(
                                        $handle,
                                        [
                                            $log->id,

                                            $transaction?->invoice_code
                                                ?: '-',

                                            $log->event
                                                ?: '-',

                                            $log->message
                                                ?: '-',

                                            $log->from_status
                                                ?: '-',

                                            $log->to_status
                                                ?: '-',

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

                                            $transaction
                                                ? $transaction->paymentMethodLabel()
                                                : '-',

                                            $transaction?->payment?->provider
                                                ?: (
                                                    $transaction?->paymentMethod?->provider
                                                    ?: '-'
                                                ),

                                            $transaction?->payment?->status
                                                ? strtoupper(
                                                    $transaction->payment->status
                                                )
                                                : '-',

                                            (float) (
                                                $transaction?->total_price
                                                ?: 0
                                            ),

                                            $contextJson,

                                            self::dateTimeLabel(
                                                value:
                                                    $log->created_at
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
     * Query audit log transaksi.
     */
    private function buildAuditQuery(Request $request): Builder
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        return TransactionLog::query()
            ->with([
                'transaction.user.roles',
                'transaction.game.category',
                'transaction.product',
                'transaction.paymentMethod',
                'transaction.payment',
            ])
            ->when(
                $filters[
                    'search'
                ]
                !==
                '',
                function (Builder $query) use ($filters): void {
                    $keyword =
                        mb_strtolower(
                            $filters[
                                'search'
                            ]
                        );

                    $query->where(function (Builder $query) use ($keyword): void {
                        $query
                            ->whereRaw(
                                'LOWER(event) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(message, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereHas(
                                'transaction',
                                function (Builder $transactionQuery) use ($keyword): void {
                                    $transactionQuery
                                        ->whereRaw(
                                            'LOWER(invoice_code) LIKE ?',
                                            [
                                                '%'.$keyword.'%',
                                            ]
                                        )
                                        ->orWhereRaw(
                                            'LOWER(COALESCE(customer_email, \'\')) LIKE ?',
                                            [
                                                '%'.$keyword.'%',
                                            ]
                                        )
                                        ->orWhereRaw(
                                            'LOWER(COALESCE(player_id, \'\')) LIKE ?',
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
                                }
                            );
                    });
                }
            )
            ->when(
                $filters[
                    'event'
                ]
                !==
                '',
                function (Builder $query) use ($filters): void {
                    $query->where(
                        'event',
                        $filters[
                            'event'
                        ]
                    );
                }
            )
            ->when(
                $filters[
                    'status'
                ]
                !==
                '',
                function (Builder $query) use ($filters): void {
                    $query->where(function (Builder $query) use ($filters): void {
                        $query
                            ->where(
                                'from_status',
                                $filters[
                                    'status'
                                ]
                            )
                            ->orWhere(
                                'to_status',
                                $filters[
                                    'status'
                                ]
                            );
                    });
                }
            )
            ->when(
                $filters[
                    'date_from'
                ]
                !==
                '',
                function (Builder $query) use ($filters): void {
                    $query->whereDate(
                        'created_at',
                        '>=',
                        $filters[
                            'date_from'
                        ]
                    );
                }
            )
            ->when(
                $filters[
                    'date_to'
                ]
                !==
                '',
                function (Builder $query) use ($filters): void {
                    $query->whereDate(
                        'created_at',
                        '<=',
                        $filters[
                            'date_to'
                        ]
                    );
                }
            );
    }

    /**
     * Ambil filter request.
     *
     * @return array<string, string>
     */
    private function filters(Request $request): array
    {
        return [
            'search' =>
                trim(
                    $request
                        ->string(
                            'search'
                        )
                        ->toString()
                ),

            'event' =>
                trim(
                    $request
                        ->string(
                            'event'
                        )
                        ->toString()
                ),

            'status' =>
                strtolower(
                    trim(
                        $request
                            ->string(
                                'status'
                            )
                            ->toString()
                    )
                ),

            'date_from' =>
                trim(
                    $request
                        ->string(
                            'date_from'
                        )
                        ->toString()
                ),

            'date_to' =>
                trim(
                    $request
                        ->string(
                            'date_to'
                        )
                        ->toString()
                ),
        ];
    }

    /**
     * Statistik audit log.
     *
     * @return array<string, mixed>
     */
    private function stats(?Transaction $transaction = null): array
    {
        $baseQuery =
            TransactionLog::query()
                ->when(
                    $transaction instanceof Transaction,
                    function (Builder $query) use ($transaction): void {
                        $query->where(
                            'transaction_id',
                            $transaction->id
                        );
                    }
                );

        return [
            'total_logs' =>
                (clone $baseQuery)
                    ->count(),

            'today_logs' =>
                (clone $baseQuery)
                    ->whereDate(
                        'created_at',
                        now()
                            ->timezone(
                                'Asia/Jakarta'
                            )
                            ->toDateString()
                    )
                    ->count(),

            'midtrans_logs' =>
                (clone $baseQuery)
                    ->where(
                        'event',
                        'like',
                        '%midtrans%'
                    )
                    ->count(),

            'manual_review_logs' =>
                (clone $baseQuery)
                    ->where(
                        'event',
                        'like',
                        '%manual_review%'
                    )
                    ->count(),

            'status_update_logs' =>
                (clone $baseQuery)
                    ->where(function (Builder $query): void {
                        $query
                            ->where(
                                'event',
                                'like',
                                '%status%'
                            )
                            ->orWhere(
                                'event',
                                'superadmin_status_updated'
                            );
                    })
                    ->count(),
        ];
    }

    /**
     * Daftar event untuk dropdown filter.
     *
     * @return array<string, string>
     */
    private function eventOptions(?Transaction $transaction = null): array
    {
        return TransactionLog::query()
            ->when(
                $transaction instanceof Transaction,
                function (Builder $query) use ($transaction): void {
                    $query->where(
                        'transaction_id',
                        $transaction->id
                    );
                }
            )
            ->whereNotNull(
                'event'
            )
            ->select(
                'event'
            )
            ->distinct()
            ->orderBy(
                'event'
            )
            ->pluck(
                'event',
                'event'
            )
            ->mapWithKeys(
                fn (string $event): array => [
                    $event =>
                        Str::headline(
                            str_replace(
                                '_',
                                ' ',
                                $event
                            )
                        ),
                ]
            )
            ->all();
    }

    /**
     * Status transaksi untuk dropdown filter.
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
     * Format rupiah.
     */
    public static function rupiah(mixed $amount): string
    {
        return 'Rp '
            .number_format(
                (float) $amount,
                0,
                ',',
                '.'
            );
    }

    /**
     * Format tanggal.
     */
    public static function dateTimeLabel(mixed $value): string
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

    /**
     * Label event.
     */
    public static function eventLabel(?string $event): string
    {
        if (! filled($event)) {
            return '-';
        }

        return Str::headline(
            str_replace(
                '_',
                ' ',
                (string) $event
            )
        );
    }

    /**
     * Class badge event.
     */
    public static function eventBadgeClass(?string $event): string
    {
        $event =
            (string) $event;

        if (str_contains($event, 'manual_review')) {
            return 'border-violet-400/20 bg-violet-500/10 text-violet-200';
        }

        if (str_contains($event, 'midtrans')) {
            return 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200';
        }

        if (str_contains($event, 'expired')) {
            return 'border-orange-400/20 bg-orange-500/10 text-orange-200';
        }

        if (str_contains($event, 'failed')) {
            return 'border-rose-400/20 bg-rose-500/10 text-rose-200';
        }

        if (str_contains($event, 'status')) {
            return 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200';
        }

        return 'border-slate-400/20 bg-slate-500/10 text-slate-200';
    }

    /**
     * URL kembali ke halaman transaksi.
     */
    public static function transactionUrl(?Transaction $transaction): ?string
    {
        if (! $transaction instanceof Transaction) {
            return null;
        }

        if (! Route::has('superadmin.transactions.index')) {
            return null;
        }

        return route(
            'superadmin.transactions.index',
            [
                'search' =>
                    $transaction->invoice_code,
            ]
        );
    }

    /**
     * URL invoice transaksi.
     */
    public static function invoiceUrl(?Transaction $transaction): ?string
    {
        if (! $transaction instanceof Transaction) {
            return null;
        }

        if (! Route::has('superadmin.transactions.invoice')) {
            return null;
        }

        return route(
            'superadmin.transactions.invoice',
            $transaction
        );
    }
}