@extends('layouts.dashboard')

@section('content')

@php
    /**
     * Tentukan kondisi invoice untuk tampilan.
     */
    $isPending =
        $walletDeposit->isPending();

    $isPaid =
        $walletDeposit->isPaid();

    $isExpired =
        $walletDeposit->isExpired();

    $isCancelled =
        $walletDeposit->isCancelled();

    $isFailed =
        $walletDeposit->isFailed();

    $isRefunded =
        $walletDeposit->isRefunded();

    /**
     * Payload invoice yang aman dikirim ke Alpine.js.
     *
     * Server Key Midtrans tidak pernah dikirim ke browser.
     */
    $walletDepositPayload = [
        'invoice_code' =>
            $walletDeposit->invoice_code,

        'amount' =>
            (float) $walletDeposit->amount,

        'amount_label' =>
            $walletDeposit->amountLabel(),

        'status' =>
            $walletDeposit->status,

        'status_label' =>
            $walletDeposit->statusLabel(),

        'snap_token' =>
            $canPay
                ? $walletDeposit->snap_token
                : null,

        'payment_url' =>
            $walletDeposit->payment_url,

        'expires_at' =>
            $walletDeposit->expires_at
                ? $walletDeposit
                    ->expires_at
                    ->toIso8601String()
                : null,
    ];
@endphp

