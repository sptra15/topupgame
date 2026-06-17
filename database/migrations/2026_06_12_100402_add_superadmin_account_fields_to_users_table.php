<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan informasi khusus akun admin dan super admin.
     *
     * Catatan:
     *
     * - Tidak menggunakan nomor HP karena sistem memakai email
     *   sebagai identitas akun utama.
     *
     * - Field dibuat nullable agar akun customer lama tetap aman.
     *
     * - is_primary_super_admin digunakan untuk melindungi akun
     *   super admin utama agar tidak dapat diturunkan role-nya,
     *   dinonaktifkan, atau dihapus melalui panel.
     */
    public function up(): void
    {
        if (
            ! Schema::hasColumn(
                'users',
                'admin_code'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->string(
                            'admin_code',
                            40
                        )
                        ->nullable()
                        ->unique()
                        ->after(
                            'id'
                        );
                }
            );
        }

        if (
            ! Schema::hasColumn(
                'users',
                'admin_department'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->string(
                            'admin_department',
                            80
                        )
                        ->nullable()
                        ->index()
                        ->after(
                            'status'
                        );
                }
            );
        }

        if (
            ! Schema::hasColumn(
                'users',
                'admin_notes'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->text(
                            'admin_notes'
                        )
                        ->nullable()
                        ->after(
                            'admin_department'
                        );
                }
            );
        }

        if (
            ! Schema::hasColumn(
                'users',
                'is_primary_super_admin'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->boolean(
                            'is_primary_super_admin'
                        )
                        ->default(
                            false
                        )
                        ->index()
                        ->after(
                            'admin_notes'
                        );
                }
            );
        }

        if (
            ! Schema::hasColumn(
                'users',
                'created_by_user_id'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table
                        ->foreignId(
                            'created_by_user_id'
                        )
                        ->nullable()
                        ->after(
                            'is_primary_super_admin'
                        )
                        ->constrained(
                            'users'
                        )
                        ->nullOnDelete();
                }
            );
        }
    }

    /**
     * Menghapus field tambahan ketika rollback.
     */
    public function down(): void
    {
        if (
            Schema::hasColumn(
                'users',
                'created_by_user_id'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropConstrainedForeignId(
                        'created_by_user_id'
                    );
                }
            );
        }

        if (
            Schema::hasColumn(
                'users',
                'is_primary_super_admin'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropColumn(
                        'is_primary_super_admin'
                    );
                }
            );
        }

        if (
            Schema::hasColumn(
                'users',
                'admin_notes'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropColumn(
                        'admin_notes'
                    );
                }
            );
        }

        if (
            Schema::hasColumn(
                'users',
                'admin_department'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropColumn(
                        'admin_department'
                    );
                }
            );
        }

        if (
            Schema::hasColumn(
                'users',
                'admin_code'
            )
        ) {
            Schema::table(
                'users',
                function (
                    Blueprint $table
                ): void {
                    $table->dropColumn(
                        'admin_code'
                    );
                }
            );
        }
    }
};
