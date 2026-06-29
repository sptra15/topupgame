<?php

namespace App\Services;

use App\Models\ApiIntegration;
use App\Models\ProductSupplierMapping;
use App\Models\SupplierProduct;
use Illuminate\Support\Facades\DB;
use Throwable;

class DigiflazzProductSyncService
{
    public function __construct(
        private readonly DigiflazzService $digiflazzService
    ) {
        //
    }

    /**
     * Sync produk prepaid Digiflazz ke supplier_products.
     *
     * @return array<string, mixed>
     *
     * @throws Throwable
     */
    public function syncPrepaid(
        ?ApiIntegration $integration = null
    ): array {
        $integration =
            $integration
            ?: $this->digiflazzService->activeIntegration();

        $products =
            $this->digiflazzService->priceList(
                integration:
                    $integration,
                cmd:
                    'prepaid'
            );

        $summary =
            [
                'total_from_api' =>
                    count(
                        $products
                    ),

                'created' =>
                    0,

                'updated' =>
                    0,

                'restored' =>
                    0,

                'skipped' =>
                    0,

                'mapping_price_updated' =>
                    0,

                'synced_at' =>
                    now()
                        ->timezone(
                            'Asia/Jakarta'
                        )
                        ->format(
                            'd M Y, H:i'
                        )
                    .' WIB',
            ];

        DB::transaction(
            function () use ($products, &$summary): void {
                foreach ($products as $rawProduct) {
                    $payload =
                        $this->normalizeProduct(
                            rawProduct:
                                $rawProduct
                        );

                    if ($payload === null) {
                        $summary[
                            'skipped'
                        ]++;

                        continue;
                    }

                    $supplierProduct =
                        SupplierProduct::withTrashed()
                            ->where(
                                'supplier',
                                SupplierProduct::SUPPLIER_DIGIFLAZZ
                            )
                            ->where(
                                'supplier_sku',
                                $payload[
                                    'supplier_sku'
                                ]
                            )
                            ->first();

                    if (! $supplierProduct) {
                        SupplierProduct::query()
                            ->create(
                                $payload
                            );

                        $summary[
                            'created'
                        ]++;

                        continue;
                    }

                    $wasTrashed =
                        $supplierProduct->trashed();

                    if ($wasTrashed) {
                        $supplierProduct->restore();

                        $summary[
                            'restored'
                        ]++;
                    }

                    $oldCostPrice =
                        (float) $supplierProduct->cost_price;

                    $supplierProduct->fill(
                        $this->payloadForUpdate(
                            payload:
                                $payload
                        )
                    );

                    if ($supplierProduct->isDirty()) {
                        $supplierProduct->save();

                        $summary[
                            'updated'
                        ]++;
                    }

                    $newCostPrice =
                        (float) $supplierProduct->cost_price;

                    if (
                        $oldCostPrice
                        !==
                        $newCostPrice
                    ) {
                        $updatedMappings =
                            ProductSupplierMapping::query()
                                ->where(
                                    'supplier_product_id',
                                    $supplierProduct->id
                                )
                                ->update([
                                    'last_cost_price' =>
                                        $newCostPrice,

                                    'last_price_synced_at' =>
                                        now(),
                                ]);

                        $summary[
                            'mapping_price_updated'
                        ] += $updatedMappings;
                    }
                }
            }
        );

        return $summary;
    }

    /**
     * Normalisasi payload Digiflazz ke struktur supplier_products.
     *
     * @return array<string, mixed>|null
     */
    private function normalizeProduct(
        array $rawProduct
    ): ?array {
        $sku =
            strtoupper(
                trim(
                    (string) data_get(
                        $rawProduct,
                        'buyer_sku_code',
                        ''
                    )
                )
            );

        $productName =
            trim(
                (string) data_get(
                    $rawProduct,
                    'product_name',
                    ''
                )
            );

        if (
            $sku === ''
            ||
            $productName === ''
        ) {
            return null;
        }

        $buyerStatus =
            $this->boolValue(
                value:
                    data_get(
                        $rawProduct,
                        'buyer_product_status',
                        true
                    )
            );

        $sellerStatus =
            $this->boolValue(
                value:
                    data_get(
                        $rawProduct,
                        'seller_product_status',
                        true
                    )
            );

        return [
            'supplier' =>
                SupplierProduct::SUPPLIER_DIGIFLAZZ,

            'supplier_sku' =>
                $sku,

            'product_name' =>
                $productName,

            'category' =>
                $this->nullableString(
                    value:
                        data_get(
                            $rawProduct,
                            'category'
                        )
                ),

            'brand' =>
                $this->nullableString(
                    value:
                        data_get(
                            $rawProduct,
                            'brand'
                        )
                ),

            'type' =>
                $this->nullableString(
                    value:
                        data_get(
                            $rawProduct,
                            'type'
                        )
                ),

            'seller_name' =>
                $this->nullableString(
                    value:
                        data_get(
                            $rawProduct,
                            'seller_name'
                        )
                ),

            'cost_price' =>
                (float) data_get(
                    $rawProduct,
                    'price',
                    0
                ),

            'buyer_product_status' =>
                $buyerStatus,

            'seller_product_status' =>
                $sellerStatus,

            /**
             * is_active adalah status lokal admin.
             * Saat create pertama, ikuti status supplier.
             * Saat update, nilai lama tidak ditimpa.
             */
            'is_active' =>
                $buyerStatus
                &&
                $sellerStatus,

            'unlimited_stock' =>
                $this->boolValue(
                    value:
                        data_get(
                            $rawProduct,
                            'unlimited_stock',
                            false
                        )
                ),

            'stock' =>
                $this->nullableInteger(
                    value:
                        data_get(
                            $rawProduct,
                            'stock'
                        )
                ),

            'multi' =>
                $this->boolValue(
                    value:
                        data_get(
                            $rawProduct,
                            'multi',
                            false
                        )
                ),

            'start_cut_off' =>
                $this->nullableString(
                    value:
                        data_get(
                            $rawProduct,
                            'start_cut_off'
                        )
                ),

            'end_cut_off' =>
                $this->nullableString(
                    value:
                        data_get(
                            $rawProduct,
                            'end_cut_off'
                        )
                ),

            'description' =>
                $this->nullableString(
                    value:
                        data_get(
                            $rawProduct,
                            'desc'
                        )
                ),

            'raw_payload' =>
                $rawProduct,

            'last_synced_at' =>
                now(),
        ];
    }

    /**
     * Payload update tidak menimpa is_active lokal.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function payloadForUpdate(
        array $payload
    ): array {
        unset(
            $payload[
                'is_active'
            ]
        );

        return $payload;
    }

    private function boolValue(
        mixed $value
    ): bool {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (int) $value === 1;
        }

        $value =
            strtolower(
                trim(
                    (string) $value
                )
            );

        return in_array(
            $value,
            [
                '1',
                'true',
                'yes',
                'y',
                'active',
                'aktif',
            ],
            true
        );
    }

    private function nullableString(
        mixed $value
    ): ?string {
        $value =
            trim(
                (string) (
                    $value
                    ??
                    ''
                )
            );

        return $value !== ''
            ? $value
            : null;
    }

    private function nullableInteger(
        mixed $value
    ): ?int {
        if (
            $value === null
            ||
            $value === ''
        ) {
            return null;
        }

        return (int) $value;
    }
}
