<?php

namespace Tests\Unit;

use App\Support\MidtransSnapChannel;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MidtransSnapChannelTest extends TestCase
{
    /**
     * Daftar alias provider_code yang harus berhasil dipetakan
     * menuju channel resmi Snap Midtrans.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function supportedAliasProvider(): array
    {
        return [
            'qris menggunakan channel gopay' => [
                'qris',
                'gopay',
            ],

            'alias virtual account bca dari seeder' => [
                'bank_transfer_bca',
                'bca_va',
            ],

            'alias virtual account bri dari seeder' => [
                'bank_transfer_bri',
                'bri_va',
            ],

            'alias virtual account bni dari seeder' => [
                'bank_transfer_bni',
                'bni_va',
            ],
        ];
    }

    /**
     * Memastikan setiap alias payment method dapat diarahkan
     * menuju satu channel resmi Snap secara konsisten.
     */
    #[DataProvider('supportedAliasProvider')]
    public function test_it_resolves_supported_aliases(
        string $providerCode,
        string $expectedChannel
    ): void {
        self::assertSame(
            $expectedChannel,
            MidtransSnapChannel::resolve(
                $providerCode
            )
        );
    }

    /**
     * Daftar provider_code yang harus ditolak oleh checkout otomatis.
     *
     * @return array<string, array{0: string}>
     */
    public static function unsupportedProvider(): array
    {
        return [
            'dana belum tersedia pada alur snap langsung' => [
                'dana',
            ],

            'ovo belum tersedia pada alur snap langsung' => [
                'ovo',
            ],

            'bank transfer generik harus ditolak' => [
                'bank_transfer',
            ],

            'retail store generik harus ditolak' => [
                'store',
            ],
        ];
    }

    /**
     * Memastikan metode yang belum didukung atau masih terlalu umum
     * tidak dapat lolos sebagai metode checkout.
     */
    #[DataProvider('unsupportedProvider')]
    public function test_it_rejects_unsupported_or_generic_channels(
        string $providerCode
    ): void {
        self::assertNull(
            MidtransSnapChannel::resolve(
                $providerCode
            )
        );

        self::assertFalse(
            MidtransSnapChannel::supports(
                $providerCode
            )
        );
    }
}
