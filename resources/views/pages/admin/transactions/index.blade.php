@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE TRANSACTIONS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data dummy sementara untuk menampilkan UI.
    | Pada tahap backend, data akan berasal dari database melalui controller.
    |
    */

    $transactions = [
        [
            'invoice' => 'INV-2026-1042',
            'customer' => 'Rizky Pratama',
            'email' => 'rizky@example.com',
            'customerType' => 'user',
            'customerTypeLabel' => 'Registered User',

            'game' => 'Mobile Legends',
            'gameIcon' => '⚔️',
            'gameIconClass' => 'bg-violet-500/20',
            'product' => '172 Diamond',
            'accountId' => '123456789',
            'serverId' => '1234',

            'payment' => 'QRIS',
            'paymentKey' => 'qris',
            'paymentIcon' => '▦',
            'paymentStatus' => 'Paid',

            'status' => 'success',
            'statusLabel' => 'Success',
            'statusDescription' => 'Produk berhasil dikirim ke akun pelanggan.',

            'subtotal' => 46500,
            'paymentFee' => 0,
            'discount' => 5000,
            'total' => 41500,

            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-ML-20260528-1042',
            'providerMessage' => 'Transaction successful',

            'createdAt' => '28 Mei 2026, 14:32 WIB',
            'updatedAt' => '28 Mei 2026, 14:35 WIB',
        ],
        [
            'invoice' => 'INV-2026-1041',
            'customer' => 'Guest Checkout',
            'email' => 'guestff@example.com',
            'customerType' => 'guest',
            'customerTypeLabel' => 'Guest Checkout',

            'game' => 'Free Fire',
            'gameIcon' => '🔥',
            'gameIconClass' => 'bg-red-500/20',
            'product' => '355 Diamond',
            'accountId' => '987654321',
            'serverId' => '-',

            'payment' => 'DANA',
            'paymentKey' => 'dana',
            'paymentIcon' => '💳',
            'paymentStatus' => 'Paid',

            'status' => 'processing',
            'statusLabel' => 'Processing',
            'statusDescription' => 'Transaksi sedang diteruskan ke provider.',

            'subtotal' => 52000,
            'paymentFee' => 1000,
            'discount' => 0,
            'total' => 53000,

            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-FF-20260528-1041',
            'providerMessage' => 'Transaction pending',

            'createdAt' => '28 Mei 2026, 15:04 WIB',
            'updatedAt' => '28 Mei 2026, 15:06 WIB',
        ],
        [
            'invoice' => 'INV-2026-1040',
            'customer' => 'Dinda Maharani',
            'email' => 'dinda@example.com',
            'customerType' => 'member',
            'customerTypeLabel' => 'Member',

            'game' => 'PUBG Mobile',
            'gameIcon' => '🎯',
            'gameIconClass' => 'bg-yellow-500/20',
            'product' => '325 UC',
            'accountId' => '5123456789',
            'serverId' => '-',

            'payment' => 'BCA Virtual Account',
            'paymentKey' => 'bca-va',
            'paymentIcon' => '🏦',
            'paymentStatus' => 'Unpaid',

            'status' => 'pending',
            'statusLabel' => 'Pending Payment',
            'statusDescription' => 'Pelanggan belum menyelesaikan pembayaran.',

            'subtotal' => 75000,
            'paymentFee' => 4000,
            'discount' => 0,
            'total' => 79000,

            'provider' => '-',
            'providerReference' => '-',
            'providerMessage' => 'Waiting for payment',

            'createdAt' => '28 Mei 2026, 15:20 WIB',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'invoice' => 'INV-2026-1039',
            'customer' => 'Arya Saputra',
            'email' => 'arya@example.com',
            'customerType' => 'user',
            'customerTypeLabel' => 'Registered User',

            'game' => 'Valorant',
            'gameIcon' => '⚡',
            'gameIconClass' => 'bg-cyan-500/20',
            'product' => '475 Valorant Points',
            'accountId' => 'AryaPlayer',
            'serverId' => '1234',

            'payment' => 'GoPay',
            'paymentKey' => 'gopay',
            'paymentIcon' => '📱',
            'paymentStatus' => 'Paid',

            'status' => 'failed',
            'statusLabel' => 'Failed',
            'statusDescription' => 'Provider menolak transaksi. Periksa kembali data akun.',

            'subtotal' => 56000,
            'paymentFee' => 1000,
            'discount' => 0,
            'total' => 57000,

            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-VAL-20260528-1039',
            'providerMessage' => 'Customer number invalid',

            'createdAt' => '28 Mei 2026, 11:10 WIB',
            'updatedAt' => '28 Mei 2026, 11:18 WIB',
        ],
        [
            'invoice' => 'INV-2026-1038',
            'customer' => 'Nabila Azzahra',
            'email' => 'nabila@example.com',
            'customerType' => 'member',
            'customerTypeLabel' => 'Member',

            'game' => 'Genshin Impact',
            'gameIcon' => '✨',
            'gameIconClass' => 'bg-blue-500/20',
            'product' => 'Blessing of the Welkin Moon',
            'accountId' => '811223344',
            'serverId' => 'Asia',

            'payment' => 'QRIS',
            'paymentKey' => 'qris',
            'paymentIcon' => '▦',
            'paymentStatus' => 'Paid',

            'status' => 'success',
            'statusLabel' => 'Success',
            'statusDescription' => 'Produk berhasil dikirim ke akun pelanggan.',

            'subtotal' => 69000,
            'paymentFee' => 0,
            'discount' => 5000,
            'total' => 64000,

            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-GI-20260527-1038',
            'providerMessage' => 'Transaction successful',

            'createdAt' => '27 Mei 2026, 18:42 WIB',
            'updatedAt' => '27 Mei 2026, 18:46 WIB',
        ],
        [
            'invoice' => 'INV-2026-1037',
            'customer' => 'Guest Checkout',
            'email' => 'guesthok@example.com',
            'customerType' => 'guest',
            'customerTypeLabel' => 'Guest Checkout',

            'game' => 'Honor of Kings',
            'gameIcon' => '👑',
            'gameIconClass' => 'bg-amber-500/20',
            'product' => '80 Tokens',
            'accountId' => 'HOK-872341',
            'serverId' => 'Global',

            'payment' => 'OVO',
            'paymentKey' => 'ovo',
            'paymentIcon' => '🟣',
            'paymentStatus' => 'Paid',

            'status' => 'refunded',
            'statusLabel' => 'Refunded',
            'statusDescription' => 'Dana sudah dikembalikan kepada pelanggan.',

            'subtotal' => 24500,
            'paymentFee' => 1000,
            'discount' => 0,
            'total' => 25500,

            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-HOK-20260527-1037',
            'providerMessage' => 'Refund completed',

            'createdAt' => '27 Mei 2026, 16:12 WIB',
            'updatedAt' => '27 Mei 2026, 16:45 WIB',
        ],
    ];
@endphp

<section
    x-data="{
        transactions: @js($transactions),

        search: '',
        status: 'all',
        payment: 'all',
        customerType: 'all',

        selectedTransaction: null,
        selectedStatus: '',
        updateNote: '',

        formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(value ?? 0);
        },

        matches(transaction) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                transaction.invoice.toLowerCase().includes(keyword) ||
                transaction.customer.toLowerCase().includes(keyword) ||
                transaction.email.toLowerCase().includes(keyword) ||
                transaction.game.toLowerCase().includes(keyword) ||
                transaction.product.toLowerCase().includes(keyword);

            const matchesStatus =
                this.status === 'all' ||
                transaction.status === this.status;

            const matchesPayment =
                this.payment === 'all' ||
                transaction.paymentKey === this.payment;

            const matchesCustomerType =
                this.customerType === 'all' ||
                transaction.customerType === this.customerType;

            return (
                matchesSearch &&
                matchesStatus &&
                matchesPayment &&
                matchesCustomerType
            );
        },

        visibleCount() {
            return this.transactions.filter((transaction) => {
                return this.matches(transaction);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.status = 'all';
            this.payment = 'all';
            this.customerType = 'all';

            showToast(
                'info',
                'Filter transaksi berhasil direset.'
            );
        },

        openDetail(transaction) {
            this.selectedTransaction = transaction;

            openModal('transactionDetailModal');
        },

        openStatusUpdate(transaction) {
            this.selectedTransaction = transaction;
            this.selectedStatus = transaction.status;
            this.updateNote = '';

            openModal('transactionStatusModal');
        },

        saveStatusUpdate() {
            if (!this.selectedTransaction) {
                return;
            }

            if (this.selectedStatus === '') {
                showToast(
                    'warning',
                    'Pilih status transaksi terlebih dahulu.'
                );

                return;
            }

            this.selectedTransaction.status = this.selectedStatus;
            this.selectedTransaction.statusLabel =
                this.statusLabel(this.selectedStatus);

            closeModal('transactionStatusModal');

            showToast(
                'success',
                `Status ${this.selectedTransaction.invoice} berhasil diperbarui sebagai preview UI.`
            );
        },

        statusLabel(status) {
            const labels = {
                pending: 'Pending Payment',
                processing: 'Processing',
                success: 'Success',
                failed: 'Failed',
                refunded: 'Refunded'
            };

            return labels[status] ?? status;
        },

        statusClass(status) {
            const classes = {
                pending: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                processing: 'border-blue-500/20 bg-blue-500/10 text-blue-400',
                success: 'border-green-500/20 bg-green-500/10 text-green-400',
                failed: 'border-red-500/20 bg-red-500/10 text-red-400',
                refunded: 'border-fuchsia-500/20 bg-fuchsia-500/10 text-fuchsia-400'
            };

            return classes[status] ?? classes.pending;
        },

        customerTypeClass(type) {
            const classes = {
                guest: 'border-gray-500/20 bg-gray-500/10 text-gray-400',
                user: 'border-cyan-500/20 bg-cyan-500/10 text-cyan-400',
                member: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400'
            };

            return classes[type] ?? classes.guest;
        },

        copyInvoice(invoice) {
            if (!navigator.clipboard) {
                showToast(
                    'warning',
                    `Salin invoice secara manual: ${invoice}`
                );

                return;
            }

            navigator.clipboard
                .writeText(invoice)
                .then(() => {
                    showToast(
                        'success',
                        `Invoice ${invoice} berhasil disalin.`
                    );
                })
                .catch(() => {
                    showToast(
                        'warning',
                        `Salin invoice secara manual: ${invoice}`
                    );
                });
        },

        retryProvider(transaction) {
            if (transaction.status !== 'failed') {
                showToast(
                    'warning',
                    'Retry provider hanya tersedia untuk transaksi gagal.'
                );

                return;
            }

            transaction.status = 'processing';
            transaction.statusLabel = 'Processing';
            transaction.statusDescription =
                'Transaksi sedang dikirim ulang ke provider.';
            transaction.providerMessage =
                'Retry request queued';

            showToast(
                'success',
                `Transaksi ${transaction.invoice} dimasukkan ke antrean retry provider.`
            );
        },

        refundTransaction(transaction) {
            if (
                transaction.status !== 'failed' &&
                transaction.status !== 'processing'
            ) {
                showToast(
                    'warning',
                    'Refund hanya tersedia untuk transaksi gagal atau masih diproses.'
                );

                return;
            }

            transaction.status = 'refunded';
            transaction.statusLabel = 'Refunded';
            transaction.statusDescription =
                'Dana dikembalikan kepada pelanggan sebagai preview UI.';
            transaction.providerMessage =
                'Refund preview completed';

            showToast(
                'success',
                `Refund ${transaction.invoice} berhasil diproses sebagai preview UI.`
            );
        },

        exportTransactions() {
            showToast(
                'success',
                'Export transaksi akan menghasilkan file setelah backend report terhubung.'
            );
        }
    }"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Operational Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Transactions
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau pembayaran, status provider, akun tujuan, dan proses pesanan top up.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                onclick="showToast('info', 'Sinkronisasi transaksi provider akan tersedia setelah backend terhubung.')"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🔄 Sync Provider

            </button>

            <button
                type="button"
                @click="exportTransactions()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                📥 Export Transactions

            </button>

        </div>

    </div>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Orders',
                'value' => '284',
                'icon' => '🧾',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Pending Payment',
                'value' => '18',
                'icon' => '⏳',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Processing',
                'value' => '8',
                'icon' => '⚙️',
                'iconClass' => 'bg-blue-500/20',
                'valueClass' => 'text-blue-400',
            ],
            [
                'title' => 'Success',
                'value' => '251',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Failed',
                'value' => '7',
                'icon' => '❌',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
        ] as $stat)

            <article class="rounded-[22px] border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:rounded-3xl sm:p-5">

                <div class="flex items-start justify-between gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['iconClass'] }}">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[10px] font-bold text-gray-400">
                        Today
                    </span>

                </div>

                <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                    {{ $stat['title'] }}
                </p>

                <h2 class="mt-2 text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                    {{ $stat['value'] }}
                </h2>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER PANEL
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:rounded-4xl sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Transactions
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari dan filter transaksi berdasarkan kebutuhan operasional.
                </p>

            </div>

            <p class="text-sm text-gray-400">
                Menampilkan
                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>
                transaksi preview
            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_210px_190px_auto]">

            {{-- Search --}}
            <div>

                <label
                    for="transaction_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Transaksi

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-sm">
                        🔍
                    </div>

                    <input
                        id="transaction_search"
                        name="transaction_search"
                        x-model="search"
                        type="text"
                        placeholder="Invoice, customer, email, atau game..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            {{-- Status --}}
            <div>

                <label
                    for="transaction_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="transaction_status"
                        name="transaction_status"
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all" class="bg-slate-900 text-white">
                            Semua Status
                        </option>

                        <option value="pending" class="bg-slate-900 text-white">
                            Pending
                        </option>

                        <option value="processing" class="bg-slate-900 text-white">
                            Processing
                        </option>

                        <option value="success" class="bg-slate-900 text-white">
                            Success
                        </option>

                        <option value="failed" class="bg-slate-900 text-white">
                            Failed
                        </option>

                        <option value="refunded" class="bg-slate-900 text-white">
                            Refunded
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Payment --}}
            <div>

                <label
                    for="transaction_payment"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Payment Method

                </label>

                <div class="relative mt-2">

                    <select
                        id="transaction_payment"
                        name="transaction_payment"
                        x-model="payment"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all" class="bg-slate-900 text-white">
                            Semua Payment
                        </option>

                        <option value="qris" class="bg-slate-900 text-white">
                            QRIS
                        </option>

                        <option value="dana" class="bg-slate-900 text-white">
                            DANA
                        </option>

                        <option value="gopay" class="bg-slate-900 text-white">
                            GoPay
                        </option>

                        <option value="ovo" class="bg-slate-900 text-white">
                            OVO
                        </option>

                        <option value="bca-va" class="bg-slate-900 text-white">
                            BCA Virtual Account
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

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
                        x-model="customerType"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all" class="bg-slate-900 text-white">
                            Semua Customer
                        </option>

                        <option value="guest" class="bg-slate-900 text-white">
                            Guest
                        </option>

                        <option value="user" class="bg-slate-900 text-white">
                            Registered User
                        </option>

                        <option value="member" class="bg-slate-900 text-white">
                            Member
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
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        TRANSACTION CARDS
    ========================================================== --}}
    <div class="space-y-4">

        <template
            x-for="transaction in transactions"
            :key="transaction.invoice">

            <article
                x-show="matches(transaction)"
                x-transition.opacity.duration.200ms
                    class="rounded-[22px] border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:rounded-4xl sm:p-5">
                    {{-- Top --}}
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                        {{-- Identity --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="transaction.gameIconClass"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                                <span x-text="transaction.gameIcon"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2
                                        x-text="transaction.game"
                                        class="wrap-break-word text-lg font-black">
                                    </h2>

                                    <span
                                        x-text="statusLabel(transaction.status)"
                                        :class="statusClass(transaction.status)"
                                        class="inline-flex rounded-full border px-3 py-1 text-[10px] font-bold sm:text-xs">
                                    </span>

                                    <span
                                        x-text="transaction.customerTypeLabel"
                                        :class="customerTypeClass(transaction.customerType)"
                                        class="inline-flex rounded-full border px-3 py-1 text-[10px] font-bold sm:text-xs">
                                    </span>

                                </div>

                                <p
                                    x-text="transaction.product"
                                    class="mt-2 wrap-break-word text-sm text-gray-400">
                                </p>

                                <button
                                    type="button"
                                    @click="copyInvoice(transaction.invoice)"
                                    class="mt-2 wrap-break-word text-left text-xs font-bold text-violet-400 transition hover:text-violet-300">

                                    <span x-text="transaction.invoice"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="grid grid-cols-2 gap-2 min-[460px]:grid-cols-4 lg:flex lg:flex-wrap lg:justify-end">

                            <button
                                type="button"
                                @click="openDetail(transaction)"
                                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="openStatusUpdate(transaction)"
                                class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                Update

                            </button>

                            <button
                                type="button"
                                @click="retryProvider(transaction)"
                                class="rounded-xl border border-blue-500/20 bg-blue-500/10 px-3 py-2.5 text-xs font-bold text-blue-300 transition hover:bg-blue-500/20">

                                Retry

                            </button>

                            <button
                                type="button"
                                @click="refundTransaction(transaction)"
                                class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                Refund

                            </button>

                        </div>

                    </div>

                    {{-- Metadata --}}
                    <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-4 sm:grid-cols-3 xl:grid-cols-6">

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Customer
                            </p>

                            <p
                                x-text="transaction.customer"
                                class="mt-1 truncate text-xs font-black sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Payment
                            </p>

                            <p
                                x-text="transaction.payment"
                                class="mt-1 truncate text-xs font-black sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Payment Status
                            </p>

                            <p
                                x-text="transaction.paymentStatus"
                                class="mt-1 truncate text-xs font-black sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Total
                            </p>

                            <p
                                x-text="formatRupiah(transaction.total)"
                                class="mt-1 truncate text-xs font-black text-violet-400 sm:text-sm">
                            </p>

                        </div>

                        <div class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Provider
                            </p>

                            <p
                                x-text="transaction.provider"
                                class="mt-1 truncate text-xs font-black sm:text-sm">
                            </p>

                        </div>

                        <div class="col-span-2 min-w-0 rounded-2xl bg-white/5 p-3 sm:col-span-1">

                            <p class="text-[11px] text-gray-500">
                                Created At
                            </p>

                            <p
                                x-text="transaction.createdAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </div>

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
        class="rounded-[26px] border border-white/10 bg-slate-900 p-6 text-center sm:rounded-[36px] sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Transaksi Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh transaksi.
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
            transaksi preview.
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
        TRANSACTION DETAIL MODAL
    ========================================================== --}}
    <div
        id="transactionDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 shadow-2xl sm:rounded-[36px]">

            {{-- Modal Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                        Transaction Details
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Transaksi
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('transactionDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Modal Body --}}
            <template x-if="selectedTransaction">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Status --}}
                    <article
                        :class="statusClass(selectedTransaction.status)"
                        class="rounded-3xl border p-5">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <p class="text-xs font-semibold opacity-80">
                                    Current Status
                                </p>

                                <h3
                                    x-text="statusLabel(selectedTransaction.status)"
                                    class="mt-2 text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedTransaction.statusDescription"
                                    class="mt-2 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                            <span class="text-2xl">
                                ⚙️
                            </span>

                        </div>

                    </article>

                    {{-- Invoice --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-center min-[440px]:justify-between">

                            <div class="min-w-0">

                                <p class="text-xs text-gray-500">
                                    Invoice ID
                                </p>

                                <h3
                                    x-text="selectedTransaction.invoice"
                                    class="mt-2 wrap-break-word font-black text-violet-400">
                                </h3>

                            </div>

                            <button
                                type="button"
                                @click="copyInvoice(selectedTransaction.invoice)"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                📋 Copy Invoice

                            </button>

                        </div>

                    </article>

                    {{-- Detail Grid --}}
                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Customer
                            </p>

                            <h3
                                x-text="selectedTransaction.customer"
                                class="mt-2 wrap-break-word font-black">
                            </h3>

                            <p
                                x-text="selectedTransaction.email"
                                class="mt-2 wrap-break-word text-sm text-gray-400">
                            </p>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Game & Product
                            </p>

                            <h3
                                x-text="selectedTransaction.game"
                                class="mt-2 wrap-break-word font-black">
                            </h3>

                            <p
                                x-text="selectedTransaction.product"
                                class="mt-2 wrap-break-word text-sm text-gray-400">
                            </p>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Account ID
                            </p>

                            <h3
                                x-text="selectedTransaction.accountId"
                                class="mt-2 wrap-break-word font-black">
                            </h3>

                            <p
                                class="mt-2 text-sm text-gray-400">

                                Server:
                                <span x-text="selectedTransaction.serverId"></span>

                            </p>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <p class="text-xs text-gray-500">
                                Payment
                            </p>

                            <h3
                                x-text="selectedTransaction.payment"
                                class="mt-2 wrap-break-word font-black">
                            </h3>

                            <p
                                x-text="selectedTransaction.paymentStatus"
                                class="mt-2 text-sm text-gray-400">
                            </p>

                        </article>

                    </div>

                    {{-- Price --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Payment Summary
                        </h3>

                        <div class="mt-4 space-y-3 text-sm">

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Subtotal
                                </span>

                                <span
                                    x-text="formatRupiah(selectedTransaction.subtotal)"
                                    class="font-bold">
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Payment Fee
                                </span>

                                <span
                                    x-text="formatRupiah(selectedTransaction.paymentFee)"
                                    class="font-bold">
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4 text-green-400">

                                <span>
                                    Discount
                                </span>

                                <span
                                    x-text="'- ' + formatRupiah(selectedTransaction.discount)"
                                    class="font-bold">
                                </span>

                            </div>

                        </div>

                        <div class="my-4 border-t border-white/10">
                        </div>

                        <div class="flex items-center justify-between gap-4">

                            <span class="font-black">
                                Total
                            </span>

                            <span
                                x-text="formatRupiah(selectedTransaction.total)"
                                class="text-xl font-black text-violet-400">
                            </span>

                        </div>

                    </article>

                    {{-- Provider --}}
                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            Provider Information
                        </h3>

                        <div class="mt-4 space-y-3 text-sm">

                            <div class="flex flex-col gap-1 min-[440px]:flex-row min-[440px]:justify-between">

                                <span class="text-gray-400">
                                    Provider
                                </span>

                                <span
                                    x-text="selectedTransaction.provider"
                                    class="wrap-break-word font-bold">
                                </span>

                            </div>

                            <div class="flex flex-col gap-1 min-[440px]:flex-row min-[440px]:justify-between">

                                <span class="text-gray-400">
                                    Reference
                                </span>

                                <span
                                    x-text="selectedTransaction.providerReference"
                                    class="wrap-break-word font-bold">
                                </span>

                            </div>

                            <div class="flex flex-col gap-1 min-[440px]:flex-row min-[440px]:justify-between">

                                <span class="text-gray-400">
                                    Message
                                </span>

                                <span
                                    x-text="selectedTransaction.providerMessage"
                                    class="wrap-break-word font-bold">
                                </span>

                            </div>

                        </div>

                    </article>

                </div>

            </template>

            {{-- Modal Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('transactionDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('transactionDetailModal');
                        openStatusUpdate(selectedTransaction);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Update Status

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        UPDATE STATUS MODAL
    ========================================================== --}}
    <div
        id="transactionStatusModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 shadow-2xl sm:rounded-[36px]">

            {{-- Modal Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                        Transaction Status
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Update Status
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('transactionStatusModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Modal Body --}}
            <div class="space-y-5 p-5 sm:p-7">

                <template x-if="selectedTransaction">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <p class="text-xs text-violet-300">
                            Invoice ID
                        </p>

                        <h3
                            x-text="selectedTransaction.invoice"
                            class="mt-2 wrap-break-word font-black">
                        </h3>

                    </article>

                </template>

                <div>

                    <label
                        for="update_transaction_status"
                        class="block text-sm font-semibold text-gray-300">

                        Status Baru

                    </label>

                    <div class="relative mt-3">

                        <select
                            id="update_transaction_status"
                            name="update_transaction_status"
                            x-model="selectedStatus"
                            class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                            <option value="pending" class="bg-slate-900 text-white">
                                Pending Payment
                            </option>

                            <option value="processing" class="bg-slate-900 text-white">
                                Processing
                            </option>

                            <option value="success" class="bg-slate-900 text-white">
                                Success
                            </option>

                            <option value="failed" class="bg-slate-900 text-white">
                                Failed
                            </option>

                            <option value="refunded" class="bg-slate-900 text-white">
                                Refunded
                            </option>

                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                            ▼
                        </div>

                    </div>

                </div>

                <div>

                    <label
                        for="update_note"
                        class="block text-sm font-semibold text-gray-300">

                        Catatan Admin

                        <span class="text-xs font-normal text-gray-500">
                            — opsional
                        </span>

                    </label>

                    <textarea
                        id="update_note"
                        name="update_note"
                        x-model="updateNote"
                        rows="4"
                        placeholder="Tambahkan catatan perubahan status..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

                <div class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <div class="flex items-start gap-3">

                        <div class="shrink-0">
                            ⚠️
                        </div>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Perubahan status transaksi akan disimpan ke database dan dicatat ke log aktivitas setelah backend terhubung.
                        </p>

                    </div>

                </div>

            </div>

            {{-- Modal Footer --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('transactionStatusModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveStatusUpdate()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Save Status

                </button>

            </div>

        </div>

    </div>

</section>

@endsection
