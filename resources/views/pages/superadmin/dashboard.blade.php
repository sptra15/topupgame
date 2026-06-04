@extends('layouts.superadmin')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <x-ui.page-header
        title="Super Admin Dashboard"
        description="Pantau kondisi sistem, API provider, queue worker, keamanan, license, dan konfigurasi website dari satu halaman."
        icon="🛡️">

        <x-slot name="action">

            <x-ui.secondary-button
                type="button"
                onclick="showToast('info','Status sistem berhasil diperbarui.')">

                🔄 Refresh Status

            </x-ui.secondary-button>

            <x-ui.primary-button
                href="{{ route('superadmin.system-settings.index') }}">

                ⚙️ System Settings

            </x-ui.primary-button>

        </x-slot>

    </x-ui.page-header>

    {{-- =========================================================
        SYSTEM STATUS HERO
    ========================================================== --}}
    <div class="relative overflow-hidden rounded-[30px] border border-green-500/20 bg-linear-to-r from-green-500/20 via-slate-900 to-violet-600/20 p-6 sm:rounded-[40px] sm:p-8 lg:p-10">

        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>

        <div class="absolute -bottom-24 left-24 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 gap-8 xl:grid-cols-2 xl:items-center">

            {{-- Left --}}
            <div>

                <span class="mb-5 inline-flex items-center gap-3 rounded-full border border-green-500/20 bg-green-500/10 px-4 py-2 text-sm font-semibold text-green-400">

                    <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>

                    All Systems Operational

                </span>

                <h2 class="text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                    Sistem Berjalan
                    <span class="text-green-400">
                        Normal
                    </span>

                </h2>

                <p class="mt-5 max-w-2xl leading-relaxed text-gray-300">
                    Website public, API provider, payment gateway, queue worker, dan layanan email
                    berjalan tanpa gangguan. Pantau informasi lengkap melalui kartu status berikut.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        class="rounded-2xl bg-violet-600 px-6 py-4 text-center font-bold transition hover:bg-violet-700">

                        Preview Website ↗

                    </a>

                    <a
                        href="{{ route('superadmin.monitoring.index') }}"
                        class="rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-center font-bold transition hover:bg-white/10">

                        Open Queue Monitoring

                    </a>

                </div>

            </div>

            {{-- Right --}}
            <div class="grid grid-cols-2 gap-4">

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-green-500/20 text-2xl">
                        🌐
                    </div>

                    <p class="text-sm text-gray-400">
                        Website Status
                    </p>

                    <h3 class="mt-2 text-xl font-black text-green-400">
                        Online
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                        ⏱️
                    </div>

                    <p class="text-sm text-gray-400">
                        Uptime
                    </p>

                    <h3 class="mt-2 text-xl font-black">
                        99.98%
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/20 text-2xl">
                        ⚡
                    </div>

                    <p class="text-sm text-gray-400">
                        Avg. Response
                    </p>

                    <h3 class="mt-2 text-xl font-black">
                        142 ms
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl">
                        🛡️
                    </div>

                    <p class="text-sm text-gray-400">
                        Security Score
                    </p>

                    <h3 class="mt-2 text-xl font-black text-green-400">
                        96 / 100
                    </h3>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================================================
        MAIN STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">

        @include('components.cards.statistic-card',[
            'title' => 'Total Transactions',
            'value' => '12.840',
            'growth' => '18',
            'icon' => '💳'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Total Revenue',
            'value' => 'Rp 482M',
            'growth' => '24',
            'icon' => '💰'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Registered Users',
            'value' => '8.420',
            'growth' => '15',
            'icon' => '👥'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Active Licenses',
            'value' => '48',
            'growth' => '12',
            'icon' => '🔑'
        ])

    </div>

    {{-- =========================================================
        SERVICE STATUS
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Service Health"
            description="Pantau koneksi layanan utama dan kondisi sistem operasional.">

            <x-slot name="action">

                <button
                    type="button"
                    onclick="showToast('info','Pengecekan layanan sedang dijalankan.')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold transition hover:bg-white/10">

                    🔄 Check Services

                </button>

            </x-slot>

        </x-ui.section-header>

        @php
            $services = [
                [
                    'name' => 'Website Frontend',
                    'description' => 'Halaman public, checkout, promo, dan transaction checker.',
                    'icon' => '🌐',
                    'status' => 'Operational',
                    'statusClass' => 'border-green-500/20 bg-green-500/10 text-green-400',
                    'iconClass' => 'bg-green-500/20',
                    'latency' => '98 ms',
                    'updated' => '1 menit lalu',
                ],
                [
                    'name' => 'Digiflazz API',
                    'description' => 'Sinkronisasi produk dan pemrosesan top up otomatis.',
                    'icon' => '🔗',
                    'status' => 'Connected',
                    'statusClass' => 'border-green-500/20 bg-green-500/10 text-green-400',
                    'iconClass' => 'bg-violet-500/20',
                    'latency' => '184 ms',
                    'updated' => '2 menit lalu',
                ],
                [
                    'name' => 'Midtrans Gateway',
                    'description' => 'Pembayaran QRIS, e-wallet, dan virtual account.',
                    'icon' => '💳',
                    'status' => 'Connected',
                    'statusClass' => 'border-green-500/20 bg-green-500/10 text-green-400',
                    'iconClass' => 'bg-cyan-500/20',
                    'latency' => '156 ms',
                    'updated' => '2 menit lalu',
                ],
                [
                    'name' => 'Email SMTP',
                    'description' => 'Invoice, notifikasi transaksi, dan verifikasi email.',
                    'icon' => '✉️',
                    'status' => 'Operational',
                    'statusClass' => 'border-green-500/20 bg-green-500/10 text-green-400',
                    'iconClass' => 'bg-yellow-500/20',
                    'latency' => '212 ms',
                    'updated' => '4 menit lalu',
                ],
                [
                    'name' => 'Queue Worker',
                    'description' => 'Worker pemrosesan transaksi dan pengecekan status.',
                    'icon' => '⚡',
                    'status' => 'Running',
                    'statusClass' => 'border-green-500/20 bg-green-500/10 text-green-400',
                    'iconClass' => 'bg-green-500/20',
                    'latency' => 'Normal',
                    'updated' => '30 detik lalu',
                ],
                [
                    'name' => 'Scheduler',
                    'description' => 'Cron job sinkronisasi produk, backup, dan monitoring.',
                    'icon' => '🕒',
                    'status' => 'Running',
                    'statusClass' => 'border-green-500/20 bg-green-500/10 text-green-400',
                    'iconClass' => 'bg-blue-500/20',
                    'latency' => 'Normal',
                    'updated' => '1 menit lalu',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

            @foreach($services as $service)

                <article class="rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:border-violet-500/40 hover:bg-white/10">

                    <div class="mb-5 flex items-start justify-between gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl {{ $service['iconClass'] }}">
                            {{ $service['icon'] }}
                        </div>

                        <span class="inline-flex rounded-full border px-3 py-2 text-xs font-bold {{ $service['statusClass'] }}">
                            {{ $service['status'] }}
                        </span>

                    </div>

                    <h3 class="text-xl font-black">
                        {{ $service['name'] }}
                    </h3>

                    <p class="mt-2 min-h-12 text-sm leading-relaxed text-gray-400">
                        {{ $service['description'] }}
                    </p>

                    <div class="mt-5 flex items-center justify-between gap-4 border-t border-white/10 pt-4 text-sm">

                        <span class="text-gray-500">
                            {{ $service['updated'] }}
                        </span>

                        <span class="font-bold text-violet-400">
                            {{ $service['latency'] }}
                        </span>

                    </div>

                </article>

            @endforeach

        </div>

    </x-ui.card>

    {{-- =========================================================
        OPERATIONS GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 lg:gap-8 2xl:grid-cols-3">

        {{-- Queue Monitoring --}}
        <div class="min-w-0">

            <x-ui.card>

                <x-ui.section-header
                    title="Queue Status"
                    description="Ringkasan pemrosesan background job.">

                    <x-slot name="action">

                        <a
                            href="{{ route('superadmin.monitoring.index') }}"
                            class="font-semibold text-violet-400 transition hover:text-violet-300">

                            Detail →

                        </a>

                    </x-slot>

                </x-ui.section-header>

                <div class="space-y-4">

                    <div class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                        <div class="flex items-center justify-between gap-4">

                            <div>

                                <p class="text-sm text-gray-300">
                                    Worker Status
                                </p>

                                <h3 class="mt-2 text-2xl font-black text-green-400">
                                    Running
                                </h3>

                            </div>

                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-500/20 text-2xl">
                                ⚡
                            </div>

                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="text-sm text-gray-400">
                                Pending Jobs
                            </p>

                            <h3 class="mt-2 text-3xl font-black">
                                14
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="text-sm text-gray-400">
                                Failed Jobs
                            </p>

                            <h3 class="mt-2 text-3xl font-black text-red-400">
                                2
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="text-sm text-gray-400">
                                Processed Today
                            </p>

                            <h3 class="mt-2 text-3xl font-black">
                                1.240
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="text-sm text-gray-400">
                                Avg. Process
                            </p>

                            <h3 class="mt-2 text-3xl font-black">
                                1.8s
                            </h3>

                        </div>

                    </div>

                </div>

            </x-ui.card>

        </div>

        {{-- License Summary --}}
        <div class="min-w-0">

            <x-ui.card>

                <x-ui.section-header
                    title="License Summary"
                    description="Status distribusi license client.">

                    <x-slot name="action">

                        <a
                            href="{{ route('superadmin.licenses.index') }}"
                            class="font-semibold text-violet-400 transition hover:text-violet-300">

                            Detail →

                        </a>

                    </x-slot>

                </x-ui.section-header>

                <div class="space-y-4">

                    <div class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex items-center justify-between gap-4">

                            <div>

                                <p class="text-sm text-gray-300">
                                    Total Licenses
                                </p>

                                <h3 class="mt-2 text-4xl font-black">
                                    54
                                </h3>

                            </div>

                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                                🔑
                            </div>

                        </div>

                    </div>

                    <div class="space-y-4">

                        <div>

                            <div class="mb-2 flex items-center justify-between gap-4 text-sm">

                                <span class="text-gray-400">
                                    Active
                                </span>

                                <span class="font-bold text-green-400">
                                    48
                                </span>

                            </div>

                            <div class="h-3 overflow-hidden rounded-full bg-white/10">

                                <div class="h-full w-[88%] rounded-full bg-green-500"></div>

                            </div>

                        </div>

                        <div>

                            <div class="mb-2 flex items-center justify-between gap-4 text-sm">

                                <span class="text-gray-400">
                                    Expired
                                </span>

                                <span class="font-bold text-yellow-400">
                                    4
                                </span>

                            </div>

                            <div class="h-3 overflow-hidden rounded-full bg-white/10">

                                <div class="h-full w-[8%] rounded-full bg-yellow-500"></div>

                            </div>

                        </div>

                        <div>

                            <div class="mb-2 flex items-center justify-between gap-4 text-sm">

                                <span class="text-gray-400">
                                    Suspended
                                </span>

                                <span class="font-bold text-red-400">
                                    2
                                </span>

                            </div>

                            <div class="h-3 overflow-hidden rounded-full bg-white/10">

                                <div class="h-full w-[4%] rounded-full bg-red-500"></div>

                            </div>

                        </div>

                    </div>

                </div>

            </x-ui.card>

        </div>

        {{-- Server Resource --}}
        <div class="min-w-0">

            <x-ui.card>

                <x-ui.section-header
                    title="Server Resource"
                    description="Penggunaan resource server aplikasi."/>

                <div class="space-y-6">

                    @php
                        $resources = [
                            [
                                'label' => 'CPU Usage',
                                'value' => '38%',
                                'width' => '38%',
                                'class' => 'bg-green-500',
                            ],
                            [
                                'label' => 'Memory Usage',
                                'value' => '54%',
                                'width' => '54%',
                                'class' => 'bg-cyan-500',
                            ],
                            [
                                'label' => 'Storage Usage',
                                'value' => '66%',
                                'width' => '66%',
                                'class' => 'bg-yellow-500',
                            ],
                            [
                                'label' => 'Database Load',
                                'value' => '42%',
                                'width' => '42%',
                                'class' => 'bg-violet-500',
                            ],
                        ];
                    @endphp

                    @foreach($resources as $resource)

                        <div>

                            <div class="mb-3 flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    {{ $resource['label'] }}
                                </span>

                                <span class="font-black">
                                    {{ $resource['value'] }}
                                </span>

                            </div>

                            <div class="h-3 overflow-hidden rounded-full bg-white/10">

                                <div
                                    class="h-full rounded-full {{ $resource['class'] }}"
                                    style="width: {{ $resource['width'] }}">
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-8 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Resource server berada dalam batas normal. Monitoring real-time akan terhubung pada tahap backend.
                    </p>

                </div>

            </x-ui.card>

        </div>

    </div>

    {{-- =========================================================
        SECURITY ALERTS & RECENT ACTIVITY
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-3">

        {{-- Security Alerts --}}
        <div class="min-w-0">

            <x-ui.card>

                <x-ui.section-header
                    title="Security Alerts"
                    description="Peringatan keamanan terbaru.">

                    <x-slot name="action">

                        <a
                            href="{{ route('superadmin.security-logs.index') }}"
                            class="font-semibold text-violet-400 transition hover:text-violet-300">

                            Detail →

                        </a>

                    </x-slot>

                </x-ui.section-header>

                <div class="space-y-4">

                    @php
                        $securityAlerts = [
                            [
                                'title' => 'Failed Login Attempts',
                                'description' => '5 percobaan login gagal dari alamat IP yang sama.',
                                'time' => '10 menit lalu',
                                'icon' => '⚠️',
                                'class' => 'border-yellow-500/20 bg-yellow-500/10',
                                'iconClass' => 'bg-yellow-500/20',
                            ],
                            [
                                'title' => 'API Credentials Checked',
                                'description' => 'Kredensial Digiflazz berhasil diverifikasi.',
                                'time' => '1 jam lalu',
                                'icon' => '✅',
                                'class' => 'border-green-500/20 bg-green-500/10',
                                'iconClass' => 'bg-green-500/20',
                            ],
                            [
                                'title' => 'Backup Completed',
                                'description' => 'Backup database otomatis berhasil dibuat.',
                                'time' => '3 jam lalu',
                                'icon' => '💾',
                                'class' => 'border-cyan-500/20 bg-cyan-500/10',
                                'iconClass' => 'bg-cyan-500/20',
                            ],
                        ];
                    @endphp

                    @foreach($securityAlerts as $alert)

                        <article class="rounded-3xl border p-5 {{ $alert['class'] }}">

                            <div class="flex items-start gap-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-xl {{ $alert['iconClass'] }}">
                                    {{ $alert['icon'] }}
                                </div>

                                <div class="min-w-0">

                                    <h3 class="font-black">
                                        {{ $alert['title'] }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-relaxed text-gray-300">
                                        {{ $alert['description'] }}
                                    </p>

                                    <p class="mt-3 text-xs text-gray-500">
                                        {{ $alert['time'] }}
                                    </p>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            </x-ui.card>

        </div>

        {{-- Recent Activity --}}
        <div class="min-w-0 xl:col-span-2">

            <x-ui.card>

                <x-ui.section-header
                    title="Recent System Activity"
                    description="Aktivitas penting yang terjadi pada sistem.">

                    <x-slot name="action">

                        <a
                            href="{{ route('superadmin.activity-logs.index') }}"
                            class="font-semibold text-violet-400 transition hover:text-violet-300">

                            Lihat Semua Logs →

                        </a>

                    </x-slot>

                </x-ui.section-header>

                @php
                    $activities = [
                        [
                            'title' => 'Product synchronization completed',
                            'description' => '248 produk Digiflazz berhasil diperbarui.',
                            'actor' => 'Scheduler',
                            'time' => '2 menit lalu',
                            'icon' => '🔄',
                            'iconClass' => 'bg-violet-500/20',
                            'status' => 'success',
                        ],
                        [
                            'title' => 'New admin account created',
                            'description' => 'Akun admin baru ditambahkan ke dalam sistem.',
                            'actor' => 'Super Admin',
                            'time' => '25 menit lalu',
                            'icon' => '🛡️',
                            'iconClass' => 'bg-cyan-500/20',
                            'status' => 'active',
                        ],
                        [
                            'title' => 'Payment gateway configuration updated',
                            'description' => 'Konfigurasi Midtrans sandbox diperbarui.',
                            'actor' => 'Super Admin',
                            'time' => '1 jam lalu',
                            'icon' => '💳',
                            'iconClass' => 'bg-green-500/20',
                            'status' => 'success',
                        ],
                        [
                            'title' => 'Failed transaction requires review',
                            'description' => 'Transaksi INV-2026-0102 memerlukan pengecekan manual.',
                            'actor' => 'Queue Worker',
                            'time' => '2 jam lalu',
                            'icon' => '⚠️',
                            'iconClass' => 'bg-yellow-500/20',
                            'status' => 'warning',
                        ],
                        [
                            'title' => 'Database backup completed',
                            'description' => 'Backup otomatis berhasil dibuat dan disimpan.',
                            'actor' => 'Scheduler',
                            'time' => '3 jam lalu',
                            'icon' => '💾',
                            'iconClass' => 'bg-blue-500/20',
                            'status' => 'success',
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
                                        {{ $activity['actor'] }} • {{ $activity['time'] }}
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

    {{-- =========================================================
        QUICK ACTIONS
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Quick Actions"
            description="Akses cepat untuk kebutuhan pengelolaan sistem."/>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <a
                href="{{ route('superadmin.system-settings.index') }}"
                class="rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:-translate-y-1 hover:border-violet-500/50 hover:bg-white/10">

                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                    ⚙️
                </div>

                <h3 class="text-xl font-black">
                    System Settings
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Kelola branding, API, payment, SMTP, SEO, dan maintenance.
                </p>

            </a>

            <a
                href="{{ route('superadmin.admins.index') }}"
                class="rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:-translate-y-1 hover:border-violet-500/50 hover:bg-white/10">

                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-500/20 text-2xl">
                    🛡️
                </div>

                <h3 class="text-xl font-black">
                    Admin Management
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Tambahkan akun admin dan kelola role operasional.
                </p>

            </a>

            <a
                href="{{ route('superadmin.themes.index') }}"
                class="rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:-translate-y-1 hover:border-violet-500/50 hover:bg-white/10">

                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl">
                    🎨
                </div>

                <h3 class="text-xl font-black">
                    Theme Marketplace
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Ubah template frontend dan branding website tanpa coding.
                </p>

            </a>

            <a
                href="{{ route('superadmin.backups.index') }}"
                class="rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:-translate-y-1 hover:border-violet-500/50 hover:bg-white/10">

                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-green-500/20 text-2xl">
                    💾
                </div>

                <h3 class="text-xl font-black">
                    Backup System
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Buat dan pantau backup database serta file aplikasi.
                </p>

            </a>

        </div>

    </x-ui.card>

</section>

@endsection
