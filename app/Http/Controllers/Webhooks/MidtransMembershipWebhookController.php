<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\MembershipMidtransService;
use App\Services\MembershipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class MidtransMembershipWebhookController extends Controller
{
    /**
     * Memproses HTTP notification Midtrans untuk membership.
     *
     * Route ini tidak memakai auth karena dipanggil server Midtrans.
     * Keaslian request diverifikasi menggunakan signature_key.
     */
    public function __invoke(
        Request $request,
        MembershipMidtransService $midtransService,
        MembershipService $membershipService
    ): JsonResponse {
        $payload =
            $request->all();

        if (
            ! $midtransService
                ->verifySignature(
                    $payload
                )
        ) {
            return response()->json(
                [
                    'message' =>
                        'Invalid Midtrans signature.',
                ],
                403
            );
        }

        try {
            $order = $membershipService
                ->processNotification(
                    $payload
                );

            return response()->json([
                'message' =>
                    'Membership notification processed.',

                'invoice_code' =>
                    $order->invoice_code,

                'status' =>
                    $order->status,
            ]);
        } catch (
            Throwable $exception
        ) {
            report(
                $exception
            );

            return response()->json(
                [
                    'message' =>
                        'Membership notification failed.',
                ],
                422
            );
        }
    }
}
