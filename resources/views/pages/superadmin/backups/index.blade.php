@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE BACKUP & MAINTENANCE DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data berikut masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, backup dapat dihubungkan ke package:
    |
    | spatie/laravel-backup
    |
    */

    $backups = [
        [
            'id' => 1,
            'backupId' => 'BCK-2026-0001',
            'name' => 'full-backup-2026-05-28-1500.zip',
            'type' => 'full',
            'typeLabel' => 'Full Backup',
            'status' => 'completed',
            'statusLabel' => 'Completed',
            'size' => '284 MB',
            'sizeBytes' => 297795584,
            'storage' => 'Local Storage',
            'createdBy' => 'Super Admin',
            'createdAt' => '28 Mei 2026, 15:00 WIB',
            'createdAtKey' => '2026-05-28',
            'duration' => '2m 48s',
            'includedItems' => [
                'PostgreSQL Database',
                'Uploaded Media',
                'Public Assets',
                'Storage Files',
                'Configuration Snapshot',
            ],
            'notes' => 'Backup manual sebelum pembaruan konfigurasi API.',
        ],
        [
            'id' => 2,
            'backupId' => 'BCK-2026-0002',
            'name' => 'database-backup-2026-05-28-0900.sql.gz',
            'type' => 'database',
            'typeLabel' => 'Database Backup',
            'status' => 'completed',
            'statusLabel' => 'Completed',
            'size' => '42 MB',
            'sizeBytes' => 44040192,
            'storage' => 'Local Storage',
            'createdBy' => 'Scheduled Backup',
            'createdAt' => '28 Mei 2026, 09:00 WIB',
            'createdAtKey' => '2026-05-28',
            'duration' => '42s',
            'includedItems' => [
                'PostgreSQL Database',
            ],
            'notes' => 'Backup database otomatis harian.',
        ],
        [
            'id' => 3,
            'backupId' => 'BCK-2026-0003',
            'name' => 'files-backup-2026-05-27-2300.zip',
            'type' => 'files',
            'typeLabel' => 'Files Backup',
            'status' => 'completed',
            'statusLabel' => 'Completed',
            'size' => '238 MB',
            'sizeBytes' => 249561088,
            'storage' => 'Local Storage',
            'createdBy' => 'Super Admin',
            'createdAt' => '27 Mei 2026, 23:00 WIB',
            'createdAtKey' => '2026-05-27',
            'duration' => '1m 56s',
            'includedItems' => [
                'Uploaded Media',
                'Public Assets',
                'Storage Files',
            ],
            'notes' => 'Backup media setelah upload banner terbaru.',
        ],
        [
            'id' => 4,
            'backupId' => 'BCK-2026-0004',
            'name' => 'database-backup-2026-05-27-0900.sql.gz',
            'type' => 'database',
            'typeLabel' => 'Database Backup',
            'status' => 'completed',
            'statusLabel' => 'Completed',
            'size' => '40 MB',
            'sizeBytes' => 41943040,
            'storage' => 'Local Storage',
            'createdBy' => 'Scheduled Backup',
            'createdAt' => '27 Mei 2026, 09:00 WIB',
            'createdAtKey' => '2026-05-27',
            'duration' => '39s',
            'includedItems' => [
                'PostgreSQL Database',
            ],
            'notes' => 'Backup database otomatis harian.',
        ],
        [
            'id' => 5,
            'backupId' => 'BCK-2026-0005',
            'name' => 'full-backup-2026-05-26-2200.zip',
            'type' => 'full',
            'typeLabel' => 'Full Backup',
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'size' => '-',
            'sizeBytes' => 0,
            'storage' => 'Local Storage',
            'createdBy' => 'Scheduled Backup',
            'createdAt' => '26 Mei 2026, 22:00 WIB',
            'createdAtKey' => '2026-05-26',
            'duration' => '1m 12s',
            'includedItems' => [
                'PostgreSQL Database',
                'Uploaded Media',
                'Storage Files',
            ],
            'notes' => 'Backup gagal karena storage sementara tidak mencukupi.',
        ],
        [
            'id' => 6,
            'backupId' => 'BCK-2026-0006',
            'name' => 'database-backup-2026-05-26-0900.sql.gz',
            'type' => 'database',
            'typeLabel' => 'Database Backup',
            'status' => 'completed',
            'statusLabel' => 'Completed',
            'size' => '38 MB',
            'sizeBytes' => 39845888,
            'storage' => 'Local Storage',
            'createdBy' => 'Scheduled Backup',
            'createdAt' => '26 Mei 2026, 09:00 WIB',
            'createdAtKey' => '2026-05-26',
            'duration' => '36s',
            'includedItems' => [
                'PostgreSQL Database',
            ],
            'notes' => 'Backup database otomatis harian.',
        ],
    ];

    $maintenanceHistory = [
        [
            'id' => 1,
            'action' => 'Clear Application Cache',
            'command' => 'php artisan cache:clear',
            'status' => 'success',
            'statusLabel' => 'Success',
            'executedBy' => 'Super Admin',
            'createdAt' => '28 Mei 2026, 15:28 WIB',
            'duration' => '2.4s',
        ],
        [
            'id' => 2,
            'action' => 'Optimize Application',
            'command' => 'php artisan optimize',
            'status' => 'success',
            'statusLabel' => 'Success',
            'executedBy' => 'Super Admin',
            'createdAt' => '28 Mei 2026, 15:26 WIB',
            'duration' => '4.8s',
        ],
        [
            'id' => 3,
            'action' => 'Restart Queue Worker',
            'command' => 'php artisan queue:restart',
            'status' => 'success',
            'statusLabel' => 'Success',
            'executedBy' => 'Super Admin',
            'createdAt' => '28 Mei 2026, 14:48 WIB',
            'duration' => '1.2s',
        ],
        [
            'id' => 4,
            'action' => 'Create Storage Link',
            'command' => 'php artisan storage:link',
            'status' => 'warning',
            'statusLabel' => 'Already Exists',
            'executedBy' => 'Super Admin',
            'createdAt' => '27 Mei 2026, 18:12 WIB',
            'duration' => '0.8s',
        ],
    ];
