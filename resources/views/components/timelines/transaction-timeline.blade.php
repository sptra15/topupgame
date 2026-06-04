@props([
    'status' => 'pending'
])

@php
    $status = strtolower($status);

    $steps = [
        [
            'title' => 'Pesanan Dibuat',
            'description' => 'Invoice berhasil dibuat dan data pesanan sudah tersimpan.',
            'icon' => '🧾',
            'active' => true,
        ],
        [
            'title' => 'Menunggu Pembayaran',
            'description' => 'Selesaikan pembayaran menggunakan metode yang telah dipilih.',
            'icon' => '💳',
            'active' => in_array($status, ['pending', 'processing', 'success']),
        ],
        [
            'title' => 'Pembayaran Diverifikasi',
            'description' => 'Sistem sedang memeriksa dan mengonfirmasi pembayaran.',
            'icon' => '🔍',
            'active' => in_array($status, ['processing', 'success']),
        ],
        [
            'title' => 'Top Up Diproses',
            'description' => 'Pesanan diteruskan ke provider untuk diproses.',
            'icon' => '⚡',
            'active' => in_array($status, ['processing', 'success']),
        ],
        [
            'title' => 'Transaksi Selesai',
            'description' => 'Top up berhasil masuk ke akun game tujuan.',
            'icon' => '✅',
            'active' => $status === 'success',
        ],
    ];
@endphp

<div class="space-y-0">

    @foreach($steps as $index => $step)

        <div class="relative flex gap-4 sm:gap-5">

            {{-- Line --}}
            @if(!$loop->last)

                <div
                    class="absolute left-6 top-12 h-full w-px
                        {{ $step['active'] ? 'bg-violet-500' : 'bg-white/10' }}">
                </div>

            @endif

            {{-- Icon --}}
            <div
                class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-lg
                    {{ $step['active']
                        ? 'border-violet-500/40 bg-violet-500/20'
                        : 'border-white/10 bg-white/5 grayscale opacity-60' }}">

                {{ $step['icon'] }}

            </div>

            {{-- Content --}}
            <div class="min-w-0 pb-8">

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">

                    <h3
                        class="font-bold
                            {{ $step['active'] ? 'text-white' : 'text-gray-500' }}">

                        {{ $step['title'] }}

                    </h3>

                    @if($step['active'])

                        <span class="inline-flex w-fit rounded-full bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-400">
                            Selesai
                        </span>

                    @else

                        <span class="inline-flex w-fit rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-gray-500">
                            Menunggu
                        </span>

                    @endif

                </div>

                <p
                    class="mt-2 text-sm leading-relaxed
                        {{ $step['active'] ? 'text-gray-400' : 'text-gray-600' }}">

                    {{ $step['description'] }}

                </p>

            </div>

        </div>

    @endforeach

</div>
