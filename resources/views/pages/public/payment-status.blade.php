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

    $primaryAction =
        match (
            $status
        ) {
            'pending' => [
                'type' =>
                    $canResumePayment
                        ? 'resume-payment'
                        : 'refresh',

                'label' =>
                    $canResumePayment
                        ? 'Bayar Sekarang'
                        : 'Refresh Status',

                'class' =>
                    $canResumePayment
                        ? 'bg-violet-600 hover:bg-violet-700'
                        : 'bg-yellow-600 hover:bg-yellow-700',

                'icon' =>
                    $canResumePayment
                        ? '💳'
                        : '🔄',
            ],

            'paid',
            'processing' => [
                'type' =>
                    'refresh',

                'label' =>
                    'Refresh Status',

                'class' =>
                    'bg-blue-600 hover:bg-blue-700',

                'icon' =>
                    '🔄',
            ],

            'success' => [
                'type' =>
                    'topup-again',

                'label' =>
                    'Top Up Lagi',

                'class' =>
                    'bg-green-600 hover:bg-green-700',

                'icon' =>
                    '🎮',
            ],

            default => [
                'type' =>
                    'topup-again',

                'label' =>
                    'Buat Transaksi Baru',

                'class' =>
                    'bg-violet-600 hover:bg-violet-700',

                'icon' =>
                    '🛒',
            ],
        };
@endphp

