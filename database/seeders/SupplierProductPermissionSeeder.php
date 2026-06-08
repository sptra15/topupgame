<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SupplierProductPermissionSeeder extends Seeder
{
    /**
     * Permission produk supplier untuk admin dan super admin.
     */
    public function run(): void
    {
        $permissions = [
            'supplier-products.view',
            'supplier-products.create',
            'supplier-products.update',
            'supplier-products.delete',
            'supplier-products.map',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        foreach ([
            'admin',
            'super_admin',
        ] as $roleName) {
            $role = Role::query()
                ->where('name', $roleName)
                ->where('guard_name', 'web')
                ->first();

            if ($role) {
                $role->givePermissionTo(
                    $permissions
                );
            }
        }
    }
}