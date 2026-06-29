<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * Status pembayaran.
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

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
        'transaction_id',
        'payment_method_id',
        'provider',
        'provider_reference',
        'provider_transaction_id',
        'status',
        'amount',
        'fee_amount',
        'total_amount',
        'payment_url',
        'metadata_json',
        'paid_at',
        'expired_at',
    ];

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' =>
                'decimal:2',

            'fee_amount' =>
                'decimal:2',

            'total_amount' =>
                'decimal:2',

            'metadata_json' =>
                'array',

            'paid_at' =>
                'datetime',

            'expired_at' =>
                'datetime',
        ];
    }

    /**
     * Payment record dimiliki satu transaksi.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(
            Transaction::class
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

    /*
    |--------------------------------------------------------------------------
    | MANUAL REVIEW HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Scope payment yang masih membutuhkan pengecekan manual.
     */
    public function scopeManualReviewRequired(Builder $query): Builder
    {
        return $query->where(
            'metadata_json->midtrans->manual_review_required',
            true
        );
    }

    /**
     * Apakah payment ini butuh manual review.
     */
    public function requiresManualReview(): bool
    {
        return data_get(
            $this->metadata_json,
            'midtrans.manual_review_required'
        )
        ===
        true;
    }

    /**
     * Alasan manual review.
     */
    public function manualReviewReason(): string
    {
        return (string) (
            data_get(
                $this->metadata_json,
                'midtrans.manual_review_reason'
            )
            ?:
            'Transaksi membutuhkan pengecekan manual.'
        );
    }

    /**
     * Apakah kasusnya pembayaran masuk setelah invoice expired.
     */
    public function isLatePaidAfterExpired(): bool
    {
        return filled(
            data_get(
                $this->metadata_json,
                'midtrans.late_paid_after_expired'
            )
        );
    }

    /**
     * Data late paid after expired.
     *
     * @return array<string, mixed>
     */
    public function latePaidAfterExpiredData(): array
    {
        $data =
            data_get(
                $this->metadata_json,
                'midtrans.late_paid_after_expired',
                []
            );

        return is_array(
            $data
        )
            ? $data
            : [];
    }

    /**
     * Data penyelesaian manual review.
     *
     * @return array<string, mixed>
     */
    public function manualReviewResolvedData(): array
    {
        $data =
            data_get(
                $this->metadata_json,
                'midtrans.manual_review_resolved',
                []
            );

        return is_array(
            $data
        )
            ? $data
            : [];
    }
}
