<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Kode Voucher *
        </label>

        <input
            name="code"
            type="text"
            required
            placeholder="Contoh: GUEST10"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Nama Voucher *
        </label>

        <input
            name="name"
            type="text"
            required
            placeholder="Contoh: Diskon Guest 10 Persen"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

</div>

<div>

    <label class="text-sm font-semibold text-gray-300">
        Deskripsi
    </label>

    <textarea
        name="description"
        rows="3"
        placeholder="Deskripsi voucher..."
        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500"></textarea>

</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Target Pengguna *
        </label>

        <select
            name="audience"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

            <option value="guest">
                Guest Only
            </option>

            <option value="user">
                User Login Only
            </option>

            <option value="all">
                Guest dan User
            </option>

            <option value="member">
                Member Only
            </option>

            <option value="all">
                Semua Customer
            </option>

        </select>

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Jenis Diskon *
        </label>

        <select
            name="discount_type"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

            <option value="fixed">
                Fixed Rupiah
            </option>

            <option value="percentage">
                Percentage
            </option>

        </select>

    </div>

</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Nilai Diskon *
        </label>

        <input
            name="discount_value"
            type="number"
            min="0.01"
            step="0.01"
            required
            value="0"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Maksimal Diskon
        </label>

        <input
            name="max_discount"
            type="number"
            min="0"
            step="0.01"
            placeholder="Opsional untuk percentage"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Minimal Pembelian *
        </label>

        <input
            name="min_purchase"
            type="number"
            min="0"
            step="0.01"
            required
            value="0"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Kuota Penggunaan Global
        </label>

        <input
            name="usage_limit"
            type="number"
            min="1"
            placeholder="Kosongkan jika tanpa batas"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Mulai Berlaku
        </label>

        <input
            name="starts_at"
            type="datetime-local"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Berakhir Pada
        </label>

        <input
            name="ends_at"
            type="datetime-local"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

    </div>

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
            Aktifkan voucher
        </span>

    </label>

</div>
