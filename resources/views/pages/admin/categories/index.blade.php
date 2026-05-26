@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Categories
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola kategori game dan produk.
            </p>

        </div>

        @include('components.modals.category-modal')

    </div>

    {{-- Categories Grid --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        @php
            $categories = [
                'MOBA',
                'FPS',
                'Battle Royale',
                'MMORPG',
                'RPG',
                'Sports',
                'Sandbox',
                'Anime'
            ];
        @endphp

        @foreach($categories as $category)

        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8 relative overflow-hidden">

            <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-violet-500/10"></div>

            <div class="relative z-10">

                {{-- Icon --}}
                <div class="w-16 h-16 rounded-2xl bg-violet-500/20 flex items-center justify-center text-3xl mb-6">

                    🎮

                </div>

                {{-- Content --}}
                <h2 class="text-3xl font-black mb-4">
                    {{ $category }}
                </h2>

                <p class="text-gray-400 mb-8">

                    Kategori game {{ $category }} aktif digunakan.

                </p>

                {{-- Actions --}}
                <div class="flex gap-3">

                    <button
                        class="flex-1 py-3 rounded-2xl bg-cyan-500 hover:bg-cyan-600 transition">

                        Edit

                    </button>

                    <button
                        class="flex-1 py-3 rounded-2xl bg-red-500 hover:bg-red-600 transition">

                        Delete

                    </button>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</section>

@endsection