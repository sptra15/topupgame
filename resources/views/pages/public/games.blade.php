@extends('layouts.public')

@section('content')

@php
    $games = [
        [
            'slug' => 'mobile-legends',
            'name' => 'Mobile Legends',
            'category' => 'MOBA',
            'categoryKey' => 'moba',
            'description' => 'Diamond, Weekly Diamond Pass, dan Twilight Pass.',
            'icon' => '⚔️',
            'gradient' => 'from-violet-600 to-indigo-950',
            'badge' => 'Popular',
            'badgeClass' => 'bg-violet-500/20 text-violet-200',
        ],
        [
            'slug' => 'free-fire',
            'name' => 'Free Fire',
            'category' => 'Battle Royale',
            'categoryKey' => 'battle-royale',
            'description' => 'Diamond, Membership Mingguan, dan Membership Bulanan.',
            'icon' => '🔥',
            'gradient' => 'from-red-600 to-orange-950',
            'badge' => 'Best Seller',
            'badgeClass' => 'bg-red-500/20 text-red-200',
        ],
        [
            'slug' => 'pubg-mobile',
            'name' => 'PUBG Mobile',
            'category' => 'Battle Royale',
            'categoryKey' => 'battle-royale',
            'description' => 'UC, Elite Pass, dan berbagai voucher PUBG Mobile.',
            'icon' => '🎯',
            'gradient' => 'from-yellow-600 to-amber-950',
            'badge' => 'Trending',
            'badgeClass' => 'bg-yellow-500/20 text-yellow-100',
        ],
        [
            'slug' => 'valorant',
            'name' => 'Valorant',
            'category' => 'FPS',
            'categoryKey' => 'fps',
            'description' => 'Valorant Points untuk membeli skin dan bundle.',
            'icon' => '⚡',
            'gradient' => 'from-cyan-600 to-blue-950',
            'badge' => 'Popular',
            'badgeClass' => 'bg-cyan-500/20 text-cyan-100',
        ],
        [
            'slug' => 'genshin-impact',
            'name' => 'Genshin Impact',
            'category' => 'RPG',
            'categoryKey' => 'rpg',
            'description' => 'Genesis Crystals dan Blessing of the Welkin Moon.',
            'icon' => '✨',
            'gradient' => 'from-blue-600 to-violet-950',
            'badge' => 'RPG',
            'badgeClass' => 'bg-blue-500/20 text-blue-100',
        ],
        [
            'slug' => 'honkai-star-rail',
            'name' => 'Honkai Star Rail',
            'category' => 'RPG',
            'categoryKey' => 'rpg',
            'description' => 'Oneiric Shards dan Express Supply Pass.',
            'icon' => '🌌',
            'gradient' => 'from-fuchsia-600 to-violet-950',
            'badge' => 'New',
            'badgeClass' => 'bg-fuchsia-500/20 text-fuchsia-100',
        ],
        [
            'slug' => 'call-of-duty-mobile',
            'name' => 'Call of Duty Mobile',
            'category' => 'FPS',
            'categoryKey' => 'fps',
            'description' => 'COD Points untuk Battle Pass dan item eksklusif.',
            'icon' => '💥',
            'gradient' => 'from-gray-600 to-slate-950',
            'badge' => 'FPS',
            'badgeClass' => 'bg-gray-500/20 text-gray-100',
        ],
        [
            'slug' => 'arena-of-valor',
            'name' => 'Arena of Valor',
            'category' => 'MOBA',
            'categoryKey' => 'moba',
            'description' => 'Voucher Arena of Valor dengan pilihan nominal lengkap.',
            'icon' => '🛡️',
            'gradient' => 'from-emerald-600 to-teal-950',
            'badge' => 'MOBA',
            'badgeClass' => 'bg-emerald-500/20 text-emerald-100',
        ],
        [
            'slug' => 'point-blank',
            'name' => 'Point Blank',
            'category' => 'FPS',
            'categoryKey' => 'fps',
            'description' => 'PB Cash untuk membeli item dan perlengkapan karakter.',
            'icon' => '🔫',
            'gradient' => 'from-orange-600 to-red-950',
            'badge' => 'FPS',
            'badgeClass' => 'bg-orange-500/20 text-orange-100',
        ],
        [
            'slug' => 'honor-of-kings',
            'name' => 'Honor of Kings',
            'category' => 'MOBA',
            'categoryKey' => 'moba',
            'description' => 'Tokens Honor of Kings untuk berbagai item premium.',
            'icon' => '👑',
            'gradient' => 'from-amber-600 to-yellow-950',
            'badge' => 'New',
            'badgeClass' => 'bg-amber-500/20 text-amber-100',
        ],
        [
            'slug' => 'steam-wallet',
            'name' => 'Steam Wallet',
            'category' => 'Voucher',
            'categoryKey' => 'voucher',
            'description' => 'Voucher Steam Wallet untuk membeli game favoritmu.',
            'icon' => '🎫',
            'gradient' => 'from-slate-600 to-blue-950',
            'badge' => 'Voucher',
            'badgeClass' => 'bg-slate-500/20 text-slate-100',
        ],
        [
            'slug' => 'google-play',
            'name' => 'Google Play',
            'category' => 'Voucher',
            'categoryKey' => 'voucher',
            'description' => 'Voucher Google Play untuk aplikasi dan game Android.',
            'icon' => '▶️',
            'gradient' => 'from-green-600 to-emerald-950',
            'badge' => 'Voucher',
            'badgeClass' => 'bg-green-500/20 text-green-100',
        ],
    ];

    $featuredGames = array_slice($games, 0, 4);
