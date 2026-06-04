@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE CUSTOMERS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data berikut masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, data akan berasal dari database.
    |
    */

    $customers = [
        [
            'id' => 1,
            'customerId' => 'CUS-2026-0001',
            'name' => 'Rizky Pratama',
            'email' => 'rizky@example.com',
            'initial' => 'R',
            'type' => 'member',
            'typeLabel' => 'Member',
            'status' => 'active',

            'cashbackBalance' => 48500,
            'totalTransactions' => 42,
            'successfulTransactions' => 39,
            'totalSpent' => 1845000,

            'registeredAt' => '12 Januari 2026, 10:24 WIB',
            'lastActiveAt' => '28 Mei 2026, 15:14 WIB',

            'notes' => 'Pelanggan aktif dengan frekuensi transaksi tinggi.',

            'transactions' => [
                [
                    'invoice' => 'INV-2026-1042',
                    'game' => 'Mobile Legends',
                    'product' => '172 Diamond',
                    'amount' => 41500,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'date' => '28 Mei 2026, 14:32 WIB',
                ],
                [
                    'invoice' => 'INV-2026-0974',
                    'game' => 'Free Fire',
                    'product' => '355 Diamond',
                    'amount' => 53000,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'date' => '23 Mei 2026, 20:18 WIB',
                ],
                [
                    'invoice' => 'INV-2026-0862',
                    'game' => 'PUBG Mobile',
                    'product' => '325 UC',
                    'amount' => 79000,
                    'status' => 'processing',
                    'statusLabel' => 'Processing',
                    'date' => '17 Mei 2026, 11:40 WIB',
                ],
            ],
        ],
        [
            'id' => 2,
            'customerId' => 'CUS-2026-0002',
            'name' => 'Dinda Maharani',
            'email' => 'dinda@example.com',
            'initial' => 'D',
            'type' => 'member',
            'typeLabel' => 'Member',
            'status' => 'active',

            'cashbackBalance' => 32000,
            'totalTransactions' => 31,
            'successfulTransactions' => 29,
            'totalSpent' => 1295000,

            'registeredAt' => '18 Januari 2026, 13:14 WIB',
            'lastActiveAt' => '28 Mei 2026, 15:20 WIB',

            'notes' => 'Sering membeli produk PUBG Mobile dan Genshin Impact.',

            'transactions' => [
                [
                    'invoice' => 'INV-2026-1040',
                    'game' => 'PUBG Mobile',
                    'product' => '325 UC',
                    'amount' => 79000,
                    'status' => 'pending',
                    'statusLabel' => 'Pending',
                    'date' => '28 Mei 2026, 15:20 WIB',
                ],
                [
                    'invoice' => 'INV-2026-0955',
                    'game' => 'Genshin Impact',
                    'product' => 'Blessing of the Welkin Moon',
                    'amount' => 64000,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'date' => '22 Mei 2026, 18:52 WIB',
                ],
            ],
        ],
        [
            'id' => 3,
            'customerId' => 'CUS-2026-0003',
            'name' => 'Arya Saputra',
            'email' => 'arya@example.com',
            'initial' => 'A',
            'type' => 'user',
            'typeLabel' => 'Registered User',
            'status' => 'active',

            'cashbackBalance' => 7500,
            'totalTransactions' => 12,
            'successfulTransactions' => 10,
            'totalSpent' => 486000,

            'registeredAt' => '4 Februari 2026, 09:42 WIB',
            'lastActiveAt' => '28 Mei 2026, 11:24 WIB',

            'notes' => 'User reguler. Belum melakukan upgrade membership.',

            'transactions' => [
                [
                    'invoice' => 'INV-2026-1039',
                    'game' => 'Valorant',
                    'product' => '475 Valorant Points',
                    'amount' => 57000,
                    'status' => 'failed',
                    'statusLabel' => 'Failed',
                    'date' => '28 Mei 2026, 11:10 WIB',
                ],
                [
                    'invoice' => 'INV-2026-0818',
                    'game' => 'Valorant',
                    'product' => '1000 Valorant Points',
                    'amount' => 112000,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'date' => '14 Mei 2026, 16:16 WIB',
                ],
            ],
        ],
        [
            'id' => 4,
            'customerId' => 'CUS-2026-0004',
            'name' => 'Nabila Azzahra',
            'email' => 'nabila@example.com',
            'initial' => 'N',
            'type' => 'member',
            'typeLabel' => 'Member',
            'status' => 'active',

            'cashbackBalance' => 64500,
            'totalTransactions' => 56,
            'successfulTransactions' => 54,
            'totalSpent' => 2740000,

            'registeredAt' => '22 Desember 2025, 19:08 WIB',
            'lastActiveAt' => '27 Mei 2026, 18:46 WIB',

            'notes' => 'Member loyal dengan saldo cashback tinggi.',

            'transactions' => [
                [
                    'invoice' => 'INV-2026-1038',
                    'game' => 'Genshin Impact',
                    'product' => 'Blessing of the Welkin Moon',
                    'amount' => 64000,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'date' => '27 Mei 2026, 18:42 WIB',
                ],
                [
                    'invoice' => 'INV-2026-1014',
                    'game' => 'Honkai Star Rail',
                    'product' => 'Express Supply Pass',
                    'amount' => 68000,
                    'status' => 'success',
                    'statusLabel' => 'Success',
                    'date' => '26 Mei 2026, 13:18 WIB',
                ],
            ],
        ],
        [
            'id' => 5,
            'customerId' => 'CUS-2026-0005',
            'name' => 'Bagas Ramadhan',
            'email' => 'bagas@example.com',
            'initial' => 'B',
            'type' => 'user',
            'typeLabel' => 'Registered User',
            'status' => 'suspended',

            'cashbackBalance' => 0,
            'totalTransactions' => 8,
            'successfulTransactions' => 4,
            'totalSpent' => 186000,

            'registeredAt' => '8 Februari 2026, 22:14 WIB',
            'lastActiveAt' => '20 Mei 2026, 08:44 WIB',

            'notes' => 'Akun ditangguhkan sementara karena membutuhkan pemeriksaan manual.',

            'transactions' => [
                [
                    'invoice' => 'INV-2026-0788',
                    'game' => 'Mobile Legends',
                    'product' => '86 Diamond',
                    'amount' => 24500,
                    'status' => 'failed',
                    'statusLabel' => 'Failed',
                    'date' => '12 Mei 2026, 22:40 WIB',
                ],
            ],
        ],
        [
            'id' => 6,
            'customerId' => 'GST-2026-0101',
            'name' => 'Guest Checkout',
            'email' => 'guestff@example.com',
            'initial' => 'G',
            'type' => 'guest',
            'typeLabel' => 'Guest Checkout',
            'status' => 'active',

            'cashbackBalance' => 0,
            'totalTransactions' => 1,
            'successfulTransactions' => 1,
            'totalSpent' => 53000,

            'registeredAt' => '-',
            'lastActiveAt' => '28 Mei 2026, 15:06 WIB',

            'notes' => 'Guest checkout tanpa akun terdaftar.',

            'transactions' => [
                [
                    'invoice' => 'INV-2026-1041',
                    'game' => 'Free Fire',
                    'product' => '355 Diamond',
                    'amount' => 53000,
                    'status' => 'processing',
                    'statusLabel' => 'Processing',
                    'date' => '28 Mei 2026, 15:04 WIB',
                ],
            ],
        ],
        [
            'id' => 7,
            'customerId' => 'GST-2026-0102',
            'name' => 'Guest Checkout',
            'email' => 'guesthok@example.com',
            'initial' => 'G',
            'type' => 'guest',
            'typeLabel' => 'Guest Checkout',
            'status' => 'active',

            'cashbackBalance' => 0,
            'totalTransactions' => 1,
            'successfulTransactions' => 0,
            'totalSpent' => 25500,

            'registeredAt' => '-',
            'lastActiveAt' => '27 Mei 2026, 17:12 WIB',

            'notes' => 'Guest checkout dengan pembayaran kedaluwarsa.',

            'transactions' => [
                [
                    'invoice' => 'INV-2026-1037',
                    'game' => 'Honor of Kings',
                    'product' => '80 Tokens',
                    'amount' => 25500,
                    'status' => 'refunded',
                    'statusLabel' => 'Refunded',
                    'date' => '27 Mei 2026, 16:12 WIB',
                ],
            ],
        ],
    ];
