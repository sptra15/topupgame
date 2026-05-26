@extends('layouts.public')

@section('content')

<section class="py-20">

    <div class="max-w-7xl mx-auto px-4">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-3 text-sm text-gray-400 mb-10">

            <a href="/" class="hover:text-violet-400">
                Home
            </a>

            <span>/</span>

            <a href="/games" class="hover:text-violet-400">
                Games
            </a>

            <span>/</span>

            <span class="text-white">
                Mobile Legends
            </span>

        </div>

        <div class="grid lg:grid-cols-3 gap-8">

            {{-- Left --}}
            <div class="lg:col-span-2">

                {{-- Banner --}}
                <div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden mb-8">

                    <img
                        src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                        class="w-full h-[400px] object-cover">

                </div>

                {{-- Description --}}
                <div class="bg-slate-900 border border-white/10 rounded-3xl p-8">

                    <h1 class="text-4xl font-black mb-6">
                        Mobile Legends
                    </h1>

                    <p class="text-gray-400 leading-relaxed">

                        Top up Mobile Legends murah dan instan dengan proses otomatis 24 jam.
                        Mendukung berbagai metode pembayaran lengkap dan aman.

                    </p>

                </div>

            </div>

            {{-- Right --}}
            <div>

                <div class="bg-slate-900 border border-white/10 rounded-3xl p-8 sticky top-28">

                    <h2 class="text-2xl font-bold mb-8">
                        Top Up Sekarang
                    </h2>

                    <form class="space-y-6">

                        {{-- User ID --}}
                        @include('components.forms.input',[
                            'label' => 'User ID',
                            'name' => 'user_id',
                            'placeholder' => 'Masukkan User ID'
                        ])

                        {{-- Zone ID --}}
                        @include('components.forms.input',[
                            'label' => 'Zone ID',
                            'name' => 'zone_id',
                            'placeholder' => 'Masukkan Zone ID'
                        ])

                        {{-- Product --}}
                        @include('components.forms.select',[
                            'label' => 'Pilih Nominal',
                            'name' => 'product'
                        ])

                            <option>86 Diamond</option>
                            <option>172 Diamond</option>
                            <option>257 Diamond</option>

                        @endinclude

                        <button
                            class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 text-lg font-semibold">

                            Lanjut Pembayaran

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection