@extends('layouts.public')

@section('content')

@php
    $slug = request()->route('slug') ?? 'mobile-legends';

    $games = [
        'mobile-legends' => [
            'name' => 'Mobile Legends',
            'shortName' => 'ML',
            'category' => 'MOBA',
            'publisher' => 'Moonton',
            'description' => 'Top up Diamond Mobile Legends cepat, aman, dan diproses otomatis.',
            'icon' => '⚔️',
            'gradient' => 'from-violet-600 via-indigo-800 to-slate-950',
            'accent' => 'violet',
            'requiresServer' => true,
            'idLabel' => 'User ID',
            'idPlaceholder' => 'Contoh: 123456789',
            'serverLabel' => 'Zone ID',
            'serverPlaceholder' => 'Contoh: 1234',
        ],

        'free-fire' => [
            'name' => 'Free Fire',
            'shortName' => 'FF',
            'category' => 'Battle Royale',
            'publisher' => 'Garena',
            'description' => 'Top up Diamond Free Fire dengan pilihan nominal lengkap.',
            'icon' => '🔥',
            'gradient' => 'from-red-600 via-orange-800 to-slate-950',
            'accent' => 'red',
            'requiresServer' => false,
            'idLabel' => 'Player ID',
            'idPlaceholder' => 'Contoh: 123456789',
            'serverLabel' => null,
            'serverPlaceholder' => null,
        ],

        'pubg-mobile' => [
            'name' => 'PUBG Mobile',
            'shortName' => 'PUBG',
            'category' => 'Battle Royale',
            'publisher' => 'Tencent Games',
            'description' => 'Isi ulang UC PUBG Mobile secara praktis dan cepat.',
            'icon' => '🎯',
            'gradient' => 'from-yellow-600 via-amber-800 to-slate-950',
            'accent' => 'yellow',
            'requiresServer' => false,
            'idLabel' => 'Player ID',
            'idPlaceholder' => 'Contoh: 5123456789',
            'serverLabel' => null,
            'serverPlaceholder' => null,
        ],

        'valorant' => [
            'name' => 'Valorant',
            'shortName' => 'VAL',
            'category' => 'FPS',
            'publisher' => 'Riot Games',
            'description' => 'Beli Valorant Points untuk skin, bundle, dan item favoritmu.',
            'icon' => '⚡',
            'gradient' => 'from-cyan-600 via-blue-800 to-slate-950',
            'accent' => 'cyan',
            'requiresServer' => true,
            'idLabel' => 'Riot ID',
            'idPlaceholder' => 'Contoh: PlayerName',
            'serverLabel' => 'Tagline',
            'serverPlaceholder' => 'Contoh: 1234',
        ],
    ];

    $game = $games[$slug] ?? $games['mobile-legends'];

    $products = [
        [
            'id' => 'ml-5',
            'name' => '5 Diamond',
            'description' => '5 Diamond Mobile Legends',
            'price' => 1800,
            'originalPrice' => null,
            'badge' => null,
            'icon' => '💎',
        ],
        [
            'id' => 'ml-12',
            'name' => '12 Diamond',
            'description' => '11 + 1 Bonus Diamond',
            'price' => 3900,
            'originalPrice' => null,
            'badge' => null,
            'icon' => '💎',
        ],
        [
            'id' => 'ml-28',
            'name' => '28 Diamond',
            'description' => '25 + 3 Bonus Diamond',
            'price' => 8500,
            'originalPrice' => null,
            'badge' => 'Popular',
            'icon' => '💎',
        ],
        [
            'id' => 'ml-59',
            'name' => '59 Diamond',
            'description' => '53 + 6 Bonus Diamond',
            'price' => 16500,
            'originalPrice' => 18000,
            'badge' => 'Hemat',
            'icon' => '💎',
        ],
        [
            'id' => 'ml-85',
            'name' => '85 Diamond',
            'description' => '77 + 8 Bonus Diamond',
            'price' => 23500,
            'originalPrice' => null,
            'badge' => null,
            'icon' => '💎',
        ],
        [
            'id' => 'ml-172',
            'name' => '172 Diamond',
            'description' => '156 + 16 Bonus Diamond',
            'price' => 46500,
            'originalPrice' => 50000,
            'badge' => 'Best Seller',
            'icon' => '💎',
        ],
        [
            'id' => 'ml-257',
            'name' => '257 Diamond',
            'description' => '234 + 23 Bonus Diamond',
            'price' => 68500,
            'originalPrice' => null,
            'badge' => null,
            'icon' => '💎',
        ],
        [
            'id' => 'ml-344',
            'name' => '344 Diamond',
            'description' => '312 + 32 Bonus Diamond',
            'price' => 91500,
            'originalPrice' => null,
            'badge' => null,
            'icon' => '💎',
        ],
        [
            'id' => 'ml-706',
            'name' => '706 Diamond',
            'description' => '625 + 81 Bonus Diamond',
            'price' => 185000,
            'originalPrice' => 195000,
            'badge' => 'Hemat',
            'icon' => '💎',
        ],
        [
            'id' => 'ml-weekly',
            'name' => 'Weekly Diamond Pass',
            'description' => 'Bonus Diamond selama 7 hari',
            'price' => 28500,
            'originalPrice' => null,
            'badge' => 'Subscription',
            'icon' => '🎟️',
        ],
    ];

    $payments = [
        [
            'id' => 'qris',
            'name' => 'QRIS',
            'description' => 'Scan menggunakan aplikasi pembayaran favoritmu.',
            'fee' => 0,
            'icon' => '▦',
            'badge' => 'Recommended',
        ],
        [
            'id' => 'gopay',
            'name' => 'GoPay',
            'description' => 'Bayar langsung menggunakan saldo GoPay.',
            'fee' => 1000,
            'icon' => '📱',
            'badge' => null,
        ],
        [
            'id' => 'dana',
            'name' => 'DANA',
            'description' => 'Bayar menggunakan saldo DANA.',
            'fee' => 1000,
            'icon' => '💳',
            'badge' => null,
        ],
        [
            'id' => 'ovo',
            'name' => 'OVO',
            'description' => 'Bayar menggunakan saldo OVO.',
            'fee' => 1000,
            'icon' => '🟣',
            'badge' => null,
        ],
        [
            'id' => 'bca-va',
            'name' => 'BCA Virtual Account',
            'description' => 'Transfer melalui ATM atau mobile banking.',
            'fee' => 4000,
            'icon' => '🏦',
            'badge' => null,
        ],
        [
            'id' => 'bri-va',
            'name' => 'BRI Virtual Account',
            'description' => 'Transfer melalui ATM atau mobile banking.',
            'fee' => 4000,
            'icon' => '🏧',
            'badge' => null,
        ],
    ];
