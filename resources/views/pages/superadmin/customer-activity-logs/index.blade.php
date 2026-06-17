@extends('layouts.superadmin')

@section('content')

@php
    $logs = $logs ?? collect();
    $logData = $logData ?? [];
    $stats = $stats ?? [];
    $filters = $filters ?? [];
    $eventOptions = $eventOptions ?? [];
    $statusOptions = $statusOptions ?? [];
    $actors = $actors ?? collect();
    $customers = $customers ?? collect();

    $statusBadgeClass = function (?string $status): string {
        return match ($status) {
            'active' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'inactive' => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
            'suspended' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $eventBadgeClass = function (?string $event): string {
        return match ($event) {
            'customer_status_updated' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };
@endphp

<div
    x-data="superAdminCustomerActivityLogsPage(@js($logData))"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-gradient-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div>

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-violet-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></span>
                        Audit Trail
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Customer Activity Logs
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau semua aktivitas customer seperti suspend, activate, inactive, actor yang melakukan perubahan,
                        IP address, user agent, dan catatan audit dari panel Super Admin.
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.customers.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/[0.08]">
                        ← Customers
                    </a>

                    <a
                        href="{{ route('superadmin.customer-activity-logs.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                        Refresh
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================================
        FLASH MESSAGE
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-3xl border border-emerald-400/20 bg-emerald-500/10 px-5 py-4 text-sm font-bold text-emerald-100">
            {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm font-bold text-rose-100">
            {{ session('error') }}
        </div>

    @endif

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6">

        @foreach ([
            [
                'label' => 'Total Logs',
                'value' => $stats['total'] ?? 0,
                'desc' => 'Semua log customer',
                'icon' => '📋',
                'class' => 'text-violet-300 border-violet-400/20 bg-violet-500/10',
            ],
            [
                'label' => 'Today',
                'value' => $stats['today'] ?? 0,
                'desc' => 'Log hari ini',
                'icon' => '📅',
                'class' => 'text-cyan-300 border-cyan-400/20 bg-cyan-500/10',
            ],
            [
                'label' => 'Status Updated',
                'value' => $stats['status_updated'] ?? 0,
                'desc' => 'Perubahan status',
                'icon' => '🔁',
                'class' => 'text-fuchsia-300 border-fuchsia-400/20 bg-fuchsia-500/10',
            ],
            [
                'label' => 'Activated',
                'value' => $stats['active_changes'] ?? 0,
                'desc' => 'Diaktifkan',
                'icon' => '✅',
                'class' => 'text-emerald-300 border-emerald-400/20 bg-emerald-500/10',
            ],
            [
                'label' => 'Inactive',
                'value' => $stats['inactive_changes'] ?? 0,
                'desc' => 'Dinonaktifkan',
                'icon' => '💤',
                'class' => 'text-slate-300 border-slate-400/20 bg-slate-500/10',
            ],
            [
                'label' => 'Suspended',
                'value' => $stats['suspended_changes'] ?? 0,
                'desc' => 'Disuspend',
                'icon' => '🚫',
                'class' => 'text-rose-300 border-rose-400/20 bg-rose-500/10',
            ],
        ] as $item)

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-4 text-2xl font-black text-white">
                            {{ number_format((int) $item['value'], 0, ',', '.') }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            {{ $item['desc'] }}
                        </p>
                    </div>

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-2xl {{ $item['class'] }}">
                        {{ $item['icon'] }}
                    </div>

                </div>

            </article>

        @endforeach

    </section>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Filter Activity Logs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari berdasarkan customer, actor, event, pesan log, status tujuan, dan tanggal.
                </p>
            </div>

            <a
                href="{{ route('superadmin.customer-activity-logs.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.customer-activity-logs.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-6">

            <div class="xl:col-span-2">
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Customer, actor, event, atau pesan..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Event
                </label>

                <select
                    name="event"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Event
                    </option>

                    @foreach ($eventOptions as $eventValue => $eventLabel)

                        <option
                            value="{{ $eventValue }}"
                            @selected(($filters['event'] ?? '') === $eventValue)>
                            {{ $eventLabel }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    To Status
                </label>

                <select
                    name="to_status"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Status
                    </option>

                    @foreach ($statusOptions as $statusValue => $statusLabel)

                        <option
                            value="{{ $statusValue }}"
                            @selected(($filters['to_status'] ?? '') === $statusValue)>
                            {{ $statusLabel }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Actor
                </label>

                <select
                    name="actor_user_id"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="0">
                        Semua Actor
                    </option>

                    @foreach ($actors as $actor)

                        <option
                            value="{{ $actor->id }}"
                            @selected((int) ($filters['actor_user_id'] ?? 0) === (int) $actor->id)>
                            {{ $actor->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Customer
                </label>

                <select
                    name="user_id"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="0">
                        Semua Customer
                    </option>

                    @foreach ($customers as $customer)

                        <option
                            value="{{ $customer->id }}"
                            @selected((int) ($filters['user_id'] ?? 0) === (int) $customer->id)>
                            {{ $customer->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="date_from"
                    value="{{ $filters['date_from'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="date_to"
                    value="{{ $filters['date_to'] ?? '' }}"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>

            <div class="flex items-end xl:col-span-6">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500 sm:w-auto">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <section class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Daftar Activity Logs
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Menampilkan log terbaru berdasarkan filter aktif.
                </p>
            </div>

            <div class="rounded-full border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-black text-slate-300">
                {{ method_exists($logs, 'total') ? number_format($logs->total(), 0, ',', '.') : 0 }} data
            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-white/10">

                <thead class="bg-slate-950/50">

                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Customer
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Actor
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Event
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Status Change
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Message
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Date
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Aksi
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($logs as $log)

                        <tr class="transition hover:bg-white/[0.03]">

                            <td class="px-5 py-5 align-top">

                                <div class="flex min-w-56 items-center gap-4">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-xs font-black text-white">
                                        {{ $log->customer?->initials() ?: '?' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="truncate font-black text-white">
                                            {{ $log->customer?->name ?: 'Deleted Customer' }}
                                        </p>

                                        <p class="mt-1 truncate text-xs text-slate-500">
                                            {{ $log->customer?->email ?: '-' }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="flex min-w-56 items-center gap-4">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-xs font-black text-slate-200">
                                        {{ $log->actor?->initials() ?: 'S' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="truncate font-black text-white">
                                            {{ $log->actor?->name ?: 'System' }}
                                        </p>

                                        <p class="mt-1 truncate text-xs text-slate-500">
                                            {{ $log->actor?->email ?: '-' }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $eventBadgeClass($log->event) }}">
                                    {{ $log->eventLabel() }}
                                </span>

                                <p class="mt-2 text-xs text-slate-500">
                                    IP: {{ $log->ip_address ?: '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $statusBadgeClass($log->from_status) }}">
                                        {{ $log->fromStatusLabel() }}
                                    </span>

                                    <span class="text-slate-500">
                                        →
                                    </span>

                                    <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $statusBadgeClass($log->to_status) }}">
                                        {{ $log->toStatusLabel() }}
                                    </span>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="max-w-sm text-sm leading-6 text-slate-300">
                                    {{ \Illuminate\Support\Str::limit($log->message ?: '-', 120) }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="text-sm font-bold text-slate-200">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->translatedFormat('H:i') }} WIB
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="flex justify-end gap-2">

                                    <button
                                        type="button"
                                        @click="openDetail({{ $log->id }})"
                                        class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/[0.08]">
                                        Detail
                                    </button>

                                    @if ($log->customer)

                                        <a
                                            href="{{ route('superadmin.customers.index', ['search' => $log->customer->email]) }}"
                                            class="rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                                            Customer
                                        </a>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/[0.04] text-3xl">
                                        🔍
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Activity log tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Belum ada log customer atau filter yang digunakan terlalu spesifik.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if (method_exists($logs, 'links'))

            <div class="border-t border-white/10 px-5 py-5">
                {{ $logs->links() }}
            </div>

        @endif

    </section>

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="detailOpen"
        x-transition.opacity
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-[2rem] border border-white/10 bg-slate-950 shadow-2xl shadow-black">

            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-slate-950/95 px-6 py-5 backdrop-blur">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-300">
                        Activity Log Detail
                    </p>

                    <h3 class="mt-1 text-xl font-black text-white" x-text="selected?.event_label || '-'"></h3>
                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-xl text-slate-300 transition hover:bg-white/[0.08]">
                    ×
                </button>

            </div>

            <div class="space-y-6 p-6" x-show="selected">

                {{-- SUMMARY --}}
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Event
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.event_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            From Status
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.from_status_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            To Status
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.to_status_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Created At
                        </p>
                        <p class="mt-3 text-sm font-black leading-6 text-white" x-text="selected?.created_at"></p>
                    </div>

                </div>

                {{-- CUSTOMER + ACTOR --}}
                <div class="grid gap-6 xl:grid-cols-2">

                    <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                        <h4 class="text-lg font-black text-white">
                            Customer
                        </h4>

                        <div class="mt-5 flex items-center gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-sm font-black text-white" x-text="selected?.customer?.initial"></div>

                            <div class="min-w-0">

                                <p class="truncate font-black text-white" x-text="selected?.customer?.name"></p>

                                <p class="mt-1 truncate text-sm text-slate-500" x-text="selected?.customer?.email"></p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Role:
                                    <span x-text="selected?.customer?.role"></span>
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Current Status:
                                    <span x-text="selected?.customer?.status"></span>
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                        <h4 class="text-lg font-black text-white">
                            Actor
                        </h4>

                        <div class="mt-5 flex items-center gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-sm font-black text-slate-200" x-text="selected?.actor?.initial"></div>

                            <div class="min-w-0">

                                <p class="truncate font-black text-white" x-text="selected?.actor?.name"></p>

                                <p class="mt-1 truncate text-sm text-slate-500" x-text="selected?.actor?.email"></p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Role:
                                    <span x-text="selected?.actor?.role"></span>
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- MESSAGE --}}
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                    <h4 class="text-lg font-black text-white">
                        Message
                    </h4>

                    <p class="mt-4 text-sm leading-7 text-slate-300" x-text="selected?.message"></p>

                </div>

                {{-- TECHNICAL INFO --}}
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                    <h4 class="text-lg font-black text-white">
                        Technical Information
                    </h4>

                    <div class="mt-5 space-y-3 text-sm">

                        <div class="flex flex-col gap-1 sm:flex-row sm:justify-between sm:gap-4">
                            <span class="text-slate-500">IP Address</span>
                            <span class="font-bold text-slate-200" x-text="selected?.ip_address"></span>
                        </div>

                        <div class="flex flex-col gap-1 sm:flex-row sm:justify-between sm:gap-4">
                            <span class="text-slate-500">User Agent</span>
                            <span class="break-all font-bold text-slate-200" x-text="selected?.user_agent"></span>
                        </div>

                        <div class="flex flex-col gap-1 sm:flex-row sm:justify-between sm:gap-4">
                            <span class="text-slate-500">Raw Event</span>
                            <span class="font-bold text-slate-200" x-text="selected?.event"></span>
                        </div>

                    </div>

                </div>

                {{-- CONTEXT JSON --}}
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.03] p-5">

                    <h4 class="text-lg font-black text-white">
                        Context JSON
                    </h4>

                    <pre class="mt-5 max-h-80 overflow-auto rounded-3xl border border-white/10 bg-slate-950 p-5 text-xs leading-6 text-slate-300" x-text="JSON.stringify(selected?.context_json || {}, null, 2)"></pre>

                </div>

            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function superAdminCustomerActivityLogsPage(logs) {
        return {
            logs: logs || {},

            selected: null,

            detailOpen: false,

            findLog(id) {
                return this.logs[id] || null;
            },

            openDetail(id) {
                this.selected = this.findLog(id);

                if (!this.selected) {
                    return;
                }

                this.detailOpen = true;
            },

            closeModals() {
                this.detailOpen = false;
            },
        };
    }
</script>
@endpush

@endsection
