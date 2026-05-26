@extends('layouts.public')

@section('content')

<section class="py-24">

    <div class="max-w-3xl mx-auto px-4">

        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10 text-center">

            {{-- Icon --}}
            <div class="w-32 h-32 rounded-full bg-green-500/10 flex items-center justify-center mx-auto mb-8">

                <div class="text-6xl">
                    ✅
                </div>

            </div>

            {{-- Text --}}
            <h1 class="text-5xl font-black mb-5">
                Pembayaran Berhasil
            </h1>

            <p class="text-gray-400 text-lg leading-relaxed mb-10">

                Pesanan top up kamu sedang diproses otomatis.
                Silakan cek status transaksi secara berkala.

            </p>

            {{-- Invoice --}}
            <div class="bg-slate-950 border border-white/10 rounded-3xl p-8 mb-10 text-left">

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <p class="text-sm text-gray-400 mb-2">
                            Invoice
                        </p>

                        <h3 class="text-xl font-bold">
                            INV-2026-0001
                        </h3>

                    </div>

                    <div>

                        <p class="text-sm text-gray-400 mb-2">
                            Status
                        </p>

                        @include('components.badges.status-badge',[
                            'status' => 'success'
                        ])

                    </div>

                    <div>

                        <p class="text-sm text-gray-400 mb-2">
                            Game
                        </p>

                        <h3 class="font-semibold">
                            Mobile Legends
                        </h3>

                    </div>

                    <div>

                        <p class="text-sm text-gray-400 mb-2">
                            Nominal
                        </p>

                        <h3 class="font-semibold">
                            172 Diamond
                        </h3>

                    </div>

                </div>

            </div>

            {{-- Buttons --}}
            <div class="flex flex-wrap justify-center gap-4">

                <a href="/cek-transaksi"
                    class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 font-semibold">

                    Cek Transaksi

                </a>

                <a href="/"
                    class="px-8 py-4 rounded-2xl border border-white/10 hover:bg-white/5">

                    Kembali Home

                </a>

            </div>

        </div>

    </div>

</section>

@endsection