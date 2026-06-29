<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ApiIntegration;
use App\Models\Game;
use App\Models\MembershipOrder;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WalletDeposit;
use App\Services\SuperAdminActionCenterService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class SuperAdminDashboardController extends Controller
{
    /**
     * Menampilkan dashboard Super Admin dengan data asli database.
     */
    public function __invoke(): View
    {
        return view(
            'pages.superadmin.dashboard',
            [
                'title' =>
                    'Super Admin Dashboard - IBAYSTORE',

                'systemOverview' =>
                    $this->systemOverview(),

                'mainStats' =>
                    $this->mainStats(),

                'businessStats' =>
                    $this->businessStats(),

                'serviceStatuses' =>
                    $this->serviceStatuses(),

                'recentTransactions' =>
                    $this->recentTransactions(),

                'recentUsers' =>
                    $this->recentUsers(),

                'integrationStatuses' =>
                    $this->integrationStatuses(),

                'dailyTransactionChart' =>
                    $this->dailyTransactionChart(),

                'alerts' =>
                    $this->alerts(),

                'actionCenter' =>
                    app(
                        SuperAdminActionCenterService::class
                    )
                        ->summary(),
            ]
        );
    }

    /**
     * Ringkasan status sistem.
     *
     * @return array<string, mixed>
     */
    private function systemOverview(): array
    {
        $databaseOnline =
            $this->databaseOnline();

        $failedJobs =
            $this->tableCount(
                table:
                    'failed_jobs'
            );

        $pendingJobs =
            $this->tableCount(
                table:
                    'jobs'
            );

        $inactiveIntegrations =
            $this->inactiveIntegrationsCount();

        $manualReviewCount =
            $this->manualReviewCount();

        $latePaidCount =
            $this->latePaidAfterExpiredCount();

        $criticalAlerts =
            0;

        if (! $databaseOnline) {
            $criticalAlerts++;
        }

        if ($failedJobs > 0) {
            $criticalAlerts++;
        }

        if ($inactiveIntegrations > 0) {
            $criticalAlerts++;
        }

        if ($manualReviewCount > 0) {
            $criticalAlerts++;
        }

        if ($latePaidCount > 0) {
            $criticalAlerts++;
        }

        $status =
            $criticalAlerts === 0
                ? 'operational'
                : 'warning';

        return [
            'status' =>
                $status,

            'statusLabel' =>
                $status === 'operational'
                    ? 'All Systems Operational'
                    : 'Needs Attention',

            'headline' =>
                $status === 'operational'
                    ? 'Sistem Berjalan Normal'
                    : 'Sistem Perlu Dicek',

            'description' =>
                $status === 'operational'
                    ? 'Website public, database, queue, transaksi, dan integrasi utama berjalan normal.'
                    : 'Ada beberapa komponen yang perlu diperiksa oleh Super Admin.',

            'databaseOnline' =>
                $databaseOnline,

            'pendingJobs' =>
                $pendingJobs,

            'failedJobs' =>
                $failedJobs,

            'inactiveIntegrations' =>
                $inactiveIntegrations,

            'manualReviewCount' =>
                $manualReviewCount,

            'latePaidCount' =>
                $latePaidCount,

            'securityScore' =>
                $this->securityScore(
                    failedJobs:
                        $failedJobs,
                    inactiveIntegrations:
                        $inactiveIntegrations,
                    databaseOnline:
                        $databaseOnline,
                    manualReviewCount:
                        $manualReviewCount,
                    latePaidCount:
                        $latePaidCount
                ),
        ];
    }

    /**
     * Statistik utama dashboard.
     *
     * @return array<int, array<string, mixed>>
     */
    private function mainStats(): array
    {
        $paidStatuses = [
            Transaction::STATUS_PAID,
            Transaction::STATUS_PROCESSING,
            Transaction::STATUS_SUCCESS,
        ];

        $totalRevenue =
            Transaction::query()
                ->whereIn(
                    'status',
                    $paidStatuses
                )
                ->sum(
                    'total_price'
                );

        $todayRevenue =
            Transaction::query()
                ->whereIn(
                    'status',
                    $paidStatuses
                )
                ->whereDate(
                    'created_at',
                    today()
                )
                ->sum(
                    'total_price'
                );

        $monthlyRevenue =
            Transaction::query()
                ->whereIn(
                    'status',
                    $paidStatuses
                )
                ->whereBetween(
                    'created_at',
                    [
                        now()
                            ->startOfMonth(),

                        now()
                            ->endOfMonth(),
                    ]
                )
                ->sum(
                    'total_price'
                );

        $totalTransactions =
            Transaction::query()
                ->count();

        $todayTransactions =
            Transaction::query()
                ->whereDate(
                    'created_at',
                    today()
                )
                ->count();

        $totalUsers =
            User::query()
                ->count();

        $activeGames =
            Game::query()
                ->where(
                    'is_active',
                    true
                )
                ->count();

        $manualReviewCount =
            $this->manualReviewCount();

        return [
            [
                'title' =>
                    'Total Transactions',

                'value' =>
                    number_format(
                        (int) $totalTransactions,
                        0,
                        ',',
                        '.'
                    ),

                'subtitle' =>
                    $todayTransactions.' transaksi hari ini',

                'icon' =>
                    '💳',

                'tone' =>
                    'violet',
            ],

            [
                'title' =>
                    'Total Revenue',

                'value' =>
                    $this->rupiahCompact(
                        amount:
                            (float) $totalRevenue
                    ),

                'subtitle' =>
                    'Bulan ini '.$this->rupiah(
                        amount:
                            (float) $monthlyRevenue
                    ),

                'icon' =>
                    '💰',

                'tone' =>
                    'emerald',
            ],

            [
                'title' =>
                    'Today Revenue',

                'value' =>
                    $this->rupiahCompact(
                        amount:
                            (float) $todayRevenue
                    ),

                'subtitle' =>
                    'Pendapatan hari ini',

                'icon' =>
                    '📈',

                'tone' =>
                    'cyan',
            ],

            [
                'title' =>
                    'Registered Users',

                'value' =>
                    number_format(
                        (int) $totalUsers,
                        0,
                        ',',
                        '.'
                    ),

                'subtitle' =>
                    'Total akun terdaftar',

                'icon' =>
                    '👥',

                'tone' =>
                    'sky',
            ],

            [
                'title' =>
                    'Active Games',

                'value' =>
                    number_format(
                        (int) $activeGames,
                        0,
                        ',',
                        '.'
                    ),

                'subtitle' =>
                    'Game aktif di katalog',

                'icon' =>
                    '🎮',

                'tone' =>
                    'fuchsia',
            ],

            [
                'title' =>
                    'Manual Review',

                'value' =>
                    number_format(
                        (int) $manualReviewCount,
                        0,
                        ',',
                        '.'
                    ),

                'subtitle' =>
                    'Transaksi perlu dicek',

                'icon' =>
                    '⚠️',

                'tone' =>
                    $manualReviewCount > 0
                        ? 'amber'
                        : 'emerald',
            ],
        ];
    }

    /**
     * Statistik bisnis tambahan.
     *
     * @return array<string, mixed>
     */
    private function businessStats(): array
    {
        return [
            'pendingTransactions' =>
                Transaction::query()
                    ->where(
                        'status',
                        Transaction::STATUS_PENDING
                    )
                    ->count(),

            'processingTransactions' =>
                Transaction::query()
                    ->where(
                        'status',
                        Transaction::STATUS_PROCESSING
                    )
                    ->count(),

            'failedTransactions' =>
                Transaction::query()
                    ->where(
                        'status',
                        Transaction::STATUS_FAILED
                    )
                    ->count(),

            'todayFailedTransactions' =>
                Transaction::query()
                    ->where(
                        'status',
                        Transaction::STATUS_FAILED
                    )
                    ->whereDate(
                        'created_at',
                        today()
                    )
                    ->count(),

            'manualReviewTransactions' =>
                $this->manualReviewCount(),

            'latePaidAfterExpired' =>
                $this->latePaidAfterExpiredCount(),

            'activeProducts' =>
                Product::query()
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'inactiveProducts' =>
                Product::query()
                    ->where(
                        'is_active',
                        false
                    )
                    ->count(),

            'activePromos' =>
                Promo::query()
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'activePaymentMethods' =>
                PaymentMethod::query()
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'paidWalletDeposits' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_PAID
                    )
                    ->count(),

            'walletDepositAmount' =>
                $this->rupiah(
                    amount:
                        (float) WalletDeposit::query()
                            ->where(
                                'status',
                                WalletDeposit::STATUS_PAID
                            )
                            ->sum(
                                'amount'
                            )
                ),

            'paidMembershipOrders' =>
                MembershipOrder::query()
                    ->where(
                        'status',
                        MembershipOrder::STATUS_PAID
                    )
                    ->count(),

            'membershipRevenue' =>
                $this->rupiah(
                    amount:
                        (float) MembershipOrder::query()
                            ->where(
                                'status',
                                MembershipOrder::STATUS_PAID
                            )
                            ->sum(
                                'amount'
                            )
                ),
        ];
    }

    /**
     * Status layanan utama.
     *
     * @return array<int, array<string, mixed>>
     */
    private function serviceStatuses(): array
    {
        $databaseOnline =
            $this->databaseOnline();

        $pendingJobs =
            $this->tableCount(
                table:
                    'jobs'
            );

        $failedJobs =
            $this->tableCount(
                table:
                    'failed_jobs'
            );

        $midtrans =
            ApiIntegration::query()
                ->where(
                    'service',
                    'midtrans'
                )
                ->first();

        $digiflazz =
            ApiIntegration::query()
                ->where(
                    'service',
                    'digiflazz'
                )
                ->first();

        return [
            [
                'name' =>
                    'Website Frontend',

                'description' =>
                    'Homepage, katalog game, checkout guest, promo, dan cek transaksi.',

                'icon' =>
                    '🌐',

                'status' =>
                    'Online',

                'healthy' =>
                    true,

                'meta' =>
                    'Route public aktif',
            ],

            [
                'name' =>
                    'Database',

                'description' =>
                    'Koneksi database utama aplikasi.',

                'icon' =>
                    '🗄️',

                'status' =>
                    $databaseOnline
                        ? 'Connected'
                        : 'Offline',

                'healthy' =>
                    $databaseOnline,

                'meta' =>
                    config(
                        'database.default'
                    ),
            ],

            [
                'name' =>
                    'Queue Worker',

                'description' =>
                    'Antrian job transaksi, webhook, sinkronisasi, dan email.',

                'icon' =>
                    '⚡',

                'status' =>
                    $failedJobs > 0
                        ? 'Has Failed Jobs'
                        : 'Normal',

                'healthy' =>
                    $failedJobs === 0,

                'meta' =>
                    $pendingJobs.' pending / '.$failedJobs.' failed',
            ],

            [
                'name' =>
                    'Midtrans Gateway',

                'description' =>
                    'Pembayaran QRIS, e-wallet, virtual account, dan membership.',

                'icon' =>
                    '💳',

                'status' =>
                    $midtrans?->is_active
                        ? 'Active'
                        : 'Inactive',

                'healthy' =>
                    (bool) $midtrans?->is_active,

                'meta' =>
                    $midtrans?->last_test_status
                        ?: 'untested',
            ],

            [
                'name' =>
                    'Digiflazz API',

                'description' =>
                    'Sinkronisasi produk supplier dan pemrosesan top up otomatis.',

                'icon' =>
                    '🔗',

                'status' =>
                    $digiflazz?->is_active
                        ? 'Active'
                        : 'Inactive',

                'healthy' =>
                    (bool) $digiflazz?->is_active,

                'meta' =>
                    $digiflazz?->last_test_status
                        ?: 'untested',
            ],

            [
                'name' =>
                    'Scheduler',

                'description' =>
                    'Cron job Laravel untuk sinkronisasi dan pengecekan status.',

                'icon' =>
                    '🕒',

                'status' =>
                    'Manual Check',

                'healthy' =>
                    true,

                'meta' =>
                    'Pastikan scheduler aktif di server',
            ],

            [
                'name' =>
                    'Manual Review Engine',

                'description' =>
                    'Pendeteksi pembayaran bermasalah seperti late paid after expired.',

                'icon' =>
                    '⚠️',

                'status' =>
                    $this->manualReviewCount() > 0
                        ? 'Needs Review'
                        : 'Clear',

                'healthy' =>
                    $this->manualReviewCount() === 0,

                'meta' =>
                    $this->manualReviewCount().' active review',
            ],
        ];
    }

    /**
     * Transaksi terbaru.
     *
     * @return array<int, array<string, mixed>>
     */
    private function recentTransactions(): array
    {
        return Transaction::query()
            ->with([
                'user',
                'game',
                'product',
                'payment',
            ])
            ->latest()
            ->limit(
                8
            )
            ->get()
            ->map(
                fn (Transaction $transaction): array => [
                    'invoice' =>
                        $transaction->invoice_code,

                    'customer' =>
                        $transaction->user?->name
                        ?: (
                            $transaction->customer_email
                            ?: 'Guest'
                        ),

                    'game' =>
                        $transaction->game?->name
                        ?: '-',

                    'product' =>
                        $transaction->product?->name
                        ?: '-',

                    'amount' =>
                        $this->rupiah(
                            amount:
                                (float) $transaction->total_price
                        ),

                    'status' =>
                        $transaction->status,

                    'statusLabel' =>
                        Str::headline(
                            $transaction->status
                        ),

                    'manualReviewRequired' =>
                        $transaction->requiresManualReview(),

                    'createdAt' =>
                        $transaction
                            ->created_at
                            ?->timezone(
                                'Asia/Jakarta'
                            )
                            ->translatedFormat(
                                'd M Y, H:i'
                            )
                        .' WIB',
                ]
            )
            ->values()
            ->all();
    }

    /**
     * User terbaru.
     *
     * @return array<int, array<string, mixed>>
     */
    private function recentUsers(): array
    {
        return User::query()
            ->with([
                'roles',
            ])
            ->latest()
            ->limit(
                6
            )
            ->get()
            ->map(
                fn (User $user): array => [
                    'name' =>
                        $user->name,

                    'email' =>
                        $user->email,

                    'initial' =>
                        $user->initials(),

                    'status' =>
                        $user->status,

                    'role' =>
                        $user
                            ->roles
                            ->pluck(
                                'name'
                            )
                            ->first()
                        ?: 'user',

                    'createdAt' =>
                        $user
                            ->created_at
                            ?->timezone(
                                'Asia/Jakarta'
                            )
                            ->translatedFormat(
                                'd M Y, H:i'
                            )
                        .' WIB',
                ]
            )
            ->values()
            ->all();
    }

    /**
     * Status integrasi provider.
     *
     * @return array<int, array<string, mixed>>
     */
    private function integrationStatuses(): array
    {
        return ApiIntegration::query()
            ->orderBy(
                'service'
            )
            ->get()
            ->map(
                fn (ApiIntegration $integration): array => [
                    'id' =>
                        $integration->id,

                    'service' =>
                        $integration->service,

                    'label' =>
                        $integration->label
                        ?: Str::headline(
                            $integration->service
                        ),

                    'isActive' =>
                        (bool) $integration->is_active,

                    'environment' =>
                        $integration->environment
                        ?? '-',

                    'lastTestStatus' =>
                        $integration->last_test_status
                        ?: 'untested',

                    'lastTestedAt' =>
                        $integration->last_tested_at
                            ? $integration
                                ->last_tested_at
                                ->timezone(
                                    'Asia/Jakarta'
                                )
                                ->translatedFormat(
                                    'd M Y, H:i'
                                )
                                .' WIB'
                            : '-',
                ]
            )
            ->values()
            ->all();
    }

    /**
     * Data ringkas transaksi 7 hari terakhir.
     *
     * @return array<int, array<string, mixed>>
     */
    private function dailyTransactionChart(): array
    {
        $startDate =
            now()
                ->subDays(
                    6
                )
                ->startOfDay();

        $rows =
            Transaction::query()
                ->selectRaw(
                    'DATE(created_at) as trx_date, COUNT(*) as trx_count, COALESCE(SUM(total_price), 0) as revenue'
                )
                ->where(
                    'created_at',
                    '>=',
                    $startDate
                )
                ->groupByRaw(
                    'DATE(created_at)'
                )
                ->orderByRaw(
                    'DATE(created_at)'
                )
                ->get()
                ->keyBy(
                    'trx_date'
                );

        return collect(
            range(
                0,
                6
            )
        )
            ->map(
                function (int $dayOffset) use ($rows): array {
                    $date =
                        now()
                            ->subDays(
                                6 - $dayOffset
                            )
                            ->toDateString();

                    $row =
                        $rows->get(
                            $date
                        );

                    return [
                        'date' =>
                            $date,

                        'label' =>
                            now()
                                ->subDays(
                                    6 - $dayOffset
                                )
                                ->translatedFormat(
                                    'd M'
                                ),

                        'transactions' =>
                            (int) (
                                $row->trx_count
                                ??
                                0
                            ),

                        'revenue' =>
                            (float) (
                                $row->revenue
                                ??
                                0
                            ),

                        'revenueLabel' =>
                            $this->rupiahCompact(
                                amount:
                                    (float) (
                                        $row->revenue
                                        ??
                                        0
                                    )
                            ),
                    ];
                }
            )
            ->values()
            ->all();
    }

    /**
     * Alert dashboard.
     *
     * @return array<int, array<string, string>>
     */
    private function alerts(): array
    {
        $alerts = [];

        $pendingTransactions =
            Transaction::query()
                ->where(
                    'status',
                    Transaction::STATUS_PENDING
                )
                ->count();

        $failedTransactionsToday =
            Transaction::query()
                ->where(
                    'status',
                    Transaction::STATUS_FAILED
                )
                ->whereDate(
                    'created_at',
                    today()
                )
                ->count();

        $failedJobs =
            $this->tableCount(
                table:
                    'failed_jobs'
            );

        $inactiveIntegrations =
            $this->inactiveIntegrationsCount();

        $manualReviewCount =
            $this->manualReviewCount();

        $latePaidCount =
            $this->latePaidAfterExpiredCount();

        if ($manualReviewCount > 0) {
            $alerts[] = [
                'type' =>
                    'warning',

                'title' =>
                    'Manual Review Required',

                'message' =>
                    $manualReviewCount.' transaksi membutuhkan pengecekan manual Super Admin.',
            ];
        }

        if ($latePaidCount > 0) {
            $alerts[] = [
                'type' =>
                    'danger',

                'title' =>
                    'Late Paid After Expired',

                'message' =>
                    $latePaidCount.' pembayaran diterima setelah invoice lokal kedaluwarsa.',
            ];
        }

        if ($pendingTransactions > 0) {
            $alerts[] = [
                'type' =>
                    'warning',

                'title' =>
                    'Pending Transactions',

                'message' =>
                    $pendingTransactions.' transaksi masih menunggu pembayaran atau pemrosesan.',
            ];
        }

        if ($failedTransactionsToday > 0) {
            $alerts[] = [
                'type' =>
                    'danger',

                'title' =>
                    'Failed Transactions Today',

                'message' =>
                    $failedTransactionsToday.' transaksi gagal hari ini dan perlu diperiksa.',
            ];
        }

        if ($failedJobs > 0) {
            $alerts[] = [
                'type' =>
                    'danger',

                'title' =>
                    'Failed Queue Jobs',

                'message' =>
                    $failedJobs.' job gagal ditemukan pada tabel failed_jobs.',
            ];
        }

        if ($inactiveIntegrations > 0) {
            $alerts[] = [
                'type' =>
                    'warning',

                'title' =>
                    'Inactive Integrations',

                'message' =>
                    $inactiveIntegrations.' integrasi sedang nonaktif.',
            ];
        }

        if ($alerts === []) {
            $alerts[] = [
                'type' =>
                    'success',

                'title' =>
                    'System Looks Good',

                'message' =>
                    'Belum ada alert penting yang membutuhkan tindakan cepat.',
            ];
        }

        return $alerts;
    }

    /**
     * Hitung manual review aktif.
     */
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

    /**
     * Hitung late paid after expired aktif.
     */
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

    /**
     * Hitung integrasi nonaktif secara aman.
     */
    private function inactiveIntegrationsCount(): int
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
     * Cek koneksi database.
     */
    private function databaseOnline(): bool
    {
        try {
            DB::connection()
                ->getPdo();

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Hitung isi tabel secara aman.
     */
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

    /**
     * Skor keamanan sederhana untuk dashboard.
     */
    private function securityScore(
        int $failedJobs,
        int $inactiveIntegrations,
        bool $databaseOnline,
        int $manualReviewCount = 0,
        int $latePaidCount = 0
    ): int {
        $score =
            100;

        if (! $databaseOnline) {
            $score -= 40;
        }

        if ($failedJobs > 0) {
            $score -= min(
                25,
                $failedJobs * 5
            );
        }

        if ($inactiveIntegrations > 0) {
            $score -= min(
                20,
                $inactiveIntegrations * 5
            );
        }

        if ($manualReviewCount > 0) {
            $score -= min(
                15,
                $manualReviewCount * 3
            );
        }

        if ($latePaidCount > 0) {
            $score -= min(
                15,
                $latePaidCount * 5
            );
        }

        return max(
            0,
            $score
        );
    }

    /**
     * Format rupiah penuh.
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

    /**
     * Format rupiah ringkas.
     */
    private function rupiahCompact(float $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return 'Rp '
                .number_format(
                    $amount / 1_000_000_000,
                    1,
                    ',',
                    '.'
                )
                .' M';
        }

        if ($amount >= 1_000_000) {
            return 'Rp '
                .number_format(
                    $amount / 1_000_000,
                    1,
                    ',',
                    '.'
                )
                .' Jt';
        }

        if ($amount >= 1_000) {
            return 'Rp '
                .number_format(
                    $amount / 1_000,
                    0,
                    ',',
                    '.'
                )
                .' Rb';
        }

        return $this->rupiah(
            amount:
                $amount
        );
    }
}
