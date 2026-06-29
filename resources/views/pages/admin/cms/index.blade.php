@extends('layouts.admin')

@section('content')

@php
    $inputClass = 'w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10';
    $textareaClass = 'w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10';
    $selectClass = 'w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10';
    $labelClass = 'mb-2 block text-sm font-bold text-slate-200';
    $cardClass = 'rounded-[28px] border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/20';

    $setting = function (string $group, string $key, mixed $default = '') use ($cms) {
        return old($key, data_get($cms, $group.'.'.$key, $default));
    };

    $plain = function (string $key, mixed $value = '') {
        return old($key, $value);
    };

    $tabs = [
        'website' => [
            'icon' => '🏪',
            'label' => 'Website',
            'description' => 'Brand, kontak, warna, logo.',
        ],
        'hero' => [
            'icon' => '🚀',
            'label' => 'Hero',
            'description' => 'Bagian utama homepage.',
        ],
        'sections' => [
            'icon' => '🧩',
            'label' => 'Section Statis',
            'description' => 'Trust strip, cara top up, promo CTA.',
        ],
        'dynamic' => [
            'icon' => '📦',
            'label' => 'Konten Dinamis',
            'description' => 'Game, promo, news, member, testimoni.',
        ],
        'conversion' => [
            'icon' => '🎯',
            'label' => 'Conversion',
            'description' => 'Membership dan final CTA.',
        ],
        'footer' => [
            'icon' => '🦶',
            'label' => 'Footer',
            'description' => 'Footer, menu, social, support.',
        ],
        'seo' => [
            'icon' => '🔎',
            'label' => 'SEO',
            'description' => 'Meta title, description, OG image.',
        ],
    ];

    $trustItems = data_get($cms, 'trust.items', []);
    $stepItems = data_get($cms, 'steps.items', []);
    $stats = data_get($cms, 'stats', []);
    $footerMenuItems = data_get($cms, 'footer.menu_items', []);
    $footerSupportItems = data_get($cms, 'footer.support_items', []);
    $footerBadges = data_get($cms, 'footer.bottom_badges', []);
@endphp

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

