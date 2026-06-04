@extends('layouts.auth')

@section('content')

<div
    x-data="{
        name: '',
        email: '',
        password: '',
        passwordConfirmation: '',
        termsAccepted: false,

        passwordVisible: false,
        confirmationVisible: false,

        submitRegister() {
            if (this.name.trim().length < 3) {
                showToast('warning', 'Nama minimal terdiri dari 3 karakter.');

                return;
            }

            if (!this.email.includes('@')) {
                showToast('warning', 'Masukkan email yang valid.');

                return;
            }

            if (this.password.length < 8) {
                showToast('warning', 'Password minimal terdiri dari 8 karakter.');

                return;
            }

            if (this.password !== this.passwordConfirmation) {
                showToast('warning', 'Konfirmasi password belum sesuai.');

                return;
            }

            if (!this.termsAccepted) {
                showToast('warning', 'Setujui syarat dan ketentuan terlebih dahulu.');

                return;
            }

            showToast(
                'success',
                'Preview register berhasil. Penyimpanan akun akan dihubungkan pada tahap backend.'
            );
        },

        passwordStrength() {
            if (this.password.length === 0) {
                return {
                    label: 'Belum diisi',
                    width: '0%',
                    className: 'bg-gray-500',
                    textClass: 'text-gray-500'
                };
            }

            if (this.password.length < 8) {
                return {
                    label: 'Lemah',
                    width: '35%',
                    className: 'bg-red-500',
                    textClass: 'text-red-400'
                };
            }

            const hasNumber = /\d/.test(this.password);
            const hasUppercase = /[A-Z]/.test(this.password);
            const hasSymbol = /[^A-Za-z0-9]/.test(this.password);

            if (hasNumber && hasUppercase && hasSymbol) {
                return {
                    label: 'Kuat',
                    width: '100%',
                    className: 'bg-green-500',
                    textClass: 'text-green-400'
                };
            }

            return {
                label: 'Sedang',
                width: '65%',
                className: 'bg-yellow-500',
                textClass: 'text-yellow-400'
            };
        }
    }"
    class="mx-auto grid w-full max-w-6xl grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_500px] lg:items-center lg:gap-10">

    {{-- =========================================================
        LEFT INFORMATION
    ========================================================== --}}
    <section class="min-w-0">

        <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-semibold text-violet-300 sm:px-4 sm:text-sm">

            <span class="shrink-0">
                ⭐
            </span>

            <span class="truncate sm:whitespace-normal">
                Join TopUp Game Membership
            </span>

        </span>

        <h1 class="mt-5 text-4xl font-black leading-[1.1] sm:text-5xl lg:text-6xl">

            Buat Akun dan

            <span class="gradient-text block">
                Nikmati Keuntungannya
            </span>

        </h1>

        <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">

            Daftar menggunakan email untuk menyimpan riwayat transaksi,
            mengakses dashboard, dan memperoleh promo membership.

        </p>

        {{-- Benefits --}}
        <div class="mt-7 space-y-3 sm:mt-8">

            @foreach([
                [
                    'icon' => '🧾',
                    'title' => 'Riwayat Transaksi Tersimpan',
                    'description' => 'Semua pesanan dapat dilihat melalui dashboard.'
                ],
                [
                    'icon' => '🎁',
                    'title' => 'Promo dan Cashback Member',
                    'description' => 'Nikmati penawaran yang tidak tersedia untuk guest.'
                ],
                [
                    'icon' => '⚡',
                    'title' => 'Checkout Lebih Praktis',
                    'description' => 'Kelola pesanan dengan lebih mudah.'
                ],
                [
                    'icon' => '🔒',
                    'title' => 'Pendaftaran Tanpa Nomor HP',
                    'description' => 'Cukup gunakan nama, email, dan password.'
                ],
            ] as $benefit)

                <article class="flex items-start gap-4 rounded-[22px] border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl">

                        {{ $benefit['icon'] }}

                    </div>

                    <div class="min-w-0">

                        <h2 class="font-black">
                            {{ $benefit['title'] }}
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-400">
                            {{ $benefit['description'] }}
                        </p>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

    {{-- =========================================================
        REGISTER FORM
    ========================================================== --}}
    <section class="min-w-0">

        <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900/90 p-5 shadow-2xl backdrop-blur-xl sm:rounded-[36px] sm:p-7">

            <div class="flex items-start justify-between gap-4">

                <div class="min-w-0">

                    <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                        User Registration
                    </p>

                    <h2 class="mt-2 text-2xl font-black sm:text-3xl">
                        Daftar Akun Baru
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">
                        Lengkapi data berikut untuk membuat akun.
                    </p>

                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                    👤
                </div>

            </div>

            <form
                class="mt-6 space-y-5"
                @submit.prevent="submitRegister()">

                {{-- Name --}}
                <div>

                    <label
                        for="register_name"
                        class="block text-sm font-semibold text-gray-300">

                        Nama Lengkap

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    <div class="relative mt-3">

                        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                            👤
                        </div>

                        <input
                            id="register_name"
                            name="name"
                            x-model="name"
                            type="text"
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                    </div>

                </div>

                {{-- Email --}}
                <div>

                    <label
                        for="register_email"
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
                            id="register_email"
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

                    <label
                        for="register_password"
                        class="block text-sm font-semibold text-gray-300">

                        Password

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    <div class="relative mt-3">

                        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                            🔑
                        </div>

                        <input
                            id="register_password"
                            name="password"
                            x-model="password"
                            :type="passwordVisible ? 'text' : 'password'"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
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

                    {{-- Password Strength --}}
                    <div class="mt-3">

                        <div class="flex items-center justify-between gap-3 text-xs">

                            <span class="text-gray-500">
                                Kekuatan password
                            </span>

                            <span
                                x-text="passwordStrength().label"
                                :class="passwordStrength().textClass"
                                class="font-black">
                            </span>

                        </div>

                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10">

                            <div
                                :style="`width: ${passwordStrength().width}`"
                                :class="passwordStrength().className"
                                class="h-full rounded-full transition-all duration-300">
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Confirmation --}}
                <div>

                    <label
                        for="register_password_confirmation"
                        class="block text-sm font-semibold text-gray-300">

                        Konfirmasi Password

                        <span class="text-red-400">
                            *
                        </span>

                    </label>

                    <div class="relative mt-3">

                        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                            🔐
                        </div>

                        <input
                            id="register_password_confirmation"
                            name="password_confirmation"
                            x-model="passwordConfirmation"
                            :type="confirmationVisible ? 'text' : 'password'"
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                        <button
                            type="button"
                            @click="confirmationVisible = !confirmationVisible"
                            :aria-label="confirmationVisible
                                ? 'Sembunyikan password'
                                : 'Tampilkan password'"
                            class="absolute inset-y-0 right-3 flex items-center px-2 text-lg text-gray-400 transition hover:text-white">

                            <span x-text="confirmationVisible ? '🙈' : '👁️'"></span>

                        </button>

                    </div>

                </div>

                {{-- Terms --}}
                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 transition hover:bg-white/10">

                    <input
                        name="terms"
                        x-model="termsAccepted"
                        type="checkbox"
                        value="1"
                        class="mt-0.5 h-5 w-5 shrink-0 rounded border-white/20 bg-slate-950 text-violet-600 focus:ring-4 focus:ring-violet-500/20">

                    <span class="min-w-0 text-sm leading-relaxed text-gray-400">

                        Saya menyetujui

                        <button
                            type="button"
                            onclick="showToast('info', 'Syarat dan ketentuan akan tersedia setelah CMS terhubung.')"
                            class="font-bold text-violet-400 transition hover:text-violet-300">

                            Syarat & Ketentuan

                        </button>

                        serta

                        <button
                            type="button"
                            onclick="showToast('info', 'Kebijakan privasi akan tersedia setelah CMS terhubung.')"
                            class="font-bold text-violet-400 transition hover:text-violet-300">

                            Kebijakan Privasi

                        </button>

                        website.

                    </span>

                </label>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-2xl bg-violet-600 px-5 py-4 text-sm font-bold transition hover:bg-violet-700 sm:text-base">

                    👤 Buat Akun Sekarang

                </button>

            </form>

            {{-- Login --}}
            <div class="mt-6 border-t border-white/10 pt-5 text-center">

                <p class="text-sm text-gray-400">
                    Sudah memiliki akun?
                </p>

                <a
                    href="{{ route('login') }}"
                    class="mt-3 inline-flex w-full items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    Login ke Akun

                </a>

            </div>

        </article>

    </section>

</div>

@endsection