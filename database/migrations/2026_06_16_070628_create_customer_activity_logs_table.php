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
        if (Schema::hasTable('customer_activity_logs')) {
            return;
        }

        Schema::create('customer_activity_logs', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table
                ->foreignId('actor_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table
                ->string('event', 120)
                ->index();

            $table
                ->string('from_status', 50)
                ->nullable()
                ->index();

            $table
                ->string('to_status', 50)
                ->nullable()
                ->index();

            $table
                ->text('message')
                ->nullable();

            $table
                ->string('ip_address', 45)
                ->nullable();

            $table
                ->string('user_agent', 500)
                ->nullable();

            $table
                ->json('context_json')
                ->nullable();

            $table->timestamps();

            $table->index([
                'user_id',
                'event',
            ]);

            $table->index([
                'actor_user_id',
                'created_at',
            ]);

            $table->index([
                'user_id',
                'created_at',
            ]);
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_activity_logs');
    }
};