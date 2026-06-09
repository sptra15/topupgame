<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class MemberUpgradePermissionSeeder extends Seeder
{
    /**
     * Membuat role member dan permission pengajuan member.
     */
    public function run(): void
    {
        /**
         * Pastikan role dasar tersedia.
         */
        Role::findOrCreate(
            'user',
            'web'
        );

        Role::findOrCreate(
            'member',
            'web'
        );

        $adminRole = Role::findOrCreate(
            'admin',
            'web'
        );

        $superAdminRole = Role::findOrCreate(
            'super_admin',
            'web'
        );

        $permissions = [
            'member-upgrades.view',
            'member-upgrades.review',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' =>
                    $permissionName,

                'guard_name' =>
                    'web',
            ]);
        }

        $adminRole->givePermissionTo(
            $permissions
        );

        $superAdminRole->givePermissionTo(
            $permissions
        );
    }
}
