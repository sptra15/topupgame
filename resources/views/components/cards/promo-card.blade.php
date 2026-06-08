@props([
    'promo',
])

@php
    $voucher = $promo->primaryVoucher();

    $status = $promo->lifecycleStatus();

    $statusLabel = $promo->lifecycleLabel();

    $statusClass = $promo->lifecycleClass();

    $terms = collect(
        $promo->terms ?? []
    );

    $promoCode = $voucher?->code;

    $destinationUrl = $promo->destinationUrl();
@endphp

<article
    class="group relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900 transition duration-300 hover:-translate-y-1 hover:border-violet-500/50">

    <div class="relative overflow-hidden bg-linear-to-br {{ $promo->banner_gradient }} p-5 sm:p-6">

        <div class="absolute inset-0 bg-black/20">
        </div>

        <div class="relative">

            <div class="flex items-start justify-between gap-4">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-black/20 text-3xl">
                    {{ $promo->icon }}
                </div>

                <span class="rounded-full border px-3 py-1.5 text-[11px] font-bold {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>

            </div>

            <p class="mt-6 text-xs font-semibold uppercase tracking-widest text-white/70">
                {{ $promo->category_label ?: 'Promo Campaign' }}
            </p>

            <h2 class="mt-2 text-2xl font-black text-white">
                {{ $promo->title }}
            </h2>

            @if ($promo->badge_text)

                <span class="mt-3 inline-flex rounded-full border border-white/10 bg-black/20 px-3 py-1 text-[11px] font-bold text-white/80">
                    {{ $promo->badge_text }}
                </span>

            @endif

        </div>

    </div>

    <div class="space-y-4 p-5 sm:p-6">

        <p class="text-sm leading-relaxed text-gray-400">
            {{ $promo->description }}
        </p>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

            <div class="rounded-2xl bg-white/5 p-3">

                <p class="text-xs text-gray-500">
                    Berlaku Untuk
                </p>

                <p class="mt-1 text-sm font-black text-cyan-300">
                    {{ $promo->gameTargetLabel() }}
                </p>

            </div>

            <div class="rounded-2xl bg-white/5 p-3">

                <p class="text-xs text-gray-500">
                    Periode
                </p>

                <p class="mt-1 text-xs font-bold text-gray-300">
                    {{ $promo->periodLabel() }}
                </p>

            </div>

        </div>

        @if ($promoCode)

            <div class="rounded-2xl border border-violet-500/20 bg-violet-500/10 p-4">

                <p class="text-xs text-violet-200/70">
                    Gunakan Kode Voucher
                </p>

                <p class="mt-1 text-xl font-black tracking-wider text-violet-200">
                    {{ $promoCode }}
                </p>

            </div>

        @endif

        @if ($terms->isNotEmpty())

            <details class="rounded-2xl border border-white/10 bg-white/5 p-4">

                <summary class="cursor-pointer text-sm font-bold text-gray-300">
                    Syarat dan Ketentuan
                </summary>

                <ul class="mt-3 space-y-2 text-xs leading-relaxed text-gray-500">

                    @foreach ($terms as $term)

                        <li>
                            • {{ $term }}
                        </li>

                    @endforeach

                </ul>

            </details>

        @endif

        <div class="grid grid-cols-1 gap-3 {{ $promoCode ? 'sm:grid-cols-2' : '' }}">

            <a
                href="{{ $destinationUrl }}"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-center text-sm font-black text-white transition hover:bg-violet-700">

                Gunakan Promo

            </a>

            @if ($promoCode)

                <button
                    type="button"
                    x-data
                    @click="
                        navigator
                            .clipboard
                            .writeText(@js($promoCode))
                            .then(() => {
                                showSweetAlert(
                                    'success',
                                    'Kode Berhasil Disalin',
                                    @js('Kode voucher '.$promoCode.' berhasil disalin.')
                                );
                            })
                            .catch(() => {
                                showSweetAlert(
                                    'warning',
                                    'Salin Secara Manual',
                                    @js('Gunakan kode voucher: '.$promoCode)
                                );
                            });
                    "
                    class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-black text-white transition hover:bg-white/10">

                    Salin Kode

                </button>

            @endif

        </div>

    </div>

</article>
