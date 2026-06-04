@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE PRODUCT DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data ini masih dummy.
    | Pada tahap backend, data akan diambil dari database dan Digiflazz.
    |
    */

    $products = [
        [
            'id' => 1,
            'sku' => 'MLBB-005',
            'providerSku' => 'ML5',
            'name' => '5 Diamond',
            'game' => 'Mobile Legends',
            'gameKey' => 'mobile-legends',
            'category' => 'Diamond',
            'categoryKey' => 'diamond',
            'icon' => '⚔️',
            'iconClass' => 'bg-violet-500/20',

            'providerPrice' => 1450,
            'sellingPrice' => 1800,
            'memberPrice' => 1700,

            'status' => 'active',
            'syncStatus' => 'synced',
            'provider' => 'Digiflazz',

            'description' => 'Top up 5 Diamond Mobile Legends.',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'id' => 2,
            'sku' => 'MLBB-028',
            'providerSku' => 'ML28',
            'name' => '28 Diamond',
            'game' => 'Mobile Legends',
            'gameKey' => 'mobile-legends',
            'category' => 'Diamond',
            'categoryKey' => 'diamond',
            'icon' => '⚔️',
            'iconClass' => 'bg-violet-500/20',

            'providerPrice' => 7600,
            'sellingPrice' => 8500,
            'memberPrice' => 8200,

            'status' => 'active',
            'syncStatus' => 'synced',
            'provider' => 'Digiflazz',

            'description' => 'Top up 25 + 3 bonus Diamond Mobile Legends.',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'id' => 3,
            'sku' => 'MLBB-172',
            'providerSku' => 'ML172',
            'name' => '172 Diamond',
            'game' => 'Mobile Legends',
            'gameKey' => 'mobile-legends',
            'category' => 'Diamond',
            'categoryKey' => 'diamond',
            'icon' => '⚔️',
            'iconClass' => 'bg-violet-500/20',

            'providerPrice' => 42800,
            'sellingPrice' => 46500,
            'memberPrice' => 44900,

            'status' => 'active',
            'syncStatus' => 'synced',
            'provider' => 'Digiflazz',

            'description' => 'Top up 156 + 16 bonus Diamond Mobile Legends.',
            'updatedAt' => '28 Mei 2026, 15:18 WIB',
        ],
        [
            'id' => 4,
            'sku' => 'MLBB-WEEKLY',
            'providerSku' => 'MLWDP',
            'name' => 'Weekly Diamond Pass',
            'game' => 'Mobile Legends',
            'gameKey' => 'mobile-legends',
            'category' => 'Subscription',
            'categoryKey' => 'subscription',
            'icon' => '🎟️',
            'iconClass' => 'bg-yellow-500/20',

            'providerPrice' => 26750,
            'sellingPrice' => 28500,
            'memberPrice' => 27800,

            'status' => 'active',
            'syncStatus' => 'synced',
            'provider' => 'Digiflazz',

            'description' => 'Diamond Pass selama tujuh hari.',
            'updatedAt' => '28 Mei 2026, 15:15 WIB',
        ],
        [
            'id' => 5,
            'sku' => 'FF-070',
            'providerSku' => 'FF70',
            'name' => '70 Diamond',
            'game' => 'Free Fire',
            'gameKey' => 'free-fire',
            'category' => 'Diamond',
            'categoryKey' => 'diamond',
            'icon' => '🔥',
            'iconClass' => 'bg-red-500/20',

            'providerPrice' => 9200,
            'sellingPrice' => 10500,
            'memberPrice' => 9900,

            'status' => 'active',
            'syncStatus' => 'synced',
            'provider' => 'Digiflazz',

            'description' => 'Top up 70 Diamond Free Fire.',
            'updatedAt' => '28 Mei 2026, 15:14 WIB',
        ],
        [
            'id' => 6,
            'sku' => 'FF-355',
            'providerSku' => 'FF355',
            'name' => '355 Diamond',
            'game' => 'Free Fire',
            'gameKey' => 'free-fire',
            'category' => 'Diamond',
            'categoryKey' => 'diamond',
            'icon' => '🔥',
            'iconClass' => 'bg-red-500/20',

            'providerPrice' => 48700,
            'sellingPrice' => 52000,
            'memberPrice' => 50900,

            'status' => 'active',
            'syncStatus' => 'synced',
            'provider' => 'Digiflazz',

            'description' => 'Top up 355 Diamond Free Fire.',
            'updatedAt' => '28 Mei 2026, 15:12 WIB',
        ],
        [
            'id' => 7,
            'sku' => 'PUBG-325',
            'providerSku' => 'PUBG325',
            'name' => '325 UC',
            'game' => 'PUBG Mobile',
            'gameKey' => 'pubg-mobile',
            'category' => 'Currency',
            'categoryKey' => 'currency',
            'icon' => '🎯',
            'iconClass' => 'bg-yellow-500/20',

            'providerPrice' => 71500,
            'sellingPrice' => 75000,
            'memberPrice' => 73500,

            'status' => 'active',
            'syncStatus' => 'synced',
            'provider' => 'Digiflazz',

            'description' => 'Top up 325 UC PUBG Mobile.',
            'updatedAt' => '28 Mei 2026, 15:10 WIB',
        ],
        [
            'id' => 8,
            'sku' => 'VAL-475',
            'providerSku' => 'VAL475',
            'name' => '475 Valorant Points',
            'game' => 'Valorant',
            'gameKey' => 'valorant',
            'category' => 'Currency',
            'categoryKey' => 'currency',
            'icon' => '⚡',
            'iconClass' => 'bg-cyan-500/20',

            'providerPrice' => 53500,
            'sellingPrice' => 56000,
            'memberPrice' => 54900,

            'status' => 'active',
            'syncStatus' => 'review',
            'provider' => 'Digiflazz',

            'description' => 'Top up 475 Valorant Points.',
            'updatedAt' => '28 Mei 2026, 14:50 WIB',
        ],
        [
            'id' => 9,
            'sku' => 'GI-WELKIN',
            'providerSku' => 'GIWELKIN',
            'name' => 'Blessing of the Welkin Moon',
            'game' => 'Genshin Impact',
            'gameKey' => 'genshin-impact',
            'category' => 'Subscription',
            'categoryKey' => 'subscription',
            'icon' => '✨',
            'iconClass' => 'bg-blue-500/20',

            'providerPrice' => 65200,
            'sellingPrice' => 69000,
            'memberPrice' => 67500,

            'status' => 'active',
            'syncStatus' => 'review',
            'provider' => 'Digiflazz',

            'description' => 'Blessing of the Welkin Moon Genshin Impact.',
            'updatedAt' => '28 Mei 2026, 14:44 WIB',
        ],
        [
            'id' => 10,
            'sku' => 'STEAM-120',
            'providerSku' => 'STEAM120',
            'name' => 'Steam Wallet Rp 120.000',
            'game' => 'Steam Wallet',
            'gameKey' => 'steam-wallet',
            'category' => 'Voucher',
            'categoryKey' => 'voucher',
            'icon' => '🎫',
            'iconClass' => 'bg-slate-500/20',

            'providerPrice' => 123000,
            'sellingPrice' => 129000,
            'memberPrice' => 127000,

            'status' => 'inactive',
            'syncStatus' => 'offline',
            'provider' => 'Digiflazz',

            'description' => 'Voucher Steam Wallet Indonesia.',
            'updatedAt' => '28 Mei 2026, 13:10 WIB',
        ],
    ];
@endphp

<section
    x-data="{
        products: @js($products),

        search: '',
        game: 'all',
        category: 'all',
        status: 'all',
        syncStatus: 'all',

        selectedProduct: null,

        newProduct: {
            sku: '',
            providerSku: '',
            name: '',
            game: '',
            gameKey: '',
            category: '',
            categoryKey: '',
            providerPrice: '',
            sellingPrice: '',
            memberPrice: '',
            status: 'active',
            description: ''
        },

        editProduct: {
            id: null,
            sku: '',
            providerSku: '',
            name: '',
            game: '',
            gameKey: '',
            category: '',
            categoryKey: '',
            providerPrice: '',
            sellingPrice: '',
            memberPrice: '',
            status: 'active',
            description: ''
        },

        formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(Number(value) || 0);
        },

        margin(product) {
            return Math.max(
                Number(product.sellingPrice) - Number(product.providerPrice),
                0
            );
        },

        memberMargin(product) {
            return Math.max(
                Number(product.memberPrice) - Number(product.providerPrice),
                0
            );
        },

        marginPercentage(product) {
            const providerPrice = Number(product.providerPrice) || 0;

            if (providerPrice === 0) {
                return 0;
            }

            return Math.round(
                (this.margin(product) / providerPrice) * 100
            );
        },

        matches(product) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                product.name.toLowerCase().includes(keyword) ||
                product.sku.toLowerCase().includes(keyword) ||
                product.providerSku.toLowerCase().includes(keyword) ||
                product.game.toLowerCase().includes(keyword);

            const matchesGame =
                this.game === 'all' ||
                product.gameKey === this.game;

            const matchesCategory =
                this.category === 'all' ||
                product.categoryKey === this.category;

            const matchesStatus =
                this.status === 'all' ||
                product.status === this.status;

            const matchesSync =
                this.syncStatus === 'all' ||
                product.syncStatus === this.syncStatus;

            return (
                matchesSearch &&
                matchesGame &&
                matchesCategory &&
                matchesStatus &&
                matchesSync
            );
        },

        visibleCount() {
            return this.products.filter((product) => {
                return this.matches(product);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.game = 'all';
            this.category = 'all';
            this.status = 'all';
            this.syncStatus = 'all';

            showToast(
                'info',
                'Filter produk berhasil direset.'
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

        gameIcon(gameKey) {
            const icons = {
                'mobile-legends': '⚔️',
                'free-fire': '🔥',
                'pubg-mobile': '🎯',
                'valorant': '⚡',
                'genshin-impact': '✨',
                'steam-wallet': '🎫'
            };

            return icons[gameKey] ?? '🎮';
        },

        gameIconClass(gameKey) {
            const classes = {
                'mobile-legends': 'bg-violet-500/20',
                'free-fire': 'bg-red-500/20',
                'pubg-mobile': 'bg-yellow-500/20',
                'valorant': 'bg-cyan-500/20',
                'genshin-impact': 'bg-blue-500/20',
                'steam-wallet': 'bg-slate-500/20'
            };

            return classes[gameKey] ?? 'bg-violet-500/20';
        },

        openAddModal() {
            this.newProduct = {
                sku: '',
                providerSku: '',
                name: '',
                game: '',
                gameKey: '',
                category: '',
                categoryKey: '',
                providerPrice: '',
                sellingPrice: '',
                memberPrice: '',
                status: 'active',
                description: ''
            };

            openModal('addProductModal');
        },

        setNewGame(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.newProduct.gameKey = event.target.value;
            this.newProduct.game = option.dataset.label ?? '';
        },

        setNewCategory(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.newProduct.categoryKey = event.target.value;
            this.newProduct.category = option.dataset.label ?? '';
        },

        createProduct() {
            if (
                this.newProduct.sku.trim() === '' ||
                this.newProduct.name.trim() === '' ||
                this.newProduct.gameKey === '' ||
                this.newProduct.categoryKey === ''
            ) {
                showToast(
                    'warning',
                    'Lengkapi SKU, nama produk, game, dan kategori.'
                );

                return;
            }

            if (
                Number(this.newProduct.providerPrice) <= 0 ||
                Number(this.newProduct.sellingPrice) <= 0
            ) {
                showToast(
                    'warning',
                    'Harga provider dan harga jual harus lebih dari nol.'
                );

                return;
            }

            if (
                Number(this.newProduct.sellingPrice) <
                Number(this.newProduct.providerPrice)
            ) {
                showToast(
                    'warning',
                    'Harga jual tidak boleh lebih kecil dari harga provider.'
                );

                return;
            }

            const createdProduct = {
                id: Date.now(),
                sku: this.newProduct.sku.trim().toUpperCase(),
                providerSku:
                    this.newProduct.providerSku.trim().toUpperCase() || '-',
                name: this.newProduct.name.trim(),
                game: this.newProduct.game,
                gameKey: this.newProduct.gameKey,
                category: this.newProduct.category,
                categoryKey: this.newProduct.categoryKey,
                icon: this.gameIcon(this.newProduct.gameKey),
                iconClass: this.gameIconClass(this.newProduct.gameKey),
                providerPrice: Number(this.newProduct.providerPrice),
                sellingPrice: Number(this.newProduct.sellingPrice),
                memberPrice:
                    Number(this.newProduct.memberPrice) ||
                    Number(this.newProduct.sellingPrice),
                status: this.newProduct.status,
                syncStatus: 'review',
                provider: 'Manual',
                description:
                    this.newProduct.description.trim() ||
                    'Produk manual baru.',
                updatedAt: 'Baru saja'
            };

            this.products.unshift(createdProduct);

            closeModal('addProductModal');

            showToast(
                'success',
                `Produk ${createdProduct.name} berhasil ditambahkan sebagai preview UI.`
            );
        },

        openDetail(product) {
            this.selectedProduct = product;

            openModal('productDetailModal');
        },

        openEdit(product) {
            this.selectedProduct = product;

            this.editProduct = {
                id: product.id,
                sku: product.sku,
                providerSku: product.providerSku,
                name: product.name,
                game: product.game,
                gameKey: product.gameKey,
                category: product.category,
                categoryKey: product.categoryKey,
                providerPrice: product.providerPrice,
                sellingPrice: product.sellingPrice,
                memberPrice: product.memberPrice,
                status: product.status,
                description: product.description
            };

            openModal('editProductModal');
        },

        setEditGame(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.editProduct.gameKey = event.target.value;
            this.editProduct.game = option.dataset.label ?? '';
        },

        setEditCategory(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.editProduct.categoryKey = event.target.value;
            this.editProduct.category = option.dataset.label ?? '';
        },

        saveEdit() {
            const product = this.products.find((item) => {
                return item.id === this.editProduct.id;
            });

            if (!product) {
                return;
            }

            if (
                this.editProduct.sku.trim() === '' ||
                this.editProduct.name.trim() === ''
            ) {
                showToast(
                    'warning',
                    'SKU dan nama produk wajib diisi.'
                );

                return;
            }

            if (
                Number(this.editProduct.sellingPrice) <
                Number(this.editProduct.providerPrice)
            ) {
                showToast(
                    'warning',
                    'Harga jual tidak boleh lebih kecil dari harga provider.'
                );

                return;
            }

            Object.assign(product, {
                sku: this.editProduct.sku.trim().toUpperCase(),
                providerSku:
                    this.editProduct.providerSku.trim().toUpperCase() || '-',
                name: this.editProduct.name.trim(),
                game: this.editProduct.game,
                gameKey: this.editProduct.gameKey,
                category: this.editProduct.category,
                categoryKey: this.editProduct.categoryKey,
                icon: this.gameIcon(this.editProduct.gameKey),
                iconClass: this.gameIconClass(this.editProduct.gameKey),
                providerPrice: Number(this.editProduct.providerPrice),
                sellingPrice: Number(this.editProduct.sellingPrice),
                memberPrice:
                    Number(this.editProduct.memberPrice) ||
                    Number(this.editProduct.sellingPrice),
                status: this.editProduct.status,
                description: this.editProduct.description.trim(),
                syncStatus: 'review',
                updatedAt: 'Baru saja'
            });

            closeModal('editProductModal');

            showToast(
                'success',
                `Produk ${product.name} berhasil diperbarui sebagai preview UI.`
            );
        },

        toggleStatus(product) {
            product.status =
                product.status === 'active'
                    ? 'inactive'
                    : 'active';

            showToast(
                'success',
                `Status ${product.name} diubah menjadi ${this.statusLabel(product.status)}.`
            );
        },

        syncProduct(product) {
            product.syncStatus = 'synced';
            product.provider = 'Digiflazz';
            product.updatedAt = 'Baru saja';

            showToast(
                'success',
                `${product.name} berhasil disinkronkan sebagai preview UI.`
            );
        },

        syncAllProducts() {
            this.products.forEach((product) => {
                if (product.provider !== 'Manual') {
                    product.syncStatus = 'synced';
                    product.updatedAt = 'Baru saja';
                }
            });

            showToast(
                'success',
                'Sinkronisasi seluruh produk Digiflazz selesai sebagai preview UI.'
            );
        },

        exportProducts() {
            showToast(
                'success',
                'Export produk akan menghasilkan file setelah backend terhubung.'
            );
        }
    }"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Catalog Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Products
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola produk top up, harga provider, harga jual, margin, status, dan sinkronisasi Digiflazz.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="syncAllProducts()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🔄 Sync Digiflazz

            </button>

            <button
                type="button"
                @click="exportProducts()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📥 Export Products

            </button>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Produk

            </button>

        </div>

    </div>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Products',
                'value' => '1.248',
                'icon' => '📦',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active Products',
                'value' => '1.182',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '66',
                'icon' => '⏸️',
                'iconClass' => 'bg-gray-500/20',
                'valueClass' => 'text-gray-400',
            ],
            [
                'title' => 'Need Review',
                'value' => '12',
                'icon' => '⚠️',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Provider Offline',
                'value' => '3',
                'icon' => '❌',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex items-start justify-between gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['iconClass'] }}">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[10px] font-bold text-gray-400">
                        Live
                    </span>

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
                    Filter Products
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari dan kelompokkan produk sesuai kebutuhan pengelolaan katalog.
                </p>

            </div>

            <p class="text-sm text-gray-400">
                Menampilkan
                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>
                produk preview
            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_170px_150px_170px_auto]">

            {{-- Search --}}
            <div>

                <label
                    for="product_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Produk

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sm">
                        🔍
                    </div>

                    <input
                        id="product_search"
                        name="product_search"
                        x-model="search"
                        type="text"
                        placeholder="Nama produk, SKU, atau game..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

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
                        x-model="game"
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

                        <option value="pubg-mobile">
                            PUBG Mobile
                        </option>

                        <option value="valorant">
                            Valorant
                        </option>

                        <option value="genshin-impact">
                            Genshin Impact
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
                        x-model="category"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Category
                        </option>

                        <option value="diamond">
                            Diamond
                        </option>

                        <option value="currency">
                            Currency
                        </option>

                        <option value="subscription">
                            Subscription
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

            {{-- Status --}}
            <div>

                <label
                    for="product_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="product_status"
                        name="product_status"
                        x-model="status"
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

            {{-- Sync --}}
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
                        x-model="syncStatus"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Sync
                        </option>

                        <option value="synced">
                            Synced
                        </option>

                        <option value="review">
                            Need Review
                        </option>

                        <option value="offline">
                            Offline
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
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        PRODUCT CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="product in products"
            :key="product.id">

            <article
                x-show="matches(product)"
                x-transition.opacity.duration.200ms
                class="min-w-0 rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex flex-col gap-5">

                    {{-- Top --}}
                    <div class="flex flex-col gap-4 min-[520px]:flex-row min-[520px]:items-start min-[520px]:justify-between">

                        {{-- Identity --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="product.iconClass"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                                <span x-text="product.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2
                                        x-text="product.name"
                                        class="wrap-break-word text-lg font-black">
                                    </h2>

                                    <span
                                        x-text="statusLabel(product.status)"
                                        :class="statusClass(product.status)"
                                        class="inline-flex rounded-full border px-3 py-1 text-[10px] font-bold sm:text-xs">
                                    </span>

                                    <span
                                        x-text="syncLabel(product.syncStatus)"
                                        :class="syncClass(product.syncStatus)"
                                        class="inline-flex rounded-full border px-3 py-1 text-[10px] font-bold sm:text-xs">
                                    </span>

                                </div>

                                <p
                                    x-text="product.game"
                                    class="mt-2 text-sm font-bold text-violet-400">
                                </p>

                                <p class="mt-2 text-xs text-gray-500">
                                    SKU:
                                    <span
                                        x-text="product.sku"
                                        class="font-bold text-gray-300">
                                    </span>
                                </p>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-4">

                            <button
                                type="button"
                                @click="openDetail(product)"
                                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="openEdit(product)"
                                class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                Edit

                            </button>

                            <button
                                type="button"
                                @click="toggleStatus(product)"
                                class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                Toggle

                            </button>

                            <button
                                type="button"
                                @click="syncProduct(product)"
                                class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2.5 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Sync

                            </button>

                        </div>

                    </div>

                    {{-- Product Metadata --}}
                    <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-4 sm:grid-cols-3">

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Provider Price
                            </p>

                            <p
                                x-text="formatRupiah(product.providerPrice)"
                                class="mt-1 truncate text-xs font-black sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Selling Price
                            </p>

                            <p
                                x-text="formatRupiah(product.sellingPrice)"
                                class="mt-1 truncate text-xs font-black text-violet-400 sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Member Price
                            </p>

                            <p
                                x-text="formatRupiah(product.memberPrice)"
                                class="mt-1 truncate text-xs font-black text-yellow-400 sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Margin
                            </p>

                            <p
                                x-text="formatRupiah(margin(product))"
                                class="mt-1 truncate text-xs font-black text-green-400 sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Margin %
                            </p>

                            <p
                                x-text="`${marginPercentage(product)}%`"
                                class="mt-1 truncate text-xs font-black text-green-400 sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Updated
                            </p>

                            <p
                                x-text="product.updatedAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </div>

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
            Produk Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh produk.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        PAGINATION PREVIEW
    ========================================================== --}}
    <div
        x-show="visibleCount() > 0"
        class="flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

        <p class="text-sm text-gray-400">
            Menampilkan
            <span
                x-text="visibleCount()"
                class="font-black text-white">
            </span>
            produk preview.
        </p>

        <div class="flex flex-wrap items-center gap-2">

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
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
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                2

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                Next →

            </button>

        </div>

    </div>

    {{-- =========================================================
        ADD PRODUCT MODAL
    ========================================================== --}}
    <div
        id="addProductModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                        Product Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Produk
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addProductModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            SKU Internal *
                        </label>

                        <input
                            x-model="newProduct.sku"
                            type="text"
                            placeholder="Contoh: MLBB-172"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            SKU Provider
                        </label>

                        <input
                            x-model="newProduct.providerSku"
                            type="text"
                            placeholder="Contoh: ML172"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Nama Produk *
                        </label>

                        <input
                            x-model="newProduct.name"
                            type="text"
                            placeholder="Contoh: 172 Diamond"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Game *
                        </label>

                        <div class="relative mt-3">

                            <select
                                @change="setNewGame($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="">
                                    Pilih Game
                                </option>

                                <option value="mobile-legends" data-label="Mobile Legends">
                                    Mobile Legends
                                </option>

                                <option value="free-fire" data-label="Free Fire">
                                    Free Fire
                                </option>

                                <option value="pubg-mobile" data-label="PUBG Mobile">
                                    PUBG Mobile
                                </option>

                                <option value="valorant" data-label="Valorant">
                                    Valorant
                                </option>

                                <option value="genshin-impact" data-label="Genshin Impact">
                                    Genshin Impact
                                </option>

                                <option value="steam-wallet" data-label="Steam Wallet">
                                    Steam Wallet
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Kategori *
                        </label>

                        <div class="relative mt-3">

                            <select
                                @change="setNewCategory($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="">
                                    Pilih Kategori
                                </option>

                                <option value="diamond" data-label="Diamond">
                                    Diamond
                                </option>

                                <option value="currency" data-label="Currency">
                                    Currency
                                </option>

                                <option value="subscription" data-label="Subscription">
                                    Subscription
                                </option>

                                <option value="voucher" data-label="Voucher">
                                    Voucher
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Price --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Harga Provider *
                        </label>

                        <input
                            x-model="newProduct.providerPrice"
                            type="number"
                            min="0"
                            placeholder="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Harga Jual *
                        </label>

                        <input
                            x-model="newProduct.sellingPrice"
                            type="number"
                            min="0"
                            placeholder="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Harga Member
                        </label>

                        <input
                            x-model="newProduct.memberPrice"
                            type="number"
                            min="0"
                            placeholder="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

                {{-- Margin Preview --}}
                <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                    <p class="text-xs font-semibold text-green-300">
                        Margin Preview
                    </p>

                    <h3
                        x-text="formatRupiah(
                            Math.max(
                                Number(newProduct.sellingPrice || 0) -
                                Number(newProduct.providerPrice || 0),
                                0
                            )
                        )"
                        class="mt-2 text-xl font-black text-green-400">
                    </h3>

                </article>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Deskripsi Produk
                    </label>

                    <textarea
                        x-model="newProduct.description"
                        rows="4"
                        placeholder="Tambahkan deskripsi produk..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

            </div>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addProductModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createProduct()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Produk

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DETAIL PRODUCT MODAL
    ========================================================== --}}
    <div
        id="productDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                        Product Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Produk
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('productDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedProduct">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex items-start gap-4">

                            <div
                                :class="selectedProduct.iconClass"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                                <span x-text="selectedProduct.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <p
                                    x-text="selectedProduct.game"
                                    class="text-xs font-semibold text-violet-300">
                                </p>

                                <h3
                                    x-text="selectedProduct.name"
                                    class="mt-2 wrap-break-word text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedProduct.description"
                                    class="mt-2 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

                        <template
                            x-for="item in [
                                ['SKU Internal', selectedProduct.sku],
                                ['SKU Provider', selectedProduct.providerSku],
                                ['Provider', selectedProduct.provider],
                                ['Kategori', selectedProduct.category],
                                ['Status', statusLabel(selectedProduct.status)],
                                ['Sync Status', syncLabel(selectedProduct.syncStatus)]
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

                    <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                        <h3 class="font-black text-green-300">
                            Price & Margin
                        </h3>

                        <div class="mt-4 space-y-3 text-sm">

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-gray-400">Harga Provider</span>
                                <span x-text="formatRupiah(selectedProduct.providerPrice)" class="font-bold"></span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-gray-400">Harga Jual</span>
                                <span x-text="formatRupiah(selectedProduct.sellingPrice)" class="font-bold"></span>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-gray-400">Harga Member</span>
                                <span x-text="formatRupiah(selectedProduct.memberPrice)" class="font-bold"></span>
                            </div>

                            <div class="border-t border-green-500/20 pt-3">

                                <div class="flex items-center justify-between gap-4">

                                    <span class="font-black">
                                        Margin
                                    </span>

                                    <span
                                        x-text="formatRupiah(margin(selectedProduct))"
                                        class="text-lg font-black text-green-400">
                                    </span>

                                </div>

                            </div>

                        </div>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('productDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('productDetailModal');
                        openEdit(selectedProduct);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Produk

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT PRODUCT MODAL
    ========================================================== --}}
    <div
        id="editProductModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                        Product Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Produk
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editProductModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            SKU Internal *
                        </label>

                        <input
                            x-model="editProduct.sku"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            SKU Provider
                        </label>

                        <input
                            x-model="editProduct.providerSku"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Nama Produk *
                        </label>

                        <input
                            x-model="editProduct.name"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Game
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editProduct.gameKey"
                                @change="setEditGame($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="mobile-legends" data-label="Mobile Legends">Mobile Legends</option>
                                <option value="free-fire" data-label="Free Fire">Free Fire</option>
                                <option value="pubg-mobile" data-label="PUBG Mobile">PUBG Mobile</option>
                                <option value="valorant" data-label="Valorant">Valorant</option>
                                <option value="genshin-impact" data-label="Genshin Impact">Genshin Impact</option>
                                <option value="steam-wallet" data-label="Steam Wallet">Steam Wallet</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Kategori
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editProduct.categoryKey"
                                @change="setEditCategory($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="diamond" data-label="Diamond">Diamond</option>
                                <option value="currency" data-label="Currency">Currency</option>
                                <option value="subscription" data-label="Subscription">Subscription</option>
                                <option value="voucher" data-label="Voucher">Voucher</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Harga Provider</label>
                        <input x-model="editProduct.providerPrice" type="number" min="0" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Harga Jual</label>
                        <input x-model="editProduct.sellingPrice" type="number" min="0" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Harga Member</label>
                        <input x-model="editProduct.memberPrice" type="number" min="0" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                </div>

                <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                    <p class="text-xs font-semibold text-green-300">
                        Margin Preview
                    </p>

                    <h3
                        x-text="formatRupiah(
                            Math.max(
                                Number(editProduct.sellingPrice || 0) -
                                Number(editProduct.providerPrice || 0),
                                0
                            )
                        )"
                        class="mt-2 text-xl font-black text-green-400">
                    </h3>

                </article>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Deskripsi Produk
                    </label>

                    <textarea
                        x-model="editProduct.description"
                        rows="4"
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editProductModal')"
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
