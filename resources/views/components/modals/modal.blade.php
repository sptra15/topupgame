@props([
    'id' => 'appModal',
    'maxWidth' => 'max-w-3xl',
    'closeOnOverlay' => true,
])

<div
    id="{{ $id }}"
    role="dialog"
    aria-modal="true"
    data-app-modal="true"
    class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto p-4 sm:p-5">

    {{-- =====================================================
        OVERLAY
    ====================================================== --}}
    <div
        class="absolute inset-0 bg-black/75 backdrop-blur-sm"
        @if ($closeOnOverlay)
            onclick="closeModal('{{ $id }}')"
        @endif>
    </div>

    {{-- =====================================================
        MODAL CONTENT
    ====================================================== --}}
    <section class="relative my-auto max-h-[92vh] w-full {{ $maxWidth }} overflow-y-auto rounded-3xl border border-white/10 bg-slate-900 shadow-2xl animate-modal">

        {{ $slot }}

    </section>

</div>
