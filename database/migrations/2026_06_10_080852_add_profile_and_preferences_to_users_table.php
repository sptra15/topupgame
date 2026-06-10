<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan field profile dan preferensi customer.
     *
     * Pengecekan kolom membuat migration lebih aman jika beberapa
     * field sudah pernah dibuat pada tahap pengembangan sebelumnya.
     */
    public function up(): void
    {
        if (
            ! Schema::hasColumn(
                'users',
                'avatar'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->string(
                            'avatar'
                        )
                        ->nullable()
                        ->after(
                            'email'
                        );
                }
            );
        }

        if (
            ! Schema::hasColumn(
                'users',
                'notification_preferences'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->json(
                            'notification_preferences'
                        )
                        ->nullable();
                }
            );
        }

        if (
            ! Schema::hasColumn(
                'users',
                'security_preferences'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->json(
                            'security_preferences'
                        )
                        ->nullable();
                }
            );
        }
    }

    /**
     * Menghapus field profile dan preferensi.
     */
    public function down(): void
    {
        if (
            Schema::hasColumn(
                'users',
                'security_preferences'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropColumn(
                        'security_preferences'
                    );
                }
            );
        }

        if (
            Schema::hasColumn(
                'users',
                'notification_preferences'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropColumn(
                        'notification_preferences'
                    );
                }
            );
        }

        if (
            Schema::hasColumn(
                'users',
                'avatar'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropColumn(
                        'avatar'
                    );
                }
            );
        }
    }
};