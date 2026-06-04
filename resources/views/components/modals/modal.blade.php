@props([
    'id' => 'modal',
    'maxWidth' => 'max-w-3xl'
])

<div
    id="{{ $id }}"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto p-4 sm:p-5">

    {{-- Overlay --}}
    <div
        class="absolute inset-0 bg-black/70 backdrop-blur-sm"
        onclick="closeModal('{{ $id }}')">
    </div>

    {{-- Modal Content --}}
    <div class="relative my-auto max-h-[92vh] w-full {{ $maxWidth }} overflow-y-auto rounded-3xl border border-white/10 bg-slate-900 shadow-2xl animate-modal">

        {{ $slot }}

    </div>

</div>