@props([
    'label' => 'Checkbox',
    'name' => 'checkbox',
    'id' => null,
    'description' => null,
    'checked' => false,
    'disabled' => false,
    'value' => '1',
    'uncheckedValue' => '0',
    'sendUncheckedValue' => true,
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

    $isChecked =
        (bool) old(
            $name,
            $checked
        );
@endphp

<label
    for="{{ $fieldId }}"
    class="flex cursor-pointer items-start gap-4 rounded-2xl border border-white/10 bg-white/4 p-4 transition hover:border-violet-500/30 hover:bg-white/6">

    @if ($sendUncheckedValue)

        <input
            type="hidden"
            name="{{ $name }}"
            value="{{ $uncheckedValue }}">

    @endif

    <input
        id="{{ $fieldId }}"
        name="{{ $name }}"
        type="checkbox"
        value="{{ $value }}"
        @checked($isChecked)
        @disabled($disabled)
        {{ $attributes->merge([
            'class' => 'mt-0.5 h-5 w-5 shrink-0 rounded border-white/20 bg-slate-950 text-violet-600 focus:ring-4 focus:ring-violet-500/20',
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
