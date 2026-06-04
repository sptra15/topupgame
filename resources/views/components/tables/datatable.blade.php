<div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] overflow-hidden w-full max-w-full">

    {{-- Header --}}
    @if(isset($title))

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 px-5 sm:px-6 lg:px-8 py-6 border-b border-white/10">

            <div class="min-w-0">

                <h2 class="text-xl sm:text-2xl font-black break-words">
                    {{ $title }}
                </h2>

                @if(isset($description))

                    <p class="text-gray-400 text-sm mt-2">
                        {{ $description }}
                    </p>

                @endif

            </div>

            @if(isset($action))

                <div class="flex flex-wrap gap-3">

                    {{ $action }}

                </div>

            @endif

        </div>

    @endif

    {{-- Table --}}
    <div class="w-full max-w-full overflow-x-auto">

        <table class="w-full min-w-[900px]">

            {{ $slot }}

        </table>

    </div>

    {{-- Pagination --}}
    @include('components.paginations.pagination',[
        'from' => 1,
        'to' => 10,
        'total' => 120
    ])

</div>