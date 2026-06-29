@php
    $notificationSecurityQuickCard =
        $notificationSecurityQuickCard
        ??
        [
            'enabled' => false,
            'status_label' => 'Unavailable',
            'statusLabel' => 'Unavailable',
            'total_alerts' => 0,
            'totalAlerts' => 0,
            'critical' => 0,
            'warning' => 0,
            'info' => 0,
            'has_alerts' => false,
            'hasAlerts' => false,
            'items' => [],
            'settings' => [],
            'urls' => [],
        ];

    $securitySettings =
        $notificationSecurityQuickCard['settings']
        ??
        [];

    $securityUrls =
        $notificationSecurityQuickCard['urls']
        ??
        [];

    $securityEnabled =
        (bool) (
            $notificationSecurityQuickCard['enabled']
            ??
            false
        );

    $totalSecurityAlerts =
        (int) (
            $notificationSecurityQuickCard['totalAlerts']
            ??
            $notificationSecurityQuickCard['total_alerts']
            ??
            0
        );

    $criticalSecurityAlerts =
        (int) (
            $notificationSecurityQuickCard['critical']
            ??
            0
        );

    $warningSecurityAlerts =
        (int) (
            $notificationSecurityQuickCard['warning']
            ??
            0
        );

    $healthTone =
        ! $securityEnabled
            ? 'disabled'
            : (
                $criticalSecurityAlerts > 0
                    ? 'danger'
                    : (
                        $warningSecurityAlerts > 0 || $totalSecurityAlerts > 0
                            ? 'warning'
                            : 'healthy'
                    )
            );

    $healthLabel =
        match ($healthTone) {
            'danger' =>
                'Critical Attention',

            'warning' =>
                'Need Review',

            'healthy' =>
                'Healthy',

            default =>
                'Disabled',
        };

    $healthIcon =
        match ($healthTone) {
            'danger' =>
                '🚨',

            'warning' =>
                '⚠️',

            'healthy' =>
                '✅',

            default =>
                '⏸️',
        };

    $healthClass =
        match ($healthTone) {
            'danger' =>
                [
                    'card' => 'border-rose-400/20 bg-rose-500/10',
                    'badge' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                    'icon' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                    'button' => 'border-rose-400/20 bg-rose-500/10 text-rose-200 hover:bg-rose-500/20',
                    'dot' => 'bg-rose-400 shadow-rose-400/40',
                ],

            'warning' =>
                [
                    'card' => 'border-amber-400/20 bg-amber-500/10',
                    'badge' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                    'icon' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                    'button' => 'border-amber-400/20 bg-amber-500/10 text-amber-200 hover:bg-amber-500/20',
                    'dot' => 'bg-amber-400 shadow-amber-400/40',
                ],

            'healthy' =>
                [
                    'card' => 'border-emerald-400/20 bg-emerald-500/10',
                    'badge' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
                    'icon' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
                    'button' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200 hover:bg-emerald-500/20',
                    'dot' => 'bg-emerald-400 shadow-emerald-400/40',
                ],

            default =>
                [
                    'card' => 'border-slate-400/20 bg-slate-500/10',
                    'badge' => 'border-slate-400/20 bg-slate-500/10 text-slate-300',
                    'icon' => 'border-slate-400/20 bg-slate-500/10 text-slate-300',
                    'button' => 'border-slate-400/20 bg-slate-500/10 text-slate-300 hover:bg-slate-500/20',
                    'dot' => 'bg-slate-400 shadow-slate-400/40',
                ],
        };
@endphp

