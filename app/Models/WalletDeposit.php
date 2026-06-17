<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletDeposit extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | DEPOSIT STATUS CONSTANTS
    |--------------------------------------------------------------------------
    */

    /**
     * Invoice sudah dibuat tetapi belum dibayar.
     */
    public const STATUS_PENDING = 'pending';

    /**
     * Pembayaran berhasil dan saldo telah diproses.
     */
    public const STATUS_PAID = 'paid';

    /**
     * Invoice melewati batas waktu pembayaran.
     */
    public const STATUS_EXPIRED = 'expired';

    /**
     * Pembayaran dibatalkan.
     */
    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Pembayaran gagal atau ditolak.
     */
    public const STATUS_FAILED = 'failed';

    /**
     * Dana dikembalikan.
     *
     * Saldo tidak langsung dikurangi secara otomatis karena perlu
     * pemeriksaan administrator terlebih dahulu.
     */
    public const STATUS_REFUNDED = 'refunded';

    /**
     * Seluruh status deposit yang didukung aplikasi.
     *
     * @var array<int, string>
     */
    public const AVAILABLE_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PAID,
        self::STATUS_EXPIRED,
        self::STATUS_CANCELLED,
        self::STATUS_FAILED,
        self::STATUS_REFUNDED,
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
        'invoice_code',
        'user_id',
        'wallet_transaction_id',
        'status',
        'amount',
        'snap_token',
        'payment_url',
        'midtrans_transaction_id',
        'payment_type',
        'paid_at',
        'credited_at',
        'expires_at',
        'metadata',
    ];

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTE CASTS
    |--------------------------------------------------------------------------
    */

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

            'paid_at' =>
                'datetime',

            'credited_at' =>
                'datetime',

            'expires_at' =>
                'datetime',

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
     * Customer pemilik invoice deposit.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class
        );
    }

    /**
     * Mutasi saldo yang dibuat setelah deposit berhasil.
     *
     * Relasi bernilai null sebelum pembayaran berhasil diverifikasi.
     */
    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(
            WalletTransaction::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Filter invoice deposit yang masih pending.
     */
    public function scopePending(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            self::STATUS_PENDING
        );
    }

    /**
     * Filter deposit yang sudah berhasil dibayar.
     */
    public function scopePaid(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            self::STATUS_PAID
        );
    }

    /**
     * Filter invoice kedaluwarsa.
     */
    public function scopeExpired(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            self::STATUS_EXPIRED
        );
    }

    /**
     * Filter deposit milik customer tertentu.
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

    /*
    |--------------------------------------------------------------------------
    | STATUS HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah invoice masih pending?
     */
    public function isPending(): bool
    {
        return $this->status
            ===
            self::STATUS_PENDING;
    }

    /**
     * Apakah deposit sudah berhasil dibayar?
     */
    public function isPaid(): bool
    {
        return $this->status
            ===
            self::STATUS_PAID;
    }

    /**
     * Apakah deposit sudah kedaluwarsa?
     *
     * Invoice pending yang waktu expires_at-nya telah lewat tetap
     * dianggap kedaluwarsa walaupun scheduler belum sempat memperbarui
     * kolom status pada database.
     */
    public function isExpired(): bool
    {
        return $this->status
            ===
            self::STATUS_EXPIRED
            ||
            (
                $this->expires_at
                !==
                null
                &&
                $this
                    ->expires_at
                    ->isPast()
            );
    }

    /**
     * Apakah pembayaran dibatalkan?
     */
    public function isCancelled(): bool
    {
        return $this->status
            ===
            self::STATUS_CANCELLED;
    }

    /**
     * Apakah pembayaran gagal?
     */
    public function isFailed(): bool
    {
        return $this->status
            ===
            self::STATUS_FAILED;
    }

    /**
     * Apakah transaksi mengalami refund?
     */
    public function isRefunded(): bool
    {
        return $this->status
            ===
            self::STATUS_REFUNDED;
    }

    /**
     * Apakah saldo hasil deposit sudah masuk ke wallet customer?
     *
     * credited_at menjadi perlindungan utama agar webhook berulang
     * tidak menambahkan saldo customer lebih dari satu kali.
     */
    public function hasBeenCredited(): bool
    {
        return $this->credited_at
            !==
            null;
    }

    /**
     * Apakah invoice masih dapat dibayar customer?
     */
    public function canPay(): bool
    {
        return $this->isPending()
            &&
            ! $this->isExpired()
            &&
            filled(
                $this->snap_token
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Label nominal deposit dalam format rupiah.
     */
    public function amountLabel(): string
    {
        return 'Rp '
            .number_format(
                (float) $this->amount,
                0,
                ',',
                '.'
            );
    }

    /**
     * Label metode pembayaran untuk tampilan.
     */
    public function paymentTypeLabel(): string
    {
        if (
            blank(
                $this->payment_type
            )
        ) {
            return 'Belum Dipilih';
        }

        return str(
            $this->payment_type
        )
            ->replace(
                '_',
                ' '
            )
            ->title()
            ->toString();
    }

    /**
     * Label status deposit untuk tampilan.
     */
    public function statusLabel(): string
    {
        /**
         * Pending yang sudah melewati expires_at ditampilkan sebagai
         * kedaluwarsa walaupun status database belum diperbarui oleh
         * scheduler.
         */
        if (
            $this->isPending()
            &&
            $this->isExpired()
        ) {
            return 'Invoice Kedaluwarsa';
        }

        return match ($this->status) {
            self::STATUS_PAID =>
                'Deposit Berhasil',

            self::STATUS_EXPIRED =>
                'Invoice Kedaluwarsa',

            self::STATUS_CANCELLED =>
                'Pembayaran Dibatalkan',

            self::STATUS_FAILED =>
                'Pembayaran Gagal',

            self::STATUS_REFUNDED =>
                'Dana Dikembalikan',

            default =>
                'Menunggu Pembayaran',
        };
    }

    /**
     * Class Tailwind untuk badge status deposit.
     */
    public function statusClass(): string
    {
        /**
         * Pending yang telah melewati batas pembayaran tetap memakai
         * tampilan expired.
         */
        if (
            $this->isPending()
            &&
            $this->isExpired()
        ) {
            return 'border-orange-500/20 bg-orange-500/10 text-orange-300';
        }

        return match ($this->status) {
            self::STATUS_PAID =>
                'border-green-500/20 bg-green-500/10 text-green-300',

            self::STATUS_EXPIRED =>
                'border-orange-500/20 bg-orange-500/10 text-orange-300',

            self::STATUS_CANCELLED =>
                'border-gray-500/20 bg-gray-500/10 text-gray-300',

            self::STATUS_FAILED =>
                'border-red-500/20 bg-red-500/10 text-red-300',

            self::STATUS_REFUNDED =>
                'border-cyan-500/20 bg-cyan-500/10 text-cyan-300',

            default =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }

    /**
     * Ikon status deposit untuk tampilan.
     */
    public function statusIcon(): string
    {
        if (
            $this->isPending()
            &&
            $this->isExpired()
        ) {
            return '⌛';
        }

        return match ($this->status) {
            self::STATUS_PAID =>
                '✅',

            self::STATUS_EXPIRED =>
                '⌛',

            self::STATUS_CANCELLED =>
                '🚫',

            self::STATUS_FAILED =>
                '❌',

            self::STATUS_REFUNDED =>
                '💸',

            default =>
                '⏳',
        };
    }
}
