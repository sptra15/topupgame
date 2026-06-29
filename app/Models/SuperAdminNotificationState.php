<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuperAdminNotificationState extends Model
{
    protected $fillable = [
        'user_id',
        'notification_id',
        'is_read',
        'read_at',
        'dismissed_at',
        'metadata_json',
    ];

    protected function casts(): array
    {
        return [
            'user_id' =>
                'integer',

            'is_read' =>
                'boolean',

            'read_at' =>
                'datetime',

            'dismissed_at' =>
                'datetime',

            'metadata_json' =>
                'array',
        ];
    }

    /**
     * Relasi ke user Super Admin.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Scope unread.
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where(
            'is_read',
            false
        );
    }

    /**
     * Scope read.
     */
    public function scopeRead(Builder $query): Builder
    {
        return $query->where(
            'is_read',
            true
        );
    }

    /**
     * Scope dismissed.
     */
    public function scopeDismissed(Builder $query): Builder
    {
        return $query->whereNotNull(
            'dismissed_at'
        );
    }

    /**
     * Scope active / belum dismissed.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull(
            'dismissed_at'
        );
    }

    /**
     * Tandai sudah dibaca.
     */
    public function markAsRead(): void
    {
        $this->forceFill([
            'is_read' =>
                true,

            'read_at' =>
                $this->read_at
                ?: now(),
        ])
            ->save();
    }

    /**
     * Dismiss notifikasi.
     */
    public function dismiss(): void
    {
        $this->forceFill([
            'is_read' =>
                true,

            'read_at' =>
                $this->read_at
                ?: now(),

            'dismissed_at' =>
                now(),
        ])
            ->save();
    }

    /**
     * Restore notifikasi yang sudah dismissed.
     */
    public function restoreNotification(): void
    {
        $this->forceFill([
            'is_read' =>
                false,

            'read_at' =>
                null,

            'dismissed_at' =>
                null,
        ])
            ->save();
    }
}