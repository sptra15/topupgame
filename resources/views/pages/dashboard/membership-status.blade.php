@extends('layouts.dashboard')

@section('content')

@php
    $expiresAtIso =
        $order
            ->expires_at
            ?->toIso8601String();

    $autoOpenPayment =
        request()->boolean(
            'pay'
        );
@endphp

<section
    x-data="{
        snapToken:
            @js($order->snap_token),

        autoOpen:
            @js($autoOpenPayment),

        canPay:
            @js($canPay),

        expiresAt:
            @js($expiresAtIso),

        countdown:
            '-',

        countdownFinished:
            false,

        timer:
            null,

        initialize() {
            this.updateCountdown();

            if (
                this.expiresAt
            ) {
                this.timer =
                    window.setInterval(
                        () => {
                            this.updateCountdown();
                        },
                        1000
                    );
            }

            if (
                this.autoOpen
                &&
                this.canPay
            ) {
                window.setTimeout(
                    () => {
                        this.openSnap();
                    },
                    700
                );
            }
        },

        updateCountdown() {
            if (! this.expiresAt) {
                this.countdown =
                    '-';

                return;
            }

            const difference =
                Math.max(
                    new Date(
                        this.expiresAt
                    )
                        .getTime()
                    -
                    Date.now(),
                    0
                );

            if (
                difference
                <=
                0
            ) {
                this.countdownFinished =
                    true;

                this.countdown =
                    'Waktu pembayaran berakhir';

                if (
                    this.timer
                ) {
                    window.clearInterval(
                        this.timer
                    );
                }

                return;
            }

            const seconds =
                Math.floor(
                    difference
                    / 1000
                );

            const hours =
                Math.floor(
                    seconds
                    / 3600
                );

            const minutes =
                Math.floor(
                    (
                        seconds
                        % 3600
                    )
                    / 60
                );

            const remainingSeconds =
                seconds
                % 60;

            this.countdown =
                `${String(hours).padStart(2, '0')}:`
                + `${String(minutes).padStart(2, '0')}:`
                + `${String(remainingSeconds).padStart(2, '0')}`;
        },

        openSnap() {
            if (
                ! this.canPay
                ||
                this.countdownFinished
            ) {
                showToast(
                    'warning',
                    'Invoice membership sudah tidak dapat dibayar.'
                );

                return;
            }

            if (
                typeof window.snap
                ===
                'undefined'
                ||
                typeof window.snap.pay
                !==
                'function'
            ) {
                showToast(
                    'error',
                    'Popup Midtrans belum siap. Refresh halaman lalu coba kembali.'
                );

                return;
            }

            window.snap.pay(
                this.snapToken,
                {
                    onSuccess:
                        () => {
                            showToast(
                                'success',
                                'Pembayaran berhasil. Status membership sedang diperbarui.'
                            );

                            this.reloadStatus();
                        },

                    onPending:
                        () => {
                            showToast(
                                'info',
                                'Pembayaran masih menunggu penyelesaian.'
                            );

                            this.reloadStatus();
                        },

                    onError:
                        () => {
                            showToast(
                                'error',
                                'Pembayaran gagal diproses.'
                            );

                            this.reloadStatus();
                        },

                    onClose:
                        () => {
                            showToast(
                                'info',
                                'Popup ditutup. Invoice masih dapat dibayar sebelum kedaluwarsa.'
                            );
                        }
                }
            );
        },

        reloadStatus() {
            window.setTimeout(
                () => {
                    window.location.href =
                        @js(
                            route(
                                'dashboard.membership.orders.show',
                                $order
                            )
                        );
                },
                1200
            );
        }
    }"
    x-init="initialize()"
    class="app-content-stack w-full max-w-full">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="app-page-header">

        <div>

            <a
                href="{{ route('dashboard.membership') }}"
                class="inline-flex items-center gap-2 text-sm font-black text-violet-300 transition hover:text-violet-200">

                ← Kembali ke Membership

            </a>

            <p class="app-kicker mt-5">
                Membership Invoice
            </p>

            <h1 class="app-title mt-3">
                Status Pembelian Membership
            </h1>

            <p class="app-description mt-3">
                Pantau pembayaran dan aktivasi membership akun Anda.
            </p>

        </div>

        <div class="app-page-header-actions">

            <button
                type="button"
                @click="reloadStatus()"
                class="app-btn app-btn-secondary">

                🔄 Refresh Status

            </button>

        </div>

    </div>

    {{-- =========================================================
        STATUS CARD
    ========================================================== --}}
    <article class="app-card overflow-hidden">

        <div class="border-b border-white/10 bg-linear-to-br from-violet-600/25 via-indigo-800/15 to-slate-950 p-5 sm:p-7">

            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">

                <div class="flex items-start gap-4">

                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-white/5 text-3xl">
                        {{ $statusMeta['icon'] }}
                    </div>

                    <div>

                        <p class="app-kicker">
                            Membership Status
                        </p>

                        <h2 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                            {{ $statusMeta['label'] }}
                        </h2>

                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-400">
                            {{ $statusMeta['description'] }}
                        </p>

                    </div>

                </div>

                <span class="w-fit rounded-full border px-4 py-2 text-xs font-black {{ $statusMeta['class'] }}">
                    {{ strtoupper($effectiveStatus) }}
                </span>

            </div>

        </div>

        <div class="grid grid-cols-1 gap-6 p-5 sm:p-7 lg:grid-cols-[minmax(0,1fr)_340px]">

            {{-- =================================================
                DETAILS
            ================================================== --}}
            <div class="min-w-0 space-y-5">

                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <h3 class="text-lg font-black text-white">
                        Detail Invoice
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @foreach ([
                            [
                                'label' => 'Nomor Invoice',
                                'value' => $order->invoice_code,
                            ],
                            [
                                'label' => 'Paket',
                                'value' => $order->plan->name,
                            ],
                            [
                                'label' => 'Durasi',
                                'value' => $order->plan->durationLabel(),
                            ],
                            [
                                'label' => 'Email Akun',
                                'value' => $order->user->email,
                            ],
                            [
                                'label' => 'Dibuat Pada',
                                'value' => $order->created_at->format('d M Y, H:i'),
                            ],
                            [
                                'label' => 'Payment Type',
                                'value' => $order->payment_type ?: '-',
                            ],
                        ] as $detail)

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <p class="text-xs text-gray-500">
                                    {{ $detail['label'] }}
                                </p>

                                <p class="mt-2 wrap-break-word text-sm font-black text-gray-200">
                                    {{ $detail['value'] }}
                                </p>

                            </div>

                        @endforeach

                    </div>

                </article>

                @if ($order->isPaid())

                    <article class="rounded-3xl border border-green-500/20 bg-green-500/10 p-5">

                        <h3 class="font-black text-green-300">
                            ✅ Membership Berhasil Diaktifkan
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-green-100/70">
                            Akun Anda sekarang memperoleh harga member dan voucher khusus member.
                        </p>

                        <p class="mt-4 text-sm font-black text-green-300">
                            Aktif sampai:
                            {{ $order->membership_expires_at
                                ? $order->membership_expires_at->format('d M Y, H:i')
                                : '-' }}
                        </p>

                    </article>

                @endif

            </div>

            {{-- =================================================
                SUMMARY
            ================================================== --}}
            <aside class="h-fit rounded-3xl border border-white/10 bg-slate-950/65 p-5 lg:sticky lg:top-24">

                <p class="app-kicker">
                    Payment Summary
                </p>

                <h3 class="mt-2 text-xl font-black text-white">
                    Ringkasan Pembayaran
                </h3>

                <div class="mt-5 space-y-4">

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Paket
                        </span>

                        <span class="max-w-36 truncate text-right font-bold text-gray-200">
                            {{ $order->plan->name }}
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Durasi
                        </span>

                        <span class="font-bold text-gray-200">
                            {{ $order->plan->durationLabel() }}
                        </span>

                    </div>

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-center justify-between gap-4">

                            <span class="font-semibold text-gray-300">
                                Total
                            </span>

                            <span class="text-lg font-black text-green-400">
                                {{ $order->amountLabel() }}
                            </span>

                        </div>

                    </div>

                </div>

                <div class="mt-5 rounded-2xl border border-white/10 bg-white/5 p-4">

                    <p class="text-xs font-bold uppercase tracking-widest text-gray-500">
                        Batas Pembayaran
                    </p>

                    <p class="mt-2 text-sm font-black text-gray-200">
                        {{ $order->expires_at
                            ? $order->expires_at->format('d M Y, H:i')
                            : '-' }}
                    </p>

                    <p
                        x-text="countdown"
                        :class="countdownFinished
                            ? 'text-orange-300'
                            : 'text-cyan-300'"
                        class="mt-2 text-lg font-black">
                    </p>

                </div>

                @if ($canPay)

                    <button
                        type="button"
                        @click="openSnap()"
                        :disabled="countdownFinished"
                        class="app-btn app-btn-primary mt-5 w-full disabled:cursor-not-allowed disabled:opacity-50">

                        💳 Bayar Membership

                    </button>

                    @if ($order->payment_url)

                        <a
                            href="{{ $order->payment_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="app-btn app-btn-secondary mt-3 w-full">

                            Buka Halaman Midtrans

                        </a>

                    @endif

                    <p class="mt-3 text-center text-xs leading-relaxed text-gray-500">
                        Gunakan popup agar tetap berada pada website IBAYSTORE.
                    </p>

                @elseif (
                    $effectiveStatus
                    ===
                    \App\Models\MembershipOrder::STATUS_EXPIRED
                )

                    <a
                        href="{{ route('dashboard.membership') }}"
                        class="app-btn mt-5 w-full border border-orange-500/20 bg-orange-500/10 text-orange-300 hover:bg-orange-500/20">

                        Buat Invoice Baru

                    </a>

                @endif

            </aside>

        </div>

    </article>

</section>

@if ($canPay)

    <script
        type="text/javascript"
        src="{{ $snapScriptUrl }}"
        data-client-key="{{ $clientKey }}">
    </script>

@endif

@endsection
