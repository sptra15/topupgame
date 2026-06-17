<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\WalletDepositMidtransService;
use App\Services\WalletDepositService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class MidtransWalletDepositWebhookController extends Controller
{
    /**
     * Service Midtrans dan business logic deposit wallet
     * di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly WalletDepositMidtransService $midtransService,
        private readonly WalletDepositService $walletDepositService,
    ) {
    }

    /**
     * Menerima webhook deposit wallet dari Midtrans.
     *
     * Route controller ini tidak memakai middleware auth karena
     * dipanggil langsung oleh server Midtrans.
     *
     * Keamanan tetap dijaga melalui signature_key Midtrans.
     */
    public function __invoke(
        Request $request
    ): JsonResponse {
        /**
         * Ambil payload JSON webhook.
         *
         * Midtrans mengirim field seperti:
         *
         * - order_id
         * - status_code
         * - gross_amount
         * - transaction_status
         * - transaction_id
         * - payment_type
         * - fraud_status
         * - signature_key
         */
        $payload =
            $request->all();

        /**
         * Tolak request jika signature webhook tidak valid.
         *
         * Signature diverifikasi menggunakan Server Key Midtrans
         * yang tersimpan pada backend.
         */
        if (
            ! $this
                ->midtransService
                ->verifySignature(
                    $payload
                )
        ) {
            return response()->json(
                [
                    'message' =>
                        'Signature webhook Midtrans tidak valid.',
                ],
                403
            );
        }

        try {
            /**
             * WalletDepositService melakukan:
             *
             * - pencarian invoice berdasarkan order_id
             * - pengecekan nominal gross_amount
             * - pemetaan status Midtrans
             * - credit saldo satu kali
             * - pembuatan wallet transaction
             * - notifikasi customer
             * - perlindungan webhook duplikat
             */
            $walletDeposit =
                $this
                    ->walletDepositService
                    ->processNotification(
                        $payload
                    );

            return response()->json([
                'message' =>
                    'Webhook deposit wallet berhasil diproses.',

                'data' => [
                    'invoice_code' =>
                        $walletDeposit
                            ->invoice_code,

                    'status' =>
                        $walletDeposit
                            ->status,

                    'credited' =>
                        $walletDeposit
                            ->hasBeenCredited(),
                ],
            ]);
        } catch (
            ValidationException $exception
        ) {
            /**
             * Validation error biasanya terjadi jika:
             *
             * - order_id kosong
             * - invoice tidak ditemukan
             * - nominal Midtrans tidak sesuai invoice lokal
             *
             * Simpan error pada log agar dapat diperiksa admin.
             */
            report(
                $exception
            );

            return response()->json(
                [
                    'message' =>
                        'Webhook deposit wallet tidak dapat diproses.',

                    'errors' =>
                        $exception
                            ->errors(),
                ],
                422
            );
        } catch (
            Throwable $exception
        ) {
            /**
             * Error internal tidak diekspos secara detail kepada
             * pihak luar.
             *
             * Detail lengkap tetap masuk ke:
             *
             * storage/logs/laravel.log
             */
            report(
                $exception
            );

            return response()->json(
                [
                    'message' =>
                        'Terjadi kesalahan ketika memproses webhook deposit wallet.',
                ],
                500
            );
        }
    }
}
