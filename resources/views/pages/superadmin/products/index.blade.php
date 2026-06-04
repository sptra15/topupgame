@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE PRODUCTS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Pada tahap backend:
    |
    | - Produk berasal dari API Digiflazz
    | - Harga beli provider disimpan sebagai base_price
    | - Harga jual user dan member dapat dihitung otomatis
    | - Sinkronisasi wajib dilakukan melalui service dan queue job
    |
    */

    $products = [
        [
            'id' => 1,
            'productId' => 'PRD-2026-0001',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'ML86',
            'game' => 'Mobile Legends',
            'gameSlug' => 'mobile-legends',
            'category' => 'Diamonds',
            'categorySlug' => 'diamonds',
            'name' => '86 Diamonds',
            'description' => 'Top up 86 Diamonds Mobile Legends.',
            'basePrice' => 21300,
            'userPrice' => 23500,
            'memberPrice' => 22500,
            'profitUser' => 2200,
            'profitMember' => 1200,
            'marginUser' => 10.33,
            'marginMember' => 5.63,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'synced',
            'syncStatusLabel' => 'Synced',
            'lastSyncedAt' => '28 Mei 2026, 15:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk populer dengan volume transaksi tinggi.',
        ],
        [
            'id' => 2,
            'productId' => 'PRD-2026-0002',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'ML172',
            'game' => 'Mobile Legends',
            'gameSlug' => 'mobile-legends',
            'category' => 'Diamonds',
            'categorySlug' => 'diamonds',
            'name' => '172 Diamonds',
            'description' => 'Top up 172 Diamonds Mobile Legends.',
            'basePrice' => 42100,
            'userPrice' => 45900,
            'memberPrice' => 44500,
            'profitUser' => 3800,
            'profitMember' => 2400,
            'marginUser' => 9.03,
            'marginMember' => 5.70,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'synced',
            'syncStatusLabel' => 'Synced',
            'lastSyncedAt' => '28 Mei 2026, 15:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk aktif.',
        ],
        [
            'id' => 3,
            'productId' => 'PRD-2026-0003',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'FF140',
            'game' => 'Free Fire',
            'gameSlug' => 'free-fire',
            'category' => 'Diamonds',
            'categorySlug' => 'diamonds',
            'name' => '140 Diamonds',
            'description' => 'Top up 140 Diamonds Free Fire.',
            'basePrice' => 16600,
            'userPrice' => 18900,
            'memberPrice' => 18100,
            'profitUser' => 2300,
            'profitMember' => 1500,
            'marginUser' => 13.86,
            'marginMember' => 9.04,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'synced',
            'syncStatusLabel' => 'Synced',
            'lastSyncedAt' => '28 Mei 2026, 15:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk dengan margin cukup baik.',
        ],
        [
            'id' => 4,
            'productId' => 'PRD-2026-0004',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'FF355',
            'game' => 'Free Fire',
            'gameSlug' => 'free-fire',
            'category' => 'Diamonds',
            'categorySlug' => 'diamonds',
            'name' => '355 Diamonds',
            'description' => 'Top up 355 Diamonds Free Fire.',
            'basePrice' => 42600,
            'userPrice' => 45900,
            'memberPrice' => 44900,
            'profitUser' => 3300,
            'profitMember' => 2300,
            'marginUser' => 7.75,
            'marginMember' => 5.40,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'synced',
            'syncStatusLabel' => 'Synced',
            'lastSyncedAt' => '28 Mei 2026, 15:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk aktif.',
        ],
        [
            'id' => 5,
            'productId' => 'PRD-2026-0005',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'VAL475',
            'game' => 'Valorant',
            'gameSlug' => 'valorant',
            'category' => 'Points',
            'categorySlug' => 'points',
            'name' => '475 VP',
            'description' => 'Top up 475 Valorant Points.',
            'basePrice' => 44600,
            'userPrice' => 48500,
            'memberPrice' => 47000,
            'profitUser' => 3900,
            'profitMember' => 2400,
            'marginUser' => 8.74,
            'marginMember' => 5.38,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'synced',
            'syncStatusLabel' => 'Synced',
            'lastSyncedAt' => '28 Mei 2026, 15:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk Valorant aktif.',
        ],
        [
            'id' => 6,
            'productId' => 'PRD-2026-0006',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'PUBG325',
            'game' => 'PUBG Mobile',
            'gameSlug' => 'pubg-mobile',
            'category' => 'UC',
            'categorySlug' => 'uc',
            'name' => '325 UC',
            'description' => 'Top up 325 UC PUBG Mobile.',
            'basePrice' => 70600,
            'userPrice' => 74900,
            'memberPrice' => 72900,
            'profitUser' => 4300,
            'profitMember' => 2300,
            'marginUser' => 6.09,
            'marginMember' => 3.26,
            'status' => 'inactive',
            'statusLabel' => 'Inactive',
            'syncStatus' => 'needs-review',
            'syncStatusLabel' => 'Needs Review',
            'lastSyncedAt' => '28 Mei 2026, 14:20 WIB',
            'updatedAt' => '28 Mei 2026, 14:20 WIB',
            'stockStatus' => 'unavailable',
            'stockStatusLabel' => 'Unavailable',
            'notes' => 'Produk dinonaktifkan sementara karena stock provider tidak tersedia.',
        ],
        [
            'id' => 7,
            'productId' => 'PRD-2026-0007',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'GI-WELKIN',
            'game' => 'Genshin Impact',
            'gameSlug' => 'genshin-impact',
            'category' => 'Membership',
            'categorySlug' => 'membership',
            'name' => 'Blessing of the Welkin Moon',
            'description' => 'Blessing of the Welkin Moon Genshin Impact.',
            'basePrice' => 71800,
            'userPrice' => 76900,
            'memberPrice' => 74900,
            'profitUser' => 5100,
            'profitMember' => 3100,
            'marginUser' => 7.10,
            'marginMember' => 4.32,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'synced',
            'syncStatusLabel' => 'Synced',
            'lastSyncedAt' => '28 Mei 2026, 15:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk membership aktif.',
        ],
        [
            'id' => 8,
            'productId' => 'PRD-2026-0008',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'HSR-ESP',
            'game' => 'Honkai: Star Rail',
            'gameSlug' => 'honkai-star-rail',
            'category' => 'Membership',
            'categorySlug' => 'membership',
            'name' => 'Express Supply Pass',
            'description' => 'Express Supply Pass Honkai: Star Rail.',
            'basePrice' => 71600,
            'userPrice' => 76900,
            'memberPrice' => 74900,
            'profitUser' => 5300,
            'profitMember' => 3300,
            'marginUser' => 7.40,
            'marginMember' => 4.61,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'synced',
            'syncStatusLabel' => 'Synced',
            'lastSyncedAt' => '28 Mei 2026, 15:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk aktif.',
        ],
        [
            'id' => 9,
            'productId' => 'PRD-2026-0009',
            'provider' => 'Manual',
            'providerSlug' => 'manual',
            'providerSku' => 'MANUAL-VOUCHER-01',
            'game' => 'Steam Wallet',
            'gameSlug' => 'steam-wallet',
            'category' => 'Voucher',
            'categorySlug' => 'voucher',
            'name' => 'Steam Wallet IDR 45.000',
            'description' => 'Voucher Steam Wallet regional Indonesia.',
            'basePrice' => 42000,
            'userPrice' => 47500,
            'memberPrice' => 46000,
            'profitUser' => 5500,
            'profitMember' => 4000,
            'marginUser' => 13.10,
            'marginMember' => 9.52,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'manual',
            'syncStatusLabel' => 'Manual Product',
            'lastSyncedAt' => '-',
            'updatedAt' => '27 Mei 2026, 12:00 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Produk manual tidak tersinkron dengan API provider.',
        ],
        [
            'id' => 10,
            'productId' => 'PRD-2026-0010',
            'provider' => 'Digiflazz',
            'providerSlug' => 'digiflazz',
            'providerSku' => 'ML257',
            'game' => 'Mobile Legends',
            'gameSlug' => 'mobile-legends',
            'category' => 'Diamonds',
            'categorySlug' => 'diamonds',
            'name' => '257 Diamonds',
            'description' => 'Top up 257 Diamonds Mobile Legends.',
            'basePrice' => 63100,
            'userPrice' => 68500,
            'memberPrice' => 66500,
            'profitUser' => 5400,
            'profitMember' => 3400,
            'marginUser' => 8.56,
            'marginMember' => 5.39,
            'status' => 'active',
            'statusLabel' => 'Active',
            'syncStatus' => 'syncing',
            'syncStatusLabel' => 'Syncing',
            'lastSyncedAt' => '28 Mei 2026, 14:58 WIB',
            'updatedAt' => '28 Mei 2026, 14:58 WIB',
            'stockStatus' => 'available',
            'stockStatusLabel' => 'Available',
            'notes' => 'Sedang menunggu respons provider.',
        ],
    ];
