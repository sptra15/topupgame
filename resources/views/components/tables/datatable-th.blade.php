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

<th
    {{ $attributes->merge([
        'class' =>
            "whitespace-nowrap px-5 py-4 text-xs font-black uppercase tracking-wider text-gray-500 {$alignClass}",
    ]) }}>

    {{ $slot }}

</th>
