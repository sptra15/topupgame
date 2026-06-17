@extends('layouts.superadmin')

@section('content')

@php
    $summary = $summary ?? [
        'status' => 'healthy',
        'label' => 'Queue Normal',
        'pending_jobs' => 0,
        'failed_jobs' => 0,
        'queue_connection' => config('queue.default'),
        'jobs_table_exists' => false,
        'failed_jobs_table_exists' => false,
        'oldest_pending_job_at' => '-',
        'latest_failed_job_at' => '-',
        'checked_at' => now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i:s').' WIB',
    ];

    $pendingJobs = $pendingJobs ?? [];
    $failedJobs = $failedJobs ?? [];
    $queueStats = $queueStats ?? [];
    $failedQueueStats = $failedQueueStats ?? [];
    $tableStatus = $tableStatus ?? [
        'jobs' => false,
        'failed_jobs' => false,
    ];
    $serverInfo = $serverInfo ?? [];

    $statusClass = function (?string $status): string {
        return match ($status) {
            'healthy' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'warning' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'danger' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $statusDotClass = function (?string $status): string {
        return match ($status) {
            'healthy' => 'bg-emerald-400 shadow-emerald-400/40',
            'warning' => 'bg-amber-400 shadow-amber-400/40',
            'danger' => 'bg-rose-400 shadow-rose-400/40',
            default => 'bg-slate-400 shadow-slate-400/40',
        };
    };

    $statusIcon = function (?string $status): string {
        return match ($status) {
            'healthy' => '✅',
            'warning' => '⚠️',
            'danger' => '🚨',
            default => '•',
        };
    };

    $tableBadgeClass = function (bool $exists): string {
        return $exists
            ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200'
            : 'border-rose-400/20 bg-rose-500/10 text-rose-200';
    };

    $pendingJobData = collect($pendingJobs)
        ->mapWithKeys(fn (array $job): array => [
            $job['id'] => $job,
        ])
        ->all();

    $failedJobData = collect($failedJobs)
        ->mapWithKeys(fn (array $job): array => [
            $job['id'] => $job,
        ])
        ->all();
@endphp

<div
    x-data="queueMonitoringPage(@js($pendingJobData), @js($failedJobData))"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-gradient-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div>

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-black uppercase tracking-[0.22em] {{ $statusClass($summary['status'] ?? 'healthy') }}">
                        <span class="h-2 w-2 rounded-full shadow-lg {{ $statusDotClass($summary['status'] ?? 'healthy') }}"></span>
                        {{ $summary['label'] ?? 'Queue Normal' }}
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Queue Monitoring
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau antrian job Laravel, pending jobs, failed jobs, payload job, exception error,
                        dan status tabel queue untuk proses otomatis seperti webhook, transaksi, email, dan sinkronisasi.
                    </p>

                    <p class="mt-3 text-xs font-bold text-slate-500">
                        Last checked:
                        {{ $summary['checked_at'] ?? '-' }}
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.system-health.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/[0.08]">
                        ← System Health
                    </a>

                    <a
                        href="{{ route('superadmin.queue-monitoring.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Refresh Queue
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        SUMMARY CARDS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Pending Jobs
                    </p>

                    <p class="mt-4 text-3xl font-black text-white">
                        {{ number_format((int) ($summary['pending_jobs'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Job yang sedang menunggu diproses.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-cyan-400/20 bg-cyan-500/10 text-3xl text-cyan-200">
                    ⚡
                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Failed Jobs
                    </p>

                    <p class="mt-4 text-3xl font-black text-white">
                        {{ number_format((int) ($summary['failed_jobs'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Job yang gagal diproses.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-rose-400/20 bg-rose-500/10 text-3xl text-rose-200">
                    🚨
                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Queue Connection
                    </p>

                    <p class="mt-4 break-all text-2xl font-black text-white">
                        {{ $summary['queue_connection'] ?? '-' }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Driver queue aktif.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-violet-400/20 bg-violet-500/10 text-3xl text-violet-200">
                    🧠
                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Overall Status
                    </p>

                    <p class="mt-4 text-2xl font-black text-white">
                        {{ $summary['label'] ?? 'Queue Normal' }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Status kesehatan queue.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border text-3xl {{ $statusClass($summary['status'] ?? 'healthy') }}">
                    {{ $statusIcon($summary['status'] ?? 'healthy') }}
                </div>

            </div>

        </article>

    </section>

    {{-- =========================================================
        TABLE STATUS + TIME INFO
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-2">

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <h2 class="text-xl font-black text-white">
                Queue Table Status
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Pastikan tabel jobs dan failed_jobs tersedia.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Jobs Table
                    </p>

                    <div class="mt-4 inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $tableBadgeClass((bool) ($tableStatus['jobs'] ?? false)) }}">
                        {{ ($tableStatus['jobs'] ?? false) ? 'Available' : 'Missing' }}
                    </div>

                    <p class="mt-3 text-xs leading-6 text-slate-500">
                        Tabel ini menyimpan pending jobs.
                    </p>

                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Failed Jobs Table
                    </p>

                    <div class="mt-4 inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $tableBadgeClass((bool) ($tableStatus['failed_jobs'] ?? false)) }}">
                        {{ ($tableStatus['failed_jobs'] ?? false) ? 'Available' : 'Missing' }}
                    </div>

                    <p class="mt-3 text-xs leading-6 text-slate-500">
                        Tabel ini menyimpan job yang gagal.
                    </p>

                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <h2 class="text-xl font-black text-white">
                Queue Time Information
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Informasi waktu penting dari pending dan failed jobs.
            </p>

            <div class="mt-6 space-y-4">

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Oldest Pending Job
                    </p>

                    <p class="mt-3 break-all text-sm font-black text-white">
                        {{ $summary['oldest_pending_job_at'] ?? '-' }}
                    </p>

                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Latest Failed Job
                    </p>

                    <p class="mt-3 break-all text-sm font-black text-white">
                        {{ $summary['latest_failed_job_at'] ?? '-' }}
                    </p>

                </div>

            </div>

        </article>

    </section>

    {{-- =========================================================
        QUEUE STATS
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-2">

        <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

            <div class="border-b border-white/10 p-5 sm:p-6">

                <h2 class="text-xl font-black text-white">
                    Queue Statistics
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Ringkasan pending dan failed jobs berdasarkan nama queue.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-white/10">

                    <thead class="bg-slate-950/50">

                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Queue
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Pending
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Failed
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/10">

                        @forelse ($queueStats as $item)

                            <tr class="transition hover:bg-white/[0.03]">

                                <td class="px-5 py-4">
                                    <span class="font-black text-white">
                                        {{ $item['queue'] ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-3 py-1.5 text-xs font-black text-cyan-200">
                                        {{ number_format((int) ($item['pending'] ?? 0), 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <span class="rounded-full border border-rose-400/20 bg-rose-500/10 px-3 py-1.5 text-xs font-black text-rose-200">
                                        {{ number_format((int) ($item['failed'] ?? 0), 0, ',', '.') }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Belum ada statistik queue.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </article>

        <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

            <div class="border-b border-white/10 p-5 sm:p-6">

                <h2 class="text-xl font-black text-white">
                    Failed Jobs by Exception
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Ringkasan error terbanyak dari failed jobs.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-white/10">

                    <thead class="bg-slate-950/50">

                        <tr>
                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Exception
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Queues
                            </th>

                            <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Total
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/10">

                        @forelse ($failedQueueStats as $item)

                            <tr class="transition hover:bg-white/[0.03]">

                                <td class="max-w-md px-5 py-4">
                                    <p class="text-sm font-bold leading-6 text-white">
                                        {{ $item['exception'] ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-sm text-slate-400">
                                        {{ $item['queues'] ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <span class="rounded-full border border-rose-400/20 bg-rose-500/10 px-3 py-1.5 text-xs font-black text-rose-200">
                                        {{ number_format((int) ($item['total'] ?? 0), 0, ',', '.') }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="px-5 py-10 text-center text-sm text-slate-500">
                                    Belum ada failed jobs.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </article>

    </section>

    {{-- =========================================================
        PENDING JOBS
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <h2 class="text-xl font-black text-white">
                    Pending Jobs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    20 pending jobs terbaru dari tabel jobs.
                </p>
            </div>

            <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200">
                {{ number_format(count($pendingJobs), 0, ',', '.') }} shown
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Job
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Queue
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Attempts
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Created
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Available
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Detail
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($pendingJobs as $job)

                        <tr class="transition hover:bg-white/[0.03]">

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-white">
                                    {{ $job['display_name'] ?? '-' }}
                                </p>

                                <p class="mt-1 max-w-sm truncate text-xs text-slate-500">
                                    {{ $job['job_name'] ?? '-' }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    Payload:
                                    {{ $job['payload_size'] ?? '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-3 py-1.5 text-xs font-black text-violet-200">
                                    {{ $job['queue'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-3 py-1.5 text-xs font-black text-cyan-200">
                                    {{ number_format((int) ($job['attempts'] ?? 0), 0, ',', '.') }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">
                                <p class="min-w-52 text-sm text-slate-300">
                                    {{ $job['created_at'] ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-5 align-top">
                                <p class="min-w-52 text-sm text-slate-300">
                                    {{ $job['available_at'] ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-5 align-top text-right">

                                <button
                                    type="button"
                                    @click="openPendingDetail({{ (int) ($job['id'] ?? 0) }})"
                                    class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/[0.08]">
                                    Detail
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-emerald-400/20 bg-emerald-500/10 text-3xl">
                                        ✅
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Tidak ada pending jobs
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Queue sedang kosong atau semua job sudah berhasil diproses.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================================
        FAILED JOBS
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <h2 class="text-xl font-black text-white">
                    Failed Jobs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    20 failed jobs terbaru dari tabel failed_jobs.
                </p>
            </div>

            <span class="rounded-full border border-rose-400/20 bg-rose-500/10 px-4 py-2 text-xs font-black text-rose-200">
                {{ number_format(count($failedJobs), 0, ',', '.') }} shown
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Job
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Queue
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Connection
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Exception
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Failed At
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Detail
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($failedJobs as $job)

                        <tr class="transition hover:bg-white/[0.03]">

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-white">
                                    {{ $job['display_name'] ?? '-' }}
                                </p>

                                <p class="mt-1 max-w-sm truncate text-xs text-slate-500">
                                    {{ $job['job_name'] ?? '-' }}
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    UUID:
                                    {{ $job['uuid'] ?? '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-3 py-1.5 text-xs font-black text-violet-200">
                                    {{ $job['queue'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="rounded-full border border-slate-400/20 bg-slate-500/10 px-3 py-1.5 text-xs font-black text-slate-200">
                                    {{ $job['connection'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="max-w-md text-sm leading-6 text-rose-200">
                                    {{ $job['exception_title'] ?? '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="min-w-52 text-sm text-slate-300">
                                    {{ $job['failed_at'] ?? '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top text-right">

                                <button
                                    type="button"
                                    @click="openFailedDetail({{ (int) ($job['id'] ?? 0) }})"
                                    class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/[0.08]">
                                    Detail
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-emerald-400/20 bg-emerald-500/10 text-3xl">
                                        ✅
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Tidak ada failed jobs
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Belum ada job gagal. Ini berarti queue berjalan normal.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================================
        SERVER INFO + COMMANDS
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-2">

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <h2 class="text-xl font-black text-white">
                Queue Server Info
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Informasi konfigurasi queue Laravel.
            </p>

            <div class="mt-6 space-y-3">

                @foreach ($serverInfo as $label => $value)

                    <div class="flex flex-col gap-1 rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">

                        <span class="text-sm font-bold text-slate-400">
                            {{ $label }}
                        </span>

                        <span class="break-all text-sm font-black text-white sm:text-right">
                            {{ $value }}
                        </span>

                    </div>

                @endforeach

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <h2 class="text-xl font-black text-white">
                Queue Commands
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Command penting untuk menjalankan queue di local atau production.
            </p>

            <div class="mt-6 space-y-4 text-sm leading-6 text-slate-300">

                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    Menjalankan queue worker:
                    <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                        php artisan queue:work
                    </code>
                </div>

                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    Menjalankan queue sekali:
                    <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                        php artisan queue:work --once
                    </code>
                </div>

                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    Retry semua failed jobs:
                    <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                        php artisan queue:retry all
                    </code>
                </div>

                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    Hapus semua failed jobs:
                    <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                        php artisan queue:flush
                    </code>
                </div>

            </div>

        </article>

    </section>

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="detailOpen"
        x-transition.opacity
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="max-h-[90vh] w-full max-w-6xl overflow-y-auto rounded-[2rem] border border-white/10 bg-slate-950 shadow-2xl shadow-black">

            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-slate-950/95 px-6 py-5 backdrop-blur">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-300" x-text="detailTypeLabel"></p>

                    <h3 class="mt-1 text-xl font-black text-white" x-text="selected?.display_name || '-'"></h3>
                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-xl text-slate-300 transition hover:bg-white/[0.08]">
                    ×
                </button>

            </div>

            <div class="space-y-6 p-6" x-show="selected">

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Queue
                        </p>
                        <p class="mt-3 break-all text-lg font-black text-white" x-text="selected?.queue"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Job Name
                        </p>
                        <p class="mt-3 break-all text-sm font-black leading-6 text-white" x-text="selected?.job_name"></p>
                    </div>

                    <template x-if="detailType === 'pending'">

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Attempts
                            </p>
                            <p class="mt-3 text-lg font-black text-white" x-text="selected?.attempts"></p>
                        </div>

                    </template>

                    <template x-if="detailType === 'failed'">

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Connection
                            </p>
                            <p class="mt-3 break-all text-lg font-black text-white" x-text="selected?.connection"></p>
                        </div>

                    </template>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Payload Size
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.payload_size"></p>
                    </div>

                </div>

                <template x-if="detailType === 'pending'">

                    <div class="grid gap-4 md:grid-cols-3">

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Created At
                            </p>
                            <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.created_at"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Available At
                            </p>
                            <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.available_at"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Reserved At
                            </p>
                            <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.reserved_at"></p>
                        </div>

                    </div>

                </template>

                <template x-if="detailType === 'failed'">

                    <div class="space-y-6">

                        <div class="rounded-[2rem] border border-rose-400/20 bg-rose-500/10 p-5">

                            <h4 class="text-lg font-black text-rose-100">
                                Exception
                            </h4>

                            <p class="mt-4 whitespace-pre-wrap break-words text-sm leading-7 text-rose-100" x-text="selected?.exception_preview"></p>

                        </div>

                        <div class="grid gap-4 md:grid-cols-2">

                            <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                    UUID
                                </p>
                                <p class="mt-3 break-all text-sm font-black leading-6 text-white" x-text="selected?.uuid"></p>
                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                    Failed At
                                </p>
                                <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.failed_at"></p>
                            </div>

                        </div>

                    </div>

                </template>

                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                    <h4 class="text-lg font-black text-white">
                        Payload Preview
                    </h4>

                    <p class="mt-4 break-words text-sm leading-7 text-slate-300" x-text="selected?.payload_preview"></p>

                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                    <h4 class="text-lg font-black text-white">
                        Raw Payload JSON
                    </h4>

                    <pre class="mt-5 max-h-96 overflow-auto rounded-3xl border border-white/10 bg-slate-950 p-5 text-xs leading-6 text-slate-300" x-text="JSON.stringify(selected?.raw_payload || {}, null, 2)"></pre>

                </div>

            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function queueMonitoringPage(pendingJobs, failedJobs)
    {
        return {
            pendingJobs:
                pendingJobs || {},

            failedJobs:
                failedJobs || {},

            selected:
                null,

            detailOpen:
                false,

            detailType:
                null,

            detailTypeLabel:
                'Job Detail',

            openPendingDetail(id)
            {
                this.selected =
                    this.pendingJobs[id] || null;

                if (! this.selected)
                {
                    return;
                }

                this.detailType =
                    'pending';

                this.detailTypeLabel =
                    'Pending Job Detail';

                this.detailOpen =
                    true;
            },

            openFailedDetail(id)
            {
                this.selected =
                    this.failedJobs[id] || null;

                if (! this.selected)
                {
                    return;
                }

                this.detailType =
                    'failed';

                this.detailTypeLabel =
                    'Failed Job Detail';

                this.detailOpen =
                    true;
            },

            closeModals()
            {
                this.detailOpen =
                    false;

                this.selected =
                    null;

                this.detailType =
                    null;
            },
        };
    }
</script>
@endpush

@endsection