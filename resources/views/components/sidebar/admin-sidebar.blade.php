<aside class="hidden min-h-screen w-72 shrink-0 border-r border-white/10 bg-slate-950 lg:block">

    <div class="sticky top-0 flex h-screen flex-col overflow-y-auto p-5">

        {{-- =====================================================
            BRAND
        ====================================================== --}}
        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 text-sm font-black shadow-lg shadow-violet-500/20">

                TG

            </div>

            <div class="min-w-0">

                <h1 class="truncate text-lg font-black">

                    TOPUP<span class="gradient-text">GAME</span>

                </h1>

                <p class="text-xs text-gray-500">

                    Admin Panel

                </p>

            </div>

        </a>

        {{-- =====================================================
            DASHBOARD
        ====================================================== --}}
        <nav class="mt-8 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Overview

            </p>

            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.dashboard')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    📊
                </span>

                Dashboard

            </a>

        </nav>

        {{-- =====================================================
            OPERATIONS
        ====================================================== --}}
        <nav class="mt-7 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Operations

            </p>

            <a
                href="{{ route('admin.transactions.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.transactions.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🧾
                </span>

                Transactions

            </a>

            <a
                href="{{ route('admin.payments.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.payments.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    💳
                </span>

                Payments

            </a>

            <a
                href="{{ route('admin.customers.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.customers.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    👥
                </span>

                Customers

            </a>

        </nav>

        {{-- =====================================================
            CATALOG
        ====================================================== --}}
        <nav class="mt-7 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Catalog

            </p>

            <a
                href="{{ route('admin.games.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.games.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🎮
                </span>

                Games

            </a>

            <a
                href="{{ route('admin.categories.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.categories.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🏷️
                </span>

                Categories

            </a>

            <a
                href="{{ route('admin.products.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.products.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    📦
                </span>

                Products

            </a>

            <a
                href="{{ route('admin.supplier-products.index') }}"
                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.supplier-products.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span>
                    📦
                </span>

                <span>
                    Supplier Products
                </span>

            </a>

            <a
                href="{{ route('admin.vouchers.index') }}"
                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.vouchers.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span>
                    🎟️
                </span>

                <span>
                    Vouchers
                </span>

            </a>

            <a
                href="{{ route('admin.promos.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.promos.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🎁
                </span>

                Promos

            </a>

            <a
                href="{{ route('admin.member-upgrades.index') }}"
                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('admin.member-upgrades.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span>
                    💎
                </span>

                <span class="text-sm">
                    Member Requests
                </span>

            </a>

        </nav>

        {{-- =====================================================
            CONTENT AND REPORTS
        ====================================================== --}}
        <nav class="mt-7 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Content & Reports

            </p>

            <a
                href="{{ route('admin.blogs.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.blogs.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    📰
                </span>

                Blog & News

            </a>

            <a
                href="{{ route('admin.reports.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.reports.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    📈
                </span>

                Reports & Analytics

            </a>

            <a
                href="{{ route('admin.cms.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.cms.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    📰
                </span>

                CMS Pages

            </a>

            <a
                href="{{ route('admin.media.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('admin.media.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🖼️
                </span>

                Media Library

            </a>

        </nav>

        {{-- =====================================================
            ADMIN ACCOUNT
        ====================================================== --}}
        <div class="mt-auto pt-7">

            <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-sm font-black">

                        A

                    </div>

                    <div class="min-w-0">

                        <h2 class="truncate text-sm font-black">

                            Admin Operator

                        </h2>

                        <p class="mt-1 truncate text-xs text-gray-400">

                            admin@topupgame.com

                        </p>

                    </div>

                </div>

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    class="mt-4">

                    @csrf

                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-2xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm font-bold text-red-400 transition hover:bg-red-500/20">

                        🚪 Logout

                    </button>

                </form>

            </article>

        </div>

    </div>

</aside>
