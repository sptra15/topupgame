@extends('layouts.superadmin')

@section('content')

@php
    $rolesPaginator = $rolesPaginator ?? null;

    $roles = $roles ?? [];

    $permissionGroups = $permissionGroups ?? [];

    $permissions = $permissions ?? [];

    $stats = $stats ?? [
        'total_roles' => 0,
        'system_roles' => 0,
        'custom_roles' => 0,
        'total_permissions' => 0,
        'admin_accounts' => 0,
    ];

    $filters = $filters ?? [
        'search' => request('search'),
        'type' => request('type'),
    ];

    $systemRoles = $systemRoles ?? [
        'user',
        'member',
        'admin',
        'super_admin',
    ];

    $routeTemplates = [
        'store' => route('superadmin.roles.store'),
        'update' => route('superadmin.roles.update', ['role' => '__ID__']),
        'destroy' => route('superadmin.roles.destroy', ['role' => '__ID__']),
    ];
@endphp

<section
    x-data="superAdminRolesPage(
        @js($roles),
        @js($permissionGroups),
        @js($routeTemplates)
    )"
    class="space-y-6">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">

        <div>
            <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-400">
                Super Admin Control
            </p>

            <h1 class="mt-2 text-3xl font-black tracking-tight text-white sm:text-4xl">
                Roles & Permissions
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-400">
                Kelola custom role dan permission admin. Role system seperti
                <span class="font-bold text-slate-200">user</span>,
                <span class="font-bold text-slate-200">member</span>,
                <span class="font-bold text-slate-200">admin</span>,
                dan
                <span class="font-bold text-slate-200">super_admin</span>
                dilindungi agar struktur utama sistem tetap aman.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">

            <a
                href="{{ route('superadmin.dashboard') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3 text-sm font-black text-slate-200 transition hover:bg-white/[0.08]">
                ← Dashboard
            </a>

            @can('roles.manage')
                <button
                    type="button"
                    @click="openCreateModal()"
                    class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3 text-sm font-black text-white shadow-xl shadow-violet-500/20 transition hover:bg-violet-500">
                    ＋ Tambah Role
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
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @foreach ([
            [
                'label' => 'Total Role',
                'value' => $stats['total_roles'],
                'icon' => '🧩',
                'class' => 'text-white',
                'desc' => 'Semua role',
            ],
            [
                'label' => 'System Role',
                'value' => $stats['system_roles'],
                'icon' => '🛡️',
                'class' => 'text-amber-300',
                'desc' => 'Role dilindungi',
            ],
            [
                'label' => 'Custom Role',
                'value' => $stats['custom_roles'],
                'icon' => '⚙️',
                'class' => 'text-violet-300',
                'desc' => 'Role buatan panel',
            ],
            [
                'label' => 'Permission',
                'value' => $stats['total_permissions'],
                'icon' => '🔐',
                'class' => 'text-emerald-300',
                'desc' => 'Hak akses',
            ],
            [
                'label' => 'Admin Account',
                'value' => $stats['admin_accounts'],
                'icon' => '👥',
                'class' => 'text-sky-300',
                'desc' => 'Akun admin',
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
                    Filter Role
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Cari role berdasarkan nama, slug, atau deskripsi.
                </p>
            </div>

            <a
                href="{{ route('superadmin.roles.index') }}"
                class="text-sm font-black text-violet-300 transition hover:text-violet-200">
                Reset Filter
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('superadmin.roles.index') }}"
            class="mt-5 grid gap-4 lg:grid-cols-4">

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
                    placeholder="Contoh: admin, finance, catalog..."
                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-violet-500">

            </div>

            <div>

                <label
                    for="filter_type"
                    class="mb-2 block text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                    Tipe Role
                </label>

                <select
                    id="filter_type"
                    name="type"
                    class="w-full rounded-2xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-500">

                    <option value="">
                        Semua Role
                    </option>

                    <option
                        value="system"
                        @selected($filters['type'] === 'system')>
                        System Role
                    </option>

                    <option
                        value="custom"
                        @selected($filters['type'] === 'custom')>
                        Custom Role
                    </option>

                </select>

            </div>

            <div class="flex items-end">

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-black text-slate-950 transition hover:bg-slate-200">
                    Terapkan Filter
                </button>

            </div>

        </form>

    </section>

    {{-- =========================================================
        ROLE TABLE
    ========================================================== --}}
    <section class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900/70 shadow-2xl shadow-black/10">

        <div class="flex flex-col gap-3 border-b border-white/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-black text-white">
                    Daftar Role
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Role system hanya bisa dilihat. Custom role bisa dibuat, diedit, dan dihapus jika belum dipakai.
                </p>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-black text-slate-300">
                {{ $rolesPaginator ? $rolesPaginator->total() : count($roles) }} data
            </div>

        </div>

        @if (count($roles) === 0)

            <div class="p-10 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/[0.04] text-3xl">
                    🔐
                </div>

                <h3 class="mt-5 text-xl font-black text-white">
                    Belum Ada Role
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-400">
                    Belum ada role yang sesuai dengan filter saat ini.
                </p>

            </div>

        @else

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-white/10">

                    <thead>
                        <tr class="bg-white/[0.02] text-left text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            <th class="px-5 py-4">
                                Role
                            </th>

                            <th class="px-5 py-4">
                                Tipe
                            </th>

                            <th class="px-5 py-4">
                                Permission
                            </th>

                            <th class="px-5 py-4">
                                User
                            </th>

                            <th class="px-5 py-4">
                                Updated
                            </th>

                            <th class="px-5 py-4 text-right">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/10">

                        @foreach ($roles as $role)

                            <tr class="transition hover:bg-white/[0.03]">

                                <td class="px-5 py-5">

                                    <div class="flex items-center gap-4">

                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-lg font-black text-white shadow-lg shadow-violet-500/20">
                                            {{ $role['isSystem'] ? '🛡️' : '⚙️' }}
                                        </div>

                                        <div class="min-w-0">

                                            <div class="flex flex-wrap items-center gap-2">

                                                <p class="truncate font-black text-white">
                                                    {{ $role['displayName'] }}
                                                </p>

                                                @if ($role['name'] === 'super_admin')
                                                    <span class="rounded-full border border-violet-400/20 bg-violet-500/10 px-2 py-1 text-[0.65rem] font-black uppercase tracking-[0.14em] text-violet-200">
                                                        Full Access
                                                    </span>
                                                @endif

                                            </div>

                                            <p class="mt-1 text-sm text-slate-400">
                                                {{ $role['name'] }}
                                            </p>

                                            <p class="mt-1 line-clamp-1 max-w-md text-xs text-slate-500">
                                                {{ $role['description'] }}
                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <td class="px-5 py-5">

                                    @if ($role['isSystem'])

                                        <span class="rounded-full border border-amber-400/20 bg-amber-500/10 px-3 py-1.5 text-xs font-black text-amber-200">
                                            {{ $role['typeLabel'] }}
                                        </span>

                                    @else

                                        <span class="rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-black text-emerald-200">
                                            {{ $role['typeLabel'] }}
                                        </span>

                                    @endif

                                </td>

                                <td class="px-5 py-5">

                                    <p class="text-sm font-black text-white">
                                        {{ number_format((int) $role['permissionCount']) }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        permission
                                    </p>

                                </td>

                                <td class="px-5 py-5">

                                    <p class="text-sm font-black text-white">
                                        {{ number_format((int) $role['usersCount']) }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        akun
                                    </p>

                                </td>

                                <td class="px-5 py-5">

                                    <p class="whitespace-nowrap text-sm font-bold text-slate-300">
                                        {{ $role['updatedAt'] }}
                                    </p>

                                </td>

                                <td class="px-5 py-5">

                                    <div class="flex justify-end gap-2">

                                        <button
                                            type="button"
                                            @click="openDetailModal({{ $role['id'] }})"
                                            class="rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2 text-xs font-black text-slate-200 transition hover:bg-white/[0.08]">
                                            Detail
                                        </button>

                                        @can('roles.manage')

                                            <button
                                                type="button"
                                                @click="openEditModal({{ $role['id'] }})"
                                                @disabled($role['isSystem'])
                                                class="rounded-xl border border-violet-400/20 bg-violet-500/10 px-3 py-2 text-xs font-black text-violet-200 transition hover:bg-violet-500/20 disabled:cursor-not-allowed disabled:opacity-40">
                                                Edit
                                            </button>

                                            <button
                                                type="button"
                                                @click="openDeleteModal({{ $role['id'] }})"
                                                @disabled($role['isSystem'])
                                                class="rounded-xl border border-rose-400/20 bg-rose-500/10 px-3 py-2 text-xs font-black text-rose-200 transition hover:bg-rose-500/20 disabled:cursor-not-allowed disabled:opacity-40">
                                                Hapus
                                            </button>

                                        @endcan

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

        @if ($rolesPaginator)
            <div class="border-t border-white/10 px-5 py-4">
                {{ $rolesPaginator->links() }}
            </div>
        @endif

    </section>

    {{-- =========================================================
        CREATE MODAL
    ========================================================== --}}
    @can('roles.manage')

        <div
            x-show="createOpen"
            x-cloak
            class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

            <div
                @click.outside="createOpen = false"
                class="my-auto w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900 shadow-2xl">

                <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                    <div>
                        <h2 class="text-xl font-black text-white sm:text-2xl">
                            Tambah Custom Role
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            Buat role baru lalu pilih permission yang boleh diakses.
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
                    action="{{ route('superadmin.roles.store') }}">

                    @csrf

                    <div class="max-h-[74vh] overflow-y-auto p-5 sm:p-7">

                        <div class="grid gap-5 lg:grid-cols-2">

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Nama Tampilan *
                                </label>

                                <input
                                    type="text"
                                    name="display_name"
                                    x-model="createForm.display_name"
                                    required
                                    placeholder="Contoh: Finance Manager"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Slug Role *
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    x-model="createForm.name"
                                    required
                                    placeholder="Contoh: finance_manager"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none">

                                <p class="mt-2 text-xs text-slate-500">
                                    Gunakan huruf kecil, angka, dan underscore.
                                </p>
                            </div>

                        </div>

                        <div class="mt-5">

                            <label class="text-sm font-semibold text-slate-300">
                                Deskripsi
                            </label>

                            <textarea
                                name="description"
                                x-model="createForm.description"
                                rows="3"
                                placeholder="Contoh: Role untuk mengelola transaksi, payment, refund, dan laporan finance."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none"></textarea>

                        </div>

                        <div class="mt-6 rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <h3 class="text-lg font-black text-white">
                                        Permission Matrix
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Pilih minimal satu permission untuk role baru.
                                    </p>
                                </div>

                                <div class="rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200">
                                    Selected:
                                    <span x-text="createForm.permissions.length"></span>
                                </div>

                            </div>

                            <div class="mt-5 grid gap-4 lg:grid-cols-2">

                                <template
                                    x-for="group in permissionGroups"
                                    :key="'create-' + group.name">

                                    <article class="rounded-3xl border border-white/10 bg-white/[0.03] p-4">

                                        <div class="flex items-start justify-between gap-3">

                                            <div>
                                                <h4 class="font-black text-white" x-text="group.name"></h4>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    <span x-text="group.count"></span> permission
                                                </p>
                                            </div>

                                            <button
                                                type="button"
                                                @click="toggleGroup(group, 'create')"
                                                class="rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2 text-[0.68rem] font-black text-slate-300 transition hover:bg-white/[0.08]">
                                                Toggle Group
                                            </button>

                                        </div>

                                        <div class="mt-4 space-y-2">

                                            <template
                                                x-for="permission in group.permissions"
                                                :key="'create-permission-' + permission">

                                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-slate-950/50 p-3 transition hover:bg-white/[0.04]">

                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        :value="permission"
                                                        x-model="createForm.permissions"
                                                        class="mt-0.5 h-4 w-4 shrink-0 rounded border-white/20 bg-slate-900 text-violet-600 focus:ring-violet-500">

                                                    <span class="min-w-0">

                                                        <span
                                                            class="block text-sm font-bold text-slate-300"
                                                            x-text="permission">
                                                        </span>

                                                    </span>

                                                </label>

                                            </template>

                                        </div>

                                    </article>

                                </template>

                            </div>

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
                            Simpan Role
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
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="detailOpen = false"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>
                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Detail Role
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Informasi role dan permission yang dimiliki.
                    </p>
                </div>

                <button
                    type="button"
                    @click="detailOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">
                    ✕
                </button>

            </div>

            <template x-if="selectedRole">

                <div class="max-h-[75vh] overflow-y-auto p-5 sm:p-7">

                    <div class="flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-xl font-black text-white">
                            <span x-text="selectedRole.isSystem ? '🛡️' : '⚙️'"></span>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xl font-black text-white" x-text="selectedRole.displayName"></h3>

                                <span
                                    x-show="selectedRole.isSystem"
                                    class="rounded-full border border-amber-400/20 bg-amber-500/10 px-2.5 py-1 text-[0.68rem] font-black uppercase tracking-[0.14em] text-amber-200">
                                    System
                                </span>

                                <span
                                    x-show="! selectedRole.isSystem"
                                    class="rounded-full border border-emerald-400/20 bg-emerald-500/10 px-2.5 py-1 text-[0.68rem] font-black uppercase tracking-[0.14em] text-emerald-200">
                                    Custom
                                </span>
                            </div>

                            <p class="mt-1 text-sm text-slate-400" x-text="selectedRole.name"></p>

                            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300" x-text="selectedRole.description"></p>
                        </div>

                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Type
                            </p>
                            <p class="mt-2 text-sm font-black text-white" x-text="selectedRole.typeLabel"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Guard
                            </p>
                            <p class="mt-2 text-sm font-black text-white" x-text="selectedRole.guardName"></p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                Permission
                            </p>
                            <p class="mt-2 text-sm font-black text-white">
                                <span x-text="selectedRole.permissionCount"></span> permission
                            </p>
                        </div>

                        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                                User
                            </p>
                            <p class="mt-2 text-sm font-black text-white">
                                <span x-text="selectedRole.usersCount"></span> akun
                            </p>
                        </div>

                    </div>

                    <div class="mt-5 rounded-3xl border border-white/10 bg-slate-950/60 p-4">

                        <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-500">
                            Permission
                        </p>

                        <div class="mt-3 flex flex-wrap gap-2">

                            <template
                                x-for="permission in selectedRole.permissions"
                                :key="'detail-' + permission">

                                <span
                                    class="rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-bold text-slate-300"
                                    x-text="permission">
                                </span>

                            </template>

                            <span
                                x-show="selectedRole.permissions.length === 0"
                                class="text-sm text-slate-500">
                                Role ini belum memiliki permission.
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
    @can('roles.manage')

        <div
            x-show="editOpen"
            x-cloak
            class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

            <div
                @click.outside="editOpen = false"
                class="my-auto w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900 shadow-2xl">

                <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                    <div>
                        <h2 class="text-xl font-black text-white sm:text-2xl">
                            Edit Custom Role
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            Role system tidak dapat diedit dari halaman ini.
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

                    <div class="max-h-[74vh] overflow-y-auto p-5 sm:p-7">

                        <div
                            x-show="selectedRole && selectedRole.isSystem"
                            class="mb-5 rounded-2xl border border-amber-400/20 bg-amber-500/10 p-4 text-sm font-bold text-amber-100">
                            Role system dilindungi dan tidak boleh diedit dari panel.
                        </div>

                        <div class="grid gap-5 lg:grid-cols-2">

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Nama Tampilan *
                                </label>

                                <input
                                    type="text"
                                    name="display_name"
                                    x-model="editForm.display_name"
                                    required
                                    :disabled="selectedRole && selectedRole.isSystem"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50">
                            </div>

                            <div>
                                <label class="text-sm font-semibold text-slate-300">
                                    Slug Role *
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    x-model="editForm.name"
                                    required
                                    :disabled="selectedRole && selectedRole.isSystem"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50">
                            </div>

                        </div>

                        <div class="mt-5">

                            <label class="text-sm font-semibold text-slate-300">
                                Deskripsi
                            </label>

                            <textarea
                                name="description"
                                x-model="editForm.description"
                                rows="3"
                                :disabled="selectedRole && selectedRole.isSystem"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-slate-600 focus:border-violet-500 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"></textarea>

                        </div>

                        <div class="mt-6 rounded-3xl border border-white/10 bg-slate-950/50 p-5">

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <h3 class="text-lg font-black text-white">
                                        Permission Matrix
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Pilih permission untuk custom role ini.
                                    </p>
                                </div>

                                <div class="rounded-2xl border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-black text-violet-200">
                                    Selected:
                                    <span x-text="editForm.permissions.length"></span>
                                </div>

                            </div>

                            <div class="mt-5 grid gap-4 lg:grid-cols-2">

                                <template
                                    x-for="group in permissionGroups"
                                    :key="'edit-' + group.name">

                                    <article class="rounded-3xl border border-white/10 bg-white/[0.03] p-4">

                                        <div class="flex items-start justify-between gap-3">

                                            <div>
                                                <h4 class="font-black text-white" x-text="group.name"></h4>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    <span x-text="group.count"></span> permission
                                                </p>
                                            </div>

                                            <button
                                                type="button"
                                                @click="toggleGroup(group, 'edit')"
                                                :disabled="selectedRole && selectedRole.isSystem"
                                                class="rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2 text-[0.68rem] font-black text-slate-300 transition hover:bg-white/[0.08] disabled:cursor-not-allowed disabled:opacity-50">
                                                Toggle Group
                                            </button>

                                        </div>

                                        <div class="mt-4 space-y-2">

                                            <template
                                                x-for="permission in group.permissions"
                                                :key="'edit-permission-' + permission">

                                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-slate-950/50 p-3 transition hover:bg-white/[0.04]">

                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        :value="permission"
                                                        x-model="editForm.permissions"
                                                        :disabled="selectedRole && selectedRole.isSystem"
                                                        class="mt-0.5 h-4 w-4 shrink-0 rounded border-white/20 bg-slate-900 text-violet-600 focus:ring-violet-500 disabled:cursor-not-allowed disabled:opacity-50">

                                                    <span class="min-w-0">

                                                        <span
                                                            class="block text-sm font-bold text-slate-300"
                                                            x-text="permission">
                                                        </span>

                                                    </span>

                                                </label>

                                            </template>

                                        </div>

                                    </article>

                                </template>

                            </div>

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
                            :disabled="selectedRole && selectedRole.isSystem"
                            class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-violet-500 disabled:cursor-not-allowed disabled:opacity-50">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endcan

    {{-- =========================================================
        DELETE MODAL
    ========================================================== --}}
    @can('roles.manage')

        <div
            x-show="deleteOpen"
            x-cloak
            class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

            <div
                @click.outside="deleteOpen = false"
                class="my-auto w-full max-w-xl overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900 shadow-2xl">

                <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                    <div>
                        <h2 class="text-xl font-black text-white sm:text-2xl">
                            Hapus Role
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            Hanya custom role yang belum digunakan yang dapat dihapus.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="deleteOpen = false"
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-white transition hover:bg-white/10">
                        ✕
                    </button>

                </div>

                <template x-if="selectedRole">

                    <div class="p-5 sm:p-7">

                        <div class="rounded-3xl border border-rose-500/20 bg-rose-500/10 p-5">

                            <h3 class="text-lg font-black text-rose-100">
                                Konfirmasi Hapus Role
                            </h3>

                            <p class="mt-3 text-sm leading-6 text-rose-100/75">
                                Anda akan menghapus role:
                                <span class="font-black text-white" x-text="selectedRole.displayName"></span>.
                                Aksi ini tidak dapat dibatalkan.
                            </p>

                            <div class="mt-4 rounded-2xl border border-white/10 bg-slate-950/50 p-4 text-sm text-slate-300">
                                <p>
                                    Slug:
                                    <span class="font-black text-white" x-text="selectedRole.name"></span>
                                </p>

                                <p class="mt-2">
                                    Dipakai oleh:
                                    <span class="font-black text-white" x-text="selectedRole.usersCount"></span>
                                    akun
                                </p>
                            </div>

                            <p
                                x-show="selectedRole.isSystem"
                                class="mt-4 text-sm font-bold text-amber-200">
                                Role system tidak dapat dihapus dari panel.
                            </p>

                            <p
                                x-show="! selectedRole.isSystem && selectedRole.usersCount > 0"
                                class="mt-4 text-sm font-bold text-amber-200">
                                Role ini masih digunakan oleh user atau admin, jadi belum bisa dihapus.
                            </p>

                        </div>

                        <form
                            method="POST"
                            :action="deleteAction"
                            class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2"
                            onsubmit="return confirm('Yakin ingin menghapus role ini?')">

                            @csrf
                            @method('DELETE')

                            <button
                                type="button"
                                @click="deleteOpen = false"
                                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                                Cancel
                            </button>

                            <button
                                type="submit"
                                :disabled="selectedRole.isSystem || selectedRole.usersCount > 0"
                                class="rounded-2xl bg-rose-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-50">
                                Hapus Role
                            </button>

                        </form>

                    </div>

                </template>

            </div>

        </div>

    @endcan

</section>

<script>
    function superAdminRolesPage(roles, permissionGroups, routes) {
        return {
            roles: roles,

            permissionGroups: permissionGroups,

            routes: routes,

            createOpen: false,
            detailOpen: false,
            editOpen: false,
            deleteOpen: false,

            selectedRole: null,

            editAction: '',
            deleteAction: '',

            createForm: {
                display_name: '',
                name: '',
                description: '',
                permissions: [],
            },

            editForm: {
                display_name: '',
                name: '',
                description: '',
                permissions: [],
            },

            findRole(id) {
                return this.roles.find((role) => Number(role.id) === Number(id));
            },

            route(template, id) {
                return String(template).replace('__ID__', id);
            },

            slugify(value) {
                return String(value ?? '')
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '');
            },

            openCreateModal() {
                this.createForm = {
                    display_name: '',
                    name: '',
                    description: '',
                    permissions: [],
                };

                this.createOpen = true;

                this.$nextTick(() => {
                    const watcher = this.$watch('createForm.display_name', (value) => {
                        if (! this.createForm.name) {
                            this.createForm.name = this.slugify(value);
                        }
                    });
                });
            },

            openDetailModal(id) {
                this.selectedRole = this.findRole(id);
                this.detailOpen = true;
            },

            openEditModal(id) {
                this.selectedRole = this.findRole(id);

                if (! this.selectedRole) {
                    return;
                }

                this.editAction = this.route(this.routes.update, this.selectedRole.id);

                this.editForm = {
                    display_name: this.selectedRole.displayName ?? '',
                    name: this.selectedRole.name ?? '',
                    description: this.selectedRole.description === '-' ? '' : (this.selectedRole.description ?? ''),
                    permissions: Array.isArray(this.selectedRole.permissions)
                        ? [...this.selectedRole.permissions]
                        : [],
                };

                this.editOpen = true;
            },

            openDeleteModal(id) {
                this.selectedRole = this.findRole(id);

                if (! this.selectedRole) {
                    return;
                }

                this.deleteAction = this.route(this.routes.destroy, this.selectedRole.id);

                this.deleteOpen = true;
            },

            toggleGroup(group, mode) {
                const target = mode === 'create'
                    ? this.createForm
                    : this.editForm;

                const groupPermissions = Array.isArray(group.permissions)
                    ? group.permissions
                    : [];

                const allSelected = groupPermissions.every((permission) => {
                    return target.permissions.includes(permission);
                });

                if (allSelected) {
                    target.permissions = target.permissions.filter((permission) => {
                        return ! groupPermissions.includes(permission);
                    });

                    return;
                }

                target.permissions = Array.from(
                    new Set([
                        ...target.permissions,
                        ...groupPermissions,
                    ])
                );
            },
        };
    }
</script>

@endsection
