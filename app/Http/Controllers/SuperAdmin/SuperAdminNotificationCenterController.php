<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ApiIntegration;
use App\Models\Payment;
use App\Models\SuperAdminNotificationActionLog;
use App\Models\SuperAdminNotificationState;
use App\Models\Transaction;
use App\Models\TransactionLog;
use App\Services\SuperAdminNotificationSecurityAlertService;
use App\Services\SuperAdminNotificationActionLogger;
use App\Services\SuperAdminSidebarBadgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SuperAdminNotificationCenterController extends Controller
{
    /**
     * Menampilkan Notification Center Super Admin.
     */
    public function index(Request $request): View
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $allNotifications =
            $this->withNotificationStates(
                notifications:
                    $this->sortedNotifications()
            );

        $filteredNotifications =
            $this->applyFilters(
                notifications:
                    $allNotifications,
                filters:
                    $filters
            );

        return view(
            'pages.superadmin.notification-center.index',
            [
                'title' =>
                    'Super Admin Notification Center - IBAYSTORE',

                'notifications' =>
                    $this->paginate(
                        items:
                            $filteredNotifications,
                        request:
                            $request
                    ),

                'stats' =>
                    $this->stats(
                        notifications:
                            $allNotifications
                    ),

                'filteredStats' =>
                    $this->stats(
                        notifications:
                            $filteredNotifications
                    ),

                'filters' =>
                    $filters,

                'typeOptions' =>
                    $this->typeOptions(),

                'severityOptions' =>
                    $this->severityOptions(),

                'sourceOptions' =>
                    $this->sourceOptions(),

                'stateOptions' =>
                    $this->stateOptions(),

                'visibilityOptions' =>
                    $this->visibilityOptions(),

                'securityAlerts' =>
                    app(
                        SuperAdminNotificationSecurityAlertService::class
                    )
                        ->summary(),
            ]
        );
    }

    /**
     * Export Notification Center sesuai filter aktif.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $notifications =
            $this->applyFilters(
                notifications:
                    $this->withNotificationStates(
                        notifications:
                            $this->sortedNotifications()
                    ),
                filters:
                    $filters
            );

        $this->logNotificationAction(
            action:
                SuperAdminNotificationActionLog::ACTION_EXPORT_CSV,
            totalAffected:
                $notifications->count(),
            filters:
                $filters,
            metadata: [
                'exported_at' =>
                    now()
                        ->timezone(
                            'Asia/Jakarta'
                        )
                        ->toDateTimeString(),
            ]
        );

        $fileName =
            'superadmin-notification-center-'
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
                function () use ($notifications): void {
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
                            'Notification ID',
                            'Title',
                            'Message',
                            'Type',
                            'Source',
                            'Severity',
                            'Read Status',
                            'Dismiss Status',
                            'Read At',
                            'Dismissed At',
                            'Count',
                            'Action Label',
                            'URL',
                            'Invoice',
                            'Customer',
                            'Game',
                            'Product',
                            'From Status',
                            'To Status',
                            'Created At',
                            'Date',
                        ]
                    );

                    $notifications
                        ->each(
                            function (array $notification) use ($handle): void {
                                $extra =
                                    $notification['extra']
                                    ??
                                    [];

                                fputcsv(
                                    $handle,
                                    [
                                        $notification['id']
                                            ??
                                            '-',

                                        $notification['title']
                                            ??
                                            '-',

                                        $notification['message']
                                            ??
                                            '-',

                                        $notification['typeLabel']
                                            ??
                                            $notification['type']
                                            ??
                                            '-',

                                        $notification['sourceLabel']
                                            ??
                                            $notification['source']
                                            ??
                                            '-',

                                        $notification['severityLabel']
                                            ??
                                            $notification['severity']
                                            ??
                                            '-',

                                        (
                                            $notification['isRead']
                                            ??
                                            false
                                        )
                                            ? 'READ'
                                            : 'UNREAD',

                                        (
                                            $notification['isDismissed']
                                            ??
                                            false
                                        )
                                            ? 'DISMISSED'
                                            : 'ACTIVE',

                                        $notification['readAt']
                                            ??
                                            '-',

                                        $notification['dismissedAt']
                                            ??
                                            '-',

                                        (int) (
                                            $notification['count']
                                            ??
                                            0
                                        ),

                                        $notification['actionLabel']
                                            ??
                                            '-',

                                        $notification['url']
                                            ??
                                            '-',

                                        data_get(
                                            $extra,
                                            'invoice',
                                            '-'
                                        ),

                                        data_get(
                                            $extra,
                                            'customer',
                                            '-'
                                        ),

                                        data_get(
                                            $extra,
                                            'game',
                                            '-'
                                        ),

                                        data_get(
                                            $extra,
                                            'product',
                                            '-'
                                        ),

                                        data_get(
                                            $extra,
                                            'fromStatus',
                                            '-'
                                        ),

                                        data_get(
                                            $extra,
                                            'toStatus',
                                            '-'
                                        ),

                                        $notification['createdAt']
                                            ??
                                            '-',

                                        $notification['date']
                                            ??
                                            '-',
                                    ]
                                );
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
     * Tandai 1 notifikasi sudah dibaca.
     */
    public function markRead(Request $request): RedirectResponse
    {
        $validated =
            $request->validate([
                'notification_id' =>
                    [
                        'required',
                        'string',
                        'max:190',
                    ],
            ]);

        $notificationId =
            $validated[
                'notification_id'
            ];

        $this->stateFor(
            notificationId:
                $notificationId
        )
            ->markAsRead();

        $this->logNotificationAction(
            action:
                SuperAdminNotificationActionLog::ACTION_MARK_READ,
            notificationId:
                $notificationId,
            totalAffected:
                1
        );

        $this->clearSidebarBadgeCache();

        return back()
            ->with(
                'success',
                'Notifikasi berhasil ditandai sudah dibaca.'
            );
    }

    /**
     * Tandai semua notifikasi hasil filter sebagai sudah dibaca.
     */
    public function markAllRead(Request $request): RedirectResponse
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $notifications =
            $this->applyFilters(
                notifications:
                    $this->withNotificationStates(
                        notifications:
                            $this->sortedNotifications()
                    ),
                filters:
                    $filters
            );

        $total =
            0;

        $notifications
            ->pluck(
                'id'
            )
            ->filter()
            ->unique()
            ->each(
                function (string $notificationId) use (&$total): void {
                    $this->stateFor(
                        notificationId:
                            $notificationId
                    )
                        ->markAsRead();

                    $total++;
                }
            );

        $this->logNotificationAction(
            action:
                SuperAdminNotificationActionLog::ACTION_MARK_ALL_READ,
            totalAffected:
                $total,
            filters:
                $filters
        );

        $this->clearSidebarBadgeCache();

        return back()
            ->with(
                'success',
                'Semua notifikasi sesuai filter berhasil ditandai sudah dibaca.'
            );
    }

    /**
     * Dismiss / sembunyikan 1 notifikasi.
     */
    public function dismiss(Request $request): RedirectResponse
    {
        $validated =
            $request->validate([
                'notification_id' =>
                    [
                        'required',
                        'string',
                        'max:190',
                    ],
            ]);

        $notificationId =
            $validated[
                'notification_id'
            ];

        $this->stateFor(
            notificationId:
                $notificationId
        )
            ->dismiss();

        $this->logNotificationAction(
            action:
                SuperAdminNotificationActionLog::ACTION_DISMISS,
            notificationId:
                $notificationId,
            totalAffected:
                1
        );

        $this->clearSidebarBadgeCache();

        return back()
            ->with(
                'success',
                'Notifikasi berhasil disembunyikan.'
            );
    }

    /**
     * Bulk dismiss semua notifikasi sesuai filter aktif.
     */
    public function bulkDismiss(Request $request): RedirectResponse
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        $notifications =
            $this->applyFilters(
                notifications:
                    $this->withNotificationStates(
                        notifications:
                            $this->sortedNotifications()
                    ),
                filters:
                    $filters
            );

        $total =
            0;

        $notifications
            ->pluck(
                'id'
            )
            ->filter()
            ->unique()
            ->each(
                function (string $notificationId) use (&$total): void {
                    $this->stateFor(
                        notificationId:
                            $notificationId
                    )
                        ->dismiss();

                    $total++;
                }
            );

        $this->logNotificationAction(
            action:
                SuperAdminNotificationActionLog::ACTION_BULK_DISMISS,
            totalAffected:
                $total,
            filters:
                $filters
        );

        $this->clearSidebarBadgeCache();

        return back()
            ->with(
                'success',
                $total.' notifikasi sesuai filter berhasil disembunyikan.'
            );
    }

    /**
     * Bulk restore semua notifikasi sesuai filter aktif.
     */
    public function bulkRestore(Request $request): RedirectResponse
    {
        $filters =
            $this->filters(
                request:
                    $request
            );

        if (
            blank(
                $filters[
                    'visibility'
                ]
                ??
                null
            )
        ) {
            $filters[
                'visibility'
            ] =
                'dismissed';
        }

        $notifications =
            $this->applyFilters(
                notifications:
                    $this->withNotificationStates(
                        notifications:
                            $this->sortedNotifications()
                    ),
                filters:
                    $filters
            );

        $total =
            0;

        $notifications
            ->pluck(
                'id'
            )
            ->filter()
            ->unique()
            ->each(
                function (string $notificationId) use (&$total): void {
                    $this->stateFor(
                        notificationId:
                            $notificationId
                    )
                        ->restoreNotification();

                    $total++;
                }
            );

        $this->logNotificationAction(
            action:
                SuperAdminNotificationActionLog::ACTION_BULK_RESTORE,
            totalAffected:
                $total,
            filters:
                $filters
        );

        $this->clearSidebarBadgeCache();

        return back()
            ->with(
                'success',
                $total.' notifikasi berhasil ditampilkan kembali.'
            );
    }

    /**
     * Restore 1 notifikasi dismissed.
     */
    public function restore(Request $request): RedirectResponse
    {
        $validated =
            $request->validate([
                'notification_id' =>
                    [
                        'required',
                        'string',
                        'max:190',
                    ],
            ]);

        $notificationId =
            $validated[
                'notification_id'
            ];

        $this->stateFor(
            notificationId:
                $notificationId
        )
            ->restoreNotification();

        $this->logNotificationAction(
            action:
                SuperAdminNotificationActionLog::ACTION_RESTORE,
            notificationId:
                $notificationId,
            totalAffected:
                1
        );

        $this->clearSidebarBadgeCache();

        return back()
            ->with(
                'success',
                'Notifikasi berhasil ditampilkan kembali.'
            );
    }

    /**
     * Semua notifikasi penting sistem yang sudah diurutkan.
     */
    private function sortedNotifications(): Collection
    {
        return collect(
            $this->notifications()
        )
            ->sort(
                function (array $first, array $second): int {
                    $severityCompare =
                        (
                            $second[
                                'severity_weight'
                            ]
                            ??
                            0
                        )
                        <=>
                        (
                            $first[
                                'severity_weight'
                            ]
                            ??
                            0
                        );

                    if ($severityCompare !== 0) {
                        return $severityCompare;
                    }

                    return (
                        $second[
                            'timestamp'
                        ]
                        ??
                        0
                    )
                    <=>
                    (
                        $first[
                            'timestamp'
                        ]
                        ??
                        0
                    );
                }
            )
            ->values();
    }

    /**
     * Pasang state read/dismiss ke setiap notifikasi.
     */
    private function withNotificationStates(Collection $notifications): Collection
    {
        $userId =
            Auth::id();

        if (! $userId) {
            return $notifications;
        }

        if (! Schema::hasTable('super_admin_notification_states')) {
            return $notifications;
        }

        $ids =
            $notifications
                ->pluck(
                    'id'
                )
                ->filter()
                ->unique()
                ->values();

        if ($ids->isEmpty()) {
            return $notifications;
        }

        $states =
            SuperAdminNotificationState::query()
                ->where(
                    'user_id',
                    $userId
                )
                ->whereIn(
                    'notification_id',
                    $ids
                )
                ->get()
                ->keyBy(
                    'notification_id'
                );

        return $notifications
            ->map(
                function (array $notification) use ($states): array {
                    $state =
                        $states->get(
                            $notification[
                                'id'
                            ]
                        );

                    $isRead =
                        (bool) (
                            $state?->is_read
                            ??
                            false
                        );

                    $isDismissed =
                        $state?->dismissed_at !== null;

                    return array_merge(
                        $notification,
                        [
                            'is_read' =>
                                $isRead,

                            'isRead' =>
                                $isRead,

                            'is_dismissed' =>
                                $isDismissed,

                            'isDismissed' =>
                                $isDismissed,

                            'read_at' =>
                                $state?->read_at
                                    ? $this->dateTimeLabel(
                                        value:
                                            $state->read_at
                                    )
                                    : '-',

                            'readAt' =>
                                $state?->read_at
                                    ? $this->dateTimeLabel(
                                        value:
                                            $state->read_at
                                    )
                                    : '-',

                            'dismissed_at' =>
                                $state?->dismissed_at
                                    ? $this->dateTimeLabel(
                                        value:
                                            $state->dismissed_at
                                    )
                                    : '-',

                            'dismissedAt' =>
                                $state?->dismissed_at
                                    ? $this->dateTimeLabel(
                                        value:
                                            $state->dismissed_at
                                    )
                                    : '-',
                        ]
                    );
                }
            )
            ->values();
    }

    /**
     * Ambil / buat state untuk 1 notifikasi.
     */
    private function stateFor(string $notificationId): SuperAdminNotificationState
    {
        $userId =
            Auth::id();

        if (! $userId) {
            abort(
                403
            );
        }

        return SuperAdminNotificationState::query()
            ->firstOrCreate(
                [
                    'user_id' =>
                        $userId,

                    'notification_id' =>
                        $notificationId,
                ],
                [
                    'is_read' =>
                        false,

                    'metadata_json' =>
                        [],
                ]
            );
    }

    /**
     * Bersihkan cache badge sidebar setelah state berubah.
     */
    private function clearSidebarBadgeCache(): void
    {
        try {
            app(
                SuperAdminSidebarBadgeService::class
            )
                ->clearCurrentUserCache();
        } catch (Throwable) {
            //
        }
    }

    /**
     * Simpan activity log untuk aksi Notification Center.
     */
    private function logNotificationAction(
        string $action,
        ?string $notificationId = null,
        int $totalAffected = 1,
        array $filters = [],
        array $metadata = []
    ): void {
        try {
            $notification =
                $notificationId
                    ? $this->notificationSnapshot(
                        notificationId:
                            $notificationId
                    )
                    : null;

            app(
                SuperAdminNotificationActionLogger::class
            )
                ->log(
                    action:
                        $action,
                    notificationId:
                        $notificationId,
                    notification:
                        $notification,
                    totalAffected:
                        $totalAffected,
                    filters:
                        $filters,
                    metadata:
                        $metadata
                );
        } catch (Throwable) {
            //
        }
    }

    /**
     * Ambil snapshot notifikasi berdasarkan ID.
     *
     * @return array<string, mixed>|null
     */
    private function notificationSnapshot(string $notificationId): ?array
    {
        try {
            $notification =
                $this
                    ->sortedNotifications()
                    ->firstWhere(
                        'id',
                        $notificationId
                    );

            return is_array(
                $notification
            )
                ? $notification
                : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Semua notifikasi penting sistem.
     *
     * @return array<int, array<string, mixed>>
     */
    private function notifications(): array
    {
        return array_merge(
            $this->systemNotifications(),
            $this->integrationNotifications(),
            $this->auditNotifications()
        );
    }

    /**
     * Notifikasi dari kondisi sistem dan transaksi.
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
                    source:
                        'payment',
                    severity:
                        'warning',
                    icon:
                        '⚠️',
                    title:
                        'Manual Review Required',
                    message:
                        $manualReviewCount.' transaksi membutuhkan pengecekan manual Super Admin.',
                    count:
                        $manualReviewCount,
                    actionLabel:
                        'Buka Manual Review',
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
                        'manual_review',
                    source:
                        'payment',
                    severity:
                        'danger',
                    icon:
                        '⌛',
                    title:
                        'Late Paid After Expired',
                    message:
                        $latePaidCount.' pembayaran diterima setelah invoice lokal kedaluwarsa.',
                    count:
                        $latePaidCount,
                    actionLabel:
                        'Cek Late Paid',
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
                    source:
                        'system',
                    severity:
                        'warning',
                    icon:
                        '🕒',
                    title:
                        'Pending Invoice Expired',
                    message:
                        $expiredPendingCount.' transaksi pending sudah melewati waktu expired.',
                    count:
                        $expiredPendingCount,
                    actionLabel:
                        'Cek Pending',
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
                    source:
                        'system',
                    severity:
                        'danger',
                    icon:
                        '❌',
                    title:
                        'Failed Transactions Today',
                    message:
                        $failedTodayCount.' transaksi gagal hari ini dan perlu diperiksa.',
                    count:
                        $failedTodayCount,
                    actionLabel:
                        'Cek Failed',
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
                    source:
                        'queue',
                    severity:
                        'danger',
                    icon:
                        '⚡',
                    title:
                        'Failed Queue Jobs',
                    message:
                        $failedJobsCount.' job gagal ditemukan pada tabel failed_jobs.',
                    count:
                        $failedJobsCount,
                    actionLabel:
                        'Queue Monitoring',
                    url:
                        $this->routeUrl(
                            name:
                                'superadmin.queue-monitoring.index'
                        )
                );
        }

        if ($items === []) {
            $items[] =
                $this->makeNotification(
                    id:
                        'system-clear',
                    type:
                        'system',
                    source:
                        'system',
                    severity:
                        'info',
                    icon:
                        '✅',
                    title:
                        'System Looks Good',
                    message:
                        'Belum ada notifikasi penting yang membutuhkan tindakan cepat.',
                    count:
                        0,
                    actionLabel:
                        'Buka Dashboard',
                    url:
                        $this->routeUrl(
                            name:
                                'superadmin.dashboard'
                        )
                );
        }

        return $items;
    }

    /**
     * Notifikasi dari integrasi API.
     *
     * @return array<int, array<string, mixed>>
     */
    private function integrationNotifications(): array
    {
        $items = [];

        try {
            if (! Schema::hasTable('api_integrations')) {
                return $items;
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
                        source:
                            'integration',
                        severity:
                            'warning',
                        icon:
                            '🔌',
                        title:
                            'Integration Inactive: '.$this->integrationLabel(
                                service:
                                    $integration->service
                            ),
                        message:
                            'Integrasi '.$this->integrationLabel(
                                service:
                                    $integration->service
                            ).' sedang nonaktif. Cek konfigurasi API jika fitur terkait tidak berjalan.',
                        count:
                            1,
                        actionLabel:
                            'Kelola Integrasi',
                        url:
                            $this->routeUrl(
                                name:
                                    'superadmin.integrations.index'
                            ),
                        createdAt:
                            $integration->updated_at
                    );
            }

            $failedTestIntegrations =
                ApiIntegration::query()
                    ->where(
                        'last_test_status',
                        'failed'
                    )
                    ->get();

            foreach ($failedTestIntegrations as $integration) {
                $items[] =
                    $this->makeNotification(
                        id:
                            'failed-test-integration-'.$integration->id,
                        type:
                            'integration',
                        source:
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
                            'Tes koneksi API '.$this->integrationLabel(
                                service:
                                    $integration->service
                            ).' terakhir gagal. Periksa credential, mode sandbox/production, dan koneksi server.',
                        count:
                            1,
                        actionLabel:
                            'Test Ulang API',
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
            return $items;
        }

        return $items;
    }

    /**
     * Notifikasi dari transaction_logs penting.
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
                ->get()
                ->map(
                    function (TransactionLog $log): array {
                        $transaction =
                            $log->transaction;

                        $event =
                            mb_strtolower(
                                (string) $log->event
                            );

                        $severity =
                            str_contains(
                                $event,
                                'failed'
                            )
                            ||
                            str_contains(
                                $event,
                                'expired'
                            )
                                ? 'danger'
                                : (
                                    str_contains(
                                        $event,
                                        'manual_review'
                                    )
                                        ? 'warning'
                                        : 'info'
                                );

                        return $this->makeNotification(
                            id:
                                'audit-log-'.$log->id,
                            type:
                                'audit',
                            source:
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
                                ($transaction?->invoice_code ?: 'No Invoice')
                                .' — '
                                .($log->message ?: 'Tidak ada pesan log.'),
                            count:
                                1,
                            actionLabel:
                                'Buka Audit',
                            url:
                                $transaction
                                    ? $this->routeUrl(
                                        name:
                                            'superadmin.transactions.audit.show',
                                        parameters:
                                            $transaction
                                    )
                                    : $this->routeUrl(
                                        name:
                                            'superadmin.transactions.audit.index'
                                    ),
                            createdAt:
                                $log->created_at,
                            extra: [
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

                                'fromStatus' =>
                                    $log->from_status
                                    ?: '-',

                                'toStatus' =>
                                    $log->to_status
                                    ?: '-',
                            ]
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
     * Filter notifikasi.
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

            'type' =>
                trim(
                    $request
                        ->string(
                            'type'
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

            'source' =>
                trim(
                    $request
                        ->string(
                            'source'
                        )
                        ->toString()
                ),

            'state' =>
                trim(
                    $request
                        ->string(
                            'state'
                        )
                        ->toString()
                ),

            'visibility' =>
                trim(
                    $request
                        ->string(
                            'visibility'
                        )
                        ->toString()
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
     * Terapkan filter ke collection notifikasi.
     */
    private function applyFilters(
        Collection $notifications,
        array $filters
    ): Collection {
        return $notifications
            ->filter(
                function (array $notification) use ($filters): bool {
                    $visibility =
                        ($filters['visibility'] ?? '') !== ''
                            ? $filters['visibility']
                            : 'active';

                    if (
                        $visibility === 'active'
                        &&
                        ($notification['isDismissed'] ?? false)
                    ) {
                        return false;
                    }

                    if (
                        $visibility === 'dismissed'
                        &&
                        ! ($notification['isDismissed'] ?? false)
                    ) {
                        return false;
                    }

                    if (
                        ($filters['state'] ?? '') === 'unread'
                        &&
                        ($notification['isRead'] ?? false)
                    ) {
                        return false;
                    }

                    if (
                        ($filters['state'] ?? '') === 'read'
                        &&
                        ! ($notification['isRead'] ?? false)
                    ) {
                        return false;
                    }

                    if (
                        ($filters['type'] ?? '') !== ''
                        &&
                        $notification['type'] !== $filters['type']
                    ) {
                        return false;
                    }

                    if (
                        ($filters['severity'] ?? '') !== ''
                        &&
                        $notification['severity'] !== $filters['severity']
                    ) {
                        return false;
                    }

                    if (
                        ($filters['source'] ?? '') !== ''
                        &&
                        $notification['source'] !== $filters['source']
                    ) {
                        return false;
                    }

                    if (($filters['date_from'] ?? '') !== '') {
                        if (($notification['date'] ?? '') < $filters['date_from']) {
                            return false;
                        }
                    }

                    if (($filters['date_to'] ?? '') !== '') {
                        if (($notification['date'] ?? '') > $filters['date_to']) {
                            return false;
                        }
                    }

                    if (($filters['search'] ?? '') !== '') {
                        $keyword =
                            mb_strtolower(
                                $filters['search']
                            );

                        $haystack =
                            mb_strtolower(
                                implode(
                                    ' ',
                                    [
                                        $notification['id'] ?? '',
                                        $notification['title'] ?? '',
                                        $notification['message'] ?? '',
                                        $notification['type'] ?? '',
                                        $notification['source'] ?? '',
                                        $notification['severity'] ?? '',
                                        data_get($notification, 'extra.invoice', ''),
                                        data_get($notification, 'extra.customer', ''),
                                        data_get($notification, 'extra.game', ''),
                                        data_get($notification, 'extra.product', ''),
                                    ]
                                )
                            );

                        if (! str_contains($haystack, $keyword)) {
                            return false;
                        }
                    }

                    return true;
                }
            )
            ->values();
    }

    /**
     * Statistik notification center.
     *
     * @return array<string, int>
     */
    private function stats(Collection $notifications): array
    {
        return [
            'total' =>
                $notifications->count(),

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

            'info' =>
                $notifications
                    ->where(
                        'severity',
                        'info'
                    )
                    ->count(),

            'manualReview' =>
                $notifications
                    ->where(
                        'type',
                        'manual_review'
                    )
                    ->count(),

            'audit' =>
                $notifications
                    ->where(
                        'type',
                        'audit'
                    )
                    ->count(),

            'unread' =>
                $notifications
                    ->where(
                        'isRead',
                        false
                    )
                    ->count(),

            'read' =>
                $notifications
                    ->where(
                        'isRead',
                        true
                    )
                    ->count(),

            'dismissed' =>
                $notifications
                    ->where(
                        'isDismissed',
                        true
                    )
                    ->count(),
        ];
    }

    /**
     * Buat struktur notifikasi.
     *
     * @return array<string, mixed>
     */
    private function makeNotification(
        string $id,
        string $type,
        string $source,
        string $severity,
        string $icon,
        string $title,
        string $message,
        int $count,
        string $actionLabel,
        ?string $url,
        mixed $createdAt = null,
        array $extra = []
    ): array {
        $createdAt =
            $createdAt
            ?: now();

        $timestamp =
            method_exists(
                $createdAt,
                'timestamp'
            )
                ? $createdAt->timestamp
                : now()->timestamp;

        return [
            'id' =>
                $id,

            'type' =>
                $type,

            'typeLabel' =>
                $this->typeOptions()[$type]
                ??
                Str::headline(
                    $type
                ),

            'source' =>
                $source,

            'sourceLabel' =>
                $this->sourceOptions()[$source]
                ??
                Str::headline(
                    $source
                ),

            'severity' =>
                $severity,

            'severityLabel' =>
                $this->severityOptions()[$severity]
                ??
                Str::headline(
                    $severity
                ),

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

            'actionLabel' =>
                $actionLabel,

            'url' =>
                $url,

            'createdAt' =>
                $this->dateTimeLabel(
                    value:
                        $createdAt
                ),

            'date' =>
                method_exists(
                    $createdAt,
                    'timezone'
                )
                    ? $createdAt
                        ->timezone(
                            'Asia/Jakarta'
                        )
                        ->toDateString()
                    : now()
                        ->timezone(
                            'Asia/Jakarta'
                        )
                        ->toDateString(),

            'timestamp' =>
                $timestamp,

            'extra' =>
                $extra,

            'is_read' =>
                false,

            'isRead' =>
                false,

            'is_dismissed' =>
                false,

            'isDismissed' =>
                false,

            'read_at' =>
                '-',

            'readAt' =>
                '-',

            'dismissed_at' =>
                '-',

            'dismissedAt' =>
                '-',
        ];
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

    private function paginate(
        Collection $items,
        Request $request
    ): LengthAwarePaginator {
        $page =
            max(
                1,
                (int) $request->query(
                    'page',
                    1
                )
            );

        $perPage =
            12;

        return new LengthAwarePaginator(
            $items
                ->forPage(
                    $page,
                    $perPage
                )
                ->values(),
            $items
                ->count(),
            $perPage,
            $page,
            [
                'path' =>
                    $request->url(),

                'query' =>
                    $request->query(),
            ]
        );
    }

    /**
     * @return array<string, string>
     */
    private function typeOptions(): array
    {
        return [
            'system' =>
                'System',

            'transaction' =>
                'Transaction',

            'manual_review' =>
                'Manual Review',

            'queue' =>
                'Queue',

            'integration' =>
                'Integration',

            'audit' =>
                'Audit Log',
        ];
    }

    /**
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
     * @return array<string, string>
     */
    private function sourceOptions(): array
    {
        return [
            'system' =>
                'System',

            'payment' =>
                'Payment',

            'queue' =>
                'Queue',

            'integration' =>
                'Integration',

            'audit' =>
                'Audit',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function stateOptions(): array
    {
        return [
            '' =>
                'Semua State',

            'unread' =>
                'Unread',

            'read' =>
                'Read',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function visibilityOptions(): array
    {
        return [
            'active' =>
                'Active',

            'dismissed' =>
                'Dismissed',

            'all' =>
                'All',
        ];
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
