@extends('layouts.superadmin')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <x-ui.page-header
        title="License System"
        description="Kelola lisensi client, domain aktif, masa berlaku, paket fitur, dan status instalasi website."
        icon="🔑">

        <x-slot name="action">

            <x-ui.secondary-button
                type="button"
                onclick="showToast('info','Status lisensi berhasil diperbarui.')">

                🔄 Refresh Licenses

            </x-ui.secondary-button>

            <x-ui.primary-button
                type="button"
                onclick="openModal('createLicenseModal')">

                + Create License

            </x-ui.primary-button>

        </x-slot>

    </x-ui.page-header>

    {{-- =========================================================
        LICENSE HERO
    ========================================================== --}}
    <div class="relative overflow-hidden rounded-[30px] border border-violet-500/20 bg-linear-to-r from-violet-600/30 via-slate-900 to-cyan-500/20 p-6 sm:rounded-[40px] sm:p-8 lg:p-10">

        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 gap-8 xl:grid-cols-2 xl:items-center">

            {{-- Left --}}
            <div>

                <span class="mb-5 inline-flex items-center gap-3 rounded-full border border-green-500/20 bg-green-500/10 px-4 py-2 text-sm font-semibold text-green-400">

                    <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>

                    License Server Active

                </span>

                <h2 class="text-3xl font-black leading-tight sm:text-4xl lg:text-5xl">

                    Kelola Distribusi Website
                    <span class="gradient-text">
                        Secara Aman
                    </span>

                </h2>

                <p class="mt-5 max-w-2xl leading-relaxed text-gray-300">
                    Setiap client dapat memiliki license key unik, domain terdaftar,
                    paket fitur, masa aktif, dan status penggunaan yang dapat dipantau dari satu halaman.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                    <button
                        type="button"
                        onclick="openModal('createLicenseModal')"
                        class="rounded-2xl bg-violet-600 px-6 py-4 text-center font-bold transition hover:bg-violet-700">

                        🔑 Generate License

                    </button>

                    <button
                        type="button"
                        onclick="showToast('success','Pengecekan license server berhasil dijalankan.')"
                        class="rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-center font-bold transition hover:bg-white/10">

                        ✅ Check License Server

                    </button>

                </div>

            </div>

            {{-- Right --}}
            <div class="grid grid-cols-2 gap-4">

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-green-500/20 text-2xl">
                        ✅
                    </div>

                    <p class="text-sm text-gray-400">
                        Active Licenses
                    </p>

                    <h3 class="mt-2 text-3xl font-black text-green-400">
                        48
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-500/20 text-2xl">
                        ⏳
                    </div>

                    <p class="text-sm text-gray-400">
                        Expiring Soon
                    </p>

                    <h3 class="mt-2 text-3xl font-black text-yellow-400">
                        6
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-red-500/20 text-2xl">
                        🚫
                    </div>

                    <p class="text-sm text-gray-400">
                        Suspended
                    </p>

                    <h3 class="mt-2 text-3xl font-black text-red-400">
                        2
                    </h3>

                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 backdrop-blur-xl">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/20 text-2xl">
                        🌐
                    </div>

                    <p class="text-sm text-gray-400">
                        Registered Domains
                    </p>

                    <h3 class="mt-2 text-3xl font-black">
                        54
                    </h3>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">

        @include('components.cards.statistic-card',[
            'title' => 'Total Licenses',
            'value' => '54',
            'growth' => '12',
            'icon' => '🔑'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Active Clients',
            'value' => '48',
            'growth' => '10',
            'icon' => '✅'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Expiring Soon',
            'value' => '6',
            'growth' => '4',
            'icon' => '⏳'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Suspended',
            'value' => '2',
            'growth' => '2',
            'icon' => '🚫'
        ])

    </div>

    {{-- =========================================================
        PACKAGE OVERVIEW
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-3">

        @php
            $licensePackages = [
                [
                    'name' => 'Starter',
                    'icon' => '🥉',
                    'price' => 'Rp 499K',
                    'clients' => '18 Clients',
                    'description' => 'Cocok untuk toko top up sederhana dengan kebutuhan dasar.',
                    'class' => 'border-amber-700/30 bg-amber-700/10',
                    'buttonClass' => 'bg-amber-700 hover:bg-amber-800',
                    'features' => [
                        '1 domain aktif',
                        'Frontend top up',
                        'Admin panel dasar',
                        'Guest checkout',
                        'Update selama 3 bulan',
                    ],
                ],
                [
                    'name' => 'Business',
                    'icon' => '🥇',
                    'price' => 'Rp 999K',
                    'clients' => '24 Clients',
                    'description' => 'Paket paling populer untuk toko top up profesional.',
                    'class' => 'border-violet-500/30 bg-violet-500/10',
                    'buttonClass' => 'bg-violet-600 hover:bg-violet-700',
                    'features' => [
                        '1 domain aktif',
                        'Frontend premium',
                        'Admin panel lengkap',
                        'Digiflazz dan Midtrans',
                        'Update selama 12 bulan',
                    ],
                ],
                [
                    'name' => 'Enterprise',
                    'icon' => '💎',
                    'price' => 'Rp 1.999K',
                    'clients' => '12 Clients',
                    'description' => 'Paket lengkap untuk client dengan kebutuhan white-label.',
                    'class' => 'border-cyan-500/30 bg-cyan-500/10',
                    'buttonClass' => 'bg-cyan-600 hover:bg-cyan-700',
                    'features' => [
                        'Maksimal 3 domain',
                        'White-label branding',
                        'Super admin tools',
                        'Priority support',
                        'Update selama 24 bulan',
                    ],
                ],
            ];
        @endphp

        @foreach($licensePackages as $package)

            <article class="rounded-[28px] border p-6 sm:rounded-[36px] {{ $package['class'] }}">

                <div class="flex items-start justify-between gap-4">

                    <div class="text-6xl">
                        {{ $package['icon'] }}
                    </div>

                    <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-bold text-gray-300">
                        {{ $package['clients'] }}
                    </span>

                </div>

                <h2 class="mt-6 text-3xl font-black">
                    {{ $package['name'] }}
                </h2>

                <p class="mt-2 text-2xl font-black text-violet-400">
                    {{ $package['price'] }}
                </p>

                <p class="mt-4 text-sm leading-relaxed text-gray-300">
                    {{ $package['description'] }}
                </p>

                <div class="my-6 border-t border-white/10"></div>

                <div class="space-y-4">

                    @foreach($package['features'] as $feature)

                        <div class="flex items-start gap-3">

                            <span class="text-green-400">
                                ✅
                            </span>

                            <span class="text-sm text-gray-300">
                                {{ $feature }}
                            </span>

                        </div>

                    @endforeach

                </div>

                <button
                    type="button"
                    onclick="showToast('info','Paket {{ $package['name'] }} berhasil dipilih sebagai preview UI.')"
                    class="mt-8 w-full rounded-2xl px-5 py-4 font-bold transition {{ $package['buttonClass'] }}">

                    Pilih Paket {{ $package['name'] }}

                </button>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        LICENSE FILTER
    ========================================================== --}}
    <x-ui.card padding="p-5 sm:p-6">

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-5">

            @include('components.forms.input',[
                'label' => 'Search License',
                'name' => 'search',
                'placeholder' => 'Cari client, domain, atau license key...'
            ])

            <x-forms.select
                label="Package"
                name="package"
                placeholder="Semua Paket"
                icon="📦">

                <option value="starter" class="bg-slate-900 text-white">
                    Starter
                </option>

                <option value="business" class="bg-slate-900 text-white">
                    Business
                </option>

                <option value="enterprise" class="bg-slate-900 text-white">
                    Enterprise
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

                <option value="expiring" class="bg-slate-900 text-white">
                    Expiring Soon
                </option>

                <option value="expired" class="bg-slate-900 text-white">
                    Expired
                </option>

                <option value="suspended" class="bg-slate-900 text-white">
                    Suspended
                </option>

                <option value="revoked" class="bg-slate-900 text-white">
                    Revoked
                </option>

            </x-forms.select>

            <x-forms.select
                label="Domain Status"
                name="domain_status"
                placeholder="Semua Domain"
                icon="🌐">

                <option value="verified" class="bg-slate-900 text-white">
                    Verified
                </option>

                <option value="pending" class="bg-slate-900 text-white">
                    Pending Verification
                </option>

                <option value="invalid" class="bg-slate-900 text-white">
                    Invalid Domain
                </option>

            </x-forms.select>

            <x-forms.select
                label="Periode"
                name="period"
                placeholder="Semua Periode"
                icon="📅">

                <option value="today" class="bg-slate-900 text-white">
                    Hari Ini
                </option>

                <option value="30-days" class="bg-slate-900 text-white">
                    30 Hari Terakhir
                </option>

                <option value="90-days" class="bg-slate-900 text-white">
                    90 Hari Terakhir
                </option>

                <option value="all" class="bg-slate-900 text-white">
                    Semua Data
                </option>

            </x-forms.select>

        </div>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:justify-end">

            <button
                type="button"
                onclick="showToast('warning','Filter lisensi berhasil direset.')"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-bold transition hover:bg-white/10">

                Reset Filter

            </button>

            <button
                type="button"
                onclick="showToast('success','Filter lisensi berhasil diterapkan.')"
                class="rounded-2xl bg-violet-600 px-5 py-3 font-bold transition hover:bg-violet-700">

                Apply Filter

            </button>

        </div>

    </x-ui.card>

    {{-- =========================================================
        LICENSE CARDS
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Client Licenses"
            description="Daftar lisensi website yang sudah didistribusikan ke client.">

            <x-slot name="action">

                <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-gray-400">
                    Showing 8 of 54 licenses
                </span>

            </x-slot>

        </x-ui.section-header>

        @php
            $licenses = [
                [
                    'id' => 'LIC-2026-0054',
                    'client' => 'Nusantara Topup',
                    'email' => 'owner@nusantaratopup.com',
                    'domain' => 'nusantaratopup.com',
                    'package' => 'Enterprise',
                    'status' => 'active',
                    'domainStatus' => 'verified',
                    'licenseKey' => 'TG-ENT-26-NUSA-84X2',
                    'created' => '28 Mei 2026',
                    'expires' => '28 Mei 2028',
                    'remaining' => '730 hari tersisa',
                    'maxDomains' => '3 Domains',
                    'icon' => '💎',
                    'iconClass' => 'bg-cyan-500/20',
                    'cardClass' => 'border-cyan-500/20 bg-cyan-500/5',
                ],
                [
                    'id' => 'LIC-2026-0053',
                    'client' => 'Gaming Store ID',
                    'email' => 'admin@gamingstore.id',
                    'domain' => 'gamingstore.id',
                    'package' => 'Business',
                    'status' => 'active',
                    'domainStatus' => 'verified',
                    'licenseKey' => 'TG-BIZ-26-GAME-72Q9',
                    'created' => '26 Mei 2026',
                    'expires' => '26 Mei 2027',
                    'remaining' => '363 hari tersisa',
                    'maxDomains' => '1 Domain',
                    'icon' => '🥇',
                    'iconClass' => 'bg-violet-500/20',
                    'cardClass' => 'border-white/10 bg-white/5',
                ],
                [
                    'id' => 'LIC-2026-0052',
                    'client' => 'Diamond Center',
                    'email' => 'owner@diamondcenter.com',
                    'domain' => 'diamondcenter.com',
                    'package' => 'Starter',
                    'status' => 'expiring',
                    'domainStatus' => 'verified',
                    'licenseKey' => 'TG-STA-26-DIAM-93P4',
                    'created' => '15 Februari 2026',
                    'expires' => '15 Juni 2026',
                    'remaining' => '18 hari tersisa',
                    'maxDomains' => '1 Domain',
                    'icon' => '🥉',
                    'iconClass' => 'bg-yellow-500/20',
                    'cardClass' => 'border-yellow-500/20 bg-yellow-500/5',
                ],
                [
                    'id' => 'LIC-2026-0051',
                    'client' => 'Bintang Game',
                    'email' => 'admin@bintanggalaxy.id',
                    'domain' => 'bintanggalaxy.id',
                    'package' => 'Business',
                    'status' => 'suspended',
                    'domainStatus' => 'verified',
                    'licenseKey' => 'TG-BIZ-26-BINT-17K6',
                    'created' => '10 Januari 2026',
                    'expires' => '10 Januari 2027',
                    'remaining' => 'Suspended',
                    'maxDomains' => '1 Domain',
                    'icon' => '🚫',
                    'iconClass' => 'bg-red-500/20',
                    'cardClass' => 'border-red-500/20 bg-red-500/5',
                ],
                [
                    'id' => 'LIC-2026-0050',
                    'client' => 'Voucherin',
                    'email' => 'hello@voucherin.id',
                    'domain' => 'voucherin.id',
                    'package' => 'Business',
                    'status' => 'active',
                    'domainStatus' => 'verified',
                    'licenseKey' => 'TG-BIZ-26-VOUC-54J8',
                    'created' => '2 Januari 2026',
                    'expires' => '2 Januari 2027',
                    'remaining' => '219 hari tersisa',
                    'maxDomains' => '1 Domain',
                    'icon' => '🥇',
                    'iconClass' => 'bg-violet-500/20',
                    'cardClass' => 'border-white/10 bg-white/5',
                ],
                [
                    'id' => 'LIC-2026-0049',
                    'client' => 'Arena Topup',
                    'email' => 'owner@arenatopup.com',
                    'domain' => 'arenatopup.com',
                    'package' => 'Enterprise',
                    'status' => 'active',
                    'domainStatus' => 'pending',
                    'licenseKey' => 'TG-ENT-26-AREN-62V1',
                    'created' => '1 Januari 2026',
                    'expires' => '1 Januari 2028',
                    'remaining' => '583 hari tersisa',
                    'maxDomains' => '3 Domains',
                    'icon' => '💎',
                    'iconClass' => 'bg-cyan-500/20',
                    'cardClass' => 'border-white/10 bg-white/5',
                ],
                [
                    'id' => 'LIC-2026-0048',
                    'client' => 'Fast Diamond',
                    'email' => 'admin@fastdiamond.id',
                    'domain' => 'fastdiamond.id',
                    'package' => 'Starter',
                    'status' => 'expired',
                    'domainStatus' => 'verified',
                    'licenseKey' => 'TG-STA-25-FAST-28M7',
                    'created' => '1 Februari 2025',
                    'expires' => '1 Februari 2026',
                    'remaining' => 'Expired',
                    'maxDomains' => '1 Domain',
                    'icon' => '⏳',
                    'iconClass' => 'bg-gray-500/20',
                    'cardClass' => 'border-gray-500/20 bg-gray-500/5',
                ],
                [
                    'id' => 'LIC-2026-0047',
                    'client' => 'Pixel Reload',
                    'email' => 'owner@pixelreload.com',
                    'domain' => 'pixelreload.com',
                    'package' => 'Business',
                    'status' => 'revoked',
                    'domainStatus' => 'invalid',
                    'licenseKey' => 'TG-BIZ-25-PIXE-36C4',
                    'created' => '10 Desember 2025',
                    'expires' => '-',
                    'remaining' => 'Revoked',
                    'maxDomains' => '1 Domain',
                    'icon' => '❌',
                    'iconClass' => 'bg-red-500/20',
                    'cardClass' => 'border-red-500/20 bg-red-500/5',
                ],
            ];
        @endphp

        <div class="space-y-4">

            @foreach($licenses as $license)

                <article class="rounded-[28px] border p-5 transition hover:border-violet-500/40 hover:bg-white/10 sm:rounded-[32px] {{ $license['cardClass'] }}">

                    <div class="flex flex-col gap-6 2xl:flex-row 2xl:items-center 2xl:justify-between">

                        {{-- Client Information --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl {{ $license['iconClass'] }}">
                                {{ $license['icon'] }}
                            </div>

                            <div class="min-w-0">

                                <div class="mb-3 flex flex-wrap items-center gap-3">

                                    <h3 class="text-lg font-black sm:text-xl">
                                        {{ $license['client'] }}
                                    </h3>

                                    @include('components.badges.status-badge',[
                                        'status' => $license['status']
                                    ])

                                </div>

                                <p class="wrap-break-word text-sm font-semibold text-violet-400">
                                    {{ $license['id'] }}
                                </p>

                                <p class="mt-2 wrap-break-word text-sm text-gray-400">
                                    ✉️ {{ $license['email'] }}
                                </p>

                                <p class="mt-2 wrap-break-word text-sm text-gray-400">
                                    🌐 {{ $license['domain'] }}
                                </p>

                            </div>

                        </div>

                        {{-- Metadata --}}
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 2xl:w-[660px]">

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Package
                                </p>

                                <h4 class="mt-1 text-sm font-black">
                                    {{ $license['package'] }}
                                </h4>

                            </div>

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Domain
                                </p>

                                <h4 class="mt-1 text-sm font-black">
                                    {{ ucfirst($license['domainStatus']) }}
                                </h4>

                            </div>

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Expires
                                </p>

                                <h4 class="mt-1 text-sm font-black">
                                    {{ $license['expires'] }}
                                </h4>

                            </div>

                            <div class="rounded-2xl bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    Remaining
                                </p>

                                <h4 class="mt-1 text-sm font-black">
                                    {{ $license['remaining'] }}
                                </h4>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 2xl:shrink-0">

                            <button
                                type="button"
                                onclick="openModal('licenseDetailModal')"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                👁️ Detail

                            </button>

                            <button
                                type="button"
                                onclick="openModal('extendLicenseModal')"
                                class="rounded-2xl bg-violet-600 px-4 py-3 text-sm font-bold transition hover:bg-violet-700">

                                🕒 Extend

                            </button>

                            @if($license['status'] === 'suspended')

                                <button
                                    type="button"
                                    onclick="showToast('success','License berhasil diaktifkan kembali.')"
                                    class="rounded-2xl bg-green-500/10 px-4 py-3 text-sm font-bold text-green-400 transition hover:bg-green-500/20">

                                    ✅ Activate

                                </button>

                            @else

                                <button
                                    type="button"
                                    onclick="openModal('suspendLicenseModal')"
                                    class="rounded-2xl bg-yellow-500/10 px-4 py-3 text-sm font-bold text-yellow-400 transition hover:bg-yellow-500/20">

                                    ⏸ Suspend

                                </button>

                            @endif

                            <button
                                type="button"
                                onclick="openModal('revokeLicenseModal')"
                                class="rounded-2xl bg-red-500/10 px-4 py-3 text-sm font-bold text-red-400 transition hover:bg-red-500/20">

                                🚫 Revoke

                            </button>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="mt-8 flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-sm text-gray-400">
                Menampilkan 1–8 dari 54 license.
            </p>

            <div class="flex flex-wrap items-center gap-2">

                <button
                    type="button"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-gray-400 transition hover:bg-white/10">

                    ← Previous

                </button>

                <button
                    type="button"
                    class="rounded-xl bg-violet-600 px-4 py-3 text-sm font-bold">

                    1

                </button>

                <button
                    type="button"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm transition hover:bg-white/10">

                    2

                </button>

                <button
                    type="button"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm transition hover:bg-white/10">

                    3

                </button>

                <button
                    type="button"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm transition hover:bg-white/10">

                    Next →

                </button>

            </div>

        </div>

    </x-ui.card>

</section>

{{-- =========================================================
    CREATE LICENSE MODAL
========================================================== --}}
<x-modals.modal id="createLicenseModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Create New License
        </h2>

        <p class="mt-2 text-gray-400">
            Buat license key baru untuk client website.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <div class="space-y-5">

            <div class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                <div class="flex items-start gap-4">

                    <div class="text-2xl">
                        🔑
                    </div>

                    <div>

                        <h3 class="font-black text-cyan-400">
                            License Key Otomatis
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-gray-300">
                            License key unik akan dibuat otomatis berdasarkan paket dan client.
                        </p>

                    </div>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                @include('components.forms.input',[
                    'label' => 'Client Name',
                    'name' => 'client_name',
                    'placeholder' => 'Contoh: Nusantara Topup',
                    'required' => true
                ])

                @include('components.forms.input',[
                    'label' => 'Client Email',
                    'name' => 'client_email',
                    'type' => 'email',
                    'placeholder' => 'owner@example.com',
                    'required' => true
                ])

            </div>

            @include('components.forms.input',[
                'label' => 'Primary Domain',
                'name' => 'primary_domain',
                'placeholder' => 'Contoh: example.com',
                'required' => true
            ])

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <x-forms.select
                    label="License Package"
                    name="license_package"
                    placeholder="Pilih paket lisensi"
                    icon="📦"
                    required>

                    <option value="starter" class="bg-slate-900 text-white">
                        Starter
                    </option>

                    <option value="business" class="bg-slate-900 text-white">
                        Business
                    </option>

                    <option value="enterprise" class="bg-slate-900 text-white">
                        Enterprise
                    </option>

                </x-forms.select>

                <x-forms.select
                    label="License Duration"
                    name="license_duration"
                    placeholder="Pilih masa berlaku"
                    icon="📅"
                    required>

                    <option value="3-months" class="bg-slate-900 text-white">
                        3 Bulan
                    </option>

                    <option value="6-months" class="bg-slate-900 text-white">
                        6 Bulan
                    </option>

                    <option value="12-months" class="bg-slate-900 text-white">
                        12 Bulan
                    </option>

                    <option value="24-months" class="bg-slate-900 text-white">
                        24 Bulan
                    </option>

                    <option value="lifetime" class="bg-slate-900 text-white">
                        Lifetime
                    </option>

                </x-forms.select>

            </div>

            @include('components.forms.textarea',[
                'label' => 'License Notes',
                'name' => 'license_notes',
                'placeholder' => 'Tambahkan catatan untuk client...',
                'rows' => 4
            ])

            <div class="space-y-4">

                @include('components.forms.checkbox',[
                    'label' => 'Enable Domain Verification',
                    'name' => 'enable_domain_verification',
                    'description' => 'Pastikan lisensi hanya berjalan pada domain yang terdaftar.',
                    'checked' => true
                ])

                @include('components.forms.checkbox',[
                    'label' => 'Send License Email',
                    'name' => 'send_license_email',
                    'description' => 'Kirim license key dan petunjuk aktivasi melalui email client.',
                    'checked' => true
                ])

                @include('components.forms.checkbox',[
                    'label' => 'Enable Automatic Update',
                    'name' => 'enable_automatic_update',
                    'description' => 'Izinkan client menerima update sesuai periode paket.',
                    'checked' => true
                ])

            </div>

        </div>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button
            type="button"
            onclick="closeModal()">

            Cancel

        </x-ui.secondary-button>

        <x-ui.primary-button
            type="button"
            onclick="showToast('success','License baru berhasil dibuat sebagai preview UI.'); closeModal();">

            🔑 Generate License

        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

{{-- =========================================================
    LICENSE DETAIL MODAL
========================================================== --}}
<x-modals.modal id="licenseDetailModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            License Detail
        </h2>

        <p class="mt-2 text-gray-400">
            Informasi lengkap license client.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <div class="space-y-5">

            <div class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-500/20 text-2xl">
                            ✅
                        </div>

                        <div>

                            <h3 class="text-xl font-black text-green-400">
                                License Active
                            </h3>

                            <p class="mt-2 text-sm leading-relaxed text-gray-300">
                                License berjalan normal pada domain yang sudah terverifikasi.
                            </p>

                        </div>

                    </div>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Client Name
                    </p>

                    <h3 class="mt-2 font-black">
                        Nusantara Topup
                    </h3>

                </div>

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Package
                    </p>

                    <h3 class="mt-2 font-black text-cyan-400">
                        Enterprise
                    </h3>

                </div>

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Primary Domain
                    </p>

                    <h3 class="mt-2 wrap-break-word font-black">
                        nusantaratopup.com
                    </h3>

                </div>

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Maximum Domains
                    </p>

                    <h3 class="mt-2 font-black">
                        3 Domains
                    </h3>

                </div>

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Created
                    </p>

                    <h3 class="mt-2 font-black">
                        28 Mei 2026
                    </h3>

                </div>

                <div class="rounded-3xl bg-white/5 p-5">

                    <p class="text-sm text-gray-400">
                        Expires
                    </p>

                    <h3 class="mt-2 font-black">
                        28 Mei 2028
                    </h3>

                </div>

            </div>

            <div class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                <p class="text-sm text-gray-300">
                    License Key
                </p>

                <div class="mt-3 flex flex-col gap-3 sm:flex-row">

                    <input
                        type="text"
                        value="TG-ENT-26-NUSA-84X2"
                        readonly
                        class="min-w-0 flex-1 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 font-black text-violet-300 focus:outline-none">

                    <button
                        type="button"
                        onclick="showToast('success','License key berhasil disalin.')"
                        class="rounded-2xl bg-violet-600 px-5 py-3 font-bold transition hover:bg-violet-700">

                        📋 Copy Key

                    </button>

                </div>

            </div>

            <div>

                <h3 class="mb-3 text-lg font-black">
                    Enabled Features
                </h3>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                    @foreach([
                        'White-label branding',
                        'Digiflazz integration',
                        'Midtrans gateway',
                        'Super admin tools',
                        'Maximum 3 domains',
                        'Priority updates',
                    ] as $feature)

                        <div class="flex items-center gap-3 rounded-2xl bg-white/5 p-4">

                            <span class="text-green-400">
                                ✅
                            </span>

                            <span class="text-sm text-gray-300">
                                {{ $feature }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button
            type="button"
            onclick="closeModal()">

            Close

        </x-ui.secondary-button>

        <x-ui.primary-button
            type="button"
            onclick="openModal('extendLicenseModal')">

            🕒 Extend License

        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

{{-- =========================================================
    EXTEND LICENSE MODAL
========================================================== --}}
<x-modals.modal id="extendLicenseModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Extend License
        </h2>

        <p class="mt-2 text-gray-400">
            Perpanjang masa berlaku license client.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <div class="space-y-5">

            <div class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                <h3 class="font-black text-cyan-400">
                    Current License
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">
                    License Nusantara Topup aktif hingga 28 Mei 2028.
                </p>

            </div>

            <x-forms.select
                label="Extension Duration"
                name="extension_duration"
                placeholder="Pilih durasi perpanjangan"
                icon="📅">

                <option value="1-month" class="bg-slate-900 text-white">
                    Tambah 1 Bulan
                </option>

                <option value="3-months" class="bg-slate-900 text-white">
                    Tambah 3 Bulan
                </option>

                <option value="6-months" class="bg-slate-900 text-white">
                    Tambah 6 Bulan
                </option>

                <option value="12-months" class="bg-slate-900 text-white">
                    Tambah 12 Bulan
                </option>

                <option value="24-months" class="bg-slate-900 text-white">
                    Tambah 24 Bulan
                </option>

            </x-forms.select>

            @include('components.forms.textarea',[
                'label' => 'Extension Notes',
                'name' => 'extension_notes',
                'placeholder' => 'Tuliskan catatan perpanjangan license...',
                'rows' => 4
            ])

            @include('components.forms.checkbox',[
                'label' => 'Send Extension Email',
                'name' => 'send_extension_email',
                'description' => 'Kirim notifikasi perpanjangan license melalui email client.',
                'checked' => true
            ])

        </div>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button
            type="button"
            onclick="closeModal()">

            Cancel

        </x-ui.secondary-button>

        <x-ui.primary-button
            type="button"
            onclick="showToast('success','License berhasil diperpanjang sebagai preview UI.'); closeModal();">

            🕒 Extend License

        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

{{-- =========================================================
    SUSPEND LICENSE MODAL
========================================================== --}}
<x-modals.confirmation-modal
    id="suspendLicenseModal"
    title="Suspend Client License"
    message="License client akan dinonaktifkan sementara. Website client tidak dapat menggunakan fitur berlisensi hingga license diaktifkan kembali."
    confirmText="Ya, Suspend License"
    confirmColor="yellow"/>

{{-- =========================================================
    REVOKE LICENSE MODAL
========================================================== --}}
<x-modals.confirmation-modal
    id="revokeLicenseModal"
    title="Revoke Client License"
    message="License client akan dicabut permanen dan tidak dapat digunakan kembali. Pastikan kamu memahami dampaknya sebelum melanjutkan."
    confirmText="Ya, Revoke License"
    confirmColor="red"/>

@endsection