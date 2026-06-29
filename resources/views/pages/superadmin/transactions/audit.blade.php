@extends('layouts.superadmin')

@section('content')

@php
    use App\Http\Controllers\SuperAdmin\TransactionAuditController;

    $logs = $logs ?? collect();
    $transaction = $transaction ?? null;
    $stats = $stats ?? [];
    $eventOptions = $eventOptions ?? [];
    $statusOptions = $statusOptions ?? [];
    $filters = $filters ?? [];

    $isSingleTransaction =
        $transaction instanceof \App\Models\Transaction;

    $pageTitle =
        $isSingleTransaction
            ? 'Audit Timeline Invoice'
            : 'Transaction Audit Timeline';
@endphp

<div class="space-y-6">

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
                        Super Admin Audit
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        {{ $pageTitle }}
                    </h1>

                    @if ($isSingleTransaction)

                        <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                            Menampilkan semua audit log untuk invoice
                            <span class="font-black text-white">
                                {{ $transaction->invoice_code }}
                            </span>.
                            Gunakan halaman ini untuk melihat status update, webhook, sync, expired, dan manual review.
                        </p>

                    @else

                        <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                            Pantau seluruh audit log transaksi dari sistem, Super Admin, Midtrans, scheduler, dan manual review.
                            Halaman ini membantu tracing perubahan status dan aktivitas penting transaksi.
                        </p>

                    @endif

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.transactions.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                        ← Transactions
                    </a>

                    @if (Route::has('superadmin.transactions.audit.export'))

                        <a
                            href="{{ $isSingleTransaction && Route::has('superadmin.transactions.audit.transaction.export')
                                ? route('superadmin.transactions.audit.transaction.export', array_merge(
                                    ['transaction' => $transaction],
                                    array_filter([
                                        'search' => $filters['search'] ?? null,
                                        'event' => $filters['event'] ?? null,
                                        'status' => $filters['status'] ?? null,
                                        'date_from' => $filters['date_from'] ?? null,
                                        'date_to' => $filters['date_to'] ?? null,
                                    ])
                                ))
                                : route('superadmin.transactions.audit.export', array_filter([
                                    'search' => $filters['search'] ?? null,
                                    'event' => $filters['event'] ?? null,
                                    'status' => $filters['status'] ?? null,
                                    'date_from' => $filters['date_from'] ?? null,
                                    'date_to' => $filters['date_to'] ?? null,
                                ])) }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                            Export Audit CSV
                        </a>

                    @endif

                    @if ($isSingleTransaction)

                        <a
                            href="{{ route('superadmin.transactions.audit.index') }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                            Semua Audit
                        </a>

                        @if (TransactionAuditController::invoiceUrl($transaction))

                            <a
                                href="{{ TransactionAuditController::invoiceUrl($transaction) }}"
                                target="_blank"
                                class="inline-flex items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-3 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                                Invoice
                            </a>

                        @endif

                    @endif

                    <a
                        href="{{ $isSingleTransaction ? route('superadmin.transactions.audit.show', $transaction) : route('superadmin.transactions.audit.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Refresh
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        TRANSACTION SUMMARY
    ========================================================== --}}
    @if ($isSingleTransaction)

        <section class="grid gap-4 lg:grid-cols-4">

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10 lg:col-span-2">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Invoice
                </p>

                <h2 class="mt-3 text-2xl font-black text-white">
                    {{ $transaction->invoice_code }}
                </h2>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-slate-500">
                            Customer
                        </p>

                        <p class="mt-1 text-sm font-bold text-slate-200">
                            {{ $transaction->user?->name ?: 'Guest Customer' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Email
                        </p>

                        <p class="mt-1 text-sm font-bold text-slate-200">
                            {{ $transaction->customer_email ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Game
                        </p>

                        <p class="mt-1 text-sm font-bold text-slate-200">
                            {{ $transaction->game?->name ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500">
                            Product
                        </p>

                        <p class="mt-1 text-sm font-bold text-slate-200">
                            {{ $transaction->product?->name ?: '-' }}
                        </p>
                    </div>

                </div>

            </article>

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Status
                </p>

                <p class="mt-3 text-2xl font-black text-white">
                    {{ Str::headline($transaction->status) }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Payment: {{ strtoupper($transaction->payment?->status ?: '-') }}
                </p>

            </article>

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Total
                </p>

                <p class="mt-3 text-2xl font-black text-white">
                    {{ TransactionAuditController::rupiah($transaction->total_price) }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    {{ TransactionAuditController::dateTimeLabel($transaction->created_at) }}
                </p>

            </article>

        </section>

    @endif

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @foreach ([
            [
                'label' => 'Total Logs',
                'value' => $stats['total_logs'] ?? 0,
                'desc' => 'Semua audit',
                'icon' => '📜',
                'class' => 'text-violet-300 border-violet-400/20 bg-violet-500/10',
            ],
            [
                'label' => 'Today Logs',
                'value' => $stats['today_logs'] ?? 0,
                'desc' => 'Aktivitas hari ini',
                'icon' => '📅',
                'class' => 'text-cyan-300 border-cyan-400/20 bg-cyan-500/10',
            ],
            [
                'label' => 'Midtrans',
                'value' => $stats['midtrans_logs'] ?? 0,
                'desc' => 'Webhook / sync',
                'icon' => '💳',
                'class' => 'text-emerald-300 border-emerald-400/20 bg-emerald-500/10',
            ],
            [
                'label' => 'Manual Review',
                'value' => $stats['manual_review_logs'] ?? 0,
                'desc' => 'Audit review',
                'icon' => '⚠️',
                'class' => 'text-amber-300 border-amber-400/20 bg-amber-500/10',
            ],
            [
                'label' => 'Status Update',
                'value' => $stats['status_update_logs'] ?? 0,
                'desc' => 'Perubahan status',
                'icon' => '🔁',
                'class' => 'text-fuchsia-300 border-fuchsia-400/20 bg-fuchsia-500/10',
            ],
        ] as $item)

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-4 text-2xl font-black text-white">
                            {{ number_format((int) $item['value'], 0, ',', '.') }}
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
                    Filter Audit
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari audit berdasarkan invoice, email, player ID, event, message, status, dan tanggal.
                </p>

            </div>

            <a
                href="{{ $isSingleTransaction ? route('superadmin.transactions.audit.show', $transaction) : route('superadmin.transactions.audit.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ $isSingleTransaction ? route('superadmin.transactions.audit.show', $transaction) : route('superadmin.transactions.audit.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-7">

            <div class="xl:col-span-2">

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Invoice, email, event, message..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

            </div>

            <div>

                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Event
                </label>

                <select
                    name="event"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Event
                    </option>

                    @foreach ($eventOptions as $eventValue => $eventLabel)

                        <option
                            value="{{ $eventValue }}"
                            @selected(($filters['event'] ?? '') === $eventValue)>
                            {{ $eventLabel }}
                        </option>

                    @endforeach

                </select>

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

            <div class="flex items-end">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                    Terapkan
                </button>

                @if (Route::has('superadmin.transactions.audit.export'))

                    <a
                        href="{{ $isSingleTransaction && Route::has('superadmin.transactions.audit.transaction.export')
                            ? route('superadmin.transactions.audit.transaction.export', array_merge(
                                ['transaction' => $transaction],
                                array_filter([
                                    'search' => $filters['search'] ?? null,
                                    'event' => $filters['event'] ?? null,
                                    'status' => $filters['status'] ?? null,
                                    'date_from' => $filters['date_from'] ?? null,
                                    'date_to' => $filters['date_to'] ?? null,
                                ])
                            ))
                            : route('superadmin.transactions.audit.export', array_filter([
                                'search' => $filters['search'] ?? null,
                                'event' => $filters['event'] ?? null,
                                'status' => $filters['status'] ?? null,
                                'date_from' => $filters['date_from'] ?? null,
                                'date_to' => $filters['date_to'] ?? null,
                            ])) }}"
                        class="mt-3 inline-flex w-full items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                        Export CSV
                    </a>

                @endif

            </div>

        </form>

    </section>

    {{-- =========================================================
        AUDIT TIMELINE
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white">
                    Audit Timeline
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Menampilkan audit log terbaru berdasarkan filter aktif.
                </p>

            </div>

            <div class="rounded-full border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-300">
                {{ method_exists($logs, 'total') ? number_format($logs->total(), 0, ',', '.') : 0 }} data
            </div>

        </div>

        <div class="divide-y divide-white/10">

            @forelse ($logs as $log)

                @php
                    $logTransaction = $log->transaction;
                    $context = is_array($log->context_json) ? $log->context_json : [];
                    $contextPretty = $context !== []
                        ? json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                        : null;

                    $eventClass =
                        TransactionAuditController::eventBadgeClass(
                            $log->event
                        );

                    $transactionUrl =
                        TransactionAuditController::transactionUrl(
                            $logTransaction
                        );

                    $invoiceUrl =
                        TransactionAuditController::invoiceUrl(
                            $logTransaction
                        );
                @endphp

                <article class="p-5 transition hover:bg-white/3">

                    <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">

                        <div class="flex gap-4">

                            <div class="mt-1 flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $eventClass }}">
                                @if (str_contains((string) $log->event, 'manual_review'))
                                    ⚠️
                                @elseif (str_contains((string) $log->event, 'midtrans'))
                                    💳
                                @elseif (str_contains((string) $log->event, 'expired'))
                                    ⌛
                                @elseif (str_contains((string) $log->event, 'status'))
                                    🔁
                                @else
                                    📌
                                @endif
                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="inline-flex rounded-full border px-3 py-1 text-xs font-black {{ $eventClass }}">
                                        {{ TransactionAuditController::eventLabel($log->event) }}
                                    </span>

                                    <span class="text-xs font-bold text-slate-500">
                                        {{ TransactionAuditController::dateTimeLabel($log->created_at) }}
                                    </span>

                                </div>

                                <h3 class="mt-3 text-lg font-black text-white">

                                    @if ($logTransaction)

                                        {{ $logTransaction->invoice_code }}

                                    @else

                                        Transaksi Tidak Ditemukan

                                    @endif

                                </h3>

                                <p class="mt-2 max-w-4xl text-sm leading-7 text-slate-400">
                                    {{ $log->message ?: 'Tidak ada pesan log.' }}
                                </p>

                                @if ($logTransaction)

                                    <div class="mt-4 grid gap-3 text-xs text-slate-400 sm:grid-cols-2 xl:grid-cols-4">

                                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                            <p class="font-black uppercase tracking-[0.14em] text-slate-500">
                                                Customer
                                            </p>

                                            <p class="mt-1 font-bold text-slate-200">
                                                {{ $logTransaction->user?->name ?: 'Guest' }}
                                            </p>

                                            <p class="mt-1 text-slate-500">
                                                {{ $logTransaction->customer_email ?: '-' }}
                                            </p>

                                        </div>

                                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                            <p class="font-black uppercase tracking-[0.14em] text-slate-500">
                                                Game / Product
                                            </p>

                                            <p class="mt-1 font-bold text-slate-200">
                                                {{ $logTransaction->game?->name ?: '-' }}
                                            </p>

                                            <p class="mt-1 text-slate-500">
                                                {{ $logTransaction->product?->name ?: '-' }}
                                            </p>

                                        </div>

                                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                            <p class="font-black uppercase tracking-[0.14em] text-slate-500">
                                                Target
                                            </p>

                                            <p class="mt-1 font-bold text-slate-200">
                                                Player: {{ $logTransaction->player_id ?: '-' }}
                                            </p>

                                            <p class="mt-1 text-slate-500">
                                                Server: {{ $logTransaction->server_id ?: '-' }}
                                            </p>

                                        </div>

                                        <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-3">

                                            <p class="font-black uppercase tracking-[0.14em] text-slate-500">
                                                Payment
                                            </p>

                                            <p class="mt-1 font-bold text-slate-200">
                                                {{ $logTransaction->paymentMethodLabel() }}
                                            </p>

                                            <p class="mt-1 text-slate-500">
                                                {{ TransactionAuditController::rupiah($logTransaction->total_price) }}
                                            </p>

                                        </div>

                                    </div>

                                @endif

                                <div class="mt-4 flex flex-wrap items-center gap-3">

                                    <span class="inline-flex rounded-full border border-white/10 bg-white/4 px-3 py-1 text-xs font-black text-slate-300">
                                        From:
                                        <span class="ml-1 text-white">
                                            {{ $log->from_status ?: '-' }}
                                        </span>
                                    </span>

                                    <span class="inline-flex rounded-full border border-white/10 bg-white/4 px-3 py-1 text-xs font-black text-slate-300">
                                        To:
                                        <span class="ml-1 text-white">
                                            {{ $log->to_status ?: '-' }}
                                        </span>
                                    </span>

                                </div>

                                @if ($contextPretty)

                                    <details class="mt-4 overflow-hidden rounded-2xl border border-white/10 bg-slate-950/60">

                                        <summary class="cursor-pointer px-4 py-3 text-xs font-black uppercase tracking-[0.16em] text-slate-400 transition hover:text-white">
                                            Context JSON
                                        </summary>

                                        <pre class="max-h-96 overflow-auto border-t border-white/10 p-4 text-xs leading-6 text-slate-300">{{ $contextPretty }}</pre>

                                    </details>

                                @endif

                            </div>

                        </div>

                        <div class="flex shrink-0 flex-wrap gap-2 xl:justify-end">

                            @if ($logTransaction && Route::has('superadmin.transactions.audit.show'))

                                <a
                                    href="{{ route('superadmin.transactions.audit.show', $logTransaction) }}"
                                    class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                    Audit Invoice
                                </a>

                            @endif

                            @if ($transactionUrl)

                                <a
                                    href="{{ $transactionUrl }}"
                                    class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/8">
                                    Lihat Transaksi
                                </a>

                            @endif

                            @if ($invoiceUrl)

                                <a
                                    href="{{ $invoiceUrl }}"
                                    target="_blank"
                                    class="inline-flex items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                                    Invoice
                                </a>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="px-5 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/4 text-3xl">
                        🔍
                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        Audit log tidak ditemukan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                        Belum ada audit log atau filter yang digunakan terlalu spesifik.
                    </p>

                </div>

            @endforelse

        </div>

        @if (method_exists($logs, 'links'))

            <div class="border-t border-white/10 px-5 py-5">
                {{ $logs->links() }}
            </div>

        @endif

    </section>

</div>

@endsection