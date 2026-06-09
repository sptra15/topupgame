@props([
    'href' => null,
    'type' => 'button',
])

@if ($href)

    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => 'app-btn app-btn-primary',
        ]) }}>

        {{ $slot }}

    </a>

@else

    <button
        type="{{ $type }}"
        {{ $attributes->merge([
            'class' => 'app-btn app-btn-primary',
        ]) }}>

        {{ $slot }}

    </button>

@endif
