<div class="bg-slate-900 border border-white/10 rounded-3xl p-6">

    <div class="flex items-start justify-between mb-6">

        <div>

            <p class="text-gray-400 text-sm mb-2">
                {{ $title }}
            </p>

            <h3 class="text-4xl font-black">
                {{ $value }}
            </h3>

        </div>

        <div class="w-14 h-14 rounded-2xl bg-violet-600/20 flex items-center justify-center text-2xl">

            {{ $icon }}

        </div>

    </div>

    <div class="flex items-center gap-2">

        <span class="text-green-400 text-sm">
            ↑ {{ $growth }}%
        </span>

        <span class="text-gray-400 text-sm">
            dari bulan lalu
        </span>

    </div>

</div>