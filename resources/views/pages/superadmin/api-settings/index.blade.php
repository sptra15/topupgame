@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE API INTEGRATION SETTINGS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data berikut masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, credential API wajib disimpan secara terenkripsi.
    |
    */

    $apiProviders = [
        [
            'id' => 'digiflazz',
            'name' => 'Digiflazz',
            'category' => 'Product & Transaction Provider',
            'description' => 'Sinkronisasi produk game, pengecekan saldo, pengiriman top up, dan pengecekan status transaksi.',
            'icon' => '🎮',
            'status' => 'connected',
            'statusLabel' => 'Connected',
            'environment' => 'production',
            'lastCheckedAt' => '28 Mei 2026, 15:42 WIB',
            'responseTime' => '184 ms',
            'requestsToday' => 1284,
            'successRate' => 98.7,
        ],
        [
            'id' => 'midtrans',
            'name' => 'Midtrans',
            'category' => 'Payment Gateway',
            'description' => 'Mengelola pembayaran QRIS, e-wallet, virtual account, callback pembayaran, dan status settlement.',
            'icon' => '💳',
            'status' => 'connected',
            'statusLabel' => 'Connected',
            'environment' => 'sandbox',
            'lastCheckedAt' => '28 Mei 2026, 15:38 WIB',
            'responseTime' => '226 ms',
            'requestsToday' => 642,
            'successRate' => 97.4,
        ],
        [
            'id' => 'queue',
            'name' => 'Queue Worker',
            'category' => 'Background Processing',
            'description' => 'Menjalankan pengecekan status transaksi, retry otomatis, dan sinkronisasi produk secara asynchronous.',
            'icon' => '⚙️',
            'status' => 'warning',
            'statusLabel' => 'Needs Review',
            'environment' => 'internal',
            'lastCheckedAt' => '28 Mei 2026, 15:35 WIB',
            'responseTime' => '428 ms',
            'requestsToday' => 986,
            'successRate' => 94.8,
        ],
    ];

    $apiHistory = [
        [
            'id' => 1,
            'provider' => 'Digiflazz',
            'action' => 'Connection Test',
            'endpoint' => '/v1/cek-saldo',
            'status' => 'success',
            'statusLabel' => 'Success',
            'responseCode' => '200',
            'responseTime' => '184 ms',
            'createdAt' => '28 Mei 2026, 15:42 WIB',
            'description' => 'Pengecekan saldo Digiflazz berhasil.',
        ],
        [
            'id' => 2,
            'provider' => 'Midtrans',
            'action' => 'Webhook Callback',
            'endpoint' => '/api/webhooks/midtrans',
            'status' => 'success',
            'statusLabel' => 'Success',
            'responseCode' => '200',
            'responseTime' => '226 ms',
            'createdAt' => '28 Mei 2026, 15:38 WIB',
            'description' => 'Callback pembayaran settlement berhasil diproses.',
        ],
        [
            'id' => 3,
            'provider' => 'Queue Worker',
            'action' => 'Transaction Status Check',
            'endpoint' => 'jobs:transaction-status-check',
            'status' => 'warning',
            'statusLabel' => 'Retrying',
            'responseCode' => '-',
            'responseTime' => '428 ms',
            'createdAt' => '28 Mei 2026, 15:35 WIB',
            'description' => 'Provider timeout. Job dijadwalkan ulang untuk retry otomatis.',
        ],
        [
            'id' => 4,
            'provider' => 'Digiflazz',
            'action' => 'Product Synchronization',
            'endpoint' => '/v1/price-list',
            'status' => 'success',
            'statusLabel' => 'Success',
            'responseCode' => '200',
            'responseTime' => '312 ms',
            'createdAt' => '28 Mei 2026, 15:00 WIB',
            'description' => 'Sinkronisasi 428 produk berhasil dilakukan.',
        ],
        [
            'id' => 5,
            'provider' => 'Midtrans',
            'action' => 'Payment Creation',
            'endpoint' => '/snap/v1/transactions',
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'responseCode' => '401',
            'responseTime' => '120 ms',
            'createdAt' => '28 Mei 2026, 14:52 WIB',
            'description' => 'Credential sandbox tidak valid. Periksa Server Key.',
        ],
    ];
@endphp

