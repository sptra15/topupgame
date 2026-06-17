@extends('layouts.superadmin')

@section('content')

@php
    /**
     * Data aman untuk Alpine.js.
     *
     * Credential asli tidak pernah dimasukkan ke browser.
     *
     * Browser hanya menerima:
     *
     * - status credential sudah tersimpan atau belum
     * - credential dalam bentuk tersamarkan
     * - konfigurasi non-rahasia
     * - URL form update
     * - URL test connection
     * - URL regenerate webhook secret
     */
    $integrationPanelData =
        collect(
            $integrationSummaries
        )
            ->map(
                function (
                    array $summary
                ): array {
                    $summary['update_url'] =
                        route(
                            'superadmin.integrations.update',
                            [
                                'integration' =>
                                    $summary['id'],
                            ]
                        );

                    $summary['test_url'] =
                        route(
                            'superadmin.integrations.test',
                            [
                                'integration' =>
                                    $summary['id'],
                            ]
                        );

                    $summary['regenerate_webhook_secret_url'] =
                        route(
                            'superadmin.integrations.regenerate-webhook-secret',
                            [
                                'integration' =>
                                    $summary['id'],
                            ]
                        );

                    return $summary;
                }
            )
            ->all();

    /**
     * Status Snap JS yang aman ditampilkan.
     *
     * Server Key tidak pernah dikirim ke Blade.
     */
    $midtransFrontendIsAvailable =
        (bool) (
            $midtransFrontendConfig[
                'is_available'
            ]
            ??
            false
        );

    $midtransEnvironment =
        $midtransFrontendConfig[
            'environment'
        ]
        ??
        null;
@endphp

<script
    id="apiIntegrationPanelData"
    type="application/json">
    @json(
        $integrationPanelData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<section
    x-data="apiIntegrationPanelManager()"
    class="space-y-6">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <header class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-400">
                Super Admin Configuration
            </p>

            <h1 class="mt-3 text-3xl font-black tracking-tight text-white sm:text-4xl">
                API Integrations
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola koneksi Midtrans dan Digiflazz langsung dari panel super admin
                tanpa membuka file
                <code class="rounded bg-white/5 px-1.5 py-0.5 text-violet-300">
                    .env
                </code>
                atau mengubah source code.
            </p>

        </div>

        <article class="rounded-3xl border border-green-500/20 bg-green-500/10 px-5 py-4 xl:max-w-md">

            <p class="text-sm font-black text-green-200">
                🔐 Credential Terenkripsi
            </p>

            <p class="mt-2 text-xs leading-relaxed text-green-100/70">
                API key disimpan terenkripsi menggunakan APP_KEY Laravel.
                Credential asli tidak ditampilkan kembali ke browser setelah disimpan.
            </p>

        </article>

    </header>

    {{-- =========================================================
        FLASH SESSION
    ========================================================== --}}
    @if (session('success'))

        <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

            <p class="text-sm font-black text-green-200">
                ✅ Berhasil
            </p>

            <p class="mt-2 text-sm leading-relaxed text-green-100/80">
                {{ session('success') }}
            </p>

        </article>

    @endif

    @if (session('error'))

        <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-5">

            <p class="text-sm font-black text-red-200">
                ⚠️ Terjadi Kesalahan
            </p>

            <p class="mt-2 text-sm leading-relaxed text-red-100/80">
                {{ session('error') }}
            </p>

        </article>

    @endif

    @if ($errors->any())

        <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-5">

            <p class="text-sm font-black text-red-200">
                ⚠️ Konfigurasi Belum Valid
            </p>

            <ul class="mt-3 space-y-1.5 text-sm leading-relaxed text-red-100/80">

                @foreach ($errors->all() as $error)

                    <li>
                        • {{ $error }}
                    </li>

                @endforeach

            </ul>

        </article>

    @endif

    {{-- =========================================================
        GENERATED DIGIFLAZZ WEBHOOK SECRET
    ========================================================== --}}
    @if (session('generated_webhook_secret'))

        <article class="overflow-hidden rounded-3xl border border-cyan-500/20 bg-cyan-500/10">

            <div class="border-b border-cyan-500/20 px-5 py-4 sm:px-6">

                <p class="text-sm font-black text-cyan-200">
                    🔑 Webhook Secret Digiflazz Baru
                </p>

                <p class="mt-2 text-xs leading-relaxed text-cyan-100/70">
                    Salin dan simpan secret berikut sekarang. Secret tidak akan
                    ditampilkan kembali setelah halaman direfresh.
                </p>

            </div>

            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                <code
                    id="generatedWebhookSecret"
                    class="min-w-0 flex-1 wrap-break-word rounded-2xl border border-cyan-500/20 bg-slate-950/70 p-4 text-xs leading-relaxed text-cyan-200">

                    {{ session('generated_webhook_secret') }}

                </code>

                <button
                    type="button"
                    @click="copyGeneratedWebhookSecret()"
                    class="shrink-0 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">

                    Salin Secret

                </button>

            </div>

        </article>

    @endif

    {{-- =========================================================
        STATUS SUMMARY
    ========================================================== --}}
    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

            <div class="flex items-center justify-between gap-3">

                <p class="text-xs font-black uppercase tracking-widest text-gray-500">
                    Provider Tersedia
                </p>

                <span class="text-2xl">
                    🔌
                </span>

            </div>

            <p class="mt-4 text-3xl font-black text-white">
                {{ $integrations->count() }}
            </p>

            <p class="mt-2 text-xs leading-relaxed text-gray-500">
                Provider global yang dapat dikelola melalui panel.
            </p>

        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

            <div class="flex items-center justify-between gap-3">

                <p class="text-xs font-black uppercase tracking-widest text-gray-500">
                    Integrasi Aktif
                </p>

                <span class="text-2xl">
                    ✅
                </span>

            </div>

            <p class="mt-4 text-3xl font-black text-green-300">
                {{ $integrations->where('is_active', true)->count() }}
            </p>

            <p class="mt-2 text-xs leading-relaxed text-gray-500">
                Provider yang sedang dipakai aplikasi.
            </p>

        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

            <div class="flex items-center justify-between gap-3">

                <p class="text-xs font-black uppercase tracking-widest text-gray-500">
                    Snap Midtrans
                </p>

                <span class="text-2xl">
                    💳
                </span>

            </div>

            <p class="mt-4 text-lg font-black
                {{ $midtransFrontendIsAvailable
                    ? 'text-green-300'
                    : 'text-yellow-300' }}">

                {{ $midtransFrontendIsAvailable
                    ? 'Siap Digunakan'
                    : 'Belum Tersedia' }}

            </p>

            <p class="mt-2 text-xs leading-relaxed text-gray-500">

                @if ($midtransFrontendIsAvailable)

                    Environment:
                    <span class="font-black text-cyan-300">
                        {{ ucfirst((string) $midtransEnvironment) }}
                    </span>

                @else

                    Lengkapi Client Key, Server Key, dan aktifkan Snap Midtrans.

                @endif

            </p>

        </article>

    </section>

    {{-- =========================================================
        INTEGRATION CARDS
    ========================================================== --}}
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        @foreach ($integrations as $integration)

            @php
                $summary =
                    $integrationSummaries[
                        $integration->service
                    ]
                    ??
                    [];

                $credentialSummary =
                    $summary[
                        'credentials'
                    ]
                    ??
                    [];

                $isMidtrans =
                    $integration->isMidtrans();

                $isDigiflazz =
                    $integration->isDigiflazz();
            @endphp

            <article class="overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 sm:rounded-[34px]">

                {{-- =============================================
                    CARD HEADER
                ============================================== --}}
                <header class="border-b border-white/10 bg-white/5 p-5 sm:p-6">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-2xl">

                                {{ $isMidtrans ? '💳' : '🎮' }}

                            </div>

                            <div class="min-w-0">

                                <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-400">
                                    {{ strtoupper($integration->service) }}
                                </p>

                                <h2 class="mt-2 wrap-break-word text-xl font-black text-white">
                                    {{ $integration->label }}
                                </h2>

                                <p class="mt-2 text-xs leading-relaxed text-gray-500">

                                    @if ($isMidtrans)

                                        Payment gateway untuk menerima pembayaran customer.

                                    @else

                                        Supplier produk digital dan transaksi top up otomatis.

                                    @endif

                                </p>

                            </div>

                        </div>

                        <span class="shrink-0 rounded-full border px-3 py-1.5 text-[10px] font-black
                            {{ $integration->isActive()
                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                            {{ $integration->isActive()
                                ? 'ACTIVE'
                                : 'INACTIVE' }}

                        </span>

                    </div>

                </header>

                {{-- =============================================
                    CARD CONTENT
                ============================================== --}}
                <div class="space-y-5 p-5 sm:p-6">

                    {{-- STATUS GRID --}}
                    <section class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

                        <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Environment
                            </p>

                            <p class="mt-2 text-sm font-black
                                {{ $isMidtrans
                                    ? (
                                        $integration->isSandbox()
                                            ? 'text-yellow-300'
                                            : 'text-red-300'
                                    )
                                    : 'text-cyan-300' }}">

                                {{ $isMidtrans
                                    ? $integration->environmentLabel()
                                    : 'Production API' }}

                            </p>

                        </article>

                        <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Test Connection
                            </p>

                            <p class="mt-2 text-sm font-black
                                {{ $integration->testStatusClass() }}">

                                {{ $integration->testStatusLabel() }}

                            </p>

                        </article>

                    </section>

                    {{-- LAST TEST MESSAGE --}}
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Hasil Tes Terakhir
                                </p>

                                <p class="mt-2 text-xs leading-relaxed text-gray-300">
                                    {{ $integration->last_test_message
                                        ?: 'Belum ada hasil test connection.' }}
                                </p>

                            </div>

                            <span class="shrink-0 text-lg">
                                🧪
                            </span>

                        </div>

                        <p class="mt-3 text-[11px] text-gray-600">

                            Waktu tes:

                            <span class="text-gray-400">
                                {{ $integration->last_tested_at
                                    ? $integration->last_tested_at->format('d M Y, H:i')
                                    : 'belum pernah diuji' }}
                            </span>

                        </p>

                    </article>

                    {{-- =========================================
                        MIDTRANS CREDENTIAL SUMMARY
                    ========================================== --}}
                    @if ($isMidtrans)

                        <section class="space-y-3">

                            <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                                Credential Midtrans
                            </p>

                            <div class="grid grid-cols-1 gap-3">

                                <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <div class="flex items-center justify-between gap-3">

                                        <div class="min-w-0">

                                            <p class="text-xs text-gray-500">
                                                Server Key
                                            </p>

                                            <p class="mt-2 wrap-break-word font-mono text-xs text-gray-300">
                                                {{ data_get(
                                                    $credentialSummary,
                                                    'server_key.masked',
                                                    'Belum diatur'
                                                ) }}
                                            </p>

                                        </div>

                                        <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-black
                                            {{ data_get(
                                                $credentialSummary,
                                                'server_key.configured',
                                                false
                                            )
                                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                                : 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300' }}">

                                            {{ data_get(
                                                $credentialSummary,
                                                'server_key.configured',
                                                false
                                            )
                                                ? 'TERSIMPAN'
                                                : 'KOSONG' }}

                                        </span>

                                    </div>

                                </article>

                                <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <div class="flex items-center justify-between gap-3">

                                        <div class="min-w-0">

                                            <p class="text-xs text-gray-500">
                                                Client Key
                                            </p>

                                            <p class="mt-2 wrap-break-word font-mono text-xs text-gray-300">
                                                {{ data_get(
                                                    $credentialSummary,
                                                    'client_key.masked',
                                                    'Belum diatur'
                                                ) }}
                                            </p>

                                        </div>

                                        <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-black
                                            {{ data_get(
                                                $credentialSummary,
                                                'client_key.configured',
                                                false
                                            )
                                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                                : 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300' }}">

                                            {{ data_get(
                                                $credentialSummary,
                                                'client_key.configured',
                                                false
                                            )
                                                ? 'TERSIMPAN'
                                                : 'KOSONG' }}

                                        </span>

                                    </div>

                                </article>

                            </div>

                        </section>

                    @endif

                    {{-- =========================================
                        DIGIFLAZZ CREDENTIAL SUMMARY
                    ========================================== --}}
                    @if ($isDigiflazz)

                        <section class="space-y-3">

                            <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                                Credential Digiflazz
                            </p>

                            <div class="grid grid-cols-1 gap-3">

                                <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <div class="flex items-center justify-between gap-3">

                                        <div class="min-w-0">

                                            <p class="text-xs text-gray-500">
                                                Username
                                            </p>

                                            <p class="mt-2 wrap-break-word font-mono text-xs text-gray-300">
                                                {{ data_get(
                                                    $credentialSummary,
                                                    'username.masked',
                                                    'Belum diatur'
                                                ) }}
                                            </p>

                                        </div>

                                        <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-black
                                            {{ data_get(
                                                $credentialSummary,
                                                'username.configured',
                                                false
                                            )
                                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                                : 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300' }}">

                                            {{ data_get(
                                                $credentialSummary,
                                                'username.configured',
                                                false
                                            )
                                                ? 'TERSIMPAN'
                                                : 'KOSONG' }}

                                        </span>

                                    </div>

                                </article>

                                <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <div class="flex items-center justify-between gap-3">

                                        <div class="min-w-0">

                                            <p class="text-xs text-gray-500">
                                                API Key
                                            </p>

                                            <p class="mt-2 wrap-break-word font-mono text-xs text-gray-300">
                                                {{ data_get(
                                                    $credentialSummary,
                                                    'api_key.masked',
                                                    'Belum diatur'
                                                ) }}
                                            </p>

                                        </div>

                                        <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-black
                                            {{ data_get(
                                                $credentialSummary,
                                                'api_key.configured',
                                                false
                                            )
                                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                                : 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300' }}">

                                            {{ data_get(
                                                $credentialSummary,
                                                'api_key.configured',
                                                false
                                            )
                                                ? 'TERSIMPAN'
                                                : 'KOSONG' }}

                                        </span>

                                    </div>

                                </article>

                            </div>

                            <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <div class="flex items-center justify-between gap-3">

                                    <div>

                                        <p class="text-xs text-gray-500">
                                            Webhook Secret
                                        </p>

                                        <p class="mt-2 text-xs leading-relaxed text-gray-300">
                                            Secret digunakan untuk memvalidasi webhook Digiflazz.
                                        </p>

                                    </div>

                                    <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-black
                                        {{ $integration->hasWebhookSecret()
                                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                            : 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300' }}">

                                        {{ $integration->hasWebhookSecret()
                                            ? 'TERSIMPAN'
                                            : 'BELUM ADA' }}

                                    </span>

                                </div>

                            </article>

                        </section>

                    @endif

                    {{-- OPTIONS SUMMARY --}}
                    <section class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs font-black uppercase tracking-widest text-gray-500">
                            Ringkasan Pengaturan
                        </p>

                        <div class="mt-4 space-y-3 text-xs">

                            <div class="flex justify-between gap-4">

                                <span class="text-gray-500">
                                    Timeout API
                                </span>

                                <span class="font-black text-gray-300">
                                    {{ (int) $integration->option(
                                        'timeout_seconds',
                                        $isMidtrans
                                            ? 20
                                            : 30
                                    ) }}
                                    detik
                                </span>

                            </div>

                            @if ($isMidtrans)

                                <div class="flex justify-between gap-4">

                                    <span class="text-gray-500">
                                        Snap Checkout
                                    </span>

                                    <span class="font-black
                                        {{ $integration->option(
                                            'snap_enabled',
                                            true
                                        )
                                            ? 'text-green-300'
                                            : 'text-red-300' }}">

                                        {{ $integration->option(
                                            'snap_enabled',
                                            true
                                        )
                                            ? 'Aktif'
                                            : 'Nonaktif' }}

                                    </span>

                                </div>

                            @endif

                            @if ($isDigiflazz)

                                <div class="flex justify-between gap-4">

                                    <span class="text-gray-500">
                                        Auto Sync Produk
                                    </span>

                                    <span class="font-black
                                        {{ $integration->option(
                                            'auto_sync',
                                            false
                                        )
                                            ? 'text-green-300'
                                            : 'text-gray-400' }}">

                                        {{ $integration->option(
                                            'auto_sync',
                                            false
                                        )
                                            ? 'Aktif'
                                            : 'Nonaktif' }}

                                    </span>

                                </div>

                                <div class="flex justify-between gap-4">

                                    <span class="text-gray-500">
                                        Interval Sync
                                    </span>

                                    <span class="font-black text-gray-300">
                                        {{ (int) $integration->option(
                                            'sync_interval_minutes',
                                            60
                                        ) }}
                                        menit
                                    </span>

                                </div>

                            @endif

                        </div>

                    </section>

                </div>

                {{-- =============================================
                    CARD ACTIONS
                ============================================== --}}
                <footer class="grid grid-cols-1 gap-3 border-t border-white/10 bg-white/3 p-5 sm:grid-cols-2 sm:p-6">

                    @can('integrations.update')

                        <button
                            type="button"
                            @click="openEdit(
                                @js(
                                    $integration->service
                                )
                            )"
                            class="rounded-2xl border border-violet-500/30 bg-violet-500/10 px-4 py-3.5 text-sm font-black text-violet-300 transition hover:bg-violet-500/20">

                            ⚙️ Edit Konfigurasi

                        </button>

                    @endcan

                    @can('integrations.test')

                        <form
                            method="POST"
                            action="{{ route(
                                'superadmin.integrations.test',
                                [
                                    'integration' =>
                                        $integration,
                                ]
                            ) }}">

                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-2xl border border-cyan-500/30 bg-cyan-500/10 px-4 py-3.5 text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">

                                🧪 Test Connection

                            </button>

                        </form>

                    @endcan

                    @if ($isDigiflazz)

                        @can('integrations.update')

                            <form
                                method="POST"
                                action="{{ route(
                                    'superadmin.integrations.regenerate-webhook-secret',
                                    [
                                        'integration' =>
                                            $integration,
                                    ]
                                ) }}"
                                class="sm:col-span-2"
                                onsubmit="return confirm(
                                    'Buat ulang webhook secret Digiflazz? Secret lama akan langsung tidak berlaku.'
                                )">

                                @csrf

                                <button
                                    type="submit"
                                    class="w-full rounded-2xl border border-yellow-500/30 bg-yellow-500/10 px-4 py-3.5 text-sm font-black text-yellow-300 transition hover:bg-yellow-500/20">

                                    🔑 Regenerate Webhook Secret

                                </button>

                            </form>

                        @endcan

                    @endif

                </footer>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        SECURITY NOTES
    ========================================================== --}}
    <section class="grid grid-cols-1 gap-4 lg:grid-cols-3">

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

            <p class="text-sm font-black text-white">
                🔐 Server Key Tetap Rahasia
            </p>

            <p class="mt-3 text-xs leading-relaxed text-gray-500">
                Midtrans Server Key hanya digunakan pada backend untuk membuat
                Snap Token dan memverifikasi webhook.
            </p>

        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

            <p class="text-sm font-black text-white">
                🌐 Client Key untuk Snap JS
            </p>

            <p class="mt-3 text-xs leading-relaxed text-gray-500">
                Midtrans Client Key boleh digunakan oleh browser untuk memuat
                popup pembayaran Snap.
            </p>

        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

            <p class="text-sm font-black text-white">
                🧪 Test Sebelum Production
            </p>

            <p class="mt-3 text-xs leading-relaxed text-gray-500">
                Gunakan environment sandbox terlebih dahulu. Aktifkan production
                hanya setelah alur transaksi dan webhook berhasil diuji.
            </p>

        </article>

    </section>

    {{-- =========================================================
        EDIT MODAL
    ========================================================== --}}
    <div
        x-show="editOpen"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="closeEdit()"
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/75 p-4 backdrop-blur-sm">

        <section
            @click.outside="closeEdit()"
            class="my-auto w-full max-w-3xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- =============================================
                MODAL HEADER
            ============================================== --}}
            <header class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7">

                <div class="min-w-0">

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        API Integration Form
                    </p>

                    <h2 class="mt-2 wrap-break-word text-xl font-black text-white">
                        Edit
                        <span x-text="editIntegration.label"></span>
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeEdit()"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-gray-300 transition hover:bg-white/10 hover:text-white">

                    ✕

                </button>

            </header>

            {{-- =============================================
                MODAL FORM
            ============================================== --}}
            <form
                method="POST"
                :action="editAction">

                @csrf
                @method('PUT')

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- GENERAL INFORMATION --}}
                    <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                        <div>

                            <h3 class="font-black text-white">
                                Informasi Dasar
                            </h3>

                            <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                Pengaturan ini digunakan sebagai identitas integrasi pada panel.
                            </p>

                        </div>

                        <div>

                            <label
                                for="integration_label"
                                class="text-sm font-semibold text-gray-300">

                                Nama Integrasi

                            </label>

                            <input
                                id="integration_label"
                                name="label"
                                x-model="editIntegration.label"
                                type="text"
                                maxlength="150"
                                placeholder="Nama integrasi"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                        </div>

                        <div>

                            <label
                                for="integration_status"
                                class="text-sm font-semibold text-gray-300">

                                Status Integrasi

                            </label>

                            <select
                                id="integration_status"
                                name="is_active"
                                x-model="editIntegration.is_active"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                <option value="0">
                                    Nonaktif
                                </option>

                                <option value="1">
                                    Aktif
                                </option>

                            </select>

                        </div>

                    </section>

                    {{-- =========================================
                        MIDTRANS FORM
                    ========================================== --}}
                    <template x-if="editIntegration.service === 'midtrans'">

                        <div class="space-y-5">

                            <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                                <div>

                                    <h3 class="font-black text-white">
                                        Midtrans Payment Gateway
                                    </h3>

                                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                        Kosongkan input credential apabila tidak ingin mengganti
                                        nilai yang sudah tersimpan.
                                    </p>

                                </div>

                                <div>

                                    <label
                                        for="midtrans_environment"
                                        class="text-sm font-semibold text-gray-300">

                                        Environment Midtrans

                                    </label>

                                    <select
                                        id="midtrans_environment"
                                        name="is_sandbox"
                                        x-model="editIntegration.is_sandbox"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                        <option value="1">
                                            Sandbox — untuk pengujian
                                        </option>

                                        <option value="0">
                                            Production — transaksi asli
                                        </option>

                                    </select>

                                </div>

                                <div>

                                    <label
                                        for="midtrans_server_key"
                                        class="text-sm font-semibold text-gray-300">

                                        Server Key

                                    </label>

                                    <input
                                        id="midtrans_server_key"
                                        name="credentials[server_key]"
                                        x-model="editIntegration.credentials.server_key"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Masukkan Server Key baru"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                    <p
                                        x-show="editIntegration.credentials.has_server_key"
                                        class="mt-2 text-xs text-green-300">

                                        ✅ Server Key lama sudah tersimpan terenkripsi.

                                    </p>

                                </div>

                                <div>

                                    <label
                                        for="midtrans_client_key"
                                        class="text-sm font-semibold text-gray-300">

                                        Client Key

                                    </label>

                                    <input
                                        id="midtrans_client_key"
                                        name="credentials[client_key]"
                                        x-model="editIntegration.credentials.client_key"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Masukkan Client Key baru"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                    <p
                                        x-show="editIntegration.credentials.has_client_key"
                                        class="mt-2 text-xs text-green-300">

                                        ✅ Client Key lama sudah tersimpan terenkripsi.

                                    </p>

                                </div>

                            </section>

                            <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                                <h3 class="font-black text-white">
                                    Opsi Snap Midtrans
                                </h3>

                                <input
                                    name="options[snap_enabled]"
                                    type="hidden"
                                    value="0">

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-slate-950 p-4">

                                    <input
                                        name="options[snap_enabled]"
                                        x-model="editIntegration.options.snap_enabled"
                                        type="checkbox"
                                        value="1"
                                        class="mt-0.5 h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                                    <span>

                                        <span class="block text-sm font-black text-gray-200">
                                            Aktifkan Snap Checkout
                                        </span>

                                        <span class="mt-1 block text-xs leading-relaxed text-gray-500">
                                            Popup Snap digunakan untuk memproses pembayaran customer.
                                        </span>

                                    </span>

                                </label>

                            </section>

                        </div>

                    </template>

                    {{-- =========================================
                        DIGIFLAZZ FORM
                    ========================================== --}}
                    <template x-if="editIntegration.service === 'digiflazz'">

                        <div class="space-y-5">

                            <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                                <div>

                                    <h3 class="font-black text-white">
                                        Digiflazz Buyer API
                                    </h3>

                                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                        Kosongkan input credential apabila tidak ingin mengganti
                                        nilai yang sudah tersimpan.
                                    </p>

                                </div>

                                <div>

                                    <label
                                        for="digiflazz_username"
                                        class="text-sm font-semibold text-gray-300">

                                        Username Digiflazz

                                    </label>

                                    <input
                                        id="digiflazz_username"
                                        name="credentials[username]"
                                        x-model="editIntegration.credentials.username"
                                        type="text"
                                        autocomplete="off"
                                        placeholder="Masukkan username Digiflazz"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                    <p
                                        x-show="editIntegration.credentials.has_username"
                                        class="mt-2 text-xs text-green-300">

                                        ✅ Username lama sudah tersimpan terenkripsi.

                                    </p>

                                </div>

                                <div>

                                    <label
                                        for="digiflazz_api_key"
                                        class="text-sm font-semibold text-gray-300">

                                        API Key Digiflazz

                                    </label>

                                    <input
                                        id="digiflazz_api_key"
                                        name="credentials[api_key]"
                                        x-model="editIntegration.credentials.api_key"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Masukkan API Key Digiflazz baru"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                    <p
                                        x-show="editIntegration.credentials.has_api_key"
                                        class="mt-2 text-xs text-green-300">

                                        ✅ API Key lama sudah tersimpan terenkripsi.

                                    </p>

                                </div>

                                <div>

                                    <label
                                        for="digiflazz_webhook_secret"
                                        class="text-sm font-semibold text-gray-300">

                                        Webhook Secret Baru

                                        <span class="text-xs font-normal text-gray-500">
                                            — opsional
                                        </span>

                                    </label>

                                    <input
                                        id="digiflazz_webhook_secret"
                                        name="webhook_secret"
                                        x-model="editIntegration.webhook_secret"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Kosongkan jika tidak ingin mengganti webhook secret"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-600 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                    <p
                                        x-show="editIntegration.has_webhook_secret"
                                        class="mt-2 text-xs text-green-300">

                                        ✅ Webhook secret lama sudah tersimpan terenkripsi.

                                    </p>

                                </div>

                            </section>

                            <section class="space-y-4 rounded-3xl border border-white/10 bg-white/5 p-5">

                                <h3 class="font-black text-white">
                                    Otomatisasi Digiflazz
                                </h3>

                                <input
                                    name="options[auto_sync]"
                                    type="hidden"
                                    value="0">

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-slate-950 p-4">

                                    <input
                                        name="options[auto_sync]"
                                        x-model="editIntegration.options.auto_sync"
                                        type="checkbox"
                                        value="1"
                                        class="mt-0.5 h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                                    <span>

                                        <span class="block text-sm font-black text-gray-200">
                                            Sinkronisasi Produk Otomatis
                                        </span>

                                        <span class="mt-1 block text-xs leading-relaxed text-gray-500">
                                            Produk supplier disinkronkan berdasarkan interval yang dipilih.
                                        </span>

                                    </span>

                                </label>

                                <input
                                    name="options[product_sync_enabled]"
                                    type="hidden"
                                    value="0">

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-slate-950 p-4">

                                    <input
                                        name="options[product_sync_enabled]"
                                        x-model="editIntegration.options.product_sync_enabled"
                                        type="checkbox"
                                        value="1"
                                        class="mt-0.5 h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                                    <span>

                                        <span class="block text-sm font-black text-gray-200">
                                            Izinkan Sinkronisasi Produk
                                        </span>

                                        <span class="mt-1 block text-xs leading-relaxed text-gray-500">
                                            Admin dapat mengambil katalog produk terbaru dari Digiflazz.
                                        </span>

                                    </span>

                                </label>

                                <input
                                    name="options[transaction_enabled]"
                                    type="hidden"
                                    value="0">

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-slate-950 p-4">

                                    <input
                                        name="options[transaction_enabled]"
                                        x-model="editIntegration.options.transaction_enabled"
                                        type="checkbox"
                                        value="1"
                                        class="mt-0.5 h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                                    <span>

                                        <span class="block text-sm font-black text-gray-200">
                                            Izinkan Transaksi Otomatis
                                        </span>

                                        <span class="mt-1 block text-xs leading-relaxed text-gray-500">
                                            Pesanan yang sudah dibayar dapat diteruskan ke supplier.
                                        </span>

                                    </span>

                                </label>

                                <div>

                                    <label
                                        for="digiflazz_sync_interval"
                                        class="text-sm font-semibold text-gray-300">

                                        Interval Sinkronisasi

                                    </label>

                                    <select
                                        id="digiflazz_sync_interval"
                                        name="options[sync_interval_minutes]"
                                        x-model="editIntegration.options.sync_interval_minutes"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                                        <option value="15">
                                            Setiap 15 Menit
                                        </option>

                                        <option value="30">
                                            Setiap 30 Menit
                                        </option>

                                        <option value="60">
                                            Setiap 1 Jam
                                        </option>

                                        <option value="120">
                                            Setiap 2 Jam
                                        </option>

                                        <option value="360">
                                            Setiap 6 Jam
                                        </option>

                                        <option value="720">
                                            Setiap 12 Jam
                                        </option>

                                        <option value="1440">
                                            Setiap 1 Hari
                                        </option>

                                    </select>

                                </div>

                            </section>

                        </div>

                    </template>

                    {{-- =========================================
                        GENERAL API OPTIONS
                    ========================================== --}}
                    <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black text-white">
                            Opsi Umum
                        </h3>

                        <div>

                            <label
                                for="api_timeout"
                                class="text-sm font-semibold text-gray-300">

                                Timeout API

                            </label>

                            <input
                                id="api_timeout"
                                name="options[timeout_seconds]"
                                x-model="editIntegration.options.timeout_seconds"
                                type="number"
                                min="5"
                                max="120"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/10">

                            <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                Batas waktu request API dalam detik. Nilai yang disarankan:
                                20–30 detik.
                            </p>

                        </div>

                    </section>

                    {{-- =========================================
                        HIDDEN DEFAULTS
                    ========================================== --}}
                    <template x-if="editIntegration.service !== 'midtrans'">

                        <div>

                            <input
                                name="is_sandbox"
                                type="hidden"
                                value="0">

                            <input
                                name="options[snap_enabled]"
                                type="hidden"
                                value="0">

                        </div>

                    </template>

                    <template x-if="editIntegration.service !== 'digiflazz'">

                        <div>

                            <input
                                name="options[auto_sync]"
                                type="hidden"
                                value="0">

                            <input
                                name="options[product_sync_enabled]"
                                type="hidden"
                                value="0">

                            <input
                                name="options[transaction_enabled]"
                                type="hidden"
                                value="0">

                            <input
                                name="options[sync_interval_minutes]"
                                type="hidden"
                                value="60">

                        </div>

                    </template>

                </div>

                {{-- =============================================
                    MODAL FOOTER
                ============================================== --}}
                <footer class="grid grid-cols-1 gap-3 border-t border-white/10 bg-white/3 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeEdit()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-black text-white transition hover:bg-white/10">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                        Simpan Konfigurasi

                    </button>

                </footer>

            </form>

        </section>

    </div>

