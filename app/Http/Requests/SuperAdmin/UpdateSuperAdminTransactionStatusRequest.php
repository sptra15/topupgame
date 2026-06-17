<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSuperAdminTransactionStatusRequest extends FormRequest
{
    /**
     * Hanya Super Admin dengan permission transactions.update-status
     * yang boleh mengubah status transaksi.
     */
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = $this->user();

        return $user instanceof User
            &&
            $user->hasRole('super_admin')
            &&
            (
                $user->can('transactions.update-status')
                ||
                $user->can('transactions.update')
            );
    }

    /**
     * Normalisasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' =>
                strtolower(
                    trim(
                        (string) $this->input('status')
                    )
                ),

            'message' =>
                trim(
                    (string) $this->input('message')
                ),
        ]);
    }

    /**
     * Rule validasi update status transaksi.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in(
                    Transaction::AVAILABLE_STATUSES
                ),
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
            'status.required' =>
                'Status transaksi wajib dipilih.',

            'status.in' =>
                'Status transaksi tidak valid.',

            'message.required' =>
                'Catatan perubahan status wajib diisi.',

            'message.min' =>
                'Catatan perubahan status minimal terdiri dari 5 karakter.',

            'message.max' =>
                'Catatan perubahan status maksimal terdiri dari 1000 karakter.',
        ];
    }
}
