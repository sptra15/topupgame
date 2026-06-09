@props([
    'padding' => 'p-5 sm:p-6 lg:p-7',
])

<section
    {{ $attributes->merge([
        'class' => "app-card {$padding}",
    ]) }}>

    {{ $slot }}

</section>
