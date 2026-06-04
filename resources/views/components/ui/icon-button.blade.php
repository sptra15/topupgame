@props([
    'type' => 'button',
    'href' => null,
    'onclick' => null,
    'label' => 'Action'
])

@if($href)

    <a
        href="{{ $href }}"
        aria-label="{{ $label }}"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10 transition'
        ]) }}>

        {{ $slot }}

    </a>

@else

    <button
        type="{{ $type }}"
        aria-label="{{ $label }}"
        @if($onclick)
            onclick="{{ $onclick }}"
        @endif
        {{ $attributes->merge([
            'class' => 'inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10 transition'
        ]) }}>

        {{ $slot }}

    </button>

@endif