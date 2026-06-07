@extends('layouts.admin')

@section('content')

<section
    x-data="{
        addOpen: false,
        editOpen: false,
        editAction: '',

        editProduct: {
            game_id: '',
            sku: '',
            provider_sku: '',
            name: '',
            description: '',
            icon: '',
            badge: '',
            fulfillment_type: 'instant',
            sort_order: 0,
            is_featured: false,
            is_active: '1',
            cost_price: 0,
            selling_price: 0,
            original_price: '',
            price_is_active: true
        },

        openEditFromElement(element) {
            const data = element.dataset;

            this.editAction = data.action;

            this.editProduct = {
                game_id: String(data.gameId ?? ''),
                sku: data.sku ?? '',
                provider_sku: data.providerSku ?? '',
                name: data.name ?? '',
                description: data.description ?? '',
                icon: data.icon ?? '',
                badge: data.badge ?? '',
                fulfillment_type: data.fulfillmentType ?? 'instant',
                sort_order: Number(data.sortOrder ?? 0),
                is_featured: data.isFeatured === '1',
                is_active: data.isActive === '1' ? '1' : '0',
                cost_price: Number(data.costPrice ?? 0),
                selling_price: Number(data.sellingPrice ?? 0),
                original_price: data.originalPrice ?? '',
                price_is_active: data.priceIsActive === '1'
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
                Products
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola produk top up, SKU internal, SKU supplier, harga modal, harga jual, margin, dan status produk.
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

                ＋ Tambah Produk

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
    <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'label' => 'Total Products',
                'value' => $stats['total'],
                'icon' => '📦',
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
            [
                'label' => 'Without Supplier SKU',
                'value' => $stats['without_provider_sku'],
                'icon' => '⚠️',
                'class' => 'text-orange-400',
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
        action="{{ route('admin.products.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 lg:grid-cols-[minmax(0,1fr)_240px_180px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari produk, SKU, SKU supplier, atau nama game..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="game_id"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Game
            </option>

            @foreach ($games as $game)

                <option
                    value="{{ $game->id }}"
                    @selected((string) request('game_id') === (string) $game->id)>

                    {{ $game->name }}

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
            href="{{ route('admin.products.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <div class="overflow-x-auto">

            <table class="w-full min-w-300 text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Product
                        </th>

                        <th class="px-5 py-4">
                            Game
                        </th>

                        <th class="px-5 py-4">
                            SKU
                        </th>

                        <th class="px-5 py-4">
                            Supplier SKU
                        </th>

                        <th class="px-5 py-4 text-right">
                            Cost Price
                        </th>

                        <th class="px-5 py-4 text-right">
                            Selling Price
                        </th>

                        <th class="px-5 py-4 text-right">
                            Margin
                        </th>

                        <th class="px-5 py-4">
                            Status
                        </th>

                        <th class="px-5 py-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($products as $product)

                        @php
                            $price = $product->regularPrice;

                            $costPrice = (float) ($price?->cost_price ?? 0);
                            $sellingPrice = (float) ($price?->selling_price ?? 0);

                            $margin = max(
                                $sellingPrice - $costPrice,
                                0
                            );

                            $marginPercentage = $costPrice > 0
                                ? round(($margin / $costPrice) * 100, 1)
                                : 0;
                        @endphp

                        <tr class="transition hover:bg-white/5">

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-lg">
                                        {{ $product->icon ?: '💎' }}
                                    </div>

                                    <div class="min-w-0">

                                        <p class="max-w-55 truncate text-sm font-black text-white">
                                            {{ $product->name }}
                                        </p>

                                        <p class="mt-1 max-w-55 truncate text-xs text-gray-500">
                                            {{ $product->badge ?: 'Regular Product' }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-4">

                                <p class="max-w-45 truncate text-sm font-semibold text-gray-200">
                                    {{ $product->game?->name }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $product->game?->category?->name }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-1.5 text-xs font-bold text-violet-300">
                                    {{ $product->sku }}
                                </span>

                            </td>

                            <td class="px-5 py-4">

                                @if ($product->provider_sku)

                                    <span class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-1.5 text-xs font-bold text-cyan-300">
                                        {{ $product->provider_sku }}
                                    </span>

                                @else

                                    <span class="text-xs font-semibold text-orange-400">
                                        Belum diatur
                                    </span>

                                @endif

                            </td>

                            <td class="px-5 py-4 text-right">

                                <p class="text-sm font-semibold text-gray-300">
                                    Rp {{ number_format($costPrice, 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-4 text-right">

                                <p class="text-sm font-black text-green-400">
                                    Rp {{ number_format($sellingPrice, 0, ',', '.') }}
                                </p>

                                @if ($price?->original_price)

                                    <p class="mt-1 text-xs text-gray-500 line-through">
                                        Rp {{ number_format((float) $price->original_price, 0, ',', '.') }}
                                    </p>

                                @endif

                            </td>

                            <td class="px-5 py-4 text-right">

                                <p class="text-sm font-black text-cyan-400">
                                    Rp {{ number_format($margin, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ number_format($marginPercentage, 1, ',', '.') }}%
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1 text-[11px] font-bold
                                    {{ $product->is_active
                                        ? 'border-green-500/20 bg-green-500/10 text-green-400'
                                        : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                                    {{ $product->is_active ? 'Active' : 'Inactive' }}

                                </span>

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex justify-end gap-2">

                                    <button
                                        type="button"

                                        data-action="{{ route('admin.products.update', $product) }}"

                                        data-game-id="{{ $product->game_id }}"
                                        data-sku="{{ $product->sku }}"
                                        data-provider-sku="{{ $product->provider_sku }}"
                                        data-name="{{ $product->name }}"
                                        data-description="{{ $product->description }}"
                                        data-icon="{{ $product->icon }}"
                                        data-badge="{{ $product->badge }}"
                                        data-fulfillment-type="{{ $product->fulfillment_type }}"
                                        data-sort-order="{{ $product->sort_order }}"
                                        data-is-featured="{{ $product->is_featured ? '1' : '0' }}"
                                        data-is-active="{{ $product->is_active ? '1' : '0' }}"

                                        data-cost-price="{{ $costPrice }}"
                                        data-selling-price="{{ $sellingPrice }}"
                                        data-original-price="{{ $price?->original_price }}"
                                        data-price-is-active="{{ $price?->is_active ? '1' : '0' }}"

                                        @click="openEditFromElement($el)"

                                        class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                        Edit

                                    </button>

                                    <form
                                        action="{{ route('admin.products.toggle', $product) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                            Toggle

                                        </button>

                                    </form>

                                    <form
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk {{ $product->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="9"
                                class="px-5 py-14 text-center">

                                <div class="text-4xl">
                                    🔍
                                </div>

                                <h2 class="mt-4 text-xl font-black text-white">
                                    Produk Tidak Ditemukan
                                </h2>

                                <p class="mt-2 text-sm text-gray-400">
                                    Ubah filter pencarian atau tambahkan produk baru.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div>
        {{ $products->links() }}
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
            class="my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <h2 class="text-xl font-black sm:text-2xl">
                        Tambah Produk
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Tambahkan produk top up dan harga regular.
                    </p>

                </div>

                <button
                    type="button"
                    @click="addOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                action="{{ route('admin.products.store') }}"
                method="POST">

                @csrf

                <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                    {{-- Product Information --}}
                    <section class="space-y-4">

                        <h3 class="font-black text-white">
                            Informasi Produk
                        </h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Game *
                                </label>

                                <select
                                    name="game_id"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    <option value="">
                                        Pilih Game
                                    </option>

                                    @foreach ($games as $game)

                                        <option value="{{ $game->id }}">
                                            {{ $game->name }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Nama Produk *
                                </label>

                                <input
                                    name="name"
                                    type="text"
                                    required
                                    placeholder="Contoh: 86 Diamond"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    SKU Internal *
                                </label>

                                <input
                                    name="sku"
                                    type="text"
                                    required
                                    placeholder="Contoh: ML-86"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    SKU Supplier
                                </label>

                                <input
                                    name="provider_sku"
                                    type="text"
                                    placeholder="Contoh: ML86"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Icon Emoji
                                </label>

                                <input
                                    name="icon"
                                    type="text"
                                    value="💎"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Badge
                                </label>

                                <input
                                    name="badge"
                                    type="text"
                                    placeholder="Contoh: Popular"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            </div>

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Description
                            </label>

                            <textarea
                                name="description"
                                rows="3"
                                placeholder="Tulis deskripsi produk..."
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none"></textarea>

                        </div>

                    </section>

                    {{-- Price --}}
                    <section class="space-y-4 border-t border-white/10 pt-6">

                        <h3 class="font-black text-white">
                            Harga Regular
                        </h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Harga Modal *
                                </label>

                                <input
                                    name="cost_price"
                                    type="number"
                                    min="0"
                                    value="0"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Harga Jual *
                                </label>

                                <input
                                    name="selling_price"
                                    type="number"
                                    min="0"
                                    value="0"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Harga Coret
                                </label>

                                <input
                                    name="original_price"
                                    type="number"
                                    min="0"
                                    placeholder="Opsional"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            </div>

                        </div>

                        <input
                            name="price_is_active"
                            type="hidden"
                            value="0">

                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                            <input
                                name="price_is_active"
                                type="checkbox"
                                value="1"
                                checked
                                class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                            <span class="text-sm font-semibold text-gray-300">
                                Harga regular aktif
                            </span>

                        </label>

                    </section>

                    {{-- Settings --}}
                    <section class="space-y-4 border-t border-white/10 pt-6">

                        <h3 class="font-black text-white">
                            Pengaturan Produk
                        </h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Tipe Pemrosesan *
                                </label>

                                <select
                                    name="fulfillment_type"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    <option value="instant">
                                        Instant
                                    </option>

                                    <option value="manual">
                                        Manual
                                    </option>

                                </select>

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
                                    Status Produk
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

                        <input
                            name="is_featured"
                            type="hidden"
                            value="0">

                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                            <input
                                name="is_featured"
                                type="checkbox"
                                value="1"
                                class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                            <span class="text-sm font-semibold text-gray-300">
                                Featured Product
                            </span>

                        </label>

                    </section>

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

                        Simpan Produk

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
            class="my-auto w-full max-w-5xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <h2 class="text-xl font-black sm:text-2xl">
                        Edit Produk
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Perbarui produk top up dan harga regular.
                    </p>

                </div>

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

                <div class="max-h-[72vh] space-y-6 overflow-y-auto p-5 sm:p-7">

                    {{-- Product Information --}}
                    <section class="space-y-4">

                        <h3 class="font-black text-white">
                            Informasi Produk
                        </h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Game *
                                </label>

                                <select
                                    name="game_id"
                                    x-model="editProduct.game_id"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    <option value="">
                                        Pilih Game
                                    </option>

                                    @foreach ($games as $game)

                                        <option value="{{ $game->id }}">
                                            {{ $game->name }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Nama Produk *
                                </label>

                                <input
                                    name="name"
                                    x-model="editProduct.name"
                                    type="text"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    SKU Internal *
                                </label>

                                <input
                                    name="sku"
                                    x-model="editProduct.sku"
                                    type="text"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    SKU Supplier
                                </label>

                                <input
                                    name="provider_sku"
                                    x-model="editProduct.provider_sku"
                                    type="text"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm uppercase text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Icon Emoji
                                </label>

                                <input
                                    name="icon"
                                    x-model="editProduct.icon"
                                    type="text"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Badge
                                </label>

                                <input
                                    name="badge"
                                    x-model="editProduct.badge"
                                    type="text"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Description
                            </label>

                            <textarea
                                name="description"
                                x-model="editProduct.description"
                                rows="3"
                                class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none"></textarea>

                        </div>

                    </section>

                    {{-- Price --}}
                    <section class="space-y-4 border-t border-white/10 pt-6">

                        <h3 class="font-black text-white">
                            Harga Regular
                        </h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Harga Modal *
                                </label>

                                <input
                                    name="cost_price"
                                    x-model="editProduct.cost_price"
                                    type="number"
                                    min="0"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Harga Jual *
                                </label>

                                <input
                                    name="selling_price"
                                    x-model="editProduct.selling_price"
                                    type="number"
                                    min="0"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Harga Coret
                                </label>

                                <input
                                    name="original_price"
                                    x-model="editProduct.original_price"
                                    type="number"
                                    min="0"
                                    placeholder="Opsional"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                        </div>

                        <input
                            name="price_is_active"
                            type="hidden"
                            value="0">

                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                            <input
                                name="price_is_active"
                                x-model="editProduct.price_is_active"
                                type="checkbox"
                                value="1"
                                class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                            <span class="text-sm font-semibold text-gray-300">
                                Harga regular aktif
                            </span>

                        </label>

                    </section>

                    {{-- Settings --}}
                    <section class="space-y-4 border-t border-white/10 pt-6">

                        <h3 class="font-black text-white">
                            Pengaturan Produk
                        </h3>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Tipe Pemrosesan *
                                </label>

                                <select
                                    name="fulfillment_type"
                                    x-model="editProduct.fulfillment_type"
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                    <option value="instant">
                                        Instant
                                    </option>

                                    <option value="manual">
                                        Manual
                                    </option>

                                </select>

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Urutan Tampil *
                                </label>

                                <input
                                    name="sort_order"
                                    x-model="editProduct.sort_order"
                                    type="number"
                                    min="0"
                                    required
                                    class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            </div>

                            <div>

                                <label class="text-sm font-semibold text-gray-300">
                                    Status Produk
                                </label>

                                <select
                                    name="is_active"
                                    x-model="editProduct.is_active"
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

                        <input
                            name="is_featured"
                            type="hidden"
                            value="0">

                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">

                            <input
                                name="is_featured"
                                x-model="editProduct.is_featured"
                                type="checkbox"
                                value="1"
                                class="h-5 w-5 rounded border-white/20 bg-slate-950 text-violet-600">

                            <span class="text-sm font-semibold text-gray-300">
                                Featured Product
                            </span>

                        </label>

                    </section>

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
