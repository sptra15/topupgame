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
@endphp

<aside class="hidden min-h-screen w-72 shrink-0 border-r border-white/10 bg-slate-950/90 lg:block">

    <div class="sticky top-0 flex h-screen flex-col overflow-y-auto p-5">

        {{-- =====================================================
            BRAND
        ====================================================== --}}
        <x-ui.brand
            :href="route('home')"
            subtitle="Customer Dashboard"
        />

        {{-- =====================================================
            MAIN MENU
        ====================================================== --}}
        <nav class="mt-8 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Main Menu

            </p>

            <a
                href="{{ route('dashboard.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.index')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    📊
                </span>

                Dashboard

            </a>

            <a
                href="{{ route('games.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white">

                <span class="text-xl">
                    🎮
                </span>

                Top Up Game

            </a>

            <a
                href="{{ route('dashboard.transactions') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.transactions')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🧾
                </span>

                Riwayat Transaksi

            </a>

            <a
                href="{{ route('promo.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white">

                <span class="text-xl">
                    🎁
                </span>

                Promo & Event

            </a>

            <a
                href="{{ route('transaction.check') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white">

                <span class="text-xl">
                    🔍
                </span>

                Cek Transaksi

            </a>

        </nav>

        {{-- =====================================================
            CUSTOMER ACCOUNT
        ====================================================== --}}
        <nav class="mt-8 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Customer Account

            </p>

            <a
                href="{{ route('dashboard.wallet') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.wallet')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    💰
                </span>

                Wallet

            </a>

            <a
                href="{{ route('dashboard.vouchers') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.vouchers')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🎟️
                </span>

                Voucher Saya

            </a>

            <a
                href="{{ route('dashboard.membership') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.membership*')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    💎
                </span>

                Membership

            </a>

            <a
                href="{{ route('dashboard.notifications') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.notifications')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    🔔
                </span>

                Notifikasi

            </a>

            <a
                href="{{ route('dashboard.profile') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.profile')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    👤
                </span>

                Profile Saya

            </a>

            <a
                href="{{ route('dashboard.settings') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.settings')
                        ? 'bg-violet-600 text-white shadow-lg shadow-violet-950/30'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    ⚙️
                </span>

                Pengaturan

            </a>

        </nav>

        {{-- =====================================================
            MEMBERSHIP OR PREVIEW CARD
        ====================================================== --}}
        @if ($isSuperAdmin)

            <article class="mt-auto rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                <div class="text-2xl">
                    👁️
                </div>

                <h2 class="mt-3 font-black text-violet-300">

                    Preview Customer

                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">

                    Anda sedang melihat dashboard customer sebagai super admin.

                </p>

                <a
                    href="{{ route('superadmin.dashboard') }}"
                    class="mt-4 flex w-full items-center justify-center rounded-2xl bg-violet-600 px-4 py-3 text-center text-sm font-black text-white transition hover:bg-violet-700">

                    Kembali ke Super Admin

                </a>

            </article>

        @elseif ($isMember)

            <article class="mt-auto rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                <div class="text-2xl">
                    💎
                </div>

                <h2 class="mt-3 font-black text-yellow-300">

                    Member Aktif

                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">

                    Nikmati harga khusus dan voucher eksklusif member.

                </p>

                <a
                    href="{{ route('dashboard.membership') }}"
                    class="mt-4 flex w-full items-center justify-center rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-4 py-3 text-center text-sm font-black text-yellow-300 transition hover:bg-yellow-500/20">

                    Lihat Membership

                </a>

            </article>

        @else

            <article class="mt-auto rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                <div class="text-2xl">
                    ⭐
                </div>

                <h2 class="mt-3 font-black text-yellow-300">

                    Upgrade Member

                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">

                    Nikmati harga khusus dan promo eksklusif member.

                </p>

                <a
                    href="{{ route('dashboard.membership') }}"
                    class="mt-4 flex w-full items-center justify-center rounded-2xl bg-yellow-500 px-4 py-3 text-center text-sm font-black text-black transition hover:bg-yellow-600">

                    Upgrade Sekarang

                </a>

            </article>

        @endif

    </div>

</aside>
