<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Target voucher.
     */
    public const AUDIENCE_GUEST = 'guest';

    public const AUDIENCE_USER = 'user';

    public const AUDIENCE_MEMBER = 'member';

    public const AUDIENCE_ALL = 'all';

    /**
     * Jenis diskon.
     */
    public const DISCOUNT_FIXED = 'fixed';

    public const DISCOUNT_PERCENTAGE = 'percentage';

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'promo_id',
        'code',
        'name',
        'description',
        'audience',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_purchase',
        'usage_limit',
        'used_count',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Campaign promo yang terhubung dengan voucher.
     *
     * Voucher tetap boleh berdiri sendiri tanpa promo.
     */
    public function promo(): BelongsTo
    {
        return $this->belongsTo(
            Promo::class
        );
    }

    /**
     * Histori pemakaian voucher.
     */
    public function redemptions(): HasMany
    {
        return $this->hasMany(
            VoucherRedemption::class
        );
    }

    /**
     * Transaksi yang menggunakan voucher.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class
        );
    }

    /**
     * Filter voucher aktif.
     */
    public function scopeActive(
        Builder $query
    ): Builder {
        return $query->where(
            'is_active',
            true
        );
    }

    /**
     * Memeriksa periode aktif voucher.
     */
    public function isCurrentlyActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if (
            $this->starts_at !== null
            && now()->lt(
                $this->starts_at
            )
        ) {
            return false;
        }

        if (
            $this->ends_at !== null
            && now()->gt(
                $this->ends_at
            )
        ) {
            return false;
        }

        return true;
    }

    /**
     * Memeriksa apakah kuota global sudah habis.
     */
    public function hasReachedUsageLimit(): bool
    {
        if ($this->usage_limit === null) {
            return false;
        }

        return $this->used_count
            >= $this->usage_limit;
    }

    /**
     * Menghitung nilai diskon.
     */
    public function calculateDiscount(
        float $subtotal
    ): float {
        if (
            $this->discount_type
            === self::DISCOUNT_PERCENTAGE
        ) {
            $discount = round(
                $subtotal
                * (
                    (float) $this->discount_value
                    / 100
                ),
                2
            );

            if ($this->max_discount !== null) {
                $discount = min(
                    $discount,
                    (float) $this->max_discount
                );
            }

            return min(
                $discount,
                $subtotal
            );
        }

        return min(
            (float) $this->discount_value,
            $subtotal
        );
    }

    /**
     * Label audience untuk admin panel.
     */
    public function audienceLabel(): string
    {
        return match ($this->audience) {
            self::AUDIENCE_GUEST =>
                'Guest Only',

            self::AUDIENCE_USER =>
                'User Login Only',

            self::AUDIENCE_MEMBER =>
                'Member Only',

            default =>
                'Semua Customer',
        };
    }

    /**
     * Label diskon untuk admin panel.
     */
    public function discountLabel(): string
    {
        if (
            $this->discount_type
            === self::DISCOUNT_PERCENTAGE
        ) {
            return number_format(
                (float) $this->discount_value,
                2,
                ',',
                '.'
            ).'%';
        }

        return 'Rp '.number_format(
            (float) $this->discount_value,
            0,
            ',',
            '.'
        );
    }
}
