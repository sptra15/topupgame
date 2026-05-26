@extends('layouts.public')

@section('content')

<section class="py-20">

    <div class="max-w-5xl mx-auto px-4">

        {{-- Header --}}
        <div class="mb-12">

            <h1 class="text-5xl font-black mb-4">
                Checkout
            </h1>

            <p class="text-gray-400">
                Selesaikan pembayaran top up kamu.
            </p>

        </div>

        <div class="grid lg:grid-cols-3 gap-8">

            {{-- Left --}}
            <div class="lg:col-span-2 space-y-8">

                {{-- Product --}}
                <div class="bg-slate-900 border border-white/10 rounded-3xl p-8">

                    <h2 class="text-2xl font-bold mb-6">
                        Detail Pesanan
                    </h2>

                    <div class="flex items-center gap-5">

                        <img
                            src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                            class="w-24 h-24 rounded-3xl object-cover">

                        <div>

                            <h3 class="text-2xl font-bold mb-2">
                                Mobile Legends
                            </h3>

                            <p class="text-gray-400">
                                172 Diamond
                            </p>

                        </div>

                    </div>

                </div>

                {{-- Payment --}}
                <div class="bg-slate-900 border border-white/10 rounded-3xl p-8">

                    <h2 class="text-2xl font-bold mb-6">
                        Metode Pembayaran
                    </h2>

                    <div class="space-y-4">

                        @include('components.cards.payment-card',[
                            'title' => 'QRIS',
                            'description' => 'Pembayaran QRIS',
                            'image' => 'https://cdn-icons-png.flaticon.com/512/5968/5968299.png',
                            'value' => 'qris'
                        ])

                        @include('components.cards.payment-card',[
                            'title' => 'DANA',
                            'description' => 'Pembayaran DANA',
                            'image' => 'https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg',
                            'value' => 'dana'
                        ])

                    </div>

                </div>

            </div>

            {{-- Right --}}
            <div>

                <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 sticky top-28">

                    <h2 class="text-2xl font-bold mb-8">
                        Ringkasan
                    </h2>

                    <div class="space-y-5 mb-8">

                        <div class="flex justify-between">

                            <span class="text-gray-400">
                                Harga
                            </span>

                            <span>
                                Rp 50.000
                            </span>

                        </div>

                        <div class="flex justify-between">

                            <span class="text-gray-400">
                                Biaya Admin
                            </span>

                            <span>
                                Rp 1.000
                            </span>

                        </div>

                        <div class="border-t border-white/10 pt-5 flex justify-between text-xl font-bold">

                            <span>
                                Total
                            </span>

                            <span class="text-violet-400">
                                Rp 51.000
                            </span>

                        </div>

                    </div>

                    <button
                        class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 font-semibold text-lg">

                        Bayar Sekarang

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection