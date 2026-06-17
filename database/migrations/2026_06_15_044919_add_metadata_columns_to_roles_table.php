<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Tambah metadata role untuk kebutuhan panel:
     *
     * Super Admin → Roles & Permissions
     *
     * Catatan:
     * Project memakai PostgreSQL, jadi migration ini tidak memakai ->after().
     */
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            if (! Schema::hasColumn('roles', 'display_name')) {
                $table
                    ->string('display_name')
                    ->nullable();
            }

            if (! Schema::hasColumn('roles', 'description')) {
                $table
                    ->text('description')
                    ->nullable();
            }
        });

        /*
        |--------------------------------------------------------------------------
        | BACKFILL SYSTEM ROLE DISPLAY NAME
        |--------------------------------------------------------------------------
        |
        | Mengisi display_name untuk role bawaan yang sudah ada.
        | Aman dijalankan berulang kali.
        |
        */

        $systemRoles = [
            'user' =>
                [
                    'display_name' => 'User',
                    'description' => 'Customer biasa yang dapat melakukan top up, melihat transaksi, wallet, voucher, dan membership.',
                ],

            'member' =>
                [
                    'display_name' => 'Member',
                    'description' => 'Customer premium yang memiliki akses benefit member, promo khusus, cashback, dan fitur member lainnya.',
                ],

            'admin' =>
                [
                    'display_name' => 'Admin',
                    'description' => 'Admin operasional untuk mengelola katalog, produk, transaksi, pembayaran, voucher, promo, customer, dan laporan.',
                ],

            'super_admin' =>
                [
                    'display_name' => 'Super Admin',
                    'description' => 'Role tertinggi dengan akses penuh ke seluruh fitur sistem, termasuk admin accounts, roles, license, integrations, logs, settings, dan backup.',
                ],
        ];

        foreach ($systemRoles as $roleName => $metadata) {
            DB::table('roles')
                ->where('name', $roleName)
                ->where('guard_name', 'web')
                ->update([
                    'display_name' =>
                        $metadata['display_name'],

                    'description' =>
                        $metadata['description'],
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | BACKFILL CUSTOM ROLE DISPLAY NAME
        |--------------------------------------------------------------------------
        |
        | Jika nanti ada role custom lama yang display_name-nya kosong,
        | maka otomatis diubah dari slug menjadi format headline.
        |
        */

        DB::table('roles')
            ->whereNull('display_name')
            ->orderBy('id')
            ->get([
                'id',
                'name',
            ])
            ->each(function (object $role): void {
                DB::table('roles')
                    ->where('id', $role->id)
                    ->update([
                        'display_name' =>
                            Str::headline(
                                str_replace(
                                    '_',
                                    ' ',
                                    (string) $role->name
                                )
                            ),
                    ]);
            });
    }

    /**
     * Rollback kolom metadata role.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            if (Schema::hasColumn('roles', 'description')) {
                $table->dropColumn('description');
            }

            if (Schema::hasColumn('roles', 'display_name')) {
                $table->dropColumn('display_name');
            }
        });
    }
};
