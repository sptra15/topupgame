@php
    /**
     * User yang sedang login.
     */
    $authUser =
        auth()->user();

    /**
     * Hitung notifikasi belum dibaca satu kali saja agar query database
     * tidak dijalankan berulang kali pada bagian navbar.
     */
    $unreadNotificationCount =
        $authUser
            ? $authUser
                ->unreadNotifications()
                ->count()
            : 0;

    /**
     * Batasi tulisan badge agar navbar tetap rapi jika jumlah
     * notifikasi sangat banyak.
     */
    $unreadNotificationLabel =
        $unreadNotificationCount
        >
        99
            ? '99+'
            : (string) $unreadNotificationCount;

    /**
     * Super admin boleh membuka customer dashboard sebagai mode preview.
     */
    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        )
        ??
        false;

    /**
     * Status member diperiksa menggunakan method model User.
     *
     * Fallback role member tetap dipertahankan agar navbar tidak error
     * jika method belum tersedia pada kondisi tertentu.
     */
    $isMember =
        $authUser
        &&
        method_exists(
            $authUser,
            'isMemberActive'
        )
            ? $authUser->isMemberActive()
            : (
                $authUser?->hasRole(
                    'member'
                )
                ??
                false
            );

    /**
     * Label role pada navbar.
     */
    $roleLabel =
        match (true) {
            $isSuperAdmin =>
                'Super Admin Preview',

            $isMember =>
                'Member',

            default =>
                'Regular User',
        };

    /**
     * Warna label role.
     */
    $roleClass =
        match (true) {
            $isSuperAdmin =>
                'text-violet-300',

            $isMember =>
                'text-yellow-300',

            default =>
                'text-gray-500',
        };

    /**
     * Nama user untuk sapaan navbar.
     */
    $userName =
        trim(
            (string) (
                $authUser?->name
                ??
                'User'
            )
        );

    /**
     * Gunakan method model jika tersedia.
     */
    $userInitials =
        $authUser
        &&
        method_exists(
            $authUser,
            'initials'
        )
            ? $authUser->initials()
            : collect(
                preg_split(
                    '/\s+/',
                    $userName
                )
                ?:
                []
            )
                ->filter()
                ->take(
                    2
                )
                ->map(
                    fn (
                        string $word
                    ): string =>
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
        $userInitials
        !==
        ''
            ? $userInitials
            : 'U';

    /**
     * URL avatar user.
     *
     * Jika avatar belum tersedia, gunakan inisial.
     */
    $avatarUrl =
        $authUser
        &&
        method_exists(
            $authUser,
            'avatarUrl'
        )
            ? $authUser->avatarUrl()
            : null;
@endphp

<header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl">

    <nav class="flex h-18 min-w-0 items-center justify-between gap-3 px-4 py-3 sm:px-5 lg:px-6 xl:px-8">

        {{-- =====================================================
            LEFT AREA
        ====================================================== --}}
        <div class="flex min-w-0 items-center gap-3">

            {{-- =================================================
                MOBILE SIDEBAR BUTTON
            ================================================== --}}
            <button
                type="button"
                onclick="openDashboardMobileSidebar()"
                aria-label="Buka menu dashboard"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 lg:hidden">

                ☰

            </button>

            {{-- =================================================
                GREETING
            ================================================== --}}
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
            RIGHT AREA
        ====================================================== --}}
        <div class="flex shrink-0 items-center gap-2">

            {{-- =================================================
                HOMEPAGE BUTTON
            ================================================== --}}
            <a
                href="{{ route('home') }}"
                aria-label="Buka homepage"
                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 min-[400px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                🏠

            </a>

            {{-- =================================================
                NOTIFICATION BUTTON
            ================================================== --}}
            <a
                href="{{ route('dashboard.notifications') }}"
                aria-label="Buka notifikasi"
                class="relative hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-lg transition hover:border-violet-500/30 hover:bg-white/10 min-[360px]:flex sm:h-11 sm:w-11 sm:rounded-2xl">

                <span>
                    🔔
                </span>

                @if (
                    $unreadNotificationCount
                    >
                    0
                )

                    <span class="absolute -right-2 -top-2 flex min-h-5 min-w-5 items-center justify-center rounded-full border-2 border-slate-950 bg-red-500 px-1 text-[9px] font-black leading-none text-white shadow-lg shadow-red-950/40">

                        {{ $unreadNotificationLabel }}

                    </span>

                @endif

            </a>

            {{-- =================================================
                PROFILE DROPDOWN
            ================================================== --}}
            <div class="relative">

                {{-- =============================================
                    PROFILE BUTTON
                ============================================== --}}
                <button
                    type="button"
                    onclick="toggleDropdown('dashboardProfileDropdown')"
                    class="dropdown-trigger flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 p-1.5 pr-2 transition hover:border-violet-500/30 hover:bg-white/10 sm:rounded-2xl sm:p-2 sm:pr-3">

                    {{-- =========================================
                        AVATAR
                    ========================================== --}}
                    @if ($avatarUrl)

                        <img
                            src="{{ $avatarUrl }}"
                            alt="Avatar {{ $userName }}"
                            class="h-9 w-9 shrink-0 rounded-xl object-cover sm:h-10 sm:w-10">

                    @else

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-xs font-black sm:h-10 sm:w-10 sm:text-sm">

                            {{ $userInitials }}

                        </div>

                    @endif

                    {{-- =========================================
                        USER SUMMARY
                    ========================================== --}}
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

                {{-- =============================================
                    DROPDOWN MENU
                ============================================== --}}
                <div
                    id="dashboardProfileDropdown"
                    class="absolute right-0 top-full mt-3 hidden w-[calc(100vw-2rem)] max-w-xs overflow-hidden rounded-3xl border border-white/10 bg-slate-900 p-3 shadow-2xl animate-dropdown">

                    {{-- =========================================
                        PROFILE SUMMARY
                    ========================================== --}}
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex items-center gap-3">

                            @if ($avatarUrl)

                                <img
                                    src="{{ $avatarUrl }}"
                                    alt="Avatar {{ $userName }}"
                                    class="h-11 w-11 shrink-0 rounded-xl object-cover">

                            @else

                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-sm font-black">

                                    {{ $userInitials }}

                                </div>

                            @endif

                            <div class="min-w-0">

                                <p class="truncate font-black">

                                    {{ $userName }}

                                </p>

                                <p class="mt-1 truncate text-xs text-gray-400">

                                    {{ $authUser?->email }}

                                </p>

                            </div>

                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">

                            <p class="text-xs font-bold {{ $roleClass }}">

                                {{ $roleLabel }}

                            </p>

                            @if (
                                $unreadNotificationCount
                                >
                                0
                            )

                                <span class="rounded-full border border-red-500/20 bg-red-500/10 px-2.5 py-1 text-[10px] font-black text-red-300">

                                    {{ $unreadNotificationLabel }}
                                    notifikasi baru

                                </span>

                            @endif

                        </div>

                    </div>

                    {{-- =========================================
                        DROPDOWN LINKS
                    ========================================== --}}
                    <div class="mt-2 space-y-1">

                        <a
                            href="{{ route('home') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🏠
                            </span>

                            <span class="min-w-0 flex-1">
                                Homepage
                            </span>

                        </a>

                        <a
                            href="{{ route('dashboard.profile') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                👤
                            </span>

                            <span class="min-w-0 flex-1">
                                Profile Saya
                            </span>

                        </a>

                        <a
                            href="{{ route('dashboard.transactions') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🧾
                            </span>

                            <span class="min-w-0 flex-1">
                                Riwayat Transaksi
                            </span>

                        </a>

                        {{-- =====================================
                            NOTIFICATION LINK WITH BADGE
                        ====================================== --}}
                        <a
                            href="{{ route('dashboard.notifications') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                🔔
                            </span>

                            <span class="min-w-0 flex-1">
                                Notifikasi
                            </span>

                            @if (
                                $unreadNotificationCount
                                >
                                0
                            )

                                <span class="rounded-full border border-red-500/20 bg-red-500/10 px-2 py-1 text-[10px] font-black text-red-300">

                                    {{ $unreadNotificationLabel }}

                                </span>

                            @endif

                        </a>

                        <a
                            href="{{ route('dashboard.settings') }}"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-200 transition hover:bg-white/5 hover:text-white">

                            <span>
                                ⚙️
                            </span>

                            <span class="min-w-0 flex-1">
                                Pengaturan
                            </span>

                        </a>

                    </div>

                    {{-- =========================================
                        LOGOUT
                    ========================================== --}}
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

                            <span>
                                Logout
                            </span>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </nav>

</header>
