<label class="flex items-center gap-3 cursor-pointer">

    <input
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value ?? 1 }}"
        class="w-5 h-5 rounded border-white/10 bg-slate-900 text-violet-600 focus:ring-violet-500">

    <span class="text-sm text-gray-300">
        {{ $label }}
    </span>

</label>