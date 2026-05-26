@props([
    'id' => 'modal'
])

<div
    id="{{ $id }}"
    class="fixed inset-0 z-50 hidden items-center justify-center p-5">

    {{-- Backdrop --}}
    <div
        class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

    {{-- Modal --}}
    <div
        class="relative w-full max-w-2xl rounded-[40px] bg-slate-900 border border-white/10 overflow-hidden animate-modal">

        {{ $slot }}

    </div>

</div>