@php
    $label = $label ?? 'Textarea';
    $name = $name ?? 'textarea';
    $placeholder = $placeholder ?? '';
    $value = $value ?? '';
    $rows = $rows ?? 4;
    $required = $required ?? false;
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

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @required($required)
        class="w-full resize-y rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">{{ $value }}</textarea>

</div>