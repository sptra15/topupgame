<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TRANSACTION STATUS CONSTANTS
    |--------------------------------------------------------------------------
    */

    /**
     * Invoice sudah dibuat tetapi belum dibayar.
     */
    public const STATUS_PENDING = 'pending';

    /**
     * Pembayaran telah berhasil diterima.
     */
    public const STATUS_PAID = 'paid';

    /**
     * Pesanan sedang diteruskan ke provider top up.
     */
    public const STATUS_PROCESSING = 'processing';

    /**
     * Top up berhasil dikirim ke akun game tujuan.
     */
    public const STATUS_SUCCESS = 'success';

    /**
     * Transaksi gagal diproses.
     */
    public const STATUS_FAILED = 'failed';

    /**
     * Invoice melewati batas pembayaran.
     */
    public const STATUS_EXPIRED = 'expired';

    /**
     * Transaksi dibatalkan.
     */
    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Dana transaksi dikembalikan.
     */
    public const STATUS_REFUNDED = 'refunded';

    /**
     * Seluruh status transaksi top up yang didukung aplikasi.
     *
     * @var array<int, string>
     */
    public const AVAILABLE_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PAID,
        self::STATUS_PROCESSING,
        self::STATUS_SUCCESS,
        self::STATUS_FAILED,
        self::STATUS_EXPIRED,
        self::STATUS_CANCELLED,
        self::STATUS_REFUNDED,
    ];

    /*
    |--------------------------------------------------------------------------
    | PAYMENT METHOD CONSTANTS
    |--------------------------------------------------------------------------
    */

    /**
     * Kode metode pembayaran saldo wallet internal.
     */
    public const PAYMENT_METHOD_WALLET = 'wallet';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_code',
        'guest_token',
        'user_id',
        'game_id',
        'product_id',
        'payment_method_id',
        'wallet_transaction_id',
        'voucher_id',
        'voucher_code',
        'player_id',
        'server_id',
        'customer_email',
        'subtotal',
        'admin_fee',
        'discount_amount',
        'total_price',
        'status',
        'payment_method_code',
        'payment_url',
        'metadata_json',
        'expires_at',
        'paid_at',
        'completed_at',
    ];

    /**
     * Field sensitif tidak ikut tampil ketika model diubah
     * menjadi array atau JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'guest_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTE CASTS
    |--------------------------------------------------------------------------
    */

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' =>
                'decimal:2',

            'admin_fee' =>
                'decimal:2',

            'discount_amount' =>
                'decimal:2',

            'total_price' =>
                'decimal:2',

            'metadata_json' =>
                'array',

            'expires_at' =>
                'datetime',

            'paid_at' =>
                'datetime',

            'completed_at' =>
                'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Transaksi dapat dimiliki user login atau guest.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Game tujuan transaksi.
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(
            Game::class
        );
    }

    /**
     * Produk yang dibeli.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(
            Product::class
        );
    }

    /**
     * Metode pembayaran yang dipilih.
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(
            PaymentMethod::class
        );
    }

    /**
     * Mutasi debit saldo wallet yang digunakan untuk membayar transaksi.
     */
    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(
            WalletTransaction::class
        );
    }

    /**
     * Payment record utama untuk gateway eksternal seperti Midtrans.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(
            Payment::class
        );
    }

    /**
     * Histori perubahan status transaksi.
     */
    public function logs(): HasMany
    {
        return $this
            ->hasMany(
                TransactionLog::class
            )
            ->orderBy(
                'created_at'
            );
    }

    /**
     * Voucher yang digunakan pada transaksi.
     */
    public function voucher(): BelongsTo
    {
        return $this
            ->belongsTo(
                Voucher::class
            )
            ->withTrashed();
    }

    /**
     * Catatan penggunaan voucher.
     */
    public function voucherRedemption(): HasOne
    {
        return $this->hasOne(
            VoucherRedemption::class
        );
    }

    /**
     * Testimoni customer untuk transaksi ini.
     */
    public function testimonial(): HasOne
    {
        return $this->hasOne(CustomerTestimonial::class);
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Memeriksa apakah transaksi masih menunggu pembayaran.
     */
    public function isPending(): bool
    {
        return $this->status
            ===
            self::STATUS_PENDING;
    }

    /**
     * Memeriksa apakah pembayaran telah diterima.
     */
    public function isPaid(): bool
    {
        return $this->status
            ===
            self::STATUS_PAID;
    }

    /**
     * Memeriksa apakah top up sedang diproses provider.
     */
    public function isProcessing(): bool
    {
        return $this->status
            ===
            self::STATUS_PROCESSING;
    }

    /**
     * Memeriksa apakah transaksi berhasil selesai.
     */
    public function isSuccess(): bool
    {
        return $this->status
            ===
            self::STATUS_SUCCESS;
    }

    /**
     * Memeriksa apakah transaksi gagal.
     */
    public function isFailed(): bool
    {
        return $this->status
            ===
            self::STATUS_FAILED;
    }

    /**
     * Memeriksa apakah invoice telah kedaluwarsa.
     */
    public function isExpired(): bool
    {
        return $this->status
            ===
            self::STATUS_EXPIRED
            ||
            (
                $this->status
                ===
                self::STATUS_PENDING
                &&
                $this->expires_at
                !==
                null
                &&
                $this
                    ->expires_at
                    ->isPast()
            );
    }

    /**
     * Memeriksa apakah transaksi dibatalkan.
     */
    public function isCancelled(): bool
    {
        return $this->status
            ===
            self::STATUS_CANCELLED;
    }

    /**
     * Memeriksa apakah transaksi direfund.
     */
    public function isRefunded(): bool
    {
        return $this->status
            ===
            self::STATUS_REFUNDED;
    }

    /*
    |--------------------------------------------------------------------------
    | WALLET PAYMENT HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Memeriksa apakah customer memilih wallet sebagai metode bayar.
     */
    public function isWalletPayment(): bool
    {
        return $this->payment_method_code
            ===
            self::PAYMENT_METHOD_WALLET;
    }

    /**
     * Memeriksa apakah transaksi sudah memiliki mutasi debit wallet.
     */
    public function hasWalletDebit(): bool
    {
        return $this->wallet_transaction_id
            !==
            null;
    }

    /**
     * Memeriksa apakah transaksi berhasil dibayar menggunakan wallet.
     */
    public function isPaidWithWallet(): bool
    {
        return $this->isWalletPayment()
            &&
            $this->isPaid()
            &&
            $this->hasWalletDebit();
    }

    /*
    |--------------------------------------------------------------------------
    | MANUAL REVIEW HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah transaksi memiliki payment yang butuh manual review.
     */
    public function requiresManualReview(): bool
    {
        if (
            $this->relationLoaded(
                'payment'
            )
        ) {
            return $this->payment instanceof Payment
                &&
                $this
                    ->payment
                    ->requiresManualReview();
        }

        return $this
            ->payment()
            ->manualReviewRequired()
            ->exists();
    }

    /**
     * Alasan manual review transaksi.
     */
    public function manualReviewReason(): ?string
    {
        $payment =
            $this->relationLoaded(
                'payment'
            )
                ? $this->payment
                : $this
                    ->payment()
                    ->first();

        if (
            $payment instanceof Payment
            &&
            $payment->requiresManualReview()
        ) {
            return $payment->manualReviewReason();
        }

        return null;
    }

    /**
     * Label badge manual review.
     */
    public function manualReviewBadgeLabel(): string
    {
        $payment =
            $this->relationLoaded(
                'payment'
            )
                ? $this->payment
                : $this
                    ->payment()
                    ->first();

        if (
            $payment instanceof Payment
            &&
            $payment->isLatePaidAfterExpired()
        ) {
            return 'Late Paid After Expired';
        }

        return 'Manual Review';
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Label total pembayaran transaksi.
     */
    public function totalPriceLabel(): string
    {
        return 'Rp '
            .number_format(
                (float) $this->total_price,
                0,
                ',',
                '.'
            );
    }

    /**
     * Label metode pembayaran transaksi.
     */
    public function paymentMethodLabel(): string
    {
        if ($this->isWalletPayment()) {
            return 'Saldo Wallet';
        }

        if (
            $this->paymentMethod
            !==
            null
        ) {
            return $this
                ->paymentMethod
                ->name;
        }

        if (
            filled(
                $this->payment_method_code
            )
        ) {
            return str(
                $this->payment_method_code
            )
                ->replace(
                    '_',
                    ' '
                )
                ->title()
                ->toString();
        }

        return 'Belum Dipilih';
    }

    /**
     * Label status transaksi untuk tampilan.
     */
    public function statusLabel(): string
    {
        if (
            $this->isPending()
            &&
            $this->isExpired()
        ) {
            return 'Invoice Kedaluwarsa';
        }

        return match ($this->status) {
            self::STATUS_PAID =>
                'Pembayaran Diterima',

            self::STATUS_PROCESSING =>
                'Top Up Diproses',

            self::STATUS_SUCCESS =>
                'Top Up Berhasil',

            self::STATUS_FAILED =>
                'Transaksi Gagal',

            self::STATUS_EXPIRED =>
                'Invoice Kedaluwarsa',

            self::STATUS_CANCELLED =>
                'Transaksi Dibatalkan',

            self::STATUS_REFUNDED =>
                'Dana Dikembalikan',

            default =>
                'Menunggu Pembayaran',
        };
    }

    /**
     * Class Tailwind untuk badge status transaksi.
     */
    public function statusClass(): string
    {
        if (
            $this->isPending()
            &&
            $this->isExpired()
        ) {
            return 'border-orange-500/20 bg-orange-500/10 text-orange-300';
        }

        return match ($this->status) {
            self::STATUS_PAID =>
                'border-green-500/20 bg-green-500/10 text-green-300',

            self::STATUS_PROCESSING =>
                'border-blue-500/20 bg-blue-500/10 text-blue-300',

            self::STATUS_SUCCESS =>
                'border-green-500/20 bg-green-500/10 text-green-300',

            self::STATUS_FAILED =>
                'border-red-500/20 bg-red-500/10 text-red-300',

            self::STATUS_EXPIRED =>
                'border-orange-500/20 bg-orange-500/10 text-orange-300',

            self::STATUS_CANCELLED =>
                'border-gray-500/20 bg-gray-500/10 text-gray-300',

            self::STATUS_REFUNDED =>
                'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

            default =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }

    /**
     * Ikon status transaksi untuk tampilan.
     */
    public function statusIcon(): string
    {
        if (
            $this->isPending()
            &&
            $this->isExpired()
        ) {
            return '⌛';
        }

        return match ($this->status) {
            self::STATUS_PAID =>
                '✅',

            self::STATUS_PROCESSING =>
                '⚙️',

            self::STATUS_SUCCESS =>
                '🎉',

            self::STATUS_FAILED =>
                '❌',

            self::STATUS_EXPIRED =>
                '⌛',

            self::STATUS_CANCELLED =>
                '🚫',

            self::STATUS_REFUNDED =>
                '💸',

            default =>
                '⏳',
        };
    }
}
