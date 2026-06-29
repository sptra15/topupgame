<?php

namespace App\Http\Requests\Frontend;

use App\Models\Transaction;
use App\Support\SystemSettingManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Throwable;

class StoreGuestCheckoutRequest extends FormRequest
{
    /**
     * Guest dan user login sama-sama boleh mengirim checkout.
     *
     * Pembatasan checkout, wallet, dan voucher dilakukan pada
     * validasi tambahan agar tetap aman dari manipulasi browser.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi data sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $paymentMethodCode = Str::lower(
            trim(
                (string) $this->input(
                    'payment_method_code'
                )
            )
        );

        $paymentMethodId = trim(
            (string) $this->input(
                'payment_method_id'
            )
        );

        $this->merge([
            /**
             * Email selalu disimpan menggunakan huruf kecil.
             */
            'customer_email' =>
                Str::lower(
                    trim(
                        (string) $this->input(
                            'customer_email'
                        )
                    )
                ),

            /**
             * Kode voucher selalu disimpan menggunakan huruf besar.
             */
            'voucher_code' =>
                Str::upper(
                    trim(
                        (string) $this->input(
                            'voucher_code'
                        )
                    )
                ),

            /**
             * payment_method_code hanya digunakan untuk pembayaran
             * internal seperti wallet.
             */
            'payment_method_code' =>
                $paymentMethodCode !== ''
                    ? $paymentMethodCode
                    : null,

