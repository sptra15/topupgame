@props([
    'title' => 'Page Title',
    'description' => '',
    'icon' => '📄'
])

<div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">

    <div class="flex min-w-0 items-start gap-4">

        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl sm:h-16 sm:w-16 sm:text-3xl">

            {{ $icon }}

        </div>

        <div class="min-w-0">

            <h1 class="wrap-break-word text-3xl font-black sm:text-4xl">

                {{ $title }}

            </h1>

            @if($description)

                <p class="mt-3 max-w-4xl text-sm leading-relaxed text-gray-400 sm:text-base">

                    {{ $description }}

                </p>

            @endif

        </div>

    </div>

    @isset($action)

        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap xl:justify-end">

            {{ $action }}

        </div>

    @endisset

</div>