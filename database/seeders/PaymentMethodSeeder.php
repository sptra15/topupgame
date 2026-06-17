<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Membuat atau memperbarui metode pembayaran awal.
     *
     * Seeder menggunakan updateOrCreate() agar aman dijalankan ulang.
     *
     * Catatan:
     * - DANA dan OVO tetap disimpan sebagai referensi, tetapi dinonaktifkan
     *   karena belum tersedia pada daftar channel Snap yang dipakai project.
     *
     * - QRIS menggunakan provider_code qris. Resolver aplikasi akan
     *   memetakannya menuju channel Snap gopay agar QRIS dapat digunakan.
     *
     * - Virtual Account memakai kode internal database yang mudah dibaca.
     *   Resolver aplikasi akan memetakan kode tersebut menuju channel Snap:
     *
     *   bank_transfer_bca → bca_va
     *   bank_transfer_bri → bri_va
     *   bank_transfer_bni → bni_va
     */
    public function run(): void
    {
        $paymentMethods = [
            /*
            |--------------------------------------------------------------------------
            | QRIS
            |--------------------------------------------------------------------------
            */

            [
                'code' =>
                    'qris',

                'name' =>
                    'QRIS',

                'group_name' =>
                    'qris',

                'description' =>
                    'Scan QR menggunakan aplikasi pembayaran favorit Anda.',

                'icon' =>
                    '▦',

                'provider' =>
                    'midtrans',

                'provider_code' =>
                    'qris',

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    0,

                'min_amount' =>
                    1000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    1,

                'is_recommended' =>
                    true,

                'is_active' =>
                    true,
            ],

            /*
            |--------------------------------------------------------------------------
            | E-WALLET
            |--------------------------------------------------------------------------
            */

            [
                'code' =>
                    'gopay',

                'name' =>
                    'GoPay',

                'group_name' =>
                    'ewallet',

                'description' =>
                    'Bayar menggunakan saldo GoPay.',

                'icon' =>
                    '📱',

                'provider' =>
                    'midtrans',

                'provider_code' =>
                    'gopay',

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    1000,

                'min_amount' =>
                    1000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    2,

                'is_recommended' =>
                    false,

                'is_active' =>
                    true,
            ],

            /**
             * DANA belum diaktifkan karena resolver Snap project
             * belum mempunyai channel spesifik yang didukung.
             */
            [
                'code' =>
                    'dana',

                'name' =>
                    'DANA',

                'group_name' =>
                    'ewallet',

                'description' =>
                    'Metode pembayaran DANA belum tersedia untuk sementara.',

                'icon' =>
                    '💳',

                'provider' =>
                    'midtrans',

                'provider_code' =>
                    'dana',

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    1000,

                'min_amount' =>
                    1000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    3,

                'is_recommended' =>
                    false,

                'is_active' =>
                    false,
            ],

            /**
             * OVO belum diaktifkan karena resolver Snap project
             * belum mempunyai channel spesifik yang didukung.
             */
            [
                'code' =>
                    'ovo',

                'name' =>
                    'OVO',

                'group_name' =>
                    'ewallet',

                'description' =>
                    'Metode pembayaran OVO belum tersedia untuk sementara.',

                'icon' =>
                    '🟣',

                'provider' =>
                    'midtrans',

                'provider_code' =>
                    'ovo',

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    1000,

                'min_amount' =>
                    1000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    4,

                'is_recommended' =>
                    false,

                'is_active' =>
                    false,
            ],

            /*
            |--------------------------------------------------------------------------
            | VIRTUAL ACCOUNT
            |--------------------------------------------------------------------------
            */

            [
                'code' =>
                    'bca_va',

                'name' =>
                    'BCA Virtual Account',

                'group_name' =>
                    'virtual_account',

                'description' =>
                    'Transfer melalui ATM, mobile banking, atau internet banking BCA.',

                'icon' =>
                    '🏦',

                'provider' =>
                    'midtrans',

                'provider_code' =>
                    'bank_transfer_bca',

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    4000,

                'min_amount' =>
                    10000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    5,

                'is_recommended' =>
                    false,

                'is_active' =>
                    true,
            ],

            [
                'code' =>
                    'bri_va',

                'name' =>
                    'BRI Virtual Account',

                'group_name' =>
                    'virtual_account',

                'description' =>
                    'Transfer melalui ATM, BRImo, atau internet banking BRI.',

                'icon' =>
                    '🏧',

                'provider' =>
                    'midtrans',

                'provider_code' =>
                    'bank_transfer_bri',

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    4000,

                'min_amount' =>
                    10000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    6,

                'is_recommended' =>
                    false,

                'is_active' =>
                    true,
            ],

            [
                'code' =>
                    'bni_va',

                'name' =>
                    'BNI Virtual Account',

                'group_name' =>
                    'virtual_account',

                'description' =>
                    'Transfer melalui ATM atau mobile banking BNI.',

                'icon' =>
                    '🏦',

                'provider' =>
                    'midtrans',

                'provider_code' =>
                    'bank_transfer_bni',

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    4000,

                'min_amount' =>
                    10000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    7,

                'is_recommended' =>
                    false,

                'is_active' =>
                    true,
            ],

            /*
            |--------------------------------------------------------------------------
            | MANUAL TRANSFER
            |--------------------------------------------------------------------------
            |
            | Metode manual tetap disimpan untuk pengembangan berikutnya,
            | tetapi tidak ditampilkan pada checkout otomatis.
            |
            */

            [
                'code' =>
                    'manual_transfer',

                'name' =>
                    'Manual Transfer',

                'group_name' =>
                    'manual',

                'description' =>
                    'Transfer manual dan konfirmasi pembayaran melalui admin.',

                'icon' =>
                    '💰',

                'provider' =>
                    'manual',

                'provider_code' =>
                    null,

                'fee_type' =>
                    'fixed',

                'fee_amount' =>
                    0,

                'min_amount' =>
                    1000,

                'max_amount' =>
                    null,

                'sort_order' =>
                    8,

                'is_recommended' =>
                    false,

                'is_active' =>
                    false,
            ],
        ];

        foreach (
            $paymentMethods
            as
            $paymentMethod
        ) {
            PaymentMethod::updateOrCreate(
                [
                    'code' =>
                        $paymentMethod['code'],
                ],
                $paymentMethod
            );
        }
    }
}
