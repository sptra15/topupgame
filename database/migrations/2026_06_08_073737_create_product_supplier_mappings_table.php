<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat relasi produk website dengan produk supplier.
     */
    public function up(): void
    {
        Schema::create('product_supplier_mappings', function (Blueprint $table): void {
            $table->id();

            /**
             * Satu produk website hanya memiliki satu mapping supplier aktif.
             */
            $table
                ->foreignId('product_id')
                ->unique()
                ->constrained('products')
                ->cascadeOnDelete();

            /**
             * Satu SKU supplier dipetakan ke satu produk website.
             */
            $table
                ->foreignId('supplier_product_id')
                ->unique()
                ->constrained('supplier_products')
                ->cascadeOnDelete();

            /**
             * Jenis markup:
             * fixed      → tambahan nominal rupiah
             * percentage → tambahan persentase dari harga modal
             */
            $table
                ->string('markup_type', 30)
                ->default('fixed');

            $table
                ->decimal('markup_amount', 18, 2)
                ->default(0);

            /**
             * Jika diisi, harga jual hasil kalkulasi diabaikan.
             */
            $table
                ->decimal('selling_price_override', 18, 2)
                ->nullable();

            /**
             * Snapshot harga modal terakhir.
             */
            $table
                ->decimal('last_cost_price', 18, 2)
                ->default(0);

            $table
                ->boolean('is_active')
                ->default(true)
                ->index();

            $table
                ->timestamp('last_price_synced_at')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel mapping.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_supplier_mappings');
    }
};