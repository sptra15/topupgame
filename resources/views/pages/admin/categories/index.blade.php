@extends('layouts.admin')

@section('content')

@php
    $categories = [
        [
            'id' => 1,
            'name' => 'MOBA',
            'slug' => 'moba',
            'description' => 'Game multiplayer online battle arena.',
            'icon' => '⚔️',
            'status' => 'active',
            'totalGames' => 18,
            'updatedAt' => '28 Mei 2026, 15:20 WIB',
        ],
        [
            'id' => 2,
            'name' => 'Battle Royale',
            'slug' => 'battle-royale',
            'description' => 'Game survival dengan banyak pemain.',
            'icon' => '🔥',
            'status' => 'active',
            'totalGames' => 12,
            'updatedAt' => '28 Mei 2026, 15:18 WIB',
        ],
        [
            'id' => 3,
            'name' => 'FPS',
            'slug' => 'fps',
            'description' => 'First-person shooter dan tactical shooter.',
            'icon' => '🎯',
            'status' => 'active',
            'totalGames' => 24,
            'updatedAt' => '28 Mei 2026, 15:15 WIB',
        ],
        [
            'id' => 4,
            'name' => 'RPG',
            'slug' => 'rpg',
            'description' => 'Role-playing game dan action RPG.',
            'icon' => '✨',
            'status' => 'active',
            'totalGames' => 32,
            'updatedAt' => '28 Mei 2026, 15:12 WIB',
        ],
        [
            'id' => 5,
            'name' => 'Voucher',
            'slug' => 'voucher',
            'description' => 'Voucher game dan layanan digital.',
            'icon' => '🎫',
            'status' => 'active',
            'totalGames' => 16,
            'updatedAt' => '28 Mei 2026, 14:58 WIB',
        ],
        [
            'id' => 6,
            'name' => 'Sports',
            'slug' => 'sports',
            'description' => 'Game bertema olahraga.',
            'icon' => '⚽',
            'status' => 'inactive',
            'totalGames' => 8,
            'updatedAt' => '28 Mei 2026, 13:40 WIB',
        ],
    ];
@endphp

<section
    x-data="{
        categories: @js($categories),

        search: '',
        status: 'all',

        selectedCategory: null,

        newCategory: {
            name: '',
            slug: '',
            icon: '🎮',
            description: '',
            status: 'active'
        },

        editCategory: {
            id: null,
            name: '',
            slug: '',
            icon: '',
            description: '',
            status: 'active'
        },

        slugify(value) {
            return String(value)
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        matches(category) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                category.name.toLowerCase().includes(keyword) ||
                category.slug.toLowerCase().includes(keyword);

            const matchesStatus =
                this.status === 'all' ||
                category.status === this.status;

            return matchesSearch && matchesStatus;
        },

        visibleCount() {
            return this.categories.filter((category) => {
                return this.matches(category);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.status = 'all';

            showToast(
                'info',
                'Filter kategori berhasil direset.'
            );
        },

        statusLabel(status) {
            return status === 'active'
                ? 'Active'
                : 'Inactive';
        },

        statusClass(status) {
            return status === 'active'
                ? 'border-green-500/20 bg-green-500/10 text-green-400'
                : 'border-gray-500/20 bg-gray-500/10 text-gray-400';
        },

        openAddModal() {
            this.newCategory = {
                name: '',
                slug: '',
                icon: '🎮',
                description: '',
                status: 'active'
            };

            openModal('addCategoryModal');
        },

        autoFillSlug() {
            this.newCategory.slug =
                this.slugify(this.newCategory.name);
        },

        createCategory() {
            if (
                this.newCategory.name.trim() === '' ||
                this.newCategory.slug.trim() === ''
            ) {
                showToast(
                    'warning',
                    'Nama dan slug kategori wajib diisi.'
                );

                return;
            }

            const slugExists = this.categories.some((category) => {
                return category.slug === this.newCategory.slug.trim();
            });

            if (slugExists) {
                showToast(
                    'warning',
                    'Slug kategori sudah digunakan.'
                );

                return;
            }

            const createdCategory = {
                id: Date.now(),
                name: this.newCategory.name.trim(),
                slug: this.slugify(this.newCategory.slug),
                icon: this.newCategory.icon.trim() || '🎮',
                description:
                    this.newCategory.description.trim() ||
                    'Kategori baru belum memiliki deskripsi.',
                status: this.newCategory.status,
                totalGames: 0,
                updatedAt: 'Baru saja'
            };

            this.categories.unshift(createdCategory);

            closeModal('addCategoryModal');

            showToast(
                'success',
                `Kategori ${createdCategory.name} berhasil ditambahkan sebagai preview UI.`
            );
        },

        openEdit(category) {
            this.selectedCategory = category;

            this.editCategory = {
                id: category.id,
                name: category.name,
                slug: category.slug,
                icon: category.icon,
                description: category.description,
                status: category.status
            };

            openModal('editCategoryModal');
        },

        saveEdit() {
            const category = this.categories.find((item) => {
                return item.id === this.editCategory.id;
            });

            if (!category) {
                return;
            }

            if (
                this.editCategory.name.trim() === '' ||
                this.editCategory.slug.trim() === ''
            ) {
                showToast(
                    'warning',
                    'Nama dan slug kategori wajib diisi.'
                );

                return;
            }

            const normalizedSlug =
                this.slugify(this.editCategory.slug);

            const slugExists = this.categories.some((item) => {
                return (
                    item.slug === normalizedSlug &&
                    item.id !== this.editCategory.id
                );
            });

            if (slugExists) {
                showToast(
                    'warning',
                    'Slug kategori sudah digunakan oleh kategori lain.'
                );

                return;
            }

            Object.assign(category, {
                name: this.editCategory.name.trim(),
                slug: normalizedSlug,
                icon: this.editCategory.icon.trim() || '🎮',
                description: this.editCategory.description.trim(),
                status: this.editCategory.status,
                updatedAt: 'Baru saja'
            });

            closeModal('editCategoryModal');

            showToast(
                'success',
                `Kategori ${category.name} berhasil diperbarui sebagai preview UI.`
            );
        },

        toggleStatus(category) {
            category.status =
                category.status === 'active'
                    ? 'inactive'
                    : 'active';

            showToast(
                'success',
                `Status ${category.name} diubah menjadi ${this.statusLabel(category.status)}.`
            );
        }
    }"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- Header --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Catalog Management
            </p>

            <h1 class="mt-2 text-3xl font-black sm:text-4xl">
                Categories
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola kategori game agar katalog frontend lebih terstruktur.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2">

            <a
                href="{{ route('admin.games.index') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🎮 Kembali ke Games

            </a>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Category

            </button>

        </div>

    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'title' => 'Total Categories',
                'value' => '12',
                'icon' => '🏷️',
                'class' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active Categories',
                'value' => '10',
                'icon' => '✅',
                'class' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '2',
                'icon' => '⏸️',
                'class' => 'bg-gray-500/20',
                'valueClass' => 'text-gray-400',
            ],
            [
                'title' => 'Total Games',
                'value' => '128',
                'icon' => '🎮',
                'class' => 'bg-cyan-500/20',
                'valueClass' => 'text-cyan-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-5">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['class'] }}">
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

    {{-- Filter --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-[minmax(0,1fr)_190px_auto]">

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Cari Category
                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        x-model="search"
                        type="text"
                        placeholder="Cari nama atau slug kategori..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Status
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>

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
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 md:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- Category Cards --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

        <template
            x-for="category in categories"
            :key="category.id">

            <article
                x-show="matches(category)"
                x-transition.opacity.duration.200ms
                class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex items-start justify-between gap-4">

                    <div
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">

                        <span x-text="category.icon"></span>

                    </div>

                    <span
                        x-text="statusLabel(category.status)"
                        :class="statusClass(category.status)"
                        class="rounded-full border px-3 py-1 text-[10px] font-bold">
                    </span>

                </div>

                <h2
                    x-text="category.name"
                    class="mt-5 text-lg font-black">
                </h2>

                <p
                    x-text="category.description"
                    class="mt-2 text-sm leading-relaxed text-gray-400">
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Slug
                        </p>

                        <p
                            x-text="category.slug"
                            class="mt-1 truncate text-xs font-black text-violet-400">
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Total Games
                        </p>

                        <p
                            x-text="category.totalGames"
                            class="mt-1 text-xs font-black text-cyan-400">
                        </p>

                    </article>

                </div>

                <div class="mt-4 grid grid-cols-2 gap-2">

                    <button
                        type="button"
                        @click="openEdit(category)"
                        class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                        Edit

                    </button>

                    <button
                        type="button"
                        @click="toggleStatus(category)"
                        class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                        Toggle Status

                    </button>

                </div>

            </article>

        </template>

    </div>

    {{-- Empty --}}
    <div
        x-show="visibleCount() === 0"
        x-cloak
        class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Category Tidak Ditemukan
        </h2>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            Reset Filter

        </button>

    </div>

    {{-- Add Modal --}}
    <div
        id="addCategoryModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black sm:text-2xl">
                    Tambah Category
                </h2>

                <button
                    type="button"
                    onclick="closeModal('addCategoryModal')"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <div class="space-y-5 p-5 sm:p-7">

                <div>

                    <label class="text-sm font-semibold text-gray-300">
                        Nama Category *
                    </label>

                    <input
                        x-model="newCategory.name"
                        @input="autoFillSlug()"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label class="text-sm font-semibold text-gray-300">
                        Slug *
                    </label>

                    <input
                        x-model="newCategory.slug"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label class="text-sm font-semibold text-gray-300">
                        Icon Emoji
                    </label>

                    <input
                        x-model="newCategory.icon"
                        type="text"
                        class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

                <div>

                    <label class="text-sm font-semibold text-gray-300">
                        Description
                    </label>

                    <textarea
                        x-model="newCategory.description"
                        rows="4"
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addCategoryModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createCategory()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold hover:bg-violet-700">

                    Simpan Category

                </button>

            </div>

        </div>

    </div>

    {{-- Edit Modal --}}
    <div
        id="editCategoryModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black sm:text-2xl">
                    Edit Category
                </h2>

                <button
                    type="button"
                    onclick="closeModal('editCategoryModal')"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <div class="space-y-5 p-5 sm:p-7">

                <div>
                    <label class="text-sm font-semibold text-gray-300">Nama Category *</label>
                    <input x-model="editCategory.name" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-300">Slug *</label>
                    <input x-model="editCategory.slug" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-300">Icon Emoji</label>
                    <input x-model="editCategory.icon" type="text" class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-300">Description</label>
                    <textarea x-model="editCategory.description" rows="4" class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20"></textarea>
                </div>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editCategoryModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveEdit()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold hover:bg-violet-700">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</section>

@endsection
