@extends('layouts.public')

@section('content')

<section class="py-12 lg:py-20">

    <div class="max-w-7xl mx-auto px-4">

        {{-- Header --}}
        <div class="relative overflow-hidden rounded-[36px] sm:rounded-[50px] bg-slate-900 border border-white/10 p-6 sm:p-10 lg:p-14 mb-10 lg:mb-14">

            <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-cyan-500/20 blur-3xl"></div>

            <div class="absolute -left-24 -bottom-24 w-80 h-80 rounded-full bg-violet-600/10 blur-3xl"></div>

            <div class="relative z-10 max-w-4xl">

                <span class="inline-flex px-5 py-3 rounded-full bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 mb-6">
                    News & Updates
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black mb-6">
                    Berita dan Update Game
                </h1>

                <p class="text-gray-400 text-base sm:text-lg max-w-2xl leading-relaxed">
                    Baca update promo, event game, tips top up, dan informasi terbaru dari TopUp Game.
                </p>

            </div>

        </div>

        {{-- Search & Filter --}}
        <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[36px] p-5 sm:p-6 mb-10">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div class="md:col-span-2">

                    <label class="block mb-3 font-semibold">
                        Search News
                    </label>

                    <input
                        type="text"
                        placeholder="Cari artikel, promo, event, atau tutorial..."
                        class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4 focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/20 transition">

                </div>

                <x-forms.select
                    label="Category"
                    name="category"
                    placeholder="Semua Category"
                    icon="📰">

                    <option value="game-news" class="bg-slate-900 text-white">
                        Game News
                    </option>

                    <option value="promo" class="bg-slate-900 text-white">
                        Promo
                    </option>

                    <option value="tutorial" class="bg-slate-900 text-white">
                        Tutorial
                    </option>

                    <option value="membership" class="bg-slate-900 text-white">
                        Membership
                    </option>

                    <option value="update" class="bg-slate-900 text-white">
                        Update
                    </option>

                </x-forms.select>

            </div>

        </div>

        {{-- Featured News --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">

            {{-- Main Featured --}}
            <article class="relative overflow-hidden rounded-4xl border border-white/10 bg-slate-900 min-h-105">

                <img
                    src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                    class="absolute inset-0 w-full h-full object-cover">

                <div class="absolute inset-0 bg-linear-to-t from-slate-950 via-slate-950/50 to-transparent"></div>

                <div class="relative z-10 h-full min-h-105 flex flex-col justify-end p-6 sm:p-8">

                    <div>

                        <span class="inline-flex px-4 py-2 rounded-full bg-violet-600 text-sm font-semibold mb-5">
                            Featured
                        </span>

                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black mb-4">
                            Promo Top Up Mobile Legends Minggu Ini
                        </h2>

                        <p class="text-gray-300 leading-relaxed mb-6 max-w-2xl">
                            Dapatkan harga spesial untuk pembelian diamond Mobile Legends selama event berlangsung.
                        </p>

                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6">

                            <a href="#"
                                class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition text-center font-bold">

                                Baca Artikel

                            </a>

                            <span class="text-sm text-gray-400">
                                26 Mei 2026 • 5 menit baca
                            </span>

                        </div>

                    </div>

                </div>

            </article>

            {{-- Featured List --}}
            <div class="space-y-6">

                @php
                    $featured = [
                        [
                            'title' => 'Cara Cek Status Transaksi Top Up',
                            'category' => 'Tutorial',
                            'icon' => '🔍',
                            'description' => 'Pelajari cara mengecek status transaksi menggunakan invoice.'
                        ],
                        [
                            'title' => 'Event Free Fire Terbaru Bulan Ini',
                            'category' => 'Game News',
                            'icon' => '🔥',
                            'description' => 'Update event Free Fire terbaru dengan reward menarik.'
                        ],
                        [
                            'title' => 'Keuntungan Top Up sebagai Member',
                            'category' => 'Membership',
                            'icon' => '👑',
                            'description' => 'Dapatkan voucher, cashback, dan benefit eksklusif member.'
                        ],
                    ];
                @endphp

                @foreach($featured as $item)

                    <a href="#"
                        class="flex gap-5 bg-slate-900 border border-white/10 rounded-[28px] p-5 hover:-translate-y-1 hover:border-violet-500/50 transition">

                        <div class="w-16 h-16 rounded-2xl bg-violet-500/20 flex items-center justify-center text-3xl shrink-0">
                            {{ $item['icon'] }}
                        </div>

                        <div class="min-w-0">

                            <span class="text-violet-400 text-sm font-semibold">
                                {{ $item['category'] }}
                            </span>

                            <h3 class="text-xl sm:text-2xl font-black mt-2 mb-2">
                                {{ $item['title'] }}
                            </h3>

                            <p class="text-gray-400 text-sm leading-relaxed">
                                {{ $item['description'] }}
                            </p>

                        </div>

                    </a>

                @endforeach

            </div>

        </div>

        {{-- Category Pills --}}
        <div class="responsive-scroll mb-10">

            <div class="flex items-center gap-3 min-w-max">

                @foreach(['Semua', 'Game News', 'Promo', 'Tutorial', 'Membership', 'Update'] as $index => $category)

                    <button class="px-5 py-3 rounded-2xl border transition whitespace-nowrap
                        {{ $index === 0 ? 'bg-violet-600 border-violet-600 text-white' : 'bg-white/5 border-white/10 hover:bg-white/10 text-gray-300' }}">

                        {{ $category }}

                    </button>

                @endforeach

            </div>

        </div>

        {{-- News Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            @php
                $news = [
                    [
                        'title' => 'Tips Top Up Game Aman dan Cepat',
                        'category' => 'Tutorial',
                        'date' => '26 Mei 2026',
                        'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e',
                    ],
                    [
                        'title' => 'Promo Cashback Wallet untuk Member',
                        'category' => 'Promo',
                        'date' => '25 Mei 2026',
                        'image' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420',
                    ],
                    [
                        'title' => 'Update Patch Mobile Legends Terbaru',
                        'category' => 'Game News',
                        'date' => '24 Mei 2026',
                        'image' => 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8',
                    ],
                    [
                        'title' => 'Cara Menggunakan Voucher Top Up',
                        'category' => 'Tutorial',
                        'date' => '23 Mei 2026',
                        'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f',
                    ],
                    [
                        'title' => 'Event PUBG Mobile Minggu Ini',
                        'category' => 'Game News',
                        'date' => '22 Mei 2026',
                        'image' => 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f',
                    ],
                    [
                        'title' => 'Benefit Upgrade Membership Gold',
                        'category' => 'Membership',
                        'date' => '21 Mei 2026',
                        'image' => 'https://images.unsplash.com/photo-1542751110-97427bbecf20',
                    ],
                ];
            @endphp

            @foreach($news as $item)

                <article class="bg-slate-900 border border-white/10 rounded-[30px] overflow-hidden hover:-translate-y-1 hover:border-violet-500/50 transition">

                    <div class="relative">

                        <img
                            src="{{ $item['image'] }}"
                            class="w-full h-52 object-cover">

                        <div class="absolute inset-0 bg-linear-to-t from-slate-950/70 via-transparent to-transparent"></div>

                        <div class="absolute top-4 left-4">

                            <span class="inline-flex px-4 py-2 rounded-full bg-violet-600 text-sm font-semibold">
                                {{ $item['category'] }}
                            </span>

                        </div>

                    </div>

                    <div class="p-6">

                        <h2 class="text-2xl font-black mb-3">
                            {{ $item['title'] }}
                        </h2>

                        <p class="text-gray-400 mb-6 leading-relaxed">
                            Ringkasan artikel singkat yang menjelaskan isi berita, promo, atau update terbaru.
                        </p>

                        <div class="flex items-center justify-between gap-4">

                            <span class="text-sm text-gray-500">
                                {{ $item['date'] }}
                            </span>

                            <a href="#"
                                class="text-violet-400 font-semibold">

                                Baca →

                            </a>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        {{-- Newsletter CTA --}}
        <div class="mt-14 relative overflow-hidden rounded-4xl sm:rounded-[45px] bg-slate-900 border border-white/10 p-6 sm:p-10">

            <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-violet-600/20 blur-3xl"></div>

            <div class="absolute -left-20 -bottom-20 w-72 h-72 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                <div>

                    <span class="inline-flex px-4 py-2 rounded-full bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 mb-5">
                        Newsletter
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-black mb-4">
                        Jangan Ketinggalan Promo Terbaru
                    </h2>

                    <p class="text-gray-400 leading-relaxed">
                        Dapatkan informasi event, promo, dan update game langsung dari halaman news kami.
                    </p>

                </div>

                <div class="flex flex-col sm:flex-row gap-4">

                    <input
                        type="email"
                        placeholder="Masukkan email kamu"
                        class="flex-1 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/20 transition">

                    <button
                        type="button"
                        onclick="showToast('success','Email berhasil didaftarkan.')"
                        class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition font-bold">

                        Subscribe

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
