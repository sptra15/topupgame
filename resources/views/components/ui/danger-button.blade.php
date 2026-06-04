@props([
    'type' => 'button',
    'href' => null,
    'onclick' => null
])

@if($href)

    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-red-600 hover:bg-red-700 transition font-semibold'
        ]) }}>

        {{ $slot }}

    </a>

@else

    <button
        type="{{ $type }}"
        @if($onclick)
            onclick="{{ $onclick }}"
        @endif
        {{ $attributes->merge([
            'class' => 'inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-red-600 hover:bg-red-700 transition font-semibold'
        ]) }}>

        {{ $slot }}

    </button>

@endif