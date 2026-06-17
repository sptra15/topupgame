<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipOrder extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_FAILED = 'failed';

    public const STATUS_REFUNDED = 'refunded';

    /**
     * Field mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_code',
        'user_id',
        'membership_plan_id',
        'status',
        'amount',
        'snap_token',
        'payment_url',
        'midtrans_transaction_id',
        'payment_type',
        'paid_at',
        'activated_at',
        'expires_at',
        'membership_expires_at',
        'metadata',
    ];

    /**
     * Casting tipe data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' =>
                'decimal:2',

            'paid_at' =>
                'datetime',

            'activated_at' =>
                'datetime',

            'expires_at' =>
                'datetime',

            'membership_expires_at' =>
                'datetime',

            'metadata' =>
                'array',
        ];
    }

    /**
     * Pemilik order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Paket yang dibeli.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(
            MembershipPlan::class,
            'membership_plan_id'
        );
    }

    /**
     * Filter order pending.
     */
    public function scopePending(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            self::STATUS_PENDING
        );
    }

    /**
     * Apakah invoice masih pending?
     */
    public function isPending(): bool
    {
        return $this->status
            ===
            self::STATUS_PENDING;
    }

    /**
     * Apakah pembayaran sudah berhasil?
     */
    public function isPaid(): bool
    {
        return $this->status
            ===
            self::STATUS_PAID;
    }

    /**
     * Apakah invoice sudah melewati batas waktu?
     */
    public function isExpired(): bool
    {
        return $this->status
            ===
            self::STATUS_EXPIRED
            ||
            (
                $this->expires_at
                &&
                $this->expires_at->isPast()
            );
    }

    /**
     * Apakah user masih dapat membayar invoice?
     */
    public function canPay(): bool
    {
        return $this->isPending()
            && ! $this->isExpired()
            && filled(
                $this->snap_token
            );
    }

    /**
     * Label harga order.
     */
    public function amountLabel(): string
    {
        return 'Rp '
            .number_format(
                (float) $this->amount,
                0,
                ',',
                '.'
            );
    }
}