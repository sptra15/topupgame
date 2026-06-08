<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan relasi opsional voucher ke promo.
     *
     * Voucher lama tetap berfungsi karena promo_id nullable.
     */
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table): void {
            $table
                ->foreignId('promo_id')
                ->nullable()
                ->constrained('promos')
                ->nullOnDelete();

            $table->index([
                'promo_id',
                'is_active',
            ]);
        });
    }

    /**
     * Menghapus relasi voucher ke promo.
     */
    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table): void {
            $table->dropIndex([
                'promo_id',
                'is_active',
            ]);

            $table->dropConstrainedForeignId(
                'promo_id'
            );
        });
    }
};
