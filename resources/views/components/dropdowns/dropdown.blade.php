@props([
    'id' => 'dropdown'
])

<div class="relative">

    {{ $trigger }}

    <div
        id="{{ $id }}"
        class="hidden absolute right-0 top-full mt-4 w-72 rounded-[30px] bg-slate-900 border border-white/10 shadow-2xl overflow-hidden z-50 animate-dropdown">

        {{ $slot }}

    </div>

</div>