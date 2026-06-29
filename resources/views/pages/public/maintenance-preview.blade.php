@extends('layouts.public')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | MAINTENANCE PREVIEW SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    */

    $siteSettings =
        $siteSettings
        ??
        [];

    $brandSettings =
        $brandSettings
        ??
        [];

    $contactSettings =
        $contactSettings
        ??
        [];

    $maintenanceSettings =
        $maintenanceSettings
        ??
        [];

    $siteName =
        trim(
            (string) (
                $siteSettings['site_name']
                ??
                config(
                    'app.name',
                    'IBAYSTORE'
                )
            )
        );

    $siteTagline =
        trim(
            (string) (
                $siteSettings['site_tagline']
                ??
                'Top Up Game Online Cepat, Aman, dan Terpercaya'
            )
        );

    $brandLogoText =
        trim(
            (string) (
                $brandSettings['logo_text']
                ??
                $siteName
            )
        );

    $maintenancePreviewEnabled =
        (bool) (
            $maintenanceSettings['preview_enabled']
            ??
            false
        );

    $maintenanceTitle =
        trim(
            (string) (
                $maintenanceSettings['title']
                ??
                'Website Sedang Maintenance'
            )
        );

    $maintenanceMessage =
        trim(
            (string) (
                $maintenanceSettings['message']
                ??
                'Kami sedang melakukan peningkatan sistem agar layanan top up lebih cepat, stabil, dan aman.'
            )
        );

    $maintenanceEstimatedFinish =
        trim(
            (string) (
                $maintenanceSettings['estimated_finish']
                ??
                ''
            )
        );

    $maintenanceContactText =
        trim(
            (string) (
                $maintenanceSettings['contact_text']
                ??
                'Butuh bantuan? Hubungi customer service kami.'
            )
        );

    $supportWhatsapp =
        trim(
            (string) (
                $contactSettings['whatsapp']
                ??
                ''
            )
        );

    $supportWhatsappUrl =
        trim(
            (string) (
                $contactSettings['whatsapp_url']
                ??
                '#'
            )
        );

    $supportEmail =
        trim(
            (string) (
                $contactSettings['email']
                ??
                ''
            )
        );

    $supportOperatingHours =
        trim(
            (string) (
                $contactSettings['operating_hours']
                ??
                ''
            )
        );

    $countdownTargetIso =
        null;

    $estimatedFinishLabel =
        '';

    if ($maintenanceEstimatedFinish !== '') {
        try {
            $estimatedFinish =
                \Carbon\Carbon::parse(
                    $maintenanceEstimatedFinish,
                    'Asia/Jakarta'
                );

            $countdownTargetIso =
                $estimatedFinish
                    ->copy()
                    ->toIso8601String();

            $estimatedFinishLabel =
                $estimatedFinish
                    ->copy()
                    ->timezone(
                        'Asia/Jakarta'
                    )
                    ->translatedFormat(
                        'd F Y, H:i'
                    )
                .' WIB';
        } catch (\Throwable $exception) {
            $countdownTargetIso =
                null;

            $estimatedFinishLabel =
                $maintenanceEstimatedFinish;
        }
    }

    $homeUrl =
        Route::has('home')
            ? route('home')
            : url('/');

    $gamesUrl =
        Route::has('games.index')
            ? route('games.index')
            : url('/games');

    $transactionCheckUrl =
        Route::has('transaction.check')
            ? route('transaction.check')
            : url('/cek-transaksi');

    $statusCards = [
        [
            'icon' =>
                '🛡️',

            'label' =>
                'Keamanan',

            'value' =>
                'Ditingkatkan',

            'description' =>
                'Sistem dicek agar transaksi tetap aman.',
        ],
        [
            'icon' =>
                '⚡',

            'label' =>
                'Performa',

            'value' =>
                'Dioptimalkan',

            'description' =>
                'Website disiapkan agar lebih cepat.',
        ],
        [
            'icon' =>
                '🎮',

            'label' =>
                'Layanan',

            'value' =>
                'Segera Aktif',

            'description' =>
                'Top up akan tersedia kembali setelah proses selesai.',
        ],
    ];
@endphp

