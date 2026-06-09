<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherRedemption extends Model
{
    use HasFactory;

    /**
     * Jenis identitas.
     */
    public const IDENTITY_GUEST = 'guest';

    public const IDENTITY_USER = 'user';

    public const IDENTITY_MEMBER = 'member';

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'voucher_id',
        'transaction_id',
        'user_id',
        'identity_type',
        'identity_key',
        'guest_email',
        'discount_amount',
        'redeemed_at',
    ];

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discount_amount' => 'decimal:2',
            'redeemed_at' => 'datetime',
        ];
    }

    /**
     * Voucher yang digunakan.
     */
    public function voucher(): BelongsTo
    {
        return $this
            ->belongsTo(
                Voucher::class
            )
            ->withTrashed();
    }

    /**
     * Transaksi yang memperoleh diskon.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(
            Transaction::class
        );
    }

    /**
     * Akun user yang memakai voucher.
     *
     * Null apabila voucher dipakai guest.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }
}