<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel payment record.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table): void {
            $table->id();

            /**
             * Satu transaksi memiliki satu payment record utama.
             */
            $table
                ->foreignId('transaction_id')
                ->unique()
                ->constrained('transactions')
                ->cascadeOnDelete();

            $table
                ->foreignId('payment_method_id')
                ->constrained('payment_methods')
                ->restrictOnDelete();

            /**
             * Provider pembayaran:
             * midtrans
             * manual
             */
            $table
                ->string('provider', 50);

            /**
             * Kode referensi dari payment gateway.
             *
             * Diisi ketika integrasi Midtrans aktif.
             */
            $table
                ->string('provider_reference', 190)
                ->nullable()
                ->index();

            /**
             * ID transaksi milik provider.
             */
            $table
                ->string('provider_transaction_id', 190)
                ->nullable()
                ->index();

            /**
             * Status pembayaran:
             * pending
             * paid
             * failed
             * expired
             * cancelled
             * refunded
             */
            $table
                ->string('status', 30)
                ->default('pending')
                ->index();

            $table
                ->decimal('amount', 18, 2);

            $table
                ->decimal('fee_amount', 18, 2)
                ->default(0);

            $table
                ->decimal('total_amount', 18, 2);

            $table
                ->text('payment_url')
                ->nullable();

            $table
                ->json('metadata_json')
                ->nullable();

            $table
                ->timestamp('paid_at')
                ->nullable();

            $table
                ->timestamp('expired_at')
                ->nullable()
                ->index();

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel payment record.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
