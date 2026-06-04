@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE CUSTOMERS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data berikut masih berupa dummy.
    | Pada tahap backend:
    |
    | - Guest berasal dari transaksi tanpa akun
    | - User berasal dari tabel users
    | - Member memiliki level membership aktif
    | - Suspend, activate, upgrade, dan downgrade wajib melalui backend
    |
    */

    $customers = [
        [
            'id' => 1,
            'customerId' => 'CUS-2026-0001',
            'userId' => 'USR-2026-0001',
            'type' => 'member',
            'typeLabel' => 'Member',
            'name' => 'Rizky Pratama',
            'email' => 'rizky@example.com',
            'avatar' => 'RP',
            'status' => 'active',
            'statusLabel' => 'Active',
            'membershipLevel' => 'Gold Member',
            'membershipSince' => '12 Januari 2026',
            'membershipExpiredAt' => '12 Januari 2027',
            'discountPercentage' => 5,
            'balance' => 125000,
            'totalTransactions' => 42,
            'successfulTransactions' => 40,
            'failedTransactions' => 2,
            'totalSpent' => 2485000,
            'lastTransactionAt' => '28 Mei 2026, 15:42 WIB',
            'registeredAt' => '12 Januari 2026, 09:24 WIB',
            'lastLoginAt' => '28 Mei 2026, 14:12 WIB',
            'emailVerified' => true,
            'notes' => 'Pelanggan aktif dengan frekuensi transaksi tinggi.',
            'transactions' => [
                [
                    'invoice' => 'TRX202605280001',
                    'game' => 'Mobile Legends',
                    'product' => '86 Diamonds',
                    'amount' => 23500,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'createdAt' => '28 Mei 2026, 15:42 WIB',
                ],
                [
                    'invoice' => 'TRX202605210014',
                    'game' => 'Free Fire',
                    'product' => '355 Diamonds',
                    'amount' => 45900,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'createdAt' => '21 Mei 2026, 18:06 WIB',
                ],
                [
                    'invoice' => 'TRX202605170028',
                    'game' => 'Mobile Legends',
                    'product' => '257 Diamonds',
                    'amount' => 68500,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'createdAt' => '17 Mei 2026, 20:18 WIB',
                ],
            ],
        ],
        [
            'id' => 2,
            'customerId' => 'CUS-2026-0002',
            'userId' => '-',
            'type' => 'guest',
            'typeLabel' => 'Guest',
            'name' => 'Guest Customer',
            'email' => 'guest@example.com',
            'avatar' => 'GC',
            'status' => 'guest',
            'statusLabel' => 'Guest Checkout',
            'membershipLevel' => '-',
            'membershipSince' => '-',
            'membershipExpiredAt' => '-',
            'discountPercentage' => 0,
            'balance' => 0,
            'totalTransactions' => 3,
            'successfulTransactions' => 2,
            'failedTransactions' => 1,
            'totalSpent' => 87400,
            'lastTransactionAt' => '28 Mei 2026, 15:38 WIB',
            'registeredAt' => '-',
            'lastLoginAt' => '-',
            'emailVerified' => false,
            'notes' => 'Pelanggan menggunakan checkout tanpa akun.',
            'transactions' => [
                [
                    'invoice' => 'TRX202605280002',
                    'game' => 'Free Fire',
                    'product' => '140 Diamonds',
                    'amount' => 18900,
                    'status' => 'processing',
                    'statusLabel' => 'Processing',
                    'createdAt' => '28 Mei 2026, 15:38 WIB',
                ],
                [
                    'invoice' => 'TRX202605190020',
                    'game' => 'Mobile Legends',
                    'product' => '172 Diamonds',
                    'amount' => 45900,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'createdAt' => '19 Mei 2026, 11:24 WIB',
                ],
            ],
        ],
        [
            'id' => 3,
            'customerId' => 'CUS-2026-0003',
            'userId' => 'USR-2026-0003',
            'type' => 'user',
            'typeLabel' => 'User',
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.com',
            'avatar' => 'NP',
            'status' => 'active',
            'statusLabel' => 'Active',
            'membershipLevel' => '-',
            'membershipSince' => '-',
            'membershipExpiredAt' => '-',
            'discountPercentage' => 0,
            'balance' => 25000,
            'totalTransactions' => 14,
            'successfulTransactions' => 12,
            'failedTransactions' => 2,
            'totalSpent' => 786500,
            'lastTransactionAt' => '28 Mei 2026, 15:24 WIB',
            'registeredAt' => '02 Februari 2026, 13:08 WIB',
            'lastLoginAt' => '28 Mei 2026, 13:54 WIB',
            'emailVerified' => true,
            'notes' => 'User aktif dan berpotensi melakukan upgrade membership.',
            'transactions' => [
                [
                    'invoice' => 'TRX202605280003',
                    'game' => 'Valorant',
                    'product' => '475 VP',
                    'amount' => 48500,
                    'status' => 'pending',
                    'statusLabel' => 'Waiting Payment',
                    'createdAt' => '28 Mei 2026, 15:24 WIB',
                ],
                [
                    'invoice' => 'TRX202605180018',
                    'game' => 'Mobile Legends',
                    'product' => '257 Diamonds',
                    'amount' => 68500,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'createdAt' => '18 Mei 2026, 17:20 WIB',
                ],
            ],
        ],
        [
            'id' => 4,
            'customerId' => 'CUS-2026-0004',
            'userId' => 'USR-2026-0004',
            'type' => 'user',
            'typeLabel' => 'User',
            'name' => 'Fajar Akbar',
            'email' => 'fajar@example.com',
            'avatar' => 'FA',
            'status' => 'suspended',
            'statusLabel' => 'Suspended',
            'membershipLevel' => '-',
            'membershipSince' => '-',
            'membershipExpiredAt' => '-',
            'discountPercentage' => 0,
            'balance' => 0,
            'totalTransactions' => 9,
            'successfulTransactions' => 6,
            'failedTransactions' => 3,
            'totalSpent' => 642300,
            'lastTransactionAt' => '28 Mei 2026, 15:12 WIB',
            'registeredAt' => '20 Februari 2026, 10:18 WIB',
            'lastLoginAt' => '27 Mei 2026, 22:46 WIB',
            'emailVerified' => true,
            'notes' => 'Akun ditangguhkan sementara karena perlu pemeriksaan aktivitas.',
            'transactions' => [
                [
                    'invoice' => 'TRX202605280004',
                    'game' => 'PUBG Mobile',
                    'product' => '325 UC',
                    'amount' => 74900,
                    'status' => 'failed',
                    'statusLabel' => 'Failed',
                    'createdAt' => '28 Mei 2026, 15:12 WIB',
                ],
            ],
        ],
        [
            'id' => 5,
            'customerId' => 'CUS-2026-0005',
            'userId' => '-',
            'type' => 'guest',
            'typeLabel' => 'Guest',
            'name' => 'Guest Customer',
            'email' => 'buyer@example.com',
            'avatar' => 'GC',
            'status' => 'guest',
            'statusLabel' => 'Guest Checkout',
            'membershipLevel' => '-',
            'membershipSince' => '-',
            'membershipExpiredAt' => '-',
            'discountPercentage' => 0,
            'balance' => 0,
            'totalTransactions' => 1,
            'successfulTransactions' => 1,
            'failedTransactions' => 0,
            'totalSpent' => 76900,
            'lastTransactionAt' => '28 Mei 2026, 15:06 WIB',
            'registeredAt' => '-',
            'lastLoginAt' => '-',
            'emailVerified' => false,
            'notes' => 'Guest checkout untuk pembelian Honkai: Star Rail.',
            'transactions' => [
                [
                    'invoice' => 'TRX202605280005',
                    'game' => 'Honkai: Star Rail',
                    'product' => 'Express Supply Pass',
                    'amount' => 76900,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'createdAt' => '28 Mei 2026, 15:06 WIB',
                ],
            ],
        ],
        [
            'id' => 6,
            'customerId' => 'CUS-2026-0006',
            'userId' => 'USR-2026-0006',
            'type' => 'member',
            'typeLabel' => 'Member',
            'name' => 'Aulia Rahman',
            'email' => 'aulia@example.com',
            'avatar' => 'AR',
            'status' => 'active',
            'statusLabel' => 'Active',
            'membershipLevel' => 'Silver Member',
            'membershipSince' => '08 Maret 2026',
            'membershipExpiredAt' => '08 Maret 2027',
            'discountPercentage' => 3,
            'balance' => 87000,
            'totalTransactions' => 26,
            'successfulTransactions' => 25,
            'failedTransactions' => 1,
            'totalSpent' => 1546000,
            'lastTransactionAt' => '27 Mei 2026, 19:24 WIB',
            'registeredAt' => '18 Februari 2026, 08:42 WIB',
            'lastLoginAt' => '27 Mei 2026, 18:58 WIB',
            'emailVerified' => true,
            'notes' => 'Member aktif dengan diskon Silver sebesar 3%.',
            'transactions' => [
                [
                    'invoice' => 'TRX202605270006',
                    'game' => 'Genshin Impact',
                    'product' => 'Blessing of the Welkin Moon',
                    'amount' => 74900,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'createdAt' => '27 Mei 2026, 19:24 WIB',
                ],
            ],
        ],
        [
            'id' => 7,
            'customerId' => 'CUS-2026-0007',
            'userId' => 'USR-2026-0007',
            'type' => 'user',
            'typeLabel' => 'User',
            'name' => 'Salsa Maharani',
            'email' => 'salsa@example.com',
            'avatar' => 'SM',
            'status' => 'inactive',
            'statusLabel' => 'Inactive',
            'membershipLevel' => '-',
            'membershipSince' => '-',
            'membershipExpiredAt' => '-',
            'discountPercentage' => 0,
            'balance' => 0,
            'totalTransactions' => 0,
            'successfulTransactions' => 0,
            'failedTransactions' => 0,
            'totalSpent' => 0,
            'lastTransactionAt' => '-',
            'registeredAt' => '04 April 2026, 12:10 WIB',
            'lastLoginAt' => '04 April 2026, 12:18 WIB',
            'emailVerified' => false,
            'notes' => 'User baru belum pernah melakukan transaksi.',
            'transactions' => [],
        ],
        [
            'id' => 8,
            'customerId' => 'CUS-2026-0008',
            'userId' => 'USR-2026-0008',
            'type' => 'member',
            'typeLabel' => 'Member',
            'name' => 'Dimas Saputra',
            'email' => 'dimas@example.com',
            'avatar' => 'DS',
            'status' => 'active',
            'statusLabel' => 'Active',
            'membershipLevel' => 'Platinum Member',
            'membershipSince' => '01 Januari 2026',
            'membershipExpiredAt' => '01 Januari 2027',
            'discountPercentage' => 7,
            'balance' => 325000,
            'totalTransactions' => 68,
            'successfulTransactions' => 65,
            'failedTransactions' => 3,
            'totalSpent' => 6785000,
            'lastTransactionAt' => '25 Mei 2026, 13:18 WIB',
            'registeredAt' => '12 Desember 2025, 16:22 WIB',
            'lastLoginAt' => '28 Mei 2026, 10:42 WIB',
            'emailVerified' => true,
            'notes' => 'Pelanggan prioritas dengan level Platinum.',
            'transactions' => [
                [
                    'invoice' => 'TRX202605250008',
                    'game' => 'Free Fire',
                    'product' => '355 Diamonds',
                    'amount' => 45900,
                    'status' => 'refunded',
                    'statusLabel' => 'Refunded',
                    'createdAt' => '25 Mei 2026, 13:18 WIB',
                ],
            ],
        ],
    ];
