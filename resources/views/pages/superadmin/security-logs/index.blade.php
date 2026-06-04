@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE SECURITY LOGS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data berikut masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, data akan berasal dari database security_events,
    | blocked_ips, login_attempts, dan activity_log.
    |
    */

    $securityEvents = [
        [
            'id' => 1,
            'eventId' => 'SEC-2026-0001',
            'type' => 'login-failed',
            'typeLabel' => 'Login Failed',
            'severity' => 'high',
            'severityLabel' => 'High',
            'status' => 'unresolved',
            'statusLabel' => 'Unresolved',
            'title' => 'Multiple Failed Login Attempts',
            'description' => 'Terdapat lima percobaan login gagal dalam waktu kurang dari lima menit menggunakan email admin.',
            'email' => 'admin@example.com',
            'actor' => 'Unknown User',
            'role' => 'guest',
            'roleLabel' => 'Guest',
            'ipAddress' => '45.146.164.112',
            'country' => 'Unknown',
            'location' => 'Unknown Location',
            'device' => 'Mobile',
            'browser' => 'Google Chrome Mobile',
            'platform' => 'Android 13',
            'userAgent' => 'Mozilla/5.0 (Linux; Android 13; Pixel 7 Pro) AppleWebKit/537.36 Chrome/146.0.0.0 Mobile Safari/537.36',
            'attempts' => 5,
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 15:44 WIB',
            'resolvedAt' => '',
            'resolvedBy' => '',
            'notes' => 'Percobaan login gagal berulang. Periksa kemungkinan brute force.',
        ],
        [
            'id' => 2,
            'eventId' => 'SEC-2026-0002',
            'type' => 'suspicious-ip',
            'typeLabel' => 'Suspicious IP',
            'severity' => 'critical',
            'severityLabel' => 'Critical',
            'status' => 'unresolved',
            'statusLabel' => 'Unresolved',
            'title' => 'Suspicious IP Access Detected',
            'description' => 'Satu alamat IP mencoba mengakses beberapa endpoint admin tanpa session autentikasi.',
            'email' => '-',
            'actor' => 'Unknown User',
            'role' => 'guest',
            'roleLabel' => 'Guest',
            'ipAddress' => '185.220.101.42',
            'country' => 'Unknown',
            'location' => 'Unknown Location',
            'device' => 'Desktop',
            'browser' => 'Unknown Browser',
            'platform' => 'Linux',
            'userAgent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/145.0.0.0 Safari/537.36',
            'attempts' => 18,
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 15:20 WIB',
            'resolvedAt' => '',
            'resolvedBy' => '',
            'notes' => 'IP mengakses endpoint /admin, /superadmin, dan /api/settings tanpa session.',
        ],
        [
            'id' => 3,
            'eventId' => 'SEC-2026-0003',
            'type' => 'login-success',
            'typeLabel' => 'Login Success',
            'severity' => 'low',
            'severityLabel' => 'Low',
            'status' => 'resolved',
            'statusLabel' => 'Resolved',
            'title' => 'Super Admin Login Success',
            'description' => 'Super Admin berhasil login menggunakan perangkat yang sebelumnya telah dikenali.',
            'email' => 'superadmin@topupgame.com',
            'actor' => 'Super Admin',
            'role' => 'super_admin',
            'roleLabel' => 'Super Admin',
            'ipAddress' => '103.152.118.42',
            'country' => 'Indonesia',
            'location' => 'Jakarta, Indonesia',
            'device' => 'Desktop',
            'browser' => 'Google Chrome',
            'platform' => 'Windows 10',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/148.0.0.0 Safari/537.36',
            'attempts' => 1,
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 14:10 WIB',
            'resolvedAt' => '28 Mei 2026, 14:10 WIB',
            'resolvedBy' => 'System',
            'notes' => 'Login valid dari perangkat yang dikenal.',
        ],
        [
            'id' => 4,
            'eventId' => 'SEC-2026-0004',
            'type' => 'unauthorized-access',
            'typeLabel' => 'Unauthorized Access',
            'severity' => 'high',
            'severityLabel' => 'High',
            'status' => 'unresolved',
            'statusLabel' => 'Unresolved',
            'title' => 'Unauthorized Super Admin Route Access',
            'description' => 'Akun admin mencoba mengakses halaman yang hanya tersedia untuk Super Admin.',
            'email' => 'catalog@topupgame.com',
            'actor' => 'Admin Catalog',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'ipAddress' => '36.88.214.16',
            'country' => 'Indonesia',
            'location' => 'Depok, Indonesia',
            'device' => 'Desktop',
            'browser' => 'Google Chrome',
            'platform' => 'Windows 10',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/148.0.0.0 Safari/537.36',
            'attempts' => 2,
            'dateKey' => '2026-05-28',
            'createdAt' => '28 Mei 2026, 13:22 WIB',
            'resolvedAt' => '',
            'resolvedBy' => '',
            'notes' => 'Akses diblokir oleh middleware role.',
        ],
        [
            'id' => 5,
            'eventId' => 'SEC-2026-0005',
            'type' => 'brute-force',
            'typeLabel' => 'Brute Force',
            'severity' => 'critical',
            'severityLabel' => 'Critical',
            'status' => 'resolved',
            'statusLabel' => 'Resolved',
            'title' => 'Brute Force Login Detection',
            'description' => 'Sistem mendeteksi lebih dari dua puluh percobaan login gagal dari IP yang sama.',
            'email' => 'superadmin@topupgame.com',
            'actor' => 'Unknown User',
            'role' => 'guest',
            'roleLabel' => 'Guest',
            'ipAddress' => '91.240.118.72',
            'country' => 'Unknown',
            'location' => 'Unknown Location',
            'device' => 'Server Bot',
            'browser' => 'Automated Client',
            'platform' => 'Unknown',
            'userAgent' => 'python-requests/2.32.0',
            'attempts' => 24,
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 23:18 WIB',
            'resolvedAt' => '27 Mei 2026, 23:24 WIB',
            'resolvedBy' => 'Super Admin',
            'notes' => 'IP telah diblokir secara manual oleh Super Admin.',
        ],
        [
            'id' => 6,
            'eventId' => 'SEC-2026-0006',
            'type' => 'password-reset',
            'typeLabel' => 'Password Reset',
            'severity' => 'medium',
            'severityLabel' => 'Medium',
            'status' => 'resolved',
            'statusLabel' => 'Resolved',
            'title' => 'Admin Password Reset Requested',
            'description' => 'Admin Finance meminta reset password menggunakan email terdaftar.',
            'email' => 'finance@topupgame.com',
            'actor' => 'Admin Finance',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'ipAddress' => '114.10.118.201',
            'country' => 'Indonesia',
            'location' => 'Bandung, Indonesia',
            'device' => 'Laptop',
            'browser' => 'Safari',
            'platform' => 'macOS',
            'userAgent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 Version/17.4 Safari/605.1.15',
            'attempts' => 1,
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 20:14 WIB',
            'resolvedAt' => '27 Mei 2026, 20:16 WIB',
            'resolvedBy' => 'System',
            'notes' => 'Reset link dikirim ke email terdaftar.',
        ],
        [
            'id' => 7,
            'eventId' => 'SEC-2026-0007',
            'type' => 'new-device',
            'typeLabel' => 'New Device',
            'severity' => 'medium',
            'severityLabel' => 'Medium',
            'status' => 'unresolved',
            'statusLabel' => 'Unresolved',
            'title' => 'Login from New Device',
            'description' => 'Akun admin login dari perangkat baru yang belum pernah digunakan sebelumnya.',
            'email' => 'content@topupgame.com',
            'actor' => 'Admin Content',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'ipAddress' => '125.161.84.22',
            'country' => 'Indonesia',
            'location' => 'Bekasi, Indonesia',
            'device' => 'Mobile',
            'browser' => 'Google Chrome Mobile',
            'platform' => 'Android 15',
            'userAgent' => 'Mozilla/5.0 (Linux; Android 15; SM-S928B) AppleWebKit/537.36 Chrome/147.0.0.0 Mobile Safari/537.36',
            'attempts' => 1,
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 18:46 WIB',
            'resolvedAt' => '',
            'resolvedBy' => '',
            'notes' => 'Periksa apakah perangkat baru dikenali oleh pemilik akun.',
        ],
        [
            'id' => 8,
            'eventId' => 'SEC-2026-0008',
            'type' => 'rate-limit',
            'typeLabel' => 'Rate Limit',
            'severity' => 'medium',
            'severityLabel' => 'Medium',
            'status' => 'resolved',
            'statusLabel' => 'Resolved',
            'title' => 'API Rate Limit Triggered',
            'description' => 'Satu alamat IP mengirim request ke endpoint publik melebihi batas yang ditentukan.',
            'email' => '-',
            'actor' => 'Guest API Client',
            'role' => 'guest',
            'roleLabel' => 'Guest',
            'ipAddress' => '182.253.120.18',
            'country' => 'Indonesia',
            'location' => 'Tangerang, Indonesia',
            'device' => 'Desktop',
            'browser' => 'Mozilla Firefox',
            'platform' => 'Windows 10',
            'userAgent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Gecko/20100101 Firefox/139.0',
            'attempts' => 96,
            'dateKey' => '2026-05-27',
            'createdAt' => '27 Mei 2026, 16:20 WIB',
            'resolvedAt' => '27 Mei 2026, 16:21 WIB',
            'resolvedBy' => 'System',
            'notes' => 'Request ditolak sementara oleh rate limiter.',
        ],
    ];

    $blockedIps = [
        [
            'id' => 1,
            'ipAddress' => '91.240.118.72',
            'reason' => 'Brute-force login detection.',
            'blockedBy' => 'Super Admin',
            'blockedAt' => '27 Mei 2026, 23:24 WIB',
            'expiresAt' => 'Permanent',
            'status' => 'active',
        ],
        [
            'id' => 2,
            'ipAddress' => '185.220.101.42',
            'reason' => 'Suspicious endpoint access.',
            'blockedBy' => 'System Preview',
            'blockedAt' => '28 Mei 2026, 15:25 WIB',
            'expiresAt' => '30 Mei 2026, 15:25 WIB',
            'status' => 'active',
        ],
    ];
