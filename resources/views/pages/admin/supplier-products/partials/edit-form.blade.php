<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

    <input
        name="supplier"
        type="hidden"
        x-model="editProduct.supplier">

    <div>

        <label class="text-sm font-semibold text-gray-300">
            SKU Supplier *
        </label>

        <input
            name="supplier_sku"
            x-model="editProduct.supplier_sku"
            type="text"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Nama Produk *
        </label>

        <input
            name="product_name"
            x-model="editProduct.product_name"
            type="text"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Category
        </label>

        <input
            name="category"
            x-model="editProduct.category"
            type="text"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Brand
        </label>

        <input
            name="brand"
            x-model="editProduct.brand"
            type="text"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Type
        </label>

        <input
            name="type"
            x-model="editProduct.type"
            type="text"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Seller Name
        </label>

        <input
            name="seller_name"
            x-model="editProduct.seller_name"
            type="text"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Harga Modal *
        </label>

        <input
            name="cost_price"
            x-model="editProduct.cost_price"
            type="number"
            min="0"
            step="0.01"
            required
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Stock
        </label>

        <input
            name="stock"
            x-model="editProduct.stock"
            type="number"
            min="0"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            Start Cut Off
        </label>

        <input
            name="start_cut_off"
            x-model="editProduct.start_cut_off"
            type="text"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

    <div>

        <label class="text-sm font-semibold text-gray-300">
            End Cut Off
        </label>

        <input
            name="end_cut_off"
            x-model="editProduct.end_cut_off"
            type="text"
            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

    </div>

</div>

<div class="mt-4">

    <label class="text-sm font-semibold text-gray-300">
        Description
    </label>

    <textarea
        name="description"
        x-model="editProduct.description"
        rows="3"
        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white"></textarea>

</div>

<div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

    @foreach([
        [
            'name' => 'buyer_product_status',
            'label' => 'Buyer Product Active',
            'model' => 'editProduct.buyer_product_status',
        ],
        [
            'name' => 'seller_product_status',
            'label' => 'Seller Product Active',
            'model' => 'editProduct.seller_product_status',
        ],
        [
            'name' => 'is_active',
            'label' => 'Aktifkan Produk Lokal',
            'model' => 'editProduct.is_active',
        ],
        [
            'name' => 'unlimited_stock',
            'label' => 'Unlimited Stock',
            'model' => 'editProduct.unlimited_stock',
        ],
        [
            'name' => 'multi',
            'label' => 'Multi Transaction',
            'model' => 'editProduct.multi',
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
                    x-model="{{ $checkbox['model'] }}"
                    :checked="{{ $checkbox['model'] }} === '1'"
                    class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                <span class="text-sm font-semibold text-gray-300">
                    {{ $checkbox['label'] }}
                </span>

            </label>

        </div>

    @endforeach

</div>