<?php

namespace App\Services;

use App\Models\ApiIntegration;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DigiflazzService
{
    /**
     * Endpoint price list Digiflazz Buyer API.
     */
    private const PRICE_LIST_URL =
        'https://api.digiflazz.com/v1/price-list';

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
        $username = $integration->credential(
            'username'
        );

        $apiKey = $integration->credential(
            'api_key'
        );

        if (blank($username)) {
            throw new RuntimeException(
                'Username Digiflazz belum diisi.'
            );
        }

        if (blank($apiKey)) {
            throw new RuntimeException(
                'API Key Digiflazz belum diisi.'
            );
        }

        $timeoutSeconds = (int) (
            $integration->options['timeout_seconds']
            ?? 30
        );

        $signature = md5(
            $username
            .$apiKey
            .'pricelist'
        );

        try {
            $response = Http::acceptJson()
                ->timeout(
                    $timeoutSeconds
                )
                ->post(
                    self::PRICE_LIST_URL,
                    [
                        'cmd' => 'prepaid',
                        'username' => $username,
                        'sign' => $signature,
                    ]
                );
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Tidak dapat terhubung ke server Digiflazz: '
                .$exception->getMessage()
            );
        }

        if (! $response->successful()) {
            return [
                'success' => false,

                'message' => 'Server Digiflazz mengembalikan HTTP '
                    .$response->status()
                    .'.',

                'details' => [
                    'http_status' => $response->status(),
                ],
            ];
        }

        $data = $response->json(
            'data'
        );

        if (! is_array($data)) {
            return [
                'success' => false,

                'message' => 'Respons Digiflazz tidak valid. Periksa kembali credential API.',

                'details' => [
                    'http_status' => $response->status(),
                ],
            ];
        }

        /**
         * Respons error Digiflazz dapat berupa object pada key data.
         */
        if (
            isset($data['message']) &&
            is_string($data['message'])
        ) {
            return [
                'success' => false,

                'message' => 'Digiflazz menolak request: '
                    .$data['message'],

                'details' => [
                    'http_status' => $response->status(),
                ],
            ];
        }

        return [
            'success' => true,

            'message' => 'Koneksi Digiflazz berhasil. Daftar harga prepaid dapat diakses.',

            'details' => [
                'http_status' => $response->status(),

                'product_count' => count(
                    $data
                ),
            ],
        ];
    }
}
