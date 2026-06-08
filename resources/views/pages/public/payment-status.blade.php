@extends('layouts.public')
@if (
    filled($midtransClientKey) &&
    filled($transaction->payment?->provider_reference)
)

    <script
        type="text/javascript"
        src="{{ $midtransSnapScriptUrl }}"
        data-client-key="{{ $midtransClientKey }}">
    </script>

@endif
@section('content')

<section
    x-data="{
        snapToken: @js(
            $transaction->payment?->provider_reference
        ),

        paymentStatusUrl: @js(
            route(
                'payment.status',
                [
                    'invoice' => $transaction->invoice_code,
                    'token' => $transaction->guest_token,
                ]
            )
        ),

        openMidtransPopup() {
            if (!this.snapToken) {
                showToast(
                    'warning',
                    'Snap Token belum tersedia. Silakan hubungi admin.'
                );

                return;
            }

            if (
                typeof window.snap === 'undefined' ||
                typeof window.snap.pay !== 'function'
            ) {
                showToast(
                    'error',
                    'Popup pembayaran belum siap. Silakan refresh halaman.'
                );

                return;
            }

            window.snap.pay(
                this.snapToken,
                {
                    onSuccess: () => {
                        showToast(
                            'success',
                            'Pembayaran berhasil. Status transaksi sedang diperbarui.'
                        );

                        window.setTimeout(() => {
                            window.location.href =
                                this.paymentStatusUrl;
                        }, 1200);
                    },

                    onPending: () => {
                        showToast(
                            'info',
                            'Pembayaran masih menunggu penyelesaian.'
                        );

                        window.setTimeout(() => {
                            window.location.href =
                                this.paymentStatusUrl;
                        }, 1200);
                    },

                    onError: () => {
                        showToast(
                            'error',
                            'Pembayaran gagal diproses.'
                        );

                        window.setTimeout(() => {
                            window.location.href =
                                this.paymentStatusUrl;
                        }, 1200);
                    },

                    onClose: () => {
                        showToast(
                            'info',
                            'Popup pembayaran ditutup. Invoice masih dapat dibayar selama belum kedaluwarsa.'
                        );
                    }
                }
            );
        },

        copyInvoice() {
            const invoice = @js(
                $transaction->invoice_code
            );

            if (!navigator.clipboard) {
                showToast(
                    'warning',
                    `Salin invoice secara manual: ${invoice}`
                );

                return;
            }

            navigator.clipboard
                .writeText(invoice)
                .then(() => {
                    showToast(
                        'success',
                        'Nomor invoice berhasil disalin.'
                    );
                })
                .catch(() => {
                    showToast(
                        'warning',
                        `Salin invoice secara manual: ${invoice}`
                    );
                });
        }
    }"
    class="mx-auto w-full max-w-5xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">

    @if (session('success'))

        <div class="mb-6 rounded-2xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-200">
            ✅ {{ session('success') }}
        </div>

    @endif

    @if (session('error'))

        <div class="mb-6 rounded-2xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-200">
            ⚠️ {{ session('error') }}
        </div>

    @endif

    {{-- STATUS HERO --}}
    <article class="overflow-hidden rounded-4xl border border-white/10 bg-slate-900">

        <div class="border-b border-white/10 bg-linear-to-br from-violet-600/30 via-indigo-800/20 to-slate-950 p-6 sm:p-8">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-start gap-4">

                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-white/5 text-3xl">
                        {{ $statusMeta['icon'] }}
                    </div>

                    <div>

                        <p class="text-xs font-semibold uppercase tracking-widest text-violet-300">
                            Transaction Status
                        </p>

                        <h1 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                            {{ $statusMeta['label'] }}
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-gray-400">
                            {{ $statusMeta['description'] }}
                        </p>

                    </div>

                </div>

                <span class="w-fit rounded-full border px-4 py-2 text-xs font-black {{ $statusMeta['class'] }}">
                    {{ strtoupper($transaction->status) }}
                </span>

            </div>

        </div>

        <div class="grid grid-cols-1 gap-6 p-5 sm:p-8 lg:grid-cols-[minmax(0,1fr)_300px]">

            <div class="space-y-6">

                {{-- INVOICE --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>

                            <p class="text-sm text-gray-500">
                                Nomor Invoice
                            </p>

                            <p class="mt-2 wrap-break-word text-lg font-black text-white">
                                {{ $transaction->invoice_code }}
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="copyInvoice()"
                            class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10">

                            Salin Invoice

                        </button>

                    </div>

                </article>

                {{-- PRODUCT --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <h2 class="text-lg font-black text-white">
                        Detail Pesanan
                    </h2>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>

                            <p class="text-xs text-gray-500">
                                Game
                            </p>

                            <p class="mt-1 font-bold text-gray-200">
                                {{ $transaction->game?->icon }}
                                {{ $transaction->game?->name }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-gray-500">
                                Produk
                            </p>

                            <p class="mt-1 font-bold text-gray-200">
                                {{ $transaction->product?->name }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-gray-500">
                                Player ID
                            </p>

                            <p class="mt-1 wrap-break-word font-bold text-gray-200">
                                {{ $transaction->player_id }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-gray-500">
                                Server ID
                            </p>

                            <p class="mt-1 wrap-break-word font-bold text-gray-200">
                                {{ $transaction->server_id ?: '-' }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-gray-500">
                                Email
                            </p>

                            <p class="mt-1 wrap-break-word font-bold text-gray-200">
                                {{ $transaction->customer_email }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs text-gray-500">
                                Dibuat Pada
                            </p>

                            <p class="mt-1 font-bold text-gray-200">
                                {{ $transaction->created_at->format('d M Y, H:i') }}
                            </p>

                        </div>

                    </div>

                </article>

                {{-- TIMELINE --}}
                <article class="rounded-3xl border border-white/10 bg-white/5 p-5">

                    <h2 class="text-lg font-black text-white">
                        Riwayat Status
                    </h2>

                    <div class="mt-5 space-y-4">

                        @foreach ($transaction->logs as $log)

                            <div class="flex items-start gap-3">

                                <div class="mt-1 h-3 w-3 shrink-0 rounded-full bg-violet-500">
                                </div>

                                <div>

                                    <p class="text-sm font-black text-white">
                                        {{ str_replace('_', ' ', strtoupper($log->event)) }}
                                    </p>

                                    <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                        {{ $log->message }}
                                    </p>

                                    <p class="mt-2 text-xs font-semibold text-violet-300">
                                        {{ $log->created_at->format('d M Y, H:i') }}
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </article>

            </div>

            {{-- PRICE SUMMARY --}}
            <aside class="h-fit rounded-3xl border border-white/10 bg-white/5 p-5">

                <h2 class="text-lg font-black text-white">
                    Ringkasan Pembayaran
                </h2>

                <div class="mt-5 space-y-4">

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Payment Method
                        </span>

                        <span class="text-right font-bold text-gray-200">
                            {{ $transaction->paymentMethod?->name }}
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Subtotal
                        </span>

                        <span class="font-bold text-gray-200">
                            Rp {{ number_format((float) $transaction->subtotal, 0, ',', '.') }}
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Biaya Admin
                        </span>

                        <span class="font-bold text-gray-200">
                            Rp {{ number_format((float) $transaction->admin_fee, 0, ',', '.') }}
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-4 text-sm">

                        <span class="text-gray-500">
                            Diskon
                        </span>

                        <span class="font-bold text-gray-200">
                            Rp {{ number_format((float) $transaction->discount_amount, 0, ',', '.') }}
                        </span>

                    </div>

                    @if ($transaction->voucher_code)

                        <div class="flex items-center justify-between gap-4 text-sm">

                            <span class="text-gray-500">
                                Voucher
                            </span>

                            <span class="font-black text-violet-300">
                                {{ $transaction->voucher_code }}
                            </span>

                        </div>

                    @endif

                    <div class="border-t border-white/10 pt-4">

                        <div class="flex items-center justify-between gap-4">

                            <span class="font-semibold text-gray-300">
                                Total
                            </span>

                            <span class="text-lg font-black text-green-400">
                                Rp {{ number_format((float) $transaction->total_price, 0, ',', '.') }}
                            </span>

                        </div>

                    </div>

                </div>

                @if (
                    filled($midtransClientKey) &&
                    filled($transaction->payment?->provider_reference)
                )

                    <button
                        type="button"
                        @click="openMidtransPopup()"
                        class="mt-6 w-full rounded-2xl bg-violet-600 px-5 py-4 text-center text-sm font-black text-white transition hover:bg-violet-700">

                        Bayar Sekarang

                    </button>

                @elseif ($transaction->payment_url)

                    <a
                        href="{{ $transaction->payment_url }}"
                        class="mt-6 block rounded-2xl bg-violet-600 px-5 py-4 text-center text-sm font-black text-white transition hover:bg-violet-700">

                        Bayar melalui Midtrans

                    </a>

                @else

                    <div class="mt-6 rounded-2xl border border-yellow-500/20 bg-yellow-500/10 p-4 text-xs leading-relaxed text-yellow-200">
                        Payment gateway belum diaktifkan. Invoice sudah tersimpan dan menunggu integrasi Midtrans.
                    </div>

                @endif

                <a
                    href="{{ route('transaction.check') }}"
                    class="mt-3 block rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 text-center text-sm font-bold text-white transition hover:bg-white/10">

                    Cek Transaksi Lain

                </a>

            </aside>

        </div>

    </article>

</section>

@endsection
