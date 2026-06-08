@extends('layouts.public')

@section('content')

<div
    x-data="{
        search: '',
        status: 'all',

        matchesPromo(title, description, lifecycle) {
            const keyword =
                this.search
                    .trim()
                    .toLowerCase();

            const matchesKeyword =
                keyword === '' ||
                String(title)
                    .toLowerCase()
                    .includes(keyword) ||
                String(description)
                    .toLowerCase()
                    .includes(keyword);

            const matchesStatus =
                this.status === 'all' ||
                lifecycle === this.status;

            return matchesKeyword &&
                matchesStatus;
        }
    }">

    {{-- =========================================================
        HERO
    ========================================================== --}}
    <section class="relative overflow-hidden border-b border-white/10">

        <div class="absolute inset-0 bg-linear-to-br from-violet-950 via-slate-950 to-cyan-950">
        </div>

        <div class="absolute inset-0 bg-black/20">
        </div>

        <div class="relative mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                IBAYSTORE Promotion
            </p>

            <h1 class="mt-3 max-w-3xl text-4xl font-black text-white sm:text-6xl">
                Promo Top Up Game
            </h1>

            <p class="mt-5 max-w-2xl text-sm leading-relaxed text-white/70 sm:text-base">
                Temukan promo aktif, voucher terbaru, dan campaign mendatang untuk top up game favoritmu.
            </p>

        </div>

    </section>

    {{-- =========================================================
        CONTENT
    ========================================================== --}}
    <section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 sm:grid-cols-[minmax(0,1fr)_190px]">

            <input
                x-model="search"
                type="search"
                placeholder="Cari promo..."
                class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

            <select
                x-model="status"
                class="rounded-2xl border border-white/10 bg-slate-950 px-5 py-3.5 text-sm text-white">

                <option value="all">
                    Semua Promo
                </option>

                <option value="active">
                    Sedang Aktif
                </option>

                <option value="scheduled">
                    Akan Datang
                </option>

            </select>

        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-2 xl:grid-cols-3">

            @forelse ($promos as $promo)

                <div
                    x-show="
                        matchesPromo(
                            @js($promo->title),
                            @js($promo->description),
                            @js($promo->lifecycleStatus())
                        )
                    "
                    x-cloak>

                    <x-cards.promo-card
                        :promo="$promo"
                    />

                </div>

            @empty

                <div class="col-span-full rounded-3xl border border-white/10 bg-slate-900 p-10 text-center">

                    <div class="text-4xl">
                        🎁
                    </div>

                    <h2 class="mt-4 text-xl font-black text-white">
                        Promo Belum Tersedia
                    </h2>

                    <p class="mt-2 text-sm text-gray-400">
                        Belum ada promo publik yang aktif atau terjadwal.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
