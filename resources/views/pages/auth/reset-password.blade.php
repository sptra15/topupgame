@extends('layouts.auth')

@section('content')

<div
    x-data="{
        password: '',
        passwordVisible: false,
        confirmationVisible: false,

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

            if (
                this.password.match(/[A-Z]/) &&
                this.password.match(/[0-9]/)
            ) {
                return {
                    label: 'Kuat',
                    width: '100%',
                    className: 'bg-green-500',
                    textClass: 'text-green-400'
                };
            }

            return {
                label: 'Cukup',
                width: '70%',
                className: 'bg-yellow-500',
                textClass: 'text-yellow-400'
            };
        }
    }"
    class="mx-auto w-full max-w-xl">

    <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900/90 p-5 shadow-2xl backdrop-blur-xl sm:rounded-[36px] sm:p-7">

        <div class="flex items-start justify-between gap-4">

            <div class="min-w-0">

                <p class="text-xs font-semibold text-violet-400 sm:text-sm">
                    Password Recovery
                </p>

                <h1 class="mt-2 text-2xl font-black sm:text-3xl">
                    Buat Password Baru
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-gray-400">
                    Masukkan password baru untuk mengamankan akun Anda.
                </p>

            </div>

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                🔐
            </div>

        </div>

        <div class="mt-6">

            @include('components.auth.feedback')

        </div>

        <form
            action="{{ route('password.update') }}"
            method="POST"
            class="space-y-5">

            @csrf

            <input
                name="token"
                type="hidden"
                value="{{ $token }}">

            {{-- Email --}}
            <div>

                <label
                    for="reset_email"
                    class="block text-sm font-semibold text-gray-300">

                    Email Akun

                    <span class="text-red-400">
                        *
                    </span>

                </label>

                <div class="relative mt-3">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                        ✉️
                    </div>

                    <input
                        id="reset_email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        autocomplete="email"
                        placeholder="email@example.com"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                </div>

            </div>

            {{-- Password --}}
            <div>

                <label
                    for="reset_password"
                    class="block text-sm font-semibold text-gray-300">

                    Password Baru

                    <span class="text-red-400">
                        *
                    </span>

                </label>

                <div class="relative mt-3">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                        🔑
                    </div>

                    <input
                        id="reset_password"
                        name="password"
                        x-model="password"
                        :type="passwordVisible ? 'text' : 'password'"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                    <button
                        type="button"
                        @click="passwordVisible = !passwordVisible"
                        class="absolute inset-y-0 right-3 flex items-center px-2 text-lg text-gray-400 transition hover:text-white">

                        <span x-text="passwordVisible ? '🙈' : '👁️'"></span>

                    </button>

                </div>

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

            {{-- Password Confirmation --}}
            <div>

                <label
                    for="reset_password_confirmation"
                    class="block text-sm font-semibold text-gray-300">

                    Konfirmasi Password Baru

                    <span class="text-red-400">
                        *
                    </span>

                </label>

                <div class="relative mt-3">

                    <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-base">
                        🔐
                    </div>

                    <input
                        id="reset_password_confirmation"
                        name="password_confirmation"
                        :type="confirmationVisible ? 'text' : 'password'"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        required
                        class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-14 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                    <button
                        type="button"
                        @click="confirmationVisible = !confirmationVisible"
                        class="absolute inset-y-0 right-3 flex items-center px-2 text-lg text-gray-400 transition hover:text-white">

                        <span x-text="confirmationVisible ? '🙈' : '👁️'"></span>

                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="w-full rounded-2xl bg-violet-600 px-5 py-4 text-sm font-bold transition hover:bg-violet-700 sm:text-base">

                🔐 Simpan Password Baru

            </button>

        </form>

        <div class="mt-6 border-t border-white/10 pt-5">

            <a
                href="{{ route('login') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                ← Kembali ke Login

            </a>

        </div>

    </article>

</div>

@endsection
