@extends('layouts.dashboard')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden">

    {{-- Header --}}
    <div>

        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400 sm:text-sm">
            Account Settings
        </p>

        <h1 class="mt-2 text-3xl font-black sm:text-4xl">
            Profile Saya
        </h1>

        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Perbarui informasi akun dan pengaturan keamanan.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[330px_minmax(0,1fr)]">

        {{-- Profile Summary --}}
        <aside class="min-w-0 space-y-6">

            <article class="rounded-[26px] border border-violet-500/20 bg-violet-500/10 p-5 text-center sm:rounded-[34px] sm:p-6">

                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[26px] bg-violet-600 text-3xl font-black">

                    U

                </div>

                <h2 class="mt-5 truncate text-xl font-black">

                    User TopUp Game

                </h2>

                <p class="mt-2 wrap-break-word text-sm text-gray-400">

                    user@example.com

                </p>

                <span class="mt-4 inline-flex rounded-full border border-yellow-500/20 bg-yellow-500/10 px-4 py-2 text-xs font-bold text-yellow-400">

                    ⭐ Regular User

                </span>

                <button
                    type="button"
                    onclick="showToast('info', 'Upload foto profile akan dihubungkan pada tahap backend.')"
                    class="mt-5 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-bold transition hover:bg-white/10">

                    📷 Ubah Foto Profile

                </button>

            </article>

            <article class="rounded-[26px] border border-yellow-500/20 bg-yellow-500/10 p-5 sm:rounded-[34px]">

                <h2 class="font-black text-yellow-300">
                    Upgrade Membership
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">
                    Nikmati harga member dan promo eksklusif.
                </p>

                <button
                    type="button"
                    onclick="showToast('info', 'Upgrade member akan dihubungkan pada tahap backend.')"
                    class="mt-4 w-full rounded-2xl bg-yellow-500 px-4 py-3 text-sm font-bold text-black transition hover:bg-yellow-600">

                    Upgrade Sekarang

                </button>

            </article>

        </aside>

        {{-- Forms --}}
        <div class="min-w-0 space-y-6">

            {{-- Profile Information --}}
            <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">

                <h2 class="text-xl font-black sm:text-2xl">
                    Informasi Profile
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan data yang valid agar informasi akun selalu akurat.
                </p>

                <form class="mt-6 space-y-5">

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>

                            <label
                                for="profile_name"
                                class="block text-sm font-semibold text-gray-300">

                                Nama Lengkap

                            </label>

                            <input
                                id="profile_name"
                                name="profile_name"
                                type="text"
                                value="User TopUp Game"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                        </div>

                        <div>

                            <label
                                for="profile_email"
                                class="block text-sm font-semibold text-gray-300">

                                Email

                            </label>

                            <input
                                id="profile_email"
                                name="profile_email"
                                type="email"
                                value="user@example.com"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                        </div>

                    </div>

                    <button
                        type="button"
                        onclick="showToast('success', 'Profile berhasil diperbarui sebagai preview UI.')"
                        class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:py-4">

                        Simpan Perubahan

                    </button>

                </form>

            </article>

            {{-- Password --}}
            <article class="rounded-[26px] border border-white/10 bg-slate-900 p-5 sm:rounded-[34px] sm:p-6">

                <h2 class="text-xl font-black sm:text-2xl">
                    Ubah Password
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-gray-400">
                    Gunakan password yang kuat untuk menjaga keamanan akun.
                </p>

                <form class="mt-6 space-y-5">

                    <div>

                        <label
                            for="current_password"
                            class="block text-sm font-semibold text-gray-300">

                            Password Saat Ini

                        </label>

                        <input
                            id="current_password"
                            name="current_password"
                            type="password"
                            placeholder="Masukkan password saat ini"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>

                            <label
                                for="new_password"
                                class="block text-sm font-semibold text-gray-300">

                                Password Baru

                            </label>

                            <input
                                id="new_password"
                                name="new_password"
                                type="password"
                                placeholder="Minimal 8 karakter"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                        </div>

                        <div>

                            <label
                                for="new_password_confirmation"
                                class="block text-sm font-semibold text-gray-300">

                                Konfirmasi Password Baru

                            </label>

                            <input
                                id="new_password_confirmation"
                                name="new_password_confirmation"
                                type="password"
                                placeholder="Ulangi password baru"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 transition focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 sm:text-base">

                        </div>

                    </div>

                    <button
                        type="button"
                        onclick="showToast('success', 'Password berhasil diperbarui sebagai preview UI.')"
                        class="w-full rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-bold transition hover:bg-violet-700 sm:w-auto sm:px-6 sm:py-4">

                        Ubah Password

                    </button>

                </form>

            </article>

            {{-- Account Security --}}
            <article class="rounded-[26px] border border-green-500/20 bg-green-500/10 p-5 sm:rounded-[34px] sm:p-6">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-500/20 text-xl">
                        🔒
                    </div>

                    <div>

                        <h2 class="text-lg font-black text-green-300">
                            Keamanan Akun
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-300">
                            Jangan membagikan password atau link reset password kepada siapa pun.
                        </p>

                    </div>

                </div>

            </article>

        </div>

    </div>

</section>

@endsection
