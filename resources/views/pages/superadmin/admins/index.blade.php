@extends('layouts.superadmin')

@section('content')

@php
    $adminAccounts = $adminAccounts ?? null;

    $admins = $admins ?? [];

    $stats = $stats ?? [
        'total' => 0,
        'active' => 0,
        'inactive' => 0,
        'admins' => 0,
        'super_admins' => 0,
        'primary_super_admins' => 0,
        'custom_role_admins' => 0,
    ];

    $departments = $departments ?? [];

    $roles = $roles ?? [
        'admin' => 'Admin',
        'super_admin' => 'Super Admin',
    ];

    $filters = $filters ?? [
        'search' => request('search'),
        'role' => request('role'),
        'status' => request('status'),
        'department' => request('department'),
    ];

    $statusOptions = [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ];

    $routeTemplates = [
        'store' => route('superadmin.admins.store'),
        'update' => route('superadmin.admins.update', ['adminAccount' => '__ID__']),
        'resetPassword' => route('superadmin.admins.reset-password', ['adminAccount' => '__ID__']),
        'toggleStatus' => route('superadmin.admins.toggle-status', ['adminAccount' => '__ID__']),
        'destroy' => route('superadmin.admins.destroy', ['adminAccount' => '__ID__']),
    ];
@endphp

