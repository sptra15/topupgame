<?php

namespace Tests\Feature;

use App\Models\PaymentMethod;
use App\Support\MidtransSnapChannel;
use Database\Seeders\PaymentMethodSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentMethodSeederRegressionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Menjalankan seeder payment method sebelum setiap test.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(
            PaymentMethodSeeder::class
        );
    }

    /**
     * Memastikan metode pembayaran utama yang didukung Snap
     * tetap tersedia dan aktif setelah seeder dijalankan.
     */
    public function test_supported_midtrans_payment_methods_are_active(): void
    {
        $expectedPaymentMethods = [
            'qris' => [
                'provider_code' =>
                    'qris',

                'resolved_channel' =>
                    'gopay',
            ],

            'gopay' => [
                'provider_code' =>
                    'gopay',

                'resolved_channel' =>
                    'gopay',
            ],

            'bca_va' => [
                'provider_code' =>
                    'bank_transfer_bca',

                'resolved_channel' =>
                    'bca_va',
            ],

            'bri_va' => [
                'provider_code' =>
                    'bank_transfer_bri',

                'resolved_channel' =>
                    'bri_va',
            ],

            'bni_va' => [
                'provider_code' =>
                    'bank_transfer_bni',

                'resolved_channel' =>
                    'bni_va',
            ],
        ];

        foreach (
            $expectedPaymentMethods
            as
            $code =>
            $expected
        ) {
            /** @var PaymentMethod $paymentMethod */
            $paymentMethod = PaymentMethod::query()
                ->where(
                    'code',
                    $code
                )
                ->firstOrFail();

            self::assertTrue(
                $paymentMethod->is_active,
                'Payment method ['.$code.'] seharusnya aktif.'
            );

            self::assertSame(
                'midtrans',
                $paymentMethod->provider,
                'Payment method ['.$code.'] seharusnya memakai Midtrans.'
            );

            self::assertSame(
                $expected['provider_code'],
                $paymentMethod->provider_code,
                'Provider code payment method ['.$code.'] tidak sesuai.'
            );

            self::assertTrue(
                $paymentMethod
                    ->hasSupportedMidtransSnapChannel(),
                'Payment method ['.$code.'] seharusnya didukung oleh resolver Snap.'
            );

            self::assertSame(
                $expected['resolved_channel'],
                $paymentMethod
                    ->resolvedMidtransSnapChannel(),
                'Resolved channel payment method ['.$code.'] tidak sesuai.'
            );
        }
    }

    /**
     * Memastikan DANA dan OVO tetap tersimpan sebagai referensi,
     * tetapi tidak aktif selama channel Snap belum didukung.
     */
    public function test_unsupported_ewallet_methods_are_stored_but_inactive(): void
    {
        foreach (
            [
                'dana',
                'ovo',
            ]
            as
            $code
        ) {
            /** @var PaymentMethod $paymentMethod */
            $paymentMethod = PaymentMethod::query()
                ->where(
                    'code',
                    $code
                )
                ->firstOrFail();

            self::assertFalse(
                $paymentMethod->is_active,
                'Payment method ['.$code.'] harus tetap nonaktif.'
            );

            self::assertSame(
                'midtrans',
                $paymentMethod->provider
            );

            self::assertFalse(
                MidtransSnapChannel::supports(
                    $paymentMethod->provider_code
                ),
                'Payment method ['.$code.'] belum boleh didukung oleh resolver Snap.'
            );

            self::assertFalse(
                $paymentMethod
                    ->hasSupportedMidtransSnapChannel(),
                'Payment method ['.$code.'] belum boleh lolos validasi model.'
            );
        }
    }

    /**
     * Memastikan manual transfer tetap tersimpan tetapi nonaktif.
     *
     * Checkout otomatis saat ini hanya menggunakan metode Midtrans
     * dengan channel Snap spesifik atau saldo wallet internal.
     */
    public function test_manual_transfer_is_stored_but_inactive(): void
    {
        /** @var PaymentMethod $paymentMethod */
        $paymentMethod = PaymentMethod::query()
            ->where(
                'code',
                'manual_transfer'
            )
            ->firstOrFail();

        self::assertFalse(
            $paymentMethod->is_active
        );

        self::assertSame(
            'manual',
            $paymentMethod->provider
        );

        self::assertNull(
            $paymentMethod->provider_code
        );

        self::assertFalse(
            $paymentMethod
                ->hasSupportedMidtransSnapChannel()
        );
    }

    /**
     * Seeder memakai updateOrCreate(), sehingga aman dijalankan
     * berulang kali tanpa membuat data duplikat.
     */
    public function test_seeder_is_idempotent(): void
    {
        $initialCount = PaymentMethod::query()
            ->count();

        $this->seed(
            PaymentMethodSeeder::class
        );

        $countAfterSecondSeed = PaymentMethod::query()
            ->count();

        self::assertSame(
            8,
            $initialCount
        );

        self::assertSame(
            $initialCount,
            $countAfterSecondSeed,
            'Seeder tidak boleh membuat payment method duplikat.'
        );

        self::assertSame(
            1,
            PaymentMethod::query()
                ->where(
                    'code',
                    'qris'
                )
                ->count()
        );

        self::assertSame(
            1,
            PaymentMethod::query()
                ->where(
                    'code',
                    'bca_va'
                )
                ->count()
        );
    }

    /**
     * Memastikan jumlah metode aktif sesuai baseline checkout.
     *
     * Aktif:
     *
     * - QRIS
     * - GoPay
     * - BCA Virtual Account
     * - BRI Virtual Account
     * - BNI Virtual Account
     */
    public function test_only_supported_baseline_payment_methods_are_active(): void
    {
        $activeCodes = PaymentMethod::query()
            ->where(
                'is_active',
                true
            )
            ->orderBy(
                'sort_order'
            )
            ->pluck(
                'code'
            )
            ->all();

        self::assertSame(
            [
                'qris',
                'gopay',
                'bca_va',
                'bri_va',
                'bni_va',
            ],
            $activeCodes
        );
    }
}
