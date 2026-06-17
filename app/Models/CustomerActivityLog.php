<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CustomerActivityLog extends Model
{
    /**
     * Nama tabel.
     */
    protected $table = 'customer_activity_logs';

    /**
     * Event perubahan status customer.
     */
    public const EVENT_STATUS_UPDATED = 'customer_status_updated';

    /**
     * Kolom yang boleh diisi mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'actor_user_id',
        'event',
        'from_status',
        'to_status',
        'message',
        'ip_address',
        'user_agent',
        'context_json',
    ];

    /**
     * Casting kolom.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'context_json' => 'array',
    ];

    /**
     * Relasi ke customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    /**
     * Relasi ke actor/admin yang melakukan perubahan.
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'actor_user_id'
        );
    }

    /**
     * Scope berdasarkan customer.
     */
    public function scopeForCustomer(
        Builder $query,
        User|int $customer
    ): Builder {
        $customerId =
            $customer instanceof User
                ? $customer->getKey()
                : $customer;

        return $query->where(
            'user_id',
            $customerId
        );
    }

    /**
     * Scope event perubahan status.
     */
    public function scopeStatusUpdated(
        Builder $query
    ): Builder {
        return $query->where(
            'event',
            self::EVENT_STATUS_UPDATED
        );
    }

    /**
     * Label event yang rapi.
     */
    public function eventLabel(): string
    {
        return Str::headline(
            str_replace(
                '_',
                ' ',
                $this->event
            )
        );
    }

    /**
     * Label status lama.
     */
    public function fromStatusLabel(): string
    {
        return $this->from_status
            ? Str::headline($this->from_status)
            : '-';
    }

    /**
     * Label status baru.
     */
    public function toStatusLabel(): string
    {
        return $this->to_status
            ? Str::headline($this->to_status)
            : '-';
    }

    /**
     * Nama actor.
     */
    public function actorName(): string
    {
        return $this->actor?->name
            ?: 'System';
    }

    /**
     * Email actor.
     */
    public function actorEmail(): string
    {
        return $this->actor?->email
            ?: '-';
    }
}