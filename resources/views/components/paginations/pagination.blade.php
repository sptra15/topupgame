@props([
    'paginator' => null,
])

@if (
    $paginator
    && $paginator->hasPages()
)

    @php
        $currentPage =
            $paginator->currentPage();

        $lastPage =
            method_exists(
                $paginator,
                'lastPage'
            )
                ? $paginator->lastPage()
                : $currentPage;

        $startPage =
            max(
                1,
                $currentPage - 2
            );

        $endPage =
            min(
                $lastPage,
                $currentPage + 2
            );

        $from =
            method_exists(
                $paginator,
                'firstItem'
            )
                ? $paginator->firstItem()
                : null;

        $to =
            method_exists(
                $paginator,
                'lastItem'
            )
                ? $paginator->lastItem()
                : null;

        $total =
            method_exists(
                $paginator,
                'total'
            )
                ? $paginator->total()
                : null;
    @endphp

    <footer class="flex flex-col gap-4 border-t border-white/10 px-5 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between">

        <p class="text-xs leading-relaxed text-gray-500 sm:text-sm">

            @if (
                $from !== null
                && $to !== null
                && $total !== null
            )

                Menampilkan

                <span class="font-black text-white">

                    {{ $from }}

                </span>

                sampai

                <span class="font-black text-white">

                    {{ $to }}

                </span>

                dari

                <span class="font-black text-white">

                    {{ $total }}

                </span>

                data

            @else

                Halaman

                <span class="font-black text-white">

                    {{ $currentPage }}

                </span>

            @endif

        </p>

        <div class="responsive-scroll">

            <div class="flex min-w-max items-center gap-2">

                <x-paginations.pagination-prev
                    :href="$paginator->previousPageUrl()"
                    :disabled="$paginator->onFirstPage()"
                />

                @if ($startPage > 1)

                    <x-paginations.pagination-button
                        :href="$paginator->url(1)">

                        1

                    </x-paginations.pagination-button>

                    @if ($startPage > 2)

                        <span class="px-1 text-xs text-gray-600">

                            ...

                        </span>

                    @endif

                @endif

                @for (
                    $page = $startPage;
                    $page <= $endPage;
                    $page++
                )

                    <x-paginations.pagination-button
                        :href="$paginator->url($page)"
                        :active="$page === $currentPage">

                        {{ $page }}

                    </x-paginations.pagination-button>

                @endfor

                @if ($endPage < $lastPage)

                    @if ($endPage < $lastPage - 1)

                        <span class="px-1 text-xs text-gray-600">

                            ...

                        </span>

                    @endif

                    <x-paginations.pagination-button
                        :href="$paginator->url($lastPage)">

                        {{ $lastPage }}

                    </x-paginations.pagination-button>

                @endif

                <x-paginations.pagination-next
                    :href="$paginator->nextPageUrl()"
                    :disabled="! $paginator->hasMorePages()"
                />

            </div>

        </div>

    </footer>

@endif
