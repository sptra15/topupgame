<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'game_id',
        'sku',
        'provider_sku',
        'name',
        'description',
        'icon',
        'badge',
        'fulfillment_type',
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
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Produk dimiliki oleh satu game.
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Produk memiliki banyak harga.
     */
    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    /**
     * Mengambil harga regular terbaru.
     *
     * Relasi ini digunakan oleh halaman admin.
     */
    public function regularPrice(): HasOne
    {
        return $this
            ->hasOne(ProductPrice::class)
            ->where('price_type', 'regular')
            ->latestOfMany();
    }

    /**
     * Filter hanya produk aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Transaksi yang membeli produk ini.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Mapping produk website ke produk supplier.
     */
    public function supplierMapping(): HasOne
    {
        return $this->hasOne(
            ProductSupplierMapping::class
        );
    }

    /**
     * Testimoni customer untuk produk ini.
     */
    public function testimonials(): HasMany
    {
        return $this->hasMany(CustomerTestimonial::class);
    }
}
