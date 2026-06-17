<?php

namespace App\Services;

use App\Models\ApiIntegration;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class ApiIntegrationService
{
    /**
     * Cache hanya menyimpan ID integrasi aktif.
     *
     * Credential terdekripsi tidak pernah disimpan pada cache.
     */
    private const CACHE_PREFIX =
        'api-integrations.active-id.';

    /**
     * Cache ID aktif selama 10 menit.
     */
    private const CACHE_TTL_SECONDS =
        600;

    /*
    |--------------------------------------------------------------------------
    | ACTIVE INTEGRATION READERS
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil integrasi Midtrans aktif dan siap dipakai checkout.
     *
     * @throws ValidationException
     */
    public function getActiveMidtrans(): ApiIntegration
    {
        $integration = $this->getActiveIntegration(
            ApiIntegration::SERVICE_MIDTRANS
        );

        $this->ensureCompleteMidtransConfiguration(
            $integration
        );

        return $integration;
    }

    /**
     * Mengambil konfigurasi Midtrans untuk verifikasi webhook.
     *
     * Status aktif tidak diwajibkan karena invoice lama yang masih pending
     * tetap harus dapat menerima notifikasi setelah integrasi dinonaktifkan.
     *
     * @throws ValidationException
     */
    public function getMidtransForWebhook(): ApiIntegration
    {
        $integration = $this->findByService(
            ApiIntegration::SERVICE_MIDTRANS
        );

        if (! $integration) {
            throw ValidationException::withMessages([
                'integration' =>
                    'Konfigurasi Midtrans belum tersedia.',
            ]);
        }

        if (
            blank(
                $integration->midtransServerKey()
            )
        ) {
            throw ValidationException::withMessages([
                'server_key' =>
                    'Midtrans Server Key belum diatur melalui panel super admin.',
            ]);
        }

        return $integration;
    }

    /**
     * Mengambil integrasi Digiflazz aktif dan siap dipakai.
     *
     * @throws ValidationException
     */
    public function getActiveDigiflazz(): ApiIntegration
    {
        $integration = $this->getActiveIntegration(
            ApiIntegration::SERVICE_DIGIFLAZZ
        );

        $this->ensureCompleteDigiflazzConfiguration(
            $integration
        );

        return $integration;
    }

    /**
     * Mengambil integrasi aktif berdasarkan service.
     *
     * Cache hanya berisi primary key integrasi.
     *
     * @throws ValidationException
     */
    public function getActiveIntegration(
        string $service
    ): ApiIntegration {
        $service = $this->normalizeService(
            $service
        );

        $integrationId = Cache::remember(
            $this->cacheKey(
                $service
            ),
            self::CACHE_TTL_SECONDS,
            fn (): ?int => ApiIntegration::query()
                ->forService(
                    $service
                )
                ->active()
                ->value(
                    'id'
                )
        );

        if (! $integrationId) {
            throw ValidationException::withMessages([
                'integration' =>
                    'Integrasi '
                    .$this->serviceLabel(
                        $service
                    )
                    .' belum aktif. Buka panel Super Admin → API Integrations untuk mengaturnya.',
            ]);
        }

        $integration = ApiIntegration::query()
            ->whereKey(
                $integrationId
            )
            ->first();

        /**
         * Data dapat berubah setelah ID disimpan pada cache.
         *
         * Periksa ulang agar cache lama tidak membuat konfigurasi
         * nonaktif tetap digunakan.
         */
        if (
            ! $integration
            || ! $integration->isActive()
            || $integration->service !== $service
        ) {
            $this->forgetCache(
                $service
            );

            throw ValidationException::withMessages([
                'integration' =>
                    'Integrasi '
                    .$this->serviceLabel(
                        $service
                    )
                    .' belum aktif atau tidak ditemukan.',
            ]);
        }

        return $integration;
    }

    /**
     * Mengambil integrasi tanpa mewajibkan status aktif.
     *
     * Method ini dapat digunakan oleh:
     *
     * - panel super admin
     * - webhook invoice lama
     * - test connection
     */
    public function findByService(
        string $service
    ): ?ApiIntegration {
        return ApiIntegration::query()
            ->forService(
                $this->normalizeService(
                    $service
                )
            )
            ->first();
    }

    /**
     * Mengambil seluruh integrasi untuk panel super admin.
     *
     * @return Collection<int, ApiIntegration>
     */
    public function getAllForPanel(): Collection
    {
        return ApiIntegration::query()
            ->orderBy(
                'service'
            )
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | SAFE FRONTEND CONFIGURATION
    |--------------------------------------------------------------------------
    */

    /**
     * Menyiapkan konfigurasi Midtrans yang aman dikirim ke browser.
     *
     * Hanya Client Key yang dikirim.
     *
     * Server Key tidak pernah dikirim ke frontend.
     *
     * @return array{
     *     is_available: bool,
     *     environment: string|null,
     *     client_key: string|null,
     *     snap_script_url: string|null,
     *     error: string|null
     * }
     */
    public function getMidtransFrontendConfig(): array
    {
        try {
            $integration = $this->getActiveMidtrans();

            return [
                'is_available' =>
                    true,

                'environment' =>
                    $integration->environmentValue(),

                'client_key' =>
                    $integration->midtransClientKey(),

                'snap_script_url' =>
                    $integration->midtransSnapScriptUrl(),

                'error' =>
                    null,
            ];
        } catch (Throwable) {
            /**
             * Jangan kirim detail konfigurasi sensitif ke browser.
             *
             * Homepage dan katalog game tetap dapat dibuka walaupun
             * Midtrans belum dikonfigurasi.
             */
            return [
                'is_available' =>
                    false,

                'environment' =>
                    null,

                'client_key' =>
                    null,

                'snap_script_url' =>
                    null,

                'error' =>
                    'Payment gateway Midtrans belum tersedia. Hubungi administrator.',
            ];
        }
    }

    /**
     * Ringkasan aman untuk panel super admin.
     *
     * Credential asli tidak pernah dikirim ke browser.
     *
     * @return array<string, mixed>
     */
    public function getPanelSummary(
        ApiIntegration $integration
    ): array {
        return [
            'id' =>
                $integration->id,

            'service' =>
                $integration->service,

            'label' =>
                $integration->label,

            'is_active' =>
                $integration->isActive(),

            'is_sandbox' =>
                $integration->isSandbox(),

            'environment' =>
                $integration->environmentValue(),

            'environment_label' =>
                $integration->environmentLabel(),

            'environment_class' =>
                $integration->environmentClass(),

            'last_tested_at' =>
                $integration->last_tested_at?->format(
                    'd M Y, H:i'
                ),

            'last_test_status' =>
                $integration->last_test_status,

            'last_test_status_label' =>
                $integration->testStatusLabel(),

            'last_test_status_class' =>
                $integration->testStatusClass(),

            'last_test_message' =>
                $integration->last_test_message,

            /**
             * Hanya status konfigurasi dan nilai tersamarkan.
             */
            'credentials' =>
                $this->safeCredentialSummary(
                    $integration
                ),

            /**
             * Options tidak menyimpan API key.
             */
            'options' =>
                $integration->optionsArray(),

            'has_webhook_secret' =>
                $integration->hasWebhookSecret(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PANEL WRITE METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Menyimpan konfigurasi panel super admin.
     *
     * Input credential kosong mempertahankan nilai lama.
     *
     * Contoh:
     *
     * Super admin hanya mengubah Sandbox menjadi Production.
     *
     * Server Key dan Client Key lama tetap dipertahankan selama input
     * credential pada form dikosongkan.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function updateFromPanel(
        ApiIntegration $integration,
        array $payload
    ): ApiIntegration {
        $service = $this->normalizeService(
            $integration->service
        );

        $updatedIntegration = DB::transaction(
            function () use (
                $integration,
                $payload,
                $service
            ): ApiIntegration {
                /** @var ApiIntegration $lockedIntegration */
                $lockedIntegration = ApiIntegration::query()
                    ->whereKey(
                        $integration->getKey()
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | STORE OLD CONFIGURATION
                |--------------------------------------------------------------------------
                |
                | Digunakan untuk menentukan apakah hasil test connection
                | lama harus direset.
                |
                */

                $oldCredentials =
                    $lockedIntegration->credentialsArray();

                $oldOptions =
                    $lockedIntegration->optionsArray();

                $oldIsSandbox =
                    $lockedIntegration->isSandbox();

                $oldWebhookSecret =
                    $lockedIntegration->webhookSecret();

                /*
                |--------------------------------------------------------------------------
                | MERGE CONFIGURATION
                |--------------------------------------------------------------------------
                */

                $credentials = $this->mergeCredentials(
                    integration:
                        $lockedIntegration,

                    payload:
                        $payload,
                );

                $options = $this->mergeOptions(
                    integration:
                        $lockedIntegration,

                    payload:
                        $payload,
                );

                $webhookSecret = $this->mergeWebhookSecret(
                    integration:
                        $lockedIntegration,

                    payload:
                        $payload,
                );

                $label = trim(
                    (string) (
                        $payload['label']
                        ?? $lockedIntegration->label
                    )
                );

                if ($label === '') {
                    $label = $lockedIntegration->defaultLabel();
                }

                /**
                 * Sandbox hanya relevan untuk Midtrans.
                 *
                 * Digiflazz memakai production API.
                 */
                $isSandbox = $service === ApiIntegration::SERVICE_MIDTRANS
                    ? $this->normalizeBoolean(
                        $payload['is_sandbox']
                        ?? $lockedIntegration->is_sandbox
                    )
                    : false;

                $isActive = $this->normalizeBoolean(
                    $payload['is_active']
                    ?? false
                );

                $lockedIntegration->forceFill([
                    'label' =>
                        $label,

                    'credentials' =>
                        $credentials,

                    'webhook_secret' =>
                        $webhookSecret,

                    'options' =>
                        $options,

                    'is_sandbox' =>
                        $isSandbox,

                    'is_active' =>
                        $isActive,
                ]);

                /*
                |--------------------------------------------------------------------------
                | VALIDATE BEFORE ACTIVATION
                |--------------------------------------------------------------------------
                */

                if ($isActive) {
                    $this->ensureReadyForActivation(
                        $lockedIntegration
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | RESET CONNECTION TEST IF CONFIGURATION CHANGED
                |--------------------------------------------------------------------------
                */

                $configurationChanged =
                    $oldCredentials !== $credentials
                    || $oldOptions !== $options
                    || $oldIsSandbox !== $isSandbox
                    || $oldWebhookSecret !== $webhookSecret;

                if ($configurationChanged) {
                    $lockedIntegration->forceFill([
                        'last_tested_at' =>
                            null,

                        'last_test_status' =>
                            ApiIntegration::TEST_STATUS_UNTESTED,

                        'last_test_message' =>
                            'Konfigurasi berubah. Jalankan test connection kembali.',
                    ]);
                }

                $lockedIntegration->save();

                return $lockedIntegration->refresh();
            }
        );

        /**
         * Cache dibersihkan setelah transaksi database berhasil.
         */
        $this->forgetCache(
            $service
        );

        return $updatedIntegration;
    }

    /**
     * Alias agar penamaan method tetap mudah dibaca pada controller.
     *
     * @param array<string, mixed> $payload
     *
     * @throws Throwable
     */
    public function saveFromPanel(
        ApiIntegration $integration,
        array $payload
    ): ApiIntegration {
        return $this->updateFromPanel(
            integration:
                $integration,

            payload:
                $payload,
        );
    }

    /**
     * Menonaktifkan integrasi tanpa menghapus credential.
     *
     * @throws Throwable
     */
    public function deactivate(
        ApiIntegration $integration
    ): ApiIntegration {
        $updatedIntegration = DB::transaction(
            function () use (
                $integration
            ): ApiIntegration {
                /** @var ApiIntegration $lockedIntegration */
                $lockedIntegration = ApiIntegration::query()
                    ->whereKey(
                        $integration->getKey()
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedIntegration->forceFill([
                    'is_active' =>
                        false,
                ])->save();

                return $lockedIntegration->refresh();
            }
        );

        $this->forgetCache(
            $updatedIntegration->service
        );

        return $updatedIntegration;
    }

    /**
     * Membuat ulang webhook secret Digiflazz.
     *
     * Secret dikembalikan agar controller dapat menampilkannya satu kali
     * melalui flash session.
     *
     * @throws Throwable
     */
    public function regenerateDigiflazzWebhookSecret(
        ApiIntegration $integration
    ): string {
        if (! $integration->isDigiflazz()) {
            throw ValidationException::withMessages([
                'integration' =>
                    'Webhook secret hanya tersedia untuk Digiflazz.',
            ]);
        }

        $secret = Str::random(
            64
        );

        DB::transaction(
            function () use (
                $integration,
                $secret
            ): void {
                /** @var ApiIntegration $lockedIntegration */
                $lockedIntegration = ApiIntegration::query()
                    ->whereKey(
                        $integration->getKey()
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedIntegration->forceFill([
                    'webhook_secret' =>
                        $secret,

                    'last_tested_at' =>
                        null,

                    'last_test_status' =>
                        ApiIntegration::TEST_STATUS_UNTESTED,

                    'last_test_message' =>
                        'Webhook secret berubah. Jalankan test connection kembali.',
                ])->save();
            }
        );

        $this->forgetCache(
            ApiIntegration::SERVICE_DIGIFLAZZ
        );

        return $secret;
    }

    /**
     * Menyimpan hasil test connection.
     */
    public function saveTestResult(
        ApiIntegration $integration,
        bool $isSuccessful,
        string $message
    ): ApiIntegration {
        $integration->markTestResult(
            isSuccessful:
                $isSuccessful,

            message:
                $message,
        );

        $this->forgetCache(
            $integration->service
        );

        return $integration->refresh();
    }

    /**
     * Memastikan credential tersedia sebelum test connection dijalankan.
     *
     * @throws ValidationException
     */
    public function ensureReadyForConnectionTest(
        ApiIntegration $integration
    ): void {
        match ($integration->service) {
            ApiIntegration::SERVICE_MIDTRANS =>
                $this->ensureMidtransCredentials(
                    $integration
                ),

            ApiIntegration::SERVICE_DIGIFLAZZ =>
                $this->ensureCompleteDigiflazzConfiguration(
                    $integration
                ),

            default =>
                throw ValidationException::withMessages([
                    'integration' =>
                        'Jenis integrasi API belum didukung.',
                ]),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | CACHE MANAGEMENT
    |--------------------------------------------------------------------------
    */

    /**
     * Menghapus cache ID aktif satu provider.
     */
    public function forgetCache(
        string $service
    ): void {
        Cache::forget(
            $this->cacheKey(
                $this->normalizeService(
                    $service
                )
            )
        );
    }

    /**
     * Menghapus cache seluruh provider.
     */
    public function forgetAllCaches(): void
    {
        foreach (
            ApiIntegration::AVAILABLE_SERVICES
            as $service
        ) {
            $this->forgetCache(
                $service
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVATION VALIDATION
    |--------------------------------------------------------------------------
    */

    /**
     * Memastikan provider siap diaktifkan.
     *
     * @throws ValidationException
     */
    private function ensureReadyForActivation(
        ApiIntegration $integration
    ): void {
        match ($integration->service) {
            ApiIntegration::SERVICE_MIDTRANS =>
                $this->ensureCompleteMidtransConfiguration(
                    $integration
                ),

            ApiIntegration::SERVICE_DIGIFLAZZ =>
                $this->ensureCompleteDigiflazzConfiguration(
                    $integration
                ),

            default =>
                throw ValidationException::withMessages([
                    'integration' =>
                        'Jenis integrasi API belum didukung.',
                ]),
        };
    }

    /**
     * Memastikan credential utama Midtrans tersedia.
     *
     * @throws ValidationException
     */
    private function ensureMidtransCredentials(
        ApiIntegration $integration
    ): void {
        if (! $integration->isMidtrans()) {
            throw ValidationException::withMessages([
                'integration' =>
                    'Integrasi yang dipilih bukan Midtrans.',
            ]);
        }

        $errors = [];

        if (
            blank(
                $integration->midtransServerKey()
            )
        ) {
            $errors['credentials.server_key'] =
                'Midtrans Server Key belum diatur melalui panel super admin.';
        }

        if (
            blank(
                $integration->midtransClientKey()
            )
        ) {
            $errors['credentials.client_key'] =
                'Midtrans Client Key belum diatur melalui panel super admin.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(
                $errors
            );
        }
    }

    /**
     * Memastikan Midtrans siap digunakan oleh checkout dan Snap JS.
     *
     * @throws ValidationException
     */
    private function ensureCompleteMidtransConfiguration(
        ApiIntegration $integration
    ): void {
        $this->ensureMidtransCredentials(
            $integration
        );

        if (
            ! $this->normalizeBoolean(
                $integration->option(
                    'snap_enabled',
                    true
                )
            )
        ) {
            throw ValidationException::withMessages([
                'options.snap_enabled' =>
                    'Snap Midtrans sedang dinonaktifkan melalui panel super admin.',
            ]);
        }
    }

    /**
     * Memastikan Digiflazz siap digunakan.
     *
     * @throws ValidationException
     */
    private function ensureCompleteDigiflazzConfiguration(
        ApiIntegration $integration
    ): void {
        if (! $integration->isDigiflazz()) {
            throw ValidationException::withMessages([
                'integration' =>
                    'Integrasi yang dipilih bukan Digiflazz.',
            ]);
        }

        $errors = [];

        if (
            blank(
                $integration->credential(
                    'username'
                )
            )
        ) {
            $errors['credentials.username'] =
                'Username Digiflazz belum diatur melalui panel super admin.';
        }

        if (
            blank(
                $integration->credential(
                    'api_key'
                )
            )
        ) {
            $errors['credentials.api_key'] =
                'API Key Digiflazz belum diatur melalui panel super admin.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(
                $errors
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CREDENTIAL MERGING
    |--------------------------------------------------------------------------
    */

    /**
     * Menggabungkan credential lama dan input baru.
     *
     * Input kosong mempertahankan credential lama.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function mergeCredentials(
        ApiIntegration $integration,
        array $payload
    ): array {
        $credentials =
            $integration->credentialsArray();

        $newCredentials =
            $payload['credentials']
            ?? [];

        if (! is_array($newCredentials)) {
            $newCredentials = [];
        }

        $allowedKeys = $this->allowedCredentialKeys(
            $integration->service
        );

        foreach (
            $allowedKeys
            as $key
        ) {
            if (
                ! array_key_exists(
                    $key,
                    $newCredentials
                )
            ) {
                continue;
            }

            $value = trim(
                (string) $newCredentials[
                    $key
                ]
            );

            /**
             * Input kosong tidak menghapus credential lama.
             */
            if ($value === '') {
                continue;
            }

            data_set(
                $credentials,
                $key,
                $value
            );
        }

        /*
        |--------------------------------------------------------------------------
        | EXPLICIT CREDENTIAL DELETION
        |--------------------------------------------------------------------------
        |
        | Field ini dapat digunakan pada tahap UI berikutnya apabila
        | super admin benar-benar ingin menghapus API key lama.
        |
        */

        $clearCredentials =
            $payload['clear_credentials']
            ?? [];

        if (
            is_array(
                $clearCredentials
            )
        ) {
            foreach (
                $clearCredentials
                as $key
            ) {
                $key = trim(
                    (string) $key
                );

                if (
                    in_array(
                        $key,
                        $allowedKeys,
                        true
                    )
                ) {
                    Arr::forget(
                        $credentials,
                        $key
                    );
                }
            }
        }

        return Arr::only(
            $credentials,
            $allowedKeys
        );
    }

    /**
     * Credential yang boleh diperbarui melalui panel.
     *
     * @return array<int, string>
     */
    private function allowedCredentialKeys(
        string $service
    ): array {
        return match ($service) {
            ApiIntegration::SERVICE_MIDTRANS => [
                'server_key',
                'client_key',
            ],

            ApiIntegration::SERVICE_DIGIFLAZZ => [
                'username',
                'api_key',
            ],

            default =>
                [],
        };
    }

    /*
    |--------------------------------------------------------------------------
    | OPTION MERGING
    |--------------------------------------------------------------------------
    */

    /**
     * Menggabungkan options lama dan input baru.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function mergeOptions(
        ApiIntegration $integration,
        array $payload
    ): array {
        $options = array_merge(
            $this->defaultOptions(
                $integration->service
            ),
            $integration->optionsArray()
        );

        $newOptions =
            $payload['options']
            ?? [];

        if (! is_array($newOptions)) {
            $newOptions = [];
        }

        foreach (
            $this->allowedOptionKeys(
                $integration->service
            )
            as $key
        ) {
            if (
                ! array_key_exists(
                    $key,
                    $newOptions
                )
            ) {
                continue;
            }

            $options[$key] = $this->normalizeOptionValue(
                key:
                    $key,

                value:
                    $newOptions[$key],
            );
        }

        /**
         * Auto sync hanya relevan untuk Digiflazz.
         */
        if (! $integration->isDigiflazz()) {
            $options['auto_sync'] =
                false;

            $options['sync_interval_minutes'] =
                60;
        }

        return Arr::only(
            $options,
            $this->allowedOptionKeys(
                $integration->service
            )
        );
    }

    /**
     * Option yang boleh disimpan berdasarkan provider.
     *
     * @return array<int, string>
     */
    private function allowedOptionKeys(
        string $service
    ): array {
        return match ($service) {
            ApiIntegration::SERVICE_MIDTRANS => [
                'timeout_seconds',
                'snap_enabled',
                'auto_sync',
                'sync_interval_minutes',
            ],

            ApiIntegration::SERVICE_DIGIFLAZZ => [
                'timeout_seconds',
                'auto_sync',
                'sync_interval_minutes',
                'product_sync_enabled',
                'transaction_enabled',
            ],

            default =>
                [],
        };
    }

    /**
     * Nilai option default setiap provider.
     *
     * @return array<string, mixed>
     */
    private function defaultOptions(
        string $service
    ): array {
        return match ($service) {
            ApiIntegration::SERVICE_MIDTRANS => [
                'timeout_seconds' =>
                    20,

                /**
                 * Default true agar seed lama tetap kompatibel.
                 */
                'snap_enabled' =>
                    true,

                'auto_sync' =>
                    false,

                'sync_interval_minutes' =>
                    60,
            ],

            ApiIntegration::SERVICE_DIGIFLAZZ => [
                'timeout_seconds' =>
                    30,

                'auto_sync' =>
                    false,

                'sync_interval_minutes' =>
                    60,

                'product_sync_enabled' =>
                    true,

                'transaction_enabled' =>
                    true,
            ],

            default =>
                [],
        };
    }

    /**
     * Menormalkan option sesuai jenisnya.
     */
    private function normalizeOptionValue(
        string $key,
        mixed $value
    ): mixed {
        return match ($key) {
            'timeout_seconds' =>
                $this->normalizeInteger(
                    value:
                        $value,

                    default:
                        20,

                    minimum:
                        5,

                    maximum:
                        120,
                ),

            'sync_interval_minutes' =>
                $this->normalizeSyncInterval(
                    $value
                ),

            'snap_enabled',
            'auto_sync',
            'product_sync_enabled',
            'transaction_enabled' =>
                $this->normalizeBoolean(
                    $value
                ),

            default =>
                $value,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | WEBHOOK SECRET
    |--------------------------------------------------------------------------
    */

    /**
     * Mempertahankan webhook secret lama ketika input kosong.
     *
     * @param array<string, mixed> $payload
     */
    private function mergeWebhookSecret(
        ApiIntegration $integration,
        array $payload
    ): ?string {
        if (
            $this->normalizeBoolean(
                $payload['clear_webhook_secret']
                ?? false
            )
        ) {
            return null;
        }

        $newSecret = trim(
            (string) (
                $payload['webhook_secret']
                ?? ''
            )
        );

        return $newSecret !== ''
            ? $newSecret
            : $integration->webhookSecret();
    }

    /*
    |--------------------------------------------------------------------------
    | SAFE PANEL DATA
    |--------------------------------------------------------------------------
    */

    /**
     * Ringkasan credential tanpa membocorkan nilai asli.
     *
     * @return array<string, array{configured: bool, masked: string}>
     */
    private function safeCredentialSummary(
        ApiIntegration $integration
    ): array {
        return collect(
            $this->allowedCredentialKeys(
                $integration->service
            )
        )
            ->mapWithKeys(
                fn (
                    string $key
                ): array => [
                    $key => [
                        'configured' =>
                            $integration->hasCredential(
                                $key
                            ),

                        'masked' =>
                            $integration->maskedCredential(
                                $key
                            ),
                    ],
                ]
            )
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALIZATION HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Menormalkan nama service.
     *
     * @throws ValidationException
     */
    private function normalizeService(
        string $service
    ): string {
        $service = Str::lower(
            trim(
                $service
            )
        );

        if (
            ! in_array(
                $service,
                ApiIntegration::AVAILABLE_SERVICES,
                true
            )
        ) {
            throw ValidationException::withMessages([
                'integration' =>
                    'Integrasi API '
                    .$service
                    .' belum didukung.',
            ]);
        }

        return $service;
    }

    /**
     * Mengubah input checkbox dan select menjadi boolean.
     */
    private function normalizeBoolean(
        mixed $value
    ): bool {
        return filter_var(
            $value,
            FILTER_VALIDATE_BOOLEAN
        );
    }

    /**
     * Menormalkan integer dalam batas tertentu.
     */
    private function normalizeInteger(
        mixed $value,
        int $default,
        int $minimum,
        int $maximum
    ): int {
        $integer = filter_var(
            $value,
            FILTER_VALIDATE_INT
        );

        if ($integer === false) {
            return $default;
        }

        return max(
            $minimum,
            min(
                $maximum,
                $integer
            )
        );
    }

    /**
     * Menormalkan interval sinkronisasi Digiflazz.
     */
    private function normalizeSyncInterval(
        mixed $value
    ): int {
        $allowedIntervals = [
            15,
            30,
            60,
            120,
            360,
            720,
            1440,
        ];

        $interval = (int) $value;

        return in_array(
            $interval,
            $allowedIntervals,
            true
        )
            ? $interval
            : 60;
    }

    /**
     * Membuat cache key ID integrasi aktif.
     */
    private function cacheKey(
        string $service
    ): string {
        return self::CACHE_PREFIX
            .$service;
    }

    /**
     * Label provider untuk pesan error.
     */
    private function serviceLabel(
        string $service
    ): string {
        return match ($service) {
            ApiIntegration::SERVICE_MIDTRANS =>
                'Midtrans',

            ApiIntegration::SERVICE_DIGIFLAZZ =>
                'Digiflazz',

            default =>
                Str::headline(
                    $service
                ),
        };
    }
}
