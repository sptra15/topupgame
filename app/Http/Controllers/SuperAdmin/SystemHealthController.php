<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Number;
use Illuminate\View\View;
use Throwable;

class SystemHealthController extends Controller
{
    /**
     * Menampilkan halaman System Health Super Admin.
     */
    public function index(): View
    {
        $database =
            $this->databaseHealth();

        $queue =
            $this->queueHealth();

        $cache =
            $this->cacheHealth();

        $storage =
            $this->storageHealth();

        $logs =
            $this->logHealth();

        $environment =
            $this->environmentHealth();

        $security =
            $this->securityHealth();

        $checks = [
            $database,
            $queue,
            $cache,
            $storage,
            $logs,
            $environment,
            $security,
        ];

        return view(
            'pages.superadmin.system-health.index',
            [
                'title' =>
                    'System Health - IBAYSTORE',

                'summary' =>
                    $this->summary(
                        $checks
                    ),

                'checks' =>
                    $checks,

                'database' =>
                    $database,

                'queue' =>
                    $queue,

                'cache' =>
                    $cache,

                'storage' =>
                    $storage,

                'logs' =>
                    $logs,

                'environment' =>
                    $environment,

                'security' =>
                    $security,

                'serverInfo' =>
                    $this->serverInfo(),
            ]
        );
    }

    /**
     * Ringkasan status sistem.
     *
     * @param array<int, array<string, mixed>> $checks
     *
     * @return array<string, mixed>
     */
    private function summary(array $checks): array
    {
        $healthy =
            collect($checks)
                ->where('status', 'healthy')
                ->count();

        $warning =
            collect($checks)
                ->where('status', 'warning')
                ->count();

        $danger =
            collect($checks)
                ->where('status', 'danger')
                ->count();

        $total =
            count($checks);

        $score =
            $total > 0
                ? (int) round(($healthy / $total) * 100)
                : 0;

        $overallStatus =
            match (true) {
                $danger > 0 =>
                    'danger',

                $warning > 0 =>
                    'warning',

                default =>
                    'healthy',
            };

        return [
            'overall_status' =>
                $overallStatus,

            'overall_label' =>
                match ($overallStatus) {
                    'healthy' =>
                        'System Healthy',

                    'warning' =>
                        'Needs Attention',

                    'danger' =>
                        'Critical Issue',

                    default =>
                        'Unknown',
                },

            'score' =>
                $score,

            'healthy' =>
                $healthy,

            'warning' =>
                $warning,

            'danger' =>
                $danger,

            'total' =>
                $total,

            'checked_at' =>
                now()
                    ->timezone('Asia/Jakarta')
                    ->translatedFormat('d F Y, H:i:s')
                .' WIB',
        ];
    }

    /**
     * Cek koneksi database.
     *
     * @return array<string, mixed>
     */
    private function databaseHealth(): array
    {
        $details = [];

        try {
            DB::connection()
                ->getPdo();

            $connection =
                config('database.default');

            $driver =
                config("database.connections.{$connection}.driver");

            $databaseName =
                config("database.connections.{$connection}.database");

            $tables = [
                'users',
                'transactions',
                'payments',
                'payment_methods',
                'games',
                'products',
                'api_integrations',
                'customer_activity_logs',
            ];

            foreach ($tables as $table) {
                $details[] = [
                    'label' =>
                        $table,

                    'value' =>
                        Schema::hasTable($table)
                            ? 'Available'
                            : 'Missing',

                    'status' =>
                        Schema::hasTable($table)
                            ? 'healthy'
                            : 'danger',
                ];
            }

            $missingTables =
                collect($details)
                    ->where('status', 'danger')
                    ->count();

            return [
                'key' =>
                    'database',

                'title' =>
                    'Database',

                'icon' =>
                    '🗄️',

                'status' =>
                    $missingTables > 0
                        ? 'warning'
                        : 'healthy',

                'label' =>
                    $missingTables > 0
                        ? 'Connected, but some tables missing'
                        : 'Connected',

                'description' =>
                    'Koneksi database utama aplikasi dan tabel penting.',

                'meta' => [
                    'Connection' =>
                        $connection,

                    'Driver' =>
                        $driver,

                    'Database' =>
                        $databaseName,
                ],

                'details' =>
                    $details,
            ];
        } catch (Throwable $exception) {
            return [
                'key' =>
                    'database',

                'title' =>
                    'Database',

                'icon' =>
                    '🗄️',

                'status' =>
                    'danger',

                'label' =>
                    'Disconnected',

                'description' =>
                    'Aplikasi tidak bisa terhubung ke database.',

                'meta' => [
                    'Error' =>
                        $exception->getMessage(),
                ],

                'details' =>
                    [],
            ];
        }
    }

