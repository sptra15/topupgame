<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\CustomerTestimonial;
use App\Models\Game;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use App\Models\WalletDeposit;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin berbasis data database.
     */
    public function __invoke(): View
    {
        $today = CarbonImmutable::today();
        $yesterday = CarbonImmutable::yesterday();
        $startOfMonth = CarbonImmutable::now()->startOfMonth();

        $todayRevenue = $this->successTransactionQuery()
            ->whereDate('created_at', $today)
            ->sum('total_price');

        $yesterdayRevenue = $this->successTransactionQuery()
            ->whereDate('created_at', $yesterday)
            ->sum('total_price');

        $monthRevenue = $this->successTransactionQuery()
            ->where('created_at', '>=', $startOfMonth)
            ->sum('total_price');

        $todayTransactions = Transaction::query()
            ->whereDate('created_at', $today)
            ->count();

        $pendingTransactionsCount = Transaction::query()
            ->whereIn('status', [
                Transaction::STATUS_PENDING,
                Transaction::STATUS_PAID,
                Transaction::STATUS_PROCESSING,
            ])
            ->count();

        $pendingTestimonialsCount = CustomerTestimonial::query()
            ->where('status', CustomerTestimonial::STATUS_PENDING)
            ->count();

        $manualReviewPaymentsCount = Payment::query()
            ->manualReviewRequired()
            ->count();

        $statistics = [
            [
                'title' => 'Revenue Today',
                'value' => $this->money($todayRevenue),
                'description' => $this->growthText(
                    current: (float) $todayRevenue,
                    previous: (float) $yesterdayRevenue,
                    label: 'dibanding kemarin'
                ),
                'icon' => '💰',
                'iconClass' => 'bg-emerald-500/20 text-emerald-300',
                'valueClass' => 'text-emerald-300',
            ],
            [
                'title' => 'Transactions Today',
                'value' => number_format($todayTransactions, 0, ',', '.'),
                'description' => $pendingTransactionsCount.' transaksi perlu dipantau',
                'icon' => '🧾',
                'iconClass' => 'bg-violet-500/20 text-violet-300',
                'valueClass' => 'text-violet-300',
            ],
            [
                'title' => 'Revenue This Month',
                'value' => $this->money($monthRevenue),
                'description' => 'Total transaksi sukses bulan ini',
                'icon' => '📈',
                'iconClass' => 'bg-cyan-500/20 text-cyan-300',
                'valueClass' => 'text-cyan-300',
            ],
            [
                'title' => 'Pending Testimonials',
                'value' => number_format($pendingTestimonialsCount, 0, ',', '.'),
                'description' => 'Menunggu moderasi admin',
                'icon' => '💬',
                'iconClass' => 'bg-yellow-500/20 text-yellow-300',
                'valueClass' => 'text-yellow-300',
            ],
        ];

        $systemSummary = [
            [
                'title' => 'Active Games',
                'value' => number_format(Game::query()->where('is_active', true)->count(), 0, ',', '.'),
                'icon' => '🎮',
                'class' => 'text-violet-300',
            ],
            [
                'title' => 'Active Products',
                'value' => number_format(Product::query()->where('is_active', true)->count(), 0, ',', '.'),
                'icon' => '📦',
                'class' => 'text-cyan-300',
            ],
            [
                'title' => 'Manual Review',
                'value' => number_format($manualReviewPaymentsCount, 0, ',', '.'),
                'icon' => '🧐',
                'class' => $manualReviewPaymentsCount > 0 ? 'text-yellow-300' : 'text-emerald-300',
            ],
            [
                'title' => 'Pending Wallet',
                'value' => number_format(
                    WalletDeposit::query()
                        ->where('status', WalletDeposit::STATUS_PENDING)
                        ->count(),
                    0,
                    ',',
                    '.'
                ),
                'icon' => '💰',
                'class' => 'text-amber-300',
            ],
        ];

        $quickActions = $this->quickActions();

        $recentTransactions = Transaction::query()
            ->with([
                'user',
                'game',
                'product',
                'paymentMethod',
            ])
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(fn (Transaction $transaction): array => $this->mapTransaction($transaction))
            ->values();

        $pendingTransactions = Transaction::query()
            ->with([
                'user',
                'game',
                'product',
                'paymentMethod',
            ])
            ->whereIn('status', [
                Transaction::STATUS_PENDING,
                Transaction::STATUS_PAID,
                Transaction::STATUS_PROCESSING,
            ])
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (Transaction $transaction): array => $this->mapTransaction($transaction))
            ->values();

        $pendingTestimonials = CustomerTestimonial::query()
            ->with([
                'user',
                'game',
                'product',
                'transaction',
            ])
            ->where('status', CustomerTestimonial::STATUS_PENDING)
            ->latest('id')
            ->limit(5)
            ->get();

        $topProducts = $this->topProducts();

        $contentSummary = [
            [
                'label' => 'Published Blogs',
                'value' => Blog::query()
                    ->where('status', Blog::STATUS_PUBLISHED)
                    ->where('is_public', true)
                    ->count(),
                'icon' => '📰',
            ],
            [
                'label' => 'Active Promos',
                'value' => Promo::query()
                    ->where('is_active', true)
                    ->where('is_public', true)
                    ->count(),
                'icon' => '🎁',
            ],
            [
                'label' => 'Active Vouchers',
                'value' => Voucher::query()
                    ->where('is_active', true)
                    ->count(),
                'icon' => '🎟️',
            ],
            [
                'label' => 'Customers',
                'value' => User::query()
                    ->whereHas('roles', function (Builder $query): void {
                        $query->whereIn('name', [
                            'user',
                            'member',
                        ]);
                    })
                    ->count(),
                'icon' => '👥',
            ],
        ];

        $alerts = $this->alerts(
            pendingTransactionsCount: $pendingTransactionsCount,
            pendingTestimonialsCount: $pendingTestimonialsCount,
            manualReviewPaymentsCount: $manualReviewPaymentsCount,
        );

        return view('pages.admin.dashboard', [
            'title' => 'Dashboard Admin',
            'statistics' => $statistics,
            'systemSummary' => $systemSummary,
            'quickActions' => $quickActions,
            'recentTransactions' => $recentTransactions,
            'pendingTransactions' => $pendingTransactions,
            'pendingTestimonials' => $pendingTestimonials,
            'topProducts' => $topProducts,
            'contentSummary' => $contentSummary,
            'alerts' => $alerts,
        ]);
    }

    /**
     * Query transaksi sukses.
     */
    private function successTransactionQuery(): Builder
    {
        return Transaction::query()
            ->where('status', Transaction::STATUS_SUCCESS);
    }

    /**
     * Quick action dashboard.
     *
     * @return array<int, array<string, mixed>>
     */
    private function quickActions(): array
    {
        return collect([
            [
                'title' => 'Transactions',
                'description' => 'Pantau semua order',
                'icon' => '🧾',
                'route' => 'admin.transactions.index',
                'permission' => 'transactions.view',
                'class' => 'bg-violet-500/20 text-violet-300',
            ],
            [
                'title' => 'CMS Builder',
                'description' => 'Atur homepage',
                'icon' => '🧩',
                'route' => 'admin.cms.index',
                'permission' => 'cms.view',
                'class' => 'bg-cyan-500/20 text-cyan-300',
            ],
            [
                'title' => 'Testimonials',
                'description' => 'Moderasi testimoni',
                'icon' => '💬',
                'route' => 'admin.testimonials.index',
                'permission' => 'testimonials.view',
                'class' => 'bg-yellow-500/20 text-yellow-300',
            ],
            [
                'title' => 'Blog & News',
                'description' => 'Kelola artikel',
                'icon' => '📰',
                'route' => 'admin.blogs.index',
                'permission' => 'blogs.view',
                'class' => 'bg-blue-500/20 text-blue-300',
            ],
            [
                'title' => 'Products',
                'description' => 'Kelola produk',
                'icon' => '📦',
                'route' => 'admin.products.index',
                'permission' => 'products.view',
                'class' => 'bg-emerald-500/20 text-emerald-300',
            ],
            [
                'title' => 'Promos',
                'description' => 'Kelola promo',
                'icon' => '🎁',
                'route' => 'admin.promos.index',
                'permission' => 'promos.view',
                'class' => 'bg-pink-500/20 text-pink-300',
            ],
            [
                'title' => 'Payments',
                'description' => 'Metode bayar',
                'icon' => '💳',
                'route' => 'admin.payments.index',
                'permission' => 'payments.view',
                'class' => 'bg-indigo-500/20 text-indigo-300',
            ],
            [
                'title' => 'Reports',
                'description' => 'Laporan admin',
                'icon' => '📈',
                'route' => 'admin.reports.index',
                'permission' => 'reports.view',
                'class' => 'bg-amber-500/20 text-amber-300',
            ],
        ])
            ->filter(function (array $item): bool {
                if (! Route::has($item['route'])) {
                    return false;
                }

                if (blank($item['permission'])) {
                    return true;
                }

                $user = auth()->guard()->user();

                return $user instanceof User
                    && $user->can((string) $item['permission']);
            })
            ->map(function (array $item): array {
                $item['url'] = route($item['route']);

                return $item;
            })
            ->values()
            ->all();
    }

    /**
     * Mapping transaksi untuk dashboard.
     *
     * @return array<string, mixed>
     */
    private function mapTransaction(Transaction $transaction): array
    {
        return [
            'id' => $transaction->id,
            'invoice' => $transaction->invoice_code,
            'customer' => $transaction->user?->name
                ?: $transaction->customer_email
                ?: 'Guest Checkout',
            'game' => $transaction->game?->name ?: '-',
            'product' => $transaction->product?->name ?: '-',
            'payment' => $transaction->paymentMethod?->name
                ?: $transaction->payment_method_code
                ?: '-',
            'total' => $this->money($transaction->total_price),
            'status' => $transaction->status,
            'statusLabel' => $transaction->statusLabel(),
            'statusClass' => $transaction->statusClass(),
            'time' => $transaction->created_at?->diffForHumans() ?: '-',
            'url' => Route::has('admin.transactions.show')
                ? route('admin.transactions.show', $transaction)
                : route('admin.transactions.index'),
        ];
    }

    /**
     * Produk terlaris dari transaksi sukses.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function topProducts(): Collection
    {
        $rows = Transaction::query()
            ->select([
                'product_id',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total_price) as total_revenue'),
            ])
            ->where('status', Transaction::STATUS_SUCCESS)
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('total_orders')
            ->limit(5)
            ->get();

        $productIds = $rows
            ->pluck('product_id')
            ->filter()
            ->values();

        $products = Product::query()
            ->with('game')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        return $rows
            ->map(function ($row) use ($products): array {
                /** @var Product|null $product */
                $product = $products->get($row->product_id);

                return [
                    'product' => $product?->name ?: 'Produk tidak ditemukan',
                    'game' => $product?->game?->name ?: '-',
                    'orders' => (int) $row->total_orders,
                    'ordersLabel' => number_format((int) $row->total_orders, 0, ',', '.').' Orders',
                    'revenue' => $this->money($row->total_revenue),
                    'icon' => $product?->game?->icon ?: '🎮',
                ];
            })
            ->values();
    }

    /**
     * Alert operasional dashboard.
     *
     * @return array<int, array<string, mixed>>
     */
    private function alerts(
        int $pendingTransactionsCount,
        int $pendingTestimonialsCount,
        int $manualReviewPaymentsCount
    ): array {
        $alerts = [];

        if ($pendingTransactionsCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => '🧾',
                'title' => $pendingTransactionsCount.' transaksi perlu dipantau',
                'description' => 'Ada transaksi pending, paid, atau processing yang perlu dicek.',
                'route' => 'admin.transactions.index',
                'button' => 'Lihat Transaksi',
            ];
        }

        if ($pendingTestimonialsCount > 0) {
            $alerts[] = [
                'type' => 'info',
                'icon' => '💬',
                'title' => $pendingTestimonialsCount.' testimoni menunggu moderasi',
                'description' => 'Customer sudah mengirim testimoni dari transaksi sukses.',
                'route' => 'admin.testimonials.index',
                'button' => 'Moderasi Testimoni',
            ];
        }

        if ($manualReviewPaymentsCount > 0) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => '🧐',
                'title' => $manualReviewPaymentsCount.' pembayaran perlu manual review',
                'description' => 'Ada pembayaran yang membutuhkan pengecekan manual.',
                'route' => 'admin.transactions.index',
                'button' => 'Cek Pembayaran',
            ];
        }

        if (count($alerts) === 0) {
            $alerts[] = [
                'type' => 'success',
                'icon' => '✅',
                'title' => 'Tidak ada alert penting',
                'description' => 'Saat ini tidak ada transaksi, pembayaran, atau testimoni yang perlu ditangani segera.',
                'route' => 'admin.dashboard',
                'button' => 'Dashboard',
            ];
        }

        return collect($alerts)
            ->map(function (array $alert): array {
                $route = $alert['route'];

                $alert['url'] = Route::has($route)
                    ? route($route)
                    : route('admin.dashboard');

                $alert['class'] = match ($alert['type']) {
                    'danger' => 'border-red-500/20 bg-red-500/10 text-red-100',
                    'warning' => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-100',
                    'info' => 'border-cyan-500/20 bg-cyan-500/10 text-cyan-100',
                    default => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-100',
                };

                return $alert;
            })
            ->values()
            ->all();
    }

    /**
     * Format rupiah.
     */
    private function money(mixed $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }

    /**
     * Teks pertumbuhan revenue.
     */
    private function growthText(float $current, float $previous, string $label): string
    {
        if ($previous <= 0 && $current > 0) {
            return '+100% '.$label;
        }

        if ($previous <= 0 && $current <= 0) {
            return 'Belum ada data '.$label;
        }

        $growth = (($current - $previous) / $previous) * 100;

        $prefix = $growth >= 0 ? '+' : '';

        return $prefix.number_format($growth, 1, ',', '.').'% '.$label;
    }
}