<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAvatarRequest extends FormRequest
{
    /**
     * User login boleh mengubah avatar sendiri.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Aturan validasi avatar.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'avatar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    /**
     * Pesan validasi avatar.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'avatar.required' =>
                'Pilih gambar avatar terlebih dahulu.',

            'avatar.image' =>
                'File avatar wajib berupa gambar.',

            'avatar.mimes' =>
                'Avatar hanya menerima JPG, JPEG, PNG, atau WEBP.',

            'avatar.max' =>
                'Ukuran avatar maksimal 2 MB.',
        ];
    }
}