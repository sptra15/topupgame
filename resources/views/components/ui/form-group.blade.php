@props([
    'label' => null
])

<div class="space-y-3">

    @if($label)

        <label class="block font-semibold">
            {{ $label }}
        </label>

    @endif

    {{ $slot }}

</div>