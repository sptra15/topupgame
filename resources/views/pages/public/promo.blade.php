@extends('layouts.public')

@section('content')

<div
    x-data="{
        async copyVoucher(code) {
            if (! code) {
                showToast(
                    'warning',
                    'Voucher belum tersedia untuk promo ini.'
                );

                return;
            }

            if (! navigator.clipboard) {
                showToast(
                    'info',
                    `Salin kode voucher secara manual: ${code}`
                );

                return;
            }

            try {
                await navigator
                    .clipboard
                    .writeText(
                        code
                    );

                showToast(
                    'success',
                    `Kode voucher ${code} berhasil disalin.`
                );
            } catch (error) {
                showToast(
                    'warning',
                    `Salin kode voucher secara manual: ${code}`
                );
            }
        }
    }">

    {{-- =========================================================
        HERO
    ========================================================== --}}
    <section class="relative overflow-hidden border-b border-white/10">

        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.22),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(234,179,8,0.10),transparent_34%)]">
        </div>

        <div class="relative mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">

            <span class="app-badge app-badge-yellow">

                🎁 Promo & Voucher

            </span>

            <h1 class="mt-5 max-w-4xl text-4xl font-black leading-[1.08] text-white sm:text-5xl lg:text-6xl">

                Temukan Promo Top Up
                <span class="gradient-text block">
                    yang Sesuai dengan Akunmu
                </span>

            </h1>

            <p class="mt-5 max-w-3xl text-sm leading-relaxed text-gray-300 sm:text-base">

                Periksa campaign aktif maupun terjadwal.
                Voucher dapat memiliki target guest, user login, member,
                atau seluruh customer.

            </p>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">

                <a
                    href="{{ route('games.index') }}"
                    class="app-btn app-btn-primary">

                    🎮 Mulai Top Up

                </a>

                <a
                    href="{{ route('transaction.check') }}"
                    class="app-btn app-btn-secondary">

                    🔍 Cek Transaksi

                </a>

            </div>

        </div>

    </section>

    {{-- =========================================================
        PROMO LIST
    ========================================================== --}}
    <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <span class="app-badge app-badge-violet">

                    📣 Campaign Tersedia

                </span>

                <h2 class="mt-4 text-3xl font-black text-white">

                    Promo untuk Customer

                </h2>

                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400">

                    Pilih promo, salin voucher jika tersedia,
                    lalu lanjutkan menuju halaman detail game.

                </p>

            </div>

            <span class="app-badge app-badge-cyan">

                {{ $promos->count() }} Campaign

            </span>

        </div>

        <div class="mt-7 grid grid-cols-1 gap-5 lg:grid-cols-2">

            @forelse ($promos as $promo)

                @php
                    $primaryVoucher =
                        $promo->primaryVoucher();

                    $terms =
                        is_array(
                            $promo->terms
                        )
                            ? $promo->terms
                            : [];
                @endphp

                <article class="app-card overflow-hidden">

                    {{-- =================================================
                        CARD HEADER
                    ================================================== --}}
                    <div class="relative overflow-hidden bg-linear-to-br {{ $promo->banner_gradient ?: 'from-violet-700 via-indigo-800 to-slate-950' }} p-5 sm:p-6">

                        <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl">
                        </div>

                        <div class="relative flex items-start justify-between gap-4">

                            <div class="flex min-w-0 items-start gap-4">

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-3xl backdrop-blur-xl">

                                    {{ $promo->icon ?: '🎁' }}

                                </div>

                                <div class="min-w-0">

                                    <p class="text-xs font-bold uppercase tracking-widest text-white/65">

                                        {{ $promo->category_label ?: 'Special Promo' }}

                                    </p>

                                    <h3 class="mt-2 wrap-break-word text-xl font-black text-white sm:text-2xl">

                                        {{ $promo->title }}

                                    </h3>

                                    <p class="mt-2 text-xs text-white/70">

                                        {{ $promo->periodLabel() }}

                                    </p>

                                </div>

                            </div>

                            @if ($promo->badge_text)

                                <span class="max-w-28 truncate rounded-full border border-white/10 bg-black/20 px-3 py-1.5 text-[10px] font-black text-white backdrop-blur-xl">

                                    {{ $promo->badge_text }}

                                </span>

                            @endif

                        </div>

                    </div>

                    {{-- =================================================
                        CARD BODY
                    ================================================== --}}
                    <div class="p-5 sm:p-6">

                        <div class="flex flex-wrap gap-2">

                            <span class="rounded-full border px-3 py-1.5 text-[10px] font-black {{ $promo->lifecycleClass() }}">

                                {{ $promo->lifecycleLabel() }}

                            </span>

                            <span class="app-badge app-badge-violet">

                                {{ $promo->audienceLabel() }}

                            </span>

                            <span class="app-badge">

                                🎮 {{ $promo->gameTargetLabel() }}

                            </span>

                        </div>

                        <p class="mt-5 text-sm leading-relaxed text-gray-400">

                            {{ $promo->description }}

                        </p>

                        {{-- =============================================
                            VOUCHER
                        ============================================== --}}
                        @if ($primaryVoucher)

                            <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                                <p class="text-xs font-bold uppercase tracking-widest text-yellow-300">

                                    Voucher Code

                                </p>

                                <div class="mt-3 flex flex-col gap-3 min-[430px]:flex-row min-[430px]:items-center min-[430px]:justify-between">

                                    <p class="wrap-break-word text-xl font-black text-white">

                                        {{ $primaryVoucher->code }}

                                    </p>

                                    <button
                                        type="button"
                                        @click="copyVoucher(@js($primaryVoucher->code))"
                                        class="app-btn border border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20">

                                        📋 Salin Kode

                                    </button>

                                </div>

                                <p class="mt-3 text-xs leading-relaxed text-yellow-100/70">

                                    {{ $primaryVoucher->discountLabel() }}
                                    • Minimal pembelian
                                    Rp {{ number_format(
                                        (float) $primaryVoucher->min_purchase,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>

                        @else

                            <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-sm text-gray-400">

                                    Promo ini tidak memerlukan kode voucher khusus.

                                </p>

                            </div>

                        @endif

                        {{-- =============================================
                            TERMS
                        ============================================== --}}
                        @if (count($terms) > 0)

                            <div class="mt-5">

                                <p class="text-sm font-black text-white">

                                    Syarat Singkat

                                </p>

                                <ul class="mt-3 space-y-2">

                                    @foreach (array_slice($terms, 0, 3) as $term)

                                        <li class="flex items-start gap-2 text-xs leading-relaxed text-gray-400">

                                            <span class="mt-0.5 text-violet-300">
                                                •
                                            </span>

                                            <span>
                                                {{ $term }}
                                            </span>

                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif

                        <a
                            href="{{ $promo->destinationUrl() }}"
                            class="app-btn app-btn-primary mt-6 w-full">

                            Gunakan Promo →

                        </a>

                    </div>

                </article>

            @empty

                <article class="app-card col-span-full p-8 text-center">

                    <div class="text-5xl">
                        🎁
                    </div>

                    <h2 class="mt-5 text-2xl font-black text-white">

                        Promo Belum Tersedia

                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">

                        Belum ada promo publik yang aktif atau terjadwal.
                        Silakan periksa kembali nanti.

                    </p>

                    <a
                        href="{{ route('games.index') }}"
                        class="app-btn app-btn-primary mt-6">

                        Lihat Semua Game

                    </a>

                </article>

            @endforelse

        </div>

    </section>

</div>

@endsection
