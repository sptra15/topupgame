@props([
    'title' => 'Transaction Status',
    'description' => 'Persentase status transaksi'
])

<div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8 w-full max-w-full">

    <div class="mb-8 sm:mb-10">

        <h2 class="text-2xl sm:text-3xl font-black mb-3">
            {{ $title }}
        </h2>

        <p class="text-gray-400 text-sm sm:text-base">
            {{ $description }}
        </p>

    </div>

    <div class="flex flex-col items-center justify-center">

        <div class="relative w-52 h-52 sm:w-64 sm:h-64 rounded-full"
            style="background: conic-gradient(#22c55e 0% 70%, #eab308 70% 88%, #ef4444 88% 100%);">

            <div class="absolute inset-6 sm:inset-8 rounded-full bg-slate-900 flex flex-col items-center justify-center">

                <h3 class="text-4xl sm:text-5xl font-black">
                    70%
                </h3>

                <p class="text-gray-400 text-sm sm:text-base">
                    Success
                </p>

            </div>

        </div>

        <div class="grid grid-cols-3 gap-4 mt-8 sm:mt-10 w-full">

            <div class="text-center">

                <div class="w-4 h-4 rounded-full bg-green-500 mx-auto mb-2"></div>

                <p class="text-xs sm:text-sm text-gray-400">
                    Success
                </p>

            </div>

            <div class="text-center">

                <div class="w-4 h-4 rounded-full bg-yellow-500 mx-auto mb-2"></div>

                <p class="text-xs sm:text-sm text-gray-400">
                    Pending
                </p>

            </div>

            <div class="text-center">

                <div class="w-4 h-4 rounded-full bg-red-500 mx-auto mb-2"></div>

                <p class="text-xs sm:text-sm text-gray-400">
                    Failed
                </p>

            </div>

        </div>

    </div>

</div>