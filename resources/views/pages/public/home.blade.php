@extends('layouts.public')

@section('content')

@php
    $homepageSettings =
        $homepageSettings
        ??
        [];

    $hero =
        $homepageSettings['hero']
        ??
        [];

    $stats =
        $homepageSettings['stats']
        ??
        [];

    $finalCta =
        $homepageSettings['final_cta']
        ??
        [];

    $featuredGamesSettings =
        $homepageSettings['featured_games']
        ??
        [];

    $featuredGames =
        $featuredGames
        ??
        [];

    $shortcutCategories =
        $shortcutCategories
        ??
        [];

    $testimonialSettings =
        $homepageSettings['testimonials']
        ??
        [];

    $customerTestimonials =
        $customerTestimonials
        ??
        [];

    $promo =
        $homepageSettings['promo']
        ??
        [];

    $activePromosSettings =
        $homepageSettings['active_promos']
        ??
        [];

    $activePromos =
        $activePromos
        ??
        [];

    $latestNewsSettings =
        $homepageSettings['latest_news']
        ??
        [];

    $latestNews =
        $latestNews
        ??
        [];

    $membershipCta =
        $homepageSettings['membership_cta']
        ??
        [];

    $membershipPlans =
        $membershipPlans
        ??
        [];

    $trust =
        $homepageSettings['trust']
        ??
        [];

    $steps =
        $homepageSettings['steps']
        ??
        [];

    $siteSettings =
        $siteSettings
        ??
        [];

    $siteName =
        $siteSettings['site_name']
        ??
        config('app.name', 'IBAYSTORE');

    $heroBadge =
        trim(
            (string) (
                $hero['badge']
                ??
                '⚡ Top Up Cepat, Aman, dan Praktis'
            )
        );

    $heroTitle =
        trim(
            (string) (
                $hero['title']
                ??
                'Top Up Game Favoritmu'
            )
        );

    $heroHighlight =
        trim(
            (string) (
                $hero['highlight']
                ??
                'Tanpa Ribet'
            )
        );

    $heroDescription =
        trim(
            (string) (
                $hero['description']
                ??
                'Pilih game, tentukan nominal top up, isi data akun, lalu selesaikan pembayaran menggunakan metode yang tersedia.'
            )
        );

    $heroPrimaryText =
        trim(
            (string) (
                $hero['primary_button_text']
                ??
                '🎮 Pilih Game Sekarang'
            )
        );

    $heroPrimaryUrl =
        trim(
            (string) (
                $hero['primary_button_url']
                ??
                route('games.index')
            )
        );

    $heroSecondaryText =
        trim(
            (string) (
                $hero['secondary_button_text']
                ??
                '🔍 Cek Status Transaksi'
            )
        );

    $heroSecondaryUrl =
        trim(
            (string) (
                $hero['secondary_button_url']
                ??
                route('transaction.check')
            )
        );

    $heroImageUrl =
        trim(
            (string) (
                $hero['image_url']
                ??
                ''
            )
        );

    $heroShowStats =
        (bool) (
            $hero['show_stats']
            ??
            true
        );

    $heroBackgroundStyle =
        trim(
            (string) (
                $hero['background_style']
                ??
                'violet-cyan'
            )
        );

    $heroBackgroundClass =
        match ($heroBackgroundStyle) {
            'blue-purple' =>
                'bg-[radial-gradient(circle_at_top_left,rgba(59,130,246,0.24),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(168,85,247,0.16),transparent_34%)]',

            'rose-orange' =>
                'bg-[radial-gradient(circle_at_top_left,rgba(244,63,94,0.22),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(249,115,22,0.14),transparent_34%)]',

            'green-cyan' =>
                'bg-[radial-gradient(circle_at_top_left,rgba(34,197,94,0.20),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.14),transparent_34%)]',

            default =>
                'bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.22),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(6,182,212,0.12),transparent_34%)]',
        };

    $promoShow =
        (bool) (
            $promo['show']
            ??
            true
        );

    $promoBadge =
        trim(
            (string) (
                $promo['badge']
                ??
                '🎁 Voucher & Promo'
            )
        );

    $promoTitle =
        trim(
            (string) (
                $promo['title']
                ??
                'Periksa Promo Sebelum Melakukan Top Up'
            )
        );

    $promoDescription =
        trim(
            (string) (
                $promo['description']
                ??
                'Gunakan kode voucher yang sesuai dengan tipe akun Anda. Tersedia campaign untuk guest, user login, dan member aktif.'
            )
        );

    $promoButtonText =
        trim(
            (string) (
                $promo['button_text']
                ??
                'Lihat Promo →'
            )
        );

    $promoButtonUrl =
        trim(
            (string) (
                $promo['button_url']
                ??
                route('promo.index')
            )
        );

    $promoImageUrl =
        trim(
            (string) (
                $promo['image_url']
                ??
                ''
            )
        );

    if ($heroPrimaryUrl === '') {
        $heroPrimaryUrl = route('games.index');
    }

    if ($heroSecondaryUrl === '') {
        $heroSecondaryUrl = route('transaction.check');
    }

    if ($promoButtonUrl === '') {
        $promoButtonUrl = route('promo.index');
    }

    if (empty($stats)) {
        $stats = [
            [
                'value' => '100+',
                'label' => 'Game Populer',
                'class' => 'text-violet-300',
            ],
            [
                'value' => '24/7',
                'label' => 'Proses Otomatis',
                'class' => 'text-cyan-300',
            ],
            [
                'value' => 'Aman',
                'label' => 'Pembayaran',
                'class' => 'text-green-300',
            ],
        ];
    }

    $trustShow =
        (bool) (
            $trust['show']
            ??
            true
        );

    $trustItems =
        $trust['items']
        ??
        [
            [
                'icon' => '⚡',
                'title' => 'Proses Cepat',
                'description' => 'Pesanan diproses setelah pembayaran diterima.',
            ],
            [
                'icon' => '🔒',
                'title' => 'Pembayaran Aman',
                'description' => 'Gunakan metode pembayaran yang tersedia.',
            ],
            [
                'icon' => '🎮',
                'title' => 'Banyak Pilihan Game',
                'description' => 'Katalog dapat dikelola melalui admin panel.',
            ],
            [
                'icon' => '🔍',
                'title' => 'Cek Transaksi',
                'description' => 'Pantau invoice tanpa harus membuat akun.',
            ],
        ];

    $stepsShow =
        (bool) (
            $steps['show']
            ??
            true
        );

    $stepsBadge =
        trim(
            (string) (
                $steps['badge']
                ??
                '🚀 Cara Top Up'
            )
        );

    $stepsTitle =
        trim(
            (string) (
                $steps['title']
                ??
                'Selesaikan Transaksi'
            )
        );

    $stepsHighlight =
        trim(
            (string) (
                $steps['highlight']
                ??
                'dalam Empat Langkah'
            )
        );

    $stepsDescription =
        trim(
            (string) (
                $steps['description']
                ??
                'Alur sederhana agar guest maupun user login dapat membeli produk game tanpa merasa kebingungan.'
            )
        );

    $stepsItems =
        $steps['items']
        ??
        [
            [
                'number' => '01',
                'icon' => '🎮',
                'title' => 'Pilih Game',
                'description' => 'Cari game dari katalog berdasarkan kebutuhan Anda.',
            ],
            [
                'number' => '02',
                'icon' => '💎',
                'title' => 'Pilih Nominal',
                'description' => 'Tentukan produk atau nominal top up yang tersedia.',
            ],
            [
                'number' => '03',
                'icon' => '💳',
                'title' => 'Bayar Pesanan',
                'description' => 'Pilih metode pembayaran dan buat invoice transaksi.',
            ],
            [
                'number' => '04',
                'icon' => '✅',
                'title' => 'Pantau Status',
                'description' => 'Cek transaksi menggunakan invoice dan email.',
            ],
        ];

    $finalCtaShow =
        (bool) (
            $finalCta['show']
            ??
            true
        );

    $finalCtaKicker =
        trim(
            (string) (
                $finalCta['kicker']
                ??
                'Mulai Sekarang'
            )
        );

    $finalCtaTitle =
        trim(
            (string) (
                $finalCta['title']
                ??
                'Siap Melakukan Top Up di '.$siteName.'?'
            )
        );

    $finalCtaDescription =
        trim(
            (string) (
                $finalCta['description']
                ??
                'Buka katalog game dan pilih produk yang sesuai dengan kebutuhan Anda.'
            )
        );

    $finalCtaPrimaryText =
        trim(
            (string) (
                $finalCta['primary_button_text']
                ??
                '🎮 Pilih Game'
            )
        );

    $finalCtaPrimaryUrl =
        trim(
            (string) (
                $finalCta['primary_button_url']
                ??
                route('games.index')
            )
        );

    $finalCtaSecondaryText =
        trim(
            (string) (
                $finalCta['secondary_button_text']
                ??
                'Buat Akun'
            )
        );

    $finalCtaSecondaryUrl =
        trim(
            (string) (
                $finalCta['secondary_button_url']
                ??
                route('register')
            )
        );

    $finalCtaSecondaryGuestOnly =
        (bool) (
            $finalCta['secondary_guest_only']
            ??
            true
        );

    if ($finalCtaPrimaryUrl === '') {
        $finalCtaPrimaryUrl = route('games.index');
    }

    if ($finalCtaSecondaryUrl === '') {
        $finalCtaSecondaryUrl = route('register');
    }

    $featuredGamesShow =
        (bool) (
            $featuredGamesSettings['show']
            ??
            true
        );

    $featuredGamesBadge =
        trim(
            (string) (
                $featuredGamesSettings['badge']
                ??
                '⭐ Featured Games'
            )
        );

    $featuredGamesTitle =
        trim(
            (string) (
                $featuredGamesSettings['title']
                ??
                'Game Paling Banyak Dicari'
            )
        );

    $featuredGamesHighlight =
        trim(
            (string) (
                $featuredGamesSettings['highlight']
                ??
                'Hari Ini'
            )
        );

    $featuredGamesDescription =
        trim(
            (string) (
                $featuredGamesSettings['description']
                ??
                'Pilih game unggulan yang dikelola langsung dari admin panel.'
            )
        );

    $featuredGamesButtonText =
        trim(
            (string) (
                $featuredGamesSettings['button_text']
                ??
                'Lihat Semua Game'
            )
        );

    $featuredGamesButtonUrl =
        trim(
            (string) (
                $featuredGamesSettings['button_url']
                ??
                route('games.index')
            )
        );

    if ($featuredGamesButtonUrl === '') {
        $featuredGamesButtonUrl = route('games.index');
    }

    if (empty($shortcutCategories)) {
        $shortcutCategories = [
            [
                'label' => 'Mobile Games',
                'icon' => '📱',
                'url' => route('games.index'),
            ],
            [
                'label' => 'PC Games',
                'icon' => '🖥️',
                'url' => route('games.index'),
            ],
            [
                'label' => 'Voucher Game',
                'icon' => '🎟️',
                'url' => route('games.index'),
            ],
            [
                'label' => 'Promo Terbaru',
                'icon' => '🎁',
                'url' => route('promo.index'),
            ],
        ];
    }

    $activePromosShow =
        (bool) (
            $activePromosSettings['show']
            ??
            true
        );

    $activePromosBadge =
        trim(
            (string) (
                $activePromosSettings['badge']
                ??
                '🔥 Promo Aktif'
            )
        );

    $activePromosTitle =
        trim(
            (string) (
                $activePromosSettings['title']
                ??
                'Promo Sedang Berlangsung'
            )
        );

    $activePromosHighlight =
        trim(
            (string) (
                $activePromosSettings['highlight']
                ??
                'Jangan Sampai Lewat'
            )
        );

    $activePromosDescription =
        trim(
            (string) (
                $activePromosSettings['description']
                ??
                'Gunakan promo dan voucher aktif untuk mendapatkan harga lebih hemat saat top up game favoritmu.'
            )
        );

    $activePromosButtonText =
        trim(
            (string) (
                $activePromosSettings['button_text']
                ??
                'Lihat Semua Promo'
            )
        );

    $activePromosButtonUrl =
        trim(
            (string) (
                $activePromosSettings['button_url']
                ??
                route('promo.index')
            )
        );

    if ($activePromosButtonUrl === '') {
        $activePromosButtonUrl = route('promo.index');
    }

    $latestNewsShow =
        (bool) (
            $latestNewsSettings['show']
            ??
            true
        );

    $latestNewsBadge =
        trim(
            (string) (
                $latestNewsSettings['badge']
                ??
                '📰 News & Updates'
            )
        );

    $latestNewsTitle =
        trim(
            (string) (
                $latestNewsSettings['title']
                ??
                'Update Terbaru'
            )
        );

    $latestNewsHighlight =
        trim(
            (string) (
                $latestNewsSettings['highlight']
                ??
                'Seputar Game dan Promo'
            )
        );

    $latestNewsDescription =
        trim(
            (string) (
                $latestNewsSettings['description']
                ??
                'Baca informasi terbaru seputar promo, event game, tutorial transaksi, membership, dan update fitur website.'
            )
        );

    $latestNewsButtonText =
        trim(
            (string) (
                $latestNewsSettings['button_text']
                ??
                'Lihat Semua News'
            )
        );

    $latestNewsButtonUrl =
        trim(
            (string) (
                $latestNewsSettings['button_url']
                ??
                route('news')
            )
        );

    if ($latestNewsButtonUrl === '') {
        $latestNewsButtonUrl = route('news');
    }
    $membershipCtaShow =
        (bool) (
            $membershipCta['show']
            ??
            true
        );

    $membershipCtaBadge =
        trim(
            (string) (
                $membershipCta['badge']
                ??
                '👑 Membership'
            )
        );

    $membershipCtaTitle =
        trim(
            (string) (
                $membershipCta['title']
                ??
                'Upgrade ke Member dan Nikmati Harga Lebih Hemat'
            )
        );

    $membershipCtaHighlight =
        trim(
            (string) (
                $membershipCta['highlight']
                ??
                'Khusus Gamer Aktif'
            )
        );

    $membershipCtaDescription =
        trim(
            (string) (
                $membershipCta['description']
                ??
                'Dapatkan akses harga khusus member, voucher eksklusif, promo terbatas, dan benefit lain untuk transaksi top up yang lebih hemat.'
            )
        );

    $membershipCtaBenefitTitle =
        trim(
            (string) (
                $membershipCta['benefit_title']
                ??
                'Benefit Member'
            )
        );

    $membershipCtaButtonText =
        trim(
            (string) (
                $membershipCta['button_text']
                ??
                'Upgrade Membership'
            )
        );

    $membershipCtaButtonUrl =
        trim(
            (string) (
                $membershipCta['button_url']
                ??
                route('dashboard.membership')
            )
        );

    $membershipCtaShowPlans =
        (bool) (
            $membershipCta['show_plans']
            ??
            true
        );

    if ($membershipCtaButtonUrl === '') {
        $membershipCtaButtonUrl = route('dashboard.membership');
    }

    $testimonialsShow =
        (bool) (
            $testimonialSettings['show']
            ??
            true
        );

    $testimonialsBadge =
        trim(
            (string) (
                $testimonialSettings['badge']
                ??
                '💬 Testimoni Customer'
            )
        );

    $testimonialsTitle =
        trim(
            (string) (
                $testimonialSettings['title']
                ??
                'Apa Kata Customer Kami?'
            )
        );

    $testimonialsHighlight =
        trim(
            (string) (
                $testimonialSettings['highlight']
                ??
                'Setelah Top Up'
            )
        );

    $testimonialsDescription =
        trim(
            (string) (
                $testimonialSettings['description']
                ??
                'Testimoni berasal dari customer yang benar-benar pernah melakukan transaksi dan membeli produk di website ini.'
            )
        );
