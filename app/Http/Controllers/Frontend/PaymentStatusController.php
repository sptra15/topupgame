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
     * Menampilkan halaman status transaksi milik guest.
     */
    public function show(
        Request $request,
        string $invoice
    ): View {
        /**
         * Token guest digunakan agar detail transaksi tidak dapat
         * dibuka hanya dengan menebak nomor invoice.
         */
        $token = trim(
            (string) $request->query('token')
        );

        abort_if(
            $token === '',
            404
        );

        /**
         * Ambil transaksi berdasarkan invoice dan token rahasia.
         */
        $transaction = $this
            ->transactionService
            ->findGuestTransaction(
                invoiceCode: $invoice,
                guestToken: $token,
            );

        abort_unless(
            $transaction,
            404
        );

        /**
         * Ambil konfigurasi Midtrans aktif.
         *
         * Client Key boleh dikirim ke frontend karena digunakan
         * oleh Snap JS pada browser.
         *
         * Server Key tidak boleh dikirim ke frontend.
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

        /**
         * Ambil Client Key Midtrans.
         *
         * Jika Midtrans belum aktif atau Client Key belum tersedia,
         * nilainya menjadi null sehingga halaman tetap aman dibuka.
         */
        $midtransClientKey = $midtrans
            ? $midtrans->credential(
                'client_key'
            )
            : null;

        /**
         * Gunakan script Snap sesuai environment.
         *
         * Sandbox digunakan ketika development.
         * Production digunakan setelah website siap digunakan publik.
         */
        $midtransSnapScriptUrl = $midtrans?->is_sandbox
            ? 'https://app.sandbox.midtrans.com/snap/snap.js'
            : 'https://app.midtrans.com/snap/snap.js';

        return view('pages.public.payment-status', [
            'title' => 'Status Pembayaran - IBAYSTORE',

            'transaction' => $transaction,

            'statusMeta' => $this->statusMeta(
                $transaction
            ),

            'midtransClientKey' => $midtransClientKey,

            'midtransSnapScriptUrl' => $midtransSnapScriptUrl,
        ]);
    }

    /**
     * Menyiapkan label, icon, deskripsi, dan warna status transaksi.
     *
     * @return array<string, string>
     */
    private function statusMeta(
        Transaction $transaction
    ): array {
        return match ($transaction->status) {
            Transaction::STATUS_PAID => [
                'label' => 'Pembayaran Diterima',
                'description' => 'Pembayaran berhasil diterima dan pesanan akan segera diproses.',
                'icon' => '✅',
                'class' => 'border-green-500/20 bg-green-500/10 text-green-300',
            ],

            Transaction::STATUS_PROCESSING => [
                'label' => 'Top Up Sedang Diproses',
                'description' => 'Pesanan sedang dikirim ke provider. Mohon tunggu beberapa saat.',
                'icon' => '⚙️',
                'class' => 'border-blue-500/20 bg-blue-500/10 text-blue-300',
            ],

            Transaction::STATUS_SUCCESS => [
                'label' => 'Top Up Berhasil',
                'description' => 'Pesanan berhasil dikirim ke akun game tujuan.',
                'icon' => '🎉',
                'class' => 'border-green-500/20 bg-green-500/10 text-green-300',
            ],

            Transaction::STATUS_FAILED => [
                'label' => 'Transaksi Gagal',
                'description' => 'Pesanan gagal diproses. Silakan hubungi customer support.',
                'icon' => '❌',
                'class' => 'border-red-500/20 bg-red-500/10 text-red-300',
            ],

            Transaction::STATUS_EXPIRED => [
                'label' => 'Invoice Kedaluwarsa',
                'description' => 'Batas waktu pembayaran telah berakhir.',
                'icon' => '⌛',
                'class' => 'border-orange-500/20 bg-orange-500/10 text-orange-300',
            ],

            Transaction::STATUS_CANCELLED => [
                'label' => 'Transaksi Dibatalkan',
                'description' => 'Transaksi telah dibatalkan.',
                'icon' => '🚫',
                'class' => 'border-gray-500/20 bg-gray-500/10 text-gray-300',
            ],

            Transaction::STATUS_REFUNDED => [
                'label' => 'Dana Dikembalikan',
                'description' => 'Dana transaksi telah dikembalikan.',
                'icon' => '💸',
                'class' => 'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
            ],

            default => [
                'label' => 'Menunggu Pembayaran',
                'description' => 'Invoice berhasil dibuat. Selesaikan pembayaran agar pesanan dapat diproses.',
                'icon' => '⏳',
                'class' => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
            ],
        };
    }
}
