@extends('layouts.public')

@section('content')

{{-- =========================================================
    HERO SECTION
========================================================== --}}
<section class="relative overflow-hidden">

    {{-- Background Decoration --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.24),transparent_38%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.14),transparent_34%)]">
    </div>

    <div class="absolute -left-24 top-24 h-64 w-64 rounded-full bg-violet-600/20 blur-3xl sm:h-80 sm:w-80">
    </div>

    <div class="absolute -right-24 bottom-10 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl sm:h-80 sm:w-80">
    </div>

    <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:min-h-180 lg:grid-cols-2 lg:items-center lg:gap-14 lg:px-8 lg:py-20">

        {{-- =====================================================
            HERO LEFT
        ====================================================== --}}
        <div class="min-w-0">

            <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-300 sm:px-4 sm:text-sm">

                <span class="shrink-0">
                    ⚡
                </span>

                <span class="truncate sm:whitespace-normal">
                    Top Up Cepat, Aman, dan Praktis
                </span>

            </span>

            <h1 class="mt-5 text-4xl font-black leading-[1.1] sm:mt-6 sm:text-5xl lg:text-6xl xl:text-7xl">

                Top Up Game Favoritmu

                <span class="gradient-text block sm:inline">
                    Tanpa Ribet
                </span>

            </h1>

            <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:mt-6 sm:text-base lg:text-lg">

                Nikmati layanan top up game online dengan proses cepat, metode pembayaran lengkap,
                harga kompetitif, dan dukungan transaksi otomatis selama 24 jam.

            </p>

            {{-- Hero Actions --}}
            <div class="mt-7 grid grid-cols-1 gap-3 sm:mt-8 sm:flex sm:flex-wrap">

                <a
                    href="{{ route('games.index') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-violet-600 px-5 py-4 text-center text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:text-base">

                    <span>
                        🎮
                    </span>

                    Pilih Game Sekarang

                </a>

                <a
                    href="{{ route('transaction.check') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-center text-sm font-bold transition hover:bg-white/10 sm:w-auto sm:px-6 sm:text-base">

                    <span>
                        🔍
                    </span>

                    Cek Status Transaksi

                </a>

            </div>

            {{-- Hero Statistics --}}
            <div class="mt-8 grid grid-cols-1 gap-3 min-[380px]:grid-cols-3 sm:mt-10 sm:max-w-xl sm:gap-4">

                <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                    <h3 class="text-xl font-black text-violet-400 sm:text-2xl">
                        100+
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-gray-400 sm:text-sm">
                        Game Populer
                    </p>

                </article>

                <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                    <h3 class="text-xl font-black text-cyan-400 sm:text-2xl">
                        24/7
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-gray-400 sm:text-sm">
                        Proses Otomatis
                    </p>

                </article>

                <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                    <h3 class="text-xl font-black text-green-400 sm:text-2xl">
                        Aman
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-gray-400 sm:text-sm">
                        Pembayaran
                    </p>

                </article>

            </div>

        </div>

        {{-- =====================================================
            HERO RIGHT
        ====================================================== --}}
        <div class="relative min-w-0 lg:pl-4">

            <div class="relative mx-auto w-full max-w-lg">

                {{-- Glow --}}
                <div class="absolute inset-0 rounded-4xl bg-violet-600/20 blur-3xl sm:rounded-[42px]">
                </div>

                {{-- Quick Top Up Card --}}
                <article class="relative overflow-hidden rounded-[26px] border border-white/10 bg-slate-900/90 p-4 shadow-2xl backdrop-blur-xl min-[380px]:p-5 sm:rounded-[42px] sm:p-7">

                    <div class="flex items-start justify-between gap-4">

                        <div class="min-w-0">

                            <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                                Quick Top Up
                            </p>

                            <h2 class="mt-2 text-xl font-black leading-tight min-[380px]:text-2xl sm:text-3xl">
                                Cari Game Favoritmu
                            </h2>

                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                            🎮
                        </div>

                    </div>

                    {{-- Search --}}
                    <div class="mt-5 sm:mt-6">

                        <label
                            for="hero_game_search"
                            class="block text-xs font-semibold text-gray-300 sm:text-sm">

                            Nama Game

                        </label>

                        <div class="relative mt-3">

                            <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base sm:text-lg">
                                🔍
                            </div>

                            <input
                                id="hero_game_search"
                                name="hero_game_search"
                                type="text"
                                placeholder="Cari game..."
                                class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:py-4 sm:pl-12 sm:text-base">

                        </div>

                    </div>

                    {{-- Popular Game Shortcut --}}
                    <div class="mt-5 sm:mt-6">

                        <p class="mb-3 text-xs font-semibold text-gray-300 sm:text-sm">
                            Popular Games
                        </p>

                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3">

                            @foreach([
                                [
                                    'slug' => 'mobile-legends',
                                    'name' => 'Mobile Legends',
                                    'icon' => '⚔️',
                                    'class' => 'bg-violet-500/20'
                                ],
                                [
                                    'slug' => 'free-fire',
                                    'name' => 'Free Fire',
                                    'icon' => '🔥',
                                    'class' => 'bg-red-500/20'
                                ],
                                [
                                    'slug' => 'pubg-mobile',
                                    'name' => 'PUBG Mobile',
                                    'icon' => '🎯',
                                    'class' => 'bg-yellow-500/20'
                                ],
                                [
                                    'slug' => 'valorant',
                                    'name' => 'Valorant',
                                    'icon' => '⚡',
                                    'class' => 'bg-cyan-500/20'
                                ],
                            ] as $game)

                                <a
                                    href="{{ route('games.show', $game['slug']) }}"
                                    class="min-w-0 rounded-2xl border border-white/10 bg-white/5 p-3 transition hover:border-violet-500/40 hover:bg-white/10 sm:p-4">

                                    {{-- Isi shortcut tetap sama --}}

                                </a>

                            @endforeach

                        </div>

                    </div>

                    <a
                        href="{{ route('games.show', $game['slug']) }}"
                        class="mt-5 flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:mt-6 sm:py-4 sm:text-base">

                        Lihat Semua Game

                    </a>

                </article>

                {{-- Floating System Badge --}}
                <div class="relative mx-auto -mt-4 w-[calc(100%-1.5rem)] rounded-2xl border border-green-500/20 bg-slate-900 p-3 shadow-xl sm:absolute sm:-bottom-5 sm:-left-7 sm:mt-0 sm:w-auto sm:rounded-3xl sm:p-4">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-green-500/20 text-lg sm:h-11 sm:w-11 sm:text-xl">
                            ✅
                        </div>

                        <div>

                            <p class="text-[11px] text-gray-400 sm:text-xs">
                                Status Sistem
                            </p>

                            <h3 class="mt-1 text-xs font-black text-green-400 sm:text-sm">
                                Online 24 Jam
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =========================================================
    TRUST BAR
