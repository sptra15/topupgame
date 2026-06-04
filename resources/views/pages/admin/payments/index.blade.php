@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE PAYMENT METHODS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data berikut masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, data akan diambil dari database dan Midtrans.
    |
    */

    $paymentMethods = [
        [
            'id' => 1,
            'code' => 'QRIS',
            'name' => 'QRIS',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'QR Code',
            'typeKey' => 'qr-code',
            'icon' => '▦',
            'iconClass' => 'bg-green-500/20',
            'description' => 'Pembayaran menggunakan QRIS dari berbagai aplikasi pembayaran.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 0,
            'minimumAmount' => 1000,
            'maximumAmount' => 10000000,
            'status' => 'active',
            'connectionStatus' => 'connected',
            'totalTransactions' => 864,
            'successRate' => 98,
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'id' => 2,
            'code' => 'GOPAY',
            'name' => 'GoPay',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'E-Wallet',
            'typeKey' => 'e-wallet',
            'icon' => '📱',
            'iconClass' => 'bg-cyan-500/20',
            'description' => 'Pembayaran instan menggunakan saldo GoPay.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 1000,
            'minimumAmount' => 10000,
            'maximumAmount' => 2000000,
            'status' => 'active',
            'connectionStatus' => 'connected',
            'totalTransactions' => 522,
            'successRate' => 97,
            'updatedAt' => '28 Mei 2026, 15:18 WIB',
        ],
        [
            'id' => 3,
            'code' => 'DANA',
            'name' => 'DANA',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'E-Wallet',
            'typeKey' => 'e-wallet',
            'icon' => '💳',
            'iconClass' => 'bg-blue-500/20',
            'description' => 'Pembayaran menggunakan saldo aplikasi DANA.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 1000,
            'minimumAmount' => 10000,
            'maximumAmount' => 2000000,
            'status' => 'active',
            'connectionStatus' => 'connected',
            'totalTransactions' => 416,
            'successRate' => 96,
            'updatedAt' => '28 Mei 2026, 15:16 WIB',
        ],
        [
            'id' => 4,
            'code' => 'OVO',
            'name' => 'OVO',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'E-Wallet',
            'typeKey' => 'e-wallet',
            'icon' => '🟣',
            'iconClass' => 'bg-violet-500/20',
            'description' => 'Pembayaran menggunakan saldo aplikasi OVO.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 1000,
            'minimumAmount' => 10000,
            'maximumAmount' => 2000000,
            'status' => 'active',
            'connectionStatus' => 'connected',
            'totalTransactions' => 318,
            'successRate' => 95,
            'updatedAt' => '28 Mei 2026, 15:14 WIB',
        ],
        [
            'id' => 5,
            'code' => 'BCA-VA',
            'name' => 'BCA Virtual Account',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'Virtual Account',
            'typeKey' => 'virtual-account',
            'icon' => '🏦',
            'iconClass' => 'bg-blue-500/20',
            'description' => 'Transfer pembayaran melalui virtual account Bank BCA.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 4000,
            'minimumAmount' => 10000,
            'maximumAmount' => 10000000,
            'status' => 'active',
            'connectionStatus' => 'connected',
            'totalTransactions' => 284,
            'successRate' => 99,
            'updatedAt' => '28 Mei 2026, 15:12 WIB',
        ],
        [
            'id' => 6,
            'code' => 'BRI-VA',
            'name' => 'BRI Virtual Account',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'Virtual Account',
            'typeKey' => 'virtual-account',
            'icon' => '🏧',
            'iconClass' => 'bg-sky-500/20',
            'description' => 'Transfer pembayaran melalui virtual account Bank BRI.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 4000,
            'minimumAmount' => 10000,
            'maximumAmount' => 10000000,
            'status' => 'active',
            'connectionStatus' => 'connected',
            'totalTransactions' => 196,
            'successRate' => 98,
            'updatedAt' => '28 Mei 2026, 15:10 WIB',
        ],
        [
            'id' => 7,
            'code' => 'BNI-VA',
            'name' => 'BNI Virtual Account',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'Virtual Account',
            'typeKey' => 'virtual-account',
            'icon' => '🏦',
            'iconClass' => 'bg-orange-500/20',
            'description' => 'Transfer pembayaran melalui virtual account Bank BNI.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 4000,
            'minimumAmount' => 10000,
            'maximumAmount' => 10000000,
            'status' => 'active',
            'connectionStatus' => 'connected',
            'totalTransactions' => 128,
            'successRate' => 97,
            'updatedAt' => '28 Mei 2026, 15:08 WIB',
        ],
        [
            'id' => 8,
            'code' => 'MANDIRI-BILL',
            'name' => 'Mandiri Bill Payment',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'Virtual Account',
            'typeKey' => 'virtual-account',
            'icon' => '🏦',
            'iconClass' => 'bg-yellow-500/20',
            'description' => 'Pembayaran menggunakan kode billing Bank Mandiri.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 4000,
            'minimumAmount' => 10000,
            'maximumAmount' => 10000000,
            'status' => 'inactive',
            'connectionStatus' => 'maintenance',
            'totalTransactions' => 74,
            'successRate' => 92,
            'updatedAt' => '28 Mei 2026, 14:52 WIB',
        ],
        [
            'id' => 9,
            'code' => 'ALFAMART',
            'name' => 'Alfamart',
            'provider' => 'Midtrans',
            'providerKey' => 'midtrans',
            'type' => 'Retail Outlet',
            'typeKey' => 'retail-outlet',
            'icon' => '🏪',
            'iconClass' => 'bg-red-500/20',
            'description' => 'Pembayaran tunai melalui kasir Alfamart.',
            'feeType' => 'fixed',
            'feeTypeLabel' => 'Nominal Tetap',
            'feeValue' => 5000,
            'minimumAmount' => 10000,
            'maximumAmount' => 5000000,
            'status' => 'inactive',
            'connectionStatus' => 'maintenance',
            'totalTransactions' => 38,
            'successRate' => 91,
            'updatedAt' => '28 Mei 2026, 14:40 WIB',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | SAMPLE PAYMENT TRANSACTIONS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    */

    $paymentTransactions = [
        [
            'id' => 1,
            'invoice' => 'INV-2026-1042',
            'customer' => 'Rizky Pratama',
            'email' => 'rizky@example.com',
            'method' => 'QRIS',
            'methodKey' => 'qris',
            'icon' => '▦',
            'amount' => 41500,
            'status' => 'paid',
            'statusLabel' => 'Paid',
            'reference' => 'MID-QRIS-20260528-1042',
            'createdAt' => '28 Mei 2026, 14:32 WIB',
            'updatedAt' => '28 Mei 2026, 14:33 WIB',
        ],
        [
            'id' => 2,
            'invoice' => 'INV-2026-1041',
            'customer' => 'Guest Checkout',
            'email' => 'guestff@example.com',
            'method' => 'DANA',
            'methodKey' => 'dana',
            'icon' => '💳',
            'amount' => 53000,
            'status' => 'paid',
            'statusLabel' => 'Paid',
            'reference' => 'MID-DANA-20260528-1041',
            'createdAt' => '28 Mei 2026, 15:04 WIB',
            'updatedAt' => '28 Mei 2026, 15:05 WIB',
        ],
        [
            'id' => 3,
            'invoice' => 'INV-2026-1040',
            'customer' => 'Dinda Maharani',
            'email' => 'dinda@example.com',
            'method' => 'BCA Virtual Account',
            'methodKey' => 'bca-va',
            'icon' => '🏦',
            'amount' => 79000,
            'status' => 'pending',
            'statusLabel' => 'Pending',
            'reference' => 'MID-BCA-20260528-1040',
            'createdAt' => '28 Mei 2026, 15:20 WIB',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'id' => 4,
            'invoice' => 'INV-2026-1039',
            'customer' => 'Arya Saputra',
            'email' => 'arya@example.com',
            'method' => 'GoPay',
            'methodKey' => 'gopay',
            'icon' => '📱',
            'amount' => 57000,
            'status' => 'refunded',
            'statusLabel' => 'Refunded',
            'reference' => 'MID-GOPAY-20260528-1039',
            'createdAt' => '28 Mei 2026, 11:10 WIB',
            'updatedAt' => '28 Mei 2026, 11:24 WIB',
        ],
        [
            'id' => 5,
            'invoice' => 'INV-2026-1038',
            'customer' => 'Nabila Azzahra',
            'email' => 'nabila@example.com',
            'method' => 'QRIS',
            'methodKey' => 'qris',
            'icon' => '▦',
            'amount' => 64000,
            'status' => 'paid',
            'statusLabel' => 'Paid',
            'reference' => 'MID-QRIS-20260527-1038',
            'createdAt' => '27 Mei 2026, 18:42 WIB',
            'updatedAt' => '27 Mei 2026, 18:43 WIB',
        ],
        [
            'id' => 6,
            'invoice' => 'INV-2026-1037',
            'customer' => 'Guest Checkout',
            'email' => 'guesthok@example.com',
            'method' => 'OVO',
            'methodKey' => 'ovo',
            'icon' => '🟣',
            'amount' => 25500,
            'status' => 'expired',
            'statusLabel' => 'Expired',
            'reference' => 'MID-OVO-20260527-1037',
            'createdAt' => '27 Mei 2026, 16:12 WIB',
            'updatedAt' => '27 Mei 2026, 17:12 WIB',
        ],
    ];
@endphp

<section
    x-data="{
        paymentMethods: @js($paymentMethods),
        paymentTransactions: @js($paymentTransactions),

        search: '',
        type: 'all',
        status: 'all',
        provider: 'all',

        transactionSearch: '',
        transactionStatus: 'all',

        selectedMethod: null,
        selectedTransaction: null,

        newMethod: {
            code: '',
            name: '',
            provider: 'Manual',
            providerKey: 'manual',
            type: '',
            typeKey: '',
            icon: '💳',
            description: '',
            feeType: 'fixed',
            feeTypeLabel: 'Nominal Tetap',
            feeValue: 0,
            minimumAmount: 10000,
            maximumAmount: 1000000,
            status: 'active'
        },

        editMethod: {
            id: null,
            code: '',
            name: '',
            provider: '',
            providerKey: '',
            type: '',
            typeKey: '',
            icon: '',
            description: '',
            feeType: 'fixed',
            feeTypeLabel: 'Nominal Tetap',
            feeValue: 0,
            minimumAmount: 0,
            maximumAmount: 0,
            status: 'active'
        },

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

        matchesMethod(method) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                method.name.toLowerCase().includes(keyword) ||
                method.code.toLowerCase().includes(keyword) ||
                method.provider.toLowerCase().includes(keyword);

            const matchesType =
                this.type === 'all' ||
                method.typeKey === this.type;

            const matchesStatus =
                this.status === 'all' ||
                method.status === this.status;

            const matchesProvider =
                this.provider === 'all' ||
                method.providerKey === this.provider;

            return (
                matchesSearch &&
                matchesType &&
                matchesStatus &&
                matchesProvider
            );
        },

        visibleMethodCount() {
            return this.paymentMethods.filter((method) => {
                return this.matchesMethod(method);
            }).length;
        },

        matchesTransaction(transaction) {
            const keyword =
                this.transactionSearch.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                transaction.invoice.toLowerCase().includes(keyword) ||
                transaction.customer.toLowerCase().includes(keyword) ||
                transaction.email.toLowerCase().includes(keyword) ||
                transaction.reference.toLowerCase().includes(keyword);

            const matchesStatus =
                this.transactionStatus === 'all' ||
                transaction.status === this.transactionStatus;

            return matchesSearch && matchesStatus;
        },

        visibleTransactionCount() {
            return this.paymentTransactions.filter((transaction) => {
                return this.matchesTransaction(transaction);
            }).length;
        },

        resetMethodFilter() {
            this.search = '';
            this.type = 'all';
            this.status = 'all';
            this.provider = 'all';

            showToast(
                'info',
                'Filter metode pembayaran berhasil direset.'
            );
        },

        resetTransactionFilter() {
            this.transactionSearch = '';
            this.transactionStatus = 'all';

            showToast(
                'info',
                'Filter transaksi pembayaran berhasil direset.'
            );
        },

        statusLabel(status) {
            const labels = {
                active: 'Active',
                inactive: 'Inactive'
            };

            return labels[status] ?? status;
        },

        statusClass(status) {
            const classes = {
                active: 'border-green-500/20 bg-green-500/10 text-green-400',
                inactive: 'border-gray-500/20 bg-gray-500/10 text-gray-400'
            };

            return classes[status] ?? classes.inactive;
        },

        connectionLabel(status) {
            const labels = {
                connected: 'Connected',
                maintenance: 'Maintenance',
                disconnected: 'Disconnected'
            };

            return labels[status] ?? status;
        },

        connectionClass(status) {
            const classes = {
                connected: 'border-cyan-500/20 bg-cyan-500/10 text-cyan-400',
                maintenance: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                disconnected: 'border-red-500/20 bg-red-500/10 text-red-400'
            };

            return classes[status] ?? classes.disconnected;
        },

        paymentTransactionStatusClass(status) {
            const classes = {
                paid: 'border-green-500/20 bg-green-500/10 text-green-400',
                pending: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                refunded: 'border-fuchsia-500/20 bg-fuchsia-500/10 text-fuchsia-400',
                expired: 'border-gray-500/20 bg-gray-500/10 text-gray-400',
                failed: 'border-red-500/20 bg-red-500/10 text-red-400'
            };

            return classes[status] ?? classes.pending;
        },

        setNewType(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.newMethod.typeKey = event.target.value;
            this.newMethod.type = option.dataset.label ?? '';
        },

        setEditType(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.editMethod.typeKey = event.target.value;
            this.editMethod.type = option.dataset.label ?? '';
        },

        setNewFeeType(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.newMethod.feeType = event.target.value;
            this.newMethod.feeTypeLabel = option.dataset.label ?? '';
        },

        setEditFeeType(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.editMethod.feeType = event.target.value;
            this.editMethod.feeTypeLabel = option.dataset.label ?? '';
        },

        feePreview(method, transactionAmount = 100000) {
            if (method.feeType === 'percentage') {
                return (
                    Number(transactionAmount) *
                    (Number(method.feeValue) / 100)
                );
            }

            return Number(method.feeValue) || 0;
        },

        openAddModal() {
            this.newMethod = {
                code: '',
                name: '',
                provider: 'Manual',
                providerKey: 'manual',
                type: '',
                typeKey: '',
                icon: '💳',
                description: '',
                feeType: 'fixed',
                feeTypeLabel: 'Nominal Tetap',
                feeValue: 0,
                minimumAmount: 10000,
                maximumAmount: 1000000,
                status: 'active'
            };

            openModal('addPaymentMethodModal');
        },

        createMethod() {
            if (
                this.newMethod.code.trim() === '' ||
                this.newMethod.name.trim() === '' ||
                this.newMethod.typeKey === ''
            ) {
                showToast(
                    'warning',
                    'Lengkapi kode, nama, dan tipe metode pembayaran.'
                );

                return;
            }

            if (
                Number(this.newMethod.minimumAmount) < 0 ||
                Number(this.newMethod.maximumAmount) <= 0
            ) {
                showToast(
                    'warning',
                    'Minimum dan maksimum pembayaran belum valid.'
                );

                return;
            }

            if (
                Number(this.newMethod.minimumAmount) >
                Number(this.newMethod.maximumAmount)
            ) {
                showToast(
                    'warning',
                    'Minimum pembayaran tidak boleh lebih besar dari maksimum pembayaran.'
                );

                return;
            }

            const code =
                this.newMethod.code.trim().toUpperCase();

            const codeExists =
                this.paymentMethods.some((method) => {
                    return method.code === code;
                });

            if (codeExists) {
                showToast(
                    'warning',
                    'Kode metode pembayaran sudah digunakan.'
                );

                return;
            }

            const createdMethod = {
                id: Date.now(),
                code,
                name: this.newMethod.name.trim(),
                provider: 'Manual',
                providerKey: 'manual',
                type: this.newMethod.type,
                typeKey: this.newMethod.typeKey,
                icon: this.newMethod.icon.trim() || '💳',
                iconClass: 'bg-violet-500/20',
                description:
                    this.newMethod.description.trim() ||
                    'Metode pembayaran manual baru.',
                feeType: this.newMethod.feeType,
                feeTypeLabel: this.newMethod.feeTypeLabel,
                feeValue: Number(this.newMethod.feeValue) || 0,
                minimumAmount:
                    Number(this.newMethod.minimumAmount) || 0,
                maximumAmount:
                    Number(this.newMethod.maximumAmount) || 0,
                status: this.newMethod.status,
                connectionStatus: 'connected',
                totalTransactions: 0,
                successRate: 0,
                updatedAt: 'Baru saja'
            };

            this.paymentMethods.unshift(createdMethod);

            closeModal('addPaymentMethodModal');

            showToast(
                'success',
                `Metode pembayaran ${createdMethod.name} berhasil ditambahkan sebagai preview UI.`
            );
        },

        openDetail(method) {
            this.selectedMethod = method;

            openModal('paymentMethodDetailModal');
        },

        openEdit(method) {
            this.selectedMethod = method;

            this.editMethod = {
                id: method.id,
                code: method.code,
                name: method.name,
                provider: method.provider,
                providerKey: method.providerKey,
                type: method.type,
                typeKey: method.typeKey,
                icon: method.icon,
                description: method.description,
                feeType: method.feeType,
                feeTypeLabel: method.feeTypeLabel,
                feeValue: method.feeValue,
                minimumAmount: method.minimumAmount,
                maximumAmount: method.maximumAmount,
                status: method.status
            };

            openModal('editPaymentMethodModal');
        },

        saveEdit() {
            const method =
                this.paymentMethods.find((item) => {
                    return item.id === this.editMethod.id;
                });

            if (!method) {
                return;
            }

            if (
                this.editMethod.code.trim() === '' ||
                this.editMethod.name.trim() === '' ||
                this.editMethod.typeKey === ''
            ) {
                showToast(
                    'warning',
                    'Kode, nama, dan tipe metode pembayaran wajib diisi.'
                );

                return;
            }

            if (
                Number(this.editMethod.minimumAmount) >
                Number(this.editMethod.maximumAmount)
            ) {
                showToast(
                    'warning',
                    'Minimum pembayaran tidak boleh lebih besar dari maksimum pembayaran.'
                );

                return;
            }

            const normalizedCode =
                this.editMethod.code.trim().toUpperCase();

            const codeExists =
                this.paymentMethods.some((item) => {
                    return (
                        item.code === normalizedCode &&
                        item.id !== this.editMethod.id
                    );
                });

            if (codeExists) {
                showToast(
                    'warning',
                    'Kode pembayaran sudah digunakan oleh metode lain.'
                );

                return;
            }

            Object.assign(method, {
                code: normalizedCode,
                name: this.editMethod.name.trim(),
                type: this.editMethod.type,
                typeKey: this.editMethod.typeKey,
                icon: this.editMethod.icon.trim() || '💳',
                description: this.editMethod.description.trim(),
                feeType: this.editMethod.feeType,
                feeTypeLabel: this.editMethod.feeTypeLabel,
                feeValue: Number(this.editMethod.feeValue) || 0,
                minimumAmount:
                    Number(this.editMethod.minimumAmount) || 0,
                maximumAmount:
                    Number(this.editMethod.maximumAmount) || 0,
                status: this.editMethod.status,
                updatedAt: 'Baru saja'
            });

            closeModal('editPaymentMethodModal');

            showToast(
                'success',
                `Metode pembayaran ${method.name} berhasil diperbarui sebagai preview UI.`
            );
        },

        toggleStatus(method) {
            method.status =
                method.status === 'active'
                    ? 'inactive'
                    : 'active';

            showToast(
                'success',
                `Status ${method.name} diubah menjadi ${this.statusLabel(method.status)}.`
            );
        },

        testConnection(method) {
            method.connectionStatus = 'connected';
            method.updatedAt = 'Baru saja';

            showToast(
                'success',
                `Koneksi ${method.name} berhasil diperiksa sebagai preview UI.`
            );
        },

        testMidtransConnection() {
            this.paymentMethods.forEach((method) => {
                if (method.providerKey === 'midtrans') {
                    method.connectionStatus = 'connected';
                    method.updatedAt = 'Baru saja';
                }
            });

            showToast(
                'success',
                'Koneksi Midtrans berhasil diperiksa sebagai preview UI.'
            );
        },

        openTransactionDetail(transaction) {
            this.selectedTransaction = transaction;

            openModal('paymentTransactionDetailModal');
        },

        copyReference(reference) {
            if (!navigator.clipboard) {
                showToast(
                    'warning',
                    `Salin reference secara manual: ${reference}`
                );

                return;
            }

            navigator.clipboard
                .writeText(reference)
                .then(() => {
                    showToast(
                        'success',
                        `Reference ${reference} berhasil disalin.`
                    );
                })
                .catch(() => {
                    showToast(
                        'warning',
                        `Salin reference secara manual: ${reference}`
                    );
                });
        },

        exportPayments() {
            showToast(
                'success',
                'Export pembayaran akan menghasilkan file setelah backend report terhubung.'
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
                Payment Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Payments
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola metode pembayaran, biaya admin, batas nominal transaksi, dan koneksi payment gateway.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="testMidtransConnection()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🔄 Test Midtrans

            </button>

            <button
                type="button"
                @click="exportPayments()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📥 Export Payments

            </button>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Payment

            </button>

        </div>

    </div>

    {{-- =========================================================
        PAYMENT GATEWAY OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Midtrans Connected
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">
                    Payment Gateway
                    <span class="gradient-text block">
                        Berjalan Normal
                    </span>
                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Seluruh transaksi pembayaran dipantau melalui webhook dan status provider secara otomatis.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-97.5">

                @foreach([
                    [
                        'title' => 'Environment',
                        'value' => 'Sandbox',
                        'icon' => '🧪',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Webhook',
                        'value' => 'Active',
                        'icon' => '🔔',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Methods',
                        'value' => '9 Active',
                        'icon' => '💳',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Failed Callback',
                        'value' => '0 Error',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                ] as $system)

                    <article class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:p-5">

                        <div class="text-xl sm:text-2xl">
                            {{ $system['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $system['title'] }}
                        </p>

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $system['class'] }}">
                            {{ $system['value'] }}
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
                'title' => 'Payment Today',
                'value' => '284',
                'icon' => '💳',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Revenue Today',
                'value' => 'Rp 8,4 Jt',
                'icon' => '💰',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Pending',
                'value' => '18',
                'icon' => '⏳',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Refunded',
                'value' => '6',
                'icon' => '↩️',
                'iconClass' => 'bg-fuchsia-500/20',
                'valueClass' => 'text-fuchsia-400',
            ],
            [
                'title' => 'Success Rate',
                'value' => '97,8%',
                'icon' => '📈',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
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
        PAYMENT METHODS FILTER
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Payment Methods
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari dan kelompokkan metode pembayaran berdasarkan tipe atau status.
                </p>

            </div>

            <p class="text-sm text-gray-400">
                Menampilkan
                <span
                    x-text="visibleMethodCount()"
                    class="font-black text-violet-400">
                </span>
                payment method
            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_170px_170px_auto]">

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Cari Payment
                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        x-model="search"
                        type="text"
                        placeholder="Nama, kode, atau provider..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Type
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Type</option>
                        <option value="qr-code">QR Code</option>
                        <option value="e-wallet">E-Wallet</option>
                        <option value="virtual-account">Virtual Account</option>
                        <option value="retail-outlet">Retail Outlet</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Status
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Provider
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="provider"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Provider</option>
                        <option value="midtrans">Midtrans</option>
                        <option value="manual">Manual</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetMethodFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        PAYMENT METHOD CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="method in paymentMethods"
            :key="method.id">

            <article
                x-show="matchesMethod(method)"
                x-transition.opacity.duration.200ms
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex flex-col gap-5">

                    <div class="flex flex-col gap-4 min-[520px]:flex-row min-[520px]:items-start min-[520px]:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="method.iconClass"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                                <span x-text="method.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2
                                        x-text="method.name"
                                        class="wrap-break-word text-lg font-black">
                                    </h2>

                                    <span
                                        x-text="statusLabel(method.status)"
                                        :class="statusClass(method.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-text="connectionLabel(method.connectionStatus)"
                                        :class="connectionClass(method.connectionStatus)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <p
                                    x-text="method.type"
                                    class="mt-2 text-sm font-bold text-violet-400">
                                </p>

                                <p class="mt-2 text-xs text-gray-500">
                                    Code:
                                    <span
                                        x-text="method.code"
                                        class="font-bold text-gray-300">
                                    </span>
                                </p>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-4">

                            <button
                                type="button"
                                @click="openDetail(method)"
                                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="openEdit(method)"
                                class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                Edit

                            </button>

                            <button
                                type="button"
                                @click="toggleStatus(method)"
                                class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                Toggle

                            </button>

                            <button
                                type="button"
                                @click="testConnection(method)"
                                class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2.5 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                Test

                            </button>

                        </div>

                    </div>

                    <p
                        x-text="method.description"
                        class="text-sm leading-relaxed text-gray-400">
                    </p>

                    <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-4 sm:grid-cols-3">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Admin Fee
                            </p>

                            <p
                                x-text="method.feeType === 'percentage'
                                    ? `${method.feeValue}%`
                                    : formatRupiah(method.feeValue)"
                                class="mt-1 truncate text-xs font-black text-violet-400 sm:text-sm">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Minimum
                            </p>

                            <p
                                x-text="formatRupiah(method.minimumAmount)"
                                class="mt-1 truncate text-xs font-black sm:text-sm">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Maximum
                            </p>

                            <p
                                x-text="formatRupiah(method.maximumAmount)"
                                class="mt-1 truncate text-xs font-black sm:text-sm">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Transactions
                            </p>

                            <p
                                x-text="formatNumber(method.totalTransactions)"
                                class="mt-1 truncate text-xs font-black text-cyan-400 sm:text-sm">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Success Rate
                            </p>

                            <p
                                x-text="`${method.successRate}%`"
                                class="mt-1 truncate text-xs font-black text-green-400 sm:text-sm">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Updated
                            </p>

                            <p
                                x-text="method.updatedAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                    </div>

                </div>

            </article>

        </template>

    </div>

    {{-- =========================================================
        EMPTY PAYMENT METHOD STATE
    ========================================================== --}}
    <div
        x-show="visibleMethodCount() === 0"
        x-cloak
        class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Payment Method Tidak Ditemukan
        </h2>

        <button
            type="button"
            @click="resetMethodFilter()"
            class="mt-6 rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        RECENT PAYMENT TRANSACTIONS
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-xl font-black sm:text-2xl">
                    Recent Payment Transactions
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Pantau transaksi pembayaran terbaru dari seluruh metode pembayaran.
                </p>

            </div>

            <p class="text-sm text-gray-400">
                Menampilkan
                <span
                    x-text="visibleTransactionCount()"
                    class="font-black text-violet-400">
                </span>
                transaksi preview
            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-[minmax(0,1fr)_190px_auto]">

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Cari Transaksi
                </label>

                <input
                    x-model="transactionSearch"
                    type="text"
                    placeholder="Invoice, customer, email, atau reference..."
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Payment Status
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="transactionStatus"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Status</option>
                        <option value="paid">Paid</option>
                        <option value="pending">Pending</option>
                        <option value="refunded">Refunded</option>
                        <option value="expired">Expired</option>
                        <option value="failed">Failed</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetTransactionFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 md:w-auto">

                    Reset

                </button>

            </div>

        </div>

        <div class="mt-5 space-y-3">

            <template
                x-for="transaction in paymentTransactions"
                :key="transaction.id">

                <article
                    x-show="matchesTransaction(transaction)"
                    x-transition.opacity.duration.200ms
                    class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">
                                <span x-text="transaction.icon"></span>
                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="transaction.method"
                                        class="wrap-break-word font-black">
                                    </h3>

                                    <span
                                        x-text="transaction.statusLabel"
                                        :class="paymentTransactionStatusClass(transaction.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                </div>

                                <p
                                    x-text="transaction.invoice"
                                    class="mt-2 wrap-break-word text-xs font-bold text-violet-400">
                                </p>

                                <p
                                    x-text="transaction.customer"
                                    class="mt-2 text-sm text-gray-400">
                                </p>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:min-w-162.5">

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Email
                                </p>

                                <p
                                    x-text="transaction.email"
                                    class="mt-1 truncate text-xs font-black">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Amount
                                </p>

                                <p
                                    x-text="formatRupiah(transaction.amount)"
                                    class="mt-1 truncate text-xs font-black text-green-400">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Reference
                                </p>

                                <p
                                    x-text="transaction.reference"
                                    class="mt-1 truncate text-xs font-black">
                                </p>

                            </article>

                            <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Created
                                </p>

                                <p
                                    x-text="transaction.createdAt"
                                    class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                                </p>

                            </article>

                        </div>

                        <button
                            type="button"
                            @click="openTransactionDetail(transaction)"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                            Detail

                        </button>

                    </div>

                </article>

            </template>

        </div>

        <div
            x-show="visibleTransactionCount() === 0"
            x-cloak
            class="mt-5 rounded-3xl border border-white/10 bg-white/5 p-6 text-center">

            <p class="text-sm text-gray-400">
                Transaksi pembayaran tidak ditemukan.
            </p>

        </div>

    </article>

    {{-- =========================================================
        ADD PAYMENT METHOD MODAL
    ========================================================== --}}
    <div
        id="addPaymentMethodModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Payment Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Payment Method
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addPaymentMethodModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Code *
                        </label>

                        <input
                            x-model="newMethod.code"
                            type="text"
                            placeholder="Contoh: SHOPEEPAY"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Nama Payment *
                        </label>

                        <input
                            x-model="newMethod.name"
                            type="text"
                            placeholder="Contoh: ShopeePay"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Type *
                        </label>

                        <div class="relative mt-3">

                            <select
                                @change="setNewType($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="">Pilih Type</option>
                                <option value="qr-code" data-label="QR Code">QR Code</option>
                                <option value="e-wallet" data-label="E-Wallet">E-Wallet</option>
                                <option value="virtual-account" data-label="Virtual Account">Virtual Account</option>
                                <option value="retail-outlet" data-label="Retail Outlet">Retail Outlet</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            x-model="newMethod.icon"
                            type="text"
                            placeholder="💳"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Fee Type
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="newMethod.feeType"
                                @change="setNewFeeType($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="fixed" data-label="Nominal Tetap">
                                    Nominal Tetap
                                </option>

                                <option value="percentage" data-label="Persentase">
                                    Persentase
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Fee Value
                        </label>

                        <input
                            x-model="newMethod.feeValue"
                            type="number"
                            min="0"
                            placeholder="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Minimum Payment
                        </label>

                        <input
                            x-model="newMethod.minimumAmount"
                            type="number"
                            min="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Maximum Payment
                        </label>

                        <input
                            x-model="newMethod.maximumAmount"
                            type="number"
                            min="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

                <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                    <p class="text-xs font-semibold text-green-300">
                        Fee Preview untuk transaksi Rp 100.000
                    </p>

                    <h3
                        x-text="formatRupiah(feePreview(newMethod))"
                        class="mt-2 text-xl font-black text-green-400">
                    </h3>

                </article>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Description
                    </label>

                    <textarea
                        x-model="newMethod.description"
                        rows="4"
                        placeholder="Tambahkan deskripsi payment method..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addPaymentMethodModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createMethod()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Payment

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DETAIL PAYMENT METHOD MODAL
    ========================================================== --}}
    <div
        id="paymentMethodDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <h2 class="text-xl font-black sm:text-2xl">
                    Detail Payment Method
                </h2>

                <button
                    type="button"
                    onclick="closeModal('paymentMethodDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedMethod">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex items-start gap-4">

                            <div
                                :class="selectedMethod.iconClass"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl">

                                <span x-text="selectedMethod.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <p
                                    x-text="selectedMethod.provider"
                                    class="text-xs font-semibold text-violet-300">
                                </p>

                                <h3
                                    x-text="selectedMethod.name"
                                    class="mt-2 wrap-break-word text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedMethod.description"
                                    class="mt-2 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

                        <template
                            x-for="item in [
                                ['Code', selectedMethod.code],
                                ['Type', selectedMethod.type],
                                ['Provider', selectedMethod.provider],
                                ['Fee Type', selectedMethod.feeTypeLabel],
                                ['Status', statusLabel(selectedMethod.status)],
                                ['Connection', connectionLabel(selectedMethod.connectionStatus)]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h3
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h3>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                        <h3 class="font-black text-green-300">
                            Fee & Limits
                        </h3>

                        <div class="mt-4 space-y-3 text-sm">

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Admin Fee
                                </span>

                                <span
                                    x-text="selectedMethod.feeType === 'percentage'
                                        ? `${selectedMethod.feeValue}%`
                                        : formatRupiah(selectedMethod.feeValue)"
                                    class="font-bold">
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Minimum Payment
                                </span>

                                <span
                                    x-text="formatRupiah(selectedMethod.minimumAmount)"
                                    class="font-bold">
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Maximum Payment
                                </span>

                                <span
                                    x-text="formatRupiah(selectedMethod.maximumAmount)"
                                    class="font-bold">
                                </span>

                            </div>

                        </div>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('paymentMethodDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('paymentMethodDetailModal');
                        openEdit(selectedMethod);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Payment

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT PAYMENT METHOD MODAL
    ========================================================== --}}
    <div
        id="editPaymentMethodModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <h2 class="text-xl font-black sm:text-2xl">
                    Edit Payment Method
                </h2>

                <button
                    type="button"
                    onclick="closeModal('editPaymentMethodModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Code *</label>
                        <input x-model="editMethod.code" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Nama Payment *</label>
                        <input x-model="editMethod.name" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Type *
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editMethod.typeKey"
                                @change="setEditType($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="qr-code" data-label="QR Code">QR Code</option>
                                <option value="e-wallet" data-label="E-Wallet">E-Wallet</option>
                                <option value="virtual-account" data-label="Virtual Account">Virtual Account</option>
                                <option value="retail-outlet" data-label="Retail Outlet">Retail Outlet</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Icon Emoji</label>
                        <input x-model="editMethod.icon" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Fee Type
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editMethod.feeType"
                                @change="setEditFeeType($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="fixed" data-label="Nominal Tetap">Nominal Tetap</option>
                                <option value="percentage" data-label="Persentase">Persentase</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Fee Value</label>
                        <input x-model="editMethod.feeValue" type="number" min="0" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Minimum Payment</label>
                        <input x-model="editMethod.minimumAmount" type="number" min="0" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300">Maximum Payment</label>
                        <input x-model="editMethod.maximumAmount" type="number" min="0" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </div>

                </div>

                <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                    <p class="text-xs font-semibold text-green-300">
                        Fee Preview untuk transaksi Rp 100.000
                    </p>

                    <h3
                        x-text="formatRupiah(feePreview(editMethod))"
                        class="mt-2 text-xl font-black text-green-400">
                    </h3>

                </article>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Description
                    </label>

                    <textarea
                        x-model="editMethod.description"
                        rows="4"
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editPaymentMethodModal')"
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
        PAYMENT TRANSACTION DETAIL MODAL
    ========================================================== --}}
    <div
        id="paymentTransactionDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <h2 class="text-xl font-black sm:text-2xl">
                    Detail Payment Transaction
                </h2>

                <button
                    type="button"
                    onclick="closeModal('paymentTransactionDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedTransaction">

                <div class="space-y-5 p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <p class="text-xs text-violet-300">
                            Invoice ID
                        </p>

                        <h3
                            x-text="selectedTransaction.invoice"
                            class="mt-2 wrap-break-word text-lg font-black">
                        </h3>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

                        <template
                            x-for="item in [
                                ['Customer', selectedTransaction.customer],
                                ['Email', selectedTransaction.email],
                                ['Method', selectedTransaction.method],
                                ['Status', selectedTransaction.statusLabel],
                                ['Amount', formatRupiah(selectedTransaction.amount)],
                                ['Created At', selectedTransaction.createdAt]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h3
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h3>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <p class="text-xs text-cyan-300">
                            Midtrans Reference
                        </p>

                        <h3
                            x-text="selectedTransaction.reference"
                            class="mt-2 wrap-break-word text-sm font-black">
                        </h3>

                        <button
                            type="button"
                            @click="copyReference(selectedTransaction.reference)"
                            class="mt-4 w-full rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            📋 Copy Reference

                        </button>

                    </article>

                </div>

            </template>

            <div class="border-t border-white/10 px-5 py-5 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('paymentTransactionDetailModal')"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

            </div>

        </div>

    </div>

</section>

@endsection
