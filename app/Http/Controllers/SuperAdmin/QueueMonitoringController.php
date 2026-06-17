<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class QueueMonitoringController extends Controller
{
    /**
     * Menampilkan halaman Queue Monitoring.
     */
    public function index(): View
    {
        $jobsTableExists =
            Schema::hasTable('jobs');

        $failedJobsTableExists =
            Schema::hasTable('failed_jobs');

        return view(
            'pages.superadmin.queue-monitoring.index',
            [
                'title' =>
                    'Queue Monitoring - IBAYSTORE',

                'summary' =>
                    $this->summary(
                        jobsTableExists:
                            $jobsTableExists,

                        failedJobsTableExists:
                            $failedJobsTableExists,
                    ),

                'pendingJobs' =>
                    $this->pendingJobs(
                        tableExists:
                            $jobsTableExists,
                    ),

                'failedJobs' =>
                    $this->failedJobs(
                        tableExists:
                            $failedJobsTableExists,
                    ),

                'queueStats' =>
                    $this->queueStats(
                        jobsTableExists:
                            $jobsTableExists,

                        failedJobsTableExists:
                            $failedJobsTableExists,
                    ),

                'failedQueueStats' =>
                    $this->failedQueueStats(
                        tableExists:
                            $failedJobsTableExists,
                    ),

                'tableStatus' => [
                    'jobs' =>
                        $jobsTableExists,

                    'failed_jobs' =>
                        $failedJobsTableExists,
                ],

                'serverInfo' =>
                    $this->serverInfo(),
            ]
        );
    }

    /**
     * Ringkasan queue.
     *
     * @return array<string, mixed>
     */
    private function summary(
        bool $jobsTableExists,
        bool $failedJobsTableExists
    ): array {
        $pendingJobs =
            $jobsTableExists
                ? DB::table('jobs')->count()
                : 0;

        $failedJobs =
            $failedJobsTableExists
                ? DB::table('failed_jobs')->count()
                : 0;

        $oldestPendingJob =
            $jobsTableExists
                ? DB::table('jobs')
                    ->orderBy('created_at')
                    ->first()
                : null;

        $latestFailedJob =
            $failedJobsTableExists
                ? DB::table('failed_jobs')
                    ->orderByDesc('failed_at')
                    ->first()
                : null;

        $status =
            match (true) {
                ! $jobsTableExists || ! $failedJobsTableExists =>
                    'warning',

                $failedJobs > 0 =>
                    'danger',

                $pendingJobs > 100 =>
                    'warning',

                default =>
                    'healthy',
            };

        return [
            'status' =>
                $status,

            'label' =>
                match ($status) {
                    'healthy' =>
                        'Queue Normal',

                    'warning' =>
                        'Queue Needs Attention',

                    'danger' =>
                        'Failed Jobs Found',

                    default =>
                        'Unknown',
                },

            'pending_jobs' =>
                $pendingJobs,

            'failed_jobs' =>
                $failedJobs,

            'queue_connection' =>
                config('queue.default'),

            'jobs_table_exists' =>
                $jobsTableExists,

            'failed_jobs_table_exists' =>
                $failedJobsTableExists,

            'oldest_pending_job_at' =>
                $oldestPendingJob
                    ? $this->timestampLabel(
                        $oldestPendingJob->created_at
                    )
                    : '-',

            'latest_failed_job_at' =>
                $latestFailedJob
                    ? $this->dateTimeLabel(
                        $latestFailedJob->failed_at
                    )
                    : '-',

            'checked_at' =>
                now()
                    ->timezone('Asia/Jakarta')
                    ->translatedFormat('d F Y, H:i:s')
                .' WIB',
        ];
    }

    /**
     * Mengambil pending jobs terbaru.
     *
     * @return array<int, array<string, mixed>>
     */
    private function pendingJobs(
        bool $tableExists
    ): array {
        if (! $tableExists) {
            return [];
        }

        return DB::table('jobs')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(
                function ($job): array {
                    $payload =
                        $this->decodePayload(
                            $job->payload
                            ??
                            null
                        );

                    return [
                        'id' =>
                            $job->id,

                        'queue' =>
                            $job->queue
                            ??
                            '-',

                        'job_name' =>
                            $this->jobNameFromPayload(
                                $payload
                            ),

                        'display_name' =>
                            $this->displayNameFromPayload(
                                $payload
                            ),

                        'attempts' =>
                            (int) (
                                $job->attempts
                                ??
                                0
                            ),

                        'reserved_at' =>
                            $this->timestampLabel(
                                $job->reserved_at
                                ??
                                null
                            ),

                        'available_at' =>
                            $this->timestampLabel(
                                $job->available_at
                                ??
                                null
                            ),

                        'created_at' =>
                            $this->timestampLabel(
                                $job->created_at
                                ??
                                null
                            ),

                        'payload_size' =>
                            $this->formatBytes(
                                strlen(
                                    (string) (
                                        $job->payload
                                        ??
                                        ''
                                    )
                                )
                            ),

                        'payload_preview' =>
                            $this->payloadPreview(
                                $payload
                            ),

                        'raw_payload' =>
                            $payload,
                    ];
                }
            )
            ->values()
            ->all();
    }

    /**
     * Mengambil failed jobs terbaru.
     *
     * @return array<int, array<string, mixed>>
     */
    private function failedJobs(
        bool $tableExists
    ): array {
        if (! $tableExists) {
            return [];
        }

        return DB::table('failed_jobs')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(
                function ($failedJob): array {
                    $payload =
                        $this->decodePayload(
                            $failedJob->payload
                            ??
                            null
                        );

                    $exception =
                        (string) (
                            $failedJob->exception
                            ??
                            ''
                        );

                    return [
                        'id' =>
                            $failedJob->id,

                        'uuid' =>
                            $failedJob->uuid
                            ??
                            '-',

                        'connection' =>
                            $failedJob->connection
                            ??
                            '-',

                        'queue' =>
                            $failedJob->queue
                            ??
                            '-',

                        'job_name' =>
                            $this->jobNameFromPayload(
                                $payload
                            ),

                        'display_name' =>
                            $this->displayNameFromPayload(
                                $payload
                            ),

                        'failed_at' =>
                            $this->dateTimeLabel(
                                $failedJob->failed_at
                                ??
                                null
                            ),

                        'exception_title' =>
                            $this->exceptionTitle(
                                $exception
                            ),

                        'exception_preview' =>
                            Str::limit(
                                $exception,
                                300
                            ),

                        'payload_size' =>
                            $this->formatBytes(
                                strlen(
                                    (string) (
                                        $failedJob->payload
                                        ??
                                        ''
                                    )
                                )
                            ),

                        'payload_preview' =>
                            $this->payloadPreview(
                                $payload
                            ),

                        'raw_payload' =>
                            $payload,
                    ];
                }
            )
            ->values()
            ->all();
    }

    /**
     * Statistik pending jobs berdasarkan queue.
     *
     * @return array<int, array<string, mixed>>
     */
    private function queueStats(
        bool $jobsTableExists,
        bool $failedJobsTableExists
    ): array {
        $pendingStats =
            collect();

        if ($jobsTableExists) {
            $pendingStats =
                DB::table('jobs')
                    ->selectRaw('queue, COUNT(*) as total')
                    ->groupBy('queue')
                    ->orderByDesc('total')
                    ->get()
                    ->keyBy('queue');
        }

        $failedStats =
            collect();

        if ($failedJobsTableExists) {
            $failedStats =
                DB::table('failed_jobs')
                    ->selectRaw('queue, COUNT(*) as total')
                    ->groupBy('queue')
                    ->orderByDesc('total')
                    ->get()
                    ->keyBy('queue');
        }

        $queues =
            $pendingStats
                ->keys()
                ->merge(
                    $failedStats->keys()
                )
                ->unique()
                ->values();

        return $queues
            ->map(
                function (string $queue) use (
                    $pendingStats,
                    $failedStats
                ): array {
                    return [
                        'queue' =>
                            $queue,

                        'pending' =>
                            (int) (
                                $pendingStats
                                    ->get($queue)
                                    ->total
                                ??
                                0
                            ),

                        'failed' =>
                            (int) (
                                $failedStats
                                    ->get($queue)
                                    ->total
                                ??
                                0
                            ),
                    ];
                }
            )
            ->sortByDesc('failed')
            ->values()
            ->all();
    }

    /**
     * Statistik failed jobs berdasarkan exception.
     *
     * @return array<int, array<string, mixed>>
     */
    private function failedQueueStats(
        bool $tableExists
    ): array {
        if (! $tableExists) {
            return [];
        }

        return DB::table('failed_jobs')
            ->orderByDesc('id')
            ->limit(200)
            ->get()
            ->map(
                function ($failedJob): array {
                    return [
                        'queue' =>
                            $failedJob->queue
                            ??
                            '-',

                        'exception' =>
                            $this->exceptionTitle(
                                (string) (
                                    $failedJob->exception
                                    ??
                                    ''
                                )
                            ),
                    ];
                }
            )
            ->groupBy('exception')
            ->map(
                function ($items, string $exception): array {
                    return [
                        'exception' =>
                            $exception,

                        'total' =>
                            $items->count(),

                        'queues' =>
                            $items
                                ->pluck('queue')
                                ->unique()
                                ->values()
                                ->implode(', '),
                    ];
                }
            )
            ->sortByDesc('total')
            ->values()
            ->take(10)
            ->all();
    }

    /**
     * Informasi queue server.
     *
     * @return array<string, string>
     */
    private function serverInfo(): array
    {
        return [
            'Queue Connection' =>
                (string) config('queue.default'),

            'Failed Driver' =>
                (string) config('queue.failed.driver'),

            'Failed Table' =>
                (string) config('queue.failed.table'),

            'PHP Version' =>
                PHP_VERSION,

            'Laravel Version' =>
                app()->version(),

            'Current Time' =>
                now()
                    ->timezone('Asia/Jakarta')
                    ->translatedFormat('d F Y, H:i:s')
                .' WIB',
        ];
    }

    /**
     * Decode payload job.
     *
     * @return array<string, mixed>
     */
    private function decodePayload(
        mixed $payload
    ): array {
        if (
            ! is_string($payload)
            ||
            trim($payload) === ''
        ) {
            return [];
        }

        try {
            $decoded =
                json_decode(
                    $payload,
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );

            return is_array($decoded)
                ? $decoded
                : [];
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Ambil nama class job dari payload.
     *
     * @param array<string, mixed> $payload
     */
    private function jobNameFromPayload(
        array $payload
    ): string {
        $job =
            data_get(
                $payload,
                'job'
            );

        if (
            is_string($job)
            &&
            $job !== ''
        ) {
            return $job;
        }

        $commandName =
            data_get(
                $payload,
                'data.commandName'
            );

        if (
            is_string($commandName)
            &&
            $commandName !== ''
        ) {
            return $commandName;
        }

        return '-';
    }

    /**
     * Ambil display name job.
     *
     * @param array<string, mixed> $payload
     */
    private function displayNameFromPayload(
        array $payload
    ): string {
        $displayName =
            data_get(
                $payload,
                'displayName'
            );

        if (
            is_string($displayName)
            &&
            $displayName !== ''
        ) {
            return class_basename(
                $displayName
            );
        }

        $jobName =
            $this->jobNameFromPayload(
                $payload
            );

        return $jobName !== '-'
            ? class_basename($jobName)
            : '-';
    }

    /**
     * Preview payload yang aman dibaca.
     *
     * @param array<string, mixed> $payload
     */
    private function payloadPreview(
        array $payload
    ): string {
        if ($payload === []) {
            return '-';
        }

        $preview = [
            'uuid' =>
                data_get(
                    $payload,
                    'uuid'
                ),

            'displayName' =>
                data_get(
                    $payload,
                    'displayName'
                ),

            'job' =>
                data_get(
                    $payload,
                    'job'
                ),

            'maxTries' =>
                data_get(
                    $payload,
                    'maxTries'
                ),

            'timeout' =>
                data_get(
                    $payload,
                    'timeout'
                ),
        ];

        $preview =
            collect($preview)
                ->filter(
                    fn ($value): bool =>
                        $value !== null
                        &&
                        $value !== ''
                )
                ->all();

        if ($preview === []) {
            return Str::limit(
                json_encode(
                    $payload,
                    JSON_UNESCAPED_SLASHES
                    |
                    JSON_UNESCAPED_UNICODE
                )
                ?: '-',
                300
            );
        }

        return Str::limit(
            json_encode(
                $preview,
                JSON_UNESCAPED_SLASHES
                |
                JSON_UNESCAPED_UNICODE
            )
            ?: '-',
            300
        );
    }

    /**
     * Ambil judul exception pertama.
     */
    private function exceptionTitle(
        string $exception
    ): string {
        $exception =
            trim(
                $exception
            );

        if ($exception === '') {
            return '-';
        }

        $firstLine =
            Str::before(
                $exception,
                PHP_EOL
            );

        return Str::limit(
            $firstLine,
            180
        );
    }

    /**
     * Format unix timestamp Laravel queue.
     */
    private function timestampLabel(
        mixed $timestamp
    ): string {
        if (
            $timestamp === null
            ||
            $timestamp === ''
        ) {
            return '-';
        }

        if (
            ! is_numeric($timestamp)
        ) {
            return '-';
        }

        return Carbon::createFromTimestamp(
            (int) $timestamp
        )
            ->timezone('Asia/Jakarta')
            ->translatedFormat('d F Y, H:i:s')
            .' WIB';
    }

    /**
     * Format datetime database.
     */
    private function dateTimeLabel(
        mixed $value
    ): string {
        if (
            $value === null
            ||
            $value === ''
        ) {
            return '-';
        }

        try {
            return Carbon::parse($value)
                ->timezone('Asia/Jakarta')
                ->translatedFormat('d F Y, H:i:s')
                .' WIB';
        } catch (Throwable) {
            return '-';
        }
    }

    /**
     * Format ukuran byte.
     */
    private function formatBytes(
        int|float $bytes
    ): string {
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

        return number_format(
            $bytes / 1024 / 1024,
            2,
            ',',
            '.'
        )
        .' MB';
    }
}