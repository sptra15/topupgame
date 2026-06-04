@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE ADMIN MANAGEMENT DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data masih berupa dummy untuk tahap penyelesaian UI/UX.
    | Pada tahap backend, data akan berasal dari tabel users,
    | roles, permissions, model_has_roles, dan model_has_permissions.
    |
    */

    $admins = [
        [
            'id' => 1,
            'adminId' => 'ADM-2026-0001',
            'name' => 'Super Admin',
            'email' => 'superadmin@topupgame.com',
            'initial' => 'SA',
            'role' => 'super_admin',
            'roleLabel' => 'Super Admin',
            'department' => 'system',
            'departmentLabel' => 'System Management',
            'status' => 'active',
            'statusLabel' => 'Active',
            'isPrimary' => true,
            'avatar' => '',
            'phone' => '-',
            'lastLogin' => '28 Mei 2026, 15:42 WIB',
            'lastLoginIp' => '103.152.118.42',
            'createdAt' => '20 Mei 2026, 09:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:42 WIB',
            'createdBy' => 'System',
            'notes' => 'Akun Super Admin utama dengan akses penuh.',
            'permissions' => [
                'dashboard.view',
                'games.manage',
                'products.manage',
                'transactions.manage',
                'payments.manage',
                'customers.manage',
                'promos.manage',
                'cms.manage',
                'media.manage',
                'blogs.manage',
                'reports.view',
                'admins.manage',
                'roles.manage',
                'api-settings.manage',
                'system-settings.manage',
                'activity-logs.view',
                'security-logs.view',
                'backups.manage',
            ],
            'loginHistory' => [
                [
                    'time' => '28 Mei 2026, 15:42 WIB',
                    'ip' => '103.152.118.42',
                    'device' => 'Desktop',
                    'browser' => 'Google Chrome',
                    'location' => 'Jakarta, Indonesia',
                    'status' => 'success',
                ],
                [
                    'time' => '28 Mei 2026, 09:10 WIB',
                    'ip' => '103.152.118.42',
                    'device' => 'Desktop',
                    'browser' => 'Google Chrome',
                    'location' => 'Jakarta, Indonesia',
                    'status' => 'success',
                ],
            ],
        ],
        [
            'id' => 2,
            'adminId' => 'ADM-2026-0002',
            'name' => 'Admin Catalog',
            'email' => 'catalog@topupgame.com',
            'initial' => 'AC',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'department' => 'catalog',
            'departmentLabel' => 'Catalog Management',
            'status' => 'active',
            'statusLabel' => 'Active',
            'isPrimary' => false,
            'avatar' => '',
            'phone' => '-',
            'lastLogin' => '28 Mei 2026, 15:20 WIB',
            'lastLoginIp' => '36.88.214.16',
            'createdAt' => '21 Mei 2026, 10:12 WIB',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
            'createdBy' => 'Super Admin',
            'notes' => 'Mengelola data game, produk, promo, dan sinkronisasi katalog.',
            'permissions' => [
                'dashboard.view',
                'games.manage',
                'products.manage',
                'promos.manage',
                'media.view',
                'reports.view',
            ],
            'loginHistory' => [
                [
                    'time' => '28 Mei 2026, 15:20 WIB',
                    'ip' => '36.88.214.16',
                    'device' => 'Desktop',
                    'browser' => 'Google Chrome',
                    'location' => 'Depok, Indonesia',
                    'status' => 'success',
                ],
                [
                    'time' => '27 Mei 2026, 20:14 WIB',
                    'ip' => '36.88.214.16',
                    'device' => 'Desktop',
                    'browser' => 'Google Chrome',
                    'location' => 'Depok, Indonesia',
                    'status' => 'success',
                ],
            ],
        ],
        [
            'id' => 3,
            'adminId' => 'ADM-2026-0003',
            'name' => 'Admin Finance',
            'email' => 'finance@topupgame.com',
            'initial' => 'AF',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'department' => 'finance',
            'departmentLabel' => 'Finance',
            'status' => 'active',
            'statusLabel' => 'Active',
            'isPrimary' => false,
            'avatar' => '',
            'phone' => '-',
            'lastLogin' => '28 Mei 2026, 14:56 WIB',
            'lastLoginIp' => '114.10.118.201',
            'createdAt' => '21 Mei 2026, 11:18 WIB',
            'updatedAt' => '28 Mei 2026, 14:56 WIB',
            'createdBy' => 'Super Admin',
            'notes' => 'Mengelola pembayaran, transaksi, dan laporan pendapatan.',
            'permissions' => [
                'dashboard.view',
                'transactions.view',
                'payments.manage',
                'reports.view',
                'reports.export',
            ],
            'loginHistory' => [
                [
                    'time' => '28 Mei 2026, 14:56 WIB',
                    'ip' => '114.10.118.201',
                    'device' => 'Laptop',
                    'browser' => 'Safari',
                    'location' => 'Bandung, Indonesia',
                    'status' => 'success',
                ],
                [
                    'time' => '27 Mei 2026, 20:14 WIB',
                    'ip' => '114.10.118.201',
                    'device' => 'Laptop',
                    'browser' => 'Safari',
                    'location' => 'Bandung, Indonesia',
                    'status' => 'success',
                ],
            ],
        ],
        [
            'id' => 4,
            'adminId' => 'ADM-2026-0004',
            'name' => 'Admin Content',
            'email' => 'content@topupgame.com',
            'initial' => 'AD',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'department' => 'content',
            'departmentLabel' => 'Content Management',
            'status' => 'active',
            'statusLabel' => 'Active',
            'isPrimary' => false,
            'avatar' => '',
            'phone' => '-',
            'lastLogin' => '28 Mei 2026, 14:30 WIB',
            'lastLoginIp' => '125.161.84.22',
            'createdAt' => '22 Mei 2026, 08:20 WIB',
            'updatedAt' => '28 Mei 2026, 14:30 WIB',
            'createdBy' => 'Super Admin',
            'notes' => 'Mengelola CMS, media manager, blog, dan berita.',
            'permissions' => [
                'dashboard.view',
                'cms.manage',
                'media.manage',
                'blogs.manage',
                'promos.view',
            ],
            'loginHistory' => [
                [
                    'time' => '28 Mei 2026, 14:30 WIB',
                    'ip' => '125.161.84.22',
                    'device' => 'Mobile',
                    'browser' => 'Google Chrome Mobile',
                    'location' => 'Bekasi, Indonesia',
                    'status' => 'success',
                ],
                [
                    'time' => '27 Mei 2026, 18:46 WIB',
                    'ip' => '125.161.84.22',
                    'device' => 'Mobile',
                    'browser' => 'Google Chrome Mobile',
                    'location' => 'Bekasi, Indonesia',
                    'status' => 'success',
                ],
            ],
        ],
        [
            'id' => 5,
            'adminId' => 'ADM-2026-0005',
            'name' => 'Admin Customer',
            'email' => 'customer@topupgame.com',
            'initial' => 'AU',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'department' => 'customer-support',
            'departmentLabel' => 'Customer Support',
            'status' => 'suspended',
            'statusLabel' => 'Suspended',
            'isPrimary' => false,
            'avatar' => '',
            'phone' => '-',
            'lastLogin' => '27 Mei 2026, 18:12 WIB',
            'lastLoginIp' => '182.253.120.18',
            'createdAt' => '22 Mei 2026, 09:40 WIB',
            'updatedAt' => '28 Mei 2026, 13:18 WIB',
            'createdBy' => 'Super Admin',
            'notes' => 'Akun sedang ditangguhkan untuk pemeriksaan internal.',
            'permissions' => [
                'dashboard.view',
                'customers.manage',
                'transactions.view',
            ],
            'loginHistory' => [
                [
                    'time' => '27 Mei 2026, 18:12 WIB',
                    'ip' => '182.253.120.18',
                    'device' => 'Desktop',
                    'browser' => 'Mozilla Firefox',
                    'location' => 'Tangerang, Indonesia',
                    'status' => 'success',
                ],
                [
                    'time' => '27 Mei 2026, 18:10 WIB',
                    'ip' => '182.253.120.18',
                    'device' => 'Desktop',
                    'browser' => 'Mozilla Firefox',
                    'location' => 'Tangerang, Indonesia',
                    'status' => 'failed',
                ],
            ],
        ],
        [
            'id' => 6,
            'adminId' => 'ADM-2026-0006',
            'name' => 'Admin Trial',
            'email' => 'trial@topupgame.com',
            'initial' => 'AT',
            'role' => 'admin',
            'roleLabel' => 'Admin',
            'department' => 'catalog',
            'departmentLabel' => 'Catalog Management',
            'status' => 'inactive',
            'statusLabel' => 'Inactive',
            'isPrimary' => false,
            'avatar' => '',
            'phone' => '-',
            'lastLogin' => '-',
            'lastLoginIp' => '-',
            'createdAt' => '27 Mei 2026, 10:18 WIB',
            'updatedAt' => '27 Mei 2026, 10:18 WIB',
            'createdBy' => 'Super Admin',
            'notes' => 'Akun belum diaktifkan.',
            'permissions' => [
                'dashboard.view',
                'products.view',
            ],
            'loginHistory' => [],
        ],
    ];

    $permissionGroups = [
        [
            'group' => 'Dashboard',
            'icon' => '🏠',
            'items' => [
                [
                    'key' => 'dashboard.view',
                    'label' => 'View Dashboard',
                ],
            ],
        ],
        [
            'group' => 'Catalog',
            'icon' => '🎮',
            'items' => [
                [
                    'key' => 'games.manage',
                    'label' => 'Manage Games',
                ],
                [
                    'key' => 'products.view',
                    'label' => 'View Products',
                ],
                [
                    'key' => 'products.manage',
                    'label' => 'Manage Products',
                ],
                [
                    'key' => 'promos.view',
                    'label' => 'View Promos',
                ],
                [
                    'key' => 'promos.manage',
                    'label' => 'Manage Promos',
                ],
            ],
        ],
        [
            'group' => 'Transactions',
            'icon' => '🧾',
            'items' => [
                [
                    'key' => 'transactions.view',
                    'label' => 'View Transactions',
                ],
                [
                    'key' => 'transactions.manage',
                    'label' => 'Manage Transactions',
                ],
                [
                    'key' => 'payments.manage',
                    'label' => 'Manage Payments',
                ],
            ],
        ],
        [
            'group' => 'Customers',
            'icon' => '👥',
            'items' => [
                [
                    'key' => 'customers.manage',
                    'label' => 'Manage Customers',
                ],
            ],
        ],
        [
            'group' => 'Content',
            'icon' => '📰',
            'items' => [
                [
                    'key' => 'cms.manage',
                    'label' => 'Manage CMS',
                ],
                [
                    'key' => 'media.view',
                    'label' => 'View Media',
                ],
                [
                    'key' => 'media.manage',
                    'label' => 'Manage Media',
                ],
                [
                    'key' => 'blogs.manage',
                    'label' => 'Manage Blog & News',
                ],
            ],
        ],
        [
            'group' => 'Reports',
            'icon' => '📊',
            'items' => [
                [
                    'key' => 'reports.view',
                    'label' => 'View Reports',
                ],
                [
                    'key' => 'reports.export',
                    'label' => 'Export Reports',
                ],
            ],
        ],
        [
            'group' => 'Super Admin',
            'icon' => '🛡️',
            'items' => [
                [
                    'key' => 'admins.manage',
                    'label' => 'Manage Admin Accounts',
                ],
                [
                    'key' => 'roles.manage',
                    'label' => 'Manage Roles & Permissions',
                ],
                [
                    'key' => 'api-settings.manage',
                    'label' => 'Manage API Settings',
                ],
                [
                    'key' => 'system-settings.manage',
                    'label' => 'Manage System Settings',
                ],
                [
                    'key' => 'activity-logs.view',
                    'label' => 'View Activity Logs',
                ],
                [
                    'key' => 'security-logs.view',
                    'label' => 'View Security Logs',
                ],
                [
                    'key' => 'backups.manage',
                    'label' => 'Manage Backups',
                ],
            ],
        ],
    ];
