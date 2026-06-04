{{-- =========================================================
    OVERLAY
========================================================== --}}
<div
    id="publicMobileOverlay"
    onclick="closePublicMobileMenu()"
    class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm lg:hidden">
</div>

{{-- =========================================================
    MOBILE SIDEBAR
========================================================== --}}
<aside
    id="publicMobileMenu"
    class="fixed inset-y-0 left-0 z-60 w-[88%] max-w-sm -translate-x-full overflow-y-auto border-r border-white/10 bg-slate-950 p-5 shadow-2xl transition-transform duration-300 lg:hidden">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">

        <a
            href="{{ route('home') }}"
            class="flex min-w-0 items-center gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 font-black">

                TG

            </div>

            <div class="min-w-0">

                <h2 class="truncate text-lg font-black">

                    TOPUP<span class="gradient-text">GAME</span>

                </h2>

                <p class="text-xs text-gray-500">

                    Instant Game Top Up

                </p>

            </div>

        </a>

        <button
            type="button"
            onclick="closePublicMobileMenu()"
            aria-label="Tutup menu"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

            ✕

        </button>

    </div>

    {{-- Account --}}
    <div class="mt-7 rounded-3xl border border-white/10 bg-white/5 p-4">

        @auth

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black">

                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}

                </div>

                <div class="min-w-0">

                    <h3 class="truncate font-black">

                        {{ auth()->user()->name ?? 'User' }}

                    </h3>

                    <p class="mt-1 truncate text-xs text-gray-400">

                        {{ auth()->user()->email ?? 'user@example.com' }}

                    </p>

                </div>

            </div>

            <a
                href="{{ route('dashboard.index') }}"
                class="mt-4 flex w-full items-center justify-center rounded-2xl bg-violet-600 px-4 py-3 text-sm font-bold transition hover:bg-violet-700">

                Buka Dashboard

            </a>

        @else

            <h3 class="font-black">

                Selamat Datang 👋

            </h3>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">

                Login untuk melihat riwayat transaksi dan mengakses fitur member.

            </p>

            <div class="mt-4 grid grid-cols-2 gap-3">

                <a
                    href="{{ route('login') }}"
                    class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-bold transition hover:bg-white/10">

                    Login

                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-2xl bg-violet-600 px-4 py-3 text-center text-sm font-bold transition hover:bg-violet-700">

                    Register

                </a>

            </div>

        @endauth

    </div>

    {{-- Navigation --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Main Menu

        </p>

        <a
            href="{{ route('home') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('home')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🏠
            </span>

            Home

        </a>

        <a
            href="{{ route('games.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('games.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🎮
            </span>

            Games

        </a>

        <a
            href="{{ route('promo.index') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('promo.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🎁
            </span>

            Promo

        </a>

        <a
            href="{{ route('transaction.check') }}"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('transaction.check')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5' }}">

            <span class="text-xl">
                🔍
            </span>

            Cek Transaksi

        </a>

    </nav>

    {{-- User Menu --}}
    @auth

        <nav class="mt-7 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Account

            </p>

            <a
                href="{{ route('dashboard.transactions') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5">

                <span class="text-xl">
                    🧾
                </span>

                Riwayat Transaksi

            </a>

            <a
                href="{{ route('dashboard.profile') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5">

                <span class="text-xl">
                    👤
                </span>

                Profile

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

    @endauth

    {{-- Help --}}
    <div class="mt-7 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

        <div class="text-2xl">
            💬
        </div>

        <h3 class="mt-3 font-black text-cyan-400">

            Butuh Bantuan?

        </h3>

        <p class="mt-2 text-sm leading-relaxed text-gray-300">

            Hubungi customer service jika mengalami kendala saat top up.

        </p>

        <button
            type="button"
            onclick="showToast('info', 'Fitur customer service akan segera tersedia.')"
            class="mt-4 w-full rounded-2xl bg-cyan-600 px-4 py-3 text-sm font-bold transition hover:bg-cyan-700">

            Hubungi Support

        </button>

    </div>

</aside>
