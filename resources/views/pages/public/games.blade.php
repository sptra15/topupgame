@extends('layouts.public')

@section('content')

<div
    x-data="{
        search: @js((string) request('q', '')),
        category: 'all',
        sort: 'popular',
        games: @js($games),

        matches(game) {
            const normalizedSearch =
                this.search
                    .trim()
                    .toLowerCase();

            const matchesSearch =
                normalizedSearch === ''
                || game.name
                    .toLowerCase()
                    .includes(
                        normalizedSearch
                    )
                || (
                    game.description
                    ?? ''
                )
                    .toLowerCase()
                    .includes(
                        normalizedSearch
                    );

            const matchesCategory =
                this.category === 'all'
                || this.category ===
                    game.categoryKey;

            return matchesSearch
                && matchesCategory;
        },

        visibleGames() {
            const filteredGames =
                this.games
                    .filter(
                        (game) =>
                            this.matches(
                                game
                            )
                    );

            if (
                this.sort ===
                'name-asc'
            ) {
                return filteredGames
                    .sort(
                        (firstGame, secondGame) =>
                            firstGame
                                .name
                                .localeCompare(
                                    secondGame.name
                                )
                    );
            }

            if (
                this.sort ===
                'name-desc'
            ) {
                return filteredGames
                    .sort(
                        (firstGame, secondGame) =>
                            secondGame
                                .name
                                .localeCompare(
                                    firstGame.name
                                )
                    );
            }

            return filteredGames;
        },

        resetFilter() {
            this.search =
                '';

            this.category =
                'all';

            this.sort =
                'popular';

            showToast(
                'info',
                'Filter game berhasil direset.'
            );
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO
    ========================================================== --}}
    <section class="relative overflow-hidden border-b border-white/10">

        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.22),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.12),transparent_34%)]">
        </div>

        <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-2 lg:items-center lg:gap-12 lg:px-8">

            <div>

                <span class="app-badge app-badge-violet">

                    🎮 Game Catalog

                </span>

                <h1 class="mt-5 text-4xl font-black leading-[1.08] text-white sm:text-5xl lg:text-6xl">

                    Temukan Game
                    <span class="gradient-text block">
                        Favoritmu
                    </span>

                </h1>

                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">

                    Cari game berdasarkan nama atau kategori,
                    lalu lanjutkan menuju halaman detail untuk memilih nominal top up.

                </p>

            </div>

            <article class="app-surface rounded-[30px] p-5 sm:p-7">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <p class="app-kicker">
                            Search Catalog
                        </p>

                        <h2 class="mt-2 text-2xl font-black text-white">

                            Cari Game dengan Cepat

                        </h2>

                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">

                        🔍

                    </div>

                </div>

                <div class="mt-5">

                    <label
                        for="game_catalog_search"
                        class="app-label">

                        Nama Game

                    </label>

                    <div class="relative mt-3">

                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center">

                            🔍

                        </span>

                        <input
                            id="game_catalog_search"
                            x-model="search"
                            type="search"
                            placeholder="Cari nama game..."
                            class="app-input pl-12">

                    </div>

                </div>

                <div class="mt-4 flex flex-col gap-3 min-[420px]:flex-row min-[420px]:items-center min-[420px]:justify-between">

                    <p class="text-sm text-gray-400">

                        Menampilkan

                        <span
                            x-text="visibleGames().length"
                            class="font-black text-violet-300">
                        </span>

                        game

                    </p>

                    <button
                        type="button"
                        @click="resetFilter()"
                        class="app-btn app-btn-secondary min-h-0 px-4 py-2.5 text-xs">

                        Reset Filter

                    </button>

                </div>

            </article>

        </div>

    </section>

    {{-- =========================================================
        FEATURED GAMES
    ========================================================== --}}
    @if (count($featuredGames) > 0)

        <section class="border-b border-white/10 bg-slate-900/50">

            <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

                    <div>

                        <span class="app-badge app-badge-yellow">

                            ⭐ Featured Games

                        </span>

                        <h2 class="mt-4 text-3xl font-black text-white">

                            Paling Banyak Dicari

                        </h2>

                    </div>

                    <p class="max-w-xl text-sm leading-relaxed text-gray-400">

                        Pilihan game unggulan yang dikelola melalui admin panel.

                    </p>

                </div>

                <div class="mt-7 grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 lg:grid-cols-4">

                    @foreach ($featuredGames as $featuredGame)

                        <a
                            href="{{ $featuredGame['url'] }}"
                            class="group relative overflow-hidden rounded-3xl border border-white/10 bg-linear-to-br {{ $featuredGame['gradient'] }} p-5 transition hover:-translate-y-1 hover:border-white/25">

                            <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10 blur-xl">
                            </div>

                            <div class="relative">

                                <div class="flex items-start justify-between gap-3">

                                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-3xl backdrop-blur-xl">

                                        {{ $featuredGame['icon'] }}

                                    </div>

                                    @if ($featuredGame['badge'])

                                        <span class="max-w-28 truncate rounded-full border border-white/10 bg-black/20 px-3 py-1.5 text-[10px] font-black">

                                            {{ $featuredGame['badge'] }}

                                        </span>

                                    @endif

                                </div>

                                <p class="mt-5 text-xs font-bold text-white/65">

                                    {{ $featuredGame['category'] }}

                                </p>

                                <h3 class="mt-2 truncate text-lg font-black text-white">

                                    {{ $featuredGame['name'] }}

                                </h3>

                                <p class="mt-3 line-clamp-2 text-xs leading-relaxed text-white/65">

                                    {{ $featuredGame['description'] }}

                                </p>

                                <span class="mt-5 inline-flex text-sm font-black text-white">

                                    Top Up Sekarang →

                                </span>

                            </div>

                        </a>

                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- =========================================================
        CATALOG
    ========================================================== --}}
    <section
        id="catalog"
        class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <span class="app-badge app-badge-cyan">

                    🗂️ Semua Game

                </span>

                <h2 class="mt-4 text-3xl font-black text-white">

                    Pilih Game untuk Top Up

                </h2>

                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400">

                    Gunakan filter kategori dan sorting agar pencarian lebih mudah.

                </p>

            </div>

            <select
                x-model="sort"
                class="app-input w-full lg:max-w-52">

                <option value="popular">
                    Urutan Populer
                </option>

                <option value="name-asc">
                    Nama A–Z
                </option>

                <option value="name-desc">
                    Nama Z–A
                </option>

            </select>

        </div>

        {{-- =====================================================
            CATEGORY FILTER
        ====================================================== --}}
        <div class="responsive-scroll mt-7">

            <div class="flex min-w-max gap-2 pb-2">

                <button
                    type="button"
                    @click="category = 'all'"
                    :class="category === 'all'
                        ? 'border-violet-500/30 bg-violet-600 text-white'
                        : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white'"
                    class="rounded-2xl border px-4 py-3 text-sm font-black transition">

                    🎮 Semua Game

                </button>

                @foreach ($categories as $category)

                    <button
                        type="button"
                        @click="category = @js($category['key'])"
                        :class="category === @js($category['key'])
                            ? 'border-violet-500/30 bg-violet-600 text-white'
                            : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white'"
                        class="rounded-2xl border px-4 py-3 text-sm font-black transition">

                        {{ $category['icon'] }}
                        {{ $category['label'] }}

                    </button>

                @endforeach

            </div>

        </div>

        {{-- =====================================================
            GAME GRID
        ====================================================== --}}
        <div class="mt-7 grid grid-cols-1 gap-4 min-[430px]:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">

            <template
                x-for="game in visibleGames()"
                :key="game.slug">

                <a
                    :href="game.url"
                    class="app-card app-card-hover group overflow-hidden">

                    <div
                        :class="game.gradient"
                        class="relative flex min-h-36 items-center justify-center overflow-hidden bg-linear-to-br p-5">

                        <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10 blur-xl">
                        </div>

                        <span
                            x-text="game.icon"
                            class="relative text-5xl">
                        </span>

                        <span
                            x-show="game.badge"
                            x-text="game.badge"
                            class="absolute left-3 top-3 max-w-28 truncate rounded-full border border-white/10 bg-black/25 px-3 py-1.5 text-[10px] font-black text-white backdrop-blur-xl">
                        </span>

                    </div>

                    <div class="p-5">

                        <p
                            x-text="game.category"
                            class="text-xs font-bold text-violet-300">
                        </p>

                        <h3
                            x-text="game.name"
                            class="mt-2 truncate text-lg font-black text-white">
                        </h3>

                        <p
                            x-text="game.description || 'Top up game dengan proses transaksi yang mudah.'"
                            class="mt-3 line-clamp-2 text-sm leading-relaxed text-gray-400">
                        </p>

                        <span class="mt-5 inline-flex text-sm font-black text-violet-300">

                            Pilih Nominal →

                        </span>

                    </div>

                </a>

            </template>

        </div>

        {{-- =====================================================
            EMPTY STATE
        ====================================================== --}}
        <article
            x-show="visibleGames().length === 0"
            x-cloak
            class="mt-7 rounded-3xl border border-white/10 bg-white/5 p-8 text-center">

            <div class="text-4xl">
                🔍
            </div>

            <h2 class="mt-4 text-xl font-black text-white">

                Game Tidak Ditemukan

            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">

                Coba gunakan kata kunci lain atau reset filter katalog.

            </p>

            <button
                type="button"
                @click="resetFilter()"
                class="app-btn app-btn-secondary mt-5">

                Reset Filter

            </button>

        </article>

    </section>

</div>

@endsection
