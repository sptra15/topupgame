<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdminNotificationActionLog;
use App\Models\SuperAdminNotificationSecurityAlertState;
use App\Services\NotificationSecuritySettingService;
use App\Services\SuperAdminNotificationSecurityAlertService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SuperAdminNotificationSecurityReportController extends Controller
{
    /**
     * Halaman report Notification Security.
     */
    public function index(): View
    {
        return view(
            'pages.superadmin.notification-center.security-report',
            [
                'title' =>
                    'Notification Security Report - IBAYSTORE',

                'report' =>
                    $this->reportData(),
            ]
        );
    }

    /**
     * Export CSV Notification Security Report.
     */
    public function exportCsv(): StreamedResponse
    {
        $report =
            $this->reportData();

        $fileName =
            'notification-security-report-'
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
                function () use ($report): void {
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

                    $this->writeSummaryCsv(
                        handle:
                            $handle,
                        report:
                            $report
                    );

                    $this->writeSettingsCsv(
                        handle:
                            $handle,
                        settings:
                            $report[
                                'settings'
                            ]
                            ??
                            []
                    );

                    $this->writeActiveAlertsCsv(
                        handle:
                            $handle,
                        alerts:
                            $report[
                                'activeAlerts'
                            ]
                            ??
                            []
                    );

                    $this->writeResolvedAlertsCsv(
                        handle:
                            $handle,
                        alerts:
                            $report[
                                'recentResolvedAlerts'
                            ]
                            ??
                            []
                    );

                    $this->writeActionSummaryCsv(
                        handle:
                            $handle,
                        actionSummary:
                            $report[
                                'actionSummary'
                            ]
                            ??
                            []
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
     * Data report utama.
     *
     * @return array<string, mixed>
     */
    private function reportData(): array
    {
        $settings =
            app(
                NotificationSecuritySettingService::class
            )
                ->all();

        $activeAlertSummary =
            app(
                SuperAdminNotificationSecurityAlertService::class
            )
                ->summary();

        return [
            'generatedAt' =>
                $this->dateTimeLabel(
                    value:
                        now()
                ),

            'settings' =>
                $settings,

            'activeAlertSummary' =>
                $activeAlertSummary,

            'activeAlerts' =>
                $activeAlertSummary[
                    'items'
                ]
                ??
                [],

            'resolvedStats' =>
                $this->resolvedStats(),

            'recentResolvedAlerts' =>
                $this->recentResolvedAlerts(),

            'actionSummary' =>
                $this->actionSummary(
                    windowHours:
                        (int) (
                            $settings[
                                'window_hours'
                            ]
                            ??
                            24
                        )
                ),

            'urls' =>
                [
                    'notification_center' =>
                        $this->routeUrl(
                            name:
                                'superadmin.notification-center.index'
                        ),

                    'activity_logs' =>
                        $this->routeUrl(
                            name:
                                'superadmin.notification-center.logs.index'
                        ),

                    'resolved_alerts' =>
                        $this->routeUrl(
                            name:
                                'superadmin.notification-center.security-alerts.resolved.index'
                        ),

                    'settings' =>
                        $this->routeUrl(
                            name:
                                'superadmin.system-settings.index',
                            parameters: [
                                'group' =>
                                    'notification_security',
                            ]
                        ),

                    'export' =>
                        $this->routeUrl(
                            name:
                                'superadmin.notification-center.security-report.export'
                        ),
                ],
        ];
    }

    /**
     * Statistik resolved security alert.
     *
     * @return array<string, int>
     */
    private function resolvedStats(): array
    {
        if (! Schema::hasTable('super_admin_notification_security_alert_states')) {
            return [
                'total' =>
                    0,

                'today' =>
                    0,

                'critical' =>
                    0,

                'warning' =>
                    0,
            ];
        }

        try {
            return [
                'total' =>
                    SuperAdminNotificationSecurityAlertState::query()
                        ->resolved()
                        ->count(),

                'today' =>
                    SuperAdminNotificationSecurityAlertState::query()
                        ->resolved()
                        ->whereDate(
                            'resolved_at',
                            now()
                                ->timezone(
                                    'Asia/Jakarta'
                                )
                                ->toDateString()
                        )
                        ->count(),

                'critical' =>
                    SuperAdminNotificationSecurityAlertState::query()
                        ->resolved()
                        ->whereRaw(
                            "LOWER(COALESCE(metadata_json->>'alert_severity', '')) = ?",
                            [
                                'critical',
                            ]
                        )
                        ->count(),

                'warning' =>
                    SuperAdminNotificationSecurityAlertState::query()
                        ->resolved()
                        ->whereRaw(
                            "LOWER(COALESCE(metadata_json->>'alert_severity', '')) = ?",
                            [
                                'warning',
                            ]
                        )
                        ->count(),
            ];
        } catch (Throwable) {
            return [
                'total' =>
                    0,

                'today' =>
                    0,

                'critical' =>
                    0,

                'warning' =>
                    0,
            ];
        }
    }

    /**
     * Resolved alert terbaru.
     *
     * @return array<int, array<string, mixed>>
     */
    private function recentResolvedAlerts(): array
    {
        if (! Schema::hasTable('super_admin_notification_security_alert_states')) {
            return [];
        }

        try {
            return SuperAdminNotificationSecurityAlertState::query()
                ->with([
                    'resolver',
                ])
                ->resolved()
                ->latest(
                    'resolved_at'
                )
                ->limit(
                    10
                )
                ->get()
                ->map(
                    function (SuperAdminNotificationSecurityAlertState $alert): array {
                        $metadata =
                            $alert->metadata_json
                            ?: [];

                        return [
                            'id' =>
                                $alert->id,

                            'alert_id' =>
                                $alert->alert_id,

                            'alert_title' =>
                                data_get(
                                    $metadata,
                                    'alert_title',
                                    '-'
                                ),

                            'alert_severity' =>
                                data_get(
                                    $metadata,
                                    'alert_severity',
                                    '-'
                                ),

                            'admin_note' =>
                                $alert->admin_note
                                ?: '-',

                            'resolved_by' =>
                                $alert->resolver?->name
                                ?: 'System / Deleted User',

                            'resolved_email' =>
                                $alert->resolver?->email
                                ?: '-',

                            'resolved_ip' =>
                                data_get(
                                    $metadata,
                                    'resolved_ip',
                                    '-'
                                ),

                            'resolved_at' =>
                                $this->dateTimeLabel(
                                    value:
                                        $alert->resolved_at
                                ),
                        ];
                    }
                )
                ->values()
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Ringkasan activity log dalam window security.
     *
     * @return array<int, array<string, mixed>>
     */
    private function actionSummary(int $windowHours): array
    {
        if (! Schema::hasTable('super_admin_notification_action_logs')) {
            return [];
        }

        try {
            $since =
                now()
                    ->subHours(
                        max(
                            1,
                            $windowHours
                        )
                    );

            return SuperAdminNotificationActionLog::query()
                ->select([
                    'action',
                    DB::raw('COUNT(*) as total_actions'),
                    DB::raw('SUM(total_affected) as total_affected_sum'),
                    DB::raw('MAX(created_at) as last_action_at'),
                ])
                ->where(
                    'created_at',
                    '>=',
                    $since
                )
                ->groupBy(
                    'action'
                )
                ->orderByDesc(
                    'total_actions'
                )
                ->get()
                ->map(
                    function ($row): array {
                        return [
                            'action' =>
                                (string) $row->action,

                            'label' =>
                                $this->actionLabel(
                                    action:
                                        (string) $row->action
                                ),

                            'total_actions' =>
                                (int) $row->total_actions,

                            'total_affected' =>
                                (int) $row->total_affected_sum,

                            'last_action_at' =>
                                $this->dateTimeLabel(
                                    value:
                                        $row->last_action_at
                                ),
                        ];
                    }
                )
                ->values()
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Tulis summary CSV.
     */
    private function writeSummaryCsv(
        mixed $handle,
        array $report
    ): void {
        fputcsv(
            $handle,
            [
                'SECTION',
                'SUMMARY',
            ]
        );

        fputcsv(
            $handle,
            [
                'Generated At',
                $report[
                    'generatedAt'
                ]
                ??
                '-',
            ]
        );

        fputcsv(
            $handle,
            [
                'Notification Security Enabled',
                (
                    $report[
                        'settings'
                    ][
                        'enabled'
                    ]
                    ??
                    false
                )
                    ? 'YES'
                    : 'NO',
            ]
        );

        fputcsv(
            $handle,
            [
                'Active Alerts',
                $report[
                    'activeAlertSummary'
                ][
                    'total'
                ]
                ??
                0,
            ]
        );

        fputcsv(
            $handle,
            [
                'Critical Active Alerts',
                $report[
                    'activeAlertSummary'
                ][
                    'critical'
                ]
                ??
                0,
            ]
        );

        fputcsv(
            $handle,
            [
                'Warning Active Alerts',
                $report[
                    'activeAlertSummary'
                ][
                    'warning'
                ]
                ??
                0,
            ]
        );

        fputcsv(
            $handle,
            []
        );
    }

    /**
     * Tulis settings CSV.
     */
    private function writeSettingsCsv(
        mixed $handle,
        array $settings
    ): void {
        fputcsv(
            $handle,
            [
                'SECTION',
                'SETTINGS',
            ]
        );

        foreach ($settings as $key => $value) {
            fputcsv(
                $handle,
                [
                    Str::headline(
                        (string) $key
                    ),
                    is_bool(
                        $value
                    )
                        ? (
                            $value
                                ? 'YES'
                                : 'NO'
                        )
                        : $value,
                ]
            );
        }

        fputcsv(
            $handle,
            []
        );
    }

    /**
     * Tulis active alerts CSV.
     */
    private function writeActiveAlertsCsv(
        mixed $handle,
        array $alerts
    ): void {
        fputcsv(
            $handle,
            [
                'SECTION',
                'ACTIVE ALERTS',
            ]
        );

        fputcsv(
            $handle,
            [
                'Alert ID',
                'Severity',
                'Title',
                'Message',
                'Total',
                'Created At',
                'URL',
            ]
        );

        foreach ($alerts as $alert) {
            fputcsv(
                $handle,
                [
                    $alert[
                        'id'
                    ]
                    ??
                    '-',

                    $alert[
                        'severityLabel'
                    ]
                    ??
                    $alert[
                        'severity'
                    ]
                    ??
                    '-',

                    $alert[
                        'title'
                    ]
                    ??
                    '-',

                    $alert[
                        'message'
                    ]
                    ??
                    '-',

                    $alert[
                        'total'
                    ]
                    ??
                    0,

                    $alert[
                        'createdAt'
                    ]
                    ??
                    '-',

                    $alert[
                        'url'
                    ]
                    ??
                    '-',
                ]
            );
        }

        fputcsv(
            $handle,
            []
        );
    }

    /**
     * Tulis resolved alerts CSV.
     */
    private function writeResolvedAlertsCsv(
        mixed $handle,
        array $alerts
    ): void {
        fputcsv(
            $handle,
            [
                'SECTION',
                'RECENT RESOLVED ALERTS',
            ]
        );

        fputcsv(
            $handle,
            [
                'Alert ID',
                'Title',
                'Severity',
                'Resolved By',
                'Email',
                'IP',
                'Admin Note',
                'Resolved At',
            ]
        );

        foreach ($alerts as $alert) {
            fputcsv(
                $handle,
                [
                    $alert[
                        'alert_id'
                    ]
                    ??
                    '-',

                    $alert[
                        'alert_title'
                    ]
                    ??
                    '-',

                    $alert[
                        'alert_severity'
                    ]
                    ??
                    '-',

                    $alert[
                        'resolved_by'
                    ]
                    ??
                    '-',

                    $alert[
                        'resolved_email'
                    ]
                    ??
                    '-',

                    $alert[
                        'resolved_ip'
                    ]
                    ??
                    '-',

                    $alert[
                        'admin_note'
                    ]
                    ??
                    '-',

                    $alert[
                        'resolved_at'
                    ]
                    ??
                    '-',
                ]
            );
        }

        fputcsv(
            $handle,
            []
        );
    }

    /**
     * Tulis action summary CSV.
     */
    private function writeActionSummaryCsv(
        mixed $handle,
        array $actionSummary
    ): void {
        fputcsv(
            $handle,
            [
                'SECTION',
                'ACTION SUMMARY',
            ]
        );

        fputcsv(
            $handle,
            [
                'Action',
                'Label',
                'Total Actions',
                'Total Affected',
                'Last Action At',
            ]
        );

        foreach ($actionSummary as $row) {
            fputcsv(
                $handle,
                [
                    $row[
                        'action'
                    ]
                    ??
                    '-',

                    $row[
                        'label'
                    ]
                    ??
                    '-',

                    $row[
                        'total_actions'
                    ]
                    ??
                    0,

                    $row[
                        'total_affected'
                    ]
                    ??
                    0,

                    $row[
                        'last_action_at'
                    ]
                    ??
                    '-',
                ]
            );
        }
    }

    /**
     * Label action.
     */
    private function actionLabel(string $action): string
    {
        return match ($action) {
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

            default =>
                Str::headline(
                    $action
                ),
        };
    }

    /**
     * Generate route URL.
     */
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

    /**
     * Format tanggal.
     */
    private function dateTimeLabel(mixed $value): string
    {
        if ($value === null) {
            return '-';
        }

        try {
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
        } catch (Throwable) {
            return (string) $value;
        }
    }
}