    /**
     * Cek queue jobs dan failed jobs.
     *
     * @return array<string, mixed>
     */
    private function queueHealth(): array
    {
        $jobsTableExists =
            Schema::hasTable('jobs');

        $failedJobsTableExists =
            Schema::hasTable('failed_jobs');

        $pendingJobs =
            $jobsTableExists
                ? DB::table('jobs')->count()
                : 0;

        $failedJobs =
            $failedJobsTableExists
                ? DB::table('failed_jobs')->count()
                : 0;

        $status =
            match (true) {
                $failedJobs > 0 =>
                    'danger',

                $pendingJobs > 100 =>
                    'warning',

                default =>
                    'healthy',
            };

        return [
            'key' =>
                'queue',

            'title' =>
                'Queue',

            'icon' =>
                '⚡',

            'status' =>
                $status,

            'label' =>
                match ($status) {
                    'healthy' =>
                        'Normal',

                    'warning' =>
                        'High Pending Jobs',

                    'danger' =>
                        'Failed Jobs Found',

                    default =>
                        'Unknown',
                },

            'description' =>
                'Memantau antrian job Laravel seperti webhook, transaksi, email, dan sinkronisasi.',

            'meta' => [
                'Queue Connection' =>
                    config('queue.default'),

                'Jobs Table' =>
                    $jobsTableExists
                        ? 'Available'
                        : 'Missing',

                'Failed Jobs Table' =>
                    $failedJobsTableExists
                        ? 'Available'
                        : 'Missing',

                'Pending Jobs' =>
                    number_format($pendingJobs, 0, ',', '.'),

                'Failed Jobs' =>
                    number_format($failedJobs, 0, ',', '.'),
            ],

            'details' => [
                [
                    'label' =>
                        'Pending Jobs',

                    'value' =>
                        number_format($pendingJobs, 0, ',', '.'),

                    'status' =>
                        $pendingJobs > 100
                            ? 'warning'
                            : 'healthy',
                ],
                [
                    'label' =>
                        'Failed Jobs',

                    'value' =>
                        number_format($failedJobs, 0, ',', '.'),

                    'status' =>
                        $failedJobs > 0
                            ? 'danger'
                            : 'healthy',
                ],
            ],
        ];
    }

    /**
     * Cek cache store.
     *
     * @return array<string, mixed>
     */
    private function cacheHealth(): array
    {
        try {
            $key =
                'system_health_test_'
                .now()->timestamp;

            Cache::put(
                $key,
                'ok',
                now()->addMinute()
            );

            $value =
                Cache::get($key);

            Cache::forget($key);

            $isHealthy =
                $value === 'ok';

            return [
                'key' =>
                    'cache',

                'title' =>
                    'Cache',

                'icon' =>
                    '🧠',

                'status' =>
                    $isHealthy
                        ? 'healthy'
                        : 'warning',

                'label' =>
                    $isHealthy
                        ? 'Working'
                        : 'Cache Test Failed',

                'description' =>
                    'Menguji apakah cache Laravel bisa menulis, membaca, dan menghapus data.',

                'meta' => [
                    'Cache Store' =>
                        config('cache.default'),

                    'Test Result' =>
                        $isHealthy
                            ? 'Read / Write OK'
                            : 'Failed',
                ],

                'details' => [
                    [
                        'label' =>
                            'Write Cache',

                        'value' =>
                            'OK',

                        'status' =>
                            $isHealthy
                                ? 'healthy'
                                : 'warning',
                    ],
                ],
            ];
        } catch (Throwable $exception) {
            return [
                'key' =>
                    'cache',

                'title' =>
                    'Cache',

                'icon' =>
                    '🧠',

                'status' =>
                    'danger',

                'label' =>
                    'Cache Error',

                'description' =>
                    'Cache Laravel tidak berjalan normal.',

                'meta' => [
                    'Cache Store' =>
                        config('cache.default'),

                    'Error' =>
                        $exception->getMessage(),
                ],

                'details' =>
                    [],
            ];
        }
    }

