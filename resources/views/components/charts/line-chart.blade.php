@props([
    'title' => 'User Growth',
    'description' => 'Pertumbuhan user setiap bulan'
])

<div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

    {{-- Header --}}
    <div class="mb-10">

        <h2 class="text-3xl font-black mb-3">
            {{ $title }}
        </h2>

        <p class="text-gray-400">
            {{ $description }}
        </p>

    </div>

    {{-- Fake Line Chart --}}
    <div class="relative h-[320px] rounded-[30px] bg-slate-950 border border-white/10 overflow-hidden p-8">

        {{-- Grid --}}
        <div class="absolute inset-0 grid grid-rows-5">

            @for($i = 0; $i < 5; $i++)

                <div class="border-b border-white/5"></div>

            @endfor

        </div>

        {{-- Chart Line --}}
        <svg class="relative z-10 w-full h-full" viewBox="0 0 800 260" preserveAspectRatio="none">

            <polyline
                fill="none"
                stroke="url(#lineGradient)"
                stroke-width="8"
                stroke-linecap="round"
                stroke-linejoin="round"
                points="0,210 80,180 160,190 240,120 320,140 400,80 480,100 560,50 640,70 720,30 800,45" />

            <defs>
                <linearGradient id="lineGradient" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0%" stop-color="#7c3aed"/>
                    <stop offset="100%" stop-color="#06b6d4"/>
                </linearGradient>
            </defs>

        </svg>

    </div>

</div>