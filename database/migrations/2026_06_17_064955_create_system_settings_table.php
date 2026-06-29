<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        if (
            Schema::hasTable(
                'system_settings'
            )
        ) {
            return;
        }

        Schema::create(
            'system_settings',
            function (Blueprint $table): void {
                $table->id();

                $table
                    ->string(
                        'group',
                        80
                    )
                    ->default(
                        'general'
                    )
                    ->index();

                $table
                    ->string(
                        'key',
                        120
                    )
                    ->unique();

                $table
                    ->string(
                        'label',
                        160
                    );

                $table
                    ->text(
                        'value'
                    )
                    ->nullable();

                $table
                    ->string(
                        'type',
                        40
                    )
                    ->default(
                        'text'
                    );

                $table
                    ->json(
                        'options_json'
                    )
                    ->nullable();

                $table
                    ->text(
                        'description'
                    )
                    ->nullable();

                $table
                    ->boolean(
                        'is_public'
                    )
                    ->default(
                        false
                    )
                    ->index();

                $table
                    ->boolean(
                        'is_locked'
                    )
                    ->default(
                        false
                    )
                    ->index();

                $table
                    ->unsignedInteger(
                        'sort_order'
                    )
                    ->default(
                        0
                    )
                    ->index();

                $table->timestamps();

                $table->index([
                    'group',
                    'sort_order',
                ]);
            }
        );
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'system_settings'
        );
    }
};
