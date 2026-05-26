<div
    class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 px-6 py-5 border-t border-white/10">

    {{-- Info --}}
    <div>

        <p class="text-sm text-gray-400">

            Showing
            <span class="text-white font-bold">
                {{ $from ?? 1 }}
            </span>

            to

            <span class="text-white font-bold">
                {{ $to ?? 10 }}
            </span>

            of

            <span class="text-white font-bold">
                {{ $total ?? 100 }}
            </span>

            results

        </p>

    </div>

    {{-- Buttons --}}
    <div class="flex items-center gap-2 flex-wrap">

        {{-- Prev --}}
        <x-paginations.pagination-prev/>

        {{-- Pages --}}
        <x-paginations.pagination-button :active="true">
            1
        </x-paginations.pagination-button>

        <x-paginations.pagination-button>
            2
        </x-paginations.pagination-button>

        <x-paginations.pagination-button>
            3
        </x-paginations.pagination-button>

        <x-paginations.pagination-button>
            4
        </x-paginations.pagination-button>

        {{-- Next --}}
        <x-paginations.pagination-next/>

    </div>

</div>