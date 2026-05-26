@extends('layouts.public')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden">

    <div class="absolute inset-0 bg-gradient-to-r from-violet-600/20 to-cyan-500/20 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 py-24">

        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- LEFT --}}
            <div>

                <div class="inline-flex items-center gap-3 px-5 py-3 rounded-full bg-violet-500/10 border border-violet-500/20 mb-8">

                    <span class="w-3 h-3 rounded-full bg-green-400"></span>

                    Top Up Otomatis 24 Jam

                </div>

                <h1 class="text-5xl lg:text-7xl font-black leading-tight mb-8">

                    Top Up Game
                    <span class="text-violet-400">
                        Cepat
                    </span>
                    &
                    <span class="text-cyan-400">
                        Murah
                    </span>

                </h1>

                <p class="text-gray-400 text-lg leading-relaxed mb-10">

                    Website top up game modern dengan pembayaran lengkap,
                    transaksi instan, dan sistem membership premium.

                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="/games"
                        class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 font-semibold">

                        Top Up Sekarang

                    </a>

                    <a href="/cek-transaksi"
                        class="px-8 py-4 rounded-2xl border border-white/10 hover:bg-white/5">

                        Cek Transaksi

                    </a>

                </div>

            </div>

            {{-- RIGHT --}}
            <div>

                <div class="bg-slate-900 border border-white/10 rounded-[40px] p-6">

                    <img
                        src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                        class="rounded-[30px] w-full h-[500px] object-cover">

                </div>

            </div>

        </div>

    </div>

</section>

{{-- POPULAR GAMES --}}
<section class="py-20">

    <div class="max-w-7xl mx-auto px-4">

        <div class="flex items-end justify-between mb-12">

            <div>

                <h2 class="text-4xl font-black mb-4">
                    Popular Games
                </h2>

                <p class="text-gray-400">
                    Game paling populer hari ini
                </p>

            </div>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

            @include('components.cards.game-card',[
                'title' => 'Mobile Legends',
                'description' => 'Diamond ML Murah',
                'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e',
                'url' => '#'
            ])

            @include('components.cards.game-card',[
                'title' => 'Free Fire',
                'description' => 'Diamond FF Instant',
                'image' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420',
                'url' => '#'
            ])

            @include('components.cards.game-card',[
                'title' => 'PUBG Mobile',
                'description' => 'UC PUBG Murah',
                'image' => 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8',
                'url' => '#'
            ])

            @include('components.cards.game-card',[
                'title' => 'Valorant',
                'description' => 'Valorant Points',
                'image' => 'https://images.unsplash.com/photo-1542751110-97427bbecf20',
                'url' => '#'
            ])

        </div>

    </div>

</section>

@endsection