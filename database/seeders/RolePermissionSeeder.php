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
     * pengunjung yang belum login. Guest tetap dapat melihat katalog
     * game, menggunakan voucher tertentu, dan membuat transaksi melalui
     * route publik.
     */
    public function run(): void
    {
        /**
         * Bersihkan cache permission sebelum mengubah data.
         */
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        /**
         * Daftar seluruh permission aplikasi.
         *
         * Permission lama tetap dipertahankan agar halaman UI lama
         * dan route baru dapat berjalan secara bersamaan.
         *
         * @var array<int, string> $permissions
         */
        $permissions = [
            /*
            |--------------------------------------------------------------------------
            | CUSTOMER PERMISSIONS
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
            | MEMBER PERMISSIONS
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
            | TRANSACTION MANAGEMENT
            |--------------------------------------------------------------------------
            |
            | transactions.update-status dipertahankan untuk kompatibilitas
            | dengan kode lama.
            |
            | transactions.update digunakan oleh route backend terbaru.
            |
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
            | MEMBER UPGRADE MANAGEMENT
            |--------------------------------------------------------------------------
            */

            'member-upgrades.view',
            'member-upgrades.review',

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
            |
            | Digiflazz, Midtrans, dan provider API lainnya hanya dikelola
            | oleh super admin.
            |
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
            |
            | Permission ini tetap dipertahankan karena halaman UI preview
            | lama masih menggunakan nama api-settings.
            |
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

        /**
         * Buat seluruh permission yang belum tersedia.
         */
        foreach ($permissions as $permissionName) {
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
        |
        | Role user diberikan otomatis ketika seseorang mendaftar
        | melalui halaman frontend.
        |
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
            'customer.orders.create',
        ]);

        /*
        |--------------------------------------------------------------------------
        | MEMBER ROLE
        |--------------------------------------------------------------------------
        |
        | Member memperoleh seluruh hak user ditambah benefit khusus
        | membership.
        |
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
        |
        | Admin tidak memperoleh akses ke:
        | - konfigurasi API global
        | - role dan permission
        | - license
        | - system settings
        | - backup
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

            /*
            |--------------------------------------------------------------------------
            | Categories
            |--------------------------------------------------------------------------
            */

            'categories.view',
            'categories.create',
            'categories.update',
            'categories.delete',

            /*
            |--------------------------------------------------------------------------
            | Games
            |--------------------------------------------------------------------------
            */

            'games.view',
            'games.create',
            'games.update',
            'games.delete',
            'games.sync',

            /*
            |--------------------------------------------------------------------------
            | Products
            |--------------------------------------------------------------------------
            */

            'products.view',
            'products.create',
            'products.update',
            'products.delete',
            'products.sync',

            /*
            |--------------------------------------------------------------------------
            | Supplier Products
            |--------------------------------------------------------------------------
            */

            'supplier-products.view',
            'supplier-products.create',
            'supplier-products.update',
            'supplier-products.delete',
            'supplier-products.map',

            /*
            |--------------------------------------------------------------------------
            | Transactions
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
            | Payments
            |--------------------------------------------------------------------------
            */

            'payments.view',
            'payments.create',
            'payments.update',
            'payments.delete',
            'payments.test-connection',

            /*
            |--------------------------------------------------------------------------
            | Vouchers
            |--------------------------------------------------------------------------
            */

            'vouchers.view',
            'vouchers.create',
            'vouchers.update',
            'vouchers.delete',
            'vouchers.toggle',

            /*
            |--------------------------------------------------------------------------
            | Promo Campaigns
            |--------------------------------------------------------------------------
            */

            'promos.view',
            'promos.create',
            'promos.update',
            'promos.delete',
            'promos.toggle',

            /*
            |--------------------------------------------------------------------------
            | Member Upgrade Requests
            |--------------------------------------------------------------------------
            */

            'member-upgrades.view',
            'member-upgrades.review',

            /*
            |--------------------------------------------------------------------------
            | CMS
            |--------------------------------------------------------------------------
            */

            'cms.view',
            'cms.manage',

            /*
            |--------------------------------------------------------------------------
            | Media
            |--------------------------------------------------------------------------
            */

            'media.view',
            'media.upload',
            'media.update',
            'media.delete',

            /*
            |--------------------------------------------------------------------------
            | Blogs
            |--------------------------------------------------------------------------
            */

            'blogs.view',
            'blogs.create',
            'blogs.update',
            'blogs.delete',

            /*
            |--------------------------------------------------------------------------
            | Customers
            |--------------------------------------------------------------------------
            */

            'customers.view',
            'customers.update',

            /*
            |--------------------------------------------------------------------------
            | Reports
            |--------------------------------------------------------------------------
            */

            'reports.view',
            'reports.export',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN ROLE
        |--------------------------------------------------------------------------
        |
        | Super admin memperoleh seluruh permission aplikasi,
        | termasuk seluruh permission admin.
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

        /**
         * Bersihkan kembali cache setelah seluruh perubahan selesai.
         */
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}
