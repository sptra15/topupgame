@php
    $actionCenter = $actionCenter ?? [
        'cards' => [],
        'todayHighlights' => [],
        'recentImportantLogs' => [],
    ];

    $cards = $actionCenter['cards'] ?? [];
    $todayHighlights = $actionCenter['todayHighlights'] ?? [];
    $recentImportantLogs = $actionCenter['recentImportantLogs'] ?? [];

    $actionToneClasses = [
        'emerald' => [
            'card' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'button' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200 hover:bg-emerald-500/20',
        ],
        'amber' => [
            'card' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'button' => 'border-amber-400/20 bg-amber-500/10 text-amber-200 hover:bg-amber-500/20',
        ],
        'orange' => [
            'card' => 'border-orange-400/20 bg-orange-500/10 text-orange-200',
            'button' => 'border-orange-400/20 bg-orange-500/10 text-orange-200 hover:bg-orange-500/20',
        ],
        'rose' => [
            'card' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            'button' => 'border-rose-400/20 bg-rose-500/10 text-rose-200 hover:bg-rose-500/20',
        ],
        'violet' => [
            'card' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            'button' => 'border-violet-400/20 bg-violet-500/10 text-violet-200 hover:bg-violet-500/20',
        ],
        'cyan' => [
            'card' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            'button' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200 hover:bg-cyan-500/20',
        ],
        'slate' => [
            'card' => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
            'button' => 'border-slate-400/20 bg-slate-500/10 text-slate-200 hover:bg-slate-500/20',
        ],
    ];
@endphp

<section class="space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

        <div>

            <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-amber-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-amber-200">
                <span class="h-2 w-2 rounded-full bg-amber-400 shadow-lg shadow-amber-400/40"></span>
                Super Admin Action Center
            </div>

            <h2 class="mt-4 text-2xl font-black text-white">
                Pusat Tindakan Penting
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-7 text-slate-400">
                Ringkasan transaksi yang perlu dicek, audit penting hari ini, status queue, dan integrasi yang membutuhkan perhatian Super Admin.
            </p>

        </div>

        <div class="flex flex-wrap gap-3">

            @if (Route::has('superadmin.transactions.audit.index'))

                <a
                    href="{{ route('superadmin.transactions.audit.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-5 py-3 text-sm font-black text-cyan-200 transition hover:bg-cyan-500/20">
                    Audit Timeline
                </a>

            @endif

            @if (Route::has('superadmin.transactions.manual-review.index'))

                <a
                    href="{{ route('superadmin.transactions.manual-review.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-amber-400/20 bg-amber-500/10 px-5 py-3 text-sm font-black text-amber-200 transition hover:bg-amber-500/20">
                    Manual Review
                </a>

            @endif

            @if (Route::has('superadmin.notification-center.index'))

                <a
                    href="{{ route('superadmin.notification-center.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-3 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                    Notification Center
                </a>

            @endif

        </div>

    </div>

    {{-- =========================================================
        ACTION CARDS
    ========================================================== --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

        @foreach ($cards as $card)

            @php
                $tone = $actionToneClasses[$card['tone'] ?? 'slate'] ?? $actionToneClasses['slate'];
                $value = (int) ($card['value'] ?? 0);
            @endphp

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $card['title'] ?? '-' }}
                        </p>

                        <p class="mt-4 text-3xl font-black text-white">
                            {{ number_format($value, 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-sm leading-6 text-slate-400">
                            {{ $card['description'] ?? '-' }}
                        </p>

                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $tone['card'] }}">
                        {{ $card['icon'] ?? '•' }}
                    </div>

                </div>

                @if (! empty($card['url']))

                    <a
                        href="{{ $card['url'] }}"
                        class="mt-5 inline-flex w-full items-center justify-center rounded-2xl border px-4 py-3 text-sm font-black transition {{ $tone['button'] }}">
                        {{ $card['button'] ?? 'Buka' }}
                    </a>

                @else

                    <div class="mt-5 rounded-2xl border border-slate-400/20 bg-slate-500/10 px-4 py-3 text-center text-sm font-black text-slate-400">
                        Route belum tersedia
                    </div>

                @endif

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        TODAY HIGHLIGHTS + RECENT IMPORTANT LOGS
    ========================================================== --}}
    <div class="grid gap-6 xl:grid-cols-3">

        <article class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <div>

                <h3 class="text-xl font-black text-white">
                    Audit Hari Ini
                </h3>

                <p class="mt-1 text-sm text-slate-400">
                    Ringkasan aktivitas penting berdasarkan transaction logs hari ini.
                </p>

            </div>

            <div class="mt-6 space-y-3">

                @forelse ($todayHighlights as $highlight)

                    @php
                        $tone = $actionToneClasses[$highlight['tone'] ?? 'slate'] ?? $actionToneClasses['slate'];
                    @endphp

                    <a
                        href="{{ $highlight['url'] ?? '#' }}"
                        class="flex items-center justify-between gap-4 rounded-3xl border border-white/10 bg-slate-950/50 p-4 transition hover:bg-white/5">

                        <div class="flex min-w-0 items-center gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border text-xl {{ $tone['card'] }}">
                                {{ $highlight['icon'] ?? '•' }}
                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-black text-white">
                                    {{ $highlight['label'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Klik untuk membuka audit terkait
                                </p>

                            </div>

                        </div>

                        <p class="text-xl font-black text-white">
                            {{ number_format((int) ($highlight['value'] ?? 0), 0, ',', '.') }}
                        </p>

                    </a>

                @empty

                    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-6 text-center text-sm text-slate-400">
                        Belum ada audit penting hari ini.
                    </div>

                @endforelse

            </div>

        </article>

        <article class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10 xl:col-span-2">

            <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h3 class="text-xl font-black text-white">
                        Log Penting Terbaru
                    </h3>

                    <p class="mt-1 text-sm text-slate-400">
                        Aktivitas transaksi yang paling perlu diperhatikan.
                    </p>

                </div>

                @if (Route::has('superadmin.transactions.audit.index'))

                    <a
                        href="{{ route('superadmin.transactions.audit.index') }}"
                        class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                        Lihat Semua →
                    </a>

                @endif

            </div>

            <div class="divide-y divide-white/10">

                @forelse ($recentImportantLogs as $log)

                    @php
                        $tone = $actionToneClasses[$log['tone'] ?? 'slate'] ?? $actionToneClasses['slate'];
                    @endphp

                    <article class="p-5 transition hover:bg-white/3">

                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="inline-flex rounded-full border px-3 py-1 text-[10px] font-black uppercase tracking-widest {{ $tone['card'] }}">
                                        {{ $log['eventLabel'] ?? '-' }}
                                    </span>

                                    <span class="text-xs font-bold text-slate-500">
                                        {{ $log['createdAt'] ?? '-' }}
                                    </span>

                                </div>

                                <p class="mt-3 font-black text-white">
                                    {{ $log['invoice'] ?? '-' }}
                                </p>

                                <p class="mt-1 text-sm leading-6 text-slate-400">
                                    {{ $log['message'] ?? '-' }}
                                </p>

                                <div class="mt-3 grid gap-2 text-xs text-slate-500 sm:grid-cols-2">

                                    <p>
                                        Customer:
                                        <span class="font-bold text-slate-300">
                                            {{ $log['customer'] ?? '-' }}
                                        </span>
                                    </p>

                                    <p>
                                        Game:
                                        <span class="font-bold text-slate-300">
                                            {{ $log['game'] ?? '-' }}
                                        </span>
                                    </p>

                                    <p>
                                        Status:
                                        <span class="font-bold text-slate-300">
                                            {{ $log['fromStatus'] ?? '-' }}
                                            →
                                            {{ $log['toStatus'] ?? '-' }}
                                        </span>
                                    </p>

                                    <p>
                                        Total:
                                        <span class="font-bold text-slate-300">
                                            {{ $log['amount'] ?? 'Rp 0' }}
                                        </span>
                                    </p>

                                </div>

                            </div>

                            <div class="flex shrink-0 flex-wrap gap-2 lg:justify-end">

                                @if (! empty($log['auditUrl']))

                                    <a
                                        href="{{ $log['auditUrl'] }}"
                                        class="inline-flex items-center justify-center rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-4 py-2 text-xs font-black text-cyan-200 transition hover:bg-cyan-500/20">
                                        Audit
                                    </a>

                                @endif

                                @if (! empty($log['transactionUrl']))

                                    <a
                                        href="{{ $log['transactionUrl'] }}"
                                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/8">
                                        Transaksi
                                    </a>

                                @endif

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="p-8 text-center text-sm text-slate-400">
                        Belum ada log penting terbaru.
                    </div>

                @endforelse

            </div>

        </article>

    </div>

</section>