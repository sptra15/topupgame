<div class="flex items-center justify-between px-8 py-6 border-b border-white/10">

    <div>

        {{ $slot }}

    </div>

    <button
        onclick="closeModal()"
        class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10 transition">

        ✕

    </button>

</div>