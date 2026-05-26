@extends('layouts.dashboard')

@section('content')

<section class="space-y-8">

    {{-- Header --}}
    <div>

        <h1 class="text-5xl font-black mb-4">
            Settings
        </h1>

        <p class="text-gray-400 text-lg">
            Kelola pengaturan akun anda.
        </p>

    </div>

    {{-- Tabs --}}
    <x-tabs.tabs>

        {{-- Navigation --}}
        <x-slot name="nav">

            <x-tabs.tab-button
                tab="profileTab"
                :active="true">

                Profile

            </x-tabs.tab-button>

            <x-tabs.tab-button
                tab="securityTab">

                Security

            </x-tabs.tab-button>

            <x-tabs.tab-button
                tab="notificationsTab">

                Notifications

            </x-tabs.tab-button>

            <x-tabs.tab-button
                tab="appearanceTab">

                Appearance

            </x-tabs.tab-button>

        </x-slot>

        {{-- Profile Tab --}}
        <x-tabs.tab-content
            id="profileTab"
            :active="true">

            <div
                class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

                <h2 class="text-3xl font-black mb-8">
                    Profile Settings
                </h2>

                <div class="grid md:grid-cols-2 gap-6">

                    @include('components.forms.input',[
                        'label' => 'Full Name',
                        'name' => 'name',
                        'placeholder' => 'Masukkan nama'
                    ])

                    @include('components.forms.input',[
                        'label' => 'Email',
                        'name' => 'email',
                        'placeholder' => 'Masukkan email'
                    ])

                </div>

            </div>

        </x-tabs.tab-content>

        {{-- Security Tab --}}
        <x-tabs.tab-content id="securityTab">

            <div
                class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

                <h2 class="text-3xl font-black mb-8">
                    Security Settings
                </h2>

                <div class="space-y-6">

                    @include('components.forms.input',[
                        'label' => 'Password Lama',
                        'name' => 'old_password',
                        'placeholder' => 'Masukkan password lama'
                    ])

                    @include('components.forms.input',[
                        'label' => 'Password Baru',
                        'name' => 'new_password',
                        'placeholder' => 'Masukkan password baru'
                    ])

                </div>

            </div>

        </x-tabs.tab-content>

        {{-- Notifications Tab --}}
        <x-tabs.tab-content id="notificationsTab">

            <div
                class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

                <h2 class="text-3xl font-black mb-8">
                    Notification Settings
                </h2>

                <div class="space-y-5">

                    <div
                        class="flex items-center justify-between p-5 rounded-3xl bg-white/5">

                        <div>

                            <h3 class="font-bold mb-2">
                                Email Notifications
                            </h3>

                            <p class="text-sm text-gray-400">
                                Terima notifikasi melalui email.
                            </p>

                        </div>

                        <input type="checkbox" class="w-6 h-6">

                    </div>

                </div>

            </div>

        </x-tabs.tab-content>

        {{-- Appearance Tab --}}
        <x-tabs.tab-content id="appearanceTab">

            <div
                class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

                <h2 class="text-3xl font-black mb-8">
                    Appearance Settings
                </h2>

                <div class="grid md:grid-cols-3 gap-5">

                    <div
                        class="p-6 rounded-3xl bg-white/5 border border-violet-500">

                        <div
                            class="h-40 rounded-2xl bg-slate-950 mb-5">
                        </div>

                        <h3 class="font-bold">
                            Dark Mode
                        </h3>

                    </div>

                    <div
                        class="p-6 rounded-3xl bg-white/5 border border-white/10">

                        <div
                            class="h-40 rounded-2xl bg-gray-100 mb-5">
                        </div>

                        <h3 class="font-bold text-black">
                            Light Mode
                        </h3>

                    </div>

                </div>

            </div>

        </x-tabs.tab-content>

    </x-tabs.tabs>

</section>

@endsection