@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Super Admin Dashboard
        </h1>

        <p class="text-gray-400 text-lg">
            Monitoring global platform topup game SaaS.
        </p>

    </div>

    {{-- Global Statistics --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        @include('components.cards.statistic-card',[
            'title' => 'Total Revenue',
            'value' => 'Rp 1.2M',
            'growth' => '24',
            'icon' => '💰'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Total Clients',
            'value' => '214',
            'growth' => '17',
            'icon' => '🏢'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Total Transactions',
            'value' => '1.2JT',
            'growth' => '31',
            'icon' => '💳'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Server Uptime',
            'value' => '99.9%',
            'growth' => '5',
            'icon' => '🟢'
        ])

    </div>

    {{-- Monitoring --}}
    <div class="grid xl:grid-cols-3 gap-8 mb-10">

        {{-- Server Status --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <h2 class="text-3xl font-black mb-8">
                Server Status
            </h2>

            <div class="space-y-5">

                <div class="flex items-center justify-between">

                    <span class="text-gray-400">
                        API Server
                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

                <div class="flex items-center justify-between">

                    <span class="text-gray-400">
                        Database
                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

                <div class="flex items-center justify-between">

                    <span class="text-gray-400">
                        Queue Worker
                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

                <div class="flex items-center justify-between">

                    <span class="text-gray-400">
                        Midtrans API
                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

                <div class="flex items-center justify-between">

                    <span class="text-gray-400">
                        Digiflazz API
                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

            </div>

        </div>

        {{-- Realtime Activity --}}
        <div class="xl:col-span-2 bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <div class="flex items-center justify-between mb-8">

                <div>

                    <h2 class="text-3xl font-black mb-2">
                        Realtime Activity
                    </h2>

                    <p class="text-gray-400">
                        Aktivitas platform secara realtime.
                    </p>

                </div>

            </div>

            <div class="space-y-5">

                @for($i = 0; $i < 6; $i++)

                <div class="flex items-center justify-between p-5 rounded-3xl bg-white/5">

                    <div class="flex items-center gap-5">

                        <div class="w-14 h-14 rounded-2xl bg-violet-500/20 flex items-center justify-center text-2xl">

                            ⚡

                        </div>

                        <div>

                            <h3 class="font-bold mb-1">
                                New Transaction Created
                            </h3>

                            <p class="text-gray-400 text-sm">
                                INV-2026-00{{ $i + 1 }}
                            </p>

                        </div>

                    </div>

                    <span class="text-sm text-gray-500">
                        2 sec ago
                    </span>

                </div>

                @endfor

            </div>

        </div>

    </div>

    {{-- Analytics Chart --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        <div class="flex items-center justify-between mb-10">

            <div>

                <h2 class="text-3xl font-black mb-3">
                    SaaS Revenue Analytics
                </h2>

                <p class="text-gray-400">
                    Statistik revenue seluruh client SaaS.
                </p>

            </div>

        </div>

        <div class="h-[400px] flex items-end gap-5">

            @php
                $charts = [60,120,100,160,140,180,150,220,190,240,210,260];
            @endphp

            @foreach($charts as $chart)

            <div
                class="flex-1 rounded-t-3xl bg-gradient-to-t from-violet-600 to-cyan-500"
                style="height: {{ $chart }}px">

            </div>

            @endforeach

        </div>

    </div>

</section>

@endsection