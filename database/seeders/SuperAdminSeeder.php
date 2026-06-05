<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    /**
     * Membuat akun super admin awal berdasarkan konfigurasi .env.
     */
    public function run(): void
    {
        $name = env('SUPER_ADMIN_NAME');
        $email = env('SUPER_ADMIN_EMAIL');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (blank($name) || blank($email) || blank($password)) {
            throw new RuntimeException(
                'SUPER_ADMIN_NAME, SUPER_ADMIN_EMAIL, dan SUPER_ADMIN_PASSWORD wajib diisi pada file .env.'
            );
        }

        $superAdmin = User::updateOrCreate(
            [
                'email' => $email,
            ],
            [
                'name' => $name,
                'password' => $password,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $superAdmin->syncRoles([
            'super_admin',
        ]);
    }
}
