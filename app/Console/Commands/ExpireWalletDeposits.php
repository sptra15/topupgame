<?php

namespace App\Console\Commands;

use App\Models\WalletDeposit;
use App\Notifications\SystemMessageNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExpireWalletDeposits extends Command
{
    /**
     * Nama command Artisan.
     *
     * Jalankan manual menggunakan:
     *
     * php artisan wallet-deposits:expire
     *
     * @var string
     */
    protected $signature =
        'wallet-deposits:expire';

    /**
     * Deskripsi command.
     *
     * @var string
     */
    protected $description =
        'Menandai invoice deposit wallet yang melewati batas pembayaran sebagai expired dan mengirim notifikasi kepada customer.';

    /**
     * Menjalankan pemeriksaan invoice deposit wallet.
     */
    public function handle(): int
    {
        $this->components->info(
            'Memulai pemeriksaan invoice deposit wallet kedaluwarsa...'
        );

        $expiredDepositCount =
            0;

        $failedDepositCount =
            0;

        /**
         * Ambil invoice pending yang expires_at-nya telah lewat.
         *
         * Diproses menggunakan chunkById agar tetap ringan jika jumlah
         * invoice bertambah banyak.
         */
        WalletDeposit::query()
            ->pending()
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
                    $walletDeposits
                ) use (
                    &$expiredDepositCount,
                    &$failedDepositCount
                ): void {
                    foreach (
                        $walletDeposits
                        as
                        $walletDeposit
                    ) {
                        try {
                            $wasExpired =
                                $this->expireDeposit(
                                    $walletDeposit->id
                                );

                            if ($wasExpired) {
                                $expiredDepositCount++;
                            }
                        } catch (
                            Throwable $exception
                        ) {
                            $failedDepositCount++;

                            report(
                                $exception
                            );

                            $this->components->error(
                                'Gagal memproses invoice deposit wallet ID '
                                .$walletDeposit->id
                                .': '
                                .$exception->getMessage()
                            );
                        }
                    }
                }
            );

        $this->newLine();

        $this->components->info(
            "Invoice deposit wallet kedaluwarsa berhasil diproses: {$expiredDepositCount}"
        );

        if (
            $failedDepositCount
            >
            0
        ) {
            $this->components->warn(
                "Invoice deposit wallet gagal diproses: {$failedDepositCount}"
            );

            $this->components->warn(
                'Sebagian invoice gagal diproses. Periksa storage/logs/laravel.log.'
            );

            return self::FAILURE;
        }

        $this->components->info(
            'Pemeriksaan invoice deposit wallet selesai tanpa error.'
        );

        return self::SUCCESS;
    }

    /**
     * Mengubah satu invoice deposit wallet pending menjadi expired.
     *
     * lockForUpdate mencegah scheduler dan webhook Midtrans mengubah
     * invoice yang sama secara bersamaan.
     */
    private function expireDeposit(
        int $walletDepositId
    ): bool {
        return DB::transaction(
            function () use (
                $walletDepositId
            ): bool {
                /** @var WalletDeposit|null $walletDeposit */
                $walletDeposit =
                    WalletDeposit::query()
                        ->whereKey(
                            $walletDepositId
                        )
                        ->lockForUpdate()
                        ->first();

                if (! $walletDeposit) {
                    return false;
                }

                /**
                 * Webhook Midtrans mungkin lebih dahulu mengubah
                 * status invoice sebelum scheduler mendapatkan lock.
                 */
                if (! $walletDeposit->isPending()) {
                    return false;
                }

                /**
                 * Pastikan batas pembayaran benar-benar telah lewat.
                 */
                if (
                    $walletDeposit->expires_at
                    ===
                    null
                    ||
                    ! $walletDeposit
                        ->expires_at
                        ->isPast()
                ) {
                    return false;
                }

                /**
                 * Invoice yang telah menghasilkan mutasi saldo tidak
                 * boleh dianggap expired.
                 *
                 * Kondisi ini seharusnya tidak terjadi karena invoice
                 * paid tidak lagi berstatus pending, tetapi pemeriksaan
                 * tambahan tetap diberikan sebagai perlindungan.
                 */
                if (
                    $walletDeposit
                        ->hasBeenCredited()
                    ||
                    $walletDeposit
                        ->wallet_transaction_id
                    !==
                    null
                ) {
                    return false;
                }

                $walletDeposit->forceFill([
                    'status' =>
                        WalletDeposit::STATUS_EXPIRED,
                ])->save();

                /**
                 * Kirim notifikasi maksimal satu kali.
                 */
                $this->sendExpiredNotificationOnce(
                    $walletDeposit
                );

                return true;
            }
        );
    }

    /**
     * Mengirim notifikasi invoice deposit kedaluwarsa maksimal
     * satu kali untuk setiap invoice.
     */
    private function sendExpiredNotificationOnce(
        WalletDeposit $walletDeposit
    ): void {
        if (
            $this->hasNotificationFlag(
                walletDeposit:
                    $walletDeposit,

                status:
                    WalletDeposit::STATUS_EXPIRED,
            )
        ) {
            return;
        }

        $walletDeposit->loadMissing(
            'user'
        );

        /**
         * Pada kondisi normal user selalu tersedia karena foreign key
         * memakai cascade delete.
         *
         * Fallback ini mencegah scheduler error jika database lokal
         * pernah diedit manual ketika development.
         */
        if (! $walletDeposit->user) {
            return;
        }

        $walletDeposit
            ->user
            ->notify(
                new SystemMessageNotification(
                    title:
                        'Invoice Deposit Wallet Kedaluwarsa',

                    message:
                        'Invoice deposit '
                        .$walletDeposit
                            ->invoice_code
                        .' sebesar '
                        .$walletDeposit
                            ->amountLabel()
                        .' telah melewati batas pembayaran. Buat invoice baru jika Anda masih ingin menambahkan saldo wallet.',

                    notificationType:
                        'warning',

                    actionUrl:
                        route(
                            'dashboard.wallet'
                        ),

                    actionLabel:
                        'Buka Wallet',

                    icon:
                        '⌛',
                )
            );

        $this->addNotificationFlag(
            walletDeposit:
                $walletDeposit,

            status:
                WalletDeposit::STATUS_EXPIRED,
        );
    }

    /**
     * Memeriksa apakah notifikasi status tertentu sudah pernah dikirim.
     */
    private function hasNotificationFlag(
        WalletDeposit $walletDeposit,
        string $status
    ): bool {
        return in_array(
            $status,
            $this->notificationFlags(
                $walletDeposit
            ),
            true
        );
    }

    /**
     * Menambahkan status notifikasi pada metadata invoice deposit.
     */
    private function addNotificationFlag(
        WalletDeposit $walletDeposit,
        string $status
    ): void {
        $metadata =
            $this->metadata(
                $walletDeposit
            );

        $notificationFlags =
            $this->notificationFlags(
                $walletDeposit
            );

        $notificationFlags[] =
            $status;

        $metadata['notification_flags'] =
            array_values(
                array_unique(
                    $notificationFlags
                )
            );

        $walletDeposit->forceFill([
            'metadata' =>
                $metadata,
        ])->save();
    }

    /**
     * Mengambil metadata invoice secara aman.
     *
     * @return array<string, mixed>
     */
    private function metadata(
        WalletDeposit $walletDeposit
    ): array {
        return is_array(
            $walletDeposit->metadata
        )
            ? $walletDeposit->metadata
            : [];
    }

    /**
     * Mengambil daftar status notifikasi yang sudah pernah dikirim.
     *
     * @return array<int, string>
     */
    private function notificationFlags(
        WalletDeposit $walletDeposit
    ): array {
        $metadata =
            $this->metadata(
                $walletDeposit
            );

        $notificationFlags =
            $metadata[
                'notification_flags'
            ]
            ??
            [];

        if (
            ! is_array(
                $notificationFlags
            )
        ) {
            return [];
        }

        return array_values(
            array_filter(
                $notificationFlags,
                fn (
                    mixed $status
                ): bool =>
                    is_string(
                        $status
                    )
                    &&
                    $status
                    !==
                    ''
            )
        );
    }
}
