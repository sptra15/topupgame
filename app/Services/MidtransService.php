<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Support\MidtransSnapChannel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransSdkTransaction;
use Throwable;

class MidtransService
{
    /**
     * Service integrasi API yang membaca credential terenkripsi
     * dari database melalui panel super admin.
     */
    public function __construct(
        private readonly ApiIntegrationService $apiIntegrationService,
    ) {
    }

    /**
     * Membuat Snap Token Midtrans untuk transaksi top up eksternal.
     *
     * Pembayaran menggunakan saldo wallet internal tidak boleh
     * diteruskan menuju Midtrans.
     *
     * @throws ValidationException
     */
    public function createSnapTransaction(
        Transaction $transaction
    ): Transaction {
        return DB::transaction(
            function () use (
                $transaction
            ): Transaction {
                /*
                |--------------------------------------------------------------------------
                | LOCK LOCAL TRANSACTION
                |--------------------------------------------------------------------------
                |
                | Lock mencegah dua request checkout membuat dua Snap Token
                | berbeda untuk invoice lokal yang sama.
                |
                */

                /** @var Transaction $lockedTransaction */
                $lockedTransaction =
                    Transaction::query()
                        ->whereKey(
                            $transaction->getKey()
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                $lockedTransaction->load([
                    'user',
                    'game',
                    'product',
                    'paymentMethod',
                ]);

                /*
                |--------------------------------------------------------------------------
                | VALIDATE TRANSACTION
                |--------------------------------------------------------------------------
                */

                if (
                    $lockedTransaction->isWalletPayment()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_code' =>
                            'Pembayaran wallet internal tidak boleh diteruskan ke Midtrans.',
                    ]);
                }

                if (
                    ! $lockedTransaction->isPending()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_id' =>
                            'Invoice sudah tidak tersedia untuk pembuatan pembayaran Midtrans.',
                    ]);
                }

