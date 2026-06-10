<footer class="border-t border-white/10 bg-slate-950/90">

    <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">

        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 xl:grid-cols-4">

            {{-- =================================================
                BRAND
            ================================================== --}}
            <div>

                <x-ui.brand
                    subtitle="Instant Game Top Up"
                />

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-gray-400">

                    Platform top up game online yang membantu customer
                    membeli item game dengan proses cepat, aman, dan praktis.

                </p>

                <div class="mt-5 flex flex-wrap gap-2">

                    <span class="app-badge app-badge-green">
                        ⚡ Proses Cepat
                    </span>

                    <span class="app-badge app-badge-cyan">
                        🔒 Pembayaran Aman
                    </span>

                </div>

            </div>

            {{-- =================================================
                CUSTOMER LINKS
            ================================================== --}}
            <div>

                <h2 class="text-sm font-black uppercase tracking-widest text-gray-300">

                    Customer Menu

                </h2>

                <nav class="mt-5 space-y-3">

                    <a
                        href="{{ route('games.index') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-300">

                        Semua Game

                    </a>

                    <a
                        href="{{ route('promo.index') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-300">

                        Promo & Event

                    </a>

                    <a
                        href="{{ route('transaction.check') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-300">

                        Cek Transaksi

                    </a>

                    <a
                        href="{{ route('news') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-300">

                        Blog & News

                    </a>

                </nav>

            </div>

            {{-- =================================================
                ACCOUNT LINKS
            ================================================== --}}
            <div>

                <h2 class="text-sm font-black uppercase tracking-widest text-gray-300">

                    Account

                </h2>

                <nav class="mt-5 space-y-3">

                    @guest

                        <a
                            href="{{ route('login') }}"
                            class="block text-sm text-gray-400 transition hover:text-violet-300">

                            Login

                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="block text-sm text-gray-400 transition hover:text-violet-300">

                            Register

                        </a>

                    @else

                        <a
                            href="{{ route('panel') }}"
                            class="block text-sm text-gray-400 transition hover:text-violet-300">

                            Buka Panel

                        </a>

                    @endguest

                    <a
                        href="{{ route('transaction.check') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-300">

                        Bantuan Transaksi

                    </a>

                    <button
                        type="button"
                        onclick="showToast(
                            'info',
                            'Customer service akan dihubungkan pada tahap backend berikutnya.'
                        )"
                        class="block text-left text-sm text-gray-400 transition hover:text-violet-300">

                        Hubungi Support

                    </button>

                </nav>

            </div>

            {{-- =================================================
                INFORMATION CARD
            ================================================== --}}
            <div>

                <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                    <div class="text-2xl">
                        🎮
                    </div>

                    <h2 class="mt-4 text-lg font-black text-white">

                        Top Up Tanpa Akun

                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-gray-300">

                        Guest tetap dapat memilih game dan membuat transaksi
                        tanpa melakukan registrasi terlebih dahulu.

                    </p>

                    <a
                        href="{{ route('games.index') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-2xl bg-violet-600 px-4 py-3 text-sm font-black text-white transition hover:bg-violet-700">

                        Mulai Top Up →

                    </a>

                </article>

            </div>

        </div>

        {{-- =====================================================
            BOTTOM
        ====================================================== --}}
        <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between">

            <p>

                © {{ date('Y') }} IBAYSTORE. All rights reserved.

            </p>

            <p>

                Secure • Fast • Automatic

            </p>

        </div>

    </div>

</footer>
