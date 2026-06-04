@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE ACTIVITY LOGS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data berikut masih berupa dummy untuk tahap penyelesaian UI/UX.
    | Pada tahap backend, data akan berasal dari tabel activity_log
    | yang dibuat oleh package spatie/laravel-activitylog.
    |
    */

    $activityLogs = [
        [
            'id' => 1,
            'logId' => 'LOG-2026-0001',
            'actor' => 'Super Admin',
            'email' => 'superadmin@topupgame.com',
            'initial' => 'SA',
            'role' => 'super_admin',
            'roleLabel' => 'Super Admin',
            'module' => 'system-settings',
            'moduleLabel' => 'System Settings',
            'action' => 'update',
            'actionLabel' => 'Update',
            'description' => 'Mengubah konfigurasi identitas website dan informasi kontak support.',
            'subjectType' => 'Setting',
            'subjectId' => 'SET-SITE-001',
            'status' => 'success',
            'statusLabel' => 'Success',
            'ipAddress' => '103.152.118.42',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/148.0.0.0 Safari/537.36',
            'device' => 'Desktop',
            'browser' => 'Google Chrome',
            'platform' => 'Windows 10',
            'location' => 'Jakarta, Indonesia',
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 15:42 WIB',
            'before' => [
                'site_name' => 'TOPUP GAME',
                'support_email' => 'support@example.com',
                'maintenance_mode' => false,
            ],
            'after' => [
                'site_name' => 'TOPUPGAME',
                'support_email' => 'support@topupgame.com',
                'maintenance_mode' => false,
            ],
        ],
        [
            'id' => 2,
            'logId' => 'LOG-2026-0002',
            'actor' => 'Admin Catalog',
            'email' => 'catalog@topupgame.com',
            'initial' => 'AC',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'module' => 'products',
            'moduleLabel' => 'Product Management',
            'action' => 'create',
            'actionLabel' => 'Create',
            'description' => 'Menambahkan produk baru Mobile Legends 257 Diamond.',
            'subjectType' => 'Product',
            'subjectId' => 'PRD-MLBB-257',
            'status' => 'success',
            'statusLabel' => 'Success',
            'ipAddress' => '36.88.214.16',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/148.0.0.0 Safari/537.36',
            'device' => 'Desktop',
            'browser' => 'Google Chrome',
            'platform' => 'Windows 10',
            'location' => 'Depok, Indonesia',
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 15:20 WIB',
            'before' => [],
            'after' => [
                'sku' => 'MLBB-257',
                'name' => '257 Diamond',
                'game' => 'Mobile Legends',
                'price' => 68500,
                'status' => 'active',
            ],
        ],
        [
            'id' => 3,
            'logId' => 'LOG-2026-0003',
            'actor' => 'Admin Finance',
            'email' => 'finance@topupgame.com',
            'initial' => 'AF',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'module' => 'payments',
            'moduleLabel' => 'Payment Management',
            'action' => 'update',
            'actionLabel' => 'Update',
            'description' => 'Mengubah biaya admin metode pembayaran BCA Virtual Account.',
            'subjectType' => 'Payment Method',
            'subjectId' => 'PAY-BCA-VA',
            'status' => 'success',
            'statusLabel' => 'Success',
            'ipAddress' => '114.10.118.201',
            'userAgent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 Version/17.4 Safari/605.1.15',
            'device' => 'Laptop',
            'browser' => 'Safari',
            'platform' => 'macOS',
            'location' => 'Bandung, Indonesia',
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 14:56 WIB',
            'before' => [
                'fee_type' => 'fixed',
                'fee_value' => 3500,
                'minimum_amount' => 10000,
            ],
            'after' => [
                'fee_type' => 'fixed',
                'fee_value' => 4000,
                'minimum_amount' => 10000,
            ],
        ],
        [
            'id' => 4,
            'logId' => 'LOG-2026-0004',
            'actor' => 'Admin Content',
            'email' => 'content@topupgame.com',
            'initial' => 'AD',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'module' => 'blogs',
            'moduleLabel' => 'Blog & News',
            'action' => 'publish',
            'actionLabel' => 'Publish',
            'description' => 'Mempublikasikan artikel panduan top up Mobile Legends.',
            'subjectType' => 'Blog Article',
            'subjectId' => 'BLOG-2026-0012',
            'status' => 'success',
            'statusLabel' => 'Success',
            'ipAddress' => '125.161.84.22',
            'userAgent' => 'Mozilla/5.0 (Linux; Android 15; SM-S928B) AppleWebKit/537.36 Chrome/147.0.0.0 Mobile Safari/537.36',
            'device' => 'Mobile',
            'browser' => 'Google Chrome Mobile',
            'platform' => 'Android 15',
            'location' => 'Bekasi, Indonesia',
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 14:30 WIB',
            'before' => [
                'status' => 'draft',
                'published_at' => null,
            ],
            'after' => [
                'status' => 'published',
                'published_at' => '28 Mei 2026, 14:30 WIB',
            ],
        ],
        [
            'id' => 5,
            'logId' => 'LOG-2026-0005',
            'actor' => 'Admin Customer',
            'email' => 'customer@topupgame.com',
            'initial' => 'AU',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'module' => 'customers',
            'moduleLabel' => 'Customer Management',
            'action' => 'update',
            'actionLabel' => 'Update',
            'description' => 'Mengubah status akun pelanggan menjadi suspended untuk pemeriksaan manual.',
            'subjectType' => 'Customer',
            'subjectId' => 'CUS-2026-0005',
            'status' => 'warning',
            'statusLabel' => 'Review Required',
            'ipAddress' => '182.253.120.18',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Firefox/139.0',
            'device' => 'Desktop',
            'browser' => 'Mozilla Firefox',
            'platform' => 'Windows 10',
            'location' => 'Tangerang, Indonesia',
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 13:18 WIB',
            'before' => [
                'customer_id' => 'CUS-2026-0005',
                'account_status' => 'active',
                'suspend_reason' => null,
            ],
            'after' => [
                'customer_id' => 'CUS-2026-0005',
                'account_status' => 'suspended',
                'suspend_reason' => 'Pemeriksaan transaksi gagal berulang.',
            ],
        ],
        [
            'id' => 6,
            'logId' => 'LOG-2026-0006',
            'actor' => 'Super Admin',
            'email' => 'superadmin@topupgame.com',
            'initial' => 'SA',
            'role' => 'super_admin',
            'roleLabel' => 'Super Admin',
            'module' => 'api-settings',
            'moduleLabel' => 'API Settings',
            'action' => 'test',
            'actionLabel' => 'Connection Test',
            'description' => 'Melakukan pengujian koneksi API Digiflazz dari halaman API Settings.',
            'subjectType' => 'API Integration',
            'subjectId' => 'API-DIGIFLAZZ',
            'status' => 'success',
            'statusLabel' => 'Success',
            'ipAddress' => '103.152.118.42',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/148.0.0.0 Safari/537.36',
            'device' => 'Desktop',
            'browser' => 'Google Chrome',
            'platform' => 'Windows 10',
            'location' => 'Jakarta, Indonesia',
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 12:46 WIB',
            'before' => [],
            'after' => [
                'provider' => 'Digiflazz',
                'environment' => 'production',
                'connection_status' => 'connected',
                'response_time' => '184 ms',
            ],
        ],
        [
            'id' => 7,
            'logId' => 'LOG-2026-0007',
            'actor' => 'Admin Catalog',
            'email' => 'catalog@topupgame.com',
            'initial' => 'AC',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'module' => 'promos',
            'moduleLabel' => 'Promo Management',
            'action' => 'delete',
            'actionLabel' => 'Delete',
            'description' => 'Menghapus promo lama yang sudah kedaluwarsa.',
            'subjectType' => 'Promo',
            'subjectId' => 'PROMO-PUBGUC5K',
            'status' => 'success',
            'statusLabel' => 'Success',
            'ipAddress' => '36.88.214.16',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/148.0.0.0 Safari/537.36',
            'device' => 'Desktop',
            'browser' => 'Google Chrome',
            'platform' => 'Windows 10',
            'location' => 'Depok, Indonesia',
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 22:18 WIB',
            'before' => [
                'code' => 'PUBGUC5K',
                'title' => 'Voucher PUBG Mobile Rp 5.000',
                'status' => 'expired',
                'quota' => 200,
                'used' => 200,
            ],
            'after' => [],
        ],
        [
            'id' => 8,
            'logId' => 'LOG-2026-0008',
            'actor' => 'Unknown User',
            'email' => 'unknown',
            'initial' => '?',
            'role' => 'guest',
            'roleLabel' => 'Guest',
            'module' => 'authentication',
            'moduleLabel' => 'Authentication',
            'action' => 'login-failed',
            'actionLabel' => 'Login Failed',
            'description' => 'Percobaan login gagal karena email atau password tidak valid.',
            'subjectType' => 'Authentication',
            'subjectId' => '-',
            'status' => 'danger',
            'statusLabel' => 'Security Alert',
            'ipAddress' => '45.146.164.112',
            'userAgent' => 'Mozilla/5.0 (Linux; Android 13; Pixel 7 Pro) AppleWebKit/537.36 Chrome/146.0.0.0 Mobile Safari/537.36',
            'device' => 'Mobile',
            'browser' => 'Google Chrome Mobile',
            'platform' => 'Android 13',
            'location' => 'Unknown Location',
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 21:04 WIB',
            'before' => [],
            'after' => [
                'attempted_email' => 'admin@example.com',
                'result' => 'invalid_credentials',
                'blocked' => false,
            ],
        ],
        [
            'id' => 9,
            'logId' => 'LOG-2026-0009',
            'actor' => 'Super Admin',
            'email' => 'superadmin@topupgame.com',
            'initial' => 'SA',
            'role' => 'super_admin',
            'roleLabel' => 'Super Admin',
            'module' => 'admins',
            'moduleLabel' => 'Admin Management',
            'action' => 'create',
            'actionLabel' => 'Create',
            'description' => 'Menambahkan akun admin baru untuk pengelolaan konten.',
            'subjectType' => 'Admin Account',
            'subjectId' => 'ADM-2026-0014',
            'status' => 'success',
            'statusLabel' => 'Success',
            'ipAddress' => '103.152.118.42',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/148.0.0.0 Safari/537.36',
            'device' => 'Desktop',
            'browser' => 'Google Chrome',
            'platform' => 'Windows 10',
            'location' => 'Jakarta, Indonesia',
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 19:42 WIB',
            'before' => [],
            'after' => [
                'name' => 'Admin Content',
                'email' => 'content@topupgame.com',
                'role' => 'admin',
                'status' => 'active',
            ],
        ],
        [
            'id' => 10,
            'logId' => 'LOG-2026-0010',
            'actor' => 'Queue Worker',
            'email' => 'system@topupgame.com',
            'initial' => 'Q',
            'role' => 'system',
            'roleLabel' => 'System',
            'module' => 'queue-monitoring',
            'moduleLabel' => 'Queue Monitoring',
            'action' => 'failed',
            'actionLabel' => 'Job Failed',
            'description' => 'Queue job pengecekan transaksi mengalami kegagalan dan menunggu retry otomatis.',
            'subjectType' => 'Queue Job',
            'subjectId' => 'JOB-TRX-1040',
            'status' => 'danger',
            'statusLabel' => 'Failed',
            'ipAddress' => '127.0.0.1',
            'userAgent' => 'Laravel Queue Worker',
            'device' => 'Server',
            'browser' => '-',
            'platform' => 'Linux Server',
            'location' => 'Internal Server',
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 18:26 WIB',
            'before' => [
                'job_status' => 'processing',
                'retry_count' => 1,
            ],
            'after' => [
                'job_status' => 'failed',
                'retry_count' => 2,
                'error' => 'Provider response timeout.',
            ],
        ],
    ];