<section
    x-data="cmsBuilderUi()"
    class="space-y-8">

    {{-- HEADER --}}
    <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="mb-3 inline-flex rounded-full border border-violet-400/30 bg-violet-500/10 px-4 py-2 text-sm font-semibold text-violet-200">
                CMS Builder
            </p>

            <h1 class="text-4xl font-black text-white md:text-5xl">
                Atur Tampilan Website
            </h1>

            <p class="mt-3 max-w-3xl text-slate-400">
                Semua pengaturan homepage dan footer dibuat lebih rapi dalam tab agar tidak membingungkan.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a
                href="{{ route('home') }}"
                target="_blank"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-bold text-white hover:bg-white/10">
                Preview Homepage
            </a>

            @if (Route::has('admin.media.index'))
                <a
                    href="{{ route('admin.media.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-bold text-white hover:bg-white/10">
                    Media Manager
                </a>
            @endif
        </div>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="rounded-3xl border border-emerald-400/30 bg-emerald-500/10 px-5 py-4 text-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-3xl border border-red-400/30 bg-red-500/10 px-5 py-4 text-red-100">
            <p class="font-bold">Ada input yang belum benar:</p>

            <ul class="mt-2 list-inside list-disc text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.cms.update') }}"
        method="POST"
        class="grid gap-6 xl:grid-cols-[300px_minmax(0,1fr)]">
        @csrf
        @method('PUT')

        {{-- LEFT MENU --}}
        <aside class="xl:sticky xl:top-24 xl:h-fit">
            <div class="rounded-[30px] border border-white/10 bg-slate-900/80 p-4">
                <div class="mb-4 rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4">
                    <p class="text-sm font-black text-violet-200">
                        Struktur CMS
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-slate-400">
                        Pilih menu di bawah, edit bagian yang dibutuhkan, lalu klik simpan.
                    </p>
                </div>

                <div class="space-y-2">
                    @foreach ($tabs as $key => $tab)
                        <button
                            type="button"
                            @click="tab = '{{ $key }}'"
                            :class="tab === '{{ $key }}'
                                ? 'border-violet-500/40 bg-violet-500/15 text-white'
                                : 'border-white/10 bg-white/5 text-slate-400 hover:bg-white/10 hover:text-white'"
                            class="w-full rounded-2xl border px-4 py-3 text-left transition">

                            <span class="flex items-start gap-3">
                                <span class="text-xl">
                                    {{ $tab['icon'] }}
                                </span>

                                <span>
                                    <span class="block text-sm font-black">
                                        {{ $tab['label'] }}
                                    </span>

                                    <span class="mt-1 block text-xs leading-relaxed opacity-70">
                                        {{ $tab['description'] }}
                                    </span>
                                </span>
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-5 rounded-3xl border border-yellow-400/20 bg-yellow-500/10 p-4 text-xs leading-relaxed text-yellow-100">
                    <strong>Tips:</strong>
                    Tidak perlu isi semua sekaligus. Mulai dari Website, Hero, lalu Dynamic Content.
                </div>
            </div>
        </aside>

        {{-- RIGHT CONTENT --}}
        <div class="min-w-0 space-y-6">

            {{-- STICKY SAVE BAR --}}
            <div class="sticky top-4 z-30 rounded-[28px] border border-white/10 bg-slate-950/90 p-4 shadow-2xl shadow-black/40 backdrop-blur">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-black text-white">
                            Simpan Perubahan CMS
                        </p>

                        <p class="text-xs text-slate-500">
                            Perubahan akan langsung digunakan oleh homepage dan layout public.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-6 py-3 font-black text-white hover:bg-violet-700">
                        Simpan Semua
                    </button>
                </div>
            </div>

            {{-- WEBSITE --}}
            <div x-show="tab === 'website'" x-cloak class="space-y-6">
                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Website Identity
                    </h2>

                    <p class="mt-2 text-sm text-slate-400">
                        Atur nama website, tagline, kontak, logo, dan warna utama.
                    </p>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <div>
                            <label class="{{ $labelClass }}">Nama Website</label>
                            <input
                                type="text"
                                name="site_name"
                                value="{{ $setting('site', 'site_name', 'IBAYSTORE') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Tagline</label>
                            <input
                                type="text"
                                name="site_tagline"
                                value="{{ $setting('site', 'site_tagline', '') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Deskripsi Website</label>
                            <textarea
                                name="site_description"
                                rows="4"
                                class="{{ $textareaClass }}">{{ $setting('site', 'site_description', '') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Support Email</label>
                            <input
                                type="email"
                                name="support_email"
                                value="{{ $setting('site', 'support_email', '') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Support WhatsApp</label>
                            <input
                                type="text"
                                name="support_whatsapp"
                                value="{{ $setting('site', 'support_whatsapp', '') }}"
                                placeholder="628xxxxxxxxxx"
                                class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Branding
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <div>
                            <label class="{{ $labelClass }}">Logo Text</label>
                            <input
                                type="text"
                                name="brand_logo_text"
                                value="{{ $setting('brand', 'brand_logo_text', 'IBAYSTORE') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Logo URL</label>
                            <div class="flex gap-2">
                                <input
                                    id="brand_logo_url"
                                    type="text"
                                    name="brand_logo_url"
                                    value="{{ $setting('brand', 'brand_logo_url', '') }}"
                                    class="{{ $inputClass }}">

                                <button
                                    type="button"
                                    @click="openMediaPicker('brand_logo_url')"
                                    class="shrink-0 rounded-2xl border border-white/10 px-4 font-bold text-white hover:bg-white/10">
                                    Media
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Favicon URL</label>
                            <div class="flex gap-2">
                                <input
                                    id="brand_favicon_url"
                                    type="text"
                                    name="brand_favicon_url"
                                    value="{{ $setting('brand', 'brand_favicon_url', '') }}"
                                    class="{{ $inputClass }}">

                                <button
                                    type="button"
                                    @click="openMediaPicker('brand_favicon_url')"
                                    class="shrink-0 rounded-2xl border border-white/10 px-4 font-bold text-white hover:bg-white/10">
                                    Media
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="{{ $labelClass }}">Primary</label>
                                <input
                                    type="color"
                                    name="brand_primary_color"
                                    value="{{ $setting('brand', 'brand_primary_color', '#7C3AED') }}"
                                    class="h-12 w-full rounded-2xl border border-white/10 bg-slate-950 p-1">
                            </div>

                            <div>
                                <label class="{{ $labelClass }}">Secondary</label>
                                <input
                                    type="color"
                                    name="brand_secondary_color"
                                    value="{{ $setting('brand', 'brand_secondary_color', '#06B6D4') }}"
                                    class="h-12 w-full rounded-2xl border border-white/10 bg-slate-950 p-1">
                            </div>

                            <div>
                                <label class="{{ $labelClass }}">Accent</label>
                                <input
                                    type="color"
                                    name="brand_accent_color"
                                    value="{{ $setting('brand', 'brand_accent_color', '#F43F5E') }}"
                                    class="h-12 w-full rounded-2xl border border-white/10 bg-slate-950 p-1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- HERO --}}
            <div x-show="tab === 'hero'" x-cloak class="space-y-6">
                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Hero Homepage
                    </h2>

                    <p class="mt-2 text-sm text-slate-400">
                        Bagian paling atas homepage. Isi singkat, jelas, dan fokus pada ajakan top up.
                    </p>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <div>
                            <label class="{{ $labelClass }}">Badge</label>
                            <input
                                type="text"
                                name="homepage_hero_badge"
                                value="{{ $setting('hero', 'homepage_hero_badge', '') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Background Style</label>
                            <select
                                name="homepage_hero_background_style"
                                class="{{ $selectClass }}">
                                @foreach ($backgroundStyles as $value => $label)
                                    <option
                                        value="{{ $value }}"
                                        @selected($setting('hero', 'homepage_hero_background_style', 'violet-cyan') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Title</label>
                            <input
                                type="text"
                                name="homepage_hero_title"
                                value="{{ $setting('hero', 'homepage_hero_title', '') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Highlight</label>
                            <input
                                type="text"
                                name="homepage_hero_highlight"
                                value="{{ $setting('hero', 'homepage_hero_highlight', '') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Deskripsi</label>
                            <textarea
                                name="homepage_hero_description"
                                rows="4"
                                class="{{ $textareaClass }}">{{ $setting('hero', 'homepage_hero_description', '') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Primary Button Text</label>
                            <input
                                type="text"
                                name="homepage_hero_primary_button_text"
                                value="{{ $setting('hero', 'homepage_hero_primary_button_text', '') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Primary Button URL</label>
                            <input
                                type="text"
                                name="homepage_hero_primary_button_url"
                                value="{{ $setting('hero', 'homepage_hero_primary_button_url', '/games') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Secondary Button Text</label>
                            <input
                                type="text"
                                name="homepage_hero_secondary_button_text"
                                value="{{ $setting('hero', 'homepage_hero_secondary_button_text', '') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Secondary Button URL</label>
                            <input
                                type="text"
                                name="homepage_hero_secondary_button_url"
                                value="{{ $setting('hero', 'homepage_hero_secondary_button_url', '/cek-transaksi') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Hero Image URL</label>
                            <div class="flex gap-2">
                                <input
                                    id="homepage_hero_image_url"
                                    type="text"
                                    name="homepage_hero_image_url"
                                    value="{{ $setting('hero', 'homepage_hero_image_url', '') }}"
                                    class="{{ $inputClass }}">

                                <button
                                    type="button"
                                    @click="openMediaPicker('homepage_hero_image_url')"
                                    class="shrink-0 rounded-2xl border border-white/10 px-4 font-bold text-white hover:bg-white/10">
                                    Media
                                </button>
                            </div>
                        </div>

                        <label class="lg:col-span-2 flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span>
                                <span class="block text-sm font-black text-white">Tampilkan Statistik Hero</span>
                                <span class="block text-xs text-slate-500">Aktifkan 3 angka kecil di bawah hero.</span>
                            </span>

                            <input
                                type="checkbox"
                                name="homepage_hero_show_stats"
                                value="1"
                                @checked($setting('hero', 'homepage_hero_show_stats', true))
                                class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Hero Stats
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-3">
                        @foreach ($stats as $index => $stat)
                            <div class="rounded-3xl border border-white/10 bg-slate-950 p-5">
                                <p class="mb-4 font-black text-white">
                                    Statistik {{ $index + 1 }}
                                </p>

                                <label class="{{ $labelClass }}">Value</label>
                                <input
                                    type="text"
                                    name="{{ $stat['value_key'] }}"
                                    value="{{ old($stat['value_key'], $stat['value']) }}"
                                    class="{{ $inputClass }}">

                                <label class="{{ $labelClass }} mt-4">Label</label>
                                <input
                                    type="text"
                                    name="{{ $stat['label_key'] }}"
                                    value="{{ old($stat['label_key'], $stat['label']) }}"
                                    class="{{ $inputClass }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- SECTIONS --}}
            <div x-show="tab === 'sections'" x-cloak class="space-y-6">
                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Trust Strip
                    </h2>

                    <div class="mt-6">
                        <label class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span>
                                <span class="block text-sm font-black text-white">Tampilkan Trust Strip</span>
                                <span class="block text-xs text-slate-500">Section kecil berisi alasan customer percaya.</span>
                            </span>

                            <input
                                type="checkbox"
                                name="homepage_trust_show"
                                value="1"
                                @checked(data_get($cms, 'trust.homepage_trust_show', true))
                                class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>
                    </div>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        @foreach ($trustItems as $index => $item)
                            <div class="rounded-3xl border border-white/10 bg-slate-950 p-5">
                                <p class="mb-4 font-black text-white">
                                    Trust Item {{ $index + 1 }}
                                </p>

                                <label class="{{ $labelClass }}">Icon</label>
                                <input
                                    type="text"
                                    name="{{ $item['icon_key'] }}"
                                    value="{{ old($item['icon_key'], $item['icon']) }}"
                                    class="{{ $inputClass }}">

                                <label class="{{ $labelClass }} mt-4">Judul</label>
                                <input
                                    type="text"
                                    name="{{ $item['title_key'] }}"
                                    value="{{ old($item['title_key'], $item['title']) }}"
                                    class="{{ $inputClass }}">

                                <label class="{{ $labelClass }} mt-4">Deskripsi</label>
                                <textarea
                                    name="{{ $item['description_key'] }}"
                                    rows="3"
                                    class="{{ $textareaClass }}">{{ old($item['description_key'], $item['description']) }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Cara Top Up
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <label class="lg:col-span-2 flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span>
                                <span class="block text-sm font-black text-white">Tampilkan Cara Top Up</span>
                                <span class="block text-xs text-slate-500">Panduan 4 langkah di homepage.</span>
                            </span>

                            <input
                                type="checkbox"
                                name="homepage_steps_show"
                                value="1"
                                @checked(data_get($cms, 'steps.homepage_steps_show', true))
                                class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>

                        <div>
                            <label class="{{ $labelClass }}">Badge</label>
                            <input
                                type="text"
                                name="homepage_steps_badge"
                                value="{{ data_get($cms, 'steps.homepage_steps_badge') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Judul</label>
                            <input
                                type="text"
                                name="homepage_steps_title"
                                value="{{ data_get($cms, 'steps.homepage_steps_title') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Highlight</label>
                            <input
                                type="text"
                                name="homepage_steps_highlight"
                                value="{{ data_get($cms, 'steps.homepage_steps_highlight') }}"
                                class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Deskripsi</label>
                            <textarea
                                name="homepage_steps_description"
                                rows="4"
                                class="{{ $textareaClass }}">{{ data_get($cms, 'steps.homepage_steps_description') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        @foreach ($stepItems as $item)
                            <div class="rounded-3xl border border-white/10 bg-slate-950 p-5">
                                <p class="mb-4 font-black text-white">
                                    Step {{ $item['number'] }}
                                </p>

                                <label class="{{ $labelClass }}">Icon</label>
                                <input
                                    type="text"
                                    name="{{ $item['icon_key'] }}"
                                    value="{{ old($item['icon_key'], $item['icon']) }}"
                                    class="{{ $inputClass }}">

                                <label class="{{ $labelClass }} mt-4">Judul</label>
                                <input
                                    type="text"
                                    name="{{ $item['title_key'] }}"
                                    value="{{ old($item['title_key'], $item['title']) }}"
                                    class="{{ $inputClass }}">

                                <label class="{{ $labelClass }} mt-4">Deskripsi</label>
                                <textarea
                                    name="{{ $item['description_key'] }}"
                                    rows="3"
                                    class="{{ $textareaClass }}">{{ old($item['description_key'], $item['description']) }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Promo CTA Manual
                    </h2>

                    <p class="mt-2 text-sm text-slate-400">
                        Ini CTA promo manual, berbeda dari promo aktif database.
                    </p>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <label class="lg:col-span-2 flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span>
                                <span class="block text-sm font-black text-white">Tampilkan Promo CTA</span>
                            </span>

                            <input
                                type="checkbox"
                                name="homepage_promo_show"
                                value="1"
                                @checked($setting('promo', 'homepage_promo_show', true))
                                class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>

                        <div>
                            <label class="{{ $labelClass }}">Badge</label>
                            <input type="text" name="homepage_promo_badge" value="{{ $setting('promo', 'homepage_promo_badge', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Title</label>
                            <input type="text" name="homepage_promo_title" value="{{ $setting('promo', 'homepage_promo_title', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Description</label>
                            <textarea name="homepage_promo_description" rows="4" class="{{ $textareaClass }}">{{ $setting('promo', 'homepage_promo_description', '') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Button Text</label>
                            <input type="text" name="homepage_promo_button_text" value="{{ $setting('promo', 'homepage_promo_button_text', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Button URL</label>
                            <input type="text" name="homepage_promo_button_url" value="{{ $setting('promo', 'homepage_promo_button_url', '/promo') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Promo Image URL</label>
                            <div class="flex gap-2">
                                <input id="homepage_promo_image_url" type="text" name="homepage_promo_image_url" value="{{ $setting('promo', 'homepage_promo_image_url', '') }}" class="{{ $inputClass }}">
                                <button type="button" @click="openMediaPicker('homepage_promo_image_url')" class="shrink-0 rounded-2xl border border-white/10 px-4 font-bold text-white hover:bg-white/10">Media</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DYNAMIC --}}
            <div x-show="tab === 'dynamic'" x-cloak class="space-y-6">

                @foreach ([
                    [
                        'group' => 'featured_games',
                        'title' => 'Featured Games',
                        'note' => 'Menampilkan game aktif/featured dari database.',
                        'show' => 'homepage_featured_games_show',
                        'badge' => 'homepage_featured_games_badge',
                        'title_key' => 'homepage_featured_games_title',
                        'highlight' => 'homepage_featured_games_highlight',
                        'description' => 'homepage_featured_games_description',
                        'limit' => 'homepage_featured_games_limit',
                        'limit_max' => 12,
                        'button_text' => 'homepage_featured_games_button_text',
                        'button_url' => 'homepage_featured_games_button_url',
                    ],
                    [
                        'group' => 'active_promos',
                        'title' => 'Active Promos',
                        'note' => 'Menampilkan promo aktif dari tabel promos.',
                        'show' => 'homepage_active_promos_show',
                        'badge' => 'homepage_active_promos_badge',
                        'title_key' => 'homepage_active_promos_title',
                        'highlight' => 'homepage_active_promos_highlight',
                        'description' => 'homepage_active_promos_description',
                        'limit' => 'homepage_active_promos_limit',
                        'limit_max' => 6,
                        'button_text' => 'homepage_active_promos_button_text',
                        'button_url' => 'homepage_active_promos_button_url',
                    ],
                    [
                        'group' => 'latest_news',
                        'title' => 'Latest News',
                        'note' => 'Menampilkan artikel published dan public terbaru.',
                        'show' => 'homepage_latest_news_show',
                        'badge' => 'homepage_latest_news_badge',
                        'title_key' => 'homepage_latest_news_title',
                        'highlight' => 'homepage_latest_news_highlight',
                        'description' => 'homepage_latest_news_description',
                        'limit' => 'homepage_latest_news_limit',
                        'limit_max' => 6,
                        'button_text' => 'homepage_latest_news_button_text',
                        'button_url' => 'homepage_latest_news_button_url',
                    ],
                    [
                        'group' => 'testimonials',
                        'title' => 'Customer Testimonials',
                        'note' => 'Menampilkan testimoni customer yang sudah approved.',
                        'show' => 'homepage_testimonials_show',
                        'badge' => 'homepage_testimonials_badge',
                        'title_key' => 'homepage_testimonials_title',
                        'highlight' => 'homepage_testimonials_highlight',
                        'description' => 'homepage_testimonials_description',
                        'limit' => 'homepage_testimonials_limit',
                        'limit_max' => 12,
                        'button_text' => null,
                        'button_url' => null,
                    ],
                ] as $section)
                    <div class="{{ $cardClass }}">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <h2 class="text-2xl font-black text-white">
                                    {{ $section['title'] }}
                                </h2>

                                <p class="mt-2 text-sm text-slate-400">
                                    {{ $section['note'] }}
                                </p>
                            </div>

                            <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                                <input
                                    type="checkbox"
                                    name="{{ $section['show'] }}"
                                    value="1"
                                    @checked($setting($section['group'], $section['show'], true))
                                    class="rounded border-white/10 bg-slate-900 text-violet-600">
                                Tampilkan
                            </label>
                        </div>

                        <div class="mt-6 grid gap-5 lg:grid-cols-2">
                            <div>
                                <label class="{{ $labelClass }}">Badge</label>
                                <input type="text" name="{{ $section['badge'] }}" value="{{ $setting($section['group'], $section['badge'], '') }}" class="{{ $inputClass }}">
                            </div>

                            <div>
                                <label class="{{ $labelClass }}">Limit</label>
                                <input type="number" min="1" max="{{ $section['limit_max'] }}" name="{{ $section['limit'] }}" value="{{ $setting($section['group'], $section['limit'], 3) }}" class="{{ $inputClass }}">
                            </div>

                            <div>
                                <label class="{{ $labelClass }}">Title</label>
                                <input type="text" name="{{ $section['title_key'] }}" value="{{ $setting($section['group'], $section['title_key'], '') }}" class="{{ $inputClass }}">
                            </div>

                            <div>
                                <label class="{{ $labelClass }}">Highlight</label>
                                <input type="text" name="{{ $section['highlight'] }}" value="{{ $setting($section['group'], $section['highlight'], '') }}" class="{{ $inputClass }}">
                            </div>

                            <div class="lg:col-span-2">
                                <label class="{{ $labelClass }}">Description</label>
                                <textarea name="{{ $section['description'] }}" rows="4" class="{{ $textareaClass }}">{{ $setting($section['group'], $section['description'], '') }}</textarea>
                            </div>

                            @if ($section['button_text'] && $section['button_url'])
                                <div>
                                    <label class="{{ $labelClass }}">Button Text</label>
                                    <input type="text" name="{{ $section['button_text'] }}" value="{{ $setting($section['group'], $section['button_text'], '') }}" class="{{ $inputClass }}">
                                </div>

                                <div>
                                    <label class="{{ $labelClass }}">Button URL</label>
                                    <input type="text" name="{{ $section['button_url'] }}" value="{{ $setting($section['group'], $section['button_url'], '') }}" class="{{ $inputClass }}">
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- CONVERSION --}}
            <div x-show="tab === 'conversion'" x-cloak class="space-y-6">
                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Membership CTA
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <label class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span class="text-sm font-black text-white">Tampilkan Membership CTA</span>
                            <input type="checkbox" name="homepage_membership_cta_show" value="1" @checked($setting('membership_cta', 'homepage_membership_cta_show', true)) class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>

                        <label class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span class="text-sm font-black text-white">Tampilkan Paket</span>
                            <input type="checkbox" name="homepage_membership_cta_show_plans" value="1" @checked($setting('membership_cta', 'homepage_membership_cta_show_plans', true)) class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>

                        <div>
                            <label class="{{ $labelClass }}">Badge</label>
                            <input type="text" name="homepage_membership_cta_badge" value="{{ $setting('membership_cta', 'homepage_membership_cta_badge', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Plan Limit</label>
                            <input type="number" min="1" max="6" name="homepage_membership_cta_plan_limit" value="{{ $setting('membership_cta', 'homepage_membership_cta_plan_limit', 3) }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Title</label>
                            <input type="text" name="homepage_membership_cta_title" value="{{ $setting('membership_cta', 'homepage_membership_cta_title', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Highlight</label>
                            <input type="text" name="homepage_membership_cta_highlight" value="{{ $setting('membership_cta', 'homepage_membership_cta_highlight', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Description</label>
                            <textarea name="homepage_membership_cta_description" rows="4" class="{{ $textareaClass }}">{{ $setting('membership_cta', 'homepage_membership_cta_description', '') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Benefit Title</label>
                            <input type="text" name="homepage_membership_cta_benefit_title" value="{{ $setting('membership_cta', 'homepage_membership_cta_benefit_title', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Button Text</label>
                            <input type="text" name="homepage_membership_cta_button_text" value="{{ $setting('membership_cta', 'homepage_membership_cta_button_text', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Button URL</label>
                            <input type="text" name="homepage_membership_cta_button_url" value="{{ $setting('membership_cta', 'homepage_membership_cta_button_url', '/dashboard/membership') }}" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Final CTA
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <label class="lg:col-span-2 flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span class="text-sm font-black text-white">Tampilkan Final CTA</span>
                            <input type="checkbox" name="homepage_final_cta_show" value="1" @checked($setting('final_cta', 'homepage_final_cta_show', true)) class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>

                        <div>
                            <label class="{{ $labelClass }}">Kicker</label>
                            <input type="text" name="homepage_final_cta_kicker" value="{{ $setting('final_cta', 'homepage_final_cta_kicker', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Title</label>
                            <input type="text" name="homepage_final_cta_title" value="{{ $setting('final_cta', 'homepage_final_cta_title', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Description</label>
                            <textarea name="homepage_final_cta_description" rows="4" class="{{ $textareaClass }}">{{ $setting('final_cta', 'homepage_final_cta_description', '') }}</textarea>
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Primary Button Text</label>
                            <input type="text" name="homepage_final_cta_primary_button_text" value="{{ $setting('final_cta', 'homepage_final_cta_primary_button_text', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Primary Button URL</label>
                            <input type="text" name="homepage_final_cta_primary_button_url" value="{{ $setting('final_cta', 'homepage_final_cta_primary_button_url', '/games') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Secondary Button Text</label>
                            <input type="text" name="homepage_final_cta_secondary_button_text" value="{{ $setting('final_cta', 'homepage_final_cta_secondary_button_text', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Secondary Button URL</label>
                            <input type="text" name="homepage_final_cta_secondary_button_url" value="{{ $setting('final_cta', 'homepage_final_cta_secondary_button_url', '/register') }}" class="{{ $inputClass }}">
                        </div>

                        <label class="lg:col-span-2 flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                            <span class="text-sm font-black text-white">Secondary Button khusus Guest</span>
                            <input type="checkbox" name="homepage_final_cta_secondary_guest_only" value="1" @checked($setting('final_cta', 'homepage_final_cta_secondary_guest_only', true)) class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                        </label>
                    </div>
                </div>
            </div>

            {{-- FOOTER --}}
            <div x-show="tab === 'footer'" x-cloak class="space-y-6">
                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Footer Builder
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Footer Text</label>
                            <textarea name="footer_text" rows="4" class="{{ $textareaClass }}">{{ $setting('footer', 'footer_text', '') }}</textarea>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">Copyright</label>
                            <input type="text" name="footer_copyright" value="{{ $setting('footer', 'footer_copyright', '') }}" class="{{ $inputClass }}">
                        </div>

                        @foreach ([
                            'footer_show_social_links' => 'Social Links',
                            'footer_show_tagline_badge' => 'Tagline Badge',
                            'footer_show_contact_cards' => 'Contact Cards',
                            'footer_show_contact_details' => 'Contact Details',
                        ] as $name => $label)
                            <label class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4">
                                <span class="text-sm font-black text-white">{{ $label }}</span>
                                <input type="checkbox" name="{{ $name }}" value="1" @checked($setting('footer', $name, true)) class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600">
                            </label>
                        @endforeach

                        <div>
                            <label class="{{ $labelClass }}">Instagram URL</label>
                            <input type="text" name="social_instagram_url" value="{{ $setting('footer', 'social_instagram_url', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">TikTok URL</label>
                            <input type="text" name="social_tiktok_url" value="{{ $setting('footer', 'social_tiktok_url', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Facebook URL</label>
                            <input type="text" name="social_facebook_url" value="{{ $setting('footer', 'social_facebook_url', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Menu Title</label>
                            <input type="text" name="footer_menu_title" value="{{ $setting('footer', 'footer_menu_title', 'Menu') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Support Title</label>
                            <input type="text" name="footer_support_title" value="{{ $setting('footer', 'footer_support_title', 'Support') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Contact Title</label>
                            <input type="text" name="footer_contact_title" value="{{ $setting('footer', 'footer_contact_title', 'Kontak') }}" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Footer Menu Links
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        @foreach ($footerMenuItems as $index => $item)
                            <div class="rounded-3xl border border-white/10 bg-slate-950 p-5">
                                <p class="mb-4 font-black text-white">
                                    Menu {{ $index + 1 }}
                                </p>

                                <label class="{{ $labelClass }}">Label</label>
                                <input type="text" name="{{ $item['label_key'] }}" value="{{ old($item['label_key'], $item['label']) }}" class="{{ $inputClass }}">

                                <label class="{{ $labelClass }} mt-4">URL</label>
                                <input type="text" name="{{ $item['url_key'] }}" value="{{ old($item['url_key'], $item['url']) }}" class="{{ $inputClass }}">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Footer Support Links
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-3">
                        @foreach ($footerSupportItems as $index => $item)
                            <div class="rounded-3xl border border-white/10 bg-slate-950 p-5">
                                <p class="mb-4 font-black text-white">
                                    Support {{ $index + 1 }}
                                </p>

                                <label class="{{ $labelClass }}">Label</label>
                                <input type="text" name="{{ $item['label_key'] }}" value="{{ old($item['label_key'], $item['label']) }}" class="{{ $inputClass }}">

                                <label class="{{ $labelClass }} mt-4">URL</label>
                                <input type="text" name="{{ $item['url_key'] }}" value="{{ old($item['url_key'], $item['url']) }}" class="{{ $inputClass }}">

                                <label class="mt-4 flex items-center gap-3 text-sm text-slate-300">
                                    <input type="checkbox" name="{{ $item['external_key'] }}" value="1" @checked(old($item['external_key'], $item['external'])) class="rounded border-white/10 bg-slate-900 text-violet-600">
                                    External Link
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        Bottom Badges
                    </h2>

                    <div class="mt-6 grid gap-5 lg:grid-cols-3">
                        @foreach ($footerBadges as $index => $badge)
                            <div>
                                <label class="{{ $labelClass }}">Badge {{ $index + 1 }}</label>
                                <input type="text" name="{{ $badge['key'] }}" value="{{ old($badge['key'], $badge['value']) }}" class="{{ $inputClass }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- SEO --}}
            <div x-show="tab === 'seo'" x-cloak class="space-y-6">
                <div class="{{ $cardClass }}">
                    <h2 class="text-2xl font-black text-white">
                        SEO Settings
                    </h2>

                    <p class="mt-2 text-sm text-slate-400">
                        Atur meta title, description, keywords, robots, dan OG image.
                    </p>

                    <div class="mt-6 grid gap-5 lg:grid-cols-2">
                        <div>
                            <label class="{{ $labelClass }}">SEO Title</label>
                            <input type="text" name="seo_title" value="{{ $setting('seo', 'seo_title', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div>
                            <label class="{{ $labelClass }}">Robots</label>
                            <select name="seo_robots" class="{{ $selectClass }}">
                                @foreach ([
                                    'index,follow' => 'index,follow',
                                    'index,nofollow' => 'index,nofollow',
                                    'noindex,follow' => 'noindex,follow',
                                    'noindex,nofollow' => 'noindex,nofollow',
                                ] as $value => $label)
                                    <option value="{{ $value }}" @selected($setting('seo', 'seo_robots', 'index,follow') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">SEO Description</label>
                            <textarea name="seo_description" rows="4" class="{{ $textareaClass }}">{{ $setting('seo', 'seo_description', '') }}</textarea>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">SEO Keywords</label>
                            <input type="text" name="seo_keywords" value="{{ $setting('seo', 'seo_keywords', '') }}" class="{{ $inputClass }}">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="{{ $labelClass }}">OG Image URL</label>
                            <div class="flex gap-2">
                                <input id="seo_og_image_url" type="text" name="seo_og_image_url" value="{{ $setting('seo', 'seo_og_image_url', '') }}" class="{{ $inputClass }}">
                                <button type="button" @click="openMediaPicker('seo_og_image_url')" class="shrink-0 rounded-2xl border border-white/10 px-4 font-bold text-white hover:bg-white/10">Media</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BOTTOM SAVE --}}
            <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-slate-400">
                        Sudah selesai mengatur CMS? Klik tombol simpan.
                    </p>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-6 py-3 font-black text-white hover:bg-violet-700">
                        Simpan Semua Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- MEDIA PICKER MODAL --}}
    <div
        x-show="mediaPickerOpen"
        x-cloak
        class="fixed inset-0 z-[120] overflow-y-auto bg-black/70 px-4 py-8 backdrop-blur-sm">

        <div class="mx-auto max-w-5xl rounded-[32px] border border-white/10 bg-slate-900 shadow-2xl shadow-black/50">
            <div class="flex items-start justify-between gap-4 border-b border-white/10 p-6">
                <div>
                    <h2 class="text-2xl font-black text-white">
                        Pilih Media
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Klik gambar untuk memasukkan URL ke field aktif.
                    </p>
                </div>

                <button
                    type="button"
                    @click="mediaPickerOpen = false"
                    class="rounded-2xl border border-white/10 px-4 py-2 font-black text-white hover:bg-white/10">
                    ✕
                </button>
            </div>

            <div class="max-h-[72vh] overflow-y-auto p-6">
                @if ($mediaFiles->count() > 0)
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($mediaFiles as $media)
                            <button
                                type="button"
                                @click="chooseMedia('{{ $media->publicUrl() }}')"
                                class="group overflow-hidden rounded-3xl border border-white/10 bg-slate-950 text-left hover:border-violet-500/40">

                                <img
                                    src="{{ $media->publicUrl() }}"
                                    alt="{{ $media->alt_text ?? $media->name }}"
                                    class="h-36 w-full object-cover transition group-hover:scale-105">

                                <div class="p-4">
                                    <p class="truncate text-sm font-black text-white">
                                        {{ $media->name }}
                                    </p>

                                    <p class="mt-1 truncate text-xs text-slate-500">
                                        {{ $media->folder?->name ?? 'Root' }}
                                    </p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-3xl border border-dashed border-white/10 bg-slate-950 p-10 text-center">
                        <h3 class="text-2xl font-black text-white">
                            Belum ada media
                        </h3>

                        <p class="mt-2 text-slate-400">
                            Upload gambar dari Media Manager terlebih dahulu.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<script>
    function cmsBuilderUi() {
        return {
            tab: 'website',
            mediaPickerOpen: false,
            mediaTarget: null,

            openMediaPicker(targetId) {
                this.mediaTarget = targetId;
                this.mediaPickerOpen = true;
            },

            chooseMedia(url) {
                if (!this.mediaTarget) {
                    return;
                }

                const input = document.getElementById(this.mediaTarget);

                if (input) {
                    input.value = url;
                    input.dispatchEvent(new Event('input'));
                }

                this.mediaPickerOpen = false;
                this.mediaTarget = null;
            }
        };
    }
</script>

@endsection
