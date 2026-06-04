@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE TRANSACTIONS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Pada tahap backend:
    |
    | - Data diambil melalui TransactionController
    | - Filter dilakukan menggunakan query database
    | - Pagination menggunakan paginate()
    | - Retry diproses melalui Queue Job
    | - Cancel dan refund diproses melalui service khusus
    |
    */

    $transactions = [
        [
            'id' => 1,
            'invoice' => 'TRX202605280001',
            'customerType' => 'member',
            'customerTypeLabel' => 'Member',
            'customer' => 'Rizky Pratama',
            'email' => 'rizky@example.com',
            'userId' => 'USR-2026-0001',
            'game' => 'Mobile Legends',
            'gameSlug' => 'mobile-legends',
            'product' => '86 Diamonds',
            'productCode' => 'ML86',
            'targetId' => '123456789',
            'serverId' => '2345',
            'amount' => 23500,
            'subtotal' => 22500,
            'adminFee' => 1000,
            'discount' => 0,
            'payment' => 'QRIS',
            'paymentSlug' => 'qris',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000001',
            'paymentStatus' => 'settlement',
            'paymentStatusLabel' => 'Settlement',
            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-2026-000001',
            'providerStatus' => 'success',
            'providerStatusLabel' => 'Success',
            'serialNumber' => 'SN-ML-20260528-00001',
            'status' => 'success',
            'statusLabel' => 'Success',
            'createdAt' => '28 Mei 2026, 15:42 WIB',
            'createdAtKey' => '2026-05-28',
            'updatedAt' => '28 Mei 2026, 15:45 WIB',
            'notes' => 'Top up berhasil diproses otomatis.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice berhasil dibuat oleh pelanggan.',
                    'time' => '28 Mei 2026, 15:42 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Payment Settlement',
                    'description' => 'Pembayaran QRIS diverifikasi oleh Midtrans.',
                    'time' => '28 Mei 2026, 15:43 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Sent to Digiflazz',
                    'description' => 'Pesanan dikirim ke provider Digiflazz.',
                    'time' => '28 Mei 2026, 15:44 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Top Up Success',
                    'description' => 'Diamond berhasil masuk ke akun pelanggan.',
                    'time' => '28 Mei 2026, 15:45 WIB',
                    'status' => 'success',
                ],
            ],
        ],
        [
            'id' => 2,
            'invoice' => 'TRX202605280002',
            'customerType' => 'guest',
            'customerTypeLabel' => 'Guest',
            'customer' => 'Guest Customer',
            'email' => 'guest@example.com',
            'userId' => '-',
            'game' => 'Free Fire',
            'gameSlug' => 'free-fire',
            'product' => '140 Diamonds',
            'productCode' => 'FF140',
            'targetId' => '987654321',
            'serverId' => '-',
            'amount' => 18900,
            'subtotal' => 17900,
            'adminFee' => 1000,
            'discount' => 0,
            'payment' => 'GoPay',
            'paymentSlug' => 'gopay',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000002',
            'paymentStatus' => 'settlement',
            'paymentStatusLabel' => 'Settlement',
            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-2026-000002',
            'providerStatus' => 'processing',
            'providerStatusLabel' => 'Processing',
            'serialNumber' => '-',
            'status' => 'processing',
            'statusLabel' => 'Processing',
            'createdAt' => '28 Mei 2026, 15:38 WIB',
            'createdAtKey' => '2026-05-28',
            'updatedAt' => '28 Mei 2026, 15:40 WIB',
            'notes' => 'Pesanan sedang diproses provider.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice berhasil dibuat oleh guest.',
                    'time' => '28 Mei 2026, 15:38 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Payment Settlement',
                    'description' => 'Pembayaran GoPay diverifikasi oleh Midtrans.',
                    'time' => '28 Mei 2026, 15:39 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Sent to Digiflazz',
                    'description' => 'Pesanan sedang diproses oleh provider.',
                    'time' => '28 Mei 2026, 15:40 WIB',
                    'status' => 'processing',
                ],
            ],
        ],
        [
            'id' => 3,
            'invoice' => 'TRX202605280003',
            'customerType' => 'user',
            'customerTypeLabel' => 'User',
            'customer' => 'Nadia Putri',
            'email' => 'nadia@example.com',
            'userId' => 'USR-2026-0003',
            'game' => 'Valorant',
            'gameSlug' => 'valorant',
            'product' => '475 VP',
            'productCode' => 'VAL475',
            'targetId' => 'nadia#1234',
            'serverId' => '-',
            'amount' => 48500,
            'subtotal' => 47500,
            'adminFee' => 1000,
            'discount' => 0,
            'payment' => 'BCA Virtual Account',
            'paymentSlug' => 'bca-va',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000003',
            'paymentStatus' => 'pending',
            'paymentStatusLabel' => 'Pending',
            'provider' => 'Digiflazz',
            'providerReference' => '-',
            'providerStatus' => 'waiting',
            'providerStatusLabel' => 'Waiting Payment',
            'serialNumber' => '-',
            'status' => 'pending',
            'statusLabel' => 'Waiting Payment',
            'createdAt' => '28 Mei 2026, 15:24 WIB',
            'createdAtKey' => '2026-05-28',
            'updatedAt' => '28 Mei 2026, 15:24 WIB',
            'notes' => 'Menunggu pembayaran pelanggan.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice berhasil dibuat.',
                    'time' => '28 Mei 2026, 15:24 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Waiting Payment',
                    'description' => 'Menunggu pembayaran melalui BCA Virtual Account.',
                    'time' => '28 Mei 2026, 15:24 WIB',
                    'status' => 'pending',
                ],
            ],
        ],
        [
            'id' => 4,
            'invoice' => 'TRX202605280004',
            'customerType' => 'user',
            'customerTypeLabel' => 'User',
            'customer' => 'Fajar Akbar',
            'email' => 'fajar@example.com',
            'userId' => 'USR-2026-0004',
            'game' => 'PUBG Mobile',
            'gameSlug' => 'pubg-mobile',
            'product' => '325 UC',
            'productCode' => 'PUBG325',
            'targetId' => '5234567812',
            'serverId' => '-',
            'amount' => 74900,
            'subtotal' => 72900,
            'adminFee' => 2000,
            'discount' => 0,
            'payment' => 'QRIS',
            'paymentSlug' => 'qris',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000004',
            'paymentStatus' => 'settlement',
            'paymentStatusLabel' => 'Settlement',
            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-2026-000004',
            'providerStatus' => 'failed',
            'providerStatusLabel' => 'Failed',
            'serialNumber' => '-',
            'status' => 'failed',
            'statusLabel' => 'Failed',
            'createdAt' => '28 Mei 2026, 15:12 WIB',
            'createdAtKey' => '2026-05-28',
            'updatedAt' => '28 Mei 2026, 15:15 WIB',
            'notes' => 'Provider timeout. Transaksi dapat dijadwalkan ulang.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice berhasil dibuat.',
                    'time' => '28 Mei 2026, 15:12 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Payment Settlement',
                    'description' => 'Pembayaran QRIS berhasil diverifikasi.',
                    'time' => '28 Mei 2026, 15:13 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Provider Failed',
                    'description' => 'Digiflazz tidak merespons dalam waktu yang ditentukan.',
                    'time' => '28 Mei 2026, 15:15 WIB',
                    'status' => 'failed',
                ],
            ],
        ],
        [
            'id' => 5,
            'invoice' => 'TRX202605280005',
            'customerType' => 'guest',
            'customerTypeLabel' => 'Guest',
            'customer' => 'Guest Customer',
            'email' => 'buyer@example.com',
            'userId' => '-',
            'game' => 'Honkai: Star Rail',
            'gameSlug' => 'honkai-star-rail',
            'product' => 'Express Supply Pass',
            'productCode' => 'HSR-ESP',
            'targetId' => '812345678',
            'serverId' => 'Asia',
            'amount' => 76900,
            'subtotal' => 75900,
            'adminFee' => 1000,
            'discount' => 0,
            'payment' => 'OVO',
            'paymentSlug' => 'ovo',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000005',
            'paymentStatus' => 'settlement',
            'paymentStatusLabel' => 'Settlement',
            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-2026-000005',
            'providerStatus' => 'success',
            'providerStatusLabel' => 'Success',
            'serialNumber' => 'SN-HSR-20260528-00005',
            'status' => 'success',
            'statusLabel' => 'Success',
            'createdAt' => '28 Mei 2026, 15:06 WIB',
            'createdAtKey' => '2026-05-28',
            'updatedAt' => '28 Mei 2026, 15:08 WIB',
            'notes' => 'Top up berhasil diproses otomatis.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice berhasil dibuat oleh guest.',
                    'time' => '28 Mei 2026, 15:06 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Payment Settlement',
                    'description' => 'Pembayaran OVO berhasil diverifikasi.',
                    'time' => '28 Mei 2026, 15:07 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Top Up Success',
                    'description' => 'Express Supply Pass berhasil dikirim.',
                    'time' => '28 Mei 2026, 15:08 WIB',
                    'status' => 'success',
                ],
            ],
        ],
        [
            'id' => 6,
            'invoice' => 'TRX202605270006',
            'customerType' => 'member',
            'customerTypeLabel' => 'Member',
            'customer' => 'Aulia Rahman',
            'email' => 'aulia@example.com',
            'userId' => 'USR-2026-0006',
            'game' => 'Genshin Impact',
            'gameSlug' => 'genshin-impact',
            'product' => 'Blessing of the Welkin Moon',
            'productCode' => 'GI-WELKIN',
            'targetId' => '701234567',
            'serverId' => 'Asia',
            'amount' => 74900,
            'subtotal' => 75900,
            'adminFee' => 1000,
            'discount' => 2000,
            'payment' => 'ShopeePay',
            'paymentSlug' => 'shopeepay',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000006',
            'paymentStatus' => 'settlement',
            'paymentStatusLabel' => 'Settlement',
            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-2026-000006',
            'providerStatus' => 'success',
            'providerStatusLabel' => 'Success',
            'serialNumber' => 'SN-GI-20260527-00006',
            'status' => 'success',
            'statusLabel' => 'Success',
            'createdAt' => '27 Mei 2026, 19:24 WIB',
            'createdAtKey' => '2026-05-27',
            'updatedAt' => '27 Mei 2026, 19:26 WIB',
            'notes' => 'Diskon member berhasil diterapkan.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice member berhasil dibuat.',
                    'time' => '27 Mei 2026, 19:24 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Member Discount Applied',
                    'description' => 'Diskon member sebesar Rp 2.000 berhasil diterapkan.',
                    'time' => '27 Mei 2026, 19:24 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Payment Settlement',
                    'description' => 'Pembayaran ShopeePay berhasil diverifikasi.',
                    'time' => '27 Mei 2026, 19:25 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Top Up Success',
                    'description' => 'Blessing berhasil dikirim ke akun pelanggan.',
                    'time' => '27 Mei 2026, 19:26 WIB',
                    'status' => 'success',
                ],
            ],
        ],
        [
            'id' => 7,
            'invoice' => 'TRX202605260007',
            'customerType' => 'guest',
            'customerTypeLabel' => 'Guest',
            'customer' => 'Guest Customer',
            'email' => 'unknown@example.com',
            'userId' => '-',
            'game' => 'Mobile Legends',
            'gameSlug' => 'mobile-legends',
            'product' => '172 Diamonds',
            'productCode' => 'ML172',
            'targetId' => '192837465',
            'serverId' => '3344',
            'amount' => 45900,
            'subtotal' => 44900,
            'adminFee' => 1000,
            'discount' => 0,
            'payment' => 'QRIS',
            'paymentSlug' => 'qris',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000007',
            'paymentStatus' => 'expire',
            'paymentStatusLabel' => 'Expired',
            'provider' => 'Digiflazz',
            'providerReference' => '-',
            'providerStatus' => 'cancelled',
            'providerStatusLabel' => 'Cancelled',
            'serialNumber' => '-',
            'status' => 'cancelled',
            'statusLabel' => 'Cancelled',
            'createdAt' => '26 Mei 2026, 11:18 WIB',
            'createdAtKey' => '2026-05-26',
            'updatedAt' => '26 Mei 2026, 12:18 WIB',
            'notes' => 'Transaksi dibatalkan otomatis karena pembayaran kedaluwarsa.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice guest berhasil dibuat.',
                    'time' => '26 Mei 2026, 11:18 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Waiting Payment',
                    'description' => 'Menunggu pembayaran QRIS.',
                    'time' => '26 Mei 2026, 11:18 WIB',
                    'status' => 'pending',
                ],
                [
                    'title' => 'Transaction Cancelled',
                    'description' => 'Pembayaran tidak dilakukan sampai batas waktu berakhir.',
                    'time' => '26 Mei 2026, 12:18 WIB',
                    'status' => 'cancelled',
                ],
            ],
        ],
        [
            'id' => 8,
            'invoice' => 'TRX202605250008',
            'customerType' => 'user',
            'customerTypeLabel' => 'User',
            'customer' => 'Dimas Saputra',
            'email' => 'dimas@example.com',
            'userId' => 'USR-2026-0008',
            'game' => 'Free Fire',
            'gameSlug' => 'free-fire',
            'product' => '355 Diamonds',
            'productCode' => 'FF355',
            'targetId' => '8811223344',
            'serverId' => '-',
            'amount' => 45900,
            'subtotal' => 44900,
            'adminFee' => 1000,
            'discount' => 0,
            'payment' => 'QRIS',
            'paymentSlug' => 'qris',
            'paymentProvider' => 'Midtrans',
            'paymentReference' => 'PAY-MID-000008',
            'paymentStatus' => 'refund',
            'paymentStatusLabel' => 'Refunded',
            'provider' => 'Digiflazz',
            'providerReference' => 'DFZ-2026-000008',
            'providerStatus' => 'failed',
            'providerStatusLabel' => 'Failed',
            'serialNumber' => '-',
            'status' => 'refunded',
            'statusLabel' => 'Refunded',
            'createdAt' => '25 Mei 2026, 13:18 WIB',
            'createdAtKey' => '2026-05-25',
            'updatedAt' => '25 Mei 2026, 16:40 WIB',
            'notes' => 'Dana dikembalikan setelah transaksi gagal diproses.',
            'timeline' => [
                [
                    'title' => 'Transaction Created',
                    'description' => 'Invoice user berhasil dibuat.',
                    'time' => '25 Mei 2026, 13:18 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Payment Settlement',
                    'description' => 'Pembayaran QRIS berhasil diverifikasi.',
                    'time' => '25 Mei 2026, 13:19 WIB',
                    'status' => 'success',
                ],
                [
                    'title' => 'Provider Failed',
                    'description' => 'Provider gagal memproses pesanan.',
                    'time' => '25 Mei 2026, 13:24 WIB',
                    'status' => 'failed',
                ],
                [
                    'title' => 'Refund Completed',
                    'description' => 'Dana berhasil dikembalikan kepada pelanggan.',
                    'time' => '25 Mei 2026, 16:40 WIB',
                    'status' => 'refunded',
                ],
            ],
        ],
    ];
