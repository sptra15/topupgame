@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE CMS DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh pengaturan berikut masih disimpan di Alpine.js.
    | Pada tahap backend, data akan berasal dari tabel settings, pages,
    | banners, menus, menu_items, themes, dan theme_settings.
    |
    */

    $cmsData = [
        'site' => [
            'name' => 'TOPUPGAME',
            'tagline' => 'Top Up Game Cepat, Aman, dan Terpercaya',
            'logoText' => 'TG',
            'supportEmail' => 'support@topupgame.com',
            'supportWhatsapp' => '6281234567890',
        ],

        'hero' => [
            'badge' => '⚡ Proses Otomatis 24 Jam',
            'title' => 'Top Up Game Favorit Kamu',
            'highlight' => 'Lebih Cepat & Hemat',
            'description' => 'Nikmati pengalaman top up game yang cepat, aman, dan praktis dengan berbagai pilihan pembayaran.',
            'primaryButton' => 'Top Up Sekarang',
            'secondaryButton' => 'Cek Status Pesanan',
            'backgroundStyle' => 'violet',
            'showStats' => true,
        ],

        'stats' => [
            [
                'label' => 'Transaksi Berhasil',
                'value' => '250K+',
                'icon' => '✅',
            ],
            [
                'label' => 'Game Tersedia',
                'value' => '120+',
                'icon' => '🎮',
            ],
            [
                'label' => 'Metode Pembayaran',
                'value' => '20+',
                'icon' => '💳',
            ],
            [
                'label' => 'Support',
                'value' => '24/7',
                'icon' => '💬',
            ],
        ],

        'banners' => [
            [
                'id' => 1,
                'title' => 'Diskon Mobile Legends Hingga 20%',
                'subtitle' => 'Gunakan kode MLBB20 sebelum kuota habis.',
                'buttonText' => 'Ambil Promo',
                'buttonUrl' => '/promo',
                'icon' => '⚔️',
                'gradient' => 'from-violet-600 via-indigo-800 to-slate-950',
                'status' => 'active',
            ],
            [
                'id' => 2,
                'title' => 'Cashback Free Fire 30%',
                'subtitle' => 'Top up Diamond Free Fire dan dapatkan cashback.',
                'buttonText' => 'Lihat Promo',
                'buttonUrl' => '/promo',
                'icon' => '🔥',
                'gradient' => 'from-red-600 via-orange-800 to-slate-950',
                'status' => 'active',
            ],
            [
                'id' => 3,
                'title' => 'Upgrade Member Lebih Hemat',
                'subtitle' => 'Nikmati harga khusus dan cashback setiap transaksi.',
                'buttonText' => 'Upgrade Sekarang',
                'buttonUrl' => '/dashboard/membership',
                'icon' => '⭐',
                'gradient' => 'from-yellow-500 via-amber-700 to-slate-950',
                'status' => 'inactive',
            ],
        ],

        'featuredGames' => [
            [
                'id' => 1,
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'icon' => '⚔️',
                'category' => 'MOBA',
                'status' => 'active',
            ],
            [
                'id' => 2,
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'icon' => '🔥',
                'category' => 'Battle Royale',
                'status' => 'active',
            ],
            [
                'id' => 3,
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'icon' => '🎯',
                'category' => 'Battle Royale',
                'status' => 'active',
            ],
            [
                'id' => 4,
                'name' => 'Valorant',
                'slug' => 'valorant',
                'icon' => '⚡',
                'category' => 'FPS',
                'status' => 'active',
            ],
            [
                'id' => 5,
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'icon' => '✨',
                'category' => 'RPG',
                'status' => 'active',
            ],
            [
                'id' => 6,
                'name' => 'Honkai Star Rail',
                'slug' => 'honkai-star-rail',
                'icon' => '🌌',
                'category' => 'RPG',
                'status' => 'inactive',
            ],
        ],

        'promoSection' => [
            'badge' => '🎁 Promo Terbatas',
            'title' => 'Promo Spesial Setiap Hari',
            'description' => 'Dapatkan diskon, voucher, cashback, dan penawaran eksklusif khusus pelanggan TOPUPGAME.',
            'buttonText' => 'Lihat Semua Promo',
            'showSection' => true,
        ],

        'navigation' => [
            [
                'id' => 1,
                'label' => 'Home',
                'url' => '/',
                'icon' => '🏠',
                'status' => 'active',
            ],
            [
                'id' => 2,
                'label' => 'Semua Game',
                'url' => '/games',
                'icon' => '🎮',
                'status' => 'active',
            ],
            [
                'id' => 3,
                'label' => 'Promo',
                'url' => '/promo',
                'icon' => '🎁',
                'status' => 'active',
            ],
            [
                'id' => 4,
                'label' => 'News',
                'url' => '/news',
                'icon' => '📰',
                'status' => 'active',
            ],
            [
                'id' => 5,
                'label' => 'Cek Transaksi',
                'url' => '/cek-transaksi',
                'icon' => '🔍',
                'status' => 'active',
            ],
        ],

        'footer' => [
            'description' => 'Platform top up game modern dengan proses otomatis, aman, cepat, dan mudah digunakan.',
            'copyright' => '© 2026 TOPUPGAME. All rights reserved.',
            'facebookUrl' => 'https://facebook.com',
            'instagramUrl' => 'https://instagram.com',
            'tiktokUrl' => 'https://tiktok.com',
            'youtubeUrl' => 'https://youtube.com',
        ],

        'seo' => [
            'siteTitle' => 'TOPUPGAME — Top Up Game Murah & Cepat',
            'metaDescription' => 'Top up game murah, cepat, aman, dan otomatis untuk Mobile Legends, Free Fire, PUBG Mobile, Valorant, dan game populer lainnya.',
            'keywords' => 'top up game, diamond mobile legends, free fire, pubg mobile, valorant points',
            'ogTitle' => 'TOPUPGAME — Top Up Game Murah & Cepat',
            'ogDescription' => 'Top up game favorit kamu dengan proses cepat dan pembayaran lengkap.',
            'robots' => 'index, follow',
        ],
    ];
