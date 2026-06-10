@extends('layouts.public')

@section('content')

{{-- =============================================================
    HERO
============================================================== --}}
<section class="relative overflow-hidden">

    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.22),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.12),transparent_34%)]">
    </div>

    <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:min-h-[690px] lg:grid-cols-2 lg:items-center lg:gap-14 lg:px-8 lg:py-20">

        {{-- =====================================================
            LEFT CONTENT
        ====================================================== --}}
        <div class="min-w-0">

            <span class="app-badge app-badge-violet">

                ⚡ Top Up Cepat, Aman, dan Praktis

            </span>

            <h1 class="mt-6 text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl xl:text-7xl">

                Top Up Game Favoritmu

                <span class="gradient-text block">
                    Tanpa Ribet
                </span>

            </h1>

            <p class="mt-6 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">

                Pilih game, tentukan nominal top up, isi data akun,
                lalu selesaikan pembayaran menggunakan metode yang tersedia.
                Guest tetap dapat melakukan transaksi tanpa membuat akun.

            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">

                <a
                    href="{{ route('games.index') }}"
                    class="app-btn app-btn-primary">

                    🎮 Pilih Game Sekarang

                </a>

                <a
                    href="{{ route('transaction.check') }}"
                    class="app-btn app-btn-secondary">

                    🔍 Cek Status Transaksi

                </a>

            </div>

            <div class="mt-9 grid grid-cols-1 gap-3 min-[390px]:grid-cols-3">

                @foreach ([
                    [
                        'value' => '100+',
                        'label' => 'Game Populer',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'value' => '24/7',
                        'label' => 'Proses Otomatis',
                        'class' => 'text-cyan-300',
                    ],
                    [
                        'value' => 'Aman',
                        'label' => 'Pembayaran',
                        'class' => 'text-green-300',
                    ],
                ] as $stat)

                    <article class="app-card-soft p-4 backdrop-blur-xl">

                        <p class="text-xl font-black {{ $stat['class'] }} sm:text-2xl">

                            {{ $stat['value'] }}

                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-gray-400 sm:text-sm">

                            {{ $stat['label'] }}

                        </p>

                    </article>

                @endforeach

            </div>

        </div>

        {{-- =====================================================
            QUICK SEARCH CARD
        ====================================================== --}}
        <div class="relative min-w-0">

            <div class="pointer-events-none absolute inset-0 rounded-[36px] bg-violet-600/15 blur-3xl">
            </div>

            <article class="app-surface relative overflow-hidden rounded-[30px] p-5 sm:rounded-[36px] sm:p-7">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <p class="app-kicker">
                            Quick Top Up
                        </p>

                        <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">

                            Cari Game Favoritmu

                        </h2>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">

                            Masukkan nama game atau buka seluruh katalog.

                        </p>

                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-2xl">

                        🎮

                    </div>

                </div>

                <form
                    action="{{ route('games.index') }}"
                    method="GET"
                    class="mt-6">

                    <label
                        for="homepage_game_search"
                        class="app-label">

                        Nama Game

                    </label>

                    <div class="relative mt-3">

                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center">

                            🔍

                        </span>

                        <input
                            id="homepage_game_search"
                            name="q"
                            type="search"
                            placeholder="Contoh: Mobile Legends"
                            class="app-input pl-12">

                    </div>

                    <button
                        type="submit"
                        class="app-btn app-btn-primary mt-4 w-full">

                        Cari Game →

                    </button>

                </form>

                <div class="mt-6">

                    <p class="text-sm font-black text-gray-300">

                        Shortcut Kategori

                    </p>

                    <div class="mt-3 grid grid-cols-2 gap-3">

                        @foreach ([
                            [
                                'label' => 'Mobile Games',
                                'icon' => '📱',
                            ],
                            [
                                'label' => 'PC Games',
                                'icon' => '🖥️',
                            ],
                            [
                                'label' => 'Voucher Game',
                                'icon' => '🎟️',
                            ],
                            [
                                'label' => 'Promo Terbaru',
                                'icon' => '🎁',
                            ],
                        ] as $shortcut)

                            <a
                                href="{{ route('games.index') }}"
                                class="rounded-2xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/30 hover:bg-white/10">

                                <span class="text-xl">

                                    {{ $shortcut['icon'] }}

                                </span>

                                <p class="mt-3 text-sm font-black text-white">

                                    {{ $shortcut['label'] }}

                                </p>

                            </a>

                        @endforeach

                    </div>

                </div>

                <a
                    href="{{ route('games.index') }}"
                    class="app-btn app-btn-secondary mt-5 w-full">

                    Lihat Semua Game

                </a>

            </article>

        </div>

    </div>

</section>

