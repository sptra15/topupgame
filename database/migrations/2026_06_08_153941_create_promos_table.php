<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel campaign promo.
     */
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table): void {
            $table->id();

            /**
             * Judul utama campaign.
             */
            $table
                ->string('title', 190);

            /**
             * Judul pendek untuk card promo.
             */
            $table
                ->string('short_title', 120)
                ->nullable();

            /**
             * URL slug yang digunakan untuk identifikasi promo.
             */
            $table
                ->string('slug', 190)
                ->unique();

            /**
             * Kategori label untuk tampilan.
             *
             * Contoh:
             * Game Discount
             * Cashback
             * Member Promo
             */
            $table
                ->string('category_label', 120)
                ->nullable();

            $table
                ->text('description');

            /**
             * Emoji atau ikon sederhana.
             */
            $table
                ->string('icon', 30)
                ->default('🎁');

            /**
             * Class Tailwind gradient.
             *
             * Contoh:
             * from-violet-600 via-indigo-800 to-slate-950
             */
            $table
                ->string('banner_gradient', 255)
                ->default('from-violet-600 via-indigo-800 to-slate-950');

            /**
             * Badge tambahan pada card.
             *
             * Contoh:
             * Hot Promo
             * Limited
             * New
             */
            $table
                ->string('badge_text', 80)
                ->nullable();

            /**
             * Target audience campaign:
             * - all
             * - guest
             * - user
             * - member
             */
            $table
                ->string('audience', 30)
                ->default('all')
                ->index();

            /**
             * Syarat dan ketentuan disimpan sebagai array JSON.
             */
            $table
                ->json('terms')
                ->nullable();

            /**
             * is_public:
             * tampil atau tidak pada halaman /promo.
             *
             * is_active:
             * status operasional campaign.
             */
            $table
                ->boolean('is_public')
                ->default(true)
                ->index();

            $table
                ->boolean('is_active')
                ->default(true)
                ->index();

            /**
             * Periode tampil campaign.
             */
            $table
                ->timestamp('starts_at')
                ->nullable()
                ->index();

            $table
                ->timestamp('ends_at')
                ->nullable()
                ->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Menghapus tabel promos.
     */
    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
