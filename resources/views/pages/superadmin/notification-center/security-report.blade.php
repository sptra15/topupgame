@extends('layouts.superadmin')

@section('content')

@php
    $report = $report ?? [];
    $settings = $report['settings'] ?? [];
    $activeAlertSummary = $report['activeAlertSummary'] ?? [];
    $activeAlerts = $report['activeAlerts'] ?? [];
    $resolvedStats = $report['resolvedStats'] ?? [];
    $recentResolvedAlerts = $report['recentResolvedAlerts'] ?? [];
    $actionSummary = $report['actionSummary'] ?? [];
    $urls = $report['urls'] ?? [];

    $enabled = (bool) ($settings['enabled'] ?? false);

    $severityClass =
        static function (?string $severity): array {
            return match ($severity) {
                'critical',
                'danger' => [
                    'badge' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                    'card' => 'border-rose-400/20 bg-rose-500/10',
                    'icon' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                    'button' => 'border-rose-400/20 bg-rose-500/10 text-rose-200 hover:bg-rose-500/20',
                ],

                'warning' => [
                    'badge' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                    'card' => 'border-amber-400/20 bg-amber-500/10',
                    'icon' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                    'button' => 'border-amber-400/20 bg-amber-500/10 text-amber-200 hover:bg-amber-500/20',
                ],

                default => [
                    'badge' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
                    'card' => 'border-cyan-400/20 bg-cyan-500/10',
                    'icon' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
                    'button' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200 hover:bg-cyan-500/20',
                ],
            };
        };
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-rose-600/20 via-violet-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-rose-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div class="max-w-3xl">

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-rose-400/20 bg-rose-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.24em] text-rose-200">
                        <span class="h-2 w-2 rounded-full bg-rose-400 shadow-lg shadow-rose-400/40"></span>
                        Notification Security Report
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Security Report
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                        Laporan lengkap keamanan Notification Center, berisi security alert aktif, resolved alert terbaru, activity log summary, dan konfigurasi threshold yang sedang berjalan.
                    </p>

                    <p class="mt-3 text-xs font-bold text-slate-500">
                        Generated at:
                        {{ $report['generatedAt'] ?? '-' }}
                    </p>

                    <div class="mt-5 flex flex-wrap gap-3">

                        @if (! empty($urls['notification_center'] ?? null))

                            <a
                                href="{{ $urls['notification_center'] }}"
                                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                                Notification Center
                            </a>

                        @endif

                        @if (! empty($urls['activity_logs'] ?? null))

                            <a
                                href="{{ $urls['activity_logs'] }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                Activity Logs
                            </a>

                        @endif

                        @if (! empty($urls['resolved_alerts'] ?? null))

                            <a
                                href="{{ $urls['resolved_alerts'] }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                Resolved Alerts
                            </a>

                        @endif

                        @if (! empty($urls['settings'] ?? null))

                            <a
                                href="{{ $urls['settings'] }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-rose-400/20 bg-rose-500/10 px-5 py-3 text-sm font-black text-rose-200 transition hover:bg-rose-500/20">
                                Settings
                            </a>

                        @endif

                        @if (! empty($urls['export'] ?? null))

                            <a
                                href="{{ $urls['export'] }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                Export Report CSV
                            </a>

                        @endif

                    </div>

                </div>

                <div class="w-full max-w-sm rounded-4xl border border-white/10 bg-slate-950/50 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Security Status
                    </p>

                    <p class="mt-3 text-4xl font-black {{ $enabled ? 'text-emerald-200' : 'text-slate-300' }}">
                        {{ $enabled ? 'Active' : 'Disabled' }}
                    </p>

                    <p class="mt-3 text-sm leading-6 text-slate-400">
                        {{ number_format((int) ($activeAlertSummary['total'] ?? 0), 0, ',', '.') }}
                        active alert,
                        {{ number_format((int) ($activeAlertSummary['critical'] ?? 0), 0, ',', '.') }}
                        critical.
                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- MAIN STATS --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @foreach ([
            [
                'label' => 'Active Alerts',
                'value' => $activeAlertSummary['total'] ?? 0,
                'icon' => '🛡️',
                'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],
            [
                'label' => 'Critical',
                'value' => $activeAlertSummary['critical'] ?? 0,
                'icon' => '🚨',
                'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],
            [
                'label' => 'Warning',
                'value' => $activeAlertSummary['warning'] ?? 0,
                'icon' => '⚠️',
                'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            ],
            [
                'label' => 'Resolved Total',
                'value' => $resolvedStats['total'] ?? 0,
                'icon' => '✅',
                'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            ],
            [
                'label' => 'Resolved Today',
                'value' => $resolvedStats['today'] ?? 0,
                'icon' => '📅',
                'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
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

    {{-- SETTINGS --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Active Security Settings
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Konfigurasi threshold Notification Security yang sedang digunakan sistem.
                </p>

            </div>

            @if (! empty($urls['settings'] ?? null))

                <a
                    href="{{ $urls['settings'] }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-rose-400/20 bg-rose-500/10 px-5 py-3 text-sm font-black text-rose-200 transition hover:bg-rose-500/20">
                    Edit Settings
                </a>

            @endif

        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-7">

            @foreach ([
                [
                    'label' => 'Enabled',
                    'value' => $enabled ? 'YES' : 'NO',
                    'suffix' => '',
                    'icon' => $enabled ? '✅' : '⏸️',
                    'class' => $enabled ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200' : 'border-slate-400/20 bg-slate-500/10 text-slate-300',
                ],
                [
                    'label' => 'Window',
                    'value' => $settings['window_hours'] ?? 24,
                    'suffix' => 'jam',
                    'icon' => '🕒',
                    'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
                ],
                [
                    'label' => 'Bulk Warning',
                    'value' => $settings['bulk_high_impact_threshold'] ?? 20,
                    'suffix' => 'item',
                    'icon' => '⚠️',
                    'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                ],
                [
                    'label' => 'Bulk Critical',
                    'value' => $settings['bulk_critical_threshold'] ?? 50,
                    'suffix' => 'item',
                    'icon' => '🚨',
                    'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                ],
                [
                    'label' => 'Export Spike',
                    'value' => $settings['export_spike_threshold'] ?? 3,
                    'suffix' => 'x',
                    'icon' => '📤',
                    'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
                ],
                [
                    'label' => 'Bulk Spike',
                    'value' => $settings['bulk_action_spike_threshold'] ?? 5,
                    'suffix' => 'x',
                    'icon' => '📦',
                    'class' => 'border-orange-400/20 bg-orange-500/10 text-orange-200',
                ],
                [
                    'label' => 'Cleanup',
                    'value' => $settings['resolved_cleanup_days'] ?? 180,
                    'suffix' => 'hari',
                    'icon' => '🧹',
                    'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
                ],
            ] as $setting)

                <article class="rounded-3xl border border-white/10 bg-slate-950/40 p-4">

                    <div class="flex items-start justify-between gap-3">

                        <div>

                            <p class="text-[10px] font-black uppercase tracking-[0.14em] text-slate-500">
                                {{ $setting['label'] }}
                            </p>

                            <p class="mt-3 text-2xl font-black text-white">
                                {{ is_numeric($setting['value']) ? number_format((int) $setting['value'], 0, ',', '.') : $setting['value'] }}

                                @if ($setting['suffix'] !== '')
                                    <span class="text-xs font-black text-slate-500">
                                        {{ $setting['suffix'] }}
                                    </span>
                                @endif
                            </p>

                        </div>

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border text-xl {{ $setting['class'] }}">
                            {{ $setting['icon'] }}
                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

    {{-- ACTIVE ALERTS --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Active Security Alerts
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Security alert yang masih aktif dan belum resolved.
                </p>

            </div>

            <div class="rounded-full border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-300">
                {{ number_format(count($activeAlerts), 0, ',', '.') }} data
            </div>

        </div>

        <div class="divide-y divide-white/10">

            @forelse ($activeAlerts as $alert)

                @php
                    $classes = $severityClass($alert['severity'] ?? 'info');
                    $metadata = $alert['metadata'] ?? [];
                @endphp

                <article class="p-5 transition hover:bg-white/3">

                    <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">

                        <div class="flex gap-4">

                            <div class="mt-1 flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $classes['icon'] }}">
                                {{ $alert['icon'] ?? '⚠️' }}
                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="inline-flex rounded-full border px-3 py-1 text-[10px] font-black uppercase tracking-widest {{ $classes['badge'] }}">
                                        {{ $alert['severityLabel'] ?? '-' }}
                                    </span>

                                    <span class="text-xs font-bold text-slate-500">
                                        {{ $alert['createdAt'] ?? '-' }}
                                    </span>

                                </div>

                                <h3 class="mt-3 text-lg font-black text-white">
                                    {{ $alert['title'] ?? '-' }}
                                </h3>

                                <p class="mt-2 text-sm leading-7 text-slate-400">
                                    {{ $alert['message'] ?? '-' }}
                                </p>

                                @if ($metadata !== [])

                                    <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">

                                        @foreach ($metadata as $key => $value)

                                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                                <p class="text-[10px] font-black uppercase tracking-[0.14em] text-slate-500">
                                                    {{ Str::headline($key) }}
                                                </p>

                                                <p class="mt-1 break-words text-xs font-bold text-slate-200">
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
                                    Total
                                </p>

                                <p class="mt-1 text-2xl font-black text-white">
                                    {{ number_format((int) ($alert['total'] ?? 0), 0, ',', '.') }}
                                </p>

                            </div>

                            @if (! empty($alert['url'] ?? null))

                                <a
                                    href="{{ $alert['url'] }}"
                                    class="inline-flex items-center justify-center rounded-2xl border px-4 py-3 text-xs font-black transition {{ $classes['button'] }}">
                                    {{ $alert['actionLabel'] ?? 'Lihat Detail' }}
                                </a>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="px-5 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-emerald-400/20 bg-emerald-500/10 text-3xl text-emerald-200">
                        ✅
                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        Tidak Ada Active Security Alert
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                        Semua aktivitas Notification Center masih aman berdasarkan threshold aktif.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- ACTION SUMMARY + RESOLVED --}}
    <section class="grid gap-6 xl:grid-cols-2">

        {{-- ACTION SUMMARY --}}
        <div class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

            <div class="border-b border-white/10 px-5 py-5">

                <h2 class="text-xl font-black text-white">
                    Activity Logs Summary
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Ringkasan action dalam window deteksi security.
                </p>

            </div>

            <div class="divide-y divide-white/10">

                @forelse ($actionSummary as $row)

                    <article class="p-5">

                        <div class="flex items-center justify-between gap-4">

                            <div>

                                <h3 class="text-sm font-black text-white">
                                    {{ $row['label'] ?? '-' }}
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $row['action'] ?? '-' }}
                                </p>

                            </div>

                            <div class="text-right">

                                <p class="text-2xl font-black text-white">
                                    {{ number_format((int) ($row['total_actions'] ?? 0), 0, ',', '.') }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    actions
                                </p>

                            </div>

                        </div>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                <p class="text-[10px] font-black uppercase tracking-[0.14em] text-slate-500">
                                    Total Affected
                                </p>

                                <p class="mt-1 text-sm font-bold text-slate-200">
                                    {{ number_format((int) ($row['total_affected'] ?? 0), 0, ',', '.') }}
                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                <p class="text-[10px] font-black uppercase tracking-[0.14em] text-slate-500">
                                    Last Action
                                </p>

                                <p class="mt-1 text-sm font-bold text-slate-200">
                                    {{ $row['last_action_at'] ?? '-' }}
                                </p>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="px-5 py-16 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/4 text-3xl">
                            📊
                        </div>

                        <h3 class="mt-5 text-lg font-black text-white">
                            Belum ada activity summary
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                            Belum ada Notification Activity Log dalam window deteksi.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

        {{-- RECENT RESOLVED --}}
        <div class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

            <div class="border-b border-white/10 px-5 py-5">

                <h2 class="text-xl font-black text-white">
                    Recent Resolved Alerts
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Security alert terbaru yang sudah ditutup oleh Super Admin.
                </p>

            </div>

            <div class="divide-y divide-white/10">

                @forelse ($recentResolvedAlerts as $alert)

                    @php
                        $classes = $severityClass($alert['alert_severity'] ?? 'info');
                    @endphp

                    <article class="p-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="inline-flex rounded-full border px-3 py-1 text-[10px] font-black uppercase tracking-widest {{ $classes['badge'] }}">
                                        {{ $alert['alert_severity'] ?? '-' }}
                                    </span>

                                    <span class="inline-flex rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-emerald-200">
                                        Resolved
                                    </span>

                                </div>

                                <h3 class="mt-3 text-sm font-black text-white">
                                    {{ $alert['alert_title'] ?? '-' }}
                                </h3>

                                <p class="mt-1 break-all text-xs font-bold text-slate-500">
                                    {{ $alert['alert_id'] ?? '-' }}
                                </p>

                                <p class="mt-3 text-xs leading-6 text-slate-400">
                                    {{ $alert['admin_note'] ?? '-' }}
                                </p>

                            </div>

                            <div class="shrink-0 text-left sm:text-right">

                                <p class="text-xs font-black text-slate-300">
                                    {{ $alert['resolved_by'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $alert['resolved_at'] ?? '-' }}
                                </p>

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
                            Alert yang sudah di-Mark Resolved akan muncul di sini.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>

</div>

@endsection
