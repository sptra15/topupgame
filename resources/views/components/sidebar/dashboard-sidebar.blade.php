<aside class="hidden min-h-screen w-72 shrink-0 border-r border-white/10 bg-slate-950 lg:block">

    <div class="sticky top-0 flex h-screen flex-col overflow-y-auto p-5">

        {{-- Brand --}}
        <a
            href="{{ route('home') }}"
            class="flex items-center gap-3">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 text-sm font-black shadow-lg shadow-violet-500/20">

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

        {{-- Menu --}}
        <nav class="mt-8 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Main Menu

            </p>

            <a
                href="{{ route('dashboard.index') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.index')
                        ? 'bg-violet-600 text-white'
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
                        ? 'bg-violet-600 text-white'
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

        {{-- Account --}}
        <nav class="mt-8 space-y-2">

            <p class="mb-3 px-3 text-xs font-bold uppercase tracking-widest text-gray-500">

                Account

            </p>

            <a
                href="{{ route('dashboard.profile') }}"
                class="flex items-center gap-4 rounded-2xl px-4 py-3.5 font-semibold transition
                    {{ request()->routeIs('dashboard.profile')
                        ? 'bg-violet-600 text-white'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">

                <span class="text-xl">
                    👤
                </span>

                Profile Saya

            </a>

            <button
                type="button"
                onclick="showToast('info', 'Pengaturan notifikasi akan tersedia setelah backend terhubung.')"
                class="flex w-full items-center gap-4 rounded-2xl px-4 py-3.5 text-left font-semibold text-gray-400 transition hover:bg-white/5 hover:text-white">

                <span class="text-xl">
                    🔔
                </span>

                Notifikasi

            </button>

        </nav>

        {{-- Upgrade --}}
        <article class="mt-auto rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

            <div class="text-2xl">
                ⭐
            </div>

            <h2 class="mt-3 font-black text-yellow-300">
                Upgrade Member
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-300">
                Nikmati harga khusus dan promo eksklusif.
            </p>

            <button
                type="button"
                onclick="showToast('info', 'Upgrade member akan dihubungkan pada tahap backend.')"
                class="mt-4 w-full rounded-2xl bg-yellow-500 px-4 py-3 text-sm font-bold text-black transition hover:bg-yellow-600">

                Upgrade Sekarang

            </button>

        </article>

    </div>

</aside>
