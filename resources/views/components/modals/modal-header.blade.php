<div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-8 sm:py-6">

    <div class="min-w-0">

        {{ $slot }}

    </div>

    <button
        type="button"
        onclick="closeModal()"
        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

        ✕

    </button>

</div>