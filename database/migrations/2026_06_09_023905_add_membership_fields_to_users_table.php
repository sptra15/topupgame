<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan informasi membership pada akun user.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            /**
             * Nilai:
             * regular
             * member
             */
            $table
                ->string('membership_status', 30)
                ->default('regular')
                ->index();

            $table
                ->timestamp('member_since')
                ->nullable();

            /**
             * Null berarti member lifetime.
             */
            $table
                ->timestamp('member_expires_at')
                ->nullable()
                ->index();
        });
    }

    /**
     * Menghapus kolom membership.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'membership_status',
                'member_since',
                'member_expires_at',
            ]);
        });
    }
};
