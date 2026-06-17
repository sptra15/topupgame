<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreGuestCheckoutRequest;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MidtransService;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Throwable;

class GuestCheckoutController extends Controller
{
    /**
     * Service transaksi dan integrasi Midtrans di-inject otomatis
     * oleh Laravel.
     */
    public function __construct(
        private readonly TransactionService $transactionService,
        private readonly MidtransService $midtransService,
    ) {
    }

    /**
     * Membuat transaksi top up untuk guest atau customer login.
     *
     * Alur wallet:
     *
     * 1. TransactionService membuat transaksi pending.
     * 2. WalletCheckoutService memotong saldo secara atomik.
     * 3. Transaksi langsung berubah menjadi paid.
     * 4. Controller tidak memanggil Midtrans.
     *
     * Alur gateway eksternal:
     *
     * 1. TransactionService membuat transaction dan payment pending.
     * 2. MidtransService meminta Snap Token.
     * 3. Snap Token disimpan pada metadata payment.
     * 4. Payment URL fallback disimpan.
     * 5. Browser menerima token untuk membuka popup Snap.
     */
    public function store(
        StoreGuestCheckoutRequest $request
    ): JsonResponse {
        try {
            /** @var User|null $user */
            $user =
                $request->user();

            /**
             * validated() hanya mengambil field yang lolos validasi.
             */
            $payload =
                $request->validated();

            /**
             * TransactionService menangani:
             *
             * - produk
             * - harga regular atau member
             * - voucher
             * - payment method
             * - transaksi
             * - voucher redemption
             * - pembayaran wallet jika dipilih
             */
            $transaction =
                $this
                    ->transactionService
                    ->createCheckout(
                        payload:
                            $payload,

                        user:
                            $user instanceof User
                                ? $user
                                : null,
                    );

            /*
            |--------------------------------------------------------------------------
            | WALLET PAYMENT RESPONSE
            |--------------------------------------------------------------------------
            |
            | Wallet tidak memerlukan Snap Token atau popup Midtrans.
            |
            | Setelah TransactionService selesai:
            |
            | - saldo sudah dipotong
            | - wallet transaction debit sudah dibuat
            | - transaction sudah menjadi paid
            |
            */

            if (
                $transaction
                    ->isPaidWithWallet()
            ) {
                return response()->json([
                    'message' =>
                        'Pembayaran menggunakan saldo wallet berhasil. Pesanan Anda akan segera diproses.',

                    'data' => [
                        'invoice_code' =>
                            $transaction
                                ->invoice_code,

                        'transaction_id' =>
                            $transaction
                                ->id,

                        'payment_type' =>
                            Transaction::PAYMENT_METHOD_WALLET,

                        'payment_method_label' =>
                            'Saldo Wallet',

                        'status' =>
                            $transaction
                                ->status,

                        'status_label' =>
                            $transaction
                                ->statusLabel(),

                        'is_wallet_payment' =>
                            true,

                        'requires_midtrans_popup' =>
                            false,

                        'snap_token' =>
                            null,

                        'payment_url' =>
                            null,

                        'redirect_url' =>
                            $this->paymentStatusUrl(
                                $transaction
                            ),

                        'wallet_transaction' =>
                            $transaction
                                ->walletTransaction
                                ? [
                                    'id' =>
                                        $transaction
                                            ->walletTransaction
                                            ->id,

                                    'amount' =>
                                        (float) $transaction
                                            ->walletTransaction
                                            ->amount,

                                    'amount_label' =>
                                        $transaction
                                            ->walletTransaction
                                            ->amountLabel(),

                                    'balance_before' =>
                                        (float) $transaction
                                            ->walletTransaction
                                            ->balance_before,

                                    'balance_before_label' =>
                                        $transaction
                                            ->walletTransaction
                                            ->balanceBeforeLabel(),

                                    'balance_after' =>
                                        (float) $transaction
                                            ->walletTransaction
                                            ->balance_after,

                                    'balance_after_label' =>
                                        $transaction
                                            ->walletTransaction
                                            ->balanceAfterLabel(),
                                ]
                                : null,
                    ],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | EXTERNAL PAYMENT RECORD
            |--------------------------------------------------------------------------
            |
            | Pembayaran eksternal wajib memiliki record Payment.
            |
            | Wallet tidak masuk ke bagian ini karena sebelumnya sudah
            | langsung mengembalikan JSON response.
            |
            */

            $transaction->loadMissing([
                'payment',
                'paymentMethod',
            ]);

            $payment =
                $transaction
                    ->payment;

            if (! $payment instanceof Payment) {
                throw ValidationException::withMessages([
                    'payment_method_id' =>
                        'Data pembayaran transaksi belum tersedia.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE MIDTRANS SNAP TRANSACTION
            |--------------------------------------------------------------------------
            |
            | MidtransService menggunakan:
            |
            | - invoice transaksi sebagai order_id
            | - total pembayaran dari database
            | - email customer
            | - data produk
            | - Server Key dari backend
            |
            */

            $midtransResult =
                $this
                    ->midtransService
                    ->createSnapTransaction(
                        $transaction
                    );

            /**
             * Service Midtrans lama atau versi pengembangan berbeda
             * dapat memakai salah satu nama key:
             *
             * snap_token atau token
             * payment_url atau redirect_url
             *
             * Controller menerima keduanya agar tetap kompatibel.
             */
            $snapToken =
                trim(
                    (string) (
                        $midtransResult[
                            'snap_token'
                        ]
                        ??
                        $midtransResult[
                            'token'
                        ]
                        ??
                        ''
                    )
                );

            $paymentUrl =
                $this->nullableTrimmedString(
                    $midtransResult[
                        'payment_url'
                    ]
                    ??
                    $midtransResult[
                        'redirect_url'
                    ]
                    ??
                    null
                );

            if (
                $snapToken
                ===
                ''
            ) {
                throw ValidationException::withMessages([
                    'payment_method_id' =>
                        'Midtrans tidak mengembalikan Snap Token pembayaran.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | STORE GATEWAY RESULT
            |--------------------------------------------------------------------------
            */

            $paymentMetadata =
                $this->paymentMetadata(
                    $payment
                );

            $paymentMetadata[
                'midtrans'
            ] =
                array_merge(
                    is_array(
                        $paymentMetadata[
                            'midtrans'
                        ]
                        ??
                        null
                    )
                        ? $paymentMetadata[
                            'midtrans'
                        ]
                        : [],
                    [
                        /**
                         * Snap Token disimpan agar invoice dapat
                         * ditampilkan kembali selama masih pending.
                         *
                         * Token juga dikirim ke browser untuk membuka
                         * popup Snap Midtrans.
                         */
                        'snap_token' =>
                            $snapToken,

                        /**
                         * Payment URL disimpan sebagai fallback.
                         */
                        'payment_url' =>
                            $paymentUrl,

                        'created_at' =>
                            now()
                                ->toIso8601String(),
                    ]
                );

            $payment->forceFill([
                'payment_url' =>
                    $paymentUrl,

                'metadata_json' =>
                    $paymentMetadata,
            ])->save();

            /**
             * Simpan URL fallback juga pada transaction agar halaman
             * payment status dapat membacanya tanpa membuka relasi
             * payment secara manual.
             */
            $transaction->forceFill([
                'payment_url' =>
                    $paymentUrl,
            ])->save();

            /*
            |--------------------------------------------------------------------------
            | MIDTRANS RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'message' =>
                    'Invoice berhasil dibuat. Silakan selesaikan pembayaran melalui popup Midtrans.',

                'data' => [
                    'invoice_code' =>
                        $transaction
                            ->invoice_code,

                    'transaction_id' =>
                        $transaction
                            ->id,

                    'payment_type' =>
                        'midtrans',

                    'payment_method_code' =>
                        $transaction
                            ->payment_method_code,

                    'payment_method_label' =>
                        $transaction
                            ->paymentMethodLabel(),

                    'status' =>
                        $transaction
                            ->status,

                    'status_label' =>
                        $transaction
                            ->statusLabel(),

                    'is_wallet_payment' =>
                        false,

                    'requires_midtrans_popup' =>
                        true,

                    'snap_token' =>
                        $snapToken,

                    /**
                     * URL fallback jika popup tidak terbuka.
                     */
                    'payment_url' =>
                        $paymentUrl,

                    /**
                     * Setelah popup selesai, frontend dapat membuka
                     * status transaksi menggunakan URL ini.
                     */
                    'redirect_url' =>
                        $this->paymentStatusUrl(
                            $transaction
                        ),
                ],
            ]);
        } catch (
            ValidationException $exception
        ) {
            /**
             * Error validasi dikirim sebagai JSON agar game-detail
             * dapat menampilkan pesan tanpa reload halaman.
             */
            return response()->json(
                [
                    'message' =>
                        'Checkout belum dapat diproses. Periksa kembali data yang Anda masukkan.',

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
             * Detail error disimpan pada:
             *
             * storage/logs/laravel.log
             *
             * Detail internal tidak dikirim ke browser.
             */
            report(
                $exception
            );

            return response()->json(
                [
                    'message' =>
                        'Terjadi kesalahan ketika membuat transaksi. Silakan coba kembali beberapa saat lagi.',
                ],
                500
            );
        }
    }

    /**
     * Mengambil metadata Payment secara aman.
     *
     * @return array<string, mixed>
     */
    private function paymentMetadata(
        Payment $payment
    ): array {
        return is_array(
            $payment
                ->metadata_json
        )
            ? $payment
                ->metadata_json
            : [];
    }

    /**
     * Menyusun URL status transaksi.
     */
    private function paymentStatusUrl(
        Transaction $transaction
    ): string {
        return route(
            'payment.status',
            [
                'invoice' =>
                    $transaction
                        ->invoice_code,
            ]
        );
    }

    /**
     * Menormalkan string opsional.
     */
    private function nullableTrimmedString(
        mixed $value
    ): ?string {
        $normalizedValue =
            trim(
                (string) $value
            );

        return $normalizedValue
            !==
            ''
                ? $normalizedValue
                : null;
    }
}
