@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE REPORT DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data masih berupa dummy.
    |
    | Pada tahap backend:
    |
    | - Statistik dihitung melalui ReportService
    | - Filter periode menggunakan query database
    | - Export PDF menggunakan DomPDF
    | - Export Excel menggunakan Laravel Excel
    | - Grafik dapat menggunakan Chart.js
    |
    */

    $revenueChart = [
        [
            'label' => '22 Mei',
            'revenue' => 8200000,
            'profit' => 1240000,
            'percentage' => 54,
        ],
        [
            'label' => '23 Mei',
            'revenue' => 10400000,
            'profit' => 1680000,
            'percentage' => 68,
        ],
        [
            'label' => '24 Mei',
            'revenue' => 9200000,
            'profit' => 1420000,
            'percentage' => 61,
        ],
        [
            'label' => '25 Mei',
            'revenue' => 12800000,
            'profit' => 2120000,
            'percentage' => 84,
        ],
        [
            'label' => '26 Mei',
            'revenue' => 14600000,
            'profit' => 2380000,
            'percentage' => 96,
        ],
        [
            'label' => '27 Mei',
            'revenue' => 17200000,
            'profit' => 2960000,
            'percentage' => 100,
        ],
        [
            'label' => '28 Mei',
            'revenue' => 13220000,
            'profit' => 2240000,
            'percentage' => 87,
        ],
    ];

    $transactionChart = [
        [
            'label' => '22 Mei',
            'count' => 824,
            'percentage' => 58,
        ],
        [
            'label' => '23 Mei',
            'count' => 968,
            'percentage' => 68,
        ],
        [
            'label' => '24 Mei',
            'count' => 886,
            'percentage' => 62,
        ],
        [
            'label' => '25 Mei',
            'count' => 1124,
            'percentage' => 79,
        ],
        [
            'label' => '26 Mei',
            'count' => 1286,
            'percentage' => 90,
        ],
        [
            'label' => '27 Mei',
            'count' => 1424,
            'percentage' => 100,
        ],
        [
            'label' => '28 Mei',
            'count' => 1284,
            'percentage' => 90,
        ],
    ];

    $transactionStatuses = [
        [
            'id' => 'success',
            'label' => 'Success',
            'count' => 17340,
            'percentage' => 93.02,
            'icon' => '✅',
            'iconClass' => 'bg-green-500/20 text-green-300',
            'barClass' => 'bg-green-500',
            'textClass' => 'text-green-400',
        ],
        [
            'id' => 'processing',
            'label' => 'Processing',
            'count' => 62,
            'percentage' => 0.33,
            'icon' => '⚙️',
            'iconClass' => 'bg-cyan-500/20 text-cyan-300',
            'barClass' => 'bg-cyan-500',
            'textClass' => 'text-cyan-400',
        ],
        [
            'id' => 'pending',
            'label' => 'Waiting Payment',
            'count' => 1104,
            'percentage' => 5.92,
            'icon' => '⏳',
            'iconClass' => 'bg-yellow-500/20 text-yellow-300',
            'barClass' => 'bg-yellow-500',
            'textClass' => 'text-yellow-400',
        ],
        [
            'id' => 'failed',
            'label' => 'Failed',
            'count' => 128,
            'percentage' => 0.69,
            'icon' => '❌',
            'iconClass' => 'bg-red-500/20 text-red-300',
            'barClass' => 'bg-red-500',
            'textClass' => 'text-red-400',
        ],
        [
            'id' => 'refunded',
            'label' => 'Refunded',
            'count' => 8,
            'percentage' => 0.04,
            'icon' => '↩️',
            'iconClass' => 'bg-blue-500/20 text-blue-300',
            'barClass' => 'bg-blue-500',
            'textClass' => 'text-blue-400',
        ],
    ];

    $paymentMethods = [
        [
            'id' => 1,
            'name' => 'QRIS',
            'provider' => 'Midtrans',
            'icon' => '📱',
            'transactionCount' => 8420,
            'revenue' => 146850000,
            'successRate' => 98.4,
            'percentage' => 45,
            'barClass' => 'bg-violet-500',
        ],
        [
            'id' => 2,
            'name' => 'GoPay',
            'provider' => 'Midtrans',
            'icon' => '🟢',
            'transactionCount' => 3684,
            'revenue' => 82640000,
            'successRate' => 97.8,
            'percentage' => 24,
            'barClass' => 'bg-cyan-500',
        ],
        [
            'id' => 3,
            'name' => 'BCA Virtual Account',
            'provider' => 'Midtrans',
            'icon' => '🏦',
            'transactionCount' => 2814,
            'revenue' => 78450000,
            'successRate' => 96.9,
            'percentage' => 18,
            'barClass' => 'bg-blue-500',
        ],
        [
            'id' => 4,
            'name' => 'OVO',
            'provider' => 'Midtrans',
            'icon' => '🟣',
            'transactionCount' => 1988,
            'revenue' => 42680000,
            'successRate' => 97.2,
            'percentage' => 10,
            'barClass' => 'bg-yellow-500',
        ],
        [
            'id' => 5,
            'name' => 'ShopeePay',
            'provider' => 'Midtrans',
            'icon' => '🟠',
            'transactionCount' => 1736,
            'revenue' => 35900000,
            'successRate' => 96.4,
            'percentage' => 8,
            'barClass' => 'bg-red-500',
        ],
    ];

    $gamePerformance = [
        [
            'id' => 1,
            'rank' => 1,
            'name' => 'Mobile Legends',
            'category' => 'MOBA',
            'iconUrl' => 'https://placehold.co/160x160/312e81/ffffff?text=ML',
            'transactionCount' => 7240,
            'revenue' => 148720000,
            'profit' => 18640000,
            'growth' => 18.4,
            'percentage' => 100,
        ],
        [
            'id' => 2,
            'rank' => 2,
            'name' => 'Free Fire',
            'category' => 'Battle Royale',
            'iconUrl' => 'https://placehold.co/160x160/7c2d12/ffffff?text=FF',
            'transactionCount' => 4860,
            'revenue' => 88420000,
            'profit' => 12880000,
            'growth' => 12.8,
            'percentage' => 75,
        ],
        [
            'id' => 3,
            'rank' => 3,
            'name' => 'PUBG Mobile',
            'category' => 'Battle Royale',
            'iconUrl' => 'https://placehold.co/160x160/92400e/ffffff?text=PUBG',
            'transactionCount' => 2640,
            'revenue' => 68560000,
            'profit' => 8620000,
            'growth' => 8.6,
            'percentage' => 58,
        ],
        [
            'id' => 4,
            'rank' => 4,
            'name' => 'Valorant',
            'category' => 'FPS',
            'iconUrl' => 'https://placehold.co/160x160/991b1b/ffffff?text=VAL',
            'transactionCount' => 1840,
            'revenue' => 46280000,
            'profit' => 6840000,
            'growth' => 6.2,
            'percentage' => 42,
        ],
        [
            'id' => 5,
            'rank' => 5,
            'name' => 'Genshin Impact',
            'category' => 'RPG',
            'iconUrl' => 'https://placehold.co/160x160/0e7490/ffffff?text=GI',
            'transactionCount' => 1320,
            'revenue' => 34540000,
            'profit' => 4960000,
            'growth' => 4.8,
            'percentage' => 34,
        ],
    ];

    $topProducts = [
        [
            'id' => 1,
            'rank' => 1,
            'game' => 'Mobile Legends',
            'name' => '86 Diamonds',
            'sku' => 'ML86',
            'transactionCount' => 2860,
            'revenue' => 67210000,
            'profit' => 6292000,
            'margin' => 10.33,
        ],
        [
            'id' => 2,
            'rank' => 2,
            'game' => 'Free Fire',
            'name' => '140 Diamonds',
            'sku' => 'FF140',
            'transactionCount' => 2140,
            'revenue' => 40446000,
            'profit' => 4922000,
            'margin' => 13.86,
        ],
        [
            'id' => 3,
            'rank' => 3,
            'game' => 'Mobile Legends',
            'name' => '172 Diamonds',
            'sku' => 'ML172',
            'transactionCount' => 1980,
            'revenue' => 90882000,
            'profit' => 7524000,
            'margin' => 9.03,
        ],
        [
            'id' => 4,
            'rank' => 4,
            'game' => 'Valorant',
            'name' => '475 VP',
            'sku' => 'VAL475',
            'transactionCount' => 1420,
            'revenue' => 68870000,
            'profit' => 5538000,
            'margin' => 8.74,
        ],
        [
            'id' => 5,
            'rank' => 5,
            'game' => 'Genshin Impact',
            'name' => 'Blessing of the Welkin Moon',
            'sku' => 'GI-WELKIN',
            'transactionCount' => 1160,
            'revenue' => 89204000,
            'profit' => 5916000,
            'margin' => 7.10,
        ],
    ];

    $promoPerformance = [
        [
            'id' => 1,
            'title' => 'Diskon 20% Mobile Legends',
            'voucherCode' => 'MLHEMAT20',
            'type' => 'Percentage Discount',
            'redemptions' => 284,
            'transactionValue' => 28650000,
            'discountCost' => 5120000,
            'conversionRate' => 18.6,
            'status' => 'active',
            'statusLabel' => 'Active',
        ],
        [
            'id' => 2,
            'title' => 'Cashback Free Fire',
            'voucherCode' => 'FFCASHBACK',
            'type' => 'Cashback',
            'redemptions' => 146,
            'transactionValue' => 16840000,
            'discountCost' => 1460000,
            'conversionRate' => 12.4,
            'status' => 'active',
            'statusLabel' => 'Active',
        ],
        [
            'id' => 3,
            'title' => 'Bonus Membership',
            'voucherCode' => 'UPGRADEMEMBER',
            'type' => 'Fixed Discount',
            'redemptions' => 88,
            'transactionValue' => 14250000,
            'discountCost' => 1320000,
            'conversionRate' => 8.8,
            'status' => 'active',
            'statusLabel' => 'Active',
        ],
        [
            'id' => 4,
            'title' => 'Promo Midnight',
            'voucherCode' => 'MIDNIGHT12',
            'type' => 'Percentage Discount',
            'redemptions' => 150,
            'transactionValue' => 12450000,
            'discountCost' => 1494000,
            'conversionRate' => 10.2,
            'status' => 'expired',
            'statusLabel' => 'Expired',
        ],
    ];

    $customerSegments = [
        [
            'id' => 'guest',
            'label' => 'Guest Checkout',
            'icon' => '🛒',
            'count' => 8642,
            'transactionCount' => 9824,
            'revenue' => 164820000,
            'percentage' => 42,
            'iconClass' => 'bg-gray-500/20 text-gray-300',
            'barClass' => 'bg-gray-500',
        ],
        [
            'id' => 'user',
            'label' => 'Registered Users',
            'icon' => '👤',
            'count' => 3038,
            'transactionCount' => 5240,
            'revenue' => 118460000,
            'percentage' => 31,
            'iconClass' => 'bg-cyan-500/20 text-cyan-300',
            'barClass' => 'bg-cyan-500',
        ],
        [
            'id' => 'member',
            'label' => 'Active Members',
            'icon' => '⭐',
            'count' => 1248,
            'transactionCount' => 3578,
            'revenue' => 103240000,
            'percentage' => 27,
            'iconClass' => 'bg-yellow-500/20 text-yellow-300',
            'barClass' => 'bg-yellow-500',
        ],
    ];
