@extends('layouts.admin')

@section('content')

<script
    id="promoData"
    type="application/json">
    @json(
        $promoData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<script
    id="promoGameData"
    type="application/json">
    @json(
        $games,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<script
    id="promoVoucherData"
    type="application/json">
    @json(
        $vouchers,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<section
    x-data="{
        addOpen: false,
        editOpen: false,

        promos: JSON.parse(
            document
                .getElementById('promoData')
                .textContent
        ),

        games: JSON.parse(
            document
                .getElementById('promoGameData')
                .textContent
        ),

        vouchers: JSON.parse(
            document
                .getElementById('promoVoucherData')
                .textContent
        ),

        editAction: '',

        editPromo: {
            title: '',
            short_title: '',
            slug: '',
            category_label: '',
            description: '',
            icon: '🎁',
            banner_gradient: 'from-violet-600 via-indigo-800 to-slate-950',
            badge_text: '',
            audience: 'all',
            terms_text: '',
            is_public: '1',
            is_active: '1',
            starts_at: '',
            ends_at: '',
            game_ids: [],
            voucher_ids: []
        },

        slugify(value) {
            return String(value ?? '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        openEdit(id) {
            const promo =
                this.promos[id];

            if (!promo) {
                showSweetAlert(
                    'error',
                    'Data Tidak Ditemukan',
                    'Campaign promo tidak ditemukan.'
                );

                return;
            }

            this.editAction =
                promo.update_url;

            this.editPromo = {
                title:
                    promo.title ?? '',

                short_title:
                    promo.short_title ?? '',

                slug:
                    promo.slug ?? '',

                category_label:
                    promo.category_label ?? '',

                description:
                    promo.description ?? '',

                icon:
                    promo.icon ?? '🎁',

                banner_gradient:
                    promo.banner_gradient
                    ?? 'from-violet-600 via-indigo-800 to-slate-950',

                badge_text:
                    promo.badge_text ?? '',

                audience:
                    promo.audience ?? 'all',

                terms_text:
                    promo.terms_text ?? '',

                is_public:
                    String(
                        promo.is_public
                        ?? '1'
                    ),

                is_active:
                    String(
                        promo.is_active
                        ?? '1'
                    ),

                starts_at:
                    promo.starts_at ?? '',

                ends_at:
                    promo.ends_at ?? '',

                game_ids:
                    Array.isArray(
                        promo.game_ids
                    )
                        ? promo.game_ids
                            .map(String)
                        : [],

                voucher_ids:
                    Array.isArray(
                        promo.voucher_ids
                    )
                        ? promo.voucher_ids
                            .map(String)
                        : []
            };

            this.editOpen = true;
        },

        closeEdit() {
            this.editOpen = false;
            this.editAction = '';
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
                Promotion Campaign
            </p>

            <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
                Promos
            </h1>

            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
                Kelola campaign promo publik, target game, periode tampil, banner, syarat penggunaan, dan voucher yang terhubung.
            </p>

        </div>

        @can('promos.create')

            <button
                type="button"
                @click="addOpen = true"
                class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                ＋ Tambah Promo

            </button>

        @endcan

    </div>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-5">

        @foreach([
            [
                'label' => 'Total Campaign',
                'value' => $stats['total'],
                'icon' => '🎁',
                'class' => 'text-violet-400',
            ],
            [
                'label' => 'Promo Aktif',
                'value' => $stats['active'],
                'icon' => '✅',
                'class' => 'text-green-400',
            ],
            [
                'label' => 'Terjadwal',
                'value' => $stats['scheduled'],
                'icon' => '🗓️',
                'class' => 'text-blue-400',
            ],
            [
                'label' => 'Tampil Publik',
                'value' => $stats['public'],
                'icon' => '🌐',
                'class' => 'text-cyan-400',
            ],
            [
                'label' => 'Voucher Terhubung',
                'value' => $stats['vouchers'],
                'icon' => '🎟️',
                'class' => 'text-yellow-400',
            ],
        ] as $stat)

            <article class="rounded-3xl border border-white/10 bg-slate-900 p-5">

                <div class="text-2xl">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-sm text-gray-400">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 text-3xl font-black {{ $stat['class'] }}">
                    {{ number_format($stat['value']) }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('admin.promos.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 md:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_180px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari judul, slug, deskripsi, atau kode voucher..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="audience"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">

            <option value="">
                Semua Audience
            </option>

            <option value="all" @selected(request('audience') === 'all')>
                Semua Customer
            </option>

            <option value="guest" @selected(request('audience') === 'guest')>
                Guest Only
            </option>

            <option value="user" @selected(request('audience') === 'user')>
                User Login Only
            </option>

            <option value="member" @selected(request('audience') === 'member')>
                Member Only
            </option>

        </select>

        <select
            name="status"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">

            <option value="">
                Semua Status
            </option>

            <option value="active" @selected(request('status') === 'active')>
                Active
            </option>

            <option value="scheduled" @selected(request('status') === 'scheduled')>
                Scheduled
            </option>

            <option value="expired" @selected(request('status') === 'expired')>
                Expired
            </option>

            <option value="inactive" @selected(request('status') === 'inactive')>
                Inactive
            </option>

        </select>

        <button
            type="submit"
            class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold text-white">

            🔍 Filter

        </button>

        <a
            href="{{ route('admin.promos.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold text-white">

            Reset

        </a>

    </form>

    {{-- =========================================================
        PROMO GRID
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        @forelse ($promos as $promo)

            <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

                <div class="relative overflow-hidden bg-linear-to-br {{ $promo->banner_gradient }} p-5 sm:p-6">

                    <div class="absolute inset-0 bg-black/20">
                    </div>

                    <div class="relative flex items-start justify-between gap-4">

                        <div class="flex items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-black/20 text-2xl">
                                {{ $promo->icon }}
                            </div>

                            <div>

                                <p class="text-xs font-semibold uppercase tracking-widest text-white/70">
                                    {{ $promo->category_label ?: 'Promo Campaign' }}
                                </p>

                                <h2 class="mt-2 text-xl font-black text-white">
                                    {{ $promo->title }}
                                </h2>

                            </div>

                        </div>

                        <span class="rounded-full border px-3 py-1.5 text-[11px] font-bold {{ $promo->lifecycleClass() }}">
                            {{ $promo->lifecycleLabel() }}
                        </span>

                    </div>

                </div>

                <div class="space-y-4 p-5 sm:p-6">

                    <p class="text-sm leading-relaxed text-gray-400">
                        {{ $promo->description }}
                    </p>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                        <div class="rounded-2xl bg-white/5 p-3">

                            <p class="text-xs text-gray-500">
                                Audience
                            </p>

                            <p class="mt-1 text-sm font-black text-cyan-300">
                                {{ $promo->audienceLabel() }}
                            </p>

                        </div>

                        <div class="rounded-2xl bg-white/5 p-3">

                            <p class="text-xs text-gray-500">
                                Target Game
                            </p>

                            <p class="mt-1 text-sm font-black text-violet-300">
                                {{ $promo->gameTargetLabel() }}
                            </p>

                        </div>

                        <div class="rounded-2xl bg-white/5 p-3">

                            <p class="text-xs text-gray-500">
                                Voucher
                            </p>

                            <p class="mt-1 text-sm font-black text-yellow-300">
                                {{ $promo->vouchers->count() }}
                                kode
                            </p>

                        </div>

                    </div>

                    <p class="text-xs text-gray-500">
                        🗓️ {{ $promo->periodLabel() }}
                    </p>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                        @can('promos.update')

                            <button
                                type="button"
                                @click="openEdit({{ $promo->id }})"
                                class="rounded-2xl border border-violet-500/20 bg-violet-500/10 px-4 py-3 text-sm font-bold text-violet-300">

                                Edit

                            </button>

                        @endcan

                        @can('promos.toggle')

                            <form
                                action="{{ route('admin.promos.toggle', $promo) }}"
                                method="POST"
                                class="js-confirm-form"
                                data-confirm-title="Ubah Status Promo?"
                                data-confirm-text="Status campaign {{ $promo->title }} akan diperbarui."
                                data-confirm-button="Ya, Ubah Status"
                                data-cancel-button="Batal"
                                data-confirm-icon="question">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="w-full rounded-2xl border border-yellow-500/20 bg-yellow-500/10 px-4 py-3 text-sm font-bold text-yellow-300">

                                    Toggle

                                </button>

                            </form>

                        @endcan

                        @can('promos.delete')

                            <form
                                action="{{ route('admin.promos.destroy', $promo) }}"
                                method="POST"
                                class="js-confirm-form"
                                data-confirm-title="Hapus Promo?"
                                data-confirm-text="Campaign {{ $promo->title }} akan dihapus. Voucher terkait tetap tersimpan."
                                data-confirm-button="Ya, Hapus"
                                data-cancel-button="Batal"
                                data-confirm-icon="warning">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="w-full rounded-2xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm font-bold text-red-300">

                                    Hapus

                                </button>

                            </form>

                        @endcan

                    </div>

                </div>

            </article>

        @empty

            <div class="col-span-full rounded-3xl border border-white/10 bg-slate-900 p-10 text-center">

                <div class="text-4xl">
                    🎁
                </div>

                <h2 class="mt-4 text-xl font-black text-white">
                    Promo Belum Tersedia
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Tambahkan campaign promo pertama melalui tombol Tambah Promo.
                </p>

            </div>

        @endforelse

    </div>

    <div>
        {{ $promos->links() }}
    </div>

    {{-- =========================================================
        ADD MODAL
    ========================================================== --}}
    <div
        x-show="addOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="addOpen = false"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black text-white">
                    Tambah Campaign Promo
                </h2>

                <button
                    type="button"
                    @click="addOpen = false"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                action="{{ route('admin.promos.store') }}"
                method="POST">

                @csrf

                <div class="max-h-[72vh] overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.promos.partials.create-form')

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="addOpen = false"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white">

                        Simpan Promo

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- =========================================================
        EDIT MODAL
    ========================================================== --}}
    <div
        x-show="editOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="closeEdit()"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <h2 class="text-xl font-black text-white">
                    Edit Campaign Promo
                </h2>

                <button
                    type="button"
                    @click="closeEdit()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                :action="editAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="max-h-[72vh] overflow-y-auto p-5 sm:p-7">

                    @include('pages.admin.promos.partials.edit-form')

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeEdit()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white">

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection
