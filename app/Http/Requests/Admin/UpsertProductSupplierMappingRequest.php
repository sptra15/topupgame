<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertProductSupplierMappingRequest extends FormRequest
{
    /**
     * Route sudah dibatasi permission.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi checkbox.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' =>
                $this->boolean('is_active'),
        ]);
    }

    /**
     * Aturan validasi mapping.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id'),
            ],

            'markup_type' => [
                'required',
                Rule::in([
                    'fixed',
                    'percentage',
                ]),
            ],

            'markup_amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'selling_price_override' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'is_active' => [
                'required',
                'boolean',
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
            'product_id.required' => 'Produk website wajib dipilih.',
            'product_id.exists' => 'Produk website tidak ditemukan.',

            'markup_type.required' => 'Jenis markup wajib dipilih.',
            'markup_type.in' => 'Jenis markup tidak valid.',

            'markup_amount.required' => 'Nilai markup wajib diisi.',
            'markup_amount.numeric' => 'Nilai markup harus berupa angka.',
            'markup_amount.min' => 'Nilai markup tidak boleh negatif.',

            'selling_price_override.numeric' => 'Override harga jual harus berupa angka.',
            'selling_price_override.min' => 'Override harga jual tidak boleh negatif.',

            'is_active.boolean' => 'Status mapping tidak valid.',
        ];
    }
}