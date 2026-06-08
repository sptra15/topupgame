
@extends('layouts.admin')

@section('content')

@php
    $paymentMethodData = $paymentMethods
        ->mapWithKeys(function ($paymentMethod): array {
            return [
                $paymentMethod->id => [
                    'id' => $paymentMethod->id,
                    'action' => route(
                        'admin.payments.update',
                        $paymentMethod
                    ),

                    'code' => $paymentMethod->code,
                    'name' => $paymentMethod->name,
                    'group_name' => $paymentMethod->group_name,
                    'description' => $paymentMethod->description ?? '',
                    'icon' => $paymentMethod->icon ?? '',
                    'provider' => $paymentMethod->provider,
                    'provider_code' => $paymentMethod->provider_code ?? '',
                    'fee_type' => $paymentMethod->fee_type,
                    'fee_amount' => (float) $paymentMethod->fee_amount,
                    'min_amount' => $paymentMethod->min_amount !== null
                        ? (float) $paymentMethod->min_amount
                        : '',
                    'max_amount' => $paymentMethod->max_amount !== null
                        ? (float) $paymentMethod->max_amount
                        : '',
                    'sort_order' => $paymentMethod->sort_order,
                    'is_recommended' => $paymentMethod->is_recommended,
                    'is_active' => $paymentMethod->is_active
                        ? '1'
                        : '0',
                ],
            ];
        })
        ->all();
@endphp

