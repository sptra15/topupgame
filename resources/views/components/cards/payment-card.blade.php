@props([
    'title' => 'Payment Method',
    'description' => 'Deskripsi metode pembayaran',
    'icon' => '💳',
    'fee' => '0%',
    'status' => 'active'
])

<div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[35px] p-5 sm:p-6 hover:-translate-y-1 hover:border-violet-500/50 transition duration-300">

    <div class="flex items-start justify-between gap-4 mb-6">

        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-violet-500/20 flex items-center justify-center text-2xl sm:text-3xl shrink-0">

            {{ $icon }}

        </div>

        @include('components.badges.status-badge',[
            'status' => $status
        ])

    </div>

    <h3 class="text-xl sm:text-2xl font-black mb-3 wrap-break-word">
        {{ $title }}
    </h3>

    <p class="text-gray-400 text-sm sm:text-base leading-relaxed mb-6">
        {{ $description }}
    </p>

    <div class="flex items-center justify-between gap-4 pt-5 border-t border-white/10">

        <span class="text-gray-400 text-sm">
            Fee
        </span>

        <span class="font-black text-violet-400">
            {{ $fee }}
        </span>

    </div>

</div>