<section
    x-data="superAdminAccountsPage(
        @js($admins),
        @js($routeTemplates)
    )"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">

        <div>
            <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-400">
                Super Admin Control
            </p>

            <h1 class="mt-2 text-3xl font-black tracking-tight text-white sm:text-4xl">
                Admin Accounts
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-400">
                Kelola akun admin operasional dan super admin tambahan dari satu halaman yang lebih ringkas.
                Semua aksi penting dipindahkan ke modal agar tampilan tidak membingungkan.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">

            <a
                href="{{ route('superadmin.dashboard') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/[0.08]">
                ← Dashboard
            </a>

            @can('admins.create')
                <button
                    type="button"
                    @click="openCreateModal()"
                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                    ＋ Tambah Admin
                </button>
            @endcan

        </div>

    </div>

    {{-- =========================================================
        FLASH MESSAGE
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm font-bold text-emerald-200">
            ✅ {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm font-bold text-rose-200">
            ⚠️ {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4">

            <p class="font-black text-rose-200">
                ⚠️ Data belum dapat disimpan. Periksa kembali:
            </p>

            <ul class="mt-2 space-y-1 text-sm text-rose-100">
                @foreach ($errors->all() as $error)
                    <li>
                        • {{ $error }}
                    </li>
                @endforeach
            </ul>

        </div>

    @endif

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-7">

        @foreach ([
            [
                'label' => 'Total',
                'value' => $stats['total'],
                'icon' => '👥',
                'class' => 'text-white',
                'desc' => 'Semua admin',
            ],
            [
                'label' => 'Active',
                'value' => $stats['active'],
                'icon' => '✅',
                'class' => 'text-emerald-300',
                'desc' => 'Dapat login',
            ],
            [
                'label' => 'Inactive',
                'value' => $stats['inactive'],
                'icon' => '⏸️',
                'class' => 'text-rose-300',
                'desc' => 'Akses dibatasi',
            ],
            [
                'label' => 'Admin',
                'value' => $stats['admins'],
                'icon' => '🛠️',
                'class' => 'text-sky-300',
                'desc' => 'Operasional',
            ],
            [
                'label' => 'Super Admin',
                'value' => $stats['super_admins'],
                'icon' => '👑',
                'class' => 'text-violet-300',
                'desc' => 'Full control',
            ],
            [
                'label' => 'Primary',
                'value' => $stats['primary_super_admins'],
                'icon' => '🛡️',
                'class' => 'text-amber-300',
                'desc' => 'Terlindungi',
            ],
            [
                'label' => 'Custom Role',
                'value' => $stats['custom_role_admins'] ?? 0,
                'icon' => '⚙️',
                'class' => 'text-fuchsia-300',
                'desc' => 'Role khusus',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-xl shadow-black/10">

                <div class="flex items-center justify-between gap-3">

                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">
                        {{ $stat['label'] }}
                    </p>

                    <span class="text-2xl">
                        {{ $stat['icon'] }}
                    </span>

                </div>

                <p class="mt-4 text-3xl font-black {{ $stat['class'] }}">
                    {{ number_format((int) $stat['value']) }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    {{ $stat['desc'] }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <section class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Filter Admin
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari berdasarkan nama, email, atau admin code.
                </p>
            </div>

            <a
                href="{{ route('superadmin.admins.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.admins.index') }}"
            class="mt-5 grid gap-4 lg:grid-cols-5">

            <div class="lg:col-span-2">

                <label
                    for="filter_search"
                    class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                    Search
                </label>

                <input
                    id="filter_search"
                    type="text"
                    name="search"
                    value="{{ $filters['search'] }}"
                    placeholder="Nama, email, admin code..."
                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-violet-500">

            </div>

            <div>

                <label
                    for="filter_role"
                    class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                    Role
                </label>

                <select
                    id="filter_role"
                    name="role"
                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-500">

                    <option value="">
                        Semua Role
                    </option>

                    @foreach ($roles as $roleValue => $roleLabel)

                        <option
                            value="{{ $roleValue }}"
                            @selected($filters['role'] === $roleValue)>
                            {{ $roleLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label
                    for="filter_status"
                    class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                    Status
                </label>

                <select
                    id="filter_status"
                    name="status"
                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-500">

                    <option value="">
                        Semua Status
                    </option>

                    @foreach ($statusOptions as $statusValue => $statusLabel)

                        <option
                            value="{{ $statusValue }}"
                            @selected($filters['status'] === $statusValue)>
                            {{ $statusLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label
                    for="filter_department"
                    class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                    Department
                </label>

                <select
                    id="filter_department"
                    name="department"
                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-500">

                    <option value="">
                        Semua Department
                    </option>

                    @foreach ($departments as $departmentValue => $departmentLabel)

                        <option
                            value="{{ $departmentValue }}"
                            @selected($filters['department'] === $departmentValue)>
                            {{ $departmentLabel }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="lg:col-span-5">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-black text-slate-950 transition hover:bg-slate-200 sm:w-auto">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    {{-- =========================================================
        ADMIN TABLE
    ========================================================== --}}
    <section class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Daftar Admin
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Klik tombol aksi untuk membuka modal kelola admin.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-black text-slate-300">
                {{ $adminAccounts ? $adminAccounts->total() : count($admins) }} data
            </div>

        </div>

        @if (count($admins) === 0)

            <div class="p-10 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/[0.04] text-3xl">
                    🛡️
                </div>

                <h3 class="mt-5 text-xl font-black text-white">
                    Belum Ada Admin
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                    Belum ada akun admin yang sesuai dengan filter saat ini.
                </p>

            </div>

        @else

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-white/10">

                    <thead>
                        <tr class="bg-white/[0.02] text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            <th class="px-5 py-4">
                                Admin
                            </th>

                            <th class="px-5 py-4">
                                Role
                            </th>

                            <th class="px-5 py-4">
                                Department
                            </th>

                            <th class="px-5 py-4">
                                Status
                            </th>

                            <th class="px-5 py-4">
                                Last Login
                            </th>

                            <th class="px-5 py-4 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/10">

                        @foreach ($admins as $admin)

                            <tr class="transition hover:bg-white/[0.03]">

                                <td class="px-5 py-5">

                                    <div class="flex items-center gap-4">

                                        @if (! empty($admin['avatar']))

                                            <img
                                                src="{{ $admin['avatar'] }}"
                                                alt="{{ $admin['name'] }}"
                                                class="h-12 w-12 rounded-2xl object-cover">

                                        @else

                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-sm font-black text-white shadow-lg shadow-violet-500/20">
                                                {{ $admin['initial'] }}
                                            </div>

                                        @endif

                                        <div class="min-w-0">

                                            <div class="flex flex-wrap items-center gap-2">

                                                <p class="truncate font-black text-white">
                                                    {{ $admin['name'] }}
                                                </p>

                                                @if ($admin['isPrimary'])

                                                    <span class="rounded-full border border-amber-400/20 bg-amber-500/10 px-2 py-1 text-[0.65rem] font-black uppercase tracking-[0.14em] text-amber-200">
                                                        Primary
                                                    </span>

                                                @endif

                                            </div>

                                            <p class="mt-1 truncate text-sm text-slate-400">
                                                {{ $admin['email'] }}
                                            </p>

                                            <p class="mt-1 text-xs font-bold text-slate-500">
                                                {{ $admin['adminId'] }}
                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <td class="px-5 py-5">

                                    @if ($admin['role'] === 'super_admin')

                                        <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-3 py-1.5 text-xs font-black text-violet-200">
                                            👑 {{ $admin['roleLabel'] }}
                                        </span>

                                    @elseif ($admin['role'] === 'admin')

                                        <span class="rounded-full border border-sky-400/20 bg-sky-500/10 px-3 py-1.5 text-xs font-black text-sky-200">
                                            🛠️ {{ $admin['roleLabel'] }}
                                        </span>

                                    @else

                                        <span class="rounded-full border border-fuchsia-400/20 bg-fuchsia-500/10 px-3 py-1.5 text-xs font-black text-fuchsia-200">
                                            ⚙️ {{ $admin['roleLabel'] }}
                                        </span>

                                    @endif

                                </td>

                                <td class="px-5 py-5">

                                    <p class="text-sm font-bold text-slate-200">
                                        {{ $admin['departmentLabel'] }}
                                    </p>

                                </td>

                                <td class="px-5 py-5">

                                    @if ($admin['status'] === 'active')

                                        <span class="rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-black text-emerald-200">
                                            Active
                                        </span>

                                    @else

                                        <span class="rounded-full border border-rose-400/20 bg-rose-500/10 px-3 py-1.5 text-xs font-black text-rose-200">
                                            Inactive
                                        </span>

                                    @endif

                                </td>

                                <td class="px-5 py-5">

                                    <p class="whitespace-nowrap text-sm font-bold text-slate-200">
                                        {{ $admin['lastLogin'] }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        IP: {{ $admin['lastLoginIp'] }}
                                    </p>

                                </td>

                                <td class="px-5 py-5">

                                    <div class="flex justify-end gap-2">

                                        <button
                                            type="button"
                                            @click="openDetailModal({{ $admin['id'] }})"
                                            class="rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2 text-xs font-black text-slate-200 transition hover:bg-white/[0.08]">
                                            Detail
                                        </button>

                                        @can('admins.update')

                                            <button
                                                type="button"
                                                @click="openEditModal({{ $admin['id'] }})"
                                                class="rounded-xl border border-violet-400/20 bg-violet-500/10 px-3 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20">
                                                Edit
                                            </button>

                                        @endcan

                                        <button
                                            type="button"
                                            @click="openActionModal({{ $admin['id'] }})"
                                            class="rounded-xl border border-amber-400/20 bg-amber-500/10 px-3 py-2 text-xs font-black text-amber-200 transition hover:bg-amber-500/20">
                                            Aksi
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

        @if ($adminAccounts)
            <div class="border-t border-white/10 px-5 py-4">
                {{ $adminAccounts->links() }}
            </div>
        @endif

    </section>

    {{-- =========================================================
        CREATE MODAL
    ========================================================== --}}
    @can('admins.create')

        <div
            x-show="createOpen"
            x-cloak
            class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

            <div
                @click.outside="createOpen = false"
                class="my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

                <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                    <div>
                        <h2 class="text-xl font-black text-white sm:text-2xl">
                            Tambah Admin
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            Buat akun admin operasional atau super admin tambahan.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="createOpen = false"
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">
                        ✕
                    </button>

                </div>

                <form
                    method="POST"
                    action="{{ route('superadmin.admins.store') }}">

                    @csrf

                    <div class="max-h-[70vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                        <div class="grid gap-5 lg:grid-cols-2">

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Nama Admin *
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="Contoh: Admin Finance"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Email *
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="admin@ibaystore.com"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Role *
                                </label>

                                <select
                                    name="role"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    <option value="">
                                        Pilih Role
                                    </option>

                                    @foreach ($roles as $roleValue => $roleLabel)
                                        <option
                                            value="{{ $roleValue }}"
                                            @selected(old('role') === $roleValue)>
                                            {{ $roleLabel }}
                                        </option>
                                    @endforeach

                                </select>
                                <p class="mt-2 text-xs leading-5 text-slate-500">
                                    Role diambil dari menu Roles & Permissions. Role user dan member tidak ditampilkan karena khusus customer.
                                </p>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Status *
                                </label>

                                <select
                                    name="status"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    @foreach ($statusOptions as $statusValue => $statusLabel)
                                        <option
                                            value="{{ $statusValue }}"
                                            @selected(old('status', 'active') === $statusValue)>
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Department *
                                </label>

                                <select
                                    name="admin_department"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    <option value="">
                                        Pilih Department
                                    </option>

                                    @foreach ($departments as $departmentValue => $departmentLabel)
                                        <option
                                            value="{{ $departmentValue }}"
                                            @selected(old('admin_department') === $departmentValue)>
                                            {{ $departmentLabel }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Password *
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    required
                                    placeholder="Minimal 8 karakter"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Konfirmasi Password *
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    placeholder="Ulangi password"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
                            </div>

                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-300">
                                Catatan Internal
                            </label>

                            <textarea
                                name="admin_notes"
                                rows="4"
                                placeholder="Contoh: Bertugas memonitor pembayaran dan refund."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">{{ old('admin_notes') }}</textarea>
                        </div>

                    </div>

                    <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                        <button
                            type="button"
                            @click="createOpen = false"
                            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-violet-500">
                            Simpan Admin
                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endcan

    {{-- =========================================================
        DETAIL MODAL
    ========================================================== --}}
    <div
        x-show="detailOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="detailOpen = false"
            class="my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>
                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Detail Admin
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Informasi ringkas akun admin.
                    </p>
                </div>

                <button
                    type="button"
                    @click="detailOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">
                    ✕
                </button>

            </div>

            <template x-if="selectedAdmin">

                <div class="max-h-[75vh] overflow-y-auto p-5 sm:p-7">

                    <div class="flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-base font-black text-white">
                            <span x-text="selectedAdmin.initial"></span>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xl font-black text-white" x-text="selectedAdmin.name"></h3>

                                <span
                                    x-show="selectedAdmin.isPrimary"
                                    class="rounded-full border border-amber-400/20 bg-amber-500/10 px-2.5 py-1 text-[0.68rem] font-black uppercase tracking-[0.14em] text-amber-200">
                                    Primary
                                </span>
                            </div>

                            <p class="mt-1 text-sm text-slate-400" x-text="selectedAdmin.email"></p>
                            <p class="mt-2 text-xs font-black uppercase tracking-[0.16em] text-slate-500" x-text="selectedAdmin.adminId"></p>
                        </div>

                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Role
                            </p>
                            <p class="mt-2 text-sm font-black text-white" x-text="selectedAdmin.roleLabel"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Department
                            </p>
                            <p class="mt-2 text-sm font-black text-white" x-text="selectedAdmin.departmentLabel"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Status
                            </p>
                            <p class="mt-2 text-sm font-black text-white" x-text="selectedAdmin.statusLabel"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Last Login
                            </p>
                            <p class="mt-2 text-sm font-black text-white" x-text="selectedAdmin.lastLogin"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Created By
                            </p>
                            <p class="mt-2 text-sm font-black text-white" x-text="selectedAdmin.createdBy"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Permission
                            </p>
                            <p class="mt-2 text-sm font-black text-white">
                                <span x-text="selectedAdmin.permissionCount"></span> permission
                            </p>
                        </div>

                    </div>

                    <div class="mt-5 rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Catatan Internal
                        </p>
                        <p class="mt-2 text-sm leading-6 text-slate-300" x-text="selectedAdmin.notes"></p>
                    </div>

                    <div class="mt-5 rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Permission Snapshot
                        </p>

                        <div class="mt-3 flex flex-wrap gap-2">

                            <template
                                x-for="permission in selectedAdmin.permissions.slice(0, 20)"
                                :key="permission">

                                <span
                                    class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-bold text-slate-300"
                                    x-text="permission">
                                </span>

                            </template>

                            <span
                                x-show="selectedAdmin.permissions.length > 20"
                                class="rounded-full border border-violet-400/20 bg-violet-500/10 px-3 py-1.5 text-xs font-black text-violet-200">
                                +<span x-text="selectedAdmin.permissions.length - 20"></span> lainnya
                            </span>

                        </div>
                    </div>

                </div>

            </template>

        </div>

    </div>

    {{-- =========================================================
        EDIT MODAL
    ========================================================== --}}
    @can('admins.update')

        <div
            x-show="editOpen"
            x-cloak
            class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

            <div
                @click.outside="editOpen = false"
                class="my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

                <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                    <div>
                        <h2 class="text-xl font-black text-white sm:text-2xl">
                            Edit Admin
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            Kosongkan password jika tidak ingin mengganti password.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="editOpen = false"
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">
                        ✕
                    </button>

                </div>

                <form
                    method="POST"
                    :action="editAction">

                    @csrf
                    @method('PUT')

                    <div class="max-h-[70vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                        <div class="grid gap-5 lg:grid-cols-2">

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Nama Admin *
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    x-model="editForm.name"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Email *
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    x-model="editForm.email"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Role *
                                </label>

                                <select
                                    name="role"
                                    x-model="editForm.role"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    @foreach ($roles as $roleValue => $roleLabel)
                                        <option value="{{ $roleValue }}">
                                            {{ $roleLabel }}
                                        </option>
                                    @endforeach

                                </select>
                                <p class="mt-2 text-xs leading-5 text-slate-500">
                                    Custom role dapat dibuat melalui menu Roles & Permissions.
                                </p>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Status *
                                </label>

                                <select
                                    name="status"
                                    x-model="editForm.status"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    @foreach ($statusOptions as $statusValue => $statusLabel)
                                        <option value="{{ $statusValue }}">
                                            {{ $statusLabel }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Department *
                                </label>

                                <select
                                    name="admin_department"
                                    x-model="editForm.admin_department"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    @foreach ($departments as $departmentValue => $departmentLabel)
                                        <option value="{{ $departmentValue }}">
                                            {{ $departmentLabel }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Password Baru
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    placeholder="Kosongkan jika tidak diubah"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Konfirmasi Password Baru
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    placeholder="Ulangi password baru"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
                            </div>

                        </div>

                        <div>
                            <label class="text-sm font-semibold text-slate-300">
                                Catatan Internal
                            </label>

                            <textarea
                                name="admin_notes"
                                rows="4"
                                x-model="editForm.admin_notes"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none"></textarea>
                        </div>

                    </div>

                    <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                        <button
                            type="button"
                            @click="editOpen = false"
                            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-violet-500">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endcan

    {{-- =========================================================
        ACTION MODAL
    ========================================================== --}}
    <div
        x-show="actionOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="actionOpen = false"
            class="my-auto w-full max-w-2xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>
                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Aksi Admin
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Reset password, aktif/nonaktif, atau hapus akun.
                    </p>
                </div>

                <button
                    type="button"
                    @click="actionOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">
                    ✕
                </button>

            </div>

            <template x-if="selectedAdmin">

                <div class="p-5 sm:p-7">

                    <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-5">

                        <p class="text-sm font-black text-white" x-text="selectedAdmin.name"></p>
                        <p class="mt-1 text-sm text-slate-400" x-text="selectedAdmin.email"></p>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <template x-if="selectedAdmin.role === 'super_admin'">
                            <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-3 py-1.5 text-xs font-black text-violet-200">
                                👑 <span x-text="selectedAdmin.roleLabel"></span>
                            </span>
                        </template>

                        <template x-if="selectedAdmin.role === 'admin'">
                            <span class="rounded-full border border-sky-400/20 bg-sky-500/10 px-3 py-1.5 text-xs font-black text-sky-200">
                                🛠️ <span x-text="selectedAdmin.roleLabel"></span>
                            </span>
                        </template>

                        <template x-if="selectedAdmin.role !== 'super_admin' && selectedAdmin.role !== 'admin'">
                            <span class="rounded-full border border-fuchsia-400/20 bg-fuchsia-500/10 px-3 py-1.5 text-xs font-black text-fuchsia-200">
                                ⚙️ <span x-text="selectedAdmin.roleLabel"></span>
                            </span>
                        </template>
                            <span class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-black text-slate-300" x-text="selectedAdmin.statusLabel"></span>
                            <span
                                x-show="selectedAdmin.isPrimary"
                                class="rounded-full border border-amber-400/20 bg-amber-500/10 px-3 py-1.5 text-xs font-black text-amber-200">
                                Primary Protected
                            </span>
                        </div>

                    </div>

                    @can('admins.update')

                        <div class="mt-5 rounded-3xl border border-amber-400/20 bg-amber-500/10 p-5">

                            <h3 class="text-lg font-black text-amber-100">
                                Reset Password
                            </h3>

                            <p class="mt-1 text-sm text-amber-100/70">
                                Gunakan jika admin lupa password.
                            </p>

                            <form
                                method="POST"
                                :action="resetPasswordAction"
                                class="mt-5 grid gap-4 sm:grid-cols-2">

                                @csrf
                                @method('PUT')

                                <input
                                    type="password"
                                    name="password"
                                    required
                                    placeholder="Password baru"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-amber-400 focus:outline-none">

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    placeholder="Konfirmasi password"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-amber-400 focus:outline-none">

                                <button
                                    type="submit"
                                    class="rounded-2xl border border-amber-400/20 bg-amber-500/20 px-5 py-3.5 text-sm font-black text-amber-100 transition hover:bg-amber-500/30 sm:col-span-2">
                                    Reset Password
                                </button>

                            </form>

                        </div>

                        <div class="mt-5 rounded-3xl border border-white/10 bg-white/[0.03] p-5">

                            <h3 class="text-lg font-black text-white">
                                Ubah Status
                            </h3>

                            <p class="mt-1 text-sm text-slate-400">
                                Aktifkan atau nonaktifkan akun admin.
                            </p>

                            <form
                                method="POST"
                                :action="toggleStatusAction"
                                class="mt-5"
                                onsubmit="return confirm('Yakin ingin mengubah status akun admin ini?')">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    :disabled="selectedAdmin && selectedAdmin.isPrimary"
                                    class="w-full rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3.5 text-sm font-black text-white transition hover:bg-white/[0.08] disabled:cursor-not-allowed disabled:opacity-40">

                                    <span x-text="selectedAdmin.status === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun'"></span>

                                </button>

                                <p
                                    x-show="selectedAdmin && selectedAdmin.isPrimary"
                                    class="mt-3 text-xs font-bold text-amber-200">
                                    Primary Super Admin tidak dapat dinonaktifkan.
                                </p>

                            </form>

                        </div>

                    @endcan

                    @can('admins.delete')

                        <div class="mt-5 rounded-3xl border border-rose-500/20 bg-rose-500/10 p-5">

                            <h3 class="text-lg font-black text-rose-100">
                                Hapus Akun
                            </h3>

                            <p class="mt-1 text-sm text-rose-100/70">
                                Aksi ini akan menghapus akun admin dari panel.
                            </p>

                            <form
                                method="POST"
                                :action="deleteAction"
                                class="mt-5"
                                onsubmit="return confirm('Yakin ingin menghapus akun admin ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    :disabled="selectedAdmin && selectedAdmin.isPrimary"
                                    class="w-full rounded-2xl bg-rose-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-40">
                                    Hapus Akun
                                </button>

                                <p
                                    x-show="selectedAdmin && selectedAdmin.isPrimary"
                                    class="mt-3 text-xs font-bold text-amber-200">
                                    Primary Super Admin tidak dapat dihapus.
                                </p>

                            </form>

                        </div>

                    @endcan

                </div>

            </template>

        </div>

    </div>

</section>

<script>
    function superAdminAccountsPage(admins, routes) {
        return {
            admins: admins,

            routes: routes,

            createOpen: false,
            detailOpen: false,
            editOpen: false,
            actionOpen: false,

            selectedAdmin: null,

            editAction: '',
            resetPasswordAction: '',
            toggleStatusAction: '',
            deleteAction: '',

            editForm: {
                name: '',
                email: '',
                role: 'admin',
                status: 'active',
                admin_department: '',
                admin_notes: '',
            },

            findAdmin(id) {
                return this.admins.find((admin) => Number(admin.id) === Number(id));
            },

            route(template, id) {
                return String(template).replace('__ID__', id);
            },

            openCreateModal() {
                this.createOpen = true;
            },

            openDetailModal(id) {
                this.selectedAdmin = this.findAdmin(id);
                this.detailOpen = true;
            },

            openEditModal(id) {
                this.selectedAdmin = this.findAdmin(id);

                if (! this.selectedAdmin) {
                    return;
                }

                this.editAction = this.route(this.routes.update, this.selectedAdmin.id);

                this.editForm = {
                    name: this.selectedAdmin.name ?? '',
                    email: this.selectedAdmin.email ?? '',
                    role: this.selectedAdmin.role ?? 'admin',
                    status: this.selectedAdmin.status ?? 'active',
                    admin_department: this.selectedAdmin.department ?? '',
                    admin_notes: this.selectedAdmin.notes === '-' ? '' : (this.selectedAdmin.notes ?? ''),
                };

                this.editOpen = true;
            },

            openActionModal(id) {
                this.selectedAdmin = this.findAdmin(id);

                if (! this.selectedAdmin) {
                    return;
                }

                this.resetPasswordAction = this.route(this.routes.resetPassword, this.selectedAdmin.id);
                this.toggleStatusAction = this.route(this.routes.toggleStatus, this.selectedAdmin.id);
                this.deleteAction = this.route(this.routes.destroy, this.selectedAdmin.id);

                this.actionOpen = true;
            },
        };
    }
</script>

@endsection
