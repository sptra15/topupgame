<?php

namespace App\Services;

use App\Models\SuperAdminNotificationActionLog;
use App\Models\SuperAdminNotificationSecurityAlertState;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SuperAdminNotificationSecurityAlertService
{
    /**
     * Ringkasan security alert Notification Center.
     *
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        if (! $this->settings()->enabled()) {
            return $this->emptySummary();
        }

        if (! Schema::hasTable('super_admin_notification_action_logs')) {
            return $this->emptySummary();
        }

        try {
            $alerts =
                collect()
                    ->merge(
                        $this->highImpactBulkDismissAlerts()
                    )
                    ->merge(
                        $this->highImpactBulkRestoreAlerts()
                    )
                    ->merge(
                        $this->exportSpikeAlerts()
                    )
                    ->merge(
                        $this->bulkActionSpikeAlerts()
                    )
                    ->sortByDesc(
                        fn (array $alert): int =>
                            $alert[
                                'weight'
                            ]
                            ??
                            0
                    )
                    ->values();

            $alerts =
                $this->removeResolvedAlerts(
                    alerts:
                        $alerts
                );

            return [
                'total' =>
                    $alerts->count(),

                'critical' =>
                    $alerts
                        ->where(
                            'severity',
                            'critical'
                        )
                        ->count(),

                'warning' =>
                    $alerts
                        ->where(
                            'severity',
                            'warning'
                        )
                        ->count(),

                'info' =>
                    $alerts
                        ->where(
                            'severity',
                            'info'
                        )
                        ->count(),

                'has_alerts' =>
                    $alerts->isNotEmpty(),

                'hasAlerts' =>
                    $alerts->isNotEmpty(),

                'items' =>
                    $alerts
                        ->take(
                            8
                        )
                        ->values()
                        ->all(),

                'logs_url' =>
                    $this->routeUrl(
                        name:
                            'superadmin.notification-center.logs.index'
                    ),

                'logsUrl' =>
                    $this->routeUrl(
                        name:
                            'superadmin.notification-center.logs.index'
                    ),

                'settings' =>
                    $this->settings()
                        ->all(),
            ];
        } catch (Throwable) {
            return $this->emptySummary();
        }
    }

    /**
     * Ambil setting service.
     */
    private function settings(): NotificationSecuritySettingService
    {
        return app(
            NotificationSecuritySettingService::class
        );
    }

    /**
     * Hapus alert yang sudah resolved.
     */
    private function removeResolvedAlerts(Collection $alerts): Collection
    {
        try {
            if (! Schema::hasTable('super_admin_notification_security_alert_states')) {
                return $alerts;
            }

            $alertIds =
                $alerts
                    ->pluck(
                        'id'
                    )
                    ->filter()
                    ->unique()
                    ->values();

            if ($alertIds->isEmpty()) {
                return $alerts;
            }

            $resolvedAlertIds =
                SuperAdminNotificationSecurityAlertState::query()
                    ->resolved()
                    ->whereIn(
                        'alert_id',
                        $alertIds
                    )
                    ->pluck(
                        'alert_id'
                    )
                    ->all();

            if ($resolvedAlertIds === []) {
                return $alerts;
            }

            return $alerts
                ->reject(
                    fn (array $alert): bool =>
                        in_array(
                            $alert[
                                'id'
                            ]
                            ??
                            '',
                            $resolvedAlertIds,
                            true
                        )
                )
                ->values();
        } catch (Throwable) {
            return $alerts;
        }
    }

    /**
     * Alert bulk dismiss besar.
     */
    private function highImpactBulkDismissAlerts(): Collection
    {
        try {
            $since =
                now()
                    ->subHours(
                        $this->settings()
                            ->windowHours()
                    );

            $highImpactThreshold =
                $this->settings()
                    ->bulkHighImpactThreshold();

            $criticalThreshold =
                $this->settings()
                    ->bulkCriticalThreshold();

            return SuperAdminNotificationActionLog::query()
                ->with([
                    'user',
                ])
                ->where(
                    'action',
                    SuperAdminNotificationActionLog::ACTION_BULK_DISMISS
                )
                ->where(
                    'total_affected',
                    '>=',
                    $highImpactThreshold
                )
                ->where(
                    'created_at',
                    '>=',
                    $since
                )
                ->latest()
                ->limit(
                    5
                )
                ->get()
                ->map(
                    function (SuperAdminNotificationActionLog $log) use ($criticalThreshold): array {
                        $isCritical =
                            $log->total_affected >= $criticalThreshold;

                        return $this->makeAlert(
                            id:
                                'bulk-dismiss-'.$log->id,
                            severity:
                                $isCritical
                                    ? 'critical'
                                    : 'warning',
                            icon:
                                $isCritical
                                    ? '🚨'
                                    : '⚠️',
                            title:
                                $isCritical
                                    ? 'Critical Bulk Dismiss Detected'
                                    : 'High Impact Bulk Dismiss',
                            message:
                                ($log->user?->name ?: 'Unknown user')
                                .' melakukan Bulk Dismiss pada '
                                .number_format((int) $log->total_affected, 0, ',', '.')
                                .' notifikasi.',
                            actionLabel:
                                'Lihat Log',
                            url:
                                $this->routeUrl(
                                    name:
                                        'superadmin.notification-center.logs.index',
                                    parameters: [
                                        'action' =>
                                            SuperAdminNotificationActionLog::ACTION_BULK_DISMISS,

                                        'user_id' =>
                                            $log->user_id,

                                        'date_from' =>
                                            $log->created_at
                                                ? $log->created_at->toDateString()
                                                : null,

                                        'date_to' =>
                                            $log->created_at
                                                ? $log->created_at->toDateString()
                                                : null,
                                    ]
                                ),
                            total:
                                (int) $log->total_affected,
                            createdAt:
                                $log->created_at,
                            weight:
                                $isCritical
                                    ? 100
                                    : 80,
                            metadata: [
                                'user' =>
                                    $log->user?->name
                                    ?: 'Unknown',

                                'email' =>
                                    $log->user?->email
                                    ?: '-',

                                'ip' =>
                                    $log->ip_address
                                    ?: '-',

                                'action' =>
                                    $log->actionLabel(),

                                'totalAffected' =>
                                    $log->total_affected,

                                'thresholdCritical' =>
                                    $criticalThreshold,
                            ]
                        );
                    }
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Alert bulk restore besar.
     */
    private function highImpactBulkRestoreAlerts(): Collection
    {
        try {
            $since =
                now()
                    ->subHours(
                        $this->settings()
                            ->windowHours()
                    );

            $highImpactThreshold =
                $this->settings()
                    ->bulkHighImpactThreshold();

            return SuperAdminNotificationActionLog::query()
                ->with([
                    'user',
                ])
                ->where(
                    'action',
                    SuperAdminNotificationActionLog::ACTION_BULK_RESTORE
                )
                ->where(
                    'total_affected',
                    '>=',
                    $highImpactThreshold
                )
                ->where(
                    'created_at',
                    '>=',
                    $since
                )
                ->latest()
                ->limit(
                    5
                )
                ->get()
                ->map(
                    function (SuperAdminNotificationActionLog $log) use ($highImpactThreshold): array {
                        return $this->makeAlert(
                            id:
                                'bulk-restore-'.$log->id,
                            severity:
                                'warning',
                            icon:
                                '♻️',
                            title:
                                'High Impact Bulk Restore',
                            message:
                                ($log->user?->name ?: 'Unknown user')
                                .' melakukan Bulk Restore pada '
                                .number_format((int) $log->total_affected, 0, ',', '.')
                                .' notifikasi.',
                            actionLabel:
                                'Lihat Log',
                            url:
                                $this->routeUrl(
                                    name:
                                        'superadmin.notification-center.logs.index',
                                    parameters: [
                                        'action' =>
                                            SuperAdminNotificationActionLog::ACTION_BULK_RESTORE,

                                        'user_id' =>
                                            $log->user_id,

                                        'date_from' =>
                                            $log->created_at
                                                ? $log->created_at->toDateString()
                                                : null,

                                        'date_to' =>
                                            $log->created_at
                                                ? $log->created_at->toDateString()
                                                : null,
                                    ]
                                ),
                            total:
                                (int) $log->total_affected,
                            createdAt:
                                $log->created_at,
                            weight:
                                70,
                            metadata: [
                                'user' =>
                                    $log->user?->name
                                    ?: 'Unknown',

                                'email' =>
                                    $log->user?->email
                                    ?: '-',

                                'ip' =>
                                    $log->ip_address
                                    ?: '-',

                                'action' =>
                                    $log->actionLabel(),

                                'totalAffected' =>
                                    $log->total_affected,

                                'thresholdWarning' =>
                                    $highImpactThreshold,
                            ]
                        );
                    }
                );
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Alert export CSV terlalu sering.
     */
    private function exportSpikeAlerts(): Collection
    {
        try {
            $since =
                now()
                    ->subHours(
                        $this->settings()
                            ->windowHours()
                    );

            $threshold =
                $this->settings()
                    ->exportSpikeThreshold();

            $rows =
                SuperAdminNotificationActionLog::query()
                    ->select([
                        'user_id',
                        DB::raw('COUNT(*) as total_actions'),
                        DB::raw('MAX(created_at) as last_action_at'),
                    ])
                    ->where(
                        'action',
                        SuperAdminNotificationActionLog::ACTION_EXPORT_CSV
                    )
                    ->where(
                        'created_at',
                        '>=',
                        $since
                    )
                    ->groupBy(
                        'user_id'
                    )
                    ->havingRaw(
                        'COUNT(*) >= ?',
                        [
                            $threshold,
                        ]
                    )
                    ->get();

            $users =
                $this->usersById(
                    userIds:
                        $rows
                            ->pluck(
                                'user_id'
                            )
                            ->filter()
                            ->values()
                );

            return $rows
                ->map(
                    function ($row) use ($users, $threshold): array {
                        $user =
                            $users->get(
                                (int) $row->user_id
                            );

                        return $this->makeAlert(
                            id:
                                'export-spike-'.$row->user_id,
                            severity:
                                'warning',
                            icon:
                                '📤',
                            title:
                                'Export CSV Terlalu Sering',
                            message:
                                ($user?->name ?: 'Unknown user')
                                .' melakukan Export CSV Notification Center sebanyak '
                                .number_format((int) $row->total_actions, 0, ',', '.')
                                .' kali dalam window deteksi.',
                            actionLabel:
                                'Lihat Export Logs',
                            url:
                                $this->routeUrl(
                                    name:
                                        'superadmin.notification-center.logs.index',
                                    parameters: [
                                        'action' =>
                                            SuperAdminNotificationActionLog::ACTION_EXPORT_CSV,

                                        'user_id' =>
                                            $row->user_id,
                                    ]
                                ),
                            total:
                                (int) $row->total_actions,
                            createdAt:
                                $row->last_action_at,
                            weight:
                                60,
                            metadata: [
                                'user' =>
                                    $user?->name
                                    ?: 'Unknown',

                                'email' =>
                                    $user?->email
                                    ?: '-',

                                'totalExport' =>
                                    (int) $row->total_actions,

                                'thresholdExport' =>
                                    $threshold,
                            ]
                        );
                    }
                )
                ->values();
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Alert banyak bulk action dalam window deteksi.
     */
    private function bulkActionSpikeAlerts(): Collection
    {
        try {
            $since =
                now()
                    ->subHours(
                        $this->settings()
                            ->windowHours()
                    );

            $threshold =
                $this->settings()
                    ->bulkActionSpikeThreshold();

            $bulkActions = [
                SuperAdminNotificationActionLog::ACTION_MARK_ALL_READ,
                SuperAdminNotificationActionLog::ACTION_BULK_DISMISS,
                SuperAdminNotificationActionLog::ACTION_BULK_RESTORE,
            ];

            $rows =
                SuperAdminNotificationActionLog::query()
                    ->select([
                        'user_id',
                        DB::raw('COUNT(*) as total_actions'),
                        DB::raw('SUM(total_affected) as total_affected_sum'),
                        DB::raw('MAX(created_at) as last_action_at'),
                    ])
                    ->whereIn(
                        'action',
                        $bulkActions
                    )
                    ->where(
                        'created_at',
                        '>=',
                        $since
                    )
                    ->groupBy(
                        'user_id'
                    )
                    ->havingRaw(
                        'COUNT(*) >= ?',
                        [
                            $threshold,
                        ]
                    )
                    ->get();

            $users =
                $this->usersById(
                    userIds:
                        $rows
                            ->pluck(
                                'user_id'
                            )
                            ->filter()
                            ->values()
                );

            return $rows
                ->map(
                    function ($row) use ($users, $threshold): array {
                        $user =
                            $users->get(
                                (int) $row->user_id
                            );

                        return $this->makeAlert(
                            id:
                                'bulk-action-spike-'.$row->user_id,
                            severity:
                                'critical',
                            icon:
                                '🚨',
                            title:
                                'Bulk Action Spike Detected',
                            message:
                                ($user?->name ?: 'Unknown user')
                                .' melakukan '
                                .number_format((int) $row->total_actions, 0, ',', '.')
                                .' bulk action dalam window deteksi dengan total affected '
                                .number_format((int) $row->total_affected_sum, 0, ',', '.')
                                .' notifikasi.',
                            actionLabel:
                                'Lihat Bulk Logs',
                            url:
                                $this->routeUrl(
                                    name:
                                        'superadmin.notification-center.logs.index',
                                    parameters: [
                                        'user_id' =>
                                            $row->user_id,
                                    ]
                                ),
                            total:
                                (int) $row->total_actions,
                            createdAt:
                                $row->last_action_at,
                            weight:
                                95,
                            metadata: [
                                'user' =>
                                    $user?->name
                                    ?: 'Unknown',

                                'email' =>
                                    $user?->email
                                    ?: '-',

                                'totalActions' =>
                                    (int) $row->total_actions,

                                'totalAffected' =>
                                    (int) $row->total_affected_sum,

                                'thresholdBulkAction' =>
                                    $threshold,
                            ]
                        );
                    }
                )
                ->values();
        } catch (Throwable) {
            return collect();
        }
    }

    /**
     * Ambil user berdasarkan ID.
     */
    private function usersById(Collection $userIds): Collection
    {
        if ($userIds->isEmpty()) {
            return collect();
        }

        return User::query()
            ->whereIn(
                'id',
                $userIds
            )
            ->get([
                'id',
                'name',
                'email',
            ])
            ->keyBy(
                'id'
            );
    }

    /**
     * Struktur alert.
     *
     * @return array<string, mixed>
     */
    private function makeAlert(
        string $id,
        string $severity,
        string $icon,
        string $title,
        string $message,
        string $actionLabel,
        ?string $url,
        int $total,
        mixed $createdAt,
        int $weight,
        array $metadata = []
    ): array {
        return [
            'id' =>
                $id,

            'severity' =>
                $severity,

            'severityLabel' =>
                match ($severity) {
                    'critical' =>
                        'Critical',

                    'warning' =>
                        'Warning',

                    'info' =>
                        'Info',

                    default =>
                        'Alert',
                },

            'icon' =>
                $icon,

            'title' =>
                $title,

            'message' =>
                $message,

            'actionLabel' =>
                $actionLabel,

            'url' =>
                $url,

            'total' =>
                $total,

            'createdAt' =>
                $this->dateTimeLabel(
                    value:
                        $createdAt
                ),

            'weight' =>
                $weight,

            'metadata' =>
                array_merge(
                    [
                        'windowHours' =>
                            $this->settings()
                                ->windowHours(),
                    ],
                    $metadata
                ),
        ];
    }

    /**
     * Summary kosong.
     *
     * @return array<string, mixed>
     */
    private function emptySummary(): array
    {
        return [
            'total' =>
                0,

            'critical' =>
                0,

            'warning' =>
                0,

            'info' =>
                0,

            'has_alerts' =>
                false,

            'hasAlerts' =>
                false,

            'items' =>
                [],

            'logs_url' =>
                null,

            'logsUrl' =>
                null,

            'settings' =>
                app(
                    NotificationSecuritySettingService::class
                )
                    ->all(),
        ];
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
            array_filter(
                is_array($parameters)
                    ? $parameters
                    : []
            )
        );
    }

    private function dateTimeLabel(mixed $value): string
    {
        if ($value === null) {
            return '-';
        }

        try {
            if (method_exists($value, 'timezone')) {
                return $value
                    ->timezone(
                        'Asia/Jakarta'
                    )
                    ->translatedFormat(
                        'd M Y, H:i'
                    )
                    .' WIB';
            }

            return Carbon::parse(
                $value
            )
                ->timezone(
                    'Asia/Jakarta'
                )
                ->translatedFormat(
                    'd M Y, H:i'
                )
                .' WIB';
        } catch (Throwable) {
            return (string) $value;
        }
    }
}
