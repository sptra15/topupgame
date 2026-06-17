<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreAdminAccountRequest;
use App\Http\Requests\SuperAdmin\UpdateAdminAccountRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AdminAccountController extends Controller
{
    /**
     * Role customer tidak ditampilkan dan tidak dikelola
     * dari halaman Admin Accounts.
     *
     * @var array<int, string>
     */
    private const CUSTOMER_ROLES = [
        'user',
        'member',
    ];

    /**
     * Role panel bawaan sistem.
     *
     * @var array<int, string>
     */
    private const SYSTEM_PANEL_ROLES = [
        'admin',
        'super_admin',
    ];

    /**
     * Menampilkan halaman pengelolaan akun admin dan super admin.
     */
    public function index(Request $request): View
    {
        $search = Str::lower(
            trim(
                $request->string('search')->toString()
            )
        );

        $selectedRole = Str::lower(
            trim(
                $request->string('role')->toString()
            )
        );

        $selectedStatus = Str::lower(
            trim(
                $request->string('status')->toString()
            )
        );

        $selectedDepartment = Str::lower(
            trim(
                $request->string('department')->toString()
            )
        );

        $availableRoles = $this->availablePanelRoles();

        $adminAccounts = User::query()
            ->with([
                'roles.permissions',
                'createdByUser',
            ])
            ->whereHas(
                'roles',
                function ($query): void {
                    $query->whereNotIn(
                        'name',
                        self::CUSTOMER_ROLES
                    );
                }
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
                                'LOWER(email) LIKE ?',
                                [
                                    '%'.$search.'%',
                                ]
                            )
                            ->orWhereRaw(
                                'LOWER(COALESCE(admin_code, \'\')) LIKE ?',
                                [
                                    '%'.$search.'%',
                                ]
                            );
                    });
                }
            )
            ->when(
                array_key_exists(
                    $selectedRole,
                    $availableRoles
                ),
                function ($query) use ($selectedRole): void {
                    $query->whereHas(
                        'roles',
                        function ($query) use ($selectedRole): void {
                            $query->where(
                                'name',
                                $selectedRole
                            );
                        }
                    );
                }
            )
            ->when(
                in_array(
                    $selectedStatus,
                    [
                        'active',
                        'inactive',
                    ],
                    true
                ),
                function ($query) use ($selectedStatus): void {
                    $query->where(
                        'status',
                        $selectedStatus
                    );
                }
            )
            ->when(
                array_key_exists(
                    $selectedDepartment,
                    User::ADMIN_DEPARTMENTS
                ),
                function ($query) use ($selectedDepartment): void {
                    $query->where(
                        'admin_department',
                        $selectedDepartment
                    );
                }
            )
            ->orderByDesc(
                'is_primary_super_admin'
            )
            ->orderByRaw(
                "CASE WHEN status = 'active' THEN 0 ELSE 1 END"
            )
            ->orderBy(
                'name'
            )
            ->paginate(
                12
            )
            ->withQueryString();

        return view(
            'pages.superadmin.admins.index',
            [
                'title' =>
                    'Admin Accounts - IBAYSTORE',

                'adminAccounts' =>
                    $adminAccounts,

                'admins' =>
                    $adminAccounts
                        ->getCollection()
                        ->map(
                            fn (User $adminAccount): array =>
                                $this->mapAdminAccountForView(
                                    $adminAccount
                                )
                        )
                        ->values()
                        ->all(),

                'stats' =>
                    $this->stats(),

                'departments' =>
                    User::ADMIN_DEPARTMENTS,

                /**
                 * Sekarang role diambil dari database Spatie.
                 *
                 * Yang tampil:
                 *
                 * - admin
                 * - super_admin
                 * - custom role dari /superadmin/roles
                 *
                 * Yang tidak tampil:
                 *
                 * - user
                 * - member
                 */
                'roles' =>
                    $availableRoles,

                'filters' => [
                    'search' =>
                        $search,

                    'role' =>
                        $selectedRole,

                    'status' =>
                        $selectedStatus,

                    'department' =>
                        $selectedDepartment,
                ],
            ]
        );
    }

    /**
     * Menyimpan akun admin baru.
     */
    public function store(
        StoreAdminAccountRequest $request
    ): RedirectResponse {
        /** @var User $authenticatedUser */
        $authenticatedUser = $request->user();

        $payload = $request->validated();

        $role = (string) $payload['role'];

        unset(
            $payload['role'],
            $payload['password_confirmation']
        );

        DB::transaction(
            function () use (
                $payload,
                $role,
                $authenticatedUser
            ): void {
                $adminAccount = User::query()->create([
                    'admin_code' =>
                        User::generateAdminCode(),

                    'name' =>
                        $payload['name'],

                    'email' =>
                        $payload['email'],

                    'password' =>
                        $payload['password'],

                    'status' =>
                        $payload['status'],

                    'wallet_balance' =>
                        0,

                    'membership_status' =>
                        'regular',

                    'notification_preferences' =>
                        User::DEFAULT_NOTIFICATION_PREFERENCES,

                    'security_preferences' =>
                        User::DEFAULT_SECURITY_PREFERENCES,

                    'admin_department' =>
                        $payload['admin_department'],

                    'admin_notes' =>
                        $payload['admin_notes']
                        ??
                        null,

                    'is_primary_super_admin' =>
                        false,

                    'created_by_user_id' =>
                        $authenticatedUser->id,

                    'email_verified_at' =>
                        now(),
                ]);

                $adminAccount->syncRoles([
                    $role,
                ]);
            }
        );

        return redirect()
            ->route(
                'superadmin.admins.index'
            )
            ->with(
                'success',
                'Akun admin berhasil dibuat.'
            );
    }

    /**
     * Memperbarui akun admin.
     */
    public function update(
        UpdateAdminAccountRequest $request,
        User $adminAccount
    ): RedirectResponse {
        $payload = $request->validated();

        $role = (string) $payload['role'];

        unset(
            $payload['role'],
            $payload['password_confirmation']
        );

        if (
            blank(
                $payload['password']
                ??
                null
            )
        ) {
            unset(
                $payload['password']
            );
        }

        DB::transaction(
            function () use (
                $adminAccount,
                $payload,
                $role
            ): void {
                if (
                    blank(
                        $adminAccount->admin_code
                    )
                ) {
                    $payload['admin_code'] =
                        User::generateAdminCode();
                }

                $adminAccount->update(
                    $payload
                );

                $adminAccount->syncRoles([
                    $role,
                ]);
            }
        );

        return redirect()
            ->route(
                'superadmin.admins.index'
            )
            ->with(
                'success',
                'Akun admin berhasil diperbarui.'
            );
    }

    /**
     * Reset password akun admin dari panel Super Admin.
     */
    public function resetPassword(
        Request $request,
        User $adminAccount
    ): RedirectResponse {
        /** @var User|null $authenticatedUser */
        $authenticatedUser = $request->user();

        if (
            ! $authenticatedUser instanceof User
            ||
            ! $authenticatedUser->hasRole('super_admin')
            ||
            ! $authenticatedUser->can('admins.update')
        ) {
            abort(403);
        }

        $protectionError = $this->adminAccountProtectionError(
            authenticatedUser: $authenticatedUser,
            adminAccount: $adminAccount,
            action: 'reset_password'
        );

        if ($protectionError !== null) {
            return back()->with(
                'error',
                $protectionError
            );
        }

        $validated = $request->validate(
            [
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8)
                        ->letters()
                        ->mixedCase()
                        ->numbers(),
                ],
            ],
            [
                'password.required' =>
                    'Password baru wajib diisi.',

                'password.confirmed' =>
                    'Konfirmasi password baru belum sesuai.',

                'password.min' =>
                    'Password baru minimal terdiri dari 8 karakter.',

                'password.letters' =>
                    'Password baru harus mengandung huruf.',

                'password.mixed' =>
                    'Password baru harus mengandung huruf besar dan huruf kecil.',

                'password.numbers' =>
                    'Password baru harus mengandung angka.',
            ]
        );

        $adminAccount->update([
            'password' =>
                $validated['password'],
        ]);

        return back()->with(
            'success',
            'Password akun admin berhasil direset.'
        );
    }

    /**
     * Mengaktifkan atau menonaktifkan akun admin.
     */
    public function toggleStatus(
        Request $request,
        User $adminAccount
    ): RedirectResponse {
        /** @var User|null $authenticatedUser */
        $authenticatedUser = $request->user();

        if (
            ! $authenticatedUser instanceof User
            ||
            ! $authenticatedUser->hasRole('super_admin')
            ||
            ! $authenticatedUser->can('admins.update')
        ) {
            abort(403);
        }

        $protectionError = $this->adminAccountProtectionError(
            authenticatedUser: $authenticatedUser,
            adminAccount: $adminAccount,
            action: 'toggle_status'
        );

        if ($protectionError !== null) {
            return back()->with(
                'error',
                $protectionError
            );
        }

        $adminAccount->update([
            'status' =>
                $adminAccount->isActive()
                    ? 'inactive'
                    : 'active',
        ]);

        return back()->with(
            'success',
            'Status akun admin berhasil diperbarui.'
        );
    }

    /**
     * Menghapus akun admin.
     */
    public function destroy(
        Request $request,
        User $adminAccount
    ): RedirectResponse {
        /** @var User|null $authenticatedUser */
        $authenticatedUser = $request->user();

        if (
            ! $authenticatedUser instanceof User
            ||
            ! $authenticatedUser->hasRole('super_admin')
            ||
            ! $authenticatedUser->can('admins.delete')
        ) {
            abort(403);
        }

        $protectionError = $this->adminAccountProtectionError(
            authenticatedUser: $authenticatedUser,
            adminAccount: $adminAccount,
            action: 'delete'
        );

        if ($protectionError !== null) {
            return back()->with(
                'error',
                $protectionError
            );
        }

        DB::transaction(
            function () use (
                $adminAccount
            ): void {
                $adminAccount->syncRoles([]);
                $adminAccount->delete();
            }
        );

        return redirect()
            ->route(
                'superadmin.admins.index'
            )
            ->with(
                'success',
                'Akun admin berhasil dihapus.'
            );
    }

    /**
     * Role yang boleh dipilih dari halaman Admin Accounts.
     *
     * @return array<string, string>
     */
    private function availablePanelRoles(): array
    {
        return Role::query()
            ->where(
                'guard_name',
                'web'
            )
            ->whereNotIn(
                'name',
                self::CUSTOMER_ROLES
            )
            ->orderByRaw(
                "CASE
                    WHEN name = 'super_admin' THEN 1
                    WHEN name = 'admin' THEN 2
                    ELSE 3
                END"
            )
            ->orderBy(
                'display_name'
            )
            ->orderBy(
                'name'
            )
            ->get()
            ->mapWithKeys(
                function (Role $role): array {
                    return [
                        $role->name =>
                            $role->display_name
                            ?: Str::headline(
                                str_replace(
                                    '_',
                                    ' ',
                                    $role->name
                                )
                            ),
                    ];
                }
            )
            ->all();
    }

    /**
     * Statistik ringkas admin account.
     *
     * @return array<string, int>
     */
    private function stats(): array
    {
        $panelAccountQuery = User::query()
            ->whereHas(
                'roles',
                function ($query): void {
                    $query->whereNotIn(
                        'name',
                        self::CUSTOMER_ROLES
                    );
                }
            );

        return [
            'total' =>
                (clone $panelAccountQuery)->count(),

            'active' =>
                (clone $panelAccountQuery)
                    ->where(
                        'status',
                        'active'
                    )
                    ->count(),

            'inactive' =>
                (clone $panelAccountQuery)
                    ->where(
                        'status',
                        'inactive'
                    )
                    ->count(),

            'admins' =>
                User::role('admin')
                    ->count(),

            'super_admins' =>
                User::role('super_admin')
                    ->count(),

            'primary_super_admins' =>
                (clone $panelAccountQuery)
                    ->where(
                        'is_primary_super_admin',
                        true
                    )
                    ->count(),

            'custom_role_admins' =>
                User::query()
                    ->whereHas(
                        'roles',
                        function ($query): void {
                            $query
                                ->whereNotIn(
                                    'name',
                                    self::CUSTOMER_ROLES
                                )
                                ->whereNotIn(
                                    'name',
                                    self::SYSTEM_PANEL_ROLES
                                );
                        }
                    )
                    ->count(),
        ];
    }

    /**
     * Mengubah model user menjadi array yang mudah dipakai Blade.
     *
     * @return array<string, mixed>
     */
    private function mapAdminAccountForView(
        User $adminAccount
    ): array {
        $role = $this->panelRole(
            $adminAccount
        );

        $roleName = $role?->name
            ??
            'unknown';

        $roleLabel = $role?->display_name
            ?: Str::headline(
                str_replace(
                    '_',
                    ' ',
                    $roleName
                )
            );

        $permissions = $adminAccount
            ->getAllPermissions()
            ->pluck('name')
            ->sort()
            ->values()
            ->all();

        return [
            'id' =>
                $adminAccount->id,

            'adminId' =>
                $adminAccount->admin_code
                ?: '-',

            'name' =>
                $adminAccount->name,

            'email' =>
                $adminAccount->email,

            'initial' =>
                $adminAccount->initials(),

            'role' =>
                $roleName,

            'roleLabel' =>
                $roleLabel,

            'roleType' =>
                in_array(
                    $roleName,
                    self::SYSTEM_PANEL_ROLES,
                    true
                )
                    ? 'system'
                    : 'custom',

            'department' =>
                $adminAccount->admin_department,

            'departmentLabel' =>
                $adminAccount->adminDepartmentLabel(),

            'status' =>
                $adminAccount->status,

            'statusLabel' =>
                Str::headline(
                    $adminAccount->status
                ),

            'isPrimary' =>
                $adminAccount->isPrimarySuperAdmin(),

            'avatar' =>
                $adminAccount->avatarUrl(),

            'lastLogin' =>
                $adminAccount->last_login_at
                    ? $adminAccount
                        ->last_login_at
                        ->timezone('Asia/Jakarta')
                        ->translatedFormat('d F Y, H:i').' WIB'
                    : '-',

            'lastLoginIp' =>
                $adminAccount->last_login_ip
                ?: '-',

            'createdAt' =>
                $adminAccount->created_at
                    ? $adminAccount
                        ->created_at
                        ->timezone('Asia/Jakarta')
                        ->translatedFormat('d F Y, H:i').' WIB'
                    : '-',

            'updatedAt' =>
                $adminAccount->updated_at
                    ? $adminAccount
                        ->updated_at
                        ->timezone('Asia/Jakarta')
                        ->translatedFormat('d F Y, H:i').' WIB'
                    : '-',

            'createdBy' =>
                $adminAccount->createdByUser?->name
                ??
                'System',

            'notes' =>
                $adminAccount->admin_notes
                ?: '-',

            'permissions' =>
                $permissions,

            'permissionCount' =>
                count(
                    $permissions
                ),
        ];
    }

    /**
     * Mengambil role panel utama dari akun.
     *
     * Prioritas:
     *
     * 1. super_admin
     * 2. admin
     * 3. custom role non-customer
     */
    private function panelRole(User $user): ?Role
    {
        $roles = $user
            ->roles
            ->sortBy(function (Role $role): int {
                return match ($role->name) {
                    'super_admin' =>
                        1,

                    'admin' =>
                        2,

                    default =>
                        3,
                };
            })
            ->values();

        return $roles->first(
            fn (Role $role): bool =>
                ! in_array(
                    $role->name,
                    self::CUSTOMER_ROLES,
                    true
                )
        );
    }

    /**
     * Mengecek apakah user memiliki role panel.
     *
     * Role panel:
     *
     * - admin
     * - super_admin
     * - custom role selain user/member
     */
    private function isPanelAdminAccount(User $user): bool
    {
        return $user
            ->roles
            ->pluck('name')
            ->reject(
                fn (string $roleName): bool =>
                    in_array(
                        $roleName,
                        self::CUSTOMER_ROLES,
                        true
                    )
            )
            ->isNotEmpty();
    }

    /**
     * Pesan proteksi untuk action sensitif.
     */
    private function adminAccountProtectionError(
        User $authenticatedUser,
        User $adminAccount,
        string $action
    ): ?string {
        if (
            ! $this->isPanelAdminAccount(
                $adminAccount
            )
        ) {
            return 'Akun ini bukan akun admin panel dan tidak dapat dikelola dari halaman Admin Accounts.';
        }

        if (
            $adminAccount->isPrimarySuperAdmin()
            &&
            $authenticatedUser->id !== $adminAccount->id
        ) {
            return 'Primary Super Admin hanya dapat mengelola datanya sendiri.';
        }

        if (
            in_array(
                $action,
                [
                    'toggle_status',
                    'delete',
                ],
                true
            )
            &&
            $authenticatedUser->id === $adminAccount->id
        ) {
            return 'Anda tidak dapat menonaktifkan atau menghapus akun sendiri.';
        }

        if (
            $adminAccount->isPrimarySuperAdmin()
            &&
            in_array(
                $action,
                [
                    'toggle_status',
                    'delete',
                ],
                true
            )
        ) {
            return 'Primary Super Admin tidak boleh dinonaktifkan atau dihapus.';
        }

        return null;
    }
}
