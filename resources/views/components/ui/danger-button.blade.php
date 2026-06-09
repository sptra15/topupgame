@props([
    'type' => 'button',
    'href' => null,
    'onclick' => null,
])

@if ($href)

    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' => 'app-btn app-btn-danger',
        ]) }}>

        {{ $slot }}

    </a>

@else

    <button
        type="{{ $type }}"
        @if ($onclick)
            onclick="{{ $onclick }}"
        @endif
        {{ $attributes->merge([
            'class' => 'app-btn app-btn-danger',
        ]) }}>

        {{ $slot }}

    </button>

@endif
