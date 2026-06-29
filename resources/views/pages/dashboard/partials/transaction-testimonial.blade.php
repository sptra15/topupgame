@php
    $testimonial = $transaction->testimonial;
    $canSubmitTestimonial =
        $transaction->isSuccess()
        &&
        $testimonial === null;
@endphp

<div class="mt-8 rounded-[30px] border border-white/10 bg-slate-900/80 p-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="app-kicker">
                Customer Testimonial
            </p>

            <h2 class="mt-2 text-2xl font-black text-white">
                Testimoni Produk yang Dibeli
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                Testimoni hanya bisa dikirim setelah transaksi berhasil dan akan tampil setelah disetujui admin.
            </p>
        </div>

        @if ($testimonial)
            <span class="rounded-full border px-4 py-2 text-xs font-black {{ $testimonial->statusClass() }}">
                {{ $testimonial->statusLabel() }}
            </span>
        @endif
    </div>

    @if (! $transaction->isSuccess())

        <div class="mt-5 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4 text-sm leading-relaxed text-yellow-100">
            Testimoni hanya tersedia setelah status transaksi menjadi <strong>Top Up Berhasil</strong>.
        </div>

    @elseif ($canSubmitTestimonial)

        <form
            action="{{ route('dashboard.testimonials.store', $transaction) }}"
            method="POST"
            class="mt-6 grid gap-5">
            @csrf

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">
                        Rating
                    </label>

                    <select
                        name="rating"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                        <option value="5">★★★★★ - Sangat Puas</option>
                        <option value="4">★★★★☆ - Puas</option>
                        <option value="3">★★★☆☆ - Cukup</option>
                        <option value="2">★★☆☆☆ - Kurang</option>
                        <option value="1">★☆☆☆☆ - Tidak Puas</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-200">
                        Nama yang Ditampilkan
                    </label>

                    <input
                        type="text"
                        name="customer_name"
                        value="{{ old('customer_name', auth()->user()?->name) }}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">
                    Judul Testimoni
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Proses cepat dan aman"
                    class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-200">
                    Isi Testimoni
                </label>

                <textarea
                    name="message"
                    rows="5"
                    required
                    placeholder="Ceritakan pengalaman top up produk ini..."
                    class="w-full rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white placeholder:text-slate-600">{{ old('message') }}</textarea>
            </div>

            <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-slate-200">
                <input
                    type="checkbox"
                    name="show_customer_name"
                    value="1"
                    checked
                    class="rounded border-white/10 bg-slate-900 text-violet-600">

                Tampilkan nama saya pada testimoni
            </label>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-sm text-slate-400">
                Produk:
                <span class="font-bold text-white">
                    {{ $transaction->product?->name ?? '-' }}
                </span>
                • Game:
                <span class="font-bold text-white">
                    {{ $transaction->game?->name ?? '-' }}
                </span>
            </div>

            <div>
                <button
                    type="submit"
                    class="app-btn app-btn-primary">
                    Kirim Testimoni
                </button>
            </div>
        </form>

    @else

        <div class="mt-6 space-y-5">
            <div class="rounded-3xl border border-white/10 bg-slate-950 p-5">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xl text-yellow-300">
                        {{ $testimonial->ratingStars() }}
                    </span>

                    <span class="text-sm text-slate-500">
                        {{ $testimonial->created_at?->format('d M Y, H:i') }}
                    </span>
                </div>

                @if ($testimonial->title)
                    <h3 class="mt-4 text-xl font-black text-white">
                        {{ $testimonial->title }}
                    </h3>
                @endif

                <p class="mt-3 text-sm leading-relaxed text-slate-300">
                    {{ $testimonial->message }}
                </p>

                @if ($testimonial->admin_note)
                    <div class="mt-4 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4 text-sm text-yellow-100">
                        <strong>Catatan admin:</strong>
                        {{ $testimonial->admin_note }}
                    </div>
                @endif
            </div>

            @if (in_array($testimonial->status, [
                \App\Models\CustomerTestimonial::STATUS_PENDING,
                \App\Models\CustomerTestimonial::STATUS_REJECTED,
                \App\Models\CustomerTestimonial::STATUS_HIDDEN,
            ], true))

                <details class="rounded-3xl border border-white/10 bg-slate-950 p-5">
                    <summary class="cursor-pointer font-black text-white">
                        Edit Testimoni
                    </summary>

                    <form
                        action="{{ route('dashboard.testimonials.update', $transaction) }}"
                        method="POST"
                        class="mt-5 grid gap-5">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-5 md:grid-cols-2">
                            <select
                                name="rating"
                                class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white">
                                @foreach ([5,4,3,2,1] as $rating)
                                    <option value="{{ $rating }}" @selected($testimonial->rating === $rating)>
                                        {{ str_repeat('★', $rating) }}{{ str_repeat('☆', 5 - $rating) }}
                                    </option>
                                @endforeach
                            </select>

                            <input
                                type="text"
                                name="customer_name"
                                value="{{ $testimonial->customer_name }}"
                                class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white">
                        </div>

                        <input
                            type="text"
                            name="title"
                            value="{{ $testimonial->title }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white">

                        <textarea
                            name="message"
                            rows="5"
                            required
                            class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white">{{ $testimonial->message }}</textarea>

                        <label class="flex items-center gap-3 text-sm text-slate-300">
                            <input
                                type="checkbox"
                                name="show_customer_name"
                                value="1"
                                @checked($testimonial->show_customer_name)
                                class="rounded border-white/10 bg-slate-900 text-violet-600">
                            Tampilkan nama saya
                        </label>

                        <button
                            type="submit"
                            class="app-btn app-btn-primary w-fit">
                            Simpan Testimoni
                        </button>
                    </form>
                </details>

                <form
                    action="{{ route('dashboard.testimonials.destroy', $transaction) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus testimoni ini?')">
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="rounded-2xl border border-red-500/30 bg-red-500/10 px-5 py-3 text-sm font-bold text-red-200 hover:bg-red-500/20">
                        Hapus Testimoni
                    </button>
                </form>

            @endif
        </div>

    @endif
</div>
