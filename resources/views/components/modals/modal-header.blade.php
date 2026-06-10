@props([
    'title' => null,
    'description' => null,
    'icon' => null,
    'closeModalId' => null,
])

<header class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

    <div class="flex min-w-0 items-start gap-3">

        @if ($icon)

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">

                {{ $icon }}

            </div>

        @endif

        <div class="min-w-0">

            @if ($title)

                <h2 class="wrap-break-word text-xl font-black text-white sm:text-2xl">

                    {{ $title }}

                </h2>

            @endif

            @if ($description)

                <p class="mt-2 text-sm leading-relaxed text-gray-500">

                    {{ $description }}

                </p>

            @endif

            {{ $slot }}

        </div>

    </div>

    <button
        type="button"
        @if ($closeModalId)
            onclick="closeModal('{{ $closeModalId }}')"
        @else
            onclick="closeModal()"
        @endif
        aria-label="Tutup modal"
        class="app-icon-btn">

        ✕

    </button>

</header>
