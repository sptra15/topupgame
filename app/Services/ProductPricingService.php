<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ProductPricingService
{
    /**
     * Jenis harga yang didukung.
     */
    public const PRICE_TYPE_REGULAR = 'regular';

    public const PRICE_TYPE_MEMBER = 'member';

    /**
     * Mengambil harga terbaik untuk customer.
     *
     * Alur:
     * - guest         → regular
     * - user biasa    → regular
     * - member aktif  → member jika tersedia
     * - fallback      → regular
     *
     * @return array{
     *     price: ProductPrice,
     *     price_type: string,
     *     is_member_price: bool
     * }
     *
     * @throws ValidationException
     */
    public function resolveForUser(
        Product $product,
        ?User $user
    ): array {
        /**
         * Super admin hanya membuka dashboard customer
         * sebagai mode preview.
         *
         * Jangan gunakan harga member untuk super admin.
         */
        $shouldUseMemberPrice =
            $user !== null
            && ! $user->hasRole('super_admin')
            && $user->isMemberActive();

        if ($shouldUseMemberPrice) {
            $memberPrice = $this->findAvailablePrice(
                product: $product,
                priceType: self::PRICE_TYPE_MEMBER,
            );

            if ($memberPrice) {
                return [
                    'price' =>
                        $memberPrice,

                    'price_type' =>
                        self::PRICE_TYPE_MEMBER,

                    'is_member_price' =>
                        true,
                ];
            }
        }

        $regularPrice = $this->findAvailablePrice(
            product: $product,
            priceType: self::PRICE_TYPE_REGULAR,
        );

        if (! $regularPrice) {
            throw ValidationException::withMessages([
                'product_id' =>
                    'Harga produk belum tersedia atau sedang tidak aktif.',
            ]);
        }

        return [
            'price' =>
                $regularPrice,

            'price_type' =>
                self::PRICE_TYPE_REGULAR,

            'is_member_price' =>
                false,
        ];
    }

    /**
     * Mencari harga aktif berdasarkan tipe harga.
     */
    private function findAvailablePrice(
        Product $product,
        string $priceType
    ): ?ProductPrice {
        return $product
            ->prices()
            ->available()
            ->where(
                'price_type',
                $priceType
            )
            ->latest('id')
            ->first();
    }
}
