@extends('layouts.superadmin')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <x-ui.page-header
        title="Theme Marketplace"
        description="Kelola template visual website, branding frontend, dan theme siap pakai untuk kebutuhan white-label."
        icon="🎨">

        <x-slot name="action">

            <x-ui.secondary-button onclick="showToast('info','Sinkronisasi marketplace akan diaktifkan pada tahap backend.')">
                🔄 Sync Marketplace
            </x-ui.secondary-button>

            <x-ui.primary-button onclick="openModal('createThemeModal')">
                + Tambah Theme
            </x-ui.primary-button>

        </x-slot>

    </x-ui.page-header>

    {{-- =========================================================
        HERO BANNER
    ========================================================== --}}
    <div class="relative overflow-hidden rounded-[30px] border border-violet-500/20 bg-linear-to-r from-violet-600/30 via-slate-900 to-cyan-500/20 p-6 sm:rounded-[40px] sm:p-8 lg:p-10">

        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 gap-8 lg:grid-cols-2 lg:items-center">

            <div>

                <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-sm font-semibold text-violet-300">

                    <span>
                        ✨
                    </span>

                    White-label Theme System

                </span>

                <h2 class="text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                    Ubah Tampilan Website
                    <span class="gradient-text">
                        Tanpa Coding
                    </span>

                </h2>

                <p class="mt-5 max-w-2xl leading-relaxed text-gray-300">
                    Pilih theme aktif, tambahkan template baru, dan sesuaikan tampilan frontend
                    agar project mudah digunakan kembali untuk client berbeda.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                    <button
                        type="button"
                        onclick="openModal('createThemeModal')"
                        class="rounded-2xl bg-violet-600 px-6 py-4 text-center font-bold transition hover:bg-violet-700">

                        + Buat Theme Baru

                    </button>

                    <a
                        href="/"
                        target="_blank"
                        class="rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-center font-bold transition hover:bg-white/10">

                        Preview Website ↗

                    </a>

                </div>

            </div>

            <div class="grid grid-cols-2 gap-4">

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                        🎨
                    </div>

                    <p class="text-sm text-gray-400">
                        Total Theme
                    </p>

                    <h3 class="mt-2 text-3xl font-black">
                        12
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-green-500/20 text-2xl">
                        ✅
                    </div>

                    <p class="text-sm text-gray-400">
                        Active Theme
                    </p>

                    <h3 class="mt-2 text-xl font-black text-green-400">
                        Nebula Dark
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl">
                        👑
                    </div>

                    <p class="text-sm text-gray-400">
                        Premium Theme
                    </p>

                    <h3 class="mt-2 text-3xl font-black">
                        7
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/20 text-2xl">
                        🧩
                    </div>

                    <p class="text-sm text-gray-400">
                        Categories
                    </p>

                    <h3 class="mt-2 text-3xl font-black">
                        4
                    </h3>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <x-ui.card padding="p-5 sm:p-6">

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

            @include('components.forms.input',[
                'label' => 'Search Theme',
                'name' => 'search',
                'placeholder' => 'Cari nama theme...'
            ])

            <x-forms.select
                label="Category"
                name="category"
                placeholder="Semua Category"
                icon="🧩">

                <option value="gaming" class="bg-slate-900 text-white">
                    Gaming
                </option>

                <option value="minimal" class="bg-slate-900 text-white">
                    Minimal
                </option>

                <option value="premium" class="bg-slate-900 text-white">
                    Premium
                </option>

                <option value="retro" class="bg-slate-900 text-white">
                    Retro
                </option>

            </x-forms.select>

            <x-forms.select
                label="Theme Type"
                name="type"
                placeholder="Semua Type"
                icon="🎨">

                <option value="free" class="bg-slate-900 text-white">
                    Free
                </option>

                <option value="premium" class="bg-slate-900 text-white">
                    Premium
                </option>

                <option value="custom" class="bg-slate-900 text-white">
                    Custom
                </option>

            </x-forms.select>

            <x-forms.select
                label="Status"
                name="status"
                placeholder="Semua Status"
                icon="✅">

                <option value="active" class="bg-slate-900 text-white">
                    Active
                </option>

                <option value="available" class="bg-slate-900 text-white">
                    Available
                </option>

                <option value="draft" class="bg-slate-900 text-white">
                    Draft
                </option>

            </x-forms.select>

        </div>

    </x-ui.card>

    {{-- =========================================================
        CATEGORY PILLS
    ========================================================== --}}
    <div class="responsive-scroll">

        <div class="flex min-w-max items-center gap-3">

            @foreach([
                ['title' => 'Semua Theme', 'icon' => '🎨'],
                ['title' => 'Gaming', 'icon' => '🎮'],
                ['title' => 'Minimal', 'icon' => '✨'],
                ['title' => 'Premium', 'icon' => '👑'],
                ['title' => 'Retro', 'icon' => '🕹️'],
                ['title' => 'Custom', 'icon' => '🧩'],
            ] as $index => $category)

                <button
                    type="button"
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-2xl border px-5 py-3 text-sm font-semibold transition
                        {{ $index === 0
                            ? 'border-violet-600 bg-violet-600 text-white'
                            : 'border-white/10 bg-white/5 text-gray-300 hover:bg-white/10' }}">

                    <span>
                        {{ $category['icon'] }}
                    </span>

                    <span>
                        {{ $category['title'] }}
                    </span>

                </button>

            @endforeach

        </div>

    </div>

    {{-- =========================================================
        ACTIVE THEME
    ========================================================== --}}
    <div>

        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-2xl font-black sm:text-3xl">
                    Theme Aktif
                </h2>

                <p class="mt-2 text-gray-400">
                    Theme yang sedang digunakan oleh website frontend.
                </p>

            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-green-500/20 bg-green-500/10 px-4 py-2 text-sm font-semibold text-green-400">

                <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>

                Website Online

            </span>

        </div>

        <article class="overflow-hidden rounded-[30px] border border-green-500/30 bg-slate-900 sm:rounded-[40px]">

            <div class="grid grid-cols-1 lg:grid-cols-5">

                <div class="relative min-h-[260px] overflow-hidden lg:col-span-3 lg:min-h-[360px]">

                    <img
                        src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                        alt="Nebula Dark Theme"
                        class="absolute inset-0 h-full w-full object-cover">

                    <div class="absolute inset-0 bg-linear-to-r from-slate-950/90 via-slate-950/40 to-transparent"></div>

                    <div class="absolute left-5 top-5">

                        <span class="inline-flex items-center gap-2 rounded-full border border-green-500/30 bg-green-500/20 px-4 py-2 text-sm font-semibold text-green-300 backdrop-blur-xl">

                            <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>

                            Active Theme

                        </span>

                    </div>

                    <div class="absolute bottom-5 left-5 right-5">

                        <span class="mb-4 inline-flex rounded-full bg-violet-600 px-4 py-2 text-sm font-semibold">
                            🎮 Gaming Theme
                        </span>

                        <h3 class="text-3xl font-black sm:text-4xl">
                            Nebula Dark
                        </h3>

                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-gray-300 sm:text-base">
                            Theme dark modern dengan accent violet dan cyan untuk website top up game premium.
                        </p>

                    </div>

                </div>

                <div class="flex flex-col justify-between p-5 sm:p-6 lg:col-span-2 lg:p-8">

                    <div>

                        <div class="mb-6 flex flex-wrap items-center gap-3">

                            <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-4 py-2 text-sm font-semibold text-yellow-400">
                                👑 Premium
                            </span>

                            <span class="rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-sm font-semibold text-violet-400">
                                Version 2.4
                            </span>

                        </div>

                        <div class="space-y-4">

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Author
                                </span>

                                <span class="font-bold">
                                    TopUp Studio
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Updated
                                </span>

                                <span class="font-bold">
                                    28 Mei 2026
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Components
                                </span>

                                <span class="font-bold">
                                    48 UI Blocks
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Responsive
                                </span>

                                <span class="font-bold text-green-400">
                                    Mobile Ready
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        <button
                            type="button"
                            onclick="openModal('previewThemeModal')"
                            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-bold transition hover:bg-white/10">

                            👁️ Preview

                        </button>

                        <button
                            type="button"
                            onclick="showToast('success','Theme Nebula Dark sudah menjadi theme aktif.')"
                            class="rounded-2xl bg-green-600 px-5 py-3 font-bold transition hover:bg-green-700">

                            ✅ Active

                        </button>

                    </div>

                </div>

            </div>

        </article>

    </div>

    {{-- =========================================================
        MARKETPLACE THEMES
    ========================================================== --}}
    <div>

        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-2xl font-black sm:text-3xl">
                    Marketplace Themes
                </h2>

                <p class="mt-2 text-gray-400">
                    Pilih template frontend yang sesuai dengan kebutuhan website.
                </p>

            </div>

            <span class="text-sm text-gray-400">
                Menampilkan 8 theme
            </span>

        </div>

        @php
            $themes = [
                [
                    'name' => 'Aurora Gaming',
                    'description' => 'Theme modern dengan neon gradient dan game showcase premium.',
                    'image' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420',
                    'category' => 'Gaming',
                    'type' => 'Premium',
                    'status' => 'available',
                    'version' => '2.1',
                    'author' => 'TopUp Studio',
                    'downloads' => '1.240',
                    'rating' => '4.9',
                    'accent' => 'bg-violet-600',
                ],
                [
                    'name' => 'Cyber Pulse',
                    'description' => 'Tampilan cyberpunk dengan accent cyan untuk target gamer kompetitif.',
                    'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f',
                    'category' => 'Gaming',
                    'type' => 'Premium',
                    'status' => 'available',
                    'version' => '1.8',
                    'author' => 'Ibay Studio',
                    'downloads' => '980',
                    'rating' => '4.8',
                    'accent' => 'bg-cyan-500',
                ],
                [
                    'name' => 'Pixel Arena',
                    'description' => 'Nuansa retro pixel yang cocok untuk branding website gaming unik.',
                    'image' => 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8',
                    'category' => 'Retro',
                    'type' => 'Premium',
                    'status' => 'available',
                    'version' => '1.5',
                    'author' => 'Pixel Dev',
                    'downloads' => '740',
                    'rating' => '4.7',
                    'accent' => 'bg-yellow-500',
                ],
                [
                    'name' => 'Minimal Dark',
                    'description' => 'Theme sederhana dan bersih untuk kebutuhan client profesional.',
                    'image' => 'https://images.unsplash.com/photo-1542751110-97427bbecf20',
                    'category' => 'Minimal',
                    'type' => 'Free',
                    'status' => 'available',
                    'version' => '1.2',
                    'author' => 'TopUp Studio',
                    'downloads' => '2.100',
                    'rating' => '4.6',
                    'accent' => 'bg-slate-500',
                ],
                [
                    'name' => 'Royal Esport',
                    'description' => 'Visual elegan dengan kombinasi dark gold untuk toko game eksklusif.',
                    'image' => 'https://images.unsplash.com/photo-1556438064-2d7646166914',
                    'category' => 'Premium',
                    'type' => 'Premium',
                    'status' => 'available',
                    'version' => '2.0',
                    'author' => 'Royal Design',
                    'downloads' => '860',
                    'rating' => '4.9',
                    'accent' => 'bg-yellow-600',
                ],
                [
                    'name' => 'Ocean Blue',
                    'description' => 'Theme clean dengan warna biru yang nyaman digunakan untuk berbagai client.',
                    'image' => 'https://images.unsplash.com/photo-1511882150382-421056c89033',
                    'category' => 'Minimal',
                    'type' => 'Free',
                    'status' => 'available',
                    'version' => '1.4',
                    'author' => 'TopUp Studio',
                    'downloads' => '1.560',
                    'rating' => '4.5',
                    'accent' => 'bg-blue-500',
                ],
                [
                    'name' => 'Custom Client',
                    'description' => 'Draft theme khusus client yang masih dalam tahap pengembangan.',
                    'image' => 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f',
                    'category' => 'Custom',
                    'type' => 'Custom',
                    'status' => 'draft',
                    'version' => '0.8',
                    'author' => 'Internal Team',
                    'downloads' => '0',
                    'rating' => '-',
                    'accent' => 'bg-green-500',
                ],
                [
                    'name' => 'Sunset Battle',
                    'description' => 'Theme gaming dengan gradient hangat dan kartu produk yang menonjol.',
                    'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e',
                    'category' => 'Gaming',
                    'type' => 'Premium',
                    'status' => 'available',
                    'version' => '1.7',
                    'author' => 'Battle Design',
                    'downloads' => '630',
                    'rating' => '4.7',
                    'accent' => 'bg-red-500',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 2xl:grid-cols-3">

            @foreach($themes as $theme)

                <article class="group overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 transition duration-300 hover:-translate-y-1 hover:border-violet-500/50 sm:rounded-[34px]">

                    {{-- Image --}}
                    <div class="relative overflow-hidden">

                        <img
                            src="{{ $theme['image'] }}"
                            alt="{{ $theme['name'] }}"
                            class="h-56 w-full object-cover transition duration-500 group-hover:scale-105">

                        <div class="absolute inset-0 bg-linear-to-t from-slate-950 via-slate-950/20 to-transparent"></div>

                        <div class="absolute left-4 top-4">

                            @if($theme['type'] === 'Premium')

                                <span class="inline-flex rounded-full border border-yellow-500/20 bg-yellow-500/20 px-4 py-2 text-xs font-bold text-yellow-300 backdrop-blur-xl">
                                    👑 Premium
                                </span>

                            @elseif($theme['type'] === 'Free')

                                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/20 px-4 py-2 text-xs font-bold text-green-300 backdrop-blur-xl">
                                    ✅ Free
                                </span>

                            @else

                                <span class="inline-flex rounded-full border border-cyan-500/20 bg-cyan-500/20 px-4 py-2 text-xs font-bold text-cyan-300 backdrop-blur-xl">
                                    🧩 Custom
                                </span>

                            @endif

                        </div>

                        <div class="absolute right-4 top-4">

                            @include('components.badges.status-badge',[
                                'status' => $theme['status']
                            ])

                        </div>

                        <div class="absolute bottom-4 left-4">

                            <span class="rounded-full bg-slate-950/70 px-4 py-2 text-xs font-semibold text-white backdrop-blur-xl">
                                {{ $theme['category'] }}
                            </span>

                        </div>

                    </div>

                    {{-- Content --}}
                    <div class="p-5 sm:p-6">

                        <div class="mb-4 flex items-start justify-between gap-4">

                            <div class="min-w-0">

                                <h3 class="text-xl font-black sm:text-2xl">
                                    {{ $theme['name'] }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    Version {{ $theme['version'] }} • {{ $theme['author'] }}
                                </p>

                            </div>

                            <div class="h-4 w-4 shrink-0 rounded-full {{ $theme['accent'] }}"></div>

                        </div>

                        <p class="min-h-[72px] text-sm leading-relaxed text-gray-400">
                            {{ $theme['description'] }}
                        </p>

                        <div class="my-5 grid grid-cols-2 gap-3">

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Downloads
                                </p>

                                <h4 class="mt-1 font-black">
                                    {{ $theme['downloads'] }}
                                </h4>

                            </div>

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Rating
                                </p>

                                <h4 class="mt-1 font-black">
                                    ⭐ {{ $theme['rating'] }}
                                </h4>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3">

                            <button
                                type="button"
                                onclick="openModal('previewThemeModal')"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                👁️ Preview

                            </button>

                            @if($theme['status'] === 'draft')

                                <button
                                    type="button"
                                    onclick="showToast('warning','Theme draft harus diselesaikan sebelum diaktifkan.')"
                                    class="rounded-2xl bg-yellow-500 px-4 py-3 text-sm font-bold text-black transition hover:bg-yellow-600">

                                    ✏️ Edit Draft

                                </button>

                            @else

                                <button
                                    type="button"
                                    onclick="openModal('activateThemeModal')"
                                    class="rounded-2xl bg-violet-600 px-4 py-3 text-sm font-bold transition hover:bg-violet-700">

                                    ⚡ Activate

                                </button>

                            @endif

                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-3">

                            <button
                                type="button"
                                onclick="showToast('success','Theme berhasil diduplikasi.')"
                                class="rounded-2xl bg-cyan-500/10 px-4 py-3 text-sm font-semibold text-cyan-400 transition hover:bg-cyan-500/20">

                                📋 Duplicate

                            </button>

                            <button
                                type="button"
                                onclick="openModal('deleteThemeModal')"
                                class="rounded-2xl bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-400 transition hover:bg-red-500/20">

                                🗑️ Delete

                            </button>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>

{{-- =========================================================
    CREATE THEME MODAL
========================================================== --}}
<x-modals.modal id="createThemeModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Tambah Theme Baru
        </h2>

        <p class="mt-2 text-gray-400">
            Tambahkan template frontend baru ke marketplace.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <form class="space-y-5">

            @include('components.forms.input',[
                'label' => 'Nama Theme',
                'name' => 'theme_name',
                'placeholder' => 'Contoh: Aurora Gaming',
                'required' => true
            ])

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <x-forms.select
                    label="Category"
                    name="theme_category"
                    placeholder="Pilih category"
                    icon="🧩"
                    required>

                    <option value="gaming" class="bg-slate-900 text-white">
                        Gaming
                    </option>

                    <option value="minimal" class="bg-slate-900 text-white">
                        Minimal
                    </option>

                    <option value="premium" class="bg-slate-900 text-white">
                        Premium
                    </option>

                    <option value="retro" class="bg-slate-900 text-white">
                        Retro
                    </option>

                    <option value="custom" class="bg-slate-900 text-white">
                        Custom
                    </option>

                </x-forms.select>

                <x-forms.select
                    label="Theme Type"
                    name="theme_type"
                    placeholder="Pilih type"
                    icon="🎨"
                    required>

                    <option value="free" class="bg-slate-900 text-white">
                        Free
                    </option>

                    <option value="premium" class="bg-slate-900 text-white">
                        Premium
                    </option>

                    <option value="custom" class="bg-slate-900 text-white">
                        Custom Client
                    </option>

                </x-forms.select>

            </div>

            @include('components.forms.input',[
                'label' => 'Author',
                'name' => 'author',
                'placeholder' => 'Contoh: Ibay Studio'
            ])

            @include('components.forms.input',[
                'label' => 'Version',
                'name' => 'version',
                'placeholder' => 'Contoh: 1.0.0'
            ])

            @include('components.forms.textarea',[
                'label' => 'Description',
                'name' => 'description',
                'placeholder' => 'Tuliskan deskripsi theme...',
                'rows' => 4
            ])

            <div class="rounded-3xl border border-dashed border-white/20 bg-white/5 p-6 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                    🖼️
                </div>

                <h3 class="font-black">
                    Upload Preview Theme
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan gambar preview berukuran landscape agar card marketplace terlihat lebih rapi.
                </p>

                <input
                    type="file"
                    name="preview_image"
                    accept="image/*"
                    class="mt-5 block w-full cursor-pointer rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-gray-300 file:mr-4 file:rounded-xl file:border-0 file:bg-violet-600 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-violet-700">

            </div>

            @include('components.forms.checkbox',[
                'label' => 'Publish Theme',
                'name' => 'publish_theme',
                'description' => 'Aktifkan agar theme langsung muncul di marketplace.',
                'checked' => false
            ])

        </form>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button onclick="closeModal()">
            Cancel
        </x-ui.secondary-button>

        <x-ui.primary-button onclick="showToast('success','Theme baru berhasil ditambahkan.'); closeModal();">
            Save Theme
        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

{{-- =========================================================
    PREVIEW THEME MODAL
========================================================== --}}
<x-modals.modal id="previewThemeModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Preview Theme
        </h2>

        <p class="mt-2 text-gray-400">
            Lihat gambaran tampilan frontend sebelum mengaktifkan theme.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <div class="space-y-5">

            <div class="overflow-hidden rounded-3xl border border-white/10">

                <img
                    src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                    alt="Theme Preview"
                    class="h-56 w-full object-cover sm:h-72">

            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Theme Name
                    </p>

                    <h3 class="mt-2 text-xl font-black">
                        Aurora Gaming
                    </h3>

                </div>

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Theme Type
                    </p>

                    <h3 class="mt-2 text-xl font-black text-yellow-400">
                        Premium
                    </h3>

                </div>

            </div>

            <div class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                <h3 class="font-black text-cyan-400">
                    Preview Mode
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">
                    Preview frontend penuh dan pengaturan theme dinamis akan dihubungkan pada tahap backend.
                </p>

            </div>

        </div>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button onclick="closeModal()">
            Close
        </x-ui.secondary-button>

        <x-ui.primary-button onclick="openModal('activateThemeModal')">
            Activate Theme
        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

{{-- =========================================================
    ACTIVATE THEME MODAL
========================================================== --}}
<x-modals.confirmation-modal
    id="activateThemeModal"
    title="Activate Theme"
    message="Theme terpilih akan menggantikan tampilan frontend yang sedang aktif. Pastikan kamu sudah melihat preview theme."
    confirmText="Ya, Activate"
    confirmColor="violet"/>

{{-- =========================================================
    DELETE THEME MODAL
========================================================== --}}
<x-modals.confirmation-modal
    id="deleteThemeModal"
    title="Delete Theme"
    message="Theme akan dihapus dari marketplace. Theme aktif tidak dapat dihapus sebelum diganti dengan theme lain."
    confirmText="Ya, Delete"
    confirmColor="red"/>

@endsection