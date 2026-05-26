<div class="space-y-2">

    <label class="text-sm text-gray-300">
        {{ $label }}
    </label>

    <textarea
        name="{{ $name }}"
        rows="{{ $rows ?? 5 }}"
        placeholder="{{ $placeholder }}"
        class="w-full px-5 py-4 rounded-2xl bg-slate-900 border border-white/10 focus:border-violet-500 focus:outline-none">{{ $value ?? '' }}</textarea>

</div>