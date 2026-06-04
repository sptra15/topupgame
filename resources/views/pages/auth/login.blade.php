@extends('layouts.auth')

@section('content')

<div
    x-data="{
        email: '',
        password: '',
        remember: false,
        passwordVisible: false,

        submitLogin() {
            if (this.email.trim() === '') {
                showToast('warning', 'Masukkan email terlebih dahulu.');

                return;
            }

            if (!this.email.includes('@')) {
                showToast('warning', 'Format email belum valid.');

                return;
            }

            if (this.password.length < 8) {
                showToast('warning', 'Password minimal terdiri dari 8 karakter.');

                return;
            }

            showToast(
                'success',
                'Preview login berhasil. Authentication database akan dihubungkan pada tahap backend.'
            );
        }
    }"
    class="mx-auto grid w-full max-w-6xl grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_460px] lg:items-center lg:gap-10">

    {{-- =========================================================
        LEFT INFORMATION
    ========================================================== --}}
    <section class="min-w-0">

        <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-300 sm:px-4 sm:text-sm">

            <span class="shrink-0">
                🔐
            </span>

            <span class="truncate sm:whitespace-normal">
                Secure Account Access
            </span>

        </span>

        <h1 class="mt-5 text-4xl font-black leading-[1.1] sm:text-5xl lg:text-6xl">

            Selamat Datang

            <span class="gradient-text block">
                Kembali
            </span>

        </h1>

        <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">

            Login untuk melihat riwayat transaksi, mengecek status pesanan,
            mengakses membership, dan menikmati promo eksklusif.

        </p>

        {{-- Benefit --}}
        <div class="mt-7 grid grid-cols-1 gap-3 min-[440px]:grid-cols-2 sm:mt-8">

            @foreach([
                [
                    'icon' => '🧾',
                    'title' => 'Riwayat Transaksi',
                    'description' => 'Pantau pesanan dalam satu dashboard.',
                    'class' => 'bg-violet-500/20'
                ],
                [
                    'icon' => '⭐',
                    'title' => 'Promo Member',
                    'description' => 'Nikmati bonus dan penawaran khusus.',
                    'class' => 'bg-yellow-500/20'
                ],
                [
                    'icon' => '⚡',
                    'title' => 'Checkout Lebih Cepat',
                    'description' => 'Data transaksi lebih mudah dikelola.',
                    'class' => 'bg-cyan-500/20'
                ],
                [
                    'icon' => '🔒',
                    'title' => 'Akses Aman',
                    'description' => 'Kelola akun menggunakan email.',
                    'class' => 'bg-green-500/20'
                ],
            ] as $benefit)

                <article class="rounded-[22px] border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl text-xl {{ $benefit['class'] }}">

                        {{ $benefit['icon'] }}

                    </div>

                    <h2 class="mt-4 text-sm font-black sm:text-base">

                        {{ $benefit['title'] }}

                    </h2>

                    <p class="mt-2 text-xs leading-relaxed text-gray-400 sm:text-sm">

                        {{ $benefit['description'] }}

                    </p>

                </article>

            @endforeach

        </div>

        {{-- Guest Reminder --}}
        <article class="mt-5 rounded-[22px] border border-cyan-500/20 bg-cyan-500/10 p-4 sm:mt-6 sm:rounded-3xl sm:p-5">

            <div class="flex items-start gap-3">

                <div class="shrink-0 text-xl">
                    ℹ️
                </div>

                <div>

                    <h2 class="font-black text-cyan-300">
                        Tidak Wajib Login untuk Top Up
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-300">
                        Guest tetap dapat melakukan checkout dan mengecek status transaksi menggunakan invoice ID.
                    </p>

                    <a
                        href="{{ route('games.index') }}"
                        class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-cyan-300 transition hover:text-cyan-200">

                        Lanjut sebagai Guest →

                    </a>

                </div>

            </div>

        </article>

    </section>

    {{-- =========================================================
        LOGIN FORM
    ========================================================== --}}
    <section class="min-w-0">

        <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900/90 p-5 shadow-2xl backdrop-blur-xl sm:rounded-[36px] sm:p-7">

            <div class="flex items-start justify-between gap-4">

                <div class="min-w-0">

                    <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                        User Login
                    </p>

                    <h2 class="mt-2 text-2xl font-black sm:text-3xl">
                        Masuk ke Akun
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">
                        Gunakan email dan password yang sudah terdaftar.
                    </p>

                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                    🔐
                </div>

            </div>

            <form
                class="mt-6 space-y-5"
                @submit.prevent="submitLogin()">

                {{-- Email --}}
                <div>

                    <label
                        for="login_email"
                        class="block text-sm font-semibold text-gray-300">

                        Email

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    <div class="relative mt-3">

                        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                            ✉️
                        </div>

                        <input
                            id="login_email"
                            name="email"
                            x-model="email"
                            type="email"
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                    </div>

                </div>

                {{-- Password --}}
                <div>

                    <div class="flex items-center justify-between gap-3">

                        <label
                            for="login_password"
                            class="block text-sm font-semibold text-gray-300">

                            Password

                            <span class="text-red-400">
                                *
                            </span>

                        </label>

                        <a
                            href="{{ route('forgot-password') }}"
                            class="text-xs font-bold text-violet-400 transition hover:text-violet-300 sm:text-sm">

                            Lupa Password?

                        </a>

                    </div>

                    <div class="relative mt-3">

                        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                            🔑
                        </div>

                        <input
                            id="login_password"
                            name="password"
                            x-model="password"
                            :type="passwordVisible ? 'text' : 'password'"
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                        <button
                            type="button"
                            @click="passwordVisible = !passwordVisible"
                            :aria-label="passwordVisible
                                ? 'Sembunyikan password'
                                : 'Tampilkan password'"
                            class="absolute inset-y-0 right-3 flex items-center px-2 text-lg text-gray-400 transition hover:text-white">

                            <span x-text="passwordVisible ? '🙈' : '👁️'"></span>

                        </button>

                    </div>

                </div>

                {{-- Remember --}}
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <input
                        name="remember"
                        x-model="remember"
                        type="checkbox"
                        value="1"
                        class="mt-0.5 h-5 w-5 shrink-0 rounded border-white/20 bg-slate-950 text-violet-600 focus:ring-4 focus:ring-violet-500/20">

                    <span class="min-w-0">

                        <span class="block text-sm font-black">
                            Ingat Saya
                        </span>

                        <span class="mt-1 block text-xs leading-relaxed text-gray-500">
                            Simpan sesi login pada perangkat ini.
                        </span>

                    </span>

                </label>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-2xl bg-violet-600 px-5 py-4 text-sm font-bold transition hover:bg-violet-700 sm:text-base">

                    🔐 Login Sekarang

                </button>

            </form>

            {{-- Register --}}
            <div class="mt-6 border-t border-white/10 pt-5 text-center">

                <p class="text-sm text-gray-400">
                    Belum memiliki akun?
                </p>

                <a
                    href="{{ route('register') }}"
                    class="mt-3 inline-flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Buat Akun Baru

                </a>

            </div>

            {{-- Security --}}
            <div class="mt-5 flex items-start gap-3 rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

                <div class="shrink-0">
                    🔒
                </div>

                <p class="text-xs leading-relaxed text-gray-300">
                    Jangan membagikan password atau kode verifikasi kepada siapa pun.
                </p>

            </div>

        </article>

    </section>

</div>

@endsection