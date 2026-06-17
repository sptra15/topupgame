@extends('layouts.dashboard')

@section('content')

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Premium Membership
            </p>

            <h1 class="app-title mt-3">
                Membership IBAYSTORE
            </h1>

            <p class="app-description mt-3">
                Beli membership melalui Midtrans dan nikmati harga khusus member,
                voucher eksklusif, serta promo pilihan.
            </p>

        </div>

        <div class="app-page-header-actions">

            <a
                href="{{ route('games.index') }}"
                class="app-btn app-btn-secondary">

                🎮 Lihat Game

            </a>

        </div>

    </div>

    {{-- =========================================================
        CURRENT MEMBERSHIP
    ========================================================== --}}
    @if ($user->isMemberActive())

        <article class="relative overflow-hidden rounded-[30px] border border-yellow-500/20 bg-linear-to-r from-yellow-600/20 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-yellow-400/10 blur-3xl">
            </div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                <div>

                    <span class="app-badge app-badge-yellow">
                        💎 Membership Aktif
                    </span>

                    <h2 class="mt-4 text-3xl font-black text-white">
                        Anda Sudah Menjadi Member
                    </h2>

                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-300">
                        Harga khusus member digunakan otomatis saat Anda login
                        dan melakukan top up.
                    </p>

                    <p class="mt-4 text-sm font-black text-yellow-300">
                        Berlaku sampai:
                        {{ $user->member_expires_at
                            ? $user->member_expires_at->format('d M Y, H:i')
                            : 'Tanpa batas waktu' }}
                    </p>

                </div>

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-[26px] border border-yellow-500/20 bg-yellow-500/10 text-4xl">
                    💎
                </div>

            </div>

        </article>

    @else

        <article class="relative overflow-hidden rounded-[30px] border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
            </div>

            <div class="relative">

                <span class="app-badge app-badge-violet">
                    ⭐ Upgrade Akun
                </span>

                <h2 class="mt-4 text-3xl font-black text-white">
                    Nikmati Benefit Member
                </h2>

                <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-300">
                    Pilih paket membership dan selesaikan pembayaran menggunakan
                    popup Midtrans pada halaman website.
                </p>

            </div>

        </article>

    @endif

    {{-- =========================================================
        BENEFITS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'icon' => '💰',
                'title' => 'Harga Member',
                'description' => 'Nikmati harga top up khusus untuk akun member.',
            ],
            [
                'icon' => '🎟️',
                'title' => 'Voucher Eksklusif',
                'description' => 'Gunakan voucher yang hanya tersedia untuk member.',
            ],
            [
                'icon' => '🎁',
                'title' => 'Promo Pilihan',
                'description' => 'Dapatkan akses campaign khusus member.',
            ],
            [
                'icon' => '⚡',
                'title' => 'Aktivasi Otomatis',
                'description' => 'Membership aktif setelah webhook pembayaran diterima.',
            ],
        ] as $benefit)

            <article class="app-card app-card-hover p-5">

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">
                    {{ $benefit['icon'] }}
                </div>

                <h3 class="mt-4 font-black text-white">
                    {{ $benefit['title'] }}
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    {{ $benefit['description'] }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        PLANS
    ========================================================== --}}
    <div>

        <div>

            <p class="app-kicker">
                Membership Packages
            </p>

            <h2 class="mt-3 text-2xl font-black text-white sm:text-3xl">
                Pilih Paket Membership
            </h2>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400">
                Pembelian ulang sebelum masa aktif berakhir akan memperpanjang
                membership dari tanggal kedaluwarsa sebelumnya.
            </p>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-3">

            @forelse ($plans as $plan)

                <article class="relative overflow-hidden rounded-3xl border p-5 sm:p-6 {{ $plan->is_featured
                    ? 'border-yellow-500/35 bg-yellow-500/10'
                    : 'border-white/10 bg-white/5' }}">

                    @if ($plan->is_featured)

                        <span class="absolute right-4 top-4 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1.5 text-[10px] font-black text-yellow-300">
                            ⭐ REKOMENDASI
                        </span>

                    @endif

                    <div class="text-3xl">
                        💎
                    </div>

                    @if ($plan->badge)

                        <p class="mt-4 text-xs font-black uppercase tracking-widest text-violet-300">
                            {{ $plan->badge }}
                        </p>

                    @endif

                    <h3 class="mt-3 text-2xl font-black text-white">
                        {{ $plan->name }}
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">
                        {{ $plan->description }}
                    </p>

                    <p class="mt-6 text-3xl font-black text-green-400">
                        {{ $plan->priceLabel() }}
                    </p>

                    <p class="mt-2 text-sm font-bold text-gray-400">
                        Berlaku {{ $plan->durationLabel() }}
                    </p>

                    <ul class="mt-6 space-y-3">

                        @foreach ($plan->benefits ?? [] as $benefit)

                            <li class="flex items-start gap-3 text-sm leading-relaxed text-gray-300">

                                <span class="text-green-400">
                                    ✓
                                </span>

                                <span>
                                    {{ $benefit }}
                                </span>

                            </li>

                        @endforeach

                    </ul>

                    <form
                        action="{{ route('dashboard.membership.orders.store') }}"
                        method="POST"
                        class="mt-7">

                        @csrf

                        <input
                            type="hidden"
                            name="membership_plan_id"
                            value="{{ $plan->id }}">

                        <button
                            type="submit"
                            class="app-btn w-full {{ $plan->is_featured
                                ? 'bg-yellow-500 text-black hover:bg-yellow-600'
                                : 'app-btn-primary' }}">

                            {{ $user->isMemberActive()
                                ? 'Perpanjang Membership'
                                : 'Beli Membership' }}

                        </button>

                    </form>

                </article>

            @empty

                <article class="app-card col-span-full p-8 text-center">

                    <div class="text-4xl">
                        💎
                    </div>

                    <h3 class="mt-4 text-xl font-black text-white">
                        Paket Membership Belum Tersedia
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Administrator belum mengaktifkan paket membership.
                    </p>

                </article>

            @endforelse

        </div>

    </div>

    {{-- =========================================================
        ORDER HISTORY
    ========================================================== --}}
    <article class="app-card overflow-hidden">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Riwayat Pembelian Membership
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Pantau invoice membership dan lanjutkan pembayaran yang masih aktif.
            </p>

        </header>

        <div class="space-y-3 p-4 sm:p-5">

            @forelse ($orders as $order)

                @php
                    $displayStatus =
                        $order->isPending()
                        &&
                        $order->expires_at?->isPast()
                            ? \App\Models\MembershipOrder::STATUS_EXPIRED
                            : $order->status;
                @endphp

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h3 class="font-black text-white">
                                    {{ $order->plan?->name ?? '-' }}
                                </h3>

                                <x-badges.status-badge
                                    :status="$displayStatus"
                                />

                            </div>

                            <p class="mt-2 wrap-break-word text-xs font-black text-violet-300">
                                {{ $order->invoice_code }}
                            </p>

                            <p class="mt-2 text-xs text-gray-500">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </p>

                        </div>

                        <div class="flex flex-col gap-3 min-[420px]:flex-row min-[420px]:items-center">

                            <p class="text-lg font-black text-green-400">
                                {{ $order->amountLabel() }}
                            </p>

                            <a
                                href="{{ route(
                                    'dashboard.membership.orders.show',
                                    $order
                                ) }}"
                                class="app-btn app-btn-secondary min-h-0 px-4 py-2.5 text-xs">

                                Detail

                            </a>

                            @if ($order->canPay())

                                <a
                                    href="{{ route(
                                        'dashboard.membership.orders.show',
                                        [
                                            'membershipOrder' => $order,
                                            'pay' => 1,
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
                        🧾
                    </div>

                    <h3 class="mt-4 text-lg font-black text-white">
                        Belum Ada Pembelian Membership
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Pilih salah satu paket membership untuk membuat invoice.
                    </p>

                </article>

            @endforelse

        </div>

        @if ($orders->hasPages())

            <x-paginations.pagination
                :paginator="$orders"
            />

        @endif

    </article>

</section>

@endsection
