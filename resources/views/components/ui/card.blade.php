@props([
    'padding' => 'p-5 sm:p-6 lg:p-7'
])

<section
    {{ $attributes->merge([
        'class' => "min-w-0 overflow-hidden rounded-3xl border border-white/10 bg-slate-900 {$padding}"
    ]) }}>

    {{ $slot }}

</section>