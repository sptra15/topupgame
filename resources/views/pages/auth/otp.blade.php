@extends('layouts.auth')

@section('content')

<div class="w-full max-w-md">

    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-10">

        {{-- Header --}}
        <div class="text-center mb-10">

            <h1 class="text-4xl font-black mb-4">
                Verifikasi OTP
            </h1>

            <p class="text-gray-400">
                Masukkan kode OTP yang telah dikirim.
            </p>

        </div>

        {{-- OTP BOX --}}
        <div class="flex justify-center gap-4 mb-10">

            @for($i = 0; $i < 4; $i++)

            <input
                type="text"
                maxlength="1"
                class="w-16 h-16 rounded-2xl bg-slate-950 border border-white/10 text-center text-2xl font-bold focus:outline-none focus:border-violet-500">

            @endfor

        </div>

        <button
            class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 text-lg font-semibold mb-6">

            Verifikasi

        </button>

        <div class="text-center text-gray-400">

            Tidak menerima OTP?

            <a href="#"
                class="text-violet-400 hover:text-violet-300">

                Kirim Ulang

            </a>

        </div>

    </div>

</div>

@endsection