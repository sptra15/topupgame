<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\Payment;
use App\Models\SuperAdminNotificationState;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SuperAdminTopbarNotificationService
{
    /**
     * Ringkasan notifikasi untuk topbar Super Admin.
     *
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $notifications =
            $this->notifications()
                ->sort(
                    function (array $first, array $second): int {
                        $severityCompare =
                            ($second['severity_weight'] ?? 0)
                            <=>
                            ($first['severity_weight'] ?? 0);

                        if ($severityCompare !== 0) {
                            return $severityCompare;
                        }

                        return ($second['timestamp'] ?? 0)
                            <=>
                            ($first['timestamp'] ?? 0);
                    }
                )
                ->values();

        return [
            'total' =>
                $notifications
                    ->count(),

            'danger' =>
                $notifications
                    ->where(
                        'severity',
                        'danger'
                    )
                    ->count(),

            'warning' =>
                $notifications
                    ->where(
                        'severity',
                        'warning'
                    )
                    ->count(),

            'security' =>
                $notifications
                    ->where(
                        'type',
                        'security'
                    )
                    ->count(),

            'items' =>
                $notifications
                    ->take(
                        6
                    )
                    ->values()
                    ->all(),

            'hasItems' =>
                $notifications
                    ->isNotEmpty(),

            'notificationCenterUrl' =>
                $this->routeUrl(
                    name:
                        'superadmin.notification-center.index'
                ),
        ];
    }

    /**
     * Semua notifikasi aktif dan unread.
     */
    private function notifications(): Collection
    {
        return collect()
            ->merge(
                $this->securityAlertNotifications()
            )
            ->merge(
                $this->systemNotifications()
            )
            ->merge(
                $this->integrationNotifications()
            )
            ->merge(
                $this->auditNotifications()
            )
            ->filter(
                fn (array $notification): bool =>
                    $this->shouldShow(
                        notificationId:
                            $notification['id'] ?? ''
                    )
            )
            ->values();
    }

    /**
     * Security alert masuk ke topbar notification.
     *
     * @return array<int, array<string, mixed>>
     */
    private function securityAlertNotifications(): array
    {
        try {
            if (! Schema::hasTable('super_admin_notification_action_logs')) {
                return [];
            }

            $summary =
                app(
                    SuperAdminNotificationSecurityAlertService::class
                )
                    ->summary();

            $items =
                $summary[
                    'items'
                ]
                ??
                [];

            return collect(
                $items
            )
                ->take(
                    3
                )
                ->map(
                    function (array $alert): array {
                        $severity =
                            ($alert[
                                'severity'
                            ]
                            ??
                            'warning') === 'critical'
                                ? 'danger'
                                : 'warning';

                        return $this->makeNotification(
                            id:
                                'security-alert-'.$alert[
                                    'id'
                                ],
                            type:
                                'security',
                            severity:
                                $severity,
                            icon:
                                $alert[
                                    'icon'
                                ]
                                ??
                                '🚨',
                            title:
                                $alert[
                                    'title'
                                ]
                                ??
                                'Security Alert',
                            message:
                                $alert[
                                    'message'
                                ]
                                ??
                                'Ada aktivitas Notification Center yang perlu diperiksa.',
                            count:
                                (int) (
                                    $alert[
                                        'total'
                                    ]
                                    ??
                                    1
                                ),
                            actionLabel:
                                $alert[
                                    'actionLabel'
                                ]
                                ??
                                'Lihat Log',
                            url:
                                $alert[
                                    'url'
                                ]
                                ??
                                (
                                    $summary[
                                        'logsUrl'
                                    ]
                                    ??
                                    null
                                ),
                            createdAt:
                                now()
                        );
                    }
                )
                ->values()
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Notifikasi sistem utama.
     *
     * @return array<int, array<string, mixed>>
     */
    private function systemNotifications(): array
    {
        $items = [];

        $manualReviewCount =
            $this->manualReviewCount();

        if ($manualReviewCount > 0) {
            $items[] =
                $this->makeNotification(
                    id:
                        'manual-review-active',
                    type:
                        'manual_review',
                    severity:
                        'warning',
                    icon:
                        '⚠️',
                    title:
                        'Manual Review Required',
                    message:
                        $manualReviewCount.' transaksi membutuhkan pengecekan manual.',
                    count:
                        $manualReviewCount,
                    actionLabel:
                        'Review',
                    url:
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.manual-review.index'
                        )
                );
        }

        $latePaidCount =
            $this->latePaidAfterExpiredCount();

        if ($latePaidCount > 0) {
            $items[] =
                $this->makeNotification(
                    id:
                        'late-paid-after-expired',
                    type:
                        'payment',
                    severity:
                        'danger',
                    icon:
                        '⌛',
                    title:
                        'Late Paid After Expired',
                    message:
                        $latePaidCount.' pembayaran masuk setelah invoice expired.',
                    count:
                        $latePaidCount,
                    actionLabel:
                        'Cek',
                    url:
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.index',
                            parameters: [
                                'review' =>
                                    'late_paid_after_expired',
                            ]
                        )
                );
        }

        $expiredPendingCount =
            $this->expiredPendingCount();

        if ($expiredPendingCount > 0) {
            $items[] =
                $this->makeNotification(
                    id:
                        'expired-pending-transactions',
                    type:
                        'transaction',
                    severity:
                        'warning',
                    icon:
                        '🕒',
                    title:
                        'Pending Invoice Expired',
                    message:
                        $expiredPendingCount.' transaksi pending sudah melewati expires_at.',
                    count:
                        $expiredPendingCount,
                    actionLabel:
                        'Cek',
                    url:
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.index',
                            parameters: [
                                'status' =>
                                    Transaction::STATUS_PENDING,
                            ]
                        )
                );
        }

        $failedTodayCount =
            $this->failedTransactionsToday();

        if ($failedTodayCount > 0) {
            $today =
                now()
                    ->timezone(
                        'Asia/Jakarta'
                    )
                    ->toDateString();

            $items[] =
                $this->makeNotification(
                    id:
                        'failed-transactions-today',
                    type:
                        'transaction',
                    severity:
                        'danger',
                    icon:
                        '❌',
                    title:
                        'Failed Transactions Today',
                    message:
                        $failedTodayCount.' transaksi gagal hari ini.',
                    count:
                        $failedTodayCount,
                    actionLabel:
                        'Cek',
                    url:
                        $this->routeUrl(
                            name:
                                'superadmin.transactions.index',
                            parameters: [
                                'status' =>
                                    Transaction::STATUS_FAILED,

                                'date_from' =>
                                    $today,

                                'date_to' =>
                                    $today,
                            ]
                        )
                );
        }

        $failedJobsCount =
            $this->tableCount(
                table:
                    'failed_jobs'
            );

        if ($failedJobsCount > 0) {
            $items[] =
                $this->makeNotification(
                    id:
                        'failed-queue-jobs',
                    type:
                        'queue',
                    severity:
                        'danger',
                    icon:
                        '⚡',
                    title:
                        'Failed Queue Jobs',
                    message:
                        $failedJobsCount.' job gagal ditemukan.',
                    count:
                        $failedJobsCount,
                    actionLabel:
                        'Queue',
                    url:
                        $this->routeUrl(
                            name:
                                'superadmin.queue-monitoring.index'
                        )
                );
        }

        return $items;
    }

    /**
     * Notifikasi integrasi API.
     *
     * @return array<int, array<string, mixed>>
     */
    private function integrationNotifications(): array
    {
        $items = [];

        try {
            if (! Schema::hasTable('api_integrations')) {
                return [];
            }

            $inactiveIntegrations =
                ApiIntegration::query()
                    ->where(
                        'is_active',
                        false
                    )
                    ->get();

            foreach ($inactiveIntegrations as $integration) {
                $items[] =
                    $this->makeNotification(
                        id:
                            'inactive-integration-'.$integration->id,
                        type:
                            'integration',
                        severity:
                            'warning',
                        icon:
                            '🔌',
                        title:
                            'API Inactive: '.$this->integrationLabel(
                                service:
                                    $integration->service
                            ),
                        message:
                            'Integrasi '.$this->integrationLabel(
                                service:
                                    $integration->service
                            ).' sedang nonaktif.',
                        count:
                            1,
                        actionLabel:
                            'API',
                        url:
                            $this->routeUrl(
                                name:
                                    'superadmin.integrations.index'
                            ),
                        createdAt:
                            $integration->updated_at
                    );
            }

            $failedTests =
                ApiIntegration::query()
                    ->where(
                        'last_test_status',
                        'failed'
                    )
                    ->get();

            foreach ($failedTests as $integration) {
                $items[] =
                    $this->makeNotification(
                        id:
                            'failed-test-integration-'.$integration->id,
                        type:
                            'integration',
                        severity:
                            'danger',
                        icon:
                            '🧪',
                        title:
                            'API Test Failed: '.$this->integrationLabel(
                                service:
                                    $integration->service
                            ),
                        message:
                            'Tes koneksi '.$this->integrationLabel(
                                service:
                                    $integration->service
                            ).' gagal.',
                        count:
                            1,
                        actionLabel:
                            'Test',
                        url:
                            $this->routeUrl(
                                name:
                                    'superadmin.integrations.index'
                            ),
                        createdAt:
                            $integration->last_tested_at
                            ?: $integration->updated_at
                    );
            }
        } catch (Throwable) {
            return [];
        }

        return $items;
    }

    /**
     * Notifikasi audit penting terbaru.
     *
     * @return array<int, array<string, mixed>>
     */
    private function auditNotifications(): array
    {
        try {
            if (! Schema::hasTable('transaction_logs')) {
                return [];
            }

            return TransactionLog::query()
                ->with([
                    'transaction',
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
                                '%midtrans%',
                            ]
                        );
                })
                ->latest()
                ->limit(
                    10
                )
                ->get()
                ->map(
                    function (TransactionLog $log): array {
                        $event =
                            mb_strtolower(
                                (string) $log->event
                            );

                        $severity =
                            str_contains($event, 'failed')
                            ||
                            str_contains($event, 'expired')
                                ? 'danger'
                                : (
                                    str_contains($event, 'manual_review')
                                        ? 'warning'
                                        : 'info'
                                );

                        return $this->makeNotification(
                            id:
                                'audit-log-'.$log->id,
                            type:
                                'audit',
                            severity:
                                $severity,
                            icon:
                                $this->auditIcon(
                                    event:
                                        $log->event
                                ),
                            title:
                                $this->eventLabel(
                                    event:
                                        $log->event
                                ),
                            message:
                                ($log->transaction?->invoice_code ?: 'No Invoice')
                                .' — '
                                .($log->message ?: 'Audit log terbaru.'),
                            count:
                                1,
                            actionLabel:
                                'Audit',
                            url:
                                $log->transaction
                                    ? $this->routeUrl(
                                        name:
                                            'superadmin.transactions.audit.show',
                                        parameters:
                                            $log->transaction
                                    )
                                    : $this->routeUrl(
                                        name:
                                            'superadmin.transactions.audit.index'
                                    ),
                            createdAt:
                                $log->created_at
                        );
                    }
                )
                ->values()
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Format struktur notifikasi.
     *
     * @return array<string, mixed>
     */
    private function makeNotification(
        string $id,
        string $type,
        string $severity,
        string $icon,
        string $title,
        string $message,
        int $count,
        string $actionLabel,
        ?string $url,
        mixed $createdAt = null
    ): array {
        $createdAt =
            $createdAt
            ?: now();

        return [
            'id' =>
                $id,

            'type' =>
                $type,

            'severity' =>
                $severity,

            'severity_weight' =>
                $this->severityWeight(
                    severity:
                        $severity
                ),

            'icon' =>
                $icon,

            'title' =>
                $title,

            'message' =>
                $message,

            'count' =>
                $count,

            'countLabel' =>
                $count > 99
                    ? '99+'
                    : (string) $count,

            'actionLabel' =>
                $actionLabel,

            'url' =>
                $url,

            'createdAt' =>
                $this->dateTimeLabel(
                    value:
                        $createdAt
                ),

            'timestamp' =>
                method_exists(
                    $createdAt,
                    'timestamp'
                )
                    ? $createdAt->timestamp
                    : now()->timestamp,
        ];
    }

    /**
     * Cek apakah notifikasi masih active dan unread.
     */
    private function shouldShow(string $notificationId): bool
    {
        if ($notificationId === '') {
            return false;
        }

        $userId =
            Auth::id();

        if (! $userId) {
            return false;
        }

        try {
            if (! Schema::hasTable('super_admin_notification_states')) {
                return true;
            }

            $state =
                SuperAdminNotificationState::query()
                    ->where(
                        'user_id',
                        $userId
                    )
                    ->where(
                        'notification_id',
                        $notificationId
                    )
                    ->first();

            if (! $state) {
                return true;
            }

            if ($state->dismissed_at !== null) {
                return false;
            }

            if ($state->is_read) {
                return false;
            }

            return true;
        } catch (Throwable) {
            return true;
        }
    }

    private function manualReviewCount(): int
    {
        try {
            if (! Schema::hasTable('payments')) {
                return 0;
            }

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
            if (! Schema::hasTable('payments')) {
                return 0;
            }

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
            if (! Schema::hasTable('transactions')) {
                return 0;
            }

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
            if (! Schema::hasTable('transactions')) {
                return 0;
            }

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

    private function severityWeight(string $severity): int
    {
        return match ($severity) {
            'danger' =>
                3,

            'warning' =>
                2,

            default =>
                1,
        };
    }

    private function integrationLabel(?string $service): string
    {
        return Str::headline(
            (string) $service
        );
    }

    private function eventLabel(?string $event): string
    {
        if (! filled($event)) {
            return 'Audit Log';
        }

        return Str::headline(
            str_replace(
                '_',
                ' ',
                (string) $event
            )
        );
    }

    private function auditIcon(?string $event): string
    {
        $event =
            mb_strtolower(
                (string) $event
            );

        if (str_contains($event, 'manual_review')) {
            return '⚠️';
        }

        if (str_contains($event, 'midtrans')) {
            return '💳';
        }

        if (str_contains($event, 'expired')) {
            return '⌛';
        }

        if (str_contains($event, 'failed')) {
            return '❌';
        }

        return '📌';
    }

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
