@extends('layouts.auth')

@section('content')

<div class="w-full max-w-md">

    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        {{-- Header --}}
        <div class="text-center mb-10">

            <h1 class="text-4xl font-black mb-4">
                Forgot Password
            </h1>

            <p class="text-gray-400">
                Masukkan email untuk reset password.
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

            <button
                class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 text-lg font-semibold">

                Kirim Link Reset

            </button>

        </form>

        <div class="mt-8 text-center">

            <a href="/login"
                class="text-violet-400 hover:text-violet-300">

                ← Kembali Login

            </a>

        </div>

    </div>

</div>

@endsection