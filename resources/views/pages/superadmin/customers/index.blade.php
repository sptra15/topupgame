@extends('layouts.superadmin')

@section('content')

@php
    $customers = $customers ?? collect();
    $customerData = $customerData ?? [];
    $stats = $stats ?? [];
    $filters = $filters ?? [];
    $roleOptions = $roleOptions ?? [];
    $statusOptions = $statusOptions ?? [];
    $membershipOptions = $membershipOptions ?? [];

    $statusBadgeClass = function (?string $status): string {
        return match ($status) {
            'active' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'inactive' => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
            'suspended' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $roleBadgeClass = function (?string $role): string {
        return match ($role) {
            'Member' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            'User' => 'border-sky-400/20 bg-sky-500/10 text-sky-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $membershipBadgeClass = function (?string $membership): string {
        return match ($membership) {
            'member' => 'border-violet-400/20 bg-violet-500/10 text-violet-200',
            'expired' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'regular' => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };

    $transactionStatusClass = function (?string $status): string {
        return match ($status) {
            'pending' => 'border-amber-400/20 bg-amber-500/10 text-amber-200',
            'paid' => 'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',
            'processing' => 'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',
            'success' => 'border-green-400/20 bg-green-500/10 text-green-200',
            'failed' => 'border-rose-400/20 bg-rose-500/10 text-rose-200',
            'expired' => 'border-orange-400/20 bg-orange-500/10 text-orange-200',
            'cancelled', 'canceled' => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
            'refunded' => 'border-fuchsia-400/20 bg-fuchsia-500/10 text-fuchsia-200',
            default => 'border-slate-400/20 bg-slate-500/10 text-slate-200',
        };
    };
@endphp

<div
    x-data="superAdminCustomersPage(@js($customerData))"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/20">

        <div class="relative overflow-hidden p-6 sm:p-8">

            <div class="absolute inset-0 bg-linear-to-br from-violet-600/20 via-fuchsia-500/10 to-cyan-500/10"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-violet-500/20 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">

                <div>

                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-violet-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/40"></span>
                        Customer Management
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                        Customers
                    </h1>

                    <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300">
                        Pantau customer role user dan member, saldo wallet, status membership, total transaksi,
                        total spending, riwayat transaksi, dan mutasi wallet terbaru.
                    </p>

                </div>

                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('superadmin.dashboard') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                        ← Dashboard
                    </a>

                    <a
                        href="{{ route('superadmin.customers.index') }}"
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

    @if ($errors->any())

        <div class="rounded-3xl border border-rose-400/20 bg-rose-500/10 px-5 py-4 text-sm text-rose-100">

            <p class="font-black">
                Ada validasi yang perlu diperbaiki:
            </p>

            <ul class="mt-3 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach ([
            [
                'label' => 'Total Customers',
                'value' => $stats['total'] ?? 0,
                'desc' => 'User dan member',
                'icon' => '👥',
                'class' => 'text-violet-300 border-violet-400/20 bg-violet-500/10',
            ],
            [
                'label' => 'Active',
                'value' => $stats['active'] ?? 0,
                'desc' => 'Akun aktif',
                'icon' => '✅',
                'class' => 'text-emerald-300 border-emerald-400/20 bg-emerald-500/10',
            ],
            [
                'label' => 'Suspended',
                'value' => $stats['suspended'] ?? 0,
                'desc' => 'Akun ditahan',
                'icon' => '🚫',
                'class' => 'text-rose-300 border-rose-400/20 bg-rose-500/10',
            ],
            [
                'label' => 'Members',
                'value' => $stats['members'] ?? 0,
                'desc' => 'Customer member',
                'icon' => '👑',
                'class' => 'text-fuchsia-300 border-fuchsia-400/20 bg-fuchsia-500/10',
            ],
            [
                'label' => 'Regular Users',
                'value' => $stats['users'] ?? 0,
                'desc' => 'Customer biasa',
                'icon' => '🙂',
                'class' => 'text-sky-300 border-sky-400/20 bg-sky-500/10',
            ],
            [
                'label' => 'Inactive',
                'value' => $stats['inactive'] ?? 0,
                'desc' => 'Akun nonaktif',
                'icon' => '💤',
                'class' => 'text-slate-300 border-slate-400/20 bg-slate-500/10',
            ],
            [
                'label' => 'Wallet Balance',
                'value' => $stats['wallet_balance'] ?? 'Rp 0',
                'desc' => 'Total saldo customer',
                'icon' => '💳',
                'class' => 'text-cyan-300 border-cyan-400/20 bg-cyan-500/10',
            ],
            [
                'label' => 'Total Spending',
                'value' => $stats['total_spending'] ?? 'Rp 0',
                'desc' => 'Paid + processing + success',
                'icon' => '📈',
                'class' => 'text-emerald-300 border-emerald-400/20 bg-emerald-500/10',
            ],
        ] as $item)

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-4 text-2xl font-black text-white">
                            {{ is_numeric($item['value']) ? number_format((int) $item['value'], 0, ',', '.') : $item['value'] }}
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
    <section class="rounded-4xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10 sm:p-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Filter Customers
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari customer berdasarkan nama, email, role, status akun, dan status membership.
                </p>
            </div>

            <a
                href="{{ route('superadmin.customers.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.customers.index') }}"
            class="mt-6 grid gap-4 xl:grid-cols-5">

            <div class="xl:col-span-2">
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Nama customer atau email..."
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Role
                </label>

                <select
                    name="role"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Role
                    </option>

                    @foreach ($roleOptions as $roleValue => $roleLabel)

                        <option
                            value="{{ $roleValue }}"
                            @selected(($filters['role'] ?? '') === $roleValue)>
                            {{ $roleLabel }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Status
                </label>

                <select
                    name="status"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Status
                    </option>

                    @foreach ($statusOptions as $statusValue => $statusLabel)

                        <option
                            value="{{ $statusValue }}"
                            @selected(($filters['status'] ?? '') === $statusValue)>
                            {{ $statusLabel }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div>
                <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                    Membership
                </label>

                <select
                    name="membership_status"
                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

                    <option value="">
                        Semua Membership
                    </option>

                    @foreach ($membershipOptions as $membershipValue => $membershipLabel)

                        <option
                            value="{{ $membershipValue }}"
                            @selected(($filters['membership_status'] ?? '') === $membershipValue)>
                            {{ $membershipLabel }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="flex items-end xl:col-span-5">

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
    <section class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Daftar Customers
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Menampilkan customer role user dan member berdasarkan filter aktif.
                </p>
            </div>

            <div class="rounded-full border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-300">
                {{ method_exists($customers, 'total') ? number_format($customers->total(), 0, ',', '.') : 0 }} data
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
                            Role
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Status
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Wallet
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Transactions
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Spending
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Aksi
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($customers as $customer)

                        @php
                            $mappedCustomer = $customerData[$customer->id] ?? null;
                            $roleLabel = $mappedCustomer['role_label'] ?? ($customer->hasRole('member') ? 'Member' : 'User');
                            $membershipStatus = $customer->membership_status ?: 'regular';
                        @endphp

                        <tr class="transition hover:bg-white/3">

                            <td class="px-5 py-5 align-top">

                                <div class="flex min-w-64 items-center gap-4">

                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-500 to-fuchsia-500 text-sm font-black text-white">
                                        {{ $customer->initials() }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="truncate font-black text-white">
                                            {{ $customer->name }}
                                        </p>

                                        <p class="mt-1 truncate text-xs text-slate-500">
                                            {{ $customer->email }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Bergabung:
                                            {{ $customer->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $roleBadgeClass($roleLabel) }}">
                                    {{ $roleLabel === 'Member' ? '👑' : '🙂' }}
                                    {{ $roleLabel }}
                                </span>

                                <div class="mt-2">
                                    <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $membershipBadgeClass($membershipStatus) }}">
                                        {{ \Illuminate\Support\Str::headline($membershipStatus) }}
                                    </span>
                                </div>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-black {{ $statusBadgeClass($customer->status) }}">
                                    {{ \Illuminate\Support\Str::headline($customer->status) }}
                                </span>

                                <p class="mt-2 text-xs text-slate-500">
                                    Login:
                                    {{ $customer->last_login_at ? $customer->last_login_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-white">
                                    Rp {{ number_format((float) $customer->wallet_balance, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Mutasi:
                                    {{ number_format((int) ($customer->wallet_transactions_count ?? 0), 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Deposit:
                                    {{ number_format((int) ($customer->wallet_deposits_count ?? 0), 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-white">
                                    {{ number_format((int) ($customer->transactions_count ?? 0), 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Membership Order:
                                    {{ number_format((int) ($customer->membership_orders_count ?? 0), 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Voucher:
                                    {{ number_format((int) ($customer->voucher_redemptions_count ?? 0), 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <p class="font-black text-emerald-300">
                                    Rp {{ number_format((float) ($customer->successful_spending ?? 0), 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Paid + processing + success
                                </p>

                            </td>

                            <td class="px-5 py-5 align-top">

                                <div class="flex justify-end gap-2">

                                    <button
                                        type="button"
                                        @click="openDetail({{ $customer->id }})"
                                        class="rounded-2xl border border-white/10 bg-white/4 px-4 py-2 text-xs font-black text-slate-200 transition hover:bg-white/8">
                                        Detail
                                    </button>

                                    <a
                                        href="{{ route('superadmin.transactions.index', ['search' => $customer->email]) }}"
                                        class="rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                                        Transaksi
                                    </a>

                                    @if ($customer->status === 'active')

                                        <button
                                            type="button"
                                            @click="openStatus({{ $customer->id }}, 'suspended')"
                                            class="rounded-2xl border border-rose-400/20 bg-rose-500/10 px-4 py-2 text-xs font-black text-rose-200 transition hover:bg-rose-500/20">
                                            Suspend
                                        </button>

                                    @else

                                        <button
                                            type="button"
                                            @click="openStatus({{ $customer->id }}, 'active')"
                                            class="rounded-2xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-2 text-xs font-black text-emerald-200 transition hover:bg-emerald-500/20">
                                            Activate
                                        </button>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <div class="mx-auto max-w-md">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/4 text-3xl">
                                        🔍
                                    </div>

                                    <h3 class="mt-5 text-lg font-black text-white">
                                        Customer tidak ditemukan
                                    </h3>

                                    <p class="mt-2 text-sm leading-6 text-slate-400">
                                        Belum ada customer atau filter yang digunakan terlalu spesifik.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if (method_exists($customers, 'links'))

            <div class="border-t border-white/10 px-5 py-5">
                {{ $customers->links() }}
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
        class="fixed inset-0 z-100 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="max-h-[90vh] w-full max-w-6xl overflow-y-auto rounded-4xl border border-white/10 bg-slate-950 shadow-2xl shadow-black">

            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-white/10 bg-slate-950/95 px-6 py-5 backdrop-blur">

                <div class="flex min-w-0 items-center gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-violet-500 to-fuchsia-500 text-sm font-black text-white" x-text="selected?.initial || '?'"></div>

                    <div class="min-w-0">

                        <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-300">
                            Customer Detail
                        </p>

                        <h3 class="mt-1 truncate text-xl font-black text-white" x-text="selected?.name || '-'"></h3>

                        <p class="mt-1 truncate text-sm text-slate-500" x-text="selected?.email || '-'"></p>

                    </div>

                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xl text-slate-300 transition hover:bg-white/8">
                    ×
                </button>

            </div>

            <div class="space-y-6 p-6" x-show="selected">

                {{-- SUMMARY --}}
                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Role
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.role_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Status
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.status_label"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Wallet
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.wallet_balance"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Spending
                        </p>
                        <p class="mt-3 text-lg font-black text-emerald-300" x-text="selected?.successful_spending"></p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/3 p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                            Transactions
                        </p>
                        <p class="mt-3 text-lg font-black text-white" x-text="selected?.counts?.transactions"></p>
                    </div>

                </div>

                {{-- PROFILE + MEMBERSHIP --}}
                <div class="grid gap-6 xl:grid-cols-2">

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Profile Information
                        </h4>

                        <div class="mt-5 space-y-3 text-sm">

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Name</span>
                                <span class="font-bold text-slate-200" x-text="selected?.name"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Email</span>
                                <span class="font-bold text-slate-200" x-text="selected?.email"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Email Verified</span>
                                <span class="font-bold text-slate-200" x-text="selected?.email_verified_at"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Last Login</span>
                                <span class="font-bold text-slate-200" x-text="selected?.last_login_at"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Last IP</span>
                                <span class="font-bold text-slate-200" x-text="selected?.last_login_ip"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Created</span>
                                <span class="font-bold text-slate-200" x-text="selected?.created_at"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Updated</span>
                                <span class="font-bold text-slate-200" x-text="selected?.updated_at"></span>
                            </div>

                        </div>

                    </div>

                    <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                        <h4 class="text-lg font-black text-white">
                            Membership
                        </h4>

                        <div class="mt-5 space-y-3 text-sm">

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Status</span>
                                <span class="font-bold text-slate-200" x-text="selected?.membership_label"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Raw Status</span>
                                <span class="font-bold text-slate-200" x-text="selected?.membership_status"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Member Since</span>
                                <span class="font-bold text-slate-200" x-text="selected?.member_since"></span>
                            </div>

                            <div class="flex justify-between gap-4">
                                <span class="text-slate-500">Expires At</span>
                                <span class="font-bold text-slate-200" x-text="selected?.member_expires_at"></span>
                            </div>

                            <div class="grid gap-3 pt-3 sm:grid-cols-3">

                                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                                    <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">
                                        Orders
                                    </p>
                                    <p class="mt-2 text-lg font-black text-white" x-text="selected?.counts?.membership_orders"></p>
                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                                    <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">
                                        Voucher
                                    </p>
                                    <p class="mt-2 text-lg font-black text-white" x-text="selected?.counts?.voucher_redemptions"></p>
                                </div>

                                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                                    <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">
                                        Deposit
                                    </p>
                                    <p class="mt-2 text-lg font-black text-white" x-text="selected?.counts?.wallet_deposits"></p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- WALLET --}}
                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h4 class="text-lg font-black text-white">
                                Wallet Summary
                            </h4>

                            <p class="mt-1 text-sm text-slate-400">
                                Ringkasan saldo dan riwayat mutasi wallet terbaru.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-cyan-400/20 bg-cyan-500/10 px-4 py-3 text-sm font-black text-cyan-200" x-text="selected?.wallet_balance"></div>

                    </div>

                    <div class="mt-5 overflow-x-auto">

                        <table class="min-w-full divide-y divide-white/10">

                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Amount</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Balance</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Description</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Date</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-white/10">

                                <template x-for="wallet in selected?.recent_wallet_transactions || []" :key="wallet.created_at + wallet.amount">

                                    <tr>
                                        <td class="px-4 py-4 align-top">
                                            <span class="rounded-full border border-white/10 bg-white/4 px-3 py-1.5 text-xs font-black text-slate-300" x-text="wallet.type_label"></span>
                                        </td>

                                        <td class="px-4 py-4 align-top text-sm font-black text-white" x-text="wallet.amount"></td>

                                        <td class="px-4 py-4 align-top text-xs text-slate-400">
                                            <div>
                                                Before:
                                                <span class="font-bold text-slate-200" x-text="wallet.balance_before"></span>
                                            </div>
                                            <div class="mt-1">
                                                After:
                                                <span class="font-bold text-slate-200" x-text="wallet.balance_after"></span>
                                            </div>
                                        </td>

                                        <td class="px-4 py-4 align-top text-sm text-slate-400" x-text="wallet.description"></td>

                                        <td class="px-4 py-4 align-top text-xs text-slate-500" x-text="wallet.created_at"></td>
                                    </tr>

                                </template>

                                <template x-if="!selected?.recent_wallet_transactions || selected.recent_wallet_transactions.length === 0">

                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-400">
                                            Belum ada mutasi wallet.
                                        </td>
                                    </tr>

                                </template>

                            </tbody>

                        </table>

                    </div>

                </div>

                {{-- RECENT TRANSACTIONS --}}
                <div class="rounded-4xl border border-white/10 bg-white/3 p-5">

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h4 class="text-lg font-black text-white">
                                Recent Transactions
                            </h4>

                            <p class="mt-1 text-sm text-slate-400">
                                Lima transaksi terbaru customer.
                            </p>
                        </div>

                        <a
                            :href="'{{ route('superadmin.transactions.index') }}?search=' + encodeURIComponent(selected?.email || '')"
                            class="rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                            Lihat Semua
                        </a>

                    </div>

                    <div class="mt-5 overflow-x-auto">

                        <table class="min-w-full divide-y divide-white/10">

                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Invoice</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Game / Product</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Payment</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">Date</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-white/10">

                                <template x-for="transaction in selected?.recent_transactions || []" :key="transaction.invoice_code">

                                    <tr>
                                        <td class="px-4 py-4 align-top text-sm font-black text-white" x-text="transaction.invoice_code"></td>

                                        <td class="px-4 py-4 align-top">
                                            <p class="text-sm font-bold text-slate-200" x-text="transaction.game"></p>
                                            <p class="mt-1 text-xs text-slate-500" x-text="transaction.product"></p>
                                        </td>

                                        <td class="px-4 py-4 align-top text-sm text-slate-400" x-text="transaction.payment_method"></td>

                                        <td class="px-4 py-4 align-top">
                                            <span class="rounded-full border border-white/10 bg-white/4 px-3 py-1.5 text-xs font-black text-slate-300" x-text="transaction.status_label"></span>
                                        </td>

                                        <td class="px-4 py-4 align-top text-sm font-black text-white" x-text="transaction.total_price"></td>

                                        <td class="px-4 py-4 align-top text-xs text-slate-500" x-text="transaction.created_at"></td>
                                    </tr>

                                </template>

                                <template x-if="!selected?.recent_transactions || selected.recent_transactions.length === 0">

                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">
                                            Belum ada transaksi.
                                        </td>
                                    </tr>

                                </template>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

    {{-- =========================================================
        UPDATE STATUS MODAL
    ========================================================== --}}
    <div
        x-cloak
        x-show="statusOpen"
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.away="closeModals()"
            x-transition.scale
            class="w-full max-w-xl rounded-4xl border border-white/10 bg-slate-950 p-6 shadow-2xl shadow-black">

            <div class="flex items-start justify-between gap-4">

                <div>
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-rose-300">
                        Update Customer Status
                    </p>

                    <h3 class="mt-2 text-xl font-black text-white" x-text="selected?.name || '-'"></h3>

                    <p class="mt-2 text-sm leading-6 text-slate-400">
                        Gunakan fitur ini untuk mengaktifkan, menonaktifkan, atau suspend customer.
                    </p>
                </div>

                <button
                    type="button"
                    @click="closeModals()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/4 text-xl text-slate-300 transition hover:bg-white/8">
                    ×
                </button>

            </div>

            <form
                method="POST"
                :action="statusForm.action"
                class="mt-6 space-y-5">

                @csrf
                @method('PATCH')

                <div>
                    <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Status Baru
                    </label>

                    <select
                        name="status"
                        x-model="statusForm.status"
                        required
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-900 px-5 py-4 text-sm text-white focus:border-rose-500 focus:outline-none">

                        <option value="active">
                            Active
                        </option>

                        <option value="inactive">
                            Inactive
                        </option>

                        <option value="suspended">
                            Suspended
                        </option>

                    </select>
                </div>

                <div>
                    <label class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        Catatan
                    </label>

                    <textarea
                        name="message"
                        x-model="statusForm.message"
                        rows="4"
                        placeholder="Contoh: Customer disuspend karena aktivitas mencurigakan."
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-900 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-rose-500 focus:outline-none"></textarea>

                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Catatan ini belum disimpan ke tabel log khusus. Nanti akan kita lanjutkan ke customer activity logs.
                    </p>
                </div>

                <div class="rounded-3xl border border-amber-400/20 bg-amber-500/10 p-4 text-sm leading-6 text-amber-100">
                    Customer dengan status suspended atau inactive bisa dibatasi oleh middleware active.account saat login.
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <button
                        type="button"
                        @click="closeModals()"
                        class="rounded-2xl border border-white/10 bg-white/4 px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/8">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-rose-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-rose-500/20 transition hover:bg-rose-500">
                        Simpan Status
                    </button>

                </div>

            </form>

        </div>

    </div>

@push('scripts')
<script>
    function superAdminCustomersPage(customers) {
        return {
            customers: customers || {},

            selected: null,

            detailOpen: false,

            statusOpen: false,

            statusForm: {
                action: '',
                status: 'active',
                message: '',
            },

            findCustomer(id) {
                return this.customers[id] || null;
            },

            openDetail(id) {
                this.selected = this.findCustomer(id);

                if (!this.selected) {
                    return;
                }

                this.detailOpen = true;
                this.statusOpen = false;
            },

            openStatus(id, nextStatus = 'suspended') {
                this.selected = this.findCustomer(id);

                if (!this.selected) {
                    return;
                }

                this.statusForm.action = this.selected.status_update_url;
                this.statusForm.status = nextStatus;
                this.statusForm.message = nextStatus === 'suspended'
                    ? 'Customer disuspend oleh Super Admin.'
                    : 'Customer diaktifkan kembali oleh Super Admin.';

                this.statusOpen = true;
                this.detailOpen = false;
            },

            closeModals() {
                this.detailOpen = false;
                this.statusOpen = false;
            },
        };
    }
</script>
@endpush

@endsection
