@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Payment Methods
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola metode pembayaran website.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Tambah Payment

        </button>

    </div>

    {{-- Payment Grid --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        @php
            $payments = [
                [
                    'name' => 'QRIS',
                    'image' => 'https://cdn-icons-png.flaticon.com/512/5968/5968299.png',
                    'fee' => 'Rp 1.000',
                    'status' => 'active'
                ],
                [
                    'name' => 'DANA',
                    'image' => 'https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg',
                    'fee' => 'Rp 1.500',
                    'status' => 'active'
                ],
                [
                    'name' => 'OVO',
                    'image' => 'https://upload.wikimedia.org/wikipedia/commons/e/eb/Logo_ovo_purple.svg',
                    'fee' => 'Rp 2.000',
                    'status' => 'inactive'
                ],
                [
                    'name' => 'Bank Transfer',
                    'image' => 'https://cdn-icons-png.flaticon.com/512/2830/2830284.png',
                    'fee' => 'Rp 4.000',
                    'status' => 'active'
                ]
            ];
        @endphp

        @foreach($payments as $payment)

        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8 relative overflow-hidden">

            <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-violet-500/10"></div>

            <div class="relative z-10">

                {{-- Logo --}}
                <div class="w-20 h-20 rounded-3xl bg-white p-4 flex items-center justify-center mb-6">

                    <img
                        src="{{ $payment['image'] }}"
                        class="w-full h-full object-contain">

                </div>

                {{-- Content --}}
                <div class="mb-8">

                    <h2 class="text-3xl font-black mb-3">
                        {{ $payment['name'] }}
                    </h2>

                    <p class="text-gray-400 mb-5">
                        Fee: {{ $payment['fee'] }}
                    </p>

                    @include('components.badges.status-badge',[
                        'status' => $payment['status']
                    ])

                </div>

                {{-- Actions --}}
                <div class="flex gap-3">

                    <button
                        class="flex-1 py-3 rounded-2xl bg-cyan-500 hover:bg-cyan-600">

                        Edit

                    </button>

                    <button
                        class="flex-1 py-3 rounded-2xl bg-red-500 hover:bg-red-600">

                        Disable

                    </button>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</section>

@endsection