<section class="relative min-h-[calc(100vh-5rem)] overflow-hidden py-14 sm:py-20">

    {{-- Background Decoration --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div class="absolute -left-32 top-16 h-80 w-80 rounded-full bg-violet-600/20 blur-3xl"></div>
        <div class="absolute -right-32 bottom-16 h-80 w-80 rounded-full bg-cyan-500/20 blur-3xl"></div>
        <div class="absolute left-1/2 top-1/2 h-96 w-96 -translate-x-1/2 -translate-y-1/2 rounded-full bg-amber-500/10 blur-3xl"></div>

        <div class="absolute inset-0 bg-linear-to-br from-slate-950 via-slate-950 to-violet-950/40"></div>

    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- =====================================================
            HERO CARD
        ====================================================== --}}
        <div class="mx-auto max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900/80 shadow-2xl shadow-black/30 backdrop-blur-xl">

            <div class="relative overflow-hidden p-6 sm:p-10 lg:p-14">

                <div class="absolute inset-0 bg-linear-to-br from-amber-500/10 via-violet-500/10 to-cyan-500/10"></div>
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-amber-500/20 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-violet-600/20 blur-3xl"></div>

                <div class="relative z-10 text-center">

                    <div class="mx-auto mb-7 flex h-24 w-24 items-center justify-center rounded-4xl border border-amber-400/20 bg-amber-500/10 text-5xl shadow-2xl shadow-amber-950/30 sm:h-28 sm:w-28 sm:text-6xl">

                        🛠️

                    </div>

                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border px-5 py-3 text-xs font-black uppercase tracking-[0.2em]
                        {{ $maintenancePreviewEnabled ? 'border-amber-400/20 bg-amber-500/10 text-amber-200' : 'border-slate-400/20 bg-slate-500/10 text-slate-300' }}">

                        <span class="h-2 w-2 rounded-full {{ $maintenancePreviewEnabled ? 'bg-amber-400 shadow-lg shadow-amber-400/50' : 'bg-slate-400' }}"></span>

                        {{ $maintenancePreviewEnabled ? 'Maintenance Preview Active' : 'Maintenance Preview Disabled' }}

                    </div>

                    <h1 class="mx-auto max-w-4xl text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-7xl">

                        {{ $maintenanceTitle }}

                    </h1>

                    @if ($maintenanceMessage !== '')

                        <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-slate-300 sm:text-lg">

                            {{ $maintenanceMessage }}

                        </p>

                    @endif

                    @if ($siteTagline !== '')

                        <p class="mx-auto mt-5 max-w-2xl text-sm font-semibold text-slate-500">

                            {{ $brandLogoText }} — {{ $siteTagline }}

                        </p>

                    @endif

                    {{-- Countdown --}}
                    @if ($countdownTargetIso)

                        <div
                            x-data="maintenanceCountdown(@js($countdownTargetIso))"
                            x-init="start()"
                            class="mx-auto mt-10 max-w-3xl">

                            <p class="mb-4 text-xs font-black uppercase tracking-[0.2em] text-slate-500">
                                Estimasi selesai:
                                <span class="text-amber-200">
                                    {{ $estimatedFinishLabel }}
                                </span>
                            </p>

                            <div class="grid grid-cols-4 gap-3 sm:gap-4">

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">
                                    <p class="text-2xl font-black text-white sm:text-4xl" x-text="days"></p>
                                    <p class="mt-2 text-xs font-bold uppercase tracking-widest text-slate-500">
                                        Hari
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">
                                    <p class="text-2xl font-black text-white sm:text-4xl" x-text="hours"></p>
                                    <p class="mt-2 text-xs font-bold uppercase tracking-widest text-slate-500">
                                        Jam
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">
                                    <p class="text-2xl font-black text-white sm:text-4xl" x-text="minutes"></p>
                                    <p class="mt-2 text-xs font-bold uppercase tracking-widest text-slate-500">
                                        Menit
                                    </p>
                                </div>

                                <div class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">
                                    <p class="text-2xl font-black text-white sm:text-4xl" x-text="seconds"></p>
                                    <p class="mt-2 text-xs font-bold uppercase tracking-widest text-slate-500">
                                        Detik
                                    </p>
                                </div>

                            </div>

                        </div>

                    @elseif ($estimatedFinishLabel !== '')

                        <div class="mx-auto mt-10 max-w-2xl rounded-3xl border border-amber-400/20 bg-amber-500/10 p-5 text-center">

                            <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-200">
                                Estimasi selesai
                            </p>

                            <p class="mt-2 text-lg font-black text-white">
                                {{ $estimatedFinishLabel }}
                            </p>

                        </div>

                    @endif

                    {{-- Actions --}}
                    <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">

                        <a
                            href="{{ $homeUrl }}"
                            class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-7 py-4 text-sm font-black text-white shadow-xl shadow-violet-950/30 transition hover:bg-violet-700">

                            Refresh Website

                        </a>

                        <a
                            href="{{ $transactionCheckUrl }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-7 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">

                            Cek Transaksi

                        </a>

                        <a
                            href="{{ $gamesUrl }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-7 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">

                            Lihat Game

                        </a>

                    </div>

                </div>

            </div>

        </div>

        {{-- =====================================================
            STATUS CARDS
        ====================================================== --}}
        <div class="mt-8 grid gap-4 md:grid-cols-3">

            @foreach ($statusCards as $card)

                <article class="rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                    <div class="flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-white/5 text-2xl">

                            {{ $card['icon'] }}

                        </div>

                        <div>

                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">

                                {{ $card['label'] }}

                            </p>

                            <h3 class="mt-2 text-lg font-black text-white">

                                {{ $card['value'] }}

                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-400">

                                {{ $card['description'] }}

                            </p>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        {{-- =====================================================
            SUPPORT CARD
        ====================================================== --}}
        <div class="mx-auto mt-8 max-w-5xl rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-cyan-400/20 bg-cyan-500/10 text-2xl">

                        💬

                    </div>

                    <div>

                        <h2 class="text-xl font-black text-white">

                            Butuh Bantuan?

                        </h2>

                        <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-400">

                            {{ $maintenanceContactText }}

                        </p>

                        @if ($supportOperatingHours !== '')

                            <p class="mt-2 text-xs font-bold text-slate-500">

                                Jam operasional:
                                {{ $supportOperatingHours }}

                            </p>

                        @endif

                    </div>

                </div>

                <div class="flex flex-col gap-3 sm:flex-row">

                    @if ($supportWhatsapp !== '')

                        <a
                            href="{{ $supportWhatsappUrl ?: '#' }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white transition hover:bg-emerald-700">

                            WhatsApp Support

                        </a>

                    @endif

                    @if ($supportEmail !== '')

                        <a
                            href="mailto:{{ $supportEmail }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">

                            Email Support

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection

@push('scripts')
<script>
    function maintenanceCountdown(targetIso)
    {
        return {
            target:
                new Date(targetIso).getTime(),

            days:
                '00',

            hours:
                '00',

            minutes:
                '00',

            seconds:
                '00',

            timer:
                null,

            start()
            {
                this.update();

                this.timer =
                    setInterval(
                        () => this.update(),
                        1000
                    );
            },

            update()
            {
                const now =
                    new Date().getTime();

                let distance =
                    this.target - now;

                if (distance <= 0)
                {
                    distance =
                        0;

                    if (this.timer)
                    {
                        clearInterval(
                            this.timer
                        );
                    }
                }

                const day =
                    1000 * 60 * 60 * 24;

                const hour =
                    1000 * 60 * 60;

                const minute =
                    1000 * 60;

                this.days =
                    String(
                        Math.floor(
                            distance / day
                        )
                    )
                        .padStart(
                            2,
                            '0'
                        );

                this.hours =
                    String(
                        Math.floor(
                            (
                                distance % day
                            )
                            /
                            hour
                        )
                    )
                        .padStart(
                            2,
                            '0'
                        );

                this.minutes =
                    String(
                        Math.floor(
                            (
                                distance % hour
                            )
                            /
                            minute
                        )
                    )
                        .padStart(
                            2,
                            '0'
                        );

                this.seconds =
                    String(
                        Math.floor(
                            (
                                distance % minute
                            )
                            /
                            1000
                        )
                    )
                        .padStart(
                            2,
                            '0'
                        );
            },
        };
    }
</script>
@endpush