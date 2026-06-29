@php
    /*
    |--------------------------------------------------------------------------
    | PUBLIC FOOTER SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    |
    | Variabel ini berasal dari:
    |
    | App\View\Composers\SystemSettingViewComposer
    |
    */

    $siteSettings =
        $siteSettings
        ??
        [];

    $brandSettings =
        $brandSettings
        ??
        [];

    $contactSettings =
        $contactSettings
        ??
        [];

    $footerSettings =
        $footerSettings
        ??
        [];

    $siteName =
        trim(
            (string) (
                $siteSettings['site_name']
                ??
                config(
                    'app.name',
                    'IBAYSTORE'
                )
            )
        );

    $siteTagline =
        trim(
            (string) (
                $siteSettings['site_tagline']
                ??
                'Top Up Game Online Cepat, Aman, dan Terpercaya'
            )
        );

    $logoText =
        trim(
            (string) (
                $brandSettings['logo_text']
                ??
                $siteName
                ??
                'IBAYSTORE'
            )
        );

    $footerText =
        trim(
            (string) (
                $footerSettings['text']
                ??
                'Top up game online cepat, aman, dan terpercaya untuk semua gamer Indonesia.'
            )
        );

    $copyright =
        trim(
            (string) (
                $footerSettings['copyright']
                ??
                '© '.date('Y').' '.$siteName.'. All rights reserved.'
            )
        );

    $showSocialLinks =
        (bool) (
            $footerSettings['show_social_links']
            ??
            true
        );

    $showTaglineBadge =
        (bool) (
            $footerSettings['show_tagline_badge']
            ??
            true
        );

    $showContactCards =
        (bool) (
            $footerSettings['show_contact_cards']
            ??
            true
        );

    $showContactDetails =
        (bool) (
            $footerSettings['show_contact_details']
            ??
            true
        );

    $instagramUrl =
        trim(
            (string) (
                $footerSettings['instagram_url']
                ??
                ''
            )
        );

    $tiktokUrl =
        trim(
            (string) (
                $footerSettings['tiktok_url']
                ??
                ''
            )
        );

    $facebookUrl =
        trim(
            (string) (
                $footerSettings['facebook_url']
                ??
                ''
            )
        );

    $supportEmail =
        trim(
            (string) (
                $contactSettings['email']
                ??
                ''
            )
        );

    $supportPhone =
        trim(
            (string) (
                $contactSettings['phone']
                ??
                ''
            )
        );

    $supportWhatsapp =
        trim(
            (string) (
                $contactSettings['whatsapp']
                ??
                ''
            )
        );

    $supportWhatsappUrl =
        trim(
            (string) (
                $contactSettings['whatsapp_url']
                ??
                '#'
            )
        );

    $supportAddress =
        trim(
            (string) (
                $contactSettings['address']
                ??
                ''
            )
        );

    $supportOperatingHours =
        trim(
            (string) (
                $contactSettings['operating_hours']
                ??
                ''
            )
        );

    $menuTitle =
        trim(
            (string) (
                $footerSettings['menu_title']
                ??
                'Menu'
            )
        );

    $supportTitle =
        trim(
            (string) (
                $footerSettings['support_title']
                ??
                'Support'
            )
        );

    $contactTitle =
        trim(
            (string) (
                $footerSettings['contact_title']
                ??
                'Kontak'
            )
        );

    $quickLinks =
        collect(
            $footerSettings['quick_links']
            ??
            [
                [
                    'label' => 'Beranda',
                    'url' => '/',
                ],
                [
                    'label' => 'Daftar Game',
                    'url' => '/games',
                ],
                [
                    'label' => 'Promo',
                    'url' => '/promo',
                ],
                [
                    'label' => 'Cek Transaksi',
                    'url' => '/cek-transaksi',
                ],
            ]
        )
            ->filter(
                fn (array $link): bool =>
                    filled(
                        $link['label'] ?? null
                    )
                    &&
                    filled(
                        $link['url'] ?? null
                    )
            )
            ->values()
            ->all();

    $supportLinks =
        collect(
            $footerSettings['support_links']
            ??
            [
                [
                    'label' => 'Pusat Bantuan',
                    'url' => $supportWhatsappUrl !== '' ? $supportWhatsappUrl : '#',
                    'external' => true,
                ],
                [
                    'label' => 'Status Transaksi',
                    'url' => '/cek-transaksi',
                    'external' => false,
                ],
                [
                    'label' => 'Berita & Info',
                    'url' => '/news',
                    'external' => false,
                ],
            ]
        )
            ->filter(
                fn (array $link): bool =>
                    filled(
                        $link['label'] ?? null
                    )
                    &&
                    filled(
                        $link['url'] ?? null
                    )
            )
            ->values()
            ->all();

    $socialLinks = [
        [
            'label' => 'Instagram',
            'url' => $instagramUrl,
            'icon' => 'IG',
        ],
        [
            'label' => 'TikTok',
            'url' => $tiktokUrl,
            'icon' => 'TT',
        ],
        [
            'label' => 'Facebook',
            'url' => $facebookUrl,
            'icon' => 'FB',
        ],
    ];

    $socialLinks =
        collect(
            $socialLinks
        )
            ->filter(
                fn (array $link): bool =>
                    filled(
                        $link['url']
                    )
            )
            ->values()
            ->all();

    $bottomBadges =
        collect(
            $footerSettings['bottom_badges']
            ??
            [
                'Secure Checkout',
                'Fast Delivery',
                $logoText,
            ]
        )
            ->filter(
                fn (mixed $badge): bool =>
                    filled(
                        $badge
                    )
            )
            ->values()
            ->all();
