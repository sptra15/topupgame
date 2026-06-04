@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE ANALYTICS DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data pada halaman ini masih berupa dummy.
    | Pada tahap backend, data akan diambil dari database transaksi.
    |
    */

    $revenueChart = [
        [
            'label' => 'Sen',
            'date' => '25 Mei',
            'revenue' => 4250000,
            'transactions' => 168,
        ],
        [
            'label' => 'Sel',
            'date' => '26 Mei',
            'revenue' => 6180000,
            'transactions' => 224,
        ],
        [
            'label' => 'Rab',
            'date' => '27 Mei',
            'revenue' => 5840000,
            'transactions' => 206,
        ],
        [
            'label' => 'Kam',
            'date' => '28 Mei',
            'revenue' => 8420000,
            'transactions' => 284,
        ],
        [
            'label' => 'Jum',
            'date' => '29 Mei',
            'revenue' => 7250000,
            'transactions' => 252,
        ],
        [
            'label' => 'Sab',
            'date' => '30 Mei',
            'revenue' => 9360000,
            'transactions' => 328,
        ],
        [
            'label' => 'Min',
            'date' => '31 Mei',
            'revenue' => 10840000,
            'transactions' => 386,
        ],
    ];

    $topGames = [
        [
            'id' => 1,
            'name' => 'Mobile Legends',
            'category' => 'MOBA',
            'icon' => '⚔️',
            'orders' => 1248,
            'revenue' => 58450000,
            'growth' => 18,
            'percentage' => 92,
        ],
        [
            'id' => 2,
            'name' => 'Free Fire',
            'category' => 'Battle Royale',
            'icon' => '🔥',
            'orders' => 986,
            'revenue' => 42680000,
            'growth' => 14,
            'percentage' => 78,
        ],
        [
            'id' => 3,
            'name' => 'PUBG Mobile',
            'category' => 'Battle Royale',
            'icon' => '🎯',
            'orders' => 632,
            'revenue' => 34750000,
            'growth' => 11,
            'percentage' => 64,
        ],
        [
            'id' => 4,
            'name' => 'Valorant',
            'category' => 'FPS',
            'icon' => '⚡',
            'orders' => 438,
            'revenue' => 28560000,
            'growth' => 9,
            'percentage' => 52,
        ],
        [
            'id' => 5,
            'name' => 'Genshin Impact',
            'category' => 'RPG',
            'icon' => '✨',
            'orders' => 352,
            'revenue' => 24820000,
            'growth' => 7,
            'percentage' => 44,
        ],
    ];

    $topProducts = [
        [
            'id' => 1,
            'name' => '172 Diamond',
            'game' => 'Mobile Legends',
            'sku' => 'MLBB-172',
            'icon' => '⚔️',
            'price' => 46500,
            'orders' => 426,
            'revenue' => 19809000,
            'growth' => 21,
        ],
        [
            'id' => 2,
            'name' => '355 Diamond',
            'game' => 'Free Fire',
            'sku' => 'FF-355',
            'icon' => '🔥',
            'price' => 52000,
            'orders' => 318,
            'revenue' => 16536000,
            'growth' => 16,
        ],
        [
            'id' => 3,
            'name' => 'Weekly Diamond Pass',
            'game' => 'Mobile Legends',
            'sku' => 'MLBB-WEEKLY',
            'icon' => '🎟️',
            'price' => 28500,
            'orders' => 284,
            'revenue' => 8094000,
            'growth' => 13,
        ],
        [
            'id' => 4,
            'name' => '325 UC',
            'game' => 'PUBG Mobile',
            'sku' => 'PUBG-325',
            'icon' => '🎯',
            'price' => 75000,
            'orders' => 196,
            'revenue' => 14700000,
            'growth' => 9,
        ],
        [
            'id' => 5,
            'name' => 'Blessing of the Welkin Moon',
            'game' => 'Genshin Impact',
            'sku' => 'GI-WELKIN',
            'icon' => '✨',
            'price' => 69000,
            'orders' => 168,
            'revenue' => 11592000,
            'growth' => 8,
        ],
    ];

    $paymentMethods = [
        [
            'id' => 1,
            'name' => 'QRIS',
            'icon' => '▦',
            'transactions' => 864,
            'successRate' => 98,
            'revenue' => 32580000,
            'percentage' => 94,
        ],
        [
            'id' => 2,
            'name' => 'GoPay',
            'icon' => '📱',
            'transactions' => 522,
            'successRate' => 97,
            'revenue' => 21450000,
            'percentage' => 76,
        ],
        [
            'id' => 3,
            'name' => 'DANA',
            'icon' => '💳',
            'transactions' => 416,
            'successRate' => 96,
            'revenue' => 18680000,
            'percentage' => 68,
        ],
        [
            'id' => 4,
            'name' => 'BCA Virtual Account',
            'icon' => '🏦',
            'transactions' => 284,
            'successRate' => 99,
            'revenue' => 15750000,
            'percentage' => 58,
        ],
        [
            'id' => 5,
            'name' => 'OVO',
            'icon' => '🟣',
            'transactions' => 318,
            'successRate' => 95,
            'revenue' => 14280000,
            'percentage' => 52,
        ],
    ];

    $transactions = [
        [
            'id' => 1,
            'invoice' => 'INV-2026-1042',
            'customer' => 'Rizky Pratama',
            'customerType' => 'Member',
            'email' => 'rizky@example.com',
            'game' => 'Mobile Legends',
            'product' => '172 Diamond',
            'payment' => 'QRIS',
            'amount' => 41500,
            'status' => 'success',
            'statusLabel' => 'Success',
            'createdAt' => '28 Mei 2026, 14:32 WIB',
            'updatedAt' => '28 Mei 2026, 14:33 WIB',
            'providerReference' => 'DF-MLBB-20260528-1042',
        ],
        [
            'id' => 2,
            'invoice' => 'INV-2026-1041',
            'customer' => 'Guest Checkout',
            'customerType' => 'Guest',
            'email' => 'guestff@example.com',
            'game' => 'Free Fire',
            'product' => '355 Diamond',
            'payment' => 'DANA',
            'amount' => 53000,
            'status' => 'processing',
            'statusLabel' => 'Processing',
            'createdAt' => '28 Mei 2026, 15:04 WIB',
            'updatedAt' => '28 Mei 2026, 15:05 WIB',
            'providerReference' => 'DF-FF-20260528-1041',
        ],
        [
            'id' => 3,
            'invoice' => 'INV-2026-1040',
            'customer' => 'Dinda Maharani',
            'customerType' => 'Member',
            'email' => 'dinda@example.com',
            'game' => 'PUBG Mobile',
            'product' => '325 UC',
            'payment' => 'BCA Virtual Account',
            'amount' => 79000,
            'status' => 'pending',
            'statusLabel' => 'Pending',
            'createdAt' => '28 Mei 2026, 15:20 WIB',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
            'providerReference' => 'DF-PUBG-20260528-1040',
        ],
        [
            'id' => 4,
            'invoice' => 'INV-2026-1039',
            'customer' => 'Arya Saputra',
            'customerType' => 'Registered User',
            'email' => 'arya@example.com',
            'game' => 'Valorant',
            'product' => '475 Valorant Points',
            'payment' => 'GoPay',
            'amount' => 57000,
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'createdAt' => '28 Mei 2026, 11:10 WIB',
            'updatedAt' => '28 Mei 2026, 11:24 WIB',
            'providerReference' => 'DF-VAL-20260528-1039',
        ],
        [
            'id' => 5,
            'invoice' => 'INV-2026-1038',
            'customer' => 'Nabila Azzahra',
            'customerType' => 'Member',
            'email' => 'nabila@example.com',
            'game' => 'Genshin Impact',
            'product' => 'Blessing of the Welkin Moon',
            'payment' => 'QRIS',
            'amount' => 64000,
            'status' => 'success',
            'statusLabel' => 'Success',
            'createdAt' => '27 Mei 2026, 18:42 WIB',
            'updatedAt' => '27 Mei 2026, 18:43 WIB',
            'providerReference' => 'DF-GI-20260527-1038',
        ],
        [
            'id' => 6,
            'invoice' => 'INV-2026-1037',
            'customer' => 'Guest Checkout',
            'customerType' => 'Guest',
            'email' => 'guesthok@example.com',
            'game' => 'Honor of Kings',
            'product' => '80 Tokens',
            'payment' => 'OVO',
            'amount' => 25500,
            'status' => 'refunded',
            'statusLabel' => 'Refunded',
            'createdAt' => '27 Mei 2026, 16:12 WIB',
            'updatedAt' => '27 Mei 2026, 17:12 WIB',
            'providerReference' => 'DF-HOK-20260527-1037',
        ],
        [
            'id' => 7,
            'invoice' => 'INV-2026-1036',
            'customer' => 'Bagas Ramadhan',
            'customerType' => 'Registered User',
            'email' => 'bagas@example.com',
            'game' => 'Mobile Legends',
            'product' => '86 Diamond',
            'payment' => 'QRIS',
            'amount' => 24500,
            'status' => 'expired',
            'statusLabel' => 'Expired',
            'createdAt' => '27 Mei 2026, 12:02 WIB',
            'updatedAt' => '27 Mei 2026, 13:02 WIB',
            'providerReference' => '-',
        ],
    ];
