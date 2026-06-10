<footer
    {{ $attributes->merge([
        'class' => 'flex flex-col-reverse gap-3 border-t border-white/10 px-5 py-5 sm:flex-row sm:flex-wrap sm:justify-end sm:px-7 sm:py-6',
    ]) }}>

    {{ $slot }}

</footer>
