<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberUpgradeRequest extends FormRequest
{
    /**
     * Hanya user login yang dapat mengakses route.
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
            'request_note' => filled(
                $this->input('request_note')
            )
                ? trim(
                    (string) $this->input(
                        'request_note'
                    )
                )
                : null,
        ]);
    }

    /**
     * Aturan validasi.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'request_note' => [
                'nullable',
                'string',
                'max:1000',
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
            'request_note.max' =>
                'Catatan pengajuan maksimal terdiri dari 1000 karakter.',
        ];
    }
}