@endphp

<section
    x-data="cmsBuilder(@js($cmsData))"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Content Management System
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                CMS Builder
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Atur tampilan homepage, hero banner, daftar game unggulan, menu navigasi, footer, dan SEO tanpa mengubah coding.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="resetChanges()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                ↺ Reset Changes

            </button>

            <button
                type="button"
                @click="saveDraft()"
                class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-5 py-3.5 text-sm font-bold text-violet-300 transition hover:bg-violet-500/20">

                💾 Save Draft

            </button>

            <button
                type="button"
                @click="publishChanges()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                🚀 Publish Changes

            </button>

        </div>

    </div>

    {{-- =========================================================
        BUILDER STATUS
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div>

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ CMS Builder Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Kelola Tampilan Frontend

                    <span class="gradient-text block">
                        Tanpa Mengubah Coding
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Gunakan editor ini untuk menyesuaikan halaman publik sebelum sistem database dihubungkan pada tahap backend.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-97.5">

                @foreach([
                    [
                        'title' => 'Sections',
                        'value' => '8 Active',
                        'icon' => '🧩',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Banners',
                        'value' => '3 Items',
                        'icon' => '🖼️',
                        'class' => 'text-violet-400',
                    ],
                    [
                        'title' => 'Menu Items',
                        'value' => '5 Active',
                        'icon' => '🧭',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Last Publish',
                        'value' => '12 Min Ago',
                        'icon' => '🚀',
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
        BUILDER GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 2xl:grid-cols-[minmax(0,1fr)_420px]">

        {{-- =====================================================
            LEFT COLUMN — EDITOR
        ====================================================== --}}
        <div class="min-w-0 space-y-6">

            {{-- =================================================
                EDITOR NAVIGATION
            ================================================== --}}
            <article class="rounded-3xl border border-white/10 bg-slate-900 p-3 sm:p-4">

                <div class="flex gap-2 overflow-x-auto pb-1">

                    <template
                        x-for="tab in tabs"
                        :key="tab.key">

                        <button
                            type="button"
                            @click="activeTab = tab.key"
                            :class="activeTab === tab.key
                                ? 'bg-violet-600 text-white'
                                : 'bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white'"
                            class="shrink-0 rounded-2xl px-4 py-3 text-xs font-bold transition sm:px-5 sm:text-sm">

                            <span x-text="tab.icon"></span>

                            <span
                                x-text="tab.label"
                                class="ml-1">
                            </span>

                        </button>

                    </template>

                </div>

            </article>

            {{-- =================================================
                BRANDING TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'branding'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Website Identity
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Branding Settings
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Atur nama website, tagline, logo text, dan informasi support.
                    </p>

                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label
                            for="site_name"
                            class="block text-sm font-semibold text-gray-300">

                            Site Name

                        </label>

                        <input
                            id="site_name"
                            name="site_name"
                            x-model="cms.site.name"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label
                            for="logo_text"
                            class="block text-sm font-semibold text-gray-300">

                            Logo Text

                        </label>

                        <input
                            id="logo_text"
                            name="logo_text"
                            x-model="cms.site.logoText"
                            type="text"
                            maxlength="4"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div class="sm:col-span-2">

                        <label
                            for="site_tagline"
                            class="block text-sm font-semibold text-gray-300">

                            Tagline

                        </label>

                        <input
                            id="site_tagline"
                            name="site_tagline"
                            x-model="cms.site.tagline"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label
                            for="support_email"
                            class="block text-sm font-semibold text-gray-300">

                            Support Email

                        </label>

                        <input
                            id="support_email"
                            name="support_email"
                            x-model="cms.site.supportEmail"
                            type="email"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label
                            for="support_whatsapp"
                            class="block text-sm font-semibold text-gray-300">

                            Support WhatsApp

                        </label>

                        <input
                            id="support_whatsapp"
                            name="support_whatsapp"
                            x-model="cms.site.supportWhatsapp"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

            </article>

            {{-- =================================================
                HERO TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'hero'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Homepage Section
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Hero Section
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Hero section tampil pada bagian teratas homepage.
                    </p>

                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Badge Text
                        </label>

                        <input
                            x-model="cms.hero.badge"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Main Heading
                        </label>

                        <input
                            x-model="cms.hero.title"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Highlight Text
                        </label>

                        <input
                            x-model="cms.hero.highlight"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Description
                        </label>

                        <textarea
                            x-model="cms.hero.description"
                            rows="4"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Primary Button
                        </label>

                        <input
                            x-model="cms.hero.primaryButton"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Secondary Button
                        </label>

                        <input
                            x-model="cms.hero.secondaryButton"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Background Style
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="cms.hero.backgroundStyle"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="violet">
                                    Violet Premium
                                </option>

                                <option value="cyan">
                                    Cyan Modern
                                </option>

                                <option value="red">
                                    Red Gaming
                                </option>

                                <option value="green">
                                    Green Fresh
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Display Statistics
                        </label>

                        <button
                            type="button"
                            @click="cms.hero.showStats = !cms.hero.showStats"
                            :class="cms.hero.showStats
                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                            class="mt-3 flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-left text-sm font-bold transition">

                            <span>
                                Show Statistics
                            </span>

                            <span x-text="cms.hero.showStats ? 'ON' : 'OFF'"></span>

                        </button>

                    </div>

                </div>

            </article>

            {{-- =================================================
                BANNERS TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'banners'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                            Homepage Section
                        </p>

                        <h2 class="mt-2 text-xl font-black sm:text-2xl">
                            Banner Editor
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-400">
                            Atur banner promosi yang tampil pada homepage.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="openAddBannerModal()"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                        ＋ Tambah Banner

                    </button>

                </div>

                <div class="mt-6 space-y-4">

                    <template
                        x-for="banner in cms.banners"
                        :key="banner.id">

                        <article class="overflow-hidden rounded-3xl border border-white/10">

                            <div
                                :class="banner.gradient"
                                class="relative overflow-hidden bg-linear-to-br p-5">

                                <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl">
                                </div>

                                <div class="relative flex flex-col gap-4 min-[480px]:flex-row min-[480px]:items-start min-[480px]:justify-between">

                                    <div class="flex min-w-0 items-start gap-4">

                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl">
                                            <span x-text="banner.icon"></span>
                                        </div>

                                        <div class="min-w-0">

                                            <h3
                                                x-text="banner.title"
                                                class="wrap-break-word text-lg font-black">
                                            </h3>

                                            <p
                                                x-text="banner.subtitle"
                                                class="mt-2 text-sm leading-relaxed text-white/75">
                                            </p>

                                        </div>

                                    </div>

                                    <span
                                        x-text="banner.status === 'active' ? 'Active' : 'Inactive'"
                                        :class="banner.status === 'active'
                                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                            : 'border-gray-500/20 bg-gray-500/10 text-gray-300'"
                                        class="inline-flex rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                            </div>

                            <div class="grid grid-cols-2 gap-2 bg-white/5 p-4 min-[440px]:grid-cols-4">

                                <button
                                    type="button"
                                    @click="openEditBannerModal(banner)"
                                    class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                    Edit

                                </button>

                                <button
                                    type="button"
                                    @click="toggleBanner(banner)"
                                    class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                    Toggle

                                </button>

                                <button
                                    type="button"
                                    @click="duplicateBanner(banner)"
                                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2.5 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                    Copy

                                </button>

                                <button
                                    type="button"
                                    @click="removeBanner(banner)"
                                    class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                    Delete

                                </button>

                            </div>

                        </article>

                    </template>

                </div>

            </article>

            {{-- =================================================
                FEATURED GAMES TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'games'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Homepage Section
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Featured Games
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Pilih game unggulan yang tampil pada homepage.
                    </p>

                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    <template
                        x-for="game in cms.featuredGames"
                        :key="game.id">

                        <article
                            :class="game.status === 'active'
                                ? 'border-violet-500/30 bg-violet-500/10'
                                : 'border-white/10 bg-white/5 opacity-60'"
                            class="rounded-3xl border p-4 transition">

                            <div class="flex items-start justify-between gap-4">

                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-xl">

                                    <span x-text="game.icon"></span>

                                </div>

                                <button
                                    type="button"
                                    @click="toggleFeaturedGame(game)"
                                    :class="game.status === 'active'
                                        ? 'bg-green-500/10 text-green-300'
                                        : 'bg-gray-500/10 text-gray-400'"
                                    class="rounded-full px-3 py-1 text-[10px] font-black transition">

                                    <span x-text="game.status === 'active' ? 'ACTIVE' : 'OFF'"></span>

                                </button>

                            </div>

                            <h3
                                x-text="game.name"
                                class="mt-4 font-black">
                            </h3>

                            <p
                                x-text="game.category"
                                class="mt-2 text-xs text-gray-400">
                            </p>

                            <p
                                x-text="`/${game.slug}`"
                                class="mt-3 truncate text-xs font-bold text-violet-400">
                            </p>

                        </article>

                    </template>

                </div>

            </article>

            {{-- =================================================
                PROMO SECTION TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'promo'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Homepage Section
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Promo Section
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Atur teks promosi yang tampil sebelum daftar promo terbaru.
                    </p>

                </div>

                <div class="mt-6 space-y-5">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Badge
                        </label>

                        <input
                            x-model="cms.promoSection.badge"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Title
                        </label>

                        <input
                            x-model="cms.promoSection.title"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Description
                        </label>

                        <textarea
                            x-model="cms.promoSection.description"
                            rows="4"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Button Text
                        </label>

                        <input
                            x-model="cms.promoSection.buttonText"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <button
                        type="button"
                        @click="cms.promoSection.showSection = !cms.promoSection.showSection"
                        :class="cms.promoSection.showSection
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            Display Promo Section
                        </span>

                        <span x-text="cms.promoSection.showSection ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

            </article>

            {{-- =================================================
                NAVIGATION TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'navigation'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                            Navigation Manager
                        </p>

                        <h2 class="mt-2 text-xl font-black sm:text-2xl">
                            Public Menu Editor
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-400">
                            Atur menu yang tampil pada navbar publik.
                        </p>

                    </div>

                    <button
                        type="button"
                        @click="addNavigationItem()"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                        ＋ Tambah Menu

                    </button>

                </div>

                <div class="mt-6 space-y-3">

                    <template
                        x-for="(item, index) in cms.navigation"
                        :key="item.id">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-[80px_minmax(0,1fr)_minmax(0,1fr)_auto] md:items-end">

                                <div>

                                    <label class="block text-xs font-semibold text-gray-400">
                                        Icon
                                    </label>

                                    <input
                                        x-model="item.icon"
                                        type="text"
                                        class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                </div>

                                <div>

                                    <label class="block text-xs font-semibold text-gray-400">
                                        Menu Label
                                    </label>

                                    <input
                                        x-model="item.label"
                                        type="text"
                                        class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                </div>

                                <div>

                                    <label class="block text-xs font-semibold text-gray-400">
                                        URL
                                    </label>

                                    <input
                                        x-model="item.url"
                                        type="text"
                                        class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                </div>

                                <div class="grid grid-cols-3 gap-2">

                                    <button
                                        type="button"
                                        @click="moveNavigationItem(index, -1)"
                                        class="rounded-xl border border-white/10 bg-white/5 px-3 py-3 text-xs font-bold transition hover:bg-white/10">

                                        ↑

                                    </button>

                                    <button
                                        type="button"
                                        @click="moveNavigationItem(index, 1)"
                                        class="rounded-xl border border-white/10 bg-white/5 px-3 py-3 text-xs font-bold transition hover:bg-white/10">

                                        ↓

                                    </button>

                                    <button
                                        type="button"
                                        @click="removeNavigationItem(item)"
                                        class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                        ✕

                                    </button>

                                </div>

                            </div>

                        </article>

                    </template>

                </div>

            </article>

            {{-- =================================================
                FOOTER TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'footer'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Footer Manager
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Footer Settings
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Atur deskripsi footer, copyright, dan tautan media sosial.
                    </p>

                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Footer Description
                        </label>

                        <textarea
                            x-model="cms.footer.description"
                            rows="4"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Copyright
                        </label>

                        <input
                            x-model="cms.footer.copyright"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Facebook URL
                        </label>

                        <input
                            x-model="cms.footer.facebookUrl"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Instagram URL
                        </label>

                        <input
                            x-model="cms.footer.instagramUrl"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            TikTok URL
                        </label>

                        <input
                            x-model="cms.footer.tiktokUrl"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            YouTube URL
                        </label>

                        <input
                            x-model="cms.footer.youtubeUrl"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

            </article>

            {{-- =================================================
                SEO TAB
            ================================================== --}}
            <article
                x-show="activeTab === 'seo'"
                x-cloak
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Search Engine Optimization
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        SEO Settings
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Atur metadata utama yang nantinya digunakan pada halaman publik.
                    </p>

                </div>

                <div class="mt-6 space-y-5">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Site Title
                        </label>

                        <input
                            x-model="cms.seo.siteTitle"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Meta Description
                        </label>

                        <textarea
                            x-model="cms.seo.metaDescription"
                            rows="4"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Keywords
                        </label>

                        <textarea
                            x-model="cms.seo.keywords"
                            rows="3"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Open Graph Title
                        </label>

                        <input
                            x-model="cms.seo.ogTitle"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Open Graph Description
                        </label>

                        <textarea
                            x-model="cms.seo.ogDescription"
                            rows="3"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Robots
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="cms.seo.robots"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="index, follow">
                                    index, follow
                                </option>

                                <option value="noindex, follow">
                                    noindex, follow
                                </option>

                                <option value="noindex, nofollow">
                                    noindex, nofollow
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

            </article>

        </div>

        {{-- =====================================================
            RIGHT COLUMN — LIVE PREVIEW
        ====================================================== --}}
        <aside class="min-w-0">

            <div class="sticky top-24 space-y-4">

                <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                                Live Preview
                            </p>

                            <h2 class="mt-2 text-lg font-black">
                                Homepage Preview
                            </h2>

                        </div>

                        <button
                            type="button"
                            @click="previewMode = previewMode === 'desktop' ? 'mobile' : 'desktop'"
                            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                            <span x-text="previewMode === 'desktop' ? '📱 Mobile' : '🖥️ Desktop'"></span>

                        </button>

                    </div>

                </article>

                <article
                    :class="previewMode === 'mobile'
                        ? 'mx-auto max-w-85'
                        : 'w-full'"
                    class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950 shadow-2xl transition-all">

                    {{-- Preview Navbar --}}
                    <div class="border-b border-white/10 bg-slate-950/90 px-4 py-3">

                        <div class="flex items-center justify-between gap-3">

                            <div class="flex items-center gap-2">

                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-violet-600 to-cyan-500 text-xs font-black">

                                    <span x-text="cms.site.logoText"></span>

                                </div>

                                <h3
                                    x-text="cms.site.name"
                                    class="truncate text-sm font-black">
                                </h3>

                            </div>

                            <div class="text-lg">
                                ☰
                            </div>

                        </div>

                    </div>

                    {{-- Preview Hero --}}
                    <div
                        :class="heroPreviewClass()"
                        class="relative overflow-hidden bg-linear-to-br p-5">

                        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-white/10 blur-3xl">
                        </div>

                        <div class="relative">

                            <p
                                x-text="cms.hero.badge"
                                class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] font-bold">
                            </p>

                            <h2
                                x-text="cms.hero.title"
                                class="mt-4 text-xl font-black leading-tight">
                            </h2>

                            <h3
                                x-text="cms.hero.highlight"
                                class="mt-1 text-lg font-black text-cyan-300">
                            </h3>

                            <p
                                x-text="cms.hero.description"
                                class="mt-3 text-xs leading-relaxed text-white/75">
                            </p>

                            <div class="mt-4 flex flex-col gap-2 min-[390px]:flex-row">

                                <button
                                    type="button"
                                    class="rounded-xl bg-white px-4 py-2.5 text-xs font-black text-slate-950">

                                    <span x-text="cms.hero.primaryButton"></span>

                                </button>

                                <button
                                    type="button"
                                    class="rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-black">

                                    <span x-text="cms.hero.secondaryButton"></span>

                                </button>

                            </div>

                        </div>

                    </div>

                    {{-- Preview Games --}}
                    <div class="p-4">

                        <div class="flex items-center justify-between gap-3">

                            <h3 class="text-sm font-black">
                                Game Populer
                            </h3>

                            <span class="text-[10px] font-bold text-violet-400">
                                Lihat Semua
                            </span>

                        </div>

                        <div class="mt-3 grid grid-cols-3 gap-2">

                            <template
                                x-for="game in activeFeaturedGames().slice(0, 6)"
                                :key="game.id">

                                <article class="rounded-xl border border-white/10 bg-white/5 p-2 text-center">

                                    <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-xl bg-violet-500/20 text-base">

                                        <span x-text="game.icon"></span>

                                    </div>

                                    <p
                                        x-text="game.name"
                                        class="mt-2 truncate text-[9px] font-bold">
                                    </p>

                                </article>

                            </template>

                        </div>

                    </div>

                    {{-- Preview Promo --}}
                    <div
                        x-show="cms.promoSection.showSection"
                        class="border-t border-white/10 p-4">

                        <article class="rounded-2xl border border-violet-500/20 bg-violet-500/10 p-4">

                            <p
                                x-text="cms.promoSection.badge"
                                class="text-[10px] font-bold text-violet-300">
                            </p>

                            <h3
                                x-text="cms.promoSection.title"
                                class="mt-2 text-sm font-black">
                            </h3>

                            <p
                                x-text="cms.promoSection.description"
                                class="mt-2 text-[10px] leading-relaxed text-gray-400">
                            </p>

                            <button
                                type="button"
                                class="mt-3 rounded-xl bg-violet-600 px-3 py-2 text-[10px] font-bold">

                                <span x-text="cms.promoSection.buttonText"></span>

                            </button>

                        </article>

                    </div>

                    {{-- Preview Footer --}}
                    <div class="border-t border-white/10 bg-slate-900 px-4 py-4">

                        <h3
                            x-text="cms.site.name"
                            class="text-sm font-black">
                        </h3>

                        <p
                            x-text="cms.footer.description"
                            class="mt-2 text-[10px] leading-relaxed text-gray-400">
                        </p>

                        <p
                            x-text="cms.footer.copyright"
                            class="mt-3 text-[9px] text-gray-500">
                        </p>

                    </div>

                </article>

            </div>

        </aside>

    </div>

    {{-- =========================================================
        ADD BANNER MODAL
    ========================================================== --}}
    <div
        id="addBannerModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Banner Editor
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Banner
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addBannerModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Banner Title *
                    </label>

                    <input
                        x-model="newBanner.title"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Subtitle
                    </label>

                    <textarea
                        x-model="newBanner.subtitle"
                        rows="3"
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Button Text
                        </label>

                        <input
                            x-model="newBanner.buttonText"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Button URL
                        </label>

                        <input
                            x-model="newBanner.buttonUrl"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            x-model="newBanner.icon"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Gradient Style
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="newBanner.gradient"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="from-violet-600 via-indigo-800 to-slate-950">
                                    Violet
                                </option>

                                <option value="from-red-600 via-orange-800 to-slate-950">
                                    Red
                                </option>

                                <option value="from-yellow-500 via-amber-700 to-slate-950">
                                    Yellow
                                </option>

                                <option value="from-cyan-600 via-blue-800 to-slate-950">
                                    Cyan
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addBannerModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createBanner()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Banner

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT BANNER MODAL
    ========================================================== --}}
    <div
        id="editBannerModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Banner Editor
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Banner
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editBannerModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Banner Title *
                    </label>

                    <input
                        x-model="editBanner.title"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Subtitle
                    </label>

                    <textarea
                        x-model="editBanner.subtitle"
                        rows="3"
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Button Text
                        </label>

                        <input
                            x-model="editBanner.buttonText"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Button URL
                        </label>

                        <input
                            x-model="editBanner.buttonUrl"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            x-model="editBanner.icon"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Gradient Style
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editBanner.gradient"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="from-violet-600 via-indigo-800 to-slate-950">
                                    Violet
                                </option>

                                <option value="from-red-600 via-orange-800 to-slate-950">
                                    Red
                                </option>

                                <option value="from-yellow-500 via-amber-700 to-slate-950">
                                    Yellow
                                </option>

                                <option value="from-cyan-600 via-blue-800 to-slate-950">
                                    Cyan
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editBannerModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveBannerEdit()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function cmsBuilder(initialData)
    {
        return {
            cms: structuredClone(initialData),
            originalData: structuredClone(initialData),

            activeTab: 'branding',
            previewMode: 'desktop',

            tabs: [
                {
                    key: 'branding',
                    label: 'Branding',
                    icon: '🏷️',
                },
                {
                    key: 'hero',
                    label: 'Hero',
                    icon: '🚀',
                },
                {
                    key: 'banners',
                    label: 'Banners',
                    icon: '🖼️',
                },
                {
                    key: 'games',
                    label: 'Featured Games',
                    icon: '🎮',
                },
                {
                    key: 'promo',
                    label: 'Promo Section',
                    icon: '🎁',
                },
                {
                    key: 'navigation',
                    label: 'Navigation',
                    icon: '🧭',
                },
                {
                    key: 'footer',
                    label: 'Footer',
                    icon: '📄',
                },
                {
                    key: 'seo',
                    label: 'SEO',
                    icon: '🔍',
                },
            ],

            newBanner: {
                title: '',
                subtitle: '',
                buttonText: '',
                buttonUrl: '',
                icon: '🎁',
                gradient: 'from-violet-600 via-indigo-800 to-slate-950',
                status: 'active',
            },

            editBanner: {
                id: null,
                title: '',
                subtitle: '',
                buttonText: '',
                buttonUrl: '',
                icon: '',
                gradient: '',
                status: 'active',
            },

            selectedBanner: null,

            heroPreviewClass()
            {
                const classes = {
                    violet: 'from-violet-700 via-indigo-900 to-slate-950',
                    cyan: 'from-cyan-700 via-blue-900 to-slate-950',
                    red: 'from-red-700 via-orange-900 to-slate-950',
                    green: 'from-green-700 via-emerald-900 to-slate-950',
                };

                return classes[this.cms.hero.backgroundStyle]
                    ?? classes.violet;
            },

            activeFeaturedGames()
            {
                return this.cms.featuredGames.filter((game) => {
                    return game.status === 'active';
                });
            },

            toggleFeaturedGame(game)
            {
                game.status =
                    game.status === 'active'
                        ? 'inactive'
                        : 'active';

                showToast(
                    'success',
                    `Status featured game ${game.name} berhasil diperbarui.`
                );
            },

            openAddBannerModal()
            {
                this.newBanner = {
                    title: '',
                    subtitle: '',
                    buttonText: '',
                    buttonUrl: '',
                    icon: '🎁',
                    gradient: 'from-violet-600 via-indigo-800 to-slate-950',
                    status: 'active',
                };

                openModal('addBannerModal');
            },

            createBanner()
            {
                if (this.newBanner.title.trim() === '')
                {
                    showToast(
                        'warning',
                        'Judul banner wajib diisi.'
                    );

                    return;
                }

                const createdBanner = {
                    id: Date.now(),
                    title: this.newBanner.title.trim(),
                    subtitle:
                        this.newBanner.subtitle.trim()
                        || 'Banner baru belum memiliki subtitle.',
                    buttonText:
                        this.newBanner.buttonText.trim()
                        || 'Lihat Selengkapnya',
                    buttonUrl:
                        this.newBanner.buttonUrl.trim()
                        || '/promo',
                    icon:
                        this.newBanner.icon.trim()
                        || '🎁',
                    gradient: this.newBanner.gradient,
                    status: 'active',
                };

                this.cms.banners.unshift(createdBanner);

                closeModal('addBannerModal');

                showToast(
                    'success',
                    `Banner ${createdBanner.title} berhasil ditambahkan sebagai preview UI.`
                );
            },

            openEditBannerModal(banner)
            {
                this.selectedBanner = banner;

                this.editBanner = {
                    id: banner.id,
                    title: banner.title,
                    subtitle: banner.subtitle,
                    buttonText: banner.buttonText,
                    buttonUrl: banner.buttonUrl,
                    icon: banner.icon,
                    gradient: banner.gradient,
                    status: banner.status,
                };

                openModal('editBannerModal');
            },

            saveBannerEdit()
            {
                const banner = this.cms.banners.find((item) => {
                    return item.id === this.editBanner.id;
                });

                if (!banner)
                {
                    return;
                }

                if (this.editBanner.title.trim() === '')
                {
                    showToast(
                        'warning',
                        'Judul banner wajib diisi.'
                    );

                    return;
                }

                Object.assign(banner, {
                    title: this.editBanner.title.trim(),
                    subtitle: this.editBanner.subtitle.trim(),
                    buttonText: this.editBanner.buttonText.trim(),
                    buttonUrl: this.editBanner.buttonUrl.trim(),
                    icon: this.editBanner.icon.trim() || '🎁',
                    gradient: this.editBanner.gradient,
                });

                closeModal('editBannerModal');

                showToast(
                    'success',
                    `Banner ${banner.title} berhasil diperbarui sebagai preview UI.`
                );
            },

            toggleBanner(banner)
            {
                banner.status =
                    banner.status === 'active'
                        ? 'inactive'
                        : 'active';

                showToast(
                    'success',
                    `Status banner ${banner.title} berhasil diperbarui.`
                );
            },

            duplicateBanner(banner)
            {
                this.cms.banners.unshift({
                    ...banner,
                    id: Date.now(),
                    title: `${banner.title} Copy`,
                    status: 'inactive',
                });

                showToast(
                    'success',
                    `Banner ${banner.title} berhasil diduplikasi.`
                );
            },

            removeBanner(banner)
            {
                this.cms.banners =
                    this.cms.banners.filter((item) => {
                        return item.id !== banner.id;
                    });

                showToast(
                    'success',
                    `Banner ${banner.title} berhasil dihapus sebagai preview UI.`
                );
            },

            addNavigationItem()
            {
                this.cms.navigation.push({
                    id: Date.now(),
                    label: 'Menu Baru',
                    url: '/',
                    icon: '🔗',
                    status: 'active',
                });

                showToast(
                    'success',
                    'Menu navigasi baru berhasil ditambahkan.'
                );
            },

            moveNavigationItem(index, direction)
            {
                const targetIndex = index + direction;

                if (
                    targetIndex < 0 ||
                    targetIndex >= this.cms.navigation.length
                )
                {
                    return;
                }

                const items = [...this.cms.navigation];

                [
                    items[index],
                    items[targetIndex],
                ] = [
                    items[targetIndex],
                    items[index],
                ];

                this.cms.navigation = items;
            },

            removeNavigationItem(item)
            {
                this.cms.navigation =
                    this.cms.navigation.filter((menuItem) => {
                        return menuItem.id !== item.id;
                    });

                showToast(
                    'success',
                    `Menu ${item.label} berhasil dihapus sebagai preview UI.`
                );
            },

            resetChanges()
            {
                this.cms = structuredClone(this.originalData);

                showToast(
                    'info',
                    'Seluruh perubahan CMS berhasil direset.'
                );
            },

            saveDraft()
            {
                showToast(
                    'success',
                    'Draft CMS berhasil disimpan sebagai preview UI.'
                );
            },

            publishChanges()
            {
                this.originalData = structuredClone(this.cms);

                showToast(
                    'success',
                    'Perubahan CMS berhasil dipublikasikan sebagai preview UI.'
                );
            },
        };
    }
</script>

@endsection