<script
    id="paymentStatusFrontendData"
    type="application/json">
    @json(
        [
            'status' =>
                $status,

            'remainingSeconds' =>
                (int) $remainingSeconds,

            'refreshUrl' =>
                $refreshUrl,

            'shouldAutoRefresh' =>
                $shouldAutoRefresh,

            'resumePayment' => [
                'canResume' =>
                    $canResumePayment,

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

<section class="py-10 sm:py-14 lg:py-20">

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- =====================================================
            HEADER
        ====================================================== --}}
        <section class="relative mb-6 overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 p-6 sm:mb-8 sm:rounded-[36px] sm:p-10 lg:p-14">

            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-violet-600/20 blur-3xl">
            </div>

            <div class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl">
            </div>

            <div class="relative z-10 max-w-4xl">

                <span class="inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-widest text-violet-300 sm:px-5 sm:py-3">

                    Transaction Status

                </span>

                <h1 class="mt-5 text-3xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">

                    Status Pembayaran

                </h1>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">

                    Pantau pembayaran dan proses pengiriman top up melalui invoice berikut.

                </p>

            </div>

        </section>

        {{-- =====================================================
            STATUS LAYOUT
        ====================================================== --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_370px] xl:gap-8">

            {{-- =================================================
                MAIN CONTENT
            ================================================== --}}
            <div class="min-w-0 space-y-6">

                {{-- =============================================
                    STATUS HERO
                ============================================== --}}
                <article class="overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[36px] sm:p-8">

                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center">

                        <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full text-5xl {{ $statusPresentation['icon_class'] }}">

                            {{ $statusPresentation['icon'] }}

                        </div>

                        <div class="min-w-0 flex-1">

                            <span class="inline-flex rounded-full border px-4 py-2 text-xs font-black uppercase tracking-widest {{ $statusPresentation['badge_class'] }}">

                                {{ $statusPresentation['badge'] }}

                            </span>

                            <h2 class="mt-4 text-2xl font-black leading-tight text-white sm:text-4xl">

                                {{ $statusPresentation['title'] }}

                            </h2>

                            <p class="mt-3 text-sm leading-relaxed text-gray-400 sm:text-base">

                                {{ $statusPresentation['description'] }}

                            </p>

                        </div>

                    </div>

                    {{-- =========================================
                        PAYMENT COUNTDOWN
                    ========================================== --}}
                    @if (
                        $status
                        ===
                        'pending'
                    )

                        <section class="mt-7 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <div>

                                    <p class="text-sm font-semibold text-yellow-200">

                                        Batas Waktu Pembayaran

                                    </p>

                                    <h3
                                        id="paymentCountdown"
                                        class="mt-2 text-2xl font-black tracking-wide text-yellow-300 sm:text-3xl">

                                        00 : 00 : 00

                                    </h3>

                                </div>

                                <p class="text-xs leading-relaxed text-yellow-100/70 sm:text-right">

                                    @if (
                                        filled(
                                            $invoice[
                                                'expires_at_label'
                                            ]
                                            ??
                                            null
                                        )
                                    )

                                        Bayar sebelum:

                                        <span class="block pt-1 font-black text-yellow-100">

                                            {{ $invoice['expires_at_label'] }}

                                        </span>

                                    @else

                                        Segera selesaikan pembayaran sebelum invoice kedaluwarsa.

                                    @endif

                                </p>

                            </div>

                        </section>

                    @endif

                    {{-- =========================================
                        WALLET INFORMATION
                    ========================================== --}}
                    @if (
                        $invoice[
                            'is_wallet_payment'
                        ]
                        ??
                        false
                    )

                        <section class="mt-7 rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                            <p class="text-sm font-black text-green-200">

                                💰 Pembayaran Menggunakan Saldo Wallet

                            </p>

                            <p class="mt-2 text-xs leading-relaxed text-green-100/70">

                                Saldo akun telah dipotong langsung oleh sistem.
                                Pembayaran wallet tidak memerlukan popup Midtrans.

                            </p>

                        </section>

                    @endif

                    {{-- =========================================
                        ACTION BUTTONS
                    ========================================== --}}
                    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">

                        @if (
                            $primaryAction[
                                'type'
                            ]
                            ===
                            'resume-payment'
                        )

                            <button
                                id="resumePaymentButton"
                                type="button"
                                onclick="resumeMidtransPayment()"
                                class="inline-flex items-center justify-center gap-2 rounded-2xl px-6 py-4 text-sm font-black text-white transition {{ $primaryAction['class'] }}">

                                <span>
                                    {{ $primaryAction['icon'] }}
                                </span>

                                <span>
                                    {{ $primaryAction['label'] }}
                                </span>

                            </button>

                        @elseif (
                            $primaryAction[
                                'type'
                            ]
                            ===
                            'refresh'
                        )

                            <button
                                type="button"
                                onclick="refreshPaymentStatus()"
                                class="inline-flex items-center justify-center gap-2 rounded-2xl px-6 py-4 text-sm font-black text-white transition {{ $primaryAction['class'] }}">

                                <span>
                                    {{ $primaryAction['icon'] }}
                                </span>

                                <span>
                                    {{ $primaryAction['label'] }}
                                </span>

                            </button>

                        @else

                            <a
                                href="{{ route('games.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-2xl px-6 py-4 text-sm font-black text-white transition {{ $primaryAction['class'] }}">

                                <span>
                                    {{ $primaryAction['icon'] }}
                                </span>

                                <span>
                                    {{ $primaryAction['label'] }}
                                </span>

                            </a>

                        @endif

                        <a
                            href="{{ route('transaction.check') }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-sm font-black text-white transition hover:bg-white/10">

                            Cek Invoice Lain

                        </a>

                    </div>

                    {{-- =========================================
                        MIDTRANS FALLBACK
                    ========================================== --}}
                    @if (
                        $status
                        ===
                        'pending'
                        &&
                        $canResumePayment
                        &&
                        $paymentUrl
                        !==
                        ''
                    )

                        <p class="mt-4 text-xs leading-relaxed text-gray-500">

                            Popup pembayaran tidak terbuka?

                            <a
                                href="{{ $paymentUrl }}"
                                class="font-black text-violet-300 transition hover:text-violet-200">

                                Buka halaman pembayaran Midtrans →

                            </a>

                        </p>

                    @endif

                </article>

                {{-- =============================================
                    INVOICE DETAILS
                ============================================== --}}
                <article class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[36px] sm:p-8">

                    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <p class="text-xs font-black uppercase tracking-widest text-violet-400">

                                Invoice Information

                            </p>

                            <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">

                                Detail Invoice

                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-gray-400">

                                Simpan nomor invoice untuk pengecekan transaksi atau bantuan customer support.

                            </p>

                        </div>

                        <button
                            type="button"
                            onclick="copyInvoiceCode()"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-black text-white transition hover:bg-white/10">

                            📋 Salin Invoice

                        </button>

                    </header>

                    <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                Nomor Invoice

                            </p>

                            <h3
                                id="invoiceCode"
                                class="mt-2 wrap-break-word font-mono text-sm font-black text-white">

                                {{ $invoice['invoice_code'] }}

                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                Status Transaksi

                            </p>

                            <div class="mt-2">

                                @include(
                                    'components.badges.status-badge',
                                    [
                                        'status' =>
                                            $status,
                                    ]
                                )

                            </div>

                        </article>

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                Game

                            </p>

                            <h3 class="mt-2 wrap-break-word text-sm font-black text-white">

                                {{ $invoice['game_name'] }}

                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                Produk

                            </p>

                            <h3 class="mt-2 wrap-break-word text-sm font-black text-white">

                                {{ $invoice['product_name'] }}

                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                ID Akun Game

                            </p>

                            <h3 class="mt-2 wrap-break-word text-sm font-black text-white">

                                {{ $playerAccount !== ''
                                    ? $playerAccount
                                    : '-' }}

                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                Email Invoice

                            </p>

                            <h3 class="mt-2 wrap-break-word text-sm font-black text-white">

                                {{ $invoice['customer_email']
                                    ?? '-' }}

                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                Metode Pembayaran

                            </p>

                            <h3 class="mt-2 wrap-break-word text-sm font-black text-white">

                                {{ $invoice['payment_method_label'] }}

                            </h3>

                            @if (
                                filled(
                                    $invoice[
                                        'payment_provider'
                                    ]
                                    ??
                                    null
                                )
                            )

                                <p class="mt-2 text-xs uppercase tracking-wider text-gray-600">

                                    Provider:
                                    {{ $invoice['payment_provider'] }}

                                </p>

                            @endif

                        </article>

                        <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">

                                Tanggal Transaksi

                            </p>

                            <h3 class="mt-2 text-sm font-black text-white">

                                {{ $invoice['created_at_label']
                                    ?? '-' }}

                            </h3>

                        </article>

                        @if (
                            filled(
                                $invoice[
                                    'paid_at_label'
                                ]
                                ??
                                null
                            )
                        )

                            <article class="rounded-3xl border border-green-500/10 bg-green-500/5 p-5">

                                <p class="text-xs text-green-200/60">

                                    Pembayaran Diterima

                                </p>

                                <h3 class="mt-2 text-sm font-black text-green-200">

                                    {{ $invoice['paid_at_label'] }}

                                </h3>

                            </article>

                        @endif

                        @if (
                            filled(
                                $invoice[
                                    'provider_transaction_id'
                                ]
                                ??
                                null
                            )
                        )

                            <article class="rounded-3xl border border-white/5 bg-white/5 p-5">

                                <p class="text-xs text-gray-500">

                                    ID Transaksi Provider

                                </p>

                                <h3 class="mt-2 wrap-break-word font-mono text-xs font-black text-white">

                                    {{ $invoice['provider_transaction_id'] }}

                                </h3>

                            </article>

                        @endif

                    </div>

                </article>

                {{-- =============================================
                    DYNAMIC TRANSACTION TIMELINE
                ============================================== --}}
                <article class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[36px] sm:p-8">

                    <div>

                        <p class="text-xs font-black uppercase tracking-widest text-violet-400">

                            Transaction History

                        </p>

                        <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">

                            Timeline Transaksi

                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-400">

                            Timeline diperbarui otomatis berdasarkan aktivitas sistem.

                        </p>

                    </div>

                    <div class="mt-7 space-y-0">

                        @forelse ($timeline as $timelineItem)

                            <div class="relative flex gap-4 sm:gap-5">

                                @if (! $loop->last)

                                    <div class="absolute left-6 top-12 h-full w-px bg-violet-500/40">
                                    </div>

                                @endif

                                <div class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-violet-500/30 bg-violet-500/15 text-lg">

                                    {{ $loop->first
                                        ? '⚡'
                                        : '🧾' }}

                                </div>

                                <div class="min-w-0 pb-8">

                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">

                                        <h3 class="wrap-break-word text-sm font-black text-white">

                                            {{ $timelineItem['message'] }}

                                        </h3>

                                        @if (
                                            filled(
                                                $timelineItem[
                                                    'to_status'
                                                ]
                                                ??
                                                null
                                            )
                                        )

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

                                    <p class="mt-2 text-xs leading-relaxed text-gray-500">

                                        Event:
                                        <span class="font-mono text-gray-400">

                                            {{ $timelineItem['event'] }}

                                        </span>

                                    </p>

                                    <p class="mt-1 text-xs text-gray-600">

                                        {{ $timelineItem['created_at_label']
                                            ?? '-' }}

                                    </p>

                                </div>

                            </div>

                        @empty

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-sm font-black text-gray-300">

                                    Belum Ada Timeline

                                </p>

                                <p class="mt-2 text-xs leading-relaxed text-gray-500">

                                    Aktivitas transaksi akan muncul setelah sistem mencatat perubahan status.

                                </p>

                            </article>

                        @endforelse

                    </div>

                </article>

            </div>

            {{-- =================================================
                SIDEBAR SUMMARY
            ================================================== --}}
            <aside class="h-fit space-y-6 xl:sticky xl:top-24">

                {{-- =============================================
                    PAYMENT SUMMARY
                ============================================== --}}
                <article class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[32px] sm:p-6">

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">

                        Payment Summary

                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">

                        Ringkasan Pembayaran

                    </h2>

                    <div class="mt-6 space-y-4">

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Harga Produk

                            </span>

                            <span class="text-right font-black text-gray-200">

                                {{ $formatRupiah(
                                    $invoice[
                                        'subtotal'
                                    ]
                                    ??
                                    0
                                ) }}

                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Biaya Admin

                            </span>

                            <span class="text-right font-black text-gray-200">

                                @if (
                                    (float) (
                                        $invoice[
                                            'admin_fee'
                                        ]
                                        ??
                                        0
                                    )
                                    >
                                    0
                                )

                                    {{ $formatRupiah(
                                        $invoice[
                                            'admin_fee'
                                        ]
                                    ) }}

                                @else

                                    Gratis

                                @endif

                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Diskon

                            </span>

                            <span class="text-right font-black text-green-300">

                                - {{ $formatRupiah(
                                    $invoice[
                                        'discount_amount'
                                    ]
                                    ??
                                    0
                                ) }}

                            </span>

                        </div>

                        <div class="flex items-end justify-between gap-4 border-t border-white/10 pt-5">

                            <span class="text-sm font-black text-gray-300">

                                Total Bayar

                            </span>

                            <span class="text-right text-2xl font-black text-violet-300">

                                {{ $formatRupiah(
                                    $invoice[
                                        'total_price'
                                    ]
                                    ??
                                    0
                                ) }}

                            </span>

                        </div>

                    </div>

                </article>

                {{-- =============================================
                    AUTO REFRESH INFORMATION
                ============================================== --}}
                @if ($shouldAutoRefresh)

                    <article class="rounded-[28px] border border-blue-500/20 bg-blue-500/10 p-5 sm:rounded-[32px] sm:p-6">

                        <p class="text-sm font-black text-blue-200">

                            🔄 Status Diperbarui Otomatis

                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-blue-100/70">

                            Halaman akan memeriksa perubahan status transaksi secara berkala.

                        </p>

                    </article>

                @endif

                {{-- =============================================
                    SECURITY INFORMATION
                ============================================== --}}
                <article class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[32px] sm:p-6">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-500/15 text-2xl">

                        🔐

                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">

                        Invoice Terlindungi

                    </h3>

                    <p class="mt-3 text-xs leading-relaxed text-gray-500">

                        Invoice hanya dapat dibuka oleh pemilik akun atau melalui tautan transaksi yang memiliki token rahasia.

                    </p>

                </article>

                {{-- =============================================
                    CUSTOMER SUPPORT
                ============================================== --}}
                <article class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[32px] sm:p-6">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-500/15 text-2xl">

                        💬

                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">

                        Butuh Bantuan?

                    </h3>

                    <p class="mt-3 text-xs leading-relaxed text-gray-500">

                        Simpan nomor invoice dan sampaikan kepada customer support jika transaksi mengalami kendala.

                    </p>

                    <button
                        type="button"
                        onclick="showSupportInformation()"
                        class="mt-5 w-full rounded-2xl bg-cyan-500 px-5 py-3.5 text-sm font-black text-white transition hover:bg-cyan-600">

                        Hubungi Support

                    </button>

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

    function formatCountdown(
        seconds
    )
    {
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
                (
                    value
                ) =>
                    String(
                        value
                    )
                        .padStart(
                            2,
                            '0'
                        )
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

    function updatePaymentCountdown()
    {
        const countdownElement =
            document
                .getElementById(
                    'paymentCountdown'
                );

        if (! countdownElement)
        {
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
        )
        {
            clearInterval(
                countdownInterval
            );

            showToast(
                'warning',
                'Batas waktu pembayaran telah berakhir. Status invoice sedang diperbarui.'
            );

            setTimeout(
                () => {
                    refreshPaymentStatus();
                },
                900
            );

            return;
        }

        remainingSeconds -=
            1;
    }

    /*
    |--------------------------------------------------------------------------
    | REFRESH STATUS
    |--------------------------------------------------------------------------
    */

    function refreshPaymentStatus()
    {
        const refreshUrl =
            paymentStatusFrontendData
                .refreshUrl;

        if (! refreshUrl)
        {
            showToast(
                'warning',
                'URL refresh status transaksi belum tersedia.'
            );

            return;
        }

        window.location.href =
            refreshUrl;
    }

    /*
    |--------------------------------------------------------------------------
    | RESUME MIDTRANS PAYMENT
    |--------------------------------------------------------------------------
    */

    function resumeMidtransPayment()
    {
        const resumePayment =
            paymentStatusFrontendData
                .resumePayment
            ??
            {};

        if (! resumePayment.canResume)
        {
            showToast(
                'warning',
                'Invoice ini sudah tidak tersedia untuk pembayaran.'
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | OPEN SNAP POPUP
        |--------------------------------------------------------------------------
        */

        if (
            resumePayment.snapToken
            &&
            window.snap
            &&
            typeof window.snap.pay
            ===
            'function'
        )
        {
            window.snap.pay(
                resumePayment.snapToken,
                {
                    onSuccess:
                        () => {
                            showToast(
                                'success',
                                'Pembayaran berhasil. Status transaksi sedang diperbarui.'
                            );

                            setTimeout(
                                () => {
                                    refreshPaymentStatus();
                                },
                                500
                            );
                        },

                    onPending:
                        () => {
                            showToast(
                                'info',
                                'Pembayaran masih menunggu penyelesaian.'
                            );

                            setTimeout(
                                () => {
                                    refreshPaymentStatus();
                                },
                                800
                            );
                        },

                    onError:
                        () => {
                            showToast(
                                'error',
                                'Pembayaran belum berhasil. Silakan mencoba kembali.'
                            );
                        },

                    onClose:
                        () => {
                            showToast(
                                'info',
                                'Popup pembayaran ditutup. Invoice tetap tersimpan.'
                            );
                        },
                }
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | FALLBACK PAYMENT URL
        |--------------------------------------------------------------------------
        */

        if (
            resumePayment.paymentUrl
        )
        {
            showToast(
                'info',
                'Popup Midtrans belum tersedia. Membuka halaman pembayaran.'
            );

            setTimeout(
                () => {
                    window.location.href =
                        resumePayment
                            .paymentUrl;
                },
                600
            );

            return;
        }

        showToast(
            'warning',
            'Tautan pembayaran belum tersedia. Silakan refresh status transaksi.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COPY INVOICE
    |--------------------------------------------------------------------------
    */

    async function copyInvoiceCode()
    {
        const invoiceCode =
            document
                .getElementById(
                    'invoiceCode'
                )
                ?.textContent
                ?.trim();

        if (! invoiceCode)
        {
            showToast(
                'warning',
                'Nomor invoice tidak ditemukan.'
            );

            return;
        }

        try
        {
            await navigator
                .clipboard
                .writeText(
                    invoiceCode
                );

            showToast(
                'success',
                'Nomor invoice berhasil disalin.'
            );
        }
        catch (
            error
        )
        {
            /*
            |--------------------------------------------------------------------------
            | FALLBACK FOR OLDER BROWSERS OR HTTP LOCALHOST
            |--------------------------------------------------------------------------
            */

            const textarea =
                document
                    .createElement(
                        'textarea'
                    );

            textarea.value =
                invoiceCode;

            textarea.style.position =
                'fixed';

            textarea.style.opacity =
                '0';

            document
                .body
                .appendChild(
                    textarea
                );

            textarea.select();

            document
                .execCommand(
                    'copy'
                );

            textarea.remove();

            showToast(
                'success',
                'Nomor invoice berhasil disalin.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPORT INFORMATION
    |--------------------------------------------------------------------------
    */

    function showSupportInformation()
    {
        showToast(
            'info',
            'Hubungi customer support dan sertakan nomor invoice agar transaksi dapat diperiksa lebih cepat.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO REFRESH
    |--------------------------------------------------------------------------
    */

    function startAutoRefresh()
    {
        if (
            ! paymentStatusFrontendData
                .shouldAutoRefresh
        )
        {
            return;
        }

        /**
         * Refresh setiap 15 detik untuk mengambil status terbaru
         * dari database setelah webhook Midtrans diproses.
         */
        autoRefreshInterval =
            setInterval(
                () => {
                    refreshPaymentStatus();
                },
                15000
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PAGE INITIALIZATION
    |--------------------------------------------------------------------------
    */

    document
        .addEventListener(
            'DOMContentLoaded',
            () => {
                if (
                    document
                        .getElementById(
                            'paymentCountdown'
                        )
                )
                {
                    updatePaymentCountdown();

                    countdownInterval =
                        setInterval(
                            updatePaymentCountdown,
                            1000
                        );
                }

                startAutoRefresh();
            }
        );

    /*
    |--------------------------------------------------------------------------
    | GLOBAL ACCESS
    |--------------------------------------------------------------------------
    */

    window.refreshPaymentStatus =
        refreshPaymentStatus;

    window.resumeMidtransPayment =
        resumeMidtransPayment;

    window.copyInvoiceCode =
        copyInvoiceCode;

    window.showSupportInformation =
        showSupportInformation;
</script>

@endsection
