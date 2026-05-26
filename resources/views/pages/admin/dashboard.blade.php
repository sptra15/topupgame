@extends('layouts.admin')

@section('content')

{{-- Header --}}
<section class="mb-10">

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Admin Dashboard
            </h1>

            <p class="text-gray-400 text-lg">
                Monitoring transaksi, produk, user, dan sistem website.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            Generate Report

        </button>

    </div>

</section>

{{-- Statistics --}}
<section class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

    @include('components.cards.statistic-card',[
        'title' => 'Total Revenue',
        'value' => 'Rp 12JT',
        'growth' => '18',
        'icon' => '💰'
    ])

    @include('components.cards.statistic-card',[
        'title' => 'Transactions',
        'value' => '2.541',
        'growth' => '12',
        'icon' => '💳'
    ])

    @include('components.cards.statistic-card',[
        'title' => 'Customers',
        'value' => '1.220',
        'growth' => '9',
        'icon' => '👤'
    ])

    @include('components.cards.statistic-card',[
        'title' => 'Products',
        'value' => '432',
        'growth' => '6',
        'icon' => '🎮'
    ])

</section>

{{-- Tables --}}
<div class="grid xl:grid-cols-3 gap-8">

    {{-- Transactions --}}
    <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-[40px] p-8">

        <div class="flex items-center justify-between mb-8">

            <div>

                <h2 class="text-3xl font-black mb-2">
                    Latest Transactions
                </h2>

                <p class="text-gray-400">
                    Aktivitas transaksi terbaru.
                </p>

            </div>

        </div>

        @include('components.tables.transaction-table',[
            'transactions' => collect([
                (object)[
                    'invoice' => 'INV-1001',
                    'product' => 'Mobile Legends',
                    'payment' => 'QRIS',
                    'total' => 50000,
                    'status' => 'success'
                ],
                (object)[
                    'invoice' => 'INV-1002',
                    'product' => 'Free Fire',
                    'payment' => 'DANA',
                    'total' => 70000,
                    'status' => 'pending'
                ]
            ])
        ])

    </div>

    {{-- Quick Menu --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

        <h2 class="text-3xl font-black mb-8">
            Quick Access
        </h2>

        <div class="space-y-4">

            <a href="#"
                class="flex items-center justify-between px-6 py-5 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                <span>
                    Manage Products
                </span>

                <span>
                    →
                </span>

            </a>

            <a href="#"
                class="flex items-center justify-between px-6 py-5 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                <span>
                    Manage Games
                </span>

                <span>
                    →
                </span>

            </a>

            <a href="#"
                class="flex items-center justify-between px-6 py-5 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                <span>
                    Manage Transactions
                </span>

                <span>
                    →
                </span>

            </a>

            <a href="#"
                class="flex items-center justify-between px-6 py-5 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                <span>
                    Manage CMS
                </span>

                <span>
                    →
                </span>

            </a>

        </div>

    </div>

</div>

@endsection