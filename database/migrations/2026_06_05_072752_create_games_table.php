<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel game.
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table
                ->string('name', 120);

            $table
                ->string('slug', 150)
                ->unique();

            $table
                ->string('short_name', 30)
                ->nullable();

            $table
                ->string('publisher', 120)
                ->nullable();

            $table
                ->text('description')
                ->nullable();

            $table
                ->string('icon', 30)
                ->nullable();

            $table
                ->string('gradient', 255)
                ->nullable();

            $table
                ->string('accent', 30)
                ->default('violet');

            $table
                ->string('badge', 50)
                ->nullable();

            $table
                ->string('badge_class', 255)
                ->nullable();

            $table
                ->boolean('requires_server')
                ->default(false);

            $table
                ->string('id_label', 100)
                ->default('User ID');

            $table
                ->string('id_placeholder', 150)
                ->nullable();

            $table
                ->string('server_label', 100)
                ->nullable();

            $table
                ->string('server_placeholder', 150)
                ->nullable();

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
     * Menghapus tabel game.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};