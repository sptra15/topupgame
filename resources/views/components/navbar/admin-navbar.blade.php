<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">

    <nav class="flex min-w-0 items-center justify-between gap-3 px-4 py-3 sm:px-5 lg:px-6 xl:px-8">

        {{-- =====================================================
            LEFT
        ====================================================== --}}
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                onclick="openAdminMobileSidebar()"
                aria-label="Buka menu admin"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 lg:hidden">

                ☰

            </button>

            <div class="min-w-0">

                <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-500 sm:text-xs">

                    Admin Panel

                </p>

                <h1 class="truncate text-base font-black sm:text-lg">

                    Operational Dashboard

                </h1>

            </div>

        </div>

        {{-- =====================================================
            RIGHT
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2">

            <a
                href="{{ route('home') }}"
                target="_blank"
                aria-label="Buka website"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 min-[390px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🌐

            </a>

            <button
                type="button"
                onclick="showToast('info', 'Sinkronisasi produk Digiflazz akan tersedia setelah backend terhubung.')"
                aria-label="Sinkronisasi produk"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 min-[430px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🔄

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Notifikasi admin akan tersedia setelah backend terhubung.')"
                aria-label="Notifikasi admin"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:bg-white/10 min-[360px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🔔

            </button>

            {{-- Profile Dropdown --}}
            <div class="relative">

                <button
                    type="button"
                    onclick="toggleDropdown('adminProfileDropdown')"
                    class="dropdown-trigger flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:bg-white/10 sm:rounded-2xl sm:p-2 sm:pr-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-xs font-black sm:h-10 sm:w-10 sm:text-sm">

                        A

                    </div>

                    <div class="hidden min-w-0 text-left md:block">

                        <p class="max-w-32 truncate text-sm font-black">

                            Admin Operator

                        </p>

                        <p class="text-xs text-gray-500">

                            Administrator

                        </p>

                    </div>

                    <span class="hidden text-xs text-gray-400 md:block">

                        ▼

                    </span>

                </button>

                <div
                    id="adminProfileDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                    <div class="rounded-2xl bg-white/5 p-4">

                        <p class="truncate font-black">

                            Admin Operator

                        </p>

                        <p class="mt-1 truncate text-xs text-gray-400">

                            admin@topupgame.com

                        </p>

                        <span class="mt-3 inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-bold text-green-400">

                            Administrator

                        </span>

                    </div>

                    <div class="mt-2 space-y-1">

                        <a
                            href="{{ route('home') }}"
                            target="_blank"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition hover:bg-white/5">

                            <span>
                                🌐
                            </span>

                            Buka Website

                        </a>

                        <button
                            type="button"
                            onclick="showToast('info', 'Profile admin akan dihubungkan pada tahap backend.')"
                            class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-sm font-semibold transition hover:bg-white/5">

                            <span>
                                👤
                            </span>

                            Profile Admin

                        </button>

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