@endphp

<div
    x-data="{
        products: @js($products),
        payments: @js($payments),

        selectedProductId: null,
        selectedPaymentId: null,

        userId: '',
        serverId: '',
        email: '',
        promoCode: '',

        promoApplied: false,
        promoDiscount: 0,

        formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(value);
        },

        selectedProduct() {
            return this.products.find((item) => {
                return item.id === this.selectedProductId;
            }) ?? null;
        },

        selectedPayment() {
            return this.payments.find((item) => {
                return item.id === this.selectedPaymentId;
            }) ?? null;
        },

        productPrice() {
            return this.selectedProduct()?.price ?? 0;
        },

        paymentFee() {
            return this.selectedPayment()?.fee ?? 0;
        },

        discount() {
            return this.promoApplied ? this.promoDiscount : 0;
        },

        total() {
            return Math.max(
                this.productPrice() + this.paymentFee() - this.discount(),
                0
            );
        },

        selectProduct(id) {
            this.selectedProductId = id;
        },

        selectPayment(id) {
            this.selectedPaymentId = id;
        },

        applyPromo() {
            if (this.promoCode.trim().toUpperCase() === 'HEMAT10') {
                this.promoApplied = true;
                this.promoDiscount = 5000;

                showToast(
                    'success',
                    'Promo HEMAT10 berhasil digunakan. Kamu mendapat potongan Rp 5.000.'
                );

                return;
            }

            this.promoApplied = false;
            this.promoDiscount = 0;

            showToast(
                'warning',
                'Kode promo tidak valid. Gunakan HEMAT10 untuk mencoba preview.'
            );
        },

        openCheckout() {
            if (this.userId.trim() === '') {
                showToast('warning', 'Masukkan ID akun game terlebih dahulu.');

                return;
            }

            @if($game['requiresServer'])
                if (this.serverId.trim() === '') {
                    showToast('warning', 'Masukkan {{ $game['serverLabel'] }} terlebih dahulu.');

                    return;
                }
            @endif

            if (!this.selectedProduct()) {
                showToast('warning', 'Pilih nominal top up terlebih dahulu.');

                return;
            }

            if (!this.selectedPayment()) {
                showToast('warning', 'Pilih metode pembayaran terlebih dahulu.');

                return;
            }

            if (this.email.trim() === '') {
                showToast('warning', 'Masukkan email untuk menerima invoice.');

                return;
            }

            openModal('checkoutConfirmationModal');
        },

        confirmCheckout() {
            closeModal('checkoutConfirmationModal');

            showToast(
                'success',
                'Checkout berhasil dibuat sebagai preview UI. Backend transaksi akan dihubungkan pada tahap berikutnya.'
            );
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO GAME DETAIL
    ========================================================== --}}
    <section class="relative overflow-hidden">

        <div class="absolute inset-0 bg-linear-to-br {{ $game['gradient'] }}">
        </div>

        <div class="absolute inset-0 bg-black/45">
        </div>

        <div class="absolute -left-20 top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl">
        </div>

        <div class="absolute -right-20 bottom-0 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl">
        </div>

        <div class="relative mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">

            {{-- Breadcrumb --}}
            <div class="responsive-scroll">

                <div class="flex min-w-max items-center gap-2 text-xs text-white/70 sm:text-sm">

                    <a
                        href="{{ route('home') }}"
                        class="transition hover:text-white">

                        Home

                    </a>

                    <span>
                        /
                    </span>

                    <a
                        href="{{ route('games.index') }}"
                        class="transition hover:text-white">

                        Games

                    </a>

                    <span>
                        /
                    </span>

                    <span class="font-bold text-white">

                        {{ $game['name'] }}

                    </span>

                </div>

            </div>

            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">

                <div class="flex min-w-0 flex-col gap-5 min-[420px]:flex-row min-[420px]:items-center">

                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-[26px] border border-white/20 bg-white/10 text-5xl shadow-2xl backdrop-blur-xl sm:h-28 sm:w-28 sm:rounded-4xl sm:text-6xl">

                        {{ $game['icon'] }}

                    </div>

                    <div class="min-w-0">

                        <div class="flex flex-wrap items-center gap-2">

                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-bold backdrop-blur-xl">

                                {{ $game['category'] }}

                            </span>

                            <span class="rounded-full border border-green-500/20 bg-green-500/15 px-3 py-1.5 text-xs font-bold text-green-300 backdrop-blur-xl">

                                ✅ Online

                            </span>

                        </div>

                        <h1 class="mt-4 wrap-break-word text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                            {{ $game['name'] }}

                        </h1>

                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">

                            {{ $game['description'] }}

                        </p>

                        <p class="mt-3 text-xs text-white/60 sm:text-sm">

                            Publisher: {{ $game['publisher'] }}

                        </p>

                    </div>

                </div>

                <a
                    href="{{ route('games.index') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/20 bg-white/10 px-5 py-3.5 text-sm font-bold backdrop-blur-xl transition hover:bg-white/20 lg:w-auto">

                    ← Kembali ke Games

                </a>

            </div>

        </div>

    </section>

    {{-- =========================================================
        CHECKOUT CONTENT
    ========================================================== --}}
    <section class="py-10 sm:py-14 lg:py-16">

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-8 lg:px-8 xl:grid-cols-[minmax(0,1fr)_390px]">

            {{-- =====================================================
                LEFT COLUMN
            ====================================================== --}}
            <div class="min-w-0 space-y-6">

                {{-- =================================================
                    STEP 1 — ACCOUNT INFORMATION
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <div class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black sm:h-12 sm:w-12">
                                1
                            </div>

                            <div class="min-w-0">

                                <h2 class="text-lg font-black sm:text-xl">
                                    Masukkan Data Akun
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Pastikan data akun game sudah benar sebelum melakukan pembayaran.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-5 sm:p-6">

                        <div class="grid grid-cols-1 gap-5 {{ $game['requiresServer'] ? 'sm:grid-cols-2' : '' }}">

                            <div>

                                <label
                                    for="user_id"
                                    class="block text-sm font-semibold text-gray-300">

                                    {{ $game['idLabel'] }}

                                    <span class="text-red-400">
                                        *
                                    </span>

                                </label>

                                <input
                                    id="user_id"
                                    name="user_id"
                                    x-model="userId"
                                    type="text"
                                    placeholder="{{ $game['idPlaceholder'] }}"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                            </div>

                            @if($game['requiresServer'])

                                <div>

                                    <label
                                        for="server_id"
                                        class="block text-sm font-semibold text-gray-300">

                                        {{ $game['serverLabel'] }}

                                        <span class="text-red-400">
                                            *
                                        </span>

                                    </label>

                                    <input
                                        id="server_id"
                                        name="server_id"
                                        x-model="serverId"
                                        type="text"
                                        placeholder="{{ $game['serverPlaceholder'] }}"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                                </div>

                            @endif

                        </div>

                        <div class="mt-5 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4 sm:p-5">

                            <div class="flex items-start gap-3">

                                <div class="shrink-0 text-xl">
                                    ℹ️
                                </div>

                                <div class="min-w-0">

                                    <h3 class="font-black text-cyan-300">
                                        Cara Menemukan Data Akun
                                    </h3>

                                    <p class="mt-2 text-sm leading-relaxed text-gray-300">

                                        Buka profile pada game {{ $game['name'] }}, lalu salin
                                        {{ $game['idLabel'] }}

                                        @if($game['requiresServer'])
                                            dan {{ $game['serverLabel'] }}
                                        @endif

                                        dengan benar.

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </article>

                {{-- =================================================
                    STEP 2 — PRODUCT SELECTION
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <div class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black sm:h-12 sm:w-12">
                                2
                            </div>

                            <div class="min-w-0">

                                <h2 class="text-lg font-black sm:text-xl">
                                    Pilih Nominal Top Up
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Pilih produk sesuai kebutuhanmu.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-5 sm:p-6">

                        <div class="grid grid-cols-1 gap-3 min-[380px]:grid-cols-2 xl:grid-cols-3">

                            <template
                                x-for="product in products"
                                :key="product.id">

                                <button
                                    type="button"
                                    @click="selectProduct(product.id)"
                                    :class="selectedProductId === product.id
                                        ? 'border-violet-500 bg-violet-500/15 ring-4 ring-violet-500/10'
                                        : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'"
                                    class="relative min-w-0 rounded-[22px] border p-4 text-left transition sm:rounded-3xl sm:p-5">

                                    <span
                                        x-show="product.badge"
                                        x-text="product.badge"
                                        class="absolute right-3 top-3 max-w-24 truncate rounded-full border border-violet-500/20 bg-violet-500/15 px-2.5 py-1 text-[10px] font-bold text-violet-300">
                                    </span>

                                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-violet-500/20 text-lg sm:h-12 sm:w-12 sm:text-xl">

                                        <span x-text="product.icon"></span>

                                    </div>

                                    <h3
                                        x-text="product.name"
                                        class="mt-4 wrap-break-word text-sm font-black sm:text-base">
                                    </h3>

                                    <p
                                        x-text="product.description"
                                        class="mt-2 text-xs leading-relaxed text-gray-500">
                                    </p>

                                    <div class="mt-4">

                                        <p
                                            x-show="product.originalPrice"
                                            x-text="formatRupiah(product.originalPrice)"
                                            class="text-xs text-gray-500 line-through">
                                        </p>

                                        <p
                                            x-text="formatRupiah(product.price)"
                                            class="mt-1 text-sm font-black text-violet-400 sm:text-base">
                                        </p>

                                    </div>

                                </button>

                            </template>

                        </div>

                    </div>

                </article>

                {{-- =================================================
                    STEP 3 — PAYMENT METHOD
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <div class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black sm:h-12 sm:w-12">
                                3
                            </div>

                            <div class="min-w-0">

                                <h2 class="text-lg font-black sm:text-xl">
                                    Pilih Metode Pembayaran
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Gunakan metode pembayaran yang paling nyaman.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="p-5 sm:p-6">

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                            <template
                                x-for="payment in payments"
                                :key="payment.id">

                                <button
                                    type="button"
                                    @click="selectPayment(payment.id)"
                                    :class="selectedPaymentId === payment.id
                                        ? 'border-violet-500 bg-violet-500/15 ring-4 ring-violet-500/10'
                                        : 'border-white/10 bg-white/5 hover:border-violet-500/40 hover:bg-white/10'"
                                    class="relative min-w-0 rounded-[22px] border p-4 text-left transition sm:rounded-3xl sm:p-5">

                                    <div class="flex items-start gap-3">

                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">

                                            <span x-text="payment.icon"></span>

                                        </div>

                                        <div class="min-w-0 flex-1">

                                            <div class="flex flex-wrap items-center gap-2">

                                                <h3
                                                    x-text="payment.name"
                                                    class="wrap-break-word text-sm font-black sm:text-base">
                                                </h3>

                                                <span
                                                    x-show="payment.badge"
                                                    x-text="payment.badge"
                                                    class="rounded-full border border-green-500/20 bg-green-500/10 px-2.5 py-1 text-[10px] font-bold text-green-400">
                                                </span>

                                            </div>

                                            <p
                                                x-text="payment.description"
                                                class="mt-2 text-xs leading-relaxed text-gray-500">
                                            </p>

                                            <p
                                                class="mt-3 text-xs font-bold text-cyan-400">

                                                Biaya:

                                                <span
                                                    x-text="payment.fee === 0
                                                        ? 'Gratis'
                                                        : formatRupiah(payment.fee)">
                                                </span>

                                            </p>

                                        </div>

                                    </div>

                                </button>

                            </template>

                        </div>

                    </div>

                </article>

                {{-- =================================================
                    STEP 4 — CONTACT AND PROMO
                ================================================== --}}
                <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                    <div class="border-b border-white/10 p-5 sm:p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black sm:h-12 sm:w-12">
                                4
                            </div>

                            <div class="min-w-0">

                                <h2 class="text-lg font-black sm:text-xl">
                                    Informasi Kontak dan Promo
                                </h2>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Invoice dan status transaksi akan dikirim melalui email.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="space-y-5 p-5 sm:p-6">

                        <div>

                            <label
                                for="customer_email"
                                class="block text-sm font-semibold text-gray-300">

                                Email

                                <span class="text-red-400">
                                    *
                                </span>

                            </label>

                            <input
                                id="customer_email"
                                name="customer_email"
                                x-model="email"
                                type="email"
                                placeholder="email@example.com"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                        </div>

                        <div>

                            <label
                                for="promo_code"
                                class="block text-sm font-semibold text-gray-300">

                                Promo Code

                                <span class="text-xs font-normal text-gray-500">
                                    — opsional
                                </span>

                            </label>

                            <div class="mt-3 flex flex-col gap-3 min-[440px]:flex-row">

                                <input
                                    id="promo_code"
                                    name="promo_code"
                                    x-model="promoCode"
                                    type="text"
                                    placeholder="Coba gunakan HEMAT10"
                                    class="min-w-0 flex-1 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                                <button
                                    type="button"
                                    @click="applyPromo()"
                                    class="rounded-2xl border border-violet-500/30 bg-violet-500/10 px-5 py-4 text-sm font-bold text-violet-300 transition hover:bg-violet-500/20">

                                    Gunakan Promo

                                </button>

                            </div>

                        </div>

                        <div
                            x-show="promoApplied"
                            x-cloak
                            class="rounded-3xl border border-green-500/20 bg-green-500/10 p-4">

                            <div class="flex items-start gap-3">

                                <div class="shrink-0">
                                    ✅
                                </div>

                                <p class="text-sm leading-relaxed text-green-300">
                                    Promo HEMAT10 aktif. Total pembayaran mendapatkan potongan Rp 5.000.
                                </p>

                            </div>

                        </div>

                    </div>

                </article>

                {{-- Mobile Summary --}}
                <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 lg:hidden">

                    <h2 class="text-lg font-black">
                        Ringkasan Pembayaran
                    </h2>

                    <div class="mt-5 space-y-3 text-sm">

                        <div class="flex items-start justify-between gap-4">

                            <span class="text-gray-400">
                                Produk
                            </span>

                            <span
                                x-text="selectedProduct()?.name ?? 'Belum dipilih'"
                                class="max-w-[55%] text-right font-bold">
                            </span>

                        </div>

                        <div class="flex items-start justify-between gap-4">

                            <span class="text-gray-400">
                                Harga
                            </span>

                            <span
                                x-text="formatRupiah(productPrice())"
                                class="font-bold">
                            </span>

                        </div>

                        <div class="flex items-start justify-between gap-4">

                            <span class="text-gray-400">
                                Biaya Pembayaran
                            </span>

                            <span
                                x-text="formatRupiah(paymentFee())"
                                class="font-bold">
                            </span>

                        </div>

                        <div
                            x-show="promoApplied"
                            class="flex items-start justify-between gap-4 text-green-400">

                            <span>
                                Diskon Promo
                            </span>

                            <span
                                x-text="'- ' + formatRupiah(discount())"
                                class="font-bold">
                            </span>

                        </div>

                    </div>

                    <div class="my-5 border-t border-white/10">
                    </div>

                    <div class="flex items-center justify-between gap-4">

                        <span class="font-bold">
                            Total Pembayaran
                        </span>

                        <span
                            x-text="formatRupiah(total())"
                            class="text-xl font-black text-violet-400">
                        </span>

                    </div>

                    <button
                        type="button"
                        @click="openCheckout()"
                        class="mt-5 w-full rounded-2xl bg-violet-600 px-5 py-4 font-bold transition hover:bg-violet-700">

                        Lanjutkan Checkout

                    </button>

                </article>

            </div>

            {{-- =====================================================
                RIGHT COLUMN — STICKY SUMMARY
            ====================================================== --}}
            <aside class="hidden min-w-0 lg:block">

                <div class="sticky top-24 space-y-5">

                    <article class="rounded-4xl border border-white/10 bg-slate-900 p-6">

                        <div class="flex items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                                {{ $game['icon'] }}
                            </div>

                            <div class="min-w-0">

                                <p class="text-xs font-semibold text-violet-400">
                                    Order Summary
                                </p>

                                <h2 class="mt-2 wrap-break-word text-xl font-black">
                                    {{ $game['name'] }}
                                </h2>

                            </div>

                        </div>

                        <div class="mt-6 space-y-4 text-sm">

                            <div class="flex items-start justify-between gap-4">

                                <span class="text-gray-400">
                                    Produk
                                </span>

                                <span
                                    x-text="selectedProduct()?.name ?? 'Belum dipilih'"
                                    class="max-w-[55%] text-right font-bold">
                                </span>

                            </div>

                            <div class="flex items-start justify-between gap-4">

                                <span class="text-gray-400">
                                    Pembayaran
                                </span>

                                <span
                                    x-text="selectedPayment()?.name ?? 'Belum dipilih'"
                                    class="max-w-[55%] text-right font-bold">
                                </span>

                            </div>

                            <div class="flex items-start justify-between gap-4">

                                <span class="text-gray-400">
                                    Harga Produk
                                </span>

                                <span
                                    x-text="formatRupiah(productPrice())"
                                    class="font-bold">
                                </span>

                            </div>

                            <div class="flex items-start justify-between gap-4">

                                <span class="text-gray-400">
                                    Biaya Pembayaran
                                </span>

                                <span
                                    x-text="formatRupiah(paymentFee())"
                                    class="font-bold">
                                </span>

                            </div>

                            <div
                                x-show="promoApplied"
                                class="flex items-start justify-between gap-4 text-green-400">

                                <span>
                                    Diskon Promo
                                </span>

                                <span
                                    x-text="'- ' + formatRupiah(discount())"
                                    class="font-bold">
                                </span>

                            </div>

                        </div>

                        <div class="my-6 border-t border-white/10">
                        </div>

                        <div class="flex items-center justify-between gap-4">

                            <span class="font-bold">
                                Total
                            </span>

                            <span
                                x-text="formatRupiah(total())"
                                class="text-2xl font-black text-violet-400">
                            </span>

                        </div>

                        <button
                            type="button"
                            @click="openCheckout()"
                            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-4 font-bold transition hover:bg-violet-700">

                            Lanjutkan Checkout

                        </button>

                        <p class="mt-4 text-center text-xs leading-relaxed text-gray-500">
                            Dengan melanjutkan checkout, kamu menyetujui syarat dan ketentuan layanan.
                        </p>

                    </article>

                    <article class="rounded-[28px] border border-green-500/20 bg-green-500/10 p-5">

                        <div class="flex items-start gap-3">

                            <div class="shrink-0 text-xl">
                                🔒
                            </div>

                            <div>

                                <h3 class="font-black text-green-300">
                                    Pembayaran Aman
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-300">
                                    Checkout diproses melalui payment gateway terpercaya.
                                </p>

                            </div>

                        </div>

                    </article>

                </div>

            </aside>

        </div>

    </section>

    {{-- =========================================================
        SUPPORT CTA
    ========================================================== --}}
    <section class="border-t border-white/10 bg-slate-900/50 py-12 sm:py-16">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            <article class="flex flex-col gap-5 rounded-[26px] border border-cyan-500/20 bg-cyan-500/10 p-5 sm:rounded-[34px] sm:p-6 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex min-w-0 items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">
                        💬
                    </div>

                    <div class="min-w-0">

                        <h2 class="text-lg font-black text-cyan-300 sm:text-xl">
                            Mengalami Kendala Saat Top Up?
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-300">
                            Hubungi customer support jika mengalami masalah saat mengisi data atau melakukan pembayaran.
                        </p>

                    </div>

                </div>

                <button
                    type="button"
                    onclick="showToast('info', 'Fitur customer support akan tersedia setelah backend terhubung.')"
                    class="w-full rounded-2xl bg-cyan-600 px-5 py-3.5 text-sm font-bold transition hover:bg-cyan-700 lg:w-auto">

                    Hubungi Support

                </button>

            </article>

        </div>

    </section>

    {{-- =========================================================
        CHECKOUT CONFIRMATION MODAL
    ========================================================== --}}
    <x-modals.modal
        id="checkoutConfirmationModal"
        maxWidth="max-w-xl">

        <x-modals.modal-header>

            <h2 class="text-xl font-black sm:text-2xl">
                Konfirmasi Checkout
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Periksa kembali data transaksi sebelum melanjutkan pembayaran.
            </p>

        </x-modals.modal-header>

        <x-modals.modal-body>

            <div class="space-y-5">

                <div class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                    <div class="flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                            {{ $game['icon'] }}
                        </div>

                        <div class="min-w-0">

                            <p class="text-xs font-semibold text-violet-300">
                                Game
                            </p>

                            <h3 class="mt-2 wrap-break-word text-lg font-black">
                                {{ $game['name'] }}
                            </h3>

                        </div>

                    </div>

                </div>

                <div class="space-y-3 rounded-3xl border border-white/10 bg-white/5 p-5 text-sm">

                    <div class="flex items-start justify-between gap-4">

                        <span class="text-gray-400">
                            {{ $game['idLabel'] }}
                        </span>

                        <span
                            x-text="userId || '-'"
                            class="max-w-[55%] wrap-break-word text-right font-bold">
                        </span>

                    </div>

                    @if($game['requiresServer'])

                        <div class="flex items-start justify-between gap-4">

                            <span class="text-gray-400">
                                {{ $game['serverLabel'] }}
                            </span>

                            <span
                                x-text="serverId || '-'"
                                class="max-w-[55%] wrap-break-word text-right font-bold">
                            </span>

                        </div>

                    @endif

                    <div class="flex items-start justify-between gap-4">

                        <span class="text-gray-400">
                            Produk
                        </span>

                        <span
                            x-text="selectedProduct()?.name ?? '-'"
                            class="max-w-[55%] wrap-break-word text-right font-bold">
                        </span>

                    </div>

                    <div class="flex items-start justify-between gap-4">

                        <span class="text-gray-400">
                            Pembayaran
                        </span>

                        <span
                            x-text="selectedPayment()?.name ?? '-'"
                            class="max-w-[55%] wrap-break-word text-right font-bold">
                        </span>

                    </div>

                    <div class="flex items-start justify-between gap-4">

                        <span class="text-gray-400">
                            Email
                        </span>

                        <span
                            x-text="email || '-'"
                            class="max-w-[55%] wrap-break-word text-right font-bold">
                        </span>

                    </div>

                </div>

                <div class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                    <div class="flex items-center justify-between gap-4">

                        <span class="font-bold text-gray-200">
                            Total Pembayaran
                        </span>

                        <span
                            x-text="formatRupiah(total())"
                            class="text-xl font-black text-green-400">
                        </span>

                    </div>

                </div>

                <div class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                    <div class="flex items-start gap-3">

                        <div class="shrink-0">
                            ⚠️
                        </div>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Pastikan data akun sudah benar. Kesalahan input ID dapat menyebabkan produk masuk ke akun yang salah.
                        </p>

                    </div>

                </div>

            </div>

        </x-modals.modal-body>

        <x-modals.modal-footer>

            <x-ui.secondary-button
                type="button"
                onclick="closeModal('checkoutConfirmationModal')">

                Kembali

            </x-ui.secondary-button>

            <button
                type="button"
                @click="confirmCheckout()"
                class="rounded-2xl bg-violet-600 px-5 py-3 font-bold transition hover:bg-violet-700">

                Buat Pesanan

            </button>

        </x-modals.modal-footer>

    </x-modals.modal>

</div>

@endsection
