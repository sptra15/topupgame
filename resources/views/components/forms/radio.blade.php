@props([
    'label' => 'Radio Option',
    'name' => 'radio',
    'id' => null,
    'value' => '1',
    'selectedValue' => null,
    'description' => null,
    'disabled' => false,
])

@php
    $fieldId =
        $id
        ?? $name
        .'_'
        .str_replace(
            [
                ' ',
                '.',
                '-',
            ],
            '_',
            (string) $value
        );

    $currentValue =
        old(
            $name,
            $selectedValue
        );
@endphp

<label
    for="{{ $fieldId }}"
    class="flex cursor-pointer items-start gap-4 rounded-2xl border border-white/10 bg-white/4 p-4 transition hover:border-violet-500/30 hover:bg-white/6">

    <input
        id="{{ $fieldId }}"
        name="{{ $name }}"
        type="radio"
        value="{{ $value }}"
        @checked(
            (string) $currentValue
            ===
            (string) $value
        )
        @disabled($disabled)
        {{ $attributes->merge([
            'class' => 'mt-0.5 h-5 w-5 shrink-0 border-white/20 bg-slate-950 text-violet-600 focus:ring-4 focus:ring-violet-500/20',
        ]) }}>

    <span class="min-w-0">

        <span class="block text-sm font-black text-white">

            {{ $label }}

        </span>

        @if ($description)

            <span class="mt-2 block text-xs leading-relaxed text-gray-500">

                {{ $description }}

            </span>

        @endif

    </span>

</label>
