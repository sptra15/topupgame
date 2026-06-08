<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

    <input
        name="supplier"
        type="hidden"
        value="digiflazz">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            SKU Supplier *
        </label>

        <input
            name="supplier_sku"
            type="text"
            required
            placeholder="Contoh: ML5"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Nama Produk *
        </label>

        <input
            name="product_name"
            type="text"
            required
            placeholder="Contoh: Mobile Legends 5 Diamonds"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Category
        </label>

        <input
            name="category"
            type="text"
            placeholder="Contoh: Games"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Brand
        </label>

        <input
            name="brand"
            type="text"
            placeholder="Contoh: Mobile Legends"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Type
        </label>

        <input
            name="type"
            type="text"
            placeholder="Contoh: Umum"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Seller Name
        </label>

        <input
            name="seller_name"
            type="text"
            placeholder="Contoh: Digiflazz"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Harga Modal *
        </label>

        <input
            name="cost_price"
            type="number"
            min="0"
            step="0.01"
            required
            value="0"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Stock
        </label>

        <input
            name="stock"
            type="number"
            min="0"
            placeholder="Opsional"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Start Cut Off
        </label>

        <input
            name="start_cut_off"
            type="text"
            placeholder="Contoh: 23:30"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            End Cut Off
        </label>

        <input
            name="end_cut_off"
            type="text"
            placeholder="Contoh: 00:30"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

    </div>

</div>

<div class="mt-4">

    <label class="text-sm font-semibold text-gray-300">
        Description
    </label>

    <textarea
        name="description"
        rows="3"
        placeholder="Deskripsi produk supplier..."
        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500"></textarea>

</div>

<div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

    @foreach([
        [
            'name' => 'buyer_product_status',
            'label' => 'Buyer Product Active',
        ],
        [
            'name' => 'seller_product_status',
            'label' => 'Seller Product Active',
        ],
        [
            'name' => 'is_active',
            'label' => 'Aktifkan Produk Lokal',
        ],
        [
            'name' => 'unlimited_stock',
            'label' => 'Unlimited Stock',
        ],
        [
            'name' => 'multi',
            'label' => 'Multi Transaction',
        ],
    ] as $checkbox)

        <div>

            <input
                name="{{ $checkbox['name'] }}"
                type="hidden"
                value="0">

            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                <input
                    name="{{ $checkbox['name'] }}"
                    type="checkbox"
                    value="1"
                    @checked(
                        in_array(
                            $checkbox['name'],
                            [
                                'buyer_product_status',
                                'seller_product_status',
                                'is_active',
                            ],
                            true
                        )
                    )
                    class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                <span class="text-sm font-semibold text-gray-300">
                    {{ $checkbox['label'] }}
                </span>

            </label>

        </div>

    @endforeach

</div>