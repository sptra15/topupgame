@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                License Management
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola lisensi SaaS dan white-label client.
            </p>

        </div>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

            + Create License

        </button>

    </div>

    {{-- License Cards --}}
    <div class="grid xl:grid-cols-3 gap-8">

        @for($i = 0; $i < 6; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8 relative overflow-hidden">

            <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-violet-500/10"></div>

            <div class="relative z-10">

                {{-- Status --}}
                <div class="flex items-center justify-between mb-8">

                    <span class="px-4 py-2 rounded-full bg-violet-500/20 text-violet-400 text-sm">

                        PREMIUM LICENSE

                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

                {{-- Domain --}}
                <h2 class="text-3xl font-black mb-3">
                    client{{ $i + 1 }}.com
                </h2>

                <p class="text-gray-400 mb-8">
                    White-label SaaS Client
                </p>

                {{-- Info --}}
                <div class="space-y-5 mb-10">

                    <div class="flex items-center justify-between">

                        <span class="text-gray-400">
                            Expired Date
                        </span>

                        <span class="font-semibold">
                            30 Dec 2026
                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <span class="text-gray-400">
                            Max Admin
                        </span>

                        <span class="font-semibold">
                            Unlimited
                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <span class="text-gray-400">
                            Theme Access
                        </span>

                        <span class="font-semibold">
                            Premium
                        </span>

                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex gap-3">

                    <button
                        class="flex-1 py-3 rounded-2xl bg-cyan-500 hover:bg-cyan-600">

                        Edit

                    </button>

                    <button
                        class="flex-1 py-3 rounded-2xl bg-yellow-500 hover:bg-yellow-600">

                        Renew

                    </button>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection