<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSupplierProductRequest;
use App\Http\Requests\Admin\UpdateSupplierProductRequest;
use App\Http\Requests\Admin\UpsertProductSupplierMappingRequest;
use App\Models\Product;
use App\Models\SupplierProduct;
use App\Services\DigiflazzProductSyncService;
use App\Services\DigiflazzService;
use App\Services\SupplierProductService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class SupplierProductController extends Controller
{
    /**
     * Menampilkan daftar produk supplier.
     */
    public function index(
        Request $request
    ): View {
        $query =
            SupplierProduct::query()
                ->with([
                    'mapping.product.game',
                ])
                ->when(
                    $request->filled(
                        'search'
                    ),
                    function (Builder $query) use ($request): void {
                        $keyword =
                            trim(
                                $request
                                    ->string(
                                        'search'
                                    )
                                    ->toString()
                            );

                        $query->where(
                            function (Builder $query) use ($keyword): void {
                                $query
                                    ->where(
                                        'supplier_sku',
                                        'ilike',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'product_name',
                                        'ilike',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'brand',
                                        'ilike',
                                        "%{$keyword}%"
                                    )
                                    ->orWhere(
                                        'category',
                                        'ilike',
                                        "%{$keyword}%"
                                    );
                            }
                        );
                    }
                )
                ->when(
                    $request->filled(
                        'mapping_status'
                    ),
                    function (Builder $query) use ($request): void {
                        $mappingStatus =
                            $request
                                ->string(
                                    'mapping_status'
                                )
                                ->toString();

                        if ($mappingStatus === 'mapped') {
                            $query->whereHas(
                                'mapping'
                            );
                        }

                        if ($mappingStatus === 'unmapped') {
                            $query->whereDoesntHave(
                                'mapping'
                            );
                        }
                    }
                )
                ->when(
                    $request->filled(
                        'status'
                    ),
                    function (Builder $query) use ($request): void {
                        $query->where(
                            'is_active',
                            $request
                                ->string(
                                    'status'
                                )
                                ->toString()
                            ===
                            'active'
                        );
                    }
                )
                ->latest(
                    'id'
                );

        $supplierProducts =
            $query
                ->paginate(
                    15
                )
                ->withQueryString();

        $stats =
            [
                'total' =>
                    SupplierProduct::query()
                        ->count(),

                'active' =>
                    SupplierProduct::query()
                        ->where(
                            'is_active',
                            true
                        )
                        ->count(),

                'mapped' =>
                    SupplierProduct::query()
                        ->whereHas(
                            'mapping'
                        )
                        ->count(),

                'unmapped' =>
                    SupplierProduct::query()
                        ->whereDoesntHave(
                            'mapping'
                        )
                        ->count(),

                'last_synced_at' =>
                    SupplierProduct::query()
                        ->where(
                            'supplier',
                            SupplierProduct::SUPPLIER_DIGIFLAZZ
                        )
                        ->whereNotNull(
                            'last_synced_at'
                        )
                        ->latest(
                            'last_synced_at'
                        )
                        ->value(
                            'last_synced_at'
                        ),
            ];

        $localProducts =
            Product::query()
                ->with([
                    'game',
                    'supplierMapping',
                ])
                ->orderBy(
                    'game_id'
                )
                ->orderBy(
                    'name'
                )
                ->get()
                ->map(
                    function (Product $product): array {
                        return [
                            'id' =>
                                $product->id,

                            'label' =>
                                ($product->game?->name ?? 'Tanpa Game')
                                .' — '
                                .$product->name
                                .' ['
                                .$product->sku
                                .']',

                            'already_mapped' =>
                                $product->supplierMapping !== null,
                        ];
                    }
                )
                ->values()
                ->all();

        $supplierProductData =
            $supplierProducts
                ->getCollection()
                ->mapWithKeys(
                    function (SupplierProduct $supplierProduct): array {
                        $mapping =
                            $supplierProduct->mapping;

                        return [
                            $supplierProduct->id => [
                                'id' =>
                                    $supplierProduct->id,

                                'update_url' =>
                                    route(
                                        'admin.supplier-products.update',
                                        $supplierProduct
                                    ),

                                'mapping_url' =>
                                    route(
                                        'admin.supplier-products.mapping.store',
                                        $supplierProduct
                                    ),

                                'supplier' =>
                                    $supplierProduct->supplier,

                                'supplier_sku' =>
                                    $supplierProduct->supplier_sku,

                                'product_name' =>
                                    $supplierProduct->product_name,

                                'category' =>
                                    $supplierProduct->category
                                    ??
                                    '',

                                'brand' =>
                                    $supplierProduct->brand
                                    ??
                                    '',

                                'type' =>
                                    $supplierProduct->type
                                    ??
                                    '',

                                'seller_name' =>
                                    $supplierProduct->seller_name
                                    ??
                                    '',

                                'cost_price' =>
                                    (float) $supplierProduct->cost_price,

                                'buyer_product_status' =>
                                    $supplierProduct->buyer_product_status
                                        ? '1'
                                        : '0',

                                'seller_product_status' =>
                                    $supplierProduct->seller_product_status
                                        ? '1'
                                        : '0',

                                'is_active' =>
                                    $supplierProduct->is_active
                                        ? '1'
                                        : '0',

                                'unlimited_stock' =>
                                    $supplierProduct->unlimited_stock
                                        ? '1'
                                        : '0',

                                'stock' =>
                                    $supplierProduct->stock
                                    ??
                                    '',

                                'multi' =>
                                    $supplierProduct->multi
                                        ? '1'
                                        : '0',

                                'start_cut_off' =>
                                    $supplierProduct->start_cut_off
                                    ??
                                    '',

                                'end_cut_off' =>
                                    $supplierProduct->end_cut_off
                                    ??
                                    '',

                                'description' =>
                                    $supplierProduct->description
                                    ??
                                    '',

                                'mapping' =>
                                    [
                                        'exists' =>
                                            $mapping !== null,

                                        'product_id' =>
                                            $mapping?->product_id
                                            ??
                                            '',

                                        'markup_type' =>
                                            $mapping?->markup_type
                                            ??
                                            'fixed',

                                        'markup_amount' =>
                                            (float) (
                                                $mapping?->markup_amount
                                                ??
                                                0
                                            ),

                                        'selling_price_override' =>
                                            $mapping?->selling_price_override
                                            !==
                                            null
                                                ? (float) $mapping->selling_price_override
                                                : '',

                                        'is_active' =>
                                            $mapping?->is_active
                                                ? '1'
                                                : '0',
                                    ],
                            ],
                        ];
                    }
                )
                ->all();

        return view(
            'pages.admin.supplier-products.index',
            [
                'title' =>
                    'Supplier Products - IBAYSTORE',

                'supplierProducts' =>
                    $supplierProducts,

                'supplierProductData' =>
                    $supplierProductData,

                'localProducts' =>
                    $localProducts,

                'stats' =>
                    $stats,
            ]
        );
    }

    /**
     * Sync produk Digiflazz ke supplier_products.
     */
    public function syncDigiflazz(
        DigiflazzProductSyncService $syncService
    ): RedirectResponse {
        try {
            $summary =
                $syncService->syncPrepaid();

            return back()
                ->with(
                    'success',
                    'Sync Digiflazz berhasil. '
                    .'Total API: '
                    .number_format(
                        (int) $summary[
                            'total_from_api'
                        ],
                        0,
                        ',',
                        '.'
                    )
                    .', dibuat: '
                    .number_format(
                        (int) $summary[
                            'created'
                        ],
                        0,
                        ',',
                        '.'
                    )
                    .', update: '
                    .number_format(
                        (int) $summary[
                            'updated'
                        ],
                        0,
                        ',',
                        '.'
                    )
                    .', restore: '
                    .number_format(
                        (int) $summary[
                            'restored'
                        ],
                        0,
                        ',',
                        '.'
                    )
                    .', skip: '
                    .number_format(
                        (int) $summary[
                            'skipped'
                        ],
                        0,
                        ',',
                        '.'
                    )
                    .'.'
                );
        } catch (Throwable $exception) {
            report(
                $exception
            );

            return back()
                ->with(
                    'error',
                    'Sync Digiflazz gagal: '
                    .$exception->getMessage()
                );
        }
    }

    /**
     * Cek saldo Digiflazz.
     */
    public function checkDigiflazzBalance(
        DigiflazzService $digiflazzService
    ): RedirectResponse {
        try {
            $balance =
                $digiflazzService->checkBalance();

            return back()
                ->with(
                    'success',
                    'Saldo Digiflazz saat ini: '
                    .(
                        $balance[
                            'deposit_label'
                        ]
                        ??
                        'Rp 0'
                    )
                );
        } catch (Throwable $exception) {
            report(
                $exception
            );

            return back()
                ->with(
                    'error',
                    'Cek saldo Digiflazz gagal: '
                    .$exception->getMessage()
                );
        }
    }

    /**
     * Menyimpan produk supplier manual.
     */
    public function store(
        StoreSupplierProductRequest $request
    ): RedirectResponse {
        SupplierProduct::query()
            ->create(
                $request->validated()
            );

        return back()
            ->with(
                'success',
                'Produk supplier berhasil ditambahkan.'
            );
    }

    /**
     * Memperbarui produk supplier.
     */
    public function update(
        UpdateSupplierProductRequest $request,
        SupplierProduct $supplierProduct
    ): RedirectResponse {
        $supplierProduct->update(
            $request->validated()
        );

        if ($supplierProduct->mapping) {
            $supplierProduct
                ->mapping
                ->update([
                    'last_cost_price' =>
                        $supplierProduct->cost_price,

                    'last_price_synced_at' =>
                        now(),
                ]);
        }

        return back()
            ->with(
                'success',
                'Produk supplier berhasil diperbarui.'
            );
    }

    /**
     * Menghapus produk supplier menggunakan soft delete.
     */
    public function destroy(
        SupplierProduct $supplierProduct
    ): RedirectResponse {
        $supplierProduct->delete();

        return back()
            ->with(
                'success',
                'Produk supplier berhasil dihapus.'
            );
    }

    /**
     * Membuat atau memperbarui mapping.
     */
    public function saveMapping(
        UpsertProductSupplierMappingRequest $request,
        SupplierProduct $supplierProduct,
        SupplierProductService $supplierProductService
    ): RedirectResponse {
        $supplierProductService->saveMapping(
            supplierProduct:
                $supplierProduct,
            payload:
                $request->validated()
        );

        return back()
            ->with(
                'success',
                'Mapping produk supplier berhasil disimpan.'
            );
    }

    /**
     * Menghapus mapping tanpa menghapus katalog supplier.
     */
    public function destroyMapping(
        SupplierProduct $supplierProduct,
        SupplierProductService $supplierProductService
    ): RedirectResponse {
        $supplierProductService->removeMapping(
            $supplierProduct
        );

        return back()
            ->with(
                'success',
                'Mapping produk supplier berhasil dihapus.'
            );
    }
}
