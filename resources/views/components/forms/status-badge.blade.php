@php

$colors = [
    'success' => 'bg-green-500/20 text-green-400',
    'pending' => 'bg-yellow-500/20 text-yellow-400',
    'failed' => 'bg-red-500/20 text-red-400',
];

@endphp

<span class="px-4 py-2 rounded-full text-xs font-semibold {{ $colors[$status] ?? 'bg-gray-500/20 text-gray-300' }}">

    {{ ucfirst($status) }}

</span>