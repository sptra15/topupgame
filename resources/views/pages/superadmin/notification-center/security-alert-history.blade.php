@extends('layouts.superadmin')

@section('content')

@php
    $alerts = $alerts ?? collect();
    $stats = $stats ?? [];
    $filters = $filters ?? [];
    $severityOptions = $severityOptions ?? [];
    $users = $users ?? collect();

    $exportFilters = array_filter([
        'search' => $filters['search'] ?? null,
        'severity' => $filters['severity'] ?? null,
        'user_id' => $filters['user_id'] ?? null,
        'date_from' => $filters['date_from'] ?? null,
        'date_to' => $filters['date_to'] ?? null,
    ]);

    $severityClass =
        static function (?string $severity): string {
            return match ($severity) {
                'critical' =>
                    'border-rose-400/20 bg-rose-500/10 text-rose-200',

                'warning' =>
                    'border-amber-400/20 bg-amber-500/10 text-amber-200',

                'info' =>
                    'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',

                default =>
                    'border-slate-400/20 bg-slate-500/10 text-slate-300',
            };
        };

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

    {{-- FLASH --}}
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

    {{-- HEADER --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-emerald-600/20 via-violet-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-violet-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div class="max-w-3xl">

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.24em] text-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></span>
                        Security Alert History
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Resolved Security Alerts
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                        Riwayat security alert Notification Center yang sudah ditandai resolved oleh Super Admin. Data ini tidak menghapus activity log asli.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-3">

                        @if (Route::has('superadmin.notification-center.index'))

                            <a
                                href="{{ route('superadmin.notification-center.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                                Notification Center
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.logs.index'))

                            <a
                                href="{{ route('superadmin.notification-center.logs.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                Activity Logs
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.security-alerts.resolved.export'))

                            <a
                                href="{{ route('superadmin.notification-center.security-alerts.resolved.export', $exportFilters) }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                Export Resolved CSV
                            </a>

                        @endif

                    </div>

                </div>

                <div class="w-full max-w-sm rounded-4xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Total Resolved
                    </p>

                    <p class="mt-3 text-5xl font-black text-white">
                        {{ number_format((int) ($stats['total'] ?? 0), 0, ',', '.') }}
                    </p>

                    <p class="mt-3 text-sm leading-6 text-slate-400">
                        {{ number_format((int) ($stats['today'] ?? 0), 0, ',', '.') }}
                        resolved hari ini.
                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- STATS --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @foreach ([
            [
                'label' => 'Total',
                'value' => $stats['total'] ?? 0,
                'icon' => '✅',
                'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            ],
            [
                'label' => 'Today',
                'value' => $stats['today'] ?? 0,
                'icon' => '📅',
                'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            ],
            [
                'label' => 'Critical',
                'value' => $stats['critical'] ?? 0,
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
                'label' => 'Resolvers',
                'value' => $stats['uniqueResolvers'] ?? 0,
                'icon' => '👤',
                'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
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

    {{-- FILTER --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Filter Resolved Alerts
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari berdasarkan Alert ID, judul alert, catatan admin, severity, resolver, IP, dan tanggal resolved.
                </p>

            </div>

            <a
                href="{{ route('superadmin.notification-center.security-alerts.resolved.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.notification-center.security-alerts.resolved.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-6">

            <div class="xl:col-span-2">

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="bulk dismiss, export, admin, IP..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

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
                    Resolver
                </label>

                <select
                    name="user_id"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="0">
                        Semua Resolver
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

            <div class="xl:col-span-6">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    {{-- LIST --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Resolved Alert List
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Riwayat security alert yang sudah dicek dan ditutup.
                </p>

            </div>

            <div class="rounded-full border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-300">
                {{ method_exists($alerts, 'total') ? number_format($alerts->total(), 0, ',', '.') : 0 }} data
            </div>

        </div>

        <div class="divide-y divide-white/10">

            @forelse ($alerts as $alert)

                @php
                    $metadata = $alert->metadata_json ?: [];
                    $alertTitle = data_get($metadata, 'alert_title', '-');
                    $alertSeverity = data_get($metadata, 'alert_severity', '-');
                    $resolvedIp = data_get($metadata, 'resolved_ip', '-');
                    $resolvedUserAgent = data_get($metadata, 'resolved_user_agent', '-');
                @endphp

                <article class="p-5 transition hover:bg-white/3">

                    <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-2">

                                <span class="inline-flex rounded-full border px-3 py-1 text-2xs font-black uppercase tracking-widest {{ $severityClass($alertSeverity) }}">
                                    {{ $alertSeverity ?: '-' }}
                                </span>

                                <span class="inline-flex rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1 text-2xs font-black uppercase tracking-widest text-emerald-200">
                                    Resolved
                                </span>

                                <span class="text-xs font-bold text-slate-500">
                                    {{ $dateTime($alert->resolved_at) }}
                                </span>

                            </div>

                            <h3 class="mt-3 text-lg font-black text-white">
                                {{ $alertTitle }}
                            </h3>

                            <p class="mt-2 break-all text-xs font-bold text-slate-500">
                                {{ $alert->alert_id }}
                            </p>

                            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                    <p class="text-2xs font-black uppercase tracking-[0.14em] text-slate-500">
                                        Resolved By
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-slate-200">
                                        {{ $alert->resolver?->name ?: 'System / Deleted User' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $alert->resolver?->email ?: '-' }}
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                    <p class="text-2xs font-black uppercase tracking-[0.14em] text-slate-500">
                                        IP Address
                                    </p>

                                    <p class="mt-1 wrap-break-word text-sm font-bold text-slate-200">
                                        {{ $resolvedIp }}
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3 xl:col-span-2">

                                    <p class="text-2xs font-black uppercase tracking-[0.14em] text-slate-500">
                                        User Agent
                                    </p>

                                    <p class="mt-1 wrap-break-word text-xs font-bold text-slate-200">
                                        {{ $resolvedUserAgent }}
                                    </p>

                                </div>

                            </div>

                            <div class="mt-4 rounded-3xl border border-white/10 bg-slate-950/40 p-4">

                                <p class="text-2xs font-black uppercase tracking-[0.14em] text-slate-500">
                                    Admin Note
                                </p>

                                <p class="mt-2 text-sm leading-7 text-slate-300">
                                    {{ $alert->admin_note ?: 'Tidak ada catatan admin.' }}
                                </p>

                            </div>

                            <details class="mt-4">

                                <summary class="cursor-pointer text-xs font-black text-violet-300">
                                    Lihat Metadata JSON
                                </summary>

                                <pre class="mt-3 max-h-72 overflow-auto rounded-2xl border border-white/10 bg-slate-950 p-4 text-xs leading-6 text-slate-300">{{ json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                            </details>

                        </div>

                        <div class="flex shrink-0 flex-col gap-3 xl:min-w-52">

                            @if (Route::has('superadmin.notification-center.security-alerts.reopen'))

                                <form
                                    method="POST"
                                    action="{{ route('superadmin.notification-center.security-alerts.reopen') }}"
                                    onsubmit="return confirm('Yakin ingin membuka ulang security alert ini? Alert akan muncul lagi jika kondisi masih terdeteksi.')">
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="alert_id"
                                        value="{{ $alert->alert_id }}">

                                    <button
                                        type="submit"
                                        class="inline-flex w-full items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 px-4 py-3 text-xs font-black text-amber-200 transition hover:bg-amber-500/20">
                                        Reopen Alert
                                    </button>

                                </form>

                            @endif

                            @if (Route::has('superadmin.notification-center.logs.index'))

                                <a
                                    href="{{ route('superadmin.notification-center.logs.index') }}"
                                    class="inline-flex w-full items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-4 py-3 text-xs font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                    Activity Logs
                                </a>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="px-5 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/4 text-3xl">
                        ✅
                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        Belum ada resolved alert
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                        Security Alert yang sudah di-Mark Resolved akan muncul di halaman ini.
                    </p>

                </div>

            @endforelse

        </div>

        @if (method_exists($alerts, 'links'))

            <div class="border-t border-white/10 px-5 py-5">
                {{ $alerts->links() }}
            </div>

        @endif

    </section>

</div>

@endsection
