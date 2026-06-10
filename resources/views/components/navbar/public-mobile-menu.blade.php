@php
    $authUser =
        auth()->user();

    $isSuperAdmin =
        $authUser?->hasRole(
            'super_admin'
        ) ?? false;

    $isAdmin =
        $authUser?->hasRole(
            'admin'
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

    $canOpenCustomerDashboard =
        $authUser?->hasAnyRole([
            'user',
            'member',
            'super_admin',
        ]) ?? false;

    $roleLabel =
        match (true) {
            $isSuperAdmin =>
                'Super Admin',

            $isAdmin =>
                'Administrator',

            $isMember =>
                'Member',

            default =>
                'Regular User',
        };

    $roleClass =
        match (true) {
            $isSuperAdmin =>
                'border-violet-500/20 bg-violet-500/10 text-violet-300',

            $isAdmin =>
                'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

            $isMember =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

            default =>
                'border-white/10 bg-white/5 text-gray-300',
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

        <x-ui.brand
            :compact="true"
        />

        <button
            type="button"
            onclick="closePublicMobileMenu()"
            aria-label="Tutup menu"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/5 transition hover:bg-white/10">

            ✕

        </button>

    </div>

    {{-- =====================================================
        ACCOUNT CARD
    ====================================================== --}}
    <article class="mt-7 rounded-3xl border border-white/10 bg-white/5 p-4">

        @auth

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-600 text-lg font-black">

                    {{ $userInitials }}

                </div>

                <div class="min-w-0">

                    <h3 class="truncate font-black">

                        {{ $userName }}

                    </h3>

                    <p class="mt-1 truncate text-xs text-gray-400">

                        {{ $authUser?->email }}

                    </p>

                    <span class="mt-2 inline-flex rounded-full border px-3 py-1 text-[10px] font-bold {{ $roleClass }}">

                        {{ $roleLabel }}

                    </span>

                </div>

            </div>

            <a
                href="{{ route('panel') }}"
                onclick="closePublicMobileMenu()"
                class="mt-4 flex w-full items-center justify-center gap-2 rounded-2xl bg-violet-600 px-4 py-3 text-sm font-black text-white transition hover:bg-violet-700">

                📊 Buka Panel

            </a>

        @else

            <h3 class="font-black">

                Selamat Datang 👋

            </h3>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">

                Login untuk melihat riwayat transaksi, mengakses voucher, dan menggunakan benefit member.

            </p>

            <div class="mt-4 grid grid-cols-2 gap-3">

                <a
                    href="{{ route('login') }}"
                    onclick="closePublicMobileMenu()"
                    class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-bold transition hover:bg-white/10">

                    Login

                </a>

                <a
                    href="{{ route('register') }}"
                    onclick="closePublicMobileMenu()"
                    class="rounded-2xl bg-violet-600 px-4 py-3 text-center text-sm font-black text-white transition hover:bg-violet-700">

                    Register

                </a>

            </div>

        @endauth

    </article>

    {{-- =====================================================
        MAIN MENU
    ====================================================== --}}
    <nav class="mt-7 space-y-2">

        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

            Main Menu

        </p>

        <a
            href="{{ route('home') }}"
            onclick="closePublicMobileMenu()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('home')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                🏠
            </span>

            Home

        </a>

        <a
            href="{{ route('games.index') }}"
            onclick="closePublicMobileMenu()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('games.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                🎮
            </span>

            Games

        </a>

        <a
            href="{{ route('promo.index') }}"
            onclick="closePublicMobileMenu()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('promo.*')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                🎁
            </span>

            Promo

        </a>

        <a
            href="{{ route('transaction.check') }}"
            onclick="closePublicMobileMenu()"
            class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold transition
                {{ request()->routeIs('transaction.check')
                    ? 'bg-violet-600 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

            <span class="text-xl">
                🔍
            </span>

            Cek Transaksi

        </a>

    </nav>

    {{-- =====================================================
        CUSTOMER MENU
    ====================================================== --}}
    @auth

        @if ($canOpenCustomerDashboard)

            <nav class="mt-7 space-y-2">

                <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                    Customer Account

                </p>

                <a
                    href="{{ route('dashboard.index') }}"
                    onclick="closePublicMobileMenu()"
                    class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5 hover:text-white">

                    <span class="text-xl">
                        📊
                    </span>

                    Dashboard Customer

                </a>

                <a
                    href="{{ route('dashboard.transactions') }}"
                    onclick="closePublicMobileMenu()"
                    class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5 hover:text-white">

                    <span class="text-xl">
                        🧾
                    </span>

                    Riwayat Transaksi

                </a>

                <a
                    href="{{ route('dashboard.profile') }}"
                    onclick="closePublicMobileMenu()"
                    class="flex items-center gap-4 rounded-2xl px-4 py-4 font-semibold text-gray-300 transition hover:bg-white/5 hover:text-white">

                    <span class="text-xl">
                        👤
                    </span>

                    Profile Saya

                </a>

            </nav>

        @endif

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

    @endauth

    {{-- =====================================================
        HELP CARD
    ====================================================== --}}
    <article class="mt-7 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

        <div class="text-2xl">
            💬
        </div>

        <h3 class="mt-3 font-black text-cyan-300">

            Butuh Bantuan?

        </h3>

        <p class="mt-2 text-sm leading-relaxed text-gray-300">

            Hubungi customer service apabila mengalami kendala ketika melakukan top up.

        </p>

        <button
            type="button"
            onclick="showToast('info', 'Customer service akan dihubungkan pada tahap pengembangan berikutnya.')"
            class="mt-4 w-full rounded-2xl bg-cyan-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-cyan-700">

            Hubungi Support

        </button>

    </article>

</aside>
