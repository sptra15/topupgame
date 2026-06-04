@props([
    'keyword' => ''
])

<div class="bg-slate-900 border border-white/10 rounded-[40px] p-12 text-center">

    <div class="w-24 h-24 rounded-full bg-cyan-500/20 flex items-center justify-center text-5xl mx-auto mb-8">

        🔍

    </div>

    <h2 class="text-3xl font-black mb-4">
        Data Tidak Ditemukan
    </h2>

    <p class="text-gray-400 max-w-xl mx-auto mb-8">

        Tidak ada hasil yang cocok dengan pencarian
        <span class="text-white font-semibold">
            "{{ $keyword }}"
        </span>.

    </p>

    <button
        class="px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 transition">

        Reset Filter

    </button>

</div>