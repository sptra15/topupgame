@extends('layouts.dashboard')

@section('content')

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Customer Wallet
            </p>

            <h1 class="app-title mt-3">
                Wallet Saya
            </h1>

            <p class="app-description mt-3">
                Pantau saldo dan seluruh riwayat mutasi wallet akun Anda.
            </p>

        </div>

        <div class="app-page-header-actions">

            <button
                type="button"
                onclick="showToast(
                    'info',
                    'Fitur deposit wallet akan dihubungkan dengan payment gateway pada tahap backend berikutnya.'
                )"
                class="app-btn app-btn-primary">

                💰 Deposit Saldo

            </button>

        </div>

    </div>

    {{-- =========================================================
        BALANCE HERO
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-[30px] border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="pointer-events-none absolute -bottom-20 left-16 h-56 w-56 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <p class="text-sm font-semibold text-violet-100/70">
                    Saldo Wallet Tersedia
                </p>

                <h2 class="mt-3 wrap-break-word text-4xl font-black text-white sm:text-5xl">

                    Rp {{ number_format(
                        $statistics['current_balance'],
                        0,
                        ',',
                        '.'
                    ) }}

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-violet-100/70">
                    Saldo wallet dapat digunakan setelah modul pembayaran wallet
                    diaktifkan pada tahap backend transaksi.
                </p>

            </div>

            <div class="flex h-20 w-20 items-center justify-center rounded-[26px] border border-white/10 bg-white/10 text-4xl backdrop-blur-xl">
                💰
            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[390px]:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'label' =>
                    'Saldo Saat Ini',

                'value' =>
                    'Rp '
                    .number_format(
                        $statistics['current_balance'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '💰',

                'class' =>
                    'text-violet-300',
            ],
            [
                'label' =>
                    'Total Saldo Masuk',

                'value' =>
                    'Rp '
                    .number_format(
                        $statistics['total_credit'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '📥',

                'class' =>
                    'text-green-300',
            ],
            [
                'label' =>
                    'Total Saldo Keluar',

                'value' =>
                    'Rp '
                    .number_format(
                        $statistics['total_debit'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '📤',

                'class' =>
                    'text-red-300',
            ],
            [
                'label' =>
                    'Jumlah Mutasi',

                'value' =>
                    number_format(
                        $statistics['transaction_count'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '🧾',

                'class' =>
                    'text-cyan-300',
            ],
        ] as $stat)

            <article class="app-card p-4 sm:p-5">

                <div class="text-2xl">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-xs leading-relaxed text-gray-500">
                    {{ $stat['label'] }}
                </p>

                <h3 class="mt-2 wrap-break-word text-xl font-black {{ $stat['class'] }} sm:text-2xl">
                    {{ $stat['value'] }}
                </h3>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('dashboard.wallet') }}"
        method="GET"
        class="app-card p-5 sm:p-6">

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_220px_auto]">

            <div>

                <label
                    for="wallet_search"
                    class="app-label">

                    Cari Mutasi

                </label>

                <input
                    id="wallet_search"
                    name="q"
                    type="search"
                    value="{{ $keyword }}"
                    placeholder="Cari deskripsi atau referensi..."
                    class="app-input mt-3">

            </div>

            <div>

                <label
                    for="wallet_type"
                    class="app-label">

                    Jenis Mutasi

                </label>

                <select
                    id="wallet_type"
                    name="type"
                    class="app-input mt-3">

                    <option
                        value="all"
                        @selected(
                            $selectedType
                            ===
                            'all'
                        )>

                        Semua Mutasi

                    </option>

                    <option
                        value="credit"
                        @selected(
                            $selectedType
                            ===
                            'credit'
                        )>

                        Saldo Masuk

                    </option>

                    <option
                        value="debit"
                        @selected(
                            $selectedType
                            ===
                            'debit'
                        )>

                        Saldo Keluar

                    </option>

                </select>

            </div>

            <div class="flex flex-col gap-3 lg:justify-end">

                <button
                    type="submit"
                    class="app-btn app-btn-primary">

                    🔍 Cari

                </button>

                <a
                    href="{{ route('dashboard.wallet') }}"
                    class="app-btn app-btn-secondary">

                    Reset

                </a>

            </div>

        </div>

    </form>

    {{-- =========================================================
        WALLET HISTORY
    ========================================================== --}}
    <article class="app-card overflow-hidden">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Riwayat Mutasi Wallet
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Seluruh perubahan saldo akun tercatat pada halaman ini.
            </p>

        </header>

        <div class="space-y-3 p-4 sm:p-5">

            @forelse ($walletTransactions as $walletTransaction)

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/30 hover:bg-white/8 sm:p-5">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $walletTransaction->isCredit()
                                ? 'border-green-500/20 bg-green-500/10'
                                : 'border-red-500/20 bg-red-500/10' }} text-xl">

                                {{ $walletTransaction->isCredit()
                                    ? '📥'
                                    : '📤' }}

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="wrap-break-word font-black text-white">
                                        {{ $walletTransaction->description }}
                                    </h3>

                                    <span class="rounded-full border px-3 py-1 text-[10px] font-black {{ $walletTransaction->isCredit()
                                        ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                        : 'border-red-500/20 bg-red-500/10 text-red-300' }}">

                                        {{ $walletTransaction->typeLabel() }}

                                    </span>

                                </div>

                                @if ($walletTransaction->reference_id)

                                    <p class="mt-2 wrap-break-word text-xs font-bold text-violet-300">

                                        Ref:
                                        {{ $walletTransaction->reference_id }}

                                    </p>

                                @endif

                                <p class="mt-2 text-xs text-gray-500">

                                    {{ $walletTransaction->created_at->format(
                                        'd M Y, H:i'
                                    ) }}

                                </p>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-3 lg:min-w-80">

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Nominal
                                </p>

                                <p class="mt-1 wrap-break-word text-sm font-black {{ $walletTransaction->isCredit()
                                    ? 'text-green-300'
                                    : 'text-red-300' }}">

                                    {{ $walletTransaction->amountPrefix() }}
                                    Rp {{ number_format(
                                        (float) $walletTransaction->amount,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Saldo Akhir
                                </p>

                                <p class="mt-1 wrap-break-word text-sm font-black text-gray-200">

                                    Rp {{ number_format(
                                        (float) $walletTransaction->balance_after,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>

                        </div>

                    </div>

                </article>

            @empty

                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 text-center">

                    <div class="text-4xl">
                        💰
                    </div>

                    <h3 class="mt-4 text-lg font-black text-white">
                        Mutasi Wallet Belum Tersedia
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Perubahan saldo wallet akan tampil pada halaman ini.
                    </p>

                </article>

            @endforelse

        </div>

        @if ($walletTransactions->hasPages())

            <x-paginations.pagination
                :paginator="$walletTransactions"
            />

        @endif

    </article>

</section>

@endsection