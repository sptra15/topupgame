<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>404 - Page Not Found</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-slate-950 text-white min-h-screen overflow-hidden">

    <main class="min-h-screen flex items-center justify-center px-4 py-16">

        <div class="max-w-4xl text-center">

            <div class="relative">

                <div class="absolute inset-0 bg-violet-600/20 blur-3xl rounded-full"></div>

                <h1 class="relative text-[8rem] sm:text-[12rem] lg:text-[16rem] font-black leading-none gradient-text">
                    404
                </h1>

            </div>

            <h2 class="text-4xl sm:text-5xl font-black mb-5">
                Halaman Tidak Ditemukan
            </h2>

            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-10">
                Link yang kamu buka tidak tersedia, sudah dipindahkan, atau belum dibuat.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">

                <a href="/"
                    class="px-8 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition font-semibold">

                    Kembali Home

                </a>

                <a href="/games"
                    class="px-8 py-4 rounded-2xl border border-white/10 hover:bg-white/5 transition font-semibold">

                    Lihat Game

                </a>

            </div>

        </div>

    </main>

</body>
</html>