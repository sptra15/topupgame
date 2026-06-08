<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierProduct extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Supplier awal yang didukung.
     */
    public const SUPPLIER_DIGIFLAZZ = 'digiflazz';

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'supplier',
        'supplier_sku',
        'product_name',
        'category',
        'brand',
        'type',
        'seller_name',
        'cost_price',
        'buyer_product_status',
        'seller_product_status',
        'is_active',
        'unlimited_stock',
        'stock',
        'multi',
        'start_cut_off',
        'end_cut_off',
        'description',
        'raw_payload',
        'last_synced_at',
    ];

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'buyer_product_status' => 'boolean',
            'seller_product_status' => 'boolean',
            'is_active' => 'boolean',
            'unlimited_stock' => 'boolean',
            'stock' => 'integer',
            'multi' => 'boolean',
            'raw_payload' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    /**
     * Mapping ke produk website.
     */
    public function mapping(): HasOne
    {
        return $this->hasOne(
            ProductSupplierMapping::class
        );
    }

    /**
     * Filter produk supplier aktif.
     */
    public function scopeActive(
        Builder $query
    ): Builder {
        return $query
            ->where('is_active', true)
            ->where('buyer_product_status', true)
            ->where('seller_product_status', true);
    }

    /**
     * Memeriksa apakah produk sudah dipetakan.
     */
    public function isMapped(): bool
    {
        return $this->mapping !== null;
    }

    /**
     * Label status produk supplier.
     */
    public function availabilityLabel(): string
    {
        if (! $this->is_active) {
            return 'Nonaktif Lokal';
        }

        if (! $this->buyer_product_status) {
            return 'Buyer Nonaktif';
        }

        if (! $this->seller_product_status) {
            return 'Seller Nonaktif';
        }

        return 'Tersedia';
    }
}