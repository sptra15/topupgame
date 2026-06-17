@extends('layouts.admin')

@section('content')

{{-- ============================================================
    MEMBERSHIP PLAN DATA FOR ALPINE.JS
============================================================ --}}
<script
    id="membershipPlanData"
    type="application/json">
    @json(
        $membershipPlanData,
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

        membershipPlans: JSON.parse(
            document
                .getElementById(
                    'membershipPlanData'
                )
                .textContent
        ),

        editAction: '',

        createPlan: {
            name: '',
            slug: '',
            description: '',
            price: '',
            duration_days: '',
            badge: '',
            benefits_text: '',
            is_featured: '0',
            is_active: '1',
            sort_order: 0
        },

        editPlan: {
            name: '',
            slug: '',
            description: '',
            price: '',
            duration_days: '',
            badge: '',
            benefits_text: '',
            is_featured: '0',
            is_active: '1',
            sort_order: 0
        },

        slugify(value) {
            return String(
                value ?? ''
            )
                .toLowerCase()
                .trim()
                .replace(
                    /[^a-z0-9]+/g,
                    '-'
                )
                .replace(
                    /^-+|-+$/g,
                    ''
                );
        },

        resetCreate() {
            this.createPlan = {
                name: '',
                slug: '',
                description: '',
                price: '',
                duration_days: '',
                badge: '',
                benefits_text: '',
                is_featured: '0',
                is_active: '1',
                sort_order: 0
            };
        },

        openCreate() {
            this.resetCreate();

            this.addOpen =
                true;
        },

        closeCreate() {
            this.addOpen =
                false;

            this.resetCreate();
        },

        generateCreateSlug() {
            this.createPlan.slug =
                this.slugify(
                    this.createPlan.name
                );
        },

        generateEditSlug() {
            this.editPlan.slug =
                this.slugify(
                    this.editPlan.name
                );
        },

        openEdit(id) {
            const membershipPlan =
                this.membershipPlans[id];

            if (! membershipPlan) {
                showSweetAlert(
                    'error',
                    'Data Tidak Ditemukan',
                    'Paket membership tidak ditemukan.'
                );

                return;
            }

            this.editAction =
                membershipPlan.update_url;

            this.editPlan = {
                name:
                    membershipPlan.name
                    ?? '',

                slug:
                    membershipPlan.slug
                    ?? '',

                description:
                    membershipPlan.description
                    ?? '',

                price:
                    membershipPlan.price
                    ?? '',

                duration_days:
                    membershipPlan.duration_days
                    ?? '',

                badge:
                    membershipPlan.badge
                    ?? '',

                benefits_text:
                    membershipPlan.benefits_text
                    ?? '',

                is_featured:
                    String(
                        membershipPlan.is_featured
                        ?? '0'
                    ),

                is_active:
                    String(
                        membershipPlan.is_active
                        ?? '1'
                    ),

                sort_order:
                    Number(
                        membershipPlan.sort_order
                        ?? 0
                    )
            };

            this.editOpen =
                true;
        },

        closeEdit() {
            this.editOpen =
                false;

            this.editAction =
                '';
        },

        formatRupiah(value) {
            return new Intl.NumberFormat(
                'id-ID',
                {
                    style:
                        'currency',

                    currency:
                        'IDR',

                    minimumFractionDigits:
                        0
                }
            )
                .format(
                    Number(
                        value
                        ?? 0
                    )
                );
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Membership Management
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Paket Membership
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola harga, durasi, benefit, badge, urutan tampilan, dan status
                paket membership yang dibeli customer melalui Midtrans.
            </p>

        </div>

        @can('membership-plans.create')

            <button
                type="button"
                @click="openCreate()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                ＋ Tambah Paket Membership

            </button>

        @endcan

    </div>

    {{-- =========================================================
        INFORMATION NOTICE
    ========================================================== --}}
    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

        <div class="flex items-start gap-3">

            <div class="text-xl">
                ℹ️
            </div>

            <div>

                <h2 class="font-black text-cyan-200">
                    Pembelian Membership Otomatis
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-cyan-100/70">
                    Paket aktif akan tampil pada dashboard customer. Setelah pembayaran
                    Midtrans berhasil diverifikasi melalui webhook, membership customer
                    akan aktif otomatis sesuai durasi paket.
                </p>

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-5">

        @foreach ([
            [
                'label' =>
                    'Total Paket',

                'value' =>
                    $stats['total'],

                'icon' =>
                    '💎',

                'class' =>
                    'text-violet-400',
            ],
            [
                'label' =>
                    'Paket Aktif',

                'value' =>
                    $stats['active'],

                'icon' =>
                    '✅',

                'class' =>
                    'text-green-400',
            ],
            [
                'label' =>
                    'Paket Nonaktif',

                'value' =>
                    $stats['inactive'],

                'icon' =>
                    '🚫',

                'class' =>
                    'text-gray-400',
            ],
            [
                'label' =>
                    'Paket Unggulan',

                'value' =>
                    $stats['featured'],

                'icon' =>
                    '⭐',

                'class' =>
                    'text-yellow-400',
            ],
            [
                'label' =>
                    'Total Order',

                'value' =>
                    $stats['orders'],

                'icon' =>
                    '🧾',

                'class' =>
                    'text-cyan-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="flex items-start justify-between gap-3">

                    <div class="text-2xl">
                        {{ $stat['icon'] }}
                    </div>

                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-600">
                        Live Data
                    </span>

                </div>

                <p class="mt-4 text-sm text-gray-400">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 text-3xl font-black {{ $stat['class'] }}">
                    {{ number_format(
                        $stat['value'],
                        0,
                        ',',
                        '.'
                    ) }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('admin.membership-plans.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_190px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari nama, slug, badge, atau deskripsi..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="status"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Status
            </option>

            <option
                value="active"
                @selected(
                    request('status')
                    ===
                    'active'
                )>

                Aktif

            </option>

            <option
                value="inactive"
                @selected(
                    request('status')
                    ===
                    'inactive'
                )>

                Nonaktif

            </option>

        </select>

        <select
            name="featured"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Tipe Paket
            </option>

            <option
                value="yes"
                @selected(
                    request('featured')
                    ===
                    'yes'
                )>

                Paket Unggulan

            </option>

            <option
                value="no"
                @selected(
                    request('featured')
                    ===
                    'no'
                )>

                Paket Reguler

            </option>

        </select>

        <button
            type="submit"
            class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-700">

            🔍 Filter

        </button>

        <a
            href="{{ route('admin.membership-plans.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        MEMBERSHIP PLAN TABLE
    ========================================================== --}}
    <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Daftar Paket Membership
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Paket nonaktif tetap tersimpan tetapi tidak ditampilkan pada halaman pembelian customer.
            </p>

        </header>

        <div class="responsive-scroll">

            <table class="w-full min-w-[1450px] text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Paket
                        </th>

                        <th class="px-5 py-4">
                            Harga
                        </th>

                        <th class="px-5 py-4">
                            Durasi
                        </th>

                        <th class="px-5 py-4">
                            Benefit
                        </th>

                        <th class="px-5 py-4">
                            Urutan
                        </th>

                        <th class="px-5 py-4">
                            Total Order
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

                    @forelse ($membershipPlans as $membershipPlan)

                        <tr class="transition hover:bg-white/5">

                            {{-- =================================
                                PACKAGE NAME
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex items-start gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-violet-500/20 bg-violet-500/10 text-lg">

                                        💎

                                    </div>

                                    <div class="min-w-0">

                                        <div class="flex flex-wrap items-center gap-2">

                                            <p class="max-w-[240px] truncate text-sm font-black text-white">

                                                {{ $membershipPlan->name }}

                                            </p>

                                            @if ($membershipPlan->is_featured)

                                                <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2.5 py-1 text-[10px] font-black text-yellow-300">

                                                    ⭐ UNGGULAN

                                                </span>

                                            @endif

                                        </div>

                                        <p class="mt-1 max-w-[280px] truncate text-xs font-semibold text-violet-300">

                                            {{ $membershipPlan->slug }}

                                        </p>

                                        @if ($membershipPlan->badge)

                                            <p class="mt-1 max-w-[280px] truncate text-xs text-gray-500">

                                                Badge:
                                                {{ $membershipPlan->badge }}

                                            </p>

                                        @endif

                                    </div>

                                </div>

                            </td>

                            {{-- =================================
                                PRICE
                            ================================== --}}
                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-green-400">

                                    {{ $membershipPlan->priceLabel() }}

                                </p>

                            </td>

                            {{-- =================================
                                DURATION
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1.5 text-xs font-black text-cyan-300">

                                    {{ $membershipPlan->durationLabel() }}

                                </span>

                            </td>

                            {{-- =================================
                                BENEFITS
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div class="space-y-1">

                                    @forelse (
                                        collect(
                                            $membershipPlan->benefits
                                            ?? []
                                        )
                                            ->take(
                                                3
                                            )
                                        as $benefit
                                    )

                                        <p class="max-w-[290px] truncate text-xs text-gray-400">

                                            ✓ {{ $benefit }}

                                        </p>

                                    @empty

                                        <p class="text-xs text-gray-600">
                                            Belum ada benefit
                                        </p>

                                    @endforelse

                                    @if (
                                        collect(
                                            $membershipPlan->benefits
                                            ?? []
                                        )
                                            ->count()
                                        >
                                        3
                                    )

                                        <p class="text-xs font-bold text-violet-300">

                                            +
                                            {{ collect(
                                                $membershipPlan->benefits
                                                ?? []
                                            )
                                                ->count()
                                                -
                                                3 }}
                                            benefit lainnya

                                        </p>

                                    @endif

                                </div>

                            </td>

                            {{-- =================================
                                SORT ORDER
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-black text-gray-300">

                                    {{ $membershipPlan->sort_order }}

                                </span>

                            </td>

                            {{-- =================================
                                ORDER COUNT
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="rounded-xl border border-blue-500/20 bg-blue-500/10 px-3 py-2 text-xs font-black text-blue-300">

                                    {{ number_format(
                                        $membershipPlan->orders_count,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                    order

                                </span>

                            </td>

                            {{-- =================================
                                STATUS
                            ================================== --}}
                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1.5 text-[11px] font-black {{ $membershipPlan->is_active
                                    ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                    : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                                    {{ $membershipPlan->is_active
                                        ? 'ACTIVE'
                                        : 'INACTIVE' }}

                                </span>

                            </td>

                            {{-- =================================
                                ACTIONS
                            ================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end gap-2">

                                    @can('membership-plans.update')

                                        <button
                                            type="button"
                                            @click="openEdit(
                                                {{ $membershipPlan->id }}
                                            )"
                                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                            Edit

                                        </button>

                                    @endcan

                                    @can('membership-plans.toggle')

                                        <form
                                            action="{{ route(
                                                'admin.membership-plans.toggle',
                                                $membershipPlan
                                            ) }}"
                                            method="POST"
                                            class="js-confirm-form"
                                            data-confirm-title="Ubah Status Paket?"
                                            data-confirm-text="Status paket {{ $membershipPlan->name }} akan diperbarui."
                                            data-confirm-button="Ya, Ubah Status"
                                            data-cancel-button="Batal"
                                            data-confirm-icon="question">

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                                                Toggle

                                            </button>

                                        </form>

                                    @endcan

                                    @can('membership-plans.delete')

                                        <form
                                            action="{{ route(
                                                'admin.membership-plans.destroy',
                                                $membershipPlan
                                            ) }}"
                                            method="POST"
                                            class="js-confirm-form"
                                            data-confirm-title="Hapus Paket Membership?"
                                            data-confirm-text="Paket {{ $membershipPlan->name }} akan dihapus permanen jika belum memiliki histori order."
                                            data-confirm-button="Ya, Hapus Paket"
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
                                colspan="8"
                                class="px-5 py-12 text-center">

                                <div class="text-4xl">
                                    💎
                                </div>

                                <h3 class="mt-4 text-lg font-black text-white">
                                    Paket Membership Belum Tersedia
                                </h3>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                                    Tambahkan paket membership pertama melalui tombol Tambah Paket Membership.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </article>

    {{-- =========================================================
        PAGINATION
    ========================================================== --}}
    <div>
        {{ $membershipPlans->links() }}
    </div>

    {{-- =========================================================
        ADD MEMBERSHIP PLAN MODAL
    ========================================================== --}}
    <div
        x-show="addOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <section
            @click.outside="closeCreate()"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- =================================================
                MODAL HEADER
            ================================================== --}}
            <header class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Create Package
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Tambah Paket Membership
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeCreate()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-gray-300 transition hover:bg-white/10 hover:text-white">

                    ✕

                </button>

            </header>

            {{-- =================================================
                CREATE FORM
            ================================================== --}}
            <form
                action="{{ route('admin.membership-plans.store') }}"
                method="POST">

                @csrf

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- =========================================
                        NAME AND SLUG
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Nama Paket *
                            </label>

                            <input
                                name="name"
                                x-model="createPlan.name"
                                type="text"
                                required
                                placeholder="Contoh: Member 90 Hari"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                        </div>

                        <div>

                            <div class="flex items-center justify-between gap-3">

                                <label class="text-sm font-semibold text-gray-300">
                                    Slug
                                </label>

                                <button
                                    type="button"
                                    @click="generateCreateSlug()"
                                    class="text-xs font-black text-violet-300 transition hover:text-violet-200">

                                    Buat Otomatis

                                </button>

                            </div>

                            <input
                                name="slug"
                                x-model="createPlan.slug"
                                type="text"
                                placeholder="member-90-hari"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            <p class="mt-2 text-xs leading-relaxed text-gray-500">
                                Kosongkan jika ingin dibuat otomatis dari nama paket.
                            </p>

                        </div>

                    </div>

                    {{-- =========================================
                        DESCRIPTION
                    ========================================== --}}
                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            x-model="createPlan.description"
                            rows="3"
                            placeholder="Jelaskan benefit utama paket membership..."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none"></textarea>

                    </div>

                    {{-- =========================================
                        PRICE AND DURATION
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Harga Membership *
                            </label>

                            <input
                                name="price"
                                x-model="createPlan.price"
                                type="number"
                                min="1"
                                step="1"
                                required
                                placeholder="25000"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            <p
                                x-show="createPlan.price"
                                x-text="formatRupiah(
                                    createPlan.price
                                )"
                                class="mt-2 text-xs font-black text-green-400">
                            </p>

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Durasi Membership *
                            </label>

                            <input
                                name="duration_days"
                                x-model="createPlan.duration_days"
                                type="number"
                                min="1"
                                max="3650"
                                required
                                placeholder="30"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                            <p class="mt-2 text-xs text-gray-500">
                                Isi dalam satuan hari.
                            </p>

                        </div>

                    </div>

                    {{-- =========================================
                        BADGE AND SORT ORDER
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Badge Paket
                            </label>

                            <input
                                name="badge"
                                x-model="createPlan.badge"
                                type="text"
                                maxlength="60"
                                placeholder="Contoh: Paling Populer"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Urutan Tampilan *
                            </label>

                            <input
                                name="sort_order"
                                x-model="createPlan.sort_order"
                                type="number"
                                min="0"
                                max="9999"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <p class="mt-2 text-xs text-gray-500">
                                Angka kecil akan tampil lebih dahulu.
                            </p>

                        </div>

                    </div>

                    {{-- =========================================
                        BENEFITS
                    ========================================== --}}
                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Benefit Membership
                        </label>

                        <textarea
                            name="benefits_text"
                            x-model="createPlan.benefits_text"
                            rows="6"
                            placeholder="Harga khusus member&#10;Voucher eksklusif member&#10;Promo campaign pilihan"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none"></textarea>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Tulis satu benefit pada setiap baris. Data akan disimpan sebagai JSON.
                        </p>

                    </div>

                    {{-- =========================================
                        FEATURED AND ACTIVE STATUS
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Tipe Paket *
                            </label>

                            <select
                                name="is_featured"
                                x-model="createPlan.is_featured"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                <option value="0">
                                    Paket Reguler
                                </option>

                                <option value="1">
                                    Paket Unggulan
                                </option>

                            </select>

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Status Paket *
                            </label>

                            <select
                                name="is_active"
                                x-model="createPlan.is_active"
                                required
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

                </div>

                {{-- =============================================
                    CREATE MODAL FOOTER
                ============================================== --}}
                <footer class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeCreate()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                        Simpan Paket

                    </button>

                </footer>

            </form>

        </section>

    </div>

    {{-- =========================================================
        EDIT MEMBERSHIP PLAN MODAL
    ========================================================== --}}
    <div
        x-show="editOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <section
            @click.outside="closeEdit()"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            {{-- =================================================
                MODAL HEADER
            ================================================== --}}
            <header class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-black uppercase tracking-widest text-violet-400">
                        Update Package
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Edit Paket Membership
                    </h2>

                </div>

                <button
                    type="button"
                    @click="closeEdit()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5 text-gray-300 transition hover:bg-white/10 hover:text-white">

                    ✕

                </button>

            </header>

            {{-- =================================================
                EDIT FORM
            ================================================== --}}
            <form
                :action="editAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    {{-- =========================================
                        NAME AND SLUG
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Nama Paket *
                            </label>

                            <input
                                name="name"
                                x-model="editPlan.name"
                                type="text"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                        </div>

                        <div>

                            <div class="flex items-center justify-between gap-3">

                                <label class="text-sm font-semibold text-gray-300">
                                    Slug
                                </label>

                                <button
                                    type="button"
                                    @click="generateEditSlug()"
                                    class="text-xs font-black text-violet-300 transition hover:text-violet-200">

                                    Buat Ulang Otomatis

                                </button>

                            </div>

                            <input
                                name="slug"
                                x-model="editPlan.slug"
                                type="text"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                        </div>

                    </div>

                    {{-- =========================================
                        DESCRIPTION
                    ========================================== --}}
                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            x-model="editPlan.description"
                            rows="3"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none"></textarea>

                    </div>

                    {{-- =========================================
                        PRICE AND DURATION
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Harga Membership *
                            </label>

                            <input
                                name="price"
                                x-model="editPlan.price"
                                type="number"
                                min="1"
                                step="1"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <p
                                x-show="editPlan.price"
                                x-text="formatRupiah(
                                    editPlan.price
                                )"
                                class="mt-2 text-xs font-black text-green-400">
                            </p>

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Durasi Membership *
                            </label>

                            <input
                                name="duration_days"
                                x-model="editPlan.duration_days"
                                type="number"
                                min="1"
                                max="3650"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                            <p class="mt-2 text-xs text-gray-500">
                                Isi dalam satuan hari.
                            </p>

                        </div>

                    </div>

                    {{-- =========================================
                        BADGE AND SORT ORDER
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Badge Paket
                            </label>

                            <input
                                name="badge"
                                x-model="editPlan.badge"
                                type="text"
                                maxlength="60"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Urutan Tampilan *
                            </label>

                            <input
                                name="sort_order"
                                x-model="editPlan.sort_order"
                                type="number"
                                min="0"
                                max="9999"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                        </div>

                    </div>

                    {{-- =========================================
                        BENEFITS
                    ========================================== --}}
                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Benefit Membership
                        </label>

                        <textarea
                            name="benefits_text"
                            x-model="editPlan.benefits_text"
                            rows="6"
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none"></textarea>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Tulis satu benefit pada setiap baris.
                        </p>

                    </div>

                    {{-- =========================================
                        FEATURED AND ACTIVE STATUS
                    ========================================== --}}
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Tipe Paket *
                            </label>

                            <select
                                name="is_featured"
                                x-model="editPlan.is_featured"
                                required
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white focus:border-violet-500 focus:outline-none">

                                <option value="0">
                                    Paket Reguler
                                </option>

                                <option value="1">
                                    Paket Unggulan
                                </option>

                            </select>

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-300">
                                Status Paket *
                            </label>

                            <select
                                name="is_active"
                                x-model="editPlan.is_active"
                                required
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

                </div>

                {{-- =============================================
                    EDIT MODAL FOOTER
                ============================================== --}}
                <footer class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeEdit()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                        Simpan Perubahan

                    </button>

                </footer>

            </form>

        </section>

    </div>

</section>

@endsection
