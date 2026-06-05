<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel produk top up.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('game_id')
                ->constrained('games')
                ->cascadeOnDelete();

            /**
             * SKU internal milik website.
             *
             * Contoh:
             * ml-5
             * ff-70
             * valorant-125
             */
            $table
                ->string('sku', 120)
                ->unique();

            /**
             * SKU dari supplier seperti Digiflazz.
             *
             * Untuk sementara nullable karena integrasi API
             * baru dibuat pada tahap selanjutnya.
             */
            $table
                ->string('provider_sku', 150)
                ->nullable()
                ->index();

            $table
                ->string('name', 150);

            $table
                ->text('description')
                ->nullable();

            $table
                ->string('icon', 30)
                ->nullable();

            $table
                ->string('badge', 50)
                ->nullable();

            $table
                ->string('fulfillment_type', 30)
                ->default('instant');

            $table
                ->unsignedInteger('sort_order')
                ->default(0);

            $table
                ->boolean('is_featured')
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
     * Menghapus tabel produk.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
