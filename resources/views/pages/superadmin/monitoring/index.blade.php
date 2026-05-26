@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Realtime Monitoring
        </h1>

        <p class="text-gray-400 text-lg">
            Monitoring server, queue, API, dan performa platform.
        </p>

    </div>

    {{-- Server Stats --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        @include('components.cards.statistic-card',[
            'title' => 'CPU Usage',
            'value' => '32%',
            'growth' => '5',
            'icon' => '🖥️'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'RAM Usage',
            'value' => '68%',
            'growth' => '9',
            'icon' => '⚡'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Queue Jobs',
            'value' => '241',
            'growth' => '13',
            'icon' => '📦'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'API Request',
            'value' => '24K',
            'growth' => '17',
            'icon' => '🌐'
        ])

    </div>

    {{-- Monitoring Panels --}}
    <div class="grid xl:grid-cols-3 gap-8">

        {{-- API Logs --}}
        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <h2 class="text-3xl font-black mb-8">
                API Logs
            </h2>

            <div class="space-y-5">

                @for($i = 0; $i < 8; $i++)

                <div class="flex items-center justify-between p-5 rounded-3xl bg-white/5">

                    <div class="flex items-center gap-5">

                        <div class="w-14 h-14 rounded-2xl bg-cyan-500/20 flex items-center justify-center text-2xl">

                            🌐

                        </div>

                        <div>

                            <h3 class="font-bold mb-1">
                                POST /api/transaction/create
                            </h3>

                            <p class="text-gray-400 text-sm">
                                200 OK — 124ms
                            </p>

                        </div>

                    </div>

                    <span class="text-sm text-gray-500">
                        now
                    </span>

                </div>

                @endfor

            </div>

        </div>

        {{-- Server Health --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <h2 class="text-3xl font-black mb-8">
                Server Health
            </h2>

            <div class="space-y-6">

                @php
                    $healths = [
                        ['label'=>'Database','value'=>'99%'],
                        ['label'=>'Redis','value'=>'97%'],
                        ['label'=>'Queue','value'=>'95%'],
                        ['label'=>'Storage','value'=>'88%'],
                        ['label'=>'Network','value'=>'92%'],
                    ];
                @endphp

                @foreach($healths as $health)

                <div>

                    <div class="flex justify-between mb-3">

                        <span>
                            {{ $health['label'] }}
                        </span>

                        <span class="font-semibold">
                            {{ $health['value'] }}
                        </span>

                    </div>

                    <div class="h-3 bg-white/5 rounded-full overflow-hidden">

                        <div
                            class="h-full rounded-full bg-gradient-to-r from-violet-600 to-cyan-500"
                            style="width: {{ $health['value'] }}">

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</section>

@endsection