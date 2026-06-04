@extends('layouts.dashboard')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    <x-ui.page-header
        title="Vouchers"
        description="Gunakan voucher aktif untuk mendapatkan potongan harga dan cashback."
        icon="🎁">

        <x-slot name="action">

            <x-ui.secondary-button href="/promo">
                Lihat Semua Promo
            </x-ui.secondary-button>

        </x-slot>

    </x-ui.page-header>

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 sm:gap-6">

        @include('components.cards.statistic-card',[
            'title' => 'Active Vouchers',
            'value' => '8',
            'growth' => '10',
            'icon' => '🎁'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Voucher Used',
            'value' => '24',
            'growth' => '18',
            'icon' => '✅'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Cashback Earned',
            'value' => 'Rp 42K',
            'growth' => '15',
            'icon' => '💰'
        ])

        @include('components.cards.statistic-card',[
            'title' => 'Expired Soon',
            'value' => '2',
            'growth' => '4',
            'icon' => '⏳'
        ])

    </div>

    {{-- Voucher Grid --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">

        @include('components.cards.promo-card',[
            'code' => 'GOLD20',
            'title' => 'Diskon Member Gold',
            'description' => 'Potongan 20% untuk transaksi game pilihan.',
            'type' => 'Membership',
            'status' => 'active',
            'url' => '/games'
        ])

        @include('components.cards.promo-card',[
            'code' => 'CASHBACK',
            'title' => 'Cashback Wallet',
            'description' => 'Dapatkan cashback hingga Rp 10.000.',
            'type' => 'Cashback',
            'status' => 'active',
            'url' => '/games'
        ])

        @include('components.cards.promo-card',[
            'code' => 'WEEKEND',
            'title' => 'Weekend Sale',
            'description' => 'Promo akhir pekan untuk semua game populer.',
            'type' => 'Discount',
            'status' => 'active',
            'url' => '/games'
        ])

        @include('components.cards.promo-card',[
            'code' => 'MLBB10',
            'title' => 'Diskon Mobile Legends',
            'description' => 'Voucher khusus diamond Mobile Legends.',
            'type' => 'Game Promo',
            'status' => 'active',
            'url' => '/games/mobile-legends'
        ])

        @include('components.cards.promo-card',[
            'code' => 'MIDNIGHT',
            'title' => 'Promo Midnight',
            'description' => 'Diskon top up pada jam tertentu.',
            'type' => 'Event',
            'status' => 'active',
            'url' => '/games'
        ])

        @include('components.cards.promo-card',[
            'code' => 'FF20',
            'title' => 'Free Fire Cashback',
            'description' => 'Cashback khusus pembelian diamond Free Fire.',
            'type' => 'Game Promo',
            'status' => 'active',
            'url' => '/games'
        ])

    </div>

</section>

@endsection