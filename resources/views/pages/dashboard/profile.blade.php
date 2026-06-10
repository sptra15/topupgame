@extends('layouts.dashboard')

@section('content')

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Account Profile
            </p>

            <h1 class="app-title mt-3">
                Profile Saya
            </h1>

            <p class="app-description mt-3">
                Perbarui informasi akun, avatar, dan perlindungan keamanan akun Anda.
            </p>

        </div>

        <div class="app-page-header-actions">

            <a
                href="{{ route('dashboard.settings') }}"
                class="app-btn app-btn-secondary">

                ⚙️ Account Settings

            </a>

        </div>

    </div>

    {{-- =========================================================
        EMAIL VERIFICATION NOTICE
    ========================================================== --}}
    @if (! $user->hasVerifiedEmail())

        <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

            <div class="flex items-start gap-3">

                <div class="text-xl">
                    ⚠️
                </div>

                <div>

                    <h2 class="font-black text-yellow-200">
                        Email Belum Diverifikasi
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-yellow-100/70">
                        Verifikasi email diperlukan untuk mengakses seluruh fitur dashboard.
                    </p>

                    <a
                        href="{{ route('verification.notice') }}"
                        class="app-btn mt-4 border border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20">

                        Buka Halaman Verifikasi

                    </a>

                </div>

            </div>

        </article>

    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[340px_minmax(0,1fr)]">

        {{-- =====================================================
            LEFT SIDEBAR
        ====================================================== --}}
        <aside class="min-w-0 space-y-6">

            {{-- =================================================
                PROFILE SUMMARY
            ================================================== --}}
            <article class="app-card p-5 text-center sm:p-6">

                <x-ui.user-avatar
                    :user="$user"
                    size="xl"
                    class="mx-auto"
                />

                <h2 class="mt-5 truncate text-xl font-black text-white">

                    {{ $user->name }}

                </h2>

                <p class="mt-2 wrap-break-word text-sm text-gray-400">

                    {{ $user->email }}

                </p>

                <div class="mt-4">

                    <x-badges.membership-badge
                        :level="$user->isMemberActive()
                            ? 'member'
                            : 'regular'"
                    />

                </div>

                <form
                    action="{{ route('dashboard.profile.avatar.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mt-6 text-left">

                    @csrf

                    <label
                        for="avatar"
                        class="app-label">

                        Upload Avatar Baru

                    </label>

                    <input
                        id="avatar"
                        name="avatar"
                        type="file"
                        accept="image/png,image/jpeg,image/webp"
                        required
                        class="mt-3 block w-full cursor-pointer rounded-2xl border border-white/10 bg-white/5 px-3 py-3 text-xs text-gray-300 file:mr-3 file:rounded-xl file:border-0 file:bg-violet-600 file:px-3 file:py-2 file:text-xs file:font-black file:text-white">

                    @error('avatar')

                        <p class="mt-2 text-xs leading-relaxed text-red-400">
                            ⚠️ {{ $message }}
                        </p>

                    @enderror

                    <button
                        type="submit"
                        class="app-btn app-btn-primary mt-4 w-full">

                        📷 Simpan Avatar

                    </button>

                </form>

                @if ($user->avatar)

                    <form
                        action="{{ route('dashboard.profile.avatar.destroy') }}"
                        method="POST"
                        class="mt-3">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="app-btn app-btn-danger w-full"
                            onclick="return confirm('Hapus avatar profile?')">

                            🗑️ Hapus Avatar

                        </button>

                    </form>

                @endif

                <p class="mt-4 text-xs leading-relaxed text-gray-500">
                    Gunakan JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                </p>

            </article>

            {{-- =================================================
                MEMBERSHIP CARD
            ================================================== --}}
            @if ($user->isMemberActive())

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                    <div class="text-2xl">
                        💎
                    </div>

                    <h2 class="mt-3 font-black text-yellow-300">
                        Membership Aktif
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-yellow-100/70">
                        Akun memperoleh harga member dan akses voucher khusus member.
                    </p>

                    <a
                        href="{{ route('dashboard.membership') }}"
                        class="app-btn mt-4 w-full border border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20">

                        Lihat Membership

                    </a>

                </article>

            @else

                <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                    <div class="text-2xl">
                        ⭐
                    </div>

                    <h2 class="mt-3 font-black text-yellow-300">
                        Upgrade Membership
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-yellow-100/70">
                        Nikmati harga member dan promo eksklusif.
                    </p>

                    <a
                        href="{{ route('dashboard.membership') }}"
                        class="app-btn mt-4 w-full bg-yellow-500 text-black hover:bg-yellow-600">

                        Upgrade Sekarang

                    </a>

                </article>

            @endif

            {{-- =================================================
                SESSION SUMMARY
            ================================================== --}}
            <article class="app-card p-5">

                <div class="flex items-start justify-between gap-3">

                    <div>

                        <h2 class="font-black text-white">
                            Sesi Login
                        </h2>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Informasi perangkat yang masih memiliki sesi aktif.
                        </p>

                    </div>

                    <div class="text-xl">
                        🔐
                    </div>

                </div>

                @if ($usesDatabaseSessions)

                    <div class="mt-5 grid grid-cols-2 gap-3">

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                            <p class="text-xs text-gray-500">
                                Total Sesi
                            </p>

                            <p class="mt-2 text-2xl font-black text-violet-300">

                                {{ $activeSessionCount }}

                            </p>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">

                            <p class="text-xs text-gray-500">
                                Perangkat Lain
                            </p>

                            <p class="mt-2 text-2xl font-black text-cyan-300">

                                {{ $otherSessionCount }}

                            </p>

                        </div>

                    </div>

                @else

                    <p class="mt-4 text-xs leading-relaxed text-yellow-300">
                        Statistik sesi memerlukan SESSION_DRIVER=database.
                    </p>

                @endif

            </article>

        </aside>

        {{-- =====================================================
            RIGHT CONTENT
        ====================================================== --}}
        <div class="min-w-0 space-y-6">

            {{-- =================================================
                BASIC PROFILE
            ================================================== --}}
            <article class="app-card p-5 sm:p-6">

                <x-ui.section-header
                    title="Informasi Dasar"
                    description="Perbarui nama dan email akun customer."
                    icon="👤"
                />

                <form
                    action="{{ route('dashboard.profile.update') }}"
                    method="POST"
                    class="mt-6 space-y-5">

                    @csrf
                    @method('PATCH')

                    <x-forms.input
                        label="Nama Lengkap"
                        name="name"
                        :value="$user->name"
                        placeholder="Masukkan nama lengkap"
                        icon="👤"
                        autocomplete="name"
                        :required="true"
                    />

                    <x-forms.input
                        label="Email"
                        name="email"
                        type="email"
                        :value="$user->email"
                        placeholder="contoh@email.com"
                        icon="✉️"
                        autocomplete="email"
                        hint="Mengubah email akan meminta verifikasi ulang."
                        :required="true"
                    />

                    <button
                        type="submit"
                        class="app-btn app-btn-primary">

                        Simpan Perubahan

                    </button>

                </form>

            </article>

            {{-- =================================================
                CHANGE PASSWORD
            ================================================== --}}
            <article class="app-card p-5 sm:p-6">

                <x-ui.section-header
                    title="Ubah Password"
                    description="Gunakan kombinasi huruf dan angka minimal 8 karakter."
                    icon="🔑"
                />

                <form
                    action="{{ route('dashboard.profile.password.update') }}"
                    method="POST"
                    class="mt-6 space-y-5">

                    @csrf
                    @method('PUT')

                    <x-forms.input
                        label="Password Saat Ini"
                        name="current_password"
                        type="password"
                        placeholder="Masukkan password saat ini"
                        icon="🔒"
                        autocomplete="current-password"
                        :required="true"
                    />

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <x-forms.input
                            label="Password Baru"
                            name="password"
                            type="password"
                            placeholder="Minimal 8 karakter"
                            icon="🔑"
                            autocomplete="new-password"
                            :required="true"
                        />

                        <x-forms.input
                            label="Konfirmasi Password Baru"
                            name="password_confirmation"
                            type="password"
                            placeholder="Ulangi password baru"
                            icon="✅"
                            autocomplete="new-password"
                            :required="true"
                        />

                    </div>

                    <button
                        type="submit"
                        class="app-btn app-btn-primary">

                        Ubah Password

                    </button>

                </form>

            </article>

            {{-- =================================================
                LOGOUT OTHER DEVICES
            ================================================== --}}
            <article class="rounded-3xl border border-red-500/20 bg-red-500/10 p-5 sm:p-6">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-500/15 text-xl">
                        🚪
                    </div>

                    <div>

                        <h2 class="text-xl font-black text-red-200">
                            Logout Perangkat Lain
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-red-100/70">
                            Gunakan fitur ini jika akun pernah dibuka pada perangkat yang tidak Anda kenali.
                            Perangkat yang sedang digunakan tetap login.
                        </p>

                    </div>

                </div>

                <form
                    action="{{ route('dashboard.profile.logout-other-devices') }}"
                    method="POST"
                    class="mt-6 space-y-4">

                    @csrf

                    <x-forms.input
                        label="Konfirmasi Password Saat Ini"
                        name="current_password"
                        type="password"
                        placeholder="Masukkan password saat ini"
                        icon="🔒"
                        autocomplete="current-password"
                        :required="true"
                    />

                    <button
                        type="submit"
                        class="app-btn app-btn-danger"
                        onclick="return confirm('Logout seluruh perangkat lain?')">

                        Logout Perangkat Lain

                    </button>

                </form>

            </article>

        </div>

    </div>

</section>

@endsection