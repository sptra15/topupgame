<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel metode pembayaran.
     */
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table): void {
            $table->id();

            /**
             * Kode internal website.
             *
             * Contoh:
             * qris
             * gopay
             * dana
             * bca_va
             */
            $table
                ->string('code', 80)
                ->unique();

            $table
                ->string('name', 120);

            /**
             * Kelompok metode pembayaran.
             *
             * Nilai awal:
             * qris
             * ewallet
             * virtual_account
             * retail
             * manual
             */
            $table
                ->string('group_name', 50)
                ->index();

            $table
                ->text('description')
                ->nullable();

            $table
                ->string('icon', 30)
                ->nullable();

            /**
             * Payment gateway.
             *
             * Nilai awal:
             * midtrans
             * manual
             */
            $table
                ->string('provider', 50)
                ->default('midtrans');

            /**
             * Kode channel milik provider.
             *
             * Contoh:
             * qris
             * gopay
             * bank_transfer_bca
             */
            $table
                ->string('provider_code', 120)
                ->nullable();

            /**
             * Jenis biaya admin:
             * fixed
             * percentage
             */
            $table
                ->string('fee_type', 30)
                ->default('fixed');

            /**
             * Apabila fee_type = fixed:
             * 1000 berarti Rp 1.000
             *
             * Apabila fee_type = percentage:
             * 1.5 berarti 1,5%
             */
            $table
                ->decimal('fee_amount', 18, 2)
                ->default(0);

            $table
                ->decimal('min_amount', 18, 2)
                ->nullable();

            $table
                ->decimal('max_amount', 18, 2)
                ->nullable();

            $table
                ->unsignedInteger('sort_order')
                ->default(0);

            $table
                ->boolean('is_recommended')
                ->default(false)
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
     * Menghapus tabel metode pembayaran.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
