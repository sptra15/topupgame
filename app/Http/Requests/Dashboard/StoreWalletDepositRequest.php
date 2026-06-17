<?php

namespace App\Http\Requests\Dashboard;

use App\Services\WalletDepositService;
use Illuminate\Foundation\Http\FormRequest;

class StoreWalletDepositRequest extends FormRequest
{
    /**
     * Deposit wallet hanya boleh dibuat oleh user yang sudah login.
     *
     * Route tetap harus memakai middleware auth.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Normalisasi nominal sebelum validasi.
     *
     * Form dapat mengirim:
     *
     * 50000
     * 50.000
     * Rp 50.000
     * rp50000
     *
     * Seluruh format tersebut diubah menjadi:
     *
     * 50000
     */
    protected function prepareForValidation(): void
    {
        $rawAmount = trim(
            (string) $this->input(
                'amount'
            )
        );

        /**
         * Hilangkan tulisan Rp, spasi, titik, dan koma.
         *
         * Deposit wallet hanya menerima rupiah bulat tanpa pecahan.
         */
        $normalizedAmount = preg_replace(
            [
                '/rp/i',
                '/[\s\.,]/',
            ],
            '',
            $rawAmount
        );

        $this->merge([
            'amount' =>
                $normalizedAmount,
        ]);
    }

    /**
     * Validasi nominal deposit wallet.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'amount' => [
                'required',
                'integer',
                'min:'
                .WalletDepositService::MINIMUM_AMOUNT,

                'max:'
                .WalletDepositService::MAXIMUM_AMOUNT,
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
            'amount.required' =>
                'Nominal deposit wallet wajib diisi.',

            'amount.integer' =>
                'Nominal deposit wallet wajib berupa angka bulat.',

            'amount.min' =>
                'Minimal deposit wallet adalah Rp '
                .number_format(
                    WalletDepositService::MINIMUM_AMOUNT,
                    0,
                    ',',
                    '.'
                )
                .'.',

            'amount.max' =>
                'Maksimal deposit wallet untuk satu invoice adalah Rp '
                .number_format(
                    WalletDepositService::MAXIMUM_AMOUNT,
                    0,
                    ',',
                    '.'
                )
                .'.',
        ];
    }

    /**
     * Nama field agar pesan validasi Laravel lebih mudah dibaca.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'amount' =>
                'nominal deposit',
        ];
    }

    /**
     * Mengambil nominal deposit dalam bentuk float setelah tervalidasi.
     */
    public function amount(): float
    {
        return (float) $this->validated(
            'amount'
        );
    }
}
