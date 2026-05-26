@extends('layouts.dashboard')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Voucher & Promo
        </h1>

        <p class="text-gray-400 text-lg">
            Gunakan voucher untuk mendapatkan potongan harga.
        </p>

    </div>

    {{-- Voucher Grid --}}
    <div class="grid lg:grid-cols-2 gap-8">

        @for($i = 0; $i < 4; $i++)

        <div class="bg-gradient-to-r from-violet-600 to-cyan-500 rounded-[40px] p-8 relative overflow-hidden">

            <div class="relative z-10">

                <span class="px-4 py-2 rounded-full bg-white/20 text-sm">
                    Voucher Aktif
                </span>

                <h2 class="text-4xl font-black mt-6 mb-4">
                    DISKON20
                </h2>

                <p class="text-white/80 mb-8">

                    Potongan harga 20% untuk semua transaksi game.

                </p>

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-white/70">
                            Expired
                        </p>

                        <h4 class="font-bold">
                            30 Mei 2026
                        </h4>

                    </div>

                    <button
                        class="px-5 py-3 rounded-2xl bg-white text-black font-semibold">

                        Gunakan

                    </button>

                </div>

            </div>

            <div class="absolute -right-10 -top-10 w-52 h-52 rounded-full bg-white/10"></div>

        </div>

        @endfor

    </div>

</section>

@endsection