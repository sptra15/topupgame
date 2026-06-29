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
        if (Schema::hasTable('media_files')) {
            return;
        }

        Schema::create('media_files', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('media_folder_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk', 40)->default('public');
            $table->string('title', 180)->nullable();
            $table->string('original_name');
            $table->string('file_name');
            $table->string('path')->unique();
            $table->string('url')->nullable();
            $table->string('mime_type', 120)->nullable();
            $table->string('extension', 20)->nullable();
            $table->string('type', 40)->default('other')->index();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_text')->nullable();
            $table->boolean('is_used')->default(false)->index();
            $table->json('metadata_json')->nullable();
            $table->timestamps();

            $table->index(['media_folder_id', 'type']);
            $table->index(['created_at', 'type']);
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_files');
    }
};
