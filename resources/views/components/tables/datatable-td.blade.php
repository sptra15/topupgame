@props([
    'align' => 'left',
])

@php
    $alignClass =
        match ($align) {
            'center' =>
                'text-center',

            'right' =>
                'text-right',

            default =>
                'text-left',
        };
@endphp

<td
    {{ $attributes->merge([
        'class' =>
            "px-5 py-4 text-sm text-gray-300 {$alignClass}",
    ]) }}>

    {{ $slot }}

</td>
