<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ApiIntegration;
use App\Services\ApiIntegrationService;
use Illuminate\Http\Client\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ApiIntegrationController extends Controller
{
    /**
     * Service pusat integrasi API.
     */
    public function __construct(
        private readonly ApiIntegrationService $apiIntegrationService,
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan halaman API Integrations pada panel super admin.
     *
     * Credential asli tidak pernah dikirim ke Blade.
     *
     * Blade hanya menerima:
     *
     * - status konfigurasi
     * - credential tersamarkan
     * - environment
     * - options aman
     * - hasil tes koneksi terakhir
     */
    public function index(): View
    {
        /**
         * Membuat row default jika database masih kosong.
         *
         * Dengan demikian halaman panel tetap dapat digunakan meskipun
         * seeder belum pernah dijalankan pada instalasi baru.
         */
        $this->ensureDefaultIntegrationsExist();

        $integrations = $this
            ->apiIntegrationService
            ->getAllForPanel();

        $integrationSummaries = $integrations
            ->mapWithKeys(
                fn (
                    ApiIntegration $integration
                ): array => [
                    $integration->service =>
                        $this
                            ->apiIntegrationService
                            ->getPanelSummary(
                                $integration
                            ),
                ]
            )
            ->all();

        return view(
            'pages.superadmin.api-settings.index',
            [
                'title' =>
                    'API Integrations - IBAYSTORE',

                /**
                 * Model hanya digunakan untuk kebutuhan backend Blade.
                 *
                 * Credential tetap tersembunyi karena model memakai:
                 *
                 * protected $hidden = [
                 *     'credentials',
                 *     'webhook_secret',
                 * ];
                 */
                'integrations' =>
                    $integrations,

                /**
                 * Array aman untuk Alpine.js.
                 */
                'integrationSummaries' =>
                    $integrationSummaries,

                'midtrans' =>
                    $integrations
                        ->firstWhere(
                            'service',
                            ApiIntegration::SERVICE_MIDTRANS
                        ),

                'digiflazz' =>
                    $integrations
                        ->firstWhere(
                            'service',
                            ApiIntegration::SERVICE_DIGIFLAZZ
                        ),

                /**
                 * Konfigurasi aman untuk preview status Snap JS.
                 *
                 * Server Key tidak ikut dikirim.
                 */
                'midtransFrontendConfig' =>
                    $this
                        ->apiIntegrationService
                        ->getMidtransFrontendConfig(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    /**
     * Memperbarui konfigurasi integrasi API.
     *
     * Input credential kosong tidak menghapus key lama.
     *
     * Contoh:
     *
     * - super admin mengganti sandbox menjadi production
     * - field Server Key dan Client Key dibiarkan kosong
     * - key lama tetap dipertahankan
     */
    public function update(
        Request $request,
        ApiIntegration $integration
    ): RedirectResponse {
        $payload = $request->validate(
            $this->validationRules(
                $integration
            ),
            $this->validationMessages()
        );

        /**
         * Checkbox HTML yang tidak dicentang tidak ikut terkirim.
         *
         * Karena itu nilainya perlu dinormalisasi secara eksplisit.
         */
        $payload = $this->normalizePanelPayload(
            request:
                $request,

            integration:
                $integration,

            payload:
                $payload,
        );

        try {
            $this
                ->apiIntegrationService
                ->saveFromPanel(
                    integration:
                        $integration,

                    payload:
                        $payload,
                );

            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'success',
                    'Konfigurasi '
                    .$integration->label
                    .' berhasil diperbarui.'
                );
        } catch (
            ValidationException $exception
        ) {
            throw $exception;
        } catch (
            Throwable $exception
        ) {
            report(
                $exception
            );

            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'error',
                    'Konfigurasi belum dapat disimpan. Periksa log aplikasi untuk melihat detail error.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TEST CONNECTION
    |--------------------------------------------------------------------------
    */

    /**
     * Menguji koneksi API provider.
     *
     * Midtrans:
     *
     * - memakai Basic Auth
     * - username = Server Key
     * - password = kosong
     * - request status transaksi dummy
     *
     * Digiflazz:
     *
     * - memakai endpoint cek-saldo
     * - signature md5(username + apiKey + "depo")
     */
    public function test(
        ApiIntegration $integration
    ): RedirectResponse {
        try {
            $this
                ->apiIntegrationService
                ->ensureReadyForConnectionTest(
                    $integration
                );

            $message = match (
                $integration->service
            ) {
                ApiIntegration::SERVICE_MIDTRANS =>
                    $this->testMidtransConnection(
                        $integration
                    ),

                ApiIntegration::SERVICE_DIGIFLAZZ =>
                    $this->testDigiflazzConnection(
                        $integration
                    ),

                default =>
                    throw ValidationException::withMessages([
                        'integration' =>
                            'Jenis integrasi belum mendukung test connection.',
                    ]),
            };

            $this
                ->apiIntegrationService
                ->saveTestResult(
                    integration:
                        $integration,

                    isSuccessful:
                        true,

                    message:
                        $message,
                );

            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'success',
                    $message
                );
        } catch (
            ValidationException $exception
        ) {
            $message = $this->firstValidationError(
                $exception
            );

            $this->saveFailedTestSafely(
                integration:
                    $integration,

                message:
                    $message,
            );

            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'error',
                    $message
                );
        } catch (
            Throwable $exception
        ) {
            report(
                $exception
            );

            $message =
                'Test connection '
                .$integration->label
                .' gagal dijalankan. Periksa koneksi internet server dan log aplikasi.';

            $this->saveFailedTestSafely(
                integration:
                    $integration,

                message:
                    $message,
            );

            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'error',
                    $message
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | REGENERATE WEBHOOK SECRET
    |--------------------------------------------------------------------------
    */

    /**
     * Membuat ulang webhook secret Digiflazz.
     *
     * Secret baru hanya ditampilkan satu kali melalui session flash.
     *
     * Midtrans tidak memakai tombol ini karena Midtrans webhook
     * diverifikasi menggunakan signature_key berbasis Server Key.
     */
    public function regenerateWebhookSecret(
        ApiIntegration $integration
    ): RedirectResponse {
        try {
            $secret = $this
                ->apiIntegrationService
                ->regenerateDigiflazzWebhookSecret(
                    $integration
                );

            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'success',
                    'Webhook secret Digiflazz berhasil dibuat ulang. Salin secret baru sekarang karena hanya ditampilkan satu kali.'
                )
                ->with(
                    'generated_webhook_secret',
                    $secret
                );
        } catch (
            ValidationException $exception
        ) {
            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'error',
                    $this->firstValidationError(
                        $exception
                    )
                );
        } catch (
            Throwable $exception
        ) {
            report(
                $exception
            );

            return redirect()
                ->route(
                    'superadmin.integrations.index'
                )
                ->with(
                    'error',
                    'Webhook secret belum dapat dibuat ulang. Periksa log aplikasi.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MIDTRANS CONNECTION TEST
    |--------------------------------------------------------------------------
    */

    /**
     * Menguji credential Midtrans.
     *
     * Midtrans menyediakan endpoint Get Transaction Status.
     * Endpoint tersebut membutuhkan order_id.
     *
     * Untuk test connection, kirim order ID dummy yang hampir pasti tidak
     * tersedia. Respons 404 tetap dianggap berhasil karena server Midtrans
     * sudah menerima credential dan hanya menyatakan transaksi tidak ada.
     *
     * Respons 401 atau 403 berarti credential atau environment tidak sesuai.
     *
     * @throws ValidationException
     */
    private function testMidtransConnection(
        ApiIntegration $integration
    ): string {
        $serverKey = trim(
            (string) $integration->midtransServerKey()
        );

        if ($serverKey === '') {
            throw ValidationException::withMessages([
                'credentials.server_key' =>
                    'Midtrans Server Key belum diatur.',
            ]);
        }

        $dummyOrderId =
            'IBAYSTORE-CONNECTION-TEST-'
            .Str::upper(
                Str::random(
                    12
                )
            );

        $url =
            rtrim(
                $integration->midtransBaseUrl(),
                '/'
            )
            .'/v2/'
            .rawurlencode(
                $dummyOrderId
            )
            .'/status';

        $response = Http::acceptJson()
            ->withBasicAuth(
                $serverKey,
                ''
            )
            ->timeout(
                $this->timeoutSeconds(
                    $integration
                )
            )
            ->get(
                $url
            );

        /**
         * Status 401 dan 403 menunjukkan credential tidak diterima.
         */
        if (
            in_array(
                $response->status(),
                [
                    401,
                    403,
                ],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'credentials.server_key' =>
                    'Koneksi Midtrans ditolak. Periksa Server Key dan pastikan environment sandbox atau production sudah sesuai.',
            ]);
        }

        /**
         * Order dummy memang tidak tersedia.
         *
         * Respons 404 berarti endpoint dapat dijangkau dan credential
         * berhasil melewati autentikasi.
         */
        if (
            $response->status()
            ===
            404
        ) {
            return 'Test connection Midtrans berhasil. Credential diterima pada environment '
                .$integration->environmentLabel()
                .'.';
        }

        if (
            ! $response->successful()
        ) {
            throw ValidationException::withMessages([
                'midtrans' =>
                    'Midtrans merespons dengan HTTP '
                    .$response->status()
                    .'. '
                    .$this->providerMessage(
                        $response,
                        'Periksa konfigurasi credential dan coba kembali.'
                    ),
            ]);
        }

        return 'Test connection Midtrans berhasil. Credential diterima pada environment '
            .$integration->environmentLabel()
            .'.';
    }

    /*
    |--------------------------------------------------------------------------
    | DIGIFLAZZ CONNECTION TEST
    |--------------------------------------------------------------------------
    */

    /**
     * Menguji koneksi Digiflazz menggunakan endpoint cek saldo.
     *
     * Dokumentasi resmi Digiflazz:
     *
     * endpoint:
     *
     * https://api.digiflazz.com/v1/cek-saldo
     *
     * payload:
     *
     * {
     *     "cmd": "deposit",
     *     "username": "...",
     *     "sign": md5(username + apiKey + "depo")
     * }
     *
     * @throws ValidationException
     */
    private function testDigiflazzConnection(
        ApiIntegration $integration
    ): string {
        $username = trim(
            (string) $integration->credential(
                'username',
                ''
            )
        );

        $apiKey = trim(
            (string) $integration->credential(
                'api_key',
                ''
            )
        );

        if (
            $username === ''
            || $apiKey === ''
        ) {
            throw ValidationException::withMessages([
                'credentials' =>
                    'Username dan API Key Digiflazz wajib diisi sebelum menjalankan test connection.',
            ]);
        }

        $response = Http::asJson()
            ->acceptJson()
            ->timeout(
                $this->timeoutSeconds(
                    $integration
                )
            )
            ->post(
                'https://api.digiflazz.com/v1/cek-saldo',
                [
                    'cmd' =>
                        'deposit',

                    'username' =>
                        $username,

                    'sign' =>
                        md5(
                            $username
                            .$apiKey
                            .'depo'
                        ),
                ]
            );

        if (! $response->successful()) {
            throw ValidationException::withMessages([
                'digiflazz' =>
                    'Digiflazz merespons dengan HTTP '
                    .$response->status()
                    .'. '
                    .$this->providerMessage(
                        $response,
                        'Periksa Username, API Key, whitelist IP, dan koneksi server.'
                    ),
            ]);
        }

        $deposit = data_get(
            $response->json(),
            'data.deposit'
        );

        if (
            $deposit === null
            || ! is_numeric(
                $deposit
            )
        ) {
            throw ValidationException::withMessages([
                'digiflazz' =>
                    $this->providerMessage(
                        $response,
                        'Digiflazz belum mengembalikan data saldo yang valid.'
                    ),
            ]);
        }

        return 'Test connection Digiflazz berhasil. Saldo supplier saat ini: '
            .$this->formatRupiah(
                (float) $deposit
            )
            .'.';
    }

    /*
    |--------------------------------------------------------------------------
    | DEFAULT INTEGRATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Membuat konfigurasi dasar provider ketika database masih kosong.
     *
     * Method ini aman dipanggil berulang kali karena memakai:
     *
     * firstOrCreate()
     */
    private function ensureDefaultIntegrationsExist(): void
    {
        ApiIntegration::query()
            ->firstOrCreate(
                [
                    'service' =>
                        ApiIntegration::SERVICE_MIDTRANS,
                ],
                [
                    'label' =>
                        'Midtrans Payment Gateway',

                    'credentials' =>
                        [],

                    'webhook_secret' =>
                        null,

                    'options' => [
                        'timeout_seconds' =>
                            20,

                        'snap_enabled' =>
                            true,

                        'auto_sync' =>
                            false,

                        'sync_interval_minutes' =>
                            60,
                    ],

                    'is_sandbox' =>
                        true,

                    'is_active' =>
                        false,

                    'last_test_status' =>
                        ApiIntegration::TEST_STATUS_UNTESTED,
                ]
            );

        ApiIntegration::query()
            ->firstOrCreate(
                [
                    'service' =>
                        ApiIntegration::SERVICE_DIGIFLAZZ,
                ],
                [
                    'label' =>
                        'Digiflazz Supplier API',

                    'credentials' =>
                        [],

                    'webhook_secret' =>
                        null,

                    'options' => [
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

                    'is_sandbox' =>
                        false,

                    'is_active' =>
                        false,

                    'last_test_status' =>
                        ApiIntegration::TEST_STATUS_UNTESTED,
                ]
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION RULES
    |--------------------------------------------------------------------------
    */

    /**
     * Aturan validasi panel berdasarkan provider.
     *
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(
        ApiIntegration $integration
    ): array {
        $commonRules = [
            'label' => [
                'nullable',
                'string',
                'max:150',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'is_sandbox' => [
                'nullable',
                'boolean',
            ],

            'credentials' => [
                'nullable',
                'array',
            ],

            'options' => [
                'nullable',
                'array',
            ],

            'options.timeout_seconds' => [
                'nullable',
                'integer',
                'min:5',
                'max:120',
            ],

            'options.auto_sync' => [
                'nullable',
                'boolean',
            ],

            'options.sync_interval_minutes' => [
                'nullable',
                'integer',

                Rule::in([
                    15,
                    30,
                    60,
                    120,
                    360,
                    720,
                    1440,
                ]),
            ],

            'clear_credentials' => [
                'nullable',
                'array',
            ],

            'clear_credentials.*' => [
                'string',
                'max:100',
            ],

            'clear_webhook_secret' => [
                'nullable',
                'boolean',
            ],
        ];

        if ($integration->isMidtrans()) {
            return array_merge(
                $commonRules,
                [
                    'credentials.server_key' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],

                    'credentials.client_key' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],

                    'options.snap_enabled' => [
                        'nullable',
                        'boolean',
                    ],
                ]
            );
        }

        if ($integration->isDigiflazz()) {
            return array_merge(
                $commonRules,
                [
                    'credentials.username' => [
                        'nullable',
                        'string',
                        'max:255',
                    ],

                    'credentials.api_key' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],

                    'webhook_secret' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],

                    'options.product_sync_enabled' => [
                        'nullable',
                        'boolean',
                    ],

                    'options.transaction_enabled' => [
                        'nullable',
                        'boolean',
                    ],
                ]
            );
        }

        throw ValidationException::withMessages([
            'integration' =>
                'Jenis integrasi API belum didukung.',
        ]);
    }

    /**
     * Pesan validasi panel.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'label.string' =>
                'Nama integrasi tidak valid.',

            'label.max' =>
                'Nama integrasi maksimal terdiri dari 150 karakter.',

            'is_active.boolean' =>
                'Status aktivasi integrasi tidak valid.',

            'is_sandbox.boolean' =>
                'Pilihan environment Midtrans tidak valid.',

            'credentials.array' =>
                'Format credential tidak valid.',

            'credentials.server_key.string' =>
                'Format Midtrans Server Key tidak valid.',

            'credentials.client_key.string' =>
                'Format Midtrans Client Key tidak valid.',

            'credentials.username.string' =>
                'Format username Digiflazz tidak valid.',

            'credentials.api_key.string' =>
                'Format API Key Digiflazz tidak valid.',

            'webhook_secret.string' =>
                'Format webhook secret tidak valid.',

            'options.timeout_seconds.integer' =>
                'Timeout harus berupa angka.',

            'options.timeout_seconds.min' =>
                'Timeout minimal adalah 5 detik.',

            'options.timeout_seconds.max' =>
                'Timeout maksimal adalah 120 detik.',

            'options.sync_interval_minutes.in' =>
                'Interval sinkronisasi yang dipilih tidak tersedia.',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PAYLOAD NORMALIZATION
    |--------------------------------------------------------------------------
    */

    /**
     * Menormalkan checkbox HTML.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function normalizePanelPayload(
        Request $request,
        ApiIntegration $integration,
        array $payload
    ): array {
        $payload['is_active'] =
            $request->boolean(
                'is_active'
            );

        if ($integration->isMidtrans()) {
            $payload['is_sandbox'] =
                $request->boolean(
                    'is_sandbox'
                );

            $payload['options']['snap_enabled'] =
                $request->boolean(
                    'options.snap_enabled'
                );
        }

        if ($integration->isDigiflazz()) {
            $payload['options']['auto_sync'] =
                $request->boolean(
                    'options.auto_sync'
                );

            $payload['options']['product_sync_enabled'] =
                $request->boolean(
                    'options.product_sync_enabled'
                );

            $payload['options']['transaction_enabled'] =
                $request->boolean(
                    'options.transaction_enabled'
                );
        }

        return $payload;
    }

    /*
    |--------------------------------------------------------------------------
    | GENERAL HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Timeout request API.
     */
    private function timeoutSeconds(
        ApiIntegration $integration
    ): int {
        return max(
            5,
            min(
                120,
                (int) $integration->option(
                    'timeout_seconds',
                    20
                )
            )
        );
    }

    /**
     * Menampilkan pesan provider secara aman.
     *
     * Pesan dipotong agar flash session dan UI tidak dipenuhi response
     * provider yang terlalu panjang.
     */
    private function providerMessage(
        Response $response,
        string $fallback
    ): string {
        $message = data_get(
            $response->json(),
            'message'
        )
        ??
        data_get(
            $response->json(),
            'status_message'
        )
        ??
        data_get(
            $response->json(),
            'data.message'
        )
        ??
        $fallback;

        $message = trim(
            strip_tags(
                (string) $message
            )
        );

        return $message !== ''
            ? Str::limit(
                $message,
                300
            )
            : $fallback;
    }

    /**
     * Mengambil pesan validasi pertama.
     */
    private function firstValidationError(
        ValidationException $exception
    ): string {
        foreach (
            $exception->errors()
            as $messages
        ) {
            if (
                is_array(
                    $messages
                )
                && isset(
                    $messages[0]
                )
            ) {
                return (string) $messages[0];
            }
        }

        return 'Konfigurasi integrasi belum valid.';
    }

    /**
     * Menyimpan status gagal tanpa menggagalkan response utama.
     */
    private function saveFailedTestSafely(
        ApiIntegration $integration,
        string $message
    ): void {
        try {
            $this
                ->apiIntegrationService
                ->saveTestResult(
                    integration:
                        $integration,

                    isSuccessful:
                        false,

                    message:
                        $message,
                );
        } catch (
            Throwable $exception
        ) {
            report(
                $exception
            );
        }
    }

    /**
     * Format nominal rupiah.
     */
    private function formatRupiah(
        float $amount
    ): string {
        return 'Rp '
            .number_format(
                $amount,
                0,
                ',',
                '.'
            );
    }
}
