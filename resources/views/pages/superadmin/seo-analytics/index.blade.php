@extends('layouts.superadmin')

@section('content')

<section
    x-data="seoAnalyticsManager()"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Marketing & Visibility
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                SEO & Analytics Settings
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola tracking analytics, conversion events, metadata sosial, sitemap, robots.txt, dan konfigurasi SEO teknis website.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="testTracking()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                📡 Test Tracking

            </button>

            <button
                type="button"
                @click="saveAllSettings()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                💾 Save Settings

            </button>

        </div>

    </div>

    {{-- =========================================================
        OVERVIEW HERO
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ SEO Monitoring Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Tingkatkan Visibilitas

                    <span class="gradient-text block">
                        dan Pantau Conversion
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Gunakan analytics dan SEO teknis untuk memahami trafik, memantau conversion, dan membantu halaman website tampil lebih baik pada mesin pencarian.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[420px]">

                @foreach([
                    [
                        'title' => 'Tracking Providers',
                        'value' => '3',
                        'icon' => '📡',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Tracked Events',
                        'value' => '10',
                        'icon' => '🎯',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Sitemap Status',
                        'value' => 'Active',
                        'icon' => '🗺️',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Robots.txt',
                        'value' => 'Ready',
                        'icon' => '🤖',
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
        NAVIGATION TABS
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-3 sm:p-4">

        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-5">

            <template
                x-for="tab in tabs"
                :key="tab.id">

                <button
                    type="button"
                    @click="activeTab = tab.id"
                    :class="activeTab === tab.id
                        ? 'bg-violet-600 text-white'
                        : 'bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white'"
                    class="rounded-2xl px-3 py-3 text-xs font-bold transition sm:px-4 sm:py-3.5 sm:text-sm">

                    <span x-text="tab.icon"></span>

                    <span
                        x-text="tab.label"
                        class="ml-1">
                    </span>

                </button>

            </template>

        </div>

    </article>

    {{-- =========================================================
        TAB 1 — TRACKING PROVIDERS
    ========================================================== --}}
    <article
        x-show="activeTab === 'providers'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                Analytics Providers
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Tracking Integrations
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Aktifkan provider tracking yang diperlukan untuk memantau trafik dan conversion website.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">

            {{-- Google Analytics --}}
            <article
                :class="analytics.ga4.enabled
                    ? 'border-green-500/20 bg-green-500/10'
                    : 'border-white/10 bg-white/5'"
                class="rounded-3xl border p-4 transition sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">
                        📊
                    </div>

                    <button
                        type="button"
                        @click="analytics.ga4.enabled = !analytics.ga4.enabled"
                        :class="analytics.ga4.enabled
                            ? 'bg-green-500/20 text-green-300'
                            : 'bg-gray-500/20 text-gray-400'"
                        class="rounded-xl px-3 py-2 text-[10px] font-black transition">

                        <span x-text="analytics.ga4.enabled ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

                <h3 class="mt-5 font-black">
                    Google Analytics 4
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Pantau page view, user behavior, session, dan conversion melalui GA4.
                </p>

                <div class="mt-5">

                    <label
                        for="ga4_measurement_id"
                        class="block text-sm font-semibold text-gray-300">

                        Measurement ID

                    </label>

                    <input
                        id="ga4_measurement_id"
                        name="ga4_measurement_id"
                        x-model="analytics.ga4.measurementId"
                        type="text"
                        :disabled="!analytics.ga4.enabled"
                        placeholder="G-XXXXXXXXXX"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                </div>

            </article>

            {{-- Google Tag Manager --}}
            <article
                :class="analytics.gtm.enabled
                    ? 'border-green-500/20 bg-green-500/10'
                    : 'border-white/10 bg-white/5'"
                class="rounded-3xl border p-4 transition sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">
                        🏷️
                    </div>

                    <button
                        type="button"
                        @click="analytics.gtm.enabled = !analytics.gtm.enabled"
                        :class="analytics.gtm.enabled
                            ? 'bg-green-500/20 text-green-300'
                            : 'bg-gray-500/20 text-gray-400'"
                        class="rounded-xl px-3 py-2 text-[10px] font-black transition">

                        <span x-text="analytics.gtm.enabled ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

                <h3 class="mt-5 font-black">
                    Google Tag Manager
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Kelola script marketing dan event tracking melalui satu container.
                </p>

                <div class="mt-5">

                    <label
                        for="gtm_container_id"
                        class="block text-sm font-semibold text-gray-300">

                        Container ID

                    </label>

                    <input
                        id="gtm_container_id"
                        name="gtm_container_id"
                        x-model="analytics.gtm.containerId"
                        type="text"
                        :disabled="!analytics.gtm.enabled"
                        placeholder="GTM-XXXXXXX"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </article>

            {{-- Meta Pixel --}}
            <article
                :class="analytics.metaPixel.enabled
                    ? 'border-green-500/20 bg-green-500/10'
                    : 'border-white/10 bg-white/5'"
                class="rounded-3xl border p-4 transition sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-500/20 text-xl">
                        📘
                    </div>

                    <button
                        type="button"
                        @click="analytics.metaPixel.enabled = !analytics.metaPixel.enabled"
                        :class="analytics.metaPixel.enabled
                            ? 'bg-green-500/20 text-green-300'
                            : 'bg-gray-500/20 text-gray-400'"
                        class="rounded-xl px-3 py-2 text-[10px] font-black transition">

                        <span x-text="analytics.metaPixel.enabled ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

                <h3 class="mt-5 font-black">
                    Meta Pixel
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Pantau conversion dari Facebook dan Instagram Ads.
                </p>

                <div class="mt-5">

                    <label
                        for="meta_pixel_id"
                        class="block text-sm font-semibold text-gray-300">

                        Pixel ID

                    </label>

                    <input
                        id="meta_pixel_id"
                        name="meta_pixel_id"
                        x-model="analytics.metaPixel.pixelId"
                        type="text"
                        :disabled="!analytics.metaPixel.enabled"
                        placeholder="123456789012345"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                </div>

            </article>

        </div>

        <article class="mt-6 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

            <h3 class="font-black text-yellow-300">
                ⚠ Tracking Script Injection
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                Pada tahap backend, hanya ID provider yang disimpan. Script tracking harus dibuat melalui komponen Blade terkontrol agar pengguna tidak dapat memasukkan JavaScript bebas.
            </p>

        </article>

        <button
            type="button"
            @click="saveProviderSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Tracking Providers

        </button>

    </article>

    {{-- =========================================================
        TAB 2 — SEO TECHNICAL
    ========================================================== --}}
    <article
        x-show="activeTab === 'technical'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                Technical SEO
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                SEO Technical Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur domain utama, canonical URL, Search Console verification, sitemap, dan perilaku crawling mesin pencarian.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- General SEO --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    General SEO Configuration
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="site_base_url"
                            class="block text-sm font-semibold text-gray-300">

                            Website Base URL *

                        </label>

                        <input
                            id="site_base_url"
                            name="site_base_url"
                            x-model="technical.baseUrl"
                            type="text"
                            placeholder="https://topupgame.example.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                    </div>

                    <div>

                        <label
                            for="canonical_url"
                            class="block text-sm font-semibold text-gray-300">

                            Default Canonical URL

                        </label>

                        <input
                            id="canonical_url"
                            name="canonical_url"
                            x-model="technical.canonicalUrl"
                            type="text"
                            placeholder="https://topupgame.example.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                    </div>

                    <div>

                        <label
                            for="search_console_verification"
                            class="block text-sm font-semibold text-gray-300">

                            Google Search Console Verification

                        </label>

                        <input
                            id="search_console_verification"
                            name="search_console_verification"
                            x-model="technical.searchConsoleVerification"
                            type="text"
                            placeholder="Masukkan verification token"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                    </div>

                    <button
                        type="button"
                        @click="technical.indexingEnabled = !technical.indexingEnabled"
                        :class="technical.indexingEnabled
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-red-500/20 bg-red-500/10 text-red-300'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            🔎 Allow Search Engine Indexing
                        </span>

                        <span x-text="technical.indexingEnabled ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

            </article>

            {{-- Sitemap --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Sitemap Settings
                </h3>

                <div class="mt-5 space-y-5">

                    <button
                        type="button"
                        @click="technical.sitemapEnabled = !technical.sitemapEnabled"
                        :class="technical.sitemapEnabled
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            🗺️ Enable XML Sitemap
                        </span>

                        <span x-text="technical.sitemapEnabled ? 'ON' : 'OFF'"></span>

                    </button>

                    <div>

                        <label
                            for="sitemap_frequency"
                            class="block text-sm font-semibold text-gray-300">

                            Sitemap Update Frequency

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="sitemap_frequency"
                                name="sitemap_frequency"
                                x-model="technical.sitemapFrequency"
                                :disabled="!technical.sitemapEnabled"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                                <option value="hourly">
                                    Hourly
                                </option>

                                <option value="daily">
                                    Daily
                                </option>

                                <option value="weekly">
                                    Weekly
                                </option>

                                <option value="manual">
                                    Manual Only
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="sitemap_url"
                            class="block text-sm font-semibold text-gray-300">

                            Sitemap URL

                        </label>

                        <div class="mt-3 flex flex-col gap-3 min-[520px]:flex-row">

                            <input
                                id="sitemap_url"
                                name="sitemap_url"
                                :value="sitemapUrl()"
                                type="text"
                                readonly
                                class="min-w-0 flex-1 rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-cyan-300">

                            <button
                                type="button"
                                @click="copyText(sitemapUrl(), 'Sitemap URL')"
                                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                📋 Copy

                            </button>

                        </div>

                    </div>

                    <button
                        type="button"
                        @click="generateSitemap()"
                        :disabled="!technical.sitemapEnabled"
                        class="w-full rounded-2xl border border-green-500/20 bg-green-500/10 px-5 py-3.5 text-sm font-bold text-green-300 transition hover:bg-green-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                        🔄 Generate Sitemap Preview

                    </button>

                </div>

            </article>

        </div>

        <button
            type="button"
            @click="saveTechnicalSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Technical SEO Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 3 — ROBOTS.TXT
    ========================================================== --}}
    <article
        x-show="activeTab === 'robots'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Crawling Rules
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Robots.txt Preview
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur halaman yang dapat dan tidak dapat diakses crawler mesin pencarian.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">

            {{-- Editor --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-center min-[440px]:justify-between">

                    <h3 class="font-black">
                        Robots.txt Content
                    </h3>

                    <button
                        type="button"
                        @click="copyText(robotsContent(), 'Robots.txt')"
                        class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                        📋 Copy Robots.txt

                    </button>

                </div>

                <div class="mt-5 overflow-x-auto rounded-3xl border border-white/10 bg-slate-950 p-5">

                    <pre
                        x-text="robotsContent()"
                        class="whitespace-pre-wrap break-words font-mono text-xs leading-7 text-green-300"></pre>

                </div>

            </article>

            {{-- Rules --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Crawling Configuration
                </h3>

                <div class="mt-5 space-y-3">

                    <template
                        x-for="rule in robotsRules"
                        :key="rule.id">

                        <button
                            type="button"
                            @click="rule.enabled = !rule.enabled"
                            :class="rule.enabled
                                ? 'border-green-500/20 bg-green-500/10'
                                : 'border-white/10 bg-slate-950/50'"
                            class="flex w-full items-start justify-between gap-4 rounded-2xl border p-4 text-left transition hover:bg-white/10">

                            <div class="min-w-0">

                                <h4
                                    x-text="rule.title"
                                    class="text-sm font-black">
                                </h4>

                                <p
                                    x-text="rule.path"
                                    class="mt-2 wrap-break-word font-mono text-xs text-yellow-300">
                                </p>

                            </div>

                            <span
                                x-text="rule.enabled ? 'ON' : 'OFF'"
                                :class="rule.enabled
                                    ? 'text-green-300'
                                    : 'text-gray-500'"
                                class="shrink-0 text-[10px] font-black">
                            </span>

                        </button>

                    </template>

                </div>

            </article>

        </div>

        <article class="mt-6 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

            <h3 class="font-black text-yellow-300">
                ⚠ Jangan Memblokir Halaman Publik Utama
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                Pastikan halaman game, produk, promo, dan artikel tetap dapat diakses crawler agar website dapat ditemukan melalui mesin pencarian.
            </p>

        </article>

        <button
            type="button"
            @click="saveRobotsSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Robots.txt Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 4 — SOCIAL SHARE
    ========================================================== --}}
    <article
        x-show="activeTab === 'social'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-blue-400">
                Social Preview
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Social Share Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur tampilan default ketika halaman website dibagikan ke media sosial atau aplikasi chat.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_420px]">

            {{-- Form --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Open Graph Metadata
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="og_title"
                            class="block text-sm font-semibold text-gray-300">

                            Open Graph Title *

                        </label>

                        <input
                            id="og_title"
                            name="og_title"
                            x-model="social.ogTitle"
                            type="text"
                            maxlength="70"
                            placeholder="TOPUPGAME - Top Up Game Cepat dan Aman"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                    </div>

                    <div>

                        <label
                            for="og_description"
                            class="block text-sm font-semibold text-gray-300">

                            Open Graph Description *

                        </label>

                        <textarea
                            id="og_description"
                            name="og_description"
                            x-model="social.ogDescription"
                            rows="4"
                            maxlength="160"
                            placeholder="Top up game cepat, aman, dan murah..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label
                            for="og_image"
                            class="block text-sm font-semibold text-gray-300">

                            Open Graph Image URL

                        </label>

                        <input
                            id="og_image"
                            name="og_image"
                            x-model="social.ogImage"
                            type="text"
                            placeholder="https://example.com/og-image.webp"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                    </div>

                    <div>

                        <label
                            for="twitter_card_type"
                            class="block text-sm font-semibold text-gray-300">

                            Twitter Card Type

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="twitter_card_type"
                                name="twitter_card_type"
                                x-model="social.twitterCard"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20">

                                <option value="summary_large_image">
                                    Summary Large Image
                                </option>

                                <option value="summary">
                                    Summary
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

            </article>

            {{-- Preview --}}
            <article class="overflow-hidden rounded-3xl border border-blue-500/20 bg-white">

                <img
                    :src="social.ogImage || defaultOgImage"
                    alt="Social Share Preview"
                    class="aspect-video w-full object-cover">

                <div class="space-y-3 p-5">

                    <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">
                        topupgame.example.com
                    </p>

                    <h3
                        x-text="social.ogTitle || 'Open Graph Title'"
                        class="wrap-break-word text-lg font-black text-slate-900">
                    </h3>

                    <p
                        x-text="social.ogDescription || 'Open Graph description akan tampil di sini.'"
                        class="text-sm leading-relaxed text-slate-600">
                    </p>

                </div>

            </article>

        </div>

        <button
            type="button"
            @click="saveSocialSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Social Share Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 5 — EVENTS & CONVERSION
    ========================================================== --}}
    <article
        x-show="activeTab === 'events'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-red-400">
                Conversion Tracking
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Analytics Event Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Aktifkan event yang perlu dikirim ke analytics provider untuk mengukur perjalanan pengguna dan hasil campaign.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-2">

            <template
                x-for="event in trackingEvents"
                :key="event.id">

                <article
                    :class="event.enabled
                        ? 'border-green-500/20 bg-green-500/10'
                        : 'border-white/10 bg-white/5'"
                    class="rounded-3xl border p-4 transition sm:p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div class="min-w-0">

                            <div class="flex items-center gap-3">

                                <span
                                    x-text="event.icon"
                                    class="text-xl">
                                </span>

                                <h3
                                    x-text="event.title"
                                    class="font-black">
                                </h3>

                            </div>

                            <p
                                x-text="event.description"
                                class="mt-3 text-sm leading-relaxed text-gray-400">
                            </p>

                            <p
                                x-text="event.eventName"
                                class="mt-3 wrap-break-word font-mono text-xs font-black text-cyan-300">
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="event.enabled = !event.enabled"
                            :class="event.enabled
                                ? 'bg-green-500/20 text-green-300'
                                : 'bg-gray-500/20 text-gray-400'"
                            class="shrink-0 rounded-xl px-3 py-2 text-[10px] font-black transition">

                            <span x-text="event.enabled ? 'ON' : 'OFF'"></span>

                        </button>

                    </div>

                    <div
                        x-show="event.enabled"
                        x-transition.opacity.duration.200ms
                        class="mt-5">

                        <p class="text-xs font-semibold text-gray-400">
                            Send to Providers
                        </p>

                        <div class="mt-3 flex flex-wrap gap-2">

                            <template
                                x-for="provider in event.providers"
                                :key="provider.id">

                                <button
                                    type="button"
                                    @click="provider.enabled = !provider.enabled"
                                    :class="provider.enabled
                                        ? 'border-violet-500/20 bg-violet-500/10 text-violet-300'
                                        : 'border-white/10 bg-white/5 text-gray-500'"
                                    class="rounded-full border px-3 py-2 text-[10px] font-bold transition hover:bg-white/10">

                                    <span x-text="provider.label"></span>

                                </button>

                            </template>

                        </div>

                    </div>

                </article>

            </template>

        </div>

        <article class="mt-6 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4 sm:p-5">

            <h3 class="font-black text-cyan-300">
                Event Payload Preview
            </h3>

            <div class="mt-4 overflow-x-auto rounded-2xl bg-slate-950 p-4">

                <pre class="whitespace-pre-wrap break-words font-mono text-xs leading-7 text-gray-300">{
    "event": "purchase",
    "transaction_id": "TRX202605280001",
    "currency": "IDR",
    "value": 68500,
    "game": "Mobile Legends",
    "product": "86 Diamonds"
}</pre>

            </div>

        </article>

        <button
            type="button"
            @click="saveEventSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Tracking Events

        </button>

    </article>

</section>

<script>
    function seoAnalyticsManager()
    {
        return {
            activeTab:
                'providers',

            tabs: [
                {
                    id: 'providers',
                    icon: '📡',
                    label: 'Providers',
                },
                {
                    id: 'technical',
                    icon: '🔎',
                    label: 'Technical SEO',
                },
                {
                    id: 'robots',
                    icon: '🤖',
                    label: 'Robots.txt',
                },
                {
                    id: 'social',
                    icon: '📘',
                    label: 'Social Share',
                },
                {
                    id: 'events',
                    icon: '🎯',
                    label: 'Events',
                },
            ],

            defaultOgImage:
                'https://placehold.co/1200x630/4c1d95/ffffff?text=TOPUPGAME',

            analytics: {
                ga4: {
                    enabled:
                        true,
                    measurementId:
                        'G-DEMO123456',
                },
                gtm: {
                    enabled:
                        true,
                    containerId:
                        'GTM-DEMO123',
                },
                metaPixel: {
                    enabled:
                        false,
                    pixelId:
                        '',
                },
            },

            technical: {
                baseUrl:
                    'https://topupgame.example.com',
                canonicalUrl:
                    'https://topupgame.example.com',
                searchConsoleVerification:
                    'demo-search-console-verification-token',
                indexingEnabled:
                    true,
                sitemapEnabled:
                    true,
                sitemapFrequency:
                    'daily',
            },

            robotsRules: [
                {
                    id:
                        'admin',
                    title:
                        'Block Admin Panel',
                    path:
                        '/admin/',
                    enabled:
                        true,
                },
                {
                    id:
                        'superadmin',
                    title:
                        'Block Super Admin Panel',
                    path:
                        '/superadmin/',
                    enabled:
                        true,
                },
                {
                    id:
                        'login',
                    title:
                        'Block Login Page',
                    path:
                        '/login',
                    enabled:
                        true,
                },
                {
                    id:
                        'register',
                    title:
                        'Block Registration Page',
                    path:
                        '/register',
                    enabled:
                        true,
                },
                {
                    id:
                        'checkout',
                    title:
                        'Block Checkout Process',
                    path:
                        '/checkout/',
                    enabled:
                        true,
                },
                {
                    id:
                        'user-dashboard',
                    title:
                        'Block User Dashboard',
                    path:
                        '/dashboard/',
                    enabled:
                        true,
                },
            ],

            social: {
                ogTitle:
                    'TOPUPGAME - Top Up Game Cepat dan Aman',
                ogDescription:
                    'Top up game online cepat, aman, dan murah untuk Mobile Legends, Free Fire, Valorant, PUBG Mobile, dan game populer lainnya.',
                ogImage:
                    'https://placehold.co/1200x630/4c1d95/ffffff?text=TOPUPGAME',
                twitterCard:
                    'summary_large_image',
            },

            trackingEvents: [
                {
                    id:
                        'page-view',
                    icon:
                        '👁️',
                    title:
                        'Page View',
                    eventName:
                        'page_view',
                    description:
                        'Kirim event ketika pengguna membuka halaman publik.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                        {
                            id: 'meta',
                            label: 'Meta Pixel',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'view-game',
                    icon:
                        '🎮',
                    title:
                        'View Game',
                    eventName:
                        'view_game',
                    description:
                        'Kirim event ketika pengguna membuka detail game.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                        {
                            id: 'meta',
                            label: 'Meta Pixel',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'view-product',
                    icon:
                        '💎',
                    title:
                        'View Product',
                    eventName:
                        'view_item',
                    description:
                        'Kirim event ketika pengguna memilih produk top up.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                        {
                            id: 'meta',
                            label: 'Meta Pixel',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'begin-checkout',
                    icon:
                        '🛒',
                    title:
                        'Begin Checkout',
                    eventName:
                        'begin_checkout',
                    description:
                        'Kirim event ketika pengguna mulai melakukan checkout.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                        {
                            id: 'meta',
                            label: 'Meta Pixel',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'payment-selected',
                    icon:
                        '💳',
                    title:
                        'Payment Method Selected',
                    eventName:
                        'add_payment_info',
                    description:
                        'Kirim event ketika pengguna memilih metode pembayaran.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                        {
                            id: 'meta',
                            label: 'Meta Pixel',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'transaction-created',
                    icon:
                        '🧾',
                    title:
                        'Transaction Created',
                    eventName:
                        'transaction_created',
                    description:
                        'Kirim event ketika invoice transaksi berhasil dibuat.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                        {
                            id: 'meta',
                            label: 'Meta Pixel',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'purchase',
                    icon:
                        '✅',
                    title:
                        'Purchase Success',
                    eventName:
                        'purchase',
                    description:
                        'Kirim conversion ketika pembayaran dan top up berhasil.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                        {
                            id: 'meta',
                            label: 'Meta Pixel',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'registration',
                    icon:
                        '👤',
                    title:
                        'User Registration',
                    eventName:
                        'sign_up',
                    description:
                        'Kirim event ketika pengguna berhasil membuat akun.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                    ],
                },
                {
                    id:
                        'member-upgrade',
                    icon:
                        '⭐',
                    title:
                        'Member Upgrade',
                    eventName:
                        'member_upgrade',
                    description:
                        'Kirim event ketika pengguna melakukan upgrade membership.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                    ],
                },
                {
                    id:
                        'promo-click',
                    icon:
                        '🎁',
                    title:
                        'Promo Click',
                    eventName:
                        'select_promotion',
                    description:
                        'Kirim event ketika pengguna membuka promo tertentu.',
                    enabled:
                        true,
                    providers: [
                        {
                            id: 'ga4',
                            label: 'GA4',
                            enabled: true,
                        },
                        {
                            id: 'gtm',
                            label: 'GTM',
                            enabled: true,
                        },
                    ],
                },
            ],

            validateProviders()
            {
                if (
                    this.analytics.ga4.enabled &&
                    this.analytics.ga4.measurementId
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Measurement ID Google Analytics wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.analytics.gtm.enabled &&
                    this.analytics.gtm.containerId
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Container ID Google Tag Manager wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.analytics.metaPixel.enabled &&
                    this.analytics.metaPixel.pixelId
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Meta Pixel ID wajib diisi.'
                    );

                    return false;
                }

                return true;
            },

            validateTechnical()
            {
                if (
                    this.technical.baseUrl
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Website base URL wajib diisi.'
                    );

                    return false;
                }

                return true;
            },

            validateSocial()
            {
                if (
                    this.social.ogTitle
                        .trim() === '' ||
                    this.social.ogDescription
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Open Graph title dan description wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.social.ogTitle.length > 70
                )
                {
                    showToast(
                        'warning',
                        'Open Graph title maksimal 70 karakter.'
                    );

                    return false;
                }

                if (
                    this.social.ogDescription.length > 160
                )
                {
                    showToast(
                        'warning',
                        'Open Graph description maksimal 160 karakter.'
                    );

                    return false;
                }

                return true;
            },

            sitemapUrl()
            {
                const baseUrl =
                    this.technical.baseUrl
                        .trim()
                        .replace(/\/+$/g, '');

                return `${baseUrl}/sitemap.xml`;
            },

            robotsContent()
            {
                const baseUrl =
                    this.technical.baseUrl
                        .trim()
                        .replace(/\/+$/g, '');

                const disallowRules =
                    this.robotsRules
                        .filter((rule) => {
                            return rule.enabled;
                        })
                        .map((rule) => {
                            return `Disallow: ${rule.path}`;
                        })
                        .join('\n');

                const indexingRule =
                    this.technical.indexingEnabled
                        ? 'Allow: /'
                        : 'Disallow: /';

                return `User-agent: *
${indexingRule}
${disallowRules}

Sitemap: ${baseUrl}/sitemap.xml`;
            },

            saveProviderSettings()
            {
                if (!this.validateProviders())
                {
                    return;
                }

                showToast(
                    'success',
                    'Tracking providers berhasil disimpan sebagai preview UI.'
                );
            },

            saveTechnicalSettings()
            {
                if (!this.validateTechnical())
                {
                    return;
                }

                showToast(
                    'success',
                    'Technical SEO settings berhasil disimpan sebagai preview UI.'
                );
            },

            saveRobotsSettings()
            {
                if (!this.validateTechnical())
                {
                    return;
                }

                showToast(
                    'success',
                    'Robots.txt settings berhasil disimpan sebagai preview UI.'
                );
            },

            saveSocialSettings()
            {
                if (!this.validateSocial())
                {
                    return;
                }

                showToast(
                    'success',
                    'Social share settings berhasil disimpan sebagai preview UI.'
                );
            },

            saveEventSettings()
            {
                showToast(
                    'success',
                    'Tracking events berhasil disimpan sebagai preview UI.'
                );
            },

            saveAllSettings()
            {
                if (
                    !this.validateProviders() ||
                    !this.validateTechnical() ||
                    !this.validateSocial()
                )
                {
                    return;
                }

                showToast(
                    'success',
                    'Seluruh SEO dan analytics settings berhasil disimpan sebagai preview UI.'
                );
            },

            generateSitemap()
            {
                if (!this.technical.sitemapEnabled)
                {
                    showToast(
                        'warning',
                        'Aktifkan XML sitemap terlebih dahulu.'
                    );

                    return;
                }

                showToast(
                    'success',
                    'Sitemap XML berhasil dibuat sebagai preview UI.'
                );
            },

            testTracking()
            {
                if (!this.validateProviders())
                {
                    return;
                }

                showToast(
                    'success',
                    'Tracking provider berhasil diuji sebagai preview UI.'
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
