<?php

namespace App\Console\Commands;

use App\Models\SuperAdminNotificationSecurityAlertState;
use App\Services\NotificationSecuritySettingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CleanupResolvedSecurityAlertStates extends Command
{
    /**
     * Nama command artisan.
     *
     * Contoh:
     * php artisan superadmin:cleanup-resolved-security-alerts
     * php artisan superadmin:cleanup-resolved-security-alerts --dry-run
     * php artisan superadmin:cleanup-resolved-security-alerts --days=180
     */
    protected $signature = 'superadmin:cleanup-resolved-security-alerts
        {--days= : Hapus resolved security alert state yang lebih lama dari jumlah hari ini. Jika kosong, ambil dari System Settings}
        {--dry-run : Tampilkan jumlah data yang akan dihapus tanpa menghapus data}';

    /**
     * Deskripsi command.
     */
    protected $description = 'Membersihkan resolved security alert state lama agar database tetap ringan.';

    /**
     * Jalankan command.
     */
    public function handle(): int
    {
        if (! Schema::hasTable('super_admin_notification_security_alert_states')) {
            $this->warn('Tabel super_admin_notification_security_alert_states belum tersedia.');

            return self::SUCCESS;
        }

        $daysOption =
            $this->option(
                'days'
            );

        $days =
            filled(
                $daysOption
            )
                ? (int) $daysOption
                : app(
                    NotificationSecuritySettingService::class
                )
                    ->resolvedCleanupDays();

        $days =
            max(
                1,
                $days
            );

        $dryRun =
            (bool) $this->option(
                'dry-run'
            );

        $deleteBefore =
            now()
                ->subDays(
                    $days
                );

        $this->info('Mulai cleanup Resolved Security Alert States...');
        $this->line('Resolved older than : '.$days.' hari');
        $this->line('Delete before       : '.$deleteBefore->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB');
        $this->line('Source days         : '.(filled($daysOption) ? 'CLI OPTION' : 'SYSTEM SETTINGS'));
        $this->line('Dry run             : '.($dryRun ? 'YES' : 'NO'));

        try {
            $query =
                SuperAdminNotificationSecurityAlertState::query()
                    ->where(
                        'is_resolved',
                        true
                    )
                    ->whereNotNull(
                        'resolved_at'
                    )
                    ->where(
                        'resolved_at',
                        '<=',
                        $deleteBefore
                    );

            $count =
                (clone $query)
                    ->count();

            $this->newLine();

            $this->table(
                [
                    'Kategori',
                    'Jumlah',
                ],
                [
                    [
                        'Resolved security alert lama',
                        $count,
                    ],
                    [
                        'Total',
                        $count,
                    ],
                ]
            );

            if ($dryRun) {
                $this->warn('Dry-run aktif. Tidak ada data yang dihapus.');

                return self::SUCCESS;
            }

            if ($count <= 0) {
                $this->info('Tidak ada resolved security alert lama yang perlu dibersihkan.');

                return self::SUCCESS;
            }

            $deleted =
                (clone $query)
                    ->delete();

            $this->newLine();

            $this->info('Cleanup selesai.');

            $this->table(
                [
                    'Kategori',
                    'Terhapus',
                ],
                [
                    [
                        'Resolved security alert lama',
                        $deleted,
                    ],
                    [
                        'Total terhapus',
                        $deleted,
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
