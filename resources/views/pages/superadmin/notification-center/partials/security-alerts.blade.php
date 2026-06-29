@php
    $securityAlerts =
        $securityAlerts
        ??
        [
            'total' => 0,
            'critical' => 0,
            'warning' => 0,
            'info' => 0,
            'has_alerts' => false,
            'hasAlerts' => false,
            'items' => [],
            'logs_url' => null,
            'logsUrl' => null,
        ];

    $securityAlertItems =
        $securityAlerts['items']
        ??
        [];

    $securityAlertClass =
        static function (?string $severity): array {
            return match ($severity) {
                'critical' => [
                    'card' => 'border-rose-400/30 bg-rose-500/10',
                    'badge' => 'border-rose-400/30 bg-rose-500/10 text-rose-200',
                    'icon' => 'border-rose-400/30 bg-rose-500/10 text-rose-200',
                    'button' => 'border-rose-400/30 bg-rose-500/10 text-rose-200 hover:bg-rose-500/20',
                ],

                'warning' => [
                    'card' => 'border-amber-400/30 bg-amber-500/10',
                    'badge' => 'border-amber-400/30 bg-amber-500/10 text-amber-200',
                    'icon' => 'border-amber-400/30 bg-amber-500/10 text-amber-200',
                    'button' => 'border-amber-400/30 bg-amber-500/10 text-amber-200 hover:bg-amber-500/20',
                ],

                default => [
                    'card' => 'border-cyan-400/30 bg-cyan-500/10',
                    'badge' => 'border-cyan-400/30 bg-cyan-500/10 text-cyan-200',
                    'icon' => 'border-cyan-400/30 bg-cyan-500/10 text-cyan-200',
                    'button' => 'border-cyan-400/30 bg-cyan-500/10 text-cyan-200 hover:bg-cyan-500/20',
                ],
            };
        };
@endphp

@if (($securityAlerts['hasAlerts'] ?? false) || ($securityAlerts['has_alerts'] ?? false))

    <section class="overflow-hidden rounded-4xl border border-rose-400/20 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-5 sm:p-6">

            <div class="absolute inset-0 bg-linear-to-br from-rose-600/20 via-amber-500/10 to-violet-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-rose-500/20 blur-3xl"></div>

            <div class="relative z-10">

                <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">

                    <div>

                        <div class="inline-flex items-center gap-2 rounded-full border border-rose-400/20 bg-rose-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-rose-200">
                            <span class="h-2 w-2 rounded-full bg-rose-400 shadow-lg shadow-rose-400/40"></span>
                            Security Alert
                        </div>

                        <h2 class="mt-4 text-2xl font-black text-white">
                            Notification Action Warning
                        </h2>

                        <p class="mt-2 max-w-3xl text-sm leading-7 text-slate-300">
                            Sistem mendeteksi aktivitas Notification Center yang perlu diperiksa.
                            Setelah sudah dicek, klik <span class="font-black text-white">Mark Resolved</span> agar alert tidak tampil lagi.
                        </p>

                    </div>

                    <div class="grid w-full gap-3 sm:grid-cols-3 xl:max-w-md">

                        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 p-4 text-center">
                            <p class="text-xs font-black uppercase tracking-[0.14em] text-rose-200">
                                Critical
                            </p>

                            <p class="mt-2 text-2xl font-black text-white">
                                {{ number_format((int) ($securityAlerts['critical'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4 text-center">
                            <p class="text-xs font-black uppercase tracking-[0.14em] text-amber-200">
                                Warning
                            </p>

                            <p class="mt-2 text-2xl font-black text-white">
                                {{ number_format((int) ($securityAlerts['warning'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-white/5 p-4 text-center">
                            <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-400">
                                Total
                            </p>

                            <p class="mt-2 text-2xl font-black text-white">
                                {{ number_format((int) ($securityAlerts['total'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                </div>

                <div class="mt-5 grid gap-4 xl:grid-cols-2">

                    @foreach ($securityAlertItems as $alert)

                        @php
                            $classes =
                                $securityAlertClass(
                                    $alert['severity'] ?? 'info'
                                );

                            $metadata =
                                $alert['metadata'] ?? [];
                        @endphp

                        <article class="rounded-3xl border p-5 {{ $classes['card'] }}">

                            <div class="flex gap-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $classes['icon'] }}">
                                    {{ $alert['icon'] ?? '⚠️' }}
                                </div>

                                <div class="min-w-0 flex-1">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <span class="inline-flex rounded-full border px-3 py-1 text-2xs font-black uppercase tracking-widest {{ $classes['badge'] }}">
                                            {{ $alert['severityLabel'] ?? 'Alert' }}
                                        </span>

                                        <span class="text-xs font-bold text-slate-500">
                                            {{ $alert['createdAt'] ?? '-' }}
                                        </span>

                                    </div>

                                    <h3 class="mt-3 text-lg font-black text-white">
                                        {{ $alert['title'] ?? '-' }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-300">
                                        {{ $alert['message'] ?? '-' }}
                                    </p>

                                    @if ($metadata !== [])

                                        <div class="mt-4 grid gap-3 sm:grid-cols-2">

                                            @foreach ($metadata as $key => $value)

                                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                                    <p class="text-2xs font-black uppercase tracking-[0.14em] text-slate-500">
                                                        {{ Str::headline($key) }}
                                                    </p>

                                                    <p class="mt-1 wrap-break-word text-xs font-bold text-slate-200">
                                                        {{ $value ?: '-' }}
                                                    </p>

                                                </div>

                                            @endforeach

                                        </div>

                                    @endif

                                    <div class="mt-4 flex flex-wrap gap-3">

                                        @if (! empty($alert['url']))

                                            <a
                                                href="{{ $alert['url'] }}"
                                                class="inline-flex items-center justify-center rounded-2xl border px-4 py-2 text-xs font-black transition {{ $classes['button'] }}">
                                                {{ $alert['actionLabel'] ?? 'Lihat Detail' }}
                                            </a>

                                        @endif

                                        @if (! empty($securityAlerts['logsUrl'] ?? $securityAlerts['logs_url'] ?? null))

                                            <a
                                                href="{{ $securityAlerts['logsUrl'] ?? $securityAlerts['logs_url'] }}"
                                                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/10">
                                                Semua Logs
                                            </a>

                                        @endif

                                        @if (Route::has('superadmin.notification-center.security-alerts.resolve'))

                                            <details class="w-full">

                                                <summary class="cursor-pointer rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-2 text-xs font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                                    Mark Resolved
                                                </summary>

                                                <form
                                                    method="POST"
                                                    action="{{ route('superadmin.notification-center.security-alerts.resolve') }}"
                                                    class="mt-3 rounded-3xl border border-emerald-400/20 bg-slate-950/40 p-4">
                                                    @csrf

                                                    <input
                                                        type="hidden"
                                                        name="alert_id"
                                                        value="{{ $alert['id'] ?? '' }}">

                                                    <input
                                                        type="hidden"
                                                        name="alert_title"
                                                        value="{{ $alert['title'] ?? '' }}">

                                                    <input
                                                        type="hidden"
                                                        name="alert_severity"
                                                        value="{{ $alert['severity'] ?? '' }}">

                                                    <label class="text-2xs font-black uppercase tracking-[0.16em] text-slate-500">
                                                        Catatan Admin
                                                    </label>

                                                    <textarea
                                                        name="admin_note"
                                                        rows="3"
                                                        placeholder="Contoh: Sudah dicek, bulk dismiss dilakukan untuk cleanup notifikasi lama."
                                                        class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-xs text-white placeholder:text-slate-600 focus:border-emerald-500 focus:outline-none"></textarea>

                                                    <button
                                                        type="submit"
                                                        class="mt-3 inline-flex w-full items-center justify-center rounded-2xl bg-emerald-600 px-4 py-3 text-xs font-black text-white transition hover:bg-emerald-500">
                                                        Simpan Resolved
                                                    </button>

                                                </form>

                                            </details>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            </div>

        </div>

    </section>

@endif
