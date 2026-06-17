<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreRoleRequest;
use App\Http\Requests\SuperAdmin\UpdateRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    /**
     * Role bawaan sistem yang tidak boleh diedit/hapus dari panel.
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
     * Menampilkan halaman Roles & Permissions.
     */
    public function index(Request $request): View
    {
        $search = Str::lower(
            trim(
                $request->string('search')->toString()
            )
        );

        $type = Str::lower(
            trim(
                $request->string('type')->toString()
            )
        );

        $roles = Role::query()
            ->with([
                'permissions',
            ])
            ->withCount([
                'permissions',
                'users',
            ])
            ->where(
                'guard_name',
                'web'
            )
            ->when(
                $search !== '',
                function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query
                            ->whereRaw(
                                'LOWER(name) LIKE ?',
                                [
                                    '%'.$search.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(display_name, \'\')) LIKE ?',
                                [
                                    '%'.$search.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(description, \'\')) LIKE ?',
                                [
                                    '%'.$search.'%',
                                ]
                            );
                    });
                }
            )
            ->when(
                $type === 'system',
                function ($query): void {
                    $query->whereIn(
                        'name',
                        self::SYSTEM_ROLES
                    );
                }
            )
            ->when(
                $type === 'custom',
                function ($query): void {
                    $query->whereNotIn(
                        'name',
                        self::SYSTEM_ROLES
                    );
                }
            )
            ->orderByRaw(
                "CASE
                    WHEN name = 'super_admin' THEN 1
                    WHEN name = 'admin' THEN 2
                    WHEN name = 'member' THEN 3
                    WHEN name = 'user' THEN 4
                    ELSE 5
                END"
            )
            ->orderBy(
                'display_name'
            )
            ->orderBy(
                'name'
            )
            ->paginate(
                12
            )
            ->withQueryString();

        $allPermissions = Permission::query()
            ->where(
                'guard_name',
                'web'
            )
            ->orderBy(
                'name'
            )
            ->get();

        return view(
            'pages.superadmin.roles.index',
            [
                'title' =>
                    'Roles & Permissions - IBAYSTORE',

                'rolesPaginator' =>
                    $roles,

                'roles' =>
                    $roles
                        ->getCollection()
                        ->map(
                            fn (Role $role): array =>
                                $this->mapRoleForView($role)
                        )
                        ->values()
                        ->all(),

                'permissions' =>
                    $allPermissions
                        ->pluck('name')
                        ->values()
                        ->all(),

                'permissionGroups' =>
                    $this->permissionGroups($allPermissions),

                'stats' =>
                    $this->stats(),

                'filters' => [
                    'search' =>
                        $search,

                    'type' =>
                        $type,
                ],

                'systemRoles' =>
                    self::SYSTEM_ROLES,
            ]
        );
    }

    /**
     * Menyimpan custom role baru.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $payload = $request->safePayload();

        DB::transaction(function () use ($payload): void {
            $role = Role::query()->create([
                'name' =>
                    $payload['name'],

                'guard_name' =>
                    'web',

                'display_name' =>
                    $payload['display_name'],

                'description' =>
                    $payload['description'],
            ]);

            $role->syncPermissions(
                $payload['permissions']
            );
        });

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        return redirect()
            ->route(
                'superadmin.roles.index'
            )
            ->with(
                'success',
                'Role baru berhasil dibuat.'
            );
    }

    /**
     * Memperbarui custom role.
     */
    public function update(
        UpdateRoleRequest $request,
        Role $role
    ): RedirectResponse {
        $payload = $request->safePayload();

        DB::transaction(function () use ($role, $payload): void {
            $role->update([
                'name' =>
                    $payload['name'],

                'display_name' =>
                    $payload['display_name'],

                'description' =>
                    $payload['description'],
            ]);

            $role->syncPermissions(
                $payload['permissions']
            );
        });

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        return redirect()
            ->route(
                'superadmin.roles.index'
            )
            ->with(
                'success',
                'Role berhasil diperbarui.'
            );
    }

    /**
     * Menghapus custom role.
     */
    public function destroy(
        Request $request,
        Role $role
    ): RedirectResponse {
        /** @var User|null $authenticatedUser */
        $authenticatedUser = $request->user();

        if (
            ! $authenticatedUser instanceof User
            ||
            ! $authenticatedUser->hasRole('super_admin')
            ||
            ! $authenticatedUser->can('roles.manage')
        ) {
            abort(403);
        }

        if (
            $this->isSystemRole($role)
        ) {
            return back()->with(
                'error',
                'Role system tidak boleh dihapus dari panel.'
            );
        }

        if (
            $role->users()->count() > 0
        ) {
            return back()->with(
                'error',
                'Role tidak dapat dihapus karena masih digunakan oleh user atau admin.'
            );
        }

        DB::transaction(function () use ($role): void {
            $role->syncPermissions([]);
            $role->delete();
        });

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        return redirect()
            ->route(
                'superadmin.roles.index'
            )
            ->with(
                'success',
                'Role berhasil dihapus.'
            );
    }

    /**
     * Statistik role dan permission.
     *
     * @return array<string, int>
     */
    private function stats(): array
    {
        return [
            'total_roles' =>
                Role::query()
                    ->where(
                        'guard_name',
                        'web'
                    )
                    ->count(),

            'system_roles' =>
                Role::query()
                    ->where(
                        'guard_name',
                        'web'
                    )
                    ->whereIn(
                        'name',
                        self::SYSTEM_ROLES
                    )
                    ->count(),

            'custom_roles' =>
                Role::query()
                    ->where(
                        'guard_name',
                        'web'
                    )
                    ->whereNotIn(
                        'name',
                        self::SYSTEM_ROLES
                    )
                    ->count(),

            'total_permissions' =>
                Permission::query()
                    ->where(
                        'guard_name',
                        'web'
                    )
                    ->count(),

            'admin_accounts' =>
                User::query()
                    ->whereHas(
                        'roles',
                        function ($query): void {
                            $query->whereIn(
                                'name',
                                [
                                    'admin',
                                    'super_admin',
                                ]
                            );
                        }
                    )
                    ->count(),
        ];
    }

    /**
     * Mengelompokkan permission berdasarkan prefix.
     *
     * Contoh:
     *
     * admins.view      => Admins
     * products.create  => Products
     * customer.wallet  => Customer
     *
     * @param Collection<int, Permission> $permissions
     * @return array<int, array<string, mixed>>
     */
    private function permissionGroups(Collection $permissions): array
    {
        return $permissions
            ->groupBy(function (Permission $permission): string {
                $prefix = Str::before(
                    $permission->name,
                    '.'
                );

                return Str::headline(
                    str_replace(
                        [
                            '-',
                            '_',
                        ],
                        ' ',
                        $prefix
                    )
                );
            })
            ->map(function (Collection $group, string $groupName): array {
                return [
                    'name' =>
                        $groupName,

                    'permissions' =>
                        $group
                            ->pluck('name')
                            ->values()
                            ->all(),

                    'count' =>
                        $group->count(),
                ];
            })
            ->sortBy('name')
            ->values()
            ->all();
    }

    /**
     * Format role untuk Blade dan Alpine.
     *
     * @return array<string, mixed>
     */
    private function mapRoleForView(Role $role): array
    {
        $permissions = $role
            ->permissions
            ->pluck('name')
            ->sort()
            ->values()
            ->all();

        $isSystem = $this->isSystemRole($role);

        return [
            'id' =>
                $role->id,

            'name' =>
                $role->name,

            'displayName' =>
                $role->display_name
                ?: Str::headline(
                    str_replace(
                        '_',
                        ' ',
                        $role->name
                    )
                ),

            'description' =>
                $role->description
                ?: '-',

            'type' =>
                $isSystem
                    ? 'system'
                    : 'custom',

            'typeLabel' =>
                $isSystem
                    ? 'System Role'
                    : 'Custom Role',

            'isSystem' =>
                $isSystem,

            'guardName' =>
                $role->guard_name,

            'permissions' =>
                $permissions,

            'permissionCount' =>
                count($permissions),

            'usersCount' =>
                (int) (
                    $role->users_count
                    ?? 0
                ),

            'createdAt' =>
                $role->created_at
                    ? $role
                        ->created_at
                        ->timezone('Asia/Jakarta')
                        ->translatedFormat('d F Y, H:i').' WIB'
                    : '-',

            'updatedAt' =>
                $role->updated_at
                    ? $role
                        ->updated_at
                        ->timezone('Asia/Jakarta')
                        ->translatedFormat('d F Y, H:i').' WIB'
                    : '-',
        ];
    }

    /**
     * Cek apakah role termasuk role bawaan sistem.
     */
    private function isSystemRole(Role $role): bool
    {
        return in_array(
            $role->name,
            self::SYSTEM_ROLES,
            true
        );
    }
}
