<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 px-4 sm:px-6 py-5 border-t border-white/10">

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

    <div class="responsive-scroll">

        <div class="flex items-center gap-2 min-w-max">

            <x-paginations.pagination-prev/>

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

            <x-paginations.pagination-next/>

        </div>

    </div>

</div>