@php
    /**
     * Ambil akun yang sedang login.
     */
    $authUser =
        auth()->user();

    /**
     * Hitung notifikasi customer yang belum dibaca.
     *
     * Query hanya dijalankan satu kali ketika bottom navigation
     * dirender agar tampilan tetap ringan.
     */
    $unreadNotificationCount =
        $authUser
            ? $authUser
                ->unreadNotifications()
                ->count()
            : 0;

    /**
     * Batasi label badge agar tampilan mobile tetap rapi.
     */
    $unreadNotificationLabel =
        $unreadNotificationCount
        >
        99
            ? '99+'
            : (string) $unreadNotificationCount;
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-white/10 bg-slate-950/95 px-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] pt-2 backdrop-blur-xl lg:hidden">

    <div class="mx-auto grid max-w-lg grid-cols-5 gap-1">

        {{-- =====================================================
            HOME DASHBOARD
        ====================================================== --}}
        <a
            href="{{ route('dashboard.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('dashboard.index')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                📊
            </span>

            <span class="truncate">
                Home
            </span>

        </a>

        {{-- =====================================================
            PUBLIC TOP UP
        ====================================================== --}}
        <a
            href="{{ route('games.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white min-[380px]:rounded-2xl min-[380px]:text-xs">

            <span class="text-base min-[380px]:text-lg">
                🎮
            </span>

            <span class="truncate">
                Top Up
            </span>

        </a>

        {{-- =====================================================
            TRANSACTION HISTORY
        ====================================================== --}}
        <a
            href="{{ route('dashboard.transactions') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('dashboard.transactions*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                🧾
            </span>

            <span class="truncate">
                Riwayat
            </span>

        </a>

        {{-- =====================================================
            NOTIFICATIONS
        ====================================================== --}}
        <a
            href="{{ route('dashboard.notifications') }}"
            class="relative flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('dashboard.notifications*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="relative text-base min-[380px]:text-lg">

                🔔

                @if (
                    $unreadNotificationCount
                    >
                    0
                )

                    <span class="absolute -right-3 -top-2 flex min-h-4 min-w-4 items-center justify-center rounded-full border border-slate-950 bg-red-500 px-1 text-[8px] font-black leading-none text-white shadow-lg shadow-red-950/40">

                        {{ $unreadNotificationLabel }}

                    </span>

                @endif

            </span>

            <span class="truncate">
                Notifikasi
            </span>

        </a>

        {{-- =====================================================
            CUSTOMER PROFILE
        ====================================================== --}}
        <a
            href="{{ route('dashboard.profile') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('dashboard.profile*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                👤
            </span>

            <span class="truncate">
                Profile
            </span>

        </a>

    </div>

</nav>
