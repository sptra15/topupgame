<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel histori pengajuan upgrade member.
     */
    public function up(): void
    {
        Schema::create('member_upgrade_requests', function (Blueprint $table): void {
            $table->id();

            /**
             * User yang mengajukan upgrade.
             */
            $table
                ->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            /**
             * Status:
             * pending
             * approved
             * rejected
             * cancelled
             */
            $table
                ->string('status', 30)
                ->default('pending')
                ->index();

            /**
             * Catatan opsional dari user.
             */
            $table
                ->text('request_note')
                ->nullable();

            /**
             * Admin atau super admin yang melakukan review.
             */
            $table
                ->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            /**
             * Catatan hasil review.
             */
            $table
                ->text('reviewer_note')
                ->nullable();

            /**
             * Member dapat dibuat lifetime atau memiliki batas waktu.
             */
            $table
                ->timestamp('member_expires_at')
                ->nullable();

            $table
                ->timestamp('reviewed_at')
                ->nullable()
                ->index();

            $table->timestamps();

            $table->index([
                'user_id',
                'status',
            ]);
        });
    }

    /**
     * Menghapus tabel pengajuan member.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'member_upgrade_requests'
        );
    }
};
