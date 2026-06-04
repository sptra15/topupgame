<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/85 backdrop-blur-xl">

    <nav class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">

        {{-- =====================================================
            BRAND
        ====================================================== --}}
        <a
            href="{{ route('home') }}"
            class="flex min-w-0 items-center gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 text-lg font-black shadow-lg shadow-violet-500/20">

                TG

            </div>

            <div class="hidden min-w-0 sm:block">

                <h1 class="truncate text-lg font-black">

                    TOPUP<span class="gradient-text">GAME</span>

                </h1>

                <p class="text-xs text-gray-500">

                    Instant Game Top Up

                </p>

            </div>

        </a>

        {{-- =====================================================
            DESKTOP MENU
        ====================================================== --}}
        <div class="hidden items-center gap-2 lg:flex">

            <a
                href="{{ route('home') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('home')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Home

            </a>

            <a
                href="{{ route('games.index') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('games.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Games

            </a>

            <a
                href="{{ route('promo.index') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('promo.*')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Promo

            </a>

            <a
                href="{{ route('transaction.check') }}"
                class="rounded-2xl px-4 py-3 text-sm font-semibold transition
                    {{ request()->routeIs('transaction.check')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

                Cek Transaksi

            </a>

        </div>

        {{-- =====================================================
            RIGHT ACTION
        ====================================================== --}}
        <div class="flex items-center gap-2 sm:gap-3">

            {{-- Search --}}
            <a
                href="{{ route('games.index') }}"
                aria-label="Cari game"
                class="hidden h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 sm:flex">

                🔍

            </a>

            {{-- Guest Mode --}}
            @guest

                <a
                    href="{{ route('login') }}"
                    class="hidden rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10 sm:inline-flex">

                    Login

                </a>

                <a
                    href="{{ route('register') }}"
                    class="hidden rounded-2xl bg-violet-600 px-4 py-3 text-sm font-bold transition hover:bg-violet-700 sm:inline-flex">

                    Register

                </a>

            @endguest

            {{-- Logged In Mode --}}
            @auth

                <div class="relative">

                    <button
                        type="button"
                        onclick="toggleDropdown('publicProfileDropdown')"
                        class="dropdown-trigger flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-2 pr-3 transition hover:bg-white/10">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-sm font-black">

                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}

                        </div>

                        <div class="hidden min-w-0 text-left md:block">

                            <p class="max-w-32 truncate text-sm font-black">

                                {{ auth()->user()->name ?? 'User' }}

                            </p>

                            <p class="text-xs text-gray-500">

                                User Account

                            </p>

                        </div>

                        <span class="hidden text-xs text-gray-400 md:block">

                            ▼

                        </span>

                    </button>

                    <div
                        id="publicProfileDropdown"
                        class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                        <div class="rounded-2xl bg-white/5 p-4">

                            <p class="truncate font-black">

                                {{ auth()->user()->name ?? 'User' }}

                            </p>

                            <p class="mt-1 truncate text-xs text-gray-400">

                                {{ auth()->user()->email ?? 'user@example.com' }}

                            </p>

                        </div>

                        <div class="mt-2 space-y-1">

                            <a
                                href="{{ route('dashboard.index') }}"
                                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition hover:bg-white/5">

                                <span>
                                    📊
                                </span>

                                Dashboard

                            </a>

                            <a
                                href="{{ route('dashboard.transactions') }}"
                                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition hover:bg-white/5">

                                <span>
                                    🧾
                                </span>

                                Riwayat Transaksi

                            </a>

                            <a
                                href="{{ route('dashboard.profile') }}"
                                class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition hover:bg-white/5">

                                <span>
                                    👤
                                </span>

                                Profile

                            </a>

                        </div>

                        <div class="my-2 border-t border-white/10"></div>

                        <form
                            method="POST"
                            action="{{ route('logout') }}">

                            @csrf

                            <button
                                type="submit"
                                class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-sm font-semibold text-red-400 transition hover:bg-red-500/10">

                                <span>
                                    🚪
                                </span>

                                Logout

                            </button>

                        </form>

                    </div>

                </div>

            @endauth

            {{-- Mobile Hamburger --}}
            <button
                type="button"
                onclick="openPublicMobileMenu()"
                aria-label="Buka menu mobile"
                class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-xl transition hover:bg-white/10 lg:hidden">

                ☰

            </button>

        </div>

    </nav>

</header>
