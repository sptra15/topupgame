@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE SYSTEM HEALTH DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data berikut masih dummy.
    | Pada tahap backend, data dapat berasal dari service monitoring,
    | cache, queue, failed_jobs, storage, log Laravel, dan database.
    |
    */

    $services = [
        [
            'id' => 'application',
            'name' => 'Laravel Application',
            'category' => 'Core Application',
            'description' => 'Menjalankan frontend, dashboard, API internal, dan proses bisnis utama.',
            'icon' => '🚀',
            'status' => 'healthy',
            'statusLabel' => 'Healthy',
            'responseTime' => '42 ms',
            'lastCheckedAt' => '28 Mei 2026, 16:10 WIB',
            'details' => [
                'Laravel Version' => '12.x',
                'PHP Version' => '8.3.x',
                'Environment' => 'local',
                'Debug Mode' => 'Enabled',
            ],
        ],
        [
            'id' => 'database',
            'name' => 'PostgreSQL Database',
            'category' => 'Database Connection',
            'description' => 'Menyimpan transaksi, pengguna, produk, pembayaran, pengaturan, dan logs.',
            'icon' => '🗄️',
            'status' => 'healthy',
            'statusLabel' => 'Healthy',
            'responseTime' => '18 ms',
            'lastCheckedAt' => '28 Mei 2026, 16:10 WIB',
            'details' => [
                'Database Engine' => 'PostgreSQL',
                'Connection' => 'pgsql',
                'Database Size' => '486 MB',
                'Active Connections' => '7',
            ],
        ],
        [
            'id' => 'queue',
            'name' => 'Queue Worker',
            'category' => 'Background Processing',
            'description' => 'Memproses sinkronisasi produk, transaksi, email, dan retry otomatis.',
            'icon' => '⚙️',
            'status' => 'warning',
            'statusLabel' => 'Needs Review',
            'responseTime' => '286 ms',
            'lastCheckedAt' => '28 Mei 2026, 16:09 WIB',
            'details' => [
                'Queue Connection' => 'database',
                'Pending Jobs' => '18',
                'Processing Jobs' => '4',
                'Failed Jobs' => '6',
            ],
        ],
        [
            'id' => 'scheduler',
            'name' => 'Laravel Scheduler',
            'category' => 'Scheduled Tasks',
            'description' => 'Menjalankan pengecekan transaksi, backup, cache cleanup, dan sinkronisasi.',
            'icon' => '🗓️',
            'status' => 'healthy',
            'statusLabel' => 'Healthy',
            'responseTime' => '64 ms',
            'lastCheckedAt' => '28 Mei 2026, 16:09 WIB',
            'details' => [
                'Scheduler Status' => 'Running',
                'Last Run' => '28 Mei 2026, 16:09 WIB',
                'Next Run' => '28 Mei 2026, 16:10 WIB',
                'Scheduled Tasks' => '8',
            ],
        ],
        [
            'id' => 'cache',
            'name' => 'Application Cache',
            'category' => 'Cache Driver',
            'description' => 'Menyimpan cache aplikasi untuk mempercepat proses request.',
            'icon' => '⚡',
            'status' => 'healthy',
            'statusLabel' => 'Healthy',
            'responseTime' => '12 ms',
            'lastCheckedAt' => '28 Mei 2026, 16:10 WIB',
            'details' => [
                'Cache Driver' => 'database',
                'Cache Size' => '42 MB',
                'Cached Items' => '1.284',
                'Hit Rate' => '94,8%',
            ],
        ],
        [
            'id' => 'storage',
            'name' => 'Local Storage',
            'category' => 'File Storage',
            'description' => 'Menyimpan media, backup, temporary files, dan logs aplikasi.',
            'icon' => '💾',
            'status' => 'healthy',
            'statusLabel' => 'Healthy',
            'responseTime' => '24 ms',
            'lastCheckedAt' => '28 Mei 2026, 16:10 WIB',
            'details' => [
                'Storage Driver' => 'local',
                'Storage Used' => '3,8 GB',
                'Storage Limit' => '10 GB',
                'Storage Usage' => '38%',
            ],
        ],
    ];

    $failedJobs = [
        [
            'id' => 1,
            'uuid' => 'JOB-2026-0001',
            'queue' => 'transactions',
            'job' => 'CheckDigiflazzTransactionStatus',
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'attempts' => 3,
            'failedAt' => '28 Mei 2026, 15:42 WIB',
            'exception' => 'Digiflazz API timeout after 30 seconds.',
            'payload' => 'transaction_id=TRX202605280001',
        ],
        [
            'id' => 2,
            'uuid' => 'JOB-2026-0002',
            'queue' => 'mail',
            'job' => 'SendTransactionSuccessEmail',
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'attempts' => 2,
            'failedAt' => '28 Mei 2026, 15:38 WIB',
            'exception' => 'SMTP connection timeout.',
            'payload' => 'recipient=customer@example.com',
        ],
        [
            'id' => 3,
            'uuid' => 'JOB-2026-0003',
            'queue' => 'products',
            'job' => 'SyncDigiflazzProducts',
            'status' => 'retrying',
            'statusLabel' => 'Retrying',
            'attempts' => 1,
            'failedAt' => '28 Mei 2026, 15:20 WIB',
            'exception' => 'Provider temporarily unavailable.',
            'payload' => 'provider=digiflazz',
        ],
        [
            'id' => 4,
            'uuid' => 'JOB-2026-0004',
            'queue' => 'backup',
            'job' => 'RunScheduledBackup',
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'attempts' => 3,
            'failedAt' => '28 Mei 2026, 14:52 WIB',
            'exception' => 'Insufficient temporary storage.',
            'payload' => 'backup_type=full',
        ],
    ];

    $errorLogs = [
        [
            'id' => 1,
            'logId' => 'LOG-2026-0001',
            'level' => 'error',
            'levelLabel' => 'Error',
            'title' => 'Digiflazz API Timeout',
            'message' => 'Provider tidak merespons dalam waktu 30 detik saat pengecekan status transaksi.',
            'context' => 'transaction_id=TRX202605280001',
            'file' => 'app/Services/DigiflazzService.php',
            'line' => 148,
            'createdAt' => '28 Mei 2026, 15:42 WIB',
            'stackTrace' => [
                '#0 app/Services/DigiflazzService.php(148): timeout()',
                '#1 app/Jobs/CheckTransactionStatus.php(62): checkStatus()',
                '#2 vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(126): handle()',
            ],
        ],
        [
            'id' => 2,
            'logId' => 'LOG-2026-0002',
            'level' => 'warning',
            'levelLabel' => 'Warning',
            'title' => 'SMTP Retry Scheduled',
            'message' => 'Pengiriman email gagal pada percobaan kedua dan akan dijadwalkan ulang.',
            'context' => 'recipient=customer@example.com',
            'file' => 'app/Jobs/SendTransactionEmail.php',
            'line' => 74,
            'createdAt' => '28 Mei 2026, 15:38 WIB',
            'stackTrace' => [
                '#0 app/Jobs/SendTransactionEmail.php(74): Mail::send()',
                '#1 vendor/laravel/framework/src/Illuminate/Queue/CallQueuedHandler.php(126): handle()',
            ],
        ],
        [
            'id' => 3,
            'logId' => 'LOG-2026-0003',
            'level' => 'info',
            'levelLabel' => 'Info',
            'title' => 'Product Synchronization Completed',
            'message' => 'Sinkronisasi produk Digiflazz selesai dilakukan.',
            'context' => 'products_synced=428',
            'file' => 'app/Jobs/SyncDigiflazzProducts.php',
            'line' => 91,
            'createdAt' => '28 Mei 2026, 15:00 WIB',
            'stackTrace' => [
                '#0 app/Jobs/SyncDigiflazzProducts.php(91): Log::info()',
            ],
        ],
        [
            'id' => 4,
            'logId' => 'LOG-2026-0004',
            'level' => 'critical',
            'levelLabel' => 'Critical',
            'title' => 'Backup Failed',
            'message' => 'Full backup gagal karena kapasitas temporary storage tidak mencukupi.',
            'context' => 'backup_type=full',
            'file' => 'app/Services/BackupService.php',
            'line' => 116,
            'createdAt' => '28 Mei 2026, 14:52 WIB',
            'stackTrace' => [
                '#0 app/Services/BackupService.php(116): createArchive()',
                '#1 app/Jobs/RunScheduledBackup.php(48): run()',
            ],
        ],
    ];
