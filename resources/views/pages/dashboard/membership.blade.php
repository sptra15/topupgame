@extends('layouts.dashboard')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    <x-ui.page-header
        title="Membership"
        description="Naikkan level membership untuk mendapatkan benefit yang lebih besar."
        icon="👑">

        <x-slot name="action">

            <x-ui.primary-button onclick="openModal('upgradeMembershipModal')">
                Upgrade Member
            </x-ui.primary-button>

        </x-slot>

    </x-ui.page-header>

    {{-- Current Member --}}
    <div class="relative overflow-hidden rounded-[28px] border border-yellow-500/20 bg-linear-to-r from-yellow-500/20 to-violet-600/20 p-6 sm:rounded-[40px] sm:p-8 lg:p-10">

        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-yellow-500/10 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 gap-8 lg:grid-cols-2 lg:items-center">

            <div>

                <span class="mb-5 inline-flex rounded-full border border-yellow-500/20 bg-yellow-500/10 px-4 py-2 font-semibold text-yellow-400">
                    Current Membership
                </span>

                <h2 class="text-4xl font-black text-yellow-400 sm:text-5xl">
                    Gold Member
                </h2>

                <p class="mt-4 max-w-xl leading-relaxed text-gray-300">
                    Kamu mendapatkan diskon khusus, cashback wallet, voucher eksklusif,
                    dan prioritas proses transaksi.
                </p>

            </div>

            <div>

                <div class="mb-3 flex items-center justify-between gap-4">

                    <span class="text-gray-300">
                        Progress ke Platinum
                    </span>

                    <span class="font-black">
                        1.240 / 2.000 poin
                    </span>

                </div>

                <div class="h-4 overflow-hidden rounded-full bg-white/10">

                    <div class="h-full w-[62%] rounded-full bg-linear-to-r from-yellow-500 to-cyan-500"></div>

                </div>

                <p class="mt-4 text-sm text-gray-400">
                    Kumpulkan 760 poin lagi untuk mencapai Platinum Member.
                </p>

            </div>

        </div>

    </div>

    {{-- Level Cards --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        @php
            $memberships = [
                [
                    'name' => 'Bronze',
                    'icon' => '🥉',
                    'price' => 'Gratis',
                    'class' => 'border-amber-700/30 bg-amber-700/10',
                    'button' => 'Level Dasar',
                    'benefits' => [
                        'Riwayat transaksi tersimpan',
                        'Voucher promo umum',
                        'Cek transaksi dari dashboard',
                    ],
                ],
                [
                    'name' => 'Gold',
                    'icon' => '🥇',
                    'price' => 'Aktif',
                    'class' => 'border-yellow-500/30 bg-yellow-500/10',
                    'button' => 'Membership Aktif',
                    'benefits' => [
                        'Semua benefit Bronze',
                        'Cashback wallet khusus',
                        'Voucher member eksklusif',
                        'Prioritas transaksi',
                    ],
                ],
                [
                    'name' => 'Platinum',
                    'icon' => '💎',
                    'price' => '2.000 Poin',
                    'class' => 'border-cyan-500/30 bg-cyan-500/10',
                    'button' => 'Upgrade Platinum',
                    'benefits' => [
                        'Semua benefit Gold',
                        'Cashback lebih besar',
                        'Promo premium bulanan',
                        'Customer support prioritas',
                    ],
                ],
            ];
        @endphp

        @foreach($memberships as $membership)

            <article class="rounded-[28px] border p-6 sm:rounded-[36px] {{ $membership['class'] }}">

                <div class="mb-6 text-6xl">
                    {{ $membership['icon'] }}
                </div>

                <h3 class="text-3xl font-black">
                    {{ $membership['name'] }}
                </h3>

                <p class="mt-2 text-xl font-bold text-violet-400">
                    {{ $membership['price'] }}
                </p>

                <div class="my-6 border-t border-white/10"></div>

                <div class="space-y-4">

                    @foreach($membership['benefits'] as $benefit)

                        <div class="flex items-start gap-3">

                            <span class="text-green-400">
                                ✅
                            </span>

                            <span class="text-gray-300">
                                {{ $benefit }}
                            </span>

                        </div>

                    @endforeach

                </div>

                <button
                    type="button"
                    onclick="showToast('info','Pilihan membership {{ $membership['name'] }} berhasil dipilih.')"
                    class="mt-8 w-full rounded-2xl bg-white/10 px-5 py-4 font-bold transition hover:bg-white/20">

                    {{ $membership['button'] }}

                </button>

            </article>

        @endforeach

    </div>

</section>

{{-- Upgrade Modal --}}
<x-modals.modal id="upgradeMembershipModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Upgrade Membership
        </h2>

        <p class="mt-2 text-gray-400">
            Pilih level membership tujuan.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <form class="space-y-5">

            <x-forms.select
                label="Membership Level"
                name="membership_level"
                placeholder="Pilih membership"
                icon="👑">

                <option value="gold" class="bg-slate-900 text-white">
                    Gold Member
                </option>

                <option value="platinum" class="bg-slate-900 text-white">
                    Platinum Member
                </option>

            </x-forms.select>

            <div class="rounded-3xl border border-cyan-500/20 bg-cyan-500/10 p-5">

                <h3 class="font-bold text-cyan-400">
                    Informasi Upgrade
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-300">
                    Integrasi harga, poin, dan pembayaran membership akan dibuat pada tahap backend.
                </p>

            </div>

        </form>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button onclick="closeModal()">
            Cancel
        </x-ui.secondary-button>

        <x-ui.primary-button onclick="showToast('success','Permintaan upgrade membership berhasil dibuat.'); closeModal();">
            Lanjut Upgrade
        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

@endsection