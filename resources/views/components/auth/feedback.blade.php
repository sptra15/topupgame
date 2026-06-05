@if (session('success'))

    <div class="mb-5 rounded-2xl border border-green-500/20 bg-green-500/10 p-4">

        <div class="flex items-start gap-3">

            <span class="shrink-0 text-lg">
                ✅
            </span>

            <div class="min-w-0">

                <h3 class="text-sm font-black text-green-300">
                    Berhasil
                </h3>

                <p class="mt-1 text-sm leading-relaxed text-gray-300">
                    {{ session('success') }}
                </p>

            </div>

        </div>

    </div>

@endif

@if (session('error'))

    <div class="mb-5 rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

        <div class="flex items-start gap-3">

            <span class="shrink-0 text-lg">
                ⚠️
            </span>

            <div class="min-w-0">

                <h3 class="text-sm font-black text-red-300">
                    Terjadi Kesalahan
                </h3>

                <p class="mt-1 text-sm leading-relaxed text-gray-300">
                    {{ session('error') }}
                </p>

            </div>

        </div>

    </div>

@endif

@if ($errors->any())

    <div class="mb-5 rounded-2xl border border-red-500/20 bg-red-500/10 p-4">

        <div class="flex items-start gap-3">

            <span class="shrink-0 text-lg">
                ⚠️
            </span>

            <div class="min-w-0">

                <h3 class="text-sm font-black text-red-300">
                    Periksa Kembali Form
                </h3>

                <ul class="mt-2 space-y-1 text-sm leading-relaxed text-gray-300">

                    @foreach ($errors->all() as $error)

                        <li>
                            • {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        </div>

    </div>

@endif
