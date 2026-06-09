{{-- =========================================================
    OVERLAY
========================================================== --}}
<div
    id="adminMobileSidebarOverlay"
    onclick="closeAdminMobileSidebar()"
    class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- =========================================================
    SIDEBAR
========================================================== --}}
<aside
    id="adminMobileSidebar"
    class="fixed inset-y-0 left-0 z-60 w-[88%] max-w-sm -translate-x-full overflow-y-auto border-r border-white/10 bg-slate-950 p-5 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">

        <a
            href="{{ route('admin.dashboard') }}"
            class="flex min-w-0 items-center gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 text-sm font-black">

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

        <button
            type="button"
            onclick="closeAdminMobileSidebar()"
            aria-label="Tutup menu admin"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

            ✕

        </button>

    </div>

    {{-- Admin Profile --}}
    <article class="mt-7 rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4">

        <div class="flex items-center gap-4">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black">

                A

            </div>

            <div class="min-w-0">

                <h2 class="truncate font-black">

                    Admin Operator

                </h2>

                <p class="mt-1 truncate text-xs text-gray-400">

                    admin@topupgame.com

                </p>

                <span class="mt-2 inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-2xs font-bold text-green-400">

                    Administrator

                </span>

            </div>

        </div>

    </article>

    {{-- Menu --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Overview

        </p>

        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.dashboard')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                📊
            </span>

            Dashboard

        </a>

    </nav>

    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Operations

        </p>

        <a
            href="{{ route('admin.transactions.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.transactions.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🧾
            </span>

            Transactions

        </a>

        <a
            href="{{ route('admin.payments.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.payments.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                💳
            </span>

            Payments

        </a>

        <a
            href="{{ route('admin.customers.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.customers.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                👥
            </span>

            Customers

        </a>

    </nav>

    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Catalog

        </p>

        <a
            href="{{ route('admin.games.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.games.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🎮
            </span>

            Games

        </a>

        <a
            href="{{ route('admin.categories.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.categories.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🏷️
            </span>

            Categories

        </a>

        <a
            href="{{ route('admin.products.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.products.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                📦
            </span>

            Products

        </a>

        <a
            href="{{ route('admin.vouchers.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 text-sm font-semibold transition
                {{ request()->routeIs('admin.vouchers.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span>
                🎟️
            </span>

            <span class="text-xl">
                Vouchers
            </span>

        </a>

        <a
            href="{{ route('admin.promos.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.promos.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🎁
            </span>

            Promos

        </a>

        <a
            href="{{ route('admin.member-upgrades.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 text-sm font-semibold transition
                {{ request()->routeIs('admin.member-upgrades.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span>
                💎
            </span>

            <span class="text-xl">
                Member Requests
            </span>

        </a>

    </nav>

    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Content & Reports

        </p>

        <a
            href="{{ route('admin.blogs.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.blogs.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                📰
            </span>

            Blog & News

        </a>

        <a
            href="{{ route('admin.reports.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.reports.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                📈
            </span>

            Reports & Analytics

        </a>

        <a
            href="{{ route('admin.cms.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.cms.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                📰
            </span>

            CMS Pages

        </a>

        <a
            href="{{ route('admin.media.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('admin.media.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🖼️
            </span>

            Media Library

        </a>

    </nav>

    {{-- Logout --}}
    <form
        method="POST"
        action="{{ route('logout') }}"
        class="mt-7">

        @csrf

        <button
            type="submit"
            class="flex w-full items-center gap-4 rounded-2xl px-4 py-4 text-left font-semibold text-red-400 transition hover:bg-red-500/10">

            <span class="text-xl">
                🚪
            </span>

            Logout

        </button>

    </form>

</aside>
