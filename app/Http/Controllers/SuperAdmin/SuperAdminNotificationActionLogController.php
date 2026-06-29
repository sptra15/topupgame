<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdminNotificationActionLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperAdminNotificationActionLogController extends Controller
{
    /**
     * Halaman activity log Notification Center.
     */
    public function index(Request $request): View
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $query =
            $this->buildQuery(
                filters:
                    $filters
            );

        return view(
            'pages.superadmin.notification-center.action-logs',
            [
                'title' =>
                    'Notification Center Activity Logs - IBAYSTORE',

                'logs' =>
                    (clone $query)
                        ->latest()
                        ->paginate(
                            20
                        )
                        ->withQueryString(),

                'stats' =>
                    $this->stats(),

                'filters' =>
                    $filters,

                'actionOptions' =>
                    $this->actionOptions(),

                'severityOptions' =>
                    $this->severityOptions(),

                'users' =>
                    $this->users(),
            ]
        );
    }

    /**
     * Export CSV activity log.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $query =
            $this->buildQuery(
                filters:
                    $filters
            );

        $fileName =
            'notification-action-logs-'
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

                    fwrite(
                        $handle,
                        "\xEF\xBB\xBF"
                    );

                    fputcsv(
                        $handle,
                        [
                            'ID',
                            'Action',
                            'User',
                            'Email',
                            'Notification ID',
                            'Title',
                            'Type',
                            'Source',
                            'Severity',
                            'Total Affected',
                            'IP Address',
                            'User Agent',
                            'Filters JSON',
                            'Metadata JSON',
                            'Created At',
                        ]
                    );

                    (clone $query)
                        ->latest()
                        ->chunkById(
                            250,
                            function ($logs) use ($handle): void {
                                foreach ($logs as $log) {
                                    /** @var SuperAdminNotificationActionLog $log */

                                    fputcsv(
                                        $handle,
                                        [
                                            $log->id,
                                            $log->actionLabel(),
                                            $log->user?->name ?: '-',
                                            $log->user?->email ?: '-',
                                            $log->notification_id ?: '-',
                                            $log->notification_title ?: '-',
                                            $log->notification_type ?: '-',
                                            $log->notification_source ?: '-',
                                            $log->severity ?: '-',
                                            $log->total_affected,
                                            $log->ip_address ?: '-',
                                            $log->user_agent ?: '-',
                                            json_encode(
                                                $log->filters_json ?: [],
                                                JSON_UNESCAPED_UNICODE
                                            ),
                                            json_encode(
                                                $log->metadata_json ?: [],
                                                JSON_UNESCAPED_UNICODE
                                            ),
                                            $this->dateTimeLabel(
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
     * Build query filter.
     */
    private function buildQuery(array $filters): Builder
    {
        return SuperAdminNotificationActionLog::query()
            ->with([
                'user',
            ])
            ->when(
                $filters['search'] !== '',
                function (Builder $query) use ($filters): void {
                    $keyword =
                        mb_strtolower(
                            $filters['search']
                        );

                    $query->where(function (Builder $query) use ($keyword): void {
                        $query
                            ->whereRaw(
                                'LOWER(action) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(notification_id, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(notification_title, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(notification_type, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(notification_source, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(ip_address, \'\')) LIKE ?',
                                [
                                    '%'.$keyword.'%',
                                ]
                            )
                            ->orWhereHas(
                                'user',
                                function (Builder $userQuery) use ($keyword): void {
                                    $userQuery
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
                    });
                }
            )
            ->when(
                $filters['action'] !== '',
                fn (Builder $query) =>
                    $query->where(
                        'action',
                        $filters['action']
                    )
            )
            ->when(
                $filters['severity'] !== '',
                fn (Builder $query) =>
                    $query->where(
                        'severity',
                        $filters['severity']
                    )
            )
            ->when(
                $filters['user_id'] > 0,
                fn (Builder $query) =>
                    $query->where(
                        'user_id',
                        $filters['user_id']
                    )
            )
            ->when(
                $filters['date_from'] !== '',
                fn (Builder $query) =>
                    $query->whereDate(
                        'created_at',
                        '>=',
                        $filters['date_from']
                    )
            )
            ->when(
                $filters['date_to'] !== '',
                fn (Builder $query) =>
                    $query->whereDate(
                        'created_at',
                        '<=',
                        $filters['date_to']
                    )
            );
    }

    /**
     * Filter request.
     *
     * @return array<string, mixed>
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

            'action' =>
                trim(
                    $request
                        ->string(
                            'action'
                        )
                        ->toString()
                ),

            'severity' =>
                trim(
                    $request
                        ->string(
                            'severity'
                        )
                        ->toString()
                ),

            'user_id' =>
                $request->integer(
                    'user_id'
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
     * Statistik.
     *
     * @return array<string, int>
     */
    private function stats(): array
    {
        return [
            'total' =>
                SuperAdminNotificationActionLog::query()
                    ->count(),

            'today' =>
                SuperAdminNotificationActionLog::query()
                    ->today()
                    ->count(),

            'markRead' =>
                SuperAdminNotificationActionLog::query()
                    ->action(
                        SuperAdminNotificationActionLog::ACTION_MARK_READ
                    )
                    ->count(),

            'dismiss' =>
                SuperAdminNotificationActionLog::query()
                    ->action(
                        SuperAdminNotificationActionLog::ACTION_DISMISS
                    )
                    ->count(),

            'restore' =>
                SuperAdminNotificationActionLog::query()
                    ->action(
                        SuperAdminNotificationActionLog::ACTION_RESTORE
                    )
                    ->count(),

            'bulk' =>
                SuperAdminNotificationActionLog::query()
                    ->whereIn(
                        'action',
                        [
                            SuperAdminNotificationActionLog::ACTION_MARK_ALL_READ,
                            SuperAdminNotificationActionLog::ACTION_BULK_DISMISS,
                            SuperAdminNotificationActionLog::ACTION_BULK_RESTORE,
                        ]
                    )
                    ->count(),

            'export' =>
                SuperAdminNotificationActionLog::query()
                    ->action(
                        SuperAdminNotificationActionLog::ACTION_EXPORT_CSV
                    )
                    ->count(),
        ];
    }

    /**
     * Pilihan action.
     *
     * @return array<string, string>
     */
    private function actionOptions(): array
    {
        return [
            SuperAdminNotificationActionLog::ACTION_MARK_READ =>
                'Mark Read',

            SuperAdminNotificationActionLog::ACTION_MARK_ALL_READ =>
                'Mark All Read',

            SuperAdminNotificationActionLog::ACTION_DISMISS =>
                'Dismiss',

            SuperAdminNotificationActionLog::ACTION_RESTORE =>
                'Restore',

            SuperAdminNotificationActionLog::ACTION_BULK_DISMISS =>
                'Bulk Dismiss',

            SuperAdminNotificationActionLog::ACTION_BULK_RESTORE =>
                'Bulk Restore',

            SuperAdminNotificationActionLog::ACTION_EXPORT_CSV =>
                'Export CSV',
        ];
    }

    /**
     * Pilihan severity.
     *
     * @return array<string, string>
     */
    private function severityOptions(): array
    {
        return [
            'danger' =>
                'Danger',

            'warning' =>
                'Warning',

            'info' =>
                'Info',
        ];
    }

    /**
     * User yang pernah melakukan action.
     */
    private function users()
    {
        $userIds =
            SuperAdminNotificationActionLog::query()
                ->whereNotNull(
                    'user_id'
                )
                ->distinct()
                ->pluck(
                    'user_id'
                );

        if ($userIds->isEmpty()) {
            return collect();
        }

        return User::query()
            ->whereIn(
                'id',
                $userIds
            )
            ->orderBy(
                'name'
            )
            ->get([
                'id',
                'name',
                'email',
            ]);
    }

    /**
     * Format tanggal.
     */
    private function dateTimeLabel(mixed $value): string
    {
        if ($value === null) {
            return '-';
        }

        if (! method_exists($value, 'timezone')) {
            return (string) $value;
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
}