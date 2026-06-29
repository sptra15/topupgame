<?php

namespace App\Services;

use App\Models\ApiIntegration;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DigiflazzService
{
    private const PRICE_LIST_URL =
        'https://api.digiflazz.com/v1/price-list';

    private const CHECK_BALANCE_URL =
        'https://api.digiflazz.com/v1/cek-saldo';

    /**
     * Ambil integrasi Digiflazz aktif.
     */
    public function activeIntegration(): ApiIntegration
    {
        $integration =
            ApiIntegration::digiflazz();

        if (! $integration) {
            throw new RuntimeException(
                'Integrasi Digiflazz belum tersedia. Buat dulu di menu API Integrations.'
            );
        }

        if (! $integration->is_active) {
            throw new RuntimeException(
                'Integrasi Digiflazz sedang nonaktif. Aktifkan dulu di menu API Integrations.'
            );
        }

        $this->validateCredentials(
            integration:
                $integration
        );

        return $integration;
    }

    /**
     * Menguji koneksi Digiflazz menggunakan daftar harga prepaid.
     *
     * @return array{
     *     success: bool,
     *     message: string,
     *     details: array<string, mixed>
     * }
     */
    public function testConnection(
        ApiIntegration $integration
    ): array {
        $products =
            $this->priceList(
                integration:
                    $integration,
                cmd:
                    'prepaid'
            );

        return [
            'success' =>
                true,

            'message' =>
                'Koneksi Digiflazz berhasil. Daftar harga prepaid dapat diakses.',

            'details' =>
                [
                    'product_count' =>
                        count(
                            $products
                        ),
                ],
        ];
    }

    /**
     * Cek saldo deposit Digiflazz.
     *
     * @return array<string, mixed>
     */
    public function checkBalance(
        ?ApiIntegration $integration = null
    ): array {
        $integration =
            $integration
            ?: $this->activeIntegration();

        $this->validateCredentials(
            integration:
                $integration
        );

        $username =
            trim(
                (string) $integration->credential(
                    'username'
                )
            );

        $apiKey =
            trim(
                (string) $integration->credential(
                    'api_key'
                )
            );

        $timeoutSeconds =
            (int) (
                $integration->options['timeout_seconds']
                ??
                30
            );

        $signature =
            md5(
                $username
                .$apiKey
                .'depo'
            );

        try {
            $response =
                Http::acceptJson()
                    ->timeout(
                        $timeoutSeconds
                    )
                    ->post(
                        self::CHECK_BALANCE_URL,
                        [
                            'cmd' =>
                                'deposit',

                            'username' =>
                                $username,

                            'sign' =>
                                $signature,
                        ]
                    );
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke server Digiflazz: '
                .$exception->getMessage()
            );
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                'Server Digiflazz mengembalikan HTTP '
                .$response->status()
                .'.'
            );
        }

        $data =
            $response->json(
                'data'
            );

        if (! is_array($data)) {
            throw new RuntimeException(
                'Respons cek saldo Digiflazz tidak valid.'
            );
        }

        if (
            isset($data['message'])
            &&
            is_string($data['message'])
        ) {
            throw new RuntimeException(
                'Digiflazz menolak request cek saldo: '
                .$data['message']
            );
        }

        $deposit =
            (float) (
                $data[
                    'deposit'
                ]
                ??
                $data[
                    'saldo'
                ]
                ??
                0
            );

        return [
            'success' =>
                true,

            'message' =>
                'Saldo Digiflazz berhasil dicek.',

            'deposit' =>
                $deposit,

            'deposit_label' =>
                'Rp '
                .number_format(
                    $deposit,
                    0,
                    ',',
                    '.'
                ),

            'raw' =>
                $data,
        ];
    }

    /**
     * Ambil daftar harga produk Digiflazz.
     *
     * @return array<int, array<string, mixed>>
     */
    public function priceList(
        ?ApiIntegration $integration = null,
        string $cmd = 'prepaid',
        array $filters = []
    ): array {
        $integration =
            $integration
            ?: $this->activeIntegration();

        $this->validateCredentials(
            integration:
                $integration
        );

        $username =
            trim(
                (string) $integration->credential(
                    'username'
                )
            );

        $apiKey =
            trim(
                (string) $integration->credential(
                    'api_key'
                )
            );

        $timeoutSeconds =
            (int) (
                $integration->options['timeout_seconds']
                ??
                30
            );

        $signature =
            md5(
                $username
                .$apiKey
                .'pricelist'
            );

        $payload =
            array_filter(
                array_merge(
                    [
                        'cmd' =>
                            $cmd,

                        'username' =>
                            $username,

                        'sign' =>
                            $signature,
                    ],
                    $filters
                ),
                fn ($value): bool =>
                    $value !== null
                    &&
                    $value !== ''
            );

        try {
            $response =
                Http::acceptJson()
                    ->timeout(
                        $timeoutSeconds
                    )
                    ->post(
                        self::PRICE_LIST_URL,
                        $payload
                    );
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke server Digiflazz: '
                .$exception->getMessage()
            );
        }

        if (! $response->successful()) {
            throw new RuntimeException(
                'Server Digiflazz mengembalikan HTTP '
                .$response->status()
                .'.'
            );
        }

        $data =
            $response->json(
                'data'
            );

        if (! is_array($data)) {
            throw new RuntimeException(
                'Respons price list Digiflazz tidak valid.'
            );
        }

        if (
            isset($data['message'])
            &&
            is_string($data['message'])
        ) {
            throw new RuntimeException(
                'Digiflazz menolak request price list: '
                .$data['message']
            );
        }

        return array_values(
            array_filter(
                $data,
                fn ($item): bool =>
                    is_array(
                        $item
                    )
            )
        );
    }

    /**
     * Validasi credential utama Digiflazz.
     */
    private function validateCredentials(
        ApiIntegration $integration
    ): void {
        if (! $integration->isDigiflazz()) {
            throw new RuntimeException(
                'Integrasi yang dipakai bukan Digiflazz.'
            );
        }

        $username =
            trim(
                (string) $integration->credential(
                    'username'
                )
            );

        $apiKey =
            trim(
                (string) $integration->credential(
                    'api_key'
                )
            );

        if ($username === '') {
            throw new RuntimeException(
                'Username Digiflazz belum diisi.'
            );
        }

        if ($apiKey === '') {
            throw new RuntimeException(
                'API Key Digiflazz belum diisi.'
            );
        }
    }
}
