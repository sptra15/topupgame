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
        Schema::create('super_admin_notification_action_logs', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table
                ->string('action', 80);

            $table
                ->string('notification_id', 190)
                ->nullable();

            $table
                ->string('notification_title')
                ->nullable();

            $table
                ->string('notification_type', 80)
                ->nullable();

            $table
                ->string('notification_source', 80)
                ->nullable();

            $table
                ->string('severity', 40)
                ->nullable();

            $table
                ->unsignedInteger('total_affected')
                ->default(1);

            $table
                ->json('filters_json')
                ->nullable();

            $table
                ->json('metadata_json')
                ->nullable();

            $table
                ->string('ip_address', 45)
                ->nullable();

            $table
                ->text('user_agent')
                ->nullable();

            $table->timestamps();

            $table->index([
                'action',
                'created_at',
            ], 'super_admin_notification_action_logs_action_index');

            $table->index([
                'user_id',
                'created_at',
            ], 'super_admin_notification_action_logs_user_index');

            $table->index([
                'notification_id',
            ], 'super_admin_notification_action_logs_notification_index');

            $table->index([
                'severity',
                'created_at',
            ], 'super_admin_notification_action_logs_severity_index');
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('super_admin_notification_action_logs');
    }
};