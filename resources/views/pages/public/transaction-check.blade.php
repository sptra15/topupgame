@extends('layouts.public')

@section('content')

<section class="py-24">

    <div class="max-w-4xl mx-auto px-4">

        {{-- Header --}}
        <div class="text-center mb-14">

            <h1 class="text-5xl font-black mb-5">
                Cek Transaksi
            </h1>

            <p class="text-gray-400 text-lg">

                Masukkan invoice untuk melihat status transaksi.

            </p>

        </div>

        {{-- Search --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10 mb-10">

            <form class="space-y-6">

                @include('components.forms.input',[
                    'label' => 'Invoice Number',
                    'name' => 'invoice',
                    'placeholder' => 'Masukkan Invoice'
                ])

                <button
                    class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 font-semibold text-lg">

                    Cari Transaksi

                </button>

            </form>

        </div>

        {{-- Result --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 mb-10">

                <div>

                    <p class="text-sm text-gray-400 mb-2">
                        Invoice
                    </p>

                    <h2 class="text-3xl font-black">
                        INV-2026-0001
                    </h2>

                </div>

                @include('components.badges.status-badge',[
                    'status' => 'success'
                ])

            </div>

            <div class="grid md:grid-cols-2 gap-8">

                <div>

                    <p class="text-sm text-gray-400 mb-2">
                        Game
                    </p>

                    <h3 class="text-xl font-bold">
                        Mobile Legends
                    </h3>

                </div>

                <div>

                    <p class="text-sm text-gray-400 mb-2">
                        Nominal
                    </p>

                    <h3 class="text-xl font-bold">
                        172 Diamond
                    </h3>

                </div>

                <div>

                    <p class="text-sm text-gray-400 mb-2">
                        Payment
                    </p>

                    <h3 class="text-xl font-bold">
                        QRIS
                    </h3>

                </div>

                <div>

                    <p class="text-sm text-gray-400 mb-2">
                        Total
                    </p>

                    <h3 class="text-xl font-bold text-violet-400">
                        Rp 51.000
                    </h3>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection