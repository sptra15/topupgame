@extends('layouts.public')

@section('content')

<section class="mx-auto w-full max-w-5xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

    {{-- HERO --}}
    <div class="text-center">

        <span class="inline-flex items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-xs font-bold text-violet-300">
            🔍 Transaction Checker
        </span>

        <h1 class="mt-5 text-3xl font-black text-white sm:text-5xl">
            Cek Status Transaksi
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Masukkan nomor invoice dan email yang digunakan ketika melakukan top up.
        </p>

    </div>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())

        <div class="mx-auto mt-8 max-w-2xl rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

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

    {{-- SEARCH FORM --}}
    <form
        action="{{ route('transaction.search') }}"
        method="POST"
        class="mx-auto mt-8 max-w-2xl rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

        @csrf

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Nomor Invoice
            </label>

            <input
                name="invoice_code"
                type="text"
                value="{{ old('invoice_code') }}"
                required
                placeholder="Contoh: INV-20260607-ABC12345"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        </div>

        <div class="mt-4">

            <label class="text-sm font-semibold text-gray-300">
                Email Transaksi
            </label>

            <input
                name="customer_email"
                type="email"
                value="{{ old('customer_email') }}"
                required
                placeholder="contoh@email.com"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        </div>

        <button
            type="submit"
            class="mt-5 w-full rounded-2xl bg-violet-600 px-5 py-4 text-sm font-black text-white transition hover:bg-violet-700">

            Cari Transaksi

        </button>

    </form>

    {{-- NOT FOUND --}}
    @if (($notFound ?? false) && ! $transaction)

        <div class="mx-auto mt-8 max-w-2xl rounded-3xl border border-red-500/20 bg-red-500/10 p-6 text-center">

            <div class="text-4xl">
                ❌
            </div>

            <h2 class="mt-4 text-xl font-black text-red-200">
                Transaksi Tidak Ditemukan
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-red-100/80">
                Periksa kembali nomor invoice dan email transaksi yang dimasukkan.
            </p>

        </div>

    @endif

    {{-- RESULT --}}
    @if ($transaction)

        <article class="mt-8 overflow-hidden rounded-4xl border border-white/10 bg-slate-900">

            <div class="border-b border-white/10 bg-white/5 p-5 sm:p-6">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                            Transaction Result
                        </p>

                        <h2 class="mt-2 wrap-break-word text-xl font-black text-white sm:text-2xl">
                            {{ $transaction->invoice_code }}
                        </h2>

                    </div>

                    <span class="w-fit rounded-full border px-4 py-2 text-xs font-black {{ $statusMeta['class'] }}">
                        {{ $statusMeta['icon'] }}
                        {{ $statusMeta['label'] }}
                    </span>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-[minmax(0,1fr)_300px]">

                <div class="space-y-5">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Game
                            </p>

                            <p class="mt-1 font-bold text-gray-200">
                                {{ $transaction->game?->icon }}
                                {{ $transaction->game?->name }}
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Produk
                            </p>

                            <p class="mt-1 font-bold text-gray-200">
                                {{ $transaction->product?->name }}
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Player ID
                            </p>

                            <p class="mt-1 wrap-break-word font-bold text-gray-200">
                                {{ $transaction->player_id }}
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Server ID
                            </p>

                            <p class="mt-1 wrap-break-word font-bold text-gray-200">
                                {{ $transaction->server_id ?: '-' }}
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Payment Method
                            </p>

                            <p class="mt-1 font-bold text-gray-200">
                                {{ $transaction->paymentMethod?->name }}
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-4">

                            <p class="text-xs text-gray-500">
                                Dibuat Pada
                            </p>

                            <p class="mt-1 font-bold text-gray-200">
                                {{ $transaction->created_at->format('d M Y, H:i') }}
                            </p>

                        </article>

                    </div>

                    <article class="rounded-2xl bg-white/5 p-4">

                        <h3 class="font-black text-white">
                            Riwayat Status
                        </h3>

                        <div class="mt-4 space-y-4">

                            @foreach ($transaction->logs as $log)

                                <div class="flex items-start gap-3">

                                    <div class="mt-1 h-3 w-3 shrink-0 rounded-full bg-violet-500">
                                    </div>

                                    <div>

                                        <p class="text-sm font-black text-white">
                                            {{ str_replace('_', ' ', strtoupper($log->event)) }}
                                        </p>

                                        <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                            {{ $log->message }}
                                        </p>

                                        <p class="mt-2 text-xs font-semibold text-violet-300">
                                            {{ $log->created_at->format('d M Y, H:i') }}
                                        </p>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </article>

                </div>

                <aside class="h-fit rounded-3xl border border-white/10 bg-white/5 p-5">

                    <h3 class="font-black text-white">
                        Ringkasan Pembayaran
                    </h3>

                    <div class="mt-5 space-y-4">

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Subtotal
                            </span>

                            <span class="font-bold text-gray-200">
                                Rp {{ number_format((float) $transaction->subtotal, 0, ',', '.') }}
                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Biaya Admin
                            </span>

                            <span class="font-bold text-gray-200">
                                Rp {{ number_format((float) $transaction->admin_fee, 0, ',', '.') }}
                            </span>

                        </div>

                        <div class="border-t border-white/10 pt-4">

                            <div class="flex items-center justify-between gap-4">

                                <span class="font-semibold text-gray-300">
                                    Total
                                </span>

                                <span class="font-black text-green-400">
                                    Rp {{ number_format((float) $transaction->total_price, 0, ',', '.') }}
                                </span>

                            </div>

                        </div>

                    </div>

                </aside>

            </div>

        </article>

    @endif

</section>

@endsection
