<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Memastikan tabel pivot game_promo tersedia.
     *
     * Migration ini diperlukan karena migration lama sebelumnya
     * tidak sengaja berisi perintah untuk mengubah tabel vouchers.
     */
    public function up(): void
    {
        if (Schema::hasTable('game_promo')) {
            return;
        }

        Schema::create('game_promo', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('game_id')
                ->constrained('games')
                ->cascadeOnDelete();

            $table
                ->foreignId('promo_id')
                ->constrained('promos')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'game_id',
                'promo_id',
            ]);
        });
    }

    /**
     * Menghapus tabel pivot saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_promo');
    }
};
