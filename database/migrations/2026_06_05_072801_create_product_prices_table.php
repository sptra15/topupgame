<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel harga produk.
     *
     * Harga dipisahkan dari produk agar mendukung:
     * - harga regular
     * - harga member
     * - harga promo berkala
     * - histori perubahan harga
     */
    public function up(): void
    {
        Schema::create('product_prices', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            /**
             * Nilai awal:
             * regular
             *
             * Nilai tambahan pada tahap membership:
             * bronze
             * silver
             * gold
             * platinum
             */
            $table
                ->string('price_type', 30)
                ->default('regular')
                ->index();

            $table
                ->decimal('cost_price', 18, 2)
                ->default(0);

            $table
                ->decimal('selling_price', 18, 2);

            $table
                ->decimal('original_price', 18, 2)
                ->nullable();

            $table
                ->string('currency', 10)
                ->default('IDR');

            $table
                ->timestamp('starts_at')
                ->nullable();

            $table
                ->timestamp('ends_at')
                ->nullable();

            $table
                ->boolean('is_active')
                ->default(true)
                ->index();

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'product_id',
                'price_type',
                'is_active',
            ]);
        });
    }

    /**
     * Menghapus tabel harga produk.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};
