<?php

namespace App\Repositories\Contracts;

use App\Models\Transaction;

interface TransactionRepositoryInterface
{
    /**
     * Membuat transaksi lengkap dengan payment record dan log awal.
     *
     * @param array<string, mixed> $transactionData
     * @param array<string, mixed> $paymentData
     * @param array<string, mixed> $logData
     */
    public function createWithPayment(
        array $transactionData,
        array $paymentData,
        array $logData
    ): Transaction;

    /**
     * Mengambil transaksi menggunakan invoice dan token guest.
     */
    public function findByInvoiceAndGuestToken(
        string $invoiceCode,
        string $guestToken
    ): ?Transaction;
}
