@props([
    'title' => 'Game Title',
    'description' => 'Game description',
    'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e',
    'url' => '/games/mobile-legends',
    'badge' => 'Popular'
])

<div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[35px] overflow-hidden hover:-translate-y-2 hover:border-violet-500/50 transition duration-300">

    {{-- Image --}}
    <div class="relative">

        <img
            src="{{ $image }}"
            alt="{{ $title }}"
            class="w-full h-48 sm:h-56 object-cover">

        <div class="absolute inset-0 bg-linear-to-t from-slate-950/70 via-transparent to-transparent"></div>

        <div class="absolute top-4 left-4">

            <span class="px-4 py-2 rounded-full bg-violet-600 text-sm font-semibold">
                {{ $badge }}
            </span>

        </div>

    </div>

    {{-- Content --}}
    <div class="p-5 sm:p-6">

        <h3 class="text-xl sm:text-2xl font-black mb-3">
            {{ $title }}
        </h3>

        <p class="text-gray-400 text-sm sm:text-base leading-relaxed mb-6">
            {{ $description }}
        </p>

        <a href="{{ $url }}"
            class="block text-center py-3 rounded-2xl bg-violet-600 hover:bg-violet-700 transition font-semibold">

            Top Up Sekarang

        </a>

    </div>

</div>
