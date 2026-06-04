@props([
    'level' => 'bronze'
])

@php
    $level = strtolower($level);

    $colors = [
        'bronze' => 'bg-amber-700/20 text-amber-400 border-amber-700/30',
        'gold' => 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
        'platinum' => 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30',
    ];

    $icons = [
        'bronze' => '🥉',
        'gold' => '🥇',
        'platinum' => '💎',
    ];

    $class = $colors[$level] ?? $colors['bronze'];
    $icon = $icons[$level] ?? $icons['bronze'];
@endphp

<span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold border whitespace-nowrap {{ $class }}">

    <span>
        {{ $icon }}
    </span>

    <span>
        {{ ucfirst($level) }}
    </span>

</span>