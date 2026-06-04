@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE EMAIL & NOTIFICATION SETTINGS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh pengaturan berikut masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, credential SMTP wajib disimpan secara terenkripsi.
    |
    */

    $notificationHistory = [
        [
            'id' => 1,
            'type' => 'transaction',
            'typeLabel' => 'Transaction',
            'title' => 'Transaction Success Notification',
            'recipient' => 'customer@example.com',
            'channel' => 'Email',
            'status' => 'success',
            'statusLabel' => 'Delivered',
            'createdAt' => '28 Mei 2026, 15:42 WIB',
            'description' => 'Email transaksi TRX202605280001 berhasil dikirim.',
        ],
        [
            'id' => 2,
            'type' => 'payment',
            'typeLabel' => 'Payment',
            'title' => 'Payment Settlement Notification',
            'recipient' => 'customer@example.com',
            'channel' => 'Email',
            'status' => 'success',
            'statusLabel' => 'Delivered',
            'createdAt' => '28 Mei 2026, 15:38 WIB',
            'description' => 'Pembayaran invoice TRX202605280002 telah berhasil.',
        ],
        [
            'id' => 3,
            'type' => 'security',
            'typeLabel' => 'Security',
            'title' => 'Suspicious Login Alert',
            'recipient' => 'superadmin@topupgame.com',
            'channel' => 'Email',
            'status' => 'warning',
            'statusLabel' => 'Queued',
            'createdAt' => '28 Mei 2026, 15:20 WIB',
            'description' => 'Peringatan aktivitas login mencurigakan sedang menunggu queue worker.',
        ],
        [
            'id' => 4,
            'type' => 'backup',
            'typeLabel' => 'Backup',
            'title' => 'Backup Failure Alert',
            'recipient' => 'superadmin@topupgame.com',
            'channel' => 'Email',
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'createdAt' => '28 Mei 2026, 14:52 WIB',
            'description' => 'Email gagal terkirim karena SMTP timeout.',
        ],
    ];
@endphp

