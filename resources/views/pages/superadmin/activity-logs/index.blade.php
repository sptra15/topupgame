@extends('layouts.superadmin')

@section('content')

@php
    $logs = $logs ?? collect();
    $logData = $logData ?? [];
    $summary = $summary ?? [];
    $filters = $filters ?? [];
    $sourceOptions = $sourceOptions ?? [];
    $levelOptions = $levelOptions ?? [];
    $tableStatus = $tableStatus ?? [];

    $levelBadgeClass = function (?string $level): string {
        return match ($level) {
            'success' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'info' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            'warning' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'danger' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $sourceBadgeClass = function (?string $source): string {
        return match ($source) {
            'customer' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            'transaction' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
            'system' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $statusTableClass = function (bool $available): string {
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
@endphp

<div
    x-data="globalActivityLogsPage(@js($logData))"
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

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-violet-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></span>
                        Global Audit Trail
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Global Activity Logs
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau log penting dari customer, transaksi, failed jobs, dan file Laravel log dalam satu halaman
                        agar Super Admin lebih mudah melakukan audit dan investigasi.
                    </p>

                    <p class="mt-3 text-xs font-bold text-slate-500">
                        Latest activity:
                        {{ $summary['latest_activity'] ?? '-' }}
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.customer-activity-logs.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/[0.08]">
                        Customer Logs
                    </a>

                    <a
                        href="{{ route('superadmin.activity-logs.index') }}"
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
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-8">

        @foreach ([
            [
                'label' => 'Total Logs',
                'value' => $summary['total'] ?? 0,
                'icon' => '📋',
                'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            ],
            [
                'label' => 'Customer',
                'value' => $summary['customer'] ?? 0,
                'icon' => '👥',
                'class' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
            ],
            [
                'label' => 'Transaction',
                'value' => $summary['transaction'] ?? 0,
                'icon' => '🧾',
                'class' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
            ],
            [
                'label' => 'System',
                'value' => $summary['system'] ?? 0,
                'icon' => '🖥️',
                'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],
            [
                'label' => 'Success',
                'value' => $summary['success'] ?? 0,
                'icon' => '✅',
                'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            ],
            [
                'label' => 'Info',
                'value' => $summary['info'] ?? 0,
                'icon' => 'ℹ️',
                'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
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

            <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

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
        SOURCE STATUS
    ========================================================== --}}
    <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Log Source Status
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Status sumber log yang dibaca oleh halaman Global Activity Logs.
                </p>
            </div>

            <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200">
                Source Check
            </span>

        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            @foreach ([
                'customer_activity_logs' => 'Customer Activity Logs',
                'transaction_logs' => 'Transaction Logs',
                'failed_jobs' => 'Failed Jobs',
                'laravel_log_file' => 'Laravel Log File',
            ] as $key => $label)

                @php
                    $available = (bool) ($tableStatus[$key] ?? false);
                @endphp

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        {{ $label }}
                    </p>

                    <div class="mt-4 inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $statusTableClass($available) }}">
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
    <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Filter Logs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari log berdasarkan source, level, kata kunci, dan rentang tanggal.
                </p>
            </div>

            <a
                href="{{ route('superadmin.activity-logs.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.activity-logs.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-6">

            <div class="xl:col-span-2">

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Event, pesan, customer, invoice, exception..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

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

                    @foreach ($sourceOptions as $sourceValue => $sourceLabel)

                        <option
                            value="{{ $sourceValue }}"
                            @selected(($filters['source'] ?? '') === $sourceValue)>
                            {{ $sourceLabel }}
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

            <div class="flex items-end xl:col-span-6">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500 sm:w-auto">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    {{-- =========================================================
        LOG TABLE
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

            <div>
                <h2 class="text-xl font-black text-white">
                    Daftar Global Logs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Menampilkan log terbaru berdasarkan filter aktif.
                </p>
            </div>

            <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200">
                {{ method_exists($logs, 'total') ? number_format($logs->total(), 0, ',', '.') : 0 }} data
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Activity
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Source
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

                        <tr class="transition hover:bg-white/[0.03]">

                            <td class="px-5 py-5 align-top">

                                <div class="flex min-w-72 gap-4">

                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-2xl">
                                        {{ $log['icon'] ?? '📋' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="font-black text-white">
                                            {{ $log['title'] ?? '-' }}
                                        </p>

                                        <p class="mt-1 max-w-md text-sm leading-6 text-slate-400">
                                            {{ \Illuminate\Support\Str::limit($log['message'] ?? '-', 120) }}
                                        </p>

                                        <div class="mt-3 flex flex-wrap items-center gap-2">

                                            <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-[11px] font-black text-slate-300">
                                                {{ $log['event_label'] ?? '-' }}
                                            </span>

                                            @if (($log['from_status_label'] ?? '-') !== '-' || ($log['to_status_label'] ?? '-') !== '-')

                                                <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1 text-[11px] font-black text-slate-300">
                                                    {{ $log['from_status_label'] ?? '-' }}
                                                    →
                                                    {{ $log['to_status_label'] ?? '-' }}
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $sourceBadgeClass($log['source'] ?? null) }}">
                                    {{ $log['source_label'] ?? '-' }}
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
                                        Status:
                                        {{ $log['subject']['status'] ?? '-' }}
                                    </p>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="flex min-w-52 items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-xs font-black text-slate-200">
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
                                    class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/[0.08]">
                                    Detail
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-amber-400/20 bg-amber-500/10 text-3xl">
                                        🔍
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Log tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Belum ada log global atau filter yang digunakan terlalu spesifik.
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
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="max-h-[90vh] w-full max-w-6xl overflow-y-auto rounded-[2rem] border border-white/10 bg-slate-950 shadow-2xl shadow-black">

            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-slate-950/95 px-6 py-5 backdrop-blur">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-300">
                        Global Activity Detail
                    </p>

                    <h3 class="mt-1 text-xl font-black text-white" x-text="selected?.title || '-'"></h3>
                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-xl text-slate-300 transition hover:bg-white/[0.08]">
                    ×
                </button>

            </div>

            <div class="space-y-6 p-6" x-show="selected">

                {{-- Summary --}}
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Source
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.source_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Level
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.level_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Event
                        </p>
                        <p class="mt-3 break-all text-sm font-black leading-6 text-white" x-text="selected?.event_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Created At
                        </p>
                        <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.created_at"></p>
                    </div>

                </div>

                {{-- Actor + Subject --}}
                <div class="grid gap-6 xl:grid-cols-2">

                    <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                        <h4 class="text-lg font-black text-white">
                            Subject
                        </h4>

                        <div class="mt-5 flex items-center gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-xs font-black text-white" x-text="selected?.subject?.initial"></div>

                            <div class="min-w-0">

                                <p class="truncate font-black text-white" x-text="selected?.subject?.name"></p>

                                <p class="mt-1 truncate text-sm text-slate-500" x-text="selected?.subject?.email"></p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Type:
                                    <span x-text="selected?.subject?.type"></span>
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Status:
                                    <span x-text="selected?.subject?.status"></span>
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                        <h4 class="text-lg font-black text-white">
                            Actor
                        </h4>

                        <div class="mt-5 flex items-center gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-xs font-black text-slate-200" x-text="selected?.actor?.initial"></div>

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

                {{-- Transaction extra --}}
                <template x-if="selected?.source === 'transaction'">

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Game
                            </p>
                            <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.subject?.game || '-'"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Product
                            </p>
                            <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.subject?.product || '-'"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Payment
                            </p>
                            <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.subject?.payment_method || '-'"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Total
                            </p>
                            <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.subject?.total_price || '-'"></p>
                        </div>

                    </div>

                </template>

                {{-- Failed job extra --}}
                <template x-if="selected?.event === 'failed_job'">

                    <div class="grid gap-4 md:grid-cols-3">

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Queue
                            </p>
                            <p class="mt-3 break-all text-sm font-black leading-6 text-white" x-text="selected?.subject?.queue || '-'"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Connection
                            </p>
                            <p class="mt-3 break-all text-sm font-black leading-6 text-white" x-text="selected?.subject?.connection || '-'"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                UUID
                            </p>
                            <p class="mt-3 break-all text-sm font-black leading-6 text-white" x-text="selected?.subject?.uuid || '-'"></p>
                        </div>

                    </div>

                </template>

                {{-- Message --}}
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                    <h4 class="text-lg font-black text-white">
                        Message
                    </h4>

                    <p class="mt-4 whitespace-pre-wrap break-words text-sm leading-7 text-slate-300" x-text="selected?.message"></p>

                </div>

                {{-- Status Change --}}
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                    <h4 class="text-lg font-black text-white">
                        Status Change
                    </h4>

                    <div class="mt-5 flex flex-wrap items-center gap-3">

                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-4 py-2 text-sm font-black text-slate-200" x-text="selected?.from_status_label"></span>

                        <span class="text-slate-500">
                            →
                        </span>

                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-4 py-2 text-sm font-black text-slate-200" x-text="selected?.to_status_label"></span>

                    </div>

                </div>

                {{-- Technical --}}
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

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

                    </div>

                </div>

                {{-- Context JSON --}}
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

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
    function globalActivityLogsPage(logs)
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
        };
    }
</script>
@endpush

@endsection