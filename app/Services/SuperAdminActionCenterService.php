<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SuperAdminActionCenterService
{
    /**
     * Ringkasan action center untuk dashboard Super Admin.
     *
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $manualReviewCount =
            $this->manualReviewCount();

        $latePaidCount =
            $this->latePaidAfterExpiredCount();

        $expiredPendingCount =
            $this->expiredPendingCount();

        $failedTransactionsToday =
            $this->failedTransactionsToday();

        $failedJobs =
            $this->tableCount(
                table:
                    'failed_jobs'
            );

        $inactiveIntegrations =
            $this->inactiveIntegrations();

        return [
            'cards' => [
                [
                    'title' =>
                        'Manual Review',

                    'value' =>
                        $manualReviewCount,

                    'description' =>
                        'Transaksi yang membutuhkan pengecekan admin.',

                    'icon' =>
                        '⚠️',

                    'tone' =>
                        $manualReviewCount > 0
                            ? 'amber'
                            : 'emerald',

                    'button' =>
                        'Buka Manual Review',

                    'url' =>
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.manual-review.index'
                        ),
                ],

                [
                    'title' =>
                        'Late Paid',

                    'value' =>
                        $latePaidCount,

                    'description' =>
                        'Pembayaran masuk setelah invoice lokal expired.',

                    'icon' =>
                        '⌛',

                    'tone' =>
                        $latePaidCount > 0
                            ? 'orange'
                            : 'emerald',

                    'button' =>
                        'Filter Late Paid',

                    'url' =>
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.index',
                            parameters: [
                                'review' =>
                                    'late_paid_after_expired',
                            ]
                        ),
                ],

                [
                    'title' =>
                        'Expired Pending',

                    'value' =>
                        $expiredPendingCount,

                    'description' =>
                        'Invoice pending yang sudah melewati expires_at.',

                    'icon' =>
                        '🕒',

                    'tone' =>
                        $expiredPendingCount > 0
                            ? 'orange'
                            : 'emerald',

                    'button' =>
                        'Cek Pending',

                    'url' =>
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.index',
                            parameters: [
                                'status' =>
                                    Transaction::STATUS_PENDING,
                            ]
                        ),
                ],

                [
                    'title' =>
                        'Failed Today',

                    'value' =>
                        $failedTransactionsToday,

                    'description' =>
                        'Transaksi gagal hari ini.',

                    'icon' =>
                        '❌',

                    'tone' =>
                        $failedTransactionsToday > 0
                            ? 'rose'
                            : 'emerald',

                    'button' =>
                        'Cek Failed',

                    'url' =>
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.index',
                            parameters: [
                                'status' =>
                                    Transaction::STATUS_FAILED,
                                'date_from' =>
                                    now()
                                        ->timezone(
                                            'Asia/Jakarta'
                                        )
                                        ->toDateString(),
                                'date_to' =>
                                    now()
                                        ->timezone(
                                            'Asia/Jakarta'
                                        )
                                        ->toDateString(),
                            ]
                        ),
                ],

                [
                    'title' =>
                        'Failed Jobs',

                    'value' =>
                        $failedJobs,

                    'description' =>
                        'Job queue gagal pada tabel failed_jobs.',

                    'icon' =>
                        '⚡',

                    'tone' =>
                        $failedJobs > 0
                            ? 'rose'
                            : 'emerald',

                    'button' =>
                        'Queue Monitoring',

                    'url' =>
                        $this->routeUrl(
                            name:
                                'superadmin.queue-monitoring.index'
                        ),
                ],

                [
                    'title' =>
                        'Inactive API',

                    'value' =>
                        $inactiveIntegrations,

                    'description' =>
                        'Integrasi API yang sedang nonaktif.',

                    'icon' =>
                        '🔌',

                    'tone' =>
                        $inactiveIntegrations > 0
                            ? 'amber'
                            : 'emerald',

                    'button' =>
                        'Kelola Integrasi',

                    'url' =>
                        $this->routeUrl(
                            name:
                                'superadmin.integrations.index'
                        ),
                ],
            ],

            'todayHighlights' =>
                $this->todayHighlights(),

            'recentImportantLogs' =>
                $this->recentImportantLogs(),
        ];
    }

    private function manualReviewCount(): int
    {
        try {
            return Payment::query()
                ->manualReviewRequired()
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function latePaidAfterExpiredCount(): int
    {
        try {
            return Payment::query()
                ->manualReviewRequired()
                ->whereRaw(
                    "payments.metadata_json #> '{midtrans,late_paid_after_expired}' IS NOT NULL"
                )
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function expiredPendingCount(): int
    {
        try {
            return Transaction::query()
                ->where(
                    'status',
                    Transaction::STATUS_PENDING
                )
                ->whereNotNull(
                    'expires_at'
                )
                ->where(
                    'expires_at',
                    '<',
                    now()
                )
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function failedTransactionsToday(): int
    {
        try {
            return Transaction::query()
                ->where(
                    'status',
                    Transaction::STATUS_FAILED
                )
                ->whereDate(
                    'created_at',
                    now()
                        ->timezone(
                            'Asia/Jakarta'
                        )
                        ->toDateString()
                )
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function inactiveIntegrations(): int
    {
        try {
            return ApiIntegration::query()
                ->where(
                    'is_active',
                    false
                )
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Highlight audit hari ini.
     *
     * @return array<int, array<string, mixed>>
     */
    private function todayHighlights(): array
    {
        $today =
            now()
                ->timezone(
                    'Asia/Jakarta'
                )
                ->toDateString();

        return [
            [
                'label' =>
                    'Midtrans Logs',

                'value' =>
                    $this->auditCount(
                        date:
                            $today,
                        keyword:
                            'midtrans'
                    ),

                'icon' =>
                    '💳',

                'tone' =>
                    'emerald',

                'url' =>
                    $this->routeUrl(
                        name:
                            'superadmin.transactions.audit.index',
                        parameters: [
                            'search' =>
                                'midtrans',
                            'date_from' =>
                                $today,
                            'date_to' =>
                                $today,
                        ]
                    ),
            ],

            [
                'label' =>
                    'Manual Review Logs',

                'value' =>
                    $this->auditCount(
                        date:
                            $today,
                        keyword:
                            'manual_review'
                    ),

                'icon' =>
                    '⚠️',

                'tone' =>
                    'amber',

                'url' =>
                    $this->routeUrl(
                        name:
                            'superadmin.transactions.audit.index',
                        parameters: [
                            'search' =>
                                'manual_review',
                            'date_from' =>
                                $today,
                            'date_to' =>
                                $today,
                        ]
                    ),
            ],

            [
                'label' =>
                    'Status Updates',

                'value' =>
                    $this->statusAuditCount(
                        date:
                            $today
                    ),

                'icon' =>
                    '🔁',

                'tone' =>
                    'cyan',

                'url' =>
                    $this->routeUrl(
                        name:
                            'superadmin.transactions.audit.index',
                        parameters: [
                            'search' =>
                                'status',
                            'date_from' =>
                                $today,
                            'date_to' =>
                                $today,
                        ]
                    ),
            ],

            [
                'label' =>
                    'Expired Logs',

                'value' =>
                    $this->auditCount(
                        date:
                            $today,
                        keyword:
                            'expired'
                    ),

                'icon' =>
                    '⌛',

                'tone' =>
                    'orange',

                'url' =>
                    $this->routeUrl(
                        name:
                            'superadmin.transactions.audit.index',
                        parameters: [
                            'search' =>
                                'expired',
                            'date_from' =>
                                $today,
                            'date_to' =>
                                $today,
                        ]
                    ),
            ],
        ];
    }

    private function auditCount(
        string $date,
        string $keyword
    ): int {
        try {
            return TransactionLog::query()
                ->whereDate(
                    'created_at',
                    $date
                )
                ->whereRaw(
                    'LOWER(event) LIKE ?',
                    [
                        '%'.mb_strtolower($keyword).'%',
                    ]
                )
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function statusAuditCount(string $date): int
    {
        try {
            return TransactionLog::query()
                ->whereDate(
                    'created_at',
                    $date
                )
                ->where(function ($query): void {
                    $query
                        ->whereRaw(
                            'LOWER(event) LIKE ?',
                            [
                                '%status%',
                            ]
                        )
                        ->orWhere(
                            'event',
                            'superadmin_status_updated'
                        );
                })
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Log penting terbaru untuk dashboard.
     *
     * @return array<int, array<string, mixed>>
     */
    private function recentImportantLogs(): array
    {
        try {
            return TransactionLog::query()
                ->with([
                    'transaction.user',
                    'transaction.game',
                    'transaction.product',
                    'transaction.payment',
                ])
                ->where(function ($query): void {
                    $query
                        ->whereRaw(
                            'LOWER(event) LIKE ?',
                            [
                                '%manual_review%',
                            ]
                        )
                        ->orWhereRaw(
                            'LOWER(event) LIKE ?',
                            [
                                '%midtrans%',
                            ]
                        )
                        ->orWhereRaw(
                            'LOWER(event) LIKE ?',
                            [
                                '%expired%',
                            ]
                        )
                        ->orWhereRaw(
                            'LOWER(event) LIKE ?',
                            [
                                '%failed%',
                            ]
                        )
                        ->orWhereRaw(
                            'LOWER(event) LIKE ?',
                            [
                                '%status%',
                            ]
                        );
                })
                ->latest()
                ->limit(
                    8
                )
                ->get()
                ->map(
                    function (TransactionLog $log): array {
                        $transaction =
                            $log->transaction;

                        return [
                            'id' =>
                                $log->id,

                            'event' =>
                                $log->event,

                            'eventLabel' =>
                                $this->eventLabel(
                                    event:
                                        $log->event
                                ),

                            'message' =>
                                $log->message
                                ?: 'Tidak ada pesan log.',

                            'fromStatus' =>
                                $log->from_status
                                ?: '-',

                            'toStatus' =>
                                $log->to_status
                                ?: '-',

                            'createdAt' =>
                                $this->dateTimeLabel(
                                    value:
                                        $log->created_at
                                ),

                            'invoice' =>
                                $transaction?->invoice_code
                                ?: '-',

                            'customer' =>
                                $transaction?->user?->name
                                ?: (
                                    $transaction?->customer_email
                                    ?: 'Guest'
                                ),

                            'game' =>
                                $transaction?->game?->name
                                ?: '-',

                            'product' =>
                                $transaction?->product?->name
                                ?: '-',

                            'status' =>
                                $transaction?->status
                                ?: '-',

                            'amount' =>
                                $transaction
                                    ? $this->rupiah(
                                        amount:
                                            (float) $transaction->total_price
                                    )
                                    : 'Rp 0',

                            'tone' =>
                                $this->eventTone(
                                    event:
                                        $log->event
                                ),

                            'auditUrl' =>
                                $transaction
                                    ? $this->routeUrl(
                                        name:
                                            'superadmin.transactions.audit.show',
                                        parameters:
                                            $transaction
                                    )
                                    : null,

                            'transactionUrl' =>
                                $transaction
                                    ? $this->routeUrl(
                                        name:
                                            'superadmin.transactions.index',
                                        parameters: [
                                            'search' =>
                                                $transaction->invoice_code,
                                        ]
                                    )
                                    : null,
                        ];
                    }
                )
                ->values()
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    private function tableCount(string $table): int
    {
        try {
            if (! Schema::hasTable($table)) {
                return 0;
            }

            return DB::table(
                $table
            )
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function routeUrl(
        string $name,
        mixed $parameters = []
    ): ?string {
        if (! Route::has($name)) {
            return null;
        }

        return route(
            $name,
            $parameters
        );
    }

    private function eventLabel(?string $event): string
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

    private function eventTone(?string $event): string
    {
        $event =
            mb_strtolower(
                (string) $event
            );

        if (str_contains($event, 'manual_review')) {
            return 'violet';
        }

        if (str_contains($event, 'midtrans')) {
            return 'emerald';
        }

        if (str_contains($event, 'expired')) {
            return 'orange';
        }

        if (str_contains($event, 'failed')) {
            return 'rose';
        }

        if (str_contains($event, 'status')) {
            return 'cyan';
        }

        return 'slate';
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
                'd M Y, H:i'
            )
            .' WIB';
    }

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
}