<section
    x-data="notificationSettingsManager(
        @js($notificationHistory)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Communication Settings
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Email & Notification Settings
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola SMTP, sender identity, channel notifikasi, dan alert otomatis untuk transaksi, pembayaran, keamanan, serta backup.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="openTestEmailModal()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                ✉️ Send Test Email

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
                    ✅ Notification Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Kirim Informasi Penting

                    <span class="gradient-text block">
                        Secara Otomatis
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Notifikasi otomatis membantu pelanggan menerima pembaruan transaksi dan membantu admin merespons alert sistem lebih cepat.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[420px]">

                @foreach([
                    [
                        'title' => 'SMTP Status',
                        'value' => 'Connected',
                        'icon' => '✉️',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Sent Today',
                        'value' => '1.284',
                        'icon' => '📨',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Queued',
                        'value' => '18',
                        'icon' => '⏳',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Failed',
                        'value' => '4',
                        'icon' => '❌',
                        'class' => 'text-red-400',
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
        TAB 1 — SMTP SETTINGS
    ========================================================== --}}
    <article
        x-show="activeTab === 'smtp'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Mail Server
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    SMTP Configuration
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                    Atur koneksi email agar sistem dapat mengirim invoice, status transaksi, reset password, dan alert keamanan.
                </p>

            </div>

            <button
                type="button"
                @click="testSmtpConnection()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Test SMTP

            </button>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Mail Server --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Mail Server
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan credential SMTP dari penyedia email.
                </p>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="mail_driver"
                            class="block text-sm font-semibold text-gray-300">

                            Mail Driver

                        </label>

                        <div class="relative mt-3">

                            <select
                                id="mail_driver"
                                name="mail_driver"
                                x-model="smtp.driver"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                <option value="smtp">
                                    SMTP
                                </option>

                                <option value="log">
                                    Log Driver
                                </option>

                                <option value="sendmail">
                                    Sendmail
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="mail_host"
                            class="block text-sm font-semibold text-gray-300">

                            Mail Host *

                        </label>

                        <input
                            id="mail_host"
                            name="mail_host"
                            x-model="smtp.host"
                            type="text"
                            placeholder="smtp.gmail.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div class="grid grid-cols-1 gap-5 min-[440px]:grid-cols-2">

                        <div>

                            <label
                                for="mail_port"
                                class="block text-sm font-semibold text-gray-300">

                                Mail Port *

                            </label>

                            <input
                                id="mail_port"
                                name="mail_port"
                                x-model.number="smtp.port"
                                type="number"
                                min="1"
                                max="65535"
                                placeholder="587"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                        </div>

                        <div>

                            <label
                                for="mail_encryption"
                                class="block text-sm font-semibold text-gray-300">

                                Encryption

                            </label>

                            <div class="relative mt-3">

                                <select
                                    id="mail_encryption"
                                    name="mail_encryption"
                                    x-model="smtp.encryption"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                                    <option value="tls">
                                        TLS
                                    </option>

                                    <option value="ssl">
                                        SSL
                                    </option>

                                    <option value="none">
                                        None
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                    </div>

                    <div>

                        <label
                            for="mail_username"
                            class="block text-sm font-semibold text-gray-300">

                            SMTP Username *

                        </label>

                        <input
                            id="mail_username"
                            name="mail_username"
                            x-model="smtp.username"
                            type="text"
                            placeholder="your-email@example.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="mail_password"
                            class="block text-sm font-semibold text-gray-300">

                            SMTP Password *

                        </label>

                        <div class="relative mt-3">

                            <input
                                id="mail_password"
                                name="mail_password"
                                x-model="smtp.password"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="Masukkan SMTP password"
                                class="w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-4 flex items-center text-sm text-gray-400 transition hover:text-white">

                                <span x-text="showPassword ? '🙈' : '👁️'"></span>

                            </button>

                        </div>

                    </div>

                </div>

            </article>

            {{-- Sender Identity --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Sender Identity
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Tentukan nama dan email yang tampil pada inbox penerima.
                </p>

                <div class="mt-5 space-y-5">

                    <div>

                        <label
                            for="mail_from_name"
                            class="block text-sm font-semibold text-gray-300">

                            Sender Name *

                        </label>

                        <input
                            id="mail_from_name"
                            name="mail_from_name"
                            x-model="smtp.fromName"
                            type="text"
                            placeholder="TOPUPGAME"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <div>

                        <label
                            for="mail_from_address"
                            class="block text-sm font-semibold text-gray-300">

                            Sender Email *

                        </label>

                        <input
                            id="mail_from_address"
                            name="mail_from_address"
                            x-model="smtp.fromAddress"
                            type="email"
                            placeholder="noreply@topupgame.com"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                    </div>

                    <button
                        type="button"
                        @click="smtp.queueEnabled = !smtp.queueEnabled"
                        :class="smtp.queueEnabled
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            ⚙️ Send Email Through Queue
                        </span>

                        <span x-text="smtp.queueEnabled ? 'ON' : 'OFF'"></span>

                    </button>

                    <button
                        type="button"
                        @click="smtp.failoverEnabled = !smtp.failoverEnabled"
                        :class="smtp.failoverEnabled
                            ? 'border-green-500/20 bg-green-500/10 text-green-300'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400'"
                        class="flex w-full items-center justify-between rounded-2xl border px-5 py-4 text-sm font-bold transition">

                        <span>
                            🔁 Enable Mail Failover
                        </span>

                        <span x-text="smtp.failoverEnabled ? 'ON' : 'OFF'"></span>

                    </button>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                        <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                            Sender Preview
                        </p>

                        <div class="mt-4 flex items-center gap-4 rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">
                                ✉️
                            </div>

                            <div class="min-w-0">

                                <h4
                                    x-text="smtp.fromName || 'Sender Name'"
                                    class="truncate text-sm font-black">
                                </h4>

                                <p
                                    x-text="smtp.fromAddress || 'sender@example.com'"
                                    class="mt-1 wrap-break-word text-xs text-gray-400">
                                </p>

                            </div>

                        </div>

                    </article>

                </div>

            </article>

        </div>

        <button
            type="button"
            @click="saveSmtpSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save SMTP Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 2 — NOTIFICATION CHANNELS
    ========================================================== --}}
    <article
        x-show="activeTab === 'channels'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                Delivery Channels
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Notification Channels
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Aktifkan channel notifikasi sesuai kebutuhan sistem dan pelanggan.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-2">

            <template
                x-for="channel in channels"
                :key="channel.id">

                <article
                    :class="channel.enabled
                        ? 'border-green-500/20 bg-green-500/10'
                        : 'border-white/10 bg-white/5'"
                    class="rounded-3xl border p-4 transition sm:p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="channel.iconClass"
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-xl">

                                <span x-text="channel.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <h3
                                    x-text="channel.title"
                                    class="font-black">
                                </h3>

                                <p
                                    x-text="channel.description"
                                    class="mt-2 text-sm leading-relaxed text-gray-400">
                                </p>

                            </div>

                        </div>

                        <button
                            type="button"
                            @click="channel.enabled = !channel.enabled"
                            :class="channel.enabled
                                ? 'bg-green-500/20 text-green-300'
                                : 'bg-gray-500/20 text-gray-400'"
                            class="shrink-0 rounded-xl px-3 py-2 text-[10px] font-black transition">

                            <span x-text="channel.enabled ? 'ON' : 'OFF'"></span>

                        </button>

                    </div>

                    <div
                        x-show="channel.enabled"
                        x-transition.opacity.duration.200ms
                        class="mt-5 rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                        <p class="text-xs text-gray-500">
                            Configuration Status
                        </p>

                        <p
                            x-text="channel.configured
                                ? 'Configured'
                                : 'Needs Configuration'"
                            :class="channel.configured
                                ? 'text-green-300'
                                : 'text-yellow-300'"
                            class="mt-2 text-sm font-black">
                        </p>

                    </div>

                </article>

            </template>

        </div>

        <article class="mt-6 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

            <h3 class="font-black text-yellow-300">
                ⚠ Channel Integration
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-gray-300">
                WhatsApp, Telegram, dan browser notification masih berupa preview. Integrasi API pihak ketiga akan dibuat pada tahap backend.
            </p>

        </article>

        <button
            type="button"
            @click="saveChannelSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Channel Settings

        </button>

    </article>

    {{-- =========================================================
        TAB 3 — AUTOMATIC ALERTS
    ========================================================== --}}
    <article
        x-show="activeTab === 'alerts'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                Automatic Alerts
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Notification Rules
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Pilih jenis event yang harus mengirim notifikasi otomatis kepada pelanggan atau administrator.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-2">

            <template
                x-for="rule in notificationRules"
                :key="rule.id">

                <article
                    :class="rule.enabled
                        ? 'border-green-500/20 bg-green-500/10'
                        : 'border-white/10 bg-white/5'"
                    class="rounded-3xl border p-4 transition sm:p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div class="min-w-0">

                            <div class="flex items-center gap-3">

                                <span
                                    x-text="rule.icon"
                                    class="text-xl">
                                </span>

                                <h3
                                    x-text="rule.title"
                                    class="font-black">
                                </h3>

                            </div>

                            <p
                                x-text="rule.description"
                                class="mt-3 text-sm leading-relaxed text-gray-400">
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="rule.enabled = !rule.enabled"
                            :class="rule.enabled
                                ? 'bg-green-500/20 text-green-300'
                                : 'bg-gray-500/20 text-gray-400'"
                            class="shrink-0 rounded-xl px-3 py-2 text-[10px] font-black transition">

                            <span x-text="rule.enabled ? 'ON' : 'OFF'"></span>

                        </button>

                    </div>

                    <div
                        x-show="rule.enabled"
                        x-transition.opacity.duration.200ms
                        class="mt-5">

                        <p class="text-xs font-semibold text-gray-400">
                            Delivery Channels
                        </p>

                        <div class="mt-3 flex flex-wrap gap-2">

                            <template
                                x-for="channel in rule.channels"
                                :key="channel.id">

                                <button
                                    type="button"
                                    @click="channel.enabled = !channel.enabled"
                                    :class="channel.enabled
                                        ? 'border-violet-500/20 bg-violet-500/10 text-violet-300'
                                        : 'border-white/10 bg-white/5 text-gray-500'"
                                    class="rounded-full border px-3 py-2 text-[10px] font-bold transition hover:bg-white/10">

                                    <span x-text="channel.label"></span>

                                </button>

                            </template>

                        </div>

                    </div>

                </article>

            </template>

        </div>

        <button
            type="button"
            @click="saveAlertSettings()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            💾 Save Notification Rules

        </button>

    </article>

    {{-- =========================================================
        TAB 4 — EMAIL TEMPLATE PREVIEW
    ========================================================== --}}
    <article
        x-show="activeTab === 'templates'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Email Template
            </p>

            <h2 class="mt-2 text-xl font-black sm:text-2xl">
                Email Template Preview
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-400">
                Lihat contoh tampilan email yang akan diterima pelanggan.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-[280px_minmax(0,1fr)]">

            {{-- Template Selector --}}
            <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                <h3 class="font-black">
                    Template Type
                </h3>

                <div class="mt-5 space-y-3">

                    <template
                        x-for="template in emailTemplates"
                        :key="template.id">

                        <button
                            type="button"
                            @click="activeTemplate = template.id"
                            :class="activeTemplate === template.id
                                ? 'border-violet-500/20 bg-violet-500/10 text-violet-300'
                                : 'border-white/10 bg-slate-950/50 text-gray-400 hover:bg-white/10'"
                            class="w-full rounded-2xl border px-4 py-3.5 text-left text-sm font-bold transition">

                            <span x-text="template.icon"></span>

                            <span
                                x-text="template.label"
                                class="ml-2">
                            </span>

                        </button>

                    </template>

                </div>

            </article>

            {{-- Email Preview --}}
            <article class="overflow-hidden rounded-3xl border border-white/10 bg-white">

                <div class="bg-linear-to-r from-violet-700 to-cyan-600 p-5 sm:p-7">

                    <p class="text-xs font-semibold uppercase tracking-widest text-white/80">
                        TOPUPGAME
                    </p>

                    <h3 class="mt-3 text-xl font-black text-white sm:text-2xl">
                        <span x-text="currentTemplate().title"></span>
                    </h3>

                </div>

                <div class="space-y-5 p-5 text-slate-800 sm:p-7">

                    <p class="text-sm leading-7">
                        Halo <strong>Customer</strong>,
                    </p>

                    <p
                        x-text="currentTemplate().message"
                        class="text-sm leading-7 text-slate-600">
                    </p>

                    <article class="rounded-2xl border border-slate-200 bg-slate-50 p-4">

                        <p class="text-xs text-slate-500">
                            Invoice ID
                        </p>

                        <p class="mt-2 font-black text-violet-700">
                            TRX202605280001
                        </p>

                    </article>

                    <article class="rounded-2xl border border-slate-200 bg-slate-50 p-4">

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-slate-500">
                                Status
                            </span>

                            <span
                                x-text="currentTemplate().status"
                                class="rounded-full bg-green-100 px-3 py-1 text-xs font-black text-green-700">
                            </span>

                        </div>

                    </article>

                    <button
                        type="button"
                        class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold text-white">

                        Lihat Detail Transaksi

                    </button>

                    <p class="text-xs leading-relaxed text-slate-500">
                        Email ini dikirim secara otomatis oleh TOPUPGAME. Jangan membalas email ini.
                    </p>

                </div>

            </article>

        </div>

    </article>

    {{-- =========================================================
        TAB 5 — HISTORY
    ========================================================== --}}
    <article
        x-show="activeTab === 'history'"
        x-transition.opacity.duration.200ms
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Delivery Monitoring
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Notification History
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Pantau email terkirim, queued, dan gagal terkirim.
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
                x-for="history in notificationHistory"
                :key="history.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="historyIconClass(history.status)"
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-lg">

                                <span x-text="historyIcon(history.status)"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="history.title"
                                        class="font-black">
                                    </h3>

                                    <span
                                        x-text="history.statusLabel"
                                        :class="historyStatusClass(history.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <p
                                    x-text="history.description"
                                    class="mt-2 text-sm leading-relaxed text-gray-400">
                                </p>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:min-w-[640px]">

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Type
                                </p>

                                <p
                                    x-text="history.typeLabel"
                                    class="mt-1 truncate text-xs font-black text-violet-400">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Recipient
                                </p>

                                <p
                                    x-text="history.recipient"
                                    class="mt-1 truncate text-xs font-black text-cyan-400">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[10px] text-gray-500">
                                    Channel
                                </p>

                                <p
                                    x-text="history.channel"
                                    class="mt-1 truncate text-xs font-black">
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
        TEST EMAIL MODAL
    ========================================================== --}}
    <div
        id="testEmailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-cyan-400">
                        SMTP Test
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Send Test Email
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('testEmailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="space-y-5 p-5 sm:p-7">

                <div>

                    <label
                        for="test_email_recipient"
                        class="block text-sm font-semibold text-gray-300">

                        Recipient Email *

                    </label>

                    <input
                        id="test_email_recipient"
                        name="test_email_recipient"
                        x-model="testEmail.recipient"
                        type="email"
                        placeholder="admin@example.com"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                </div>

                <div>

                    <label
                        for="test_email_subject"
                        class="block text-sm font-semibold text-gray-300">

                        Subject

                    </label>

                    <input
                        id="test_email_subject"
                        name="test_email_subject"
                        x-model="testEmail.subject"
                        type="text"
                        placeholder="SMTP Test Email"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">

                </div>

                <div>

                    <label
                        for="test_email_message"
                        class="block text-sm font-semibold text-gray-300">

                        Message

                    </label>

                    <textarea
                        id="test_email_message"
                        name="test_email_message"
                        x-model="testEmail.message"
                        rows="4"
                        placeholder="Pesan test email..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20">
                    </textarea>

                </div>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Pada tahap backend, test email akan menggunakan mailer Laravel sesuai konfigurasi SMTP.
                    </p>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('testEmailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="sendTestEmail()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Send Test Email

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function notificationSettingsManager(initialHistory)
    {
        return {
            activeTab:
                'smtp',

            tabs: [
                {
                    id: 'smtp',
                    icon: '✉️',
                    label: 'SMTP',
                },
                {
                    id: 'channels',
                    icon: '📡',
                    label: 'Channels',
                },
                {
                    id: 'alerts',
                    icon: '🔔',
                    label: 'Alerts',
                },
                {
                    id: 'templates',
                    icon: '🧩',
                    label: 'Templates',
                },
                {
                    id: 'history',
                    icon: '🧾',
                    label: 'History',
                },
            ],

            showPassword:
                false,

            smtp: {
                driver:
                    'smtp',
                host:
                    'smtp.gmail.com',
                port:
                    587,
                encryption:
                    'tls',
                username:
                    'noreply@topupgame.com',
                password:
                    'demo_smtp_password',
                fromName:
                    'TOPUPGAME',
                fromAddress:
                    'noreply@topupgame.com',
                queueEnabled:
                    true,
                failoverEnabled:
                    false,
            },

            channels: [
                {
                    id:
                        'email',
                    icon:
                        '✉️',
                    iconClass:
                        'bg-cyan-500/20 text-cyan-300',
                    title:
                        'Email Notification',
                    description:
                        'Mengirim invoice, status transaksi, reset password, dan alert melalui email.',
                    enabled:
                        true,
                    configured:
                        true,
                },
                {
                    id:
                        'whatsapp',
                    icon:
                        '💬',
                    iconClass:
                        'bg-green-500/20 text-green-300',
                    title:
                        'WhatsApp Notification',
                    description:
                        'Mengirim notifikasi transaksi menggunakan provider WhatsApp API.',
                    enabled:
                        false,
                    configured:
                        false,
                },
                {
                    id:
                        'telegram',
                    icon:
                        '📨',
                    iconClass:
                        'bg-blue-500/20 text-blue-300',
                    title:
                        'Telegram Notification',
                    description:
                        'Mengirim alert admin melalui bot Telegram.',
                    enabled:
                        false,
                    configured:
                        false,
                },
                {
                    id:
                        'browser',
                    icon:
                        '🌐',
                    iconClass:
                        'bg-violet-500/20 text-violet-300',
                    title:
                        'Browser Notification',
                    description:
                        'Menampilkan notifikasi realtime pada dashboard admin.',
                    enabled:
                        true,
                    configured:
                        true,
                },
            ],

            notificationRules: [
                {
                    id:
                        'transaction-created',
                    icon:
                        '🧾',
                    title:
                        'Transaction Created',
                    description:
                        'Kirim notifikasi ketika pelanggan berhasil membuat transaksi.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'whatsapp',
                            label: 'WhatsApp',
                            enabled: false,
                        },
                        {
                            id: 'browser',
                            label: 'Browser',
                            enabled: true,
                        },
                    ],
                },
                {
                    id:
                        'payment-success',
                    icon:
                        '💳',
                    title:
                        'Payment Success',
                    description:
                        'Kirim notifikasi ketika pembayaran berhasil diverifikasi.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'whatsapp',
                            label: 'WhatsApp',
                            enabled: false,
                        },
                        {
                            id: 'browser',
                            label: 'Browser',
                            enabled: true,
                        },
                    ],
                },
                {
                    id:
                        'transaction-success',
                    icon:
                        '✅',
                    title:
                        'Top Up Success',
                    description:
                        'Kirim notifikasi ketika top up selesai diproses provider.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'whatsapp',
                            label: 'WhatsApp',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'transaction-failed',
                    icon:
                        '❌',
                    title:
                        'Transaction Failed',
                    description:
                        'Kirim notifikasi ketika transaksi gagal diproses.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'browser',
                            label: 'Browser',
                            enabled: true,
                        },
                    ],
                },
                {
                    id:
                        'security-alert',
                    icon:
                        '🛡️',
                    title:
                        'Security Alert',
                    description:
                        'Kirim alert ketika terjadi login mencurigakan atau percobaan brute force.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'telegram',
                            label: 'Telegram',
                            enabled: false,
                        },
                        {
                            id: 'browser',
                            label: 'Browser',
                            enabled: true,
                        },
                    ],
                },
                {
                    id:
                        'backup-failed',
                    icon:
                        '💾',
                    title:
                        'Backup Failure',
                    description:
                        'Kirim alert ketika backup database atau file gagal dibuat.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'telegram',
                            label: 'Telegram',
                            enabled: false,
                        },
                    ],
                },
                {
                    id:
                        'queue-failed',
                    icon:
                        '⚙️',
                    title:
                        'Queue Failure',
                    description:
                        'Kirim alert ketika jumlah failed jobs melebihi batas.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'browser',
                            label: 'Browser',
                            enabled: true,
                        },
                    ],
                },
                {
                    id:
                        'maintenance-mode',
                    icon:
                        '🛠️',
                    title:
                        'Maintenance Mode',
                    description:
                        'Kirim alert kepada admin ketika maintenance mode diaktifkan.',
                    enabled:
                        true,
                    channels: [
                        {
                            id: 'email',
                            label: 'Email',
                            enabled: true,
                        },
                        {
                            id: 'browser',
                            label: 'Browser',
                            enabled: true,
                        },
                    ],
                },
            ],

            emailTemplates: [
                {
                    id:
                        'transaction-created',
                    icon:
                        '🧾',
                    label:
                        'Transaction Created',
                    title:
                        'Transaksi Berhasil Dibuat',
                    message:
                        'Transaksi kamu berhasil dibuat. Silakan lanjutkan pembayaran sebelum waktu pembayaran berakhir.',
                    status:
                        'WAITING PAYMENT',
                },
                {
                    id:
                        'payment-success',
                    icon:
                        '💳',
                    label:
                        'Payment Success',
                    title:
                        'Pembayaran Berhasil',
                    message:
                        'Pembayaran kamu sudah berhasil diverifikasi. Pesanan akan segera diproses.',
                    status:
                        'PAID',
                },
                {
                    id:
                        'topup-success',
                    icon:
                        '✅',
                    label:
                        'Top Up Success',
                    title:
                        'Top Up Berhasil',
                    message:
                        'Pesanan top up kamu telah berhasil diproses. Terima kasih telah menggunakan layanan kami.',
                    status:
                        'SUCCESS',
                },
                {
                    id:
                        'transaction-failed',
                    icon:
                        '❌',
                    label:
                        'Transaction Failed',
                    title:
                        'Transaksi Gagal',
                    message:
                        'Pesanan kamu gagal diproses. Silakan hubungi customer support untuk bantuan lebih lanjut.',
                    status:
                        'FAILED',
                },
            ],

            activeTemplate:
                'transaction-created',

            notificationHistory:
                structuredClone(initialHistory),

            testEmail: {
                recipient:
                    '',
                subject:
                    'SMTP Test Email',
                message:
                    'Email ini dikirim untuk menguji konfigurasi SMTP TOPUPGAME.',
            },

            currentTemplate()
            {
                return this.emailTemplates.find(
                    (template) => {
                        return (
                            template.id ===
                            this.activeTemplate
                        );
                    }
                ) ?? this.emailTemplates[0];
            },

            validateSmtp()
            {
                if (
                    this.smtp.driver === 'log'
                )
                {
                    return true;
                }

                if (
                    this.smtp.host.trim() === '' ||
                    this.smtp.username.trim() === '' ||
                    this.smtp.password.trim() === '' ||
                    this.smtp.fromName.trim() === '' ||
                    this.smtp.fromAddress.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Lengkapi host, username, password, sender name, dan sender email.'
                    );

                    return false;
                }

                if (
                    Number(this.smtp.port) < 1 ||
                    Number(this.smtp.port) > 65535
                )
                {
                    showToast(
                        'warning',
                        'Mail port harus berada antara 1 sampai 65535.'
                    );

                    return false;
                }

                return true;
            },

            saveSmtpSettings()
            {
                if (!this.validateSmtp())
                {
                    return;
                }

                showToast(
                    'success',
                    'SMTP settings berhasil disimpan sebagai preview UI.'
                );
            },

            testSmtpConnection()
            {
                if (!this.validateSmtp())
                {
                    return;
                }

                showToast(
                    'success',
                    'Koneksi SMTP berhasil diuji sebagai preview UI.'
                );
            },

            saveChannelSettings()
            {
                showToast(
                    'success',
                    'Notification channels berhasil disimpan sebagai preview UI.'
                );
            },

            saveAlertSettings()
            {
                showToast(
                    'success',
                    'Notification rules berhasil disimpan sebagai preview UI.'
                );
            },

            saveAllSettings()
            {
                if (!this.validateSmtp())
                {
                    return;
                }

                showToast(
                    'success',
                    'Seluruh email dan notification settings berhasil disimpan sebagai preview UI.'
                );
            },

            openTestEmailModal()
            {
                this.testEmail = {
                    recipient:
                        '',
                    subject:
                        'SMTP Test Email',
                    message:
                        'Email ini dikirim untuk menguji konfigurasi SMTP TOPUPGAME.',
                };

                openModal('testEmailModal');
            },

            sendTestEmail()
            {
                if (!this.validateSmtp())
                {
                    return;
                }

                if (
                    this.testEmail.recipient
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Recipient email wajib diisi.'
                    );

                    return;
                }

                closeModal('testEmailModal');

                this.notificationHistory.unshift({
                    id:
                        Date.now(),
                    type:
                        'test',
                    typeLabel:
                        'SMTP Test',
                    title:
                        this.testEmail.subject,
                    recipient:
                        this.testEmail.recipient
                            .trim(),
                    channel:
                        'Email',
                    status:
                        'success',
                    statusLabel:
                        'Delivered',
                    createdAt:
                        'Baru saja',
                    description:
                        'Test email berhasil dikirim sebagai preview UI.',
                });

                showToast(
                    'success',
                    `Test email berhasil dikirim ke ${this.testEmail.recipient} sebagai preview UI.`
                );
            },

            refreshHistory()
            {
                showToast(
                    'success',
                    'Notification history berhasil diperbarui sebagai preview UI.'
                );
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

            historyIconClass(status)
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

            historyIcon(status)
            {
                const icons = {
                    success:
                        '✅',
                    warning:
                        '⏳',
                    failed:
                        '❌',
                };

                return icons[status] ?? '✉️';
            },
        };
    }
</script>

@endsection
