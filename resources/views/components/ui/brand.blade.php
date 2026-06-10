@props([
    'href' => null,
    'subtitle' => 'Instant Game Top Up',
    'compact' => false,
])

<a
    href="{{ $href ?? route('home') }}"
    {{ $attributes->merge([
        'class' => 'flex min-w-0 items-center gap-3',
    ]) }}>

    <div class="brand-mark {{ $compact ? 'h-10 w-10 rounded-xl text-xs' : '' }}">

        IB

    </div>

    <div class="min-w-0">

        <h1 class="truncate {{ $compact ? 'text-base' : 'text-lg' }} font-black">

            IBAY<span class="gradient-text">STORE</span>

        </h1>

        <p class="truncate text-xs text-gray-500">

            {{ $subtitle }}

        </p>

    </div>

</a>
