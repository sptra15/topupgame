@extends('layouts.public')

@section('content')

<section class="py-12 lg:py-20">

    <div class="max-w-7xl mx-auto px-4">

        {{-- Page Header --}}
        <div class="relative overflow-hidden rounded-[36px] sm:rounded-[50px] bg-slate-900 border border-white/10 p-6 sm:p-10 lg:p-14 mb-10 lg:mb-14">

            <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-violet-600/20 blur-3xl"></div>

            <div class="absolute -left-24 -bottom-24 w-80 h-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 max-w-4xl">

                <span class="inline-flex items-center gap-3 px-5 py-3 rounded-full bg-green-500/10 text-green-400 border border-green-500/20 mb-6">

                    <span class="w-3 h-3 rounded-full bg-green-400"></span>

                    Guest Checkout Aktif

                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black mb-6">
                    Checkout Top Up
                </h1>

                <p class="text-gray-400 text-base sm:text-lg max-w-2xl leading-relaxed">
                    Lengkapi data akun game, pilih nominal, dan tentukan metode pembayaran.
                    Kamu tetap bisa melakukan top up tanpa login.
                </p>

            </div>

        </div>

        {{-- Checkout Layout --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 lg:gap-8">

            {{-- Left Content --}}
            <div class="xl:col-span-2 space-y-6 lg:space-y-8 min-w-0">

                {{-- Selected Game --}}
                <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8">

                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                        <img
                            src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                            alt="Mobile Legends"
                            class="w-full sm:w-32 h-52 sm:h-32 rounded-3xl object-cover">

                        <div class="flex-1 min-w-0">

                            <span class="inline-flex px-4 py-2 rounded-full bg-violet-500/10 text-violet-400 border border-violet-500/20 text-sm mb-4">
                                Selected Game
                            </span>

                            <h2 class="text-2xl sm:text-3xl font-black mb-2">
                                Mobile Legends
                            </h2>

                            <p class="text-gray-400 leading-relaxed">
                                Top up diamond Mobile Legends cepat, aman, dan otomatis.
                            </p>

                        </div>

                        <a href="/games"
                            class="w-full sm:w-auto text-center px-5 py-3 rounded-2xl bg-white/5 hover:bg-white/10 transition font-semibold">

                            Ganti Game

                        </a>

                    </div>

                </div>

                {{-- Step 1: Account Data --}}
                <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8">

                    <div class="flex items-start gap-4 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-violet-600 flex items-center justify-center font-black shrink-0">
                            1
                        </div>

                        <div>

                            <h2 class="text-2xl sm:text-3xl font-black mb-2">
                                Detail Akun Game
                            </h2>

                            <p class="text-gray-400">
                                Masukkan data akun game dengan benar.
                            </p>

                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- User ID --}}
                        <div class="space-y-2">

                            <label
                                for="user_id"
                                class="block text-sm font-semibold text-gray-300">

                                User ID Game

                                <span class="text-red-400">
                                    *
                                </span>

                            </label>

                            <input
                                id="user_id"
                                name="user_id"
                                type="text"
                                placeholder="Contoh: 123456789"
                                class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4 placeholder:text-gray-500 focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/20 transition">

                        </div>

                        {{-- Server ID --}}
                        <div class="space-y-2">

                            <label
                                for="server_id"
                                class="block text-sm font-semibold text-gray-300">

                                Server ID

                                <span class="text-red-400">
                                    *
                                </span>

                            </label>

                            <input
                                id="server_id"
                                name="server_id"
                                type="text"
                                placeholder="Contoh: 1234"
                                class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4 placeholder:text-gray-500 focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/20 transition">

                        </div>

                        {{-- Email --}}
                        <div class="md:col-span-2 space-y-2">

                            <label
                                for="email"
                                class="block text-sm font-semibold text-gray-300">

                                Email Notifikasi

                                <span class="text-red-400">
                                    *
                                </span>

                            </label>

                            @auth

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ auth()->user()->email }}"
                                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4 placeholder:text-gray-500 focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/20 transition">

                                <p class="text-sm text-green-400">
                                    Email otomatis menggunakan akun login kamu.
                                </p>

                            @else

                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    placeholder="contoh@email.com"
                                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4 placeholder:text-gray-500 focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/20 transition">

                                <p class="text-sm text-gray-500">
                                    Invoice dan status transaksi akan dikirim ke email ini.
                                </p>

                            @endauth

                        </div>

                    </div>

                    {{-- Warning --}}
                    <div class="mt-6 p-5 rounded-3xl bg-yellow-500/10 border border-yellow-500/20">

                        <div class="flex items-start gap-4">

                            <div class="text-2xl shrink-0">
                                ⚠️
                            </div>

                            <div>

                                <h3 class="font-bold text-yellow-400 mb-1">
                                    Periksa kembali data akun
                                </h3>

                                <p class="text-sm text-gray-300 leading-relaxed">
                                    Kesalahan User ID atau Server ID dapat menyebabkan top up gagal atau masuk ke akun lain.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Step 2: Products --}}
                <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8">

                    <div class="flex items-start gap-4 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-violet-600 flex items-center justify-center font-black shrink-0">
                            2
                        </div>

                        <div>

                            <h2 class="text-2xl sm:text-3xl font-black mb-2">
                                Pilih Nominal Diamond
                            </h2>

                            <p class="text-gray-400">
                                Pilih nominal produk yang ingin dibeli.
                            </p>

                        </div>

                    </div>

                    @php
                        $products = [
                            ['name' => '86 Diamond', 'price' => 20000, 'tag' => 'Popular'],
                            ['name' => '172 Diamond', 'price' => 39000, 'tag' => 'Best Deal'],
                            ['name' => '257 Diamond', 'price' => 58000, 'tag' => 'Hemat'],
                            ['name' => '344 Diamond', 'price' => 77000, 'tag' => 'Favorite'],
                            ['name' => '429 Diamond', 'price' => 96000, 'tag' => 'Instant'],
                            ['name' => '514 Diamond', 'price' => 115000, 'tag' => 'Premium'],
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                        @foreach($products as $index => $product)

                            <label class="block cursor-pointer">

                                <input
                                    type="radio"
                                    name="product"
                                    value="{{ $product['name'] }}"
                                    class="hidden peer"
                                    {{ $index === 1 ? 'checked' : '' }}>

                                <div class="h-full rounded-3xl border border-white/10 bg-white/5 p-5 peer-checked:border-violet-500 peer-checked:bg-violet-500/10 hover:border-violet-500/50 hover:bg-white/10 transition">

                                    <div class="flex items-center justify-between gap-3 mb-5">

                                        <span class="px-3 py-1 rounded-full bg-violet-600 text-xs font-semibold">
                                            {{ $product['tag'] }}
                                        </span>

                                        <div class="w-5 h-5 rounded-full border-2 border-violet-500 peer-checked:bg-violet-500"></div>

                                    </div>

                                    <h3 class="text-xl font-black mb-2">
                                        {{ $product['name'] }}
                                    </h3>

                                    <p class="text-violet-400 font-black text-2xl">
                                        Rp {{ number_format($product['price'], 0, ',', '.') }}
                                    </p>

                                </div>

                            </label>

                        @endforeach

                    </div>

                </div>

                {{-- Step 3: Payment --}}
                <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8">

                    <div class="flex items-start gap-4 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-violet-600 flex items-center justify-center font-black shrink-0">
                            3
                        </div>

                        <div>

                            <h2 class="text-2xl sm:text-3xl font-black mb-2">
                                Metode Pembayaran
                            </h2>

                            <p class="text-gray-400">
                                Pilih pembayaran yang ingin digunakan.
                            </p>

                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        {{-- QRIS --}}
                        <label class="block cursor-pointer">

                            <input
                                type="radio"
                                name="payment_method"
                                value="qris"
                                class="hidden peer"
                                checked>

                            <div class="h-full rounded-3xl border border-white/10 bg-white/5 p-5 peer-checked:border-violet-500 peer-checked:bg-violet-500/10 hover:border-violet-500/50 hover:bg-white/10 transition">

                                <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-black font-black mb-5">
                                    QR
                                </div>

                                <h3 class="text-lg font-black mb-2">
                                    QRIS
                                </h3>

                                <p class="text-sm text-gray-400 leading-relaxed">
                                    Semua e-wallet dan mobile banking.
                                </p>

                            </div>

                        </label>

                        {{-- E-Wallet --}}
                        <label class="block cursor-pointer">

                            <input
                                type="radio"
                                name="payment_method"
                                value="e-wallet"
                                class="hidden peer">

                            <div class="h-full rounded-3xl border border-white/10 bg-white/5 p-5 peer-checked:border-violet-500 peer-checked:bg-violet-500/10 hover:border-violet-500/50 hover:bg-white/10 transition">

                                <div class="w-14 h-14 rounded-2xl bg-cyan-500/20 flex items-center justify-center text-2xl mb-5">
                                    💳
                                </div>

                                <h3 class="text-lg font-black mb-2">
                                    E-Wallet
                                </h3>

                                <p class="text-sm text-gray-400 leading-relaxed">
                                    DANA, OVO, ShopeePay, dan LinkAja.
                                </p>

                            </div>

                        </label>

                        {{-- Virtual Account --}}
                        <label class="block cursor-pointer">

                            <input
                                type="radio"
                                name="payment_method"
                                value="virtual-account"
                                class="hidden peer">

                            <div class="h-full rounded-3xl border border-white/10 bg-white/5 p-5 peer-checked:border-violet-500 peer-checked:bg-violet-500/10 hover:border-violet-500/50 hover:bg-white/10 transition">

                                <div class="w-14 h-14 rounded-2xl bg-green-500/20 flex items-center justify-center text-2xl mb-5">
                                    🏦
                                </div>

                                <h3 class="text-lg font-black mb-2">
                                    Virtual Account
                                </h3>

                                <p class="text-sm text-gray-400 leading-relaxed">
                                    Transfer bank otomatis dan aman.
                                </p>

                            </div>

                        </label>

                    </div>

                </div>

                {{-- Step 4: Promo --}}
                <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8">

                    <div class="flex items-start gap-4 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-violet-600 flex items-center justify-center font-black shrink-0">
                            4
                        </div>

                        <div>

                            <h2 class="text-2xl sm:text-3xl font-black mb-2">
                                Gunakan Promo
                            </h2>

                            <p class="text-gray-400">
                                Masukkan kode promo jika kamu memilikinya.
                            </p>

                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">

                        <input
                            type="text"
                            placeholder="Contoh: DISKON20"
                            class="flex-1 rounded-2xl bg-white/5 border border-white/10 px-5 py-4 placeholder:text-gray-500 focus:outline-none focus:border-violet-500 focus:ring-4 focus:ring-violet-500/20 transition">

                        <button
                            type="button"
                            onclick="showToast('success','Kode promo berhasil digunakan.')"
                            class="px-8 py-4 rounded-2xl bg-cyan-500 hover:bg-cyan-600 transition font-bold">

                            Gunakan

                        </button>

                    </div>

                </div>

            </div>

            {{-- Right Summary --}}
            <div class="xl:col-span-1">

                <div class="sticky top-28 space-y-6">

                    {{-- Summary Card --}}
                    <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6 lg:p-8">

                        <h2 class="text-2xl font-black mb-6">
                            Ringkasan Pesanan
                        </h2>

                        <div class="flex items-center gap-4 mb-6">

                            <img
                                src="https://images.unsplash.com/photo-1542751371-adc38448a05e"
                                alt="Mobile Legends"
                                class="w-16 h-16 rounded-2xl object-cover shrink-0">

                            <div class="min-w-0">

                                <h3 class="font-bold">
                                    Mobile Legends
                                </h3>

                                <p class="text-gray-400 text-sm">
                                    172 Diamond
                                </p>

                            </div>

                        </div>

                        <div class="border-t border-white/10 pt-5 space-y-4">

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Harga Produk
                                </span>

                                <span class="font-semibold">
                                    Rp 39.000
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Fee Payment
                                </span>

                                <span class="font-semibold">
                                    Rp 1.000
                                </span>

                            </div>

                            <div class="flex items-center justify-between gap-4">

                                <span class="text-gray-400">
                                    Discount
                                </span>

                                <span class="font-semibold text-green-400">
                                    - Rp 0
                                </span>

                            </div>

                            <div class="border-t border-white/10 pt-5 flex items-center justify-between gap-4">

                                <span class="text-lg font-bold">
                                    Total Bayar
                                </span>

                                <span class="text-2xl font-black text-violet-400">
                                    Rp 40.000
                                </span>

                            </div>

                        </div>

                        <button
                            type="button"
                            onclick="showToast('info','Kamu akan diarahkan ke halaman pembayaran.'); setTimeout(() => window.location.href='/payment-status', 800)"
                            class="w-full mt-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition font-bold">

                            Bayar Sekarang

                        </button>

                        <p class="text-xs text-gray-500 text-center mt-5 leading-relaxed">
                            Dengan melanjutkan pembayaran, kamu menyetujui syarat dan ketentuan layanan.
                        </p>

                    </div>

                    {{-- Security Card --}}
                    <div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[40px] p-5 sm:p-6">

                        <h3 class="text-xl font-black mb-5">
                            Transaksi Aman
                        </h3>

                        <div class="space-y-4">

                            <div class="flex items-center gap-4">

                                <div class="w-11 h-11 rounded-2xl bg-green-500/20 flex items-center justify-center shrink-0">
                                    ✅
                                </div>

                                <span class="text-gray-300">
                                    Proses otomatis 24 jam
                                </span>

                            </div>

                            <div class="flex items-center gap-4">

                                <div class="w-11 h-11 rounded-2xl bg-violet-500/20 flex items-center justify-center shrink-0">
                                    🔒
                                </div>

                                <span class="text-gray-300">
                                    Pembayaran terenkripsi
                                </span>

                            </div>

                            <div class="flex items-center gap-4">

                                <div class="w-11 h-11 rounded-2xl bg-cyan-500/20 flex items-center justify-center shrink-0">
                                    ✉️
                                </div>

                                <span class="text-gray-300">
                                    Invoice dikirim ke email
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
