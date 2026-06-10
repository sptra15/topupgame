@props([
    'label' => 'Upload File',
    'name' => 'file',
    'id' => null,
    'accept' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
])

@php
    $fieldId =
        $id
        ?? str_replace(
            [
                '[',
                ']',
                '.',
            ],
            [
                '_',
                '',
                '_',
            ],
            $name
        );

    $errorMessage =
        $error
        ?? $errors->first(
            $name
        );
@endphp

<div class="space-y-2">

    <label
        for="{{ $fieldId }}"
        class="app-label">

        {{ $label }}

        @if ($required)

            <span class="text-red-400">
                *
            </span>

        @endif

    </label>

    <label
        for="{{ $fieldId }}"
        class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border border-dashed border-white/15 bg-white/4 px-5 py-7 text-center transition hover:border-violet-500/40 hover:bg-white/6">

        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-2xl">

            📤

        </span>

        <span class="text-sm font-black text-white">

            Pilih file untuk diunggah

        </span>

        <span class="text-xs leading-relaxed text-gray-500">

            Klik area ini untuk memilih file dari perangkat Anda.

        </span>

    </label>

    <input
        id="{{ $fieldId }}"
        name="{{ $name }}"
        type="file"
        @if ($accept)
            accept="{{ $accept }}"
        @endif
        @required($required)
        @disabled($disabled)
        {{ $attributes->merge([
            'class' => 'sr-only',
        ]) }}>

    @if ($hint)

        <p class="text-xs leading-relaxed text-gray-500">

            {{ $hint }}

        </p>

    @endif

    @if ($errorMessage)

        <p class="flex items-start gap-2 text-xs leading-relaxed text-red-400">

            <span>
                ⚠️
            </span>

            <span>
                {{ $errorMessage }}
            </span>

        </p>

    @endif

</div>
