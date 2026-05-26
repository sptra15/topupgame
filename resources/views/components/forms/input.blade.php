<div class="space-y-2">

    <label class="text-sm text-gray-300">
        {{ $label }}
    </label>

    <input
        type="{{ $type ?? 'text' }}"
        name="{{ $name }}"
        value="{{ $value ?? '' }}"
        placeholder="{{ $placeholder }}"
        class="w-full px-5 py-4 rounded-2xl bg-slate-900 border border-white/10 focus:border-violet-500 focus:outline-none">

</div>