@extends('layouts.admin')

@section('content')

<script
    id="adminTransactionData"
    type="application/json">
    @json(
        $transactionData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<section
    x-data="{
        detailOpen: false,
        statusOpen: false,

        transactionItems: JSON.parse(
            document
                .getElementById('adminTransactionData')
                .textContent
        ),

        selectedTransaction: null,

        statusAction: '',
        syncMidtransAction: '',

        statusForm: {
            status: 'pending',
            message: ''
        },

        openDetail(transactionId) {
            const transaction =
                this.transactionItems[transactionId];

            if (! transaction) {
                showToast(
                    'error',
                    'Data transaksi tidak ditemukan.'
                );

                return;
            }

            this.selectedTransaction = transaction;

            this.syncMidtransAction =
                transaction.midtrans_sync_url ?? '';

            this.detailOpen = true;
        },

        openStatusUpdate(transactionId) {
            const transaction =
                this.transactionItems[transactionId];

            if (! transaction) {
                showToast(
                    'error',
                    'Data transaksi tidak ditemukan.'
                );

                return;
            }

            this.selectedTransaction = transaction;

            this.statusAction =
                transaction.status_update_url;

            this.statusForm = {
                status: transaction.status,
                message: ''
            };

            this.statusOpen = true;
        },

        closeDetail() {
            this.detailOpen = false;

            this.syncMidtransAction = '';

            this.selectedTransaction = null;
        },

        closeStatusUpdate() {
            this.statusOpen = false;

            this.statusAction = '';

            this.statusForm = {
                status: 'pending',
                message: ''
            };
        },

        formatRupiah(value) {
            return new Intl.NumberFormat(
                'id-ID',
                {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }
            ).format(
                Number(value ?? 0)
            );
        },

        statusLabel(status) {
            const labels = {
                pending: 'Pending Payment',
                paid: 'Payment Received',
                processing: 'Processing',
                success: 'Success',
                failed: 'Failed',
                expired: 'Expired',
                cancelled: 'Cancelled',
                refunded: 'Refunded'
            };

            return labels[status] ?? status;
        },

        statusClass(status) {
            const classes = {
                pending: 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                paid: 'border-blue-500/20 bg-blue-500/10 text-blue-300',
                processing: 'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                success: 'border-green-500/20 bg-green-500/10 text-green-300',
                failed: 'border-red-500/20 bg-red-500/10 text-red-300',
                expired: 'border-orange-500/20 bg-orange-500/10 text-orange-300',
                cancelled: 'border-gray-500/20 bg-gray-500/10 text-gray-300',
                refunded: 'border-violet-500/20 bg-violet-500/10 text-violet-300'
            };

            return classes[status]
                ?? 'border-white/10 bg-white/5 text-gray-300';
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Order Management
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Transactions
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau invoice, payment record, status top up, data customer, serta histori perubahan transaksi.
            </p>

        </div>

        <a
            href="{{ route('transaction.check') }}"
            target="_blank"
            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">

            🔍 Buka Cek Transaksi Publik

        </a>

    </div>

    {{-- =========================================================
        FEEDBACK
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-2xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-200">
            ✅ {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-200">
            ⚠️ {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

            <p class="font-black text-red-200">
                ⚠️ Periksa kembali form:
            </p>

            <ul class="mt-2 space-y-1 text-sm text-red-100">

                @foreach ($errors->all() as $error)

                    <li>
                        • {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-6">

        @foreach([
            [
                'label' => 'Total',
                'value' => $stats['total'],
                'icon' => '🧾',
                'class' => 'text-violet-400',
                'prefix' => '',
            ],
            [
                'label' => 'Pending',
                'value' => $stats['pending'],
                'icon' => '⏳',
                'class' => 'text-yellow-400',
                'prefix' => '',
            ],
            [
                'label' => 'Processing',
                'value' => $stats['processing'],
                'icon' => '⚙️',
                'class' => 'text-cyan-400',
                'prefix' => '',
            ],
            [
                'label' => 'Success',
                'value' => $stats['success'],
                'icon' => '✅',
                'class' => 'text-green-400',
                'prefix' => '',
            ],
            [
                'label' => 'Failed',
                'value' => $stats['failed'],
                'icon' => '❌',
                'class' => 'text-red-400',
                'prefix' => '',
            ],
            [
                'label' => 'Revenue',
                'value' => $stats['revenue'],
                'icon' => '💰',
                'class' => 'text-green-400',
                'prefix' => 'Rp ',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="text-2xl">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-sm text-gray-400">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 text-2xl font-black {{ $stat['class'] }}">
                    {{ $stat['prefix'] }}
                    {{ number_format((float) $stat['value'], 0, ',', '.') }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('admin.transactions.index') }}"
        method="GET"
        class="rounded-3xl border border-white/10 bg-slate-900 p-4">

        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_210px_170px_170px]">

            <input
                name="search"
                type="search"
                value="{{ request('search') }}"
                placeholder="Cari invoice, email, Player ID, atau Server ID..."
                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

            <select
                name="status"
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                <option value="">
                    Semua Status
                </option>

                <option value="pending" @selected(request('status') === 'pending')>
                    Pending Payment
                </option>

                <option value="paid" @selected(request('status') === 'paid')>
                    Payment Received
                </option>

                <option value="processing" @selected(request('status') === 'processing')>
                    Processing
                </option>

                <option value="success" @selected(request('status') === 'success')>
                    Success
                </option>

                <option value="failed" @selected(request('status') === 'failed')>
                    Failed
                </option>

                <option value="expired" @selected(request('status') === 'expired')>
                    Expired
                </option>

                <option value="cancelled" @selected(request('status') === 'cancelled')>
                    Cancelled
                </option>

                <option value="refunded" @selected(request('status') === 'refunded')>
                    Refunded
                </option>

            </select>

            <select
                name="game_id"
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                <option value="">
                    Semua Game
                </option>

                @foreach ($games as $game)

                    <option
                        value="{{ $game->id }}"
                        @selected((string) request('game_id') === (string) $game->id)>

                        {{ $game->name }}

                    </option>

                @endforeach

            </select>

            <input
                name="date_from"
                type="date"
                value="{{ request('date_from') }}"
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <input
                name="date_to"
                type="date"
                value="{{ request('date_to') }}"
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

        </div>

        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:justify-end">

            <a
                href="{{ route('admin.transactions.index') }}"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/10">

                Reset

            </a>

            <button
                type="submit"
                class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-700">

                🔍 Terapkan Filter

            </button>

        </div>

    </form>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <div class="responsive-scroll">

            <table class="w-full min-w-312.5 text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Invoice
                        </th>

                        <th class="px-5 py-4">
                            Customer
                        </th>

                        <th class="px-5 py-4">
                            Game dan Produk
                        </th>

                        <th class="px-5 py-4">
                            Payment
                        </th>

                        <th class="px-5 py-4 text-right">
                            Total
                        </th>

                        <th class="px-5 py-4">
                            Status
                        </th>

                        <th class="px-5 py-4">
                            Created At
                        </th>

                        <th class="px-5 py-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($transactions as $transaction)

                        @php
                            $statusClasses = match ($transaction->status) {
                                'paid' => 'border-blue-500/20 bg-blue-500/10 text-blue-300',

                                'processing' => 'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

                                'success' => 'border-green-500/20 bg-green-500/10 text-green-300',

                                'failed' => 'border-red-500/20 bg-red-500/10 text-red-300',

                                'expired' => 'border-orange-500/20 bg-orange-500/10 text-orange-300',

                                'cancelled' => 'border-gray-500/20 bg-gray-500/10 text-gray-300',

                                'refunded' => 'border-violet-500/20 bg-violet-500/10 text-violet-300',

                                default => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                            };

                            $statusLabel = match ($transaction->status) {
                                'paid' => 'Payment Received',
                                'processing' => 'Processing',
                                'success' => 'Success',
                                'failed' => 'Failed',
                                'expired' => 'Expired',
                                'cancelled' => 'Cancelled',
                                'refunded' => 'Refunded',
                                default => 'Pending Payment',
                            };
                        @endphp

                        <tr class="transition hover:bg-white/5">

                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-violet-300">
                                    {{ $transaction->invoice_code }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    #{{ $transaction->id }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <p class="max-w-55 truncate text-sm font-semibold text-gray-200">
                                    {{ $transaction->customer_email }}
                                </p>

                                <p class="mt-1 max-w-55 truncate text-xs text-gray-500">
                                    ID:
                                    {{ $transaction->player_id }}

                                    @if ($transaction->server_id)

                                        ·
                                        Server:
                                        {{ $transaction->server_id }}

                                    @endif

                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <p class="max-w-55 truncate text-sm font-semibold text-gray-200">
                                    {{ $transaction->game?->icon }}
                                    {{ $transaction->game?->name }}
                                </p>

                                <p class="mt-1 max-w-55 truncate text-xs text-gray-500">
                                    {{ $transaction->product?->name }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <p class="max-w-45 truncate text-sm font-semibold text-gray-200">
                                    {{ $transaction->paymentMethod?->name }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ strtoupper($transaction->payment?->status ?? '-') }}
                                </p>

                            </td>

                            <td class="px-5 py-4 text-right">

                                <p class="text-sm font-black text-green-400">
                                    Rp {{ number_format((float) $transaction->total_price, 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1 text-[11px] font-bold {{ $statusClasses }}">
                                    {{ $statusLabel }}
                                </span>

                            </td>

                            <td class="px-5 py-4">

                                <p class="text-sm text-gray-300">
                                    {{ $transaction->created_at->format('d M Y') }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $transaction->created_at->format('H:i') }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex justify-end gap-2">

                                    <button
                                        type="button"
                                        @click="openDetail({{ $transaction->id }})"
                                        class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                        Detail

                                    </button>

                                    @can('transactions.sync-midtrans')

                                        @if ($transaction->paymentMethod?->provider === 'midtrans')

                                            <form
                                                action="{{ route('admin.transactions.sync-midtrans', $transaction) }}"
                                                method="POST"
                                                class="js-confirm-form"
                                                data-confirm-title="Sinkronkan Status Midtrans?"
                                                data-confirm-text="Sistem akan mengambil status pembayaran terbaru langsung dari Midtrans."
                                                data-confirm-button="Ya, Sinkronkan"
                                                data-cancel-button="Batal"
                                                data-confirm-icon="question">

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                                    Sync

                                                </button>

                                            </form>

                                        @endif

                                    @endcan

                                    <button
                                        type="button"
                                        @click="openStatusUpdate({{ $transaction->id }})"
                                        class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                        Update Status

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="px-5 py-14 text-center">

                                <div class="text-4xl">
                                    🔍
                                </div>

                                <h2 class="mt-4 text-xl font-black text-white">
                                    Transaksi Tidak Ditemukan
                                </h2>

                                <p class="mt-2 text-sm text-gray-400">
                                    Ubah filter atau buat transaksi guest dari halaman game.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div>
        {{ $transactions->links() }}
    </div>

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-show="detailOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="closeDetail()"
            class="my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                        Transaction Detail
                    </p>

                    <h2
                        class="mt-2 wrap-break-word text-xl font-black text-white sm:text-2xl"
                        x-text="selectedTransaction ? selectedTransaction.invoice_code : '-'">
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeDetail()"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedTransaction">

                <div class="max-h-[75vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                    {{-- STATUS --}}
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <p class="text-sm text-gray-500">
                                Status Transaksi
                            </p>

                            <p
                                class="mt-2 text-lg font-black text-white"
                                x-text="statusLabel(selectedTransaction.status)">
                            </p>

                        </div>

                        <span
                            class="w-fit rounded-full border px-4 py-2 text-xs font-black"
                            :class="statusClass(selectedTransaction.status)"
                            x-text="String(selectedTransaction.status).toUpperCase()">
                        </span>

                    </div>

                    {{-- GRID DETAIL --}}
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5 lg:col-span-2">

                            <h3 class="font-black text-white">
                                Detail Pesanan
                            </h3>

                            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Game
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-200">
                                        <span x-text="selectedTransaction.game_icon"></span>
                                        <span x-text="selectedTransaction.game_name"></span>
                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Category
                                    </p>

                                    <p
                                        class="mt-1 font-semibold text-gray-200"
                                        x-text="selectedTransaction.category_name">
                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Product
                                    </p>

                                    <p
                                        class="mt-1 font-semibold text-gray-200"
                                        x-text="selectedTransaction.product_name">
                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Product SKU
                                    </p>

                                    <p
                                        class="mt-1 font-semibold text-violet-300"
                                        x-text="selectedTransaction.product_sku">
                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Player ID
                                    </p>

                                    <p
                                        class="mt-1 wrap-break-word font-semibold text-gray-200"
                                        x-text="selectedTransaction.player_id">
                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Server ID
                                    </p>

                                    <p
                                        class="mt-1 wrap-break-word font-semibold text-gray-200"
                                        x-text="selectedTransaction.server_id">
                                    </p>

                                </div>

                                <div class="sm:col-span-2">

                                    <p class="text-xs text-gray-500">
                                        Customer Email
                                    </p>

                                    <p
                                        class="mt-1 wrap-break-word font-semibold text-gray-200"
                                        x-text="selectedTransaction.customer_email">
                                    </p>

                                </div>

                            </div>

                        </article>

                        <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <h3 class="font-black text-white">
                                Payment
                            </h3>

                            <div class="mt-5 space-y-4">

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Method
                                    </p>

                                    <p
                                        class="mt-1 font-semibold text-gray-200"
                                        x-text="selectedTransaction.payment_method_name">
                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Provider
                                    </p>

                                    <p
                                        class="mt-1 font-semibold text-gray-200"
                                        x-text="String(selectedTransaction.payment_provider).toUpperCase()">
                                    </p>

                                </div>

                                <div>

                                    <p class="text-xs text-gray-500">
                                        Payment Status
                                    </p>

                                    <p
                                        class="mt-1 font-semibold text-cyan-300"
                                        x-text="String(selectedTransaction.payment_status).toUpperCase()">
                                    </p>

                                </div>

                            </div>

                        </article>

                    </div>

                    {{-- PRICE --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black text-white">
                            Ringkasan Pembayaran
                        </h3>

                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Subtotal
                                </p>

                                <p
                                    class="mt-1 font-black text-gray-200"
                                    x-text="formatRupiah(selectedTransaction.subtotal)">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Biaya Admin
                                </p>

                                <p
                                    class="mt-1 font-black text-gray-200"
                                    x-text="formatRupiah(selectedTransaction.admin_fee)">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Discount
                                </p>

                                <p
                                    class="mt-1 font-black text-gray-200"
                                    x-text="formatRupiah(selectedTransaction.discount_amount)">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Total
                                </p>

                                <p
                                    class="mt-1 text-lg font-black text-green-400"
                                    x-text="formatRupiah(selectedTransaction.total_price)">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- TIMESTAMP --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black text-white">
                            Informasi Waktu
                        </h3>

                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                            <div>

                                <p class="text-xs text-gray-500">
                                    Created At
                                </p>

                                <p
                                    class="mt-1 font-semibold text-gray-200"
                                    x-text="selectedTransaction.created_at">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Expires At
                                </p>

                                <p
                                    class="mt-1 font-semibold text-gray-200"
                                    x-text="selectedTransaction.expires_at">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Paid At
                                </p>

                                <p
                                    class="mt-1 font-semibold text-gray-200"
                                    x-text="selectedTransaction.paid_at">
                                </p>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">
                                    Completed At
                                </p>

                                <p
                                    class="mt-1 font-semibold text-gray-200"
                                    x-text="selectedTransaction.completed_at">
                                </p>

                            </div>

                        </div>

                    </article>

                    {{-- TIMELINE --}}
                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black text-white">
                            Transaction Logs
                        </h3>

                        <div class="mt-5 space-y-4">

                            <template
                                x-for="log in selectedTransaction.logs"
                                :key="log.id">

                                <div class="flex items-start gap-3">

                                    <div class="mt-1 h-3 w-3 shrink-0 rounded-full bg-violet-500">
                                    </div>

                                    <div>

                                        <p
                                            class="text-sm font-black text-white"
                                            x-text="log.event">
                                        </p>

                                        <p
                                            class="mt-1 text-sm leading-relaxed text-gray-500"
                                            x-text="log.message">
                                        </p>

                                        <p class="mt-2 text-xs font-semibold text-violet-300">

                                            <span x-text="log.created_at"></span>

                                            ·

                                            <span x-text="log.from_status"></span>

                                            →

                                            <span x-text="log.to_status"></span>

                                        </p>

                                    </div>

                                </div>

                            </template>

                        </div>

                    </article>

                </div>

            </template>

            {{-- =====================================================
                DETAIL MODAL FOOTER
            ====================================================== --}}
            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    @click="closeDetail()"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">

                    Tutup Detail

                </button>

                @can('transactions.sync-midtrans')

                    <template
                        x-if="
                            selectedTransaction &&
                            selectedTransaction.can_sync_midtrans
                        ">

                        <form
                            :action="syncMidtransAction"
                            method="POST"
                            onsubmit="return confirm('Ambil status pembayaran terbaru langsung dari Midtrans?')">

                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">

                                🔄 Sync Midtrans

                            </button>

                        </form>

                    </template>

                @endcan

            </div>

        </div>

    </div>

    {{-- =========================================================
        UPDATE STATUS MODAL
    ========================================================== --}}
    <div
        x-show="statusOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="closeStatusUpdate()"
            class="my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-yellow-300">
                        Manual Testing
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white sm:text-2xl">
                        Update Status
                    </h2>

                    <p
                        class="mt-1 wrap-break-word text-xs text-gray-500"
                        x-text="selectedTransaction ? selectedTransaction.invoice_code : '-'">
                    </p>

                </div>

                <button
                    type="button"
                    @click="closeStatusUpdate()"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <form
                :action="statusAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-5 p-5 sm:p-7">

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Status Transaksi
                            *
                        </label>

                        <select
                            name="status"
                            x-model="statusForm.status"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <option value="pending">
                                Pending Payment
                            </option>

                            <option value="paid">
                                Payment Received
                            </option>

                            <option value="processing">
                                Processing
                            </option>

                            <option value="success">
                                Success
                            </option>

                            <option value="failed">
                                Failed
                            </option>

                            <option value="expired">
                                Expired
                            </option>

                            <option value="cancelled">
                                Cancelled
                            </option>

                            <option value="refunded">
                                Refunded
                            </option>

                        </select>

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Catatan Perubahan
                            *
                        </label>

                        <textarea
                            name="message"
                            x-model="statusForm.message"
                            rows="4"
                            required
                            placeholder="Contoh: Pembayaran berhasil diverifikasi secara manual oleh admin."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none"></textarea>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Catatan akan tampil pada timeline transaksi customer.
                        </p>

                    </div>

                    <div class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4 text-xs leading-relaxed text-yellow-200">
                        Gunakan perubahan manual untuk testing. Setelah integrasi Midtrans dan Digiflazz selesai, status akan diperbarui otomatis oleh sistem.
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeStatusUpdate()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-yellow-500 px-5 py-3.5 text-sm font-black text-slate-950 transition hover:bg-yellow-400">

                        Simpan Status

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection
