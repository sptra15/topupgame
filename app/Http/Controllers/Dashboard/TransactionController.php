<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Status transaksi yang dapat digunakan sebagai filter.
     *
     * @var array<int, string>
     */
    private const FILTERABLE_STATUSES = [
        Transaction::STATUS_PENDING,
        Transaction::STATUS_PAID,
        Transaction::STATUS_PROCESSING,
        Transaction::STATUS_SUCCESS,
        Transaction::STATUS_FAILED,
        Transaction::STATUS_EXPIRED,
        Transaction::STATUS_CANCELLED,
        Transaction::STATUS_REFUNDED,
    ];

    /**
     * Menampilkan riwayat transaksi milik user login.
     */
    public function index(
        Request $request
    ): View {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        $validated = $request->validate([
            'q' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                'string',
                Rule::in([
                    'all',
                    ...self::FILTERABLE_STATUSES,
                ]),
            ],
        ]);

        $keyword = trim(
            (string) (
                $validated['q']
                ?? ''
            )
        );

        $status = (string) (
            $validated['status']
            ?? 'all'
        );

        /**
         * Query dasar dipisahkan dari query filter agar kartu statistik
         * tetap menghitung seluruh transaksi milik user.
         */
        $baseQuery = Transaction::query()
            ->where(
                'user_id',
                $user->id
            );

        $transactionQuery = Transaction::query()
            ->where(
                'user_id',
                $user->id
            )
            ->with([
                'game',
                'product',
                'paymentMethod',
            ]);

        if ($keyword !== '') {
            $transactionQuery
                ->where(
                    function (
                        $query
                    ) use (
                        $keyword
                    ): void {
                        $query
                            ->where(
                                'invoice_code',
                                'ilike',
                                '%'
                                .$keyword
                                .'%'
                            )
                            ->orWhere(
                                'player_id',
                                'ilike',
                                '%'
                                .$keyword
                                .'%'
                            )
                            ->orWhereHas(
                                'game',
                                function (
                                    $gameQuery
                                ) use (
                                    $keyword
                                ): void {
                                    $gameQuery
                                        ->where(
                                            'name',
                                            'ilike',
                                            '%'
                                            .$keyword
                                            .'%'
                                        );
                                }
                            )
                            ->orWhereHas(
                                'product',
                                function (
                                    $productQuery
                                ) use (
                                    $keyword
                                ): void {
                                    $productQuery
                                        ->where(
                                            'name',
                                            'ilike',
                                            '%'
                                            .$keyword
                                            .'%'
                                        );
                                }
                            );
                    }
                );
        }

        if (
            $status !== ''
            && $status !== 'all'
        ) {
            $transactionQuery
                ->where(
                    'status',
                    $status
                );
        }

        $transactions = $transactionQuery
            ->latest(
                'id'
            )
            ->paginate(
                10
            )
            ->withQueryString();

        $summary = [
            'all' =>
                (clone $baseQuery)
                    ->count(),

            'pending' =>
                (clone $baseQuery)
                    ->where(
                        'status',
                        Transaction::STATUS_PENDING
                    )
                    ->count(),

            'processing' =>
                (clone $baseQuery)
                    ->whereIn(
                        'status',
                        [
                            Transaction::STATUS_PAID,
                            Transaction::STATUS_PROCESSING,
                        ]
                    )
                    ->count(),

            'success' =>
                (clone $baseQuery)
                    ->where(
                        'status',
                        Transaction::STATUS_SUCCESS
                    )
                    ->count(),

            'failed' =>
                (clone $baseQuery)
                    ->whereIn(
                        'status',
                        [
                            Transaction::STATUS_FAILED,
                            Transaction::STATUS_EXPIRED,
                            Transaction::STATUS_CANCELLED,
                        ]
                    )
                    ->count(),
        ];

        return view(
            'pages.dashboard.transactions',
            [
                'title' =>
                    'Riwayat Transaksi - IBAYSTORE',

                'user' =>
                    $user,

                'transactions' =>
                    $transactions,

                'summary' =>
                    $summary,

                'keyword' =>
                    $keyword,

                'selectedStatus' =>
                    $status,

                'statusOptions' =>
                    $this->statusOptions(),

                'isSuperAdminPreview' =>
                    $user->hasRole(
                        'super_admin'
                    ),
            ]
        );
    }

    /**
     * Menampilkan detail transaksi customer.
     *
     * User tidak boleh membuka transaksi milik akun lain.
     * Gunakan 404 agar informasi keberadaan transaksi tidak bocor.
     */
    public function show(
        Request $request,
        Transaction $transaction
    ): View {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        abort_unless(
            (int) $transaction->user_id
            ===
            (int) $user->id,
            404
        );

        $transaction->load([
            'game.category',
            'product',
            'paymentMethod',
            'payment',
            'voucher',
            'voucherRedemption',
            'logs',
            'testimonial',
        ]);

        /**
         * Invoice pending yang melewati expires_at dianggap kedaluwarsa
         * pada UI meskipun scheduler belum memperbarui database.
         */
        $isLocallyExpired =
            $transaction->isPending()
            && $transaction->expires_at?->isPast();

        $effectiveStatus =
            $isLocallyExpired
                ? Transaction::STATUS_EXPIRED
                : $transaction->status;

        $canPay =
            $transaction->isPending()
            && ! $isLocallyExpired;

        return view(
            'pages.dashboard.transaction-detail',
            [
                'title' =>
                    'Detail Transaksi - IBAYSTORE',

                'user' =>
                    $user,

                'transaction' =>
                    $transaction,

                'effectiveStatus' =>
                    $effectiveStatus,

                'statusMeta' =>
                    $this->statusMeta(
                        $effectiveStatus
                    ),

                'isLocallyExpired' =>
                    $isLocallyExpired,

                'canPay' =>
                    $canPay,

                'isSuperAdminPreview' =>
                    $user->hasRole(
                        'super_admin'
                    ),
            ]
        );
    }

    /**
     * Opsi filter status pada halaman riwayat.
     *
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        return [
            'all' =>
                'Semua Status',

            Transaction::STATUS_PENDING =>
                'Menunggu Pembayaran',

            Transaction::STATUS_PAID =>
                'Pembayaran Diterima',

            Transaction::STATUS_PROCESSING =>
                'Sedang Diproses',

            Transaction::STATUS_SUCCESS =>
                'Top Up Berhasil',

            Transaction::STATUS_FAILED =>
                'Transaksi Gagal',

            Transaction::STATUS_EXPIRED =>
                'Kedaluwarsa',

            Transaction::STATUS_CANCELLED =>
                'Dibatalkan',

            Transaction::STATUS_REFUNDED =>
                'Dana Dikembalikan',
        ];
    }

    /**
     * Metadata tampilan status transaksi.
     *
     * @return array<string, string>
     */
    private function statusMeta(
        string $status
    ): array {
        return match ($status) {
            Transaction::STATUS_PAID => [
                'label' =>
                    'Pembayaran Diterima',

                'description' =>
                    'Pembayaran sudah diterima dan pesanan akan segera diproses.',

                'icon' =>
                    '✅',

                'class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',
            ],

            Transaction::STATUS_PROCESSING => [
                'label' =>
                    'Top Up Sedang Diproses',

                'description' =>
                    'Pesanan sedang dikirim menuju provider.',

                'icon' =>
                    '⚙️',

                'class' =>
                    'border-blue-500/20 bg-blue-500/10 text-blue-300',
            ],

            Transaction::STATUS_SUCCESS => [
                'label' =>
                    'Top Up Berhasil',

                'description' =>
                    'Produk berhasil dikirim menuju akun game tujuan.',

                'icon' =>
                    '🎉',

                'class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',
            ],

            Transaction::STATUS_FAILED => [
                'label' =>
                    'Transaksi Gagal',

                'description' =>
                    'Pesanan gagal diproses. Silakan hubungi customer support.',

                'icon' =>
                    '❌',

                'class' =>
                    'border-red-500/20 bg-red-500/10 text-red-300',
            ],

            Transaction::STATUS_EXPIRED => [
                'label' =>
                    'Invoice Kedaluwarsa',

                'description' =>
                    'Batas waktu pembayaran telah berakhir.',

                'icon' =>
                    '⌛',

                'class' =>
                    'border-orange-500/20 bg-orange-500/10 text-orange-300',
            ],

            Transaction::STATUS_CANCELLED => [
                'label' =>
                    'Transaksi Dibatalkan',

                'description' =>
                    'Transaksi telah dibatalkan.',

                'icon' =>
                    '🚫',

                'class' =>
                    'border-gray-500/20 bg-gray-500/10 text-gray-300',
            ],

            Transaction::STATUS_REFUNDED => [
                'label' =>
                    'Dana Dikembalikan',

                'description' =>
                    'Dana transaksi telah dikembalikan melalui proses refund.',

                'icon' =>
                    '💸',

                'class' =>
                    'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
            ],

            default => [
                'label' =>
                    'Menunggu Pembayaran',

                'description' =>
                    'Selesaikan pembayaran sebelum invoice kedaluwarsa.',

                'icon' =>
                    '⏳',

                'class' =>
                    'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
            ],
        };
    }
}
