@extends('layouts.superadmin')

@section('content')

@php
    $notifications = $notifications ?? collect();
    $stats = $stats ?? [];
    $filteredStats = $filteredStats ?? $stats;
    $filters = $filters ?? [];
    $typeOptions = $typeOptions ?? [];
    $severityOptions = $severityOptions ?? [];
    $sourceOptions = $sourceOptions ?? [];
    $stateOptions = $stateOptions ?? [];
    $visibilityOptions = $visibilityOptions ?? [];

    $exportFilters = array_filter([
        'search' => $filters['search'] ?? null,
        'type' => $filters['type'] ?? null,
        'severity' => $filters['severity'] ?? null,
        'source' => $filters['source'] ?? null,
        'state' => $filters['state'] ?? null,
        'visibility' => $filters['visibility'] ?? null,
        'date_from' => $filters['date_from'] ?? null,
        'date_to' => $filters['date_to'] ?? null,
    ]);

    $severityClasses = [
        'danger' => [
            'card' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            'button' => 'border-rose-400/20 bg-rose-500/10 text-rose-200 hover:bg-rose-500/20',
        ],
        'warning' => [
            'card' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'button' => 'border-amber-400/20 bg-amber-500/10 text-amber-200 hover:bg-amber-500/20',
        ],
        'info' => [
            'card' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            'button' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200 hover:bg-cyan-500/20',
        ],
    ];
@endphp

