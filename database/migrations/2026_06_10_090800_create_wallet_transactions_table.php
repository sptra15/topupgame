<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel mutasi wallet customer.
     *
     * amount selalu disimpan sebagai angka positif.
     * Arah mutasi ditentukan oleh transaction_type:
     *
     * - credit : saldo masuk
     * - debit  : saldo keluar
     */
    public function up(): void
    {
        if (
            Schema::hasTable(
                'wallet_transactions'
            )
        ) {
            return;
        }

        Schema::create(
            'wallet_transactions',
            function (
                Blueprint $table
            ): void {
                $table->id();

                $table
                    ->foreignId(
                        'user_id'
                    )
                    ->constrained(
                        'users'
                    )
                    ->cascadeOnDelete();

                $table
                    ->string(
                        'transaction_type',
                        20
                    );

                $table
                    ->decimal(
                        'amount',
                        15,
                        2
                    );

                $table
                    ->decimal(
                        'balance_before',
                        15,
                        2
                    )
                    ->default(
                        0
                    );

                $table
                    ->decimal(
                        'balance_after',
                        15,
                        2
                    )
                    ->default(
                        0
                    );

                $table
                    ->string(
                        'reference_type',
                        100
                    )
                    ->nullable();

                $table
                    ->string(
                        'reference_id',
                        100
                    )
                    ->nullable();

                $table
                    ->string(
                        'description',
                        255
                    );

                $table
                    ->json(
                        'metadata'
                    )
                    ->nullable();

                $table->timestamps();

                $table->index([
                    'user_id',
                    'transaction_type',
                ]);

                $table->index([
                    'user_id',
                    'created_at',
                ]);

                $table->index([
                    'reference_type',
                    'reference_id',
                ]);
            }
        );
    }

    /**
     * Menghapus tabel mutasi wallet.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'wallet_transactions'
        );
    }
};