@endphp

<section
    x-data="superadminCustomerManager(
        @js($customers)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Business Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Customers Management
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau pelanggan guest, user terdaftar, member aktif, status akun, saldo, dan riwayat transaksi.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="refreshCustomers()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Refresh Data

            </button>

            <button
                type="button"
                @click="exportCustomers()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Customers

            </button>

        </div>

    </div>

    {{-- =========================================================
        HERO OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Customer Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Kelola Pelanggan

                    <span class="gradient-text block">
                        Secara Terstruktur
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Lihat profil pelanggan, total belanja, aktivitas transaksi, saldo, membership, dan status akun dari satu halaman.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-107.5">

                @foreach([
                    [
                        'title' => 'Registered Users',
                        'value' => '4.286',
                        'icon' => '👥',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Active Members',
                        'value' => '1.248',
                        'icon' => '⭐',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Guest Checkouts',
                        'value' => '8.642',
                        'icon' => '🛒',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'New Users Today',
                        'value' => '86',
                        'icon' => '📈',
                        'class' => 'text-green-400',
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
        CUSTOMER STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-6">

        @foreach([
            [
                'title' => 'All Customers',
                'value' => '12.928',
                'icon' => '👥',
                'iconClass' => 'bg-violet-500/20 text-violet-300',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Guest',
                'value' => '8.642',
                'icon' => '🛒',
                'iconClass' => 'bg-gray-500/20 text-gray-300',
                'valueClass' => 'text-gray-300',
            ],
            [
                'title' => 'Registered User',
                'value' => '3.038',
                'icon' => '👤',
                'iconClass' => 'bg-cyan-500/20 text-cyan-300',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Member',
                'value' => '1.248',
                'icon' => '⭐',
                'iconClass' => 'bg-yellow-500/20 text-yellow-300',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Suspended',
                'value' => '18',
                'icon' => '⛔',
                'iconClass' => 'bg-red-500/20 text-red-300',
                'valueClass' => 'text-red-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '146',
                'icon' => '💤',
                'iconClass' => 'bg-blue-500/20 text-blue-300',
                'valueClass' => 'text-blue-400',
            ],
        ] as $statistic)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $statistic['iconClass'] }}">
                    {{ $statistic['icon'] }}
                </div>

                <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                    {{ $statistic['title'] }}
                </p>

                <h2 class="mt-2 text-2xl font-black {{ $statistic['valueClass'] }}">
                    {{ $statistic['value'] }}
                </h2>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTERS
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                    Search & Filter
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    Customer Filters
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan pencarian dan filter untuk menemukan pelanggan tertentu.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="filteredCustomers().length"
                    class="font-black text-violet-400">
                </span>

                pelanggan preview.

            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div class="md:col-span-2">

                <label
                    for="customer_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Pelanggan

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="customer_search"
                        name="customer_search"
                        x-model="filters.search"
                        type="text"
                        placeholder="Customer ID, User ID, nama, atau email..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            {{-- Customer Type --}}
            <div>

                <label
                    for="customer_type"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Customer Type

                </label>

                <div class="relative mt-2">

                    <select
                        id="customer_type"
                        name="customer_type"
                        x-model="filters.type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Customer
                        </option>

                        <option value="guest">
                            Guest
                        </option>

                        <option value="user">
                            User
                        </option>

                        <option value="member">
                            Member
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Account Status --}}
            <div>

                <label
                    for="account_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Account Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="account_status"
                        name="account_status"
                        x-model="filters.status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="active">
                            Active
                        </option>

                        <option value="inactive">
                            Inactive
                        </option>

                        <option value="suspended">
                            Suspended
                        </option>

                        <option value="guest">
                            Guest Checkout
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Transaction Activity --}}
            <div>

                <label
                    for="transaction_activity"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Transaction Activity

                </label>

                <div class="relative mt-2">

                    <select
                        id="transaction_activity"
                        name="transaction_activity"
                        x-model="filters.activity"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Aktivitas
                        </option>

                        <option value="has-transactions">
                            Pernah Transaksi
                        </option>

                        <option value="no-transactions">
                            Belum Pernah Transaksi
                        </option>

                        <option value="high-value">
                            High Value Customer
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Email Verification --}}
            <div>

                <label
                    for="email_verification"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Email Verification

                </label>

                <div class="relative mt-2">

                    <select
                        id="email_verification"
                        name="email_verification"
                        x-model="filters.emailVerified"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Email
                        </option>

                        <option value="verified">
                            Verified
                        </option>

                        <option value="unverified">
                            Unverified
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Reset --}}
            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetFilters()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    ↺ Reset Filter

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        CUSTOMER LIST
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Customer Records
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    All Customers
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Klik detail untuk memeriksa profil dan aktivitas pelanggan.
                </p>

            </div>

            <div class="flex flex-col gap-2 min-[420px]:flex-row">

                <button
                    type="button"
                    @click="previousPage()"
                    :disabled="currentPage === 1"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40">

                    ← Previous

                </button>

                <span class="flex items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-xs font-black text-violet-300">

                    Page

                    <span
                        x-text="currentPage"
                        class="mx-1">
                    </span>

                    of

                    <span
                        x-text="totalPages()"
                        class="ml-1">
                    </span>

                </span>

                <button
                    type="button"
                    @click="nextPage()"
                    :disabled="currentPage >= totalPages()"
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40">

                    Next →

                </button>

            </div>

        </div>

        {{-- Desktop Table --}}
        <div class="responsive-scroll mt-6 hidden overflow-x-auto xl:block">

            <table class="w-full min-w-335">

                <thead>

                    <tr class="border-b border-white/10 text-left text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-4 py-4 font-semibold">
                            Customer
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Type
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Status
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Membership
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Transactions
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Total Spent
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Last Transaction
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <template
                        x-for="customer in paginatedCustomers()"
                        :key="customer.id">

                        <tr class="border-b border-white/5 text-sm transition hover:bg-white/5">

                            <td class="px-4 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        :class="customerAvatarClass(customer.type)"
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xs font-black">

                                        <span x-text="customer.avatar"></span>

                                    </div>

                                    <div class="min-w-0">

                                        <p
                                            x-text="customer.name"
                                            class="font-black">
                                        </p>

                                        <p
                                            x-text="customer.email"
                                            class="mt-1 text-xs text-gray-500">
                                        </p>

                                        <button
                                            type="button"
                                            @click="copyText(customer.customerId, 'Customer ID')"
                                            class="mt-2 text-xs font-black text-violet-400 transition hover:text-violet-300">

                                            <span x-text="customer.customerId"></span>

                                            <span class="ml-1">
                                                📋
                                            </span>

                                        </button>

                                    </div>

                                </div>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="customer.typeLabel"
                                    :class="customerTypeClass(customer.type)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="customer.statusLabel"
                                    :class="customerStatusClass(customer.status)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="customer.membershipLevel"
                                    class="font-bold">
                                </p>

                                <p
                                    x-show="customer.type === 'member'"
                                    x-text="`${customer.discountPercentage}% discount`"
                                    class="mt-1 text-xs text-yellow-400">
                                </p>

                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="formatNumber(customer.totalTransactions)"
                                    class="font-black text-cyan-400">
                                </p>

                                <p class="mt-1 text-xs text-gray-500">

                                    <span x-text="customer.successfulTransactions"></span>

                                    success

                                </p>

                            </td>

                            <td
                                x-text="formatCurrency(customer.totalSpent)"
                                class="px-4 py-4 font-black text-green-400">
                            </td>

                            <td
                                x-text="customer.lastTransactionAt"
                                class="px-4 py-4 text-xs leading-relaxed text-gray-400">
                            </td>

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="openDetailModal(customer)"
                                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                    Detail

                                </button>

                            </td>

                        </tr>

                    </template>

                </tbody>

            </table>

        </div>

        {{-- Mobile & Tablet Cards --}}
        <div class="mt-6 space-y-3 xl:hidden">

            <template
                x-for="customer in paginatedCustomers()"
                :key="customer.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex items-start gap-4">

                        <div
                            :class="customerAvatarClass(customer.type)"
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-xs font-black">

                            <span x-text="customer.avatar"></span>

                        </div>

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-start justify-between gap-2">

                                <div class="min-w-0">

                                    <h3
                                        x-text="customer.name"
                                        class="truncate font-black">
                                    </h3>

                                    <p
                                        x-text="customer.email"
                                        class="mt-1 truncate text-xs text-gray-500">
                                    </p>

                                </div>

                                <span
                                    x-text="customer.statusLabel"
                                    :class="customerStatusClass(customer.status)"
                                    class="shrink-0 rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </div>

                            <button
                                type="button"
                                @click="copyText(customer.customerId, 'Customer ID')"
                                class="mt-3 wrap-break-word text-left text-xs font-black text-violet-400 transition hover:text-violet-300">

                                <span x-text="customer.customerId"></span>

                                <span class="ml-1">
                                    📋
                                </span>

                            </button>

                        </div>

                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Customer Type
                            </p>

                            <p
                                x-text="customer.typeLabel"
                                class="mt-1 truncate text-xs font-black text-cyan-300">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Transactions
                            </p>

                            <p
                                x-text="formatNumber(customer.totalTransactions)"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Total Spent
                            </p>

                            <p
                                x-text="formatCurrency(customer.totalSpent)"
                                class="mt-1 truncate text-xs font-black text-green-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Membership
                            </p>

                            <p
                                x-text="customer.membershipLevel"
                                class="mt-1 truncate text-xs font-black text-yellow-300">
                            </p>

                        </article>

                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl bg-white/5 p-3">

                        <div class="min-w-0">

                            <p class="text-[10px] text-gray-500">
                                Last Transaction
                            </p>

                            <p
                                x-text="customer.lastTransactionAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="openDetailModal(customer)"
                            class="shrink-0 rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Detail

                        </button>

                    </div>

                </article>

            </template>

        </div>

        {{-- Empty State --}}
        <div
            x-show="filteredCustomers().length === 0"
            x-cloak
            class="mt-6 rounded-4xl border border-white/10 bg-white/5 p-6 text-center sm:p-10">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                🔍
            </div>

            <h3 class="mt-5 text-xl font-black">
                Pelanggan Tidak Ditemukan
            </h3>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400">
                Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh pelanggan.
            </p>

            <button
                type="button"
                @click="resetFilters()"
                class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

                Reset Filter

            </button>

        </div>

    </article>

    {{-- =========================================================
        CUSTOMER DETAIL MODAL
    ========================================================== --}}
    <div
        id="customerDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-6xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Customer Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Customer Detail
                    </h2>

                    <template x-if="selectedCustomer">

                        <button
                            type="button"
                            @click="copyText(selectedCustomer.customerId, 'Customer ID')"
                            class="mt-3 wrap-break-word text-left text-sm font-black text-violet-300 transition hover:text-violet-200">

                            <span x-text="selectedCustomer.customerId"></span>

                            <span class="ml-1">
                                📋
                            </span>

                        </button>

                    </template>

                </div>

                <button
                    type="button"
                    onclick="closeModal('customerDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedCustomer">

                <div class="max-h-[74vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Profile Summary --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4 sm:p-5">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                            <div class="flex min-w-0 items-start gap-4">

                                <div
                                    :class="customerAvatarClass(selectedCustomer.type)"
                                    class="flex h-16 w-16 shrink-0 items-center justify-center rounded-3xl text-lg font-black">

                                    <span x-text="selectedCustomer.avatar"></span>

                                </div>

                                <div class="min-w-0">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <h3
                                            x-text="selectedCustomer.name"
                                            class="text-lg font-black sm:text-xl">
                                        </h3>

                                        <span
                                            x-text="selectedCustomer.typeLabel"
                                            :class="customerTypeClass(selectedCustomer.type)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-black">
                                        </span>

                                        <span
                                            x-text="selectedCustomer.statusLabel"
                                            :class="customerStatusClass(selectedCustomer.status)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-black">
                                        </span>

                                    </div>

                                    <p
                                        x-text="selectedCustomer.email"
                                        class="mt-2 wrap-break-word text-sm text-gray-300">
                                    </p>

                                    <p
                                        x-text="selectedCustomer.notes"
                                        class="mt-3 text-sm leading-relaxed text-gray-400">
                                    </p>

                                </div>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-slate-950/40 p-4 lg:min-w-60">

                                <p class="text-xs text-gray-500">
                                    Total Customer Spending
                                </p>

                                <h3
                                    x-text="formatCurrency(selectedCustomer.totalSpent)"
                                    class="mt-2 text-xl font-black text-green-400">
                                </h3>

                                <p class="mt-3 text-xs text-gray-500">

                                    Total transactions:

                                    <span
                                        x-text="formatNumber(selectedCustomer.totalTransactions)"
                                        class="font-black text-white">
                                    </span>

                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Summary Cards --}}
                    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Total Transactions
                            </p>

                            <h3
                                x-text="formatNumber(selectedCustomer.totalTransactions)"
                                class="mt-2 text-xl font-black text-violet-300">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Success
                            </p>

                            <h3
                                x-text="formatNumber(selectedCustomer.successfulTransactions)"
                                class="mt-2 text-xl font-black text-green-300">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Failed
                            </p>

                            <h3
                                x-text="formatNumber(selectedCustomer.failedTransactions)"
                                class="mt-2 text-xl font-black text-red-300">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Balance
                            </p>

                            <h3
                                x-text="formatCurrency(selectedCustomer.balance)"
                                class="mt-2 wrap-break-word text-lg font-black text-cyan-300">
                            </h3>

                        </article>

                    </div>

                    {{-- Detail Information --}}
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                        {{-- Profile Information --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                                Profile Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Customer ID', selectedCustomer.customerId],
                                        ['User ID', selectedCustomer.userId],
                                        ['Customer Type', selectedCustomer.typeLabel],
                                        ['Account Status', selectedCustomer.statusLabel],
                                        ['Email', selectedCustomer.email],
                                        ['Email Verification', selectedCustomer.emailVerified ? 'Verified' : 'Unverified'],
                                        ['Registered At', selectedCustomer.registeredAt],
                                        ['Last Login', selectedCustomer.lastLoginAt]
                                    ]"
                                    :key="item[0]">

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                        <p
                                            x-text="item[0]"
                                            class="text-[10px] text-gray-500">
                                        </p>

                                        <p
                                            x-text="item[1]"
                                            class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                        </p>

                                    </div>

                                </template>

                            </div>

                        </article>

                        {{-- Membership Information --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                                Membership Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Membership Level', selectedCustomer.membershipLevel],
                                        ['Member Since', selectedCustomer.membershipSince],
                                        ['Expired At', selectedCustomer.membershipExpiredAt],
                                        ['Discount', `${selectedCustomer.discountPercentage}%`],
                                        ['Balance', formatCurrency(selectedCustomer.balance)]
                                    ]"
                                    :key="item[0]">

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                        <p
                                            x-text="item[0]"
                                            class="text-[10px] text-gray-500">
                                        </p>

                                        <p
                                            x-text="item[1]"
                                            class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                        </p>

                                    </div>

                                </template>

                            </div>

                        </article>

                        {{-- Transaction Summary --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                                Transaction Summary
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Total Transactions', formatNumber(selectedCustomer.totalTransactions)],
                                        ['Successful Transactions', formatNumber(selectedCustomer.successfulTransactions)],
                                        ['Failed Transactions', formatNumber(selectedCustomer.failedTransactions)],
                                        ['Total Spending', formatCurrency(selectedCustomer.totalSpent)],
                                        ['Last Transaction', selectedCustomer.lastTransactionAt]
                                    ]"
                                    :key="item[0]">

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                        <p
                                            x-text="item[0]"
                                            class="text-[10px] text-gray-500">
                                        </p>

                                        <p
                                            x-text="item[1]"
                                            class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                        </p>

                                    </div>

                                </template>

                            </div>

                        </article>

                    </div>

                    {{-- Customer Transactions --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                            Recent Transactions
                        </p>

                        <div
                            x-show="selectedCustomer.transactions.length > 0"
                            class="mt-5 space-y-3">

                            <template
                                x-for="transaction in selectedCustomer.transactions"
                                :key="transaction.invoice">

                                <article class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                                        <div class="min-w-0">

                                            <button
                                                type="button"
                                                @click="copyText(transaction.invoice, 'Invoice ID')"
                                                class="wrap-break-word text-left text-sm font-black text-violet-300 transition hover:text-violet-200">

                                                <span x-text="transaction.invoice"></span>

                                            </button>

                                            <p
                                                x-text="`${transaction.game} — ${transaction.product}`"
                                                class="mt-2 text-sm leading-relaxed text-gray-300">
                                            </p>

                                            <p
                                                x-text="transaction.createdAt"
                                                class="mt-2 text-xs text-gray-500">
                                            </p>

                                        </div>

                                        <div class="flex flex-wrap items-center gap-3">

                                            <span
                                                x-text="formatCurrency(transaction.amount)"
                                                class="text-sm font-black text-green-400">
                                            </span>

                                            <span
                                                x-text="transaction.statusLabel"
                                                :class="transactionStatusClass(transaction.status)"
                                                class="rounded-full border px-3 py-1 text-[10px] font-black">
                                            </span>

                                        </div>

                                    </div>

                                </article>

                            </template>

                        </div>

                        <div
                            x-show="selectedCustomer.transactions.length === 0"
                            class="mt-5 rounded-2xl border border-white/10 bg-slate-950/40 p-5 text-center">

                            <p class="text-sm text-gray-400">
                                Pelanggan ini belum memiliki transaksi.
                            </p>

                        </div>

                    </article>

                    {{-- Account Actions --}}
                    <article
                        x-show="selectedCustomer.type !== 'guest'"
                        class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

                        <h3 class="font-black text-yellow-300">
                            Customer Account Actions
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-300">
                            Gunakan tindakan berikut secara hati-hati. Perubahan status akun harus dicatat pada activity log.
                        </p>

                        <div class="mt-5 grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                            <button
                                type="button"
                                @click="openSuspendModal(selectedCustomer)"
                                :disabled="selectedCustomer.status === 'suspended'"
                                class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ⛔ Suspend Account

                            </button>

                            <button
                                type="button"
                                @click="activateCustomer(selectedCustomer)"
                                :disabled="selectedCustomer.status === 'active'"
                                class="rounded-2xl border border-green-500/20 bg-green-500/10 px-5 py-3.5 text-sm font-bold text-green-300 transition hover:bg-green-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ✅ Activate Account

                            </button>

                            <button
                                type="button"
                                @click="openUpgradeModal(selectedCustomer)"
                                :disabled="selectedCustomer.type === 'member'"
                                class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-5 py-3.5 text-sm font-bold text-yellow-300 transition hover:bg-yellow-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ⭐ Upgrade Member

                            </button>

                            <button
                                type="button"
                                @click="downgradeMembership(selectedCustomer)"
                                :disabled="selectedCustomer.type !== 'member'"
                                class="rounded-2xl border border-blue-500/20 bg-blue-500/10 px-5 py-3.5 text-sm font-bold text-blue-300 transition hover:bg-blue-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ↘️ Downgrade Member

                            </button>

                        </div>

                    </article>

                </div>

            </template>

        </div>

    </div>

    {{-- =========================================================
        SUSPEND ACCOUNT MODAL
    ========================================================== --}}
    <div
        id="suspendCustomerModal"
        class="fixed inset-0 z-110 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-red-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/10 text-2xl">
                    ⛔
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Suspend Customer Account?
                </h2>

                <template x-if="selectedCustomer">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Pelanggan berikut tidak dapat login atau melakukan transaksi setelah akun ditangguhkan:
                        </p>

                        <article class="mt-4 rounded-3xl border border-red-500/20 bg-red-500/10 p-4">

                            <h3
                                x-text="selectedCustomer.name"
                                class="font-black text-red-300">
                            </h3>

                            <p
                                x-text="selectedCustomer.email"
                                class="mt-2 wrap-break-word text-sm text-gray-300">
                            </p>

                        </article>

                        <div class="mt-5">

                            <label
                                for="suspend_reason"
                                class="block text-sm font-semibold text-gray-300">

                                Suspension Reason *

                            </label>

                            <textarea
                                id="suspend_reason"
                                name="suspend_reason"
                                x-model="suspendReason"
                                rows="4"
                                placeholder="Tambahkan alasan penangguhan akun..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">
                            </textarea>

                        </div>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('suspendCustomerModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="confirmSuspendCustomer()"
                    class="rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700">

                    Confirm Suspension

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        UPGRADE MEMBERSHIP MODAL
    ========================================================== --}}
    <div
        id="upgradeMembershipModal"
        class="fixed inset-0 z-110 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-yellow-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/10 text-2xl">
                    ⭐
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Upgrade Membership
                </h2>

                <template x-if="selectedCustomer">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Pilih level membership untuk:
                        </p>

                        <article class="mt-4 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                            <h3
                                x-text="selectedCustomer.name"
                                class="font-black text-yellow-300">
                            </h3>

                            <p
                                x-text="selectedCustomer.email"
                                class="mt-2 wrap-break-word text-sm text-gray-300">
                            </p>

                        </article>

                        <div class="mt-5">

                            <label
                                for="membership_level"
                                class="block text-sm font-semibold text-gray-300">

                                Membership Level *

                            </label>

                            <div class="relative mt-3">

                                <select
                                    id="membership_level"
                                    name="membership_level"
                                    x-model="membershipLevel"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                                    <option value="silver">
                                        Silver Member — 3% Discount
                                    </option>

                                    <option value="gold">
                                        Gold Member — 5% Discount
                                    </option>

                                    <option value="platinum">
                                        Platinum Member — 7% Discount
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div class="mt-5">

                            <label
                                for="membership_duration"
                                class="block text-sm font-semibold text-gray-300">

                                Membership Duration

                            </label>

                            <div class="relative mt-3">

                                <select
                                    id="membership_duration"
                                    name="membership_duration"
                                    x-model.number="membershipDuration"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">

                                    <option value="30">
                                        30 Days
                                    </option>

                                    <option value="90">
                                        90 Days
                                    </option>

                                    <option value="180">
                                        180 Days
                                    </option>

                                    <option value="365">
                                        365 Days
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('upgradeMembershipModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="confirmUpgradeMembership()"
                    class="rounded-2xl bg-yellow-600 px-5 py-3.5 text-sm font-bold transition hover:bg-yellow-700">

                    Upgrade Membership

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function superadminCustomerManager(initialCustomers)
    {
        return {
            customers:
                structuredClone(initialCustomers),

            selectedCustomer:
                null,

            suspendReason:
                '',

            membershipLevel:
                'silver',

            membershipDuration:
                365,

            currentPage:
                1,

            perPage:
                5,

            filters: {
                search:
                    '',
                type:
                    'all',
                status:
                    'all',
                activity:
                    'all',
                emailVerified:
                    'all',
            },

            init()
            {
                this.$watch(
                    'filters',
                    () => {
                        this.resetPagination();
                    },
                    {
                        deep:
                            true,
                    }
                );
            },

            formatNumber(value)
            {
                return new Intl.NumberFormat(
                    'id-ID'
                ).format(
                    Number(value) || 0
                );
            },

            formatCurrency(value)
            {
                return new Intl.NumberFormat(
                    'id-ID',
                    {
                        style:
                            'currency',
                        currency:
                            'IDR',
                        maximumFractionDigits:
                            0,
                    }
                ).format(
                    Number(value) || 0
                );
            },

            filteredCustomers()
            {
                const keyword =
                    this.filters.search
                        .trim()
                        .toLowerCase();

                return this.customers.filter((customer) => {
                    const searchableContent = [
                        customer.customerId,
                        customer.userId,
                        customer.name,
                        customer.email,
                        customer.membershipLevel,
                    ]
                        .join(' ')
                        .toLowerCase();

                    const matchesSearch =
                        keyword === '' ||
                        searchableContent.includes(keyword);

                    const matchesType =
                        this.filters.type === 'all' ||
                        customer.type === this.filters.type;

                    const matchesStatus =
                        this.filters.status === 'all' ||
                        customer.status === this.filters.status;

                    const matchesEmail =
                        this.filters.emailVerified === 'all' ||
                        (
                            this.filters.emailVerified === 'verified' &&
                            customer.emailVerified
                        ) ||
                        (
                            this.filters.emailVerified === 'unverified' &&
                            !customer.emailVerified
                        );

                    const matchesActivity =
                        this.filters.activity === 'all' ||
                        (
                            this.filters.activity === 'has-transactions' &&
                            customer.totalTransactions > 0
                        ) ||
                        (
                            this.filters.activity === 'no-transactions' &&
                            customer.totalTransactions === 0
                        ) ||
                        (
                            this.filters.activity === 'high-value' &&
                            customer.totalSpent >= 1000000
                        );

                    return (
                        matchesSearch &&
                        matchesType &&
                        matchesStatus &&
                        matchesEmail &&
                        matchesActivity
                    );
                });
            },

            paginatedCustomers()
            {
                const customers =
                    this.filteredCustomers();

                const start =
                    (
                        this.currentPage -
                        1
                    ) *
                    this.perPage;

                return customers.slice(
                    start,
                    start + this.perPage
                );
            },

            totalPages()
            {
                return Math.max(
                    Math.ceil(
                        this.filteredCustomers().length /
                        this.perPage
                    ),
                    1
                );
            },

            nextPage()
            {
                if (
                    this.currentPage <
                    this.totalPages()
                )
                {
                    this.currentPage++;
                }
            },

            previousPage()
            {
                if (
                    this.currentPage > 1
                )
                {
                    this.currentPage--;
                }
            },

            resetPagination()
            {
                this.currentPage =
                    1;
            },

            resetFilters()
            {
                this.filters = {
                    search:
                        '',
                    type:
                        'all',
                    status:
                        'all',
                    activity:
                        'all',
                    emailVerified:
                        'all',
                };

                this.resetPagination();

                showToast(
                    'info',
                    'Filter pelanggan berhasil direset.'
                );
            },

            customerAvatarClass(type)
            {
                const classes = {
                    guest:
                        'bg-gray-500/20 text-gray-300',
                    user:
                        'bg-cyan-500/20 text-cyan-300',
                    member:
                        'bg-yellow-500/20 text-yellow-300',
                };

                return classes[type] ?? classes.guest;
            },

            customerTypeClass(type)
            {
                const classes = {
                    guest:
                        'border-gray-500/20 bg-gray-500/10 text-gray-300',
                    user:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    member:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                };

                return classes[type] ?? classes.guest;
            },

            customerStatusClass(status)
            {
                const classes = {
                    active:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    inactive:
                        'border-blue-500/20 bg-blue-500/10 text-blue-300',
                    suspended:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    guest:
                        'border-gray-500/20 bg-gray-500/10 text-gray-300',
                };

                return classes[status] ?? classes.inactive;
            },

            transactionStatusClass(status)
            {
                const classes = {
                    success:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    processing:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                    pending:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    failed:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                    refunded:
                        'border-blue-500/20 bg-blue-500/10 text-blue-300',
                };

                return classes[status] ?? classes.pending;
            },

            openDetailModal(customer)
            {
                this.selectedCustomer =
                    customer;

                openModal(
                    'customerDetailModal'
                );
            },

            openSuspendModal(customer)
            {
                if (
                    !customer ||
                    customer.type === 'guest'
                )
                {
                    showToast(
                        'warning',
                        'Guest checkout tidak memiliki akun untuk ditangguhkan.'
                    );

                    return;
                }

                this.selectedCustomer =
                    customer;

                this.suspendReason =
                    '';

                openModal(
                    'suspendCustomerModal'
                );
            },

            confirmSuspendCustomer()
            {
                if (
                    !this.selectedCustomer
                )
                {
                    return;
                }

                if (
                    this.suspendReason
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Suspension reason wajib diisi.'
                    );

                    return;
                }

                this.selectedCustomer.status =
                    'suspended';

                this.selectedCustomer.statusLabel =
                    'Suspended';

                this.selectedCustomer.notes =
                    this.suspendReason
                        .trim();

                closeModal(
                    'suspendCustomerModal'
                );

                showToast(
                    'success',
                    `${this.selectedCustomer.name} berhasil ditangguhkan sebagai preview UI.`
                );
            },

            activateCustomer(customer)
            {
                if (
                    !customer ||
                    customer.type === 'guest'
                )
                {
                    showToast(
                        'warning',
                        'Guest checkout tidak memiliki akun untuk diaktifkan.'
                    );

                    return;
                }

                customer.status =
                    'active';

                customer.statusLabel =
                    'Active';

                customer.notes =
                    'Akun pelanggan kembali aktif sebagai preview UI.';

                showToast(
                    'success',
                    `${customer.name} berhasil diaktifkan sebagai preview UI.`
                );
            },

            openUpgradeModal(customer)
            {
                if (
                    !customer ||
                    customer.type === 'guest'
                )
                {
                    showToast(
                        'warning',
                        'Guest checkout harus membuat akun terlebih dahulu.'
                    );

                    return;
                }

                if (
                    customer.type === 'member'
                )
                {
                    showToast(
                        'info',
                        'Pelanggan ini sudah menjadi member.'
                    );

                    return;
                }

                this.selectedCustomer =
                    customer;

                this.membershipLevel =
                    'silver';

                this.membershipDuration =
                    365;

                openModal(
                    'upgradeMembershipModal'
                );
            },

            confirmUpgradeMembership()
            {
                if (
                    !this.selectedCustomer
                )
                {
                    return;
                }

                const membershipMap = {
                    silver: {
                        label:
                            'Silver Member',
                        discount:
                            3,
                    },
                    gold: {
                        label:
                            'Gold Member',
                        discount:
                            5,
                    },
                    platinum: {
                        label:
                            'Platinum Member',
                        discount:
                            7,
                    },
                };

                const selectedMembership =
                    membershipMap[
                        this.membershipLevel
                    ];

                this.selectedCustomer.type =
                    'member';

                this.selectedCustomer.typeLabel =
                    'Member';

                this.selectedCustomer.membershipLevel =
                    selectedMembership.label;

                this.selectedCustomer.discountPercentage =
                    selectedMembership.discount;

                this.selectedCustomer.membershipSince =
                    'Hari ini';

                this.selectedCustomer.membershipExpiredAt =
                    `${this.membershipDuration} hari dari sekarang`;

                this.selectedCustomer.notes =
                    `${selectedMembership.label} aktif selama ${this.membershipDuration} hari sebagai preview UI.`;

                closeModal(
                    'upgradeMembershipModal'
                );

                showToast(
                    'success',
                    `${this.selectedCustomer.name} berhasil diupgrade menjadi ${selectedMembership.label}.`
                );
            },

            downgradeMembership(customer)
            {
                if (
                    !customer ||
                    customer.type !== 'member'
                )
                {
                    showToast(
                        'warning',
                        'Pelanggan ini bukan member.'
                    );

                    return;
                }

                customer.type =
                    'user';

                customer.typeLabel =
                    'User';

                customer.membershipLevel =
                    '-';

                customer.membershipSince =
                    '-';

                customer.membershipExpiredAt =
                    '-';

                customer.discountPercentage =
                    0;

                customer.notes =
                    'Membership dinonaktifkan dan akun kembali menjadi user biasa sebagai preview UI.';

                showToast(
                    'success',
                    `${customer.name} berhasil didowngrade menjadi user biasa.`
                );
            },

            refreshCustomers()
            {
                showToast(
                    'success',
                    'Data pelanggan berhasil diperbarui sebagai preview UI.'
                );
            },

            exportCustomers()
            {
                showToast(
                    'success',
                    `${this.filteredCustomers().length} pelanggan akan diexport setelah backend report terhubung.`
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
