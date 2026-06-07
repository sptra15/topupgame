<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionStatusRequest extends FormRequest
{
    /**
     * Route sudah dilindungi middleware permission.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi perubahan status transaksi.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    'pending',
                    'paid',
                    'processing',
                    'success',
                    'failed',
                    'expired',
                    'cancelled',
                    'refunded',
                ]),
            ],

            'message' => [
                'required',
                'string',
                'min:5',
                'max:1000',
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
            'status.required' => 'Status transaksi wajib dipilih.',
            'status.in' => 'Status transaksi tidak valid.',

            'message.required' => 'Catatan perubahan status wajib diisi.',
            'message.min' => 'Catatan perubahan status minimal terdiri dari 5 karakter.',
            'message.max' => 'Catatan perubahan status maksimal terdiri dari 1000 karakter.',
        ];
    }
}
