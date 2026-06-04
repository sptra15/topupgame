@php
    $label = $label ?? 'Input';
    $name = $name ?? 'input';
    $type = $type ?? 'text';
    $placeholder = $placeholder ?? '';
    $value = $value ?? '';
    $required = $required ?? false;
    $disabled = $disabled ?? false;
    $readonly = $readonly ?? false;
@endphp

<div class="space-y-2">

    <label
        for="{{ $name }}"
        class="block text-sm font-semibold text-gray-300">

        {{ $label }}

        @if($required)

            <span class="text-red-400">
                *
            </span>

        @endif

    </label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        @required($required)
        @disabled($disabled)
        @readonly($readonly)
        class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 disabled:cursor-not-allowed disabled:opacity-60 sm:text-base">

</div>