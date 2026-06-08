<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupplierProductRequest extends FormRequest
{
    /**
     * Route sudah dibatasi permission.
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
            'supplier' => strtolower(
                trim(
                    (string) $this->input(
                        'supplier',
                        'digiflazz'
                    )
                )
            ),

            'supplier_sku' => strtoupper(
                trim(
                    (string) $this->input('supplier_sku')
                )
            ),

            'buyer_product_status' =>
                $this->boolean('buyer_product_status'),

            'seller_product_status' =>
                $this->boolean('seller_product_status'),

            'is_active' =>
                $this->boolean('is_active'),

            'unlimited_stock' =>
                $this->boolean('unlimited_stock'),

            'multi' =>
                $this->boolean('multi'),
        ]);
    }

    /**
     * Aturan validasi update.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $supplierProduct = $this->route(
            'supplierProduct'
        );

        return [
            'supplier' => [
                'required',
                'string',
                Rule::in([
                    'digiflazz',
                ]),
            ],

            'supplier_sku' => [
                'required',
                'string',
                'max:190',

                Rule::unique(
                    'supplier_products',
                    'supplier_sku'
                )
                    ->where(
                        fn ($query) => $query->where(
                            'supplier',
                            $this->input('supplier')
                        )
                    )
                    ->ignore(
                        $supplierProduct
                    ),
            ],

            'product_name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'category' => [
                'nullable',
                'string',
                'max:150',
            ],

            'brand' => [
                'nullable',
                'string',
                'max:150',
            ],

            'type' => [
                'nullable',
                'string',
                'max:150',
            ],

            'seller_name' => [
                'nullable',
                'string',
                'max:190',
            ],

            'cost_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'buyer_product_status' => [
                'required',
                'boolean',
            ],

            'seller_product_status' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'unlimited_stock' => [
                'required',
                'boolean',
            ],

            'stock' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'multi' => [
                'required',
                'boolean',
            ],

            'start_cut_off' => [
                'nullable',
                'string',
                'max:20',
            ],

            'end_cut_off' => [
                'nullable',
                'string',
                'max:20',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    /**
     * Gunakan pesan yang sama dengan request tambah.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'supplier.required' => 'Supplier wajib dipilih.',
            'supplier.in' => 'Supplier tidak valid.',

            'supplier_sku.required' => 'SKU supplier wajib diisi.',
            'supplier_sku.unique' => 'SKU supplier sudah tersedia.',
            'supplier_sku.max' => 'SKU supplier maksimal terdiri dari 190 karakter.',

            'product_name.required' => 'Nama produk supplier wajib diisi.',
            'product_name.min' => 'Nama produk minimal terdiri dari 2 karakter.',
            'product_name.max' => 'Nama produk maksimal terdiri dari 255 karakter.',

            'cost_price.required' => 'Harga modal supplier wajib diisi.',
            'cost_price.numeric' => 'Harga modal harus berupa angka.',
            'cost_price.min' => 'Harga modal tidak boleh bernilai negatif.',

            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',

            'description.max' => 'Deskripsi maksimal terdiri dari 2000 karakter.',
        ];
    }
}