@extends('layouts.public')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | PAGE DATA
    |--------------------------------------------------------------------------
    */

    $invoice =
        $invoice
        ??
        null;

    $statusMeta =
        $statusMeta
        ??
        null;

    $effectiveStatus =
        $effectiveStatus
        ??
        null;

    $remainingSeconds =
        (int) (
            $remainingSeconds
            ??
            0
        );

    $resumePayment =
        $resumePayment
        ??
        [
            'can_resume' =>
                false,

            'snap_token' =>
                null,

            'payment_url' =>
                null,
        ];

    $paymentStatusUrl =
        $paymentStatusUrl
        ??
        null;

    $canPay =
        (bool) (
            $canPay
            ??
            false
        );

    $isLocallyExpired =
        (bool) (
            $isLocallyExpired
            ??
            false
        );

    $timeline =
        $timeline
        ??
        [];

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

    $gamesUrl =
        Route::has('games.index')
            ? route('games.index')
            : url('/games');

    $homeUrl =
        Route::has('home')
            ? route('home')
            : url('/');

    $transactionCheckUrl =
        Route::has('transaction.check')
            ? route('transaction.check')
            : url('/cek-transaksi');

    $playerAccount =
        '';

    if ($invoice) {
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

        if ($serverId !== '') {
            $playerAccount .=
                ' ('
                .$serverId
                .')';
        }
    }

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

    $canResumePayment =
        (bool) (
            $resumePayment[
                'can_resume'
            ]
            ??
            false
        );

    $heroClass =
        $statusMeta[
            'hero_class'
        ]
        ??
        'from-violet-600/25 via-indigo-800/15 to-slate-950';

    $statusClass =
        $statusMeta[
            'class'
        ]
        ??
        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300';

    $statusIcon =
        $statusMeta[
            'icon'
        ]
        ??
        '⏳';

    $statusLabel =
        $statusMeta[
            'label'
        ]
        ??
        'Menunggu Pembayaran';

    $statusDescription =
        $statusMeta[
            'description'
        ]
        ??
        'Masukkan invoice dan email untuk melihat status transaksi.';
@endphp

