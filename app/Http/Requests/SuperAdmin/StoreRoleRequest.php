<?php

namespace App\Http\Requests\SuperAdmin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class StoreRoleRequest extends FormRequest
{
    /**
     * Hanya Super Admin dengan permission roles.manage
     * yang boleh membuat role baru.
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
        $name = preg_replace(
            '/\s+/',
            ' ',
            trim((string) $this->input('display_name'))
        );

        $slugSource = $this->input('name') ?: $name;

        $permissions = collect($this->input('permissions', []))
            ->filter(fn ($permission): bool => filled($permission))
            ->map(fn ($permission): string => Str::lower(trim((string) $permission)))
            ->unique()
            ->values()
            ->all();

        $this->merge([
            'display_name' =>
                $name,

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
     * Rule validasi role baru.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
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
                    ->where('guard_name', 'web'),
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
     * Validasi tambahan:
     * role system tidak boleh dibuat ulang sebagai custom role.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $reservedRoles = [
                'user',
                'member',
                'admin',
                'super_admin',
            ];

            if (
                in_array(
                    (string) $this->input('name'),
                    $reservedRoles,
                    true
                )
            ) {
                $validator
                    ->errors()
                    ->add(
                        'name',
                        'Nama role tersebut merupakan role system dan tidak boleh dibuat ulang.'
                    );
            }

            $permissionNames = collect($this->input('permissions', []))
                ->filter()
                ->values();

            if ($permissionNames->isEmpty()) {
                $validator
                    ->errors()
                    ->add(
                        'permissions',
                        'Pilih minimal satu permission untuk role baru.'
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
     * Data aman untuk controller.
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

            'display_name.min' =>
                'Nama tampilan role minimal terdiri dari 3 karakter.',

            'display_name.max' =>
                'Nama tampilan role maksimal terdiri dari 100 karakter.',

            'name.required' =>
                'Slug role wajib diisi.',

            'name.min' =>
                'Slug role minimal terdiri dari 3 karakter.',

            'name.max' =>
                'Slug role maksimal terdiri dari 100 karakter.',

            'name.regex' =>
                'Slug role hanya boleh berisi huruf kecil, angka, dan underscore.',

            'name.unique' =>
                'Slug role sudah digunakan.',

            'description.max' =>
                'Deskripsi role maksimal terdiri dari 1000 karakter.',

            'permissions.array' =>
                'Format permission tidak valid.',

            'permissions.*.exists' =>
                'Terdapat permission yang tidak terdaftar.',
        ];
    }
}
