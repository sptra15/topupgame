@extends('layouts.public')

@section('content')

<section class="mx-auto w-full max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">

    <x-ui.page-header
        eyebrow="UI Component Test"
        title="Reusable Component Preview"
        description="Halaman ini dipakai untuk memeriksa konsistensi form, button, badge, modal, table, toast, dan pagination."
        icon="🧩"
    />

    {{-- =========================================================
        BUTTONS
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Buttons"
            description="Periksa hierarchy tombol primary, secondary, danger, dan icon button."
            icon="🔘"
        />

        <div class="mt-6 flex flex-wrap gap-3">

            <x-ui.primary-button>

                Primary Button

            </x-ui.primary-button>

            <x-ui.secondary-button>

                Secondary Button

            </x-ui.secondary-button>

            <x-ui.danger-button>

                Danger Button

            </x-ui.danger-button>

            <x-ui.icon-button
                label="Edit">

                ✏️

            </x-ui.icon-button>

        </div>

    </x-ui.card>

    {{-- =========================================================
        FORMS
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Forms"
            description="Periksa tampilan seluruh tipe input reusable."
            icon="📝"
        />

        <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-2">

            <x-forms.input
                label="Nama Produk"
                name="preview_name"
                placeholder="Contoh: 86 Diamonds"
                icon="📦"
                hint="Nama produk yang tampil pada halaman katalog."
                :required="true"
            />

            <x-forms.input
                label="Harga Regular"
                name="preview_price"
                type="number"
                placeholder="10000"
                icon="💰"
                :required="true"
            />

            <x-forms.select
                label="Status Produk"
                name="preview_status"
                icon="⚡"
                :options="[
                    'active' => 'Aktif',
                    'inactive' => 'Nonaktif',
                ]"
                :required="true"
            />

            <x-forms.file
                label="Upload Icon Produk"
                name="preview_icon"
                accept="image/*"
                hint="Gunakan gambar PNG, JPG, atau WEBP."
            />

            <div class="lg:col-span-2">

                <x-forms.textarea
                    label="Deskripsi Produk"
                    name="preview_description"
                    placeholder="Tulis deskripsi produk..."
                    hint="Deskripsi singkat maksimal 500 karakter."
                    :maxlength="500"
                />

            </div>

            <x-forms.checkbox
                label="Tampilkan Produk"
                name="preview_checkbox"
                description="Produk akan terlihat pada halaman katalog publik."
                :checked="true"
            />

            <x-forms.toggle
                label="Aktifkan Produk"
                name="preview_toggle"
                description="Produk dapat dipilih ketika customer melakukan checkout."
                :checked="true"
            />

            <x-forms.radio
                label="Harga Regular"
                name="preview_radio"
                value="regular"
                selected-value="regular"
                description="Harga standar untuk guest dan user biasa."
            />

            <x-forms.radio
                label="Harga Member"
                name="preview_radio"
                value="member"
                selected-value="regular"
                description="Harga khusus untuk akun member aktif."
            />

        </div>

    </x-ui.card>

    {{-- =========================================================
        BADGES
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Badges"
            description="Periksa warna status untuk berbagai kondisi."
            icon="🏷️"
        />

        <div class="mt-6 flex flex-wrap gap-3">

            @foreach ([
                'active',
                'inactive',
                'pending',
                'processing',
                'success',
                'failed',
                'expired',
                'cancelled',
                'refunded',
                'approved',
                'rejected',
                'verified',
                'warning',
                'critical',
            ] as $status)

                <x-badges.status-badge
                    :status="$status"
                />

            @endforeach

        </div>

        <div class="mt-5 flex flex-wrap gap-3">

            <x-badges.membership-badge
                level="regular"
            />

            <x-badges.membership-badge
                level="member"
            />

            <x-badges.membership-badge
                level="gold"
            />

            <x-badges.membership-badge
                level="platinum"
            />

        </div>

    </x-ui.card>

    {{-- =========================================================
        TOAST AND MODAL
    ========================================================== --}}
    <x-ui.card>

        <x-ui.section-header
            title="Toast and Modal"
            description="Gunakan tombol berikut untuk memeriksa notification dan modal."
            icon="🔔"
        />

        <div class="mt-6 flex flex-wrap gap-3">

            <button
                type="button"
                onclick="showToast('success', 'Data berhasil disimpan.')"
                class="app-btn border border-green-500/20 bg-green-500/10 text-green-300 hover:bg-green-500/20">

                Success Toast

            </button>

            <button
                type="button"
                onclick="showToast('error', 'Terjadi kesalahan ketika menyimpan data.')"
                class="app-btn border border-red-500/20 bg-red-500/10 text-red-300 hover:bg-red-500/20">

                Error Toast

            </button>

            <button
                type="button"
                onclick="showToast('warning', 'Periksa kembali data yang dimasukkan.')"
                class="app-btn border border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20">

                Warning Toast

            </button>

            <button
                type="button"
                onclick="showToast('info', 'Transaksi sedang diproses.')"
                class="app-btn border border-cyan-500/20 bg-cyan-500/10 text-cyan-300 hover:bg-cyan-500/20">

                Info Toast

            </button>

            <x-ui.primary-button
                onclick="openModal('previewModal')">

                Open Modal

            </x-ui.primary-button>

            <x-ui.danger-button
                onclick="openModal('previewConfirmationModal')">

                Open Confirmation

            </x-ui.danger-button>

        </div>

    </x-ui.card>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <x-tables.datatable
        title="Table Preview"
        description="Contoh table responsive menggunakan komponen reusable.">

        <x-tables.datatable-head>

            <x-tables.datatable-th>
                Produk
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Harga
            </x-tables.datatable-th>

            <x-tables.datatable-th>
                Status
            </x-tables.datatable-th>

            <x-tables.datatable-th align="right">
                Action
            </x-tables.datatable-th>

        </x-tables.datatable-head>

        <tbody>

            @foreach ([
                [
                    'name' => 'Mobile Legends 86 Diamonds',
                    'price' => 22000,
                    'status' => 'active',
                ],
                [
                    'name' => 'Free Fire 140 Diamonds',
                    'price' => 19000,
                    'status' => 'pending',
                ],
                [
                    'name' => 'Valorant 125 Points',
                    'price' => 16000,
                    'status' => 'inactive',
                ],
            ] as $product)

                <x-tables.datatable-row>

                    <x-tables.datatable-td>

                        <p class="font-black text-white">

                            {{ $product['name'] }}

                        </p>

                    </x-tables.datatable-td>

                    <x-tables.datatable-td>

                        Rp {{ number_format(
                            $product['price'],
                            0,
                            ',',
                            '.'
                        ) }}

                    </x-tables.datatable-td>

                    <x-tables.datatable-td>

                        <x-badges.status-badge
                            :status="$product['status']"
                        />

                    </x-tables.datatable-td>

                    <x-tables.datatable-td align="right">

                        <div class="flex justify-end gap-2">

                            <x-ui.icon-button
                                label="Edit">

                                ✏️

                            </x-ui.icon-button>

                            <x-ui.icon-button
                                label="Delete">

                                🗑️

                            </x-ui.icon-button>

                        </div>

                    </x-tables.datatable-td>

                </x-tables.datatable-row>

            @endforeach

        </tbody>

    </x-tables.datatable>

</section>

{{-- =============================================================
    PREVIEW MODAL
============================================================== --}}
<x-modals.modal
    id="previewModal"
    max-width="max-w-xl">

    <x-modals.modal-header
        title="Preview Modal"
        description="Modal reusable untuk form tambah dan edit."
        icon="🧩"
        close-modal-id="previewModal"
    />

    <x-modals.modal-body>

        <p class="text-sm leading-relaxed text-gray-300">

            Modal ini memiliki struktur header, body, dan footer yang seragam.

        </p>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button
            onclick="closeModal('previewModal')">

            Cancel

        </x-ui.secondary-button>

        <x-ui.primary-button
            onclick="
                showToast(
                    'success',
                    'Modal berhasil diuji.'
                );

                closeModal(
                    'previewModal'
                );
            ">

            Simpan

        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

<x-modals.confirmation-modal
    id="previewConfirmationModal"
    title="Hapus Data?"
    message="Data percobaan akan dianggap dihapus setelah Anda menekan tombol konfirmasi."
    confirm-text="Ya, Hapus"
    confirm-color="red"
/>

@endsection
