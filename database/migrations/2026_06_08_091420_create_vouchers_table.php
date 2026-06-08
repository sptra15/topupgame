<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel voucher.
     */
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table): void {
            $table->id();

            /**
             * Kode yang dimasukkan customer saat checkout.
             *
             * Contoh:
             * GUEST10
             * USER5000
             * RAMADAN20
             */
            $table
                ->string('code', 80)
                ->unique();

            $table
                ->string('name', 150);

            $table
                ->text('description')
                ->nullable();

            /**
             * Target pengguna:
             * guest → hanya customer tanpa login
             * user  → hanya customer login
             * all   → guest dan user
             */
            $table
                ->string('audience', 30)
                ->default('all')
                ->index();

            /**
             * Jenis diskon:
             * fixed      → nominal rupiah
             * percentage → persentase
             */
            $table
                ->string('discount_type', 30);

            /**
             * Contoh:
             * fixed      = 5000
             * percentage = 10
             */
            $table
                ->decimal('discount_value', 18, 2);

            /**
             * Batas maksimal diskon untuk percentage.
             *
             * Contoh:
             * 10% maksimal Rp 5.000.
             */
            $table
                ->decimal('max_discount', 18, 2)
                ->nullable();

            /**
             * Minimal subtotal produk sebelum voucher dapat digunakan.
             */
            $table
                ->decimal('min_purchase', 18, 2)
                ->default(0);

            /**
             * Batas penggunaan total voucher.
             *
             * Null berarti tidak memiliki batas global.
             */
            $table
                ->unsignedInteger('usage_limit')
                ->nullable();

            /**
             * Penggunaan total yang sudah tercatat.
             */
            $table
                ->unsignedInteger('used_count')
                ->default(0);

            $table
                ->timestamp('starts_at')
                ->nullable()
                ->index();

            $table
                ->timestamp('ends_at')
                ->nullable()
                ->index();

            $table
                ->boolean('is_active')
                ->default(true)
                ->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Menghapus tabel voucher.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};