<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-white/10 bg-slate-950/95 px-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] pt-2 backdrop-blur-xl lg:hidden">

    <div class="mx-auto grid max-w-lg grid-cols-5 gap-1">

        {{-- Dashboard --}}
        <a
            href="{{ route('superadmin.dashboard') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('superadmin.dashboard')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                📊
            </span>

            <span class="truncate">
                Panel
            </span>

        </a>

        {{-- Admin Accounts --}}
        <a
            href="{{ route('superadmin.admins.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('superadmin.admins.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                🛡️
            </span>

            <span class="truncate">
                Admin
            </span>

        </a>

        {{-- User Dashboard Preview --}}
        <a
            href="{{ route('dashboard.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl bg-cyan-500/10 px-1 py-2 text-[10px] font-semibold text-cyan-300 transition hover:bg-cyan-500/20 min-[380px]:rounded-2xl min-[380px]:text-xs">

            <span class="text-base min-[380px]:text-lg">
                👤
            </span>

            <span class="truncate">
                User View
            </span>

        </a>

        {{-- Logs --}}
        <a
            href="{{ route('superadmin.activity-logs.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('superadmin.activity-logs.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                📜
            </span>

            <span class="truncate">
                Logs
            </span>

        </a>

        {{-- Full Menu --}}
        <button
            type="button"
            @click="openMobileSidebar()"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white min-[380px]:rounded-2xl min-[380px]:text-xs">

            <span class="text-base min-[380px]:text-lg">
                ☰
            </span>

            <span class="truncate">
                Menu
            </span>

        </button>

    </div>

</nav>