@endphp

<section
    x-data="reportsAnalytics(
        @js($revenueChart),
        @js($topGames),
        @js($topProducts),
        @js($paymentMethods),
        @js($transactions)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Business Intelligence
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Reports & Analytics
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau pendapatan, transaksi, game terlaris, produk populer, dan performa metode pembayaran.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="openExportModal()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📥 Export Report

            </button>

            <button
                type="button"
                @click="refreshAnalytics()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                🔄 Refresh Analytics

            </button>

        </div>

    </div>

    {{-- =========================================================
        ANALYTICS OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Analytics System Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Revenue Performance

                    <span class="gradient-text block">
                        Terus Bertumbuh
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Laporan penjualan membantu admin mengambil keputusan berdasarkan performa transaksi dan produk.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-105">

                @foreach([
                    [
                        'title' => 'Revenue Today',
                        'value' => 'Rp 8,4 Jt',
                        'icon' => '💰',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Transactions',
                        'value' => '284',
                        'icon' => '🧾',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Average Order',
                        'value' => 'Rp 29.648',
                        'icon' => '📊',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Conversion',
                        'value' => '78,4%',
                        'icon' => '📈',
                        'class' => 'text-yellow-400',
                    ],
                ] as $overview)

                    <article class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:p-5">

                        <div class="text-xl sm:text-2xl">
                            {{ $overview['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $overview['title'] }}
                        </p>

                        <h3 class="mt-1 wrap-break-word text-sm font-black sm:text-base {{ $overview['class'] }}">
                            {{ $overview['value'] }}
                        </h3>

                    </article>

                @endforeach

            </div>

        </div>

    </article>

    {{-- =========================================================
        REPORT FILTER
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Report Period
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Pilih periode laporan untuk memperbarui seluruh grafik dan ringkasan statistik.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Last updated:

                <span
                    x-text="lastUpdated"
                    class="font-black text-violet-400">
                </span>

            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[180px_minmax(0,1fr)_minmax(0,1fr)_auto]">

            <div>

                <label
                    for="report_period"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Period

                </label>

                <div class="relative mt-2">

                    <select
                        id="report_period"
                        name="report_period"
                        x-model="period"
                        @change="updatePeriod()"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="today">
                            Today
                        </option>

                        <option value="7-days">
                            Last 7 Days
                        </option>

                        <option value="30-days">
                            Last 30 Days
                        </option>

                        <option value="this-month">
                            This Month
                        </option>

                        <option value="custom">
                            Custom Range
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="report_start_date"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Start Date

                </label>

                <input
                    id="report_start_date"
                    name="report_start_date"
                    x-model="startDate"
                    type="date"
                    :disabled="period !== 'custom'"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

            <div>

                <label
                    for="report_end_date"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    End Date

                </label>

                <input
                    id="report_end_date"
                    name="report_end_date"
                    x-model="endDate"
                    type="date"
                    :disabled="period !== 'custom'"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="applyFilter()"
                    class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 xl:w-auto">

                    Apply Filter

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        KPI STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        <template
            x-for="stat in statistics"
            :key="stat.title">

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex items-start justify-between gap-3">

                    <div
                        :class="stat.iconClass"
                        class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl">

                        <span x-text="stat.icon"></span>

                    </div>

                    <span
                        :class="stat.trend >= 0
                            ? 'border-green-500/20 bg-green-500/10 text-green-400'
                            : 'border-red-500/20 bg-red-500/10 text-red-400'"
                        class="rounded-full border px-2.5 py-1 text-[10px] font-black">

                        <span x-text="stat.trend >= 0 ? '↑' : '↓'"></span>

                        <span x-text="`${Math.abs(stat.trend)}%`"></span>

                    </span>

                </div>

                <p
                    x-text="stat.title"
                    class="mt-4 text-xs text-gray-400 sm:text-sm">
                </p>

                <h2
                    x-text="stat.value"
                    :class="stat.valueClass"
                    class="mt-2 wrap-break-word text-2xl font-black sm:text-3xl">
                </h2>

            </article>

        </template>

    </div>

    {{-- =========================================================
        CHARTS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 2xl:grid-cols-2">

        {{-- Revenue Chart --}}
        <article class="min-w-0 rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <div class="flex flex-col gap-3 min-[500px]:flex-row min-[500px]:items-end min-[500px]:justify-between">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Revenue Analytics
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Revenue Overview
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        Pendapatan harian selama tujuh hari terakhir.
                    </p>

                </div>

                <div class="rounded-2xl border border-green-500/20 bg-green-500/10 px-4 py-3">

                    <p class="text-xs text-green-300">
                        Total Revenue
                    </p>

                    <h3
                        x-text="formatRupiah(totalRevenue())"
                        class="mt-1 text-sm font-black text-green-400 sm:text-base">
                    </h3>

                </div>

            </div>

            <div class="mt-7 overflow-x-auto pb-2">

                <div class="flex min-w-145 items-end gap-3">

                    <template
                        x-for="item in revenueChart"
                        :key="item.date">

                        <div class="flex min-w-0 flex-1 flex-col items-center">

                            <p
                                x-text="formatCompactRupiah(item.revenue)"
                                class="mb-3 text-[10px] font-black text-green-400">
                            </p>

                            <div class="flex h-64 w-full items-end rounded-2xl bg-white/5 p-1.5">

                                <div
                                    :style="`height: ${revenueBarHeight(item.revenue)}%`"
                                    class="w-full rounded-xl bg-linear-to-t from-violet-600 to-cyan-400 transition-all duration-500">
                                </div>

                            </div>

                            <p
                                x-text="item.label"
                                class="mt-3 text-xs font-black">
                            </p>

                            <p
                                x-text="item.date"
                                class="mt-1 text-[10px] text-gray-500">
                            </p>

                        </div>

                    </template>

                </div>

            </div>

        </article>

        {{-- Transactions Chart --}}
        <article class="min-w-0 rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <div class="flex flex-col gap-3 min-[500px]:flex-row min-[500px]:items-end min-[500px]:justify-between">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                        Transaction Analytics
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Transaction Volume
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        Jumlah transaksi harian pada periode aktif.
                    </p>

                </div>

                <div class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3">

                    <p class="text-xs text-cyan-300">
                        Total Orders
                    </p>

                    <h3
                        x-text="formatNumber(totalTransactions())"
                        class="mt-1 text-sm font-black text-cyan-400 sm:text-base">
                    </h3>

                </div>

            </div>

            <div class="mt-7 overflow-x-auto pb-2">

                <div class="flex min-w-145 items-end gap-3">

                    <template
                        x-for="item in revenueChart"
                        :key="`transaction-${item.date}`">

                        <div class="flex min-w-0 flex-1 flex-col items-center">

                            <p
                                x-text="formatNumber(item.transactions)"
                                class="mb-3 text-[10px] font-black text-cyan-400">
                            </p>

                            <div class="flex h-64 w-full items-end rounded-2xl bg-white/5 p-1.5">

                                <div
                                    :style="`height: ${transactionBarHeight(item.transactions)}%`"
                                    class="w-full rounded-xl bg-linear-to-t from-cyan-600 to-blue-400 transition-all duration-500">
                                </div>

                            </div>

                            <p
                                x-text="item.label"
                                class="mt-3 text-xs font-black">
                            </p>

                            <p
                                x-text="item.date"
                                class="mt-1 text-[10px] text-gray-500">
                            </p>

                        </div>

                    </template>

                </div>

            </div>

        </article>

    </div>

    {{-- =========================================================
        TOP SELLING DATA
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 2xl:grid-cols-2">

        {{-- Top Games --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Catalog Performance
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Top Selling Games
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Ranking game berdasarkan pendapatan pada periode aktif.
                </p>

            </div>

            <div class="mt-6 space-y-4">

                <template
                    x-for="(game, index) in topGames"
                    :key="game.id">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                        <div class="flex items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">

                                <span x-text="game.icon"></span>

                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-col gap-2 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                                    <div class="min-w-0">

                                        <p class="text-xs font-black text-violet-400">

                                            Rank #

                                            <span x-text="index + 1"></span>

                                        </p>

                                        <h3
                                            x-text="game.name"
                                            class="mt-1 wrap-break-word font-black">
                                        </h3>

                                        <p
                                            x-text="game.category"
                                            class="mt-1 text-xs text-gray-500">
                                        </p>

                                    </div>

                                    <div class="min-[440px]:text-right">

                                        <p
                                            x-text="formatRupiah(game.revenue)"
                                            class="wrap-break-word text-sm font-black text-green-400">
                                        </p>

                                        <p class="mt-1 text-xs text-gray-400">

                                            <span x-text="formatNumber(game.orders)"></span>

                                            orders

                                        </p>

                                    </div>

                                </div>

                                <div class="mt-4">

                                    <div class="mb-2 flex items-center justify-between gap-3">

                                        <p class="text-[10px] text-gray-500">
                                            Sales Performance
                                        </p>

                                        <p class="text-[10px] font-black text-green-400">

                                            ↑

                                            <span x-text="`${game.growth}%`"></span>

                                        </p>

                                    </div>

                                    <div class="h-2 overflow-hidden rounded-full bg-white/10">

                                        <div
                                            :style="`width: ${game.percentage}%`"
                                            class="h-full rounded-full bg-violet-500">
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </article>

                </template>

            </div>

        </article>

        {{-- Top Products --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Product Performance
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Top Selling Products
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Produk dengan transaksi paling banyak pada periode aktif.
                </p>

            </div>

            <div class="mt-6 space-y-4">

                <template
                    x-for="(product, index) in topProducts"
                    :key="product.id">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                        <div class="flex items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">

                                <span x-text="product.icon"></span>

                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-col gap-2 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                                    <div class="min-w-0">

                                        <p class="text-xs font-black text-cyan-400">

                                            Rank #

                                            <span x-text="index + 1"></span>

                                        </p>

                                        <h3
                                            x-text="product.name"
                                            class="mt-1 wrap-break-word font-black">
                                        </h3>

                                        <p
                                            x-text="product.game"
                                            class="mt-1 text-xs text-gray-500">
                                        </p>

                                        <p
                                            x-text="product.sku"
                                            class="mt-2 text-[10px] font-bold text-violet-400">
                                        </p>

                                    </div>

                                    <div class="min-[440px]:text-right">

                                        <p
                                            x-text="formatRupiah(product.revenue)"
                                            class="wrap-break-word text-sm font-black text-green-400">
                                        </p>

                                        <p class="mt-1 text-xs text-gray-400">

                                            <span x-text="formatNumber(product.orders)"></span>

                                            orders

                                        </p>

                                    </div>

                                </div>

                                <div class="mt-4 flex flex-wrap gap-2">

                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold">

                                        Price:

                                        <span
                                            x-text="formatRupiah(product.price)"
                                            class="text-violet-300">
                                        </span>

                                    </span>

                                    <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-bold text-green-400">

                                        ↑

                                        <span x-text="`${product.growth}% growth`"></span>

                                    </span>

                                </div>

                            </div>

                        </div>

                    </article>

                </template>

            </div>

        </article>

    </div>

    {{-- =========================================================
        PAYMENT PERFORMANCE
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Payment Analytics
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Payment Method Performance
            </h2>

            <p class="mt-2 text-sm text-gray-400">
                Perbandingan transaksi, pendapatan, dan tingkat keberhasilan setiap metode pembayaran.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 2xl:grid-cols-5">

            <template
                x-for="method in paymentMethods"
                :key="method.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:border-yellow-500/30">

                    <div class="flex items-start justify-between gap-3">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-500/20 text-xl">

                            <span x-text="method.icon"></span>

                        </div>

                        <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-black text-green-400">

                            <span x-text="`${method.successRate}%`"></span>

                        </span>

                    </div>

                    <h3
                        x-text="method.name"
                        class="mt-4 wrap-break-word font-black">
                    </h3>

                    <div class="mt-4 space-y-3">

                        <div class="flex items-center justify-between gap-3 text-xs">

                            <span class="text-gray-500">
                                Transactions
                            </span>

                            <span
                                x-text="formatNumber(method.transactions)"
                                class="font-black text-cyan-400">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-3 text-xs">

                            <span class="text-gray-500">
                                Revenue
                            </span>

                            <span
                                x-text="formatCompactRupiah(method.revenue)"
                                class="font-black text-green-400">
                            </span>

                        </div>

                    </div>

                    <div class="mt-4">

                        <div class="h-2 overflow-hidden rounded-full bg-white/10">

                            <div
                                :style="`width: ${method.percentage}%`"
                                class="h-full rounded-full bg-yellow-500">
                            </div>

                        </div>

                    </div>

                </article>

            </template>

        </div>

    </article>

    {{-- =========================================================
        TRANSACTION REPORT
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Transaction Report
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Recent Transactions
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari dan periksa transaksi berdasarkan invoice, customer, email, game, atau produk.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="visibleTransactionCount()"
                    class="font-black text-violet-400">
                </span>

                transaksi preview.

            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_190px_auto]">

            <div>

                <label
                    for="report_transaction_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Transaksi

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="report_transaction_search"
                        name="report_transaction_search"
                        x-model="transactionSearch"
                        type="text"
                        placeholder="Invoice, customer, email, game, atau produk..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label
                    for="report_transaction_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="report_transaction_status"
                        name="report_transaction_status"
                        x-model="transactionStatus"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="pending">
                            Pending
                        </option>

                        <option value="processing">
                            Processing
                        </option>

                        <option value="success">
                            Success
                        </option>

                        <option value="failed">
                            Failed
                        </option>

                        <option value="expired">
                            Expired
                        </option>

                        <option value="refunded">
                            Refunded
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="report_customer_type"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Customer Type

                </label>

                <div class="relative mt-2">

                    <select
                        id="report_customer_type"
                        name="report_customer_type"
                        x-model="customerType"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Customer
                        </option>

                        <option value="Guest">
                            Guest
                        </option>

                        <option value="Registered User">
                            Registered User
                        </option>

                        <option value="Member">
                            Member
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetTransactionFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

        {{-- Transaction Cards --}}
        <div class="mt-6 space-y-3">

            <template
                x-for="transaction in transactions"
                :key="transaction.id">

                <article
                    x-show="matchesTransaction(transaction)"
                    x-transition.opacity.duration.200ms
                    class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                        {{-- Identity --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">
                                🧾
                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <button
                                        type="button"
                                        @click="copyInvoice(transaction.invoice)"
                                        class="wrap-break-word text-left font-black text-violet-400 transition hover:text-violet-300">

                                        <span x-text="transaction.invoice"></span>

                                        <span class="ml-1">
                                            📋
                                        </span>

                                    </button>

                                    <span
                                        x-text="transaction.statusLabel"
                                        :class="transactionStatusClass(transaction.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <p
                                    x-text="transaction.customer"
                                    class="mt-2 wrap-break-word text-sm font-bold">
                                </p>

                                <p
                                    x-text="transaction.email"
                                    class="mt-1 wrap-break-word text-xs text-gray-500">
                                </p>

                            </div>

                        </div>

                        {{-- Metadata --}}
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:min-w-162.5">

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Game
                                </p>

                                <p
                                    x-text="transaction.game"
                                    class="mt-1 truncate text-xs font-black">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Product
                                </p>

                                <p
                                    x-text="transaction.product"
                                    class="mt-1 truncate text-xs font-black">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Payment
                                </p>

                                <p
                                    x-text="transaction.payment"
                                    class="mt-1 truncate text-xs font-black">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Amount
                                </p>

                                <p
                                    x-text="formatRupiah(transaction.amount)"
                                    class="mt-1 truncate text-xs font-black text-green-400">
                                </p>

                            </article>

                        </div>

                        {{-- Action --}}
                        <div class="grid grid-cols-2 gap-2 xl:w-auto">

                            <button
                                type="button"
                                @click="openTransactionDetail(transaction)"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="downloadInvoice(transaction)"
                                class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Invoice

                            </button>

                        </div>

                    </div>

                </article>

            </template>

        </div>

        {{-- Empty Transaction --}}
        <div
            x-show="visibleTransactionCount() === 0"
            x-cloak
            class="mt-6 rounded-3xl border border-white/10 bg-white/5 p-6 text-center">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                🔍
            </div>

            <h3 class="mt-4 text-lg font-black">
                Transaksi Tidak Ditemukan
            </h3>

            <p class="mt-2 text-sm text-gray-400">
                Gunakan pencarian lain atau reset filter transaksi.
            </p>

        </div>

        {{-- Pagination --}}
        <div
            x-show="visibleTransactionCount() > 0"
            class="mt-6 flex flex-col gap-4 border-t border-white/10 pt-5 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="visibleTransactionCount()"
                    class="font-black text-white">
                </span>

                transaksi preview.

            </p>

            <div class="flex flex-wrap items-center gap-2">

                <button
                    type="button"
                    onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                    class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs text-gray-400 transition hover:bg-white/10">

                    ← Previous

                </button>

                <button
                    type="button"
                    class="rounded-xl bg-violet-600 px-3 py-2.5 text-xs font-bold">

                    1

                </button>

                <button
                    type="button"
                    onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                    class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10">

                    2

                </button>

                <button
                    type="button"
                    onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                    class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10">

                    Next →

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        EXPORT REPORT MODAL
    ========================================================== --}}
    <div
        id="exportReportModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Reports & Analytics
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Export Report
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('exportReportModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label
                        for="export_report_type"
                        class="block text-sm font-semibold text-gray-300">

                        Report Type

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="export_report_type"
                            name="export_report_type"
                            x-model="exportForm.reportType"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="all">
                                Complete Analytics Report
                            </option>

                            <option value="transactions">
                                Transaction Report
                            </option>

                            <option value="revenue">
                                Revenue Report
                            </option>

                            <option value="products">
                                Product Performance
                            </option>

                            <option value="payments">
                                Payment Performance
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Export Format
                    </label>

                    <div class="mt-3 grid grid-cols-1 gap-3 min-[420px]:grid-cols-3">

                        <button
                            type="button"
                            @click="exportForm.format = 'csv'"
                            :class="exportForm.format === 'csv'
                                ? 'border-green-500/30 bg-green-500/15 text-green-300'
                                : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                            class="rounded-2xl border px-4 py-4 text-sm font-bold transition">

                            📄 CSV

                        </button>

                        <button
                            type="button"
                            @click="exportForm.format = 'excel'"
                            :class="exportForm.format === 'excel'
                                ? 'border-cyan-500/30 bg-cyan-500/15 text-cyan-300'
                                : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                            class="rounded-2xl border px-4 py-4 text-sm font-bold transition">

                            📊 Excel

                        </button>

                        <button
                            type="button"
                            @click="exportForm.format = 'pdf'"
                            :class="exportForm.format === 'pdf'
                                ? 'border-red-500/30 bg-red-500/15 text-red-300'
                                : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                            class="rounded-2xl border px-4 py-4 text-sm font-bold transition">

                            📕 PDF

                        </button>

                    </div>

                </div>

                <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                    <p class="text-xs font-semibold text-cyan-300">
                        Export Preview
                    </p>

                    <div class="mt-4 space-y-3 text-sm">

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-gray-400">
                                Period
                            </span>

                            <span
                                x-text="periodLabel()"
                                class="text-right font-black">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-gray-400">
                                Report
                            </span>

                            <span
                                x-text="reportTypeLabel(exportForm.reportType)"
                                class="text-right font-black">
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-gray-400">
                                Format
                            </span>

                            <span
                                x-text="exportForm.format.toUpperCase()"
                                class="font-black text-cyan-300">
                            </span>

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Export file asli akan dibuat menggunakan query database dan package Laravel pada tahap backend.
                    </p>

                </article>

            </div>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('exportReportModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="exportReport()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Download Report

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        TRANSACTION DETAIL MODAL
    ========================================================== --}}
    <div
        id="reportTransactionDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Transaction Report
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Transaction
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('reportTransactionDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <template x-if="selectedTransaction">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Invoice --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                            <div class="min-w-0">

                                <p class="text-xs font-semibold text-violet-300">
                                    Invoice ID
                                </p>

                                <h3
                                    x-text="selectedTransaction.invoice"
                                    class="mt-2 wrap-break-word text-xl font-black">
                                </h3>

                                <div class="mt-3">

                                    <span
                                        x-text="selectedTransaction.statusLabel"
                                        :class="transactionStatusClass(selectedTransaction.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                            </div>

                            <button
                                type="button"
                                @click="copyInvoice(selectedTransaction.invoice)"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                📋 Copy Invoice

                            </button>

                        </div>

                    </article>

                    {{-- Customer --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Customer Information
                        </h3>

                        <div class="mt-4 grid grid-cols-1 gap-4 min-[440px]:grid-cols-2">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Customer Name
                                </p>

                                <p
                                    x-text="selectedTransaction.customer"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Customer Type
                                </p>

                                <p
                                    x-text="selectedTransaction.customerType"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div class="min-[440px]:col-span-2">

                                <p class="text-xs text-gray-500">
                                    Email
                                </p>

                                <p
                                    x-text="selectedTransaction.email"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Order Detail --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Order Information
                        </h3>

                        <div class="mt-4 grid grid-cols-1 gap-4 min-[440px]:grid-cols-2">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Game
                                </p>

                                <p
                                    x-text="selectedTransaction.game"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Product
                                </p>

                                <p
                                    x-text="selectedTransaction.product"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Payment Method
                                </p>

                                <p
                                    x-text="selectedTransaction.payment"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Total Amount
                                </p>

                                <p
                                    x-text="formatRupiah(selectedTransaction.amount)"
                                    class="mt-2 wrap-break-word text-lg font-black text-green-400">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Metadata --}}
                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            Transaction Metadata
                        </h3>

                        <div class="mt-4 grid grid-cols-1 gap-4 min-[440px]:grid-cols-2">

                            <div>

                                <p class="text-xs text-gray-400">
                                    Provider Reference
                                </p>

                                <p
                                    x-text="selectedTransaction.providerReference"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-400">
                                    Created At
                                </p>

                                <p
                                    x-text="selectedTransaction.createdAt"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-400">
                                    Updated At
                                </p>

                                <p
                                    x-text="selectedTransaction.updatedAt"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                        </div>

                    </article>

                </div>

            </template>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('reportTransactionDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="downloadInvoice(selectedTransaction)"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Download Invoice

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function reportsAnalytics(
        initialRevenueChart,
        initialTopGames,
        initialTopProducts,
        initialPaymentMethods,
        initialTransactions
    )
    {
        return {
            revenueChart: initialRevenueChart,
            topGames: initialTopGames,
            topProducts: initialTopProducts,
            paymentMethods: initialPaymentMethods,
            transactions: initialTransactions,

            period: '7-days',
            startDate: '',
            endDate: '',
            lastUpdated: 'Baru saja',

            transactionSearch: '',
            transactionStatus: 'all',
            customerType: 'all',

            selectedTransaction: null,

            statistics: [
                {
                    title: 'Total Revenue',
                    value: 'Rp 52,1 Jt',
                    icon: '💰',
                    iconClass: 'bg-green-500/20',
                    valueClass: 'text-green-400',
                    trend: 18,
                },
                {
                    title: 'Total Transactions',
                    value: '1.848',
                    icon: '🧾',
                    iconClass: 'bg-violet-500/20',
                    valueClass: 'text-violet-400',
                    trend: 14,
                },
                {
                    title: 'Successful Orders',
                    value: '1.724',
                    icon: '✅',
                    iconClass: 'bg-cyan-500/20',
                    valueClass: 'text-cyan-400',
                    trend: 12,
                },
                {
                    title: 'Average Order',
                    value: 'Rp 28.193',
                    icon: '📊',
                    iconClass: 'bg-yellow-500/20',
                    valueClass: 'text-yellow-400',
                    trend: 7,
                },
                {
                    title: 'Refunded',
                    value: '18',
                    icon: '↩️',
                    iconClass: 'bg-red-500/20',
                    valueClass: 'text-red-400',
                    trend: -4,
                },
            ],

            exportForm: {
                reportType: 'all',
                format: 'excel',
            },

            formatRupiah(value)
            {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                }).format(Number(value) || 0);
            },

            formatCompactRupiah(value)
            {
                const number = Number(value) || 0;

                if (number >= 1000000000)
                {
                    return `Rp ${(number / 1000000000)
                        .toFixed(1)
                        .replace('.0', '')} M`;
                }

                if (number >= 1000000)
                {
                    return `Rp ${(number / 1000000)
                        .toFixed(1)
                        .replace('.0', '')} Jt`;
                }

                if (number >= 1000)
                {
                    return `Rp ${(number / 1000)
                        .toFixed(1)
                        .replace('.0', '')} Rb`;
                }

                return `Rp ${number}`;
            },

            formatNumber(value)
            {
                return new Intl.NumberFormat('id-ID')
                    .format(Number(value) || 0);
            },

            totalRevenue()
            {
                return this.revenueChart.reduce(
                    (total, item) => {
                        return total + Number(item.revenue);
                    },
                    0
                );
            },

            totalTransactions()
            {
                return this.revenueChart.reduce(
                    (total, item) => {
                        return total + Number(item.transactions);
                    },
                    0
                );
            },

            maximumRevenue()
            {
                return Math.max(
                    ...this.revenueChart.map((item) => {
                        return Number(item.revenue);
                    }),
                    1
                );
            },

            maximumTransactions()
            {
                return Math.max(
                    ...this.revenueChart.map((item) => {
                        return Number(item.transactions);
                    }),
                    1
                );
            },

            revenueBarHeight(value)
            {
                return Math.max(
                    Math.round(
                        (
                            Number(value) /
                            this.maximumRevenue()
                        ) * 100
                    ),
                    8
                );
            },

            transactionBarHeight(value)
            {
                return Math.max(
                    Math.round(
                        (
                            Number(value) /
                            this.maximumTransactions()
                        ) * 100
                    ),
                    8
                );
            },

            updatePeriod()
            {
                if (this.period !== 'custom')
                {
                    this.startDate = '';
                    this.endDate = '';
                }
            },

            applyFilter()
            {
                if (
                    this.period === 'custom' &&
                    (
                        this.startDate === '' ||
                        this.endDate === ''
                    )
                )
                {
                    showToast(
                        'warning',
                        'Pilih start date dan end date untuk custom range.'
                    );

                    return;
                }

                if (
                    this.period === 'custom' &&
                    this.startDate > this.endDate
                )
                {
                    showToast(
                        'warning',
                        'Start date tidak boleh melebihi end date.'
                    );

                    return;
                }

                this.lastUpdated = 'Baru saja';

                showToast(
                    'success',
                    `Filter laporan ${this.periodLabel()} berhasil diterapkan sebagai preview UI.`
                );
            },

            periodLabel()
            {
                const labels = {
                    today: 'Today',
                    '7-days': 'Last 7 Days',
                    '30-days': 'Last 30 Days',
                    'this-month': 'This Month',
                    custom:
                        this.startDate && this.endDate
                            ? `${this.startDate} — ${this.endDate}`
                            : 'Custom Range',
                };

                return labels[this.period] ?? this.period;
            },

            refreshAnalytics()
            {
                this.lastUpdated = 'Baru saja';

                showToast(
                    'success',
                    'Analytics berhasil diperbarui sebagai preview UI.'
                );
            },

            transactionStatusClass(status)
            {
                const classes = {
                    pending:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                    processing:
                        'border-blue-500/20 bg-blue-500/10 text-blue-400',
                    success:
                        'border-green-500/20 bg-green-500/10 text-green-400',
                    failed:
                        'border-red-500/20 bg-red-500/10 text-red-400',
                    expired:
                        'border-gray-500/20 bg-gray-500/10 text-gray-400',
                    refunded:
                        'border-fuchsia-500/20 bg-fuchsia-500/10 text-fuchsia-400',
                };

                return classes[status] ?? classes.pending;
            },

            matchesTransaction(transaction)
            {
                const keyword =
                    this.transactionSearch
                        .trim()
                        .toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    transaction.invoice
                        .toLowerCase()
                        .includes(keyword) ||
                    transaction.customer
                        .toLowerCase()
                        .includes(keyword) ||
                    transaction.email
                        .toLowerCase()
                        .includes(keyword) ||
                    transaction.game
                        .toLowerCase()
                        .includes(keyword) ||
                    transaction.product
                        .toLowerCase()
                        .includes(keyword);

                const matchesStatus =
                    this.transactionStatus === 'all' ||
                    transaction.status ===
                        this.transactionStatus;

                const matchesCustomerType =
                    this.customerType === 'all' ||
                    transaction.customerType ===
                        this.customerType;

                return (
                    matchesSearch &&
                    matchesStatus &&
                    matchesCustomerType
                );
            },

            visibleTransactionCount()
            {
                return this.transactions.filter(
                    (transaction) => {
                        return this.matchesTransaction(
                            transaction
                        );
                    }
                ).length;
            },

            resetTransactionFilter()
            {
                this.transactionSearch = '';
                this.transactionStatus = 'all';
                this.customerType = 'all';

                showToast(
                    'info',
                    'Filter transaksi berhasil direset.'
                );
            },

            openTransactionDetail(transaction)
            {
                this.selectedTransaction = transaction;

                openModal(
                    'reportTransactionDetailModal'
                );
            },

            copyInvoice(invoice)
            {
                if (!navigator.clipboard)
                {
                    showToast(
                        'warning',
                        `Salin invoice secara manual: ${invoice}`
                    );

                    return;
                }

                navigator.clipboard
                    .writeText(invoice)
                    .then(() => {
                        showToast(
                            'success',
                            `Invoice ${invoice} berhasil disalin.`
                        );
                    })
                    .catch(() => {
                        showToast(
                            'warning',
                            `Salin invoice secara manual: ${invoice}`
                        );
                    });
            },

            downloadInvoice(transaction)
            {
                if (!transaction)
                {
                    return;
                }

                showToast(
                    'success',
                    `Invoice ${transaction.invoice} akan didownload setelah backend PDF terhubung.`
                );
            },

            openExportModal()
            {
                this.exportForm = {
                    reportType: 'all',
                    format: 'excel',
                };

                openModal('exportReportModal');
            },

            reportTypeLabel(type)
            {
                const labels = {
                    all:
                        'Complete Analytics Report',
                    transactions:
                        'Transaction Report',
                    revenue:
                        'Revenue Report',
                    products:
                        'Product Performance',
                    payments:
                        'Payment Performance',
                };

                return labels[type] ?? type;
            },

            exportReport()
            {
                closeModal('exportReportModal');

                showToast(
                    'success',
                    `${this.reportTypeLabel(
                        this.exportForm.reportType
                    )} format ${this.exportForm.format.toUpperCase()} akan didownload setelah backend report terhubung.`
                );
            },
        };
    }
</script>

@endsection