<section
    x-data="apiIntegrationSettings(
        @js($apiProviders),
        @js($apiHistory)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                System Integration
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                API Integration Settings
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola credential provider, webhook, timeout, retry, queue worker, dan riwayat aktivitas integrasi.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="testAllConnections()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Test All Connections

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
                    ✅ API Integration Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Kelola Integrasi Otomatis

                    <span class="gradient-text block">
                        dari Satu Dashboard
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Pantau koneksi Digiflazz, Midtrans, webhook, queue worker, serta konfigurasi retry untuk menjaga transaksi tetap berjalan stabil.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[420px]">

                @foreach([
                    [
                        'title' => 'Active APIs',
                        'value' => '2',
                        'icon' => '🔗',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Requests Today',
                        'value' => '2.912',
                        'icon' => '📡',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Success Rate',
                        'value' => '97,8%',
                        'icon' => '📈',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Queue Jobs',
                        'value' => '986',
                        'icon' => '⚙️',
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
        PROVIDER STATUS CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">

        <template
            x-for="provider in apiProviders"
            :key="provider.id">

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div
                        :class="providerIconClass(provider.status)"
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                        <span x-text="provider.icon"></span>

                    </div>

                    <span
                        x-text="provider.statusLabel"
                        :class="providerStatusClass(provider.status)"
                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                    </span>

                </div>

                <h2
                    x-text="provider.name"
                    class="mt-5 text-lg font-black">
                </h2>

                <p
                    x-text="provider.category"
                    class="mt-1 text-xs font-bold text-violet-400">
                </p>

                <p
                    x-text="provider.description"
                    class="mt-3 text-sm leading-relaxed text-gray-400">
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[10px] text-gray-500">
                            Environment
                        </p>

                        <p
                            x-text="provider.environment"
                            class="mt-1 wrap-break-word text-xs font-black uppercase text-cyan-400">
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[10px] text-gray-500">
                            Response Time
                        </p>

                        <p
                            x-text="provider.responseTime"
                            class="mt-1 text-xs font-black text-green-400">
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[10px] text-gray-500">
                            Requests Today
                        </p>

                        <p
                            x-text="formatNumber(provider.requestsToday)"
                            class="mt-1 text-xs font-black text-violet-400">
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[10px] text-gray-500">
                            Success Rate
                        </p>

                        <p
                            x-text="`${provider.successRate}%`"
                            class="mt-1 text-xs font-black text-yellow-400">
                        </p>

                    </article>

                </div>

                <p class="mt-4 text-xs text-gray-500">

                    Last checked:

                    <span
                        x-text="provider.lastCheckedAt"
                        class="font-bold text-gray-300">
                    </span>

                </p>

            </article>

        </template>

    </div>

    {{-- =========================================================
        SETTINGS NAVIGATION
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
        DIGIFLAZZ SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'digiflazz'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Product Provider
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Digiflazz Settings
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                    Digiflazz digunakan untuk sinkronisasi produk, pengecekan saldo, transaksi top up, dan pengecekan status pesanan.
                </p>

            </div>

            <button
                type="button"
                @click="testConnection('digiflazz')"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Test Digiflazz

            </button>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Credentials --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    API Credentials
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan credential yang tersedia pada dashboard Digiflazz.
                </p>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="digiflazz_username"
                            class="block text-sm font-semibold text-gray-300">

                            Username

                        </label>

                        <input
                            id="digiflazz_username"
                            name="digiflazz_username"
                            x-model="digiflazz.username"
                            type="text"
                            placeholder="Masukkan username Digiflazz"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="digiflazz_api_key"
                            class="block text-sm font-semibold text-gray-300">

                            Production API Key

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="digiflazz_api_key"
                                name="digiflazz_api_key"
                                x-model="digiflazz.apiKey"
                                :type="visibleCredentials.digiflazzApiKey ? 'text' : 'password'"
                                placeholder="Masukkan production API key"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                            <button
                                type="button"
                                @click="visibleCredentials.digiflazzApiKey = !visibleCredentials.digiflazzApiKey"
                                class="absolute inset-y-0 right-4 flex items-center text-sm text-gray-400 transition hover:text-white">

                                <span x-text="visibleCredentials.digiflazzApiKey ? '🙈' : '👁️'"></span>

                            </button>

                        </div>

                    </div>

                    <div>

                        <label
                            for="digiflazz_webhook_secret"
                            class="block text-sm font-semibold text-gray-300">

                            Webhook Secret

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="digiflazz_webhook_secret"
                                name="digiflazz_webhook_secret"
                                x-model="digiflazz.webhookSecret"
                                :type="visibleCredentials.digiflazzWebhookSecret ? 'text' : 'password'"
                                placeholder="Masukkan webhook secret"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                            <button
                                type="button"
                                @click="visibleCredentials.digiflazzWebhookSecret = !visibleCredentials.digiflazzWebhookSecret"
                                class="absolute inset-y-0 right-4 flex items-center text-sm text-gray-400 transition hover:text-white">

                                <span x-text="visibleCredentials.digiflazzWebhookSecret ? '🙈' : '👁️'"></span>

                            </button>

                        </div>

                    </div>

                </div>

            </article>

            {{-- Configuration --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Transaction Configuration
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Atur sinkronisasi produk dan pemrosesan transaksi Digiflazz.
                </p>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="digiflazz_environment"
                            class="block text-sm font-semibold text-gray-300">

                            Environment

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="digiflazz_environment"
                                name="digiflazz_environment"
                                x-model="digiflazz.environment"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                <option value="development">
                                    Development
                                </option>

                                <option value="production">
                                    Production
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div class="grid grid-cols-1 gap-5 min-[440px]:grid-cols-2">

                        <div>

                            <label
                                for="digiflazz_timeout"
                                class="block text-sm font-semibold text-gray-300">

                                Timeout

                            </label>

                            <div class="relative mt-3">

                                <input
                                    id="digiflazz_timeout"
                                    name="digiflazz_timeout"
                                    x-model.number="digiflazz.timeout"
                                    type="number"
                                    min="5"
                                    max="120"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-20 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-500">
                                    seconds
                                </span>

                            </div>

                        </div>

                        <div>

                            <label
                                for="digiflazz_retry"
                                class="block text-sm font-semibold text-gray-300">

                                Retry Attempts

                            </label>

                            <input
                                id="digiflazz_retry"
                                name="digiflazz_retry"
                                x-model.number="digiflazz.retryAttempts"
                                type="number"
                                min="0"
                                max="10"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                        </div>

                    </div>

                    <button
                        type="button"
                        @click="digiflazz.autoSync = !digiflazz.autoSync"
                        :class="digiflazz.autoSync
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            🔄 Automatic Product Synchronization
                        </span>

                        <span x-text="digiflazz.autoSync ? 'ON' : 'OFF'"></span>

                    </button>

                    <div>

                        <label
                            for="digiflazz_sync_interval"
                            class="block text-sm font-semibold text-gray-300">

                            Product Sync Interval

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="digiflazz_sync_interval"
                                name="digiflazz_sync_interval"
                                x-model="digiflazz.syncInterval"
                                :disabled="!digiflazz.autoSync"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                <option value="15-minutes">
                                    Every 15 Minutes
                                </option>

                                <option value="30-minutes">
                                    Every 30 Minutes
                                </option>

                                <option value="1-hour">
                                    Every 1 Hour
                                </option>

                                <option value="6-hours">
                                    Every 6 Hours
                                </option>

                                <option value="daily">
                                    Daily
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

        <div class="mt-6 grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

            <button
                type="button"
                @click="syncProducts()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Synchronize Products

            </button>

            <button
                type="button"
                @click="saveDigiflazzSettings()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                💾 Save Digiflazz Settings

            </button>

        </div>

    </article>

    {{-- =========================================================
        MIDTRANS SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'midtrans'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                    Payment Gateway
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Midtrans Settings
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                    Midtrans digunakan untuk membuat pembayaran, menerima callback, dan memperbarui status pembayaran pelanggan.
                </p>

            </div>

            <button
                type="button"
                @click="testConnection('midtrans')"
                class="rounded-2xl border border-green-500/20 bg-green-500/10 px-5 py-3.5 text-sm font-bold text-green-300 transition hover:bg-green-500/20">

                🔄 Test Midtrans

            </button>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Credentials --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Midtrans Credentials
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan Server Key dan Client Key sesuai environment yang aktif.
                </p>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="midtrans_environment"
                            class="block text-sm font-semibold text-gray-300">

                            Environment

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="midtrans_environment"
                                name="midtrans_environment"
                                x-model="midtrans.environment"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                                <option value="sandbox">
                                    Sandbox
                                </option>

                                <option value="production">
                                    Production
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="midtrans_server_key"
                            class="block text-sm font-semibold text-gray-300">

                            Server Key

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="midtrans_server_key"
                                name="midtrans_server_key"
                                x-model="midtrans.serverKey"
                                :type="visibleCredentials.midtransServerKey ? 'text' : 'password'"
                                placeholder="Masukkan Midtrans server key"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                            <button
                                type="button"
                                @click="visibleCredentials.midtransServerKey = !visibleCredentials.midtransServerKey"
                                class="absolute inset-y-0 right-4 flex items-center text-sm text-gray-400 transition hover:text-white">

                                <span x-text="visibleCredentials.midtransServerKey ? '🙈' : '👁️'"></span>

                            </button>

                        </div>

                    </div>

                    <div>

                        <label
                            for="midtrans_client_key"
                            class="block text-sm font-semibold text-gray-300">

                            Client Key

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="midtrans_client_key"
                                name="midtrans_client_key"
                                x-model="midtrans.clientKey"
                                :type="visibleCredentials.midtransClientKey ? 'text' : 'password'"
                                placeholder="Masukkan Midtrans client key"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                            <button
                                type="button"
                                @click="visibleCredentials.midtransClientKey = !visibleCredentials.midtransClientKey"
                                class="absolute inset-y-0 right-4 flex items-center text-sm text-gray-400 transition hover:text-white">

                                <span x-text="visibleCredentials.midtransClientKey ? '🙈' : '👁️'"></span>

                            </button>

                        </div>

                    </div>

                </div>

            </article>

            {{-- Configuration --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Payment Configuration
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Atur expiry pembayaran, fraud detection, timeout, dan callback handler.
                </p>

                <div class="mt-5 space-y-5">

                    <div class="grid grid-cols-1 gap-5 min-[440px]:grid-cols-2">

                        <div>

                            <label
                                for="midtrans_payment_expiry"
                                class="block text-sm font-semibold text-gray-300">

                                Payment Expiry

                            </label>

                            <div class="relative mt-3">

                                <input
                                    id="midtrans_payment_expiry"
                                    name="midtrans_payment_expiry"
                                    x-model.number="midtrans.paymentExpiry"
                                    type="number"
                                    min="5"
                                    max="1440"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-20 text-sm text-white transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                                <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-500">
                                    minutes
                                </span>

                            </div>

                        </div>

                        <div>

                            <label
                                for="midtrans_timeout"
                                class="block text-sm font-semibold text-gray-300">

                                Timeout

                            </label>

                            <div class="relative mt-3">

                                <input
                                    id="midtrans_timeout"
                                    name="midtrans_timeout"
                                    x-model.number="midtrans.timeout"
                                    type="number"
                                    min="5"
                                    max="120"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-20 text-sm text-white transition focus:border-green-500 focus:outline-none focus:ring-4 focus:ring-green-500/20">

                                <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-500">
                                    seconds
                                </span>

                            </div>

                        </div>

                    </div>

                    <button
                        type="button"
                        @click="midtrans.fraudDetection = !midtrans.fraudDetection"
                        :class="midtrans.fraudDetection
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            🛡️ Fraud Detection System
                        </span>

                        <span x-text="midtrans.fraudDetection ? 'ON' : 'OFF'"></span>

                    </button>

                    <button
                        type="button"
                        @click="midtrans.autoSettlement = !midtrans.autoSettlement"
                        :class="midtrans.autoSettlement
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            ✅ Automatic Payment Settlement
                        </span>

                        <span x-text="midtrans.autoSettlement ? 'ON' : 'OFF'"></span>

                    </button>

                    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                        <p class="text-sm leading-relaxed text-gray-300">
                            Gunakan environment Sandbox terlebih dahulu sebelum berpindah ke Production.
                        </p>

                    </article>

                </div>

            </article>

        </div>

        <div class="mt-6">

            <button
                type="button"
                @click="saveMidtransSettings()"
                class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                💾 Save Midtrans Settings

            </button>

        </div>

    </article>

    {{-- =========================================================
        WEBHOOK SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'webhooks'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Callback Endpoint
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Webhook Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Salin URL webhook berikut ke dashboard provider agar perubahan status transaksi dan pembayaran dapat diproses otomatis.
            </p>

        </div>

        <div class="mt-6 space-y-5">

            <template
                x-for="webhook in webhooks"
                :key="webhook.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h3
                                    x-text="webhook.name"
                                    class="font-black">
                                </h3>

                                <span
                                    x-text="webhook.active ? 'ACTIVE' : 'INACTIVE'"
                                    :class="webhook.active
                                        ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                        : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </div>

                            <p
                                x-text="webhook.description"
                                class="mt-3 text-sm leading-relaxed text-gray-400">
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="webhook.active = !webhook.active"
                            :class="webhook.active
                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                            class="rounded-2xl border px-4 py-3 text-xs font-bold transition">

                            <span x-text="webhook.active ? 'Disable' : 'Enable'"></span>

                        </button>

                    </div>

                    <div class="mt-5 flex flex-col gap-3 min-[520px]:flex-row">

                        <div class="min-w-0 flex-1 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5">

                            <p
                                x-text="webhook.url"
                                class="wrap-break-word text-xs font-bold leading-relaxed text-cyan-300">
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="copyText(webhook.url, `${webhook.name} URL`)"
                            class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            📋 Copy URL

                        </button>

                    </div>

                </article>

            </template>

        </div>

        <article class="mt-6 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

            <h3 class="font-black text-yellow-300">
                ⚠ Webhook Security
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                Pada tahap backend, setiap callback harus divalidasi menggunakan signature key atau webhook secret sebelum memperbarui status transaksi.
            </p>

        </article>

    </article>

    {{-- =========================================================
        QUEUE SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'queue'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Background Processing
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Queue & Retry Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Queue worker menjalankan sinkronisasi, pengecekan status transaksi, callback processing, dan retry otomatis tanpa memperlambat request pengguna.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Queue Configuration
                </h3>

                <div class="mt-5 space-y-5">

                    <button
                        type="button"
                        @click="queue.enabled = !queue.enabled"
                        :class="queue.enabled
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            ⚙️ Queue Worker
                        </span>

                        <span x-text="queue.enabled ? 'ON' : 'OFF'"></span>

                    </button>

                    <div>

                        <label
                            for="queue_connection"
                            class="block text-sm font-semibold text-gray-300">

                            Queue Connection

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="queue_connection"
                                name="queue_connection"
                                x-model="queue.connection"
                                :disabled="!queue.enabled"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                                <option value="database">
                                    Database
                                </option>

                                <option value="redis">
                                    Redis
                                </option>

                                <option value="sync">
                                    Sync
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div class="grid grid-cols-1 gap-5 min-[440px]:grid-cols-2">

                        <div>

                            <label
                                for="queue_max_attempts"
                                class="block text-sm font-semibold text-gray-300">

                                Max Attempts

                            </label>

                            <input
                                id="queue_max_attempts"
                                name="queue_max_attempts"
                                x-model.number="queue.maxAttempts"
                                type="number"
                                min="1"
                                max="20"
                                :disabled="!queue.enabled"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                        </div>

                        <div>

                            <label
                                for="queue_retry_delay"
                                class="block text-sm font-semibold text-gray-300">

                                Retry Delay

                            </label>

                            <div class="relative mt-3">

                                <input
                                    id="queue_retry_delay"
                                    name="queue_retry_delay"
                                    x-model.number="queue.retryDelay"
                                    type="number"
                                    min="10"
                                    max="3600"
                                    :disabled="!queue.enabled"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-20 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                                <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-500">
                                    seconds
                                </span>

                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="queue_failed_retention"
                            class="block text-sm font-semibold text-gray-300">

                            Failed Job Retention

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="queue_failed_retention"
                                name="queue_failed_retention"
                                x-model="queue.failedJobRetention"
                                :disabled="!queue.enabled"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                                <option value="7-days">
                                    7 Days
                                </option>

                                <option value="30-days">
                                    30 Days
                                </option>

                                <option value="90-days">
                                    90 Days
                                </option>

                                <option value="permanent">
                                    Permanent
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

            </article>

            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Queue Monitoring Preview
                </h3>

                <div class="mt-5 grid grid-cols-2 gap-3">

                    <template
                        x-for="item in queueStatistics"
                        :key="item.title">

                        <article class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <div class="text-xl">
                                <span x-text="item.icon"></span>
                            </div>

                            <p
                                x-text="item.title"
                                class="mt-3 text-xs text-gray-500">
                            </p>

                            <h4
                                x-text="item.value"
                                :class="item.class"
                                class="mt-1 wrap-break-word text-lg font-black">
                            </h4>

                        </article>

                    </template>

                </div>

                <article class="mt-5 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                    <h4 class="font-black text-cyan-300">
                        Queue Command Preview
                    </h4>

                    <div class="mt-3 rounded-2xl bg-slate-950 p-4">

                        <p class="wrap-break-word font-mono text-xs leading-relaxed text-gray-300">
                            php artisan queue:work --tries=3 --timeout=60
                        </p>

                    </div>

                </article>

                <button
                    type="button"
                    @click="restartQueueWorker()"
                    class="mt-5 w-full rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-5 py-3.5 text-sm font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                    🔄 Restart Queue Worker

                </button>

            </article>

        </div>

        <button
            type="button"
            @click="saveQueueSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Queue Settings

        </button>

    </article>

    {{-- =========================================================
        API HISTORY
    ========================================================== --}}
    <article
        x-show="activeTab === 'history'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Integration Monitoring
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    API Activity History
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Pantau request API, callback, sinkronisasi produk, queue worker, dan error integrasi.
                </p>

            </div>

            <button
                type="button"
                @click="refreshHistory()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🔄 Refresh History

            </button>

        </div>

        <div class="mt-6 space-y-3">

            <template
                x-for="history in apiHistory"
                :key="history.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="historyStatusIconClass(history.status)"
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-lg">

                                <span x-text="historyStatusIcon(history.status)"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="history.provider"
                                        class="font-black">
                                    </h3>

                                    <span
                                        x-text="history.statusLabel"
                                        :class="historyStatusClass(history.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <p
                                    x-text="history.action"
                                    class="mt-2 text-sm font-bold text-violet-400">
                                </p>

                                <p
                                    x-text="history.description"
                                    class="mt-2 text-sm leading-relaxed text-gray-400">
                                </p>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:min-w-[600px]">

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Endpoint
                                </p>

                                <p
                                    x-text="history.endpoint"
                                    class="mt-1 truncate text-xs font-black text-cyan-400">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Response
                                </p>

                                <p
                                    x-text="history.responseCode"
                                    class="mt-1 text-xs font-black">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Duration
                                </p>

                                <p
                                    x-text="history.responseTime"
                                    class="mt-1 text-xs font-black text-yellow-400">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Created At
                                </p>

                                <p
                                    x-text="history.createdAt"
                                    class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                </p>

                            </article>

                        </div>

                    </div>

                </article>

            </template>

        </div>

    </article>

    {{-- =========================================================
        SECURITY SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'security'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-red-400">
                Credential Protection
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                API Security Settings
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Atur perlindungan credential, validasi callback, dan pembatasan request API.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-2">

            <template
                x-for="securityItem in securitySettings"
                :key="securityItem.id">

                <button
                    type="button"
                    @click="securityItem.enabled = !securityItem.enabled"
                    :class="securityItem.enabled
                        ? 'border-green-500/20 bg-green-500/10'
                        : 'border-white/10 bg-white/5'"
                    class="flex w-full items-start justify-between gap-4 rounded-3xl border p-4 text-left transition hover:bg-white/10 sm:p-5">

                    <div class="min-w-0">

                        <div class="flex items-center gap-3">

                            <span class="text-xl" x-text="securityItem.icon"></span>

                            <h3
                                x-text="securityItem.title"
                                class="font-black">
                            </h3>

                        </div>

                        <p
                            x-text="securityItem.description"
                            class="mt-3 text-sm leading-relaxed text-gray-400">
                        </p>

                    </div>

                    <span
                        x-text="securityItem.enabled ? 'ON' : 'OFF'"
                        :class="securityItem.enabled
                            ? 'text-green-300'
                            : 'text-gray-500'"
                        class="shrink-0 text-xs font-black">
                    </span>

                </button>

            </template>

        </div>

        <article class="mt-6 rounded-3xl border border-red-500/20 bg-red-500/10 p-4 sm:p-5">

            <h3 class="font-black text-red-300">
                🔐 Credential Storage
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                Pada tahap backend, credential harus dienkripsi sebelum disimpan. Jangan pernah menampilkan Server Key, API Key, atau webhook secret dalam response API frontend.
            </p>

        </article>

        <button
            type="button"
            @click="saveSecuritySettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Security Settings

        </button>

    </article>

</section>

<script>
    function apiIntegrationSettings(initialProviders, initialHistory)
    {
        return {
            apiProviders:
                structuredClone(initialProviders),

            apiHistory:
                structuredClone(initialHistory),

            activeTab:
                'digiflazz',

            tabs: [
                {
                    id: 'digiflazz',
                    icon: '🎮',
                    label: 'Digiflazz',
                },
                {
                    id: 'midtrans',
                    icon: '💳',
                    label: 'Midtrans',
                },
                {
                    id: 'webhooks',
                    icon: '🔗',
                    label: 'Webhooks',
                },
                {
                    id: 'queue',
                    icon: '⚙️',
                    label: 'Queue',
                },
                {
                    id: 'history',
                    icon: '🧾',
                    label: 'History',
                },
                {
                    id: 'security',
                    icon: '🛡️',
                    label: 'Security',
                },
            ],

            visibleCredentials: {
                digiflazzApiKey: false,
                digiflazzWebhookSecret: false,
                midtransServerKey: false,
                midtransClientKey: false,
            },

            digiflazz: {
                username: 'demo_username',
                apiKey: 'demo_digiflazz_api_key',
                webhookSecret: 'demo_webhook_secret',
                environment: 'production',
                timeout: 30,
                retryAttempts: 3,
                autoSync: true,
                syncInterval: '1-hour',
            },

            midtrans: {
                environment: 'sandbox',
                serverKey: 'SB-Mid-server-demo-key',
                clientKey: 'SB-Mid-client-demo-key',
                paymentExpiry: 60,
                timeout: 30,
                fraudDetection: true,
                autoSettlement: true,
            },

            webhooks: [
                {
                    id: 'digiflazz-callback',
                    name: 'Digiflazz Callback URL',
                    description:
                        'Menerima pembaruan status transaksi top up dari Digiflazz.',
                    url:
                        'https://topupgame.example.com/api/webhooks/digiflazz',
                    active:
                        true,
                },
                {
                    id: 'midtrans-callback',
                    name: 'Midtrans Payment Notification URL',
                    description:
                        'Menerima callback pembayaran settlement, pending, expire, dan cancel.',
                    url:
                        'https://topupgame.example.com/api/webhooks/midtrans',
                    active:
                        true,
                },
                {
                    id: 'midtrans-finish',
                    name: 'Midtrans Finish Redirect URL',
                    description:
                        'Mengarahkan pelanggan kembali ke halaman detail transaksi setelah menyelesaikan pembayaran.',
                    url:
                        'https://topupgame.example.com/transactions/payment-finish',
                    active:
                        true,
                },
            ],

            queue: {
                enabled: true,
                connection: 'database',
                maxAttempts: 3,
                retryDelay: 60,
                failedJobRetention: '30-days',
            },

            queueStatistics: [
                {
                    title: 'Pending Jobs',
                    value: '18',
                    icon: '⏳',
                    class: 'text-yellow-400',
                },
                {
                    title: 'Processing',
                    value: '4',
                    icon: '⚙️',
                    class: 'text-cyan-400',
                },
                {
                    title: 'Completed Today',
                    value: '986',
                    icon: '✅',
                    class: 'text-green-400',
                },
                {
                    title: 'Failed Jobs',
                    value: '6',
                    icon: '❌',
                    class: 'text-red-400',
                },
            ],

            securitySettings: [
                {
                    id: 'encrypt-credentials',
                    icon: '🔐',
                    title: 'Encrypt API Credentials',
                    description:
                        'Mengenkripsi credential API sebelum disimpan ke database.',
                    enabled:
                        true,
                },
                {
                    id: 'validate-webhook',
                    icon: '🛡️',
                    title: 'Validate Webhook Signature',
                    description:
                        'Memverifikasi signature callback sebelum memproses transaksi.',
                    enabled:
                        true,
                },
                {
                    id: 'rate-limiter',
                    icon: '⚡',
                    title: 'API Rate Limiter',
                    description:
                        'Membatasi jumlah request untuk mencegah penyalahgunaan endpoint.',
                    enabled:
                        true,
                },
                {
                    id: 'activity-logging',
                    icon: '🧾',
                    title: 'API Activity Logging',
                    description:
                        'Mencatat aktivitas integrasi untuk audit trail dan debugging.',
                    enabled:
                        true,
                },
            ],

            formatNumber(value)
            {
                return new Intl.NumberFormat('id-ID')
                    .format(Number(value) || 0);
            },

            providerStatusClass(status)
            {
                const classes = {
                    connected:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    warning:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    disconnected:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            providerIconClass(status)
            {
                const classes = {
                    connected:
                        'bg-green-500/20 text-green-300',
                    warning:
                        'bg-yellow-500/20 text-yellow-300',
                    disconnected:
                        'bg-red-500/20 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            historyStatusClass(status)
            {
                const classes = {
                    success:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    warning:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    failed:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            historyStatusIconClass(status)
            {
                const classes = {
                    success:
                        'bg-green-500/20 text-green-300',
                    warning:
                        'bg-yellow-500/20 text-yellow-300',
                    failed:
                        'bg-red-500/20 text-red-300',
                };

                return classes[status] ?? classes.warning;
            },

            historyStatusIcon(status)
            {
                const icons = {
                    success: '✅',
                    warning: '⚠️',
                    failed: '❌',
                };

                return icons[status] ?? '🧾';
            },

            validateDigiflazz()
            {
                if (
                    this.digiflazz.username.trim() === '' ||
                    this.digiflazz.apiKey.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Username dan API Key Digiflazz wajib diisi.'
                    );

                    return false;
                }

                if (
                    Number(this.digiflazz.timeout) < 5 ||
                    Number(this.digiflazz.timeout) > 120
                )
                {
                    showToast(
                        'warning',
                        'Timeout Digiflazz harus berada antara 5 sampai 120 detik.'
                    );

                    return false;
                }

                if (
                    Number(this.digiflazz.retryAttempts) < 0 ||
                    Number(this.digiflazz.retryAttempts) > 10
                )
                {
                    showToast(
                        'warning',
                        'Retry Digiflazz harus berada antara 0 sampai 10 kali.'
                    );

                    return false;
                }

                return true;
            },

            validateMidtrans()
            {
                if (
                    this.midtrans.serverKey.trim() === '' ||
                    this.midtrans.clientKey.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Server Key dan Client Key Midtrans wajib diisi.'
                    );

                    return false;
                }

                if (
                    Number(this.midtrans.paymentExpiry) < 5 ||
                    Number(this.midtrans.paymentExpiry) > 1440
                )
                {
                    showToast(
                        'warning',
                        'Payment expiry harus berada antara 5 sampai 1440 menit.'
                    );

                    return false;
                }

                return true;
            },

            validateQueue()
            {
                if (!this.queue.enabled)
                {
                    return true;
                }

                if (
                    Number(this.queue.maxAttempts) < 1 ||
                    Number(this.queue.maxAttempts) > 20
                )
                {
                    showToast(
                        'warning',
                        'Max attempts queue harus berada antara 1 sampai 20.'
                    );

                    return false;
                }

                if (
                    Number(this.queue.retryDelay) < 10 ||
                    Number(this.queue.retryDelay) > 3600
                )
                {
                    showToast(
                        'warning',
                        'Retry delay queue harus berada antara 10 sampai 3600 detik.'
                    );

                    return false;
                }

                return true;
            },

            testConnection(provider)
            {
                const providerLabel =
                    provider === 'digiflazz'
                        ? 'Digiflazz'
                        : 'Midtrans';

                const isValid =
                    provider === 'digiflazz'
                        ? this.validateDigiflazz()
                        : this.validateMidtrans();

                if (!isValid)
                {
                    return;
                }

                showToast(
                    'success',
                    `Koneksi ${providerLabel} berhasil diuji sebagai preview UI.`
                );
            },

            testAllConnections()
            {
                if (
                    !this.validateDigiflazz() ||
                    !this.validateMidtrans() ||
                    !this.validateQueue()
                )
                {
                    return;
                }

                showToast(
                    'success',
                    'Seluruh koneksi API berhasil diuji sebagai preview UI.'
                );
            },

            saveDigiflazzSettings()
            {
                if (!this.validateDigiflazz())
                {
                    return;
                }

                showToast(
                    'success',
                    'Pengaturan Digiflazz berhasil disimpan sebagai preview UI.'
                );
            },

            saveMidtransSettings()
            {
                if (!this.validateMidtrans())
                {
                    return;
                }

                showToast(
                    'success',
                    'Pengaturan Midtrans berhasil disimpan sebagai preview UI.'
                );
            },

            saveQueueSettings()
            {
                if (!this.validateQueue())
                {
                    return;
                }

                showToast(
                    'success',
                    'Pengaturan queue berhasil disimpan sebagai preview UI.'
                );
            },

            saveSecuritySettings()
            {
                showToast(
                    'success',
                    'Pengaturan keamanan API berhasil disimpan sebagai preview UI.'
                );
            },

            saveAllSettings()
            {
                if (
                    !this.validateDigiflazz() ||
                    !this.validateMidtrans() ||
                    !this.validateQueue()
                )
                {
                    return;
                }

                showToast(
                    'success',
                    'Seluruh pengaturan API berhasil disimpan sebagai preview UI.'
                );
            },

            syncProducts()
            {
                if (!this.validateDigiflazz())
                {
                    return;
                }

                showToast(
                    'success',
                    'Sinkronisasi produk Digiflazz akan dijalankan melalui queue worker pada tahap backend.'
                );
            },

            restartQueueWorker()
            {
                if (!this.queue.enabled)
                {
                    showToast(
                        'warning',
                        'Aktifkan queue worker terlebih dahulu.'
                    );

                    return;
                }

                showToast(
                    'success',
                    'Queue worker akan direstart melalui process manager pada tahap deployment.'
                );
            },

            refreshHistory()
            {
                showToast(
                    'success',
                    'API activity history berhasil diperbarui sebagai preview UI.'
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
