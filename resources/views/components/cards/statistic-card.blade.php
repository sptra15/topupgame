@php
    $title = $title ?? 'Statistic';
    $value = $value ?? '0';
    $growth = $growth ?? null;
    $icon = $icon ?? '📊';
@endphp

<article class="rounded-3xl border border-white/10 bg-slate-900 p-5 transition hover:-translate-y-1 hover:border-violet-500/40 hover:bg-slate-900/80 sm:p-6">

    <div class="flex items-start justify-between gap-4">

        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
            {{ $icon }}
        </div>

        @if($growth !== null)

            <span class="inline-flex items-center gap-1 rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-400">

                ↑ {{ $growth }}%

            </span>

        @endif

    </div>

    <p class="mt-6 text-sm text-gray-400">
        {{ $title }}
    </p>

    <h3 class="mt-2 wrap-break-word text-3xl font-black">
        {{ $value }}
    </h3>

</article>