@endphp

<div
    x-data="{
        search: '',
        category: 'all',
        sort: 'popular',
        games: @js($games),

        matches(name, categoryKey) {
            const normalizedSearch = this.search.trim().toLowerCase();

            const matchesSearch =
                normalizedSearch === '' ||
                name.toLowerCase().includes(normalizedSearch);

            const matchesCategory =
                this.category === 'all' ||
                this.category === categoryKey;

            return matchesSearch && matchesCategory;
        },

        visibleCount() {
            return this.games.filter((game) => {
                return this.matches(game.name, game.categoryKey);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.category = 'all';
            this.sort = 'popular';

            showToast('info', 'Filter game berhasil direset.');
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO SECTION
    ========================================================== --}}
    <section class="relative overflow-hidden">

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.26),transparent_38%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.14),transparent_34%)]">
        </div>

        <div class="absolute -left-20 top-20 h-64 w-64 rounded-full bg-violet-600/20 blur-3xl sm:h-80 sm:w-80">
        </div>

        <div class="absolute -right-20 bottom-0 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl sm:h-80 sm:w-80">
        </div>

        <div class="relative mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 lg:items-center lg:gap-12">

                {{-- Left --}}
                <div class="min-w-0">

                    <span class="inline-flex items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-300 sm:px-4 sm:text-sm">

                        🎮 Game Catalog

                    </span>

                    <h1 class="mt-5 text-4xl font-black leading-[1.1] sm:text-5xl lg:text-6xl">

                        Temukan Game

                        <span class="gradient-text block sm:inline">
                            Favoritmu
                        </span>

                    </h1>

                    <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">

                        Pilih game, tentukan nominal top up, masukkan data akun,
                        lalu selesaikan pembayaran menggunakan metode yang tersedia.

                    </p>

                    <div class="mt-7 grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:min-w-32">

                            <p class="text-2xl font-black text-violet-400">
                                100+
                            </p>

                            <p class="mt-1 text-xs text-gray-400 sm:text-sm">
                                Game Tersedia
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:min-w-32">

                            <p class="text-2xl font-black text-cyan-400">
                                24/7
                            </p>

                            <p class="mt-1 text-xs text-gray-400 sm:text-sm">
                                Layanan Aktif
                            </p>

                        </div>

                    </div>

                </div>

                {{-- Right Search Card --}}
                <article class="rounded-[26px] border border-white/10 bg-slate-900/90 p-5 shadow-2xl backdrop-blur-xl sm:rounded-[36px] sm:p-7">

                    <div class="flex items-start justify-between gap-4">

                        <div class="min-w-0">

                            <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                                Search Catalog
                            </p>

                            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                                Cari Game dengan Cepat
                            </h2>

                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                            🔍
                        </div>

                    </div>

                    <div class="mt-5 sm:mt-6">

                        <label
                            for="game_search"
                            class="block text-xs font-semibold text-gray-300 sm:text-sm">

                            Nama Game

                        </label>

                        <div class="relative mt-3">

                            <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base sm:text-lg">
                                🔍
                            </div>

                            <input
                                id="game_search"
                                name="game_search"
                                x-model="search"
                                type="text"
                                placeholder="Cari Mobile Legends, Free Fire..."
                                class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:py-4 sm:pl-12 sm:text-base">

                        </div>

                    </div>

                    <div class="mt-4 flex flex-col gap-3 min-[420px]:flex-row min-[420px]:items-center min-[420px]:justify-between">

                        <p class="text-xs text-gray-400 sm:text-sm">

                            Menampilkan

                            <span
                                x-text="visibleCount()"
                                class="font-black text-violet-400">
                            </span>

                            game

                        </p>

                        <button
                            type="button"
                            @click="resetFilter()"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10 min-[420px]:w-auto sm:text-sm">

                            Reset Filter

                        </button>

                    </div>

                </article>

            </div>

        </div>

    </section>

    {{-- =========================================================
        FEATURED GAMES
    ========================================================== --}}
    <section class="border-y border-white/10 bg-slate-900/50 py-12 sm:py-16">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <span class="inline-flex items-center gap-2 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-2 text-xs font-semibold text-yellow-300 sm:px-4 sm:text-sm">

                        ⭐ Featured Games

                    </span>

                    <h2 class="mt-4 text-2xl font-black sm:text-3xl lg:text-4xl">

                        Paling Banyak Dicari

                    </h2>

                </div>

                <p class="max-w-lg text-sm leading-relaxed text-gray-400">
                    Pilihan game populer dengan proses top up cepat dan produk lengkap.
                </p>

            </div>

            <div class="mt-7 grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 lg:grid-cols-4">

                @foreach($featuredGames as $game)

                    <article class="group relative min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-linear-to-br {{ $game['gradient'] }} p-5 transition hover:-translate-y-1 hover:border-white/30 sm:rounded-[30px] sm:p-6">

                        <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10 blur-xl">
                        </div>

                        <div class="relative">

                            <div class="flex items-start justify-between gap-4">

                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl sm:h-14 sm:w-14 sm:text-3xl">
                                    {{ $game['icon'] }}
                                </div>

                                <span class="max-w-24 truncate rounded-full border border-white/10 bg-black/20 px-3 py-1.5 text-[10px] font-bold backdrop-blur-xl sm:text-xs">
                                    {{ $game['badge'] }}
                                </span>

                            </div>

                            <p class="mt-5 text-xs font-semibold text-white/70">
                                {{ $game['category'] }}
                            </p>

                            <h3 class="mt-2 truncate text-lg font-black sm:text-xl">
                                {{ $game['name'] }}
                            </h3>

                            <a
                                href="{{ route('games.show', $game['slug']) }}"
                                class="mt-5 flex w-full items-center justify-center rounded-2xl bg-white/10 px-4 py-3 text-sm font-bold backdrop-blur-xl transition hover:bg-white/20">

                                Top Up Sekarang

                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

    {{-- =========================================================
        ALL GAMES
    ========================================================== --}}
    <section class="py-14 sm:py-20 lg:py-24">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Heading --}}
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    <span class="inline-flex items-center gap-2 rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-semibold text-cyan-300 sm:px-4 sm:text-sm">

                        📦 Complete Catalog

                    </span>

                    <h2 class="mt-4 text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                        Semua Game dan

                        <span class="gradient-text block sm:inline">
                            Voucher
                        </span>

                    </h2>

                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:mt-4 sm:text-base">

                        Gunakan pencarian atau filter kategori untuk menemukan game yang kamu butuhkan.

                    </p>

                </div>

                {{-- Sort --}}
                <div class="w-full lg:w-64">

                    <label
                        for="sort_games"
                        class="block text-xs font-semibold text-gray-300 sm:text-sm">

                        Urutkan Game

                    </label>

                    <div class="relative mt-2">

                        <select
                            id="sort_games"
                            name="sort_games"
                            x-model="sort"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="popular" class="bg-slate-900 text-white">
                                Paling Populer
                            </option>

                            <option value="latest" class="bg-slate-900 text-white">
                                Terbaru
                            </option>

                            <option value="alphabetical" class="bg-slate-900 text-white">
                                Nama A–Z
                            </option>

                            <option value="category" class="bg-slate-900 text-white">
                                Berdasarkan Kategori
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

            </div>

            {{-- Category Pills --}}
            <div class="responsive-scroll -mx-4 mt-7 px-4 sm:mx-0 sm:mt-8 sm:px-0">

                <div class="flex min-w-max items-center gap-2.5 pb-2 sm:gap-3">

                    @foreach([
                        ['key' => 'all', 'label' => 'Semua Game', 'icon' => '🎮'],
                        ['key' => 'moba', 'label' => 'MOBA', 'icon' => '⚔️'],
                        ['key' => 'battle-royale', 'label' => 'Battle Royale', 'icon' => '🔥'],
                        ['key' => 'fps', 'label' => 'FPS', 'icon' => '🎯'],
                        ['key' => 'rpg', 'label' => 'RPG', 'icon' => '✨'],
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

            {{-- Game Grid --}}
            <div class="mt-6 grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 md:grid-cols-3 lg:mt-8 lg:grid-cols-4 lg:gap-6">

                @foreach($games as $game)

                    <article
                        x-show="matches('{{ strtolower($game['name']) }}', '{{ $game['categoryKey'] }}')"
                        x-transition.opacity.duration.250ms
                        class="group min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:-translate-y-1 hover:border-violet-500/50 sm:rounded-4xl">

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

                                {{ $game['badge'] }}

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
                                href="{{ route('games.show', $game['slug']) }}"
                                class="mt-5 flex w-full items-center justify-center rounded-2xl bg-white/10 px-4 py-3 text-sm font-bold backdrop-blur-xl transition hover:bg-white/20">

                                Top Up Sekarang

                            </a>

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
                    Game Tidak Ditemukan
                </h3>

                <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
                    Coba gunakan kata kunci lain atau reset filter untuk melihat seluruh katalog game.
                </p>

                <button
                    type="button"
                    @click="resetFilter()"
                    class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                    Reset Filter

                </button>

            </div>

            {{-- Pagination Preview --}}
            <div
                x-show="visibleCount() > 0"
                class="mt-8 flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-sm text-gray-400">

                    Menampilkan

                    <span
                        x-text="visibleCount()"
                        class="font-bold text-white">
                    </span>

                    dari {{ count($games) }} game.

                </p>

                <div class="flex flex-wrap items-center gap-2">

                    <button
                        type="button"
                        onclick="showToast('info', 'Pagination akan dihubungkan setelah backend aktif.')"
                        class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs text-gray-400 transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                        ← Previous

                    </button>

                    <button
                        type="button"
                        class="rounded-xl bg-violet-600 px-3 py-2.5 text-xs font-bold sm:px-4 sm:py-3 sm:text-sm">

                        1

                    </button>

                    <button
                        type="button"
                        onclick="showToast('info', 'Pagination akan dihubungkan setelah backend aktif.')"
                        class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                        2

                    </button>

                    <button
                        type="button"
                        onclick="showToast('info', 'Pagination akan dihubungkan setelah backend aktif.')"
                        class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                        Next →

                    </button>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        VOUCHER PROMOTION
    ========================================================== --}}
    <section class="border-y border-white/10 bg-slate-900/50 py-14 sm:py-20">

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">

            <div>

                <span class="inline-flex items-center gap-2 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-2 text-xs font-semibold text-yellow-300 sm:px-4 sm:text-sm">

                    🎫 Voucher Digital

                </span>

                <h2 class="mt-4 text-3xl font-black leading-tight sm:mt-5 sm:text-4xl lg:text-5xl">

                    Tidak Hanya Game,

                    <span class="gradient-text block sm:inline">
                        Voucher Juga Tersedia
                    </span>

                </h2>

                <p class="mt-4 text-sm leading-relaxed text-gray-400 sm:mt-5 sm:text-base">

                    Temukan berbagai voucher digital untuk kebutuhan game, aplikasi,
                    dan layanan hiburan favoritmu.

                </p>

                <button
                    type="button"
                    @click="category = 'voucher'; window.scrollTo({ top: 900, behavior: 'smooth' })"
                    class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:mt-7 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                    Lihat Voucher

                </button>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4">

                @foreach([
                    ['name' => 'Steam Wallet', 'icon' => '🎫', 'class' => 'bg-blue-500/20'],
                    ['name' => 'Google Play', 'icon' => '▶️', 'class' => 'bg-green-500/20'],
                    ['name' => 'PlayStation', 'icon' => '🎮', 'class' => 'bg-violet-500/20'],
                    ['name' => 'Garena Shell', 'icon' => '💎', 'class' => 'bg-yellow-500/20'],
                ] as $voucher)

                    <article class="min-w-0 rounded-[22px] border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 hover:bg-slate-900/80 sm:rounded-3xl sm:p-5">

                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl sm:h-14 sm:w-14 sm:text-2xl {{ $voucher['class'] }}">
                            {{ $voucher['icon'] }}
                        </div>

                        <h3 class="mt-4 truncate text-sm font-black sm:text-base">
                            {{ $voucher['name'] }}
                        </h3>

                        <p class="mt-2 text-xs text-gray-500 sm:text-sm">
                            Voucher Digital
                        </p>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

    {{-- =========================================================
        SUPPORT CTA
    ========================================================== --}}
    <section class="py-14 sm:py-20 lg:py-24">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            <article class="relative overflow-hidden rounded-[26px] border border-cyan-500/20 bg-linear-to-r from-slate-900 via-violet-950 to-slate-900 p-5 text-center sm:rounded-[42px] sm:p-10 lg:p-14">

                <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-violet-500/20 blur-3xl">
                </div>

                <div class="absolute -bottom-24 right-12 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl">
                </div>

                <div class="relative">

                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-500/20 text-2xl sm:h-16 sm:w-16 sm:text-3xl">
                        💬
                    </div>

                    <h2 class="mx-auto mt-5 max-w-3xl text-3xl font-black leading-tight sm:mt-6 sm:text-4xl lg:text-5xl">

                        Tidak Menemukan Game yang Kamu Cari?

                    </h2>

                    <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:mt-5 sm:text-base">

                        Hubungi customer support untuk menanyakan ketersediaan game
                        atau voucher digital yang belum tampil pada katalog.

                    </p>

                    <button
                        type="button"
                        onclick="showToast('info', 'Fitur customer support akan tersedia setelah backend terhubung.')"
                        class="mt-7 w-full rounded-2xl bg-cyan-600 px-5 py-3.5 text-sm font-bold transition hover:bg-cyan-700 sm:mt-8 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                        Hubungi Support

                    </button>

                </div>

            </article>

        </div>

    </section>

</div>

@endsection
