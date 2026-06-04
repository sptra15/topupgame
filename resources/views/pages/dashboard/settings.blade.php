@extends('layouts.dashboard')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    <x-ui.page-header
        title="Account Settings"
        description="Atur preferensi notifikasi, keamanan, dan tampilan akun kamu."
        icon="⚙️"/>

    <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-3">

        {{-- Left Menu --}}
        <div>

            <x-ui.card padding="p-4">

                <div class="space-y-2">

                    <button class="w-full rounded-2xl bg-violet-600 px-5 py-4 text-left">
                        Account Preferences
                    </button>

                    <button class="w-full rounded-2xl px-5 py-4 text-left transition hover:bg-white/5">
                        Notifications
                    </button>

                    <button class="w-full rounded-2xl px-5 py-4 text-left transition hover:bg-white/5">
                        Security
                    </button>

                    <button class="w-full rounded-2xl px-5 py-4 text-left transition hover:bg-white/5">
                        Privacy
                    </button>

                </div>

            </x-ui.card>

        </div>

        {{-- Settings --}}
        <div class="space-y-6 xl:col-span-2">

            <x-ui.card>

                <x-ui.section-header
                    title="Notification Preferences"
                    description="Pilih notifikasi yang ingin kamu terima."/>

                <div class="space-y-4">

                    @include('components.forms.checkbox',[
                        'label' => 'Email Transaction Updates',
                        'name' => 'email_transaction',
                        'description' => 'Terima informasi perubahan status transaksi melalui email.',
                        'checked' => true
                    ])

                    @include('components.forms.checkbox',[
                        'label' => 'Promo & Voucher',
                        'name' => 'promo_voucher',
                        'description' => 'Terima informasi promo dan voucher member terbaru.',
                        'checked' => true
                    ])

                    @include('components.forms.checkbox',[
                        'label' => 'Membership Updates',
                        'name' => 'membership_updates',
                        'description' => 'Terima informasi perubahan level dan benefit membership.',
                        'checked' => true
                    ])

                </div>

            </x-ui.card>

            <x-ui.card>

                <x-ui.section-header
                    title="Security Preferences"
                    description="Atur perlindungan tambahan untuk akun kamu."/>

                <div class="space-y-4">

                    @include('components.forms.checkbox',[
                        'label' => 'Login Notification',
                        'name' => 'login_notification',
                        'description' => 'Kirim email setiap kali akun login dari perangkat baru.',
                        'checked' => true
                    ])

                    @include('components.forms.checkbox',[
                        'label' => 'Email Verification for Wallet',
                        'name' => 'wallet_verification',
                        'description' => 'Gunakan konfirmasi email untuk transaksi wallet tertentu.',
                        'checked' => false
                    ])

                </div>

            </x-ui.card>

            <div class="flex flex-col justify-end gap-3 sm:flex-row">

                <x-ui.secondary-button>
                    Reset
                </x-ui.secondary-button>

                <x-ui.primary-button onclick="showToast('success','Pengaturan akun berhasil disimpan.')">
                    Save Settings
                </x-ui.primary-button>

            </div>

        </div>

    </div>

</section>

@endsection