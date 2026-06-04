@extends('layouts.public')

@section('content')

<section class="py-16">

    <div class="max-w-7xl mx-auto px-4 space-y-10">

        <div>

            <h1 class="text-4xl sm:text-5xl font-black mb-4">
                UI Component Test
            </h1>

            <p class="text-gray-400">
                Halaman untuk mengecek button, badge, card, form, modal, dropdown, dan toast.
            </p>

        </div>

        {{-- Buttons --}}
        <x-ui.card>

            <x-ui.section-header
                title="Buttons"
                description="Primary, secondary, dan icon button."/>

            <div class="flex flex-wrap gap-4">

                <x-ui.primary-button onclick="showToast('success','Primary button clicked.')">
                    Primary Button
                </x-ui.primary-button>

                <x-ui.secondary-button onclick="showToast('warning','Secondary button clicked.')">
                    Secondary Button
                </x-ui.secondary-button>

                <x-ui.icon-button
                    onclick="showToast('success','Icon button clicked.')"
                    label="Refresh">

                    🔄

                </x-ui.icon-button>

            </div>

        </x-ui.card>

        {{-- Badges --}}
        <x-ui.card>

            <x-ui.section-header
                title="Badges"
                description="Status dan membership badge."/>

            <div class="flex flex-wrap gap-3">

                @foreach(['active','inactive','success','pending','processing','failed','expired','draft','published','suspended','critical'] as $status)

                    @include('components.badges.status-badge',[
                        'status' => $status
                    ])

                @endforeach

            </div>

            <div class="flex flex-wrap gap-3 mt-6">

                @foreach(['bronze','gold','platinum'] as $level)

                    @include('components.badges.membership-badge',[
                        'level' => $level
                    ])

                @endforeach

            </div>

        </x-ui.card>

        {{-- Forms --}}
        <x-ui.card>

            <x-ui.section-header
                title="Forms"
                description="Input, select, textarea, checkbox."/>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                @include('components.forms.input',[
                    'label' => 'Nama',
                    'name' => 'name',
                    'placeholder' => 'Masukkan nama'
                ])

                <div>

                    <label class="block mb-3 font-semibold">
                        Select
                    </label>

                    <select class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4">
                        <option>Option 1</option>
                        <option>Option 2</option>
                    </select>

                </div>

                <div class="md:col-span-2">

                    @include('components.forms.textarea',[
                        'label' => 'Description',
                        'name' => 'description',
                        'placeholder' => 'Masukkan deskripsi'
                    ])

                </div>

            </div>

        </x-ui.card>

        {{-- Modal --}}
        <x-ui.card>

            <x-ui.section-header
                title="Modal"
                description="Modal reusable."/>

            <div class="flex flex-wrap gap-4">

                <x-ui.primary-button onclick="openModal('testModal')">
                    Open Modal
                </x-ui.primary-button>

                <x-ui.secondary-button onclick="openModal('testConfirmModal')">
                    Open Confirm Modal
                </x-ui.secondary-button>

            </div>

        </x-ui.card>

    </div>

</section>

{{-- Test Modal --}}
<x-modals.modal id="testModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Test Modal
        </h2>

        <p class="text-gray-400 mt-2">
            Ini adalah contoh modal reusable.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <p class="text-gray-400 leading-relaxed">
            Modal ini digunakan untuk create, edit, preview, upload, dan detail data.
        </p>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button onclick="closeModal()">
            Close
        </x-ui.secondary-button>

        <x-ui.primary-button onclick="showToast('success','Modal action success.'); closeModal();">
            Save
        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

<x-modals.confirmation-modal
    id="testConfirmModal"
    title="Confirm Action"
    message="Apakah kamu yakin ingin menjalankan aksi ini?"
    confirmText="Ya, Lanjutkan"
    confirmColor="violet"/>

@endsection