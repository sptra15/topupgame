<div
    id="{{ $id }}"
    tabindex="-1"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">

    <div class="bg-slate-900 border border-white/10 rounded-3xl w-full max-w-2xl overflow-hidden">

        {{-- Header --}}
        <div class="border-b border-white/10 px-6 py-5 flex items-center justify-between">

            <h3 class="text-2xl font-bold">
                Payment Detail
            </h3>

            <button
                data-modal-hide="{{ $id }}"
                class="w-10 h-10 rounded-xl hover:bg-white/10">

                ✕

            </button>

        </div>

        {{-- Body --}}
        <div class="p-6">

            {{ $slot }}

        </div>

    </div>

</div>