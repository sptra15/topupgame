<?php

namespace App\Services;

use App\Models\ProductSupplierMapping;
use App\Models\SupplierProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class SupplierProductService
{
    /**
     * Membuat atau memperbarui mapping supplier.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function saveMapping(
        SupplierProduct $supplierProduct,
        array $payload
    ): ProductSupplierMapping {
        return DB::transaction(
            function () use (
                $supplierProduct,
                $payload
            ): ProductSupplierMapping {
                /**
                 * Cegah satu produk website dipetakan ke dua SKU supplier.
                 */
                $conflictingMapping = ProductSupplierMapping::query()
                    ->where(
                        'product_id',
                        $payload['product_id']
                    )
                    ->where(
                        'supplier_product_id',
                        '!=',
                        $supplierProduct->id
                    )
                    ->first();

                if ($conflictingMapping) {
                    throw ValidationException::withMessages([
                        'product_id' =>
                            'Produk website tersebut sudah dipetakan ke SKU supplier lain. Hapus mapping lama terlebih dahulu.',
                    ]);
                }

                return ProductSupplierMapping::query()
                    ->updateOrCreate(
                        [
                            'supplier_product_id' =>
                                $supplierProduct->id,
                        ],
                        [
                            'product_id' =>
                                $payload['product_id'],

                            'markup_type' =>
                                $payload['markup_type'],

                            'markup_amount' =>
                                $payload['markup_amount'],

                            'selling_price_override' =>
                                filled(
                                    $payload['selling_price_override']
                                    ?? null
                                )
                                    ? $payload['selling_price_override']
                                    : null,

                            'last_cost_price' =>
                                $supplierProduct->cost_price,

                            'is_active' =>
                                $payload['is_active'],

                            'last_price_synced_at' =>
                                now(),
                        ]
                    );
            }
        );
    }

    /**
     * Menghapus mapping tanpa menghapus produk supplier.
     */
    public function removeMapping(
        SupplierProduct $supplierProduct
    ): void {
        $supplierProduct
            ->mapping()
            ->delete();
    }
}