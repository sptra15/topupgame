@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SAMPLE PROMOS — UI PREVIEW ONLY
    |--------------------------------------------------------------------------
    |
    | Data berikut masih dummy untuk tahap UI/UX.
    | Pada tahap backend, data akan berasal dari database.
    |
    */

    $promos = [
        [
            'id' => 1,
            'code' => 'MLBB20',
            'title' => 'Diskon 20% Mobile Legends',
            'slug' => 'diskon-20-mobile-legends',
            'description' => 'Promo khusus top up Mobile Legends dengan potongan hingga 20%.',
            'type' => 'percentage',
            'typeLabel' => 'Percentage Discount',
            'discountValue' => 20,
            'maxDiscount' => 25000,
            'minimumTransaction' => 50000,
            'quota' => 500,
            'used' => 218,
            'target' => 'Mobile Legends',
            'targetKey' => 'mobile-legends',
            'status' => 'active',
            'startDate' => '28 Mei 2026',
            'endDate' => '5 Juni 2026',
            'bannerGradient' => 'from-violet-600 via-indigo-800 to-slate-950',
            'icon' => '⚔️',
            'createdAt' => '28 Mei 2026, 10:00 WIB',
            'updatedAt' => '28 Mei 2026, 14:20 WIB',
        ],
        [
            'id' => 2,
            'code' => 'FFCASH30',
            'title' => 'Cashback Free Fire 30%',
            'slug' => 'cashback-free-fire-30',
            'description' => 'Cashback spesial untuk semua produk Free Fire.',
            'type' => 'percentage',
            'typeLabel' => 'Percentage Discount',
            'discountValue' => 30,
            'maxDiscount' => 30000,
            'minimumTransaction' => 75000,
            'quota' => 300,
            'used' => 142,
            'target' => 'Free Fire',
            'targetKey' => 'free-fire',
            'status' => 'active',
            'startDate' => '28 Mei 2026',
            'endDate' => '7 Juni 2026',
            'bannerGradient' => 'from-red-600 via-orange-800 to-slate-950',
            'icon' => '🔥',
            'createdAt' => '28 Mei 2026, 09:20 WIB',
            'updatedAt' => '28 Mei 2026, 13:12 WIB',
        ],
        [
            'id' => 3,
            'code' => 'MEMBER10K',
            'title' => 'Bonus Member Rp 10.000',
            'slug' => 'bonus-member-10000',
            'description' => 'Voucher nominal khusus untuk pelanggan member.',
            'type' => 'fixed',
            'typeLabel' => 'Fixed Discount',
            'discountValue' => 10000,
            'maxDiscount' => 10000,
            'minimumTransaction' => 50000,
            'quota' => 1000,
            'used' => 486,
            'target' => 'Member Only',
            'targetKey' => 'member',
            'status' => 'active',
            'startDate' => '25 Mei 2026',
            'endDate' => '30 Juni 2026',
            'bannerGradient' => 'from-yellow-500 via-amber-700 to-slate-950',
            'icon' => '⭐',
            'createdAt' => '25 Mei 2026, 11:00 WIB',
            'updatedAt' => '28 Mei 2026, 12:42 WIB',
        ],
        [
            'id' => 4,
            'code' => 'MIDNIGHT',
            'title' => 'Promo Midnight',
            'slug' => 'promo-midnight',
            'description' => 'Diskon khusus pembelian pada jam 00:00 sampai 03:00.',
            'type' => 'percentage',
            'typeLabel' => 'Percentage Discount',
            'discountValue' => 15,
            'maxDiscount' => 15000,
            'minimumTransaction' => 40000,
            'quota' => 250,
            'used' => 0,
            'target' => 'All Games',
            'targetKey' => 'all',
            'status' => 'scheduled',
            'startDate' => '1 Juni 2026',
            'endDate' => '10 Juni 2026',
            'bannerGradient' => 'from-blue-600 via-violet-800 to-slate-950',
            'icon' => '🌙',
            'createdAt' => '27 Mei 2026, 23:10 WIB',
            'updatedAt' => '27 Mei 2026, 23:10 WIB',
        ],
        [
            'id' => 5,
            'code' => 'PUBGUC5K',
            'title' => 'Voucher PUBG Mobile Rp 5.000',
            'slug' => 'voucher-pubg-mobile-5000',
            'description' => 'Potongan langsung untuk pembelian UC PUBG Mobile.',
            'type' => 'fixed',
            'typeLabel' => 'Fixed Discount',
            'discountValue' => 5000,
            'maxDiscount' => 5000,
            'minimumTransaction' => 30000,
            'quota' => 200,
            'used' => 200,
            'target' => 'PUBG Mobile',
            'targetKey' => 'pubg-mobile',
            'status' => 'expired',
            'startDate' => '1 Mei 2026',
            'endDate' => '20 Mei 2026',
            'bannerGradient' => 'from-yellow-600 via-orange-800 to-slate-950',
            'icon' => '🎯',
            'createdAt' => '1 Mei 2026, 08:00 WIB',
            'updatedAt' => '20 Mei 2026, 23:59 WIB',
        ],
        [
            'id' => 6,
            'code' => 'VALORANT12',
            'title' => 'Diskon Valorant 12%',
            'slug' => 'diskon-valorant-12',
            'description' => 'Diskon pembelian Valorant Points untuk semua user.',
            'type' => 'percentage',
            'typeLabel' => 'Percentage Discount',
            'discountValue' => 12,
            'maxDiscount' => 18000,
            'minimumTransaction' => 60000,
            'quota' => 350,
            'used' => 74,
            'target' => 'Valorant',
            'targetKey' => 'valorant',
            'status' => 'active',
            'startDate' => '26 Mei 2026',
            'endDate' => '8 Juni 2026',
            'bannerGradient' => 'from-cyan-600 via-blue-800 to-slate-950',
            'icon' => '⚡',
            'createdAt' => '26 Mei 2026, 09:12 WIB',
            'updatedAt' => '28 Mei 2026, 10:45 WIB',
        ],
    ];
