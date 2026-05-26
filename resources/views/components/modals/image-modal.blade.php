<div
    id="{{ $id }}"
    tabindex="-1"
    class="hidden fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4">

    <div class="relative max-w-5xl w-full">

        <button
            data-modal-hide="{{ $id }}"
            class="absolute -top-14 right-0 w-12 h-12 rounded-2xl bg-white/10 hover:bg-white/20">

            ✕

        </button>

        <img
            src="{{ $image }}"
            class="w-full rounded-3xl">

    </div>

</div>