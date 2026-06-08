<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\UpdateApiIntegrationRequest;
use App\Models\ApiIntegration;
use App\Services\ApiIntegrationTestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ApiIntegrationController extends Controller
{
    /**
     * Menampilkan halaman integrasi API.
     */
    public function index(): View
    {
        $integrations = ApiIntegration::query()
            ->orderBy('service')
            ->get();

        /**
         * Data untuk Alpine.js.
         *
         * Credential asli tidak pernah dikirim kembali ke browser.
         * Browser hanya menerima informasi apakah credential sudah ada.
         */
        $integrationData = $integrations
            ->mapWithKeys(
                function (ApiIntegration $integration): array {
                    return [
                        $integration->id => [
                            'id' => $integration->id,

                            'action' => route(
                                'superadmin.integrations.update',
                                $integration
                            ),

                            'service' => $integration->service,
                            'label' => $integration->label,
                            'is_active' => $integration->is_active
                                ? '1'
                                : '0',

                            'is_sandbox' => $integration->is_sandbox
                                ? '1'
                                : '0',

                            'options' => [
                                'timeout_seconds' => (int) (
                                    $integration->options['timeout_seconds']
                                    ?? 20
                                ),

                                'auto_sync' => (bool) (
                                    $integration->options['auto_sync']
                                    ?? false
                                ),

                                'sync_interval_minutes' => (int) (
                                    $integration->options['sync_interval_minutes']
                                    ?? 60
                                ),
                            ],

                            'credentials' => [
                                'has_server_key' => $integration
                                    ->hasCredential(
                                        'server_key'
                                    ),

                                'has_client_key' => $integration
                                    ->hasCredential(
                                        'client_key'
                                    ),

                                'has_username' => $integration
                                    ->hasCredential(
                                        'username'
                                    ),

                                'has_api_key' => $integration
                                    ->hasCredential(
                                        'api_key'
                                    ),
                            ],
                        ],
                    ];
                }
            )
            ->all();

        return view('pages.superadmin.integrations.index', [
            'title' => 'API Integrations - IBAYSTORE',
            'integrations' => $integrations,
            'integrationData' => $integrationData,
        ]);
    }

    /**
     * Memperbarui konfigurasi integrasi API.
     */
    public function update(
        UpdateApiIntegrationRequest $request,
        ApiIntegration $integration
    ): RedirectResponse {
        $validated = $request->validated();

        $credentials = $this->mergeCredentials(
            oldCredentials: $integration->credentials ?? [],
            newCredentials: $validated['credentials'] ?? [],
        );

        /**
         * Integrasi aktif wajib memiliki credential lengkap.
         */
        if ($validated['is_active']) {
            $this->validateRequiredCredentials(
                integration: $integration,
                credentials: $credentials,
            );
        }

        $options = $validated['options'];

        /**
         * Auto sync hanya relevan untuk Digiflazz.
         */
        if (
            $integration->service
            !== ApiIntegration::SERVICE_DIGIFLAZZ
        ) {
            $options['auto_sync'] = false;
            $options['sync_interval_minutes'] = 60;
        }

        /**
         * Sandbox hanya relevan untuk Midtrans.
         */
        $isSandbox = $integration->service
            === ApiIntegration::SERVICE_MIDTRANS
                ? $validated['is_sandbox']
                : false;

        $integration->update([
            'label' => $validated['label'],
            'credentials' => $credentials,
            'options' => $options,
            'is_sandbox' => $isSandbox,
            'is_active' => $validated['is_active'],

            /**
             * Reset status test karena konfigurasi baru belum diuji.
             */
            'last_tested_at' => null,
            'last_test_status' => null,
            'last_test_message' => null,
        ]);

        return back()->with(
            'success',
            'Konfigurasi '
            .$integration->label
            .' berhasil diperbarui.'
        );
    }

    /**
     * Menjalankan test connection.
     */
    public function test(
        ApiIntegration $integration,
        ApiIntegrationTestService $testService
    ): RedirectResponse {
        $this->validateRequiredCredentials(
            integration: $integration,
            credentials: $integration->credentials ?? [],
        );

        $result = $testService->test(
            $integration
        );

        $integration->update([
            'last_tested_at' => now(),

            'last_test_status' => $result['success']
                ? ApiIntegration::TEST_SUCCESS
                : ApiIntegration::TEST_FAILED,

            'last_test_message' => $result['message'],
        ]);

        if (! $result['success']) {
            return back()->with(
                'error',
                $result['message']
            );
        }

        return back()->with(
            'success',
            $result['message']
        );
    }

    /**
     * Membuat ulang webhook secret Digiflazz.
     *
     * Secret hanya ditampilkan satu kali melalui flash session.
     */
    public function regenerateWebhookSecret(
        ApiIntegration $integration
    ): RedirectResponse {
        abort_unless(
            $integration->service
                === ApiIntegration::SERVICE_DIGIFLAZZ,
            404
        );

        $secret = Str::random(
            64
        );

        $integration->update([
            'webhook_secret' => $secret,
        ]);

        return back()
            ->with(
                'success',
                'Webhook secret Digiflazz berhasil dibuat ulang.'
            )
            ->with(
                'generated_webhook_secret',
                $secret
            );
    }

    /**
     * Mempertahankan credential lama apabila input edit dikosongkan.
     *
     * @param array<string, mixed> $oldCredentials
     * @param array<string, mixed> $newCredentials
     *
     * @return array<string, string>
     */
    private function mergeCredentials(
        array $oldCredentials,
        array $newCredentials
    ): array {
        $result = $oldCredentials;

        foreach ($newCredentials as $key => $value) {
            if (! is_string($value)) {
                continue;
            }

            $value = trim(
                $value
            );

            if ($value === '') {
                continue;
            }

            $result[$key] = $value;
        }

        return Arr::only(
            $result,
            [
                'server_key',
                'client_key',
                'username',
                'api_key',
            ]
        );
    }

    /**
     * Memastikan credential wajib tersedia.
     *
     * @param array<string, mixed> $credentials
     *
     * @throws ValidationException
     */
    private function validateRequiredCredentials(
        ApiIntegration $integration,
        array $credentials
    ): void {
        if (
            $integration->service
            === ApiIntegration::SERVICE_MIDTRANS
        ) {
            $errors = [];

            if (blank($credentials['server_key'] ?? null)) {
                $errors['credentials.server_key'] =
                    'Midtrans Server Key wajib diisi.';
            }

            if (blank($credentials['client_key'] ?? null)) {
                $errors['credentials.client_key'] =
                    'Midtrans Client Key wajib diisi.';
            }

            if ($errors !== []) {
                throw ValidationException::withMessages(
                    $errors
                );
            }

            return;
        }

        if (
            $integration->service
            === ApiIntegration::SERVICE_DIGIFLAZZ
        ) {
            $errors = [];

            if (blank($credentials['username'] ?? null)) {
                $errors['credentials.username'] =
                    'Username Digiflazz wajib diisi.';
            }

            if (blank($credentials['api_key'] ?? null)) {
                $errors['credentials.api_key'] =
                    'API Key Digiflazz wajib diisi.';
            }

            if ($errors !== []) {
                throw ValidationException::withMessages(
                    $errors
                );
            }
        }
    }
}
