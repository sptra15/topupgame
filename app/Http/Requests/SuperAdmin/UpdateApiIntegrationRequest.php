<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApiIntegrationRequest extends FormRequest
{
    /**
     * Route sudah dilindungi middleware permission.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi checkbox sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_sandbox' => $this->boolean('is_sandbox'),

            'options' => [
                'timeout_seconds' => $this->integer(
                    'options.timeout_seconds',
                    20
                ),

                'auto_sync' => $this->boolean(
                    'options.auto_sync'
                ),

                'sync_interval_minutes' => $this->integer(
                    'options.sync_interval_minutes',
                    60
                ),
            ],
        ]);
    }

    /**
     * Validasi konfigurasi API.
     *
     * Credential boleh kosong ketika edit karena input kosong berarti
     * mempertahankan nilai credential lama yang sudah terenkripsi.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'label' => [
                'required',
                'string',
                'min:3',
                'max:120',
            ],

            'credentials' => [
                'nullable',
                'array',
            ],

            'credentials.server_key' => [
                'nullable',
                'string',
                'max:500',
            ],

            'credentials.client_key' => [
                'nullable',
                'string',
                'max:500',
            ],

            'credentials.username' => [
                'nullable',
                'string',
                'max:190',
            ],

            'credentials.api_key' => [
                'nullable',
                'string',
                'max:500',
            ],

            'options' => [
                'required',
                'array',
            ],

            'options.timeout_seconds' => [
                'required',
                'integer',
                'min:5',
                'max:120',
            ],

            'options.auto_sync' => [
                'required',
                'boolean',
            ],

            'options.sync_interval_minutes' => [
                'required',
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

            'is_sandbox' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'label.required' => 'Nama integrasi wajib diisi.',
            'label.min' => 'Nama integrasi minimal terdiri dari 3 karakter.',
            'label.max' => 'Nama integrasi maksimal terdiri dari 120 karakter.',

            'credentials.array' => 'Format credential tidak valid.',
            'credentials.server_key.max' => 'Server Key terlalu panjang.',
            'credentials.client_key.max' => 'Client Key terlalu panjang.',
            'credentials.username.max' => 'Username Digiflazz terlalu panjang.',
            'credentials.api_key.max' => 'API Key terlalu panjang.',

            'options.timeout_seconds.required' => 'Timeout API wajib diisi.',
            'options.timeout_seconds.integer' => 'Timeout API harus berupa angka.',
            'options.timeout_seconds.min' => 'Timeout API minimal 5 detik.',
            'options.timeout_seconds.max' => 'Timeout API maksimal 120 detik.',

            'options.sync_interval_minutes.in' => 'Interval sinkronisasi Digiflazz tidak valid.',

            'is_sandbox.boolean' => 'Mode environment tidak valid.',
            'is_active.boolean' => 'Status integrasi tidak valid.',
        ];
    }
}