@endphp

{{-- =============================================================
    HERO
============================================================== --}}
<section class="relative overflow-hidden">

    <div class="pointer-events-none absolute inset-0 {{ $heroBackgroundClass }}">
    </div>

    <div class="relative mx-auto grid w-full max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:min-h-[690px] lg:grid-cols-2 lg:items-center lg:gap-14 lg:px-8 lg:py-20">

        {{-- =====================================================
            LEFT CONTENT
        ====================================================== --}}
        <div class="min-w-0">

            @if ($heroBadge !== '')
                <span class="app-badge app-badge-violet">
                    {{ $heroBadge }}
                </span>
            @endif

            <h1 class="mt-6 text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl xl:text-7xl">

                {{ $heroTitle }}

                @if ($heroHighlight !== '')
                    <span class="gradient-text block">
                        {{ $heroHighlight }}
                    </span>
                @endif

            </h1>

            @if ($heroDescription !== '')
                <p class="mt-6 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">
                    {{ $heroDescription }}
                </p>
            @endif

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">

                @if ($heroPrimaryText !== '')
                    <a
                        href="{{ $heroPrimaryUrl }}"
                        class="app-btn app-btn-primary">

                        {{ $heroPrimaryText }}

                    </a>
                @endif

                @if ($heroSecondaryText !== '')
                    <a
                        href="{{ $heroSecondaryUrl }}"
                        class="app-btn app-btn-secondary">

                        {{ $heroSecondaryText }}

                    </a>
                @endif

            </div>

            @if ($heroShowStats)
                <div class="mt-9 grid grid-cols-1 gap-3 min-[390px]:grid-cols-3">

                    @foreach ($stats as $stat)

                        <article class="app-card-soft p-4 backdrop-blur-xl">

                            <p class="text-xl font-black {{ $stat['class'] ?? 'text-violet-300' }} sm:text-2xl">
                                {{ $stat['value'] ?? '-' }}
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-gray-400 sm:text-sm">
                                {{ $stat['label'] ?? '' }}
                            </p>

                        </article>

                    @endforeach

                </div>
            @endif

        </div>

        {{-- =====================================================
            QUICK SEARCH CARD
        ====================================================== --}}
        <div class="relative min-w-0">

            <div class="pointer-events-none absolute inset-0 rounded-[36px] bg-violet-600/15 blur-3xl">
            </div>

            <article class="app-surface relative overflow-hidden rounded-[30px] p-5 sm:rounded-[36px] sm:p-7">

                @if ($heroImageUrl !== '')
                    <div class="mb-6 overflow-hidden rounded-[28px] border border-white/10 bg-slate-950">
                        <img
                            src="{{ $heroImageUrl }}"
                            alt="{{ $heroTitle }}"
                            class="h-56 w-full object-cover sm:h-64">
                    </div>
                @endif

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <p class="app-kicker">
                            Quick Top Up
                        </p>

                        <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                            Cari Game Favoritmu
                        </h2>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Masukkan nama game atau buka seluruh katalog.
                        </p>

                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-2xl">
                        🎮
                    </div>

                </div>

                <form
                    action="{{ route('games.index') }}"
                    method="GET"
                    class="mt-6">

                    <label
                        for="homepage_game_search"
                        class="app-label">

                        Nama Game

                    </label>

                    <div class="relative mt-3">

                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                            🔍
                        </span>

                        <input
                            id="homepage_game_search"
                            name="q"
                            type="search"
                            placeholder="Contoh: Mobile Legends"
                            class="app-input pl-12">

                    </div>

                    <button
                        type="submit"
                        class="app-btn app-btn-primary mt-4 w-full">

                        Cari Game →

                    </button>

                </form>

                <div class="mt-6">

                    <p class="text-sm font-black text-gray-300">
                        Shortcut Kategori
                    </p>

                    <div class="mt-3 grid grid-cols-2 gap-3">

                        @foreach ($shortcutCategories as $shortcut)

                            <a
                                href="{{ $shortcut['url'] ?? route('games.index') }}"
                                class="rounded-2xl border border-white/10 bg-white/5 p-4 transition hover:border-violet-500/30 hover:bg-white/10">

                                <span class="text-xl">
                                    {{ $shortcut['icon'] ?? '🎮' }}
                                </span>

                                <p class="mt-3 text-sm font-black text-white">
                                    {{ $shortcut['label'] ?? 'Game' }}
                                </p>

                            </a>

                        @endforeach

                    </div>

                </div>

                <a
                    href="{{ route('games.index') }}"
                    class="app-btn app-btn-secondary mt-5 w-full">

                    Lihat Semua Game

                </a>

            </article>

        </div>

    </div>

