@extends('layouts.public')

@section('content')

@php
    $promos = [
        [
            'id' => 'promo-ml-20',
            'title' => 'Diskon 20% Mobile Legends',
            'shortTitle' => 'MLBB Special Discount',
            'category' => 'Game Discount',
            'categoryKey' => 'game',
            'description' => 'Nikmati diskon spesial untuk pembelian Diamond Mobile Legends selama periode promo.',
            'code' => 'MLBB20',
            'discount' => '20%',
            'minimum' => 'Minimum transaksi Rp 50.000',
            'period' => '28 Mei – 10 Juni 2026',
            'expires' => '10 Juni 2026',
            'status' => 'active',
            'icon' => '⚔️',
            'gradient' => 'from-violet-600 via-indigo-800 to-slate-950',
            'badge' => 'Popular',
            'badgeClass' => 'border-violet-500/20 bg-violet-500/20 text-violet-200',
            'terms' => [
                'Berlaku untuk seluruh produk Mobile Legends.',
                'Minimum transaksi Rp 50.000.',
                'Maksimal potongan Rp 20.000.',
                'Satu akun hanya dapat menggunakan promo satu kali.',
                'Promo tidak dapat digabungkan dengan promo lainnya.',
            ],
        ],
        [
            'id' => 'promo-ff-cashback',
            'title' => 'Cashback Free Fire hingga 30%',
            'shortTitle' => 'Free Fire Cashback',
            'category' => 'Cashback',
            'categoryKey' => 'cashback',
            'description' => 'Dapatkan cashback menarik ketika melakukan top up Diamond Free Fire.',
            'code' => 'FFCASH30',
            'discount' => '30%',
            'minimum' => 'Minimum transaksi Rp 30.000',
            'period' => '28 Mei – 5 Juni 2026',
            'expires' => '5 Juni 2026',
            'status' => 'active',
            'icon' => '🔥',
            'gradient' => 'from-red-600 via-orange-800 to-slate-950',
            'badge' => 'Cashback',
            'badgeClass' => 'border-red-500/20 bg-red-500/20 text-red-200',
            'terms' => [
                'Berlaku untuk produk Diamond Free Fire.',
                'Minimum transaksi Rp 30.000.',
                'Cashback masuk ke saldo internal akun.',
                'Cashback maksimal Rp 15.000.',
                'Guest checkout tidak memperoleh cashback saldo.',
            ],
        ],
        [
            'id' => 'promo-midnight-sale',
            'title' => 'Promo Midnight Sale',
            'shortTitle' => 'Midnight Flash Sale',
            'category' => 'Flash Sale',
            'categoryKey' => 'flash-sale',
            'description' => 'Harga spesial untuk beberapa produk pilihan mulai pukul 00:00 hingga 02:00 WIB.',
            'code' => 'MIDNIGHT',
            'discount' => '25%',
            'minimum' => 'Produk tertentu',
            'period' => 'Setiap hari, 00:00 – 02:00 WIB',
            'expires' => 'Berakhir dalam beberapa jam',
            'status' => 'active',
            'icon' => '⚡',
            'gradient' => 'from-cyan-600 via-blue-800 to-slate-950',
            'badge' => 'Flash Sale',
            'badgeClass' => 'border-cyan-500/20 bg-cyan-500/20 text-cyan-100',
            'terms' => [
                'Promo hanya aktif pada pukul 00:00–02:00 WIB.',
                'Berlaku untuk produk bertanda Flash Sale.',
                'Kuota promo terbatas setiap hari.',
                'Potongan maksimal Rp 25.000.',
                'Promo otomatis berakhir ketika kuota habis.',
            ],
        ],
        [
            'id' => 'promo-member-bonus',
            'title' => 'Bonus Upgrade Membership',
            'shortTitle' => 'Membership Upgrade Bonus',
            'category' => 'Membership',
            'categoryKey' => 'membership',
            'description' => 'Upgrade membership dan dapatkan bonus saldo untuk transaksi berikutnya.',
            'code' => 'MEMBERVIP',
            'discount' => 'Bonus Rp 15K',
            'minimum' => 'Khusus member baru',
            'period' => '28 Mei – 30 Juni 2026',
            'expires' => '30 Juni 2026',
            'status' => 'active',
            'icon' => '⭐',
            'gradient' => 'from-yellow-600 via-amber-800 to-slate-950',
            'badge' => 'Membership',
            'badgeClass' => 'border-yellow-500/20 bg-yellow-500/20 text-yellow-100',
            'terms' => [
                'Berlaku untuk user yang baru melakukan upgrade membership.',
                'Bonus saldo diberikan setelah upgrade berhasil.',
                'Saldo bonus tidak dapat dicairkan.',
                'Saldo bonus dapat digunakan untuk transaksi top up.',
                'Promo hanya berlaku satu kali per akun.',
            ],
        ],
        [
            'id' => 'promo-qris-weekend',
            'title' => 'QRIS Weekend Cashback',
            'shortTitle' => 'Weekend QRIS Special',
            'category' => 'Payment',
            'categoryKey' => 'payment',
            'description' => 'Gunakan QRIS pada akhir pekan dan dapatkan cashback pembayaran.',
            'code' => 'QRISWEEKEND',
            'discount' => '10%',
            'minimum' => 'Minimum transaksi Rp 25.000',
            'period' => 'Setiap Sabtu dan Minggu',
            'expires' => 'Aktif setiap akhir pekan',
            'status' => 'active',
            'icon' => '▦',
            'gradient' => 'from-green-600 via-emerald-800 to-slate-950',
            'badge' => 'Payment',
            'badgeClass' => 'border-green-500/20 bg-green-500/20 text-green-100',
            'terms' => [
                'Promo hanya berlaku pada hari Sabtu dan Minggu.',
                'Gunakan metode pembayaran QRIS.',
                'Minimum transaksi Rp 25.000.',
                'Cashback maksimal Rp 10.000.',
                'Kuota cashback terbatas.',
            ],
        ],
        [
            'id' => 'promo-valorant-june',
            'title' => 'Valorant Points June Special',
            'shortTitle' => 'Valorant June Event',
            'category' => 'Upcoming Event',
            'categoryKey' => 'game',
            'description' => 'Promo Valorant Points akan hadir pada awal bulan Juni.',
            'code' => 'VALJUNE',
            'discount' => '15%',
            'minimum' => 'Minimum transaksi Rp 75.000',
            'period' => '1 Juni – 15 Juni 2026',
            'expires' => 'Segera hadir',
            'status' => 'upcoming',
            'icon' => '🎯',
            'gradient' => 'from-fuchsia-600 via-violet-800 to-slate-950',
            'badge' => 'Coming Soon',
            'badgeClass' => 'border-fuchsia-500/20 bg-fuchsia-500/20 text-fuchsia-100',
            'terms' => [
                'Promo mulai aktif pada 1 Juni 2026.',
                'Berlaku untuk produk Valorant Points.',
                'Minimum transaksi Rp 75.000.',
                'Kode promo belum dapat digunakan sebelum periode dimulai.',
                'Detail promo dapat berubah sebelum periode aktif.',
            ],
        ],
        [
            'id' => 'promo-pubg-pass',
            'title' => 'PUBG Royale Pass Discount',
            'shortTitle' => 'PUBG Pass Discount',
            'category' => 'Game Discount',
            'categoryKey' => 'game',
            'description' => 'Diskon pembelian UC dan Royale Pass PUBG Mobile.',
            'code' => 'PUBGPASS',
            'discount' => '12%',
            'minimum' => 'Minimum transaksi Rp 50.000',
            'period' => '1 Mei – 20 Mei 2026',
            'expires' => 'Berakhir 20 Mei 2026',
            'status' => 'expired',
            'icon' => '🎯',
            'gradient' => 'from-gray-600 via-slate-800 to-slate-950',
            'badge' => 'Expired',
            'badgeClass' => 'border-gray-500/20 bg-gray-500/20 text-gray-300',
            'terms' => [
                'Promo sudah berakhir.',
                'Kode promo tidak lagi dapat digunakan.',
                'Riwayat promo tetap ditampilkan sebagai informasi.',
            ],
        ],
        [
            'id' => 'promo-steam-wallet',
            'title' => 'Steam Wallet Holiday Promo',
            'shortTitle' => 'Steam Wallet Holiday',
            'category' => 'Voucher',
            'categoryKey' => 'voucher',
            'description' => 'Dapatkan harga spesial untuk pembelian voucher Steam Wallet.',
            'code' => 'STEAMHOLIDAY',
            'discount' => '10%',
            'minimum' => 'Minimum transaksi Rp 100.000',
            'period' => '10 Mei – 25 Mei 2026',
            'expires' => 'Berakhir 25 Mei 2026',
            'status' => 'expired',
            'icon' => '🎫',
            'gradient' => 'from-gray-600 via-blue-950 to-slate-950',
            'badge' => 'Expired',
            'badgeClass' => 'border-gray-500/20 bg-gray-500/20 text-gray-300',
            'terms' => [
                'Promo sudah berakhir.',
                'Berlaku sebelumnya untuk voucher Steam Wallet.',
                'Kode promo sudah tidak aktif.',
            ],
        ],
    ];

    $featuredPromos = array_slice($promos, 0, 3);
