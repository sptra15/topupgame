<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionCheckController extends Controller
{
    /**
     * Service transaksi di-inject otomatis.
     */
    public function __construct(
        private readonly TransactionService $transactionService,
    ) {
    }

    /**
     * Menampilkan form cek transaksi.
     */
    public function index(): View
    {
        return view(
            'pages.public.transaction-check',
            [
                'title' =>
                    'Cek Transaksi - IBAYSTORE',

                'transaction' =>
                    null,

                'statusMeta' =>
                    null,

                'effectiveStatus' =>
                    null,

                'isLocallyExpired' =>
                    false,

                'canPay' =>
                    false,

                'notFound' =>
                    false,
            ]
        );
    }

    /**
     * Mencari transaksi menggunakan invoice dan email.
     */
    public function search(
        Request $request
    ): View {
        $validated = $request->validate(
            [
                'invoice_code' => [
                    'required',
                    'string',
                    'max:80',
                ],

                'customer_email' => [
                    'required',
                    'email',
                    'max:255',
                ],
            ],
            [
                'invoice_code.required' =>
                    'Nomor invoice wajib diisi.',

                'invoice_code.max' =>
                    'Nomor invoice maksimal terdiri dari 80 karakter.',

                'customer_email.required' =>
                    'Email transaksi wajib diisi.',

                'customer_email.email' =>
                    'Format email belum valid.',

                'customer_email.max' =>
                    'Email maksimal terdiri dari 255 karakter.',
            ]
        );

        $transaction = $this
            ->transactionService
            ->findPublicTransaction(
                invoiceCode:
                    $validated['invoice_code'],

                customerEmail:
                    $validated['customer_email'],
            );

        if (! $transaction) {
            return view(
                'pages.public.transaction-check',
                [
                    'title' =>
                        'Cek Transaksi - IBAYSTORE',

                    'transaction' =>
                        null,

                    'statusMeta' =>
                        null,

                    'effectiveStatus' =>
                        null,

                    'isLocallyExpired' =>
                        false,

                    'canPay' =>
                        false,

                    'notFound' =>
                        true,
                ]
            );
        }

        /**
         * Invoice pending yang sudah melewati expires_at
         * dianggap kedaluwarsa pada tampilan.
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
            'pages.public.transaction-check',
            [
                'title' =>
                    'Cek Transaksi - IBAYSTORE',

                'transaction' =>
                    $transaction,

                'statusMeta' =>
                    $this->statusMeta(
                        $effectiveStatus
                    ),

                'effectiveStatus' =>
                    $effectiveStatus,

                'isLocallyExpired' =>
                    $isLocallyExpired,

                'canPay' =>
                    $canPay,

                'notFound' =>
                    false,
            ]
        );
    }

    /**
     * Menyiapkan tampilan status transaksi.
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
                    'Pembayaran berhasil diterima dan pesanan akan segera diproses.',

                'icon' =>
                    '✅',

                'class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',
            ],

            Transaction::STATUS_PROCESSING => [
                'label' =>
                    'Sedang Diproses',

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
                    'Pesanan berhasil dikirim menuju akun tujuan.',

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
                    'Dibatalkan',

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
                    'Dana transaksi telah dikembalikan.',

                'icon' =>
                    '💸',

                'class' =>
                    'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
            ],

            default => [
                'label' =>
                    'Menunggu Pembayaran',

                'description' =>
                    'Invoice berhasil dibuat dan masih menunggu pembayaran.',

                'icon' =>
                    '⏳',

                'class' =>
                    'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
            ],
        };
    }
}
