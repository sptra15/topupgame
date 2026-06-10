@props([
    'label' => null,
    'description' => null,
])

<div
    {{ $attributes->merge([
        'class' => 'space-y-3',
    ]) }}>

    @if ($label)

        <div>

            <h3 class="text-sm font-black text-white">

                {{ $label }}

            </h3>

            @if ($description)

                <p class="mt-2 text-xs leading-relaxed text-gray-500">

                    {{ $description }}

                </p>

            @endif

        </div>

    @endif

    {{ $slot }}

</div>
