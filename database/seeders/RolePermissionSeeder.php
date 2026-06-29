<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Membuat seluruh role dan permission utama website.
     *
     * Guest tidak disimpan sebagai role database karena guest adalah
     * pengunjung yang belum login.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        $permissions = [
            /*
            |--------------------------------------------------------------------------
            | CUSTOMER DASHBOARD PERMISSIONS
            |--------------------------------------------------------------------------
            */

            'customer.dashboard.view',
            'customer.profile.manage',
            'customer.security.manage',
            'customer.notifications.view',
            'customer.transactions.view',

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER WALLET
            |--------------------------------------------------------------------------
            */

            'customer.wallet.view',
            'customer.wallet.deposit',

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER VOUCHERS
            |--------------------------------------------------------------------------
            */

            'customer.vouchers.view',
            'customer.vouchers.use',

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER MEMBERSHIP
            |--------------------------------------------------------------------------
            */

            'customer.membership.view',
            'customer.membership.upgrade',
            'customer.membership.purchase',
            'customer.membership.orders.view',

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER ORDERS
            |--------------------------------------------------------------------------
            */

            'customer.orders.create',

            /*
            |--------------------------------------------------------------------------
            | MEMBER BENEFITS
            |--------------------------------------------------------------------------
            */

            'member.dashboard.view',
            'member.promos.view',
            'member.cashback.view',
            'member.referrals.view',
            'member.benefits.view',

            /*
            |--------------------------------------------------------------------------
            | ADMIN DASHBOARD
            |--------------------------------------------------------------------------
            */

            'admin.dashboard.view',

            /*
            |--------------------------------------------------------------------------
            | CATEGORY MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',

            /*
            |--------------------------------------------------------------------------
            | GAME MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'games.view',
            'games.create',
            'games.update',
            'games.delete',
            'games.sync',

            /*
            |--------------------------------------------------------------------------
            | PRODUCT MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'products.view',
            'products.create',
            'products.update',
            'products.delete',
            'products.sync',

            /*
            |--------------------------------------------------------------------------
            | SUPPLIER PRODUCT MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'supplier-products.view',
            'supplier-products.create',
            'supplier-products.update',
            'supplier-products.delete',
            'supplier-products.map',

            /*
            |--------------------------------------------------------------------------
            | TOP UP TRANSACTION MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'transactions.view',
            'transactions.update',
            'transactions.update-status',
            'transactions.sync-midtrans',
            'transactions.retry',
            'transactions.refund',

            /*
            |--------------------------------------------------------------------------
            | PAYMENT METHOD MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'payments.view',
            'payments.create',
            'payments.update',
            'payments.delete',
            'payments.test-connection',

            /*
            |--------------------------------------------------------------------------
            | VOUCHER MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'vouchers.view',
            'vouchers.create',
            'vouchers.update',
            'vouchers.delete',
            'vouchers.toggle',

            /*
            |--------------------------------------------------------------------------
            | PROMO CAMPAIGN MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'promos.view',
            'promos.create',
            'promos.update',
            'promos.delete',
            'promos.toggle',
            'promos.monitor',

            /*
            |--------------------------------------------------------------------------
            | MEMBERSHIP PLAN MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'membership-plans.view',
            'membership-plans.create',
            'membership-plans.update',
            'membership-plans.delete',
            'membership-plans.toggle',

            /*
            |--------------------------------------------------------------------------
            | MEMBERSHIP ORDER MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'membership-orders.view',
            'membership-orders.sync-midtrans',

            /*
            |--------------------------------------------------------------------------
            | ACTIVE MEMBER MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'members.view',
            'members.update',

            /*
            |--------------------------------------------------------------------------
            | LEGACY MEMBER UPGRADE REQUEST MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'member-upgrades.view',
            'member-upgrades.review',

            /*
            |--------------------------------------------------------------------------
            | WALLET DEPOSIT MONITORING
            |--------------------------------------------------------------------------
            */

            'wallet-deposits.view',

            /*
            |--------------------------------------------------------------------------
            | CMS MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'cms.view',
            'cms.manage',

            /*
            |--------------------------------------------------------------------------
            | MEDIA MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'media.view',
            'media.upload',
            'media.update',
            'media.delete',

            /*
            |--------------------------------------------------------------------------
            | BLOG MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'blogs.view',
            'blogs.create',
            'blogs.update',
            'blogs.delete',


            'testimonials.view',
            'testimonials.moderate',
            'testimonials.delete',

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'customers.view',
            'customers.update',

            /*
            |--------------------------------------------------------------------------
            | REPORT MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'reports.view',
            'reports.export',

            /*
            |--------------------------------------------------------------------------
            | SUPER ADMIN DASHBOARD
            |--------------------------------------------------------------------------
            */

            'superadmin.dashboard.view',

            /*
            |--------------------------------------------------------------------------
            | ADMIN ACCOUNT MANAGEMENT
            |--------------------------------------------------------------------------
            |
            | Permission ini dipakai modul baru:
            |
            | Super Admin → Admin Accounts
            |
            */

            'admins.view',
            'admins.create',
            'admins.update',
            'admins.delete',

            /*
            |--------------------------------------------------------------------------
            | ROLE MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'roles.view',
            'roles.manage',

            /*
            |--------------------------------------------------------------------------
            | API INTEGRATION MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'integrations.view',
            'integrations.update',
            'integrations.test',

            /*
            |--------------------------------------------------------------------------
            | LICENSE MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'licenses.view',
            'licenses.manage',

            /*
            |--------------------------------------------------------------------------
            | THEME MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'themes.view',
            'themes.manage',

            /*
            |--------------------------------------------------------------------------
            | LEGACY API SETTINGS
            |--------------------------------------------------------------------------
            */

            'api-settings.view',
            'api-settings.manage',

            /*
            |--------------------------------------------------------------------------
            | SYSTEM SETTINGS
            |--------------------------------------------------------------------------
            */

            'system-settings.view',
            'system-settings.manage',

            /*
            |--------------------------------------------------------------------------
            | NOTIFICATION SETTINGS
            |--------------------------------------------------------------------------
            */

            'notification-settings.view',
            'notification-settings.manage',

            /*
            |--------------------------------------------------------------------------
            | SYSTEM MONITORING
            |--------------------------------------------------------------------------
            */

            'monitoring.view',
            'activity-logs.view',
            'security-logs.view',

            /*
            |--------------------------------------------------------------------------
            | BACKUP MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'backups.view',
            'backups.manage',

            /*
            |--------------------------------------------------------------------------
            | SYSTEM HEALTH
            |--------------------------------------------------------------------------
            */

            'system-health.view',
            'queue-monitoring.view',
        ];

        foreach (
            $permissions
            as
            $permissionName
        ) {
            Permission::query()
                ->firstOrCreate([
                    'name' =>
                        $permissionName,

                    'guard_name' =>
                        'web',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | USER ROLE
        |--------------------------------------------------------------------------
        */

        $userRole = Role::query()
            ->firstOrCreate([
                'name' =>
                    'user',

                'guard_name' =>
                    'web',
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
            'customer.membership.purchase',
            'customer.membership.orders.view',

            'customer.orders.create',
        ]);

        /*
        |--------------------------------------------------------------------------
        | MEMBER ROLE
        |--------------------------------------------------------------------------
        */

        $memberRole = Role::query()
            ->firstOrCreate([
                'name' =>
                    'member',

                'guard_name' =>
                    'web',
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
            'customer.membership.purchase',
            'customer.membership.orders.view',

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
        | Admin hanya mengelola operasional website.
        | Admin tidak mendapatkan permission Super Admin.
        |
        */

        $adminRole = Role::query()
            ->firstOrCreate([
                'name' =>
                    'admin',

                'guard_name' =>
                    'web',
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

            'supplier-products.view',
            'supplier-products.create',
            'supplier-products.update',
            'supplier-products.delete',
            'supplier-products.map',

            'transactions.view',
            'transactions.update',
            'transactions.update-status',
            'transactions.sync-midtrans',
            'transactions.retry',
            'transactions.refund',

            'payments.view',
            'payments.create',
            'payments.update',
            'payments.delete',
            'payments.test-connection',

            'vouchers.view',
            'vouchers.create',
            'vouchers.update',
            'vouchers.delete',
            'vouchers.toggle',

            'promos.view',
            'promos.create',
            'promos.update',
            'promos.delete',
            'promos.toggle',

            'membership-plans.view',
            'membership-plans.create',
            'membership-plans.update',
            'membership-plans.delete',
            'membership-plans.toggle',

            'membership-orders.view',
            'membership-orders.sync-midtrans',

            'members.view',
            'members.update',

            'member-upgrades.view',
            'member-upgrades.review',

            'wallet-deposits.view',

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
        | Super Admin memperoleh seluruh permission aplikasi.
        | Ini sesuai target bahwa Super Admin memiliki full control,
        | termasuk Admin Management, License System, Global Settings,
        | API Settings, Monitoring, Logs, Backup, dan Security.
        |
        */

        $superAdminRole = Role::query()
            ->firstOrCreate([
                'name' =>
                    'super_admin',

                'guard_name' =>
                    'web',
            ]);

        $superAdminRole->syncPermissions(
            Permission::query()
                ->where(
                    'guard_name',
                    'web'
                )
                ->get()
        );

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}