@endphp

<section
    x-data="superadminTransactionManager(
        @js($transactions)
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
                Transactions Management
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau pembayaran, proses top up, status provider, refund, dan aktivitas transaksi pelanggan.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="refreshTransactions()"
                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                🔄 Refresh Data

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
        HERO OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Transaction Monitoring Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Pantau Seluruh Transaksi

                    <span class="gradient-text block">
                        dari Satu Halaman
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Gunakan filter untuk menemukan invoice, memeriksa pembayaran, melihat respons provider, dan menangani transaksi bermasalah.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-107.5">

                @foreach([
                    [
                        'title' => 'Transactions Today',
                        'value' => '1.284',
                        'icon' => '🧾',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Revenue Today',
                        'value' => 'Rp 12,8 Jt',
                        'icon' => '💰',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Processing',
                        'value' => '62',
                        'icon' => '⚙️',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Failed',
                        'value' => '13',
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
        TRANSACTION STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-6">

        @foreach([
            [
                'title' => 'All Transactions',
                'value' => '18.642',
                'icon' => '🧾',
                'iconClass' => 'bg-violet-500/20 text-violet-300',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Success',
                'value' => '17.340',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20 text-green-300',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Processing',
                'value' => '62',
                'icon' => '⚙️',
                'iconClass' => 'bg-cyan-500/20 text-cyan-300',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Waiting Payment',
                'value' => '1.104',
                'icon' => '⏳',
                'iconClass' => 'bg-yellow-500/20 text-yellow-300',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Failed',
                'value' => '128',
                'icon' => '❌',
                'iconClass' => 'bg-red-500/20 text-red-300',
                'valueClass' => 'text-red-400',
            ],
            [
                'title' => 'Refunded',
                'value' => '8',
                'icon' => '↩️',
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
                    Transaction Filters
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan pencarian dan filter untuk menemukan transaksi tertentu.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="filteredTransactions().length"
                    class="font-black text-violet-400">
                </span>

                transaksi preview.

            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            {{-- Search --}}
            <div class="md:col-span-2">

                <label
                    for="transaction_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Transaksi

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="transaction_search"
                        name="transaction_search"
                        x-model="filters.search"
                        type="text"
                        placeholder="Invoice, pelanggan, email, game, produk, atau ID target..."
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
                        x-model="filters.status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

                        <option value="success">
                            Success
                        </option>

                        <option value="processing">
                            Processing
                        </option>

                        <option value="pending">
                            Waiting Payment
                        </option>

                        <option value="failed">
                            Failed
                        </option>

                        <option value="cancelled">
                            Cancelled
                        </option>

                        <option value="refunded">
                            Refunded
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
                        x-model="filters.customerType"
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

            {{-- Payment Method --}}
            <div>

                <label
                    for="payment_method"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Payment Method

                </label>

                <div class="relative mt-2">

                    <select
                        id="payment_method"
                        name="payment_method"
                        x-model="filters.payment"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Pembayaran
                        </option>

                        <option value="qris">
                            QRIS
                        </option>

                        <option value="gopay">
                            GoPay
                        </option>

                        <option value="ovo">
                            OVO
                        </option>

                        <option value="shopeepay">
                            ShopeePay
                        </option>

                        <option value="bca-va">
                            BCA Virtual Account
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Game --}}
            <div>

                <label
                    for="transaction_game"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Game

                </label>

                <div class="relative mt-2">

                    <select
                        id="transaction_game"
                        name="transaction_game"
                        x-model="filters.game"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Game
                        </option>

                        <option value="mobile-legends">
                            Mobile Legends
                        </option>

                        <option value="free-fire">
                            Free Fire
                        </option>

                        <option value="valorant">
                            Valorant
                        </option>

                        <option value="pubg-mobile">
                            PUBG Mobile
                        </option>

                        <option value="genshin-impact">
                            Genshin Impact
                        </option>

                        <option value="honkai-star-rail">
                            Honkai: Star Rail
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            {{-- Date From --}}
            <div>

                <label
                    for="date_from"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Date From

                </label>

                <input
                    id="date_from"
                    name="date_from"
                    x-model="filters.dateFrom"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

            {{-- Date To --}}
            <div>

                <label
                    for="date_to"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Date To

                </label>

                <input
                    id="date_to"
                    name="date_to"
                    x-model="filters.dateTo"
                    type="date"
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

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
        TRANSACTION LIST
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                    Transaction Records
                </p>

                <h2 class="mt-2 text-xl font-black sm:text-2xl">
                    All Transactions
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Klik detail untuk memeriksa informasi transaksi secara lengkap.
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

            <table class="w-full min-w-345">

                <thead>

                    <tr class="border-b border-white/10 text-left text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-4 py-4 font-semibold">
                            Invoice
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Customer
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Game & Product
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Payment
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Amount
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Provider
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Status
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Created At
                        </th>

                        <th class="px-4 py-4 font-semibold">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <template
                        x-for="transaction in paginatedTransactions()"
                        :key="transaction.id">

                        <tr class="border-b border-white/5 text-sm transition hover:bg-white/5">

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="copyText(transaction.invoice, 'Invoice ID')"
                                    class="font-black text-violet-400 transition hover:text-violet-300">

                                    <span x-text="transaction.invoice"></span>

                                </button>

                            </td>

                            <td class="px-4 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-xs font-black text-violet-300">

                                        <span x-text="customerInitial(transaction.customer)"></span>

                                    </div>

                                    <div class="min-w-0">

                                        <p
                                            x-text="transaction.customer"
                                            class="font-bold">
                                        </p>

                                        <p
                                            x-text="transaction.email"
                                            class="mt-1 text-xs text-gray-500">
                                        </p>

                                        <span
                                            x-text="transaction.customerTypeLabel"
                                            :class="customerTypeClass(transaction.customerType)"
                                            class="mt-2 inline-flex rounded-full border px-2 py-1 text-[9px] font-black">
                                        </span>

                                    </div>

                                </div>

                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="transaction.game"
                                    class="font-bold">
                                </p>

                                <p
                                    x-text="transaction.product"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="transaction.payment"
                                    class="font-bold">
                                </p>

                                <p
                                    x-text="transaction.paymentStatusLabel"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </td>

                            <td
                                x-text="formatCurrency(transaction.amount)"
                                class="px-4 py-4 font-black text-green-400">
                            </td>

                            <td class="px-4 py-4">

                                <p
                                    x-text="transaction.provider"
                                    class="font-bold">
                                </p>

                                <p
                                    x-text="transaction.providerStatusLabel"
                                    class="mt-1 text-xs text-gray-500">
                                </p>

                            </td>

                            <td class="px-4 py-4">

                                <span
                                    x-text="transaction.statusLabel"
                                    :class="transactionStatusClass(transaction.status)"
                                    class="rounded-full border px-3 py-1 text-[10px] font-black">
                                </span>

                            </td>

                            <td
                                x-text="transaction.createdAt"
                                class="px-4 py-4 text-xs leading-relaxed text-gray-400">
                            </td>

                            <td class="px-4 py-4">

                                <button
                                    type="button"
                                    @click="openDetailModal(transaction)"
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
                x-for="transaction in paginatedTransactions()"
                :key="transaction.id">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <div class="flex flex-wrap items-start justify-between gap-3">

                        <div class="min-w-0">

                            <button
                                type="button"
                                @click="copyText(transaction.invoice, 'Invoice ID')"
                                class="wrap-break-word text-left text-sm font-black text-violet-400 transition hover:text-violet-300">

                                <span x-text="transaction.invoice"></span>

                            </button>

                            <p
                                x-text="transaction.createdAt"
                                class="mt-2 text-xs leading-relaxed text-gray-500">
                            </p>

                        </div>

                        <span
                            x-text="transaction.statusLabel"
                            :class="transactionStatusClass(transaction.status)"
                            class="rounded-full border px-3 py-1 text-[10px] font-black">
                        </span>

                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Customer
                            </p>

                            <p
                                x-text="transaction.customer"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                            <p
                                x-text="transaction.customerTypeLabel"
                                class="mt-1 text-[10px] text-violet-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Payment
                            </p>

                            <p
                                x-text="transaction.payment"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                            <p
                                x-text="transaction.paymentStatusLabel"
                                class="mt-1 truncate text-[10px] text-gray-500">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Game
                            </p>

                            <p
                                x-text="transaction.game"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                            <p
                                x-text="transaction.product"
                                class="mt-1 truncate text-[10px] text-gray-500">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Amount
                            </p>

                            <p
                                x-text="formatCurrency(transaction.amount)"
                                class="mt-1 truncate text-xs font-black text-green-400">
                            </p>

                        </article>

                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl bg-white/5 p-3">

                        <div class="min-w-0">

                            <p class="text-[10px] text-gray-500">
                                Provider Status
                            </p>

                            <p
                                x-text="`${transaction.provider} — ${transaction.providerStatusLabel}`"
                                class="mt-1 truncate text-xs font-black text-cyan-300">
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="openDetailModal(transaction)"
                            class="shrink-0 rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Detail

                        </button>

                    </div>

                </article>

            </template>

        </div>

        {{-- Empty State --}}
        <div
            x-show="filteredTransactions().length === 0"
            x-cloak
            class="mt-6 rounded-4xl border border-white/10 bg-white/5 p-6 text-center sm:p-10">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
                🔍
            </div>

            <h3 class="mt-5 text-xl font-black">
                Transaksi Tidak Ditemukan
            </h3>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400">
                Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh transaksi.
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
        TRANSACTION DETAIL MODAL
    ========================================================== --}}
    <div
        id="transactionDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-6xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div class="min-w-0">

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                        Transaction Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Transaction Detail
                    </h2>

                    <template x-if="selectedTransaction">

                        <button
                            type="button"
                            @click="copyText(selectedTransaction.invoice, 'Invoice ID')"
                            class="mt-3 wrap-break-word text-left text-sm font-black text-violet-300 transition hover:text-violet-200">

                            <span x-text="selectedTransaction.invoice"></span>

                            <span class="ml-1">
                                📋
                            </span>

                        </button>

                    </template>

                </div>

                <button
                    type="button"
                    onclick="closeModal('transactionDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedTransaction">

                <div class="max-h-[74vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- Main Summary --}}
                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4 sm:p-5">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3
                                        x-text="selectedTransaction.game"
                                        class="text-lg font-black sm:text-xl">
                                    </h3>

                                    <span
                                        x-text="selectedTransaction.statusLabel"
                                        :class="transactionStatusClass(selectedTransaction.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-black">
                                    </span>

                                </div>

                                <p
                                    x-text="selectedTransaction.product"
                                    class="mt-2 text-sm font-bold text-violet-300">
                                </p>

                                <p
                                    x-text="selectedTransaction.notes"
                                    class="mt-3 text-sm leading-relaxed text-gray-300">
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-slate-950/40 p-4 lg:min-w-60">

                                <p class="text-xs text-gray-500">
                                    Total Payment
                                </p>

                                <h3
                                    x-text="formatCurrency(selectedTransaction.amount)"
                                    class="mt-2 text-xl font-black text-green-400">
                                </h3>

                                <p
                                    x-text="selectedTransaction.createdAt"
                                    class="mt-2 text-xs leading-relaxed text-gray-400">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- Information Grid --}}
                    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                        {{-- Customer --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-cyan-400">
                                Customer Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Customer', selectedTransaction.customer],
                                        ['Customer Type', selectedTransaction.customerTypeLabel],
                                        ['User ID', selectedTransaction.userId],
                                        ['Email', selectedTransaction.email],
                                        ['Target ID', selectedTransaction.targetId],
                                        ['Server ID', selectedTransaction.serverId]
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

                        {{-- Payment --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-green-400">
                                Payment Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Payment Method', selectedTransaction.payment],
                                        ['Payment Provider', selectedTransaction.paymentProvider],
                                        ['Payment Reference', selectedTransaction.paymentReference],
                                        ['Payment Status', selectedTransaction.paymentStatusLabel],
                                        ['Subtotal', formatCurrency(selectedTransaction.subtotal)],
                                        ['Admin Fee', formatCurrency(selectedTransaction.adminFee)],
                                        ['Discount', formatCurrency(selectedTransaction.discount)],
                                        ['Total Payment', formatCurrency(selectedTransaction.amount)]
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

                        {{-- Provider --}}
                        <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                            <p class="text-xs font-semibold uppercase tracking-widest text-yellow-400">
                                Provider Information
                            </p>

                            <div class="mt-5 space-y-3">

                                <template
                                    x-for="item in [
                                        ['Provider', selectedTransaction.provider],
                                        ['Product Code', selectedTransaction.productCode],
                                        ['Provider Reference', selectedTransaction.providerReference],
                                        ['Provider Status', selectedTransaction.providerStatusLabel],
                                        ['Serial Number', selectedTransaction.serialNumber],
                                        ['Last Updated', selectedTransaction.updatedAt]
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

                    {{-- Timeline --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                            Status Timeline
                        </p>

                        <div class="mt-5 space-y-4">

                            <template
                                x-for="(timeline, index) in selectedTransaction.timeline"
                                :key="`${timeline.title}-${index}`">

                                <div class="flex items-start gap-4">

                                    <div class="flex flex-col items-center">

                                        <div
                                            :class="timelineIconClass(timeline.status)"
                                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl text-sm">

                                            <span x-text="timelineIcon(timeline.status)"></span>

                                        </div>

                                        <div
                                            x-show="index < selectedTransaction.timeline.length - 1"
                                            class="mt-2 h-12 w-px bg-white/10">
                                        </div>

                                    </div>

                                    <div class="min-w-0 pb-4">

                                        <h3
                                            x-text="timeline.title"
                                            class="font-black">
                                        </h3>

                                        <p
                                            x-text="timeline.description"
                                            class="mt-2 text-sm leading-relaxed text-gray-400">
                                        </p>

                                        <p
                                            x-text="timeline.time"
                                            class="mt-2 text-xs text-gray-500">
                                        </p>

                                    </div>

                                </div>

                            </template>

                        </div>

                    </article>

                    {{-- Actions --}}
                    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4 sm:p-5">

                        <h3 class="font-black text-yellow-300">
                            Transaction Actions
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-gray-300">
                            Gunakan tindakan berikut hanya setelah memeriksa status pembayaran dan provider.
                        </p>

                        <div class="mt-5 grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                            <button
                                type="button"
                                @click="retryTransaction(selectedTransaction)"
                                :disabled="!canRetry(selectedTransaction)"
                                class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                🔄 Retry Provider

                            </button>

                            <button
                                type="button"
                                @click="openCancelModal(selectedTransaction)"
                                :disabled="!canCancel(selectedTransaction)"
                                class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-5 py-3.5 text-sm font-bold text-yellow-300 transition hover:bg-yellow-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ⛔ Cancel Transaction

                            </button>

                            <button
                                type="button"
                                @click="openRefundModal(selectedTransaction)"
                                :disabled="!canRefund(selectedTransaction)"
                                class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-bold text-red-300 transition hover:bg-red-500/20 disabled:cursor-not-allowed disabled:opacity-40">

                                ↩️ Create Refund

                            </button>

                            <button
                                type="button"
                                @click="downloadInvoice(selectedTransaction)"
                                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                                📄 Download Invoice

                            </button>

                        </div>

                    </article>

                </div>

            </template>

        </div>

    </div>

    {{-- =========================================================
        CANCEL CONFIRMATION MODAL
    ========================================================== --}}
    <div
        id="cancelTransactionModal"
        class="fixed inset-0 z-110 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-yellow-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/10 text-2xl">
                    ⛔
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Cancel Transaction?
                </h2>

                <template x-if="selectedTransaction">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Transaksi berikut akan dibatalkan:
                        </p>

                        <article class="mt-4 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                            <h3
                                x-text="selectedTransaction.invoice"
                                class="wrap-break-word font-black text-yellow-300">
                            </h3>

                            <p
                                x-text="`${selectedTransaction.game} — ${selectedTransaction.product}`"
                                class="mt-2 text-sm leading-relaxed text-gray-300">
                            </p>

                        </article>

                        <div class="mt-5">

                            <label
                                for="cancel_reason"
                                class="block text-sm font-semibold text-gray-300">

                                Cancellation Reason *

                            </label>

                            <textarea
                                id="cancel_reason"
                                name="cancel_reason"
                                x-model="cancelReason"
                                rows="4"
                                placeholder="Tambahkan alasan pembatalan transaksi..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-yellow-500 focus:outline-none focus:ring-4 focus:ring-yellow-500/20">
                            </textarea>

                        </div>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('cancelTransactionModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="confirmCancelTransaction()"
                    class="rounded-2xl bg-yellow-600 px-5 py-3.5 text-sm font-bold transition hover:bg-yellow-700">

                    Confirm Cancellation

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        REFUND CONFIRMATION MODAL
    ========================================================== --}}
    <div
        id="refundTransactionModal"
        class="fixed inset-0 z-110 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-red-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/10 text-2xl">
                    ↩️
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Create Refund?
                </h2>

                <template x-if="selectedTransaction">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Refund hanya boleh dilakukan setelah memeriksa pembayaran dan memastikan transaksi provider gagal diproses.
                        </p>

                        <article class="mt-4 rounded-3xl border border-red-500/20 bg-red-500/10 p-4">

                            <h3
                                x-text="selectedTransaction.invoice"
                                class="wrap-break-word font-black text-red-300">
                            </h3>

                            <p
                                x-text="formatCurrency(selectedTransaction.amount)"
                                class="mt-2 text-lg font-black">
                            </p>

                        </article>

                        <div class="mt-5">

                            <label
                                for="refund_reason"
                                class="block text-sm font-semibold text-gray-300">

                                Refund Reason *

                            </label>

                            <textarea
                                id="refund_reason"
                                name="refund_reason"
                                x-model="refundReason"
                                rows="4"
                                placeholder="Tambahkan alasan refund..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">
                            </textarea>

                        </div>

                        <div class="mt-5">

                            <label
                                for="refund_confirmation"
                                class="block text-sm font-semibold text-gray-300">

                                Ketik REFUND untuk melanjutkan

                            </label>

                            <input
                                id="refund_confirmation"
                                name="refund_confirmation"
                                x-model="refundConfirmation"
                                type="text"
                                placeholder="REFUND"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500 transition focus:border-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20">

                        </div>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('refundTransactionModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="confirmRefundTransaction()"
                    class="rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700">

                    Confirm Refund

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function superadminTransactionManager(initialTransactions)
    {
        return {
            transactions:
                structuredClone(initialTransactions),

            selectedTransaction:
                null,

            cancelReason:
                '',

            refundReason:
                '',

            refundConfirmation:
                '',

            currentPage:
                1,

            perPage:
                5,

            filters: {
                search:
                    '',
                status:
                    'all',
                customerType:
                    'all',
                payment:
                    'all',
                game:
                    'all',
                dateFrom:
                    '',
                dateTo:
                    '',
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

            customerInitial(customer)
            {
                const words =
                    String(customer)
                        .trim()
                        .split(/\s+/)
                        .filter(Boolean);

                if (words.length === 0)
                {
                    return '?';
                }

                return words
                    .slice(0, 2)
                    .map((word) => {
                        return word.charAt(0);
                    })
                    .join('')
                    .toUpperCase();
            },

            filteredTransactions()
            {
                const keyword =
                    this.filters.search
                        .trim()
                        .toLowerCase();

                return this.transactions.filter((transaction) => {
                    const searchableContent = [
                        transaction.invoice,
                        transaction.customer,
                        transaction.email,
                        transaction.game,
                        transaction.product,
                        transaction.productCode,
                        transaction.targetId,
                        transaction.serverId,
                        transaction.payment,
                        transaction.paymentReference,
                        transaction.providerReference,
                    ]
                        .join(' ')
                        .toLowerCase();

                    const matchesSearch =
                        keyword === '' ||
                        searchableContent.includes(keyword);

                    const matchesStatus =
                        this.filters.status === 'all' ||
                        transaction.status === this.filters.status;

                    const matchesCustomerType =
                        this.filters.customerType === 'all' ||
                        transaction.customerType === this.filters.customerType;

                    const matchesPayment =
                        this.filters.payment === 'all' ||
                        transaction.paymentSlug === this.filters.payment;

                    const matchesGame =
                        this.filters.game === 'all' ||
                        transaction.gameSlug === this.filters.game;

                    const matchesDateFrom =
                        this.filters.dateFrom === '' ||
                        transaction.createdAtKey >= this.filters.dateFrom;

                    const matchesDateTo =
                        this.filters.dateTo === '' ||
                        transaction.createdAtKey <= this.filters.dateTo;

                    return (
                        matchesSearch &&
                        matchesStatus &&
                        matchesCustomerType &&
                        matchesPayment &&
                        matchesGame &&
                        matchesDateFrom &&
                        matchesDateTo
                    );
                });
            },

            paginatedTransactions()
            {
                const rows =
                    this.filteredTransactions();

                const start =
                    (this.currentPage - 1) *
                    this.perPage;

                const end =
                    start +
                    this.perPage;

                return rows.slice(
                    start,
                    end
                );
            },

            totalPages()
            {
                const pages =
                    Math.ceil(
                        this.filteredTransactions().length /
                        this.perPage
                    );

                return Math.max(
                    pages,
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
                    status:
                        'all',
                    customerType:
                        'all',
                    payment:
                        'all',
                    game:
                        'all',
                    dateFrom:
                        '',
                    dateTo:
                        '',
                };

                this.resetPagination();

                showToast(
                    'info',
                    'Filter transaksi berhasil direset.'
                );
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
                    cancelled:
                        'border-gray-500/20 bg-gray-500/10 text-gray-300',
                    refunded:
                        'border-blue-500/20 bg-blue-500/10 text-blue-300',
                };

                return (
                    classes[status] ??
                    classes.pending
                );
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

                return (
                    classes[type] ??
                    classes.guest
                );
            },

            timelineIconClass(status)
            {
                const classes = {
                    success:
                        'bg-green-500/20 text-green-300',
                    processing:
                        'bg-cyan-500/20 text-cyan-300',
                    pending:
                        'bg-yellow-500/20 text-yellow-300',
                    failed:
                        'bg-red-500/20 text-red-300',
                    cancelled:
                        'bg-gray-500/20 text-gray-300',
                    refunded:
                        'bg-blue-500/20 text-blue-300',
                };

                return (
                    classes[status] ??
                    classes.pending
                );
            },

            timelineIcon(status)
            {
                const icons = {
                    success:
                        '✅',
                    processing:
                        '⚙️',
                    pending:
                        '⏳',
                    failed:
                        '❌',
                    cancelled:
                        '⛔',
                    refunded:
                        '↩️',
                };

                return (
                    icons[status] ??
                    '🧾'
                );
            },

            openDetailModal(transaction)
            {
                this.selectedTransaction =
                    transaction;

                openModal(
                    'transactionDetailModal'
                );
            },

            canRetry(transaction)
            {
                if (!transaction)
                {
                    return false;
                }

                return [
                    'failed',
                    'processing',
                ].includes(
                    transaction.status
                );
            },

            canCancel(transaction)
            {
                if (!transaction)
                {
                    return false;
                }

                return [
                    'pending',
                    'processing',
                ].includes(
                    transaction.status
                );
            },

            canRefund(transaction)
            {
                if (!transaction)
                {
                    return false;
                }

                return (
                    transaction.paymentStatus ===
                    'settlement' &&
                    transaction.status ===
                    'failed'
                );
            },

            retryTransaction(transaction)
            {
                if (
                    !this.canRetry(transaction)
                )
                {
                    showToast(
                        'warning',
                        'Transaksi ini tidak dapat dijadwalkan ulang.'
                    );

                    return;
                }

                transaction.status =
                    'processing';

                transaction.statusLabel =
                    'Processing';

                transaction.providerStatus =
                    'processing';

                transaction.providerStatusLabel =
                    'Retrying';

                transaction.updatedAt =
                    'Baru saja';

                transaction.notes =
                    'Retry transaksi dijadwalkan melalui queue worker sebagai preview UI.';

                transaction.timeline.push({
                    title:
                        'Provider Retry Scheduled',
                    description:
                        'Pesanan dijadwalkan ulang melalui queue worker.',
                    time:
                        'Baru saja',
                    status:
                        'processing',
                });

                showToast(
                    'success',
                    `${transaction.invoice} dijadwalkan ulang sebagai preview UI.`
                );

                setTimeout(() => {
                    transaction.status =
                        'success';

                    transaction.statusLabel =
                        'Success';

                    transaction.providerStatus =
                        'success';

                    transaction.providerStatusLabel =
                        'Success';

                    transaction.updatedAt =
                        'Baru saja';

                    transaction.serialNumber =
                        `SN-RETRY-${Date.now()}`;

                    transaction.notes =
                        'Retry transaksi berhasil diproses sebagai preview UI.';

                    transaction.timeline.push({
                        title:
                            'Top Up Success After Retry',
                        description:
                            'Pesanan berhasil diproses setelah dijadwalkan ulang.',
                        time:
                            'Baru saja',
                        status:
                            'success',
                    });

                    showToast(
                        'success',
                        `${transaction.invoice} berhasil diproses setelah retry.`
                    );
                }, 1800);
            },

            openCancelModal(transaction)
            {
                if (
                    !this.canCancel(transaction)
                )
                {
                    showToast(
                        'warning',
                        'Transaksi ini tidak dapat dibatalkan.'
                    );

                    return;
                }

                this.selectedTransaction =
                    transaction;

                this.cancelReason =
                    '';

                openModal(
                    'cancelTransactionModal'
                );
            },

            confirmCancelTransaction()
            {
                if (
                    !this.selectedTransaction
                )
                {
                    return;
                }

                if (
                    this.cancelReason
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Cancellation reason wajib diisi.'
                    );

                    return;
                }

                const transaction =
                    this.selectedTransaction;

                transaction.status =
                    'cancelled';

                transaction.statusLabel =
                    'Cancelled';

                transaction.providerStatus =
                    'cancelled';

                transaction.providerStatusLabel =
                    'Cancelled';

                transaction.updatedAt =
                    'Baru saja';

                transaction.notes =
                    this.cancelReason
                        .trim();

                transaction.timeline.push({
                    title:
                        'Transaction Cancelled',
                    description:
                        this.cancelReason
                            .trim(),
                    time:
                        'Baru saja',
                    status:
                        'cancelled',
                });

                closeModal(
                    'cancelTransactionModal'
                );

                showToast(
                    'success',
                    `${transaction.invoice} berhasil dibatalkan sebagai preview UI.`
                );
            },

            openRefundModal(transaction)
            {
                if (
                    !this.canRefund(transaction)
                )
                {
                    showToast(
                        'warning',
                        'Refund hanya tersedia untuk pembayaran settlement dengan transaksi provider gagal.'
                    );

                    return;
                }

                this.selectedTransaction =
                    transaction;

                this.refundReason =
                    '';

                this.refundConfirmation =
                    '';

                openModal(
                    'refundTransactionModal'
                );
            },

            confirmRefundTransaction()
            {
                if (
                    !this.selectedTransaction
                )
                {
                    return;
                }

                if (
                    this.refundReason
                        .trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Refund reason wajib diisi.'
                    );

                    return;
                }

                if (
                    this.refundConfirmation
                        .trim()
                        .toUpperCase() !==
                    'REFUND'
                )
                {
                    showToast(
                        'warning',
                        'Ketik REFUND untuk melanjutkan.'
                    );

                    return;
                }

                const transaction =
                    this.selectedTransaction;

                transaction.status =
                    'refunded';

                transaction.statusLabel =
                    'Refunded';

                transaction.paymentStatus =
                    'refund';

                transaction.paymentStatusLabel =
                    'Refunded';

                transaction.updatedAt =
                    'Baru saja';

                transaction.notes =
                    this.refundReason
                        .trim();

                transaction.timeline.push({
                    title:
                        'Refund Created',
                    description:
                        this.refundReason
                            .trim(),
                    time:
                        'Baru saja',
                    status:
                        'refunded',
                });

                closeModal(
                    'refundTransactionModal'
                );

                showToast(
                    'success',
                    `${transaction.invoice} berhasil direfund sebagai preview UI.`
                );
            },

            refreshTransactions()
            {
                showToast(
                    'success',
                    'Data transaksi berhasil diperbarui sebagai preview UI.'
                );
            },

            exportTransactions()
            {
                showToast(
                    'success',
                    `${this.filteredTransactions().length} transaksi akan diexport setelah backend report terhubung.`
                );
            },

            downloadInvoice(transaction)
            {
                if (!transaction)
                {
                    return;
                }

                showToast(
                    'success',
                    `Invoice ${transaction.invoice} akan didownload setelah backend PDF terhubung.`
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
