@extends('layouts.dashboard')

@section('content')

<section>

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-5xl font-black mb-4">
            Membership
        </h1>

        <p class="text-gray-400 text-lg">
            Upgrade membership dan nikmati keuntungan eksklusif.
        </p>

    </div>

    {{-- Current Membership --}}
    <div class="bg-gradient-to-r from-yellow-500 to-amber-600 rounded-[40px] p-10 mb-10 relative overflow-hidden">

        <div class="relative z-10">

            <p class="text-white/80 mb-4">
                Membership Saat Ini
            </p>

            <h2 class="text-6xl font-black mb-6">
                GOLD
            </h2>

            <p class="max-w-2xl text-white/80 text-lg">

                Dapatkan cashback, promo eksklusif,
                prioritas customer service, dan bonus top up.

            </p>

        </div>

        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-white/10"></div>

    </div>

    {{-- Plans --}}
    <div class="grid lg:grid-cols-3 gap-8">

        {{-- Bronze --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <h3 class="text-3xl font-black mb-4">
                Bronze
            </h3>

            <p class="text-gray-400 mb-8">
                Untuk pengguna baru.
            </p>

            <h4 class="text-5xl font-black mb-8">
                Gratis
            </h4>

            <ul class="space-y-4 mb-10 text-gray-300">

                <li>✔ Cashback 1%</li>
                <li>✔ Voucher Bulanan</li>
                <li>✔ Support Standar</li>

            </ul>

            <button
                class="w-full py-4 rounded-2xl bg-white/10 hover:bg-white/20">

                Current Plan

            </button>

        </div>

        {{-- Gold --}}
        <div class="bg-gradient-to-r from-violet-600 to-cyan-500 rounded-[40px] p-8 relative overflow-hidden">

            <div class="relative z-10">

                <span class="px-4 py-2 rounded-full bg-white/20 text-sm">
                    Popular
                </span>

                <h3 class="text-3xl font-black mt-6 mb-4">
                    Gold
                </h3>

                <p class="text-white/80 mb-8">
                    Membership paling populer.
                </p>

                <h4 class="text-5xl font-black mb-8">
                    Rp 49K
                </h4>

                <ul class="space-y-4 mb-10 text-white">

                    <li>✔ Cashback 10%</li>
                    <li>✔ Priority Support</li>
                    <li>✔ Exclusive Promo</li>
                    <li>✔ Bonus Diamond</li>

                </ul>

                <button
                    class="w-full py-4 rounded-2xl bg-white text-black font-semibold">

                    Upgrade Sekarang

                </button>

            </div>

        </div>

        {{-- Platinum --}}
        <div class="bg-slate-900 border border-white/10 rounded-[40px] p-8">

            <h3 class="text-3xl font-black mb-4">
                Platinum
            </h3>

            <p class="text-gray-400 mb-8">
                Membership premium terbaik.
            </p>

            <h4 class="text-5xl font-black mb-8">
                Rp 99K
            </h4>

            <ul class="space-y-4 mb-10 text-gray-300">

                <li>✔ Cashback 20%</li>
                <li>✔ VIP Support</li>
                <li>✔ Exclusive Event</li>
                <li>✔ Priority Queue</li>

            </ul>

            <button
                class="w-full py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

                Upgrade

            </button>

        </div>

    </div>

</section>

@endsection