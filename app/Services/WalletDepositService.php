<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletDeposit;
use App\Models\WalletTransaction;
use App\Notifications\SystemMessageNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class WalletDepositService
{
    /*
    |--------------------------------------------------------------------------
    | DEPOSIT LIMITS
    |--------------------------------------------------------------------------
    */

    /**
     * Nominal deposit minimum.
     */
    public const MINIMUM_AMOUNT = 10000;

    /**
     * Nominal deposit maksimum untuk satu invoice.
     *
     * Batas ini dapat dipindahkan ke system settings pada tahap
     * pengembangan lanjutan.
     */
    public const MAXIMUM_AMOUNT = 10000000;

    /**
     * Masa berlaku invoice deposit dalam jam.
     */
    public const INVOICE_EXPIRY_HOURS = 24;

    /**
     * Service Midtrans dan wallet di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly WalletDepositMidtransService $midtransService,
        private readonly WalletService $walletService,
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE DEPOSIT
    |--------------------------------------------------------------------------
    */

    /**
     * Membuat invoice deposit wallet dan meminta Snap Token Midtrans.
     *
     * @throws Throwable
     */
    public function createDeposit(
        User $user,
        float $amount
    ): WalletDeposit {
        $normalizedAmount =
            $this->validateAmount(
                $amount
            );

        /**
         * Buat invoice lokal terlebih dahulu.
         *
         * Status awal selalu pending karena saldo belum boleh masuk
         * sebelum webhook Midtrans berhasil diverifikasi.
         */
        $walletDeposit = WalletDeposit::query()
            ->create([
                'invoice_code' =>
                    $this->generateInvoiceCode(),

                'user_id' =>
                    $user->id,

                'status' =>
                    WalletDeposit::STATUS_PENDING,

                'amount' =>
                    $normalizedAmount,

                'expires_at' =>
                    now()->addHours(
                        self::INVOICE_EXPIRY_HOURS
                    ),

                'metadata' => [
                    /**
                     * Flag digunakan agar notifikasi webhook tidak
                     * dibuat berulang kali untuk status yang sama.
                     */
                    'notification_flags' =>
                        [],

                    'created_from' =>
                        'customer_dashboard',
                ],
            ]);

        try {
            /**
             * Muat relasi customer sebelum membuat payload Midtrans.
             */
            $walletDeposit->load(
                'user'
            );

            $snap =
                $this->midtransService
                    ->createSnapTransaction(
                        $walletDeposit
                    );

            $walletDeposit->forceFill([
                'snap_token' =>
                    $snap['snap_token'],

                'payment_url' =>
                    $snap['payment_url'],
            ])->save();

            return $walletDeposit
                ->refresh();
        } catch (
            Throwable $exception
        ) {
            /**
             * Simpan error gateway agar administrator dapat
             * memeriksa masalah koneksi atau konfigurasi API.
             */
            $walletDeposit->forceFill([
                'status' =>
                    WalletDeposit::STATUS_FAILED,

                'metadata' =>
                    array_merge(
                        $this->metadata(
                            $walletDeposit
                        ),
                        [
                            'gateway_error' =>
                                $exception
                                    ->getMessage(),
                        ]
                    ),
            ])->save();

            throw $exception;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MIDTRANS WEBHOOK
    |--------------------------------------------------------------------------
    */

    /**
     * Memproses webhook deposit wallet dari Midtrans.
     *
     * Signature webhook wajib diverifikasi oleh controller sebelum
     * method ini dipanggil.
     *
     * Method dibuat idempotent:
     *
     * - saldo tidak dapat bertambah dua kali
     * - mutasi wallet tidak dapat dibuat dua kali
     * - notifikasi status tidak dapat terkirim dua kali
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function processNotification(
        array $payload
    ): WalletDeposit {
        return DB::transaction(
            function () use (
                $payload
            ): WalletDeposit {
                $invoiceCode = trim(
                    (string) (
                        $payload['order_id']
                        ?? ''
                    )
                );

                if (
                    $invoiceCode
                    ===
                    ''
                ) {
                    throw ValidationException::withMessages([
                        'wallet_deposit' =>
                            'Order ID Midtrans tidak tersedia.',
                    ]);
                }

                /**
                 * Lock invoice agar dua webhook bersamaan tidak dapat
                 * memproses saldo customer secara paralel.
                 *
                 * @var WalletDeposit $walletDeposit
                 */
                $walletDeposit =
                    WalletDeposit::query()
                        ->where(
                            'invoice_code',
                            $invoiceCode
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                $grossAmount = (float) (
                    $payload['gross_amount']
                    ?? 0
                );

                /**
                 * Nominal webhook harus sama dengan invoice lokal.
                 *
                 * Jangan pernah percaya nominal yang berasal dari
                 * browser customer.
                 */
                if (
                    abs(
                        $grossAmount
                        -
                        (float) $walletDeposit
                            ->amount
                    )
                    >
                    0.01
                ) {
                    throw ValidationException::withMessages([
                        'wallet_deposit' =>
                            'Nominal webhook Midtrans tidak sesuai dengan invoice deposit.',
                    ]);
                }

                $transactionStatus = trim(
                    (string) (
                        $payload['transaction_status']
                        ?? ''
                    )
                );

                $fraudStatus = trim(
                    (string) (
                        $payload['fraud_status']
                        ?? ''
                    )
                );

                /**
                 * Simpan informasi gateway terbaru.
                 *
                 * signature_key tidak disimpan ke metadata karena
                 * tidak diperlukan setelah request diverifikasi.
                 */
                $walletDeposit->forceFill([
                    'midtrans_transaction_id' =>
                        $payload['transaction_id']
                        ?? $walletDeposit
                            ->midtrans_transaction_id,

                    'payment_type' =>
                        $payload['payment_type']
                        ?? $walletDeposit
                            ->payment_type,

                    'metadata' =>
                        array_merge(
                            $this->metadata(
                                $walletDeposit
                            ),
                            [
                                'last_midtrans_notification' =>
                                    $this->sanitizePayload(
                                        $payload
                                    ),
                            ]
                        ),
                ])->save();

                /**
                 * settlement berarti pembayaran berhasil.
                 */
                if (
                    $transactionStatus
                    ===
                    'settlement'
                ) {
                    return $this->creditDeposit(
                        $walletDeposit
                    );
                }

                /**
                 * capture dengan fraud_status accept digunakan untuk
                 * pembayaran kartu kredit yang berhasil.
                 */
                if (
                    $transactionStatus
                    ===
                    'capture'
                    &&
                    $fraudStatus
                    ===
                    'accept'
                ) {
                    return $this->creditDeposit(
                        $walletDeposit
                    );
                }

                /**
                 * Pembayaran masih menunggu customer.
                 */
                if (
                    $transactionStatus
                    ===
                    'pending'
                ) {
                    return $this->markStatus(
                        walletDeposit:
                            $walletDeposit,

                        status:
                            WalletDeposit::STATUS_PENDING,
                    );
                }

                /**
                 * Invoice melewati batas pembayaran.
                 */
                if (
                    $transactionStatus
                    ===
                    'expire'
                ) {
                    return $this->markStatus(
                        walletDeposit:
                            $walletDeposit,

                        status:
                            WalletDeposit::STATUS_EXPIRED,
                    );
                }

                /**
                 * Customer atau gateway membatalkan pembayaran.
                 */
                if (
                    $transactionStatus
                    ===
                    'cancel'
                ) {
                    return $this->markStatus(
                        walletDeposit:
                            $walletDeposit,

                        status:
                            WalletDeposit::STATUS_CANCELLED,
                    );
                }

                /**
                 * Pembayaran ditolak atau gagal.
                 */
                if (
                    in_array(
                        $transactionStatus,
                        [
                            'deny',
                            'failure',
                        ],
                        true
                    )
                ) {
                    return $this->markStatus(
                        walletDeposit:
                            $walletDeposit,

                        status:
                            WalletDeposit::STATUS_FAILED,
                    );
                }

                /**
                 * Refund hanya dicatat dan dinotifikasikan.
                 *
                 * Saldo customer tidak langsung dikurangi karena saldo
                 * mungkin sudah digunakan untuk checkout lain.
                 *
                 * Penanganan refund membutuhkan audit administrator.
                 */
                if (
                    in_array(
                        $transactionStatus,
                        [
                            'refund',
                            'partial_refund',
                        ],
                        true
                    )
                ) {
                    return $this->markStatus(
                        walletDeposit:
                            $walletDeposit,

                        status:
                            WalletDeposit::STATUS_REFUNDED,
                    );
                }

                /**
                 * Status Midtrans yang belum didukung tetap disimpan
                 * pada metadata tanpa mengubah saldo.
                 */
                return $walletDeposit
                    ->refresh();
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREDIT WALLET
    |--------------------------------------------------------------------------
    */

    /**
     * Menambahkan saldo customer setelah pembayaran berhasil.
     *
     * Proteksi idempotency:
     *
     * - lockForUpdate pada invoice
     * - credited_at wajib masih null
     * - wallet_transaction_id wajib masih null
     * - satu invoice hanya menghasilkan satu WalletTransaction
     *
     * @throws Throwable
     */
    private function creditDeposit(
        WalletDeposit $walletDeposit
    ): WalletDeposit {
        /**
         * Refund tidak boleh berubah kembali menjadi paid apabila
         * webhook settlement lama dikirim ulang oleh gateway.
         */
        if (
            $walletDeposit->status
            ===
            WalletDeposit::STATUS_REFUNDED
        ) {
            return $walletDeposit
                ->refresh();
        }

        /**
         * Webhook settlement dapat dikirim lebih dari satu kali.
         *
         * Jika saldo sudah pernah ditambahkan, jangan membuat mutasi
         * baru dan jangan menambahkan saldo kembali.
         */
        if (
            $walletDeposit
                ->hasBeenCredited()
            ||
            $walletDeposit
                ->wallet_transaction_id
            !==
            null
        ) {
            /**
             * Pastikan notifikasi paid tersedia satu kali.
             *
             * Berguna jika saldo sudah masuk tetapi proses notifikasi
             * sebelumnya belum sempat selesai.
             */
            $this->sendNotificationOnce(
                walletDeposit:
                    $walletDeposit,

                status:
                    WalletDeposit::STATUS_PAID,
            );

            return $walletDeposit
                ->refresh();
        }

        /** @var User $user */
        $user = User::query()
            ->findOrFail(
                $walletDeposit
                    ->user_id
            );

        /**
         * WalletService sudah menggunakan lockForUpdate() terhadap
         * row user sehingga saldo aman ketika beberapa transaksi
         * berjalan dalam waktu berdekatan.
         */
        $walletTransaction =
            $this->walletService
                ->credit(
                    user:
                        $user,

                    amount:
                        (float) $walletDeposit
                            ->amount,

                    description:
                        'Deposit saldo wallet melalui Midtrans dengan invoice '
                        .$walletDeposit
                            ->invoice_code
                        .'.',

                    referenceType:
                        'wallet_deposit',

                    referenceId:
                        $walletDeposit
                            ->invoice_code,

                    metadata: [
                        'wallet_deposit_id' =>
                            $walletDeposit
                                ->id,

                        'invoice_code' =>
                            $walletDeposit
                                ->invoice_code,

                        'payment_type' =>
                            $walletDeposit
                                ->payment_type,

                        'midtrans_transaction_id' =>
                            $walletDeposit
                                ->midtrans_transaction_id,
                    ],
                );

        $walletDeposit->forceFill([
            'wallet_transaction_id' =>
                $walletTransaction
                    ->id,

            'status' =>
                WalletDeposit::STATUS_PAID,

            'paid_at' =>
                $walletDeposit
                    ->paid_at
                ??
                now(),

            /**
             * Field ini menjadi indikator bahwa saldo sudah masuk.
             */
            'credited_at' =>
                now(),
        ])->save();

        $this->sendNotificationOnce(
            walletDeposit:
                $walletDeposit,

            status:
                WalletDeposit::STATUS_PAID,
        );

        return $walletDeposit
            ->refresh();
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS TRANSITION
    |--------------------------------------------------------------------------
    */

    /**
     * Memperbarui status invoice deposit.
     *
     * Setelah saldo berhasil masuk, webhook lama seperti pending,
     * expired, cancelled, atau failed tidak boleh menurunkan status.
     *
     * Refund tetap disimpan untuk kebutuhan audit admin.
     */
    private function markStatus(
        WalletDeposit $walletDeposit,
        string $status
    ): WalletDeposit {
        /**
         * Invoice yang sudah dikreditkan tidak boleh kembali menjadi
         * pending, expired, cancelled, atau failed akibat webhook lama.
         */
        if (
            $walletDeposit
                ->hasBeenCredited()
            &&
            $status
            !==
            WalletDeposit::STATUS_REFUNDED
        ) {
            return $walletDeposit
                ->refresh();
        }

        /**
         * Jika status tidak berubah, jangan membuat proses tambahan.
         *
         * sendNotificationOnce tetap aman dipanggil untuk memastikan
         * notifikasi lama yang belum tersimpan dapat dibuat satu kali.
         */
        $walletDeposit->forceFill([
            'status' =>
                $status,
        ])->save();

        /**
         * Pending tidak perlu menghasilkan notifikasi karena customer
         * masih berada pada proses pembayaran.
         */
        if (
            $status
            !==
            WalletDeposit::STATUS_PENDING
        ) {
            $this->sendNotificationOnce(
                walletDeposit:
                    $walletDeposit,

                status:
                    $status,
            );
        }

        return $walletDeposit
            ->refresh();
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Mengirim notifikasi maksimal satu kali untuk setiap status.
     */
    private function sendNotificationOnce(
        WalletDeposit $walletDeposit,
        string $status
    ): void {
        if (
            $this->hasNotificationFlag(
                walletDeposit:
                    $walletDeposit,

                status:
                    $status,
            )
        ) {
            return;
        }

        $notification =
            $this->notificationPayload(
                walletDeposit:
                    $walletDeposit,

                status:
                    $status,
            );

        /**
         * Status pending tidak memiliki payload notifikasi.
         */
        if (
            $notification
            ===
            null
        ) {
            return;
        }

        $walletDeposit->loadMissing(
            'user'
        );

        /**
         * Invoice tetap diproses walaupun user tidak ditemukan pada
         * lingkungan development.
         */
        if (! $walletDeposit->user) {
            return;
        }

        $walletDeposit
            ->user
            ->notify(
                new SystemMessageNotification(
                    title:
                        $notification[
                            'title'
                        ],

                    message:
                        $notification[
                            'message'
                        ],

                    notificationType:
                        $notification[
                            'notification_type'
                        ],

                    actionUrl:
                        $notification[
                            'action_url'
                        ],

                    actionLabel:
                        $notification[
                            'action_label'
                        ],

                    icon:
                        $notification[
                            'icon'
                        ],
                )
            );

        $this->addNotificationFlag(
            walletDeposit:
                $walletDeposit,

            status:
                $status,
        );
    }

    /**
     * Menyusun isi notifikasi berdasarkan status invoice.
     *
     * @return array{
     *     title: string,
     *     message: string,
     *     notification_type: string,
     *     action_url: string,
     *     action_label: string,
     *     icon: string
     * }|null
     */
    private function notificationPayload(
        WalletDeposit $walletDeposit,
        string $status
    ): ?array {
        return match ($status) {
            WalletDeposit::STATUS_PAID => [
                'title' =>
                    'Deposit Wallet Berhasil',

                'message' =>
                    'Deposit saldo sebesar '
                    .$walletDeposit
                        ->amountLabel()
                    .' dengan invoice '
                    .$walletDeposit
                        ->invoice_code
                    .' berhasil diterima dan telah ditambahkan ke wallet Anda.',

                'notification_type' =>
                    'success',

                'action_url' =>
                    route(
                        'dashboard.wallet'
                    ),

                'action_label' =>
                    'Lihat Saldo Wallet',

                'icon' =>
                    '💰',
            ],

            WalletDeposit::STATUS_EXPIRED => [
                'title' =>
                    'Invoice Deposit Kedaluwarsa',

                'message' =>
                    'Invoice deposit '
                    .$walletDeposit
                        ->invoice_code
                    .' sebesar '
                    .$walletDeposit
                        ->amountLabel()
                    .' telah melewati batas pembayaran. Buat invoice baru jika Anda masih ingin menambah saldo.',

                'notification_type' =>
                    'warning',

                'action_url' =>
                    route(
                        'dashboard.wallet'
                    ),

                'action_label' =>
                    'Buka Wallet',

                'icon' =>
                    '⌛',
            ],

            WalletDeposit::STATUS_CANCELLED => [
                'title' =>
                    'Deposit Wallet Dibatalkan',

                'message' =>
                    'Pembayaran invoice deposit '
                    .$walletDeposit
                        ->invoice_code
                    .' telah dibatalkan.',

                'notification_type' =>
                    'warning',

                'action_url' =>
                    route(
                        'dashboard.wallet'
                    ),

                'action_label' =>
                    'Buka Wallet',

                'icon' =>
                    '🚫',
            ],

            WalletDeposit::STATUS_FAILED => [
                'title' =>
                    'Deposit Wallet Gagal',

                'message' =>
                    'Pembayaran invoice deposit '
                    .$walletDeposit
                        ->invoice_code
                    .' gagal diproses. Silakan membuat invoice baru atau mencoba metode pembayaran lain.',

                'notification_type' =>
                    'error',

                'action_url' =>
                    route(
                        'dashboard.wallet'
                    ),

                'action_label' =>
                    'Coba Deposit Lagi',

                'icon' =>
                    '❌',
            ],

            WalletDeposit::STATUS_REFUNDED => [
                'title' =>
                    'Refund Deposit Wallet Terdeteksi',

                'message' =>
                    'Dana invoice deposit '
                    .$walletDeposit
                        ->invoice_code
                    .' ditandai sebagai refund. Tim administrator akan meninjau mutasi saldo wallet Anda.',

                'notification_type' =>
                    'info',

                'action_url' =>
                    route(
                        'dashboard.wallet'
                    ),

                'action_label' =>
                    'Lihat Wallet',

                'icon' =>
                    '💸',
            ],

            default =>
                null,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION FLAGS
    |--------------------------------------------------------------------------
    */

    /**
     * Memeriksa apakah notifikasi status sudah pernah dikirim.
     */
    private function hasNotificationFlag(
        WalletDeposit $walletDeposit,
        string $status
    ): bool {
        return in_array(
            $status,
            $this->notificationFlags(
                $walletDeposit
            ),
            true
        );
    }

    /**
     * Menambahkan flag notifikasi pada metadata invoice.
     */
    private function addNotificationFlag(
        WalletDeposit $walletDeposit,
        string $status
    ): void {
        $metadata =
            $this->metadata(
                $walletDeposit
            );

        $notificationFlags =
            $this->notificationFlags(
                $walletDeposit
            );

        $notificationFlags[] =
            $status;

        $metadata['notification_flags'] =
            array_values(
                array_unique(
                    $notificationFlags
                )
            );

        $walletDeposit->forceFill([
            'metadata' =>
                $metadata,
        ])->save();
    }

    /**
     * Mengambil metadata secara aman.
     *
     * @return array<string, mixed>
     */
    private function metadata(
        WalletDeposit $walletDeposit
    ): array {
        return is_array(
            $walletDeposit
                ->metadata
        )
            ? $walletDeposit
                ->metadata
            : [];
    }

    /**
     * Mengambil daftar notification flag secara aman.
     *
     * @return array<int, string>
     */
    private function notificationFlags(
        WalletDeposit $walletDeposit
    ): array {
        $metadata =
            $this->metadata(
                $walletDeposit
            );

        $notificationFlags =
            $metadata[
                'notification_flags'
            ]
            ??
            [];

        if (
            ! is_array(
                $notificationFlags
            )
        ) {
            return [];
        }

        return array_values(
            array_filter(
                $notificationFlags,
                fn (
                    mixed $status
                ): bool =>
                    is_string(
                        $status
                    )
                    &&
                    $status
                    !==
                    ''
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION AND HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Memvalidasi nominal deposit.
     *
     * @throws ValidationException
     */
    private function validateAmount(
        float $amount
    ): float {
        /**
         * Pembayaran Midtrans menggunakan nominal rupiah bulat.
         */
        $normalizedAmount =
            round(
                $amount
            );

        if (
            $normalizedAmount
            <
            self::MINIMUM_AMOUNT
        ) {
            throw ValidationException::withMessages([
                'amount' =>
                    'Minimal deposit wallet adalah Rp '
                    .number_format(
                        self::MINIMUM_AMOUNT,
                        0,
                        ',',
                        '.'
                    )
                    .'.',
            ]);
        }

        if (
            $normalizedAmount
            >
            self::MAXIMUM_AMOUNT
        ) {
            throw ValidationException::withMessages([
                'amount' =>
                    'Maksimal deposit wallet untuk satu invoice adalah Rp '
                    .number_format(
                        self::MAXIMUM_AMOUNT,
                        0,
                        ',',
                        '.'
                    )
                    .'.',
            ]);
        }

        return (float) $normalizedAmount;
    }

    /**
     * Membuat kode invoice deposit unik.
     */
    private function generateInvoiceCode(): string
    {
        do {
            $invoiceCode =
                'DEP-'
                .now()->format(
                    'Ymd-His'
                )
                .'-'
                .strtoupper(
                    str()->random(
                        6
                    )
                );
        } while (
            WalletDeposit::query()
                ->where(
                    'invoice_code',
                    $invoiceCode
                )
                ->exists()
        );

        return $invoiceCode;
    }

    /**
     * Menghapus field signature dari payload sebelum disimpan.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function sanitizePayload(
        array $payload
    ): array {
        unset(
            $payload[
                'signature_key'
            ]
        );

        return $payload;
    }
}
