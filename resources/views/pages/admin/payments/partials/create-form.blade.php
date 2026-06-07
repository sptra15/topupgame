<div class="grid grid-cols-1 gap-4 md:grid-cols-2">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Code *
        </label>

        <input
            name="code"
            type="text"
            required
            placeholder="Contoh: qris"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Nama Payment Method *
        </label>

        <input
            name="name"
            type="text"
            required
            placeholder="Contoh: QRIS"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Group *
        </label>

        <select
            name="group_name"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="qris">QRIS</option>
            <option value="ewallet">E-Wallet</option>
            <option value="virtual_account">Virtual Account</option>
            <option value="retail">Retail Outlet</option>
            <option value="manual">Manual Transfer</option>

        </select>

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Icon Emoji
        </label>

        <input
            name="icon"
            type="text"
            value="💳"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Provider *
        </label>

        <select
            name="provider"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="midtrans">Midtrans</option>
            <option value="manual">Manual</option>

        </select>

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Provider Code
        </label>

        <input
            name="provider_code"
            type="text"
            placeholder="Contoh: qris"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Fee Type *
        </label>

        <select
            name="fee_type"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="fixed">Fixed</option>
            <option value="percentage">Percentage</option>

        </select>

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Fee Amount *
        </label>

        <input
            name="fee_amount"
            type="number"
            min="0"
            step="0.01"
            value="0"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Minimal Transaksi
        </label>

        <input
            name="min_amount"
            type="number"
            min="0"
            step="1"
            placeholder="Opsional"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Maksimal Transaksi
        </label>

        <input
            name="max_amount"
            type="number"
            min="0"
            step="1"
            placeholder="Opsional"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Urutan Tampil *
        </label>

        <input
            name="sort_order"
            type="number"
            min="0"
            value="0"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Status *
        </label>

        <select
            name="is_active"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="1">Active</option>
            <option value="0">Inactive</option>

        </select>

    </div>

</div>

<div>

    <label class="text-sm font-semibold text-gray-300">
        Description
    </label>

    <textarea
        name="description"
        rows="3"
        placeholder="Tulis deskripsi metode pembayaran..."
        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none"></textarea>

</div>

<input name="is_recommended" type="hidden" value="0">

<label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

    <input
        name="is_recommended"
        type="checkbox"
        value="1"
        class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

    <span class="text-sm font-semibold text-gray-300">
        Jadikan sebagai recommended payment
    </span>

</label>
