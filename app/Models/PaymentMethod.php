<?php

namespace App\Models;

use App\Support\MidtransSnapChannel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethod extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'group_name',
        'description',
        'icon',
        'provider',
        'provider_code',
        'fee_type',
        'fee_amount',
        'min_amount',
        'max_amount',
        'sort_order',
        'is_recommended',
        'is_active',
    ];

    /**
     * Casting tipe data model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fee_amount' => 'decimal:2',
            'min_amount' => 'decimal:2',
            'max_amount' => 'decimal:2',
            'sort_order' => 'integer',
            'is_recommended' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Filter metode pembayaran aktif.
     */
    public function scopeActive(
        Builder $query
    ): Builder {
        return $query->where(
            'is_active',
            true
        );
    }

    /**
     * Memeriksa apakah metode pembayaran menggunakan Midtrans.
     */
    public function isMidtrans(): bool
    {
        return strtolower(
            trim(
                (string) $this->provider
            )
        ) === 'midtrans';
    }

    /**
     * Memeriksa apakah provider_code dapat dipakai pada popup Snap.
     *
     * Method ini dipakai oleh katalog checkout, service transaksi,
     * dan admin panel agar metode yang belum didukung tidak tampil
     * sebagai pilihan customer.
     */
    public function hasSupportedMidtransSnapChannel(): bool
    {
        return $this->isMidtrans()
            && MidtransSnapChannel::supports(
                $this->provider_code
            );
    }

    /**
     * Mengambil channel Snap resmi untuk kebutuhan audit atau debug.
     */
    public function resolvedMidtransSnapChannel(): ?string
    {
        return $this->isMidtrans()
            ? MidtransSnapChannel::resolve(
                $this->provider_code
            )
            : null;
    }

    /**
     * Transaksi yang menggunakan metode pembayaran ini.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class
        );
    }

    /**
     * Payment record yang menggunakan metode pembayaran ini.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class
        );
    }

    /**
     * Menghitung biaya admin.
     */
    public function calculateFee(
        float $transactionAmount
    ): float {
        if (
            $this->fee_type === 'percentage'
        ) {
            return round(
                $transactionAmount
                    * (
                        (float) $this->fee_amount
                        /
                        100
                    ),
                2
            );
        }

        return (float) $this->fee_amount;
    }

    /**
     * Mengubah group menjadi label.
     */
    public function groupLabel(): string
    {
        return match (
            $this->group_name
        ) {
            'qris' =>
                'QRIS',

            'ewallet' =>
                'E-Wallet',

            'virtual_account' =>
                'Virtual Account',

            'retail' =>
                'Retail Outlet',

            'manual' =>
                'Manual Transfer',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $this->group_name
                    )
                ),
        };
    }

    /**
     * Mengubah biaya admin menjadi label.
     */
    public function feeLabel(): string
    {
        if (
            $this->fee_type === 'percentage'
        ) {
            return number_format(
                (float) $this->fee_amount,
                2,
                ',',
                '.'
            ).'%';
        }

        return 'Rp '.number_format(
            (float) $this->fee_amount,
            0,
            ',',
            '.'
        );
    }
}
