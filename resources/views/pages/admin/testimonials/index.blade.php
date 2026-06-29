@extends('layouts.admin')

@section('content')
<section class="space-y-8">

    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="mb-3 inline-flex rounded-full border border-violet-400/30 bg-violet-500/10 px-4 py-2 text-sm font-semibold text-violet-200">
                Customer Social Proof
            </p>

            <h1 class="text-4xl font-black text-white md:text-5xl">
                Customer Testimonials
            </h1>

            <p class="mt-3 max-w-3xl text-slate-400">
                Kelola testimoni dari customer yang benar-benar membeli produk. Admin menentukan testimoni mana yang tampil di homepage, game, atau produk.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-3xl border border-emerald-400/30 bg-emerald-500/10 px-5 py-4 text-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-3xl border border-red-400/30 bg-red-500/10 px-5 py-4 text-red-100">
            <p class="font-bold">Ada input yang belum benar:</p>
            <ul class="mt-2 list-inside list-disc text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Total Testimoni</p>
            <p class="mt-2 text-3xl font-black text-white">{{ number_format($stats['total']) }}</p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Pending</p>
            <p class="mt-2 text-3xl font-black text-yellow-300">{{ number_format($stats['pending']) }}</p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Approved</p>
            <p class="mt-2 text-3xl font-black text-emerald-300">{{ number_format($stats['approved']) }}</p>
        </div>

        <div class="rounded-[28px] border border-white/10 bg-slate-900/80 p-6">
            <p class="text-sm text-slate-400">Homepage</p>
            <p class="mt-2 text-3xl font-black text-violet-300">{{ number_format($stats['homepage']) }}</p>
        </div>
    </div>

    <div class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6">
        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="grid gap-4 lg:grid-cols-5">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari invoice, customer, game, produk..."
                class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600 lg:col-span-2">

            <select name="status" class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua Status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="rating" class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua Rating</option>
                @foreach ([5,4,3,2,1] as $rating)
                    <option value="{{ $rating }}" @selected((string) request('rating') === (string) $rating)>
                        {{ $rating }} Bintang
                    </option>
                @endforeach
            </select>

            <select name="display" class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                <option value="">Semua Display</option>
                <option value="homepage" @selected(request('display') === 'homepage')>Homepage</option>
                <option value="game" @selected(request('display') === 'game')>Game</option>
                <option value="product" @selected(request('display') === 'product')>Product</option>
                <option value="featured" @selected(request('display') === 'featured')>Featured</option>
            </select>

            <div class="flex flex-wrap gap-3 lg:col-span-5">
                <button class="rounded-2xl bg-violet-600 px-5 py-3 font-bold text-white hover:bg-violet-700">
                    Filter
                </button>

                <a href="{{ route('admin.testimonials.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 font-bold text-white hover:bg-white/10">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="rounded-[32px] border border-white/10 bg-slate-900/80 p-6">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1200px] text-left">
                <thead>
                    <tr class="border-b border-white/10 text-xs uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-4">Testimoni</th>
                        <th class="px-4 py-4">Produk Dibeli</th>
                        <th class="px-4 py-4">Invoice</th>
                        <th class="px-4 py-4">Rating</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Display</th>
                        <th class="px-4 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-white/10">
                    @forelse ($testimonials as $testimonial)
                        <tr class="text-sm">
                            <td class="px-4 py-5">
                                <div class="max-w-lg">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-black text-white">
                                            {{ $testimonial->displayName() }}
                                        </p>

                                        @if ($testimonial->is_featured)
                                            <span class="rounded-full border border-yellow-500/20 bg-yellow-500/10 px-2 py-1 text-[10px] font-bold text-yellow-300">
                                                Featured
                                            </span>
                                        @endif
                                    </div>

                                    @if ($testimonial->title)
                                        <p class="mt-2 font-bold text-slate-200">
                                            {{ $testimonial->title }}
                                        </p>
                                    @endif

                                    <p class="mt-2 text-slate-400">
                                        {{ $testimonial->shortMessage(160) }}
                                    </p>
                                </div>
                            </td>

                            <td class="px-4 py-5">
                                <p class="font-bold text-white">
                                    {{ $testimonial->product?->name ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $testimonial->game?->name ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-5">
                                <p class="font-bold text-slate-300">
                                    {{ $testimonial->transaction?->invoice_code ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $testimonial->created_at?->format('d M Y H:i') }}
                                </p>
                            </td>

                            <td class="px-4 py-5 text-yellow-300">
                                {{ $testimonial->ratingStars() }}
                            </td>

                            <td class="px-4 py-5">
                                <span class="rounded-full border px-3 py-1.5 text-xs font-bold {{ $testimonial->statusClass() }}">
                                    {{ $testimonial->statusLabel() }}
                                </span>
                            </td>

                            <td class="px-4 py-5">
                                <div class="flex flex-wrap gap-2">
                                    @if ($testimonial->show_on_homepage)
                                        <span class="rounded-full border border-violet-500/20 bg-violet-500/10 px-2 py-1 text-[10px] font-bold text-violet-300">
                                            Homepage
                                        </span>
                                    @endif

                                    @if ($testimonial->show_on_game)
                                        <span class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-2 py-1 text-[10px] font-bold text-cyan-300">
                                            Game
                                        </span>
                                    @endif

                                    @if ($testimonial->show_on_product)
                                        <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2 py-1 text-[10px] font-bold text-emerald-300">
                                            Product
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-5">
                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        onclick="openTestimonialModal('edit-testimonial-modal-{{ $testimonial->id }}')"
                                        class="rounded-xl bg-violet-600 px-3 py-2 text-xs font-bold text-white hover:bg-violet-700">
                                        Moderasi
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openTestimonialModal('delete-testimonial-modal-{{ $testimonial->id }}')"
                                        class="rounded-xl border border-red-500/30 bg-red-500/10 px-3 py-2 text-xs font-bold text-red-200 hover:bg-red-500/20">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <h3 class="text-2xl font-black text-white">
                                    Belum ada testimoni
                                </h3>

                                <p class="mt-2 text-slate-400">
                                    Testimoni akan muncul setelah customer memberikan testimoni dari transaksi sukses.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $testimonials->links() }}
        </div>
    </div>
