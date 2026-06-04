@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE PROMOTIONS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Pada tahap backend:
    |
    | - Promo berasal dari tabel promotions
    | - Target game dapat memiliki banyak relasi
    | - Target customer dapat berupa guest, user, member, atau semua pelanggan
    | - Validasi promo wajib dilakukan kembali di server
    |
    */

    $promotions = [
        [
            'id' => 1,
            'promoId' => 'PRM-2026-0001',
            'title' => 'Diskon 20% Mobile Legends',
            'slug' => 'diskon-20-mobile-legends',
            'description' => 'Nikmati diskon 20% untuk top up Mobile Legends selama periode promo.',
            'bannerUrl' => 'https://placehold.co/1200x420/4c1d95/ffffff?text=Diskon+20%25+Mobile+Legends',
            'type' => 'percentage',
            'typeLabel' => 'Percentage Discount',
            'discountPercentage' => 20,
            'discountAmount' => 0,
            'cashbackAmount' => 0,
            'voucherCode' => 'MLHEMAT20',
            'minimumTransaction' => 50000,
            'maximumDiscount' => 25000,
            'quota' => 500,
            'usedQuota' => 284,
            'targetCustomer' => 'all',
            'targetCustomerLabel' => 'All Customers',
            'targetGames' => [
                'Mobile Legends',
            ],
            'startAt' => '25 Mei 2026, 00:00 WIB',
            'endAt' => '31 Mei 2026, 23:59 WIB',
            'startAtKey' => '2026-05-25',
            'endAtKey' => '2026-05-31',
            'status' => 'active',
            'statusLabel' => 'Active',
            'createdAt' => '20 Mei 2026, 09:30 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'notes' => 'Promo utama untuk meningkatkan transaksi Mobile Legends.',
        ],
        [
            'id' => 2,
            'promoId' => 'PRM-2026-0002',
            'title' => 'Cashback Free Fire',
            'slug' => 'cashback-free-fire',
            'description' => 'Dapatkan cashback untuk setiap pembelian produk Free Fire tertentu.',
            'bannerUrl' => 'https://placehold.co/1200x420/7c2d12/ffffff?text=Cashback+Free+Fire',
            'type' => 'cashback',
            'typeLabel' => 'Cashback',
            'discountPercentage' => 0,
            'discountAmount' => 0,
            'cashbackAmount' => 10000,
            'voucherCode' => 'FFCASHBACK',
            'minimumTransaction' => 75000,
            'maximumDiscount' => 10000,
            'quota' => 300,
            'usedQuota' => 146,
            'targetCustomer' => 'member',
            'targetCustomerLabel' => 'Members Only',
            'targetGames' => [
                'Free Fire',
            ],
            'startAt' => '26 Mei 2026, 00:00 WIB',
            'endAt' => '05 Juni 2026, 23:59 WIB',
            'startAtKey' => '2026-05-26',
            'endAtKey' => '2026-06-05',
            'status' => 'active',
            'statusLabel' => 'Active',
            'createdAt' => '21 Mei 2026, 14:10 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'notes' => 'Cashback khusus member.',
        ],
        [
            'id' => 3,
            'promoId' => 'PRM-2026-0003',
            'title' => 'Bonus Membership',
            'slug' => 'bonus-membership',
            'description' => 'Promo upgrade member dengan bonus saldo setelah aktivasi membership.',
            'bannerUrl' => 'https://placehold.co/1200x420/92400e/ffffff?text=Bonus+Membership',
            'type' => 'fixed',
            'typeLabel' => 'Fixed Discount',
            'discountPercentage' => 0,
            'discountAmount' => 15000,
            'cashbackAmount' => 0,
            'voucherCode' => 'UPGRADEMEMBER',
            'minimumTransaction' => 100000,
            'maximumDiscount' => 15000,
            'quota' => 200,
            'usedQuota' => 88,
            'targetCustomer' => 'user',
            'targetCustomerLabel' => 'Registered Users',
            'targetGames' => [
                'All Games',
            ],
            'startAt' => '20 Mei 2026, 00:00 WIB',
            'endAt' => '10 Juni 2026, 23:59 WIB',
            'startAtKey' => '2026-05-20',
            'endAtKey' => '2026-06-10',
            'status' => 'active',
            'statusLabel' => 'Active',
            'createdAt' => '18 Mei 2026, 11:20 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'notes' => 'Digunakan untuk mendorong upgrade membership.',
        ],
        [
            'id' => 4,
            'promoId' => 'PRM-2026-0004',
            'title' => 'Promo Midnight',
            'slug' => 'promo-midnight',
            'description' => 'Diskon khusus pembelian tengah malam untuk beberapa game populer.',
            'bannerUrl' => 'https://placehold.co/1200x420/1e1b4b/ffffff?text=Promo+Midnight',
            'type' => 'percentage',
            'typeLabel' => 'Percentage Discount',
            'discountPercentage' => 12,
            'discountAmount' => 0,
            'cashbackAmount' => 0,
            'voucherCode' => 'MIDNIGHT12',
            'minimumTransaction' => 30000,
            'maximumDiscount' => 12000,
            'quota' => 150,
            'usedQuota' => 150,
            'targetCustomer' => 'all',
            'targetCustomerLabel' => 'All Customers',
            'targetGames' => [
                'Mobile Legends',
                'Free Fire',
                'PUBG Mobile',
            ],
            'startAt' => '20 Mei 2026, 00:00 WIB',
            'endAt' => '27 Mei 2026, 23:59 WIB',
            'startAtKey' => '2026-05-20',
            'endAtKey' => '2026-05-27',
            'status' => 'expired',
            'statusLabel' => 'Expired',
            'createdAt' => '18 Mei 2026, 18:12 WIB',
            'updatedAt' => '28 Mei 2026, 00:01 WIB',
            'notes' => 'Promo berakhir karena periode selesai dan kuota habis.',
        ],
        [
            'id' => 5,
            'promoId' => 'PRM-2026-0005',
            'title' => 'Voucher Valorant Payday',
            'slug' => 'voucher-valorant-payday',
            'description' => 'Voucher nominal untuk top up Valorant pada periode payday.',
            'bannerUrl' => 'https://placehold.co/1200x420/991b1b/ffffff?text=Valorant+Payday',
            'type' => 'fixed',
            'typeLabel' => 'Fixed Discount',
            'discountPercentage' => 0,
            'discountAmount' => 10000,
            'cashbackAmount' => 0,
            'voucherCode' => 'VALPAYDAY',
            'minimumTransaction' => 80000,
            'maximumDiscount' => 10000,
            'quota' => 250,
            'usedQuota' => 0,
            'targetCustomer' => 'all',
            'targetCustomerLabel' => 'All Customers',
            'targetGames' => [
                'Valorant',
            ],
            'startAt' => '01 Juni 2026, 00:00 WIB',
            'endAt' => '05 Juni 2026, 23:59 WIB',
            'startAtKey' => '2026-06-01',
            'endAtKey' => '2026-06-05',
            'status' => 'scheduled',
            'statusLabel' => 'Scheduled',
            'createdAt' => '27 Mei 2026, 08:42 WIB',
            'updatedAt' => '27 Mei 2026, 08:42 WIB',
            'notes' => 'Promo terjadwal untuk awal bulan.',
        ],
        [
            'id' => 6,
            'promoId' => 'PRM-2026-0006',
            'title' => 'Diskon Welkin Moon',
            'slug' => 'diskon-welkin-moon',
            'description' => 'Promo khusus pembelian Blessing of the Welkin Moon.',
            'bannerUrl' => 'https://placehold.co/1200x420/0e7490/ffffff?text=Diskon+Welkin+Moon',
            'type' => 'fixed',
            'typeLabel' => 'Fixed Discount',
            'discountPercentage' => 0,
            'discountAmount' => 5000,
            'cashbackAmount' => 0,
            'voucherCode' => 'WELKIN5K',
            'minimumTransaction' => 70000,
            'maximumDiscount' => 5000,
            'quota' => 180,
            'usedQuota' => 54,
            'targetCustomer' => 'member',
            'targetCustomerLabel' => 'Members Only',
            'targetGames' => [
                'Genshin Impact',
            ],
            'startAt' => '24 Mei 2026, 00:00 WIB',
            'endAt' => '30 Mei 2026, 23:59 WIB',
            'startAtKey' => '2026-05-24',
            'endAtKey' => '2026-05-30',
            'status' => 'inactive',
            'statusLabel' => 'Inactive',
            'createdAt' => '23 Mei 2026, 10:15 WIB',
            'updatedAt' => '28 Mei 2026, 12:08 WIB',
            'notes' => 'Dinonaktifkan sementara untuk evaluasi margin.',
        ],
        [
            'id' => 7,
            'promoId' => 'PRM-2026-0007',
            'title' => 'Cashback Steam Wallet',
            'slug' => 'cashback-steam-wallet',
            'description' => 'Cashback pembelian voucher Steam Wallet regional Indonesia.',
            'bannerUrl' => 'https://placehold.co/1200x420/1e293b/ffffff?text=Cashback+Steam+Wallet',
            'type' => 'cashback',
            'typeLabel' => 'Cashback',
            'discountPercentage' => 0,
            'discountAmount' => 0,
            'cashbackAmount' => 7500,
            'voucherCode' => 'STEAMBACK',
            'minimumTransaction' => 45000,
            'maximumDiscount' => 7500,
            'quota' => 100,
            'usedQuota' => 20,
            'targetCustomer' => 'member',
            'targetCustomerLabel' => 'Members Only',
            'targetGames' => [
                'Steam Wallet',
            ],
            'startAt' => '25 Mei 2026, 00:00 WIB',
            'endAt' => '12 Juni 2026, 23:59 WIB',
            'startAtKey' => '2026-05-25',
            'endAtKey' => '2026-06-12',
            'status' => 'active',
            'statusLabel' => 'Active',
            'createdAt' => '24 Mei 2026, 16:40 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'notes' => 'Cashback masuk ke saldo member.',
        ],
        [
            'id' => 8,
            'promoId' => 'PRM-2026-0008',
            'title' => 'CODM Weekend Sale',
            'slug' => 'codm-weekend-sale',
            'description' => 'Diskon akhir pekan untuk top up Call of Duty Mobile.',
            'bannerUrl' => 'https://placehold.co/1200x420/111827/ffffff?text=CODM+Weekend+Sale',
            'type' => 'percentage',
            'typeLabel' => 'Percentage Discount',
            'discountPercentage' => 10,
            'discountAmount' => 0,
            'cashbackAmount' => 0,
            'voucherCode' => 'CODMWEEKEND',
            'minimumTransaction' => 60000,
            'maximumDiscount' => 15000,
            'quota' => 250,
            'usedQuota' => 0,
            'targetCustomer' => 'all',
            'targetCustomerLabel' => 'All Customers',
            'targetGames' => [
                'Call of Duty Mobile',
            ],
            'startAt' => '06 Juni 2026, 00:00 WIB',
            'endAt' => '07 Juni 2026, 23:59 WIB',
            'startAtKey' => '2026-06-06',
            'endAtKey' => '2026-06-07',
            'status' => 'scheduled',
            'statusLabel' => 'Scheduled',
            'createdAt' => '28 Mei 2026, 07:20 WIB',
            'updatedAt' => '28 Mei 2026, 07:20 WIB',
            'notes' => 'Promo akhir pekan yang belum dimulai.',
        ],
    ];

    $availableGames = [
        'All Games',
        'Mobile Legends',
        'Free Fire',
        'Valorant',
        'PUBG Mobile',
        'Genshin Impact',
        'Honkai: Star Rail',
        'Steam Wallet',
        'Call of Duty Mobile',
    ];
@endphp

<section
    x-data="superadminPromoManager(
        @js($promotions),
        @js($availableGames)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Business Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Promotions Management
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola voucher, diskon, cashback, target pelanggan, periode promo, dan banner promosi frontend.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="refreshPromotions()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Refresh Data

            </button>

            <button
                type="button"
                @click="exportPromotions()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Promotions

            </button>

        </div>

    </div>

    {{-- =========================================================
        HERO OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Promotion Campaign Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Tingkatkan Transaksi

                    <span class="gradient-text block">
                        dengan Promo Terarah
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Tentukan voucher, batas penggunaan, target game, target pelanggan, dan jadwal promosi langsung dari dashboard.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[430px]">

                @foreach([
                    [
                        'title' => 'Total Promotions',
                        'value' => '18',
                        'icon' => '🎁',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Active Campaigns',
                        'value' => '8',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Scheduled',
                        'value' => '4',
                        'icon' => '🗓️',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Redemptions',
                        'value' => '2.842',
                        'icon' => '📈',
                        'class' => 'text-violet-300',
                    ],
                ] as $overview)

                    <article class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:p-5">

                        <div class="text-xl sm:text-2xl">
                            {{ $overview['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $overview['title'] }}
                        </p>

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $overview['class'] }}">
                            {{ $overview['value'] }}
                        </h3>

                    </article>

                @endforeach

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-6">

        @foreach([
            [
                'title' => 'All Promotions',
                'value' => '18',
                'icon' => '🎁',
                'iconClass' => 'bg-violet-500/20 text-violet-300',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active',
                'value' => '8',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20 text-green-300',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Scheduled',
                'value' => '4',
                'icon' => '🗓️',
                'iconClass' => 'bg-yellow-500/20 text-yellow-300',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '3',
                'icon' => '⛔',
                'iconClass' => 'bg-red-500/20 text-red-300',
                'valueClass' => 'text-red-400',
            ],
            [
                'title' => 'Expired',
                'value' => '3',
                'icon' => '⌛',
                'iconClass' => 'bg-gray-500/20 text-gray-300',
                'valueClass' => 'text-gray-300',
            ],
            [
                'title' => 'Redemptions',
                'value' => '2.842',
                'icon' => '📈',
                'iconClass' => 'bg-cyan-500/20 text-cyan-300',
                'valueClass' => 'text-cyan-400',
            ],
        ] as $statistic)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $statistic['iconClass'] }}">
                    {{ $statistic['icon'] }}
                </div>

                <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                    {{ $statistic['title'] }}
                </p>

                <h2 class="mt-2 text-2xl font-black {{ $statistic['valueClass'] }}">
                    {{ $statistic['value'] }}
                </h2>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTERS
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Search & Filter
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Promotion Filters
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan pencarian dan filter untuk menemukan promo tertentu.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="filteredPromotions().length"
                    class="font-black text-violet-400">
                </span>

                promo preview.

            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div class="md:col-span-2">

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
                        x-model="filters.search"
                        type="text"
                        placeholder="Promo ID, judul, slug, voucher code, atau target game..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            {{-- Status --}}
            <div>

                <label
                    for="promo_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="promo_status"
                        name="promo_status"
                        x-model="filters.status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="active">
                            Active
                        </option>

                        <option value="scheduled">
                            Scheduled
                        </option>

                        <option value="inactive">
                            Inactive
                        </option>

                        <option value="expired">
                            Expired
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Promotion Type --}}
            <div>

                <label
                    for="promo_type"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Promotion Type

                </label>

                <div class="relative mt-2">

                    <select
                        id="promo_type"
                        name="promo_type"
                        x-model="filters.type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Tipe
                        </option>

                        <option value="percentage">
                            Percentage Discount
                        </option>

                        <option value="fixed">
                            Fixed Discount
                        </option>

                        <option value="cashback">
                            Cashback
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Target Customer --}}
            <div>

                <label
                    for="promo_target"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Target Customer

                </label>

                <div class="relative mt-2">

                    <select
                        id="promo_target"
                        name="promo_target"
                        x-model="filters.targetCustomer"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Target
                        </option>

                        <option value="guest">
                            Guest
                        </option>

                        <option value="user">
                            Registered Users
                        </option>

                        <option value="member">
                            Members Only
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Period --}}
            <div>

                <label
                    for="promo_period"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Period

                </label>

                <div class="relative mt-2">

                    <select
                        id="promo_period"
                        name="promo_period"
                        x-model="filters.period"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Periode
                        </option>

                        <option value="running">
                            Sedang Berjalan
                        </option>

                        <option value="upcoming">
                            Akan Datang
                        </option>

                        <option value="finished">
                            Sudah Berakhir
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
                    @click="resetFilters()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    ↺ Reset Filter

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        PROMOTION LIST
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Campaign Records
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    All Promotions
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Klik detail untuk memeriksa konfigurasi promo.
                </p>

            </div>

            <div class="flex flex-col gap-2 min-[420px]:flex-row">

                <button
                    type="button"
                    @click="previousPage()"
                    :disabled="currentPage === 1"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40">

                    ← Previous

                </button>

                <span class="flex items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-xs font-black text-violet-300">

                    Page

                    <span
                        x-text="currentPage"
                        class="mx-1">
                    </span>

                    of

                    <span
                        x-text="totalPages()"
                        class="ml-1">
                    </span>

                </span>

                <button
                    type="button"
                    @click="nextPage()"
                    :disabled="currentPage >= totalPages()"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40">

                    Next →

                </button>

            </div>

        </div>

        {{-- Desktop Table --}}
        <div class="responsive-scroll mt-6 hidden overflow-x-auto xl:block">

            <table class="w-full min-w-[1440px]">

                <thead>

                    <tr class="border-b border-white/10 text-left text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-4 py-4 font-semibold">
                            Promotion
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Type
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Voucher
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Benefit
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Target
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Quota
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Period
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Status
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <template
                        x-for="promotion in paginatedPromotions()"
                        :key="promotion.id">

                        <tr class="border-b border-white/5 text-sm transition hover:bg-white/5">

                            <td class="px-4 py-4">

                                <div class="min-w-0">

                                    <p
                                        x-text="promotion.title"
                                        class="font-black">
                                    </p>

                                    <p
                                        x-text="promotion.slug"
                                        class="mt-1 text-xs text-cyan-400">
                                    </p>

                                    <button
                                        type="button"
                                        @click="copyText(promotion.promoId, 'Promo ID')"
                                        class="mt-2 text-xs font-black text-violet-400 transition hover:text-violet-300">

                                        <span x-text="promotion.promoId"></span>

                                        <span class="ml-1">
                                            📋
                                        </span>

                                    </button>

                                </div>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="promotion.typeLabel"
                                    :class="promoTypeClass(promotion.type)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="copyText(promotion.voucherCode, 'Voucher Code')"
                                    class="font-black text-yellow-300 transition hover:text-yellow-200">

                                    <span x-text="promotion.voucherCode"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </td>

                            <td
                                x-text="promoBenefitLabel(promotion)"
                                class="px-4 py-4 font-black text-green-400">
                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="promotion.targetCustomerLabel"
                                    class="font-bold">
                                </p>

                                <p
                                    x-text="promotion.targetGames.join(', ')"
                                    class="mt-1 max-w-[240px] truncate text-xs text-gray-500">
                                </p>

                            </td>

                            <td class="px-4 py-4">

                                <p class="font-black text-cyan-300">

                                    <span x-text="promotion.usedQuota"></span>

                                    /

                                    <span x-text="promotion.quota"></span>

                                </p>

                                <div class="mt-2 h-2 w-28 overflow-hidden rounded-full bg-white/10">

                                    <div
                                        :style="`width: ${quotaPercentage(promotion)}%`"
                                        class="h-full rounded-full bg-cyan-500">
                                    </div>

                                </div>

                            </td>

                            <td class="px-4 py-4 text-xs leading-relaxed text-gray-400">

                                <p x-text="promotion.startAt"></p>

                                <p
                                    x-text="promotion.endAt"
                                    class="mt-1">
                                </p>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="promotion.statusLabel"
                                    :class="promoStatusClass(promotion.status)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="openDetailModal(promotion)"
                                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                    Detail

                                </button>

                            </td>

                        </tr>

                    </template>

                </tbody>

            </table>

        </div>

        {{-- Mobile Cards --}}
        <div class="mt-6 space-y-4 xl:hidden">

            <template
                x-for="promotion in paginatedPromotions()"
                :key="promotion.id">

                <article class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 transition hover:bg-white/10">

                    <img
                        :src="promotion.bannerUrl"
                        :alt="promotion.title"
                        class="aspect-[16/6] w-full object-cover">

                    <div class="p-4">

                        <div class="flex flex-wrap items-start justify-between gap-3">

                            <div class="min-w-0">

                                <h3
                                    x-text="promotion.title"
                                    class="wrap-break-word font-black">
                                </h3>

                                <p
                                    x-text="promotion.typeLabel"
                                    class="mt-2 text-xs font-bold text-cyan-400">
                                </p>

                            </div>

                            <span
                                x-text="promotion.statusLabel"
                                :class="promoStatusClass(promotion.status)"
                                class="shrink-0 rounded-full border px-3 py-1 text-[10px] font-black">
                            </span>

                        </div>

                        <button
                            type="button"
                            @click="copyText(promotion.voucherCode, 'Voucher Code')"
                            class="mt-3 wrap-break-word text-left text-sm font-black text-yellow-300 transition hover:text-yellow-200">

                            🎟️

                            <span x-text="promotion.voucherCode"></span>

                            <span class="ml-1">
                                📋
                            </span>

                        </button>

                        <div class="mt-4 grid grid-cols-2 gap-3">

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Benefit
                                </p>

                                <p
                                    x-text="promoBenefitLabel(promotion)"
                                    class="mt-1 truncate text-xs font-black text-green-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Target
                                </p>

                                <p
                                    x-text="promotion.targetCustomerLabel"
                                    class="mt-1 truncate text-xs font-black text-violet-300">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Usage
                                </p>

                                <p class="mt-1 text-xs font-black text-cyan-300">

                                    <span x-text="promotion.usedQuota"></span>

                                    /

                                    <span x-text="promotion.quota"></span>

                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Minimum Transaction
                                </p>

                                <p
                                    x-text="formatCurrency(promotion.minimumTransaction)"
                                    class="mt-1 truncate text-xs font-black text-yellow-300">
                                </p>

                            </article>

                        </div>

                        <article class="mt-3 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Target Games
                            </p>

                            <p
                                x-text="promotion.targetGames.join(', ')"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                        <article class="mt-3 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Promo Period
                            </p>

                            <p
                                x-text="promotion.startAt"
                                class="mt-1 text-xs font-black leading-relaxed">
                            </p>

                            <p
                                x-text="promotion.endAt"
                                class="mt-1 text-xs leading-relaxed text-gray-400">
                            </p>

                        </article>

                        <button
                            type="button"
                            @click="openDetailModal(promotion)"
                            class="mt-3 w-full rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Detail Promotion

                        </button>

                    </div>

                </article>

            </template>

        </div>

        {{-- Empty State --}}
        <div
            x-show="filteredPromotions().length === 0"
            x-cloak
            class="mt-6 rounded-4xl border border-white/10 bg-white/5 p-6 text-center sm:p-10">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                🔍
            </div>

            <h3 class="mt-5 text-xl font-black">
                Promo Tidak Ditemukan
            </h3>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400">
                Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh promo.
            </p>

            <button
                type="button"
                @click="resetFilters()"
                class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

                Reset Filter

            </button>

        </div>

    </article>

    {{-- =========================================================
        PROMOTION DETAIL MODAL
    ========================================================== --}}
    <div
        id="promoDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-6xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Promotion Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Promotion Detail
                    </h2>

                    <template x-if="selectedPromotion">

                        <button
                            type="button"
                            @click="copyText(selectedPromotion.promoId, 'Promo ID')"
                            class="mt-3 wrap-break-word text-left text-sm font-black text-violet-300 transition hover:text-violet-200">

                            <span x-text="selectedPromotion.promoId"></span>

                            <span class="ml-1">
                                📋
                            </span>

                        </button>

                    </template>

                </div>

                <button
                    type="button"
                    onclick="closeModal('promoDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedPromotion">

                <div class="max-h-[74vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Banner --}}
                    <article class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">

                        <img
                            :src="selectedPromotion.bannerUrl"
                            :alt="selectedPromotion.title"
                            class="aspect-[16/5] w-full object-cover">

                        <div class="p-4 sm:p-5">

                            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                                <div class="min-w-0">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <h3
                                            x-text="selectedPromotion.title"
                                            class="text-lg font-black sm:text-xl">
                                        </h3>

                                        <span
                                            x-text="selectedPromotion.statusLabel"
                                            :class="promoStatusClass(selectedPromotion.status)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-black">
                                        </span>

                                        <span
                                            x-text="selectedPromotion.typeLabel"
                                            :class="promoTypeClass(selectedPromotion.type)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-black">
                                        </span>

                                    </div>

                                    <p
                                        x-text="selectedPromotion.description"
                                        class="mt-3 text-sm leading-relaxed text-gray-300">
                                    </p>

                                    <p
                                        x-text="selectedPromotion.notes"
                                        class="mt-3 text-sm leading-relaxed text-gray-400">
                                    </p>

                                </div>

                                <div class="rounded-3xl border border-green-500/20 bg-green-500/10 p-4 lg:min-w-[220px]">

                                    <p class="text-xs text-gray-400">
                                        Promotion Benefit
                                    </p>

                                    <h3
                                        x-text="promoBenefitLabel(selectedPromotion)"
                                        class="mt-2 text-xl font-black text-green-300">
                                    </h3>

                                    <p class="mt-2 text-xs text-gray-500">
                                        Benefit promo untuk pelanggan.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </article>

                    {{-- Information Grid --}}
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                        {{-- General --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                                General Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Promo ID', selectedPromotion.promoId],
                                        ['Title', selectedPromotion.title],
                                        ['Slug', selectedPromotion.slug],
                                        ['Promotion Type', selectedPromotion.typeLabel],
                                        ['Voucher Code', selectedPromotion.voucherCode],
                                        ['Status', selectedPromotion.statusLabel],
                                        ['Created At', selectedPromotion.createdAt],
                                        ['Updated At', selectedPromotion.updatedAt]
                                    ]"
                                    :key="item[0]">

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                        <p
                                            x-text="item[0]"
                                            class="text-[10px] text-gray-500">
                                        </p>

                                        <p
                                            x-text="item[1]"
                                            class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                        </p>

                                    </div>

                                </template>

                            </div>

                        </article>

                        {{-- Benefit --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                                Benefit Configuration
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Percentage Discount', `${selectedPromotion.discountPercentage}%`],
                                        ['Fixed Discount', formatCurrency(selectedPromotion.discountAmount)],
                                        ['Cashback', formatCurrency(selectedPromotion.cashbackAmount)],
                                        ['Minimum Transaction', formatCurrency(selectedPromotion.minimumTransaction)],
                                        ['Maximum Discount', formatCurrency(selectedPromotion.maximumDiscount)],
                                        ['Quota', formatNumber(selectedPromotion.quota)],
                                        ['Used Quota', formatNumber(selectedPromotion.usedQuota)],
                                        ['Remaining Quota', formatNumber(remainingQuota(selectedPromotion))]
                                    ]"
                                    :key="item[0]">

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                        <p
                                            x-text="item[0]"
                                            class="text-[10px] text-gray-500">
                                        </p>

                                        <p
                                            x-text="item[1]"
                                            class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                        </p>

                                    </div>

                                </template>

                            </div>

                        </article>

                        {{-- Target & Period --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                                Target & Period
                            </p>

                            <div class="mt-5 space-y-3">

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                    <p class="text-[10px] text-gray-500">
                                        Target Customer
                                    </p>

                                    <p
                                        x-text="selectedPromotion.targetCustomerLabel"
                                        class="mt-1 text-xs font-black">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                    <p class="text-[10px] text-gray-500">
                                        Target Games
                                    </p>

                                    <p
                                        x-text="selectedPromotion.targetGames.join(', ')"
                                        class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                    <p class="text-[10px] text-gray-500">
                                        Start At
                                    </p>

                                    <p
                                        x-text="selectedPromotion.startAt"
                                        class="mt-1 text-xs font-black leading-relaxed">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                    <p class="text-[10px] text-gray-500">
                                        End At
                                    </p>

                                    <p
                                        x-text="selectedPromotion.endAt"
                                        class="mt-1 text-xs font-black leading-relaxed">
                                    </p>

                                </div>

                            </div>

                        </article>

                    </div>

                    {{-- Usage --}}
                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4 sm:p-5">

                        <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-end min-[440px]:justify-between">

                            <div>

                                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                                    Promotion Usage
                                </p>

                                <h3 class="mt-2 text-lg font-black">

                                    <span x-text="selectedPromotion.usedQuota"></span>

                                    dari

                                    <span x-text="selectedPromotion.quota"></span>

                                    kuota telah digunakan

                                </h3>

                            </div>

                            <p
                                x-text="`${quotaPercentage(selectedPromotion)}% used`"
                                class="text-sm font-black text-cyan-300">
                            </p>

                        </div>

                        <div class="mt-5 h-3 overflow-hidden rounded-full bg-white/10">

                            <div
                                :style="`width: ${quotaPercentage(selectedPromotion)}%`"
                                class="h-full rounded-full bg-cyan-500">
                            </div>

                        </div>

                    </article>

                    {{-- Actions --}}
                    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

                        <h3 class="font-black text-yellow-300">
                            Promotion Actions
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-300">
                            Gunakan tindakan berikut untuk memperbarui promo yang tampil pada frontend.
                        </p>

                        <div class="mt-5 grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-3">

                            <button
                                type="button"
                                @click="openEditModal(selectedPromotion)"
                                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                ✏️ Edit Promotion

                            </button>

                            <button
                                type="button"
                                @click="activatePromotion(selectedPromotion)"
                                :disabled="selectedPromotion.status === 'active'"
                                class="rounded-2xl border border-green-500/20 bg-green-500/10 px-5 py-3.5 text-sm font-bold text-green-300 transition hover:bg-green-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ✅ Activate

                            </button>

                            <button
                                type="button"
                                @click="deactivatePromotion(selectedPromotion)"
                                :disabled="selectedPromotion.status === 'inactive'"
                                class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ⛔ Deactivate

                            </button>

                        </div>

                    </article>

                </div>

            </template>

        </div>

    </div>

    {{-- =========================================================
        EDIT PROMOTION MODAL
    ========================================================== --}}
    <div
        id="editPromoModal"
        class="fixed inset-0 z-[110] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-cyan-500/20 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                        Promotion Configuration
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Promotion
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editPromoModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedPromotion">

                <div class="max-h-[74vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Preview --}}
                    <article class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">

                        <img
                            :src="editForm.bannerUrl || defaultBanner"
                            alt="Promotion Banner Preview"
                            class="aspect-[16/5] w-full object-cover">

                        <div class="p-4">

                            <h3
                                x-text="editForm.title || 'Promotion Title'"
                                class="font-black">
                            </h3>

                            <p
                                x-text="editForm.description || 'Promotion description preview.'"
                                class="mt-2 text-sm leading-relaxed text-gray-400">
                            </p>

                            <p
                                x-text="editForm.voucherCode || 'VOUCHERCODE'"
                                class="mt-3 text-sm font-black text-yellow-300">
                            </p>

                        </div>

                    </article>

                    {{-- Form --}}
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                        {{-- General Information --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                General Information
                            </h3>

                            <div class="mt-5 space-y-5">

                                <div>

                                    <label
                                        for="edit_promo_title"
                                        class="block text-sm font-semibold text-gray-300">

                                        Promotion Title *

                                    </label>

                                    <input
                                        id="edit_promo_title"
                                        name="edit_promo_title"
                                        x-model="editForm.title"
                                        type="text"
                                        placeholder="Masukkan judul promo"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_promo_slug"
                                        class="block text-sm font-semibold text-gray-300">

                                        Slug *

                                    </label>

                                    <input
                                        id="edit_promo_slug"
                                        name="edit_promo_slug"
                                        x-model="editForm.slug"
                                        type="text"
                                        placeholder="contoh-promo"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_voucher_code"
                                        class="block text-sm font-semibold text-gray-300">

                                        Voucher Code *

                                    </label>

                                    <input
                                        id="edit_voucher_code"
                                        name="edit_voucher_code"
                                        x-model="editForm.voucherCode"
                                        type="text"
                                        placeholder="PROMO2026"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm uppercase text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_promo_description"
                                        class="block text-sm font-semibold text-gray-300">

                                        Description *

                                    </label>

                                    <textarea
                                        id="edit_promo_description"
                                        name="edit_promo_description"
                                        x-model="editForm.description"
                                        rows="4"
                                        placeholder="Tambahkan deskripsi promo"
                                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">
                                    </textarea>

                                </div>

                                <div>

                                    <label
                                        for="edit_banner_url"
                                        class="block text-sm font-semibold text-gray-300">

                                        Banner URL *

                                    </label>

                                    <input
                                        id="edit_banner_url"
                                        name="edit_banner_url"
                                        x-model="editForm.bannerUrl"
                                        type="text"
                                        placeholder="https://example.com/banner.webp"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                            </div>

                        </article>

                        {{-- Benefit Configuration --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                Benefit Configuration
                            </h3>

                            <div class="mt-5 space-y-5">

                                <div>

                                    <label
                                        for="edit_promo_type"
                                        class="block text-sm font-semibold text-gray-300">

                                        Promotion Type *

                                    </label>

                                    <div class="relative mt-3">

                                        <select
                                            id="edit_promo_type"
                                            name="edit_promo_type"
                                            x-model="editForm.type"
                                            @change="resetBenefitFields()"
                                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                            <option value="percentage">
                                                Percentage Discount
                                            </option>

                                            <option value="fixed">
                                                Fixed Discount
                                            </option>

                                            <option value="cashback">
                                                Cashback
                                            </option>

                                        </select>

                                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                            ▼
                                        </div>

                                    </div>

                                </div>

                                <div x-show="editForm.type === 'percentage'">

                                    <label
                                        for="edit_discount_percentage"
                                        class="block text-sm font-semibold text-gray-300">

                                        Discount Percentage *

                                    </label>

                                    <input
                                        id="edit_discount_percentage"
                                        name="edit_discount_percentage"
                                        x-model.number="editForm.discountPercentage"
                                        type="number"
                                        min="1"
                                        max="100"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div x-show="editForm.type === 'fixed'">

                                    <label
                                        for="edit_discount_amount"
                                        class="block text-sm font-semibold text-gray-300">

                                        Discount Amount *

                                    </label>

                                    <input
                                        id="edit_discount_amount"
                                        name="edit_discount_amount"
                                        x-model.number="editForm.discountAmount"
                                        type="number"
                                        min="1"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div x-show="editForm.type === 'cashback'">

                                    <label
                                        for="edit_cashback_amount"
                                        class="block text-sm font-semibold text-gray-300">

                                        Cashback Amount *

                                    </label>

                                    <input
                                        id="edit_cashback_amount"
                                        name="edit_cashback_amount"
                                        x-model.number="editForm.cashbackAmount"
                                        type="number"
                                        min="1"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_minimum_transaction"
                                        class="block text-sm font-semibold text-gray-300">

                                        Minimum Transaction *

                                    </label>

                                    <input
                                        id="edit_minimum_transaction"
                                        name="edit_minimum_transaction"
                                        x-model.number="editForm.minimumTransaction"
                                        type="number"
                                        min="0"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_maximum_discount"
                                        class="block text-sm font-semibold text-gray-300">

                                        Maximum Discount *

                                    </label>

                                    <input
                                        id="edit_maximum_discount"
                                        name="edit_maximum_discount"
                                        x-model.number="editForm.maximumDiscount"
                                        type="number"
                                        min="0"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_quota"
                                        class="block text-sm font-semibold text-gray-300">

                                        Promotion Quota *

                                    </label>

                                    <input
                                        id="edit_quota"
                                        name="edit_quota"
                                        x-model.number="editForm.quota"
                                        type="number"
                                        min="1"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                            </div>

                        </article>

                        {{-- Target Configuration --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                Target Configuration
                            </h3>

                            <div class="mt-5 space-y-5">

                                <div>

                                    <label
                                        for="edit_target_customer"
                                        class="block text-sm font-semibold text-gray-300">

                                        Target Customer *

                                    </label>

                                    <div class="relative mt-3">

                                        <select
                                            id="edit_target_customer"
                                            name="edit_target_customer"
                                            x-model="editForm.targetCustomer"
                                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                            <option value="all">
                                                All Customers
                                            </option>

                                            <option value="guest">
                                                Guest Only
                                            </option>

                                            <option value="user">
                                                Registered Users
                                            </option>

                                            <option value="member">
                                                Members Only
                                            </option>

                                        </select>

                                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                            ▼
                                        </div>

                                    </div>

                                </div>

                                <div>

                                    <label class="block text-sm font-semibold text-gray-300">
                                        Target Games *
                                    </label>

                                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">

                                        <template
                                            x-for="game in availableGames"
                                            :key="game">

                                            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 transition hover:bg-white/5">

                                                <input
                                                    type="checkbox"
                                                    :value="game"
                                                    x-model="editForm.targetGames"
                                                    class="h-4 w-4 rounded border-white/20 bg-slate-950 text-cyan-600 focus:ring-cyan-500">

                                                <span
                                                    x-text="game"
                                                    class="text-xs font-bold">
                                                </span>

                                            </label>

                                        </template>

                                    </div>

                                </div>

                            </div>

                        </article>

                        {{-- Schedule Configuration --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                Schedule Configuration
                            </h3>

                            <div class="mt-5 space-y-5">

                                <div>

                                    <label
                                        for="edit_start_at"
                                        class="block text-sm font-semibold text-gray-300">

                                        Start Date *

                                    </label>

                                    <input
                                        id="edit_start_at"
                                        name="edit_start_at"
                                        x-model="editForm.startAtKey"
                                        type="date"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_end_at"
                                        class="block text-sm font-semibold text-gray-300">

                                        End Date *

                                    </label>

                                    <input
                                        id="edit_end_at"
                                        name="edit_end_at"
                                        x-model="editForm.endAtKey"
                                        type="date"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <article class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                                    <p class="text-xs font-black text-cyan-300">
                                        Preview Benefit
                                    </p>

                                    <h3
                                        x-text="editPromoBenefitLabel()"
                                        class="mt-2 text-lg font-black">
                                    </h3>

                                    <p class="mt-2 text-xs leading-relaxed text-gray-400">
                                        Benefit promo akan divalidasi ulang melalui backend sebelum diterapkan saat checkout.
                                    </p>

                                </article>

                            </div>

                        </article>

                    </div>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editPromoModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="savePromoChanges()"
                    class="rounded-2xl bg-cyan-600 px-5 py-3.5 text-sm font-bold transition hover:bg-cyan-700">

                    Save Promotion Changes

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function superadminPromoManager(
        initialPromotions,
        initialGames
    )
    {
        return {
            promotions:
                structuredClone(initialPromotions),

            availableGames:
                structuredClone(initialGames),

            selectedPromotion:
                null,

            currentPage:
                1,

            perPage:
                5,

            today:
                '2026-05-28',

            defaultBanner:
                'https://placehold.co/1200x420/4c1d95/ffffff?text=PROMOTION+BANNER',

            filters: {
                search:
                    '',
                status:
                    'all',
                type:
                    'all',
                targetCustomer:
                    'all',
                period:
                    'all',
            },

            editForm: {
                title:
                    '',
                slug:
                    '',
                description:
                    '',
                bannerUrl:
                    '',
                type:
                    'percentage',
                discountPercentage:
                    0,
                discountAmount:
                    0,
                cashbackAmount:
                    0,
                voucherCode:
                    '',
                minimumTransaction:
                    0,
                maximumDiscount:
                    0,
                quota:
                    1,
                targetCustomer:
                    'all',
                targetGames:
                    [],
                startAtKey:
                    '',
                endAtKey:
                    '',
            },

            init()
            {
                this.$watch(
                    'filters',
                    () => {
                        this.resetPagination();
                    },
                    {
                        deep:
                            true,
                    }
                );
            },

            formatNumber(value)
            {
                return new Intl.NumberFormat(
                    'id-ID'
                ).format(
                    Number(value) || 0
                );
            },

            formatCurrency(value)
            {
                return new Intl.NumberFormat(
                    'id-ID',
                    {
                        style:
                            'currency',
                        currency:
                            'IDR',
                        maximumFractionDigits:
                            0,
                    }
                ).format(
                    Number(value) || 0
                );
            },

            formatDateLabel(value)
            {
                if (!value)
                {
                    return '-';
                }

                const date =
                    new Date(
                        `${value}T00:00:00`
                    );

                return new Intl.DateTimeFormat(
                    'id-ID',
                    {
                        day:
                            '2-digit',
                        month:
                            'long',
                        year:
                            'numeric',
                    }
                ).format(date);
            },

            filteredPromotions()
            {
                const keyword =
                    this.filters.search
                        .trim()
                        .toLowerCase();

                return this.promotions.filter((promotion) => {
                    const searchableContent = [
                        promotion.promoId,
                        promotion.title,
                        promotion.slug,
                        promotion.voucherCode,
                        promotion.targetCustomerLabel,
                        promotion.targetGames.join(' '),
                    ]
                        .join(' ')
                        .toLowerCase();

                    const matchesSearch =
                        keyword === '' ||
                        searchableContent.includes(keyword);

                    const matchesStatus =
                        this.filters.status === 'all' ||
                        promotion.status === this.filters.status;

                    const matchesType =
                        this.filters.type === 'all' ||
                        promotion.type === this.filters.type;

                    const matchesTargetCustomer =
                        this.filters.targetCustomer === 'all' ||
                        promotion.targetCustomer === this.filters.targetCustomer;

                    const matchesPeriod =
                        this.filters.period === 'all' ||
                        (
                            this.filters.period === 'running' &&
                            promotion.startAtKey <= this.today &&
                            promotion.endAtKey >= this.today
                        ) ||
                        (
                            this.filters.period === 'upcoming' &&
                            promotion.startAtKey > this.today
                        ) ||
                        (
                            this.filters.period === 'finished' &&
                            promotion.endAtKey < this.today
                        );

                    return (
                        matchesSearch &&
                        matchesStatus &&
                        matchesType &&
                        matchesTargetCustomer &&
                        matchesPeriod
                    );
                });
            },

            paginatedPromotions()
            {
                const promotions =
                    this.filteredPromotions();

                const start =
                    (
                        this.currentPage -
                        1
                    ) *
                    this.perPage;

                return promotions.slice(
                    start,
                    start + this.perPage
                );
            },

            totalPages()
            {
                return Math.max(
                    Math.ceil(
                        this.filteredPromotions().length /
                        this.perPage
                    ),
                    1
                );
            },

            nextPage()
            {
                if (
                    this.currentPage <
                    this.totalPages()
                )
                {
                    this.currentPage++;
                }
            },

            previousPage()
            {
                if (
                    this.currentPage > 1
                )
                {
                    this.currentPage--;
                }
            },

            resetPagination()
            {
                this.currentPage =
                    1;
            },

            resetFilters()
            {
                this.filters = {
                    search:
                        '',
                    status:
                        'all',
                    type:
                        'all',
                    targetCustomer:
                        'all',
                    period:
                        'all',
                };

                this.resetPagination();

                showToast(
                    'info',
                    'Filter promo berhasil direset.'
                );
            },

            promoStatusClass(status)
            {
                const classes = {
                    active:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    scheduled:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    inactive:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    expired:
                        'border-gray-500/20 bg-gray-500/10 text-gray-300',
                };

                return classes[status] ?? classes.inactive;
            },

            promoTypeClass(type)
            {
                const classes = {
                    percentage:
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                    fixed:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    cashback:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                };

                return classes[type] ?? classes.fixed;
            },

            promoBenefitLabel(promotion)
            {
                if (!promotion)
                {
                    return '-';
                }

                if (
                    promotion.type ===
                    'percentage'
                )
                {
                    return `${promotion.discountPercentage}% discount`;
                }

                if (
                    promotion.type ===
                    'fixed'
                )
                {
                    return `${this.formatCurrency(promotion.discountAmount)} discount`;
                }

                return `${this.formatCurrency(promotion.cashbackAmount)} cashback`;
            },

            editPromoBenefitLabel()
            {
                if (
                    this.editForm.type ===
                    'percentage'
                )
                {
                    return `${Number(this.editForm.discountPercentage) || 0}% discount`;
                }

                if (
                    this.editForm.type ===
                    'fixed'
                )
                {
                    return `${this.formatCurrency(this.editForm.discountAmount)} discount`;
                }

                return `${this.formatCurrency(this.editForm.cashbackAmount)} cashback`;
            },

            remainingQuota(promotion)
            {
                if (!promotion)
                {
                    return 0;
                }

                return Math.max(
                    Number(promotion.quota) -
                    Number(promotion.usedQuota),
                    0
                );
            },

            quotaPercentage(promotion)
            {
                if (
                    !promotion ||
                    Number(promotion.quota) <= 0
                )
                {
                    return 0;
                }

                return Math.min(
                    Math.round(
                        (
                            Number(promotion.usedQuota) /
                            Number(promotion.quota)
                        ) *
                        100
                    ),
                    100
                );
            },

            openDetailModal(promotion)
            {
                this.selectedPromotion =
                    promotion;

                openModal(
                    'promoDetailModal'
                );
            },

            openEditModal(promotion)
            {
                if (!promotion)
                {
                    return;
                }

                this.selectedPromotion =
                    promotion;

                this.editForm = {
                    title:
                        promotion.title,
                    slug:
                        promotion.slug,
                    description:
                        promotion.description,
                    bannerUrl:
                        promotion.bannerUrl,
                    type:
                        promotion.type,
                    discountPercentage:
                        Number(promotion.discountPercentage),
                    discountAmount:
                        Number(promotion.discountAmount),
                    cashbackAmount:
                        Number(promotion.cashbackAmount),
                    voucherCode:
                        promotion.voucherCode,
                    minimumTransaction:
                        Number(promotion.minimumTransaction),
                    maximumDiscount:
                        Number(promotion.maximumDiscount),
                    quota:
                        Number(promotion.quota),
                    targetCustomer:
                        promotion.targetCustomer,
                    targetGames:
                        structuredClone(promotion.targetGames),
                    startAtKey:
                        promotion.startAtKey,
                    endAtKey:
                        promotion.endAtKey,
                };

                openModal(
                    'editPromoModal'
                );
            },

            resetBenefitFields()
            {
                if (
                    this.editForm.type !==
                    'percentage'
                )
                {
                    this.editForm.discountPercentage =
                        0;
                }

                if (
                    this.editForm.type !==
                    'fixed'
                )
                {
                    this.editForm.discountAmount =
                        0;
                }

                if (
                    this.editForm.type !==
                    'cashback'
                )
                {
                    this.editForm.cashbackAmount =
                        0;
                }
            },

            targetCustomerLabel(value)
            {
                const labels = {
                    all:
                        'All Customers',
                    guest:
                        'Guest Only',
                    user:
                        'Registered Users',
                    member:
                        'Members Only',
                };

                return labels[value] ?? labels.all;
            },

            promoTypeLabel(value)
            {
                const labels = {
                    percentage:
                        'Percentage Discount',
                    fixed:
                        'Fixed Discount',
                    cashback:
                        'Cashback',
                };

                return labels[value] ?? labels.fixed;
            },

            validateEditForm()
            {
                if (
                    this.editForm.title
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Promotion title wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.editForm.slug
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Slug wajib diisi.'
                    );

                    return false;
                }

                if (
                    !/^[a-z0-9-]+$/.test(
                        this.editForm.slug
                            .trim()
                    )
                )
                {
                    showToast(
                        'warning',
                        'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.'
                    );

                    return false;
                }

                if (
                    this.editForm.voucherCode
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Voucher code wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.editForm.description
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Description wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.editForm.bannerUrl
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Banner URL wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.editForm.type === 'percentage' &&
                    (
                        Number(this.editForm.discountPercentage) <= 0 ||
                        Number(this.editForm.discountPercentage) > 100
                    )
                )
                {
                    showToast(
                        'warning',
                        'Percentage discount harus berada pada rentang 1 sampai 100.'
                    );

                    return false;
                }

                if (
                    this.editForm.type === 'fixed' &&
                    Number(this.editForm.discountAmount) <= 0
                )
                {
                    showToast(
                        'warning',
                        'Discount amount wajib lebih besar dari 0.'
                    );

                    return false;
                }

                if (
                    this.editForm.type === 'cashback' &&
                    Number(this.editForm.cashbackAmount) <= 0
                )
                {
                    showToast(
                        'warning',
                        'Cashback amount wajib lebih besar dari 0.'
                    );

                    return false;
                }

                if (
                    Number(this.editForm.minimumTransaction) < 0 ||
                    Number(this.editForm.maximumDiscount) < 0
                )
                {
                    showToast(
                        'warning',
                        'Minimum transaction dan maximum discount tidak boleh negatif.'
                    );

                    return false;
                }

                if (
                    Number(this.editForm.quota) < 1
                )
                {
                    showToast(
                        'warning',
                        'Promotion quota minimal 1.'
                    );

                    return false;
                }

                if (
                    this.editForm.targetGames.length === 0
                )
                {
                    showToast(
                        'warning',
                        'Pilih minimal satu target game.'
                    );

                    return false;
                }

                if (
                    this.editForm.targetGames.includes('All Games') &&
                    this.editForm.targetGames.length > 1
                )
                {
                    showToast(
                        'warning',
                        'Pilih All Games saja atau pilih game tertentu tanpa All Games.'
                    );

                    return false;
                }

                if (
                    this.editForm.startAtKey === '' ||
                    this.editForm.endAtKey === ''
                )
                {
                    showToast(
                        'warning',
                        'Periode promo wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.editForm.endAtKey <
                    this.editForm.startAtKey
                )
                {
                    showToast(
                        'warning',
                        'End date tidak boleh lebih awal dari start date.'
                    );

                    return false;
                }

                return true;
            },

            savePromoChanges()
            {
                if (
                    !this.selectedPromotion ||
                    !this.validateEditForm()
                )
                {
                    return;
                }

                this.selectedPromotion.title =
                    this.editForm.title
                        .trim();

                this.selectedPromotion.slug =
                    this.editForm.slug
                        .trim();

                this.selectedPromotion.description =
                    this.editForm.description
                        .trim();

                this.selectedPromotion.bannerUrl =
                    this.editForm.bannerUrl
                        .trim();

                this.selectedPromotion.type =
                    this.editForm.type;

                this.selectedPromotion.typeLabel =
                    this.promoTypeLabel(
                        this.editForm.type
                    );

                this.selectedPromotion.discountPercentage =
                    Number(
                        this.editForm.discountPercentage
                    );

                this.selectedPromotion.discountAmount =
                    Number(
                        this.editForm.discountAmount
                    );

                this.selectedPromotion.cashbackAmount =
                    Number(
                        this.editForm.cashbackAmount
                    );

                this.selectedPromotion.voucherCode =
                    this.editForm.voucherCode
                        .trim()
                        .toUpperCase();

                this.selectedPromotion.minimumTransaction =
                    Number(
                        this.editForm.minimumTransaction
                    );

                this.selectedPromotion.maximumDiscount =
                    Number(
                        this.editForm.maximumDiscount
                    );

                this.selectedPromotion.quota =
                    Number(
                        this.editForm.quota
                    );

                this.selectedPromotion.targetCustomer =
                    this.editForm.targetCustomer;

                this.selectedPromotion.targetCustomerLabel =
                    this.targetCustomerLabel(
                        this.editForm.targetCustomer
                    );

                this.selectedPromotion.targetGames =
                    structuredClone(
                        this.editForm.targetGames
                    );

                this.selectedPromotion.startAtKey =
                    this.editForm.startAtKey;

                this.selectedPromotion.endAtKey =
                    this.editForm.endAtKey;

                this.selectedPromotion.startAt =
                    `${this.formatDateLabel(this.editForm.startAtKey)}, 00:00 WIB`;

                this.selectedPromotion.endAt =
                    `${this.formatDateLabel(this.editForm.endAtKey)}, 23:59 WIB`;

                this.selectedPromotion.updatedAt =
                    'Baru saja';

                closeModal(
                    'editPromoModal'
                );

                showToast(
                    'success',
                    `${this.selectedPromotion.title} berhasil diperbarui sebagai preview UI.`
                );
            },

            activatePromotion(promotion)
            {
                if (!promotion)
                {
                    return;
                }

                promotion.status =
                    'active';

                promotion.statusLabel =
                    'Active';

                promotion.updatedAt =
                    'Baru saja';

                showToast(
                    'success',
                    `${promotion.title} berhasil diaktifkan sebagai preview UI.`
                );
            },

            deactivatePromotion(promotion)
            {
                if (!promotion)
                {
                    return;
                }

                promotion.status =
                    'inactive';

                promotion.statusLabel =
                    'Inactive';

                promotion.updatedAt =
                    'Baru saja';

                showToast(
                    'success',
                    `${promotion.title} berhasil dinonaktifkan sebagai preview UI.`
                );
            },

            refreshPromotions()
            {
                showToast(
                    'success',
                    'Data promo berhasil diperbarui sebagai preview UI.'
                );
            },

            exportPromotions()
            {
                showToast(
                    'success',
                    `${this.filteredPromotions().length} promo akan diexport setelah backend report terhubung.`
                );
            },

            copyText(value, label)
            {
                if (!navigator.clipboard)
                {
                    showToast(
                        'warning',
                        `Salin ${label} secara manual: ${value}`
                    );

                    return;
                }

                navigator.clipboard
                    .writeText(value)
                    .then(() => {
                        showToast(
                            'success',
                            `${label} berhasil disalin.`
                        );
                    })
                    .catch(() => {
                        showToast(
                            'warning',
                            `Salin ${label} secara manual: ${value}`
                        );
                    });
            },
        };
    }
</script>

@endsection
