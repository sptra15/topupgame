@extends('layouts.superadmin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE ROLE & PERMISSION DATA — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Seluruh data masih berupa dummy untuk tahap UI/UX.
    | Pada tahap backend, data akan berasal dari tabel roles, permissions,
    | role_has_permissions, dan model_has_roles.
    |
    */

    $permissionGroups = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'icon' => '🏠',
            'description' => 'Akses ringkasan utama dan statistik sistem.',
            'permissions' => [
                [
                    'key' => 'dashboard.view',
                    'label' => 'View Dashboard',
                    'description' => 'Melihat halaman dashboard.',
                ],
            ],
        ],
        [
            'key' => 'catalog',
            'label' => 'Catalog Management',
            'icon' => '🎮',
            'description' => 'Kelola game, produk, sinkronisasi katalog, dan promo.',
            'permissions' => [
                [
                    'key' => 'games.view',
                    'label' => 'View Games',
                    'description' => 'Melihat daftar game.',
                ],
                [
                    'key' => 'games.manage',
                    'label' => 'Manage Games',
                    'description' => 'Tambah, ubah, dan nonaktifkan game.',
                ],
                [
                    'key' => 'products.view',
                    'label' => 'View Products',
                    'description' => 'Melihat daftar produk top up.',
                ],
                [
                    'key' => 'products.manage',
                    'label' => 'Manage Products',
                    'description' => 'Tambah, ubah, dan sinkronisasi produk.',
                ],
                [
                    'key' => 'promos.view',
                    'label' => 'View Promos',
                    'description' => 'Melihat daftar promo.',
                ],
                [
                    'key' => 'promos.manage',
                    'label' => 'Manage Promos',
                    'description' => 'Tambah, ubah, dan arsipkan promo.',
                ],
            ],
        ],
        [
            'key' => 'transactions',
            'label' => 'Transactions & Payments',
            'icon' => '🧾',
            'description' => 'Kelola transaksi, pembayaran, refund, dan pengecekan pesanan.',
            'permissions' => [
                [
                    'key' => 'transactions.view',
                    'label' => 'View Transactions',
                    'description' => 'Melihat daftar transaksi.',
                ],
                [
                    'key' => 'transactions.manage',
                    'label' => 'Manage Transactions',
                    'description' => 'Memproses dan memperbarui transaksi.',
                ],
                [
                    'key' => 'payments.view',
                    'label' => 'View Payments',
                    'description' => 'Melihat pembayaran pelanggan.',
                ],
                [
                    'key' => 'payments.manage',
                    'label' => 'Manage Payments',
                    'description' => 'Mengatur metode dan status pembayaran.',
                ],
                [
                    'key' => 'refunds.manage',
                    'label' => 'Manage Refunds',
                    'description' => 'Mengatur refund transaksi.',
                ],
            ],
        ],
        [
            'key' => 'customers',
            'label' => 'Customer Management',
            'icon' => '👥',
            'description' => 'Kelola pengguna, member, dan customer support.',
            'permissions' => [
                [
                    'key' => 'customers.view',
                    'label' => 'View Customers',
                    'description' => 'Melihat data pelanggan.',
                ],
                [
                    'key' => 'customers.manage',
                    'label' => 'Manage Customers',
                    'description' => 'Mengubah data dan status pelanggan.',
                ],
                [
                    'key' => 'members.manage',
                    'label' => 'Manage Members',
                    'description' => 'Mengatur membership pelanggan.',
                ],
            ],
        ],
        [
            'key' => 'content',
            'label' => 'Content Management',
            'icon' => '📰',
            'description' => 'Kelola CMS Builder, media, artikel, dan berita.',
            'permissions' => [
                [
                    'key' => 'cms.view',
                    'label' => 'View CMS Builder',
                    'description' => 'Melihat konfigurasi halaman publik.',
                ],
                [
                    'key' => 'cms.manage',
                    'label' => 'Manage CMS Builder',
                    'description' => 'Mengubah tampilan dan konten frontend.',
                ],
                [
                    'key' => 'media.view',
                    'label' => 'View Media',
                    'description' => 'Melihat file pada media manager.',
                ],
                [
                    'key' => 'media.manage',
                    'label' => 'Manage Media',
                    'description' => 'Upload, rename, dan hapus media.',
                ],
                [
                    'key' => 'blogs.view',
                    'label' => 'View Blog & News',
                    'description' => 'Melihat artikel dan berita.',
                ],
                [
                    'key' => 'blogs.manage',
                    'label' => 'Manage Blog & News',
                    'description' => 'Tambah, ubah, dan publish artikel.',
                ],
            ],
        ],
        [
            'key' => 'reports',
            'label' => 'Reports & Analytics',
            'icon' => '📊',
            'description' => 'Akses laporan pendapatan dan analitik bisnis.',
            'permissions' => [
                [
                    'key' => 'reports.view',
                    'label' => 'View Reports',
                    'description' => 'Melihat laporan dan analitik.',
                ],
                [
                    'key' => 'reports.export',
                    'label' => 'Export Reports',
                    'description' => 'Export laporan CSV, Excel, dan PDF.',
                ],
            ],
        ],
        [
            'key' => 'system',
            'label' => 'System Management',
            'icon' => '⚙️',
            'description' => 'Akses pengaturan inti, API, queue, backup, dan keamanan.',
            'permissions' => [
                [
                    'key' => 'admins.manage',
                    'label' => 'Manage Admin Accounts',
                    'description' => 'Tambah, ubah, dan nonaktifkan akun admin.',
                ],
                [
                    'key' => 'roles.manage',
                    'label' => 'Manage Roles & Permissions',
                    'description' => 'Mengatur role dan hak akses.',
                ],
                [
                    'key' => 'api-settings.manage',
                    'label' => 'Manage API Settings',
                    'description' => 'Mengatur API Digiflazz dan payment gateway.',
                ],
                [
                    'key' => 'system-settings.manage',
                    'label' => 'Manage System Settings',
                    'description' => 'Mengatur konfigurasi utama website.',
                ],
                [
                    'key' => 'activity-logs.view',
                    'label' => 'View Activity Logs',
                    'description' => 'Melihat audit trail sistem.',
                ],
                [
                    'key' => 'security-logs.view',
                    'label' => 'View Security Logs',
                    'description' => 'Melihat log keamanan.',
                ],
                [
                    'key' => 'backups.manage',
                    'label' => 'Manage Backups',
                    'description' => 'Mengatur backup dan restore.',
                ],
            ],
        ],
    ];

    $roles = [
        [
            'id' => 1,
            'name' => 'Super Admin',
            'slug' => 'super_admin',
            'type' => 'system',
            'typeLabel' => 'System Role',
            'description' => 'Role utama dengan akses penuh terhadap seluruh fitur sistem.',
            'memberCount' => 1,
            'protected' => true,
            'createdAt' => '20 Mei 2026, 09:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:42 WIB',
            'permissions' => [
                'dashboard.view',
                'games.view',
                'games.manage',
                'products.view',
                'products.manage',
                'promos.view',
                'promos.manage',
                'transactions.view',
                'transactions.manage',
                'payments.view',
                'payments.manage',
                'refunds.manage',
                'customers.view',
                'customers.manage',
                'members.manage',
                'cms.view',
                'cms.manage',
                'media.view',
                'media.manage',
                'blogs.view',
                'blogs.manage',
                'reports.view',
                'reports.export',
                'admins.manage',
                'roles.manage',
                'api-settings.manage',
                'system-settings.manage',
                'activity-logs.view',
                'security-logs.view',
                'backups.manage',
            ],
        ],
        [
            'id' => 2,
            'name' => 'Admin',
            'slug' => 'admin',
            'type' => 'system',
            'typeLabel' => 'System Role',
            'description' => 'Role operasional umum untuk pengelolaan layanan top up.',
            'memberCount' => 6,
            'protected' => true,
            'createdAt' => '20 Mei 2026, 09:10 WIB',
            'updatedAt' => '28 Mei 2026, 14:20 WIB',
            'permissions' => [
                'dashboard.view',
                'games.view',
                'products.view',
                'transactions.view',
                'payments.view',
                'customers.view',
                'promos.view',
                'cms.view',
                'media.view',
                'blogs.view',
                'reports.view',
            ],
        ],
        [
            'id' => 3,
            'name' => 'Catalog Manager',
            'slug' => 'catalog_manager',
            'type' => 'custom',
            'typeLabel' => 'Custom Role',
            'description' => 'Mengelola game, produk, promo, dan sinkronisasi katalog.',
            'memberCount' => 3,
            'protected' => false,
            'createdAt' => '21 Mei 2026, 10:00 WIB',
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
            'permissions' => [
                'dashboard.view',
                'games.view',
                'games.manage',
                'products.view',
                'products.manage',
                'promos.view',
                'promos.manage',
                'media.view',
                'reports.view',
            ],
        ],
        [
            'id' => 4,
            'name' => 'Finance Manager',
            'slug' => 'finance_manager',
            'type' => 'custom',
            'typeLabel' => 'Custom Role',
            'description' => 'Mengelola pembayaran, transaksi, refund, dan laporan pendapatan.',
            'memberCount' => 2,
            'protected' => false,
            'createdAt' => '21 Mei 2026, 11:00 WIB',
            'updatedAt' => '28 Mei 2026, 14:56 WIB',
            'permissions' => [
                'dashboard.view',
                'transactions.view',
                'transactions.manage',
                'payments.view',
                'payments.manage',
                'refunds.manage',
                'reports.view',
                'reports.export',
            ],
        ],
        [
            'id' => 5,
            'name' => 'Content Editor',
            'slug' => 'content_editor',
            'type' => 'custom',
            'typeLabel' => 'Custom Role',
            'description' => 'Mengelola CMS Builder, Media Manager, blog, dan berita.',
            'memberCount' => 2,
            'protected' => false,
            'createdAt' => '22 Mei 2026, 08:00 WIB',
            'updatedAt' => '28 Mei 2026, 14:30 WIB',
            'permissions' => [
                'dashboard.view',
                'cms.view',
                'cms.manage',
                'media.view',
                'media.manage',
                'blogs.view',
                'blogs.manage',
                'promos.view',
            ],
        ],
        [
            'id' => 6,
            'name' => 'Customer Support',
            'slug' => 'customer_support',
            'type' => 'custom',
            'typeLabel' => 'Custom Role',
            'description' => 'Membantu pelanggan dan memantau status transaksi.',
            'memberCount' => 4,
            'protected' => false,
            'createdAt' => '22 Mei 2026, 09:00 WIB',
            'updatedAt' => '27 Mei 2026, 18:12 WIB',
            'permissions' => [
                'dashboard.view',
                'transactions.view',
                'customers.view',
                'customers.manage',
                'members.manage',
            ],
        ],
        [
            'id' => 7,
            'name' => 'Security Auditor',
            'slug' => 'security_auditor',
            'type' => 'custom',
            'typeLabel' => 'Custom Role',
            'description' => 'Memantau audit trail dan security logs tanpa mengubah konfigurasi sistem.',
            'memberCount' => 0,
            'protected' => false,
            'createdAt' => '24 Mei 2026, 13:00 WIB',
            'updatedAt' => '24 Mei 2026, 13:00 WIB',
            'permissions' => [
                'dashboard.view',
                'activity-logs.view',
                'security-logs.view',
            ],
        ],
    ];