@endphp

<footer class="relative overflow-hidden border-t border-white/10 bg-slate-950">

    {{-- Background Decoration --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-violet-600/10 blur-3xl"></div>
        <div class="absolute -right-24 bottom-10 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
        <div class="absolute inset-0 bg-linear-to-br from-slate-950 via-slate-950 to-violet-950/30"></div>

    </div>

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">

        <div class="grid gap-10 lg:grid-cols-12">

            {{-- =====================================================
                BRAND INFO
            ====================================================== --}}
            <div class="lg:col-span-5">

                <x-ui.brand />

                @if ($footerText !== '')

                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-400">
                        {{ $footerText }}
                    </p>

                @endif

                @if ($showTaglineBadge && $siteTagline !== '')

                    <div class="mt-5 inline-flex rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.18em] text-violet-200">
                        {{ $siteTagline }}
                    </div>

                @endif

                {{-- Contact Cards --}}
                @if ($showContactCards)

                    <div class="mt-7 grid gap-3 sm:grid-cols-2">

                        @if ($supportWhatsapp !== '')

                            <a
                                href="{{ $supportWhatsappUrl ?: '#' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group rounded-3xl border border-white/10 bg-white/4 p-4 transition hover:border-emerald-400/30 hover:bg-emerald-500/10">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-500/10 text-lg">
                                        💬
                                    </div>

                                    <div class="min-w-0">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                            WhatsApp
                                        </p>

                                        <p class="mt-1 truncate text-sm font-black text-white">
                                            {{ $supportWhatsapp }}
                                        </p>

                                    </div>

                                </div>

                            </a>

                        @endif

                        @if ($supportEmail !== '')

                            <a
                                href="mailto:{{ $supportEmail }}"
                                class="group rounded-3xl border border-white/10 bg-white/4 p-4 transition hover:border-cyan-400/30 hover:bg-cyan-500/10">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 text-lg">
                                        ✉️
                                    </div>

                                    <div class="min-w-0">

                                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                            Email
                                        </p>

                                        <p class="mt-1 truncate text-sm font-black text-white">
                                            {{ $supportEmail }}
                                        </p>

                                    </div>

                                </div>

                            </a>

                        @endif

                    </div>

                @endif

            </div>

            {{-- =====================================================
                QUICK LINKS
            ====================================================== --}}
            <div class="lg:col-span-2">

                @if ($menuTitle !== '')

                    <h3 class="text-sm font-black uppercase tracking-[0.2em] text-white">
                        {{ $menuTitle }}
                    </h3>

                @endif

                <ul class="mt-5 space-y-3">

                    @foreach ($quickLinks as $link)

                        <li>
                            <a
                                href="{{ $link['url'] }}"
                                class="group inline-flex items-center gap-2 text-sm font-bold text-slate-400 transition hover:text-white">

                                <span class="h-1.5 w-1.5 rounded-full bg-slate-700 transition group-hover:bg-violet-400"></span>

                                {{ $link['label'] }}

                            </a>
                        </li>

                    @endforeach

                </ul>

            </div>

            {{-- =====================================================
                SUPPORT LINKS
            ====================================================== --}}
            <div class="lg:col-span-2">

                @if ($supportTitle !== '')

                    <h3 class="text-sm font-black uppercase tracking-[0.2em] text-white">
                        {{ $supportTitle }}
                    </h3>

                @endif

                <ul class="mt-5 space-y-3">

                    @foreach ($supportLinks as $link)

                        <li>
                            <a
                                href="{{ $link['url'] }}"
                                @if ($link['external'] ?? false)
                                    target="_blank"
                                    rel="noopener noreferrer"
                                @endif
                                class="group inline-flex items-center gap-2 text-sm font-bold text-slate-400 transition hover:text-white">

                                <span class="h-1.5 w-1.5 rounded-full bg-slate-700 transition group-hover:bg-cyan-400"></span>

                                {{ $link['label'] }}

                            </a>
                        </li>

                    @endforeach

                </ul>

            </div>

            {{-- =====================================================
                CONTACT DETAIL
            ====================================================== --}}
            <div class="lg:col-span-3">

                @if ($contactTitle !== '')

                    <h3 class="text-sm font-black uppercase tracking-[0.2em] text-white">
                        {{ $contactTitle }}
                    </h3>

                @endif

                @if ($showContactDetails)

                    <div class="mt-5 space-y-4">

                        @if ($supportPhone !== '')

                            <div class="flex gap-3">

                                <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/4 text-sm">
                                    ☎️
                                </div>

                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                        Telepon
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-slate-300">
                                        {{ $supportPhone }}
                                    </p>
                                </div>

                            </div>

                        @endif

                        @if ($supportOperatingHours !== '')

                            <div class="flex gap-3">

                                <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/4 text-sm">
                                    🕘
                                </div>

                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                        Jam Operasional
                                    </p>

                                    <p class="mt-1 text-sm font-bold leading-6 text-slate-300">
                                        {{ $supportOperatingHours }}
                                    </p>
                                </div>

                            </div>

                        @endif

                        @if ($supportAddress !== '')

                            <div class="flex gap-3">

                                <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/4 text-sm">
                                    📍
                                </div>

                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                        Alamat
                                    </p>

                                    <p class="mt-1 text-sm font-bold leading-6 text-slate-300">
                                        {{ $supportAddress }}
                                    </p>
                                </div>

                            </div>

                        @endif

                    </div>

                @endif

                {{-- Social Links --}}
                @if ($showSocialLinks && count($socialLinks) > 0)

                    <div class="mt-7">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Social Media
                        </p>

                        <div class="mt-3 flex flex-wrap gap-3">

                            @foreach ($socialLinks as $social)

                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="{{ $social['label'] }}"
                                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xs font-black text-slate-300 transition hover:border-violet-400/30 hover:bg-violet-500/10 hover:text-white">

                                    {{ $social['icon'] }}

                                </a>

                            @endforeach

                        </div>

                    </div>

                @endif

            </div>

        </div>

        {{-- =====================================================
            BOTTOM BAR
        ====================================================== --}}
        <div class="mt-12 border-t border-white/10 pt-6">

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <p class="text-sm font-semibold text-slate-500">
                    {{ $copyright }}
                </p>

                @if (count($bottomBadges) > 0)

                    <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-slate-500">

                        @foreach ($bottomBadges as $badge)

                            @if (! $loop->first)
                                <span class="h-1 w-1 rounded-full bg-slate-700"></span>
                            @endif

                            <span>
                                {{ $badge }}
                            </span>

                        @endforeach

                    </div>

                @endif

            </div>

        </div>

    </div>

</footer>
