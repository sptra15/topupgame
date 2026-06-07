<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreGuestCheckoutRequest;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class GuestCheckoutController extends Controller
{
    /**
     * Transaction service di-inject otomatis.
     */
    public function __construct(
        private readonly TransactionService $transactionService,
    ) {
    }

    /**
     * Menyimpan checkout guest atau user login.
     */
    public function store(
        StoreGuestCheckoutRequest $request
    ): RedirectResponse|JsonResponse {
        $transaction = $this
            ->transactionService
            ->createCheckout(
                payload: $request->validated(),
                user: $request->user(),
            );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Invoice transaksi berhasil dibuat.',

                'data' => [
                    'invoice_code' => $transaction->invoice_code,
                    'guest_token' => $transaction->guest_token,
                    'status' => $transaction->status,
                    'total_price' => (float) $transaction->total_price,
                    'payment_url' => $transaction->payment_url,
                ],
            ], 201);
        }

        /**
         * Payment status masih menggunakan halaman preview lama.
         *
         * Pada STEP 5B halaman tersebut diubah menjadi dinamis.
         */
        return redirect()
            ->route('payment.status', [
                'invoice' => $transaction->invoice_code,
                'token' => $transaction->guest_token,
            ])
            ->with(
                'success',
                'Invoice berhasil dibuat. Silakan lanjutkan pembayaran.'
            );
    }
}