@endphp

<section
    x-data="{
        promos: @js($promos),

        search: '',
        status: 'all',
        type: 'all',
        target: 'all',

        selectedPromo: null,

        newPromo: {
            code: '',
            title: '',
            slug: '',
            description: '',
            type: 'percentage',
            typeLabel: 'Percentage Discount',
            discountValue: '',
            maxDiscount: '',
            minimumTransaction: '',
            quota: '',
            target: '',
            targetKey: '',
            status: 'active',
            startDate: '',
            endDate: '',
            icon: '🎁',
            bannerGradient: 'from-violet-600 via-indigo-800 to-slate-950'
        },

        editPromo: {
            id: null,
            code: '',
            title: '',
            slug: '',
            description: '',
            type: 'percentage',
            typeLabel: 'Percentage Discount',
            discountValue: '',
            maxDiscount: '',
            minimumTransaction: '',
            quota: '',
            target: '',
            targetKey: '',
            status: 'active',
            startDate: '',
            endDate: '',
            icon: '🎁',
            bannerGradient: ''
        },

        formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(Number(value) || 0);
        },

        formatNumber(value) {
            return new Intl.NumberFormat('id-ID').format(Number(value) || 0);
        },

        slugify(value) {
            return String(value)
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        autoFillSlug() {
            this.newPromo.slug = this.slugify(this.newPromo.title);
        },

        matches(promo) {
            const keyword = this.search.trim().toLowerCase();

            const matchesSearch =
                keyword === '' ||
                promo.code.toLowerCase().includes(keyword) ||
                promo.title.toLowerCase().includes(keyword) ||
                promo.description.toLowerCase().includes(keyword) ||
                promo.target.toLowerCase().includes(keyword);

            const matchesStatus =
                this.status === 'all' ||
                promo.status === this.status;

            const matchesType =
                this.type === 'all' ||
                promo.type === this.type;

            const matchesTarget =
                this.target === 'all' ||
                promo.targetKey === this.target;

            return (
                matchesSearch &&
                matchesStatus &&
                matchesType &&
                matchesTarget
            );
        },

        visibleCount() {
            return this.promos.filter((promo) => {
                return this.matches(promo);
            }).length;
        },

        resetFilter() {
            this.search = '';
            this.status = 'all';
            this.type = 'all';
            this.target = 'all';

            showToast('info', 'Filter promo berhasil direset.');
        },

        statusLabel(status) {
            const labels = {
                active: 'Active',
                scheduled: 'Scheduled',
                expired: 'Expired',
                inactive: 'Inactive'
            };

            return labels[status] ?? status;
        },

        statusClass(status) {
            const classes = {
                active: 'border-green-500/20 bg-green-500/10 text-green-400',
                scheduled: 'border-blue-500/20 bg-blue-500/10 text-blue-400',
                expired: 'border-gray-500/20 bg-gray-500/10 text-gray-400',
                inactive: 'border-red-500/20 bg-red-500/10 text-red-400'
            };

            return classes[status] ?? classes.inactive;
        },

        typeLabel(type) {
            const labels = {
                percentage: 'Percentage Discount',
                fixed: 'Fixed Discount'
            };

            return labels[type] ?? type;
        },

        typeClass(type) {
            const classes = {
                percentage: 'border-violet-500/20 bg-violet-500/10 text-violet-300',
                fixed: 'border-cyan-500/20 bg-cyan-500/10 text-cyan-300'
            };

            return classes[type] ?? classes.percentage;
        },

        usagePercentage(promo) {
            if (Number(promo.quota) === 0) {
                return 0;
            }

            return Math.min(
                Math.round((Number(promo.used) / Number(promo.quota)) * 100),
                100
            );
        },

        discountText(promo) {
            if (promo.type === 'percentage') {
                return `${promo.discountValue}%`;
            }

            return this.formatRupiah(promo.discountValue);
        },

        maxDiscountText(promo) {
            if (promo.type === 'percentage') {
                return `Max ${this.formatRupiah(promo.maxDiscount)}`;
            }

            return 'Fixed Discount';
        },

        setNewType(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.newPromo.type = event.target.value;
            this.newPromo.typeLabel = option.dataset.label ?? '';
        },

        setEditType(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.editPromo.type = event.target.value;
            this.editPromo.typeLabel = option.dataset.label ?? '';
        },

        setNewTarget(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.newPromo.targetKey = event.target.value;
            this.newPromo.target = option.dataset.label ?? '';
        },

        setEditTarget(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.editPromo.targetKey = event.target.value;
            this.editPromo.target = option.dataset.label ?? '';
        },

        openAddModal() {
            this.newPromo = {
                code: '',
                title: '',
                slug: '',
                description: '',
                type: 'percentage',
                typeLabel: 'Percentage Discount',
                discountValue: '',
                maxDiscount: '',
                minimumTransaction: '',
                quota: '',
                target: '',
                targetKey: '',
                status: 'active',
                startDate: '',
                endDate: '',
                icon: '🎁',
                bannerGradient: 'from-violet-600 via-indigo-800 to-slate-950'
            };

            openModal('addPromoModal');
        },

        createPromo() {
            if (
                this.newPromo.code.trim() === '' ||
                this.newPromo.title.trim() === '' ||
                this.newPromo.slug.trim() === '' ||
                this.newPromo.targetKey === ''
            ) {
                showToast(
                    'warning',
                    'Lengkapi kode, judul, slug, dan target promo.'
                );

                return;
            }

            if (
                Number(this.newPromo.discountValue) <= 0 ||
                Number(this.newPromo.minimumTransaction) < 0 ||
                Number(this.newPromo.quota) <= 0
            ) {
                showToast(
                    'warning',
                    'Diskon, minimum transaksi, dan kuota belum valid.'
                );

                return;
            }

            const code = this.newPromo.code.trim().toUpperCase();

            const codeExists = this.promos.some((promo) => {
                return promo.code === code;
            });

            if (codeExists) {
                showToast(
                    'warning',
                    'Kode promo sudah digunakan.'
                );

                return;
            }

            const slug = this.slugify(this.newPromo.slug);

            const slugExists = this.promos.some((promo) => {
                return promo.slug === slug;
            });

            if (slugExists) {
                showToast(
                    'warning',
                    'Slug promo sudah digunakan.'
                );

                return;
            }

            const createdPromo = {
                id: Date.now(),
                code,
                title: this.newPromo.title.trim(),
                slug,
                description:
                    this.newPromo.description.trim() ||
                    'Promo baru belum memiliki deskripsi.',
                type: this.newPromo.type,
                typeLabel: this.typeLabel(this.newPromo.type),
                discountValue: Number(this.newPromo.discountValue),
                maxDiscount:
                    Number(this.newPromo.maxDiscount) ||
                    Number(this.newPromo.discountValue),
                minimumTransaction:
                    Number(this.newPromo.minimumTransaction) || 0,
                quota: Number(this.newPromo.quota),
                used: 0,
                target: this.newPromo.target,
                targetKey: this.newPromo.targetKey,
                status: this.newPromo.status,
                startDate: this.newPromo.startDate || 'Hari ini',
                endDate: this.newPromo.endDate || 'Belum ditentukan',
                bannerGradient: this.newPromo.bannerGradient,
                icon: this.newPromo.icon.trim() || '🎁',
                createdAt: 'Baru saja',
                updatedAt: 'Baru saja'
            };

            this.promos.unshift(createdPromo);

            closeModal('addPromoModal');

            showToast(
                'success',
                `Promo ${createdPromo.title} berhasil ditambahkan sebagai preview UI.`
            );
        },

        openDetail(promo) {
            this.selectedPromo = promo;

            openModal('promoDetailModal');
        },

        openEdit(promo) {
            this.selectedPromo = promo;

            this.editPromo = {
                id: promo.id,
                code: promo.code,
                title: promo.title,
                slug: promo.slug,
                description: promo.description,
                type: promo.type,
                typeLabel: promo.typeLabel,
                discountValue: promo.discountValue,
                maxDiscount: promo.maxDiscount,
                minimumTransaction: promo.minimumTransaction,
                quota: promo.quota,
                target: promo.target,
                targetKey: promo.targetKey,
                status: promo.status,
                startDate: promo.startDate,
                endDate: promo.endDate,
                icon: promo.icon,
                bannerGradient: promo.bannerGradient
            };

            openModal('editPromoModal');
        },

        saveEdit() {
            const promo = this.promos.find((item) => {
                return item.id === this.editPromo.id;
            });

            if (!promo) {
                return;
            }

            if (
                this.editPromo.code.trim() === '' ||
                this.editPromo.title.trim() === '' ||
                this.editPromo.slug.trim() === '' ||
                this.editPromo.targetKey === ''
            ) {
                showToast(
                    'warning',
                    'Lengkapi kode, judul, slug, dan target promo.'
                );

                return;
            }

            if (
                Number(this.editPromo.discountValue) <= 0 ||
                Number(this.editPromo.quota) <= 0
            ) {
                showToast(
                    'warning',
                    'Diskon dan kuota promo harus lebih dari nol.'
                );

                return;
            }

            const normalizedCode =
                this.editPromo.code.trim().toUpperCase();

            const codeExists = this.promos.some((item) => {
                return (
                    item.code === normalizedCode &&
                    item.id !== this.editPromo.id
                );
            });

            if (codeExists) {
                showToast(
                    'warning',
                    'Kode promo sudah digunakan oleh promo lain.'
                );

                return;
            }

            const normalizedSlug =
                this.slugify(this.editPromo.slug);

            const slugExists = this.promos.some((item) => {
                return (
                    item.slug === normalizedSlug &&
                    item.id !== this.editPromo.id
                );
            });

            if (slugExists) {
                showToast(
                    'warning',
                    'Slug promo sudah digunakan oleh promo lain.'
                );

                return;
            }

            Object.assign(promo, {
                code: normalizedCode,
                title: this.editPromo.title.trim(),
                slug: normalizedSlug,
                description: this.editPromo.description.trim(),
                type: this.editPromo.type,
                typeLabel: this.typeLabel(this.editPromo.type),
                discountValue: Number(this.editPromo.discountValue),
                maxDiscount:
                    Number(this.editPromo.maxDiscount) ||
                    Number(this.editPromo.discountValue),
                minimumTransaction:
                    Number(this.editPromo.minimumTransaction) || 0,
                quota: Number(this.editPromo.quota),
                target: this.editPromo.target,
                targetKey: this.editPromo.targetKey,
                status: this.editPromo.status,
                startDate: this.editPromo.startDate,
                endDate: this.editPromo.endDate,
                icon: this.editPromo.icon.trim() || '🎁',
                bannerGradient: this.editPromo.bannerGradient,
                updatedAt: 'Baru saja'
            });

            closeModal('editPromoModal');

            showToast(
                'success',
                `Promo ${promo.title} berhasil diperbarui sebagai preview UI.`
            );
        },

        toggleStatus(promo) {
            if (promo.status === 'active') {
                promo.status = 'inactive';
            } else {
                promo.status = 'active';
            }

            promo.updatedAt = 'Baru saja';

            showToast(
                'success',
                `Status promo ${promo.title} diubah menjadi ${this.statusLabel(promo.status)}.`
            );
        },

        duplicatePromo(promo) {
            const duplicatedPromo = {
                ...promo,
                id: Date.now(),
                code: `${promo.code}-COPY`,
                title: `${promo.title} Copy`,
                slug: `${promo.slug}-copy`,
                status: 'inactive',
                used: 0,
                createdAt: 'Baru saja',
                updatedAt: 'Baru saja'
            };

            this.promos.unshift(duplicatedPromo);

            showToast(
                'success',
                `Promo ${promo.title} berhasil diduplikasi sebagai preview UI.`
            );
        },

        exportPromos() {
            showToast(
                'success',
                'Export promo akan menghasilkan file setelah backend report terhubung.'
            );
        }
    }"
    class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div class="min-w-0">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
                Promo Management
            </p>

            <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">
                Promos
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola voucher, diskon, cashback campaign, periode promo, target game, dan kuota penggunaan.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:flex sm:flex-wrap">

            <button
                type="button"
                @click="exportPromos()"
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                📥 Export Promos

            </button>

            <button
                type="button"
                @click="openAddModal()"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                ＋ Tambah Promo

            </button>

        </div>

    </div>

    {{-- =========================================================
        PROMO OVERVIEW
    ========================================================== --}}
    <article class="relative overflow-hidden rounded-4xl border border-violet-500/20 bg-linear-to-r from-violet-700 via-violet-950 to-slate-900 p-5 sm:p-7 lg:p-8">

        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl">
        </div>

        <div class="absolute -bottom-24 left-20 h-64 w-64 rounded-full bg-violet-300/10 blur-3xl">
        </div>

        <div class="relative grid grid-cols-1 gap-7 xl:grid-cols-[minmax(0,1fr)_auto] xl:items-center">

            <div>

                <span class="inline-flex rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-xs font-bold text-green-300">
                    ✅ Promo Engine Active
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight sm:text-4xl">

                    Tingkatkan Penjualan

                    <span class="gradient-text block">
                        dengan Campaign Promo
                    </span>

                </h2>

                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base">
                    Buat voucher, diskon persentase, potongan nominal, dan campaign khusus member dari admin panel.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:min-w-97.5">

                @foreach([
                    [
                        'title' => 'Active Promos',
                        'value' => '24',
                        'icon' => '🎁',
                        'class' => 'text-violet-400',
                    ],
                    [
                        'title' => 'Used Today',
                        'value' => '318',
                        'icon' => '🧾',
                        'class' => 'text-cyan-400',
                    ],
                    [
                        'title' => 'Total Discount',
                        'value' => 'Rp 4,2 Jt',
                        'icon' => '💰',
                        'class' => 'text-green-400',
                    ],
                    [
                        'title' => 'Scheduled',
                        'value' => '6',
                        'icon' => '⏳',
                        'class' => 'text-blue-400',
                    ],
                ] as $overview)

                    <article class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-xl sm:p-5">

                        <div class="text-xl sm:text-2xl">
                            {{ $overview['icon'] }}
                        </div>

                        <p class="mt-3 text-xs text-gray-300 sm:text-sm">
                            {{ $overview['title'] }}
                        </p>

                        <h3 class="mt-1 text-sm font-black sm:text-base {{ $overview['class'] }}">
                            {{ $overview['value'] }}
                        </h3>

                    </article>

                @endforeach

            </div>

        </div>

    </article>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[380px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'title' => 'Total Promos',
                'value' => '48',
                'icon' => '🎁',
                'iconClass' => 'bg-violet-500/20',
                'valueClass' => 'text-violet-400',
            ],
            [
                'title' => 'Active',
                'value' => '24',
                'icon' => '✅',
                'iconClass' => 'bg-green-500/20',
                'valueClass' => 'text-green-400',
            ],
            [
                'title' => 'Scheduled',
                'value' => '6',
                'icon' => '⏳',
                'iconClass' => 'bg-blue-500/20',
                'valueClass' => 'text-blue-400',
            ],
            [
                'title' => 'Expired',
                'value' => '14',
                'icon' => '⌛',
                'iconClass' => 'bg-gray-500/20',
                'valueClass' => 'text-gray-400',
            ],
            [
                'title' => 'Inactive',
                'value' => '4',
                'icon' => '⛔',
                'iconClass' => 'bg-red-500/20',
                'valueClass' => 'text-red-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 transition hover:border-violet-500/40 sm:p-5">

                <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $stat['iconClass'] }}">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-xs text-gray-400 sm:text-sm">
                    {{ $stat['title'] }}
                </p>

                <h2 class="mt-2 text-2xl font-black sm:text-3xl {{ $stat['valueClass'] }}">
                    {{ $stat['value'] }}
                </h2>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER PANEL
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-4 sm:p-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <h2 class="text-lg font-black sm:text-xl">
                    Filter Promos
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Cari promo berdasarkan kode, judul, deskripsi, atau target game.
                </p>

            </div>

            <p class="text-sm text-gray-400">
                Menampilkan
                <span
                    x-text="visibleCount()"
                    class="font-black text-violet-400">
                </span>
                promo preview
            </p>

        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_170px_170px_190px_auto]">

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Cari Promo
                </label>

                <div class="relative mt-2">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                        🔍
                    </div>

                    <input
                        x-model="search"
                        type="text"
                        placeholder="Kode, judul, deskripsi, atau target..."
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-3.5 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Status
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="status"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Status</option>
                        <option value="active">Active</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="expired">Expired</option>
                        <option value="inactive">Inactive</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Discount Type
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="type"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Type</option>
                        <option value="percentage">Percentage</option>
                        <option value="fixed">Fixed</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div>

                <label class="block text-xs font-semibold text-gray-300 sm:text-sm">
                    Target
                </label>

                <div class="relative mt-2">

                    <select
                        x-model="target"
                        class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-4 py-3.5 pr-11 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                        <option value="all">Semua Target</option>
                        <option value="mobile-legends">Mobile Legends</option>
                        <option value="free-fire">Free Fire</option>
                        <option value="pubg-mobile">PUBG Mobile</option>
                        <option value="valorant">Valorant</option>
                        <option value="member">Member Only</option>

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                        ▼
                    </div>

                </div>

            </div>

            <div class="flex items-end">

                <button
                    type="button"
                    @click="resetFilter()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10 xl:w-auto">

                    Reset

                </button>

            </div>

        </div>

    </article>

    {{-- =========================================================
        PROMO CARDS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

        <template
            x-for="promo in promos"
            :key="promo.id">

            <article
                x-show="matches(promo)"
                x-transition.opacity.duration.200ms
                class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition hover:border-violet-500/40">

                {{-- Banner --}}
                <div
                    :class="promo.bannerGradient"
                    class="relative overflow-hidden bg-linear-to-br p-5">

                    <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-white/10 blur-2xl">
                    </div>

                    <div class="relative flex flex-col gap-4 min-[460px]:flex-row min-[460px]:items-start min-[460px]:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl backdrop-blur-xl">

                                <span x-text="promo.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <p
                                    x-text="promo.code"
                                    class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-black text-white">
                                </p>

                                <h2
                                    x-text="promo.title"
                                    class="mt-3 wrap-break-word text-xl font-black">
                                </h2>

                                <p
                                    x-text="promo.target"
                                    class="mt-2 text-sm font-bold text-white/75">
                                </p>

                            </div>

                        </div>

                        <div class="flex flex-wrap gap-2 min-[460px]:justify-end">

                            <span
                                x-text="statusLabel(promo.status)"
                                :class="statusClass(promo.status)"
                                class="rounded-full border px-3 py-1 text-[10px] font-bold">
                            </span>

                            <span
                                x-text="typeLabel(promo.type)"
                                :class="typeClass(promo.type)"
                                class="rounded-full border px-3 py-1 text-[10px] font-bold">
                            </span>

                        </div>

                    </div>

                </div>

                {{-- Body --}}
                <div class="p-4 sm:p-5">

                    <p
                        x-text="promo.description"
                        class="text-sm leading-relaxed text-gray-400">
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Discount
                            </p>

                            <h3
                                x-text="discountText(promo)"
                                class="mt-1 truncate text-sm font-black text-violet-400">
                            </h3>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Max Discount
                            </p>

                            <h3
                                x-text="maxDiscountText(promo)"
                                class="mt-1 truncate text-sm font-black text-green-400">
                            </h3>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Minimum
                            </p>

                            <h3
                                x-text="formatRupiah(promo.minimumTransaction)"
                                class="mt-1 truncate text-sm font-black">
                            </h3>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Quota
                            </p>

                            <h3 class="mt-1 text-sm font-black text-cyan-400">

                                <span x-text="formatNumber(promo.used)"></span>
                                /
                                <span x-text="formatNumber(promo.quota)"></span>

                            </h3>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                Start
                            </p>

                            <h3
                                x-text="promo.startDate"
                                class="mt-1 wrap-break-word text-xs font-black">
                            </h3>

                        </article>

                        <article class="rounded-2xl bg-white/5 p-3">

                            <p class="text-[11px] text-gray-500">
                                End
                            </p>

                            <h3
                                x-text="promo.endDate"
                                class="mt-1 wrap-break-word text-xs font-black">
                            </h3>

                        </article>

                    </div>

                    {{-- Usage Bar --}}
                    <div class="mt-4">

                        <div class="mb-2 flex items-center justify-between gap-3">

                            <p class="text-xs font-semibold text-gray-400">
                                Usage Progress
                            </p>

                            <p
                                x-text="`${usagePercentage(promo)}%`"
                                class="text-xs font-black text-violet-400">
                            </p>

                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-white/10">

                            <div
                                :style="`width: ${usagePercentage(promo)}%`"
                                class="h-full rounded-full bg-violet-500 transition-all duration-300">
                            </div>

                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="mt-5 grid grid-cols-2 gap-2 min-[420px]:grid-cols-5">

                        <button
                            type="button"
                            @click="openDetail(promo)"
                            class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs font-bold transition hover:bg-white/10">

                            Detail

                        </button>

                        <button
                            type="button"
                            @click="openEdit(promo)"
                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                            Edit

                        </button>

                        <button
                            type="button"
                            @click="toggleStatus(promo)"
                            class="rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                            Toggle

                        </button>

                        <button
                            type="button"
                            @click="duplicatePromo(promo)"
                            class="rounded-xl border border-cyan-500/20 bg-cyan-500/10 px-3 py-2.5 text-xs font-bold text-cyan-300 transition hover:bg-cyan-500/20">

                            Copy

                        </button>

                        <button
                            type="button"
                            onclick="showToast('info', 'Preview banner promo akan disambungkan ke frontend promo section.')"
                            class="rounded-xl border border-green-500/20 bg-green-500/10 px-3 py-2.5 text-xs font-bold text-green-300 transition hover:bg-green-500/20">

                            Preview

                        </button>

                    </div>

                </div>

            </article>

        </template>

    </div>

    {{-- =========================================================
        EMPTY STATE
    ========================================================== --}}
    <div
        x-show="visibleCount() === 0"
        x-cloak
        class="rounded-4xl border border-white/10 bg-slate-900 p-6 text-center sm:p-10">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-500/20 text-3xl">
            🔍
        </div>

        <h2 class="mt-5 text-xl font-black sm:text-2xl">
            Promo Tidak Ditemukan
        </h2>

        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Gunakan kata kunci lain atau reset filter untuk menampilkan seluruh promo.
        </p>

        <button
            type="button"
            @click="resetFilter()"
            class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto">

            Reset Filter

        </button>

    </div>

    {{-- =========================================================
        PAGINATION PREVIEW
    ========================================================== --}}
    <div
        x-show="visibleCount() > 0"
        class="flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">

        <p class="text-sm text-gray-400">

            Menampilkan

            <span
                x-text="visibleCount()"
                class="font-black text-white">
            </span>

            promo preview.

        </p>

        <div class="flex flex-wrap items-center gap-2">

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs text-gray-400 transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                ← Previous

            </button>

            <button
                type="button"
                class="rounded-xl bg-violet-600 px-3 py-2.5 text-xs font-bold sm:px-4 sm:py-3 sm:text-sm">

                1

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                2

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Pagination akan dihubungkan setelah database aktif.')"
                class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-xs transition hover:bg-white/10 sm:px-4 sm:py-3 sm:text-sm">

                Next →

            </button>

        </div>

    </div>

    {{-- =========================================================
        ADD PROMO MODAL
    ========================================================== --}}
    <div
        id="addPromoModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Promo Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Tambah Promo
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('addPromoModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Kode Promo *
                        </label>

                        <input
                            x-model="newPromo.code"
                            type="text"
                            placeholder="Contoh: MLBB20"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Judul Promo *
                        </label>

                        <input
                            x-model="newPromo.title"
                            @input="autoFillSlug()"
                            type="text"
                            placeholder="Contoh: Diskon 20% Mobile Legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Slug *
                        </label>

                        <input
                            x-model="newPromo.slug"
                            type="text"
                            placeholder="diskon-20-mobile-legends"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Discount Type
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="newPromo.type"
                                @change="setNewType($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="percentage" data-label="Percentage Discount">
                                    Percentage Discount
                                </option>

                                <option value="fixed" data-label="Fixed Discount">
                                    Fixed Discount
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Target Promo *
                        </label>

                        <div class="relative mt-3">

                            <select
                                @change="setNewTarget($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="">Pilih Target</option>
                                <option value="all" data-label="All Games">All Games</option>
                                <option value="mobile-legends" data-label="Mobile Legends">Mobile Legends</option>
                                <option value="free-fire" data-label="Free Fire">Free Fire</option>
                                <option value="pubg-mobile" data-label="PUBG Mobile">PUBG Mobile</option>
                                <option value="valorant" data-label="Valorant">Valorant</option>
                                <option value="member" data-label="Member Only">Member Only</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Discount Value *
                        </label>

                        <input
                            x-model="newPromo.discountValue"
                            type="number"
                            min="0"
                            placeholder="20 atau 10000"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Max Discount
                        </label>

                        <input
                            x-model="newPromo.maxDiscount"
                            type="number"
                            min="0"
                            placeholder="25000"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Minimum Transaction
                        </label>

                        <input
                            x-model="newPromo.minimumTransaction"
                            type="number"
                            min="0"
                            placeholder="50000"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Quota *
                        </label>

                        <input
                            x-model="newPromo.quota"
                            type="number"
                            min="1"
                            placeholder="500"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Start Date
                        </label>

                        <input
                            x-model="newPromo.startDate"
                            type="text"
                            placeholder="28 Mei 2026"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            End Date
                        </label>

                        <input
                            x-model="newPromo.endDate"
                            type="text"
                            placeholder="5 Juni 2026"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            x-model="newPromo.icon"
                            type="text"
                            placeholder="🎁"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Description
                    </label>

                    <textarea
                        x-model="newPromo.description"
                        rows="4"
                        placeholder="Tambahkan deskripsi promo..."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

                {{-- Preview --}}
                <article
                    :class="newPromo.bannerGradient"
                    class="overflow-hidden rounded-3xl bg-linear-to-br p-5">

                    <p class="text-xs font-bold text-white/70">
                        Banner Preview
                    </p>

                    <div class="mt-4 flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl">
                            <span x-text="newPromo.icon || '🎁'"></span>
                        </div>

                        <div>

                            <p
                                x-text="newPromo.code || 'PROMOCODE'"
                                class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-black">
                            </p>

                            <h3
                                x-text="newPromo.title || 'Judul Promo Baru'"
                                class="mt-3 text-xl font-black">
                            </h3>

                            <p
                                x-text="newPromo.description || 'Deskripsi promo akan tampil di sini.'"
                                class="mt-2 text-sm text-white/75">
                            </p>

                        </div>

                    </div>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('addPromoModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="createPromo()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Promo

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        DETAIL PROMO MODAL
    ========================================================== --}}
    <div
        id="promoDetailModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-3xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Promo Information
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Detail Promo
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('promoDetailModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <template x-if="selectedPromo">

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    <article
                        :class="selectedPromo.bannerGradient"
                        class="rounded-3xl bg-linear-to-br p-5">

                        <div class="flex items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl">

                                <span x-text="selectedPromo.icon"></span>

                            </div>

                            <div class="min-w-0">

                                <p
                                    x-text="selectedPromo.code"
                                    class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-black">
                                </p>

                                <h3
                                    x-text="selectedPromo.title"
                                    class="mt-3 wrap-break-word text-xl font-black">
                                </h3>

                                <p
                                    x-text="selectedPromo.description"
                                    class="mt-2 text-sm leading-relaxed text-white/75">
                                </p>

                            </div>

                        </div>

                    </article>

                    <div class="grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 lg:grid-cols-3">

                        <template
                            x-for="item in [
                                ['Slug', selectedPromo.slug],
                                ['Target', selectedPromo.target],
                                ['Status', statusLabel(selectedPromo.status)],
                                ['Discount Type', typeLabel(selectedPromo.type)],
                                ['Discount Value', discountText(selectedPromo)],
                                ['Max Discount', maxDiscountText(selectedPromo)],
                                ['Minimum Transaction', formatRupiah(selectedPromo.minimumTransaction)],
                                ['Quota', `${formatNumber(selectedPromo.used)} / ${formatNumber(selectedPromo.quota)}`],
                                ['Usage', `${usagePercentage(selectedPromo)}%`],
                                ['Start Date', selectedPromo.startDate],
                                ['End Date', selectedPromo.endDate],
                                ['Updated', selectedPromo.updatedAt]
                            ]"
                            :key="item[0]">

                            <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                                <p
                                    x-text="item[0]"
                                    class="text-xs text-gray-500">
                                </p>

                                <h3
                                    x-text="item[1]"
                                    class="mt-2 wrap-break-word text-sm font-black">
                                </h3>

                            </article>

                        </template>

                    </div>

                </div>

            </template>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('promoDetailModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Close

                </button>

                <button
                    type="button"
                    @click="
                        closeModal('promoDetailModal');
                        openEdit(selectedPromo);
                    "
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Edit Promo

                </button>

            </div>

        </div>

    </div>

    {{-- =========================================================
        EDIT PROMO MODAL
    ========================================================== --}}
    <div
        id="editPromoModal"
        class="fixed inset-0 z-100 hidden items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            onclick="event.stopPropagation()"
            class="animate-modal my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7 sm:py-6">

                <div>

                    <p class="text-xs font-semibold text-violet-400">
                        Promo Management
                    </p>

                    <h2 class="mt-2 text-xl font-black sm:text-2xl">
                        Edit Promo
                    </h2>

                </div>

                <button
                    type="button"
                    onclick="closeModal('editPromoModal')"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/5 transition hover:bg-white/10">

                    ✕

                </button>

            </div>

            <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Kode Promo *
                        </label>

                        <input
                            x-model="editPromo.code"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Judul Promo *
                        </label>

                        <input
                            x-model="editPromo.title"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div class="sm:col-span-2">

                        <label class="block text-sm font-semibold text-gray-300">
                            Slug *
                        </label>

                        <input
                            x-model="editPromo.slug"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Discount Type
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editPromo.type"
                                @change="setEditType($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="percentage" data-label="Percentage Discount">
                                    Percentage Discount
                                </option>

                                <option value="fixed" data-label="Fixed Discount">
                                    Fixed Discount
                                </option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Target Promo *
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editPromo.targetKey"
                                @change="setEditTarget($event)"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="all" data-label="All Games">All Games</option>
                                <option value="mobile-legends" data-label="Mobile Legends">Mobile Legends</option>
                                <option value="free-fire" data-label="Free Fire">Free Fire</option>
                                <option value="pubg-mobile" data-label="PUBG Mobile">PUBG Mobile</option>
                                <option value="valorant" data-label="Valorant">Valorant</option>
                                <option value="member" data-label="Member Only">Member Only</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Discount Value *
                        </label>

                        <input
                            x-model="editPromo.discountValue"
                            type="number"
                            min="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Max Discount
                        </label>

                        <input
                            x-model="editPromo.maxDiscount"
                            type="number"
                            min="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Minimum Transaction
                        </label>

                        <input
                            x-model="editPromo.minimumTransaction"
                            type="number"
                            min="0"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Quota *
                        </label>

                        <input
                            x-model="editPromo.quota"
                            type="number"
                            min="1"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Start Date
                        </label>

                        <input
                            x-model="editPromo.startDate"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            End Date
                        </label>

                        <input
                            x-model="editPromo.endDate"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Icon Emoji
                        </label>

                        <input
                            x-model="editPromo.icon"
                            type="text"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-gray-300">
                            Status
                        </label>

                        <div class="relative mt-3">

                            <select
                                x-model="editPromo.status"
                                class="w-full appearance-none rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 pr-12 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">

                                <option value="active">Active</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="expired">Expired</option>
                                <option value="inactive">Inactive</option>

                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-xs text-gray-400">
                                ▼
                            </div>

                        </div>

                    </div>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-300">
                        Description
                    </label>

                    <textarea
                        x-model="editPromo.description"
                        rows="4"
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20">
                    </textarea>

                </div>

                <article
                    :class="editPromo.bannerGradient"
                    class="overflow-hidden rounded-3xl bg-linear-to-br p-5">

                    <p class="text-xs font-bold text-white/70">
                        Banner Preview
                    </p>

                    <div class="mt-4 flex items-start gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl">
                            <span x-text="editPromo.icon || '🎁'"></span>
                        </div>

                        <div>

                            <p
                                x-text="editPromo.code || 'PROMOCODE'"
                                class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-black">
                            </p>

                            <h3
                                x-text="editPromo.title || 'Judul Promo'"
                                class="mt-3 text-xl font-black">
                            </h3>

                            <p
                                x-text="editPromo.description || 'Deskripsi promo akan tampil di sini.'"
                                class="mt-2 text-sm text-white/75">
                            </p>

                        </div>

                    </div>

                </article>

            </div>

            <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 min-[440px]:grid-cols-2 sm:px-7">

                <button
                    type="button"
                    onclick="closeModal('editPromoModal')"
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Cancel

                </button>

                <button
                    type="button"
                    @click="saveEdit()"
                    class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</section>

@endsection