@endphp

<section
    x-data="superadminReportManager(
        @js($revenueChart),
        @js($transactionChart),
        @js($transactionStatuses),
        @js($paymentMethods),
        @js($gamePerformance),
        @js($topProducts),
        @js($promoPerformance),
        @js($customerSegments)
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
                Analisis performa omzet, profit, transaksi, metode pembayaran, pelanggan, produk, game, dan promo.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="refreshReport()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Refresh Report

            </button>

            <button
                type="button"
                @click="openExportModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Report

            </button>

        </div>

    </div>

    {{-- =========================================================
        FILTER REPORT
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Report Period
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Filter Laporan
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Pilih periode laporan atau gunakan rentang tanggal custom.
                </p>

            </div>

            <span
                x-text="reportPeriodLabel()"
                class="inline-flex w-fit rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-300">
            </span>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">

            {{-- Period --}}
            <div>

                <label
                    for="report_period"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Periode

                </label>

                <div class="relative mt-2">

                    <select
                        id="report_period"
                        name="report_period"
                        x-model="filters.period"
                        @change="changePeriod()"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="today">
                            Hari Ini
                        </option>

                        <option value="7-days">
                            7 Hari Terakhir
                        </option>

                        <option value="30-days">
                            30 Hari Terakhir
                        </option>

                        <option value="this-month">
                            Bulan Ini
                        </option>

                        <option value="this-year">
                            Tahun Ini
                        </option>

                        <option value="custom">
                            Custom Date Range
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Start Date --}}
            <div>

                <label
                    for="report_date_from"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Date From

                </label>

                <input
                    id="report_date_from"
                    name="report_date_from"
                    x-model="filters.dateFrom"
                    :disabled="filters.period !== 'custom'"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 disabled:cursor-not-allowed disabled:opacity-40">

            </div>

            {{-- End Date --}}
            <div>

                <label
                    for="report_date_to"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Date To

                </label>

                <input
                    id="report_date_to"
                    name="report_date_to"
                    x-model="filters.dateTo"
                    :disabled="filters.period !== 'custom'"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 disabled:cursor-not-allowed disabled:opacity-40">

            </div>

            {{-- Compare --}}
            <div>

                <label
                    for="compare_period"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Comparison

                </label>

                <div class="relative mt-2">

                    <select
                        id="compare_period"
                        name="compare_period"
                        x-model="filters.comparison"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="previous-period">
                            Periode Sebelumnya
                        </option>

                        <option value="previous-month">
                            Bulan Sebelumnya
                        </option>

                        <option value="previous-year">
                            Tahun Sebelumnya
                        </option>

                        <option value="none">
                            Tanpa Perbandingan
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Apply --}}
            <div class="flex items-end">

                <button
                    type="button"
                    @click="applyReportFilter()"
                    class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    🔍 Terapkan Filter

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        HERO REPORT OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Analytics Report Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Pantau Pertumbuhan

                    <span class="gradient-text block">
                        Bisnis Top Up
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Gunakan laporan untuk menentukan strategi produk, harga, promo, metode pembayaran, dan segmentasi pelanggan.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[430px]">

                @foreach([
                    [
                        'title' => 'Revenue',
                        'value' => 'Rp 386,5 Jt',
                        'icon' => '💰',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Net Profit',
                        'value' => 'Rp 56,8 Jt',
                        'icon' => '📈',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Transactions',
                        'value' => '18.642',
                        'icon' => '🧾',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Success Rate',
                        'value' => '93,02%',
                        'icon' => '✅',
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

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $overview['class'] }}">
                            {{ $overview['value'] }}
                        </h3>

                    </article>

                @endforeach

            </div>

        </div>

    </article>

    {{-- =========================================================
        MAIN STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'title' => 'Total Revenue',
                'value' => 'Rp 386.520.000',
                'growth' => '+18,4%',
                'description' => 'dibanding periode sebelumnya',
                'icon' => '💰',
                'iconClass' => 'bg-green-500/20 text-green-300',
                'growthClass' => 'text-green-400',
            ],
            [
                'title' => 'Net Profit',
                'value' => 'Rp 56.840.000',
                'growth' => '+14,6%',
                'description' => 'setelah biaya provider dan promo',
                'icon' => '📈',
                'iconClass' => 'bg-cyan-500/20 text-cyan-300',
                'growthClass' => 'text-green-400',
            ],
            [
                'title' => 'Transactions',
                'value' => '18.642',
                'growth' => '+12,8%',
                'description' => 'jumlah transaksi seluruh pelanggan',
                'icon' => '🧾',
                'iconClass' => 'bg-violet-500/20 text-violet-300',
                'growthClass' => 'text-green-400',
            ],
            [
                'title' => 'Customers',
                'value' => '12.928',
                'growth' => '+328',
                'description' => 'guest, user, dan member',
                'icon' => '👥',
                'iconClass' => 'bg-yellow-500/20 text-yellow-300',
                'growthClass' => 'text-yellow-400',
            ],
        ] as $statistic)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl text-xl {{ $statistic['iconClass'] }}">
                        {{ $statistic['icon'] }}
                    </div>

                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-black {{ $statistic['growthClass'] }}">
                        {{ $statistic['growth'] }}
                    </span>

                </div>

                <p class="mt-5 text-xs text-gray-400 sm:text-sm">
                    {{ $statistic['title'] }}
                </p>

                <h2 class="mt-2 wrap-break-word text-xl font-black sm:text-2xl">
                    {{ $statistic['value'] }}
                </h2>

                <p class="mt-3 text-xs leading-relaxed text-gray-500">
                    {{ $statistic['description'] }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FINANCIAL SUMMARY
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.5fr)_minmax(300px,0.8fr)]">

        {{-- Revenue Chart --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <div class="flex flex-col gap-4 min-[520px]:flex-row min-[520px]:items-end min-[520px]:justify-between">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Financial Performance
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Revenue & Profit Overview
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Grafik omzet tujuh hari terakhir.
                    </p>

                </div>

                <div>

                    <p class="text-xs text-gray-500">
                        Revenue 7 Days
                    </p>

                    <h3 class="mt-1 text-xl font-black text-green-400">
                        Rp 86.420.000
                    </h3>

                </div>

            </div>

            <div class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-slate-950/50 p-4 sm:p-5">

                <div class="flex h-72 items-end gap-2 sm:gap-4">

                    <template
                        x-for="item in revenueChart"
                        :key="item.label">

                        <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-3">

                            <div class="group relative flex w-full items-end justify-center">

                                <div
                                    :style="`height: ${item.percentage}%`"
                                    class="min-h-8 w-full max-w-12 rounded-t-xl bg-linear-to-t from-violet-700 to-cyan-400 transition hover:opacity-80">
                                </div>

                                <div class="pointer-events-none absolute -top-20 z-10 hidden whitespace-nowrap rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-[10px] font-bold shadow-2xl group-hover:block">

                                    <p class="text-green-300">
                                        Revenue:

                                        <span x-text="formatCurrency(item.revenue)"></span>
                                    </p>

                                    <p class="mt-1 text-cyan-300">
                                        Profit:

                                        <span x-text="formatCurrency(item.profit)"></span>
                                    </p>

                                </div>

                            </div>

                            <p
                                x-text="item.label"
                                class="text-[9px] font-bold text-gray-500 sm:text-xs">
                            </p>

                        </div>

                    </template>

                </div>

            </div>

        </article>

        {{-- Financial Breakdown --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                Financial Summary
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Revenue Breakdown
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Ringkasan pendapatan dan biaya bisnis.
            </p>

            <div class="mt-6 space-y-3">

                @foreach([
                    [
                        'label' => 'Gross Revenue',
                        'value' => 'Rp 386.520.000',
                        'class' => 'text-green-400',
                    ],
                    [
                        'label' => 'Provider Cost',
                        'value' => '- Rp 309.480.000',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'label' => 'Promotion Cost',
                        'value' => '- Rp 12.840.000',
                        'class' => 'text-red-400',
                    ],
                    [
                        'label' => 'Payment Fee',
                        'value' => '- Rp 7.360.000',
                        'class' => 'text-red-400',
                    ],
                    [
                        'label' => 'Net Profit',
                        'value' => 'Rp 56.840.000',
                        'class' => 'text-cyan-400',
                    ],
                ] as $item)

                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex flex-col gap-2 min-[360px]:flex-row min-[360px]:items-center min-[360px]:justify-between">

                            <p class="text-sm text-gray-400">
                                {{ $item['label'] }}
                            </p>

                            <p class="wrap-break-word text-sm font-black {{ $item['class'] }}">
                                {{ $item['value'] }}
                            </p>

                        </div>

                    </article>

                @endforeach

            </div>

            <article class="mt-5 rounded-2xl border border-violet-500/20 bg-violet-500/10 p-4">

                <p class="text-xs text-violet-300">
                    Profit Margin
                </p>

                <h3 class="mt-2 text-2xl font-black">
                    14,71%
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-gray-400">
                    Persentase profit bersih terhadap omzet.
                </p>

            </article>

        </article>

    </div>

    {{-- =========================================================
        TRANSACTION CHART & STATUS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.25fr)_minmax(320px,0.9fr)]">

        {{-- Transaction Chart --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <div class="flex flex-col gap-4 min-[520px]:flex-row min-[520px]:items-end min-[520px]:justify-between">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Transaction Activity
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Transactions Overview
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Grafik jumlah transaksi tujuh hari terakhir.
                    </p>

                </div>

                <div>

                    <p class="text-xs text-gray-500">
                        Transactions 7 Days
                    </p>

                    <h3 class="mt-1 text-xl font-black text-violet-300">
                        7.796
                    </h3>

                </div>

            </div>

            <div class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-slate-950/50 p-4 sm:p-5">

                <div class="flex h-64 items-end gap-2 sm:gap-4">

                    <template
                        x-for="item in transactionChart"
                        :key="item.label">

                        <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-3">

                            <div class="group relative flex w-full items-end justify-center">

                                <div
                                    :style="`height: ${item.percentage}%`"
                                    class="min-h-8 w-full max-w-12 rounded-t-xl bg-linear-to-t from-cyan-700 to-violet-400 transition hover:opacity-80">
                                </div>

                                <div class="pointer-events-none absolute -top-12 z-10 hidden whitespace-nowrap rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-[10px] font-bold shadow-2xl group-hover:block">

                                    <span x-text="formatNumber(item.count)"></span>

                                    transaksi

                                </div>

                            </div>

                            <p
                                x-text="item.label"
                                class="text-[9px] font-bold text-gray-500 sm:text-xs">
                            </p>

                        </div>

                    </template>

                </div>

            </div>

        </article>

        {{-- Transaction Status --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                Transaction Distribution
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Status Summary
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Distribusi status seluruh transaksi.
            </p>

            <div class="mt-6 space-y-3">

                <template
                    x-for="status in transactionStatuses"
                    :key="status.id">

                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center justify-between gap-4">

                            <div class="flex min-w-0 items-center gap-3">

                                <div
                                    :class="status.iconClass"
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl">

                                    <span x-text="status.icon"></span>

                                </div>

                                <div class="min-w-0">

                                    <p
                                        x-text="status.label"
                                        class="truncate text-sm font-black">
                                    </p>

                                    <p
                                        x-text="`${status.percentage.toFixed(2)}%`"
                                        class="mt-1 text-xs text-gray-500">
                                    </p>

                                </div>

                            </div>

                            <p
                                x-text="formatNumber(status.count)"
                                :class="status.textClass"
                                class="text-sm font-black">
                            </p>

                        </div>

                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/10">

                            <div
                                :style="`width: ${Math.max(status.percentage, 1)}%`"
                                :class="status.barClass"
                                class="h-full rounded-full">
                            </div>

                        </div>

                    </article>

                </template>

            </div>

        </article>

    </div>

    {{-- =========================================================
        PAYMENT METHODS
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Payment Analytics
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Payment Method Performance
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Perbandingan metode pembayaran berdasarkan transaksi, omzet, dan success rate.
            </p>

        </div>

        {{-- Desktop Table --}}
        <div class="responsive-scroll mt-6 hidden overflow-x-auto xl:block">

            <table class="w-full min-w-[1080px]">

                <thead>

                    <tr class="border-b border-white/10 text-left text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-4 py-4 font-semibold">
                            Payment Method
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Provider
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Transactions
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Revenue
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Success Rate
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Distribution
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <template
                        x-for="payment in paymentMethods"
                        :key="payment.id">

                        <tr class="border-b border-white/5 text-sm transition hover:bg-white/5">

                            <td class="px-4 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-xl">
                                        <span x-text="payment.icon"></span>
                                    </div>

                                    <p
                                        x-text="payment.name"
                                        class="font-black">
                                    </p>

                                </div>

                            </td>

                            <td
                                x-text="payment.provider"
                                class="px-4 py-4 text-gray-300">
                            </td>

                            <td
                                x-text="formatNumber(payment.transactionCount)"
                                class="px-4 py-4 font-black text-cyan-400">
                            </td>

                            <td
                                x-text="formatCurrency(payment.revenue)"
                                class="px-4 py-4 font-black text-green-400">
                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="`${payment.successRate.toFixed(1)}%`"
                                    class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-black text-green-300">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <div class="h-2 w-36 overflow-hidden rounded-full bg-white/10">

                                    <div
                                        :style="`width: ${payment.percentage}%`"
                                        :class="payment.barClass"
                                        class="h-full rounded-full">
                                    </div>

                                </div>

                                <p
                                    x-text="`${payment.percentage}%`"
                                    class="mt-2 text-xs text-gray-500">
                                </p>

                            </td>

                        </tr>

                    </template>

                </tbody>

            </table>

        </div>

        {{-- Mobile Cards --}}
        <div class="mt-6 space-y-3 xl:hidden">

            <template
                x-for="payment in paymentMethods"
                :key="payment.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-xl">
                                <span x-text="payment.icon"></span>
                            </div>

                            <div class="min-w-0">

                                <h3
                                    x-text="payment.name"
                                    class="truncate font-black">
                                </h3>

                                <p
                                    x-text="payment.provider"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </div>

                        </div>

                        <span
                            x-text="`${payment.successRate.toFixed(1)}%`"
                            class="shrink-0 rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-black text-green-300">
                        </span>

                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Transactions
                            </p>

                            <p
                                x-text="formatNumber(payment.transactionCount)"
                                class="mt-1 text-xs font-black text-cyan-400">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Revenue
                            </p>

                            <p
                                x-text="formatCurrency(payment.revenue)"
                                class="mt-1 truncate text-xs font-black text-green-400">
                            </p>

                        </article>

                    </div>

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">

                        <div
                            :style="`width: ${payment.percentage}%`"
                            :class="payment.barClass"
                            class="h-full rounded-full">
                        </div>

                    </div>

                    <p
                        x-text="`${payment.percentage}% payment distribution`"
                        class="mt-2 text-xs text-gray-500">
                    </p>

                </article>

            </template>

        </div>

    </article>

    {{-- =========================================================
        GAME PERFORMANCE & TOP PRODUCTS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        {{-- Game Performance --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                Game Analytics
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Top Games
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Game dengan performa omzet tertinggi.
            </p>

            <div class="mt-6 space-y-3">

                <template
                    x-for="game in gamePerformance"
                    :key="game.id">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-start gap-3">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-xs font-black text-violet-300">

                                <span x-text="`#${game.rank}`"></span>

                            </div>

                            <img
                                :src="game.iconUrl"
                                :alt="game.name"
                                class="h-11 w-11 shrink-0 rounded-xl object-cover">

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-col gap-2 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                                    <div class="min-w-0">

                                        <h3
                                            x-text="game.name"
                                            class="truncate font-black">
                                        </h3>

                                        <p
                                            x-text="game.category"
                                            class="mt-1 text-xs text-gray-500">
                                        </p>

                                    </div>

                                    <span
                                        x-text="`+${game.growth.toFixed(1)}%`"
                                        class="w-fit rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-black text-green-300">
                                    </span>

                                </div>

                                <div class="mt-4 grid grid-cols-2 gap-3">

                                    <div>

                                        <p class="text-[10px] text-gray-500">
                                            Revenue
                                        </p>

                                        <p
                                            x-text="formatCurrency(game.revenue)"
                                            class="mt-1 truncate text-xs font-black text-green-400">
                                        </p>

                                    </div>

                                    <div>

                                        <p class="text-[10px] text-gray-500">
                                            Transactions
                                        </p>

                                        <p
                                            x-text="formatNumber(game.transactionCount)"
                                            class="mt-1 text-xs font-black text-cyan-400">
                                        </p>

                                    </div>

                                </div>

                                <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">

                                    <div
                                        :style="`width: ${game.percentage}%`"
                                        class="h-full rounded-full bg-violet-500">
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

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Product Analytics
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Top Products
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Produk dengan transaksi terbanyak.
            </p>

            <div class="mt-6 space-y-3">

                <template
                    x-for="product in topProducts"
                    :key="product.id">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-start gap-3">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-cyan-500/20 text-xs font-black text-cyan-300">

                                <span x-text="`#${product.rank}`"></span>

                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-col gap-2 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                                    <div class="min-w-0">

                                        <h3
                                            x-text="product.name"
                                            class="wrap-break-word font-black">
                                        </h3>

                                        <p class="mt-1 text-xs text-gray-500">

                                            <span x-text="product.game"></span>

                                            •

                                            <span x-text="product.sku"></span>

                                        </p>

                                    </div>

                                    <span
                                        x-text="`${product.margin.toFixed(2)}% margin`"
                                        class="w-fit rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-black text-green-300">
                                    </span>

                                </div>

                                <div class="mt-4 grid grid-cols-2 gap-3 min-[520px]:grid-cols-3">

                                    <div>

                                        <p class="text-[10px] text-gray-500">
                                            Transactions
                                        </p>

                                        <p
                                            x-text="formatNumber(product.transactionCount)"
                                            class="mt-1 text-xs font-black text-cyan-400">
                                        </p>

                                    </div>

                                    <div>

                                        <p class="text-[10px] text-gray-500">
                                            Revenue
                                        </p>

                                        <p
                                            x-text="formatCurrency(product.revenue)"
                                            class="mt-1 truncate text-xs font-black text-green-400">
                                        </p>

                                    </div>

                                    <div class="col-span-2 min-[520px]:col-span-1">

                                        <p class="text-[10px] text-gray-500">
                                            Profit
                                        </p>

                                        <p
                                            x-text="formatCurrency(product.profit)"
                                            class="mt-1 truncate text-xs font-black text-violet-300">
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </article>

                </template>

            </div>

        </article>

    </div>

    {{-- =========================================================
        CUSTOMER SEGMENTS & PROMO PERFORMANCE
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(300px,0.85fr)_minmax(0,1.3fr)]">

        {{-- Customer Segments --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Customer Analytics
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Customer Segments
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Ringkasan performa setiap tipe pelanggan.
            </p>

            <div class="mt-6 space-y-3">

                <template
                    x-for="segment in customerSegments"
                    :key="segment.id">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-start gap-3">

                            <div
                                :class="segment.iconClass"
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xl">

                                <span x-text="segment.icon"></span>

                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex items-center justify-between gap-3">

                                    <h3
                                        x-text="segment.label"
                                        class="truncate text-sm font-black">
                                    </h3>

                                    <span
                                        x-text="`${segment.percentage}%`"
                                        class="text-xs font-black text-violet-300">
                                    </span>

                                </div>

                                <p
                                    x-text="`${formatNumber(segment.count)} pelanggan`"
                                    class="mt-2 text-xs text-gray-500">
                                </p>

                                <p
                                    x-text="formatCurrency(segment.revenue)"
                                    class="mt-2 truncate text-sm font-black text-green-400">
                                </p>

                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/10">

                                    <div
                                        :style="`width: ${segment.percentage}%`"
                                        :class="segment.barClass"
                                        class="h-full rounded-full">
                                    </div>

                                </div>

                            </div>

                        </div>

                    </article>

                </template>

            </div>

        </article>

        {{-- Promo Performance --}}
        <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Promotion Analytics
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Promotion Performance
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Evaluasi performa voucher dan campaign promo.
            </p>

            {{-- Desktop --}}
            <div class="responsive-scroll mt-6 hidden overflow-x-auto lg:block">

                <table class="w-full min-w-[880px]">

                    <thead>

                        <tr class="border-b border-white/10 text-left text-xs uppercase tracking-wider text-gray-500">

                            <th class="px-4 py-4 font-semibold">
                                Promotion
                            </th>

                            <th class="px-4 py-4 font-semibold">
                                Redemptions
                            </th>

                            <th class="px-4 py-4 font-semibold">
                                Transaction Value
                            </th>

                            <th class="px-4 py-4 font-semibold">
                                Promo Cost
                            </th>

                            <th class="px-4 py-4 font-semibold">
                                Conversion
                            </th>

                            <th class="px-4 py-4 font-semibold">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <template
                            x-for="promotion in promoPerformance"
                            :key="promotion.id">

                            <tr class="border-b border-white/5 text-sm transition hover:bg-white/5">

                                <td class="px-4 py-4">

                                    <p
                                        x-text="promotion.title"
                                        class="font-black">
                                    </p>

                                    <p
                                        x-text="promotion.voucherCode"
                                        class="mt-1 text-xs text-yellow-300">
                                    </p>

                                </td>

                                <td
                                    x-text="formatNumber(promotion.redemptions)"
                                    class="px-4 py-4 font-black text-cyan-400">
                                </td>

                                <td
                                    x-text="formatCurrency(promotion.transactionValue)"
                                    class="px-4 py-4 font-black text-green-400">
                                </td>

                                <td
                                    x-text="formatCurrency(promotion.discountCost)"
                                    class="px-4 py-4 font-black text-red-400">
                                </td>

                                <td class="px-4 py-4">

                                    <span
                                        x-text="`${promotion.conversionRate.toFixed(1)}%`"
                                        class="rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-[10px] font-black text-violet-300">
                                    </span>

                                </td>

                                <td class="px-4 py-4">

                                    <span
                                        x-text="promotion.statusLabel"
                                        :class="promotionStatusClass(promotion.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </td>

                            </tr>

                        </template>

                    </tbody>

                </table>

            </div>

            {{-- Mobile --}}
            <div class="mt-6 space-y-3 lg:hidden">

                <template
                    x-for="promotion in promoPerformance"
                    :key="promotion.id">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                        <div class="flex flex-wrap items-start justify-between gap-3">

                            <div class="min-w-0">

                                <h3
                                    x-text="promotion.title"
                                    class="wrap-break-word font-black">
                                </h3>

                                <p
                                    x-text="promotion.voucherCode"
                                    class="mt-1 text-xs font-bold text-yellow-300">
                                </p>

                            </div>

                            <span
                                x-text="promotion.statusLabel"
                                :class="promotionStatusClass(promotion.status)"
                                class="shrink-0 rounded-full border px-3 py-1 text-[10px] font-black">
                            </span>

                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3">

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Redemptions
                                </p>

                                <p
                                    x-text="formatNumber(promotion.redemptions)"
                                    class="mt-1 text-xs font-black text-cyan-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Conversion
                                </p>

                                <p
                                    x-text="`${promotion.conversionRate.toFixed(1)}%`"
                                    class="mt-1 text-xs font-black text-violet-300">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Transaction Value
                                </p>

                                <p
                                    x-text="formatCurrency(promotion.transactionValue)"
                                    class="mt-1 truncate text-xs font-black text-green-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Promo Cost
                                </p>

                                <p
                                    x-text="formatCurrency(promotion.discountCost)"
                                    class="mt-1 truncate text-xs font-black text-red-400">
                                </p>

                            </article>

                        </div>

                    </article>

                </template>

            </div>

        </article>

    </div>

    {{-- =========================================================
        EXPORT MODAL
    ========================================================== --}}
    <div
        id="exportReportModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-violet-500/20 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Report Export
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Export Reports
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Pilih format file dan jenis laporan.
                    </p>

                </div>

                <button
                    type="button"
                    onclick="closeModal('exportReportModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label
                        for="export_format"
                        class="block text-sm font-semibold text-gray-300">

                        Format File

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="export_format"
                            name="export_format"
                            x-model="exportForm.format"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="pdf">
                                PDF Document
                            </option>

                            <option value="excel">
                                Excel Spreadsheet
                            </option>

                            <option value="csv">
                                CSV File
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <div>

                    <label
                        for="export_report_type"
                        class="block text-sm font-semibold text-gray-300">

                        Jenis Laporan

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="export_report_type"
                            name="export_report_type"
                            x-model="exportForm.reportType"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="complete">
                                Complete Business Report
                            </option>

                            <option value="financial">
                                Financial Report
                            </option>

                            <option value="transactions">
                                Transaction Report
                            </option>

                            <option value="products">
                                Product Performance Report
                            </option>

                            <option value="games">
                                Game Performance Report
                            </option>

                            <option value="customers">
                                Customer Report
                            </option>

                            <option value="promotions">
                                Promotion Performance Report
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                    <p class="text-xs font-black text-cyan-300">
                        Export Preview
                    </p>

                    <div class="mt-3 space-y-2 text-xs leading-relaxed text-gray-300">

                        <p>

                            Periode:

                            <span
                                x-text="reportPeriodLabel()"
                                class="font-black text-white">
                            </span>

                        </p>

                        <p>

                            Format:

                            <span
                                x-text="exportForm.format.toUpperCase()"
                                class="font-black text-white">
                            </span>

                        </p>

                        <p>

                            Report:

                            <span
                                x-text="exportReportTypeLabel()"
                                class="font-black text-white">
                            </span>

                        </p>

                    </div>

                </article>

            </div>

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

                    📥 Export Report

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function superadminReportManager(
        initialRevenueChart,
        initialTransactionChart,
        initialTransactionStatuses,
        initialPaymentMethods,
        initialGamePerformance,
        initialTopProducts,
        initialPromoPerformance,
        initialCustomerSegments
    )
    {
        return {
            revenueChart:
                structuredClone(initialRevenueChart),

            transactionChart:
                structuredClone(initialTransactionChart),

            transactionStatuses:
                structuredClone(initialTransactionStatuses),

            paymentMethods:
                structuredClone(initialPaymentMethods),

            gamePerformance:
                structuredClone(initialGamePerformance),

            topProducts:
                structuredClone(initialTopProducts),

            promoPerformance:
                structuredClone(initialPromoPerformance),

            customerSegments:
                structuredClone(initialCustomerSegments),

            filters: {
                period:
                    '7-days',

                dateFrom:
                    '',

                dateTo:
                    '',

                comparison:
                    'previous-period',
            },

            exportForm: {
                format:
                    'pdf',

                reportType:
                    'complete',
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

            changePeriod()
            {
                if (
                    this.filters.period !==
                    'custom'
                )
                {
                    this.filters.dateFrom =
                        '';

                    this.filters.dateTo =
                        '';
                }
            },

            reportPeriodLabel()
            {
                const labels = {
                    today:
                        'Hari Ini',

                    '7-days':
                        '7 Hari Terakhir',

                    '30-days':
                        '30 Hari Terakhir',

                    'this-month':
                        'Bulan Ini',

                    'this-year':
                        'Tahun Ini',
                };

                if (
                    this.filters.period ===
                    'custom'
                )
                {
                    if (
                        this.filters.dateFrom === '' ||
                        this.filters.dateTo === ''
                    )
                    {
                        return 'Custom Date Range';
                    }

                    return (
                        `${this.filters.dateFrom} sampai ` +
                        `${this.filters.dateTo}`
                    );
                }

                return (
                    labels[
                        this.filters.period
                    ] ??
                    labels['7-days']
                );
            },

            validateCustomDate()
            {
                if (
                    this.filters.period !==
                    'custom'
                )
                {
                    return true;
                }

                if (
                    this.filters.dateFrom === '' ||
                    this.filters.dateTo === ''
                )
                {
                    showToast(
                        'warning',
                        'Date from dan date to wajib diisi untuk custom date range.'
                    );

                    return false;
                }

                if (
                    this.filters.dateTo <
                    this.filters.dateFrom
                )
                {
                    showToast(
                        'warning',
                        'Date to tidak boleh lebih awal dari date from.'
                    );

                    return false;
                }

                return true;
            },

            applyReportFilter()
            {
                if (
                    !this.validateCustomDate()
                )
                {
                    return;
                }

                showToast(
                    'success',
                    `Filter laporan ${this.reportPeriodLabel()} berhasil diterapkan sebagai preview UI.`
                );
            },

            refreshReport()
            {
                showToast(
                    'success',
                    'Data laporan berhasil diperbarui sebagai preview UI.'
                );
            },

            promotionStatusClass(status)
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

                return (
                    classes[status] ??
                    classes.inactive
                );
            },

            openExportModal()
            {
                openModal(
                    'exportReportModal'
                );
            },

            exportReportTypeLabel()
            {
                const labels = {
                    complete:
                        'Complete Business Report',

                    financial:
                        'Financial Report',

                    transactions:
                        'Transaction Report',

                    products:
                        'Product Performance Report',

                    games:
                        'Game Performance Report',

                    customers:
                        'Customer Report',

                    promotions:
                        'Promotion Performance Report',
                };

                return (
                    labels[
                        this.exportForm.reportType
                    ] ??
                    labels.complete
                );
            },

            exportReport()
            {
                if (
                    !this.validateCustomDate()
                )
                {
                    return;
                }

                closeModal(
                    'exportReportModal'
                );

                showToast(
                    'success',
                    `${this.exportReportTypeLabel()} format ${this.exportForm.format.toUpperCase()} akan dibuat setelah backend export terhubung.`
                );
            },
        };
    }
</script>

@endsection
