@extends('layouts.dashboard')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Wallet
        </h1>

        <p class="text-gray-400 text-lg">
            Kelola saldo wallet dan deposit akun kamu.
        </p>

    </div>

    {{-- Balance Card --}}
    <div class="bg-gradient-to-r from-violet-600 to-cyan-500 rounded-[40px] p-10 mb-10 relative overflow-hidden">

        <div class="relative z-10">

            <p class="text-white/80 mb-4">
                Total Saldo
            </p>

            <h2 class="text-6xl font-black mb-8">
                Rp 500.000
            </h2>

            <div class="flex flex-wrap gap-4">

                <button
                    class="px-6 py-4 rounded-2xl bg-white text-black font-semibold hover:scale-105 transition">

                    Deposit

                </button>

                <button
                    class="px-6 py-4 rounded-2xl border border-white/20 hover:bg-white/10">

                    Riwayat Wallet

                </button>

            </div>

        </div>

        <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-white/10"></div>

    </div>

    {{-- Deposit Form --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        <h2 class="text-3xl font-black mb-8">
            Deposit Saldo
        </h2>

        <form class="space-y-6">

            @include('components.forms.input',[
                'label' => 'Nominal Deposit',
                'name' => 'amount',
                'placeholder' => 'Masukkan Nominal'
            ])

            @include('components.forms.select',[
                'label' => 'Metode Pembayaran',
                'name' => 'payment_method'
            ])

                <option>QRIS</option>
                <option>DANA</option>
                <option>OVO</option>
                <option>Bank Transfer</option>

            @endinclude

            <button
                class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 font-semibold text-lg">

                Deposit Sekarang

            </button>

        </form>

    </div>

</section>

@endsection