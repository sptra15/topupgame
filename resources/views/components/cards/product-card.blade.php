@props([
    'title' => 'Product Name',
    'subtitle' => 'Product Code',
    'price' => 'Rp 0',
    'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e',
    'status' => 'active',
    'buttonText' => 'Pilih Produk',
    'url' => '#'
])

<div class="bg-slate-900 border border-white/10 rounded-[28px] sm:rounded-[35px] overflow-hidden hover:-translate-y-1 hover:border-violet-500/50 transition duration-300">

    <div class="relative">

        <img
            src="{{ $image }}"
            alt="{{ $title }}"
            class="w-full h-44 sm:h-52 object-cover">

        <div class="absolute top-4 left-4">

            @include('components.badges.status-badge',[
                'status' => $status
            ])

        </div>

    </div>

    <div class="p-5 sm:p-6">

        <h3 class="text-xl sm:text-2xl font-black mb-2">
            {{ $title }}
        </h3>

        <p class="text-gray-400 text-sm mb-5">
            {{ $subtitle }}
        </p>

        <div class="flex items-center justify-between gap-4 mb-6">

            <span class="text-gray-400 text-sm">
                Harga
            </span>

            <span class="text-xl font-black text-violet-400">
                {{ $price }}
            </span>

        </div>

        <a href="{{ $url }}"
            class="block w-full text-center px-5 py-3 rounded-2xl bg-violet-600 hover:bg-violet-700 transition font-semibold">

            {{ $buttonText }}

        </a>

    </div>

</div>
