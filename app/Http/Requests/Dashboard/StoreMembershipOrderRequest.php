<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMembershipOrderRequest extends FormRequest
{
    /**
     * User login boleh membeli membership.
     */
    public function authorize(): bool
    {
        return $this->user()
            !==
            null;
    }

    /**
     * Validasi paket membership.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'membership_plan_id' => [
                'required',
                'integer',
                Rule::exists(
                    'membership_plans',
                    'id'
                )
                    ->where(
                        fn (
                            $query
                        ) =>
                            $query->where(
                                'is_active',
                                true
                            )
                    ),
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
            'membership_plan_id.required' =>
                'Pilih paket membership terlebih dahulu.',

            'membership_plan_id.exists' =>
                'Paket membership tidak tersedia atau sudah dinonaktifkan.',
        ];
    }
}
