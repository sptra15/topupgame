<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class LogoutOtherDevicesRequest extends FormRequest
{
    /**
     * User login boleh memutus sesi perangkat lain.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Aturan validasi password saat ini.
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
            'current_password.required' =>
                'Masukkan password saat ini untuk melanjutkan.',

            'current_password.current_password' =>
                'Password saat ini tidak sesuai.',
        ];
    }
}