@extends('layouts.dashboard')

@section('content')

@php
    $userName =
        trim(
            (string) $user->name
        );

    $userInitials =
        collect(
            preg_split(
                '/\s+/',
                $userName
            ) ?: []
        )
            ->filter()
            ->take(2)
            ->map(
                fn (string $word): string =>
                    strtoupper(
                        substr(
                            $word,
                            0,
                            1
                        )
                    )
            )
            ->implode('');

    $userInitials =
        $userInitials !== ''
            ? $userInitials
            : 'U';

    $isMember =
        $user->isMemberActive();
@endphp

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Customer Dashboard
            </p>

            <h1 class="app-title mt-3">
                Ringkasan Akun
            </h1>

            <p class="app-description mt-3">
                Pantau transaksi, akses promo, dan lakukan top up game
                menggunakan akun IBAYSTORE Anda.
            </p>

        </div>

        <div class="app-page-header-actions">

            <a
                href="{{ route('games.index') }}"
                class="app-btn app-btn-primary">

                🎮 Top Up Sekarang

            </a>

        </div>

    </div>

    {{-- =========================================================
        SUPER ADMIN PREVIEW NOTICE
    ========================================================== --}}
    @if ($isSuperAdminPreview)

        <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

            <div class="flex items-start gap-3">

                <div class="text-xl">
                    👁️
                </div>

                <div>

                    <h2 class="font-black text-violet-200">
                        Mode Preview Super Admin
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-violet-100/70">
                        Halaman ini menampilkan dashboard customer berdasarkan akun
                        super admin yang sedang login. Data transaksi dapat kosong karena
                        akun super admin bukan akun customer biasa.
                    </p>

                </div>

            </div>

        </article>

    @endif

    {{-- =========================================================
        PROFILE HERO
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-[30px] border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -bottom-24 left-16 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="flex min-w-0 flex-col gap-4 min-[440px]:flex-row min-[440px]:items-center">

                <div class="flex h-18 w-18 shrink-0 items-center justify-center rounded-[22px] border border-white/10 bg-white/10 text-2xl font-black backdrop-blur-xl sm:h-20 sm:w-20 sm:rounded-[26px] sm:text-3xl">

                    {{ $userInitials }}

                </div>

                <div class="min-w-0">

                    <x-badges.membership-badge
                        :level="$isMember
                            ? 'member'
                            : 'regular'"
                    />

                    <h2 class="mt-3 truncate text-2xl font-black sm:text-3xl">

                        {{ $user->name }}

                    </h2>

                    <p class="mt-2 wrap-break-word text-sm text-gray-300">

                        {{ $user->email }}

                    </p>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 xl:min-w-84">

                <a
                    href="{{ route('dashboard.profile') }}"
                    class="app-btn border border-white/10 bg-white/10 text-white hover:bg-white/20">

                    👤 Edit Profile

                </a>

                @if ($isSuperAdminPreview)

                    <a
                        href="{{ route('superadmin.dashboard') }}"
                        class="app-btn border border-violet-300/20 bg-violet-300/10 text-violet-100 hover:bg-violet-300/20">

                        ← Super Admin

                    </a>

                @elseif ($isMember)

                    <a
                        href="{{ route('dashboard.membership') }}"
                        class="app-btn border border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20">

                        💎 Lihat Membership

                    </a>

                @else

                    <a
                        href="{{ route('dashboard.membership') }}"
                        class="app-btn bg-yellow-500 text-black hover:bg-yellow-600">

                        ⭐ Upgrade Member

                    </a>

                @endif

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'title' =>
                    'Total Transaksi',

                'value' =>
                    number_format(
                        $statistics['total_transactions'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '🧾',

                'class' =>
                    'bg-violet-500/20',

                'valueClass' =>
                    'text-violet-400',
            ],
            [
                'title' =>
                    'Top Up Berhasil',

                'value' =>
                    number_format(
                        $statistics['successful_transactions'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '✅',

                'class' =>
                    'bg-green-500/20',

                'valueClass' =>
                    'text-green-400',
            ],
            [
                'title' =>
                    'Sedang Diproses',

                'value' =>
                    number_format(
                        $statistics['processing_transactions'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '⚙️',

                'class' =>
                    'bg-blue-500/20',

                'valueClass' =>
                    'text-blue-400',
            ],
            [
                'title' =>
                    'Saldo Wallet',

                'value' =>
                    'Rp '
                    .number_format(
                        (float) $user->wallet_balance,
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '💰',

                'class' =>
                    'bg-yellow-500/20',

                'valueClass' =>
                    'text-yellow-400',
            ],
        ] as $stat)

            <article class="app-card app-card-hover p-4 sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl sm:h-12 sm:w-12 {{ $stat['class'] }}">

                        {{ $stat['icon'] }}

                    </div>

                    <span class="text-xs text-gray-500">
                        Live Data
                    </span>

                </div>

                <p class="mt-5 text-xs text-gray-400 sm:text-sm">

                    {{ $stat['title'] }}

                </p>

                <h3 class="mt-2 wrap-break-word text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">

                    {{ $stat['value'] }}

                </h3>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        PURCHASE SUMMARY
    ========================================================== --}}
    <article class="app-card p-5 sm:p-6">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>

                <p class="app-kicker">
                    Purchase Summary
                </p>

                <h2 class="mt-2 text-xl font-black text-white sm:text-2xl">
                    Total Pembelian Berhasil
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Nilai ini hanya menghitung transaksi dengan status top up berhasil.
                </p>

            </div>

            <p class="wrap-break-word text-3xl font-black text-green-400 sm:text-4xl">

                Rp {{ number_format(
                    $statistics['total_spent'],
                    0,
                    ',',
                    '.'
                ) }}

            </p>

        </div>

    </article>

    {{-- =========================================================
        QUICK ACTION
    ========================================================== --}}
    <article class="app-card p-5 sm:p-6">

        <h2 class="text-xl font-black text-white sm:text-2xl">
            Akses Cepat
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-gray-400">
            Gunakan shortcut berikut untuk membuka fitur utama.
        </p>

        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">

            @foreach ([
                [
                    'title' =>
                        'Top Up',

                    'description' =>
                        'Pilih game',

                    'icon' =>
                        '🎮',

                    'href' =>
                        route('games.index'),

                    'class' =>
                        'bg-violet-500/20',
                ],
                [
                    'title' =>
                        'Riwayat',

                    'description' =>
                        'Lihat transaksi',

                    'icon' =>
                        '🧾',

                    'href' =>
                        route('dashboard.transactions'),

                    'class' =>
                        'bg-cyan-500/20',
                ],
                [
                    'title' =>
                        'Promo',

                    'description' =>
                        'Cari diskon',

                    'icon' =>
                        '🎁',

                    'href' =>
                        route('promo.index'),

                    'class' =>
                        'bg-yellow-500/20',
                ],
                [
                    'title' =>
                        'Cek Status',

                    'description' =>
                        'Cari invoice',

                    'icon' =>
                        '🔍',

                    'href' =>
                        route('transaction.check'),

                    'class' =>
                        'bg-green-500/20',
                ],
            ] as $action)

                <a
                    href="{{ $action['href'] }}"
                    class="min-w-0 rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/40 hover:bg-white/10 sm:p-5">

                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl text-lg sm:h-12 sm:w-12 sm:text-xl {{ $action['class'] }}">

                        {{ $action['icon'] }}

                    </div>

                    <h3 class="mt-4 truncate text-sm font-black text-white sm:text-base">

                        {{ $action['title'] }}

                    </h3>

                    <p class="mt-1 truncate text-xs text-gray-500 sm:text-sm">

                        {{ $action['description'] }}

                    </p>

                </a>

            @endforeach

        </div>

    </article>

    {{-- =========================================================
        RECENT TRANSACTIONS
    ========================================================== --}}
    <article class="app-card p-5 sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <h2 class="text-xl font-black text-white sm:text-2xl">
                    Transaksi Terbaru
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Lima transaksi terbaru milik akun Anda.
                </p>

            </div>

            <a
                href="{{ route('dashboard.transactions') }}"
                class="app-btn app-btn-secondary">

                Lihat Semua →

            </a>

        </div>

        <div class="mt-5 space-y-3">

            @forelse ($recentTransactions as $transaction)

                @php
                    $isExpired =
                        $transaction->isPending()
                        && $transaction->expires_at?->isPast();

                    $displayStatus =
                        $isExpired
                            ? \App\Models\Transaction::STATUS_EXPIRED
                            : $transaction->status;
                @endphp

                <article class="rounded-2xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/30 hover:bg-white/8">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        <div class="flex min-w-0 items-start gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">

                                {{ $transaction->game?->icon ?? '🎮' }}

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="truncate font-black text-white">

                                        {{ $transaction->game?->name ?? '-' }}

                                    </h3>

                                    <x-badges.status-badge
                                        :status="$displayStatus"
                                    />

                                </div>

                                <p class="mt-1 truncate text-sm text-gray-400">

                                    {{ $transaction->product?->name ?? '-' }}

                                </p>

                                <p class="mt-2 wrap-break-word text-xs font-bold text-violet-300">

                                    {{ $transaction->invoice_code }}

                                </p>

                            </div>

                        </div>

                        <div class="flex flex-col gap-3 min-[430px]:flex-row min-[430px]:items-center">

                            <div class="min-[430px]:text-right">

                                <p class="text-sm font-black text-green-400">

                                    Rp {{ number_format(
                                        (float) $transaction->total_price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                                <p class="mt-1 text-xs text-gray-500">

                                    {{ $transaction->created_at->format(
                                        'd M Y, H:i'
                                    ) }}

                                </p>

                            </div>

                            <a
                                href="{{ route(
                                    'dashboard.transactions.show',
                                    $transaction
                                ) }}"
                                class="app-btn app-btn-secondary min-h-0 px-4 py-2.5 text-xs">

                                Detail

                            </a>

                        </div>

                    </div>

                </article>

            @empty

                <article class="rounded-3xl border border-white/10 bg-white/5 p-7 text-center">

                    <div class="text-4xl">
                        🧾
                    </div>

                    <h3 class="mt-4 text-lg font-black text-white">
                        Belum Ada Transaksi
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Transaksi yang dibuat ketika login akan tampil pada halaman ini.
                    </p>

                    <a
                        href="{{ route('games.index') }}"
                        class="app-btn app-btn-primary mt-5">

                        🎮 Mulai Top Up

                    </a>

                </article>

            @endforelse

        </div>

    </article>

</section>

@endsection