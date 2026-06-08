@extends('layouts.superadmin')

@section('content')

<section class="space-y-6">

    <div>

        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
            Global Monitoring
        </p>

        <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
            Promo Monitoring
        </h1>

        <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Pantau campaign promo, voucher terhubung, jumlah penggunaan, serta nilai diskon yang telah diberikan kepada customer.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'label' => 'Total Promo',
                'value' => $stats['total_promos'],
                'icon' => '🎁',
                'class' => 'text-violet-400',
            ],
            [
                'label' => 'Promo Aktif',
                'value' => $stats['active_promos'],
                'icon' => '✅',
                'class' => 'text-green-400',
            ],
            [
                'label' => 'Voucher Terhubung',
                'value' => $stats['linked_vouchers'],
                'icon' => '🎟️',
                'class' => 'text-cyan-400',
            ],
            [
                'label' => 'Redemption',
                'value' => $stats['total_redemptions'],
                'icon' => '📊',
                'class' => 'text-yellow-400',
            ],
            [
                'label' => 'Nilai Diskon',
                'value' => $stats['discount_value'],
                'icon' => '💰',
                'class' => 'text-green-400',
                'rupiah' => true,
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="text-2xl">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-sm text-gray-400">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 text-2xl font-black {{ $stat['class'] }}">

                    @if ($stat['rupiah'] ?? false)

                        Rp {{ number_format((float) $stat['value'], 0, ',', '.') }}

                    @else

                        {{ number_format((float) $stat['value'], 0, ',', '.') }}

                    @endif

                </p>

            </article>

        @endforeach

    </div>

    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <div class="responsive-scroll">

            <table class="w-full min-w-287.5 text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Campaign
                        </th>

                        <th class="px-5 py-4">
                            Audience
                        </th>

                        <th class="px-5 py-4">
                            Game
                        </th>

                        <th class="px-5 py-4">
                            Voucher
                        </th>

                        <th class="px-5 py-4">
                            Periode
                        </th>

                        <th class="px-5 py-4">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($promos as $promo)

                        <tr class="transition hover:bg-white/5">

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-500/10 text-xl">
                                        {{ $promo->icon }}
                                    </div>

                                    <div>

                                        <p class="font-black text-white">
                                            {{ $promo->title }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $promo->slug }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            <td class="px-5 py-4 text-sm font-semibold text-cyan-300">
                                {{ $promo->audienceLabel() }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-300">
                                {{ $promo->gameTargetLabel() }}
                            </td>

                            <td class="px-5 py-4 text-sm font-black text-yellow-300">
                                {{ $promo->vouchers_count }}
                            </td>

                            <td class="px-5 py-4 text-xs text-gray-400">
                                {{ $promo->periodLabel() }}
                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1 text-[11px] font-bold {{ $promo->lifecycleClass() }}">
                                    {{ $promo->lifecycleLabel() }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="px-5 py-14 text-center text-sm text-gray-400">

                                Data promo belum tersedia.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div>
        {{ $promos->links() }}
    </div>

</section>

@endsection
