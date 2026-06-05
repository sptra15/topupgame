<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel kategori game.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->id();

            $table
                ->string('name', 100);

            $table
                ->string('slug', 120)
                ->unique();

            $table
                ->string('icon', 30)
                ->nullable();

            $table
                ->text('description')
                ->nullable();

            $table
                ->unsignedInteger('sort_order')
                ->default(0);

            $table
                ->boolean('is_active')
                ->default(true)
                ->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Menghapus tabel kategori.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};