@endphp

<div
    x-data="{
        promos: @js($promos),

        search: '',
        category: 'all',
        status: 'all',

        selectedPromo: null,

        hours: 1,
        minutes: 42,
        seconds: 18,

        init() {
            window.setInterval(() => {
                if (this.seconds > 0) {
                    this.seconds--;

                    return;
                }

                if (this.minutes > 0) {
                    this.minutes--;
                    this.seconds = 59;

                    return;
                }

                if (this.hours > 0) {
                    this.hours--;
                    this.minutes = 59;
                    this.seconds = 59;

                    return;
                }

                this.hours = 1;
                this.minutes = 59;
                this.seconds = 59;
            }, 1000);
        },

        padded(value) {
            return String(value).padStart(2, '0');
        },

        matches(promo) {
            const normalizedSearch = this.search.trim().toLowerCase();

            const matchesSearch =
                normalizedSearch === '' ||
                promo.title.toLowerCase().includes(normalizedSearch) ||
                promo.code.toLowerCase().includes(normalizedSearch) ||
                promo.category.toLowerCase().includes(normalizedSearch);

            const matchesCategory =
                this.category === 'all' ||
                promo.categoryKey === this.category;

            const matchesStatus =
                this.status === 'all' ||
                promo.status === this.status;

            return matchesSearch && matchesCategory && matchesStatus;
        },

        visibleCount() {
            return this.promos.filter((promo) => {
                return this.matches(promo);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.category = 'all';
            this.status = 'all';

            showToast('info', 'Filter promo berhasil direset.');
        },

        openPromoDetail(promo) {
            this.selectedPromo = promo;

            openModal('promoDetailModal');
        },

        copyPromoCode(code, promoStatus = 'active') {
            if (promoStatus === 'expired') {
                showToast('warning', 'Kode promo sudah kedaluwarsa.');

                return;
            }

            if (promoStatus === 'upcoming') {
                showToast('info', 'Promo belum aktif. Simpan kode dan gunakan saat periode dimulai.');
            }

            if (!navigator.clipboard) {
                showToast('warning', `Salin kode promo secara manual: ${code}`);

                return;
            }

            navigator.clipboard
                .writeText(code)
                .then(() => {
                    showToast('success', `Kode promo ${code} berhasil disalin.`);
                })
                .catch(() => {
                    showToast('warning', `Salin kode promo secara manual: ${code}`);
                });
        },

        statusLabel(status) {
            const labels = {
                active: 'Active',
                upcoming: 'Upcoming',
                expired: 'Expired'
            };

            return labels[status] ?? status;
        },

        statusClass(status) {
            const classes = {
                active: 'border-green-500/20 bg-green-500/10 text-green-400',
                upcoming: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                expired: 'border-gray-500/20 bg-gray-500/10 text-gray-400'
            };

            return classes[status] ?? classes.expired;
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO SECTION
    ========================================================== --}}
    <section class="relative overflow-hidden">

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.30),transparent_38%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.16),transparent_34%)]">
        </div>

        <div class="absolute -left-20 top-20 h-64 w-64 rounded-full bg-violet-600/20 blur-3xl sm:h-80 sm:w-80">
        </div>

        <div class="absolute -right-20 bottom-0 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl sm:h-80 sm:w-80">
        </div>

        <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-2 lg:items-center lg:gap-12 lg:px-8 lg:py-20">

            {{-- Left --}}
            <div class="min-w-0">

                <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-300 sm:px-4 sm:text-sm">

                    <span class="shrink-0">
                        🎁
                    </span>

                    <span class="truncate sm:whitespace-normal">
                        Promo dan Event Spesial
                    </span>

                </span>

                <h1 class="mt-5 text-4xl font-black leading-[1.1] sm:text-5xl lg:text-6xl">

                    Nikmati Promo

                    <span class="gradient-text block sm:inline">
                        Terbaik Setiap Hari
                    </span>

                </h1>

                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">

                    Gunakan kode promo, dapatkan diskon, nikmati cashback,
                    dan temukan event menarik untuk berbagai game favoritmu.

                </p>

                <div class="mt-7 grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">

                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:min-w-32">

                        <p class="text-2xl font-black text-violet-400">
                            12+
                        </p>

                        <p class="mt-1 text-xs text-gray-400 sm:text-sm">
                            Promo Aktif
                        </p>

                    </article>

                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:min-w-32">

                        <p class="text-2xl font-black text-cyan-400">
                            30%
                        </p>

                        <p class="mt-1 text-xs text-gray-400 sm:text-sm">
                            Cashback Maksimal
                        </p>

                    </article>

                </div>

            </div>

            {{-- Flash Sale Card --}}
            <article class="relative overflow-hidden rounded-[26px] border border-cyan-500/20 bg-linear-to-br from-cyan-700 via-blue-900 to-slate-950 p-5 shadow-2xl sm:rounded-[38px] sm:p-7">

                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10 blur-3xl">
                </div>

                <div class="relative">

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <span class="inline-flex rounded-full border border-white/15 bg-white/10 px-3 py-2 text-xs font-bold backdrop-blur-xl sm:px-4 sm:text-sm">

                                ⚡ Flash Sale Active

                            </span>

                            <h2 class="mt-5 text-2xl font-black leading-tight sm:text-3xl">

                                Midnight Sale Berakhir dalam

                            </h2>

                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl sm:h-14 sm:w-14">
                            ⏳
                        </div>

                    </div>

                    {{-- Countdown --}}
                    <div class="mt-6 grid grid-cols-3 gap-3 sm:gap-4">

                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 text-center backdrop-blur-xl">

                            <p
                                x-text="padded(hours)"
                                class="text-2xl font-black sm:text-3xl">
                            </p>

                            <p class="mt-1 text-[10px] uppercase tracking-widest text-white/70 sm:text-xs">
                                Jam
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 text-center backdrop-blur-xl">

                            <p
                                x-text="padded(minutes)"
                                class="text-2xl font-black sm:text-3xl">
                            </p>

                            <p class="mt-1 text-[10px] uppercase tracking-widest text-white/70 sm:text-xs">
                                Menit
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 text-center backdrop-blur-xl">

                            <p
                                x-text="padded(seconds)"
                                class="text-2xl font-black sm:text-3xl">
                            </p>

                            <p class="mt-1 text-[10px] uppercase tracking-widest text-white/70 sm:text-xs">
                                Detik
                            </p>

                        </div>

                    </div>

                    <div class="mt-6 flex flex-col gap-3 min-[420px]:flex-row">

                        <button
                            type="button"
                            @click="copyPromoCode('MIDNIGHT')"
                            class="flex-1 rounded-2xl bg-white px-5 py-3.5 text-sm font-bold text-cyan-800 transition hover:bg-gray-100 sm:text-base">

                            📋 Copy MIDNIGHT

                        </button>

                        <button
                            type="button"
                            @click="openPromoDetail(promos.find((promo) => promo.id === 'promo-midnight-sale'))"
                            class="flex-1 rounded-2xl border border-white/20 bg-white/10 px-5 py-3.5 text-sm font-bold transition hover:bg-white/20 sm:text-base">

                            Lihat Detail

                        </button>

                    </div>

                </div>

            </article>

        </div>

    </section>

    {{-- =========================================================
        FEATURED PROMOS
    ========================================================== --}}
    <section class="border-y border-white/10 bg-slate-900/50 py-12 sm:py-16">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <span class="inline-flex items-center gap-2 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-2 text-xs font-semibold text-yellow-300 sm:px-4 sm:text-sm">

                        ⭐ Featured Promos

                    </span>

                    <h2 class="mt-4 text-2xl font-black sm:text-3xl lg:text-4xl">

                        Promo Paling Menarik

                    </h2>

                </div>

                <p class="max-w-lg text-sm leading-relaxed text-gray-400">
                    Gunakan kode promo sebelum kuota habis atau periode berakhir.
                </p>

            </div>

            <div class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-3">

                @foreach($featuredPromos as $promo)

                    <article class="group relative min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-linear-to-br {{ $promo['gradient'] }} p-5 transition hover:-translate-y-1 hover:border-white/30 sm:rounded-4xl sm:p-6">

                        <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10 blur-xl">
                        </div>

                        <div class="relative">

                            <div class="flex items-start justify-between gap-3">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl">
                                    {{ $promo['icon'] }}
                                </div>

                                <span class="max-w-28 truncate rounded-full border border-white/15 bg-black/20 px-3 py-1.5 text-[10px] font-bold backdrop-blur-xl sm:text-xs">
                                    {{ $promo['badge'] }}
                                </span>

                            </div>

                            <p class="mt-5 text-xs font-semibold text-white/70">
                                {{ $promo['category'] }}
                            </p>

                            <h3 class="mt-2 wrap-break-word text-lg font-black leading-tight sm:text-xl">
                                {{ $promo['title'] }}
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-white/70">
                                {{ $promo['minimum'] }}
                            </p>

                            <div class="mt-5 grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 md:grid-cols-1 xl:grid-cols-2">

                                <button
                                    type="button"
                                    @click="copyPromoCode('{{ $promo['code'] }}', '{{ $promo['status'] }}')"
                                    class="rounded-2xl bg-white/15 px-4 py-3 text-sm font-bold backdrop-blur-xl transition hover:bg-white/25">

                                    📋 {{ $promo['code'] }}

                                </button>

                                <button
                                    type="button"
                                    @click="openPromoDetail(promos.find((promo) => promo.id === '{{ $promo['id'] }}'))"
                                    class="rounded-2xl border border-white/15 bg-black/10 px-4 py-3 text-sm font-bold backdrop-blur-xl transition hover:bg-white/10">

                                    Detail

                                </button>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

    {{-- =========================================================
        PROMO CATALOG
    ========================================================== --}}
    <section class="py-14 sm:py-20 lg:py-24">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Heading --}}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    <span class="inline-flex items-center gap-2 rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-semibold text-cyan-300 sm:px-4 sm:text-sm">

                        🎟️ Promo Catalog

                    </span>

                    <h2 class="mt-4 text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                        Temukan Promo

                        <span class="gradient-text block sm:inline">
                            Sesuai Kebutuhanmu
                        </span>

                    </h2>

                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:mt-4 sm:text-base">

                        Cari promo berdasarkan judul, kode promo, kategori, atau status periode.

                    </p>

                </div>

                <p class="text-sm text-gray-400">

                    Menampilkan

                    <span
                        x-text="visibleCount()"
                        class="font-black text-violet-400">
                    </span>

                    promo

                </p>

            </div>

            {{-- Filter Panel --}}
            <article class="mt-7 rounded-3xl border border-white/10 bg-slate-900 p-4 sm:mt-8 sm:rounded-4xl sm:p-6">

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_220px_auto]">

                    {{-- Search --}}
                    <div>

                        <label
                            for="promo_search"
                            class="block text-xs font-semibold text-gray-300 sm:text-sm">

                            Cari Promo

                        </label>

                        <div class="relative mt-2">

                            <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                                🔍
                            </div>

                            <input
                                id="promo_search"
                                name="promo_search"
                                x-model="search"
                                type="text"
                                placeholder="Cari nama promo atau kode promo..."
                                class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                    </div>

                    {{-- Status --}}
                    <div>

                        <label
                            for="promo_status"
                            class="block text-xs font-semibold text-gray-300 sm:text-sm">

                            Status Promo

                        </label>

                        <div class="relative mt-2">

                            <select
                                id="promo_status"
                                name="promo_status"
                                x-model="status"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="all" class="bg-slate-900 text-white">
                                    Semua Status
                                </option>

                                <option value="active" class="bg-slate-900 text-white">
                                    Active
                                </option>

                                <option value="upcoming" class="bg-slate-900 text-white">
                                    Upcoming
                                </option>

                                <option value="expired" class="bg-slate-900 text-white">
                                    Expired
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    {{-- Reset --}}
                    <div class="flex items-end">

                        <button
                            type="button"
                            @click="resetFilter()"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 lg:w-auto">

                            Reset Filter

                        </button>

                    </div>

                </div>

            </article>

            {{-- Category Pills --}}
            <div class="responsive-scroll -mx-4 mt-6 px-4 sm:mx-0 sm:mt-7 sm:px-0">

                <div class="flex min-w-max items-center gap-2.5 pb-2">

                    @foreach([
                        ['key' => 'all', 'label' => 'Semua Promo', 'icon' => '🎁'],
                        ['key' => 'game', 'label' => 'Game', 'icon' => '🎮'],
                        ['key' => 'cashback', 'label' => 'Cashback', 'icon' => '💰'],
                        ['key' => 'flash-sale', 'label' => 'Flash Sale', 'icon' => '⚡'],
                        ['key' => 'payment', 'label' => 'Payment', 'icon' => '💳'],
                        ['key' => 'membership', 'label' => 'Membership', 'icon' => '⭐'],
                        ['key' => 'voucher', 'label' => 'Voucher', 'icon' => '🎫'],
                    ] as $category)

                        <button
                            type="button"
                            @click="category = '{{ $category['key'] }}'"
                            :class="category === '{{ $category['key'] }}'
                                ? 'border-violet-600 bg-violet-600 text-white'
                                : 'border-white/10 bg-white/5 text-gray-300 hover:bg-white/10'"
                            class="inline-flex items-center gap-2 whitespace-nowrap rounded-2xl border px-4 py-2.5 text-xs font-semibold transition sm:px-5 sm:py-3 sm:text-sm">

                            <span>
                                {{ $category['icon'] }}
                            </span>

                            {{ $category['label'] }}

                        </button>

                    @endforeach

                </div>

            </div>

            {{-- Promo Grid --}}
            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3 lg:mt-8">

                @foreach($promos as $promo)

                    <article
                        x-show="matches(promos.find((promo) => promo.id === '{{ $promo['id'] }}'))"
                        x-transition.opacity.duration.250ms
                        class="group min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:-translate-y-1 hover:border-violet-500/40 sm:rounded-4xl">

                        {{-- Banner --}}
                        <div class="relative overflow-hidden bg-linear-to-br {{ $promo['gradient'] }} p-5 sm:p-6">

                            <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10 blur-xl">
                            </div>

                            <div class="relative">

                                <div class="flex items-start justify-between gap-3">

                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl">
                                        {{ $promo['icon'] }}
                                    </div>

                                    <span class="max-w-28 truncate rounded-full border px-3 py-1.5 text-[10px] font-bold backdrop-blur-xl sm:text-xs {{ $promo['badgeClass'] }}">
                                        {{ $promo['badge'] }}
                                    </span>

                                </div>

                                <div class="mt-6">

                                    <p class="text-xs font-semibold text-white/70">
                                        {{ $promo['category'] }}
                                    </p>

                                    <h3 class="mt-2 wrap-break-word text-xl font-black leading-tight">
                                        {{ $promo['shortTitle'] }}
                                    </h3>

                                </div>

                            </div>

                        </div>

                        {{-- Content --}}
                        <div class="p-5">

                            <div class="flex flex-wrap items-center justify-between gap-3">

                                <span
                                    class="inline-flex rounded-full border px-3 py-1.5 text-xs font-bold"
                                    :class="statusClass('{{ $promo['status'] }}')">

                                    {{ ucfirst($promo['status']) }}

                                </span>

                                <span class="text-xl font-black text-violet-400">
                                    {{ $promo['discount'] }}
                                </span>

                            </div>

                            <h3 class="mt-5 wrap-break-word text-lg font-black leading-tight">
                                {{ $promo['title'] }}
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-gray-400">
                                {{ $promo['description'] }}
                            </p>

                            <div class="mt-5 space-y-2 border-t border-white/10 pt-4 text-xs text-gray-500">

                                <p>
                                    📅 {{ $promo['period'] }}
                                </p>

                                <p>
                                    🛒 {{ $promo['minimum'] }}
                                </p>

                            </div>

                            <div class="mt-5 grid grid-cols-1 gap-3 min-[420px]:grid-cols-2">

                                <button
                                    type="button"
                                    @click="copyPromoCode('{{ $promo['code'] }}', '{{ $promo['status'] }}')"
                                    class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-sm font-bold text-violet-300 transition hover:bg-violet-500/20">

                                    📋 {{ $promo['code'] }}

                                </button>

                                <button
                                    type="button"
                                    @click="openPromoDetail(promos.find((promo) => promo.id === '{{ $promo['id'] }}'))"
                                    class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                    Lihat Detail

                                </button>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- Empty State --}}
            <div
                x-show="visibleCount() === 0"
                x-cloak
                class="mt-8 rounded-[26px] border border-white/10 bg-slate-900 p-6 text-center sm:rounded-[36px] sm:p-10">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                    🔍
                </div>

                <h3 class="mt-5 text-xl font-black sm:text-2xl">
                    Promo Tidak Ditemukan
                </h3>

                <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
                    Coba gunakan kata kunci lain atau reset filter untuk melihat semua promo.
                </p>

                <button
                    type="button"
                    @click="resetFilter()"
                    class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                    Reset Filter

                </button>

            </div>

        </div>

    </section>

    {{-- =========================================================
        PROMO TIPS
    ========================================================== --}}
    <section class="border-y border-white/10 bg-slate-900/50 py-14 sm:py-20">

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">

            <div>

                <span class="inline-flex items-center gap-2 rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-semibold text-green-300 sm:px-4 sm:text-sm">

                    💡 Tips Promo

                </span>

                <h2 class="mt-4 text-3xl font-black leading-tight sm:mt-5 sm:text-4xl lg:text-5xl">

                    Gunakan Promo dengan

                    <span class="gradient-text block sm:inline">
                        Lebih Maksimal
                    </span>

                </h2>

                <p class="mt-4 text-sm leading-relaxed text-gray-400 sm:mt-5 sm:text-base">

                    Pastikan membaca periode, minimum transaksi, metode pembayaran,
                    dan ketentuan setiap promo sebelum checkout.

                </p>

            </div>

            <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2">

                @foreach([
                    [
                        'icon' => '📅',
                        'title' => 'Periksa Periode',
                        'description' => 'Gunakan kode sebelum masa promo berakhir.',
                        'class' => 'bg-violet-500/20'
                    ],
                    [
                        'icon' => '🛒',
                        'title' => 'Cek Minimum',
                        'description' => 'Pastikan total memenuhi minimum transaksi.',
                        'class' => 'bg-cyan-500/20'
                    ],
                    [
                        'icon' => '💳',
                        'title' => 'Pilih Pembayaran',
                        'description' => 'Beberapa promo hanya aktif pada payment tertentu.',
                        'class' => 'bg-green-500/20'
                    ],
                    [
                        'icon' => '⚡',
                        'title' => 'Gunakan Lebih Cepat',
                        'description' => 'Promo flash sale biasanya memiliki kuota terbatas.',
                        'class' => 'bg-yellow-500/20'
                    ],
                ] as $tip)

                    <article class="rounded-[22px] border border-white/10 bg-slate-900 p-5 transition hover:border-violet-500/40 sm:rounded-3xl">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl text-xl {{ $tip['class'] }}">
                            {{ $tip['icon'] }}
                        </div>

                        <h3 class="mt-4 font-black">
                            {{ $tip['title'] }}
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-gray-400">
                            {{ $tip['description'] }}
                        </p>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

    {{-- =========================================================
        MEMBER CTA
    ========================================================== --}}
    <section class="py-14 sm:py-20 lg:py-24">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            <article class="relative overflow-hidden rounded-[26px] border border-violet-500/20 bg-linear-to-r from-slate-900 via-violet-950 to-slate-900 p-5 text-center sm:rounded-[42px] sm:p-10 lg:p-14">

                <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-violet-500/20 blur-3xl">
                </div>

                <div class="absolute -bottom-24 right-12 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl">
                </div>

                <div class="relative">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl sm:h-16 sm:w-16 sm:text-3xl">
                        ⭐
                    </div>

                    <h2 class="mx-auto mt-5 max-w-3xl text-3xl font-black leading-tight sm:mt-6 sm:text-4xl lg:text-5xl">

                        Dapatkan Promo Khusus Member

                    </h2>

                    <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:mt-5 sm:text-base">

                        Login atau buat akun untuk menikmati bonus saldo, cashback member,
                        dan penawaran eksklusif lainnya.

                    </p>

                    <div class="mt-7 grid grid-cols-1 gap-3 sm:mt-8 sm:flex sm:flex-wrap sm:justify-center">

                        @guest

                            <a
                                href="{{ route('register') }}"
                                class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                                Daftar Sekarang

                            </a>

                            <a
                                href="{{ route('login') }}"
                                class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                                Login Akun

                            </a>

                        @else

                            <a
                                href="{{ route('dashboard.index') }}"
                                class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                                Buka Dashboard

                            </a>

                            <button
                                type="button"
                                onclick="showToast('info', 'Upgrade membership akan dihubungkan pada tahap backend.')"
                                class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                                Upgrade Membership

                            </button>

                        @endguest

                    </div>

                </div>

            </article>

        </div>

    </section>

    {{-- =========================================================
        DETAIL PROMO MODAL
    ========================================================== --}}
    <x-modals.modal
        id="promoDetailModal"
        maxWidth="max-w-2xl">

        <x-modals.modal-header>

            <h2 class="text-xl font-black sm:text-2xl">
                Detail Promo
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Periksa periode dan ketentuan sebelum menggunakan kode promo.
            </p>

        </x-modals.modal-header>

        <x-modals.modal-body>

            <template x-if="selectedPromo">

                <div class="space-y-5">

                    {{-- Promo Banner --}}
                    <article
                        class="relative overflow-hidden rounded-3xl border border-white/10 bg-linear-to-br p-5 sm:rounded-[30px] sm:p-6"
                        :class="selectedPromo.gradient">

                        <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl">
                        </div>

                        <div class="relative">

                            <div class="flex items-start justify-between gap-4">

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl">

                                    <span x-text="selectedPromo.icon"></span>

                                </div>

                                <span
                                    x-text="statusLabel(selectedPromo.status)"
                                    :class="statusClass(selectedPromo.status)"
                                    class="rounded-full border px-3 py-1.5 text-xs font-bold">
                                </span>

                            </div>

                            <p
                                x-text="selectedPromo.category"
                                class="mt-5 text-xs font-semibold text-white/70">
                            </p>

                            <h3
                                x-text="selectedPromo.title"
                                class="mt-2 wrap-break-word text-xl font-black leading-tight sm:text-2xl">
                            </h3>

                            <p
                                x-text="selectedPromo.description"
                                class="mt-3 text-sm leading-relaxed text-white/75">
                            </p>

                        </div>

                    </article>

                    {{-- Promo Code --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <p class="text-xs font-semibold text-violet-300">
                            Promo Code
                        </p>

                        <div class="mt-3 flex flex-col gap-3 min-[440px]:flex-row">

                            <div class="min-w-0 flex-1 rounded-2xl border border-white/10 bg-white/5 px-5 py-4">

                                <p
                                    x-text="selectedPromo.code"
                                    class="wrap-break-word font-black tracking-wide text-violet-300">
                                </p>

                            </div>

                            <button
                                type="button"
                                @click="copyPromoCode(selectedPromo.code, selectedPromo.status)"
                                class="rounded-2xl bg-violet-600 px-5 py-4 text-sm font-bold transition hover:bg-violet-700">

                                📋 Copy Code

                            </button>

                        </div>

                    </article>

                    {{-- Information --}}
                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Discount
                            </p>

                            <h3
                                x-text="selectedPromo.discount"
                                class="mt-2 text-xl font-black text-green-400">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Minimum Transaction
                            </p>

                            <h3
                                x-text="selectedPromo.minimum"
                                class="mt-2 text-sm font-black leading-relaxed">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Period
                            </p>

                            <h3
                                x-text="selectedPromo.period"
                                class="mt-2 text-sm font-black leading-relaxed">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Expiration
                            </p>

                            <h3
                                x-text="selectedPromo.expires"
                                class="mt-2 text-sm font-black leading-relaxed">
                            </h3>

                        </article>

                    </div>

                    {{-- Terms --}}
                    <article>

                        <h3 class="text-lg font-black">
                            Syarat dan Ketentuan
                        </h3>

                        <div class="mt-4 space-y-3">

                            <template
                                x-for="term in selectedPromo.terms"
                                :key="term">

                                <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <span class="shrink-0 text-green-400">
                                        ✅
                                    </span>

                                    <p
                                        x-text="term"
                                        class="text-sm leading-relaxed text-gray-300">
                                    </p>

                                </div>

                            </template>

                        </div>

                    </article>

                </div>

            </template>

        </x-modals.modal-body>

        <x-modals.modal-footer>

            <x-ui.secondary-button
                type="button"
                onclick="closeModal('promoDetailModal')">

                Close

            </x-ui.secondary-button>

            <button
                type="button"
                @click="copyPromoCode(selectedPromo.code, selectedPromo.status)"
                class="rounded-2xl bg-violet-600 px-5 py-3 font-bold transition hover:bg-violet-700">

                📋 Copy Promo Code

            </button>

        </x-modals.modal-footer>

    </x-modals.modal>

</div>

@endsection