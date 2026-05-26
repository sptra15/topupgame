@extends('layouts.admin')

@section('content')

<section class="space-y-8">

    {{-- Page Header --}}
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6">

        {{-- Left --}}
        <div>

            <div class="flex items-center gap-4 mb-4">

                <div
                    class="w-16 h-16 rounded-3xl bg-violet-600/20 flex items-center justify-center text-3xl">

                    📦

                </div>

                <div>

                    <h1 class="text-5xl font-black leading-tight">
                        Products
                    </h1>

                    <p class="text-gray-400 text-lg mt-2">
                        Kelola seluruh produk top up game.
                    </p>

                </div>

            </div>

        </div>

        {{-- Right --}}
        <div class="flex flex-wrap items-center gap-4">

            {{-- Import --}}
            <button
                class="px-6 py-4 rounded-2xl border border-white/10 hover:bg-white/5 transition">

                Import

            </button>

            {{-- Export --}}
            <button
                class="px-6 py-4 rounded-2xl bg-cyan-500 hover:bg-cyan-600 transition">

                Export

            </button>

            {{-- Create --}}
            <button
                onclick="openModal('createProductModal')"
                class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition">

                + Tambah Product

            </button>

        </div>

    </div>

    {{-- Statistics --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        @include('components.cards.statistic-card',[
            'title' => 'Total Products',
            'value' => '2.420',
            'growth' => '18',
            'icon' => '📦'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Active Products',
            'value' => '2.100',
            'growth' => '12',
            'icon' => '✅'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Out of Stock',
            'value' => '38',
            'growth' => '5',
            'icon' => '⚠️'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Monthly Revenue',
            'value' => 'Rp 480JT',
            'growth' => '34',
            'icon' => '💰'
        ])

    </div>

    {{-- Filters --}}
    <div
        class="bg-slate-900 border border-white/10 rounded-[40px] p-6">

        <div class="grid lg:grid-cols-4 gap-5">

            {{-- Search --}}
            @include('components.forms.input',[
                'label' => 'Search Product',
                'name' => 'search',
                'placeholder' => 'Cari product...'
            ])

            {{-- Game --}}
            <div>

                <label class="block mb-3 font-semibold">
                    Game
                </label>

                <select
                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4">

                    <option>Semua Game</option>
                    <option>Mobile Legends</option>
                    <option>Free Fire</option>
                    <option>PUBG Mobile</option>

                </select>

            </div>

            {{-- Category --}}
            <div>

                <label class="block mb-3 font-semibold">
                    Category
                </label>

                <select
                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4">

                    <option>Semua Category</option>
                    <option>Diamond</option>
                    <option>Voucher</option>
                    <option>Membership</option>

                </select>

            </div>

            {{-- Status --}}
            <div>

                <label class="block mb-3 font-semibold">
                    Status
                </label>

                <select
                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4">

                    <option>Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>

                </select>

            </div>

        </div>

    </div>

    {{-- Datatable --}}
    <x-tables.datatable
        title="Products Table"
        description="Daftar seluruh product top up game">

        {{-- Action Slot --}}
        <x-slot name="action">

            <div class="flex items-center gap-4">

                {{-- Refresh --}}
                <button
                    class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                    🔄

                </button>

                {{-- Filter --}}
                <button
                    class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                    ⚙️

                </button>

            </div>

        </x-slot>

        {{-- Head --}}
        <x-tables.datatable-head>

            <x-tables.datatable-th>
                Product
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Game
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Category
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Price
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Stock
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Status
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Actions
            </x-tables.datatable-th>

        </x-tables.datatable-head>

        {{-- Body --}}
        <x-tables.datatable-body>

            @for($i = 0; $i < 10; $i++)

            <x-tables.datatable-row>

                {{-- Product --}}
                <x-tables.datatable-td>

                    <div class="flex items-center gap-4">

                        <img
                            src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                            class="w-16 h-16 rounded-2xl object-cover">

                        <div>

                            <h3 class="font-bold text-lg">
                                Diamond 86
                            </h3>

                            <p class="text-sm text-gray-400">
                                SKU-ML-001
                            </p>

                        </div>

                    </div>

                </x-tables.datatable-td>

                {{-- Game --}}
                <x-tables.datatable-td>

                    Mobile Legends

                </x-tables.datatable-td>

                {{-- Category --}}
                <x-tables.datatable-td>

                    Diamond

                </x-tables.datatable-td>

                {{-- Price --}}
                <x-tables.datatable-td>

                    <span class="font-bold text-violet-400">
                        Rp 20.000
                    </span>

                </x-tables.datatable-td>

                {{-- Stock --}}
                <x-tables.datatable-td>

                    <span
                        class="px-4 py-2 rounded-xl bg-green-500/10 text-green-400">

                        Unlimited

                    </span>

                </x-tables.datatable-td>

                {{-- Status --}}
                <x-tables.datatable-td>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </x-tables.datatable-td>

                {{-- Actions --}}
                <x-tables.datatable-td>

                    <div class="flex items-center gap-3">

                        {{-- Quick Edit --}}
                        <button
                            class="px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-600 transition">

                            Edit

                        </button>

                        {{-- Dropdown Actions --}}
                        <x-dropdowns.dropdown id="productActionDropdown{{ $i }}">

                            {{-- Trigger --}}
                            <x-slot name="trigger">

                                <button
                                    onclick="toggleDropdown('productActionDropdown{{ $i }}')"
                                    class="dropdown-trigger w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10 transition">

                                    ⋮

                                </button>

                            </x-slot>

                            {{-- Dropdown Content --}}
                            <div class="p-3">

                                {{-- Edit --}}
                                <x-dropdowns.dropdown-item
                                    icon="✏️"
                                    title="Edit Product"
                                    description="Edit data product"/>

                                {{-- Duplicate --}}
                                <x-dropdowns.dropdown-item
                                    icon="📦"
                                    title="Duplicate Product"
                                    description="Salin product ini"/>

                                {{-- Divider --}}
                                <x-dropdowns.dropdown-divider/>

                                {{-- Delete --}}
                                <button
                                    onclick="openModal('deleteProductModal')"
                                    class="w-full text-left">

                                    <x-dropdowns.dropdown-item
                                        icon="🗑️"
                                        title="Delete Product"
                                        description="Hapus product permanen"/>

                                </button>

                            </div>

                        </x-dropdowns.dropdown>

                    </div>

                </x-tables.datatable-td>

            </x-tables.datatable-row>

            @endfor

        </x-tables.datatable-body>

    </x-tables.datatable>

</section>

{{-- Create Product Modal --}}
@include('components.modals.create-product-modal')

{{-- Delete Product Modal --}}
<x-modals.confirmation-modal
    id="deleteProductModal"
    title="Delete Product"
    message="Product akan dihapus permanen dari sistem."
    confirmText="Ya, Hapus"
    confirmColor="red"/>

@endsection