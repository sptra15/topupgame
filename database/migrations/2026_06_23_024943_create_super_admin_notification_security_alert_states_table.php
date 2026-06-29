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
        Schema::create('super_admin_notification_security_alert_states', function (Blueprint $table): void {
            $table->id();

            $table
                ->string('alert_id', 190)
                ->unique();

            $table
                ->boolean('is_resolved')
                ->default(false);

            $table
                ->foreignId('resolved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table
                ->timestamp('resolved_at')
                ->nullable();

            $table
                ->text('admin_note')
                ->nullable();

            $table
                ->json('metadata_json')
                ->nullable();

            $table->timestamps();

            $table->index([
                'is_resolved',
                'resolved_at',
            ], 'super_admin_notification_security_alert_state_resolved_index');

            $table->index([
                'resolved_by',
                'resolved_at',
            ], 'super_admin_notification_security_alert_state_user_index');
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('super_admin_notification_security_alert_states');
    }
};
