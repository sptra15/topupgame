@php
    $label = $label ?? 'Checkbox';
    $name = $name ?? 'checkbox';
    $description = $description ?? '';
    $checked = $checked ?? false;
@endphp

<label
    for="{{ $name }}"
    class="flex cursor-pointer items-start gap-4 rounded-3xl border border-white/10 bg-white/5 p-5 transition hover:border-violet-500/40 hover:bg-white/10">

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="checkbox"
        value="1"
        @checked($checked)
        class="mt-1 h-5 w-5 shrink-0 rounded border-white/20 bg-slate-950 text-violet-600 focus:ring-4 focus:ring-violet-500/20">

    <span class="min-w-0">

        <span class="block font-black text-white">

            {{ $label }}

        </span>

        @if($description)

            <span class="mt-2 block text-sm leading-relaxed text-gray-400">

                {{ $description }}

            </span>

        @endif

    </span>

</label>