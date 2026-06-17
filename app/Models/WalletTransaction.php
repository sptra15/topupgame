<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | WALLET TRANSACTION TYPE CONSTANTS
    |--------------------------------------------------------------------------
    */

    /**
     * Mutasi saldo masuk.
     *
     * Contoh:
     *
     * - deposit Midtrans
     * - cashback
     * - koreksi saldo positif oleh admin
     * - refund internal
     */
    public const TYPE_CREDIT = 'credit';

    /**
     * Mutasi saldo keluar.
     *
     * Contoh:
     *
     * - pembayaran top up menggunakan wallet
     * - koreksi saldo negatif oleh admin
     * - biaya layanan internal
     */
    public const TYPE_DEBIT = 'debit';

    /**
     * Seluruh jenis mutasi wallet yang didukung aplikasi.
     *
     * @var array<int, string>
     */
    public const AVAILABLE_TYPES = [
        self::TYPE_CREDIT,
        self::TYPE_DEBIT,
    ];

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    /**
     * Field yang boleh diisi menggunakan mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        /**
         * Customer pemilik saldo.
         */
        'user_id',

        /**
         * credit atau debit.
         */
        'transaction_type',

        /**
         * Nominal perubahan saldo.
         */
        'amount',

        /**
         * Saldo sebelum mutasi.
         */
        'balance_before',

        /**
         * Saldo setelah mutasi.
         */
        'balance_after',

        /**
         * Penjelasan mutasi untuk customer dan administrator.
         */
        'description',

        /**
         * Jenis referensi sumber mutasi.
         *
         * Contoh:
         *
         * - wallet_deposit
         * - topup_transaction
         * - cashback
         * - admin_adjustment
         */
        'reference_type',

        /**
         * ID atau invoice referensi.
         *
         * Contoh:
         *
         * - DEP-20260611-120530-ABC123
         * - INV-20260611-XYZ789
         */
        'reference_id',

        /**
         * Informasi tambahan fleksibel.
         */
        'metadata',
    ];

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTE CASTS
    |--------------------------------------------------------------------------
    */

    /**
     * Casting tipe data model.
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

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Customer pemilik mutasi saldo.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Filter mutasi saldo masuk.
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
     * Filter mutasi saldo keluar.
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
     * Filter mutasi milik customer tertentu.
     *
     * Contoh:
     *
     * WalletTransaction::query()
     *     ->forUser($user)
     *     ->latest()
     *     ->get();
     */
    public function scopeForUser(
        Builder $query,
        User|int $user
    ): Builder {
        return $query->where(
            'user_id',
            $user instanceof User
                ? $user->getKey()
                : $user
        );
    }

    /**
     * Filter berdasarkan jenis referensi.
     *
     * Contoh:
     *
     * WalletTransaction::query()
     *     ->referenceType('wallet_deposit')
     *     ->get();
     */
    public function scopeReferenceType(
        Builder $query,
        string $referenceType
    ): Builder {
        return $query->where(
            'reference_type',
            trim(
                $referenceType
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TYPE HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah mutasi merupakan saldo masuk?
     */
    public function isCredit(): bool
    {
        return $this->transaction_type
            ===
            self::TYPE_CREDIT;
    }

    /**
     * Apakah mutasi merupakan saldo keluar?
     */
    public function isDebit(): bool
    {
        return $this->transaction_type
            ===
            self::TYPE_DEBIT;
    }

    /**
     * Label jenis mutasi untuk tampilan.
     */
    public function typeLabel(): string
    {
        return match (
            $this->transaction_type
        ) {
            self::TYPE_CREDIT =>
                'Saldo Masuk',

            self::TYPE_DEBIT =>
                'Saldo Keluar',

            default =>
                'Mutasi Wallet',
        };
    }

    /**
     * Prefix nominal berdasarkan jenis mutasi.
     *
     * credit:
     *
     * + Rp50.000
     *
     * debit:
     *
     * - Rp25.000
     */
    public function amountPrefix(): string
    {
        return $this->isDebit()
            ? '-'
            : '+';
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Format nominal mutasi dalam rupiah.
     *
     * Contoh:
     *
     * + Rp 50.000
     */
    public function amountLabel(): string
    {
        return $this->amountPrefix()
            .' Rp '
            .number_format(
                (float) $this->amount,
                0,
                ',',
                '.'
            );
    }

    /**
     * Format saldo sebelum mutasi.
     */
    public function balanceBeforeLabel(): string
    {
        return 'Rp '
            .number_format(
                (float) $this->balance_before,
                0,
                ',',
                '.'
            );
    }

    /**
     * Format saldo setelah mutasi.
     */
    public function balanceAfterLabel(): string
    {
        return 'Rp '
            .number_format(
                (float) $this->balance_after,
                0,
                ',',
                '.'
            );
    }

    /**
     * Label jenis referensi untuk tampilan.
     */
    public function referenceTypeLabel(): string
    {
        if (
            blank(
                $this->reference_type
            )
        ) {
            return 'Tanpa Referensi';
        }

        return match (
            $this->reference_type
        ) {
            'wallet_deposit' =>
                'Deposit Wallet',

            'topup_transaction' =>
                'Pembayaran Top Up',

            'cashback' =>
                'Cashback',

            'admin_adjustment' =>
                'Koreksi Administrator',

            'testing' =>
                'Data Percobaan',

            default =>
                str(
                    $this->reference_type
                )
                    ->replace(
                        '_',
                        ' '
                    )
                    ->title()
                    ->toString(),
        };
    }

    /**
     * Class Tailwind untuk badge jenis transaksi.
     */
    public function typeClass(): string
    {
        return $this->isCredit()
            ? 'border-green-500/20 bg-green-500/10 text-green-300'
            : 'border-red-500/20 bg-red-500/10 text-red-300';
    }

    /**
     * Ikon jenis transaksi.
     */
    public function typeIcon(): string
    {
        return $this->isCredit()
            ? '📥'
            : '📤';
    }
}
