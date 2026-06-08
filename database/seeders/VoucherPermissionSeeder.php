<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class VoucherPermissionSeeder extends Seeder
{
    /**
     * Daftarkan permission voucher untuk admin dan super admin.
     */
    public function run(): void
    {
        $permissions = [
            'vouchers.view',
            'vouchers.create',
            'vouchers.update',
            'vouchers.delete',
            'vouchers.toggle',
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
                ->where(
                    'name',
                    $roleName
                )
                ->where(
                    'guard_name',
                    'web'
                )
                ->first();

            if ($role) {
                $role->givePermissionTo(
                    $permissions
                );
            }
        }
    }
}
