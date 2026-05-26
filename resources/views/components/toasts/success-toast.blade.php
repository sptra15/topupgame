<div
    class="toast-item flex items-start gap-4 p-5 rounded-[30px] bg-green-500 text-white shadow-2xl animate-toast">

    {{-- Icon --}}
    <div
        class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-2xl shrink-0">

        ✅

    </div>

    {{-- Content --}}
    <div class="flex-1">

        <h3 class="font-black text-lg mb-1">
            Success
        </h3>

        <p class="text-sm text-white/90">
            {{ $message ?? 'Operation completed successfully.' }}
        </p>

    </div>

</div>