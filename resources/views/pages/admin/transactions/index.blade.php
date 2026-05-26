@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Transactions
            </h1>

            <p class="text-gray-400 text-lg">
                Monitoring seluruh transaksi user.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            Export Excel

        </button>

    </div>

    {{-- Statistics --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        @include('components.cards.statistic-card',[
            'title' => 'Success',
            'value' => '1.240',
            'growth' => '15',
            'icon' => '✅'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Pending',
            'value' => '214',
            'growth' => '7',
            'icon' => '⏳'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Failed',
            'value' => '31',
            'growth' => '2',
            'icon' => '❌'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Revenue',
            'value' => 'Rp 24JT',
            'growth' => '20',
            'icon' => '💰'
        ])

    </div>

    {{-- Filters --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-6 mb-8">

        <div class="grid md:grid-cols-4 gap-5">

            @include('components.forms.input',[
                'label' => 'Search Invoice',
                'name' => 'search',
                'placeholder' => 'Cari transaksi'
            ])

            @include('components.forms.select',[
                'label' => 'Status',
                'name' => 'status'
            ])

                <option>Semua</option>
                <option>Success</option>
                <option>Pending</option>
                <option>Failed</option>

            @endinclude

            @include('components.forms.select',[
                'label' => 'Payment',
                'name' => 'payment'
            ])

                <option>QRIS</option>
                <option>DANA</option>
                <option>OVO</option>

            @endinclude

            @include('components.forms.input',[
                'label' => 'Tanggal',
                'name' => 'date',
                'type' => 'date'
            ])

        </div>

    </div>

    {{-- Table --}}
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
                'total' => 75000,
                'status' => 'pending'
            ],
            (object)[
                'invoice' => 'INV-2026-003',
                'product' => 'PUBG Mobile',
                'payment' => 'OVO',
                'total' => 95000,
                'status' => 'failed'
            ]
        ])
    ])

</section>

@endsection