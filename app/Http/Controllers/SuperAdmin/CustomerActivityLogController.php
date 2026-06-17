<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CustomerActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerActivityLogController extends Controller
{
    /**
     * Role customer yang boleh tampil pada filter customer.
     *
     * @var array<int, string>
     */
    private const CUSTOMER_ROLES = [
        'user',
        'member',
    ];

    /**
     * Menampilkan semua activity logs customer.
     */
    public function index(Request $request): View
    {
        $search =
            trim(
                $request
                    ->string('search')
                    ->toString()
            );

        $event =
            strtolower(
                trim(
                    $request
                        ->string('event')
                        ->toString()
                )
            );

        $toStatus =
            strtolower(
                trim(
                    $request
                        ->string('to_status')
                        ->toString()
                )
            );

        $actorId =
            $request->integer('actor_user_id');

        $customerId =
            $request->integer('user_id');

        $dateFrom =
            trim(
                $request
                    ->string('date_from')
                    ->toString()
            );

        $dateTo =
            trim(
                $request
                    ->string('date_to')
                    ->toString()
            );

        $query =
            CustomerActivityLog::query()
                ->with([
                    'customer.roles',
                    'actor.roles',
                ])
                ->when(
                    $search !== '',
                    function (Builder $query) use ($search): void {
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
                )
                ->when(
                    $event !== '',
                    function (Builder $query) use ($event): void {
                        $query->where(
                            'event',
                            $event
                        );
                    }
                )
                ->when(
                    $toStatus !== '',
                    function (Builder $query) use ($toStatus): void {
                        $query->where(
                            'to_status',
                            $toStatus
                        );
                    }
                )
                ->when(
                    $actorId > 0,
                    function (Builder $query) use ($actorId): void {
                        $query->where(
                            'actor_user_id',
                            $actorId
                        );
                    }
                )
                ->when(
                    $customerId > 0,
                    function (Builder $query) use ($customerId): void {
                        $query->where(
                            'user_id',
                            $customerId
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

        $logs =
            (clone $query)
                ->latest('id')
                ->paginate(20)
                ->withQueryString();

        return view(
            'pages.superadmin.customer-activity-logs.index',
            [
                'title' =>
                    'Customer Activity Logs - IBAYSTORE',

                'logs' =>
                    $logs,

                'logData' =>
                    $logs
                        ->getCollection()
                        ->mapWithKeys(
                            fn (CustomerActivityLog $log): array => [
                                $log->id =>
                                    $this->mapLogForView(
                                        $log
                                    ),
                            ]
                        )
                        ->all(),

                'stats' =>
                    $this->stats(),

                'filters' => [
                    'search' =>
                        $search,

                    'event' =>
                        $event,

                    'to_status' =>
                        $toStatus,

                    'actor_user_id' =>
                        $actorId,

                    'user_id' =>
                        $customerId,

                    'date_from' =>
                        $dateFrom,

                    'date_to' =>
                        $dateTo,
                ],

                'eventOptions' =>
                    $this->eventOptions(),

                'statusOptions' =>
                    $this->statusOptions(),

                'actors' =>
                    $this->actorOptions(),

                'customers' =>
                    $this->customerOptions(),
            ]
        );
    }

    /**
     * Statistik activity logs.
     *
     * @return array<string, mixed>
     */
    private function stats(): array
    {
        return [
            'total' =>
                CustomerActivityLog::query()
                    ->count(),

            'today' =>
                CustomerActivityLog::query()
                    ->whereDate(
                        'created_at',
                        today()
                    )
                    ->count(),

            'status_updated' =>
                CustomerActivityLog::query()
                    ->where(
                        'event',
                        CustomerActivityLog::EVENT_STATUS_UPDATED
                    )
                    ->count(),

            'active_changes' =>
                CustomerActivityLog::query()
                    ->where(
                        'to_status',
                        'active'
                    )
                    ->count(),

            'inactive_changes' =>
                CustomerActivityLog::query()
                    ->where(
                        'to_status',
                        'inactive'
                    )
                    ->count(),

            'suspended_changes' =>
                CustomerActivityLog::query()
                    ->where(
                        'to_status',
                        'suspended'
                    )
                    ->count(),
        ];
    }

    /**
     * Mapping log untuk modal detail Alpine.
     *
     * @return array<string, mixed>
     */
    private function mapLogForView(CustomerActivityLog $log): array
    {
        $log->loadMissing([
            'customer.roles',
            'actor.roles',
        ]);

        return [
            'id' =>
                $log->id,

            'event' =>
                $log->event,

            'event_label' =>
                $log->eventLabel(),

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

            'message' =>
                $log->message
                ?: '-',

            'ip_address' =>
                $log->ip_address
                ?: '-',

            'user_agent' =>
                $log->user_agent
                ?: '-',

            'context_json' =>
                $log->context_json
                ?: [],

            'created_at' =>
                $this->dateTimeLabel(
                    $log->created_at
                ),

            'customer' => [
                'id' =>
                    $log->customer?->id,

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
                    $this->customerRoleLabel(
                        $log->customer
                    ),

                'initial' =>
                    $log->customer?->initials()
                    ?: '?',
            ],

            'actor' => [
                'id' =>
                    $log->actor?->id,

                'name' =>
                    $log->actor?->name
                    ?: 'System',

                'email' =>
                    $log->actor?->email
                    ?: '-',

                'role' =>
                    $this->actorRoleLabel(
                        $log->actor
                    ),

                'initial' =>
                    $log->actor?->initials()
                    ?: 'S',
            ],
        ];
    }

    /**
     * Opsi event untuk filter.
     *
     * @return array<string, string>
     */
    private function eventOptions(): array
    {
        return CustomerActivityLog::query()
            ->select('event')
            ->whereNotNull('event')
            ->distinct()
            ->orderBy('event')
            ->pluck('event')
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
     * Opsi status untuk filter.
     *
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return [
            'active' =>
                'Active',

            'inactive' =>
                'Inactive',

            'suspended' =>
                'Suspended',
        ];
    }

    /**
     * Opsi actor Super Admin/Admin yang pernah membuat log.
     */
    private function actorOptions()
    {
        return User::query()
            ->whereHas(
                'performedCustomerActivityLogs'
            )
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
            ]);
    }

    /**
     * Opsi customer yang pernah memiliki log.
     */
    private function customerOptions()
    {
        return User::query()
            ->whereHas(
                'customerActivityLogs'
            )
            ->whereHas(
                'roles',
                function (Builder $query): void {
                    $query->whereIn(
                        'name',
                        self::CUSTOMER_ROLES
                    );
                }
            )
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
            ]);
    }

    /**
     * Label role customer.
     */
    private function customerRoleLabel(?User $customer): string
    {
        if (! $customer instanceof User) {
            return '-';
        }

        if (
            $customer->hasRole(
                'member'
            )
        ) {
            return 'Member';
        }

        return 'User';
    }

    /**
     * Label role actor.
     */
    private function actorRoleLabel(?User $actor): string
    {
        if (! $actor instanceof User) {
            return 'System';
        }

        $role =
            $actor
                ->roles
                ->pluck('name')
                ->first();

        return $role
            ? Str::headline($role)
            : '-';
    }

    /**
     * Format tanggal waktu.
     */
    private function dateTimeLabel(mixed $value): string
    {
        if (
            $value === null
        ) {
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