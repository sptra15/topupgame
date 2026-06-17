@extends('layouts.dashboard')

@section('content')

<section
    x-data="{
        async copyVoucher(code) {
            if (! navigator.clipboard) {
                showToast(
                    'warning',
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
    }"
    class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Customer Vouchers
            </p>

            <h1 class="app-title mt-3">
                Voucher Saya
            </h1>

            <p class="app-description mt-3">
                Gunakan voucher yang tersedia ketika melakukan checkout
                untuk memperoleh potongan harga top up.
            </p>

        </div>

        <div class="app-page-header-actions">

            <a
                href="{{ route('promo.index') }}"
                class="app-btn app-btn-secondary">

                🎁 Lihat Promo

            </a>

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
                        Halaman ini menampilkan voucher customer berdasarkan akun
                        super admin yang sedang login. Voucher khusus member tidak
                        ditampilkan dalam mode preview.
                    </p>

                </div>

            </div>

        </article>

    @endif

    {{-- =========================================================
        MEMBERSHIP NOTICE
    ========================================================== --}}
    @if (
        ! $isMemberActive
        && ! $isSuperAdminPreview
    )

        <article class="relative overflow-hidden rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5 sm:p-6">

            <div class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-yellow-400/10 blur-3xl">
            </div>

            <div class="relative flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <div>

                    <p class="text-sm font-black text-yellow-300">
                        💎 Voucher Member Masih Terkunci
                    </p>

                    <p class="mt-2 max-w-3xl text-sm leading-relaxed text-yellow-100/70">
                        Upgrade membership melalui Midtrans untuk membuka voucher
                        eksklusif member dan memperoleh harga top up khusus.
                    </p>

                </div>

                <a
                    href="{{ route('dashboard.membership') }}"
                    class="app-btn shrink-0 bg-yellow-500 text-black hover:bg-yellow-600">

                    Upgrade Membership

                </a>

            </div>

        </article>

    @endif

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[390px]:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'title' =>
                    'Semua Voucher',

                'value' =>
                    $summary['all'],

                'icon' =>
                    '🎟️',

                'class' =>
                    'text-violet-300',
            ],
            [
                'title' =>
                    'Voucher Tersedia',

                'value' =>
                    $summary['available'],

                'icon' =>
                    '🎁',

                'class' =>
                    'text-green-300',
            ],
            [
                'title' =>
                    'Sudah Digunakan',

                'value' =>
                    $summary['used'],

                'icon' =>
                    '✅',

                'class' =>
                    'text-cyan-300',
            ],
            [
                'title' =>
                    'Segera Berakhir',

                'value' =>
                    $summary['expiring_soon'],

                'icon' =>
                    '⏳',

                'class' =>
                    'text-yellow-300',
            ],
        ] as $stat)

            <article class="app-card p-4 sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div class="text-2xl">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-600">
                        Live Data
                    </span>

                </div>

                <p class="mt-4 text-xs leading-relaxed text-gray-500">
                    {{ $stat['title'] }}
                </p>

                <h3 class="mt-2 text-3xl font-black {{ $stat['class'] }}">
                    {{ number_format(
                        $stat['value'],
                        0,
                        ',',
                        '.'
                    ) }}
                </h3>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('dashboard.vouchers') }}"
        method="GET"
        class="app-card p-5 sm:p-6">

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_230px_auto]">

            <div>

                <label
                    for="voucher_search"
                    class="app-label">

                    Cari Voucher

                </label>

                <input
                    id="voucher_search"
                    name="q"
                    type="search"
                    value="{{ $keyword }}"
                    placeholder="Cari kode, nama, promo, atau deskripsi..."
                    class="app-input mt-3">

            </div>

            <div>

                <label
                    for="voucher_status"
                    class="app-label">

                    Status Voucher

                </label>

                <select
                    id="voucher_status"
                    name="status"
                    class="app-input mt-3">

                    @foreach ([
                        'all' =>
                            'Semua Status',

                        'available' =>
                            'Tersedia',

                        'used' =>
                            'Sudah Digunakan',

                        'scheduled' =>
                            'Belum Dimulai',

                        'expired' =>
                            'Tidak Aktif / Kedaluwarsa',
                    ] as $statusValue => $statusLabel)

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
                    href="{{ route('dashboard.vouchers') }}"
                    class="app-btn app-btn-secondary">

                    Reset

                </a>

            </div>

        </div>

    </form>

    {{-- =========================================================
        VOUCHER GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

        @forelse ($vouchers as $voucher)

            @php
                $uiState =
                    $voucher->getAttribute(
                        'ui_state'
                    );

                $userRedemption =
                    $voucher->getAttribute(
                        'user_redemption'
                    );

                $canUse =
                    (
                        $uiState['key']
                        ?? null
                    )
                    ===
                    'available';

                $isMemberVoucher =
                    $voucher->audience
                    ===
                    \App\Models\Voucher::AUDIENCE_MEMBER;
            @endphp

            <article class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:border-violet-500/35 hover:bg-white/8 sm:p-6">

                <div class="pointer-events-none absolute -right-12 -top-12 h-36 w-36 rounded-full {{ $isMemberVoucher
                    ? 'bg-yellow-400/10'
                    : 'bg-violet-500/10' }} blur-3xl">
                </div>

                <div class="relative">

                    {{-- =========================================
                        TOP AREA
                    ========================================== --}}
                    <div class="flex items-start justify-between gap-4">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $isMemberVoucher
                            ? 'border-yellow-500/20 bg-yellow-500/10'
                            : 'border-violet-500/20 bg-violet-500/10' }} text-xl">

                            {{ $isMemberVoucher
                                ? '💎'
                                : '🎟️' }}

                        </div>

                        <span class="rounded-full border px-3 py-1.5 text-[10px] font-black {{ $uiState['class'] }}">

                            {{ $uiState['icon'] }}
                            {{ strtoupper(
                                $uiState['label']
                            ) }}

                        </span>

                    </div>

                    {{-- =========================================
                        AUDIENCE AND PROMO BADGES
                    ========================================== --}}
                    <div class="mt-5 flex flex-wrap gap-2">

                        @if ($isMemberVoucher)

                            <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1.5 text-[10px] font-black text-yellow-300">

                                💎 MEMBER ONLY

                            </span>

                        @elseif (
                            $voucher->audience
                            ===
                            \App\Models\Voucher::AUDIENCE_USER
                        )

                            <span class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1.5 text-[10px] font-black text-cyan-300">

                                👤 USER LOGIN

                            </span>

                        @else

                            <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1.5 text-[10px] font-black text-green-300">

                                🌐 UNIVERSAL

                            </span>

                        @endif

                        @if ($voucher->promo)

                            <span class="max-w-44 truncate rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1.5 text-[10px] font-black text-violet-300">

                                {{ $voucher->promo->title }}

                            </span>

                        @endif

                    </div>

                    {{-- =========================================
                        MAIN CONTENT
                    ========================================== --}}
                    <h2 class="mt-5 wrap-break-word text-xl font-black text-white">

                        {{ $voucher->name }}

                    </h2>

                    <p class="mt-2 min-h-10 text-sm leading-relaxed text-gray-400">

                        {{ $voucher->description
                            ?: 'Gunakan kode voucher ketika melakukan checkout top up.' }}

                    </p>

                    {{-- =========================================
                        VOUCHER CODE
                    ========================================== --}}
                    <div class="mt-5 rounded-2xl border border-dashed border-violet-500/30 bg-violet-500/10 p-4">

                        <p class="text-[10px] font-black uppercase tracking-widest text-violet-300">

                            Kode Voucher

                        </p>

                        <div class="mt-2 flex items-center justify-between gap-3">

                            <p class="wrap-break-word text-lg font-black tracking-wider text-white">

                                {{ $voucher->code }}

                            </p>

                            <button
                                type="button"
                                @click="copyVoucher(
                                    @js($voucher->code)
                                )"
                                class="app-btn app-btn-secondary min-h-0 shrink-0 px-3 py-2 text-xs">

                                📋 Salin

                            </button>

                        </div>

                    </div>

                    {{-- =========================================
                        DISCOUNT VALUE
                    ========================================== --}}
                    <div class="mt-5 flex items-end justify-between gap-4">

                        <div>

                            <p class="text-xs text-gray-500">
                                Potongan Harga
                            </p>

                            <p class="mt-2 text-2xl font-black text-green-400">

                                {{ $voucher->discountLabel() }}

                            </p>

                        </div>

                        @if (
                            $voucher->discount_type
                            ===
                            \App\Models\Voucher::DISCOUNT_PERCENTAGE
                            &&
                            $voucher->max_discount
                        )

                            <p class="max-w-32 text-right text-xs leading-relaxed text-gray-500">

                                Maksimal diskon:
                                Rp {{ number_format(
                                    (float) $voucher->max_discount,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </p>

                        @endif

                    </div>

                    {{-- =========================================
                        VOUCHER TERMS
                    ========================================== --}}
                    <div class="mt-5 space-y-3 border-t border-white/10 pt-5">

                        <div class="flex items-center justify-between gap-4 text-xs">

                            <span class="text-gray-500">
                                Minimal Pembelian
                            </span>

                            <span class="text-right font-black text-gray-300">

                                Rp {{ number_format(
                                    (float) $voucher->min_purchase,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-xs">

                            <span class="text-gray-500">
                                Periode Mulai
                            </span>

                            <span class="text-right font-black text-gray-300">

                                {{ $voucher->starts_at
                                    ? $voucher->starts_at->format(
                                        'd M Y, H:i'
                                    )
                                    : 'Berlaku sekarang' }}

                            </span>

                        </div>

                        <div class="flex items-center justify-between gap-4 text-xs">

                            <span class="text-gray-500">
                                Berakhir
                            </span>

                            <span class="text-right font-black text-gray-300">

                                {{ $voucher->ends_at
                                    ? $voucher->ends_at->format(
                                        'd M Y, H:i'
                                    )
                                    : 'Tanpa batas waktu' }}

                            </span>

                        </div>

                        @if ($voucher->usage_limit)

                            <div class="flex items-center justify-between gap-4 text-xs">

                                <span class="text-gray-500">
                                    Kuota Tersisa
                                </span>

                                <span class="text-right font-black text-gray-300">

                                    {{ number_format(
                                        max(
                                            $voucher->usage_limit
                                            -
                                            $voucher->used_count,
                                            0
                                        ),
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </span>

                            </div>

                        @endif

                    </div>

                    {{-- =========================================
                        STATUS MESSAGE
                    ========================================== --}}
                    <div class="mt-5 rounded-2xl border p-4 {{ $uiState['class'] }}">

                        <p class="text-xs font-black">

                            {{ $uiState['icon'] }}
                            {{ $uiState['label'] }}

                        </p>

                        <p class="mt-2 text-xs leading-relaxed opacity-80">

                            {{ $uiState['description'] }}

                        </p>

                        @if (
                            $userRedemption
                            &&
                            $userRedemption->redeemed_at
                        )

                            <p class="mt-2 text-xs font-bold opacity-80">

                                Digunakan pada:
                                {{ $userRedemption
                                    ->redeemed_at
                                    ->format(
                                        'd M Y, H:i'
                                    ) }}

                            </p>

                        @endif

                    </div>

                    {{-- =========================================
                        ACTION BUTTON
                    ========================================== --}}
                    @if ($canUse)

                        <a
                            href="{{ route('games.index') }}"
                            class="app-btn app-btn-primary mt-5 w-full">

                            🎮 Gunakan untuk Top Up

                        </a>

                    @elseif (
                        (
                            $uiState['key']
                            ?? null
                        )
                        ===
                        'scheduled'
                    )

                        <button
                            type="button"
                            disabled
                            class="app-btn app-btn-secondary mt-5 w-full cursor-not-allowed opacity-50">

                            🗓️ Belum Dapat Digunakan

                        </button>

                    @elseif (
                        (
                            $uiState['key']
                            ?? null
                        )
                        ===
                        'used'
                    )

                        <a
                            href="{{ route('dashboard.transactions') }}"
                            class="app-btn app-btn-secondary mt-5 w-full">

                            🧾 Lihat Riwayat Transaksi

                        </a>

                    @else

                        <button
                            type="button"
                            disabled
                            class="app-btn app-btn-secondary mt-5 w-full cursor-not-allowed opacity-50">

                            Tidak Tersedia

                        </button>

                    @endif

                </div>

            </article>

        @empty

            <article class="app-card col-span-full p-8 text-center">

                <div class="text-4xl">
                    🎟️
                </div>

                <h2 class="mt-4 text-xl font-black text-white">
                    Voucher Tidak Ditemukan
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Belum ada voucher yang sesuai dengan akun dan filter pencarian.
                </p>

                <a
                    href="{{ route('promo.index') }}"
                    class="app-btn app-btn-primary mt-5">

                    🎁 Lihat Promo Publik

                </a>

            </article>

        @endforelse

    </div>

    {{-- =========================================================
        PAGINATION
    ========================================================== --}}
    @if ($vouchers->hasPages())

        <article class="app-card overflow-hidden">

            <x-paginations.pagination
                :paginator="$vouchers"
            />

        </article>

    @endif

</section>

@endsection
