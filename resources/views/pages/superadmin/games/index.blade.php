@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE GAMES — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Pada tahap backend:
    |
    | - Data game berasal dari tabel games
    | - Icon dan banner disimpan menggunakan storage
    | - Display order digunakan untuk menentukan urutan frontend
    | - Target ID configuration digunakan pada halaman checkout
    |
    */

    $games = [
        [
            'id' => 1,
            'gameId' => 'GME-2026-0001',
            'name' => 'Mobile Legends',
            'slug' => 'mobile-legends',
            'category' => 'MOBA',
            'categorySlug' => 'moba',
            'description' => 'Top up Diamond Mobile Legends cepat dan aman.',
            'iconUrl' => 'https://placehold.co/320x320/312e81/ffffff?text=ML',
            'bannerUrl' => 'https://placehold.co/1200x420/312e81/ffffff?text=Mobile+Legends',
            'status' => 'active',
            'statusLabel' => 'Active',
            'featured' => true,
            'featuredLabel' => 'Featured',
            'displayOrder' => 1,
            'productCount' => 48,
            'provider' => 'Digiflazz',
            'targetLabel' => 'User ID',
            'targetPlaceholder' => 'Contoh: 123456789',
            'targetHelper' => 'Masukkan User ID Mobile Legends.',
            'serverRequired' => true,
            'serverLabel' => 'Zone ID',
            'serverPlaceholder' => 'Contoh: 1234',
            'serverHelper' => 'Zone ID berada di dalam tanda kurung setelah User ID.',
            'maintenanceMode' => false,
            'maintenanceMessage' => '',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
        ],
        [
            'id' => 2,
            'gameId' => 'GME-2026-0002',
            'name' => 'Free Fire',
            'slug' => 'free-fire',
            'category' => 'Battle Royale',
            'categorySlug' => 'battle-royale',
            'description' => 'Top up Diamond Free Fire dengan proses otomatis.',
            'iconUrl' => 'https://placehold.co/320x320/7c2d12/ffffff?text=FF',
            'bannerUrl' => 'https://placehold.co/1200x420/7c2d12/ffffff?text=Free+Fire',
            'status' => 'active',
            'statusLabel' => 'Active',
            'featured' => true,
            'featuredLabel' => 'Featured',
            'displayOrder' => 2,
            'productCount' => 36,
            'provider' => 'Digiflazz',
            'targetLabel' => 'Player ID',
            'targetPlaceholder' => 'Contoh: 987654321',
            'targetHelper' => 'Masukkan Player ID Free Fire.',
            'serverRequired' => false,
            'serverLabel' => '-',
            'serverPlaceholder' => '-',
            'serverHelper' => '-',
            'maintenanceMode' => false,
            'maintenanceMessage' => '',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
        ],
        [
            'id' => 3,
            'gameId' => 'GME-2026-0003',
            'name' => 'Valorant',
            'slug' => 'valorant',
            'category' => 'FPS',
            'categorySlug' => 'fps',
            'description' => 'Top up Valorant Points untuk akun Riot Games.',
            'iconUrl' => 'https://placehold.co/320x320/991b1b/ffffff?text=VAL',
            'bannerUrl' => 'https://placehold.co/1200x420/991b1b/ffffff?text=Valorant',
            'status' => 'active',
            'statusLabel' => 'Active',
            'featured' => true,
            'featuredLabel' => 'Featured',
            'displayOrder' => 3,
            'productCount' => 18,
            'provider' => 'Digiflazz',
            'targetLabel' => 'Riot ID',
            'targetPlaceholder' => 'Contoh: PlayerName#1234',
            'targetHelper' => 'Masukkan Riot ID lengkap dengan tagline.',
            'serverRequired' => false,
            'serverLabel' => '-',
            'serverPlaceholder' => '-',
            'serverHelper' => '-',
            'maintenanceMode' => false,
            'maintenanceMessage' => '',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
        ],
        [
            'id' => 4,
            'gameId' => 'GME-2026-0004',
            'name' => 'PUBG Mobile',
            'slug' => 'pubg-mobile',
            'category' => 'Battle Royale',
            'categorySlug' => 'battle-royale',
            'description' => 'Top up UC PUBG Mobile untuk berbagai nominal.',
            'iconUrl' => 'https://placehold.co/320x320/92400e/ffffff?text=PUBG',
            'bannerUrl' => 'https://placehold.co/1200x420/92400e/ffffff?text=PUBG+Mobile',
            'status' => 'inactive',
            'statusLabel' => 'Inactive',
            'featured' => false,
            'featuredLabel' => 'Regular',
            'displayOrder' => 4,
            'productCount' => 24,
            'provider' => 'Digiflazz',
            'targetLabel' => 'Player ID',
            'targetPlaceholder' => 'Contoh: 5234567812',
            'targetHelper' => 'Masukkan Player ID PUBG Mobile.',
            'serverRequired' => false,
            'serverLabel' => '-',
            'serverPlaceholder' => '-',
            'serverHelper' => '-',
            'maintenanceMode' => true,
            'maintenanceMessage' => 'Produk sedang tidak tersedia dari provider.',
            'updatedAt' => '28 Mei 2026, 14:20 WIB',
        ],
        [
            'id' => 5,
            'gameId' => 'GME-2026-0005',
            'name' => 'Genshin Impact',
            'slug' => 'genshin-impact',
            'category' => 'RPG',
            'categorySlug' => 'rpg',
            'description' => 'Top up Genesis Crystal dan Blessing Genshin Impact.',
            'iconUrl' => 'https://placehold.co/320x320/0e7490/ffffff?text=GI',
            'bannerUrl' => 'https://placehold.co/1200x420/0e7490/ffffff?text=Genshin+Impact',
            'status' => 'active',
            'statusLabel' => 'Active',
            'featured' => true,
            'featuredLabel' => 'Featured',
            'displayOrder' => 5,
            'productCount' => 20,
            'provider' => 'Digiflazz',
            'targetLabel' => 'UID',
            'targetPlaceholder' => 'Contoh: 701234567',
            'targetHelper' => 'Masukkan UID akun Genshin Impact.',
            'serverRequired' => true,
            'serverLabel' => 'Server',
            'serverPlaceholder' => 'Pilih server',
            'serverHelper' => 'Pilih server akun: Asia, America, Europe, atau TW/HK/MO.',
            'maintenanceMode' => false,
            'maintenanceMessage' => '',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
        ],
        [
            'id' => 6,
            'gameId' => 'GME-2026-0006',
            'name' => 'Honkai: Star Rail',
            'slug' => 'honkai-star-rail',
            'category' => 'RPG',
            'categorySlug' => 'rpg',
            'description' => 'Top up Oneiric Shard dan Express Supply Pass.',
            'iconUrl' => 'https://placehold.co/320x320/4338ca/ffffff?text=HSR',
            'bannerUrl' => 'https://placehold.co/1200x420/4338ca/ffffff?text=Honkai+Star+Rail',
            'status' => 'active',
            'statusLabel' => 'Active',
            'featured' => false,
            'featuredLabel' => 'Regular',
            'displayOrder' => 6,
            'productCount' => 16,
            'provider' => 'Digiflazz',
            'targetLabel' => 'UID',
            'targetPlaceholder' => 'Contoh: 812345678',
            'targetHelper' => 'Masukkan UID akun Honkai: Star Rail.',
            'serverRequired' => true,
            'serverLabel' => 'Server',
            'serverPlaceholder' => 'Pilih server',
            'serverHelper' => 'Pilih server akun Honkai: Star Rail.',
            'maintenanceMode' => false,
            'maintenanceMessage' => '',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
        ],
        [
            'id' => 7,
            'gameId' => 'GME-2026-0007',
            'name' => 'Steam Wallet',
            'slug' => 'steam-wallet',
            'category' => 'Voucher',
            'categorySlug' => 'voucher',
            'description' => 'Voucher Steam Wallet regional Indonesia.',
            'iconUrl' => 'https://placehold.co/320x320/1e293b/ffffff?text=STEAM',
            'bannerUrl' => 'https://placehold.co/1200x420/1e293b/ffffff?text=Steam+Wallet',
            'status' => 'active',
            'statusLabel' => 'Active',
            'featured' => false,
            'featuredLabel' => 'Regular',
            'displayOrder' => 7,
            'productCount' => 8,
            'provider' => 'Manual',
            'targetLabel' => 'Email Penerima',
            'targetPlaceholder' => 'Contoh: customer@example.com',
            'targetHelper' => 'Voucher akan dikirim ke email pelanggan.',
            'serverRequired' => false,
            'serverLabel' => '-',
            'serverPlaceholder' => '-',
            'serverHelper' => '-',
            'maintenanceMode' => false,
            'maintenanceMessage' => '',
            'updatedAt' => '27 Mei 2026, 12:00 WIB',
        ],
        [
            'id' => 8,
            'gameId' => 'GME-2026-0008',
            'name' => 'Call of Duty Mobile',
            'slug' => 'call-of-duty-mobile',
            'category' => 'FPS',
            'categorySlug' => 'fps',
            'description' => 'Top up CP Call of Duty Mobile.',
            'iconUrl' => 'https://placehold.co/320x320/111827/ffffff?text=CODM',
            'bannerUrl' => 'https://placehold.co/1200x420/111827/ffffff?text=Call+of+Duty+Mobile',
            'status' => 'active',
            'statusLabel' => 'Active',
            'featured' => false,
            'featuredLabel' => 'Regular',
            'displayOrder' => 8,
            'productCount' => 22,
            'provider' => 'Digiflazz',
            'targetLabel' => 'Player ID',
            'targetPlaceholder' => 'Contoh: 674321908',
            'targetHelper' => 'Masukkan Player ID Call of Duty Mobile.',
            'serverRequired' => false,
            'serverLabel' => '-',
            'serverPlaceholder' => '-',
            'serverHelper' => '-',
            'maintenanceMode' => false,
            'maintenanceMessage' => '',
            'updatedAt' => '28 Mei 2026, 15:00 WIB',
        ],
    ];
@endphp

<section
    x-data="superadminGameManager(
        @js($games)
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
                Games Management
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Atur daftar game, kategori, banner, icon, format input pelanggan, featured game, dan urutan tampilan frontend.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="refreshGames()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Refresh Data

            </button>

            <button
                type="button"
                @click="exportGames()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Games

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
                    ✅ Game Catalog Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Atur Game Frontend

                    <span class="gradient-text block">
                        Tanpa Mengubah Coding
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Tentukan game unggulan, urutan tampil, icon, banner, dan konfigurasi input akun pelanggan melalui satu halaman.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[430px]">

                @foreach([
                    [
                        'title' => 'Total Games',
                        'value' => '24',
                        'icon' => '🎮',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Active Games',
                        'value' => '22',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Featured Games',
                        'value' => '6',
                        'icon' => '⭐',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Maintenance',
                        'value' => '2',
                        'icon' => '🛠️',
                        'class' => 'text-red-400',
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
                'title' => 'All Games',
                'value' => '24',
                'icon' => '🎮',
                'iconClass' => 'bg-violet-500/20 text-violet-300',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active',
                'value' => '22',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20 text-green-300',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '2',
                'icon' => '⛔',
                'iconClass' => 'bg-red-500/20 text-red-300',
                'valueClass' => 'text-red-400',
            ],
            [
                'title' => 'Featured',
                'value' => '6',
                'icon' => '⭐',
                'iconClass' => 'bg-yellow-500/20 text-yellow-300',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Categories',
                'value' => '6',
                'icon' => '🗂️',
                'iconClass' => 'bg-cyan-500/20 text-cyan-300',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Products',
                'value' => '428',
                'icon' => '💎',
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
                    Game Filters
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan pencarian dan filter untuk menemukan game tertentu.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="filteredGames().length"
                    class="font-black text-violet-400">
                </span>

                game preview.

            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div class="md:col-span-2">

                <label
                    for="game_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Game

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="game_search"
                        name="game_search"
                        x-model="filters.search"
                        type="text"
                        placeholder="Game ID, nama, slug, kategori, atau provider..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            {{-- Status --}}
            <div>

                <label
                    for="game_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="game_status"
                        name="game_status"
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

            {{-- Category --}}
            <div>

                <label
                    for="game_category"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Category

                </label>

                <div class="relative mt-2">

                    <select
                        id="game_category"
                        name="game_category"
                        x-model="filters.category"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Category
                        </option>

                        <option value="moba">
                            MOBA
                        </option>

                        <option value="battle-royale">
                            Battle Royale
                        </option>

                        <option value="fps">
                            FPS
                        </option>

                        <option value="rpg">
                            RPG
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

            {{-- Featured --}}
            <div>

                <label
                    for="featured_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Featured Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="featured_status"
                        name="featured_status"
                        x-model="filters.featured"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Game
                        </option>

                        <option value="featured">
                            Featured
                        </option>

                        <option value="regular">
                            Regular
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Maintenance --}}
            <div>

                <label
                    for="maintenance_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Maintenance

                </label>

                <div class="relative mt-2">

                    <select
                        id="maintenance_status"
                        name="maintenance_status"
                        x-model="filters.maintenance"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Kondisi
                        </option>

                        <option value="maintenance">
                            Maintenance
                        </option>

                        <option value="normal">
                            Normal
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
        GAME LIST
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Game Catalog
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    All Games
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Klik detail untuk memeriksa konfigurasi game.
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

            <table class="w-full min-w-[1380px]">

                <thead>

                    <tr class="border-b border-white/10 text-left text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-4 py-4 font-semibold">
                            Game
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Category
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Provider
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Products
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Display Order
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Featured
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Maintenance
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
                        x-for="game in paginatedGames()"
                        :key="game.id">

                        <tr class="border-b border-white/5 text-sm transition hover:bg-white/5">

                            <td class="px-4 py-4">

                                <div class="flex items-center gap-3">

                                    <img
                                        :src="game.iconUrl"
                                        :alt="game.name"
                                        class="h-12 w-12 shrink-0 rounded-2xl object-cover">

                                    <div class="min-w-0">

                                        <p
                                            x-text="game.name"
                                            class="font-black">
                                        </p>

                                        <p
                                            x-text="game.slug"
                                            class="mt-1 text-xs text-cyan-400">
                                        </p>

                                        <button
                                            type="button"
                                            @click="copyText(game.gameId, 'Game ID')"
                                            class="mt-2 text-xs font-black text-violet-400 transition hover:text-violet-300">

                                            <span x-text="game.gameId"></span>

                                            <span class="ml-1">
                                                📋
                                            </span>

                                        </button>

                                    </div>

                                </div>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="game.category"
                                    class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1 text-[10px] font-black text-cyan-300">
                                </span>

                            </td>

                            <td
                                x-text="game.provider"
                                class="px-4 py-4 font-bold">
                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="formatNumber(game.productCount)"
                                    class="font-black text-green-400">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="game.displayOrder"
                                    class="inline-flex h-9 min-w-9 items-center justify-center rounded-xl bg-white/5 px-3 text-xs font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="toggleFeatured(game)"
                                    :class="game.featured
                                        ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'
                                        : 'border-white/10 bg-white/5 text-gray-500'"
                                    class="rounded-xl border px-3 py-2 text-xs font-black transition hover:bg-white/10">

                                    <span x-text="game.featured ? '⭐ Featured' : 'Regular'"></span>

                                </button>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="game.maintenanceMode ? 'Maintenance' : 'Normal'"
                                    :class="maintenanceClass(game.maintenanceMode)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="game.statusLabel"
                                    :class="gameStatusClass(game.status)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="openDetailModal(game)"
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
                x-for="game in paginatedGames()"
                :key="game.id">

                <article class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 transition hover:bg-white/10">

                    <img
                        :src="game.bannerUrl"
                        :alt="game.name"
                        class="aspect-[16/6] w-full object-cover">

                    <div class="p-4">

                        <div class="flex items-start gap-3">

                            <img
                                :src="game.iconUrl"
                                :alt="game.name"
                                class="h-12 w-12 shrink-0 rounded-2xl object-cover">

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-start justify-between gap-2">

                                    <div class="min-w-0">

                                        <h3
                                            x-text="game.name"
                                            class="wrap-break-word font-black">
                                        </h3>

                                        <p
                                            x-text="game.category"
                                            class="mt-1 text-xs font-bold text-cyan-400">
                                        </p>

                                    </div>

                                    <span
                                        x-text="game.statusLabel"
                                        :class="gameStatusClass(game.status)"
                                        class="shrink-0 rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <button
                                    type="button"
                                    @click="copyText(game.gameId, 'Game ID')"
                                    class="mt-3 wrap-break-word text-left text-xs font-black text-violet-400 transition hover:text-violet-300">

                                    <span x-text="game.gameId"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3">

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Products
                                </p>

                                <p
                                    x-text="formatNumber(game.productCount)"
                                    class="mt-1 text-xs font-black text-green-400">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Display Order
                                </p>

                                <p
                                    x-text="game.displayOrder"
                                    class="mt-1 text-xs font-black text-violet-300">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Featured
                                </p>

                                <p
                                    x-text="game.featured ? 'Featured' : 'Regular'"
                                    class="mt-1 text-xs font-black text-yellow-300">
                                </p>

                            </article>

                            <article class="rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Maintenance
                                </p>

                                <p
                                    x-text="game.maintenanceMode ? 'Maintenance' : 'Normal'"
                                    class="mt-1 text-xs font-black text-cyan-300">
                                </p>

                            </article>

                        </div>

                        <div class="mt-3 grid grid-cols-1 gap-3 min-[420px]:grid-cols-2">

                            <button
                                type="button"
                                @click="toggleFeatured(game)"
                                :class="game.featured
                                    ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'
                                    : 'border-white/10 bg-white/5 text-gray-300'"
                                class="rounded-xl border px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                <span x-text="game.featured ? '⭐ Remove Featured' : '⭐ Set Featured'"></span>

                            </button>

                            <button
                                type="button"
                                @click="openDetailModal(game)"
                                class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Detail

                            </button>

                        </div>

                    </div>

                </article>

            </template>

        </div>

        {{-- Empty State --}}
        <div
            x-show="filteredGames().length === 0"
            x-cloak
            class="mt-6 rounded-4xl border border-white/10 bg-white/5 p-6 text-center sm:p-10">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                🔍
            </div>

            <h3 class="mt-5 text-xl font-black">
                Game Tidak Ditemukan
            </h3>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400">
                Gunakan kata kunci lain atau reset filter.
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
        GAME DETAIL MODAL
    ========================================================== --}}
    <div
        id="gameDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-6xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Game Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Game Detail
                    </h2>

                    <template x-if="selectedGame">

                        <button
                            type="button"
                            @click="copyText(selectedGame.gameId, 'Game ID')"
                            class="mt-3 wrap-break-word text-left text-sm font-black text-violet-300 transition hover:text-violet-200">

                            <span x-text="selectedGame.gameId"></span>

                            <span class="ml-1">
                                📋
                            </span>

                        </button>

                    </template>

                </div>

                <button
                    type="button"
                    onclick="closeModal('gameDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedGame">

                <div class="max-h-[74vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Banner --}}
                    <article class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">

                        <img
                            :src="selectedGame.bannerUrl"
                            :alt="selectedGame.name"
                            class="aspect-[16/5] w-full object-cover">

                        <div class="p-4 sm:p-5">

                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                                <div class="flex min-w-0 items-start gap-4">

                                    <img
                                        :src="selectedGame.iconUrl"
                                        :alt="selectedGame.name"
                                        class="h-16 w-16 shrink-0 rounded-3xl border border-white/10 object-cover">

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">

                                            <h3
                                                x-text="selectedGame.name"
                                                class="text-lg font-black sm:text-xl">
                                            </h3>

                                            <span
                                                x-text="selectedGame.statusLabel"
                                                :class="gameStatusClass(selectedGame.status)"
                                                class="rounded-full border px-3 py-1 text-[10px] font-black">
                                            </span>

                                            <span
                                                x-show="selectedGame.featured"
                                                class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-black text-yellow-300">

                                                ⭐ Featured

                                            </span>

                                        </div>

                                        <p
                                            x-text="selectedGame.description"
                                            class="mt-3 text-sm leading-relaxed text-gray-300">
                                        </p>

                                    </div>

                                </div>

                                <div class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4 lg:min-w-[220px]">

                                    <p class="text-xs text-gray-400">
                                        Total Products
                                    </p>

                                    <h3
                                        x-text="formatNumber(selectedGame.productCount)"
                                        class="mt-2 text-2xl font-black text-violet-300">
                                    </h3>

                                    <p class="mt-2 text-xs text-gray-500">
                                        Produk tersedia pada katalog.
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
                                        ['Game ID', selectedGame.gameId],
                                        ['Name', selectedGame.name],
                                        ['Slug', selectedGame.slug],
                                        ['Category', selectedGame.category],
                                        ['Provider', selectedGame.provider],
                                        ['Products', formatNumber(selectedGame.productCount)],
                                        ['Display Order', selectedGame.displayOrder],
                                        ['Updated At', selectedGame.updatedAt]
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

                        {{-- Target Form --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                                Checkout Target Form
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Target Label', selectedGame.targetLabel],
                                        ['Target Placeholder', selectedGame.targetPlaceholder],
                                        ['Target Helper', selectedGame.targetHelper],
                                        ['Server Required', selectedGame.serverRequired ? 'Yes' : 'No'],
                                        ['Server Label', selectedGame.serverLabel],
                                        ['Server Placeholder', selectedGame.serverPlaceholder],
                                        ['Server Helper', selectedGame.serverHelper]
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

                        {{-- Display Settings --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                                Display Settings
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Status', selectedGame.statusLabel],
                                        ['Featured', selectedGame.featured ? 'Featured' : 'Regular'],
                                        ['Maintenance', selectedGame.maintenanceMode ? 'Enabled' : 'Disabled'],
                                        ['Maintenance Message', selectedGame.maintenanceMessage || '-'],
                                        ['Icon URL', selectedGame.iconUrl],
                                        ['Banner URL', selectedGame.bannerUrl]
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

                    {{-- Actions --}}
                    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

                        <h3 class="font-black text-yellow-300">
                            Game Actions
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-300">
                            Gunakan tindakan berikut untuk mengatur tampilan game pada frontend.
                        </p>

                        <div class="mt-5 grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                            <button
                                type="button"
                                @click="openEditModal(selectedGame)"
                                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                ✏️ Edit Game

                            </button>

                            <button
                                type="button"
                                @click="toggleFeatured(selectedGame)"
                                :class="selectedGame.featured
                                    ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'
                                    : 'border-white/10 bg-white/5 text-gray-300'"
                                class="rounded-2xl border px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                                <span x-text="selectedGame.featured ? '⭐ Remove Featured' : '⭐ Set Featured'"></span>

                            </button>

                            <button
                                type="button"
                                @click="activateGame(selectedGame)"
                                :disabled="selectedGame.status === 'active'"
                                class="rounded-2xl border border-green-500/20 bg-green-500/10 px-5 py-3.5 text-sm font-bold text-green-300 transition hover:bg-green-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ✅ Activate

                            </button>

                            <button
                                type="button"
                                @click="deactivateGame(selectedGame)"
                                :disabled="selectedGame.status === 'inactive'"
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
        EDIT GAME MODAL
    ========================================================== --}}
    <div
        id="editGameModal"
        class="fixed inset-0 z-[110] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-cyan-500/20 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                        Game Configuration
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Game
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editGameModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedGame">

                <div class="max-h-[74vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Preview --}}
                    <article class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">

                        <img
                            :src="editForm.bannerUrl || defaultBanner"
                            alt="Banner Preview"
                            class="aspect-[16/5] w-full object-cover">

                        <div class="flex items-start gap-4 p-4">

                            <img
                                :src="editForm.iconUrl || defaultIcon"
                                alt="Icon Preview"
                                class="h-14 w-14 shrink-0 rounded-2xl object-cover">

                            <div class="min-w-0">

                                <h3
                                    x-text="editForm.name || 'Game Name'"
                                    class="font-black">
                                </h3>

                                <p
                                    x-text="editForm.category || 'Category'"
                                    class="mt-1 text-xs font-bold text-cyan-400">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Form --}}
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                        {{-- General --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                General Information
                            </h3>

                            <div class="mt-5 space-y-5">

                                <div>

                                    <label
                                        for="edit_game_name"
                                        class="block text-sm font-semibold text-gray-300">

                                        Game Name *

                                    </label>

                                    <input
                                        id="edit_game_name"
                                        name="edit_game_name"
                                        x-model="editForm.name"
                                        type="text"
                                        placeholder="Masukkan nama game"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_game_slug"
                                        class="block text-sm font-semibold text-gray-300">

                                        Slug *

                                    </label>

                                    <input
                                        id="edit_game_slug"
                                        name="edit_game_slug"
                                        x-model="editForm.slug"
                                        type="text"
                                        placeholder="contoh-game"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_game_category"
                                        class="block text-sm font-semibold text-gray-300">

                                        Category *

                                    </label>

                                    <div class="relative mt-3">

                                        <select
                                            id="edit_game_category"
                                            name="edit_game_category"
                                            x-model="editForm.categorySlug"
                                            @change="syncCategoryLabel()"
                                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                            <option value="moba">
                                                MOBA
                                            </option>

                                            <option value="battle-royale">
                                                Battle Royale
                                            </option>

                                            <option value="fps">
                                                FPS
                                            </option>

                                            <option value="rpg">
                                                RPG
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

                                <div>

                                    <label
                                        for="edit_game_description"
                                        class="block text-sm font-semibold text-gray-300">

                                        Description *

                                    </label>

                                    <textarea
                                        id="edit_game_description"
                                        name="edit_game_description"
                                        x-model="editForm.description"
                                        rows="4"
                                        placeholder="Masukkan deskripsi game"
                                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">
                                    </textarea>

                                </div>

                            </div>

                        </article>

                        {{-- Media & Display --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                Media & Display
                            </h3>

                            <div class="mt-5 space-y-5">

                                <div>

                                    <label
                                        for="edit_icon_url"
                                        class="block text-sm font-semibold text-gray-300">

                                        Icon URL *

                                    </label>

                                    <input
                                        id="edit_icon_url"
                                        name="edit_icon_url"
                                        x-model="editForm.iconUrl"
                                        type="text"
                                        placeholder="https://example.com/icon.webp"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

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

                                <div>

                                    <label
                                        for="edit_display_order"
                                        class="block text-sm font-semibold text-gray-300">

                                        Display Order *

                                    </label>

                                    <input
                                        id="edit_display_order"
                                        name="edit_display_order"
                                        x-model.number="editForm.displayOrder"
                                        type="number"
                                        min="1"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <button
                                    type="button"
                                    @click="editForm.featured = !editForm.featured"
                                    :class="editForm.featured
                                        ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'
                                        : 'border-white/10 bg-slate-950 text-gray-400'"
                                    class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                                    <span>
                                        ⭐ Featured Game
                                    </span>

                                    <span x-text="editForm.featured ? 'ON' : 'OFF'"></span>

                                </button>

                            </div>

                        </article>

                        {{-- Checkout Target --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                Checkout Target Form
                            </h3>

                            <div class="mt-5 space-y-5">

                                <div>

                                    <label
                                        for="edit_target_label"
                                        class="block text-sm font-semibold text-gray-300">

                                        Target Label *

                                    </label>

                                    <input
                                        id="edit_target_label"
                                        name="edit_target_label"
                                        x-model="editForm.targetLabel"
                                        type="text"
                                        placeholder="Contoh: User ID"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_target_placeholder"
                                        class="block text-sm font-semibold text-gray-300">

                                        Target Placeholder *

                                    </label>

                                    <input
                                        id="edit_target_placeholder"
                                        name="edit_target_placeholder"
                                        x-model="editForm.targetPlaceholder"
                                        type="text"
                                        placeholder="Contoh: 123456789"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div>

                                    <label
                                        for="edit_target_helper"
                                        class="block text-sm font-semibold text-gray-300">

                                        Target Helper Text *

                                    </label>

                                    <textarea
                                        id="edit_target_helper"
                                        name="edit_target_helper"
                                        x-model="editForm.targetHelper"
                                        rows="3"
                                        placeholder="Tambahkan petunjuk input"
                                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">
                                    </textarea>

                                </div>

                            </div>

                        </article>

                        {{-- Server & Maintenance --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <h3 class="font-black">
                                Server & Maintenance
                            </h3>

                            <div class="mt-5 space-y-5">

                                <button
                                    type="button"
                                    @click="editForm.serverRequired = !editForm.serverRequired"
                                    :class="editForm.serverRequired
                                        ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                        : 'border-white/10 bg-slate-950 text-gray-400'"
                                    class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                                    <span>
                                        🖥️ Require Server ID
                                    </span>

                                    <span x-text="editForm.serverRequired ? 'ON' : 'OFF'"></span>

                                </button>

                                <div x-show="editForm.serverRequired">

                                    <label
                                        for="edit_server_label"
                                        class="block text-sm font-semibold text-gray-300">

                                        Server Label *

                                    </label>

                                    <input
                                        id="edit_server_label"
                                        name="edit_server_label"
                                        x-model="editForm.serverLabel"
                                        type="text"
                                        placeholder="Contoh: Zone ID"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div x-show="editForm.serverRequired">

                                    <label
                                        for="edit_server_placeholder"
                                        class="block text-sm font-semibold text-gray-300">

                                        Server Placeholder *

                                    </label>

                                    <input
                                        id="edit_server_placeholder"
                                        name="edit_server_placeholder"
                                        x-model="editForm.serverPlaceholder"
                                        type="text"
                                        placeholder="Contoh: 1234"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                </div>

                                <div x-show="editForm.serverRequired">

                                    <label
                                        for="edit_server_helper"
                                        class="block text-sm font-semibold text-gray-300">

                                        Server Helper Text *

                                    </label>

                                    <textarea
                                        id="edit_server_helper"
                                        name="edit_server_helper"
                                        x-model="editForm.serverHelper"
                                        rows="3"
                                        placeholder="Tambahkan petunjuk server"
                                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">
                                    </textarea>

                                </div>

                                <button
                                    type="button"
                                    @click="editForm.maintenanceMode = !editForm.maintenanceMode"
                                    :class="editForm.maintenanceMode
                                        ? 'border-red-500/20 bg-red-500/10 text-red-300'
                                        : 'border-white/10 bg-slate-950 text-gray-400'"
                                    class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                                    <span>
                                        🛠️ Maintenance Mode
                                    </span>

                                    <span x-text="editForm.maintenanceMode ? 'ON' : 'OFF'"></span>

                                </button>

                                <div x-show="editForm.maintenanceMode">

                                    <label
                                        for="edit_maintenance_message"
                                        class="block text-sm font-semibold text-gray-300">

                                        Maintenance Message *

                                    </label>

                                    <textarea
                                        id="edit_maintenance_message"
                                        name="edit_maintenance_message"
                                        x-model="editForm.maintenanceMessage"
                                        rows="3"
                                        placeholder="Tambahkan pesan maintenance"
                                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">
                                    </textarea>

                                </div>

                            </div>

                        </article>

                    </div>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editGameModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveGameChanges()"
                    class="rounded-2xl bg-cyan-600 px-5 py-3.5 text-sm font-bold transition hover:bg-cyan-700">

                    Save Game Changes

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function superadminGameManager(initialGames)
    {
        return {
            games:
                structuredClone(initialGames),

            selectedGame:
                null,

            currentPage:
                1,

            perPage:
                5,

            defaultIcon:
                'https://placehold.co/320x320/312e81/ffffff?text=GAME',

            defaultBanner:
                'https://placehold.co/1200x420/312e81/ffffff?text=GAME+BANNER',

            filters: {
                search:
                    '',
                status:
                    'all',
                category:
                    'all',
                featured:
                    'all',
                maintenance:
                    'all',
            },

            editForm: {
                name:
                    '',
                slug:
                    '',
                category:
                    '',
                categorySlug:
                    '',
                description:
                    '',
                iconUrl:
                    '',
                bannerUrl:
                    '',
                displayOrder:
                    1,
                featured:
                    false,
                targetLabel:
                    '',
                targetPlaceholder:
                    '',
                targetHelper:
                    '',
                serverRequired:
                    false,
                serverLabel:
                    '',
                serverPlaceholder:
                    '',
                serverHelper:
                    '',
                maintenanceMode:
                    false,
                maintenanceMessage:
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

            filteredGames()
            {
                const keyword =
                    this.filters.search
                        .trim()
                        .toLowerCase();

                return this.games.filter((game) => {
                    const searchableContent = [
                        game.gameId,
                        game.name,
                        game.slug,
                        game.category,
                        game.provider,
                    ]
                        .join(' ')
                        .toLowerCase();

                    const matchesSearch =
                        keyword === '' ||
                        searchableContent.includes(keyword);

                    const matchesStatus =
                        this.filters.status === 'all' ||
                        game.status === this.filters.status;

                    const matchesCategory =
                        this.filters.category === 'all' ||
                        game.categorySlug === this.filters.category;

                    const matchesFeatured =
                        this.filters.featured === 'all' ||
                        (
                            this.filters.featured === 'featured' &&
                            game.featured
                        ) ||
                        (
                            this.filters.featured === 'regular' &&
                            !game.featured
                        );

                    const matchesMaintenance =
                        this.filters.maintenance === 'all' ||
                        (
                            this.filters.maintenance === 'maintenance' &&
                            game.maintenanceMode
                        ) ||
                        (
                            this.filters.maintenance === 'normal' &&
                            !game.maintenanceMode
                        );

                    return (
                        matchesSearch &&
                        matchesStatus &&
                        matchesCategory &&
                        matchesFeatured &&
                        matchesMaintenance
                    );
                });
            },

            paginatedGames()
            {
                const games =
                    this.filteredGames();

                const start =
                    (
                        this.currentPage -
                        1
                    ) *
                    this.perPage;

                return games.slice(
                    start,
                    start + this.perPage
                );
            },

            totalPages()
            {
                return Math.max(
                    Math.ceil(
                        this.filteredGames().length /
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
                    category:
                        'all',
                    featured:
                        'all',
                    maintenance:
                        'all',
                };

                this.resetPagination();

                showToast(
                    'info',
                    'Filter game berhasil direset.'
                );
            },

            gameStatusClass(status)
            {
                const classes = {
                    active:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    inactive:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.inactive;
            },

            maintenanceClass(enabled)
            {
                return enabled
                    ? 'border-red-500/20 bg-red-500/10 text-red-300'
                    : 'border-green-500/20 bg-green-500/10 text-green-300';
            },

            openDetailModal(game)
            {
                this.selectedGame =
                    game;

                openModal(
                    'gameDetailModal'
                );
            },

            openEditModal(game)
            {
                if (!game)
                {
                    return;
                }

                this.selectedGame =
                    game;

                this.editForm = {
                    name:
                        game.name,
                    slug:
                        game.slug,
                    category:
                        game.category,
                    categorySlug:
                        game.categorySlug,
                    description:
                        game.description,
                    iconUrl:
                        game.iconUrl,
                    bannerUrl:
                        game.bannerUrl,
                    displayOrder:
                        Number(game.displayOrder),
                    featured:
                        Boolean(game.featured),
                    targetLabel:
                        game.targetLabel,
                    targetPlaceholder:
                        game.targetPlaceholder,
                    targetHelper:
                        game.targetHelper,
                    serverRequired:
                        Boolean(game.serverRequired),
                    serverLabel:
                        game.serverLabel === '-' ? '' : game.serverLabel,
                    serverPlaceholder:
                        game.serverPlaceholder === '-' ? '' : game.serverPlaceholder,
                    serverHelper:
                        game.serverHelper === '-' ? '' : game.serverHelper,
                    maintenanceMode:
                        Boolean(game.maintenanceMode),
                    maintenanceMessage:
                        game.maintenanceMessage,
                };

                openModal(
                    'editGameModal'
                );
            },

            syncCategoryLabel()
            {
                const categories = {
                    moba:
                        'MOBA',
                    'battle-royale':
                        'Battle Royale',
                    fps:
                        'FPS',
                    rpg:
                        'RPG',
                    voucher:
                        'Voucher',
                };

                this.editForm.category =
                    categories[
                        this.editForm.categorySlug
                    ] ?? 'Other';
            },

            validateEditForm()
            {
                if (
                    this.editForm.name
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Game name wajib diisi.'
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
                    this.editForm.iconUrl
                        .trim() === '' ||
                    this.editForm.bannerUrl
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Icon URL dan banner URL wajib diisi.'
                    );

                    return false;
                }

                if (
                    Number(
                        this.editForm.displayOrder
                    ) < 1
                )
                {
                    showToast(
                        'warning',
                        'Display order minimal 1.'
                    );

                    return false;
                }

                if (
                    this.editForm.targetLabel
                        .trim() === '' ||
                    this.editForm.targetPlaceholder
                        .trim() === '' ||
                    this.editForm.targetHelper
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Konfigurasi target form wajib dilengkapi.'
                    );

                    return false;
                }

                if (
                    this.editForm.serverRequired &&
                    (
                        this.editForm.serverLabel
                            .trim() === '' ||
                        this.editForm.serverPlaceholder
                            .trim() === '' ||
                        this.editForm.serverHelper
                            .trim() === ''
                    )
                )
                {
                    showToast(
                        'warning',
                        'Konfigurasi server wajib dilengkapi ketika server ID diaktifkan.'
                    );

                    return false;
                }

                if (
                    this.editForm.maintenanceMode &&
                    this.editForm.maintenanceMessage
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Maintenance message wajib diisi.'
                    );

                    return false;
                }

                return true;
            },

            saveGameChanges()
            {
                if (
                    !this.selectedGame ||
                    !this.validateEditForm()
                )
                {
                    return;
                }

                this.selectedGame.name =
                    this.editForm.name
                        .trim();

                this.selectedGame.slug =
                    this.editForm.slug
                        .trim();

                this.selectedGame.category =
                    this.editForm.category;

                this.selectedGame.categorySlug =
                    this.editForm.categorySlug;

                this.selectedGame.description =
                    this.editForm.description
                        .trim();

                this.selectedGame.iconUrl =
                    this.editForm.iconUrl
                        .trim();

                this.selectedGame.bannerUrl =
                    this.editForm.bannerUrl
                        .trim();

                this.selectedGame.displayOrder =
                    Number(
                        this.editForm.displayOrder
                    );

                this.selectedGame.featured =
                    Boolean(
                        this.editForm.featured
                    );

                this.selectedGame.featuredLabel =
                    this.selectedGame.featured
                        ? 'Featured'
                        : 'Regular';

                this.selectedGame.targetLabel =
                    this.editForm.targetLabel
                        .trim();

                this.selectedGame.targetPlaceholder =
                    this.editForm.targetPlaceholder
                        .trim();

                this.selectedGame.targetHelper =
                    this.editForm.targetHelper
                        .trim();

                this.selectedGame.serverRequired =
                    Boolean(
                        this.editForm.serverRequired
                    );

                this.selectedGame.serverLabel =
                    this.selectedGame.serverRequired
                        ? this.editForm.serverLabel.trim()
                        : '-';

                this.selectedGame.serverPlaceholder =
                    this.selectedGame.serverRequired
                        ? this.editForm.serverPlaceholder.trim()
                        : '-';

                this.selectedGame.serverHelper =
                    this.selectedGame.serverRequired
                        ? this.editForm.serverHelper.trim()
                        : '-';

                this.selectedGame.maintenanceMode =
                    Boolean(
                        this.editForm.maintenanceMode
                    );

                this.selectedGame.maintenanceMessage =
                    this.selectedGame.maintenanceMode
                        ? this.editForm.maintenanceMessage.trim()
                        : '';

                this.selectedGame.updatedAt =
                    'Baru saja';

                closeModal(
                    'editGameModal'
                );

                showToast(
                    'success',
                    `${this.selectedGame.name} berhasil diperbarui sebagai preview UI.`
                );
            },

            toggleFeatured(game)
            {
                if (!game)
                {
                    return;
                }

                game.featured =
                    !game.featured;

                game.featuredLabel =
                    game.featured
                        ? 'Featured'
                        : 'Regular';

                showToast(
                    'success',
                    `${game.name} ${game.featured ? 'ditambahkan ke featured game' : 'dihapus dari featured game'}.`
                );
            },

            activateGame(game)
            {
                if (!game)
                {
                    return;
                }

                game.status =
                    'active';

                game.statusLabel =
                    'Active';

                showToast(
                    'success',
                    `${game.name} berhasil diaktifkan sebagai preview UI.`
                );
            },

            deactivateGame(game)
            {
                if (!game)
                {
                    return;
                }

                game.status =
                    'inactive';

                game.statusLabel =
                    'Inactive';

                showToast(
                    'success',
                    `${game.name} berhasil dinonaktifkan sebagai preview UI.`
                );
            },

            refreshGames()
            {
                showToast(
                    'success',
                    'Data game berhasil diperbarui sebagai preview UI.'
                );
            },

            exportGames()
            {
                showToast(
                    'success',
                    `${this.filteredGames().length} game akan diexport setelah backend report terhubung.`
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
