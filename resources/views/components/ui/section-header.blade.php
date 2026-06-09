@props([
    'title' => 'Section Title',
    'description' => '',
    'icon' => null,
])

<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

    <div class="flex min-w-0 items-start gap-3">

        @if ($icon)

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-xl">

                {{ $icon }}

            </div>

        @endif

        <div class="min-w-0">

            <h2 class="app-section-title wrap-break-word">

                {{ $title }}

            </h2>

            @if ($description)

                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-gray-500">

                    {{ $description }}

                </p>

            @endif

        </div>

    </div>

    @isset($action)

        <div class="flex flex-wrap gap-2">

            {{ $action }}

        </div>

    @endisset

</div>