@endphp

<section
    x-data="systemHealthManager(
        @js($services),
        @js($failedJobs),
        @js($errorLogs)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                System Monitoring
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                System Health Monitoring
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau kesehatan aplikasi, database, queue worker, scheduler, storage, failed jobs, dan error logs.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="runHealthCheck()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Refresh Monitoring

            </button>

            <button
                type="button"
                @click="exportMonitoringReport()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Report

            </button>

        </div>

    </div>

    {{-- =========================================================
        OVERVIEW HERO
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Core Services Operational
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Pantau Sistem

                    <span class="gradient-text block">
                        Sebelum Terjadi Gangguan
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Monitoring membantu mendeteksi masalah pada API, queue, database, storage, dan aplikasi sebelum berdampak kepada pelanggan.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[420px]">

                @foreach([
                    [
                        'title' => 'System Status',
                        'value' => 'Healthy',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Uptime',
                        'value' => '99,98%',
                        'icon' => '📈',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Failed Jobs',
                        'value' => '6',
                        'icon' => '❌',
                        'class' => 'text-red-400',
                    ],
                    [
                        'title' => 'Response Time',
                        'value' => '42 ms',
                        'icon' => '⚡',
                        'class' => 'text-yellow-400',
                    ],
                ] as $overview)

                    <article class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:p-5">

                        <div class="text-xl sm:text-2xl">
                            {{ $overview['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $overview['title'] }}
                        </p>

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $overview['class'] }}">
                            {{ $overview['value'] }}
                        </h3>

                    </article>

                @endforeach

            </div>

        </div>

    </article>

    {{-- =========================================================
        NAVIGATION TABS
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-3 sm:p-4">

        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

            <template
                x-for="tab in tabs"
                :key="tab.id">

                <button
                    type="button"
                    @click="activeTab = tab.id"
                    :class="activeTab === tab.id
                        ? 'bg-violet-600 text-white'
                        : 'bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white'"
                    class="rounded-2xl px-3 py-3 text-xs font-bold transition sm:px-4 sm:py-3.5 sm:text-sm">

                    <span x-text="tab.icon"></span>

                    <span
                        x-text="tab.label"
                        class="ml-1">
                    </span>

                </button>

            </template>

        </div>

    </article>

    {{-- =========================================================
        TAB 1 — SERVICE STATUS
    ========================================================== --}}
    <div
        x-show="activeTab === 'services'"
        x-transition.opacity.duration.200ms
        class="space-y-6">

        {{-- Runtime Overview --}}
        <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

            @foreach([
                [
                    'title' => 'Laravel Version',
                    'value' => '12.x',
                    'icon' => '🚀',
                    'iconClass' => 'bg-violet-500/20',
                    'valueClass' => 'text-violet-400',
                ],
                [
                    'title' => 'PHP Version',
                    'value' => '8.3.x',
                    'icon' => '🐘',
                    'iconClass' => 'bg-cyan-500/20',
                    'valueClass' => 'text-cyan-400',
                ],
                [
                    'title' => 'Environment',
                    'value' => 'Local',
                    'icon' => '🧩',
                    'iconClass' => 'bg-green-500/20',
                    'valueClass' => 'text-green-400',
                ],
                [
                    'title' => 'Database Size',
                    'value' => '486 MB',
                    'icon' => '🗄️',
                    'iconClass' => 'bg-yellow-500/20',
                    'valueClass' => 'text-yellow-400',
                ],
                [
                    'title' => 'Storage Used',
                    'value' => '3,8 GB',
                    'icon' => '💾',
                    'iconClass' => 'bg-red-500/20',
                    'valueClass' => 'text-red-400',
                ],
            ] as $stat)

                <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['iconClass'] }}">
                        {{ $stat['icon'] }}
                    </div>

                    <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                        {{ $stat['title'] }}
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl {{ $stat['valueClass'] }}">
                        {{ $stat['value'] }}
                    </h2>

                </article>

            @endforeach

        </div>

        {{-- Service Cards --}}
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

            <template
                x-for="service in services"
                :key="service.id">

                <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                    <div class="flex flex-col gap-5">

                        <div class="flex items-start justify-between gap-4">

                            <div
                                :class="serviceIconClass(service.status)"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                                <span x-text="service.icon"></span>

                            </div>

                            <span
                                x-text="service.statusLabel"
                                :class="serviceStatusClass(service.status)"
                                class="rounded-full border px-3 py-1 text-[10px] font-black">
                            </span>

                        </div>

                        <div>

                            <h2
                                x-text="service.name"
                                class="text-lg font-black">
                            </h2>

                            <p
                                x-text="service.category"
                                class="mt-1 text-xs font-bold text-violet-400">
                            </p>

                            <p
                                x-text="service.description"
                                class="mt-3 text-sm leading-relaxed text-gray-400">
                            </p>

                        </div>

                        <div class="grid grid-cols-2 gap-3">

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Response Time
                                </p>

                                <p
                                    x-text="service.responseTime"
                                    class="mt-1 text-xs font-black text-cyan-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Last Checked
                                </p>

                                <p
                                    x-text="service.lastCheckedAt"
                                    class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                </p>

                            </article>

                        </div>

                        <div class="grid grid-cols-1 gap-2 min-[420px]:grid-cols-2">

                            <button
                                type="button"
                                @click="openServiceDetail(service)"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                View Details

                            </button>

                            <button
                                type="button"
                                @click="checkSingleService(service)"
                                class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Refresh Status

                            </button>

                        </div>

                    </div>

                </article>

            </template>

        </div>

    </div>

    {{-- =========================================================
        TAB 2 — FAILED JOBS
    ========================================================== --}}
    <article
        x-show="activeTab === 'jobs'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-red-400">
                    Queue Monitoring
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Failed Jobs
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                    Pantau queue yang gagal diproses dan jalankan retry apabila diperlukan.
                </p>

            </div>

            <button
                type="button"
                @click="clearFailedJobs()"
                class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20">

                🗑️ Clear Failed Jobs

            </button>

        </div>

        <div class="mt-6 space-y-4">

            <template
                x-for="job in failedJobs"
                :key="job.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10 sm:p-5">

                    <div class="flex flex-col gap-5">

                        <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="job.job"
                                        class="wrap-break-word font-black">
                                    </h3>

                                    <span
                                        x-text="job.statusLabel"
                                        :class="jobStatusClass(job.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <button
                                    type="button"
                                    @click="copyText(job.uuid, 'Job ID')"
                                    class="mt-2 text-left text-xs font-black text-violet-400 transition hover:text-violet-300">

                                    <span x-text="job.uuid"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                                <p
                                    x-text="job.exception"
                                    class="mt-3 text-sm leading-relaxed text-gray-400">
                                </p>

                            </div>

                            <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-3">

                                <button
                                    type="button"
                                    @click="retryJob(job)"
                                    class="rounded-xl border border-green-500/20 bg-green-500/10 px-4 py-3 text-xs font-bold text-green-300 transition hover:bg-green-500/20">

                                    Retry

                                </button>

                                <button
                                    type="button"
                                    @click="openJobDetail(job)"
                                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                    Detail

                                </button>

                                <button
                                    type="button"
                                    @click="deleteJob(job)"
                                    class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                    Delete

                                </button>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Queue
                                </p>

                                <p
                                    x-text="job.queue"
                                    class="mt-1 truncate text-xs font-black text-cyan-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Attempts
                                </p>

                                <p
                                    x-text="job.attempts"
                                    class="mt-1 text-xs font-black text-yellow-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3 sm:col-span-2">

                                <p class="text-[10px] text-gray-500">
                                    Failed At
                                </p>

                                <p
                                    x-text="job.failedAt"
                                    class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                </p>

                            </article>

                        </div>

                    </div>

                </article>

            </template>

            <div
                x-show="failedJobs.length === 0"
                x-cloak
                class="rounded-4xl border border-white/10 bg-white/5 p-6 text-center sm:p-10">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-green-500/20 text-3xl">
                    ✅
                </div>

                <h3 class="mt-5 text-xl font-black">
                    Tidak Ada Failed Jobs
                </h3>

                <p class="mt-3 text-sm leading-relaxed text-gray-400">
                    Seluruh queue berhasil diproses.
                </p>

            </div>

        </div>

    </article>

    {{-- =========================================================
        TAB 3 — ERROR LOGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'logs'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                    Application Logs
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Error Logs Preview
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                    Cari log aplikasi berdasarkan judul, pesan, context, level, atau lokasi file.
                </p>

            </div>

            <button
                type="button"
                @click="clearLogs()"
                class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20">

                🧹 Clear Logs Preview

            </button>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_auto]">

            <div>

                <label
                    for="log_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Log

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="log_search"
                        name="log_search"
                        x-model="logSearch"
                        type="text"
                        placeholder="Log ID, title, message, context, atau file..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label
                    for="log_level"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Log Level

                </label>

                <div class="relative mt-2">

                    <select
                        id="log_level"
                        name="log_level"
                        x-model="logLevel"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Level
                        </option>

                        <option value="critical">
                            Critical
                        </option>

                        <option value="error">
                            Error
                        </option>

                        <option value="warning">
                            Warning
                        </option>

                        <option value="info">
                            Info
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetLogFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

        <div class="mt-6 space-y-3">

            <template
                x-for="log in errorLogs"
                :key="log.id">

                <article
                    x-show="matchesLog(log)"
                    x-transition.opacity.duration.200ms
                    class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="logIconClass(log.level)"
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-lg">

                                <span x-text="logIcon(log.level)"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="log.title"
                                        class="font-black">
                                    </h3>

                                    <span
                                        x-text="log.levelLabel"
                                        :class="logLevelClass(log.level)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <p
                                    x-text="log.message"
                                    class="mt-2 text-sm leading-relaxed text-gray-400">
                                </p>

                                <button
                                    type="button"
                                    @click="copyText(log.logId, 'Log ID')"
                                    class="mt-2 text-left text-xs font-black text-violet-400 transition hover:text-violet-300">

                                    <span x-text="log.logId"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:min-w-[520px]">

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    File
                                </p>

                                <p
                                    x-text="log.file"
                                    class="mt-1 truncate text-xs font-black text-cyan-400">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Line
                                </p>

                                <p
                                    x-text="log.line"
                                    class="mt-1 text-xs font-black text-yellow-400">
                                </p>

                            </article>

                            <article class="col-span-2 min-w-0 rounded-2xl bg-white/5 p-3 sm:col-span-1">

                                <p class="text-[10px] text-gray-500">
                                    Created At
                                </p>

                                <p
                                    x-text="log.createdAt"
                                    class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                </p>

                            </article>

                        </div>

                    </div>

                    <button
                        type="button"
                        @click="openLogDetail(log)"
                        class="mt-4 w-full rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                        View Log Detail

                    </button>

                </article>

            </template>

        </div>

        <div
            x-show="visibleLogCount() === 0"
            x-cloak
            class="mt-6 rounded-4xl border border-white/10 bg-white/5 p-6 text-center sm:p-10">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                🔍
            </div>

            <h3 class="mt-5 text-xl font-black">
                Log Tidak Ditemukan
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-400">
                Gunakan kata kunci lain atau reset filter.
            </p>

        </div>

    </article>

    {{-- =========================================================
        TAB 4 — STORAGE & PERFORMANCE
    ========================================================== --}}
    <article
        x-show="activeTab === 'performance'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                Runtime Performance
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Storage & Performance
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Pantau kapasitas storage, cache, database, dan performa aplikasi.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Storage --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-end min-[440px]:justify-between">

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-widest text-yellow-300">
                            Local Storage
                        </p>

                        <h3 class="mt-2 text-2xl font-black">
                            3,8 GB / 10 GB
                        </h3>

                    </div>

                    <p class="text-sm font-black text-yellow-300">
                        38% Used
                    </p>

                </div>

                <div class="mt-5 h-3 overflow-hidden rounded-full bg-white/10">

                    <div
                        class="h-full rounded-full bg-yellow-500"
                        style="width: 38%;">
                    </div>

                </div>

                <div class="mt-6 space-y-3">

                    @foreach([
                        [
                            'label' => 'Backup Files',
                            'value' => '2,4 GB',
                            'class' => 'text-violet-300',
                        ],
                        [
                            'label' => 'Uploaded Media',
                            'value' => '812 MB',
                            'class' => 'text-cyan-300',
                        ],
                        [
                            'label' => 'Application Logs',
                            'value' => '386 MB',
                            'class' => 'text-yellow-300',
                        ],
                        [
                            'label' => 'Cache Files',
                            'value' => '202 MB',
                            'class' => 'text-green-300',
                        ],
                    ] as $storage)

                        <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <span class="text-sm text-gray-400">
                                {{ $storage['label'] }}
                            </span>

                            <span class="text-sm font-black {{ $storage['class'] }}">
                                {{ $storage['value'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </article>

            {{-- Performance --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Performance Snapshot
                </h3>

                <div class="mt-5 grid grid-cols-2 gap-3">

                    @foreach([
                        [
                            'label' => 'Average Response',
                            'value' => '42 ms',
                            'icon' => '⚡',
                            'class' => 'text-green-300',
                        ],
                        [
                            'label' => 'Database Query',
                            'value' => '18 ms',
                            'icon' => '🗄️',
                            'class' => 'text-cyan-300',
                        ],
                        [
                            'label' => 'Cache Hit Rate',
                            'value' => '94,8%',
                            'icon' => '📈',
                            'class' => 'text-violet-300',
                        ],
                        [
                            'label' => 'Queue Delay',
                            'value' => '286 ms',
                            'icon' => '⚙️',
                            'class' => 'text-yellow-300',
                        ],
                    ] as $performance)

                        <article class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <div class="text-xl">
                                {{ $performance['icon'] }}
                            </div>

                            <p class="mt-3 text-xs text-gray-500">
                                {{ $performance['label'] }}
                            </p>

                            <h4 class="mt-1 text-lg font-black {{ $performance['class'] }}">
                                {{ $performance['value'] }}
                            </h4>

                        </article>

                    @endforeach

                </div>

                <article class="mt-5 rounded-3xl border border-green-500/20 bg-green-500/10 p-4">

                    <h4 class="font-black text-green-300">
                        Performance Status
                    </h4>

                    <p class="mt-3 text-sm leading-relaxed text-gray-300">
                        Performa aplikasi masih berada dalam kondisi baik. Queue worker perlu dipantau karena memiliki beberapa failed jobs.
                    </p>

                </article>

            </article>

        </div>

    </article>

    {{-- =========================================================
        SERVICE DETAIL MODAL
    ========================================================== --}}
    <div
        id="serviceDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Service Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Service Detail
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('serviceDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedService">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex items-start gap-4">

                            <div
                                :class="serviceIconClass(selectedService.status)"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                                <span x-text="selectedService.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <h3
                                    x-text="selectedService.name"
                                    class="text-lg font-black">
                                </h3>

                                <p
                                    x-text="selectedService.category"
                                    class="mt-1 text-xs font-bold text-violet-300">
                                </p>

                                <p
                                    x-text="selectedService.description"
                                    class="mt-3 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2">

                        <template
                            x-for="item in Object.entries(selectedService.details)"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h4
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h4>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                        <p class="text-sm text-gray-300">

                            Last checked:

                            <span
                                x-text="selectedService.lastCheckedAt"
                                class="font-black text-cyan-300">
                            </span>

                        </p>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('serviceDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="checkSingleService(selectedService)"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Refresh Status

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        JOB DETAIL MODAL
    ========================================================== --}}
    <div
        id="jobDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-red-400">
                        Queue Failure Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Failed Job Detail
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('jobDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedJob">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-5">

                        <h3
                            x-text="selectedJob.job"
                            class="wrap-break-word text-lg font-black">
                        </h3>

                        <p
                            x-text="selectedJob.uuid"
                            class="mt-2 text-xs font-black text-red-300">
                        </p>

                    </article>

                    <div class="grid grid-cols-2 gap-3">

                        <template
                            x-for="item in [
                                ['Queue', selectedJob.queue],
                                ['Attempts', selectedJob.attempts],
                                ['Status', selectedJob.statusLabel],
                                ['Failed At', selectedJob.failedAt]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h4
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h4>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                        <h3 class="font-black text-yellow-300">
                            Exception
                        </h3>

                        <p
                            x-text="selectedJob.exception"
                            class="mt-3 text-sm leading-7 text-gray-300">
                        </p>

                    </article>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            Payload Preview
                        </h3>

                        <p
                            x-text="selectedJob.payload"
                            class="mt-3 wrap-break-word font-mono text-xs leading-7 text-gray-300">
                        </p>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('jobDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        retryJob(selectedJob);
                        closeModal('jobDetailModal');
                    "
                    class="rounded-2xl bg-green-600 px-5 py-3.5 text-sm font-bold transition hover:bg-green-700">

                    Retry Job

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        LOG DETAIL MODAL
    ========================================================== --}}
    <div
        id="logDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-yellow-400">
                        Application Log Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Error Log Detail
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('logDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedLog">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article
                        :class="logPanelClass(selectedLog.level)"
                        class="rounded-3xl border p-5">

                        <div class="flex flex-wrap items-center gap-2">

                            <h3
                                x-text="selectedLog.title"
                                class="text-lg font-black">
                            </h3>

                            <span
                                x-text="selectedLog.levelLabel"
                                :class="logLevelClass(selectedLog.level)"
                                class="rounded-full border px-3 py-1 text-[10px] font-black">
                            </span>

                        </div>

                        <p
                            x-text="selectedLog.message"
                            class="mt-3 text-sm leading-7 text-gray-300">
                        </p>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2">

                        <template
                            x-for="item in [
                                ['Log ID', selectedLog.logId],
                                ['File', selectedLog.file],
                                ['Line', selectedLog.line],
                                ['Created At', selectedLog.createdAt]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h4
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h4>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            Context
                        </h3>

                        <p
                            x-text="selectedLog.context"
                            class="mt-3 wrap-break-word font-mono text-xs leading-7 text-gray-300">
                        </p>

                    </article>

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Stack Trace Preview
                        </h3>

                        <div class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4">

                            <template
                                x-for="trace in selectedLog.stackTrace"
                                :key="trace">

                                <p
                                    x-text="trace"
                                    class="wrap-break-word font-mono text-xs leading-7 text-gray-300">
                                </p>

                            </template>

                        </div>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('logDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="copyText(selectedLog.logId, 'Log ID')"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Copy Log ID

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function systemHealthManager(
        initialServices,
        initialFailedJobs,
        initialErrorLogs
    )
    {
        return {
            activeTab:
                'services',

            tabs: [
                {
                    id: 'services',
                    icon: '🩺',
                    label: 'Services',
                },
                {
                    id: 'jobs',
                    icon: '⚙️',
                    label: 'Failed Jobs',
                },
                {
                    id: 'logs',
                    icon: '🧾',
                    label: 'Error Logs',
                },
                {
                    id: 'performance',
                    icon: '📈',
                    label: 'Performance',
                },
            ],

            services:
                structuredClone(initialServices),

            failedJobs:
                structuredClone(initialFailedJobs),

            errorLogs:
                structuredClone(initialErrorLogs),

            selectedService:
                null,

            selectedJob:
                null,

            selectedLog:
                null,

            logSearch:
                '',

            logLevel:
                'all',

            serviceStatusClass(status)
            {
                const classes = {
                    healthy:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    warning:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    down:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            serviceIconClass(status)
            {
                const classes = {
                    healthy:
                        'bg-green-500/20 text-green-300',
                    warning:
                        'bg-yellow-500/20 text-yellow-300',
                    down:
                        'bg-red-500/20 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            jobStatusClass(status)
            {
                const classes = {
                    failed:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    retrying:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    success:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                };

                return classes[status] ?? classes.failed;
            },

            logLevelClass(level)
            {
                const classes = {
                    critical:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    error:
                        'border-orange-500/20 bg-orange-500/10 text-orange-300',
                    warning:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    info:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                };

                return classes[level] ?? classes.info;
            },

            logIconClass(level)
            {
                const classes = {
                    critical:
                        'bg-red-500/20 text-red-300',
                    error:
                        'bg-orange-500/20 text-orange-300',
                    warning:
                        'bg-yellow-500/20 text-yellow-300',
                    info:
                        'bg-cyan-500/20 text-cyan-300',
                };

                return classes[level] ?? classes.info;
            },

            logPanelClass(level)
            {
                const classes = {
                    critical:
                        'border-red-500/20 bg-red-500/10',
                    error:
                        'border-orange-500/20 bg-orange-500/10',
                    warning:
                        'border-yellow-500/20 bg-yellow-500/10',
                    info:
                        'border-cyan-500/20 bg-cyan-500/10',
                };

                return classes[level] ?? classes.info;
            },

            logIcon(level)
            {
                const icons = {
                    critical:
                        '🚨',
                    error:
                        '❌',
                    warning:
                        '⚠️',
                    info:
                        'ℹ️',
                };

                return icons[level] ?? '🧾';
            },

            runHealthCheck()
            {
                this.services.forEach((service) => {
                    service.lastCheckedAt =
                        'Baru saja';
                });

                showToast(
                    'success',
                    'System health monitoring berhasil diperbarui sebagai preview UI.'
                );
            },

            checkSingleService(service)
            {
                if (!service)
                {
                    return;
                }

                service.lastCheckedAt =
                    'Baru saja';

                showToast(
                    'success',
                    `${service.name} berhasil diperiksa sebagai preview UI.`
                );
            },

            openServiceDetail(service)
            {
                this.selectedService =
                    service;

                openModal('serviceDetailModal');
            },

            openJobDetail(job)
            {
                this.selectedJob =
                    job;

                openModal('jobDetailModal');
            },

            retryJob(job)
            {
                if (!job)
                {
                    return;
                }

                job.status =
                    'retrying';

                job.statusLabel =
                    'Retrying';

                job.attempts =
                    Number(job.attempts) + 1;

                showToast(
                    'success',
                    `${job.uuid} dijadwalkan ulang sebagai preview UI.`
                );

                setTimeout(() => {
                    this.failedJobs =
                        this.failedJobs.filter((item) => {
                            return item.id !== job.id;
                        });

                    showToast(
                        'success',
                        `${job.uuid} berhasil diproses sebagai preview UI.`
                    );
                }, 1400);
            },

            deleteJob(job)
            {
                if (!job)
                {
                    return;
                }

                const uuid =
                    job.uuid;

                this.failedJobs =
                    this.failedJobs.filter((item) => {
                        return item.id !== job.id;
                    });

                showToast(
                    'success',
                    `${uuid} berhasil dihapus sebagai preview UI.`
                );
            },

            clearFailedJobs()
            {
                if (
                    this.failedJobs.length === 0
                )
                {
                    showToast(
                        'info',
                        'Tidak ada failed jobs untuk dibersihkan.'
                    );

                    return;
                }

                this.failedJobs =
                    [];

                showToast(
                    'success',
                    'Seluruh failed jobs berhasil dibersihkan sebagai preview UI.'
                );
            },

            matchesLog(log)
            {
                const keyword =
                    this.logSearch
                        .trim()
                        .toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    log.logId
                        .toLowerCase()
                        .includes(keyword) ||
                    log.title
                        .toLowerCase()
                        .includes(keyword) ||
                    log.message
                        .toLowerCase()
                        .includes(keyword) ||
                    log.context
                        .toLowerCase()
                        .includes(keyword) ||
                    log.file
                        .toLowerCase()
                        .includes(keyword);

                const matchesLevel =
                    this.logLevel === 'all' ||
                    log.level === this.logLevel;

                return (
                    matchesSearch &&
                    matchesLevel
                );
            },

            visibleLogCount()
            {
                return this.errorLogs.filter((log) => {
                    return this.matchesLog(log);
                }).length;
            },

            resetLogFilter()
            {
                this.logSearch =
                    '';

                this.logLevel =
                    'all';

                showToast(
                    'info',
                    'Filter log berhasil direset.'
                );
            },

            openLogDetail(log)
            {
                this.selectedLog =
                    log;

                openModal('logDetailModal');
            },

            clearLogs()
            {
                showToast(
                    'warning',
                    'Clear logs masih berupa preview UI. Log asli tidak dihapus.'
                );
            },

            exportMonitoringReport()
            {
                showToast(
                    'success',
                    'System health report akan diexport setelah backend report terhubung.'
                );
            },

            copyText(value, label)
            {
                if (!navigator.clipboard)
                {
                    showToast(
                        'warning',
                        `Salin ${label} secara manual: ${value}`
                    );

                    return;
                }

                navigator.clipboard
                    .writeText(value)
                    .then(() => {
                        showToast(
                            'success',
                            `${label} berhasil disalin.`
                        );
                    })
                    .catch(() => {
                        showToast(
                            'warning',
                            `Salin ${label} secara manual: ${value}`
                        );
                    });
            },
        };
    }
</script>

@endsection