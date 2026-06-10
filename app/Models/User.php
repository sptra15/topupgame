<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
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
     * Guard authentication website.
     */
    protected string $guard_name = 'web';

    /**
     * Field yang boleh diisi menggunakan mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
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
     * Histori pengajuan upgrade member.
     */
    public function memberUpgradeRequests(): HasMany
    {
        return $this->hasMany(
            MemberUpgradeRequest::class
        );
    }

    /**
     * Riwayat mutasi wallet customer.
     */
    public function walletTransactions(): HasMany
    {
        return $this->hasMany(
            WalletTransaction::class
        );
    }
}