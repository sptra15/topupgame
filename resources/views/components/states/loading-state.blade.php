@props([
    'title' => 'Memuat Data',
    'description' => 'Mohon tunggu sebentar...'
])

<div class="w-full flex items-center justify-center py-16">

    <div class="max-w-md text-center">

        <div class="w-24 h-24 rounded-full bg-violet-500/20 flex items-center justify-center mx-auto mb-6">

            <div class="w-12 h-12 rounded-full border-4 border-violet-500 border-t-transparent animate-spin"></div>

        </div>

        <h3 class="text-3xl font-black mb-3">
            {{ $title }}
        </h3>

        <p class="text-gray-400 leading-relaxed">
            {{ $description }}
        </p>

    </div>

</div>