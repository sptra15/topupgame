<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Game;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk.
     */
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with([
                'game.category',
                'regularPrice',
            ])
            ->when(
                $request->filled('search'),
                function ($query) use ($request): void {
                    $keyword = trim(
                        $request->string('search')->toString()
                    );

                    $query->where(function ($query) use ($keyword): void {
                        $query
                            ->where('sku', 'ilike', "%{$keyword}%")
                            ->orWhere('provider_sku', 'ilike', "%{$keyword}%")
                            ->orWhere('name', 'ilike', "%{$keyword}%")
                            ->orWhereHas(
                                'game',
                                function ($query) use ($keyword): void {
                                    $query->where(
                                        'name',
                                        'ilike',
                                        "%{$keyword}%"
                                    );
                                }
                            );
                    });
                }
            )
            ->when(
                $request->filled('game_id'),
                function ($query) use ($request): void {
                    $query->where(
                        'game_id',
                        $request->integer('game_id')
                    );
                }
            )
            ->when(
                $request->filled('status'),
                function ($query) use ($request): void {
                    $query->where(
                        'is_active',
                        $request->string('status')->toString() === 'active'
                    );
                }
            )
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $games = Game::query()
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => Product::query()->count(),

            'active' => Product::query()
                ->where('is_active', true)
                ->count(),

            'inactive' => Product::query()
                ->where('is_active', false)
                ->count(),

            'featured' => Product::query()
                ->where('is_featured', true)
                ->count(),

            'without_provider_sku' => Product::query()
                ->whereNull('provider_sku')
                ->count(),
        ];

        return view('pages.admin.products.index', [
            'title' => 'Product Management - IBAYSTORE',
            'products' => $products,
            'games' => $games,
            'stats' => $stats,
        ]);
    }

    /**
     * Menyimpan produk dan harga regular.
     *
     * @throws Throwable
     */
    public function store(
        StoreProductRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $product = Product::create(
                $this->productPayload($validated)
            );

            ProductPrice::create([
                'product_id' => $product->id,
                'price_type' => 'regular',
                'cost_price' => $validated['cost_price'],
                'selling_price' => $validated['selling_price'],
                'original_price' => $validated['original_price'] ?? null,
                'currency' => 'IDR',
                'starts_at' => null,
                'ends_at' => null,
                'is_active' => $validated['price_is_active'],
            ]);
        });

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk dan harga regular berhasil ditambahkan.'
            );
    }

    /**
     * Memperbarui produk dan harga regular.
     *
     * @throws Throwable
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use (
            $validated,
            $product
        ): void {
            $product->update(
                $this->productPayload($validated)
            );

            ProductPrice::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'price_type' => 'regular',
                ],
                [
                    'cost_price' => $validated['cost_price'],
                    'selling_price' => $validated['selling_price'],
                    'original_price' => $validated['original_price'] ?? null,
                    'currency' => 'IDR',
                    'starts_at' => null,
                    'ends_at' => null,
                    'is_active' => $validated['price_is_active'],
                ]
            );
        });

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk dan harga regular berhasil diperbarui.'
            );
    }

    /**
     * Mengaktifkan atau menonaktifkan produk.
     */
    public function toggle(
        Product $product
    ): RedirectResponse {
        $product->update([
            'is_active' => ! $product->is_active,
        ]);

        return back()->with(
            'success',
            'Status produk berhasil diperbarui.'
        );
    }

    /**
     * Menghapus produk menggunakan soft delete.
     */
    public function destroy(
        Product $product
    ): RedirectResponse {
        $product->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus.'
        );
    }

    /**
     * Menyiapkan payload khusus tabel products.
     *
     * @param array<string, mixed> $validated
     * @return array<string, mixed>
     */
    private function productPayload(
        array $validated
    ): array {
        return [
            'game_id' => $validated['game_id'],
            'sku' => $validated['sku'],
            'provider_sku' => $validated['provider_sku'] ?? null,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'fulfillment_type' => $validated['fulfillment_type'],
            'sort_order' => $validated['sort_order'],
            'is_featured' => $validated['is_featured'],
            'is_active' => $validated['is_active'],
        ];
    }
}
