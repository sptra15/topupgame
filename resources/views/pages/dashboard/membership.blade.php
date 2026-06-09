@extends('layouts.dashboard')

@section('content')

<section class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div>

        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
            Membership Program
        </p>

        <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
            Upgrade Member
        </h1>

        <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Ajukan upgrade akun untuk memperoleh akses harga khusus member dan benefit tambahan pada tahap pengembangan berikutnya.
        </p>

    </div>

    {{-- =========================================================
        CURRENT STATUS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

        <article class="rounded-3xl border border-violet-500/20 bg-violet-500/10 p-5 sm:p-6">

            <p class="text-sm text-violet-200/70">
                Status Akun
            </p>

            <p class="mt-3 text-2xl font-black text-violet-200">
                {{ $user->membershipLabel() }}
            </p>

            <p class="mt-3 text-sm leading-relaxed text-violet-100/70">

                @if ($user->isMemberActive())

                    Akun Anda sudah memiliki akses membership aktif.

                @else

                    Akun Anda masih menggunakan harga regular.

                @endif

            </p>

        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

            <p class="text-sm text-gray-500">
                Member Sejak
            </p>

            <p class="mt-3 text-xl font-black text-white">
                {{ $user->member_since
                    ? $user->member_since->format('d M Y')
                    : '-' }}
            </p>

        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

            <p class="text-sm text-gray-500">
                Masa Berlaku
            </p>

            <p class="mt-3 text-xl font-black text-white">

                @if (
                    $user->isMemberActive() &&
                    $user->member_expires_at === null
                )

                    Lifetime

                @elseif ($user->member_expires_at)

                    {{ $user->member_expires_at->format('d M Y, H:i') }}

                @else

                    -

                @endif

            </p>

        </article>

    </div>

    {{-- =========================================================
        MEMBERSHIP BENEFITS
    ========================================================== --}}
    <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

        <h2 class="text-xl font-black text-white">
            Benefit Membership
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">

            @foreach([
                [
                    'icon' => '💎',
                    'title' => 'Harga Khusus Member',
                    'description' => 'Produk tertentu dapat memiliki harga lebih rendah khusus untuk akun member.',
                ],
                [
                    'icon' => '🎟️',
                    'title' => 'Voucher Member',
                    'description' => 'Gunakan voucher eksklusif yang hanya tersedia untuk akun member.',
                ],
                [
                    'icon' => '⚡',
                    'title' => 'Program Loyalitas',
                    'description' => 'Membership disiapkan sebagai fondasi untuk benefit tambahan berikutnya.',
                ],
            ] as $benefit)

                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                    <div class="text-2xl">
                        {{ $benefit['icon'] }}
                    </div>

                    <h3 class="mt-4 font-black text-white">
                        {{ $benefit['title'] }}
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        {{ $benefit['description'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </article>

    {{-- =========================================================
        REQUEST FORM OR STATUS
    ========================================================== --}}
    @if ($user->isMemberActive())

        <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5 sm:p-6">

            <h2 class="text-xl font-black text-green-300">
                ✅ Membership Aktif
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-green-100/80">
                Selamat, akun Anda sudah menjadi member. Harga khusus member akan ditambahkan pada tahap berikutnya.
            </p>

        </article>

    @elseif ($pendingRequest)

        <article class="rounded-3xl border border-yellow-500/20 bg-yellow-500/10 p-5 sm:p-6">

            <h2 class="text-xl font-black text-yellow-300">
                ⏳ Menunggu Review Admin
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-yellow-100/80">
                Pengajuan Anda telah dikirim pada
                <strong>
                    {{ $pendingRequest->created_at->format('d M Y, H:i') }}
                </strong>.
                Admin akan memeriksa pengajuan tersebut.
            </p>

            @if ($pendingRequest->request_note)

                <div class="mt-4 rounded-2xl border border-yellow-500/20 bg-black/10 p-4">

                    <p class="text-xs text-yellow-100/60">
                        Catatan Pengajuan
                    </p>

                    <p class="mt-2 text-sm leading-relaxed text-yellow-100">
                        {{ $pendingRequest->request_note }}
                    </p>

                </div>

            @endif

            <form
                action="{{ route('dashboard.membership.cancel', $pendingRequest) }}"
                method="POST"
                class="js-confirm-form mt-5"
                data-confirm-title="Batalkan Pengajuan?"
                data-confirm-text="Pengajuan upgrade member yang sedang menunggu review akan dibatalkan."
                data-confirm-button="Ya, Batalkan"
                data-cancel-button="Kembali"
                data-confirm-icon="warning">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-3.5 text-sm font-black text-red-300 transition hover:bg-red-500/20">

                    Batalkan Pengajuan

                </button>

            </form>

        </article>

    @else

        <article class="rounded-3xl border border-white/10 bg-slate-900 p-5 sm:p-6">

            <h2 class="text-xl font-black text-white">
                Kirim Pengajuan Upgrade
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-gray-500">
                Catatan bersifat opsional. Admin akan memeriksa akun Anda sebelum mengaktifkan membership.
            </p>

            <form
                action="{{ route('dashboard.membership.store') }}"
                method="POST"
                class="mt-5">

                @csrf

                <div>

                    <label class="text-sm font-semibold text-gray-300">
                        Catatan Pengajuan
                        <span class="font-normal text-gray-500">
                            — Opsional
                        </span>
                    </label>

                    <textarea
                        name="request_note"
                        rows="4"
                        maxlength="1000"
                        placeholder="Contoh: Saya ingin menggunakan harga khusus member untuk top up rutin."
                        class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">{{ old('request_note') }}</textarea>

                </div>

                <button
                    type="submit"
                    class="mt-5 rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                    Ajukan Upgrade Member

                </button>

            </form>

        </article>

    @endif

    {{-- =========================================================
        HISTORY
    ========================================================== --}}
    <article class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <div class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Riwayat Pengajuan
            </h2>

        </div>

        <div class="responsive-scroll">

            <table class="w-full min-w-212.5 text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            Tanggal Pengajuan
                        </th>

                        <th class="px-5 py-4">
                            Status
                        </th>

                        <th class="px-5 py-4">
                            Catatan User
                        </th>

                        <th class="px-5 py-4">
                            Catatan Admin
                        </th>

                        <th class="px-5 py-4">
                            Diproses Pada
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($history as $item)

                        <tr>

                            <td class="px-5 py-4 text-sm text-gray-300">
                                {{ $item->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1 text-[11px] font-bold {{ $item->statusClass() }}">
                                    {{ $item->statusLabel() }}
                                </span>

                            </td>

                            <td class="max-w-65 px-5 py-4 text-sm text-gray-400">
                                {{ $item->request_note ?: '-' }}
                            </td>

                            <td class="max-w-65 px-5 py-4 text-sm text-gray-400">
                                {{ $item->reviewer_note ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-400">
                                {{ $item->reviewed_at
                                    ? $item->reviewed_at->format('d M Y, H:i')
                                    : '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="px-5 py-12 text-center text-sm text-gray-500">

                                Belum ada histori pengajuan membership.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </article>

    <div>
        {{ $history->links() }}
    </div>

</section>

@endsection
