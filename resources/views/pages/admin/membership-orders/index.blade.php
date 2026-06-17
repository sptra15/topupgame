@extends('layouts.admin')

@section('content')

{{-- ============================================================
    MEMBERSHIP ORDER PAYLOAD FOR ALPINE.JS
============================================================ --}}
<script
    id="membershipOrderData"
    type="application/json">
    @json(
        $membershipOrderData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

@php
    /**
     * Label status digunakan pada dropdown filter dan badge tabel.
     */
    $statusLabels = [
        \App\Models\MembershipOrder::STATUS_PENDING =>
            'Menunggu Pembayaran',

        \App\Models\MembershipOrder::STATUS_PAID =>
            'Pembayaran Berhasil',

        \App\Models\MembershipOrder::STATUS_EXPIRED =>
            'Kedaluwarsa',

        \App\Models\MembershipOrder::STATUS_CANCELLED =>
            'Dibatalkan',

        \App\Models\MembershipOrder::STATUS_FAILED =>
            'Gagal',

        \App\Models\MembershipOrder::STATUS_REFUNDED =>
            'Refund',
    ];

    /**
     * Class badge status untuk Tailwind.
     */
    $statusClasses = [
        \App\Models\MembershipOrder::STATUS_PENDING =>
            'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

        \App\Models\MembershipOrder::STATUS_PAID =>
            'border-green-500/20 bg-green-500/10 text-green-300',

        \App\Models\MembershipOrder::STATUS_EXPIRED =>
            'border-orange-500/20 bg-orange-500/10 text-orange-300',

        \App\Models\MembershipOrder::STATUS_CANCELLED =>
            'border-gray-500/20 bg-gray-500/10 text-gray-300',

        \App\Models\MembershipOrder::STATUS_FAILED =>
            'border-red-500/20 bg-red-500/10 text-red-300',

        \App\Models\MembershipOrder::STATUS_REFUNDED =>
            'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
    ];
@endphp

<section
    x-data="{
        detailOpen:
            false,

        membershipOrders:
            JSON.parse(
                document
                    .getElementById(
                        'membershipOrderData'
                    )
                    .textContent
            ),

        selectedOrder:
            null,

        openDetail(id) {
            const membershipOrder =
                this.membershipOrders[id];

            if (! membershipOrder) {
                showToast(
                    'error',
                    'Data order membership tidak ditemukan.'
                );

                return;
            }

            this.selectedOrder =
                membershipOrder;

            this.detailOpen =
                true;
        },

        closeDetail() {
            this.detailOpen =
                false;

            this.selectedOrder =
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
                        0
                }
            )
                .format(
                    Number(
                        value
                        ?? 0
                    )
                );
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Membership Monitoring
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Order Membership
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau seluruh invoice pembelian membership, status pembayaran
                Midtrans, customer pembeli, paket yang dipilih, dan masa aktif
                membership hasil transaksi.
            </p>

        </div>

        <div class="flex flex-col gap-3 min-[460px]:flex-row">

            <a
                href="{{ route('admin.membership-plans.index') }}"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-center text-sm font-black text-white transition hover:bg-white/10">

                💎 Kelola Paket

            </a>

            <a
                href="{{ route('admin.membership-orders.index') }}"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-center text-sm font-black text-white transition hover:bg-violet-700">

                🔄 Refresh Data

            </a>

        </div>

    </div>

    {{-- =========================================================
        INFORMATION NOTICE
    ========================================================== --}}
    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

        <div class="flex items-start gap-3">

            <div class="text-xl">
                ℹ️
            </div>

            <div>

                <h2 class="font-black text-cyan-200">
                    Aktivasi Membership Berjalan Otomatis
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-cyan-100/70">
                    Membership customer akan aktif setelah server menerima webhook
                    Midtrans yang valid. Halaman ini digunakan untuk monitoring.
                    Admin tidak perlu menyetujui pembelian membership secara manual.
                </p>

            </div>

        </div>

    </article>

    {{-- =========================================================
        PRIMARY STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-5">

        @foreach ([
            [
                'label' =>
                    'Total Order',

                'value' =>
                    $stats['total'],

                'icon' =>
                    '🧾',

                'class' =>
                    'text-violet-400',
            ],
            [
                'label' =>
                    'Menunggu Pembayaran',

                'value' =>
                    $stats['pending'],

                'icon' =>
                    '⏳',

                'class' =>
                    'text-yellow-400',
            ],
            [
                'label' =>
                    'Pembayaran Berhasil',

                'value' =>
                    $stats['paid'],

                'icon' =>
                    '✅',

                'class' =>
                    'text-green-400',
            ],
            [
                'label' =>
                    'Membership Aktif',

                'value' =>
                    $stats['active_membership_orders'],

                'icon' =>
                    '💎',

                'class' =>
                    'text-cyan-400',
            ],
            [
                'label' =>
                    'Pendapatan Membership',

                'value' =>
                    'Rp '
                    .number_format(
                        $stats['revenue'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '💰',

                'class' =>
                    'text-green-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="flex items-start justify-between gap-3">

                    <div class="text-2xl">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-600">
                        Live Data
                    </span>

                </div>

                <p class="mt-4 text-sm leading-relaxed text-gray-400">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 wrap-break-word text-2xl font-black {{ $stat['class'] }}">

                    {{ is_numeric(
                        $stat['value']
                    )
                        ? number_format(
                            $stat['value'],
                            0,
                            ',',
                            '.'
                        )
                        : $stat['value'] }}

                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        SECONDARY STATUS STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'label' =>
                    'Invoice Kedaluwarsa',

                'value' =>
                    $stats['expired'],

                'icon' =>
                    '⌛',

                'class' =>
                    'text-orange-400',
            ],
            [
                'label' =>
                    'Pembayaran Gagal',

                'value' =>
                    $stats['failed'],

                'icon' =>
                    '❌',

                'class' =>
                    'text-red-400',
            ],
            [
                'label' =>
                    'Dibatalkan',

                'value' =>
                    $stats['cancelled'],

                'icon' =>
                    '🚫',

                'class' =>
                    'text-gray-400',
            ],
            [
                'label' =>
                    'Refund',

                'value' =>
                    $stats['refunded'],

                'icon' =>
                    '💸',

                'class' =>
                    'text-cyan-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <p class="text-sm text-gray-400">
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
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('admin.membership-orders.index') }}"
        method="GET"
        class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-5">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_210px_190px_170px_170px]">

            {{-- =============================================
                SEARCH
            ============================================== --}}
            <div>

                <label
                    for="membership_order_search"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Cari Data

                </label>

                <input
                    id="membership_order_search"
                    name="search"
                    type="search"
                    value="{{ $keyword }}"
                    placeholder="Invoice, customer, email, paket, transaction ID..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

            </div>

            {{-- =============================================
                STATUS
            ============================================== --}}
            <div>

                <label
                    for="membership_order_status"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Status

                </label>

                <select
                    id="membership_order_status"
                    name="status"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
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
                    for="membership_order_payment_type"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Payment Type

                </label>

                <select
                    id="membership_order_payment_type"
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
                DATE FROM
            ============================================== --}}
            <div>

                <label
                    for="membership_order_date_from"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Dari Tanggal

                </label>

                <input
                    id="membership_order_date_from"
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
                    for="membership_order_date_to"
                    class="text-xs font-black uppercase tracking-widest text-gray-500">

                    Sampai Tanggal

                </label>

                <input
                    id="membership_order_date_to"
                    name="date_to"
                    type="date"
                    value="{{ $dateTo }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

        </div>

        <div class="mt-4 flex flex-col gap-3 min-[440px]:flex-row">

            <button
                type="submit"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                🔍 Terapkan Filter

            </button>

            <a
                href="{{ route('admin.membership-orders.index') }}"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-center text-sm font-black text-white transition hover:bg-white/10">

                Reset Filter

            </a>

        </div>

    </form>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Riwayat Pembelian Membership
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Gunakan tombol Detail untuk memeriksa informasi invoice dan aktivasi membership.
            </p>

        </header>

        <div class="responsive-scroll">

            <table class="w-full min-w-[1680px] text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Invoice
                        </th>

                        <th class="px-5 py-4">
                            Customer
                        </th>

                        <th class="px-5 py-4">
                            Paket
                        </th>

                        <th class="px-5 py-4">
                            Total
                        </th>

                        <th class="px-5 py-4">
                            Payment Type
                        </th>

                        <th class="px-5 py-4">
                            Status
                        </th>

                        <th class="px-5 py-4">
                            Dibuat
                        </th>

                        <th class="px-5 py-4">
                            Dibayar
                        </th>

                        <th class="px-5 py-4">
                            Masa Aktif Hasil Order
                        </th>

                        <th class="px-5 py-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($membershipOrders as $membershipOrder)

                        @php
                            /**
                             * Pending yang sudah melewati masa pembayaran
                             * ditampilkan sebagai expired secara visual.
                             */
                            $displayStatus =
                                (
                                    $membershipOrder->status
                                    ===
                                    \App\Models\MembershipOrder::STATUS_PENDING
                                    &&
                                    $membershipOrder
                                        ->expires_at
                                        ?->isPast()
                                )
                                    ? \App\Models\MembershipOrder::STATUS_EXPIRED
                                    : $membershipOrder->status;

                            $displayStatusClass =
                                $statusClasses[
                                    $displayStatus
                                ]
                                ?? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300';

                            $displayStatusLabel =
                                $statusLabels[
                                    $displayStatus
                                ]
                                ?? ucfirst(
                                    $displayStatus
                                );
                        @endphp

                        <tr class="transition hover:bg-white/5">

                            {{-- =================================
                                INVOICE
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div>

                                    <p class="max-w-[240px] wrap-break-word text-sm font-black text-violet-300">

                                        {{ $membershipOrder->invoice_code }}

                                    </p>

                                    <p class="mt-1 max-w-[240px] truncate text-xs text-gray-600">

                                        {{ $membershipOrder->midtrans_transaction_id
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

                                        <p class="max-w-[220px] truncate text-sm font-black text-white">

                                            {{ $membershipOrder->user?->name
                                                ?? 'Customer tidak ditemukan' }}

                                        </p>

                                        <p class="mt-1 max-w-[240px] truncate text-xs text-gray-500">

                                            {{ $membershipOrder->user?->email
                                                ?? '-' }}

                                        </p>

                                    </div>

                                </div>

                            </td>

                            {{-- =================================
                                PLAN
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div>

                                    <p class="max-w-[220px] truncate text-sm font-black text-white">

                                        {{ $membershipOrder->plan?->name
                                            ?? 'Paket tidak ditemukan' }}

                                    </p>

                                    <p class="mt-1 text-xs font-bold text-cyan-300">

                                        {{ $membershipOrder->plan
                                            ? $membershipOrder
                                                ->plan
                                                ->durationLabel()
                                            : '-' }}

                                    </p>

                                </div>

                            </td>

                            {{-- =================================
                                AMOUNT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-green-400">

                                    {{ $membershipOrder->amountLabel() }}

                                </p>

                            </td>

                            {{-- =================================
                                PAYMENT TYPE
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="rounded-full border border-blue-500/20 bg-blue-500/10 px-3 py-1.5 text-xs font-black text-blue-300">

                                    {{ $membershipOrder->payment_type
                                        ? str(
                                            $membershipOrder
                                                ->payment_type
                                        )
                                            ->replace(
                                                '_',
                                                ' '
                                            )
                                            ->title()
                                        : 'Belum Dipilih' }}

                                </span>

                            </td>

                            {{-- =================================
                                STATUS
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1.5 text-[11px] font-black {{ $displayStatusClass }}">

                                    {{ strtoupper(
                                        $displayStatusLabel
                                    ) }}

                                </span>

                            </td>

                            {{-- =================================
                                CREATED AT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-xs font-bold text-gray-300">

                                    {{ $membershipOrder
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

                                <p class="text-xs font-bold text-gray-300">

                                    {{ $membershipOrder->paid_at
                                        ? $membershipOrder
                                            ->paid_at
                                            ->format(
                                                'd M Y, H:i'
                                            )
                                        : '-' }}

                                </p>

                            </td>

                            {{-- =================================
                                MEMBERSHIP EXPIRES AT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-xs font-bold {{ $membershipOrder->membership_expires_at
                                    ? 'text-yellow-300'
                                    : 'text-gray-500' }}">

                                    {{ $membershipOrder->membership_expires_at
                                        ? $membershipOrder
                                            ->membership_expires_at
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
                                            {{ $membershipOrder->id }}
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
                                class="px-5 py-12 text-center">

                                <div class="text-4xl">
                                    🧾
                                </div>

                                <h3 class="mt-4 text-lg font-black text-white">
                                    Order Membership Tidak Ditemukan
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Belum ada order membership atau tidak ada data yang sesuai dengan filter.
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
    @if ($membershipOrders->hasPages())

        <div>
            {{ $membershipOrders->links() }}
        </div>

    @endif

    {{-- =========================================================
        DETAIL ORDER MODAL
    ========================================================== --}}
    <div
        x-show="detailOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <section
            @click.outside="closeDetail()"
            class="my-auto w-full max-w-5xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- =================================================
                MODAL HEADER
            ================================================== --}}
            <header class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Membership Invoice Detail
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Detail Order Membership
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
                x-show="selectedOrder"
                class="max-h-[76vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                {{-- =============================================
                    STATUS HERO
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                        <div>

                            <p class="text-xs font-black uppercase tracking-widest text-gray-500">
                                Invoice
                            </p>

                            <p
                                x-text="selectedOrder?.invoice_code ?? '-'"
                                class="mt-2 wrap-break-word text-xl font-black text-violet-300">
                            </p>

                        </div>

                        <span
                            x-text="selectedOrder?.status_label ?? '-'"
                            :class="selectedOrder?.status_class ?? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'"
                            class="w-fit rounded-full border px-4 py-2 text-xs font-black uppercase">
                        </span>

                    </div>

                </article>

                {{-- =============================================
                    CUSTOMER AND PACKAGE
                ============================================== --}}
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <p class="text-xs font-black uppercase tracking-widest text-cyan-300">
                            Customer
                        </p>

                        <div class="mt-4 space-y-4">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Nama Customer
                                </p>

                                <p
                                    x-text="selectedOrder?.customer?.name ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-white">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Email
                                </p>

                                <p
                                    x-text="selectedOrder?.customer?.email ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-white">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Status Membership Akun Saat Ini
                                </p>

                                <p
                                    x-text="selectedOrder?.customer?.membership_status ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-yellow-300">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Membership Akun Aktif Sampai
                                </p>

                                <p
                                    x-text="selectedOrder?.customer?.member_expires_at ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-yellow-300">
                                </p>

                            </div>

                        </div>

                    </article>

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <p class="text-xs font-black uppercase tracking-widest text-violet-300">
                            Membership Plan
                        </p>

                        <div class="mt-4 space-y-4">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Nama Paket
                                </p>

                                <p
                                    x-text="selectedOrder?.plan?.name ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-white">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Slug Paket
                                </p>

                                <p
                                    x-text="selectedOrder?.plan?.slug ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-violet-300">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Durasi Paket
                                </p>

                                <p
                                    x-text="selectedOrder?.plan?.duration_label ?? '-'"
                                    class="mt-1 wrap-break-word text-sm font-black text-cyan-300">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Total Pembayaran
                                </p>

                                <p
                                    x-text="selectedOrder?.amount_label ?? '-'"
                                    class="mt-1 wrap-break-word text-lg font-black text-green-400">
                                </p>

                            </div>

                        </div>

                    </article>

                </div>

                {{-- =============================================
                    PAYMENT INFORMATION
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <p class="text-xs font-black uppercase tracking-widest text-green-300">
                        Midtrans Payment Information
                    </p>

                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Payment Type
                            </p>

                            <p
                                x-text="selectedOrder?.payment_type ?? '-'"
                                class="mt-2 wrap-break-word text-sm font-black text-white">
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Midtrans Transaction ID
                            </p>

                            <p
                                x-text="selectedOrder?.midtrans_transaction_id ?? '-'"
                                class="mt-2 wrap-break-word text-sm font-black text-white">
                            </p>

                        </div>

                    </div>

                    <template x-if="selectedOrder?.payment_url">

                        <a
                            :href="selectedOrder.payment_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 inline-flex rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">

                            Buka Payment URL ↗

                        </a>

                    </template>

                </article>

                {{-- =============================================
                    TIMELINE
                ============================================== --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <p class="text-xs font-black uppercase tracking-widest text-yellow-300">
                        Timeline
                    </p>

                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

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
                                    'Membership Diaktifkan',

                                'field' =>
                                    'activated_at',

                                'icon' =>
                                    '✅',
                            ],
                            [
                                'label' =>
                                    'Aktif Sampai Hasil Order',

                                'field' =>
                                    'membership_expires_at',

                                'icon' =>
                                    '💎',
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
                                    x-text="selectedOrder?.{{ $timeline['field'] }} ?? '-'"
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

@endsections
