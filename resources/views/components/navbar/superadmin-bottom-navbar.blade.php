<nav
    x-cloak
    x-show="mobileBottomNavVisible"
    x-transition:enter="transition duration-300 ease-out"
    x-transition:enter-start="translate-y-full opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition duration-300 ease-in"
    x-transition:leave-start="translate-y-0 opacity-100"
    x-transition:leave-end="translate-y-full opacity-0"
    class="fixed inset-x-0 bottom-0 z-40 border-t border-white/10 bg-slate-950/95 px-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] pt-2 shadow-2xl shadow-black/40 backdrop-blur-xl lg:hidden">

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

        {{-- Transactions --}}
        <a
            href="{{ route('superadmin.transactions.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('superadmin.transactions.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                🧾
            </span>

            <span class="truncate">
                Trx
            </span>

        </a>

        {{-- Customers --}}
        <a
            href="{{ route('superadmin.customers.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('superadmin.customers.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                👥
            </span>

            <span class="truncate">
                User
            </span>

        </a>

        {{-- Customer Logs --}}
        <a
            href="{{ route('superadmin.customer-activity-logs.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('superadmin.customer-activity-logs.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                📋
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