@endphp

<section
    x-data="backupMaintenanceManager(
        @js($backups),
        @js($maintenanceHistory)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                System Protection
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Backup & Maintenance
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola backup database dan file, jadwal backup otomatis, storage, serta perintah maintenance aplikasi.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="openScheduleModal()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🗓️ Scheduled Backup

            </button>

            <button
                type="button"
                @click="openCreateBackupModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Create Backup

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
                    ✅ Automatic Backup Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Lindungi Data Penting

                    <span class="gradient-text block">
                        Sebelum Terjadi Masalah
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Backup terjadwal membantu menjaga database, file media, dan konfigurasi aplikasi tetap aman ketika terjadi kesalahan sistem.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[420px]">

                @foreach([
                    [
                        'title' => 'Latest Backup',
                        'value' => '15:00 WIB',
                        'icon' => '🗂️',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Backup Files',
                        'value' => '42',
                        'icon' => '📦',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Storage Used',
                        'value' => '3,8 GB',
                        'icon' => '💾',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Backup Status',
                        'value' => 'Healthy',
                        'icon' => '✅',
                        'class' => 'text-green-400',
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
        MAIN NAVIGATION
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
        TAB 1 — BACKUP HISTORY
    ========================================================== --}}
    <div
        x-show="activeTab === 'history'"
        x-transition.opacity.duration.200ms
        class="space-y-6">

        {{-- Statistics --}}
        <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

            @foreach([
                [
                    'title' => 'Total Backups',
                    'value' => '42',
                    'icon' => '📦',
                    'iconClass' => 'bg-violet-500/20',
                    'valueClass' => 'text-violet-400',
                ],
                [
                    'title' => 'Database Backups',
                    'value' => '28',
                    'icon' => '🗄️',
                    'iconClass' => 'bg-cyan-500/20',
                    'valueClass' => 'text-cyan-400',
                ],
                [
                    'title' => 'Full Backups',
                    'value' => '10',
                    'icon' => '🗂️',
                    'iconClass' => 'bg-green-500/20',
                    'valueClass' => 'text-green-400',
                ],
                [
                    'title' => 'Files Backups',
                    'value' => '4',
                    'icon' => '🖼️',
                    'iconClass' => 'bg-yellow-500/20',
                    'valueClass' => 'text-yellow-400',
                ],
                [
                    'title' => 'Failed Backups',
                    'value' => '1',
                    'icon' => '❌',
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

                    <h2 class="mt-2 text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                        {{ $stat['value'] }}
                    </h2>

                </article>

            @endforeach

        </div>

        {{-- Filters --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    <h2 class="text-lg font-black sm:text-xl">
                        Backup History
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Cari dan kelola file backup yang tersimpan.
                    </p>

                </div>

                <p class="text-sm text-gray-400">

                    Menampilkan

                    <span
                        x-text="visibleBackupCount()"
                        class="font-black text-violet-400">
                    </span>

                    backup preview.

                </p>

            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_190px_auto]">

                <div>

                    <label
                        for="backup_search"
                        class="block text-xs font-semibold text-gray-300 sm:text-sm">

                        Cari Backup

                    </label>

                    <div class="relative mt-2">

                        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                            🔍
                        </div>

                        <input
                            id="backup_search"
                            name="backup_search"
                            x-model="search"
                            type="text"
                            placeholder="Backup ID, nama file, storage, atau pembuat..."
                            class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

                <div>

                    <label
                        for="backup_type"
                        class="block text-xs font-semibold text-gray-300 sm:text-sm">

                        Backup Type

                    </label>

                    <div class="relative mt-2">

                        <select
                            id="backup_type"
                            name="backup_type"
                            x-model="filterType"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="all">
                                Semua Type
                            </option>

                            <option value="database">
                                Database Backup
                            </option>

                            <option value="files">
                                Files Backup
                            </option>

                            <option value="full">
                                Full Backup
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <div>

                    <label
                        for="backup_status"
                        class="block text-xs font-semibold text-gray-300 sm:text-sm">

                        Status

                    </label>

                    <div class="relative mt-2">

                        <select
                            id="backup_status"
                            name="backup_status"
                            x-model="filterStatus"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="all">
                                Semua Status
                            </option>

                            <option value="completed">
                                Completed
                            </option>

                            <option value="failed">
                                Failed
                            </option>

                            <option value="processing">
                                Processing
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
                        @click="resetFilters()"
                        class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                        Reset

                    </button>

                </div>

            </div>

        </article>

        {{-- Backup Cards --}}
        <div class="space-y-4">

            <template
                x-for="backup in backups"
                :key="backup.id">

                <article
                    x-show="matchesBackup(backup)"
                    x-transition.opacity.duration.200ms
                    class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                    <div class="flex flex-col gap-5">

                        <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">

                            <div class="flex min-w-0 items-start gap-4">

                                <div
                                    :class="backupIconClass(backup.type)"
                                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-xl">

                                    <span x-text="backupIcon(backup.type)"></span>

                                </div>

                                <div class="min-w-0">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <h2
                                            x-text="backup.typeLabel"
                                            class="text-base font-black sm:text-lg">
                                        </h2>

                                        <span
                                            x-text="backup.statusLabel"
                                            :class="backupStatusClass(backup.status)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-black">
                                        </span>

                                    </div>

                                    <p
                                        x-text="backup.name"
                                        class="mt-2 wrap-break-word text-sm font-bold leading-relaxed text-gray-300">
                                    </p>

                                    <button
                                        type="button"
                                        @click="copyText(backup.backupId, 'Backup ID')"
                                        class="mt-2 text-left text-xs font-black text-violet-400 transition hover:text-violet-300">

                                        <span x-text="backup.backupId"></span>

                                        <span class="ml-1">
                                            📋
                                        </span>

                                    </button>

                                </div>

                            </div>

                            <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-4">

                                <button
                                    type="button"
                                    @click="openDetailModal(backup)"
                                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                    Detail

                                </button>

                                <button
                                    type="button"
                                    @click="downloadBackup(backup)"
                                    :disabled="backup.status !== 'completed'"
                                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                                    Download

                                </button>

                                <button
                                    type="button"
                                    @click="openRestoreModal(backup)"
                                    :disabled="backup.status !== 'completed'"
                                    class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-4 py-3 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                                    Restore

                                </button>

                                <button
                                    type="button"
                                    @click="openDeleteModal(backup)"
                                    class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                    Delete

                                </button>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Size
                                </p>

                                <p
                                    x-text="backup.size"
                                    class="mt-1 text-xs font-black text-cyan-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Storage
                                </p>

                                <p
                                    x-text="backup.storage"
                                    class="mt-1 truncate text-xs font-black">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Created By
                                </p>

                                <p
                                    x-text="backup.createdBy"
                                    class="mt-1 truncate text-xs font-black">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Duration
                                </p>

                                <p
                                    x-text="backup.duration"
                                    class="mt-1 text-xs font-black text-yellow-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3 md:col-span-2 xl:col-span-2">

                                <p class="text-[10px] text-gray-500">
                                    Created At
                                </p>

                                <p
                                    x-text="backup.createdAt"
                                    class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                </p>

                            </article>

                        </div>

                        <article
                            x-show="backup.status === 'failed'"
                            class="rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

                            <p class="text-sm leading-relaxed text-red-300">

                                ⚠

                                <span x-text="backup.notes"></span>

                            </p>

                        </article>

                    </div>

                </article>

            </template>

        </div>

        {{-- Empty State --}}
        <div
            x-show="visibleBackupCount() === 0"
            x-cloak
            class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                🔍
            </div>

            <h2 class="mt-5 text-xl font-black sm:text-2xl">
                Backup Tidak Ditemukan
            </h2>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh riwayat backup.
            </p>

            <button
                type="button"
                @click="resetFilters()"
                class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

                Reset Filter

            </button>

        </div>

    </div>

    {{-- =========================================================
        TAB 2 — SCHEDULED BACKUP
    ========================================================== --}}
    <article
        x-show="activeTab === 'schedule'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Automatic Backup
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Scheduled Backup
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                    Atur backup otomatis agar database dan file penting tersimpan secara terjadwal.
                </p>

            </div>

            <button
                type="button"
                @click="schedule.enabled = !schedule.enabled"
                :class="schedule.enabled
                    ? 'border-green-500/20 bg-green-500/10 text-green-300'
                    : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                class="rounded-2xl border px-5 py-3.5 text-sm font-bold transition">

                <span x-text="schedule.enabled
                    ? '✅ Scheduled Backup ON'
                    : '⏸️ Scheduled Backup OFF'">
                </span>

            </button>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Schedule Settings --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Schedule Configuration
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="scheduled_backup_type"
                            class="block text-sm font-semibold text-gray-300">

                            Backup Type

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="scheduled_backup_type"
                                name="scheduled_backup_type"
                                x-model="schedule.type"
                                :disabled="!schedule.enabled"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                <option value="database">
                                    Database Backup
                                </option>

                                <option value="files">
                                    Files Backup
                                </option>

                                <option value="full">
                                    Full Backup
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="scheduled_frequency"
                            class="block text-sm font-semibold text-gray-300">

                            Frequency

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="scheduled_frequency"
                                name="scheduled_frequency"
                                x-model="schedule.frequency"
                                :disabled="!schedule.enabled"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                <option value="daily">
                                    Daily
                                </option>

                                <option value="weekly">
                                    Weekly
                                </option>

                                <option value="monthly">
                                    Monthly
                                </option>

                                <option value="every-6-hours">
                                    Every 6 Hours
                                </option>

                                <option value="every-12-hours">
                                    Every 12 Hours
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="scheduled_time"
                            class="block text-sm font-semibold text-gray-300">

                            Execution Time

                        </label>

                        <input
                            id="scheduled_time"
                            name="scheduled_time"
                            x-model="schedule.executionTime"
                            type="time"
                            :disabled="!schedule.enabled"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="scheduled_storage"
                            class="block text-sm font-semibold text-gray-300">

                            Storage Destination

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="scheduled_storage"
                                name="scheduled_storage"
                                x-model="schedule.storage"
                                :disabled="!schedule.enabled"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                <option value="local">
                                    Local Storage
                                </option>

                                <option value="s3">
                                    Amazon S3
                                </option>

                                <option value="google-drive">
                                    Google Drive
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

            </article>

            {{-- Retention Settings --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Retention Policy
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="retention_days"
                            class="block text-sm font-semibold text-gray-300">

                            Keep Backup Files

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="retention_days"
                                name="retention_days"
                                x-model.number="schedule.retentionDays"
                                type="number"
                                min="1"
                                max="365"
                                :disabled="!schedule.enabled"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-16 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                            <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-500">
                                days
                            </span>

                        </div>

                    </div>

                    <div>

                        <label
                            for="retention_max_files"
                            class="block text-sm font-semibold text-gray-300">

                            Maximum Backup Files

                        </label>

                        <input
                            id="retention_max_files"
                            name="retention_max_files"
                            x-model.number="schedule.maximumFiles"
                            type="number"
                            min="1"
                            max="500"
                            :disabled="!schedule.enabled"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <button
                        type="button"
                        @click="schedule.deleteExpired = !schedule.deleteExpired"
                        :disabled="!schedule.enabled"
                        :class="schedule.deleteExpired
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition disabled:cursor-not-allowed disabled:opacity-50">

                        <span>
                            🗑️ Auto Delete Expired Backup
                        </span>

                        <span x-text="schedule.deleteExpired ? 'ON' : 'OFF'"></span>

                    </button>

                    <button
                        type="button"
                        @click="schedule.notifyOnFailure = !schedule.notifyOnFailure"
                        :disabled="!schedule.enabled"
                        :class="schedule.notifyOnFailure
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition disabled:cursor-not-allowed disabled:opacity-50">

                        <span>
                            📧 Notify When Backup Failed
                        </span>

                        <span x-text="schedule.notifyOnFailure ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

            </article>

        </div>

        <article class="mt-6 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4 sm:p-5">

            <h3 class="font-black text-cyan-300">
                Schedule Preview
            </h3>

            <div class="mt-4 grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 lg:grid-cols-4">

                <article class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                    <p class="text-xs text-gray-500">
                        Status
                    </p>

                    <p
                        x-text="schedule.enabled ? 'Active' : 'Inactive'"
                        class="mt-2 text-sm font-black text-green-300">
                    </p>

                </article>

                <article class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                    <p class="text-xs text-gray-500">
                        Backup Type
                    </p>

                    <p
                        x-text="backupTypeLabel(schedule.type)"
                        class="mt-2 text-sm font-black">
                    </p>

                </article>

                <article class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                    <p class="text-xs text-gray-500">
                        Frequency
                    </p>

                    <p
                        x-text="frequencyLabel(schedule.frequency)"
                        class="mt-2 text-sm font-black">
                    </p>

                </article>

                <article class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                    <p class="text-xs text-gray-500">
                        Execution Time
                    </p>

                    <p
                        x-text="schedule.executionTime || '-'"
                        class="mt-2 text-sm font-black text-yellow-300">
                    </p>

                </article>

            </div>

        </article>

        <button
            type="button"
            @click="saveScheduleSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Scheduled Backup

        </button>

    </article>

    {{-- =========================================================
        TAB 3 — STORAGE MONITORING
    ========================================================== --}}
    <article
        x-show="activeTab === 'storage'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Storage Monitoring
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Storage Usage
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Pantau kapasitas backup, media, cache, log, dan file aplikasi.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">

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

                <div class="mt-6 space-y-4">

                    <template
                        x-for="storageItem in storageItems"
                        :key="storageItem.id">

                        <article class="rounded-3xl border border-white/10 bg-slate-950/50 p-4">

                            <div class="flex items-center justify-between gap-4">

                                <div class="flex min-w-0 items-center gap-3">

                                    <div
                                        :class="storageItem.iconClass"
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl text-xl">

                                        <span x-text="storageItem.icon"></span>

                                    </div>

                                    <div class="min-w-0">

                                        <h4
                                            x-text="storageItem.label"
                                            class="truncate text-sm font-black">
                                        </h4>

                                        <p
                                            x-text="storageItem.description"
                                            class="mt-1 truncate text-xs text-gray-500">
                                        </p>

                                    </div>

                                </div>

                                <p
                                    x-text="storageItem.size"
                                    class="shrink-0 text-sm font-black">
                                </p>

                            </div>

                            <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">

                                <div
                                    :style="`width: ${storageItem.percentage}%`"
                                    :class="storageItem.progressClass"
                                    class="h-full rounded-full">
                                </div>

                            </div>

                        </article>

                    </template>

                </div>

            </article>

            <div class="space-y-5">

                <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                    <p class="text-xs font-semibold uppercase tracking-widest text-green-300">
                        Storage Health
                    </p>

                    <h3 class="mt-3 text-xl font-black">
                        Healthy
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-gray-300">
                        Kapasitas storage masih mencukupi untuk menjalankan backup terjadwal.
                    </p>

                </article>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                    <p class="text-xs font-semibold uppercase tracking-widest text-yellow-300">
                        Recommended Action
                    </p>

                    <p class="mt-3 text-sm leading-relaxed text-gray-300">
                        Aktifkan penghapusan backup kedaluwarsa untuk mencegah penggunaan storage berlebih.
                    </p>

                </article>

                <button
                    type="button"
                    @click="cleanExpiredBackups()"
                    class="w-full rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20">

                    🗑️ Clean Expired Backups

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        TAB 4 — APPLICATION MAINTENANCE
    ========================================================== --}}
    <article
        x-show="activeTab === 'maintenance'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-red-400">
                Laravel Maintenance Tools
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Application Maintenance
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Jalankan perintah maintenance Laravel untuk membersihkan cache dan menjaga aplikasi tetap optimal.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

            <template
                x-for="tool in maintenanceTools"
                :key="tool.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/40 sm:p-5">

                    <div
                        :class="tool.iconClass"
                        class="flex h-12 w-12 items-center justify-center rounded-2xl text-xl">

                        <span x-text="tool.icon"></span>

                    </div>

                    <h3
                        x-text="tool.title"
                        class="mt-5 font-black">
                    </h3>

                    <p
                        x-text="tool.description"
                        class="mt-3 text-sm leading-relaxed text-gray-400">
                    </p>

                    <div class="mt-4 rounded-2xl border border-white/10 bg-slate-950 p-3">

                        <p
                            x-text="tool.command"
                            class="wrap-break-word font-mono text-xs leading-relaxed text-gray-300">
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="runMaintenanceTool(tool)"
                        class="mt-5 w-full rounded-2xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-sm font-bold text-violet-300 transition hover:bg-violet-500/20">

                        Run Command

                    </button>

                </article>

            </template>

        </div>

        <article class="mt-6 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

            <h3 class="font-black text-yellow-300">
                ⚠ Maintenance Command Warning
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                Pada tahap backend, jalankan perintah secara terbatas melalui service khusus. Jangan memberikan akses bebas untuk menjalankan command terminal dari frontend.
            </p>

        </article>

        <div class="mt-6">

            <h3 class="text-lg font-black">
                Maintenance History
            </h3>

            <div class="mt-4 space-y-3">

                <template
                    x-for="history in maintenanceHistory"
                    :key="history.id">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h4
                                        x-text="history.action"
                                        class="font-black">
                                    </h4>

                                    <span
                                        x-text="history.statusLabel"
                                        :class="maintenanceStatusClass(history.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <p
                                    x-text="history.command"
                                    class="mt-2 wrap-break-word font-mono text-xs leading-relaxed text-cyan-400">
                                </p>

                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:min-w-[420px]">

                                <article class="rounded-2xl bg-white/5 p-3">

                                    <p class="text-[10px] text-gray-500">
                                        Executed By
                                    </p>

                                    <p
                                        x-text="history.executedBy"
                                        class="mt-1 truncate text-xs font-black">
                                    </p>

                                </article>

                                <article class="rounded-2xl bg-white/5 p-3">

                                    <p class="text-[10px] text-gray-500">
                                        Duration
                                    </p>

                                    <p
                                        x-text="history.duration"
                                        class="mt-1 text-xs font-black text-yellow-400">
                                    </p>

                                </article>

                                <article class="col-span-2 rounded-2xl bg-white/5 p-3 sm:col-span-1">

                                    <p class="text-[10px] text-gray-500">
                                        Created At
                                    </p>

                                    <p
                                        x-text="history.createdAt"
                                        class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                    </p>

                                </article>

                            </div>

                        </div>

                    </article>

                </template>

            </div>

        </div>

    </article>

    {{-- =========================================================
        CREATE BACKUP MODAL
    ========================================================== --}}
    <div
        id="createBackupModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Manual Backup
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Create New Backup
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('createBackupModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label
                        for="create_backup_type"
                        class="block text-sm font-semibold text-gray-300">

                        Backup Type *

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="create_backup_type"
                            name="create_backup_type"
                            x-model="createForm.type"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="database">
                                Database Backup
                            </option>

                            <option value="files">
                                Files Backup
                            </option>

                            <option value="full">
                                Full Backup
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <div>

                    <label
                        for="create_backup_storage"
                        class="block text-sm font-semibold text-gray-300">

                        Storage Destination

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="create_backup_storage"
                            name="create_backup_storage"
                            x-model="createForm.storage"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="local">
                                Local Storage
                            </option>

                            <option value="s3">
                                Amazon S3
                            </option>

                            <option value="google-drive">
                                Google Drive
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <div>

                    <label
                        for="create_backup_notes"
                        class="block text-sm font-semibold text-gray-300">

                        Internal Notes

                    </label>

                    <textarea
                        id="create_backup_notes"
                        name="create_backup_notes"
                        x-model="createForm.notes"
                        rows="4"
                        placeholder="Tambahkan alasan atau catatan pembuatan backup..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

                <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                    <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                        Backup Preview
                    </p>

                    <div class="mt-4 space-y-3">

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-gray-400">
                                Backup Type
                            </span>

                            <span
                                x-text="backupTypeLabel(createForm.type)"
                                class="text-right text-sm font-black">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-gray-400">
                                Storage
                            </span>

                            <span
                                x-text="storageLabel(createForm.storage)"
                                class="text-right text-sm font-black">
                            </span>

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Backup full membutuhkan waktu lebih lama karena menyimpan database dan seluruh file media.
                    </p>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('createBackupModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createBackup()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Create Backup

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        BACKUP DETAIL MODAL
    ========================================================== --}}
    <div
        id="backupDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Backup Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Backup Detail
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('backupDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedBackup">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex items-start gap-4">

                            <div
                                :class="backupIconClass(selectedBackup.type)"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-xl">

                                <span x-text="backupIcon(selectedBackup.type)"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="selectedBackup.typeLabel"
                                        class="text-lg font-black">
                                    </h3>

                                    <span
                                        x-text="selectedBackup.statusLabel"
                                        :class="backupStatusClass(selectedBackup.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <p
                                    x-text="selectedBackup.name"
                                    class="mt-3 wrap-break-word text-sm font-bold leading-relaxed text-gray-300">
                                </p>

                                <p
                                    x-text="selectedBackup.backupId"
                                    class="mt-2 text-xs font-black text-violet-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                        <template
                            x-for="item in [
                                ['Size', selectedBackup.size],
                                ['Storage', selectedBackup.storage],
                                ['Created By', selectedBackup.createdBy],
                                ['Duration', selectedBackup.duration],
                                ['Created At', selectedBackup.createdAt],
                                ['Type', selectedBackup.typeLabel]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <p
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            Included Items
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-2">

                            <template
                                x-for="item in selectedBackup.includedItems"
                                :key="item">

                                <span
                                    x-text="item"
                                    class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-bold text-cyan-300">
                                </span>

                            </template>

                        </div>

                    </article>

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Internal Notes
                        </h3>

                        <p
                            x-text="selectedBackup.notes"
                            class="mt-3 text-sm leading-7 text-gray-300">
                        </p>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-3 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('backupDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="downloadBackup(selectedBackup)"
                    :disabled="selectedBackup?.status !== 'completed'"
                    class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                    Download

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('backupDetailModal');
                        openRestoreModal(selectedBackup);
                    "
                    :disabled="selectedBackup?.status !== 'completed'"
                    class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-5 py-3.5 text-sm font-bold text-yellow-300 transition hover:bg-yellow-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                    Restore

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        RESTORE CONFIRMATION MODAL
    ========================================================== --}}
    <div
        id="restoreBackupModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-yellow-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/10 text-2xl">
                    ♻️
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Restore Backup?
                </h2>

                <template x-if="selectedBackup">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Restore akan mengganti data aktif menggunakan file backup berikut:
                        </p>

                        <article class="mt-4 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                            <h3
                                x-text="selectedBackup.name"
                                class="wrap-break-word font-black">
                            </h3>

                            <p
                                x-text="selectedBackup.backupId"
                                class="mt-2 text-xs font-black text-yellow-300">
                            </p>

                        </article>

                        <p class="mt-4 text-sm font-bold leading-relaxed text-red-400">
                            ⚠ Buat backup terbaru sebelum melakukan restore pada production.
                        </p>

                        <div class="mt-5">

                            <label
                                for="restore_confirmation"
                                class="block text-sm font-semibold text-gray-300">

                                Ketik RESTORE untuk melanjutkan

                            </label>

                            <input
                                id="restore_confirmation"
                                name="restore_confirmation"
                                x-model="restoreConfirmation"
                                type="text"
                                placeholder="RESTORE"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500 transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                        </div>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('restoreBackupModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="restoreBackup()"
                    class="rounded-2xl bg-yellow-600 px-5 py-3.5 text-sm font-bold transition hover:bg-yellow-700">

                    Restore Backup

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DELETE CONFIRMATION MODAL
    ========================================================== --}}
    <div
        id="deleteBackupModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-red-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/10 text-2xl">
                    🗑️
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Delete Backup?
                </h2>

                <template x-if="selectedBackup">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            File backup berikut akan dihapus secara permanen:
                        </p>

                        <article class="mt-4 rounded-3xl border border-red-500/20 bg-red-500/10 p-4">

                            <h3
                                x-text="selectedBackup.name"
                                class="wrap-break-word font-black">
                            </h3>

                            <p
                                x-text="selectedBackup.backupId"
                                class="mt-2 text-xs font-black text-red-300">
                            </p>

                        </article>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('deleteBackupModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="deleteBackup()"
                    class="rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700">

                    Delete Backup

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function backupMaintenanceManager(
        initialBackups,
        initialMaintenanceHistory
    )
    {
        return {
            activeTab:
                'history',

            tabs: [
                {
                    id: 'history',
                    icon: '📦',
                    label: 'Backup History',
                },
                {
                    id: 'schedule',
                    icon: '🗓️',
                    label: 'Scheduled Backup',
                },
                {
                    id: 'storage',
                    icon: '💾',
                    label: 'Storage',
                },
                {
                    id: 'maintenance',
                    icon: '⚙️',
                    label: 'Maintenance',
                },
            ],

            backups:
                structuredClone(initialBackups),

            maintenanceHistory:
                structuredClone(initialMaintenanceHistory),

            search:
                '',

            filterType:
                'all',

            filterStatus:
                'all',

            selectedBackup:
                null,

            restoreConfirmation:
                '',

            createForm: {
                type:
                    'database',
                storage:
                    'local',
                notes:
                    '',
            },

            schedule: {
                enabled:
                    true,
                type:
                    'database',
                frequency:
                    'daily',
                executionTime:
                    '09:00',
                storage:
                    'local',
                retentionDays:
                    30,
                maximumFiles:
                    60,
                deleteExpired:
                    true,
                notifyOnFailure:
                    true,
            },

            storageItems: [
                {
                    id: 'backups',
                    icon: '📦',
                    iconClass:
                        'bg-violet-500/20 text-violet-300',
                    progressClass:
                        'bg-violet-500',
                    label:
                        'Backup Files',
                    description:
                        'Database, files, dan full backup.',
                    size:
                        '2,4 GB',
                    percentage:
                        63,
                },
                {
                    id: 'media',
                    icon: '🖼️',
                    iconClass:
                        'bg-cyan-500/20 text-cyan-300',
                    progressClass:
                        'bg-cyan-500',
                    label:
                        'Uploaded Media',
                    description:
                        'Banner, thumbnail, logo, dan media CMS.',
                    size:
                        '812 MB',
                    percentage:
                        21,
                },
                {
                    id: 'logs',
                    icon: '🧾',
                    iconClass:
                        'bg-yellow-500/20 text-yellow-300',
                    progressClass:
                        'bg-yellow-500',
                    label:
                        'Application Logs',
                    description:
                        'Laravel log dan activity logs.',
                    size:
                        '386 MB',
                    percentage:
                        10,
                },
                {
                    id: 'cache',
                    icon: '⚡',
                    iconClass:
                        'bg-green-500/20 text-green-300',
                    progressClass:
                        'bg-green-500',
                    label:
                        'Cache Files',
                    description:
                        'Application cache dan temporary files.',
                    size:
                        '202 MB',
                    percentage:
                        6,
                },
            ],

            maintenanceTools: [
                {
                    id:
                        'clear-cache',
                    icon:
                        '⚡',
                    iconClass:
                        'bg-yellow-500/20 text-yellow-300',
                    title:
                        'Clear Application Cache',
                    description:
                        'Membersihkan cache aplikasi Laravel.',
                    command:
                        'php artisan cache:clear',
                },
                {
                    id:
                        'clear-config',
                    icon:
                        '🧩',
                    iconClass:
                        'bg-cyan-500/20 text-cyan-300',
                    title:
                        'Clear Config Cache',
                    description:
                        'Membersihkan konfigurasi aplikasi yang tersimpan.',
                    command:
                        'php artisan config:clear',
                },
                {
                    id:
                        'clear-route',
                    icon:
                        '🛣️',
                    iconClass:
                        'bg-violet-500/20 text-violet-300',
                    title:
                        'Clear Route Cache',
                    description:
                        'Membersihkan cache daftar route Laravel.',
                    command:
                        'php artisan route:clear',
                },
                {
                    id:
                        'clear-view',
                    icon:
                        '🖼️',
                    iconClass:
                        'bg-green-500/20 text-green-300',
                    title:
                        'Clear Compiled Views',
                    description:
                        'Membersihkan file Blade yang sudah dikompilasi.',
                    command:
                        'php artisan view:clear',
                },
                {
                    id:
                        'optimize',
                    icon:
                        '🚀',
                    iconClass:
                        'bg-red-500/20 text-red-300',
                    title:
                        'Optimize Application',
                    description:
                        'Mengoptimalkan cache konfigurasi dan aplikasi.',
                    command:
                        'php artisan optimize',
                },
                {
                    id:
                        'storage-link',
                    icon:
                        '🔗',
                    iconClass:
                        'bg-blue-500/20 text-blue-300',
                    title:
                        'Create Storage Link',
                    description:
                        'Membuat symbolic link public storage.',
                    command:
                        'php artisan storage:link',
                },
                {
                    id:
                        'queue-restart',
                    icon:
                        '🔄',
                    iconClass:
                        'bg-orange-500/20 text-orange-300',
                    title:
                        'Restart Queue Worker',
                    description:
                        'Memberi sinyal agar queue worker melakukan restart.',
                    command:
                        'php artisan queue:restart',
                },
                {
                    id:
                        'optimize-clear',
                    icon:
                        '🧹',
                    iconClass:
                        'bg-pink-500/20 text-pink-300',
                    title:
                        'Clear Optimization Cache',
                    description:
                        'Membersihkan seluruh cache optimasi Laravel.',
                    command:
                        'php artisan optimize:clear',
                },
                {
                    id:
                        'schedule-run',
                    icon:
                        '🗓️',
                    iconClass:
                        'bg-indigo-500/20 text-indigo-300',
                    title:
                        'Run Scheduler Preview',
                    description:
                        'Menjalankan scheduler Laravel secara manual.',
                    command:
                        'php artisan schedule:run',
                },
            ],

            formatNumber(value)
            {
                return new Intl.NumberFormat('id-ID')
                    .format(Number(value) || 0);
            },

            matchesBackup(backup)
            {
                const keyword =
                    this.search
                        .trim()
                        .toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    backup.backupId
                        .toLowerCase()
                        .includes(keyword) ||
                    backup.name
                        .toLowerCase()
                        .includes(keyword) ||
                    backup.storage
                        .toLowerCase()
                        .includes(keyword) ||
                    backup.createdBy
                        .toLowerCase()
                        .includes(keyword);

                const matchesType =
                    this.filterType === 'all' ||
                    backup.type === this.filterType;

                const matchesStatus =
                    this.filterStatus === 'all' ||
                    backup.status === this.filterStatus;

                return (
                    matchesSearch &&
                    matchesType &&
                    matchesStatus
                );
            },

            visibleBackupCount()
            {
                return this.backups.filter((backup) => {
                    return this.matchesBackup(backup);
                }).length;
            },

            resetFilters()
            {
                this.search =
                    '';

                this.filterType =
                    'all';

                this.filterStatus =
                    'all';

                showToast(
                    'info',
                    'Filter backup berhasil direset.'
                );
            },

            backupTypeLabel(type)
            {
                const labels = {
                    database:
                        'Database Backup',
                    files:
                        'Files Backup',
                    full:
                        'Full Backup',
                };

                return labels[type] ?? type;
            },

            storageLabel(storage)
            {
                const labels = {
                    local:
                        'Local Storage',
                    s3:
                        'Amazon S3',
                    'google-drive':
                        'Google Drive',
                };

                return labels[storage] ?? storage;
            },

            frequencyLabel(frequency)
            {
                const labels = {
                    daily:
                        'Daily',
                    weekly:
                        'Weekly',
                    monthly:
                        'Monthly',
                    'every-6-hours':
                        'Every 6 Hours',
                    'every-12-hours':
                        'Every 12 Hours',
                };

                return labels[frequency] ?? frequency;
            },

            backupIcon(type)
            {
                const icons = {
                    database:
                        '🗄️',
                    files:
                        '🖼️',
                    full:
                        '🗂️',
                };

                return icons[type] ?? '📦';
            },

            backupIconClass(type)
            {
                const classes = {
                    database:
                        'bg-cyan-500/20 text-cyan-300',
                    files:
                        'bg-yellow-500/20 text-yellow-300',
                    full:
                        'bg-violet-500/20 text-violet-300',
                };

                return classes[type] ?? classes.full;
            },

            backupStatusClass(status)
            {
                const classes = {
                    completed:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    processing:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    failed:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.processing;
            },

            maintenanceStatusClass(status)
            {
                const classes = {
                    success:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    warning:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    failed:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            openCreateBackupModal()
            {
                this.createForm = {
                    type:
                        'database',
                    storage:
                        'local',
                    notes:
                        '',
                };

                openModal('createBackupModal');
            },

            createBackup()
            {
                const generatedNumber =
                    String(
                        this.backups.length + 1
                    ).padStart(4, '0');

                const fileExtension =
                    this.createForm.type === 'database'
                        ? 'sql.gz'
                        : 'zip';

                const dateSlug =
                    new Date()
                        .toISOString()
                        .slice(0, 16)
                        .replace('T', '-')
                        .replace(':', '');

                const backup = {
                    id:
                        Date.now(),
                    backupId:
                        `BCK-2026-${generatedNumber}`,
                    name:
                        `${this.createForm.type}-backup-${dateSlug}.${fileExtension}`,
                    type:
                        this.createForm.type,
                    typeLabel:
                        this.backupTypeLabel(
                            this.createForm.type
                        ),
                    status:
                        'processing',
                    statusLabel:
                        'Processing',
                    size:
                        '-',
                    sizeBytes:
                        0,
                    storage:
                        this.storageLabel(
                            this.createForm.storage
                        ),
                    createdBy:
                        'Current Super Admin',
                    createdAt:
                        'Baru saja',
                    createdAtKey:
                        new Date()
                            .toISOString()
                            .slice(0, 10),
                    duration:
                        '-',
                    includedItems:
                        this.backupIncludedItems(
                            this.createForm.type
                        ),
                    notes:
                        this.createForm.notes.trim() ||
                        'Backup manual dari Super Admin Panel.',
                };

                this.backups.unshift(backup);

                closeModal('createBackupModal');

                showToast(
                    'success',
                    `${backup.typeLabel} berhasil dimulai sebagai preview UI.`
                );

                setTimeout(() => {
                    backup.status =
                        'completed';

                    backup.statusLabel =
                        'Completed';

                    backup.size =
                        this.estimatedBackupSize(
                            backup.type
                        );

                    backup.duration =
                        this.estimatedDuration(
                            backup.type
                        );

                    showToast(
                        'success',
                        `${backup.backupId} selesai dibuat sebagai preview UI.`
                    );
                }, 1600);
            },

            backupIncludedItems(type)
            {
                const items = {
                    database: [
                        'PostgreSQL Database',
                    ],
                    files: [
                        'Uploaded Media',
                        'Public Assets',
                        'Storage Files',
                    ],
                    full: [
                        'PostgreSQL Database',
                        'Uploaded Media',
                        'Public Assets',
                        'Storage Files',
                        'Configuration Snapshot',
                    ],
                };

                return items[type] ?? [];
            },

            estimatedBackupSize(type)
            {
                const sizes = {
                    database:
                        '44 MB',
                    files:
                        '242 MB',
                    full:
                        '292 MB',
                };

                return sizes[type] ?? '-';
            },

            estimatedDuration(type)
            {
                const durations = {
                    database:
                        '48s',
                    files:
                        '2m 02s',
                    full:
                        '2m 54s',
                };

                return durations[type] ?? '-';
            },

            openDetailModal(backup)
            {
                this.selectedBackup =
                    backup;

                openModal('backupDetailModal');
            },

            downloadBackup(backup)
            {
                if (
                    !backup ||
                    backup.status !== 'completed'
                )
                {
                    showToast(
                        'warning',
                        'Backup belum tersedia untuk didownload.'
                    );

                    return;
                }

                showToast(
                    'success',
                    `${backup.name} akan didownload setelah backend storage terhubung.`
                );
            },

            openRestoreModal(backup)
            {
                if (
                    !backup ||
                    backup.status !== 'completed'
                )
                {
                    showToast(
                        'warning',
                        'Hanya backup completed yang dapat direstore.'
                    );

                    return;
                }

                this.selectedBackup =
                    backup;

                this.restoreConfirmation =
                    '';

                openModal('restoreBackupModal');
            },

            restoreBackup()
            {
                if (
                    this.restoreConfirmation
                        .trim()
                        .toUpperCase() !==
                    'RESTORE'
                )
                {
                    showToast(
                        'warning',
                        'Ketik RESTORE untuk melanjutkan.'
                    );

                    return;
                }

                const backupId =
                    this.selectedBackup.backupId;

                closeModal('restoreBackupModal');

                showToast(
                    'success',
                    `${backupId} akan direstore setelah backend backup service terhubung.`
                );
            },

            openDeleteModal(backup)
            {
                this.selectedBackup =
                    backup;

                openModal('deleteBackupModal');
            },

            deleteBackup()
            {
                if (!this.selectedBackup)
                {
                    return;
                }

                const backupId =
                    this.selectedBackup.backupId;

                this.backups =
                    this.backups.filter((backup) => {
                        return (
                            backup.id !==
                            this.selectedBackup.id
                        );
                    });

                closeModal('deleteBackupModal');

                this.selectedBackup =
                    null;

                showToast(
                    'success',
                    `${backupId} berhasil dihapus sebagai preview UI.`
                );
            },

            openScheduleModal()
            {
                this.activeTab =
                    'schedule';

                showToast(
                    'info',
                    'Halaman scheduled backup dibuka.'
                );
            },

            validateSchedule()
            {
                if (!this.schedule.enabled)
                {
                    return true;
                }

                if (
                    this.schedule.executionTime === ''
                )
                {
                    showToast(
                        'warning',
                        'Execution time wajib dipilih.'
                    );

                    return false;
                }

                if (
                    Number(
                        this.schedule.retentionDays
                    ) < 1 ||
                    Number(
                        this.schedule.retentionDays
                    ) > 365
                )
                {
                    showToast(
                        'warning',
                        'Retention days harus berada antara 1 sampai 365 hari.'
                    );

                    return false;
                }

                if (
                    Number(
                        this.schedule.maximumFiles
                    ) < 1 ||
                    Number(
                        this.schedule.maximumFiles
                    ) > 500
                )
                {
                    showToast(
                        'warning',
                        'Maximum backup files harus berada antara 1 sampai 500.'
                    );

                    return false;
                }

                return true;
            },

            saveScheduleSettings()
            {
                if (!this.validateSchedule())
                {
                    return;
                }

                showToast(
                    'success',
                    this.schedule.enabled
                        ? 'Scheduled backup berhasil disimpan sebagai preview UI.'
                        : 'Scheduled backup berhasil dinonaktifkan sebagai preview UI.'
                );
            },

            cleanExpiredBackups()
            {
                showToast(
                    'success',
                    'Backup kedaluwarsa akan dibersihkan setelah backend retention policy terhubung.'
                );
            },

            runMaintenanceTool(tool)
            {
                if (!tool)
                {
                    return;
                }

                const history = {
                    id:
                        Date.now(),
                    action:
                        tool.title,
                    command:
                        tool.command,
                    status:
                        'success',
                    statusLabel:
                        'Success',
                    executedBy:
                        'Current Super Admin',
                    createdAt:
                        'Baru saja',
                    duration:
                        '1.4s',
                };

                this.maintenanceHistory.unshift(
                    history
                );

                showToast(
                    'success',
                    `${tool.title} berhasil dijalankan sebagai preview UI.`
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
