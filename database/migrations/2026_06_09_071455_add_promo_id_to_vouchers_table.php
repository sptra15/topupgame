<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan relasi opsional voucher menuju promo.
     *
     * Migration aman untuk database lama karena kolom hanya
     * ditambahkan apabila belum tersedia.
     */
    public function up(): void
    {
        if (
            Schema::hasColumn(
                'vouchers',
                'promo_id'
            )
        ) {
            return;
        }

        Schema::table('vouchers', function (Blueprint $table): void {
            $table
                ->foreignId('promo_id')
                ->nullable()
                ->after('id')
                ->constrained('promos')
                ->nullOnDelete();

            $table->index([
                'promo_id',
                'is_active',
            ]);
        });
    }

    /**
     * Menghapus relasi voucher menuju promo.
     */
    public function down(): void
    {
        if (
            ! Schema::hasColumn(
                'vouchers',
                'promo_id'
            )
        ) {
            return;
        }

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