========================================================== --}}
<section class="border-y border-white/10 bg-slate-900/60">

    <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-1 px-4 py-4 min-[400px]:grid-cols-2 sm:gap-3 sm:px-6 sm:py-6 lg:grid-cols-4 lg:px-8">

        @foreach([
            [
                'icon' => '⚡',
                'title' => 'Proses Cepat',
                'description' => 'Transaksi otomatis'
            ],
            [
                'icon' => '🔒',
                'title' => 'Pembayaran Aman',
                'description' => 'Gateway terpercaya'
            ],
            [
                'icon' => '💬',
                'title' => 'Support Responsif',
                'description' => 'Siap membantu'
            ],
            [
                'icon' => '🎮',
                'title' => 'Banyak Pilihan',
                'description' => 'Game populer'
            ],
        ] as $feature)

            <article class="flex min-w-0 items-center gap-3 rounded-2xl p-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-lg sm:h-11 sm:w-11 sm:text-xl">
                    {{ $feature['icon'] }}
                </div>

                <div class="min-w-0">

                    <h3 class="truncate text-xs font-black sm:text-sm lg:text-base">
                        {{ $feature['title'] }}
                    </h3>

                    <p class="mt-1 truncate text-[11px] text-gray-500 sm:text-xs lg:text-sm">
                        {{ $feature['description'] }}
                    </p>

                </div>

            </article>

        @endforeach

    </div>

</section>

