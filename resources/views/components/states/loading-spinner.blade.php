@props([
    'text' => 'Loading data...'
])

<div class="flex flex-col items-center justify-center py-16">

    <div class="w-16 h-16 border-4 border-violet-500 border-t-transparent rounded-full animate-spin mb-6"></div>

    <p class="text-gray-400">
        {{ $text }}
    </p>

</div>