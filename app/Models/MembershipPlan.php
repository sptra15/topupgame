<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    use HasFactory;

    /**
     * Field mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'duration_days',
        'badge',
        'benefits',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    /**
     * Casting tipe data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' =>
                'decimal:2',

            'duration_days' =>
                'integer',

            'benefits' =>
                'array',

            'is_featured' =>
                'boolean',

            'is_active' =>
                'boolean',

            'sort_order' =>
                'integer',
        ];
    }

    /**
     * Filter paket aktif.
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
     * Order membership menggunakan paket ini.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(
            MembershipOrder::class
        );
    }

    /**
     * Label harga rupiah.
     */
    public function priceLabel(): string
    {
        return 'Rp '
            .number_format(
                (float) $this->price,
                0,
                ',',
                '.'
            );
    }

    /**
     * Label durasi paket.
     */
    public function durationLabel(): string
    {
        return $this->duration_days
            .' hari';
    }
}