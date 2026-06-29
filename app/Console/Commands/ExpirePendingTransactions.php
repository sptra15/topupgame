<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\Transaction;
use App\Notifications\SystemMessageNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Throwable;

class ExpirePendingTransactions extends Command
{
    /**
     * Nama command Artisan.
     *
     * Jalankan manual menggunakan:
     *
     * php artisan transactions:expire
     *
     * @var string
     */
    protected $signature =
        'transactions:expire';

    /**
     * Deskripsi command.
     *
     * @var string
     */
    protected $description =
        'Menandai transaksi top up pending yang melewati batas pembayaran sebagai expired.';

    /**
     * Menjalankan proses expire transaksi pending.
     */
    public function handle(): int
    {
        $this->components->info(
            'Memulai pemeriksaan transaksi top up kedaluwarsa...'
        );

        $expiredTransactionCount =
            0;

        $failedTransactionCount =
            0;

        /**
         * Ambil transaksi pending yang expires_at-nya sudah lewat.
         *
         * Diproses menggunakan chunkById agar tetap aman jika transaksi
         * sudah banyak di production.
         */
        Transaction::query()
            ->where(
                'status',
                Transaction::STATUS_PENDING
            )
            ->whereNotNull(
                'expires_at'
            )
            ->where(
                'expires_at',
                '<',
                now()
            )
            ->orderBy(
                'id'
            )
            ->chunkById(
                100,
                function (
                    $transactions
                ) use (
                    &$expiredTransactionCount,
                    &$failedTransactionCount
                ): void {
                    foreach (
                        $transactions
                        as
                        $transaction
                    ) {
                        try {
                            $wasExpired =
                                $this->expireTransaction(
                                    transactionId:
                                        $transaction->id,
                                );

                            if ($wasExpired) {
                                $expiredTransactionCount++;
                            }
                        } catch (
                            Throwable $exception
                        ) {
                            $failedTransactionCount++;

                            report(
                                $exception
                            );

                            $this->components->error(
                                'Gagal memproses transaksi ID '
                                .$transaction->id
                                .': '
                                .$exception->getMessage()
                            );
                        }
                    }
                }
            );

        $this->newLine();

        $this->components->info(
            "Transaksi kedaluwarsa berhasil diproses: {$expiredTransactionCount}"
        );

        if (
            $failedTransactionCount
            >
            0
        ) {
            $this->components->warn(
                "Transaksi gagal diproses: {$failedTransactionCount}"
            );

            $this->components->warn(
                'Sebagian transaksi gagal diproses. Periksa storage/logs/laravel.log.'
            );

            return self::FAILURE;
        }

        $this->components->info(
            'Pemeriksaan transaksi top up selesai tanpa error.'
        );

        return self::SUCCESS;
    }

