<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\Payment;
use App\Models\SuperAdminNotificationState;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SuperAdminSidebarBadgeService
{
    /**
     * Ambil semua badge sidebar Super Admin.
     *
     * @return array<string, array<string, mixed>>
     */
    public function badges(): array
    {
        return Cache::remember(
            $this->cacheKey(),
            now()->addSeconds(30),
            fn (): array => $this->freshBadges()
        );
    }

    /**
     * Bersihkan cache badge untuk user saat ini.
     */
    public function clearCurrentUserCache(): void
    {
        Cache::forget(
            $this->cacheKey()
        );
    }

    /**
     * Bersihkan cache badge user tertentu.
     */
    public function clearUserCache(?int $userId): void
    {
        if (! $userId) {
            return;
        }

        Cache::forget(
            $this->cacheKey(
                userId:
                    $userId
            )
        );
    }

    /**
     * Cache key per user agar read/dismiss tidak tercampur antar Super Admin.
     */
    private function cacheKey(?int $userId = null): string
    {
        $userId =
            $userId
            ?: (
                Auth::id()
                ?: 0
            );

        return 'superadmin.sidebar.badges.user.'.$userId;
    }

    /**
     * Hitung badge dari database.
     *
     * @return array<string, array<string, mixed>>
     */
    private function freshBadges(): array
    {
        $manualReviewRaw =
            $this->manualReviewCount();

        $latePaidRaw =
            $this->latePaidAfterExpiredCount();

        $expiredPendingRaw =
            $this->expiredPendingCount();

        $failedTodayRaw =
            $this->failedTransactionsToday();

        $failedJobsRaw =
            $this->tableCount(
                table:
                    'failed_jobs'
            );

        $manualReview =
            $this->activeUnreadCount(
                notificationId:
                    'manual-review-active',
                rawCount:
                    $manualReviewRaw
            );

        $latePaid =
            $this->activeUnreadCount(
                notificationId:
                    'late-paid-after-expired',
                rawCount:
                    $latePaidRaw
            );

        $expiredPending =
            $this->activeUnreadCount(
                notificationId:
                    'expired-pending-transactions',
                rawCount:
                    $expiredPendingRaw
            );

        $failedToday =
            $this->activeUnreadCount(
                notificationId:
                    'failed-transactions-today',
                rawCount:
                    $failedTodayRaw
            );

        $failedJobs =
            $this->activeUnreadCount(
                notificationId:
                    'failed-queue-jobs',
                rawCount:
                    $failedJobsRaw
            );

        $integrationAttention =
            $this->integrationAttentionUnreadCount();

        $auditToday =
            $this->importantAuditTodayUnreadCount();

        $securityAlerts =
            $this->securityAlertCount();

        $transactionsAttention =
            $manualReview
            +
            $latePaid
            +
            $expiredPending
            +
            $failedToday;

        $notificationCenterTotal =
            $transactionsAttention
            +
            $failedJobs
            +
            $integrationAttention
            +
            $auditToday
            +
            $securityAlerts;

        $dangerTotal =
            $latePaid
            +
            $failedToday
            +
            $failedJobs
            +
            $securityAlerts;

        return [
            'transactions_attention' =>
                $this->badge(
                    count:
                        $transactionsAttention,
                    tone:
                        $dangerTotal > 0
                            ? 'rose'
                            : (
                                $transactionsAttention > 0
                                    ? 'amber'
                                    : 'emerald'
                            )
                ),

            'manual_review' =>
                $this->badge(
                    count:
                        $manualReview,
                    tone:
                        $manualReview > 0
                            ? 'amber'
                            : 'emerald'
                ),

            'late_paid' =>
                $this->badge(
                    count:
                        $latePaid,
                    tone:
                        $latePaid > 0
                            ? 'rose'
                            : 'emerald'
                ),

            'expired_pending' =>
                $this->badge(
                    count:
                        $expiredPending,
                    tone:
                        $expiredPending > 0
                            ? 'orange'
                            : 'emerald'
                ),

            'failed_today' =>
                $this->badge(
                    count:
                        $failedToday,
                    tone:
                        $failedToday > 0
                            ? 'rose'
                            : 'emerald'
                ),

            'failed_jobs' =>
                $this->badge(
                    count:
                        $failedJobs,
                    tone:
                        $failedJobs > 0
                            ? 'rose'
                            : 'emerald'
                ),

            'integration_attention' =>
                $this->badge(
                    count:
                        $integrationAttention,
                    tone:
                        $integrationAttention > 0
                            ? 'amber'
                            : 'emerald'
                ),

            'audit_today' =>
                $this->badge(
                    count:
                        $auditToday,
                    tone:
                        $auditToday > 0
                            ? 'cyan'
                            : 'emerald'
                ),

            'notification_security_alert' =>
                $this->badge(
                    count:
                        $securityAlerts,
                    tone:
                        $securityAlerts > 0
                            ? 'rose'
                            : 'emerald'
                ),

            'notification_center' =>
                $this->badge(
                    count:
                        $notificationCenterTotal,
                    tone:
                        $dangerTotal > 0
                            ? 'rose'
                            : (
                                $notificationCenterTotal > 0
                                    ? 'amber'
                                    : 'emerald'
                            )
                ),
        ];
    }

    /**
     * Format data badge.
     *
     * @return array<string, mixed>
     */
    private function badge(
        int $count,
        string $tone
    ): array {
        return [
            'count' =>
                $count,

            'label' =>
                $count > 99
                    ? '99+'
                    : (string) $count,

            'tone' =>
                $tone,
        ];
    }

    /**
     * Hitung raw count hanya jika notification id belum read/dismiss.
     */
    private function activeUnreadCount(
        string $notificationId,
        int $rawCount
    ): int {
        if ($rawCount <= 0) {
            return 0;
        }

        return $this->shouldCountNotification(
            notificationId:
                $notificationId
        )
            ? $rawCount
            : 0;
    }

    /**
     * Apakah notification id masih dihitung sebagai badge?
     */
    private function shouldCountNotification(string $notificationId): bool
    {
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

    /**
     * Hitung integration attention yang masih unread active.
     */
    private function integrationAttentionUnreadCount(): int
    {
        try {
            if (! Schema::hasTable('api_integrations')) {
                return 0;
            }

            $count =
                0;

            $inactiveIntegrations =
                ApiIntegration::query()
                    ->where(
                        'is_active',
                        false
                    )
                    ->get([
                        'id',
                    ]);

            foreach ($inactiveIntegrations as $integration) {
                if (
                    $this->shouldCountNotification(
                        notificationId:
                            'inactive-integration-'.$integration->id
                    )
                ) {
                    $count++;
                }
            }

            $failedTestIntegrations =
                ApiIntegration::query()
                    ->where(
                        'last_test_status',
                        'failed'
                    )
                    ->get([
                        'id',
                    ]);

            foreach ($failedTestIntegrations as $integration) {
                if (
                    $this->shouldCountNotification(
                        notificationId:
                            'failed-test-integration-'.$integration->id
                    )
                ) {
                    $count++;
                }
            }

            return $count;
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Hitung audit penting hari ini yang masih unread active.
     */
    private function importantAuditTodayUnreadCount(): int
    {
        try {
            if (! Schema::hasTable('transaction_logs')) {
                return 0;
            }

            $today =
                now()
                    ->timezone(
                        'Asia/Jakarta'
                    )
                    ->toDateString();

            return TransactionLog::query()
                ->whereDate(
                    'created_at',
                    $today
                )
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
                    20
                )
                ->get([
                    'id',
                ])
                ->filter(
                    fn (TransactionLog $log): bool =>
                        $this->shouldCountNotification(
                            notificationId:
                                'audit-log-'.$log->id
                        )
                )
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Hitung security alert dari Notification Action Logs.
     */
    private function securityAlertCount(): int
    {
        try {
            if (! Schema::hasTable('super_admin_notification_action_logs')) {
                return 0;
            }

            $summary =
                app(
                    SuperAdminNotificationSecurityAlertService::class
                )
                    ->summary();

            return (int) (
                $summary[
                    'total'
                ]
                ??
                0
            );
        } catch (Throwable) {
            return 0;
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
}
