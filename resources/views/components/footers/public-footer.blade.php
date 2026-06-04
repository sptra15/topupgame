<footer class="border-t border-white/10 bg-slate-950">

    <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">

        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 xl:grid-cols-4">

            {{-- Brand --}}
            <div>

                <a
                    href="{{ route('home') }}"
                    class="flex items-center gap-3">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-linear-to-br from-violet-600 to-cyan-500 font-black">

                        TG

                    </div>

                    <div>

                        <h2 class="text-xl font-black">

                            TOPUP<span class="gradient-text">GAME</span>

                        </h2>

                        <p class="text-xs text-gray-500">

                            Instant Game Top Up

                        </p>

                    </div>

                </a>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-gray-400">

                    Platform top up game online cepat, aman, dan praktis untuk berbagai game populer.

                </p>

                <div class="mt-5 flex flex-wrap gap-3">

                    @foreach([
                        ['icon' => '📷', 'label' => 'Instagram'],
                        ['icon' => '🎵', 'label' => 'TikTok'],
                        ['icon' => '▶️', 'label' => 'YouTube'],
                    ] as $social)

                        <button
                            type="button"
                            aria-label="{{ $social['label'] }}"
                            onclick="showToast('info', '{{ $social['label'] }} akan segera tersedia.')"
                            class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 transition hover:bg-white/10">

                            {{ $social['icon'] }}

                        </button>

                    @endforeach

                </div>

            </div>

            {{-- Menu --}}
            <div>

                <h3 class="font-black">

                    Menu Utama

                </h3>

                <div class="mt-5 space-y-3">

                    <a
                        href="{{ route('home') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-400">

                        Home

                    </a>

                    <a
                        href="{{ route('games.index') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-400">

                        Daftar Games

                    </a>

                    <a
                        href="{{ route('promo.index') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-400">

                        Promo & Event

                    </a>

                    <a
                        href="{{ route('transaction.check') }}"
                        class="block text-sm text-gray-400 transition hover:text-violet-400">

                        Cek Transaksi

                    </a>

                </div>

            </div>

            {{-- Support --}}
            <div>

                <h3 class="font-black">

                    Customer Support

                </h3>

                <div class="mt-5 space-y-3">

                    <button
                        type="button"
                        onclick="showToast('info', 'Halaman FAQ akan segera tersedia.')"
                        class="block text-left text-sm text-gray-400 transition hover:text-violet-400">

                        FAQ

                    </button>

                    <button
                        type="button"
                        onclick="showToast('info', 'Panduan top up akan segera tersedia.')"
                        class="block text-left text-sm text-gray-400 transition hover:text-violet-400">

                        Panduan Top Up

                    </button>

                    <button
                        type="button"
                        onclick="showToast('info', 'Customer service akan segera tersedia.')"
                        class="block text-left text-sm text-gray-400 transition hover:text-violet-400">

                        Hubungi Kami

                    </button>

                    <button
                        type="button"
                        onclick="showToast('info', 'Syarat dan ketentuan akan segera tersedia.')"
                        class="block text-left text-sm text-gray-400 transition hover:text-violet-400">

                        Syarat & Ketentuan

                    </button>

                </div>

            </div>

            {{-- Newsletter --}}
            <div>

                <h3 class="font-black">

                    Dapatkan Promo Terbaru

                </h3>

                <p class="mt-5 text-sm leading-relaxed text-gray-400">

                    Masukkan email untuk menerima informasi promo dan event menarik.

                </p>

                <div class="mt-5 space-y-3">

                    <input
                        type="email"
                        placeholder="email@example.com"
                        class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    <button
                        type="button"
                        onclick="showToast('success', 'Email berhasil didaftarkan untuk menerima promo.')"
                        class="w-full rounded-2xl bg-violet-600 px-4 py-3 text-sm font-bold transition hover:bg-violet-700">

                        Subscribe

                    </button>

                </div>

            </div>

        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-white/10 pt-6 text-sm text-gray-500 sm:flex-row sm:items-center sm:justify-between">

            <p>

                © {{ date('Y') }} TopUp Game. All rights reserved.

            </p>

            <p>

                Fast • Secure • Automatic

            </p>

        </div>

    </div>

</footer>
