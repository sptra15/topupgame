<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mencatat penggunaan voucher.
     */
    public function up(): void
    {
        Schema::create('voucher_redemptions', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('voucher_id')
                ->constrained('vouchers')
                ->cascadeOnDelete();

            /**
             * Satu transaksi hanya boleh memiliki satu redemption.
             */
            $table
                ->foreignId('transaction_id')
                ->unique()
                ->constrained('transactions')
                ->cascadeOnDelete();

            /**
             * User nullable karena guest tidak memiliki akun.
             */
            $table
                ->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            /**
             * Nilai:
             * guest
             * user
             */
            $table
                ->string('identity_type', 30)
                ->index();

            /**
             * Identity key digunakan untuk menjamin penggunaan
             * voucher satu kali per identitas.
             *
             * Contoh:
             * user:15
             * guest:guest@example.com
             */
            $table
                ->string('identity_key', 320);

            /**
             * Email guest disimpan dalam bentuk lowercase.
             *
             * Untuk user login, nilai ini null.
             */
            $table
                ->string('guest_email', 255)
                ->nullable()
                ->index();

            /**
             * Snapshot nilai diskon yang diterima transaksi.
             */
            $table
                ->decimal('discount_amount', 18, 2);

            $table
                ->timestamp('redeemed_at')
                ->index();

            $table->timestamps();

            /**
             * Aturan utama:
             *
             * satu voucher hanya dapat dipakai satu kali
             * oleh setiap identitas.
             */
            $table->unique(
                [
                    'voucher_id',
                    'identity_key',
                ],
                'voucher_redemptions_voucher_identity_unique'
            );
        });
    }

    /**
     * Menghapus tabel redemption.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_redemptions');
    }
};