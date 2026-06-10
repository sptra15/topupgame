@props([
    'label' => 'Select Option',
    'name' => 'select',
    'id' => null,
    'placeholder' => null,
    'icon' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'value' => null,
    'options' => [],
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

    $selectedValue =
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

        <select
            id="{{ $fieldId }}"
            name="{{ $name }}"
            @required($required)
            @disabled($disabled)
            {{ $attributes->merge([
                'class' =>
                    'app-input appearance-none pr-12 '
                    .($icon
                        ? 'pl-13'
                        : '')
                    .' '
                    .($errorMessage
                        ? 'border-red-500/60 focus:border-red-500 focus:shadow-[0_0_0_4px_rgba(239,68,68,0.12)]'
                        : ''),
            ]) }}>

            @if ($placeholder)

                <option
                    value=""
                    @selected(
                        blank(
                            $selectedValue
                        )
                    )>

                    {{ $placeholder }}

                </option>

            @endif

            @foreach ($options as $optionValue => $optionLabel)

                <option
                    value="{{ $optionValue }}"
                    @selected(
                        (string) $selectedValue
                        ===
                        (string) $optionValue
                    )>

                    {{ $optionLabel }}

                </option>

            @endforeach

            {{ $slot }}

        </select>

        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">

            ▼

        </div>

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
