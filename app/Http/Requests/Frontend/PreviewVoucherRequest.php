<?php

namespace App\Http\Requests\Frontend;

use App\Support\SystemSettingManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Throwable;

class PreviewVoucherRequest extends FormRequest
{
    /**
     * Guest dan user login boleh memeriksa voucher.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi input.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'voucher_code' =>
                Str::upper(
                    trim(
                        (string) $this->input(
                            'voucher_code'
                        )
                    )
                ),

            'customer_email' =>
                Str::lower(
                    trim(
                        (string) $this->input(
                            'customer_email'
                        )
                    )
                ),
        ]);
    }

    /**
     * Aturan validasi preview.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'voucher_code' => [
                'required',
                'string',
                'max:80',
                'regex:/^[A-Z0-9_-]+$/',
            ],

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

            'customer_email' => [
                'required',
                'email',
                'max:255',
            ],
        ];
    }

    /**
     * Validasi tambahan dari System Settings.
     */
    public function after(): array
    {
        return [
            function (
                Validator $validator
            ): void {
                if (
                    ! $this->isVoucherFeatureEnabled()
                ) {
                    $validator
                        ->errors()
                        ->add(
                            'voucher_code',
                            'Fitur voucher sedang dinonaktifkan oleh administrator.'
                        );
                }
            },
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
            'voucher_code.required' =>
                'Masukkan kode voucher terlebih dahulu.',

            'voucher_code.regex' =>
                'Format kode voucher tidak valid.',

            'voucher_code.max' =>
                'Kode voucher terlalu panjang.',

            'product_id.required' =>
                'Pilih nominal top up terlebih dahulu.',

            'product_id.exists' =>
                'Produk top up tidak ditemukan.',

            'customer_email.required' =>
                'Masukkan email invoice terlebih dahulu.',

            'customer_email.email' =>
                'Format email invoice belum valid.',
        ];
    }

    /**
     * Cek fitur voucher dari System Settings.
     */
    private function isVoucherFeatureEnabled(): bool
    {
        try {
            if (
                ! Schema::hasTable(
                    'system_settings'
                )
            ) {
                return true;
            }

            /** @var SystemSettingManager $settings */
            $settings =
                app(
                    SystemSettingManager::class
                );

            $checkout =
                $settings->checkout();

            return (bool) (
                $checkout[
                    'voucher_enabled'
                ]
                ??
                true
            );
        } catch (Throwable) {
            return true;
        }
    }
}