                if (
                    $lockedTransaction->isExpired()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_id' =>
                            'Invoice telah melewati batas pembayaran. Silakan membuat transaksi baru.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | LOCK PAYMENT RECORD
                |--------------------------------------------------------------------------
                */

                /** @var Payment|null $payment */
                $payment =
                    Payment::query()
                        ->where(
                            'transaction_id',
                            $lockedTransaction->id
                        )
                        ->lockForUpdate()
                        ->first();

                if (
                    ! $payment instanceof Payment
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_id' =>
                            'Data Payment transaksi belum tersedia.',
                    ]);
                }

                $lockedTransaction->setRelation(
                    'payment',
                    $payment
                );

                /*
                |--------------------------------------------------------------------------
                | VALIDATE PAYMENT METHOD
                |--------------------------------------------------------------------------
                */

                $paymentMethod =
                    $lockedTransaction->paymentMethod;

                if (
                    ! $paymentMethod instanceof PaymentMethod
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_id' =>
                            'Metode pembayaran transaksi belum tersedia.',
                    ]);
                }

                if (
                    ! $paymentMethod->is_active
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_id' =>
                            'Metode pembayaran sedang tidak aktif.',
                    ]);
                }

                if (
                    ! $paymentMethod->isMidtrans()
                ) {
                    throw ValidationException::withMessages([
                        'payment_method_id' =>
                            'Metode pembayaran '
                            .$paymentMethod->name
                            .' bukan metode Midtrans.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | RETURN EXISTING SNAP TOKEN
                |--------------------------------------------------------------------------
                |
                | Apabila customer mengirim ulang request karena jaringan lambat,
                | gunakan Snap Token yang sudah tersimpan.
                |
                */

                if (
                    $this->storedSnapToken(
                        $payment
                    ) !== null
                ) {
                    /** @var Transaction $freshTransaction */
                    $freshTransaction =
                        $lockedTransaction->fresh([
                            'user',
                            'game.category',
                            'product',
                            'payment',
                            'paymentMethod',
                            'logs',
                        ]);

                    return $freshTransaction;
                }

                /*
                |--------------------------------------------------------------------------
                | LOAD ACTIVE MIDTRANS CONFIGURATION
                |--------------------------------------------------------------------------
                */

                $integration =
                    $this
                        ->apiIntegrationService
                        ->getActiveMidtrans();

                /*
                |--------------------------------------------------------------------------
                | CONFIGURE MIDTRANS SDK
                |--------------------------------------------------------------------------
                */

                $this->configureSdk(
                    integration:
                        $integration,

                    idempotencyKey:
                        'snap-'
                        .$lockedTransaction->invoice_code,
                );

                /*
                |--------------------------------------------------------------------------
                | RESOLVE DIRECT SNAP CHANNEL
                |--------------------------------------------------------------------------
                |
                | Customer telah memilih metode pembayaran pada halaman website.
                |
                | Website hanya mengirim satu enabled_payments agar Snap tidak
                | menampilkan daftar metode pembayaran umum lagi.
                |
                */

                $enabledPayment =
                    $this->resolveEnabledPayment(
                        $paymentMethod
                    );

                /*
                |--------------------------------------------------------------------------
                | NORMALIZE GROSS AMOUNT
                |--------------------------------------------------------------------------
                */

                $grossAmount =
                    $this->normalizeGrossAmount(
                        (float) $lockedTransaction->total_price
                    );

                /*
                |--------------------------------------------------------------------------
                | BUILD SNAP PAYLOAD
                |--------------------------------------------------------------------------
                */

                $params = [
                    'transaction_details' => [
                        'order_id' =>
                            $lockedTransaction->invoice_code,

                        'gross_amount' =>
                            $grossAmount,
                    ],

                    /**
                     * Tepat satu channel pembayaran dikirim.
                     */
                    'enabled_payments' => [
                        $enabledPayment,
                    ],

                    'customer_details' => [
                        'first_name' =>
                            $this->customerName(
                                $lockedTransaction
                            ),

                        'email' =>
                            $lockedTransaction->customer_email,
                    ],

                    /**
                     * Satu item final digunakan agar jumlah item selalu sama
                     * dengan gross_amount setelah voucher dan biaya admin.
                     */
                    'item_details' => [
                        [
                            'id' =>
                                $lockedTransaction
                                    ->product
                                    ?->sku
                                ??
                                'TOPUP-'
                                .$lockedTransaction->product_id,

                            'price' =>
                                $grossAmount,

                            'quantity' =>
                                1,

                            'name' =>
                                Str::limit(
                                    'Top Up '
                                    .(
                                        $lockedTransaction
                                            ->game
                                            ?->name
                                        ??
                                        'Game'
                                    )
                                    .' - '
                                    .(
                                        $lockedTransaction
                                            ->product
                                            ?->name
                                        ??
                                        'Produk'
                                    ),
                                    50,
                                    ''
                                ),
                        ],
                    ],

                    /**
                     * Batas pembayaran Midtrans disamakan dengan invoice lokal.
                     */
                    'expiry' =>
                        $this->expiryPayload(
                            $lockedTransaction
                        ),

                    /**
                     * Setelah popup selesai, customer diarahkan ke status invoice.
                     */
                    'callbacks' => [
                        'finish' =>
                            $this->paymentStatusUrl(
                                $lockedTransaction
                            ),
                    ],

                    /**
                     * Custom field hanya digunakan untuk kebutuhan audit.
                     */
                    'custom_field1' =>
                        $lockedTransaction->invoice_code,

                    'custom_field2' =>
                        $paymentMethod->code,

                    'custom_field3' =>
                        $enabledPayment,
                ];

                /**
                 * Aktifkan transaksi aman untuk kartu kredit.
                 */
                if (
                    $enabledPayment === 'credit_card'
                ) {
                    $params['credit_card'] = [
                        'secure' =>
                            true,
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | CALL MIDTRANS SNAP API
                |--------------------------------------------------------------------------
                */

                $snapTransaction =
                    Snap::createTransaction(
                        $params
                    );

                $snapToken =
                    $this->normalizeRequiredString(
                        value:
                            $snapTransaction->token
                            ??
                            null,

                        errorMessage:
                            'Midtrans tidak mengembalikan Snap Token.',
                    );

                $paymentUrl =
                    $this->normalizeOptionalString(
                        $snapTransaction->redirect_url
                        ??
                        null
                    );

                /*
                |--------------------------------------------------------------------------
                | SAVE PAYMENT METADATA
                |--------------------------------------------------------------------------
                */

                $paymentMetadata =
                    $this->paymentMetadata(
                        $payment
                    );

                $existingMidtransMetadata =
                    is_array(
                        $paymentMetadata['midtrans']
                        ??
                        null
                    )
                        ? $paymentMetadata['midtrans']
                        : [];

                $paymentMetadata['midtrans'] =
                    array_merge(
                        $existingMidtransMetadata,
                        [
                            'snap_token' =>
                                $snapToken,

                            'payment_url' =>
                                $paymentUrl,

                            'enabled_payments' => [
                                $enabledPayment,
                            ],

                            'selected_payment_method_id' =>
                                $paymentMethod->id,

                            'selected_payment_method_code' =>
                                $paymentMethod->code,

                            'selected_provider_code' =>
                                $paymentMethod->provider_code,

                            'resolved_snap_channel' =>
                                $enabledPayment,

                            /**
                             * Credential rahasia tidak pernah disimpan
                             * ke metadata transaksi.
                             */
                            'api_integration_id' =>
                                $integration->id,

                            'environment' =>
                                $integration->environment,

                            'created_at' =>
                                now()->toIso8601String(),
                        ]
                    );

                $payment
                    ->forceFill([
                        'payment_url' =>
                            $paymentUrl,

                        'metadata_json' =>
                            $paymentMetadata,
                    ])
                    ->save();

                /**
                 * Simpan URL fallback pada transaksi utama.
                 */
                $lockedTransaction
                    ->forceFill([
                        'payment_url' =>
                            $paymentUrl,
                    ])
                    ->save();

                /*
                |--------------------------------------------------------------------------
                | CREATE TRANSACTION LOG
                |--------------------------------------------------------------------------
                */

                $lockedTransaction
                    ->logs()
                    ->create([
                        'event' =>
                            'midtrans_snap_created',

                        'from_status' =>
                            $lockedTransaction->status,

                        'to_status' =>
                            $lockedTransaction->status,

                        'message' =>
                            'Snap Token Midtrans berhasil dibuat untuk metode pembayaran '
                            .$paymentMethod->name
                            .'.',

                        'context_json' => [
                            'payment_method_id' =>
                                $paymentMethod->id,

                            'payment_method_code' =>
                                $paymentMethod->code,

                            'provider_code' =>
                                $paymentMethod->provider_code,

                            'enabled_payments' => [
                                $enabledPayment,
                            ],

                            'api_integration_id' =>
                                $integration->id,

                            'environment' =>
                                $integration->environment,

                            'snap_token_available' =>
                                true,

                            'payment_url_available' =>
                                $paymentUrl !== null,
                        ],
                    ]);

                /** @var Transaction $freshTransaction */
                $freshTransaction =
                    $lockedTransaction->fresh([
                        'user',
                        'game.category',
                        'product',
                        'payment',
                        'paymentMethod',
                        'logs',
                    ]);

                return $freshTransaction;
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SYNC MIDTRANS TRANSACTION STATUS
    |--------------------------------------------------------------------------
    */

    /**
     * Sinkronisasi status invoice lokal dengan status terbaru dari Midtrans.
     *
     * Method ini dipakai oleh:
     *
     * - Admin TransactionController
     * - SuperAdminTransactionController
     *
     * @throws ValidationException
     */
    public function syncTransactionStatus(
        Transaction $transaction
    ): Transaction {
        $transaction->load([
            'payment',
            'paymentMethod',
            'logs',
        ]);

        $payment = $transaction->payment;

        if (! $payment instanceof Payment) {
            throw ValidationException::withMessages([
                'midtrans' =>
                    'Data payment transaksi belum tersedia.',
            ]);
        }

        $paymentMethod = $transaction->paymentMethod;

        if (! $paymentMethod instanceof PaymentMethod) {
            throw ValidationException::withMessages([
                'midtrans' =>
                    'Metode pembayaran transaksi belum tersedia.',
            ]);
        }

        if (
            Str::lower(
                trim(
                    (string) $paymentMethod->provider
                )
            )
            !==
            'midtrans'
        ) {
            throw ValidationException::withMessages([
                'midtrans' =>
                    'Transaksi ini bukan transaksi Midtrans.',
            ]);
        }

        $integration =
            $this
                ->apiIntegrationService
                ->getActiveMidtrans();

        $this->configureSdk(
            integration:
                $integration,

            idempotencyKey:
                'status-'
                .$transaction->invoice_code,
        );

        $response =
            MidtransSdkTransaction::status(
                $transaction->invoice_code
            );

        $payload = json_decode(
            json_encode($response),
            true
        );

        if (! is_array($payload)) {
            throw ValidationException::withMessages([
                'midtrans' =>
                    'Response status Midtrans tidak valid.',
            ]);
        }

        $midtransStatus =
            Str::lower(
                trim(
                    (string) data_get(
                        $payload,
                        'transaction_status'
                    )
                )
            );

        $fraudStatus =
            Str::lower(
                trim(
                    (string) data_get(
                        $payload,
                        'fraud_status'
                    )
                )
            );

        if ($midtransStatus === '') {
            throw ValidationException::withMessages([
                'midtrans' =>
                    'Midtrans tidak mengembalikan transaction_status.',
            ]);
        }

        $oldStatus =
            $transaction->status;

        $newStatus =
            $this->resolveLocalTransactionStatusFromMidtrans(
                midtransStatus:
                    $midtransStatus,

                fraudStatus:
                    $fraudStatus,

                currentStatus:
                    $transaction->status,
            );

        $newPaymentStatus =
            $this->resolveLocalPaymentStatusFromMidtrans(
                midtransStatus:
                    $midtransStatus,

                fraudStatus:
                    $fraudStatus,
            );

        return DB::transaction(
            function () use (
                $transaction,
                $payment,
                $payload,
                $oldStatus,
                $newStatus,
                $newPaymentStatus,
                $midtransStatus,
                $fraudStatus
            ): Transaction {
                $paidAt =
                    $this->midtransPaidAt(
                        $payload
                    );

                $transactionPayload = [
                    'status' =>
                        $newStatus,
                ];

                if (
                    in_array(
                        $newStatus,
                        [
                            Transaction::STATUS_PAID,
                            Transaction::STATUS_PROCESSING,
                            Transaction::STATUS_SUCCESS,
                        ],
                        true
                    )
                    &&
                    ! $transaction->paid_at
                ) {
                    $transactionPayload['paid_at'] =
                        $paidAt
                        ??
                        now();
                }

                if (
                    $newStatus === Transaction::STATUS_SUCCESS
                    &&
                    ! $transaction->completed_at
                ) {
                    $transactionPayload['completed_at'] =
                        now();
                }

                $transaction->update(
                    $transactionPayload
                );

                $paymentMetadata =
                    is_array(
                        $payment->metadata_json
                    )
                        ? $payment->metadata_json
                        : [];

                $paymentMetadata['midtrans_status_sync'] = [
                    'synced_at' =>
                        now()->toIso8601String(),

                    'transaction_status' =>
                        $midtransStatus,

                    'fraud_status' =>
                        $fraudStatus,

                    'response' =>
                        $payload,
                ];

                $paymentPayload = [
                    'status' =>
                        $newPaymentStatus,

                    'provider_reference' =>
                        data_get(
                            $payload,
                            'order_id',
                            $payment->provider_reference
                        ),

                    'provider_transaction_id' =>
                        data_get(
                            $payload,
                            'transaction_id',
                            $payment->provider_transaction_id
                        ),

                    'metadata_json' =>
                        $paymentMetadata,
                ];

                if (
                    $newPaymentStatus === Payment::STATUS_PAID
                    &&
                    ! $payment->paid_at
                ) {
                    $paymentPayload['paid_at'] =
                        $paidAt
                        ??
                        now();
                }

                $payment->update(
                    $paymentPayload
                );

                $transaction
                    ->logs()
                    ->create([
                        'event' =>
                            'midtrans_status_synced',

                        'from_status' =>
                            $oldStatus,

                        'to_status' =>
                            $newStatus,

                        'message' =>
                            'Status transaksi disinkronkan dari Midtrans. Midtrans status: '
                            .$midtransStatus
                            .(
                                $fraudStatus !== ''
                                    ? ', fraud status: '.$fraudStatus
                                    : ''
                            )
                            .'.',

                        'context_json' => [
                            'source' =>
                                'midtrans_status_api',

                            'midtrans_status' =>
                                $midtransStatus,

                            'fraud_status' =>
                                $fraudStatus,

                            'response' =>
                                $payload,
                        ],
                    ]);

                return $transaction->fresh([
                    'user',
                    'game.category',
                    'product',
                    'payment',
                    'paymentMethod',
                    'logs',
                ]);
            }
        );
    }

    /**
     * Memverifikasi signature webhook Midtrans.
     *
     * Rumus:
     *
     * SHA512(
     *     order_id
     *     + status_code
     *     + gross_amount
     *     + server_key
     * )
     *
     * @param array<string, mixed> $payload
     */
    public function verifySignature(
        array $payload
    ): bool {
        $orderId =
            trim(
                (string) (
                    $payload['order_id']
                    ??
                    ''
                )
            );

        $statusCode =
            trim(
                (string) (
                    $payload['status_code']
                    ??
                    ''
                )
            );

        $grossAmount =
            trim(
                (string) (
                    $payload['gross_amount']
                    ??
                    ''
                )
            );

        $signatureKey =
            trim(
                (string) (
                    $payload['signature_key']
                    ??
                    ''
                )
            );

        if (
            $orderId === ''
            ||
            $statusCode === ''
            ||
            $grossAmount === ''
            ||
            $signatureKey === ''
        ) {
            return false;
        }

        $serverKey =
            $this->webhookServerKey();

        if (
            $serverKey === null
        ) {
            return false;
        }

        $expectedSignature =
            hash(
                'sha512',
                $orderId
                .$statusCode
                .$grossAmount
                .$serverKey
            );

        return hash_equals(
            $expectedSignature,
            $signatureKey
        );
    }

    /**
     * Menyiapkan konfigurasi Snap JS yang aman untuk Blade.
     *
     * Hanya Client Key yang boleh dikirim menuju browser.
     *
     * @return array{
     *     is_available: bool,
     *     environment: string|null,
     *     client_key: string|null,
     *     snap_script_url: string|null,
     *     error: string|null
     * }
     */
    public function frontendConfig(): array
    {
        return $this
            ->apiIntegrationService
            ->getMidtransFrontendConfig();
    }

    /**
     * Mengambil Client Key Midtrans aktif.
     *
     * @throws ValidationException
     */
    public function clientKey(): string
    {
        $integration =
            $this
                ->apiIntegrationService
                ->getActiveMidtrans();

        return $this->normalizeRequiredString(
            value:
                $integration->midtransClientKey(),

            errorMessage:
                'Midtrans Client Key belum diatur melalui panel super admin.',
        );
    }

    /**
     * Mengambil URL Snap JS sesuai environment Midtrans.
     *
     * @throws ValidationException
     */
    public function snapScriptUrl(): string
    {
        $integration =
            $this
                ->apiIntegrationService
                ->getActiveMidtrans();

        return $this->normalizeRequiredString(
            value:
                $integration->midtransSnapScriptUrl(),

            errorMessage:
                'URL Snap JS Midtrans belum tersedia.',
        );
    }

    /**
     * Memeriksa apakah Midtrans memakai mode production.
     *
     * @throws ValidationException
     */
    public function isProduction(): bool
    {
        return $this
            ->apiIntegrationService
            ->getActiveMidtrans()
            ->isProduction();
    }

    /**
     * Mengatur SDK resmi Midtrans memakai credential database.
     */
    private function configureSdk(
        ApiIntegration $integration,
        string $idempotencyKey
    ): void {
        Config::$serverKey =
            $this->normalizeRequiredString(
                value:
                    $integration->midtransServerKey(),

                errorMessage:
                    'Midtrans Server Key belum diatur melalui panel super admin.',
            );

        Config::$isProduction =
            $integration->isProduction();

        /**
         * Membersihkan parameter sebelum dikirim.
         */
        Config::$isSanitized =
            true;

        /**
         * Mengaktifkan 3DS untuk kartu kredit.
         */
        Config::$is3ds =
            true;

        /**
         * Beberapa versi SDK Midtrans mendukung idempotency key.
         *
         * property_exists() menjaga kompatibilitas apabila package
         * yang digunakan belum menyediakan property tersebut.
         */
        if (
            property_exists(
                Config::class,
                'paymentIdempotencyKey'
            )
        ) {
            Config::$paymentIdempotencyKey =
                $idempotencyKey;
        }
    }

    /**
     * Mengubah provider_code database menjadi channel Snap spesifik.
     *
     * @throws ValidationException
     */
    private function resolveEnabledPayment(
        PaymentMethod $paymentMethod
    ): string {
        $providerCode =
            MidtransSnapChannel::normalize(
                $paymentMethod->provider_code
            );

        if (
            $providerCode === ''
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Provider code untuk metode pembayaran '
                    .$paymentMethod->name
                    .' belum diatur.',
            ]);
        }

        /**
         * Alias generik ditolak karena dapat menampilkan beberapa
         * pilihan lagi pada popup Snap.
         */
        if (
            MidtransSnapChannel::isGeneric(
                $providerCode
            )
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Provider code '
                    .$providerCode
                    .' masih terlalu umum. Pilih channel spesifik seperti bca_va, bni_va, atau indomaret.',
            ]);
        }

        $resolvedChannel =
            MidtransSnapChannel::resolve(
                $providerCode
            );

        if (
            $resolvedChannel === null
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Provider code '
                    .$providerCode
                    .' belum didukung oleh konfigurasi Snap IBAYSTORE.',
            ]);
        }

        return $resolvedChannel;
    }

    /**
     * Mengambil Snap Token lama dari metadata Payment.
     */
    private function storedSnapToken(
        Payment $payment
    ): ?string {
        return $this->normalizeOptionalString(
            data_get(
                $this->paymentMetadata(
                    $payment
                ),
                'midtrans.snap_token'
            )
        );
    }

    /**
     * Mengambil metadata payment secara aman.
     *
     * @return array<string, mixed>
     */
    private function paymentMetadata(
        Payment $payment
    ): array {
        return is_array(
            $payment->metadata_json
        )
            ? $payment->metadata_json
            : [];
    }

    /**
     * Mengambil Server Key untuk verifikasi webhook.
     *
     * Berbeda dengan pembuatan Snap Token, webhook tetap perlu
     * menerima notifikasi untuk invoice lama meskipun integrasi
     * sedang dinonaktifkan sementara oleh super admin.
     */
    private function webhookServerKey(): ?string
    {
        $integration =
            $this
                ->apiIntegrationService
                ->findByService(
                    ApiIntegration::SERVICE_MIDTRANS
                );

        if (
            ! $integration
        ) {
            return null;
        }

        return $this->normalizeOptionalString(
            $integration->midtransServerKey()
        );
    }

    /**
     * Batas pembayaran Midtrans mengikuti expires_at invoice lokal.
     *
     * @return array{
     *     start_time: string,
     *     unit: string,
     *     duration: int
     * }
     */
    private function expiryPayload(
        Transaction $transaction
    ): array {
        $now =
            now()
                ->timezone(
                    'Asia/Jakarta'
                );

        $expiresAt =
            $transaction
                ->expires_at
                ?->copy()
                ->timezone(
                    'Asia/Jakarta'
                )
            ??
            $now
                ->copy()
                ->addHours(
                    24
                );

        $durationInMinutes =
            max(
                1,
                (int) ceil(
                    $now->diffInSeconds(
                        $expiresAt
                    )
                    /
                    60
                )
            );

        return [
            'start_time' =>
                $now->format(
                    'Y-m-d H:i:s O'
                ),

            'unit' =>
                'minutes',

            'duration' =>
                $durationInMinutes,
        ];
    }

    /**
     * Membuat URL status transaksi dengan guest token.
     */
    private function paymentStatusUrl(
        Transaction $transaction
    ): string {
        if (
            ! Route::has(
                'payment.status'
            )
        ) {
            throw ValidationException::withMessages([
                'payment_status' =>
                    'Route halaman status pembayaran belum tersedia.',
            ]);
        }

        return route(
            'payment.status',
            [
                'invoice' =>
                    $transaction->invoice_code,

                'token' =>
                    $transaction->guest_token,
            ]
        );
    }

    /**
     * Menentukan nama customer pada payload Midtrans.
     */
    private function customerName(
        Transaction $transaction
    ): string {
        $name =
            trim(
                (string) (
                    $transaction
                        ->user
                        ?->name
                    ??
                    ''
                )
            );

        if (
            $name === ''
        ) {
            return 'Guest Customer';
        }

        return Str::limit(
            $name,
            50,
            ''
        );
    }

    /**
     * Midtrans menerima gross_amount dalam bentuk integer rupiah.
     *
     * @throws ValidationException
     */
    private function normalizeGrossAmount(
        float $amount
    ): int {
        $grossAmount =
            (int) round(
                $amount
            );

        if (
            $grossAmount <= 0
        ) {
            throw ValidationException::withMessages([
                'payment_method_id' =>
                    'Nominal pembayaran Midtrans tidak valid.',
            ]);
        }

        return $grossAmount;
    }

    /**
     * Mengubah status Midtrans menjadi status transaksi lokal.
     */
    private function resolveLocalTransactionStatusFromMidtrans(
        string $midtransStatus,
        string $fraudStatus,
        string $currentStatus
    ): string {
        return match ($midtransStatus) {
            'capture' =>
                $fraudStatus === 'challenge'
                    ? Transaction::STATUS_PENDING
                    : $this->keepAdvancedPaidStatus(
                        $currentStatus
                    ),

            'settlement' =>
                $this->keepAdvancedPaidStatus(
                    $currentStatus
                ),

            'pending' =>
                in_array(
                    $currentStatus,
                    [
                        Transaction::STATUS_PAID,
                        Transaction::STATUS_PROCESSING,
                        Transaction::STATUS_SUCCESS,
                    ],
                    true
                )
                    ? $currentStatus
                    : Transaction::STATUS_PENDING,

            'deny',
            'failure' =>
                Transaction::STATUS_FAILED,

            'cancel' =>
                Transaction::STATUS_CANCELLED,

            'expire' =>
                Transaction::STATUS_EXPIRED,

            'refund',
            'partial_refund' =>
                Transaction::STATUS_REFUNDED,

            'authorize' =>
                $this->keepAdvancedPaidStatus(
                    $currentStatus
                ),

            default =>
                $currentStatus,
        };
    }

    /**
     * Mengubah status Midtrans menjadi status payment lokal.
     */
    private function resolveLocalPaymentStatusFromMidtrans(
        string $midtransStatus,
        string $fraudStatus
    ): string {
        return match ($midtransStatus) {
            'capture' =>
                $fraudStatus === 'challenge'
                    ? Payment::STATUS_PENDING
                    : Payment::STATUS_PAID,

            'settlement',
            'authorize' =>
                Payment::STATUS_PAID,

            'pending' =>
                Payment::STATUS_PENDING,

            'deny',
            'failure' =>
                Payment::STATUS_FAILED,

            'cancel' =>
                Payment::STATUS_CANCELLED,

            'expire' =>
                Payment::STATUS_EXPIRED,

            'refund',
            'partial_refund' =>
                Payment::STATUS_REFUNDED,

            default =>
                Payment::STATUS_PENDING,
        };
    }

    /**
     * Jika transaksi lokal sudah processing atau success,
     * jangan diturunkan lagi menjadi paid saat sync Midtrans.
     */
    private function keepAdvancedPaidStatus(
        string $currentStatus
    ): string {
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

        return Transaction::STATUS_PAID;
    }

    /**
     * Mengambil waktu pembayaran dari response Midtrans.
     */
    private function midtransPaidAt(
        array $payload
    ): ?Carbon {
        $paidAt =
            data_get(
                $payload,
                'settlement_time'
            )
            ?:
            data_get(
                $payload,
                'transaction_time'
            );

        if (
            blank(
                $paidAt
            )
        ) {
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

    /**
     * Menormalkan string wajib.
     *
     * @throws ValidationException
     */
    private function normalizeRequiredString(
        mixed $value,
        string $errorMessage
    ): string {
        $normalizedValue =
            trim(
                (string) $value
            );

        if (
            $normalizedValue === ''
        ) {
            throw ValidationException::withMessages([
                'midtrans' =>
                    $errorMessage,
            ]);
        }

        return $normalizedValue;
    }

    /**
     * Menormalkan string opsional.
     */
    private function normalizeOptionalString(
        mixed $value
    ): ?string {
        $normalizedValue =
            trim(
                (string) $value
            );

        return $normalizedValue !== ''
            ? $normalizedValue
            : null;
    }
}
