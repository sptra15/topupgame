@props([
    'href' => null,
    'type' => 'button'
])

@if($href)

    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-center font-bold text-white transition hover:bg-violet-700 focus:outline-none focus:ring-4 focus:ring-violet-500/20'
        ]) }}>

        {{ $slot }}

    </a>

@else

    <button
        type="{{ $type }}"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-center font-bold text-white transition hover:bg-violet-700 focus:outline-none focus:ring-4 focus:ring-violet-500/20'
        ]) }}>

        {{ $slot }}

    </button>

@endif