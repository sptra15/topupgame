<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * User login boleh memperbarui password sendiri.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Aturan validasi perubahan password.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'current_password' => [
                'required',
                'current_password:web',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(
                    8
                )
                    ->letters()
                    ->numbers(),
            ],
        ];
    }

    /**
     * Pesan validasi password.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_password.required' =>
                'Password saat ini wajib diisi.',

            'current_password.current_password' =>
                'Password saat ini tidak sesuai.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak sesuai.',
        ];
    }
}