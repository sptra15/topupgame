@extends('layouts.dashboard')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    <x-ui.page-header
        title="Wallet"
        description="Kelola saldo wallet untuk pembayaran top up yang lebih cepat."
        icon="💰">

        <x-slot name="action">

            <x-ui.primary-button onclick="openModal('topupWalletModal')">
                + Isi Saldo
            </x-ui.primary-button>

        </x-slot>

    </x-ui.page-header>

    {{-- Wallet Banner --}}
    <div class="relative overflow-hidden rounded-[28px] border border-white/10 bg-linear-to-r from-violet-600 to-cyan-500 p-6 sm:rounded-[40px] sm:p-8 lg:p-10">

        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10"></div>

        <div class="relative z-10">

            <span class="mb-4 inline-flex rounded-full bg-white/20 px-4 py-2 text-sm">
                Saldo Wallet
            </span>

            <h2 class="text-4xl font-black sm:text-5xl lg:text-6xl">
                Rp 185.000
            </h2>

            <p class="mt-4 max-w-xl leading-relaxed text-white/80">
                Gunakan saldo wallet untuk mempercepat pembayaran top up tanpa perlu memilih payment gateway kembali.
            </p>

        </div>

    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">

        @include('components.cards.statistic-card',[
            'title' => 'Wallet Balance',
            'value' => 'Rp 185K',
            'growth' => '12',
            'icon' => '💰'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Total Top Up',
            'value' => 'Rp 780K',
            'growth' => '16',
            'icon' => '⬆️'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Wallet Usage',
            'value' => 'Rp 595K',
            'growth' => '8',
            'icon' => '⬇️'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Cashback',
            'value' => 'Rp 42K',
            'growth' => '24',
            'icon' => '🎁'
        ])

    </div>

    {{-- History --}}
    <x-ui.card>

        <x-ui.section-header
            title="Wallet History"
            description="Riwayat saldo masuk dan saldo keluar."/>

        <div class="space-y-4">

            @php
                $histories = [
                    ['title' => 'Top Up Wallet', 'date' => '26 Mei 2026, 10:00', 'amount' => '+ Rp 100.000', 'type' => 'income', 'icon' => '⬆️'],
                    ['title' => 'Pembayaran Mobile Legends', 'date' => '26 Mei 2026, 20:30', 'amount' => '- Rp 40.000', 'type' => 'expense', 'icon' => '🎮'],
                    ['title' => 'Cashback Member Gold', 'date' => '25 Mei 2026, 12:45', 'amount' => '+ Rp 5.000', 'type' => 'income', 'icon' => '🎁'],
                    ['title' => 'Pembayaran Free Fire', 'date' => '24 Mei 2026, 18:10', 'amount' => '- Rp 25.000', 'type' => 'expense', 'icon' => '🔥'],
                ];
            @endphp

            @foreach($histories as $history)

                <div class="flex items-center justify-between gap-5 rounded-3xl bg-white/5 p-5">

                    <div class="flex min-w-0 items-center gap-4">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-violet-500/20 text-2xl">
                            {{ $history['icon'] }}
                        </div>

                        <div class="min-w-0">

                            <h3 class="font-bold">
                                {{ $history['title'] }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-400">
                                {{ $history['date'] }}
                            </p>

                        </div>

                    </div>

                    <span class="whitespace-nowrap font-black {{ $history['type'] === 'income' ? 'text-green-400' : 'text-red-400' }}">
                        {{ $history['amount'] }}
                    </span>

                </div>

            @endforeach

        </div>

    </x-ui.card>

</section>

{{-- Top Up Wallet Modal --}}
<x-modals.modal id="topupWalletModal">

    <x-modals.modal-header>

        <h2 class="text-2xl font-black">
            Isi Saldo Wallet
        </h2>

        <p class="mt-2 text-gray-400">
            Pilih nominal dan metode pembayaran wallet.
        </p>

    </x-modals.modal-header>

    <x-modals.modal-body>

        <form class="space-y-5">

            <x-forms.select
                label="Nominal Saldo"
                name="wallet_amount"
                placeholder="Pilih nominal saldo"
                icon="💰">

                <option value="50000" class="bg-slate-900 text-white">
                    Rp 50.000
                </option>

                <option value="100000" class="bg-slate-900 text-white">
                    Rp 100.000
                </option>

                <option value="250000" class="bg-slate-900 text-white">
                    Rp 250.000
                </option>

                <option value="500000" class="bg-slate-900 text-white">
                    Rp 500.000
                </option>

            </x-forms.select>

            <x-forms.select
                label="Metode Pembayaran"
                name="payment_method"
                placeholder="Pilih metode pembayaran"
                icon="💳">

                <option value="qris" class="bg-slate-900 text-white">
                    QRIS
                </option>

                <option value="dana" class="bg-slate-900 text-white">
                    DANA
                </option>

                <option value="ovo" class="bg-slate-900 text-white">
                    OVO
                </option>

                <option value="virtual-account" class="bg-slate-900 text-white">
                    Virtual Account
                </option>

            </x-forms.select>

        </form>

    </x-modals.modal-body>

    <x-modals.modal-footer>

        <x-ui.secondary-button onclick="closeModal()">
            Cancel
        </x-ui.secondary-button>

        <x-ui.primary-button onclick="showToast('success','Permintaan isi saldo wallet berhasil dibuat.'); closeModal();">
            Lanjut Bayar
        </x-ui.primary-button>

    </x-modals.modal-footer>

</x-modals.modal>

@endsection