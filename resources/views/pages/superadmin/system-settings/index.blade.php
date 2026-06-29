@extends('layouts.superadmin')

@section('content')

@php
    $groups = $groups ?? [];
    $activeGroup = $activeGroup ?? 'general';
    $groupedSettings = $groupedSettings ?? [];
    $settingData = $settingData ?? [];
    $stats = $stats ?? [];
    $publicSettingsPreview = $publicSettingsPreview ?? [];
    $types = $types ?? [];

    $activeGroupData = $groupedSettings[$activeGroup] ?? null;

    $groupBadgeClass = function (string $group): string {
        return match ($group) {
            'general' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            'brand' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
            'contact' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            'seo' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'checkout' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
            'maintenance' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'footer' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            'notification_security' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $typeBadgeClass = function (?string $type): string {
        return match ($type) {
            'text' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            'textarea' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
            'email' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            'url' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
            'number' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'boolean' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'select' => 'border-indigo-400/20 bg-indigo-500/10 text-indigo-200',
            'color' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            'image' => 'border-purple-400/20 bg-purple-500/10 text-purple-200',
            'phone' => 'border-lime-400/20 bg-lime-500/10 text-lime-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $statusBadgeClass = function (bool $locked): string {
        return $locked
            ? 'border-amber-400/20 bg-amber-500/10 text-amber-200'
            : 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200';
    };

    $visibilityBadgeClass = function (bool $public): string {
        return $public
            ? 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200'
            : 'border-slate-400/20 bg-slate-500/10 text-slate-200';
    };
@endphp

<div
    x-data="systemSettingsPage(@js($settingData))"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div>

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-violet-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></span>
                        Website Configuration
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        System Settings
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Kelola konfigurasi utama website seperti nama brand, kontak support, SEO,
                        checkout, maintenance preview, dan footer langsung dari Super Admin.
                    </p>

                    <p class="mt-3 text-xs font-bold text-slate-500">
                        Last updated:
                        {{ $stats['last_updated'] ?? '-' }}
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.system-health.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                        System Health
                    </a>

                    @can('system-settings.manage')

                        <form
                            method="POST"
                            action="{{ route('superadmin.system-settings.clear-cache') }}"
                            onsubmit="return confirm('Yakin ingin membersihkan cache System Settings?')">

                            @csrf

                            <input
                                type="hidden"
                                name="group"
                                value="{{ $activeGroup }}">

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 px-5 py-3 text-sm font-black text-amber-200 transition hover:bg-amber-500/20">
                                Clear Cache
                            </button>

                        </form>

                    @endcan

                    <a
                        href="{{ route('superadmin.system-settings.index', ['group' => $activeGroup]) }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Refresh
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        FLASH MESSAGE
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-3xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-4 text-sm font-bold text-emerald-200">
            {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm font-bold text-rose-200">
            {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm text-rose-200">

            <p class="font-black">
                Ada data yang perlu diperbaiki:
            </p>

            <ul class="mt-3 list-inside list-disc space-y-1 font-semibold">
                @foreach ($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>

        </div>

    @endif

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-8">

        @foreach ([
            [
                'label' => 'Total',
                'value' => $stats['total'] ?? 0,
                'icon' => '⚙️',
                'class' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            ],
            [
                'label' => 'Groups',
                'value' => $stats['groups'] ?? 0,
                'icon' => '🧩',
                'class' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
            ],
            [
                'label' => 'Editable',
                'value' => $stats['editable'] ?? 0,
                'icon' => '✍️',
                'class' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            ],
            [
                'label' => 'Locked',
                'value' => $stats['locked'] ?? 0,
                'icon' => '🔒',
                'class' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            ],
            [
                'label' => 'Public',
                'value' => $stats['public'] ?? 0,
                'icon' => '🌐',
                'class' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            ],
            [
                'label' => 'Private',
                'value' => $stats['private'] ?? 0,
                'icon' => '🛡️',
                'class' => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
            ],
            [
                'label' => 'Enabled',
                'value' => $stats['boolean_enabled'] ?? 0,
                'icon' => '✅',
                'class' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
            ],
            [
                'label' => 'Active Tab',
                'value' => $stats['active_group_total'] ?? 0,
                'icon' => '📌',
                'class' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            ],
        ] as $item)

            <article class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-4 text-2xl font-black text-white">
                            {{ number_format((int) $item['value'], 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $item['class'] }}">
                        {{ $item['icon'] }}
                    </div>

                </div>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        GROUP NAVIGATION
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Setting Groups
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Pilih kategori pengaturan yang ingin Anda ubah.
                </p>
            </div>

            <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200">
                {{ $activeGroupData['label'] ?? 'General' }}
            </span>

        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            @foreach ($groupedSettings as $groupKey => $group)

                @php
                    $isActive = $activeGroup === $groupKey;
                @endphp

                <a
                    href="{{ route('superadmin.system-settings.index', ['group' => $groupKey]) }}"
                    class="group rounded-4xl border p-5 transition {{ $isActive ? 'border-violet-400/40 bg-violet-500/10 shadow-xl shadow-violet-500/10' : 'border-white/10 bg-slate-950/50 hover:bg-white/4' }}">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex min-w-0 gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $groupBadgeClass($groupKey) }} text-2xl">
                                {{ $group['icon'] ?? '⚙️' }}
                            </div>

                            <div class="min-w-0">

                                <p class="font-black text-white">
                                    {{ $group['label'] ?? '-' }}
                                </p>

                                <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500">
                                    {{ $group['description'] ?? '-' }}
                                </p>

                            </div>

                        </div>

                        @if ($isActive)

                            <span class="shrink-0 rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1 text-2xs font-black text-emerald-200">
                                Active
                            </span>

                        @endif

                    </div>

                    <div class="mt-5 grid grid-cols-4 gap-2 text-center">

                        <div class="rounded-2xl border border-white/10 bg-black/20 px-2 py-2">
                            <p class="text-sm font-black text-white">
                                {{ $group['count'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-2xs font-bold text-slate-500">
                                Total
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-black/20 px-2 py-2">
                            <p class="text-sm font-black text-emerald-200">
                                {{ $group['editable_count'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-2xs font-bold text-slate-500">
                                Edit
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-black/20 px-2 py-2">
                            <p class="text-sm font-black text-amber-200">
                                {{ $group['locked_count'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-2xs font-bold text-slate-500">
                                Lock
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-black/20 px-2 py-2">
                            <p class="text-sm font-black text-cyan-200">
                                {{ $group['public_count'] ?? 0 }}
                            </p>
                            <p class="mt-1 text-2xs font-bold text-slate-500">
                                Public
                            </p>
                        </div>

                    </div>

                </a>

            @endforeach

        </div>

    </section>

    {{-- =========================================================
        ACTIVE GROUP FORM
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="border-b border-white/10 p-5 sm:p-6">

            <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">

                <div class="flex gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border {{ $groupBadgeClass($activeGroup) }} text-3xl">
                        {{ $activeGroupData['icon'] ?? '⚙️' }}
                    </div>

                    <div>

                        <h2 class="text-xl font-black text-white">
                            {{ $activeGroupData['label'] ?? 'General' }} Settings
                        </h2>

                        <p class="mt-1 max-w-3xl text-sm leading-7 text-slate-400">
                            {{ $activeGroupData['description'] ?? 'Pengaturan sistem website.' }}
                        </p>

                        <div class="mt-3 flex flex-wrap gap-2">

                            <span class="rounded-full border border-white/10 bg-white/4 px-3 py-1 text-[11px] font-black text-slate-300">
                                {{ $activeGroupData['count'] ?? 0 }} Total
                            </span>

                            <span class="rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1 text-[11px] font-black text-emerald-200">
                                {{ $activeGroupData['editable_count'] ?? 0 }} Editable
                            </span>

                            <span class="rounded-full border border-amber-400/20 bg-amber-500/10 px-3 py-1 text-[11px] font-black text-amber-200">
                                {{ $activeGroupData['locked_count'] ?? 0 }} Locked
                            </span>

                        </div>

                    </div>

                </div>

                @can('system-settings.manage')

                    <button
                        type="submit"
                        form="system-settings-form"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Simpan Perubahan
                    </button>

                @endcan

            </div>

        </div>

        <form
            id="system-settings-form"
            method="POST"
            action="{{ route('superadmin.system-settings.update') }}"
            class="p-5 sm:p-6">

            @csrf
            @method('PUT')

            <input
                type="hidden"
                name="active_group"
                value="{{ $activeGroup }}">

            <div class="grid gap-5 xl:grid-cols-2">

                @forelse (($activeGroupData['settings'] ?? []) as $setting)

                    @php
                        $isLocked = (bool) ($setting['is_locked'] ?? false);
                        $key = $setting['key'] ?? '';
                        $type = $setting['type'] ?? 'text';
                        $value = old("settings.{$key}", $setting['value'] ?? '');
                    @endphp

                    <article class="rounded-4xl border border-white/10 bg-slate-950/50 p-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="font-black text-white">
                                        {{ $setting['label'] ?? '-' }}
                                    </h3>

                                    <span class="rounded-full border px-2.5 py-1 text-2xs font-black {{ $typeBadgeClass($type) }}">
                                        {{ $setting['type_label'] ?? strtoupper($type) }}
                                    </span>

                                    <span class="rounded-full border px-2.5 py-1 text-2xs font-black {{ $statusBadgeClass($isLocked) }}">
                                        {{ $setting['status_label'] ?? ($isLocked ? 'Locked' : 'Editable') }}
                                    </span>

                                    <span class="rounded-full border px-2.5 py-1 text-2xs font-black {{ $visibilityBadgeClass((bool) ($setting['is_public'] ?? false)) }}">
                                        {{ $setting['visibility_label'] ?? 'Private' }}
                                    </span>

                                </div>

                                <p class="mt-2 break-all text-xs font-bold text-slate-500">
                                    {{ $key }}
                                </p>

                                @if (! empty($setting['description']))

                                    <p class="mt-3 text-sm leading-6 text-slate-400">
                                        {{ $setting['description'] }}
                                    </p>

                                @endif

                            </div>

                            <button
                                type="button"
                                @click="openDetail(@js($key))"
                                class="shrink-0 rounded-2xl border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/8">
                                Detail
                            </button>

                        </div>

                        <div class="mt-5">

                            @if ($isLocked)

                                <div class="rounded-2xl border border-amber-400/20 bg-amber-500/10 px-4 py-3 text-sm font-bold text-amber-200">
                                    🔒 Setting ini dikunci dan tidak bisa diubah dari form.
                                </div>

                                <div class="mt-3 rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm font-bold text-slate-300">
                                    {{ $setting['display_value'] ?? '-' }}
                                </div>

                            @else

                                @if ($type === 'textarea')

                                    <textarea
                                        name="settings[{{ $key }}]"
                                        rows="5"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm leading-7 text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">{{ $value }}</textarea>

                                @elseif ($type === 'boolean')

                                    <input
                                        type="hidden"
                                        name="settings[{{ $key }}]"
                                        value="0">

                                    <label class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950 px-4 py-4">

                                        <div>
                                            <p class="text-sm font-black text-white">
                                                {{ (string) $value === '1' ? 'Aktif' : 'Nonaktif' }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                Centang untuk mengaktifkan pengaturan ini.
                                            </p>
                                        </div>

                                        <input
                                            type="checkbox"
                                            name="settings[{{ $key }}]"
                                            value="1"
                                            @checked((string) $value === '1')
                                            class="h-5 w-5 rounded border-white/10 bg-slate-900 text-violet-600 focus:ring-violet-500">

                                    </label>

                                @elseif ($type === 'select')

                                    <select
                                        name="settings[{{ $key }}]"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                                        @foreach (($setting['options'] ?? []) as $optionValue => $optionLabel)

                                            <option
                                                value="{{ $optionValue }}"
                                                @selected((string) $value === (string) $optionValue)>
                                                {{ $optionLabel }}
                                            </option>

                                        @endforeach

                                    </select>

                                @elseif ($type === 'color')

                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                                        <input
                                            type="color"
                                            value="{{ $value ?: '#7C3AED' }}"
                                            class="h-12 w-full rounded-2xl border border-white/10 bg-slate-950 px-2 py-2 sm:w-24"
                                            oninput="this.nextElementSibling.value = this.value.toUpperCase()">

                                        <input
                                            type="text"
                                            name="settings[{{ $key }}]"
                                            value="{{ $value }}"
                                            placeholder="#7C3AED"
                                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                    </div>

                                @elseif ($type === 'number')

                                    <input
                                        type="number"
                                        name="settings[{{ $key }}]"
                                        value="{{ $value }}"
                                        min="{{ $key === 'transaction_expiry_minutes' ? 5 : 0 }}"
                                        max="{{ $key === 'transaction_expiry_minutes' ? 1440 : null }}"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                @elseif ($type === 'email')

                                    <input
                                        type="email"
                                        name="settings[{{ $key }}]"
                                        value="{{ $value }}"
                                        placeholder="support@example.com"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                @elseif ($type === 'url')

                                    <input
                                        type="url"
                                        name="settings[{{ $key }}]"
                                        value="{{ $value }}"
                                        placeholder="https://example.com"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                @elseif ($type === 'image')

                                    <input
                                        type="text"
                                        name="settings[{{ $key }}]"
                                        value="{{ $value }}"
                                        placeholder="/storage/logo.png atau https://example.com/logo.png"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                    @if (! empty($setting['value']))

                                        <div class="mt-3 rounded-2xl border border-white/10 bg-black/20 p-3">

                                            <p class="break-all text-xs font-bold text-slate-500">
                                                Preview URL:
                                                {{ $setting['value'] }}
                                            </p>

                                        </div>

                                    @endif

                                @elseif ($type === 'phone')

                                    <input
                                        type="text"
                                        name="settings[{{ $key }}]"
                                        value="{{ $value }}"
                                        placeholder="6281234567890"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                @else

                                    <input
                                        type="text"
                                        name="settings[{{ $key }}]"
                                        value="{{ $value }}"
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                @endif

                                @error("settings.{$key}")

                                    <p class="mt-3 text-sm font-bold text-rose-300">
                                        {{ $message }}
                                    </p>

                                @enderror

                            @endif

                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-2 text-xs text-slate-500">

                            <span>
                                Updated:
                                {{ $setting['updated_at'] ?? '-' }}
                            </span>

                            <span>
                                •
                            </span>

                            <span>
                                Sort:
                                {{ $setting['sort_order'] ?? 0 }}
                            </span>

                        </div>

                    </article>

                @empty

                    <div class="xl:col-span-2 rounded-4xl border border-amber-400/20 bg-amber-500/10 p-8 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-amber-400/20 bg-amber-500/10 text-3xl">
                            ⚙️
                        </div>

                        <h3 class="mt-5 text-lg font-black text-white">
                            Belum ada setting
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-amber-100/80">
                            Jalankan seeder SystemSettingSeeder untuk mengisi data default.
                        </p>

                    </div>

                @endforelse

            </div>

            @can('system-settings.manage')

                <div class="mt-6 flex flex-col gap-3 rounded-4xl border border-white/10 bg-slate-950/50 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="font-black text-white">
                            Simpan perubahan {{ $activeGroupData['label'] ?? 'General' }} Settings
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Cache system settings akan dibersihkan otomatis setelah update.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Simpan Perubahan
                    </button>

                </div>

            @else

                <div class="mt-6 rounded-4xl border border-amber-400/20 bg-amber-500/10 px-5 py-4 text-sm font-bold text-amber-200">
                    Anda hanya memiliki akses melihat system settings.
                </div>

            @endcan

        </form>

    </section>

    {{-- =========================================================
        PUBLIC SETTINGS PREVIEW
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Public Settings Preview
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Contoh setting public yang nantinya bisa dipakai oleh frontend.
                </p>
            </div>

            <span class="rounded-full border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200">
                Frontend Ready
            </span>

        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">

            @forelse ($publicSettingsPreview as $setting)

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <div class="flex items-start justify-between gap-3">

                        <div class="min-w-0">

                            <p class="truncate font-black text-white">
                                {{ $setting['label'] ?? '-' }}
                            </p>

                            <p class="mt-1 break-all text-xs font-bold text-slate-500">
                                {{ $setting['key'] ?? '-' }}
                            </p>

                        </div>

                        <span class="shrink-0 rounded-full border px-2.5 py-1 text-2xs font-black {{ $typeBadgeClass($setting['type'] ?? null) }}">
                            {{ $setting['type_label'] ?? '-' }}
                        </span>

                    </div>

                    <p class="mt-4 wrap-break-word text-sm leading-6 text-slate-300">
                        {{ $setting['display_value'] ?? '-' }}
                    </p>

                </div>

            @empty

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5 text-sm text-slate-400">
                    Belum ada public settings.
                </div>

            @endforelse

        </div>

    </section>

    {{-- =========================================================
        CACHE INFORMATION
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-amber-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.18em] text-amber-200">
                    ⚡ Cache Control
                </div>

                <h2 class="text-xl font-black text-white">
                    System Settings Cache
                </h2>

                <p class="mt-2 max-w-3xl text-sm leading-7 text-slate-400">
                    System Settings memakai cache agar frontend lebih cepat.
                    Jika data sudah diubah tetapi belum tampil di halaman publik,
                    bersihkan cache melalui tombol ini.
                </p>

            </div>

            @can('system-settings.manage')

                <form
                    method="POST"
                    action="{{ route('superadmin.system-settings.clear-cache') }}"
                    onsubmit="return confirm('Yakin ingin membersihkan cache System Settings?')"
                    class="shrink-0">

                    @csrf

                    <input
                        type="hidden"
                        name="group"
                        value="{{ $activeGroup }}">

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-2xl bg-amber-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-amber-500/20 transition hover:bg-amber-500 lg:w-auto">
                        Bersihkan Cache
                    </button>

                </form>

            @endcan

        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2">

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Cache Key
                </p>

                <p class="mt-3 break-all text-sm font-black text-white">
                    system_settings.all
                </p>

            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Public Cache Key
                </p>

                <p class="mt-3 break-all text-sm font-black text-white">
                    system_settings.public
                </p>

            </div>

        </div>

    </section>

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="detailOpen"
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-4xl border border-white/10 bg-slate-950 shadow-2xl shadow-black">

            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-slate-950/95 px-6 py-5 backdrop-blur">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-300">
                        Setting Detail
                    </p>

                    <h3 class="mt-1 text-xl font-black text-white" x-text="selected?.label || '-'"></h3>
                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xl text-slate-300 transition hover:bg-white/8">
                    ×
                </button>

            </div>

            <div class="space-y-6 p-6" x-show="selected">

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Group
                        </p>
                        <p class="mt-3 text-sm font-black text-white" x-text="selected?.group_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Type
                        </p>
                        <p class="mt-3 text-sm font-black text-white" x-text="selected?.type_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Status
                        </p>
                        <p class="mt-3 text-sm font-black text-white" x-text="selected?.status_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Visibility
                        </p>
                        <p class="mt-3 text-sm font-black text-white" x-text="selected?.visibility_label"></p>
                    </div>

                </div>

                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Key
                    </h4>

                    <p class="mt-4 break-all rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm font-bold text-slate-300" x-text="selected?.key"></p>

                </div>

                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Current Value
                    </h4>

                    <p class="mt-4 whitespace-pre-wrap wrap-break-word rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm leading-7 text-slate-300" x-text="selected?.display_value"></p>

                </div>

                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Description
                    </h4>

                    <p class="mt-4 whitespace-pre-wrap wrap-break-word text-sm leading-7 text-slate-300" x-text="selected?.description || '-'"></p>

                </div>

                <div
                    x-show="selected?.type === 'select'"
                    class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Select Options
                    </h4>

                    <pre class="mt-5 max-h-72 overflow-auto rounded-3xl border border-white/10 bg-slate-950 p-5 text-xs leading-6 text-slate-300" x-text="JSON.stringify(selected?.options || {}, null, 2)"></pre>

                </div>

                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Raw Setting JSON
                    </h4>

                    <pre class="mt-5 max-h-72 overflow-auto rounded-3xl border border-white/10 bg-slate-950 p-5 text-xs leading-6 text-slate-300" x-text="JSON.stringify(selected || {}, null, 2)"></pre>

                </div>

            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function systemSettingsPage(settings)
    {
        return {
            settings:
                settings || {},

            selected:
                null,

            detailOpen:
                false,

            openDetail(key)
            {
                this.selected =
                    this.settings[key] || null;

                if (! this.selected)
                {
                    return;
                }

                this.detailOpen =
                    true;
            },

            closeModals()
            {
                this.detailOpen =
                    false;

                this.selected =
                    null;
            },
        };
    }
</script>
@endpush

@endsection
