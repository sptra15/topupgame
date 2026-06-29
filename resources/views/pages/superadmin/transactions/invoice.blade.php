@extends('layouts.superadmin')

@section('content')

@php
    $payment = $transaction->payment;
    $paymentMethod = $transaction->paymentMethod;
    $user = $transaction->user;

    $rupiah = function (mixed $amount): string {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    };

    $dateTime = function (mixed $value): string {
        if (! $value) {
            return '-';
        }

        return $value
            ->timezone('Asia/Jakarta')
            ->translatedFormat('d F Y, H:i')
            .' WIB';
    };

    $statusClass = match ($transaction->status) {
        'pending' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
        'paid' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
        'processing' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
        'success' => 'border-green-400/20 bg-green-500/10 text-green-200',
        'failed' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
        'expired' => 'border-orange-400/20 bg-orange-500/10 text-orange-200',
        'cancelled', 'canceled' => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        'refunded' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
        default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
    };

    $paymentMetadata =
        $payment && is_array($payment->metadata_json)
            ? $payment->metadata_json
            : [];

    $manualReviewRequired =
        $payment
        &&
        method_exists($payment, 'requiresManualReview')
        &&
        $payment->requiresManualReview();

    $manualReviewResolvedData =
        data_get(
            $paymentMetadata,
            'midtrans.manual_review_resolved',
            []
        );

    if (! is_array($manualReviewResolvedData)) {
        $manualReviewResolvedData = [];
    }

    $latePaidAfterExpiredData =
        data_get(
            $paymentMetadata,
            'midtrans.late_paid_after_expired',
            []
        );

    if (! is_array($latePaidAfterExpiredData)) {
        $latePaidAfterExpiredData = [];
    }

    $manualReviewHistoryHasData =
        $manualReviewRequired
        ||
        $manualReviewResolvedData !== []
        ||
        $latePaidAfterExpiredData !== [];

    $manualReviewReason =
        data_get(
            $paymentMetadata,
            'midtrans.manual_review_reason',
            $payment && method_exists($payment, 'manualReviewReason')
                ? $payment->manualReviewReason()
                : 'Transaksi membutuhkan pengecekan manual.'
        );
@endphp

<style>
    @media print {
        body {
            background: #ffffff !important;
        }

        aside,
        nav,
        header,
        footer,
        .no-print,
        [data-sidebar],
        [data-navbar] {
            display: none !important;
        }

        main,
        .print-area {
            margin: 0 !important;
            padding: 0 !important;
            max-width: none !important;
            width: 100% !important;
        }

        .invoice-card {
            box-shadow: none !important;
            border: 1px solid #e5e7eb !important;
            background: #ffffff !important;
            color: #111827 !important;
        }

        .invoice-card * {
            color: #111827 !important;
        }

        .print-bg {
            background: #ffffff !important;
        }

        .print-border {
            border-color: #e5e7eb !important;
        }
    }
</style>

