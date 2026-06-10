@props([
    'href' => null,
    'active' => false,
    'disabled' => false,
])

@php
    $baseClass =
        'inline-flex h-10 min-w-10 items-center justify-center rounded-xl border px-3 text-xs font-black transition';

    $stateClass =
        match (true) {
            $disabled =>
                'cursor-not-allowed border-white/5 bg-white/3 text-gray-700',

            $active =>
                'border-violet-500/30 bg-violet-600 text-white shadow-lg shadow-violet-950/20',

            default =>
                'border-white/10 bg-white/5 text-gray-300 hover:border-violet-500/30 hover:bg-white/10 hover:text-white',
        };
@endphp

@if (
    $href
    && ! $disabled
)

    <a
        href="{{ $href }}"
        {{ $attributes->merge([
            'class' =>
                "{$baseClass} {$stateClass}",
        ]) }}>

        {{ $slot }}

    </a>

@else

    <span
        {{ $attributes->merge([
            'class' =>
                "{$baseClass} {$stateClass}",
        ]) }}>

        {{ $slot }}

    </span>

@endif
