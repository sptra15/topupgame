@props([
    'code' => 'PROMO',
    'title' => 'Promo Title',
    'description' => 'Deskripsi promo',
    'type' => 'Discount',
    'status' => 'active',
    'url' => '/games'
])

<div class="relative overflow-hidden bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[35px] p-5 sm:p-6 hover:-translate-y-1 hover:border-violet-500/50 transition duration-300">

    <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-violet-600/10"></div>

    <div class="relative z-10">

        <div class="flex items-start justify-between gap-4 mb-6">

            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-violet-500/20 flex items-center justify-center text-3xl shrink-0">
                🎁
            </div>

            @include('components.badges.status-badge',[
                'status' => $status
            ])

        </div>

        <span class="inline-flex px-4 py-2 rounded-xl bg-white/5 text-gray-400 text-sm mb-4">
            {{ $type }}
        </span>

        <h2 class="text-3xl font-black mb-2">
            {{ $code }}
        </h2>

        <h3 class="text-xl font-bold mb-3">
            {{ $title }}
        </h3>

        <p class="text-gray-400 leading-relaxed mb-6">
            {{ $description }}
        </p>

        <div class="grid grid-cols-2 gap-3">

            <a href="{{ $url }}"
                class="text-center px-5 py-3 rounded-2xl bg-violet-600 hover:bg-violet-700 transition font-semibold">

                Pakai

            </a>

            <button
                type="button"
                onclick="showToast('success','Kode promo berhasil disalin.')"
                class="px-5 py-3 rounded-2xl bg-white/5 hover:bg-white/10 transition font-semibold">

                Salin

            </button>

        </div>

    </div>

</div>