<div
    x-data="notificationCenterPage()"
    x-on:keydown.escape.window="closeDetail()"
    class="space-y-6">

    {{-- =========================================================
        FLASH ALERT
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-3xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-4 text-sm font-bold leading-6 text-emerald-200">
            {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm font-bold leading-6 text-rose-200">
            {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm font-bold leading-6 text-rose-200">
            <p class="font-black">
                Terjadi kesalahan:
            </p>

            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>

    @endif

    @include('pages.superadmin.notification-center.partials.security-alerts', [
        'securityAlerts' => $securityAlerts ?? [],
    ])

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div class="max-w-3xl">

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.24em] text-violet-200">
                        <span class="h-2 w-2 rounded-full bg-violet-400 shadow-lg shadow-violet-400/40"></span>
                        Super Admin Notification Center
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Notification Center
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                        Pusat notifikasi penting untuk Manual Review, Late Paid, failed jobs, integrasi API, audit log, dan kondisi sistem yang membutuhkan tindakan Super Admin.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-3">

                        @if (Route::has('superadmin.dashboard'))

                            <a
                                href="{{ route('superadmin.dashboard') }}"
                                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                                Dashboard
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.export'))

                            <a
                                href="{{ route('superadmin.notification-center.export', $exportFilters) }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                Export Notification CSV
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.logs.index'))

                            <a
                                href="{{ route('superadmin.notification-center.logs.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-3 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                                Activity Logs
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.security-alerts.resolved.index'))

                            <a
                                href="{{ route('superadmin.notification-center.security-alerts.resolved.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                Resolved Alerts
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.security-report.index'))

                            <a
                                href="{{ route('superadmin.notification-center.security-report.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-rose-400/20 bg-rose-500/10 px-5 py-3 text-sm font-black text-rose-200 transition hover:bg-rose-500/20">
                                Security Report
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.mark-all-read'))

                            <form
                                method="POST"
                                action="{{ route('superadmin.notification-center.mark-all-read') }}">
                                @csrf

                                <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
                                <input type="hidden" name="type" value="{{ $filters['type'] ?? '' }}">
                                <input type="hidden" name="severity" value="{{ $filters['severity'] ?? '' }}">
                                <input type="hidden" name="source" value="{{ $filters['source'] ?? '' }}">
                                <input type="hidden" name="state" value="{{ $filters['state'] ?? '' }}">
                                <input type="hidden" name="visibility" value="{{ $filters['visibility'] ?? 'active' }}">
                                <input type="hidden" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                                <input type="hidden" name="date_to" value="{{ $filters['date_to'] ?? '' }}">

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                    Mark All Read
                                </button>

                            </form>

                        @endif

                        @if (Route::has('superadmin.notification-center.bulk-dismiss'))

                            <form
                                method="POST"
                                action="{{ route('superadmin.notification-center.bulk-dismiss') }}"
                                onsubmit="return confirm('Yakin ingin menyembunyikan semua notifikasi sesuai filter aktif?')">
                                @csrf

                                <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
                                <input type="hidden" name="type" value="{{ $filters['type'] ?? '' }}">
                                <input type="hidden" name="severity" value="{{ $filters['severity'] ?? '' }}">
                                <input type="hidden" name="source" value="{{ $filters['source'] ?? '' }}">
                                <input type="hidden" name="state" value="{{ $filters['state'] ?? '' }}">
                                <input type="hidden" name="visibility" value="{{ $filters['visibility'] ?? 'active' }}">
                                <input type="hidden" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                                <input type="hidden" name="date_to" value="{{ $filters['date_to'] ?? '' }}">

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-2xl border border-slate-400/20 bg-slate-500/10 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-slate-500/20">
                                    Bulk Dismiss
                                </button>

                            </form>

                        @endif

                        @if (Route::has('superadmin.notification-center.bulk-restore'))

                            <form
                                method="POST"
                                action="{{ route('superadmin.notification-center.bulk-restore') }}"
                                onsubmit="return confirm('Yakin ingin restore semua notifikasi sesuai filter aktif?')">
                                @csrf

                                <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
                                <input type="hidden" name="type" value="{{ $filters['type'] ?? '' }}">
                                <input type="hidden" name="severity" value="{{ $filters['severity'] ?? '' }}">
                                <input type="hidden" name="source" value="{{ $filters['source'] ?? '' }}">
                                <input type="hidden" name="state" value="{{ $filters['state'] ?? '' }}">
                                <input type="hidden" name="visibility" value="{{ $filters['visibility'] ?? 'dismissed' }}">
                                <input type="hidden" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                                <input type="hidden" name="date_to" value="{{ $filters['date_to'] ?? '' }}">

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                    Bulk Restore
                                </button>

                            </form>

                        @endif

                        @if (Route::has('superadmin.transactions.manual-review.index'))

                            <a
                                href="{{ route('superadmin.transactions.manual-review.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 px-5 py-3 text-sm font-black text-amber-200 transition hover:bg-amber-500/20">
                                Manual Review
                            </a>

                        @endif

                        @if (Route::has('superadmin.transactions.audit.index'))

                            <a
                                href="{{ route('superadmin.transactions.audit.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                Audit Timeline
                            </a>

                        @endif

                    </div>

                </div>

                <div class="w-full max-w-sm rounded-4xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Total Notifications
                    </p>

                    <p class="mt-3 text-5xl font-black text-white">
                        {{ number_format((int) ($stats['total'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-3 text-sm leading-6 text-slate-400">
                        {{ number_format((int) ($stats['danger'] ?? 0), 0, ',', '.') }} danger,
                        {{ number_format((int) ($stats['warning'] ?? 0), 0, ',', '.') }} warning,
                        {{ number_format((int) ($stats['info'] ?? 0), 0, ',', '.') }} info.
                    </p>

                    <div class="mt-4 grid grid-cols-3 gap-2">

                        <div class="rounded-2xl border border-orange-400/20 bg-orange-500/10 px-3 py-2 text-center">
                            <p class="text-2xs font-black uppercase tracking-widest text-orange-200">
                                Unread
                            </p>

                            <p class="mt-1 text-lg font-black text-white">
                                {{ number_format((int) ($stats['unread'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-3 py-2 text-center">
                            <p class="text-2xs font-black uppercase tracking-widest text-emerald-200">
                                Read
                            </p>

                            <p class="mt-1 text-lg font-black text-white">
                                {{ number_format((int) ($stats['read'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-400/20 bg-slate-500/10 px-3 py-2 text-center">
                            <p class="text-2xs font-black uppercase tracking-widest text-slate-300">
                                Dismissed
                            </p>

                            <p class="mt-1 text-lg font-black text-white">
                                {{ number_format((int) ($stats['dismissed'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                    @if (($filteredStats['total'] ?? 0) !== ($stats['total'] ?? 0))

                        <div class="mt-4 rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-xs font-black text-emerald-200">
                            Filter aktif:
                            {{ number_format((int) ($filteredStats['total'] ?? 0), 0, ',', '.') }}
                            dari
                            {{ number_format((int) ($stats['total'] ?? 0), 0, ',', '.') }}
                            notifikasi.
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6">

        @foreach ([
            [
                'label' => 'Total',
                'value' => $stats['total'] ?? 0,
                'icon' => '🔔',
                'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            ],
            [
                'label' => 'Danger',
                'value' => $stats['danger'] ?? 0,
                'icon' => '🚨',
                'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],
            [
                'label' => 'Warning',
                'value' => $stats['warning'] ?? 0,
                'icon' => '⚠️',
                'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            ],
            [
                'label' => 'Unread',
                'value' => $stats['unread'] ?? 0,
                'icon' => '🟠',
                'class' => 'border-orange-400/20 bg-orange-500/10 text-orange-200',
            ],
            [
                'label' => 'Manual Review',
                'value' => $stats['manualReview'] ?? 0,
                'icon' => '🧾',
                'class' => 'border-orange-400/20 bg-orange-500/10 text-orange-200',
            ],
            [
                'label' => 'Audit',
                'value' => $stats['audit'] ?? 0,
                'icon' => '📜',
                'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            {{ $stat['label'] }}
                        </p>

                        <p class="mt-4 text-3xl font-black text-white">
                            {{ number_format((int) $stat['value'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $stat['class'] }}">
                        {{ $stat['icon'] }}
                    </div>

                </div>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Filter Notifications
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari notifikasi berdasarkan judul, pesan, invoice, customer, tipe, severity, source, dan tanggal.
                </p>

            </div>

            <a
                href="{{ route('superadmin.notification-center.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <div class="mt-4 rounded-3xl border border-cyan-400/20 bg-cyan-500/10 p-4 text-sm leading-6 text-cyan-100/80">

            <span class="font-black text-cyan-200">
                Catatan:
            </span>

            Bulk Dismiss dan Bulk Restore akan memproses semua notifikasi yang sesuai dengan filter aktif saat ini.
            Gunakan filter terlebih dahulu agar action tidak terlalu luas.

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.notification-center.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-10">

            <div class="xl:col-span-2">

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Manual review, invoice, failed..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    State
                </label>

                <select
                    name="state"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    @foreach ($stateOptions as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(($filters['state'] ?? '') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Visibility
                </label>

                <select
                    name="visibility"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    @foreach ($visibilityOptions as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(($filters['visibility'] ?? 'active') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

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

                    @foreach ($typeOptions as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(($filters['type'] ?? '') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Severity
                </label>

                <select
                    name="severity"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Severity
                    </option>

                    @foreach ($severityOptions as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(($filters['severity'] ?? '') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Source
                </label>

                <select
                    name="source"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Source
                    </option>

                    @foreach ($sourceOptions as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(($filters['source'] ?? '') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Dari
                </label>

                <input
                    type="date"
                    name="date_from"
                    value="{{ $filters['date_from'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Sampai
                </label>

                <input
                    type="date"
                    name="date_to"
                    value="{{ $filters['date_to'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

            <div class="flex flex-col justify-end">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                    Terapkan
                </button>

                @if (Route::has('superadmin.notification-center.export'))

                    <a
                        href="{{ route('superadmin.notification-center.export', $exportFilters) }}"
                        class="mt-3 inline-flex w-full items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                        Export CSV
                    </a>

                @endif

                @if (Route::has('superadmin.notification-center.bulk-dismiss'))

                    <form
                        method="POST"
                        action="{{ route('superadmin.notification-center.bulk-dismiss') }}"
                        onsubmit="return confirm('Yakin ingin bulk dismiss notifikasi sesuai filter aktif?')">
                        @csrf

                        <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
                        <input type="hidden" name="type" value="{{ $filters['type'] ?? '' }}">
                        <input type="hidden" name="severity" value="{{ $filters['severity'] ?? '' }}">
                        <input type="hidden" name="source" value="{{ $filters['source'] ?? '' }}">
                        <input type="hidden" name="state" value="{{ $filters['state'] ?? '' }}">
                        <input type="hidden" name="visibility" value="{{ $filters['visibility'] ?? 'active' }}">
                        <input type="hidden" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                        <input type="hidden" name="date_to" value="{{ $filters['date_to'] ?? '' }}">

                        <button
                            type="submit"
                            class="mt-3 inline-flex w-full items-center justify-center rounded-2xl border border-slate-400/20 bg-slate-500/10 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-slate-500/20">
                            Bulk Dismiss
                        </button>

                    </form>

                @endif

                @if (Route::has('superadmin.notification-center.bulk-restore'))

                    <form
                        method="POST"
                        action="{{ route('superadmin.notification-center.bulk-restore') }}"
                        onsubmit="return confirm('Yakin ingin bulk restore notifikasi sesuai filter aktif?')">
                        @csrf

                        <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
                        <input type="hidden" name="type" value="{{ $filters['type'] ?? '' }}">
                        <input type="hidden" name="severity" value="{{ $filters['severity'] ?? '' }}">
                        <input type="hidden" name="source" value="{{ $filters['source'] ?? '' }}">
                        <input type="hidden" name="state" value="{{ $filters['state'] ?? '' }}">
                        <input type="hidden" name="visibility" value="{{ $filters['visibility'] ?? 'dismissed' }}">
                        <input type="hidden" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
                        <input type="hidden" name="date_to" value="{{ $filters['date_to'] ?? '' }}">

                        <button
                            type="submit"
                            class="mt-3 inline-flex w-full items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                            Bulk Restore
                        </button>

                    </form>

                @endif

            </div>

        </form>

    </section>

    {{-- =========================================================
        NOTIFICATIONS LIST
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Notifications
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Daftar notifikasi sistem berdasarkan prioritas tertinggi.
                </p>

                @if (($filteredStats['total'] ?? 0) !== ($stats['total'] ?? 0))

                    <div class="mt-2 text-xs font-bold text-emerald-300">
                        Filter aktif:
                        {{ number_format((int) ($filteredStats['total'] ?? 0), 0, ',', '.') }}
                        dari
                        {{ number_format((int) ($stats['total'] ?? 0), 0, ',', '.') }}
                        notifikasi.
                    </div>

                @endif

            </div>

            <div class="rounded-full border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-300">
                {{ method_exists($notifications, 'total') ? number_format($notifications->total(), 0, ',', '.') : 0 }} data
            </div>

        </div>

        <div class="divide-y divide-white/10">

            @forelse ($notifications as $notification)

                @php
                    $severity = $notification['severity'] ?? 'info';
                    $classes = $severityClasses[$severity] ?? $severityClasses['info'];
                    $extra = $notification['extra'] ?? [];
                @endphp

                <article class="p-5 transition hover:bg-white/3">

                    <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">

                        <div class="flex gap-4">

                            <div class="mt-1 flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $classes['card'] }}">
                                {{ $notification['icon'] ?? '🔔' }}
                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="inline-flex rounded-full border px-3 py-1 text-2xs font-black uppercase tracking-widest {{ $classes['card'] }}">
                                        {{ $notification['severityLabel'] ?? '-' }}
                                    </span>

                                    <span class="inline-flex rounded-full border border-white/10 bg-white/4 px-3 py-1 text-2xs font-black uppercase tracking-widest text-slate-300">
                                        {{ $notification['typeLabel'] ?? '-' }}
                                    </span>

                                    <span class="inline-flex rounded-full border border-white/10 bg-white/4 px-3 py-1 text-2xs font-black uppercase tracking-widest text-slate-300">
                                        {{ $notification['sourceLabel'] ?? '-' }}
                                    </span>

                                    <span class="text-xs font-bold text-slate-500">
                                        {{ $notification['createdAt'] ?? '-' }}
                                    </span>

                                    <span class="inline-flex rounded-full border px-3 py-1 text-2xs font-black uppercase tracking-widest
                                        {{ ($notification['isRead'] ?? false)
                                            ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200'
                                            : 'border-orange-400/20 bg-orange-500/10 text-orange-200' }}">
                                        {{ ($notification['isRead'] ?? false) ? 'Read' : 'Unread' }}
                                    </span>

                                    @if ($notification['isDismissed'] ?? false)

                                        <span class="inline-flex rounded-full border border-slate-400/20 bg-slate-500/10 px-3 py-1 text-2xs font-black uppercase tracking-widest text-slate-300">
                                            Dismissed
                                        </span>

                                    @endif

                                </div>

                                <h3 class="mt-3 text-lg font-black text-white">
                                    {{ $notification['title'] ?? '-' }}
                                </h3>

                                <p class="mt-2 max-w-4xl text-sm leading-7 text-slate-400">
                                    {{ $notification['message'] ?? '-' }}
                                </p>

                                @if ($extra !== [])

                                    <div class="mt-4 grid gap-3 text-xs text-slate-400 sm:grid-cols-2 xl:grid-cols-4">

                                        @foreach ($extra as $key => $value)

                                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                                <p class="font-black uppercase tracking-[0.14em] text-slate-500">
                                                    {{ Str::headline($key) }}
                                                </p>

                                                <p class="mt-1 wrap-break-word font-bold text-slate-200">
                                                    {{ $value ?: '-' }}
                                                </p>

                                            </div>

                                        @endforeach

                                    </div>

                                @endif

                            </div>

                        </div>

                        <div class="flex shrink-0 flex-col gap-3 xl:min-w-48">

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 px-4 py-3 text-center">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Count
                                </p>

                                <p class="mt-1 text-2xl font-black text-white">
                                    {{ number_format((int) ($notification['count'] ?? 0), 0, ',', '.') }}
                                </p>

                            </div>

                            <button
                                type="button"
                                @click="openDetail(@js($notification))"
                                class="inline-flex items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-3 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                                Detail
                            </button>

                            @if (! ($notification['isRead'] ?? false) && Route::has('superadmin.notification-center.mark-read'))

                                <form
                                    method="POST"
                                    action="{{ route('superadmin.notification-center.mark-read') }}">
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="notification_id"
                                        value="{{ $notification['id'] }}">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-4 py-3 text-xs font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                        Mark Read
                                    </button>

                                </form>

                            @endif

                            @if (! ($notification['isDismissed'] ?? false) && Route::has('superadmin.notification-center.dismiss'))

                                <form
                                    method="POST"
                                    action="{{ route('superadmin.notification-center.dismiss') }}">
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="notification_id"
                                        value="{{ $notification['id'] }}">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center rounded-2xl border border-slate-400/20 bg-slate-500/10 px-4 py-3 text-xs font-black text-slate-200 transition hover:bg-slate-500/20">
                                        Dismiss
                                    </button>

                                </form>

                            @endif

                            @if (($notification['isDismissed'] ?? false) && Route::has('superadmin.notification-center.restore'))

                                <form
                                    method="POST"
                                    action="{{ route('superadmin.notification-center.restore') }}">
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="notification_id"
                                        value="{{ $notification['id'] }}">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-xs font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                        Restore
                                    </button>

                                </form>

                            @endif

                            @if (! empty($notification['url']))

                                <a
                                    href="{{ $notification['url'] }}"
                                    class="inline-flex items-center justify-center rounded-2xl border px-4 py-3 text-xs font-black transition {{ $classes['button'] }}">
                                    {{ $notification['actionLabel'] ?? 'Buka' }}
                                </a>

                            @else

                                <div class="rounded-2xl border border-slate-400/20 bg-slate-500/10 px-4 py-3 text-center text-xs font-black text-slate-400">
                                    Route belum tersedia
                                </div>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="px-5 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/4 text-3xl">
                        🔍
                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        Notifikasi tidak ditemukan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                        Belum ada notifikasi penting atau filter yang digunakan terlalu spesifik.
                    </p>

                </div>

            @endforelse

        </div>

        @if (method_exists($notifications, 'links'))

            <div class="border-t border-white/10 px-5 py-5">
                {{ $notifications->links() }}
            </div>

        @endif

    </section>

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-show="detailOpen"
        x-cloak
        class="fixed inset-0 z-80 flex items-center justify-center px-4 py-6 sm:px-6">

        <div
            x-show="detailOpen"
            x-transition.opacity
            @click="closeDetail()"
            class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm">
        </div>

        <div
            x-show="detailOpen"
            x-transition
            class="relative z-10 max-h-[90vh] w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl shadow-black/40">

            <div class="flex items-start justify-between gap-5 border-b border-white/10 p-5 sm:p-6">

                <div class="min-w-0">

                    <div class="flex flex-wrap items-center gap-2">

                        <span
                            class="inline-flex rounded-full border px-3 py-1 text-2xs font-black uppercase tracking-widest"
                            :class="severityClass(selectedNotification?.severity)">
                            <span x-text="selectedNotification?.severityLabel || '-'"></span>
                        </span>

                        <span class="inline-flex rounded-full border border-white/10 bg-white/4 px-3 py-1 text-2xs font-black uppercase tracking-widest text-slate-300">
                            <span x-text="selectedNotification?.typeLabel || '-'"></span>
                        </span>

                        <span class="inline-flex rounded-full border border-white/10 bg-white/4 px-3 py-1 text-2xs font-black uppercase tracking-widest text-slate-300">
                            <span x-text="selectedNotification?.sourceLabel || '-'"></span>
                        </span>

                    </div>

                    <h3
                        class="mt-4 text-2xl font-black text-white"
                        x-text="selectedNotification?.title || 'Detail Notification'">
                    </h3>

                    <p
                        class="mt-2 text-sm font-bold text-slate-500"
                        x-text="selectedNotification?.createdAt || '-'">
                    </p>

                </div>

                <button
                    type="button"
                    @click="closeDetail()"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-xl font-black text-slate-300 transition hover:bg-white/10 hover:text-white">
                    ×
                </button>

            </div>

            <div class="max-h-[calc(90vh-120px)] space-y-5 overflow-y-auto p-5 sm:p-6">

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Message
                    </p>

                    <p
                        class="mt-3 text-sm leading-7 text-slate-300"
                        x-text="selectedNotification?.message || '-'">
                    </p>

                </div>

                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Count
                        </p>

                        <p
                            class="mt-3 text-2xl font-black text-white"
                            x-text="selectedNotification?.count ?? 0">
                        </p>

                    </div>

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Type
                        </p>

                        <p
                            class="mt-3 text-sm font-black text-white"
                            x-text="selectedNotification?.typeLabel || '-'">
                        </p>

                    </div>

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Source
                        </p>

                        <p
                            class="mt-3 text-sm font-black text-white"
                            x-text="selectedNotification?.sourceLabel || '-'">
                        </p>

                    </div>

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Date
                        </p>

                        <p
                            class="mt-3 text-sm font-black text-white"
                            x-text="selectedNotification?.date || '-'">
                        </p>

                    </div>

                </div>

                <template x-if="selectedNotification && selectedNotification.extra && Object.keys(selectedNotification.extra).length > 0">

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Extra Data
                        </p>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">

                            <template
                                x-for="(value, key) in selectedNotification.extra"
                                :key="key">

                                <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-4">

                                    <p
                                        class="text-xs font-black uppercase tracking-[0.14em] text-slate-500"
                                        x-text="headline(key)">
                                    </p>

                                    <p
                                        class="mt-2 wrap-break-word text-sm font-bold text-slate-200"
                                        x-text="value || '-'">
                                    </p>

                                </div>

                            </template>

                        </div>

                    </div>

                </template>

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Notification ID
                    </p>

                    <p
                        class="mt-3 break-all text-sm font-bold text-slate-300"
                        x-text="selectedNotification?.id || '-'">
                    </p>

                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">

                    <button
                        type="button"
                        @click="closeDetail()"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                        Tutup
                    </button>

                    <template x-if="selectedNotification && selectedNotification.url">

                        <a
                            :href="selectedNotification.url"
                            class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                            <span x-text="selectedNotification.actionLabel || 'Buka'"></span>
                        </a>

                    </template>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    function notificationCenterPage() {
        return {
            detailOpen: false,
            selectedNotification: null,

            openDetail(notification) {
                this.selectedNotification = notification;
                this.detailOpen = true;
                document.body.classList.add('overflow-hidden');
            },

            closeDetail() {
                this.detailOpen = false;
                this.selectedNotification = null;
                document.body.classList.remove('overflow-hidden');
            },

            headline(value) {
                return String(value || '-')
                    .replace(/_/g, ' ')
                    .replace(/([a-z])([A-Z])/g, '$1 $2')
                    .replace(/\w\S*/g, function (text) {
                        return text.charAt(0).toUpperCase() + text.substr(1).toLowerCase();
                    });
            },

            severityClass(severity) {
                if (severity === 'danger') {
                    return 'border-rose-400/20 bg-rose-500/10 text-rose-200';
                }

                if (severity === 'warning') {
                    return 'border-amber-400/20 bg-amber-500/10 text-amber-200';
                }

                return 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200';
            },
        };
    }
</script>

@endsection
