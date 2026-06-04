@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE MEDIA LIBRARY — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data berikut masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, data akan berasal dari tabel media dan storage Laravel.
    |
    */

    $mediaFiles = [
        [
            'id' => 1,
            'name' => 'hero-topupgame.webp',
            'title' => 'Hero Homepage TOPUPGAME',
            'type' => 'image',
            'mime' => 'image/webp',
            'extension' => 'WEBP',
            'folder' => 'homepage',
            'folderLabel' => 'Homepage',
            'size' => 486400,
            'dimension' => '1920 × 1080 px',
            'duration' => '-',
            'url' => '/storage/media/homepage/hero-topupgame.webp',
            'thumbnail' => 'https://placehold.co/1200x675/4c1d95/ffffff?text=Hero+TOPUPGAME',
            'status' => 'used',
            'usedBy' => 'Homepage Hero Section',
            'uploadedBy' => 'Super Admin',
            'uploadedAt' => '28 Mei 2026, 15:20 WIB',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'id' => 2,
            'name' => 'banner-mobile-legends.webp',
            'title' => 'Banner Mobile Legends',
            'type' => 'image',
            'mime' => 'image/webp',
            'extension' => 'WEBP',
            'folder' => 'banners',
            'folderLabel' => 'Banners',
            'size' => 358400,
            'dimension' => '1600 × 700 px',
            'duration' => '-',
            'url' => '/storage/media/banners/banner-mobile-legends.webp',
            'thumbnail' => 'https://placehold.co/1200x525/5b21b6/ffffff?text=Mobile+Legends+Promo',
            'status' => 'used',
            'usedBy' => 'Promo Banner MLBB20',
            'uploadedBy' => 'Admin Catalog',
            'uploadedAt' => '28 Mei 2026, 14:42 WIB',
            'updatedAt' => '28 Mei 2026, 14:42 WIB',
        ],
        [
            'id' => 3,
            'name' => 'banner-free-fire.webp',
            'title' => 'Banner Free Fire Cashback',
            'type' => 'image',
            'mime' => 'image/webp',
            'extension' => 'WEBP',
            'folder' => 'banners',
            'folderLabel' => 'Banners',
            'size' => 312320,
            'dimension' => '1600 × 700 px',
            'duration' => '-',
            'url' => '/storage/media/banners/banner-free-fire.webp',
            'thumbnail' => 'https://placehold.co/1200x525/9a3412/ffffff?text=Free+Fire+Cashback',
            'status' => 'used',
            'usedBy' => 'Promo Banner FFCASH30',
            'uploadedBy' => 'Admin Catalog',
            'uploadedAt' => '28 Mei 2026, 14:18 WIB',
            'updatedAt' => '28 Mei 2026, 14:18 WIB',
        ],
        [
            'id' => 4,
            'name' => 'icon-mobile-legends.png',
            'title' => 'Icon Mobile Legends',
            'type' => 'image',
            'mime' => 'image/png',
            'extension' => 'PNG',
            'folder' => 'games',
            'folderLabel' => 'Games',
            'size' => 124928,
            'dimension' => '512 × 512 px',
            'duration' => '-',
            'url' => '/storage/media/games/icon-mobile-legends.png',
            'thumbnail' => 'https://placehold.co/512x512/312e81/ffffff?text=ML',
            'status' => 'used',
            'usedBy' => 'Game Mobile Legends',
            'uploadedBy' => 'Admin Catalog',
            'uploadedAt' => '28 Mei 2026, 13:52 WIB',
            'updatedAt' => '28 Mei 2026, 13:52 WIB',
        ],
        [
            'id' => 5,
            'name' => 'icon-free-fire.png',
            'title' => 'Icon Free Fire',
            'type' => 'image',
            'mime' => 'image/png',
            'extension' => 'PNG',
            'folder' => 'games',
            'folderLabel' => 'Games',
            'size' => 118784,
            'dimension' => '512 × 512 px',
            'duration' => '-',
            'url' => '/storage/media/games/icon-free-fire.png',
            'thumbnail' => 'https://placehold.co/512x512/991b1b/ffffff?text=FF',
            'status' => 'used',
            'usedBy' => 'Game Free Fire',
            'uploadedBy' => 'Admin Catalog',
            'uploadedAt' => '28 Mei 2026, 13:50 WIB',
            'updatedAt' => '28 Mei 2026, 13:50 WIB',
        ],
        [
            'id' => 6,
            'name' => 'tutorial-checkout.mp4',
            'title' => 'Tutorial Checkout',
            'type' => 'video',
            'mime' => 'video/mp4',
            'extension' => 'MP4',
            'folder' => 'tutorials',
            'folderLabel' => 'Tutorials',
            'size' => 18984960,
            'dimension' => '1920 × 1080 px',
            'duration' => '02:18',
            'url' => '/storage/media/tutorials/tutorial-checkout.mp4',
            'thumbnail' => 'https://placehold.co/1200x675/0f766e/ffffff?text=Tutorial+Checkout',
            'status' => 'used',
            'usedBy' => 'Help Center Checkout',
            'uploadedBy' => 'Admin Content',
            'uploadedAt' => '27 Mei 2026, 20:16 WIB',
            'updatedAt' => '27 Mei 2026, 20:16 WIB',
        ],
        [
            'id' => 7,
            'name' => 'panduan-member.pdf',
            'title' => 'Panduan Membership',
            'type' => 'document',
            'mime' => 'application/pdf',
            'extension' => 'PDF',
            'folder' => 'documents',
            'folderLabel' => 'Documents',
            'size' => 1843200,
            'dimension' => '-',
            'duration' => '-',
            'url' => '/storage/media/documents/panduan-member.pdf',
            'thumbnail' => '',
            'status' => 'unused',
            'usedBy' => '-',
            'uploadedBy' => 'Admin Content',
            'uploadedAt' => '27 Mei 2026, 18:42 WIB',
            'updatedAt' => '27 Mei 2026, 18:42 WIB',
        ],
        [
            'id' => 8,
            'name' => 'logo-topupgame.svg',
            'title' => 'Logo TOPUPGAME',
            'type' => 'image',
            'mime' => 'image/svg+xml',
            'extension' => 'SVG',
            'folder' => 'branding',
            'folderLabel' => 'Branding',
            'size' => 38912,
            'dimension' => 'Vector',
            'duration' => '-',
            'url' => '/storage/media/branding/logo-topupgame.svg',
            'thumbnail' => 'https://placehold.co/800x400/111827/ffffff?text=TOPUPGAME+LOGO',
            'status' => 'used',
            'usedBy' => 'Navbar dan Footer',
            'uploadedBy' => 'Super Admin',
            'uploadedAt' => '26 Mei 2026, 12:10 WIB',
            'updatedAt' => '28 Mei 2026, 09:20 WIB',
        ],
        [
            'id' => 9,
            'name' => 'promo-midnight.webp',
            'title' => 'Banner Promo Midnight',
            'type' => 'image',
            'mime' => 'image/webp',
            'extension' => 'WEBP',
            'folder' => 'banners',
            'folderLabel' => 'Banners',
            'size' => 286720,
            'dimension' => '1600 × 700 px',
            'duration' => '-',
            'url' => '/storage/media/banners/promo-midnight.webp',
            'thumbnail' => 'https://placehold.co/1200x525/1e3a8a/ffffff?text=Promo+Midnight',
            'status' => 'unused',
            'usedBy' => '-',
            'uploadedBy' => 'Admin Content',
            'uploadedAt' => '26 Mei 2026, 10:14 WIB',
            'updatedAt' => '26 Mei 2026, 10:14 WIB',
        ],
        [
            'id' => 10,
            'name' => 'terms-and-conditions.pdf',
            'title' => 'Terms and Conditions',
            'type' => 'document',
            'mime' => 'application/pdf',
            'extension' => 'PDF',
            'folder' => 'documents',
            'folderLabel' => 'Documents',
            'size' => 962560,
            'dimension' => '-',
            'duration' => '-',
            'url' => '/storage/media/documents/terms-and-conditions.pdf',
            'thumbnail' => '',
            'status' => 'used',
            'usedBy' => 'Footer Terms Page',
            'uploadedBy' => 'Super Admin',
            'uploadedAt' => '25 Mei 2026, 16:08 WIB',
            'updatedAt' => '25 Mei 2026, 16:08 WIB',
        ],
    ];

    $folders = [
        [
            'id' => 1,
            'key' => 'homepage',
            'name' => 'Homepage',
            'icon' => '🏠',
            'description' => 'Media yang digunakan pada halaman utama.',
        ],
        [
            'id' => 2,
            'key' => 'banners',
            'name' => 'Banners',
            'icon' => '🖼️',
            'description' => 'Banner promo dan campaign.',
        ],
        [
            'id' => 3,
            'key' => 'games',
            'name' => 'Games',
            'icon' => '🎮',
            'description' => 'Icon dan cover game.',
        ],
        [
            'id' => 4,
            'key' => 'branding',
            'name' => 'Branding',
            'icon' => '🏷️',
            'description' => 'Logo, favicon, dan aset identitas website.',
        ],
        [
            'id' => 5,
            'key' => 'tutorials',
            'name' => 'Tutorials',
            'icon' => '🎬',
            'description' => 'Video panduan penggunaan website.',
        ],
        [
            'id' => 6,
            'key' => 'documents',
            'name' => 'Documents',
            'icon' => '📄',
            'description' => 'Dokumen PDF dan file pendukung.',
        ],
    ];
