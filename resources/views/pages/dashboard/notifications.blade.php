@extends('layouts.dashboard')

@section('content')

<section class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <p class="app-kicker">
                Notification Center
            </p>

            <h1 class="app-title mt-3">
                Notifikasi
            </h1>

            <p class="app-description mt-3">
                Pantau informasi transaksi, voucher, membership, dan keamanan akun.
            </p>

        </div>

        <div class="app-page-header-actions">

            @if (
                $summary['unread']
                >
                0
            )

                <form
                    action="{{ route('dashboard.notifications.read-all') }}"
                    method="POST">

                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="app-btn app-btn-primary">

                        ✅ Tandai Semua Dibaca

                    </button>

                </form>

            @endif

        </div>

    </div>

    {{-- =========================================================
        STATISTICS
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 min-[390px]:grid-cols-3">

        @foreach ([
            [
                'label' =>
                    'Semua Notifikasi',

                'value' =>
                    $summary['all'],

                'icon' =>
                    '🔔',

                'class' =>
                    'text-violet-300',
            ],
            [
                'label' =>
                    'Belum Dibaca',

                'value' =>
                    $summary['unread'],

                'icon' =>
                    '📬',

                'class' =>
                    'text-yellow-300',
            ],
            [
                'label' =>
                    'Sudah Dibaca',

                'value' =>
                    $summary['read'],

                'icon' =>
                    '✅',

                'class' =>
                    'text-green-300',
            ],
        ] as $stat)

            <article class="app-card p-4 sm:p-5">

                <div class="text-2xl">
                    {{ $stat['icon'] }}
                </div>

                <p class="mt-4 text-xs leading-relaxed text-gray-500">
                    {{ $stat['label'] }}
                </p>

                <p class="mt-2 text-3xl font-black {{ $stat['class'] }}">
                    {{ number_format(
                        $stat['value'],
                        0,
                        ',',
                        '.'
                    ) }}
                </p>

            </article>

        @endforeach

    </div>

    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <form
        action="{{ route('dashboard.notifications') }}"
        method="GET"
        class="app-card p-5 sm:p-6">

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">

            <div>

                <label
                    for="notification_status"
                    class="app-label">

                    Filter Notifikasi

                </label>

                <select
                    id="notification_status"
                    name="status"
                    class="app-input mt-3">

                    <option
                        value="all"
                        @selected(
                            $selectedStatus
                            ===
                            'all'
                        )>

                        Semua Notifikasi

                    </option>

                    <option
                        value="unread"
                        @selected(
                            $selectedStatus
                            ===
                            'unread'
                        )>

                        Belum Dibaca

                    </option>

                    <option
                        value="read"
                        @selected(
                            $selectedStatus
                            ===
                            'read'
                        )>

                        Sudah Dibaca

                    </option>

                </select>

            </div>

            <div class="flex flex-col gap-3 min-[430px]:flex-row">

                <button
                    type="submit"
                    class="app-btn app-btn-primary">

                    Terapkan Filter

                </button>

                <a
                    href="{{ route('dashboard.notifications') }}"
                    class="app-btn app-btn-secondary">

                    Reset

                </a>

            </div>

        </div>

    </form>

    {{-- =========================================================
        NOTIFICATION LIST
    ========================================================== --}}
    <article class="app-card overflow-hidden">

        <header class="border-b border-white/10 px-5 py-5 sm:px-6">

            <h2 class="text-xl font-black text-white">
                Daftar Notifikasi
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-400">
                Informasi terbaru mengenai aktivitas akun Anda.
            </p>

        </header>

        <div class="space-y-3 p-4 sm:p-5">

            @forelse ($notifications as $notification)

                @php
                    $notificationData =
                        is_array(
                            $notification->data
                        )
                            ? $notification->data
                            : [];

                    $notificationType =
                        $notificationData['notification_type']
                        ?? 'info';

                    $notificationIcon =
                        $notificationData['icon']
                        ?? match ($notificationType) {
                            'success' =>
                                '✅',

                            'warning' =>
                                '⚠️',

                            'error' =>
                                '❌',

                            default =>
                                'ℹ️',
                        };

                    $notificationClass =
                        match ($notificationType) {
                            'success' =>
                                'border-green-500/20 bg-green-500/10',

                            'warning' =>
                                'border-yellow-500/20 bg-yellow-500/10',

                            'error' =>
                                'border-red-500/20 bg-red-500/10',

                            default =>
                                'border-cyan-500/20 bg-cyan-500/10',
                        };
                @endphp

                <article class="rounded-3xl border p-4 sm:p-5 {{ $notification->unread()
                    ? 'border-violet-500/30 bg-violet-500/10'
                    : 'border-white/10 bg-white/5' }}">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-xl {{ $notificationClass }}">

                                {{ $notificationIcon }}

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="wrap-break-word font-black text-white">

                                        {{ $notificationData['title']
                                            ?? 'Notifikasi Sistem' }}

                                    </h3>

                                    @if ($notification->unread())

                                        <span class="rounded-full border border-violet-500/20 bg-violet-500/10 px-3 py-1 text-[10px] font-black text-violet-300">

                                            BARU

                                        </span>

                                    @endif

                                </div>

                                <p class="mt-2 text-sm leading-relaxed text-gray-400">

                                    {{ $notificationData['message']
                                        ?? 'Tidak ada informasi tambahan.' }}

                                </p>

                                <p class="mt-3 text-xs font-bold text-gray-500">

                                    {{ $notification->created_at->format(
                                        'd M Y, H:i'
                                    ) }}

                                </p>

                            </div>

                        </div>

                        <div class="flex flex-wrap gap-2 lg:justify-end">

                            @if (
                                filled(
                                    $notificationData['action_url']
                                    ?? null
                                )
                            )

                                <a
                                    href="{{ $notificationData['action_url'] }}"
                                    class="app-btn app-btn-secondary min-h-0 px-4 py-2.5 text-xs">

                                    {{ $notificationData['action_label']
                                        ?? 'Buka Detail' }}

                                </a>

                            @endif

                            @if ($notification->unread())

                                <form
                                    action="{{ route(
                                        'dashboard.notifications.read',
                                        $notification->id
                                    ) }}"
                                    method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="app-btn border border-green-500/20 bg-green-500/10 px-4 py-2.5 text-xs text-green-300 hover:bg-green-500/20">

                                        Tandai Dibaca

                                    </button>

                                </form>

                            @endif

                            <form
                                action="{{ route(
                                    'dashboard.notifications.destroy',
                                    $notification->id
                                ) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Hapus notifikasi ini?')"
                                    class="app-btn app-btn-danger px-4 py-2.5 text-xs">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </div>

                </article>

            @empty

                <article class="rounded-3xl border border-white/10 bg-white/5 p-8 text-center">

                    <div class="text-4xl">
                        🔔
                    </div>

                    <h3 class="mt-4 text-lg font-black text-white">
                        Notifikasi Belum Tersedia
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-gray-400">
                        Informasi transaksi dan akun akan tampil pada halaman ini.
                    </p>

                </article>

            @endforelse

        </div>

        @if ($notifications->hasPages())

            <x-paginations.pagination
                :paginator="$notifications"
            />

        @endif

    </article>

</section>

@endsection