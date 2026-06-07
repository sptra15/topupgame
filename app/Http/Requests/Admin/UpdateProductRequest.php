<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Route sudah dilindungi middleware permission.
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
        $providerSku = trim(
            (string) $this->input('provider_sku')
        );

        $this->merge([
            'sku' => Str::upper(
                trim(
                    (string) $this->input('sku')
                )
            ),

            'provider_sku' => $providerSku !== ''
                ? Str::upper($providerSku)
                : null,

            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active'),
            'price_is_active' => $this->boolean('price_is_active'),
        ]);
    }

    /**
     * Aturan validasi edit produk.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'game_id' => [
                'required',
                'integer',
                Rule::exists('games', 'id')
                    ->whereNull('deleted_at'),
            ],

            'sku' => [
                'required',
                'string',
                'max:120',
                Rule::unique('products', 'sku')
                    ->ignore($product),
            ],

            'provider_sku' => [
                'nullable',
                'string',
                'max:150',
            ],

            'name' => [
                'required',
                'string',
                'min:2',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:30',
            ],

            'badge' => [
                'nullable',
                'string',
                'max:50',
            ],

            'fulfillment_type' => [
                'required',
                Rule::in([
                    'instant',
                    'manual',
                ]),
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'cost_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'selling_price' => [
                'required',
                'numeric',
                'min:0',
                'gte:cost_price',
            ],

            'original_price' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:selling_price',
            ],

            'price_is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Pesan validasi produk.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'game_id.required' => 'Game wajib dipilih.',
            'game_id.exists' => 'Game tidak ditemukan.',

            'sku.required' => 'SKU internal wajib diisi.',
            'sku.unique' => 'SKU internal sudah digunakan.',
            'sku.max' => 'SKU internal maksimal terdiri dari 120 karakter.',

            'provider_sku.max' => 'SKU supplier maksimal terdiri dari 150 karakter.',

            'name.required' => 'Nama produk wajib diisi.',
            'name.min' => 'Nama produk minimal terdiri dari 2 karakter.',
            'name.max' => 'Nama produk maksimal terdiri dari 150 karakter.',

            'description.max' => 'Deskripsi maksimal terdiri dari 2000 karakter.',
            'icon.max' => 'Icon maksimal terdiri dari 30 karakter.',
            'badge.max' => 'Badge maksimal terdiri dari 50 karakter.',

            'fulfillment_type.required' => 'Tipe pemrosesan wajib dipilih.',
            'fulfillment_type.in' => 'Tipe pemrosesan tidak valid.',

            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal bernilai 0.',
            'sort_order.max' => 'Urutan tampil maksimal bernilai 9999.',

            'is_featured.boolean' => 'Nilai featured product tidak valid.',
            'is_active.boolean' => 'Status produk tidak valid.',

            'cost_price.required' => 'Harga modal supplier wajib diisi.',
            'cost_price.numeric' => 'Harga modal supplier harus berupa angka.',
            'cost_price.min' => 'Harga modal supplier tidak boleh bernilai negatif.',

            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'selling_price.min' => 'Harga jual tidak boleh bernilai negatif.',
            'selling_price.gte' => 'Harga jual tidak boleh lebih kecil dari harga modal supplier.',

            'original_price.numeric' => 'Harga coret harus berupa angka.',
            'original_price.min' => 'Harga coret tidak boleh bernilai negatif.',
            'original_price.gte' => 'Harga coret tidak boleh lebih kecil dari harga jual.',

            'price_is_active.boolean' => 'Status harga tidak valid.',
        ];
    }
}