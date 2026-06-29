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

    $securityItems =
        $notificationSecurityQuickCard['items']
        ??
        [];

    $securityEnabled =
        (bool) (
            $notificationSecurityQuickCard['enabled']
            ??
            false
        );

    $hasSecurityAlerts =
        (bool) (
            $notificationSecurityQuickCard['hasAlerts']
            ??
            $notificationSecurityQuickCard['has_alerts']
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

    $severityClass =
        static function (?string $severity): array {
            return match ($severity) {
                'critical',
                'danger' => [
                    'badge' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                    'icon' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                    'button' => 'border-rose-400/20 bg-rose-500/10 text-rose-200 hover:bg-rose-500/20',
                ],

                'warning' => [
                    'badge' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                    'icon' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                    'button' => 'border-amber-400/20 bg-amber-500/10 text-amber-200 hover:bg-amber-500/20',
                ],

                default => [
                    'badge' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
                    'icon' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
                    'button' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200 hover:bg-cyan-500/20',
                ],
            };
        };
@endphp

<section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

    <div class="relative overflow-hidden p-5 sm:p-6">

        <div class="absolute inset-0 bg-linear-to-br from-rose-600/15 via-violet-500/10 to-cyan-500/10"></div>
        <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-rose-500/15 blur-3xl"></div>
        <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative z-10">

            <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">

                <div class="max-w-3xl">

                    <div class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-black uppercase tracking-[0.22em]
                        {{ $securityEnabled
                            ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200'
                            : 'border-slate-400/20 bg-slate-500/10 text-slate-300' }}">
                        <span class="h-2 w-2 rounded-full {{ $securityEnabled ? 'bg-emerald-400 shadow-lg shadow-emerald-400/40' : 'bg-slate-400' }}"></span>
                        Notification Security
                    </div>

                    <h2 class="mt-4 text-2xl font-black text-white">
                        Security Alert Monitoring
                    </h2>

                    <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-300">
                        Monitoring aksi sensitif di Notification Center seperti Bulk Dismiss besar, Bulk Restore besar, Export CSV terlalu sering, dan spike bulk action.
                    </p>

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
                                Security Settings
                            </a>

                        @endif

                        @if (Route::has('superadmin.notification-center.security-report.index'))

                            <a
                                href="{{ route('superadmin.notification-center.security-report.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-orange-400/20 bg-orange-500/10 px-5 py-3 text-sm font-black text-orange-200 transition hover:bg-orange-500/20">
                                Report
                            </a>

                        @endif

                    </div>

                </div>

                <div class="grid w-full gap-3 sm:grid-cols-3 xl:max-w-lg">

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-4 text-center">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Status
                        </p>

                        <p class="mt-2 text-2xl font-black {{ $securityEnabled ? 'text-emerald-200' : 'text-slate-300' }}">
                            {{ $notificationSecurityQuickCard['statusLabel'] ?? $notificationSecurityQuickCard['status_label'] ?? '-' }}
                        </p>

                    </div>

                    <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 p-4 text-center">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-rose-200">
                            Alerts
                        </p>

                        <p class="mt-2 text-2xl font-black text-white">
                            {{ number_format($totalSecurityAlerts, 0, ',', '.') }}
                        </p>

                    </div>

                    <div class="rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4 text-center">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-amber-200">
                            Window
                        </p>

                        <p class="mt-2 text-2xl font-black text-white">
                            {{ number_format((int) ($securitySettings['window_hours'] ?? 24), 0, ',', '.') }}j
                        </p>

                    </div>

                </div>

            </div>

            <div class="mt-5 grid gap-4 xl:grid-cols-7">

                <div class="xl:col-span-3 rounded-3xl border border-white/10 bg-slate-950/40 p-5">

                    <div class="flex items-center justify-between gap-3">

                        <div>

                            <h3 class="text-lg font-black text-white">
                                Active Security Alerts
                            </h3>

                            <p class="mt-1 text-sm text-slate-400">
                                Alert aktif yang belum di-resolve.
                            </p>

                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-rose-400/20 bg-rose-500/10 text-2xl text-rose-200">
                            🛡️
                        </div>

                    </div>

                    @if ($hasSecurityAlerts && $securityItems !== [])

                        <div class="mt-5 space-y-3">

                            @foreach (array_slice($securityItems, 0, 3) as $alert)

                                @php
                                    $classes =
                                        $severityClass(
                                            $alert['severity'] ?? 'info'
                                        );
                                @endphp

                                <article class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">

                                    <div class="flex gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border text-xl {{ $classes['icon'] }}">
                                            {{ $alert['icon'] ?? '⚠️' }}
                                        </div>

                                        <div class="min-w-0 flex-1">

                                            <div class="flex flex-wrap items-center gap-2">

                                                <span class="inline-flex rounded-full border px-2.5 py-1 text-[10px] font-black uppercase tracking-widest {{ $classes['badge'] }}">
                                                    {{ $alert['severityLabel'] ?? 'Alert' }}
                                                </span>

                                                <span class="text-[11px] font-bold text-slate-500">
                                                    {{ $alert['createdAt'] ?? '-' }}
                                                </span>

                                            </div>

                                            <h4 class="mt-2 text-sm font-black text-white">
                                                {{ $alert['title'] ?? '-' }}
                                            </h4>

                                            <p class="mt-1 line-clamp-2 text-xs leading-6 text-slate-400">
                                                {{ $alert['message'] ?? '-' }}
                                            </p>

                                            @if (! empty($alert['url'] ?? null))

                                                <a
                                                    href="{{ $alert['url'] }}"
                                                    class="mt-3 inline-flex items-center justify-center rounded-xl border px-3 py-2 text-[11px] font-black transition {{ $classes['button'] }}">
                                                    {{ $alert['actionLabel'] ?? 'Lihat Detail' }}
                                                </a>

                                            @endif

                                        </div>

                                    </div>

                                </article>

                            @endforeach

                        </div>

                    @else

                        <div class="mt-5 rounded-3xl border border-emerald-400/20 bg-emerald-500/10 p-5 text-center">

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 text-3xl text-emerald-200">
                                ✅
                            </div>

                            <h4 class="mt-4 font-black text-white">
                                Tidak Ada Security Alert Aktif
                            </h4>

                            <p class="mt-2 text-sm leading-6 text-emerald-100/70">
                                Aktivitas Notification Center saat ini aman berdasarkan threshold yang aktif.
                            </p>

                        </div>

                    @endif

                </div>

                <div class="xl:col-span-4 grid gap-4 sm:grid-cols-2">

                    @foreach ([
                        [
                            'label' => 'Bulk Warning',
                            'value' => $securitySettings['bulk_high_impact_threshold'] ?? 20,
                            'suffix' => 'items',
                            'icon' => '⚠️',
                            'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
                            'desc' => 'Bulk dismiss/restore mulai dianggap high impact.',
                        ],
                        [
                            'label' => 'Bulk Critical',
                            'value' => $securitySettings['bulk_critical_threshold'] ?? 50,
                            'suffix' => 'items',
                            'icon' => '🚨',
                            'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                            'desc' => 'Bulk dismiss dianggap critical.',
                        ],
                        [
                            'label' => 'Export Spike',
                            'value' => $securitySettings['export_spike_threshold'] ?? 3,
                            'suffix' => 'x',
                            'icon' => '📤',
                            'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
                            'desc' => 'Export CSV dalam window deteksi.',
                        ],
                        [
                            'label' => 'Bulk Action Spike',
                            'value' => $securitySettings['bulk_action_spike_threshold'] ?? 5,
                            'suffix' => 'x',
                            'icon' => '📦',
                            'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
                            'desc' => 'Jumlah bulk action dalam window deteksi.',
                        ],
                        [
                            'label' => 'Cleanup Resolved',
                            'value' => $securitySettings['resolved_cleanup_days'] ?? 180,
                            'suffix' => 'hari',
                            'icon' => '🧹',
                            'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
                            'desc' => 'Umur resolved alert sebelum cleanup.',
                        ],
                        [
                            'label' => 'Critical Count',
                            'value' => $notificationSecurityQuickCard['critical'] ?? 0,
                            'suffix' => 'alert',
                            'icon' => '🔥',
                            'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
                            'desc' => 'Jumlah critical alert aktif.',
                        ],
                    ] as $item)

                        <article class="rounded-3xl border border-white/10 bg-slate-950/40 p-5">

                            <div class="flex items-start justify-between gap-4">

                                <div>

                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                        {{ $item['label'] }}
                                    </p>

                                    <p class="mt-3 text-3xl font-black text-white">
                                        {{ number_format((int) $item['value'], 0, ',', '.') }}
                                        <span class="text-sm font-black text-slate-500">
                                            {{ $item['suffix'] }}
                                        </span>
                                    </p>

                                    <p class="mt-2 text-xs leading-6 text-slate-400">
                                        {{ $item['desc'] }}
                                    </p>

                                </div>

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $item['class'] }}">
                                    {{ $item['icon'] }}
                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>
