@extends('layouts.public')

@section('content')

<section class="min-h-[80vh] flex items-center justify-center py-16">

    <div class="max-w-4xl mx-auto px-4 text-center">

        <div class="relative overflow-hidden rounded-[36px] sm:rounded-[50px] bg-slate-900 border border-white/10 p-8 sm:p-12 lg:p-16">

            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-violet-600/20 blur-3xl"></div>

            <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-cyan-500/20 blur-3xl"></div>

            <div class="relative z-10">

                <div class="w-28 h-28 rounded-full bg-yellow-500/20 flex items-center justify-center text-6xl mx-auto mb-8">

                    🛠️

                </div>

                <span class="inline-flex px-5 py-3 rounded-full bg-yellow-500/10 text-yellow-400 border border-yellow-500/20 mb-6">

                    Maintenance Mode

                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black mb-6">

                    Website Sedang Maintenance

                </h1>

                <p class="text-gray-400 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto mb-10">

                    Kami sedang melakukan peningkatan sistem agar layanan top up lebih cepat,
                    stabil, dan aman. Silakan kembali beberapa saat lagi.

                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-10">

                    <div class="rounded-3xl bg-white/5 border border-white/10 p-5">

                        <h3 class="text-3xl font-black mb-2">
                            02
                        </h3>

                        <p class="text-gray-400 text-sm">
                            Jam
                        </p>

                    </div>

                    <div class="rounded-3xl bg-white/5 border border-white/10 p-5">

                        <h3 class="text-3xl font-black mb-2">
                            30
                        </h3>

                        <p class="text-gray-400 text-sm">
                            Menit
                        </p>

                    </div>

                    <div class="rounded-3xl bg-white/5 border border-white/10 p-5">

                        <h3 class="text-3xl font-black mb-2">
                            00
                        </h3>

                        <p class="text-gray-400 text-sm">
                            Detik
                        </p>

                    </div>

                </div>

                <a href="/"
                    class="inline-flex px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition font-semibold">

                    Refresh Website

                </a>

            </div>

        </div>

    </div>

</section>

@endsection