<?php

namespace App\Services;

use App\Models\MembershipOrder;
use App\Models\MembershipPlan;
use App\Models\User;
use App\Notifications\SystemMessageNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class MembershipService
{
    /**
     * Gateway Midtrans di-inject otomatis.
     */
    public function __construct(
        private readonly MembershipMidtransService $midtransService,
    ) {
    }

    /**
     * Membuat invoice membership dan meminta Snap Token.
     *
     * @throws Throwable
     */
    public function createOrder(
        User $user,
        MembershipPlan $plan
    ): MembershipOrder {
        abort_unless(
            $plan->is_active,
            404
        );

        $order = MembershipOrder::query()
            ->create([
                'invoice_code' =>
                    $this->generateInvoiceCode(),

                'user_id' =>
                    $user->id,

                'membership_plan_id' =>
                    $plan->id,

                'status' =>
                    MembershipOrder::STATUS_PENDING,

                'amount' =>
                    $plan->price,

                /**
                 * Snap Token Midtrans berlaku selama 24 jam.
                 */
                'expires_at' =>
                    now()->addHours(
                        24
                    ),

                'metadata' => [
                    'plan_snapshot' => [
                        'name' =>
                            $plan->name,

                        'slug' =>
                            $plan->slug,

                        'price' =>
                            (float) $plan->price,

                        'duration_days' =>
                            $plan->duration_days,
                    ],

                    /**
                     * Menyimpan status notifikasi yang sudah pernah
                     * dikirim agar webhook berulang tidak membuat
                     * notifikasi duplikat.
                     */
                    'notification_flags' =>
                        [],
                ],
            ]);

        try {
            $order->load([
                'user',
                'plan',
            ]);

            $snap = $this
                ->midtransService
                ->createSnapTransaction(
                    $order
                );

            $order->forceFill([
                'snap_token' =>
                    $snap['snap_token'],

                'payment_url' =>
                    $snap['payment_url'],
            ])->save();

            return $order->refresh();
        } catch (
            Throwable $exception
        ) {
            $order->forceFill([
                'status' =>
                    MembershipOrder::STATUS_FAILED,

                'metadata' =>
                    array_merge(
                        $this->metadata(
                            $order
                        ),
                        [
                            'gateway_error' =>
                                $exception->getMessage(),
                        ]
                    ),
            ])->save();

            throw $exception;
        }
    }

    /**
     * Memproses notifikasi status Midtrans.
     *
     * Method dibuat idempotent:
     *
     * - masa aktif membership tidak bertambah dua kali
     * - role member tidak ditambahkan berulang kali
     * - notifikasi tidak dibuat duplikat
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function processNotification(
        array $payload
    ): MembershipOrder {
        return DB::transaction(
            function () use (
                $payload
            ): MembershipOrder {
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
                        'membership' =>
                            'Order ID Midtrans tidak tersedia.',
                    ]);
                }

                /** @var MembershipOrder $order */
                $order = MembershipOrder::query()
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

                if (
                    abs(
                        $grossAmount
                        -
                        (float) $order->amount
                    )
                    >
                    0.01
                ) {
                    throw ValidationException::withMessages([
                        'membership' =>
                            'Nominal webhook Midtrans tidak sesuai dengan invoice membership.',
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

                $order->forceFill([
                    'midtrans_transaction_id' =>
                        $payload['transaction_id']
                        ?? $order
                            ->midtrans_transaction_id,

                    'payment_type' =>
                        $payload['payment_type']
                        ?? $order
                            ->payment_type,

                    'metadata' =>
                        array_merge(
                            $this->metadata(
                                $order
                            ),
                            [
                                'last_midtrans_notification' =>
                                    $payload,
                            ]
                        ),
                ])->save();

                /**
                 * Pembayaran berhasil.
                 */
                if (
                    $transactionStatus
                    ===
                    'settlement'
                ) {
                    return $this->activateMembership(
                        $order
                    );
                }

                /**
                 * Pembayaran kartu kredit berhasil setelah lolos
                 * pemeriksaan fraud detection.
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
                    return $this->activateMembership(
                        $order
                    );
                }

                /**
                 * Pembayaran masih menunggu penyelesaian.
                 */
                if (
                    $transactionStatus
                    ===
                    'pending'
                ) {
                    return $this->markStatus(
                        order:
                            $order,

                        status:
                            MembershipOrder::STATUS_PENDING,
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
                        order:
                            $order,

                        status:
                            MembershipOrder::STATUS_EXPIRED,
                    );
                }

                /**
                 * Pembayaran dibatalkan.
                 */
                if (
                    $transactionStatus
                    ===
                    'cancel'
                ) {
                    return $this->markStatus(
                        order:
                            $order,

                        status:
                            MembershipOrder::STATUS_CANCELLED,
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
                        order:
                            $order,

                        status:
                            MembershipOrder::STATUS_FAILED,
                    );
                }

                /**
                 * Refund tidak langsung mengurangi masa aktif user.
                 *
                 * Customer mungkin sudah membeli beberapa order
                 * perpanjangan yang berbeda. Admin perlu meninjau
                 * kasus refund secara manual.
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
                        order:
                            $order,

                        status:
                            MembershipOrder::STATUS_REFUNDED,
                    );
                }

                return $order->refresh();
            }
        );
    }

    /**
     * Mengaktifkan atau memperpanjang membership.
     *
     * Masa aktif baru dihitung dari:
     *
     * - tanggal kedaluwarsa lama jika membership masih aktif
     * - waktu sekarang jika membership sebelumnya tidak aktif
     */
    private function activateMembership(
        MembershipOrder $order
    ): MembershipOrder {
        /**
         * Order refund tidak boleh diaktifkan kembali hanya karena
         * webhook settlement lama dikirim ulang setelah proses refund.
         */
        if (
            $order->status
            ===
            MembershipOrder::STATUS_REFUNDED
        ) {
            return $order->refresh();
        }

        /** @var User $user */
        $user = User::query()
            ->lockForUpdate()
            ->findOrFail(
                $order->user_id
            );

        $order->loadMissing(
            'plan'
        );

        /**
         * Jika order sudah pernah diaktifkan, jangan menambahkan
         * durasi membership kembali.
         *
         * Notifikasi tetap diperiksa agar order lama yang sudah paid
         * tetapi belum memiliki notifikasi dapat memperoleh satu
         * notifikasi tanpa menambah masa aktif kembali.
         */
        if (
            $order->activated_at
            !==
            null
        ) {
            $this->sendNotificationOnce(
                order:
                    $order,

                user:
                    $user,

                status:
                    MembershipOrder::STATUS_PAID,
            );

            return $order->refresh();
        }

        $membershipBaseDate =
            $user->member_expires_at
            &&
            $user->member_expires_at->isFuture()
                ? $user
                    ->member_expires_at
                    ->copy()
                : now();

        $membershipExpiresAt =
            $membershipBaseDate
                ->addDays(
                    $order
                        ->plan
                        ->duration_days
                );

        $user->forceFill([
            'membership_status' =>
                'member',

            'member_since' =>
                $user->member_since
                ?? now(),

            'member_expires_at' =>
                $membershipExpiresAt,
        ])->save();

        /**
         * Role customer biasa diganti menjadi member.
         *
         * Role admin atau super_admin tidak ikut dihapus.
         */
        if (
            $user->hasRole(
                'user'
            )
        ) {
            $user->removeRole(
                'user'
            );
        }

        if (
            ! $user->hasRole(
                'member'
            )
        ) {
            $user->assignRole(
                'member'
            );
        }

        $order->forceFill([
            'status' =>
                MembershipOrder::STATUS_PAID,

            'paid_at' =>
                $order->paid_at
                ?? now(),

            'activated_at' =>
                now(),

            'membership_expires_at' =>
                $membershipExpiresAt,
        ])->save();

        $this->sendNotificationOnce(
            order:
                $order,

            user:
                $user,

            status:
                MembershipOrder::STATUS_PAID,
        );

        return $order->refresh();
    }

    /**
     * Memperbarui status order membership.
     *
     * Status paid tidak boleh turun menjadi pending, expired,
     * cancelled, atau failed karena webhook lama.
     *
     * Refund tetap diizinkan karena membutuhkan peninjauan admin.
     */
    private function markStatus(
        MembershipOrder $order,
        string $status
    ): MembershipOrder {
        /**
         * Abaikan downgrade status setelah membership aktif.
         *
         * Pengecualian:
         *
         * refunded tetap disimpan karena admin perlu mengetahui
         * bahwa pengembalian dana terjadi.
         */
        if (
            $order->activated_at
            !==
            null
            &&
            $status
            !==
            MembershipOrder::STATUS_REFUNDED
        ) {
            return $order->refresh();
        }

        $order->forceFill([
            'status' =>
                $status,
        ])->save();

        /**
         * Pending tidak menghasilkan notifikasi agar customer tidak
         * menerima notifikasi berulang ketika pembayaran belum selesai.
         */
        if (
            $status
            !==
            MembershipOrder::STATUS_PENDING
        ) {
            /** @var User $user */
            $user = User::query()
                ->findOrFail(
                    $order->user_id
                );

            $this->sendNotificationOnce(
                order:
                    $order,

                user:
                    $user,

                status:
                    $status,
            );
        }

        return $order->refresh();
    }

    /**
     * Mengirim notifikasi maksimal satu kali untuk setiap status.
     *
     * Contoh flag pada metadata:
     *
     * [
     *     'paid',
     *     'refunded',
     * ]
     */
    private function sendNotificationOnce(
        MembershipOrder $order,
        User $user,
        string $status
    ): void {
        if (
            $this->hasNotificationFlag(
                order:
                    $order,

                status:
                    $status,
            )
        ) {
            return;
        }

        $notification = $this->notificationPayload(
            order:
                $order,

            status:
                $status,
        );

        /**
         * Pending tidak memiliki payload notifikasi.
         */
        if (
            $notification
            ===
            null
        ) {
            return;
        }

        $user->notify(
            new SystemMessageNotification(
                title:
                    $notification['title'],

                message:
                    $notification['message'],

                notificationType:
                    $notification['notification_type'],

                actionUrl:
                    $notification['action_url'],

                actionLabel:
                    $notification['action_label'],

                icon:
                    $notification['icon'],
            )
        );

        $this->addNotificationFlag(
            order:
                $order,

            status:
                $status,
        );
    }

    /**
     * Menyusun isi notifikasi berdasarkan status order.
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
        MembershipOrder $order,
        string $status
    ): ?array {
        $order->loadMissing(
            'plan'
        );

        $detailUrl = route(
            'dashboard.membership.orders.show',
            $order
        );

        return match ($status) {
            MembershipOrder::STATUS_PAID => [
                'title' =>
                    'Membership Berhasil Diaktifkan',

                'message' =>
                    'Pembayaran membership '
                    .$order->plan->name
                    .' telah diterima. Membership akun Anda aktif sampai '
                    .(
                        $order->membership_expires_at
                            ? $order
                                ->membership_expires_at
                                ->format(
                                    'd M Y, H:i'
                                )
                            : '-'
                    )
                    .'.',

                'notification_type' =>
                    'success',

                'action_url' =>
                    $detailUrl,

                'action_label' =>
                    'Lihat Detail Membership',

                'icon' =>
                    '💎',
            ],

            MembershipOrder::STATUS_EXPIRED => [
                'title' =>
                    'Invoice Membership Kedaluwarsa',

                'message' =>
                    'Invoice '
                    .$order->invoice_code
                    .' untuk paket '
                    .$order->plan->name
                    .' telah melewati batas pembayaran. Buat invoice baru jika Anda masih ingin membeli membership.',

                'notification_type' =>
                    'warning',

                'action_url' =>
                    route(
                        'dashboard.membership'
                    ),

                'action_label' =>
                    'Pilih Paket Membership',

                'icon' =>
                    '⌛',
            ],

            MembershipOrder::STATUS_CANCELLED => [
                'title' =>
                    'Pembayaran Membership Dibatalkan',

                'message' =>
                    'Pembayaran invoice '
                    .$order->invoice_code
                    .' untuk paket '
                    .$order->plan->name
                    .' telah dibatalkan.',

                'notification_type' =>
                    'warning',

                'action_url' =>
                    $detailUrl,

                'action_label' =>
                    'Lihat Detail Invoice',

                'icon' =>
                    '🚫',
            ],

            MembershipOrder::STATUS_FAILED => [
                'title' =>
                    'Pembayaran Membership Gagal',

                'message' =>
                    'Pembayaran invoice '
                    .$order->invoice_code
                    .' untuk paket '
                    .$order->plan->name
                    .' gagal diproses. Silakan membuat invoice baru atau mencoba metode pembayaran lain.',

                'notification_type' =>
                    'error',

                'action_url' =>
                    $detailUrl,

                'action_label' =>
                    'Lihat Detail Invoice',

                'icon' =>
                    '❌',
            ],

            MembershipOrder::STATUS_REFUNDED => [
                'title' =>
                    'Refund Membership Terdeteksi',

                'message' =>
                    'Dana invoice '
                    .$order->invoice_code
                    .' untuk paket '
                    .$order->plan->name
                    .' ditandai sebagai refund. Tim administrator akan meninjau masa aktif membership Anda.',

                'notification_type' =>
                    'info',

                'action_url' =>
                    $detailUrl,

                'action_label' =>
                    'Lihat Detail Invoice',

                'icon' =>
                    '💸',
            ],

            default =>
                null,
        };
    }

    /**
     * Memeriksa apakah notifikasi status sudah pernah dikirim.
     */
    private function hasNotificationFlag(
        MembershipOrder $order,
        string $status
    ): bool {
        return in_array(
            $status,
            $this->notificationFlags(
                $order
            ),
            true
        );
    }

    /**
     * Menambahkan flag notifikasi pada metadata order.
     */
    private function addNotificationFlag(
        MembershipOrder $order,
        string $status
    ): void {
        $metadata = $this->metadata(
            $order
        );

        $notificationFlags =
            $this->notificationFlags(
                $order
            );

        $notificationFlags[] =
            $status;

        $metadata['notification_flags'] =
            array_values(
                array_unique(
                    $notificationFlags
                )
            );

        $order->forceFill([
            'metadata' =>
                $metadata,
        ])->save();
    }

    /**
     * Mengambil metadata order secara aman.
     *
     * @return array<string, mixed>
     */
    private function metadata(
        MembershipOrder $order
    ): array {
        return is_array(
            $order->metadata
        )
            ? $order->metadata
            : [];
    }

    /**
     * Mengambil daftar notification flag secara aman.
     *
     * @return array<int, string>
     */
    private function notificationFlags(
        MembershipOrder $order
    ): array {
        $metadata = $this->metadata(
            $order
        );

        $notificationFlags =
            $metadata['notification_flags']
            ?? [];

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

    /**
     * Membuat invoice membership unik.
     */
    private function generateInvoiceCode(): string
    {
        do {
            $invoiceCode =
                'MEM-'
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
            MembershipOrder::query()
                ->where(
                    'invoice_code',
                    $invoiceCode
                )
                ->exists()
        );

        return $invoiceCode;
    }
}
