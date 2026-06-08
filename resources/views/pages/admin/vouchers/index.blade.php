@extends('layouts.admin')

@section('content')

<script
    id="voucherData"
    type="application/json">
    @json(
        $voucherData,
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
        redemptionOpen: false,

        vouchers: JSON.parse(
            document
                .getElementById('voucherData')
                .textContent
        ),

        editAction: '',

        selectedVoucher: null,

        editVoucher: {
            code: '',
            name: '',
            description: '',
            audience: 'all',
            discount_type: 'fixed',
            discount_value: 0,
            max_discount: '',
            min_purchase: 0,
            usage_limit: '',
            starts_at: '',
            ends_at: '',
            is_active: '1'
        },

        openEdit(id) {
            const voucher =
                this.vouchers[id];

            if (!voucher) {
                showSweetAlert(
                    'error',
                    'Data Tidak Ditemukan',
                    'Voucher tidak ditemukan.'
                );

                return;
            }

            this.editAction =
                voucher.update_url;

            this.editVoucher = {
                code:
                    voucher.code ?? '',

                name:
                    voucher.name ?? '',

                description:
                    voucher.description ?? '',

                audience:
                    voucher.audience ?? 'all',

                discount_type:
                    voucher.discount_type ?? 'fixed',

                discount_value:
                    Number(
                        voucher.discount_value
                        ?? 0
                    ),

                max_discount:
                    voucher.max_discount ?? '',

                min_purchase:
                    Number(
                        voucher.min_purchase
                        ?? 0
                    ),

                usage_limit:
                    voucher.usage_limit ?? '',

                starts_at:
                    voucher.starts_at ?? '',

                ends_at:
                    voucher.ends_at ?? '',

                is_active:
                    String(
                        voucher.is_active ?? '1'
                    )
            };

            this.editOpen = true;
        },

        openRedemptions(id) {
            const voucher =
                this.vouchers[id];

            if (!voucher) {
                showSweetAlert(
                    'error',
                    'Data Tidak Ditemukan',
                    'Voucher tidak ditemukan.'
                );

                return;
            }

            this.selectedVoucher =
                voucher;

            this.redemptionOpen = true;
        },

        closeEdit() {
            this.editOpen = false;
            this.editAction = '';
        },

        closeRedemptions() {
            this.redemptionOpen = false;
            this.selectedVoucher = null;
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
                Promotion Management
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Vouchers
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Buat voucher khusus guest, user login, atau seluruh customer. Setiap voucher hanya dapat digunakan satu kali oleh setiap identitas.
            </p>

        </div>

        @can('vouchers.create')

            <button
                type="button"
                @click="addOpen = true"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                ＋ Tambah Voucher

            </button>

        @endcan

    </div>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'label' => 'Total Voucher',
                'value' => $stats['total'],
                'icon' => '🎟️',
                'class' => 'text-violet-400',
            ],
            [
                'label' => 'Voucher Aktif',
                'value' => $stats['active'],
                'icon' => '✅',
                'class' => 'text-green-400',
            ],
            [
                'label' => 'Guest Only',
                'value' => $stats['guest'],
                'icon' => '👤',
                'class' => 'text-cyan-400',
            ],
            [
                'label' => 'User Login',
                'value' => $stats['user'],
                'icon' => '🔐',
                'class' => 'text-blue-400',
            ],
            [
                'label' => 'Total Digunakan',
                'value' => $stats['redemptions'],
                'icon' => '📊',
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
        action="{{ route('admin.vouchers.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_180px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari kode, nama, atau deskripsi voucher..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="audience"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white focus:border-violet-500 focus:outline-none">

            <option value="">
                Semua Target
            </option>

            <option value="guest" @selected(request('audience') === 'guest')>
                Guest Only
            </option>

            <option value="user" @selected(request('audience') === 'user')>
                User Login Only
            </option>

            <option value="all" @selected(request('audience') === 'all')>
                Guest dan User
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
            href="{{ route('admin.vouchers.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <div class="responsive-scroll">

            <table class="w-full min-w-[1350px] text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Voucher
                        </th>

                        <th class="px-5 py-4">
                            Target
                        </th>

                        <th class="px-5 py-4">
                            Diskon
                        </th>

                        <th class="px-5 py-4">
                            Minimal Pembelian
                        </th>

                        <th class="px-5 py-4">
                            Penggunaan
                        </th>

                        <th class="px-5 py-4">
                            Periode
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

                    @forelse ($vouchers as $voucher)

                        <tr class="transition hover:bg-white/5">

                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-violet-300">
                                    {{ $voucher->code }}
                                </p>

                                <p class="mt-1 max-w-[230px] truncate text-xs text-gray-500">
                                    {{ $voucher->name }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1 text-[11px] font-bold text-cyan-300">
                                    {{ $voucher->audienceLabel() }}
                                </span>

                            </td>

                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-green-400">
                                    {{ $voucher->discountLabel() }}
                                </p>

                                @if ($voucher->max_discount)

                                    <p class="mt-1 text-xs text-gray-500">
                                        Maks:
                                        Rp {{ number_format((float) $voucher->max_discount, 0, ',', '.') }}
                                    </p>

                                @endif

                            </td>

                            <td class="px-5 py-4">

                                <p class="text-sm font-semibold text-gray-200">
                                    Rp {{ number_format((float) $voucher->min_purchase, 0, ',', '.') }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <button
                                    type="button"
                                    @click="openRedemptions({{ $voucher->id }})"
                                    class="rounded-xl border border-blue-500/20 bg-blue-500/10 px-3 py-2 text-xs font-bold text-blue-300 transition hover:bg-blue-500/20">

                                    {{ number_format($voucher->used_count) }}
                                    /
                                    {{ $voucher->usage_limit !== null
                                        ? number_format($voucher->usage_limit)
                                        : '∞' }}

                                </button>

                            </td>

                            <td class="px-5 py-4">

                                <p class="text-xs text-gray-300">
                                    {{ $voucher->starts_at
                                        ? $voucher->starts_at->format('d M Y, H:i')
                                        : 'Tanpa batas awal' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    s/d
                                    {{ $voucher->ends_at
                                        ? $voucher->ends_at->format('d M Y, H:i')
                                        : 'Tanpa batas akhir' }}
                                </p>

                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1 text-[11px] font-bold
                                    {{ $voucher->is_active
                                        ? 'border-green-500/20 bg-green-500/10 text-green-300'
                                        : 'border-gray-500/20 bg-gray-500/10 text-gray-400' }}">

                                    {{ $voucher->is_active
                                        ? 'Active'
                                        : 'Inactive' }}

                                </span>

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex justify-end gap-2">

                                    @can('vouchers.update')

                                        <button
                                            type="button"
                                            @click="openEdit({{ $voucher->id }})"
                                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                            Edit

                                        </button>

                                    @endcan

                                    @can('vouchers.toggle')

                                        <form
                                            action="{{ route('admin.vouchers.toggle', $voucher) }}"
                                            method="POST"
                                            class="js-confirm-form"
                                            data-confirm-title="Ubah Status Voucher?"
                                            data-confirm-text="Status voucher {{ $voucher->code }} akan diperbarui."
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

                                    @can('vouchers.delete')

                                        <form
                                            action="{{ route('admin.vouchers.destroy', $voucher) }}"
                                            method="POST"
                                            class="js-confirm-form"
                                            data-confirm-title="Hapus Voucher?"
                                            data-confirm-text="Voucher {{ $voucher->code }} akan dihapus dari sistem."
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
                                colspan="8"
                                class="px-5 py-14 text-center">

                                <div class="text-4xl">
                                    🎟️
                                </div>

                                <h2 class="mt-4 text-xl font-black text-white">
                                    Voucher Belum Tersedia
                                </h2>

                                <p class="mt-2 text-sm text-gray-400">
                                    Tambahkan voucher pertama untuk promosi top up game.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div>
        {{ $vouchers->links() }}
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
            class="my-auto w-full max-w-3xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black text-white">
                    Tambah Voucher
                </h2>

                <button
                    type="button"
                    @click="addOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                action="{{ route('admin.vouchers.store') }}"
                method="POST">

                @csrf

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.vouchers.partials.create-form')

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="addOpen = false"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white">

                        Simpan Voucher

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
            class="my-auto w-full max-w-3xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black text-white">
                    Edit Voucher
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

                <div class="max-h-[72vh] space-y-5 overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.vouchers.partials.edit-form')

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeEdit()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- =========================================================
        REDEMPTION MODAL
    ========================================================== --}}
    <div
        x-show="redemptionOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="closeRedemptions()"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <h2 class="text-xl font-black text-white">
                        Riwayat Penggunaan Voucher
                    </h2>

                    <p
                        class="mt-1 text-xs text-violet-300"
                        x-text="selectedVoucher ? selectedVoucher.code : '-'">
                    </p>

                </div>

                <button
                    type="button"
                    @click="closeRedemptions()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <div class="max-h-[70vh] overflow-y-auto p-5 sm:p-7">

                <template
                    x-if="
                        selectedVoucher &&
                        selectedVoucher.redemptions.length === 0
                    ">

                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-center text-sm text-gray-400">
                        Voucher belum pernah digunakan.
                    </div>

                </template>

                <template
                    x-if="
                        selectedVoucher &&
                        selectedVoucher.redemptions.length > 0
                    ">

                    <div class="responsive-scroll">

                        <table class="w-full min-w-[760px] text-left">

                            <thead class="border-b border-white/10">

                                <tr class="text-xs uppercase tracking-wider text-gray-500">

                                    <th class="px-4 py-3">
                                        Identitas
                                    </th>

                                    <th class="px-4 py-3">
                                        Tipe
                                    </th>

                                    <th class="px-4 py-3">
                                        Invoice
                                    </th>

                                    <th class="px-4 py-3">
                                        Diskon
                                    </th>

                                    <th class="px-4 py-3">
                                        Digunakan Pada
                                    </th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-white/10">

                                <template
                                    x-for="redemption in selectedVoucher.redemptions"
                                    :key="redemption.id">

                                    <tr>

                                        <td
                                            class="px-4 py-3 text-sm font-semibold text-gray-200"
                                            x-text="redemption.identity_label">
                                        </td>

                                        <td class="px-4 py-3">

                                            <span
                                                class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-1 text-[11px] font-bold uppercase text-cyan-300"
                                                x-text="redemption.identity_type">
                                            </span>

                                        </td>

                                        <td
                                            class="px-4 py-3 text-sm font-bold text-violet-300"
                                            x-text="redemption.invoice_code">
                                        </td>

                                        <td
                                            class="px-4 py-3 text-sm font-black text-green-400"
                                            x-text="formatRupiah(redemption.discount_amount)">
                                        </td>

                                        <td
                                            class="px-4 py-3 text-sm text-gray-400"
                                            x-text="redemption.redeemed_at">
                                        </td>

                                    </tr>

                                </template>

                            </tbody>

                        </table>

                    </div>

                </template>

            </div>

            <div class="border-t border-white/10 px-5 py-5 sm:px-7">

                <button
                    type="button"
                    @click="closeRedemptions()"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white">

                    Tutup

                </button>

            </div>

        </div>

    </div>

</section>

@endsection