<section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

    <div class="relative overflow-hidden p-5 sm:p-6">

        <div class="absolute inset-0 bg-linear-to-br from-rose-600/10 via-violet-500/10 to-cyan-500/10"></div>
        <div class="absolute -right-20 -top-20 h-60 w-60 rounded-full bg-rose-500/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative z-10">

            <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">

                <div class="min-w-0">

                    <div class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-black uppercase tracking-[0.2em] {{ $healthClass['badge'] }}">
                        <span class="h-2 w-2 rounded-full shadow-lg {{ $healthClass['dot'] }}"></span>
                        System Health
                    </div>

                    <div class="mt-4 flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border text-3xl {{ $healthClass['icon'] }}">
                            {{ $healthIcon }}
                        </div>

                        <div class="min-w-0">

                            <h2 class="text-2xl font-black text-white">
                                Notification Security Health
                            </h2>

                            <p class="mt-2 text-sm leading-7 text-slate-300">
                                Status keamanan Notification Center berdasarkan security alert aktif, threshold, export spike, dan bulk action.
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">

                                <span class="inline-flex rounded-full border px-3 py-1 text-[10px] font-black uppercase tracking-widest {{ $healthClass['badge'] }}">
                                    {{ $healthLabel }}
                                </span>

                                <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-slate-300">
                                    {{ $securityEnabled ? 'Enabled' : 'Disabled' }}
                                </span>

                                <span class="inline-flex rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-slate-300">
                                    Window {{ number_format((int) ($securitySettings['window_hours'] ?? 24), 0, ',', '.') }} Jam
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="grid w-full gap-3 sm:grid-cols-3 xl:max-w-lg">

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-4 text-center">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Alerts
                        </p>

                        <p class="mt-2 text-3xl font-black text-white">
                            {{ number_format($totalSecurityAlerts, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs font-bold text-slate-500">
                            aktif
                        </p>

                    </div>

                    <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 p-4 text-center">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-rose-200">
                            Critical
                        </p>

                        <p class="mt-2 text-3xl font-black text-white">
                            {{ number_format($criticalSecurityAlerts, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs font-bold text-rose-100/60">
                            prioritas tinggi
                        </p>

                    </div>

                    <div class="rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4 text-center">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-amber-200">
                            Warning
                        </p>

                        <p class="mt-2 text-3xl font-black text-white">
                            {{ number_format($warningSecurityAlerts, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs font-bold text-amber-100/60">
                            perlu dicek
                        </p>

                    </div>

                </div>

            </div>

            <div class="mt-5 grid gap-4 xl:grid-cols-6">

                <div class="xl:col-span-2 rounded-3xl border border-white/10 bg-slate-950/40 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                        Bulk Warning
                    </p>

                    <p class="mt-3 text-3xl font-black text-white">
                        {{ number_format((int) ($securitySettings['bulk_high_impact_threshold'] ?? 20), 0, ',', '.') }}
                        <span class="text-sm font-black text-slate-500">
                            item
                        </span>
                    </p>

                    <p class="mt-2 text-xs leading-6 text-slate-400">
                        Minimal item terkena bulk action agar muncul warning.
                    </p>

                </div>

                <div class="xl:col-span-2 rounded-3xl border border-white/10 bg-slate-950/40 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                        Bulk Critical
                    </p>

                    <p class="mt-3 text-3xl font-black text-white">
                        {{ number_format((int) ($securitySettings['bulk_critical_threshold'] ?? 50), 0, ',', '.') }}
                        <span class="text-sm font-black text-slate-500">
                            item
                        </span>
                    </p>

                    <p class="mt-2 text-xs leading-6 text-slate-400">
                        Minimal Bulk Dismiss agar dianggap critical.
                    </p>

                </div>

                <div class="xl:col-span-1 rounded-3xl border border-white/10 bg-slate-950/40 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                        Export
                    </p>

                    <p class="mt-3 text-3xl font-black text-white">
                        {{ number_format((int) ($securitySettings['export_spike_threshold'] ?? 3), 0, ',', '.') }}x
                    </p>

                    <p class="mt-2 text-xs leading-6 text-slate-400">
                        Spike export.
                    </p>

                </div>

                <div class="xl:col-span-1 rounded-3xl border border-white/10 bg-slate-950/40 p-5">

                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                        Cleanup
                    </p>

                    <p class="mt-3 text-3xl font-black text-white">
                        {{ number_format((int) ($securitySettings['resolved_cleanup_days'] ?? 180), 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs leading-6 text-slate-400">
                        hari.
                    </p>

                </div>

            </div>

            <div class="mt-5 flex flex-wrap gap-3">

                @if (! empty($securityUrls['notification_center'] ?? null))

                    <a
                        href="{{ $securityUrls['notification_center'] }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Notification Center
                    </a>

                @endif

                @if (! empty($securityUrls['activity_logs'] ?? null))

                    <a
                        href="{{ $securityUrls['activity_logs'] }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                        Activity Logs
                    </a>

                @endif

                @if (! empty($securityUrls['resolved_alerts'] ?? null))

                    <a
                        href="{{ $securityUrls['resolved_alerts'] }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                        Resolved Alerts
                    </a>

                @endif

                @if (! empty($securityUrls['settings'] ?? null))

                    <a
                        href="{{ $securityUrls['settings'] }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-rose-400/20 bg-rose-500/10 px-5 py-3 text-sm font-black text-rose-200 transition hover:bg-rose-500/20">
                        Settings
                    </a>

                @endif

            </div>

        </div>

    </div>

</section>
