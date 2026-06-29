@extends('layouts.admin')

@section('content')

<script
    id="supplierProductData"
    type="application/json">
    @json(
        $supplierProductData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<script
    id="localProductData"
    type="application/json">
    @json(
        $localProducts,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<section
    x-data="{
        addOpen: false,
        editOpen: false,
        mappingOpen: false,

        supplierProducts: JSON.parse(
            document
                .getElementById('supplierProductData')
                .textContent
        ),

        localProducts: JSON.parse(
            document
                .getElementById('localProductData')
                .textContent
        ),

        editAction: '',
        mappingAction: '',

        editProduct: {
            supplier: 'digiflazz',
            supplier_sku: '',
            product_name: '',
            category: '',
            brand: '',
            type: '',
            seller_name: '',
            cost_price: 0,
            buyer_product_status: '1',
            seller_product_status: '1',
            is_active: '1',
            unlimited_stock: '0',
            stock: '',
            multi: '0',
            start_cut_off: '',
            end_cut_off: '',
            description: ''
        },

        mappingForm: {
            product_id: '',
            markup_type: 'fixed',
            markup_amount: 0,
            selling_price_override: '',
            is_active: '1'
        },

        selectedSupplierProduct: null,

        openEdit(id) {
            const product =
                this.supplierProducts[id];

            if (!product) {
                showSweetAlert(
                    'error',
                    'Data Tidak Ditemukan',
                    'Produk supplier tidak ditemukan.'
                );

                return;
            }

            this.editAction =
                product.update_url;

            this.editProduct = {
                supplier:
                    product.supplier ?? 'digiflazz',

                supplier_sku:
                    product.supplier_sku ?? '',

                product_name:
                    product.product_name ?? '',

                category:
                    product.category ?? '',

                brand:
                    product.brand ?? '',

                type:
                    product.type ?? '',

                seller_name:
                    product.seller_name ?? '',

                cost_price:
                    Number(product.cost_price ?? 0),

                buyer_product_status:
                    String(product.buyer_product_status ?? '1'),

                seller_product_status:
                    String(product.seller_product_status ?? '1'),

                is_active:
                    String(product.is_active ?? '1'),

                unlimited_stock:
                    String(product.unlimited_stock ?? '0'),

                stock:
                    product.stock ?? '',

                multi:
                    String(product.multi ?? '0'),

                start_cut_off:
                    product.start_cut_off ?? '',

                end_cut_off:
                    product.end_cut_off ?? '',

                description:
                    product.description ?? ''
            };

            this.editOpen = true;
        },

        openMapping(id) {
            const product =
                this.supplierProducts[id];

            if (!product) {
                showSweetAlert(
                    'error',
                    'Data Tidak Ditemukan',
                    'Produk supplier tidak ditemukan.'
                );

                return;
            }

            this.selectedSupplierProduct =
                product;

            this.mappingAction =
                product.mapping_url;

            this.mappingForm = {
                product_id:
                    String(
                        product.mapping?.product_id
                        ?? ''
                    ),

                markup_type:
                    product.mapping?.markup_type
                    ?? 'fixed',

                markup_amount:
                    Number(
                        product.mapping?.markup_amount
                        ?? 0
                    ),

                selling_price_override:
                    product.mapping?.selling_price_override
                    ?? '',

                is_active:
                    String(
                        product.mapping?.is_active
                        ?? '1'
                    )
            };

            this.mappingOpen = true;
        },

        closeEdit() {
            this.editOpen = false;
            this.editAction = '';
        },

        closeMapping() {
            this.mappingOpen = false;
            this.mappingAction = '';
            this.selectedSupplierProduct = null;
        },

        mappingSellingPrice() {
            const cost =
                Number(
                    this.selectedSupplierProduct?.cost_price
                    ?? 0
                );

            const override =
                this.mappingForm.selling_price_override;

            if (
                override !== '' &&
                override !== null
            ) {
                return Number(override);
            }

            const markup =
                Number(
                    this.mappingForm.markup_amount
                    ?? 0
                );

            if (
                this.mappingForm.markup_type
                === 'percentage'
            ) {
                return cost + (cost * markup / 100);
            }

            return cost + markup;
        },

        formatRupiah(value) {
            return new Intl.NumberFormat(
                'id-ID',
                {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }
            ).format(
                Number(value ?? 0)
            );
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Supplier Catalog
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Supplier Products
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola katalog supplier dan petakan SKU supplier ke produk website. Sinkronisasi API Digiflazz akan ditambahkan setelah credential tersedia.
            </p>

            @if (! empty($stats['last_synced_at'] ?? null))

                <p class="mt-2 text-xs font-bold text-cyan-300">
                    Last Digiflazz Sync:
                    {{ $stats['last_synced_at']->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                </p>

            @endif

        </div>

        <div class="flex flex-wrap gap-3">

            @can('supplier-products.view')

                @if (Route::has('admin.supplier-products.digiflazz.check-balance'))

                    <form
                        method="POST"
                        action="{{ route('admin.supplier-products.digiflazz.check-balance') }}">
                        @csrf

                        <button
                            type="submit"
                            class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-3.5 text-sm font-black text-emerald-300 transition hover:bg-emerald-500/20">
                            💰 Cek Saldo Digiflazz
                        </button>

                    </form>

                @endif

            @endcan

            @can('supplier-products.create')

                @if (Route::has('admin.supplier-products.digiflazz.sync'))

                    <form
                        method="POST"
                        action="{{ route('admin.supplier-products.digiflazz.sync') }}"
                        onsubmit="return confirm('Sync produk Digiflazz sekarang? Proses ini akan mengambil price list dan menyimpan ke database lokal.')">
                        @csrf

                        <button
                            type="submit"
                            class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 px-5 py-3.5 text-sm font-black text-cyan-300 transition hover:bg-cyan-500/20">
                            🔄 Sync Digiflazz
                        </button>

                    </form>

                @endif

                <button
                    type="button"
                    @click="addOpen = true"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">
                    ＋ Tambah Produk Supplier
                </button>

            @endcan

        </div>

    </div>

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'label' => 'Total Produk',
                'value' => $stats['total'],
                'icon' => '📦',
                'class' => 'text-violet-400',
            ],
            [
                'label' => 'Aktif',
                'value' => $stats['active'],
                'icon' => '✅',
                'class' => 'text-green-400',
            ],
            [
                'label' => 'Sudah Mapping',
                'value' => $stats['mapped'],
                'icon' => '🔗',
                'class' => 'text-cyan-400',
            ],
            [
                'label' => 'Belum Mapping',
                'value' => $stats['unmapped'],
                'icon' => '⚠️',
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
        action="{{ route('admin.supplier-products.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_180px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari SKU, nama produk, brand, atau kategori..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="mapping_status"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Mapping
            </option>

            <option value="mapped" @selected(request('mapping_status') === 'mapped')>
                Sudah Mapping
            </option>

            <option value="unmapped" @selected(request('mapping_status') === 'unmapped')>
                Belum Mapping
            </option>

        </select>

        <select
            name="status"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Status
            </option>

            <option value="active" @selected(request('status') === 'active')>
                Aktif
            </option>

            <option value="inactive" @selected(request('status') === 'inactive')>
                Nonaktif
            </option>

        </select>

        <button
            type="submit"
            class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-700">

            🔍 Filter

        </button>

        <a
            href="{{ route('admin.supplier-products.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <div class="responsive-scroll">

            <table class="w-full min-w-[1250px] text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            SKU Supplier
                        </th>

                        <th class="px-5 py-4">
                            Produk Supplier
                        </th>

                        <th class="px-5 py-4">
                            Harga Modal
                        </th>

                        <th class="px-5 py-4">
                            Status
                        </th>

                        <th class="px-5 py-4">
                            Mapping Produk Website
                        </th>

                        <th class="px-5 py-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($supplierProducts as $supplierProduct)

                        <tr class="transition hover:bg-white/5">

                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-violet-300">
                                    {{ $supplierProduct->supplier_sku }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ strtoupper($supplierProduct->supplier) }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <p class="max-w-[310px] truncate text-sm font-bold text-gray-200">
                                    {{ $supplierProduct->product_name }}
                                </p>

                                <p class="mt-1 max-w-[310px] truncate text-xs text-gray-500">
                                    {{ $supplierProduct->category ?: '-' }}
                                    ·
                                    {{ $supplierProduct->brand ?: '-' }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-green-400">
                                    Rp {{ number_format((float) $supplierProduct->cost_price, 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1 text-[11px] font-bold
                                    {{ $supplierProduct->is_active
                                        ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                        : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                                    {{ $supplierProduct->availabilityLabel() }}

                                </span>

                            </td>

                            <td class="px-5 py-4">

                                @if ($supplierProduct->mapping)

                                    <p class="max-w-[320px] truncate text-sm font-bold text-cyan-300">
                                        {{ $supplierProduct->mapping->product?->game?->name }}
                                        —
                                        {{ $supplierProduct->mapping->product?->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Markup:
                                        {{ $supplierProduct->mapping->markupLabel() }}

                                        · Harga jual:
                                        Rp {{ number_format($supplierProduct->mapping->calculateSellingPrice(), 0, ',', '.') }}
                                    </p>

                                @else

                                    <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-3 py-1 text-[11px] font-bold text-yellow-300">
                                        Belum Mapping
                                    </span>

                                @endif

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex justify-end gap-2">

                                    @can('supplier-products.update')

                                        <button
                                            type="button"
                                            @click="openEdit({{ $supplierProduct->id }})"
                                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                            Edit

                                        </button>

                                    @endcan

                                    @can('supplier-products.map')

                                        <button
                                            type="button"
                                            @click="openMapping({{ $supplierProduct->id }})"
                                            class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                                            Mapping

                                        </button>

                                    @endcan

                                    @can('supplier-products.delete')

                                        <form
                                            action="{{ route('admin.supplier-products.destroy', $supplierProduct) }}"
                                            method="POST"
                                            class="js-confirm-form"
                                            data-confirm-title="Hapus Produk Supplier?"
                                            data-confirm-text="Produk {{ $supplierProduct->product_name }} akan dihapus dari katalog supplier."
                                            data-confirm-button="Ya, Hapus"
                                            data-cancel-button="Batal"
                                            data-confirm-icon="warning">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                                Hapus

                                            </button>

                                        </form>

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="px-5 py-14 text-center">

                                <div class="text-4xl">
                                    📦
                                </div>

                                <h2 class="mt-4 text-xl font-black text-white">
                                    Produk Supplier Belum Tersedia
                                </h2>

                                <p class="mt-2 text-sm text-gray-400">
                                    Tambahkan produk supplier manual untuk menguji fitur mapping.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div>
        {{ $supplierProducts->links() }}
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
            class="my-auto w-full max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black text-white">
                    Tambah Produk Supplier
                </h2>

                <button
                    type="button"
                    @click="addOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                action="{{ route('admin.supplier-products.store') }}"
                method="POST">

                @csrf

                <div class="max-h-[72vh] overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.supplier-products.partials.create-form')

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="addOpen = false"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black">

                        Simpan Produk Supplier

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
            @click.outside="closeEdit()"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black text-white">
                    Edit Produk Supplier
                </h2>

                <button
                    type="button"
                    @click="closeEdit()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                :action="editAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="max-h-[72vh] overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.supplier-products.partials.edit-form')

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeEdit()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- =========================================================
        MAPPING MODAL
    ========================================================== --}}
    <div
        x-show="mappingOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="closeMapping()"
            class="my-auto w-full max-w-2xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <h2 class="text-xl font-black text-white">
                        Mapping Produk Supplier
                    </h2>

                    <p
                        class="mt-1 text-xs text-gray-500"
                        x-text="selectedSupplierProduct?.product_name ?? '-'">
                    </p>

                </div>

                <button
                    type="button"
                    @click="closeMapping()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                :action="mappingAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-5 p-5 sm:p-7">

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Produk Website
                        </label>

                        <select
                            name="product_id"
                            x-model="mappingForm.product_id"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

                            <option value="">
                                Pilih Produk Website
                            </option>

                            <template
                                x-for="product in localProducts"
                                :key="product.id">

                                <option
                                    :value="String(product.id)"
                                    x-text="product.label">
                                </option>

                            </template>

                        </select>

                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Jenis Markup
                            </label>

                            <select
                                name="markup_type"
                                x-model="mappingForm.markup_type"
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

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Nilai Markup
                            </label>

                            <input
                                name="markup_amount"
                                x-model="mappingForm.markup_amount"
                                type="number"
                                min="0"
                                step="0.01"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white">

                        </div>

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Override Harga Jual
                        </label>

                        <input
                            name="selling_price_override"
                            x-model="mappingForm.selling_price_override"
                            type="number"
                            min="0"
                            step="0.01"
                            placeholder="Opsional"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500">

                    </div>

                    <div class="rounded-2xl border border-cyan-500/20 bg-cyan-500/10 p-4">

                        <p class="text-xs text-cyan-100/70">
                            Preview Harga Jual
                        </p>

                        <p
                            class="mt-2 text-xl font-black text-cyan-300"
                            x-text="formatRupiah(mappingSellingPrice())">
                        </p>

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Status Mapping
                        </label>

                        <select
                            name="is_active"
                            x-model="mappingForm.is_active"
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

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeMapping()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-cyan-600 px-5 py-3.5 text-sm font-black">

                        Simpan Mapping

                    </button>

                </div>

            </form>

            <template
                x-if="
                    selectedSupplierProduct &&
                    selectedSupplierProduct.mapping?.exists
                ">

                <form
                    :action="mappingAction"
                    method="POST"
                    class="js-confirm-form border-t border-white/10 px-5 py-5 sm:px-7"
                    data-confirm-title="Hapus Mapping?"
                    data-confirm-text="Produk supplier tetap tersimpan, tetapi relasi ke produk website akan dihapus."
                    data-confirm-button="Ya, Hapus Mapping"
                    data-cancel-button="Batal"
                    data-confirm-icon="warning">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="w-full rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-black text-red-300">

                        Hapus Mapping

                    </button>

                </form>

            </template>

        </div>

    </div>

</section>

@endsection
