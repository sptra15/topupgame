<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat histori perubahan transaksi.
     */
    public function up(): void
    {
        Schema::create('transaction_logs', function (Blueprint $table): void {
            $table->id();

            $table
                ->foreignId('transaction_id')
                ->constrained('transactions')
                ->cascadeOnDelete();

            /**
             * Contoh event:
             * transaction_created
             * payment_created
             * payment_paid
             * topup_processing
             * topup_success
             * topup_failed
             */
            $table
                ->string('event', 100)
                ->index();

            $table
                ->string('from_status', 30)
                ->nullable();

            $table
                ->string('to_status', 30);

            $table
                ->text('message');

            $table
                ->json('context_json')
                ->nullable();

            $table->timestamps();

            $table->index([
                'transaction_id',
                'created_at',
            ]);
        });
    }

    /**
     * Menghapus histori transaksi.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_logs');
    }
};
