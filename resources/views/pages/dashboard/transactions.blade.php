@extends('layouts.dashboard')

@section('content')

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Transaction History
            </p>

            <h1 class="app-title mt-3">
                Riwayat Transaksi
            </h1>

            <p class="app-description mt-3">
                Cari invoice, filter status, pantau pesanan, dan lanjutkan
                pembayaran invoice yang masih aktif.
            </p>

        </div>

        <div class="app-page-header-actions">

            <a
                href="{{ route('games.index') }}"
                class="app-btn app-btn-primary">

                🎮 Top Up Baru

            </a>

        </div>

    </div>

    {{-- =========================================================
        SUPER ADMIN PREVIEW
    ========================================================== --}}
    @if ($isSuperAdminPreview)

        <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

            <p class="text-sm font-black text-violet-200">
                👁️ Mode Preview Super Admin
            </p>

            <p class="mt-2 text-sm leading-relaxed text-violet-100/70">
                Daftar ini hanya memuat transaksi yang dimiliki akun super admin.
                Data dapat kosong karena akun super admin bukan customer biasa.
            </p>

        </article>

    @endif

    {{-- =========================================================
        SUMMARY CARDS
    ========================================================== --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-5">

        @foreach ([
            [
                'label' =>
                    'Semua',

                'value' =>
                    $summary['all'],

                'icon' =>
                    '🧾',

                'class' =>
                    'text-violet-300',
            ],
            [
                'label' =>
                    'Pending',

                'value' =>
                    $summary['pending'],

                'icon' =>
                    '⏳',

                'class' =>
                    'text-yellow-300',
            ],
            [
                'label' =>
                    'Diproses',

                'value' =>
                    $summary['processing'],

                'icon' =>
                    '⚙️',

                'class' =>
                    'text-blue-300',
            ],
            [
                'label' =>
                    'Berhasil',

                'value' =>
                    $summary['success'],

                'icon' =>
                    '✅',

                'class' =>
                    'text-green-300',
            ],
            [
                'label' =>
                    'Bermasalah',

                'value' =>
                    $summary['failed'],

                'icon' =>
                    '⚠️',

                'class' =>
                    'text-red-300',
            ],
        ] as $stat)

            <article class="app-card p-4">

                <div class="text-xl">

                    {{ $stat['icon'] }}

                </div>

                <p class="mt-3 text-xs text-gray-500">

                    {{ $stat['label'] }}

                </p>

                <p class="mt-1 text-2xl font-black {{ $stat['class'] }}">

                    {{ number_format(
                        $stat['value'],
                        0,
                        ',',
                        '.'
                    ) }}

                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('dashboard.transactions') }}"
        method="GET"
        class="app-card p-5 sm:p-6">

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_240px_auto]">

            <div>

                <label
                    for="transaction_search"
                    class="app-label">

                    Cari Transaksi

                </label>

                <input
                    id="transaction_search"
                    name="q"
                    type="search"
                    value="{{ $keyword }}"
                    placeholder="Cari invoice, Player ID, game, atau produk..."
                    class="app-input mt-3">

            </div>

            <div>

                <label
                    for="transaction_status"
                    class="app-label">

                    Status

                </label>

                <select
                    id="transaction_status"
                    name="status"
                    class="app-input mt-3">

                    @foreach ($statusOptions as $statusValue => $statusLabel)

                        <option
                            value="{{ $statusValue }}"
                            @selected(
                                $selectedStatus
                                ===
                                $statusValue
                            )>

                            {{ $statusLabel }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="flex flex-col gap-3 lg:justify-end">

                <button
                    type="submit"
                    class="app-btn app-btn-primary">

                    🔍 Cari

                </button>

                <a
                    href="{{ route('dashboard.transactions') }}"
                    class="app-btn app-btn-secondary">

                    Reset

                </a>

            </div>

        </div>

    </form>

    {{-- =========================================================
        TRANSACTION LIST
    ========================================================== --}}
    <article class="app-card overflow-hidden">

        <div class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Daftar Transaksi
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Menampilkan transaksi yang dibuat ketika Anda sedang login.
            </p>

        </div>

        <div class="space-y-3 p-4 sm:p-5">

            @forelse ($transactions as $transaction)

                @php
                    $isExpired =
                        $transaction->isPending()
                        && $transaction->expires_at?->isPast();

                    $displayStatus =
                        $isExpired
                            ? \App\Models\Transaction::STATUS_EXPIRED
                            : $transaction->status;

                    $canContinuePayment =
                        $transaction->isPending()
                        && ! $isExpired;
                @endphp

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/35 hover:bg-white/8 sm:p-5">

                    <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">

                        {{-- =========================================
                            MAIN INFORMATION
                        ========================================== --}}
                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-2xl">

                                {{ $transaction->game?->icon ?? '🎮' }}

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="truncate text-lg font-black text-white">

                                        {{ $transaction->game?->name ?? '-' }}

                                    </h3>

                                    <x-badges.status-badge
                                        :status="$displayStatus"
                                    />

                                </div>

                                <p class="mt-2 wrap-break-word text-sm text-gray-400">

                                    {{ $transaction->product?->name ?? '-' }}

                                </p>

                                <p class="mt-2 wrap-break-word text-xs font-black text-violet-300">

                                    {{ $transaction->invoice_code }}

                                </p>

                            </div>

                        </div>

                        {{-- =========================================
                            METADATA
                        ========================================== --}}
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 xl:w-[660px]">

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Payment
                                </p>

                                <p class="mt-1 wrap-break-word text-xs font-black text-gray-200 sm:text-sm">

                                    {{ $transaction->paymentMethod?->name ?? '-' }}

                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Total
                                </p>

                                <p class="mt-1 text-xs font-black text-green-400 sm:text-sm">

                                    Rp {{ number_format(
                                        (float) $transaction->total_price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Player ID
                                </p>

                                <p class="mt-1 wrap-break-word text-xs font-black text-gray-200 sm:text-sm">

                                    {{ $transaction->player_id }}

                                </p>

                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                                <p class="text-[11px] text-gray-500">
                                    Dibuat
                                </p>

                                <p class="mt-1 wrap-break-word text-xs font-black text-gray-200 sm:text-sm">

                                    {{ $transaction->created_at->format(
                                        'd M Y, H:i'
                                    ) }}

                                </p>

                            </div>

                        </div>

                        {{-- =========================================
                            ACTION
                        ========================================== --}}
                        <div class="flex flex-col gap-2 min-[430px]:flex-row xl:flex-col">

                            <a
                                href="{{ route(
                                    'dashboard.transactions.show',
                                    $transaction
                                ) }}"
                                class="app-btn app-btn-secondary min-h-0 px-4 py-2.5 text-xs">

                                Detail

                            </a>

                            @if ($canContinuePayment)

                                <a
                                    href="{{ route(
                                        'payment.status',
                                        [
                                            'invoice' =>
                                                $transaction->invoice_code,

                                            'token' =>
                                                $transaction->guest_token,
                                        ]
                                    ) }}"
                                    class="app-btn app-btn-primary min-h-0 px-4 py-2.5 text-xs">

                                    Bayar

                                </a>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 text-center">

                    <div class="text-4xl">
                        🔍
                    </div>

                    <h3 class="mt-4 text-lg font-black text-white">

                        Transaksi Tidak Ditemukan

                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">

                        Belum ada transaksi yang sesuai dengan filter pencarian.

                    </p>

                    <a
                        href="{{ route('games.index') }}"
                        class="app-btn app-btn-primary mt-5">

                        🎮 Mulai Top Up

                    </a>

                </article>

            @endforelse

        </div>

        @if ($transactions->hasPages())

            <x-paginations.pagination
                :paginator="$transactions"
            />

        @endif

    </article>

</section>

@endsection