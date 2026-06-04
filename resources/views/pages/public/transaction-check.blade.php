@extends('layouts.public')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE TRANSACTIONS
    |--------------------------------------------------------------------------
    |
    | Data ini hanya digunakan untuk preview UI.
    | Pada tahap backend, data akan diambil dari database menggunakan controller.
    |
    */

    $sampleTransactions = [
        'INV-2026-0001' => [
            'invoice' => 'INV-2026-0001',
            'status' => 'success',
            'statusLabel' => 'Berhasil',
            'statusDescription' => 'Top up berhasil dikirim ke akun game.',
            'statusIcon' => '✅',
            'statusClass' => 'border-green-500/20 bg-green-500/10 text-green-400',

            'game' => 'Mobile Legends',
            'gameIcon' => '⚔️',
            'gameCategory' => 'MOBA',
            'product' => '172 Diamond',
            'productDescription' => '156 + 16 Bonus Diamond',

            'userId' => '123456789',
            'serverId' => '1234',

            'paymentMethod' => 'QRIS',
            'paymentIcon' => '▦',
            'paymentStatus' => 'Paid',
            'paymentStatusClass' => 'text-green-400',

            'subtotal' => 46500,
            'paymentFee' => 0,
            'discount' => 5000,
            'total' => 41500,

            'email' => 'customer@example.com',

            'createdAt' => '28 Mei 2026, 14:32 WIB',
            'updatedAt' => '28 Mei 2026, 14:35 WIB',

            'timeline' => [
                [
                    'title' => 'Pesanan Dibuat',
                    'description' => 'Invoice transaksi berhasil dibuat.',
                    'time' => '14:32 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Pembayaran Diterima',
                    'description' => 'Pembayaran QRIS berhasil diverifikasi.',
                    'time' => '14:33 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Top Up Diproses',
                    'description' => 'Pesanan diteruskan ke provider.',
                    'time' => '14:34 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Top Up Berhasil',
                    'description' => 'Diamond berhasil dikirim ke akun game.',
                    'time' => '14:35 WIB',
                    'completed' => true,
                ],
            ],
        ],

        'INV-2026-0002' => [
            'invoice' => 'INV-2026-0002',
            'status' => 'processing',
            'statusLabel' => 'Sedang Diproses',
            'statusDescription' => 'Pembayaran sudah diterima dan top up sedang diproses.',
            'statusIcon' => '⚙️',
            'statusClass' => 'border-blue-500/20 bg-blue-500/10 text-blue-400',

            'game' => 'Free Fire',
            'gameIcon' => '🔥',
            'gameCategory' => 'Battle Royale',
            'product' => '355 Diamond',
            'productDescription' => 'Diamond Free Fire',

            'userId' => '987654321',
            'serverId' => '-',

            'paymentMethod' => 'DANA',
            'paymentIcon' => '💳',
            'paymentStatus' => 'Paid',
            'paymentStatusClass' => 'text-green-400',

            'subtotal' => 52000,
            'paymentFee' => 1000,
            'discount' => 0,
            'total' => 53000,

            'email' => 'player@example.com',

            'createdAt' => '28 Mei 2026, 15:04 WIB',
            'updatedAt' => '28 Mei 2026, 15:06 WIB',

            'timeline' => [
                [
                    'title' => 'Pesanan Dibuat',
                    'description' => 'Invoice transaksi berhasil dibuat.',
                    'time' => '15:04 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Pembayaran Diterima',
                    'description' => 'Pembayaran DANA berhasil diverifikasi.',
                    'time' => '15:05 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Top Up Diproses',
                    'description' => 'Pesanan sedang diteruskan ke provider.',
                    'time' => '15:06 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Menunggu Penyelesaian',
                    'description' => 'Mohon tunggu beberapa saat.',
                    'time' => 'Diproses',
                    'completed' => false,
                ],
            ],
        ],

        'INV-2026-0003' => [
            'invoice' => 'INV-2026-0003',
            'status' => 'pending',
            'statusLabel' => 'Menunggu Pembayaran',
            'statusDescription' => 'Selesaikan pembayaran agar pesanan dapat diproses.',
            'statusIcon' => '⏳',
            'statusClass' => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',

            'game' => 'PUBG Mobile',
            'gameIcon' => '🎯',
            'gameCategory' => 'Battle Royale',
            'product' => '325 UC',
            'productDescription' => 'PUBG Mobile UC',

            'userId' => '5123456789',
            'serverId' => '-',

            'paymentMethod' => 'BCA Virtual Account',
            'paymentIcon' => '🏦',
            'paymentStatus' => 'Unpaid',
            'paymentStatusClass' => 'text-yellow-400',

            'subtotal' => 75000,
            'paymentFee' => 4000,
            'discount' => 0,
            'total' => 79000,

            'email' => 'pubgplayer@example.com',

            'createdAt' => '28 Mei 2026, 15:20 WIB',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',

            'timeline' => [
                [
                    'title' => 'Pesanan Dibuat',
                    'description' => 'Invoice transaksi berhasil dibuat.',
                    'time' => '15:20 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Menunggu Pembayaran',
                    'description' => 'Selesaikan pembayaran melalui virtual account.',
                    'time' => 'Pending',
                    'completed' => false,
                ],
                [
                    'title' => 'Top Up Diproses',
                    'description' => 'Pesanan diproses setelah pembayaran diterima.',
                    'time' => '-',
                    'completed' => false,
                ],
                [
                    'title' => 'Top Up Selesai',
                    'description' => 'Status akan diperbarui secara otomatis.',
                    'time' => '-',
                    'completed' => false,
                ],
            ],
        ],

        'INV-2026-0004' => [
            'invoice' => 'INV-2026-0004',
            'status' => 'failed',
            'statusLabel' => 'Transaksi Gagal',
            'statusDescription' => 'Pesanan gagal diproses. Silakan hubungi customer support.',
            'statusIcon' => '❌',
            'statusClass' => 'border-red-500/20 bg-red-500/10 text-red-400',

            'game' => 'Valorant',
            'gameIcon' => '⚡',
            'gameCategory' => 'FPS',
            'product' => '475 Valorant Points',
            'productDescription' => 'Valorant Points',

            'userId' => 'PlayerName',
            'serverId' => '1234',

            'paymentMethod' => 'GoPay',
            'paymentIcon' => '📱',
            'paymentStatus' => 'Refund Process',
            'paymentStatusClass' => 'text-red-400',

            'subtotal' => 56000,
            'paymentFee' => 1000,
            'discount' => 0,
            'total' => 57000,

            'email' => 'valorant@example.com',

            'createdAt' => '28 Mei 2026, 11:10 WIB',
            'updatedAt' => '28 Mei 2026, 11:18 WIB',

            'timeline' => [
                [
                    'title' => 'Pesanan Dibuat',
                    'description' => 'Invoice transaksi berhasil dibuat.',
                    'time' => '11:10 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Pembayaran Diterima',
                    'description' => 'Pembayaran GoPay berhasil diverifikasi.',
                    'time' => '11:11 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Top Up Diproses',
                    'description' => 'Provider menolak transaksi.',
                    'time' => '11:16 WIB',
                    'completed' => true,
                ],
                [
                    'title' => 'Transaksi Gagal',
                    'description' => 'Pengembalian dana sedang diproses.',
                    'time' => '11:18 WIB',
                    'completed' => false,
                ],
            ],
        ],
    ];
