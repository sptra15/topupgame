@props([
    'label' => 'Select Option',
    'name' => 'select',
    'placeholder' => null,
    'icon' => null,
    'required' => false,
    'disabled' => false
])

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

    <div class="relative">

        @if($icon)

            <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-lg">

                {{ $icon }}

            </div>

        @endif

        <select
            id="{{ $name }}"
            name="{{ $name }}"
            @required($required)
            @disabled($disabled)
            {{ $attributes->merge([
                'class' => 'w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 disabled:cursor-not-allowed disabled:opacity-60 sm:text-base ' . ($icon ? 'pl-14' : 'pl-5')
            ]) }}>

            @if($placeholder)

                <option
                    value=""
                    class="bg-slate-900 text-gray-400">

                    {{ $placeholder }}

                </option>

            @endif

            {{ $slot }}

        </select>

        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-sm text-gray-400">

            ▼

        </div>

    </div>

</div>