<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * User login boleh memperbarui profile sendiri.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Aturan validasi informasi dasar profile.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(
                    'users',
                    'email'
                )
                    ->ignore(
                        $this
                            ->user()
                            ?->id
                    ),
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
            'name.required' =>
                'Nama wajib diisi.',

            'name.min' =>
                'Nama minimal terdiri dari 3 karakter.',

            'name.max' =>
                'Nama maksimal terdiri dari 100 karakter.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email belum valid.',

            'email.max' =>
                'Email maksimal terdiri dari 255 karakter.',

            'email.unique' =>
                'Email sudah digunakan oleh akun lain.',
        ];
    }
}