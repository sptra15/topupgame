@extends('layouts.public')

@section('content')

@php
    $status = strtolower(request()->query('status', 'pending'));

    $allowedStatuses = [
        'pending',
        'processing',
        'success',
        'failed',
    ];

    if (!in_array($status, $allowedStatuses)) {
        $status = 'pending';
    }

    $statusData = [
        'pending' => [
            'icon' => '⏳',
            'title' => 'Menunggu Pembayaran',
            'description' => 'Silakan selesaikan pembayaran sebelum batas waktu berakhir.',
            'badge' => 'Pending',
            'badgeClass' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
            'iconClass' => 'bg-yellow-500/20',
            'buttonText' => 'Bayar Sekarang',
            'buttonClass' => 'bg-violet-600 hover:bg-violet-700',
        ],
        'processing' => [
            'icon' => '🔄',
            'title' => 'Pembayaran Sedang Diproses',
            'description' => 'Pembayaran kamu sedang diverifikasi. Mohon tunggu beberapa saat.',
            'badge' => 'Processing',
            'badgeClass' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
            'iconClass' => 'bg-blue-500/20',
            'buttonText' => 'Refresh Status',
            'buttonClass' => 'bg-blue-600 hover:bg-blue-700',
        ],
        'success' => [
            'icon' => '✅',
            'title' => 'Top Up Berhasil',
            'description' => 'Transaksi berhasil diproses dan top up telah dikirim ke akun game tujuan.',
            'badge' => 'Success',
            'badgeClass' => 'bg-green-500/10 text-green-400 border-green-500/20',
            'iconClass' => 'bg-green-500/20',
            'buttonText' => 'Top Up Lagi',
            'buttonClass' => 'bg-green-600 hover:bg-green-700',
        ],
        'failed' => [
            'icon' => '❌',
            'title' => 'Pembayaran Gagal',
            'description' => 'Pembayaran tidak dapat diproses. Silakan periksa metode pembayaran atau coba kembali.',
            'badge' => 'Failed',
            'badgeClass' => 'bg-red-500/10 text-red-400 border-red-500/20',
            'iconClass' => 'bg-red-500/20',
            'buttonText' => 'Coba Bayar Lagi',
            'buttonClass' => 'bg-red-600 hover:bg-red-700',
        ],
    ];

    $current = $statusData[$status];
@endphp

