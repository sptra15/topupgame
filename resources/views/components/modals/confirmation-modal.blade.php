@props([
    'id' => 'confirmationModal',
    'title' => 'Konfirmasi',
    'message' => 'Apakah anda yakin?',
    'confirmText' => 'Confirm',
    'cancelText' => 'Cancel',
    'confirmColor' => 'red',
])

<div
    id="{{ $id }}"
    tabindex="-1"
    class="fixed inset-0 z-50 hidden items-center justify-center p-5">

    {{-- Backdrop --}}
    <div
        onclick="closeModal()"
        class="absolute inset-0 bg-black/70 backdrop-blur-sm">
    </div>

    {{-- Modal --}}
    <div
        class="relative w-full max-w-md rounded-[35px] bg-slate-900 border border-white/10 overflow-hidden animate-modal">

        {{-- Header --}}
        <div class="p-8 border-b border-white/10">

            <div class="flex items-start gap-5">

                {{-- Icon --}}
                <div
                    class="w-16 h-16 rounded-2xl bg-red-500/20 flex items-center justify-center text-3xl">

                    ⚠️

                </div>

                <div>

                    <h3 class="text-3xl font-black mb-3">
                        {{ $title }}
                    </h3>

                    <p class="text-gray-400 leading-relaxed">
                        {{ $message }}
                    </p>

                </div>

            </div>

        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-end gap-4 p-6">

            {{-- Cancel --}}
            <button
                onclick="closeModal()"
                class="px-5 py-3 rounded-2xl border border-white/10 hover:bg-white/10 transition">

                {{ $cancelText }}

            </button>

            {{-- Confirm --}}
            <button
                class="px-5 py-3 rounded-2xl transition
                {{ $confirmColor == 'red' ? 'bg-red-600 hover:bg-red-700' : '' }}
                {{ $confirmColor == 'violet' ? 'bg-violet-600 hover:bg-violet-700' : '' }}
                {{ $confirmColor == 'yellow' ? 'bg-yellow-500 hover:bg-yellow-600' : '' }}
                {{ $confirmColor == 'green' ? 'bg-green-600 hover:bg-green-700' : '' }}">

                {{ $confirmText }}

            </button>

        </div>

    </div>

</div>