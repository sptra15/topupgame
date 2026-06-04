@props([
    'title' => 'Revenue Chart',
    'description' => 'Statistik revenue bulanan',
    'data' => [80, 120, 100, 160, 140, 190, 170, 220, 200, 260, 230, 300],
    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
])

<div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8 w-full max-w-full">

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-8 sm:mb-10">

        <div>

            <h2 class="text-2xl sm:text-3xl font-black mb-3">
                {{ $title }}
            </h2>

            <p class="text-gray-400 text-sm sm:text-base">
                {{ $description }}
            </p>

        </div>

        <div class="flex items-center gap-3 overflow-x-auto">

            <button class="px-4 py-2 rounded-xl bg-violet-600 text-sm whitespace-nowrap">
                Monthly
            </button>

            <button class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-sm whitespace-nowrap">
                Yearly
            </button>

        </div>

    </div>

    <div class="responsive-scroll">

        <div class="h-[300px] sm:h-[360px] flex items-end gap-3 sm:gap-4 min-w-[650px]">

            @foreach($data as $index => $value)

                <div class="flex-1 flex flex-col items-center gap-3">

                    <div class="w-full flex items-end h-[240px] sm:h-[300px]">

                        <div
                            class="w-full rounded-t-3xl bg-gradient-to-t from-violet-600 to-cyan-400 hover:scale-105 transition"
                            style="height: {{ $value }}px">

                        </div>

                    </div>

                    <span class="text-xs text-gray-500">
                        {{ $labels[$index] ?? '' }}
                    </span>

                </div>

            @endforeach

        </div>

    </div>

</div>