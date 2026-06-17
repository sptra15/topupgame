<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    /**
     * Membuat atau memperbarui akun Super Admin utama.
     *
     * Data akun dibaca dari file .env:
     *
     * SUPER_ADMIN_NAME
     * SUPER_ADMIN_EMAIL
     * SUPER_ADMIN_PASSWORD
     *
     * Seeder ini juga menandai akun tersebut sebagai:
     *
     * is_primary_super_admin = true
     *
     * agar akun utama tidak bisa:
     *
     * - dihapus dari panel
     * - dinonaktifkan dari panel
     * - diturunkan menjadi admin biasa
     * - dikelola oleh Super Admin lain
     */
    public function run(): void
    {
        $name = trim(
            (string) env(
                'SUPER_ADMIN_NAME'
            )
        );

        $email = strtolower(
            trim(
                (string) env(
                    'SUPER_ADMIN_EMAIL'
                )
            )
        );

        $password = trim(
            (string) env(
                'SUPER_ADMIN_PASSWORD'
            )
        );

        if (
            $name === ''
            ||
            $email === ''
            ||
            $password === ''
        ) {
            throw new RuntimeException(
                'SUPER_ADMIN_NAME, SUPER_ADMIN_EMAIL, dan SUPER_ADMIN_PASSWORD wajib diisi pada file .env.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE OR UPDATE PRIMARY SUPER ADMIN
        |--------------------------------------------------------------------------
        |
        | updateOrCreate() membuat seeder aman dijalankan berulang kali.
        |
        | Apabila akun sudah ada, data penting seperti role, status,
        | department, admin_code, dan primary flag akan diperbarui.
        |
        */

        $superAdmin = User::query()
            ->where(
                'email',
                $email
            )
            ->first();

        if (
            ! $superAdmin instanceof User
        ) {
            $superAdmin = new User();

            $superAdmin->email =
                $email;

            $superAdmin->admin_code =
                User::generateAdminCode();
        }

        if (
            blank(
                $superAdmin->admin_code
            )
        ) {
            $superAdmin->admin_code =
                User::generateAdminCode();
        }

        $superAdmin->forceFill([
            'name' =>
                $name,

            'email' =>
                $email,

            'password' =>
                $password,

            'status' =>
                'active',

            'wallet_balance' =>
                $superAdmin->wallet_balance
                ??
                0,

            'membership_status' =>
                $superAdmin->membership_status
                ??
                'regular',

            'notification_preferences' =>
                $superAdmin->notification_preferences
                ??
                User::DEFAULT_NOTIFICATION_PREFERENCES,

            'security_preferences' =>
                $superAdmin->security_preferences
                ??
                User::DEFAULT_SECURITY_PREFERENCES,

            'admin_department' =>
                'management',

            'admin_notes' =>
                'Primary Super Admin bawaan sistem. Akun ini dilindungi dan tidak boleh dihapus atau dinonaktifkan melalui panel.',

            'is_primary_super_admin' =>
                true,

            'created_by_user_id' =>
                null,

            'email_verified_at' =>
                $superAdmin->email_verified_at
                ??
                now(),
        ]);

        $superAdmin->save();

        /*
        |--------------------------------------------------------------------------
        | ASSIGN SUPER ADMIN ROLE
        |--------------------------------------------------------------------------
        */

        $superAdmin->syncRoles([
            'super_admin',
        ]);

        /*
        |--------------------------------------------------------------------------
        | NORMALIZE OTHER SUPER ADMIN ACCOUNTS
        |--------------------------------------------------------------------------
        |
        | Hanya satu akun yang boleh menjadi Primary Super Admin.
        |
        | Jika sebelumnya ada akun lain yang tertandai primary karena
        | percobaan development, flag-nya akan dimatikan.
        |
        */

        User::query()
            ->where(
                'id',
                '!=',
                $superAdmin->id
            )
            ->where(
                'is_primary_super_admin',
                true
            )
            ->update([
                'is_primary_super_admin' =>
                    false,
            ]);
    }
}
