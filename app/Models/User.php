<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;
    use HasRoles;

    /**
     * Nilai default preferensi notifikasi customer.
     *
     * @var array<string, bool>
     */
    public const DEFAULT_NOTIFICATION_PREFERENCES = [
        'email_transaction_updates' =>
            true,

        'promo_and_voucher' =>
            true,

        'membership_updates' =>
            true,
    ];

    /**
     * Nilai default preferensi keamanan customer.
     *
     * @var array<string, bool>
     */
    public const DEFAULT_SECURITY_PREFERENCES = [
        'login_notification' =>
            true,

        'wallet_email_verification' =>
            false,
    ];

    /**
     * Department admin yang dapat dipilih pada panel Super Admin.
     *
     * @var array<string, string>
     */
    public const ADMIN_DEPARTMENTS = [
        'management' =>
            'Management',

        'operations' =>
            'Operations',

        'catalog' =>
            'Product & Catalog',

        'finance' =>
            'Finance & Payments',

        'customer_support' =>
            'Customer Support',

        'content' =>
            'CMS & Content',

        'technical' =>
            'Technical Support',
    ];

    /**
     * Guard authentication website.
     */
    protected string $guard_name = 'web';

    /**
     * Field yang boleh diisi menggunakan mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'admin_code',
        'name',
        'email',
        'avatar',
        'password',
        'status',
        'wallet_balance',
        'last_login_at',
        'last_login_ip',
        'membership_status',
        'member_since',
        'member_expires_at',
        'notification_preferences',
        'security_preferences',
        'admin_department',
        'admin_notes',
        'is_primary_super_admin',
        'created_by_user_id',
    ];

    /**
     * Field rahasia yang tidak boleh tampil ketika model
     * diubah menjadi array atau JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' =>
                'datetime',

            'password' =>
                'hashed',

            'wallet_balance' =>
                'decimal:2',

            'last_login_at' =>
                'datetime',

            'member_since' =>
                'datetime',

            'member_expires_at' =>
                'datetime',

            'notification_preferences' =>
                'array',

            'security_preferences' =>
                'array',

            'is_primary_super_admin' =>
                'boolean',
        ];
    }

    /**
     * Memeriksa apakah akun masih aktif.
     */
    public function isActive(): bool
    {
        return $this->status
            ===
            'active';
    }

    /**
     * Memeriksa apakah akun memiliki role admin atau super admin.
     */
    public function isAdminAccount(): bool
    {
        return $this->hasAnyRole([
            'admin',
            'super_admin',
        ]);
    }

    /**
     * Memeriksa apakah akun memiliki role super admin.
     */
    public function isSuperAdminAccount(): bool
    {
        return $this->hasRole(
            'super_admin'
        );
    }

    /**
     * Memeriksa apakah akun merupakan Super Admin utama.
     *
     * Primary Super Admin dilindungi agar tidak dapat dinonaktifkan,
     * diturunkan role-nya, atau dihapus melalui panel.
     */
    public function isPrimarySuperAdmin(): bool
    {
        return $this->is_primary_super_admin
            &&
            $this->isSuperAdminAccount();
    }

    /**
     * Memeriksa apakah akun dapat dimodifikasi dari panel.
     *
     * Akun primary Super Admin tetap dapat memperbarui profilnya sendiri,
     * tetapi tidak boleh dikelola menggunakan CRUD Admin Accounts.
     */
    public function canBeManagedAsAdminAccount(): bool
    {
        return $this->isAdminAccount()
            &&
            ! $this->isPrimarySuperAdmin();
    }

    /**
     * Menghasilkan kode admin unik.
     *
     * Format:
     *
     * ADM-YYYYMMDD-XXXXXX
     */
    public static function generateAdminCode(): string
    {
        do {
            $adminCode = 'ADM-'
                .now()->format(
                    'Ymd'
                )
                .'-'
                .Str::upper(
                    Str::random(
                        6
                    )
                );
        } while (
            self::query()
                ->where(
                    'admin_code',
                    $adminCode
                )
                ->exists()
        );

        return $adminCode;
    }

    /**
     * Label department admin untuk tampilan.
     */
    public function adminDepartmentLabel(): string
    {
        if (
            blank(
                $this->admin_department
            )
        ) {
            return '-';
        }

        return self::ADMIN_DEPARTMENTS[
            $this->admin_department
        ]
        ??
        Str::headline(
            $this->admin_department
        );
    }

    /**
     * Memeriksa membership aktif.
     */
    public function isMemberActive(): bool
    {
        if (
            $this->membership_status
            !==
            'member'
        ) {
            return false;
        }

        if (
            $this->member_expires_at
            ===
            null
        ) {
            return true;
        }

        return now()->lte(
            $this->member_expires_at
        );
    }

    /**
     * Label membership untuk tampilan.
     */
    public function membershipLabel(): string
    {
        return $this->isMemberActive()
            ? 'Member'
            : 'Regular User';
    }

    /**
     * Menghasilkan inisial nama user.
     */
    public function initials(): string
    {
        $initials = collect(
            preg_split(
                '/\s+/',
                trim(
                    (string) $this->name
                )
            ) ?: []
        )
            ->filter()
            ->take(
                2
            )
            ->map(
                fn (
                    string $word
                ): string =>
                    strtoupper(
                        substr(
                            $word,
                            0,
                            1
                        )
                    )
            )
            ->implode('');

        return $initials !== ''
            ? $initials
            : 'U';
    }

    /**
     * URL avatar publik.
     */
    public function avatarUrl(): ?string
    {
        if (
            blank(
                $this->avatar
            )
        ) {
            return null;
        }

        return Storage::url(
            $this->avatar
        );
    }

    /**
     * Preferensi notifikasi lengkap dengan nilai default.
     *
     * @return array<string, bool>
     */
    public function notificationPreferences(): array
    {
        return array_merge(
            self::DEFAULT_NOTIFICATION_PREFERENCES,
            $this->notification_preferences
            ?? []
        );
    }

    /**
     * Preferensi keamanan lengkap dengan nilai default.
     *
     * @return array<string, bool>
     */
    public function securityPreferences(): array
    {
        return array_merge(
            self::DEFAULT_SECURITY_PREFERENCES,
            $this->security_preferences
            ?? []
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Akun pembuat admin atau super admin ini.
     */
    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(
            self::class,
            'created_by_user_id'
        );
    }

    /**
     * Akun admin atau super admin yang pernah dibuat oleh user ini.
     */
    public function createdAdminAccounts(): HasMany
    {
        return $this->hasMany(
            self::class,
            'created_by_user_id'
        );
    }

    /**
     * Seluruh transaksi top up milik user.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class
        );
    }

    /**
     * Riwayat penggunaan voucher.
     */
    public function voucherRedemptions(): HasMany
    {
        return $this->hasMany(
            VoucherRedemption::class
        );
    }

    /**
     * Histori pengajuan upgrade member manual.
     *
     * Relasi lama tetap dipertahankan agar fitur legacy
     * tidak langsung rusak.
     */
    public function memberUpgradeRequests(): HasMany
    {
        return $this->hasMany(
            MemberUpgradeRequest::class
        );
    }

    /**
     * Riwayat mutasi wallet customer.
     *
     * Tabel:
     *
     * wallet_transactions
     */
    public function walletTransactions(): HasMany
    {
        return $this->hasMany(
            WalletTransaction::class
        );
    }

    /**
     * Riwayat invoice deposit wallet customer.
     *
     * Tabel:
     *
     * wallet_deposits
     *
     * Relasi ini berbeda dengan walletTransactions():
     *
     * - walletDeposits() menyimpan invoice pembayaran Midtrans.
     * - walletTransactions() menyimpan mutasi saldo setelah
     *   pembayaran berhasil diverifikasi.
     */
    public function walletDeposits(): HasMany
    {
        return $this->hasMany(
            WalletDeposit::class
        );
    }

    /**
     * Riwayat pembelian membership.
     */
    public function membershipOrders(): HasMany
    {
        return $this->hasMany(
            MembershipOrder::class
        );
    }

    /**
     * Log aktivitas customer ini.
     */
    public function customerActivityLogs(): HasMany
    {
        return $this->hasMany(
            CustomerActivityLog::class,
            'user_id'
        );
    }

    /**
     * Log aktivitas customer yang dilakukan oleh user ini sebagai actor.
     */
    public function performedCustomerActivityLogs(): HasMany
    {
        return $this->hasMany(
            CustomerActivityLog::class,
            'actor_user_id'
        );
    }
}