@endphp

<section
    x-data="activityLogsManager(@js($activityLogs))"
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
                Activity Logs
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau aktivitas admin, perubahan data, akses sistem, percobaan login, dan proses otomatis secara terpusat.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="refreshLogs()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🔄 Refresh Logs

            </button>

            <button
                type="button"
                @click="openExportModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Logs

            </button>

        </div>

    </div>

    {{-- =========================================================
        SYSTEM OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Activity Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Audit Perubahan Sistem

                    <span class="gradient-text block">
                        Secara Transparan
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Setiap aktivitas penting dicatat agar keamanan, akuntabilitas, dan proses investigasi tetap terjaga.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-102.5">

                @foreach([
                    [
                        'title' => 'Logs Today',
                        'value' => '284',
                        'icon' => '🧾',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Admin Actions',
                        'value' => '218',
                        'icon' => '👤',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Security Alerts',
                        'value' => '12',
                        'icon' => '🛡️',
                        'class' => 'text-red-400',
                    ],
                    [
                        'title' => 'System Events',
                        'value' => '54',
                        'icon' => '⚙️',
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
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Logs',
                'value' => '18.428',
                'icon' => '🗂️',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Create Actions',
                'value' => '2.846',
                'icon' => '＋',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Update Actions',
                'value' => '8.924',
                'icon' => '✏️',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Delete Actions',
                'value' => '426',
                'icon' => '🗑️',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Security Alerts',
                'value' => '68',
                'icon' => '🚨',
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

    {{-- =========================================================
        FILTER PANEL
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Activity Logs
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari aktivitas berdasarkan log ID, pelaku, email, modul, deskripsi, subject, atau alamat IP.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>

                log preview.

            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-[minmax(0,1fr)_170px_190px_180px_160px_160px_auto]">

            {{-- Search --}}
            <div>

                <label
                    for="activity_log_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Aktivitas

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="activity_log_search"
                        name="activity_log_search"
                        x-model="search"
                        type="text"
                        placeholder="Log ID, actor, email, IP, atau deskripsi..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            {{-- Role --}}
            <div>

                <label
                    for="activity_role"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Role

                </label>

                <div class="relative mt-2">

                    <select
                        id="activity_role"
                        name="activity_role"
                        x-model="role"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Role
                        </option>

                        <option value="super_admin">
                            Super Admin
                        </option>

                        <option value="admin">
                            Admin
                        </option>

                        <option value="guest">
                            Guest
                        </option>

                        <option value="system">
                            System
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Module --}}
            <div>

                <label
                    for="activity_module"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Module

                </label>

                <div class="relative mt-2">

                    <select
                        id="activity_module"
                        name="activity_module"
                        x-model="module"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Module</option>
                        <option value="system-settings">System Settings</option>
                        <option value="products">Product Management</option>
                        <option value="payments">Payment Management</option>
                        <option value="blogs">Blog & News</option>
                        <option value="customers">Customer Management</option>
                        <option value="api-settings">API Settings</option>
                        <option value="promos">Promo Management</option>
                        <option value="authentication">Authentication</option>
                        <option value="admins">Admin Management</option>
                        <option value="queue-monitoring">Queue Monitoring</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Action --}}
            <div>

                <label
                    for="activity_action"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Action

                </label>

                <div class="relative mt-2">

                    <select
                        id="activity_action"
                        name="activity_action"
                        x-model="action"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Action</option>
                        <option value="create">Create</option>
                        <option value="update">Update</option>
                        <option value="delete">Delete</option>
                        <option value="publish">Publish</option>
                        <option value="test">Connection Test</option>
                        <option value="login-failed">Login Failed</option>
                        <option value="failed">Job Failed</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Start Date --}}
            <div>

                <label
                    for="activity_start_date"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Start Date

                </label>

                <input
                    id="activity_start_date"
                    name="activity_start_date"
                    x-model="startDate"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

            {{-- End Date --}}
            <div>

                <label
                    for="activity_end_date"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    End Date

                </label>

                <input
                    id="activity_end_date"
                    name="activity_end_date"
                    x-model="endDate"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

            {{-- Reset --}}
            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 2xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

        <p
            x-show="hasInvalidDateRange()"
            x-cloak
            class="mt-4 text-sm font-bold text-red-400">

            ⚠ Start date tidak boleh melebihi end date.

        </p>

    </article>

    {{-- =========================================================
        ACTIVITY LOG CARDS
    ========================================================== --}}
    <div class="space-y-4">

        <template
            x-for="log in activityLogs"
            :key="log.id">

            <article
                x-show="matches(log)"
                x-transition.opacity.duration.200ms
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex flex-col gap-5">

                    {{-- Top Section --}}
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">

                        {{-- Actor --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="roleAvatarClass(log.role)"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-sm font-black">

                                <span x-text="log.initial"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2
                                        x-text="log.actor"
                                        class="wrap-break-word text-base font-black sm:text-lg">
                                    </h2>

                                    <span
                                        x-text="log.roleLabel"
                                        :class="roleClass(log.role)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-text="log.statusLabel"
                                        :class="statusClass(log.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <p
                                    x-text="log.email"
                                    class="mt-2 wrap-break-word text-sm text-gray-400">
                                </p>

                                <button
                                    type="button"
                                    @click="copyText(log.logId, 'Log ID')"
                                    class="mt-2 wrap-break-word text-left text-xs font-bold text-violet-400 transition hover:text-violet-300">

                                    <span x-text="log.logId"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-3">

                            <button
                                type="button"
                                @click="openDetail(log)"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="copyText(log.ipAddress, 'IP address')"
                                class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Copy IP

                            </button>

                            <button
                                type="button"
                                @click="flagLog(log)"
                                class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-4 py-3 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                Flag

                            </button>

                        </div>

                    </div>

                    {{-- Description --}}
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-start gap-3">

                            <div
                                :class="actionIconClass(log.action)"
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-base">

                                <span x-text="actionIcon(log.action)"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span
                                        x-text="log.actionLabel"
                                        :class="actionClass(log.action)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                    <span
                                        x-text="log.moduleLabel"
                                        class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold text-gray-300">
                                    </span>

                                </div>

                                <p
                                    x-text="log.description"
                                    class="mt-3 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Metadata --}}
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Subject
                            </p>

                            <p
                                x-text="log.subjectType"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Subject ID
                            </p>

                            <p
                                x-text="log.subjectId"
                                class="mt-1 truncate text-xs font-black text-violet-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                IP Address
                            </p>

                            <p
                                x-text="log.ipAddress"
                                class="mt-1 truncate text-xs font-black text-cyan-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Device
                            </p>

                            <p
                                x-text="log.device"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Location
                            </p>

                            <p
                                x-text="log.location"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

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

            </article>

        </template>

    </div>

    {{-- =========================================================
        EMPTY STATE
    ========================================================== --}}
    <div
        x-show="visibleCount() === 0"
        x-cloak
        class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Activity Log Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain, ubah rentang tanggal, atau reset filter untuk menampilkan seluruh aktivitas.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        PAGINATION PREVIEW
    ========================================================== --}}
    <div
        x-show="visibleCount() > 0"
        class="flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

        <p class="text-sm text-gray-400">

            Menampilkan

            <span
                x-text="visibleCount()"
                class="font-black text-white">
            </span>

            log preview.

        </p>

        <div class="flex flex-wrap items-center gap-2">

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs text-gray-400 transition hover:bg-white/10">

                ← Previous

            </button>

            <button
                type="button"
                class="rounded-xl bg-violet-600 px-3 py-2.5 text-xs font-bold">

                1

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10">

                2

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10">

                Next →

            </button>

        </div>

    </div>

    {{-- =========================================================
        DETAIL ACTIVITY MODAL
    ========================================================== --}}
    <div
        id="activityLogDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Audit Trail Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Activity Log
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('activityLogDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <template x-if="selectedLog">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Identity --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 min-[480px]:flex-row min-[480px]:items-start min-[480px]:justify-between">

                            <div class="flex min-w-0 items-start gap-4">

                                <div
                                    :class="roleAvatarClass(selectedLog.role)"
                                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-sm font-black">

                                    <span x-text="selectedLog.initial"></span>

                                </div>

                                <div class="min-w-0">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <h3
                                            x-text="selectedLog.actor"
                                            class="wrap-break-word text-lg font-black sm:text-xl">
                                        </h3>

                                        <span
                                            x-text="selectedLog.roleLabel"
                                            :class="roleClass(selectedLog.role)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                        </span>

                                        <span
                                            x-text="selectedLog.statusLabel"
                                            :class="statusClass(selectedLog.status)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                        </span>

                                    </div>

                                    <p
                                        x-text="selectedLog.email"
                                        class="mt-2 wrap-break-word text-sm text-gray-300">
                                    </p>

                                    <p
                                        x-text="selectedLog.logId"
                                        class="mt-2 text-xs font-bold text-violet-300">
                                    </p>

                                </div>

                            </div>

                            <button
                                type="button"
                                @click="copyText(selectedLog.logId, 'Log ID')"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                📋 Copy Log ID

                            </button>

                        </div>

                    </article>

                    {{-- Description --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <div class="flex flex-wrap gap-2">

                            <span
                                x-text="selectedLog.actionLabel"
                                :class="actionClass(selectedLog.action)"
                                class="rounded-full border px-3 py-1 text-[10px] font-black">
                            </span>

                            <span
                                x-text="selectedLog.moduleLabel"
                                class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold text-gray-300">
                            </span>

                        </div>

                        <h3 class="mt-4 font-black">
                            Activity Description
                        </h3>

                        <p
                            x-text="selectedLog.description"
                            class="mt-3 text-sm leading-7 text-gray-300">
                        </p>

                    </article>

                    {{-- General Metadata --}}
                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                        <template
                            x-for="item in [
                                ['Subject Type', selectedLog.subjectType],
                                ['Subject ID', selectedLog.subjectId],
                                ['IP Address', selectedLog.ipAddress],
                                ['Location', selectedLog.location],
                                ['Device', selectedLog.device],
                                ['Browser', selectedLog.browser],
                                ['Platform', selectedLog.platform],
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

                    {{-- User Agent --}}
                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <div class="flex flex-col gap-3 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                            <div class="min-w-0">

                                <h3 class="font-black text-cyan-300">
                                    User Agent
                                </h3>

                                <p
                                    x-text="selectedLog.userAgent"
                                    class="mt-3 wrap-break-word text-sm leading-7 text-gray-300">
                                </p>

                            </div>

                            <button
                                type="button"
                                @click="copyText(selectedLog.userAgent, 'User agent')"
                                class="shrink-0 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                📋 Copy

                            </button>

                        </div>

                    </article>

                    {{-- Before and After Changes --}}
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                        {{-- Before --}}
                        <article class="min-w-0 rounded-3xl border border-red-500/20 bg-red-500/10 p-5">

                            <div class="flex items-center justify-between gap-3">

                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-widest text-red-300">
                                        Previous Data
                                    </p>

                                    <h3 class="mt-2 text-lg font-black">
                                        Before Changes
                                    </h3>

                                </div>

                                <span
                                    x-text="objectEntries(selectedLog.before).length"
                                    class="rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-xs font-black text-red-300">
                                </span>

                            </div>

                            <div
                                x-show="objectEntries(selectedLog.before).length > 0"
                                class="mt-5 space-y-3">

                                <template
                                    x-for="entry in objectEntries(selectedLog.before)"
                                    :key="`before-${entry[0]}`">

                                    <article class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                        <p
                                            x-text="entry[0]"
                                            class="wrap-break-word text-xs font-bold text-red-300">
                                        </p>

                                        <p
                                            x-text="formatValue(entry[1])"
                                            class="mt-2 wrap-break-word text-sm font-black text-gray-200">
                                        </p>

                                    </article>

                                </template>

                            </div>

                            <div
                                x-show="objectEntries(selectedLog.before).length === 0"
                                class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-sm text-gray-400">
                                    Tidak ada data sebelumnya.
                                </p>

                            </div>

                        </article>

                        {{-- After --}}
                        <article class="min-w-0 rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                            <div class="flex items-center justify-between gap-3">

                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-widest text-green-300">
                                        Current Data
                                    </p>

                                    <h3 class="mt-2 text-lg font-black">
                                        After Changes
                                    </h3>

                                </div>

                                <span
                                    x-text="objectEntries(selectedLog.after).length"
                                    class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-xs font-black text-green-300">
                                </span>

                            </div>

                            <div
                                x-show="objectEntries(selectedLog.after).length > 0"
                                class="mt-5 space-y-3">

                                <template
                                    x-for="entry in objectEntries(selectedLog.after)"
                                    :key="`after-${entry[0]}`">

                                    <article class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                        <p
                                            x-text="entry[0]"
                                            class="wrap-break-word text-xs font-bold text-green-300">
                                        </p>

                                        <p
                                            x-text="formatValue(entry[1])"
                                            class="mt-2 wrap-break-word text-sm font-black text-gray-200">
                                        </p>

                                    </article>

                                </template>

                            </div>

                            <div
                                x-show="objectEntries(selectedLog.after).length === 0"
                                class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-sm text-gray-400">
                                    Tidak ada data setelah perubahan.
                                </p>

                            </div>

                        </article>

                    </div>

                </div>

            </template>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-3 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('activityLogDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="copyText(selectedLog.ipAddress, 'IP address')"
                    class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                    Copy IP Address

                </button>

                <button
                    type="button"
                    @click="flagLog(selectedLog)"
                    class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-5 py-3.5 text-sm font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                    Flag for Review

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EXPORT LOGS MODAL
    ========================================================== --}}
    <div
        id="exportActivityLogsModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Audit Trail Export
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Export Activity Logs
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('exportActivityLogsModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Export Scope
                    </label>

                    <div class="relative mt-3">

                        <select
                            x-model="exportForm.scope"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="filtered">
                                Current Filter Result
                            </option>

                            <option value="today">
                                Logs Today
                            </option>

                            <option value="security">
                                Security Alerts Only
                            </option>

                            <option value="all">
                                All Activity Logs
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Export Format
                    </label>

                    <div class="mt-3 grid grid-cols-1 gap-3 min-[420px]:grid-cols-3">

                        <button
                            type="button"
                            @click="exportForm.format = 'csv'"
                            :class="exportForm.format === 'csv'
                                ? 'border-green-500/30 bg-green-500/15 text-green-300'
                                : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                            class="rounded-2xl border px-4 py-4 text-sm font-bold transition">

                            📄 CSV

                        </button>

                        <button
                            type="button"
                            @click="exportForm.format = 'excel'"
                            :class="exportForm.format === 'excel'
                                ? 'border-cyan-500/30 bg-cyan-500/15 text-cyan-300'
                                : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                            class="rounded-2xl border px-4 py-4 text-sm font-bold transition">

                            📊 Excel

                        </button>

                        <button
                            type="button"
                            @click="exportForm.format = 'pdf'"
                            :class="exportForm.format === 'pdf'
                                ? 'border-red-500/30 bg-red-500/15 text-red-300'
                                : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                            class="rounded-2xl border px-4 py-4 text-sm font-bold transition">

                            📕 PDF

                        </button>

                    </div>

                </div>

                <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                    <p class="text-xs font-semibold text-cyan-300">
                        Export Preview
                    </p>

                    <div class="mt-4 space-y-3 text-sm">

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-gray-400">
                                Scope
                            </span>

                            <span
                                x-text="exportScopeLabel(exportForm.scope)"
                                class="text-right font-black">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-gray-400">
                                Format
                            </span>

                            <span
                                x-text="exportForm.format.toUpperCase()"
                                class="font-black text-cyan-300">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-gray-400">
                                Filtered Results
                            </span>

                            <span
                                x-text="visibleCount()"
                                class="font-black text-violet-300">
                            </span>

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Activity log dapat mengandung informasi sensitif. File export hanya boleh diakses oleh Super Admin.
                    </p>

                </article>

            </div>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('exportActivityLogsModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="exportLogs()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Download Logs

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function activityLogsManager(initialLogs)
    {
        return {
            activityLogs: structuredClone(initialLogs),

            search: '',
            role: 'all',
            module: 'all',
            action: 'all',
            startDate: '',
            endDate: '',

            selectedLog: null,

            exportForm: {
                scope: 'filtered',
                format: 'excel',
            },

            matches(log)
            {
                if (this.hasInvalidDateRange())
                {
                    return false;
                }

                const keyword =
                    this.search
                        .trim()
                        .toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    log.logId
                        .toLowerCase()
                        .includes(keyword) ||
                    log.actor
                        .toLowerCase()
                        .includes(keyword) ||
                    log.email
                        .toLowerCase()
                        .includes(keyword) ||
                    log.description
                        .toLowerCase()
                        .includes(keyword) ||
                    log.moduleLabel
                        .toLowerCase()
                        .includes(keyword) ||
                    log.subjectType
                        .toLowerCase()
                        .includes(keyword) ||
                    log.subjectId
                        .toLowerCase()
                        .includes(keyword) ||
                    log.ipAddress
                        .toLowerCase()
                        .includes(keyword);

                const matchesRole =
                    this.role === 'all' ||
                    log.role === this.role;

                const matchesModule =
                    this.module === 'all' ||
                    log.module === this.module;

                const matchesAction =
                    this.action === 'all' ||
                    log.action === this.action;

                const matchesStartDate =
                    this.startDate === '' ||
                    log.dateKey >= this.startDate;

                const matchesEndDate =
                    this.endDate === '' ||
                    log.dateKey <= this.endDate;

                return (
                    matchesSearch &&
                    matchesRole &&
                    matchesModule &&
                    matchesAction &&
                    matchesStartDate &&
                    matchesEndDate
                );
            },

            visibleCount()
            {
                return this.activityLogs.filter((log) => {
                    return this.matches(log);
                }).length;
            },

            hasInvalidDateRange()
            {
                return (
                    this.startDate !== '' &&
                    this.endDate !== '' &&
                    this.startDate > this.endDate
                );
            },

            resetFilter()
            {
                this.search = '';
                this.role = 'all';
                this.module = 'all';
                this.action = 'all';
                this.startDate = '';
                this.endDate = '';

                showToast(
                    'info',
                    'Filter activity log berhasil direset.'
                );
            },

            roleClass(role)
            {
                const classes = {
                    super_admin:
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                    admin:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    guest:
                        'border-gray-500/20 bg-gray-500/10 text-gray-300',
                    system:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                };

                return classes[role] ?? classes.guest;
            },

            roleAvatarClass(role)
            {
                const classes = {
                    super_admin:
                        'bg-violet-600 text-white',
                    admin:
                        'bg-cyan-600 text-white',
                    guest:
                        'bg-gray-700 text-white',
                    system:
                        'bg-yellow-500 text-black',
                };

                return classes[role] ?? classes.guest;
            },

            statusClass(status)
            {
                const classes = {
                    success:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    warning:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    danger:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            actionClass(action)
            {
                const classes = {
                    create:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    update:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    delete:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    publish:
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                    test:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    'login-failed':
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    failed:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[action] ?? classes.update;
            },

            actionIconClass(action)
            {
                const classes = {
                    create:
                        'bg-green-500/20 text-green-300',
                    update:
                        'bg-cyan-500/20 text-cyan-300',
                    delete:
                        'bg-red-500/20 text-red-300',
                    publish:
                        'bg-violet-500/20 text-violet-300',
                    test:
                        'bg-yellow-500/20 text-yellow-300',
                    'login-failed':
                        'bg-red-500/20 text-red-300',
                    failed:
                        'bg-red-500/20 text-red-300',
                };

                return classes[action] ?? classes.update;
            },

            actionIcon(action)
            {
                const icons = {
                    create: '＋',
                    update: '✏️',
                    delete: '🗑️',
                    publish: '🚀',
                    test: '🔄',
                    'login-failed': '🚨',
                    failed: '⚠️',
                };

                return icons[action] ?? '🧾';
            },

            objectEntries(value)
            {
                if (
                    !value ||
                    typeof value !== 'object'
                )
                {
                    return [];
                }

                return Object.entries(value);
            },

            formatValue(value)
            {
                if (value === null)
                {
                    return 'null';
                }

                if (typeof value === 'boolean')
                {
                    return value
                        ? 'true'
                        : 'false';
                }

                if (typeof value === 'object')
                {
                    return JSON.stringify(
                        value,
                        null,
                        2
                    );
                }

                return String(value);
            },

            openDetail(log)
            {
                this.selectedLog = log;

                openModal(
                    'activityLogDetailModal'
                );
            },

            refreshLogs()
            {
                showToast(
                    'success',
                    'Activity logs berhasil diperbarui sebagai preview UI.'
                );
            },

            flagLog(log)
            {
                if (!log)
                {
                    return;
                }

                showToast(
                    'success',
                    `${log.logId} berhasil ditandai untuk pemeriksaan manual sebagai preview UI.`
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

            openExportModal()
            {
                this.exportForm = {
                    scope: 'filtered',
                    format: 'excel',
                };

                openModal(
                    'exportActivityLogsModal'
                );
            },

            exportScopeLabel(scope)
            {
                const labels = {
                    filtered:
                        'Current Filter Result',
                    today:
                        'Logs Today',
                    security:
                        'Security Alerts Only',
                    all:
                        'All Activity Logs',
                };

                return labels[scope] ?? scope;
            },

            exportLogs()
            {
                closeModal(
                    'exportActivityLogsModal'
                );

                showToast(
                    'success',
                    `${this.exportScopeLabel(
                        this.exportForm.scope
                    )} format ${this.exportForm.format.toUpperCase()} akan didownload setelah backend report terhubung.`
                );
            },
        };
    }
</script>

@endsection
