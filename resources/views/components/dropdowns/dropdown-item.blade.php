<a
    href="{{ $href ?? '#' }}"
    class="flex items-center gap-4 px-6 py-4 hover:bg-white/5 transition">

    @if(isset($icon))
    <span class="text-xl">
        {{ $icon }}
    </span>
    @endif

    <div>

        <h4 class="font-semibold">
            {{ $title }}
        </h4>

        @if(isset($description))
        <p class="text-sm text-gray-400 mt-1">
            {{ $description }}
        </p>
        @endif

    </div>

</a>