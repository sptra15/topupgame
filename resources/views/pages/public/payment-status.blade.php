@extends('layouts.public')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | PAGE DATA
    |--------------------------------------------------------------------------
    */

    $status =
        strtolower(
            trim(
                (string) (
                    $invoice[
                        'status'
                    ]
                    ??
                    'pending'
                )
            )
        );

    $canResumePayment =
        (bool) (
            $resumePayment[
                'can_resume'
            ]
            ??
            false
        );

    $paymentUrl =
        trim(
            (string) (
                $resumePayment[
                    'payment_url'
                ]
                ??
                ''
            )
        );

    $snapToken =
        trim(
            (string) (
                $resumePayment[
                    'snap_token'
                ]
                ??
                ''
            )
        );

    $remainingSeconds =
        (int) (
            $remainingSeconds
            ??
            0
        );

    $isPending =
        $status
        ===
        'pending';

    $isExpiredByTime =
        $isPending
        &&
        $remainingSeconds
        <=
        0;

    $canActuallyResumePayment =
        $canResumePayment
        &&
        ! $isExpiredByTime;

    $gamesUrl =
        Route::has('games.index')
            ? route('games.index')
            : url('/games');

    $transactionCheckUrl =
        Route::has('transaction.check')
            ? route('transaction.check')
            : url('/cek-transaksi');

    $homeUrl =
        Route::has('home')
            ? route('home')
            : url('/');

    $refreshUrl =
        $refreshUrl
        ??
        url()->current();

    $contactSettings =
        $contactSettings
        ??
        [];

    $supportWhatsapp =
        trim(
            (string) (
                $contactSettings[
                    'whatsapp'
                ]
                ??
                ''
            )
        );

    $supportWhatsappUrl =
        trim(
            (string) (
                $contactSettings[
                    'whatsapp_url'
                ]
                ??
                '#'
            )
        );

    $supportEmail =
        trim(
            (string) (
                $contactSettings[
                    'email'
                ]
                ??
                ''
            )
        );

    /*
    |--------------------------------------------------------------------------
    | FORMAT HELPERS
    |--------------------------------------------------------------------------
    */

    $formatRupiah =
        static fn (
            mixed $amount
        ): string =>
            'Rp '
            .number_format(
                (float) $amount,
                0,
                ',',
                '.'
            );

    $playerAccount =
        trim(
            (string) (
                $invoice[
                    'player_id'
                ]
                ??
                ''
            )
        );

    $serverId =
        trim(
            (string) (
                $invoice[
                    'server_id'
                ]
                ??
                ''
            )
        );

    if (
        $serverId
        !==
        ''
    ) {
        $playerAccount .=
            ' ('
            .$serverId
            .')';
    }

    $shouldAutoRefresh =
        in_array(
            $status,
            [
                'pending',
                'paid',
                'processing',
            ],
            true
        );

    /*
    |--------------------------------------------------------------------------
    | PRIMARY ACTION
    |--------------------------------------------------------------------------
    */

    if (
        $status
        ===
        'pending'
        &&
        $canActuallyResumePayment
    ) {
        $primaryAction = [
            'type' =>
                'resume-payment',

            'label' =>
                'Bayar Sekarang',

            'class' =>
                'bg-violet-600 hover:bg-violet-700',

            'icon' =>
                '💳',
        ];
    } elseif (
        $status
        ===
        'pending'
    ) {
        $primaryAction = [
            'type' =>
                'refresh',

            'label' =>
                'Refresh Status',

            'class' =>
                'bg-amber-600 hover:bg-amber-700',

            'icon' =>
                '🔄',
        ];
    } elseif (
        in_array(
            $status,
            [
                'paid',
                'processing',
            ],
            true
        )
    ) {
        $primaryAction = [
            'type' =>
                'refresh',

            'label' =>
                'Refresh Status',

            'class' =>
                'bg-blue-600 hover:bg-blue-700',

            'icon' =>
                '🔄',
        ];
    } elseif (
        $status
        ===
        'success'
    ) {
        $primaryAction = [
            'type' =>
                'topup-again',

            'label' =>
                'Top Up Lagi',

            'class' =>
                'bg-emerald-600 hover:bg-emerald-700',

            'icon' =>
                '🎮',
        ];
    } else {
        $primaryAction = [
            'type' =>
                'topup-again',

            'label' =>
                'Buat Transaksi Baru',

            'class' =>
                'bg-violet-600 hover:bg-violet-700',

            'icon' =>
                '🛒',
        ];
    }

    $statusPresentation =
        $statusPresentation
        ??
        [
            'icon' =>
                '⏳',

            'badge' =>
                ucfirst(
                    $status
                ),

            'title' =>
                'Status Transaksi',

            'description' =>
                'Pantau status transaksi kamu melalui halaman ini.',

            'badge_class' =>
                'border-violet-500/20 bg-violet-500/10 text-violet-300',

            'icon_class' =>
                'bg-violet-500/20',
        ];