@endphp

<section
    x-data="securityLogsManager(@js($securityEvents), @js($blockedIps))"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-red-400 sm:text-sm">
                Security Monitoring
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Security Logs
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau login gagal, akses mencurigakan, perangkat baru, rate limit, dan tindakan keamanan sistem.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="openBlockedIpModal()"
                class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20">

                🚫 Blocked IPs

            </button>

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
        SECURITY OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-red-500/20 bg-linear-to-r from-red-950 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-red-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    🛡️ Security Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Lindungi Akses Sistem

                    <span class="gradient-text block">
                        Secara Proaktif
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Security logs membantu Super Admin mengenali ancaman sejak dini dan mengambil tindakan sebelum terjadi gangguan sistem.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-102.5">

                @foreach([
                    [
                        'title' => 'Security Events',
                        'value' => '148',
                        'icon' => '🛡️',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Critical Alerts',
                        'value' => '8',
                        'icon' => '🚨',
                        'class' => 'text-red-400',
                    ],
                    [
                        'title' => 'Blocked IPs',
                        'value' => '24',
                        'icon' => '🚫',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Resolved',
                        'value' => '116',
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
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Login Failed',
                'value' => '82',
                'icon' => '🔐',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
            [
                'title' => 'Suspicious IP',
                'value' => '18',
                'icon' => '🌐',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Unauthorized Access',
                'value' => '12',
                'icon' => '⛔',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'New Devices',
                'value' => '28',
                'icon' => '📱',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Rate Limited',
                'value' => '8',
                'icon' => '⚡',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-red-500/40 sm:p-5">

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
                    Filter Security Events
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari event berdasarkan event ID, actor, email, IP address, location, atau deskripsi.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="visibleCount()"
                    class="font-black text-red-400">
                </span>

                event preview.

            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-[minmax(0,1fr)_180px_180px_180px_160px_160px_auto]">

            <div>

                <label
                    for="security_log_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Security Event

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="security_log_search"
                        name="security_log_search"
                        x-model="search"
                        type="text"
                        placeholder="Event ID, actor, email, IP, atau deskripsi..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                </div>

            </div>

            <div>

                <label
                    for="security_severity"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Severity

                </label>

                <div class="relative mt-2">

                    <select
                        id="security_severity"
                        name="security_severity"
                        x-model="severity"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                        <option value="all">Semua Severity</option>
                        <option value="critical">Critical</option>
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="security_type"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Event Type

                </label>

                <div class="relative mt-2">

                    <select
                        id="security_type"
                        name="security_type"
                        x-model="type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                        <option value="all">Semua Type</option>
                        <option value="login-success">Login Success</option>
                        <option value="login-failed">Login Failed</option>
                        <option value="suspicious-ip">Suspicious IP</option>
                        <option value="unauthorized-access">Unauthorized Access</option>
                        <option value="brute-force">Brute Force</option>
                        <option value="password-reset">Password Reset</option>
                        <option value="new-device">New Device</option>
                        <option value="rate-limit">Rate Limit</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="security_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="security_status"
                        name="security_status"
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                        <option value="all">Semua Status</option>
                        <option value="unresolved">Unresolved</option>
                        <option value="resolved">Resolved</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="security_start_date"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Start Date

                </label>

                <input
                    id="security_start_date"
                    name="security_start_date"
                    x-model="startDate"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

            </div>

            <div>

                <label
                    for="security_end_date"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    End Date

                </label>

                <input
                    id="security_end_date"
                    name="security_end_date"
                    x-model="endDate"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

            </div>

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
        SECURITY EVENT CARDS
    ========================================================== --}}
    <div class="space-y-4">

        <template
            x-for="event in securityEvents"
            :key="event.id">

            <article
                x-show="matches(event)"
                x-transition.opacity.duration.200ms
                :class="event.severity === 'critical'
                    ? 'border-red-500/40'
                    : 'border-white/10 hover:border-red-500/30'"
                class="rounded-3xl border bg-slate-900 p-4 transition sm:p-5">

                <div class="flex flex-col gap-5">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="severityIconClass(event.severity)"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-xl">

                                <span x-text="eventIcon(event.type)"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span
                                        x-text="event.severityLabel"
                                        :class="severityClass(event.severity)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                    <span
                                        x-text="event.typeLabel"
                                        :class="typeClass(event.type)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-text="event.statusLabel"
                                        :class="statusClass(event.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <h2
                                    x-text="event.title"
                                    class="mt-3 wrap-break-word text-base font-black sm:text-lg">
                                </h2>

                                <p
                                    x-text="event.description"
                                    class="mt-2 text-sm leading-relaxed text-gray-400">
                                </p>

                                <button
                                    type="button"
                                    @click="copyText(event.eventId, 'Event ID')"
                                    class="mt-3 wrap-break-word text-left text-xs font-black text-red-400 transition hover:text-red-300">

                                    <span x-text="event.eventId"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-4">

                            <button
                                type="button"
                                @click="openDetail(event)"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="copyText(event.ipAddress, 'IP address')"
                                class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Copy IP

                            </button>

                            <button
                                type="button"
                                @click="openBlockIpModal(event)"
                                :disabled="isIpBlocked(event.ipAddress)"
                                :class="isIpBlocked(event.ipAddress)
                                    ? 'cursor-not-allowed border-gray-500/20 bg-gray-500/10 text-gray-500'
                                    : 'border-red-500/20 bg-red-500/10 text-red-300 hover:bg-red-500/20'"
                                class="rounded-xl border px-4 py-3 text-xs font-bold transition">

                                <span x-text="isIpBlocked(event.ipAddress) ? 'Blocked' : 'Block IP'"></span>

                            </button>

                            <button
                                type="button"
                                @click="resolveEvent(event)"
                                :disabled="event.status === 'resolved'"
                                :class="event.status === 'resolved'
                                    ? 'cursor-not-allowed border-gray-500/20 bg-gray-500/10 text-gray-500'
                                    : 'border-green-500/20 bg-green-500/10 text-green-300 hover:bg-green-500/20'"
                                class="rounded-xl border px-4 py-3 text-xs font-bold transition">

                                Resolve

                            </button>

                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Actor
                            </p>

                            <p
                                x-text="event.actor"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Email
                            </p>

                            <p
                                x-text="event.email"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                IP Address
                            </p>

                            <p
                                x-text="event.ipAddress"
                                class="mt-1 truncate text-xs font-black text-cyan-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Attempts
                            </p>

                            <p
                                x-text="formatNumber(event.attempts)"
                                class="mt-1 truncate text-xs font-black text-yellow-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Device
                            </p>

                            <p
                                x-text="event.device"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Created At
                            </p>

                            <p
                                x-text="event.createdAt"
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

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-red-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Security Event Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain, ubah rentang tanggal, atau reset filter untuk menampilkan event keamanan.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700 sm:w-auto">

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

            security event preview.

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
        SECURITY DETAIL MODAL
    ========================================================== --}}
    <div
        id="securityEventDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-red-400">
                        Security Event Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Security Event
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('securityEventDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedEvent">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-5">

                        <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap gap-2">

                                    <span
                                        x-text="selectedEvent.severityLabel"
                                        :class="severityClass(selectedEvent.severity)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                    <span
                                        x-text="selectedEvent.typeLabel"
                                        :class="typeClass(selectedEvent.type)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-text="selectedEvent.statusLabel"
                                        :class="statusClass(selectedEvent.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <h3
                                    x-text="selectedEvent.title"
                                    class="mt-4 wrap-break-word text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedEvent.description"
                                    class="mt-3 text-sm leading-7 text-gray-300">
                                </p>

                                <p
                                    x-text="selectedEvent.eventId"
                                    class="mt-3 text-xs font-black text-red-300">
                                </p>

                            </div>

                            <button
                                type="button"
                                @click="copyText(selectedEvent.eventId, 'Event ID')"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                📋 Copy Event ID

                            </button>

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                        <template
                            x-for="item in [
                                ['Actor', selectedEvent.actor],
                                ['Role', selectedEvent.roleLabel],
                                ['Email', selectedEvent.email],
                                ['IP Address', selectedEvent.ipAddress],
                                ['Country', selectedEvent.country],
                                ['Location', selectedEvent.location],
                                ['Attempts', formatNumber(selectedEvent.attempts)],
                                ['Created At', selectedEvent.createdAt],
                                ['Resolved At', selectedEvent.resolvedAt || '-'],
                                ['Resolved By', selectedEvent.resolvedBy || '-'],
                                ['Device', selectedEvent.device],
                                ['Browser', selectedEvent.browser],
                                ['Platform', selectedEvent.platform]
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

                        <div class="flex flex-col gap-3 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                            <div class="min-w-0">

                                <h3 class="font-black text-cyan-300">
                                    User Agent
                                </h3>

                                <p
                                    x-text="selectedEvent.userAgent"
                                    class="mt-3 wrap-break-word text-sm leading-7 text-gray-300">
                                </p>

                            </div>

                            <button
                                type="button"
                                @click="copyText(selectedEvent.userAgent, 'User agent')"
                                class="shrink-0 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                📋 Copy

                            </button>

                        </div>

                    </article>

                    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                        <h3 class="font-black text-yellow-300">
                            Security Notes
                        </h3>

                        <p
                            x-text="selectedEvent.notes"
                            class="mt-3 text-sm leading-7 text-gray-300">
                        </p>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-3 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('securityEventDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('securityEventDetailModal');
                        openBlockIpModal(selectedEvent);
                    "
                    :disabled="isIpBlocked(selectedEvent?.ipAddress)"
                    class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                    Block IP

                </button>

                <button
                    type="button"
                    @click="resolveEvent(selectedEvent)"
                    :disabled="selectedEvent?.status === 'resolved'"
                    class="rounded-2xl bg-green-600 px-5 py-3.5 text-sm font-bold transition hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">

                    Mark as Resolved

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        BLOCK IP MODAL
    ========================================================== --}}
    <div
        id="blockIpModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-red-500/20 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-red-400">
                        Security Action
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Block IP Address
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('blockIpModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="space-y-5 p-5 sm:p-7">

                <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-5">

                    <p class="text-xs font-semibold text-red-300">
                        IP Address
                    </p>

                    <h3
                        x-text="blockForm.ipAddress"
                        class="mt-2 wrap-break-word text-xl font-black">
                    </h3>

                </article>

                <div>

                    <label
                        for="block_ip_reason"
                        class="block text-sm font-semibold text-gray-300">

                        Block Reason *

                    </label>

                    <textarea
                        id="block_ip_reason"
                        name="block_ip_reason"
                        x-model="blockForm.reason"
                        rows="4"
                        placeholder="Tambahkan alasan pemblokiran..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">
                    </textarea>

                </div>

                <div>

                    <label
                        for="block_ip_duration"
                        class="block text-sm font-semibold text-gray-300">

                        Block Duration

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="block_ip_duration"
                            name="block_ip_duration"
                            x-model="blockForm.duration"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                            <option value="24-hours">
                                24 Hours
                            </option>

                            <option value="7-days">
                                7 Days
                            </option>

                            <option value="30-days">
                                30 Days
                            </option>

                            <option value="permanent">
                                Permanent
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Pastikan IP yang diblokir bukan milik admin aktif. Pada tahap backend, middleware akan menolak request dari IP tersebut.
                    </p>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('blockIpModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="confirmBlockIp()"
                    class="rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700">

                    Block IP Address

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        BLOCKED IP LIST MODAL
    ========================================================== --}}
    <div
        id="blockedIpListModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-red-400">
                        Access Control
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Blocked IP Addresses
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('blockedIpListModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-4 overflow-y-auto p-5 sm:p-7">

                <template
                    x-for="blockedIp in blockedIps"
                    :key="blockedIp.id">

                    <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-4 sm:p-5">

                        <div class="flex flex-col gap-4 min-[480px]:flex-row min-[480px]:items-start min-[480px]:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="blockedIp.ipAddress"
                                        class="wrap-break-word text-lg font-black">
                                    </h3>

                                    <span class="rounded-full border border-red-500/20 bg-red-500/10 px-3 py-1 text-[10px] font-black text-red-300">
                                        BLOCKED
                                    </span>

                                </div>

                                <p
                                    x-text="blockedIp.reason"
                                    class="mt-3 text-sm leading-relaxed text-gray-300">
                                </p>

                                <div class="mt-4 grid grid-cols-1 gap-3 min-[420px]:grid-cols-3">

                                    <div>

                                        <p class="text-[10px] text-gray-500">
                                            Blocked By
                                        </p>

                                        <p
                                            x-text="blockedIp.blockedBy"
                                            class="mt-1 text-xs font-black">
                                        </p>

                                    </div>

                                    <div>

                                        <p class="text-[10px] text-gray-500">
                                            Blocked At
                                        </p>

                                        <p
                                            x-text="blockedIp.blockedAt"
                                            class="mt-1 text-xs font-black">
                                        </p>

                                    </div>

                                    <div>

                                        <p class="text-[10px] text-gray-500">
                                            Expires At
                                        </p>

                                        <p
                                            x-text="blockedIp.expiresAt"
                                            class="mt-1 text-xs font-black text-yellow-300">
                                        </p>

                                    </div>

                                </div>

                            </div>

                            <div class="grid grid-cols-2 gap-2 min-[480px]:grid-cols-1">

                                <button
                                    type="button"
                                    @click="copyText(blockedIp.ipAddress, 'IP address')"
                                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                    Copy IP

                                </button>

                                <button
                                    type="button"
                                    @click="unblockIp(blockedIp)"
                                    class="rounded-xl border border-green-500/20 bg-green-500/10 px-4 py-3 text-xs font-bold text-green-300 transition hover:bg-green-500/20">

                                    Unblock

                                </button>

                            </div>

                        </div>

                    </article>

                </template>

                <div
                    x-show="blockedIps.length === 0"
                    x-cloak
                    class="rounded-3xl border border-white/10 bg-white/5 p-6 text-center">

                    <div class="text-3xl">
                        ✅
                    </div>

                    <h3 class="mt-4 text-lg font-black">
                        Tidak Ada Blocked IP
                    </h3>

                    <p class="mt-2 text-sm text-gray-400">
                        Saat ini tidak ada alamat IP yang diblokir.
                    </p>

                </div>

            </div>

            <div class="border-t border-white/10 px-5 py-5 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('blockedIpListModal')"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EXPORT SECURITY LOGS MODAL
    ========================================================== --}}
    <div
        id="exportSecurityLogsModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-red-400">
                        Security Report Export
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Export Security Logs
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('exportSecurityLogsModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Export Scope
                    </label>

                    <div class="relative mt-3">

                        <select
                            x-model="exportForm.scope"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                            <option value="filtered">
                                Current Filter Result
                            </option>

                            <option value="unresolved">
                                Unresolved Events
                            </option>

                            <option value="critical">
                                Critical Alerts Only
                            </option>

                            <option value="blocked-ips">
                                Blocked IP Addresses
                            </option>

                            <option value="all">
                                All Security Logs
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
                                class="font-black text-red-300">
                            </span>

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Security logs mengandung informasi sensitif. Pastikan file export hanya disimpan pada lokasi yang aman.
                    </p>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('exportSecurityLogsModal')"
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
    function securityLogsManager(initialEvents, initialBlockedIps)
    {
        return {
            securityEvents: structuredClone(initialEvents),
            blockedIps: structuredClone(initialBlockedIps),

            search: '',
            severity: 'all',
            type: 'all',
            status: 'all',
            startDate: '',
            endDate: '',

            selectedEvent: null,

            blockForm: {
                ipAddress: '',
                reason: '',
                duration: '24-hours',
                eventId: null,
            },

            exportForm: {
                scope: 'filtered',
                format: 'excel',
            },

            formatNumber(value)
            {
                return new Intl.NumberFormat('id-ID')
                    .format(Number(value) || 0);
            },

            matches(event)
            {
                if (this.hasInvalidDateRange())
                {
                    return false;
                }

                const keyword =
                    this.search.trim().toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    event.eventId
                        .toLowerCase()
                        .includes(keyword) ||
                    event.actor
                        .toLowerCase()
                        .includes(keyword) ||
                    event.email
                        .toLowerCase()
                        .includes(keyword) ||
                    event.ipAddress
                        .toLowerCase()
                        .includes(keyword) ||
                    event.location
                        .toLowerCase()
                        .includes(keyword) ||
                    event.title
                        .toLowerCase()
                        .includes(keyword) ||
                    event.description
                        .toLowerCase()
                        .includes(keyword);

                const matchesSeverity =
                    this.severity === 'all' ||
                    event.severity === this.severity;

                const matchesType =
                    this.type === 'all' ||
                    event.type === this.type;

                const matchesStatus =
                    this.status === 'all' ||
                    event.status === this.status;

                const matchesStartDate =
                    this.startDate === '' ||
                    event.dateKey >= this.startDate;

                const matchesEndDate =
                    this.endDate === '' ||
                    event.dateKey <= this.endDate;

                return (
                    matchesSearch &&
                    matchesSeverity &&
                    matchesType &&
                    matchesStatus &&
                    matchesStartDate &&
                    matchesEndDate
                );
            },

            visibleCount()
            {
                return this.securityEvents.filter((event) => {
                    return this.matches(event);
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
                this.severity = 'all';
                this.type = 'all';
                this.status = 'all';
                this.startDate = '';
                this.endDate = '';

                showToast(
                    'info',
                    'Filter security logs berhasil direset.'
                );
            },

            severityClass(severity)
            {
                const classes = {
                    critical:
                        'border-red-500/30 bg-red-500/20 text-red-300',
                    high:
                        'border-orange-500/30 bg-orange-500/20 text-orange-300',
                    medium:
                        'border-yellow-500/30 bg-yellow-500/20 text-yellow-300',
                    low:
                        'border-green-500/30 bg-green-500/20 text-green-300',
                };

                return classes[severity] ?? classes.low;
            },

            severityIconClass(severity)
            {
                const classes = {
                    critical:
                        'bg-red-500/20 text-red-300',
                    high:
                        'bg-orange-500/20 text-orange-300',
                    medium:
                        'bg-yellow-500/20 text-yellow-300',
                    low:
                        'bg-green-500/20 text-green-300',
                };

                return classes[severity] ?? classes.low;
            },

            typeClass(type)
            {
                const classes = {
                    'login-success':
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    'login-failed':
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    'suspicious-ip':
                        'border-orange-500/20 bg-orange-500/10 text-orange-300',
                    'unauthorized-access':
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                    'brute-force':
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    'password-reset':
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    'new-device':
                        'border-blue-500/20 bg-blue-500/10 text-blue-300',
                    'rate-limit':
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                };

                return classes[type] ?? classes['login-failed'];
            },

            statusClass(status)
            {
                const classes = {
                    unresolved:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    resolved:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                };

                return classes[status] ?? classes.unresolved;
            },

            eventIcon(type)
            {
                const icons = {
                    'login-success': '✅',
                    'login-failed': '🔐',
                    'suspicious-ip': '🌐',
                    'unauthorized-access': '⛔',
                    'brute-force': '🚨',
                    'password-reset': '🔑',
                    'new-device': '📱',
                    'rate-limit': '⚡',
                };

                return icons[type] ?? '🛡️';
            },

            openDetail(event)
            {
                this.selectedEvent = event;

                openModal('securityEventDetailModal');
            },

            resolveEvent(event)
            {
                if (!event)
                {
                    return;
                }

                if (event.status === 'resolved')
                {
                    showToast(
                        'info',
                        `${event.eventId} sudah berstatus resolved.`
                    );

                    return;
                }

                event.status = 'resolved';
                event.statusLabel = 'Resolved';
                event.resolvedAt = 'Baru saja';
                event.resolvedBy = 'Current Super Admin';

                showToast(
                    'success',
                    `${event.eventId} berhasil ditandai sebagai resolved.`
                );
            },

            isIpBlocked(ipAddress)
            {
                return this.blockedIps.some((item) => {
                    return (
                        item.ipAddress === ipAddress &&
                        item.status === 'active'
                    );
                });
            },

            openBlockIpModal(event)
            {
                if (!event)
                {
                    return;
                }

                if (this.isIpBlocked(event.ipAddress))
                {
                    showToast(
                        'warning',
                        `IP ${event.ipAddress} sudah diblokir.`
                    );

                    return;
                }

                this.selectedEvent = event;

                this.blockForm = {
                    ipAddress: event.ipAddress,
                    reason:
                        `Security event ${event.eventId}: ${event.title}`,
                    duration: '24-hours',
                    eventId: event.id,
                };

                openModal('blockIpModal');
            },

            durationLabel(duration)
            {
                const labels = {
                    '24-hours': '24 Hours',
                    '7-days': '7 Days',
                    '30-days': '30 Days',
                    permanent: 'Permanent',
                };

                return labels[duration] ?? duration;
            },

            confirmBlockIp()
            {
                if (this.blockForm.ipAddress.trim() === '')
                {
                    showToast(
                        'warning',
                        'IP address tidak ditemukan.'
                    );

                    return;
                }

                if (this.blockForm.reason.trim() === '')
                {
                    showToast(
                        'warning',
                        'Alasan pemblokiran wajib diisi.'
                    );

                    return;
                }

                if (this.isIpBlocked(this.blockForm.ipAddress))
                {
                    showToast(
                        'warning',
                        `IP ${this.blockForm.ipAddress} sudah diblokir.`
                    );

                    return;
                }

                this.blockedIps.unshift({
                    id: Date.now(),
                    ipAddress:
                        this.blockForm.ipAddress.trim(),
                    reason:
                        this.blockForm.reason.trim(),
                    blockedBy:
                        'Current Super Admin',
                    blockedAt:
                        'Baru saja',
                    expiresAt:
                        this.durationLabel(
                            this.blockForm.duration
                        ),
                    status:
                        'active',
                });

                closeModal('blockIpModal');

                showToast(
                    'success',
                    `IP ${this.blockForm.ipAddress} berhasil diblokir sebagai preview UI.`
                );
            },

            openBlockedIpModal()
            {
                openModal('blockedIpListModal');
            },

            unblockIp(blockedIp)
            {
                this.blockedIps =
                    this.blockedIps.filter((item) => {
                        return item.id !== blockedIp.id;
                    });

                showToast(
                    'success',
                    `IP ${blockedIp.ipAddress} berhasil dibuka kembali sebagai preview UI.`
                );
            },

            refreshLogs()
            {
                showToast(
                    'success',
                    'Security logs berhasil diperbarui sebagai preview UI.'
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

                openModal('exportSecurityLogsModal');
            },

            exportScopeLabel(scope)
            {
                const labels = {
                    filtered:
                        'Current Filter Result',
                    unresolved:
                        'Unresolved Events',
                    critical:
                        'Critical Alerts Only',
                    'blocked-ips':
                        'Blocked IP Addresses',
                    all:
                        'All Security Logs',
                };

                return labels[scope] ?? scope;
            },

            exportLogs()
            {
                closeModal('exportSecurityLogsModal');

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