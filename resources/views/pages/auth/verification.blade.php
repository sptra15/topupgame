@extends('layouts.auth')

@section('content')

<div class="text-center">

    {{-- Icon --}}
    <div class="mx-auto mb-6 flex h-28 w-28 items-center justify-center rounded-full bg-cyan-500/20 text-6xl">
        📩
    </div>

    {{-- Header --}}
    <span class="mb-5 inline-flex rounded-full border border-cyan-500/20 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-400">
        Email Verification
    </span>

    <h1 class="text-3xl font-black sm:text-4xl">
        Verifikasi Email Kamu
    </h1>

    <p class="mx-auto mt-4 max-w-md leading-relaxed text-gray-400">
        Kami telah mengirimkan link verifikasi ke email kamu. Silakan buka email dan klik link tersebut untuk mengaktifkan akun.
    </p>

    <div class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-5">

        <p class="text-sm text-gray-400">
            Email tujuan
        </p>

        <h3 class="mt-2 font-black text-violet-400 wrap-break-word">
            user@email.com
        </h3>

    </div>

    <div class="mt-8 space-y-4">

        <button
            type="button"
            onclick="showToast('info','Email verifikasi berhasil dikirim ulang.')"
            class="w-full rounded-2xl bg-violet-600 px-6 py-4 font-bold transition hover:bg-violet-700">

            Kirim Ulang Email Verifikasi

        </button>

        <a
            href="/login"
            class="block w-full rounded-2xl border border-white/10 px-6 py-4 text-center font-bold transition hover:bg-white/5">

            Kembali ke Login

        </a>

    </div>

    <div class="mt-8 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5 text-left">

        <div class="flex items-start gap-4">

            <div class="text-2xl">
                ⚠️
            </div>

            <div>

                <h3 class="mb-1 font-bold text-yellow-400">
                    Tidak menerima email?
                </h3>

                <p class="text-sm leading-relaxed text-gray-300">
                    Periksa folder spam atau tunggu beberapa menit sebelum mengirim ulang email verifikasi.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection