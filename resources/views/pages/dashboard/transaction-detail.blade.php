@extends('layouts.dashboard')

@section('content')

@php
    $priceSnapshot =
        data_get(
            $transaction->metadata_json,
            'price',
            []
        );

    $isMemberPrice =
        (bool) data_get(
            $priceSnapshot,
            'is_member_price',
            false
        );

    $priceType =
        data_get(
            $priceSnapshot,
            'price_type',
            'regular'
        );
@endphp

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <a
                href="{{ route('dashboard.transactions') }}"
                class="inline-flex items-center gap-2 text-sm font-black text-violet-300 transition hover:text-violet-200">

                ← Kembali ke Riwayat

            </a>

            <p class="app-kicker mt-5">
                Transaction Detail
            </p>

            <h1 class="app-title mt-3">
                Detail Transaksi
            </h1>

            <p class="app-description mt-3">
                Periksa informasi pesanan, rincian pembayaran, dan histori status transaksi.
            </p>

        </div>

        <div class="app-page-header-actions">

            @if ($canPay)

                <a
                    href="{{ route(
                        'payment.status',
                        [
                            'invoice' =>
                                $transaction->invoice_code,

                            'token' =>
                                $transaction->guest_token,
                        ]
                    ) }}"
                    class="app-btn app-btn-primary">

                    💳 Lanjutkan Pembayaran

                </a>

            @endif

        </div>

    </div>

    {{-- =========================================================
        STATUS HERO
    ========================================================== --}}
    <article class="app-card overflow-hidden">

        <div class="border-b border-white/10 bg-linear-to-br from-violet-600/25 via-indigo-800/15 to-slate-950 p-5 sm:p-7">

            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">

                <div class="flex items-start gap-4">

                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-white/5 text-3xl">

                        {{ $statusMeta['icon'] }}

                    </div>

                    <div>

                        <p class="app-kicker">
                            Transaction Status
                        </p>

                        <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">

                            {{ $statusMeta['label'] }}

                        </h2>

                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400">

                            {{ $statusMeta['description'] }}

                        </p>

                    </div>

                </div>

                <span class="w-fit rounded-full border px-4 py-2 text-xs font-black {{ $statusMeta['class'] }}">

                    {{ strtoupper(
                        $effectiveStatus
                    ) }}

                </span>

            </div>

        </div>

        <div class="grid grid-cols-1 gap-6 p-5 sm:p-7 lg:grid-cols-[minmax(0,1fr)_340px]">

            {{-- =================================================
                LEFT DETAILS
            ================================================== --}}
            <div class="min-w-0 space-y-6">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <h2 class="text-lg font-black text-white">
                                Informasi Pesanan
                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                                Data akun tujuan dan produk yang dibeli.
                            </p>

                        </div>

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">
                            🎮
                        </div>

                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @foreach ([
                            [
                                'label' =>
                                    'Nomor Invoice',

                                'value' =>
                                    $transaction->invoice_code,
                            ],
                            [
                                'label' =>
                                    'Game',

                                'value' =>
                                    ($transaction->game?->icon ?? '🎮')
                                    .' '
                                    .($transaction->game?->name ?? '-'),
                            ],
                            [
                                'label' =>
                                    'Produk',

                                'value' =>
                                    $transaction->product?->name
                                    ?? '-',
                            ],
                            [
                                'label' =>
                                    'Player ID',

                                'value' =>
                                    $transaction->player_id,
                            ],
                            [
                                'label' =>
                                    'Server ID',

                                'value' =>
                                    $transaction->server_id
                                    ?: '-',
                            ],
                            [
                                'label' =>
                                    'Email Invoice',

                                'value' =>
                                    $transaction->customer_email,
                            ],
                            [
                                'label' =>
                                    'Metode Pembayaran',

                                'value' =>
                                    $transaction->paymentMethod?->name
                                    ?? '-',
                            ],
                            [
                                'label' =>
                                    'Dibuat Pada',

                                'value' =>
                                    $transaction->created_at->format(
                                        'd M Y, H:i'
                                    ),
                            ],
                        ] as $detail)

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-xs text-gray-500">

                                    {{ $detail['label'] }}

                                </p>

                                <p class="mt-2 wrap-break-word text-sm font-black text-gray-200">

                                    {{ $detail['value'] }}

                                </p>

                            </div>

                        @endforeach

                    </div>

                </article>

                {{-- =============================================
                    STATUS TIMELINE
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <h2 class="text-lg font-black text-white">
                        Histori Status
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        Setiap perubahan transaksi dicatat secara berurutan.
                    </p>

                    <div class="mt-6">

                        @forelse ($transaction->logs as $log)

                            <div class="relative flex gap-4 pb-6 last:pb-0">

                                @if (! $loop->last)

                                    <div class="absolute left-[0.39rem] top-4 h-full w-px bg-white/10">
                                    </div>

                                @endif

                                <div class="relative mt-1.5 h-3.5 w-3.5 shrink-0 rounded-full border border-violet-400/40 bg-violet-500">
                                </div>

                                <div class="min-w-0">

                                    <p class="wrap-break-word text-sm font-black text-white">

                                        {{ ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $log->event
                                            )
                                        ) }}

                                    </p>

                                    <p class="mt-1 text-sm leading-relaxed text-gray-500">

                                        {{ $log->message }}

                                    </p>

                                    <p class="mt-2 text-xs font-bold text-violet-300">

                                        {{ $log->created_at->format(
                                            'd M Y, H:i'
                                        ) }}

                                    </p>

                                </div>

                            </div>

                        @empty

                            <p class="text-sm text-gray-500">
                                Histori status belum tersedia.
                            </p>

                        @endforelse

                    </div>

                </article>

            </div>

            {{-- =================================================
                PAYMENT SUMMARY
            ================================================== --}}
            <aside class="h-fit rounded-3xl border border-white/10 bg-slate-950/65 p-5 lg:sticky lg:top-24">

                <p class="app-kicker">
                    Payment Summary
                </p>

                <h2 class="mt-2 text-xl font-black text-white">
                    Ringkasan Pembayaran
                </h2>

                @if ($isMemberPrice)

                    <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                        <p class="text-sm font-black text-yellow-300">
                            💎 Harga Member Digunakan
                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">
                            Transaksi ini memakai harga khusus akun member.
                        </p>

                    </div>

                @endif

                <div class="mt-5 space-y-4">

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Jenis Harga
                        </span>

                        <span class="font-bold {{ $isMemberPrice
                            ? 'text-yellow-300'
                            : 'text-gray-200' }}">

                            {{ $isMemberPrice
                                ? 'Member'
                                : ucfirst(
                                    (string) $priceType
                                ) }}

                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Subtotal
                        </span>

                        <span class="font-bold text-gray-200">

                            Rp {{ number_format(
                                (float) $transaction->subtotal,
                                0,
                                ',',
                                '.'
                            ) }}

                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Biaya Admin
                        </span>

                        <span class="font-bold text-gray-200">

                            Rp {{ number_format(
                                (float) $transaction->admin_fee,
                                0,
                                ',',
                                '.'
                            ) }}

                        </span>

                    </div>

                    @if (
                        (float) $transaction->discount_amount
                        >
                        0
                    )

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Diskon Voucher
                            </span>

                            <span class="font-black text-green-400">

                                - Rp {{ number_format(
                                    (float) $transaction->discount_amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>

                    @endif

                    @if ($transaction->voucher_code)

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Voucher
                            </span>

                            <span class="max-w-32 truncate font-black text-violet-300">

                                {{ $transaction->voucher_code }}

                            </span>

                        </div>

                    @endif

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-center justify-between gap-4">

                            <span class="font-semibold text-gray-300">
                                Total
                            </span>

                            <span class="text-lg font-black text-green-400">

                                Rp {{ number_format(
                                    (float) $transaction->total_price,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>

                    </div>

                </div>

                @if ($transaction->expires_at)

                    <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs font-bold uppercase tracking-widest text-gray-500">
                            Batas Pembayaran
                        </p>

                        <p class="mt-2 text-sm font-black text-gray-200">

                            {{ $transaction->expires_at->format(
                                'd M Y, H:i'
                            ) }}

                        </p>

                    </div>

                @endif

                @if ($canPay)

                    <a
                        href="{{ route(
                            'payment.status',
                            [
                                'invoice' =>
                                    $transaction->invoice_code,

                                'token' =>
                                    $transaction->guest_token,
                            ]
                        ) }}"
                        class="app-btn app-btn-primary mt-5 w-full">

                        💳 Lanjutkan Pembayaran

                    </a>

                @elseif (
                    $effectiveStatus
                    ===
                    \App\Models\Transaction::STATUS_EXPIRED
                )

                    <a
                        href="{{ route('games.index') }}"
                        class="app-btn mt-5 w-full border border-orange-500/20 bg-orange-500/10 text-orange-300 hover:bg-orange-500/20">

                        Buat Pesanan Baru

                    </a>

                @endif

            </aside>

        </div>

    </article>

    @include('pages.dashboard.partials.transaction-testimonial')

</section>

@endsection
