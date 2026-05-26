@extends('layouts.public')

@section('content')

<section class="py-24">

    <div class="max-w-7xl mx-auto px-4">

        {{-- Header --}}
        <div class="mb-14">

            <h1 class="text-5xl font-black mb-5">
                Promo & Event
            </h1>

            <p class="text-gray-400 text-lg">
                Nikmati promo terbaik setiap hari.
            </p>

        </div>

        {{-- Promo Grid --}}
        <div class="grid lg:grid-cols-2 gap-8">

            @include('components.cards.promo-card',[
                'title' => 'Diskon 20% Mobile Legends',
                'description' => 'Dapatkan promo diamond ML murah hanya hari ini.'
            ])

            @include('components.cards.promo-card',[
                'title' => 'Cashback Free Fire',
                'description' => 'Top up Free Fire cashback hingga 30%.'
            ])

            @include('components.cards.promo-card',[
                'title' => 'Bonus Membership',
                'description' => 'Upgrade member dan dapatkan bonus saldo.'
            ])

            @include('components.cards.promo-card',[
                'title' => 'Promo Midnight',
                'description' => 'Diskon spesial jam 12 malam.'
            ])

        </div>

    </div>

</section>

@endsection