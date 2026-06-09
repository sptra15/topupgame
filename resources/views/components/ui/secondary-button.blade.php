@props([
    'href' => null,
    'type' => 'button',
])

@if ($href)

    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => 'app-btn app-btn-secondary',
        ]) }}>

        {{ $slot }}

    </a>

@else

    <button
        type="{{ $type }}"
        {{ $attributes->merge([
            'class' => 'app-btn app-btn-secondary',
        ]) }}>

        {{ $slot }}

    </button>

@endif
