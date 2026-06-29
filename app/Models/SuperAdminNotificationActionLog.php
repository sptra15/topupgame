<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuperAdminNotificationActionLog extends Model
{
    public const ACTION_MARK_READ = 'mark_read';
    public const ACTION_MARK_ALL_READ = 'mark_all_read';
    public const ACTION_DISMISS = 'dismiss';
    public const ACTION_RESTORE = 'restore';
    public const ACTION_BULK_DISMISS = 'bulk_dismiss';
    public const ACTION_BULK_RESTORE = 'bulk_restore';
    public const ACTION_EXPORT_CSV = 'export_csv';

    protected $fillable = [
        'user_id',
        'action',
        'notification_id',
        'notification_title',
        'notification_type',
        'notification_source',
        'severity',
        'total_affected',
        'filters_json',
        'metadata_json',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'user_id' =>
                'integer',

            'total_affected' =>
                'integer',

            'filters_json' =>
                'array',

            'metadata_json' =>
                'array',

            'created_at' =>
                'datetime',

            'updated_at' =>
                'datetime',
        ];
    }

    /**
     * Relasi user Super Admin.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Scope action.
     */
    public function scopeAction(
        Builder $query,
        string $action
    ): Builder {
        return $query->where(
            'action',
            $action
        );
    }

    /**
     * Scope severity.
     */
    public function scopeSeverity(
        Builder $query,
        string $severity
    ): Builder {
        return $query->where(
            'severity',
            $severity
        );
    }

    /**
     * Scope hari ini.
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate(
            'created_at',
            now()
                ->timezone(
                    'Asia/Jakarta'
                )
                ->toDateString()
        );
    }

    /**
     * Label action.
     */
    public function actionLabel(): string
    {
        return match ($this->action) {
            self::ACTION_MARK_READ =>
                'Mark Read',

            self::ACTION_MARK_ALL_READ =>
                'Mark All Read',

            self::ACTION_DISMISS =>
                'Dismiss',

            self::ACTION_RESTORE =>
                'Restore',

            self::ACTION_BULK_DISMISS =>
                'Bulk Dismiss',

            self::ACTION_BULK_RESTORE =>
                'Bulk Restore',

            self::ACTION_EXPORT_CSV =>
                'Export CSV',

            default =>
                str($this->action)
                    ->replace('_', ' ')
                    ->headline()
                    ->toString(),
        };
    }

    /**
     * Class badge action.
     */
    public function actionClass(): string
    {
        return match ($this->action) {
            self::ACTION_MARK_READ,
            self::ACTION_MARK_ALL_READ =>
                'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',

            self::ACTION_DISMISS,
            self::ACTION_BULK_DISMISS =>
                'border-slate-400/20 bg-slate-500/10 text-slate-200',

            self::ACTION_RESTORE,
            self::ACTION_BULK_RESTORE =>
                'border-emerald-400/20 bg-emerald-500/10 text-emerald-200',

            self::ACTION_EXPORT_CSV =>
                'border-violet-400/20 bg-violet-500/10 text-violet-200',

            default =>
                'border-white/10 bg-white/5 text-slate-300',
        };
    }

    /**
     * Class badge severity.
     */
    public function severityClass(): string
    {
        return match ($this->severity) {
            'danger' =>
                'border-rose-400/20 bg-rose-500/10 text-rose-200',

            'warning' =>
                'border-amber-400/20 bg-amber-500/10 text-amber-200',

            'info' =>
                'border-cyan-400/20 bg-cyan-500/10 text-cyan-200',

            default =>
                'border-slate-400/20 bg-slate-500/10 text-slate-300',
        };
    }
}