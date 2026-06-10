@php
    $authUser =
        auth()->user();

    $userName =
        trim(
            (string) (
                $authUser?->name
                ?? 'Super Admin'
            )
        );

    $userInitials =
        collect(
            preg_split(
                '/\s+/',
                $userName
            ) ?: []
        )
            ->filter()
            ->take(2)
            ->map(
                fn (string $word): string =>
                    strtoupper(
                        substr(
                            $word,
                            0,
                            1
                        )
                    )
            )
            ->implode('');

    $userInitials =
        $userInitials !== ''
            ? $userInitials
            : 'SA';
@endphp

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">

    <nav class="flex min-h-20 items-center justify-between gap-4 px-4 py-3 sm:px-5 lg:px-7">

        {{-- =====================================================
            LEFT
        ====================================================== --}}
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                @click="openMobileSidebar()"
                aria-label="Buka sidebar super admin"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 lg:hidden">

                ☰

            </button>

            <div class="min-w-0">

                <p class="text-[10px] font-bold uppercase tracking-widest text-violet-400 sm:text-xs">

                    Super Admin Panel

                </p>

                <h2 class="mt-1 truncate text-sm font-black sm:text-base">

                    System Control Center

                </h2>

            </div>

        </div>

        {{-- =====================================================
            RIGHT
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-3">

            {{-- View Website --}}
            <a
                href="{{ route('home') }}"
                target="_blank"
                class="hidden rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold text-gray-300 transition hover:border-violet-500/30 hover:bg-white/10 hover:text-white sm:inline-flex">

                🌐 View Website

            </a>

            {{-- User Dashboard Preview --}}
            <a
                href="{{ route('dashboard.index') }}"
                class="hidden rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20 xl:inline-flex">

                👤 User Preview

            </a>

            {{-- System Health --}}
            <a
                href="{{ route('superadmin.system-health.index') }}"
                class="hidden items-center gap-2 rounded-xl border border-green-500/20 bg-green-500/10 px-4 py-3 text-xs font-bold text-green-300 transition hover:bg-green-500/20 md:flex">

                <span class="h-2 w-2 rounded-full bg-green-400">
                </span>

                System Health

            </a>

            {{-- Notifications --}}
            <button
                type="button"
                onclick="showToast('info', 'Notification center super admin akan dihubungkan pada tahap backend berikutnya.')"
                aria-label="Notifikasi super admin"
                class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 transition hover:border-violet-500/30 hover:bg-white/10">

                🔔

                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-red-500">
                </span>

            </button>

            {{-- =================================================
                PROFILE DROPDOWN
            ================================================== --}}
            <div class="relative">

                <button
                    type="button"
                    onclick="toggleDropdown('superadminProfileDropdown')"
                    aria-label="Buka profil super admin"
                    class="dropdown-trigger flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:border-violet-500/30 hover:bg-white/10 sm:p-2 sm:pr-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-xs font-black text-violet-300 sm:h-10 sm:w-10 sm:text-sm">

                        {{ $userInitials }}

                    </div>

                    <div class="hidden min-w-0 text-left lg:block">

                        <p class="max-w-36 truncate text-sm font-black">

                            {{ $userName }}

                        </p>

                        <p class="max-w-36 truncate text-xs text-violet-300">

                            Full System Access

                        </p>

                    </div>

                    <span class="hidden text-xs text-gray-400 lg:block">

                        ▼

                    </span>

                </button>

                <div
                    id="superadminProfileDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-500/20 text-sm font-black text-violet-300">

                                {{ $userInitials }}

                            </div>

                            <div class="min-w-0">

                                <p class="truncate font-black">

                                    {{ $userName }}

                                </p>

                                <p class="mt-1 truncate text-xs text-gray-400">

                                    {{ $authUser?->email }}

                                </p>

                            </div>

                        </div>

                        <span class="mt-3 inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-[10px] font-bold text-violet-300">

                            Super Administrator

                        </span>

                    </div>

                    <div class="mt-2 space-y-1">

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🧰
                            </span>

                            Admin Panel

                        </a>

                        <a
                            href="{{ route('dashboard.index') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-cyan-300 transition hover:bg-cyan-500/10">

                            <span>
                                👤
                            </span>

                            User Dashboard Preview

                        </a>

                        <a
                            href="{{ route('superadmin.integrations.index') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🔌
                            </span>

                            API Integrations

                        </a>

                        <a
                            href="{{ route('superadmin.system-settings.index') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                ⚙️
                            </span>

                            System Settings

                        </a>

                    </div>

                    <div class="my-2 border-t border-white/10">
                    </div>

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