<script
    id="transactionCheckData"
    type="application/json">
    @json(
        [
            'remainingSeconds' =>
                $remainingSeconds,

            'canResumePayment' =>
                $canResumePayment,

            'snapToken' =>
                $snapToken !== ''
                    ? $snapToken
                    : null,

            'paymentUrl' =>
                $paymentUrl !== ''
                    ? $paymentUrl
                    : null,

            'paymentStatusUrl' =>
                $paymentStatusUrl,

            'transactionCheckUrl' =>
                $transactionCheckUrl,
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
        <section class="relative overflow-hidden rounded-4xl border border-white/10 bg-slate-900/80 p-6 text-center shadow-2xl shadow-black/20 backdrop-blur-xl sm:p-10 lg:p-14">

            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-violet-600/20 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 mx-auto max-w-3xl">

                <span class="inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-5 py-3 text-xs font-black uppercase tracking-widest text-violet-300">
                    🔍 Transaction Checker
                </span>

                <h1 class="mt-5 text-3xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">
                    Cek Status Transaksi
                </h1>

                <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-slate-400 sm:text-base">
                    Masukkan nomor invoice dan email yang digunakan ketika melakukan top up.
                    Guest tetap dapat memeriksa status tanpa login.
                </p>

            </div>

        </section>

        {{-- =====================================================
            SEARCH FORM
        ====================================================== --}}
        <section class="mx-auto mt-8 max-w-3xl rounded-4xl border border-white/10 bg-slate-900/80 p-5 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-7">

            <form
                action="{{ route('transaction.search') }}"
                method="POST">

                @csrf

                <div class="grid gap-5 md:grid-cols-2">

                    <div>

                        <label
                            for="invoice_code"
                            class="block text-sm font-bold text-slate-300">

                            Nomor Invoice

                            <span class="text-red-400">
                                *
                            </span>

                        </label>

                        <input
                            id="invoice_code"
                            name="invoice_code"
                            type="text"
                            value="{{ old('invoice_code', $transaction?->invoice_code ?? '') }}"
                            required
                            autocomplete="off"
                            placeholder="INV-20260610-ABC12345"
                            oninput="this.value = this.value.trimStart().toUpperCase()"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white placeholder:normal-case placeholder:text-slate-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        @error('invoice_code')

                            <p class="mt-2 text-xs leading-relaxed text-red-400">
                                ⚠️ {{ $message }}
                            </p>

                        @enderror

                    </div>

                    <div>

                        <label
                            for="customer_email"
                            class="block text-sm font-bold text-slate-300">

                            Email Transaksi

                            <span class="text-red-400">
                                *
                            </span>

                        </label>

                        <input
                            id="customer_email"
                            name="customer_email"
                            type="email"
                            value="{{ old('customer_email', $transaction?->customer_email ?? '') }}"
                            required
                            autocomplete="email"
                            placeholder="contoh@email.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        @error('customer_email')

                            <p class="mt-2 text-xs leading-relaxed text-red-400">
                                ⚠️ {{ $message }}
                            </p>

                        @enderror

                    </div>

                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                    <button
                        type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-2xl bg-violet-600 px-6 py-4 text-sm font-black text-white shadow-xl shadow-violet-950/30 transition hover:bg-violet-700">

                        🔍 Cari Transaksi

                    </button>

                    <a
                        href="{{ $gamesUrl }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">

                        Top Up Lagi

                    </a>

                </div>

                <p class="mt-4 text-center text-xs leading-relaxed text-slate-500">
                    Data transaksi hanya tampil jika invoice dan email sesuai.
                </p>

            </form>

        </section>

        {{-- =====================================================
            NOT FOUND
        ====================================================== --}}
        @if (($notFound ?? false) && ! $transaction)

            <article class="mx-auto mt-8 max-w-3xl rounded-4xl border border-red-500/20 bg-red-500/10 p-7 text-center shadow-2xl shadow-black/10">

                <div class="text-5xl">
                    ❌
                </div>

                <h2 class="mt-4 text-2xl font-black text-red-200">
                    Transaksi Tidak Ditemukan
                </h2>

                <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-red-100/80">
                    Periksa kembali nomor invoice dan email transaksi.
                    Pastikan tidak terdapat kesalahan penulisan.
                </p>

            </article>

        @endif

        {{-- =====================================================
            RESULT
        ====================================================== --}}
        @if ($transaction && $invoice)

            <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_390px] xl:gap-8">

                {{-- =================================================
                    LEFT CONTENT
                ================================================== --}}
                <div class="min-w-0 space-y-6">

                    {{-- =============================================
                        RESULT HERO
                    ============================================== --}}
                    <article class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/80 shadow-2xl shadow-black/10 backdrop-blur-xl">

                        <div class="border-b border-white/10 bg-linear-to-br {{ $heroClass }} p-6 sm:p-8">

                            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                                <div class="flex gap-5">

                                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-white/10 text-4xl">
                                        {{ $statusIcon }}
                                    </div>

                                    <div class="min-w-0">

                                        <span class="inline-flex rounded-full border px-4 py-2 text-xs font-black uppercase tracking-widest {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>

                                        <h2 class="mt-4 break-all font-mono text-xl font-black text-white sm:text-2xl">
                                            {{ $invoice['invoice_code'] }}
                                        </h2>

                                        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-400">
                                            {{ $statusDescription }}
                                        </p>

                                    </div>

                                </div>

                                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col">

                                    @if ($canPay)

                                        <a
                                            href="{{ $paymentStatusUrl }}"
                                            class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white transition hover:bg-violet-700">
                                            💳 Lanjut Bayar
                                        </a>

                                    @endif

                                    <button
                                        type="button"
                                        data-copy-invoice="{{ $invoice['invoice_code'] }}"
                                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                                        Salin Invoice
                                    </button>

                                </div>

                            </div>

                        </div>

                        <div class="grid gap-4 p-6 sm:grid-cols-2 sm:p-8 lg:grid-cols-4">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs font-bold text-slate-500">
                                    Game
                                </p>

                                <h3 class="mt-2 text-sm font-black text-white">
                                    {{ $invoice['game_icon'] }}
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
                                    Akun Tujuan
                                </p>

                                <h3 class="mt-2 break-words text-sm font-black text-white">
                                    {{ $playerAccount !== '' ? $playerAccount : '-' }}
                                </h3>

                            </article>

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs font-bold text-slate-500">
                                    Total Bayar
                                </p>

                                <h3 class="mt-2 text-sm font-black text-violet-300">
                                    {{ $formatRupiah($invoice['total_price']) }}
                                </h3>

                            </article>

                        </div>

                    </article>

                    {{-- =============================================
                        COUNTDOWN
                    ============================================== --}}
                    @if ($effectiveStatus === 'pending')

                        <article
                            id="countdownCard"
                            class="rounded-4xl border {{ $isLocallyExpired ? 'border-rose-400/20 bg-rose-500/10' : 'border-amber-400/20 bg-amber-500/10' }} p-6 shadow-2xl shadow-black/10 sm:p-8">

                            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                                <div class="flex gap-4">

                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border {{ $isLocallyExpired ? 'border-rose-400/20 bg-rose-500/10 text-rose-200' : 'border-amber-400/20 bg-amber-500/10 text-amber-200' }} text-2xl">
                                        ⏱️
                                    </div>

                                    <div>

                                        <h2
                                            id="countdownTitle"
                                            class="text-xl font-black {{ $isLocallyExpired ? 'text-rose-200' : 'text-amber-200' }}">

                                            {{ $isLocallyExpired ? 'Invoice Sudah Melewati Batas Waktu' : 'Selesaikan Pembayaran Sebelum Expired' }}

                                        </h2>

                                        <p
                                            id="countdownDescription"
                                            class="mt-2 max-w-3xl text-sm leading-7 {{ $isLocallyExpired ? 'text-rose-100/70' : 'text-amber-100/70' }}">

                                            {{ $isLocallyExpired ? 'Silakan buat transaksi baru jika invoice sudah tidak bisa dibayar.' : 'Invoice akan otomatis kedaluwarsa jika pembayaran tidak diselesaikan sebelum waktu habis.' }}

                                        </p>

                                    </div>

                                </div>

                                <div class="rounded-3xl border border-white/10 bg-slate-950/50 px-6 py-5 text-center">

                                    <p class="text-xs font-black uppercase tracking-widest text-slate-500">
                                        Sisa Waktu
                                    </p>

                                    <p
                                        id="transactionCountdown"
                                        class="mt-2 font-mono text-3xl font-black {{ $isLocallyExpired ? 'text-rose-300' : 'text-white' }}"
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
                        DETAIL TRANSAKSI
                    ============================================== --}}
                    <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

                        <div>

                            <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                                Transaction Detail
                            </p>

                            <h2 class="mt-2 text-2xl font-black text-white">
                                Detail Pesanan
                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                Informasi produk, akun tujuan, dan pembayaran.
                            </p>

                        </div>

                        <div class="mt-7 grid gap-4 md:grid-cols-2">

                            @foreach ([
                                [
                                    'label' => 'Nomor Invoice',
                                    'value' => $invoice['invoice_code'],
                                ],
                                [
                                    'label' => 'Email Transaksi',
                                    'value' => $invoice['customer_email'],
                                ],
                                [
                                    'label' => 'Game',
                                    'value' => $invoice['game_name'],
                                ],
                                [
                                    'label' => 'Produk',
                                    'value' => $invoice['product_name'],
                                ],
                                [
                                    'label' => 'Player ID',
                                    'value' => $invoice['player_id'] ?: '-',
                                ],
                                [
                                    'label' => 'Server ID',
                                    'value' => $invoice['server_id'] ?: '-',
                                ],
                                [
                                    'label' => 'Metode Pembayaran',
                                    'value' => $invoice['payment_method_label'],
                                ],
                                [
                                    'label' => 'Dibuat Pada',
                                    'value' => $invoice['created_at_label'] ?: '-',
                                ],
                            ] as $detail)

                                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                    <p class="text-xs text-slate-500">
                                        {{ $detail['label'] }}
                                    </p>

                                    <h3 class="mt-2 break-words text-sm font-black text-white">
                                        {{ $detail['value'] }}
                                    </h3>

                                </article>

                            @endforeach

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
                                Riwayat Status
                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                Setiap perubahan transaksi dicatat secara berurutan.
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

                                        <h3 class="break-words text-sm font-black text-white">
                                            {{ $timelineItem['message'] }}
                                        </h3>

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
                    RIGHT SIDEBAR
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
                                    {{ $formatRupiah($invoice['subtotal']) }}
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4 text-sm">

                                <span class="text-slate-500">
                                    Biaya Admin
                                </span>

                                <span class="text-right font-black text-slate-200">

                                    @if ((float) $invoice['admin_fee'] > 0)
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
                                    - {{ $formatRupiah($invoice['discount_amount']) }}
                                </span>

                            </div>

                            @if (filled($invoice['voucher_code'] ?? null))

                                <div class="flex items-center justify-between gap-4 text-sm">

                                    <span class="text-slate-500">
                                        Voucher
                                    </span>

                                    <span class="text-right font-black text-amber-300">
                                        {{ $invoice['voucher_code'] }}
                                    </span>

                                </div>

                            @endif

                            <div class="flex items-end justify-between gap-4 border-t border-white/10 pt-5">

                                <span class="text-sm font-black text-slate-300">
                                    Total Bayar
                                </span>

                                <span class="text-right text-2xl font-black text-violet-300">
                                    {{ $formatRupiah($invoice['total_price']) }}
                                </span>

                            </div>

                        </div>

                    </article>

                    {{-- =============================================
                        ACTION
                    ============================================== --}}
                    <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                        <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                            Action
                        </p>

                        <h2 class="mt-2 text-xl font-black text-white">
                            Aksi Transaksi
                        </h2>

                        <div class="mt-6 space-y-3">

                            @if ($canPay)

                                <a
                                    href="{{ $paymentStatusUrl }}"
                                    class="flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-4 text-sm font-black text-white transition hover:bg-violet-700">
                                    💳 Lanjut ke Pembayaran
                                </a>

                                @if ($canResumePayment)

                                    <button
                                        type="button"
                                        data-resume-payment
                                        class="flex w-full items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-4 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                                        Buka Popup Pembayaran
                                    </button>

                                @endif

                            @endif

                            <a
                                href="{{ $transactionCheckUrl }}"
                                class="flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">
                                🔄 Cek Invoice Lain
                            </a>

                            <a
                                href="{{ $gamesUrl }}"
                                class="flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">
                                🎮 Top Up Lagi
                            </a>

                        </div>

                        @if ($effectiveStatus === 'pending' && ! $canPay)

                            <div class="mt-5 rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4">

                                <p class="text-xs leading-6 text-amber-100/70">
                                    Invoice masih pending, tetapi tombol bayar tidak tersedia.
                                    Silakan buka halaman status atau buat transaksi baru jika invoice sudah kedaluwarsa.
                                </p>

                            </div>

                        @endif

                    </article>

                    {{-- =============================================
                        HELP
                    ============================================== --}}
                    <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-500/15 text-2xl">
                            💬
                        </div>

                        <h3 class="mt-5 text-lg font-black text-white">
                            Simpan Invoice
                        </h3>

                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            Gunakan nomor invoice ini ketika menghubungi customer support atau mengecek transaksi kembali.
                        </p>

                    </article>

                </aside>

            </div>

        @endif

    </div>

