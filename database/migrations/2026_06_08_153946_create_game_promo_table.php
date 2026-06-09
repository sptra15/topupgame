<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pivot penghubung game dan promo.
     *
     * Satu promo dapat berlaku untuk beberapa game.
     * Satu game dapat memiliki beberapa promo.
     */
    public function up(): void
    {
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
     * Menghapus tabel pivot game dan promo.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_promo');
    }
};
