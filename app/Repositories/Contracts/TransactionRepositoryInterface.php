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
     * Mengambil transaksi guest menggunakan invoice dan token rahasia.
     */
    public function findByInvoiceAndGuestToken(
        string $invoiceCode,
        string $guestToken
    ): ?Transaction;

    /**
     * Mengambil transaksi publik menggunakan invoice dan email.
     *
     * Digunakan oleh halaman cek transaksi.
     */
    public function findByInvoiceAndEmail(
        string $invoiceCode,
        string $customerEmail
    ): ?Transaction;
}
