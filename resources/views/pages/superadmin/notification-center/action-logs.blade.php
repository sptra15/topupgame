@extends('layouts.superadmin')

@section('content')

@php
    $logs = $logs ?? collect();
    $stats = $stats ?? [];
    $filters = $filters ?? [];
    $actionOptions = $actionOptions ?? [];
    $severityOptions = $severityOptions ?? [];
    $users = $users ?? collect();

    $dateTime =
        static function ($value): string {
            if (! $value) {
                return '-';
            }

            return $value
                ->timezone('Asia/Jakarta')
                ->translatedFormat('d M Y, H:i')
                .' WIB';
        };
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div class="max-w-3xl">

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.24em] text-violet-200">
                        <span class="h-2 w-2 rounded-full bg-violet-400 shadow-lg shadow-violet-400/40"></span>
                        Notification Center Audit
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Notification Activity Logs
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                        Riwayat semua aksi Super Admin pada Notification Center seperti Mark Read, Dismiss, Restore, Bulk Action, dan Export CSV.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-3">

                        @if (Route::has('superadmin.notification-center.index'))

                            <a
                                href="{{ route('superadmin.notification-center.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                                Notification Center
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.logs.export'))

                            <a
                                href="{{ route('superadmin.notification-center.logs.export', array_filter([
                                    'search' => $filters['search'] ?? null,
                                    'action' => $filters['action'] ?? null,
                                    'severity' => $filters['severity'] ?? null,
                                    'user_id' => $filters['user_id'] ?? null,
                                    'date_from' => $filters['date_from'] ?? null,
                                    'date_to' => $filters['date_to'] ?? null,
                                ])) }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                Export Logs CSV
                            </a>

                        @endif

                    </div>

                </div>

                <div class="w-full max-w-sm rounded-4xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Total Logs
                    </p>

                    <p class="mt-3 text-5xl font-black text-white">
                        {{ number_format((int) ($stats['total'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-3 text-sm leading-6 text-slate-400">
                        {{ number_format((int) ($stats['today'] ?? 0), 0, ',', '.') }}
                        aktivitas hari ini.
                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- STATS --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6">

        @foreach ([
            ['label' => 'Today', 'value' => $stats['today'] ?? 0, 'icon' => '📅', 'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200'],
            ['label' => 'Mark Read', 'value' => $stats['markRead'] ?? 0, 'icon' => '✅', 'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200'],
            ['label' => 'Dismiss', 'value' => $stats['dismiss'] ?? 0, 'icon' => '🙈', 'class' => 'border-slate-400/20 bg-slate-500/10 text-slate-200'],
            ['label' => 'Restore', 'value' => $stats['restore'] ?? 0, 'icon' => '♻️', 'class' => 'border-lime-400/20 bg-lime-500/10 text-lime-200'],
            ['label' => 'Bulk', 'value' => $stats['bulk'] ?? 0, 'icon' => '📦', 'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200'],
            ['label' => 'Export', 'value' => $stats['export'] ?? 0, 'icon' => '📤', 'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200'],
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

    {{-- FILTER --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Filter Activity Logs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari berdasarkan action, user, notification ID, title, severity, IP address, dan tanggal.
                </p>
            </div>

            <a
                href="{{ route('superadmin.notification-center.logs.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.notification-center.logs.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-7">

            <div class="xl:col-span-2">

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="mark read, invoice, admin, IP..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Action
                </label>

                <select
                    name="action"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Action
                    </option>

                    @foreach ($actionOptions as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(($filters['action'] ?? '') === $value)>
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
                    User
                </label>

                <select
                    name="user_id"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="0">
                        Semua User
                    </option>

                    @foreach ($users as $user)

                        <option
                            value="{{ $user->id }}"
                            @selected((int) ($filters['user_id'] ?? 0) === (int) $user->id)>
                            {{ $user->name }}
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

            <div class="xl:col-span-7">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    {{-- LOG TABLE --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Activity Log List
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Daftar aktivitas terbaru Notification Center.
                </p>
            </div>

            <div class="rounded-full border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-300">
                {{ method_exists($logs, 'total') ? number_format($logs->total(), 0, ',', '.') : 0 }} data
            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/60">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Action
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Notification
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            User
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Total
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            IP
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Time
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($logs as $log)

                        <tr class="transition hover:bg-white/3">

                            <td class="px-5 py-4 align-top">

                                <span class="inline-flex rounded-full border px-3 py-1 text-2xs font-black uppercase tracking-widest {{ $log->actionClass() }}">
                                    {{ $log->actionLabel() }}
                                </span>

                                @if ($log->severity)

                                    <span class="mt-2 inline-flex rounded-full border px-3 py-1 text-2xs font-black uppercase tracking-widest {{ $log->severityClass() }}">
                                        {{ $log->severity }}
                                    </span>

                                @endif

                            </td>

                            <td class="px-5 py-4 align-top">

                                <p class="font-black text-white">
                                    {{ $log->notification_title ?: '-' }}
                                </p>

                                <p class="mt-1 text-xs font-bold text-slate-500">
                                    {{ $log->notification_id ?: '-' }}
                                </p>

                                <div class="mt-2 flex flex-wrap gap-2">

                                    @if ($log->notification_type)

                                        <span class="rounded-full border border-white/10 bg-white/4 px-2.5 py-1 text-2xs font-bold text-slate-300">
                                            {{ $log->notification_type }}
                                        </span>

                                    @endif

                                    @if ($log->notification_source)

                                        <span class="rounded-full border border-white/10 bg-white/4 px-2.5 py-1 text-2xs font-bold text-slate-300">
                                            {{ $log->notification_source }}
                                        </span>

                                    @endif

                                </div>

                                @if (($log->filters_json ?? []) !== [] || ($log->metadata_json ?? []) !== [])

                                    <details class="mt-3">

                                        <summary class="cursor-pointer text-xs font-black text-violet-300">
                                            Lihat JSON
                                        </summary>

                                        <div class="mt-3 grid gap-3 xl:grid-cols-2">

                                            <pre class="max-h-60 overflow-auto rounded-2xl border border-white/10 bg-slate-950 p-3 text-xs leading-6 text-slate-300">{{ json_encode($log->filters_json ?: [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                                            <pre class="max-h-60 overflow-auto rounded-2xl border border-white/10 bg-slate-950 p-3 text-xs leading-6 text-slate-300">{{ json_encode($log->metadata_json ?: [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                                        </div>

                                    </details>

                                @endif

                            </td>

                            <td class="px-5 py-4 align-top">

                                <p class="font-black text-white">
                                    {{ $log->user?->name ?: 'System / Deleted User' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $log->user?->email ?: '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-4 align-top">

                                <p class="text-2xl font-black text-white">
                                    {{ number_format((int) $log->total_affected, 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-4 align-top">

                                <p class="text-sm font-bold text-slate-300">
                                    {{ $log->ip_address ?: '-' }}
                                </p>

                                <p class="mt-1 max-w-xs truncate text-xs text-slate-500">
                                    {{ $log->user_agent ?: '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-4 align-top">

                                <p class="text-sm font-bold text-slate-300">
                                    {{ $dateTime($log->created_at) }}
                                </p>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/4 text-3xl">
                                    🔍
                                </div>

                                <h3 class="mt-5 text-lg font-black text-white">
                                    Activity log belum ada
                                </h3>

                                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                                    Belum ada action Notification Center yang tercatat atau filter terlalu spesifik.
                                </p>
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

</div>

@endsection