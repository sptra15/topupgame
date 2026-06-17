<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel order pembelian membership.
     */
    public function up(): void
    {
        if (
            Schema::hasTable(
                'membership_orders'
            )
        ) {
            return;
        }

        Schema::create(
            'membership_orders',
            function (
                Blueprint $table
            ): void {
                $table->id();

                $table
                    ->string(
                        'invoice_code',
                        100
                    )
                    ->unique();

                $table
                    ->foreignId(
                        'user_id'
                    )
                    ->constrained(
                        'users'
                    )
                    ->cascadeOnDelete();

                $table
                    ->foreignId(
                        'membership_plan_id'
                    )
                    ->constrained(
                        'membership_plans'
                    )
                    ->restrictOnDelete();

                $table
                    ->string(
                        'status',
                        30
                    )
                    ->default(
                        'pending'
                    );

                $table
                    ->decimal(
                        'amount',
                        15,
                        2
                    );

                $table
                    ->text(
                        'snap_token'
                    )
                    ->nullable();

                $table
                    ->text(
                        'payment_url'
                    )
                    ->nullable();

                $table
                    ->string(
                        'midtrans_transaction_id',
                        150
                    )
                    ->nullable();

                $table
                    ->string(
                        'payment_type',
                        100
                    )
                    ->nullable();

                $table
                    ->timestamp(
                        'paid_at'
                    )
                    ->nullable();

                $table
                    ->timestamp(
                        'activated_at'
                    )
                    ->nullable();

                $table
                    ->timestamp(
                        'expires_at'
                    )
                    ->nullable();

                $table
                    ->timestamp(
                        'membership_expires_at'
                    )
                    ->nullable();

                $table
                    ->json(
                        'metadata'
                    )
                    ->nullable();

                $table->timestamps();

                $table->index([
                    'user_id',
                    'status',
                ]);

                $table->index([
                    'status',
                    'expires_at',
                ]);

                $table->index(
                    'midtrans_transaction_id'
                );
            }
        );
    }

    /**
     * Menghapus tabel order membership.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'membership_orders'
        );
    }
};