</section>

<script>
    /*
    |--------------------------------------------------------------------------
    | TRANSACTION CHECK FRONTEND
    |--------------------------------------------------------------------------
    */

    const transactionCheckData =
        JSON.parse(
            document
                .getElementById(
                    'transactionCheckData'
                )
                .textContent
        );

    let remainingSeconds =
        Number(
            transactionCheckData
                .remainingSeconds
            ??
            0
        );

    let countdownInterval =
        null;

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
                'Silakan buat transaksi baru jika invoice sudah tidak bisa dibayar.';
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

    function resumePayment() {
        if (
            ! transactionCheckData
                .canResumePayment
        ) {
            showTransactionCheckAlert(
                'warning',
                'Pembayaran Tidak Tersedia',
                'Silakan buka halaman status pembayaran.'
            );

            return;
        }

        if (
            remainingSeconds
            <=
            0
        ) {
            showTransactionCheckAlert(
                'warning',
                'Invoice Kedaluwarsa',
                'Invoice sudah melewati batas pembayaran. Silakan buat transaksi baru.'
            );

            return;
        }

        if (
            transactionCheckData.snapToken
            &&
            window.snap
            &&
            typeof window.snap.pay
            ===
            'function'
        ) {
            window.snap.pay(
                transactionCheckData.snapToken,
                {
                    onSuccess:
                        function () {
                            redirectToPaymentStatus();
                        },

                    onPending:
                        function () {
                            redirectToPaymentStatus();
                        },

                    onError:
                        function () {
                            showTransactionCheckAlert(
                                'error',
                                'Pembayaran Gagal',
                                'Pembayaran belum berhasil. Silakan coba kembali.'
                            );
                        },

                    onClose:
                        function () {
                            showTransactionCheckAlert(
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
            transactionCheckData.paymentUrl
        ) {
            window.location.href =
                transactionCheckData.paymentUrl;

            return;
        }

        redirectToPaymentStatus();
    }

    function redirectToPaymentStatus() {
        if (
            ! transactionCheckData
                .paymentStatusUrl
        ) {
            return;
        }

        setTimeout(
            function () {
                window.location.href =
                    transactionCheckData
                        .paymentStatusUrl;
            },
            700
        );
    }

    function copyInvoice(invoiceCode) {
        if (
            ! navigator.clipboard
        ) {
            showTransactionCheckAlert(
                'info',
                'Salin Manual',
                invoiceCode
            );

            return;
        }

        navigator
            .clipboard
            .writeText(
                invoiceCode
            )
            .then(
                function () {
                    showTransactionCheckAlert(
                        'success',
                        'Invoice Disalin',
                        'Nomor invoice berhasil disalin.'
                    );
                }
            )
            .catch(
                function () {
                    showTransactionCheckAlert(
                        'info',
                        'Salin Manual',
                        invoiceCode
                    );
                }
            );
    }

    function showTransactionCheckAlert(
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

            document
                .querySelectorAll(
                    '[data-resume-payment]'
                )
                .forEach(
                    function (
                        button
                    ) {
                        button.addEventListener(
                            'click',
                            resumePayment
                        );
                    }
                );

            document
                .querySelectorAll(
                    '[data-copy-invoice]'
                )
                .forEach(
                    function (
                        button
                    ) {
                        button.addEventListener(
                            'click',
                            function () {
                                copyInvoice(
                                    button.getAttribute(
                                        'data-copy-invoice'
                                    )
                                );
                            }
                        );
                    }
                );
        }
    );
</script>

@endsection
