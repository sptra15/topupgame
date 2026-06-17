<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletDeposit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WalletDepositController extends Controller
{
    /**
     * Menampilkan halaman monitoring deposit wallet.
     *
     * Admin dapat memantau:
     *
     * - invoice deposit
     * - customer pemilik invoice
     * - nominal deposit
     * - status pembayaran
     * - payment type Midtrans
     * - Midtrans transaction ID
     * - waktu invoice dibuat
     * - batas pembayaran
     * - waktu pembayaran diterima
     * - waktu saldo masuk
     * - mutasi wallet hasil deposit
     * - refund yang membutuhkan audit manual
     */
    public function index(
        Request $request
    ): View {
        /*
        |--------------------------------------------------------------------------
        | VALIDATE FILTERS
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            /**
             * Pencarian berdasarkan:
             *
             * - invoice deposit
             * - nama customer
             * - email customer
             * - transaction ID Midtrans
             * - payment type
             */
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            /**
             * Filter status invoice.
             */
            'status' => [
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

            /**
             * Filter payment type aktual dari Midtrans.
             *
             * Contoh:
             *
             * - qris
             * - bank_transfer
             * - gopay
             * - credit_card
             */
            'payment_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            /**
             * Filter status saldo sudah masuk atau belum.
             */
            'credit_status' => [
                'nullable',
                'string',
                Rule::in([
                    'all',
                    'credited',
                    'not_credited',
                ]),
            ],

            /**
             * Filter rentang tanggal invoice dibuat.
             */
            'date_from' => [
                'nullable',
                'date',
            ],

            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        $keyword = trim(
            (string) (
                $validated['search']
                ??
                ''
            )
        );

        $selectedStatus = (string) (
            $validated['status']
            ??
            'all'
        );

        $selectedPaymentType = trim(
            (string) (
                $validated['payment_type']
                ??
                ''
            )
        );

        $selectedCreditStatus = (string) (
            $validated['credit_status']
            ??
            'all'
        );

        $dateFrom =
            $validated['date_from']
            ??
            null;

        $dateTo =
            $validated['date_to']
            ??
            null;

        /*
        |--------------------------------------------------------------------------
        | WALLET DEPOSIT TABLE QUERY
        |--------------------------------------------------------------------------
        */

        /**
         * Relasi dimuat sejak awal agar tabel dan modal detail tidak
         * menghasilkan query berulang.
         */
        $walletDepositQuery =
            WalletDeposit::query()
                ->with([
                    'user',
                    'walletTransaction',
                ]);

        /**
         * Pencarian menggunakan ILIKE karena database proyek memakai
         * PostgreSQL.
         *
         * ILIKE membuat pencarian tidak sensitif terhadap huruf besar
         * atau kecil.
         */
        if (
            $keyword
            !==
            ''
        ) {
            $walletDepositQuery->where(
                function (
                    Builder $query
                ) use (
                    $keyword
                ): void {
                    $searchValue =
                        '%'
                        .$keyword
                        .'%';

                    $query
                        ->where(
                            'invoice_code',
                            'ilike',
                            $searchValue
                        )
                        ->orWhere(
                            'midtrans_transaction_id',
                            'ilike',
                            $searchValue
                        )
                        ->orWhere(
                            'payment_type',
                            'ilike',
                            $searchValue
                        )
                        ->orWhereHas(
                            'user',
                            function (
                                Builder $userQuery
                            ) use (
                                $searchValue
                            ): void {
                                $userQuery
                                    ->where(
                                        'name',
                                        'ilike',
                                        $searchValue
                                    )
                                    ->orWhere(
                                        'email',
                                        'ilike',
                                        $searchValue
                                    );
                            }
                        );
                }
            );
        }

        /**
         * Filter status invoice.
         */
        if (
            $selectedStatus
            !==
            'all'
        ) {
            $walletDepositQuery->where(
                'status',
                $selectedStatus
            );
        }

        /**
         * Filter metode pembayaran Midtrans.
         */
        if (
            $selectedPaymentType
            !==
            ''
        ) {
            $walletDepositQuery->where(
                'payment_type',
                $selectedPaymentType
            );
        }

        /**
         * Filter status saldo sudah dikreditkan atau belum.
         */
        if (
            $selectedCreditStatus
            ===
            'credited'
        ) {
            $walletDepositQuery
                ->whereNotNull(
                    'credited_at'
                )
                ->whereNotNull(
                    'wallet_transaction_id'
                );
        }

        if (
            $selectedCreditStatus
            ===
            'not_credited'
        ) {
            $walletDepositQuery->where(
                function (
                    Builder $query
                ): void {
                    $query
                        ->whereNull(
                            'credited_at'
                        )
                        ->orWhereNull(
                            'wallet_transaction_id'
                        );
                }
            );
        }

        /**
         * Filter rentang tanggal invoice dibuat.
         */
        if ($dateFrom) {
            $walletDepositQuery->whereDate(
                'created_at',
                '>=',
                $dateFrom
            );
        }

        if ($dateTo) {
            $walletDepositQuery->whereDate(
                'created_at',
                '<=',
                $dateTo
            );
        }

        /**
         * Pagination daftar invoice deposit.
         */
        $walletDeposits =
            $walletDepositQuery
                ->latest(
                    'id'
                )
                ->paginate(
                    15
                )
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | MODAL DETAIL PAYLOAD
        |--------------------------------------------------------------------------
        |
        | Payload ini dikirim ke Alpine.js untuk membuka modal detail.
        |
        | Snap Token tidak dikirim ke halaman admin karena:
        |
        | - admin hanya melakukan monitoring
        | - token pembayaran tidak diperlukan
        | - data sensitif yang tidak diperlukan sebaiknya tidak diekspos
        |
        */

        $walletDepositData =
            $walletDeposits
                ->getCollection()
                ->mapWithKeys(
                    function (
                        WalletDeposit $walletDeposit
                    ): array {
                        $walletTransaction =
                            $walletDeposit
                                ->walletTransaction;

                        return [
                            $walletDeposit->id => [
                                /*
                                |--------------------------------------------------------------------------
                                | DEPOSIT INFORMATION
                                |--------------------------------------------------------------------------
                                */

                                'id' =>
                                    $walletDeposit->id,

                                'invoice_code' =>
                                    $walletDeposit
                                        ->invoice_code,

                                'status' =>
                                    $walletDeposit
                                        ->status,

                                'status_label' =>
                                    $walletDeposit
                                        ->statusLabel(),

                                'status_class' =>
                                    $walletDeposit
                                        ->statusClass(),

                                'status_icon' =>
                                    $walletDeposit
                                        ->statusIcon(),

                                'amount' =>
                                    (float) $walletDeposit
                                        ->amount,

                                'amount_label' =>
                                    $walletDeposit
                                        ->amountLabel(),

                                'payment_type' =>
                                    $walletDeposit
                                        ->paymentTypeLabel(),

                                'midtrans_transaction_id' =>
                                    $walletDeposit
                                        ->midtrans_transaction_id
                                    ?: '-',

                                /**
                                 * Payment URL boleh ditampilkan kepada
                                 * admin sebagai referensi audit.
                                 *
                                 * Snap Token tetap tidak diekspos.
                                 */
                                'payment_url' =>
                                    $walletDeposit
                                        ->payment_url,

                                'has_been_credited' =>
                                    $walletDeposit
                                        ->hasBeenCredited(),

                                'credited_label' =>
                                    $walletDeposit
                                        ->hasBeenCredited()
                                        ? 'Saldo Sudah Masuk'
                                        : 'Saldo Belum Masuk',

                                'credited_class' =>
                                    $walletDeposit
                                        ->hasBeenCredited()
                                        ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                        : 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

                                /*
                                |--------------------------------------------------------------------------
                                | CUSTOMER INFORMATION
                                |--------------------------------------------------------------------------
                                */

                                'customer' => [
                                    'id' =>
                                        $walletDeposit
                                            ->user
                                            ?->id,

                                    'name' =>
                                        $walletDeposit
                                            ->user
                                            ?->name
                                        ??
                                        'Customer tidak ditemukan',

                                    'email' =>
                                        $walletDeposit
                                            ->user
                                            ?->email
                                        ??
                                        '-',

                                    'wallet_balance' =>
                                        (float) (
                                            $walletDeposit
                                                ->user
                                                ?->wallet_balance
                                            ??
                                            0
                                        ),

                                    'wallet_balance_label' =>
                                        'Rp '
                                        .number_format(
                                            (float) (
                                                $walletDeposit
                                                    ->user
                                                    ?->wallet_balance
                                                ??
                                                0
                                            ),
                                            0,
                                            ',',
                                            '.'
                                        ),
                                ],

                                /*
                                |--------------------------------------------------------------------------
                                | WALLET MUTATION RESULT
                                |--------------------------------------------------------------------------
                                */

                                'wallet_transaction' =>
                                    $walletTransaction
                                        ? [
                                            'id' =>
                                                $walletTransaction
                                                    ->id,

                                            'type' =>
                                                $walletTransaction
                                                    ->transaction_type,

                                            'type_label' =>
                                                $walletTransaction
                                                    ->typeLabel(),

                                            'amount' =>
                                                (float) $walletTransaction
                                                    ->amount,

                                            'amount_label' =>
                                                'Rp '
                                                .number_format(
                                                    (float) $walletTransaction
                                                        ->amount,
                                                    0,
                                                    ',',
                                                    '.'
                                                ),

                                            'balance_before' =>
                                                (float) $walletTransaction
                                                    ->balance_before,

                                            'balance_before_label' =>
                                                'Rp '
                                                .number_format(
                                                    (float) $walletTransaction
                                                        ->balance_before,
                                                    0,
                                                    ',',
                                                    '.'
                                                ),

                                            'balance_after' =>
                                                (float) $walletTransaction
                                                    ->balance_after,

                                            'balance_after_label' =>
                                                'Rp '
                                                .number_format(
                                                    (float) $walletTransaction
                                                        ->balance_after,
                                                    0,
                                                    ',',
                                                    '.'
                                                ),

                                            'description' =>
                                                $walletTransaction
                                                    ->description,

                                            'reference_type' =>
                                                $walletTransaction
                                                    ->reference_type
                                                ?: '-',

                                            'reference_id' =>
                                                $walletTransaction
                                                    ->reference_id
                                                ?: '-',

                                            'created_at' =>
                                                $walletTransaction
                                                    ->created_at
                                                    ?->format(
                                                        'd M Y, H:i'
                                                    )
                                                ??
                                                '-',
                                        ]
                                        : null,

                                /*
                                |--------------------------------------------------------------------------
                                | TIMELINE
                                |--------------------------------------------------------------------------
                                */

                                'created_at' =>
                                    $walletDeposit
                                        ->created_at
                                        ?->format(
                                            'd M Y, H:i'
                                        )
                                    ??
                                    '-',

                                'updated_at' =>
                                    $walletDeposit
                                        ->updated_at
                                        ?->format(
                                            'd M Y, H:i'
                                        )
                                    ??
                                    '-',

                                'expires_at' =>
                                    $walletDeposit
                                        ->expires_at
                                        ?->format(
                                            'd M Y, H:i'
                                        )
                                    ??
                                    '-',

                                'paid_at' =>
                                    $walletDeposit
                                        ->paid_at
                                        ?->format(
                                            'd M Y, H:i'
                                        )
                                    ??
                                    '-',

                                'credited_at' =>
                                    $walletDeposit
                                        ->credited_at
                                        ?->format(
                                            'd M Y, H:i'
                                        )
                                    ??
                                    '-',
                            ],
                        ];
                    }
                )
                ->all();

        /*
        |--------------------------------------------------------------------------
        | GLOBAL STATISTICS
        |--------------------------------------------------------------------------
        |
        | Statistik tidak mengikuti filter tabel agar admin selalu dapat
        | melihat kondisi seluruh invoice deposit wallet.
        |
        */

        $statistics = [
            /**
             * Semua invoice deposit.
             */
            'total' =>
                WalletDeposit::query()
                    ->count(),

            /**
             * Invoice masih menunggu pembayaran.
             */
            'pending' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_PENDING
                    )
                    ->count(),

            /**
             * Deposit berhasil dibayar.
             */
            'paid' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_PAID
                    )
                    ->count(),

            /**
             * Invoice kedaluwarsa.
             */
            'expired' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_EXPIRED
                    )
                    ->count(),

            /**
             * Pembayaran dibatalkan.
             */
            'cancelled' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_CANCELLED
                    )
                    ->count(),

            /**
             * Pembayaran gagal.
             */
            'failed' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_FAILED
                    )
                    ->count(),

            /**
             * Refund membutuhkan audit manual.
             */
            'refunded' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_REFUNDED
                    )
                    ->count(),

            /**
             * Jumlah saldo yang benar-benar sudah masuk.
             *
             * credited_at wajib tidak null agar invoice paid yang belum
             * selesai diproses tidak ikut dihitung.
             */
            'credited_count' =>
                WalletDeposit::query()
                    ->whereNotNull(
                        'credited_at'
                    )
                    ->whereNotNull(
                        'wallet_transaction_id'
                    )
                    ->count(),

            /**
             * Total nominal saldo berhasil dikreditkan.
             */
            'credited_total' =>
                (float) WalletDeposit::query()
                    ->whereNotNull(
                        'credited_at'
                    )
                    ->whereNotNull(
                        'wallet_transaction_id'
                    )
                    ->sum(
                        'amount'
                    ),

            /**
             * Invoice berstatus paid tetapi saldo belum masuk.
             *
             * Nilai ini normalnya nol. Jika lebih dari nol, admin perlu
             * memeriksa log atau memproses audit manual.
             */
            'paid_not_credited' =>
                WalletDeposit::query()
                    ->where(
                        'status',
                        WalletDeposit::STATUS_PAID
                    )
                    ->where(
                        function (
                            Builder $query
                        ): void {
                            $query
                                ->whereNull(
                                    'credited_at'
                                )
                                ->orWhereNull(
                                    'wallet_transaction_id'
                                );
                        }
                    )
                    ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | PAYMENT TYPE FILTER OPTIONS
        |--------------------------------------------------------------------------
        */

        /**
         * Ambil daftar metode pembayaran unik yang pernah digunakan.
         */
        $paymentTypes =
            WalletDeposit::query()
                ->whereNotNull(
                    'payment_type'
                )
                ->where(
                    'payment_type',
                    '!=',
                    ''
                )
                ->distinct()
                ->orderBy(
                    'payment_type'
                )
                ->pluck(
                    'payment_type'
                );

        return view(
            'pages.admin.wallet-deposits.index',
            [
                'title' =>
                    'Wallet Deposits - IBAYSTORE',

                /*
                |--------------------------------------------------------------------------
                | TABLE AND MODAL DATA
                |--------------------------------------------------------------------------
                */

                'walletDeposits' =>
                    $walletDeposits,

                'walletDepositData' =>
                    $walletDepositData,

                /*
                |--------------------------------------------------------------------------
                | STATISTICS
                |--------------------------------------------------------------------------
                */

                'statistics' =>
                    $statistics,

                /*
                |--------------------------------------------------------------------------
                | FILTER OPTIONS
                |--------------------------------------------------------------------------
                */

                'paymentTypes' =>
                    $paymentTypes,

                'availableStatuses' =>
                    WalletDeposit::AVAILABLE_STATUSES,

                /*
                |--------------------------------------------------------------------------
                | SELECTED FILTER VALUES
                |--------------------------------------------------------------------------
                */

                'keyword' =>
                    $keyword,

                'selectedStatus' =>
                    $selectedStatus,

                'selectedPaymentType' =>
                    $selectedPaymentType,

                'selectedCreditStatus' =>
                    $selectedCreditStatus,

                'dateFrom' =>
                    $dateFrom,

                'dateTo' =>
                    $dateTo,
            ]
        );
    }
}