@endphp

<script
    id="paymentStatusFrontendData"
    type="application/json">
    @json(
        [
            'status' =>
                $status,

            'remainingSeconds' =>
                $remainingSeconds,

            'refreshUrl' =>
                $refreshUrl,

            'gamesUrl' =>
                $gamesUrl,

            'shouldAutoRefresh' =>
                $shouldAutoRefresh,

            'resumePayment' => [
                'canResume' =>
                    $canActuallyResumePayment,

                'snapToken' =>
                    $snapToken !== ''
                        ? $snapToken
                        : null,

                'paymentUrl' =>
                    $paymentUrl !== ''
                        ? $paymentUrl
                        : null,
            ],
        ],
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<section class="relative overflow-hidden py-10 sm:py-14 lg:py-20">

    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div class="absolute -left-32 top-24 h-80 w-80 rounded-full bg-violet-600/20 blur-3xl"></div>
        <div class="absolute -right-32 bottom-20 h-80 w-80 rounded-full bg-cyan-500/20 blur-3xl"></div>
        <div class="absolute inset-0 bg-linear-to-br from-slate-950 via-slate-950 to-violet-950/25"></div>

    </div>

    <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- =====================================================
            HEADER
        ====================================================== --}}
        <section class="relative mb-6 overflow-hidden rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/20 backdrop-blur-xl sm:mb-8 sm:p-10 lg:p-14">

            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-violet-600/20 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">

                <div class="max-w-4xl">

                    <span class="inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-widest text-violet-300 sm:px-5 sm:py-3">
                        Transaction Status
                    </span>

                    <h1 class="mt-5 text-3xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">
                        Status Pembayaran
                    </h1>

                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-400 sm:text-base">
                        Pantau pembayaran dan proses pengiriman top up melalui invoice berikut.
                    </p>

                </div>

                <div class="flex flex-col gap-3 sm:flex-row">

                    <a
                        href="{{ $transactionCheckUrl }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                        Cek Transaksi
                    </a>

                    <a
                        href="{{ $gamesUrl }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white transition hover:bg-violet-700">
                        Top Up Lagi
                    </a>

                </div>

            </div>

        </section>

        {{-- =====================================================
            STATUS LAYOUT
        ====================================================== --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_390px] xl:gap-8">

            {{-- =================================================
                MAIN CONTENT
            ================================================== --}}
            <div class="min-w-0 space-y-6">

                {{-- =============================================
                    STATUS HERO
                ============================================== --}}
                <article class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/80 shadow-2xl shadow-black/10 backdrop-blur-xl">

                    <div class="border-b border-white/10 p-6 sm:p-8">

                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                            <div class="flex gap-5">

                                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl {{ $statusPresentation['icon_class'] }} text-4xl">
                                    {{ $statusPresentation['icon'] }}
                                </div>

                                <div>

                                    <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black uppercase tracking-widest {{ $statusPresentation['badge_class'] }}">
                                        {{ $statusPresentation['badge'] }}
                                    </span>

                                    <h2 class="mt-4 text-2xl font-black text-white sm:text-3xl">
                                        {{ $statusPresentation['title'] }}
                                    </h2>

                                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-400">
                                        {{ $statusPresentation['description'] }}
                                    </p>

                                </div>

                            </div>

                            <div class="shrink-0">

                                @if ($primaryAction['type'] === 'resume-payment')

                                    <button
                                        type="button"
                                        id="resumePaymentButton"
                                        class="inline-flex w-full items-center justify-center rounded-2xl px-6 py-4 text-sm font-black text-white shadow-xl shadow-black/20 transition sm:w-auto {{ $primaryAction['class'] }}">

                                        <span class="mr-2">
                                            {{ $primaryAction['icon'] }}
                                        </span>

                                        {{ $primaryAction['label'] }}

                                    </button>

                                @elseif ($primaryAction['type'] === 'refresh')

                                    <a
                                        href="{{ $refreshUrl }}"
                                        class="inline-flex w-full items-center justify-center rounded-2xl px-6 py-4 text-sm font-black text-white shadow-xl shadow-black/20 transition sm:w-auto {{ $primaryAction['class'] }}">

                                        <span class="mr-2">
                                            {{ $primaryAction['icon'] }}
                                        </span>

                                        {{ $primaryAction['label'] }}

                                    </a>

                                @else

                                    <a
                                        href="{{ $gamesUrl }}"
                                        class="inline-flex w-full items-center justify-center rounded-2xl px-6 py-4 text-sm font-black text-white shadow-xl shadow-black/20 transition sm:w-auto {{ $primaryAction['class'] }}">

                                        <span class="mr-2">
                                            {{ $primaryAction['icon'] }}
                                        </span>

                                        {{ $primaryAction['label'] }}

                                    </a>

                                @endif

                            </div>

                        </div>

                    </div>

                    <div class="grid gap-4 p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-4">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs font-bold text-slate-500">
                                Invoice
                            </p>

                            <h3 class="mt-2 break-all font-mono text-sm font-black text-white">
                                {{ $invoice['invoice_code'] }}
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs font-bold text-slate-500">
                                Game
                            </p>

                            <h3 class="mt-2 text-sm font-black text-white">
                                {{ $invoice['game_name'] }}
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs font-bold text-slate-500">
                                Produk
                            </p>

                            <h3 class="mt-2 text-sm font-black text-white">
                                {{ $invoice['product_name'] }}
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs font-bold text-slate-500">
                                Total Bayar
                            </p>

                            <h3 class="mt-2 text-sm font-black text-violet-300">
                                {{ $formatRupiah($invoice['total_price'] ?? 0) }}
                            </h3>

                        </article>

                    </div>

                </article>

                {{-- =============================================
                    COUNTDOWN / EXPIRED BOX
                ============================================== --}}
                @if ($status === 'pending')

                    <article
                        id="countdownCard"
                        class="rounded-4xl border {{ $isExpiredByTime ? 'border-rose-400/20 bg-rose-500/10' : 'border-amber-400/20 bg-amber-500/10' }} p-6 shadow-2xl shadow-black/10 sm:p-8">

                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                            <div class="flex gap-4">

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border {{ $isExpiredByTime ? 'border-rose-400/20 bg-rose-500/10 text-rose-200' : 'border-amber-400/20 bg-amber-500/10 text-amber-200' }} text-2xl">
                                    ⏱️
                                </div>

                                <div>

                                    <h2
                                        id="countdownTitle"
                                        class="text-xl font-black {{ $isExpiredByTime ? 'text-rose-200' : 'text-amber-200' }}">

                                        {{ $isExpiredByTime ? 'Invoice Sudah Melewati Batas Waktu' : 'Selesaikan Pembayaran Sebelum Expired' }}

                                    </h2>

                                    <p
                                        id="countdownDescription"
                                        class="mt-2 max-w-3xl text-sm leading-7 {{ $isExpiredByTime ? 'text-rose-100/70' : 'text-amber-100/70' }}">

                                        {{ $isExpiredByTime ? 'Silakan refresh status atau buat transaksi baru jika invoice sudah tidak bisa dibayar.' : 'Invoice akan otomatis kedaluwarsa jika pembayaran tidak diselesaikan sebelum waktu habis.' }}

                                    </p>

                                </div>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-slate-950/50 px-6 py-5 text-center">

                                <p class="text-xs font-black uppercase tracking-widest text-slate-500">
                                    Sisa Waktu
                                </p>

                                <p
                                    id="paymentCountdown"
                                    class="mt-2 font-mono text-3xl font-black {{ $isExpiredByTime ? 'text-rose-300' : 'text-white' }}"
                                    data-countdown>
                                    00 : 00 : 00
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    Expired:
                                    {{ $invoice['expires_at_label'] ?? '-' }}
                                </p>

                            </div>

                        </div>

                    </article>

                @endif

                {{-- =============================================
                    INVOICE DETAIL
                ============================================== --}}
                <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

                        <div>

                            <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                                Invoice Detail
                            </p>

                            <h2 class="mt-2 text-2xl font-black text-white">
                                Detail Transaksi
                            </h2>

                        </div>

                        @include(
                            'components.badges.status-badge',
                            [
                                'status' =>
                                    $invoice[
                                        'status'
                                    ]
                                    ??
                                    $status,
                            ]
                        )

                    </div>

                    <div class="mt-7 grid gap-4 md:grid-cols-2">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-slate-500">
                                Akun Game
                            </p>

                            <h3 class="mt-2 break-words text-sm font-black text-white">
                                {{ $playerAccount !== '' ? $playerAccount : '-' }}
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-slate-500">
                                Email Invoice
                            </p>

                            <h3 class="mt-2 break-words text-sm font-black text-white">
                                {{ $invoice['customer_email'] ?? '-' }}
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-slate-500">
                                Metode Pembayaran
                            </p>

                            <h3 class="mt-2 break-words text-sm font-black text-white">
                                {{ $invoice['payment_method_label'] }}
                            </h3>

                            @if (filled($invoice['payment_provider'] ?? null))

                                <p class="mt-2 text-xs uppercase tracking-wider text-slate-600">
                                    Provider:
                                    {{ $invoice['payment_provider'] }}
                                </p>

                            @endif

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-slate-500">
                                Tanggal Transaksi
                            </p>

                            <h3 class="mt-2 text-sm font-black text-white">
                                {{ $invoice['created_at_label'] ?? '-' }}
                            </h3>

                        </article>

                        @if (filled($invoice['paid_at_label'] ?? null))

                            <article class="rounded-3xl border border-emerald-500/20 bg-emerald-500/10 p-5">

                                <p class="text-xs text-emerald-200/70">
                                    Pembayaran Diterima
                                </p>

                                <h3 class="mt-2 text-sm font-black text-emerald-200">
                                    {{ $invoice['paid_at_label'] }}
                                </h3>

                            </article>

                        @endif

                        @if (filled($invoice['provider_transaction_id'] ?? null))

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    ID Transaksi Provider
                                </p>

                                <h3 class="mt-2 break-all font-mono text-xs font-black text-white">
                                    {{ $invoice['provider_transaction_id'] }}
                                </h3>

                            </article>

                        @endif

                    </div>

                </article>

                {{-- =============================================
                    TIMELINE
                ============================================== --}}
                <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

                    <div>

                        <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                            Transaction History
                        </p>

                        <h2 class="mt-2 text-2xl font-black text-white">
                            Timeline Transaksi
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-slate-400">
                            Timeline diperbarui otomatis berdasarkan aktivitas sistem.
                        </p>

                    </div>

                    <div class="mt-7 space-y-0">

                        @forelse ($timeline as $timelineItem)

                            <div class="relative flex gap-4 sm:gap-5">

                                @if (! $loop->last)

                                    <div class="absolute left-6 top-12 h-full w-px bg-violet-500/40"></div>

                                @endif

                                <div class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-violet-500/30 bg-violet-500/15 text-lg">
                                    {{ $loop->first ? '⚡' : '🧾' }}
                                </div>

                                <div class="min-w-0 pb-8">

                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">

                                        <h3 class="break-words text-sm font-black text-white">
                                            {{ $timelineItem['message'] }}
                                        </h3>

                                        @if (filled($timelineItem['to_status'] ?? null))

                                            @include(
                                                'components.badges.status-badge',
                                                [
                                                    'status' =>
                                                        $timelineItem[
                                                            'to_status'
                                                        ],
                                                ]
                                            )

                                        @endif

                                    </div>

                                    <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                        Event:
                                        <span class="font-mono text-slate-400">
                                            {{ $timelineItem['event'] }}
                                        </span>
                                    </p>

                                    <p class="mt-1 text-xs text-slate-600">
                                        {{ $timelineItem['created_at_label'] ?? '-' }}
                                    </p>

                                </div>

                            </div>

                        @empty

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-sm font-black text-slate-300">
                                    Belum Ada Timeline
                                </p>

                                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                    Aktivitas transaksi akan muncul setelah sistem mencatat perubahan status.
                                </p>

                            </article>

                        @endforelse

                    </div>

                </article>

            </div>

            {{-- =================================================
                SIDEBAR
            ================================================== --}}
            <aside class="h-fit space-y-6 xl:sticky xl:top-24">

                {{-- =============================================
                    PAYMENT SUMMARY
                ============================================== --}}
                <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Payment Summary
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Ringkasan Pembayaran
                    </h2>

                    <div class="mt-6 space-y-4">

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-slate-500">
                                Harga Produk
                            </span>

                            <span class="text-right font-black text-slate-200">
                                {{ $formatRupiah($invoice['subtotal'] ?? 0) }}
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-slate-500">
                                Biaya Admin
                            </span>

                            <span class="text-right font-black text-slate-200">

                                @if ((float) ($invoice['admin_fee'] ?? 0) > 0)
                                    {{ $formatRupiah($invoice['admin_fee']) }}
                                @else
                                    Gratis
                                @endif

                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-slate-500">
                                Diskon
                            </span>

                            <span class="text-right font-black text-emerald-300">
                                - {{ $formatRupiah($invoice['discount_amount'] ?? 0) }}
                            </span>

                        </div>

                        <div class="flex items-end justify-between gap-4 border-t border-white/10 pt-5">

                            <span class="text-sm font-black text-slate-300">
                                Total Bayar
                            </span>

                            <span class="text-right text-2xl font-black text-violet-300">
                                {{ $formatRupiah($invoice['total_price'] ?? 0) }}
                            </span>

                        </div>

                    </div>

                </article>

                {{-- =============================================
                    PAYMENT ACTIONS
                ============================================== --}}
                <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Action
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Aksi Pembayaran
                    </h2>

                    <div class="mt-6 space-y-3">

                        @if ($canActuallyResumePayment)

                            <button
                                type="button"
                                id="resumePaymentButtonSidebar"
                                class="flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-4 text-sm font-black text-white transition hover:bg-violet-700">
                                💳 Bayar Sekarang
                            </button>

                            @if ($paymentUrl !== '')

                                <a
                                    href="{{ $paymentUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex w-full items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-4 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                                    Buka Link Pembayaran
                                </a>

                            @endif

                        @endif

                        <a
                            href="{{ $refreshUrl }}"
                            class="flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">
                            🔄 Refresh Status
                        </a>

                        <a
                            href="{{ $gamesUrl }}"
                            class="flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">
                            🎮 Top Up Lagi
                        </a>

                    </div>

                    @if ($status === 'pending' && ! $canActuallyResumePayment)

                        <div class="mt-5 rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4">

                            <p class="text-xs leading-6 text-amber-100/70">
                                Tombol bayar belum tersedia atau invoice sudah melewati batas pembayaran.
                                Silakan refresh status atau buat transaksi baru.
                            </p>

                        </div>

                    @endif

                </article>

                {{-- =============================================
                    AUTO REFRESH INFORMATION
                ============================================== --}}
                @if ($shouldAutoRefresh)

                    <article class="rounded-4xl border border-blue-500/20 bg-blue-500/10 p-6 shadow-2xl shadow-black/10">

                        <p class="text-sm font-black text-blue-200">
                            🔄 Status Diperbarui Otomatis
                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-blue-100/70">
                            Halaman akan refresh otomatis setiap beberapa detik untuk memeriksa perubahan status transaksi.
                        </p>

                    </article>

                @endif

                {{-- =============================================
                    SECURITY INFORMATION
                ============================================== --}}
                <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500/15 text-2xl">
                        🔐
                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        Invoice Terlindungi
                    </h3>

                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        Invoice hanya dapat dibuka oleh pemilik akun atau melalui tautan transaksi yang memiliki token rahasia.
                    </p>

                </article>

                {{-- =============================================
                    CUSTOMER SUPPORT
                ============================================== --}}
                <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-500/15 text-2xl">
                        💬
                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        Butuh Bantuan?
                    </h3>

                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        Simpan nomor invoice dan sampaikan kepada customer support jika transaksi mengalami kendala.
                    </p>

                    <div class="mt-5 space-y-3">

                        @if ($supportWhatsapp !== '')

                            <a
                                href="{{ $supportWhatsappUrl ?: '#' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex w-full items-center justify-center rounded-2xl bg-emerald-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-emerald-700">
                                WhatsApp Support
                            </a>

                        @endif

                        @if ($supportEmail !== '')

                            <a
                                href="mailto:{{ $supportEmail }}"
                                class="flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-black text-slate-200 transition hover:bg-white/10">
                                Email Support
                            </a>

                        @endif

                    </div>

                </article>

            </aside>

        </div>

    </div>

</section>

<script>
    /*
    |--------------------------------------------------------------------------
    | PAYMENT STATUS FRONTEND
    |--------------------------------------------------------------------------
    */

    const paymentStatusFrontendData =
        JSON.parse(
            document
                .getElementById(
                    'paymentStatusFrontendData'
                )
                .textContent
        );

    let remainingSeconds =
        Number(
            paymentStatusFrontendData
                .remainingSeconds
            ??
            0
        );

    let countdownInterval =
        null;

    let autoRefreshInterval =
        null;

    /*
    |--------------------------------------------------------------------------
    | FORMAT COUNTDOWN
    |--------------------------------------------------------------------------
    */

    function formatCountdown(seconds) {
        const safeSeconds =
            Math.max(
                0,
                Number(
                    seconds
                    ??
                    0
                )
            );

        const hours =
            Math.floor(
                safeSeconds
                /
                3600
            );

        const minutes =
            Math.floor(
                (
                    safeSeconds
                    %
                    3600
                )
                /
                60
            );

        const remaining =
            Math.floor(
                safeSeconds
                %
                60
            );

        return [
            hours,
            minutes,
            remaining,
        ]
            .map(
                function (
                    value
                ) {
                    return String(
                        value
                    )
                        .padStart(
                            2,
                            '0'
                        );
                }
            )
            .join(
                ' : '
            );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE COUNTDOWN
    |--------------------------------------------------------------------------
    */

    function updateCountdown() {
        const countdownElement =
            document.querySelector(
                '[data-countdown]'
            );

        if (! countdownElement) {
            return;
        }

        countdownElement.textContent =
            formatCountdown(
                remainingSeconds
            );

        if (
            remainingSeconds
            <=
            0
        ) {
            markInvoiceAsExpiredClientSide();

            if (countdownInterval) {
                clearInterval(
                    countdownInterval
                );
            }

            return;
        }

        remainingSeconds -=
            1;
    }

    function markInvoiceAsExpiredClientSide() {
        const countdownTitle =
            document.getElementById(
                'countdownTitle'
            );

        const countdownDescription =
            document.getElementById(
                'countdownDescription'
            );

        const countdownCard =
            document.getElementById(
                'countdownCard'
            );

        if (countdownTitle) {
            countdownTitle.textContent =
                'Invoice Sudah Melewati Batas Waktu';
        }

        if (countdownDescription) {
            countdownDescription.textContent =
                'Silakan refresh status atau buat transaksi baru jika invoice sudah tidak bisa dibayar.';
        }

        if (countdownCard) {
            countdownCard.classList.remove(
                'border-amber-400/20',
                'bg-amber-500/10'
            );

            countdownCard.classList.add(
                'border-rose-400/20',
                'bg-rose-500/10'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RESUME PAYMENT
    |--------------------------------------------------------------------------
    */

    function resumePayment() {
        const resumePayment =
            paymentStatusFrontendData
                .resumePayment
            ??
            {};

        if (! resumePayment.canResume) {
            showStatusAlert(
                'warning',
                'Pembayaran Tidak Tersedia',
                'Invoice tidak dapat dilanjutkan. Silakan refresh status atau buat transaksi baru.'
            );

            return;
        }

        if (
            remainingSeconds
            <=
            0
        ) {
            showStatusAlert(
                'warning',
                'Invoice Kedaluwarsa',
                'Invoice sudah melewati batas pembayaran. Silakan buat transaksi baru.'
            );

            return;
        }

        if (
            resumePayment.snapToken
            &&
            window.snap
            &&
            typeof window.snap.pay
            ===
            'function'
        ) {
            window.snap.pay(
                resumePayment.snapToken,
                {
                    onSuccess:
                        function () {
                            redirectToRefresh(
                                300
                            );
                        },

                    onPending:
                        function () {
                            redirectToRefresh(
                                300
                            );
                        },

                    onError:
                        function () {
                            showStatusAlert(
                                'error',
                                'Pembayaran Gagal',
                                'Pembayaran belum berhasil. Silakan coba kembali atau pilih transaksi baru.'
                            );
                        },

                    onClose:
                        function () {
                            showStatusAlert(
                                'info',
                                'Popup Pembayaran Ditutup',
                                'Invoice tetap tersimpan selama belum melewati batas pembayaran.'
                            );
                        }
                }
            );

            return;
        }

        if (
            resumePayment.paymentUrl
        ) {
            window.location.href =
                resumePayment.paymentUrl;

            return;
        }

        showStatusAlert(
            'warning',
            'Link Pembayaran Tidak Tersedia',
            'Silakan refresh status atau buat transaksi baru.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO REFRESH
    |--------------------------------------------------------------------------
    */

    function startAutoRefresh() {
        if (
            ! paymentStatusFrontendData
                .shouldAutoRefresh
        ) {
            return;
        }

        autoRefreshInterval =
            setInterval(
                function () {
                    if (
                        document.hidden
                    ) {
                        return;
                    }

                    /**
                     * Jangan refresh ketika popup Snap sedang dipakai.
                     */
                    if (
                        document.body.classList.contains(
                            'snap-open'
                        )
                    ) {
                        return;
                    }

                    window.location.href =
                        paymentStatusFrontendData
                            .refreshUrl;
                },
                30000
            );
    }

    function redirectToRefresh(delay) {
        setTimeout(
            function () {
                window.location.href =
                    paymentStatusFrontendData
                        .refreshUrl;
            },
            delay
            ??
            700
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ALERT HELPER
    |--------------------------------------------------------------------------
    */

    function showStatusAlert(
        type,
        title,
        message
    ) {
        if (
            window.Swal
            &&
            typeof window.Swal.fire
            ===
            'function'
        ) {
            window.Swal.fire({
                icon:
                    type,

                title:
                    title,

                text:
                    message,

                confirmButtonText:
                    'Oke',

                background:
                    '#0f172a',

                color:
                    '#ffffff',

                confirmButtonColor:
                    '#7c3aed'
            });

            return;
        }

        if (
            typeof window.showToast
            ===
            'function'
        ) {
            window.showToast(
                type,
                `${title}: ${message}`
            );

            return;
        }

        window.alert(
            `${title}\n\n${message}`
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INIT
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {
            updateCountdown();

            if (
                document.querySelector(
                    '[data-countdown]'
                )
            ) {
                countdownInterval =
                    setInterval(
                        updateCountdown,
                        1000
                    );
            }

            const resumeButtons =
                [
                    document.getElementById(
                        'resumePaymentButton'
                    ),

                    document.getElementById(
                        'resumePaymentButtonSidebar'
                    ),
                ];

            resumeButtons.forEach(
                function (
                    button
                ) {
                    if (! button) {
                        return;
                    }

                    button.addEventListener(
                        'click',
                        resumePayment
                    );
                }
            );

            startAutoRefresh();
        }
    );
</script>

@endsection