<div class="print-area space-y-6">

    <section class="no-print rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>

                <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-300">
                    Transaction Invoice
                </p>

                <h1 class="mt-2 text-3xl font-black text-white">
                    {{ $transaction->invoice_code }}
                </h1>

                <p class="mt-2 text-sm text-slate-400">
                    Invoice transaksi untuk monitoring dan arsip Super Admin.
                </p>

            </div>

            <div class="flex flex-wrap gap-3">

                <a
                    href="{{ route('superadmin.transactions.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                    ← Kembali
                </a>

                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                    Print / Save PDF
                </button>

            </div>

        </div>

    </section>

    <section class="invoice-card overflow-hidden rounded-4xl border border-white/10 bg-slate-900/80 shadow-2xl shadow-black/20">

        <div class="print-bg border-b border-white/10 bg-slate-950/60 p-6 print-border sm:p-8">

            <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">

                <div>

                    <div class="flex items-center gap-3">

                        <div class="flex h-14 w-14 items-center justify-center rounded-3xl bg-violet-600 text-2xl font-black text-white">
                            I
                        </div>

                        <div>

                            <h2 class="text-2xl font-black text-white">
                                IBAYSTORE
                            </h2>

                            <p class="text-sm text-slate-400">
                                Top Up Game Digital
                            </p>

                        </div>

                    </div>

                    <p class="mt-5 max-w-xl text-sm leading-7 text-slate-400">
                        Invoice ini dibuat otomatis oleh sistem IBAYSTORE sebagai bukti data transaksi.
                    </p>

                </div>

                <div class="text-left md:text-right">

                    <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-500">
                        Invoice
                    </p>

                    <p class="mt-2 text-2xl font-black text-white">
                        {{ $transaction->invoice_code }}
                    </p>

                    <span class="mt-3 inline-flex rounded-full border px-4 py-2 text-xs font-black {{ $statusClass }}">
                        {{ Str::headline($transaction->status) }}
                    </span>

                </div>

            </div>

        </div>

        @if ($manualReviewRequired)

            <div class="border-b border-amber-400/20 bg-amber-500/10 p-6 print-border">

                <p class="text-sm font-black text-amber-200">
                    ⚠️ Transaksi Membutuhkan Manual Review
                </p>

                <p class="mt-2 text-sm leading-7 text-amber-100/80">
                    {{ $manualReviewReason }}
                </p>

            </div>

        @endif

        @if ($manualReviewHistoryHasData)

            <div class="border-b border-violet-400/20 bg-violet-500/10 p-6 print-border">

                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">

                    <div>

                        <p class="text-sm font-black text-violet-200">
                            Riwayat Manual Review
                        </p>

                        <p class="mt-1 text-sm leading-6 text-violet-100/70">
                            Informasi audit manual review untuk transaksi ini.
                        </p>

                    </div>

                    <span class="inline-flex rounded-full border border-white/10 bg-white/10 px-3 py-1 text-xs font-black text-white">
                        {{ $manualReviewRequired ? 'Masih Aktif' : 'Sudah Selesai' }}
                    </span>

                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-3">

                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Alasan
                        </p>

                        <p class="mt-2 text-sm leading-6 text-slate-200">
                            {{ $manualReviewReason }}
                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Late Paid
                        </p>

                        <p class="mt-2 text-sm font-black text-slate-200">
                            {{ $latePaidAfterExpiredData !== [] ? 'YA' : 'TIDAK' }}
                        </p>

                    </div>

                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Resolved
                        </p>

                        <p class="mt-2 text-sm font-black text-slate-200">
                            {{ $manualReviewResolvedData !== [] ? 'YA' : 'BELUM' }}
                        </p>

                    </div>

                </div>

                @if ($latePaidAfterExpiredData !== [])

                    <div class="mt-4 grid gap-4 md:grid-cols-3">

                        <div class="rounded-2xl border border-orange-400/20 bg-orange-500/10 p-4 print-border print-bg">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-300">
                                Paid At
                            </p>

                            <p class="mt-2 text-sm font-bold text-orange-100">
                                {{ data_get($latePaidAfterExpiredData, 'paid_at', '-') }}
                            </p>

                        </div>

                        <div class="rounded-2xl border border-orange-400/20 bg-orange-500/10 p-4 print-border print-bg">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-300">
                                Expired At
                            </p>

                            <p class="mt-2 text-sm font-bold text-orange-100">
                                {{ data_get($latePaidAfterExpiredData, 'expired_at', '-') }}
                            </p>

                        </div>

                        <div class="rounded-2xl border border-orange-400/20 bg-orange-500/10 p-4 print-border print-bg">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-300">
                                Status Saat Terdeteksi
                            </p>

                            <p class="mt-2 text-sm font-bold text-orange-100">
                                {{ data_get($latePaidAfterExpiredData, 'transaction_status', '-') }}
                            </p>

                        </div>

                    </div>

                @endif

                @if ($manualReviewResolvedData !== [])

                    <div class="mt-4 space-y-4">

                        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                            <div class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 p-4 print-border print-bg">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-emerald-300">
                                    Keputusan
                                </p>

                                <p class="mt-2 text-sm font-black text-emerald-100">
                                    {{ data_get($manualReviewResolvedData, 'resolution_label', '-') }}
                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Action
                                </p>

                                <p class="mt-2 text-sm font-bold text-slate-200">
                                    {{ data_get($manualReviewResolvedData, 'resolution_action', '-') }}
                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Admin User ID
                                </p>

                                <p class="mt-2 text-sm font-bold text-slate-200">
                                    {{ data_get($manualReviewResolvedData, 'resolved_by_user_id', '-') }}
                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Resolved At
                                </p>

                                <p class="mt-2 text-sm font-bold text-slate-200">
                                    {{ data_get($manualReviewResolvedData, 'resolved_at', '-') }}
                                </p>

                            </div>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Catatan Admin
                            </p>

                            <p class="mt-2 text-sm leading-7 text-slate-200">
                                {{ data_get($manualReviewResolvedData, 'admin_note', '-') }}
                            </p>

                        </div>

                        <div class="grid gap-4 md:grid-cols-2">

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Payment Status
                                </p>

                                <p class="mt-2 text-sm font-bold text-slate-200">
                                    {{ data_get($manualReviewResolvedData, 'old_payment_status', '-') }}
                                    →
                                    {{ data_get($manualReviewResolvedData, 'new_payment_status', '-') }}
                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 print-border print-bg">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Transaction Status
                                </p>

                                <p class="mt-2 text-sm font-bold text-slate-200">
                                    {{ data_get($manualReviewResolvedData, 'old_transaction_status', '-') }}
                                    →
                                    {{ data_get($manualReviewResolvedData, 'new_transaction_status', '-') }}
                                </p>

                            </div>

                        </div>

                    </div>

                @endif

            </div>

        @endif

        <div class="grid gap-6 p-6 sm:p-8 xl:grid-cols-2">

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <h3 class="text-lg font-black text-white">
                    Customer
                </h3>

                <div class="mt-5 space-y-3 text-sm">

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Nama</span>
                        <span class="font-bold text-slate-200">{{ $user?->name ?: 'Guest Customer' }}</span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Email</span>
                        <span class="font-bold text-slate-200">{{ $transaction->customer_email ?: '-' }}</span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Role</span>
                        <span class="font-bold text-slate-200">
                            {{ $user ? ($user->roles->pluck('name')->first() ?: 'user') : 'guest' }}
                        </span>
                    </div>

                </div>

            </article>

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <h3 class="text-lg font-black text-white">
                    Target Game
                </h3>

                <div class="mt-5 space-y-3 text-sm">

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Game</span>
                        <span class="font-bold text-slate-200">{{ $transaction->game?->name ?: '-' }}</span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Kategori</span>
                        <span class="font-bold text-slate-200">{{ $transaction->game?->category?->name ?: '-' }}</span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Player ID</span>
                        <span class="font-bold text-slate-200">{{ $transaction->player_id ?: '-' }}</span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Server ID</span>
                        <span class="font-bold text-slate-200">{{ $transaction->server_id ?: '-' }}</span>
                    </div>

                </div>

            </article>

        </div>

        <div class="px-6 pb-6 sm:px-8 sm:pb-8">

            <article class="overflow-hidden rounded-3xl border border-white/10 print-border">

                <div class="grid grid-cols-12 border-b border-white/10 bg-slate-950/60 px-5 py-4 text-xs font-black uppercase tracking-[0.18em] text-slate-500 print-border print-bg">

                    <div class="col-span-6">
                        Produk
                    </div>

                    <div class="col-span-2 text-right">
                        Subtotal
                    </div>

                    <div class="col-span-2 text-right">
                        Fee
                    </div>

                    <div class="col-span-2 text-right">
                        Total
                    </div>

                </div>

                <div class="grid grid-cols-12 px-5 py-5 text-sm">

                    <div class="col-span-6">

                        <p class="font-black text-white">
                            {{ $transaction->product?->name ?: '-' }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            SKU: {{ $transaction->product?->sku ?: '-' }}
                        </p>

                    </div>

                    <div class="col-span-2 text-right font-bold text-slate-200">
                        {{ $rupiah($transaction->subtotal) }}
                    </div>

                    <div class="col-span-2 text-right font-bold text-slate-200">
                        {{ $rupiah($transaction->admin_fee) }}
                    </div>

                    <div class="col-span-2 text-right font-black text-white">
                        {{ $rupiah($transaction->total_price) }}
                    </div>

                </div>

            </article>

        </div>

        <div class="grid gap-6 px-6 pb-6 sm:px-8 sm:pb-8 xl:grid-cols-2">

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <h3 class="text-lg font-black text-white">
                    Payment
                </h3>

                <div class="mt-5 space-y-3 text-sm">

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Metode</span>
                        <span class="font-bold text-slate-200">
                            {{ $transaction->paymentMethodLabel() }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Provider</span>
                        <span class="font-bold text-slate-200">
                            {{ strtoupper($payment?->provider ?: $paymentMethod?->provider ?: '-') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Payment Status</span>
                        <span class="font-bold text-slate-200">
                            {{ strtoupper($payment?->status ?: '-') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Provider Ref</span>
                        <span class="font-bold text-slate-200">
                            {{ $payment?->provider_reference ?: '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Provider Trx ID</span>
                        <span class="font-bold text-slate-200">
                            {{ $payment?->provider_transaction_id ?: '-' }}
                        </span>
                    </div>

                </div>

            </article>

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <h3 class="text-lg font-black text-white">
                    Ringkasan Biaya
                </h3>

                <div class="mt-5 space-y-3 text-sm">

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-bold text-slate-200">{{ $rupiah($transaction->subtotal) }}</span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Admin Fee</span>
                        <span class="font-bold text-slate-200">{{ $rupiah($transaction->admin_fee) }}</span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Diskon</span>
                        <span class="font-bold text-slate-200">- {{ $rupiah($transaction->discount_amount) }}</span>
                    </div>

                    <div class="flex justify-between gap-4 border-t border-white/10 pt-4 print-border">
                        <span class="text-lg font-black text-white">Grand Total</span>
                        <span class="text-lg font-black text-white">{{ $rupiah($transaction->total_price) }}</span>
                    </div>

                </div>

            </article>

        </div>

        <div class="grid gap-6 px-6 pb-6 sm:px-8 sm:pb-8 xl:grid-cols-4">

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Created
                </p>

                <p class="mt-2 text-sm font-bold text-slate-200">
                    {{ $dateTime($transaction->created_at) }}
                </p>

            </article>

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Expires
                </p>

                <p class="mt-2 text-sm font-bold text-slate-200">
                    {{ $dateTime($transaction->expires_at) }}
                </p>

            </article>

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Paid
                </p>

                <p class="mt-2 text-sm font-bold text-slate-200">
                    {{ $dateTime($transaction->paid_at) }}
                </p>

            </article>

            <article class="rounded-3xl border border-white/10 bg-white/3 p-5 print-border print-bg">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Completed
                </p>

                <p class="mt-2 text-sm font-bold text-slate-200">
                    {{ $dateTime($transaction->completed_at) }}
                </p>

            </article>

        </div>

        <div class="border-t border-white/10 px-6 py-6 text-center text-xs leading-6 text-slate-500 print-border sm:px-8">
            Invoice ini dicetak dari panel Super Admin IBAYSTORE.
            Simpan invoice ini sebagai arsip internal jika diperlukan.
        </div>

    </section>

</div>

@endsection
