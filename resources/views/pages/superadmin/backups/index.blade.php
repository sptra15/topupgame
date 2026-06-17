@extends('layouts.superadmin')

@section('content')

@php
    $summary = $summary ?? [];
    $maintenance = $maintenance ?? [];
    $backupDirectories = $backupDirectories ?? [];
    $backupFiles = $backupFiles ?? [];
    $storage = $storage ?? [];
    $database = $database ?? [];
    $cache = $cache ?? [];
    $commands = $commands ?? [];
    $recommendations = $recommendations ?? [];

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

    $storagePercent = (float) ($storage['used_percentage'] ?? 0);

    $storageBarClass = match (true) {
        $storagePercent >= 90 => 'bg-rose-400',
        $storagePercent >= 75 => 'bg-amber-400',
        default => 'bg-emerald-400',
    };
@endphp

<div
    x-data="backupMaintenancePage()"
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
                        {{ $summary['label'] ?? 'Backup Ready' }}
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Backup & Maintenance
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau status maintenance mode, folder backup, file backup, storage usage,
                        database helper, cache status, dan command penting untuk perawatan sistem.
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
                        href="{{ route('superadmin.backups.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Refresh
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        SUMMARY CARDS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Backup Files
                    </p>

                    <p class="mt-4 text-3xl font-black text-white">
                        {{ number_format((int) ($summary['backup_files'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        File backup terdeteksi.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-violet-400/20 bg-violet-500/10 text-3xl text-violet-200">
                    💾
                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Backup Size
                    </p>

                    <p class="mt-4 text-2xl font-black text-white">
                        {{ $summary['backup_size'] ?? '-' }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Total ukuran backup.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-cyan-400/20 bg-cyan-500/10 text-3xl text-cyan-200">
                    📦
                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Directories
                    </p>

                    <p class="mt-4 text-3xl font-black text-white">
                        {{ number_format((int) ($summary['existing_directories'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Folder backup tersedia.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-emerald-400/20 bg-emerald-500/10 text-3xl text-emerald-200">
                    📁
                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Writable
                    </p>

                    <p class="mt-4 text-3xl font-black text-white">
                        {{ number_format((int) ($summary['writable_directories'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Folder bisa ditulis.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-sky-400/20 bg-sky-500/10 text-3xl text-sky-200">
                    ✍️
                </div>

            </div>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Maintenance
                    </p>

                    <p class="mt-4 text-xl font-black text-white">
                        {{ ($summary['maintenance_enabled'] ?? false) ? 'Active' : 'Off' }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">
                        Status mode maintenance.
                    </p>
                </div>

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border {{ $statusClass(($summary['maintenance_enabled'] ?? false) ? 'warning' : 'healthy') }} text-3xl">
                    {{ ($summary['maintenance_enabled'] ?? false) ? '🚧' : '✅' }}
                </div>

            </div>

        </article>

    </section>

    {{-- =========================================================
        MAINTENANCE + STORAGE
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-2">

        {{-- Maintenance --}}
        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <h2 class="text-xl font-black text-white">
                        Maintenance Mode
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Status aplikasi apakah sedang online atau maintenance.
                    </p>
                </div>

                <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass($maintenance['status'] ?? 'healthy') }}">
                    <span class="h-2 w-2 rounded-full shadow-lg {{ $statusDotClass($maintenance['status'] ?? 'healthy') }}"></span>
                    {{ $maintenance['label'] ?? 'Application Online' }}
                </span>

            </div>

            <div class="mt-6 grid gap-3">

                @foreach ([
                    'File Exists' => ($maintenance['file_exists'] ?? false) ? 'Yes' : 'No',
                    'File Path' => $maintenance['file_path'] ?? '-',
                    'Retry' => $maintenance['retry'] ?? '-',
                    'Refresh' => $maintenance['refresh'] ?? '-',
                    'Secret' => $maintenance['secret'] ?? '-',
                    'Redirect' => $maintenance['redirect'] ?? '-',
                    'Template' => $maintenance['template'] ?? '-',
                ] as $label => $value)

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

        {{-- Storage --}}
        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <h2 class="text-xl font-black text-white">
                        Storage Usage
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Informasi kapasitas storage server aplikasi.
                    </p>
                </div>

                <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass($storage['status'] ?? 'healthy') }}">
                    <span class="h-2 w-2 rounded-full shadow-lg {{ $statusDotClass($storage['status'] ?? 'healthy') }}"></span>
                    {{ $storage['label'] ?? 'Storage Normal' }}
                </span>

            </div>

            <div class="mt-6">

                <div class="flex items-center justify-between gap-4">

                    <p class="text-sm font-black text-white">
                        Used Storage
                    </p>

                    <p class="text-sm font-black text-white">
                        {{ number_format($storagePercent, 2, ',', '.') }}%
                    </p>

                </div>

                <div class="mt-3 h-3 overflow-hidden rounded-full bg-white/10">
                    <div
                        class="h-full rounded-full {{ $storageBarClass }}"
                        style="width: {{ min(100, max(0, $storagePercent)) }}%">
                    </div>
                </div>

            </div>

            <div class="mt-6 grid gap-3">

                @foreach ([
                    'Storage Path' => $storage['storage_path'] ?? '-',
                    'Public Storage Path' => $storage['public_storage_path'] ?? '-',
                    'Public Storage Linked' => ($storage['public_storage_linked'] ?? false) ? 'Yes' : 'No',
                    'Free Space' => $storage['free_space'] ?? '-',
                    'Used Space' => $storage['used_space'] ?? '-',
                    'Total Space' => $storage['total_space'] ?? '-',
                ] as $label => $value)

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

    </section>

    {{-- =========================================================
        BACKUP DIRECTORIES
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="border-b border-white/10 p-5 sm:p-6">

            <h2 class="text-xl font-black text-white">
                Backup Directories
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Folder yang dicek sebagai lokasi penyimpanan backup.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Directory
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Path
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Files
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Size
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Status
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($backupDirectories as $directory)

                        <tr class="transition hover:bg-white/[0.03]">

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-white">
                                    {{ $directory['label'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Exists:
                                    {{ ($directory['exists'] ?? false) ? 'Yes' : 'No' }}
                                    · Writable:
                                    {{ ($directory['writable'] ?? false) ? 'Yes' : 'No' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="max-w-xl break-all text-sm leading-6 text-slate-400">
                                    {{ $directory['path'] ?? '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 text-right align-top">

                                <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-3 py-1.5 text-xs font-black text-cyan-200">
                                    {{ number_format((int) ($directory['file_count'] ?? 0), 0, ',', '.') }}
                                </span>

                            </td>

                            <td class="px-5 py-5 text-right align-top">

                                <span class="font-black text-white">
                                    {{ $directory['size'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 text-right align-top">

                                <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass($directory['status'] ?? 'warning') }}">
                                    {{ $statusIcon($directory['status'] ?? 'warning') }}
                                    {{ $directory['status_label'] ?? '-' }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">
                                Belum ada folder backup yang dicek.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================================
        BACKUP FILES
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <h2 class="text-xl font-black text-white">
                    Latest Backup Files
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Maksimal 30 file backup terbaru dari folder backup yang terdeteksi.
                </p>
            </div>

            <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200">
                {{ number_format(count($backupFiles), 0, ',', '.') }} shown
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            File
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Directory
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Size
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Modified
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Path
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($backupFiles as $file)

                        <tr class="transition hover:bg-white/[0.03]">

                            <td class="px-5 py-5 align-top">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-xl">
                                        🗃️
                                    </div>

                                    <div class="min-w-0">

                                        <p class="max-w-sm truncate font-black text-white">
                                            {{ $file['name'] ?? '-' }}
                                        </p>

                                        <p class="mt-1 text-xs uppercase tracking-[0.15em] text-slate-500">
                                            .{{ $file['extension'] ?? '-' }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-3 py-1.5 text-xs font-black text-cyan-200">
                                    {{ $file['directory_label'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 text-right align-top">

                                <span class="font-black text-white">
                                    {{ $file['size'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="min-w-52 text-sm font-bold text-slate-200">
                                    {{ $file['modified_at'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $file['age'] ?? '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="max-w-xl break-all text-xs leading-6 text-slate-500">
                                    {{ $file['relative_path'] ?? $file['path'] ?? '-' }}
                                </p>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-amber-400/20 bg-amber-500/10 text-3xl">
                                        📦
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Belum ada file backup
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Buat folder backup dan simpan file backup database atau storage di folder tersebut.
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
        DATABASE + CACHE STATUS
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-2">

        {{-- Database --}}
        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <h2 class="text-xl font-black text-white">
                        Database Backup Helper
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Informasi database aktif dan tabel penting.
                    </p>
                </div>

                <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass($database['status'] ?? 'healthy') }}">
                    {{ $statusIcon($database['status'] ?? 'healthy') }}
                    {{ $database['label'] ?? 'Database Ready' }}
                </span>

            </div>

            <div class="mt-6 grid gap-3">

                @foreach ([
                    'Connection' => $database['connection'] ?? '-',
                    'Driver' => $database['driver'] ?? '-',
                    'Database' => $database['database'] ?? '-',
                    'Host' => $database['host'] ?? '-',
                    'Port' => $database['port'] ?? '-',
                ] as $label => $value)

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

            <div class="mt-6">

                <h3 class="text-sm font-black uppercase tracking-[0.18em] text-slate-500">
                    Important Tables
                </h3>

                <div class="mt-4 grid gap-2 sm:grid-cols-2">

                    @foreach (($database['tables'] ?? []) as $table)

                        <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-3">

                            <span class="truncate text-sm font-bold text-slate-300">
                                {{ $table['name'] ?? '-' }}
                            </span>

                            <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-black {{ $statusClass($table['status'] ?? 'warning') }}">
                                {{ ($table['exists'] ?? false) ? 'OK' : 'Missing' }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

        </article>

        {{-- Cache --}}
        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <h2 class="text-xl font-black text-white">
                        Cache Status
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Informasi cache, session, route cache, config cache, dan view cache.
                    </p>
                </div>

                <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass($cache['status'] ?? 'healthy') }}">
                    {{ $statusIcon($cache['status'] ?? 'healthy') }}
                    {{ $cache['label'] ?? 'Cache Readable' }}
                </span>

            </div>

            <div class="mt-6 grid gap-3">

                @foreach ([
                    'Cache Driver' => $cache['cache_driver'] ?? '-',
                    'Session Driver' => $cache['session_driver'] ?? '-',
                    'Queue Driver' => $cache['queue_driver'] ?? '-',
                    'Config Cached' => ($cache['config_cached'] ?? false) ? 'Yes' : 'No',
                    'Routes Cached' => ($cache['routes_cached'] ?? false) ? 'Yes' : 'No',
                    'Events Cached' => ($cache['events_cached'] ?? false) ? 'Yes' : 'No',
                    'Views Path' => $cache['views_path'] ?? '-',
                ] as $label => $value)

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

    </section>

    {{-- =========================================================
        COMMAND HELPERS
    ========================================================== --}}
    <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Command Helpers
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Command penting untuk backup, maintenance, cache, dan storage.
                </p>
            </div>

            <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200">
                Copy Manual
            </span>

        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">

            @foreach ($commands as $group => $items)

                <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/50">

                    <div class="border-b border-white/10 px-5 py-4">

                        <h3 class="text-lg font-black text-white">
                            {{ \Illuminate\Support\Str::headline($group) }}
                        </h3>

                    </div>

                    <div class="space-y-4 p-5">

                        @foreach ($items as $command)

                            <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">

                                <p class="text-sm font-bold text-slate-300">
                                    {{ $command['label'] ?? '-' }}
                                </p>

                                <code class="mt-3 block overflow-x-auto rounded-xl bg-black/40 px-4 py-3 text-xs leading-6 text-violet-200">
                                    {{ $command['command'] ?? '-' }}
                                </code>

                            </div>

                        @endforeach

                    </div>

                </article>

            @endforeach

        </div>

    </section>

    {{-- =========================================================
        RECOMMENDATIONS
    ========================================================== --}}
    <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex items-start gap-4">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-amber-400/20 bg-amber-500/10 text-3xl">
                💡
            </div>

            <div class="min-w-0 flex-1">

                <h2 class="text-xl font-black text-white">
                    Maintenance Recommendations
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Rekomendasi agar backup dan maintenance aplikasi lebih aman.
                </p>

                <div class="mt-6 grid gap-4 lg:grid-cols-2">

                    @foreach ($recommendations as $recommendation)

                        <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                            <h3 class="font-black text-white">
                                {{ $recommendation['title'] ?? '-' }}
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-slate-400">
                                {{ $recommendation['description'] ?? '-' }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </section>

</div>

@push('scripts')
<script>
    function backupMaintenancePage()
    {
        return {};
    }
</script>
@endpush

@endsection