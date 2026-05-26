@extends('layouts.public')

@section('content')

<section class="py-24">

    <div class="max-w-7xl mx-auto px-4">

        {{-- Header --}}
        <div class="mb-14">

            <h1 class="text-5xl font-black mb-5">
                News & Update
            </h1>

            <p class="text-gray-400 text-lg">
                Berita terbaru dunia game dan event top up.
            </p>

        </div>

        {{-- News Grid --}}
        <div class="grid lg:grid-cols-3 gap-8">

            @for($i = 0; $i < 6; $i++)

            <article class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden">

                <img
                    src="https://images.unsplash.com/photo-1511512578047-dfb367046420"
                    class="w-full h-60 object-cover">

                <div class="p-8">

                    <div class="flex items-center gap-3 text-sm text-gray-400 mb-5">

                        <span>
                            Gaming
                        </span>

                        <span>
                            •
                        </span>

                        <span>
                            26 Mei 2026
                        </span>

                    </div>

                    <h2 class="text-2xl font-bold mb-5 leading-snug">

                        Update terbaru Mobile Legends menghadirkan hero baru.

                    </h2>

                    <p class="text-gray-400 leading-relaxed mb-8">

                        Event terbaru memberikan hadiah skin epic gratis untuk player.

                    </p>

                    <a href="#"
                        class="inline-flex items-center gap-3 text-violet-400 hover:text-violet-300">

                        Baca Selengkapnya →

                    </a>

                </div>

            </article>

            @endfor

        </div>

    </div>

</section>

@endsection