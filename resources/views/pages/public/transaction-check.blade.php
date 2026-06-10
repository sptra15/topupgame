@extends('layouts.public')

@section('content')

@php
    $expiresAtIso =
        $transaction
            ?->expires_at
            ?->toIso8601String();

    $priceSnapshot =
        data_get(
            $transaction?->metadata_json,
            'price',
            []
        );

    $isMemberPrice =
        (bool) data_get(
            $priceSnapshot,
            'is_member_price',
            false
        );
@endphp

<section
    x-data="{
        invoiceCode:
            @js(
                (string) old(
                    'invoice_code',
                    $transaction?->invoice_code
                    ?? ''
                )
            ),

        expiresAt:
            @js(
                $expiresAtIso
            ),

        countdownLabel:
            '-',

        countdownFinished:
            @js(
                (bool) (
                    $isLocallyExpired
                    ?? false
                )
            ),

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

            const difference =
                Math.max(
                    new Date(
                        this.expiresAt
                    )
                        .getTime()
                    -
                    new Date()
                        .getTime(),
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

        normalizeInvoice() {
            this.invoiceCode =
                String(
                    this.invoiceCode
                    ?? ''
                )
                    .trimStart()
                    .toUpperCase();
        },

        async copyInvoice() {
            if (
                ! navigator.clipboard
            ) {
                showToast(
                    'warning',
                    `Salin invoice secara manual: ${this.invoiceCode}`
                );

                return;
            }

            try {
                await navigator
                    .clipboard
                    .writeText(
                        this.invoiceCode
                    );

                showToast(
                    'success',
                    'Nomor invoice berhasil disalin.'
                );
            } catch (error) {
                showToast(
                    'warning',
                    `Salin invoice secara manual: ${this.invoiceCode}`
                );
            }
        }
    }"
    x-init="initializeCountdown()"
    class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

    {{-- =========================================================
        HERO
    ========================================================== --}}
    <div class="text-center">

        <span class="app-badge app-badge-violet">

            🔍 Transaction Checker

        </span>

        <h1 class="mt-5 text-3xl font-black text-white sm:text-5xl">

            Cek Status Transaksi

        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">

            Masukkan nomor invoice dan email yang digunakan ketika melakukan top up.
            Guest tetap dapat memeriksa status tanpa login.

        </p>

    </div>

    {{-- =========================================================
        SEARCH FORM
    ========================================================== --}}
    <form
        action="{{ route('transaction.search') }}"
        method="POST"
        class="app-card mx-auto mt-8 max-w-2xl p-5 sm:p-6">

        @csrf

        <div>

            <label
                for="invoice_code"
                class="app-label">

                Nomor Invoice

                <span class="text-red-400">
                    *
                </span>

            </label>

            <input
                id="invoice_code"
                x-model="invoiceCode"
                @input="normalizeInvoice()"
                name="invoice_code"
                type="text"
                required
                autocomplete="off"
                placeholder="Contoh: INV-20260610-ABC12345"
                class="app-input mt-3 uppercase">

            @error('invoice_code')

                <p class="mt-2 text-xs leading-relaxed text-red-400">

                    ⚠️ {{ $message }}

                </p>

            @enderror

        </div>

        <div class="mt-5">

            <label
                for="customer_email"
                class="app-label">

                Email Transaksi

                <span class="text-red-400">
                    *
                </span>

            </label>

            <input
                id="customer_email"
                name="customer_email"
                type="email"
                value="{{ old(
                    'customer_email',
                    $transaction?->customer_email
                    ?? ''
                ) }}"
                required
                autocomplete="email"
                placeholder="contoh@email.com"
                class="app-input mt-3">

            @error('customer_email')

                <p class="mt-2 text-xs leading-relaxed text-red-400">

                    ⚠️ {{ $message }}

                </p>

            @enderror

        </div>

        <button
            type="submit"
            class="app-btn app-btn-primary mt-6 w-full">

            🔍 Cari Transaksi

        </button>

        <p class="mt-4 text-center text-xs leading-relaxed text-gray-500">

            Data transaksi hanya tampil jika invoice dan email sesuai.

        </p>

    </form>

    {{-- =========================================================
        NOT FOUND
    ========================================================== --}}
    @if (
        ($notFound ?? false)
        && ! $transaction
    )

        <article class="mx-auto mt-8 max-w-2xl rounded-3xl border border-red-500/20 bg-red-500/10 p-6 text-center">

            <div class="text-4xl">

                ❌

            </div>

            <h2 class="mt-4 text-xl font-black text-red-200">

                Transaksi Tidak Ditemukan

            </h2>

            <p class="mt-3 text-sm leading-relaxed text-red-100/80">

                Periksa kembali nomor invoice dan email transaksi.
                Pastikan tidak terdapat kesalahan penulisan.

            </p>

        </article>

    @endif

    {{-- =========================================================
        RESULT
    ========================================================== --}}
    @if ($transaction)

        <article class="app-card mt-8 overflow-hidden">

            {{-- =================================================
                RESULT HEADER
            ================================================== --}}
            <div class="border-b border-white/10 bg-linear-to-br from-violet-600/25 via-indigo-800/15 to-slate-950 p-5 sm:p-7">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="min-w-0">

                        <p class="app-kicker">

                            Transaction Result

                        </p>

                        <h2 class="mt-2 wrap-break-word text-xl font-black text-white sm:text-2xl">

                            {{ $transaction->invoice_code }}

                        </h2>

                    </div>

                    <span class="w-fit rounded-full border px-4 py-2 text-xs font-black {{ $statusMeta['class'] }}">

                        {{ $statusMeta['icon'] }}
                        {{ $statusMeta['label'] }}

                    </span>

                </div>

                <p class="mt-4 max-w-3xl text-sm leading-relaxed text-gray-400">

                    {{ $statusMeta['description'] }}

                </p>

            </div>

            <div class="grid grid-cols-1 gap-6 p-5 sm:p-7 lg:grid-cols-[minmax(0,1fr)_320px]">

                {{-- =============================================
                    DETAILS
                ============================================== --}}
                <div class="min-w-0 space-y-6">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <h3 class="text-lg font-black text-white">

                                    Detail Pesanan

                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-500">

                                    Informasi produk dan akun game tujuan.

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

                    </article>

                    {{-- =========================================
                        TIMELINE
                    ========================================== --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="text-lg font-black text-white">

                            Riwayat Status

                        </h3>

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

                {{-- =============================================
                    SUMMARY
                ============================================== --}}
                <aside class="h-fit rounded-3xl border border-white/10 bg-slate-950/65 p-5 lg:sticky lg:top-24">

                    <div class="flex items-start justify-between gap-3">

                        <div>

                            <p class="app-kicker">

                                Payment Summary

                            </p>

                            <h3 class="mt-2 text-lg font-black text-white">

                                Ringkasan Pembayaran

                            </h3>

                        </div>

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-green-500/20 bg-green-500/10 text-xl">

                            💳

                        </div>

                    </div>

                    @if ($isMemberPrice)

                        <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                            <p class="text-sm font-black text-yellow-300">

                                💎 Harga Member

                            </p>

                            <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">

                                Invoice memakai harga khusus member.

                            </p>

                        </div>

                    @endif

                    <div class="mt-5 space-y-4">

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

                    <div class="mt-5 flex flex-col gap-3">

                        <button
                            type="button"
                            @click="copyInvoice()"
                            class="app-btn app-btn-secondary">

                            📋 Salin Invoice

                        </button>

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

                        @elseif (
                            $effectiveStatus
                            ===
                            \App\Models\Transaction::STATUS_EXPIRED
                        )

                            <a
                                href="{{ route('games.index') }}"
                                class="app-btn border border-orange-500/20 bg-orange-500/10 text-orange-300 hover:bg-orange-500/20">

                                Buat Pesanan Baru

                            </a>

                        @endif

                    </div>

                </aside>

            </div>

        </article>

    @endif

</section>

@endsection