@endphp

<div
    x-data="{
        transactions: @js($sampleTransactions),

        invoice: '',
        state: 'empty',
        transaction: null,

        searchTransaction() {
            const normalizedInvoice = this.invoice
                .trim()
                .toUpperCase();

            if (normalizedInvoice === '') {
                showToast(
                    'warning',
                    'Masukkan invoice ID terlebih dahulu.'
                );

                return;
            }

            if (!this.transactions[normalizedInvoice]) {
                this.transaction = null;
                this.state = 'invalid';

                showToast(
                    'error',
                    'Invoice tidak ditemukan. Periksa kembali invoice ID.'
                );

                return;
            }

            this.transaction = this.transactions[normalizedInvoice];
            this.state = 'found';

            showToast(
                'success',
                'Data transaksi berhasil ditemukan.'
            );

            this.$nextTick(() => {
                document
                    .getElementById('transactionResult')
                    ?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
            });
        },

        useSampleInvoice(invoice) {
            this.invoice = invoice;

            this.searchTransaction();
        },

        resetSearch() {
            this.invoice = '';
            this.state = 'empty';
            this.transaction = null;

            showToast(
                'info',
                'Pencarian transaksi berhasil direset.'
            );

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        },

        formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(value ?? 0);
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

        paymentInstruction() {
            if (!this.transaction) {
                return '';
            }

            if (this.transaction.status !== 'pending') {
                return '';
            }

            return 'Selesaikan pembayaran sebelum batas waktu invoice berakhir.';
        }
    }"
    class="min-w-0">

    {{-- =========================================================
        HERO SECTION
    ========================================================== --}}
    <section class="relative overflow-hidden">

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.28),transparent_38%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.16),transparent_34%)]">
        </div>

        <div class="absolute -left-20 top-20 h-64 w-64 rounded-full bg-violet-600/20 blur-3xl sm:h-80 sm:w-80">
        </div>

        <div class="absolute -right-20 bottom-0 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl sm:h-80 sm:w-80">
        </div>

        <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-2 lg:items-center lg:gap-12 lg:px-8 lg:py-20">

            {{-- Left --}}
            <div class="min-w-0">

                <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-300 sm:px-4 sm:text-sm">

                    <span class="shrink-0">
                        🔍
                    </span>

                    <span class="truncate sm:whitespace-normal">
                        Transaction Status Checker
                    </span>

                </span>

                <h1 class="mt-5 text-4xl font-black leading-[1.1] sm:text-5xl lg:text-6xl">

                    Cek Status

                    <span class="gradient-text block sm:inline">
                        Transaksi Top Up
                    </span>

                </h1>

                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">

                    Masukkan invoice ID untuk melihat informasi pesanan, pembayaran,
                    dan perkembangan proses top up tanpa perlu login.

                </p>

                <div class="mt-7 grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">

                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:min-w-32">

                        <p class="text-2xl font-black text-violet-400">
                            24/7
                        </p>

                        <p class="mt-1 text-xs text-gray-400 sm:text-sm">
                            Cek Status
                        </p>

                    </article>

                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:min-w-32">

                        <p class="text-2xl font-black text-cyan-400">
                            Real-time
                        </p>

                        <p class="mt-1 text-xs text-gray-400 sm:text-sm">
                            Update Pesanan
                        </p>

                    </article>

                </div>

            </div>

            {{-- Search Card --}}
            <article class="rounded-[26px] border border-white/10 bg-slate-900/90 p-5 shadow-2xl backdrop-blur-xl sm:rounded-[38px] sm:p-7">

                <div class="flex items-start justify-between gap-4">

                    <div class="min-w-0">

                        <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                            Search Transaction
                        </p>

                        <h2 class="mt-2 text-xl font-black leading-tight sm:text-2xl">
                            Masukkan Invoice ID
                        </h2>

                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                        🧾
                    </div>

                </div>

                <form
                    class="mt-5 sm:mt-6"
                    @submit.prevent="searchTransaction()">

                    <label
                        for="invoice_id"
                        class="block text-xs font-semibold text-gray-300 sm:text-sm">

                        Invoice ID

                    </label>

                    <div class="relative mt-3">

                        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base sm:text-lg">
                            🔍
                        </div>

                        <input
                            id="invoice_id"
                            name="invoice_id"
                            x-model="invoice"
                            type="text"
                            placeholder="Contoh: INV-2026-0001"
                            autocomplete="off"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm uppercase text-white placeholder:normal-case placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:py-4 sm:pl-12 sm:text-base">

                    </div>

                    <button
                        type="submit"
                        class="mt-4 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:py-4 sm:text-base">

                        🔍 Cek Status Transaksi

                    </button>

                </form>

                <div class="mt-5 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                    <div class="flex items-start gap-3">

                        <div class="shrink-0 text-lg">
                            ℹ️
                        </div>

                        <p class="text-xs leading-relaxed text-gray-300 sm:text-sm">

                            Invoice ID tersedia pada halaman pembayaran dan email invoice setelah checkout berhasil dibuat.

                        </p>

                    </div>

                </div>

            </article>

        </div>

    </section>

    {{-- =========================================================
        SAMPLE INVOICE
    ========================================================== --}}
    <section class="border-y border-white/10 bg-slate-900/50 py-8 sm:py-10">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>

                    <h2 class="text-lg font-black sm:text-xl">
                        Invoice untuk Preview UI
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Klik salah satu invoice berikut untuk mencoba berbagai status transaksi.
                    </p>

                </div>

                <div class="responsive-scroll -mx-4 px-4 sm:mx-0 sm:px-0">

                    <div class="flex min-w-max items-center gap-2.5 pb-2 sm:pb-0">

                        @foreach([
                            [
                                'invoice' => 'INV-2026-0001',
                                'label' => 'Success',
                                'class' => 'border-green-500/20 bg-green-500/10 text-green-400',
                            ],
                            [
                                'invoice' => 'INV-2026-0002',
                                'label' => 'Processing',
                                'class' => 'border-blue-500/20 bg-blue-500/10 text-blue-400',
                            ],
                            [
                                'invoice' => 'INV-2026-0003',
                                'label' => 'Pending',
                                'class' => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-400',
                            ],
                            [
                                'invoice' => 'INV-2026-0004',
                                'label' => 'Failed',
                                'class' => 'border-red-500/20 bg-red-500/10 text-red-400',
                            ],
                        ] as $sample)

                            <button
                                type="button"
                                @click="useSampleInvoice('{{ $sample['invoice'] }}')"
                                class="rounded-2xl border px-4 py-3 text-xs font-bold transition hover:bg-white/10 sm:text-sm {{ $sample['class'] }}">

                                {{ $sample['label'] }}:
                                {{ $sample['invoice'] }}

                            </button>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        TRANSACTION RESULT SECTION
    ========================================================== --}}
    <section
        id="transactionResult"
        class="scroll-mt-24 py-12 sm:py-16 lg:py-20">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- =====================================================
                EMPTY STATE
            ====================================================== --}}
            <div
                x-show="state === 'empty'"
                x-cloak
                class="rounded-[26px] border border-white/10 bg-slate-900 p-6 text-center sm:rounded-[38px] sm:p-10 lg:p-14">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl sm:h-20 sm:w-20 sm:text-4xl">
                    🧾
                </div>

                <h2 class="mt-5 text-2xl font-black sm:mt-6 sm:text-3xl">
                    Belum Ada Transaksi Dicari
                </h2>

                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">

                    Masukkan invoice ID pada form pencarian untuk melihat detail dan status transaksi top up.

                </p>

            </div>

            {{-- =====================================================
                INVALID INVOICE STATE
            ====================================================== --}}
            <div
                x-show="state === 'invalid'"
                x-cloak
                class="rounded-[26px] border border-red-500/20 bg-red-500/10 p-6 text-center sm:rounded-[38px] sm:p-10 lg:p-14">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-red-500/20 text-3xl sm:h-20 sm:w-20 sm:text-4xl">
                    ❌
                </div>

                <h2 class="mt-5 text-2xl font-black text-red-400 sm:mt-6 sm:text-3xl">
                    Invoice Tidak Ditemukan
                </h2>

                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">

                    Periksa kembali invoice ID. Pastikan tidak ada karakter yang salah atau spasi tambahan.

                </p>

                <button
                    type="button"
                    @click="resetSearch()"
                    class="mt-6 w-full rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700 sm:w-auto sm:px-6 sm:py-4 sm:text-base">

                    Coba Lagi

                </button>

            </div>

            {{-- =====================================================
                FOUND TRANSACTION
            ====================================================== --}}
            <template x-if="state === 'found' && transaction">

                <div class="space-y-6">

                    {{-- Transaction Status Hero --}}
                    <article
                        class="relative overflow-hidden rounded-[26px] border p-5 sm:rounded-[38px] sm:p-7 lg:p-8"
                        :class="transaction.statusClass">

                        <div class="absolute -right-12 -top-12 h-40 w-40 rounded-full bg-white/5 blur-3xl">
                        </div>

                        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                            <div class="flex min-w-0 items-start gap-4">

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl sm:h-16 sm:w-16 sm:text-3xl">

                                    <span x-text="transaction.statusIcon"></span>

                                </div>

                                <div class="min-w-0">

                                    <p class="text-xs font-semibold opacity-80 sm:text-sm">
                                        Transaction Status
                                    </p>

                                    <h2
                                        x-text="transaction.statusLabel"
                                        class="mt-2 wrap-break-word text-2xl font-black sm:text-3xl">
                                    </h2>

                                    <p
                                        x-text="transaction.statusDescription"
                                        class="mt-2 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                                    </p>

                                </div>

                            </div>

                            <div class="flex flex-col gap-3 min-[420px]:flex-row">

                                <button
                                    type="button"
                                    @click="copyInvoice(transaction.invoice)"
                                    class="rounded-2xl border border-white/10 bg-white/10 px-5 py-3.5 text-sm font-bold transition hover:bg-white/20">

                                    📋 Copy Invoice

                                </button>

                                <button
                                    type="button"
                                    @click="resetSearch()"
                                    class="rounded-2xl border border-white/10 bg-white/10 px-5 py-3.5 text-sm font-bold transition hover:bg-white/20">

                                    🔄 Cari Transaksi Lain

                                </button>

                            </div>

                        </div>

                    </article>

                    {{-- Main Grid --}}
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-8 xl:grid-cols-[minmax(0,1fr)_390px]">

                        {{-- =================================================
                            LEFT COLUMN
                        ================================================== --}}
                        <div class="min-w-0 space-y-6">

                            {{-- Transaction Overview --}}
                            <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                                <div class="border-b border-white/10 p-5 sm:p-6">

                                    <div class="flex items-start gap-4">

                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">
                                            🧾
                                        </div>

                                        <div class="min-w-0">

                                            <h2 class="text-lg font-black sm:text-xl">
                                                Detail Transaksi
                                            </h2>

                                            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                                Informasi invoice dan waktu pembaruan transaksi.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                                <div class="grid grid-cols-1 gap-3 p-5 min-[440px]:grid-cols-2 sm:p-6">

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            Invoice ID
                                        </p>

                                        <h3
                                            x-text="transaction.invoice"
                                            class="mt-2 wrap-break-word text-sm font-black text-violet-400">
                                        </h3>

                                    </article>

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            Status Pesanan
                                        </p>

                                        <h3
                                            x-text="transaction.statusLabel"
                                            class="mt-2 text-sm font-black">
                                        </h3>

                                    </article>

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            Dibuat Pada
                                        </p>

                                        <h3
                                            x-text="transaction.createdAt"
                                            class="mt-2 text-sm font-black leading-relaxed">
                                        </h3>

                                    </article>

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            Terakhir Diperbarui
                                        </p>

                                        <h3
                                            x-text="transaction.updatedAt"
                                            class="mt-2 text-sm font-black leading-relaxed">
                                        </h3>

                                    </article>

                                </div>

                            </article>

                            {{-- Timeline --}}
                            <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                                <div class="border-b border-white/10 p-5 sm:p-6">

                                    <div class="flex items-start gap-4">

                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">
                                            ⚡
                                        </div>

                                        <div class="min-w-0">

                                            <h2 class="text-lg font-black sm:text-xl">
                                                Timeline Pesanan
                                            </h2>

                                            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                                Pantau perkembangan transaksi secara bertahap.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                                <div class="p-5 sm:p-6">

                                    <div class="space-y-0">

                                        <template
                                            x-for="(item, index) in transaction.timeline"
                                            :key="`${item.title}-${index}`">

                                            <div class="relative flex gap-4 pb-7 last:pb-0">

                                                <div class="relative flex shrink-0 flex-col items-center">

                                                    <div
                                                        :class="item.completed
                                                            ? 'border-green-500/30 bg-green-500/20 text-green-400'
                                                            : 'border-white/10 bg-white/5 text-gray-500'"
                                                        class="relative z-10 flex h-11 w-11 items-center justify-center rounded-full border text-sm font-black">

                                                        <span x-text="item.completed ? '✓' : index + 1"></span>

                                                    </div>

                                                    <div
                                                        x-show="index < transaction.timeline.length - 1"
                                                        :class="item.completed
                                                            ? 'bg-green-500/40'
                                                            : 'bg-white/10'"
                                                        class="absolute top-11 h-[calc(100%-2.75rem)] w-px">
                                                    </div>

                                                </div>

                                                <div class="min-w-0 pt-1">

                                                    <div class="flex flex-col gap-1 min-[420px]:flex-row min-[420px]:items-center min-[420px]:justify-between min-[420px]:gap-4">

                                                        <h3
                                                            x-text="item.title"
                                                            class="wrap-break-word font-black">
                                                        </h3>

                                                        <span
                                                            x-text="item.time"
                                                            class="text-xs font-semibold text-gray-500">
                                                        </span>

                                                    </div>

                                                    <p
                                                        x-text="item.description"
                                                        class="mt-2 text-sm leading-relaxed text-gray-400">
                                                    </p>

                                                </div>

                                            </div>

                                        </template>

                                    </div>

                                </div>

                            </article>

                            {{-- Game Account --}}
                            <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900 sm:rounded-[36px]">

                                <div class="border-b border-white/10 p-5 sm:p-6">

                                    <div class="flex items-start gap-4">

                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">

                                            <span x-text="transaction.gameIcon"></span>

                                        </div>

                                        <div class="min-w-0">

                                            <h2 class="text-lg font-black sm:text-xl">
                                                Informasi Akun Game
                                            </h2>

                                            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                                Data tujuan pengiriman produk.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                                <div class="grid grid-cols-1 gap-3 p-5 min-[440px]:grid-cols-2 sm:p-6">

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            Game
                                        </p>

                                        <h3
                                            x-text="transaction.game"
                                            class="mt-2 wrap-break-word text-sm font-black">
                                        </h3>

                                    </article>

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            Kategori
                                        </p>

                                        <h3
                                            x-text="transaction.gameCategory"
                                            class="mt-2 text-sm font-black">
                                        </h3>

                                    </article>

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            User ID
                                        </p>

                                        <h3
                                            x-text="transaction.userId"
                                            class="mt-2 wrap-break-word text-sm font-black">
                                        </h3>

                                    </article>

                                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                        <p class="text-xs text-gray-500">
                                            Server / Zone ID
                                        </p>

                                        <h3
                                            x-text="transaction.serverId"
                                            class="mt-2 wrap-break-word text-sm font-black">
                                        </h3>

                                    </article>

                                </div>

                            </article>

                        </div>

                        {{-- =================================================
                            RIGHT COLUMN
                        ================================================== --}}
                        <aside class="min-w-0 space-y-6">

                            {{-- Product Summary --}}
                            <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-4xl sm:p-6">

                                <div class="flex items-start gap-4">

                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">

                                        <span x-text="transaction.gameIcon"></span>

                                    </div>

                                    <div class="min-w-0">

                                        <p class="text-xs font-semibold text-violet-400">
                                            Product Summary
                                        </p>

                                        <h2
                                            x-text="transaction.product"
                                            class="mt-2 wrap-break-word text-lg font-black">
                                        </h2>

                                        <p
                                            x-text="transaction.productDescription"
                                            class="mt-2 text-sm leading-relaxed text-gray-500">
                                        </p>

                                    </div>

                                </div>

                            </article>

                            {{-- Payment Detail --}}
                            <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-4xl sm:p-6">

                                <div class="flex items-start gap-4">

                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">

                                        <span x-text="transaction.paymentIcon"></span>

                                    </div>

                                    <div class="min-w-0">

                                        <p class="text-xs font-semibold text-cyan-400">
                                            Payment Method
                                        </p>

                                        <h2
                                            x-text="transaction.paymentMethod"
                                            class="mt-2 wrap-break-word text-lg font-black">
                                        </h2>

                                        <p
                                            x-text="transaction.paymentStatus"
                                            :class="transaction.paymentStatusClass"
                                            class="mt-2 text-sm font-bold">
                                        </p>

                                    </div>

                                </div>

                                <div class="my-5 border-t border-white/10">
                                </div>

                                <div class="space-y-3 text-sm">

                                    <div class="flex items-start justify-between gap-4">

                                        <span class="text-gray-400">
                                            Harga Produk
                                        </span>

                                        <span
                                            x-text="formatRupiah(transaction.subtotal)"
                                            class="font-bold">
                                        </span>

                                    </div>

                                    <div class="flex items-start justify-between gap-4">

                                        <span class="text-gray-400">
                                            Biaya Pembayaran
                                        </span>

                                        <span
                                            x-text="formatRupiah(transaction.paymentFee)"
                                            class="font-bold">
                                        </span>

                                    </div>

                                    <div
                                        x-show="transaction.discount > 0"
                                        class="flex items-start justify-between gap-4 text-green-400">

                                        <span>
                                            Diskon Promo
                                        </span>

                                        <span
                                            x-text="'- ' + formatRupiah(transaction.discount)"
                                            class="font-bold">
                                        </span>

                                    </div>

                                </div>

                                <div class="my-5 border-t border-white/10">
                                </div>

                                <div class="flex items-center justify-between gap-4">

                                    <span class="font-bold">
                                        Total
                                    </span>

                                    <span
                                        x-text="formatRupiah(transaction.total)"
                                        class="text-xl font-black text-violet-400">
                                    </span>

                                </div>

                            </article>

                            {{-- Pending Instruction --}}
                            <article
                                x-show="transaction.status === 'pending'"
                                class="rounded-[26px] border border-yellow-500/20 bg-yellow-500/10 p-5">

                                <div class="flex items-start gap-3">

                                    <div class="shrink-0 text-xl">
                                        ⚠️
                                    </div>

                                    <div>

                                        <h3 class="font-black text-yellow-400">
                                            Selesaikan Pembayaran
                                        </h3>

                                        <p
                                            x-text="paymentInstruction()"
                                            class="mt-2 text-sm leading-relaxed text-gray-300">
                                        </p>

                                        <button
                                            type="button"
                                            onclick="showToast('info', 'Halaman pembayaran akan dihubungkan pada tahap backend.')"
                                            class="mt-4 w-full rounded-2xl bg-yellow-500 px-4 py-3 text-sm font-bold text-black transition hover:bg-yellow-600">

                                            Bayar Sekarang

                                        </button>

                                    </div>

                                </div>

                            </article>

                            {{-- Failed Support --}}
                            <article
                                x-show="transaction.status === 'failed'"
                                class="rounded-[26px] border border-red-500/20 bg-red-500/10 p-5">

                                <div class="flex items-start gap-3">

                                    <div class="shrink-0 text-xl">
                                        💬
                                    </div>

                                    <div>

                                        <h3 class="font-black text-red-400">
                                            Butuh Bantuan?
                                        </h3>

                                        <p class="mt-2 text-sm leading-relaxed text-gray-300">
                                            Hubungi customer support untuk mendapatkan informasi pengembalian dana.
                                        </p>

                                        <button
                                            type="button"
                                            onclick="showToast('info', 'Customer support akan tersedia setelah backend terhubung.')"
                                            class="mt-4 w-full rounded-2xl bg-red-600 px-4 py-3 text-sm font-bold transition hover:bg-red-700">

                                            Hubungi Support

                                        </button>

                                    </div>

                                </div>

                            </article>

                            {{-- Invoice Email --}}
                            <article class="rounded-[26px] border border-cyan-500/20 bg-cyan-500/10 p-5">

                                <div class="flex items-start gap-3">

                                    <div class="shrink-0 text-xl">
                                        ✉️
                                    </div>

                                    <div class="min-w-0">

                                        <h3 class="font-black text-cyan-400">
                                            Invoice Email
                                        </h3>

                                        <p class="mt-2 text-sm leading-relaxed text-gray-300">
                                            Informasi transaksi dikirim ke:
                                        </p>

                                        <p
                                            x-text="transaction.email"
                                            class="mt-2 wrap-break-word text-sm font-bold text-cyan-300">
                                        </p>

                                    </div>

                                </div>

                            </article>

                        </aside>

                    </div>

                </div>

            </template>

        </div>

    </section>

    {{-- =========================================================
        FAQ
    ========================================================== --}}
    <section class="border-t border-white/10 bg-slate-900/50 py-14 sm:py-20">

        <div class="mx-auto w-full max-w-5xl px-4 sm:px-6 lg:px-8">

            <div class="text-center">

                <span class="inline-flex items-center gap-2 rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-semibold text-cyan-300 sm:px-4 sm:text-sm">

                    ❓ FAQ

                </span>

                <h2 class="mt-4 text-3xl font-black leading-tight sm:text-4xl">
                    Pertanyaan Seputar Transaksi
                </h2>

                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                    Beberapa informasi penting saat mengecek pesanan top up.
                </p>

            </div>

            <div
                x-data="{
                    openedFaq: 1
                }"
                class="mt-8 space-y-3 sm:mt-10">

                @foreach([
                    [
                        'id' => 1,
                        'question' => 'Di mana saya bisa menemukan invoice ID?',
                        'answer' => 'Invoice ID ditampilkan setelah checkout berhasil dibuat dan dikirim melalui email yang kamu masukkan saat transaksi.'
                    ],
                    [
                        'id' => 2,
                        'question' => 'Berapa lama proses top up berlangsung?',
                        'answer' => 'Sebagian besar pesanan diproses otomatis dalam beberapa menit. Durasi dapat berubah tergantung status provider dan game.'
                    ],
                    [
                        'id' => 3,
                        'question' => 'Apakah guest dapat mengecek status transaksi?',
                        'answer' => 'Ya. Guest dapat mengecek status transaksi menggunakan invoice ID tanpa perlu login atau membuat akun.'
                    ],
                    [
                        'id' => 4,
                        'question' => 'Apa yang harus dilakukan jika transaksi gagal?',
                        'answer' => 'Hubungi customer support dengan menyertakan invoice ID. Tim support akan memeriksa status pembayaran dan proses pengembalian dana.'
                    ],
                    [
                        'id' => 5,
                        'question' => 'Mengapa status transaksi masih pending?',
                        'answer' => 'Status pending biasanya muncul karena pembayaran belum diterima atau masih menunggu verifikasi dari payment gateway.'
                    ],
                ] as $faq)

                    <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

                        <button
                            type="button"
                            @click="openedFaq = openedFaq === {{ $faq['id'] }}
                                ? null
                                : {{ $faq['id'] }}"
                            class="flex w-full items-center justify-between gap-4 p-5 text-left transition hover:bg-white/5 sm:p-6">

                            <span class="text-sm font-black sm:text-base">
                                {{ $faq['question'] }}
                            </span>

                            <span
                                class="shrink-0 text-lg text-violet-400"
                                x-text="openedFaq === {{ $faq['id'] }}
                                    ? '−'
                                    : '+'">
                            </span>

                        </button>

                        <div
                            x-show="openedFaq === {{ $faq['id'] }}"
                            x-collapse
                            class="border-t border-white/10 px-5 py-4 sm:px-6 sm:py-5">

                            <p class="text-sm leading-relaxed text-gray-400">
                                {{ $faq['answer'] }}
                            </p>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

</div>

@endsection