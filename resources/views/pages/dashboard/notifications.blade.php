@extends('layouts.dashboard')

@section('content')

<section class="w-full max-w-full space-y-6 overflow-hidden lg:space-y-8">

    <x-ui.page-header
        title="Notifications"
        description="Lihat notifikasi transaksi, promo, wallet, dan membership."
        icon="🔔">

        <x-slot name="action">

            <x-ui.secondary-button onclick="showToast('success','Semua notifikasi berhasil ditandai sudah dibaca.')">
                Tandai Semua Dibaca
            </x-ui.secondary-button>

        </x-slot>

    </x-ui.page-header>

    <x-ui.card>

        <div class="space-y-4">

            @php
                $notifications = [
                    [
                        'title' => 'Top Up Berhasil',
                        'description' => 'Transaksi Mobile Legends 172 Diamond telah selesai.',
                        'time' => '2 menit lalu',
                        'icon' => '✅',
                        'class' => 'bg-green-500/20',
                        'unread' => true,
                    ],
                    [
                        'title' => 'Voucher Baru',
                        'description' => 'Kamu mendapatkan voucher GOLD20 untuk transaksi berikutnya.',
                        'time' => '1 jam lalu',
                        'icon' => '🎁',
                        'class' => 'bg-violet-500/20',
                        'unread' => true,
                    ],
                    [
                        'title' => 'Cashback Masuk',
                        'description' => 'Cashback sebesar Rp 5.000 telah masuk ke wallet.',
                        'time' => '3 jam lalu',
                        'icon' => '💰',
                        'class' => 'bg-cyan-500/20',
                        'unread' => true,
                    ],
                    [
                        'title' => 'Membership Gold Aktif',
                        'description' => 'Membership Gold kamu masih aktif dan dapat digunakan.',
                        'time' => '1 hari lalu',
                        'icon' => '👑',
                        'class' => 'bg-yellow-500/20',
                        'unread' => false,
                    ],
                ];
            @endphp

            @foreach($notifications as $notification)

                <article class="relative flex flex-col gap-5 rounded-3xl border p-5 sm:flex-row sm:items-center sm:justify-between
                    {{ $notification['unread'] ? 'border-violet-500/30 bg-violet-500/5' : 'border-white/10 bg-white/5' }}">

                    @if($notification['unread'])

                        <span class="absolute right-5 top-5 h-3 w-3 rounded-full bg-violet-500"></span>

                    @endif

                    <div class="flex min-w-0 items-start gap-4 pr-5">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-2xl {{ $notification['class'] }}">
                            {{ $notification['icon'] }}
                        </div>

                        <div class="min-w-0">

                            <h3 class="text-lg font-black">
                                {{ $notification['title'] }}
                            </h3>

                            <p class="mt-2 leading-relaxed text-gray-400">
                                {{ $notification['description'] }}
                            </p>

                            <p class="mt-3 text-sm text-gray-500">
                                {{ $notification['time'] }}
                            </p>

                        </div>

                    </div>

                    <button
                        type="button"
                        onclick="showToast('success','Notifikasi berhasil ditandai sudah dibaca.')"
                        class="w-full rounded-2xl bg-white/5 px-5 py-3 font-semibold transition hover:bg-white/10 sm:w-auto">

                        Tandai Dibaca

                    </button>

                </article>

            @endforeach

        </div>

    </x-ui.card>

</section>

@endsection