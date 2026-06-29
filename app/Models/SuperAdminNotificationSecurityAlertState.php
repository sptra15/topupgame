<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuperAdminNotificationSecurityAlertState extends Model
{
    protected $fillable = [
        'alert_id',
        'is_resolved',
        'resolved_by',
        'resolved_at',
        'admin_note',
        'metadata_json',
    ];

    protected function casts(): array
    {
        return [
            'is_resolved' =>
                'boolean',

            'resolved_by' =>
                'integer',

            'resolved_at' =>
                'datetime',

            'metadata_json' =>
                'array',
        ];
    }

    /**
     * User Super Admin yang resolve alert.
     */
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'resolved_by'
        );
    }

    /**
     * Scope resolved.
     */
    public function scopeResolved(Builder $query): Builder
    {
        return $query->where(
            'is_resolved',
            true
        );
    }

    /**
     * Scope unresolved.
     */
    public function scopeUnresolved(Builder $query): Builder
    {
        return $query->where(
            'is_resolved',
            false
        );
    }

    /**
     * Tandai security alert sebagai resolved.
     */
    public function resolve(
        int $userId,
        ?string $adminNote = null,
        array $metadata = []
    ): void {
        $this->forceFill([
            'is_resolved' =>
                true,

            'resolved_by' =>
                $userId,

            'resolved_at' =>
                now(),

            'admin_note' =>
                $adminNote,

            'metadata_json' =>
                $metadata,
        ])
            ->save();
    }

    /**
     * Buka ulang security alert.
     */
    public function reopen(): void
    {
        $this->forceFill([
            'is_resolved' =>
                false,

            'resolved_by' =>
                null,

            'resolved_at' =>
                null,

            'admin_note' =>
                null,
        ])
            ->save();
    }
}
