<?php

namespace App\Support;

use Illuminate\Support\Str;

final class MidtransSnapChannel
{
    /**
     * Channel resmi Snap yang diizinkan oleh IBAYSTORE.
     *
     * Hanya channel spesifik yang digunakan agar customer tidak perlu
     * memilih ulang kelompok metode pembayaran pada popup Snap.
     *
     * @var array<int, string>
     */
    private const SUPPORTED_CHANNELS = [
        'credit_card',
        'gopay',
        'shopeepay',
        'permata_va',
        'bca_va',
        'bni_va',
        'bri_va',
        'cimb_va',
        'danamon_va',
        'bsi_va',
        'echannel',
        'other_va',
        'other_qris',
        'indomaret',
        'alfamart',
        'akulaku',
        'kredivo',
    ];

    /**
     * Alias provider_code database menuju channel resmi Snap.
     *
     * @var array<string, string>
     */
    private const CHANNEL_ALIASES = [
        /*
        |--------------------------------------------------------------------------
        | QRIS AND GOPAY
        |--------------------------------------------------------------------------
        */

        'qris' =>
            'gopay',

        'qr_code' =>
            'gopay',

        'gopay_qris' =>
            'gopay',

        'gopay' =>
            'gopay',

        'go_pay' =>
            'gopay',

        'other_qris' =>
            'other_qris',

        /*
        |--------------------------------------------------------------------------
        | SHOPEEPAY
        |--------------------------------------------------------------------------
        */

        'shopeepay' =>
            'shopeepay',

        'shopee_pay' =>
            'shopeepay',

        /*
        |--------------------------------------------------------------------------
        | VIRTUAL ACCOUNT
        |--------------------------------------------------------------------------
        */

        'bca_va' =>
            'bca_va',

        'bca_virtual_account' =>
            'bca_va',

        'bank_transfer_bca' =>
            'bca_va',

        'bni_va' =>
            'bni_va',

        'bni_virtual_account' =>
            'bni_va',

        'bank_transfer_bni' =>
            'bni_va',

        'bri_va' =>
            'bri_va',

        'bri_virtual_account' =>
            'bri_va',

        'bank_transfer_bri' =>
            'bri_va',

        'permata_va' =>
            'permata_va',

        'permata_virtual_account' =>
            'permata_va',

        'bank_transfer_permata' =>
            'permata_va',

        'cimb_va' =>
            'cimb_va',

        'cimb_virtual_account' =>
            'cimb_va',

        'bank_transfer_cimb' =>
            'cimb_va',

        'danamon_va' =>
            'danamon_va',

        'danamon_virtual_account' =>
            'danamon_va',

        'bank_transfer_danamon' =>
            'danamon_va',

        'bsi_va' =>
            'bsi_va',

        'bsi_virtual_account' =>
            'bsi_va',

        'bank_transfer_bsi' =>
            'bsi_va',

        'other_va' =>
            'other_va',

        'other_virtual_account' =>
            'other_va',

        /*
        |--------------------------------------------------------------------------
        | MANDIRI BILL PAYMENT
        |--------------------------------------------------------------------------
        */

        'echannel' =>
            'echannel',

        'mandiri_bill' =>
            'echannel',

        'mandiri_bill_payment' =>
            'echannel',

        /*
        |--------------------------------------------------------------------------
        | CREDIT CARD
        |--------------------------------------------------------------------------
        */

        'credit_card' =>
            'credit_card',

        'card' =>
            'credit_card',

        /*
        |--------------------------------------------------------------------------
        | RETAIL OUTLET
        |--------------------------------------------------------------------------
        */

        'indomaret' =>
            'indomaret',

        'alfamart' =>
            'alfamart',

        /*
        |--------------------------------------------------------------------------
        | PAYLATER
        |--------------------------------------------------------------------------
        */

        'akulaku' =>
            'akulaku',

        'kredivo' =>
            'kredivo',
    ];

    /**
     * Alias generik tidak boleh digunakan karena dapat menampilkan
     * beberapa pilihan lagi pada popup Snap.
     *
     * @var array<int, string>
     */
    private const GENERIC_CHANNELS = [
        'bank_transfer',
        'store',
    ];

    /**
     * Menormalkan provider_code yang berasal dari database atau form.
     */
    public static function normalize(
        ?string $providerCode
    ): string {
        return Str::lower(
            trim(
                (string) $providerCode
            )
        );
    }

    /**
     * Memeriksa apakah provider_code masih terlalu umum.
     */
    public static function isGeneric(
        ?string $providerCode
    ): bool {
        return in_array(
            self::normalize(
                $providerCode
            ),
            self::GENERIC_CHANNELS,
            true
        );
    }

    /**
     * Mengubah provider_code menjadi channel Snap spesifik.
     *
     * Null dikembalikan jika provider_code kosong, generik,
     * atau belum didukung oleh konfigurasi website.
     */
    public static function resolve(
        ?string $providerCode
    ): ?string {
        $normalizedCode = self::normalize(
            $providerCode
        );

        if (
            $normalizedCode === ''
            || self::isGeneric(
                $normalizedCode
            )
        ) {
            return null;
        }

        $resolvedChannel =
            self::CHANNEL_ALIASES[
                $normalizedCode
            ]
            ??
            $normalizedCode;

        return in_array(
            $resolvedChannel,
            self::SUPPORTED_CHANNELS,
            true
        )
            ? $resolvedChannel
            : null;
    }

    /**
     * Memeriksa apakah provider_code dapat digunakan pada Snap.
     */
    public static function supports(
        ?string $providerCode
    ): bool {
        return self::resolve(
            $providerCode
        ) !== null;
    }
}
