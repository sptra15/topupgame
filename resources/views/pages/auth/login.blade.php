@extends('layouts.auth')

@section('content')

<div class="w-full max-w-md">

    {{-- Card --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        {{-- Header --}}
        <div class="text-center mb-10">

            <h1 class="text-4xl font-black mb-4">
                Welcome Back
            </h1>

            <p class="text-gray-400">
                Login untuk melanjutkan transaksi.
            </p>

        </div>

        {{-- Form --}}
        <form class="space-y-6">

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

            <div class="flex items-center justify-between text-sm">

                <label class="flex items-center gap-3">

                    <input type="checkbox"
                        class="rounded bg-slate-800 border-white/10">

                    Remember Me

                </label>

                <a href="/forgot-password"
                    class="text-violet-400 hover:text-violet-300">

                    Forgot Password?

                </a>

            </div>

            <button
                class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 text-lg font-semibold">

                Login

            </button>

        </form>

        {{-- Footer --}}
        <div class="mt-10 text-center text-gray-400">

            Belum punya akun?

            <a href="/register"
                class="text-violet-400 hover:text-violet-300">

                Register

            </a>

        </div>

    </div>

</div>

@endsection