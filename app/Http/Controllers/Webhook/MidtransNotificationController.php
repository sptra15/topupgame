<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class MidtransNotificationController extends Controller
{
    /**
     * Midtrans service di-inject otomatis.
     */
    public function __construct(
        private readonly MidtransService $midtransService,
    ) {
    }

    /**
     * Menerima webhook perubahan status pembayaran Midtrans.
     */
    public function __invoke(
        Request $request
    ): JsonResponse {
        try {
            $transaction = $this
                ->midtransService
                ->handleNotification(
                    $request->all()
                );

            return response()->json([
                'message' => 'Notification processed successfully.',

                'data' => [
                    'invoice_code' =>
                        $transaction->invoice_code,

                    'transaction_status' =>
                        $transaction->status,

                    'payment_status' =>
                        $transaction->payment?->status,
                ],
            ]);
        } catch (Throwable $exception) {
            Log::error(
                'Midtrans webhook failed.',
                [
                    'message' =>
                        $exception->getMessage(),

                    'order_id' =>
                        $request->input(
                            'order_id'
                        ),

                    /**
                     * Jangan menyimpan credential ke log.
                     */
                    'transaction_status' =>
                        $request->input(
                            'transaction_status'
                        ),
                ]
            );

            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