</section>

@foreach ($testimonials as $testimonial)

    <div
        id="edit-testimonial-modal-{{ $testimonial->id }}"
        class="testimonial-modal fixed inset-0 z-[100] hidden overflow-y-auto bg-black/70 px-4 py-8 backdrop-blur-sm">

        <div class="mx-auto max-w-4xl rounded-[32px] border border-white/10 bg-slate-900 shadow-2xl shadow-black/50">
            <div class="flex items-start justify-between gap-4 border-b border-white/10 p-6">
                <div>
                    <h2 class="text-2xl font-black text-white">
                        Moderasi Testimoni
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Produk: {{ $testimonial->product?->name ?? '-' }} • Game: {{ $testimonial->game?->name ?? '-' }}
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeTestimonialModal('edit-testimonial-modal-{{ $testimonial->id }}')"
                    class="rounded-2xl border border-white/10 px-4 py-2 font-black text-white hover:bg-white/10">
                    ✕
                </button>
            </div>

            <form
                action="{{ route('admin.testimonials.moderate', $testimonial) }}"
                method="POST"
                class="max-h-[78vh] overflow-y-auto p-6">
                @csrf
                @method('PATCH')

                <div class="grid gap-5 lg:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Nama Customer</label>
                        <input
                            type="text"
                            name="customer_name"
                            value="{{ $testimonial->customer_name }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Rating</label>
                        <select
                            name="rating"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                            @foreach ([5,4,3,2,1] as $rating)
                                <option value="{{ $rating }}" @selected($testimonial->rating === $rating)>
                                    {{ $rating }} Bintang
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Judul</label>
                        <input
                            type="text"
                            name="title"
                            value="{{ $testimonial->title }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Isi Testimoni</label>
                        <textarea
                            name="message"
                            rows="5"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ $testimonial->message }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Status Moderasi</label>
                        <select
                            name="status"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($testimonial->status === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Display Order</label>
                        <input
                            type="number"
                            min="0"
                            max="9999"
                            name="display_order"
                            value="{{ $testimonial->display_order }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                    </div>

                    <div class="lg:col-span-2 grid gap-4 md:grid-cols-4">
                        <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                            <input
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                @checked($testimonial->is_featured)
                                class="rounded border-white/10 bg-slate-900 text-violet-600">
                            Featured
                        </label>

                        <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                            <input
                                type="checkbox"
                                name="show_on_homepage"
                                value="1"
                                @checked($testimonial->show_on_homepage)
                                class="rounded border-white/10 bg-slate-900 text-violet-600">
                            Homepage
                        </label>

                        <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                            <input
                                type="checkbox"
                                name="show_on_game"
                                value="1"
                                @checked($testimonial->show_on_game)
                                class="rounded border-white/10 bg-slate-900 text-violet-600">
                            Game
                        </label>

                        <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                            <input
                                type="checkbox"
                                name="show_on_product"
                                value="1"
                                @checked($testimonial->show_on_product)
                                class="rounded border-white/10 bg-slate-900 text-violet-600">
                            Product
                        </label>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-200">Catatan Admin</label>
                        <textarea
                            name="admin_note"
                            rows="4"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">{{ $testimonial->admin_note }}</textarea>
                    </div>
                </div>

                <div class="sticky bottom-0 -mx-6 mt-6 flex flex-col gap-3 border-t border-white/10 bg-slate-900/95 p-6 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        onclick="closeTestimonialModal('edit-testimonial-modal-{{ $testimonial->id }}')"
                        class="rounded-2xl border border-white/10 px-6 py-3 font-bold text-white hover:bg-white/10">
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-6 py-3 font-bold text-white hover:bg-violet-700">
                        Simpan Moderasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div
        id="delete-testimonial-modal-{{ $testimonial->id }}"
        class="testimonial-modal fixed inset-0 z-[100] hidden overflow-y-auto bg-black/70 px-4 py-8 backdrop-blur-sm">

        <div class="mx-auto max-w-xl rounded-[32px] border border-white/10 bg-slate-900 p-6 shadow-2xl shadow-black/50">
            <h2 class="text-2xl font-black text-white">
                Hapus Testimoni?
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-slate-400">
                Testimoni dari <span class="font-bold text-white">{{ $testimonial->displayName() }}</span> akan dihapus.
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    onclick="closeTestimonialModal('delete-testimonial-modal-{{ $testimonial->id }}')"
                    class="rounded-2xl border border-white/10 px-6 py-3 font-bold text-white hover:bg-white/10">
                    Batal
                </button>

                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button class="w-full rounded-2xl bg-red-600 px-6 py-3 font-bold text-white hover:bg-red-700">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

@endforeach

<script>
    function openTestimonialModal(id) {
        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeTestimonialModal(id) {
        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.add('hidden');

        const openedModal = document.querySelector('.testimonial-modal:not(.hidden)');

        if (!openedModal) {
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }

        document.querySelectorAll('.testimonial-modal').forEach(function (modal) {
            modal.classList.add('hidden');
        });

        document.body.classList.remove('overflow-hidden');
    });
</script>
@endsection
