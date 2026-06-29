<?php

namespace App\Console\Commands;

use App\Models\SuperAdminNotificationState;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CleanupSuperAdminNotificationStates extends Command
{
    /**
     * Nama command artisan.
     *
     * Contoh:
     * php artisan superadmin:cleanup-notification-states
     * php artisan superadmin:cleanup-notification-states --dry-run
     * php artisan superadmin:cleanup-notification-states --read-days=120 --dismissed-days=60
     */
    protected $signature = 'superadmin:cleanup-notification-states
        {--read-days=90 : Hapus state read yang lebih lama dari jumlah hari ini}
        {--dismissed-days=30 : Hapus state dismissed yang lebih lama dari jumlah hari ini}
        {--orphan : Hapus state yang user_id-nya sudah tidak ada}
        {--dry-run : Tampilkan jumlah data yang akan dihapus tanpa menghapus data}';

    /**
     * Deskripsi command.
     */
    protected $description = 'Membersihkan data lama super_admin_notification_states agar database tetap ringan.';

    /**
     * Jalankan command.
     */
    public function handle(): int
    {
        if (! Schema::hasTable('super_admin_notification_states')) {
            $this->warn('Tabel super_admin_notification_states belum tersedia.');

            return self::SUCCESS;
        }

        $readDays =
            max(
                1,
                (int) $this->option(
                    'read-days'
                )
            );

        $dismissedDays =
            max(
                1,
                (int) $this->option(
                    'dismissed-days'
                )
            );

        $dryRun =
            (bool) $this->option(
                'dry-run'
            );

        $includeOrphan =
            (bool) $this->option(
                'orphan'
            );

        $readBefore =
            now()
                ->subDays(
                    $readDays
                );

        $dismissedBefore =
            now()
                ->subDays(
                    $dismissedDays
                );

        $this->info('Mulai cleanup Super Admin Notification States...');
        $this->line('Read older than      : '.$readDays.' hari');
        $this->line('Dismissed older than : '.$dismissedDays.' hari');
        $this->line('Dry run              : '.($dryRun ? 'YES' : 'NO'));
        $this->line('Cleanup orphan       : '.($includeOrphan ? 'YES' : 'NO'));

        try {
            $readQuery =
                SuperAdminNotificationState::query()
                    ->where(
                        'is_read',
                        true
                    )
                    ->whereNull(
                        'dismissed_at'
                    )
                    ->whereNotNull(
                        'read_at'
                    )
                    ->where(
                        'read_at',
                        '<=',
                        $readBefore
                    );

            $dismissedQuery =
                SuperAdminNotificationState::query()
                    ->whereNotNull(
                        'dismissed_at'
                    )
                    ->where(
                        'dismissed_at',
                        '<=',
                        $dismissedBefore
                    );

            $orphanQuery =
                SuperAdminNotificationState::query()
                    ->whereDoesntHave(
                        'user'
                    );

            $readCount =
                (clone $readQuery)
                    ->count();

            $dismissedCount =
                (clone $dismissedQuery)
                    ->count();

            $orphanCount =
                $includeOrphan
                    ? (clone $orphanQuery)->count()
                    : 0;

            $total =
                $readCount
                +
                $dismissedCount
                +
                $orphanCount;

            $this->newLine();

            $this->table(
                [
                    'Kategori',
                    'Jumlah',
                ],
                [
                    [
                        'Read lama',
                        $readCount,
                    ],
                    [
                        'Dismissed lama',
                        $dismissedCount,
                    ],
                    [
                        'Orphan user',
                        $orphanCount,
                    ],
                    [
                        'Total',
                        $total,
                    ],
                ]
            );

            if ($dryRun) {
                $this->warn('Dry-run aktif. Tidak ada data yang dihapus.');

                return self::SUCCESS;
            }

            if ($total <= 0) {
                $this->info('Tidak ada data yang perlu dibersihkan.');

                return self::SUCCESS;
            }

            $deletedRead =
                (clone $readQuery)
                    ->delete();

            $deletedDismissed =
                (clone $dismissedQuery)
                    ->delete();

            $deletedOrphan =
                $includeOrphan
                    ? (clone $orphanQuery)->delete()
                    : 0;

            $deletedTotal =
                $deletedRead
                +
                $deletedDismissed
                +
                $deletedOrphan;

            $this->newLine();

            $this->info('Cleanup selesai.');

            $this->table(
                [
                    'Kategori',
                    'Terhapus',
                ],
                [
                    [
                        'Read lama',
                        $deletedRead,
                    ],
                    [
                        'Dismissed lama',
                        $deletedDismissed,
                    ],
                    [
                        'Orphan user',
                        $deletedOrphan,
                    ],
                    [
                        'Total terhapus',
                        $deletedTotal,
                    ],
                ]
            );

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error('Cleanup gagal: '.$exception->getMessage());

            report(
                $exception
            );

            return self::FAILURE;
        }
    }
}