@endphp

<section
    x-data="rolePermissionManager(
        @js($roles),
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
                Roles & Permissions
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola role administrator dan tentukan hak akses setiap modul secara terstruktur.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="openPermissionLibrary()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🧩 Permission Library

            </button>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Role

            </button>

        </div>

    </div>

    {{-- =========================================================
        OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl"></div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div class="min-w-0">

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Permission Matrix Ready
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Atur Akses Berdasarkan

                    <span class="gradient-text block">
                        Tanggung Jawab Admin
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Role membantu membatasi akses admin agar setiap staf hanya dapat membuka modul yang diperlukan.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-[410px]">

                @foreach([
                    [
                        'title' => 'Total Roles',
                        'value' => '7',
                        'icon' => '🛡️',
                        'class' => 'text-violet-300',
                    ],
                    [
                        'title' => 'Permissions',
                        'value' => '30',
                        'icon' => '🧩',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'System Roles',
                        'value' => '2',
                        'icon' => '⚙️',
                        'class' => 'text-yellow-400',
                    ],
                    [
                        'title' => 'Custom Roles',
                        'value' => '5',
                        'icon' => '✨',
                        'class' => 'text-green-400',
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
                'title' => 'Assigned Admins',
                'value' => '18',
                'icon' => '👤',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Catalog Access',
                'value' => '9',
                'icon' => '🎮',
                'iconClass' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
            [
                'title' => 'Finance Access',
                'value' => '4',
                'icon' => '💳',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Content Access',
                'value' => '5',
                'icon' => '📰',
                'iconClass' => 'bg-yellow-500/20',
                'valueClass' => 'text-yellow-400',
            ],
            [
                'title' => 'Security Access',
                'value' => '2',
                'icon' => '🔐',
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
                    Filter Roles
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari role berdasarkan nama, slug, tipe, atau deskripsi.
                </p>

            </div>

            <p class="text-sm text-gray-400">

                Menampilkan

                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>

                role preview.

            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_200px_auto]">

            <div>

                <label
                    for="role_search"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Cari Role

                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        id="role_search"
                        name="role_search"
                        x-model="search"
                        type="text"
                        placeholder="Nama role, slug, atau deskripsi..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label
                    for="role_type"
                    class="block text-xs font-semibold text-gray-300 sm:text-sm">

                    Role Type

                </label>

                <div class="relative mt-2">

                    <select
                        id="role_type"
                        name="role_type"
                        x-model="type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">
                            Semua Type
                        </option>

                        <option value="system">
                            System Role
                        </option>

                        <option value="custom">
                            Custom Role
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
        ROLE CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="role in roles"
            :key="role.id">

            <article
                x-show="matches(role)"
                x-transition.opacity.duration.200ms
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex flex-col gap-5">

                    {{-- Header --}}
                    <div class="flex flex-col gap-4 min-[500px]:flex-row min-[500px]:items-start min-[500px]:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div
                                :class="role.type === 'system'
                                    ? 'bg-violet-500/20 text-violet-300'
                                    : 'bg-cyan-500/20 text-cyan-300'"
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-xl">

                                <span x-text="role.type === 'system' ? '🛡️' : '✨'"></span>

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2
                                        x-text="role.name"
                                        class="wrap-break-word text-base font-black sm:text-lg">
                                    </h2>

                                    <span
                                        x-text="role.typeLabel"
                                        :class="roleTypeClass(role.type)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-show="role.protected"
                                        class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-bold text-yellow-300">

                                        🔒 Protected

                                    </span>

                                </div>

                                <p
                                    x-text="role.slug"
                                    class="mt-2 wrap-break-word text-xs font-black text-violet-400">
                                </p>

                            </div>

                        </div>

                        <div class="grid grid-cols-2 gap-2 min-[420px]:grid-cols-3">

                            <button
                                type="button"
                                @click="openDetail(role)"
                                class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-xs font-bold transition hover:bg-white/10">

                                Detail

                            </button>

                            <button
                                type="button"
                                @click="openEdit(role)"
                                class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                Edit

                            </button>

                            <button
                                type="button"
                                @click="openDeleteModal(role)"
                                :disabled="role.protected"
                                :class="role.protected
                                    ? 'cursor-not-allowed border-gray-500/20 bg-gray-500/10 text-gray-500'
                                    : 'border-red-500/20 bg-red-500/10 text-red-300 hover:bg-red-500/20'"
                                class="rounded-xl border px-4 py-3 text-xs font-bold transition">

                                Delete

                            </button>

                        </div>

                    </div>

                    {{-- Description --}}
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p
                            x-text="role.description"
                            class="text-sm leading-relaxed text-gray-400">
                        </p>

                    </article>

                    {{-- Metrics --}}
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Assigned Admins
                            </p>

                            <p
                                x-text="formatNumber(role.memberCount)"
                                class="mt-1 text-xs font-black text-cyan-400">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Permissions
                            </p>

                            <p
                                x-text="formatNumber(role.permissions.length)"
                                class="mt-1 text-xs font-black text-violet-400">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Created At
                            </p>

                            <p
                                x-text="role.createdAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[10px] text-gray-500">
                                Updated At
                            </p>

                            <p
                                x-text="role.updatedAt"
                                class="mt-1 wrap-break-word text-xs font-black leading-relaxed">
                            </p>

                        </article>

                    </div>

                    {{-- Progress --}}
                    <div>

                        <div class="mb-2 flex items-center justify-between gap-3">

                            <p class="text-xs text-gray-500">
                                Permission Coverage
                            </p>

                            <p
                                x-text="`${permissionPercentage(role)}%`"
                                class="text-xs font-black text-green-400">
                            </p>

                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-white/10">

                            <div
                                :style="`width: ${permissionPercentage(role)}%`"
                                class="h-full rounded-full bg-violet-500">
                            </div>

                        </div>

                    </div>

                    {{-- Quick Actions --}}
                    <div class="grid grid-cols-1 gap-2 min-[420px]:grid-cols-2">

                        <button
                            type="button"
                            @click="openPermissionModal(role)"
                            class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            View Permissions

                        </button>

                        <button
                            type="button"
                            @click="duplicateRole(role)"
                            class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-4 py-3 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                            Duplicate Role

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
            Role Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh role.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        ADD ROLE MODAL
    ========================================================== --}}
    <div
        id="addRoleModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Access Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Role Baru
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addRoleModal')"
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
                                Role Name *
                            </label>

                            <input
                                x-model="newRole.name"
                                @input="autoGenerateSlug()"
                                type="text"
                                placeholder="Contoh: Catalog Manager"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Role Slug *
                            </label>

                            <input
                                x-model="newRole.slug"
                                type="text"
                                placeholder="catalog_manager"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Description *
                            </label>

                            <textarea
                                x-model="newRole.description"
                                rows="3"
                                placeholder="Jelaskan tanggung jawab dan akses role..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

                @include('pages.superadmin.roles.partials.permission-matrix', [
                    'model' => 'newRole.permissions',
                    'disabledCondition' => 'false',
                ])

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addRoleModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createRole()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Role

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT ROLE MODAL
    ========================================================== --}}
    <div
        id="editRoleModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Access Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Role
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editRoleModal')"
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
                                Role Name *
                            </label>

                            <input
                                x-model="editRole.name"
                                :disabled="editRole.protected"
                                type="text"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold text-gray-300">
                                Role Slug *
                            </label>

                            <input
                                x-model="editRole.slug"
                                :disabled="editRole.protected"
                                type="text"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        </div>

                        <div class="sm:col-span-2">

                            <label class="block text-sm font-semibold text-gray-300">
                                Description *
                            </label>

                            <textarea
                                x-model="editRole.description"
                                :disabled="editRole.protected"
                                rows="3"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white transition disabled:cursor-not-allowed disabled:opacity-50 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                            </textarea>

                        </div>

                    </div>

                </article>

                @include('pages.superadmin.roles.partials.permission-matrix', [
                    'model' => 'editRole.permissions',
                    'disabledCondition' => 'editRole.protected',
                ])

                <article
                    x-show="editRole.protected"
                    class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                    <p class="text-sm leading-relaxed text-gray-300">
                        Role system dilindungi. Untuk menjaga keamanan, role ini hanya dapat dilihat tanpa mengurangi permission.
                    </p>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editRoleModal')"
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
        ROLE DETAIL MODAL
    ========================================================== --}}
    <div
        id="roleDetailModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Role Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Role
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('roleDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedRole">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5">

                        <div class="flex flex-col gap-4 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between">

                            <div class="min-w-0">

                                <div class="flex flex-wrap gap-2">

                                    <span
                                        x-text="selectedRole.typeLabel"
                                        :class="roleTypeClass(selectedRole.type)"
                                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                                    </span>

                                    <span
                                        x-show="selectedRole.protected"
                                        class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[10px] font-bold text-yellow-300">

                                        🔒 Protected

                                    </span>

                                </div>

                                <h3
                                    x-text="selectedRole.name"
                                    class="mt-4 wrap-break-word text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedRole.slug"
                                    class="mt-2 text-xs font-black text-violet-300">
                                </p>

                                <p
                                    x-text="selectedRole.description"
                                    class="mt-4 text-sm leading-7 text-gray-300">
                                </p>

                            </div>

                            <button
                                type="button"
                                @click="duplicateRole(selectedRole)"
                                class="rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-4 py-3 text-sm font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                Duplicate Role

                            </button>

                        </div>

                    </article>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                        <template
                            x-for="item in [
                                ['Assigned Admins', formatNumber(selectedRole.memberCount)],
                                ['Permissions', formatNumber(selectedRole.permissions.length)],
                                ['Created At', selectedRole.createdAt],
                                ['Updated At', selectedRole.updatedAt]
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

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3 class="font-black text-cyan-300">
                            Assigned Permissions
                        </h3>

                        <div class="mt-4 flex flex-wrap gap-2">

                            <template
                                x-for="permission in selectedRole.permissions"
                                :key="permission">

                                <span
                                    x-text="permission"
                                    class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-bold text-cyan-300">
                                </span>

                            </template>

                        </div>

                    </article>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('roleDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('roleDetailModal');
                        openEdit(selectedRole);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Role

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        PERMISSION LIBRARY MODAL
    ========================================================== --}}
    <div
        id="permissionLibraryModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-cyan-400">
                        Permission Reference
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Permission Library
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('permissionLibraryModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-4 overflow-y-auto p-5 sm:p-7">

                <template
                    x-for="group in permissionGroups"
                    :key="group.key">

                    <article class="rounded-3xl border border-white/10 bg-white/5 p-4 sm:p-5">

                        <div class="flex items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl">

                                <span x-text="group.icon"></span>

                            </div>

                            <div class="min-w-0 flex-1">

                                <h3
                                    x-text="group.label"
                                    class="font-black">
                                </h3>

                                <p
                                    x-text="group.description"
                                    class="mt-2 text-sm leading-relaxed text-gray-400">
                                </p>

                                <div class="mt-4 grid grid-cols-1 gap-3 lg:grid-cols-2">

                                    <template
                                        x-for="permission in group.permissions"
                                        :key="permission.key">

                                        <article class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">

                                            <p
                                                x-text="permission.label"
                                                class="text-sm font-black">
                                            </p>

                                            <p
                                                x-text="permission.key"
                                                class="mt-2 wrap-break-word text-xs font-black text-cyan-400">
                                            </p>

                                            <p
                                                x-text="permission.description"
                                                class="mt-2 text-xs leading-relaxed text-gray-500">
                                            </p>

                                        </article>

                                    </template>

                                </div>

                            </div>

                        </div>

                    </article>

                </template>

            </div>

            <div class="border-t border-white/10 px-5 py-5 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('permissionLibraryModal')"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        ROLE PERMISSION PREVIEW MODAL
    ========================================================== --}}
    <div
        id="rolePermissionModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-cyan-400">
                        Role Permission Matrix
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Assigned Permissions
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('rolePermissionModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedRole">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                        <h3
                            x-text="selectedRole.name"
                            class="text-lg font-black">
                        </h3>

                        <p
                            x-text="selectedRole.description"
                            class="mt-2 text-sm leading-relaxed text-gray-300">
                        </p>

                        <p class="mt-3 text-sm text-gray-400">

                            Total permission:

                            <span
                                x-text="selectedRole.permissions.length"
                                class="font-black text-cyan-300">
                            </span>

                        </p>

                    </article>

                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                        <template
                            x-for="group in permissionGroups"
                            :key="group.key">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-4">

                                <h3 class="font-black">

                                    <span x-text="group.icon"></span>

                                    <span
                                        x-text="group.label"
                                        class="ml-1">
                                    </span>

                                </h3>

                                <div class="mt-4 space-y-3">

                                    <template
                                        x-for="permission in group.permissions"
                                        :key="permission.key">

                                        <article
                                            :class="selectedRole.permissions.includes(permission.key)
                                                ? 'border-green-500/20 bg-green-500/10'
                                                : 'border-white/10 bg-white/5 opacity-60'"
                                            class="rounded-2xl border p-3">

                                            <div class="flex items-center justify-between gap-3">

                                                <div class="min-w-0">

                                                    <p
                                                        x-text="permission.label"
                                                        class="text-sm font-semibold text-gray-300">
                                                    </p>

                                                    <p
                                                        x-text="permission.key"
                                                        class="mt-1 wrap-break-word text-[10px] font-bold text-gray-500">
                                                    </p>

                                                </div>

                                                <span
                                                    x-text="selectedRole.permissions.includes(permission.key)
                                                        ? 'ACTIVE'
                                                        : 'OFF'"
                                                    :class="selectedRole.permissions.includes(permission.key)
                                                        ? 'text-green-300'
                                                        : 'text-gray-500'"
                                                    class="shrink-0 text-[10px] font-black">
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
                    onclick="closeModal('rolePermissionModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('rolePermissionModal');
                        openEdit(selectedRole);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Permissions

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DELETE ROLE MODAL
    ========================================================== --}}
    <div
        id="deleteRoleModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-red-500/20 bg-slate-900 shadow-2xl">

            <div class="p-5 sm:p-7">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-500/10 text-2xl">
                    🗑️
                </div>

                <h2 class="mt-5 text-xl font-black sm:text-2xl">
                    Hapus Role?
                </h2>

                <template x-if="selectedRole">

                    <div>

                        <p class="mt-3 text-sm leading-relaxed text-gray-400">
                            Role berikut akan dihapus:
                        </p>

                        <article class="mt-4 rounded-3xl border border-red-500/20 bg-red-500/10 p-4">

                            <h3
                                x-text="selectedRole.name"
                                class="font-black">
                            </h3>

                            <p
                                x-text="selectedRole.slug"
                                class="mt-2 text-xs font-black text-red-300">
                            </p>

                            <p class="mt-3 text-sm text-gray-300">

                                Assigned admins:

                                <span
                                    x-text="selectedRole.memberCount"
                                    class="font-black text-yellow-300">
                                </span>

                            </p>

                        </article>

                        <p class="mt-4 text-sm font-bold leading-relaxed text-yellow-400">
                            ⚠ Role yang masih memiliki admin tidak dapat dihapus.
                        </p>

                    </div>

                </template>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('deleteRoleModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="deleteRole()"
                    class="rounded-2xl bg-red-600 px-5 py-3.5 text-sm font-bold transition hover:bg-red-700">

                    Delete Role

                </button>

            </div>

        </div>

    </div>

</section>

<script>
    function rolePermissionManager(initialRoles, initialPermissionGroups)
    {
        return {
            roles: structuredClone(initialRoles),
            permissionGroups:
                structuredClone(initialPermissionGroups),

            search: '',
            type: 'all',

            selectedRole: null,

            newRole: {
                name: '',
                slug: '',
                description: '',
                permissions: [
                    'dashboard.view',
                ],
            },

            editRole: {
                id: null,
                name: '',
                slug: '',
                description: '',
                permissions: [],
                protected: false,
            },

            formatNumber(value)
            {
                return new Intl.NumberFormat('id-ID')
                    .format(Number(value) || 0);
            },

            allPermissions()
            {
                return this.permissionGroups
                    .flatMap((group) => {
                        return group.permissions;
                    })
                    .map((permission) => {
                        return permission.key;
                    });
            },

            matches(role)
            {
                const keyword =
                    this.search.trim().toLowerCase();

                const matchesSearch =
                    keyword === '' ||
                    role.name
                        .toLowerCase()
                        .includes(keyword) ||
                    role.slug
                        .toLowerCase()
                        .includes(keyword) ||
                    role.typeLabel
                        .toLowerCase()
                        .includes(keyword) ||
                    role.description
                        .toLowerCase()
                        .includes(keyword);

                const matchesType =
                    this.type === 'all' ||
                    role.type === this.type;

                return (
                    matchesSearch &&
                    matchesType
                );
            },

            visibleCount()
            {
                return this.roles.filter((role) => {
                    return this.matches(role);
                }).length;
            },

            resetFilter()
            {
                this.search = '';
                this.type = 'all';

                showToast(
                    'info',
                    'Filter role berhasil direset.'
                );
            },

            roleTypeClass(type)
            {
                const classes = {
                    system:
                        'border-violet-500/20 bg-violet-500/10 text-violet-300',
                    custom:
                        'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
                };

                return classes[type] ?? classes.custom;
            },

            permissionPercentage(role)
            {
                const total =
                    this.allPermissions().length;

                if (total === 0)
                {
                    return 0;
                }

                return Math.round(
                    (
                        role.permissions.length /
                        total
                    ) * 100
                );
            },

            slugify(value)
            {
                return String(value)
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '');
            },

            autoGenerateSlug()
            {
                this.newRole.slug =
                    this.slugify(this.newRole.name);
            },

            openAddModal()
            {
                this.newRole = {
                    name: '',
                    slug: '',
                    description: '',
                    permissions: [
                        'dashboard.view',
                    ],
                };

                openModal('addRoleModal');
            },

            validateRole(role, exceptId = null)
            {
                if (
                    role.name.trim() === '' ||
                    role.slug.trim() === '' ||
                    role.description.trim() === ''
                )
                {
                    showToast(
                        'warning',
                        'Nama role, slug, dan deskripsi wajib diisi.'
                    );

                    return false;
                }

                const normalizedSlug =
                    this.slugify(role.slug);

                const slugExists =
                    this.roles.some((item) => {
                        return (
                            item.slug === normalizedSlug &&
                            item.id !== exceptId
                        );
                    });

                if (slugExists)
                {
                    showToast(
                        'warning',
                        'Slug role sudah digunakan.'
                    );

                    return false;
                }

                if (role.permissions.length === 0)
                {
                    showToast(
                        'warning',
                        'Pilih minimal satu permission.'
                    );

                    return false;
                }

                return true;
            },

            createRole()
            {
                if (!this.validateRole(this.newRole))
                {
                    return;
                }

                const role = {
                    id: Date.now(),
                    name:
                        this.newRole.name.trim(),
                    slug:
                        this.slugify(
                            this.newRole.slug
                        ),
                    type:
                        'custom',
                    typeLabel:
                        'Custom Role',
                    description:
                        this.newRole.description.trim(),
                    memberCount:
                        0,
                    protected:
                        false,
                    createdAt:
                        'Baru saja',
                    updatedAt:
                        'Baru saja',
                    permissions:
                        structuredClone(
                            this.newRole.permissions
                        ),
                };

                this.roles.unshift(role);

                closeModal('addRoleModal');

                showToast(
                    'success',
                    `Role ${role.name} berhasil ditambahkan sebagai preview UI.`
                );
            },

            openEdit(role)
            {
                if (!role)
                {
                    return;
                }

                this.selectedRole = role;

                this.editRole = {
                    id: role.id,
                    name: role.name,
                    slug: role.slug,
                    description: role.description,
                    permissions:
                        structuredClone(
                            role.permissions
                        ),
                    protected: role.protected,
                };

                openModal('editRoleModal');
            },

            saveEdit()
            {
                const role =
                    this.roles.find((item) => {
                        return item.id ===
                            this.editRole.id;
                    });

                if (!role)
                {
                    return;
                }

                if (role.protected)
                {
                    closeModal('editRoleModal');

                    showToast(
                        'warning',
                        'System role dilindungi dan tidak dapat diubah.'
                    );

                    return;
                }

                if (
                    !this.validateRole(
                        this.editRole,
                        this.editRole.id
                    )
                )
                {
                    return;
                }

                Object.assign(role, {
                    name:
                        this.editRole.name.trim(),
                    slug:
                        this.slugify(
                            this.editRole.slug
                        ),
                    description:
                        this.editRole.description.trim(),
                    permissions:
                        structuredClone(
                            this.editRole.permissions
                        ),
                    updatedAt:
                        'Baru saja',
                });

                closeModal('editRoleModal');

                showToast(
                    'success',
                    `Role ${role.name} berhasil diperbarui sebagai preview UI.`
                );
            },

            openDetail(role)
            {
                this.selectedRole = role;

                openModal('roleDetailModal');
            },

            openPermissionModal(role)
            {
                this.selectedRole = role;

                openModal('rolePermissionModal');
            },

            openPermissionLibrary()
            {
                openModal('permissionLibraryModal');
            },

            duplicateRole(role)
            {
                if (!role)
                {
                    return;
                }

                const timestamp =
                    Date.now();

                const copiedRole = {
                    ...structuredClone(role),
                    id:
                        timestamp,
                    name:
                        `${role.name} Copy`,
                    slug:
                        `${role.slug}_copy_${timestamp}`,
                    type:
                        'custom',
                    typeLabel:
                        'Custom Role',
                    memberCount:
                        0,
                    protected:
                        false,
                    createdAt:
                        'Baru saja',
                    updatedAt:
                        'Baru saja',
                };

                this.roles.unshift(copiedRole);

                showToast(
                    'success',
                    `Role ${role.name} berhasil diduplikasi sebagai custom role.`
                );
            },

            openDeleteModal(role)
            {
                if (role.protected)
                {
                    showToast(
                        'warning',
                        'System role tidak dapat dihapus.'
                    );

                    return;
                }

                this.selectedRole = role;

                openModal('deleteRoleModal');
            },

            deleteRole()
            {
                if (!this.selectedRole)
                {
                    return;
                }

                if (this.selectedRole.protected)
                {
                    showToast(
                        'warning',
                        'System role tidak dapat dihapus.'
                    );

                    return;
                }

                if (
                    Number(
                        this.selectedRole.memberCount
                    ) > 0
                )
                {
                    showToast(
                        'warning',
                        `Role ${this.selectedRole.name} masih digunakan oleh ${this.selectedRole.memberCount} admin.`
                    );

                    return;
                }

                const name =
                    this.selectedRole.name;

                this.roles =
                    this.roles.filter((role) => {
                        return (
                            role.id !==
                            this.selectedRole.id
                        );
                    });

                closeModal('deleteRoleModal');

                this.selectedRole = null;

                showToast(
                    'success',
                    `Role ${name} berhasil dihapus sebagai preview UI.`
                );
            },

            groupPermissionKeys(group)
            {
                return group.permissions.map(
                    (permission) => {
                        return permission.key;
                    }
                );
            },

            isGroupSelected(group, model)
            {
                const keys =
                    this.groupPermissionKeys(group);

                return keys.every((key) => {
                    return model.includes(key);
                });
            },

            toggleGroupPermissions(group, modelName)
            {
                const keys =
                    this.groupPermissionKeys(group);

                const target =
                    modelName === 'new'
                        ? this.newRole
                        : this.editRole;

                const selected =
                    this.isGroupSelected(
                        group,
                        target.permissions
                    );

                if (selected)
                {
                    target.permissions =
                        target.permissions.filter(
                            (permission) => {
                                return !keys.includes(
                                    permission
                                );
                            }
                        );

                    return;
                }

                target.permissions = [
                    ...new Set([
                        ...target.permissions,
                        ...keys,
                    ]),
                ];
            },
        };
    }
</script>

@endsection
