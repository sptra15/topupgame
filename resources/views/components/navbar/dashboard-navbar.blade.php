<nav class="h-20 border-b border-white/10 bg-slate-900 px-6 flex items-center justify-between">

    {{-- Left --}}
    <div>

        <h2 class="text-2xl font-bold">
            Customer Dashboard
        </h2>

        <p class="text-sm text-gray-400">
            Selamat datang kembali
        </p>

    </div>

    {{-- Right --}}
    <div class="flex items-center gap-4">

        {{-- Notification --}}
        <button class="relative w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10">

            🔔

            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>

        </button>

        {{-- User --}}
        <div class="flex items-center gap-3">

            <img
                src="https://i.pravatar.cc/100"
                class="w-12 h-12 rounded-2xl object-cover">

            <div>

                <h4 class="font-semibold">
                    User
                </h4>

                <p class="text-xs text-gray-400">
                    Member
                </p>

            </div>

        </div>

    </div>

</nav>