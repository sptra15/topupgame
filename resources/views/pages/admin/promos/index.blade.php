@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Promo & Voucher
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola voucher dan promo website.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Tambah Promo

        </button>

    </div>

    {{-- Promo Grid --}}
    <div class="grid lg:grid-cols-2 gap-8">

        @for($i = 0; $i < 4; $i++)

        <div class="bg-gradient-to-r from-violet-600 to-cyan-500 rounded-[40px] p-10 relative overflow-hidden">

            <div class="absolute -right-20 -top-20 w-60 h-60 rounded-full bg-white/10"></div>

            <div class="relative z-10">

                <div class="flex items-start justify-between mb-8">

                    <div>

                        <span class="px-4 py-2 rounded-full bg-white/20 text-sm">
                            ACTIVE
                        </span>

                        <h2 class="text-5xl font-black mt-6 mb-4">
                            DISKON20
                        </h2>

                    </div>

                    <div class="text-right">

                        <p class="text-white/70 text-sm">
                            Expired
                        </p>

                        <h4 class="font-bold">
                            30 Mei 2026
                        </h4>

                    </div>

                </div>

                <p class="text-white/80 text-lg mb-10">

                    Potongan harga 20% untuk semua transaksi top up game.

                </p>

                <div class="grid grid-cols-2 gap-5 mb-10">

                    <div class="bg-white/10 rounded-2xl p-5">

                        <p class="text-sm text-white/70 mb-2">
                            Minimal Transaksi
                        </p>

                        <h4 class="text-2xl font-black">
                            Rp 50K
                        </h4>

                    </div>

                    <div class="bg-white/10 rounded-2xl p-5">

                        <p class="text-sm text-white/70 mb-2">
                            Cashback
                        </p>

                        <h4 class="text-2xl font-black">
                            20%
                        </h4>

                    </div>

                </div>

                <div class="flex gap-4">

                    <button
                        class="flex-1 py-4 rounded-2xl bg-white text-black font-semibold">

                        Edit

                    </button>

                    <button
                        class="flex-1 py-4 rounded-2xl bg-red-500 hover:bg-red-600">

                        Delete

                    </button>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection