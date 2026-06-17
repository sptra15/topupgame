<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CustomerActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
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

class SecurityLogController extends Controller
{
    /**
     * Role customer yang tidak masuk panel admin.
     *
     * @var array<int, string>
     */
    private const CUSTOMER_ROLES = [
        'user',
        'member',
    ];

    /**
     * Keyword yang dianggap berhubungan dengan keamanan.
     *
     * @var array<int, string>
     */
    private const SECURITY_KEYWORDS = [
        'auth',
        'authentication',
        'authorization',
        'authorize',
        'unauthenticated',
        'unauthorized',
        'forbidden',
        'permission',
        'role',
        'guard',
        'login',
        'logout',
        'password',
        'token',
        'csrf',
        'session',
        'sanctum',
        'throttle',
        'rate limit',
        '403',
        '419',
        '401',
        'suspended',
        'inactive',
        'blocked',
    ];

    /**
     * Menampilkan halaman Security Logs.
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

            'type' =>
                strtolower(
                    trim(
                        $request
                            ->string('type')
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

            'role' =>
                strtolower(
                    trim(
                        $request
                            ->string('role')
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

        $securityLogs =
            $this->mergedSecurityLogs(
                filters:
                    $filters,
            );

        $paginatedLogs =
            $this->paginateCollection(
                items:
                    $securityLogs,

                request:
                    $request,

                perPage:
                    20,
            );

        return view(
            'pages.superadmin.security-logs.index',
            [
                'title' =>
                    'Security Logs - IBAYSTORE',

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
                            $securityLogs,
                    ),

                'securityOverview' =>
                    $this->securityOverview(),

                'filters' =>
                    $filters,

                'typeOptions' =>
                    $this->typeOptions(),

                'levelOptions' =>
                    $this->levelOptions(),

                'roleOptions' =>
                    $this->roleOptions(),

                'sourceStatus' =>
                    $this->sourceStatus(),
            ]
        );
    }

    /**
     * Gabungkan semua sumber security logs.
     *
     * @param array<string, mixed> $filters
     */
    private function mergedSecurityLogs(array $filters): Collection
    {
        $type =
            $filters['type']
            ??
            '';

        $logs =
            collect();

        if (
            $type === ''
            ||
            $type === 'admin_account'
        ) {
            $logs =
                $logs->merge(
                    $this->adminAccountLogs(
                        filters:
                            $filters,
                    )
                );
        }

        if (
            $type === ''
            ||
            $type === 'customer_security'
        ) {
            $logs =
                $logs->merge(
                    $this->customerSecurityLogs(
                        filters:
                            $filters,
                    )
                );
        }

        if (
            $type === ''
            ||
            $type === 'failed_job'
        ) {
            $logs =
                $logs->merge(
                    $this->failedJobSecurityLogs(
                        filters:
                            $filters,
                    )
                );
        }

        if (
            $type === ''
            ||
            $type === 'laravel_log'
        ) {
            $logs =
                $logs->merge(
                    $this->laravelSecurityLogs(
                        filters:
                            $filters,
                    )
                );
        }

        if (
            $type === ''
            ||
            $type === 'configuration'
        ) {
            $logs =
                $logs->merge(
                    $this->configurationSecurityLogs()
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
     * Log akun admin dan super admin.
     *
     * @param array<string, mixed> $filters
     */
    private function adminAccountLogs(array $filters): Collection
    {
        if (
            ! Schema::hasTable(
                'users'
            )
        ) {
            return collect();
        }

        try {
            $query =
                User::query()
                    ->with([
                        'roles',
                    ])
                    ->whereHas(
                        'roles',
                        function (Builder $query): void {
                            $query->whereNotIn(
                                'name',
                                self::CUSTOMER_ROLES
                            );
                        }
                    )
                    ->latest('updated_at')
                    ->limit(200);

            $role =
                $filters['role']
                ??
                '';

            if ($role !== '') {
                $query->whereHas(
                    'roles',
                    function (Builder $query) use ($role): void {
                        $query->where(
                            'name',
                            $role
                        );
                    }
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
                    function (Builder $query) use ($keyword): void {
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

                        if (
                            Schema::hasColumn(
                                'users',
                                'admin_code'
                            )
                        ) {
                            $query->orWhereRaw(
                                'LOWER(COALESCE(admin_code, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            );
                        }

                        if (
                            Schema::hasColumn(
                                'users',
                                'last_login_ip'
                            )
                        ) {
                            $query->orWhereRaw(
                                'LOWER(COALESCE(last_login_ip, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            );
                        }
                    }
                );
            }

            $this->applyDateFilterToUserQuery(
                query:
                    $query,

                filters:
                    $filters,
            );

            return $query
                ->get()
                ->map(
                    function (User $user): array {
                        $roles =
                            $user
                                ->roles
                                ->pluck(
                                    'name'
                                )
                                ->values()
                                ->all();

                        $roleLabel =
                            collect($roles)
                                ->map(
                                    fn (string $role): string =>
                                        Str::headline(
                                            $role
                                        )
                                )
                                ->implode(', ');

                        $status =
                            $user->status
                            ?: 'active';

                        $level =
                            match ($status) {
                                'active' =>
                                    'success',

                                'inactive' =>
                                    'warning',

                                'suspended' =>
                                    'danger',

                                default =>
                                    'info',
                            };

                        $timestampSource =
                            $user->last_login_at
                            ??
                            $user->updated_at
                            ??
                            $user->created_at;

                        return [
                            'id' =>
                                'admin-account-'.$user->id,

                            'raw_id' =>
                                $user->id,

                            'type' =>
                                'admin_account',

                            'type_label' =>
                                'Admin Account',

                            'source' =>
                                'users',

                            'source_label' =>
                                'Users Table',

                            'icon' =>
                                $user->hasRole('super_admin')
                                    ? '👑'
                                    : '🛡️',

                            'level' =>
                                $level,

                            'level_label' =>
                                Str::headline(
                                    $level
                                ),

                            'title' =>
                                $user->hasRole('super_admin')
                                    ? 'Super Admin Account'
                                    : 'Admin Account',

                            'event' =>
                                'admin_account_snapshot',

                            'event_label' =>
                                'Admin Account Snapshot',

                            'message' =>
                                $this->adminAccountMessage(
                                    user:
                                        $user,

                                    roleLabel:
                                        $roleLabel,
                                ),

                            'actor' => [
                                'name' =>
                                    'System Scanner',

                                'email' =>
                                    '-',

                                'role' =>
                                    'System',

                                'initial' =>
                                    'SS',
                            ],

                            'subject' => [
                                'type' =>
                                    'Admin Account',

                                'name' =>
                                    $user->name,

                                'email' =>
                                    $user->email,

                                'status' =>
                                    Str::headline(
                                        $status
                                    ),

                                'role' =>
                                    $roleLabel
                                    ?: '-',

                                'initial' =>
                                    $user->initials(),

                                'admin_code' =>
                                    $user->admin_code
                                    ??
                                    '-',

                                'department' =>
                                    $user->admin_department
                                    ??
                                    '-',
                            ],

                            'security' => [
                                'last_login_at' =>
                                    $this->dateTimeLabel(
                                        $user->last_login_at
                                        ??
                                        null
                                    ),

                                'last_login_ip' =>
                                    $user->last_login_ip
                                    ??
                                    '-',

                                'email_verified_at' =>
                                    $this->dateTimeLabel(
                                        $user->email_verified_at
                                        ??
                                        null
                                    ),

                                'created_at' =>
                                    $this->dateTimeLabel(
                                        $user->created_at
                                    ),

                                'updated_at' =>
                                    $this->dateTimeLabel(
                                        $user->updated_at
                                    ),
                            ],

                            'technical' => [
                                'ip_address' =>
                                    $user->last_login_ip
                                    ??
                                    '-',

                                'user_agent' =>
                                    '-',
                            ],

                            'context_json' => [
                                'user_id' =>
                                    $user->id,

                                'name' =>
                                    $user->name,

                                'email' =>
                                    $user->email,

                                'roles' =>
                                    $roles,

                                'status' =>
                                    $status,

                                'admin_code' =>
                                    $user->admin_code
                                    ??
                                    null,

                                'admin_department' =>
                                    $user->admin_department
                                    ??
                                    null,

                                'is_primary_super_admin' =>
                                    (bool) (
                                        $user->is_primary_super_admin
                                        ??
                                        false
                                    ),
                            ],

                            'created_at' =>
                                $this->dateTimeLabel(
                                    $timestampSource
                                ),

                            'timestamp' =>
                                $timestampSource
                                    ? Carbon::parse(
                                        $timestampSource
                                    )->timestamp
                                    : 0,
                        ];
                    }
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Log customer yang berhubungan dengan security.
     *
     * @param array<string, mixed> $filters
     */
    private function customerSecurityLogs(array $filters): Collection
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
                    ->where(
                        function (Builder $query): void {
                            $query
                                ->whereIn(
                                    'to_status',
                                    [
                                        'inactive',
                                        'suspended',
                                    ]
                                )
                                ->orWhereIn(
                                    'from_status',
                                    [
                                        'inactive',
                                        'suspended',
                                    ]
                                );
                        }
                    )
                    ->latest('id')
                    ->limit(300);

            $this->applyDateFilterToQuery(
                query:
                    $query,

                filters:
                    $filters,

                column:
                    'created_at',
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
                    function (Builder $query) use ($keyword): void {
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
                                function (Builder $query) use ($keyword): void {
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
                                function (Builder $query) use ($keyword): void {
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
                        $level =
                            $log->to_status === 'suspended'
                                ? 'danger'
                                : 'warning';

                        return [
                            'id' =>
                                'customer-security-'.$log->id,

                            'raw_id' =>
                                $log->id,

                            'type' =>
                                'customer_security',

                            'type_label' =>
                                'Customer Security',

                            'source' =>
                                'customer_activity_logs',

                            'source_label' =>
                                'Customer Activity Logs',

                            'icon' =>
                                $log->to_status === 'suspended'
                                    ? '🚫'
                                    : '👥',

                            'level' =>
                                $level,

                            'level_label' =>
                                Str::headline(
                                    $level
                                ),

                            'title' =>
                                $log->to_status === 'suspended'
                                    ? 'Customer Suspended'
                                    : 'Customer Status Changed',

                            'event' =>
                                $log->event,

                            'event_label' =>
                                $log->eventLabel(),

                            'message' =>
                                $log->message
                                ?: '-',

                            'actor' => [
                                'name' =>
                                    $log->actorName(),

                                'email' =>
                                    $log->actorEmail(),

                                'role' =>
                                    $this->roleLabel(
                                        $log->actor
                                    ),

                                'initial' =>
                                    $log->actor?->initials()
                                    ?: 'S',
                            ],

                            'subject' => [
                                'type' =>
                                    'Customer',

                                'name' =>
                                    $log->customer?->name
                                    ?: 'Deleted Customer',

                                'email' =>
                                    $log->customer?->email
                                    ?: '-',

                                'status' =>
                                    $log->customer?->status
                                    ?: '-',

                                'role' =>
                                    $this->roleLabel(
                                        $log->customer
                                    ),

                                'initial' =>
                                    $log->customer?->initials()
                                    ?: '?',
                            ],

                            'security' => [
                                'from_status' =>
                                    $log->fromStatusLabel(),

                                'to_status' =>
                                    $log->toStatusLabel(),

                                'action_ip' =>
                                    $log->ip_address
                                    ?: '-',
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
     * Failed jobs yang berhubungan dengan security.
     *
     * @param array<string, mixed> $filters
     */
    private function failedJobSecurityLogs(array $filters): Collection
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
                        200
                    );

            $this->applyDateFilterToQuery(
                query:
                    $query,

                filters:
                    $filters,

                column:
                    'failed_at',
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
                ->filter(
                    function ($failedJob): bool {
                        $text =
                            mb_strtolower(
                                (
                                    (string) (
                                        $failedJob->exception
                                        ??
                                        ''
                                    )
                                )
                                .' '
                                .(
                                    (string) (
                                        $failedJob->payload
                                        ??
                                        ''
                                    )
                                )
                                .' '
                                .(
                                    (string) (
                                        $failedJob->queue
                                        ??
                                        ''
                                    )
                                )
                            );

                        return $this->containsSecurityKeyword(
                            text:
                                $text,
                        );
                    }
                )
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
                                'security-failed-job-'.$failedJob->id,

                            'raw_id' =>
                                $failedJob->id,

                            'type' =>
                                'failed_job',

                            'type_label' =>
                                'Failed Job',

                            'source' =>
                                'failed_jobs',

                            'source_label' =>
                                'Failed Jobs',

                            'icon' =>
                                '🚨',

                            'level' =>
                                'danger',

                            'level_label' =>
                                'Danger',

                            'title' =>
                                'Security Related Failed Job',

                            'event' =>
                                'security_failed_job',

                            'event_label' =>
                                'Security Failed Job',

                            'message' =>
                                $this->exceptionTitle(
                                    exception:
                                        $exception,
                                ),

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

                                'role' =>
                                    'System',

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

                            'security' => [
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
                                        1200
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
                )
                ->values();
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Laravel log entries yang berhubungan dengan security.
     *
     * @param array<string, mixed> $filters
     */
    private function laravelSecurityLogs(array $filters): Collection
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
                    350000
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
                    ! $this->containsSecurityKeyword(
                        text:
                            mb_strtolower(
                                $line
                            ),
                    )
                ) {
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
                        'security-laravel-log-'
                        .md5(
                            $line
                        ),

                    'raw_id' =>
                        md5(
                            $line
                        ),

                    'type' =>
                        'laravel_log',

                    'type_label' =>
                        'Laravel Log',

                    'source' =>
                        'laravel.log',

                    'source_label' =>
                        'Laravel Log File',

                    'icon' =>
                        match ($level) {
                            'danger' =>
                                '🚨',

                            'warning' =>
                                '⚠️',

                            default =>
                                '📜',
                        },

                    'level' =>
                        $level,

                    'level_label' =>
                        Str::headline(
                            $level
                        ),

                    'title' =>
                        'Laravel Security Log',

                    'event' =>
                        'laravel_security_log',

                    'event_label' =>
                        'Laravel Security Log',

                    'message' =>
                        Str::limit(
                            $message,
                            1000
                        ),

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

                        'role' =>
                            'System',

                        'initial' =>
                            'LOG',
                    ],

                    'security' => [
                        'channel' =>
                            $channel,

                        'level' =>
                            $rawLevel,

                        'file' =>
                            $logPath,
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
                    120
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Log konfigurasi keamanan.
     */
    private function configurationSecurityLogs(): Collection
    {
        $now =
            now();

        $appEnv =
            (string) config(
                'app.env'
            );

        $appDebug =
            (bool) config(
                'app.debug'
            );

        $appKey =
            (string) config(
                'app.key'
            );

        $sessionSecure =
            (bool) config(
                'session.secure'
            );

        $sessionSameSite =
            (string) config(
                'session.same_site'
            );

        $isProduction =
            $appEnv === 'production';

        $items = [
            [
                'key' =>
                    'app_env',

                'title' =>
                    'Application Environment',

                'message' =>
                    'APP_ENV saat ini adalah '.$appEnv.'.',

                'level' =>
                    $isProduction
                        ? 'success'
                        : 'warning',

                'value' =>
                    $appEnv,

                'recommendation' =>
                    $isProduction
                        ? 'Environment sudah production.'
                        : 'Untuk server public/production, gunakan APP_ENV=production.',
            ],
            [
                'key' =>
                    'app_debug',

                'title' =>
                    'Debug Mode',

                'message' =>
                    $appDebug
                        ? 'APP_DEBUG masih aktif.'
                        : 'APP_DEBUG sudah nonaktif.',

                'level' =>
                    $appDebug && $isProduction
                        ? 'danger'
                        : (
                            $appDebug
                                ? 'warning'
                                : 'success'
                        ),

                'value' =>
                    $appDebug
                        ? 'true'
                        : 'false',

                'recommendation' =>
                    $appDebug
                        ? 'Matikan APP_DEBUG=false sebelum production agar detail error tidak bocor.'
                        : 'Debug mode aman.',
            ],
            [
                'key' =>
                    'app_key',

                'title' =>
                    'Application Key',

                'message' =>
                    filled(
                        $appKey
                    )
                        ? 'APP_KEY sudah tersedia.'
                        : 'APP_KEY belum tersedia.',

                'level' =>
                    filled(
                        $appKey
                    )
                        ? 'success'
                        : 'danger',

                'value' =>
                    filled(
                        $appKey
                    )
                        ? 'configured'
                        : 'missing',

                'recommendation' =>
                    filled(
                        $appKey
                    )
                        ? 'APP_KEY sudah dikonfigurasi.'
                        : 'Jalankan php artisan key:generate.',
            ],
            [
                'key' =>
                    'session_secure',

                'title' =>
                    'Session Secure Cookie',

                'message' =>
                    $sessionSecure
                        ? 'SESSION_SECURE_COOKIE aktif.'
                        : 'SESSION_SECURE_COOKIE belum aktif.',

                'level' =>
                    $isProduction && ! $sessionSecure
                        ? 'warning'
                        : 'success',

                'value' =>
                    $sessionSecure
                        ? 'true'
                        : 'false',

                'recommendation' =>
                    $isProduction && ! $sessionSecure
                        ? 'Untuk HTTPS production, aktifkan SESSION_SECURE_COOKIE=true.'
                        : 'Session secure cookie sesuai kondisi environment.',
            ],
            [
                'key' =>
                    'session_same_site',

                'title' =>
                    'Session SameSite',

                'message' =>
                    filled(
                        $sessionSameSite
                    )
                        ? 'SESSION_SAME_SITE bernilai '.$sessionSameSite.'.'
                        : 'SESSION_SAME_SITE belum dikonfigurasi.',

                'level' =>
                    filled(
                        $sessionSameSite
                    )
                        ? 'success'
                        : 'warning',

                'value' =>
                    $sessionSameSite
                    ?: '-',

                'recommendation' =>
                    filled(
                        $sessionSameSite
                    )
                        ? 'SameSite cookie sudah dikonfigurasi.'
                        : 'Gunakan nilai lax/strict sesuai kebutuhan aplikasi.',
            ],
        ];

        return collect($items)
            ->map(
                function (array $item) use ($now): array {
                    return [
                        'id' =>
                            'security-config-'.$item['key'],

                        'raw_id' =>
                            $item['key'],

                        'type' =>
                            'configuration',

                        'type_label' =>
                            'Configuration',

                        'source' =>
                            'config',

                        'source_label' =>
                            'Laravel Config',

                        'icon' =>
                            match ($item['level']) {
                                'danger' =>
                                    '🚨',

                                'warning' =>
                                    '⚠️',

                                'success' =>
                                    '✅',

                                default =>
                                    '⚙️',
                            },

                        'level' =>
                            $item['level'],

                        'level_label' =>
                            Str::headline(
                                $item['level']
                            ),

                        'title' =>
                            $item['title'],

                        'event' =>
                            'security_configuration_check',

                        'event_label' =>
                            'Security Configuration Check',

                        'message' =>
                            $item['message'],

                        'actor' => [
                            'name' =>
                                'System Scanner',

                            'email' =>
                                '-',

                            'role' =>
                                'System',

                            'initial' =>
                                'SS',
                        ],

                        'subject' => [
                            'type' =>
                                'Configuration',

                            'name' =>
                                $item['title'],

                            'email' =>
                                '-',

                            'status' =>
                                $item['value'],

                            'role' =>
                                'System',

                            'initial' =>
                                'CFG',
                        ],

                        'security' => [
                            'value' =>
                                $item['value'],

                            'recommendation' =>
                                $item['recommendation'],
                        ],

                        'technical' => [
                            'ip_address' =>
                                '-',

                            'user_agent' =>
                                '-',
                        ],

                        'context_json' => [
                            'key' =>
                                $item['key'],

                            'value' =>
                                $item['value'],

                            'recommendation' =>
                                $item['recommendation'],
                        ],

                        'created_at' =>
                            $this->dateTimeLabel(
                                $now
                            ),

                        'timestamp' =>
                            $now->timestamp,
                    ];
                }
            );
    }

    /**
     * Filter umum collection.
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

        $search =
            mb_strtolower(
                $filters['search']
                ??
                ''
            );

        if ($search !== '') {
            $logs =
                $logs->filter(
                    function (array $log) use ($search): bool {
                        $text =
                            mb_strtolower(
                                json_encode(
                                    $log,
                                    JSON_UNESCAPED_UNICODE
                                    |
                                    JSON_UNESCAPED_SLASHES
                                )
                                ?:
                                ''
                            );

                        return str_contains(
                            $text,
                            $search
                        );
                    }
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
     * Filter tanggal Eloquent / Query Builder.
     *
     * @param array<string, mixed> $filters
     */
    private function applyDateFilterToQuery(
        mixed $query,
        array $filters,
        string $column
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
                $column,
                '>=',
                $dateFrom
            );
        }

        if ($dateTo !== '') {
            $query->whereDate(
                $column,
                '<=',
                $dateTo
            );
        }
    }

    /**
     * Filter tanggal khusus User.
     *
     * @param array<string, mixed> $filters
     */
    private function applyDateFilterToUserQuery(
        Builder $query,
        array $filters
    ): void {
        $dateColumn =
            Schema::hasColumn(
                'users',
                'last_login_at'
            )
                ? 'last_login_at'
                : 'updated_at';

        $this->applyDateFilterToQuery(
            query:
                $query,

            filters:
                $filters,

            column:
                $dateColumn,
        );
    }

    /**
     * Pagination manual collection.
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
     * Summary security logs.
     */
    private function summary(Collection $logs): array
    {
        return [
            'total' =>
                $logs->count(),

            'admin_account' =>
                $logs
                    ->where(
                        'type',
                        'admin_account'
                    )
                    ->count(),

            'customer_security' =>
                $logs
                    ->where(
                        'type',
                        'customer_security'
                    )
                    ->count(),

            'failed_job' =>
                $logs
                    ->where(
                        'type',
                        'failed_job'
                    )
                    ->count(),

            'laravel_log' =>
                $logs
                    ->where(
                        'type',
                        'laravel_log'
                    )
                    ->count(),

            'configuration' =>
                $logs
                    ->where(
                        'type',
                        'configuration'
                    )
                    ->count(),

            'success' =>
                $logs
                    ->where(
                        'level',
                        'success'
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

            'latest_security_activity' =>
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
     * Security overview.
     */
    private function securityOverview(): array
    {
        $adminAccounts =
            Schema::hasTable('users')
                ? User::query()
                    ->whereHas(
                        'roles',
                        function (Builder $query): void {
                            $query->whereNotIn(
                                'name',
                                self::CUSTOMER_ROLES
                            );
                        }
                    )
                    ->count()
                : 0;

        $superAdmins =
            Schema::hasTable('users')
                ? User::role(
                    'super_admin'
                )
                    ->count()
                : 0;

        $inactiveAdmins =
            Schema::hasTable('users')
                ? User::query()
                    ->where(
                        'status',
                        '!=',
                        'active'
                    )
                    ->whereHas(
                        'roles',
                        function (Builder $query): void {
                            $query->whereNotIn(
                                'name',
                                self::CUSTOMER_ROLES
                            );
                        }
                    )
                    ->count()
                : 0;

        $failedJobs =
            Schema::hasTable('failed_jobs')
                ? DB::table(
                    'failed_jobs'
                )
                    ->count()
                : 0;

        return [
            'admin_accounts' =>
                $adminAccounts,

            'super_admins' =>
                $superAdmins,

            'inactive_admins' =>
                $inactiveAdmins,

            'failed_jobs' =>
                $failedJobs,

            'app_env' =>
                config('app.env'),

            'app_debug' =>
                (bool) config('app.debug'),

            'app_key_configured' =>
                filled(
                    config('app.key')
                ),

            'session_driver' =>
                config('session.driver'),

            'session_secure' =>
                (bool) config('session.secure'),

            'session_same_site' =>
                config('session.same_site'),
        ];
    }

    /**
     * Status sumber data security logs.
     */
    private function sourceStatus(): array
    {
        return [
            'users' =>
                Schema::hasTable(
                    'users'
                ),

            'roles' =>
                Schema::hasTable(
                    'roles'
                ),

            'customer_activity_logs' =>
                Schema::hasTable(
                    'customer_activity_logs'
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
     * Opsi type filter.
     */
    private function typeOptions(): array
    {
        return [
            'admin_account' =>
                'Admin Account',

            'customer_security' =>
                'Customer Security',

            'failed_job' =>
                'Failed Job',

            'laravel_log' =>
                'Laravel Log',

            'configuration' =>
                'Configuration',
        ];
    }

    /**
     * Opsi level filter.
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
     * Opsi role filter.
     */
    private function roleOptions(): array
    {
        if (
            ! Schema::hasTable(
                'roles'
            )
        ) {
            return [];
        }

        try {
            return DB::table(
                'roles'
            )
                ->whereNotIn(
                    'name',
                    self::CUSTOMER_ROLES
                )
                ->orderBy(
                    'name'
                )
                ->pluck(
                    'name',
                    'name'
                )
                ->map(
                    fn (string $role): string =>
                        Str::headline(
                            $role
                        )
                )
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Pesan akun admin.
     */
    private function adminAccountMessage(
        User $user,
        string $roleLabel
    ): string {
        $lastLogin =
            $this->dateTimeLabel(
                $user->last_login_at
                ??
                null
            );

        $ip =
            $user->last_login_ip
            ??
            '-';

        return 'Akun panel '
            .$user->name
            .' memiliki role '
            .($roleLabel ?: '-')
            .', status '
            .Str::headline(
                $user->status
                ?: 'active'
            )
            .', login terakhir '
            .$lastLogin
            .', IP '
            .$ip
            .'.';
    }

    /**
     * Cek apakah teks mengandung keyword security.
     */
    private function containsSecurityKeyword(string $text): bool
    {
        $text =
            mb_strtolower(
                $text
            );

        foreach (self::SECURITY_KEYWORDS as $keyword) {
            if (
                str_contains(
                    $text,
                    mb_strtolower(
                        $keyword
                    )
                )
            ) {
                return true;
            }
        }

        return false;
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
     * Level dari laravel log.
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
     * Label role.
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
     * Parse date aman.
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
}