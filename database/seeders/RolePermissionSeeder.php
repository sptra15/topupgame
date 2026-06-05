<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Membuat role dan permission utama website.
     *
     * Guest tidak disimpan sebagai role database karena guest adalah
     * pengunjung yang belum login. Guest tetap dapat checkout melalui
     * public route yang akan dibuat pada tahap transaksi.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            /*
            |--------------------------------------------------------------------------
            | Customer Permissions
            |--------------------------------------------------------------------------
            */
            'customer.dashboard.view',
            'customer.profile.manage',
            'customer.security.manage',
            'customer.notifications.view',
            'customer.transactions.view',
            'customer.wallet.view',
            'customer.wallet.deposit',
            'customer.vouchers.view',
            'customer.vouchers.use',
            'customer.membership.view',
            'customer.membership.upgrade',
            'customer.orders.create',

            /*
            |--------------------------------------------------------------------------
            | Member Permissions
            |--------------------------------------------------------------------------
            */
            'member.dashboard.view',
            'member.promos.view',
            'member.cashback.view',
            'member.referrals.view',
            'member.benefits.view',

            /*
            |--------------------------------------------------------------------------
            | Admin Operational Permissions
            |--------------------------------------------------------------------------
            */
            'admin.dashboard.view',

            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',

            'games.view',
            'games.create',
            'games.update',
            'games.delete',
            'games.sync',

            'products.view',
            'products.create',
            'products.update',
            'products.delete',
            'products.sync',

            'transactions.view',
            'transactions.update-status',
            'transactions.retry',
            'transactions.refund',

            'payments.view',
            'payments.create',
            'payments.update',
            'payments.delete',
            'payments.test-connection',

            'promos.view',
            'promos.create',
            'promos.update',
            'promos.delete',

            'cms.view',
            'cms.manage',

            'media.view',
            'media.upload',
            'media.update',
            'media.delete',

            'blogs.view',
            'blogs.create',
            'blogs.update',
            'blogs.delete',

            'customers.view',
            'customers.update',

            'reports.view',
            'reports.export',

            /*
            |--------------------------------------------------------------------------
            | Super Admin Permissions
            |--------------------------------------------------------------------------
            */
            'superadmin.dashboard.view',

            'admins.view',
            'admins.create',
            'admins.update',
            'admins.delete',

            'roles.view',
            'roles.manage',

            'licenses.view',
            'licenses.manage',

            'themes.view',
            'themes.manage',

            'api-settings.view',
            'api-settings.manage',

            'system-settings.view',
            'system-settings.manage',

            'notification-settings.view',
            'notification-settings.manage',

            'monitoring.view',
            'activity-logs.view',
            'security-logs.view',

            'backups.view',
            'backups.manage',

            'system-health.view',
            'queue-monitoring.view',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | USER ROLE
        |--------------------------------------------------------------------------
        */
        $userRole = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web',
        ]);

        $userRole->syncPermissions([
            'customer.dashboard.view',
            'customer.profile.manage',
            'customer.security.manage',
            'customer.notifications.view',
            'customer.transactions.view',
            'customer.wallet.view',
            'customer.wallet.deposit',
            'customer.vouchers.view',
            'customer.vouchers.use',
            'customer.membership.view',
            'customer.membership.upgrade',
            'customer.orders.create',
        ]);

        /*
        |--------------------------------------------------------------------------
        | MEMBER ROLE
        |--------------------------------------------------------------------------
        |
        | Member memperoleh seluruh hak user ditambah keuntungan membership.
        |
        */
        $memberRole = Role::firstOrCreate([
            'name' => 'member',
            'guard_name' => 'web',
        ]);

        $memberRole->syncPermissions([
            'customer.dashboard.view',
            'customer.profile.manage',
            'customer.security.manage',
            'customer.notifications.view',
            'customer.transactions.view',
            'customer.wallet.view',
            'customer.wallet.deposit',
            'customer.vouchers.view',
            'customer.vouchers.use',
            'customer.membership.view',
            'customer.membership.upgrade',
            'customer.orders.create',

            'member.dashboard.view',
            'member.promos.view',
            'member.cashback.view',
            'member.referrals.view',
            'member.benefits.view',
        ]);

        /*
        |--------------------------------------------------------------------------
        | ADMIN ROLE
        |--------------------------------------------------------------------------
        |
        | Admin mengelola operasional website.
        | Admin tidak dapat mengubah API global, license, role, atau system setting.
        |
        */
        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $adminRole->syncPermissions([
            'admin.dashboard.view',

            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',

            'games.view',
            'games.create',
            'games.update',
            'games.delete',
            'games.sync',

            'products.view',
            'products.create',
            'products.update',
            'products.delete',
            'products.sync',

            'transactions.view',
            'transactions.update-status',
            'transactions.retry',
            'transactions.refund',

            'payments.view',
            'payments.create',
            'payments.update',
            'payments.delete',
            'payments.test-connection',

            'promos.view',
            'promos.create',
            'promos.update',
            'promos.delete',

            'cms.view',
            'cms.manage',

            'media.view',
            'media.upload',
            'media.update',
            'media.delete',

            'blogs.view',
            'blogs.create',
            'blogs.update',
            'blogs.delete',

            'customers.view',
            'customers.update',

            'reports.view',
            'reports.export',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN ROLE
        |--------------------------------------------------------------------------
        |
        | Super admin memperoleh seluruh permission termasuk permission admin.
        |
        */
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $superAdminRole->syncPermissions(
            Permission::query()
                ->where('guard_name', 'web')
                ->get()
        );

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
