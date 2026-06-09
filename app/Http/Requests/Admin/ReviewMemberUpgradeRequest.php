<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewMemberUpgradeRequest extends FormRequest
{
    /**
     * Route sudah dilindungi permission.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi input.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'reviewer_note' => trim(
                (string) $this->input(
                    'reviewer_note'
                )
            ),

            'member_expires_at' => filled(
                $this->input(
                    'member_expires_at'
                )
            )
                ? $this->input(
                    'member_expires_at'
                )
                : null,
        ]);
    }

    /**
     * Aturan validasi review admin.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',

                Rule::in([
                    'approved',
                    'rejected',
                ]),
            ],

            'reviewer_note' => [
                'required',
                'string',
                'min:3',
                'max:1000',
            ],

            /**
             * Kosong berarti member lifetime.
             */
            'member_expires_at' => [
                'nullable',
                'date',
                'after:now',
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
            'status.required' =>
                'Keputusan review wajib dipilih.',

            'status.in' =>
                'Keputusan review tidak valid.',

            'reviewer_note.required' =>
                'Catatan admin wajib diisi.',

            'reviewer_note.min' =>
                'Catatan admin minimal terdiri dari 3 karakter.',

            'reviewer_note.max' =>
                'Catatan admin maksimal terdiri dari 1000 karakter.',

            'member_expires_at.date' =>
                'Tanggal kedaluwarsa membership tidak valid.',

            'member_expires_at.after' =>
                'Tanggal kedaluwarsa membership harus lebih besar dari waktu sekarang.',
        ];
    }
}
