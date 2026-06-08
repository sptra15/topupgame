<?php

namespace App\Repositories\Eloquent;

use App\Models\Transaction;
use App\Repositories\Contracts\TransactionRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Throwable;

class TransactionRepository implements TransactionRepositoryInterface
{
    /**
     * Membuat transaksi lengkap secara atomik.
     *
     * Jika salah satu proses gagal, seluruh proses penyimpanan
     * dibatalkan oleh database transaction.
     *
     * @param array<string, mixed> $transactionData
     * @param array<string, mixed> $paymentData
     * @param array<string, mixed> $logData
     *
     * @throws Throwable
     */
    public function createWithPayment(
        array $transactionData,
        array $paymentData,
        array $logData
    ): Transaction {
        return DB::transaction(
            function () use (
                $transactionData,
                $paymentData,
                $logData
            ): Transaction {
                $transaction = Transaction::create(
                    $transactionData
                );

                $transaction
                    ->payment()
                    ->create(
                        $paymentData
                    );

                $transaction
                    ->logs()
                    ->create(
                        $logData
                    );

                return $this->loadDetail(
                    $transaction
                );
            }
        );
    }

    /**
     * Mengambil transaksi guest menggunakan invoice dan token.
     */
    public function findByInvoiceAndGuestToken(
        string $invoiceCode,
        string $guestToken
    ): ?Transaction {
        $transaction = Transaction::query()
            ->where(
                'invoice_code',
                strtoupper(
                    trim($invoiceCode)
                )
            )
            ->where(
                'guest_token',
                $guestToken
            )
            ->first();

        return $transaction
            ? $this->loadDetail($transaction)
            : null;
    }

    /**
     * Mengambil transaksi menggunakan invoice dan email.
     */
    public function findByInvoiceAndEmail(
        string $invoiceCode,
        string $customerEmail
    ): ?Transaction {
        $transaction = Transaction::query()
            ->where(
                'invoice_code',
                strtoupper(
                    trim($invoiceCode)
                )
            )
            ->where(
                'customer_email',
                strtolower(
                    trim($customerEmail)
                )
            )
            ->first();

        return $transaction
            ? $this->loadDetail($transaction)
            : null;
    }

    /**
     * Memuat seluruh relasi yang dibutuhkan halaman frontend.
     */
    private function loadDetail(
        Transaction $transaction
    ): Transaction {
        return $transaction->load([
            'game.category',
            'product',
            'paymentMethod',
            'payment',
            'voucher',
            'voucherRedemption',
            'logs',
        ]);
    }
}
