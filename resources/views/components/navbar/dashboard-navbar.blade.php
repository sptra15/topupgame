<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">

    <nav class="flex h-18 min-w-0 items-center justify-between gap-3 px-4 py-3 sm:px-5 lg:px-6 xl:px-8">

        {{-- Left --}}
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                onclick="openDashboardMobileSidebar()"
                aria-label="Buka menu dashboard"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 lg:hidden">

                ☰

            </button>

            <div class="min-w-0">

                <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-500 sm:text-xs">

                    User Dashboard

                </p>

                <h1 class="truncate text-base font-black sm:text-lg">

                    Selamat Datang, User 👋

                </h1>

            </div>

        </div>

        {{-- Right --}}
        <div class="flex shrink-0 items-center gap-2">

            <a
                href="{{ route('home') }}"
                aria-label="Buka homepage"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 min-[400px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🏠

            </a>

            <button
                type="button"
                onclick="showToast('info', 'Notifikasi user akan tersedia setelah backend terhubung.')"
                aria-label="Buka notifikasi"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 min-[360px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🔔

            </button>

            {{-- Profile Dropdown --}}
            <div class="relative">

                <button
                    type="button"
                    onclick="toggleDropdown('dashboardProfileDropdown')"
                    class="dropdown-trigger flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:bg-white/10 sm:rounded-2xl sm:p-2 sm:pr-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-xs font-black sm:h-10 sm:w-10 sm:text-sm">

                        U

                    </div>

                    <div class="hidden min-w-0 text-left md:block">

                        <p class="max-w-32 truncate text-sm font-black">

                            User TopUp Game

                        </p>

                        <p class="text-xs text-gray-500">

                            Regular User

                        </p>

                    </div>

                    <span class="hidden text-xs text-gray-400 md:block">

                        ▼

                    </span>

                </button>

                <div
                    id="dashboardProfileDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                    <div class="rounded-2xl bg-white/5 p-4">

                        <p class="truncate font-black">

                            User TopUp Game

                        </p>

                        <p class="mt-1 truncate text-xs text-gray-400">

                            user@example.com

                        </p>

                    </div>

                    <div class="mt-2 space-y-1">

                        <a
                            href="{{ route('home') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition hover:bg-white/5">

                            <span>
                                🏠
                            </span>

                            Homepage

                        </a>

                        <a
                            href="{{ route('dashboard.profile') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition hover:bg-white/5">

                            <span>
                                👤
                            </span>

                            Profile Saya

                        </a>

                        <a
                            href="{{ route('dashboard.transactions') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition hover:bg-white/5">

                            <span>
                                🧾
                            </span>

                            Riwayat Transaksi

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

        </div>

    </nav>

</header>