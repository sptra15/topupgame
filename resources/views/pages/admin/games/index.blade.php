@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE GAMES — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data dummy sementara untuk tahap penyelesaian UI/UX.
    | Data sebenarnya akan diambil dari database pada tahap backend.
    |
    */

    $games = [
        [
            'id' => 1,
            'slug' => 'mobile-legends',
            'name' => 'Mobile Legends',
            'publisher' => 'Moonton',
            'category' => 'MOBA',
            'categoryKey' => 'moba',
            'icon' => '⚔️',
            'gradient' => 'from-violet-600 via-indigo-800 to-slate-950',
            'description' => 'Top up Diamond Mobile Legends, Weekly Diamond Pass, dan berbagai produk lainnya.',
            'status' => 'active',
            'syncStatus' => 'synced',
            'totalProducts' => 42,
            'totalOrders' => 1248,
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'id' => 2,
            'slug' => 'free-fire',
            'name' => 'Free Fire',
            'publisher' => 'Garena',
            'category' => 'Battle Royale',
            'categoryKey' => 'battle-royale',
            'icon' => '🔥',
            'gradient' => 'from-red-600 via-orange-800 to-slate-950',
            'description' => 'Top up Diamond Free Fire dan membership dengan proses cepat.',
            'status' => 'active',
            'syncStatus' => 'synced',
            'totalProducts' => 28,
            'totalOrders' => 986,
            'updatedAt' => '28 Mei 2026, 15:18 WIB',
        ],
        [
            'id' => 3,
            'slug' => 'pubg-mobile',
            'name' => 'PUBG Mobile',
            'publisher' => 'Tencent Games',
            'category' => 'Battle Royale',
            'categoryKey' => 'battle-royale',
            'icon' => '🎯',
            'gradient' => 'from-yellow-600 via-amber-800 to-slate-950',
            'description' => 'Kelola produk UC dan Royale Pass PUBG Mobile.',
            'status' => 'active',
            'syncStatus' => 'synced',
            'totalProducts' => 18,
            'totalOrders' => 632,
            'updatedAt' => '28 Mei 2026, 15:12 WIB',
        ],
        [
            'id' => 4,
            'slug' => 'valorant',
            'name' => 'Valorant',
            'publisher' => 'Riot Games',
            'category' => 'FPS',
            'categoryKey' => 'fps',
            'icon' => '⚡',
            'gradient' => 'from-cyan-600 via-blue-800 to-slate-950',
            'description' => 'Kelola Valorant Points untuk pembelian skin dan bundle.',
            'status' => 'active',
            'syncStatus' => 'review',
            'totalProducts' => 12,
            'totalOrders' => 438,
            'updatedAt' => '28 Mei 2026, 14:56 WIB',
        ],
        [
            'id' => 5,
            'slug' => 'genshin-impact',
            'name' => 'Genshin Impact',
            'publisher' => 'HoYoverse',
            'category' => 'RPG',
            'categoryKey' => 'rpg',
            'icon' => '✨',
            'gradient' => 'from-blue-600 via-violet-800 to-slate-950',
            'description' => 'Kelola Genesis Crystals dan Blessing of the Welkin Moon.',
            'status' => 'active',
            'syncStatus' => 'review',
            'totalProducts' => 16,
            'totalOrders' => 352,
            'updatedAt' => '28 Mei 2026, 14:48 WIB',
        ],
        [
            'id' => 6,
            'slug' => 'honkai-star-rail',
            'name' => 'Honkai Star Rail',
            'publisher' => 'HoYoverse',
            'category' => 'RPG',
            'categoryKey' => 'rpg',
            'icon' => '🌌',
            'gradient' => 'from-fuchsia-600 via-violet-800 to-slate-950',
            'description' => 'Kelola Oneiric Shards dan Express Supply Pass.',
            'status' => 'active',
            'syncStatus' => 'synced',
            'totalProducts' => 14,
            'totalOrders' => 286,
            'updatedAt' => '28 Mei 2026, 14:32 WIB',
        ],
        [
            'id' => 7,
            'slug' => 'call-of-duty-mobile',
            'name' => 'Call of Duty Mobile',
            'publisher' => 'Activision',
            'category' => 'FPS',
            'categoryKey' => 'fps',
            'icon' => '💥',
            'gradient' => 'from-gray-600 via-slate-800 to-slate-950',
            'description' => 'Kelola COD Points dan Battle Pass Call of Duty Mobile.',
            'status' => 'inactive',
            'syncStatus' => 'offline',
            'totalProducts' => 10,
            'totalOrders' => 164,
            'updatedAt' => '28 Mei 2026, 13:25 WIB',
        ],
        [
            'id' => 8,
            'slug' => 'steam-wallet',
            'name' => 'Steam Wallet',
            'publisher' => 'Valve',
            'category' => 'Voucher',
            'categoryKey' => 'voucher',
            'icon' => '🎫',
            'gradient' => 'from-slate-600 via-blue-900 to-slate-950',
            'description' => 'Kelola voucher Steam Wallet untuk berbagai nominal.',
            'status' => 'inactive',
            'syncStatus' => 'offline',
            'totalProducts' => 8,
            'totalOrders' => 92,
            'updatedAt' => '28 Mei 2026, 13:10 WIB',
        ],
    ];
@endphp

<section
    x-data="{
        games: @js($games),

        search: '',
        category: 'all',
        status: 'all',
        syncStatus: 'all',

        selectedGame: null,

        newGame: {
            name: '',
            slug: '',
            publisher: '',
            category: '',
            categoryKey: '',
            icon: '🎮',
            gradient: 'from-violet-600 via-indigo-800 to-slate-950',
            description: '',
            status: 'active'
        },

        editGame: {
            id: null,
            name: '',
            slug: '',
            publisher: '',
            category: '',
            categoryKey: '',
            icon: '',
            gradient: '',
            description: '',
            status: 'active'
        },

        matches(game) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                game.name.toLowerCase().includes(keyword) ||
                game.slug.toLowerCase().includes(keyword) ||
                game.publisher.toLowerCase().includes(keyword);

            const matchesCategory =
                this.category === 'all' ||
                game.categoryKey === this.category;

            const matchesStatus =
                this.status === 'all' ||
                game.status === this.status;

            const matchesSync =
                this.syncStatus === 'all' ||
                game.syncStatus === this.syncStatus;

            return (
                matchesSearch &&
                matchesCategory &&
                matchesStatus &&
                matchesSync
            );
        },

        visibleCount() {
            return this.games.filter((game) => {
                return this.matches(game);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.category = 'all';
            this.status = 'all';
            this.syncStatus = 'all';

            showToast(
                'info',
                'Filter game berhasil direset.'
            );
        },

        statusLabel(status) {
            const labels = {
                active: 'Active',
                inactive: 'Inactive'
            };

            return labels[status] ?? status;
        },

        statusClass(status) {
            const classes = {
                active: 'border-green-500/20 bg-green-500/10 text-green-400',
                inactive: 'border-gray-500/20 bg-gray-500/10 text-gray-400'
            };

            return classes[status] ?? classes.inactive;
        },

        syncLabel(status) {
            const labels = {
                synced: 'Synced',
                review: 'Need Review',
                offline: 'Offline'
            };

            return labels[status] ?? status;
        },

        syncClass(status) {
            const classes = {
                synced: 'border-cyan-500/20 bg-cyan-500/10 text-cyan-400',
                review: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                offline: 'border-red-500/20 bg-red-500/10 text-red-400'
            };

            return classes[status] ?? classes.offline;
        },

        formatNumber(value) {
            return new Intl.NumberFormat('id-ID').format(value ?? 0);
        },

        slugify(value) {
            return String(value)
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        setNewCategory(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.newGame.categoryKey = event.target.value;
            this.newGame.category = option.dataset.label ?? '';
        },

        setEditCategory(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.editGame.categoryKey = event.target.value;
            this.editGame.category = option.dataset.label ?? '';
        },

        openAddModal() {
            this.newGame = {
                name: '',
                slug: '',
                publisher: '',
                category: '',
                categoryKey: '',
                icon: '🎮',
                gradient: 'from-violet-600 via-indigo-800 to-slate-950',
                description: '',
                status: 'active'
            };

            openModal('addGameModal');
        },

        autoFillSlug() {
            this.newGame.slug = this.slugify(this.newGame.name);
        },

        createGame() {
            if (
                this.newGame.name.trim() === '' ||
                this.newGame.slug.trim() === '' ||
                this.newGame.publisher.trim() === '' ||
                this.newGame.categoryKey === ''
            ) {
                showToast(
                    'warning',
                    'Lengkapi nama game, slug, publisher, dan kategori.'
                );

                return;
            }

            const slugExists = this.games.some((game) => {
                return game.slug === this.newGame.slug.trim();
            });

            if (slugExists) {
                showToast(
                    'warning',
                    'Slug game sudah digunakan. Gunakan slug yang berbeda.'
                );

                return;
            }

            const createdGame = {
                id: Date.now(),
                slug: this.slugify(this.newGame.slug),
                name: this.newGame.name.trim(),
                publisher: this.newGame.publisher.trim(),
                category: this.newGame.category,
                categoryKey: this.newGame.categoryKey,
                icon: this.newGame.icon.trim() || '🎮',
                gradient: this.newGame.gradient,
                description:
                    this.newGame.description.trim() ||
                    'Game baru belum memiliki deskripsi.',
                status: this.newGame.status,
                syncStatus: 'review',
                totalProducts: 0,
                totalOrders: 0,
                updatedAt: 'Baru saja'
            };

            this.games.unshift(createdGame);

            closeModal('addGameModal');

            showToast(
                'success',
                `Game ${createdGame.name} berhasil ditambahkan sebagai preview UI.`
            );
        },

        openDetail(game) {
            this.selectedGame = game;

            openModal('gameDetailModal');
        },

        openEdit(game) {
            this.selectedGame = game;

            this.editGame = {
                id: game.id,
                name: game.name,
                slug: game.slug,
                publisher: game.publisher,
                category: game.category,
                categoryKey: game.categoryKey,
                icon: game.icon,
                gradient: game.gradient,
                description: game.description,
                status: game.status
            };

            openModal('editGameModal');
        },

        saveEdit() {
            const game = this.games.find((item) => {
                return item.id === this.editGame.id;
            });

            if (!game) {
                return;
            }

            if (
                this.editGame.name.trim() === '' ||
                this.editGame.slug.trim() === '' ||
                this.editGame.publisher.trim() === '' ||
                this.editGame.categoryKey === ''
            ) {
                showToast(
                    'warning',
                    'Lengkapi seluruh data wajib sebelum menyimpan perubahan.'
                );

                return;
            }

            const normalizedSlug = this.slugify(this.editGame.slug);

            const slugExists = this.games.some((item) => {
                return (
                    item.slug === normalizedSlug &&
                    item.id !== this.editGame.id
                );
            });

            if (slugExists) {
                showToast(
                    'warning',
                    'Slug game sudah digunakan oleh game lainnya.'
                );

                return;
            }

            Object.assign(game, {
                name: this.editGame.name.trim(),
                slug: normalizedSlug,
                publisher: this.editGame.publisher.trim(),
                category: this.editGame.category,
                categoryKey: this.editGame.categoryKey,
                icon: this.editGame.icon.trim() || '🎮',
                gradient: this.editGame.gradient,
                description: this.editGame.description.trim(),
                status: this.editGame.status,
                syncStatus: 'review',
                updatedAt: 'Baru saja'
            });

            closeModal('editGameModal');

            showToast(
                'success',
                `Game ${game.name} berhasil diperbarui sebagai preview UI.`
            );
        },

        toggleStatus(game) {
            game.status =
                game.status === 'active'
                    ? 'inactive'
                    : 'active';

            showToast(
                'success',
                `Status ${game.name} diubah menjadi ${this.statusLabel(game.status)}.`
            );
        },

        syncGame(game) {
            game.syncStatus = 'synced';
            game.updatedAt = 'Baru saja';

            showToast(
                'success',
                `Katalog ${game.name} berhasil disinkronkan sebagai preview UI.`
            );
        },

        syncAllGames() {
            this.games.forEach((game) => {
                game.syncStatus = 'synced';
                game.updatedAt = 'Baru saja';
            });

            showToast(
                'success',
                'Sinkronisasi seluruh katalog game selesai sebagai preview UI.'
            );
        }
    }"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Catalog Management
            </p>

            <h1 class="mt-2 text-3xl font-black sm:text-4xl">
                Games
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola daftar game, publisher, kategori, status frontend, dan sinkronisasi katalog.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 sm:flex sm:flex-wrap">

            <a
                href="{{ route('admin.categories.index') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🏷️ Manage Categories

            </a>

            <button
                type="button"
                @click="syncAllGames()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🔄 Sync Catalog

            </button>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Game

            </button>

        </div>

    </div>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Games',
                'value' => '128',
                'icon' => '🎮',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active Games',
                'value' => '116',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '12',
                'icon' => '⏸️',
                'iconClass' => 'bg-gray-500/20',
                'valueClass' => 'text-gray-400',
            ],
            [
                'title' => 'Need Review',
                'value' => '8',
                'icon' => '⚠️',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Offline',
                'value' => '3',
                'icon' => '❌',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['iconClass'] }}">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                    {{ $stat['title'] }}
                </p>

                <h2 class="mt-2 text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                    {{ $stat['value'] }}
                </h2>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER PANEL
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Games
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Cari game dan kelompokkan berdasarkan kategori atau status.
                </p>

            </div>

            <p class="text-sm text-gray-400">
                Menampilkan
                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>
                game preview
            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_170px_170px_auto]">

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Cari Game
                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        x-model="search"
                        type="text"
                        placeholder="Nama game, slug, atau publisher..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Category
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="category"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Category</option>
                        <option value="moba">MOBA</option>
                        <option value="battle-royale">Battle Royale</option>
                        <option value="fps">FPS</option>
                        <option value="rpg">RPG</option>
                        <option value="voucher">Voucher</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Status
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Sync Status
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="syncStatus"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Sync</option>
                        <option value="synced">Synced</option>
                        <option value="review">Need Review</option>
                        <option value="offline">Offline</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        GAME CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="game in games"
            :key="game.id">

            <article
                x-show="matches(game)"
                x-transition.opacity.duration.200ms
                class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:border-violet-500/40">

                <div
                    :class="game.gradient"
                    class="relative overflow-hidden bg-linear-to-br p-5">

                    <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl">
                    </div>

                    <div class="relative flex items-start justify-between gap-4">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl">
                                <span x-text="game.icon"></span>
                            </div>

                            <div class="min-w-0">

                                <p
                                    x-text="game.publisher"
                                    class="truncate text-xs font-semibold text-white/70">
                                </p>

                                <h2
                                    x-text="game.name"
                                    class="mt-2 wrap-break-word text-xl font-black">
                                </h2>

                                <p
                                    x-text="game.category"
                                    class="mt-2 text-xs font-bold text-white/70">
                                </p>

                            </div>

                        </div>

                        <div class="hidden flex-col items-end gap-2 min-[440px]:flex">

                            <span
                                x-text="statusLabel(game.status)"
                                :class="statusClass(game.status)"
                                class="rounded-full border px-3 py-1 text-[10px] font-bold">
                            </span>

                            <span
                                x-text="syncLabel(game.syncStatus)"
                                :class="syncClass(game.syncStatus)"
                                class="rounded-full border px-3 py-1 text-[10px] font-bold">
                            </span>

                        </div>

                    </div>

                </div>

                <div class="p-4 sm:p-5">

                    <div class="flex flex-wrap gap-2 min-[440px]:hidden">

                        <span
                            x-text="statusLabel(game.status)"
                            :class="statusClass(game.status)"
                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                        </span>

                        <span
                            x-text="syncLabel(game.syncStatus)"
                            :class="syncClass(game.syncStatus)"
                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                        </span>

                    </div>

                    <p
                        x-text="game.description"
                        class="mt-3 text-sm leading-relaxed text-gray-400 min-[440px]:mt-0">
                    </p>

                    <div class="mt-4 grid grid-cols-3 gap-3">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Products
                            </p>

                            <h3
                                x-text="formatNumber(game.totalProducts)"
                                class="mt-1 text-sm font-black text-cyan-400">
                            </h3>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Orders
                            </p>

                            <h3
                                x-text="formatNumber(game.totalOrders)"
                                class="mt-1 text-sm font-black text-green-400">
                            </h3>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Updated
                            </p>

                            <h3
                                x-text="game.updatedAt"
                                class="mt-1 truncate text-xs font-black">
                            </h3>

                        </article>

                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 min-[440px]:grid-cols-4">

                        <button
                            type="button"
                            @click="openDetail(game)"
                            class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                            Detail

                        </button>

                        <button
                            type="button"
                            @click="openEdit(game)"
                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Edit

                        </button>

                        <button
                            type="button"
                            @click="toggleStatus(game)"
                            class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                            Toggle

                        </button>

                        <button
                            type="button"
                            @click="syncGame(game)"
                            class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2.5 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Sync

                        </button>

                    </div>

                </div>

            </article>

        </template>

    </div>

    {{-- =========================================================
        EMPTY STATE
    ========================================================== --}}
    <div
        x-show="visibleCount() === 0"
        x-cloak
        class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Game Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh game.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        ADD GAME MODAL
    ========================================================== --}}
    <div
        id="addGameModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Game Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Game
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addGameModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Nama Game *
                        </label>

                        <input
                            x-model="newGame.name"
                            @input="autoFillSlug()"
                            type="text"
                            placeholder="Contoh: Mobile Legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Slug *
                        </label>

                        <input
                            x-model="newGame.slug"
                            type="text"
                            placeholder="mobile-legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Publisher *
                        </label>

                        <input
                            x-model="newGame.publisher"
                            type="text"
                            placeholder="Contoh: Moonton"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Category *
                        </label>

                        <div class="relative mt-3">

                            <select
                                @change="setNewCategory($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="">Pilih Category</option>
                                <option value="moba" data-label="MOBA">MOBA</option>
                                <option value="battle-royale" data-label="Battle Royale">Battle Royale</option>
                                <option value="fps" data-label="FPS">FPS</option>
                                <option value="rpg" data-label="RPG">RPG</option>
                                <option value="voucher" data-label="Voucher">Voucher</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            x-model="newGame.icon"
                            type="text"
                            placeholder="🎮"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Status
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="newGame.status"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Deskripsi
                    </label>

                    <textarea
                        x-model="newGame.description"
                        rows="4"
                        placeholder="Tambahkan deskripsi game..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addGameModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createGame()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Game

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DETAIL GAME MODAL
    ========================================================== --}}
    <div
        id="gameDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <h2 class="text-xl font-black sm:text-2xl">
                    Detail Game
                </h2>

                <button
                    type="button"
                    onclick="closeModal('gameDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedGame">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article
                        :class="selectedGame.gradient"
                        class="rounded-3xl bg-linear-to-br p-5">

                        <div class="flex items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl">
                                <span x-text="selectedGame.icon"></span>
                            </div>

                            <div>

                                <p
                                    x-text="selectedGame.publisher"
                                    class="text-xs text-white/70">
                                </p>

                                <h3
                                    x-text="selectedGame.name"
                                    class="mt-2 text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedGame.description"
                                    class="mt-3 text-sm leading-relaxed text-white/75">
                                </p>

                            </div>

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

                        <template
                            x-for="item in [
                                ['Slug', selectedGame.slug],
                                ['Category', selectedGame.category],
                                ['Status', statusLabel(selectedGame.status)],
                                ['Sync Status', syncLabel(selectedGame.syncStatus)],
                                ['Total Products', formatNumber(selectedGame.totalProducts)],
                                ['Total Orders', formatNumber(selectedGame.totalOrders)]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h3
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h3>

                            </article>

                        </template>

                    </div>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('gameDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('gameDetailModal');
                        openEdit(selectedGame);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Game

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT GAME MODAL
    ========================================================== --}}
    <div
        id="editGameModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <h2 class="text-xl font-black sm:text-2xl">
                    Edit Game
                </h2>

                <button
                    type="button"
                    onclick="closeModal('editGameModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Nama Game *</label>
                        <input x-model="editGame.name" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Slug *</label>
                        <input x-model="editGame.slug" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Publisher *</label>
                        <input x-model="editGame.publisher" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Category *
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editGame.categoryKey"
                                @change="setEditCategory($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="moba" data-label="MOBA">MOBA</option>
                                <option value="battle-royale" data-label="Battle Royale">Battle Royale</option>
                                <option value="fps" data-label="FPS">FPS</option>
                                <option value="rpg" data-label="RPG">RPG</option>
                                <option value="voucher" data-label="Voucher">Voucher</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Icon Emoji</label>
                        <input x-model="editGame.icon" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Status
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editGame.status"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Deskripsi
                    </label>

                    <textarea
                        x-model="editGame.description"
                        rows="4"
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editGameModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveEdit()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</section>

@endsection