            /**
             * Input kosong diubah menjadi null agar validasi nullable
             * bekerja dengan benar ketika wallet dipilih.
             */
            'payment_method_id' =>
                $paymentMethodId !== ''
                    ? $paymentMethodId
                    : null,
        ]);
    }

    /**
     * Aturan validasi checkout.
     *
     * Validasi produk, harga, voucher, saldo wallet, dan status payment
     * method tetap diperiksa kembali pada service backend.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | PRODUCT
            |--------------------------------------------------------------------------
            */

            'product_id' => [
                'required',
                'integer',

                Rule::exists(
                    'products',
                    'id'
                )->whereNull(
                    'deleted_at'
                ),
            ],

            /*
            |--------------------------------------------------------------------------
            | INTERNAL PAYMENT METHOD CODE
            |--------------------------------------------------------------------------
            */

            'payment_method_code' => [
                'nullable',
                'string',
                'max:100',

                Rule::in([
                    Transaction::PAYMENT_METHOD_WALLET,
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | EXTERNAL PAYMENT METHOD ID
            |--------------------------------------------------------------------------
            */

            'payment_method_id' => [
                Rule::requiredIf(
                    fn (): bool =>
                        ! $this->wantsWalletPayment()
                ),

                'nullable',
                'integer',

                Rule::exists(
                    'payment_methods',
                    'id'
                )->whereNull(
                    'deleted_at'
                ),
            ],

            /*
            |--------------------------------------------------------------------------
            | GAME ACCOUNT
            |--------------------------------------------------------------------------
            */

            'player_id' => [
                'required',
                'string',
                'min:2',
                'max:150',
            ],

            'server_id' => [
                'nullable',
                'string',
                'max:150',
            ],

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER EMAIL
            |--------------------------------------------------------------------------
            */

            'customer_email' => [
                'required',
                'email',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | VOUCHER
            |--------------------------------------------------------------------------
            */

            'voucher_code' => [
                'nullable',
                'string',
                'max:80',
                'regex:/^[A-Z0-9_-]+$/',
            ],
        ];
    }

    /**
     * Validasi tambahan setelah aturan dasar selesai dijalankan.
     */
    public function after(): array
    {
        return [
            function (
                Validator $validator
            ): void {
                /*
                |--------------------------------------------------------------------------
                | SYSTEM SETTINGS VALIDATION
                |--------------------------------------------------------------------------
                |
                | Ini adalah validasi penting dari backend.
                |
                | Jadi meskipun user memanipulasi JavaScript/browser,
                | server tetap menolak checkout jika fitur dimatikan
                | dari Super Admin → System Settings → Checkout.
                |
                */

                $this->validateSystemSettings(
                    validator:
                        $validator
                );

                /*
                |--------------------------------------------------------------------------
                | WALLET VALIDATION
                |--------------------------------------------------------------------------
                */

                if (
                    ! $this->wantsWalletPayment()
                ) {
                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | GUEST CANNOT USE WALLET
                |--------------------------------------------------------------------------
                */

                if (
                    $this->user()
                    ===
                    null
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'payment_method_code',
                            'Saldo wallet hanya dapat digunakan setelah login.'
                        );

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | SUPER ADMIN PREVIEW CANNOT CREATE REAL WALLET PAYMENT
                |--------------------------------------------------------------------------
                */

                if (
                    $this
                        ->user()
                        ?->hasRole(
                            'super_admin'
                        )
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'payment_method_code',
                            'Pembayaran wallet tidak tersedia dalam mode preview super admin.'
                        );
                }
            },
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | PRODUCT
            |--------------------------------------------------------------------------
            */

            'product_id.required' =>
                'Produk top up wajib dipilih.',

            'product_id.integer' =>
                'Produk top up tidak valid.',

            'product_id.exists' =>
                'Produk top up tidak ditemukan.',

            /*
            |--------------------------------------------------------------------------
            | PAYMENT METHOD
            |--------------------------------------------------------------------------
            */

            'payment_method_code.string' =>
                'Kode metode pembayaran tidak valid.',

            'payment_method_code.max' =>
                'Kode metode pembayaran maksimal terdiri dari 100 karakter.',

            'payment_method_code.in' =>
                'Metode pembayaran internal tidak didukung.',

            'payment_method_id.required' =>
                'Metode pembayaran wajib dipilih.',

            'payment_method_id.integer' =>
                'Metode pembayaran tidak valid.',

            'payment_method_id.exists' =>
                'Metode pembayaran tidak ditemukan.',

            /*
            |--------------------------------------------------------------------------
            | GAME ACCOUNT
            |--------------------------------------------------------------------------
            */

            'player_id.required' =>
                'User ID atau Player ID wajib diisi.',

            'player_id.string' =>
                'User ID atau Player ID tidak valid.',

            'player_id.min' =>
                'User ID atau Player ID minimal terdiri dari 2 karakter.',

            'player_id.max' =>
                'User ID atau Player ID maksimal terdiri dari 150 karakter.',

            'server_id.string' =>
                'Server ID tidak valid.',

            'server_id.max' =>
                'Server ID maksimal terdiri dari 150 karakter.',

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER EMAIL
            |--------------------------------------------------------------------------
            */

            'customer_email.required' =>
                'Email invoice wajib diisi.',

            'customer_email.email' =>
                'Format email invoice belum valid.',

            'customer_email.max' =>
                'Email maksimal terdiri dari 255 karakter.',

            /*
            |--------------------------------------------------------------------------
            | VOUCHER
            |--------------------------------------------------------------------------
            */

            'voucher_code.string' =>
                'Kode voucher tidak valid.',

            'voucher_code.max' =>
                'Kode voucher maksimal terdiri dari 80 karakter.',

            'voucher_code.regex' =>
                'Kode voucher hanya boleh berisi huruf, angka, tanda hubung, dan underscore.',
        ];
    }

    /**
     * Memeriksa apakah customer memilih pembayaran wallet.
     *
     * Method ini dapat digunakan kembali oleh controller.
     */
    public function wantsWalletPayment(): bool
    {
        return Str::lower(
            trim(
                (string) $this->input(
                    'payment_method_code'
                )
            )
        )
        ===
        Transaction::PAYMENT_METHOD_WALLET;
    }

    /**
     * Validasi fitur checkout berdasarkan System Settings.
     */
    private function validateSystemSettings(Validator $validator): void
    {
        try {
            if (
                ! Schema::hasTable(
                    'system_settings'
                )
            ) {
                return;
            }

            /** @var SystemSettingManager $settings */
            $settings =
                app(
                    SystemSettingManager::class
                );

            $checkout =
                $settings->checkout();

            $guestCheckoutEnabled =
                (bool) (
                    $checkout[
                        'guest_checkout_enabled'
                    ]
                    ??
                    true
                );

            $userCheckoutEnabled =
                (bool) (
                    $checkout[
                        'user_checkout_enabled'
                    ]
                    ??
                    true
                );

            $walletPaymentEnabled =
                (bool) (
                    $checkout[
                        'wallet_payment_enabled'
                    ]
                    ??
                    true
                );

            $voucherEnabled =
                (bool) (
                    $checkout[
                        'voucher_enabled'
                    ]
                    ??
                    true
                );

            /*
            |--------------------------------------------------------------------------
            | GUEST CHECKOUT
            |--------------------------------------------------------------------------
            */

            if (
                ! $this->user()
                &&
                ! $guestCheckoutEnabled
            ) {
                $validator
                    ->errors()
                    ->add(
                        'checkout',
                        'Guest checkout sedang dinonaktifkan oleh administrator. Silakan login atau hubungi support.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | USER CHECKOUT
            |--------------------------------------------------------------------------
            */

            if (
                $this->user()
                &&
                ! $userCheckoutEnabled
            ) {
                $validator
                    ->errors()
                    ->add(
                        'checkout',
                        'User checkout sedang dinonaktifkan oleh administrator.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | WALLET PAYMENT
            |--------------------------------------------------------------------------
            */

            if (
                $this->wantsWalletPayment()
                &&
                ! $walletPaymentEnabled
            ) {
                $validator
                    ->errors()
                    ->add(
                        'payment_method_code',
                        'Pembayaran menggunakan wallet sedang dinonaktifkan oleh administrator.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | VOUCHER
            |--------------------------------------------------------------------------
            */

            if (
                filled(
                    $this->input(
                        'voucher_code'
                    )
                )
                &&
                ! $voucherEnabled
            ) {
                $validator
                    ->errors()
                    ->add(
                        'voucher_code',
                        'Fitur voucher sedang dinonaktifkan oleh administrator.'
                    );
            }
        } catch (Throwable) {
            /*
            |--------------------------------------------------------------------------
            | SAFE FALLBACK
            |--------------------------------------------------------------------------
            |
            | Jika setting belum siap, jangan membuat checkout rusak.
            | Validasi utama tetap berjalan.
            |
            */
            return;
        }
    }
}
