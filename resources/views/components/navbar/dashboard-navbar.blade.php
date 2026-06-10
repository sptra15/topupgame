@php
    $authUser =
        auth()->user();

    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        ) ?? false;

    $isMember =
        $authUser
        && method_exists(
            $authUser,
            'isMemberActive'
        )
            ? $authUser->isMemberActive()
            : (
                $authUser?->hasRole(
                    'member'
                ) ?? false
            );

    $roleLabel =
        match (true) {
            $isSuperAdmin =>
                'Super Admin Preview',

            $isMember =>
                'Member',

            default =>
                'Regular User',
        };

    $roleClass =
        match (true) {
            $isSuperAdmin =>
                'text-violet-300',

            $isMember =>
                'text-yellow-300',

            default =>
                'text-gray-500',
        };

    $userName =
        trim(
            (string) (
                $authUser?->name
                ?? 'User'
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
            : 'U';
@endphp

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">

    <nav class="flex h-18 min-w-0 items-center justify-between gap-3 px-4 py-3 sm:px-5 lg:px-6 xl:px-8">

        {{-- =====================================================
            LEFT
        ====================================================== --}}
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                onclick="openDashboardMobileSidebar()"
                aria-label="Buka menu dashboard"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 lg:hidden">

                ☰

            </button>

            <div class="min-w-0">

                <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-500 sm:text-xs">

                    Customer Dashboard

                </p>

                <h1 class="truncate text-base font-black sm:text-lg">

                    Selamat Datang, {{ $userName }} 👋

                </h1>

            </div>

        </div>

        {{-- =====================================================
            RIGHT
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2">

            <a
                href="{{ route('home') }}"
                aria-label="Buka homepage"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 min-[400px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🏠

            </a>

            <a
                href="{{ route('dashboard.notifications') }}"
                aria-label="Buka notifikasi"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 min-[360px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🔔

            </a>

            {{-- Profile Dropdown --}}
            <div class="relative">

                <button
                    type="button"
                    onclick="toggleDropdown('dashboardProfileDropdown')"
                    class="dropdown-trigger flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:border-violet-500/30 hover:bg-white/10 sm:rounded-2xl sm:p-2 sm:pr-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-xs font-black sm:h-10 sm:w-10 sm:text-sm">

                        {{ $userInitials }}

                    </div>

                    <div class="hidden min-w-0 text-left md:block">

                        <p class="max-w-36 truncate text-sm font-black">

                            {{ $userName }}

                        </p>

                        <p class="max-w-36 truncate text-xs {{ $roleClass }}">

                            {{ $roleLabel }}

                        </p>

                    </div>

                    <span class="hidden text-xs text-gray-400 md:block">

                        ▼

                    </span>

                </button>

                <div
                    id="dashboardProfileDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-sm font-black">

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

                        <p class="mt-3 text-xs font-bold {{ $roleClass }}">

                            {{ $roleLabel }}

                        </p>

                    </div>

                    <div class="mt-2 space-y-1">

                        <a
                            href="{{ route('home') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🏠
                            </span>

                            Homepage

                        </a>

                        <a
                            href="{{ route('dashboard.profile') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                👤
                            </span>

                            Profile Saya

                        </a>

                        <a
                            href="{{ route('dashboard.transactions') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🧾
                            </span>

                            Riwayat Transaksi

                        </a>

                        <a
                            href="{{ route('dashboard.settings') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                ⚙️
                            </span>

                            Pengaturan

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
