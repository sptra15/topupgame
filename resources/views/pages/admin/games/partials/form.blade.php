@php
    $isEdit = ($mode ?? 'create') === 'edit';
@endphp

@if (! $isEdit)

    <div
        x-data="{
            createName: @js(old('name', '')),
            createSlug: @js(old('slug', '')),
            createRequiresServer: @js((bool) old('requires_server', false))
        }"
        class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

@else

    <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

@endif

        {{-- =========================================================
            SECTION 1 — BASIC INFORMATION
        ========================================================== --}}
        <section class="space-y-4">

            <div>

                <h3 class="text-base font-black text-white">
                    Informasi Dasar
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                    Tentukan identitas game yang akan tampil pada katalog publik.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                {{-- Category --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_category_id' : 'create_category_id' }}"
                        class="text-sm font-semibold text-gray-300">

                        Category

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    @if ($isEdit)

                        <select
                            id="edit_category_id"
                            name="category_id"
                            x-model="editGame.category_id"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <option value="">
                                Pilih Category
                            </option>

                            @foreach ($categories as $category)

                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                    @else

                        <select
                            id="create_category_id"
                            name="category_id"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <option value="">
                                Pilih Category
                            </option>

                            @foreach ($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    @selected((string) old('category_id') === (string) $category->id)>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    @endif

                </div>

                {{-- Game Name --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_name' : 'create_name' }}"
                        class="text-sm font-semibold text-gray-300">

                        Nama Game

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_name"
                            name="name"
                            x-model="editGame.name"
                            @input="editGame.slug = slugify(editGame.name)"
                            type="text"
                            required
                            placeholder="Contoh: Mobile Legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_name"
                            name="name"
                            x-model="createName"
                            @input="createSlug = slugify(createName)"
                            type="text"
                            required
                            placeholder="Contoh: Mobile Legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Slug --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_slug' : 'create_slug' }}"
                        class="text-sm font-semibold text-gray-300">

                        Slug

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_slug"
                            name="slug"
                            x-model="editGame.slug"
                            type="text"
                            required
                            placeholder="Contoh: mobile-legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_slug"
                            name="slug"
                            x-model="createSlug"
                            type="text"
                            required
                            placeholder="Contoh: mobile-legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Short Name --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_short_name' : 'create_short_name' }}"
                        class="text-sm font-semibold text-gray-300">

                        Short Name

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_short_name"
                            name="short_name"
                            x-model="editGame.short_name"
                            type="text"
                            placeholder="Contoh: ML"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_short_name"
                            name="short_name"
                            type="text"
                            value="{{ old('short_name') }}"
                            placeholder="Contoh: ML"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Publisher --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_publisher' : 'create_publisher' }}"
                        class="text-sm font-semibold text-gray-300">

                        Publisher

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_publisher"
                            name="publisher"
                            x-model="editGame.publisher"
                            type="text"
                            placeholder="Contoh: Moonton"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_publisher"
                            name="publisher"
                            type="text"
                            value="{{ old('publisher') }}"
                            placeholder="Contoh: Moonton"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Icon --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_icon' : 'create_icon' }}"
                        class="text-sm font-semibold text-gray-300">

                        Icon Emoji

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_icon"
                            name="icon"
                            x-model="editGame.icon"
                            type="text"
                            placeholder="Contoh: 🎮"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_icon"
                            name="icon"
                            type="text"
                            value="{{ old('icon', '🎮') }}"
                            placeholder="Contoh: 🎮"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

            </div>

            {{-- Description --}}
            <div>

                <label
                    for="{{ $isEdit ? 'edit_description' : 'create_description' }}"
                    class="text-sm font-semibold text-gray-300">

                    Description

                </label>

                @if ($isEdit)

                    <textarea
                        id="edit_description"
                        name="description"
                        x-model="editGame.description"
                        rows="4"
                        placeholder="Tulis deskripsi singkat game..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none"></textarea>

                @else

                    <textarea
                        id="create_description"
                        name="description"
                        rows="4"
                        placeholder="Tulis deskripsi singkat game..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">{{ old('description') }}</textarea>

                @endif

            </div>

        </section>

        {{-- =========================================================
            SECTION 2 — DISPLAY SETTINGS
        ========================================================== --}}
        <section class="space-y-4 border-t border-white/10 pt-6">

            <div>

                <h3 class="text-base font-black text-white">
                    Tampilan Katalog
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                    Atur warna gradient, badge, dan tampilan kartu game.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                {{-- Gradient --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_gradient' : 'create_gradient' }}"
                        class="text-sm font-semibold text-gray-300">

                        Gradient Tailwind

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_gradient"
                            name="gradient"
                            x-model="editGame.gradient"
                            type="text"
                            placeholder="from-violet-600 via-indigo-800 to-slate-950"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_gradient"
                            name="gradient"
                            type="text"
                            value="{{ old('gradient', 'from-violet-600 via-indigo-800 to-slate-950') }}"
                            placeholder="from-violet-600 via-indigo-800 to-slate-950"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Accent --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_accent' : 'create_accent' }}"
                        class="text-sm font-semibold text-gray-300">

                        Accent

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_accent"
                            name="accent"
                            x-model="editGame.accent"
                            type="text"
                            placeholder="Contoh: violet"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_accent"
                            name="accent"
                            type="text"
                            value="{{ old('accent', 'violet') }}"
                            placeholder="Contoh: violet"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Badge --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_badge' : 'create_badge' }}"
                        class="text-sm font-semibold text-gray-300">

                        Badge

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_badge"
                            name="badge"
                            x-model="editGame.badge"
                            type="text"
                            placeholder="Contoh: Popular"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_badge"
                            name="badge"
                            type="text"
                            value="{{ old('badge') }}"
                            placeholder="Contoh: Popular"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Badge Class --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_badge_class' : 'create_badge_class' }}"
                        class="text-sm font-semibold text-gray-300">

                        Badge Class

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_badge_class"
                            name="badge_class"
                            x-model="editGame.badge_class"
                            type="text"
                            placeholder="bg-violet-500/20 text-violet-200"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_badge_class"
                            name="badge_class"
                            type="text"
                            value="{{ old('badge_class', 'bg-violet-500/20 text-violet-200') }}"
                            placeholder="bg-violet-500/20 text-violet-200"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

            </div>

        </section>

        {{-- =========================================================
            SECTION 3 — PLAYER INPUT SETTINGS
        ========================================================== --}}
        <section class="space-y-4 border-t border-white/10 pt-6">

            <div>

                <h3 class="text-base font-black text-white">
                    Input Pemain
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                    Tentukan data yang harus dimasukkan customer ketika melakukan top up.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                {{-- ID Label --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_id_label' : 'create_id_label' }}"
                        class="text-sm font-semibold text-gray-300">

                        ID Label

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_id_label"
                            name="id_label"
                            x-model="editGame.id_label"
                            type="text"
                            required
                            placeholder="Contoh: User ID"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_id_label"
                            name="id_label"
                            type="text"
                            value="{{ old('id_label', 'User ID') }}"
                            required
                            placeholder="Contoh: User ID"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- ID Placeholder --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_id_placeholder' : 'create_id_placeholder' }}"
                        class="text-sm font-semibold text-gray-300">

                        ID Placeholder

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_id_placeholder"
                            name="id_placeholder"
                            x-model="editGame.id_placeholder"
                            type="text"
                            placeholder="Contoh: 123456789"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_id_placeholder"
                            name="id_placeholder"
                            type="text"
                            value="{{ old('id_placeholder', 'Contoh: 123456789') }}"
                            placeholder="Contoh: 123456789"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

            </div>

            {{-- Requires Server --}}
            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                @if ($isEdit)

                    <input
                        name="requires_server"
                        x-model="editGame.requires_server"
                        type="checkbox"
                        value="1"
                        class="mt-0.5 h-5 w-5 shrink-0 rounded border-white/20 bg-slate-950 text-violet-600">

                @else

                    <input
                        name="requires_server"
                        x-model="createRequiresServer"
                        type="checkbox"
                        value="1"
                        class="mt-0.5 h-5 w-5 shrink-0 rounded border-white/20 bg-slate-950 text-violet-600">

                @endif

                <span class="min-w-0">

                    <span class="block text-sm font-black">
                        Membutuhkan Server, Zone ID, atau Tagline
                    </span>

                    <span class="mt-1 block text-xs leading-relaxed text-gray-500">
                        Aktifkan apabila customer harus mengisi server, zone ID, atau tagline.
                    </span>

                </span>

            </label>

            @if ($isEdit)

                <div
                    x-show="editGame.requires_server"
                    x-cloak
                    class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    <div>

                        <label
                            for="edit_server_label"
                            class="text-sm font-semibold text-gray-300">

                            Server Label

                        </label>

                        <input
                            id="edit_server_label"
                            name="server_label"
                            x-model="editGame.server_label"
                            type="text"
                            placeholder="Contoh: Zone ID"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label
                            for="edit_server_placeholder"
                            class="text-sm font-semibold text-gray-300">

                            Server Placeholder

                        </label>

                        <input
                            id="edit_server_placeholder"
                            name="server_placeholder"
                            x-model="editGame.server_placeholder"
                            type="text"
                            placeholder="Contoh: 1234"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    </div>

                </div>

            @else

                <div
                    x-show="createRequiresServer"
                    x-cloak
                    class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    <div>

                        <label
                            for="create_server_label"
                            class="text-sm font-semibold text-gray-300">

                            Server Label

                        </label>

                        <input
                            id="create_server_label"
                            name="server_label"
                            type="text"
                            value="{{ old('server_label') }}"
                            placeholder="Contoh: Zone ID"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    </div>

                    <div>

                        <label
                            for="create_server_placeholder"
                            class="text-sm font-semibold text-gray-300">

                            Server Placeholder

                        </label>

                        <input
                            id="create_server_placeholder"
                            name="server_placeholder"
                            type="text"
                            value="{{ old('server_placeholder') }}"
                            placeholder="Contoh: 1234"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                    </div>

                </div>

            @endif

        </section>

        {{-- =========================================================
            SECTION 4 — VISIBILITY SETTINGS
        ========================================================== --}}
        <section class="space-y-4 border-t border-white/10 pt-6">

            <div>

                <h3 class="text-base font-black text-white">
                    Pengaturan Tampilan
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                    Tentukan urutan game, status aktif, dan featured game.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                {{-- Sort Order --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_sort_order' : 'create_sort_order' }}"
                        class="text-sm font-semibold text-gray-300">

                        Urutan Tampil

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    @if ($isEdit)

                        <input
                            id="edit_sort_order"
                            name="sort_order"
                            x-model="editGame.sort_order"
                            type="number"
                            min="0"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    @else

                        <input
                            id="create_sort_order"
                            name="sort_order"
                            type="number"
                            min="0"
                            value="{{ old('sort_order', 0) }}"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                    @endif

                </div>

                {{-- Active Status --}}
                <div>

                    <label
                        for="{{ $isEdit ? 'edit_is_active' : 'create_is_active' }}"
                        class="text-sm font-semibold text-gray-300">

                        Status

                    </label>

                    @if ($isEdit)

                        <select
                            id="edit_is_active"
                            name="is_active"
                            x-model="editGame.is_active"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    @else

                        <select
                            id="create_is_active"
                            name="is_active"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <option
                                value="1"
                                @selected((string) old('is_active', '1') === '1')>

                                Active

                            </option>

                            <option
                                value="0"
                                @selected((string) old('is_active', '1') === '0')>

                                Inactive

                            </option>

                        </select>

                    @endif

                </div>

                {{-- Featured --}}
                <div>

                    <label class="text-sm font-semibold text-gray-300">
                        Featured
                    </label>

                    <label class="mt-3 flex h-13.5 cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 transition hover:bg-white/10">

                        @if ($isEdit)

                            <input
                                name="is_featured"
                                x-model="editGame.is_featured"
                                type="checkbox"
                                value="1"
                                class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                        @else

                            <input
                                name="is_featured"
                                type="checkbox"
                                value="1"
                                @checked(old('is_featured'))
                                class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                        @endif

                        <span class="text-sm font-semibold text-gray-300">
                            Featured Game
                        </span>

                    </label>

                </div>

            </div>

        </section>

    </div>