{{-- =========================================================
    POPULAR GAMES
========================================================== --}}
<section class="py-14 sm:py-20 lg:py-24">

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

            <div class="min-w-0">

                <span class="inline-flex items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-300 sm:px-4 sm:text-sm">

                    🎮 Popular Games

                </span>

                <h2 class="mt-4 text-3xl font-black leading-tight sm:mt-5 sm:text-4xl lg:text-5xl">

                    Game Favorit

                    <span class="gradient-text block sm:inline">
                        Pilihan Terbaik
                    </span>

                </h2>

                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:mt-4 sm:text-base">

                    Pilih game favoritmu dan lakukan top up dengan cepat tanpa proses yang rumit.

                </p>

            </div>

            <a
                href="{{ route('games.show', $game['slug']) }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-violet-400 transition hover:text-violet-300 sm:text-base">

                Lihat Semua Games →

            </a>

        </div>

        {{-- Category Pills --}}
        <div class="responsive-scroll -mx-4 mt-7 px-4 sm:mx-0 sm:mt-8 sm:px-0">

            <div class="flex min-w-max items-center gap-2.5 pb-2 sm:gap-3">

                @foreach([
                    ['title' => 'Semua Game', 'icon' => '🎮'],
                    ['title' => 'MOBA', 'icon' => '⚔️'],
                    ['title' => 'Battle Royale', 'icon' => '🔥'],
                    ['title' => 'FPS', 'icon' => '🎯'],
                    ['title' => 'RPG', 'icon' => '✨'],
                    ['title' => 'Voucher', 'icon' => '🎫'],
                ] as $index => $category)

                    <button
                        type="button"
                        onclick="showToast('info', 'Filter {{ $category['title'] }} akan dihubungkan pada tahap backend.')"
                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-2xl border px-4 py-2.5 text-xs font-semibold transition sm:px-5 sm:py-3 sm:text-sm
                            {{ $index === 0
                                ? 'border-violet-600 bg-violet-600 text-white'
                                : 'border-white/10 bg-white/5 text-gray-300 hover:bg-white/10' }}">

                        <span>
                            {{ $category['icon'] }}
                        </span>

                        {{ $category['title'] }}

                    </button>

                @endforeach

            </div>

        </div>

        {{-- Games Grid --}}
        @php
            $popularGames = [
                [
                    'name' => 'Mobile Legends',
                    'category' => 'MOBA',
                    'description' => 'Diamond dan Weekly Pass',
                    'icon' => '⚔️',
                    'gradient' => 'from-violet-600 to-indigo-900',
                    'tag' => 'Popular',
                ],
                [
                    'name' => 'Free Fire',
                    'category' => 'Battle Royale',
                    'description' => 'Diamond dan Membership',
                    'icon' => '🔥',
                    'gradient' => 'from-red-600 to-orange-900',
                    'tag' => 'Best Seller',
                ],
                [
                    'name' => 'PUBG Mobile',
                    'category' => 'Battle Royale',
                    'description' => 'UC dan Royale Pass',
                    'icon' => '🎯',
                    'gradient' => 'from-yellow-600 to-amber-900',
                    'tag' => 'Trending',
                ],
                [
                    'name' => 'Valorant',
                    'category' => 'FPS',
                    'description' => 'Valorant Points',
                    'icon' => '⚡',
                    'gradient' => 'from-cyan-600 to-blue-900',
                    'tag' => 'Popular',
                ],
                [
                    'name' => 'Genshin Impact',
                    'category' => 'RPG',
                    'description' => 'Genesis Crystals',
                    'icon' => '✨',
                    'gradient' => 'from-blue-600 to-violet-900',
                    'tag' => 'RPG',
                ],
                [
                    'name' => 'Honkai Star Rail',
                    'category' => 'RPG',
                    'description' => 'Oneiric Shards',
                    'icon' => '🌌',
                    'gradient' => 'from-fuchsia-600 to-violet-900',
                    'tag' => 'New',
                ],
                [
                    'name' => 'Call of Duty Mobile',
                    'category' => 'FPS',
                    'description' => 'COD Points',
                    'icon' => '💥',
                    'gradient' => 'from-gray-600 to-slate-900',
                    'tag' => 'FPS',
                ],
                [
                    'name' => 'Steam Wallet',
                    'category' => 'Voucher',
                    'description' => 'Voucher Steam Wallet',
                    'icon' => '🎫',
                    'gradient' => 'from-slate-600 to-blue-950',
                    'tag' => 'Voucher',
                ],
            ];
        @endphp

        <div class="mt-6 grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 md:grid-cols-3 lg:mt-8 lg:grid-cols-4 lg:gap-6">

            @foreach($popularGames as $game)

                <article class="group min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:-translate-y-1 hover:border-violet-500/50 sm:rounded-4xl">

                    {{-- Banner --}}
                    <div class="relative flex aspect-16/11 items-center justify-center overflow-hidden bg-linear-to-br sm:aspect-4/3 {{ $game['gradient'] }}">

                        <div class="absolute inset-0 bg-black/10">
                        </div>

                        <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10 blur-xl">
                        </div>

                        <span class="relative text-5xl transition duration-300 group-hover:scale-110 sm:text-6xl">
                            {{ $game['icon'] }}
                        </span>

                        <span class="absolute left-3 top-3 max-w-[calc(100%-1.5rem)] truncate rounded-full border border-white/10 bg-black/20 px-3 py-1.5 text-[10px] font-bold backdrop-blur-md sm:text-xs">

                            {{ $game['tag'] }}

                        </span>

                    </div>

                    {{-- Content --}}
                    <div class="p-4 sm:p-5">

                        <p class="truncate text-[11px] font-semibold text-violet-400 sm:text-xs">
                            {{ $game['category'] }}
                        </p>

                        <h3 class="mt-1.5 truncate text-sm font-black min-[380px]:text-base sm:mt-2 sm:text-lg">
                            {{ $game['name'] }}
                        </h3>

                        <p class="mt-2 hidden truncate text-sm text-gray-500 sm:block">
                            {{ $game['description'] }}
                        </p>

                        <a
                            href="{{ route('games.index') }}"
                            class="mt-3 flex w-full items-center justify-center rounded-2xl bg-white/5 px-3 py-3 text-xs font-bold transition hover:bg-violet-600 sm:mt-4 sm:px-4 sm:text-sm">

                            Top Up Sekarang

                        </a>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>

{{-- =========================================================
    PROMO BANNER
========================================================== --}}
<section class="pb-14 sm:pb-20 lg:pb-24">

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

        <article class="relative overflow-hidden rounded-[26px] border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-900 to-slate-900 p-5 sm:rounded-[42px] sm:p-8 lg:p-12">

            <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/20 blur-3xl sm:h-72 sm:w-72">
            </div>

            <div class="absolute -bottom-24 left-16 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl sm:h-72 sm:w-72">
            </div>

            <div class="relative z-10 grid grid-cols-1 gap-8 lg:grid-cols-2 lg:items-center">

                <div>

                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold sm:px-4 sm:text-sm">

                        🎁 Special Promo

                    </span>

                    <h2 class="mt-4 text-3xl font-black leading-tight sm:mt-5 sm:text-4xl lg:text-5xl">

                        Dapatkan Promo dan Cashback Menarik

                    </h2>

                    <p class="mt-4 text-sm leading-relaxed text-gray-200 sm:mt-5 sm:text-base">

                        Nikmati diskon, cashback, dan bonus saldo untuk berbagai game populer.
                        Cek halaman promo secara berkala agar tidak melewatkan penawaran terbaik.

                    </p>

                    <a
                        href="{{ route('promo.index') }}"
                        class="mt-6 inline-flex w-full items-center justify-center rounded-2xl bg-white px-5 py-3.5 text-sm font-bold text-violet-700 transition hover:bg-gray-100 sm:mt-7 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                        Lihat Promo Sekarang

                    </a>

                </div>

                <div class="grid grid-cols-2 gap-3 sm:gap-4">

                    @foreach([
                        [
                            'value' => '20%',
                            'label' => 'Diskon Top Up',
                            'icon' => '🎟️'
                        ],
                        [
                            'value' => '30%',
                            'label' => 'Cashback Event',
                            'icon' => '💰'
                        ],
                        [
                            'value' => '24H',
                            'label' => 'Flash Sale',
                            'icon' => '⚡'
                        ],
                        [
                            'value' => 'VIP',
                            'label' => 'Member Bonus',
                            'icon' => '⭐'
                        ],
                    ] as $promo)

                        <div class="min-w-0 rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                            <div class="text-xl sm:text-2xl">
                                {{ $promo['icon'] }}
                            </div>

                            <h3 class="mt-3 text-xl font-black sm:mt-4 sm:text-3xl">
                                {{ $promo['value'] }}
                            </h3>

                            <p class="mt-1 truncate text-xs text-gray-200 sm:mt-2 sm:text-sm">
                                {{ $promo['label'] }}
                            </p>

                        </div>

                    @endforeach

                </div>

            </div>

        </article>

    </div>

</section>

