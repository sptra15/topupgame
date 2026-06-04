@props([
    'count' => 8
])

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

    @for($i = 0; $i < $count; $i++)

        <div class="bg-slate-900 border border-white/10 rounded-[30px] overflow-hidden">

            <div class="w-full h-52 bg-white/10 animate-pulse"></div>

            <div class="p-5 space-y-4">

                <div class="h-5 w-2/3 rounded-full bg-white/10 animate-pulse"></div>

                <div class="h-4 w-full rounded-full bg-white/10 animate-pulse"></div>

                <div class="h-4 w-3/4 rounded-full bg-white/10 animate-pulse"></div>

                <div class="h-12 w-full rounded-2xl bg-white/10 animate-pulse"></div>

            </div>

        </div>

    @endfor

</div>