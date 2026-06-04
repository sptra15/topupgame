{{-- Overlay --}}
<div
    id="dashboardMobileSidebarOverlay"
    onclick="closeDashboardMobileSidebar()"
    class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- Sidebar --}}
<aside
    id="dashboardMobileSidebar"
    class="fixed inset-y-0 left-0 z-60 w-[88%] max-w-sm -translate-x-full overflow-y-auto border-r border-white/10 bg-slate-950 p-5 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">

        <a
            href="{{ route('home') }}"
            class="flex min-w-0 items-center gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 text-sm font-black">

                TG

            </div>

            <div class="min-w-0">

                <h1 class="truncate text-lg font-black">

                    TOPUP<span class="gradient-text">GAME</span>

                </h1>

                <p class="text-xs text-gray-500">

                    User Dashboard

                </p>

            </div>

        </a>

        <button
            type="button"
            onclick="closeDashboardMobileSidebar()"
            aria-label="Tutup menu"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

            ✕

        </button>

    </div>

    {{-- Profile --}}
    <article class="mt-7 rounded-3xl border border-violet-500/20 bg-violet-500/10 p-4">

        <div class="flex items-center gap-4">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black">

                U

            </div>

            <div class="min-w-0">

                <h2 class="truncate font-black">

                    User TopUp Game

                </h2>

                <p class="mt-1 truncate text-xs text-gray-400">

                    user@example.com

                </p>

                <span class="mt-2 inline-flex rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-bold text-yellow-400">

                    Regular User

                </span>

            </div>

        </div>

    </article>

    {{-- Menu --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Main Menu

        </p>

        <a
            href="{{ route('dashboard.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.index')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                📊
            </span>

            Dashboard

        </a>

        <a
            href="{{ route('games.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5">

            <span class="text-xl">
                🎮
            </span>

            Top Up Game

        </a>

        <a
            href="{{ route('dashboard.transactions') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.transactions')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🧾
            </span>

            Riwayat Transaksi

        </a>

        <a
            href="{{ route('promo.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5">

            <span class="text-xl">
                🎁
            </span>

            Promo & Event

        </a>

        <a
            href="{{ route('transaction.check') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5">

            <span class="text-xl">
                🔍
            </span>

            Cek Transaksi

        </a>

    </nav>

    {{-- Account --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Account

        </p>

        <a
            href="{{ route('dashboard.profile') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('dashboard.profile')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                👤
            </span>

            Profile Saya

        </a>

        <form
            method="POST"
            action="{{ route('logout') }}">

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

    </nav>

    {{-- Membership --}}
    <article class="mt-7 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

        <div class="text-2xl">
            ⭐
        </div>

        <h2 class="mt-3 font-black text-yellow-300">
            Upgrade Member
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-gray-300">
            Dapatkan harga khusus dan promo eksklusif.
        </p>

        <button
            type="button"
            onclick="showToast('info', 'Upgrade member akan tersedia setelah backend terhubung.')"
            class="mt-4 w-full rounded-2xl bg-yellow-500 px-4 py-3 text-sm font-bold text-black transition hover:bg-yellow-600">

            Upgrade Sekarang

        </button>

    </article>

</aside>
