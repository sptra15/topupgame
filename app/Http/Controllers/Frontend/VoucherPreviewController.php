<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PreviewVoucherRequest;
use App\Models\Product;
use App\Services\ProductPricingService;
use App\Services\VoucherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class VoucherPreviewController extends Controller
{
    /**
     * Menampilkan preview voucher tanpa mencatat redemption.
     *
     * Harga yang dipakai sesuai status customer:
     * - guest / user → harga regular
     * - member       → harga member jika tersedia
     *
     * Validasi final tetap dilakukan kembali saat checkout.
     */
    public function __invoke(
        PreviewVoucherRequest $request,
        VoucherService $voucherService,
        ProductPricingService $productPricingService
    ): JsonResponse {
        $validated = $request->validated();

        $product = Product::query()
            ->with([
                'game.category',
            ])
            ->whereKey(
                $validated['product_id']
            )
            ->where(
                'is_active',
                true
            )
            ->first();

        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' =>
                    'Produk tidak ditemukan atau sedang tidak aktif.',
            ]);
        }

        if (
            ! $product->game
            || ! $product->game->is_active
        ) {
            throw ValidationException::withMessages([
                'product_id' =>
                    'Game sedang tidak aktif.',
            ]);
        }

        if (
            ! $product->game->category
            || ! $product->game->category->is_active
        ) {
            throw ValidationException::withMessages([
                'product_id' =>
                    'Kategori game sedang tidak aktif.',
            ]);
        }

        $resolvedPrice = $productPricingService
            ->resolveForUser(
                product:
                    $product,

                user:
                    $request->user(),
            );

        $price = $resolvedPrice[
            'price'
        ];

        $subtotal = (float) $price
            ->selling_price;

        $evaluation = $voucherService
            ->evaluate(
                voucherCode:
                    $validated['voucher_code'],

                user:
                    $request->user(),

                customerEmail:
                    $validated['customer_email'],

                subtotal:
                    $subtotal,

                lockForUpdate:
                    false,
            );

        $voucher = $evaluation[
            'voucher'
        ];

        return response()->json([
            'message' =>
                'Voucher berhasil digunakan.',

            'data' => [
                'voucher_code' =>
                    $voucher?->code,

                'voucher_name' =>
                    $voucher?->name,

                'audience' =>
                    $voucher?->audience,

                'discount_type' =>
                    $voucher?->discount_type,

                'discount_value' =>
                    $voucher
                        ? (float) $voucher
                            ->discount_value
                        : 0,

                'price_type' =>
                    $resolvedPrice[
                        'price_type'
                    ],

                'is_member_price' =>
                    $resolvedPrice[
                        'is_member_price'
                    ],

                'subtotal' =>
                    $subtotal,

                'discount_amount' =>
                    (float) $evaluation[
                        'discount_amount'
                    ],

                'subtotal_after_discount' =>
                    max(
                        $subtotal
                        - (float) $evaluation[
                            'discount_amount'
                        ],
                        0
                    ),
            ],
        ]);
    }
}