<section
    x-data="{
        addOpen: false,
        editOpen: false,
        editAction: '',

        paymentMethods: @js($paymentMethodData),

        editPayment: {
            code: '',
            name: '',
            group_name: 'qris',
            description: '',
            icon: '',
            provider: 'midtrans',
            provider_code: '',
            fee_type: 'fixed',
            fee_amount: 0,
            min_amount: '',
            max_amount: '',
            sort_order: 0,
            is_recommended: false,
            is_active: '1'
        },

        openEdit(paymentMethodId) {
            const paymentMethod =
                this.paymentMethods[paymentMethodId];

            if (! paymentMethod) {
                showToast(
                    'error',
                    'Data metode pembayaran tidak ditemukan.'
                );

                return;
            }

            this.editAction = paymentMethod.action;

            this.editPayment = {
                code: paymentMethod.code ?? '',
                name: paymentMethod.name ?? '',
                group_name: paymentMethod.group_name ?? 'qris',
                description: paymentMethod.description ?? '',
                icon: paymentMethod.icon ?? '',
                provider: paymentMethod.provider ?? 'midtrans',
                provider_code: paymentMethod.provider_code ?? '',
                fee_type: paymentMethod.fee_type ?? 'fixed',
                fee_amount: Number(
                    paymentMethod.fee_amount ?? 0
                ),
                min_amount: paymentMethod.min_amount ?? '',
                max_amount: paymentMethod.max_amount ?? '',
                sort_order: Number(
                    paymentMethod.sort_order ?? 0
                ),
                is_recommended: Boolean(
                    paymentMethod.is_recommended
                ),
                is_active: String(
                    paymentMethod.is_active ?? '1'
                )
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
                Payment Management
            </p>

            <h1 class="mt-2 text-3xl font-black sm:text-4xl">
                Payment Methods
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola metode pembayaran, provider, biaya admin, batas transaksi, status, dan rekomendasi metode pembayaran.
            </p>

        </div>

        <button
            type="button"
            @click="addOpen = true"
            class="inline-flex items-center justify-center rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700">

            ＋ Tambah Payment Method

        </button>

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
    <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'label' => 'Total Methods',
                'value' => $stats['total'],
                'icon' => '💳',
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
                'label' => 'Recommended',
                'value' => $stats['recommended'],
                'icon' => '⭐',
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
        action="{{ route('admin.payments.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 lg:grid-cols-[minmax(0,1fr)_210px_180px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari nama, kode, atau provider..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="group_name"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Kelompok
            </option>

            <option value="qris" @selected(request('group_name') === 'qris')>
                QRIS
            </option>

            <option value="ewallet" @selected(request('group_name') === 'ewallet')>
                E-Wallet
            </option>

            <option value="virtual_account" @selected(request('group_name') === 'virtual_account')>
                Virtual Account
            </option>

            <option value="retail" @selected(request('group_name') === 'retail')>
                Retail Outlet
            </option>

            <option value="manual" @selected(request('group_name') === 'manual')>
                Manual Transfer
            </option>

        </select>

        <select
            name="status"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Status
            </option>

            <option value="active" @selected(request('status') === 'active')>
                Active
            </option>

            <option value="inactive" @selected(request('status') === 'inactive')>
                Inactive
            </option>

        </select>

        <button
            type="submit"
            class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold transition hover:bg-violet-700">

            🔍 Filter

        </button>

        <a
            href="{{ route('admin.payments.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        PAYMENT METHOD GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

        @forelse ($paymentMethods as $paymentMethod)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 transition hover:border-violet-500/40">

                <div class="flex items-start justify-between gap-3">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                        {{ $paymentMethod->icon ?: '💳' }}
                    </div>

                    <span class="rounded-full border px-3 py-1 text-[11px] font-bold
                        {{ $paymentMethod->is_active
                            ? 'border-green-500/20 bg-green-500/10 text-green-400'
                            : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                        {{ $paymentMethod->is_active ? 'Active' : 'Inactive' }}

                    </span>

                </div>

                <div class="mt-5 flex flex-wrap items-center gap-2">

                    <h2 class="text-lg font-black text-white">
                        {{ $paymentMethod->name }}
                    </h2>

                    @if ($paymentMethod->is_recommended)

                        <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2.5 py-1 text-2xs font-bold text-yellow-300">
                            ⭐ Recommended
                        </span>

                    @endif

                </div>

                <p class="mt-2 min-h-12 text-sm leading-relaxed text-gray-400">
                    {{ $paymentMethod->description ?: 'Belum memiliki deskripsi.' }}
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Group
                        </p>

                        <p class="mt-1 truncate text-xs font-black text-violet-300">
                            {{ $paymentMethod->groupLabel() }}
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Admin Fee
                        </p>

                        <p class="mt-1 truncate text-xs font-black text-cyan-300">
                            {{ $paymentMethod->feeLabel() }}
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Provider
                        </p>

                        <p class="mt-1 truncate text-xs font-black text-green-300">
                            {{ strtoupper($paymentMethod->provider) }}
                        </p>

                    </article>

                    <article class="rounded-2xl bg-white/5 p-3">

                        <p class="text-[11px] text-gray-500">
                            Provider Code
                        </p>

                        <p class="mt-1 truncate text-xs font-black text-orange-300">
                            {{ $paymentMethod->provider_code ?: '-' }}
                        </p>

                    </article>

                </div>

                <div class="mt-5 grid grid-cols-2 gap-2">

                    <button
                        type="button"
                        @click="openEdit({{ $paymentMethod->id }})"
                        class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2.5 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                        EditS

                    </button>

                    <form
                        action="{{ route('admin.payments.toggle', $paymentMethod) }}"
                        method="POST"
                        class="js-confirm-form"
                        data-confirm-title="Ubah Status Payment Method?"
                        data-confirm-text="Status {{ $paymentMethod->name }} akan diperbarui."
                        data-confirm-button="Ya, Ubah Status"
                        data-cancel-button="Batal"
                        data-confirm-icon="question">

                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="w-full rounded-xl border border-yellow-500/20 bg-yellow-500/10 px-3 py-2.5 text-xs font-bold text-yellow-300 transition hover:bg-yellow-500/20">

                            Toggle Status

                        </button>

                    </form>

                </div>

                <form
                    action="{{ route('admin.payments.destroy', $paymentMethod) }}"
                    method="POST"
                    class="js-confirm-form mt-2"
                    data-confirm-title="Hapus Payment Method?"
                    data-confirm-text="Metode pembayaran {{ $paymentMethod->name }} akan dihapus dari sistem."
                    data-confirm-button="Ya, Hapus"
                    data-cancel-button="Batal"
                    data-confirm-icon="warning">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="w-full rounded-xl border border-red-500/20 bg-red-500/10 px-3 py-2.5 text-xs font-bold text-red-300 transition hover:bg-red-500/20">

                        Hapus Payment Method

                    </button>

                </form>

            </article>

        @empty

            <article class="col-span-full rounded-3xl border border-white/10 bg-slate-900 p-10 text-center">

                <div class="text-4xl">
                    🔍
                </div>

                <h2 class="mt-4 text-xl font-black text-white">
                    Payment Method Tidak Ditemukan
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Ubah filter atau tambahkan metode pembayaran baru.
                </p>

            </article>

        @endforelse

    </div>

    <div>
        {{ $paymentMethods->links() }}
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
            class="my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Tambah Payment Method
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Tambahkan metode pembayaran baru.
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
                action="{{ route('admin.payments.store') }}"
                method="POST">

                @csrf

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.payments.partials.create-form')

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

                        Simpan Payment Method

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
            class="my-auto w-full max-w-4xl overflow-hidden rounded-4xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <h2 class="text-xl font-black text-white sm:text-2xl">
                        Edit Payment Method
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Perbarui metode pembayaran.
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

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.payments.partials.edit-form')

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
