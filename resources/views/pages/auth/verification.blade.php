@extends('layouts.auth')

@section('content')

<div class="w-full max-w-md">

    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10 text-center">

        {{-- Icon --}}
        <div class="w-28 h-28 rounded-full bg-green-500/10 flex items-center justify-center mx-auto mb-8">

            <div class="text-5xl">
                ✅
            </div>

        </div>

        {{-- Text --}}
        <h1 class="text-4xl font-black mb-5">
            Email Verified
        </h1>

        <p class="text-gray-400 leading-relaxed mb-10">

            Akun kamu berhasil diverifikasi.
            Sekarang kamu bisa login dan mulai top up.

        </p>

        <a href="/login"
            class="inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 text-lg font-semibold">

            Login Sekarang

        </a>

    </div>

</div>

@endsection