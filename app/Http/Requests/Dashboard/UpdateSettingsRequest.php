<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * User login boleh menyimpan preferensi sendiri.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Aturan validasi preferensi customer.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email_transaction_updates' => [
                'required',
                'boolean',
            ],

            'promo_and_voucher' => [
                'required',
                'boolean',
            ],

            'membership_updates' => [
                'required',
                'boolean',
            ],

            'login_notification' => [
                'required',
                'boolean',
            ],

            'wallet_email_verification' => [
                'required',
                'boolean',
            ],
        ];
    }
}