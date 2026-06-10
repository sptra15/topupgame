@extends('layouts.dashboard')

@section('content')

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Account Preferences
            </p>

            <h1 class="app-title mt-3">
                Account Settings
            </h1>

            <p class="app-description mt-3">
                Simpan preferensi notifikasi dan keamanan untuk akun customer Anda.
            </p>

        </div>

        <div class="app-page-header-actions">

            <a
                href="{{ route('dashboard.profile') }}"
                class="app-btn app-btn-secondary">

                👤 Kembali ke Profile

            </a>

        </div>

    </div>

    {{-- =========================================================
        INFORMATION NOTICE
    ========================================================== --}}
    <article class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

        <div class="flex items-start gap-3">

            <div class="text-xl">
                ℹ️
            </div>

            <div>

                <h2 class="font-black text-cyan-200">
                    Preferensi Disimpan ke Database
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-cyan-100/70">
                    Pengaturan pada halaman ini sudah tersimpan pada akun.
                    Pengiriman email otomatis dan proteksi wallet akan memakai
                    preferensi ini ketika modul notifikasi serta wallet dihubungkan.
                </p>

            </div>

        </div>

    </article>

    <form
        action="{{ route('dashboard.settings.update') }}"
        method="POST"
        class="space-y-6">

        @csrf
        @method('PUT')

        {{-- =====================================================
            NOTIFICATION SETTINGS
        ====================================================== --}}
        <article class="app-card p-5 sm:p-6">

            <x-ui.section-header
                title="Notification Preferences"
                description="Pilih informasi yang ingin diterima melalui email."
                icon="🔔"
            />

            <div class="mt-6 space-y-4">

                <x-forms.toggle
                    label="Email Transaction Updates"
                    name="email_transaction_updates"
                    description="Terima informasi perubahan status transaksi melalui email."
                    :checked="$notificationPreferences['email_transaction_updates']"
                />

                <x-forms.toggle
                    label="Promo & Voucher"
                    name="promo_and_voucher"
                    description="Terima informasi promo dan voucher terbaru."
                    :checked="$notificationPreferences['promo_and_voucher']"
                />

                <x-forms.toggle
                    label="Membership Updates"
                    name="membership_updates"
                    description="Terima informasi benefit dan perubahan membership."
                    :checked="$notificationPreferences['membership_updates']"
                />

            </div>

        </article>

        {{-- =====================================================
            SECURITY SETTINGS
        ====================================================== --}}
        <article class="app-card p-5 sm:p-6">

            <x-ui.section-header
                title="Security Preferences"
                description="Atur perlindungan tambahan untuk akun customer."
                icon="🔐"
            />

            <div class="mt-6 space-y-4">

                <x-forms.toggle
                    label="Login Notification"
                    name="login_notification"
                    description="Kirim email ketika akun login dari perangkat baru."
                    :checked="$securityPreferences['login_notification']"
                />

                <x-forms.toggle
                    label="Email Verification for Wallet"
                    name="wallet_email_verification"
                    description="Minta verifikasi email sebelum transaksi wallet tertentu."
                    :checked="$securityPreferences['wallet_email_verification']"
                />

            </div>

        </article>

        {{-- =====================================================
            SAVE BUTTON
        ====================================================== --}}
        <div class="flex justify-end">

            <button
                type="submit"
                class="app-btn app-btn-primary">

                Simpan Pengaturan

            </button>

        </div>

    </form>

    {{-- =========================================================
        RESET SETTINGS
    ========================================================== --}}
    <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5 sm:p-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-lg font-black text-yellow-200">
                    Reset Account Settings
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-yellow-100/70">
                    Kembalikan seluruh preferensi ke pengaturan awal.
                </p>

            </div>

            <form
                action="{{ route('dashboard.settings.reset') }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="app-btn border border-yellow-500/20 bg-yellow-500/10 text-yellow-300 hover:bg-yellow-500/20"
                    onclick="return confirm('Reset seluruh preferensi akun?')">

                    Reset Pengaturan

                </button>

            </form>

        </div>

    </article>

</section>

@endsection