@props([
    'icon' => '⚠️',
    'title' => 'Terjadi Kesalahan',
    'description' => 'Maaf, terjadi kesalahan saat memuat data.',
    'buttonText' => 'Coba Lagi',
    'buttonHref' => '#'
])

<div class="w-full flex items-center justify-center py-16">

    <div class="max-w-md text-center">

        <div class="w-24 h-24 rounded-full bg-red-500/20 flex items-center justify-center text-5xl mx-auto mb-6">

            {{ $icon }}

        </div>

        <h3 class="text-3xl font-black mb-3">
            {{ $title }}
        </h3>

        <p class="text-gray-400 leading-relaxed mb-8">
            {{ $description }}
        </p>

        <a href="{{ $buttonHref }}"
            class="inline-flex px-6 py-4 rounded-2xl bg-red-600 hover:bg-red-700 transition font-semibold">

            {{ $buttonText }}

        </a>

    </div>

</div>