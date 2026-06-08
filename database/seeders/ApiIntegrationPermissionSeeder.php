<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ApiIntegrationPermissionSeeder extends Seeder
{
    /**
     * Permission API global hanya diberikan kepada super admin.
     */
    public function run(): void
    {
        $permissions = [
            'integrations.view',
            'integrations.update',
            'integrations.test',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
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
