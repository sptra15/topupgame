@extends('layouts.superadmin')

@section('content')

@php
    $logs = $logs ?? collect();
    $logData = $logData ?? [];
    $summary = $summary ?? [];
    $securityOverview = $securityOverview ?? [];
    $filters = $filters ?? [];
    $typeOptions = $typeOptions ?? [];
    $levelOptions = $levelOptions ?? [];
    $roleOptions = $roleOptions ?? [];
    $sourceStatus = $sourceStatus ?? [];

    $levelBadgeClass = function (?string $level): string {
        return match ($level) {
            'success' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'info' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            'warning' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'danger' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $typeBadgeClass = function (?string $type): string {
        return match ($type) {
            'admin_account' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            'customer_security' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
            'failed_job' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            'laravel_log' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'configuration' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $sourceStatusClass = function (bool $available): string {
        return $available
            ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200'
            : 'border-amber-400/20 bg-amber-500/10 text-amber-200';
    };

    $levelIcon = function (?string $level): string {
        return match ($level) {
            'success' => '✅',
            'info' => 'ℹ️',
            'warning' => '⚠️',
            'danger' => '🚨',
            default => '•',
        };
    };

    $boolBadgeClass = function (bool $value): string {
        return $value
            ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200'
            : 'border-rose-400/20 bg-rose-500/10 text-rose-200';
    };
@endphp

<div
    x-data="securityLogsPage(@js($logData))"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div>

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-rose-400/20 bg-rose-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-rose-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></span>
                        Security Center
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Security Logs
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau aktivitas keamanan seperti akun admin, status akun, customer suspend,
                        failed jobs terkait auth/security, Laravel security log, dan konfigurasi keamanan aplikasi.
                    </p>

                    <p class="mt-3 text-xs font-bold text-slate-500">
                        Latest security activity:
                        {{ $summary['latest_security_activity'] ?? '-' }}
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.activity-logs.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                        Activity Logs
                    </a>

                    <a
                        href="{{ route('superadmin.security-logs.index') }}"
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
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-9">

        @foreach ([
            [
                'label' => 'Total',
                'value' => $summary['total'] ?? 0,
                'icon' => '🛡️',
                'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            ],
            [
                'label' => 'Admin',
                'value' => $summary['admin_account'] ?? 0,
                'icon' => '👑',
                'class' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
            ],
            [
                'label' => 'Customer',
                'value' => $summary['customer_security'] ?? 0,
                'icon' => '👥',
                'class' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
            ],
            [
                'label' => 'Failed Job',
                'value' => $summary['failed_job'] ?? 0,
                'icon' => '🚨',
                'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],
            [
                'label' => 'Laravel Log',
                'value' => $summary['laravel_log'] ?? 0,
                'icon' => '📜',
                'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            ],
            [
                'label' => 'Config',
                'value' => $summary['configuration'] ?? 0,
                'icon' => '⚙️',
                'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            ],
            [
                'label' => 'Success',
                'value' => $summary['success'] ?? 0,
                'icon' => '✅',
                'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            ],
            [
                'label' => 'Warning',
                'value' => $summary['warning'] ?? 0,
                'icon' => '⚠️',
                'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            ],
            [
                'label' => 'Danger',
                'value' => $summary['danger'] ?? 0,
                'icon' => '🚨',
                'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],
        ] as $item)

            <article class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-4 text-2xl font-black text-white">
                            {{ number_format((int) $item['value'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $item['class'] }}">
                        {{ $item['icon'] }}
                    </div>

                </div>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        SECURITY OVERVIEW
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Security Overview
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Ringkasan akun panel dan konfigurasi keamanan utama.
                </p>
            </div>

            <span class="rounded-full border border-rose-400/20 bg-rose-500/10 px-4 py-2 text-xs font-black text-rose-200">
                Security Snapshot
            </span>

        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Admin Accounts
                </p>
                <p class="mt-4 text-3xl font-black text-white">
                    {{ number_format((int) ($securityOverview['admin_accounts'] ?? 0), 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Total akun panel non customer.
                </p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Super Admin
                </p>
                <p class="mt-4 text-3xl font-black text-white">
                    {{ number_format((int) ($securityOverview['super_admins'] ?? 0), 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Akun dengan role super admin.
                </p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Inactive Admin
                </p>
                <p class="mt-4 text-3xl font-black text-white">
                    {{ number_format((int) ($securityOverview['inactive_admins'] ?? 0), 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Akun panel yang tidak aktif.
                </p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Failed Jobs
                </p>
                <p class="mt-4 text-3xl font-black text-white">
                    {{ number_format((int) ($securityOverview['failed_jobs'] ?? 0), 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Total failed jobs sistem.
                </p>
            </div>

        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-5">

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    APP_ENV
                </p>
                <p class="mt-3 break-all text-sm font-black text-white">
                    {{ $securityOverview['app_env'] ?? '-' }}
                </p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    APP_DEBUG
                </p>
                <span class="mt-3 inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $boolBadgeClass(! (bool) ($securityOverview['app_debug'] ?? false)) }}">
                    {{ ($securityOverview['app_debug'] ?? false) ? 'Enabled' : 'Disabled' }}
                </span>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    APP_KEY
                </p>
                <span class="mt-3 inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $boolBadgeClass((bool) ($securityOverview['app_key_configured'] ?? false)) }}">
                    {{ ($securityOverview['app_key_configured'] ?? false) ? 'Configured' : 'Missing' }}
                </span>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Session Driver
                </p>
                <p class="mt-3 break-all text-sm font-black text-white">
                    {{ $securityOverview['session_driver'] ?? '-' }}
                </p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    SameSite
                </p>
                <p class="mt-3 break-all text-sm font-black text-white">
                    {{ $securityOverview['session_same_site'] ?? '-' }}
                </p>
            </div>

        </div>

    </section>

    {{-- =========================================================
        SOURCE STATUS
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Security Source Status
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Status sumber data yang digunakan untuk membaca security logs.
                </p>
            </div>

            <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200">
                Source Check
            </span>

        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

            @foreach ([
                'users' => 'Users Table',
                'roles' => 'Roles Table',
                'customer_activity_logs' => 'Customer Activity Logs',
                'failed_jobs' => 'Failed Jobs',
                'laravel_log_file' => 'Laravel Log File',
            ] as $key => $label)

                @php
                    $available = (bool) ($sourceStatus[$key] ?? false);
                @endphp

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        {{ $label }}
                    </p>

                    <div class="mt-4 inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $sourceStatusClass($available) }}">
                        {{ $available ? 'Available' : 'Not Found' }}
                    </div>

                    <p class="mt-3 break-all text-xs leading-6 text-slate-500">
                        {{ $key }}
                    </p>

                </div>

            @endforeach

        </div>

    </section>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Filter Security Logs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari berdasarkan keyword, type, level, role, dan rentang tanggal.
                </p>
            </div>

            <a
                href="{{ route('superadmin.security-logs.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.security-logs.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-7">

            <div class="xl:col-span-2">

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Admin, email, IP, auth, token, permission..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Type
                </label>

                <select
                    name="type"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Type
                    </option>

                    @foreach ($typeOptions as $typeValue => $typeLabel)

                        <option
                            value="{{ $typeValue }}"
                            @selected(($filters['type'] ?? '') === $typeValue)>
                            {{ $typeLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Level
                </label>

                <select
                    name="level"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Level
                    </option>

                    @foreach ($levelOptions as $levelValue => $levelLabel)

                        <option
                            value="{{ $levelValue }}"
                            @selected(($filters['level'] ?? '') === $levelValue)>
                            {{ $levelLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Role
                </label>

                <select
                    name="role"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Role
                    </option>

                    @foreach ($roleOptions as $roleValue => $roleLabel)

                        <option
                            value="{{ $roleValue }}"
                            @selected(($filters['role'] ?? '') === $roleValue)>
                            {{ $roleLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="date_from"
                    value="{{ $filters['date_from'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="date_to"
                    value="{{ $filters['date_to'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

            <div class="flex items-end xl:col-span-7">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500 sm:w-auto">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    {{-- =========================================================
        SECURITY LOG TABLE
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <h2 class="text-xl font-black text-white">
                    Daftar Security Logs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Menampilkan security logs terbaru berdasarkan filter aktif.
                </p>
            </div>

            <span class="rounded-full border border-rose-400/20 bg-rose-500/10 px-4 py-2 text-xs font-black text-rose-200">
                {{ method_exists($logs, 'total') ? number_format($logs->total(), 0, ',', '.') : 0 }} data
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Security Event
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Type
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Level
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Subject
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Actor
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Date
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Detail
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($logs as $log)

                        <tr class="transition hover:bg-white/3">

                            <td class="px-5 py-5 align-top">

                                <div class="flex min-w-72 gap-4">

                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-2xl">
                                        {{ $log['icon'] ?? '🛡️' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="font-black text-white">
                                            {{ $log['title'] ?? '-' }}
                                        </p>

                                        <p class="mt-1 max-w-md text-sm leading-6 text-slate-400">
                                            {{ \Illuminate\Support\Str::limit($log['message'] ?? '-', 120) }}
                                        </p>

                                        <p class="mt-3 text-xs font-bold text-slate-500">
                                            Source:
                                            {{ $log['source_label'] ?? '-' }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $typeBadgeClass($log['type'] ?? null) }}">
                                    {{ $log['type_label'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $levelBadgeClass($log['level'] ?? null) }}">
                                    {{ $levelIcon($log['level'] ?? null) }}
                                    {{ $log['level_label'] ?? '-' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="min-w-56">

                                    <p class="font-black text-white">
                                        {{ $log['subject']['name'] ?? '-' }}
                                    </p>

                                    <p class="mt-1 truncate text-xs text-slate-500">
                                        {{ $log['subject']['type'] ?? '-' }}
                                        ·
                                        {{ $log['subject']['email'] ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Role:
                                        {{ $log['subject']['role'] ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Status:
                                        {{ $log['subject']['status'] ?? '-' }}
                                    </p>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="flex min-w-52 items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xs font-black text-slate-200">
                                        {{ $log['actor']['initial'] ?? 'S' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="truncate font-black text-white">
                                            {{ $log['actor']['name'] ?? 'System' }}
                                        </p>

                                        <p class="mt-1 truncate text-xs text-slate-500">
                                            {{ $log['actor']['role'] ?? 'System' }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="min-w-52 text-sm font-bold leading-6 text-slate-300">
                                    {{ $log['created_at'] ?? '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 text-right align-top">

                                <button
                                    type="button"
                                    @click="openDetail(@js($log['id'] ?? ''))"
                                    class="rounded-2xl border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/8">
                                    Detail
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-emerald-400/20 bg-emerald-500/10 text-3xl">
                                        ✅
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Security log tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Belum ada aktivitas keamanan yang cocok dengan filter aktif.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if (method_exists($logs, 'links'))

            <div class="border-t border-white/10 px-5 py-5">
                {{ $logs->links() }}
            </div>

        @endif

    </section>

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="detailOpen"
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="max-h-[90vh] w-full max-w-6xl overflow-y-auto rounded-4xl border border-white/10 bg-slate-950 shadow-2xl shadow-black">

            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-slate-950/95 px-6 py-5 backdrop-blur">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-rose-300">
                        Security Log Detail
                    </p>

                    <h3 class="mt-1 text-xl font-black text-white" x-text="selected?.title || '-'"></h3>
                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xl text-slate-300 transition hover:bg-white/8">
                    ×
                </button>

            </div>

            <div class="space-y-6 p-6" x-show="selected">

                {{-- Summary --}}
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Type
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.type_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Level
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.level_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Event
                        </p>
                        <p class="mt-3 break-all text-sm font-black leading-6 text-white" x-text="selected?.event_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Created At
                        </p>
                        <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.created_at"></p>
                    </div>

                </div>

                {{-- Subject + Actor --}}
                <div class="grid gap-6 xl:grid-cols-2">

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Subject
                        </h4>

                        <div class="mt-5 flex items-center gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-500 to-fuchsia-500 text-xs font-black text-white" x-text="selected?.subject?.initial"></div>

                            <div class="min-w-0">

                                <p class="truncate font-black text-white" x-text="selected?.subject?.name"></p>

                                <p class="mt-1 truncate text-sm text-slate-500" x-text="selected?.subject?.email"></p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Type:
                                    <span x-text="selected?.subject?.type"></span>
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Role:
                                    <span x-text="selected?.subject?.role"></span>
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Status:
                                    <span x-text="selected?.subject?.status"></span>
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Actor
                        </h4>

                        <div class="mt-5 flex items-center gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xs font-black text-slate-200" x-text="selected?.actor?.initial"></div>

                            <div class="min-w-0">

                                <p class="truncate font-black text-white" x-text="selected?.actor?.name"></p>

                                <p class="mt-1 truncate text-sm text-slate-500" x-text="selected?.actor?.email"></p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Role:
                                    <span x-text="selected?.actor?.role"></span>
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Message --}}
                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Message
                    </h4>

                    <p class="mt-4 whitespace-pre-wrap wrap-break-word text-sm leading-7 text-slate-300" x-text="selected?.message"></p>

                </div>

                {{-- Security Information --}}
                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Security Information
                    </h4>

                    <div class="mt-5 grid gap-3 md:grid-cols-2">

                        <template x-for="(value, key) in selected?.security || {}" :key="key">

                            <div class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500" x-text="formatKey(key)"></p>

                                <p class="mt-2 break-all text-sm font-black leading-6 text-white" x-text="String(value ?? '-')"></p>

                            </div>

                        </template>

                    </div>

                </div>

                {{-- Technical Information --}}
                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Technical Information
                    </h4>

                    <div class="mt-5 space-y-3 text-sm">

                        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">

                            <span class="text-slate-500">
                                IP Address
                            </span>

                            <span class="font-bold text-slate-200" x-text="selected?.technical?.ip_address || '-'"></span>

                        </div>

                        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">

                            <span class="text-slate-500">
                                User Agent
                            </span>

                            <span class="break-all font-bold text-slate-200 sm:text-right" x-text="selected?.technical?.user_agent || '-'"></span>

                        </div>

                        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">

                            <span class="text-slate-500">
                                Raw Event
                            </span>

                            <span class="break-all font-bold text-slate-200 sm:text-right" x-text="selected?.event || '-'"></span>

                        </div>

                        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">

                            <span class="text-slate-500">
                                Source
                            </span>

                            <span class="break-all font-bold text-slate-200 sm:text-right" x-text="selected?.source_label || '-'"></span>

                        </div>

                    </div>

                </div>

                {{-- Context JSON --}}
                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Context JSON
                    </h4>

                    <pre class="mt-5 max-h-96 overflow-auto rounded-3xl border border-white/10 bg-slate-950 p-5 text-xs leading-6 text-slate-300" x-text="JSON.stringify(selected?.context_json || {}, null, 2)"></pre>

                </div>

            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function securityLogsPage(logs)
    {
        return {
            logs:
                logs || {},

            selected:
                null,

            detailOpen:
                false,

            openDetail(id)
            {
                this.selected =
                    this.logs[id] || null;

                if (! this.selected)
                {
                    return;
                }

                this.detailOpen =
                    true;
            },

            closeModals()
            {
                this.detailOpen =
                    false;

                this.selected =
                    null;
            },

            formatKey(key)
            {
                return String(key || '')
                    .replaceAll('_', ' ')
                    .replaceAll('-', ' ')
                    .replace(/\w\S*/g, function(text) {
                        return text.charAt(0).toUpperCase() + text.substr(1).toLowerCase();
                    });
            },
        };
    }
</script>
@endpush

@endsection
