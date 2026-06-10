@extends('layouts.dashboard')

@section('content')

@php
    $transactions = [
        [
            'invoice' => 'INV-2026-0001',
            'game' => 'Mobile Legends',
            'product' => '172 Diamond',
            'payment' => 'QRIS',
            'total' => 'Rp 41.500',
            'date' => '28 Mei 2026, 14:32 WIB',
            'status' => 'success',
            'icon' => '⚔️',
            'iconClass' => 'bg-violet-500/20',
        ],
        [
            'invoice' => 'INV-2026-0002',
            'game' => 'Free Fire',
            'product' => '355 Diamond',
            'payment' => 'DANA',
            'total' => 'Rp 53.000',
            'date' => '28 Mei 2026, 15:04 WIB',
            'status' => 'processing',
            'icon' => '🔥',
            'iconClass' => 'bg-red-500/20',
        ],
        [
            'invoice' => 'INV-2026-0003',
            'game' => 'PUBG Mobile',
            'product' => '325 UC',
            'payment' => 'BCA Virtual Account',
            'total' => 'Rp 79.000',
            'date' => '28 Mei 2026, 15:20 WIB',
            'status' => 'pending',
            'icon' => '🎯',
            'iconClass' => 'bg-yellow-500/20',
        ],
        [
            'invoice' => 'INV-2026-0004',
            'game' => 'Valorant',
            'product' => '475 Valorant Points',
            'payment' => 'GoPay',
            'total' => 'Rp 57.000',
            'date' => '28 Mei 2026, 11:10 WIB',
            'status' => 'failed',
            'icon' => '⚡',
            'iconClass' => 'bg-cyan-500/20',
        ],
        [
            'invoice' => 'INV-2026-0005',
            'game' => 'Genshin Impact',
            'product' => 'Blessing of the Welkin Moon',
            'payment' => 'QRIS',
            'total' => 'Rp 69.000',
            'date' => '27 Mei 2026, 18:42 WIB',
            'status' => 'success',
            'icon' => '✨',
            'iconClass' => 'bg-blue-500/20',
        ],
    ];
@endphp

<section
    x-data="{
        search: '',
        status: 'all',

        matches(invoice, game, transactionStatus) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                invoice.toLowerCase().includes(keyword) ||
                game.toLowerCase().includes(keyword);

            const matchesStatus =
                this.status === 'all' ||
                this.status === transactionStatus;

            return matchesSearch && matchesStatus;
        },

        resetFilter() {
            this.search = '';
            this.status = 'all';

            showToast('info', 'Filter transaksi berhasil direset.');
        }
    }"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Transaction History
            </p>

            <h1 class="mt-2 text-3xl font-black sm:text-4xl">
                Riwayat Transaksi
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Cari invoice, pantau status, dan lihat detail pesanan top up.
            </p>

        </div>

        <a
            href="{{ route('games.index') }}"
            class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            🎮 Top Up Baru

        </a>

    </div>

    {{-- Filter --}}
    <article class="rounded-[24px] border border-white/10 bg-slate-900 p-4 sm:rounded-[32px] sm:p-6">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-[minmax(0,1fr)_220px_auto]">

            <div>

                <label
                    for="transaction_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Transaksi

                </label>

                <input
                    id="transaction_search"
                    name="transaction_search"
                    x-model="search"
                    type="text"
                    placeholder="Cari invoice atau nama game..."
                    class="mt-2 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

            </div>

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
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all" class="bg-slate-900 text-white">
                            Semua Status
                        </option>

                        <option value="success" class="bg-slate-900 text-white">
                            Success
                        </option>

                        <option value="processing" class="bg-slate-900 text-white">
                            Processing
                        </option>

                        <option value="pending" class="bg-slate-900 text-white">
                            Pending
                        </option>

                        <option value="failed" class="bg-slate-900 text-white">
                            Failed
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 md:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- Cards --}}
    <div class="space-y-4">

        @foreach($transactions as $transaction)

            <article
                x-show="matches('{{ strtolower($transaction['invoice']) }}', '{{ strtolower($transaction['game']) }}', '{{ $transaction['status'] }}')"
                x-transition.opacity.duration.200ms
                class="rounded-[22px] border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:rounded-[32px] sm:p-5">

                <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">

                    {{-- Main --}}
                    <div class="flex min-w-0 items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl {{ $transaction['iconClass'] }}">
                            {{ $transaction['icon'] }}
                        </div>

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h2 class="text-lg font-black">
                                    {{ $transaction['game'] }}
                                </h2>

                                @include('components.badges.status-badge',[
                                    'status' => $transaction['status']
                                ])

                            </div>

                            <p class="mt-2 wrap-break-word text-sm text-gray-400">
                                {{ $transaction['product'] }}
                            </p>

                            <p class="mt-2 wrap-break-word text-xs font-bold text-violet-400">
                                {{ $transaction['invoice'] }}
                            </p>

                        </div>

                    </div>

                    {{-- Metadata --}}
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:w-162.5">

                        <div class="rounded-2xl bg-white/5 p-3 sm:p-4">

                            <p class="text-[11px] text-gray-500 sm:text-xs">
                                Payment
                            </p>

                            <h3 class="mt-1 wrap-break-word text-xs font-black sm:text-sm">
                                {{ $transaction['payment'] }}
                            </h3>

                        </div>

                        <div class="rounded-2xl bg-white/5 p-3 sm:p-4">

                            <p class="text-[11px] text-gray-500 sm:text-xs">
                                Total
                            </p>

                            <h3 class="mt-1 text-xs font-black text-violet-400 sm:text-sm">
                                {{ $transaction['total'] }}
                            </h3>

                        </div>

                        <div class="col-span-2 rounded-2xl bg-white/5 p-3 sm:col-span-2 sm:p-4">

                            <p class="text-[11px] text-gray-500 sm:text-xs">
                                Date
                            </p>

                            <h3 class="mt-1 wrap-break-word text-xs font-black sm:text-sm">
                                {{ $transaction['date'] }}
                            </h3>

                        </div>

                    </div>

                    {{-- Action --}}
                    <a
                        href="{{ route('transaction.check') }}"
                        class="inline-flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                        Lihat Detail

                    </a>

                </div>

            </article>

        @endforeach

    </div>

</section>

@endsection
