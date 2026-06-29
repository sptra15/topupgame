<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = [
        'group',
        'key',
        'label',
        'value',
        'type',
        'options_json',
        'description',
        'is_public',
        'is_locked',
        'sort_order',
    ];

    protected $casts = [
        'options_json' => 'array',
        'is_public' => 'boolean',
        'is_locked' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const CACHE_KEY = 'system_settings.all';

    public const PUBLIC_CACHE_KEY = 'system_settings.public';

    public const TYPES = [
        'text',
        'textarea',
        'email',
        'url',
        'number',
        'boolean',
        'select',
        'color',
        'image',
        'phone',
    ];

    public const GROUPS = [
        'general' => 'General',
        'brand' => 'Brand',
        'contact' => 'Contact',
        'seo' => 'SEO',
        'checkout' => 'Checkout',
        'maintenance' => 'Maintenance',
        'footer' => 'Footer',
        'notification_security' => 'Notification Security',
    ];

    public function scopeGroup(Builder $query, string $group): Builder
    {
        return $query->where('group', $group);
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true);
    }

    public function scopeEditable(Builder $query): Builder
    {
        return $query->where('is_locked', false);
    }

    public function typedValue(): mixed
    {
        return self::castValue(
            value: $this->value,
            type: $this->type,
        );
    }

    public function formValue(): string
    {
        if ($this->type === 'boolean') {
            return $this->truthy($this->value)
                ? '1'
                : '0';
        }

        return (string) ($this->value ?? '');
    }

    public function groupLabel(): string
    {
        return self::GROUPS[$this->group]
            ?? Str::headline($this->group);
    }

    public function typeLabel(): string
    {
        return Str::headline($this->type);
    }

    public function isTruthy(): bool
    {
        return $this->truthy($this->value);
    }

    /**
     * Ambil semua settings dari cache.
     *
     * @return array<string, mixed>
     */
    public static function cachedValues(): array
    {
        return Cache::rememberForever(
            self::CACHE_KEY,
            function (): array {
                return self::query()
                    ->orderBy('group')
                    ->orderBy('sort_order')
                    ->orderBy('label')
                    ->get()
                    ->mapWithKeys(
                        fn (SystemSetting $setting): array => [
                            $setting->key => $setting->typedValue(),
                        ]
                    )
                    ->all();
            }
        );
    }

    /**
     * Ambil hanya public settings dari cache.
     *
     * @return array<string, mixed>
     */
    public static function cachedPublicValues(): array
    {
        return Cache::rememberForever(
            self::PUBLIC_CACHE_KEY,
            function (): array {
                return self::query()
                    ->public()
                    ->orderBy('group')
                    ->orderBy('sort_order')
                    ->orderBy('label')
                    ->get()
                    ->mapWithKeys(
                        fn (SystemSetting $setting): array => [
                            $setting->key => $setting->typedValue(),
                        ]
                    )
                    ->all();
            }
        );
    }

    public static function valueOf(string $key, mixed $default = null): mixed
    {
        $settings = self::cachedValues();

        return $settings[$key] ?? $default;
    }

    public static function publicValueOf(string $key, mixed $default = null): mixed
    {
        $settings = self::cachedPublicValues();

        return $settings[$key] ?? $default;
    }

    public static function setValue(string $key, mixed $value): void
    {
        $setting = self::query()
            ->where('key', $key)
            ->first();

        if (! $setting) {
            return;
        }

        if ($setting->is_locked) {
            return;
        }

        $setting
            ->forceFill([
                'value' => self::normalizeValueForStorage(
                    value: $value,
                    type: $setting->type,
                ),
            ])
            ->save();

        self::clearCache();
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::PUBLIC_CACHE_KEY);
    }

    public static function castValue(mixed $value, string $type): mixed
    {
        return match ($type) {
            'boolean' => self::truthyStatic($value),

            'number' => is_numeric($value)
                ? (float) $value
                : 0,

            default => $value,
        };
    }

    public static function normalizeValueForStorage(mixed $value, string $type): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($type === 'boolean') {
            return self::truthyStatic($value)
                ? '1'
                : '0';
        }

        if (is_array($value) || is_object($value)) {
            return json_encode(
                $value,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ) ?: null;
        }

        return trim((string) $value);
    }

    private function truthy(mixed $value): bool
    {
        return self::truthyStatic($value);
    }

    private static function truthyStatic(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (int) $value === 1;
        }

        return in_array(
            strtolower(trim((string) $value)),
            [
                '1',
                'true',
                'yes',
                'on',
                'enabled',
                'active',
            ],
            true
        );
    }
}
