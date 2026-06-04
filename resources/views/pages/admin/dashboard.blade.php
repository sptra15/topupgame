@extends('layouts.admin')

@section('content')

@php
    $recentTransactions = [
        [
            'invoice' => 'INV-2026-1042',
            'customer' => 'Rizky Pratama',
            'game' => 'Mobile Legends',
            'product' => '172 Diamond',
            'payment' => 'QRIS',
            'total' => 'Rp 41.500',
            'status' => 'success',
            'time' => '2 menit lalu',
            'icon' => '⚔️',
            'iconClass' => 'bg-violet-500/20',
        ],
        [
            'invoice' => 'INV-2026-1041',
            'customer' => 'Guest Checkout',
            'game' => 'Free Fire',
            'product' => '355 Diamond',
            'payment' => 'DANA',
            'total' => 'Rp 53.000',
            'status' => 'processing',
            'time' => '5 menit lalu',
            'icon' => '🔥',
            'iconClass' => 'bg-red-500/20',
        ],
        [
            'invoice' => 'INV-2026-1040',
            'customer' => 'Dinda Maharani',
            'game' => 'PUBG Mobile',
            'product' => '325 UC',
            'payment' => 'BCA VA',
            'total' => 'Rp 79.000',
            'status' => 'pending',
            'time' => '8 menit lalu',
            'icon' => '🎯',
            'iconClass' => 'bg-yellow-500/20',
        ],
        [
            'invoice' => 'INV-2026-1039',
            'customer' => 'Arya Saputra',
            'game' => 'Valorant',
            'product' => '475 VP',
            'payment' => 'GoPay',
            'total' => 'Rp 57.000',
            'status' => 'failed',
            'time' => '12 menit lalu',
            'icon' => '⚡',
            'iconClass' => 'bg-cyan-500/20',
        ],
    ];

    $topProducts = [
        [
            'game' => 'Mobile Legends',
            'product' => '172 Diamond',
            'sold' => '482 Orders',
            'revenue' => 'Rp 22.413.000',
            'icon' => '⚔️',
            'iconClass' => 'bg-violet-500/20',
        ],
        [
            'game' => 'Free Fire',
            'product' => '355 Diamond',
            'sold' => '316 Orders',
            'revenue' => 'Rp 16.748.000',
            'icon' => '🔥',
            'iconClass' => 'bg-red-500/20',
        ],
        [
            'game' => 'PUBG Mobile',
            'product' => '325 UC',
            'sold' => '204 Orders',
            'revenue' => 'Rp 16.116.000',
            'icon' => '🎯',
            'iconClass' => 'bg-yellow-500/20',
        ],
        [
            'game' => 'Valorant',
            'product' => '475 VP',
            'sold' => '168 Orders',
            'revenue' => 'Rp 9.576.000',
            'icon' => '⚡',
            'iconClass' => 'bg-cyan-500/20',
        ],
    ];
@endphp

