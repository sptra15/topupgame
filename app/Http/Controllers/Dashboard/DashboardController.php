<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama customer.
     *
     * Statistik hanya menghitung transaksi milik akun yang sedang login.
     *
     * Super admin tetap boleh membuka halaman ini dalam mode preview.
     * Karena super admin bukan customer, data transaksi biasanya kosong.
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

        /**
         * Query dasar transaksi customer.
         *
         * Clone query sebelum menjalankan agregasi agar setiap
         * statistik dihitung secara independen.
         */
        $transactionQuery = Transaction::query()
            ->where(
                'user_id',
                $user->id
            );

        $statistics = [
            'total_transactions' =>
                (clone $transactionQuery)
                    ->count(),

            'successful_transactions' =>
                (clone $transactionQuery)
                    ->where(
                        'status',
                        Transaction::STATUS_SUCCESS
                    )
                    ->count(),

            'processing_transactions' =>
                (clone $transactionQuery)
                    ->whereIn(
                        'status',
                        [
                            Transaction::STATUS_PAID,
                            Transaction::STATUS_PROCESSING,
                        ]
                    )
                    ->count(),

            'pending_transactions' =>
                (clone $transactionQuery)
                    ->where(
                        'status',
                        Transaction::STATUS_PENDING
                    )
                    ->count(),

            /**
             * Total pembelian hanya menghitung top up yang benar-benar
             * berhasil diselesaikan.
             */
            'total_spent' =>
                (float) (clone $transactionQuery)
                    ->where(
                        'status',
                        Transaction::STATUS_SUCCESS
                    )
                    ->sum(
                        'total_price'
                    ),
        ];

        $recentTransactions = (clone $transactionQuery)
            ->with([
                'game',
                'product',
                'paymentMethod',
            ])
            ->latest(
                'id'
            )
            ->limit(
                5
            )
            ->get();

        return view(
            'pages.dashboard.index',
            [
                'title' =>
                    'Dashboard Customer - IBAYSTORE',

                'user' =>
                    $user,

                'statistics' =>
                    $statistics,

                'recentTransactions' =>
                    $recentTransactions,

                'isSuperAdminPreview' =>
                    $user->hasRole(
                        'super_admin'
                    ),
            ]
        );
    }
}