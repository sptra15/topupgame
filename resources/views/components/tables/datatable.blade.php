@props([
    'title' => null,
    'description' => null,
    'minWidth' => 'min-w-[900px]',
    'paginator' => null,
])

<section
    {{ $attributes->merge([
        'class' => 'table-shell w-full max-w-full',
    ]) }}>

    {{-- =====================================================
        HEADER
    ====================================================== --}}
    @if (
        $title
        || $description
        || isset(
            $action
        )
    )

        <header class="flex flex-col gap-4 border-b border-white/10 px-5 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-7">

            <div class="min-w-0">

                @if ($title)

                    <h2 class="app-section-title wrap-break-word">

                        {{ $title }}

                    </h2>

                @endif

                @if ($description)

                    <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-500">

                        {{ $description }}

                    </p>

                @endif

            </div>

            @isset($action)

                <div class="flex flex-wrap gap-2">

                    {{ $action }}

                </div>

            @endisset

        </header>

    @endif

    {{-- =====================================================
        TABLE
    ====================================================== --}}
    <div class="responsive-scroll w-full max-w-full">

        <table class="w-full {{ $minWidth }} text-left">

            {{ $slot }}

        </table>

    </div>

    {{-- =====================================================
        PAGINATION
    ====================================================== --}}
    @if ($paginator)

        <x-paginations.pagination
            :paginator="$paginator"
        />

    @endif

</section>
