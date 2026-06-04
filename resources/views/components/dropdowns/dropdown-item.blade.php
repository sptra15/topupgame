@props([
    'href' => '#',
    'icon' => '•',
    'title' => 'Dropdown Item',
    'description' => null
])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'flex items-start gap-4 rounded-2xl px-4 py-3 transition hover:bg-white/5'
    ]) }}>

    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/5 text-lg">

        {{ $icon }}

    </span>

    <span class="min-w-0">

        <span class="block font-bold text-white">

            {{ $title }}

        </span>

        @if($description)

            <span class="mt-1 block wrap-break-word text-xs leading-relaxed text-gray-400">

                {{ $description }}

            </span>

        @endif

    </span>

</a>