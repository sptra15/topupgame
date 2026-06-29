<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateGameRequest extends FormRequest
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

            'requires_server' => $this->boolean('requires_server'),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Aturan validasi update game.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $gameId = $this->route('game')?->id;

        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->whereNull('deleted_at'),
            ],

            'name' => [
                'required',
                'string',
                'min:2',
                'max:120',
            ],

            'slug' => [
                'required',
                'string',
                'max:150',
                Rule::unique('games', 'slug')
                    ->ignore($gameId),
            ],

            'short_name' => [
                'nullable',
                'string',
                'max:30',
            ],

            'publisher' => [
                'nullable',
                'string',
                'max:120',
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

            'gradient' => [
                'nullable',
                'string',
                'max:255',
            ],

            'accent' => [
                'nullable',
                'string',
                'max:30',
            ],

            'badge' => [
                'nullable',
                'string',
                'max:50',
            ],

            'badge_class' => [
                'nullable',
                'string',
                'max:255',
            ],

            'requires_server' => [
                'required',
                'boolean',
            ],

            'id_label' => [
                'required',
                'string',
                'max:100',
            ],

            'id_placeholder' => [
                'nullable',
                'string',
                'max:150',
            ],

            'server_label' => [
                'nullable',
                'required_if:requires_server,true',
                'string',
                'max:100',
            ],

            'server_placeholder' => [
                'nullable',
                'string',
                'max:150',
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
            'category_id.required' => 'Kategori game wajib dipilih.',
            'category_id.exists' => 'Kategori game tidak ditemukan.',

            'name.required' => 'Nama game wajib diisi.',
            'name.min' => 'Nama game minimal terdiri dari 2 karakter.',
            'name.max' => 'Nama game maksimal terdiri dari 120 karakter.',

            'slug.required' => 'Slug game wajib diisi.',
            'slug.unique' => 'Slug game sudah digunakan oleh game lain.',
            'slug.max' => 'Slug game maksimal terdiri dari 150 karakter.',

            'short_name.max' => 'Nama singkat maksimal terdiri dari 30 karakter.',
            'publisher.max' => 'Nama publisher maksimal terdiri dari 120 karakter.',
            'description.max' => 'Deskripsi maksimal terdiri dari 2000 karakter.',
            'icon.max' => 'Icon maksimal terdiri dari 30 karakter.',
            'gradient.max' => 'Gradient maksimal terdiri dari 255 karakter.',
            'accent.max' => 'Accent maksimal terdiri dari 30 karakter.',
            'badge.max' => 'Badge maksimal terdiri dari 50 karakter.',
            'badge_class.max' => 'Class badge maksimal terdiri dari 255 karakter.',

            'requires_server.boolean' => 'Nilai penggunaan server tidak valid.',

            'id_label.required' => 'Label ID pemain wajib diisi.',
            'id_label.max' => 'Label ID maksimal terdiri dari 100 karakter.',
            'id_placeholder.max' => 'Placeholder ID maksimal terdiri dari 150 karakter.',

            'server_label.required_if' => 'Label server atau zone wajib diisi karena game menggunakan server.',
            'server_label.max' => 'Label server maksimal terdiri dari 100 karakter.',
            'server_placeholder.max' => 'Placeholder server maksimal terdiri dari 150 karakter.',

            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
            'sort_order.max' => 'Urutan tampil maksimal 9999.',

            'is_featured.boolean' => 'Nilai featured game tidak valid.',
            'is_active.boolean' => 'Nilai status game tidak valid.',
        ];
    }
}