{{-- =============================================================
    TRUST STRIP
============================================================== --}}
<section class="border-y border-white/10 bg-slate-900/55">

    <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-4 px-4 py-6 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">

        @foreach ([
            [
                'icon' => '⚡',
                'title' => 'Proses Cepat',
                'description' => 'Pesanan diproses setelah pembayaran diterima.',
            ],
            [
                'icon' => '🔒',
                'title' => 'Pembayaran Aman',
                'description' => 'Gunakan metode pembayaran yang tersedia.',
            ],
            [
                'icon' => '🎮',
                'title' => 'Banyak Pilihan Game',
                'description' => 'Katalog dapat dikelola melalui admin panel.',
            ],
            [
                'icon' => '🔍',
                'title' => 'Cek Transaksi',
                'description' => 'Pantau invoice tanpa harus membuat akun.',
            ],
        ] as $feature)

            <article class="flex gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-500/10 text-xl">

                    {{ $feature['icon'] }}

                </div>

                <div>

                    <h2 class="text-sm font-black text-white">

                        {{ $feature['title'] }}

                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-gray-400">

                        {{ $feature['description'] }}

                    </p>

                </div>

            </article>

        @endforeach

    </div>

</section>

{{-- =============================================================
    HOW IT WORKS
============================================================== --}}
<section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

        <div>

            <span class="app-badge app-badge-cyan">

                🚀 Cara Top Up

            </span>

            <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">

                Selesaikan Transaksi
                <span class="gradient-text">
                    dalam Empat Langkah
                </span>

            </h2>

        </div>

        <p class="max-w-xl text-sm leading-relaxed text-gray-400">

            Alur sederhana agar guest maupun user login dapat membeli
            produk game tanpa merasa kebingungan.

        </p>

    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'number' => '01',
                'icon' => '🎮',
                'title' => 'Pilih Game',
                'description' => 'Cari game dari katalog berdasarkan kebutuhan Anda.',
            ],
            [
                'number' => '02',
                'icon' => '💎',
                'title' => 'Pilih Nominal',
                'description' => 'Tentukan produk atau nominal top up yang tersedia.',
            ],
            [
                'number' => '03',
                'icon' => '💳',
                'title' => 'Bayar Pesanan',
                'description' => 'Pilih metode pembayaran dan buat invoice transaksi.',
            ],
            [
                'number' => '04',
                'icon' => '✅',
                'title' => 'Pantau Status',
                'description' => 'Cek transaksi menggunakan invoice dan email.',
            ],
        ] as $step)

            <article class="app-card app-card-hover p-5 sm:p-6">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">

                        {{ $step['icon'] }}

                    </div>

                    <span class="text-xl font-black text-white/10">

                        {{ $step['number'] }}

                    </span>

                </div>

                <h3 class="mt-5 text-lg font-black text-white">

                    {{ $step['title'] }}

                </h3>

                <p class="mt-3 text-sm leading-relaxed text-gray-400">

                    {{ $step['description'] }}

                </p>

            </article>

        @endforeach

    </div>

</section>

{{-- =============================================================
    PROMO CTA
============================================================== --}}
<section class="border-y border-white/10 bg-slate-900/55">

    <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-6 px-4 py-12 sm:px-6 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center lg:px-8">

        <div>

            <span class="app-badge app-badge-yellow">

                🎁 Voucher & Promo

            </span>

            <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">

                Periksa Promo Sebelum Melakukan Top Up

            </h2>

            <p class="mt-4 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">

                Gunakan kode voucher yang sesuai dengan tipe akun Anda.
                Tersedia campaign untuk guest, user login, dan member aktif.

            </p>

        </div>

        <a
            href="{{ route('promo.index') }}"
            class="app-btn app-btn-primary">

            Lihat Promo →

        </a>

    </div>

</section>

{{-- =============================================================
    FINAL CTA
============================================================== --}}
<section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

    <article class="relative overflow-hidden rounded-[30px] border border-violet-500/20 bg-violet-500/10 p-6 sm:p-8 lg:p-10">

        <div class="pointer-events-none absolute -right-14 -top-14 h-52 w-52 rounded-full bg-cyan-500/10 blur-3xl">
        </div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <p class="app-kicker">
                    Mulai Sekarang
                </p>

                <h2 class="mt-3 text-3xl font-black text-white sm:text-4xl">

                    Siap Melakukan Top Up?

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">

                    Buka katalog game dan pilih produk yang sesuai dengan kebutuhan Anda.

                </p>

            </div>

            <div class="flex flex-col gap-3 sm:flex-row">

                <a
                    href="{{ route('games.index') }}"
                    class="app-btn app-btn-primary">

                    🎮 Pilih Game

                </a>

                @guest

                    <a
                        href="{{ route('register') }}"
                        class="app-btn app-btn-secondary">

                        Buat Akun

                    </a>

                @endguest

            </div>

        </div>

    </article>

</section>

@endsection
