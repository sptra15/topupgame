<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MidtransNotificationService
{
    /**
     * Service konfigurasi integrasi API dari database.
     */
    public function __construct(
        private readonly ApiIntegrationService $apiIntegrationService,
    ) {
    }

    /**
     * Memproses webhook perubahan status pembayaran Midtrans.
     *
     * Seluruh perubahan dilakukan secara atomik:
     *
     * 1. validasi payload wajib
     * 2. verifikasi signature SHA-512
     * 3. kunci transaksi lokal
     * 4. kunci payment record
     * 5. verifikasi nominal pembayaran
     * 6. cegah webhook duplikat diproses dua kali
     * 7. petakan status Midtrans ke status lokal
     * 8. cegah status final turun kembali menjadi pending
     * 9. simpan metadata webhook tanpa signature_key
     * 10. simpan timeline transaksi
     *
     * @param array<string, mixed> $payload
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function process(
        array $payload
    ): Transaction {
        $normalizedPayload = $this->normalizeRequiredPayload(
            $payload
        );

        $this->verifySignature(
            payload:
                $normalizedPayload,
        );

        return DB::transaction(
            function () use (
                $normalizedPayload
            ): Transaction {
                /**
                 * Kunci invoice untuk mencegah dua webhook mengubah
                 * transaksi yang sama secara bersamaan.
                 *
                 * @var Transaction|null $transaction
                 */
                $transaction = Transaction::query()
                    ->where(
                        'invoice_code',
                        $normalizedPayload['order_id']
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $transaction instanceof Transaction) {
                    throw ValidationException::withMessages([
                        'order_id' =>
                            'Invoice lokal tidak ditemukan.',
                    ]);
                }

                /**
                 * Kunci payment record yang terkait dengan invoice.
                 *
                 * @var Payment|null $payment
                 */
                $payment = Payment::query()
                    ->where(
                        'transaction_id',
                        $transaction->id
                    )
                    ->lockForUpdate()
                    ->first();

                if (! $payment instanceof Payment) {
                    throw ValidationException::withMessages([
                        'payment' =>
                            'Payment record lokal tidak ditemukan.',
                    ]);
                }

                /**
                 * Wallet internal tidak boleh menerima webhook Midtrans.
                 */
                if (
                    $payment->provider
                    !==
                    'midtrans'
                ) {
                    throw ValidationException::withMessages([
                        'payment' =>
                            'Payment record lokal bukan transaksi Midtrans.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | VERIFY PAYMENT AMOUNT
                |--------------------------------------------------------------------------
                */

                $this->verifyGrossAmount(
                    payment:
                        $payment,

                    grossAmount:
                        $normalizedPayload['gross_amount'],
                );

                /*
                |--------------------------------------------------------------------------
                | IDEMPOTENCY PROTECTION
                |--------------------------------------------------------------------------
                |
                | Midtrans dapat mengirim payload webhook yang sama lebih
                | dari satu kali.
                |
                | Fingerprint digunakan agar payload identik tidak membuat:
                |
                | - update database berulang
                | - timeline duplikat
                | - pemrosesan pesanan ganda
                |
                */

                $safePayload = $this->safePayload(
                    $normalizedPayload
                );

                $notificationFingerprint =
                    $this->notificationFingerprint(
                        $safePayload
                    );

                $paymentMetadata = $this->paymentMetadata(
                    $payment
                );

                if (
                    data_get(
                        $paymentMetadata,
                        'midtrans.last_notification_fingerprint'
                    )
                    ===
                    $notificationFingerprint
                ) {
                    return $transaction->fresh([
                        'game.category',
                        'product',
                        'paymentMethod',
                        'payment',
                        'logs',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | RESOLVE LOCAL STATUS
                |--------------------------------------------------------------------------
                */

                $oldPaymentStatus =
                    (string) $payment->status;

                $oldTransactionStatus =
                    (string) $transaction->status;

                $candidatePaymentStatus =
                    $this->resolveCandidatePaymentStatus(
                        transactionStatus:
                            $normalizedPayload[
                                'transaction_status'
                            ],

                        fraudStatus:
                            $normalizedPayload[
                                'fraud_status'
                            ],

                        currentPaymentStatus:
                            $oldPaymentStatus,
                    );

                $newPaymentStatus =
                    $this->protectPaymentStatusFromRegression(
                        currentStatus:
                            $oldPaymentStatus,

                        candidateStatus:
                            $candidatePaymentStatus,
                    );

                $newTransactionStatus =
                    $this->resolveTransactionStatus(
                        currentStatus:
                            $oldTransactionStatus,

                        paymentStatus:
                            $newPaymentStatus,
                    );

                $now =
                    now();

                /*
                |--------------------------------------------------------------------------
                | STORE SAFE NOTIFICATION METADATA
                |--------------------------------------------------------------------------
                |
                | signature_key tidak disimpan ke database.
                |
                | Simpan maksimal 10 histori webhook terakhir pada metadata.
                | Timeline utama tetap disimpan pada transaction_logs.
                |
                */

                $notificationHistory =
                    data_get(
                        $paymentMetadata,
                        'midtrans.notification_history',
                        []
                    );

                if (! is_array($notificationHistory)) {
                    $notificationHistory =
                        [];
                }

                $notificationHistory =
                    array_slice(
                        $notificationHistory,
                        -9
                    );

                $notificationHistory[] = [
                    'fingerprint' =>
                        $notificationFingerprint,

                    'received_at' =>
                        $now->toIso8601String(),

                    'transaction_status' =>
                        $normalizedPayload[
                            'transaction_status'
                        ],

                    'payment_status_before' =>
                        $oldPaymentStatus,

                    'payment_status_after' =>
                        $newPaymentStatus,
                ];

                data_set(
                    $paymentMetadata,
                    'midtrans.last_notification',
                    $safePayload
                );

                data_set(
                    $paymentMetadata,
                    'midtrans.last_notification_at',
                    $now->toIso8601String()
                );

                data_set(
                    $paymentMetadata,
                    'midtrans.last_notification_fingerprint',
                    $notificationFingerprint
                );

                data_set(
                    $paymentMetadata,
                    'midtrans.notification_history',
                    $notificationHistory
                );

                /*
                |--------------------------------------------------------------------------
                | UPDATE PAYMENT RECORD
                |--------------------------------------------------------------------------
                */

                $paymentPayload = [
                    'provider_transaction_id' =>
                        $normalizedPayload[
                            'transaction_id'
                        ]
                        !==
                        ''
                            ? $normalizedPayload[
                                'transaction_id'
                            ]
                            : $payment
                                ->provider_transaction_id,

                    'status' =>
                        $newPaymentStatus,

                    'metadata_json' =>
                        $paymentMetadata,
                ];

                if (
                    $newPaymentStatus
                    ===
                    Payment::STATUS_PAID
                    &&
                    $payment->paid_at
                    ===
                    null
                ) {
                    $paymentPayload[
                        'paid_at'
                    ] =
                        $now;
                }

                if (
                    $newPaymentStatus
                    ===
                    Payment::STATUS_EXPIRED
                    &&
                    $payment->expired_at
                    ===
                    null
                ) {
                    $paymentPayload[
                        'expired_at'
                    ] =
                        $now;
                }

                $payment->forceFill(
                    $paymentPayload
                )->save();

                /*
                |--------------------------------------------------------------------------
                | UPDATE TOP UP TRANSACTION
                |--------------------------------------------------------------------------
                */

                $transactionPayload = [
                    'status' =>
                        $newTransactionStatus,
                ];

                if (
                    $newPaymentStatus
                    ===
                    Payment::STATUS_PAID
                    &&
                    $transaction->paid_at
                    ===
                    null
                ) {
                    $transactionPayload[
                        'paid_at'
                    ] =
                        $now;
                }

                $transaction->forceFill(
                    $transactionPayload
                )->save();

                /*
                |--------------------------------------------------------------------------
                | CREATE TRANSACTION TIMELINE
                |--------------------------------------------------------------------------
                */

                $statusChanged =
                    $oldPaymentStatus
                    !==
                    $newPaymentStatus
                    ||
                    $oldTransactionStatus
                    !==
                    $newTransactionStatus;

                $transaction->logs()->create([
                    'event' =>
                        $statusChanged
                            ? 'midtrans_payment_status_updated'
                            : 'midtrans_notification_received',

                    'from_status' =>
                        $oldTransactionStatus,

                    'to_status' =>
                        $newTransactionStatus,

                    'message' =>
                        $this->buildLogMessage(
                            transactionStatus:
                                $normalizedPayload[
                                    'transaction_status'
                                ],

                            localTransactionStatus:
                                $newTransactionStatus,

                            changed:
                                $statusChanged,
                        ),

                    'context_json' => [
                        'provider' =>
                            'midtrans',

                        'notification_fingerprint' =>
                            $notificationFingerprint,

                        'midtrans_transaction_id' =>
                            $normalizedPayload[
                                'transaction_id'
                            ]
                            !==
                            ''
                                ? $normalizedPayload[
                                    'transaction_id'
                                ]
                                : null,

                        'midtrans_transaction_status' =>
                            $normalizedPayload[
                                'transaction_status'
                            ],

                        'fraud_status' =>
                            $normalizedPayload[
                                'fraud_status'
                            ]
                            !==
                            ''
                                ? $normalizedPayload[
                                    'fraud_status'
                                ]
                                : null,

                        'payment_type' =>
                            $normalizedPayload[
                                'payment_type'
                            ]
                            !==
                            ''
                                ? $normalizedPayload[
                                    'payment_type'
                                ]
                                : null,

                        'payment_status_before' =>
                            $oldPaymentStatus,

                        'payment_status_after' =>
                            $newPaymentStatus,
                    ],
                ]);

                return $transaction->fresh([
                    'game.category',
                    'product',
                    'paymentMethod',
                    'payment',
                    'logs',
                ]);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PAYLOAD VALIDATION
    |--------------------------------------------------------------------------
    */

    /**
     * Memastikan payload webhook memiliki field wajib.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, string>
     *
     * @throws ValidationException
     */
    private function normalizeRequiredPayload(
        array $payload
    ): array {
        $normalizedPayload = [
            'order_id' =>
                trim(
                    (string) (
                        $payload[
                            'order_id'
                        ]
                        ??
                        ''
                    )
                ),

            'status_code' =>
                trim(
                    (string) (
                        $payload[
                            'status_code'
                        ]
                        ??
                        ''
                    )
                ),

            'gross_amount' =>
                trim(
                    (string) (
                        $payload[
                            'gross_amount'
                        ]
                        ??
                        ''
                    )
                ),

            'signature_key' =>
                trim(
                    (string) (
                        $payload[
                            'signature_key'
                        ]
                        ??
                        ''
                    )
                ),

            'transaction_status' =>
                strtolower(
                    trim(
                        (string) (
                            $payload[
                                'transaction_status'
                            ]
                            ??
                            ''
                        )
                    )
                ),

            'transaction_id' =>
                trim(
                    (string) (
                        $payload[
                            'transaction_id'
                        ]
                        ??
                        ''
                    )
                ),

            'payment_type' =>
                strtolower(
                    trim(
                        (string) (
                            $payload[
                                'payment_type'
                            ]
                            ??
                            ''
                        )
                    )
                ),

            'fraud_status' =>
                strtolower(
                    trim(
                        (string) (
                            $payload[
                                'fraud_status'
                            ]
                            ??
                            ''
                        )
                    )
                ),

            'currency' =>
                strtoupper(
                    trim(
                        (string) (
                            $payload[
                                'currency'
                            ]
                            ??
                            'IDR'
                        )
                    )
                ),

            'transaction_time' =>
                trim(
                    (string) (
                        $payload[
                            'transaction_time'
                        ]
                        ??
                        ''
                    )
                ),

            'settlement_time' =>
                trim(
                    (string) (
                        $payload[
                            'settlement_time'
                        ]
                        ??
                        ''
                    )
                ),

            'expiry_time' =>
                trim(
                    (string) (
                        $payload[
                            'expiry_time'
                        ]
                        ??
                        ''
                    )
                ),

            'status_message' =>
                trim(
                    (string) (
                        $payload[
                            'status_message'
                        ]
                        ??
                        ''
                    )
                ),
        ];

        $errors =
            [];

        foreach (
            [
                'order_id',
                'status_code',
                'gross_amount',
                'signature_key',
                'transaction_status',
            ]
            as
            $requiredField
        ) {
            if (
                $normalizedPayload[
                    $requiredField
                ]
                ===
                ''
            ) {
                $errors[
                    $requiredField
                ] =
                    'Field webhook Midtrans '
                    .$requiredField
                    .' wajib tersedia.';
            }
        }

        if (
            $normalizedPayload[
                'gross_amount'
            ]
            !==
            ''
            &&
            ! is_numeric(
                $normalizedPayload[
                    'gross_amount'
                ]
            )
        ) {
            $errors[
                'gross_amount'
            ] =
                'Nominal webhook Midtrans tidak valid.';
        }

        if (
            $normalizedPayload[
                'currency'
            ]
            !==
            'IDR'
        ) {
            $errors[
                'currency'
            ] =
                'Currency webhook Midtrans harus menggunakan IDR.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(
                $errors
            );
        }

        return $normalizedPayload;
    }

    /*
    |--------------------------------------------------------------------------
    | SECURITY VALIDATION
    |--------------------------------------------------------------------------
    */

    /**
     * Memverifikasi signature webhook menggunakan Server Key terenkripsi
     * dari panel super admin.
     *
     * Formula resmi:
     *
     * SHA512(order_id + status_code + gross_amount + ServerKey)
     *
     * @param array<string, string> $payload
     *
     * @throws AuthorizationException
     */
    private function verifySignature(
        array $payload
    ): void {
        /**
         * Webhook invoice lama tetap dapat diproses meskipun super admin
         * menonaktifkan Midtrans sementara.
         */
        $integration = $this
            ->apiIntegrationService
            ->getMidtransForWebhook();

        $serverKey = trim(
            (string) $integration
                ->midtransServerKey()
        );

        $expectedSignature = hash(
            'sha512',
            $payload[
                'order_id'
            ]
            .$payload[
                'status_code'
            ]
            .$payload[
                'gross_amount'
            ]
            .$serverKey
        );

        if (
            ! hash_equals(
                $expectedSignature,
                $payload[
                    'signature_key'
                ]
            )
        ) {
            throw new AuthorizationException(
                'Signature webhook Midtrans tidak valid.'
            );
        }
    }

    /**
     * Memastikan nominal webhook sesuai total payment lokal.
     *
     * @throws ValidationException
     */
    private function verifyGrossAmount(
        Payment $payment,
        string $grossAmount
    ): void {
        $expectedAmount = number_format(
            (float) $payment
                ->total_amount,
            2,
            '.',
            ''
        );

        $receivedAmount = number_format(
            (float) $grossAmount,
            2,
            '.',
            ''
        );

        if (
            ! hash_equals(
                $expectedAmount,
                $receivedAmount
            )
        ) {
            throw ValidationException::withMessages([
                'gross_amount' =>
                    'Nominal webhook Midtrans tidak sesuai dengan total invoice lokal.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS RESOLVERS
    |--------------------------------------------------------------------------
    */

    /**
     * Memetakan status Midtrans menjadi kandidat status Payment lokal.
     */
    private function resolveCandidatePaymentStatus(
        string $transactionStatus,
        string $fraudStatus,
        string $currentPaymentStatus
    ): string {
        /**
         * Capture umumnya digunakan kartu kredit.
         *
         * Jangan langsung menganggap pembayaran aman jika fraud_status
         * belum accept.
         */
        if (
            $transactionStatus
            ===
            'capture'
        ) {
            return match ($fraudStatus) {
                'accept' =>
                    Payment::STATUS_PAID,

                'deny' =>
                    Payment::STATUS_FAILED,

                /**
                 * challenge atau fraud_status kosong tetap menunggu
                 * pemeriksaan lanjutan.
                 */
                default =>
                    Payment::STATUS_PENDING,
            };
        }

        return match ($transactionStatus) {
            'settlement' =>
                Payment::STATUS_PAID,

            'pending',
            'authorize' =>
                Payment::STATUS_PENDING,

            'deny',
            'failure' =>
                Payment::STATUS_FAILED,

            'expire' =>
                Payment::STATUS_EXPIRED,

            'cancel' =>
                Payment::STATUS_CANCELLED,

            'refund',
            'partial_refund' =>
                Payment::STATUS_REFUNDED,

            /**
             * Status baru yang belum dikenali tidak boleh menurunkan
             * status lokal secara tidak sengaja.
             */
            default =>
                $currentPaymentStatus,
        };
    }

    /**
     * Mencegah webhook terlambat menurunkan payment final menjadi pending.
     */
    private function protectPaymentStatusFromRegression(
        string $currentStatus,
        string $candidateStatus
    ): string {
        /**
         * Refund adalah status akhir tertinggi.
         */
        if (
            $currentStatus
            ===
            Payment::STATUS_REFUNDED
        ) {
            return Payment::STATUS_REFUNDED;
        }

        if (
            $candidateStatus
            ===
            Payment::STATUS_REFUNDED
        ) {
            return Payment::STATUS_REFUNDED;
        }

        /**
         * Payment yang sudah berhasil tidak boleh turun menjadi pending,
         * failed, expired, atau cancelled akibat webhook terlambat.
         */
        if (
            $currentStatus
            ===
            Payment::STATUS_PAID
        ) {
            return Payment::STATUS_PAID;
        }

        /**
         * Status gagal final tidak dikembalikan menjadi pending.
         */
        if (
            in_array(
                $currentStatus,
                [
                    Payment::STATUS_FAILED,
                    Payment::STATUS_EXPIRED,
                    Payment::STATUS_CANCELLED,
                ],
                true
            )
            &&
            $candidateStatus
            ===
            Payment::STATUS_PENDING
        ) {
            return $currentStatus;
        }

        return $candidateStatus;
    }

    /**
     * Menentukan status Transaction berdasarkan Payment terbaru.
     *
     * Status fulfillment processing dan success tidak diturunkan kembali
     * menjadi paid atau pending apabila webhook pembayaran terlambat masuk.
     */
    private function resolveTransactionStatus(
        string $currentStatus,
        string $paymentStatus
    ): string {
        if (
            $currentStatus
            ===
            Transaction::STATUS_REFUNDED
        ) {
            return Transaction::STATUS_REFUNDED;
        }

        if (
            $paymentStatus
            ===
            Payment::STATUS_REFUNDED
        ) {
            return Transaction::STATUS_REFUNDED;
        }

        /**
         * Pesanan yang sedang diproses atau sudah berhasil dikirim tidak
         * boleh kembali menjadi paid atau pending.
         */
        if (
            in_array(
                $currentStatus,
                [
                    Transaction::STATUS_PROCESSING,
                    Transaction::STATUS_SUCCESS,
                ],
                true
            )
        ) {
            return $currentStatus;
        }

        if (
            $currentStatus
            ===
            Transaction::STATUS_PAID
            &&
            $paymentStatus
            !==
            Payment::STATUS_REFUNDED
        ) {
            return Transaction::STATUS_PAID;
        }

        if (
            in_array(
                $currentStatus,
                [
                    Transaction::STATUS_FAILED,
                    Transaction::STATUS_EXPIRED,
                    Transaction::STATUS_CANCELLED,
                ],
                true
            )
            &&
            $paymentStatus
            ===
            Payment::STATUS_PENDING
        ) {
            return $currentStatus;
        }

        return match ($paymentStatus) {
            Payment::STATUS_PAID =>
                Transaction::STATUS_PAID,

            Payment::STATUS_FAILED =>
                Transaction::STATUS_FAILED,

            Payment::STATUS_EXPIRED =>
                Transaction::STATUS_EXPIRED,

            Payment::STATUS_CANCELLED =>
                Transaction::STATUS_CANCELLED,

            Payment::STATUS_REFUNDED =>
                Transaction::STATUS_REFUNDED,

            default =>
                Transaction::STATUS_PENDING,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | SAFE METADATA HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Payload aman untuk metadata database.
     *
     * signature_key sengaja tidak disimpan.
     *
     * @param array<string, string> $payload
     *
     * @return array<string, string|null>
     */
    private function safePayload(
        array $payload
    ): array {
        return [
            'order_id' =>
                $payload[
                    'order_id'
                ],

            'transaction_id' =>
                $payload[
                    'transaction_id'
                ]
                !==
                ''
                    ? $payload[
                        'transaction_id'
                    ]
                    : null,

            'transaction_status' =>
                $payload[
                    'transaction_status'
                ],

            'status_code' =>
                $payload[
                    'status_code'
                ],

            'gross_amount' =>
                $payload[
                    'gross_amount'
                ],

            'currency' =>
                $payload[
                    'currency'
                ],

            'payment_type' =>
                $payload[
                    'payment_type'
                ]
                !==
                ''
                    ? $payload[
                        'payment_type'
                    ]
                    : null,

            'fraud_status' =>
                $payload[
                    'fraud_status'
                ]
                !==
                ''
                    ? $payload[
                        'fraud_status'
                    ]
                    : null,

            'transaction_time' =>
                $payload[
                    'transaction_time'
                ]
                !==
                ''
                    ? $payload[
                        'transaction_time'
                    ]
                    : null,

            'settlement_time' =>
                $payload[
                    'settlement_time'
                ]
                !==
                ''
                    ? $payload[
                        'settlement_time'
                    ]
                    : null,

            'expiry_time' =>
                $payload[
                    'expiry_time'
                ]
                !==
                ''
                    ? $payload[
                        'expiry_time'
                    ]
                    : null,

            'status_message' =>
                $payload[
                    'status_message'
                ]
                !==
                ''
                    ? $payload[
                        'status_message'
                    ]
                    : null,
        ];
    }

    /**
     * Fingerprint webhook untuk perlindungan idempotensi.
     *
     * @param array<string, string|null> $safePayload
     */
    private function notificationFingerprint(
        array $safePayload
    ): string {
        return hash(
            'sha256',
            (string) json_encode(
                $safePayload,
                JSON_UNESCAPED_SLASHES
                |
                JSON_UNESCAPED_UNICODE
                |
                JSON_THROW_ON_ERROR
            )
        );
    }

    /**
     * Mengambil metadata Payment dengan aman.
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

    /*
    |--------------------------------------------------------------------------
    | DISPLAY HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Menyiapkan pesan timeline transaksi.
     */
    private function buildLogMessage(
        string $transactionStatus,
        string $localTransactionStatus,
        bool $changed
    ): string {
        if (! $changed) {
            return 'Webhook Midtrans diterima tanpa perubahan status lokal.';
        }

        return match ($localTransactionStatus) {
            Transaction::STATUS_PAID =>
                'Pembayaran berhasil diverifikasi melalui webhook Midtrans.',

            Transaction::STATUS_FAILED =>
                'Pembayaran ditolak atau gagal diproses oleh Midtrans.',

            Transaction::STATUS_EXPIRED =>
                'Batas waktu pembayaran Midtrans telah berakhir.',

            Transaction::STATUS_CANCELLED =>
                'Pembayaran dibatalkan pada Midtrans.',

            Transaction::STATUS_REFUNDED =>
                'Pembayaran berstatus refund pada Midtrans. Tinjau transaksi melalui panel admin.',

            default =>
                'Webhook Midtrans diterima dengan status '
                .$transactionStatus
                .'.',
        };
    }
}
