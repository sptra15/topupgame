@props([
    'user',
    'size' => 'md',
])

@php
    $sizeClasses = [
        'sm' =>
            'h-10 w-10 rounded-xl text-xs',

        'md' =>
            'h-12 w-12 rounded-2xl text-sm',

        'lg' =>
            'h-20 w-20 rounded-[26px] text-2xl',

        'xl' =>
            'h-28 w-28 rounded-[30px] text-3xl',
    ];

    $selectedSize =
        $sizeClasses[$size]
        ?? $sizeClasses['md'];

    $avatarUrl =
        $user->avatarUrl();
@endphp

<div
    {{ $attributes->merge([
        'class' =>
            "flex shrink-0 items-center justify-center overflow-hidden border border-violet-500/20 bg-violet-600 font-black text-white shadow-lg shadow-violet-950/20 {$selectedSize}",
    ]) }}>

    @if ($avatarUrl)

        <img
            src="{{ $avatarUrl }}"
            alt="Avatar {{ $user->name }}"
            class="h-full w-full object-cover">

    @else

        {{ $user->initials() }}

    @endif

</div>