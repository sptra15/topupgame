<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-white/10 bg-slate-950/95 px-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] pt-2 backdrop-blur-xl lg:hidden">

    <div class="mx-auto grid max-w-lg grid-cols-5 gap-1">

        <a
            href="{{ route('admin.dashboard') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('admin.dashboard')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                📊
            </span>

            <span class="truncate">
                Home
            </span>

        </a>

        <a
            href="{{ route('admin.transactions.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('admin.transactions.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                🧾
            </span>

            <span class="truncate">
                Orders
            </span>

        </a>

        <a
            href="{{ route('admin.products.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('admin.products.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                📦
            </span>

            <span class="truncate">
                Products
            </span>

        </a>

        <a
            href="{{ route('admin.customers.index') }}"
            class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition min-[380px]:rounded-2xl min-[380px]:text-xs
                {{ request()->routeIs('admin.customers.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

            <span class="text-base min-[380px]:text-lg">
                👥
            </span>

            <span class="truncate">
                Users
            </span>

        </a>

        <button
            type="button"
            onclick="openAdminMobileSidebar()"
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