    /**
     * Cek storage dan permission folder penting.
     *
     * @return array<string, mixed>
     */
    private function storageHealth(): array
    {
        $paths = [
            [
                'label' =>
                    'Storage Path',

                'path' =>
                    storage_path(),
            ],
            [
                'label' =>
                    'App Storage',

                'path' =>
                    storage_path('app'),
            ],
            [
                'label' =>
                    'Framework Cache',

                'path' =>
                    storage_path('framework/cache'),
            ],
            [
                'label' =>
                    'Framework Sessions',

                'path' =>
                    storage_path('framework/sessions'),
            ],
            [
                'label' =>
                    'Framework Views',

                'path' =>
                    storage_path('framework/views'),
            ],
            [
                'label' =>
                    'Logs',

                'path' =>
                    storage_path('logs'),
            ],
            [
                'label' =>
                    'Public Storage Link',

                'path' =>
                    public_path('storage'),
            ],
        ];

        $details =
            collect($paths)
                ->map(function (array $item): array {
                    $exists =
                        File::exists(
                            $item['path']
                        );

                    $isWritable =
                        $exists
                        &&
                        is_writable(
                            $item['path']
                        );

                    $isLink =
                        is_link(
                            $item['path']
                        );

                    return [
                        'label' =>
                            $item['label'],

                        'value' =>
                            match (true) {
                                ! $exists =>
                                    'Missing',

                                $isLink =>
                                    'Linked',

                                $isWritable =>
                                    'Writable',

                                default =>
                                    'Not Writable',
                            },

                        'path' =>
                            $item['path'],

                        'status' =>
                            match (true) {
                                ! $exists =>
                                    'danger',

                                $item['label'] === 'Public Storage Link' && ! $isLink =>
                                    'warning',

                                ! $isWritable && $item['label'] !== 'Public Storage Link' =>
                                    'danger',

                                default =>
                                    'healthy',
                            },
                    ];
                })
                ->values()
                ->all();

        $danger =
            collect($details)
                ->where('status', 'danger')
                ->count();

        $warning =
            collect($details)
                ->where('status', 'warning')
                ->count();

        $freeSpace =
            @disk_free_space(
                storage_path()
            );

        $totalSpace =
            @disk_total_space(
                storage_path()
            );

        return [
            'key' =>
                'storage',

            'title' =>
                'Storage',

            'icon' =>
                '💾',

            'status' =>
                $danger > 0
                    ? 'danger'
                    : (
                        $warning > 0
                            ? 'warning'
                            : 'healthy'
                    ),

            'label' =>
                $danger > 0
                    ? 'Storage Permission Issue'
                    : (
                        $warning > 0
                            ? 'Storage Warning'
                            : 'Storage Ready'
                    ),

            'description' =>
                'Memeriksa folder storage, permission, dan symbolic link public storage.',

            'meta' => [
                'Free Space' =>
                    $this->formatBytes(
                        $freeSpace
                    ),

                'Total Space' =>
                    $this->formatBytes(
                        $totalSpace
                    ),

                'Storage Path' =>
                    storage_path(),
            ],

            'details' =>
                $details,
        ];
    }

    /**
     * Cek file log Laravel.
     *
     * @return array<string, mixed>
     */
    private function logHealth(): array
    {
        $logPath =
            storage_path('logs/laravel.log');

        $exists =
            File::exists($logPath);

        $size =
            $exists
                ? File::size($logPath)
                : 0;

        $sizeMb =
            $size / 1024 / 1024;

        $status =
            match (true) {
                ! $exists =>
                    'warning',

                $sizeMb > 50 =>
                    'warning',

                default =>
                    'healthy',
            };

        return [
            'key' =>
                'logs',

            'title' =>
                'Application Logs',

            'icon' =>
                '📜',

            'status' =>
                $status,

            'label' =>
                match ($status) {
                    'healthy' =>
                        'Normal',

                    'warning' =>
                        ! $exists
                            ? 'Log File Not Found'
                            : 'Large Log File',

                    default =>
                        'Unknown',
                },

            'description' =>
                'Memantau ukuran file log Laravel agar tidak terlalu besar.',

            'meta' => [
                'Log File' =>
                    $exists
                        ? $logPath
                        : 'Not Found',

                'Size' =>
                    $this->formatBytes($size),

                'Updated At' =>
                    $exists
                        ? date(
                            'd M Y H:i:s',
                            File::lastModified($logPath)
                        )
                        : '-',
            ],

            'details' => [
                [
                    'label' =>
                        'laravel.log',

                    'value' =>
                        $exists
                            ? $this->formatBytes($size)
                            : 'Not Found',

                    'status' =>
                        $status,
                ],
            ],
        ];
    }

