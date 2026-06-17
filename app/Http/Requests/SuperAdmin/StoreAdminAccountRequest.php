<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Role;

class StoreAdminAccountRequest extends FormRequest
{
    /**
     * Role customer tidak boleh dipilih dari Admin Accounts.
     *
     * @var array<int, string>
     */
    private const CUSTOMER_ROLES = [
        'user',
        'member',
    ];

    /**
     * Hanya Super Admin yang memiliki permission admins.create
     * yang boleh membuat akun admin baru.
     */
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = $this->user();

        return $user instanceof User
            &&
            $user->hasRole('super_admin')
            &&
            $user->can('admins.create');
    }

    /**
     * Menormalkan input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $department = Str::lower(
            trim(
                (string) $this->input('admin_department')
            )
        );

        $notes = trim(
            (string) $this->input('admin_notes')
        );

        $name = preg_replace(
            '/\s+/',
            ' ',
            trim(
                (string) $this->input('name')
            )
        );

        $this->merge([
            'name' =>
                $name,

            'email' =>
                Str::lower(
                    trim(
                        (string) $this->input('email')
                    )
                ),

            'role' =>
                Str::lower(
                    trim(
                        (string) $this->input('role')
                    )
                ),

            'status' =>
                Str::lower(
                    trim(
                        (string) $this->input('status', 'active')
                    )
                ),

            'admin_department' =>
                $department !== ''
                    ? $department
                    : null,

            'admin_notes' =>
                $notes !== ''
                    ? $notes
                    : null,
        ]);
    }

    /**
     * Validasi pembuatan akun admin.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | BASIC ACCOUNT INFORMATION
            |--------------------------------------------------------------------------
            */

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
                Rule::unique(
                    User::class,
                    'email'
                ),
            ],

            /*
            |--------------------------------------------------------------------------
            | ROLE
            |--------------------------------------------------------------------------
            |
            | Sekarang role tidak dibatasi hanya admin dan super_admin.
            | Custom role dari halaman Roles & Permissions juga boleh dipilih.
            |
            | Tetapi role customer seperti user dan member tetap ditolak.
            |
            */

            'role' => [
                'required',
                'string',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
            ],

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | ADMIN PROFILE
            |--------------------------------------------------------------------------
            */

            'admin_department' => [
                'required',
                Rule::in(
                    array_keys(
                        User::ADMIN_DEPARTMENTS
                    )
                ),
            ],

            'admin_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            /*
            |--------------------------------------------------------------------------
            | PASSWORD
            |--------------------------------------------------------------------------
            */

            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers(),
            ],
        ];
    }

    /**
     * Validasi keamanan tambahan.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $selectedRole = (string) $this->input('role');

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER ROLE PROTECTION
            |--------------------------------------------------------------------------
            |
            | Customer biasa dan member tidak dibuat dari halaman Admin Accounts.
            | Customer akan dikelola dari menu Customer Management.
            |
            */

            if (
                in_array(
                    $selectedRole,
                    self::CUSTOMER_ROLES,
                    true
                )
            ) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Role user dan member tidak boleh dipilih dari halaman Admin Accounts.'
                    );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | ROLE MUST EXIST
            |--------------------------------------------------------------------------
            */

            $role = Role::query()
                ->where('guard_name', 'web')
                ->where('name', $selectedRole)
                ->first();

            if (! $role instanceof Role) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Role yang dipilih tidak ditemukan.'
                    );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | SUPER ADMIN CREATION PROTECTION
            |--------------------------------------------------------------------------
            |
            | Hanya Primary Super Admin yang boleh membuat akun dengan role
            | super_admin.
            |
            */

            if ($selectedRole !== 'super_admin') {
                return;
            }

            /** @var User|null $authenticatedUser */
            $authenticatedUser = $this->user();

            if (
                ! $authenticatedUser instanceof User
                ||
                ! $authenticatedUser->isPrimarySuperAdmin()
            ) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Hanya Primary Super Admin yang dapat membuat akun Super Admin baru.'
                    );
            }
        });
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | NAME
            |--------------------------------------------------------------------------
            */

            'name.required' =>
                'Nama admin wajib diisi.',

            'name.string' =>
                'Nama admin harus berupa teks.',

            'name.min' =>
                'Nama admin minimal terdiri dari 3 karakter.',

            'name.max' =>
                'Nama admin maksimal terdiri dari 100 karakter.',

            /*
            |--------------------------------------------------------------------------
            | EMAIL
            |--------------------------------------------------------------------------
            */

            'email.required' =>
                'Email admin wajib diisi.',

            'email.email' =>
                'Format email admin belum valid.',

            'email.max' =>
                'Email admin maksimal terdiri dari 255 karakter.',

            'email.unique' =>
                'Email tersebut sudah digunakan oleh akun lain.',

            /*
            |--------------------------------------------------------------------------
            | ROLE
            |--------------------------------------------------------------------------
            */

            'role.required' =>
                'Role admin wajib dipilih.',

            'role.exists' =>
                'Role admin tidak ditemukan.',

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            'status.required' =>
                'Status akun wajib dipilih.',

            'status.in' =>
                'Status akun tidak valid.',

            /*
            |--------------------------------------------------------------------------
            | DEPARTMENT
            |--------------------------------------------------------------------------
            */

            'admin_department.required' =>
                'Department admin wajib dipilih.',

            'admin_department.in' =>
                'Department admin tidak valid.',

            /*
            |--------------------------------------------------------------------------
            | NOTES
            |--------------------------------------------------------------------------
            */

            'admin_notes.string' =>
                'Catatan admin harus berupa teks.',

            'admin_notes.max' =>
                'Catatan admin maksimal terdiri dari 2000 karakter.',

            /*
            |--------------------------------------------------------------------------
            | PASSWORD
            |--------------------------------------------------------------------------
            */

            'password.required' =>
                'Password admin wajib diisi.',

            'password.confirmed' =>
                'Konfirmasi password admin belum sesuai.',

            'password.min' =>
                'Password admin minimal terdiri dari 8 karakter.',

            'password.letters' =>
                'Password admin harus mengandung huruf.',

            'password.mixed' =>
                'Password admin harus mengandung huruf besar dan huruf kecil.',

            'password.numbers' =>
                'Password admin harus mengandung angka.',
        ];
    }
}
