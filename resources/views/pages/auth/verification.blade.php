@extends('layouts.auth')

@section('content')

<div class="mx-auto w-full max-w-xl text-center">

    <div class="mx-auto mb-6 flex h-28 w-28 items-center justify-center rounded-full bg-cyan-500/20 text-6xl">
        📩
    </div>

    <span class="mb-5 inline-flex rounded-full border border-cyan-500/20 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-400">
        Email Verification
    </span>

    <h1 class="text-3xl font-black sm:text-4xl">
        Verifikasi Email Anda
    </h1>

    <p class="mx-auto mt-4 max-w-md leading-relaxed text-gray-400">
        Sistem telah membuat link verifikasi email. Buka email atau file log aplikasi,
        lalu klik link tersebut untuk mengaktifkan akses dashboard.
    </p>

    <div class="mt-6 text-left">

        @include('components.auth.feedback')

    </div>

    <div class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-5">

        <p class="text-sm text-gray-400">
            Email tujuan
        </p>

        <h2 class="mt-2 wrap-break-word font-black text-violet-400">
            {{ $user->email }}
        </h2>

    </div>

    <div class="mt-8 space-y-4">

        <form
            action="{{ route('verification.send') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="w-full rounded-2xl bg-violet-600 px-6 py-4 font-bold transition hover:bg-violet-700">

                Kirim Ulang Email Verifikasi

            </button>

        </form>

        <form
            action="{{ route('logout') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="block w-full rounded-2xl border border-white/10 px-6 py-4 text-center font-bold transition hover:bg-white/5">

                Logout dan Kembali ke Homepage

            </button>

        </form>

    </div>

    <div class="mt-8 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5 text-left">

        <div class="flex items-start gap-4">

            <div class="text-2xl">
                ⚠️
            </div>

            <div>

                <h3 class="mb-1 font-bold text-yellow-400">
                    Tidak menemukan email?
                </h3>

                <p class="text-sm leading-relaxed text-gray-300">
                    Saat development lokal, periksa file
                    <strong>storage/logs/laravel.log</strong>.
                    Ketika website sudah online, mail driver dapat diganti menjadi SMTP.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
