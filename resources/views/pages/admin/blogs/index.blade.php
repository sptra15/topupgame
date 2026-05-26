@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Blogs & News
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola artikel dan berita website.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Create Article

        </button>

    </div>

    {{-- Blog Grid --}}
    <div class="grid lg:grid-cols-2 xl:grid-cols-3 gap-8">

        @for($i = 0; $i < 6; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden group">

            {{-- Thumbnail --}}
            <div class="overflow-hidden">

                <img
                    src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                    class="w-full h-60 object-cover group-hover:scale-110 transition duration-500">

            </div>

            {{-- Content --}}
            <div class="p-8">

                <div class="flex items-center justify-between mb-5">

                    <span class="px-4 py-2 rounded-full bg-violet-500/20 text-violet-400 text-sm">
                        Gaming
                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'published'
                    ])

                </div>

                <h2 class="text-2xl font-black mb-4 leading-snug">

                    Update Event Mobile Legends Mei 2026

                </h2>

                <p class="text-gray-400 mb-8 leading-relaxed">

                    Informasi terbaru mengenai event, skin, dan promo top up terbaru.

                </p>

                {{-- Footer --}}
                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm text-gray-500">
                            12 Mei 2026
                        </p>

                    </div>

                    <div class="flex gap-3">

                        <button
                            class="px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-600">

                            Edit

                        </button>

                        <button
                            class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600">

                            Delete

                        </button>

                    </div>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection