@extends('layouts.dashboard')

@section('content')

{{-- Welcome --}}
<section class="mb-10">

    <div class="bg-gradient-to-r from-violet-600 to-cyan-500 rounded-[40px] p-10 overflow-hidden relative">

        <div class="relative z-10">

            <p class="text-white/80 mb-4">
                Selamat Datang 👋
            </p>

            <h1 class="text-5xl font-black mb-6">
                Halo, User
            </h1>

            <p class="max-w-2xl text-white/80 text-lg leading-relaxed">

                Kelola transaksi, membership, voucher, dan aktivitas akun kamu
                melalui dashboard modern ini.

            </p>

        </div>

        <div class="absolute -right-16 -top-16 w-72 h-72 rounded-full bg-white/10"></div>

    </div>

</section>

{{-- Statistics --}}
<section class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

    @include('components.cards.statistic-card',[
        'title' => 'Total Transaksi',
        'value' => '128',
        'growth' => '12',
        'icon' => '💳'
    ])

    @include('components.cards.statistic-card',[
        'title' => 'Saldo Wallet',
        'value' => 'Rp 500K',
        'growth' => '8',
        'icon' => '💰'
    ])

    @include('components.cards.statistic-card',[
        'title' => 'Voucher',
        'value' => '15',
        'growth' => '5',
        'icon' => '🎁'
    ])

    @include('components.cards.statistic-card',[
        'title' => 'Membership',
        'value' => 'Gold',
        'growth' => '20',
        'icon' => '👑'
    ])

</section>

{{-- Recent Transactions --}}
<section class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h2 class="text-3xl font-black mb-2">
                Recent Transactions
            </h2>

            <p class="text-gray-400">
                Riwayat transaksi terbaru kamu.
            </p>

        </div>

        <a href="/dashboard/transactions"
            class="px-5 py-3 rounded-2xl bg-violet-600 hover:bg-violet-700">

            Lihat Semua

        </a>

    </div>

    @include('components.tables.transaction-table',[
        'transactions' => collect([
            (object)[
                'invoice' => 'INV-2026-001',
                'product' => 'Mobile Legends',
                'payment' => 'QRIS',
                'total' => 50000,
                'status' => 'success'
            ],
            (object)[
                'invoice' => 'INV-2026-002',
                'product' => 'Free Fire',
                'payment' => 'DANA',
                'total' => 35000,
                'status' => 'pending'
            ]
        ])
    ])

</section>

@endsection