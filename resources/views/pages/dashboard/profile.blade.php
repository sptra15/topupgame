@extends('layouts.dashboard')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Profile
        </h1>

        <p class="text-gray-400 text-lg">
            Kelola informasi profil akun kamu.
        </p>

    </div>

    <div class="grid lg:grid-cols-3 gap-8">

        {{-- Left --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8 h-fit">

            <div class="text-center">

                <img
                    src="https://i.pravatar.cc/300"
                    class="w-40 h-40 rounded-full object-cover mx-auto mb-6 border-4 border-violet-500">

                <h2 class="text-3xl font-black mb-2">
                    User Gaming
                </h2>

                <p class="text-gray-400 mb-6">
                    user@email.com
                </p>

                @include('components.badges.membership-badge',[
                    'level' => 'gold'
                ])

            </div>

            <div class="border-t border-white/10 mt-8 pt-8 space-y-5">

                <div class="flex justify-between">

                    <span class="text-gray-400">
                        Total Transaksi
                    </span>

                    <span class="font-semibold">
                        128
                    </span>

                </div>

                <div class="flex justify-between">

                    <span class="text-gray-400">
                        Join Date
                    </span>

                    <span class="font-semibold">
                        Mei 2026
                    </span>

                </div>

                <div class="flex justify-between">

                    <span class="text-gray-400">
                        Status
                    </span>

                    @include('components.badges.status-badge',[
                        'status' => 'active'
                    ])

                </div>

            </div>

        </div>

        {{-- Right --}}
        <div class="lg:col-span-2 bg-slate-900 border border-white/10 rounded-[40px] p-10">

            <h2 class="text-3xl font-black mb-10">
                Edit Profile
            </h2>

            <form class="space-y-6">

                @include('components.forms.input',[
                    'label' => 'Nama Lengkap',
                    'name' => 'name',
                    'placeholder' => 'Masukkan Nama'
                ])

                @include('components.forms.input',[
                    'label' => 'Username',
                    'name' => 'username',
                    'placeholder' => 'Masukkan Username'
                ])

                @include('components.forms.input',[
                    'label' => 'Email',
                    'name' => 'email',
                    'type' => 'email',
                    'placeholder' => 'Masukkan Email'
                ])

                @include('components.forms.textarea',[
                    'label' => 'Bio',
                    'name' => 'bio',
                    'placeholder' => 'Tulis bio singkat'
                ])

                <button
                    class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 font-semibold">

                    Simpan Perubahan

                </button>

            </form>

        </div>

    </div>

</section>

@endsection