<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 120);
                $table->string('slug', 150)->unique();
                $table->string('icon', 30)->nullable();
                $table->string('description')->nullable();
                $table->string('color_class')->nullable();
                $table->unsignedInteger('sort_order')->default(0)->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        foreach ($this->defaultCategories() as $index => $category) {
            DB::table('blog_categories')->updateOrInsert(
                [
                    'slug' => Str::slug($category['name']),
                ],
                [
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'description' => $category['description'],
                    'color_class' => $category['color_class'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function defaultCategories(): array
    {
        return [
            [
                'name' => 'Game News',
                'icon' => '🎮',
                'description' => 'Update berita game terbaru.',
                'color_class' => 'border-violet-500/20 bg-violet-500/10 text-violet-300',
            ],
            [
                'name' => 'Promo',
                'icon' => '🎁',
                'description' => 'Informasi promo dan voucher.',
                'color_class' => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
            ],
            [
                'name' => 'Tutorial',
                'icon' => '📚',
                'description' => 'Panduan top up, pembayaran, dan transaksi.',
                'color_class' => 'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',
            ],
            [
                'name' => 'Membership',
                'icon' => '👑',
                'description' => 'Informasi benefit member.',
                'color_class' => 'border-amber-500/20 bg-amber-500/10 text-amber-300',
            ],
            [
                'name' => 'Update',
                'icon' => '🚀',
                'description' => 'Update fitur dan informasi website.',
                'color_class' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
            ],
        ];
    }
};
