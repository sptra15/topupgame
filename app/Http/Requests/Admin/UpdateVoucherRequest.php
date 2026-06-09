<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateVoucherRequest extends FormRequest
{
    /**
     * Route sudah dilindungi permission.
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
            'code' => Str::upper(
                trim(
                    (string) $this->input('code')
                )
            ),

            'name' => trim(
                (string) $this->input('name')
            ),

            'description' => filled(
                $this->input('description')
            )
                ? trim(
                    (string) $this->input('description')
                )
                : null,

            'max_discount' => filled(
                $this->input('max_discount')
            )
                ? $this->input('max_discount')
                : null,

            'usage_limit' => filled(
                $this->input('usage_limit')
            )
                ? $this->input('usage_limit')
                : null,

            'starts_at' => filled(
                $this->input('starts_at')
            )
                ? $this->input('starts_at')
                : null,

            'ends_at' => filled(
                $this->input('ends_at')
            )
                ? $this->input('ends_at')
                : null,

            'is_active' => $this->boolean(
                'is_active'
            ),
        ]);
    }

    /**
     * Aturan validasi update voucher.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $voucher = $this->route(
            'voucher'
        );

        return [
            'code' => [
                'required',
                'string',
                'max:80',
                'regex:/^[A-Z0-9_-]+$/',

                Rule::unique(
                    'vouchers',
                    'code'
                )
                    ->whereNull(
                        'deleted_at'
                    )
                    ->ignore(
                        $voucher
                    ),
            ],

            'name' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'audience' => [
                'required',
                Rule::in([
                    'guest',
                    'user',
                    'member',
                    'all',
                ]),
            ],

            'discount_type' => [
                'required',
                Rule::in([
                    'fixed',
                    'percentage',
                ]),
            ],

            'discount_value' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'max_discount' => [
                'nullable',
                'numeric',
                'gte:0',
            ],

            'min_purchase' => [
                'required',
                'numeric',
                'gte:0',
            ],

            'usage_limit' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Gunakan pesan validasi yang sama dengan form tambah.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' =>
                'Kode voucher wajib diisi.',

            'code.unique' =>
                'Kode voucher sudah digunakan.',

            'code.regex' =>
                'Kode voucher hanya boleh berisi huruf kapital, angka, tanda hubung, dan underscore.',

            'code.max' =>
                'Kode voucher maksimal terdiri dari 80 karakter.',

            'name.required' =>
                'Nama voucher wajib diisi.',

            'name.min' =>
                'Nama voucher minimal terdiri dari 3 karakter.',

            'name.max' =>
                'Nama voucher maksimal terdiri dari 150 karakter.',

            'audience.required' =>
                'Target pengguna voucher wajib dipilih.',

            'audience.in' =>
                'Target pengguna voucher tidak valid.',

            'discount_type.required' =>
                'Jenis diskon wajib dipilih.',

            'discount_type.in' =>
                'Jenis diskon tidak valid.',

            'discount_value.required' =>
                'Nilai diskon wajib diisi.',

            'discount_value.numeric' =>
                'Nilai diskon harus berupa angka.',

            'discount_value.gt' =>
                'Nilai diskon harus lebih besar dari nol.',

            'max_discount.numeric' =>
                'Maksimal diskon harus berupa angka.',

            'max_discount.gte' =>
                'Maksimal diskon tidak boleh negatif.',

            'min_purchase.required' =>
                'Minimal pembelian wajib diisi.',

            'min_purchase.numeric' =>
                'Minimal pembelian harus berupa angka.',

            'min_purchase.gte' =>
                'Minimal pembelian tidak boleh negatif.',

            'usage_limit.integer' =>
                'Kuota penggunaan harus berupa angka bulat.',

            'usage_limit.min' =>
                'Kuota penggunaan minimal bernilai satu.',

            'starts_at.date' =>
                'Tanggal mulai voucher tidak valid.',

            'ends_at.date' =>
                'Tanggal akhir voucher tidak valid.',

            'ends_at.after_or_equal' =>
                'Tanggal akhir voucher tidak boleh lebih awal dari tanggal mulai.',

            'is_active.boolean' =>
                'Status voucher tidak valid.',
        ];
    }
}
