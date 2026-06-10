@extends('layouts.public')

@section('content')

<div
    x-data="{
        products: @js($products),
        payments: @js($payments),
        game: @js($game),

        selectedProductId:
            @js((string) old('product_id', '')),

        selectedPaymentId:
            @js((string) old('payment_method_id', '')),

        playerId:
            @js((string) old('player_id', '')),

        serverId:
            @js((string) old('server_id', '')),

        customerEmail:
            @js(
                (string) old(
                    'customer_email',
                    auth()->user()?->email ?? ''
                )
            ),

        voucherCode:
            @js((string) old('voucher_code', '')),

        voucherApplied: false,
        voucherLoading: false,
        voucherDiscount: 0,
        voucherMessage: '',

        summaryOpen: false,
        checkoutLoading: false,

        /**
         * Mengambil produk yang sedang dipilih.
         */
        selectedProduct() {
            return this.products.find(
                (product) =>
                    String(product.id)
                    ===
                    String(this.selectedProductId)
            ) ?? null;
        },

        /**
         * Mengambil metode pembayaran yang sedang dipilih.
         */
        selectedPayment() {
            return this.payments.find(
                (payment) =>
                    String(payment.id)
                    ===
                    String(this.selectedPaymentId)
            ) ?? null;
        },

        /**
         * Harga produk terpilih.
         */
        subtotal() {
            return Number(
                this.selectedProduct()?.price
                ?? 0
            );
        },

        /**
         * Harga regular sebelum diskon member.
         */
        regularPrice() {
            return Number(
                this.selectedProduct()?.regularPrice
                ?? this.subtotal()
            );
        },

        /**
         * Apakah produk terpilih menggunakan harga member.
         */
        isMemberPrice() {
            return Boolean(
                this.selectedProduct()?.isMemberPrice
                ?? false
            );
        },

        /**
         * Jumlah penghematan karena harga member.
         */
        memberSaving() {
            return Number(
                this.selectedProduct()?.memberSaving
                ?? 0
            );
        },

        /**
         * Diskon voucher yang sudah diverifikasi.
         */
        discount() {
            return this.voucherApplied
                ? Number(
                    this.voucherDiscount
                    ?? 0
                )
                : 0;
        },

        /**
         * Menghapus preview voucher ketika input penting berubah.
         *
         * Validasi final tetap dilakukan backend ketika invoice dibuat.
         */
        resetVoucherPreview() {
            this.voucherApplied =
                false;

            this.voucherDiscount =
                0;

            this.voucherMessage =
                '';
        },

        /**
         * Mengubah kode voucher menjadi uppercase.
         */
        normalizeVoucherCode() {
            this.voucherCode =
                String(
                    this.voucherCode
                    ?? ''
                )
                    .trimStart()
                    .toUpperCase();

            this.resetVoucherPreview();
        },

        /**
         * Validasi format email sederhana.
         */
        isEmailValid() {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/
                .test(
                    this.customerEmail
                        .trim()
                );
        },

        /**
         * Mengambil pesan validasi pertama dari Laravel.
         */
        firstValidationMessage(errors) {
            if (
                ! errors
                || typeof errors !== 'object'
            ) {
                return null;
            }

            const firstKey =
                Object.keys(
                    errors
                )[0];

            if (! firstKey) {
                return null;
            }

            const messages =
                errors[firstKey];

            if (
                ! Array.isArray(
                    messages
                )
            ) {
                return null;
            }

            return messages[0]
                ?? null;
        },

        /**
         * Mengambil response JSON dengan aman.
         */
        async parseJsonResponse(response) {
            const responseText =
                await response.text();

            if (
                responseText
                    .trim()
                ===
                ''
            ) {
                return {};
            }

            try {
                return JSON.parse(
                    responseText
                );
            } catch (error) {
                return {
                    message:
                        'Server mengembalikan respons yang tidak valid. Silakan refresh halaman dan coba kembali.'
                };
            }
        },

        /**
         * Mengirim voucher ke backend untuk preview.
         *
         * Preview tidak mencatat redemption.
         * Redemption disimpan setelah invoice berhasil dibuat.
         */
        async applyVoucher() {
            this.voucherCode =
                String(
                    this.voucherCode
                    ?? ''
                )
                    .trim()
                    .toUpperCase();

            if (
                this.voucherCode
                ===
                ''
            ) {
                this.resetVoucherPreview();

                showSweetAlert(
                    'warning',
                    'Kode Voucher Kosong',
                    'Masukkan kode voucher terlebih dahulu.'
                );

                return;
            }

            if (
                ! this.selectedProduct()
            ) {
                showSweetAlert(
                    'warning',
                    'Produk Belum Dipilih',
                    'Pilih nominal top up terlebih dahulu.'
                );

                return;
            }

            if (
                this.customerEmail
                    .trim()
                ===
                ''
            ) {
                showSweetAlert(
                    'warning',
                    'Email Belum Diisi',
                    'Masukkan email invoice terlebih dahulu.'
                );

                return;
            }

            if (
                ! this.isEmailValid()
            ) {
                showSweetAlert(
                    'warning',
                    'Format Email Belum Valid',
                    'Masukkan alamat email invoice yang valid.'
                );

                return;
            }

            this.voucherLoading =
                true;

            this.resetVoucherPreview();

            try {
                const response =
                    await fetch(
                        @js(route('voucher.preview')),
                        {
                            method:
                                'POST',

                            headers: {
                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name=csrf-token]'
                                        )
                                        ?.getAttribute(
                                            'content'
                                        )
                                    ?? ''
                            },

                            body: JSON.stringify({
                                voucher_code:
                                    this.voucherCode,

                                product_id:
                                    this.selectedProductId,

                                customer_email:
                                    this.customerEmail
                            })
                        }
                    );

                const payload =
                    await this
                        .parseJsonResponse(
                            response
                        );

                if (
                    ! response.ok
                ) {
                    throw new Error(
                        this.firstValidationMessage(
                            payload.errors
                        )
                        ?? payload.message
                        ?? 'Voucher tidak dapat digunakan.'
                    );
                }

                this.voucherApplied =
                    true;

                this.voucherCode =
                    String(
                        payload.data
                            ?.voucher_code
                        ?? this.voucherCode
                    )
                        .trim()
                        .toUpperCase();

                this.voucherDiscount =
                    Number(
                        payload.data
                            ?.discount_amount
                        ?? 0
                    );

                this.voucherMessage =
                    payload.message
                    ?? 'Voucher berhasil digunakan.';

                showSweetAlert(
                    'success',
                    'Voucher Berhasil Digunakan',
                    `${this.voucherCode} memberikan diskon ${this.formatRupiah(this.voucherDiscount)}.`
                );
            } catch (error) {
                this.resetVoucherPreview();

                showSweetAlert(
                    'error',
                    'Voucher Tidak Dapat Digunakan',
                    error.message
                    ?? 'Terjadi kesalahan ketika memeriksa voucher.'
                );
            } finally {
                this.voucherLoading =
                    false;
            }
        },

        /**
         * Menghitung biaya admin payment method.
         *
         * Logika sama dengan backend:
         * - fixed       → nominal rupiah
         * - percentage  → persentase subtotal
         */
        adminFee() {
            const payment =
                this.selectedPayment();

            if (! payment) {
                return 0;
            }

            if (
                payment.feeType
                ===
                'percentage'
            ) {
                return Math.round(
                    this.subtotal()
                    * (
                        Number(
                            payment.feeAmount
                            ?? 0
                        )
                        / 100
                    )
                );
            }

            return Number(
                payment.feeAmount
                ?? 0
            );
        },

        /**
         * Total akhir transaksi.
         */
        total() {
            return Math.max(
                this.subtotal()
                - this.discount()
                + this.adminFee(),
                0
            );
        },

        /**
         * Format rupiah.
         */
        formatRupiah(value) {
            return new Intl.NumberFormat(
                'id-ID',
                {
                    style:
                        'currency',

                    currency:
                        'IDR',

                    minimumFractionDigits:
                        0
                }
            )
                .format(
                    Number(
                        value
                        ?? 0
                    )
                );
        },

        /**
         * Validasi frontend sebelum membuka modal konfirmasi.
         */
        openSummary() {
            if (
                this.playerId
                    .trim()
                ===
                ''
            ) {
                showSweetAlert(
                    'warning',
                    'ID Akun Belum Diisi',
                    'Masukkan ID akun game terlebih dahulu.'
                );

                return;
            }

            if (
                this.game.requiresServer
                &&
                this.serverId
                    .trim()
                ===
                ''
            ) {
                showSweetAlert(
                    'warning',
                    'Data Server Belum Diisi',
                    `Masukkan ${this.game.serverLabel ?? 'Server ID'} terlebih dahulu.`
                );

                return;
            }

            if (
                ! this.selectedProduct()
            ) {
                showSweetAlert(
                    'warning',
                    'Produk Belum Dipilih',
                    'Pilih nominal top up terlebih dahulu.'
                );

                return;
            }

            if (
                ! this.selectedPayment()
            ) {
                showSweetAlert(
                    'warning',
                    'Metode Pembayaran Belum Dipilih',
                    'Pilih metode pembayaran terlebih dahulu.'
                );

                return;
            }

            if (
                this.customerEmail
                    .trim()
                ===
                ''
            ) {
                showSweetAlert(
                    'warning',
                    'Email Belum Diisi',
                    'Masukkan email untuk menerima invoice.'
                );

                return;
            }

            if (
                ! this.isEmailValid()
            ) {
                showSweetAlert(
                    'warning',
                    'Format Email Belum Valid',
                    'Masukkan alamat email invoice yang valid.'
                );

                return;
            }

            /**
             * Voucher yang belum diperiksa tidak boleh ikut dikirim.
             */
            if (
                this.voucherCode
                    .trim()
                !==
                ''
                &&
                ! this.voucherApplied
            ) {
                showSweetAlert(
                    'warning',
                    'Voucher Belum Diverifikasi',
                    'Tekan tombol Gunakan Voucher terlebih dahulu atau kosongkan kode voucher.'
                );

                return;
            }

            this.summaryOpen =
                true;
        },

        /**
         * Menutup modal ringkasan.
         */
        closeSummary() {
            if (
                this.checkoutLoading
            ) {
                return;
            }

            this.summaryOpen =
                false;
        },

        /**
         * Menandai form sedang dikirim agar tombol tidak ditekan dua kali.
         */
        submitCheckout() {
            if (
                this.checkoutLoading
            ) {
                return false;
            }

            this.checkoutLoading =
                true;

            return true;
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO GAME
    ========================================================== --}}
    <section class="relative overflow-hidden border-b border-white/10">

        <div class="absolute inset-0 bg-linear-to-br {{ $game['gradient'] }}">
        </div>

        <div class="absolute inset-0 bg-black/40">
        </div>

        <div class="pointer-events-none absolute -right-14 -top-14 h-60 w-60 rounded-full bg-white/10 blur-3xl">
        </div>

        <div class="relative mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-11 sm:px-6 sm:py-16 lg:px-8">

            <a
                href="{{ route('games.index') }}"
                class="inline-flex w-fit items-center gap-2 rounded-full border border-white/10 bg-black/20 px-4 py-2 text-xs font-black text-white/80 backdrop-blur transition hover:bg-black/30 hover:text-white">

                ← Kembali ke Semua Game

            </a>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-black/20 text-4xl backdrop-blur sm:h-24 sm:w-24 sm:text-5xl">

                    {{ $game['icon'] ?? '🎮' }}

                </div>

                <div class="min-w-0">

                    <div class="flex flex-wrap gap-2">

                        <span class="rounded-full border border-white/10 bg-black/20 px-3 py-1.5 text-xs font-black text-white/75">

                            {{ $game['category'] ?? '-' }}

                        </span>

                        <span class="rounded-full border border-white/10 bg-black/20 px-3 py-1.5 text-xs font-black text-white/75">

                            {{ $game['publisher'] ?? '-' }}

                        </span>

                    </div>

                    <h1 class="mt-4 text-3xl font-black leading-tight text-white sm:text-5xl">

                        Top Up {{ $game['name'] }}

                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-white/75 sm:text-base">

                        {{ $game['description'] ?? '' }}

                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        ERROR VALIDATION BACKEND
    ========================================================== --}}
    @if ($errors->any())

        <section class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">

            <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-5">

                <div class="flex items-start gap-3">

                    <div class="text-xl">
                        ⚠️
                    </div>

                    <div>

                        <h2 class="font-black text-red-300">

                            Periksa Kembali Data Checkout

                        </h2>

                        <ul class="mt-3 space-y-2">

                            @foreach ($errors->all() as $error)

                                <li class="text-sm leading-relaxed text-red-100/80">

                                    • {{ $error }}

                                </li>

                            @endforeach

                        </ul>

                    </div>

                </div>

            </article>

        </section>

    @endif

    {{-- =========================================================
        CHECKOUT FORM
    ========================================================== --}}
    <form
        action="{{ route('checkout.store') }}"
        method="POST"
        @submit="submitCheckout()">

        @csrf

        {{-- =====================================================
            HIDDEN VALUES FOR BACKEND
        ====================================================== --}}
        <input
            name="product_id"
            type="hidden"
            :value="selectedProductId">

        <input
            name="payment_method_id"
            type="hidden"
            :value="selectedPaymentId">

        <input
            name="player_id"
            type="hidden"
            :value="playerId.trim()">

        <input
            name="server_id"
            type="hidden"
            :value="serverId.trim()">

        <input
            name="customer_email"
            type="hidden"
            :value="customerEmail.trim()">

        <input
            name="voucher_code"
            type="hidden"
            :value="
                voucherApplied
                    ? voucherCode
                        .trim()
                        .toUpperCase()
                    : ''
            ">

        <section class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-6 px-4 py-8 sm:px-6 sm:py-10 lg:grid-cols-[minmax(0,1fr)_360px] lg:px-8 xl:grid-cols-[minmax(0,1fr)_390px]">

            {{-- =================================================
                LEFT CONTENT
            ================================================== --}}
            <div class="min-w-0 space-y-6">

                {{-- =================================================
                    STEP INFORMATION
                ================================================== --}}
                <article class="app-card p-5 sm:p-6">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <p class="app-kicker">

                                Checkout Guide

                            </p>

                            <h2 class="mt-2 text-xl font-black text-white sm:text-2xl">

                                Lengkapi Pesanan dalam Tiga Langkah

                            </h2>

                            <p class="mt-2 text-sm leading-relaxed text-gray-400">

                                Isi data akun, pilih nominal, lalu tentukan metode pembayaran.

                            </p>

                        </div>

                        <div class="flex flex-wrap gap-2">

                            <span class="app-badge app-badge-green">

                                🔒 Aman

                            </span>

                            <span class="app-badge app-badge-cyan">

                                ⚡ Cepat

                            </span>

                        </div>

                    </div>

                </article>

                {{-- =================================================
                    STEP 1 — ACCOUNT DATA
                ================================================== --}}
                <article class="app-card p-5 sm:p-6">

                    <div class="flex items-start gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-sm font-black text-violet-300">

                            01

                        </div>

                        <div>

                            <h2 class="text-lg font-black text-white">

                                Masukkan Data Akun Game

                            </h2>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">

                                Pastikan ID akun benar agar produk dikirim menuju akun yang tepat.

                            </p>

                        </div>

                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>

                            <label class="app-label">

                                {{ $game['idLabel'] }}
                                <span class="text-red-400">
                                    *
                                </span>

                            </label>

                            <input
                                x-model="playerId"
                                type="text"
                                autocomplete="off"
                                placeholder="{{ $game['idPlaceholder'] }}"
                                class="app-input mt-3">

                        </div>

                        @if ($game['requiresServer'])

                            <div>

                                <label class="app-label">

                                    {{ $game['serverLabel'] }}
                                    <span class="text-red-400">
                                        *
                                    </span>

                                </label>

                                <input
                                    x-model="serverId"
                                    type="text"
                                    autocomplete="off"
                                    placeholder="{{ $game['serverPlaceholder'] }}"
                                    class="app-input mt-3">

                            </div>

                        @endif

                    </div>

                    <div class="mt-5 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                        <p class="text-sm font-black text-cyan-300">

                            ℹ️ Periksa ID Akun Sebelum Membayar

                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-cyan-100/70">

                            Kesalahan pengisian Player ID atau Server ID dapat menyebabkan produk terkirim ke akun lain.

                        </p>

                    </div>

                </article>

                {{-- =================================================
                    STEP 2 — PRODUCT
                ================================================== --}}
                <article class="app-card p-5 sm:p-6">

                    <div class="flex items-start gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-sm font-black text-violet-300">

                            02

                        </div>

                        <div>

                            <h2 class="text-lg font-black text-white">

                                Pilih Nominal Top Up

                            </h2>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">

                                Harga member digunakan otomatis apabila akun Anda memiliki membership aktif.

                            </p>

                        </div>

                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                        @forelse ($products as $product)

                            <button
                                type="button"
                                @click="
                                    selectedProductId =
                                        @js((string) $product['id']);

                                    resetVoucherPreview();
                                "
                                :class="
                                    String(
                                        selectedProductId
                                    )
                                    ===
                                    @js((string) $product['id'])
                                        ? 'border-violet-500 bg-violet-500/15 ring-2 ring-violet-500/25'
                                        : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'
                                "
                                class="relative overflow-hidden rounded-2xl border p-4 text-left transition">

                                @if (! empty($product['badge']))

                                    <span class="absolute right-3 top-3 max-w-24 truncate rounded-full border border-violet-500/20 bg-violet-500/10 px-2.5 py-1 text-[10px] font-black text-violet-300">

                                        {{ $product['badge'] }}

                                    </span>

                                @endif

                                <div class="flex items-start justify-between gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-xl">

                                        {{ $product['icon'] ?? '💎' }}

                                    </div>

                                    @if ($product['isMemberPrice'])

                                        <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2.5 py-1 text-[10px] font-black text-yellow-300">

                                            💎 MEMBER

                                        </span>

                                    @endif

                                </div>

                                <h3 class="mt-4 pr-2 text-sm font-black leading-relaxed text-white">

                                    {{ $product['name'] }}

                                </h3>

                                @if (! empty($product['description']))

                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-gray-500">

                                        {{ $product['description'] }}

                                    </p>

                                @endif

                                <div class="mt-4">

                                    <p class="text-base font-black text-green-400">

                                        Rp {{ number_format(
                                            (float) $product['price'],
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </p>

                                    @if (
                                        ! empty(
                                            $product['originalPrice']
                                        )
                                        &&
                                        (float) $product['originalPrice']
                                        >
                                        (float) $product['price']
                                    )

                                        <p class="mt-1 text-xs text-gray-500 line-through">

                                            Rp {{ number_format(
                                                (float) $product['originalPrice'],
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </p>

                                    @endif

                                    @if (
                                        $product['isMemberPrice']
                                        &&
                                        (float) $product['memberSaving']
                                        >
                                        0
                                    )

                                        <p class="mt-2 text-[11px] font-black text-yellow-300">

                                            Hemat Rp {{ number_format(
                                                (float) $product['memberSaving'],
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </p>

                                    @endif

                                </div>

                            </button>

                        @empty

                            <div class="col-span-full rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                                <p class="text-sm font-black text-yellow-300">

                                    Produk Belum Tersedia

                                </p>

                                <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">

                                    Admin belum mengaktifkan produk untuk game ini.

                                </p>

                            </div>

                        @endforelse

                    </div>

                </article>

                {{-- =================================================
                    STEP 3 — PAYMENT METHOD
                ================================================== --}}
                <article class="app-card p-5 sm:p-6">

                    <div class="flex items-start gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-sm font-black text-violet-300">

                            03

                        </div>

                        <div>

                            <h2 class="text-lg font-black text-white">

                                Pilih Metode Pembayaran

                            </h2>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">

                                Biaya admin dihitung otomatis berdasarkan metode yang dipilih.

                            </p>

                        </div>

                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @forelse ($payments as $payment)

                            <button
                                type="button"
                                @click="
                                    selectedPaymentId =
                                        @js((string) $payment['id'])
                                "
                                :class="
                                    String(
                                        selectedPaymentId
                                    )
                                    ===
                                    @js((string) $payment['id'])
                                        ? 'border-violet-500 bg-violet-500/15 ring-2 ring-violet-500/25'
                                        : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'
                                "
                                class="relative rounded-2xl border p-4 text-left transition">

                                <div class="flex items-start gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-xl">

                                        {{ $payment['icon'] ?? '💳' }}

                                    </div>

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">

                                            <h3 class="text-sm font-black text-white">

                                                {{ $payment['name'] }}

                                            </h3>

                                            @if (! empty($payment['badge']))

                                                <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-[10px] font-black text-yellow-300">

                                                    {{ $payment['badge'] }}

                                                </span>

                                            @endif

                                        </div>

                                        @if (! empty($payment['description']))

                                            <p class="mt-2 text-xs leading-relaxed text-gray-500">

                                                {{ $payment['description'] }}

                                            </p>

                                        @endif

                                        <p class="mt-3 text-xs font-black text-cyan-300">

                                            @if (
                                                (
                                                    $payment['feeType']
                                                    ?? 'fixed'
                                                )
                                                ===
                                                'percentage'
                                            )

                                                Biaya admin:
                                                {{ number_format(
                                                    (float) $payment['feeAmount'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) }}%

                                            @else

                                                Biaya admin:
                                                Rp {{ number_format(
                                                    (float) $payment['feeAmount'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}

                                            @endif

                                        </p>

                                    </div>

                                </div>

                            </button>

                        @empty

                            <div class="col-span-full rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                                <p class="text-sm font-black text-yellow-300">

                                    Metode Pembayaran Belum Tersedia

                                </p>

                                <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">

                                    Admin belum mengaktifkan metode pembayaran.

                                </p>

                            </div>

                        @endforelse

                    </div>

                </article>

                {{-- =================================================
                    EMAIL AND VOUCHER
                ================================================== --}}
                <article class="app-card p-5 sm:p-6">

                    <div class="flex items-start gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-sm font-black text-violet-300">

                            04

                        </div>

                        <div>

                            <h2 class="text-lg font-black text-white">

                                Email Invoice dan Voucher

                            </h2>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">

                                Email digunakan untuk memeriksa transaksi. Voucher bersifat opsional.

                            </p>

                        </div>

                    </div>

                    <div class="mt-6">

                        <label class="app-label">

                            Email Invoice
                            <span class="text-red-400">
                                *
                            </span>

                        </label>

                        <input
                            x-model="customerEmail"
                            @input="resetVoucherPreview()"
                            type="email"
                            autocomplete="email"
                            placeholder="contoh@email.com"
                            class="app-input mt-3">

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">

                            Guest dapat mengecek transaksi menggunakan email ini tanpa membuat akun.

                        </p>

                    </div>

                    <div class="mt-5">

                        <label class="app-label">

                            Kode Voucher

                            <span class="font-normal text-gray-500">
                                — Opsional
                            </span>

                        </label>

                        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_auto]">

                            <input
                                x-model="voucherCode"
                                @input="normalizeVoucherCode()"
                                type="text"
                                autocomplete="off"
                                placeholder="Contoh: GUEST10"
                                class="app-input uppercase">

                            <button
                                type="button"
                                @click="applyVoucher()"
                                :disabled="voucherLoading"
                                class="app-btn border border-violet-500/20 bg-violet-500/10 text-violet-300 hover:bg-violet-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                                <span x-show="! voucherLoading">

                                    Gunakan Voucher

                                </span>

                                <span x-show="voucherLoading">

                                    Memeriksa...

                                </span>

                            </button>

                        </div>

                        <div
                            x-show="voucherApplied"
                            x-cloak
                            class="mt-4 rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                            <p class="text-sm font-black text-green-300">

                                ✅ Voucher
                                <span x-text="voucherCode"></span>
                                berhasil digunakan

                            </p>

                            <p class="mt-2 text-xs text-green-100/75">

                                Diskon:

                                <span
                                    class="font-black"
                                    x-text="formatRupiah(discount())">
                                </span>

                            </p>

                        </div>

                        <p class="mt-3 text-xs leading-relaxed text-gray-500">

                            Voucher guest, user login, dan member dapat memiliki aturan penggunaan yang berbeda.

                        </p>

                    </div>

                </article>

            </div>

            {{-- =================================================
                STICKY ORDER SUMMARY
            ================================================== --}}
            <aside class="h-fit rounded-3xl border border-white/10 bg-slate-900/90 p-5 shadow-2xl backdrop-blur-xl lg:sticky lg:top-24">

                <div class="flex items-start justify-between gap-3">

                    <div>

                        <p class="app-kicker">

                            Checkout Summary

                        </p>

                        <h2 class="mt-2 text-xl font-black text-white">

                            Ringkasan Pesanan

                        </h2>

                    </div>

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">

                        🧾

                    </div>

                </div>

                <div class="mt-6 space-y-4">

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">

                            Produk

                        </span>

                        <span
                            class="max-w-[190px] truncate text-right font-bold text-gray-200"
                            x-text="
                                selectedProduct()
                                    ?.name
                                ?? '-'
                            ">
                        </span>

                    </div>

                    <div
                        x-show="isMemberPrice()"
                        x-cloak
                        class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">

                            Harga Regular

                        </span>

                        <span
                            class="font-semibold text-gray-500 line-through"
                            x-text="
                                formatRupiah(
                                    regularPrice()
                                )
                            ">
                        </span>

                    </div>

                    <div
                        x-show="isMemberPrice()"
                        x-cloak
                        class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-yellow-300">

                            Harga Member

                        </span>

                        <span
                            class="font-black text-yellow-300"
                            x-text="
                                formatRupiah(
                                    subtotal()
                                )
                            ">
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">

                            Pembayaran

                        </span>

                        <span
                            class="max-w-[190px] truncate text-right font-bold text-gray-200"
                            x-text="
                                selectedPayment()
                                    ?.name
                                ?? '-'
                            ">
                        </span>

                    </div>

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Subtotal

                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="
                                    formatRupiah(
                                        subtotal()
                                    )
                                ">
                            </span>

                        </div>

                        <div class="mt-3 flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Biaya Admin

                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="
                                    formatRupiah(
                                        adminFee()
                                    )
                                ">
                            </span>

                        </div>

                        <div
                            x-show="discount() > 0"
                            x-cloak
                            class="mt-3 flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Diskon Voucher

                            </span>

                            <span
                                class="font-black text-green-400"
                                x-text="
                                    `- ${formatRupiah(
                                        discount()
                                    )}`
                                ">
                            </span>

                        </div>

                    </div>

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm font-black text-gray-300">

                                Total Pembayaran

                            </span>

                            <span
                                class="text-xl font-black text-green-400"
                                x-text="
                                    formatRupiah(
                                        total()
                                    )
                                ">
                            </span>

                        </div>

                    </div>

                </div>

                <button
                    type="button"
                    @click="openSummary()"
                    @disabled(
                        count(
                            $products
                        )
                        ===
                        0
                        ||
                        count(
                            $payments
                        )
                        ===
                        0
                    )
                    class="app-btn app-btn-primary mt-6 w-full">

                    Lanjutkan Pembayaran

                </button>

                <p class="mt-3 text-center text-xs leading-relaxed text-gray-500">

                    Pastikan data akun sudah benar sebelum membuat invoice.

                </p>

                <div class="mt-5 grid grid-cols-2 gap-2">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">

                        <p class="text-lg">
                            🔒
                        </p>

                        <p class="mt-1 text-[10px] font-black text-gray-400">

                            Secure Checkout

                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-3 text-center">

                        <p class="text-lg">
                            ⚡
                        </p>

                        <p class="mt-1 text-[10px] font-black text-gray-400">

                            Fast Process

                        </p>

                    </div>

                </div>

            </aside>

        </section>

        {{-- =====================================================
            CONFIRMATION MODAL
        ====================================================== --}}
        <div
            x-show="summaryOpen"
            x-cloak
            class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/75 p-4 backdrop-blur-sm">

            <section
                @click.outside="closeSummary()"
                class="my-auto max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl border border-white/10 bg-slate-900 shadow-2xl animate-modal">

                {{-- =============================================
                    MODAL HEADER
                ============================================== --}}
                <header class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                    <div>

                        <p class="app-kicker">

                            Final Confirmation

                        </p>

                        <h2 class="mt-2 text-xl font-black text-white sm:text-2xl">

                            Konfirmasi Pesanan

                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-500">

                            Periksa kembali data sebelum membuat invoice.

                        </p>

                    </div>

                    <button
                        type="button"
                        @click="closeSummary()"
                        :disabled="checkoutLoading"
                        class="app-icon-btn">

                        ✕

                    </button>

                </header>

                {{-- =============================================
                    MODAL BODY
                ============================================== --}}
                <div class="space-y-4 px-5 py-6 sm:px-7">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">

                            Game

                        </p>

                        <p class="mt-1 font-black text-white">

                            {{ $game['icon'] ?? '🎮' }}
                            {{ $game['name'] }}

                        </p>

                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">

                                {{ $game['idLabel'] }}

                            </p>

                            <p
                                class="mt-1 wrap-break-word font-black text-white"
                                x-text="playerId">
                            </p>

                        </div>

                        @if ($game['requiresServer'])

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-xs text-gray-500">

                                    {{ $game['serverLabel'] }}

                                </p>

                                <p
                                    class="mt-1 wrap-break-word font-black text-white"
                                    x-text="serverId">
                                </p>

                            </div>

                        @endif

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">

                            Email Invoice

                        </p>

                        <p
                            class="mt-1 wrap-break-word font-black text-white"
                            x-text="customerEmail">
                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">

                            Produk

                        </p>

                        <p
                            class="mt-1 font-black text-white"
                            x-text="
                                selectedProduct()
                                    ?.name
                                ?? '-'
                            ">
                        </p>

                        <div
                            x-show="isMemberPrice()"
                            x-cloak
                            class="mt-3 flex flex-wrap gap-2">

                            <span class="app-badge app-badge-yellow">

                                💎 Harga Member

                            </span>

                            <span
                                class="app-badge app-badge-green"
                                x-text="
                                    `Hemat ${formatRupiah(
                                        memberSaving()
                                    )}`
                                ">
                            </span>

                        </div>

                    </div>

                    <div
                        x-show="voucherApplied"
                        x-cloak
                        class="rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                        <p class="text-xs text-green-100/70">

                            Voucher Digunakan

                        </p>

                        <p
                            class="mt-1 font-black uppercase text-green-300"
                            x-text="voucherCode">
                        </p>

                        <p class="mt-2 text-xs text-green-100/70">

                            Potongan:

                            <span
                                class="font-black"
                                x-text="
                                    formatRupiah(
                                        discount()
                                    )
                                ">
                            </span>

                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">

                            Payment Method

                        </p>

                        <p
                            class="mt-1 font-black text-white"
                            x-text="
                                selectedPayment()
                                    ?.name
                                ?? '-'
                            ">
                        </p>

                    </div>

                    <div class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Subtotal

                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="
                                    formatRupiah(
                                        subtotal()
                                    )
                                ">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Biaya Admin

                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="
                                    formatRupiah(
                                        adminFee()
                                    )
                                ">
                            </span>

                        </div>

                        <div
                            x-show="discount() > 0"
                            x-cloak
                            class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">

                                Diskon Voucher

                            </span>

                            <span
                                class="font-black text-green-400"
                                x-text="
                                    `- ${formatRupiah(
                                        discount()
                                    )}`
                                ">
                            </span>

                        </div>

                    </div>

                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                        <span class="text-sm font-black text-green-200">

                            Total Pembayaran

                        </span>

                        <span
                            class="text-lg font-black text-green-300"
                            x-text="
                                formatRupiah(
                                    total()
                                )
                            ">
                        </span>

                    </div>

                </div>

                {{-- =============================================
                    MODAL FOOTER
                ============================================== --}}
                <footer class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeSummary()"
                        :disabled="checkoutLoading"
                        class="app-btn app-btn-secondary">

                        Kembali

                    </button>

                    <button
                        type="submit"
                        :disabled="checkoutLoading"
                        class="app-btn app-btn-primary">

                        <span x-show="! checkoutLoading">

                            Buat Invoice

                        </span>

                        <span x-show="checkoutLoading">

                            Memproses...

                        </span>

                    </button>

                </footer>

            </section>

        </div>

    </form>

</div>

@endsection