<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\MemberUpgradeRequest;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;
    use HasRoles;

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
        'password',
        'avatar',
        'status',
        'wallet_balance',
        'last_login_at',
        'last_login_ip',
        'membership_status',
        'member_since',
        'member_expires_at',
    ];

    /**
     * Field yang disembunyikan ketika model diubah menjadi array atau JSON.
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'wallet_balance' => 'decimal:2',
            'last_login_at' => 'datetime',
            'member_since' => 'datetime',
            'member_expires_at' => 'datetime',
        ];
    }

    /**
     * Memeriksa apakah akun dapat digunakan.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

        /**
     * Riwayat penggunaan voucher user.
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
     * Memeriksa apakah akun memiliki membership aktif.
     */
    public function isMemberActive(): bool
    {
        if (
            $this->membership_status
            !== 'member'
        ) {
            return false;
        }

        if (
            $this->member_expires_at === null
        ) {
            return true;
        }

        return now()->lte(
            $this->member_expires_at
        );
    }

    /**
     * Label membership akun.
     */
    public function membershipLabel(): string
    {
        return $this->isMemberActive()
            ? 'Member'
            : 'Regular User';
    }
}
