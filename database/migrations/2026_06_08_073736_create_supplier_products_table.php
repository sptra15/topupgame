<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel katalog produk milik supplier.
     */
    public function up(): void
    {
        Schema::create('supplier_products', function (Blueprint $table): void {
            $table->id();

            /**
             * Supplier disimpan sebagai string agar sistem mudah
             * dikembangkan untuk provider lain pada masa depan.
             */
            $table
                ->string('supplier', 80)
                ->default('digiflazz')
                ->index();

            /**
             * SKU produk dari supplier.
             *
             * Pada Digiflazz, nilai ini nantinya berasal dari:
             * buyer_sku_code
             */
            $table
                ->string('supplier_sku', 190);

            $table
                ->string('product_name', 255);

            $table
                ->string('category', 150)
                ->nullable()
                ->index();

            $table
                ->string('brand', 150)
                ->nullable()
                ->index();

            $table
                ->string('type', 150)
                ->nullable();

            $table
                ->string('seller_name', 190)
                ->nullable();

            /**
             * Harga modal dari supplier.
             */
            $table
                ->decimal('cost_price', 18, 2)
                ->default(0);

            /**
             * Status produk dari sisi buyer dan seller.
             */
            $table
                ->boolean('buyer_product_status')
                ->default(true)
                ->index();

            $table
                ->boolean('seller_product_status')
                ->default(true)
                ->index();

            /**
             * Status lokal.
             *
             * Admin dapat menonaktifkan produk supplier tanpa
             * mengubah data yang diterima dari API.
             */
            $table
                ->boolean('is_active')
                ->default(true)
                ->index();

            $table
                ->boolean('unlimited_stock')
                ->default(false);

            $table
                ->integer('stock')
                ->nullable();

            $table
                ->boolean('multi')
                ->default(false);

            $table
                ->string('start_cut_off', 20)
                ->nullable();

            $table
                ->string('end_cut_off', 20)
                ->nullable();

            $table
                ->text('description')
                ->nullable();

            /**
             * Menyimpan payload asli dari API supplier.
             *
             * Berguna ketika terdapat field baru dari provider.
             */
            $table
                ->json('raw_payload')
                ->nullable();

            $table
                ->timestamp('last_synced_at')
                ->nullable()
                ->index();

            $table->timestamps();
            $table->softDeletes();

            $table->unique([
                'supplier',
                'supplier_sku',
            ]);
        });
    }

    /**
     * Menghapus tabel katalog supplier.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_products');
    }
};