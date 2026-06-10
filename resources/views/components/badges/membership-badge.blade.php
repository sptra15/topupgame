@props([
    'level' => 'regular',
    'label' => null,
])

@php
    $normalizedLevel =
        strtolower(
            trim(
                (string) $level
            )
        );

    $config = [
        'regular' => [
            'icon' =>
                '👤',

            'label' =>
                'Regular User',

            'class' =>
                'border-white/10 bg-white/5 text-gray-300',
        ],

        'member' => [
            'icon' =>
                '💎',

            'label' =>
                'Member',

            'class' =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        ],

        'bronze' => [
            'icon' =>
                '🥉',

            'label' =>
                'Bronze',

            'class' =>
                'border-amber-700/30 bg-amber-700/10 text-amber-300',
        ],

        'gold' => [
            'icon' =>
                '🥇',

            'label' =>
                'Gold',

            'class' =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        ],

        'platinum' => [
            'icon' =>
                '💠',

            'label' =>
                'Platinum',

            'class' =>
                'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
        ],
    ];

    $selected =
        $config[$normalizedLevel]
        ?? $config['regular'];
@endphp

<span
    {{ $attributes->merge([
        'class' =>
            'inline-flex items-center gap-2 whitespace-nowrap rounded-full border px-3 py-1.5 text-[11px] font-black '
            .$selected['class'],
    ]) }}>

    <span>

        {{ $selected['icon'] }}

    </span>

    <span>

        {{ $label ?? $selected['label'] }}

    </span>

</span>
