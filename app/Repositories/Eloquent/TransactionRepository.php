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
     * Jika salah satu proses gagal, seluruh penyimpanan dibatalkan.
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

                return $transaction->load([
                    'game.category',
                    'product',
                    'paymentMethod',
                    'payment',
                    'logs',
                ]);
            }
        );
    }

    /**
     * Mengambil transaksi guest secara aman.
     */
    public function findByInvoiceAndGuestToken(
        string $invoiceCode,
        string $guestToken
    ): ?Transaction {
        return Transaction::query()
            ->with([
                'game.category',
                'product',
                'paymentMethod',
                'payment',
                'logs',
            ])
            ->where(
                'invoice_code',
                $invoiceCode
            )
            ->where(
                'guest_token',
                $guestToken
            )
            ->first();
    }
}
