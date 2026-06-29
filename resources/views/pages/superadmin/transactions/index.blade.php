@extends('layouts.superadmin')

@section('content')

@php
    $transactions = $transactions ?? collect();
    $transactionData = $transactionData ?? [];
    $stats = $stats ?? [];
    $games = $games ?? collect();
    $paymentMethods = $paymentMethods ?? collect();
    $statusOptions = $statusOptions ?? [];
    $reviewOptions = $reviewOptions ?? [];
    $filters = $filters ?? [];

    $manualReviewCount =
        (int) (
            $stats[
                'manual_review_count'
            ]
            ??
            0
        );

    $statusBadgeClass = function (?string $status): string {
        return match ($status) {
            'pending' =>
                'border-amber-400/20 bg-amber-500/10 text-amber-200',

            'paid' =>
                'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',

            'processing' =>
                'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',

            'success' =>
                'border-green-400/20 bg-green-500/10 text-green-200',

            'failed' =>
                'border-rose-400/20 bg-rose-500/10 text-rose-200',

            'expired' =>
                'border-orange-400/20 bg-orange-500/10 text-orange-200',

            'cancelled',
            'canceled' =>
                'border-slate-400/20 bg-slate-500/10 text-slate-200',

            'refunded' =>
                'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',

            default =>
                'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $statusIcon = function (?string $status): string {
        return match ($status) {
            'pending' =>
                '⏳',

            'paid' =>
                '💰',

            'processing' =>
                '⚙️',

            'success' =>
                '✅',

            'failed' =>
                '❌',

            'expired' =>
                '⌛',

            'cancelled',
            'canceled' =>
                '🚫',

            'refunded' =>
                '↩️',

            default =>
                '•',
        };
    };
@endphp

<div
    x-data="superAdminTransactionsPage(@js($transactionData))"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div>

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-violet-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></span>
                        Super Admin Monitoring
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Transactions Monitoring
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau seluruh transaksi dari guest, user, member, wallet, dan Midtrans dalam satu halaman.
                        Super Admin dapat melihat detail invoice, timeline log, update status manual, sinkronisasi status Midtrans,
                        dan transaksi yang membutuhkan manual review.
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.dashboard') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                        ← Dashboard
                    </a>

                    <a
                        href="{{ route('superadmin.transactions.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Refresh
                    </a>

                    @if (Route::has('superadmin.transactions.audit.index'))

                        <a
                            href="{{ route('superadmin.transactions.audit.index') }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                            Audit Timeline
                        </a>

                    @endif

                    @if (Route::has('superadmin.transactions.export'))

                        <a
                            href="{{ route('superadmin.transactions.export', array_filter([
                                'search' => $filters['search'] ?? null,
                                'status' => $filters['status'] ?? null,
                                'review' => $filters['review'] ?? null,
                                'game_id' => $filters['game_id'] ?? null,
                                'payment_method_id' => $filters['payment_method_id'] ?? null,
                                'date_from' => $filters['date_from'] ?? null,
                                'date_to' => $filters['date_to'] ?? null,
                            ])) }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                            Export CSV
                        </a>

                    @endif

                    @if (Route::has('superadmin.transactions.manual-review.index'))

                        <a
                            href="{{ route('superadmin.transactions.manual-review.index') }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 px-5 py-3 text-sm font-black text-amber-200 transition hover:bg-amber-500/20">

                            ⚠️ Manual Review

                            @if ($manualReviewCount > 0)

                                <span class="ml-2 rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-black text-slate-950">
                                    {{ number_format($manualReviewCount, 0, ',', '.') }}
                                </span>

                            @endif

                        </a>

                        <a
                            href="{{ route('superadmin.transactions.index', ['review' => 'manual_review']) }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-orange-400/20 bg-orange-500/10 px-5 py-3 text-sm font-black text-orange-200 transition hover:bg-orange-500/20">

                            Filter Review

                            @if ($manualReviewCount > 0)

                                <span class="ml-2 rounded-full bg-orange-400 px-2 py-0.5 text-[10px] font-black text-slate-950">
                                    {{ number_format($manualReviewCount, 0, ',', '.') }}
                                </span>

                            @endif

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        FLASH MESSAGE
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-3xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-4 text-sm font-bold text-emerald-100">
            {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm font-bold text-rose-100">
            {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm text-rose-100">

            <p class="font-black">
                Ada validasi yang perlu diperbaiki:
            </p>

            <ul class="mt-3 list-disc space-y-1 pl-5">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'label' => 'Total Transactions',
                'value' => $stats['total'] ?? 0,
                'desc' => 'Sesuai filter aktif',
                'icon' => '💳',
                'class' => 'text-violet-300 border-violet-400/20 bg-violet-500/10',
            ],
            [
                'label' => 'Pending',
                'value' => $stats['pending'] ?? 0,
                'desc' => 'Menunggu pembayaran',
                'icon' => '⏳',
                'class' => 'text-amber-300 border-amber-400/20 bg-amber-500/10',
            ],
            [
                'label' => 'Processing',
                'value' => $stats['processing'] ?? 0,
                'desc' => 'Sedang diproses',
                'icon' => '⚙️',
                'class' => 'text-cyan-300 border-cyan-400/20 bg-cyan-500/10',
            ],
            [
                'label' => 'Success',
                'value' => $stats['success'] ?? 0,
                'desc' => 'Transaksi selesai',
                'icon' => '✅',
                'class' => 'text-emerald-300 border-emerald-400/20 bg-emerald-500/10',
            ],
            [
                'label' => 'Paid',
                'value' => $stats['paid'] ?? 0,
                'desc' => 'Sudah dibayar',
                'icon' => '💰',
                'class' => 'text-green-300 border-green-400/20 bg-green-500/10',
            ],
            [
                'label' => 'Failed / Expired',
                'value' => $stats['failed'] ?? 0,
                'desc' => 'Gagal atau kedaluwarsa',
                'icon' => '❌',
                'class' => 'text-rose-300 border-rose-400/20 bg-rose-500/10',
            ],
            [
                'label' => 'Manual Review',
                'value' => $stats['manual_review_count'] ?? 0,
                'desc' => 'Butuh pengecekan admin',
                'icon' => '⚠️',
                'class' => 'text-amber-300 border-amber-400/20 bg-amber-500/10',
            ],
            [
                'label' => 'Late Paid',
                'value' => $stats['late_paid_after_expired_count'] ?? 0,
                'desc' => 'Paid setelah expired',
                'icon' => '⌛',
                'class' => 'text-orange-300 border-orange-400/20 bg-orange-500/10',
            ],
            [
                'label' => 'Gross Revenue',
                'value' => $stats['gross_revenue'] ?? 'Rp 0',
                'desc' => 'Paid + processing + success',
                'icon' => '📈',
                'class' => 'text-fuchsia-300 border-fuchsia-400/20 bg-fuchsia-500/10',
            ],
            [
                'label' => 'Success Revenue',
                'value' => $stats['success_revenue'] ?? 'Rp 0',
                'desc' => 'Revenue transaksi sukses',
                'icon' => '🏆',
                'class' => 'text-sky-300 border-sky-400/20 bg-sky-500/10',
            ],
        ] as $item)

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-4 text-2xl font-black text-white">
                            {{ is_numeric($item['value']) ? number_format((int) $item['value'], 0, ',', '.') : $item['value'] }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            {{ $item['desc'] }}
                        </p>

                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $item['class'] }}">
                        {{ $item['icon'] }}
                    </div>

                </div>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Filter Transaksi
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari berdasarkan invoice, email, player ID, server ID, status, game, metode pembayaran, dan tanggal.
                </p>

            </div>

            <a
                href="{{ route('superadmin.transactions.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.transactions.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-8">

            <div class="xl:col-span-2">

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Invoice, email, player ID, server ID..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Status
                </label>

                <select
                    name="status"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Status
                    </option>

                    @foreach ($statusOptions as $statusValue => $statusLabel)

                        <option
                            value="{{ $statusValue }}"
                            @selected(($filters['status'] ?? '') === $statusValue)>
                            {{ $statusLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Review
                </label>

                <select
                    name="review"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    @foreach ($reviewOptions as $reviewValue => $reviewLabel)

                        <option
                            value="{{ $reviewValue }}"
                            @selected(($filters['review'] ?? '') === $reviewValue)>
                            {{ $reviewLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Game
                </label>

                <select
                    name="game_id"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="0">
                        Semua Game
                    </option>

                    @foreach ($games as $game)

                        <option
                            value="{{ $game->id }}"
                            @selected((int) ($filters['game_id'] ?? 0) === (int) $game->id)>
                            {{ $game->name }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Payment
                </label>

                <select
                    name="payment_method_id"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="0">
                        Semua Payment
                    </option>

                    @foreach ($paymentMethods as $paymentMethod)

                        <option
                            value="{{ $paymentMethod->id }}"
                            @selected((int) ($filters['payment_method_id'] ?? 0) === (int) $paymentMethod->id)>
                            {{ $paymentMethod->name }} — {{ strtoupper($paymentMethod->provider) }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="date_from"
                    value="{{ $filters['date_from'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="date_to"
                    value="{{ $filters['date_to'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            </div>

            <div class="flex items-end xl:col-span-8">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500 sm:w-auto">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    @if (filled($filters['review'] ?? null))

        <section class="rounded-4xl border border-amber-400/20 bg-amber-500/10 p-5 shadow-2xl shadow-black/10">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <p class="text-sm font-black text-amber-200">
                        ⚠️ Filter Review Aktif
                    </p>

                    <p class="mt-1 text-sm leading-6 text-amber-100/70">
                        Menampilkan transaksi berdasarkan kategori:
                        <span class="font-black">
                            {{ $reviewOptions[$filters['review']] ?? $filters['review'] }}
                        </span>
                    </p>

                </div>

                <a
                    href="{{ route('superadmin.transactions.index', array_filter([
                        'search' => $filters['search'] ?? null,
                        'status' => $filters['status'] ?? null,
                        'game_id' => $filters['game_id'] ?? null,
                        'payment_method_id' => $filters['payment_method_id'] ?? null,
                        'date_from' => $filters['date_from'] ?? null,
                        'date_to' => $filters['date_to'] ?? null,
                    ])) }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                    Matikan Filter Review
                </a>

            </div>

        </section>

    @endif

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Daftar Transaksi
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Menampilkan transaksi terbaru berdasarkan filter aktif.
                </p>

            </div>

            <div class="rounded-full border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-300">
                {{ method_exists($transactions, 'total') ? number_format($transactions->total(), 0, ',', '.') : 0 }} data
            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Invoice
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Customer
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Game / Produk
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Payment
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Total
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Status
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($transactions as $transaction)

                        @php
                            $mappedTransaction =
                                $transactionData[
                                    $transaction->id
                                ]
                                ??
                                null;

                            $statusClass =
                                $statusBadgeClass(
                                    $transaction->status
                                );

                            $needsManualReview =
                                (bool) (
                                    $mappedTransaction[
                                        'manualReviewRequired'
                                    ]
                                    ??
                                    $mappedTransaction[
                                        'manual_review_required'
                                    ]
                                    ??
                                    false
                                );

                            $manualReviewUrl =
                                $mappedTransaction[
                                    'manualReviewUrl'
                                ]
                                ??
                                $mappedTransaction[
                                    'manual_review_url'
                                ]
                                ??
                                null;

                            $manualReviewReason =
                                $mappedTransaction[
                                    'manualReviewReason'
                                ]
                                ??
                                $mappedTransaction[
                                    'manual_review_reason'
                                ]
                                ??
                                'Transaksi membutuhkan pengecekan manual.';

                            $manualReviewBadgeLabel =
                                $mappedTransaction[
                                    'manualReviewBadgeLabel'
                                ]
                                ??
                                $mappedTransaction[
                                    'manual_review_badge_label'
                                ]
                                ??
                                'Manual Review';
                        @endphp

                        <tr class="transition hover:bg-white/3 {{ $needsManualReview ? 'bg-amber-500/5' : '' }}">

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-white">
                                    {{ $transaction->invoice_code }}
                                </p>

                                @if ($needsManualReview)

                                    <a
                                        href="{{ $manualReviewUrl ?: '#' }}"
                                        class="mt-2 inline-flex items-center rounded-full border border-amber-400/20 bg-amber-500/10 px-2.5 py-1 text-[9px] font-black uppercase tracking-widest text-amber-200 transition hover:bg-amber-500/20">
                                        ⚠️
                                        <span class="ml-1">
                                            {{ $manualReviewBadgeLabel }}
                                        </span>
                                    </a>

                                @endif

                                <p class="mt-2 text-xs text-slate-500">
                                    {{ $transaction->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Player: {{ $transaction->player_id }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="font-bold text-slate-200">
                                    {{ $transaction->user?->name ?: 'Guest Customer' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction->customer_email ?: '-' }}
                                </p>

                                <span class="mt-2 inline-flex rounded-full border border-white/10 bg-white/4 px-3 py-1 text-[0.68rem] font-black text-slate-300">
                                    {{ $transaction->user ? 'Registered' : 'Guest' }}
                                </span>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="font-bold text-slate-200">
                                    {{ $transaction->game?->name ?: '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction->product?->name ?: '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    SKU: {{ $transaction->product?->sku ?: '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="font-bold text-slate-200">
                                    {{ $transaction->paymentMethod?->name ?: $transaction->payment_method_code ?: '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Provider:
                                    {{ strtoupper($transaction->payment?->provider ?: $transaction->paymentMethod?->provider ?: '-') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Payment Status:
                                    {{ strtoupper($transaction->payment?->status ?: '-') }}
                                </p>

                                @if ($needsManualReview)

                                    <p class="mt-2 max-w-52 text-xs leading-5 text-amber-200">
                                        {{ $manualReviewReason }}
                                    </p>

                                @endif

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-white">
                                    Rp {{ number_format((float) $transaction->total_price, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Fee: Rp {{ number_format((float) $transaction->admin_fee, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Diskon: Rp {{ number_format((float) $transaction->discount_amount, 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-black {{ $statusClass }}">
                                    <span>{{ $statusIcon($transaction->status) }}</span>
                                    <span>{{ Str::headline($transaction->status) }}</span>
                                </span>

                                @if ($needsManualReview)

                                    <div class="mt-2">

                                        <span class="inline-flex rounded-full border border-amber-400/20 bg-amber-500/10 px-3 py-1 text-[10px] font-black text-amber-200">
                                            Perlu Dicek
                                        </span>

                                    </div>

                                @endif

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="flex flex-wrap justify-end gap-2">

                                    <button
                                        type="button"
                                        @click="openDetail({{ $transaction->id }})"
                                        class="rounded-2xl border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/8">
                                        Detail
                                    </button>

                                    @if (Route::has('superadmin.transactions.audit.show'))

                                        <a
                                            href="{{ route('superadmin.transactions.audit.show', $transaction) }}"
                                            class="rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                            Audit
                                        </a>

                                    @endif

                                    @if (Route::has('superadmin.transactions.invoice'))

                                        <a
                                            href="{{ route('superadmin.transactions.invoice', $transaction) }}"
                                            target="_blank"
                                            class="rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                                            Invoice
                                        </a>

                                    @endif

                                    <button
                                        type="button"
                                        @click="openStatus({{ $transaction->id }})"
                                        class="rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                        Status
                                    </button>

                                    @if ($needsManualReview && $manualReviewUrl)

                                        <a
                                            href="{{ $manualReviewUrl }}"
                                            class="rounded-2xl border border-amber-400/20 bg-amber-500/10 px-4 py-2 text-xs font-black text-amber-200 transition hover:bg-amber-500/20">
                                            Review
                                        </a>

                                    @endif

                                    @if ($mappedTransaction && ($mappedTransaction['can_sync_midtrans'] ?? $mappedTransaction['canSyncMidtrans'] ?? false))

                                        <button
                                            type="button"
                                            @click="openSync({{ $transaction->id }})"
                                            class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-2 text-xs font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                            Sync
                                        </button>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/4 text-3xl">
                                        🔍
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Transaksi tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Belum ada transaksi atau filter yang digunakan terlalu spesifik.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if (method_exists($transactions, 'links'))

            <div class="border-t border-white/10 px-5 py-5">
                {{ $transactions->links() }}
            </div>

        @endif

    </section>

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="detailOpen"
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-4xl border border-white/10 bg-slate-950 shadow-2xl shadow-black">

            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-slate-950/95 px-6 py-5 backdrop-blur">

                <div>

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-300">
                        Transaction Detail
                    </p>

                    <h3
                        class="mt-1 text-xl font-black text-white"
                        x-text="selected?.invoice_code || selected?.invoice || '-'">
                    </h3>

                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xl text-slate-300 transition hover:bg-white/8">
                    ×
                </button>

            </div>

            <div
                class="space-y-6 p-6"
                x-show="selected">

                <template x-if="selected && selected.manualReviewRequired">

                    <article class="rounded-3xl border border-amber-400/20 bg-amber-500/10 p-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                            <div>

                                <p class="text-sm font-black text-amber-200">
                                    ⚠️ Transaksi Membutuhkan Manual Review
                                </p>

                                <p
                                    x-text="selected.manualReviewReason || 'Transaksi membutuhkan pengecekan manual.'"
                                    class="mt-2 text-sm leading-7 text-amber-100/80">
                                </p>

                            </div>

                            <a
                                x-show="selected.manualReviewUrl"
                                :href="selected.manualReviewUrl"
                                class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-amber-600 px-4 py-3 text-xs font-black text-white transition hover:bg-amber-500">
                                Buka Review
                            </a>

                        </div>

                    </article>

                </template>

                <template x-if="selected && selected.manualReviewHistory && selected.manualReviewHistory.hasData">

                    <article class="rounded-3xl border border-violet-400/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                            <div>

                                <p class="text-sm font-black text-violet-200">
                                    Riwayat Manual Review
                                </p>

                                <p class="mt-1 text-sm leading-6 text-violet-100/70">
                                    Data audit manual review, termasuk alasan, keputusan admin, dan perubahan status.
                                </p>

                            </div>

                            <template x-if="selected.manualReviewUrl">

                                <a
                                    :href="selected.manualReviewUrl"
                                    class="inline-flex shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-xs font-black text-white transition hover:bg-white/15">
                                    Buka Halaman Review
                                </a>

                            </template>

                        </div>

                        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Status Review
                                </p>

                                <p
                                    class="mt-2 text-sm font-black"
                                    :class="selected.manualReviewHistory.active ? 'text-amber-200' : 'text-emerald-200'"
                                    x-text="selected.manualReviewHistory.active ? 'Masih Aktif' : 'Sudah Selesai'">
                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Badge
                                </p>

                                <p
                                    class="mt-2 text-sm font-black text-slate-200"
                                    x-text="selected.manualReviewHistory.badgeLabel || '-'">
                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                    Late Paid
                                </p>

                                <p
                                    class="mt-2 text-sm font-black"
                                    :class="selected.manualReviewHistory.latePaidAfterExpired ? 'text-orange-200' : 'text-slate-300'"
                                    x-text="selected.manualReviewHistory.latePaidAfterExpired ? 'Ya' : 'Tidak'">
                                </p>

                            </div>

                        </div>

                        <div class="mt-4 rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Alasan Manual Review
                            </p>

                            <p
                                class="mt-2 text-sm leading-7 text-slate-200"
                                x-text="selected.manualReviewHistory.reason || '-'">
                            </p>

                        </div>

                        <template x-if="selected.manualReviewHistory.latePaidAfterExpired">

                            <div class="mt-4 grid gap-4 md:grid-cols-3">

                                <div class="rounded-2xl border border-orange-400/20 bg-orange-500/10 p-4">

                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-300">
                                        Paid At
                                    </p>

                                    <p
                                        class="mt-2 text-sm font-bold text-orange-100"
                                        x-text="selected.manualReviewHistory.latePaidPaidAt || '-'">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-orange-400/20 bg-orange-500/10 p-4">

                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-300">
                                        Expired At
                                    </p>

                                    <p
                                        class="mt-2 text-sm font-bold text-orange-100"
                                        x-text="selected.manualReviewHistory.latePaidExpiredAt || '-'">
                                    </p>

                                </div>

                                <div class="rounded-2xl border border-orange-400/20 bg-orange-500/10 p-4">

                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-orange-300">
                                        Transaction Status
                                    </p>

                                    <p
                                        class="mt-2 text-sm font-bold text-orange-100"
                                        x-text="selected.manualReviewHistory.latePaidTransactionStatus || '-'">
                                    </p>

                                </div>

                            </div>

                        </template>

                        <template x-if="selected.manualReviewHistory.resolved">

                            <div class="mt-4 space-y-4">

                                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                                    <div class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 p-4">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-emerald-300">
                                            Keputusan
                                        </p>

                                        <p
                                            class="mt-2 text-sm font-black text-emerald-100"
                                            x-text="selected.manualReviewHistory.resolutionLabel || '-'">
                                        </p>

                                    </div>

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                            Action
                                        </p>

                                        <p
                                            class="mt-2 text-sm font-bold text-slate-200"
                                            x-text="selected.manualReviewHistory.resolutionAction || '-'">
                                        </p>

                                    </div>

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                            Admin User ID
                                        </p>

                                        <p
                                            class="mt-2 text-sm font-bold text-slate-200"
                                            x-text="selected.manualReviewHistory.resolvedByUserId || '-'">
                                        </p>

                                    </div>

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                            Resolved At
                                        </p>

                                        <p
                                            class="mt-2 text-sm font-bold text-slate-200"
                                            x-text="selected.manualReviewHistory.resolvedAt || '-'">
                                        </p>

                                    </div>

                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                        Catatan Admin
                                    </p>

                                    <p
                                        class="mt-2 text-sm leading-7 text-slate-200"
                                        x-text="selected.manualReviewHistory.adminNote || '-'">
                                    </p>

                                </div>

                                <div class="grid gap-4 md:grid-cols-2">

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                            Payment Status
                                        </p>

                                        <p class="mt-2 text-sm font-bold text-slate-200">
                                            <span x-text="selected.manualReviewHistory.oldPaymentStatus || '-'"></span>
                                            →
                                            <span x-text="selected.manualReviewHistory.newPaymentStatus || '-'"></span>
                                        </p>

                                    </div>

                                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                            Transaction Status
                                        </p>

                                        <p class="mt-2 text-sm font-bold text-slate-200">
                                            <span x-text="selected.manualReviewHistory.oldTransactionStatus || '-'"></span>
                                            →
                                            <span x-text="selected.manualReviewHistory.newTransactionStatus || '-'"></span>
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </template>

                    </article>

                </template>

                <template x-if="selected && selected.invoiceUrl">

                    <div class="rounded-3xl border border-violet-400/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div>

                                <p class="text-sm font-black text-violet-200">
                                    Invoice Transaksi
                                </p>

                                <p class="mt-1 text-sm leading-6 text-violet-100/70">
                                    Buka halaman invoice untuk print atau save as PDF dari browser.
                                </p>

                            </div>

                            <a
                                :href="selected.invoiceUrl"
                                target="_blank"
                                class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-violet-600 px-4 py-3 text-xs font-black text-white transition hover:bg-violet-500">
                                Buka Invoice
                            </a>

                        </div>

                    </div>

                </template>

                <template x-if="selected && selected.auditUrl">

                    <div class="rounded-3xl border border-cyan-400/20 bg-cyan-500/10 p-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div>

                                <p class="text-sm font-black text-cyan-200">
                                    Audit Timeline Transaksi
                                </p>

                                <p class="mt-1 text-sm leading-6 text-cyan-100/70">
                                    Buka semua log perubahan status, Midtrans, webhook, dan manual review invoice ini.
                                </p>

                            </div>

                            <a
                                :href="selected.auditUrl"
                                class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-cyan-600 px-4 py-3 text-xs font-black text-white transition hover:bg-cyan-500">
                                Buka Audit
                            </a>

                        </div>

                    </div>

                </template>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Status
                        </p>

                        <p
                            class="mt-3 text-lg font-black text-white"
                            x-text="selected?.status_label || selected?.statusLabel">
                        </p>

                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Total
                        </p>

                        <p
                            class="mt-3 text-lg font-black text-white"
                            x-text="selected?.amounts?.total_price || selected?.amounts?.totalPrice">
                        </p>

                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Customer
                        </p>

                        <p
                            class="mt-3 text-lg font-black text-white"
                            x-text="selected?.customer?.name">
                        </p>

                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Payment
                        </p>

                        <p
                            class="mt-3 text-lg font-black text-white"
                            x-text="selected?.payment?.method_name || selected?.payment?.methodName">
                        </p>

                    </div>

                </div>

                <div class="grid gap-6 xl:grid-cols-2">

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Customer & Target
                        </h4>

                        <div class="mt-5 space-y-3 text-sm">

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Name
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.customer?.name">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Email
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.customer?.email || '-'">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Role
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.customer?.role">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Player ID
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.target?.player_id || selected?.target?.playerId">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Server ID
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.target?.server_id || selected?.target?.serverId">
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Game & Product
                        </h4>

                        <div class="mt-5 space-y-3 text-sm">

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Game
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.game?.name">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Category
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.game?.category">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Product
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.product?.name">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    SKU
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.product?.sku">
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="grid gap-6 xl:grid-cols-2">

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Payment Detail
                        </h4>

                        <div class="mt-5 space-y-3 text-sm">

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Method
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.payment?.method_name || selected?.payment?.methodName">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Code
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.payment?.method_code || selected?.payment?.methodCode">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Provider
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.payment?.provider">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Provider Ref
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.payment?.provider_reference || selected?.payment?.providerReference">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Provider Trx ID
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.payment?.provider_transaction_id || selected?.payment?.providerTransactionId">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Payment Status
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.payment?.payment_status || selected?.payment?.paymentStatus">
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Amount Detail
                        </h4>

                        <div class="mt-5 space-y-3 text-sm">

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Subtotal
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.amounts?.subtotal">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Admin Fee
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.amounts?.admin_fee || selected?.amounts?.adminFee">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4">

                                <span class="text-slate-500">
                                    Discount
                                </span>

                                <span
                                    class="font-bold text-slate-200"
                                    x-text="selected?.amounts?.discount_amount || selected?.amounts?.discountAmount">
                                </span>

                            </div>

                            <div class="flex justify-between gap-4 border-t border-white/10 pt-3">

                                <span class="font-black text-white">
                                    Total
                                </span>

                                <span
                                    class="font-black text-white"
                                    x-text="selected?.amounts?.total_price || selected?.amounts?.totalPrice">
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Timeline
                    </h4>

                    <div class="mt-5 grid gap-4 md:grid-cols-4">

                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Created
                            </p>

                            <p
                                class="mt-2 text-sm font-bold text-slate-200"
                                x-text="selected?.dates?.created_at || selected?.dates?.createdAt">
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Expires
                            </p>

                            <p
                                class="mt-2 text-sm font-bold text-slate-200"
                                x-text="selected?.dates?.expires_at || selected?.dates?.expiresAt">
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Paid
                            </p>

                            <p
                                class="mt-2 text-sm font-bold text-slate-200"
                                x-text="selected?.dates?.paid_at || selected?.dates?.paidAt">
                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Completed
                            </p>

                            <p
                                class="mt-2 text-sm font-bold text-slate-200"
                                x-text="selected?.dates?.completed_at || selected?.dates?.completedAt">
                            </p>

                        </div>

                    </div>

                </div>

                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <h4 class="text-lg font-black text-white">
                        Transaction Logs
                    </h4>

                    <div class="mt-5 space-y-3">

                        <template
                            x-for="log in selected?.logs || []"
                            :key="log.id">

                            <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                    <p
                                        class="font-black text-white"
                                        x-text="log.event">
                                    </p>

                                    <p
                                        class="text-xs font-bold text-slate-500"
                                        x-text="log.created_at || log.createdAt">
                                    </p>

                                </div>

                                <p
                                    class="mt-2 text-sm leading-6 text-slate-400"
                                    x-text="log.message || '-'">
                                </p>

                                <p class="mt-2 text-xs text-slate-500">
                                    <span x-text="log.from_status || log.fromStatus"></span>
                                    →
                                    <span x-text="log.to_status || log.toStatus"></span>
                                </p>

                            </div>

                        </template>

                        <template x-if="!selected?.logs || selected.logs.length === 0">

                            <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-6 text-center text-sm text-slate-400">
                                Belum ada log transaksi.
                            </div>

                        </template>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================================================
        UPDATE STATUS MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="statusOpen"
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="w-full max-w-xl rounded-4xl border border-white/10 bg-slate-950 p-6 shadow-2xl shadow-black">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-cyan-300">
                        Update Transaction Status
                    </p>

                    <h3
                        class="mt-2 text-xl font-black text-white"
                        x-text="selected?.invoice_code || selected?.invoice || '-'">
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-400">
                        Gunakan fitur ini hanya untuk koreksi manual oleh Super Admin.
                    </p>

                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xl text-slate-300 transition hover:bg-white/8">
                    ×
                </button>

            </div>

            <form
                method="POST"
                :action="statusForm.action"
                class="mt-6 space-y-5">

                @csrf
                @method('PATCH')

                <div>

                    <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Status Baru
                    </label>

                    <select
                        name="status"
                        x-model="statusForm.status"
                        required
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-900 px-5 py-4 text-sm text-white focus:border-cyan-500 focus:outline-none">

                        @foreach ($statusOptions as $statusValue => $statusLabel)

                            <option value="{{ $statusValue }}">
                                {{ $statusLabel }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div>

                    <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Catatan Perubahan
                    </label>

                    <textarea
                        name="message"
                        x-model="statusForm.message"
                        required
                        rows="5"
                        placeholder="Contoh: Status diubah manual karena pembayaran sudah terkonfirmasi dari dashboard Midtrans."
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-900 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-cyan-500 focus:outline-none"></textarea>

                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Catatan ini akan masuk ke transaction logs sebagai audit trail.
                    </p>

                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <button
                        type="button"
                        @click="closeModals()"
                        class="rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-cyan-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-cyan-500/20 transition hover:bg-cyan-500">
                        Simpan Status
                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- =========================================================
        SYNC MIDTRANS MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="syncOpen"
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="w-full max-w-lg rounded-4xl border border-white/10 bg-slate-950 p-6 shadow-2xl shadow-black">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-emerald-300">
                        Sync Midtrans Status
                    </p>

                    <h3
                        class="mt-2 text-xl font-black text-white"
                        x-text="selected?.invoice_code || selected?.invoice || '-'">
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-400">
                        Sistem akan mengambil status terbaru dari Midtrans berdasarkan invoice code.
                    </p>

                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xl text-slate-300 transition hover:bg-white/8">
                    ×
                </button>

            </div>

            <div class="mt-6 rounded-3xl border border-emerald-400/20 bg-emerald-500/10 p-5 text-sm leading-6 text-emerald-100">
                Sinkronisasi ini aman digunakan untuk mengecek transaksi Midtrans yang statusnya belum berubah otomatis lewat webhook.
            </div>

            <form
                method="POST"
                :action="syncForm.action"
                class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                @csrf

                <button
                    type="button"
                    @click="closeModals()"
                    class="rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                    Batal
                </button>

                <button
                    type="submit"
                    class="rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-emerald-500/20 transition hover:bg-emerald-500">
                    Sync Sekarang
                </button>

            </form>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function superAdminTransactionsPage(transactions) {
        return {
            transactions: transactions || {},

            selected: null,

            detailOpen: false,

            statusOpen: false,

            syncOpen: false,

            statusForm: {
                action: '',
                status: 'pending',
                message: '',
            },

            syncForm: {
                action: '',
            },

            findTransaction(id) {
                return this.transactions[id] || null;
            },

            openDetail(id) {
                this.selected = this.findTransaction(id);

                if (! this.selected) {
                    return;
                }

                this.detailOpen = true;
                this.statusOpen = false;
                this.syncOpen = false;
            },

            openStatus(id) {
                this.selected = this.findTransaction(id);

                if (! this.selected) {
                    return;
                }

                this.statusForm.action =
                    this.selected.status_update_url
                    || this.selected.statusUpdateUrl
                    || '';

                this.statusForm.status =
                    this.selected.status
                    || 'pending';

                this.statusForm.message =
                    'Update status manual oleh Super Admin.';

                this.statusOpen = true;
                this.detailOpen = false;
                this.syncOpen = false;
            },

            openSync(id) {
                this.selected = this.findTransaction(id);

                if (! this.selected) {
                    return;
                }

                this.syncForm.action =
                    this.selected.midtrans_sync_url
                    || this.selected.midtransSyncUrl
                    || '';

                this.syncOpen = true;
                this.detailOpen = false;
                this.statusOpen = false;
            },

            closeModals() {
                this.detailOpen = false;
                this.statusOpen = false;
                this.syncOpen = false;
            },
        };
    }
</script>
@endpush

@endsection
