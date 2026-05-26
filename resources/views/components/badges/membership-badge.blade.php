@php

$colors = [
    'bronze' => 'bg-amber-700/20 text-amber-500',
    'silver' => 'bg-gray-400/20 text-gray-300',
    'gold' => 'bg-yellow-500/20 text-yellow-400',
    'platinum' => 'bg-cyan-500/20 text-cyan-400',
];

@endphp

<span class="px-4 py-2 rounded-full text-xs font-bold uppercase {{ $colors[$level] ?? 'bg-gray-500/20 text-gray-300' }}">

    {{ $level }}

</span>