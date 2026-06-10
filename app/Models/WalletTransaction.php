<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    /**
     * Saldo masuk.
     */
    public const TYPE_CREDIT = 'credit';

    /**
     * Saldo keluar.
     */
    public const TYPE_DEBIT = 'debit';

    /**
     * Field yang boleh diisi menggunakan mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'transaction_type',
        'amount',
        'balance_before',
        'balance_after',
        'reference_type',
        'reference_id',
        'description',
        'metadata',
    ];

    /**
     * Casting tipe data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' =>
                'decimal:2',

            'balance_before' =>
                'decimal:2',

            'balance_after' =>
                'decimal:2',

            'metadata' =>
                'array',
        ];
    }

    /**
     * Pemilik wallet transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Filter saldo masuk.
     */
    public function scopeCredit(
        Builder $query
    ): Builder {
        return $query->where(
            'transaction_type',
            self::TYPE_CREDIT
        );
    }

    /**
     * Filter saldo keluar.
     */
    public function scopeDebit(
        Builder $query
    ): Builder {
        return $query->where(
            'transaction_type',
            self::TYPE_DEBIT
        );
    }

    /**
     * Apakah mutasi berupa saldo masuk?
     */
    public function isCredit(): bool
    {
        return $this->transaction_type
            ===
            self::TYPE_CREDIT;
    }

    /**
     * Label tipe transaksi.
     */
    public function typeLabel(): string
    {
        return $this->isCredit()
            ? 'Saldo Masuk'
            : 'Saldo Keluar';
    }

    /**
     * Tanda nominal untuk tampilan.
     */
    public function amountPrefix(): string
    {
        return $this->isCredit()
            ? '+'
            : '-';
    }
}