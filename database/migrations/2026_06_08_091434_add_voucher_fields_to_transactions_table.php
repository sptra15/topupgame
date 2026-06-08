<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan referensi voucher dan snapshot kode voucher
     * ke transaksi.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table): void {
            $table
                ->foreignId('voucher_id')
                ->nullable()
                ->after('payment_method_id')
                ->constrained('vouchers')
                ->nullOnDelete();

            /**
             * Snapshot kode tetap tersimpan meskipun voucher
             * kelak dihapus oleh admin.
             */
            $table
                ->string('voucher_code', 80)
                ->nullable()
                ->after('voucher_id');

            $table->index([
                'voucher_code',
                'created_at',
            ]);
        });
    }

    /**
     * Menghapus kolom voucher dari transaksi.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table): void {
            $table->dropIndex([
                'voucher_code',
                'created_at',
            ]);

            $table->dropConstrainedForeignId(
                'voucher_id'
            );

            $table->dropColumn(
                'voucher_code'
            );
        });
    }
};