@endphp

<section
    x-data="mediaManager(@js($mediaFiles), @js($folders))"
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
                Media Manager
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola gambar, banner, icon game, video tutorial, dan dokumen pendukung melalui satu media library.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="openFolderModal()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📁 Manage Folders

            </button>

            <button
                type="button"
                @click="openUploadModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ⬆ Upload Media

            </button>

        </div>

    </div>

    {{-- =========================================================
        STORAGE OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Laravel Storage Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Media Library

                    <span class="gradient-text block">
                        Terorganisasi dan Responsif
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Gunakan folder untuk menjaga aset website tetap rapi dan mudah ditemukan saat digunakan pada CMS Builder.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-97.5">

                @foreach([
                    [
                        'title' => 'Storage Used',
                        'value' => '2,4 GB',
                        'icon' => '💾',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Storage Limit',
                        'value' => '10 GB',
                        'icon' => '☁️',
                        'class' => 'text-violet-400',
                    ],
                    [
                        'title' => 'Total Files',
                        'value' => '284',
                        'icon' => '🗂️',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Unused Media',
                        'value' => '42',
                        'icon' => '⚠️',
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

        {{-- Storage Progress --}}
        <div class="relative mt-7">

            <div class="mb-2 flex items-center justify-between gap-4">

                <p class="text-xs font-bold text-gray-300">
                    Storage Usage
                </p>

                <p class="text-xs font-black text-cyan-300">
                    24%
                </p>

            </div>

            <div class="h-2.5 overflow-hidden rounded-full bg-white/10">

                <div class="h-full w-[24%] rounded-full bg-cyan-400">
                </div>

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Media',
                'value' => '284',
                'icon' => '🗂️',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Images',
                'value' => '214',
                'icon' => '🖼️',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Videos',
                'value' => '18',
                'icon' => '🎬',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
            [
                'title' => 'Documents',
                'value' => '52',
                'icon' => '📄',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Folders',
                'value' => '12',
                'icon' => '📁',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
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

        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Media
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari media berdasarkan nama, judul, folder, atau tipe file.
                </p>

            </div>

            <div class="flex flex-col gap-3 min-[420px]:flex-row">

                <button
                    type="button"
                    @click="viewMode = 'grid'"
                    :class="viewMode === 'grid'
                        ? 'border-violet-500/30 bg-violet-500/20 text-violet-300'
                        : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                    class="rounded-2xl border px-4 py-3 text-sm font-bold transition">

                    ▦ Grid View

                </button>

                <button
                    type="button"
                    @click="viewMode = 'list'"
                    :class="viewMode === 'list'
                        ? 'border-violet-500/30 bg-violet-500/20 text-violet-300'
                        : 'border-white/10 bg-white/5 text-gray-400 hover:bg-white/10'"
                    class="rounded-2xl border px-4 py-3 text-sm font-bold transition">

                    ☰ List View

                </button>

            </div>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_170px_170px_auto]">

            <div>

                <label
                    for="media_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Media

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="media_search"
                        name="media_search"
                        x-model="search"
                        type="text"
                        placeholder="Nama, title, atau folder..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label
                    for="media_folder"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Folder

                </label>

                <div class="relative mt-2">

                    <select
                        id="media_folder"
                        name="media_folder"
                        x-model="folder"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Folder
                        </option>

                        <template
                            x-for="folderItem in folders"
                            :key="folderItem.id">

                            <option
                                :value="folderItem.key"
                                x-text="folderItem.name">
                            </option>

                        </template>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="media_type"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    File Type

                </label>

                <div class="relative mt-2">

                    <select
                        id="media_type"
                        name="media_type"
                        x-model="type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Type
                        </option>

                        <option value="image">
                            Images
                        </option>

                        <option value="video">
                            Videos
                        </option>

                        <option value="document">
                            Documents
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="media_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Usage Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="media_status"
                        name="media_status"
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="used">
                            Used
                        </option>

                        <option value="unused">
                            Unused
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

        <p class="mt-5 text-sm text-gray-400">

            Menampilkan

            <span
                x-text="visibleCount()"
                class="font-black text-violet-400">
            </span>

            media preview.

        </p>

    </article>

    {{-- =========================================================
        GRID VIEW
    ========================================================== --}}
    <div
        x-show="viewMode === 'grid'"
        x-cloak
        class="grid grid-cols-1 gap-4 min-[460px]:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">

        <template
            x-for="media in mediaFiles"
            :key="media.id">

            <article
                x-show="matches(media)"
                x-transition.opacity.duration.200ms
                class="group min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:border-violet-500/40">

                {{-- Preview --}}
                <div class="relative aspect-16/10 overflow-hidden bg-slate-950">

                    <template x-if="media.type === 'image'">

                        <img
                            :src="media.thumbnail"
                            :alt="media.title"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105">

                    </template>

                    <template x-if="media.type === 'video'">

                        <div class="relative h-full w-full">

                            <img
                                :src="media.thumbnail"
                                :alt="media.title"
                                class="h-full w-full object-cover opacity-75 transition duration-300 group-hover:scale-105">

                            <div class="absolute inset-0 flex items-center justify-center">

                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white/15 text-2xl backdrop-blur-xl">
                                    ▶
                                </div>

                            </div>

                        </div>

                    </template>

                    <template x-if="media.type === 'document'">

                        <div class="flex h-full w-full items-center justify-center bg-linear-to-br from-yellow-700 via-orange-900 to-slate-950">

                            <div class="text-center">

                                <div class="text-5xl">
                                    📄
                                </div>

                                <p
                                    x-text="media.extension"
                                    class="mt-3 text-sm font-black text-white/80">
                                </p>

                            </div>

                        </div>

                    </template>

                    <div class="absolute left-3 top-3 flex flex-wrap gap-2">

                        <span
                            x-text="media.extension"
                            class="rounded-full border border-white/10 bg-black/40 px-3 py-1 text-[10px] font-black text-white backdrop-blur-xl">
                        </span>

                        <span
                            x-text="usageStatusLabel(media.status)"
                            :class="usageStatusClass(media.status)"
                            class="rounded-full border px-3 py-1 text-[10px] font-black backdrop-blur-xl">
                        </span>

                    </div>

                    <button
                        type="button"
                        @click="openDetail(media)"
                        class="absolute bottom-3 right-3 flex h-10 w-10 items-center justify-center rounded-xl bg-black/40 text-sm backdrop-blur-xl transition hover:bg-black/70">

                        👁️

                    </button>

                </div>

                {{-- Body --}}
                <div class="p-4">

                    <h2
                        x-text="media.title"
                        class="truncate text-sm font-black">
                    </h2>

                    <p
                        x-text="media.name"
                        class="mt-2 truncate text-xs text-gray-400">
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-2">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Folder
                            </p>

                            <p
                                x-text="media.folderLabel"
                                class="mt-1 truncate text-xs font-bold text-violet-400">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                File Size
                            </p>

                            <p
                                x-text="formatBytes(media.size)"
                                class="mt-1 truncate text-xs font-bold">
                            </p>

                        </article>

                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">

                        <button
                            type="button"
                            @click="openDetail(media)"
                            class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                            Detail

                        </button>

                        <button
                            type="button"
                            @click="openRenameModal(media)"
                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Rename

                        </button>

                        <button
                            type="button"
                            @click="openDeleteModal(media)"
                            class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                            Delete

                        </button>

                    </div>

                </div>

            </article>

        </template>

    </div>

    {{-- =========================================================
        LIST VIEW
    ========================================================== --}}
    <div
        x-show="viewMode === 'list'"
        x-cloak
        class="space-y-3">

        <template
            x-for="media in mediaFiles"
            :key="media.id">

            <article
                x-show="matches(media)"
                x-transition.opacity.duration.200ms
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40">

                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                    <div class="flex min-w-0 items-start gap-4">

                        <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl bg-white/5">

                            <template x-if="media.type === 'image'">

                                <img
                                    :src="media.thumbnail"
                                    :alt="media.title"
                                    class="h-full w-full object-cover">

                            </template>

                            <template x-if="media.type === 'video'">

                                <div class="flex h-full w-full items-center justify-center bg-cyan-500/20 text-2xl">
                                    🎬
                                </div>

                            </template>

                            <template x-if="media.type === 'document'">

                                <div class="flex h-full w-full items-center justify-center bg-yellow-500/20 text-2xl">
                                    📄
                                </div>

                            </template>

                        </div>

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h2
                                    x-text="media.title"
                                    class="wrap-break-word font-black">
                                </h2>

                                <span
                                    x-text="usageStatusLabel(media.status)"
                                    :class="usageStatusClass(media.status)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                </span>

                            </div>

                            <p
                                x-text="media.name"
                                class="mt-2 wrap-break-word text-xs text-gray-400">
                            </p>

                            <p class="mt-2 text-xs font-bold text-violet-400">

                                <span x-text="media.folderLabel"></span>

                                <span class="mx-1 text-gray-600">
                                    •
                                </span>

                                <span x-text="media.extension"></span>

                            </p>

                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:min-w-140">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Size
                            </p>

                            <p
                                x-text="formatBytes(media.size)"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Dimension
                            </p>

                            <p
                                x-text="media.dimension"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Uploaded By
                            </p>

                            <p
                                x-text="media.uploadedBy"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Uploaded At
                            </p>

                            <p
                                x-text="media.uploadedAt"
                                class="mt-1 wrap-break-word text-xs font-black">
                            </p>

                        </article>

                    </div>

                    <div class="grid grid-cols-3 gap-2 xl:w-auto">

                        <button
                            type="button"
                            @click="openDetail(media)"
                            class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                            Detail

                        </button>

                        <button
                            type="button"
                            @click="openRenameModal(media)"
                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Rename

                        </button>

                        <button
                            type="button"
                            @click="openDeleteModal(media)"
                            class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                            Delete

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
            Media Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh file.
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

            file preview.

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
        UPLOAD MEDIA MODAL
    ========================================================== --}}
    <div
        id="uploadMediaModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Media Library
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Upload Media
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('uploadMediaModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Destination Folder
                    </label>

                    <div class="relative mt-3">

                        <select
                            x-model="uploadFolder"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <template
                                x-for="folderItem in folders"
                                :key="folderItem.id">

                                <option
                                    :value="folderItem.key"
                                    x-text="folderItem.name">
                                </option>

                            </template>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                {{-- Drop Zone --}}
                <label
                    for="media_upload_input"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="handleDrop($event)"
                    :class="dragging
                        ? 'border-violet-400 bg-violet-500/20'
                        : 'border-white/15 bg-white/5 hover:bg-white/10'"
                    class="block cursor-pointer rounded-3xl border-2 border-dashed p-6 text-center transition sm:p-10">

                    <input
                        id="media_upload_input"
                        name="media_upload_input"
                        type="file"
                        multiple
                        accept="image/*,video/mp4,application/pdf"
                        @change="handleFiles($event.target.files)"
                        class="hidden">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                        ⬆
                    </div>

                    <h3 class="mt-5 text-lg font-black sm:text-xl">
                        Drag & Drop File di Sini
                    </h3>

                    <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400">
                        Klik area ini untuk memilih beberapa file. Format yang diterima: JPG, PNG, WEBP, SVG, MP4, dan PDF.
                    </p>

                    <p class="mt-3 text-xs font-semibold text-yellow-400">
                        Maksimum ukuran setiap file: 20 MB
                    </p>

                </label>

                {{-- Upload Preview --}}
                <div
                    x-show="uploadQueue.length > 0"
                    x-cloak
                    class="space-y-3">

                    <div class="flex items-center justify-between gap-4">

                        <h3 class="font-black">
                            Upload Queue
                        </h3>

                        <button
                            type="button"
                            @click="clearUploadQueue()"
                            class="text-xs font-bold text-red-400 transition hover:text-red-300">

                            Clear All

                        </button>

                    </div>

                    <template
                        x-for="file in uploadQueue"
                        :key="file.id">

                        <article
                            :class="file.valid
                                ? 'border-white/10 bg-white/5'
                                : 'border-red-500/20 bg-red-500/10'"
                            class="rounded-3xl border p-4">

                            <div class="flex items-start gap-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-xl">

                                    <span x-text="file.icon"></span>

                                </div>

                                <div class="min-w-0 flex-1">

                                    <div class="flex flex-col gap-2 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                                        <div class="min-w-0">

                                            <h4
                                                x-text="file.name"
                                                class="wrap-break-word text-sm font-black">
                                            </h4>

                                            <p class="mt-2 text-xs text-gray-400">

                                                <span x-text="formatBytes(file.size)"></span>

                                                <span class="mx-1 text-gray-600">
                                                    •
                                                </span>

                                                <span x-text="file.typeLabel"></span>

                                            </p>

                                        </div>

                                        <button
                                            type="button"
                                            @click="removeQueuedFile(file)"
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-500/10 text-xs text-red-300 transition hover:bg-red-500/20">

                                            ✕

                                        </button>

                                    </div>

                                    <p
                                        x-show="!file.valid"
                                        x-text="file.error"
                                        class="mt-3 text-xs font-bold text-red-300">
                                    </p>

                                </div>

                            </div>

                        </article>

                    </template>

                </div>

                <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                    <div class="flex items-start gap-3">

                        <div class="shrink-0">
                            ℹ️
                        </div>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Pada tahap backend, file akan disimpan melalui Laravel Storage pada folder public dan metadata file dicatat ke database.
                        </p>

                    </div>

                </article>

            </div>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('uploadMediaModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="uploadFiles()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Upload Files

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        MEDIA DETAIL MODAL
    ========================================================== --}}
    <div
        id="mediaDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Media Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Media
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('mediaDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <template x-if="selectedMedia">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Preview --}}
                    <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950">

                        <template x-if="selectedMedia.type === 'image'">

                            <img
                                :src="selectedMedia.thumbnail"
                                :alt="selectedMedia.title"
                                class="max-h-90 w-full object-cover">

                        </template>

                        <template x-if="selectedMedia.type === 'video'">

                            <div class="relative">

                                <img
                                    :src="selectedMedia.thumbnail"
                                    :alt="selectedMedia.title"
                                    class="max-h-90 w-full object-cover opacity-75">

                                <div class="absolute inset-0 flex items-center justify-center">

                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/15 text-3xl backdrop-blur-xl">
                                        ▶
                                    </div>

                                </div>

                            </div>

                        </template>

                        <template x-if="selectedMedia.type === 'document'">

                            <div class="flex min-h-60 items-center justify-center bg-linear-to-br from-yellow-700 via-orange-900 to-slate-950">

                                <div class="text-center">

                                    <div class="text-6xl">
                                        📄
                                    </div>

                                    <p
                                        x-text="selectedMedia.extension"
                                        class="mt-4 text-lg font-black text-white/80">
                                    </p>

                                </div>

                            </div>

                        </template>

                    </article>

                    {{-- Identity --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                            <div class="min-w-0">

                                <h3
                                    x-text="selectedMedia.title"
                                    class="wrap-break-word text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedMedia.name"
                                    class="mt-2 wrap-break-word text-sm text-gray-300">
                                </p>

                                <div class="mt-3 flex flex-wrap gap-2">

                                    <span
                                        x-text="selectedMedia.extension"
                                        class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-text="usageStatusLabel(selectedMedia.status)"
                                        :class="usageStatusClass(selectedMedia.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                            </div>

                            <button
                                type="button"
                                @click="copyMediaUrl(selectedMedia.url)"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                📋 Copy URL

                            </button>

                        </div>

                    </article>

                    {{-- Metadata --}}
                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-3">

                        <template
                            x-for="item in [
                                ['Folder', selectedMedia.folderLabel],
                                ['File Type', selectedMedia.mime],
                                ['File Size', formatBytes(selectedMedia.size)],
                                ['Dimension', selectedMedia.dimension],
                                ['Duration', selectedMedia.duration],
                                ['Used By', selectedMedia.usedBy],
                                ['Uploaded By', selectedMedia.uploadedBy],
                                ['Uploaded At', selectedMedia.uploadedAt],
                                ['Updated At', selectedMedia.updatedAt]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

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

                    {{-- URL --}}
                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <p class="text-xs font-semibold text-cyan-300">
                            Media URL
                        </p>

                        <p
                            x-text="selectedMedia.url"
                            class="mt-3 wrap-break-word text-sm font-bold text-gray-200">
                        </p>

                    </article>

                </div>

            </template>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-3 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('mediaDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('mediaDetailModal');
                        openRenameModal(selectedMedia);
                    "
                    class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-5 py-3.5 text-sm font-bold text-violet-300 transition hover:bg-violet-500/20">

                    Rename

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('mediaDetailModal');
                        openDeleteModal(selectedMedia);
                    "
                    class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20">

                    Delete

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        RENAME MEDIA MODAL
    ========================================================== --}}
    <div
        id="renameMediaModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Media Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Rename Media
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('renameMediaModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="space-y-5 p-5 sm:p-7">

                <div>

                    <label
                        for="rename_media_title"
                        class="block text-sm font-semibold text-gray-300">

                        Display Title *

                    </label>

                    <input
                        id="rename_media_title"
                        name="rename_media_title"
                        x-model="renameForm.title"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label
                        for="rename_media_name"
                        class="block text-sm font-semibold text-gray-300">

                        File Name *

                    </label>

                    <input
                        id="rename_media_name"
                        name="rename_media_name"
                        x-model="renameForm.name"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Nama file yang tersimpan pada storage akan ikut diperbarui setelah backend dihubungkan.
                    </p>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('renameMediaModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveRename()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DELETE MEDIA MODAL
    ========================================================== --}}
    <div
        id="deleteMediaModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-red-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/10 text-2xl">
                    🗑️
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Hapus Media?
                </h2>

                <template x-if="selectedMedia">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            File berikut akan dihapus dari media library:
                        </p>

                        <article class="mt-4 rounded-3xl border border-red-500/20 bg-red-500/10 p-4">

                            <h3
                                x-text="selectedMedia.title"
                                class="wrap-break-word font-black">
                            </h3>

                            <p
                                x-text="selectedMedia.name"
                                class="mt-2 wrap-break-word text-sm text-gray-300">
                            </p>

                        </article>

                        <p
                            x-show="selectedMedia.status === 'used'"
                            class="mt-4 text-sm font-bold leading-relaxed text-yellow-400">

                            ⚠ Media masih digunakan pada:
                            <span x-text="selectedMedia.usedBy"></span>

                        </p>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('deleteMediaModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="deleteMedia()"
                    class="rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700">

                    Delete Media

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        FOLDER MANAGEMENT MODAL
    ========================================================== --}}
    <div
        id="folderManagementModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex flex-col gap-4 border-b border-white/10 px-5 py-5 min-[500px]:flex-row min-[500px]:items-start min-[500px]:justify-between sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Media Organization
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Folder Management
                    </h2>

                </div>

                <div class="flex items-center gap-3">

                    <button
                        type="button"
                        @click="showNewFolderForm = !showNewFolderForm"
                        class="rounded-2xl bg-violet-600 px-4 py-3 text-sm font-bold transition hover:bg-violet-700">

                        ＋ Folder

                    </button>

                    <button
                        type="button"
                        onclick="closeModal('folderManagementModal')"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                        ✕

                    </button>

                </div>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                {{-- New Folder Form --}}
                <article
                    x-show="showNewFolderForm"
                    x-cloak
                    class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4 sm:p-5">

                    <h3 class="font-black">
                        Tambah Folder Baru
                    </h3>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-[90px_minmax(0,1fr)]">

                        <div>

                            <label class="block text-xs font-semibold text-gray-300">
                                Icon
                            </label>

                            <input
                                x-model="newFolder.icon"
                                type="text"
                                class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-xs font-semibold text-gray-300">
                                Folder Name
                            </label>

                            <input
                                x-model="newFolder.name"
                                type="text"
                                placeholder="Contoh: Blog Images"
                                class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                    </div>

                    <div class="mt-4">

                        <label class="block text-xs font-semibold text-gray-300">
                            Description
                        </label>

                        <textarea
                            x-model="newFolder.description"
                            rows="3"
                            class="mt-2 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div class="mt-4 flex flex-col gap-3 min-[440px]:flex-row">

                        <button
                            type="button"
                            @click="showNewFolderForm = false"
                            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold transition hover:bg-white/10">

                            Cancel

                        </button>

                        <button
                            type="button"
                            @click="createFolder()"
                            class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold transition hover:bg-violet-700">

                            Simpan Folder

                        </button>

                    </div>

                </article>

                {{-- Folder List --}}
                <div class="space-y-3">

                    <template
                        x-for="folderItem in folders"
                        :key="folderItem.id">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                                <div class="flex min-w-0 items-start gap-4">

                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">

                                        <span x-text="folderItem.icon"></span>

                                    </div>

                                    <div class="min-w-0">

                                        <h3
                                            x-text="folderItem.name"
                                            class="font-black">
                                        </h3>

                                        <p
                                            x-text="folderItem.description"
                                            class="mt-2 text-sm leading-relaxed text-gray-400">
                                        </p>

                                        <p class="mt-2 text-xs font-bold text-violet-400">

                                            <span x-text="folderMediaCount(folderItem.key)"></span>

                                            media file

                                        </p>

                                    </div>

                                </div>

                                <button
                                    type="button"
                                    @click="deleteFolder(folderItem)"
                                    class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                    Delete

                                </button>

                            </div>

                        </article>

                    </template>

                </div>

            </div>

            <div class="border-t border-white/10 px-5 py-5 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('folderManagementModal')"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function mediaManager(initialFiles, initialFolders)
    {
        return {
            mediaFiles: structuredClone(initialFiles),
            folders: structuredClone(initialFolders),

            search: '',
            folder: 'all',
            type: 'all',
            status: 'all',
            viewMode: 'grid',

            selectedMedia: null,

            uploadFolder: 'homepage',
            uploadQueue: [],
            dragging: false,

            renameForm: {
                id: null,
                title: '',
                name: '',
            },

            showNewFolderForm: false,

            newFolder: {
                name: '',
                icon: '📁',
                description: '',
            },

            matches(media)
            {
                const keyword =
                    this.search.trim().toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    media.name.toLowerCase().includes(keyword) ||
                    media.title.toLowerCase().includes(keyword) ||
                    media.folderLabel.toLowerCase().includes(keyword);

                const matchesFolder =
                    this.folder === 'all' ||
                    media.folder === this.folder;

                const matchesType =
                    this.type === 'all' ||
                    media.type === this.type;

                const matchesStatus =
                    this.status === 'all' ||
                    media.status === this.status;

                return (
                    matchesSearch &&
                    matchesFolder &&
                    matchesType &&
                    matchesStatus
                );
            },

            visibleCount()
            {
                return this.mediaFiles.filter((media) => {
                    return this.matches(media);
                }).length;
            },

            resetFilter()
            {
                this.search = '';
                this.folder = 'all';
                this.type = 'all';
                this.status = 'all';

                showToast(
                    'info',
                    'Filter media berhasil direset.'
                );
            },

            formatBytes(bytes)
            {
                const value = Number(bytes) || 0;

                if (value === 0)
                {
                    return '0 B';
                }

                const units = [
                    'B',
                    'KB',
                    'MB',
                    'GB',
                ];

                const unitIndex =
                    Math.floor(
                        Math.log(value) /
                        Math.log(1024)
                    );

                const formattedValue =
                    value /
                    Math.pow(1024, unitIndex);

                return `${formattedValue.toFixed(
                    unitIndex === 0 ? 0 : 1
                )} ${units[unitIndex]}`;
            },

            usageStatusLabel(status)
            {
                const labels = {
                    used: 'Used',
                    unused: 'Unused',
                };

                return labels[status] ?? status;
            },

            usageStatusClass(status)
            {
                const classes = {
                    used: 'border-green-500/20 bg-green-500/10 text-green-300',
                    unused: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                };

                return classes[status] ?? classes.unused;
            },

            mediaTypeFromMime(mime)
            {
                if (mime.startsWith('image/'))
                {
                    return 'image';
                }

                if (mime.startsWith('video/'))
                {
                    return 'video';
                }

                return 'document';
            },

            mediaTypeLabel(type)
            {
                const labels = {
                    image: 'Image',
                    video: 'Video',
                    document: 'Document',
                };

                return labels[type] ?? 'File';
            },

            mediaIcon(type)
            {
                const icons = {
                    image: '🖼️',
                    video: '🎬',
                    document: '📄',
                };

                return icons[type] ?? '📁';
            },

            openUploadModal()
            {
                this.uploadFolder =
                    this.folders[0]?.key ?? 'homepage';

                this.uploadQueue = [];
                this.dragging = false;

                openModal('uploadMediaModal');
            },

            handleDrop(event)
            {
                this.dragging = false;

                this.handleFiles(
                    event.dataTransfer.files
                );
            },

            handleFiles(fileList)
            {
                const files = Array.from(fileList);

                files.forEach((file) => {
                    const type =
                        this.mediaTypeFromMime(file.type);

                    const maxSize =
                        20 * 1024 * 1024;

                    const isAllowed =
                        file.type.startsWith('image/') ||
                        file.type === 'video/mp4' ||
                        file.type === 'application/pdf';

                    const isValidSize =
                        file.size <= maxSize;

                    this.uploadQueue.push({
                        id:
                            `${Date.now()}-${Math.random()}`,
                        file,
                        name: file.name,
                        size: file.size,
                        type,
                        typeLabel:
                            this.mediaTypeLabel(type),
                        icon:
                            this.mediaIcon(type),
                        valid:
                            isAllowed &&
                            isValidSize,
                        error:
                            !isAllowed
                                ? 'Format file tidak didukung.'
                                : !isValidSize
                                    ? 'Ukuran file melebihi batas 20 MB.'
                                    : '',
                    });
                });
            },

            removeQueuedFile(file)
            {
                this.uploadQueue =
                    this.uploadQueue.filter((item) => {
                        return item.id !== file.id;
                    });
            },

            clearUploadQueue()
            {
                this.uploadQueue = [];
            },

            uploadFiles()
            {
                if (this.uploadQueue.length === 0)
                {
                    showToast(
                        'warning',
                        'Pilih minimal satu file untuk diupload.'
                    );

                    return;
                }

                const invalidFiles =
                    this.uploadQueue.filter((file) => {
                        return !file.valid;
                    });

                if (invalidFiles.length > 0)
                {
                    showToast(
                        'warning',
                        'Hapus file yang tidak valid sebelum melanjutkan upload.'
                    );

                    return;
                }

                const folderData =
                    this.folders.find((folderItem) => {
                        return folderItem.key === this.uploadFolder;
                    });

                this.uploadQueue.forEach((queuedFile) => {
                    const generatedId = Date.now() + Math.random();

                    const fileName =
                        queuedFile.name;

                    const extension =
                        fileName.includes('.')
                            ? fileName
                                .split('.')
                                .pop()
                                .toUpperCase()
                            : 'FILE';

                    let thumbnail = '';

                    if (
                        queuedFile.type === 'image' &&
                        queuedFile.file
                    )
                    {
                        thumbnail =
                            URL.createObjectURL(
                                queuedFile.file
                            );
                    }

                    if (queuedFile.type === 'video')
                    {
                        thumbnail =
                            'https://placehold.co/1200x675/0f766e/ffffff?text=Uploaded+Video';
                    }

                    this.mediaFiles.unshift({
                        id: generatedId,
                        name: fileName,
                        title:
                            fileName
                                .replace(/\.[^/.]+$/, '')
                                .replace(/[-_]+/g, ' '),
                        type: queuedFile.type,
                        mime:
                            queuedFile.file.type ||
                            'application/octet-stream',
                        extension,
                        folder: this.uploadFolder,
                        folderLabel:
                            folderData?.name ??
                            'Media',
                        size: queuedFile.size,
                        dimension:
                            queuedFile.type === 'image'
                                ? 'Preview Upload'
                                : '-',
                        duration: '-',
                        url:
                            `/storage/media/${this.uploadFolder}/${fileName}`,
                        thumbnail,
                        status: 'unused',
                        usedBy: '-',
                        uploadedBy: 'Current Admin',
                        uploadedAt: 'Baru saja',
                        updatedAt: 'Baru saja',
                    });
                });

                const uploadedCount =
                    this.uploadQueue.length;

                this.uploadQueue = [];

                closeModal('uploadMediaModal');

                showToast(
                    'success',
                    `${uploadedCount} file berhasil ditambahkan sebagai preview UI.`
                );
            },

            openDetail(media)
            {
                this.selectedMedia = media;

                openModal('mediaDetailModal');
            },

            openRenameModal(media)
            {
                this.selectedMedia = media;

                this.renameForm = {
                    id: media.id,
                    title: media.title,
                    name: media.name,
                };

                openModal('renameMediaModal');
            },

            saveRename()
            {
                const media =
                    this.mediaFiles.find((item) => {
                        return item.id === this.renameForm.id;
                    });

                if (!media)
                {
                    return;
                }

                if (
                    this.renameForm.title.trim() === '' ||
                    this.renameForm.name.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Display title dan file name wajib diisi.'
                    );

                    return;
                }

                const nameExists =
                    this.mediaFiles.some((item) => {
                        return (
                            item.name.toLowerCase() ===
                            this.renameForm.name
                                .trim()
                                .toLowerCase() &&
                            item.id !== this.renameForm.id
                        );
                    });

                if (nameExists)
                {
                    showToast(
                        'warning',
                        'Nama file sudah digunakan oleh media lain.'
                    );

                    return;
                }

                Object.assign(media, {
                    title:
                        this.renameForm.title.trim(),
                    name:
                        this.renameForm.name.trim(),
                    url:
                        `/storage/media/${media.folder}/${this.renameForm.name.trim()}`,
                    updatedAt: 'Baru saja',
                });

                closeModal('renameMediaModal');

                showToast(
                    'success',
                    `Media ${media.title} berhasil diperbarui sebagai preview UI.`
                );
            },

            copyMediaUrl(url)
            {
                if (!navigator.clipboard)
                {
                    showToast(
                        'warning',
                        `Salin URL secara manual: ${url}`
                    );

                    return;
                }

                navigator.clipboard
                    .writeText(url)
                    .then(() => {
                        showToast(
                            'success',
                            'Media URL berhasil disalin.'
                        );
                    })
                    .catch(() => {
                        showToast(
                            'warning',
                            `Salin URL secara manual: ${url}`
                        );
                    });
            },

            openDeleteModal(media)
            {
                this.selectedMedia = media;

                openModal('deleteMediaModal');
            },

            deleteMedia()
            {
                if (!this.selectedMedia)
                {
                    return;
                }

                if (this.selectedMedia.status === 'used')
                {
                    showToast(
                        'warning',
                        `Media masih digunakan pada ${this.selectedMedia.usedBy}. Lepaskan media dari halaman terkait terlebih dahulu.`
                    );

                    return;
                }

                const title =
                    this.selectedMedia.title;

                this.mediaFiles =
                    this.mediaFiles.filter((media) => {
                        return (
                            media.id !==
                            this.selectedMedia.id
                        );
                    });

                closeModal('deleteMediaModal');

                this.selectedMedia = null;

                showToast(
                    'success',
                    `Media ${title} berhasil dihapus sebagai preview UI.`
                );
            },

            openFolderModal()
            {
                this.showNewFolderForm = false;

                this.newFolder = {
                    name: '',
                    icon: '📁',
                    description: '',
                };

                openModal('folderManagementModal');
            },

            slugify(value)
            {
                return String(value)
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            },

            createFolder()
            {
                const folderName =
                    this.newFolder.name.trim();

                if (folderName === '')
                {
                    showToast(
                        'warning',
                        'Nama folder wajib diisi.'
                    );

                    return;
                }

                const folderKey =
                    this.slugify(folderName);

                const exists =
                    this.folders.some((folderItem) => {
                        return (
                            folderItem.key ===
                            folderKey
                        );
                    });

                if (exists)
                {
                    showToast(
                        'warning',
                        'Folder dengan nama tersebut sudah tersedia.'
                    );

                    return;
                }

                this.folders.push({
                    id: Date.now(),
                    key: folderKey,
                    name: folderName,
                    icon:
                        this.newFolder.icon.trim() ||
                        '📁',
                    description:
                        this.newFolder.description.trim() ||
                        'Folder media baru.',
                });

                this.newFolder = {
                    name: '',
                    icon: '📁',
                    description: '',
                };

                this.showNewFolderForm = false;

                showToast(
                    'success',
                    `Folder ${folderName} berhasil ditambahkan sebagai preview UI.`
                );
            },

            folderMediaCount(folderKey)
            {
                return this.mediaFiles.filter((media) => {
                    return media.folder === folderKey;
                }).length;
            },

            deleteFolder(folderItem)
            {
                const totalMedia =
                    this.folderMediaCount(
                        folderItem.key
                    );

                if (totalMedia > 0)
                {
                    showToast(
                        'warning',
                        `Folder ${folderItem.name} masih berisi ${totalMedia} media. Pindahkan atau hapus media terlebih dahulu.`
                    );

                    return;
                }

                this.folders =
                    this.folders.filter((item) => {
                        return (
                            item.id !==
                            folderItem.id
                        );
                    });

                showToast(
                    'success',
                    `Folder ${folderItem.name} berhasil dihapus sebagai preview UI.`
                );
            },
        };
    }
</script>

@endsection
