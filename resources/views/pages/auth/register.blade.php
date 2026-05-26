@extends('layouts.auth')

@section('content')

<div class="w-full max-w-lg">

    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        {{-- Header --}}
        <div class="text-center mb-10">

            <h1 class="text-4xl font-black mb-4">
                Create Account
            </h1>

            <p class="text-gray-400">
                Daftar member dan nikmati promo eksklusif.
            </p>

        </div>

        {{-- Form --}}
        <form class="space-y-6">

            @include('components.forms.input',[
                'label' => 'Nama Lengkap',
                'name' => 'name',
                'placeholder' => 'Masukkan Nama Lengkap'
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

            @include('components.forms.input',[
                'label' => 'Password',
                'name' => 'password',
                'type' => 'password',
                'placeholder' => 'Masukkan Password'
            ])

            @include('components.forms.input',[
                'label' => 'Konfirmasi Password',
                'name' => 'password_confirmation',
                'type' => 'password',
                'placeholder' => 'Ulangi Password'
            ])

            @include('components.forms.checkbox',[
                'name' => 'agreement',
                'label' => 'Saya menyetujui syarat & ketentuan'
            ])

            <button
                class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 text-lg font-semibold">

                Register Sekarang

            </button>

        </form>

        {{-- Footer --}}
        <div class="mt-10 text-center text-gray-400">

            Sudah punya akun?

            <a href="/login"
                class="text-violet-400 hover:text-violet-300">

                Login

            </a>

        </div>

    </div>

</div>

@endsection