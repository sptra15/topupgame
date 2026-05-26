@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Games
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola semua game yang tersedia.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Tambah Game

        </button>

    </div>

    {{-- Game Grid --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        @for($i = 0; $i < 8; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden">

            <img
                src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                class="w-full h-52 object-cover">

            <div class="p-6">

                <div class="flex items-center justify-between mb-5">

                    <h2 class="text-2xl font-black">
                        MLBB
                    </h2>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

                <p class="text-gray-400 mb-8">

                    Mobile Legends Diamond Top Up.

                </p>

                <div class="flex gap-3">

                    <button
                        class="flex-1 py-3 rounded-2xl bg-cyan-500 hover:bg-cyan-600">

                        Edit

                    </button>

                    <button
                        class="flex-1 py-3 rounded-2xl bg-red-500 hover:bg-red-600">

                        Delete

                    </button>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection