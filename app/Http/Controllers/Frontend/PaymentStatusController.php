<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ApiIntegration;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentStatusController extends Controller
{
    /**
     * Service transaksi di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly TransactionService $transactionService,
    ) {
    }

    /**
     * Menampilkan halaman status transaksi milik guest atau customer.
     *
     * URL dilindungi guest token agar detail transaksi tidak dapat
     * dibuka hanya dengan menebak nomor invoice.
     */
    public function show(
        Request $request,
        string $invoice
    ): View {
        $token = trim(
            (string) $request->query(
                'token'
            )
        );

        abort_if(
            $token === '',
            404
        );

        $transaction = $this
            ->transactionService
            ->findGuestTransaction(
                invoiceCode:
                    $invoice,

                guestToken:
                    $token,
            );

        abort_unless(
            $transaction,
            404
        );

        /**
         * Invoice pending yang melewati expires_at dianggap
         * kedaluwarsa pada tampilan meskipun scheduler belum
         * memperbarui status database.
         */
        $isLocallyExpired =
            $transaction->isPending()
            && $transaction->expires_at?->isPast();

        $effectiveStatus =
            $isLocallyExpired
                ? Transaction::STATUS_EXPIRED
                : $transaction->status;

        /**
         * Customer hanya dapat membayar invoice yang masih pending
         * dan belum melewati batas pembayaran.
         */
        $canPay =
            $transaction->isPending()
            && ! $isLocallyExpired;

        /**
         * Ambil konfigurasi Midtrans aktif.
         *
         * Client Key aman dipakai frontend untuk memuat Snap JS.
         * Server Key tidak boleh dikirim menuju browser.
         */
        $midtrans = ApiIntegration::query()
            ->where(
                'service',
                ApiIntegration::SERVICE_MIDTRANS
            )
            ->where(
                'is_active',
                true
            )
            ->first();

        $midtransClientKey = $midtrans
            ? $midtrans->credential(
                'client_key'
            )
            : null;

        /**
         * Development menggunakan sandbox.
         * Production menggunakan endpoint Midtrans production.
         */
        $midtransSnapScriptUrl =
            $midtrans?->is_sandbox
                ? 'https://app.sandbox.midtrans.com/snap/snap.js'
                : 'https://app.midtrans.com/snap/snap.js';

        return view(
            'pages.public.payment-status',
            [
                'title' =>
                    'Status Pembayaran - IBAYSTORE',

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

                'midtransClientKey' =>
                    $midtransClientKey,

                'midtransSnapScriptUrl' =>
                    $midtransSnapScriptUrl,
            ]
        );
    }

    /**
     * Menyiapkan label, ikon, deskripsi, dan warna status.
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
                    'Top Up Sedang Diproses',

                'description' =>
                    'Pesanan sedang dikirim menuju provider. Mohon tunggu beberapa saat.',

                'icon' =>
                    '⚙️',

                'class' =>
                    'border-blue-500/20 bg-blue-500/10 text-blue-300',
            ],

            Transaction::STATUS_SUCCESS => [
                'label' =>
                    'Top Up Berhasil',

                'description' =>
                    'Pesanan berhasil dikirim menuju akun game tujuan.',

                'icon' =>
                    '🎉',

                'class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',
            ],

            Transaction::STATUS_FAILED => [
                'label' =>
                    'Transaksi Gagal',

                'description' =>
                    'Pesanan gagal diproses. Silakan hubungi customer support untuk memperoleh bantuan.',

                'icon' =>
                    '❌',

                'class' =>
                    'border-red-500/20 bg-red-500/10 text-red-300',
            ],

            Transaction::STATUS_EXPIRED => [
                'label' =>
                    'Invoice Kedaluwarsa',

                'description' =>
                    'Batas waktu pembayaran telah berakhir. Buat transaksi baru untuk melanjutkan top up.',

                'icon' =>
                    '⌛',

                'class' =>
                    'border-orange-500/20 bg-orange-500/10 text-orange-300',
            ],

            Transaction::STATUS_CANCELLED => [
                'label' =>
                    'Transaksi Dibatalkan',

                'description' =>
                    'Transaksi telah dibatalkan dan tidak dapat dilanjutkan.',

                'icon' =>
                    '🚫',

                'class' =>
                    'border-gray-500/20 bg-gray-500/10 text-gray-300',
            ],

            Transaction::STATUS_REFUNDED => [
                'label' =>
                    'Dana Dikembalikan',

                'description' =>
                    'Dana transaksi telah dikembalikan sesuai proses refund.',

                'icon' =>
                    '💸',

                'class' =>
                    'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
            ],

            default => [
                'label' =>
                    'Menunggu Pembayaran',

                'description' =>
                    'Invoice berhasil dibuat. Selesaikan pembayaran sebelum batas waktu berakhir.',

                'icon' =>
                    '⏳',

                'class' =>
                    'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
            ],
        };
    }
}