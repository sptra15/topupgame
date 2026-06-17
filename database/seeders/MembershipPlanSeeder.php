<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    /**
     * Membuat paket membership awal.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' =>
                    'Member 30 Hari',

                'slug' =>
                    'member-30-hari',

                'description' =>
                    'Paket membership bulanan untuk menikmati harga member dan voucher eksklusif.',

                'price' =>
                    25000,

                'duration_days' =>
                    30,

                'badge' =>
                    'Paling Fleksibel',

                'benefits' => [
                    'Harga khusus member',
                    'Voucher khusus member',
                    'Promo eksklusif',
                    'Prioritas informasi campaign',
                ],

                'is_featured' =>
                    false,

                'is_active' =>
                    true,

                'sort_order' =>
                    10,
            ],
            [
                'name' =>
                    'Member 90 Hari',

                'slug' =>
                    'member-90-hari',

                'description' =>
                    'Paket membership tiga bulan dengan harga lebih hemat.',

                'price' =>
                    65000,

                'duration_days' =>
                    90,

                'badge' =>
                    'Paling Populer',

                'benefits' => [
                    'Harga khusus member',
                    'Voucher khusus member',
                    'Promo eksklusif',
                    'Masa aktif lebih panjang',
                ],

                'is_featured' =>
                    true,

                'is_active' =>
                    true,

                'sort_order' =>
                    20,
            ],
            [
                'name' =>
                    'Member 365 Hari',

                'slug' =>
                    'member-365-hari',

                'description' =>
                    'Paket membership tahunan untuk customer aktif.',

                'price' =>
                    200000,

                'duration_days' =>
                    365,

                'badge' =>
                    'Hemat Tahunan',

                'benefits' => [
                    'Harga khusus member selama satu tahun',
                    'Voucher khusus member',
                    'Promo eksklusif',
                    'Tidak perlu perpanjang setiap bulan',
                ],

                'is_featured' =>
                    false,

                'is_active' =>
                    true,

                'sort_order' =>
                    30,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::query()
                ->updateOrCreate(
                    [
                        'slug' =>
                            $plan['slug'],
                    ],
                    $plan
                );
        }
    }
}