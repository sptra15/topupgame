<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seluruh seeder fondasi aplikasi.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SuperAdminSeeder::class,
            MasterDataSeeder::class,
            PaymentMethodSeeder::class,
            TransactionPermissionSeeder::class,
            ApiIntegrationSeeder::class,
            ApiIntegrationPermissionSeeder::class,
            SupplierProductPermissionSeeder::class,
            VoucherPermissionSeeder::class,
            PromoPermissionSeeder::class,
            MemberUpgradePermissionSeeder::class,
            MembershipPlanSeeder::class,
            SystemSettingSeeder::class,
            NotificationSecuritySettingSeeder::class,

        ]);
    }
}
