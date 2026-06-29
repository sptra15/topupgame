@props([
    'href' => null,
    'subtitle' => null,
    'compact' => false,
    'logoText' => null,
    'logoUrl' => null,
])

@php
    /*
    |--------------------------------------------------------------------------
    | BRAND COMPONENT SYSTEM SETTINGS
    |--------------------------------------------------------------------------
    |
    | Komponen ini membaca data dari system_settings melalui helper:
    |
    | system_settings()
    |
    | Jika helper belum tersedia, komponen tetap aman menggunakan fallback.
    |
    */

    try {
        $settingsManager =
            function_exists('system_settings')
                ? system_settings()
                : app(\App\Support\SystemSettingManager::class);

        $brand =
            $settingsManager->brand();

        $siteName =
            $settingsManager->siteName();

        $siteTagline =
            $settingsManager->siteTagline();
    } catch (\Throwable $exception) {
        $brand = [
            'logo_text' =>
                config(
                    'app.name',
                    'IBAYSTORE'
                ),

            'logo_url' =>
                '',

            'primary_color' =>
                '#7C3AED',

            'secondary_color' =>
                '#06B6D4',

            'accent_color' =>
                '#F43F5E',
        ];

        $siteName =
            config(
                'app.name',
                'IBAYSTORE'
            );

        $siteTagline =
            'Instant Game Top Up';
    }

    $finalLogoText =
        trim(
            (string) (
                $logoText
                ??
                $brand['logo_text']
                ??
                $siteName
                ??
                'IBAYSTORE'
            )
        );

    $finalLogoText =
        $finalLogoText !== ''
            ? $finalLogoText
            : 'IBAYSTORE';

    $finalLogoUrl =
        trim(
            (string) (
                $logoUrl
                ??
                $brand['logo_url']
                ??
                ''
            )
        );

    $finalSubtitle =
        trim(
            (string) (
                $subtitle
                ??
                $siteTagline
                ??
                'Instant Game Top Up'
            )
        );

    $brandHref =
        $href
        ??
        (
            \Illuminate\Support\Facades\Route::has('home')
                ? route('home')
                : url('/')
        );

    $words =
        collect(
            preg_split(
                '/\s+/',
                str_replace(
                    [
                        '-',
                        '_',
                    ],
                    ' ',
                    $finalLogoText
                )
            )
            ?:
            []
        )
            ->filter()
            ->values();

    if ($words->count() >= 2) {
        $brandInitials =
            $words
                ->take(2)
                ->map(
                    fn (string $word): string =>
                        \Illuminate\Support\Str::upper(
                            \Illuminate\Support\Str::substr(
                                $word,
                                0,
                                1
                            )
                        )
                )
                ->implode('');
    } else {
        $brandInitials =
            \Illuminate\Support\Str::upper(
                \Illuminate\Support\Str::substr(
                    preg_replace(
                        '/[^A-Za-z0-9]/',
                        '',
                        $finalLogoText
                    )
                    ?:
                    'IB',
                    0,
                    2
                )
            );
    }

    $brandInitials =
        $brandInitials !== ''
            ? $brandInitials
            : 'IB';

    $logoParts =
        preg_split(
            '/\s+/',
            $finalLogoText
        )
        ?:
        [];

    $firstLogoPart =
        $logoParts[0]
        ??
        $finalLogoText;

    $remainingLogoPart =
        trim(
            str_replace(
                $firstLogoPart,
                '',
                $finalLogoText
            )
        );

    if (
        $remainingLogoPart === ''
        &&
        \Illuminate\Support\Str::length(
            $finalLogoText
        )
        > 4
    ) {
        $firstLogoPart =
            \Illuminate\Support\Str::substr(
                $finalLogoText,
                0,
                4
            );

        $remainingLogoPart =
            \Illuminate\Support\Str::substr(
                $finalLogoText,
                4
            );
    }

    $markSizeClass =
        $compact
            ? 'h-10 w-10 rounded-xl text-xs'
            : 'h-12 w-12 rounded-2xl text-sm';

    $titleSizeClass =
        $compact
            ? 'text-base'
            : 'text-lg';

    $subtitleClass =
        $compact
            ? 'text-[11px]'
            : 'text-xs';
@endphp

<a
    href="{{ $brandHref }}"
    {{ $attributes->merge([
        'class' => 'group flex min-w-0 items-center gap-3',
    ]) }}>

    {{-- =========================================================
        BRAND MARK / LOGO IMAGE
    ========================================================== --}}
    <div
        class="{{ $markSizeClass }} brand-mark relative flex shrink-0 items-center justify-center overflow-hidden border border-white/10 bg-linear-to-br from-violet-600 via-fuchsia-600 to-cyan-500 font-black text-white shadow-lg shadow-violet-950/30 transition group-hover:scale-105">

        @if ($finalLogoUrl !== '')

            <img
                src="{{ $finalLogoUrl }}"
                alt="{{ $finalLogoText }}"
                class="h-full w-full object-cover"
                loading="lazy"
                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">

            <span class="hidden">
                {{ $brandInitials }}
            </span>

        @else

            <span>
                {{ $brandInitials }}
            </span>

        @endif

    </div>

    {{-- =========================================================
        BRAND TEXT
    ========================================================== --}}
    <div class="min-w-0">

        <p class="truncate {{ $titleSizeClass }} font-black leading-tight text-white">

            {{ $firstLogoPart }}

            @if ($remainingLogoPart !== '')

                <span class="gradient-text">
                    {{ $remainingLogoPart }}
                </span>

            @endif

        </p>

        @if ($finalSubtitle !== '')

            <p class="mt-0.5 truncate {{ $subtitleClass }} font-semibold text-gray-500">

                {{ $finalSubtitle }}

            </p>

        @endif

    </div>

</a>