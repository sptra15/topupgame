@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE BLOG & NEWS DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data berikut masih berupa dummy untuk tahap penyelesaian UI/UX.
    | Pada tahap backend, data akan diambil dari tabel blogs dan blog_categories.
    |
    */

    $articles = [
        [
            'id' => 1,
            'title' => 'Cara Top Up Mobile Legends dengan Cepat dan Aman',
            'slug' => 'cara-top-up-mobile-legends-dengan-cepat-dan-aman',
            'excerpt' => 'Panduan lengkap melakukan top up Mobile Legends secara cepat menggunakan berbagai metode pembayaran.',
            'content' => 'Top up Mobile Legends kini dapat dilakukan dengan sangat mudah. Pilih nominal diamond, masukkan User ID dan Zone ID, lalu pilih metode pembayaran yang tersedia. Pastikan seluruh data yang dimasukkan sudah benar sebelum menyelesaikan transaksi.',
            'type' => 'tutorial',
            'typeLabel' => 'Tutorial',
            'category' => 'Game Guide',
            'categoryKey' => 'game-guide',
            'author' => 'Admin Content',
            'status' => 'published',
            'thumbnail' => 'https://placehold.co/1200x675/4c1d95/ffffff?text=Mobile+Legends+Guide',
            'publishedAt' => '28 Mei 2026, 14:20 WIB',
            'scheduledAt' => '',
            'createdAt' => '28 Mei 2026, 10:00 WIB',
            'updatedAt' => '28 Mei 2026, 14:20 WIB',
            'views' => 2486,
            'readingTime' => 5,
            'featured' => true,
            'seoTitle' => 'Cara Top Up Mobile Legends Cepat dan Aman | TOPUPGAME',
            'seoDescription' => 'Pelajari cara top up Mobile Legends dengan mudah, aman, dan cepat menggunakan berbagai metode pembayaran.',
            'keywords' => 'top up mobile legends, diamond ml, mobile legends murah',
        ],
        [
            'id' => 2,
            'title' => 'Promo Cashback Free Fire Hingga 30%',
            'slug' => 'promo-cashback-free-fire-hingga-30-persen',
            'excerpt' => 'Nikmati cashback khusus top up Free Fire selama periode promo terbatas.',
            'content' => 'Dapatkan cashback hingga 30% untuk setiap pembelian produk Free Fire tertentu. Promo tersedia selama kuota masih ada. Gunakan kode voucher FFCASH30 pada halaman checkout.',
            'type' => 'promo',
            'typeLabel' => 'Promo',
            'category' => 'Promotions',
            'categoryKey' => 'promotions',
            'author' => 'Admin Marketing',
            'status' => 'published',
            'thumbnail' => 'https://placehold.co/1200x675/9a3412/ffffff?text=Free+Fire+Cashback',
            'publishedAt' => '28 Mei 2026, 12:10 WIB',
            'scheduledAt' => '',
            'createdAt' => '28 Mei 2026, 09:00 WIB',
            'updatedAt' => '28 Mei 2026, 12:10 WIB',
            'views' => 1842,
            'readingTime' => 3,
            'featured' => true,
            'seoTitle' => 'Promo Cashback Free Fire Hingga 30% | TOPUPGAME',
            'seoDescription' => 'Dapatkan cashback top up Free Fire hingga 30% menggunakan kode voucher khusus.',
            'keywords' => 'promo free fire, cashback free fire, diamond ff murah',
        ],
        [
            'id' => 3,
            'title' => 'Jadwal Maintenance Sistem Pembayaran',
            'slug' => 'jadwal-maintenance-sistem-pembayaran',
            'excerpt' => 'Informasi maintenance beberapa metode pembayaran pada akhir pekan.',
            'content' => 'Beberapa metode pembayaran akan mengalami maintenance sementara pada hari Sabtu pukul 01:00 sampai 03:00 WIB. Metode pembayaran lainnya tetap dapat digunakan seperti biasa.',
            'type' => 'announcement',
            'typeLabel' => 'Announcement',
            'category' => 'Announcements',
            'categoryKey' => 'announcements',
            'author' => 'Super Admin',
            'status' => 'scheduled',
            'thumbnail' => 'https://placehold.co/1200x675/1e3a8a/ffffff?text=Maintenance+Announcement',
            'publishedAt' => '',
            'scheduledAt' => '1 Juni 2026, 00:00 WIB',
            'createdAt' => '28 Mei 2026, 08:42 WIB',
            'updatedAt' => '28 Mei 2026, 08:42 WIB',
            'views' => 0,
            'readingTime' => 2,
            'featured' => false,
            'seoTitle' => 'Jadwal Maintenance Sistem Pembayaran | TOPUPGAME',
            'seoDescription' => 'Informasi jadwal maintenance metode pembayaran TOPUPGAME.',
            'keywords' => 'maintenance topupgame, maintenance pembayaran',
        ],
        [
            'id' => 4,
            'title' => 'Kenapa Harus Upgrade Menjadi Member?',
            'slug' => 'kenapa-harus-upgrade-menjadi-member',
            'excerpt' => 'Temukan keuntungan membership seperti harga khusus, cashback, dan promo eksklusif.',
            'content' => 'Member TOPUPGAME mendapatkan berbagai manfaat khusus seperti harga lebih hemat, cashback, promo eksklusif, serta riwayat transaksi yang lebih lengkap.',
            'type' => 'news',
            'typeLabel' => 'News',
            'category' => 'Membership',
            'categoryKey' => 'membership',
            'author' => 'Admin Content',
            'status' => 'draft',
            'thumbnail' => 'https://placehold.co/1200x675/854d0e/ffffff?text=Membership+Benefits',
            'publishedAt' => '',
            'scheduledAt' => '',
            'createdAt' => '27 Mei 2026, 18:20 WIB',
            'updatedAt' => '28 Mei 2026, 08:14 WIB',
            'views' => 0,
            'readingTime' => 4,
            'featured' => false,
            'seoTitle' => 'Keuntungan Upgrade Member TOPUPGAME',
            'seoDescription' => 'Pelajari berbagai keuntungan menjadi member TOPUPGAME.',
            'keywords' => 'member topupgame, membership top up game',
        ],
        [
            'id' => 5,
            'title' => 'Rekomendasi Game Populer untuk Dimainkan Tahun Ini',
            'slug' => 'rekomendasi-game-populer-untuk-dimainkan-tahun-ini',
            'excerpt' => 'Daftar game populer dari berbagai genre yang dapat kamu mainkan bersama teman.',
            'content' => 'Berbagai game populer seperti Mobile Legends, Free Fire, PUBG Mobile, Valorant, dan Genshin Impact masih menjadi pilihan banyak pemain. Pilih game sesuai genre favorit kamu.',
            'type' => 'news',
            'typeLabel' => 'News',
            'category' => 'Gaming News',
            'categoryKey' => 'gaming-news',
            'author' => 'Admin Content',
            'status' => 'published',
            'thumbnail' => 'https://placehold.co/1200x675/0f766e/ffffff?text=Popular+Games',
            'publishedAt' => '26 Mei 2026, 16:00 WIB',
            'scheduledAt' => '',
            'createdAt' => '26 Mei 2026, 12:00 WIB',
            'updatedAt' => '26 Mei 2026, 16:00 WIB',
            'views' => 3284,
            'readingTime' => 6,
            'featured' => true,
            'seoTitle' => 'Rekomendasi Game Populer Tahun Ini | TOPUPGAME',
            'seoDescription' => 'Temukan daftar game populer dari berbagai genre yang seru untuk dimainkan.',
            'keywords' => 'game populer, rekomendasi game, game online terbaik',
        ],
        [
            'id' => 6,
            'title' => 'Panduan Melihat Status Transaksi Top Up',
            'slug' => 'panduan-melihat-status-transaksi-top-up',
            'excerpt' => 'Cara mengecek status pesanan menggunakan invoice tanpa harus login.',
            'content' => 'Guest maupun user terdaftar dapat mengecek status transaksi melalui menu Cek Transaksi. Masukkan invoice ID yang diterima setelah checkout untuk melihat status pembayaran dan pengiriman produk.',
            'type' => 'tutorial',
            'typeLabel' => 'Tutorial',
            'category' => 'Help Center',
            'categoryKey' => 'help-center',
            'author' => 'Admin Support',
            'status' => 'published',
            'thumbnail' => 'https://placehold.co/1200x675/0369a1/ffffff?text=Check+Transaction',
            'publishedAt' => '25 Mei 2026, 10:00 WIB',
            'scheduledAt' => '',
            'createdAt' => '25 Mei 2026, 08:12 WIB',
            'updatedAt' => '25 Mei 2026, 10:00 WIB',
            'views' => 1468,
            'readingTime' => 4,
            'featured' => false,
            'seoTitle' => 'Cara Cek Status Transaksi Top Up | TOPUPGAME',
            'seoDescription' => 'Pelajari cara melihat status transaksi top up menggunakan invoice ID.',
            'keywords' => 'cek transaksi topupgame, cek status top up',
        ],
        [
            'id' => 7,
            'title' => 'Promo Lama Mobile Legends',
            'slug' => 'promo-lama-mobile-legends',
            'excerpt' => 'Artikel promo lama yang sudah tidak ditampilkan.',
            'content' => 'Promo ini telah berakhir dan disimpan sebagai arsip.',
            'type' => 'promo',
            'typeLabel' => 'Promo',
            'category' => 'Promotions',
            'categoryKey' => 'promotions',
            'author' => 'Admin Marketing',
            'status' => 'archived',
            'thumbnail' => 'https://placehold.co/1200x675/374151/ffffff?text=Archived+Promo',
            'publishedAt' => '10 Mei 2026, 10:00 WIB',
            'scheduledAt' => '',
            'createdAt' => '8 Mei 2026, 12:00 WIB',
            'updatedAt' => '18 Mei 2026, 09:00 WIB',
            'views' => 982,
            'readingTime' => 2,
            'featured' => false,
            'seoTitle' => 'Promo Lama Mobile Legends',
            'seoDescription' => 'Promo lama Mobile Legends.',
            'keywords' => 'promo mobile legends',
        ],
    ];
