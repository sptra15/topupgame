<?php

namespace App\Console\Commands;

use App\Models\MembershipOrder;
use App\Models\User;
use App\Notifications\SystemMessageNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExpireMemberships extends Command
{
    /**
     * Nama command Artisan.
     *
     * Jalankan manual menggunakan:
     *
     * php artisan memberships:expire
     *
     * @var string
     */
    protected $signature =
        'memberships:expire';

    /**
     * Deskripsi command.
     *
     * @var string
     */
    protected $description =
        'Menandai invoice membership kedaluwarsa, menonaktifkan membership yang habis, memperbarui role user, dan mengirim notifikasi customer.';

    /**
     * Menjalankan proses expiration.
     */
    public function handle(): int
    {
        $this->components->info(
            'Memulai pemeriksaan membership dan invoice kedaluwarsa...'
        );

        $expiredOrderCount =
            0;

        $expiredMemberCount =
            0;

        $failedOrderCount =
            0;

        $failedMemberCount =
            0;

        /**
         * Memproses invoice pending yang melewati batas waktu.
         *
         * Data diproses satu per satu agar:
         *
         * - notifikasi customer dapat dibuat
         * - metadata notification_flags dapat diperbarui
         * - kegagalan satu order tidak menghentikan order lainnya
         */
        MembershipOrder::query()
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
                    $membershipOrders
                ) use (
                    &$expiredOrderCount,
                    &$failedOrderCount
                ): void {
                    foreach (
                        $membershipOrders
                        as
                        $membershipOrder
                    ) {
                        try {
                            $wasExpired =
                                $this->expirePendingOrder(
                                    $membershipOrder->id
                                );

                            if ($wasExpired) {
                                $expiredOrderCount++;
                            }
                        } catch (
                            Throwable $exception
                        ) {
                            $failedOrderCount++;

                            report(
                                $exception
                            );

                            $this->components->error(
                                'Gagal memproses invoice membership ID '
                                .$membershipOrder->id
                                .': '
                                .$exception->getMessage()
                            );
                        }
                    }
                }
            );

        /**
         * Memproses user yang masa aktif membership-nya habis.
         *
         * Query hanya mengambil user yang masih memiliki status member.
         * Setelah status berubah menjadi regular, user tersebut tidak
         * akan diproses kembali pada eksekusi scheduler berikutnya.
         */
        User::query()
            ->where(
                'membership_status',
                'member'
            )
            ->whereNotNull(
                'member_expires_at'
            )
            ->where(
                'member_expires_at',
                '<',
                now()
            )
            ->orderBy(
                'id'
            )
            ->chunkById(
                100,
                function (
                    $users
                ) use (
                    &$expiredMemberCount,
                    &$failedMemberCount
                ): void {
                    foreach (
                        $users
                        as
                        $user
                    ) {
                        try {
                            $wasExpired =
                                $this->expireUserMembership(
                                    $user->id
                                );

                            if ($wasExpired) {
                                $expiredMemberCount++;
                            }
                        } catch (
                            Throwable $exception
                        ) {
                            $failedMemberCount++;

                            report(
                                $exception
                            );

                            $this->components->error(
                                'Gagal menonaktifkan membership user ID '
                                .$user->id
                                .': '
                                .$exception->getMessage()
                            );
                        }
                    }
                }
            );

        $this->newLine();

        $this->components->info(
            "Invoice kedaluwarsa berhasil diproses: {$expiredOrderCount}"
        );

        $this->components->info(
            "Membership user berhasil dinonaktifkan: {$expiredMemberCount}"
        );

        if (
            $failedOrderCount
            >
            0
        ) {
            $this->components->warn(
                "Invoice gagal diproses: {$failedOrderCount}"
            );
        }

        if (
            $failedMemberCount
            >
            0
        ) {
            $this->components->warn(
                "Membership user gagal diproses: {$failedMemberCount}"
            );
        }

        if (
            $failedOrderCount
            >
            0
            ||
            $failedMemberCount
            >
            0
        ) {
            $this->components->warn(
                'Sebagian data gagal diproses. Periksa storage/logs/laravel.log.'
            );

            return self::FAILURE;
        }

        $this->components->info(
            'Pemeriksaan membership selesai tanpa error.'
        );

        return self::SUCCESS;
    }

    /**
     * Menandai satu invoice membership pending sebagai expired.
     *
     * Method menggunakan database transaction dan lockForUpdate agar
     * aman jika scheduler dan webhook Midtrans berjalan bersamaan.
     */
    private function expirePendingOrder(
        int $membershipOrderId
    ): bool {
        return DB::transaction(
            function () use (
                $membershipOrderId
            ): bool {
                /** @var MembershipOrder|null $membershipOrder */
                $membershipOrder =
                    MembershipOrder::query()
                        ->whereKey(
                            $membershipOrderId
                        )
                        ->lockForUpdate()
                        ->first();

                if (! $membershipOrder) {
                    return false;
                }

                /**
                 * Order mungkin sudah diperbarui webhook Midtrans
                 * sebelum scheduler memperoleh lock.
                 */
                if (
                    $membershipOrder->status
                    !==
                    MembershipOrder::STATUS_PENDING
                ) {
                    return false;
                }

                /**
                 * Pastikan batas pembayaran memang telah terlewati.
                 */
                if (
                    $membershipOrder->expires_at
                    ===
                    null
                    ||
                    ! $membershipOrder
                        ->expires_at
                        ->isPast()
                ) {
                    return false;
                }

                $membershipOrder->forceFill([
                    'status' =>
                        MembershipOrder::STATUS_EXPIRED,
                ])->save();

                /**
                 * Buat notifikasi invoice kedaluwarsa maksimal
                 * satu kali untuk setiap order.
                 */
                $this->sendExpiredOrderNotificationOnce(
                    $membershipOrder
                );

                return true;
            }
        );
    }

    /**
     * Menonaktifkan membership user yang telah melewati masa berlaku.
     *
     * Method menggunakan database transaction dan lockForUpdate agar
     * aman apabila user melakukan perpanjangan membership pada waktu
     * yang hampir bersamaan dengan scheduler.
     */
    private function expireUserMembership(
        int $userId
    ): bool {
        return DB::transaction(
            function () use (
                $userId
            ): bool {
                /** @var User|null $user */
                $user = User::query()
                    ->whereKey(
                        $userId
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $user) {
                    return false;
                }

                /**
                 * User mungkin baru saja memperpanjang membership
                 * sebelum scheduler memperoleh lock.
                 */
                if (
                    $user->membership_status
                    !==
                    'member'
                ) {
                    return false;
                }

                if (
                    $user->member_expires_at
                    ===
                    null
                    ||
                    ! $user
                        ->member_expires_at
                        ->isPast()
                ) {
                    return false;
                }

                $expiredAt =
                    $user
                        ->member_expires_at
                        ->copy();

                $user->forceFill([
                    'membership_status' =>
                        'regular',
                ])->save();

                /**
                 * Lepas role member setelah masa aktif berakhir.
                 */
                if (
                    $user->hasRole(
                        'member'
                    )
                ) {
                    $user->removeRole(
                        'member'
                    );
                }

                /**
                 * User regular memperoleh kembali role user.
                 *
                 * Admin dan super admin tidak dipaksa memperoleh role
                 * user karena mereka memiliki role panel tersendiri.
                 */
                if (
                    ! $user->hasAnyRole([
                        'admin',
                        'super_admin',
                    ])
                    &&
                    ! $user->hasRole(
                        'user'
                    )
                ) {
                    $user->assignRole(
                        'user'
                    );
                }

                /**
                 * Query scheduler hanya memproses membership_status
                 * bernilai member. Setelah berubah menjadi regular,
                 * notifikasi ini tidak akan dibuat ulang pada eksekusi
                 * berikutnya.
                 */
                $user->notify(
                    new SystemMessageNotification(
                        title:
                            'Membership Anda Telah Berakhir',

                        message:
                            'Masa aktif membership Anda telah berakhir pada '
                            .$expiredAt->format(
                                'd M Y, H:i'
                            )
                            .'. Akun Anda kembali menjadi regular user. Anda dapat membeli paket membership kembali kapan saja.',

                        notificationType:
                            'warning',

                        actionUrl:
                            route(
                                'dashboard.membership'
                            ),

                        actionLabel:
                            'Perpanjang Membership',

                        icon:
                            '⌛',
                    )
                );

                return true;
            }
        );
    }

    /**
     * Mengirim notifikasi invoice kedaluwarsa maksimal satu kali.
     *
     * Metadata order menggunakan notification_flags yang sama dengan
     * MembershipService agar webhook Midtrans dan scheduler tidak
     * menghasilkan notifikasi duplikat.
     */
    private function sendExpiredOrderNotificationOnce(
        MembershipOrder $membershipOrder
    ): void {
        if (
            $this->hasNotificationFlag(
                membershipOrder:
                    $membershipOrder,

                status:
                    MembershipOrder::STATUS_EXPIRED,
            )
        ) {
            return;
        }

        $membershipOrder->loadMissing([
            'user',
            'plan',
        ]);

        /**
         * User dapat tidak tersedia jika data dihapus pada masa
         * development. Status invoice tetap diperbarui walaupun
         * notifikasi tidak dapat dikirim.
         */
        if (! $membershipOrder->user) {
            return;
        }

        $membershipOrder
            ->user
            ->notify(
                new SystemMessageNotification(
                    title:
                        'Invoice Membership Kedaluwarsa',

                    message:
                        'Invoice '
                        .$membershipOrder->invoice_code
                        .' untuk paket '
                        .(
                            $membershipOrder
                                ->plan
                                ?->name
                            ?? 'membership'
                        )
                        .' telah melewati batas pembayaran. Buat invoice baru jika Anda masih ingin membeli membership.',

                    notificationType:
                        'warning',

                    actionUrl:
                        route(
                            'dashboard.membership'
                        ),

                    actionLabel:
                        'Pilih Paket Membership',

                    icon:
                        '⌛',
                )
            );

        $this->addNotificationFlag(
            membershipOrder:
                $membershipOrder,

            status:
                MembershipOrder::STATUS_EXPIRED,
        );
    }

    /**
     * Memeriksa apakah notifikasi status tertentu sudah pernah dibuat.
     */
    private function hasNotificationFlag(
        MembershipOrder $membershipOrder,
        string $status
    ): bool {
        return in_array(
            $status,
            $this->notificationFlags(
                $membershipOrder
            ),
            true
        );
    }

    /**
     * Menambahkan status notifikasi ke metadata order.
     */
    private function addNotificationFlag(
        MembershipOrder $membershipOrder,
        string $status
    ): void {
        $metadata =
            $this->metadata(
                $membershipOrder
            );

        $notificationFlags =
            $this->notificationFlags(
                $membershipOrder
            );

        $notificationFlags[] =
            $status;

        $metadata['notification_flags'] =
            array_values(
                array_unique(
                    $notificationFlags
                )
            );

        $membershipOrder->forceFill([
            'metadata' =>
                $metadata,
        ])->save();
    }

    /**
     * Mengambil metadata membership order secara aman.
     *
     * @return array<string, mixed>
     */
    private function metadata(
        MembershipOrder $membershipOrder
    ): array {
        return is_array(
            $membershipOrder->metadata
        )
            ? $membershipOrder->metadata
            : [];
    }

    /**
     * Mengambil daftar notification flag dari metadata order.
     *
     * @return array<int, string>
     */
    private function notificationFlags(
        MembershipOrder $membershipOrder
    ): array {
        $metadata =
            $this->metadata(
                $membershipOrder
            );

        $notificationFlags =
            $metadata['notification_flags']
            ?? [];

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
