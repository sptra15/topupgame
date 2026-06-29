<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Game extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_name',
        'publisher',
        'description',
        'icon',
        'gradient',
        'accent',
        'badge',
        'badge_class',
        'requires_server',
        'id_label',
        'id_placeholder',
        'server_label',
        'server_placeholder',
        'sort_order',
        'is_featured',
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
            'requires_server' => 'boolean',
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Game dimiliki oleh satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Satu game memiliki banyak produk.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Filter hanya game aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Transaksi untuk game ini.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Campaign promo yang berlaku untuk game ini.
     */
    public function promos(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                Promo::class,
                'game_promo'
            )
            ->withTimestamps();
    }

    /**
     * Testimoni customer untuk game ini.
     */
    public function testimonials(): HasMany
    {
        return $this->hasMany(CustomerTestimonial::class);
    }
}
