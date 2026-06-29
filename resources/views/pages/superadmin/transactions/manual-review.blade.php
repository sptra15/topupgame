@extends('layouts.superadmin')

@section('content')

@php
    $formatRupiah =
        static fn (
            mixed $amount
        ): string =>
            'Rp '
            .number_format(
                (float) $amount,
                0,
                ',',
                '.'
            );

    $manualReviewCount =
        (int) (
            $stats[
                'total_manual_review'
            ]
            ??
            0
        );

    $latePaidCount =
        (int) (
            $stats[
                'late_paid_after_expired'
            ]
            ??
            0
        );

    $totalAmount =
        (float) (
            $stats[
                'total_amount'
            ]
            ??
            0
        );
@endphp

<div class="space-y-8">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/20 sm:p-8">

        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-amber-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.18em] text-amber-200">
                    ⚠️ Manual Review
                </div>

                <h1 class="mt-5 text-3xl font-black text-white sm:text-4xl">
                    Transaksi Butuh Pengecekan Manual
                </h1>

                <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-400">
                    Halaman ini menampilkan transaksi Midtrans yang membutuhkan pengecekan admin,
                    terutama pembayaran yang diterima setelah invoice lokal sudah kedaluwarsa.
                </p>

            </div>

            <div class="flex flex-col gap-3 sm:flex-row">

                @if (Route::has('superadmin.transactions.index'))

                    <a
                        href="{{ route('superadmin.transactions.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                        Semua Transaksi
                    </a>

                @endif

                <a
                    href="{{ route('superadmin.transactions.manual-review.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white transition hover:bg-violet-700">
                    Refresh
                </a>

                @if (Route::has('superadmin.transactions.manual-review.export'))

                    <a
                        href="{{ route('superadmin.transactions.manual-review.export', array_filter([
                            'search' => $search ?? null,
                            'review_status' => 'active',
                        ])) }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-3 text-sm font-black text-emerald-200 transition hover:bg-emerald-500/20">
                        Export Active CSV
                    </a>

                    <a
                        href="{{ route('superadmin.transactions.manual-review.export', array_filter([
                            'search' => $search ?? null,
                            'review_status' => 'resolved',
                        ])) }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-3 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                        Export Resolved CSV
                    </a>

                    <a
                        href="{{ route('superadmin.transactions.manual-review.export', array_filter([
                            'search' => $search ?? null,
                            'review_status' => 'late_paid_after_expired',
                        ])) }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-orange-400/20 bg-orange-500/10 px-5 py-3 text-sm font-black text-orange-200 transition hover:bg-orange-500/20">
                        Export Late Paid CSV
                    </a>

                @endif

            </div>

        </div>

    </section>

    {{-- =========================================================
        FLASH MESSAGE
    ========================================================== --}}
    @if (session('success'))

        <section class="rounded-3xl border border-emerald-400/20 bg-emerald-500/10 p-5 text-sm font-bold text-emerald-200">
            {{ session('success') }}
        </section>

    @endif

    @if ($errors->any())

        <section class="rounded-3xl border border-rose-400/20 bg-rose-500/10 p-5">

            <p class="text-sm font-black text-rose-200">
                Ada data yang belum valid:
            </p>

            <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-rose-100/80">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </section>

    @endif

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <section class="grid gap-4 md:grid-cols-3">

        <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/10">

            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                Total Manual Review
            </p>

            <h2 class="mt-4 text-3xl font-black text-white">
                {{ number_format($manualReviewCount, 0, ',', '.') }}
            </h2>

            <p class="mt-2 text-xs leading-6 text-slate-500">
                Transaksi yang masih membutuhkan pengecekan admin.
            </p>

        </article>

        <article class="rounded-4xl border border-amber-400/20 bg-amber-500/10 p-6 shadow-2xl shadow-black/10">

            <p class="text-xs font-black uppercase tracking-[0.18em] text-amber-200/70">
                Late Paid After Expired
            </p>

            <h2 class="mt-4 text-3xl font-black text-amber-200">
                {{ number_format($latePaidCount, 0, ',', '.') }}
            </h2>

            <p class="mt-2 text-xs leading-6 text-amber-100/70">
                Pembayaran diterima setelah invoice expired.
            </p>

        </article>

        <article class="rounded-4xl border border-violet-400/20 bg-violet-500/10 p-6 shadow-2xl shadow-black/10">

            <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-200/70">
                Total Amount
            </p>

            <h2 class="mt-4 text-3xl font-black text-violet-200">
                {{ $formatRupiah($totalAmount) }}
            </h2>

            <p class="mt-2 text-xs leading-6 text-violet-100/70">
                Total nominal payment yang masuk daftar review.
            </p>

        </article>

    </section>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/80 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <form
            method="GET"
            action="{{ route('superadmin.transactions.manual-review.index') }}"
            class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_auto]">

            <div>

                <label
                    for="search"
                    class="block text-sm font-bold text-slate-300">
                    Cari Invoice / Email / Player ID / Provider Transaction ID
                </label>

                <input
                    id="search"
                    name="search"
                    type="text"
                    value="{{ $search }}"
                    placeholder="Contoh: INV-20260618 atau customer@email.com"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

            <div class="flex items-end gap-3">

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-4 text-sm font-black text-white transition hover:bg-violet-700">
                    Cari
                </button>

                <a
                    href="{{ route('superadmin.transactions.manual-review.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">
                    Reset
                </a>

            </div>

        </form>

    </section>

    {{-- =========================================================
        REVIEW LIST
    ========================================================== --}}
    <section class="space-y-5">

        @forelse ($payments as $payment)

            @php
                /** @var \App\Models\Payment $payment */
                $transaction =
                    $payment->transaction;

                $metadata =
                    is_array($payment->metadata_json)
                        ? $payment->metadata_json
                        : [];

                $reason =
                    data_get(
                        $metadata,
                        'midtrans.manual_review_reason',
                        'Transaksi membutuhkan pengecekan manual.'
                    );

                $latePaidData =
                    data_get(
                        $metadata,
                        'midtrans.late_paid_after_expired',
                        []
                    );

                $midtransPaidAt =
                    data_get(
                        $latePaidData,
                        'midtrans_paid_at'
                    );

                $localExpiresAt =
                    data_get(
                        $latePaidData,
                        'local_expires_at'
                    );

                $detectedAt =
                    data_get(
                        $latePaidData,
                        'detected_at'
                    );

                $lastNotification =
                    data_get(
                        $metadata,
                        'midtrans.last_notification',
                        []
                    );
            @endphp

            <article class="overflow-hidden rounded-4xl border border-amber-400/20 bg-slate-900/90 shadow-2xl shadow-black/10">

                <header class="border-b border-white/10 bg-amber-500/10 p-5 sm:p-6">

                    <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <span class="rounded-full border border-amber-400/20 bg-amber-500/10 px-3 py-1.5 text-xs font-black text-amber-200">
                                    Manual Review Required
                                </span>

                                @if ($transaction)

                                    <span class="rounded-full border px-3 py-1.5 text-xs font-black {{ $transaction->statusClass() }}">
                                        {{ $transaction->statusLabel() }}
                                    </span>

                                @endif

                                <span class="rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-black text-emerald-200">
                                    Payment: {{ ucfirst($payment->status) }}
                                </span>

                            </div>

                            <h2 class="mt-4 break-all font-mono text-xl font-black text-white">
                                {{ $transaction?->invoice_code ?? 'Invoice tidak ditemukan' }}
                            </h2>

                            <p class="mt-2 max-w-4xl text-sm leading-7 text-amber-100/80">
                                {{ $reason }}
                            </p>

                        </div>

                        <div class="shrink-0 text-left xl:text-right">

                            <p class="text-xs font-bold text-slate-500">
                                Total Payment
                            </p>

                            <p class="mt-1 text-2xl font-black text-white">
                                {{ $formatRupiah($payment->total_amount) }}
                            </p>

                        </div>

                    </div>

                </header>

                <div class="grid gap-5 p-5 lg:grid-cols-12 sm:p-6">

                    {{-- LEFT DETAIL --}}
                    <div class="lg:col-span-7">

                        <div class="grid gap-4 md:grid-cols-2">

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Customer Email
                                </p>

                                <p class="mt-2 break-words text-sm font-black text-white">
                                    {{ $transaction?->customer_email ?? '-' }}
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Customer
                                </p>

                                <p class="mt-2 break-words text-sm font-black text-white">
                                    {{ $transaction?->user?->name ?? 'Guest Customer' }}
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Game / Product
                                </p>

                                <p class="mt-2 break-words text-sm font-black text-white">
                                    {{ $transaction?->game?->name ?? '-' }}
                                    —
                                    {{ $transaction?->product?->name ?? '-' }}
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Player ID
                                </p>

                                <p class="mt-2 break-words text-sm font-black text-white">
                                    {{ $transaction?->player_id ?? '-' }}

                                    @if (filled($transaction?->server_id))

                                        <span class="text-slate-500">
                                            ({{ $transaction?->server_id }})
                                        </span>

                                    @endif
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Local Expires At
                                </p>

                                <p class="mt-2 break-words text-sm font-black text-amber-200">
                                    {{ $localExpiresAt ?: ($transaction?->expires_at?->format('d M Y, H:i:s') ?? '-') }}
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Midtrans Paid At
                                </p>

                                <p class="mt-2 break-words text-sm font-black text-emerald-200">
                                    {{ $midtransPaidAt ?: ($payment->paid_at?->format('d M Y, H:i:s') ?? '-') }}
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Provider Transaction ID
                                </p>

                                <p class="mt-2 break-all font-mono text-xs font-black text-white">
                                    {{ $payment->provider_transaction_id ?: '-' }}
                                </p>

                            </div>

                            <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p class="text-xs text-slate-500">
                                    Detected At
                                </p>

                                <p class="mt-2 break-words text-sm font-black text-white">
                                    {{ $detectedAt ?: '-' }}
                                </p>

                            </div>

                        </div>

                        <div class="mt-5 rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Last Midtrans Notification
                            </p>

                            <div class="mt-4 grid gap-3 md:grid-cols-3">

                                <div>
                                    <p class="text-xs text-slate-500">
                                        Status
                                    </p>
                                    <p class="mt-1 text-sm font-black text-white">
                                        {{ data_get($lastNotification, 'transaction_status', '-') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500">
                                        Payment Type
                                    </p>
                                    <p class="mt-1 text-sm font-black text-white">
                                        {{ data_get($lastNotification, 'payment_type', '-') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-500">
                                        Gross Amount
                                    </p>
                                    <p class="mt-1 text-sm font-black text-white">
                                        {{ data_get($lastNotification, 'gross_amount', '-') }}
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- RIGHT ACTION --}}
                    <aside class="lg:col-span-5">

                        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">

                            <h3 class="text-lg font-black text-white">
                                Tindakan Admin
                            </h3>

                            <p class="mt-2 text-sm leading-7 text-slate-400">
                                Periksa pembayaran di dashboard Midtrans. Tentukan apakah dana perlu di-refund,
                                transaksi diproses manual, atau dicatat sebagai kasus selesai.
                            </p>

                            <div class="mt-5 space-y-3">

                                @if ($transaction && Route::has('superadmin.transactions.show'))

                                    <a
                                        href="{{ route('superadmin.transactions.show', $transaction) }}"
                                        class="flex w-full items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-3 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                                        Lihat Detail Transaksi
                                    </a>

                                @endif

                                @can('transactions.manage')

                                    <form
                                        method="POST"
                                        action="{{ route('superadmin.transactions.manual-review.resolve', $payment) }}"
                                        onsubmit="return confirm('Pastikan tindakan ini sudah benar. Lanjutkan menyelesaikan manual review?')">

                                        @csrf

                                        <div>

                                            <label
                                                for="resolution_action_{{ $payment->id }}"
                                                class="block text-sm font-bold text-slate-300">
                                                Keputusan Manual Review
                                            </label>

                                            <select
                                                id="resolution_action_{{ $payment->id }}"
                                                name="resolution_action"
                                                required
                                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                                <option value="">
                                                    Pilih keputusan...
                                                </option>

                                                @foreach (($resolutionActions ?? []) as $actionValue => $action)

                                                    <option value="{{ $actionValue }}">
                                                        {{ $action['label'] }}
                                                    </option>

                                                @endforeach

                                            </select>

                                        </div>

                                        <div class="mt-4 space-y-3">

                                            @foreach (($resolutionActions ?? []) as $actionValue => $action)

                                                <article class="rounded-2xl border {{ $action['badge_class'] }} p-4">

                                                    <p class="text-sm font-black">
                                                        {{ $action['label'] }}
                                                    </p>

                                                    <p class="mt-1 text-xs leading-6 opacity-80">
                                                        {{ $action['description'] }}
                                                    </p>

                                                </article>

                                            @endforeach

                                        </div>

                                        <div class="mt-4">

                                            <label
                                                for="admin_note_{{ $payment->id }}"
                                                class="block text-sm font-bold text-slate-300">
                                                Catatan Penyelesaian
                                            </label>

                                            <textarea
                                                id="admin_note_{{ $payment->id }}"
                                                name="admin_note"
                                                rows="5"
                                                required
                                                placeholder="Contoh: Dana sudah direfund melalui dashboard Midtrans / top up sudah dikirim manual / customer sudah dihubungi."
                                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder:text-slate-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20"></textarea>

                                        </div>

                                        <button
                                            type="submit"
                                            class="mt-4 flex w-full items-center justify-center rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white transition hover:bg-emerald-700">
                                            Simpan Keputusan Manual Review
                                        </button>

                                    </form>

                                @endcan

                            </div>

                        </div>

                    </aside>

                </div>

            </article>

        @empty

            <article class="rounded-4xl border border-white/10 bg-slate-900/80 p-10 text-center shadow-2xl shadow-black/10">

                <div class="text-5xl">
                    ✅
                </div>

                <h2 class="mt-5 text-2xl font-black text-white">
                    Tidak Ada Manual Review
                </h2>

                <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-400">
                    Semua transaksi aman. Jika nanti ada pembayaran Midtrans terlambat setelah invoice expired,
                    transaksi akan muncul otomatis di halaman ini.
                </p>

            </article>

        @endforelse

    </section>

    {{-- =========================================================
        PAGINATION
    ========================================================== --}}
    @if ($payments->hasPages())

        <section class="rounded-4xl border border-white/10 bg-slate-900/80 p-5 shadow-2xl shadow-black/10">
            {{ $payments->links() }}
        </section>

    @endif

</div>

@endsection
