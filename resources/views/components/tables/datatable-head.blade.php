<thead
    {{ $attributes->merge([
        'class' => 'border-b border-white/10 bg-white/4',
    ]) }}>

    <tr>

        {{ $slot }}

    </tr>

</thead>
