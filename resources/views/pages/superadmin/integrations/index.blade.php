@extends('layouts.superadmin')

@section('content')

<script
    id="apiIntegrationData"
    type="application/json">
    @json(
        $integrationData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<section
    x-data="{
        editOpen: false,
        editAction: '',

        integrations: JSON.parse(
            document
                .getElementById('apiIntegrationData')
                .textContent
        ),

        editIntegration: {
            service: '',
            label: '',
            is_active: '0',
            is_sandbox: '1',

            options: {
                timeout_seconds: 20,
                auto_sync: false,
                sync_interval_minutes: 60
            },

            credentials: {
                server_key: '',
                client_key: '',
                username: '',
                api_key: '',

                has_server_key: false,
                has_client_key: false,
                has_username: false,
                has_api_key: false
            }
        },

        openEdit(integrationId) {
            const integration =
                this.integrations[integrationId];

            if (! integration) {
                showToast(
                    'error',
                    'Data konfigurasi API tidak ditemukan.'
                );

                return;
            }

            this.editAction =
                integration.action;

            this.editIntegration = {
                service: integration.service,
                label: integration.label,
                is_active: String(
                    integration.is_active ?? '0'
                ),
                is_sandbox: String(
                    integration.is_sandbox ?? '1'
                ),

                options: {
                    timeout_seconds: Number(
                        integration.options?.timeout_seconds
                        ?? 20
                    ),

                    auto_sync: Boolean(
                        integration.options?.auto_sync
                        ?? false
                    ),

                    sync_interval_minutes: Number(
                        integration.options?.sync_interval_minutes
                        ?? 60
                    )
                },

                credentials: {
                    /**
                     * Credential asli tidak pernah dimasukkan kembali
                     * ke browser. Field sengaja dikosongkan.
                     */
                    server_key: '',
                    client_key: '',
                    username: '',
                    api_key: '',

                    has_server_key: Boolean(
                        integration.credentials?.has_server_key
                    ),

                    has_client_key: Boolean(
                        integration.credentials?.has_client_key
                    ),

                    has_username: Boolean(
                        integration.credentials?.has_username
                    ),

                    has_api_key: Boolean(
                        integration.credentials?.has_api_key
                    )
                }
            };

            this.editOpen = true;
        },

        closeEdit() {
            this.editOpen = false;
            this.editAction = '';
        },

        copyGeneratedSecret() {
            const secret = document
                .getElementById('generatedWebhookSecret')
                ?.textContent
                ?.trim();

            if (! secret) {
                return;
            }

            navigator.clipboard
                .writeText(secret)
                .then(() => {
                    showToast(
                        'success',
                        'Webhook secret berhasil disalin.'
                    );
                });
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Super Admin Security
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                API Integrations
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola koneksi global Midtrans dan Digiflazz tanpa menulis credential langsung pada source code.
            </p>

        </div>

        <div class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-4 py-3 text-xs leading-relaxed text-yellow-200">
            🔒 Credential tersimpan terenkripsi dan tidak ditampilkan kembali ke browser.
        </div>

    </div>

    {{-- =========================================================
        FEEDBACK
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-2xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-200">
            ✅ {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-200">
            ⚠️ {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

            <p class="font-black text-red-200">
                ⚠️ Periksa kembali konfigurasi:
            </p>

            <ul class="mt-2 space-y-1 text-sm text-red-100">

                @foreach ($errors->all() as $error)

                    <li>
                        • {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif

    @if (session('generated_webhook_secret'))

        <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div class="min-w-0">

                    <p class="text-sm font-black text-cyan-200">
                        Webhook Secret Digiflazz Baru
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-cyan-100/70">
                        Simpan secret ini sekarang. Demi keamanan, secret tidak ditampilkan kembali setelah halaman direfresh.
                    </p>

                    <code
                        id="generatedWebhookSecret"
                        class="mt-4 block wrap-break-word rounded-2xl border border-cyan-500/20 bg-slate-950/60 p-4 text-xs text-cyan-200">

                        {{ session('generated_webhook_secret') }}

                    </code>

                </div>

                <button
                    type="button"
                    @click="copyGeneratedSecret()"
                    class="shrink-0 rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3 text-sm font-bold text-cyan-200 transition hover:bg-cyan-500/20">

                    Salin Secret

                </button>

            </div>

        </article>

    @endif

    {{-- =========================================================
        INTEGRATION GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        @foreach ($integrations as $integration)

            <article class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900">

                <div class="border-b border-white/10 bg-white/5 p-5 sm:p-6">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-500/15 text-2xl">

                                @if ($integration->service === 'midtrans')
                                    💳
                                @else
                                    🎮
                                @endif

                            </div>

                            <div>

                                <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                                    {{ strtoupper($integration->service) }}
                                </p>

                                <h2 class="mt-2 text-xl font-black text-white">
                                    {{ $integration->label }}
                                </h2>

                            </div>

                        </div>

                        <span class="rounded-full border px-3 py-1.5 text-[11px] font-bold
                            {{ $integration->is_active
                                ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                            {{ $integration->is_active ? 'Active' : 'Inactive' }}

                        </span>

                    </div>

                </div>

                <div class="space-y-5 p-5 sm:p-6">

                    <div class="grid grid-cols-2 gap-3">

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Environment
                            </p>

                            <p class="mt-2 text-sm font-black text-cyan-300">

                                @if ($integration->service === 'midtrans')

                                    {{ $integration->environmentLabel() }}

                                @else

                                    Production API

                                @endif

                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Credential
                            </p>

                            <p class="mt-2 text-sm font-black
                                {{ $integration->credentials
                                    ? 'text-green-300'
                                    : 'text-orange-300' }}">

                                {{ $integration->credentials
                                    ? 'Configured'
                                    : 'Not Configured' }}

                            </p>

                        </article>

                    </div>

                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Last Connection Test
                                </p>

                                <p class="mt-2 text-sm font-black
                                    {{ $integration->last_test_status === 'success'
                                        ? 'text-green-300'
                                        : ($integration->last_test_status === 'failed'
                                            ? 'text-red-300'
                                            : 'text-gray-400') }}">

                                    {{ $integration->last_test_status
                                        ? strtoupper($integration->last_test_status)
                                        : 'BELUM PERNAH DIUJI' }}

                                </p>

                                @if ($integration->last_tested_at)

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $integration->last_tested_at->format('d M Y, H:i') }}
                                    </p>

                                @endif

                            </div>

                            @if ($integration->last_test_message)

                                <p class="max-w-sm text-xs leading-relaxed text-gray-400">
                                    {{ $integration->last_test_message }}
                                </p>

                            @endif

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                        <button
                            type="button"
                            @click="openEdit({{ $integration->id }})"
                            class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-5 py-3 text-sm font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Edit Configuration

                        </button>

                        <form
                            action="{{ route('superadmin.integrations.test', $integration) }}"
                            method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Test Connection

                            </button>

                        </form>

                    </div>

                    @if ($integration->service === 'digiflazz')

                        <form
                            action="{{ route('superadmin.integrations.regenerate-webhook-secret', $integration) }}"
                            method="POST"
                            onsubmit="return confirm('Buat ulang webhook secret Digiflazz? Secret lama tidak dapat digunakan lagi.')">

                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-5 py-3 text-sm font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                Generate Ulang Webhook Secret

                            </button>

                        </form>

                    @endif

                </div>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        EDIT MODAL
    ========================================================== --}}
    <div
        x-show="editOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="closeEdit()"
            class="my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                        API Configuration
                    </p>

                    <h2
                        class="mt-2 text-xl font-black text-white sm:text-2xl"
                        x-text="editIntegration.label">
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeEdit()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <form
                :action="editAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Nama Integrasi
                        </label>

                        <input
                            name="label"
                            x-model="editIntegration.label"
                            type="text"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    </div>

                    {{-- MIDTRANS --}}
                    <template x-if="editIntegration.service === 'midtrans'">

                        <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                            <div>

                                <h3 class="font-black text-white">
                                    Midtrans Access Keys
                                </h3>

                                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                    Kosongkan field credential apabila tidak ingin mengganti nilai yang sudah tersimpan.
                                </p>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Server Key
                                </label>

                                <input
                                    name="credentials[server_key]"
                                    x-model="editIntegration.credentials.server_key"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="Masukkan Server Key baru"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                                <p
                                    x-show="editIntegration.credentials.has_server_key"
                                    class="mt-2 text-xs text-green-300">

                                    ✅ Server Key sudah tersimpan terenkripsi.

                                </p>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Client Key
                                </label>

                                <input
                                    name="credentials[client_key]"
                                    x-model="editIntegration.credentials.client_key"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="Masukkan Client Key baru"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                                <p
                                    x-show="editIntegration.credentials.has_client_key"
                                    class="mt-2 text-xs text-green-300">

                                    ✅ Client Key sudah tersimpan terenkripsi.

                                </p>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Environment
                                </label>

                                <select
                                    name="is_sandbox"
                                    x-model="editIntegration.is_sandbox"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    <option value="1">
                                        Sandbox
                                    </option>

                                    <option value="0">
                                        Production
                                    </option>

                                </select>

                            </div>

                        </section>

                    </template>

                    {{-- DIGIFLAZZ --}}
                    <template x-if="editIntegration.service === 'digiflazz'">

                        <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                            <div>

                                <h3 class="font-black text-white">
                                    Digiflazz Buyer API
                                </h3>

                                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                    Kosongkan field credential apabila tidak ingin mengganti nilai yang sudah tersimpan.
                                </p>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Username
                                </label>

                                <input
                                    name="credentials[username]"
                                    x-model="editIntegration.credentials.username"
                                    type="text"
                                    autocomplete="off"
                                    placeholder="Masukkan username Digiflazz"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                                <p
                                    x-show="editIntegration.credentials.has_username"
                                    class="mt-2 text-xs text-green-300">

                                    ✅ Username sudah tersimpan terenkripsi.

                                </p>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    API Key
                                </label>

                                <input
                                    name="credentials[api_key]"
                                    x-model="editIntegration.credentials.api_key"
                                    type="password"
                                    autocomplete="new-password"
                                    placeholder="Masukkan API Key Digiflazz baru"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                                <p
                                    x-show="editIntegration.credentials.has_api_key"
                                    class="mt-2 text-xs text-green-300">

                                    ✅ API Key sudah tersimpan terenkripsi.

                                </p>

                            </div>

                        </section>

                    </template>

                    {{-- GENERAL OPTIONS --}}
                    <section class="space-y-5 rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black text-white">
                            General Options
                        </h3>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Timeout API
                            </label>

                            <input
                                name="options[timeout_seconds]"
                                x-model="editIntegration.options.timeout_seconds"
                                type="number"
                                min="5"
                                max="120"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <p class="mt-2 text-xs text-gray-500">
                                Nilai menggunakan satuan detik.
                            </p>

                        </div>

                        <template x-if="editIntegration.service === 'digiflazz'">

                            <div class="space-y-5">

                                <input
                                    name="options[auto_sync]"
                                    type="hidden"
                                    value="0">

                                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 p-4">

                                    <input
                                        name="options[auto_sync]"
                                        x-model="editIntegration.options.auto_sync"
                                        type="checkbox"
                                        value="1"
                                        class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                                    <span class="text-sm font-semibold text-gray-300">
                                        Aktifkan sinkronisasi produk otomatis
                                    </span>

                                </label>

                                <div>

                                    <label class="text-sm font-semibold text-gray-300">
                                        Interval Sinkronisasi
                                    </label>

                                    <select
                                        name="options[sync_interval_minutes]"
                                        x-model="editIntegration.options.sync_interval_minutes"
                                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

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

                            </div>

                        </template>

                    </section>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Status Integrasi
                        </label>

                        <select
                            name="is_active"
                            x-model="editIntegration.is_active"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>

                    {{-- Hidden defaults --}}
                    <template x-if="editIntegration.service !== 'midtrans'">

                        <input
                            name="is_sandbox"
                            type="hidden"
                            value="0">

                    </template>

                    <template x-if="editIntegration.service !== 'digiflazz'">

                        <div>

                            <input
                                name="options[auto_sync]"
                                type="hidden"
                                value="0">

                            <input
                                name="options[sync_interval_minutes]"
                                type="hidden"
                                value="60">

                        </div>

                    </template>

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeEdit()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                        Simpan Konfigurasi

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection
