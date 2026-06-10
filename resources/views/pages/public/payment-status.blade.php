@extends('layouts.public')

@section('content')

@php
    $snapToken =
        $transaction
            ->payment
            ?->provider_reference;

    $hasSnapPopup =
        $canPay
        && filled(
            $midtransClientKey
        )
        && filled(
            $snapToken
        );

    $hasPaymentRedirect =
        $canPay
        && filled(
            $transaction->payment_url
        );

    $expiresAtIso =
        $transaction
            ->expires_at
            ?->toIso8601String();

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

<section
    x-data="{
        snapToken:
            @js($snapToken),

        paymentStatusUrl:
            @js(
                route(
                    'payment.status',
                    [
                        'invoice' =>
                            $transaction->invoice_code,

                        'token' =>
                            $transaction->guest_token,
                    ]
                )
            ),

        invoiceCode:
            @js(
                $transaction->invoice_code
            ),

        expiresAt:
            @js(
                $expiresAtIso
            ),

        countdownLabel:
            '-',

        countdownFinished:
            @js($isLocallyExpired),

        timer:
            null,

        initializeCountdown() {
            this.updateCountdown();

            if (
                ! this.expiresAt
                || this.countdownFinished
            ) {
                return;
            }

            this.timer =
                window.setInterval(
                    () => {
                        this.updateCountdown();
                    },
                    1000
                );
        },

        updateCountdown() {
            if (! this.expiresAt) {
                this.countdownLabel =
                    '-';

                return;
            }

            const expiresAtTime =
                new Date(
                    this.expiresAt
                )
                    .getTime();

            const nowTime =
                new Date()
                    .getTime();

            const difference =
                Math.max(
                    expiresAtTime
                    - nowTime,
                    0
                );

            if (
                difference
                <=
                0
            ) {
                this.countdownFinished =
                    true;

                this.countdownLabel =
                    'Waktu pembayaran berakhir';

                if (
                    this.timer
                ) {
                    window.clearInterval(
                        this.timer
                    );
                }

                return;
            }

            const totalSeconds =
                Math.floor(
                    difference
                    / 1000
                );

            const hours =
                Math.floor(
                    totalSeconds
                    / 3600
                );

            const minutes =
                Math.floor(
                    (
                        totalSeconds
                        % 3600
                    )
                    / 60
                );

            const seconds =
                totalSeconds
                % 60;

            this.countdownLabel =
                `${String(hours).padStart(2, '0')}:`
                + `${String(minutes).padStart(2, '0')}:`
                + `${String(seconds).padStart(2, '0')}`;
        },

        openMidtransPopup() {
            if (
                this.countdownFinished
            ) {
                showToast(
                    'warning',
                    'Batas waktu pembayaran sudah berakhir.'
                );

                return;
            }

            if (! this.snapToken) {
                showToast(
                    'warning',
                    'Snap Token belum tersedia. Gunakan tombol pembayaran alternatif atau hubungi admin.'
                );

                return;
            }

            if (
                typeof window.snap
                ===
                'undefined'
                ||
                typeof window.snap.pay
                !==
                'function'
            ) {
                showToast(
                    'error',
                    'Popup pembayaran belum siap. Silakan refresh halaman.'
                );

                return;
            }

            window.snap.pay(
                this.snapToken,
                {
                    onSuccess:
                        () => {
                            showToast(
                                'success',
                                'Pembayaran berhasil. Status transaksi sedang diperbarui.'
                            );

                            this.reloadStatus(
                                1200
                            );
                        },

                    onPending:
                        () => {
                            showToast(
                                'info',
                                'Pembayaran masih menunggu penyelesaian.'
                            );

                            this.reloadStatus(
                                1200
                            );
                        },

                    onError:
                        () => {
                            showToast(
                                'error',
                                'Pembayaran gagal diproses.'
                            );

                            this.reloadStatus(
                                1200
                            );
                        },

                    onClose:
                        () => {
                            showToast(
                                'info',
                                'Popup pembayaran ditutup. Invoice masih dapat dibayar selama belum kedaluwarsa.'
                            );
                        }
                }
            );
        },

        reloadStatus(delay = 0) {
            window.setTimeout(
                () => {
                    window.location.href =
                        this.paymentStatusUrl;
                },
                delay
            );
        },

        async copyInvoice() {
            await this.copyText(
                this.invoiceCode,
                'Nomor invoice berhasil disalin.'
            );
        },

        async copyEmail() {
            await this.copyText(
                @js($transaction->customer_email),
                'Email invoice berhasil disalin.'
            );
        },

        async copyText(
            value,
            successMessage
        ) {
            if (
                ! navigator.clipboard
            ) {
                showToast(
                    'warning',
                    `Salin secara manual: ${value}`
                );

                return;
            }

            try {
                await navigator
                    .clipboard
                    .writeText(
                        value
                    );

                showToast(
                    'success',
                    successMessage
                );
            } catch (error) {
                showToast(
                    'warning',
                    `Salin secara manual: ${value}`
                );
            }
        }
    }"
    x-init="initializeCountdown()"
    class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

        <div>

            <span class="app-badge app-badge-violet">

                🧾 Transaction Invoice

            </span>

            <h1 class="mt-4 text-3xl font-black text-white sm:text-5xl">

                Status Pembayaran

            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">

                Simpan nomor invoice dan email transaksi agar Anda dapat
                memeriksa perkembangan pesanan kapan saja.

            </p>

        </div>

        <div class="flex flex-col gap-3 sm:flex-row">

            <button
                type="button"
                @click="reloadStatus()"
                class="app-btn app-btn-secondary">

                🔄 Refresh Status

            </button>

            <a
                href="{{ route('transaction.check') }}"
                class="app-btn app-btn-secondary">

                🔍 Cek Invoice Lain

            </a>

        </div>

    </div>

    {{-- =========================================================
        STATUS HERO
    ========================================================== --}}
    <article class="app-card mt-8 overflow-hidden">

        <div class="border-b border-white/10 bg-linear-to-br from-violet-600/30 via-indigo-800/20 to-slate-950 p-5 sm:p-7 lg:p-8">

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

        <div class="grid grid-cols-1 gap-6 p-5 sm:p-7 lg:grid-cols-[minmax(0,1fr)_340px] lg:p-8">

            {{-- =================================================
                LEFT
            ================================================== --}}
            <div class="min-w-0 space-y-6">

                {{-- =============================================
                    INVOICE CARD
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div class="min-w-0">

                            <p class="text-xs font-bold uppercase tracking-widest text-gray-500">

                                Nomor Invoice

                            </p>

                            <p class="mt-2 wrap-break-word text-xl font-black text-white">

                                {{ $transaction->invoice_code }}

                            </p>

                        </div>

                        <button
                            type="button"
                            @click="copyInvoice()"
                            class="app-btn app-btn-secondary">

                            📋 Salin Invoice

                        </button>

                    </div>

                </article>

                {{-- =============================================
                    ORDER DETAILS
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <h2 class="text-lg font-black text-white">

                                Detail Pesanan

                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-gray-500">

                                Pastikan informasi akun game sesuai dengan pesanan Anda.

                            </p>

                        </div>

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">

                            🎮

                        </div>

                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @foreach ([
                            [
                                'label' => 'Game',
                                'value' => ($transaction->game?->icon ?? '🎮').' '.($transaction->game?->name ?? '-'),
                            ],
                            [
                                'label' => 'Produk',
                                'value' => $transaction->product?->name ?? '-',
                            ],
                            [
                                'label' => 'Player ID',
                                'value' => $transaction->player_id,
                            ],
                            [
                                'label' => 'Server ID',
                                'value' => $transaction->server_id ?: '-',
                            ],
                            [
                                'label' => 'Payment Method',
                                'value' => $transaction->paymentMethod?->name ?? '-',
                            ],
                            [
                                'label' => 'Dibuat Pada',
                                'value' => $transaction->created_at->format('d M Y, H:i'),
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

                    <div class="mt-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex flex-col gap-3 min-[430px]:flex-row min-[430px]:items-center min-[430px]:justify-between">

                            <div class="min-w-0">

                                <p class="text-xs text-gray-500">

                                    Email Invoice

                                </p>

                                <p class="mt-2 wrap-break-word text-sm font-black text-gray-200">

                                    {{ $transaction->customer_email }}

                                </p>

                            </div>

                            <button
                                type="button"
                                @click="copyEmail()"
                                class="app-btn app-btn-secondary min-h-0 px-4 py-2.5 text-xs">

                                📋 Salin Email

                            </button>

                        </div>

                    </div>

                </article>

                {{-- =============================================
                    TIMELINE
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <h2 class="text-lg font-black text-white">

                                Riwayat Status

                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-gray-500">

                                Perubahan status transaksi dicatat secara berurutan.

                            </p>

                        </div>

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-cyan-500/20 bg-cyan-500/10 text-xl">

                            📜

                        </div>

                    </div>

                    <div class="mt-6 space-y-0">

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

                                        {{ $log->created_at->format('d M Y, H:i') }}

                                    </p>

                                </div>

                            </div>

                        @empty

                            <p class="text-sm text-gray-500">

                                Riwayat status belum tersedia.

                            </p>

                        @endforelse

                    </div>

                </article>

            </div>

            {{-- =================================================
                PAYMENT SUMMARY
            ================================================== --}}
            <aside class="h-fit rounded-3xl border border-white/10 bg-slate-950/65 p-5 lg:sticky lg:top-24">

                <div class="flex items-start justify-between gap-3">

                    <div>

                        <p class="app-kicker">

                            Payment Summary

                        </p>

                        <h2 class="mt-2 text-xl font-black text-white">

                            Ringkasan Pembayaran

                        </h2>

                    </div>

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-green-500/20 bg-green-500/10 text-xl">

                        💳

                    </div>

                </div>

                @if ($isMemberPrice)

                    <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                        <p class="text-sm font-black text-yellow-300">

                            💎 Harga Member Digunakan

                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">

                            Invoice ini dibuat menggunakan harga khusus member.

                        </p>

                    </div>

                @endif

                <div class="mt-5 space-y-4">

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">

                            Payment Method

                        </span>

                        <span class="max-w-40 truncate text-right font-bold text-gray-200">

                            {{ $transaction->paymentMethod?->name ?? '-' }}

                        </span>

                    </div>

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

                            <span class="max-w-36 truncate font-black text-violet-300">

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

                {{-- =============================================
                    EXPIRATION
                ============================================== --}}
                <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                    <p class="text-xs font-bold uppercase tracking-widest text-gray-500">

                        Batas Pembayaran

                    </p>

                    <p class="mt-2 text-sm font-black text-gray-200">

                        {{ $transaction->expires_at
                            ? $transaction->expires_at->format('d M Y, H:i')
                            : '-' }}

                    </p>

                    <p
                        x-text="countdownLabel"
                        :class="countdownFinished
                            ? 'text-orange-300'
                            : 'text-cyan-300'"
                        class="mt-2 text-lg font-black">
                    </p>

                </div>

                {{-- =============================================
                    PAYMENT ACTION
                ============================================== --}}
                @if ($hasSnapPopup)

                    <button
                        type="button"
                        @click="openMidtransPopup()"
                        :disabled="countdownFinished"
                        class="app-btn app-btn-primary mt-5 w-full disabled:cursor-not-allowed disabled:opacity-50">

                        Bayar Sekarang

                    </button>

                    <p class="mt-3 text-center text-xs leading-relaxed text-gray-500">

                        Pembayaran dibuka melalui popup Midtrans tanpa meninggalkan website.

                    </p>

                @elseif ($hasPaymentRedirect)

                    <a
                        href="{{ $transaction->payment_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="app-btn app-btn-primary mt-5 w-full">

                        Bayar melalui Midtrans

                    </a>

                    <p class="mt-3 text-center text-xs leading-relaxed text-gray-500">

                        Popup belum tersedia. Gunakan halaman pembayaran Midtrans sebagai fallback.

                    </p>

                @elseif ($canPay)

                    <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                        <p class="text-sm font-black text-yellow-300">

                            Payment Gateway Belum Siap

                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">

                            Invoice sudah tersimpan, tetapi Snap Token atau URL pembayaran belum tersedia.
                            Silakan hubungi administrator.

                        </p>

                    </div>

                @elseif ($effectiveStatus === \App\Models\Transaction::STATUS_EXPIRED)

                    <div class="mt-5 rounded-2xl border border-orange-500/20 bg-orange-500/10 p-4">

                        <p class="text-sm font-black text-orange-300">

                            Invoice Sudah Kedaluwarsa

                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-orange-100/70">

                            Buat transaksi baru untuk melanjutkan pembayaran.

                        </p>

                        <a
                            href="{{ route('games.index') }}"
                            class="app-btn mt-4 w-full border border-orange-500/20 bg-orange-500/10 text-orange-300 hover:bg-orange-500/20">

                            Buat Pesanan Baru

                        </a>

                    </div>

                @else

                    <div class="mt-5 rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                        <p class="text-sm font-black text-green-300">

                            Tidak Ada Pembayaran yang Perlu Dilakukan

                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-green-100/70">

                            Status invoice saat ini:
                            {{ $statusMeta['label'] }}.

                        </p>

                    </div>

                @endif

                <a
                    href="{{ route('transaction.check') }}"
                    class="app-btn app-btn-secondary mt-3 w-full">

                    🔍 Cek Transaksi Lain

                </a>

            </aside>

        </div>

    </article>

</section>

@if ($hasSnapPopup)

    <script
        type="text/javascript"
        src="{{ $midtransSnapScriptUrl }}"
        data-client-key="{{ $midtransClientKey }}">
    </script>

@endif

@endsection