@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Global Analytics
        </h1>

        <p class="text-gray-400 text-lg">
            Statistik global seluruh platform SaaS topup game.
        </p>

    </div>

    {{-- Statistics --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        @include('components.cards.statistic-card',[
            'title' => 'Global Revenue',
            'value' => 'Rp 12M',
            'growth' => '34',
            'icon' => '💰'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Total Users',
            'value' => '240K',
            'growth' => '18',
            'icon' => '👥'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Transactions',
            'value' => '1.4JT',
            'growth' => '29',
            'icon' => '💳'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Conversion Rate',
            'value' => '87%',
            'growth' => '12',
            'icon' => '📈'
        ])

    </div>

    {{-- Charts --}}
    <div class="grid xl:grid-cols-3 gap-8 mb-10">

        {{-- Revenue Chart --}}
        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-[40px] p-10">

            <div class="flex items-center justify-between mb-10">

                <div>

                    <h2 class="text-3xl font-black mb-3">
                        Revenue Growth
                    </h2>

                    <p class="text-gray-400">
                        Statistik pertumbuhan revenue platform.
                    </p>

                </div>

            </div>

            {{-- Chart --}}
            <div class="h-[400px] flex items-end gap-5">

                @php
                    $charts = [50,100,90,140,120,180,160,220,200,260,240,300];
                @endphp

                @foreach($charts as $chart)

                <div
                    class="flex-1 rounded-t-3xl bg-gradient-to-t from-violet-600 to-cyan-500"
                    style="height: {{ $chart }}px">

                </div>

                @endforeach

            </div>

        </div>

        {{-- Top Countries --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <h2 class="text-3xl font-black mb-8">
                Top Countries
            </h2>

            <div class="space-y-6">

                @php
                    $countries = [
                        ['name'=>'Indonesia','percent'=>'95%'],
                        ['name'=>'Malaysia','percent'=>'74%'],
                        ['name'=>'Singapore','percent'=>'62%'],
                        ['name'=>'Thailand','percent'=>'48%'],
                        ['name'=>'Philippines','percent'=>'41%'],
                    ];
                @endphp

                @foreach($countries as $country)

                <div>

                    <div class="flex items-center justify-between mb-3">

                        <span class="font-semibold">
                            {{ $country['name'] }}
                        </span>

                        <span class="text-sm text-gray-400">
                            {{ $country['percent'] }}
                        </span>

                    </div>

                    <div class="h-3 rounded-full bg-white/5 overflow-hidden">

                        <div
                            class="h-full rounded-full bg-gradient-to-r from-violet-600 to-cyan-500"
                            style="width: {{ $country['percent'] }}">

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

    {{-- Top Products --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        <div class="flex items-center justify-between mb-10">

            <div>

                <h2 class="text-3xl font-black mb-3">
                    Top Selling Products
                </h2>

                <p class="text-gray-400">
                    Produk topup paling laris secara global.
                </p>

            </div>

        </div>

        <div class="space-y-5">

            @for($i = 0; $i < 6; $i++)

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 p-5 rounded-3xl bg-white/5">

                <div class="flex items-center gap-5">

                    <img
                        src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                        class="w-24 h-24 rounded-3xl object-cover">

                    <div>

                        <h3 class="text-2xl font-black mb-2">
                            Mobile Legends Diamond
                        </h3>

                        <p class="text-gray-400">
                            24.520 transaksi berhasil
                        </p>

                    </div>

                </div>

                <div class="text-right">

                    <h3 class="text-3xl font-black text-violet-400 mb-2">
                        Rp 240JT
                    </h3>

                    <p class="text-gray-400">
                        Total Revenue
                    </p>

                </div>

            </div>

            @endfor

        </div>

    </div>

</section>

@endsection