@endphp

<section
    x-data="blogNewsManager(@js($articles))"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Content Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Blog & News
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola artikel, tutorial, berita, promo, pengumuman, jadwal publikasi, dan metadata SEO.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="exportArticles()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📥 Export Articles

            </button>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Artikel

            </button>

        </div>

    </div>

    {{-- =========================================================
        BLOG OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Content Publishing Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Buat Konten Informatif

                    <span class="gradient-text block">
                        untuk Pelanggan
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Artikel yang terstruktur membantu pelanggan memahami layanan sekaligus meningkatkan visibilitas website pada mesin pencarian.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-102.5">

                @foreach([
                    [
                        'title' => 'Published',
                        'value' => '42',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Draft',
                        'value' => '8',
                        'icon' => '📝',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Scheduled',
                        'value' => '4',
                        'icon' => '⏳',
                        'class' => 'text-blue-400',
                    ],
                    [
                        'title' => 'Total Views',
                        'value' => '84,6K',
                        'icon' => '👁️',
                        'class' => 'text-cyan-400',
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
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Articles',
                'value' => '58',
                'icon' => '📰',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Published',
                'value' => '42',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Draft',
                'value' => '8',
                'icon' => '📝',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Scheduled',
                'value' => '4',
                'icon' => '⏳',
                'iconClass' => 'bg-blue-500/20',
                'valueClass' => 'text-blue-400',
            ],
            [
                'title' => 'Archived',
                'value' => '4',
                'icon' => '📦',
                'iconClass' => 'bg-gray-500/20',
                'valueClass' => 'text-gray-400',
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
                    Filter Articles
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari artikel berdasarkan judul, slug, excerpt, author, atau kategori.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>

                artikel preview.

            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_180px_190px_auto]">

            <div>

                <label
                    for="blog_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Artikel

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="blog_search"
                        name="blog_search"
                        x-model="search"
                        type="text"
                        placeholder="Judul, slug, excerpt, atau author..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label
                    for="blog_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="blog_status"
                        name="blog_status"
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="published">
                            Published
                        </option>

                        <option value="draft">
                            Draft
                        </option>

                        <option value="scheduled">
                            Scheduled
                        </option>

                        <option value="archived">
                            Archived
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="blog_type"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Content Type

                </label>

                <div class="relative mt-2">

                    <select
                        id="blog_type"
                        name="blog_type"
                        x-model="type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Type
                        </option>

                        <option value="news">
                            News
                        </option>

                        <option value="tutorial">
                            Tutorial
                        </option>

                        <option value="promo">
                            Promo
                        </option>

                        <option value="announcement">
                            Announcement
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="blog_category"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Category

                </label>

                <div class="relative mt-2">

                    <select
                        id="blog_category"
                        name="blog_category"
                        x-model="category"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Category
                        </option>

                        <option value="gaming-news">
                            Gaming News
                        </option>

                        <option value="game-guide">
                            Game Guide
                        </option>

                        <option value="promotions">
                            Promotions
                        </option>

                        <option value="announcements">
                            Announcements
                        </option>

                        <option value="membership">
                            Membership
                        </option>

                        <option value="help-center">
                            Help Center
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
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        ARTICLE CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="article in articles"
            :key="article.id">

            <article
                x-show="matches(article)"
                x-transition.opacity.duration.200ms
                class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:border-violet-500/40">

                {{-- Thumbnail --}}
                <div class="relative aspect-16/7 overflow-hidden bg-slate-950">

                    <img
                        :src="article.thumbnail"
                        :alt="article.title"
                        class="h-full w-full object-cover transition duration-300 hover:scale-105">

                    <div class="absolute inset-x-0 bottom-0 h-24 bg-linear-to-t from-slate-950 to-transparent">
                    </div>

                    <div class="absolute left-4 top-4 flex flex-wrap gap-2">

                        <span
                            x-text="statusLabel(article.status)"
                            :class="statusClass(article.status)"
                            class="rounded-full border px-3 py-1 text-[10px] font-black backdrop-blur-xl">
                        </span>

                        <span
                            x-text="article.typeLabel"
                            :class="typeClass(article.type)"
                            class="rounded-full border px-3 py-1 text-[10px] font-black backdrop-blur-xl">
                        </span>

                        <span
                            x-show="article.featured"
                            class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-black text-yellow-300 backdrop-blur-xl">

                            ⭐ Featured

                        </span>

                    </div>

                </div>

                {{-- Body --}}
                <div class="p-4 sm:p-5">

                    <p
                        x-text="article.category"
                        class="text-xs font-black uppercase tracking-widest text-violet-400">
                    </p>

                    <h2
                        x-text="article.title"
                        class="mt-3 wrap-break-word text-lg font-black leading-relaxed sm:text-xl">
                    </h2>

                    <p
                        x-text="article.excerpt"
                        class="mt-3 text-sm leading-relaxed text-gray-400">
                    </p>

                    {{-- Metadata --}}
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Author
                            </p>

                            <p
                                x-text="article.author"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Views
                            </p>

                            <p
                                x-text="formatNumber(article.views)"
                                class="mt-1 truncate text-xs font-black text-cyan-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Reading Time
                            </p>

                            <p
                                x-text="`${article.readingTime} min`"
                                class="mt-1 truncate text-xs font-black text-green-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Updated
                            </p>

                            <p
                                x-text="article.updatedAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                    </div>

                    {{-- Actions --}}
                    <div class="mt-5 grid grid-cols-2 gap-2 min-[420px]:grid-cols-6">

                        <button
                            type="button"
                            @click="openDetail(article)"
                            class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                            Detail

                        </button>

                        <button
                            type="button"
                            @click="openPreview(article)"
                            class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2.5 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Preview

                        </button>

                        <button
                            type="button"
                            @click="openEdit(article)"
                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Edit

                        </button>

                        <button
                            type="button"
                            @click="togglePublish(article)"
                            class="rounded-xl border border-green-500/20 bg-green-500/10 px-3 py-2.5 text-xs font-bold text-green-300 transition hover:bg-green-500/20">

                            Publish

                        </button>

                        <button
                            type="button"
                            @click="duplicateArticle(article)"
                            class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                            Copy

                        </button>

                        <button
                            type="button"
                            @click="archiveArticle(article)"
                            class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                            Archive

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
            Artikel Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh artikel.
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

            artikel preview.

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

    {{-- =========================================================
        ADD ARTICLE MODAL
    ========================================================== --}}
    <div
        id="addArticleModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Blog & News Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Artikel
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addArticleModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                {{-- Basic Information --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Basic Information
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Article Title *
                            </label>

                            <input
                                x-model="newArticle.title"
                                @input="autoFillSlug()"
                                type="text"
                                placeholder="Contoh: Cara Top Up Mobile Legends dengan Cepat"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Slug *
                            </label>

                            <input
                                x-model="newArticle.slug"
                                type="text"
                                placeholder="cara-top-up-mobile-legends-dengan-cepat"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Content Type *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="newArticle.type"
                                    @change="setNewType($event)"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="news" data-label="News">
                                        News
                                    </option>

                                    <option value="tutorial" data-label="Tutorial">
                                        Tutorial
                                    </option>

                                    <option value="promo" data-label="Promo">
                                        Promo
                                    </option>

                                    <option value="announcement" data-label="Announcement">
                                        Announcement
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Category *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    @change="setNewCategory($event)"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="">
                                        Pilih Category
                                    </option>

                                    <option value="gaming-news" data-label="Gaming News">
                                        Gaming News
                                    </option>

                                    <option value="game-guide" data-label="Game Guide">
                                        Game Guide
                                    </option>

                                    <option value="promotions" data-label="Promotions">
                                        Promotions
                                    </option>

                                    <option value="announcements" data-label="Announcements">
                                        Announcements
                                    </option>

                                    <option value="membership" data-label="Membership">
                                        Membership
                                    </option>

                                    <option value="help-center" data-label="Help Center">
                                        Help Center
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Excerpt *
                            </label>

                            <textarea
                                x-model="newArticle.excerpt"
                                rows="3"
                                placeholder="Ringkasan singkat artikel..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Article Content *
                            </label>

                            <textarea
                                x-model="newArticle.content"
                                rows="8"
                                placeholder="Tulis isi artikel di sini..."
                                class="mt-3 w-full resize-y rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm leading-relaxed text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

                {{-- Thumbnail --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Thumbnail Image
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_300px]">

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Thumbnail URL
                            </label>

                            <input
                                x-model="newArticle.thumbnail"
                                type="text"
                                placeholder="https://example.com/article-thumbnail.webp"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <p class="mt-3 text-xs leading-relaxed text-gray-500">
                                Pada tahap backend, thumbnail akan dipilih melalui Media Manager.
                            </p>

                        </div>

                        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950">

                            <img
                                :src="newArticle.thumbnail || defaultThumbnail"
                                alt="Thumbnail Preview"
                                class="aspect-video h-full w-full object-cover">

                        </div>

                    </div>

                </article>

                {{-- Publishing --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Publishing Settings
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Publish Status
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="newArticle.status"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="draft">
                                        Draft
                                    </option>

                                    <option value="published">
                                        Published
                                    </option>

                                    <option value="scheduled">
                                        Scheduled
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Schedule Publish
                            </label>

                            <input
                                x-model="newArticle.scheduledAt"
                                type="datetime-local"
                                :disabled="newArticle.status !== 'scheduled'"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div class="sm:col-span-2">

                            <button
                                type="button"
                                @click="newArticle.featured = !newArticle.featured"
                                :class="newArticle.featured
                                    ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'
                                    : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                                class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                                <span>
                                    ⭐ Featured Article
                                </span>

                                <span x-text="newArticle.featured ? 'ON' : 'OFF'"></span>

                            </button>

                        </div>

                    </div>

                </article>

                {{-- SEO --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        SEO Settings
                    </h3>

                    <div class="mt-5 space-y-5">

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                SEO Title
                            </label>

                            <input
                                x-model="newArticle.seoTitle"
                                type="text"
                                placeholder="SEO title artikel..."
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                SEO Description
                            </label>

                            <textarea
                                x-model="newArticle.seoDescription"
                                rows="3"
                                placeholder="Meta description artikel..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Keywords
                            </label>

                            <textarea
                                x-model="newArticle.keywords"
                                rows="3"
                                placeholder="top up game, mobile legends, promo..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addArticleModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createArticle()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Artikel

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT ARTICLE MODAL
    ========================================================== --}}
    <div
        id="editArticleModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Blog & News Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Artikel
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editArticleModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Basic Information
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Article Title *
                            </label>

                            <input
                                x-model="editArticle.title"
                                type="text"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Slug *
                            </label>

                            <input
                                x-model="editArticle.slug"
                                type="text"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Content Type *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="editArticle.type"
                                    @change="setEditType($event)"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="news" data-label="News">News</option>
                                    <option value="tutorial" data-label="Tutorial">Tutorial</option>
                                    <option value="promo" data-label="Promo">Promo</option>
                                    <option value="announcement" data-label="Announcement">Announcement</option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Category *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="editArticle.categoryKey"
                                    @change="setEditCategory($event)"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="gaming-news" data-label="Gaming News">Gaming News</option>
                                    <option value="game-guide" data-label="Game Guide">Game Guide</option>
                                    <option value="promotions" data-label="Promotions">Promotions</option>
                                    <option value="announcements" data-label="Announcements">Announcements</option>
                                    <option value="membership" data-label="Membership">Membership</option>
                                    <option value="help-center" data-label="Help Center">Help Center</option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Excerpt *
                            </label>

                            <textarea
                                x-model="editArticle.excerpt"
                                rows="3"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Article Content *
                            </label>

                            <textarea
                                x-model="editArticle.content"
                                rows="8"
                                class="mt-3 w-full resize-y rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm leading-relaxed text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Thumbnail & Publishing
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_300px]">

                        <div class="space-y-5">

                            <div>

                                <label class="block text-sm font-semibold text-gray-300">
                                    Thumbnail URL
                                </label>

                                <input
                                    x-model="editArticle.thumbnail"
                                    type="text"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                <div>

                                    <label class="block text-sm font-semibold text-gray-300">
                                        Status
                                    </label>

                                    <div class="relative mt-3">

                                        <select
                                            x-model="editArticle.status"
                                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                            <option value="draft">Draft</option>
                                            <option value="published">Published</option>
                                            <option value="scheduled">Scheduled</option>
                                            <option value="archived">Archived</option>

                                        </select>

                                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                            ▼
                                        </div>

                                    </div>

                                </div>

                                <div>

                                    <label class="block text-sm font-semibold text-gray-300">
                                        Schedule Publish
                                    </label>

                                    <input
                                        x-model="editArticle.scheduledAt"
                                        type="text"
                                        :disabled="editArticle.status !== 'scheduled'"
                                        placeholder="1 Juni 2026, 00:00 WIB"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                </div>

                            </div>

                            <button
                                type="button"
                                @click="editArticle.featured = !editArticle.featured"
                                :class="editArticle.featured
                                    ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'
                                    : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                                class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                                <span>
                                    ⭐ Featured Article
                                </span>

                                <span x-text="editArticle.featured ? 'ON' : 'OFF'"></span>

                            </button>

                        </div>

                        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950">

                            <img
                                :src="editArticle.thumbnail || defaultThumbnail"
                                alt="Thumbnail Preview"
                                class="aspect-video h-full w-full object-cover">

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        SEO Settings
                    </h3>

                    <div class="mt-5 space-y-5">

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                SEO Title
                            </label>

                            <input
                                x-model="editArticle.seoTitle"
                                type="text"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                SEO Description
                            </label>

                            <textarea
                                x-model="editArticle.seoDescription"
                                rows="3"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Keywords
                            </label>

                            <textarea
                                x-model="editArticle.keywords"
                                rows="3"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editArticleModal')"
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

    {{-- =========================================================
        DETAIL ARTICLE MODAL
    ========================================================== --}}
    <div
        id="articleDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Article Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Artikel
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('articleDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedArticle">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950">

                        <img
                            :src="selectedArticle.thumbnail"
                            :alt="selectedArticle.title"
                            class="aspect-video max-h-90 w-full object-cover">

                    </article>

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex flex-wrap gap-2">

                            <span
                                x-text="statusLabel(selectedArticle.status)"
                                :class="statusClass(selectedArticle.status)"
                                class="rounded-full border px-3 py-1 text-[10px] font-bold">
                            </span>

                            <span
                                x-text="selectedArticle.typeLabel"
                                :class="typeClass(selectedArticle.type)"
                                class="rounded-full border px-3 py-1 text-[10px] font-bold">
                            </span>

                            <span
                                x-show="selectedArticle.featured"
                                class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-bold text-yellow-300">

                                ⭐ Featured

                            </span>

                        </div>

                        <h3
                            x-text="selectedArticle.title"
                            class="mt-4 wrap-break-word text-xl font-black leading-relaxed sm:text-2xl">
                        </h3>

                        <p
                            x-text="selectedArticle.excerpt"
                            class="mt-3 text-sm leading-relaxed text-gray-300">
                        </p>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                        <template
                            x-for="item in [
                                ['Category', selectedArticle.category],
                                ['Author', selectedArticle.author],
                                ['Views', formatNumber(selectedArticle.views)],
                                ['Reading Time', `${selectedArticle.readingTime} menit`],
                                ['Published At', selectedArticle.publishedAt || '-'],
                                ['Scheduled At', selectedArticle.scheduledAt || '-'],
                                ['Created At', selectedArticle.createdAt],
                                ['Updated At', selectedArticle.updatedAt]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h4
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h4>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Article Content
                        </h3>

                        <p
                            x-text="selectedArticle.content"
                            class="mt-4 whitespace-pre-line text-sm leading-7 text-gray-300">
                        </p>

                    </article>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            SEO Metadata
                        </h3>

                        <div class="mt-4 space-y-4">

                            <div>

                                <p class="text-xs text-gray-400">
                                    SEO Title
                                </p>

                                <p
                                    x-text="selectedArticle.seoTitle"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-400">
                                    SEO Description
                                </p>

                                <p
                                    x-text="selectedArticle.seoDescription"
                                    class="mt-2 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-400">
                                    Keywords
                                </p>

                                <p
                                    x-text="selectedArticle.keywords"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                        </div>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-3 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('articleDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('articleDetailModal');
                        openPreview(selectedArticle);
                    "
                    class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                    Preview

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('articleDetailModal');
                        openEdit(selectedArticle);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Article

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        PUBLIC ARTICLE PREVIEW MODAL
    ========================================================== --}}
    <div
        id="articlePreviewModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-950 shadow-2xl">

            <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-4 sm:px-7">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Public Preview
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Tampilan artikel pada halaman frontend.
                    </p>

                </div>

                <button
                    type="button"
                    onclick="closeModal('articlePreviewModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedArticle">

                <article class="max-h-[78vh] overflow-y-auto">

                    <img
                        :src="selectedArticle.thumbnail"
                        :alt="selectedArticle.title"
                        class="aspect-video max-h-105 w-full object-cover">

                    <div class="mx-auto max-w-3xl p-5 sm:p-8">

                        <div class="flex flex-wrap gap-2">

                            <span
                                x-text="selectedArticle.category"
                                class="rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-xs font-bold text-violet-300">
                            </span>

                            <span
                                x-text="selectedArticle.typeLabel"
                                class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1 text-xs font-bold text-cyan-300">
                            </span>

                        </div>

                        <h1
                            x-text="selectedArticle.title"
                            class="mt-5 wrap-break-word text-2xl font-black leading-tight sm:text-4xl">
                        </h1>

                        <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-gray-500">

                            <span>
                                ✍️
                                <span x-text="selectedArticle.author"></span>
                            </span>

                            <span>
                                🕒
                                <span x-text="`${selectedArticle.readingTime} menit baca`"></span>
                            </span>

                            <span>
                                👁️
                                <span x-text="formatNumber(selectedArticle.views)"></span>
                            </span>

                        </div>

                        <p
                            x-text="selectedArticle.excerpt"
                            class="mt-6 text-base font-semibold leading-7 text-gray-300">
                        </p>

                        <div class="my-7 h-px bg-white/10">
                        </div>

                        <p
                            x-text="selectedArticle.content"
                            class="whitespace-pre-line text-sm leading-8 text-gray-300 sm:text-base">
                        </p>

                    </div>

                </article>

            </template>

        </div>

    </div>

</section>

<script>
    function blogNewsManager(initialArticles)
    {
        return {
            articles: structuredClone(initialArticles),

            search: '',
            status: 'all',
            type: 'all',
            category: 'all',

            selectedArticle: null,

            defaultThumbnail:
                'https://placehold.co/1200x675/111827/ffffff?text=Article+Thumbnail',

            newArticle: {
                title: '',
                slug: '',
                excerpt: '',
                content: '',
                type: 'news',
                typeLabel: 'News',
                category: '',
                categoryKey: '',
                author: 'Current Admin',
                status: 'draft',
                thumbnail:
                    'https://placehold.co/1200x675/4c1d95/ffffff?text=New+Article',
                publishedAt: '',
                scheduledAt: '',
                views: 0,
                readingTime: 3,
                featured: false,
                seoTitle: '',
                seoDescription: '',
                keywords: '',
            },

            editArticle: {
                id: null,
                title: '',
                slug: '',
                excerpt: '',
                content: '',
                type: '',
                typeLabel: '',
                category: '',
                categoryKey: '',
                author: '',
                status: '',
                thumbnail: '',
                publishedAt: '',
                scheduledAt: '',
                views: 0,
                readingTime: 3,
                featured: false,
                seoTitle: '',
                seoDescription: '',
                keywords: '',
            },

            formatNumber(value)
            {
                return new Intl.NumberFormat('id-ID')
                    .format(Number(value) || 0);
            },

            slugify(value)
            {
                return String(value)
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            },

            autoFillSlug()
            {
                this.newArticle.slug =
                    this.slugify(this.newArticle.title);

                if (
                    this.newArticle.seoTitle.trim() === ''
                )
                {
                    this.newArticle.seoTitle =
                        this.newArticle.title;
                }
            },

            matches(article)
            {
                const keyword =
                    this.search.trim().toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    article.title
                        .toLowerCase()
                        .includes(keyword) ||
                    article.slug
                        .toLowerCase()
                        .includes(keyword) ||
                    article.excerpt
                        .toLowerCase()
                        .includes(keyword) ||
                    article.author
                        .toLowerCase()
                        .includes(keyword) ||
                    article.category
                        .toLowerCase()
                        .includes(keyword);

                const matchesStatus =
                    this.status === 'all' ||
                    article.status === this.status;

                const matchesType =
                    this.type === 'all' ||
                    article.type === this.type;

                const matchesCategory =
                    this.category === 'all' ||
                    article.categoryKey === this.category;

                return (
                    matchesSearch &&
                    matchesStatus &&
                    matchesType &&
                    matchesCategory
                );
            },

            visibleCount()
            {
                return this.articles.filter((article) => {
                    return this.matches(article);
                }).length;
            },

            resetFilter()
            {
                this.search = '';
                this.status = 'all';
                this.type = 'all';
                this.category = 'all';

                showToast(
                    'info',
                    'Filter artikel berhasil direset.'
                );
            },

            statusLabel(status)
            {
                const labels = {
                    published: 'Published',
                    draft: 'Draft',
                    scheduled: 'Scheduled',
                    archived: 'Archived',
                };

                return labels[status] ?? status;
            },

            statusClass(status)
            {
                const classes = {
                    published:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    draft:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    scheduled:
                        'border-blue-500/20 bg-blue-500/10 text-blue-300',
                    archived:
                        'border-gray-500/20 bg-gray-500/10 text-gray-300',
                };

                return classes[status] ?? classes.draft;
            },

            typeClass(type)
            {
                const classes = {
                    news:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    tutorial:
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                    promo:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    announcement:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[type] ?? classes.news;
            },

            setNewType(event)
            {
                const option =
                    event.target.options[
                        event.target.selectedIndex
                    ];

                this.newArticle.type =
                    event.target.value;

                this.newArticle.typeLabel =
                    option.dataset.label ?? '';
            },

            setEditType(event)
            {
                const option =
                    event.target.options[
                        event.target.selectedIndex
                    ];

                this.editArticle.type =
                    event.target.value;

                this.editArticle.typeLabel =
                    option.dataset.label ?? '';
            },

            setNewCategory(event)
            {
                const option =
                    event.target.options[
                        event.target.selectedIndex
                    ];

                this.newArticle.categoryKey =
                    event.target.value;

                this.newArticle.category =
                    option.dataset.label ?? '';
            },

            setEditCategory(event)
            {
                const option =
                    event.target.options[
                        event.target.selectedIndex
                    ];

                this.editArticle.categoryKey =
                    event.target.value;

                this.editArticle.category =
                    option.dataset.label ?? '';
            },

            openAddModal()
            {
                this.newArticle = {
                    title: '',
                    slug: '',
                    excerpt: '',
                    content: '',
                    type: 'news',
                    typeLabel: 'News',
                    category: '',
                    categoryKey: '',
                    author: 'Current Admin',
                    status: 'draft',
                    thumbnail:
                        'https://placehold.co/1200x675/4c1d95/ffffff?text=New+Article',
                    publishedAt: '',
                    scheduledAt: '',
                    views: 0,
                    readingTime: 3,
                    featured: false,
                    seoTitle: '',
                    seoDescription: '',
                    keywords: '',
                };

                openModal('addArticleModal');
            },

            validateArticle(article)
            {
                if (
                    article.title.trim() === '' ||
                    article.slug.trim() === '' ||
                    article.excerpt.trim() === '' ||
                    article.content.trim() === '' ||
                    article.categoryKey === ''
                )
                {
                    showToast(
                        'warning',
                        'Lengkapi judul, slug, kategori, excerpt, dan isi artikel.'
                    );

                    return false;
                }

                if (
                    article.status === 'scheduled' &&
                    article.scheduledAt.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Isi jadwal publikasi untuk artikel scheduled.'
                    );

                    return false;
                }

                return true;
            },

            createArticle()
            {
                if (!this.validateArticle(this.newArticle))
                {
                    return;
                }

                const slug =
                    this.slugify(this.newArticle.slug);

                const slugExists =
                    this.articles.some((article) => {
                        return article.slug === slug;
                    });

                if (slugExists)
                {
                    showToast(
                        'warning',
                        'Slug artikel sudah digunakan.'
                    );

                    return;
                }

                const createdArticle = {
                    id: Date.now(),
                    title:
                        this.newArticle.title.trim(),
                    slug,
                    excerpt:
                        this.newArticle.excerpt.trim(),
                    content:
                        this.newArticle.content.trim(),
                    type:
                        this.newArticle.type,
                    typeLabel:
                        this.newArticle.typeLabel,
                    category:
                        this.newArticle.category,
                    categoryKey:
                        this.newArticle.categoryKey,
                    author:
                        'Current Admin',
                    status:
                        this.newArticle.status,
                    thumbnail:
                        this.newArticle.thumbnail.trim() ||
                        this.defaultThumbnail,
                    publishedAt:
                        this.newArticle.status === 'published'
                            ? 'Baru saja'
                            : '',
                    scheduledAt:
                        this.newArticle.status === 'scheduled'
                            ? this.newArticle.scheduledAt
                            : '',
                    createdAt:
                        'Baru saja',
                    updatedAt:
                        'Baru saja',
                    views:
                        0,
                    readingTime:
                        Number(this.newArticle.readingTime) || 3,
                    featured:
                        this.newArticle.featured,
                    seoTitle:
                        this.newArticle.seoTitle.trim() ||
                        this.newArticle.title.trim(),
                    seoDescription:
                        this.newArticle.seoDescription.trim() ||
                        this.newArticle.excerpt.trim(),
                    keywords:
                        this.newArticle.keywords.trim(),
                };

                this.articles.unshift(createdArticle);

                closeModal('addArticleModal');

                showToast(
                    'success',
                    `Artikel ${createdArticle.title} berhasil ditambahkan sebagai preview UI.`
                );
            },

            openEdit(article)
            {
                this.selectedArticle = article;

                this.editArticle = {
                    id: article.id,
                    title: article.title,
                    slug: article.slug,
                    excerpt: article.excerpt,
                    content: article.content,
                    type: article.type,
                    typeLabel: article.typeLabel,
                    category: article.category,
                    categoryKey: article.categoryKey,
                    author: article.author,
                    status: article.status,
                    thumbnail: article.thumbnail,
                    publishedAt: article.publishedAt,
                    scheduledAt: article.scheduledAt,
                    views: article.views,
                    readingTime: article.readingTime,
                    featured: article.featured,
                    seoTitle: article.seoTitle,
                    seoDescription: article.seoDescription,
                    keywords: article.keywords,
                };

                openModal('editArticleModal');
            },

            saveEdit()
            {
                if (!this.validateArticle(this.editArticle))
                {
                    return;
                }

                const article =
                    this.articles.find((item) => {
                        return item.id ===
                            this.editArticle.id;
                    });

                if (!article)
                {
                    return;
                }

                const normalizedSlug =
                    this.slugify(
                        this.editArticle.slug
                    );

                const slugExists =
                    this.articles.some((item) => {
                        return (
                            item.slug === normalizedSlug &&
                            item.id !== this.editArticle.id
                        );
                    });

                if (slugExists)
                {
                    showToast(
                        'warning',
                        'Slug artikel sudah digunakan oleh artikel lain.'
                    );

                    return;
                }

                Object.assign(article, {
                    title:
                        this.editArticle.title.trim(),
                    slug:
                        normalizedSlug,
                    excerpt:
                        this.editArticle.excerpt.trim(),
                    content:
                        this.editArticle.content.trim(),
                    type:
                        this.editArticle.type,
                    typeLabel:
                        this.editArticle.typeLabel,
                    category:
                        this.editArticle.category,
                    categoryKey:
                        this.editArticle.categoryKey,
                    status:
                        this.editArticle.status,
                    thumbnail:
                        this.editArticle.thumbnail.trim() ||
                        this.defaultThumbnail,
                    publishedAt:
                        this.editArticle.status === 'published'
                            ? article.publishedAt || 'Baru saja'
                            : '',
                    scheduledAt:
                        this.editArticle.status === 'scheduled'
                            ? this.editArticle.scheduledAt
                            : '',
                    readingTime:
                        Number(
                            this.editArticle.readingTime
                        ) || 3,
                    featured:
                        this.editArticle.featured,
                    seoTitle:
                        this.editArticle.seoTitle.trim() ||
                        this.editArticle.title.trim(),
                    seoDescription:
                        this.editArticle.seoDescription.trim() ||
                        this.editArticle.excerpt.trim(),
                    keywords:
                        this.editArticle.keywords.trim(),
                    updatedAt:
                        'Baru saja',
                });

                closeModal('editArticleModal');

                showToast(
                    'success',
                    `Artikel ${article.title} berhasil diperbarui sebagai preview UI.`
                );
            },

            openDetail(article)
            {
                this.selectedArticle = article;

                openModal('articleDetailModal');
            },

            openPreview(article)
            {
                if (!article)
                {
                    return;
                }

                this.selectedArticle = article;

                openModal('articlePreviewModal');
            },

            togglePublish(article)
            {
                if (article.status === 'published')
                {
                    article.status = 'draft';
                    article.publishedAt = '';
                }
                else
                {
                    article.status = 'published';
                    article.publishedAt = 'Baru saja';
                    article.scheduledAt = '';
                }

                article.updatedAt = 'Baru saja';

                showToast(
                    'success',
                    `Status ${article.title} diubah menjadi ${this.statusLabel(article.status)}.`
                );
            },

            duplicateArticle(article)
            {
                const copiedArticle = {
                    ...article,
                    id: Date.now(),
                    title: `${article.title} Copy`,
                    slug: `${article.slug}-copy-${Date.now()}`,
                    status: 'draft',
                    featured: false,
                    publishedAt: '',
                    scheduledAt: '',
                    views: 0,
                    createdAt: 'Baru saja',
                    updatedAt: 'Baru saja',
                };

                this.articles.unshift(copiedArticle);

                showToast(
                    'success',
                    `Artikel ${article.title} berhasil diduplikasi sebagai draft.`
                );
            },

            archiveArticle(article)
            {
                article.status = 'archived';
                article.featured = false;
                article.updatedAt = 'Baru saja';

                showToast(
                    'success',
                    `Artikel ${article.title} berhasil diarsipkan.`
                );
            },

            exportArticles()
            {
                showToast(
                    'success',
                    'Export artikel akan menghasilkan file setelah backend report terhubung.'
                );
            },
        };
    }
</script>

@endsection
