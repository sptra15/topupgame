<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreGuestCheckoutRequest;
use App\Models\ApiIntegration;
use App\Services\MidtransService;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Throwable;

class GuestCheckoutController extends Controller
{
    /**
     * Service di-inject otomatis.
     */
    public function __construct(
        private readonly TransactionService $transactionService,
        private readonly MidtransService $midtransService,
    ) {
    }

    /**
     * Menyimpan checkout guest atau user login.
     */
    public function store(
        StoreGuestCheckoutRequest $request
    ): RedirectResponse|JsonResponse {
        /**
         * Langkah 1:
         * simpan invoice, payment record, snapshot harga, dan log lokal.
         */
        $transaction = $this
            ->transactionService
            ->createCheckout(
                payload: $request->validated(),
                user: $request->user(),
            );

        /**
         * Langkah 2:
         * buat Snap Token apabila metode pembayaran memakai Midtrans.
         *
         * Jika Midtrans gagal merespons, invoice tetap tersimpan agar
         * dapat diperiksa dari admin panel.
         */
        if (
            $transaction->paymentMethod?->provider
            === ApiIntegration::SERVICE_MIDTRANS
        ) {
            try {
                $transaction = $this
                    ->midtransService
                    ->createSnapTransaction(
                        $transaction
                    );
            } catch (Throwable $exception) {
                $transaction
                    ->logs()
                    ->create([
                        'event' => 'midtrans_snap_failed',

                        'from_status' =>
                            $transaction->status,

                        'to_status' =>
                            $transaction->status,

                        'message' =>
                            'Snap Token Midtrans belum dapat dibuat: '
                            .$exception->getMessage(),

                        'context_json' => [
                            'provider' => 'midtrans',
                        ],
                    ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Invoice tersimpan, tetapi payment gateway belum dapat dihubungi.',

                        'error' => $exception->getMessage(),

                        'data' => [
                            'invoice_code' =>
                                $transaction->invoice_code,

                            'guest_token' =>
                                $transaction->guest_token,

                            'status' =>
                                $transaction->status,

                            'total_price' =>
                                (float) $transaction->total_price,

                            'payment_url' =>
                                null,
                        ],
                    ], 503);
                }

                return redirect()
                    ->route(
                        'payment.status',
                        [
                            'invoice' =>
                                $transaction->invoice_code,

                            'token' =>
                                $transaction->guest_token,
                        ]
                    )
                    ->with(
                        'error',
                        'Invoice tersimpan, tetapi Midtrans belum dapat dihubungi: '
                        .$exception->getMessage()
                    );
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Invoice transaksi berhasil dibuat.',

                'data' => [
                    'invoice_code' =>
                        $transaction->invoice_code,

                    'guest_token' =>
                        $transaction->guest_token,

                    'status' =>
                        $transaction->status,

                    'total_price' =>
                        (float) $transaction->total_price,

                    'payment_url' =>
                        $transaction->payment_url,
                ],
            ], 201);
        }

        return redirect()
            ->route(
                'payment.status',
                [
                    'invoice' =>
                        $transaction->invoice_code,

                    'token' =>
                        $transaction->guest_token,
                ]
            )
            ->with(
                'success',
                'Invoice berhasil dibuat. Silakan lanjutkan pembayaran melalui Midtrans.'
            );
    }
}
