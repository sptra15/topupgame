@extends('layouts.admin')

@section('content')

{{-- ============================================================
    WALLET DEPOSIT PAYLOAD FOR ALPINE.JS
============================================================ --}}
<script
    id="walletDepositData"
    type="application/json">
    @json(
        $walletDepositData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

@php
    /**
     * Label status untuk dropdown filter.
     */
    $statusLabels = [
        \App\Models\WalletDeposit::STATUS_PENDING =>
            'Menunggu Pembayaran',

        \App\Models\WalletDeposit::STATUS_PAID =>
            'Deposit Berhasil',

        \App\Models\WalletDeposit::STATUS_EXPIRED =>
            'Invoice Kedaluwarsa',

        \App\Models\WalletDeposit::STATUS_CANCELLED =>
            'Dibatalkan',

        \App\Models\WalletDeposit::STATUS_FAILED =>
            'Gagal',

        \App\Models\WalletDeposit::STATUS_REFUNDED =>
            'Refund',
    ];
@endphp

<section
    x-data="{
        detailOpen:
            false,

        selectedDeposit:
            null,

        walletDeposits:
            JSON.parse(
                document
                    .getElementById(
                        'walletDepositData'
                    )
                    .textContent
            ),

        openDetail(id) {
            const deposit =
                this.walletDeposits[id];

            if (! deposit) {
                this.notify(
                    'error',
                    'Data Tidak Ditemukan',
                    'Invoice deposit wallet tidak ditemukan.'
                );

                return;
            }

            this.selectedDeposit =
                deposit;

            this.detailOpen =
                true;
        },

        closeDetail() {
            this.detailOpen =
                false;

            this.selectedDeposit =
                null;
        },

        formatRupiah(value) {
            return new Intl.NumberFormat(
                'id-ID',
                {
                    style:
                        'currency',

                    currency:
                        'IDR',

                    minimumFractionDigits:
                        0,

                    maximumFractionDigits:
                        0
                }
            )
                .format(
                    Number(
                        value
                        ?? 0
                    )
                );
        },

        notify(
            icon,
            title,
            text
        ) {
            if (
                window.Swal
                &&
                typeof window.Swal.fire
                ===
                'function'
            ) {
                window.Swal.fire({
                    icon:
                        icon,

                    title:
                        title,

                    text:
                        text,

                    confirmButtonText:
                        'Oke',

                    background:
                        '#0f172a',

                    color:
                        '#ffffff',

                    confirmButtonColor:
                        '#7c3aed'
                });

                return;
            }

            if (
                typeof window.showToast
                ===
                'function'
            ) {
                window.showToast(
                    icon === 'error'
                        ? 'error'
                        : 'info',

                    `${title}: ${text}`
                );

                return;
            }

            window.alert(
                `${title}\n\n${text}`
            );
        }
    }"
    @keydown.escape.window="closeDetail()"
    class="space-y-6">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Wallet Deposit Monitoring
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Deposit Wallet
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau seluruh invoice deposit saldo customer melalui Midtrans,
                status pembayaran, hasil kredit saldo, dan kasus refund yang
                membutuhkan audit manual.
            </p>

        </div>

        <a
            href="{{ route('admin.wallet-deposits.index') }}"
            class="rounded-2xl bg-violet-600 px-5 py-3.5 text-center text-sm font-black text-white transition hover:bg-violet-700">

            🔄 Refresh Data

        </a>

    </div>

    {{-- =========================================================
        IMPORTANT AUDIT NOTICE
    ========================================================== --}}
    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

        <div class="flex items-start gap-3">

            <div class="text-xl">
                ℹ️
            </div>

            <div>

                <h2 class="font-black text-cyan-200">
                    Kredit Saldo Berjalan Otomatis
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-cyan-100/70">
                    Saldo customer hanya ditambahkan setelah webhook Midtrans
                    memiliki signature valid dan nominalnya sesuai invoice lokal.
                    Gunakan halaman ini untuk monitoring dan audit. Jangan
                    menambahkan saldo secara manual tanpa memeriksa mutasi wallet.
                </p>

            </div>

        </div>

    </article>

    {{-- =========================================================
        CRITICAL AUDIT WARNING
    ========================================================== --}}
    @if (
        $statistics['paid_not_credited']
        >
        0
    )

        <article class="rounded-3xl border border-red-500/30 bg-red-500/10 p-5">

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <div class="flex items-start gap-3">

                    <div class="text-xl">
                        🚨
                    </div>

                    <div>

                        <h2 class="font-black text-red-200">
                            Ditemukan Pembayaran yang Belum Dikreditkan
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-red-100/70">

                            Terdapat
                            <span class="font-black text-red-100">

                                {{ number_format(
                                    $statistics['paid_not_credited'],
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>
                            invoice berstatus paid tetapi saldo customer belum
                            memiliki mutasi wallet lengkap. Periksa log aplikasi
                            sebelum melakukan tindakan manual.

                        </p>

                    </div>

                </div>

                <a
                    href="{{ route(
                        'admin.wallet-deposits.index',
                        [
                            'status' =>
                                \App\Models\WalletDeposit::STATUS_PAID,

                            'credit_status' =>
                                'not_credited',
                        ]
                    ) }}"
                    class="shrink-0 rounded-2xl border border-red-500/30 bg-red-500/20 px-5 py-3 text-center text-sm font-black text-red-100 transition hover:bg-red-500/30">

                    Periksa Invoice →

                </a>

            </div>

        </article>

    @endif

    {{-- =========================================================
        REFUND AUDIT WARNING
    ========================================================== --}}
    @if (
        $statistics['refunded']
        >
        0
    )

        <article class="rounded-3xl border border-orange-500/30 bg-orange-500/10 p-5">

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <div class="flex items-start gap-3">

                    <div class="text-xl">
                        💸
                    </div>

                    <div>

                        <h2 class="font-black text-orange-200">
                            Refund Deposit Membutuhkan Audit Manual
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-orange-100/70">

                            Terdapat
                            <span class="font-black text-orange-100">

                                {{ number_format(
                                    $statistics['refunded'],
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>
                            invoice refund. Saldo customer tidak dikurangi
                            otomatis karena mungkin sudah digunakan untuk
                            transaksi lain.

                        </p>

                    </div>

                </div>

                <a
                    href="{{ route(
                        'admin.wallet-deposits.index',
                        [
                            'status' =>
                                \App\Models\WalletDeposit::STATUS_REFUNDED,
                        ]
                    ) }}"
                    class="shrink-0 rounded-2xl border border-orange-500/30 bg-orange-500/20 px-5 py-3 text-center text-sm font-black text-orange-100 transition hover:bg-orange-500/30">

                    Audit Refund →

                </a>

            </div>

        </article>

    @endif

    {{-- =========================================================
        PRIMARY STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 xl:grid-cols-5">

        @foreach ([
            [
                'label' =>
                    'Total Invoice',

                'value' =>
                    number_format(
                        $statistics['total'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '🧾',

                'class' =>
                    'text-violet-300',
            ],
            [
                'label' =>
                    'Menunggu Pembayaran',

                'value' =>
                    number_format(
                        $statistics['pending'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '⏳',

                'class' =>
                    'text-yellow-300',
            ],
            [
                'label' =>
                    'Deposit Berhasil',

                'value' =>
                    number_format(
                        $statistics['paid'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '✅',

                'class' =>
                    'text-green-300',
            ],
            [
                'label' =>
                    'Saldo Sudah Masuk',

                'value' =>
                    number_format(
                        $statistics['credited_count'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '💰',

                'class' =>
                    'text-cyan-300',
            ],
            [
                'label' =>
                    'Total Saldo Dikreditkan',

                'value' =>
                    'Rp '
                    .number_format(
                        $statistics['credited_total'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '💎',

                'class' =>
                    'text-green-300',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="flex items-start justify-between gap-3">

                    <div class="text-2xl">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="text-2xs font-black uppercase tracking-widest text-gray-600">
                        Live Data
                    </span>

                </div>

                <p class="mt-4 text-sm leading-relaxed text-gray-400">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 wrap-break-word text-2xl font-black {{ $stat['class'] }}">
                    {{ $stat['value'] }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        SECONDARY STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'label' =>
                    'Invoice Kedaluwarsa',

                'value' =>
                    $statistics['expired'],

                'icon' =>
                    '⌛',

                'class' =>
                    'text-orange-300',
            ],
            [
                'label' =>
                    'Pembayaran Dibatalkan',

                'value' =>
                    $statistics['cancelled'],

                'icon' =>
                    '🚫',

                'class' =>
                    'text-gray-300',
            ],
            [
                'label' =>
                    'Pembayaran Gagal',

                'value' =>
                    $statistics['failed'],

                'icon' =>
                    '❌',

                'class' =>
                    'text-red-300',
            ],
            [
                'label' =>
                    'Refund Perlu Audit',

                'value' =>
                    $statistics['refunded'],

                'icon' =>
                    '💸',

                'class' =>
                    'text-cyan-300',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <p class="text-sm leading-relaxed text-gray-400">
                            {{ $stat['label'] }}
                        </p>

                        <p class="mt-2 text-2xl font-black {{ $stat['class'] }}">

                            {{ number_format(
                                $stat['value'],
                                0,
                                ',',
                                '.'
                            ) }}

                        </p>

                    </div>

                    <div class="text-2xl">
                        {{ $stat['icon'] }}
                    </div>

                </div>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER PANEL
    ========================================================== --}}
    <form
        action="{{ route('admin.wallet-deposits.index') }}"
        method="GET"
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-5">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_190px_190px_165px_165px]">

            {{-- =============================================
                SEARCH
            ============================================== --}}
            <div>

                <label
                    for="wallet_deposit_search"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Cari Invoice atau Customer

                </label>

                <input
                    id="wallet_deposit_search"
                    name="search"
                    type="search"
                    value="{{ $keyword }}"
                    placeholder="Invoice, nama, email, transaction ID..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

            </div>

            {{-- =============================================
                STATUS
            ============================================== --}}
            <div>

                <label
                    for="wallet_deposit_status"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Status Invoice

                </label>

                <select
                    id="wallet_deposit_status"
                    name="status"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="all">
                        Semua Status
                    </option>

                    @foreach ($availableStatuses as $availableStatus)

                        <option
                            value="{{ $availableStatus }}"
                            @selected(
                                $selectedStatus
                                ===
                                $availableStatus
                            )>

                            {{ $statusLabels[
                                $availableStatus
                            ]
                                ?? ucfirst(
                                    $availableStatus
                                ) }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- =============================================
                PAYMENT TYPE
            ============================================== --}}
            <div>

                <label
                    for="wallet_deposit_payment_type"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Payment Type

                </label>

                <select
                    id="wallet_deposit_payment_type"
                    name="payment_type"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Metode
                    </option>

                    @foreach ($paymentTypes as $paymentType)

                        <option
                            value="{{ $paymentType }}"
                            @selected(
                                $selectedPaymentType
                                ===
                                $paymentType
                            )>

                            {{ str(
                                $paymentType
                            )
                                ->replace(
                                    '_',
                                    ' '
                                )
                                ->title() }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- =============================================
                CREDIT STATUS
            ============================================== --}}
            <div>

                <label
                    for="wallet_deposit_credit_status"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Kredit Saldo

                </label>

                <select
                    id="wallet_deposit_credit_status"
                    name="credit_status"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option
                        value="all"
                        @selected(
                            $selectedCreditStatus
                            ===
                            'all'
                        )>

                        Semua Kondisi

                    </option>

                    <option
                        value="credited"
                        @selected(
                            $selectedCreditStatus
                            ===
                            'credited'
                        )>

                        Saldo Sudah Masuk

                    </option>

                    <option
                        value="not_credited"
                        @selected(
                            $selectedCreditStatus
                            ===
                            'not_credited'
                        )>

                        Saldo Belum Masuk

                    </option>

                </select>

            </div>

            {{-- =============================================
                DATE FROM
            ============================================== --}}
            <div>

                <label
                    for="wallet_deposit_date_from"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Dari Tanggal

                </label>

                <input
                    id="wallet_deposit_date_from"
                    name="date_from"
                    type="date"
                    value="{{ $dateFrom }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

            {{-- =============================================
                DATE TO
            ============================================== --}}
            <div>

                <label
                    for="wallet_deposit_date_to"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Sampai Tanggal

                </label>

                <input
                    id="wallet_deposit_date_to"
                    name="date_to"
                    type="date"
                    value="{{ $dateTo }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

        </div>

        <div class="mt-4 flex flex-col gap-3 min-[420px]:flex-row">

            <button
                type="submit"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                🔍 Terapkan Filter

            </button>

            <a
                href="{{ route('admin.wallet-deposits.index') }}"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-center text-sm font-black text-white transition hover:bg-white/10">

                Reset Filter

            </a>

        </div>

    </form>

    {{-- =========================================================
        WALLET DEPOSIT TABLE
    ========================================================== --}}
    <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Daftar Invoice Deposit Wallet
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Gunakan tombol Detail untuk memeriksa status gateway, customer,
                hasil kredit saldo, dan timeline invoice.
            </p>

        </header>

        <div class="responsive-scroll">

            <table class="w-full min-w-445 text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Invoice
                        </th>

                        <th class="px-5 py-4">
                            Customer
                        </th>

                        <th class="px-5 py-4">
                            Nominal
                        </th>

                        <th class="px-5 py-4">
                            Payment Type
                        </th>

                        <th class="px-5 py-4">
                            Status Invoice
                        </th>

                        <th class="px-5 py-4">
                            Kredit Saldo
                        </th>

                        <th class="px-5 py-4">
                            Dibuat
                        </th>

                        <th class="px-5 py-4">
                            Dibayar
                        </th>

                        <th class="px-5 py-4">
                            Saldo Masuk
                        </th>

                        <th class="px-5 py-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($walletDeposits as $walletDeposit)

                        <tr class="transition hover:bg-white/5">

                            {{-- =================================
                                INVOICE
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div>

                                    <p class="max-w-62.5 wrap-break-word text-sm font-black text-violet-300">

                                        {{ $walletDeposit->invoice_code }}

                                    </p>

                                    <p class="mt-1 max-w-62.5 truncate text-xs text-gray-600">

                                        {{ $walletDeposit->midtrans_transaction_id
                                            ?: 'Transaction ID belum tersedia' }}

                                    </p>

                                </div>

                            </td>

                            {{-- =================================
                                CUSTOMER
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex items-start gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-cyan-500/20 bg-cyan-500/10 text-lg">
                                        👤
                                    </div>

                                    <div class="min-w-0">

                                        <p class="max-w-55 truncate text-sm font-black text-white">

                                            {{ $walletDeposit->user?->name
                                                ?? 'Customer tidak ditemukan' }}

                                        </p>

                                        <p class="mt-1 max-w-60 truncate text-xs text-gray-500">

                                            {{ $walletDeposit->user?->email
                                                ?? '-' }}

                                        </p>

                                    </div>

                                </div>

                            </td>

                            {{-- =================================
                                AMOUNT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-green-300">

                                    {{ $walletDeposit->amountLabel() }}

                                </p>

                            </td>

                            {{-- =================================
                                PAYMENT TYPE
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="rounded-full border border-blue-500/20 bg-blue-500/10 px-3 py-1.5 text-xs font-black text-blue-300">

                                    {{ $walletDeposit->paymentTypeLabel() }}

                                </span>

                            </td>

                            {{-- =================================
                                INVOICE STATUS
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-[11px] font-black {{ $walletDeposit->statusClass() }}">

                                    <span>
                                        {{ $walletDeposit->statusIcon() }}
                                    </span>

                                    <span>
                                        {{ strtoupper(
                                            $walletDeposit->statusLabel()
                                        ) }}
                                    </span>

                                </span>

                            </td>

                            {{-- =================================
                                CREDIT STATUS
                            ================================== --}}
                            <td class="px-5 py-4">

                                @if (
                                    $walletDeposit->hasBeenCredited()
                                    &&
                                    $walletDeposit->wallet_transaction_id
                                )

                                    <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1.5 text-[11px] font-black text-green-300">

                                        ✅ SALDO SUDAH MASUK

                                    </span>

                                @else

                                    <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1.5 text-[11px] font-black text-yellow-300">

                                        ⏳ SALDO BELUM MASUK

                                    </span>

                                @endif

                            </td>

                            {{-- =================================
                                CREATED AT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-xs font-bold text-gray-300">

                                    {{ $walletDeposit
                                        ->created_at
                                        ->format(
                                            'd M Y, H:i'
                                        ) }}

                                </p>

                            </td>

                            {{-- =================================
                                PAID AT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-xs font-bold {{ $walletDeposit->paid_at
                                    ? 'text-green-300'
                                    : 'text-gray-500' }}">

                                    {{ $walletDeposit->paid_at
                                        ? $walletDeposit
                                            ->paid_at
                                            ->format(
                                                'd M Y, H:i'
                                            )
                                        : '-' }}

                                </p>

                            </td>

                            {{-- =================================
                                CREDITED AT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-xs font-bold {{ $walletDeposit->credited_at
                                    ? 'text-cyan-300'
                                    : 'text-gray-500' }}">

                                    {{ $walletDeposit->credited_at
                                        ? $walletDeposit
                                            ->credited_at
                                            ->format(
                                                'd M Y, H:i'
                                            )
                                        : '-' }}

                                </p>

                            </td>

                            {{-- =================================
                                ACTION
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end">

                                    <button
                                        type="button"
                                        @click="openDetail(
                                            {{ $walletDeposit->id }}
                                        )"
                                        class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-4 py-2.5 text-xs font-black text-violet-300 transition hover:bg-violet-500/20">

                                        Detail

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="10"
                                class="px-5 py-14 text-center">

                                <div class="text-4xl">
                                    💰
                                </div>

                                <h3 class="mt-4 text-lg font-black text-white">
                                    Invoice Deposit Tidak Ditemukan
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Belum ada invoice deposit wallet atau tidak
                                    terdapat data yang sesuai dengan filter.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </article>

    {{-- =========================================================
        PAGINATION
    ========================================================== --}}
    @if ($walletDeposits->hasPages())

        <div>
            {{ $walletDeposits->links() }}
        </div>

    @endif

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-show="detailOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <section
            @click.outside="closeDetail()"
            class="my-auto w-full max-w-6xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- =================================================
                MODAL HEADER
            ================================================== --}}
            <header class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Wallet Deposit Detail
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Detail Invoice Deposit
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeDetail()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-gray-300 transition hover:bg-white/10 hover:text-white">

                    ✕

                </button>

            </header>

            {{-- =================================================
                MODAL CONTENT
            ================================================== --}}
            <div
                x-show="selectedDeposit"
                class="max-h-[76vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                {{-- =============================================
                    STATUS HERO
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        <div>

                            <p class="text-xs font-black uppercase tracking-widest text-gray-500">
                                Invoice Deposit
                            </p>

                            <p
                                x-text="selectedDeposit?.invoice_code ?? '-'"
                                class="mt-2 wrap-break-word text-xl font-black text-violet-300">
                            </p>

                            <p
                                x-text="selectedDeposit?.amount_label ?? '-'"
                                class="mt-2 text-lg font-black text-green-300">
                            </p>

                        </div>

                        <div class="flex flex-wrap gap-2">

                            <span
                                x-text="`${selectedDeposit?.status_icon ?? ''} ${selectedDeposit?.status_label ?? '-'}`"
                                :class="selectedDeposit?.status_class ?? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'"
                                class="rounded-full border px-4 py-2 text-xs font-black uppercase">
                            </span>

                            <span
                                x-text="selectedDeposit?.credited_label ?? '-'"
                                :class="selectedDeposit?.credited_class ?? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'"
                                class="rounded-full border px-4 py-2 text-xs font-black uppercase">
                            </span>

                        </div>

                    </div>

                </article>

                {{-- =============================================
                    CUSTOMER AND PAYMENT
                ============================================== --}}
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                    {{-- =========================================
                        CUSTOMER
                    ========================================== --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <p class="text-xs font-black uppercase tracking-widest text-cyan-300">
                            Customer Information
                        </p>

                        <h3 class="mt-2 text-lg font-black text-white">
                            Informasi Customer
                        </h3>

                        <div class="mt-5 space-y-4">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Nama Customer
                                </p>

                                <p
                                    x-text="selectedDeposit?.customer?.name ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-white">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Email Customer
                                </p>

                                <p
                                    x-text="selectedDeposit?.customer?.email ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-white">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Saldo Wallet Customer Saat Ini
                                </p>

                                <p
                                    x-text="selectedDeposit?.customer?.wallet_balance_label ?? '-'"
                                    class="mt-1 wrap-break-word text-lg font-black text-green-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- =========================================
                        MIDTRANS INFORMATION
                    ========================================== --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <p class="text-xs font-black uppercase tracking-widest text-violet-300">
                            Midtrans Payment
                        </p>

                        <h3 class="mt-2 text-lg font-black text-white">
                            Informasi Pembayaran
                        </h3>

                        <div class="mt-5 space-y-4">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Payment Type
                                </p>

                                <p
                                    x-text="selectedDeposit?.payment_type ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-white">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Midtrans Transaction ID
                                </p>

                                <p
                                    x-text="selectedDeposit?.midtrans_transaction_id ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-white">
                                </p>

                            </div>

                            <template x-if="selectedDeposit?.payment_url">

                                <a
                                    :href="selectedDeposit.payment_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">

                                    ↗ Buka Payment URL

                                </a>

                            </template>

                        </div>

                    </article>

                </div>

                {{-- =============================================
                    WALLET MUTATION RESULT
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <p class="text-xs font-black uppercase tracking-widest text-green-300">
                        Wallet Mutation Result
                    </p>

                    <h3 class="mt-2 text-lg font-black text-white">
                        Hasil Kredit Saldo
                    </h3>

                    <template x-if="selectedDeposit?.wallet_transaction">

                        <div class="mt-5">

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Jenis Mutasi
                                    </p>

                                    <p
                                        x-text="selectedDeposit?.wallet_transaction?.type_label ?? '-'"
                                        class="mt-2 wrap-break-word text-sm font-black text-green-300">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Nominal Mutasi
                                    </p>

                                    <p
                                        x-text="selectedDeposit?.wallet_transaction?.amount_label ?? '-'"
                                        class="mt-2 wrap-break-word text-sm font-black text-green-300">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Saldo Sebelum
                                    </p>

                                    <p
                                        x-text="selectedDeposit?.wallet_transaction?.balance_before_label ?? '-'"
                                        class="mt-2 wrap-break-word text-sm font-black text-gray-200">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Saldo Setelah
                                    </p>

                                    <p
                                        x-text="selectedDeposit?.wallet_transaction?.balance_after_label ?? '-'"
                                        class="mt-2 wrap-break-word text-sm font-black text-cyan-300">
                                    </p>

                                </div>

                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">

                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Deskripsi Mutasi
                                    </p>

                                    <p
                                        x-text="selectedDeposit?.wallet_transaction?.description ?? '-'"
                                        class="mt-2 wrap-break-word text-sm font-black leading-relaxed text-white">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                    <p class="text-xs text-gray-500">
                                        Referensi Mutasi
                                    </p>

                                    <p
                                        x-text="`${selectedDeposit?.wallet_transaction?.reference_type ?? '-'} • ${selectedDeposit?.wallet_transaction?.reference_id ?? '-'}`"
                                        class="mt-2 wrap-break-word text-sm font-black text-violet-300">
                                    </p>

                                </div>

                            </div>

                        </div>

                    </template>

                    <template x-if="! selectedDeposit?.wallet_transaction">

                        <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                            <p class="text-sm font-black text-yellow-200">
                                ⏳ Mutasi saldo belum tersedia
                            </p>

                            <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">
                                Invoice belum menghasilkan mutasi wallet. Jika
                                status invoice sudah paid, periksa log aplikasi
                                dan proses webhook Midtrans.
                            </p>

                        </div>

                    </template>

                </article>

                {{-- =============================================
                    REFUND NOTICE
                ============================================== --}}
                <template
                    x-if="selectedDeposit?.status === 'refunded'">

                    <article class="rounded-3xl border border-orange-500/30 bg-orange-500/10 p-5">

                        <div class="flex items-start gap-3">

                            <div class="text-xl">
                                💸
                            </div>

                            <div>

                                <h3 class="font-black text-orange-200">
                                    Refund Membutuhkan Audit Manual
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-orange-100/70">
                                    Jangan langsung mengurangi saldo customer.
                                    Periksa apakah saldo hasil deposit sudah
                                    digunakan pada transaksi lain sebelum
                                    mengambil tindakan koreksi.
                                </p>

                            </div>

                        </div>

                    </article>

                </template>

                {{-- =============================================
                    TIMELINE
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <p class="text-xs font-black uppercase tracking-widest text-yellow-300">
                        Deposit Timeline
                    </p>

                    <h3 class="mt-2 text-lg font-black text-white">
                        Timeline Invoice
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

                        @foreach ([
                            [
                                'label' =>
                                    'Invoice Dibuat',

                                'field' =>
                                    'created_at',

                                'icon' =>
                                    '🧾',
                            ],
                            [
                                'label' =>
                                    'Batas Pembayaran',

                                'field' =>
                                    'expires_at',

                                'icon' =>
                                    '⌛',
                            ],
                            [
                                'label' =>
                                    'Pembayaran Diterima',

                                'field' =>
                                    'paid_at',

                                'icon' =>
                                    '💳',
                            ],
                            [
                                'label' =>
                                    'Saldo Dikreditkan',

                                'field' =>
                                    'credited_at',

                                'icon' =>
                                    '💰',
                            ],
                            [
                                'label' =>
                                    'Data Terakhir Diperbarui',

                                'field' =>
                                    'updated_at',

                                'icon' =>
                                    '🔄',
                            ],
                        ] as $timeline)

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <div class="text-lg">
                                    {{ $timeline['icon'] }}
                                </div>

                                <p class="mt-3 text-xs text-gray-500">
                                    {{ $timeline['label'] }}
                                </p>

                                <p
                                    x-text="selectedDeposit?.{{ $timeline['field'] }} ?? '-'"
                                    class="mt-2 wrap-break-word text-sm font-black text-gray-200">
                                </p>

                            </div>

                        @endforeach

                    </div>

                </article>

            </div>

            {{-- =================================================
                MODAL FOOTER
            ================================================== --}}
            <footer class="flex justify-end border-t border-white/10 px-5 py-5 sm:px-7">

                <button
                    type="button"
                    @click="closeDetail()"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-black text-white transition hover:bg-white/10">

                    Tutup Detail

                </button>

            </footer>

        </section>

    </div>

</section>

@endsection
