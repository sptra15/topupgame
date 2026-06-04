@props([
    'title' => 'Website Sedang Maintenance',
    'message' => 'Kami sedang melakukan peningkatan sistem agar layanan lebih stabil.',
])

<div class="min-h-screen bg-slate-950 text-white flex items-center justify-center px-4">

    <div class="max-w-3xl text-center">

        <div class="w-32 h-32 rounded-full bg-yellow-500/20 flex items-center justify-center text-7xl mx-auto mb-10">

            🛠️

        </div>

        <h1 class="text-5xl lg:text-7xl font-black mb-8">
            {{ $title }}
        </h1>

        <p class="text-gray-400 text-lg leading-relaxed mb-10">
            {{ $message }}
        </p>

        <a href="/"
            class="inline-flex px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition">

            Kembali ke Home

        </a>

    </div>

</div>