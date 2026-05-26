@extends('layouts.superadmin')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Theme Builder
        </h1>

        <p class="text-gray-400 text-lg">
            Kelola template dan white-label theme client.
        </p>

    </div>

    {{-- Themes Grid --}}
    <div class="grid lg:grid-cols-2 xl:grid-cols-3 gap-8">

        @for($i = 0; $i < 6; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden group">

            {{-- Preview --}}
            <div class="relative overflow-hidden">

                <img
                    src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6"
                    class="w-full h-72 object-cover group-hover:scale-110 transition duration-500">

                <div class="absolute top-5 right-5">

                    <span class="px-4 py-2 rounded-full bg-black/60 backdrop-blur text-sm">

                        DARK MODE

                    </span>

                </div>

            </div>

            {{-- Content --}}
            <div class="p-8">

                <div class="flex items-center justify-between mb-5">

                    <h2 class="text-3xl font-black">
                        Cyber Neon
                    </h2>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

                <p class="text-gray-400 mb-8 leading-relaxed">

                    Premium futuristic gaming UI theme untuk website top up modern.

                </p>

                {{-- Features --}}
                <div class="flex flex-wrap gap-3 mb-8">

                    <span class="px-4 py-2 rounded-full bg-white/5 text-sm">
                        Tailwind
                    </span>

                    <span class="px-4 py-2 rounded-full bg-white/5 text-sm">
                        Responsive
                    </span>

                    <span class="px-4 py-2 rounded-full bg-white/5 text-sm">
                        Dark UI
                    </span>

                </div>

                {{-- Actions --}}
                <div class="flex gap-3">

                    <button
                        class="flex-1 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

                        Customize

                    </button>

                    <button
                        class="flex-1 py-4 rounded-2xl bg-white/10 hover:bg-white/20">

                        Preview

                    </button>

                </div>

            </div>

        </div>

        @endfor

    </div>

</section>

@endsection