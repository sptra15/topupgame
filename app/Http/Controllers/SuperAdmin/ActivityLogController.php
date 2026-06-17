<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CustomerActivityLog;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan halaman global activity logs.
     */
    public function index(Request $request): View
    {
        $filters = [
            'search' =>
                trim(
                    $request
                        ->string('search')
                        ->toString()
                ),

            'source' =>
                strtolower(
                    trim(
                        $request
                            ->string('source')
                            ->toString()
                    )
                ),

            'level' =>
                strtolower(
                    trim(
                        $request
                            ->string('level')
                            ->toString()
                    )
                ),

            'date_from' =>
                trim(
                    $request
                        ->string('date_from')
                        ->toString()
                ),

            'date_to' =>
                trim(
                    $request
                        ->string('date_to')
                        ->toString()
                ),
        ];

        $activityLogs =
            $this->mergedLogs(
                filters:
                    $filters,
            );

        $paginatedLogs =
            $this->paginateCollection(
                items:
                    $activityLogs,

                request:
                    $request,

                perPage:
                    20,
            );

        return view(
            'pages.superadmin.activity-logs.index',
            [
                'title' =>
                    'Global Activity Logs - IBAYSTORE',

                'logs' =>
                    $paginatedLogs,

                'logData' =>
                    collect(
                        $paginatedLogs->items()
                    )
                        ->mapWithKeys(
                            fn (array $log): array => [
                                $log['id'] =>
                                    $log,
                            ]
                        )
                        ->all(),

                'summary' =>
                    $this->summary(
                        logs:
                            $activityLogs,
                    ),

                'filters' =>
                    $filters,

                'sourceOptions' =>
                    $this->sourceOptions(),

                'levelOptions' =>
                    $this->levelOptions(),

                'tableStatus' =>
                    $this->tableStatus(),
            ]
        );
    }

    /**
     * Menggabungkan semua sumber logs.
     *
     * @param array<string, mixed> $filters
     */
    private function mergedLogs(array $filters): Collection
    {
        $source =
            $filters['source']
            ??
            '';

        $logs =
            collect();

        if (
            $source === ''
            ||
            $source === 'customer'
        ) {
            $logs =
                $logs->merge(
                    $this->customerLogs(
                        filters:
                            $filters,
                    )
                );
        }

        if (
            $source === ''
            ||
            $source === 'transaction'
        ) {
            $logs =
                $logs->merge(
                    $this->transactionLogs(
                        filters:
                            $filters,
                    )
                );
        }

        if (
            $source === ''
            ||
            $source === 'system'
        ) {
            $logs =
                $logs
                    ->merge(
                        $this->failedJobLogs(
                            filters:
                                $filters,
                        )
                    )
                    ->merge(
                        $this->laravelFileLogs(
                            filters:
                                $filters,
                        )
                    );
        }

        $logs =
            $this->applyCommonFilters(
                logs:
                    $logs,

                filters:
                    $filters,
            );

        return $logs
            ->sortByDesc(
                fn (array $log): int =>
                    (int) (
                        $log['timestamp']
                        ??
                        0
                    )
            )
            ->values();
    }

    /**
     * Ambil Customer Activity Logs.
     *
     * @param array<string, mixed> $filters
     */
    private function customerLogs(array $filters): Collection
    {
        if (
            ! Schema::hasTable(
                'customer_activity_logs'
            )
        ) {
            return collect();
        }

        try {
            $query =
                CustomerActivityLog::query()
                    ->with([
                        'customer.roles',
                        'actor.roles',
                    ])
                    ->latest('id')
                    ->limit(300);

            $this->applyDateFilterToQuery(
                query:
                    $query,

                filters:
                    $filters,
            );

            $search =
                $filters['search']
                ??
                '';

            if ($search !== '') {
                $keyword =
                    mb_strtolower(
                        $search
                    );

                $query->where(
                    function ($query) use ($keyword): void {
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
                                'customer',
                                function ($query) use ($keyword): void {
                                    $query
                                        ->whereRaw(
                                            'LOWER(name) LIKE ?',
                                            [
                                                '%'.$keyword.'%',
                                            ]
                                        )
                                        ->orWhereRaw(
                                            'LOWER(email) LIKE ?',
                                            [
                                                '%'.$keyword.'%',
                                            ]
                                        );
                                }
                            )
                            ->orWhereHas(
                                'actor',
                                function ($query) use ($keyword): void {
                                    $query
                                        ->whereRaw(
                                            'LOWER(name) LIKE ?',
                                            [
                                                '%'.$keyword.'%',
                                            ]
                                        )
                                        ->orWhereRaw(
                                            'LOWER(email) LIKE ?',
                                            [
                                                '%'.$keyword.'%',
                                            ]
                                        );
                                }
                            );
                    }
                );
            }

            return $query
                ->get()
                ->map(
                    function (CustomerActivityLog $log): array {
                        $customer =
                            $log->customer;

                        $actor =
                            $log->actor;

                        $level =
                            $this->customerLevel(
                                toStatus:
                                    $log->to_status,
                            );

                        return [
                            'id' =>
                                'customer-'.$log->id,

                            'raw_id' =>
                                $log->id,

                            'source' =>
                                'customer',

                            'source_label' =>
                                'Customer',

                            'icon' =>
                                '👥',

                            'level' =>
                                $level,

                            'level_label' =>
                                Str::headline(
                                    $level
                                ),

                            'event' =>
                                $log->event,

                            'event_label' =>
                                $log->eventLabel(),

                            'title' =>
                                $log->eventLabel(),

                            'message' =>
                                $log->message
                                ?: '-',

                            'from_status' =>
                                $log->from_status
                                ?: '-',

                            'from_status_label' =>
                                $log->fromStatusLabel(),

                            'to_status' =>
                                $log->to_status
                                ?: '-',

                            'to_status_label' =>
                                $log->toStatusLabel(),

                            'actor' => [
                                'name' =>
                                    $actor?->name
                                    ?: 'System',

                                'email' =>
                                    $actor?->email
                                    ?: '-',

                                'role' =>
                                    $this->roleLabel(
                                        $actor
                                    ),

                                'initial' =>
                                    $actor?->initials()
                                    ?: 'S',
                            ],

                            'subject' => [
                                'type' =>
                                    'Customer',

                                'name' =>
                                    $customer?->name
                                    ?: 'Deleted Customer',

                                'email' =>
                                    $customer?->email
                                    ?: '-',

                                'status' =>
                                    $customer?->status
                                    ?: '-',

                                'initial' =>
                                    $customer?->initials()
                                    ?: '?',
                            ],

                            'technical' => [
                                'ip_address' =>
                                    $log->ip_address
                                    ?: '-',

                                'user_agent' =>
                                    $log->user_agent
                                    ?: '-',
                            ],

                            'context_json' =>
                                $log->context_json
                                ?: [],

                            'created_at' =>
                                $this->dateTimeLabel(
                                    $log->created_at
                                ),

                            'timestamp' =>
                                $log->created_at
                                    ? $log->created_at->timestamp
                                    : 0,
                        ];
                    }
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Ambil Transaction Logs.
     *
     * @param array<string, mixed> $filters
     */
    private function transactionLogs(array $filters): Collection
    {
        if (
            ! Schema::hasTable(
                'transaction_logs'
            )
        ) {
            return collect();
        }

        try {
            $query =
                TransactionLog::query()
                    ->with([
                        'transaction.user.roles',
                        'transaction.game',
                        'transaction.product',
                        'transaction.paymentMethod',
                    ])
                    ->latest('id')
                    ->limit(300);

            $this->applyDateFilterToQuery(
                query:
                    $query,

                filters:
                    $filters,
            );

            $search =
                $filters['search']
                ??
                '';

            if ($search !== '') {
                $keyword =
                    mb_strtolower(
                        $search
                    );

                $query->where(
                    function ($query) use ($keyword): void {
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
                                function ($query) use ($keyword): void {
                                    $query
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
                                        );
                                }
                            );
                    }
                );
            }

            return $query
                ->get()
                ->map(
                    function (TransactionLog $log): array {
                        $transaction =
                            $log->transaction;

                        $actor =
                            $this->actorFromContext(
                                context:
                                    $log->context_json
                                    ?: [],
                            );

                        $level =
                            $this->transactionLevel(
                                toStatus:
                                    $log->to_status,
                            );

                        return [
                            'id' =>
                                'transaction-'.$log->id,

                            'raw_id' =>
                                $log->id,

                            'source' =>
                                'transaction',

                            'source_label' =>
                                'Transaction',

                            'icon' =>
                                '🧾',

                            'level' =>
                                $level,

                            'level_label' =>
                                Str::headline(
                                    $level
                                ),

                            'event' =>
                                $log->event,

                            'event_label' =>
                                $this->eventLabel(
                                    $log->event
                                ),

                            'title' =>
                                $this->eventLabel(
                                    $log->event
                                ),

                            'message' =>
                                $log->message
                                ?: '-',

                            'from_status' =>
                                $log->from_status
                                ?: '-',

                            'from_status_label' =>
                                $this->statusLabel(
                                    $log->from_status
                                ),

                            'to_status' =>
                                $log->to_status
                                ?: '-',

                            'to_status_label' =>
                                $this->statusLabel(
                                    $log->to_status
                                ),

                            'actor' => [
                                'name' =>
                                    $actor['name']
                                    ??
                                    'System',

                                'email' =>
                                    $actor['email']
                                    ??
                                    '-',

                                'role' =>
                                    $actor['role']
                                    ??
                                    'System',

                                'initial' =>
                                    $this->initials(
                                        $actor['name']
                                        ??
                                        'System'
                                    ),
                            ],

                            'subject' => [
                                'type' =>
                                    'Transaction',

                                'name' =>
                                    $transaction?->invoice_code
                                    ?: 'Deleted Transaction',

                                'email' =>
                                    $transaction?->customer_email
                                    ?: (
                                        $transaction?->user?->email
                                        ?: '-'
                                    ),

                                'status' =>
                                    $transaction?->status
                                    ?: '-',

                                'initial' =>
                                    'TRX',

                                'game' =>
                                    $transaction?->game?->name
                                    ?: '-',

                                'product' =>
                                    $transaction?->product?->name
                                    ?: '-',

                                'payment_method' =>
                                    $transaction?->paymentMethodLabel()
                                    ?: '-',

                                'total_price' =>
                                    $transaction
                                        ? $this->rupiah(
                                            (float) $transaction->total_price
                                        )
                                        : '-',
                            ],

                            'technical' => [
                                'ip_address' =>
                                    data_get(
                                        $log->context_json,
                                        'ip_address',
                                        '-'
                                    ),

                                'user_agent' =>
                                    data_get(
                                        $log->context_json,
                                        'user_agent',
                                        '-'
                                    ),
                            ],

                            'context_json' =>
                                $log->context_json
                                ?: [],

                            'created_at' =>
                                $this->dateTimeLabel(
                                    $log->created_at
                                ),

                            'timestamp' =>
                                $log->created_at
                                    ? $log->created_at->timestamp
                                    : 0,
                        ];
                    }
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Ambil Failed Jobs sebagai system logs.
     *
     * @param array<string, mixed> $filters
     */
    private function failedJobLogs(array $filters): Collection
    {
        if (
            ! Schema::hasTable(
                'failed_jobs'
            )
        ) {
            return collect();
        }

        try {
            $query =
                DB::table(
                    'failed_jobs'
                )
                    ->orderByDesc(
                        'id'
                    )
                    ->limit(
                        100
                    );

            $dateFrom =
                $filters['date_from']
                ??
                '';

            $dateTo =
                $filters['date_to']
                ??
                '';

            if ($dateFrom !== '') {
                $query->whereDate(
                    'failed_at',
                    '>=',
                    $dateFrom
                );
            }

            if ($dateTo !== '') {
                $query->whereDate(
                    'failed_at',
                    '<=',
                    $dateTo
                );
            }

            $search =
                $filters['search']
                ??
                '';

            if ($search !== '') {
                $keyword =
                    mb_strtolower(
                        $search
                    );

                $query->where(
                    function ($query) use ($keyword): void {
                        $query
                            ->whereRaw(
                                'LOWER(queue) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(connection) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(exception) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(payload) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            );
                    }
                );
            }

            return $query
                ->get()
                ->map(
                    function ($failedJob): array {
                        $payload =
                            $this->decodeJson(
                                $failedJob->payload
                                ??
                                null
                            );

                        $exception =
                            (string) (
                                $failedJob->exception
                                ??
                                ''
                            );

                        $failedAt =
                            $this->parseDate(
                                $failedJob->failed_at
                                ??
                                null
                            );

                        $displayName =
                            data_get(
                                $payload,
                                'displayName'
                            );

                        $jobName =
                            $displayName
                                ? class_basename(
                                    $displayName
                                )
                                : class_basename(
                                    (string) data_get(
                                        $payload,
                                        'job',
                                        'Failed Job'
                                    )
                                );

                        return [
                            'id' =>
                                'failed-job-'.$failedJob->id,

                            'raw_id' =>
                                $failedJob->id,

                            'source' =>
                                'system',

                            'source_label' =>
                                'System',

                            'icon' =>
                                '🚨',

                            'level' =>
                                'danger',

                            'level_label' =>
                                'Danger',

                            'event' =>
                                'failed_job',

                            'event_label' =>
                                'Failed Job',

                            'title' =>
                                $jobName,

                            'message' =>
                                $this->exceptionTitle(
                                    exception:
                                        $exception,
                                ),

                            'from_status' =>
                                '-',

                            'from_status_label' =>
                                '-',

                            'to_status' =>
                                'failed',

                            'to_status_label' =>
                                'Failed',

                            'actor' => [
                                'name' =>
                                    'Queue Worker',

                                'email' =>
                                    '-',

                                'role' =>
                                    'System',

                                'initial' =>
                                    'QW',
                            ],

                            'subject' => [
                                'type' =>
                                    'Failed Job',

                                'name' =>
                                    $jobName,

                                'email' =>
                                    '-',

                                'status' =>
                                    'failed',

                                'initial' =>
                                    'JOB',

                                'queue' =>
                                    $failedJob->queue
                                    ??
                                    '-',

                                'connection' =>
                                    $failedJob->connection
                                    ??
                                    '-',

                                'uuid' =>
                                    $failedJob->uuid
                                    ??
                                    '-',
                            ],

                            'technical' => [
                                'ip_address' =>
                                    '-',

                                'user_agent' =>
                                    '-',
                            ],

                            'context_json' => [
                                'queue' =>
                                    $failedJob->queue
                                    ??
                                    null,

                                'connection' =>
                                    $failedJob->connection
                                    ??
                                    null,

                                'uuid' =>
                                    $failedJob->uuid
                                    ??
                                    null,

                                'payload' =>
                                    $payload,

                                'exception_preview' =>
                                    Str::limit(
                                        $exception,
                                        1000
                                    ),
                            ],

                            'created_at' =>
                                $this->dateTimeLabel(
                                    $failedAt
                                ),

                            'timestamp' =>
                                $failedAt
                                    ? $failedAt->timestamp
                                    : 0,
                        ];
                    }
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Ambil sebagian Laravel log file sebagai system logs.
     *
     * @param array<string, mixed> $filters
     */
    private function laravelFileLogs(array $filters): Collection
    {
        $logPath =
            storage_path(
                'logs/laravel.log'
            );

        if (
            ! File::exists(
                $logPath
            )
        ) {
            return collect();
        }

        try {
            $size =
                File::size(
                    $logPath
                );

            $readBytes =
                min(
                    $size,
                    250000
                );

            $handle =
                fopen(
                    $logPath,
                    'rb'
                );

            if (! $handle) {
                return collect();
            }

            if ($size > $readBytes) {
                fseek(
                    $handle,
                    -$readBytes,
                    SEEK_END
                );
            }

            $content =
                stream_get_contents(
                    $handle
                );

            fclose(
                $handle
            );

            if (! is_string($content)) {
                return collect();
            }

            $lines =
                collect(
                    preg_split(
                        '/\r\n|\r|\n/',
                        $content
                    )
                    ?:
                    []
                );

            $entries =
                collect();

            foreach ($lines as $line) {
                $line =
                    trim(
                        (string) $line
                    );

                if ($line === '') {
                    continue;
                }

                if (
                    ! preg_match(
                        '/^\[(.*?)\]\s+([a-zA-Z0-9_-]+)\.([A-Z]+):\s+(.*)$/',
                        $line,
                        $matches
                    )
                ) {
                    continue;
                }

                $date =
                    $this->parseDate(
                        $matches[1]
                        ??
                        null
                    );

                $channel =
                    $matches[2]
                    ??
                    'local';

                $rawLevel =
                    strtoupper(
                        $matches[3]
                        ??
                        'INFO'
                    );

                $message =
                    $matches[4]
                    ??
                    '-';

                $level =
                    $this->laravelLogLevel(
                        rawLevel:
                            $rawLevel,
                    );

                $entries->push([
                    'id' =>
                        'laravel-log-'
                        .md5(
                            $line
                        ),

                    'raw_id' =>
                        md5(
                            $line
                        ),

                    'source' =>
                        'system',

                    'source_label' =>
                        'System',

                    'icon' =>
                        match ($level) {
                            'danger' =>
                                '🚨',

                            'warning' =>
                                '⚠️',

                            'success' =>
                                '✅',

                            default =>
                                '📜',
                        },

                    'level' =>
                        $level,

                    'level_label' =>
                        Str::headline(
                            $level
                        ),

                    'event' =>
                        'laravel_log',

                    'event_label' =>
                        'Laravel Log',

                    'title' =>
                        $rawLevel.' Log',

                    'message' =>
                        Str::limit(
                            $message,
                            1000
                        ),

                    'from_status' =>
                        '-',

                    'from_status_label' =>
                        '-',

                    'to_status' =>
                        strtolower(
                            $rawLevel
                        ),

                    'to_status_label' =>
                        $rawLevel,

                    'actor' => [
                        'name' =>
                            'Laravel',

                        'email' =>
                            '-',

                        'role' =>
                            'System',

                        'initial' =>
                            'LV',
                    ],

                    'subject' => [
                        'type' =>
                            'Application Log',

                        'name' =>
                            $channel.'.'.$rawLevel,

                        'email' =>
                            '-',

                        'status' =>
                            strtolower(
                                $rawLevel
                            ),

                        'initial' =>
                            'LOG',
                    ],

                    'technical' => [
                        'ip_address' =>
                            '-',

                        'user_agent' =>
                            '-',
                    ],

                    'context_json' => [
                        'channel' =>
                            $channel,

                        'level' =>
                            $rawLevel,

                        'raw_line' =>
                            $line,

                        'file' =>
                            $logPath,
                    ],

                    'created_at' =>
                        $this->dateTimeLabel(
                            $date
                        ),

                    'timestamp' =>
                        $date
                            ? $date->timestamp
                            : 0,
                ]);
            }

            return $entries
                ->sortByDesc(
                    'timestamp'
                )
                ->values()
                ->take(
                    80
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Terapkan filter umum pada collection.
     *
     * @param array<string, mixed> $filters
     */
    private function applyCommonFilters(
        Collection $logs,
        array $filters
    ): Collection {
        $level =
            $filters['level']
            ??
            '';

        if ($level !== '') {
            $logs =
                $logs->filter(
                    fn (array $log): bool =>
                        (
                            $log['level']
                            ??
                            ''
                        )
                        ===
                        $level
                );
        }

        $dateFrom =
            $filters['date_from']
            ??
            '';

        $dateTo =
            $filters['date_to']
            ??
            '';

        if ($dateFrom !== '') {
            $fromTimestamp =
                Carbon::parse(
                    $dateFrom
                )
                    ->startOfDay()
                    ->timestamp;

            $logs =
                $logs->filter(
                    fn (array $log): bool =>
                        (int) (
                            $log['timestamp']
                            ??
                            0
                        )
                        >=
                        $fromTimestamp
                );
        }

        if ($dateTo !== '') {
            $toTimestamp =
                Carbon::parse(
                    $dateTo
                )
                    ->endOfDay()
                    ->timestamp;

            $logs =
                $logs->filter(
                    fn (array $log): bool =>
                        (int) (
                            $log['timestamp']
                            ??
                            0
                        )
                        <=
                        $toTimestamp
                );
        }

        return $logs
            ->values();
    }

    /**
     * Terapkan filter tanggal ke query Eloquent.
     *
     * @param array<string, mixed> $filters
     */
    private function applyDateFilterToQuery(
        mixed $query,
        array $filters
    ): void {
        $dateFrom =
            $filters['date_from']
            ??
            '';

        $dateTo =
            $filters['date_to']
            ??
            '';

        if ($dateFrom !== '') {
            $query->whereDate(
                'created_at',
                '>=',
                $dateFrom
            );
        }

        if ($dateTo !== '') {
            $query->whereDate(
                'created_at',
                '<=',
                $dateTo
            );
        }
    }

    /**
     * Paginasi collection manual.
     */
    private function paginateCollection(
        Collection $items,
        Request $request,
        int $perPage = 20
    ): LengthAwarePaginator {
        $page =
            LengthAwarePaginator::resolveCurrentPage();

        $itemsForCurrentPage =
            $items
                ->forPage(
                    $page,
                    $perPage
                )
                ->values();

        return new LengthAwarePaginator(
            items:
                $itemsForCurrentPage,

            total:
                $items->count(),

            perPage:
                $perPage,

            currentPage:
                $page,

            options: [
                'path' =>
                    $request->url(),

                'query' =>
                    $request->query(),
            ],
        );
    }

    /**
     * Ringkasan global activity logs.
     */
    private function summary(Collection $logs): array
    {
        return [
            'total' =>
                $logs->count(),

            'customer' =>
                $logs
                    ->where(
                        'source',
                        'customer'
                    )
                    ->count(),

            'transaction' =>
                $logs
                    ->where(
                        'source',
                        'transaction'
                    )
                    ->count(),

            'system' =>
                $logs
                    ->where(
                        'source',
                        'system'
                    )
                    ->count(),

            'success' =>
                $logs
                    ->where(
                        'level',
                        'success'
                    )
                    ->count(),

            'info' =>
                $logs
                    ->where(
                        'level',
                        'info'
                    )
                    ->count(),

            'warning' =>
                $logs
                    ->where(
                        'level',
                        'warning'
                    )
                    ->count(),

            'danger' =>
                $logs
                    ->where(
                        'level',
                        'danger'
                    )
                    ->count(),

            'latest_activity' =>
                $logs
                    ->sortByDesc(
                        'timestamp'
                    )
                    ->first()['created_at']
                    ??
                    '-',
        ];
    }

    /**
     * Status tabel sumber log.
     */
    private function tableStatus(): array
    {
        return [
            'customer_activity_logs' =>
                Schema::hasTable(
                    'customer_activity_logs'
                ),

            'transaction_logs' =>
                Schema::hasTable(
                    'transaction_logs'
                ),

            'failed_jobs' =>
                Schema::hasTable(
                    'failed_jobs'
                ),

            'laravel_log_file' =>
                File::exists(
                    storage_path(
                        'logs/laravel.log'
                    )
                ),
        ];
    }

    /**
     * Opsi sumber log.
     */
    private function sourceOptions(): array
    {
        return [
            'customer' =>
                'Customer',

            'transaction' =>
                'Transaction',

            'system' =>
                'System',
        ];
    }

    /**
     * Opsi level log.
     */
    private function levelOptions(): array
    {
        return [
            'success' =>
                'Success',

            'info' =>
                'Info',

            'warning' =>
                'Warning',

            'danger' =>
                'Danger',
        ];
    }

    /**
     * Level dari status customer.
     */
    private function customerLevel(?string $toStatus): string
    {
        return match ($toStatus) {
            'active' =>
                'success',

            'inactive' =>
                'warning',

            'suspended' =>
                'danger',

            default =>
                'info',
        };
    }

    /**
     * Level dari status transaksi.
     */
    private function transactionLevel(?string $toStatus): string
    {
        return match ($toStatus) {
            Transaction::STATUS_SUCCESS,
            Transaction::STATUS_PAID =>
                'success',

            Transaction::STATUS_PROCESSING,
            Transaction::STATUS_PENDING =>
                'info',

            Transaction::STATUS_EXPIRED,
            Transaction::STATUS_CANCELLED =>
                'warning',

            Transaction::STATUS_FAILED,
            Transaction::STATUS_REFUNDED =>
                'danger',

            default =>
                'info',
        };
    }

    /**
     * Level dari log Laravel.
     */
    private function laravelLogLevel(string $rawLevel): string
    {
        return match (strtoupper($rawLevel)) {
            'EMERGENCY',
            'ALERT',
            'CRITICAL',
            'ERROR' =>
                'danger',

            'WARNING' =>
                'warning',

            'NOTICE',
            'INFO',
            'DEBUG' =>
                'info',

            default =>
                'info',
        };
    }

    /**
     * Label status umum.
     */
    private function statusLabel(?string $status): string
    {
        if (
            $status === null
            ||
            $status === ''
        ) {
            return '-';
        }

        return Str::headline(
            str_replace(
                '_',
                ' ',
                $status
            )
        );
    }

    /**
     * Label event umum.
     */
    private function eventLabel(?string $event): string
    {
        if (
            $event === null
            ||
            $event === ''
        ) {
            return '-';
        }

        return Str::headline(
            str_replace(
                '_',
                ' ',
                $event
            )
        );
    }

    /**
     * Ambil actor dari context_json transaction log.
     *
     * @param array<string, mixed> $context
     *
     * @return array<string, string>
     */
    private function actorFromContext(array $context): array
    {
        $possiblePaths = [
            'actor',
            'admin',
            'super_admin',
            'user',
            'created_by',
        ];

        foreach ($possiblePaths as $path) {
            $data =
                data_get(
                    $context,
                    $path
                );

            if (
                is_array($data)
                &&
                (
                    filled(
                        $data['name']
                        ??
                        null
                    )
                    ||
                    filled(
                        $data['email']
                        ??
                        null
                    )
                )
            ) {
                return [
                    'name' =>
                        (string) (
                            $data['name']
                            ??
                            'System'
                        ),

                    'email' =>
                        (string) (
                            $data['email']
                            ??
                            '-'
                        ),

                    'role' =>
                        (string) (
                            $data['role']
                            ??
                            'System'
                        ),
                ];
            }
        }

        return [
            'name' =>
                'System',

            'email' =>
                '-',

            'role' =>
                'System',
        ];
    }

    /**
     * Decode JSON aman.
     *
     * @return array<string, mixed>
     */
    private function decodeJson(mixed $json): array
    {
        if (
            ! is_string(
                $json
            )
            ||
            trim(
                $json
            )
            ===
            ''
        ) {
            return [];
        }

        try {
            $decoded =
                json_decode(
                    $json,
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );

            return is_array(
                $decoded
            )
                ? $decoded
                : [];
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Judul exception failed job.
     */
    private function exceptionTitle(string $exception): string
    {
        $exception =
            trim(
                $exception
            );

        if ($exception === '') {
            return 'Failed job without exception message.';
        }

        $firstLine =
            Str::before(
                $exception,
                PHP_EOL
            );

        return Str::limit(
            $firstLine,
            300
        );
    }

    /**
     * Role label user.
     */
    private function roleLabel(mixed $user): string
    {
        if (! $user) {
            return 'System';
        }

        try {
            $role =
                $user
                    ->roles
                    ->pluck(
                        'name'
                    )
                    ->first();

            return $role
                ? Str::headline(
                    $role
                )
                : '-';
        } catch (Throwable) {
            return '-';
        }
    }

    /**
     * Initial nama.
     */
    private function initials(string $name): string
    {
        return Str::of(
            $name
        )
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(
                fn (string $word): string =>
                    Str::upper(
                        Str::substr(
                            $word,
                            0,
                            1
                        )
                    )
            )
            ->implode('');
    }

    /**
     * Parse tanggal aman.
     */
    private function parseDate(mixed $value): ?Carbon
    {
        if (
            $value === null
            ||
            $value === ''
        ) {
            return null;
        }

        try {
            return Carbon::parse(
                $value
            );
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Format tanggal waktu.
     */
    private function dateTimeLabel(mixed $value): string
    {
        if (
            $value === null
            ||
            $value === ''
        ) {
            return '-';
        }

        try {
            return Carbon::parse(
                $value
            )
                ->timezone(
                    'Asia/Jakarta'
                )
                ->translatedFormat(
                    'd F Y, H:i:s'
                )
                .' WIB';
        } catch (Throwable) {
            return '-';
        }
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
}