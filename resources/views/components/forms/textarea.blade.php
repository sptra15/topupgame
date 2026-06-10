@props([
    'label' => 'Textarea',
    'name' => 'textarea',
    'id' => null,
    'value' => null,
    'placeholder' => '',
    'rows' => 4,
    'hint' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'maxlength' => null,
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

    $textareaValue =
        old(
            $name,
            $value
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

    <textarea
        id="{{ $fieldId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if ($maxlength)
            maxlength="{{ $maxlength }}"
        @endif
        @required($required)
        @disabled($disabled)
        @readonly($readonly)
        {{ $attributes->merge([
            'class' =>
                'app-input resize-y '
                .($errorMessage
                    ? 'border-red-500/60 focus:border-red-500 focus:shadow-[0_0_0_4px_rgba(239,68,68,0.12)]'
                    : ''),
        ]) }}>{{ $textareaValue }}</textarea>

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
