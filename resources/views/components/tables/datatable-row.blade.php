<tr
    {{ $attributes->merge([
        'class' => 'border-t border-white/6 transition hover:bg-white/4',
    ]) }}>

    {{ $slot }}

</tr>