<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel paket membership.
     */
    public function up(): void
    {
        if (
            Schema::hasTable(
                'membership_plans'
            )
        ) {
            return;
        }

        Schema::create(
            'membership_plans',
            function (
                Blueprint $table
            ): void {
                $table->id();

                $table
                    ->string(
                        'name',
                        100
                    );

                $table
                    ->string(
                        'slug',
                        120
                    )
                    ->unique();

                $table
                    ->text(
                        'description'
                    )
                    ->nullable();

                $table
                    ->decimal(
                        'price',
                        15,
                        2
                    );

                $table
                    ->unsignedInteger(
                        'duration_days'
                    );

                $table
                    ->string(
                        'badge',
                        60
                    )
                    ->nullable();

                $table
                    ->json(
                        'benefits'
                    )
                    ->nullable();

                $table
                    ->boolean(
                        'is_featured'
                    )
                    ->default(
                        false
                    );

                $table
                    ->boolean(
                        'is_active'
                    )
                    ->default(
                        true
                    );

                $table
                    ->unsignedInteger(
                        'sort_order'
                    )
                    ->default(
                        0
                    );

                $table->timestamps();

                $table->index([
                    'is_active',
                    'sort_order',
                ]);
            }
        );
    }

    /**
     * Menghapus tabel paket membership.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'membership_plans'
        );
    }
};