{{-- =========================================================
    HOW TO TOP UP
========================================================== --}}
<section class="border-y border-white/10 bg-slate-900/50 py-14 sm:py-20 lg:py-24">

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="text-center">

            <span class="inline-flex items-center gap-2 rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-semibold text-cyan-300 sm:px-4 sm:text-sm">

                ⚡ Mudah dan Cepat

            </span>

            <h2 class="mt-4 text-3xl font-black leading-tight sm:mt-5 sm:text-4xl lg:text-5xl">

                Cara Top Up dalam

                <span class="gradient-text block sm:inline">
                    4 Langkah
                </span>

            </h2>

            <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:mt-4 sm:text-base">

                Guest tetap dapat melakukan top up tanpa perlu membuat akun terlebih dahulu.

            </p>

        </div>

        <div class="mt-8 grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 lg:mt-10 xl:grid-cols-4">

            @foreach([
                [
                    'step' => '01',
                    'title' => 'Pilih Game',
                    'description' => 'Pilih game yang ingin kamu isi ulang.',
                    'icon' => '🎮'
                ],
                [
                    'step' => '02',
                    'title' => 'Masukkan ID',
                    'description' => 'Masukkan user ID atau data akun game.',
                    'icon' => '👤'
                ],
                [
                    'step' => '03',
                    'title' => 'Pilih Nominal',
                    'description' => 'Pilih produk dan metode pembayaran.',
                    'icon' => '💳'
                ],
                [
                    'step' => '04',
                    'title' => 'Top Up Diproses',
                    'description' => 'Pesanan akan diproses secara otomatis.',
                    'icon' => '⚡'
                ],
            ] as $item)

                <article class="relative rounded-3xl border border-white/10 bg-slate-900 p-5 transition hover:-translate-y-1 hover:border-violet-500/40 sm:rounded-[34px] sm:p-6">

                    <span class="absolute right-4 top-4 text-4xl font-black text-white/5 sm:right-5 sm:top-5">
                        {{ $item['step'] }}
                    </span>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                        {{ $item['icon'] }}
                    </div>

                    <p class="mt-5 text-xs font-bold text-violet-400 sm:mt-6 sm:text-sm">
                        Step {{ $item['step'] }}
                    </p>

                    <h3 class="mt-2 text-lg font-black sm:text-xl">
                        {{ $item['title'] }}
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400 sm:mt-3">
                        {{ $item['description'] }}
                    </p>

                </article>

            @endforeach

        </div>

    </div>

</section>

{{-- =========================================================
    WHY CHOOSE US
========================================================== --}}
<section class="py-14 sm:py-20 lg:py-24">

    <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:gap-10 lg:px-8">

        <div>

            <span class="inline-flex items-center gap-2 rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-semibold text-green-300 sm:px-4 sm:text-sm">

                ✅ Keunggulan Layanan

            </span>

            <h2 class="mt-4 text-3xl font-black leading-tight sm:mt-5 sm:text-4xl lg:text-5xl">

                Kenapa Memilih

                <span class="gradient-text block sm:inline">
                    TopUpGame?
                </span>

            </h2>

            <p class="mt-4 text-sm leading-relaxed text-gray-400 sm:mt-5 sm:text-base">

                Kami menyediakan pengalaman top up yang sederhana, cepat, dan nyaman
                untuk memenuhi kebutuhan gamer setiap hari.

            </p>

            <a
                href="{{ route('games.index') }}"
                class="mt-6 inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:mt-7 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                Mulai Top Up Sekarang

            </a>

        </div>

        <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2">

            @foreach([
                [
                    'title' => 'Transaksi Otomatis',
                    'description' => 'Pesanan diproses otomatis selama layanan provider tersedia.',
                    'icon' => '⚡',
                    'class' => 'bg-violet-500/20'
                ],
                [
                    'title' => 'Pembayaran Lengkap',
                    'description' => 'Gunakan QRIS, e-wallet, virtual account, dan metode lainnya.',
                    'icon' => '💳',
                    'class' => 'bg-cyan-500/20'
                ],
                [
                    'title' => 'Harga Kompetitif',
                    'description' => 'Nikmati pilihan produk dengan harga yang menarik.',
                    'icon' => '💰',
                    'class' => 'bg-green-500/20'
                ],
                [
                    'title' => 'Cek Status Mudah',
                    'description' => 'Pantau transaksi menggunakan invoice ID tanpa perlu login.',
                    'icon' => '🔍',
                    'class' => 'bg-yellow-500/20'
                ],
            ] as $benefit)

                <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 transition hover:border-violet-500/40 hover:bg-slate-900/80 sm:rounded-3xl">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl text-xl sm:h-14 sm:w-14 sm:text-2xl {{ $benefit['class'] }}">
                        {{ $benefit['icon'] }}
                    </div>

                    <h3 class="mt-4 text-base font-black sm:mt-5 sm:text-lg">
                        {{ $benefit['title'] }}
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400 sm:mt-3">
                        {{ $benefit['description'] }}
                    </p>

                </article>

            @endforeach

        </div>

    </div>