<section
    x-data="{
        invoice:
            @js($walletDepositPayload),

        canPay:
            @js($canPay),

        snapScriptUrl:
            @js($midtransSnapScriptUrl),

        midtransClientKey:
            @js($midtransClientKey),

        paymentConfigError:
            @js($paymentConfigError),

        snapReady:
            false,

        snapLoading:
            false,

        paymentOpening:
            false,

        countdown:
            '',

        countdownInterval:
            null,

        init() {
            this.startCountdown();

            if (
                this.canPay
                &&
                this.snapScriptUrl
                &&
                this.midtransClientKey
                &&
                this.invoice.snap_token
            ) {
                this.loadSnapScript();
            }
        },

        destroy() {
            if (this.countdownInterval) {
                clearInterval(
                    this.countdownInterval
                );
            }
        },

        /**
         * Memuat Snap JS secara dinamis.
         *
         * Halaman invoice lama yang sudah paid atau expired tidak perlu
         * memuat library pembayaran lagi.
         */
        loadSnapScript() {
            if (
                window.snap
                &&
                typeof window.snap.pay
                ===
                'function'
            ) {
                this.snapReady =
                    true;

                return;
            }

            const existingScript =
                document.getElementById(
                    'midtrans-snap-script'
                );

            if (existingScript) {
                existingScript.addEventListener(
                    'load',
                    () => {
                        this.snapReady =
                            true;
                    }
                );

                return;
            }

            this.snapLoading =
                true;

            const script =
                document.createElement(
                    'script'
                );

            script.id =
                'midtrans-snap-script';

            script.src =
                this.snapScriptUrl;

            script.setAttribute(
                'data-client-key',
                this.midtransClientKey
            );

            script.onload =
                () => {
                    this.snapReady =
                        true;

                    this.snapLoading =
                        false;
                };

            script.onerror =
                () => {
                    this.snapReady =
                        false;

                    this.snapLoading =
                        false;

                    this.notify(
                        'error',
                        'Gagal Memuat Pembayaran',
                        'Snap Midtrans belum dapat dimuat. Gunakan payment URL fallback atau coba refresh halaman.'
                    );
                };

            document
                .head
                .appendChild(
                    script
                );
        },

        /**
         * Membuka popup Snap Midtrans.
         */
        payNow() {
            if (! this.canPay) {
                this.notify(
                    'warning',
                    'Invoice Tidak Dapat Dibayar',
                    'Invoice ini sudah tidak tersedia untuk pembayaran.'
                );

                return;
            }

            if (
                ! this.snapReady
                ||
                ! window.snap
                ||
                typeof window.snap.pay
                !==
                'function'
            ) {
                this.notify(
                    'warning',
                    'Pembayaran Belum Siap',
                    'Snap Midtrans masih dimuat. Tunggu beberapa saat atau gunakan payment URL fallback.'
                );

                return;
            }

            if (! this.invoice.snap_token) {
                this.notify(
                    'error',
                    'Snap Token Tidak Tersedia',
                    'Token pembayaran belum tersedia. Silakan refresh halaman atau buat invoice deposit baru.'
                );

                return;
            }

            this.paymentOpening =
                true;

            window.snap.pay(
                this.invoice.snap_token,
                {
                    onSuccess:
                        (result) => {
                            this.paymentOpening =
                                false;

                            this.notify(
                                'success',
                                'Pembayaran Berhasil',
                                'Pembayaran deposit berhasil dikirim. Saldo akan diperbarui setelah webhook Midtrans diverifikasi.',
                                true
                            );
                        },

                    onPending:
                        (result) => {
                            this.paymentOpening =
                                false;

                            this.notify(
                                'info',
                                'Menunggu Pembayaran',
                                'Instruksi pembayaran sudah dibuat. Selesaikan pembayaran sebelum batas waktu invoice.',
                                true
                            );
                        },

                    onError:
                        (result) => {
                            this.paymentOpening =
                                false;

                            this.notify(
                                'error',
                                'Pembayaran Gagal',
                                'Midtrans tidak dapat memproses pembayaran. Coba kembali atau gunakan metode pembayaran lain.',
                                true
                            );
                        },

                    onClose:
                        () => {
                            this.paymentOpening =
                                false;

                            this.notify(
                                'info',
                                'Popup Pembayaran Ditutup',
                                'Invoice masih tersimpan. Anda dapat membuka popup kembali selama invoice belum kedaluwarsa.'
                            );
                        }
                }
            );
        },

        /**
         * Menampilkan SweetAlert jika library tersedia.
         *
         * Fallback:
         * - showToast() dari app.js
         * - alert() bawaan browser
         */
        notify(
            icon,
            title,
            text,
            reloadAfter = false
        ) {
            if (
                window.Swal
                &&
                typeof window.Swal.fire
                ===
                'function'
            ) {
                window.Swal
                    .fire({
                        icon:
                            icon,

                        title:
                            title,

                        text:
                            text,

                        confirmButtonText:
                            'Oke',

                        background:
                            '#0f172a',

                        color:
                            '#ffffff',

                        confirmButtonColor:
                            '#7c3aed'
                    })
                    .then(
                        () => {
                            if (reloadAfter) {
                                window
                                    .location
                                    .reload();
                            }
                        }
                    );

                return;
            }

            if (
                typeof window.showToast
                ===
                'function'
            ) {
                window.showToast(
                    icon === 'error'
                        ? 'error'
                        : (
                            icon === 'warning'
                                ? 'warning'
                                : (
                                    icon === 'success'
                                        ? 'success'
                                        : 'info'
                                )
                        ),
                    `${title}: ${text}`
                );

                if (reloadAfter) {
                    setTimeout(
                        () => {
                            window
                                .location
                                .reload();
                        },
                        1600
                    );
                }

                return;
            }

            window.alert(
                `${title}\n\n${text}`
            );

            if (reloadAfter) {
                window
                    .location
                    .reload();
            }
        },

        /**
         * Countdown batas pembayaran invoice.
         */
        startCountdown() {
            if (! this.invoice.expires_at) {
                this.countdown =
                    'Tanpa batas waktu';

                return;
            }

            const updateCountdown =
                () => {
                    const expiresAt =
                        new Date(
                            this.invoice.expires_at
                        )
                            .getTime();

                    const distance =
                        expiresAt
                        -
                        Date.now();

                    if (distance <= 0) {
                        this.countdown =
                            'Invoice telah kedaluwarsa';

                        this.canPay =
                            false;

                        if (this.countdownInterval) {
                            clearInterval(
                                this.countdownInterval
                            );
                        }

                        return;
                    }

                    const hours =
                        Math.floor(
                            distance
                            /
                            (
                                1000
                                *
                                60
                                *
                                60
                            )
                        );

                    const minutes =
                        Math.floor(
                            (
                                distance
                                %
                                (
                                    1000
                                    *
                                    60
                                    *
                                    60
                                )
                            )
                            /
                            (
                                1000
                                *
                                60
                            )
                        );

                    const seconds =
                        Math.floor(
                            (
                                distance
                                %
                                (
                                    1000
                                    *
                                    60
                                )
                            )
                            /
                            1000
                        );

                    this.countdown =
                        `${hours} jam ${minutes} menit ${seconds} detik`;
                };

            updateCountdown();

            this.countdownInterval =
                setInterval(
                    updateCountdown,
                    1000
                );
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Wallet Deposit Invoice
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Detail Deposit Wallet
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Periksa invoice deposit saldo dan selesaikan pembayaran melalui
                popup Midtrans tanpa meninggalkan website.
            </p>

        </div>

        <div class="flex flex-col gap-3 min-[420px]:flex-row">

            <a
                href="{{ route('dashboard.wallet') }}"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-center text-sm font-black text-white transition hover:bg-white/10">

                ← Kembali ke Wallet

            </a>

            <button
                type="button"
                onclick="window.location.reload()"
                class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-5 py-3.5 text-sm font-black text-violet-300 transition hover:bg-violet-500/20">

                🔄 Refresh Status

            </button>

        </div>

    </div>

    {{-- =========================================================
        SUPER ADMIN PREVIEW NOTICE
    ========================================================== --}}
    @if ($isSuperAdminPreview)

        <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

            <div class="flex items-start gap-3">

                <div class="text-xl">
                    👁️
                </div>

                <div>

                    <h2 class="font-black text-violet-200">
                        Mode Preview Super Admin
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-violet-100/70">
                        Pembayaran deposit wallet dinonaktifkan dalam mode preview.
                        Gunakan akun customer biasa untuk menguji pembayaran Midtrans.
                    </p>

                </div>

            </div>

        </article>

    @endif

    {{-- =========================================================
        STATUS HERO
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-7">

        <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-violet-500/10 blur-3xl">
        </div>

        <div class="relative flex flex-col gap-5 md:flex-row md:items-center md:justify-between">

            <div>

                <p class="text-xs font-black uppercase tracking-widest text-gray-500">
                    Status Invoice
                </p>

                <div class="mt-3 flex flex-wrap items-center gap-3">

                    <span class="text-3xl">
                        {{ $walletDeposit->statusIcon() }}
                    </span>

                    <h2 class="text-2xl font-black text-white sm:text-3xl">
                        {{ $walletDeposit->statusLabel() }}
                    </h2>

                </div>

                <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400">

                    @if ($isPaid)

                        Pembayaran telah berhasil diverifikasi dan saldo wallet sudah ditambahkan ke akun Anda.

                    @elseif ($isPending && ! $isExpired)

                        Invoice berhasil dibuat. Selesaikan pembayaran sebelum batas waktu berakhir.

                    @elseif ($isExpired)

                        Batas waktu pembayaran invoice telah berakhir. Silakan buat invoice deposit baru.

                    @elseif ($isCancelled)

                        Pembayaran invoice telah dibatalkan. Anda dapat membuat invoice deposit baru.

                    @elseif ($isFailed)

                        Pembayaran gagal diproses. Silakan mencoba kembali menggunakan invoice baru.

                    @elseif ($isRefunded)

                        Refund terdeteksi. Tim administrator akan meninjau mutasi saldo wallet Anda.

                    @else

                        Status invoice sedang diperbarui. Gunakan tombol refresh untuk memeriksa status terbaru.

                    @endif

                </p>

            </div>

            <span class="w-fit rounded-full border px-4 py-2 text-xs font-black uppercase {{ $walletDeposit->statusClass() }}">

                {{ $walletDeposit->statusIcon() }}
                {{ $walletDeposit->statusLabel() }}

            </span>

        </div>

    </article>

    {{-- =========================================================
        INVOICE AND PAYMENT SUMMARY
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">

        {{-- =====================================================
            LEFT CONTENT
        ====================================================== --}}
        <div class="space-y-5">

            {{-- =================================================
                INVOICE INFORMATION
            ================================================== --}}
            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

                <div class="flex flex-col gap-3 border-b border-white/10 pb-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                            Invoice Information
                        </p>

                        <h2 class="mt-2 text-xl font-black text-white">
                            Informasi Deposit
                        </h2>

                    </div>

                    <span class="w-fit rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1.5 text-xs font-black text-cyan-300">

                        WALLET DEPOSIT

                    </span>

                </div>

                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Kode Invoice
                        </p>

                        <p class="mt-2 wrap-break-word text-sm font-black text-violet-300">

                            {{ $walletDeposit->invoice_code }}

                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Nominal Deposit
                        </p>

                        <p class="mt-2 text-lg font-black text-green-400">

                            {{ $walletDeposit->amountLabel() }}

                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Metode Pembayaran
                        </p>

                        <p class="mt-2 wrap-break-word text-sm font-black text-white">

                            {{ $walletDeposit->paymentTypeLabel() }}

                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Midtrans Transaction ID
                        </p>

                        <p class="mt-2 wrap-break-word text-sm font-black text-white">

                            {{ $walletDeposit->midtrans_transaction_id
                                ?: 'Belum tersedia' }}

                        </p>

                    </div>

                </div>

            </article>

            {{-- =================================================
                TIMELINE
            ================================================== --}}
            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

                <p class="text-xs font-black uppercase tracking-widest text-yellow-300">
                    Deposit Timeline
                </p>

                <h2 class="mt-2 text-xl font-black text-white">
                    Timeline Invoice
                </h2>

                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">

                    @foreach ([
                        [
                            'icon' =>
                                '🧾',

                            'label' =>
                                'Invoice Dibuat',

                            'value' =>
                                $walletDeposit
                                    ->created_at
                                    ->format(
                                        'd M Y, H:i'
                                    ),
                        ],
                        [
                            'icon' =>
                                '⌛',

                            'label' =>
                                'Batas Pembayaran',

                            'value' =>
                                $walletDeposit->expires_at
                                    ? $walletDeposit
                                        ->expires_at
                                        ->format(
                                            'd M Y, H:i'
                                        )
                                    : '-',
                        ],
                        [
                            'icon' =>
                                '💳',

                            'label' =>
                                'Pembayaran Diterima',

                            'value' =>
                                $walletDeposit->paid_at
                                    ? $walletDeposit
                                        ->paid_at
                                        ->format(
                                            'd M Y, H:i'
                                        )
                                    : '-',
                        ],
                        [
                            'icon' =>
                                '💰',

                            'label' =>
                                'Saldo Dikreditkan',

                            'value' =>
                                $walletDeposit->credited_at
                                    ? $walletDeposit
                                        ->credited_at
                                        ->format(
                                            'd M Y, H:i'
                                        )
                                    : '-',
                        ],
                    ] as $timeline)

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                            <div class="text-lg">
                                {{ $timeline['icon'] }}
                            </div>

                            <p class="mt-3 text-xs text-gray-500">
                                {{ $timeline['label'] }}
                            </p>

                            <p class="mt-2 wrap-break-word text-sm font-black text-gray-200">
                                {{ $timeline['value'] }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </article>

            {{-- =================================================
                WALLET TRANSACTION RESULT
            ================================================== --}}
            @if ($walletDeposit->walletTransaction)

                <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5 sm:p-6">

                    <div class="flex items-start gap-3">

                        <div class="text-xl">
                            ✅
                        </div>

                        <div>

                            <h2 class="font-black text-green-200">
                                Saldo Wallet Berhasil Ditambahkan
                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-green-100/70">
                                Mutasi saldo berhasil dibuat. Saldo wallet akun Anda
                                telah diperbarui secara otomatis.
                            </p>

                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                                <div class="rounded-2xl border border-green-500/20 bg-black/10 p-4">

                                    <p class="text-xs text-green-100/60">
                                        Saldo Sebelum
                                    </p>

                                    <p class="mt-2 font-black text-green-100">

                                        Rp {{ number_format(
                                            (float) $walletDeposit
                                                ->walletTransaction
                                                ->balance_before,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </p>

                                </div>

                                <div class="rounded-2xl border border-green-500/20 bg-black/10 p-4">

                                    <p class="text-xs text-green-100/60">
                                        Saldo Setelah
                                    </p>

                                    <p class="mt-2 font-black text-green-100">

                                        Rp {{ number_format(
                                            (float) $walletDeposit
                                                ->walletTransaction
                                                ->balance_after,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </article>

            @endif

        </div>

        {{-- =====================================================
            RIGHT PAYMENT CARD
        ====================================================== --}}
        <aside class="h-fit rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

            <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                Payment Summary
            </p>

            <h2 class="mt-2 text-xl font-black text-white">
                Ringkasan Pembayaran
            </h2>

            <div class="mt-5 space-y-4">

                <div class="flex items-center justify-between gap-4 text-sm">

                    <span class="text-gray-500">
                        Jenis Transaksi
                    </span>

                    <span class="text-right font-black text-gray-200">
                        Deposit Wallet
                    </span>

                </div>

                <div class="flex items-center justify-between gap-4 text-sm">

                    <span class="text-gray-500">
                        Nominal
                    </span>

                    <span class="text-right font-black text-green-400">
                        {{ $walletDeposit->amountLabel() }}
                    </span>

                </div>

                <div class="flex items-center justify-between gap-4 text-sm">

                    <span class="text-gray-500">
                        Biaya Admin
                    </span>

                    <span class="text-right font-black text-gray-200">
                        Mengikuti Midtrans
                    </span>

                </div>

                <div class="border-t border-white/10 pt-4">

                    <div class="flex items-center justify-between gap-4">

                        <span class="text-sm font-black text-gray-300">
                            Total Deposit
                        </span>

                        <span class="text-right text-xl font-black text-white">
                            {{ $walletDeposit->amountLabel() }}
                        </span>

                    </div>

                </div>

            </div>

            {{-- =================================================
                COUNTDOWN
            ================================================== --}}
            @if ($isPending && ! $isExpired)

                <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-xs font-black uppercase tracking-widest text-yellow-300">
                        Sisa Waktu Pembayaran
                    </p>

                    <p
                        x-text="countdown"
                        class="mt-2 wrap-break-word text-sm font-black text-yellow-100">
                    </p>

                </div>

            @endif

            {{-- =================================================
                PAYMENT CONFIG ERROR
            ================================================== --}}
            @if ($paymentConfigError)

                <div class="mt-5 rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

                    <p class="text-xs font-black text-red-300">
                        ❌ Pembayaran Belum Dapat Dimuat
                    </p>

                    <p class="mt-2 text-xs leading-relaxed text-red-100/70">
                        {{ $paymentConfigError }}
                    </p>

                </div>

            @endif

            {{-- =================================================
                ACTIONS
            ================================================== --}}
            <div class="mt-5 space-y-3">

                @if ($canPay)

                    <button
                        type="button"
                        @click="payNow()"
                        :disabled="! snapReady || paymentOpening"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-violet-600 px-5 py-4 text-sm font-black text-white transition hover:bg-violet-700 disabled:cursor-not-allowed disabled:opacity-50">

                        <span
                            x-show="! snapLoading && ! paymentOpening">
                            💳
                        </span>

                        <span
                            x-show="snapLoading || paymentOpening"
                            class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white">
                        </span>

                        <span
                            x-show="snapLoading">
                            Memuat Midtrans...
                        </span>

                        <span
                            x-show="paymentOpening">
                            Membuka Pembayaran...
                        </span>

                        <span
                            x-show="! snapLoading && ! paymentOpening">
                            Bayar Sekarang
                        </span>

                    </button>

                    @if ($walletDeposit->payment_url)

                        <a
                            href="{{ $walletDeposit->payment_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-4 text-center text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">

                            ↗ Buka Payment URL Fallback

                        </a>

                    @endif

                @elseif ($isPaid)

                    <a
                        href="{{ route('dashboard.wallet') }}"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-green-600 px-5 py-4 text-center text-sm font-black text-white transition hover:bg-green-700">

                        💰 Lihat Saldo Wallet

                    </a>

                @else

                    <a
                        href="{{ route('dashboard.wallet') }}"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl bg-violet-600 px-5 py-4 text-center text-sm font-black text-white transition hover:bg-violet-700">

                        ＋ Buat Deposit Baru

                    </a>

                @endif

            </div>

            {{-- =================================================
                SECURITY NOTE
            ================================================== --}}
            <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                <p class="text-xs font-black text-gray-300">
                    🔐 Pembayaran Aman
                </p>

                <p class="mt-2 text-xs leading-relaxed text-gray-500">
                    Saldo hanya ditambahkan setelah server menerima webhook Midtrans
                    yang memiliki signature valid. Popup ditampilkan langsung melalui
                    Snap JS resmi Midtrans.
                </p>

            </div>

        </aside>

    </div>

</section>

@endsection