    /**
     * Menandai satu transaksi pending menjadi expired.
     *
     * Method memakai database transaction dan lockForUpdate agar aman
     * jika scheduler, webhook Midtrans, dan admin sync berjalan bersamaan.
     */
    private function expireTransaction(
        int $transactionId
    ): bool {
        return DB::transaction(
            function () use (
                $transactionId
            ): bool {
                /** @var Transaction|null $transaction */
                $transaction =
                    Transaction::query()
                        ->with([
                            'payment',
                            'user',
                        ])
                        ->whereKey(
                            $transactionId
                        )
                        ->lockForUpdate()
                        ->first();

                if (! $transaction) {
                    return false;
                }

                /*
                |--------------------------------------------------------------------------
                | SAFETY CHECK
                |--------------------------------------------------------------------------
                |
                | Jika status sudah berubah karena webhook/admin sync,
                | transaksi tidak boleh dipaksa expired.
                |
                */

                if (
                    $transaction->status
                    !==
                    Transaction::STATUS_PENDING
                ) {
                    return false;
                }

                if (
                    $transaction->expires_at
                    ===
                    null
                    ||
                    ! $transaction
                        ->expires_at
                        ->isPast()
                ) {
                    return false;
                }

                /*
                |--------------------------------------------------------------------------
                | PAYMENT SAFETY CHECK
                |--------------------------------------------------------------------------
                |
                | Jika payment sudah paid, jangan expire transaksi.
                | Kondisi ini bisa terjadi jika webhook terlambat diproses
                | atau status lokal belum tersinkron penuh.
                |
                */

                if (
                    $transaction->payment
                    instanceof Payment
                    &&
                    $transaction->payment->status
                    ===
                    Payment::STATUS_PAID
                ) {
                    return false;
                }

                /*
                |--------------------------------------------------------------------------
                | UPDATE TRANSACTION STATUS
                |--------------------------------------------------------------------------
                */

                $oldStatus =
                    $transaction->status;

                $transaction
                    ->forceFill([
                        'status' =>
                            Transaction::STATUS_EXPIRED,
                    ])
                    ->save();

                /*
                |--------------------------------------------------------------------------
                | UPDATE PAYMENT STATUS
                |--------------------------------------------------------------------------
                |
                | Payment record hanya ada untuk pembayaran gateway seperti Midtrans.
                | Wallet internal biasanya langsung paid dan tidak punya Payment record.
                |
                */

                if (
                    $transaction->payment
                    instanceof Payment
                    &&
                    $transaction->payment->status
                    ===
                    Payment::STATUS_PENDING
                ) {
                    $paymentMetadata =
                        is_array(
                            $transaction->payment->metadata_json
                        )
                            ? $transaction->payment->metadata_json
                            : [];

                    $paymentMetadata[
                        'expired_by_scheduler'
                    ] = [
                        'expired_at' =>
                            now()
                                ->toIso8601String(),

                        'transaction_expires_at' =>
                            $transaction
                                ->expires_at
                                ?->toIso8601String(),
                    ];

                    $transaction
                        ->payment
                        ->forceFill([
                            'status' =>
                                Payment::STATUS_EXPIRED,

                            'metadata_json' =>
                                $paymentMetadata,
                        ])
                        ->save();
                }

                /*
                |--------------------------------------------------------------------------
                | CREATE TRANSACTION LOG
                |--------------------------------------------------------------------------
                */

                $transaction
                    ->logs()
                    ->create([
                        'event' =>
                            'transaction_expired',

                        'from_status' =>
                            $oldStatus,

                        'to_status' =>
                            Transaction::STATUS_EXPIRED,

                        'message' =>
                            'Invoice melewati batas pembayaran dan otomatis ditandai kedaluwarsa oleh scheduler.',

                        'context_json' => [
                            'source' =>
                                'transactions_expire_command',

                            'expired_at' =>
                                now()
                                    ->toIso8601String(),

                            'expires_at' =>
                                $transaction
                                    ->expires_at
                                    ?->toIso8601String(),

                            'payment_status_before' =>
                                $transaction
                                    ->payment
                                    ?->getOriginal(
                                        'status'
                                    ),

                            'payment_status_after' =>
                                $transaction
                                    ->payment
                                    ?->status,
                        ],
                    ]);

                /*
                |--------------------------------------------------------------------------
                | SEND CUSTOMER NOTIFICATION
                |--------------------------------------------------------------------------
                |
                | Guest tidak memiliki akun untuk menerima notifikasi database.
                | User login akan menerima notifikasi di dashboard.
                |
                */

                $this->sendExpiredNotification(
                    transaction:
                        $transaction,
                );

                return true;
            }
        );
    }

    /**
     * Mengirim notifikasi ke user login jika transaksi kedaluwarsa.
     */
    private function sendExpiredNotification(
        Transaction $transaction
    ): void {
        if (! $transaction->user) {
            return;
        }

        $transaction
            ->user
            ->notify(
                new SystemMessageNotification(
                    title:
                        'Invoice Top Up Kedaluwarsa',

                    message:
                        'Invoice '
                        .$transaction->invoice_code
                        .' sebesar '
                        .$transaction->totalPriceLabel()
                        .' telah melewati batas pembayaran. Silakan buat transaksi baru jika masih ingin melakukan top up.',

                    notificationType:
                        'warning',

                    actionUrl:
                        $this->paymentStatusUrl(
                            transaction:
                                $transaction,
                        ),

                    actionLabel:
                        'Lihat Invoice',

                    icon:
                        '⌛',
                )
            );
    }

    /**
     * Membuat URL status transaksi.
     */
    private function paymentStatusUrl(
        Transaction $transaction
    ): ?string {
        if (
            ! Route::has(
                'payment.status'
            )
        ) {
            return null;
        }

        return route(
            'payment.status',
            [
                'invoice' =>
                    $transaction->invoice_code,

                'token' =>
                    $transaction->guest_token,
            ]
        );
    }
}