@endphp

<section
    x-data="superadminProductManager(
        @js($products)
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
                Products Management
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola produk top up, harga beli provider, harga jual user, harga member, profit margin, dan status sinkronisasi.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="syncAllProducts()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Sync All Products

            </button>

            <button
                type="button"
                @click="exportProducts()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Products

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
                    ✅ Product Catalog Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Kelola Harga Produk

                    <span class="gradient-text block">
                        Secara Fleksibel
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Pantau perubahan harga provider, atur markup, bedakan harga user dan member, serta nonaktifkan produk bermasalah.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[430px]">

                @foreach([
                    [
                        'title' => 'Total Products',
                        'value' => '428',
                        'icon' => '💎',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Active Products',
                        'value' => '412',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Needs Review',
                        'value' => '12',
                        'icon' => '⚠️',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Manual Products',
                        'value' => '4',
                        'icon' => '✍️',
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
        PRODUCT STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-6">

        @foreach([
            [
                'title' => 'All Products',
                'value' => '428',
                'icon' => '💎',
                'iconClass' => 'bg-violet-500/20 text-violet-300',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active',
                'value' => '412',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20 text-green-300',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '16',
                'icon' => '⛔',
                'iconClass' => 'bg-red-500/20 text-red-300',
                'valueClass' => 'text-red-400',
            ],
            [
                'title' => 'Synced',
                'value' => '408',
                'icon' => '🔄',
                'iconClass' => 'bg-cyan-500/20 text-cyan-300',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Needs Review',
                'value' => '12',
                'icon' => '⚠️',
                'iconClass' => 'bg-yellow-500/20 text-yellow-300',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Manual Products',
                'value' => '4',
                'icon' => '✍️',
                'iconClass' => 'bg-blue-500/20 text-blue-300',
                'valueClass' => 'text-blue-400',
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
                    Product Filters
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan pencarian dan filter untuk menemukan produk tertentu.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="filteredProducts().length"
                    class="font-black text-violet-400">
                </span>

                produk preview.

            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div class="md:col-span-2">

                <label
                    for="product_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Produk

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="product_search"
                        name="product_search"
                        x-model="filters.search"
                        type="text"
                        placeholder="Product ID, SKU, nama produk, game, atau kategori..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            {{-- Provider --}}
            <div>

                <label
                    for="product_provider"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Provider

                </label>

                <div class="relative mt-2">

                    <select
                        id="product_provider"
                        name="product_provider"
                        x-model="filters.provider"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Provider
                        </option>

                        <option value="digiflazz">
                            Digiflazz
                        </option>

                        <option value="manual">
                            Manual
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Status --}}
            <div>

                <label
                    for="product_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Product Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="product_status"
                        name="product_status"
                        x-model="filters.status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="active">
                            Active
                        </option>

                        <option value="inactive">
                            Inactive
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Game --}}
            <div>

                <label
                    for="product_game"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Game

                </label>

                <div class="relative mt-2">

                    <select
                        id="product_game"
                        name="product_game"
                        x-model="filters.game"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Game
                        </option>

                        <option value="mobile-legends">
                            Mobile Legends
                        </option>

                        <option value="free-fire">
                            Free Fire
                        </option>

                        <option value="valorant">
                            Valorant
                        </option>

                        <option value="pubg-mobile">
                            PUBG Mobile
                        </option>

                        <option value="genshin-impact">
                            Genshin Impact
                        </option>

                        <option value="honkai-star-rail">
                            Honkai: Star Rail
                        </option>

                        <option value="steam-wallet">
                            Steam Wallet
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Category --}}
            <div>

                <label
                    for="product_category"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Category

                </label>

                <div class="relative mt-2">

                    <select
                        id="product_category"
                        name="product_category"
                        x-model="filters.category"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Category
                        </option>

                        <option value="diamonds">
                            Diamonds
                        </option>

                        <option value="points">
                            Points
                        </option>

                        <option value="uc">
                            UC
                        </option>

                        <option value="membership">
                            Membership
                        </option>

                        <option value="voucher">
                            Voucher
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Sync Status --}}
            <div>

                <label
                    for="sync_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Sync Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="sync_status"
                        name="sync_status"
                        x-model="filters.syncStatus"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Sync Status
                        </option>

                        <option value="synced">
                            Synced
                        </option>

                        <option value="syncing">
                            Syncing
                        </option>

                        <option value="needs-review">
                            Needs Review
                        </option>

                        <option value="manual">
                            Manual Product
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
        BULK ACTIONS
    ========================================================== --}}
    <article
        x-show="selectedProductIds.length > 0"
        x-cloak
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4 sm:p-5">

        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                    Bulk Actions
                </p>

                <h2 class="mt-2 text-lg font-black">

                    <span x-text="selectedProductIds.length"></span>

                    produk dipilih

                </h2>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">

                <button
                    type="button"
                    @click="bulkActivate()"
                    class="rounded-xl border border-green-500/20 bg-green-500/10 px-4 py-3 text-xs font-bold text-green-300 transition hover:bg-green-500/20">

                    ✅ Activate

                </button>

                <button
                    type="button"
                    @click="bulkDeactivate()"
                    class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                    ⛔ Deactivate

                </button>

                <button
                    type="button"
                    @click="bulkSync()"
                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                    🔄 Sync Selected

                </button>

                <button
                    type="button"
                    @click="clearSelection()"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                    ✕ Clear Selection

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        PRODUCT LIST
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Product Catalog
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    All Products
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Klik detail untuk memeriksa harga dan profit margin.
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

            <table class="w-full min-w-[1480px]">

                <thead>

                    <tr class="border-b border-white/10 text-left text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-4 py-4 font-semibold">
                            <input
                                type="checkbox"
                                @change="toggleSelectCurrentPage($event.target.checked)"
                                :checked="isCurrentPageFullySelected()"
                                class="h-4 w-4 rounded border-white/20 bg-slate-950 text-violet-600 focus:ring-violet-500">
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Product
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Provider
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Category
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Base Price
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            User Price
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Member Price
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Profit
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Sync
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
                        x-for="product in paginatedProducts()"
                        :key="product.id">

                        <tr class="border-b border-white/5 text-sm transition hover:bg-white/5">

                            <td class="px-4 py-4">

                                <input
                                    type="checkbox"
                                    :checked="isSelected(product.id)"
                                    @change="toggleProductSelection(product.id)"
                                    class="h-4 w-4 rounded border-white/20 bg-slate-950 text-violet-600 focus:ring-violet-500">

                            </td>

                            <td class="px-4 py-4">

                                <div class="min-w-0">

                                    <p
                                        x-text="product.name"
                                        class="font-black">
                                    </p>

                                    <p
                                        x-text="product.game"
                                        class="mt-1 text-xs text-cyan-400">
                                    </p>

                                    <button
                                        type="button"
                                        @click="copyText(product.providerSku, 'Provider SKU')"
                                        class="mt-2 text-xs font-black text-violet-400 transition hover:text-violet-300">

                                        <span x-text="product.providerSku"></span>

                                        <span class="ml-1">
                                            📋
                                        </span>

                                    </button>

                                </div>

                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="product.provider"
                                    class="font-bold">
                                </p>

                                <p
                                    x-text="product.productId"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="product.category"
                                    class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1 text-[10px] font-black text-cyan-300">
                                </span>

                            </td>

                            <td
                                x-text="formatCurrency(product.basePrice)"
                                class="px-4 py-4 font-black text-yellow-400">
                            </td>

                            <td
                                x-text="formatCurrency(product.userPrice)"
                                class="px-4 py-4 font-black text-green-400">
                            </td>

                            <td
                                x-text="formatCurrency(product.memberPrice)"
                                class="px-4 py-4 font-black text-violet-300">
                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="formatCurrency(product.profitUser)"
                                    class="font-black text-green-400">
                                </p>

                                <p
                                    x-text="`${product.marginUser.toFixed(2)}% margin`"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="product.syncStatusLabel"
                                    :class="syncStatusClass(product.syncStatus)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="product.statusLabel"
                                    :class="productStatusClass(product.status)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="openDetailModal(product)"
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
        <div class="mt-6 space-y-3 xl:hidden">

            <template
                x-for="product in paginatedProducts()"
                :key="product.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex items-start gap-3">

                        <input
                            type="checkbox"
                            :checked="isSelected(product.id)"
                            @change="toggleProductSelection(product.id)"
                            class="mt-1 h-4 w-4 shrink-0 rounded border-white/20 bg-slate-950 text-violet-600 focus:ring-violet-500">

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-start justify-between gap-3">

                                <div class="min-w-0">

                                    <h3
                                        x-text="product.name"
                                        class="wrap-break-word font-black">
                                    </h3>

                                    <p
                                        x-text="product.game"
                                        class="mt-1 text-xs font-bold text-cyan-400">
                                    </p>

                                </div>

                                <span
                                    x-text="product.statusLabel"
                                    :class="productStatusClass(product.status)"
                                    class="shrink-0 rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </div>

                            <button
                                type="button"
                                @click="copyText(product.providerSku, 'Provider SKU')"
                                class="mt-3 wrap-break-word text-left text-xs font-black text-violet-400 transition hover:text-violet-300">

                                <span x-text="product.providerSku"></span>

                                <span class="ml-1">
                                    📋
                                </span>

                            </button>

                        </div>

                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Base Price
                            </p>

                            <p
                                x-text="formatCurrency(product.basePrice)"
                                class="mt-1 truncate text-xs font-black text-yellow-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                User Price
                            </p>

                            <p
                                x-text="formatCurrency(product.userPrice)"
                                class="mt-1 truncate text-xs font-black text-green-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Member Price
                            </p>

                            <p
                                x-text="formatCurrency(product.memberPrice)"
                                class="mt-1 truncate text-xs font-black text-violet-300">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                User Profit
                            </p>

                            <p
                                x-text="formatCurrency(product.profitUser)"
                                class="mt-1 truncate text-xs font-black text-green-300">
                            </p>

                        </article>

                    </div>

                    <div class="mt-3 flex flex-col gap-3 rounded-2xl bg-white/5 p-3 min-[420px]:flex-row min-[420px]:items-center min-[420px]:justify-between">

                        <div class="min-w-0">

                            <p class="text-[10px] text-gray-500">
                                Sync Status
                            </p>

                            <p
                                x-text="product.syncStatusLabel"
                                class="mt-1 wrap-break-word text-xs font-black text-cyan-300">
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="openDetailModal(product)"
                            class="shrink-0 rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Detail

                        </button>

                    </div>

                </article>

            </template>

        </div>

        {{-- Empty State --}}
        <div
            x-show="filteredProducts().length === 0"
            x-cloak
            class="mt-6 rounded-4xl border border-white/10 bg-white/5 p-6 text-center sm:p-10">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                🔍
            </div>

            <h3 class="mt-5 text-xl font-black">
                Produk Tidak Ditemukan
            </h3>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400">
                Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh produk.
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
        PRODUCT DETAIL MODAL
    ========================================================== --}}
    <div
        id="productDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Product Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Product Detail
                    </h2>

                    <template x-if="selectedProduct">

                        <button
                            type="button"
                            @click="copyText(selectedProduct.productId, 'Product ID')"
                            class="mt-3 wrap-break-word text-left text-sm font-black text-violet-300 transition hover:text-violet-200">

                            <span x-text="selectedProduct.productId"></span>

                            <span class="ml-1">
                                📋
                            </span>

                        </button>

                    </template>

                </div>

                <button
                    type="button"
                    onclick="closeModal('productDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedProduct">

                <div class="max-h-[74vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Summary --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4 sm:p-5">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="selectedProduct.name"
                                        class="text-lg font-black sm:text-xl">
                                    </h3>

                                    <span
                                        x-text="selectedProduct.statusLabel"
                                        :class="productStatusClass(selectedProduct.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                    <span
                                        x-text="selectedProduct.syncStatusLabel"
                                        :class="syncStatusClass(selectedProduct.syncStatus)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <p
                                    x-text="selectedProduct.game"
                                    class="mt-2 text-sm font-bold text-cyan-300">
                                </p>

                                <p
                                    x-text="selectedProduct.description"
                                    class="mt-3 text-sm leading-relaxed text-gray-300">
                                </p>

                                <p
                                    x-text="selectedProduct.notes"
                                    class="mt-3 text-sm leading-relaxed text-gray-400">
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-slate-950/40 p-4 lg:min-w-[230px]">

                                <p class="text-xs text-gray-500">
                                    User Selling Price
                                </p>

                                <h3
                                    x-text="formatCurrency(selectedProduct.userPrice)"
                                    class="mt-2 text-xl font-black text-green-400">
                                </h3>

                                <p
                                    x-text="`${selectedProduct.marginUser.toFixed(2)}% margin`"
                                    class="mt-2 text-xs text-gray-400">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Information Grid --}}
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                                Product Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Product ID', selectedProduct.productId],
                                        ['Game', selectedProduct.game],
                                        ['Category', selectedProduct.category],
                                        ['Product Name', selectedProduct.name],
                                        ['Provider', selectedProduct.provider],
                                        ['Provider SKU', selectedProduct.providerSku],
                                        ['Stock Status', selectedProduct.stockStatusLabel]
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

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                                Pricing Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Base Price', formatCurrency(selectedProduct.basePrice)],
                                        ['User Price', formatCurrency(selectedProduct.userPrice)],
                                        ['Member Price', formatCurrency(selectedProduct.memberPrice)],
                                        ['User Profit', formatCurrency(selectedProduct.profitUser)],
                                        ['Member Profit', formatCurrency(selectedProduct.profitMember)],
                                        ['User Margin', `${selectedProduct.marginUser.toFixed(2)}%`],
                                        ['Member Margin', `${selectedProduct.marginMember.toFixed(2)}%`]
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

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                                Sync Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Sync Status', selectedProduct.syncStatusLabel],
                                        ['Last Synced At', selectedProduct.lastSyncedAt],
                                        ['Last Updated', selectedProduct.updatedAt],
                                        ['Stock Status', selectedProduct.stockStatusLabel]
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

                    </div>

                    {{-- Pricing Actions --}}
                    <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-4 sm:p-5">

                        <h3 class="font-black text-green-300">
                            Pricing Actions
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-300">
                            Gunakan aksi berikut untuk mengatur harga dan status produk.
                        </p>

                        <div class="mt-5 grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                            <button
                                type="button"
                                @click="openEditPriceModal(selectedProduct)"
                                class="rounded-2xl border border-green-500/20 bg-green-500/10 px-5 py-3.5 text-sm font-bold text-green-300 transition hover:bg-green-500/20">

                                💰 Edit Pricing

                            </button>

                            <button
                                type="button"
                                @click="syncProduct(selectedProduct)"
                                :disabled="selectedProduct.providerSlug === 'manual'"
                                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                🔄 Sync Product

                            </button>

                            <button
                                type="button"
                                @click="activateProduct(selectedProduct)"
                                :disabled="selectedProduct.status === 'active'"
                                class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-5 py-3.5 text-sm font-bold text-violet-300 transition hover:bg-violet-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ✅ Activate

                            </button>

                            <button
                                type="button"
                                @click="deactivateProduct(selectedProduct)"
                                :disabled="selectedProduct.status === 'inactive'"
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
        EDIT PRICE MODAL
    ========================================================== --}}
    <div
        id="editProductPriceModal"
        class="fixed inset-0 z-[110] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-green-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-500/10 text-2xl">
                    💰
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Edit Product Pricing
                </h2>

                <template x-if="selectedProduct">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Atur harga user dan member untuk:
                        </p>

                        <article class="mt-4 rounded-3xl border border-green-500/20 bg-green-500/10 p-4">

                            <h3
                                x-text="selectedProduct.name"
                                class="font-black text-green-300">
                            </h3>

                            <p
                                x-text="`${selectedProduct.game} — ${selectedProduct.providerSku}`"
                                class="mt-2 wrap-break-word text-sm text-gray-300">
                            </p>

                        </article>

                        <div class="mt-5 space-y-5">

                            <div>

                                <label
                                    for="base_price"
                                    class="block text-sm font-semibold text-gray-300">

                                    Base Price Provider

                                </label>

                                <input
                                    id="base_price"
                                    name="base_price"
                                    :value="selectedProduct.basePrice"
                                    type="number"
                                    readonly
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-yellow-300 opacity-70">

                            </div>

                            <div>

                                <label
                                    for="user_price"
                                    class="block text-sm font-semibold text-gray-300">

                                    User Selling Price *

                                </label>

                                <input
                                    id="user_price"
                                    name="user_price"
                                    x-model.number="priceForm.userPrice"
                                    type="number"
                                    min="0"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                            </div>

                            <div>

                                <label
                                    for="member_price"
                                    class="block text-sm font-semibold text-gray-300">

                                    Member Selling Price *

                                </label>

                                <input
                                    id="member_price"
                                    name="member_price"
                                    x-model.number="priceForm.memberPrice"
                                    type="number"
                                    min="0"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                            </div>

                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3">

                            <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    User Profit
                                </p>

                                <h3
                                    x-text="formatCurrency(calculateUserProfit())"
                                    class="mt-2 wrap-break-word text-sm font-black text-green-300">
                                </h3>

                                <p
                                    x-text="`${calculateUserMargin().toFixed(2)}% margin`"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </article>

                            <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Member Profit
                                </p>

                                <h3
                                    x-text="formatCurrency(calculateMemberProfit())"
                                    class="mt-2 wrap-break-word text-sm font-black text-violet-300">
                                </h3>

                                <p
                                    x-text="`${calculateMemberMargin().toFixed(2)}% margin`"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </article>

                        </div>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editProductPriceModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveProductPricing()"
                    class="rounded-2xl bg-green-600 px-5 py-3.5 text-sm font-bold transition hover:bg-green-700">

                    Save Pricing

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function superadminProductManager(initialProducts)
    {
        return {
            products:
                structuredClone(initialProducts),

            selectedProduct:
                null,

            selectedProductIds:
                [],

            currentPage:
                1,

            perPage:
                5,

            priceForm: {
                userPrice:
                    0,
                memberPrice:
                    0,
            },

            filters: {
                search:
                    '',
                provider:
                    'all',
                status:
                    'all',
                game:
                    'all',
                category:
                    'all',
                syncStatus:
                    'all',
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

            filteredProducts()
            {
                const keyword =
                    this.filters.search
                        .trim()
                        .toLowerCase();

                return this.products.filter((product) => {
                    const searchableContent = [
                        product.productId,
                        product.providerSku,
                        product.name,
                        product.game,
                        product.category,
                        product.provider,
                    ]
                        .join(' ')
                        .toLowerCase();

                    const matchesSearch =
                        keyword === '' ||
                        searchableContent.includes(keyword);

                    const matchesProvider =
                        this.filters.provider === 'all' ||
                        product.providerSlug === this.filters.provider;

                    const matchesStatus =
                        this.filters.status === 'all' ||
                        product.status === this.filters.status;

                    const matchesGame =
                        this.filters.game === 'all' ||
                        product.gameSlug === this.filters.game;

                    const matchesCategory =
                        this.filters.category === 'all' ||
                        product.categorySlug === this.filters.category;

                    const matchesSyncStatus =
                        this.filters.syncStatus === 'all' ||
                        product.syncStatus === this.filters.syncStatus;

                    return (
                        matchesSearch &&
                        matchesProvider &&
                        matchesStatus &&
                        matchesGame &&
                        matchesCategory &&
                        matchesSyncStatus
                    );
                });
            },

            paginatedProducts()
            {
                const products =
                    this.filteredProducts();

                const start =
                    (
                        this.currentPage -
                        1
                    ) *
                    this.perPage;

                return products.slice(
                    start,
                    start + this.perPage
                );
            },

            totalPages()
            {
                return Math.max(
                    Math.ceil(
                        this.filteredProducts().length /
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
                    provider:
                        'all',
                    status:
                        'all',
                    game:
                        'all',
                    category:
                        'all',
                    syncStatus:
                        'all',
                };

                this.resetPagination();

                showToast(
                    'info',
                    'Filter produk berhasil direset.'
                );
            },

            productStatusClass(status)
            {
                const classes = {
                    active:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    inactive:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.inactive;
            },

            syncStatusClass(status)
            {
                const classes = {
                    synced:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    syncing:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    'needs-review':
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    manual:
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                };

                return classes[status] ?? classes['needs-review'];
            },

            openDetailModal(product)
            {
                this.selectedProduct =
                    product;

                openModal(
                    'productDetailModal'
                );
            },

            openEditPriceModal(product)
            {
                if (!product)
                {
                    return;
                }

                this.selectedProduct =
                    product;

                this.priceForm = {
                    userPrice:
                        Number(product.userPrice),
                    memberPrice:
                        Number(product.memberPrice),
                };

                openModal(
                    'editProductPriceModal'
                );
            },

            calculateUserProfit()
            {
                if (!this.selectedProduct)
                {
                    return 0;
                }

                return (
                    Number(this.priceForm.userPrice) -
                    Number(this.selectedProduct.basePrice)
                );
            },

            calculateMemberProfit()
            {
                if (!this.selectedProduct)
                {
                    return 0;
                }

                return (
                    Number(this.priceForm.memberPrice) -
                    Number(this.selectedProduct.basePrice)
                );
            },

            calculateUserMargin()
            {
                if (
                    !this.selectedProduct ||
                    Number(this.selectedProduct.basePrice) <= 0
                )
                {
                    return 0;
                }

                return (
                    this.calculateUserProfit() /
                    Number(this.selectedProduct.basePrice)
                ) * 100;
            },

            calculateMemberMargin()
            {
                if (
                    !this.selectedProduct ||
                    Number(this.selectedProduct.basePrice) <= 0
                )
                {
                    return 0;
                }

                return (
                    this.calculateMemberProfit() /
                    Number(this.selectedProduct.basePrice)
                ) * 100;
            },

            saveProductPricing()
            {
                if (!this.selectedProduct)
                {
                    return;
                }

                if (
                    Number(this.priceForm.userPrice) <= 0 ||
                    Number(this.priceForm.memberPrice) <= 0
                )
                {
                    showToast(
                        'warning',
                        'Harga user dan harga member wajib lebih besar dari 0.'
                    );

                    return;
                }

                if (
                    Number(this.priceForm.userPrice) <
                    Number(this.selectedProduct.basePrice)
                )
                {
                    showToast(
                        'warning',
                        'Harga user tidak boleh lebih rendah dari harga beli provider.'
                    );

                    return;
                }

                if (
                    Number(this.priceForm.memberPrice) <
                    Number(this.selectedProduct.basePrice)
                )
                {
                    showToast(
                        'warning',
                        'Harga member tidak boleh lebih rendah dari harga beli provider.'
                    );

                    return;
                }

                if (
                    Number(this.priceForm.memberPrice) >
                    Number(this.priceForm.userPrice)
                )
                {
                    showToast(
                        'warning',
                        'Harga member tidak boleh lebih tinggi dari harga user.'
                    );

                    return;
                }

                this.selectedProduct.userPrice =
                    Number(
                        this.priceForm.userPrice
                    );

                this.selectedProduct.memberPrice =
                    Number(
                        this.priceForm.memberPrice
                    );

                this.selectedProduct.profitUser =
                    this.calculateUserProfit();

                this.selectedProduct.profitMember =
                    this.calculateMemberProfit();

                this.selectedProduct.marginUser =
                    this.calculateUserMargin();

                this.selectedProduct.marginMember =
                    this.calculateMemberMargin();

                this.selectedProduct.updatedAt =
                    'Baru saja';

                closeModal(
                    'editProductPriceModal'
                );

                showToast(
                    'success',
                    `${this.selectedProduct.name} berhasil diperbarui sebagai preview UI.`
                );
            },

            syncProduct(product)
            {
                if (!product)
                {
                    return;
                }

                if (
                    product.providerSlug ===
                    'manual'
                )
                {
                    showToast(
                        'warning',
                        'Produk manual tidak dapat disinkronkan melalui API provider.'
                    );

                    return;
                }

                product.syncStatus =
                    'syncing';

                product.syncStatusLabel =
                    'Syncing';

                product.lastSyncedAt =
                    'Sedang diproses';

                showToast(
                    'info',
                    `${product.name} sedang disinkronkan sebagai preview UI.`
                );

                setTimeout(() => {
                    product.syncStatus =
                        'synced';

                    product.syncStatusLabel =
                        'Synced';

                    product.lastSyncedAt =
                        'Baru saja';

                    product.updatedAt =
                        'Baru saja';

                    showToast(
                        'success',
                        `${product.name} berhasil disinkronkan.`
                    );
                }, 1500);
            },

            syncAllProducts()
            {
                const syncableProducts =
                    this.products.filter((product) => {
                        return (
                            product.providerSlug !==
                            'manual'
                        );
                    });

                syncableProducts.forEach((product) => {
                    product.syncStatus =
                        'syncing';

                    product.syncStatusLabel =
                        'Syncing';
                });

                showToast(
                    'info',
                    `${syncableProducts.length} produk sedang disinkronkan sebagai preview UI.`
                );

                setTimeout(() => {
                    syncableProducts.forEach((product) => {
                        product.syncStatus =
                            'synced';

                        product.syncStatusLabel =
                            'Synced';

                        product.lastSyncedAt =
                            'Baru saja';

                        product.updatedAt =
                            'Baru saja';
                    });

                    showToast(
                        'success',
                        'Seluruh produk Digiflazz berhasil disinkronkan sebagai preview UI.'
                    );
                }, 1800);
            },

            activateProduct(product)
            {
                if (!product)
                {
                    return;
                }

                product.status =
                    'active';

                product.statusLabel =
                    'Active';

                showToast(
                    'success',
                    `${product.name} berhasil diaktifkan sebagai preview UI.`
                );
            },

            deactivateProduct(product)
            {
                if (!product)
                {
                    return;
                }

                product.status =
                    'inactive';

                product.statusLabel =
                    'Inactive';

                showToast(
                    'success',
                    `${product.name} berhasil dinonaktifkan sebagai preview UI.`
                );
            },

            isSelected(productId)
            {
                return this.selectedProductIds.includes(
                    productId
                );
            },

            toggleProductSelection(productId)
            {
                if (
                    this.isSelected(productId)
                )
                {
                    this.selectedProductIds =
                        this.selectedProductIds.filter((id) => {
                            return id !== productId;
                        });

                    return;
                }

                this.selectedProductIds.push(
                    productId
                );
            },

            isCurrentPageFullySelected()
            {
                const currentIds =
                    this.paginatedProducts()
                        .map((product) => {
                            return product.id;
                        });

                return (
                    currentIds.length > 0 &&
                    currentIds.every((id) => {
                        return this.isSelected(id);
                    })
                );
            },

            toggleSelectCurrentPage(checked)
            {
                const currentIds =
                    this.paginatedProducts()
                        .map((product) => {
                            return product.id;
                        });

                if (checked)
                {
                    this.selectedProductIds = [
                        ...new Set([
                            ...this.selectedProductIds,
                            ...currentIds,
                        ]),
                    ];

                    return;
                }

                this.selectedProductIds =
                    this.selectedProductIds.filter((id) => {
                        return !currentIds.includes(id);
                    });
            },

            selectedProducts()
            {
                return this.products.filter((product) => {
                    return this.selectedProductIds.includes(
                        product.id
                    );
                });
            },

            clearSelection()
            {
                this.selectedProductIds =
                    [];

                showToast(
                    'info',
                    'Pilihan produk berhasil direset.'
                );
            },

            bulkActivate()
            {
                const selected =
                    this.selectedProducts();

                selected.forEach((product) => {
                    product.status =
                        'active';

                    product.statusLabel =
                        'Active';
                });

                showToast(
                    'success',
                    `${selected.length} produk berhasil diaktifkan sebagai preview UI.`
                );

                this.clearSelection();
            },

            bulkDeactivate()
            {
                const selected =
                    this.selectedProducts();

                selected.forEach((product) => {
                    product.status =
                        'inactive';

                    product.statusLabel =
                        'Inactive';
                });

                showToast(
                    'success',
                    `${selected.length} produk berhasil dinonaktifkan sebagai preview UI.`
                );

                this.clearSelection();
            },

            bulkSync()
            {
                const selected =
                    this.selectedProducts()
                        .filter((product) => {
                            return (
                                product.providerSlug !==
                                'manual'
                            );
                        });

                selected.forEach((product) => {
                    product.syncStatus =
                        'syncing';

                    product.syncStatusLabel =
                        'Syncing';
                });

                showToast(
                    'info',
                    `${selected.length} produk sedang disinkronkan sebagai preview UI.`
                );

                setTimeout(() => {
                    selected.forEach((product) => {
                        product.syncStatus =
                            'synced';

                        product.syncStatusLabel =
                            'Synced';

                        product.lastSyncedAt =
                            'Baru saja';

                        product.updatedAt =
                            'Baru saja';
                    });

                    showToast(
                        'success',
                        `${selected.length} produk berhasil disinkronkan.`
                    );
                }, 1600);

                this.clearSelection();
            },

            exportProducts()
            {
                showToast(
                    'success',
                    `${this.filteredProducts().length} produk akan diexport setelah backend report terhubung.`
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
