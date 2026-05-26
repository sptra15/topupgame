@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Backup Management
            </h1>

            <p class="text-gray-400 text-lg">
                Backup dan restore database platform.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Create Backup

        </button>

    </div>

    {{-- Backup Stats --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

        @include('components.cards.statistic-card',[
            'title' => 'Total Backup',
            'value' => '241',
            'growth' => '12',
            'icon' => '💾'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Storage Used',
            'value' => '120GB',
            'growth' => '7',
            'icon' => '🗂️'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Last Backup',
            'value' => '2 Hours',
            'growth' => '1',
            'icon' => '⏰'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Restore Point',
            'value' => '14',
            'growth' => '5',
            'icon' => '🔄'
        ])

    </div>

    {{-- Backup List --}}
    <div class="space-y-5">

        @for($i = 0; $i < 8; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[35px] p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                <div class="flex items-center gap-5">

                    <div class="w-16 h-16 rounded-2xl bg-violet-500/20 flex items-center justify-center text-3xl">

                        💾

                    </div>

                    <div>

                        <h3 class="text-2xl font-black mb-2">
                            backup-2026-05-26.sql
                        </h3>

                        <div class="flex flex-wrap gap-5 text-sm text-gray-400">

                            <span>
                                Size: 2.4GB
                            </span>

                            <span>
                                Full Backup
                            </span>

                            <span>
                                26 May 2026
                            </span>

                        </div>

                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex gap-3">

                    <button
                        class="px-5 py-3 rounded-2xl bg-cyan-500 hover:bg-cyan-600">

                        Download

                    </button>

                    <button
                        class="px-5 py-3 rounded-2xl bg-yellow-500 hover:bg-yellow-600">

                        Restore

                    </button>

                    <button
                        class="px-5 py-3 rounded-2xl bg-red-500 hover:bg-red-600">

                        Delete

                    </button>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection