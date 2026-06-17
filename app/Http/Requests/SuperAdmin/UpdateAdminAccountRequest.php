<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Role;

class UpdateAdminAccountRequest extends FormRequest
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
     * Hanya Super Admin yang memiliki permission admins.update
     * yang boleh memperbarui akun admin.
     */
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = $this->user();

        return $user instanceof User
            &&
            $user->hasRole('super_admin')
            &&
            $user->can('admins.update');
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

        $password = $this->input('password');

        $passwordConfirmation = $this->input('password_confirmation');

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

            /**
             * Password boleh dikosongkan saat edit.
             *
             * Jika kosong, controller tidak akan mengganti password lama.
             */
            'password' =>
                filled($password)
                    ? $password
                    : null,

            'password_confirmation' =>
                filled($passwordConfirmation)
                    ? $passwordConfirmation
                    : null,
        ]);
    }

    /**
     * Validasi edit akun admin.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $adminAccount = $this->adminAccount();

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
                )
                    ->ignore(
                        $adminAccount?->id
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
            | Role user dan member tetap ditolak karena itu role customer.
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
            | ADMIN STATUS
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
            |
            | Password boleh kosong saat edit.
            | Jika diisi, wajib memenuhi aturan kekuatan password.
            |
            */

            'password' => [
                'nullable',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers(),
            ],
        ];
    }

    /**
     * Validasi keamanan tambahan setelah rule dasar lolos.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $adminAccount = $this->adminAccount();

            /** @var User|null $authenticatedUser */
            $authenticatedUser = $this->user();

            if (
                ! $adminAccount instanceof User
                ||
                ! $authenticatedUser instanceof User
            ) {
                return;
            }

            $selectedRole = (string) $this->input('role');

            /*
            |--------------------------------------------------------------------------
            | TARGET ACCOUNT PROTECTION
            |--------------------------------------------------------------------------
            |
            | Akun yang dikelola dari halaman Admin Accounts tidak boleh
            | merupakan customer murni dengan role user/member.
            |
            */

            if ($this->isCustomerRoleAccount($adminAccount)) {
                $validator
                    ->errors()
                    ->add(
                        'admin_account',
                        'Akun customer tidak dapat dikelola dari halaman Admin Accounts.'
                    );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER ROLE PROTECTION
            |--------------------------------------------------------------------------
            |
            | Saat edit admin, role tidak boleh diganti menjadi user/member.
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
            | PRIMARY SUPER ADMIN PROTECTION
            |--------------------------------------------------------------------------
            |
            | Primary Super Admin tidak boleh:
            |
            | - dinonaktifkan
            | - diturunkan dari role super_admin
            | - diedit oleh Super Admin lain
            |
            */

            if (
                $adminAccount->isPrimarySuperAdmin()
                &&
                $authenticatedUser->id
                !==
                $adminAccount->id
            ) {
                $validator
                    ->errors()
                    ->add(
                        'admin_account',
                        'Primary Super Admin hanya dapat memperbarui datanya sendiri.'
                    );

                return;
            }

            if (
                $adminAccount->isPrimarySuperAdmin()
                &&
                $this->input('status')
                !==
                'active'
            ) {
                $validator
                    ->errors()
                    ->add(
                        'status',
                        'Primary Super Admin tidak boleh dinonaktifkan.'
                    );
            }

            if (
                $adminAccount->isPrimarySuperAdmin()
                &&
                $selectedRole
                !==
                'super_admin'
            ) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Primary Super Admin tidak boleh diganti menjadi role lain.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | SELF PROTECTION
            |--------------------------------------------------------------------------
            |
            | Admin tidak boleh menonaktifkan dirinya sendiri dari panel.
            |
            */

            if (
                $authenticatedUser->id
                ===
                $adminAccount->id
                &&
                $this->input('status')
                !==
                'active'
            ) {
                $validator
                    ->errors()
                    ->add(
                        'status',
                        'Anda tidak dapat menonaktifkan akun sendiri.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | SUPER ADMIN ROLE ELEVATION PROTECTION
            |--------------------------------------------------------------------------
            |
            | Hanya Primary Super Admin yang boleh:
            |
            | - menaikkan admin/custom role menjadi super_admin
            | - membuat akun dengan role super_admin
            |
            */

            $isPromotingToSuperAdmin =
                $selectedRole === 'super_admin'
                &&
                ! $adminAccount->hasRole('super_admin');

            if (
                $isPromotingToSuperAdmin
                &&
                ! $authenticatedUser->isPrimarySuperAdmin()
            ) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Hanya Primary Super Admin yang dapat menaikkan admin menjadi Super Admin.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | SUPER ADMIN DEMOTION PROTECTION
            |--------------------------------------------------------------------------
            |
            | Super Admin biasa tidak boleh menurunkan Super Admin lain
            | menjadi admin atau custom role.
            |
            */

            $isDemotingSuperAdmin =
                $selectedRole !== 'super_admin'
                &&
                $adminAccount->hasRole('super_admin');

            if (
                $isDemotingSuperAdmin
                &&
                ! $authenticatedUser->isPrimarySuperAdmin()
            ) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Hanya Primary Super Admin yang dapat menurunkan role Super Admin.'
                    );
            }
        });
    }

    /**
     * Mengambil target akun admin dari route model binding.
     */
    private function adminAccount(): ?User
    {
        $adminAccount = $this->route('adminAccount');

        if ($adminAccount instanceof User) {
            return $adminAccount;
        }

        $adminAccount = $this->route('admin');

        if ($adminAccount instanceof User) {
            return $adminAccount;
        }

        return null;
    }

    /**
     * Mengecek apakah akun target adalah customer murni.
     *
     * Customer murni:
     *
     * - punya role user atau member
     * - tidak punya role admin/super_admin/custom admin role
     */
    private function isCustomerRoleAccount(User $user): bool
    {
        $roleNames = $user
            ->roles
            ->pluck('name')
            ->values();

        if ($roleNames->isEmpty()) {
            return true;
        }

        $hasCustomerRole = $roleNames
            ->intersect(self::CUSTOMER_ROLES)
            ->isNotEmpty();

        $hasPanelRole = $roleNames
            ->reject(
                fn (string $roleName): bool =>
                    in_array(
                        $roleName,
                        self::CUSTOMER_ROLES,
                        true
                    )
            )
            ->isNotEmpty();

        return $hasCustomerRole
            &&
            ! $hasPanelRole;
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
