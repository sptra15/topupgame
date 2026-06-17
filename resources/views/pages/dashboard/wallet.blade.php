@extends('layouts.dashboard')

@section('content')

<section
    x-data="{
        depositModalOpen:
            @js(
                $errors->has(
                    'amount'
                )
                ||
                $errors->has(
                    'wallet_deposit'
                )
            ),

        depositAmount:
            @js(
                old(
                    'amount',
                    ''
                )
            ),

        minimumDepositAmount:
            @js(
                $minimumDepositAmount
            ),

        maximumDepositAmount:
            @js(
                $maximumDepositAmount
            ),

        openDepositModal() {
            this.depositModalOpen =
                true;
        },

        closeDepositModal() {
            this.depositModalOpen =
                false;
        },

        selectDepositAmount(amount) {
            this.depositAmount =
                String(
                    amount
                );
        },

        onlyNumbers(value) {
            return String(
                value
                ??
                ''
            )
                .replace(
                    /[^0-9]/g,
                    ''
                );
        },

        normalizeDepositAmount() {
            this.depositAmount =
                this.onlyNumbers(
                    this.depositAmount
                );
        },

        formatRupiah(value) {
            const numericValue =
                Number(
                    this.onlyNumbers(
                        value
                    )
                    ||
                    0
                );

            return new Intl.NumberFormat(
                'id-ID',
                {
                    style:
                        'currency',

                    currency:
                        'IDR',

                    minimumFractionDigits:
                        0,

                    maximumFractionDigits:
                        0
                }
            )
                .format(
                    numericValue
                );
        },

        validateDepositAmount() {
            const amount =
                Number(
                    this.onlyNumbers(
                        this.depositAmount
                    )
                    ||
                    0
                );

            if (
                amount
                <
                this.minimumDepositAmount
            ) {
                showSweetAlert(
                    'warning',
                    'Nominal Terlalu Kecil',
                    `Minimal deposit wallet adalah ${this.formatRupiah(
                        this.minimumDepositAmount
                    )}.`
                );

                return false;
            }

            if (
                amount
                >
                this.maximumDepositAmount
            ) {
                showSweetAlert(
                    'warning',
                    'Nominal Terlalu Besar',
                    `Maksimal deposit wallet untuk satu invoice adalah ${this.formatRupiah(
                        this.maximumDepositAmount
                    )}.`
                );

                return false;
            }

            this.depositAmount =
                String(
                    amount
                );

            return true;
        }
    }"
    class="app-content-stack w-full max-w-full">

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
                Pantau saldo, deposit melalui Midtrans, dan seluruh riwayat
                mutasi wallet akun Anda.
            </p>

        </div>

        <div class="app-page-header-actions">

            @if ($canCreateDeposit)

                <button
                    type="button"
                    @click="openDepositModal()"
                    class="app-btn app-btn-primary">

                    💰 Deposit Saldo

                </button>

            @else

                <button
                    type="button"
                    disabled
                    class="app-btn app-btn-secondary cursor-not-allowed opacity-50">

                    💰 Deposit Dinonaktifkan

                </button>

            @endif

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
                        Anda sedang membuka dashboard customer sebagai preview.
                        Pembuatan invoice deposit asli dinonaktifkan untuk akun
                        super admin.
                    </p>

                </div>

            </div>

        </article>

    @endif

    {{-- =========================================================
        ACTIVE PENDING INVOICE
    ========================================================== --}}
    @if ($latestPayableDeposit)

        <article class="relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5 sm:p-6">

            <div class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-yellow-400/10 blur-3xl">
            </div>

            <div class="relative flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>

                    <p class="text-xs font-black uppercase tracking-widest text-yellow-300">
                        ⏳ Invoice Deposit Belum Selesai
                    </p>

                    <h2 class="mt-2 text-lg font-black text-yellow-100">
                        Anda masih memiliki invoice yang dapat dibayar
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-yellow-100/70">

                        Invoice:
                        <span class="font-black text-yellow-100">
                            {{ $latestPayableDeposit->invoice_code }}
                        </span>

                        <span class="mx-1">
                            •
                        </span>

                        Nominal:
                        <span class="font-black text-yellow-100">
                            {{ $latestPayableDeposit->amountLabel() }}
                        </span>

                    </p>

                    @if ($latestPayableDeposit->expires_at)

                        <p class="mt-2 text-xs font-bold text-yellow-100/60">

                            Batas pembayaran:
                            {{ $latestPayableDeposit
                                ->expires_at
                                ->format(
                                    'd M Y, H:i'
                                ) }}

                        </p>

                    @endif

                </div>

                <a
                    href="{{ route(
                        'dashboard.wallet.deposits.show',
                        $latestPayableDeposit
                    ) }}"
                    class="app-btn shrink-0 bg-yellow-500 text-black hover:bg-yellow-600">

                    Lanjutkan Pembayaran →

                </a>

            </div>

        </article>

    @endif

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
                    Deposit saldo melalui Midtrans dan gunakan wallet untuk
                    mendukung transaksi akun Anda.
                </p>

                <div class="mt-5 flex flex-wrap gap-3">

                    @if ($canCreateDeposit)

                        <button
                            type="button"
                            @click="openDepositModal()"
                            class="app-btn border border-white/10 bg-white/10 text-white hover:bg-white/20">

                            ＋ Tambah Saldo

                        </button>

                    @endif

                    <a
                        href="#wallet-deposit-history"
                        class="app-btn border border-white/10 bg-white/10 text-white hover:bg-white/20">

                        🧾 Riwayat Deposit

                    </a>

                </div>

            </div>

            <div class="flex h-20 w-20 items-center justify-center rounded-[26px] border border-white/10 bg-white/10 text-4xl backdrop-blur-xl">
                💰
            </div>

        </div>

    </article>

    {{-- =========================================================
        WALLET STATISTICS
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
        DEPOSIT STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[390px]:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'label' =>
                    'Semua Invoice Deposit',

                'value' =>
                    number_format(
                        $statistics['deposit_count'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '🧾',

                'class' =>
                    'text-violet-300',
            ],
            [
                'label' =>
                    'Menunggu Pembayaran',

                'value' =>
                    number_format(
                        $statistics['pending_deposit_count'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '⏳',

                'class' =>
                    'text-yellow-300',
            ],
            [
                'label' =>
                    'Deposit Berhasil',

                'value' =>
                    number_format(
                        $statistics['paid_deposit_count'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '✅',

                'class' =>
                    'text-green-300',
            ],
            [
                'label' =>
                    'Total Deposit Berhasil',

                'value' =>
                    'Rp '
                    .number_format(
                        $statistics['paid_deposit_total'],
                        0,
                        ',',
                        '.'
                    ),

                'icon' =>
                    '💎',

                'class' =>
                    'text-cyan-300',
            ],
        ] as $stat)

            <article class="app-card p-4 sm:p-5">

                <div class="flex items-start justify-between gap-3">

                    <div class="text-2xl">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="text-2xs font-black uppercase tracking-widest text-gray-600">
                        Deposit
                    </span>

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
        DEPOSIT HISTORY
    ========================================================== --}}
    <article
        id="wallet-deposit-history"
        class="app-card scroll-mt-24 overflow-hidden">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>

                    <h2 class="text-xl font-black text-white">
                        Riwayat Invoice Deposit
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Pantau pembayaran Midtrans dan buka kembali invoice
                        yang masih menunggu penyelesaian.
                    </p>

                </div>

                @if ($canCreateDeposit)

                    <button
                        type="button"
                        @click="openDepositModal()"
                        class="app-btn app-btn-primary">

                        ＋ Deposit Baru

                    </button>

                @endif

            </div>

        </header>

        {{-- =====================================================
            DEPOSIT FILTER
        ====================================================== --}}
        <form
            action="{{ route('dashboard.wallet') }}"
            method="GET"
            class="border-b border-white/10 p-4 sm:p-5">

            <input
                type="hidden"
                name="q"
                value="{{ $keyword }}">

            <input
                type="hidden"
                name="type"
                value="{{ $selectedType }}">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-[minmax(0,1fr)_auto_auto]">

                <div>

                    <label
                        for="deposit_status"
                        class="app-label">

                        Filter Status Invoice

                    </label>

                    <select
                        id="deposit_status"
                        name="deposit_status"
                        class="app-input mt-3">

                        @foreach ([
                            'all' =>
                                'Semua Status',

                            \App\Models\WalletDeposit::STATUS_PENDING =>
                                'Menunggu Pembayaran',

                            \App\Models\WalletDeposit::STATUS_PAID =>
                                'Deposit Berhasil',

                            \App\Models\WalletDeposit::STATUS_EXPIRED =>
                                'Kedaluwarsa',

                            \App\Models\WalletDeposit::STATUS_CANCELLED =>
                                'Dibatalkan',

                            \App\Models\WalletDeposit::STATUS_FAILED =>
                                'Gagal',

                            \App\Models\WalletDeposit::STATUS_REFUNDED =>
                                'Refund',
                        ] as $statusValue => $statusLabel)

                            <option
                                value="{{ $statusValue }}"
                                @selected(
                                    $selectedDepositStatus
                                    ===
                                    $statusValue
                                )>

                                {{ $statusLabel }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <button
                    type="submit"
                    class="app-btn app-btn-primary sm:self-end">

                    🔍 Filter

                </button>

                <a
                    href="{{ route('dashboard.wallet') }}"
                    class="app-btn app-btn-secondary sm:self-end">

                    Reset

                </a>

            </div>

        </form>

        {{-- =====================================================
            DEPOSIT CARDS
        ====================================================== --}}
        <div class="space-y-3 p-4 sm:p-5">

            @forelse ($walletDeposits as $walletDeposit)

                @php
                    $isPayableDeposit =
                        $walletDeposit->canPay();

                    $isPaidDeposit =
                        $walletDeposit->isPaid();
                @endphp

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/30 hover:bg-white/8 sm:p-5">

                    <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $walletDeposit->statusClass() }} text-xl">

                                {{ $walletDeposit->statusIcon() }}

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="wrap-break-word text-sm font-black text-violet-300 sm:text-base">

                                        {{ $walletDeposit->invoice_code }}

                                    </h3>

                                    <span class="rounded-full border px-3 py-1 text-2xs font-black {{ $walletDeposit->statusClass() }}">

                                        {{ strtoupper(
                                            $walletDeposit->statusLabel()
                                        ) }}

                                    </span>

                                </div>

                                <p class="mt-2 text-sm font-black text-green-300">

                                    {{ $walletDeposit->amountLabel() }}

                                </p>

                                <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-gray-500">

                                    <span>

                                        Dibuat:
                                        {{ $walletDeposit
                                            ->created_at
                                            ->format(
                                                'd M Y, H:i'
                                            ) }}

                                    </span>

                                    <span>

                                        Metode:
                                        {{ $walletDeposit->paymentTypeLabel() }}

                                    </span>

                                    @if ($walletDeposit->expires_at)

                                        <span>

                                            Batas:
                                            {{ $walletDeposit
                                                ->expires_at
                                                ->format(
                                                    'd M Y, H:i'
                                                ) }}

                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>

                        <div class="flex flex-col gap-3 min-[440px]:flex-row xl:shrink-0">

                            <a
                                href="{{ route(
                                    'dashboard.wallet.deposits.show',
                                    $walletDeposit
                                ) }}"
                                class="app-btn app-btn-secondary">

                                Detail Invoice

                            </a>

                            @if (
                                $isPayableDeposit
                                &&
                                $canCreateDeposit
                            )

                                <a
                                    href="{{ route(
                                        'dashboard.wallet.deposits.show',
                                        $walletDeposit
                                    ) }}"
                                    class="app-btn app-btn-primary">

                                    Bayar Sekarang →

                                </a>

                            @elseif ($isPaidDeposit)

                                <span class="app-btn cursor-default border border-green-500/20 bg-green-500/10 text-green-300">

                                    ✅ Saldo Masuk

                                </span>

                            @endif

                        </div>

                    </div>

                    @if (
                        $walletDeposit->walletTransaction
                        &&
                        $isPaidDeposit
                    )

                        <div class="mt-4 grid grid-cols-1 gap-3 border-t border-white/10 pt-4 sm:grid-cols-2">

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Saldo Sebelum Deposit
                                </p>

                                <p class="mt-1 text-sm font-black text-gray-200">

                                    Rp {{ number_format(
                                        (float) $walletDeposit
                                            ->walletTransaction
                                            ->balance_before,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Saldo Setelah Deposit
                                </p>

                                <p class="mt-1 text-sm font-black text-green-300">

                                    Rp {{ number_format(
                                        (float) $walletDeposit
                                            ->walletTransaction
                                            ->balance_after,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>

                        </div>

                    @endif

                </article>

            @empty

                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 text-center">

                    <div class="text-4xl">
                        💰
                    </div>

                    <h3 class="mt-4 text-lg font-black text-white">
                        Invoice Deposit Belum Tersedia
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Buat deposit pertama untuk menambahkan saldo wallet
                        melalui Midtrans.
                    </p>

                    @if ($canCreateDeposit)

                        <button
                            type="button"
                            @click="openDepositModal()"
                            class="app-btn app-btn-primary mt-5">

                            ＋ Buat Deposit Pertama

                        </button>

                    @endif

                </article>

            @endforelse

        </div>

        @if ($walletDeposits->hasPages())

            <x-paginations.pagination
                :paginator="$walletDeposits"
            />

        @endif

    </article>

    {{-- =========================================================
        WALLET TRANSACTION FILTER
    ========================================================== --}}
    <form
        action="{{ route('dashboard.wallet') }}"
        method="GET"
        class="app-card p-5 sm:p-6">

        <input
            type="hidden"
            name="deposit_status"
            value="{{ $selectedDepositStatus }}">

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
                        value="{{ \App\Models\WalletTransaction::TYPE_CREDIT }}"
                        @selected(
                            $selectedType
                            ===
                            \App\Models\WalletTransaction::TYPE_CREDIT
                        )>

                        Saldo Masuk

                    </option>

                    <option
                        value="{{ \App\Models\WalletTransaction::TYPE_DEBIT }}"
                        @selected(
                            $selectedType
                            ===
                            \App\Models\WalletTransaction::TYPE_DEBIT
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
        WALLET TRANSACTION HISTORY
    ========================================================== --}}
    <article class="app-card overflow-hidden">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Riwayat Mutasi Wallet
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Seluruh perubahan saldo aktual akun tercatat pada bagian ini.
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

                                    <span class="rounded-full border px-3 py-1 text-2xs font-black {{ $walletTransaction->isCredit()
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

                                    {{ $walletTransaction
                                        ->created_at
                                        ->format(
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

    {{-- =========================================================
        DEPOSIT WALLET MODAL
    ========================================================== --}}
    <div
        x-show="depositModalOpen"
        x-cloak
        x-transition.opacity
        @keydown.escape.window="closeDepositModal()"
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <section
            @click.outside="closeDepositModal()"
            class="my-auto w-full max-w-2xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- =================================================
                MODAL HEADER
            ================================================== --}}
            <header class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Wallet Deposit
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Deposit Saldo Wallet
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeDepositModal()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-gray-300 transition hover:bg-white/10 hover:text-white">

                    ✕

                </button>

            </header>

            {{-- =================================================
                DEPOSIT FORM
            ================================================== --}}
            <form
                action="{{ route(
                    'dashboard.wallet.deposits.store'
                ) }}"
                method="POST"
                @submit="if (! validateDepositAmount()) {
                    $event.preventDefault();
                }">

                @csrf

                <div class="space-y-5 p-5 sm:p-7">

                    {{-- =========================================
                        INFO
                    ========================================== --}}
                    <article class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                        <p class="text-sm font-black text-cyan-200">
                            💳 Pembayaran melalui Midtrans
                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-cyan-100/70">
                            Setelah invoice dibuat, Anda akan diarahkan ke detail
                            invoice dan dapat membuka popup pembayaran tanpa
                            meninggalkan website.
                        </p>

                    </article>

                    {{-- =========================================
                        PRESET VALUES
                    ========================================== --}}
                    <div>

                        <label class="app-label">
                            Pilih Nominal Cepat
                        </label>

                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">

                            @foreach ($depositPresets as $depositPreset)

                                <button
                                    type="button"
                                    @click="selectDepositAmount(
                                        {{ $depositPreset }}
                                    )"
                                    :class="Number(
                                        onlyNumbers(
                                            depositAmount
                                        )
                                    ) ===
                                    {{ $depositPreset }}
                                        ? 'border-violet-500 bg-violet-500/20 text-violet-200'
                                        : 'border-white/10 bg-white/5 text-gray-300 hover:bg-white/10'"
                                    class="rounded-2xl border px-4 py-3 text-sm font-black transition">

                                    Rp {{ number_format(
                                        $depositPreset,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </button>

                            @endforeach

                        </div>

                    </div>

                    {{-- =========================================
                        MANUAL AMOUNT
                    ========================================== --}}
                    <div>

                        <label
                            for="deposit_amount"
                            class="app-label">

                            Nominal Deposit Manual

                        </label>

                        <input
                            id="deposit_amount"
                            name="amount"
                            x-model="depositAmount"
                            @input="normalizeDepositAmount()"
                            type="text"
                            inputmode="numeric"
                            autocomplete="off"
                            required
                            placeholder="Contoh: 50000"
                            class="app-input mt-3">

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">

                            Minimal:
                            <span class="font-black text-gray-300">

                                Rp {{ number_format(
                                    $minimumDepositAmount,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                            <span class="mx-1">
                                •
                            </span>

                            Maksimal:
                            <span class="font-black text-gray-300">

                                Rp {{ number_format(
                                    $maximumDepositAmount,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </p>

                        <p
                            x-show="depositAmount"
                            x-text="formatRupiah(
                                depositAmount
                            )"
                            class="mt-3 text-lg font-black text-green-300">
                        </p>

                        @error('amount')

                            <p class="mt-3 text-xs font-bold text-red-300">
                                {{ $message }}
                            </p>

                        @enderror

                        @error('wallet_deposit')

                            <p class="mt-3 text-xs font-bold text-red-300">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                    {{-- =========================================
                        SECURITY NOTICE
                    ========================================== --}}
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs font-black text-gray-300">
                            🔐 Saldo hanya masuk setelah verifikasi server
                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Sistem tidak menambahkan saldo dari browser. Saldo
                            baru dikreditkan setelah webhook Midtrans memiliki
                            signature valid dan nominalnya sesuai invoice lokal.
                        </p>

                    </article>

                </div>

                {{-- =============================================
                    MODAL FOOTER
                ============================================== --}}
                <footer class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeDepositModal()"
                        class="app-btn app-btn-secondary">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="app-btn app-btn-primary">

                        Buat Invoice Deposit →

                    </button>

                </footer>

            </form>

        </section>

    </div>

</section>

@endsection
