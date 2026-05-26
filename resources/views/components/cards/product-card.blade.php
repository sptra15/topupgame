<div class="bg-slate-900 border border-white/10 rounded-2xl p-5 hover:border-violet-500 transition">

    <div class="flex items-center justify-between mb-4">

        <h3 class="font-bold text-lg">
            {{ $title }}
        </h3>

        <span class="px-3 py-1 rounded-full bg-violet-600 text-xs">
            {{ $type }}
        </span>

    </div>

    <p class="text-gray-400 text-sm mb-5">
        {{ $description }}
    </p>

    <div class="flex items-center justify-between">

        <div>

            <p class="text-gray-400 text-sm">
                Harga
            </p>

            <h4 class="text-2xl font-black text-violet-400">
                Rp {{ number_format($price) }}
            </h4>

        </div>

        <button
            class="px-5 py-3 rounded-2xl bg-violet-600 hover:bg-violet-700">

            Pilih

        </button>

    </div>

</div>