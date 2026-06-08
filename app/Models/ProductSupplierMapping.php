<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSupplierMapping extends Model
{
    use HasFactory;

    /**
     * Jenis markup.
     */
    public const MARKUP_FIXED = 'fixed';

    public const MARKUP_PERCENTAGE = 'percentage';

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'supplier_product_id',
        'markup_type',
        'markup_amount',
        'selling_price_override',
        'last_cost_price',
        'is_active',
        'last_price_synced_at',
    ];

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'markup_amount' => 'decimal:2',
            'selling_price_override' => 'decimal:2',
            'last_cost_price' => 'decimal:2',
            'is_active' => 'boolean',
            'last_price_synced_at' => 'datetime',
        ];
    }

    /**
     * Produk website.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(
            Product::class
        );
    }

    /**
     * Produk supplier.
     */
    public function supplierProduct(): BelongsTo
    {
        return $this->belongsTo(
            SupplierProduct::class
        );
    }

    /**
     * Menghitung harga jual berdasarkan markup atau override.
     */
    public function calculateSellingPrice(): float
    {
        if ($this->selling_price_override !== null) {
            return (float) $this->selling_price_override;
        }

        $costPrice = (float) $this->last_cost_price;

        if (
            $this->markup_type
            === self::MARKUP_PERCENTAGE
        ) {
            return round(
                $costPrice
                + (
                    $costPrice
                    * (
                        (float) $this->markup_amount
                        / 100
                    )
                ),
                2
            );
        }

        return round(
            $costPrice
            + (float) $this->markup_amount,
            2
        );
    }

    /**
     * Label markup untuk tampilan.
     */
    public function markupLabel(): string
    {
        if (
            $this->markup_type
            === self::MARKUP_PERCENTAGE
        ) {
            return number_format(
                (float) $this->markup_amount,
                2,
                ',',
                '.'
            ).'%';
        }

        return 'Rp '.number_format(
            (float) $this->markup_amount,
            0,
            ',',
            '.'
        );
    }
}