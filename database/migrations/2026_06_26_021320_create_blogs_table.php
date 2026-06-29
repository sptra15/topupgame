<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('blogs')) {
            return;
        }

        Schema::create('blogs', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('blog_category_id')
                ->nullable()
                ->constrained('blog_categories')
                ->nullOnDelete();

            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title', 180);
            $table->string('slug', 220)->unique();
            $table->string('excerpt', 500)->nullable();
            $table->longText('content');

            $table->string('type', 40)->default('news')->index();
            $table->string('status', 40)->default('draft')->index();

            $table->string('thumbnail_url', 2048)->nullable();

            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_public')->default(true)->index();

            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('scheduled_at')->nullable()->index();

            $table->unsignedBigInteger('views_count')->default(0);

            $table->unsignedInteger('reading_time_minutes')->default(1);

            $table->string('seo_title', 180)->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->string('seo_keywords', 500)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_public', 'published_at']);
            $table->index(['is_featured', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
