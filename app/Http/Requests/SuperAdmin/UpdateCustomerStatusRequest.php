<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCustomerStatusRequest extends FormRequest
{
    /**
     * Role customer yang boleh diubah statusnya.
     *
     * @var array<int, string>
     */
    private const CUSTOMER_ROLES = [
        'user',
        'member',
    ];

    /**
     * Hanya Super Admin dengan permission customers.update.
     */
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = $this->user();

        return $user instanceof User
            &&
            $user->hasRole('super_admin')
            &&
            $user->can('customers.update');
    }

    /**
     * Normalisasi input.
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
     * Rules validasi.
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
                    'active',
                    'inactive',
                    'suspended',
                ]),
            ],

            'message' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    /**
     * Validasi tambahan agar yang bisa diubah hanya customer.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $customer =
                $this->route('customer');

            if (! $customer instanceof User) {
                $validator
                    ->errors()
                    ->add(
                        'customer',
                        'Data customer tidak valid.'
                    );

                return;
            }

            $customer->loadMissing([
                'roles',
            ]);

            $roleNames =
                $customer
                    ->roles
                    ->pluck('name')
                    ->values();

            $hasCustomerRole =
                $roleNames
                    ->intersect(
                        self::CUSTOMER_ROLES
                    )
                    ->isNotEmpty();

            $hasPanelRole =
                $roleNames
                    ->diff(
                        self::CUSTOMER_ROLES
                    )
                    ->isNotEmpty();

            if (
                ! $hasCustomerRole
                ||
                $hasPanelRole
            ) {
                $validator
                    ->errors()
                    ->add(
                        'customer',
                        'Akun ini bukan customer user/member, sehingga statusnya tidak boleh diubah dari menu Customers.'
                    );
            }
        });
    }

    /**
     * Payload aman.
     *
     * @return array<string, mixed>
     */
    public function safePayload(): array
    {
        return [
            'status' =>
                $this->validated('status'),

            'message' =>
                $this->validated('message'),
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
                'Status customer wajib dipilih.',

            'status.in' =>
                'Status customer tidak valid.',

            'message.max' =>
                'Catatan maksimal 1000 karakter.',
        ];
    }
}