    /**
     * Cek konfigurasi environment aplikasi.
     *
     * @return array<string, mixed>
     */
    private function environmentHealth(): array
    {
        $appEnv =
            config('app.env');

        $appDebug =
            (bool) config('app.debug');

        $appUrl =
            config('app.url');

        $timezone =
            config('app.timezone');

        $isProduction =
            $appEnv === 'production';

        $status =
            match (true) {
                $isProduction && $appDebug =>
                    'danger',

                ! $isProduction =>
                    'warning',

                default =>
                    'healthy',
            };

        return [
            'key' =>
                'environment',

            'title' =>
                'Environment',

            'icon' =>
                '🌍',

            'status' =>
                $status,

            'label' =>
                match ($status) {
                    'healthy' =>
                        'Production Ready',

                    'warning' =>
                        'Development Mode',

                    'danger' =>
                        'Debug Enabled in Production',

                    default =>
                        'Unknown',
                },

            'description' =>
                'Memeriksa environment Laravel, mode debug, timezone, dan APP_URL.',

            'meta' => [
                'APP_ENV' =>
                    $appEnv,

                'APP_DEBUG' =>
                    $appDebug
                        ? 'true'
                        : 'false',

                'APP_URL' =>
                    $appUrl,

                'Timezone' =>
                    $timezone,
            ],

            'details' => [
                [
                    'label' =>
                        'Environment',

                    'value' =>
                        $appEnv,

                    'status' =>
                        $isProduction
                            ? 'healthy'
                            : 'warning',
                ],
                [
                    'label' =>
                        'Debug Mode',

                    'value' =>
                        $appDebug
                            ? 'Enabled'
                            : 'Disabled',

                    'status' =>
                        $appDebug
                            ? (
                                $isProduction
                                    ? 'danger'
                                    : 'warning'
                            )
                            : 'healthy',
                ],
                [
                    'label' =>
                        'APP_URL',

                    'value' =>
                        $appUrl,

                    'status' =>
                        blank($appUrl)
                            ? 'warning'
                            : 'healthy',
                ],
            ],
        ];
    }

    /**
     * Cek keamanan konfigurasi dasar.
     *
     * @return array<string, mixed>
     */
    private function securityHealth(): array
    {
        $appKey =
            config('app.key');

        $sessionSecure =
            (bool) config('session.secure');

        $sessionSameSite =
            config('session.same_site');

        $appEnv =
            config('app.env');

        $isProduction =
            $appEnv === 'production';

        $details = [
            [
                'label' =>
                    'APP_KEY',

                'value' =>
                    filled($appKey)
                        ? 'Configured'
                        : 'Missing',

                'status' =>
                    filled($appKey)
                        ? 'healthy'
                        : 'danger',
            ],
            [
                'label' =>
                    'Session Secure',

                'value' =>
                    $sessionSecure
                        ? 'Enabled'
                        : 'Disabled',

                'status' =>
                    $isProduction && ! $sessionSecure
                        ? 'warning'
                        : 'healthy',
            ],
            [
                'label' =>
                    'Session SameSite',

                'value' =>
                    $sessionSameSite
                    ?: '-',

                'status' =>
                    filled($sessionSameSite)
                        ? 'healthy'
                        : 'warning',
            ],
        ];

        $danger =
            collect($details)
                ->where('status', 'danger')
                ->count();

        $warning =
            collect($details)
                ->where('status', 'warning')
                ->count();

        return [
            'key' =>
                'security',

            'title' =>
                'Security',

            'icon' =>
                '🛡️',

            'status' =>
                $danger > 0
                    ? 'danger'
                    : (
                        $warning > 0
                            ? 'warning'
                            : 'healthy'
                    ),

            'label' =>
                $danger > 0
                    ? 'Security Issue'
                    : (
                        $warning > 0
                            ? 'Security Warning'
                            : 'Security Ready'
                    ),

            'description' =>
                'Memeriksa konfigurasi keamanan dasar seperti APP_KEY dan session.',

            'meta' => [
                'APP_KEY' =>
                    filled($appKey)
                        ? 'Configured'
                        : 'Missing',

                'Session Driver' =>
                    config('session.driver'),

                'Session Lifetime' =>
                    config('session.lifetime')
                    .' minutes',
            ],

            'details' =>
                $details,
        ];
    }

    /**
     * Informasi server.
     *
     * @return array<string, string>
     */
    private function serverInfo(): array
    {
        return [
            'Laravel Version' =>
                app()->version(),

            'PHP Version' =>
                PHP_VERSION,

            'Server Software' =>
                $_SERVER['SERVER_SOFTWARE']
                ??
                'CLI / Unknown',

            'Operating System' =>
                PHP_OS_FAMILY
                .' / '
                .php_uname('s'),

            'Current Time' =>
                now()
                    ->timezone('Asia/Jakarta')
                    ->translatedFormat('d F Y, H:i:s')
                .' WIB',

            'Memory Limit' =>
                ini_get('memory_limit')
                ?: '-',

            'Upload Max Filesize' =>
                ini_get('upload_max_filesize')
                ?: '-',

            'Post Max Size' =>
                ini_get('post_max_size')
                ?: '-',

            'Max Execution Time' =>
                ini_get('max_execution_time')
                .' seconds',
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