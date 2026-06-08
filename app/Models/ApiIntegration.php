<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiIntegration extends Model
{
    use HasFactory;

    /**
     * Nama service yang didukung.
     */
    public const SERVICE_MIDTRANS = 'midtrans';

    public const SERVICE_DIGIFLAZZ = 'digiflazz';

    /**
     * Status hasil test connection.
     */
    public const TEST_SUCCESS = 'success';

    public const TEST_FAILED = 'failed';

    /**
     * Field yang boleh diisi melalui mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'service',
        'label',
        'credentials',
        'webhook_secret',
        'options',
        'is_sandbox',
        'is_active',
        'last_tested_at',
        'last_test_status',
        'last_test_message',
    ];

    /**
     * Casting tipe data model.
     *
     * credentials dan webhook_secret otomatis dienkripsi
     * ketika disimpan serta didekripsi ketika dibaca model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'webhook_secret' => 'encrypted',
            'options' => 'array',
            'is_sandbox' => 'boolean',
            'is_active' => 'boolean',
            'last_tested_at' => 'datetime',
        ];
    }

    /**
     * Filter hanya konfigurasi aktif.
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
     * Mengambil credential tertentu dengan aman.
     */
    public function credential(
        string $key,
        ?string $default = null
    ): ?string {
        $credentials = $this->credentials ?? [];

        $value = $credentials[$key] ?? $default;

        if (! is_string($value)) {
            return $default;
        }

        return $value;
    }

    /**
     * Memeriksa apakah credential tertentu sudah disimpan.
     */
    public function hasCredential(
        string $key
    ): bool {
        return filled(
            $this->credential($key)
        );
    }

    /**
     * Mengambil instance konfigurasi Midtrans.
     */
    public static function midtrans(): ?self
    {
        return self::query()
            ->where(
                'service',
                self::SERVICE_MIDTRANS
            )
            ->first();
    }

    /**
     * Mengambil instance konfigurasi Digiflazz.
     */
    public static function digiflazz(): ?self
    {
        return self::query()
            ->where(
                'service',
                self::SERVICE_DIGIFLAZZ
            )
            ->first();
    }

    /**
     * Mengambil base URL Midtrans sesuai environment.
     */
    public function midtransBaseUrl(): string
    {
        return $this->is_sandbox
            ? 'https://api.sandbox.midtrans.com'
            : 'https://api.midtrans.com';
    }

    /**
     * Mengambil endpoint pembuatan transaksi Snap.
     */
    public function midtransSnapTransactionUrl(): string
    {
        return $this->is_sandbox
            ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            : 'https://app.midtrans.com/snap/v1/transactions';
    }

    /**
     * Mengambil label environment.
     */
    public function environmentLabel(): string
    {
        return $this->is_sandbox
            ? 'Sandbox'
            : 'Production';
    }
}
