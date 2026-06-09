@props([
    'title' => 'Page Title',
    'description' => '',
    'icon' => '📄',
    'eyebrow' => null,
])

<header class="app-page-header">

    <div class="flex min-w-0 items-start gap-4">

        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-2xl shadow-lg shadow-violet-950/20 sm:h-16 sm:w-16 sm:text-3xl">

            {{ $icon }}

        </div>

        <div class="min-w-0">

            @if ($eyebrow)

                <p class="app-kicker">
                    {{ $eyebrow }}
                </p>

            @endif

            <h1 class="app-title wrap-break-word {{ $eyebrow ? 'mt-2' : '' }}">

                {{ $title }}

            </h1>

            @if ($description)

                <p class="app-description mt-3">

                    {{ $description }}

                </p>

            @endif

        </div>

    </div>

    @isset($action)

        <div class="app-page-header-actions">

            {{ $action }}

        </div>

    @endisset

</header>
