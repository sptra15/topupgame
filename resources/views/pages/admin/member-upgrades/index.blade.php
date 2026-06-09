@extends('layouts.admin')

@section('content')

<script
    id="memberUpgradeData"
    type="application/json">
    @json(
        $memberUpgradeData,
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    )
</script>

<section
    x-data="{
        reviewOpen: false,

        memberUpgradeRequests: JSON.parse(
            document
                .getElementById('memberUpgradeData')
                .textContent
        ),

        selectedRequest: null,

        reviewAction: '',

        reviewForm: {
            status: 'approved',
            reviewer_note: '',
            member_expires_at: ''
        },

        openReview(id) {
            const item =
                this.memberUpgradeRequests[id];

            if (!item) {
                showSweetAlert(
                    'error',
                    'Data Tidak Ditemukan',
                    'Pengajuan member tidak ditemukan.'
                );

                return;
            }

            this.selectedRequest =
                item;

            this.reviewAction =
                item.review_url;

            this.reviewForm = {
                status:
                    'approved',

                reviewer_note:
                    '',

                member_expires_at:
                    ''
            };

            this.reviewOpen = true;
        },

        closeReview() {
            this.reviewOpen = false;
            this.selectedRequest = null;
            this.reviewAction = '';

            this.reviewForm = {
                status: 'approved',
                reviewer_note: '',
                member_expires_at: ''
            };
        }
    }"
    class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div>

        <p class="text-xs font-semibold uppercase tracking-widest text-violet-400">
            Customer Membership
        </p>

        <h1 class="mt-2 text-3xl font-black text-white sm:text-4xl">
            Member Upgrade Requests
        </h1>

        <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-400 sm:text-base">
            Periksa pengajuan upgrade member dari user, berikan keputusan, dan tentukan masa berlaku membership.
        </p>

    </div>

    {{-- =========================================================
        STATS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[440px]:grid-cols-2 xl:grid-cols-4">

        @foreach([
            [
                'label' => 'Total Pengajuan',
                'value' => $stats['total'],
                'icon' => '📋',
                'class' => 'text-violet-400',
            ],
            [
                'label' => 'Menunggu Review',
                'value' => $stats['pending'],
                'icon' => '⏳',
                'class' => 'text-yellow-400',
            ],
            [
                'label' => 'Approved',
                'value' => $stats['approved'],
                'icon' => '✅',
                'class' => 'text-green-400',
            ],
            [
                'label' => 'Rejected',
                'value' => $stats['rejected'],
                'icon' => '❌',
                'class' => 'text-red-400',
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
        action="{{ route('admin.member-upgrades.index') }}"
        method="GET"
        class="grid grid-cols-1 gap-3 rounded-3xl border border-white/10 bg-slate-900 p-4 md:grid-cols-[minmax(0,1fr)_200px_auto_auto]">

        <input
            name="search"
            type="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau email user..."
            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-violet-500 focus:outline-none">

        <select
            name="status"
            class="rounded-2xl border border-white/10 bg-slate-950 px-4 py-3 text-sm text-white">

            <option value="">
                Semua Status
            </option>

            <option value="pending" @selected(request('status') === 'pending')>
                Pending
            </option>

            <option value="approved" @selected(request('status') === 'approved')>
                Approved
            </option>

            <option value="rejected" @selected(request('status') === 'rejected')>
                Rejected
            </option>

            <option value="cancelled" @selected(request('status') === 'cancelled')>
                Cancelled
            </option>

        </select>

        <button
            type="submit"
            class="rounded-2xl bg-violet-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-700">

            🔍 Filter

        </button>

        <a
            href="{{ route('admin.member-upgrades.index') }}"
            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/10">

            Reset

        </a>

    </form>

    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-900">

        <div class="responsive-scroll">

            <table class="w-full min-w-300 text-left">

                <thead class="border-b border-white/10 bg-white/5">

                    <tr class="text-xs uppercase tracking-wider text-gray-500">

                        <th class="px-5 py-4">
                            User
                        </th>

                        <th class="px-5 py-4">
                            Catatan Pengajuan
                        </th>

                        <th class="px-5 py-4">
                            Dikirim Pada
                        </th>

                        <th class="px-5 py-4">
                            Status
                        </th>

                        <th class="px-5 py-4">
                            Admin Reviewer
                        </th>

                        <th class="px-5 py-4">
                            Catatan Admin
                        </th>

                        <th class="px-5 py-4 text-right">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-white/10">

                    @forelse ($memberUpgradeRequests as $upgradeRequest)

                        <tr class="transition hover:bg-white/5">

                            <td class="px-5 py-4">

                                <p class="text-sm font-black text-white">
                                    {{ $upgradeRequest->user?->name ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $upgradeRequest->user?->email ?? '-' }}
                                </p>

                            </td>

                            <td class="max-w-70 px-5 py-4 text-sm text-gray-400">
                                {{ $upgradeRequest->request_note ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-400">
                                {{ $upgradeRequest->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="px-5 py-4">

                                <span class="rounded-full border px-3 py-1 text-[11px] font-bold {{ $upgradeRequest->statusClass() }}">
                                    {{ $upgradeRequest->statusLabel() }}
                                </span>

                            </td>

                            <td class="px-5 py-4">

                                <p class="text-sm text-gray-300">
                                    {{ $upgradeRequest->reviewer?->name ?? '-' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $upgradeRequest->reviewed_at
                                        ? $upgradeRequest->reviewed_at->format('d M Y, H:i')
                                        : '-' }}
                                </p>

                            </td>

                            <td class="max-w-70 px-5 py-4 text-sm text-gray-400">
                                {{ $upgradeRequest->reviewer_note ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-right">

                                @can('member-upgrades.review')

                                    @if (
                                        $upgradeRequest->status
                                        === \App\Models\MemberUpgradeRequest::STATUS_PENDING
                                    )

                                        <button
                                            type="button"
                                            @click="openReview({{ $upgradeRequest->id }})"
                                            class="rounded-xl border border-violet-500/20 bg-violet-500/10 px-3 py-2 text-xs font-bold text-violet-300 transition hover:bg-violet-500/20">

                                            Review

                                        </button>

                                    @else

                                        <span class="text-xs text-gray-600">
                                            Selesai Diproses
                                        </span>

                                    @endif

                                @endcan

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-5 py-14 text-center">

                                <div class="text-4xl">
                                    📋
                                </div>

                                <h2 class="mt-4 text-xl font-black text-white">
                                    Pengajuan Tidak Ditemukan
                                </h2>

                                <p class="mt-2 text-sm text-gray-400">
                                    Belum ada user yang mengajukan upgrade member.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div>
        {{ $memberUpgradeRequests->links() }}
    </div>

    {{-- =========================================================
        REVIEW MODAL
    ========================================================== --}}
    <div
        x-show="reviewOpen"
        x-cloak
        class="fixed inset-0 z-100 flex items-center justify-center overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">

        <div
            @click.outside="closeReview()"
            class="my-auto w-full max-w-2xl overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl">

            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5 sm:px-7">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                        Membership Review
                    </p>

                    <h2 class="mt-2 text-xl font-black text-white">
                        Proses Pengajuan Member
                    </h2>

                    <p
                        class="mt-1 text-xs text-gray-500"
                        x-text="
                            selectedRequest
                                ? `${selectedRequest.user_name} — ${selectedRequest.user_email}`
                                : '-'
                        ">
                    </p>

                </div>

                <button
                    type="button"
                    @click="closeReview()"
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/5">

                    ✕

                </button>

            </div>

            <form
                :action="reviewAction"
                method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-5 p-5 sm:p-7">

                    <div
                        x-show="selectedRequest?.request_note"
                        class="rounded-2xl border border-white/10 bg-white/5 p-4">

                        <p class="text-xs text-gray-500">
                            Catatan User
                        </p>

                        <p
                            class="mt-2 text-sm leading-relaxed text-gray-300"
                            x-text="selectedRequest?.request_note ?? '-'">
                        </p>

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Keputusan Review *
                        </label>

                        <select
                            name="status"
                            x-model="reviewForm.status"
                            required
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

                            <option value="approved">
                                Approve Membership
                            </option>

                            <option value="rejected">
                                Reject Pengajuan
                            </option>

                        </select>

                    </div>

                    <div
                        x-show="reviewForm.status === 'approved'">

                        <label class="text-sm font-semibold text-gray-300">
                            Masa Berlaku Member
                            <span class="font-normal text-gray-500">
                                — Opsional
                            </span>
                        </label>

                        <input
                            name="member_expires_at"
                            x-model="reviewForm.member_expires_at"
                            type="datetime-local"
                            class="mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 px-5 py-4 text-sm text-white">

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Kosongkan untuk memberikan membership lifetime.
                        </p>

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-gray-300">
                            Catatan Admin *
                        </label>

                        <textarea
                            name="reviewer_note"
                            x-model="reviewForm.reviewer_note"
                            rows="4"
                            required
                            placeholder="Contoh: Pengajuan disetujui. Membership aktif tanpa batas waktu."
                            class="mt-3 w-full resize-none rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-sm text-white placeholder:text-gray-500"></textarea>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-white/10 px-5 py-5 sm:grid-cols-2 sm:px-7">

                    <button
                        type="button"
                        @click="closeReview()"
                        class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-sm font-bold text-white">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="rounded-2xl bg-violet-600 px-5 py-3.5 text-sm font-black text-white transition hover:bg-violet-700">

                        Simpan Keputusan

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>

@endsection
