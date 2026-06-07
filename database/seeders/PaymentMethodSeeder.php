<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Membuat metode pembayaran awal.
     */
    public function run(): void
    {
        $paymentMethods = [
            [
                'code' => 'qris',
                'name' => 'QRIS',
                'group_name' => 'qris',
                'description' => 'Scan QR menggunakan aplikasi pembayaran favorit Anda.',
                'icon' => '▦',
                'provider' => 'midtrans',
                'provider_code' => 'qris',
                'fee_type' => 'fixed',
                'fee_amount' => 0,
                'min_amount' => 1000,
                'max_amount' => null,
                'sort_order' => 1,
                'is_recommended' => true,
                'is_active' => true,
            ],
            [
                'code' => 'gopay',
                'name' => 'GoPay',
                'group_name' => 'ewallet',
                'description' => 'Bayar menggunakan saldo GoPay.',
                'icon' => '📱',
                'provider' => 'midtrans',
                'provider_code' => 'gopay',
                'fee_type' => 'fixed',
                'fee_amount' => 1000,
                'min_amount' => 1000,
                'max_amount' => null,
                'sort_order' => 2,
                'is_recommended' => false,
                'is_active' => true,
            ],
            [
                'code' => 'dana',
                'name' => 'DANA',
                'group_name' => 'ewallet',
                'description' => 'Bayar menggunakan saldo DANA.',
                'icon' => '💳',
                'provider' => 'midtrans',
                'provider_code' => 'dana',
                'fee_type' => 'fixed',
                'fee_amount' => 1000,
                'min_amount' => 1000,
                'max_amount' => null,
                'sort_order' => 3,
                'is_recommended' => false,
                'is_active' => true,
            ],
            [
                'code' => 'ovo',
                'name' => 'OVO',
                'group_name' => 'ewallet',
                'description' => 'Bayar menggunakan saldo OVO.',
                'icon' => '🟣',
                'provider' => 'midtrans',
                'provider_code' => 'ovo',
                'fee_type' => 'fixed',
                'fee_amount' => 1000,
                'min_amount' => 1000,
                'max_amount' => null,
                'sort_order' => 4,
                'is_recommended' => false,
                'is_active' => true,
            ],
            [
                'code' => 'bca_va',
                'name' => 'BCA Virtual Account',
                'group_name' => 'virtual_account',
                'description' => 'Transfer melalui ATM, mobile banking, atau internet banking BCA.',
                'icon' => '🏦',
                'provider' => 'midtrans',
                'provider_code' => 'bank_transfer_bca',
                'fee_type' => 'fixed',
                'fee_amount' => 4000,
                'min_amount' => 10000,
                'max_amount' => null,
                'sort_order' => 5,
                'is_recommended' => false,
                'is_active' => true,
            ],
            [
                'code' => 'bri_va',
                'name' => 'BRI Virtual Account',
                'group_name' => 'virtual_account',
                'description' => 'Transfer melalui ATM, BRImo, atau internet banking BRI.',
                'icon' => '🏧',
                'provider' => 'midtrans',
                'provider_code' => 'bank_transfer_bri',
                'fee_type' => 'fixed',
                'fee_amount' => 4000,
                'min_amount' => 10000,
                'max_amount' => null,
                'sort_order' => 6,
                'is_recommended' => false,
                'is_active' => true,
            ],
            [
                'code' => 'bni_va',
                'name' => 'BNI Virtual Account',
                'group_name' => 'virtual_account',
                'description' => 'Transfer melalui ATM atau mobile banking BNI.',
                'icon' => '🏦',
                'provider' => 'midtrans',
                'provider_code' => 'bank_transfer_bni',
                'fee_type' => 'fixed',
                'fee_amount' => 4000,
                'min_amount' => 10000,
                'max_amount' => null,
                'sort_order' => 7,
                'is_recommended' => false,
                'is_active' => true,
            ],
            [
                'code' => 'manual_transfer',
                'name' => 'Manual Transfer',
                'group_name' => 'manual',
                'description' => 'Transfer manual dan konfirmasi pembayaran melalui admin.',
                'icon' => '💰',
                'provider' => 'manual',
                'provider_code' => null,
                'fee_type' => 'fixed',
                'fee_amount' => 0,
                'min_amount' => 1000,
                'max_amount' => null,
                'sort_order' => 8,
                'is_recommended' => false,
                'is_active' => false,
            ],
        ];

        foreach ($paymentMethods as $paymentMethod) {
            PaymentMethod::updateOrCreate(
                [
                    'code' => $paymentMethod['code'],
                ],
                $paymentMethod
            );
        }
    }
}