</section>

{{-- =========================================================
    TESTIMONIAL
========================================================== --}}
<section class="border-y border-white/10 bg-slate-900/50 py-14 sm:py-20 lg:py-24">

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="text-center">

            <span class="inline-flex items-center gap-2 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-2 text-xs font-semibold text-yellow-300 sm:px-4 sm:text-sm">

                ⭐ Testimonial

            </span>

            <h2 class="mt-4 text-3xl font-black leading-tight sm:mt-5 sm:text-4xl lg:text-5xl">

                Apa Kata

                <span class="gradient-text block sm:inline">
                    Pelanggan Kami?
                </span>

            </h2>

        </div>

        <div class="mt-8 grid grid-cols-1 gap-4 sm:mt-10 md:grid-cols-2 xl:grid-cols-3">

            @foreach([
                [
                    'name' => 'Rizky',
                    'initial' => 'R',
                    'review' => 'Proses top up cepat dan tampilannya mudah dipahami. Cek status transaksi juga sangat praktis.',
                    'game' => 'Mobile Legends Player',
                    'avatarClass' => 'bg-violet-600'
                ],
                [
                    'name' => 'Dinda',
                    'initial' => 'D',
                    'review' => 'Pilihan metode pembayarannya lengkap. Saya bisa top up tanpa harus membuat akun terlebih dahulu.',
                    'game' => 'Free Fire Player',
                    'avatarClass' => 'bg-cyan-600'
                ],
                [
                    'name' => 'Arya',
                    'initial' => 'A',
                    'review' => 'Harga produknya menarik dan proses checkout tidak membingungkan. Sangat nyaman digunakan.',
                    'game' => 'Valorant Player',
                    'avatarClass' => 'bg-green-600'
                ],
            ] as $testimonial)

                <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 transition hover:-translate-y-1 hover:border-violet-500/40 sm:rounded-[34px] sm:p-6">

                    <div class="text-sm tracking-wide text-yellow-400">
                        ⭐ ⭐ ⭐ ⭐ ⭐
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-gray-300 sm:mt-5 sm:text-base">
                        “{{ $testimonial['review'] }}”
                    </p>

                    <div class="mt-5 flex items-center gap-4 border-t border-white/10 pt-4 sm:mt-6 sm:pt-5">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl text-sm font-black sm:h-12 sm:w-12 {{ $testimonial['avatarClass'] }}">
                            {{ $testimonial['initial'] }}
                        </div>

                        <div class="min-w-0">

                            <h3 class="truncate font-black">
                                {{ $testimonial['name'] }}
                            </h3>

                            <p class="mt-1 truncate text-xs text-gray-500 sm:text-sm">
                                {{ $testimonial['game'] }}
                            </p>

                        </div>

                    </div>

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

        <article class="relative overflow-hidden rounded-[26px] border border-cyan-500/20 bg-linear-to-r from-slate-900 via-violet-950 to-slate-900 p-5 text-center sm:rounded-[42px] sm:p-10 lg:p-14">

            <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-violet-500/20 blur-3xl sm:h-72 sm:w-72">
            </div>

            <div class="absolute -bottom-24 right-12 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl sm:h-72 sm:w-72">
            </div>

            <div class="relative z-10">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl sm:h-16 sm:w-16 sm:text-3xl">
                    ⭐
                </div>

                <h2 class="mx-auto mt-5 max-w-3xl text-3xl font-black leading-tight sm:mt-6 sm:text-4xl lg:text-5xl">

                    Nikmati Lebih Banyak Keuntungan sebagai Member

                </h2>

                <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:mt-5 sm:text-base">

                    Buat akun untuk menyimpan riwayat transaksi, melihat status pesanan,
                    mengakses dashboard, dan menikmati promo membership.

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
                            onclick="showToast('info', 'Upgrade membership akan tersedia setelah backend terhubung.')"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                            Upgrade Membership

                        </button>

                    @endguest

                </div>

            </div>

        </article>

    </div>

</section>

@endsection
