<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        if (Schema::hasTable('customer_testimonials')) {
            return;
        }

        Schema::create('customer_testimonials', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('transaction_id')
                ->unique()
                ->constrained('transactions')
                ->cascadeOnDelete();

            $table
                ->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table
                ->foreignId('game_id')
                ->constrained('games')
                ->cascadeOnDelete();

            $table
                ->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table
                ->unsignedTinyInteger('rating')
                ->default(5)
                ->index();

            $table
                ->string('customer_name', 120)
                ->nullable();

            $table
                ->boolean('show_customer_name')
                ->default(true);

            $table
                ->string('title', 160)
                ->nullable();

            $table
                ->text('message');

            /**
             * pending  = baru dikirim customer
             * approved = disetujui admin
             * rejected = ditolak admin
             * hidden   = disembunyikan admin
             */
            $table
                ->string('status', 30)
                ->default('pending')
                ->index();

            $table
                ->boolean('is_featured')
                ->default(false)
                ->index();

            $table
                ->boolean('show_on_homepage')
                ->default(false)
                ->index();

            $table
                ->boolean('show_on_game')
                ->default(false)
                ->index();

            $table
                ->boolean('show_on_product')
                ->default(false)
                ->index();

            $table
                ->unsignedInteger('display_order')
                ->default(0)
                ->index();

            $table
                ->text('admin_note')
                ->nullable();

            $table
                ->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table
                ->timestamp('reviewed_at')
                ->nullable();

            $table
                ->timestamp('published_at')
                ->nullable()
                ->index();

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'status',
                'show_on_homepage',
                'display_order',
            ]);

            $table->index([
                'game_id',
                'status',
                'show_on_game',
            ]);

            $table->index([
                'product_id',
                'status',
                'show_on_product',
            ]);
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_testimonials');
    }
};
