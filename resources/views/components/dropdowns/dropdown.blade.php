@props([
    'id' => 'dropdown'
])

<div class="relative">

    {{ $trigger }}

    <div
        id="{{ $id }}"
        class="absolute right-0 top-full z-50 mt-3 hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl animate-dropdown sm:w-80">

        {{ $slot }}

    </div>

</div>