@endphp

<section
    x-data="adminManagement(
        @js($admins),
        @js($permissionGroups)
    )"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Access Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Admin Management
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola akun administrator, status akses, departemen, permission, dan riwayat login staf internal.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="exportAdmins()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📥 Export Admins

            </button>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Admin

            </button>

        </div>

    </div>

    {{-- =========================================================
        OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Role-Based Access Control Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Kelola Akses Admin

                    <span class="gradient-text block">
                        Secara Aman dan Terstruktur
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Berikan akses sesuai tanggung jawab agar setiap admin hanya dapat membuka modul yang diperlukan.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-102.5">

                @foreach([
                    [
                        'title' => 'Total Admins',
                        'value' => '12',
                        'icon' => '👤',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Active Admins',
                        'value' => '9',
                        'icon' => '✅',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Suspended',
                        'value' => '2',
                        'icon' => '⛔',
                        'class' => 'text-red-400',
                    ],
                    [
                        'title' => 'Inactive',
                        'value' => '1',
                        'icon' => '⏸️',
                        'class' => 'text-yellow-400',
                    ],
                ] as $overview)

                    <article class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:p-5">

                        <div class="text-xl sm:text-2xl">
                            {{ $overview['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $overview['title'] }}
                        </p>

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $overview['class'] }}">
                            {{ $overview['value'] }}
                        </h3>

                    </article>

                @endforeach

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Super Admin',
                'value' => '1',
                'icon' => '🛡️',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Catalog Team',
                'value' => '3',
                'icon' => '🎮',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Finance Team',
                'value' => '2',
                'icon' => '💳',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Content Team',
                'value' => '3',
                'icon' => '📰',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Support Team',
                'value' => '3',
                'icon' => '💬',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['iconClass'] }}">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                    {{ $stat['title'] }}
                </p>

                <h2 class="mt-2 text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                    {{ $stat['value'] }}
                </h2>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER PANEL
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Admin Accounts
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari akun berdasarkan admin ID, nama, email, role, atau departemen.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>

                akun admin preview.

            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_180px_220px_auto]">

            <div>

                <label
                    for="admin_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Admin

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="admin_search"
                        name="admin_search"
                        x-model="search"
                        type="text"
                        placeholder="Admin ID, nama, atau email..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label
                    for="admin_role"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Role

                </label>

                <div class="relative mt-2">

                    <select
                        id="admin_role"
                        name="admin_role"
                        x-model="role"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Role
                        </option>

                        <option value="super_admin">
                            Super Admin
                        </option>

                        <option value="admin">
                            Admin
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="admin_status"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Status

                </label>

                <div class="relative mt-2">

                    <select
                        id="admin_status"
                        name="admin_status"
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Status
                        </option>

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

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label
                    for="admin_department"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Department

                </label>

                <div class="relative mt-2">

                    <select
                        id="admin_department"
                        name="admin_department"
                        x-model="department"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Department
                        </option>

                        <option value="system">
                            System Management
                        </option>

                        <option value="catalog">
                            Catalog Management
                        </option>

                        <option value="finance">
                            Finance
                        </option>

                        <option value="content">
                            Content Management
                        </option>

                        <option value="customer-support">
                            Customer Support
                        </option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        ADMIN ACCOUNT CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="admin in admins"
            :key="admin.id">

            <article
                x-show="matches(admin)"
                x-transition.opacity.duration.200ms
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex flex-col gap-5">

                    {{-- Identity --}}
                    <div class="flex flex-col gap-4 min-[500px]:flex-row min-[500px]:items-start min-[500px]:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="roleAvatarClass(admin.role)"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-sm font-black">

                                <span x-text="admin.initial"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2
                                        x-text="admin.name"
                                        class="wrap-break-word text-base font-black sm:text-lg">
                                    </h2>

                                    <span
                                        x-text="admin.roleLabel"
                                        :class="roleClass(admin.role)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-text="admin.statusLabel"
                                        :class="statusClass(admin.status)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-show="admin.isPrimary"
                                        class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-bold text-yellow-300">

                                        ⭐ Primary

                                    </span>

                                </div>

                                <p
                                    x-text="admin.email"
                                    class="mt-2 wrap-break-word text-sm text-gray-400">
                                </p>

                                <button
                                    type="button"
                                    @click="copyText(admin.adminId, 'Admin ID')"
                                    class="mt-2 wrap-break-word text-left text-xs font-black text-violet-400 transition hover:text-violet-300">

                                    <span x-text="admin.adminId"></span>

                                    <span class="ml-1">
                                        📋
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-3">

                            <button
                                type="button"
                                @click="openDetail(admin)"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="openEdit(admin)"
                                class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                Edit

                            </button>

                            <button
                                type="button"
                                @click="openDeleteModal(admin)"
                                :disabled="admin.isPrimary"
                                :class="admin.isPrimary
                                    ? 'cursor-not-allowed border-gray-500/20 bg-gray-500/10 text-gray-500'
                                    : 'border-red-500/20 bg-red-500/10 text-red-300 hover:bg-red-500/20'"
                                class="rounded-xl border px-4 py-3 text-xs font-bold transition">

                                Delete

                            </button>

                        </div>

                    </div>

                    {{-- Department --}}
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <div class="flex flex-col gap-3 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                            <div>

                                <p class="text-[10px] text-gray-500">
                                    Department
                                </p>

                                <h3
                                    x-text="admin.departmentLabel"
                                    class="mt-1 text-sm font-black text-cyan-400">
                                </h3>

                            </div>

                            <div class="min-[440px]:text-right">

                                <p class="text-[10px] text-gray-500">
                                    Permission Count
                                </p>

                                <h3
                                    x-text="admin.permissions.length"
                                    class="mt-1 text-sm font-black text-violet-400">
                                </h3>

                            </div>

                        </div>

                        <p
                            x-text="admin.notes"
                            class="mt-3 text-sm leading-relaxed text-gray-400">
                        </p>

                    </article>

                    {{-- Metadata --}}
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Last Login
                            </p>

                            <p
                                x-text="admin.lastLogin"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Last Login IP
                            </p>

                            <p
                                x-text="admin.lastLoginIp"
                                class="mt-1 truncate text-xs font-black text-cyan-400">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Created By
                            </p>

                            <p
                                x-text="admin.createdBy"
                                class="mt-1 truncate text-xs font-black">
                            </p>

                        </article>

                        <article class="min-w-0 rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Updated At
                            </p>

                            <p
                                x-text="admin.updatedAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                    </div>

                    {{-- Quick Actions --}}
                    <div class="grid grid-cols-1 gap-2 min-[420px]:grid-cols-3">

                        <button
                            type="button"
                            @click="toggleAccountStatus(admin)"
                            :disabled="admin.isPrimary"
                            :class="admin.isPrimary
                                ? 'cursor-not-allowed border-gray-500/20 bg-gray-500/10 text-gray-500'
                                : admin.status === 'active'
                                    ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20'
                                    : 'border-green-500/20 bg-green-500/10 text-green-300 hover:bg-green-500/20'"
                            class="rounded-xl border px-4 py-3 text-xs font-bold transition">

                            <span x-text="admin.status === 'active' ? 'Suspend Account' : 'Activate Account'"></span>

                        </button>

                        <button
                            type="button"
                            @click="resetPassword(admin)"
                            class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Reset Password

                        </button>

                        <button
                            type="button"
                            @click="openPermissionModal(admin)"
                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Permissions

                        </button>

                    </div>

                </div>

            </article>

        </template>

    </div>

    {{-- =========================================================
        EMPTY STATE
    ========================================================== --}}
    <div
        x-show="visibleCount() === 0"
        x-cloak
        class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Akun Admin Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh akun admin.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        PAGINATION PREVIEW
    ========================================================== --}}
    <div
        x-show="visibleCount() > 0"
        class="flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

        <p class="text-sm text-gray-400">

            Menampilkan

            <span
                x-text="visibleCount()"
                class="font-black text-white">
            </span>

            akun admin preview.

        </p>

        <div class="flex flex-wrap items-center gap-2">

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs text-gray-400 transition hover:bg-white/10">

                ← Previous

            </button>

            <button
                type="button"
                class="rounded-xl bg-violet-600 px-3 py-2.5 text-xs font-bold">

                1

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10">

                2

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10">

                Next →

            </button>

        </div>

    </div>

    {{-- =========================================================
        ADD ADMIN MODAL
    ========================================================== --}}
    <div
        id="addAdminModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Access Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Akun Admin
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addAdminModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Basic Information
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Admin Name *
                            </label>

                            <input
                                x-model="newAdmin.name"
                                type="text"
                                placeholder="Contoh: Admin Catalog"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Email Address *
                            </label>

                            <input
                                x-model="newAdmin.email"
                                type="email"
                                placeholder="admin@topupgame.com"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Role *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="newAdmin.role"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="admin">
                                        Admin
                                    </option>

                                    <option value="super_admin">
                                        Super Admin
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Department *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="newAdmin.department"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="">
                                        Pilih Department
                                    </option>

                                    <option value="system">
                                        System Management
                                    </option>

                                    <option value="catalog">
                                        Catalog Management
                                    </option>

                                    <option value="finance">
                                        Finance
                                    </option>

                                    <option value="content">
                                        Content Management
                                    </option>

                                    <option value="customer-support">
                                        Customer Support
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Temporary Password *
                            </label>

                            <input
                                x-model="newAdmin.password"
                                type="password"
                                placeholder="Minimal 8 karakter"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Confirm Password *
                            </label>

                            <input
                                x-model="newAdmin.passwordConfirmation"
                                type="password"
                                placeholder="Ulangi temporary password"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Notes
                            </label>

                            <textarea
                                x-model="newAdmin.notes"
                                rows="3"
                                placeholder="Catatan internal mengenai tanggung jawab admin..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Permission Access
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Pilih modul yang dapat diakses oleh akun admin baru.
                    </p>

                    <div class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-2">

                        <template
                            x-for="group in permissionGroups"
                            :key="group.group">

                            <article class="rounded-3xl border border-white/10 bg-slate-950/50 p-4">

                                <h4 class="font-black">

                                    <span x-text="group.icon"></span>

                                    <span
                                        x-text="group.group"
                                        class="ml-1">
                                    </span>

                                </h4>

                                <div class="mt-4 space-y-3">

                                    <template
                                        x-for="permission in group.items"
                                        :key="permission.key">

                                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3 transition hover:bg-white/10">

                                            <input
                                                type="checkbox"
                                                :value="permission.key"
                                                x-model="newAdmin.permissions"
                                                class="h-4 w-4 rounded border-white/20 bg-slate-900 text-violet-600 focus:ring-violet-500">

                                            <span
                                                x-text="permission.label"
                                                class="text-sm font-semibold text-gray-300">
                                            </span>

                                        </label>

                                    </template>

                                </div>

                            </article>

                        </template>

                    </div>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addAdminModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createAdmin()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Admin

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT ADMIN MODAL
    ========================================================== --}}
    <div
        id="editAdminModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Access Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Akun Admin
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editAdminModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Basic Information
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Admin Name *
                            </label>

                            <input
                                x-model="editAdmin.name"
                                type="text"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Email Address *
                            </label>

                            <input
                                x-model="editAdmin.email"
                                type="email"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Role *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="editAdmin.role"
                                    :disabled="editAdmin.isPrimary"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="admin">
                                        Admin
                                    </option>

                                    <option value="super_admin">
                                        Super Admin
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Department *
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="editAdmin.department"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                    <option value="system">
                                        System Management
                                    </option>

                                    <option value="catalog">
                                        Catalog Management
                                    </option>

                                    <option value="finance">
                                        Finance
                                    </option>

                                    <option value="content">
                                        Content Management
                                    </option>

                                    <option value="customer-support">
                                        Customer Support
                                    </option>

                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Account Status
                            </label>

                            <div class="relative mt-3">

                                <select
                                    x-model="editAdmin.status"
                                    :disabled="editAdmin.isPrimary"
                                    class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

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

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                    ▼
                                </div>

                            </div>

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Admin ID
                            </label>

                            <input
                                x-model="editAdmin.adminId"
                                type="text"
                                disabled
                                class="mt-3 w-full cursor-not-allowed rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-gray-500 opacity-70">

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Notes
                            </label>

                            <textarea
                                x-model="editAdmin.notes"
                                rows="3"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

                <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                    <h3 class="font-black">
                        Permission Access
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-2">

                        <template
                            x-for="group in permissionGroups"
                            :key="group.group">

                            <article class="rounded-3xl border border-white/10 bg-slate-950/50 p-4">

                                <h4 class="font-black">

                                    <span x-text="group.icon"></span>

                                    <span
                                        x-text="group.group"
                                        class="ml-1">
                                    </span>

                                </h4>

                                <div class="mt-4 space-y-3">

                                    <template
                                        x-for="permission in group.items"
                                        :key="permission.key">

                                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3 transition hover:bg-white/10">

                                            <input
                                                type="checkbox"
                                                :value="permission.key"
                                                x-model="editAdmin.permissions"
                                                :disabled="editAdmin.isPrimary"
                                                class="h-4 w-4 rounded border-white/20 bg-slate-900 text-violet-600 focus:ring-violet-500 disabled:cursor-not-allowed disabled:opacity-50">

                                            <span
                                                x-text="permission.label"
                                                class="text-sm font-semibold text-gray-300">
                                            </span>

                                        </label>

                                    </template>

                                </div>

                            </article>

                        </template>

                    </div>

                </article>

                <article
                    x-show="editAdmin.isPrimary"
                    class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Akun Super Admin utama tidak dapat diturunkan role-nya, ditangguhkan, atau dikurangi permission-nya.
                    </p>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editAdminModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveEdit()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DETAIL ADMIN MODAL
    ========================================================== --}}
    <div
        id="adminDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Admin Account Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Akun Admin
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('adminDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedAdmin">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 min-[480px]:flex-row min-[480px]:items-start min-[480px]:justify-between">

                            <div class="flex min-w-0 items-start gap-4">

                                <div
                                    :class="roleAvatarClass(selectedAdmin.role)"
                                    class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl text-base font-black">

                                    <span x-text="selectedAdmin.initial"></span>

                                </div>

                                <div class="min-w-0">

                                    <div class="flex flex-wrap items-center gap-2">

                                        <h3
                                            x-text="selectedAdmin.name"
                                            class="wrap-break-word text-xl font-black">
                                        </h3>

                                        <span
                                            x-text="selectedAdmin.roleLabel"
                                            :class="roleClass(selectedAdmin.role)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                        </span>

                                        <span
                                            x-text="selectedAdmin.statusLabel"
                                            :class="statusClass(selectedAdmin.status)"
                                            class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                        </span>

                                    </div>

                                    <p
                                        x-text="selectedAdmin.email"
                                        class="mt-2 wrap-break-word text-sm text-gray-300">
                                    </p>

                                    <p
                                        x-text="selectedAdmin.adminId"
                                        class="mt-2 text-xs font-black text-violet-300">
                                    </p>

                                </div>

                            </div>

                            <button
                                type="button"
                                @click="copyText(selectedAdmin.adminId, 'Admin ID')"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                                📋 Copy Admin ID

                            </button>

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-4">

                        <template
                            x-for="item in [
                                ['Department', selectedAdmin.departmentLabel],
                                ['Last Login', selectedAdmin.lastLogin],
                                ['Last Login IP', selectedAdmin.lastLoginIp],
                                ['Created By', selectedAdmin.createdBy],
                                ['Created At', selectedAdmin.createdAt],
                                ['Updated At', selectedAdmin.updatedAt],
                                ['Permission Count', selectedAdmin.permissions.length],
                                ['Primary Account', selectedAdmin.isPrimary ? 'Yes' : 'No']
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h4
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h4>

                            </article>

                        </template>

                    </div>

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Internal Notes
                        </h3>

                        <p
                            x-text="selectedAdmin.notes"
                            class="mt-3 text-sm leading-7 text-gray-300">
                        </p>

                    </article>

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            Assigned Permissions
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-2">

                            <template
                                x-for="permission in selectedAdmin.permissions"
                                :key="permission">

                                <span
                                    x-text="permission"
                                    class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-bold text-cyan-300">
                                </span>

                            </template>

                        </div>

                    </article>

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                        <h3 class="font-black">
                            Login History
                        </h3>

                        <div class="mt-5 space-y-3">

                            <template
                                x-for="history in selectedAdmin.loginHistory"
                                :key="`${history.time}-${history.ip}`">

                                <article class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                                    <div class="flex flex-col gap-3 min-[480px]:flex-row min-[480px]:items-start min-[480px]:justify-between">

                                        <div>

                                            <p
                                                x-text="history.time"
                                                class="text-sm font-black">
                                            </p>

                                            <p
                                                x-text="`${history.device} • ${history.browser}`"
                                                class="mt-2 text-xs text-gray-400">
                                            </p>

                                            <p
                                                x-text="history.location"
                                                class="mt-1 text-xs text-gray-500">
                                            </p>

                                        </div>

                                        <div class="flex flex-wrap items-center gap-2">

                                            <span
                                                x-text="history.ip"
                                                class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1 text-[10px] font-bold text-cyan-300">
                                            </span>

                                            <span
                                                x-text="history.status === 'success' ? 'Success' : 'Failed'"
                                                :class="history.status === 'success'
                                                    ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                                    : 'border-red-500/20 bg-red-500/10 text-red-300'"
                                                class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                            </span>

                                        </div>

                                    </div>

                                </article>

                            </template>

                            <div
                                x-show="selectedAdmin.loginHistory.length === 0"
                                class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-sm text-gray-400">
                                    Belum ada riwayat login.
                                </p>

                            </div>

                        </div>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-3 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('adminDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="resetPassword(selectedAdmin)"
                    class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                    Reset Password

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('adminDetailModal');
                        openEdit(selectedAdmin);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Admin

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        PERMISSION MODAL
    ========================================================== --}}
    <div
        id="adminPermissionModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Permission Access
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Assigned Permissions
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('adminPermissionModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedAdmin">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <h3
                            x-text="selectedAdmin.name"
                            class="text-lg font-black">
                        </h3>

                        <p
                            x-text="selectedAdmin.email"
                            class="mt-2 text-sm text-gray-300">
                        </p>

                        <p class="mt-3 text-sm text-gray-400">

                            Total permission:

                            <span
                                x-text="selectedAdmin.permissions.length"
                                class="font-black text-violet-300">
                            </span>

                        </p>

                    </article>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                        <template
                            x-for="group in permissionGroups"
                            :key="group.group">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <h3 class="font-black">

                                    <span x-text="group.icon"></span>

                                    <span
                                        x-text="group.group"
                                        class="ml-1">
                                    </span>

                                </h3>

                                <div class="mt-4 space-y-3">

                                    <template
                                        x-for="permission in group.items"
                                        :key="permission.key">

                                        <article
                                            :class="selectedAdmin.permissions.includes(permission.key)
                                                ? 'border-green-500/20 bg-green-500/10'
                                                : 'border-white/10 bg-white/5 opacity-60'"
                                            class="rounded-2xl border p-3">

                                            <div class="flex items-center justify-between gap-3">

                                                <p
                                                    x-text="permission.label"
                                                    class="text-sm font-semibold text-gray-300">
                                                </p>

                                                <span
                                                    x-text="selectedAdmin.permissions.includes(permission.key)
                                                        ? 'ACTIVE'
                                                        : 'OFF'"
                                                    :class="selectedAdmin.permissions.includes(permission.key)
                                                        ? 'text-green-300'
                                                        : 'text-gray-500'"
                                                    class="text-[10px] font-black">
                                                </span>

                                            </div>

                                        </article>

                                    </template>

                                </div>

                            </article>

                        </template>

                    </div>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('adminPermissionModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('adminPermissionModal');
                        openEdit(selectedAdmin);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Permissions

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DELETE ADMIN MODAL
    ========================================================== --}}
    <div
        id="deleteAdminModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-red-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/10 text-2xl">
                    🗑️
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Hapus Akun Admin?
                </h2>

                <template x-if="selectedAdmin">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Akun berikut akan dihapus dari Admin Management:
                        </p>

                        <article class="mt-4 rounded-3xl border border-red-500/20 bg-red-500/10 p-4">

                            <h3
                                x-text="selectedAdmin.name"
                                class="font-black">
                            </h3>

                            <p
                                x-text="selectedAdmin.email"
                                class="mt-2 wrap-break-word text-sm text-gray-300">
                            </p>

                            <p
                                x-text="selectedAdmin.adminId"
                                class="mt-2 text-xs font-black text-red-300">
                            </p>

                        </article>

                        <p class="mt-4 text-sm font-bold leading-relaxed text-yellow-400">
                            ⚠ Pastikan seluruh aktivitas akun sudah selesai sebelum menghapus akses admin.
                        </p>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('deleteAdminModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="deleteAdmin()"
                    class="rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700">

                    Delete Admin

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function adminManagement(initialAdmins, initialPermissionGroups)
    {
        return {
            admins: structuredClone(initialAdmins),
            permissionGroups:
                structuredClone(initialPermissionGroups),

            search: '',
            role: 'all',
            status: 'all',
            department: 'all',

            selectedAdmin: null,

            newAdmin: {
                name: '',
                email: '',
                role: 'admin',
                department: '',
                password: '',
                passwordConfirmation: '',
                notes: '',
                permissions: [
                    'dashboard.view',
                ],
            },

            editAdmin: {
                id: null,
                adminId: '',
                name: '',
                email: '',
                role: '',
                department: '',
                status: '',
                notes: '',
                permissions: [],
                isPrimary: false,
            },

            matches(admin)
            {
                const keyword =
                    this.search.trim().toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    admin.adminId
                        .toLowerCase()
                        .includes(keyword) ||
                    admin.name
                        .toLowerCase()
                        .includes(keyword) ||
                    admin.email
                        .toLowerCase()
                        .includes(keyword) ||
                    admin.roleLabel
                        .toLowerCase()
                        .includes(keyword) ||
                    admin.departmentLabel
                        .toLowerCase()
                        .includes(keyword);

                const matchesRole =
                    this.role === 'all' ||
                    admin.role === this.role;

                const matchesStatus =
                    this.status === 'all' ||
                    admin.status === this.status;

                const matchesDepartment =
                    this.department === 'all' ||
                    admin.department === this.department;

                return (
                    matchesSearch &&
                    matchesRole &&
                    matchesStatus &&
                    matchesDepartment
                );
            },

            visibleCount()
            {
                return this.admins.filter((admin) => {
                    return this.matches(admin);
                }).length;
            },

            resetFilter()
            {
                this.search = '';
                this.role = 'all';
                this.status = 'all';
                this.department = 'all';

                showToast(
                    'info',
                    'Filter akun admin berhasil direset.'
                );
            },

            departmentLabel(department)
            {
                const labels = {
                    system:
                        'System Management',
                    catalog:
                        'Catalog Management',
                    finance:
                        'Finance',
                    content:
                        'Content Management',
                    'customer-support':
                        'Customer Support',
                };

                return labels[department] ?? department;
            },

            roleLabel(role)
            {
                const labels = {
                    super_admin:
                        'Super Admin',
                    admin:
                        'Admin',
                };

                return labels[role] ?? role;
            },

            statusLabel(status)
            {
                const labels = {
                    active:
                        'Active',
                    inactive:
                        'Inactive',
                    suspended:
                        'Suspended',
                };

                return labels[status] ?? status;
            },

            statusClass(status)
            {
                const classes = {
                    active:
                        'border-green-500/20 bg-green-500/10 text-green-300',
                    inactive:
                        'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
                    suspended:
                        'border-red-500/20 bg-red-500/10 text-red-300',
                };

                return classes[status] ?? classes.inactive;
            },

            roleClass(role)
            {
                const classes = {
                    super_admin:
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                    admin:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                };

                return classes[role] ?? classes.admin;
            },

            roleAvatarClass(role)
            {
                const classes = {
                    super_admin:
                        'bg-violet-600 text-white',
                    admin:
                        'bg-cyan-600 text-white',
                };

                return classes[role] ?? classes.admin;
            },

            initials(name)
            {
                return String(name)
                    .trim()
                    .split(/\s+/)
                    .slice(0, 2)
                    .map((item) => {
                        return item.charAt(0);
                    })
                    .join('')
                    .toUpperCase();
            },

            openAddModal()
            {
                this.newAdmin = {
                    name: '',
                    email: '',
                    role: 'admin',
                    department: '',
                    password: '',
                    passwordConfirmation: '',
                    notes: '',
                    permissions: [
                        'dashboard.view',
                    ],
                };

                openModal('addAdminModal');
            },

            validateNewAdmin()
            {
                if (
                    this.newAdmin.name.trim() === '' ||
                    this.newAdmin.email.trim() === '' ||
                    this.newAdmin.department === '' ||
                    this.newAdmin.password === '' ||
                    this.newAdmin.passwordConfirmation === ''
                )
                {
                    showToast(
                        'warning',
                        'Lengkapi nama, email, department, dan temporary password.'
                    );

                    return false;
                }

                if (
                    this.newAdmin.password.length < 8
                )
                {
                    showToast(
                        'warning',
                        'Temporary password minimal 8 karakter.'
                    );

                    return false;
                }

                if (
                    this.newAdmin.password !==
                    this.newAdmin.passwordConfirmation
                )
                {
                    showToast(
                        'warning',
                        'Konfirmasi password tidak sesuai.'
                    );

                    return false;
                }

                const emailExists =
                    this.admins.some((admin) => {
                        return (
                            admin.email.toLowerCase() ===
                            this.newAdmin.email
                                .trim()
                                .toLowerCase()
                        );
                    });

                if (emailExists)
                {
                    showToast(
                        'warning',
                        'Email sudah digunakan oleh akun admin lain.'
                    );

                    return false;
                }

                return true;
            },

            createAdmin()
            {
                if (!this.validateNewAdmin())
                {
                    return;
                }

                const generatedNumber =
                    String(
                        this.admins.length + 1
                    ).padStart(4, '0');

                const admin = {
                    id: Date.now(),
                    adminId:
                        `ADM-2026-${generatedNumber}`,
                    name:
                        this.newAdmin.name.trim(),
                    email:
                        this.newAdmin.email
                            .trim()
                            .toLowerCase(),
                    initial:
                        this.initials(
                            this.newAdmin.name
                        ),
                    role:
                        this.newAdmin.role,
                    roleLabel:
                        this.roleLabel(
                            this.newAdmin.role
                        ),
                    department:
                        this.newAdmin.department,
                    departmentLabel:
                        this.departmentLabel(
                            this.newAdmin.department
                        ),
                    status:
                        'inactive',
                    statusLabel:
                        'Inactive',
                    isPrimary:
                        false,
                    avatar:
                        '',
                    phone:
                        '-',
                    lastLogin:
                        '-',
                    lastLoginIp:
                        '-',
                    createdAt:
                        'Baru saja',
                    updatedAt:
                        'Baru saja',
                    createdBy:
                        'Current Super Admin',
                    notes:
                        this.newAdmin.notes.trim() ||
                        'Akun admin baru.',
                    permissions:
                        structuredClone(
                            this.newAdmin.permissions
                        ),
                    loginHistory:
                        [],
                };

                this.admins.unshift(admin);

                closeModal('addAdminModal');

                showToast(
                    'success',
                    `Akun ${admin.name} berhasil ditambahkan sebagai preview UI.`
                );
            },

            openEdit(admin)
            {
                if (!admin)
                {
                    return;
                }

                this.selectedAdmin = admin;

                this.editAdmin = {
                    id: admin.id,
                    adminId: admin.adminId,
                    name: admin.name,
                    email: admin.email,
                    role: admin.role,
                    department: admin.department,
                    status: admin.status,
                    notes: admin.notes,
                    permissions:
                        structuredClone(
                            admin.permissions
                        ),
                    isPrimary: admin.isPrimary,
                };

                openModal('editAdminModal');
            },

            saveEdit()
            {
                const admin =
                    this.admins.find((item) => {
                        return item.id ===
                            this.editAdmin.id;
                    });

                if (!admin)
                {
                    return;
                }

                if (
                    this.editAdmin.name.trim() === '' ||
                    this.editAdmin.email.trim() === '' ||
                    this.editAdmin.department === ''
                )
                {
                    showToast(
                        'warning',
                        'Nama, email, dan department wajib diisi.'
                    );

                    return;
                }

                const emailExists =
                    this.admins.some((item) => {
                        return (
                            item.email.toLowerCase() ===
                            this.editAdmin.email
                                .trim()
                                .toLowerCase() &&
                            item.id !==
                            this.editAdmin.id
                        );
                    });

                if (emailExists)
                {
                    showToast(
                        'warning',
                        'Email sudah digunakan oleh akun admin lain.'
                    );

                    return;
                }

                if (admin.isPrimary)
                {
                    this.editAdmin.role =
                        'super_admin';

                    this.editAdmin.status =
                        'active';

                    this.editAdmin.permissions =
                        structuredClone(
                            admin.permissions
                        );
                }

                Object.assign(admin, {
                    name:
                        this.editAdmin.name.trim(),
                    email:
                        this.editAdmin.email
                            .trim()
                            .toLowerCase(),
                    initial:
                        this.initials(
                            this.editAdmin.name
                        ),
                    role:
                        this.editAdmin.role,
                    roleLabel:
                        this.roleLabel(
                            this.editAdmin.role
                        ),
                    department:
                        this.editAdmin.department,
                    departmentLabel:
                        this.departmentLabel(
                            this.editAdmin.department
                        ),
                    status:
                        this.editAdmin.status,
                    statusLabel:
                        this.statusLabel(
                            this.editAdmin.status
                        ),
                    notes:
                        this.editAdmin.notes.trim(),
                    permissions:
                        structuredClone(
                            this.editAdmin.permissions
                        ),
                    updatedAt:
                        'Baru saja',
                });

                closeModal('editAdminModal');

                showToast(
                    'success',
                    `Akun ${admin.name} berhasil diperbarui sebagai preview UI.`
                );
            },

            openDetail(admin)
            {
                this.selectedAdmin = admin;

                openModal('adminDetailModal');
            },

            openPermissionModal(admin)
            {
                this.selectedAdmin = admin;

                openModal('adminPermissionModal');
            },

            toggleAccountStatus(admin)
            {
                if (admin.isPrimary)
                {
                    showToast(
                        'warning',
                        'Akun Super Admin utama tidak dapat ditangguhkan.'
                    );

                    return;
                }

                admin.status =
                    admin.status === 'active'
                        ? 'suspended'
                        : 'active';

                admin.statusLabel =
                    this.statusLabel(admin.status);

                admin.updatedAt =
                    'Baru saja';

                showToast(
                    'success',
                    `Status ${admin.name} berhasil diubah menjadi ${admin.statusLabel}.`
                );
            },

            resetPassword(admin)
            {
                if (!admin)
                {
                    return;
                }

                showToast(
                    'success',
                    `Link reset password untuk ${admin.email} akan dikirim setelah backend email terhubung.`
                );
            },

            openDeleteModal(admin)
            {
                if (admin.isPrimary)
                {
                    showToast(
                        'warning',
                        'Akun Super Admin utama tidak dapat dihapus.'
                    );

                    return;
                }

                this.selectedAdmin = admin;

                openModal('deleteAdminModal');
            },

            deleteAdmin()
            {
                if (!this.selectedAdmin)
                {
                    return;
                }

                if (this.selectedAdmin.isPrimary)
                {
                    showToast(
                        'warning',
                        'Akun Super Admin utama tidak dapat dihapus.'
                    );

                    return;
                }

                const name =
                    this.selectedAdmin.name;

                this.admins =
                    this.admins.filter((admin) => {
                        return (
                            admin.id !==
                            this.selectedAdmin.id
                        );
                    });

                closeModal('deleteAdminModal');

                this.selectedAdmin = null;

                showToast(
                    'success',
                    `Akun ${name} berhasil dihapus sebagai preview UI.`
                );
            },

            exportAdmins()
            {
                showToast(
                    'success',
                    'Export admin accounts akan menghasilkan file setelah backend report terhubung.'
                );
            },

            copyText(value, label)
            {
                if (!navigator.clipboard)
                {
                    showToast(
                        'warning',
                        `Salin ${label} secara manual: ${value}`
                    );

                    return;
                }

                navigator.clipboard
                    .writeText(value)
                    .then(() => {
                        showToast(
                            'success',
                            `${label} berhasil disalin.`
                        );
                    })
                    .catch(() => {
                        showToast(
                            'warning',
                            `Salin ${label} secara manual: ${value}`
                        );
                    });
            },
        };
    }
</script>

@endsection