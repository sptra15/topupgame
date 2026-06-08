<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PromoPermissionSeeder extends Seeder
{
    /**
     * Mendaftarkan permission promo.
     */
    public function run(): void
    {
        $permissions = [
            'promos.view',
            'promos.create',
            'promos.update',
            'promos.delete',
            'promos.toggle',
            'promos.monitor',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        $adminRole = Role::query()
            ->where(
                'name',
                'admin'
            )
            ->where(
                'guard_name',
                'web'
            )
            ->first();

        if ($adminRole) {
            $adminRole->givePermissionTo([
                'promos.view',
                'promos.create',
                'promos.update',
                'promos.delete',
                'promos.toggle',
            ]);
        }

        $superAdminRole = Role::query()
            ->where(
                'name',
                'super_admin'
            )
            ->where(
                'guard_name',
                'web'
            )
            ->first();

        if ($superAdminRole) {
            $superAdminRole->givePermissionTo(
                $permissions
            );
        }
    }
}
