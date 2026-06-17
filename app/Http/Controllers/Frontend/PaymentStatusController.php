<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentStatusController extends Controller
{
    /**
     * Menampilkan status transaksi top up secara aman.
     *
     * Halaman dapat dibuka oleh:
     *
     * - guest yang membawa guest_token valid
     * - user login yang merupakan pemilik transaksi
     * - user login yang membawa guest_token valid
     *
     * Invoice yang tidak boleh diakses dikembalikan sebagai 404 agar
     * keberadaan transaksi tidak dapat ditebak oleh pihak lain.
     */
    public function show(
        Request $request,
        string $invoice
    ): View {
        /** @var Transaction $transaction */
        $transaction = Transaction::query()
            ->with([
                'game.category',
                'product',
                'paymentMethod',
                'payment',
                'walletTransaction',
                'voucher',
                'logs',
            ])
            ->where(
                'invoice_code',
                trim(
                    $invoice
                )
            )
            ->firstOrFail();

        $this->ensureCanViewTransaction(
            request:
                $request,

            transaction:
                $transaction,
        );

        $status = $this->normalizedStatus(
            $transaction
        );

        $payment = $transaction->payment instanceof Payment
            ? $transaction->payment
            : null;

        $paymentUrl = $this->firstFilledString([
            $transaction->payment_url,
            $payment?->payment_url,
        ]);

        $snapToken = $this->storedSnapToken(
            $payment
        );

        $isWalletPayment = $this->isWalletPayment(
            $transaction
        );

        $isExpired = $this->isExpired(
            $transaction
        );

        $refreshUrl = $this->refreshUrl(
            request:
                $request,

            transaction:
                $transaction,
        );

        return view(
            'pages.public.payment-status',
            [
                'title' =>
                    'Status Pembayaran '
                    .$transaction->invoice_code
                    .' - IBAYSTORE',

                /**
                 * Model tetap tersedia jika view membutuhkan relasi untuk
                 * tampilan lanjutan. Jangan pernah melakukan dump model ini
                 * ke browser.
                 */
                'transaction' =>
                    $transaction,

                'payment' =>
                    $payment,

                /**
                 * Data invoice yang aman untuk ditampilkan pada Blade.
                 */
                'invoice' =>
                    $this->invoiceViewData(
                        transaction:
                            $transaction,

                        payment:
                            $payment,

                        status:
                            $status,

                        isWalletPayment:
                            $isWalletPayment,
                    ),

                'statusPresentation' =>
                    $this->statusPresentation(
                        $status
                    ),

                'timeline' =>
                    $this->timelineViewData(
                        $transaction
                    ),

                /**
                 * Snap Token memang ditujukan untuk frontend Snap JS.
                 * Server Key tidak pernah dikirim ke view.
                 */
                'resumePayment' => [
                    'can_resume' =>
                        $status === 'pending'
                        && ! $isExpired
                        && ! $isWalletPayment
                        && (
                            $snapToken !== null
                            || $paymentUrl !== null
                        ),

                    'snap_token' =>
                        $snapToken,

                    'payment_url' =>
                        $paymentUrl,

                    'refresh_url' =>
                        $refreshUrl,
                ],

                'remainingSeconds' =>
                    $this->remainingSeconds(
                        $transaction
                    ),

                'refreshUrl' =>
                    $refreshUrl,
            ]
        );
    }

    /**
     * Memastikan invoice hanya dibuka oleh pihak yang berhak.
     */
    private function ensureCanViewTransaction(
        Request $request,
        Transaction $transaction
    ): void {
        $user = $request->user();

        /**
         * User login boleh membuka transaksi miliknya tanpa query token.
         */
        if (
            $user
            && $transaction->user_id !== null
            && (int) $transaction->user_id === (int) $user->getKey()
        ) {
            return;
        }

        $storedToken = $this->nullableTrimmedString(
            $transaction->guest_token
        );

        $providedToken = $this->nullableTrimmedString(
            $request->query(
                'token'
            )
        );

        if (
            $storedToken !== null
            && $providedToken !== null
            && hash_equals(
                $storedToken,
                $providedToken
            )
        ) {
            return;
        }

        abort(
            404
        );
    }

    /**
     * Menyiapkan data invoice aman untuk halaman publik.
     *
     * @return array<string, mixed>
     */
    private function invoiceViewData(
        Transaction $transaction,
        ?Payment $payment,
        string $status,
        bool $isWalletPayment
    ): array {
        return [
            'invoice_code' =>
                $transaction->invoice_code,

            'status' =>
                $status,

            'status_label' =>
                $this->statusLabel(
                    $transaction,
                    $status
                ),

            'game_name' =>
                $transaction->game?->name
                ??
                'Game',

            'product_name' =>
                $transaction->product?->name
                ??
                'Produk Top Up',

            'player_id' =>
                $transaction->player_id,

            'server_id' =>
                $transaction->server_id,

            'customer_email' =>
                $this->maskEmail(
                    $transaction->customer_email
                ),

            'payment_method_label' =>
                $this->paymentMethodLabel(
                    transaction:
                        $transaction,

                    isWalletPayment:
                        $isWalletPayment,
                ),

            'payment_provider' =>
                $payment?->provider,

            'provider_transaction_id' =>
                $payment?->provider_transaction_id,

            'subtotal' =>
                (float) $transaction->subtotal,

            'discount_amount' =>
                (float) $transaction->discount_amount,

            'admin_fee' =>
                (float) $transaction->admin_fee,

            'total_price' =>
                (float) $transaction->total_price,

            'is_wallet_payment' =>
                $isWalletPayment,

            'created_at_label' =>
                $transaction->created_at?->format(
                    'd M Y, H:i'
                ),

            'expires_at_label' =>
                $transaction->expires_at?->format(
                    'd M Y, H:i'
                ),

            'paid_at_label' =>
                $transaction->paid_at?->format(
                    'd M Y, H:i'
                ),
        ];
    }

    /**
     * Menyiapkan timeline transaksi.
     *
     * @return array<int, array<string, mixed>>
     */
    private function timelineViewData(
        Transaction $transaction
    ): array {
        return $transaction
            ->logs
            ->sortByDesc(
                'created_at'
            )
            ->map(
                fn (
                    mixed $log
                ): array => [
                    'event' =>
                        $log->event,

                    'from_status' =>
                        $log->from_status,

                    'to_status' =>
                        $log->to_status,

                    'message' =>
                        $log->message,

                    'created_at_label' =>
                        $log->created_at?->format(
                            'd M Y, H:i:s'
                        ),
                ]
            )
            ->values()
            ->all();
    }

    /**
     * Normalisasi status transaksi untuk tampilan publik.
     */
    private function normalizedStatus(
        Transaction $transaction
    ): string {
        $status = strtolower(
            trim(
                (string) $transaction->status
            )
        );

        return in_array(
            $status,
            [
                'pending',
                'paid',
                'processing',
                'success',
                'failed',
                'expired',
                'cancelled',
                'refunded',
            ],
            true
        )
            ? $status
            : 'pending';
    }

    /**
     * Informasi visual berdasarkan status transaksi.
     *
     * @return array<string, string>
     */
    private function statusPresentation(
        string $status
    ): array {
        return match ($status) {
            'paid' => [
                'icon' =>
                    '✅',

                'badge' =>
                    'Paid',

                'title' =>
                    'Pembayaran Berhasil Diterima',

                'description' =>
                    'Pembayaran sudah terverifikasi. Pesanan akan diteruskan untuk diproses.',

                'badge_class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',

                'icon_class' =>
                    'bg-green-500/20',
            ],

            'processing' => [
                'icon' =>
                    '🔄',

                'badge' =>
                    'Processing',

                'title' =>
                    'Top Up Sedang Diproses',

                'description' =>
                    'Pembayaran telah diterima dan pesanan sedang dikirim ke akun game tujuan.',

                'badge_class' =>
                    'border-blue-500/20 bg-blue-500/10 text-blue-300',

                'icon_class' =>
                    'bg-blue-500/20',
            ],

            'success' => [
                'icon' =>
                    '🎉',

                'badge' =>
                    'Success',

                'title' =>
                    'Top Up Berhasil',

                'description' =>
                    'Pesanan berhasil dikirim ke akun game tujuan.',

                'badge_class' =>
                    'border-green-500/20 bg-green-500/10 text-green-300',

                'icon_class' =>
                    'bg-green-500/20',
            ],

            'failed' => [
                'icon' =>
                    '❌',

                'badge' =>
                    'Failed',

                'title' =>
                    'Pembayaran atau Top Up Gagal',

                'description' =>
                    'Transaksi belum berhasil diproses. Silakan membuat pesanan baru atau hubungi customer support.',

                'badge_class' =>
                    'border-red-500/20 bg-red-500/10 text-red-300',

                'icon_class' =>
                    'bg-red-500/20',
            ],

            'expired' => [
                'icon' =>
                    '⌛',

                'badge' =>
                    'Expired',

                'title' =>
                    'Batas Pembayaran Berakhir',

                'description' =>
                    'Invoice telah kedaluwarsa. Silakan membuat transaksi baru untuk melanjutkan top up.',

                'badge_class' =>
                    'border-orange-500/20 bg-orange-500/10 text-orange-300',

                'icon_class' =>
                    'bg-orange-500/20',
            ],

            'cancelled' => [
                'icon' =>
                    '🚫',

                'badge' =>
                    'Cancelled',

                'title' =>
                    'Transaksi Dibatalkan',

                'description' =>
                    'Pembayaran dibatalkan. Silakan membuat transaksi baru jika masih ingin melanjutkan top up.',

                'badge_class' =>
                    'border-gray-500/20 bg-gray-500/10 text-gray-300',

                'icon_class' =>
                    'bg-gray-500/20',
            ],

            'refunded' => [
                'icon' =>
                    '↩️',

                'badge' =>
                    'Refunded',

                'title' =>
                    'Pembayaran Dikembalikan',

                'description' =>
                    'Transaksi berstatus refund. Hubungi customer support apabila memerlukan informasi tambahan.',

                'badge_class' =>
                    'border-purple-500/20 bg-purple-500/10 text-purple-300',

                'icon_class' =>
                    'bg-purple-500/20',
            ],

            default => [
                'icon' =>
                    '⏳',

                'badge' =>
                    'Pending',

                'title' =>
                    'Menunggu Pembayaran',

                'description' =>
                    'Silakan selesaikan pembayaran sebelum batas waktu invoice berakhir.',

                'badge_class' =>
                    'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',

                'icon_class' =>
                    'bg-yellow-500/20',
            ],
        };
    }

    /**
     * Label status transaksi.
     */
    private function statusLabel(
        Transaction $transaction,
        string $fallback
    ): string {
        if (
            method_exists(
                $transaction,
                'statusLabel'
            )
        ) {
            return $transaction->statusLabel();
        }

        return ucfirst(
            $fallback
        );
    }

    /**
     * Label metode pembayaran.
     */
    private function paymentMethodLabel(
        Transaction $transaction,
        bool $isWalletPayment
    ): string {
        if ($isWalletPayment) {
            return 'Saldo Wallet';
        }

        if (
            method_exists(
                $transaction,
                'paymentMethodLabel'
            )
        ) {
            return $transaction->paymentMethodLabel();
        }

        return $transaction->paymentMethod?->name
            ??
            'Payment Gateway';
    }

    /**
     * Menentukan apakah transaksi memakai saldo wallet internal.
     */
    private function isWalletPayment(
        Transaction $transaction
    ): bool {
        if (
            method_exists(
                $transaction,
                'isWalletPayment'
            )
        ) {
            return $transaction->isWalletPayment();
        }

        return strtolower(
            trim(
                (string) $transaction->payment_method_code
            )
        )
        ===
        'wallet'
        ||
        $transaction->wallet_transaction_id !== null;
    }

    /**
     * Menentukan apakah invoice sudah kedaluwarsa.
     */
    private function isExpired(
        Transaction $transaction
    ): bool {
        if (
            method_exists(
                $transaction,
                'isExpired'
            )
        ) {
            return $transaction->isExpired();
        }

        return $transaction->expires_at !== null
            && $transaction->expires_at->isPast();
    }

    /**
     * Mengambil token Snap lama agar customer dapat melanjutkan invoice
     * pending tanpa membuat invoice baru.
     */
    private function storedSnapToken(
        ?Payment $payment
    ): ?string {
        if (! $payment) {
            return null;
        }

        $metadata = is_array(
            $payment->metadata_json
        )
            ? $payment->metadata_json
            : [];

        return $this->firstFilledString([
            data_get(
                $metadata,
                'midtrans.snap_token'
            ),

            data_get(
                $metadata,
                'snap_token'
            ),
        ]);
    }

    /**
     * Membuat URL refresh tanpa membocorkan guest token baru.
     */
    private function refreshUrl(
        Request $request,
        Transaction $transaction
    ): string {
        $parameters = [
            'invoice' =>
                $transaction->invoice_code,
        ];

        $providedToken = $this->nullableTrimmedString(
            $request->query(
                'token'
            )
        );

        $storedToken = $this->nullableTrimmedString(
            $transaction->guest_token
        );

        if (
            $providedToken !== null
            && $storedToken !== null
            && hash_equals(
                $storedToken,
                $providedToken
            )
        ) {
            $parameters[
                'token'
            ] =
                $providedToken;
        }

        return route(
            'payment.status',
            $parameters
        );
    }

    /**
     * Menghitung sisa waktu pembayaran.
     */
    private function remainingSeconds(
        Transaction $transaction
    ): int {
        if (
            $transaction->expires_at === null
            || $transaction->expires_at->isPast()
        ) {
            return 0;
        }

        return (int) now()->diffInSeconds(
            $transaction->expires_at
        );
    }

    /**
     * Menyamarkan email customer pada halaman status publik.
     */
    private function maskEmail(
        mixed $value
    ): ?string {
        $email = strtolower(
            trim(
                (string) $value
            )
        );

        if (
            $email === ''
            || ! str_contains(
                $email,
                '@'
            )
        ) {
            return null;
        }

        [
            $localPart,
            $domain,
        ] = explode(
            '@',
            $email,
            2
        );

        $visibleLocal = mb_substr(
            $localPart,
            0,
            min(
                2,
                mb_strlen(
                    $localPart
                )
            )
        );

        return $visibleLocal
            .str_repeat(
                '•',
                max(
                    mb_strlen(
                        $localPart
                    )
                    -
                    mb_strlen(
                        $visibleLocal
                    ),
                    3
                )
            )
            .'@'
            .$domain;
    }

    /**
     * Mengambil string pertama yang tidak kosong.
     *
     * @param array<int, mixed> $values
     */
    private function firstFilledString(
        array $values
    ): ?string {
        foreach ($values as $value) {
            $value = $this->nullableTrimmedString(
                $value
            );

            if ($value !== null) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Menormalkan string opsional.
     */
    private function nullableTrimmedString(
        mixed $value
    ): ?string {
        $value = trim(
            (string) $value
        );

        return $value !== ''
            ? $value
            : null;
    }
}
