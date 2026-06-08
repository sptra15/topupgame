@extends('layouts.admin')

@section('content')

<section
    x-data="{
        addOpen: false,
        editOpen: false,

        editAction: '',

        editCategory: {
            name: '',
            slug: '',
            icon: '',
            description: '',
            sort_order: 0,
            is_active: '1'
        },

        slugify(value) {
            return String(value)
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        openEdit(category, action) {
            this.editAction = action;

            this.editCategory = {
                name: category.name,
                slug: category.slug,
                icon: category.icon ?? '',
                description: category.description ?? '',
                sort_order: category.sort_order,
                is_active: category.is_active ? '1' : '0'
            };

            this.editOpen = true;
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Catalog Management
            </p>

            <h1 class="mt-2 text-3xl font-black sm:text-4xl">
                Categories
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola kategori game yang digunakan pada katalog publik dan halaman admin.
            </p>

        </div>

        <div class="flex flex-wrap gap-3">

            <a
                href="{{ route('admin.games.index') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🎮 Manage Games

            </a>

            <button
                type="button"
                @click="addOpen = true"
                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Category

            </button>

        </div>

    </div>

    {{-- =========================================================
        FEEDBACK
    ========================================================== --}}
    @if (session('success'))

        <div class="rounded-2xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-200">
            ✅ {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-200">
            ⚠️ {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

            <p class="font-black text-red-200">
                ⚠️ Periksa kembali form:
            </p>

            <ul class="mt-2 space-y-1 text-sm text-red-100">

                @foreach ($errors->all() as $error)

                    <li>
                        • {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-3">

        @foreach([
            [
                'label' => 'Total Categories',
                'value' => $stats['total'],
                'icon' => '🏷️',
                'class' => 'text-violet-400',
            ],
            [
                'label' => 'Active',
                'value' => $stats['active'],
                'icon' => '✅',
                'class' => 'text-green-400',
            ],
            [
                'label' => 'Inactive',
                'value' => $stats['inactive'],
                'icon' => '⏸️',
                'class' => 'text-gray-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="text-2xl">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-sm text-gray-400">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 text-3xl font-black {{ $stat['class'] }}">
                    {{ number_format($stat['value']) }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('admin.categories.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 md:grid-cols-[minmax(0,1fr)_180px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau slug kategori..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="status"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Status
            </option>

            <option
                value="active"
                @selected(request('status') === 'active')>

                Active

            </option>

            <option
                value="inactive"
                @selected(request('status') === 'inactive')>

                Inactive

            </option>

        </select>

        <button
            type="submit"
            class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold transition hover:bg-violet-700">

            🔍 Filter

        </button>

        <a
            href="{{ route('admin.categories.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        CATEGORY GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

        @forelse ($categories as $category)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 transition hover:border-violet-500/40">

                <div class="flex items-start justify-between gap-3">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                        {{ $category->icon ?: '🎮' }}
                    </div>

                    <span class="rounded-full border px-3 py-1 text-[11px] font-bold
                        {{ $category->is_active
                            ? 'border-green-500/20 bg-green-500/10 text-green-400'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                        {{ $category->is_active ? 'Active' : 'Inactive' }}

                    </span>

                </div>

                <h2 class="mt-5 text-lg font-black">
                    {{ $category->name }}
                </h2>

                <p class="mt-2 min-h-12 text-sm leading-relaxed text-gray-400">
                    {{ $category->description ?: 'Belum memiliki deskripsi.' }}
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Slug
                        </p>

                        <p class="mt-1 truncate text-xs font-black text-violet-400">
                            {{ $category->slug }}
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Total Games
                        </p>

                        <p class="mt-1 text-xs font-black text-cyan-400">
                            {{ $category->games_count }}
                        </p>

                    </article>

                </div>

                <div class="mt-5 grid grid-cols-2 gap-2">

                    <button
                        type="button"
                        @click="openEdit(
                            {{ Illuminate\Support\Js::from([
                                'name' => $category->name,
                                'slug' => $category->slug,
                                'icon' => $category->icon,
                                'description' => $category->description,
                                'sort_order' => $category->sort_order,
                                'is_active' => $category->is_active,
                            ]) }},
                            {{ Illuminate\Support\Js::from(
                                route('admin.categories.update', $category)
                            ) }}
                        )"
                        class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                        Edit

                    </button>

                    <form
                        action="{{ route('admin.categories.toggle', $category) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="w-full rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                            Toggle Status

                        </button>

                    </form>

                </div>

                <form
                    action="{{ route('admin.categories.destroy', $category) }}"
                    method="POST"
                    class="js-confirm-form"
                    data-confirm-title="Hapus Kategori?"
                    data-confirm-text="Kategori {{ $category->name }} akan dihapus."
                    data-confirm-button="Ya, Hapus"
                    data-cancel-button="Batal"
                    data-confirm-icon="warning">

                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Hapus
                    </button>

                </form>

            </article>

        @empty

            <article class="col-span-full rounded-3xl border border-white/10 bg-slate-900 p-10 text-center">

                <div class="text-4xl">
                    🔍
                </div>

                <h2 class="mt-4 text-xl font-black">
                    Kategori Tidak Ditemukan
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Ubah pencarian atau tambahkan kategori baru.
                </p>

            </article>

        @endforelse

    </div>

    <div>
        {{ $categories->links() }}
    </div>

    {{-- =========================================================
        ADD MODAL
    ========================================================== --}}
    <div
        x-show="addOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="addOpen = false"
            class="my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black sm:text-2xl">
                    Tambah Category
                </h2>

                <button
                    type="button"
                    @click="addOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                action="{{ route('admin.categories.store') }}"
                method="POST">

                @csrf

                <div
                    x-data="{
                        name: '{{ old('name') }}',
                        slug: '{{ old('slug') }}'
                    }"
                    class="space-y-5 p-5 sm:p-7">

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Nama Category *
                        </label>

                        <input
                            name="name"
                            x-model="name"
                            @input="slug = slugify(name)"
                            type="text"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Slug *
                        </label>

                        <input
                            name="slug"
                            x-model="slug"
                            type="text"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            name="icon"
                            type="text"
                            value="{{ old('icon', '🎮') }}"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">{{ old('description') }}</textarea>

                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Urutan Tampil
                            </label>

                            <input
                                name="sort_order"
                                type="number"
                                min="0"
                                value="{{ old('sort_order', 0) }}"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Status
                            </label>

                            <select
                                name="is_active"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                <option value="1">
                                    Active
                                </option>

                                <option value="0">
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="addOpen = false"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold hover:bg-violet-700">

                        Simpan Category

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- =========================================================
        EDIT MODAL
    ========================================================== --}}
    <div
        x-show="editOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="editOpen = false"
            class="my-auto w-full max-w-xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black sm:text-2xl">
                    Edit Category
                </h2>

                <button
                    type="button"
                    @click="editOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                :action="editAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-5 p-5 sm:p-7">

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Nama Category *
                        </label>

                        <input
                            name="name"
                            x-model="editCategory.name"
                            @input="editCategory.slug = slugify(editCategory.name)"
                            type="text"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Slug *
                        </label>

                        <input
                            name="slug"
                            x-model="editCategory.slug"
                            type="text"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            name="icon"
                            x-model="editCategory.icon"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Description
                        </label>

                        <textarea
                            name="description"
                            x-model="editCategory.description"
                            rows="4"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">
                        </textarea>

                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Urutan Tampil
                            </label>

                            <input
                                name="sort_order"
                                x-model="editCategory.sort_order"
                                type="number"
                                min="0"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Status
                            </label>

                            <select
                                name="is_active"
                                x-model="editCategory.is_active"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                <option value="1">
                                    Active
                                </option>

                                <option value="0">
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="editOpen = false"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold hover:bg-violet-700">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection
