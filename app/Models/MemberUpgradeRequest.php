<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberUpgradeRequest extends Model
{
    use HasFactory;

    /**
     * Status pengajuan.
     */
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'status',
        'request_note',
        'reviewed_by',
        'reviewer_note',
        'member_expires_at',
        'reviewed_at',
    ];

    /**
     * Casting tipe data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'member_expires_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * User yang mengirim pengajuan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Admin yang melakukan review.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    /**
     * Filter pengajuan pending.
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
     * Label status untuk UI.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED =>
                'Approved',

            self::STATUS_REJECTED =>
                'Rejected',

            self::STATUS_CANCELLED =>
                'Cancelled',

            default =>
                'Pending Review',
        };
    }

    /**
     * Class badge status.
     */
    public function statusClass(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED =>
                'border-green-500/20 bg-green-500/10 text-green-300',

            self::STATUS_REJECTED =>
                'border-red-500/20 bg-red-500/10 text-red-300',

            self::STATUS_CANCELLED =>
                'border-gray-500/20 bg-gray-500/10 text-gray-400',

            default =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }
}
