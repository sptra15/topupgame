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

    /**
     * Status transaksi top up.
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SUCCESS = 'success';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_REFUNDED = 'refunded';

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

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'admin_fee' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_price' => 'decimal:2',
            'metadata_json' => 'array',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Transaksi dapat dimiliki user login atau guest.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Game tujuan transaksi.
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Produk yang dibeli.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Metode pembayaran yang dipilih.
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Payment record utama.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Histori transaksi.
     */
    public function logs(): HasMany
    {
        return $this
            ->hasMany(TransactionLog::class)
            ->orderBy('created_at');
    }

    /**
     * Memeriksa apakah transaksi masih menunggu pembayaran.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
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
}
