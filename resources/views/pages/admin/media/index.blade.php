@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Media Manager
            </h1>

            <p class="text-gray-400 text-lg">
                Upload dan kelola semua media website.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Upload Media

        </button>

    </div>

    {{-- Upload Area --}}
    <div class="bg-slate-900 border-2 border-dashed border-white/10 rounded-[40px] p-16 text-center mb-10">

        <div class="w-24 h-24 rounded-full bg-violet-500/20 flex items-center justify-center text-5xl mx-auto mb-8">

            📁

        </div>

        <h2 class="text-4xl font-black mb-4">
            Upload Media
        </h2>

        <p class="text-gray-400 max-w-2xl mx-auto mb-8">

            Drag & drop gambar atau klik tombol upload untuk menambahkan media baru.

        </p>

        <button
            class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            Pilih File

        </button>

    </div>

    {{-- Gallery --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        @for($i = 0; $i < 8; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden group">

            {{-- Image --}}
            <div class="relative overflow-hidden">

                <img
                    src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                    class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">

                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-3">

                    <button
                        class="px-4 py-2 rounded-xl bg-white text-black font-semibold">

                        Copy URL

                    </button>

                    <button
                        class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600">

                        Delete

                    </button>

                </div>

            </div>

            {{-- Info --}}
            <div class="p-6">

                <h3 class="font-bold text-lg mb-2 truncate">
                    banner-home.jpg
                </h3>

                <p class="text-sm text-gray-400">
                    Uploaded 2 hours ago
                </p>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection