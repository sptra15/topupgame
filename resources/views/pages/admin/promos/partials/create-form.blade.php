<div class="space-y-5">

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Judul Promo *
            </label>

            <input
                name="title"
                type="text"
                required
                placeholder="Contoh: Diskon Guest Baru 10%"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Judul Pendek
            </label>

            <input
                name="short_title"
                type="text"
                placeholder="Contoh: Guest Special"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

        </div>

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Slug *
        </label>

        <input
            name="slug"
            type="text"
            required
            placeholder="Contoh: diskon-guest-baru-10"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Deskripsi *
        </label>

        <textarea
            name="description"
            rows="4"
            required
            placeholder="Jelaskan promo untuk customer..."
            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500"></textarea>

    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Category Label
            </label>

            <input
                name="category_label"
                type="text"
                placeholder="Contoh: Game Discount"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Icon
            </label>

            <input
                name="icon"
                type="text"
                value="🎁"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Badge
            </label>

            <input
                name="badge_text"
                type="text"
                placeholder="Contoh: Hot Promo"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

        </div>

    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Target Audience *
            </label>

            <select
                name="audience"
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
                type="datetime-local"
                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Selesai Tampil
            </label>

            <input
                name="ends_at"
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
            rows="5"
            placeholder="Satu syarat per baris."
            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500"></textarea>

    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Target Game
            </label>

            <p class="mt-1 text-xs text-gray-500">
                Kosongkan seluruh pilihan agar promo berlaku untuk semua game.
            </p>

            <div class="mt-3 max-h-55 space-y-2 overflow-y-auto rounded-2xl border border-white/10 bg-white/5 p-4">

                @forelse ($games as $game)

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            name="game_ids[]"
                            type="checkbox"
                            value="{{ $game->id }}"
                            class="h-4 w-4 rounded border-white/20 bg-slate-950 text-violet-600">

                        <span class="text-sm text-gray-300">
                            {{ $game->name }}
                        </span>

                    </label>

                @empty

                    <p class="text-sm text-gray-500">
                        Data game belum tersedia.
                    </p>

                @endforelse

            </div>

        </div>

        <div>

            <label class="text-sm font-semibold text-gray-300">
                Hubungkan Voucher
            </label>

            <p class="mt-1 text-xs text-gray-500">
                Voucher tetap dapat berdiri sendiri tanpa promo.
            </p>

            <div class="mt-3 max-h-55 space-y-2 overflow-y-auto rounded-2xl border border-white/10 bg-white/5 p-4">

                @forelse ($vouchers as $voucher)

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            name="voucher_ids[]"
                            type="checkbox"
                            value="{{ $voucher->id }}"
                            class="h-4 w-4 rounded border-white/20 bg-slate-950 text-violet-600">

                        <span class="text-sm text-gray-300">
                            {{ $voucher->code }}
                            —
                            {{ $voucher->name }}
                        </span>

                    </label>

                @empty

                    <p class="text-sm text-gray-500">
                        Voucher belum tersedia.
                    </p>

                @endforelse

            </div>

        </div>

    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

        <div>

            <input
                name="is_public"
                type="hidden"
                value="0">

            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                <input
                    name="is_public"
                    type="checkbox"
                    value="1"
                    checked
                    class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                <span class="text-sm font-semibold text-gray-300">
                    Tampilkan pada halaman publik
                </span>

            </label>

        </div>

        <div>

            <input
                name="is_active"
                type="hidden"
                value="0">

            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                <input
                    name="is_active"
                    type="checkbox"
                    value="1"
                    checked
                    class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                <span class="text-sm font-semibold text-gray-300">
                    Aktifkan campaign promo
                </span>

            </label>

        </div>

    </div>

</div>
