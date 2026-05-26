@extends('layouts.dashboard')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Transactions
            </h1>

            <p class="text-gray-400 text-lg">
                Semua riwayat transaksi akun kamu.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            Download Report

        </button>

    </div>

    {{-- Filters --}}
    <div class="bg-slate-900 border border-white/10 rounded-3xl p-6 mb-8">

        <div class="grid md:grid-cols-3 gap-5">

            @include('components.forms.input',[
                'label' => 'Cari Invoice',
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
                'label' => 'Metode Pembayaran',
                'name' => 'payment'
            ])

                <option>Semua</option>
                <option>QRIS</option>
                <option>DANA</option>
                <option>OVO</option>

            @endinclude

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
                'product' => 'PUBG Mobile',
                'payment' => 'DANA',
                'total' => 75000,
                'status' => 'pending'
            ],
            (object)[
                'invoice' => 'INV-2026-003',
                'product' => 'Valorant',
                'payment' => 'OVO',
                'total' => 120000,
                'status' => 'failed'
            ]
        ])
    ])

</section>

@endsection