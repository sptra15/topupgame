@props([
    'active' => false
])

<button class="min-w-[44px] sm:min-w-[48px] h-11 sm:h-12 px-4 rounded-2xl transition
    {{ $active
        ? 'bg-violet-600 text-white'
        : 'bg-white/5 hover:bg-white/10 text-gray-300'
    }}">

    {{ $slot }}

</button>