</section>

<script>
    function apiIntegrationPanelManager()
    {
        return {
            /*
            |--------------------------------------------------------------------------
            | PANEL DATA
            |--------------------------------------------------------------------------
            */

            integrations:
                JSON.parse(
                    document
                        .getElementById(
                            'apiIntegrationPanelData'
                        )
                        .textContent
                ),

            /*
            |--------------------------------------------------------------------------
            | MODAL STATE
            |--------------------------------------------------------------------------
            */

            editOpen:
                false,

            editAction:
                '',

            editIntegration:
                {
                    service:
                        '',

                    label:
                        '',

                    is_active:
                        '0',

                    is_sandbox:
                        '1',

                    webhook_secret:
                        '',

                    has_webhook_secret:
                        false,

                    credentials: {
                        server_key:
                            '',

                        client_key:
                            '',

                        username:
                            '',

                        api_key:
                            '',

                        has_server_key:
                            false,

                        has_client_key:
                            false,

                        has_username:
                            false,

                        has_api_key:
                            false,
                    },

                    options: {
                        timeout_seconds:
                            20,

                        snap_enabled:
                            true,

                        auto_sync:
                            false,

                        sync_interval_minutes:
                            60,

                        product_sync_enabled:
                            true,

                        transaction_enabled:
                            true,
                    },
                },

            /*
            |--------------------------------------------------------------------------
            | OPEN EDIT MODAL
            |--------------------------------------------------------------------------
            */

            openEdit(
                service
            )
            {
                const integration =
                    this.integrations[
                        service
                    ];

                if (! integration)
                {
                    this.showMessage(
                        'error',
                        'Data konfigurasi API tidak ditemukan.'
                    );

                    return;
                }

                this.editAction =
                    integration
                        .update_url;

                this.editIntegration = {
                    service:
                        integration
                            .service,

                    label:
                        integration
                            .label,

                    is_active:
                        integration
                            .is_active
                                ? '1'
                                : '0',

                    is_sandbox:
                        integration
                            .is_sandbox
                                ? '1'
                                : '0',

                    webhook_secret:
                        '',

                    has_webhook_secret:
                        Boolean(
                            integration
                                .has_webhook_secret
                        ),

                    /**
                     * Credential asli sengaja tidak dimasukkan kembali
                     * ke browser.
                     */
                    credentials: {
                        server_key:
                            '',

                        client_key:
                            '',

                        username:
                            '',

                        api_key:
                            '',

                        has_server_key:
                            Boolean(
                                integration
                                    .credentials
                                    ?.server_key
                                    ?.configured
                            ),

                        has_client_key:
                            Boolean(
                                integration
                                    .credentials
                                    ?.client_key
                                    ?.configured
                            ),

                        has_username:
                            Boolean(
                                integration
                                    .credentials
                                    ?.username
                                    ?.configured
                            ),

                        has_api_key:
                            Boolean(
                                integration
                                    .credentials
                                    ?.api_key
                                    ?.configured
                            ),
                    },

                    options: {
                        timeout_seconds:
                            Number(
                                integration
                                    .options
                                    ?.timeout_seconds
                                ??
                                (
                                    service
                                    ===
                                    'midtrans'
                                        ? 20
                                        : 30
                                )
                            ),

                        snap_enabled:
                            Boolean(
                                integration
                                    .options
                                    ?.snap_enabled
                                ??
                                true
                            ),

                        auto_sync:
                            Boolean(
                                integration
                                    .options
                                    ?.auto_sync
                                ??
                                false
                            ),

                        sync_interval_minutes:
                            Number(
                                integration
                                    .options
                                    ?.sync_interval_minutes
                                ??
                                60
                            ),

                        product_sync_enabled:
                            Boolean(
                                integration
                                    .options
                                    ?.product_sync_enabled
                                ??
                                true
                            ),

                        transaction_enabled:
                            Boolean(
                                integration
                                    .options
                                    ?.transaction_enabled
                                ??
                                true
                            ),
                    },
                };

                this.editOpen =
                    true;

                document
                    .body
                    .classList
                    .add(
                        'overflow-hidden'
                    );
            },

            /*
            |--------------------------------------------------------------------------
            | CLOSE EDIT MODAL
            |--------------------------------------------------------------------------
            */

            closeEdit()
            {
                this.editOpen =
                    false;

                this.editAction =
                    '';

                document
                    .body
                    .classList
                    .remove(
                        'overflow-hidden'
                    );
            },

            /*
            |--------------------------------------------------------------------------
            | COPY WEBHOOK SECRET
            |--------------------------------------------------------------------------
            */

            async copyGeneratedWebhookSecret()
            {
                const secret =
                    document
                        .getElementById(
                            'generatedWebhookSecret'
                        )
                        ?.textContent
                        ?.trim();

                if (! secret)
                {
                    this.showMessage(
                        'warning',
                        'Webhook secret tidak ditemukan.'
                    );

                    return;
                }

                try
                {
                    await navigator
                        .clipboard
                        .writeText(
                            secret
                        );

                    this.showMessage(
                        'success',
                        'Webhook secret berhasil disalin.'
                    );
                }
                catch (
                    error
                )
                {
                    /**
                     * Fallback untuk browser lama atau halaman HTTP
                     * yang tidak mengizinkan Clipboard API.
                     */
                    const textarea =
                        document
                            .createElement(
                                'textarea'
                            );

                    textarea.value =
                        secret;

                    textarea.style.position =
                        'fixed';

                    textarea.style.opacity =
                        '0';

                    document
                        .body
                        .appendChild(
                            textarea
                        );

                    textarea.select();

                    document
                        .execCommand(
                            'copy'
                        );

                    textarea.remove();

                    this.showMessage(
                        'success',
                        'Webhook secret berhasil disalin.'
                    );
                }
            },

            /*
            |--------------------------------------------------------------------------
            | MESSAGE HELPER
            |--------------------------------------------------------------------------
            */

            showMessage(
                type,
                message
            )
            {
                if (
                    typeof window.showToast
                    ===
                    'function'
                )
                {
                    window.showToast(
                        type,
                        message
                    );

                    return;
                }

                window.alert(
                    message
                );
            },
        };
    }
</script>

@endsection
