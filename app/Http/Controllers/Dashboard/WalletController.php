<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WalletDeposit;
use App\Models\WalletTransaction;
use App\Services\WalletDepositService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WalletController extends Controller
{
    /**
     * Menampilkan saldo, histori mutasi, dan riwayat invoice
     * deposit wallet customer.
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

        /*
        |--------------------------------------------------------------------------
        | VALIDATE FILTERS
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            /**
             * Pencarian mutasi saldo.
             */
            'q' => [
                'nullable',
                'string',
                'max:100',
            ],

            /**
             * Filter jenis mutasi.
             */
            'type' => [
                'nullable',
                'string',
                Rule::in([
                    'all',
                    WalletTransaction::TYPE_CREDIT,
                    WalletTransaction::TYPE_DEBIT,
                ]),
            ],

            /**
             * Filter status invoice deposit.
             */
            'deposit_status' => [
                'nullable',
                'string',
                Rule::in(
                    array_merge(
                        [
                            'all',
                        ],
                        WalletDeposit::AVAILABLE_STATUSES
                    )
                ),
            ],
        ]);

        $keyword = trim(
            (string) (
                $validated['q']
                ??
                ''
            )
        );

        $selectedType = (string) (
            $validated['type']
            ??
            'all'
        );

        $selectedDepositStatus = (string) (
            $validated['deposit_status']
            ??
            'all'
        );

        /*
        |--------------------------------------------------------------------------
        | WALLET TRANSACTION QUERIES
        |--------------------------------------------------------------------------
        */

        /**
         * Query dasar mutasi saldo milik customer.
         *
         * Clone query ini digunakan untuk menghitung statistik tanpa
         * mengganggu filter daftar mutasi.
         */
        $walletTransactionBaseQuery =
            WalletTransaction::query()
                ->where(
                    'user_id',
                    $user->id
                );

        /**
         * Query daftar mutasi saldo.
         */
        $walletTransactionQuery =
            WalletTransaction::query()
                ->where(
                    'user_id',
                    $user->id
                );

        /**
         * Pencarian mutasi berdasarkan:
         *
         * - deskripsi
         * - reference ID
         * - reference type
         *
         * PostgreSQL menggunakan ILIKE agar pencarian tidak sensitif
         * terhadap huruf besar dan kecil.
         */
        if (
            $keyword
            !==
            ''
        ) {
            $walletTransactionQuery->where(
                function (
                    Builder $query
                ) use (
                    $keyword
                ): void {
                    $query
                        ->where(
                            'description',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'reference_id',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        )
                        ->orWhere(
                            'reference_type',
                            'ilike',
                            '%'
                            .$keyword
                            .'%'
                        );
                }
            );
        }

        /**
         * Filter credit atau debit.
         */
        if (
            $selectedType
            !==
            'all'
        ) {
            $walletTransactionQuery->where(
                'transaction_type',
                $selectedType
            );
        }

        /**
         * Pagination mutasi menggunakan nama parameter:
         *
         * transaction_page
         *
         * agar tidak bentrok dengan pagination riwayat deposit.
         */
        $walletTransactions =
            $walletTransactionQuery
                ->latest(
                    'id'
                )
                ->paginate(
                    perPage:
                        10,

                    pageName:
                        'transaction_page',
                )
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | WALLET DEPOSIT QUERIES
        |--------------------------------------------------------------------------
        */

        /**
         * Query dasar invoice deposit customer.
         */
        $walletDepositBaseQuery =
            WalletDeposit::query()
                ->where(
                    'user_id',
                    $user->id
                );

        /**
         * Query daftar invoice deposit.
         *
         * Relasi mutasi saldo dimuat agar tampilan dapat menampilkan
         * saldo sebelum dan sesudah deposit jika pembayaran berhasil.
         */
        $walletDepositQuery =
            WalletDeposit::query()
                ->with([
                    'walletTransaction',
                ])
                ->where(
                    'user_id',
                    $user->id
                );

        /**
         * Terapkan filter status deposit jika dipilih.
         */
        if (
            $selectedDepositStatus
            !==
            'all'
        ) {
            $walletDepositQuery->where(
                'status',
                $selectedDepositStatus
            );
        }

        /**
         * Pagination invoice deposit menggunakan parameter:
         *
         * deposit_page
         *
         * agar tidak bentrok dengan pagination mutasi wallet.
         */
        $walletDeposits =
            $walletDepositQuery
                ->latest(
                    'id'
                )
                ->paginate(
                    perPage:
                        6,

                    pageName:
                        'deposit_page',
                )
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | LATEST PAYABLE DEPOSIT
        |--------------------------------------------------------------------------
        */

        /**
         * Cari invoice pending terbaru yang masih dapat dibayar.
         *
         * Invoice tersebut ditampilkan pada halaman wallet agar
         * customer dapat melanjutkan pembayaran tanpa membuat
         * invoice baru.
         */
        $latestPayableDeposit =
            WalletDeposit::query()
                ->where(
                    'user_id',
                    $user->id
                )
                ->where(
                    'status',
                    WalletDeposit::STATUS_PENDING
                )
                ->whereNotNull(
                    'snap_token'
                )
                ->where(
                    function (
                        Builder $query
                    ): void {
                        $query
                            ->whereNull(
                                'expires_at'
                            )
                            ->orWhere(
                                'expires_at',
                                '>=',
                                now()
                            );
                    }
                )
                ->latest(
                    'id'
                )
                ->first();

        /*
        |--------------------------------------------------------------------------
        | STATISTICS
        |--------------------------------------------------------------------------
        */

        $statistics = [
            /**
             * Saldo wallet terbaru dari tabel users.
             */
            'current_balance' =>
                (float) $user
                    ->wallet_balance,

            /**
             * Total seluruh saldo masuk.
             */
            'total_credit' =>
                (float) (
                    clone
                    $walletTransactionBaseQuery
                )
                    ->credit()
                    ->sum(
                        'amount'
                    ),

            /**
             * Total seluruh saldo keluar.
             */
            'total_debit' =>
                (float) (
                    clone
                    $walletTransactionBaseQuery
                )
                    ->debit()
                    ->sum(
                        'amount'
                    ),

            /**
             * Jumlah seluruh mutasi saldo.
             */
            'transaction_count' =>
                (
                    clone
                    $walletTransactionBaseQuery
                )
                    ->count(),

            /**
             * Jumlah seluruh invoice deposit.
             */
            'deposit_count' =>
                (
                    clone
                    $walletDepositBaseQuery
                )
                    ->count(),

            /**
             * Jumlah invoice deposit pending yang belum kedaluwarsa.
             */
            'pending_deposit_count' =>
                (
                    clone
                    $walletDepositBaseQuery
                )
                    ->where(
                        'status',
                        WalletDeposit::STATUS_PENDING
                    )
                    ->where(
                        function (
                            Builder $query
                        ): void {
                            $query
                                ->whereNull(
                                    'expires_at'
                                )
                                ->orWhere(
                                    'expires_at',
                                    '>=',
                                    now()
                                );
                        }
                    )
                    ->count(),

            /**
             * Jumlah deposit berhasil.
             */
            'paid_deposit_count' =>
                (
                    clone
                    $walletDepositBaseQuery
                )
                    ->where(
                        'status',
                        WalletDeposit::STATUS_PAID
                    )
                    ->count(),

            /**
             * Total nominal deposit berhasil.
             */
            'paid_deposit_total' =>
                (float) (
                    clone
                    $walletDepositBaseQuery
                )
                    ->where(
                        'status',
                        WalletDeposit::STATUS_PAID
                    )
                    ->sum(
                        'amount'
                    ),
        ];

        /*
        |--------------------------------------------------------------------------
        | DEPOSIT PRESET AMOUNTS
        |--------------------------------------------------------------------------
        */

        /**
         * Preset nominal deposit untuk tombol cepat pada modal.
         *
         * Customer tetap boleh memasukkan nominal lain selama berada
         * di antara batas minimum dan maksimum.
         *
         * @var array<int, int> $depositPresets
         */
        $depositPresets = [
            10000,
            25000,
            50000,
            100000,
            250000,
            500000,
        ];

        /*
        |--------------------------------------------------------------------------
        | PREVIEW MODE
        |--------------------------------------------------------------------------
        */

        /**
         * Super admin diperbolehkan membuka customer dashboard
         * sebagai preview, tetapi tidak boleh membuat invoice asli.
         */
        $isSuperAdminPreview =
            $user->hasRole(
                'super_admin'
            );

        return view(
            'pages.dashboard.wallet',
            [
                'title' =>
                    'Wallet Saya - IBAYSTORE',

                'user' =>
                    $user,

                /*
                |--------------------------------------------------------------------------
                | WALLET TRANSACTION DATA
                |--------------------------------------------------------------------------
                */

                'walletTransactions' =>
                    $walletTransactions,

                'keyword' =>
                    $keyword,

                'selectedType' =>
                    $selectedType,

                /*
                |--------------------------------------------------------------------------
                | WALLET DEPOSIT DATA
                |--------------------------------------------------------------------------
                */

                'walletDeposits' =>
                    $walletDeposits,

                'selectedDepositStatus' =>
                    $selectedDepositStatus,

                'latestPayableDeposit' =>
                    $latestPayableDeposit,

                'depositPresets' =>
                    $depositPresets,

                'minimumDepositAmount' =>
                    WalletDepositService::MINIMUM_AMOUNT,

                'maximumDepositAmount' =>
                    WalletDepositService::MAXIMUM_AMOUNT,

                /*
                |--------------------------------------------------------------------------
                | SUMMARY AND ACCESS
                |--------------------------------------------------------------------------
                */

                'statistics' =>
                    $statistics,

                'isSuperAdminPreview' =>
                    $isSuperAdminPreview,

                'canCreateDeposit' =>
                    ! $isSuperAdminPreview,
            ]
        );
    }
}