@endphp

<section
    x-data="{
        customers: @js($customers),

        search: '',
        type: 'all',
        status: 'all',

        selectedCustomer: null,

        editCustomer: {
            id: null,
            name: '',
            email: '',
            type: '',
            notes: ''
        },

        cashbackAdjustment: 0,
        cashbackNote: '',

        formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(Number(value) || 0);
        },

        formatNumber(value) {
            return new Intl.NumberFormat('id-ID')
                .format(Number(value) || 0);
        },

        matches(customer) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                customer.customerId.toLowerCase().includes(keyword) ||
                customer.name.toLowerCase().includes(keyword) ||
                customer.email.toLowerCase().includes(keyword);

            const matchesType =
                this.type === 'all' ||
                customer.type === this.type;

            const matchesStatus =
                this.status === 'all' ||
                customer.status === this.status;

            return (
                matchesSearch &&
                matchesType &&
                matchesStatus
            );
        },

        visibleCount() {
            return this.customers.filter((customer) => {
                return this.matches(customer);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.type = 'all';
            this.status = 'all';

            showToast(
                'info',
                'Filter customer berhasil direset.'
            );
        },

        typeLabel(type) {
            const labels = {
                guest: 'Guest Checkout',
                user: 'Registered User',
                member: 'Member'
            };

            return labels[type] ?? type;
        },

        typeClass(type) {
            const classes = {
                guest: 'border-gray-500/20 bg-gray-500/10 text-gray-400',
                user: 'border-cyan-500/20 bg-cyan-500/10 text-cyan-400',
                member: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400'
            };

            return classes[type] ?? classes.guest;
        },

        statusLabel(status) {
            const labels = {
                active: 'Active',
                suspended: 'Suspended'
            };

            return labels[status] ?? status;
        },

        statusClass(status) {
            const classes = {
                active: 'border-green-500/20 bg-green-500/10 text-green-400',
                suspended: 'border-red-500/20 bg-red-500/10 text-red-400'
            };

            return classes[status] ?? classes.active;
        },

        transactionStatusClass(status) {
            const classes = {
                pending: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                processing: 'border-blue-500/20 bg-blue-500/10 text-blue-400',
                success: 'border-green-500/20 bg-green-500/10 text-green-400',
                failed: 'border-red-500/20 bg-red-500/10 text-red-400',
                refunded: 'border-fuchsia-500/20 bg-fuchsia-500/10 text-fuchsia-400'
            };

            return classes[status] ?? classes.pending;
        },

        successRate(customer) {
            if (Number(customer.totalTransactions) === 0) {
                return 0;
            }

            return Math.round(
                (
                    Number(customer.successfulTransactions) /
                    Number(customer.totalTransactions)
                ) * 100
            );
        },

        openDetail(customer) {
            this.selectedCustomer = customer;

            openModal('customerDetailModal');
        },

        openEdit(customer) {
            if (customer.type === 'guest') {
                showToast(
                    'warning',
                    'Data guest checkout tidak dapat diedit sebagai akun user.'
                );

                return;
            }

            this.selectedCustomer = customer;

            this.editCustomer = {
                id: customer.id,
                name: customer.name,
                email: customer.email,
                type: customer.type,
                notes: customer.notes
            };

            openModal('editCustomerModal');
        },

        saveEdit() {
            const customer = this.customers.find((item) => {
                return item.id === this.editCustomer.id;
            });

            if (!customer) {
                return;
            }

            if (
                this.editCustomer.name.trim().length < 3 ||
                !this.editCustomer.email.includes('@')
            ) {
                showToast(
                    'warning',
                    'Nama minimal 3 karakter dan email harus valid.'
                );

                return;
            }

            const emailExists = this.customers.some((item) => {
                return (
                    item.email.toLowerCase() ===
                    this.editCustomer.email.trim().toLowerCase() &&
                    item.id !== this.editCustomer.id &&
                    item.type !== 'guest'
                );
            });

            if (emailExists) {
                showToast(
                    'warning',
                    'Email sudah digunakan oleh akun lain.'
                );

                return;
            }

            Object.assign(customer, {
                name: this.editCustomer.name.trim(),
                email: this.editCustomer.email.trim().toLowerCase(),
                initial:
                    this.editCustomer.name
                        .trim()
                        .charAt(0)
                        .toUpperCase(),
                type: this.editCustomer.type,
                typeLabel: this.typeLabel(this.editCustomer.type),
                notes: this.editCustomer.notes.trim()
            });

            closeModal('editCustomerModal');

            showToast(
                'success',
                `Data ${customer.name} berhasil diperbarui sebagai preview UI.`
            );
        },

        toggleMembership(customer) {
            if (customer.type === 'guest') {
                showToast(
                    'warning',
                    'Guest checkout harus membuat akun sebelum menjadi member.'
                );

                return;
            }

            if (customer.type === 'member') {
                customer.type = 'user';
                customer.typeLabel = 'Registered User';

                showToast(
                    'success',
                    `${customer.name} berhasil diubah menjadi Registered User.`
                );

                return;
            }

            customer.type = 'member';
            customer.typeLabel = 'Member';

            showToast(
                'success',
                `${customer.name} berhasil di-upgrade menjadi Member.`
            );
        },

        toggleSuspend(customer) {
            if (customer.type === 'guest') {
                showToast(
                    'warning',
                    'Guest checkout tidak memiliki akun yang dapat ditangguhkan.'
                );

                return;
            }

            customer.status =
                customer.status === 'active'
                    ? 'suspended'
                    : 'active';

            showToast(
                'success',
                `Status akun ${customer.name} diubah menjadi ${this.statusLabel(customer.status)}.`
            );
        },

        openCashbackModal(customer) {
            if (customer.type === 'guest') {
                showToast(
                    'warning',
                    'Guest checkout tidak memiliki saldo cashback.'
                );

                return;
            }

            this.selectedCustomer = customer;
            this.cashbackAdjustment = 0;
            this.cashbackNote = '';

            openModal('cashbackAdjustmentModal');
        },

        saveCashbackAdjustment() {
            if (!this.selectedCustomer) {
                return;
            }

            const adjustment =
                Number(this.cashbackAdjustment) || 0;

            if (adjustment === 0) {
                showToast(
                    'warning',
                    'Masukkan nominal penyesuaian cashback.'
                );

                return;
            }

            const finalBalance =
                Number(this.selectedCustomer.cashbackBalance) +
                adjustment;

            if (finalBalance < 0) {
                showToast(
                    'warning',
                    'Saldo cashback tidak boleh menjadi negatif.'
                );

                return;
            }

            this.selectedCustomer.cashbackBalance =
                finalBalance;

            closeModal('cashbackAdjustmentModal');

            showToast(
                'success',
                `Saldo cashback ${this.selectedCustomer.name} berhasil diperbarui sebagai preview UI.`
            );
        },

        copyCustomerId(customerId) {
            if (!navigator.clipboard) {
                showToast(
                    'warning',
                    `Salin Customer ID secara manual: ${customerId}`
                );

                return;
            }

            navigator.clipboard
                .writeText(customerId)
                .then(() => {
                    showToast(
                        'success',
                        `Customer ID ${customerId} berhasil disalin.`
                    );
                })
                .catch(() => {
                    showToast(
                        'warning',
                        `Salin Customer ID secara manual: ${customerId}`
                    );
                });
        },

        exportCustomers() {
            showToast(
                'success',
                'Export customers akan menghasilkan file setelah backend report terhubung.'
            );
        }
    }"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Customer Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Customers
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola data pelanggan, membership, status akun, cashback, dan histori transaksi.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="exportCustomers()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📥 Export Customers

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Import customer akan dihubungkan setelah backend aktif.')"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Import Customer

            </button>

        </div>

    </div>

    {{-- =========================================================
        CUSTOMER OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Customer Database Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Bangun Loyalitas

                    <span class="gradient-text block">
                        Pelanggan Top Up
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Pantau aktivitas pelanggan, upgrade membership, dan kelola cashback melalui satu dashboard.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-97.5">

                @foreach([
                    [
                        'title' => 'Registered Users',
                        'value' => '3.842',
                        'icon' => '👥',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Members',
                        'value' => '684',
                        'icon' => '⭐',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Guest Checkout',
                        'value' => '1.246',
                        'icon' => '🧾',
                        'class' => 'text-violet-400',
                    ],
                    [
                        'title' => 'Suspended',
                        'value' => '14',
                        'icon' => '⛔',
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
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Customers',
                'value' => '5.088',
                'icon' => '👥',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'New This Month',
                'value' => '428',
                'icon' => '✨',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Active Members',
                'value' => '684',
                'icon' => '⭐',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Cashback Balance',
                'value' => 'Rp 4,8 Jt',
                'icon' => '💰',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Suspended Accounts',
                'value' => '14',
                'icon' => '⛔',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['iconClass'] }}">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                    {{ $stat['title'] }}
                </p>

                <h2 class="mt-2 wrap-break-word text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                    {{ $stat['value'] }}
                </h2>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER PANEL
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Customers
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari pelanggan berdasarkan nama, email, atau customer ID.
                </p>

            </div>

            <p class="text-sm text-gray-400">
                Menampilkan
                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>
                customer preview
            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_190px_auto]">

            <div>

                <label
                    for="customer_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Customer

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="customer_search"
                        name="customer_search"
                        x-model="search"
                        type="text"
                        placeholder="Nama, email, atau customer ID..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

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
                        x-model="type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Customer
                        </option>

                        <option value="guest">
                            Guest Checkout
                        </option>

                        <option value="user">
                            Registered User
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

            <div>

                <label
                    for="customer_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Account Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="customer_status"
                        name="customer_status"
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="active">
                            Active
                        </option>

                        <option value="suspended">
                            Suspended
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        CUSTOMER CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="customer in customers"
            :key="customer.id">

            <article
                x-show="matches(customer)"
                x-transition.opacity.duration.200ms
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex flex-col gap-5">

                    {{-- Identity and Actions --}}
                    <div class="flex flex-col gap-4 min-[560px]:flex-row min-[560px]:items-start min-[560px]:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black">

                                <span x-text="customer.initial"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2
                                        x-text="customer.name"
                                        class="wrap-break-word text-lg font-black">
                                    </h2>

                                    <span
                                        x-text="typeLabel(customer.type)"
                                        :class="typeClass(customer.type)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-text="statusLabel(customer.status)"
                                        :class="statusClass(customer.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <p
                                    x-text="customer.email"
                                    class="mt-2 wrap-break-word text-sm text-gray-400">
                                </p>

                                <button
                                    type="button"
                                    @click="copyCustomerId(customer.customerId)"
                                    class="mt-2 wrap-break-word text-left text-xs font-bold text-violet-400 transition hover:text-violet-300">

                                    <span x-text="customer.customerId"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-4">

                            <button
                                type="button"
                                @click="openDetail(customer)"
                                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="openEdit(customer)"
                                class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                Edit

                            </button>

                            <button
                                type="button"
                                @click="toggleMembership(customer)"
                                class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                Member

                            </button>

                            <button
                                type="button"
                                @click="openCashbackModal(customer)"
                                class="rounded-xl border border-green-500/20 bg-green-500/10 px-3 py-2.5 text-xs font-bold text-green-300 transition hover:bg-green-500/20">

                                Cashback

                            </button>

                            <button
                                type="button"
                                @click="toggleSuspend(customer)"
                                class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                Suspend

                            </button>

                        </div>

                    </div>

                    {{-- Metadata --}}
                    <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-4 sm:grid-cols-3">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Transactions
                            </p>

                            <p
                                x-text="formatNumber(customer.totalTransactions)"
                                class="mt-1 truncate text-xs font-black text-cyan-400 sm:text-sm">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Success Rate
                            </p>

                            <p
                                x-text="`${successRate(customer)}%`"
                                class="mt-1 truncate text-xs font-black text-green-400 sm:text-sm">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Total Spent
                            </p>

                            <p
                                x-text="formatRupiah(customer.totalSpent)"
                                class="mt-1 truncate text-xs font-black text-violet-400 sm:text-sm">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Cashback
                            </p>

                            <p
                                x-text="formatRupiah(customer.cashbackBalance)"
                                class="mt-1 truncate text-xs font-black text-yellow-400 sm:text-sm">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Registered
                            </p>

                            <p
                                x-text="customer.registeredAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Last Active
                            </p>

                            <p
                                x-text="customer.lastActiveAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                    </div>

                </div>

            </article>

        </template>

    </div>

    {{-- =========================================================
        EMPTY STATE
    ========================================================== --}}
    <div
        x-show="visibleCount() === 0"
        x-cloak
        class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Customer Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh pelanggan.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        PAGINATION PREVIEW
    ========================================================== --}}
    <div
        x-show="visibleCount() > 0"
        class="flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

        <p class="text-sm text-gray-400">

            Menampilkan

            <span
                x-text="visibleCount()"
                class="font-black text-white">
            </span>

            customer preview.

        </p>

        <div class="flex flex-wrap items-center gap-2">

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs text-gray-400 transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                ← Previous

            </button>

            <button
                type="button"
                class="rounded-xl bg-violet-600 px-3 py-2.5 text-xs font-bold sm:px-4 sm:py-3 sm:text-sm">

                1

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                2

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                Next →

            </button>

        </div>

    </div>

    {{-- =========================================================
        CUSTOMER DETAIL MODAL
    ========================================================== --}}
    <div
        id="customerDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Customer Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Customer
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('customerDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <template x-if="selectedCustomer">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Identity --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-center min-[440px]:justify-between">

                            <div class="flex min-w-0 items-start gap-4">

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black">

                                    <span x-text="selectedCustomer.initial"></span>

                                </div>

                                <div class="min-w-0">

                                    <h3
                                        x-text="selectedCustomer.name"
                                        class="wrap-break-word text-xl font-black">
                                    </h3>

                                    <p
                                        x-text="selectedCustomer.email"
                                        class="mt-2 wrap-break-word text-sm text-gray-300">
                                    </p>

                                    <div class="mt-3 flex flex-wrap gap-2">

                                        <span
                                            x-text="typeLabel(selectedCustomer.type)"
                                            :class="typeClass(selectedCustomer.type)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                        </span>

                                        <span
                                            x-text="statusLabel(selectedCustomer.status)"
                                            :class="statusClass(selectedCustomer.status)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <button
                                type="button"
                                @click="copyCustomerId(selectedCustomer.customerId)"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                📋 Copy ID

                            </button>

                        </div>

                    </article>

                    {{-- Summary --}}
                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Transactions
                            </p>

                            <h3
                                x-text="formatNumber(selectedCustomer.totalTransactions)"
                                class="mt-2 text-lg font-black text-cyan-400">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Success Rate
                            </p>

                            <h3
                                x-text="`${successRate(selectedCustomer)}%`"
                                class="mt-2 text-lg font-black text-green-400">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Total Spent
                            </p>

                            <h3
                                x-text="formatRupiah(selectedCustomer.totalSpent)"
                                class="mt-2 wrap-break-word text-lg font-black text-violet-400">
                            </h3>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Cashback
                            </p>

                            <h3
                                x-text="formatRupiah(selectedCustomer.cashbackBalance)"
                                class="mt-2 wrap-break-word text-lg font-black text-yellow-400">
                            </h3>

                        </article>

                    </div>

                    {{-- Account Detail --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Account Detail
                        </h3>

                        <div class="mt-4 grid grid-cols-1 gap-4 min-[440px]:grid-cols-2">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Customer ID
                                </p>

                                <p
                                    x-text="selectedCustomer.customerId"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Registered At
                                </p>

                                <p
                                    x-text="selectedCustomer.registeredAt"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Last Active
                                </p>

                                <p
                                    x-text="selectedCustomer.lastActiveAt"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Notes
                                </p>

                                <p
                                    x-text="selectedCustomer.notes"
                                    class="mt-2 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Transaction History --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <div class="flex items-center justify-between gap-4">

                            <div>

                                <h3 class="font-black">
                                    Recent Transactions
                                </h3>

                                <p class="mt-2 text-sm text-gray-400">
                                    Riwayat transaksi terbaru customer.
                                </p>

                            </div>

                            <span
                                x-text="selectedCustomer.transactions.length"
                                class="rounded-full bg-violet-500/20 px-3 py-1 text-xs font-black text-violet-300">
                            </span>

                        </div>

                        <div class="mt-4 space-y-3">

                            <template
                                x-for="transaction in selectedCustomer.transactions"
                                :key="transaction.invoice">

                                <article class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                                    <div class="flex flex-col gap-3 min-[440px]:flex-row min-[440px]:items-center min-[440px]:justify-between">

                                        <div class="min-w-0">

                                            <div class="flex flex-wrap items-center gap-2">

                                                <h4
                                                    x-text="transaction.game"
                                                    class="font-black">
                                                </h4>

                                                <span
                                                    x-text="transaction.statusLabel"
                                                    :class="transactionStatusClass(transaction.status)"
                                                    class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                                </span>

                                            </div>

                                            <p
                                                x-text="transaction.product"
                                                class="mt-2 wrap-break-word text-sm text-gray-400">
                                            </p>

                                            <p
                                                x-text="transaction.invoice"
                                                class="mt-2 text-xs font-bold text-violet-400">
                                            </p>

                                        </div>

                                        <div class="text-left min-[440px]:text-right">

                                            <p
                                                x-text="formatRupiah(transaction.amount)"
                                                class="font-black text-green-400">
                                            </p>

                                            <p
                                                x-text="transaction.date"
                                                class="mt-2 text-xs text-gray-500">
                                            </p>

                                        </div>

                                    </div>

                                </article>

                            </template>

                        </div>

                    </article>

                </div>

            </template>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('customerDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('customerDetailModal');
                        openCashbackModal(selectedCustomer);
                    "
                    class="rounded-2xl border border-green-500/20 bg-green-500/10 px-5 py-3.5 text-sm font-bold text-green-300 transition hover:bg-green-500/20">

                    Cashback

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('customerDetailModal');
                        openEdit(selectedCustomer);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Customer

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT CUSTOMER MODAL
    ========================================================== --}}
    <div
        id="editCustomerModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Customer Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Customer
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editCustomerModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div>

                    <label
                        for="edit_customer_name"
                        class="block text-sm font-semibold text-gray-300">

                        Nama Lengkap *

                    </label>

                    <input
                        id="edit_customer_name"
                        name="edit_customer_name"
                        x-model="editCustomer.name"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label
                        for="edit_customer_email"
                        class="block text-sm font-semibold text-gray-300">

                        Email *

                    </label>

                    <input
                        id="edit_customer_email"
                        name="edit_customer_email"
                        x-model="editCustomer.email"
                        type="email"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label
                        for="edit_customer_type"
                        class="block text-sm font-semibold text-gray-300">

                        Customer Type

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="edit_customer_type"
                            name="edit_customer_type"
                            x-model="editCustomer.type"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="user">
                                Registered User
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

                <div>

                    <label
                        for="edit_customer_notes"
                        class="block text-sm font-semibold text-gray-300">

                        Notes

                    </label>

                    <textarea
                        id="edit_customer_notes"
                        name="edit_customer_notes"
                        x-model="editCustomer.notes"
                        rows="4"
                        placeholder="Tambahkan catatan customer..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <div class="flex items-start gap-3">

                        <div class="shrink-0">
                            ⚠️
                        </div>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Setiap perubahan profil customer akan dicatat ke activity log setelah backend aktif.
                        </p>

                    </div>

                </article>

            </div>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editCustomerModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveEdit()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        CASHBACK ADJUSTMENT MODAL
    ========================================================== --}}
    <div
        id="cashbackAdjustmentModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-yellow-400">
                        Cashback Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Adjust Cashback
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('cashbackAdjustmentModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Body --}}
            <template x-if="selectedCustomer">

                <div class="space-y-5 p-5 sm:p-7">

                    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                        <p class="text-xs text-yellow-300">
                            Current Cashback Balance
                        </p>

                        <h3
                            x-text="formatRupiah(selectedCustomer.cashbackBalance)"
                            class="mt-2 text-2xl font-black text-yellow-400">
                        </h3>

                        <p
                            x-text="selectedCustomer.name"
                            class="mt-2 text-sm text-gray-300">
                        </p>

                    </article>

                    <div>

                        <label
                            for="cashback_adjustment"
                            class="block text-sm font-semibold text-gray-300">

                            Adjustment Amount

                        </label>

                        <input
                            id="cashback_adjustment"
                            name="cashback_adjustment"
                            x-model="cashbackAdjustment"
                            type="number"
                            placeholder="Contoh: 10000 atau -5000"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Gunakan angka positif untuk menambah saldo dan angka negatif untuk mengurangi saldo.
                        </p>

                    </div>

                    <div>

                        <label
                            for="cashback_note"
                            class="block text-sm font-semibold text-gray-300">

                            Notes

                        </label>

                        <textarea
                            id="cashback_note"
                            name="cashback_note"
                            x-model="cashbackNote"
                            rows="3"
                            placeholder="Tambahkan alasan adjustment..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                        </textarea>

                    </div>

                    <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                        <p class="text-xs text-green-300">
                            Final Balance Preview
                        </p>

                        <h3
                            x-text="formatRupiah(
                                Number(selectedCustomer.cashbackBalance) +
                                Number(cashbackAdjustment || 0)
                            )"
                            class="mt-2 text-xl font-black text-green-400">
                        </h3>

                    </article>

                </div>

            </template>

            {{-- Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('cashbackAdjustmentModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveCashbackAdjustment()"
                    class="rounded-2xl bg-yellow-500 px-5 py-3.5 text-sm font-bold text-black transition hover:bg-yellow-600">

                    Save Adjustment

                </button>

            </div>

        </div>

    </div>

</section>

@endsection