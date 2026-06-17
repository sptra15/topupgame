@extends('layouts.superadmin')

@section('content')

@php
    $summary = $summary ?? [
        'overall_status' => 'healthy',
        'overall_label' => 'System Healthy',
        'score' => 100,
        'healthy' => 0,
        'warning' => 0,
        'danger' => 0,
        'total' => 0,
        'checked_at' => now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i:s').' WIB',
    ];

    $checks = $checks ?? [];
    $serverInfo = $serverInfo ?? [];

    $statusClass = function (?string $status): string {
        return match ($status) {
            'healthy' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'warning' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'danger' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $statusDotClass = function (?string $status): string {
        return match ($status) {
            'healthy' => 'bg-emerald-400 shadow-emerald-400/40',
            'warning' => 'bg-amber-400 shadow-amber-400/40',
            'danger' => 'bg-rose-400 shadow-rose-400/40',
            default => 'bg-slate-400 shadow-slate-400/40',
        };
    };

    $statusIcon = function (?string $status): string {
        return match ($status) {
            'healthy' => '✅',
            'warning' => '⚠️',
            'danger' => '🚨',
            default => '•',
        };
    };

    $scoreBarClass = function (int $score): string {
        return match (true) {
            $score >= 80 => 'bg-emerald-400',
            $score >= 50 => 'bg-amber-400',
            default => 'bg-rose-400',
        };
    };

    $scoreCardClass = function (?string $status): string {
        return match ($status) {
            'healthy' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-100',
            'warning' => 'border-amber-400/20 bg-amber-500/10 text-amber-100',
            'danger' => 'border-rose-400/20 bg-rose-500/10 text-rose-100',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-100',
        };
    };
@endphp

<div
    x-data="systemHealthPage()"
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

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-black uppercase tracking-[0.22em] {{ $statusClass($summary['overall_status'] ?? 'healthy') }}">
                        <span class="h-2 w-2 rounded-full shadow-lg {{ $statusDotClass($summary['overall_status'] ?? 'healthy') }}"></span>
                        {{ $summary['overall_label'] ?? 'System Healthy' }}
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        System Health
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau kondisi teknis aplikasi seperti database, queue, cache, storage, log Laravel,
                        environment, security config, dan informasi server.
                    </p>

                    <p class="mt-3 text-xs font-bold text-slate-500">
                        Last checked:
                        {{ $summary['checked_at'] ?? '-' }}
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.dashboard') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/[0.08]">
                        ← Dashboard
                    </a>

                    <a
                        href="{{ route('superadmin.system-health.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Refresh Check
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        SUMMARY
    ========================================================== --}}
    <section class="grid gap-4 xl:grid-cols-3">

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 xl:col-span-1">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Health Score
                    </p>

                    <p class="mt-4 text-5xl font-black text-white">
                        {{ $summary['score'] ?? 0 }}%
                    </p>

                    <p class="mt-2 text-sm text-slate-400">
                        Berdasarkan {{ $summary['total'] ?? 0 }} komponen utama.
                    </p>
                </div>

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-3xl border text-3xl {{ $scoreCardClass($summary['overall_status'] ?? 'healthy') }}">
                    {{ $statusIcon($summary['overall_status'] ?? 'healthy') }}
                </div>

            </div>

            <div class="mt-6 h-3 overflow-hidden rounded-full bg-white/10">
                <div
                    class="h-full rounded-full {{ $scoreBarClass((int) ($summary['score'] ?? 0)) }}"
                    style="width: {{ (int) ($summary['score'] ?? 0) }}%">
                </div>
            </div>

            <p class="mt-4 text-xs leading-6 text-slate-500">
                Score tinggi berarti sebagian besar komponen sistem berada dalam kondisi aman dan siap digunakan.
            </p>

        </article>

        <article class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 xl:col-span-2">

            <h2 class="text-xl font-black text-white">
                System Summary
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Ringkasan jumlah komponen berdasarkan status.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">

                <div class="rounded-3xl border border-emerald-400/20 bg-emerald-500/10 p-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-emerald-300">
                                Healthy
                            </p>

                            <p class="mt-3 text-3xl font-black text-white">
                                {{ number_format((int) ($summary['healthy'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="text-3xl">
                            ✅
                        </div>

                    </div>

                </div>

                <div class="rounded-3xl border border-amber-400/20 bg-amber-500/10 p-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-amber-300">
                                Warning
                            </p>

                            <p class="mt-3 text-3xl font-black text-white">
                                {{ number_format((int) ($summary['warning'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="text-3xl">
                            ⚠️
                        </div>

                    </div>

                </div>

                <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 p-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-rose-300">
                                Danger
                            </p>

                            <p class="mt-3 text-3xl font-black text-white">
                                {{ number_format((int) ($summary['danger'] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="text-3xl">
                            🚨
                        </div>

                    </div>

                </div>

            </div>

        </article>

    </section>

    {{-- =========================================================
        HEALTH CHECK CARDS
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-2">

        @foreach ($checks as $check)

            @php
                $checkStatus = $check['status'] ?? 'healthy';
                $checkMeta = $check['meta'] ?? [];
                $checkDetails = $check['details'] ?? [];
            @endphp

            <article class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

                <div class="border-b border-white/10 p-5 sm:p-6">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-white/[0.04] text-3xl">
                                {{ $check['icon'] ?? '•' }}
                            </div>

                            <div class="min-w-0">

                                <h2 class="text-xl font-black text-white">
                                    {{ $check['title'] ?? '-' }}
                                </h2>

                                <p class="mt-1 text-sm leading-6 text-slate-400">
                                    {{ $check['description'] ?? '-' }}
                                </p>

                            </div>

                        </div>

                        <span class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass($checkStatus) }}">
                            <span class="h-2 w-2 rounded-full shadow-lg {{ $statusDotClass($checkStatus) }}"></span>
                            {{ $check['label'] ?? \Illuminate\Support\Str::headline($checkStatus) }}
                        </span>

                    </div>

                </div>

                <div class="space-y-5 p-5 sm:p-6">

                    @if (! empty($checkMeta))

                        <div>

                            <h3 class="text-sm font-black uppercase tracking-[0.18em] text-slate-500">
                                Meta Information
                            </h3>

                            <div class="mt-4 grid gap-3">

                                @foreach ($checkMeta as $metaLabel => $metaValue)

                                    <div class="flex flex-col gap-1 rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">

                                        <span class="text-sm font-bold text-slate-400">
                                            {{ $metaLabel }}
                                        </span>

                                        <span class="break-all text-sm font-black text-slate-100 sm:text-right">
                                            {{ $metaValue }}
                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @endif

                    @if (! empty($checkDetails))

                        <div>

                            <button
                                type="button"
                                @click="toggleDetails('{{ $check['key'] ?? md5(json_encode($check)) }}')"
                                class="flex w-full items-center justify-between gap-4 rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-3 text-left transition hover:bg-white/[0.08]">

                                <span class="text-sm font-black text-white">
                                    Detail Checks
                                </span>

                                <span
                                    class="text-xs text-slate-500 transition"
                                    :class="isOpen('{{ $check['key'] ?? md5(json_encode($check)) }}') ? 'rotate-180' : ''">
                                    ▼
                                </span>

                            </button>

                            <div
                                x-cloak
                                x-show="isOpen('{{ $check['key'] ?? md5(json_encode($check)) }}')"
                                x-transition
                                class="mt-4 overflow-hidden rounded-3xl border border-white/10">

                                <div class="overflow-x-auto">

                                    <table class="min-w-full divide-y divide-white/10">

                                        <thead class="bg-slate-950/60">

                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                                    Check
                                                </th>

                                                <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                                    Value
                                                </th>

                                                <th class="px-4 py-3 text-right text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                                    Status
                                                </th>
                                            </tr>

                                        </thead>

                                        <tbody class="divide-y divide-white/10 bg-slate-950/30">

                                            @foreach ($checkDetails as $detail)

                                                @php
                                                    $detailStatus = $detail['status'] ?? 'healthy';
                                                @endphp

                                                <tr>

                                                    <td class="px-4 py-4 align-top">

                                                        <p class="font-bold text-slate-200">
                                                            {{ $detail['label'] ?? '-' }}
                                                        </p>

                                                        @if (! empty($detail['path']))

                                                            <p class="mt-1 break-all text-xs text-slate-500">
                                                                {{ $detail['path'] }}
                                                            </p>

                                                        @endif

                                                    </td>

                                                    <td class="px-4 py-4 align-top">

                                                        <p class="break-all text-sm text-slate-400">
                                                            {{ $detail['value'] ?? '-' }}
                                                        </p>

                                                    </td>

                                                    <td class="px-4 py-4 align-top text-right">

                                                        <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass($detailStatus) }}">
                                                            {{ $statusIcon($detailStatus) }}
                                                            {{ \Illuminate\Support\Str::headline($detailStatus) }}
                                                        </span>

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        SERVER INFORMATION
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="border-b border-white/10 p-5 sm:p-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h2 class="text-xl font-black text-white">
                        Server Information
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Informasi dasar server, PHP, Laravel, dan konfigurasi runtime.
                    </p>

                </div>

                <span class="rounded-full border border-sky-400/20 bg-sky-500/10 px-4 py-2 text-xs font-black text-sky-200">
                    Runtime Info
                </span>

            </div>

        </div>

        <div class="p-5 sm:p-6">

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

                @foreach ($serverInfo as $label => $value)

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            {{ $label }}
                        </p>

                        <p class="mt-3 break-all text-sm font-black leading-6 text-white">
                            {{ $value }}
                        </p>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

    {{-- =========================================================
        RECOMMENDATIONS
    ========================================================== --}}
    <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex items-start gap-4">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-violet-400/20 bg-violet-500/10 text-3xl">
                💡
            </div>

            <div>

                <h2 class="text-xl font-black text-white">
                    Rekomendasi Pemeriksaan
                </h2>

                <div class="mt-4 grid gap-3 text-sm leading-6 text-slate-300 lg:grid-cols-2">

                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        Pastikan command scheduler aktif di server production:
                        <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                            * * * * * php /path-project/artisan schedule:run
                        </code>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        Pastikan queue worker berjalan untuk transaksi, webhook, dan job otomatis:
                        <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                            php artisan queue:work
                        </code>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        Jika public storage link warning, jalankan:
                        <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                            php artisan storage:link
                        </code>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        Jika log Laravel terlalu besar, backup lalu bersihkan file:
                        <code class="mt-2 block rounded-xl bg-black/40 px-3 py-2 text-xs text-violet-200">
                            storage/logs/laravel.log
                        </code>
                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@push('scripts')
<script>
    function systemHealthPage()
    {
        return {
            openedDetails: {},

            toggleDetails(key)
            {
                this.openedDetails[key] =
                    ! this.openedDetails[key];
            },

            isOpen(key)
            {
                return Boolean(
                    this.openedDetails[key]
                );
            },
        };
    }
</script>
@endpush

@endsection