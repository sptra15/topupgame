<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Semua pengunjung boleh mengirimkan form pendaftaran.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validasi pendaftaran akun user.
     *
     * @return array<string, array<int, mixed>>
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
                'string',
                'email',
                'max:255',
                Rule::unique(User::class, 'email'),
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'terms' => [
                'accepted',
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
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal terdiri dari 3 karakter.',
            'name.max' => 'Nama lengkap maksimal terdiri dari 100 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum valid.',
            'email.max' => 'Email maksimal terdiri dari 255 karakter.',
            'email.unique' => 'Email tersebut sudah terdaftar.',

            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password belum sesuai.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',

            'terms.accepted' => 'Anda wajib menyetujui syarat dan ketentuan.',
        ];
    }
}
