@extends('layouts.admin')

@section('content')

<section
    x-data="{
        addOpen: false,
        editOpen: false,

        editAction: '',

        editGame: {
            category_id: '',
            name: '',
            slug: '',
            short_name: '',
            publisher: '',
            description: '',
            icon: '',
            gradient: '',
            accent: '',
            badge: '',
            badge_class: '',
            requires_server: false,
            id_label: 'User ID',
            id_placeholder: '',
            server_label: '',
            server_placeholder: '',
            sort_order: 0,
            is_featured: false,
            is_active: '1'
        },

        slugify(value) {
            return String(value)
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        openEdit(game, action) {
            this.editAction = action;

            this.editGame = {
                category_id: String(game.category_id ?? ''),
                name: game.name ?? '',
                slug: game.slug ?? '',
                short_name: game.short_name ?? '',
                publisher: game.publisher ?? '',
                description: game.description ?? '',
                icon: game.icon ?? '',
                gradient: game.gradient ?? '',
                accent: game.accent ?? '',
                badge: game.badge ?? '',
                badge_class: game.badge_class ?? '',
                requires_server: Boolean(game.requires_server),
                id_label: game.id_label ?? 'User ID',
                id_placeholder: game.id_placeholder ?? '',
                server_label: game.server_label ?? '',
                server_placeholder: game.server_placeholder ?? '',
                sort_order: Number(game.sort_order ?? 0),
                is_featured: Boolean(game.is_featured),
                is_active: game.is_active ? '1' : '0'
            };

            this.editOpen = true;
        },

        openEditFromElement(element) {
            const data = element.dataset;

            this.openEdit(
                {
                    category_id: data.categoryId,
                    name: data.name,
                    slug: data.slug,
                    short_name: data.shortName,
                    publisher: data.publisher,
                    description: data.description,
                    icon: data.icon,
                    gradient: data.gradient,
                    accent: data.accent,
                    badge: data.badge,
                    badge_class: data.badgeClass,
                    requires_server: data.requiresServer === '1',
                    id_label: data.idLabel,
                    id_placeholder: data.idPlaceholder,
                    server_label: data.serverLabel,
                    server_placeholder: data.serverPlaceholder,
                    sort_order: Number(data.sortOrder),
                    is_featured: data.isFeatured === '1',
                    is_active: data.isActive === '1'
                },
                data.action
            );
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
                Games
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola game, kategori, publisher, tampilan katalog, serta kebutuhan input pemain.
            </p>

        </div>

        <div class="flex flex-wrap gap-3">

            <a
                href="{{ route('admin.categories.index') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                🏷️ Manage Categories

            </a>

            <button
                type="button"
                @click="addOpen = true"
                class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Game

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
    <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'label' => 'Total Games',
                'value' => $stats['total'],
                'icon' => '🎮',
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
            [
                'label' => 'Featured',
                'value' => $stats['featured'],
                'icon' => '⭐',
                'class' => 'text-yellow-400',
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
        action="{{ route('admin.games.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 lg:grid-cols-[minmax(0,1fr)_220px_180px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari game, slug, atau publisher..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="category_id"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Kategori
            </option>

            @foreach ($categories as $category)

                <option
                    value="{{ $category->id }}"
                    @selected((string) request('category_id') === (string) $category->id)>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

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
            href="{{ route('admin.games.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        GAME GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

        @forelse ($games as $game)

            <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:border-violet-500/40">

                <div class="bg-linear-to-br p-5 {{ $game->gradient ?: 'from-violet-600 via-indigo-800 to-slate-950' }}">

                    <div class="flex items-start justify-between gap-3">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-black/20 text-2xl backdrop-blur">
                            {{ $game->icon ?: '🎮' }}
                        </div>

                        <span class="rounded-full border px-3 py-1 text-[11px] font-bold
                            {{ $game->is_active
                                ? 'border-green-500/20 bg-green-500/20 text-green-100'
                                : 'border-gray-500/20 bg-gray-500/20 text-gray-200' }}">

                            {{ $game->is_active ? 'Active' : 'Inactive' }}

                        </span>

                    </div>

                    <h2 class="mt-5 text-lg font-black">
                        {{ $game->name }}
                    </h2>

                    <p class="mt-1 text-sm text-white/70">
                        {{ $game->publisher ?: 'Publisher belum diisi' }}
                    </p>

                </div>

                <div class="p-5">

                    <p class="min-h-12 text-sm leading-relaxed text-gray-400">
                        {{ $game->description ?: 'Belum memiliki deskripsi.' }}
                    </p>

                    <div class="mt-5 grid grid-cols-3 gap-2">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-2xs text-gray-500">
                                Category
                            </p>

                            <p class="mt-1 truncate text-xs font-black text-violet-400">
                                {{ $game->category?->name }}
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-2xs text-gray-500">
                                Products
                            </p>

                            <p class="mt-1 text-xs font-black text-cyan-400">
                                {{ $game->products_count }}
                            </p>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-2xs text-gray-500">
                                Featured
                            </p>

                            <p class="mt-1 text-xs font-black text-yellow-400">
                                {{ $game->is_featured ? 'Yes' : 'No' }}
                            </p>

                        </article>

                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-2">

                        <button
                            type="button"

                            data-action="{{ route('admin.games.update', $game) }}"

                            data-category-id="{{ $game->category_id }}"
                            data-name="{{ $game->name }}"
                            data-slug="{{ $game->slug }}"
                            data-short-name="{{ $game->short_name }}"
                            data-publisher="{{ $game->publisher }}"
                            data-description="{{ $game->description }}"
                            data-icon="{{ $game->icon }}"
                            data-gradient="{{ $game->gradient }}"
                            data-accent="{{ $game->accent }}"
                            data-badge="{{ $game->badge }}"
                            data-badge-class="{{ $game->badge_class }}"
                            data-requires-server="{{ $game->requires_server ? '1' : '0' }}"
                            data-id-label="{{ $game->id_label }}"
                            data-id-placeholder="{{ $game->id_placeholder }}"
                            data-server-label="{{ $game->server_label }}"
                            data-server-placeholder="{{ $game->server_placeholder }}"
                            data-sort-order="{{ $game->sort_order }}"
                            data-is-featured="{{ $game->is_featured ? '1' : '0' }}"
                            data-is-active="{{ $game->is_active ? '1' : '0' }}"

                            @click="openEditFromElement($el)"

                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Edit

                        </button>

                        <form
                            action="{{ route('admin.games.toggle', $game) }}"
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
                        action="{{ route('admin.games.destroy', $game) }}"
                        method="POST"
                        class="mt-2"
                        onsubmit="return confirm('Hapus game {{ $game->name }}?')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                            Hapus Game

                        </button>

                    </form>

                </div>

            </article>

        @empty

            <article class="col-span-full rounded-3xl border border-white/10 bg-slate-900 p-10 text-center">

                <div class="text-4xl">
                    🔍
                </div>

                <h2 class="mt-4 text-xl font-black">
                    Game Tidak Ditemukan
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Ubah pencarian atau tambahkan game baru.
                </p>

            </article>

        @endforelse

    </div>

    <div>
        {{ $games->links() }}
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
            class="my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black sm:text-2xl">
                    Tambah Game
                </h2>

                <button
                    type="button"
                    @click="addOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                action="{{ route('admin.games.store') }}"
                method="POST">

                @csrf

                @include('pages.admin.games.partials.form', [
                    'mode' => 'create',
                ])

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

                        Simpan Game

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
            class="my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black sm:text-2xl">
                    Edit Game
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

                @include('pages.admin.games.partials.form', [
                    'mode' => 'edit',
                ])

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
