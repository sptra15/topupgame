<div class="bg-slate-900 border border-white/10 rounded-3xl overflow-hidden hover:-translate-y-2 transition duration-300">

    {{-- Image --}}
    <div class="relative">

        <img
            src="{{ $image }}"
            class="w-full h-56 object-cover">

        <div class="absolute top-4 left-4">

            <span class="px-3 py-1 rounded-full bg-violet-600 text-sm">
                Popular
            </span>

        </div>

    </div>

    {{-- Content --}}
    <div class="p-5">

        <h3 class="text-xl font-bold mb-2">
            {{ $title }}
        </h3>

        <p class="text-gray-400 text-sm mb-5">
            {{ $description }}
        </p>

        <a href="{{ $url }}"
            class="block text-center py-3 rounded-2xl bg-violet-600 hover:bg-violet-700 transition">

            Top Up Sekarang

        </a>

    </div>

</div>