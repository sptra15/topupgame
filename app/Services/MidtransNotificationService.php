<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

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
     * Proteksi utama:
     *
     * - signature diverifikasi
     * - invoice dikunci lockForUpdate
     * - payment dikunci lockForUpdate
     * - nominal wajib cocok
     * - webhook duplikat tidak membuat timeline ganda
     * - status final tidak diturunkan menjadi pending
     * - invoice expired tidak sembarangan menjadi paid
     *
     * @param array<string, mixed> $payload
     *
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function process(array $payload): Transaction
    {
        $normalizedPayload =
            $this->normalizeRequiredPayload(
                payload:
                    $payload,
            );

        $this->verifySignature(
            payload:
                $normalizedPayload,
        );

        return DB::transaction(function () use ($normalizedPayload): Transaction {
            /*
            |--------------------------------------------------------------------------
            | LOCK TRANSACTION
            |--------------------------------------------------------------------------
            */

            /** @var Transaction|null $transaction */
            $transaction =
                Transaction::query()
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

            /*
            |--------------------------------------------------------------------------
            | LOCK PAYMENT
            |--------------------------------------------------------------------------
            */

            /** @var Payment|null $payment */
            $payment =
                Payment::query()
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

            if (
                strtolower(
                    trim(
                        (string) $payment->provider
                    )
                )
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
            | VERIFY AMOUNT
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
            | SAFE PAYLOAD + IDEMPOTENCY
            |--------------------------------------------------------------------------
            */

            $safePayload =
                $this->safePayload(
                    payload:
                        $normalizedPayload,
                );

            $notificationFingerprint =
                $this->notificationFingerprint(
                    safePayload:
                        $safePayload,
                );

            $paymentMetadata =
                $this->paymentMetadata(
                    payment:
                        $payment,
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
            | OLD STATUS
            |--------------------------------------------------------------------------
            */

            $oldPaymentStatus =
                (string) $payment->status;

            $oldTransactionStatus =
                (string) $transaction->status;

            /*
            |--------------------------------------------------------------------------
            | MIDTRANS STATUS → LOCAL CANDIDATE
            |--------------------------------------------------------------------------
            */

            $candidatePaymentStatus =
                $this->resolveCandidatePaymentStatus(
                    transactionStatus:
                        $normalizedPayload['transaction_status'],

                    fraudStatus:
                        $normalizedPayload['fraud_status'],

                    currentPaymentStatus:
                        $oldPaymentStatus,
                );

            $paidAt =
                $this->paidAtFromPayload(
                    payload:
                        $normalizedPayload,
                );

            /*
            |--------------------------------------------------------------------------
            | LATE PAID AFTER EXPIRED SAFETY
            |--------------------------------------------------------------------------
            |
            | Jika Midtrans mengirim settlement/capture tetapi waktu bayar
            | sudah melewati expires_at lokal, transaksi TIDAK langsung
            | diproses sebagai paid.
            |
            | Alurnya:
            |
            | - Payment dicatat paid karena Midtrans menerima uang.
            | - Transaction tetap expired agar top up tidak otomatis dikirim.
            | - Metadata diberi manual_review_required.
            | - Admin dapat cek manual untuk refund / proses manual.
            |
            */

            $latePaidAfterExpired =
                $this->isLatePaidAfterExpired(
                    transaction:
                        $transaction,

                    candidatePaymentStatus:
                        $candidatePaymentStatus,

                    paidAt:
                        $paidAt,
                );

            if ($latePaidAfterExpired) {
                $newPaymentStatus =
                    Payment::STATUS_PAID;

                $newTransactionStatus =
                    Transaction::STATUS_EXPIRED;
            } else {
                $newPaymentStatus =
                    $this->protectPaymentStatusFromRegression(
                        currentStatus:
                            $oldPaymentStatus,

                        candidateStatus:
                            $candidatePaymentStatus,
                    );

                $newTransactionStatus =
                    $this->resolveTransactionStatus(
                        transaction:
                            $transaction,

                        currentStatus:
                            $oldTransactionStatus,

                        paymentStatus:
                            $newPaymentStatus,

                        paidAt:
                            $paidAt,
                    );
            }

            $now =
                now();

            /*
            |--------------------------------------------------------------------------
            | UPDATE METADATA
            |--------------------------------------------------------------------------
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
                    $normalizedPayload['transaction_status'],

                'fraud_status' =>
                    $normalizedPayload['fraud_status'] !== ''
                        ? $normalizedPayload['fraud_status']
                        : null,

                'payment_status_before' =>
                    $oldPaymentStatus,

                'payment_status_after' =>
                    $newPaymentStatus,

                'transaction_status_before' =>
                    $oldTransactionStatus,

                'transaction_status_after' =>
                    $newTransactionStatus,

                'late_paid_after_expired' =>
                    $latePaidAfterExpired,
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

            if ($latePaidAfterExpired) {
                data_set(
                    $paymentMetadata,
                    'midtrans.manual_review_required',
                    true
                );

                data_set(
                    $paymentMetadata,
                    'midtrans.manual_review_reason',
                    'Pembayaran Midtrans diterima setelah expires_at invoice lokal.'
                );

                data_set(
                    $paymentMetadata,
                    'midtrans.late_paid_after_expired',
                    [
                        'detected_at' =>
                            $now->toIso8601String(),

                        'local_expires_at' =>
                            $transaction
                                ->expires_at
                                ?->toIso8601String(),

                        'midtrans_paid_at' =>
                            $paidAt
                                ?->toIso8601String(),

                        'old_transaction_status' =>
                            $oldTransactionStatus,

                        'new_transaction_status' =>
                            $newTransactionStatus,

                        'old_payment_status' =>
                            $oldPaymentStatus,

                        'new_payment_status' =>
                            $newPaymentStatus,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE PAYMENT
            |--------------------------------------------------------------------------
            */

            $paymentPayload = [
                'provider_transaction_id' =>
                    $normalizedPayload['transaction_id'] !== ''
                        ? $normalizedPayload['transaction_id']
                        : $payment->provider_transaction_id,

                'status' =>
                    $newPaymentStatus,

                'metadata_json' =>
                    $paymentMetadata,
            ];

            if (
                $newPaymentStatus === Payment::STATUS_PAID
                &&
                $payment->paid_at === null
            ) {
                $paymentPayload['paid_at'] =
                    $paidAt
                    ??
                    $now;
            }

            if (
                $newPaymentStatus === Payment::STATUS_EXPIRED
                &&
                $payment->expired_at === null
            ) {
                $paymentPayload['expired_at'] =
                    $now;
            }

            $payment
                ->forceFill(
                    $paymentPayload
                )
                ->save();

            /*
            |--------------------------------------------------------------------------
            | UPDATE TRANSACTION
            |--------------------------------------------------------------------------
            */

            $transactionPayload = [
                'status' =>
                    $newTransactionStatus,
            ];

            if (
                in_array(
                    $newTransactionStatus,
                    [
                        Transaction::STATUS_PAID,
                        Transaction::STATUS_PROCESSING,
                        Transaction::STATUS_SUCCESS,
                    ],
                    true
                )
                &&
                $transaction->paid_at === null
            ) {
                $transactionPayload['paid_at'] =
                    $paidAt
                    ??
                    $now;
            }

            if (
                $newTransactionStatus === Transaction::STATUS_SUCCESS
                &&
                $transaction->completed_at === null
            ) {
                $transactionPayload['completed_at'] =
                    $now;
            }

            $transaction
                ->forceFill(
                    $transactionPayload
                )
                ->save();

            /*
            |--------------------------------------------------------------------------
            | CREATE LOG
            |--------------------------------------------------------------------------
            */

            $statusChanged =
                $oldPaymentStatus !== $newPaymentStatus
                ||
                $oldTransactionStatus !== $newTransactionStatus;

            $transaction
                ->logs()
                ->create([
                    'event' =>
                        $latePaidAfterExpired
                            ? 'midtrans_late_paid_after_expired'
                            : (
                                $statusChanged
                                    ? 'midtrans_payment_status_updated'
                                    : 'midtrans_notification_received'
                            ),

                    'from_status' =>
                        $oldTransactionStatus,

                    'to_status' =>
                        $newTransactionStatus,

                    'message' =>
                        $this->buildLogMessage(
                            transactionStatus:
                                $normalizedPayload['transaction_status'],

                            localTransactionStatus:
                                $newTransactionStatus,

                            changed:
                                $statusChanged,

                            latePaidAfterExpired:
                                $latePaidAfterExpired,
                        ),

                    'context_json' => [
                        'provider' =>
                            'midtrans',

                        'notification_fingerprint' =>
                            $notificationFingerprint,

                        'midtrans_transaction_id' =>
                            $normalizedPayload['transaction_id'] !== ''
                                ? $normalizedPayload['transaction_id']
                                : null,

                        'midtrans_transaction_status' =>
                            $normalizedPayload['transaction_status'],

                        'fraud_status' =>
                            $normalizedPayload['fraud_status'] !== ''
                                ? $normalizedPayload['fraud_status']
                                : null,

                        'payment_type' =>
                            $normalizedPayload['payment_type'] !== ''
                                ? $normalizedPayload['payment_type']
                                : null,

                        'payment_status_before' =>
                            $oldPaymentStatus,

                        'payment_status_after' =>
                            $newPaymentStatus,

                        'transaction_status_before' =>
                            $oldTransactionStatus,

                        'transaction_status_after' =>
                            $newTransactionStatus,

                        'local_expires_at' =>
                            $transaction
                                ->expires_at
                                ?->toIso8601String(),

                        'midtrans_paid_at' =>
                            $paidAt
                                ?->toIso8601String(),

                        'late_paid_after_expired' =>
                            $latePaidAfterExpired,

                        'manual_review_required' =>
                            $latePaidAfterExpired,
                    ],
                ]);

            return $transaction->fresh([
                'game.category',
                'product',
                'paymentMethod',
                'payment',
                'logs',
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | PAYLOAD VALIDATION
    |--------------------------------------------------------------------------
    */

    /**
     * @param array<string, mixed> $payload
     *
     * @return array<string, string>
     *
     * @throws ValidationException
     */
    private function normalizeRequiredPayload(array $payload): array
    {
        $normalizedPayload = [
            'order_id' =>
                trim(
                    (string) (
                        $payload['order_id']
                        ??
                        ''
                    )
                ),

            'status_code' =>
                trim(
                    (string) (
                        $payload['status_code']
                        ??
                        ''
                    )
                ),

            'gross_amount' =>
                trim(
                    (string) (
                        $payload['gross_amount']
                        ??
                        ''
                    )
                ),

            'signature_key' =>
                trim(
                    (string) (
                        $payload['signature_key']
                        ??
                        ''
                    )
                ),

            'transaction_status' =>
                strtolower(
                    trim(
                        (string) (
                            $payload['transaction_status']
                            ??
                            ''
                        )
                    )
                ),

            'transaction_id' =>
                trim(
                    (string) (
                        $payload['transaction_id']
                        ??
                        ''
                    )
                ),

            'payment_type' =>
                strtolower(
                    trim(
                        (string) (
                            $payload['payment_type']
                            ??
                            ''
                        )
                    )
                ),

            'fraud_status' =>
                strtolower(
                    trim(
                        (string) (
                            $payload['fraud_status']
                            ??
                            ''
                        )
                    )
                ),

            'currency' =>
                strtoupper(
                    trim(
                        (string) (
                            $payload['currency']
                            ??
                            'IDR'
                        )
                    )
                ),

            'transaction_time' =>
                trim(
                    (string) (
                        $payload['transaction_time']
                        ??
                        ''
                    )
                ),

            'settlement_time' =>
                trim(
                    (string) (
                        $payload['settlement_time']
                        ??
                        ''
                    )
                ),

            'expiry_time' =>
                trim(
                    (string) (
                        $payload['expiry_time']
                        ??
                        ''
                    )
                ),

            'status_message' =>
                trim(
                    (string) (
                        $payload['status_message']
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
            $normalizedPayload['gross_amount'] !== ''
            &&
            ! is_numeric(
                $normalizedPayload['gross_amount']
            )
        ) {
            $errors['gross_amount'] =
                'Nominal webhook Midtrans tidak valid.';
        }

        if (
            $normalizedPayload['currency']
            !==
            'IDR'
        ) {
            $errors['currency'] =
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
     * @param array<string, string> $payload
     *
     * @throws AuthorizationException
     */
    private function verifySignature(array $payload): void
    {
        $integration =
            $this
                ->apiIntegrationService
                ->getMidtransForWebhook();

        $serverKey =
            trim(
                (string) $integration->midtransServerKey()
            );

        $expectedSignature =
            hash(
                'sha512',
                $payload['order_id']
                .$payload['status_code']
                .$payload['gross_amount']
                .$serverKey
            );

        if (
            ! hash_equals(
                $expectedSignature,
                $payload['signature_key']
            )
        ) {
            throw new AuthorizationException(
                'Signature webhook Midtrans tidak valid.'
            );
        }
    }

    /**
     * @throws ValidationException
     */
    private function verifyGrossAmount(
        Payment $payment,
        string $grossAmount
    ): void {
        $expectedAmount =
            number_format(
                (float) $payment->total_amount,
                2,
                '.',
                ''
            );

        $receivedAmount =
            number_format(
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

    private function resolveCandidatePaymentStatus(
        string $transactionStatus,
        string $fraudStatus,
        string $currentPaymentStatus
    ): string {
        if ($transactionStatus === 'capture') {
            return match ($fraudStatus) {
                'accept' =>
                    Payment::STATUS_PAID,

                'deny' =>
                    Payment::STATUS_FAILED,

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

            default =>
                $currentPaymentStatus,
        };
    }

    private function protectPaymentStatusFromRegression(
        string $currentStatus,
        string $candidateStatus
    ): string {
        if (
            $currentStatus === Payment::STATUS_REFUNDED
            ||
            $candidateStatus === Payment::STATUS_REFUNDED
        ) {
            return Payment::STATUS_REFUNDED;
        }

        if ($currentStatus === Payment::STATUS_PAID) {
            return Payment::STATUS_PAID;
        }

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
            $candidateStatus === Payment::STATUS_PENDING
        ) {
            return $currentStatus;
        }

        return $candidateStatus;
    }

    private function resolveTransactionStatus(
        Transaction $transaction,
        string $currentStatus,
        string $paymentStatus,
        ?Carbon $paidAt
    ): string {
        if (
            $currentStatus === Transaction::STATUS_REFUNDED
            ||
            $paymentStatus === Payment::STATUS_REFUNDED
        ) {
            return Transaction::STATUS_REFUNDED;
        }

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

        /*
        |--------------------------------------------------------------------------
        | EXPIRED BUT PAID BEFORE DEADLINE
        |--------------------------------------------------------------------------
        |
        | Jika scheduler sudah menandai expired, tetapi webhook datang
        | terlambat dan paid_at Midtrans menunjukkan pembayaran terjadi
        | sebelum expires_at, transaksi boleh kembali menjadi paid.
        |
        */

        if (
            $currentStatus === Transaction::STATUS_EXPIRED
            &&
            $paymentStatus === Payment::STATUS_PAID
            &&
            $this->paidBeforeOrAtExpiry(
                transaction:
                    $transaction,

                paidAt:
                    $paidAt,
            )
        ) {
            return Transaction::STATUS_PAID;
        }

        if (
            $currentStatus === Transaction::STATUS_PAID
            &&
            $paymentStatus !== Payment::STATUS_REFUNDED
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
            $paymentStatus === Payment::STATUS_PENDING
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
    | EXPIRED SAFETY
    |--------------------------------------------------------------------------
    */

    private function isLatePaidAfterExpired(
        Transaction $transaction,
        string $candidatePaymentStatus,
        ?Carbon $paidAt
    ): bool {
        if (
            $candidatePaymentStatus
            !==
            Payment::STATUS_PAID
        ) {
            return false;
        }

        if (
            $transaction->expires_at
            ===
            null
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | Jika paidAt tersedia, bandingkan dengan expires_at lokal.
        |--------------------------------------------------------------------------
        */

        if ($paidAt instanceof Carbon) {
            return $paidAt->greaterThan(
                $transaction->expires_at
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Jika paidAt tidak tersedia dan invoice sudah expired,
        | anggap butuh manual review agar aman.
        |--------------------------------------------------------------------------
        */

        return $transaction->isExpired();
    }

    private function paidBeforeOrAtExpiry(
        Transaction $transaction,
        ?Carbon $paidAt
    ): bool {
        if (
            ! $paidAt instanceof Carbon
            ||
            $transaction->expires_at === null
        ) {
            return false;
        }

        return $paidAt->lessThanOrEqualTo(
            $transaction->expires_at
        );
    }

    /**
     * @param array<string, string> $payload
     */
    private function paidAtFromPayload(array $payload): ?Carbon
    {
        $paidAt =
            $payload['settlement_time']
            ?:
            $payload['transaction_time']
            ?:
            '';

        if ($paidAt === '') {
            return null;
        }

        try {
            return Carbon::parse(
                $paidAt
            );
        } catch (Throwable) {
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SAFE METADATA HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * @param array<string, string> $payload
     *
     * @return array<string, string|null>
     */
    private function safePayload(array $payload): array
    {
        return [
            'order_id' =>
                $payload['order_id'],

            'transaction_id' =>
                $payload['transaction_id'] !== ''
                    ? $payload['transaction_id']
                    : null,

            'transaction_status' =>
                $payload['transaction_status'],

            'status_code' =>
                $payload['status_code'],

            'gross_amount' =>
                $payload['gross_amount'],

            'currency' =>
                $payload['currency'],

            'payment_type' =>
                $payload['payment_type'] !== ''
                    ? $payload['payment_type']
                    : null,

            'fraud_status' =>
                $payload['fraud_status'] !== ''
                    ? $payload['fraud_status']
                    : null,

            'transaction_time' =>
                $payload['transaction_time'] !== ''
                    ? $payload['transaction_time']
                    : null,

            'settlement_time' =>
                $payload['settlement_time'] !== ''
                    ? $payload['settlement_time']
                    : null,

            'expiry_time' =>
                $payload['expiry_time'] !== ''
                    ? $payload['expiry_time']
                    : null,

            'status_message' =>
                $payload['status_message'] !== ''
                    ? $payload['status_message']
                    : null,
        ];
    }

    /**
     * @param array<string, string|null> $safePayload
     */
    private function notificationFingerprint(array $safePayload): string
    {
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
     * @return array<string, mixed>
     */
    private function paymentMetadata(Payment $payment): array
    {
        return is_array(
            $payment->metadata_json
        )
            ? $payment->metadata_json
            : [];
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY HELPERS
    |--------------------------------------------------------------------------
    */

    private function buildLogMessage(
        string $transactionStatus,
        string $localTransactionStatus,
        bool $changed,
        bool $latePaidAfterExpired
    ): string {
        if ($latePaidAfterExpired) {
            return 'Pembayaran Midtrans diterima setelah invoice lokal kedaluwarsa. Transaksi tetap expired dan membutuhkan pengecekan manual/refund.';
        }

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
