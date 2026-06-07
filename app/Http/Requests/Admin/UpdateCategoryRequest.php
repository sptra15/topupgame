<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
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
        $this->merge([
            'slug' => Str::slug(
                $this->input('slug') ?: $this->input('name')
            ),

            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Aturan validasi edit kategori.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categories', 'slug')
                    ->ignore($category),
            ],

            'icon' => [
                'nullable',
                'string',
                'max:30',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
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
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal terdiri dari 2 karakter.',
            'name.max' => 'Nama kategori maksimal terdiri dari 100 karakter.',

            'slug.required' => 'Slug kategori wajib diisi.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
            'slug.max' => 'Slug kategori maksimal terdiri dari 120 karakter.',

            'icon.max' => 'Icon maksimal terdiri dari 30 karakter.',
            'description.max' => 'Deskripsi maksimal terdiri dari 1000 karakter.',

            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal bernilai 0.',
            'sort_order.max' => 'Urutan tampil maksimal bernilai 9999.',

            'is_active.required' => 'Status kategori wajib dipilih.',
            'is_active.boolean' => 'Status kategori tidak valid.',
        ];
    }
}
