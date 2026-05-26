@extends('layouts.public')

@section('content')

<section class="py-20">

    <div class="max-w-7xl mx-auto px-4">

        {{-- Header --}}
        <div class="mb-12">

            <h1 class="text-5xl font-black mb-4">
                Semua Game
            </h1>

            <p class="text-gray-400 text-lg">
                Pilih game favorit kamu dan lakukan top up instan.
            </p>

        </div>

        {{-- Search --}}
        <div class="mb-10">

            <div class="relative">

                <input
                    type="text"
                    placeholder="Cari game..."
                    class="w-full bg-slate-900 border border-white/10 rounded-3xl px-6 py-5 focus:outline-none focus:border-violet-500">

                <button
                    class="absolute right-3 top-3 px-5 py-2 rounded-2xl bg-violet-600 hover:bg-violet-700">

                    Search

                </button>

            </div>

        </div>

        {{-- Categories --}}
        <div class="flex flex-wrap gap-4 mb-12">

            <button class="px-5 py-3 rounded-2xl bg-violet-600">
                All
            </button>

            <button class="px-5 py-3 rounded-2xl bg-slate-900 border border-white/10 hover:bg-white/5">
                MOBA
            </button>

            <button class="px-5 py-3 rounded-2xl bg-slate-900 border border-white/10 hover:bg-white/5">
                Battle Royale
            </button>

            <button class="px-5 py-3 rounded-2xl bg-slate-900 border border-white/10 hover:bg-white/5">
                FPS
            </button>

            <button class="px-5 py-3 rounded-2xl bg-slate-900 border border-white/10 hover:bg-white/5">
                MMORPG
            </button>

        </div>

        {{-- Game Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

            @for($i = 0; $i < 8; $i++)

                @include('components.cards.game-card',[
                    'title' => 'Mobile Legends',
                    'description' => 'Diamond ML Murah',
                    'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e',
                    'url' => '/games/mobile-legends'
                ])

            @endfor

        </div>

    </div>

</section>

@endsection