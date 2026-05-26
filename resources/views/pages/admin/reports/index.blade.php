@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Reports & Analytics
            </h1>

            <p class="text-gray-400 text-lg">
                Statistik transaksi dan revenue website.
            </p>

        </div>

        <div class="flex gap-4">

            <button
                class="px-6 py-4 rounded-2xl bg-green-500 hover:bg-green-600">

                Export Excel

            </button>

            <button
                class="px-6 py-4 rounded-2xl bg-red-500 hover:bg-red-600">

                Export PDF

            </button>

        </div>

    </div>

    {{-- Statistics --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        @include('components.cards.statistic-card',[
            'title' => 'Revenue',
            'value' => 'Rp 124JT',
            'growth' => '18',
            'icon' => '💰'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Transactions',
            'value' => '12.420',
            'growth' => '11',
            'icon' => '💳'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Customers',
            'value' => '5.201',
            'growth' => '9',
            'icon' => '👥'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Profit',
            'value' => 'Rp 32JT',
            'growth' => '7',
            'icon' => '📈'
        ])

    </div>

    {{-- Chart --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10 mb-10">

        <div class="flex items-center justify-between mb-10">

            <div>

                <h2 class="text-3xl font-black mb-3">
                    Revenue Chart
                </h2>

                <p class="text-gray-400">
                    Statistik revenue bulanan.
                </p>

            </div>

        </div>

        {{-- Fake Chart --}}
        <div class="h-[400px] flex items-end gap-5">

            @php
                $charts = [40,80,60,120,90,140,110,170,150,200,180,220];
            @endphp

            @foreach($charts as $chart)

            <div class="flex-1 bg-gradient-to-t from-violet-600 to-cyan-500 rounded-t-3xl"
                style="height: {{ $chart }}px">

            </div>

            @endforeach

        </div>

    </div>

    {{-- Top Games --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        <h2 class="text-3xl font-black mb-8">
            Top Selling Games
        </h2>

        <div class="space-y-5">

            @for($i = 0; $i < 5; $i++)

            <div class="flex items-center justify-between p-5 rounded-3xl bg-white/5">

                <div class="flex items-center gap-5">

                    <img
                        src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                        class="w-20 h-20 rounded-2xl object-cover">

                    <div>

                        <h3 class="text-xl font-bold mb-2">
                            Mobile Legends
                        </h3>

                        <p class="text-gray-400">
                            12.420 transaksi
                        </p>

                    </div>

                </div>

                <div class="text-right">

                    <h3 class="text-2xl font-black text-violet-400">
                        Rp 24JT
                    </h3>

                    <p class="text-gray-400">
                        Revenue
                    </p>

                </div>

            </div>

            @endfor

        </div>

    </div>

</section>

@endsection