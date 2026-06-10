@props([
    'label' => 'Toggle',
    'name' => 'toggle',
    'id' => null,
    'description' => null,
    'checked' => false,
    'disabled' => false,
    'value' => '1',
    'uncheckedValue' => '0',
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
    class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-white/10 bg-white/4 p-4 transition hover:border-violet-500/30 hover:bg-white/6">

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

    <span class="relative shrink-0">

        <input
            type="hidden"
            name="{{ $name }}"
            value="{{ $uncheckedValue }}">

        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="checkbox"
            value="{{ $value }}"
            @checked($isChecked)
            @disabled($disabled)
            class="peer sr-only">

        <span class="block h-7 w-13 rounded-full border border-white/10 bg-white/10 transition peer-checked:border-violet-500/40 peer-checked:bg-violet-600 peer-disabled:cursor-not-allowed peer-disabled:opacity-50">
        </span>

        <span class="absolute left-1 top-1 h-5 w-5 rounded-full bg-white shadow-lg transition-transform peer-checked:translate-x-6">
        </span>

    </span>

</label>