<section class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">

                Operational Overview

            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">

                Dashboard Admin

            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">

                Pantau transaksi, pendapatan, pelanggan, produk, dan aktivitas operasional website.

            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[430px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                onclick="showToast('info', 'Sinkronisasi produk Digiflazz akan tersedia setelah backend terhubung.')"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🔄 Sync Products

            </button>

            <a
                href="{{ route('admin.transactions.index') }}"
                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                🧾 View Transactions

            </a>

        </div>

    </div>

    {{-- =========================================================
        HERO SUMMARY
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-[26px] border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:rounded-[38px] sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">

                    ✅ System Operational

                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                    Semua Sistem Berjalan

                    <span class="gradient-text block">
                        dengan Normal
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">

                    Payment gateway, sinkronisasi provider, dan transaksi otomatis
                    siap dipantau melalui admin panel.

                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[390px]">

                @foreach([
                    [
                        'title' => 'Provider',
                        'value' => 'Online',
                        'icon' => '🔄',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Payment',
                        'value' => 'Active',
                        'icon' => '💳',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Queue',
                        'value' => '12 Jobs',
                        'icon' => '⚙️',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Errors',
                        'value' => '0 Critical',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                ] as $system)

                    <article class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                        <div class="text-xl sm:text-2xl">
                            {{ $system['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $system['title'] }}
                        </p>

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $system['class'] }}">
                            {{ $system['value'] }}
                        </h3>

                    </article>

                @endforeach

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'title' => 'Revenue Today',
                'value' => 'Rp 8,4 Jt',
                'description' => '+18% dibanding kemarin',
                'icon' => '💰',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Transactions',
                'value' => '284',
                'description' => '+32 transaksi hari ini',
                'icon' => '🧾',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active Products',
                'value' => '1.248',
                'description' => '12 produk perlu dicek',
                'icon' => '📦',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Customers',
                'value' => '3.842',
                'description' => '+46 user baru',
                'icon' => '👥',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
        ] as $stat)

            <article class="rounded-[22px] border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:rounded-3xl sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl sm:h-12 sm:w-12 {{ $stat['iconClass'] }}">

                        {{ $stat['icon'] }}

                    </div>

                    <span class="rounded-full border border-green-500/20 bg-green-500/10 px-2.5 py-1 text-[10px] font-bold text-green-400">

                        Live

                    </span>

                </div>

                <p class="mt-5 text-xs text-gray-400 sm:text-sm">

                    {{ $stat['title'] }}

                </p>

                <h3 class="mt-2 wrap-break-word text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">

                    {{ $stat['value'] }}

                </h3>

                <p class="mt-2 text-xs leading-relaxed text-gray-500">

                    {{ $stat['description'] }}

                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        QUICK ACTIONS
    ========================================================== --}}
    <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">

        <div>

            <h2 class="text-xl font-black sm:text-2xl">

                Quick Actions

            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">

                Akses fitur operasional yang paling sering digunakan.

            </p>

        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-6">

            @foreach([
                [
                    'title' => 'Transactions',
                    'description' => 'Manage orders',
                    'icon' => '🧾',
                    'href' => route('admin.transactions.index'),
                    'class' => 'bg-violet-500/20',
                ],
                [
                    'title' => 'Products',
                    'description' => 'Manage items',
                    'icon' => '📦',
                    'href' => route('admin.products.index'),
                    'class' => 'bg-cyan-500/20',
                ],
                [
                    'title' => 'Games',
                    'description' => 'Manage catalog',
                    'icon' => '🎮',
                    'href' => route('admin.games.index'),
                    'class' => 'bg-green-500/20',
                ],
                [
                    'title' => 'Customers',
                    'description' => 'User accounts',
                    'icon' => '👥',
                    'href' => route('admin.customers.index'),
                    'class' => 'bg-yellow-500/20',
                ],
                [
                    'title' => 'Promos',
                    'description' => 'Campaigns',
                    'icon' => '🎁',
                    'href' => route('admin.promos.index'),
                    'class' => 'bg-red-500/20',
                ],
                [
                    'title' => 'Reports',
                    'description' => 'Analytics',
                    'icon' => '📈',
                    'href' => route('admin.reports.index'),
                    'class' => 'bg-blue-500/20',
                ],
            ] as $action)

                <a
                    href="{{ $action['href'] }}"
                    class="min-w-0 rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/40 hover:bg-white/10 sm:rounded-3xl sm:p-5">

                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl text-lg sm:h-12 sm:w-12 sm:text-xl {{ $action['class'] }}">

                        {{ $action['icon'] }}

                    </div>

                    <h3 class="mt-4 truncate text-sm font-black sm:text-base">

                        {{ $action['title'] }}

                    </h3>

                    <p class="mt-1 truncate text-[11px] text-gray-500 sm:text-xs">

                        {{ $action['description'] }}

                    </p>

                </a>

            @endforeach

        </div>

    </article>

    {{-- =========================================================
        TRANSACTIONS AND ALERTS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">

        {{-- Recent Transactions --}}
        <article class="min-w-0 rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <h2 class="text-xl font-black sm:text-2xl">

                        Recent Transactions

                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">

                        Pantau transaksi terbaru secara cepat.

                    </p>

                </div>

                <a
                    href="{{ route('admin.transactions.index') }}"
                    class="text-sm font-bold text-violet-400 transition hover:text-violet-300">

                    View All →

                </a>

            </div>

            <div class="mt-5 space-y-3">

                @foreach($recentTransactions as $transaction)

                    <article class="rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:bg-white/10 sm:rounded-3xl">

                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                            <div class="flex min-w-0 items-start gap-3">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-xl {{ $transaction['iconClass'] }}">

                                    {{ $transaction['icon'] }}

                                </div>

                                <div class="min-w-0">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <h3 class="font-black">

                                            {{ $transaction['game'] }}

                                        </h3>

                                        @include('components.badges.status-badge',[
                                            'status' => $transaction['status']
                                        ])

                                    </div>

                                    <p class="mt-1 text-sm text-gray-400">

                                        {{ $transaction['product'] }}

                                    </p>

                                    <p class="mt-2 wrap-break-word text-xs font-bold text-violet-400">

                                        {{ $transaction['invoice'] }}

                                    </p>

                                </div>

                            </div>

                            <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-3 lg:min-w-[290px] lg:border-0 lg:pt-0">

                                <div>

                                    <p class="text-xs text-gray-500">

                                        Customer

                                    </p>

                                    <p class="mt-1 truncate text-sm font-bold">

                                        {{ $transaction['customer'] }}

                                    </p>

                                </div>

                                <div class="text-right">

                                    <p class="text-xs text-gray-500">

                                        Total

                                    </p>

                                    <p class="mt-1 text-sm font-black text-violet-400">

                                        {{ $transaction['total'] }}

                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">

                                        Payment

                                    </p>

                                    <p class="mt-1 text-sm font-bold">

                                        {{ $transaction['payment'] }}

                                    </p>

                                </div>

                                <div class="text-right">

                                    <p class="text-xs text-gray-500">

                                        Time

                                    </p>

                                    <p class="mt-1 text-sm font-bold">

                                        {{ $transaction['time'] }}

                                    </p>

                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </article>

        {{-- Operational Alerts --}}
        <aside class="space-y-4">

            <article class="rounded-[24px] border border-yellow-500/20 bg-yellow-500/10 p-5 sm:rounded-[30px]">

                <div class="flex items-start gap-3">

                    <div class="shrink-0 text-xl">
                        ⚠️
                    </div>

                    <div>

                        <h2 class="font-black text-yellow-400">

                            12 Products Need Review

                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-300">

                            Beberapa produk belum diperbarui dari provider.

                        </p>

                        <a
                            href="{{ route('admin.products.index') }}"
                            class="mt-4 inline-flex text-sm font-bold text-yellow-300 transition hover:text-yellow-200">

                            Review Products →

                        </a>

                    </div>

                </div>

            </article>

            <article class="rounded-[24px] border border-blue-500/20 bg-blue-500/10 p-5 sm:rounded-[30px]">

                <div class="flex items-start gap-3">

                    <div class="shrink-0 text-xl">
                        ⚙️
                    </div>

                    <div>

                        <h2 class="font-black text-blue-400">

                            8 Transactions Processing

                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-300">

                            Periksa transaksi yang masih menunggu provider.

                        </p>

                        <a
                            href="{{ route('admin.transactions.index') }}"
                            class="mt-4 inline-flex text-sm font-bold text-blue-300 transition hover:text-blue-200">

                            View Transactions →

                        </a>

                    </div>

                </div>

            </article>

            <article class="rounded-[24px] border border-green-500/20 bg-green-500/10 p-5 sm:rounded-[30px]">

                <div class="flex items-start gap-3">

                    <div class="shrink-0 text-xl">
                        ✅
                    </div>

                    <div>

                        <h2 class="font-black text-green-400">

                            Payment Gateway Active

                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-300">

                            Midtrans webhook berjalan tanpa kendala.

                        </p>

                    </div>

                </div>

            </article>

        </aside>

    </div>

    {{-- =========================================================
        TOP PRODUCTS
    ========================================================== --}}
    <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <h2 class="text-xl font-black sm:text-2xl">

                    Top Selling Products

                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">

                    Produk dengan transaksi tertinggi bulan ini.

                </p>

            </div>

            <a
                href="{{ route('admin.products.index') }}"
                class="text-sm font-bold text-violet-400 transition hover:text-violet-300">

                Manage Products →

            </a>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-2">

            @foreach($topProducts as $product)

                <article class="rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:bg-white/10 sm:rounded-3xl">

                    <div class="flex items-start gap-4">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-xl {{ $product['iconClass'] }}">

                            {{ $product['icon'] }}

                        </div>

                        <div class="min-w-0 flex-1">

                            <h3 class="truncate font-black">

                                {{ $product['game'] }}

                            </h3>

                            <p class="mt-1 truncate text-sm text-gray-400">

                                {{ $product['product'] }}

                            </p>

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">

                                <span class="text-xs font-bold text-cyan-400">

                                    {{ $product['sold'] }}

                                </span>

                                <span class="text-xs font-black text-green-400">

                                    {{ $product['revenue'] }}

                                </span>

                            </div>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </article>

</section>

@endsection
