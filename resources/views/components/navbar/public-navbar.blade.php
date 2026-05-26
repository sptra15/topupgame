<nav class="sticky top-0 z-50 bg-slate-900/80 backdrop-blur-lg border-b border-white/10">

    <div class="max-w-7xl mx-auto px-4">

        <div class="h-16 flex items-center justify-between">

            {{-- Logo --}}
            <a href="/"
                class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-2xl bg-violet-600 flex items-center justify-center font-bold">
                    TG
                </div>

                <div>

                    <h1 class="font-bold text-lg">
                        TopUp Game
                    </h1>

                </div>

            </a>

            {{-- Menu --}}
            <div class="hidden lg:flex items-center gap-8">

                <a href="/" class="hover:text-violet-400">
                    Home
                </a>

                <a href="/games" class="hover:text-violet-400">
                    Semua Game
                </a>

                <a href="/promo" class="hover:text-violet-400">
                    Promo
                </a>

                <a href="/news" class="hover:text-violet-400">
                    News
                </a>

                <a href="/cek-transaksi" class="hover:text-violet-400">
                    Cek Transaksi
                </a>

            </div>

            {{-- Right --}}
            <div class="hidden lg:flex items-center gap-3">

                <a href="/login"
                    class="px-5 py-2 rounded-xl border border-white/10 hover:bg-white/10">

                    Login

                </a>

                <a href="/register"
                    class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-700">

                    Register

                </a>

            </div>

        </div>

    </div>

</nav>