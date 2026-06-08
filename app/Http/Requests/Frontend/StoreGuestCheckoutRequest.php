<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreGuestCheckoutRequest extends FormRequest
{
    /**
     * Guest dan user login sama-sama boleh checkout.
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
        $this->merge([
            'customer_email' => Str::lower(
                trim(
                    (string) $this->input(
                        'customer_email'
                    )
                )
            ),

            'voucher_code' => Str::upper(
                trim(
                    (string) $this->input(
                        'voucher_code'
                    )
                )
            ),
        ]);
    }

    /**
     * Aturan validasi checkout.
     *
     * Validasi voucher lanjutan dilakukan VoucherService.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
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

            'payment_method_id' => [
                'required',
                'integer',

                Rule::exists(
                    'payment_methods',
                    'id'
                )->whereNull(
                    'deleted_at'
                ),
            ],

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

            'customer_email' => [
                'required',
                'email',
                'max:255',
            ],

            /**
             * Voucher bersifat opsional.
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
     * Pesan validasi.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_id.required' =>
                'Produk top up wajib dipilih.',

            'product_id.integer' =>
                'Produk top up tidak valid.',

            'product_id.exists' =>
                'Produk top up tidak ditemukan.',

            'payment_method_id.required' =>
                'Metode pembayaran wajib dipilih.',

            'payment_method_id.integer' =>
                'Metode pembayaran tidak valid.',

            'payment_method_id.exists' =>
                'Metode pembayaran tidak ditemukan.',

            'player_id.required' =>
                'User ID atau Player ID wajib diisi.',

            'player_id.min' =>
                'User ID atau Player ID minimal terdiri dari 2 karakter.',

            'player_id.max' =>
                'User ID atau Player ID maksimal terdiri dari 150 karakter.',

            'server_id.max' =>
                'Server ID maksimal terdiri dari 150 karakter.',

            'customer_email.required' =>
                'Email invoice wajib diisi.',

            'customer_email.email' =>
                'Format email invoice belum valid.',

            'customer_email.max' =>
                'Email maksimal terdiri dari 255 karakter.',

            'voucher_code.max' =>
                'Kode voucher maksimal terdiri dari 80 karakter.',

            'voucher_code.regex' =>
                'Kode voucher hanya boleh berisi huruf, angka, tanda hubung, dan underscore.',
        ];
    }
}