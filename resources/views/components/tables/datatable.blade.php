<div class="bg-slate-900 border border-white/10 rounded-[40px] overflow-hidden">

    {{-- Header --}}
    @if(isset($title))

    <div class="flex items-center justify-between px-8 py-6 border-b border-white/10">

        <div>

            <h2 class="text-2xl font-black">
                {{ $title }}
            </h2>

            @if(isset($description))
            <p class="text-gray-400 text-sm mt-2">
                {{ $description }}
            </p>
            @endif

        </div>

        @if(isset($action))
            {{ $action }}
        @endif

    </div>

    @endif

    {{-- Table --}}
    <div class="overflow-x-auto">

        <table class="w-full">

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