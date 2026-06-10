@props([
    'id' => 'confirmationModal',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
    'confirmColor' => 'red',
    'icon' => '⚠️',
    'formId' => null,
])

@php
    $buttonClasses = [
        'red' =>
            'app-btn app-btn-danger',

        'yellow' =>
            'app-btn border border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20',

        'green' =>
            'app-btn border border-green-500/20 bg-green-500/10 text-green-300 hover:bg-green-500/20',

        'violet' =>
            'app-btn app-btn-primary',

        'cyan' =>
            'app-btn border border-cyan-500/20 bg-cyan-500/10 text-cyan-300 hover:bg-cyan-500/20',
    ];

    $confirmButtonClass =
        $buttonClasses[$confirmColor]
        ?? $buttonClasses['red'];
@endphp

<x-modals.modal
    :id="$id"
    max-width="max-w-md">

    <x-modals.modal-header
        :title="$title"
        description="Tindakan ini memerlukan konfirmasi."
        :close-modal-id="$id"
        :icon="$icon"
    />

    <x-modals.modal-body>

        <p class="text-sm leading-relaxed text-gray-300">

            {{ $message }}

        </p>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <button
            type="button"
            onclick="closeModal('{{ $id }}')"
            class="app-btn app-btn-secondary">

            {{ $cancelText }}

        </button>

        <button
            type="button"
            @if ($formId)
                onclick="
                    document
                        .getElementById('{{ $formId }}')
                        ?.submit();

                    closeModal('{{ $id }}');
                "
            @else
                onclick="
                    showToast(
                        'success',
                        'Tindakan berhasil diproses.'
                    );

                    closeModal('{{ $id }}');
                "
            @endif
            class="{{ $confirmButtonClass }}">

            {{ $confirmText }}

        </button>

    </x-modals.modal-footer>

</x-modals.modal>
