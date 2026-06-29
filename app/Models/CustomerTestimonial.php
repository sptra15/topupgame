<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CustomerTestimonial extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_HIDDEN = 'hidden';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
        self::STATUS_HIDDEN,
    ];

    protected $fillable = [
        'transaction_id',
        'user_id',
        'game_id',
        'product_id',
        'rating',
        'customer_name',
        'show_customer_name',
        'title',
        'message',
        'status',
        'is_featured',
        'show_on_homepage',
        'show_on_game',
        'show_on_product',
        'display_order',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'transaction_id' => 'integer',
            'user_id' => 'integer',
            'game_id' => 'integer',
            'product_id' => 'integer',
            'rating' => 'integer',
            'show_customer_name' => 'boolean',
            'is_featured' => 'boolean',
            'show_on_homepage' => 'boolean',
            'show_on_game' => 'boolean',
            'show_on_product' => 'boolean',
            'display_order' => 'integer',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeVisibleOnHomepage(Builder $query): Builder
    {
        return $query
            ->approved()
            ->where('show_on_homepage', true);
    }

    public function scopeVisibleOnGame(Builder $query): Builder
    {
        return $query
            ->approved()
            ->where('show_on_game', true);
    }

    public function scopeVisibleOnProduct(Builder $query): Builder
    {
        return $query
            ->approved()
            ->where('show_on_product', true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_HIDDEN => 'Hidden',
            default => 'Pending',
        };
    }

    public function statusClass(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
            self::STATUS_REJECTED => 'border-red-500/20 bg-red-500/10 text-red-300',
            self::STATUS_HIDDEN => 'border-slate-500/20 bg-slate-500/10 text-slate-300',
            default => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }

    public function displayName(): string
    {
        if (! $this->show_customer_name) {
            return 'Customer';
        }

        if (filled($this->customer_name)) {
            return (string) $this->customer_name;
        }

        return $this->user?->name ?: 'Customer';
    }

    public function shortMessage(int $limit = 140): string
    {
        return Str::limit(
            strip_tags((string) $this->message),
            $limit
        );
    }

    public function ratingStars(): string
    {
        return str_repeat('★', max(1, min(5, (int) $this->rating)))
            .str_repeat('☆', 5 - max(1, min(5, (int) $this->rating)));
    }

    public function approvedByAdmin(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }
}
