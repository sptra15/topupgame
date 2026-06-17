<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UpdateRoleRequest extends FormRequest
{
    /**
     * Role bawaan sistem tidak boleh diedit sembarangan
     * agar struktur permission utama aplikasi tetap aman.
     *
     * @var array<int, string>
     */
    private const SYSTEM_ROLES = [
        'user',
        'member',
        'admin',
        'super_admin',
    ];

    /**
     * Hanya Super Admin dengan permission roles.manage
     * yang boleh memperbarui role.
     */
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = $this->user();

        return $user instanceof User
            &&
            $user->hasRole('super_admin')
            &&
            $user->can('roles.manage');
    }

    /**
     * Normalisasi input sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $displayName = preg_replace(
            '/\s+/',
            ' ',
            trim((string) $this->input('display_name'))
        );

        $slugSource = $this->input('name') ?: $displayName;

        $permissions = collect($this->input('permissions', []))
            ->filter(fn ($permission): bool => filled($permission))
            ->map(fn ($permission): string => Str::lower(trim((string) $permission)))
            ->unique()
            ->values()
            ->all();

        $this->merge([
            'display_name' =>
                $displayName,

            'name' =>
                Str::lower(
                    Str::slug(
                        (string) $slugSource,
                        '_'
                    )
                ),

            'description' =>
                filled($this->input('description'))
                    ? trim((string) $this->input('description'))
                    : null,

            'permissions' =>
                $permissions,
        ]);
    }

    /**
     * Rule validasi update role.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $role = $this->roleModel();

        return [
            'display_name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],

            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role?->id),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ];
    }

    /**
     * Validasi tambahan untuk menjaga keamanan role.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $role = $this->roleModel();

            if (! $role instanceof Role) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Role tidak ditemukan.'
                    );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | SYSTEM ROLE PROTECTION
            |--------------------------------------------------------------------------
            |
            | Role bawaan sistem tidak diedit dari panel ini.
            |
            | Alasannya:
            |
            | - role user dipakai customer biasa;
            | - role member dipakai user premium;
            | - role admin dipakai panel admin operasional;
            | - role super_admin dipakai full control.
            |
            | Jika role system ingin diubah, ubah dari RolePermissionSeeder
            | agar struktur permission tetap konsisten.
            |
            */

            if (
                in_array(
                    $role->name,
                    self::SYSTEM_ROLES,
                    true
                )
            ) {
                $validator
                    ->errors()
                    ->add(
                        'role',
                        'Role system tidak boleh diedit dari halaman ini. Ubah melalui RolePermissionSeeder jika benar-benar diperlukan.'
                    );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | RESERVED ROLE NAME PROTECTION
            |--------------------------------------------------------------------------
            |
            | Custom role tidak boleh diganti menjadi nama role system.
            |
            */

            if (
                in_array(
                    (string) $this->input('name'),
                    self::SYSTEM_ROLES,
                    true
                )
            ) {
                $validator
                    ->errors()
                    ->add(
                        'name',
                        'Nama role tersebut merupakan role system dan tidak boleh digunakan sebagai custom role.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | PERMISSION VALIDATION
            |--------------------------------------------------------------------------
            */

            $permissionNames = collect($this->input('permissions', []))
                ->filter()
                ->values();

            if ($permissionNames->isEmpty()) {
                $validator
                    ->errors()
                    ->add(
                        'permissions',
                        'Pilih minimal satu permission untuk role ini.'
                    );

                return;
            }

            $existingPermissionCount = Permission::query()
                ->where('guard_name', 'web')
                ->whereIn('name', $permissionNames)
                ->count();

            if ($existingPermissionCount !== $permissionNames->count()) {
                $validator
                    ->errors()
                    ->add(
                        'permissions',
                        'Terdapat permission yang tidak valid.'
                    );
            }
        });
    }

    /**
     * Mengambil model role dari route model binding.
     */
    private function roleModel(): ?Role
    {
        $role = $this->route('role');

        if ($role instanceof Role) {
            return $role;
        }

        $role = $this->route('roleRecord');

        if ($role instanceof Role) {
            return $role;
        }

        return null;
    }

    /**
     * Payload bersih untuk controller.
     *
     * @return array{
     *     name: string,
     *     display_name: string,
     *     description: string|null,
     *     permissions: array<int, string>
     * }
     */
    public function safePayload(): array
    {
        $validated = $this->validated();

        return [
            'name' =>
                $validated['name'],

            'display_name' =>
                $validated['display_name'],

            'description' =>
                $validated['description']
                ??
                null,

            'permissions' =>
                $validated['permissions']
                ??
                [],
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
            'display_name.required' =>
                'Nama tampilan role wajib diisi.',

            'display_name.string' =>
                'Nama tampilan role harus berupa teks.',

            'display_name.min' =>
                'Nama tampilan role minimal terdiri dari 3 karakter.',

            'display_name.max' =>
                'Nama tampilan role maksimal terdiri dari 100 karakter.',

            'name.required' =>
                'Slug role wajib diisi.',

            'name.string' =>
                'Slug role harus berupa teks.',

            'name.min' =>
                'Slug role minimal terdiri dari 3 karakter.',

            'name.max' =>
                'Slug role maksimal terdiri dari 100 karakter.',

            'name.regex' =>
                'Slug role hanya boleh berisi huruf kecil, angka, dan underscore.',

            'name.unique' =>
                'Slug role sudah digunakan.',

            'description.string' =>
                'Deskripsi role harus berupa teks.',

            'description.max' =>
                'Deskripsi role maksimal terdiri dari 1000 karakter.',

            'permissions.array' =>
                'Format permission tidak valid.',

            'permissions.*.exists' =>
                'Terdapat permission yang tidak terdaftar.',
        ];
    }
}
