<nav class="fixed bottom-0 left-0 right-0 z-40 border-t border-white/10 bg-slate-900/95 backdrop-blur-xl lg:hidden">

    <div class="grid grid-cols-5">

        {{-- Dashboard --}}
        <a
            href="{{ route('superadmin.dashboard') }}"
            class="flex flex-col items-center justify-center gap-1 py-3 text-xs transition
                {{ request()->routeIs('superadmin.dashboard') ? 'text-violet-400' : 'text-gray-400 hover:text-violet-400' }}">

            <span class="text-xl">
                📊
            </span>

            <span>
                Panel
            </span>

        </a>

        {{-- Admins --}}
        <a
            href="{{ route('superadmin.admins.index') }}"
            class="flex flex-col items-center justify-center gap-1 py-3 text-xs transition
                {{ request()->routeIs('superadmin.admins.*') ? 'text-violet-400' : 'text-gray-400 hover:text-violet-400' }}">

            <span class="text-xl">
                🛡️
            </span>

            <span>
                Admin
            </span>

        </a>

        {{-- Settings --}}
        <a
            href="{{ route('superadmin.settings.index') }}"
            class="relative flex flex-col items-center justify-center gap-1 py-3 text-xs text-white">

            <div class="absolute -top-6 flex h-16 w-16 items-center justify-center rounded-full border-4 border-slate-950 bg-violet-600 text-2xl shadow-2xl">
                ⚙️
            </div>

            <span class="mt-9">
                Settings
            </span>

        </a>

        {{-- Logs --}}
        <a
            href="{{ route('superadmin.logs.index') }}"
            class="flex flex-col items-center justify-center gap-1 py-3 text-xs transition
                {{ request()->routeIs('superadmin.logs.*') ? 'text-violet-400' : 'text-gray-400 hover:text-violet-400' }}">

            <span class="text-xl">
                📜
            </span>

            <span>
                Logs
            </span>

        </a>

        {{-- Menu --}}
        <button
            type="button"
            onclick="openSuperadminMobileSidebar()"
            class="flex flex-col items-center justify-center gap-1 py-3 text-xs text-gray-400 transition hover:text-violet-400">

            <span class="text-xl">
                ☰
            </span>

            <span>
                Menu
            </span>

        </button>

    </div>

</nav>