<section class="py-12 lg:py-20">

    <div class="mx-auto max-w-7xl px-4">

        {{-- Header --}}
        <div class="relative mb-8 overflow-hidden rounded-[36px] border border-white/10 bg-slate-900 p-6 sm:p-10 lg:p-14">

            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-violet-600/20 blur-3xl"></div>

            <div class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <div class="relative z-10 max-w-4xl">

                <span class="mb-6 inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-5 py-3 text-violet-400">
                    Transaction Status
                </span>

                <h1 class="mb-6 text-4xl font-black sm:text-5xl lg:text-7xl">
                    Status Pembayaran
                </h1>

                <p class="max-w-2xl text-base leading-relaxed text-gray-400 sm:text-lg">
                    Pantau progres pembayaran dan proses top up melalui detail invoice berikut.
                </p>

            </div>

        </div>

        {{-- Status Layout --}}
        <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-3">

            {{-- Main --}}
            <div class="space-y-6 lg:space-y-8 xl:col-span-2">

                {{-- Status Hero --}}
                <div class="overflow-hidden rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[40px] sm:p-8">

                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center">

                        <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full text-5xl {{ $current['iconClass'] }}">

                            {{ $current['icon'] }}

                        </div>

                        <div class="min-w-0 flex-1">

                            <span class="mb-4 inline-flex rounded-full border px-4 py-2 text-sm font-bold {{ $current['badgeClass'] }}">

                                {{ $current['badge'] }}

                            </span>

                            <h2 class="mb-3 text-3xl font-black sm:text-4xl">
                                {{ $current['title'] }}
                            </h2>

                            <p class="text-gray-400 leading-relaxed">
                                {{ $current['description'] }}
                            </p>

                        </div>

                    </div>

                    @if($status === 'pending')

                        <div class="mt-8 rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5">

                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <div>

                                    <p class="mb-1 text-sm text-yellow-300">
                                        Batas Waktu Pembayaran
                                    </p>

                                    <h3 class="text-3xl font-black text-yellow-400">
                                        00 : 29 : 58
                                    </h3>

                                </div>

                                <span class="text-sm text-gray-300">
                                    Bayar sebelum 26 Mei 2026, 21:00
                                </span>

                            </div>

                        </div>

                    @endif

                    <div class="mt-8 flex flex-col gap-4 sm:flex-row">

                        @if($status === 'pending')

                            <button
                                type="button"
                                onclick="showToast('info','Kamu akan diarahkan ke metode pembayaran.')"
                                class="px-6 py-4 rounded-2xl font-bold transition {{ $current['buttonClass'] }}">

                                {{ $current['buttonText'] }}

                            </button>

                        @elseif($status === 'processing')

                            <button
                                type="button"
                                onclick="showToast('info','Status transaksi berhasil diperbarui.')"
                                class="px-6 py-4 rounded-2xl font-bold transition {{ $current['buttonClass'] }}">

                                {{ $current['buttonText'] }}

                            </button>

                        @elseif($status === 'success')

                            <a
                                href="/games"
                                class="px-6 py-4 rounded-2xl text-center font-bold transition {{ $current['buttonClass'] }}">

                                {{ $current['buttonText'] }}

                            </a>

                        @else

                            <a
                                href="/checkout"
                                class="px-6 py-4 rounded-2xl text-center font-bold transition {{ $current['buttonClass'] }}">

                                {{ $current['buttonText'] }}

                            </a>

                        @endif

                        <a
                            href="/cek-transaksi"
                            class="rounded-2xl border border-white/10 px-6 py-4 text-center font-bold transition hover:bg-white/5">

                            Cek Invoice Lain

                        </a>

                    </div>

                </div>

                {{-- Detail Invoice --}}
                <div class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[40px] sm:p-8">

                    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <h2 class="text-2xl font-black sm:text-3xl">
                                Detail Invoice
                            </h2>

                            <p class="mt-2 text-gray-400">
                                Informasi lengkap transaksi top up.
                            </p>

                        </div>

                        <button
                            type="button"
                            onclick="showToast('success','Nomor invoice berhasil disalin.')"
                            class="rounded-2xl bg-white/5 px-5 py-3 font-semibold transition hover:bg-white/10">

                            Salin Invoice

                        </button>

                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                Nomor Invoice
                            </p>

                            <h3 class="font-black wrap-break-word">
                                INV-2026-0001
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                Status
                            </p>

                            @include('components.badges.status-badge',[
                                'status' => $status
                            ])

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                Game
                            </p>

                            <h3 class="font-bold">
                                Mobile Legends
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                Produk
                            </p>

                            <h3 class="font-bold">
                                172 Diamond
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                User ID
                            </p>

                            <h3 class="font-bold">
                                123456789 (1234)
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                Email Notifikasi
                            </p>

                            <h3 class="font-bold wrap-break-word">
                                guest@email.com
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                Metode Pembayaran
                            </p>

                            <h3 class="font-bold">
                                QRIS
                            </h3>

                        </div>

                        <div class="rounded-3xl bg-white/5 p-5">

                            <p class="mb-2 text-sm text-gray-400">
                                Tanggal Transaksi
                            </p>

                            <h3 class="font-bold">
                                26 Mei 2026, 20:30
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                {{-- Total --}}
                <div class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[40px] sm:p-6">

                    <h2 class="mb-6 text-2xl font-black">
                        Ringkasan Pembayaran
                    </h2>

                    <div class="space-y-4">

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

                        <div class="flex items-center justify-between gap-4 border-t border-white/10 pt-5">

                            <span class="font-bold">
                                Total Bayar
                            </span>

                            <span class="text-2xl font-black text-violet-400">
                                Rp 40.000
                            </span>

                        </div>

                    </div>

                </div>

                {{-- Timeline --}}
                <div class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[40px] sm:p-6">

                    <h2 class="mb-6 text-2xl font-black">
                        Timeline Transaksi
                    </h2>

                    <x-timelines.transaction-timeline :status="$status"/>

                </div>

                {{-- Support --}}
                <div class="rounded-[28px] border border-white/10 bg-slate-900 p-5 sm:rounded-[40px] sm:p-6">

                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-500/20 text-2xl">
                        💬
                    </div>

                    <h3 class="mb-3 text-xl font-black">
                        Butuh Bantuan?
                    </h3>

                    <p class="mb-6 text-sm leading-relaxed text-gray-400">
                        Simpan nomor invoice kamu dan hubungi support jika transaksi mengalami kendala.
                    </p>

                    <button
                        type="button"
                        onclick="showToast('info','Silakan hubungi support melalui email support@topupgame.com.')"
                        class="w-full rounded-2xl bg-cyan-500 px-5 py-3 font-bold transition hover:bg-cyan-600">

                        Hubungi Support

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
