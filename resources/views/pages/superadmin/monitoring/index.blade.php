@extends('layouts.superadmin')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <x-ui.page-header
        title="Queue Monitoring"
        description="Pantau background jobs, worker Laravel, scheduler, sinkronisasi produk, dan proses transaksi otomatis."
        icon="🖥️">

        <x-slot name="action">

            <x-ui.secondary-button
                type="button"
                onclick="showToast('info','Status queue berhasil diperbarui.')">

                🔄 Refresh Status

            </x-ui.secondary-button>

            <x-ui.primary-button
                type="button"
                onclick="openModal('restartWorkerModal')">

                ⚡ Restart Worker

            </x-ui.primary-button>

        </x-slot>

    </x-ui.page-header>

    {{-- =========================================================
        WORKER STATUS HERO
    ========================================================== --}}
    <div class="relative overflow-hidden rounded-[30px] border border-green-500/20 bg-linear-to-r from-green-500/20 via-slate-900 to-violet-600/20 p-6 sm:rounded-[40px] sm:p-8 lg:p-10">

        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 gap-8 xl:grid-cols-2 xl:items-center">

            {{-- Left --}}
            <div>

                <span class="mb-5 inline-flex items-center gap-3 rounded-full border border-green-500/20 bg-green-500/10 px-4 py-2 text-sm font-semibold text-green-400">

                    <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>

                    Queue Worker Running

                </span>

                <h2 class="text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                    Background Jobs Berjalan
                    <span class="text-green-400">
                        Normal
                    </span>

                </h2>

                <p class="mt-5 max-w-2xl leading-relaxed text-gray-300">
                    Queue worker sedang memproses transaksi, sinkronisasi produk Digiflazz,
                    email notifikasi, dan pengecekan status pembayaran secara otomatis.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                    <button
                        type="button"
                        onclick="showToast('success','Queue worker sedang berjalan normal.')"
                        class="rounded-2xl bg-green-600 px-6 py-4 text-center font-bold transition hover:bg-green-700">

                        ✅ Check Worker

                    </button>

                    <button
                        type="button"
                        onclick="openModal('clearFailedJobsModal')"
                        class="rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-center font-bold transition hover:bg-white/10">

                        🗑️ Clear Failed Jobs

                    </button>

                </div>

            </div>

            {{-- Right --}}
            <div class="grid grid-cols-2 gap-4">

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-green-500/20 text-2xl">
                        ⚡
                    </div>

                    <p class="text-sm text-gray-400">
                        Worker Status
                    </p>

                    <h3 class="mt-2 text-xl font-black text-green-400">
                        Running
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                        🕒
                    </div>

                    <p class="text-sm text-gray-400">
                        Worker Uptime
                    </p>

                    <h3 class="mt-2 text-xl font-black">
                        18h 42m
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/20 text-2xl">
                        ⚙️
                    </div>

                    <p class="text-sm text-gray-400">
                        Active Workers
                    </p>

                    <h3 class="mt-2 text-xl font-black">
                        4 Workers
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl">
                        ⏱️
                    </div>

                    <p class="text-sm text-gray-400">
                        Avg. Processing
                    </p>

                    <h3 class="mt-2 text-xl font-black">
                        1.8 sec
                    </h3>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================================================
        QUEUE STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">

        @include('components.cards.statistic-card',[
            'title' => 'Pending Jobs',
            'value' => '14',
            'growth' => '4',
            'icon' => '⏳'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Processing Jobs',
            'value' => '6',
            'growth' => '8',
            'icon' => '🔄'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Processed Today',
            'value' => '1.240',
            'growth' => '18',
            'icon' => '✅'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Failed Jobs',
            'value' => '2',
            'growth' => '2',
            'icon' => '❌'
        ])

    </div>

    {{-- =========================================================
        QUEUE FILTER
    ========================================================== --}}
    <x-ui.card padding="p-5 sm:p-6">

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

            @include('components.forms.input',[
                'label' => 'Search Job',
                'name' => 'search',
                'placeholder' => 'Cari job ID atau nama job...'
            ])

            <x-forms.select
                label="Queue Type"
                name="queue_type"
                placeholder="Semua Queue"
                icon="⚙️">

                <option value="transactions" class="bg-slate-900 text-white">
                    Transactions
                </option>

                <option value="digiflazz-sync" class="bg-slate-900 text-white">
                    Digiflazz Sync
                </option>

                <option value="email" class="bg-slate-900 text-white">
                    Email Notification
                </option>

                <option value="payment-check" class="bg-slate-900 text-white">
                    Payment Check
                </option>

                <option value="backup" class="bg-slate-900 text-white">
                    Backup
                </option>

            </x-forms.select>

            <x-forms.select
                label="Status"
                name="status"
                placeholder="Semua Status"
                icon="✅">

                <option value="pending" class="bg-slate-900 text-white">
                    Pending
                </option>

                <option value="processing" class="bg-slate-900 text-white">
                    Processing
                </option>

                <option value="success" class="bg-slate-900 text-white">
                    Success
                </option>

                <option value="failed" class="bg-slate-900 text-white">
                    Failed
                </option>

            </x-forms.select>

            <x-forms.select
                label="Periode"
                name="period"
                placeholder="Semua Periode"
                icon="📅">

                <option value="today" class="bg-slate-900 text-white">
                    Hari Ini
                </option>

                <option value="7-days" class="bg-slate-900 text-white">
                    7 Hari Terakhir
                </option>

                <option value="30-days" class="bg-slate-900 text-white">
                    30 Hari Terakhir
                </option>

                <option value="all" class="bg-slate-900 text-white">
                    Semua Data
                </option>

            </x-forms.select>

        </div>

    </x-ui.card>

    {{-- =========================================================
        ACTIVE JOBS
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Active Queue Jobs"
            description="Background job yang sedang menunggu atau sedang diproses.">

            <x-slot name="action">

                <button
                    type="button"
                    onclick="showToast('info','Daftar active jobs berhasil diperbarui.')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold transition hover:bg-white/10">

                    🔄 Reload Jobs

                </button>

            </x-slot>

        </x-ui.section-header>

        @php
            $activeJobs = [
                [
                    'jobId' => 'JOB-TRX-2026-00128',
                    'name' => 'ProcessDigiflazzTransaction',
                    'description' => 'Memproses transaksi top up Mobile Legends 172 Diamond.',
                    'queue' => 'Transactions',
                    'status' => 'processing',
                    'attempts' => '1 / 3',
                    'created' => '30 detik lalu',
                    'icon' => '🎮',
                    'iconClass' => 'bg-violet-500/20',
                ],
                [
                    'jobId' => 'JOB-SYNC-2026-00482',
                    'name' => 'SyncDigiflazzProducts',
                    'description' => 'Sinkronisasi harga dan status produk dari Digiflazz.',
                    'queue' => 'Digiflazz Sync',
                    'status' => 'processing',
                    'attempts' => '1 / 3',
                    'created' => '1 menit lalu',
                    'icon' => '🔄',
                    'iconClass' => 'bg-cyan-500/20',
                ],
                [
                    'jobId' => 'JOB-MAIL-2026-00218',
                    'name' => 'SendTransactionInvoice',
                    'description' => 'Mengirim invoice transaksi ke email customer.',
                    'queue' => 'Email Notification',
                    'status' => 'pending',
                    'attempts' => '0 / 3',
                    'created' => '2 menit lalu',
                    'icon' => '✉️',
                    'iconClass' => 'bg-yellow-500/20',
                ],
                [
                    'jobId' => 'JOB-PAY-2026-00844',
                    'name' => 'CheckMidtransPaymentStatus',
                    'description' => 'Memeriksa perubahan status pembayaran Midtrans.',
                    'queue' => 'Payment Check',
                    'status' => 'pending',
                    'attempts' => '0 / 3',
                    'created' => '3 menit lalu',
                    'icon' => '💳',
                    'iconClass' => 'bg-green-500/20',
                ],
            ];
        @endphp

        <div class="space-y-4">

            @foreach($activeJobs as $job)

                <article class="rounded-[28px] border border-white/10 bg-white/5 p-5 transition hover:border-violet-500/40 hover:bg-white/10 sm:rounded-[32px]">

                    <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">

                        {{-- Job Info --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl {{ $job['iconClass'] }}">
                                {{ $job['icon'] }}
                            </div>

                            <div class="min-w-0">

                                <div class="mb-3 flex flex-wrap items-center gap-3">

                                    <h3 class="text-lg font-black sm:text-xl">
                                        {{ $job['name'] }}
                                    </h3>

                                    @include('components.badges.status-badge',[
                                        'status' => $job['status']
                                    ])

                                </div>

                                <p class="wrap-break-word text-sm font-semibold text-violet-400">
                                    {{ $job['jobId'] }}
                                </p>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    {{ $job['description'] }}
                                </p>

                            </div>

                        </div>

                        {{-- Metadata --}}
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:w-[430px]">

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Queue
                                </p>

                                <h4 class="mt-1 text-sm font-black">
                                    {{ $job['queue'] }}
                                </h4>

                            </div>

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Attempts
                                </p>

                                <h4 class="mt-1 text-sm font-black">
                                    {{ $job['attempts'] }}
                                </h4>

                            </div>

                            <div class="col-span-2 rounded-2xl bg-white/5 p-4 sm:col-span-1">

                                <p class="text-xs text-gray-500">
                                    Created
                                </p>

                                <h4 class="mt-1 text-sm font-black">
                                    {{ $job['created'] }}
                                </h4>

                            </div>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </x-ui.card>

    {{-- =========================================================
        FAILED JOBS
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Failed Jobs"
            description="Job yang gagal diproses dan memerlukan pengecekan atau retry manual.">

            <x-slot name="action">

                <button
                    type="button"
                    onclick="openModal('clearFailedJobsModal')"
                    class="rounded-2xl bg-red-500/10 px-5 py-3 text-sm font-bold text-red-400 transition hover:bg-red-500/20">

                    🗑️ Clear Failed Jobs

                </button>

            </x-slot>

        </x-ui.section-header>

        <div class="space-y-4">

            @php
                $failedJobs = [
                    [
                        'jobId' => 'JOB-TRX-2026-00119',
                        'name' => 'ProcessDigiflazzTransaction',
                        'description' => 'Transaksi gagal diproses karena response provider timeout.',
                        'queue' => 'Transactions',
                        'attempts' => '3 / 3',
                        'failedAt' => '15 menit lalu',
                        'error' => 'Provider timeout after 30 seconds.',
                        'icon' => '❌',
                    ],
                    [
                        'jobId' => 'JOB-MAIL-2026-00204',
                        'name' => 'SendTransactionInvoice',
                        'description' => 'Email invoice gagal dikirim karena koneksi SMTP timeout.',
                        'queue' => 'Email Notification',
                        'attempts' => '3 / 3',
                        'failedAt' => '42 menit lalu',
                        'error' => 'SMTP connection could not be established.',
                        'icon' => '✉️',
                    ],
                ];
            @endphp

            @foreach($failedJobs as $job)

                <article class="rounded-[28px] border border-red-500/20 bg-red-500/5 p-5 sm:rounded-[32px]">

                    <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">

                        {{-- Detail --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-red-500/20 text-2xl">
                                {{ $job['icon'] }}
                            </div>

                            <div class="min-w-0">

                                <div class="mb-3 flex flex-wrap items-center gap-3">

                                    <h3 class="text-lg font-black sm:text-xl">
                                        {{ $job['name'] }}
                                    </h3>

                                    @include('components.badges.status-badge',[
                                        'status' => 'failed'
                                    ])

                                </div>

                                <p class="wrap-break-word text-sm font-semibold text-red-400">
                                    {{ $job['jobId'] }}
                                </p>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    {{ $job['description'] }}
                                </p>

                                <div class="mt-4 rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

                                    <p class="text-xs font-semibold uppercase tracking-wider text-red-300">
                                        Error Message
                                    </p>

                                    <p class="mt-2 wrap-break-word text-sm leading-relaxed text-gray-300">
                                        {{ $job['error'] }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- Action --}}
                        <div class="flex flex-col gap-4 sm:flex-row xl:flex-col">

                            <div class="grid grid-cols-2 gap-3">

                                <div class="rounded-2xl bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Attempts
                                    </p>

                                    <h4 class="mt-1 text-sm font-black">
                                        {{ $job['attempts'] }}
                                    </h4>

                                </div>

                                <div class="rounded-2xl bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Failed
                                    </p>

                                    <h4 class="mt-1 text-sm font-black">
                                        {{ $job['failedAt'] }}
                                    </h4>

                                </div>

                            </div>

                            <div class="grid grid-cols-2 gap-3">

                                <button
                                    type="button"
                                    onclick="openModal('retryJobModal')"
                                    class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold transition hover:bg-violet-700">

                                    🔄 Retry

                                </button>

                                <button
                                    type="button"
                                    onclick="showToast('info','Detail log job akan dibuka pada tahap backend.')"
                                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold transition hover:bg-white/10">

                                    📜 Log

                                </button>

                            </div>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </x-ui.card>

    {{-- =========================================================
        SCHEDULER & RECENT ACTIVITY
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-3">

        {{-- Scheduler --}}
        <div class="min-w-0">

            <x-ui.card>

                <x-ui.section-header
                    title="Scheduler Status"
                    description="Jadwal proses otomatis aplikasi."/>

                @php
                    $schedulers = [
                        [
                            'name' => 'Sync Digiflazz Products',
                            'schedule' => 'Setiap 30 menit',
                            'lastRun' => '12 menit lalu',
                            'status' => 'success',
                            'icon' => '🔄',
                        ],
                        [
                            'name' => 'Check Pending Transactions',
                            'schedule' => 'Setiap 5 menit',
                            'lastRun' => '2 menit lalu',
                            'status' => 'success',
                            'icon' => '💳',
                        ],
                        [
                            'name' => 'Daily Database Backup',
                            'schedule' => 'Setiap hari, 02:00',
                            'lastRun' => '8 jam lalu',
                            'status' => 'success',
                            'icon' => '💾',
                        ],
                        [
                            'name' => 'Cleanup Expired Sessions',
                            'schedule' => 'Setiap hari, 03:00',
                            'lastRun' => '7 jam lalu',
                            'status' => 'success',
                            'icon' => '🧹',
                        ],
                    ];
                @endphp

                <div class="space-y-4">

                    @foreach($schedulers as $scheduler)

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <div class="flex items-start gap-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">
                                    {{ $scheduler['icon'] }}
                                </div>

                                <div class="min-w-0 flex-1">

                                    <div class="flex flex-wrap items-center justify-between gap-3">

                                        <h3 class="font-black">
                                            {{ $scheduler['name'] }}
                                        </h3>

                                        @include('components.badges.status-badge',[
                                            'status' => $scheduler['status']
                                        ])

                                    </div>

                                    <p class="mt-2 text-sm text-gray-400">
                                        {{ $scheduler['schedule'] }}
                                    </p>

                                    <p class="mt-2 text-xs text-gray-500">
                                        Last run: {{ $scheduler['lastRun'] }}
                                    </p>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            </x-ui.card>

        </div>

        {{-- Recent Queue Activity --}}
        <div class="min-w-0 xl:col-span-2">

            <x-ui.card>

                <x-ui.section-header
                    title="Recent Queue Activity"
                    description="Aktivitas background job terbaru."/>

                @php
                    $activities = [
                        [
                            'title' => 'Transaction processed successfully',
                            'description' => 'Top up Mobile Legends berhasil diteruskan ke provider.',
                            'time' => '30 detik lalu',
                            'queue' => 'Transactions',
                            'status' => 'success',
                            'icon' => '✅',
                            'iconClass' => 'bg-green-500/20',
                        ],
                        [
                            'title' => 'Digiflazz products synchronized',
                            'description' => '248 produk berhasil diperbarui dari provider.',
                            'time' => '2 menit lalu',
                            'queue' => 'Digiflazz Sync',
                            'status' => 'success',
                            'icon' => '🔄',
                            'iconClass' => 'bg-violet-500/20',
                        ],
                        [
                            'title' => 'Payment status updated',
                            'description' => 'Status pembayaran Midtrans berhasil diperbarui.',
                            'time' => '5 menit lalu',
                            'queue' => 'Payment Check',
                            'status' => 'success',
                            'icon' => '💳',
                            'iconClass' => 'bg-cyan-500/20',
                        ],
                        [
                            'title' => 'Transaction job failed',
                            'description' => 'Response provider timeout dan membutuhkan retry.',
                            'time' => '15 menit lalu',
                            'queue' => 'Transactions',
                            'status' => 'failed',
                            'icon' => '❌',
                            'iconClass' => 'bg-red-500/20',
                        ],
                        [
                            'title' => 'Invoice email sent',
                            'description' => 'Email invoice berhasil dikirim ke customer.',
                            'time' => '20 menit lalu',
                            'queue' => 'Email Notification',
                            'status' => 'success',
                            'icon' => '✉️',
                            'iconClass' => 'bg-yellow-500/20',
                        ],
                    ];
                @endphp

                <div class="space-y-4">

                    @foreach($activities as $activity)

                        <article class="flex flex-col gap-5 rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:border-violet-500/40 hover:bg-white/10 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex min-w-0 items-start gap-4">

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl {{ $activity['iconClass'] }}">
                                    {{ $activity['icon'] }}
                                </div>

                                <div class="min-w-0">

                                    <h3 class="font-black">
                                        {{ $activity['title'] }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                        {{ $activity['description'] }}
                                    </p>

                                    <p class="mt-3 text-xs text-gray-500">
                                        {{ $activity['queue'] }} • {{ $activity['time'] }}
                                    </p>

                                </div>

                            </div>

                            <div class="shrink-0">

                                @include('components.badges.status-badge',[
                                    'status' => $activity['status']
                                ])

                            </div>

                        </article>

                    @endforeach

                </div>

            </x-ui.card>

        </div>

    </div>

</section>

{{-- =========================================================
    RETRY JOB MODAL
========================================================== --}}
<x-modals.modal id="retryJobModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Retry Failed Job
        </h2>

        <p class="mt-2 text-gray-400">
            Jalankan ulang job yang gagal diproses.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <div class="space-y-5">

            <div class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                <div class="flex items-start gap-4">

                    <div class="text-2xl">
                        ⚠️
                    </div>

                    <div>

                        <h3 class="font-black text-yellow-400">
                            Periksa Kondisi Provider
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-gray-300">
                            Pastikan provider, koneksi API, dan saldo mencukupi sebelum menjalankan ulang job transaksi.
                        </p>

                    </div>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Job ID
                    </p>

                    <h3 class="mt-2 wrap-break-word font-black">
                        JOB-TRX-2026-00119
                    </h3>

                </div>

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Queue
                    </p>

                    <h3 class="mt-2 font-black">
                        Transactions
                    </h3>

                </div>

            </div>

            <x-forms.select
                label="Retry Priority"
                name="retry_priority"
                placeholder="Pilih priority"
                icon="⚡">

                <option value="normal" class="bg-slate-900 text-white">
                    Normal Priority
                </option>

                <option value="high" class="bg-slate-900 text-white">
                    High Priority
                </option>

                <option value="urgent" class="bg-slate-900 text-white">
                    Urgent Priority
                </option>

            </x-forms.select>

        </div>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button
            type="button"
            onclick="closeModal()">

            Cancel

        </x-ui.secondary-button>

        <x-ui.primary-button
            type="button"
            onclick="showToast('success','Job berhasil dimasukkan kembali ke antrean.'); closeModal();">

            🔄 Retry Job

        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

{{-- =========================================================
    CLEAR FAILED JOBS MODAL
========================================================== --}}
<x-modals.confirmation-modal
    id="clearFailedJobsModal"
    title="Clear Failed Jobs"
    message="Seluruh failed jobs akan dihapus dari daftar. Pastikan kamu sudah mencatat detail error atau melakukan retry jika masih diperlukan."
    confirmText="Ya, Clear Jobs"
    confirmColor="red"/>

{{-- =========================================================
    RESTART WORKER MODAL
========================================================== --}}
<x-modals.confirmation-modal
    id="restartWorkerModal"
    title="Restart Queue Worker"
    message="Queue worker akan dimulai ulang. Job aktif tetap tersimpan di antrean dan akan diproses kembali setelah worker berjalan."
    confirmText="Ya, Restart Worker"
    confirmColor="violet"/>

@endsection