@extends('layouts.admin')

@section('content')

@php
    use Illuminate\Support\Facades\Route;
@endphp

<section class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Operational Overview
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight text-white sm:text-4xl">
                Dashboard Admin
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Pantau transaksi, pendapatan, produk, konten, testimoni customer, dan aktivitas operasional website.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3 min-[430px]:grid-cols-2 sm:flex sm:flex-wrap">
            @if (Route::has('admin.cms.index'))
                <a
                    href="{{ route('admin.cms.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                    🧩 Edit Homepage
                </a>
            @endif

            @if (Route::has('admin.transactions.index'))
                <a
                    href="{{ route('admin.transactions.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-violet-700">
                    🧾 View Transactions
                </a>
            @endif
        </div>
    </div>

    {{-- HERO SUMMARY --}}
    <article class="relative overflow-hidden rounded-[26px] border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:rounded-[38px] sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">
            <div class="min-w-0">
                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Admin Control Center
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight text-white sm:text-4xl lg:text-5xl">
                    Kelola Website
                    <span class="gradient-text block">
                        Lebih Cepat dan Terarah
                    </span>
                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Dashboard ini menampilkan data penting yang perlu dipantau admin: transaksi, pembayaran, testimoni, produk, dan konten website.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[420px]">
                @foreach ($systemSummary as $system)
                    <article class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">
                        <div class="text-xl sm:text-2xl">
                            {{ $system['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $system['title'] }}
                        </p>

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $system['class'] }}">
                            {{ $system['value'] }}
                        </h3>
                    </article>
                @endforeach
            </div>
        </div>
    </article>

    {{-- MAIN STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-4">
        @foreach ($statistics as $stat)
            <article class="rounded-[22px] border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:rounded-3xl sm:p-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl sm:h-12 sm:w-12 {{ $stat['iconClass'] }}">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="rounded-full border border-green-500/20 bg-green-500/10 px-2.5 py-1 text-[10px] font-bold text-green-400">
                        Live
                    </span>
                </div>

                <p class="mt-5 text-xs text-gray-400 sm:text-sm">
                    {{ $stat['title'] }}
                </p>

                <h3 class="mt-2 break-words text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                    {{ $stat['value'] }}
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-gray-500">
                    {{ $stat['description'] }}
                </p>
            </article>
        @endforeach
    </div>

    {{-- QUICK ACTIONS --}}
    <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-xl font-black text-white sm:text-2xl">
                    Quick Actions
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Akses cepat fitur yang paling sering dipakai admin.
                </p>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-8">
            @foreach ($quickActions as $action)
                <a
                    href="{{ $action['url'] }}"
                    class="min-w-0 rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/40 hover:bg-white/10 sm:rounded-3xl sm:p-5">

                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl text-lg sm:h-12 sm:w-12 sm:text-xl {{ $action['class'] }}">
                        {{ $action['icon'] }}
                    </div>

                    <h3 class="mt-4 truncate text-sm font-black text-white sm:text-base">
                        {{ $action['title'] }}
                    </h3>

                    <p class="mt-1 truncate text-[11px] text-gray-500 sm:text-xs">
                        {{ $action['description'] }}
                    </p>
                </a>
            @endforeach
        </div>
    </article>

    {{-- ALERTS + CONTENT SUMMARY --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">

        <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Operational Alerts
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Prioritas pekerjaan yang perlu dicek admin.
                    </p>
                </div>
            </div>

            <div class="mt-5 grid gap-4 lg:grid-cols-3">
                @foreach ($alerts as $alert)
                    <article class="rounded-[24px] border p-5 {{ $alert['class'] }}">
                        <div class="flex items-start gap-3">
                            <div class="shrink-0 text-2xl">
                                {{ $alert['icon'] }}
                            </div>

                            <div>
                                <h3 class="font-black">
                                    {{ $alert['title'] }}
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed opacity-80">
                                    {{ $alert['description'] }}
                                </p>

                                <a
                                    href="{{ $alert['url'] }}"
                                    class="mt-4 inline-flex text-sm font-black underline underline-offset-4">
                                    {{ $alert['button'] }} →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </article>

        <aside class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">
            <h2 class="text-xl font-black text-white sm:text-2xl">
                Content Summary
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Ringkasan data konten dan customer.
            </p>

            <div class="mt-5 space-y-3">
                @foreach ($contentSummary as $item)
                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-xl">
                                {{ $item['icon'] }}
                            </div>

                            <p class="text-sm font-bold text-slate-300">
                                {{ $item['label'] }}
                            </p>
                        </div>

                        <p class="text-xl font-black text-white">
                            {{ number_format($item['value'], 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>

    {{-- PENDING TRANSACTIONS + PENDING TESTIMONIALS --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Pending Transactions --}}
        <article class="min-w-0 rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Pending Transactions
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Transaksi yang masih pending, paid, atau processing.
                    </p>
                </div>

                @if (Route::has('admin.transactions.index'))
                    <a
                        href="{{ route('admin.transactions.index') }}"
                        class="text-sm font-bold text-violet-400 transition hover:text-violet-300">
                        View All →
                    </a>
                @endif
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($pendingTransactions as $transaction)
                    <article class="rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:bg-white/10 sm:rounded-3xl">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-black text-white">
                                        {{ $transaction['game'] }}
                                    </h3>

                                    <span class="rounded-full border px-3 py-1 text-[10px] font-black {{ $transaction['statusClass'] }}">
                                        {{ $transaction['statusLabel'] }}
                                    </span>
                                </div>

                                <p class="mt-1 text-sm text-gray-400">
                                    {{ $transaction['product'] }}
                                </p>

                                <p class="mt-2 break-words text-xs font-bold text-violet-400">
                                    {{ $transaction['invoice'] }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-3 lg:min-w-[280px] lg:border-0 lg:pt-0">
                                <div>
                                    <p class="text-xs text-gray-500">Customer</p>
                                    <p class="mt-1 truncate text-sm font-bold text-white">
                                        {{ $transaction['customer'] }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Total</p>
                                    <p class="mt-1 text-sm font-black text-violet-300">
                                        {{ $transaction['total'] }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">Payment</p>
                                    <p class="mt-1 text-sm font-bold text-white">
                                        {{ $transaction['payment'] }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Time</p>
                                    <p class="mt-1 text-sm font-bold text-white">
                                        {{ $transaction['time'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-8 text-center">
                        <h3 class="text-xl font-black text-white">
                            Tidak ada transaksi pending
                        </h3>

                        <p class="mt-2 text-sm text-slate-400">
                            Semua transaksi sudah aman untuk saat ini.
                        </p>
                    </div>
                @endforelse
            </div>
        </article>

        {{-- Pending Testimonials --}}
        <article class="min-w-0 rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Pending Testimonials
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Testimoni customer yang menunggu approval admin.
                    </p>
                </div>

                @if (Route::has('admin.testimonials.index'))
                    <a
                        href="{{ route('admin.testimonials.index') }}"
                        class="text-sm font-bold text-violet-400 transition hover:text-violet-300">
                        Moderate →
                    </a>
                @endif
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($pendingTestimonials as $testimonial)
                    <article class="rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:bg-white/10 sm:rounded-3xl">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-yellow-500/20 bg-yellow-500/10 text-lg font-black text-yellow-300">
                                {{ strtoupper(mb_substr($testimonial->displayName(), 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="font-black text-white">
                                        {{ $testimonial->displayName() }}
                                    </h3>

                                    <span class="text-sm text-yellow-300">
                                        {{ $testimonial->ratingStars() }}
                                    </span>
                                </div>

                                @if ($testimonial->title)
                                    <p class="mt-2 font-bold text-slate-200">
                                        {{ $testimonial->title }}
                                    </p>
                                @endif

                                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                    {{ $testimonial->shortMessage(130) }}
                                </p>

                                <div class="mt-3 rounded-2xl border border-white/10 bg-slate-950/70 p-3">
                                    <p class="text-xs text-slate-500">
                                        Produk Dibeli
                                    </p>

                                    <p class="mt-1 text-sm font-black text-white">
                                        {{ $testimonial->product?->name ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $testimonial->game?->name ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-8 text-center">
                        <h3 class="text-xl font-black text-white">
                            Tidak ada testimoni pending
                        </h3>

                        <p class="mt-2 text-sm text-slate-400">
                            Semua testimoni sudah dimoderasi.
                        </p>
                    </div>
                @endforelse
            </div>
        </article>
    </div>

    {{-- RECENT TRANSACTIONS + TOP PRODUCTS --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_390px]">

        {{-- Recent Transactions --}}
        <article class="min-w-0 rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Recent Transactions
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Transaksi terbaru yang masuk ke sistem.
                    </p>
                </div>

                @if (Route::has('admin.transactions.index'))
                    <a
                        href="{{ route('admin.transactions.index') }}"
                        class="text-sm font-bold text-violet-400 transition hover:text-violet-300">
                        View All →
                    </a>
                @endif
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($recentTransactions as $transaction)
                    <article class="rounded-[20px] border border-white/10 bg-white/5 p-4 transition hover:bg-white/10 sm:rounded-3xl">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-black text-white">
                                        {{ $transaction['game'] }}
                                    </h3>

                                    <span class="rounded-full border px-3 py-1 text-[10px] font-black {{ $transaction['statusClass'] }}">
                                        {{ $transaction['statusLabel'] }}
                                    </span>
                                </div>

                                <p class="mt-1 text-sm text-gray-400">
                                    {{ $transaction['product'] }}
                                </p>

                                <p class="mt-2 break-words text-xs font-bold text-violet-400">
                                    {{ $transaction['invoice'] }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-3 lg:min-w-[280px] lg:border-0 lg:pt-0">
                                <div>
                                    <p class="text-xs text-gray-500">Customer</p>
                                    <p class="mt-1 truncate text-sm font-bold text-white">
                                        {{ $transaction['customer'] }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Total</p>
                                    <p class="mt-1 text-sm font-black text-violet-300">
                                        {{ $transaction['total'] }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">Payment</p>
                                    <p class="mt-1 text-sm font-bold text-white">
                                        {{ $transaction['payment'] }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Time</p>
                                    <p class="mt-1 text-sm font-bold text-white">
                                        {{ $transaction['time'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-8 text-center">
                        <h3 class="text-xl font-black text-white">
                            Belum ada transaksi
                        </h3>

                        <p class="mt-2 text-sm text-slate-400">
                            Transaksi terbaru akan tampil di sini.
                        </p>
                    </div>
                @endforelse
            </div>
        </article>

        {{-- Top Products --}}
        <aside class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">
            <h2 class="text-xl font-black text-white sm:text-2xl">
                Top Products
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Produk terlaris berdasarkan transaksi sukses.
            </p>

            <div class="mt-5 space-y-4">
                @forelse ($topProducts as $product)
                    <article class="rounded-[22px] border border-white/10 bg-white/5 p-4">
                        <div class="flex items-start gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">
                                {{ $product['icon'] }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="truncate font-black text-white">
                                    {{ $product['product'] }}
                                </h3>

                                <p class="mt-1 truncate text-sm text-gray-400">
                                    {{ $product['game'] }}
                                </p>

                                <div class="mt-3 flex flex-wrap justify-between gap-3 text-xs">
                                    <span class="font-bold text-cyan-300">
                                        {{ $product['ordersLabel'] }}
                                    </span>

                                    <span class="font-black text-emerald-300">
                                        {{ $product['revenue'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-8 text-center">
                        <h3 class="text-xl font-black text-white">
                            Belum ada produk terlaris
                        </h3>

                        <p class="mt-2 text-sm text-slate-400">
                            Data akan muncul setelah ada transaksi sukses.
                        </p>
                    </div>
                @endforelse
            </div>
        </aside>
    </div>

</section>

@endsection