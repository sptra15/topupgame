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
        Schema::create('super_admin_notification_states', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table
                ->string('notification_id', 190);

            $table
                ->boolean('is_read')
                ->default(false);

            $table
                ->timestamp('read_at')
                ->nullable();

            $table
                ->timestamp('dismissed_at')
                ->nullable();

            $table
                ->json('metadata_json')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'user_id',
                'notification_id',
            ], 'super_admin_notification_states_unique');

            $table->index([
                'user_id',
                'is_read',
            ], 'super_admin_notification_states_read_index');

            $table->index([
                'user_id',
                'dismissed_at',
            ], 'super_admin_notification_states_dismissed_index');
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('super_admin_notification_states');
    }
};