</section>



{{-- =============================================================
    TRUST STRIP
============================================================== --}}
@if ($trustShow)
    <section class="border-y border-white/10 bg-slate-900/55">

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-4 px-4 py-6 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">

            @foreach ($trustItems as $feature)

                <article class="flex gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-500/10 text-xl">
                        {{ $feature['icon'] ?? '✅' }}
                    </div>

                    <div>

                        <h2 class="text-sm font-black text-white">
                            {{ $feature['title'] ?? '-' }}
                        </h2>

                        <p class="mt-1 text-xs leading-relaxed text-gray-400">
                            {{ $feature['description'] ?? '' }}
                        </p>

                    </div>

                </article>

            @endforeach

        </div>

    </section>
@endif

{{-- =============================================================
    FEATURED GAMES
============================================================== --}}
@if ($featuredGamesShow && count($featuredGames) > 0)

    <section class="border-y border-white/10 bg-slate-950/70">

        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    @if ($featuredGamesBadge !== '')
                        <span class="app-badge app-badge-yellow">
                            {{ $featuredGamesBadge }}
                        </span>
                    @endif

                    <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">

                        {{ $featuredGamesTitle }}

                        @if ($featuredGamesHighlight !== '')
                            <span class="gradient-text">
                                {{ $featuredGamesHighlight }}
                            </span>
                        @endif

                    </h2>

                    @if ($featuredGamesDescription !== '')
                        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                            {{ $featuredGamesDescription }}
                        </p>
                    @endif

                </div>

                @if ($featuredGamesButtonText !== '')
                    <a
                        href="{{ $featuredGamesButtonUrl }}"
                        class="app-btn app-btn-secondary">

                        {{ $featuredGamesButtonText }}

                    </a>
                @endif

            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 min-[430px]:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">

                @foreach ($featuredGames as $featuredGame)

                    <a
                        href="{{ $featuredGame['url'] }}"
                        class="group overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 transition hover:-translate-y-1 hover:border-violet-500/40 hover:shadow-2xl hover:shadow-violet-950/30">

                        <div
                            class="relative flex min-h-40 items-center justify-center overflow-hidden bg-linear-to-br {{ $featuredGame['gradient'] ?? 'from-violet-600 to-indigo-950' }} p-5">

                            <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-white/10 blur-xl">
                            </div>

                            <div class="pointer-events-none absolute -bottom-10 -left-10 h-28 w-28 rounded-full bg-black/20 blur-xl">
                            </div>

                            <span class="relative text-6xl transition group-hover:scale-110">
                                {{ $featuredGame['icon'] ?? '🎮' }}
                            </span>

                            @if (! empty($featuredGame['badge']))
                                <span class="absolute left-3 top-3 max-w-32 truncate rounded-full border border-white/10 bg-black/25 px-3 py-1.5 text-[10px] font-black text-white backdrop-blur-xl">
                                    {{ $featuredGame['badge'] }}
                                </span>
                            @endif

                        </div>

                        <div class="p-5">

                            <p class="text-xs font-bold text-violet-300">
                                {{ $featuredGame['category'] ?? 'Game' }}
                            </p>

                            <h3 class="mt-2 truncate text-lg font-black text-white">
                                {{ $featuredGame['name'] ?? 'Game' }}
                            </h3>

                            <p class="mt-3 line-clamp-2 min-h-10 text-sm leading-relaxed text-gray-400">
                                {{ $featuredGame['description'] ?? 'Top up game dengan proses transaksi yang mudah.' }}
                            </p>

                            <div class="mt-5 flex items-center justify-between gap-3">

                                <span class="text-sm font-black text-violet-300">
                                    Top Up Sekarang →
                                </span>

                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-black text-slate-300">
                                    Featured
                                </span>

                            </div>

                        </div>

                    </a>

                @endforeach

            </div>

        </div>

    </section>

@endif

{{-- =============================================================
    ACTIVE PROMOS
============================================================== --}}
@if ($activePromosShow && count($activePromos) > 0)

    <section class="border-y border-white/10 bg-slate-900/55">

        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    @if ($activePromosBadge !== '')
                        <span class="app-badge app-badge-yellow">
                            {{ $activePromosBadge }}
                        </span>
                    @endif

                    <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">

                        {{ $activePromosTitle }}

                        @if ($activePromosHighlight !== '')
                            <span class="gradient-text">
                                {{ $activePromosHighlight }}
                            </span>
                        @endif

                    </h2>

                    @if ($activePromosDescription !== '')
                        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                            {{ $activePromosDescription }}
                        </p>
                    @endif

                </div>

                @if ($activePromosButtonText !== '')
                    <a
                        href="{{ $activePromosButtonUrl }}"
                        class="app-btn app-btn-secondary">

                        {{ $activePromosButtonText }}

                    </a>
                @endif

            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">

                @foreach ($activePromos as $activePromo)

                    <article class="app-card overflow-hidden">

                        <div class="relative overflow-hidden bg-linear-to-br {{ $activePromo['gradient'] ?? 'from-violet-600 via-indigo-800 to-slate-950' }} p-5">

                            <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl">
                            </div>

                            <div class="relative flex items-start justify-between gap-4">

                                <div class="flex min-w-0 items-start gap-4">

                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-3xl backdrop-blur-xl">
                                        {{ $activePromo['icon'] ?? '🎁' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="text-xs font-bold uppercase tracking-widest text-white/65">
                                            {{ $activePromo['categoryLabel'] ?? 'Special Promo' }}
                                        </p>

                                        <h3 class="mt-2 line-clamp-2 text-xl font-black text-white">
                                            {{ $activePromo['shortTitle'] ?? $activePromo['title'] ?? 'Promo' }}
                                        </h3>

                                        <p class="mt-2 text-xs text-white/70">
                                            {{ $activePromo['period'] ?? '' }}
                                        </p>

                                    </div>

                                </div>

                                @if (! empty($activePromo['badge']))
                                    <span class="max-w-28 truncate rounded-full border border-white/10 bg-black/20 px-3 py-1.5 text-[10px] font-black text-white backdrop-blur-xl">
                                        {{ $activePromo['badge'] }}
                                    </span>
                                @endif

                            </div>

                        </div>

                        <div class="p-5">

                            <div class="flex flex-wrap gap-2">

                                <span class="rounded-full border px-3 py-1.5 text-[10px] font-black {{ $activePromo['statusClass'] ?? 'border-green-500/20 bg-green-500/10 text-green-300' }}">
                                    {{ $activePromo['status'] ?? 'Active' }}
                                </span>

                                <span class="app-badge app-badge-violet">
                                    {{ $activePromo['audience'] ?? 'Semua Customer' }}
                                </span>

                                <span class="app-badge">
                                    🎮 {{ $activePromo['gameTarget'] ?? 'Semua Game' }}
                                </span>

                            </div>

                            <p class="mt-5 line-clamp-3 min-h-16 text-sm leading-relaxed text-gray-400">
                                {{ $activePromo['description'] ?? '' }}
                            </p>

                            @if (! empty($activePromo['voucher']))

                                <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                                    <p class="text-xs font-bold uppercase tracking-widest text-yellow-300">
                                        Voucher Code
                                    </p>

                                    <p class="mt-2 break-all text-xl font-black text-white">
                                        {{ $activePromo['voucher']['code'] }}
                                    </p>

                                    <p class="mt-2 text-xs leading-relaxed text-yellow-100/70">
                                        {{ $activePromo['voucher']['discountLabel'] }}
                                        • Min. {{ $activePromo['voucher']['minPurchaseLabel'] }}
                                    </p>

                                </div>

                            @else

                                <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">
                                    <p class="text-sm text-gray-400">
                                        Promo ini tidak memerlukan kode voucher khusus.
                                    </p>
                                </div>

                            @endif

                            <div class="mt-6 grid gap-3 sm:grid-cols-2">

                                <a
                                    href="{{ $activePromo['url'] ?? route('games.index') }}"
                                    class="app-btn app-btn-primary w-full">

                                    Gunakan Promo

                                </a>

                                <a
                                    href="{{ $activePromo['promoUrl'] ?? route('promo.index') }}"
                                    class="app-btn app-btn-secondary w-full">

                                    Detail Promo

                                </a>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

@endif

{{-- =============================================================
    LATEST NEWS
============================================================== --}}
@if ($latestNewsShow && count($latestNews) > 0)

    <section class="border-y border-white/10 bg-slate-950/70">

        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    @if ($latestNewsBadge !== '')
                        <span class="app-badge app-badge-cyan">
                            {{ $latestNewsBadge }}
                        </span>
                    @endif

                    <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">

                        {{ $latestNewsTitle }}

                        @if ($latestNewsHighlight !== '')
                            <span class="gradient-text">
                                {{ $latestNewsHighlight }}
                            </span>
                        @endif

                    </h2>

                    @if ($latestNewsDescription !== '')
                        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                            {{ $latestNewsDescription }}
                        </p>
                    @endif

                </div>

                @if ($latestNewsButtonText !== '')
                    <a
                        href="{{ $latestNewsButtonUrl }}"
                        class="app-btn app-btn-secondary">

                        {{ $latestNewsButtonText }}

                    </a>
                @endif

            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                @foreach ($latestNews as $article)

                    <article class="group overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 transition hover:-translate-y-1 hover:border-cyan-500/40 hover:shadow-2xl hover:shadow-cyan-950/20">

                        <a href="{{ $article['url'] ?? route('news') }}" class="block">

                            <div class="relative h-56 overflow-hidden bg-slate-950">

                                <img
                                    src="{{ $article['thumbnail'] }}"
                                    alt="{{ $article['title'] }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105">

                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent">
                                </div>

                                <span class="absolute left-4 top-4 rounded-full border px-3 py-1.5 text-xs font-black backdrop-blur-xl {{ $article['categoryClass'] ?? 'border-violet-500/20 bg-violet-500/10 text-violet-300' }}">
                                    {{ $article['categoryIcon'] ?? '📰' }}
                                    {{ $article['category'] ?? 'News' }}
                                </span>

                            </div>

                            <div class="p-5">

                                <div class="mb-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">

                                    <span>
                                        {{ $article['publishedDate'] ?? '-' }}
                                    </span>

                                    <span class="h-1 w-1 rounded-full bg-slate-700"></span>

                                    <span>
                                        {{ $article['readingTime'] ?? '1 menit baca' }}
                                    </span>

                                </div>

                                <h3 class="line-clamp-2 text-xl font-black leading-snug text-white">
                                    {{ $article['title'] ?? 'Artikel' }}
                                </h3>

                                <p class="mt-3 line-clamp-3 min-h-16 text-sm leading-relaxed text-gray-400">
                                    {{ $article['excerpt'] ?? '' }}
                                </p>

                                <div class="mt-5 flex items-center justify-between gap-3">

                                    <span class="text-sm font-black text-cyan-300">
                                        Baca Artikel →
                                    </span>

                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-black text-slate-400">
                                        {{ $article['type'] ?? 'News' }}
                                    </span>

                                </div>

                            </div>

                        </a>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

@endif

{{-- =============================================================
    MEMBERSHIP CTA
============================================================== --}}
@if ($membershipCtaShow)

    <section class="border-y border-white/10 bg-slate-900/55">

        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_420px] lg:items-start">

                <div>

                    @if ($membershipCtaBadge !== '')
                        <span class="app-badge app-badge-yellow">
                            {{ $membershipCtaBadge }}
                        </span>
                    @endif

                    <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl lg:text-5xl">

                        {{ $membershipCtaTitle }}

                        @if ($membershipCtaHighlight !== '')
                            <span class="gradient-text block">
                                {{ $membershipCtaHighlight }}
                            </span>
                        @endif

                    </h2>

                    @if ($membershipCtaDescription !== '')
                        <p class="mt-5 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                            {{ $membershipCtaDescription }}
                        </p>
                    @endif

                    <div class="mt-7 grid gap-3 sm:grid-cols-2">

                        @foreach ([
                            [
                                'icon' => '💸',
                                'title' => 'Harga Member',
                                'description' => 'Nikmati harga khusus untuk produk tertentu.',
                            ],
                            [
                                'icon' => '🎟️',
                                'title' => 'Voucher Eksklusif',
                                'description' => 'Akses voucher khusus member aktif.',
                            ],
                            [
                                'icon' => '🔥',
                                'title' => 'Promo Prioritas',
                                'description' => 'Dapatkan informasi promo lebih cepat.',
                            ],
                            [
                                'icon' => '👑',
                                'title' => 'Badge Member',
                                'description' => 'Akun tampil sebagai member aktif.',
                            ],
                        ] as $benefit)

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-amber-500/20 bg-amber-500/10 text-2xl">
                                    {{ $benefit['icon'] }}
                                </div>

                                <h3 class="mt-4 text-base font-black text-white">
                                    {{ $benefit['title'] }}
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    {{ $benefit['description'] }}
                                </p>

                            </article>

                        @endforeach

                    </div>

                    @if ($membershipCtaButtonText !== '')
                        <a
                            href="{{ $membershipCtaButtonUrl }}"
                            class="app-btn app-btn-primary mt-7">

                            {{ $membershipCtaButtonText }}

                        </a>
                    @endif

                </div>

                <div class="rounded-[32px] border border-white/10 bg-slate-950/80 p-5 shadow-2xl shadow-black/20">

                    <div class="mb-5 flex items-center justify-between gap-4">

                        <div>

                            <p class="app-kicker">
                                Membership Plans
                            </p>

                            <h3 class="mt-2 text-2xl font-black text-white">
                                Pilih Paket Member
                            </h3>

                        </div>

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-amber-500/20 bg-amber-500/10 text-3xl">
                            👑
                        </div>

                    </div>

                    @if ($membershipCtaShowPlans && count($membershipPlans) > 0)

                        <div class="space-y-4">

                            @foreach ($membershipPlans as $plan)

                                <article class="relative overflow-hidden rounded-3xl border {{ $plan['isFeatured'] ? 'border-amber-400/30 bg-amber-500/10' : 'border-white/10 bg-white/5' }} p-5">

                                    @if ($plan['isFeatured'])
                                        <div class="absolute right-4 top-4 rounded-full border border-amber-400/30 bg-amber-500/20 px-3 py-1 text-[10px] font-black text-amber-200">
                                            Featured
                                        </div>
                                    @endif

                                    <div class="pr-24">

                                        @if (! empty($plan['badge']))
                                            <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-black text-slate-300">
                                                {{ $plan['badge'] }}
                                            </span>
                                        @endif

                                        <h4 class="mt-3 text-xl font-black text-white">
                                            {{ $plan['name'] }}
                                        </h4>

                                        <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                            {{ $plan['description'] }}
                                        </p>

                                    </div>

                                    <div class="mt-5 flex flex-wrap items-end justify-between gap-4">

                                        <div>

                                            <p class="text-3xl font-black text-white">
                                                {{ $plan['priceLabel'] }}
                                            </p>

                                            <p class="mt-1 text-sm font-bold text-amber-300">
                                                {{ $plan['durationLabel'] }}
                                            </p>

                                        </div>

                                        <a
                                            href="{{ $plan['actionUrl'] }}"
                                            class="rounded-2xl bg-amber-500 px-4 py-3 text-sm font-black text-slate-950 hover:bg-amber-400">

                                            Pilih Paket

                                        </a>

                                    </div>

                                    @if (! empty($plan['benefits']))

                                        <div class="mt-5 rounded-2xl border border-white/10 bg-slate-950/40 p-4">

                                            <p class="text-xs font-black uppercase tracking-widest text-slate-500">
                                                {{ $membershipCtaBenefitTitle }}
                                            </p>

                                            <ul class="mt-3 space-y-2">

                                                @foreach (array_slice($plan['benefits'], 0, 4) as $benefit)

                                                    <li class="flex gap-2 text-sm leading-relaxed text-slate-300">

                                                        <span class="text-emerald-300">
                                                            ✓
                                                        </span>

                                                        <span>
                                                            {{ $benefit }}
                                                        </span>

                                                    </li>

                                                @endforeach

                                            </ul>

                                        </div>

                                    @endif

                                </article>

                            @endforeach

                        </div>

                    @else

                        <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-8 text-center">

                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-amber-500/20 bg-amber-500/10 text-3xl">
                                👑
                            </div>

                            <h4 class="mt-5 text-xl font-black text-white">
                                Paket Membership Belum Tersedia
                            </h4>

                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                Tambahkan paket membership aktif dari admin panel agar tampil di homepage.
                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </section>

@endif

{{-- =============================================================
    HOW IT WORKS
============================================================== --}}
@if ($stepsShow)
    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                @if ($stepsBadge !== '')
                    <span class="app-badge app-badge-cyan">
                        {{ $stepsBadge }}
                    </span>
                @endif

                <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">

                    {{ $stepsTitle }}

                    @if ($stepsHighlight !== '')
                        <span class="gradient-text">
                            {{ $stepsHighlight }}
                        </span>
                    @endif

                </h2>

            </div>

            @if ($stepsDescription !== '')
                <p class="max-w-xl text-sm leading-relaxed text-gray-400">
                    {{ $stepsDescription }}
                </p>
            @endif

        </div>

        <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

            @foreach ($stepsItems as $step)

                <article class="app-card app-card-hover p-5 sm:p-6">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-xl">
                            {{ $step['icon'] ?? '✅' }}
                        </div>

                        <span class="text-xl font-black text-white/10">
                            {{ $step['number'] ?? str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}
                        </span>

                    </div>

                    <h3 class="mt-5 text-lg font-black text-white">
                        {{ $step['title'] ?? '-' }}
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">
                        {{ $step['description'] ?? '' }}
                    </p>

                </article>

            @endforeach

        </div>

    </section>
@endif

{{-- =============================================================
    PROMO CTA
============================================================== --}}
@if ($promoShow)
    <section class="border-y border-white/10 bg-slate-900/55">

        <div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:px-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-center lg:px-8">

            <div>

                @if ($promoBadge !== '')
                    <span class="app-badge app-badge-yellow">
                        {{ $promoBadge }}
                    </span>
                @endif

                <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">
                    {{ $promoTitle }}
                </h2>

                @if ($promoDescription !== '')
                    <p class="mt-4 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                        {{ $promoDescription }}
                    </p>
                @endif

                @if ($promoButtonText !== '')
                    <a
                        href="{{ $promoButtonUrl }}"
                        class="app-btn app-btn-primary mt-6">

                        {{ $promoButtonText }}

                    </a>
                @endif

            </div>

            @if ($promoImageUrl !== '')
                <div class="relative">

                    <div class="pointer-events-none absolute inset-0 rounded-[32px] bg-violet-600/20 blur-3xl">
                    </div>

                    <div class="relative overflow-hidden rounded-[30px] border border-white/10 bg-slate-950">
                        <img
                            src="{{ $promoImageUrl }}"
                            alt="{{ $promoTitle }}"
                            class="h-64 w-full object-cover">
                    </div>

                </div>
            @else
                <div class="rounded-[30px] border border-white/10 bg-white/5 p-6">

                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-violet-500/10 text-3xl">
                        🎁
                    </div>

                    <h3 class="mt-5 text-xl font-black text-white">
                        Promo aktif siap digunakan
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">
                        Upload gambar promo dari Media Manager agar section ini tampil lebih premium.
                    </p>

                </div>
            @endif

        </div>

    </section>
@endif

{{-- =============================================================
    CUSTOMER TESTIMONIALS
============================================================== --}}
@if ($testimonialsShow && count($customerTestimonials) > 0)

    <section class="border-y border-white/10 bg-slate-950/70">

        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                <div>

                    @if ($testimonialsBadge !== '')
                        <span class="app-badge app-badge-violet">
                            {{ $testimonialsBadge }}
                        </span>
                    @endif

                    <h2 class="mt-4 text-3xl font-black text-white sm:text-4xl">

                        {{ $testimonialsTitle }}

                        @if ($testimonialsHighlight !== '')
                            <span class="gradient-text">
                                {{ $testimonialsHighlight }}
                            </span>
                        @endif

                    </h2>

                    @if ($testimonialsDescription !== '')
                        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
                            {{ $testimonialsDescription }}
                        </p>
                    @endif

                </div>

                <a
                    href="{{ route('games.index') }}"
                    class="app-btn app-btn-secondary">
                    Mulai Top Up
                </a>

            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                @foreach ($customerTestimonials as $testimonial)

                    <article class="relative overflow-hidden rounded-[30px] border border-white/10 bg-slate-900 p-6">

                        @if ($testimonial['isFeatured'])
                            <div class="absolute right-5 top-5 rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-black text-yellow-300">
                                Featured
                            </div>
                        @endif

                        <div class="flex items-start gap-4 pr-20">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl border border-violet-500/20 bg-violet-500/10 text-xl font-black text-violet-200">
                                {{ strtoupper(mb_substr($testimonial['customerName'], 0, 1)) }}
                            </div>

                            <div>
                                <h3 class="font-black text-white">
                                    {{ $testimonial['customerName'] }}
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Membeli {{ $testimonial['productName'] }}
                                </p>
                            </div>

                        </div>

                        <div class="mt-5 text-lg text-yellow-300">
                            {{ $testimonial['stars'] }}
                        </div>

                        @if (! empty($testimonial['title']))
                            <h4 class="mt-4 text-xl font-black text-white">
                                {{ $testimonial['title'] }}
                            </h4>
                        @endif

                        <p class="mt-3 min-h-24 text-sm leading-relaxed text-slate-400">
                            “{{ $testimonial['message'] }}”
                        </p>

                        <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-500">
                                Produk Dibeli
                            </p>

                            <p class="mt-2 text-sm font-black text-white">
                                {{ $testimonial['productName'] }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $testimonial['gameName'] }}
                            </p>
                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

@endif

{{-- =============================================================
    FINAL CTA
============================================================== --}}
@if ($finalCtaShow)
    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 sm:py-18 lg:px-8">

        <article class="relative overflow-hidden rounded-[30px] border border-violet-500/20 bg-violet-500/10 p-6 sm:p-8 lg:p-10">

            <div class="pointer-events-none absolute -right-14 -top-14 h-52 w-52 rounded-full bg-cyan-500/10 blur-3xl">
            </div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

                <div>

                    @if ($finalCtaKicker !== '')
                        <p class="app-kicker">
                            {{ $finalCtaKicker }}
                        </p>
                    @endif

                    @if ($finalCtaTitle !== '')
                        <h2 class="mt-3 text-3xl font-black text-white sm:text-4xl">
                            {{ $finalCtaTitle }}
                        </h2>
                    @endif

                    @if ($finalCtaDescription !== '')
                        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                            {{ $finalCtaDescription }}
                        </p>
                    @endif

                </div>

                <div class="flex flex-col gap-3 sm:flex-row">

                    @if ($finalCtaPrimaryText !== '')
                        <a
                            href="{{ $finalCtaPrimaryUrl }}"
                            class="app-btn app-btn-primary">

                            {{ $finalCtaPrimaryText }}

                        </a>
                    @endif

                    @if ($finalCtaSecondaryText !== '')
                        @if ($finalCtaSecondaryGuestOnly)
                            @guest
                                <a
                                    href="{{ $finalCtaSecondaryUrl }}"
                                    class="app-btn app-btn-secondary">

                                    {{ $finalCtaSecondaryText }}

                                </a>
                            @endguest
                        @else
                            <a
                                href="{{ $finalCtaSecondaryUrl }}"
                                class="app-btn app-btn-secondary">

                                {{ $finalCtaSecondaryText }}

                            </a>
                        @endif
                    @endif

                </div>

            </div>

        </article>

    </section>
@endif

@endsection
