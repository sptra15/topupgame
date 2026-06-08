@extends('layouts.public')

@section('content')

<div
    x-data="{
        products: @js($products),
        payments: @js($payments),
        game: @js($game),

        selectedProductId: '',
        selectedPaymentId: '',

        playerId: '',
        serverId: '',
        customerEmail: '',

        voucherCode: '',
        voucherApplied: false,
        voucherLoading: false,
        voucherDiscount: 0,
        voucherMessage: '',

        summaryOpen: false,

        /**
         * Mengambil produk yang sedang dipilih.
         */
        selectedProduct() {
            return this.products.find((product) => {
                return String(product.id) === String(this.selectedProductId);
            }) ?? null;
        },

        /**
         * Mengambil payment method yang sedang dipilih.
         */
        selectedPayment() {
            return this.payments.find((payment) => {
                return String(payment.id) === String(this.selectedPaymentId);
            }) ?? null;
        },

        /**
         * Mengambil harga produk sebelum diskon dan biaya admin.
         */
        subtotal() {
            return Number(
                this.selectedProduct()?.price ?? 0
            );
        },

        /**
         * Mengambil diskon voucher yang sudah berhasil diverifikasi.
         */
        discount() {
            return this.voucherApplied
                ? Number(this.voucherDiscount ?? 0)
                : 0;
        },

        /**
         * Menghapus preview voucher ketika customer mengganti:
         * - kode voucher
         * - email
         * - produk
         *
         * Backend tetap melakukan validasi final ketika invoice dibuat.
         */
        resetVoucherPreview() {
            this.voucherApplied = false;
            this.voucherDiscount = 0;
            this.voucherMessage = '';
        },

        /**
         * Menormalisasi kode voucher menjadi uppercase.
         */
        normalizeVoucherCode() {
            this.voucherCode =
                String(
                    this.voucherCode ?? ''
                )
                    .trimStart()
                    .toUpperCase();

            this.resetVoucherPreview();
        },

        /**
         * Memeriksa format email sederhana sebelum membuka modal.
         */
        isEmailValid() {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(
                this.customerEmail.trim()
            );
        },

        /**
         * Mengambil pesan validasi pertama dari response Laravel.
         */
        firstValidationMessage(errors) {
            if (
                !errors ||
                typeof errors !== 'object'
            ) {
                return null;
            }

            const firstKey =
                Object.keys(errors)[0];

            if (!firstKey) {
                return null;
            }

            const messages =
                errors[firstKey];

            if (!Array.isArray(messages)) {
                return null;
            }

            return messages[0] ?? null;
        },

        /**
         * Mengambil JSON response dengan aman.
         *
         * Jika server mengembalikan HTML karena error tertentu,
         * halaman tidak langsung rusak.
         */
        async parseJsonResponse(response) {
            const responseText =
                await response.text();

            if (responseText.trim() === '') {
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
         * Mengirim kode voucher ke backend untuk live preview.
         *
         * Preview tidak mencatat redemption.
         * Redemption baru disimpan setelah invoice berhasil dibuat.
         */
        async applyVoucher() {
            this.voucherCode =
                String(
                    this.voucherCode ?? ''
                )
                    .trim()
                    .toUpperCase();

            if (this.voucherCode === '') {
                this.resetVoucherPreview();

                showSweetAlert(
                    'warning',
                    'Kode Voucher Kosong',
                    'Masukkan kode voucher terlebih dahulu.'
                );

                return;
            }

            if (!this.selectedProduct()) {
                showSweetAlert(
                    'warning',
                    'Produk Belum Dipilih',
                    'Pilih nominal top up terlebih dahulu.'
                );

                return;
            }

            if (this.customerEmail.trim() === '') {
                showSweetAlert(
                    'warning',
                    'Email Belum Diisi',
                    'Masukkan email invoice terlebih dahulu.'
                );

                return;
            }

            if (!this.isEmailValid()) {
                showSweetAlert(
                    'warning',
                    'Format Email Belum Valid',
                    'Masukkan alamat email invoice yang valid.'
                );

                return;
            }

            this.voucherLoading = true;
            this.resetVoucherPreview();

            try {
                const response = await fetch(
                    @js(route('voucher.preview')),
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',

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
                    await this.parseJsonResponse(
                        response
                    );

                if (!response.ok) {
                    throw new Error(
                        this.firstValidationMessage(
                            payload.errors
                        )
                        ?? payload.message
                        ?? 'Voucher tidak dapat digunakan.'
                    );
                }

                this.voucherApplied = true;

                this.voucherCode =
                    String(
                        payload.data?.voucher_code
                        ?? this.voucherCode
                    )
                        .trim()
                        .toUpperCase();

                this.voucherDiscount =
                    Number(
                        payload.data?.discount_amount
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
                this.voucherLoading = false;
            }
        },

        /**
         * Menghitung biaya admin sesuai payment method.
         */
        adminFee() {
            const payment =
                this.selectedPayment();

            if (!payment) {
                return 0;
            }

            if (
                payment.feeType
                === 'percentage'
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
         * Menghitung total akhir checkout.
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
         * Format nominal rupiah.
         */
        formatRupiah(value) {
            return new Intl.NumberFormat(
                'id-ID',
                {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }
            ).format(
                Number(
                    value ?? 0
                )
            );
        },

        /**
         * Validasi frontend sebelum modal konfirmasi dibuka.
         */
        openSummary() {
            if (this.playerId.trim() === '') {
                showSweetAlert(
                    'warning',
                    'ID Akun Belum Diisi',
                    'Masukkan ID akun game terlebih dahulu.'
                );

                return;
            }

            if (
                this.game.requiresServer &&
                this.serverId.trim() === ''
            ) {
                showSweetAlert(
                    'warning',
                    'Data Server Belum Diisi',
                    `Masukkan ${this.game.serverLabel ?? 'Server ID'} terlebih dahulu.`
                );

                return;
            }

            if (!this.selectedProduct()) {
                showSweetAlert(
                    'warning',
                    'Produk Belum Dipilih',
                    'Pilih nominal top up terlebih dahulu.'
                );

                return;
            }

            if (!this.selectedPayment()) {
                showSweetAlert(
                    'warning',
                    'Metode Pembayaran Belum Dipilih',
                    'Pilih metode pembayaran terlebih dahulu.'
                );

                return;
            }

            if (this.customerEmail.trim() === '') {
                showSweetAlert(
                    'warning',
                    'Email Belum Diisi',
                    'Masukkan email untuk menerima invoice.'
                );

                return;
            }

            if (!this.isEmailValid()) {
                showSweetAlert(
                    'warning',
                    'Format Email Belum Valid',
                    'Masukkan alamat email invoice yang valid.'
                );

                return;
            }

            /**
             * Mencegah kode voucher yang belum diverifikasi
             * ikut dikirim tanpa preview.
             */
            if (
                this.voucherCode.trim() !== '' &&
                !this.voucherApplied
            ) {
                showSweetAlert(
                    'warning',
                    'Voucher Belum Diverifikasi',
                    'Tekan tombol Gunakan Voucher terlebih dahulu atau kosongkan kode voucher.'
                );

                return;
            }

            this.summaryOpen = true;
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO
    ========================================================== --}}
    <section class="relative overflow-hidden border-b border-white/10">

        <div class="absolute inset-0 bg-linear-to-br {{ $game['gradient'] }}">
        </div>

        <div class="absolute inset-0 bg-black/35">
        </div>

        <div class="relative mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-12 sm:px-6 sm:py-16 lg:px-8">

            <a
                href="{{ route('games.index') }}"
                class="inline-flex w-fit items-center gap-2 rounded-full border border-white/10 bg-black/20 px-4 py-2 text-xs font-bold text-white/80 backdrop-blur transition hover:bg-black/30">

                ← Kembali ke Semua Game

            </a>

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-black/20 text-4xl backdrop-blur">
                    {{ $game['icon'] ?? '🎮' }}
                </div>

                <div class="min-w-0">

                    <p class="text-sm font-semibold text-white/70">
                        {{ $game['category'] ?? '-' }}
                        ·
                        {{ $game['publisher'] ?? '-' }}
                    </p>

                    <h1 class="mt-2 text-3xl font-black text-white sm:text-5xl">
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
        CHECKOUT FORM
    ========================================================== --}}
    <form
        action="{{ route('checkout.store') }}"
        method="POST">

        @csrf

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
            :value="playerId">

        <input
            name="server_id"
            type="hidden"
            :value="serverId">

        <input
            name="customer_email"
            type="hidden"
            :value="customerEmail.trim()">

        <input
            name="voucher_code"
            type="hidden"
            :value="
                voucherApplied
                    ? voucherCode.trim().toUpperCase()
                    : ''
            ">

        <section class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:px-8">

            <div class="min-w-0 space-y-6">

                {{-- =====================================================
                    ACCOUNT DATA
                ====================================================== --}}
                <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-violet-500/15 text-lg">
                            1
                        </div>

                        <div>

                            <h2 class="text-lg font-black text-white">
                                Masukkan Data Akun
                            </h2>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                Pastikan data akun benar sebelum melanjutkan pembayaran.
                            </p>

                        </div>

                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                {{ $game['idLabel'] }}
                                *
                            </label>

                            <input
                                x-model="playerId"
                                type="text"
                                autocomplete="off"
                                placeholder="{{ $game['idPlaceholder'] }}"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                        </div>

                        @if ($game['requiresServer'])

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    {{ $game['serverLabel'] }}
                                    *
                                </label>

                                <input
                                    x-model="serverId"
                                    type="text"
                                    autocomplete="off"
                                    placeholder="{{ $game['serverPlaceholder'] }}"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            </div>

                        @endif

                    </div>

                    <div class="mt-4">

                        <label class="text-sm font-semibold text-gray-300">
                            Email Invoice
                            *
                        </label>

                        <input
                            x-model="customerEmail"
                            @input="resetVoucherPreview()"
                            type="email"
                            autocomplete="email"
                            placeholder="contoh@email.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Email digunakan untuk mengecek transaksi tanpa perlu membuat akun.
                        </p>

                    </div>

                    {{-- =================================================
                        VOUCHER OPTIONAL
                    ================================================== --}}
                    <div class="mt-4">

                        <label class="text-sm font-semibold text-gray-300">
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
                                class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            <button
                                type="button"
                                @click="applyVoucher()"
                                :disabled="voucherLoading"
                                class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-5 py-4 text-sm font-black text-violet-300 transition hover:bg-violet-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                                <span
                                    x-show="!voucherLoading">

                                    Gunakan Voucher

                                </span>

                                <span
                                    x-show="voucherLoading">

                                    Memeriksa...

                                </span>

                            </button>

                        </div>

                        <div
                            x-show="voucherApplied"
                            x-cloak
                            class="mt-3 rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                            <p class="text-sm font-black text-green-300">
                                ✅ Voucher
                                <span x-text="voucherCode"></span>
                                berhasil digunakan
                            </p>

                            <p class="mt-1 text-xs text-green-200/80">
                                Diskon:

                                <span
                                    class="font-black"
                                    x-text="formatRupiah(discount())">
                                </span>

                            </p>

                        </div>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Voucher guest dan user login dapat memiliki aturan penggunaan yang berbeda.
                        </p>

                    </div>

                </article>

                {{-- =====================================================
                    PRODUCT LIST
                ====================================================== --}}
                <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-violet-500/15 text-lg">
                            2
                        </div>

                        <div>

                            <h2 class="text-lg font-black text-white">
                                Pilih Nominal Top Up
                            </h2>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                Pilih produk sesuai kebutuhanmu.
                            </p>

                        </div>

                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                        @forelse ($products as $product)

                            <button
                                type="button"
                                @click="
                                    selectedProductId = '{{ $product['id'] }}';
                                    resetVoucherPreview();
                                "
                                :class="String(selectedProductId) === '{{ $product['id'] }}'
                                    ? 'border-violet-500 bg-violet-500/15 ring-2 ring-violet-500/30'
                                    : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'"
                                class="relative rounded-2xl border p-4 text-left transition">

                                @if (!empty($product['badge']))

                                    <span class="absolute right-3 top-3 rounded-full border border-violet-500/20 bg-violet-500/10 px-2 py-1 text-2xs font-bold text-violet-300">
                                        {{ $product['badge'] }}
                                    </span>

                                @endif

                                <div class="text-xl">
                                    {{ $product['icon'] ?? '🎮' }}
                                </div>

                                <p class="mt-3 pr-16 text-sm font-black text-white">
                                    {{ $product['name'] }}
                                </p>

                                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                    {{ $product['description'] ?? '' }}
                                </p>

                                <div class="mt-4">

                                    <p class="text-sm font-black text-green-400">
                                        Rp {{ number_format((float) $product['price'], 0, ',', '.') }}
                                    </p>

                                    @if (!empty($product['originalPrice']))

                                        <p class="mt-1 text-xs text-gray-500 line-through">
                                            Rp {{ number_format((float) $product['originalPrice'], 0, ',', '.') }}
                                        </p>

                                    @endif

                                </div>

                            </button>

                        @empty

                            <div class="col-span-full rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-5 text-sm text-yellow-200">
                                Produk top up belum tersedia.
                            </div>

                        @endforelse

                    </div>

                </article>

                {{-- =====================================================
                    PAYMENT LIST
                ====================================================== --}}
                <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-violet-500/15 text-lg">
                            3
                        </div>

                        <div>

                            <h2 class="text-lg font-black text-white">
                                Pilih Metode Pembayaran
                            </h2>

                            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                Biaya admin dihitung otomatis sesuai metode pembayaran.
                            </p>

                        </div>

                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @forelse ($payments as $payment)

                            <button
                                type="button"
                                @click="selectedPaymentId = '{{ $payment['id'] }}'"
                                :class="String(selectedPaymentId) === '{{ $payment['id'] }}'
                                    ? 'border-violet-500 bg-violet-500/15 ring-2 ring-violet-500/30'
                                    : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'"
                                class="relative rounded-2xl border p-4 text-left transition">

                                <div class="flex items-start gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 text-xl">
                                        {{ $payment['icon'] ?? '💳' }}
                                    </div>

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">

                                            <p class="text-sm font-black text-white">
                                                {{ $payment['name'] }}
                                            </p>

                                            @if (!empty($payment['badge']))

                                                <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-2xs font-bold text-yellow-300">
                                                    {{ $payment['badge'] }}
                                                </span>

                                            @endif

                                        </div>

                                        <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                            {{ $payment['description'] ?? '' }}
                                        </p>

                                        <p class="mt-3 text-xs font-bold text-cyan-300">

                                            @if (($payment['feeType'] ?? 'fixed') === 'percentage')

                                                Biaya admin:
                                                {{ number_format((float) $payment['feeAmount'], 2, ',', '.') }}%

                                            @else

                                                Biaya admin:
                                                Rp {{ number_format((float) $payment['feeAmount'], 0, ',', '.') }}

                                            @endif

                                        </p>

                                    </div>

                                </div>

                            </button>

                        @empty

                            <div class="col-span-full rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-5 text-sm text-yellow-200">
                                Metode pembayaran belum tersedia.
                            </div>

                        @endforelse

                    </div>

                </article>

            </div>

            {{-- =========================================================
                SUMMARY
            ========================================================== --}}
            <aside class="h-fit rounded-3xl border border-white/10 bg-slate-900 p-5 lg:sticky lg:top-24">

                <h2 class="text-lg font-black text-white">
                    Ringkasan Pesanan
                </h2>

                <div class="mt-5 space-y-4">

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Produk
                        </span>

                        <span class="max-w-47.5 truncate text-right font-bold text-gray-200">
                            <span x-text="selectedProduct()?.name ?? '-'"></span>
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Pembayaran
                        </span>

                        <span class="max-w-47.5 truncate text-right font-bold text-gray-200">
                            <span x-text="selectedPayment()?.name ?? '-'"></span>
                        </span>

                    </div>

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Subtotal
                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="formatRupiah(subtotal())">
                            </span>

                        </div>

                        <div class="mt-3 flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Biaya Admin
                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="formatRupiah(adminFee())">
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
                                x-text="`- ${formatRupiah(discount())}`">
                            </span>

                        </div>

                    </div>

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm font-semibold text-gray-300">
                                Total
                            </span>

                            <span
                                class="text-lg font-black text-green-400"
                                x-text="formatRupiah(total())">
                            </span>

                        </div>

                    </div>

                </div>

                <button
                    type="button"
                    @click="openSummary()"
                    class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-4 text-sm font-black text-white transition hover:bg-violet-700">

                    Lanjutkan Pembayaran

                </button>

                <p class="mt-3 text-center text-xs leading-relaxed text-gray-500">
                    Dengan melanjutkan, kamu memastikan data akun sudah benar.
                </p>

            </aside>

        </section>

        {{-- =========================================================
            CONFIRMATION MODAL
        ========================================================== --}}
        <div
            x-show="summaryOpen"
            x-cloak
            class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

            <div
                @click.outside="summaryOpen = false"
                class="my-auto w-full max-w-lg overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

                <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                    <div>

                        <h2 class="text-xl font-black text-white">
                            Konfirmasi Pesanan
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Periksa kembali data sebelum membuat invoice.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="summaryOpen = false"
                        class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white/5">

                        ✕

                    </button>

                </div>

                <div class="space-y-4 p-5 sm:p-7">

                    <div class="rounded-2xl bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Game
                        </p>

                        <p class="mt-1 font-black text-white">
                            {{ $game['name'] }}
                        </p>

                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                        <div class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                {{ $game['idLabel'] }}
                            </p>

                            <p
                                class="mt-1 wrap-break-word font-black text-white"
                                x-text="playerId">
                            </p>

                        </div>

                        @if ($game['requiresServer'])

                            <div class="rounded-2xl bg-white/5 p-4">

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

                    <div class="rounded-2xl bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Email Invoice
                        </p>

                        <p
                            class="mt-1 wrap-break-word font-black text-white"
                            x-text="customerEmail">
                        </p>

                    </div>

                    <div class="rounded-2xl bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Produk
                        </p>

                        <p
                            class="mt-1 font-black text-white"
                            x-text="selectedProduct()?.name ?? '-'">
                        </p>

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
                                x-text="formatRupiah(discount())">
                            </span>

                        </p>

                    </div>

                    <div class="rounded-2xl bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Payment Method
                        </p>

                        <p
                            class="mt-1 font-black text-white"
                            x-text="selectedPayment()?.name ?? '-'">
                        </p>

                    </div>

                    <div class="space-y-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Subtotal
                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="formatRupiah(subtotal())">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Biaya Admin
                            </span>

                            <span
                                class="font-semibold text-gray-200"
                                x-text="formatRupiah(adminFee())">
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
                                x-text="`- ${formatRupiah(discount())}`">
                            </span>

                        </div>

                    </div>

                    <div class="flex items-center justify-between rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                        <span class="text-sm font-semibold text-green-200">
                            Total Pembayaran
                        </span>

                        <span
                            class="text-lg font-black text-green-300"
                            x-text="formatRupiah(total())">
                        </span>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="summaryOpen = false"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">

                        Kembali

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                        Buat Invoice

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection
