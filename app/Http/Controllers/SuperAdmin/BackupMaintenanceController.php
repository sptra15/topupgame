<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class BackupMaintenanceController extends Controller
{
    /**
     * Menampilkan halaman Backup & Maintenance.
     */
    public function index(): View
    {
        $backupDirectories =
            $this->backupDirectories();

        $backupFiles =
            $this->backupFiles(
                directories:
                    $backupDirectories,
            );

        return view(
            'pages.superadmin.backups.index',
            [
                'title' =>
                    'Backup & Maintenance - IBAYSTORE',

                'summary' =>
                    $this->summary(
                        backupDirectories:
                            $backupDirectories,

                        backupFiles:
                            $backupFiles,
                    ),

                'maintenance' =>
                    $this->maintenanceStatus(),

                'backupDirectories' =>
                    $backupDirectories,

                'backupFiles' =>
                    $backupFiles,

                'storage' =>
                    $this->storageStatus(),

                'database' =>
                    $this->databaseStatus(),

                'cache' =>
                    $this->cacheStatus(),

                'commands' =>
                    $this->commandHelpers(),

                'recommendations' =>
                    $this->recommendations(),
            ]
        );
    }

    /**
     * Ringkasan backup dan maintenance.
     *
     * @param array<int, array<string, mixed>> $backupDirectories
     * @param array<int, array<string, mixed>> $backupFiles
     *
     * @return array<string, mixed>
     */
    private function summary(
        array $backupDirectories,
        array $backupFiles
    ): array {
        $totalBackupSize =
            collect($backupFiles)
                ->sum(
                    fn (array $file): int|float =>
                        (int) (
                            $file['size_raw']
                            ??
                            0
                        )
                );

        $existingDirectories =
            collect($backupDirectories)
                ->where(
                    'exists',
                    true
                )
                ->count();

        $writableDirectories =
            collect($backupDirectories)
                ->where(
                    'writable',
                    true
                )
                ->count();

        $latestBackup =
            collect($backupFiles)
                ->sortByDesc('modified_timestamp')
                ->first();

        $maintenanceEnabled =
            app()
                ->isDownForMaintenance();

        $status =
            match (true) {
                $maintenanceEnabled =>
                    'warning',

                $existingDirectories === 0 =>
                    'warning',

                $existingDirectories > 0 && $writableDirectories === 0 =>
                    'danger',

                default =>
                    'healthy',
            };

        return [
            'status' =>
                $status,

            'label' =>
                match ($status) {
                    'healthy' =>
                        'Backup Ready',

                    'warning' =>
                        $maintenanceEnabled
                            ? 'Maintenance Mode Active'
                            : 'Backup Needs Setup',

                    'danger' =>
                        'Backup Directory Not Writable',

                    default =>
                        'Unknown',
                },

            'backup_files' =>
                count($backupFiles),

            'backup_size' =>
                $this->formatBytes(
                    $totalBackupSize
                ),

            'backup_size_raw' =>
                $totalBackupSize,

            'existing_directories' =>
                $existingDirectories,

            'writable_directories' =>
                $writableDirectories,

            'maintenance_enabled' =>
                $maintenanceEnabled,

            'latest_backup' =>
                $latestBackup['modified_at']
                ??
                '-',

            'checked_at' =>
                now()
                    ->timezone('Asia/Jakarta')
                    ->translatedFormat('d F Y, H:i:s')
                .' WIB',
        ];
    }

    /**
     * Status maintenance mode Laravel.
     *
     * @return array<string, mixed>
     */
    private function maintenanceStatus(): array
    {
        $isDown =
            app()
                ->isDownForMaintenance();

        $maintenanceFile =
            storage_path(
                'framework/down'
            );

        $fileExists =
            File::exists(
                $maintenanceFile
            );

        $payload = [];

        if ($fileExists) {
            try {
                $decoded =
                    json_decode(
                        File::get(
                            $maintenanceFile
                        ),
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );

                $payload =
                    is_array($decoded)
                        ? $decoded
                        : [];
            } catch (Throwable) {
                $payload = [];
            }
        }

        return [
            'enabled' =>
                $isDown,

            'label' =>
                $isDown
                    ? 'Maintenance Mode Active'
                    : 'Application Online',

            'status' =>
                $isDown
                    ? 'warning'
                    : 'healthy',

            'file_exists' =>
                $fileExists,

            'file_path' =>
                $maintenanceFile,

            'retry' =>
                $payload['retry']
                ??
                null,

            'refresh' =>
                $payload['refresh']
                ??
                null,

            'secret' =>
                filled(
                    $payload['secret']
                    ??
                    null
                )
                    ? 'Configured'
                    : '-',

            'redirect' =>
                $payload['redirect']
                ??
                '-',

            'template' =>
                $payload['template']
                ??
                '-',
        ];
    }

    /**
     * Daftar folder backup yang akan dicek.
     *
     * @return array<int, array<string, mixed>>
     */
    private function backupDirectories(): array
    {
        $paths = [
            [
                'label' =>
                    'Default App Backups',

                'path' =>
                    storage_path(
                        'app/backups'
                    ),
            ],
            [
                'label' =>
                    'Private Backups',

                'path' =>
                    storage_path(
                        'app/private/backups'
                    ),
            ],
            [
                'label' =>
                    'Storage Backups',

                'path' =>
                    storage_path(
                        'backups'
                    ),
            ],
            [
                'label' =>
                    'Database Dumps',

                'path' =>
                    storage_path(
                        'app/database-dumps'
                    ),
            ],
        ];

        return collect($paths)
            ->map(
                function (array $item): array {
                    $exists =
                        File::isDirectory(
                            $item['path']
                        );

                    $writable =
                        $exists
                        &&
                        is_writable(
                            $item['path']
                        );

                    $fileCount =
                        0;

                    $directorySize =
                        0;

                    if ($exists) {
                        try {
                            $files =
                                File::allFiles(
                                    $item['path']
                                );

                            $fileCount =
                                count(
                                    $files
                                );

                            foreach ($files as $file) {
                                $directorySize +=
                                    $file->getSize();
                            }
                        } catch (Throwable) {
                            $fileCount =
                                0;

                            $directorySize =
                                0;
                        }
                    }

                    return [
                        'label' =>
                            $item['label'],

                        'path' =>
                            $item['path'],

                        'exists' =>
                            $exists,

                        'writable' =>
                            $writable,

                        'file_count' =>
                            $fileCount,

                        'size' =>
                            $this->formatBytes(
                                $directorySize
                            ),

                        'size_raw' =>
                            $directorySize,

                        'status' =>
                            match (true) {
                                ! $exists =>
                                    'warning',

                                ! $writable =>
                                    'danger',

                                default =>
                                    'healthy',
                            },

                        'status_label' =>
                            match (true) {
                                ! $exists =>
                                    'Missing',

                                ! $writable =>
                                    'Not Writable',

                                default =>
                                    'Ready',
                            },
                    ];
                }
            )
            ->values()
            ->all();
    }

    /**
     * Mengambil daftar file backup.
     *
     * @param array<int, array<string, mixed>> $directories
     *
     * @return array<int, array<string, mixed>>
     */
    private function backupFiles(
        array $directories
    ): array {
        $allowedExtensions = [
            'zip',
            'sql',
            'gz',
            'tar',
            'bak',
            'dump',
            'json',
        ];

        $files = [];

        foreach ($directories as $directory) {
            if (
                ! (
                    $directory['exists']
                    ??
                    false
                )
            ) {
                continue;
            }

            try {
                foreach (
                    File::allFiles(
                        $directory['path']
                    )
                    as $file
                ) {
                    $extension =
                        strtolower(
                            $file->getExtension()
                        );

                    if (
                        ! in_array(
                            $extension,
                            $allowedExtensions,
                            true
                        )
                    ) {
                        continue;
                    }

                    $modifiedTimestamp =
                        $file->getMTime();

                    $files[] = [
                        'name' =>
                            $file->getFilename(),

                        'extension' =>
                            $extension,

                        'directory_label' =>
                            $directory['label'],

                        'path' =>
                            $file->getPathname(),

                        'relative_path' =>
                            str_replace(
                                base_path().DIRECTORY_SEPARATOR,
                                '',
                                $file->getPathname()
                            ),

                        'size' =>
                            $this->formatBytes(
                                $file->getSize()
                            ),

                        'size_raw' =>
                            $file->getSize(),

                        'modified_at' =>
                            Carbon::createFromTimestamp(
                                $modifiedTimestamp
                            )
                                ->timezone(
                                    'Asia/Jakarta'
                                )
                                ->translatedFormat(
                                    'd F Y, H:i:s'
                                )
                            .' WIB',

                        'modified_timestamp' =>
                            $modifiedTimestamp,

                        'age' =>
                            Carbon::createFromTimestamp(
                                $modifiedTimestamp
                            )
                                ->diffForHumans(),
                    ];
                }
            } catch (Throwable) {
                continue;
            }
        }

        return collect($files)
            ->sortByDesc(
                'modified_timestamp'
            )
            ->values()
            ->take(30)
            ->all();
    }

    /**
     * Status storage server.
     *
     * @return array<string, mixed>
     */
    private function storageStatus(): array
    {
        $storagePath =
            storage_path();

        $publicStoragePath =
            public_path(
                'storage'
            );

        $freeSpace =
            @disk_free_space(
                $storagePath
            );

        $totalSpace =
            @disk_total_space(
                $storagePath
            );

        $usedSpace =
            (
                is_numeric($freeSpace)
                &&
                is_numeric($totalSpace)
            )
                ? $totalSpace - $freeSpace
                : null;

        $usedPercentage =
            (
                is_numeric($usedSpace)
                &&
                is_numeric($totalSpace)
                &&
                $totalSpace > 0
            )
                ? round(
                    ($usedSpace / $totalSpace) * 100,
                    2
                )
                : 0;

        return [
            'storage_path' =>
                $storagePath,

            'public_storage_path' =>
                $publicStoragePath,

            'public_storage_linked' =>
                is_link(
                    $publicStoragePath
                ),

            'free_space' =>
                $this->formatBytes(
                    $freeSpace
                ),

            'total_space' =>
                $this->formatBytes(
                    $totalSpace
                ),

            'used_space' =>
                $this->formatBytes(
                    $usedSpace
                ),

            'used_percentage' =>
                $usedPercentage,

            'status' =>
                match (true) {
                    $usedPercentage >= 90 =>
                        'danger',

                    $usedPercentage >= 75 =>
                        'warning',

                    default =>
                        'healthy',
                },

            'label' =>
                match (true) {
                    $usedPercentage >= 90 =>
                        'Storage Almost Full',

                    $usedPercentage >= 75 =>
                        'Storage Usage High',

                    default =>
                        'Storage Normal',
                },
        ];
    }

    /**
     * Status database backup helper.
     *
     * @return array<string, mixed>
     */
    private function databaseStatus(): array
    {
        $connection =
            config(
                'database.default'
            );

        $driver =
            config(
                "database.connections.{$connection}.driver"
            );

        $database =
            config(
                "database.connections.{$connection}.database"
            );

        $host =
            config(
                "database.connections.{$connection}.host"
            );

        $port =
            config(
                "database.connections.{$connection}.port"
            );

        $tables = [];

        try {
            $importantTables = [
                'users',
                'transactions',
                'payments',
                'payment_methods',
                'wallet_transactions',
                'wallet_deposits',
                'games',
                'products',
                'api_integrations',
                'customer_activity_logs',
            ];

            foreach ($importantTables as $table) {
                $tables[] = [
                    'name' =>
                        $table,

                    'exists' =>
                        Schema::hasTable(
                            $table
                        ),

                    'status' =>
                        Schema::hasTable(
                            $table
                        )
                            ? 'healthy'
                            : 'warning',
                ];
            }
        } catch (Throwable) {
            $tables = [];
        }

        return [
            'connection' =>
                $connection,

            'driver' =>
                $driver,

            'database' =>
                $database,

            'host' =>
                $host,

            'port' =>
                $port,

            'tables' =>
                $tables,

            'status' =>
                collect($tables)
                    ->where(
                        'exists',
                        false
                    )
                    ->isEmpty()
                    ? 'healthy'
                    : 'warning',

            'label' =>
                collect($tables)
                    ->where(
                        'exists',
                        false
                    )
                    ->isEmpty()
                    ? 'Database Tables Ready'
                    : 'Some Tables Missing',
        ];
    }

    /**
     * Status cache dan config.
     *
     * @return array<string, mixed>
     */
    private function cacheStatus(): array
    {
        return [
            'cache_driver' =>
                config(
                    'cache.default'
                ),

            'session_driver' =>
                config(
                    'session.driver'
                ),

            'queue_driver' =>
                config(
                    'queue.default'
                ),

            'config_cached' =>
                app()
                    ->configurationIsCached(),

            'routes_cached' =>
                app()
                    ->routesAreCached(),

            'events_cached' =>
                app()
                    ->eventsAreCached(),

            'views_path' =>
                storage_path(
                    'framework/views'
                ),

            'status' =>
                'healthy',

            'label' =>
                'Cache Config Readable',
        ];
    }

    /**
     * Command helper untuk admin.
     *
     * @return array<string, array<int, array<string, string>>>
     */
    private function commandHelpers(): array
    {
        return [
            'backup' => [
                [
                    'label' =>
                        'Buat folder backup default',

                    'command' =>
                        'mkdir storage\\app\\backups',
                ],
                [
                    'label' =>
                        'Backup database PostgreSQL manual',

                    'command' =>
                        'pg_dump -U postgres -h 127.0.0.1 -p 5432 nama_database > storage/app/backups/backup.sql',
                ],
                [
                    'label' =>
                        'Backup database MySQL manual',

                    'command' =>
                        'mysqldump -u root -p nama_database > storage/app/backups/backup.sql',
                ],
                [
                    'label' =>
                        'Zip folder storage/app',

                    'command' =>
                        'powershell Compress-Archive -Path storage/app/* -DestinationPath storage/app/backups/storage-backup.zip',
                ],
            ],

            'maintenance' => [
                [
                    'label' =>
                        'Aktifkan maintenance mode',

                    'command' =>
                        'php artisan down',
                ],
                [
                    'label' =>
                        'Aktifkan maintenance dengan secret bypass',

                    'command' =>
                        'php artisan down --secret="ibay-maintenance"',
                ],
                [
                    'label' =>
                        'Matikan maintenance mode',

                    'command' =>
                        'php artisan up',
                ],
            ],

            'cache' => [
                [
                    'label' =>
                        'Clear semua cache utama',

                    'command' =>
                        'php artisan optimize:clear',
                ],
                [
                    'label' =>
                        'Cache config production',

                    'command' =>
                        'php artisan config:cache',
                ],
                [
                    'label' =>
                        'Cache route production',

                    'command' =>
                        'php artisan route:cache',
                ],
                [
                    'label' =>
                        'Clear compiled views',

                    'command' =>
                        'php artisan view:clear',
                ],
            ],

            'storage' => [
                [
                    'label' =>
                        'Buat public storage link',

                    'command' =>
                        'php artisan storage:link',
                ],
                [
                    'label' =>
                        'Cek ukuran folder storage di PowerShell',

                    'command' =>
                        'Get-ChildItem storage -Recurse | Measure-Object -Property Length -Sum',
                ],
            ],
        ];
    }

    /**
     * Rekomendasi maintenance.
     *
     * @return array<int, array<string, string>>
     */
    private function recommendations(): array
    {
        return [
            [
                'title' =>
                    'Backup database sebelum deploy',

                'description' =>
                    'Sebelum update coding production, backup database dan folder storage agar data transaksi, user, dan bukti pembayaran aman.',
            ],
            [
                'title' =>
                    'Gunakan maintenance mode saat update besar',

                'description' =>
                    'Aktifkan php artisan down saat update struktur database, payment gateway, wallet, atau transaksi agar user tidak melakukan checkout ketika proses update.',
            ],
            [
                'title' =>
                    'Simpan backup di luar folder public',

                'description' =>
                    'Jangan simpan file .sql, .zip, .bak, atau dump database di folder public karena bisa berisiko diakses orang lain.',
            ],
            [
                'title' =>
                    'Bersihkan cache setelah update route dan config',

                'description' =>
                    'Setelah menambah route, permission, config payment, atau view baru, jalankan php artisan optimize:clear.',
            ],
            [
                'title' =>
                    'Pisahkan backup local dan production',

                'description' =>
                    'Backup production sebaiknya disimpan di cloud storage atau server terpisah, bukan hanya di storage lokal aplikasi.',
            ],
        ];
    }

    /**
     * Format ukuran byte.
     */
    private function formatBytes(
        int|float|false|null $bytes
    ): string {
        if (
            $bytes === false
            ||
            $bytes === null
        ) {
            return '-';
        }

        $bytes =
            (float) $bytes;

        if ($bytes < 1024) {
            return number_format(
                $bytes,
                0,
                ',',
                '.'
            )
            .' B';
        }

        if ($bytes < 1024 * 1024) {
            return number_format(
                $bytes / 1024,
                2,
                ',',
                '.'
            )
            .' KB';
        }

        if ($bytes < 1024 * 1024 * 1024) {
            return number_format(
                $bytes / 1024 / 1024,
                2,
                ',',
                '.'
            )
            .' MB';
        }

        return number_format(
            $bytes / 1024 / 1024 / 1024,
            2,
            ',',
            '.'
        )
        .' GB';
    }
}