@extends('layouts.public')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | CHECKOUT PAGE SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    */

    $siteSettings =
        $siteSettings
        ??
        [];

    $brandSettings =
        $brandSettings
        ??
        [];

    $checkoutSettings =
        $checkoutSettings
        ??
        [];

    $contactSettings =
        $contactSettings
        ??
        [];

    $siteName =
        trim(
            (string) (
                $siteSettings['site_name']
                ??
                config(
                    'app.name',
                    'IBAYSTORE'
                )
            )
        );

    $siteTagline =
        trim(
            (string) (
                $siteSettings['site_tagline']
                ??
                'Top Up Game Online Cepat, Aman, dan Terpercaya'
            )
        );

    $logoText =
        trim(
            (string) (
                $brandSettings['logo_text']
                ??
                $siteName
            )
        );

    $guestCheckoutEnabled =
        (bool) (
            $checkoutSettings['guest_checkout_enabled']
            ??
            true
        );

    $userCheckoutEnabled =
        (bool) (
            $checkoutSettings['user_checkout_enabled']
            ??
            true
        );

    $walletPaymentEnabled =
        (bool) (
            $checkoutSettings['wallet_payment_enabled']
            ??
            true
        );

    $voucherEnabled =
        (bool) (
            $checkoutSettings['voucher_enabled']
            ??
            true
        );

    $checkoutNote =
        trim(
            (string) (
                $checkoutSettings['checkout_note']
                ??
                'Pastikan data akun game sudah benar sebelum melakukan pembayaran.'
            )
        );

    $transactionExpiryMinutes =
        (int) (
            $checkoutSettings['transaction_expiry_minutes']
            ??
            60
        );

    $supportWhatsapp =
        trim(
            (string) (
                $contactSettings['whatsapp']
                ??
                ''
            )
        );

    $supportWhatsappUrl =
        trim(
            (string) (
                $contactSettings['whatsapp_url']
                ??
                '#'
            )
        );

    $supportEmail =
        trim(
            (string) (
                $contactSettings['email']
                ??
                ''
            )
        );

    $isLoggedIn =
        auth()
            ->check();

    $canCheckoutNow =
        $isLoggedIn
            ? $userCheckoutEnabled
            : $guestCheckoutEnabled;

    $checkoutModeLabel =
        $isLoggedIn
            ? 'User Checkout'
            : 'Guest Checkout';

    $checkoutModeDescription =
        $isLoggedIn
            ? 'Kamu sedang login. Riwayat transaksi akan tersimpan di akun.'
            : 'Kamu bisa top up tanpa membuat akun jika guest checkout aktif.';

    $gamesUrl =
        Route::has('games.index')
            ? route('games.index')
            : url('/games');

    $transactionCheckUrl =
        Route::has('transaction.check')
            ? route('transaction.check')
            : url('/cek-transaksi');

    $loginUrl =
        Route::has('login')
            ? route('login')
            : url('/login');

    $registerUrl =
        Route::has('register')
            ? route('register')
            : url('/register');

    $walletUrl =
        Route::has('dashboard.wallet')
            ? route('dashboard.wallet')
            : (
                Route::has('wallet.index')
                    ? route('wallet.index')
                    : url('/dashboard/wallet')
            );

    $featureCards = [
        [
            'icon' =>
                '👤',

            'title' =>
                'Guest Checkout',

            'description' =>
                'Pelanggan bisa top up tanpa login jika fitur ini aktif.',

            'enabled' =>
                $guestCheckoutEnabled,

            'enabled_label' =>
                'Aktif',

            'disabled_label' =>
                'Nonaktif',
        ],
        [
            'icon' =>
                '🔐',

            'title' =>
                'User Checkout',

            'description' =>
                'Pelanggan login bisa melakukan transaksi dan menyimpan riwayat.',

            'enabled' =>
                $userCheckoutEnabled,

            'enabled_label' =>
                'Aktif',

            'disabled_label' =>
                'Nonaktif',
        ],
        [
            'icon' =>
                '💳',

            'title' =>
                'Wallet Payment',

            'description' =>
                'Pembayaran memakai saldo wallet customer.',

            'enabled' =>
                $walletPaymentEnabled,

            'enabled_label' =>
                'Aktif',

            'disabled_label' =>
                'Nonaktif',
        ],
        [
            'icon' =>
                '🎟️',

            'title' =>
                'Voucher',

            'description' =>
                'Customer bisa menggunakan kode voucher saat checkout.',

            'enabled' =>
                $voucherEnabled,

            'enabled_label' =>
                'Aktif',

            'disabled_label' =>
                'Nonaktif',
        ],
    ];

    $steps = [
        [
            'number' =>
                '01',

            'title' =>
                'Pilih Game',

            'description' =>
                'Buka daftar game, lalu pilih game yang ingin kamu top up.',
        ],
        [
            'number' =>
                '02',

            'title' =>
                'Pilih Nominal',

            'description' =>
                'Pilih produk atau nominal top up yang tersedia pada game tersebut.',
        ],
        [
            'number' =>
                '03',

            'title' =>
                'Isi Data Akun',

            'description' =>
                'Masukkan User ID, Server ID jika diperlukan, dan email invoice.',
        ],
        [
            'number' =>
                '04',

            'title' =>
                'Bayar & Selesai',

            'description' =>
                'Selesaikan pembayaran melalui Midtrans atau saldo wallet jika tersedia.',
        ],
    ];
@endphp

<section class="relative overflow-hidden py-14 sm:py-20">

    {{-- Background --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div class="absolute -left-32 top-20 h-80 w-80 rounded-full bg-violet-600/20 blur-3xl"></div>
        <div class="absolute -right-32 bottom-20 h-80 w-80 rounded-full bg-cyan-500/20 blur-3xl"></div>
        <div class="absolute inset-0 bg-linear-to-br from-slate-950 via-slate-950 to-violet-950/30"></div>

    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- =====================================================
            HERO
        ====================================================== --}}
        <div class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/80 shadow-2xl shadow-black/30 backdrop-blur-xl">

            <div class="relative overflow-hidden p-6 sm:p-10 lg:p-14">

                <div class="absolute inset-0 bg-linear-to-br from-violet-600/15 via-fuchsia-500/10 to-cyan-500/10"></div>
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>

                <div class="relative z-10 grid gap-10 lg:grid-cols-12 lg:items-center">

                    <div class="lg:col-span-7">

                        <div class="mb-6 inline-flex items-center gap-2 rounded-full border px-5 py-3 text-xs font-black uppercase tracking-widest
                            {{ $canCheckoutNow ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200' : 'border-rose-400/20 bg-rose-500/10 text-rose-200' }}">

                            <span class="h-2.5 w-2.5 rounded-full {{ $canCheckoutNow ? 'bg-emerald-400 shadow-lg shadow-emerald-400/50' : 'bg-rose-400 shadow-lg shadow-rose-400/50' }}"></span>

                            {{ $checkoutModeLabel }}
                            {{ $canCheckoutNow ? 'Aktif' : 'Nonaktif' }}

                        </div>

                        <h1 class="max-w-4xl text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-7xl">

                            Checkout Top Up Game

                        </h1>

                        <p class="mt-6 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">

                            {{ $checkoutModeDescription }}
                            Pilih game terlebih dahulu agar nominal, data akun, metode pembayaran,
                            dan voucher dapat disesuaikan otomatis.

                        </p>

                        @if ($siteTagline !== '')

                            <p class="mt-4 text-sm font-semibold text-slate-500">

                                {{ $logoText }} — {{ $siteTagline }}

                            </p>

                        @endif

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                            <a
                                href="{{ $gamesUrl }}"
                                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-7 py-4 text-sm font-black text-white shadow-xl shadow-violet-950/30 transition hover:bg-violet-700">

                                Pilih Game Sekarang

                            </a>

                            <a
                                href="{{ $transactionCheckUrl }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-7 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">

                                Cek Transaksi

                            </a>

                            @guest

                                <a
                                    href="{{ $loginUrl }}"
                                    class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-7 py-4 text-sm font-black text-slate-200 transition hover:bg-white/10">

                                    Login

                                </a>

                            @endguest

                        </div>

                    </div>

                    <div class="lg:col-span-5">

                        <div class="rounded-4xl border border-white/10 bg-slate-950/60 p-5 shadow-2xl shadow-black/20 sm:p-6">

                            <div class="flex items-start gap-4">

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-violet-400/20 bg-violet-500/10 text-2xl">
                                    🧾
                                </div>

                                <div>

                                    <h2 class="text-xl font-black text-white">
                                        Catatan Checkout
                                    </h2>

                                    <p class="mt-2 text-sm leading-7 text-slate-400">
                                        {{ $checkoutNote }}
                                    </p>

                                </div>

                            </div>

                            <div class="mt-6 grid gap-3">

                                <div class="flex items-center justify-between gap-4 rounded-3xl border border-white/10 bg-white/5 px-4 py-4">

                                    <span class="text-sm font-bold text-slate-400">
                                        Batas Pembayaran
                                    </span>

                                    <span class="text-sm font-black text-white">
                                        {{ $transactionExpiryMinutes }} menit
                                    </span>

                                </div>

                                <div class="flex items-center justify-between gap-4 rounded-3xl border border-white/10 bg-white/5 px-4 py-4">

                                    <span class="text-sm font-bold text-slate-400">
                                        Mode Saat Ini
                                    </span>

                                    <span class="text-sm font-black {{ $canCheckoutNow ? 'text-emerald-300' : 'text-rose-300' }}">
                                        {{ $canCheckoutNow ? 'Bisa Checkout' : 'Checkout Ditutup' }}
                                    </span>

                                </div>

                                <div class="flex items-center justify-between gap-4 rounded-3xl border border-white/10 bg-white/5 px-4 py-4">

                                    <span class="text-sm font-bold text-slate-400">
                                        Pembayaran
                                    </span>

                                    <span class="text-sm font-black text-violet-300">
                                        Midtrans / Wallet
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- =====================================================
            IF CHECKOUT DISABLED
        ====================================================== --}}
        @unless ($canCheckoutNow)

            <div class="mt-6 rounded-4xl border border-rose-400/20 bg-rose-500/10 p-6 shadow-2xl shadow-black/10 sm:p-8">

                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                    <div class="flex gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-rose-400/20 bg-rose-500/10 text-2xl">
                            ⛔
                        </div>

                        <div>

                            <h2 class="text-xl font-black text-white">
                                Checkout sedang dinonaktifkan
                            </h2>

                            <p class="mt-2 max-w-3xl text-sm leading-7 text-rose-100/80">

                                @auth
                                    User checkout sedang dinonaktifkan oleh administrator.
                                @else
                                    Guest checkout sedang dinonaktifkan. Silakan login atau hubungi support.
                                @endauth

                            </p>

                        </div>

                    </div>

                    @guest

                        <div class="flex flex-col gap-3 sm:flex-row">

                            <a
                                href="{{ $loginUrl }}"
                                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white transition hover:bg-violet-700">
                                Login
                            </a>

                            <a
                                href="{{ $registerUrl }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                                Register
                            </a>

                        </div>

                    @endguest

                </div>

            </div>

        @endunless

        {{-- =====================================================
            FEATURE STATUS
        ====================================================== --}}
        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            @foreach ($featureCards as $feature)

                <article class="rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-white/5 text-2xl">
                            {{ $feature['icon'] }}
                        </div>

                        <span class="rounded-full border px-3 py-1 text-xs font-black
                            {{ $feature['enabled'] ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200' : 'border-rose-400/20 bg-rose-500/10 text-rose-200' }}">

                            {{ $feature['enabled'] ? $feature['enabled_label'] : $feature['disabled_label'] }}

                        </span>

                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        {{ $feature['title'] }}
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-400">
                        {{ $feature['description'] }}
                    </p>

                </article>

            @endforeach

        </div>

        {{-- =====================================================
            CHECKOUT STEPS
        ====================================================== --}}
        <div class="mt-8 rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

            <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    <div class="mb-3 inline-flex rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-widest text-violet-200">
                        Cara Checkout
                    </div>

                    <h2 class="text-2xl font-black text-white sm:text-3xl">
                        Mulai transaksi dari halaman game
                    </h2>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-400">
                        Setiap game bisa memiliki form ID berbeda, produk berbeda, dan nominal berbeda.
                        Karena itu checkout dilakukan dari detail game agar lebih aman.
                    </p>

                </div>

                <a
                    href="{{ $gamesUrl }}"
                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white transition hover:bg-violet-700">
                    Buka Daftar Game
                </a>

            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                @foreach ($steps as $step)

                    <article class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black text-white">
                            {{ $step['number'] }}
                        </div>

                        <h3 class="mt-5 text-lg font-black text-white">
                            {{ $step['title'] }}
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-400">
                            {{ $step['description'] }}
                        </p>

                    </article>

                @endforeach

            </div>

        </div>

        {{-- =====================================================
            WALLET + VOUCHER INFO
        ====================================================== --}}
        <div class="mt-8 grid gap-6 lg:grid-cols-2">

            <article class="rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

                <div class="flex gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-cyan-400/20 bg-cyan-500/10 text-2xl">
                        💳
                    </div>

                    <div>

                        <h2 class="text-xl font-black text-white">
                            Pembayaran Wallet
                        </h2>

                        <p class="mt-2 text-sm leading-7 text-slate-400">

                            @if ($walletPaymentEnabled)
                                Wallet aktif. Customer login dapat membayar langsung menggunakan saldo wallet jika saldo mencukupi.
                            @else
                                Wallet payment sedang dinonaktifkan oleh administrator.
                            @endif

                        </p>

                    </div>

                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                    @auth

                        <a
                            href="{{ $walletUrl }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/15">
                            Lihat Wallet
                        </a>

                    @else

                        <a
                            href="{{ $loginUrl }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/15">
                            Login untuk Wallet
                        </a>

                    @endauth

                </div>

            </article>

            <article class="rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

                <div class="flex gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-amber-400/20 bg-amber-500/10 text-2xl">
                        🎟️
                    </div>

                    <div>

                        <h2 class="text-xl font-black text-white">
                            Voucher & Promo
                        </h2>

                        <p class="mt-2 text-sm leading-7 text-slate-400">

                            @if ($voucherEnabled)
                                Voucher aktif. Kode voucher bisa digunakan saat checkout jika memenuhi syarat promo.
                            @else
                                Voucher sedang dinonaktifkan oleh administrator.
                            @endif

                        </p>

                    </div>

                </div>

                <div class="mt-6">

                    <a
                        href="{{ Route::has('promo.index') ? route('promo.index') : url('/promo') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 px-5 py-3 text-sm font-black text-amber-200 transition hover:bg-amber-500/15">
                        Lihat Promo
                    </a>

                </div>

            </article>

        </div>

        {{-- =====================================================
            SUPPORT
        ====================================================== --}}
        <div class="mt-8 rounded-4xl border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/10 backdrop-blur-xl sm:p-8">

            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                <div class="flex gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-emerald-400/20 bg-emerald-500/10 text-2xl">
                        💬
                    </div>

                    <div>

                        <h2 class="text-xl font-black text-white">
                            Butuh Bantuan Checkout?
                        </h2>

                        <p class="mt-2 max-w-3xl text-sm leading-7 text-slate-400">
                            Hubungi support jika transaksi gagal, pembayaran tidak muncul, atau invoice tidak ditemukan.
                        </p>

                    </div>

                </div>

                <div class="flex flex-col gap-3 sm:flex-row">

                    @if ($supportWhatsapp !== '')

                        <a
                            href="{{ $supportWhatsappUrl ?: '#' }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-black text-white transition hover:bg-emerald-700">
                            WhatsApp Support
                        </a>

                    @endif

                    @if ($supportEmail !== '')

                        <a
                            href="mailto:{{ $supportEmail }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/10">
                            Email Support
                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection