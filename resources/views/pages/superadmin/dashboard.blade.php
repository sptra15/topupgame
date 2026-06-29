@extends('layouts.superadmin')

@section('content')

@php
    $systemOverview = $systemOverview ?? [
        'status' => 'operational',
        'statusLabel' => 'All Systems Operational',
        'headline' => 'Sistem Berjalan Normal',
        'description' => 'Dashboard Super Admin aktif.',
        'databaseOnline' => true,
        'pendingJobs' => 0,
        'failedJobs' => 0,
        'inactiveIntegrations' => 0,
        'securityScore' => 100,
    ];

    $mainStats = $mainStats ?? [];
    $businessStats = $businessStats ?? [];
    $serviceStatuses = $serviceStatuses ?? [];
    $recentTransactions = $recentTransactions ?? [];
    $recentUsers = $recentUsers ?? [];
    $integrationStatuses = $integrationStatuses ?? [];
    $dailyTransactionChart = $dailyTransactionChart ?? [];
    $actionCenter = $actionCenter ?? [
        'cards' => [],
        'todayHighlights' => [],
        'recentImportantLogs' => [],
    ];
    $alerts = $alerts ?? [];

    $maxTransactions = collect($dailyTransactionChart)
        ->max('transactions') ?: 1;

    $toneClasses = [
        'violet' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
        'emerald' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
        'cyan' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
        'sky' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
        'fuchsia' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
    ];

    $alertClasses = [
        'success' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-100',
        'warning' => 'border-amber-400/20 bg-amber-500/10 text-amber-100',
        'danger' => 'border-rose-400/20 bg-rose-500/10 text-rose-100',
    ];

    $statusBadge = function (string $status): string {
        return match ($status) {
            'paid',
            'success',
            'completed',
            'processing' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',

            'pending',
            'waiting_payment' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',

            'failed',
            'expired',
            'cancelled',
            'canceled' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',

            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };
@endphp

<div class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div class="max-w-3xl">

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.24em] text-violet-200">
                        <span class="h-2 w-2 rounded-full {{ $systemOverview['status'] === 'operational' ? 'bg-emerald-400 shadow-emerald-400/40' : 'bg-amber-400 shadow-amber-400/40' }} shadow-lg"></span>
                        {{ $systemOverview['statusLabel'] }}
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Super Admin Dashboard
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                        {{ $systemOverview['description'] }}
                    </p>

                    <div class="mt-5 flex flex-wrap gap-3">

                        <a
                            href="{{ route('superadmin.admins.index') }}"
                            class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                            Admin Accounts
                        </a>

                        <a
                            href="{{ route('superadmin.roles.index') }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                            Roles & Permissions
                        </a>

                        <a
                            href="{{ route('superadmin.integrations.index') }}"
                            class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                            API Integrations
                        </a>

                        @if (Route::has('superadmin.notification-center.index'))

                            <a
                                href="{{ route('superadmin.notification-center.index') }}"
                                class="inline-flex items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10 px-5 py-3 text-sm font-black text-violet-200 transition hover:bg-violet-500/20">
                                Notification Center
                            </a>

                        @endif

                    </div>

                </div>

                <div class="w-full max-w-sm rounded-4xl border border-white/10 bg-slate-950/50 p-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                                Security Score
                            </p>

                            <p class="mt-2 text-4xl font-black text-white">
                                {{ $systemOverview['securityScore'] }}%
                            </p>
                        </div>

                        <div class="flex h-16 w-16 items-center justify-center rounded-3xl {{ $systemOverview['securityScore'] >= 80 ? 'border border-emerald-400/20 bg-emerald-500/10 text-emerald-200' : 'border border-amber-400/20 bg-amber-500/10 text-amber-200' }} text-3xl">
                            🛡️
                        </div>

                    </div>

                    <div class="mt-5 h-3 overflow-hidden rounded-full bg-white/10">
                        <div
                            class="h-full rounded-full {{ $systemOverview['securityScore'] >= 80 ? 'bg-emerald-400' : 'bg-amber-400' }}"
                            style="width: {{ $systemOverview['securityScore'] }}%">
                        </div>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-slate-400">
                        Score dihitung dari status database, failed jobs, dan integrasi yang nonaktif.
                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        ALERTS
    ========================================================== --}}
    <section class="grid gap-4 lg:grid-cols-2">

        @foreach ($alerts as $alert)

            <article class="rounded-3xl border p-5 {{ $alertClasses[$alert['type']] ?? $alertClasses['warning'] }}">

                <p class="font-black">
                    {{ $alert['title'] }}
                </p>

                <p class="mt-2 text-sm leading-6 opacity-80">
                    {{ $alert['message'] }}
                </p>

            </article>

        @endforeach

    </section>

    @include('pages.superadmin.partials.action-center', [
        'actionCenter' => $actionCenter,
    ])

    @include('pages.superadmin.partials.notification-security-card', [
        'notificationSecurityQuickCard' => $notificationSecurityQuickCard ?? [],
    ])

    @include('pages.superadmin.partials.notification-security-health-widget', [
        'notificationSecurityQuickCard' => $notificationSecurityQuickCard ?? [],
    ])

    {{-- =========================================================
        MAIN STATS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @foreach ($mainStats as $stat)

            @php
                $tone = $toneClasses[$stat['tone']] ?? $toneClasses['violet'];
            @endphp

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $stat['title'] }}
                        </p>

                        <p class="mt-4 text-3xl font-black text-white">
                            {{ $stat['value'] }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            {{ $stat['subtitle'] }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $tone }}">
                        {{ $stat['icon'] }}
                    </div>

                </div>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        BUSINESS OVERVIEW + CHART
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-3">

        <div class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 xl:col-span-2 sm:p-6">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h2 class="text-xl font-black text-white">
                        Transaksi 7 Hari Terakhir
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Grafik sederhana jumlah transaksi harian.
                    </p>
                </div>

                <a
                    href="{{ route('superadmin.transactions.index') }}"
                    class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                    Lihat Transaksi →
                </a>

            </div>

            <div class="mt-6 flex h-72 items-end gap-3 overflow-x-auto rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                @foreach ($dailyTransactionChart as $day)

                    @php
                        $height = max(8, round(($day['transactions'] / $maxTransactions) * 100));
                    @endphp

                    <div class="flex min-w-20 flex-1 flex-col items-center justify-end gap-3">

                        <div class="text-center">
                            <p class="text-xs font-black text-white">
                                {{ $day['transactions'] }}
                            </p>

                            <p class="mt-1 text-[0.68rem] font-bold text-slate-500">
                                {{ $day['revenueLabel'] }}
                            </p>
                        </div>

                        <div class="flex h-40 w-full items-end justify-center">
                            <div
                                class="w-8 rounded-t-2xl bg-linear-to-t from-violet-600 to-fuchsia-400 shadow-lg shadow-violet-500/20"
                                style="height: {{ $height }}%">
                            </div>
                        </div>

                        <p class="text-xs font-bold text-slate-400">
                            {{ $day['label'] }}
                        </p>

                    </div>

                @endforeach

            </div>

        </div>

        <div class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

            <h2 class="text-xl font-black text-white">
                Business Snapshot
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Ringkasan performa operasional.
            </p>

            <div class="mt-6 space-y-3">

                @foreach ([
                    ['label' => 'Pending Transactions', 'value' => $businessStats['pendingTransactions'] ?? 0, 'tone' => 'text-amber-300'],
                    ['label' => 'Processing Transactions', 'value' => $businessStats['processingTransactions'] ?? 0, 'tone' => 'text-cyan-300'],
                    ['label' => 'Failed Transactions', 'value' => $businessStats['failedTransactions'] ?? 0, 'tone' => 'text-rose-300'],
                    ['label' => 'Active Products', 'value' => $businessStats['activeProducts'] ?? 0, 'tone' => 'text-emerald-300'],
                    ['label' => 'Inactive Products', 'value' => $businessStats['inactiveProducts'] ?? 0, 'tone' => 'text-slate-300'],
                    ['label' => 'Active Promos', 'value' => $businessStats['activePromos'] ?? 0, 'tone' => 'text-fuchsia-300'],
                    ['label' => 'Active Payment Methods', 'value' => $businessStats['activePaymentMethods'] ?? 0, 'tone' => 'text-violet-300'],
                    ['label' => 'Paid Wallet Deposits', 'value' => $businessStats['paidWalletDeposits'] ?? 0, 'tone' => 'text-sky-300'],
                    ['label' => 'Paid Membership Orders', 'value' => $businessStats['paidMembershipOrders'] ?? 0, 'tone' => 'text-emerald-300'],
                ] as $item)

                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950/50 px-4 py-3">

                        <p class="text-sm font-bold text-slate-300">
                            {{ $item['label'] }}
                        </p>

                        <p class="text-sm font-black {{ $item['tone'] }}">
                            {{ number_format((int) $item['value'], 0, ',', '.') }}
                        </p>

                    </div>

                @endforeach

                <div class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-4">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-emerald-300">
                        Wallet Deposit Amount
                    </p>

                    <p class="mt-2 text-lg font-black text-white">
                        {{ $businessStats['walletDepositAmount'] ?? 'Rp 0' }}
                    </p>

                </div>

                <div class="rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-4">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-300">
                        Membership Revenue
                    </p>

                    <p class="mt-2 text-lg font-black text-white">
                        {{ $businessStats['membershipRevenue'] ?? 'Rp 0' }}
                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        SERVICE STATUS
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Service Status
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Status layanan utama aplikasi.
                </p>
            </div>

            <a
                href="{{ route('superadmin.system-health.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                System Health →
            </a>

        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">

            @foreach ($serviceStatuses as $service)

                <article class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div class="flex items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-2xl">
                                {{ $service['icon'] }}
                            </div>

                            <div>
                                <h3 class="font-black text-white">
                                    {{ $service['name'] }}
                                </h3>

                                <p class="mt-1 text-sm leading-6 text-slate-400">
                                    {{ $service['description'] }}
                                </p>
                            </div>

                        </div>

                        <span class="h-3 w-3 shrink-0 rounded-full {{ $service['healthy'] ? 'bg-emerald-400 shadow-emerald-400/40' : 'bg-rose-400 shadow-rose-400/40' }} shadow-lg"></span>

                    </div>

                    <div class="mt-5 flex items-center justify-between gap-4">

                        <span class="rounded-full border px-3 py-1.5 text-xs font-black {{ $service['healthy'] ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200' : 'border-rose-400/20 bg-rose-500/10 text-rose-200' }}">
                            {{ $service['status'] }}
                        </span>

                        <p class="text-xs font-bold text-slate-500">
                            {{ $service['meta'] }}
                        </p>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

    {{-- =========================================================
        RECENT TRANSACTIONS + USERS
    ========================================================== --}}
    <section class="grid gap-6 xl:grid-cols-2">

        <div class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">

                <div>
                    <h2 class="text-xl font-black text-white">
                        Recent Transactions
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Transaksi terbaru dari database.
                    </p>
                </div>

                <a
                    href="{{ url('/superadmin/transactions') }}"
                    class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                    Lihat →
                </a>

            </div>

            <div class="divide-y divide-white/10">

                @forelse ($recentTransactions as $transaction)

                    <div class="p-5 transition hover:bg-white/3">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">

                            <div>
                                <p class="font-black text-white">
                                    {{ $transaction['invoice'] }}
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    {{ $transaction['customer'] }} • {{ $transaction['game'] }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $transaction['product'] }}
                                </p>
                            </div>

                            <div class="sm:text-right">

                                <p class="font-black text-white">
                                    {{ $transaction['amount'] }}
                                </p>

                                <span class="mt-2 inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $statusBadge($transaction['status']) }}">
                                    {{ $transaction['statusLabel'] }}
                                </span>

                            </div>

                        </div>

                        <p class="mt-3 text-xs text-slate-500">
                            {{ $transaction['createdAt'] }}
                        </p>

                    </div>

                @empty

                    <div class="p-8 text-center text-sm text-slate-400">
                        Belum ada transaksi.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">

                <div>
                    <h2 class="text-xl font-black text-white">
                        Recent Users
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        User dan admin terbaru.
                    </p>
                </div>

                <a
                    href="{{ route('superadmin.customers.index') }}"
                    class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                    Customers →
                </a>

            </div>

            <div class="divide-y divide-white/10">

                @forelse ($recentUsers as $user)

                    <div class="flex items-center justify-between gap-4 p-5 transition hover:bg-white/3">

                        <div class="flex min-w-0 items-center gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-500 to-fuchsia-500 text-sm font-black text-white">
                                {{ $user['initial'] }}
                            </div>

                            <div class="min-w-0">
                                <p class="truncate font-black text-white">
                                    {{ $user['name'] }}
                                </p>

                                <p class="mt-1 truncate text-sm text-slate-400">
                                    {{ $user['email'] }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $user['createdAt'] }}
                                </p>
                            </div>

                        </div>

                        <div class="text-right">

                            <span class="rounded-full border border-white/10 bg-white/4 px-3 py-1.5 text-xs font-black text-slate-300">
                                {{ $user['role'] }}
                            </span>

                            <p class="mt-2 text-xs font-bold {{ $user['status'] === 'active' ? 'text-emerald-300' : 'text-rose-300' }}">
                                {{ Str::headline($user['status']) }}
                            </p>

                        </div>

                    </div>

                @empty

                    <div class="p-8 text-center text-sm text-slate-400">
                        Belum ada user.
                    </div>

                @endforelse

            </div>

        </div>

    </section>

    {{-- =========================================================
        INTEGRATION STATUS
    ========================================================== --}}
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    API Integrations
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Status koneksi provider payment dan supplier.
                </p>
            </div>

            <a
                href="{{ url('/superadmin/api-integrations') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Kelola Integrasi →
            </a>

        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">

            @forelse ($integrationStatuses as $integration)

                <article class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <h3 class="font-black text-white">
                                {{ $integration['label'] }}
                            </h3>

                            <p class="mt-1 text-sm text-slate-400">
                                Service: {{ $integration['service'] }}
                            </p>
                        </div>

                        <span class="rounded-full border px-3 py-1.5 text-xs font-black {{ $integration['isActive'] ? 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200' : 'border-rose-400/20 bg-rose-500/10 text-rose-200' }}">
                            {{ $integration['isActive'] ? 'Active' : 'Inactive' }}
                        </span>

                    </div>

                    <div class="mt-5 space-y-2 text-sm">

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-500">
                                Environment
                            </span>
                            <span class="font-bold text-slate-200">
                                {{ $integration['environment'] }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-500">
                                Last Test
                            </span>
                            <span class="font-bold text-slate-200">
                                {{ $integration['lastTestStatus'] }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-500">
                                Tested At
                            </span>
                            <span class="font-bold text-slate-200">
                                {{ $integration['lastTestedAt'] }}
                            </span>
                        </div>

                    </div>

                </article>

            @empty

                <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-8 text-center text-sm text-slate-400 md:col-span-2 xl:col-span-3">
                    Belum ada konfigurasi integrasi.
                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
