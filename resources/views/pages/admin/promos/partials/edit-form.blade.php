<div class="space-y-5">

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Judul Promo *
            </label>

            <input
                name="title"
                x-model="editPromo.title"
                type="text"
                required
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Judul Pendek
            </label>

            <input
                name="short_title"
                x-model="editPromo.short_title"
                type="text"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

        </div>

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Slug *
        </label>

        <input
            name="slug"
            x-model="editPromo.slug"
            type="text"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Deskripsi *
        </label>

        <textarea
            name="description"
            x-model="editPromo.description"
            rows="4"
            required
            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white"></textarea>

    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Category Label
            </label>

            <input
                name="category_label"
                x-model="editPromo.category_label"
                type="text"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Icon
            </label>

            <input
                name="icon"
                x-model="editPromo.icon"
                type="text"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Badge
            </label>

            <input
                name="badge_text"
                x-model="editPromo.badge_text"
                type="text"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

        </div>

    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Target Audience *
            </label>

            <select
                name="audience"
                x-model="editPromo.audience"
                required
                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

                <option value="all">
                    Semua Customer
                </option>

                <option value="guest">
                    Guest Only
                </option>

                <option value="user">
                    User Login Only
                </option>

                <option value="member">
                    Member Only
                </option>

            </select>

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Banner Gradient *
            </label>

            <select
                name="banner_gradient"
                x-model="editPromo.banner_gradient"
                required
                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

                <option value="from-violet-600 via-indigo-800 to-slate-950">
                    Violet Indigo
                </option>

                <option value="from-red-600 via-orange-800 to-slate-950">
                    Red Orange
                </option>

                <option value="from-blue-600 via-violet-800 to-slate-950">
                    Blue Violet
                </option>

                <option value="from-cyan-600 via-blue-800 to-slate-950">
                    Cyan Blue
                </option>

                <option value="from-yellow-600 via-orange-800 to-slate-950">
                    Yellow Orange
                </option>

            </select>

        </div>

    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Mulai Tampil
            </label>

            <input
                name="starts_at"
                x-model="editPromo.starts_at"
                type="datetime-local"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Selesai Tampil
            </label>

            <input
                name="ends_at"
                x-model="editPromo.ends_at"
                type="datetime-local"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

        </div>

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Syarat dan Ketentuan
        </label>

        <textarea
            name="terms_text"
            x-model="editPromo.terms_text"
            rows="5"
            placeholder="Satu syarat per baris."
            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white"></textarea>

    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Target Game
            </label>

            <div class="mt-3 max-h-55 space-y-2 overflow-y-auto rounded-2xl border border-white/10 bg-white/5 p-4">

                <template
                    x-for="game in games"
                    :key="game.id">

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            name="game_ids[]"
                            type="checkbox"
                            :value="String(game.id)"
                            x-model="editPromo.game_ids"
                            class="h-4 w-4 rounded border-white/20 bg-slate-950 text-violet-600">

                        <span
                            class="text-sm text-gray-300"
                            x-text="game.name">
                        </span>

                    </label>

                </template>

            </div>

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Hubungkan Voucher
            </label>

            <div class="mt-3 max-h-55 space-y-2 overflow-y-auto rounded-2xl border border-white/10 bg-white/5 p-4">

                <template
                    x-for="voucher in vouchers"
                    :key="voucher.id">

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            name="voucher_ids[]"
                            type="checkbox"
                            :value="String(voucher.id)"
                            x-model="editPromo.voucher_ids"
                            class="h-4 w-4 rounded border-white/20 bg-slate-950 text-violet-600">

                        <span
                            class="text-sm text-gray-300"
                            x-text="`${voucher.code} — ${voucher.name}`">
                        </span>

                    </label>

                </template>

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Tampil pada Halaman Publik
            </label>

            <select
                name="is_public"
                x-model="editPromo.is_public"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

                <option value="1">
                    Ya
                </option>

                <option value="0">
                    Tidak
                </option>

            </select>

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Status Campaign
            </label>

            <select
                name="is_active"
                x-model="editPromo.is_active"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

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
