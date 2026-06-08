<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class TransactionPermissionSeeder extends Seeder
{
    /**
     * Mendaftarkan permission transaksi untuk admin dan super admin.
     */
    public function run(): void
    {
        $permissions = [
            'transactions.view',
            'transactions.update',
            'transactions.sync-midtrans',
        ];

        foreach ($permissions as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        $adminRole = Role::query()
            ->where('name', 'admin')
            ->where('guard_name', 'web')
            ->first();

        if ($adminRole) {
            $adminRole->givePermissionTo(
                $permissions
            );
        }

        $superAdminRole = Role::query()
            ->where('name', 'super_admin')
            ->where('guard_name', 'web')
            ->first();

        if ($superAdminRole) {
            $superAdminRole->givePermissionTo(
                $permissions
            );
        }
    }
}