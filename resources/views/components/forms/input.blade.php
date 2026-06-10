@props([
    'label' => 'Input',
    'name' => 'input',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'icon' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'autocomplete' => null,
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

    $inputValue =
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

    <div class="relative">

        @if ($icon)

            <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-lg">

                {{ $icon }}

            </div>

        @endif

        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $inputValue }}"
            placeholder="{{ $placeholder }}"
            @if ($autocomplete)
                autocomplete="{{ $autocomplete }}"
            @endif
            @required($required)
            @disabled($disabled)
            @readonly($readonly)
            {{ $attributes->merge([
                'class' =>
                    'app-input '
                    .($icon
                        ? 'pl-13'
                        : '')
                    .' '
                    .($errorMessage
                        ? 'border-red-500/60 focus:border-red-500 focus:shadow-[0_0_0_4px_rgba(239,68,68,0.12)]'
                        : ''),
            ]) }}>

    </div>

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
