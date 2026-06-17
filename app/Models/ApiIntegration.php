<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ApiIntegration extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | SERVICE CONSTANTS
    |--------------------------------------------------------------------------
    */

    /**
     * Integrasi payment gateway Midtrans.
     */
    public const SERVICE_MIDTRANS =
        'midtrans';

    /**
     * Integrasi supplier produk Digiflazz.
     */
    public const SERVICE_DIGIFLAZZ =
        'digiflazz';

    /**
     * Daftar integrasi yang dikenali aplikasi.
     *
     * @var array<int, string>
     */
    public const AVAILABLE_SERVICES = [
        self::SERVICE_MIDTRANS,
        self::SERVICE_DIGIFLAZZ,
    ];

    /*
    |--------------------------------------------------------------------------
    | ENVIRONMENT CONSTANTS
    |--------------------------------------------------------------------------
    |
    | Migration lama menyimpan environment menggunakan:
    |
    | is_sandbox = true  → sandbox
    | is_sandbox = false → production
    |
    | Struktur tersebut tetap dipertahankan agar database lama tidak perlu
    | diubah.
    |
    */

    public const ENVIRONMENT_SANDBOX =
        'sandbox';

    public const ENVIRONMENT_PRODUCTION =
        'production';

    public const AVAILABLE_ENVIRONMENTS = [
        self::ENVIRONMENT_SANDBOX,
        self::ENVIRONMENT_PRODUCTION,
    ];

    /*
    |--------------------------------------------------------------------------
    | CONNECTION TEST STATUS CONSTANTS
    |--------------------------------------------------------------------------
    */

    /**
     * Konfigurasi belum pernah diuji.
     */
    public const TEST_STATUS_UNTESTED =
        'untested';

    /**
     * Tes koneksi berhasil.
     */
    public const TEST_STATUS_SUCCESS =
        'success';

    /**
     * Tes koneksi gagal.
     */
    public const TEST_STATUS_FAILED =
        'failed';

    /**
     * Alias untuk kompatibilitas controller lama.
     */
    public const TEST_SUCCESS =
        self::TEST_STATUS_SUCCESS;

    public const TEST_FAILED =
        self::TEST_STATUS_FAILED;

    /**
     * Daftar status tes koneksi.
     *
     * @var array<int, string>
     */
    public const AVAILABLE_TEST_STATUSES = [
        self::TEST_STATUS_UNTESTED,
        self::TEST_STATUS_SUCCESS,
        self::TEST_STATUS_FAILED,
    ];

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    /**
     * Field harus mengikuti migration api_integrations yang sudah tersedia.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        /**
         * midtrans atau digiflazz.
         */
        'service',

        /**
         * Nama tampilan pada panel super admin.
         */
        'label',

        /**
         * Credential provider.
         *
         * Contoh Midtrans:
         *
         * [
         *     'server_key' => '...',
         *     'client_key' => '...',
         * ]
         *
         * Contoh Digiflazz:
         *
         * [
         *     'username' => '...',
         *     'api_key'  => '...',
         * ]
         */
        'credentials',

        /**
         * Secret webhook khusus provider yang membutuhkan verifikasi
         * tambahan, terutama Digiflazz.
         */
        'webhook_secret',

        /**
         * Pengaturan non-rahasia.
         *
         * Contoh:
         *
         * [
         *     'timeout_seconds'       => 20,
         *     'snap_enabled'          => true,
         *     'auto_sync'             => false,
         *     'sync_interval_minutes' => 60,
         * ]
         */
        'options',

        /**
         * true  = sandbox
         * false = production
         */
        'is_sandbox',

        /**
         * Status aktivasi integrasi.
         */
        'is_active',

        /**
         * Informasi hasil pengujian koneksi terakhir.
         */
        'last_tested_at',
        'last_test_status',
        'last_test_message',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN ATTRIBUTES
    |--------------------------------------------------------------------------
    */

    /**
     * Credential asli tidak boleh tampil ketika model diubah menjadi
     * array atau JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'credentials',
        'webhook_secret',
    ];

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTE CASTS
    |--------------------------------------------------------------------------
    */

    /**
     * Credential dan webhook secret dienkripsi otomatis menggunakan
     * APP_KEY Laravel.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credentials' =>
                'encrypted:array',

            'webhook_secret' =>
                'encrypted',

            'options' =>
                'array',

            'is_sandbox' =>
                'boolean',

            'is_active' =>
                'boolean',

            'last_tested_at' =>
                'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | MODEL NORMALIZATION
    |--------------------------------------------------------------------------
    */

    /**
     * Normalisasi data sebelum disimpan.
     */
    protected static function booted(): void
    {
        static::saving(
            function (
                ApiIntegration $integration
            ): void {
                $integration->service =
                    Str::lower(
                        trim(
                            (string) $integration
                                ->service
                        )
                    );

                if (
                    blank(
                        $integration
                            ->label
                    )
                ) {
                    $integration->label =
                        $integration
                            ->defaultLabel();
                }

                if (
                    ! is_array(
                        $integration
                            ->credentials
                    )
                ) {
                    $integration->credentials =
                        [];
                }

                if (
                    ! is_array(
                        $integration
                            ->options
                    )
                ) {
                    $integration->options =
                        [];
                }

                if (
                    blank(
                        $integration
                            ->last_test_status
                    )
                ) {
                    $integration->last_test_status =
                        self::TEST_STATUS_UNTESTED;
                }
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Filter integrasi aktif.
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
     * Filter berdasarkan nama provider.
     */
    public function scopeForService(
        Builder $query,
        string $service
    ): Builder {
        return $query->where(
            'service',
            Str::lower(
                trim(
                    $service
                )
            )
        );
    }

    /**
     * Filter environment sandbox.
     */
    public function scopeSandbox(
        Builder $query
    ): Builder {
        return $query->where(
            'is_sandbox',
            true
        );
    }

    /**
     * Filter environment production.
     */
    public function scopeProduction(
        Builder $query
    ): Builder {
        return $query->where(
            'is_sandbox',
            false
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATIC FINDERS
    |--------------------------------------------------------------------------
    |
    | Method berikut dipertahankan untuk kompatibilitas service dan
    | controller lama.
    |
    */

    /**
     * Mengambil konfigurasi Midtrans tanpa mewajibkan status aktif.
     */
    public static function midtrans(): ?self
    {
        return self::query()
            ->forService(
                self::SERVICE_MIDTRANS
            )
            ->first();
    }

    /**
     * Mengambil konfigurasi Digiflazz tanpa mewajibkan status aktif.
     */
    public static function digiflazz(): ?self
    {
        return self::query()
            ->forService(
                self::SERVICE_DIGIFLAZZ
            )
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | SERVICE HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah provider merupakan Midtrans?
     */
    public function isMidtrans(): bool
    {
        return $this->service
            ===
            self::SERVICE_MIDTRANS;
    }

    /**
     * Apakah provider merupakan Digiflazz?
     */
    public function isDigiflazz(): bool
    {
        return $this->service
            ===
            self::SERVICE_DIGIFLAZZ;
    }

    /**
     * Apakah integrasi sedang aktif?
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Nama tampilan default provider.
     */
    public function defaultLabel(): string
    {
        return match (
            $this->service
        ) {
            self::SERVICE_MIDTRANS =>
                'Midtrans Payment Gateway',

            self::SERVICE_DIGIFLAZZ =>
                'Digiflazz Supplier API',

            default =>
                Str::headline(
                    $this->service
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | ENVIRONMENT HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah integrasi memakai sandbox?
     */
    public function isSandbox(): bool
    {
        return (bool) $this->is_sandbox;
    }

    /**
     * Apakah integrasi memakai production?
     */
    public function isProduction(): bool
    {
        return ! $this->isSandbox();
    }

    /**
     * Nilai environment dalam bentuk string.
     */
    public function environmentValue(): string
    {
        return $this->isSandbox()
            ? self::ENVIRONMENT_SANDBOX
            : self::ENVIRONMENT_PRODUCTION;
    }

    /**
     * Label environment untuk panel.
     */
    public function environmentLabel(): string
    {
        return $this->isSandbox()
            ? 'Sandbox'
            : 'Production';
    }

    /**
     * Class badge environment.
     */
    public function environmentClass(): string
    {
        return $this->isSandbox()
            ? 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300'
            : 'border-red-500/20 bg-red-500/10 text-red-300';
    }

    /*
    |--------------------------------------------------------------------------
    | CREDENTIAL HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil seluruh credential dalam bentuk array internal.
     *
     * Jangan kirim hasil method ini ke Blade atau JSON response.
     *
     * @return array<string, mixed>
     */
    public function credentialsArray(): array
    {
        return is_array(
            $this->credentials
        )
            ? $this->credentials
            : [];
    }

    /**
     * Mengambil satu credential.
     */
    public function credential(
        string $key,
        mixed $default = null
    ): mixed {
        return data_get(
            $this->credentialsArray(),
            $key,
            $default
        );
    }

    /**
     * Memeriksa apakah credential tersedia.
     */
    public function hasCredential(
        string $key
    ): bool {
        return filled(
            $this->credential(
                $key
            )
        );
    }

    /**
     * Menyimpan atau memperbarui satu credential.
     */
    public function setCredential(
        string $key,
        mixed $value
    ): static {
        $credentials =
            $this->credentialsArray();

        data_set(
            $credentials,
            $key,
            $value
        );

        $this->credentials =
            $credentials;

        return $this;
    }

    /**
     * Menghapus satu credential.
     */
    public function forgetCredential(
        string $key
    ): static {
        $credentials =
            $this->credentialsArray();

        Arr::forget(
            $credentials,
            $key
        );

        $this->credentials =
            $credentials;

        return $this;
    }

    /**
     * Menampilkan credential tersamarkan pada panel.
     */
    public function maskedCredential(
        string $key,
        string $fallback = 'Belum diatur'
    ): string {
        $value =
            trim(
                (string) $this->credential(
                    $key,
                    ''
                )
            );

        if (
            $value
            ===
            ''
        ) {
            return $fallback;
        }

        $length =
            mb_strlen(
                $value
            );

        if (
            $length
            <=
            8
        ) {
            return str_repeat(
                '•',
                $length
            );
        }

        return mb_substr(
            $value,
            0,
            4
        )
        .str_repeat(
            '•',
            max(
                $length
                -
                8,
                4
            )
        )
        .mb_substr(
            $value,
            -4
        );
    }

    /*
    |--------------------------------------------------------------------------
    | OPTION HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil seluruh options.
     *
     * @return array<string, mixed>
     */
    public function optionsArray(): array
    {
        return is_array(
            $this->options
        )
            ? $this->options
            : [];
    }

    /**
     * Mengambil satu option.
     */
    public function option(
        string $key,
        mixed $default = null
    ): mixed {
        return data_get(
            $this->optionsArray(),
            $key,
            $default
        );
    }

    /**
     * Menyimpan satu option.
     */
    public function setOption(
        string $key,
        mixed $value
    ): static {
        $options =
            $this->optionsArray();

        data_set(
            $options,
            $key,
            $value
        );

        $this->options =
            $options;

        return $this;
    }

    /*
    |--------------------------------------------------------------------------
    | WEBHOOK SECRET HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil webhook secret terdekripsi.
     *
     * Jangan kirim hasil method ini ke frontend.
     */
    public function webhookSecret(): ?string
    {
        $secret =
            trim(
                (string) $this
                    ->webhook_secret
            );

        return $secret
            !==
            ''
                ? $secret
                : null;
    }

    /**
     * Apakah webhook secret tersedia?
     */
    public function hasWebhookSecret(): bool
    {
        return filled(
            $this->webhookSecret()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MIDTRANS HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil Midtrans Server Key.
     *
     * Server Key hanya boleh digunakan pada backend.
     */
    public function midtransServerKey(): ?string
    {
        if (
            ! $this->isMidtrans()
        ) {
            return null;
        }

        $serverKey =
            trim(
                (string) $this->credential(
                    'server_key',
                    ''
                )
            );

        return $serverKey
            !==
            ''
                ? $serverKey
                : null;
    }

    /**
     * Mengambil Midtrans Client Key.
     *
     * Client Key boleh dikirim ke Snap JS.
     */
    public function midtransClientKey(): ?string
    {
        if (
            ! $this->isMidtrans()
        ) {
            return null;
        }

        $clientKey =
            trim(
                (string) $this->credential(
                    'client_key',
                    ''
                )
            );

        return $clientKey
            !==
            ''
                ? $clientKey
                : null;
    }

    /**
     * Memeriksa kelengkapan key utama Midtrans.
     */
    public function hasCompleteMidtransCredentials(): bool
    {
        return $this->isMidtrans()
            &&
            filled(
                $this->midtransServerKey()
            )
            &&
            filled(
                $this->midtransClientKey()
            );
    }

    /**
     * URL API Midtrans sesuai environment.
     */
    public function midtransBaseUrl(): string
    {
        return $this->isSandbox()
            ? 'https://api.sandbox.midtrans.com'
            : 'https://api.midtrans.com';
    }

    /**
     * Endpoint REST Snap Midtrans sesuai environment.
     */
    public function midtransSnapTransactionUrl(): string
    {
        return $this->isSandbox()
            ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            : 'https://app.midtrans.com/snap/v1/transactions';
    }

    /**
     * URL library Snap JS sesuai environment.
     */
    public function midtransSnapScriptUrl(): ?string
    {
        if (
            ! $this->isMidtrans()
        ) {
            return null;
        }

        return $this->isSandbox()
            ? 'https://app.sandbox.midtrans.com/snap/snap.js'
            : 'https://app.midtrans.com/snap/snap.js';
    }

    /*
    |--------------------------------------------------------------------------
    | CONNECTION TEST HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah koneksi belum pernah diuji?
     */
    public function isUntested(): bool
    {
        return blank(
            $this->last_test_status
        )
        ||
        $this->last_test_status
        ===
        self::TEST_STATUS_UNTESTED;
    }

    /**
     * Apakah pengujian terakhir berhasil?
     */
    public function hasSuccessfulTest(): bool
    {
        return $this->last_test_status
            ===
            self::TEST_STATUS_SUCCESS;
    }

    /**
     * Apakah pengujian terakhir gagal?
     */
    public function hasFailedTest(): bool
    {
        return $this->last_test_status
            ===
            self::TEST_STATUS_FAILED;
    }

    /**
     * Menyimpan hasil tes koneksi.
     */
    public function markTestResult(
        bool $isSuccessful,
        string $message
    ): static {
        $this->forceFill([
            'last_tested_at' =>
                now(),

            'last_test_status' =>
                $isSuccessful
                    ? self::TEST_STATUS_SUCCESS
                    : self::TEST_STATUS_FAILED,

            'last_test_message' =>
                trim(
                    $message
                ),
        ])->save();

        return $this;
    }

    /**
     * Label hasil tes koneksi.
     */
    public function testStatusLabel(): string
    {
        return match (
            $this->last_test_status
        ) {
            self::TEST_STATUS_SUCCESS =>
                'Connection Success',

            self::TEST_STATUS_FAILED =>
                'Connection Failed',

            default =>
                'Not Tested Yet',
        };
    }

    /**
     * Class badge hasil tes koneksi.
     */
    public function testStatusClass(): string
    {
        return match (
            $this->last_test_status
        ) {
            self::TEST_STATUS_SUCCESS =>
                'border-green-500/20 bg-green-500/10 text-green-300',

            self::TEST_STATUS_FAILED =>
                'border-red-500/20 bg-red-500/10 text-red-300',

            default =>
                'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        };
    }
}
