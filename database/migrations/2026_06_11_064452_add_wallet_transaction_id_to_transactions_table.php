<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan relasi mutasi wallet ke transaksi top up.
     *
     * Kolom bersifat nullable karena:
     *
     * - guest tidak dapat membayar menggunakan wallet
     * - transaksi Midtrans tidak memakai saldo wallet
     * - transaksi manual tidak memakai saldo wallet
     *
     * Kolom hanya terisi ketika user login memilih metode:
     *
     * wallet
     */
    public function up(): void
    {
        /**
         * Perlindungan tambahan untuk development lokal.
         *
         * Migration tidak menambahkan kolom kembali jika kolom
         * sudah tersedia akibat percobaan sebelumnya.
         */
        if (
            Schema::hasColumn(
                'transactions',
                'wallet_transaction_id'
            )
        ) {
            return;
        }

        Schema::table(
            'transactions',
            function (
                Blueprint $table
            ): void {
                /**
                 * Mutasi debit wallet yang terbentuk ketika invoice
                 * top up dibayar menggunakan saldo akun.
                 *
                 * Satu invoice top up hanya boleh mempunyai satu
                 * mutasi debit wallet.
                 */
                $table
                    ->foreignId(
                        'wallet_transaction_id'
                    )
                    ->nullable()
                    ->after(
                        'payment_method_id'
                    )
                    ->constrained(
                        'wallet_transactions'
                    )
                    ->nullOnDelete();

                /**
                 * Unique constraint menjadi lapisan pengaman tambahan.
                 *
                 * Satu mutasi wallet tidak boleh digunakan oleh dua
                 * invoice top up yang berbeda.
                 *
                 * PostgreSQL tetap mengizinkan banyak nilai NULL.
                 */
                $table->unique(
                    'wallet_transaction_id'
                );
            }
        );
    }

    /**
     * Menghapus relasi mutasi wallet dari transaksi top up.
     */
    public function down(): void
    {
        if (
            ! Schema::hasColumn(
                'transactions',
                'wallet_transaction_id'
            )
        ) {
            return;
        }

        Schema::table(
            'transactions',
            function (
                Blueprint $table
            ): void {
                /**
                 * Hapus unique constraint terlebih dahulu sebelum
                 * menghapus foreign key dan kolom.
                 */
                $table->dropUnique([
                    'wallet_transaction_id',
                ]);

                $table->dropConstrainedForeignId(
                    'wallet_transaction_id'
                );
            }
        );
    }
};
