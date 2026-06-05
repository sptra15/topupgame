<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan field backend yang dibutuhkan oleh user.
     *
     * Tidak terdapat nomor HP karena website menggunakan email
     * sebagai identitas akun utama.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table
                ->string('avatar')
                ->nullable()
                ->after('email_verified_at');

            $table
                ->string('status', 20)
                ->default('active')
                ->index()
                ->after('password');

            $table
                ->decimal('wallet_balance', 18, 2)
                ->default(0)
                ->after('status');

            $table
                ->timestamp('last_login_at')
                ->nullable()
                ->after('wallet_balance');

            $table
                ->string('last_login_ip', 45)
                ->nullable()
                ->after('last_login_at');
        });
    }

    /**
     * Menghapus field tambahan apabila migration di-rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'avatar',
                'status',
                'wallet_balance',
                'last_login_at',
                'last_login_ip',
            ]);
        });
    }
};
