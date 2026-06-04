@extends('layouts.dashboard')

@section('content')

@php
    $recentTransactions = [
        [
            'invoice' => 'INV-2026-0001',
            'game' => 'Mobile Legends',
            'product' => '172 Diamond',
            'price' => 'Rp 41.500',
            'date' => '28 Mei 2026, 14:32 WIB',
            'status' => 'success',
            'icon' => '⚔️',
            'iconClass' => 'bg-violet-500/20',
        ],
        [
            'invoice' => 'INV-2026-0002',
            'game' => 'Free Fire',
            'product' => '355 Diamond',
            'price' => 'Rp 53.000',
            'date' => '28 Mei 2026, 15:04 WIB',
            'status' => 'processing',
            'icon' => '🔥',
            'iconClass' => 'bg-red-500/20',
        ],
        [
            'invoice' => 'INV-2026-0003',
            'game' => 'PUBG Mobile',
            'product' => '325 UC',
            'price' => 'Rp 79.000',
            'date' => '28 Mei 2026, 15:20 WIB',
            'status' => 'pending',
            'icon' => '🎯',
            'iconClass' => 'bg-yellow-500/20',
        ],
    ];
@endphp

<section class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                User Dashboard
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Ringkasan Akun
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau transaksi, akses promo, dan lakukan top up dengan lebih mudah.
            </p>

        </div>

        <a
            href="{{ route('games.index') }}"
            class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:py-4">

            🎮 Top Up Sekarang

        </a>

    </div>

    {{-- =========================================================
        HERO PROFILE
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-[26px] border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:rounded-[38px] sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-16 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="flex min-w-0 flex-col gap-4 min-[440px]:flex-row min-[440px]:items-center">

                <div class="flex h-18 w-18 shrink-0 items-center justify-center rounded-[22px] border border-white/10 bg-white/10 text-2xl font-black backdrop-blur-xl sm:h-20 sm:w-20 sm:rounded-[26px] sm:text-3xl">

                    U

                </div>

                <div class="min-w-0">

                    <span class="inline-flex rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1.5 text-xs font-bold text-yellow-300">

                        ⭐ Regular User

                    </span>

                    <h2 class="mt-3 truncate text-2xl font-black sm:text-3xl">

                        User TopUp Game

                    </h2>

                    <p class="mt-2 wrap-break-word text-sm text-gray-300">

                        user@example.com

                    </p>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 xl:min-w-82.5">

                <a
                    href="{{ route('dashboard.profile') }}"
                    class="rounded-2xl border border-white/10 bg-white/10 px-5 py-3.5 text-center text-sm font-bold backdrop-blur-xl transition hover:bg-white/20">

                    👤 Edit Profile

                </a>

                <button
                    type="button"
                    onclick="showToast('info', 'Upgrade membership akan dihubungkan pada tahap backend.')"
                    class="rounded-2xl bg-yellow-500 px-5 py-3.5 text-sm font-bold text-black transition hover:bg-yellow-600">

                    ⭐ Upgrade Member

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'title' => 'Total Transaksi',
                'value' => '24',
                'icon' => '🧾',
                'class' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Transaksi Berhasil',
                'value' => '21',
                'icon' => '✅',
                'class' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Sedang Diproses',
                'value' => '2',
                'icon' => '⚙️',
                'class' => 'bg-blue-500/20',
                'valueClass' => 'text-blue-400',
            ],
            [
                'title' => 'Saldo Cashback',
                'value' => 'Rp 15K',
                'icon' => '💰',
                'class' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
        ] as $stat)

            <article class="rounded-[22px] border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:rounded-3xl sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl sm:h-12 sm:w-12 {{ $stat['class'] }}">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="text-xs text-gray-500">
                        This Month
                    </span>

                </div>

                <p class="mt-5 text-xs text-gray-400 sm:text-sm">
                    {{ $stat['title'] }}
                </p>

                <h3 class="mt-2 wrap-break-word text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                    {{ $stat['value'] }}
                </h3>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        QUICK ACTION
    ========================================================== --}}
    <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">

        <div>

            <h2 class="text-xl font-black sm:text-2xl">
                Akses Cepat
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Gunakan shortcut berikut untuk mengakses fitur utama.
            </p>

        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">

            @foreach([
                [
                    'title' => 'Top Up',
                    'description' => 'Pilih game',
                    'icon' => '🎮',
                    'href' => route('games.index'),
                    'class' => 'bg-violet-500/20',
                ],
                [
                    'title' => 'Riwayat',
                    'description' => 'Lihat transaksi',
                    'icon' => '🧾',
                    'href' => route('dashboard.transactions'),
                    'class' => 'bg-cyan-500/20',
                ],
                [
                    'title' => 'Promo',
                    'description' => 'Cari diskon',
                    'icon' => '🎁',
                    'href' => route('promo.index'),
                    'class' => 'bg-yellow-500/20',
                ],
                [
                    'title' => 'Cek Status',
                    'description' => 'Cari invoice',
                    'icon' => '🔍',
                    'href' => route('transaction.check'),
                    'class' => 'bg-green-500/20',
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

                    <p class="mt-1 truncate text-xs text-gray-500 sm:text-sm">
                        {{ $action['description'] }}
                    </p>

                </a>

            @endforeach

        </div>

    </article>

    {{-- =========================================================
        GRID TRANSACTIONS AND MEMBERSHIP
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">

        {{-- Recent Transactions --}}
        <article class="min-w-0 rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <h2 class="text-xl font-black sm:text-2xl">
                        Transaksi Terbaru
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Pantau perkembangan transaksi terbaru kamu.
                    </p>

                </div>

                <a
                    href="{{ route('dashboard.transactions') }}"
                    class="text-sm font-bold text-violet-400 transition hover:text-violet-300">

                    Lihat Semua →

                </a>

            </div>

            <div class="mt-5 space-y-3">

                @foreach($recentTransactions as $transaction)

                    <article class="rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:bg-white/10 sm:rounded-3xl">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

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

                                    <p class="mt-2 wrap-break-word text-xs text-gray-500">
                                        {{ $transaction['invoice'] }}
                                    </p>

                                </div>

                            </div>

                            <div class="flex items-end justify-between gap-4 border-t border-white/10 pt-3 sm:block sm:border-0 sm:pt-0 sm:text-right">

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Total
                                    </p>

                                    <p class="mt-1 text-sm font-black text-violet-400">
                                        {{ $transaction['price'] }}
                                    </p>

                                </div>

                                <p class="max-w-32 text-right text-[11px] leading-relaxed text-gray-500 sm:mt-2">
                                    {{ $transaction['date'] }}
                                </p>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </article>

        {{-- Membership --}}
        <article class="relative overflow-hidden rounded-[26px] border border-yellow-500/20 bg-yellow-500/10 p-5 sm:rounded-[34px] sm:p-6">

            <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-yellow-400/10 blur-3xl">
            </div>

            <div class="relative">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl">
                    ⭐
                </div>

                <p class="mt-5 text-xs font-bold uppercase tracking-widest text-yellow-400">
                    Membership
                </p>

                <h2 class="mt-2 text-2xl font-black">
                    Upgrade Menjadi Member
                </h2>

                <p class="mt-3 text-sm leading-relaxed text-gray-300">
                    Nikmati harga spesial, cashback, dan promo eksklusif.
                </p>

                <div class="mt-5 space-y-3">

                    @foreach([
                        'Harga khusus member',
                        'Cashback transaksi',
                        'Promo eksklusif',
                        'Riwayat transaksi lengkap',
                    ] as $feature)

                        <div class="flex items-start gap-3">

                            <span class="shrink-0 text-green-400">
                                ✅
                            </span>

                            <p class="text-sm text-gray-300">
                                {{ $feature }}
                            </p>

                        </div>

                    @endforeach

                </div>

                <button
                    type="button"
                    onclick="showToast('info', 'Upgrade member akan dihubungkan pada tahap backend.')"
                    class="mt-6 w-full rounded-2xl bg-yellow-500 px-5 py-3.5 text-sm font-bold text-black transition hover:bg-yellow-600">

                    Upgrade Membership

                </button>

            </div>

        </article>

    </div>

</section>

@endsection
