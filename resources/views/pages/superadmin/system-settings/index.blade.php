@extends('layouts.superadmin')

@section('content')

<section
    x-data="systemSettingsManager()"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                System Configuration
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                System Settings
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola identitas website, branding, SEO, transaksi, maintenance mode, dan pengaturan akses pengguna.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="resetSettings()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                ↺ Reset Preview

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
                    ✅ Centralized Configuration Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Kelola Website

                    <span class="gradient-text block">
                        Tanpa Mengubah Coding
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Seluruh konfigurasi utama dapat diatur melalui Super Admin Panel agar website mudah digunakan dan dijual kembali.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[420px]">

                @foreach([
                    [
                        'title' => 'Settings Groups',
                        'value' => '6',
                        'icon' => '⚙️',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Website Status',
                        'value' => 'Online',
                        'icon' => '🌐',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Guest Checkout',
                        'value' => 'Active',
                        'icon' => '🛒',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Maintenance',
                        'value' => 'Off',
                        'icon' => '🛠️',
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

        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-6">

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
        TAB 1 — WEBSITE IDENTITY
    ========================================================== --}}
    <article
        x-show="activeTab === 'identity'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Website Branding
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Website Identity
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur nama website, tagline, logo, favicon, dan informasi dasar branding.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">

            {{-- Form --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    General Information
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="site_name"
                            class="block text-sm font-semibold text-gray-300">

                            Website Name *

                        </label>

                        <input
                            id="site_name"
                            name="site_name"
                            x-model="identity.siteName"
                            type="text"
                            placeholder="Contoh: TOPUPGAME"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label
                            for="site_tagline"
                            class="block text-sm font-semibold text-gray-300">

                            Website Tagline

                        </label>

                        <input
                            id="site_tagline"
                            name="site_tagline"
                            x-model="identity.tagline"
                            type="text"
                            placeholder="Top up game cepat, aman, dan murah."
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label
                            for="site_description"
                            class="block text-sm font-semibold text-gray-300">

                            Short Description

                        </label>

                        <textarea
                            id="site_description"
                            name="site_description"
                            x-model="identity.description"
                            rows="4"
                            placeholder="Deskripsi singkat website..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label
                            for="site_logo_url"
                            class="block text-sm font-semibold text-gray-300">

                            Logo URL

                        </label>

                        <input
                            id="site_logo_url"
                            name="site_logo_url"
                            x-model="identity.logoUrl"
                            type="text"
                            placeholder="https://example.com/logo.webp"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label
                            for="site_favicon_url"
                            class="block text-sm font-semibold text-gray-300">

                            Favicon URL

                        </label>

                        <input
                            id="site_favicon_url"
                            name="site_favicon_url"
                            x-model="identity.faviconUrl"
                            type="text"
                            placeholder="https://example.com/favicon.png"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

            </article>

            {{-- Preview --}}
            <div class="space-y-5">

                <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                        Logo Preview
                    </p>

                    <div class="mt-5 flex min-h-44 items-center justify-center rounded-3xl border border-white/10 bg-slate-950 p-5">

                        <img
                            :src="identity.logoUrl || defaultLogo"
                            alt="Website Logo Preview"
                            class="max-h-28 max-w-full object-contain">

                    </div>

                </article>

                <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                    <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                        Favicon Preview
                    </p>

                    <div class="mt-5 flex items-center gap-4 rounded-3xl border border-white/10 bg-slate-950 p-5">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white/5">

                            <img
                                :src="identity.faviconUrl || defaultFavicon"
                                alt="Favicon Preview"
                                class="h-10 w-10 object-contain">

                        </div>

                        <div class="min-w-0">

                            <h3
                                x-text="identity.siteName || 'Website Name'"
                                class="truncate font-black">
                            </h3>

                            <p
                                x-text="identity.tagline || 'Website tagline'"
                                class="mt-1 wrap-break-word text-xs text-gray-400">
                            </p>

                        </div>

                    </div>

                </article>

            </div>

        </div>

        <button
            type="button"
            @click="saveIdentitySettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Identity Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 2 — SUPPORT & SOCIAL
    ========================================================== --}}
    <article
        x-show="activeTab === 'support'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                Customer Support
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Support & Social Media
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur informasi kontak bantuan pelanggan dan tautan media sosial website.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Support Contact --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Support Contact
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="support_email"
                            class="block text-sm font-semibold text-gray-300">

                            Support Email *

                        </label>

                        <input
                            id="support_email"
                            name="support_email"
                            x-model="support.email"
                            type="email"
                            placeholder="support@topupgame.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="support_whatsapp"
                            class="block text-sm font-semibold text-gray-300">

                            WhatsApp Support

                        </label>

                        <input
                            id="support_whatsapp"
                            name="support_whatsapp"
                            x-model="support.whatsapp"
                            type="text"
                            placeholder="6281234567890"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="support_hours"
                            class="block text-sm font-semibold text-gray-300">

                            Support Hours

                        </label>

                        <input
                            id="support_hours"
                            name="support_hours"
                            x-model="support.hours"
                            type="text"
                            placeholder="Setiap hari, 09:00 - 22:00 WIB"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="support_address"
                            class="block text-sm font-semibold text-gray-300">

                            Business Address

                        </label>

                        <textarea
                            id="support_address"
                            name="support_address"
                            x-model="support.address"
                            rows="4"
                            placeholder="Alamat bisnis atau kantor..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">
                        </textarea>

                    </div>

                </div>

            </article>

            {{-- Social Media --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Social Media
                </h3>

                <div class="mt-5 space-y-5">

                    <template
                        x-for="social in socialMedia"
                        :key="social.id">

                        <div>

                            <label
                                x-text="social.label"
                                class="block text-sm font-semibold text-gray-300">
                            </label>

                            <div class="relative mt-3">

                                <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">

                                    <span x-text="social.icon"></span>

                                </div>

                                <input
                                    x-model="social.url"
                                    type="text"
                                    :placeholder="social.placeholder"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950 py-4 pl-12 pr-5 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                            </div>

                        </div>

                    </template>

                </div>

            </article>

        </div>

        <button
            type="button"
            @click="saveSupportSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Support Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 3 — SEO SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'seo'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                Search Engine Optimization
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Global SEO Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur metadata global untuk membantu mesin pencarian memahami website.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">

            {{-- Form --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    SEO Metadata
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="seo_title"
                            class="block text-sm font-semibold text-gray-300">

                            Meta Title *

                        </label>

                        <input
                            id="seo_title"
                            name="seo_title"
                            x-model="seo.metaTitle"
                            type="text"
                            maxlength="70"
                            placeholder="TOPUPGAME - Top Up Game Cepat dan Aman"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                        <p class="mt-2 text-right text-xs text-gray-500">

                            <span x-text="seo.metaTitle.length"></span>

                            / 70 characters

                        </p>

                    </div>

                    <div>

                        <label
                            for="seo_description"
                            class="block text-sm font-semibold text-gray-300">

                            Meta Description *

                        </label>

                        <textarea
                            id="seo_description"
                            name="seo_description"
                            x-model="seo.metaDescription"
                            rows="4"
                            maxlength="160"
                            placeholder="Top up game online cepat, aman, dan murah..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">
                        </textarea>

                        <p class="mt-2 text-right text-xs text-gray-500">

                            <span x-text="seo.metaDescription.length"></span>

                            / 160 characters

                        </p>

                    </div>

                    <div>

                        <label
                            for="seo_keywords"
                            class="block text-sm font-semibold text-gray-300">

                            Keywords

                        </label>

                        <textarea
                            id="seo_keywords"
                            name="seo_keywords"
                            x-model="seo.keywords"
                            rows="3"
                            placeholder="top up game, diamond mobile legends, voucher game..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">
                        </textarea>

                    </div>

                    <div>

                        <label
                            for="seo_og_image"
                            class="block text-sm font-semibold text-gray-300">

                            Open Graph Image URL

                        </label>

                        <input
                            id="seo_og_image"
                            name="seo_og_image"
                            x-model="seo.ogImage"
                            type="text"
                            placeholder="https://example.com/og-image.webp"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                    </div>

                </div>

            </article>

            {{-- Preview --}}
            <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-4 sm:p-5">

                <p class="text-xs font-semibold uppercase tracking-widest text-green-300">
                    Search Preview
                </p>

                <div class="mt-5 rounded-3xl border border-white/10 bg-slate-950 p-5">

                    <p class="text-xs text-green-400">
                        topupgame.example.com
                    </p>

                    <h3
                        x-text="seo.metaTitle || 'Website Meta Title'"
                        class="mt-2 wrap-break-word text-lg font-bold text-blue-400">
                    </h3>

                    <p
                        x-text="seo.metaDescription || 'Website meta description akan tampil di sini.'"
                        class="mt-3 text-sm leading-relaxed text-gray-400">
                    </p>

                </div>

                <div class="mt-5 overflow-hidden rounded-3xl border border-white/10 bg-slate-950">

                    <img
                        :src="seo.ogImage || defaultOgImage"
                        alt="Open Graph Preview"
                        class="aspect-video w-full object-cover">

                </div>

            </article>

        </div>

        <button
            type="button"
            @click="saveSeoSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save SEO Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 4 — TRANSACTION SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'transactions'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Transaction Configuration
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Transaction Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur invoice, expiry transaksi, mata uang, batas pembayaran, dan zona waktu sistem.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Transaction Rules --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Transaction Rules
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="invoice_prefix"
                            class="block text-sm font-semibold text-gray-300">

                            Invoice Prefix *

                        </label>

                        <input
                            id="invoice_prefix"
                            name="invoice_prefix"
                            x-model="transactions.invoicePrefix"
                            type="text"
                            maxlength="12"
                            placeholder="TRX"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500 transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                        <p class="mt-2 text-xs text-gray-500">

                            Preview:

                            <span
                                x-text="invoicePreview()"
                                class="font-black text-yellow-300">
                            </span>

                        </p>

                    </div>

                    <div>

                        <label
                            for="transaction_expiry"
                            class="block text-sm font-semibold text-gray-300">

                            Transaction Expiry

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="transaction_expiry"
                                name="transaction_expiry"
                                x-model.number="transactions.expiryMinutes"
                                type="number"
                                min="5"
                                max="1440"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-20 text-sm text-white transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                            <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-500">
                                minutes
                            </span>

                        </div>

                    </div>

                    <div class="grid grid-cols-1 gap-5 min-[440px]:grid-cols-2">

                        <div>

                            <label
                                for="minimum_transaction"
                                class="block text-sm font-semibold text-gray-300">

                                Minimum Amount

                            </label>

                            <input
                                id="minimum_transaction"
                                name="minimum_transaction"
                                x-model.number="transactions.minimumAmount"
                                type="number"
                                min="0"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                        </div>

                        <div>

                            <label
                                for="maximum_transaction"
                                class="block text-sm font-semibold text-gray-300">

                                Maximum Amount

                            </label>

                            <input
                                id="maximum_transaction"
                                name="maximum_transaction"
                                x-model.number="transactions.maximumAmount"
                                type="number"
                                min="0"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                        </div>

                    </div>

                    <button
                        type="button"
                        @click="transactions.autoCancelExpired = !transactions.autoCancelExpired"
                        :class="transactions.autoCancelExpired
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            ⏳ Auto Cancel Expired Transactions
                        </span>

                        <span x-text="transactions.autoCancelExpired ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

            </article>

            {{-- Regional Settings --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Regional Settings
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="currency"
                            class="block text-sm font-semibold text-gray-300">

                            Currency

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="currency"
                                name="currency"
                                x-model="transactions.currency"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                                <option value="IDR">
                                    IDR — Indonesian Rupiah
                                </option>

                                <option value="USD">
                                    USD — United States Dollar
                                </option>

                                <option value="MYR">
                                    MYR — Malaysian Ringgit
                                </option>

                                <option value="SGD">
                                    SGD — Singapore Dollar
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="currency_symbol"
                            class="block text-sm font-semibold text-gray-300">

                            Currency Symbol

                        </label>

                        <input
                            id="currency_symbol"
                            name="currency_symbol"
                            x-model="transactions.currencySymbol"
                            type="text"
                            placeholder="Rp"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                    </div>

                    <div>

                        <label
                            for="timezone"
                            class="block text-sm font-semibold text-gray-300">

                            Timezone

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="timezone"
                                name="timezone"
                                x-model="transactions.timezone"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                                <option value="Asia/Jakarta">
                                    Asia/Jakarta — WIB
                                </option>

                                <option value="Asia/Makassar">
                                    Asia/Makassar — WITA
                                </option>

                                <option value="Asia/Jayapura">
                                    Asia/Jayapura — WIT
                                </option>

                                <option value="UTC">
                                    UTC
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                        <p class="text-xs font-semibold text-cyan-300">
                            Price Preview
                        </p>

                        <h3
                            x-text="formatCurrency(68500)"
                            class="mt-3 text-2xl font-black">
                        </h3>

                        <p class="mt-2 text-sm text-gray-400">
                            Contoh tampilan harga pada halaman frontend.
                        </p>

                    </article>

                </div>

            </article>

        </div>

        <button
            type="button"
            @click="saveTransactionSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Transaction Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 5 — USER ACCESS SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'access'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                Account & Checkout
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                User Access Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur registrasi akun, checkout guest, verifikasi email, dan upgrade membership.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-2">

            <template
                x-for="setting in accessSettings"
                :key="setting.id">

                <button
                    type="button"
                    @click="setting.enabled = !setting.enabled"
                    :class="setting.enabled
                        ? 'border-green-500/20 bg-green-500/10'
                        : 'border-white/10 bg-white/5'"
                    class="flex w-full items-start justify-between gap-4 rounded-3xl border p-4 text-left transition hover:bg-white/10 sm:p-5">

                    <div class="min-w-0">

                        <div class="flex items-center gap-3">

                            <span
                                x-text="setting.icon"
                                class="text-xl">
                            </span>

                            <h3
                                x-text="setting.title"
                                class="font-black">
                            </h3>

                        </div>

                        <p
                            x-text="setting.description"
                            class="mt-3 text-sm leading-relaxed text-gray-400">
                        </p>

                    </div>

                    <span
                        x-text="setting.enabled ? 'ON' : 'OFF'"
                        :class="setting.enabled
                            ? 'text-green-300'
                            : 'text-gray-500'"
                        class="shrink-0 text-xs font-black">
                    </span>

                </button>

            </template>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Membership Configuration
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="membership_minimum_transactions"
                            class="block text-sm font-semibold text-gray-300">

                            Minimum Transactions for Upgrade

                        </label>

                        <input
                            id="membership_minimum_transactions"
                            name="membership_minimum_transactions"
                            x-model.number="membership.minimumTransactions"
                            type="number"
                            min="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="membership_minimum_spending"
                            class="block text-sm font-semibold text-gray-300">

                            Minimum Total Spending

                        </label>

                        <input
                            id="membership_minimum_spending"
                            name="membership_minimum_spending"
                            x-model.number="membership.minimumSpending"
                            type="number"
                            min="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="membership_default_discount"
                            class="block text-sm font-semibold text-gray-300">

                            Default Member Discount

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="membership_default_discount"
                                name="membership_default_discount"
                                x-model.number="membership.defaultDiscount"
                                type="number"
                                min="0"
                                max="100"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-14 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                            <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-500">
                                %
                            </span>

                        </div>

                    </div>

                </div>

            </article>

            <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4 sm:p-5">

                <h3 class="font-black text-violet-300">
                    Membership Preview
                </h3>

                <div class="mt-5 space-y-3">

                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                        <span class="text-sm text-gray-400">
                            Minimum transactions
                        </span>

                        <span
                            x-text="formatNumber(membership.minimumTransactions)"
                            class="font-black">
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                        <span class="text-sm text-gray-400">
                            Minimum spending
                        </span>

                        <span
                            x-text="formatCurrency(membership.minimumSpending)"
                            class="text-right font-black">
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                        <span class="text-sm text-gray-400">
                            Member discount
                        </span>

                        <span
                            x-text="`${membership.defaultDiscount}%`"
                            class="font-black text-green-300">
                        </span>

                    </div>

                </div>

            </article>

        </div>

        <button
            type="button"
            @click="saveAccessSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save User Access Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 6 — MAINTENANCE MODE
    ========================================================== --}}
    <article
        x-show="activeTab === 'maintenance'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-red-400">
                    Website Availability
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Maintenance Mode
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                    Aktifkan maintenance mode ketika sistem sedang diperbarui atau ketika layanan perlu dihentikan sementara.
                </p>

            </div>

            <button
                type="button"
                @click="maintenance.enabled = !maintenance.enabled"
                :class="maintenance.enabled
                    ? 'border-red-500/20 bg-red-500/10 text-red-300'
                    : 'border-green-500/20 bg-green-500/10 text-green-300'"
                class="rounded-2xl border px-5 py-3.5 text-sm font-bold transition">

                <span x-text="maintenance.enabled
                    ? '🛠️ Maintenance ON'
                    : '✅ Website Online'">
                </span>

            </button>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_420px]">

            {{-- Form --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Maintenance Configuration
                </h3>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="maintenance_title"
                            class="block text-sm font-semibold text-gray-300">

                            Maintenance Title

                        </label>

                        <input
                            id="maintenance_title"
                            name="maintenance_title"
                            x-model="maintenance.title"
                            type="text"
                            placeholder="Website Sedang Dalam Pemeliharaan"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                    </div>

                    <div>

                        <label
                            for="maintenance_message"
                            class="block text-sm font-semibold text-gray-300">

                            Maintenance Message

                        </label>

                        <textarea
                            id="maintenance_message"
                            name="maintenance_message"
                            x-model="maintenance.message"
                            rows="5"
                            placeholder="Tambahkan informasi maintenance..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">
                        </textarea>

                    </div>

                    <div class="grid grid-cols-1 gap-5 min-[440px]:grid-cols-2">

                        <div>

                            <label
                                for="maintenance_start"
                                class="block text-sm font-semibold text-gray-300">

                                Start Time

                            </label>

                            <input
                                id="maintenance_start"
                                name="maintenance_start"
                                x-model="maintenance.startTime"
                                type="datetime-local"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                        </div>

                        <div>

                            <label
                                for="maintenance_end"
                                class="block text-sm font-semibold text-gray-300">

                                Estimated End Time

                            </label>

                            <input
                                id="maintenance_end"
                                name="maintenance_end"
                                x-model="maintenance.endTime"
                                type="datetime-local"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                        </div>

                    </div>

                    <button
                        type="button"
                        @click="maintenance.allowAdminAccess = !maintenance.allowAdminAccess"
                        :class="maintenance.allowAdminAccess
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            🔐 Allow Admin Login During Maintenance
                        </span>

                        <span x-text="maintenance.allowAdminAccess ? 'ON' : 'OFF'"></span>

                    </button>

                </div>

            </article>

            {{-- Preview --}}
            <article class="overflow-hidden rounded-3xl border border-red-500/20 bg-slate-950">

                <div class="bg-linear-to-r from-red-950 via-violet-950 to-slate-950 p-5 sm:p-6">

                    <p class="text-xs font-semibold uppercase tracking-widest text-red-300">
                        Maintenance Preview
                    </p>

                    <div class="mt-12 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-red-500/20 text-3xl">
                            🛠️
                        </div>

                        <h3
                            x-text="maintenance.title || 'Website Sedang Dalam Pemeliharaan'"
                            class="mt-5 wrap-break-word text-xl font-black">
                        </h3>

                        <p
                            x-text="maintenance.message || 'Silakan kembali beberapa saat lagi.'"
                            class="mt-3 text-sm leading-7 text-gray-400">
                        </p>

                        <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Estimated End Time
                            </p>

                            <p
                                x-text="maintenance.endTime || 'Belum ditentukan'"
                                class="mt-2 wrap-break-word text-sm font-black text-yellow-300">
                            </p>

                        </div>

                    </div>

                </div>

            </article>

        </div>

        <article
            x-show="maintenance.enabled"
            x-cloak
            class="mt-6 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

            <h3 class="font-black text-yellow-300">
                ⚠ Website Akan Tidak Dapat Diakses Pelanggan
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                Pastikan informasi maintenance sudah benar sebelum menyimpan pengaturan.
            </p>

        </article>

        <button
            type="button"
            @click="saveMaintenanceSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Maintenance Settings

        </button>

    </article>

</section>

<script>
    function systemSettingsManager()
    {
        return {
            activeTab:
                'identity',

            tabs: [
                {
                    id: 'identity',
                    icon: '🏷️',
                    label: 'Identity',
                },
                {
                    id: 'support',
                    icon: '💬',
                    label: 'Support',
                },
                {
                    id: 'seo',
                    icon: '🔎',
                    label: 'SEO',
                },
                {
                    id: 'transactions',
                    icon: '🧾',
                    label: 'Transactions',
                },
                {
                    id: 'access',
                    icon: '👥',
                    label: 'User Access',
                },
                {
                    id: 'maintenance',
                    icon: '🛠️',
                    label: 'Maintenance',
                },
            ],

            defaultLogo:
                'https://placehold.co/520x180/4c1d95/ffffff?text=TOPUPGAME',

            defaultFavicon:
                'https://placehold.co/96x96/7c3aed/ffffff?text=T',

            defaultOgImage:
                'https://placehold.co/1200x630/4c1d95/ffffff?text=TOPUPGAME',

            identity: {
                siteName:
                    'TOPUPGAME',
                tagline:
                    'Top up game cepat, aman, dan murah.',
                description:
                    'Platform top up game online otomatis dengan berbagai pilihan game dan metode pembayaran.',
                logoUrl:
                    'https://placehold.co/520x180/4c1d95/ffffff?text=TOPUPGAME',
                faviconUrl:
                    'https://placehold.co/96x96/7c3aed/ffffff?text=T',
            },

            support: {
                email:
                    'support@topupgame.com',
                whatsapp:
                    '6281234567890',
                hours:
                    'Setiap hari, 09:00 - 22:00 WIB',
                address:
                    'Indonesia',
            },

            socialMedia: [
                {
                    id: 'instagram',
                    icon: '📸',
                    label: 'Instagram',
                    placeholder:
                        'https://instagram.com/topupgame',
                    url:
                        'https://instagram.com/topupgame',
                },
                {
                    id: 'tiktok',
                    icon: '🎵',
                    label: 'TikTok',
                    placeholder:
                        'https://tiktok.com/@topupgame',
                    url:
                        'https://tiktok.com/@topupgame',
                },
                {
                    id: 'youtube',
                    icon: '▶️',
                    label: 'YouTube',
                    placeholder:
                        'https://youtube.com/@topupgame',
                    url:
                        'https://youtube.com/@topupgame',
                },
                {
                    id: 'discord',
                    icon: '💬',
                    label: 'Discord',
                    placeholder:
                        'https://discord.gg/example',
                    url:
                        '',
                },
            ],

            seo: {
                metaTitle:
                    'TOPUPGAME - Top Up Game Cepat dan Aman',
                metaDescription:
                    'Top up game online cepat, aman, dan murah untuk Mobile Legends, Free Fire, Valorant, PUBG Mobile, dan game populer lainnya.',
                keywords:
                    'top up game, diamond mobile legends, free fire, valorant points, pubg mobile',
                ogImage:
                    'https://placehold.co/1200x630/4c1d95/ffffff?text=TOPUPGAME',
            },

            transactions: {
                invoicePrefix:
                    'TRX',
                expiryMinutes:
                    60,
                minimumAmount:
                    10000,
                maximumAmount:
                    5000000,
                autoCancelExpired:
                    true,
                currency:
                    'IDR',
                currencySymbol:
                    'Rp',
                timezone:
                    'Asia/Jakarta',
            },

            accessSettings: [
                {
                    id: 'user-registration',
                    icon: '📝',
                    title: 'User Registration',
                    description:
                        'Izinkan pelanggan membuat akun baru melalui halaman registrasi.',
                    enabled:
                        true,
                },
                {
                    id: 'guest-checkout',
                    icon: '🛒',
                    title: 'Guest Checkout',
                    description:
                        'Izinkan pelanggan melakukan top up tanpa membuat akun.',
                    enabled:
                        true,
                },
                {
                    id: 'email-verification',
                    icon: '📧',
                    title: 'Email Verification',
                    description:
                        'Minta pengguna melakukan verifikasi email setelah registrasi.',
                    enabled:
                        true,
                },
                {
                    id: 'member-upgrade',
                    icon: '⭐',
                    title: 'Member Upgrade',
                    description:
                        'Izinkan pengguna mengajukan atau memperoleh upgrade membership.',
                    enabled:
                        true,
                },
                {
                    id: 'transaction-history',
                    icon: '🧾',
                    title: 'User Transaction History',
                    description:
                        'Tampilkan riwayat transaksi pada dashboard pengguna.',
                    enabled:
                        true,
                },
                {
                    id: 'public-transaction-check',
                    icon: '🔍',
                    title: 'Public Transaction Check',
                    description:
                        'Izinkan guest mengecek status transaksi menggunakan invoice ID.',
                    enabled:
                        true,
                },
            ],

            membership: {
                minimumTransactions:
                    5,
                minimumSpending:
                    250000,
                defaultDiscount:
                    2,
            },

            maintenance: {
                enabled:
                    false,
                title:
                    'Website Sedang Dalam Pemeliharaan',
                message:
                    'Kami sedang melakukan peningkatan sistem untuk memberikan pengalaman yang lebih baik. Silakan kembali beberapa saat lagi.',
                startTime:
                    '',
                endTime:
                    '',
                allowAdminAccess:
                    true,
            },

            formatNumber(value)
            {
                return new Intl.NumberFormat('id-ID')
                    .format(Number(value) || 0);
            },

            formatCurrency(value)
            {
                const amount =
                    Number(value) || 0;

                const locale =
                    this.transactions.currency === 'IDR'
                        ? 'id-ID'
                        : 'en-US';

                try
                {
                    return new Intl.NumberFormat(
                        locale,
                        {
                            style: 'currency',
                            currency:
                                this.transactions.currency,
                            maximumFractionDigits:
                                this.transactions.currency === 'IDR'
                                    ? 0
                                    : 2,
                        }
                    ).format(amount);
                }
                catch (error)
                {
                    return `${this.transactions.currencySymbol} ${this.formatNumber(amount)}`;
                }
            },

            invoicePreview()
            {
                const prefix =
                    this.transactions.invoicePrefix
                        .trim()
                        .toUpperCase() ||
                    'TRX';

                return `${prefix}20260528XXXX`;
            },

            validateIdentity()
            {
                if (
                    this.identity.siteName.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Website name wajib diisi.'
                    );

                    return false;
                }

                return true;
            },

            validateSupport()
            {
                if (
                    this.support.email.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Support email wajib diisi.'
                    );

                    return false;
                }

                return true;
            },

            validateSeo()
            {
                if (
                    this.seo.metaTitle.trim() === '' ||
                    this.seo.metaDescription.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Meta title dan meta description wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.seo.metaTitle.length > 70
                )
                {
                    showToast(
                        'warning',
                        'Meta title maksimal 70 karakter.'
                    );

                    return false;
                }

                if (
                    this.seo.metaDescription.length > 160
                )
                {
                    showToast(
                        'warning',
                        'Meta description maksimal 160 karakter.'
                    );

                    return false;
                }

                return true;
            },

            validateTransactions()
            {
                if (
                    this.transactions.invoicePrefix
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Invoice prefix wajib diisi.'
                    );

                    return false;
                }

                if (
                    Number(
                        this.transactions.expiryMinutes
                    ) < 5 ||
                    Number(
                        this.transactions.expiryMinutes
                    ) > 1440
                )
                {
                    showToast(
                        'warning',
                        'Transaction expiry harus berada antara 5 sampai 1440 menit.'
                    );

                    return false;
                }

                if (
                    Number(
                        this.transactions.minimumAmount
                    ) < 0 ||
                    Number(
                        this.transactions.maximumAmount
                    ) < 0
                )
                {
                    showToast(
                        'warning',
                        'Minimum dan maximum amount tidak boleh negatif.'
                    );

                    return false;
                }

                if (
                    Number(
                        this.transactions.minimumAmount
                    ) >
                    Number(
                        this.transactions.maximumAmount
                    )
                )
                {
                    showToast(
                        'warning',
                        'Minimum amount tidak boleh melebihi maximum amount.'
                    );

                    return false;
                }

                return true;
            },

            validateMembership()
            {
                if (
                    Number(
                        this.membership.minimumTransactions
                    ) < 0 ||
                    Number(
                        this.membership.minimumSpending
                    ) < 0
                )
                {
                    showToast(
                        'warning',
                        'Ketentuan membership tidak boleh bernilai negatif.'
                    );

                    return false;
                }

                if (
                    Number(
                        this.membership.defaultDiscount
                    ) < 0 ||
                    Number(
                        this.membership.defaultDiscount
                    ) > 100
                )
                {
                    showToast(
                        'warning',
                        'Member discount harus berada antara 0 sampai 100 persen.'
                    );

                    return false;
                }

                return true;
            },

            validateMaintenance()
            {
                if (!this.maintenance.enabled)
                {
                    return true;
                }

                if (
                    this.maintenance.title.trim() === '' ||
                    this.maintenance.message.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Judul dan pesan maintenance wajib diisi.'
                    );

                    return false;
                }

                if (
                    this.maintenance.startTime !== '' &&
                    this.maintenance.endTime !== '' &&
                    this.maintenance.startTime >
                    this.maintenance.endTime
                )
                {
                    showToast(
                        'warning',
                        'Waktu mulai maintenance tidak boleh melebihi waktu selesai.'
                    );

                    return false;
                }

                return true;
            },

            saveIdentitySettings()
            {
                if (!this.validateIdentity())
                {
                    return;
                }

                showToast(
                    'success',
                    'Website identity berhasil disimpan sebagai preview UI.'
                );
            },

            saveSupportSettings()
            {
                if (!this.validateSupport())
                {
                    return;
                }

                showToast(
                    'success',
                    'Support dan social media berhasil disimpan sebagai preview UI.'
                );
            },

            saveSeoSettings()
            {
                if (!this.validateSeo())
                {
                    return;
                }

                showToast(
                    'success',
                    'SEO settings berhasil disimpan sebagai preview UI.'
                );
            },

            saveTransactionSettings()
            {
                if (!this.validateTransactions())
                {
                    return;
                }

                showToast(
                    'success',
                    'Transaction settings berhasil disimpan sebagai preview UI.'
                );
            },

            saveAccessSettings()
            {
                if (!this.validateMembership())
                {
                    return;
                }

                showToast(
                    'success',
                    'User access settings berhasil disimpan sebagai preview UI.'
                );
            },

            saveMaintenanceSettings()
            {
                if (!this.validateMaintenance())
                {
                    return;
                }

                showToast(
                    'success',
                    this.maintenance.enabled
                        ? 'Maintenance mode berhasil diaktifkan sebagai preview UI.'
                        : 'Maintenance mode berhasil dinonaktifkan sebagai preview UI.'
                );
            },

            saveAllSettings()
            {
                if (
                    !this.validateIdentity() ||
                    !this.validateSupport() ||
                    !this.validateSeo() ||
                    !this.validateTransactions() ||
                    !this.validateMembership() ||
                    !this.validateMaintenance()
                )
                {
                    return;
                }

                showToast(
                    'success',
                    'Seluruh system settings berhasil disimpan sebagai preview UI.'
                );
            },

            resetSettings()
            {
                showToast(
                    'info',
                    'Reset preview hanya menampilkan notifikasi. Data asli akan direset setelah backend terhubung.'
                );
            },
        };
    }
</script>

@endsection
