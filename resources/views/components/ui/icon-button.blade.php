@props([
    'type' => 'button',
    'href' => null,
    'onclick' => null,
    'label' => 'Action',
])

@if ($href)

    <a
        href="{{ $href }}"
        aria-label="{{ $label }}"
        {{ $attributes->merge([
            'class' => 'app-icon-btn',
        ]) }}>

        {{ $slot }}

    </a>

@else

    <button
        type="{{ $type }}"
        aria-label="{{ $label }}"
        @if ($onclick)
            onclick="{{ $onclick }}"
        @endif
        {{ $attributes->merge([
            'class' => 'app-icon-btn',
        ]) }}>

        {{ $slot }}

    </button>

@endif
