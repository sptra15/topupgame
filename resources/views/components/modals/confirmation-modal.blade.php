@props([
    'id' => 'confirmationModal',
    'title' => 'Confirm Action',
    'message' => 'Apakah kamu yakin ingin melanjutkan tindakan ini?',
    'confirmText' => 'Confirm',
    'confirmColor' => 'red'
])

@php
    $buttonClasses = [
        'red' => 'bg-red-600 text-white hover:bg-red-700',
        'yellow' => 'bg-yellow-500 text-black hover:bg-yellow-600',
        'green' => 'bg-green-600 text-white hover:bg-green-700',
        'violet' => 'bg-violet-600 text-white hover:bg-violet-700',
        'cyan' => 'bg-cyan-600 text-white hover:bg-cyan-700',
    ];

    $confirmButtonClass = $buttonClasses[$confirmColor]
        ?? $buttonClasses['red'];
@endphp

<div
    id="{{ $id }}"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto p-4 sm:p-5">

    {{-- Overlay --}}
    <div
        class="absolute inset-0 bg-black/70 backdrop-blur-sm"
        onclick="closeModal('{{ $id }}')">
    </div>

    {{-- Content --}}
    <div class="relative my-auto w-full max-w-md overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl animate-modal">

        <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-6 sm:py-6">

            <div class="min-w-0">

                <h2 class="wrap-break-word text-2xl font-black">

                    {{ $title }}

                </h2>

                <p class="mt-2 text-sm text-gray-400">

                    Confirmation required

                </p>

            </div>

            <button
                type="button"
                onclick="closeModal('{{ $id }}')"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                ✕

            </button>

        </div>

        <div class="px-5 py-6 sm:px-6">

            <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-yellow-500/20 text-3xl">

                ⚠️

            </div>

            <p class="leading-relaxed text-gray-300">

                {{ $message }}

            </p>

        </div>

        <div class="flex flex-col gap-3 border-t border-white/10 px-5 py-5 sm:flex-row sm:justify-end sm:px-6">

            <button
                type="button"
                onclick="closeModal('{{ $id }}')"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 font-bold transition hover:bg-white/10">

                Cancel

            </button>

            <button
                type="button"
                onclick="showToast('success','Aksi berhasil dijalankan.'); closeModal('{{ $id }}');"
                class="rounded-2xl px-5 py-3 font-bold transition {{ $confirmButtonClass }}">

                {{ $confirmText }}

            </button>

        </div>

    </div>

</div>