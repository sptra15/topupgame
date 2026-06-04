@extends('layouts.auth')

@section('content')

<div
    x-data="{
        email: '',

        submitResetRequest() {
            if (!this.email.includes('@')) {
                showToast('warning', 'Masukkan email yang valid terlebih dahulu.');

                return;
            }

            showToast(
                'success',
                'Preview reset password berhasil. Link reset akan dikirim melalui email setelah backend terhubung.'
            );
        }
    }"
    class="mx-auto grid w-full max-w-5xl grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_440px] lg:items-center lg:gap-10">

    {{-- =========================================================
        LEFT INFORMATION
    ========================================================== --}}
    <section class="min-w-0">

        <span class="inline-flex max-w-full items-center gap-2 rounded-full border border-cyan-500/20 bg-cyan-500/10 px-3 py-2 text-xs font-semibold text-cyan-300 sm:px-4 sm:text-sm">

            <span class="shrink-0">
                🔑
            </span>

            <span class="truncate sm:whitespace-normal">
                Password Recovery
            </span>

        </span>

        <h1 class="mt-5 text-4xl font-black leading-[1.1] sm:text-5xl lg:text-6xl">

            Lupa Password?

            <span class="gradient-text block">
                Tidak Masalah
            </span>

        </h1>

        <p class="mt-5 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-base lg:text-lg">

            Masukkan email akunmu. Kami akan mengirimkan link untuk membuat password baru.

        </p>

        {{-- Steps --}}
        <div class="mt-7 space-y-3 sm:mt-8">

            @foreach([
                [
                    'step' => '01',
                    'title' => 'Masukkan Email',
                    'description' => 'Gunakan email yang terdaftar pada akun.'
                ],
                [
                    'step' => '02',
                    'title' => 'Periksa Inbox',
                    'description' => 'Buka link reset password yang dikirim melalui email.'
                ],
                [
                    'step' => '03',
                    'title' => 'Buat Password Baru',
                    'description' => 'Gunakan password kuat dan jangan membagikannya.'
                ],
            ] as $item)

                <article class="flex items-start gap-4 rounded-[22px] border border-white/10 bg-white/5 p-4 backdrop-blur-xl sm:rounded-3xl sm:p-5">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xs font-black text-cyan-300">

                        {{ $item['step'] }}

                    </div>

                    <div>

                        <h2 class="font-black">
                            {{ $item['title'] }}
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-400">
                            {{ $item['description'] }}
                        </p>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

    {{-- =========================================================
        RESET FORM
    ========================================================== --}}
    <section class="min-w-0">

        <article class="overflow-hidden rounded-[26px] border border-white/10 bg-slate-900/90 p-5 shadow-2xl backdrop-blur-xl sm:rounded-[36px] sm:p-7">

            <div class="flex items-start justify-between gap-4">

                <div class="min-w-0">

                    <p class="text-xs font-semibold text-cyan-400 sm:text-sm">
                        Reset Password
                    </p>

                    <h2 class="mt-2 text-2xl font-black sm:text-3xl">
                        Kirim Link Reset
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">
                        Link reset password akan dikirim melalui email.
                    </p>

                </div>

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 text-xl sm:h-14 sm:w-14 sm:text-2xl">
                    ✉️
                </div>

            </div>

            <form
                class="mt-6 space-y-5"
                @submit.prevent="submitResetRequest()">

                <div>

                    <label
                        for="forgot_email"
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
                            id="forgot_email"
                            name="email"
                            x-model="email"
                            type="email"
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="w-full rounded-2xl border border-white/10 bg-white/5 py-4 pl-11 pr-4 text-sm text-white placeholder:text-gray-500 transition focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-500/20 sm:text-base">

                    </div>

                </div>

                <button
                    type="submit"
                    class="w-full rounded-2xl bg-cyan-600 px-5 py-4 text-sm font-bold transition hover:bg-cyan-700 sm:text-base">

                    ✉️ Kirim Link Reset Password

                </button>

            </form>

            <div class="mt-6 border-t border-white/10 pt-5">

                <a
                    href="{{ route('login') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold transition hover:bg-white/10">

                    ← Kembali ke Login

                </a>

            </div>

            <div class="mt-5 flex items-start gap-3 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4">

                <div class="shrink-0">
                    ⚠️
                </div>

                <p class="text-xs leading-relaxed text-gray-300">
                    Jangan membagikan link reset password kepada orang lain.
                </p>

            </div>

        </article>

    </section>

</div>

@endsection